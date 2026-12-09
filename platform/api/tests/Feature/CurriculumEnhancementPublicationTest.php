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
