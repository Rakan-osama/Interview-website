<?php

namespace Tests\Feature;

use App\Domain\Curriculum\Catalog\CurriculumCatalog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

final class CurriculumLearningPathTest extends TestCase
{
    use RefreshDatabase;

    public function test_grouped_catalog_and_moved_lessons_keep_the_same_identity(): void
    {
        $this->seed();
        $this->actingAs(User::factory()->create());
        $tracks = collect($this->getJson('/api/v1/tracks')->assertOk()->json('data'));
        $this->assertSame([
            'php', 'oop', 'solid', 'laravel', 'patterns', 'system-design', 'sql', 'apis', 'problem-solving', 'security',
            'computing', 'delivery', 'feature-design', 'commerce', 'engineering-practice',
        ], $tracks->pluck('section.slug')->unique()->values()->all());
        $this->assertEqualsCanonicalizing(
            collect(app(CurriculumCatalog::class)->lessons())->pluck('legacyKey')->all(),
            $tracks->pluck('lessons')->flatten(1)->pluck('legacyKey')->all(),
        );
        $this->assertSame(['1-1', '1-4', '1-2', '1-5', '1-0'], array_column(
            $tracks->firstWhere('slug', 'solid-principles')['lessons'],
            'legacyKey',
        ));
        $patterns = $tracks->where('section.slug', 'patterns')->values();
        $this->assertSame(['Creational Patterns', 'Structural Patterns', 'Behavioral Patterns', 'Applied Design Patterns'], $patterns->pluck('title')->all());
        $this->assertSame([5, 7, 11], $patterns->take(3)->map(fn (array $track): int => count($track['lessons']))->all());
        $sql = $tracks->where('section.slug', 'sql')->values();
        $this->assertSame(['SQL Fundamentals', 'Relational Data Modeling', 'Database Performance', 'Database Internals'], $sql->pluck('title')->all());
        $this->assertSame(['sql-foundation:crud', 'sql-foundation:select'], array_slice(array_column($sql->first()['lessons'], 'legacyKey'), 0, 2));
        $laravel = $tracks->where('section.slug', 'laravel')->values();
        $this->assertCount(26, $laravel);
        foreach ($laravel as $track) {
            $this->assertStringStartsWith('Laravel ', $track['title']);
            $lessons = collect($track['lessons']);
            $this->assertGreaterThanOrEqual(2, $lessons->count());
            $this->assertSame($lessons->last()['id'], $lessons->where('isTrackExam', true)->sole()['id']);
        }
        $this->assertSame('laravel-architecture', $laravel->first()['slug']);
        $this->assertSame('laravel-deployment', $laravel->last()['slug']);
        $this->getJson('/api/v1/tracks/laravel-routing-validation-11')->assertOk()->assertJsonPath('data.slug', 'laravel-routing');

        $lesson = DB::table('lessons')->where('legacy_key', '11-1')->first();
        $oldPath = '/tracks/laravel-routing-validation-11/lessons/'.$lesson->slug;
        $currentPath = '/tracks/laravel-validation/lessons/'.$lesson->slug;
        foreach ([$oldPath, $currentPath] as $url) {
            $this->getJson('/api/v1'.$url)->assertOk()->assertJsonPath('data.id', $lesson->id)
                ->assertJsonPath('data.canonicalPath', $currentPath)->assertJsonPath('data.retiredFrom', null);
        }
        $this->getJson('/api/v1/tracks/laravel-eloquent/lessons/'.$lesson->slug)->assertNotFound();
        $attempt = $this->postJson('/api/v1/lessons/'.$lesson->id.'/practice-attempts')->assertCreated()->json('data.id');
        $this->getJson('/api/v1/lessons/'.$lesson->id.'/questions?attempt='.$attempt)->assertOk()
            ->assertJsonPath('data.attempt.id', $attempt)->assertJsonCount(6, 'data.questions');

        $routing = $laravel->firstWhere('slug', 'laravel-routing');
        $exam = collect($routing['lessons'])->where('isTrackExam', true)->sole();
        $examPath = '/api/v1/tracks/laravel-routing/lessons/'.$exam['slug'];
        $publicLesson = $this->getJson($examPath)->assertOk()->assertJsonMissingPath('data.guidedLesson.questions');
        $publicContent = json_encode($publicLesson->json('data'), JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        $examQuestions = $this->getJson('/api/v1/lessons/'.$exam['id'].'/questions')->assertOk()
            ->assertJsonCount(6, 'data.questions')->json('data.questions');
        foreach ($examQuestions as $question) {
            $this->assertStringNotContainsString($question['prompt'], $publicContent);
        }
    }
}
