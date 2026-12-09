<?php

namespace Tests\Unit;

use App\Infrastructure\AI\DeterministicRubricEvaluator;
use App\Models\Lesson;
use App\Models\RubricCriterion;
use Illuminate\Database\Eloquent\Collection;
use PHPUnit\Framework\TestCase;

class DeterministicRubricEvaluatorTest extends TestCase
{
    public function test_it_scores_expected_rubric_evidence_without_a_provider(): void
    {
        $lesson = new Lesson(['interview_question' => 'How?', 'model_answer' => 'Use idempotency.']);
        $criterion = new RubricCriterion(['label' => 'Safety', 'terms' => ['idempotency', 'transaction']]);
        $criterion->id = 'criterion-1';
        $lesson->setRelation('criteria', new Collection([$criterion]));
        $result = (new DeterministicRubricEvaluator)->evaluate($lesson, 'Use an idempotency key.');
        $this->assertSame(50, $result->overallScore);
        $this->assertSame('Safety', $result->gaps[0]);
        $this->assertSame('deterministic', $result->metadata['provider']);
        $this->assertFalse($result->metadata['establishes_mastery']);
        $this->assertSame('evidence_matching', $result->metadata['assessment_kind']);
    }

    public function test_keyword_only_and_negated_answers_are_not_claimed_as_understood(): void
    {
        $lesson = new Lesson;
        $criterion = new RubricCriterion(['label' => 'Safety', 'terms' => ['idempotency', 'transaction']]);
        $criterion->id = 'criterion-1';
        $lesson->setRelation('criteria', new Collection([$criterion]));
        foreach (['idempotency transaction', 'Do not use idempotency or a transaction.'] as $answer) {
            $result = (new DeterministicRubricEvaluator)->evaluate($lesson, $answer);
            $this->assertFalse($result->metadata['establishes_mastery']);
            $this->assertStringContainsString('matches alone do not verify understanding', $result->criteria[0]['feedback']);
        }
    }
}
