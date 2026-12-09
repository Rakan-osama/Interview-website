<?php

namespace App\Jobs;

use App\Application\Learning\PlannerPractice;
use App\Domain\Assessment\PracticeGrade;
use App\Domain\Assessment\PracticeRubric;
use App\Infrastructure\AI\OpenAIAnswerEvaluator;
use App\Models\LessonQuestion;
use App\Models\PracticeAttempt;
use App\Models\QuestionResponse;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Throwable;

final class EvaluatePracticeResponse implements ShouldQueue, ShouldBeUnique
{
    use Queueable;

    public int $tries = 1;

    public int $uniqueFor = 180;

    public function __construct(public readonly string $responseId) {}

    public function uniqueId(): string
    {
        return $this->responseId;
    }

    public function handle(OpenAIAnswerEvaluator $evaluator): void
    {
        $response = QuestionResponse::find($this->responseId);
        if (($response?->feedback['state'] ?? null) !== 'pending') {
            return;
        }

        try {
            $question = LessonQuestion::with('criteria')->findOrFail($response->lesson_question_id);
            $rubric = collect(PracticeRubric::for($question))->keyBy('id');
            $result = $evaluator->evaluatePrompt([
                'question' => $question->prompt,
                'context' => $question->context,
                'artifact' => $question->artifact,
                'model_answer' => $question->answer['detailed'],
                'rubric' => $rubric->values()->all(),
                'candidate_answer' => $response->response['text'],
            ]);
            $returned = collect($result->criteria)->keyBy('criterion_id');
            if ($returned->count() !== count($result->criteria) || $returned->keys()->sort()->values()->all() !== $rubric->keys()->sort()->values()->all()) {
                throw new RuntimeException('Assessment returned unexpected rubric criteria.');
            }
            $earned = 0;
            $criteria = [];
            foreach ($rubric as $id => $criterion) {
                $mark = $returned[$id];
                if (! is_int($mark['score'] ?? null) || $mark['score'] < 0 || $mark['score'] > 100
                    || ! is_string($mark['evidence'] ?? null) || ! is_string($mark['feedback'] ?? null)) {
                    throw new RuntimeException('Assessment returned an invalid criterion score.');
                }
                $earned += $mark['score'] * $criterion['weight'];
                $criteria[] = [
                    'label' => $criterion['label'], 'description' => $criterion['description'], 'score' => $mark['score'],
                    'evidence' => $mark['evidence'], 'feedback' => $mark['feedback'],
                ];
            }
            $score = (int) round($earned / $rubric->sum('weight'));
            $this->settle($score, [
                'state' => 'graded', 'score' => $score, 'criteria' => $criteria,
                'strengths' => $result->strengths, 'gaps' => $result->gaps,
            ]);
        } catch (Throwable $error) {
            report($error);
            $this->failed();
        }
    }

    public function failed(): void
    {
        $this->settle(null, ['state' => 'ungraded']);
    }

    private function settle(?int $score, array $feedback): void
    {
        $attemptId = QuestionResponse::whereKey($this->responseId)->value('practice_attempt_id');
        DB::transaction(function () use ($attemptId, $score, $feedback): void {
            $attempt = PracticeAttempt::lockForUpdate()->find($attemptId);
            $response = $attempt?->responses()->find($this->responseId);
            if (($response?->feedback['state'] ?? null) !== 'pending') {
                return;
            }
            $response->update(['score' => $score, 'feedback' => array_replace($response->feedback, $feedback)]);
            if ($attempt->completed_at) {
                $grade = PracticeGrade::summarize($attempt);
                $attempt->update(['score' => $grade['score']]);
                PlannerPractice::record($attempt, $grade);
            }
        }, 3);
    }
}
