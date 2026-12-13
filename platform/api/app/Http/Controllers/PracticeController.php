<?php

namespace App\Http\Controllers;

use App\Application\Learning\PlannerPractice;
use App\Application\Learning\StudyPlanner;

use App\Application\Curriculum\LearningSourceRegistry;
use App\Domain\Assessment\PracticeGrade;
use App\Domain\Assessment\PracticeRubric;
use App\Domain\Curriculum\GuidedLesson;
use App\Jobs\EvaluatePracticeResponse;
use App\Models\Lesson;
use App\Models\LessonQuestion;
use App\Models\PracticeAttempt;
use App\Models\QuestionResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

final class PracticeController extends Controller
{
    public function __construct(private readonly LearningSourceRegistry $sources) {}

    public function questions(Request $request, Lesson $lesson): JsonResponse
    {
        $attempts = PracticeAttempt::query()->where('user_id', $request->user()->id)->where('lesson_id', $lesson->id);
        $selected = $request->validate(['attempt' => ['sometimes', 'string', 'ulid']])['attempt'] ?? null;
        $latestVersion = $this->latestVersion($lesson->id);
        $attempt = $selected !== null
            ? (clone $attempts)->with('responses')->findOrFail($selected)
            : (clone $attempts)->with('responses')
                ->when(! $lesson->retired_at, fn ($query) => $query->where('question_set_version', $latestVersion))
                ->latest('created_at')->latest('id')->first();
        $version = $attempt?->question_set_version ?? $latestVersion;

        return response()->json(['data' => [
            ...$this->questionSetPayload($lesson, $version, $attempt),
            'latestVersion' => $latestVersion,
            'latestFeedbackMode' => $this->feedbackMode($lesson),
            'otherInProgress' => $attempts->where('status', 'in_progress')->where('id', '!=', $attempt?->id ?? '')
                ->latest('created_at')->latest('id')->get(['id', 'question_set_version'])->map(fn (PracticeAttempt $saved): array => [
                    'id' => $saved->id,
                    'version' => $saved->question_set_version,
                ])->all(),
            'recentResults' => PracticeAttempt::where('user_id', $request->user()->id)->where('lesson_id', $lesson->id)
                ->whereNotNull('completed_at')->where('id', '!=', $attempt?->id ?? '')
                ->latest('completed_at')->latest('id')->limit(12)->get(['id', 'question_set_version', 'completed_at'])
                ->map(fn (PracticeAttempt $saved): array => [
                    'id' => $saved->id, 'version' => $saved->question_set_version, 'completedAt' => $saved->completed_at,
                ])->all(),
            'recentResults' => PracticeAttempt::where('user_id', $request->user()->id)->where('lesson_id', $lesson->id)
                ->whereNotNull('completed_at')->where('id', '!=', $attempt?->id ?? '')
                ->latest('completed_at')->latest('id')->limit(12)->get(['id', 'question_set_version', 'completed_at'])
                ->map(fn (PracticeAttempt $saved): array => [
                    'id' => $saved->id, 'version' => $saved->question_set_version, 'completedAt' => $saved->completed_at,
                ])->all(),
        ]]);
    }

    public function start(Request $request, Lesson $lesson): JsonResponse
    {
        abort_if($lesson->retired_at, 410, 'This lesson is archived. You can open an existing attempt.');
        $latest = $request->validate(['latest' => ['sometimes', 'boolean']])['latest'] ?? true;
        $version = $this->latestVersion($lesson->id);
        $attempt = PracticeAttempt::where('user_id', $request->user()->id)->where('lesson_id', $lesson->id)
            ->where('status', 'in_progress')
            ->when($latest, fn ($query) => $query->where('question_set_version', $version)
                ->where('feedback_mode', $version < 3 ? null : $this->feedbackMode($lesson)))
            ->latest('created_at')->latest('id')->first();
        if (! $attempt) {
            abort_if($version === 0, 409, 'This lesson does not have a practice question set.');
            $attempt = PracticeAttempt::create([
                'user_id' => $request->user()->id, 'lesson_id' => $lesson->id,
                'status' => 'in_progress', 'question_set_version' => $version,
                'feedback_mode' => $version < 3 ? null : $this->feedbackMode($lesson),
            ]);
        }

        return response()->json(['data' => $this->attemptPayload($attempt)], 201);
    }

    public function respond(Request $request, PracticeAttempt $attempt, LessonQuestion $question): JsonResponse
    {
        $this->authorizeAttempt($request, $attempt);
        abort_unless($question->lesson_id === $attempt->lesson_id, 422, 'Question does not belong to this attempt.');
        abort_unless((int) $question->version === (int) $attempt->question_set_version, 409, 'Question version does not belong to this attempt.');
        $validated = $request->validate([
            'response' => ['required', 'array'],
            'response.text' => ['nullable', 'string', 'max:30000'],
            'response.code' => ['nullable', 'string', 'max:16000'],
            'response.selected' => ['nullable', 'array', 'max:8'],
            'response.selected.*' => ['string', 'max:8'],
            'submit' => ['sometimes', 'boolean'],
        ]);
        $submit = (bool) ($validated['submit'] ?? false);
        $question->load(['options', 'criteria']);
        $responseValue = $this->responseValue($question, $validated['response'], $submit);
        $record = DB::transaction(function () use ($attempt, $question, $submit, $responseValue): QuestionResponse {
            $locked = PracticeAttempt::lockForUpdate()->findOrFail($attempt->id);
            abort_if($locked->status !== 'in_progress', 409, 'Completed attempts cannot be changed. Start a retry.');
            $record = $locked->responses()->firstOrNew(['lesson_question_id' => $question->id]);
            if ($record->submitted_at !== null) {
                abort_unless($submit && $record->response === $responseValue, 409, 'This answer was already submitted.');

                return $record;
            }
            [$score, $feedback] = $submit ? $this->grade($question, $responseValue, $locked) : [null, null];
            $record->fill(['response' => $responseValue, 'score' => $score, 'feedback' => $feedback, 'submitted_at' => $submit ? now() : null])->save();

            return $record;
        });
        if (($record->feedback['state'] ?? null) === 'pending') {
            try {
                EvaluatePracticeResponse::dispatch($record->id);
            } catch (Throwable $error) {
                report($error);
                (new EvaluatePracticeResponse($record->id))->failed();
            }
            $record->refresh();
        }

        return response()->json(['data' => $this->responsePayload($record, $this->sealed($attempt))]);
    }

    public function complete(Request $request, PracticeAttempt $attempt): JsonResponse
    {
        $this->authorizeAttempt($request, $attempt);
        $attempt = DB::transaction(function () use ($attempt): PracticeAttempt {
            $locked = PracticeAttempt::lockForUpdate()->findOrFail($attempt->id);
            if ($locked->completed_at !== null) {
                return $locked;
            }
            $required = LessonQuestion::where('lesson_id', $locked->lesson_id)
                ->where('version', $locked->question_set_version)->where('is_required', true)->get(['id', 'weight', 'type', 'version']);
            $responses = $locked->responses()->whereNotNull('submitted_at')->get()->keyBy('lesson_question_id');
            abort_if($required->contains(fn ($question): bool => ! $responses->has($question->id)), 422, 'Submit every required question before completing the lesson.');
            $grade = $locked->feedback_mode !== null ? PracticeGrade::summarize($locked, $required) : null;
            $score = $grade === null
                ? (int) round($required->sum(fn ($question): int => ((int) $responses[$question->id]->score) * $question->weight) / max(1, $required->sum('weight')))
                : $grade['score'];
            $locked->update([
                'score' => $score, 'status' => 'passed', 'completed_at' => now(),
                'planner_submitted_at' => StudyPlanner::timestamp(),
            ]);
            PlannerPractice::record($locked, $grade);

            return $locked;
        }, 3);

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

    private function responseValue(LessonQuestion $question, array $input, bool $submit): array
    {
        if (in_array($question->type, ['single_choice', 'multiple_choice'], true)) {
            $selected = array_values(array_unique($input['selected'] ?? []));
            sort($selected);
            abort_if(array_diff($selected, $question->options->pluck('option_key')->all()) !== [], 422, 'Select an option from this question.');
            abort_if(count($selected) > 1 && $question->type === 'single_choice', 422, 'Select one answer.');
            abort_if($submit && $selected === [], 422, 'Select an answer before submitting.');

            return ['selected' => $selected];
        }
        $field = ($question->artifact['kind'] ?? null) === 'php-practice' ? 'code' : 'text';
        $value = (string) ($input[$field] ?? '');
        abort_if($submit && trim($value) === '', 422, 'Write an answer before submitting.');

        return [$field => $value];
    }

    private function grade(LessonQuestion $question, array $response, PracticeAttempt $attempt): array
    {
        $selected = array_values(array_unique($response['selected'] ?? []));
        sort($selected);
        if (in_array($question->type, ['single_choice', 'multiple_choice'], true)) {
            $correct = $question->options->where('is_correct', true)->pluck('option_key')->sort()->values()->all();
            $score = $selected === $correct ? 100 : 0;
            return [$score, $this->feedback($question, $score, $score === 100 ? ['You selected the right answer.'] : [], [])];
        }

        if ($attempt->feedback_mode !== null) {
            $criteria = PracticeRubric::for($question);
            $configured = config('assessment.driver') === 'openai' && filled(config('assessment.openai.key'));
            $state = array_key_exists('code', $response) ? (isset($question->artifact['localRun']) ? 'local' : 'browser')
                : ($configured && $criteria !== [] ? 'pending' : 'ungraded');

            return [null, array_replace($this->feedback($question, null, [], []), ['state' => $state, 'criteria' => $criteria])];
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

    private function feedback(LessonQuestion $question, ?int $score, array $strengths, array $gaps): array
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

    private function feedbackMode(Lesson $lesson): string
    {
        return str_starts_with((string) $lesson->legacy_key, 'track-exam:') ? 'sealed' : 'immediate';
    }

    private function modeForAttempt(PracticeAttempt $attempt): string
    {
        return $attempt->feedback_mode ?? ($attempt->question_set_version >= 3 ? 'sealed' : 'immediate');
    }

    private function sealed(PracticeAttempt $attempt): bool
    {
        return $attempt->completed_at === null && $this->modeForAttempt($attempt) === 'sealed';
    }

    private function responsePayload(QuestionResponse $response, bool $sealed): array
    {
        return [
            'value' => $response->response, 'score' => $sealed ? null : $response->score,
            'submitted' => $response->submitted_at !== null,
            'feedback' => $response->submitted_at && ! $sealed ? $response->feedback : null,
        ];
    }

    private function attemptPayload(PracticeAttempt $attempt): array
    {
        $submitted = $attempt->responses()->whereNotNull('submitted_at')->count();
        $total = LessonQuestion::where('lesson_id', $attempt->lesson_id)
            ->where('version', $attempt->question_set_version)->where('is_required', true)->count();
        $grade = $attempt->feedback_mode !== null && $attempt->completed_at ? PracticeGrade::summarize($attempt) : null;

        return [
            'id' => $attempt->id, 'status' => $attempt->status, 'score' => $attempt->score,
            'submitted' => $submitted, 'total' => $total, 'passed' => $attempt->status === 'passed',
            'answersUnlocked' => $attempt->completed_at !== null, 'questionSetVersion' => (int) $attempt->question_set_version,
            'feedbackMode' => $this->modeForAttempt($attempt),
            'plannerOutcome' => PlannerPractice::outcome($attempt, $grade),
            ...($grade ?? []),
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
        $sealed = ! $attempt || $this->sealed($attempt);
        $guided = $version >= 8 ? GuidedLesson::find($lesson->legacy_key) : null;
        $hint = ($guided['teaching']['focusedPractice'] ?? false) && $guided['examVersion'] === $version ? $guided['hint'] : null;

        return [
            'lessonId' => $lesson->id, 'version' => $version,
            'feedbackMode' => $attempt ? $this->modeForAttempt($attempt) : $this->feedbackMode($lesson),
            'attempt' => $attempt ? $this->attemptPayload($attempt) : null,
            'questions' => $questions->map(fn (LessonQuestion $question): array => [
                'id' => $question->id, 'slug' => $question->slug, 'type' => $question->type,
                'difficulty' => $question->difficulty, 'title' => $question->title,
                'prompt' => $question->prompt, 'context' => $question->context,
                'learningSectionKey' => $question->learning_section_key,
                'hint' => ($question->artifact['kind'] ?? null) === 'php-practice' ? $hint : null,
                'artifact' => $question->artifact, 'required' => $question->is_required,
                'weight' => $attempt?->feedback_mode !== null ? PracticeGrade::weight($question) : $question->weight,
                'position' => $question->position,
                'options' => ($attempt
                    ? $question->options->sortBy(fn ($option): string => hash_hmac('sha256', $option->option_key, $attempt->id.':'.$question->id))
                    : ($version >= 3 ? collect() : $question->options))->map(fn ($option): array => [
                    'key' => $option->option_key, 'text' => $option->text,
                ])->values(),
                'response' => ($response = $responses->get($question->id)) ? $this->responsePayload($response, $sealed) : null,
            ])->values(),
        ];
    }
}
