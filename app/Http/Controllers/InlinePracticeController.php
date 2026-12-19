<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\McqAttempt;
use App\Models\QuestionVariant;
use App\Models\Track;
use App\Support\CodeLanguage;
use App\Support\PracticePresentation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class InlinePracticeController extends Controller
{
    private function card(Track $track, Lesson $lesson, ?QuestionVariant $variant): array
    {
        if (!$variant) {
            return ['id'=>'lesson', 'type'=>'Thinking', 'variant'=>null, 'artifact'=>[],
                'starter'=>'', 'prompt'=>$lesson->article['interview_question'], 'generic'=>false];
        }
        $artifact = $variant->artifact();
        $source = $artifact['content'] ?? '';
        if (($artifact['language'] ?? 'text') === 'text') {
            $artifact['language'] = CodeLanguage::legacyArtifact($track->slug, $lesson->slug,
                $variant->source_key, $artifact['kind'] ?? '');
        }
        if ($artifact['language'] === 'php' && !preg_match('/<\?php|\$\w+|[;{}]|function\s+\w+\s*\(/', $source)) {
            $artifact['language'] = 'text';
        }
        $presentation = PracticePresentation::for($lesson, $variant, $artifact, $track->slug);
        $implementation = ($artifact['kind'] ?? '') === 'php-practice'
            || $presentation['format'] === 'Implementation'
            || preg_match('/^(implement|write (a |the )?(php|sql|function|query)|complete the function|repair the code)\b/i', $presentation['prompt']);
        $type = $variant->question->type->isChoice() ? 'MCQ' : ($implementation ? 'Coding' : 'Thinking');
        $starter = $type === 'Coding' && CodeLanguage::mode($artifact['language'], $source) ? $source : '';
        if ($type==='Coding' && $artifact['language']==='text') {
            $artifact['language'] = preg_match('/\b(sql|query)\b/i',$presentation['prompt']) ? 'sql' : 'php';
        }
        if ($starter && $artifact['language'] === 'php' && !str_contains($starter, '<?')) {
            $starter = "<?php\n".$starter;
        }

        return compact('variant','artifact','type','starter') + ['id'=>$variant->id,
            'prompt'=>$presentation['prompt'], 'generic'=>$presentation['generic']];
    }

    public function index(Request $request, Track $track, Lesson $lesson)
    {
        abort_if($lesson->retired_at, 404);
        $owner = $request->user()->id;
        $variants = $lesson->variants()->forRoutinePractice()->with(['question','options'])
            ->orderByRaw("CASE WHEN EXISTS (SELECT 1 FROM question_variants c WHERE c.question_id = questions.id AND c.source_key LIKE 'curated:%') THEN 0 ELSE 1 END")
            ->orderBy('questions.position')->orderBy('questions.id')->orderBy('question_variants.id')->get();
        $ids = $variants->modelKeys();
        $drafts = DB::table('question_variant_drafts')->where('user_id',$owner)
            ->whereIn('question_variant_id',$ids)->get()->keyBy('question_variant_id');
        $latest = McqAttempt::where('user_id',$owner)->whereIn('question_variant_id',$ids)
            ->selectRaw('MAX(id)')->groupBy('question_variant_id');
        $attempts = McqAttempt::with('selectedOptions')->whereIn('id',$latest)->get()->keyBy('question_variant_id');
        $cards = $variants->map(fn ($v) => $this->card($track,$lesson,$v));
        $prompt = $lesson->article['interview_question'] ?? '';
        if (filled($prompt) && !$cards->contains(fn ($c) => Str::lower(trim($c['prompt'])) === Str::lower(trim($prompt)))) {
            $cards->push($this->card($track,$lesson,null));
        }
        $lessonDraft = $lesson->drafts()->where('user_id',$owner)->first();

        return response()->view('practice.inline', compact('track','lesson','cards','drafts','attempts','lessonDraft'))
            ->header('Cache-Control','private, no-store');
    }

    public function respond(Request $request, Track $track, Lesson $lesson, ?QuestionVariant $variant = null)
    {
        abort_if($lesson->retired_at || $variant?->isWithdrawn() || $variant?->duplicate_of_variant_id, 410);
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
        $card = $this->card($track,$lesson,$variant);
        $body = $request->validate(['written_draft'=>'required|string|max:20000'])['written_draft'];
        $submit = $action === 'submit';
        if ($submit && $card['type'] === 'Coding') {
            $clean = static function (string $source) use ($card): string {
                if ($card['artifact']['language'] !== 'php') {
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
        $values = [$field=>$body, 'updated_at'=>now()];
        if ($submit) {
            $values += ['submitted_at'=>now(), 'submitted_answer'=>$body];
        }
        DB::table($variant ? 'question_variant_drafts' : 'draft_answers')
            ->upsert([$key + $values + ['created_at'=>now()]],array_keys($key),array_keys($values));

        return response()->json(['feedback'=>$submit ? view('practice.solution', [
            'lesson'=>$lesson,'track'=>$track,'card'=>$card,'submitted'=>$body,'open'=>true,
        ])->render() : null]);
    }
}
