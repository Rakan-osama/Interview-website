<?php

namespace Tests\Feature;

use App\Domain\Curriculum\Catalog\CurriculumCatalog;
use App\Domain\Curriculum\InterviewCoverage;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Symfony\Component\Process\Process;
use Tests\TestCase;

final class InterviewCoverageTest extends TestCase
{
    use RefreshDatabase;

    public function test_published_interview_topics_have_sources_active_anchors_and_exam_review_links(): void
    {
        $this->seed();
        $this->actingAs(User::factory()->create());

        $catalog = app(CurriculumCatalog::class);
        $coverage = app(InterviewCoverage::class);
        $this->assertSame([], $coverage->validate($catalog->lessons()));

        $allTopics = [];
        $reviewLists = [];
        foreach (Lesson::with('track')->whereNull('retired_at')->get() as $lesson) {
            $content = $lesson->learning_content;
            if (str_starts_with($lesson->legacy_key, 'track-exam:')) {
                $reviewLists[] = $content['interviewExamTopics'];
                $this->assertNotEmpty($content['interviewExamTopics']);

                continue;
            }
            $topics = $content['interviewTopics'];
            $this->assertGreaterThanOrEqual(2, count($topics));
            foreach ($topics as $topic) {
                $this->assertArrayNotHasKey($topic['id'], $allTopics);
                $this->assertStringStartsWith('https://', $topic['source']['url']);
                $this->assertNotEmpty($topic['source']['version']);
                $allTopics[$topic['id']] = [
                    'href' => "/tracks/{$lesson->track->slug}/lessons/{$lesson->slug}#{$topic['id']}",
                    'related' => $topic['related'] ?? null,
                ];
                if (($topic['example']['language'] ?? null) === 'php') {
                    $code = new Process([PHP_BINARY, '-r', $topic['example']['code']]);
                    $code->mustRun();
                    $this->assertSame($topic['example']['expected'], trim($code->getOutput()));
                }
            }
        }
        $this->assertCount(29, $reviewLists);
        foreach (array_merge(array_column($allTopics, 'related'), ...$reviewLists) as $link) {
            if ($link !== null) {
                $this->assertSame($allTopics[$link['id']]['href'], $link['href']);
            }
        }

        $base = '/api/v1/tracks/oop-solid-1';
        $abstraction = $this->getJson($base.'/lessons/what-is-abstraction-0')->assertOk();
        $headings = collect($abstraction->json('data.learningContent.interviewTopics'))->keyBy('id');
        foreach ([
            'meaning', 'contract', 'interface', 'abstract-class', 'interface-vs-abstract', 'type-hints', 'dynamic-dispatch',
            'polymorphism', 'coupling', 'advantages', 'costs', 'over-abstraction', 'leaky-abstraction', 'wrong-abstraction',
            'quality', 'testing', 'solid', 'dependency-management', 'levels', 'four-pillars', 'when-to-use',
        ] as $id) {
            $this->assertTrue($headings->has('interview-2-0-'.$id));
        }
        $this->assertSame('Abstract class', $headings['interview-2-0-interface-vs-abstract']['table']['columns'][2]);
        $this->getJson($base)->assertOk()->assertJsonFragment([
            'id' => 'interview-2-0-contract', 'title' => 'Structural and behavioral contracts', 'level' => 'junior',
        ]);
        $this->getJson('/api/v1/competencies/junior-backend')->assertOk()->assertJsonFragment([
            'id' => 'interview-2-0-interface', 'title' => 'Interface and implements', 'level' => 'junior',
        ]);
        $this->getJson('/api/v1/tracks/abstraction-interfaces-2/lessons/contract-compatibility-2?history=1')
            ->assertOk()->assertJsonPath('data.archive.studyTopic.id', 'interview-2-0-contract');
    }
}
