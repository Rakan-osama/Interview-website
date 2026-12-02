<?php

namespace App\Http\Controllers;

use App\Application\Curriculum\LearningSourceRegistry;
use App\Models\Lesson;
use App\Models\LessonQuestion;
use App\Models\PracticeAttempt;
use App\Models\QuestionResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

final class PracticeController extends Controller
{
    public function __construct(private readonly LearningSourceRegistry $sources) {}

    public function questions(Request $request, Lesson $lesson): JsonResponse
    {
        $attempts = PracticeAttempt::query()->where('user_id', $request->user()->id)->where('lesson_id', $lesson->id);
        $selected = $request->validate(['attempt' => ['sometimes', 'string', 'ulid']])['attempt'] ?? null;
        $attempt = $selected !== null
            ? (clone $attempts)->with('responses')->findOrFail($selected)
            : (clone $attempts)->with('responses')->latest('created_at')->latest('id')->first();
        $latestVersion = $this->latestVersion($lesson->id);
        $version = $attempt?->question_set_version ?? $latestVersion;

        return response()->json(['data' => [
            ...$this->questionSetPayload($lesson, $version, $attempt),
            'latestVersion' => $latestVersion,
            'otherInProgress' => $attempts->where('status', 'in_progress')->where('id', '!=', $attempt?->id ?? '')
                ->latest('created_at')->latest('id')->get(['id', 'question_set_version'])->map(fn (PracticeAttempt $saved): array => [
                    'id' => $saved->id,
                    'version' => $saved->question_set_version,
                ])->all(),
        ]]);
    }

    public function start(Request $request, Lesson $lesson): JsonResponse
    {
        $latest = $request->validate(['latest' => ['sometimes', 'boolean']])['latest'] ?? false;
        $version = $this->latestVersion($lesson->id);
        $attempt = PracticeAttempt::where('user_id', $request->user()->id)->where('lesson_id', $lesson->id)
            ->where('status', 'in_progress')
            ->when($latest, fn ($query) => $query->where('question_set_version', $version))
            ->latest('created_at')->latest('id')->first();
        if (! $attempt) {
            abort_if($version === 0, 409, 'This lesson does not have a practice question set.');
            $attempt = PracticeAttempt::create([
                'user_id' => $request->user()->id, 'lesson_id' => $lesson->id,
                'status' => 'in_progress', 'question_set_version' => $version,
            ]);
        }

        return response()->json(['data' => $this->attemptPayload($attempt)], 201);
    }

    public function respond(Request $request, PracticeAttempt $attempt, LessonQuestion $question): JsonResponse
    {
        $this->authorizeAttempt($request, $attempt);
        abort_unless($question->lesson_id === $attempt->lesson_id, 422, 'Question does not belong to this attempt.');
        abort_unless((int) $question->version === (int) $attempt->question_set_version, 409, 'Question version does not belong to this attempt.');
        abort_if($attempt->status !== 'in_progress', 409, 'Completed attempts cannot be changed. Start a retry.');
        $validated = $request->validate([
            'response' => ['required', 'array'],
            'response.text' => ['nullable', 'string', 'max:30000'],
            'response.selected' => ['nullable', 'array', 'max:8'],
            'response.selected.*' => ['string', 'max:8'],
            'submit' => ['sometimes', 'boolean'],
        ]);
        $submit = (bool) ($validated['submit'] ?? false);
        $responseValue = $validated['response'];
        $existingResponse = QuestionResponse::where('practice_attempt_id', $attempt->id)->where('lesson_question_id', $question->id)->first();
        abort_if($existingResponse?->submitted_at !== null, 409, 'A submitted answer is immutable within this attempt. Start a retry to answer again.');
        if ($submit) {
            $hasText = trim((string) ($responseValue['text'] ?? '')) !== '';
            $hasSelection = count($responseValue['selected'] ?? []) > 0;
            abort_unless($hasText || $hasSelection, 422, 'Write or select an answer before submitting.');
        }

        $grade = $submit ? $this->grade($question->load(['options', 'criteria']), $responseValue) : [null, null];
        $record = QuestionResponse::updateOrCreate([
            'practice_attempt_id' => $attempt->id, 'lesson_question_id' => $question->id,
        ], [
            'response' => $responseValue, 'score' => $grade[0], 'feedback' => $grade[1],
            'submitted_at' => $submit ? now() : null,
        ]);

        return response()->json(['data' => [
            'value' => $record->response, 'score' => $attempt->question_set_version >= 3 ? null : $record->score,
            'submitted' => $record->submitted_at !== null,
            'feedback' => $record->submitted_at && $attempt->question_set_version < 3 ? $record->feedback : null,
        ]]);
    }

    public function complete(Request $request, PracticeAttempt $attempt): JsonResponse
    {
        $this->authorizeAttempt($request, $attempt);
        $required = LessonQuestion::where('lesson_id', $attempt->lesson_id)
            ->where('version', $attempt->question_set_version)->where('is_required', true)->get(['id', 'weight']);
        $responses = QuestionResponse::where('practice_attempt_id', $attempt->id)->whereNotNull('submitted_at')->get()->keyBy('lesson_question_id');
        abort_if($required->contains(fn ($question): bool => ! $responses->has($question->id)), 422, 'Submit every required question before completing the lesson.');
        $weight = max(1, (int) $required->sum('weight'));
        $score = (int) round($required->sum(fn ($question): int => ((int) $responses[$question->id]->score) * $question->weight) / $weight);
        $attempt->update(['score' => $score, 'status' => 'passed', 'completed_at' => now()]);

        return response()->json(['data' => $this->attemptPayload($attempt->fresh())]);
    }

    public function answers(Request $request, Lesson $lesson): JsonResponse
    {
        $completed = PracticeAttempt::where('user_id', $request->user()->id)->where('lesson_id', $lesson->id)
            ->whereNotNull('completed_at');
        abort_unless((clone $completed)->exists(), 403, 'Complete one full practice set to unlock the answer reference.');
        $version = $request->integer('version') ?: (int) (clone $completed)->max('question_set_version');
        abort_unless((clone $completed)->where('question_set_version', $version)->exists(), 403, 'Complete this question-set version to view its answer reference.');
        $questions = LessonQuestion::with(['options', 'criteria'])->where('lesson_id', $lesson->id)
            ->where('version', $version)->orderBy('position')->get();

        return response()->json(['data' => [
            'lesson' => ['id' => $lesson->id, 'title' => $lesson->title], 'version' => $version,
            'sources' => $this->sources->for($lesson),
            'questions' => $questions->map(fn (LessonQuestion $question): array => [
                'id' => $question->id, 'type' => $question->type, 'difficulty' => $question->difficulty,
                'title' => $question->title, 'prompt' => $question->prompt,
                'context' => $question->context, 'learningSectionKey' => $question->learning_section_key, 'artifact' => $question->artifact,
                'answer' => $question->answer,
                'options' => $question->options->map(fn ($option): array => [
                    'key' => $option->option_key, 'text' => $option->text,
                    'correct' => $option->is_correct, 'rationale' => $option->rationale,
                ])->values(),
            ])->values(),
        ]]);
    }

    public function attempt(Request $request, PracticeAttempt $attempt): JsonResponse
    {
        $this->authorizeAttempt($request, $attempt);
        $lesson = Lesson::findOrFail($attempt->lesson_id);

        return response()->json(['data' => $this->questionSetPayload($lesson, (int) $attempt->question_set_version, $attempt->load('responses'))]);
    }

    private function grade(LessonQuestion $question, array $response): array
    {
        $selected = array_values(array_unique($response['selected'] ?? []));
        sort($selected);
        if (in_array($question->type, ['single_choice', 'multiple_choice'], true)) {
            $correct = $question->options->where('is_correct', true)->pluck('option_key')->sort()->values()->all();
            $score = $selected === $correct ? 100 : 0;
            return [$score, $this->feedback($question, $score, $score === 100 ? ['Correct selection and reasoning.'] : [], $score === 100 ? [] : ['Compare every selected option with the stated production guarantee.'])];
        }

        if ($question->version >= 3) {
            return [null, $this->feedback($question, 0, [], [])];
        }

        $text = mb_strtolower(trim((string) ($response['text'] ?? '')));
        $criterionResults = $question->criteria->map(function ($criterion) use ($text): array {
            $terms = collect($criterion->evidence_terms)->flatten()->map(fn ($term): string => mb_strtolower((string) $term))->filter();
            $matched = $terms->first(fn (string $term): bool => $term !== '' && str_contains($text, $term));
            return ['label' => $criterion->label, 'met' => $matched !== null, 'evidence' => $matched];
        });
        $base = mb_strlen($text) >= 80 ? 20 : (mb_strlen($text) >= 30 ? 10 : 0);
        $score = min(100, $base + ($criterionResults->where('met', true)->count() * 20));
        $strengths = $criterionResults->where('met', true)->pluck('label')->map(fn ($label): string => "Addressed {$label}.")->all();
        $gaps = $criterionResults->where('met', false)->pluck('label')->map(fn ($label): string => "Add specific evidence for {$label}.")->all();
        return [$score, $this->feedback($question, $score, $strengths, $gaps)];
    }

    private function feedback(LessonQuestion $question, int $score, array $strengths, array $gaps): array
    {
        return [
            'score' => $score, 'strengths' => $strengths, 'gaps' => $gaps,
            'answer' => $question->answer,
            'options' => $question->options->map(fn ($option): array => [
                'key' => $option->option_key, 'correct' => $option->is_correct, 'rationale' => $option->rationale,
            ])->values()->all(),
        ];
    }

    private function authorizeAttempt(Request $request, PracticeAttempt $attempt): void
    {
        abort_unless($attempt->user_id === $request->user()->id, 404);
    }

    private function attemptPayload(PracticeAttempt $attempt): array
    {
        $submitted = $attempt->responses()->whereNotNull('submitted_at')->count();
        $total = LessonQuestion::where('lesson_id', $attempt->lesson_id)
            ->where('version', $attempt->question_set_version)->where('is_required', true)->count();
        return [
            'id' => $attempt->id, 'status' => $attempt->status, 'score' => $attempt->score,
            'submitted' => $submitted, 'total' => $total, 'passed' => $attempt->status === 'passed',
            'answersUnlocked' => $attempt->completed_at !== null, 'questionSetVersion' => (int) $attempt->question_set_version,
        ];
    }

    private function latestVersion(string $lessonId): int
    {
        return (int) LessonQuestion::where('lesson_id', $lessonId)->max('version');
    }

    private function questionSetPayload(Lesson $lesson, int $version, ?PracticeAttempt $attempt): array
    {
        abort_if($version === 0, 409, 'This lesson does not have a practice question set.');
        $questions = LessonQuestion::with('options')->where('lesson_id', $lesson->id)
            ->where('version', $version)->orderBy('position')->get();
        $responses = $attempt?->responses->keyBy('lesson_question_id') ?? collect();
        $sealed = $version >= 3 && $attempt?->completed_at === null;

        return [
            'lessonId' => $lesson->id, 'version' => $version,
            'attempt' => $attempt ? $this->attemptPayload($attempt) : null,
            'questions' => $questions->map(fn (LessonQuestion $question): array => [
                'id' => $question->id, 'slug' => $question->slug, 'type' => $question->type,
                'difficulty' => $question->difficulty, 'title' => $question->title,
                'prompt' => $question->prompt, 'context' => $question->context,
                'learningSectionKey' => $question->learning_section_key,
                'artifact' => $question->artifact, 'required' => $question->is_required,
                'weight' => $question->weight, 'position' => $question->position,
                'options' => ($attempt
                    ? $question->options->sortBy(fn ($option): string => hash_hmac('sha256', $option->option_key, $attempt->id.':'.$question->id))
                    : ($version >= 3 ? collect() : $question->options))->map(fn ($option): array => [
                    'key' => $option->option_key, 'text' => $option->text,
                ])->values(),
                'response' => ($response = $responses->get($question->id)) ? [
                    'value' => $response->response, 'score' => $sealed ? null : $response->score,
                    'submitted' => $response->submitted_at !== null,
                    'feedback' => $response->submitted_at && ! $sealed ? $response->feedback : null,
                ] : null,
            ])->values(),
        ];
    }
}
