<?php

namespace Tests\Feature;

use App\Domain\Curriculum\GuidedLesson;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Process\Process;
use Tests\TestCase;

final class GuidedLessonTest extends TestCase
{
    use RefreshDatabase;

    public function test_checked_examples_reproduce_the_failure_and_pass_after_the_fix(): void
    {
        foreach (GuidedLesson::all() as $key => $lesson) {
            $this->assertCount($key === 'track-exam:design-patterns-7' ? 8 : 6, $lesson['questions']);
            $this->assertNotEmpty($lesson['sources']);
            foreach ($lesson['teaching']['examples'] ?? [] as $example) {
                if (($example['runnable'] ?? true) && $example['language'] === 'php') {
                    $this->assertSame($example['expected'], trim($this->runPhp($example['code'])), $key);
                }
            }
            foreach ($lesson['teaching']['examples'] ?? [] as $example) {
                if (($example['runnable'] ?? true) && $example['language'] === 'php') {
                    $this->assertSame($example['expected'], trim($this->runPhp($example['code'])), $key);
                }
            }
            if (($lesson['exercise']['kind'] ?? null) === 'artifact') {
                $this->assertNotEmpty($lesson['exercise']['verification'], $key);
                continue;
            }
            $broken = $this->runPhp($lesson['starter']."\n".$lesson['checks']);
            $fixed = $this->runPhp($lesson['solution']."\n".$lesson['checks']);

            $this->assertStringContainsString('FAIL ', $broken, $key);
            $this->assertStringNotContainsString('FAIL ', $fixed, $key);
            $this->assertGreaterThanOrEqual(4, substr_count($fixed, 'PASS '), $key);
            foreach ($lesson['questions'] as $question) {
                if (($question['artifact']['kind'] ?? null) !== 'php-practice' || $question['artifact']['content'] === $lesson['starter']) {
                    continue;
                }
                $checks = $question['artifact']['checks'];
                $this->assertStringContainsString('FAIL ', $this->runPhp($question['artifact']['content']."\n".$checks), $key);
                $this->assertStringNotContainsString('FAIL ', $this->runPhp($question['answer']['code']."\n".$checks), $key);
            }
            foreach ($lesson['questions'] as $question) {
                if (($question['artifact']['kind'] ?? null) !== 'php-practice' || $question['artifact']['content'] === $lesson['starter']) {
                    continue;
                }
                $checks = $question['artifact']['checks'];
                $this->assertStringContainsString('FAIL ', $this->runPhp($question['artifact']['content']."\n".$checks), $key);
                $this->assertStringNotContainsString('FAIL ', $this->runPhp($question['answer']['code']."\n".$checks), $key);
            }
        }

        $booking = GuidedLesson::find('0-15');
        $this->assertSame('2026-11-25', trim($this->runPhp($booking['starter'])));
        $this->assertSame('2026-12-05', trim($this->runPhp($booking['solution'])));
        $this->assertStringContainsString('Cannot modify readonly property', $this->runPhp($booking['solution']."\n".$booking['checks']));
    }

    public function test_exam_preserves_option_order_and_reveals_answers_only_after_version_completion(): void
    {
        $this->seed();
        $publishedGuidedKeys = DB::table('lessons')
            ->whereNull('retired_at')
            ->pluck('legacy_key')
            ->all();
        $this->assertGreaterThanOrEqual(435, count($publishedGuidedKeys));
        $this->assertEmpty(array_diff($publishedGuidedKeys, array_keys(GuidedLesson::all())));
        $currentExams = DB::table('lesson_questions')
            ->join('lessons', 'lessons.id', '=', 'lesson_questions.lesson_id')
            ->whereNull('lessons.retired_at')
            ->where('lesson_questions.version', '>=', 3)
            ->where('lesson_questions.version', '=', fn ($query) => $query
                ->from('lesson_questions as versions')
                ->selectRaw('max(versions.version)')
                ->whereColumn('versions.lesson_id', 'lessons.id'));
        $this->assertSame(6 * count($publishedGuidedKeys) + 2, $currentExams->count());
        $correctChoices = $currentExams
            ->join('question_options', 'question_options.lesson_question_id', '=', 'lesson_questions.id')
            ->where('question_options.is_correct', true)
            ->count();
        $this->assertSame(4 * count($publishedGuidedKeys), $correctChoices);

        $lesson = DB::table('lessons')->where('legacy_key', 'track-exam:laravel-architecture')->first();
        $this->actingAs(User::factory()->create());
        $exerciseModes = [
            '3-0' => 'fixture', '4-2' => 'fixture', '5-9' => 'artifact', '6-1' => 'fixture',
            '8-0' => 'artifact', '9-4' => 'artifact',
        ];
        foreach ($exerciseModes as $key => $kind) {
            $id = DB::table('lessons')->where('legacy_key', $key)->value('id');
            $this->getJson("/api/v1/lessons/{$id}")->assertOk()
                ->assertJsonPath('data.guidedLesson.exercise.kind', $kind)
                ->assertJsonMissingPath('data.guidedLesson.questions');
        }
        $additions = [
            '11-6' => 'accessible-forms-and-validation-feedback',
            '18-8' => 'consumer-driven-api-contract-testing',
            '22-7' => 'trace-context-across-api-and-queue',
        ];
        foreach ($additions as $key => $slug) {
            $addition = DB::table('lessons')->where('legacy_key', $key)->first();
            $this->assertSame($slug, $addition->slug);
            $this->assertSame(2, DB::table('content_source_links')->where('resource_type', 'lesson')
                ->where('resource_id', $addition->id)->count());
            $this->getJson("/api/v1/lessons/{$addition->id}/questions")->assertOk()
                ->assertJsonPath('data.version', GuidedLesson::find($key)['examVersion'] ?? 3)->assertJsonCount(6, 'data.questions');
        }
        $base = "/api/v1/lessons/{$lesson->id}";
        $this->getJson($base.'/questions')->assertJsonPath('data.version', 3)->assertJsonCount(0, 'data.questions.0.options');
        $this->getJson($base)->assertJsonMissingPath('data.guidedLesson.questions')->assertJsonStructure(['data' => ['guidedLesson' => ['starter', 'solution', 'checks']]]);
        $attempt = $this->postJson($base.'/practice-attempts')->assertCreated()->assertJsonPath('data.questionSetVersion', 3)->json('data');
        $attemptUrl = "/api/v1/practice-attempts/{$attempt['id']}";
        $questions = $this->getJson($attemptUrl)->assertOk()->json('data.questions');
        $this->assertSame($questions, $this->getJson($base.'/questions')->assertOk()->json('data.questions'));

        foreach ($questions as $question) {
            $optionKeys = DB::table('question_options')->where('lesson_question_id', $question['id'])
                ->pluck('option_key')
                ->sortBy(fn (string $key): string => hash_hmac('sha256', $key, $attempt['id'].':'.$question['id']))
                ->values()->all();
            $this->assertSame($optionKeys, array_column($question['options'], 'key'));
            $correct = DB::table('question_options')->where('lesson_question_id', $question['id'])
                ->where('is_correct', true)->value('option_key');
            $response = $correct ? ['selected' => [$correct]] : ['text' => 'A written diagnosis and test.'];
            $this->putJson($attemptUrl.'/responses/'.$question['id'], ['response' => $response, 'submit' => true])
                ->assertOk()->assertJsonPath('data.score', null)->assertJsonPath('data.feedback', null);
        }

        $this->getJson($attemptUrl)->assertJsonPath('data.questions.0.response.feedback', null);
        $this->getJson($base.'/answers?version=3')->assertForbidden();
        $this->postJson($attemptUrl.'/complete')->assertOk()->assertJsonPath('data.score', 100);
        $this->getJson($base.'/answers?version=3')->assertOk()->assertJsonCount(6, 'data.questions');
    }

    public function test_explicit_upgrade_and_resume_keep_earlier_exam_responses(): void
    {
        $this->seed();
        $lesson = DB::table('lessons')->where('legacy_key', 'track-exam:laravel-routing')->first();
        $base = "/api/v1/lessons/{$lesson->id}";
        DB::table('lesson_questions')->where('lesson_id', $lesson->id)->update(['version' => 2]);

        $this->actingAs(User::factory()->create());
        $older = $this->postJson($base.'/practice-attempts')->assertCreated()->assertJsonPath('data.questionSetVersion', 2)->json('data.id');
        $question = $this->getJson($base.'/questions')->assertOk()->json('data.questions.0');
        $selected = $question['options'][0]['key'];
        $this->putJson("/api/v1/practice-attempts/{$older}/responses/{$question['id']}", ['response' => ['selected' => [$selected]]])->assertOk();

        $this->seed(\Database\Seeders\PracticeQuestionSeeder::class);
        $this->getJson($base.'/questions')->assertOk()->assertJsonPath('data.version', 2)->assertJsonPath('data.latestVersion', 3);
        $current = $this->postJson($base.'/practice-attempts', ['latest' => true])
            ->assertCreated()->assertJsonPath('data.questionSetVersion', 3)->json('data.id');
        $this->assertNotSame($older, $current);
        $this->postJson($base.'/practice-attempts', ['latest' => true])->assertJsonPath('data.id', $current);
        $this->getJson($base.'/questions?attempt='.$current)->assertOk()->assertJsonPath('data.otherInProgress.0.id', $older);
        $this->getJson($base.'/questions?attempt='.$older)->assertOk()
            ->assertJsonPath('data.questions.0.response.value.selected.0', $selected)
            ->assertJsonPath('data.otherInProgress.0.id', $current);

        $this->actingAs(User::factory()->create())->getJson($base.'/questions?attempt='.$older)->assertNotFound();
    }

    private function runPhp(string $script): string
    {
        $process = new Process([PHP_BINARY], input: $script, timeout: 10);
        $process->mustRun();

        return $process->getOutput();
    }
}
