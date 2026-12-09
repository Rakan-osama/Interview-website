<?php

namespace Tests\Feature;

use App\Jobs\EvaluatePracticeResponse;
use App\Models\LessonQuestion;
use App\Models\PracticeAttempt;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

final class StudyPlannerTest extends TestCase
{
    use RefreshDatabase;

    private const ROOT = '/api/v1/me/planner';

    public function test_custom_tasks_persist_order_and_schedule_and_are_private(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $first = $this->custom('Write an isolation test', '2026-12-06');
        $second = $this->custom('Read the query plan', '2026-12-06');
        $this->patchJson(self::ROOT.'/tasks/'.$second['id'], $this->zone([
            'version' => $second['version'], 'date' => '2026-12-06', 'beforeId' => $first['id'],
        ]))->assertOk()->assertJsonPath('data.position', 0);
        $this->patchJson(self::ROOT.'/tasks/'.$first['id'], $this->zone([
            'version' => $first['version'], 'title' => 'Stale update',
        ]))->assertConflict();
        $this->getJson(self::ROOT.'?month=2026-12&timezone=Africa/Cairo')
            ->assertOk()->assertJsonPath('data.tasks.0.title', 'Read the query plan');
        $this->actingAs(User::factory()->create());
        $this->deleteJson(self::ROOT.'/tasks/'.$first['id'], $this->zone(['version' => 2]))->assertNotFound();
        $this->getJson(self::ROOT.'?month=2026-12&timezone=Africa/Cairo')->assertJsonCount(0, 'data.tasks');
        $this->getJson(self::ROOT.'?month=2026-12&timezone=Asia/Calcutta')->assertOk()
            ->assertJsonPath('data.timezone', 'Asia/Calcutta');
    }

    public function test_custom_completion_uses_actual_day_and_overdue_dates_move_on_request(): void
    {
        $this->travelTo(now()->setDate(2026, 12, 7)->setTime(22, 10));
        $this->actingAs(User::factory()->create());
        $task = $this->custom('Review wallet states', '2026-12-06');
        $this->getJson(self::ROOT.'?timezone=Africa/Cairo')->assertJsonPath('data.today', '2026-12-08')
            ->assertJsonPath('data.tasks.0.date', '2026-12-06');
        $this->postJson(self::ROOT.'/tasks/move-overdue', $this->zone())->assertNoContent();
        $this->patchJson(self::ROOT.'/tasks/'.$task['id'], $this->zone(['version' => 2, 'done' => true]))
            ->assertJsonPath('data.date', '2026-12-08')->assertJsonPath('data.completedDate', '2026-12-08');
        $this->patchJson(self::ROOT.'/tasks/'.$task['id'], $this->zone(['version' => 3, 'done' => false]))
            ->assertJsonPath('data.completedDate', null);
        $this->travelBack();
    }

    public function test_a_milestone_adds_its_steps_once_and_retains_their_completion(): void
    {
        $this->actingAs(User::factory()->create());
        DB::table('projects')->insert([
            'id' => (string) Str::ulid(), 'legacy_key' => '2', 'slug' => 'project-2',
            'title' => 'Wallet and payments', 'content' => '{}',
        ]);
        $body = $this->zone(['kind' => 'project', 'projectSlug' => 'project-2', 'milestoneId' => 'ledger']);
        $tasks = $this->postJson(self::ROOT.'/tasks', $body)->assertCreated()->assertJsonCount(2, 'data')->json('data');
        $this->patchJson(self::ROOT.'/tasks/'.$tasks[0]['id'], $this->zone(['version' => 1, 'done' => true]))->assertOk();
        $this->postJson(self::ROOT.'/tasks', $body)->assertCreated()->assertJsonCount(2, 'data');
        $this->assertDatabaseCount('study_tasks', 2);
        $this->getJson('/api/v1/projects/project-2')
            ->assertJsonPath('data.taskStatus.balance-model', 'done')->assertJsonPath('data.taskStatus.reserve-funds', 'planned');
    }

    public function test_passing_practice_completes_the_scheduled_lesson_and_deduplicates_history(): void
    {
        $this->travelTo(now()->setDate(2026, 12, 7)->setTime(18, 0));
        $user = User::factory()->create();
        $this->actingAs($user);
        $lesson = $this->lesson('isolation');
        $this->recordAttempt($user, $lesson, 75);
        $request = $this->zone(['kind' => 'lesson', 'lessonId' => $lesson, 'date' => '2026-12-07']);
        $this->travel(1)->seconds();
        $task = $this->postJson(self::ROOT.'/tasks', $request)->assertCreated()->json('data.0');
        $this->postJson(self::ROOT.'/tasks', $request)->assertJsonPath('data.0.id', $task['id']);
        $this->recordAttempt($user, $lesson, 69)->assertJsonPath('data.plannerOutcome', 'needs_work');
        $this->assertDatabaseHas('study_tasks', ['id' => $task['id'], 'completed_at' => null]);
        $this->recordAttempt($user, $lesson, 70)->assertJsonPath('data.plannerOutcome', 'passed');
        $this->getJson(self::ROOT.'?timezone=Africa/Cairo')->assertOk()
            ->assertJsonCount(1, 'data.practice')->assertJsonPath('data.practice.0.score', 75)
            ->assertJsonPath('data.tasks.0.completedDate', '2026-12-07');
        $this->travel(1)->days();
        $this->recordAttempt($user, $lesson, 83)->assertOk();
        $this->getJson(self::ROOT.'?timezone=Africa/Cairo')->assertJsonCount(2, 'data.practice');
        $this->travelBack();
    }

    public function test_delayed_grading_uses_submission_date_and_accepts_an_objective_grade(): void
    {
        $this->travelTo(now()->setDate(2026, 12, 7)->setTime(21, 50));
        $user = User::factory()->create();
        $this->actingAs($user);
        $lesson = $this->lesson('queues');
        $this->postJson(self::ROOT.'/tasks', $this->zone(['kind' => 'lesson', 'lessonId' => $lesson]))->assertCreated();
        $attempt = $this->attempt($user, $lesson, 70);
        $pending = $this->response($attempt, $lesson, 'short_answer', null, ['state' => 'pending']);
        $this->postJson('/api/v1/practice-attempts/'.$attempt->id.'/complete')
            ->assertJsonPath('data.plannerOutcome', 'pending');
        $this->assertDatabaseHas('study_tasks', ['lesson_id' => $lesson, 'completed_at' => null]);
        $this->travel(20)->minutes();
        (new EvaluatePracticeResponse($pending))->failed();
        $this->getJson('/api/v1/practice-attempts/'.$attempt->id)->assertJsonPath('data.attempt.gradeScope', 'objective')
            ->assertJsonPath('data.attempt.plannerOutcome', 'passed');
        $this->getJson(self::ROOT.'?timezone=Africa/Cairo')->assertOk()
            ->assertJsonPath('data.today', '2026-12-08')->assertJsonPath('data.practice.0.date', '2026-12-07')
            ->assertJsonPath('data.tasks.0.completedDate', '2026-12-07');
        $this->travelBack();
    }

    public function test_backfill_uses_eligible_historical_attempts_and_is_repeatable(): void
    {
        $user = User::factory()->create();
        $lesson = $this->lesson('legacy-practice');
        foreach (['2026-12-06' => 69, '2026-12-07' => 70] as $date => $score) {
            PracticeAttempt::create([
                'user_id' => $user->id, 'lesson_id' => $lesson, 'status' => 'passed',
                'score' => $score, 'completed_at' => "{$date} 15:00:00",
            ]);
        }
        $this->artisan('planner:backfill-practice')->assertSuccessful();
        $this->artisan('planner:backfill-practice')->assertSuccessful();
        $this->actingAs($user)->getJson(self::ROOT.'?month=2026-12&timezone=Africa/Cairo')
            ->assertOk()->assertJsonCount(1, 'data.practice')->assertJsonPath('data.practice.0.date', '2026-12-07');
    }

    private function custom(string $title, string $date): array
    {
        return $this->postJson(self::ROOT.'/tasks', $this->zone([
            'kind' => 'custom', 'id' => (string) Str::uuid(), 'title' => $title, 'date' => $date,
        ]))->assertCreated()->json('data.0');
    }

    private function zone(array $data = []): array
    {
        return $data + ['timezone' => 'Africa/Cairo'];
    }

    private function lesson(string $slug): string
    {
        $track = (string) Str::ulid();
        DB::table('tracks')->insert(['id' => $track, 'slug' => $slug, 'legacy_key' => $slug, 'title' => $slug]);
        $lesson = (string) Str::ulid();
        DB::table('lessons')->insert([
            'id' => $lesson, 'track_id' => $track, 'slug' => $slug, 'legacy_key' => $slug, 'title' => $slug,
            'explanation' => 'Example explanation', 'interview_question' => 'Example question', 'model_answer' => 'Example answer',
        ]);

        return $lesson;
    }

    private function recordAttempt(User $user, string $lesson, int $score): \Illuminate\Testing\TestResponse
    {
        $attempt = $this->attempt($user, $lesson, $score);

        return $this->postJson('/api/v1/practice-attempts/'.$attempt->id.'/complete');
    }

    private function attempt(User $user, string $lesson, int $score): PracticeAttempt
    {
        $attempt = PracticeAttempt::create(['user_id' => $user->id, 'lesson_id' => $lesson, 'feedback_mode' => 'immediate',
            'question_set_version' => 5, 'status' => 'in_progress']);
        $this->response($attempt, $lesson, 'single_choice', $score, []);

        return $attempt;
    }

    private function response(PracticeAttempt $attempt, string $lesson, string $type, ?int $score, array $feedback): string
    {
        $question = LessonQuestion::firstOrCreate(['lesson_id' => $lesson, 'version' => 5, 'slug' => $type], [
            'type' => $type, 'difficulty' => 'foundation', 'title' => 'Question', 'prompt' => 'Question?',
            'answer' => [], 'weight' => 50, 'is_required' => true, 'position' => $type === 'single_choice' ? 0 : 1,
        ]);

        return $attempt->responses()->create(['lesson_question_id' => $question->id, 'response' => [],
            'score' => $score, 'feedback' => $feedback, 'submitted_at' => now()])->id;
    }
}
