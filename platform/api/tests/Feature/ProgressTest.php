<?php

namespace Tests\Feature;

use App\Models\Lesson;
use App\Models\Track;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class ProgressTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_is_private_and_reports_user_progress(): void
    {
        $this->getJson('/api/v1/me/dashboard')->assertUnauthorized();
        [$user, $lesson] = $this->learnerAndLesson();
        DB::table('attempts')->insert([
            'id' => (string) Str::ulid(), 'user_id' => $user->id, 'lesson_id' => $lesson->id,
            'answer' => 'A sufficiently detailed migrated answer.', 'status' => 'completed', 'overall_score' => 80,
            'created_at' => now(), 'updated_at' => now(),
        ]);
        DB::table('bookmarks')->insert(['user_id' => $user->id, 'lesson_id' => $lesson->id, 'created_at' => now(), 'updated_at' => now()]);

        $this->actingAs($user)->getJson('/api/v1/me/dashboard')->assertOk()->assertJsonPath('data.completedLessons', 1)
            ->assertJsonPath('data.averageScore', 80)->assertJsonPath('data.bookmarkedLessons', 1);
    }

    public function test_dashboard_reports_current_mastery_gaps_recommendations_and_recent_activity(): void
    {
        [$user, $lesson] = $this->learnerAndLesson();
        $competencyId = (string) Str::ulid();
        $moduleId = (string) Str::ulid();
        DB::table('competencies')->insert([
            'id' => $competencyId, 'slug' => 'engineering-foundations', 'title' => 'Engineering foundations',
            'summary' => 'Core reasoning skills.', 'outcomes' => json_encode(['Explain a guarantee']),
            'position' => 1, 'created_at' => now(), 'updated_at' => now(),
        ]);
        DB::table('competency_modules')->insert([
            'id' => $moduleId, 'competency_id' => $competencyId, 'module_key' => 'reasoning',
            'title' => 'Reasoning', 'summary' => 'Reason from evidence.', 'position' => 1,
            'created_at' => now(), 'updated_at' => now(),
        ]);
        DB::table('competency_module_lesson')->insert([
            'competency_module_id' => $moduleId, 'lesson_id' => $lesson->id, 'is_required' => true, 'position' => 1,
        ]);

        $foundationQuestion = (string) Str::ulid();
        $incidentQuestion = (string) Str::ulid();
        foreach ([
            [$foundationQuestion, 'foundation-answer', 'short_answer', 'foundation', 0],
            [$incidentQuestion, 'production-incident', 'production_incident', 'staff', 1],
        ] as [$id, $slug, $type, $difficulty, $position]) {
            DB::table('lesson_questions')->insert([
                'id' => $id, 'lesson_id' => $lesson->id, 'slug' => $slug, 'type' => $type,
                'difficulty' => $difficulty, 'title' => ucfirst(str_replace('_', ' ', $type)),
                'prompt' => 'Provide an evidence-based response.', 'answer' => json_encode(['direct' => 'Answer']),
                'is_required' => true, 'weight' => 50, 'position' => $position, 'version' => 2,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }
        $attemptId = (string) Str::ulid();
        DB::table('practice_attempts')->insert([
            'id' => $attemptId, 'user_id' => $user->id, 'lesson_id' => $lesson->id,
            'status' => 'needs_work', 'score' => 60, 'question_set_version' => 2,
            'completed_at' => now(), 'created_at' => now(), 'updated_at' => now(),
        ]);
        foreach ([[$foundationQuestion, 40], [$incidentQuestion, 90]] as [$questionId, $score]) {
            DB::table('question_responses')->insert([
                'id' => (string) Str::ulid(), 'practice_attempt_id' => $attemptId, 'lesson_question_id' => $questionId,
                'response' => json_encode(['text' => 'A submitted response with learner evidence.']),
                'score' => $score, 'feedback' => json_encode(['score' => $score]), 'submitted_at' => now(),
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }

        $response = $this->actingAs($user)->getJson('/api/v1/me/dashboard')->assertOk()
            ->assertJsonPath('data.summary.completedPracticeSets', 1)
            ->assertJsonPath('data.summary.practicePassRate', 0)
            ->assertJsonPath('data.performanceByType.0.key', 'short_answer')
            ->assertJsonPath('data.performanceByType.0.averageScore', 40)
            ->assertJsonPath('data.performanceByType.5.averageScore', 90)
            ->assertJsonPath('data.competencies.0.averageScore', 60)
            ->assertJsonPath('data.recommendations.0.kind', 'retry')
            ->assertJsonPath('data.recentAttempts.0.status', 'needs_work')
            ->assertJsonPath('data.momentum.questionsThisWeek', 2)
            ->assertJsonPath('data.analysisBasis.scoredQuestions', 2);

        $this->assertTrue(collect($response->json('data.improvementAreas'))->contains('key', 'question:short_answer'));
        $this->assertTrue(collect($response->json('data.strengths'))->contains('key', 'question:production_incident'));
    }

    public function test_browser_import_can_be_previewed_then_applied_once(): void
    {
        [$user] = $this->learnerAndLesson();
        $payload = ['progress' => [
            'attempts' => ['0-0' => ['answer' => 'Legacy answer', 'hits' => [true, false]]],
            'drafts' => ['0-0' => 'Legacy draft'], 'bookmarks' => ['0-0'],
        ]];
        $this->actingAs($user)->postJson('/api/v1/legacy-progress/import', $payload)->assertOk()
            ->assertJsonPath('data.mapped_lessons', 1);
        $this->assertDatabaseCount('attempts', 0);
        $this->actingAs($user)->postJson('/api/v1/legacy-progress/import', $payload + ['apply' => true])->assertOk()
            ->assertJsonPath('data.already_imported', false);
        $this->actingAs($user)->postJson('/api/v1/legacy-progress/import', $payload + ['apply' => true])->assertOk()
            ->assertJsonPath('data.already_imported', true);
        $this->assertDatabaseCount('attempts', 1);
    }

    private function learnerAndLesson(): array
    {
        $user = User::factory()->create();
        $track = Track::create(['slug' => 'progress', 'legacy_key' => 'progress-track', 'title' => 'Progress']);
        $lesson = Lesson::create([
            'track_id' => $track->id, 'slug' => 'first', 'legacy_key' => '0-0', 'title' => 'First',
            'explanation' => 'Explanation', 'interview_question' => 'Question?', 'model_answer' => 'Answer',
        ]);

        return [$user, $lesson];
    }
}
