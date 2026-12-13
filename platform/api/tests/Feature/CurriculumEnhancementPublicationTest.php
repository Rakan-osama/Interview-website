<?php

namespace Tests\Feature;

use App\Domain\Curriculum\ContentFingerprint;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

final class CurriculumEnhancementPublicationTest extends TestCase
{
    use RefreshDatabase;

    public function test_publication_preserves_learners_history_and_editorial_review_until_content_changes(): void
    {
        $this->seed();
        $user = User::factory()->create();
        $lesson = DB::table('lessons')->where('legacy_key', '0-0')->first();
        $id = (string) Str::ulid();
        DB::table('draft_answers')->insert(['id' => $id, 'user_id' => $user->id, 'lesson_id' => $lesson->id, 'answer' => 'My independently written saved explanation of strict types.', 'version' => 1, 'created_at' => now(), 'updated_at' => now()]);
        $questions = DB::table('lesson_questions')->pluck('id')->all();
        $concept = DB::table('concepts')->where('slug', 'queues')->first();
        DB::table('content_reviews')->where('resource_type', 'concept')->where('resource_id', $concept->id)->update([
            'status' => 'editorial_reviewed', 'content_hash' => ContentFingerprint::for('concept', $concept->id), 'reviewer_id' => $user->id, 'reviewed_at' => now(),
        ]);
        $this->artisan('curriculum:enhance')->assertSuccessful();
        $this->assertDatabaseHas('draft_answers', ['id' => $id, 'lesson_id' => $lesson->id, 'answer' => 'My independently written saved explanation of strict types.']);
        $this->assertSame($lesson->id, DB::table('lessons')->where('legacy_key', '0-0')->value('id'));
        $this->assertSame(count($questions), DB::table('lesson_questions')->whereIn('id', $questions)->count());
        $this->assertSame('editorial_reviewed', ContentFingerprint::reviewStatus('concept', $concept->id));
        DB::table('concepts')->where('id', $concept->id)->update(['content' => str_replace('A queue stores', 'A durable queue stores', $concept->content)]);
        $this->assertSame('needs_update', ContentFingerprint::reviewStatus('concept', $concept->id));
        $this->artisan('curriculum:enhance')->assertSuccessful();
        $this->assertSame('editorial_reviewed', ContentFingerprint::reviewStatus('concept', $concept->id));
    }

    public function test_publication_rejects_same_version_option_and_rubric_drift(): void
    {
        $this->seed();
        $this->artisan('curriculum:report', ['--strict' => true])->assertSuccessful();
        foreach (['question_options' => 'rationale', 'question_rubric_criteria' => 'description'] as $table => $field) {
            $row = DB::table($table.' as c')->join('lesson_questions as q', 'q.id', '=', 'c.lesson_question_id')
                ->join('lessons as l', 'l.id', '=', 'q.lesson_id')->where('l.legacy_key', '0-0')
                ->orderByDesc('q.version')->first(['c.*']);
            $target = DB::table($table)->where('id', $row->id);
            $target->update([$field => 'Changed in place']);
            $this->artisan('curriculum:enhance', ['--dry-run' => true])->assertFailed();
            try {
                $this->artisan('curriculum:enhance')->run();
                $this->fail('Publication should reject an immutable set collision.');
            } catch (\RuntimeException $error) {
                $this->assertStringContainsString('Advance immutable question versions before publishing 0-0', $error->getMessage());
            }
            $this->assertSame('Changed in place', $target->value($field));
            $target->update([$field => $row->{$field}]);
        }
    }

    public function test_restored_patterns_keep_the_archived_identity_draft_and_question_history(): void
    {
        $this->seed();
        $user = User::factory()->create();
        $keys = ['10-2'];
        foreach ([
            'creational' => ['abstract-factory', 'prototype', 'singleton'],
            'structural' => ['bridge', 'composite', 'flyweight'],
            'behavioral' => ['interpreter', 'iterator', 'mediator', 'memento', 'template-method', 'visitor'],
        ] as $family => $names) {
            foreach ($names as $name) {
                $keys[] = "se:patterns-{$family}:{$name}";
            }
        }
        $archived = DB::table('lessons')->whereIn('legacy_key', $keys)->get();
        $this->assertCount(13, $archived);
        $target = DB::table('lessons')->where('legacy_key', 'se:patterns-creational:factory-method')->value('id');
        DB::table('lessons')->whereIn('id', $archived->pluck('id'))->update([
            'retired_at' => now(), 'retirement_reason' => 'Previously consolidated', 'superseded_by_lesson_id' => $target,
        ]);
        $history = DB::table('lesson_questions')->whereIn('lesson_id', $archived->pluck('id'))->pluck('id');
        $this->assertCount(78, $history);
        foreach ($archived as $lesson) {
            DB::table('draft_answers')->insert([
                'id' => (string) Str::ulid(), 'user_id' => $user->id, 'lesson_id' => $lesson->id,
                'answer' => "Prior explanation for {$lesson->slug}", 'version' => 2,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }
        $this->actingAs($user);
        $this->artisan('curriculum:enhance')->assertSuccessful();
        $this->assertSame(78, DB::table('lesson_questions')->whereIn('id', $history)->count());
        foreach ($archived as $lesson) {
            $this->assertDatabaseHas('lessons', ['id' => $lesson->id, 'legacy_key' => $lesson->legacy_key,
                'slug' => $lesson->slug, 'retired_at' => null, 'superseded_by_lesson_id' => null, 'retirement_reason' => null]);
            $track = DB::table('tracks')->where('id', $lesson->track_id)->value('slug');
            $this->getJson("/api/v1/tracks/{$track}/lessons/{$lesson->slug}?history=1")->assertOk()
                ->assertJsonPath('data.id', $lesson->id)
                ->assertJsonPath('data.learnerState.answer', "Prior explanation for {$lesson->slug}");
        }
    }

    public function test_published_catalog_contains_the_same_outcomes_and_cases_served_to_learners(): void
    {
        $this->seed();
        $this->actingAs(User::factory()->create());
        $tracks = collect($this->getJson('/api/v1/tracks')->assertOk()->json('data'))->keyBy('id');
        $outcomes = config('track_outcomes');
        $this->assertCount(count($outcomes), $tracks);
        foreach (DB::table('tracks')->whereIn('id', $tracks->keys())->get() as $track) {
            $this->assertSame($outcomes[$track->legacy_key], $track->description);
            $this->assertSame($track->description, $tracks[$track->id]['description']);
        }

        $reviews = require database_path('curriculum/focused-reviews.php');
        $lessons = DB::table('lessons')->whereNull('retired_at')->whereIn('legacy_key', array_keys($reviews))->get();
        $this->assertCount(21, $lessons);
        foreach ($lessons as $lesson) {
            [$objective, $question, $failure, $verification] = $reviews[$lesson->legacy_key];
            $this->assertSame($objective, $lesson->objective);
            $content = json_decode($lesson->learning_content, true, flags: JSON_THROW_ON_ERROR);
            $this->assertSame($question, $content['guidedQuestions'][1]['question']);
            $this->assertSame($verification, $content['production']['verification'][0]);
            $guided = $this->getJson('/api/v1/lessons/'.$lesson->id)->assertOk()->json('data.guidedLesson');
            $this->assertSame($objective, $guided['goal']);
            $this->assertContains(['question' => $question, 'guidance' => $failure.' '.$verification],
                $guided['teaching']['interview']['followUps']);
        }
    }

    public function test_role_paths_and_lesson_metadata_reuse_existing_lessons(): void
    {
        $this->seed();
        $this->actingAs(User::factory()->create());
        foreach (['junior-backend', 'mid-level-backend', 'senior-backend'] as $slug) {
            $this->getJson('/api/v1/competencies/'.$slug)->assertOk()->assertJsonCount(4, 'data.modules');
        }
        $lesson = DB::table('lessons')->where('legacy_key', '3-0')->first();
        $this->getJson('/api/v1/lessons/'.$lesson->id)->assertOk()->assertJsonPath('data.metadata.level', 'applied')->assertJsonStructure(['data' => ['metadata' => ['outcomes', 'prerequisites']]]);
        $this->artisan('curriculum:audit', ['--guided-complete' => true, '--teaching-complete' => true, '--practice-reviewed-complete' => true])->assertSuccessful();
    }
}
