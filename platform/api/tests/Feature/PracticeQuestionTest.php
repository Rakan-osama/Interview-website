<?php

namespace Tests\Feature;

use App\Domain\Curriculum\GuidedLesson;
use App\Models\User;
use Database\Seeders\PracticeQuestionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

final class PracticeQuestionTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_lesson_has_a_six_question_progressive_set_without_answer_leakage(): void
    {
        $this->seed();
        $latestVersions = DB::table('lesson_questions')->selectRaw('lesson_id, MAX(version) AS version')->groupBy('lesson_id');
        $latestQuestionCount = DB::table('lesson_questions')
            ->joinSub($latestVersions, 'latest', function ($join): void {
                $join->on('latest.lesson_id', '=', 'lesson_questions.lesson_id')->on('latest.version', '=', 'lesson_questions.version');
            })
            ->join('lessons', 'lessons.id', '=', 'lesson_questions.lesson_id')
            ->whereNull('lessons.retired_at')->count();
        $this->assertSame(DB::table('lessons')->whereNull('retired_at')->pluck('legacy_key')
            ->sum(fn ($key) => count(GuidedLesson::find($key)['questions'])), $latestQuestionCount);
        $this->assertSame(0, DB::table('lessons')->whereNull('retired_at')->whereNotExists(function ($query): void {
            $query->selectRaw('1')->from('lesson_questions')->whereColumn('lesson_questions.lesson_id', 'lessons.id');
        })->count());

        $user = User::factory()->create();
        $lesson = $this->legacyFixture();
        $payload = $this->actingAs($user)->getJson("/api/v1/lessons/{$lesson->id}/questions")
            ->assertOk()->assertJsonCount(6, 'data.questions')->json('data');
        $this->assertNull($payload['attempt']);
        foreach ($payload['questions'] as $question) {
            $this->assertArrayNotHasKey('answer', $question);
            foreach ($question['options'] as $option) {
                $this->assertArrayNotHasKey('correct', $option);
                $this->assertArrayNotHasKey('rationale', $option);
            }
        }
    }

    public function test_mixed_questions_grade_immediately_complete_at_seventy_and_unlock_answers(): void
    {
        $this->seed();
        $user = User::factory()->create();
        $lesson = $this->legacyFixture();
        $this->actingAs($user)->getJson("/api/v1/lessons/{$lesson->id}/answers")->assertForbidden();
        $attempt = $this->actingAs($user)->postJson("/api/v1/lessons/{$lesson->id}/practice-attempts")
            ->assertCreated()->json('data');

        $questions = DB::table('lesson_questions')->where('lesson_id', $lesson->id)->orderBy('position')->get();
        foreach ($questions as $question) {
            if (in_array($question->type, ['single_choice', 'multiple_choice'], true)) {
                $selected = DB::table('question_options')->where('lesson_question_id', $question->id)
                    ->where('is_correct', true)->orderBy('position')->pluck('option_key')->all();
                $response = ['selected' => $selected];
            } else {
                $answer = json_decode($question->answer, true, flags: JSON_THROW_ON_ERROR);
                $response = ['text' => $answer['detailed']];
            }
            $this->putJson("/api/v1/practice-attempts/{$attempt['id']}/responses/{$question->id}", [
                'response' => $response, 'submit' => true,
            ])->assertOk()->assertJsonPath('data.submitted', true)->assertJsonStructure(['data' => ['score', 'feedback' => ['answer', 'strengths', 'gaps']]]);
        }

        $completed = $this->postJson("/api/v1/practice-attempts/{$attempt['id']}/complete")
            ->assertOk()->json('data');
        $this->assertGreaterThanOrEqual(70, $completed['score']);
        $this->assertTrue($completed['passed']);
        $this->actingAs($user)->getJson("/api/v1/lessons/{$lesson->id}/answers")
            ->assertOk()->assertJsonCount(6, 'data.questions')->assertJsonStructure(['data' => ['questions' => [['answer' => ['direct', 'reasoning', 'detailed', 'commonMistake']]]]]);
    }

    public function test_incomplete_attempt_cannot_complete_and_retry_keeps_history(): void
    {
        $this->seed();
        $user = User::factory()->create();
        $lesson = $this->legacyFixture();
        $attempt = $this->actingAs($user)->postJson("/api/v1/lessons/{$lesson->id}/practice-attempts")->json('data');
        $this->postJson("/api/v1/practice-attempts/{$attempt['id']}/complete")->assertUnprocessable();
        $this->assertDatabaseHas('practice_attempts', ['id' => $attempt['id'], 'status' => 'in_progress']);
    }

    public function test_answering_every_required_question_completes_the_lesson_regardless_of_score(): void
    {
        $this->seed();
        $user = User::factory()->create();
        $lesson = $this->legacyFixture();
        $attempt = $this->actingAs($user)->postJson("/api/v1/lessons/{$lesson->id}/practice-attempts")
            ->assertCreated()->json('data');

        $questions = DB::table('lesson_questions')->where('lesson_id', $lesson->id)->orderBy('position')->get();
        foreach ($questions as $question) {
            $response = in_array($question->type, ['single_choice', 'multiple_choice'], true)
                ? ['selected' => [DB::table('question_options')->where('lesson_question_id', $question->id)->where('is_correct', false)->value('option_key')]]
                : ['text' => 'submitted'];
            $this->putJson("/api/v1/practice-attempts/{$attempt['id']}/responses/{$question->id}", [
                'response' => $response, 'submit' => true,
            ])->assertOk()->assertJsonPath('data.submitted', true);
        }

        $this->postJson("/api/v1/practice-attempts/{$attempt['id']}/complete")
            ->assertOk()
            ->assertJsonPath('data.score', 0)
            ->assertJsonPath('data.passed', true);
        $this->getJson("/api/v1/lessons/{$lesson->id}")
            ->assertOk()
            ->assertJsonPath('data.completed', true);
    }

    public function test_old_attempts_keep_their_immutable_question_set_when_a_new_version_is_seeded(): void
    {
        $this->seed();
        $user = User::factory()->create();
        $lesson = $this->legacyFixture();
        DB::table('lesson_questions')->where('lesson_id', $lesson->id)->update(['version' => 1]);

        $oldAttempt = $this->actingAs($user)->postJson("/api/v1/lessons/{$lesson->id}/practice-attempts")
            ->assertCreated()->assertJsonPath('data.questionSetVersion', 1)->json('data');
        $oldQuestionIds = $this->getJson("/api/v1/practice-attempts/{$oldAttempt['id']}")
            ->assertOk()->assertJsonPath('data.version', 1)->json('data.questions.*.id');

        $this->seed(PracticeQuestionSeeder::class);
        $currentVersion = GuidedLesson::find($lesson->legacy_key)['examVersion'];
        DB::table('practice_attempts')->where('id', $oldAttempt['id'])->update(['status' => 'needs_work', 'completed_at' => now()]);
        $newAttempt = $this->postJson("/api/v1/lessons/{$lesson->id}/practice-attempts")
            ->assertCreated()->assertJsonPath('data.questionSetVersion', $currentVersion)->json('data');
        $newQuestionIds = $this->getJson("/api/v1/practice-attempts/{$newAttempt['id']}")
            ->assertOk()->assertJsonPath('data.version', $currentVersion)->json('data.questions.*.id');

        $this->assertNotSame($oldQuestionIds, $newQuestionIds);
        $this->getJson("/api/v1/practice-attempts/{$oldAttempt['id']}")
            ->assertOk()->assertJsonPath('data.version', 1)->assertJsonPath('data.questions.0.id', $oldQuestionIds[0]);
    }

    private function legacyFixture(): object
    {
        $lesson = DB::table('lessons')->where('legacy_key', '5-9')->first();
        DB::table('lesson_questions')->where('lesson_id', $lesson->id)->update(['version' => 2]);
        $writtenQuestions = DB::table('lesson_questions')->where('lesson_id', $lesson->id)->where('position', '>=', 4)->get();
        foreach ($writtenQuestions as $written) {
            $answer = json_decode($written->answer, true, flags: JSON_THROW_ON_ERROR);
            DB::table('question_rubric_criteria')->where('lesson_question_id', $written->id)->update([
                'evidence_terms' => json_encode([trim($answer['detailed'])], JSON_THROW_ON_ERROR),
            ]);
        }
        $question = DB::table('lesson_questions')->where('lesson_id', $lesson->id)->where('position', 0)->first();
        DB::table('lesson_questions')->where('id', $question->id)->update(['type' => 'multiple_choice']);
        $extraOption = DB::table('question_options')->where('lesson_question_id', $question->id)
            ->where('is_correct', false)->orderBy('position')->value('id');
        DB::table('question_options')->where('id', $extraOption)->update(['is_correct' => true]);

        return $lesson;
    }
}
