<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\McqAttempt;
use App\Models\QuestionVariant;
use App\Models\Track;
use App\Services\LessonPractice;
use App\Support\PracticeIdeas;
use App\Support\PracticePresentation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InlinePracticeController extends Controller
{
    public function index(Request $request, Track $track, Lesson $lesson)
    {
        abort_if($lesson->retired_at, 404);
        $owner = $request->user()->id;
        $variants = $lesson->variants()->forRoutinePractice($lesson)
            ->with(['question','options'])
            ->orderByRaw(
                "CASE WHEN EXISTS (SELECT 1 FROM question_variants c WHERE c.question_id = questions.id AND c.source_key LIKE 'curated:%') THEN 0 ELSE 1 END"
                )
            ->orderBy('questions.position')->orderBy('questions.id')->orderBy('question_variants.id')->get();
        $ids = $variants->modelKeys();
        $drafts = DB::table('question_variant_drafts')->where('user_id',$owner)
            ->whereIn('question_variant_id',$ids)->get()->keyBy('question_variant_id');
        $variants->filter(fn ($v) => $drafts->get($v->id)?->submitted_answer !== null)
            ->load('duplicates');
        $latest = McqAttempt::where('user_id',$owner)->whereIn('question_variant_id',$ids)
            ->selectRaw('MAX(id)')->groupBy('question_variant_id');
        $attempts = McqAttempt::with('selectedOptions')->whereIn('id',$latest)->get()->keyBy('question_variant_id');
        $cards = LessonPractice::cards($track, $lesson, $variants);
        $ideas = app(PracticeIdeas::class);
        $archivedLesson = $ideas->archived($lesson);
        $lessonDraft = $lesson->drafts()->where('user_id',$owner)->first();
        $history = $lesson->variants()->whereIn('question_variants.source_key', $ideas->archivedVariants($lesson))
            ->whereNotIn('questions.type', ['single_choice','multiple_choice'])
            ->where(function ($query) use ($owner) {
                $query->whereHas('attempts', fn ($q) => $q->where('user_id', $owner));
                foreach (['question_variant_drafts', 'question_bookmarks'] as $table) {
                    $query->orWhereIn('question_variants.id', DB::table($table)
                        ->select('question_variant_id')->where('user_id', $owner));
                }
            })->with('question')->get();

        return response()->view('practice.inline', compact('track','lesson','cards','drafts','attempts','lessonDraft','history','archivedLesson'))
            ->header('Cache-Control','private, no-store');
    }

    public function views(Request $request, Track $track, Lesson $lesson)
    {
        abort_if($lesson->retired_at, 404);
        $ids = $request->validate([
            'ids' => 'required|array|max:100',
            'ids.*' => 'integer|distinct|min:1',
        ])['ids'];
        $allowed = $lesson->variants()->forRoutinePractice($lesson)->whereKey($ids)->count();
        abort_unless($allowed === count($ids), 404);
        $owner = $request->user()->id;
        $now = now();
        DB::table('question_variant_views')->upsert(array_map(fn ($id) => [
            'user_id' => $owner, 'question_variant_id' => $id, 'viewed_at' => $now->format('Y-m-d H:i:s.u'),
        ], $ids), ['user_id', 'question_variant_id'], ['viewed_at']);

        return response()->noContent();
    }

    public function respond(Request $request, Track $track, Lesson $lesson, ?QuestionVariant $variant = null)
    {
        abort_if($lesson->retired_at || $variant?->isWithdrawn() || $variant?->duplicate_of_variant_id, 410);
        abort_if(app(PracticeIdeas::class)->archived($lesson, $variant)
            || (!$variant && $track->slug === \App\Services\FintechCurriculum::SLUG), 410);
        $owner = $request->user()->id;
        $action = $request->validate(['action'=>'required|in:view,draft,submit'])['action'];
        $key = ['user_id'=>$owner];
        if ($variant) {
            $key['question_variant_id'] = $variant->id;
            DB::table('question_variant_views')->upsert([$key + ['viewed_at'=>now()->format('Y-m-d H:i:s.u')]],
                array_keys($key), ['viewed_at']);
        } else {
            $key['lesson_id'] = $lesson->id;
        }
        if ($action === 'view') {
            return response()->noContent();
        }
        abort_if($variant?->question->type->isChoice(),404);
        $card = PracticePresentation::card($track,$lesson,$variant);
        $submit = $action === 'submit';
        $mixed = $card['explain'];
        $input = $request->validate([
            'written_draft' => ($submit || !$mixed ? 'required' : 'required_without:explanation').'|nullable|string|max:20000',
            'explanation' => ($mixed && $submit ? 'required' : 'nullable').'|string|max:20000',
        ]);
        $body = $input['written_draft'] ?? '';
        $explanation = $mixed ? ($input['explanation'] ?? null) : null;
        if ($submit && $card['type'] === 'Coding') {
            $clean = static function (string $source) use ($card): string {
                if ($card['language'] !== 'php') {
                    $source = match ($card['language']) {
                        'sql' => preg_replace('~^\h*--[^\r\n]*|/\*.*?\*/~ms', '', $source),
                        'bash', 'yaml', 'dockerfile' => preg_replace('/^\h*#.*$/m', '', $source),
                        'blade' => preg_replace('/\{\{--.*?--\}\}|<!--.*?-->/s', '', $source),
                        default => $source,
                    };
                    return preg_replace('/\s+/', '', $source);
                }
                $tokens = token_get_all(str_starts_with(ltrim($source),'<?php') ? ltrim($source) : '<?php '.$source);
                $result = '';
                foreach ($tokens as $token) {
                    if (is_string($token)) {
                        $result .= $token;
                    } elseif (!in_array($token[0], [T_OPEN_TAG,T_COMMENT,T_DOC_COMMENT,T_WHITESPACE], true)) {
                        $result .= $token[1];
                    }
                }
                return $result;
            };
            if ($clean($body) === '' || $clean($body) === $clean($card['starter'])) {
                return response()->json(['message'=>'Change the starter code before submitting.'],422);
            }
        }
        $field = $variant ? 'body' : 'answer';
        $values = [$field=>$body, 'explanation'=>$explanation, 'updated_at'=>now()];
        if ($submit) {
            $values += ['submitted_at'=>now(), 'submitted_answer'=>$body, 'submitted_explanation'=>$explanation];
        }
        DB::table($variant ? 'question_variant_drafts' : 'draft_answers')
            ->upsert([$key + $values + ['created_at'=>now()]],array_keys($key),array_keys($values));

        return response()->json(['lessonCompleted'=>$submit && LessonPractice::completeIfAnswered($track, $lesson, $owner),
            'feedback'=>$submit ? view('practice.solution', [
            'lesson'=>$lesson,'track'=>$track,'card'=>$card,'submitted'=>$body,'submittedExplanation'=>$explanation,
        ])->render() : null]);
    }
}
