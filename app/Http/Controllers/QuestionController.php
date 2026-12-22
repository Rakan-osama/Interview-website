<?php

namespace App\Http\Controllers;

use App\Enums\QuestionType;
use App\Models\Lesson;
use App\Models\McqAttempt;
use App\Models\QuestionVariant;
use App\Models\Track;
use App\Support\PracticeIdeas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class QuestionController extends Controller
{
    public function index(Track $track, Lesson $lesson): View
    {
        abort_if($lesson->retired_at !== null, 404);

        $questions = $lesson->questions()
            ->select(['questions.id', 'questions.title', 'questions.type'])
            ->whereHas('variants', fn ($variants) => $variants->forRoutinePractice($lesson))
            ->with(['variants' => fn ($variants) => $variants->forRoutinePractice($lesson)
                ->select(['question_variants.id', 'question_id', 'source_key', 'prompt', 'details'])->orderBy('id')])
            ->withExists(['variants as has_curated_practice' => fn ($variants) => $variants->where('source_key', 'like', 'curated:%')])
            ->orderByDesc('has_curated_practice')
            ->orderBy('position')->orderBy('id')
            ->paginate(12);

        return view('practice.index', compact('track', 'lesson', 'questions'));
    }

    public function show(Request $request, Track $track, Lesson $lesson, QuestionVariant $variant): View
    {
        abort_if($lesson->retired_at !== null, 404);

        $archived = app(PracticeIdeas::class)->archived($lesson, $variant);
        $attempt = null;
        if ($request->query->has('attempt')) {
            $attemptId = filter_var($request->query('attempt'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            abort_if(!$attemptId || !$variant->question->type->isChoice(), 404);
            $attempt = $variant->attempts()->where('user_id', $request->user()->id)
                ->with('selectedOptions')->findOrFail($attemptId);
        } elseif ($archived && $variant->question->type->isChoice()) {
            $attempt = $variant->attempts()->where('user_id', $request->user()->id)
                ->with('selectedOptions')->latest('id')->first();
        }

        DB::table('question_variant_views')->upsert([[
            'user_id' => $request->user()->id,
            'question_variant_id' => $variant->id,
            'viewed_at' => now()->format('Y-m-d H:i:s.u'),
        ]], ['user_id', 'question_variant_id'], ['viewed_at']);

        $sequence = QuestionVariant::forRoutinePractice($lesson)
            ->join('questions as q', 'q.id', '=', 'question_variants.question_id')
            ->where('q.lesson_id', $lesson->id)
            ->orderByRaw("CASE WHEN EXISTS (SELECT 1 FROM question_variants c WHERE c.question_id = q.id AND c.source_key LIKE 'curated:%') THEN 0 ELSE 1 END")
            ->orderBy('q.position')->orderBy('q.id')->orderBy('question_variants.id')
            ->pluck('question_variants.id');
        $card = \App\Support\PracticePresentation::card($track, $lesson, $variant);
        $draft = DB::table('question_variant_drafts')->where([
            'user_id' => $request->user()->id, 'question_variant_id' => $variant->id,
        ])->first();

        return view('practice.show', [
            'archived' => $archived,
            'card' => $card,
            'draft' => $draft?->body,
            'explanation' => $draft?->explanation,
            'submitted' => $draft?->submitted_answer,
            'submittedExplanation' => $draft?->submitted_explanation,
            'sequence' => $sequence,
            'position' => $sequence->search($variant->id, true),
            'presentation' => $card,
            'track' => $track,
            'lesson' => $lesson,
            'variant' => $variant,
            'saved' => DB::table('question_bookmarks')->where('user_id', $request->user()->id)
                ->where('question_variant_id', $variant->id)->exists(),
            'attempt' => $attempt,
            'options' => $variant->question->type->isChoice() ? $variant->options->shuffle() : collect(),
            'submissionId' => session('round.current') === $variant->id ? session('round.submission') : (string) Str::uuid(),
            'artifact' => $card['artifact'],
            'referenceAnswer' => $attempt ? $variant->referenceAnswer() : [],
            'alternateFeedback' => $attempt ? $variant->alternateFeedback() : [],
            'reviewMode' => $this->reviewMode($request),
        ]);
    }

    public function saveDraft(Request $request, Track $track, Lesson $lesson, QuestionVariant $variant): RedirectResponse
    {
        abort_if($lesson->retired_at !== null || $variant->question->type->isChoice(), 404);
        abort_if($variant->isWithdrawn() || app(PracticeIdeas::class)->archived($lesson, $variant), 410);

        $input = $request->validate(['written_draft' => 'present|nullable|string|max:20000']);
        $body = $input['written_draft'];
        $key = ['user_id' => $request->user()->id, 'question_variant_id' => $variant->id];
        if ($body === null || trim($body) === '') {
            DB::table('question_variant_drafts')->where($key)->whereNull('submitted_at')->delete();
            DB::table('question_variant_drafts')->where($key)->whereNotNull('submitted_at')->update(['body'=>'']);
            $status = 'Draft cleared';
        } else {
            DB::table('question_variant_drafts')->upsert([
                $key + ['body' => $body, 'created_at' => now(), 'updated_at' => now()],
            ], ['user_id', 'question_variant_id'], ['body', 'updated_at']);
            $status = 'Draft saved';
        }

        return redirect()->route('practice.show', array_filter([
            $track->slug, $lesson->slug, $variant, 'review' => $this->reviewMode($request),
        ]))->with('practice_status', $status);
    }

    public function storeAttempt(Request $request, Track $track, Lesson $lesson, QuestionVariant $variant): RedirectResponse|\Illuminate\Http\JsonResponse
    {
        if (session('round.current') === $variant->id && session('round.deadline')
            && now()->timestamp >= session('round.deadline')) {
            $request->session()->forget('round');
            return to_route('interview')->with('status', 'Time is up.');
        }
        $type = $variant->question->type;
        abort_if($lesson->retired_at !== null || !$type->isChoice(), 404);
        abort_if($variant->isWithdrawn() || app(PracticeIdeas::class)->archived($lesson, $variant), 410);

        $options = $variant->options;
        $correct = $options->where('is_correct', true)->modelKeys();
        $single = $type === QuestionType::SingleChoice;
        abort_if($options->count() < 2 || count($correct) < 1 || count($correct) === $options->count()
            || ($single && count($correct) !== 1), 404);

        $input = $request->validate([
            'submission_id' => 'required|uuid',
            'options' => ['required', 'array', 'list', $single ? 'size:1' : 'max:'.$options->count()],
            'options.*' => 'required|integer|distinct|min:1',
        ]);
        $selected = array_map('intval', $input['options']);
        if (array_diff($selected, $options->modelKeys()) !== []) {
            throw ValidationException::withMessages(['options' => 'Choose options from this question.']);
        }
        sort($selected, SORT_NUMERIC);
        sort($correct, SORT_NUMERIC);

        $owner = $request->user()->id;
        $sourceKey = 'practice:'.$owner.':'.$variant->id.':'.strtolower($input['submission_id']);
        $attempt = DB::transaction(function () use ($sourceKey, $owner, $variant, $selected, $correct): McqAttempt {
            $attempt = McqAttempt::query()->createOrFirst(
                ['source_key' => $sourceKey],
                [
                    'user_id' => $owner,
                    'question_variant_id' => $variant->id,
                    'is_correct' => $selected === $correct,
                    'answered_at' => now(),
                ],
            );
            if ($attempt->wasRecentlyCreated) {
                $attempt->selectedOptions()->attach($selected);
            }

            if (session('round.id') && session('round.owner') === $owner && session('round.current') === $variant->id
                && $sourceKey === 'practice:'.$owner.':'.$variant->id.':'.session('round.submission')) {
                DB::table('interview_results')->insertOrIgnore([
                    'user_id'=>$owner, 'question_variant_id'=>$variant->id, 'round_id'=>session('round.id'),
                    'outcome'=>$attempt->is_correct ? 'correct' : 'incorrect', 'recorded_at'=>now(),
                ]);
            }

            return $attempt;
        }, 3);

        $lessonCompleted = \App\Services\LessonPractice::completeIfAnswered($track, $lesson, $owner);
        if ($request->expectsJson()) {
            return response()->json(['lessonCompleted'=>$lessonCompleted, 'correct'=>$attempt->is_correct, 'submission'=>(string) Str::uuid(),
                'feedback'=>view('practice.grade', compact('attempt','options','variant'))->render()]);
        }

        return redirect()->route('practice.show', array_filter([
            $track->slug, $lesson->slug, $variant, 'attempt' => $attempt->id, 'review' => $this->reviewMode($request),
        ]));
    }

    private function reviewMode(Request $request): ?string
    {
        $mode = $request->query('review');

        return in_array($mode, ['all', 'incorrect'], true) ? $mode : null;
    }
}
