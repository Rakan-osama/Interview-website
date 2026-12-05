<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

final class PracticeFeedbackTest extends TestCase
{
    use RefreshDatabase;

    public function test_string_encoding_regression_task_accepts_php_and_keeps_previous_answers(): void
    {
        $this->seed();
        $user = User::factory()->create();
        $this->actingAs($user);
        $lesson = DB::table('lessons')->where('legacy_key', '0-17')->firstOrFail();
        $base = "/api/v1/lessons/{$lesson->id}";
        $oldQuestionId = (string) str()->ulid();
        $oldAttemptId = (string) str()->ulid();
        $oldQuestion = DB::table('lesson_questions')->where('lesson_id', $lesson->id)->where('version', 6)->where('position', 5)->firstOrFail();
        DB::table('lesson_questions')->insert(array_replace((array) $oldQuestion, [
            'id' => $oldQuestionId, 'version' => 5, 'title' => 'Prove the fix',
            'artifact' => json_encode(['kind' => 'code', 'language' => 'php', 'content' => '$fits = strlen($label) <= 6;'], JSON_THROW_ON_ERROR),
        ]));
        DB::table('practice_attempts')->insert([
            'id' => $oldAttemptId, 'user_id' => $user->id, 'lesson_id' => $lesson->id,
            'status' => 'in_progress', 'question_set_version' => 5, 'feedback_mode' => 'immediate',
            'created_at' => now(), 'updated_at' => now(),
        ]);
        DB::table('question_responses')->insert([
            'id' => (string) str()->ulid(), 'practice_attempt_id' => $oldAttemptId, 'lesson_question_id' => $oldQuestionId,
            'response' => json_encode(['text' => 'An earlier written answer.'], JSON_THROW_ON_ERROR),
            'submitted_at' => now(), 'created_at' => now(), 'updated_at' => now(),
        ]);
        $attempt = $this->postJson($base.'/practice-attempts', ['latest' => true])->assertCreated()
            ->assertJsonPath('data.questionSetVersion', 6)->json('data.id');
        $url = '/api/v1/practice-attempts/'.$attempt;
        $question = $this->getJson($url)->assertOk()
            ->assertJsonPath('data.questions.5.title', 'Write the regression tests')
            ->assertJsonPath('data.questions.5.artifact.kind', 'php-practice')
            ->assertJsonMissingPath('data.questions.5.answer.code')->json('data.questions.5');
        $this->putJson($url.'/responses/'.$question['id'], ['response' => ['text' => 'A prose answer.'], 'submit' => true])->assertUnprocessable();
        $this->putJson($url.'/responses/'.$question['id'], ['response' => ['code' => $question['artifact']['content']], 'submit' => true])
            ->assertOk()->assertJsonPath('data.feedback.state', 'browser')->assertJsonPath('data.value.code', $question['artifact']['content'])
            ->assertJsonStructure(['data' => ['feedback' => ['answer' => ['code']]]]);
        $this->getJson($base.'/questions?attempt='.$oldAttemptId)->assertOk()
            ->assertJsonPath('data.version', 5)->assertJsonPath('data.questions.0.response.value.text', 'An earlier written answer.');
    }

    public function test_new_lesson_attempt_explains_answers_and_keeps_browser_grades_separate(): void
    {
        $this->seed();
        $this->actingAs(User::factory()->create());
        $lesson = DB::table('lessons')->where('legacy_key', '0-16')->firstOrFail();
        $base = "/api/v1/lessons/{$lesson->id}";
        $attempt = $this->postJson($base.'/practice-attempts', ['latest' => true])->assertCreated()
            ->assertJsonPath('data.feedbackMode', 'immediate')->assertJsonPath('data.questionSetVersion', 7)->json('data.id');
        $url = '/api/v1/practice-attempts/'.$attempt;
        $questions = $this->getJson($url)->assertOk()->json('data.questions');
        $this->assertNull($questions[0]['response']);
        $this->assertArrayNotHasKey('answer', $questions[0]);
        $wrong = DB::table('question_options')->where('lesson_question_id', $questions[0]['id'])
            ->where('is_correct', false)->value('option_key');
        $this->putJson($url.'/responses/'.$questions[0]['id'], ['response' => ['selected' => [$wrong]], 'submit' => true])
            ->assertOk()->assertJsonPath('data.score', 0)->assertJsonCount(3, 'data.feedback.options');
        $code = $questions[4];
        $this->assertSame('php-practice', $code['artifact']['kind']);
        $this->putJson($url.'/responses/'.$code['id'], ['response' => ['code' => $code['artifact']['content'], 'score' => 100], 'submit' => true])
            ->assertOk()->assertJsonPath('data.score', null)->assertJsonPath('data.feedback.state', 'browser')
            ->assertJsonPath('data.value.code', $code['artifact']['content'])->assertJsonMissingPath('data.value.score');
        $written = $questions[5];
        $this->putJson($url.'/responses/'.$written['id'], ['response' => ['text' => '  '], 'submit' => true])->assertUnprocessable();
        $answer = ['response' => ['text' => 'An unrelated answer.'], 'submit' => true];
        $this->putJson($url.'/responses/'.$written['id'], $answer)->assertOk()
            ->assertJsonPath('data.feedback.state', 'ungraded')->assertJsonPath('data.score', null)
            ->assertJsonPath('data.feedback.criteria.0.label', 'Named compatibility');
        $this->putJson($url.'/responses/'.$written['id'], $answer)->assertOk();
        $this->getJson($url)->assertOk()->assertJsonPath('data.questions.5.response.feedback.state', 'ungraded');
    }

    public function test_provider_scores_question_specific_rubric_and_unavailable_grading_is_explicit(): void
    {
        $this->seed();
        config(['assessment.driver' => 'openai', 'assessment.openai.key' => 'test-only', 'queue.default' => 'sync']);
        Http::fake(['https://api.openai.com/v1/responses' => function (Request $request) {
            $input = json_decode($request['input'], true, flags: JSON_THROW_ON_ERROR);
            if ($input['candidate_answer'] === 'Provider unavailable') {
                return Http::response([], 503);
            }
            $this->assertStringContainsString('exportReport', $input['question']);
            $this->assertSame('Named compatibility', $input['rubric'][0]['label']);
            $marks = [100, 40, 0, 80];
            $criteria = [];
            foreach ($input['rubric'] as $index => $criterion) {
                $criteria[] = ['criterion_id' => $criterion['id'], 'label' => $criterion['label'],
                    'score' => $marks[$index], 'evidence' => 'Named call', 'feedback' => 'Check the optional default.'];
            }

            return Http::response(['output' => [['content' => [['type' => 'output_text', 'text' => json_encode([
                'overall_score' => 100, 'criteria' => $criteria, 'strengths' => [], 'gaps' => ['Test the default.'],
                'next_steps' => [], 'confidence' => 0.9,
            ], JSON_THROW_ON_ERROR)]]]]]);
        }]);
        $lesson = DB::table('lessons')->where('legacy_key', '0-16')->firstOrFail();
        $question = DB::table('lesson_questions')->where('lesson_id', $lesson->id)->where('version', 7)->where('position', 5)->firstOrFail();
        foreach (['I would test the CSV named call and the positional form.' => 'graded', 'Provider unavailable' => 'ungraded'] as $text => $state) {
            $this->actingAs(User::factory()->create());
            $attempt = $this->postJson("/api/v1/lessons/{$lesson->id}/practice-attempts")->assertCreated()->json('data.id');
            $result = $this->putJson("/api/v1/practice-attempts/{$attempt}/responses/{$question->id}", ['response' => ['text' => $text], 'submit' => true])
                ->assertOk()->assertJsonPath('data.feedback.state', $state);
            $result->assertJsonPath('data.score', $state === 'graded' ? 57 : null);
        }
    }
}
