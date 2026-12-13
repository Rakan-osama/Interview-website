<?php

namespace Tests\Unit;

use App\Domain\Curriculum\AuthoredConcepts;
use App\Domain\Curriculum\Catalog\CurriculumCatalog;
use App\Domain\Curriculum\Catalog\CurriculumValidator;
use App\Domain\Curriculum\CurriculumMetadata;
use App\Domain\Curriculum\GuidedLesson;
use App\Domain\Curriculum\TrackProjectCases;
use Tests\TestCase;

final class CurriculumEnhancementTest extends TestCase
{
    public function test_catalog_has_teaching_transfer_examples_and_acyclic_prerequisites(): void
    {
        $catalog = app(CurriculumCatalog::class);
        app(CurriculumValidator::class)->validate($catalog->lessons());
        $this->assertCount((require database_path('curriculum/inventory.php'))['lessons'], $catalog->lessons());
        $this->assertSame([], CurriculumMetadata::validate(CurriculumMetadata::all($catalog)));
        $this->assertCount(count($catalog->tracks()), TrackProjectCases::all($catalog));
        foreach ($catalog->lessons() as $definition) {
            $lesson = GuidedLesson::find($definition->legacyKey);
            if (str_starts_with($definition->legacyKey, 'track-exam:')) {
                continue;
            }
            $this->assertGreaterThanOrEqual(2, count($lesson['teaching']['sections']), $definition->legacyKey);
            $this->assertGreaterThanOrEqual(2, count(array_unique(array_column($lesson['teaching']['examples'], 'code'))), $definition->legacyKey);
        }
    }

    public function test_concept_definitions_are_independent_and_point_to_the_right_example_owner(): void
    {
        $this->assertSame('14-0', AuthoredConcepts::content('queues')['exampleLessonKey']);
        $this->assertStringContainsString('queue', AuthoredConcepts::content('queues')['definition']);
        $this->assertSame('6-0', AuthoredConcepts::content('webhook-inbox')['exampleLessonKey']);
        $this->assertStringContainsString('raw signed payload', AuthoredConcepts::content('webhook-inbox')['definition']);
        $this->assertSame('43-1', AuthoredConcepts::content('pricing-snapshot')['exampleLessonKey']);
        $this->assertStringContainsString('agreed amounts', AuthoredConcepts::content('pricing-snapshot')['definition']);
        $this->assertStringContainsString('single responsibility', AuthoredConcepts::content('solid')['definition']);
        foreach (AuthoredConcepts::definitions() as $slug => [$key, $definition]) {
            $this->assertNotNull(GuidedLesson::find($key), $slug);
            $this->assertStringNotContainsString('defines a specific engineering guarantee', $definition, $slug);
            $this->assertStringNotContainsString('is a deliberate engineering decision', $definition, $slug);
        }
    }

    public function test_missing_and_cyclic_prerequisites_are_rejected(): void
    {
        $this->assertSame(['Unknown prerequisite missing.'], CurriculumMetadata::validate(['a' => ['prerequisiteKeys' => ['missing']]]));
        $this->assertSame(['Prerequisite cycle at a.'], CurriculumMetadata::validate(['a' => ['prerequisiteKeys' => ['b']], 'b' => ['prerequisiteKeys' => ['a']]]));
    }

    public function test_foundation_questions_have_exact_rubrics_and_scoped_weights(): void
    {
        foreach (GuidedLesson::all() as $key => $lesson) {
            if (! str_starts_with($key, 'foundation:')) {
                continue;
            }
            $this->assertCount(6, $lesson['questions']);
            $this->assertSame(100, array_sum(array_column($lesson['questions'], 'weight')));
            foreach (array_slice($lesson['questions'], 4, null, true) as $position => $question) {
                $this->assertSame(100, array_sum(array_column($question['rubric'], 'weight')));
                $transfer = (require database_path('curriculum/foundation-transfers.php'))[substr($key, strlen('foundation:'))];
                $this->assertSame($position === 4 ? $transfer[1] : $question['answer']['direct'], $question['rubric'][0]['description']);
            }
        }
    }

    public function test_transfer_examples_change_the_inputs_and_exercise_assumptions(): void
    {
        $backtracking = GuidedLesson::find('foundation:backtracking');
        $this->assertStringContainsString('[7,-2,5]', $backtracking['questions'][4]['artifact']['content']);
        $this->assertStringContainsString('[7,-2] and [5]', $backtracking['questions'][4]['answer']['direct']);
        $this->assertStringContainsString('cost 5', GuidedLesson::find('foundation:dijkstra')['questions'][4]['answer']['direct']);
        $this->assertStringContainsString('1970', GuidedLesson::find('foundation:fx-quotes')['questions'][4]['answer']['direct']);
    }
}
