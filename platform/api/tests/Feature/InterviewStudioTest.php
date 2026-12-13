<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

final class InterviewStudioTest extends TestCase
{
    use RefreshDatabase;

    public function test_sessions_freeze_questions_and_protect_answers_and_review(): void
    {
        $this->seed();
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $this->actingAs($owner);
        $api = '/api/v1';
        $tracks = $this->getJson("$api/tracks")->assertOk()->assertJsonCount(79, 'data')->json('data');
        $this->assertCount(79, array_unique(array_column($tracks, 'description')));
        $practice = 0;
        foreach ($tracks as $track) {
            $this->assertContains($track['description'], config('track_outcomes'));
            foreach ($track['lessons'] as $lesson) {
                $count = array_sum($lesson['practiceByDifficulty']);
                $this->assertContains($count, $lesson['isTrackExam'] ? [0] : [6,7]);
                $practice += $count;
            }
        }
        $this->assertSame(2820, $practice);
        $this->getJson("$api/tracks/data-warehousing")->assertOk()->assertJsonPath('data.lessons.0.practiceByDifficulty.advanced', 1);
        $bank = $this->getJson("$api/questions?track=data-warehousing")->assertOk()->assertJsonPath('data.total', 54);
        foreach ($bank->json('data.items') as $row) {
            $this->assertSame('data-warehousing', $row['track']);
        }
        $this->getJson("$api/questions?track=design-patterns-7")->assertOk()->assertJsonPath('data.total', 144);
        $this->getJson("$api/questions?track=data-warehousing&difficulty=advanced")->assertOk()->assertJsonPath('data.total', 9);
        $this->postJson("$api/labs/inventory/runs", ['version' => 2, 'evidence' => 'Stale'])->assertConflict();
        foreach (['Initial decision','Concurrent test'] as $evidence) {
            $this->postJson("$api/labs/inventory/runs", compact('evidence') + ['version' => 1])->assertNoContent();
        }
        $this->getJson("$api/labs")->assertJsonCount(2, 'data.runs')->assertJsonPath('data.runs.0.evidence', 'Concurrent test');
        $this->getJson("$api/competencies/mid-level-backend")->assertJsonPath('data.evidence.labs', 1);
        $this->actingAs($other)->getJson("$api/labs")->assertJsonCount(0, 'data.runs');
        $this->actingAs($owner);
        $question = $this->getJson("$api/questions?q=Encapsulation&type=single_choice")->assertOk()
            ->assertJsonMissingPath('data.items.0.answer')->json('data.items.0.id');
        $this->putJson("$api/questions/$question/bookmark", ['saved' => true])->assertNoContent();
        $this->getJson("$api/questions?saved=1")->assertJsonPath('data.total', 1);
        $id = $this->postJson("$api/interviews", ['count' => 1, 'question' => $question, 'minutes' => 1])
            ->assertCreated()->json('data.id');
        $path = "$api/interviews/$id";
        $item = $this->getJson($path)->assertOk()->assertJsonPath('data.items.0.lesson_question_id', $question)
            ->assertJsonMissingPath('data.items.0.answer')->assertJsonMissingPath('data.items.0.solution')
            ->assertJsonMissingPath('data.items.0.rubric')->json('data.items.0.id');
        $url = "$path/items/$item";
        $this->actingAs($other)->getJson($path)->assertNotFound();
        $this->putJson($url, ['action' => 'skip'])->assertNotFound();
        $this->getJson("$api/questions?saved=1")->assertJsonPath('data.total', 0);
        $this->actingAs($owner)->putJson($url, ['action' => 'reveal'])->assertConflict();
        $this->putJson($url, ['action' => 'submit', 'response' => 'My answer', 'confidence' => 3])
            ->assertOk()->assertJsonMissingPath('data.items.0.answer');
        $this->putJson($url, ['action' => 'reveal'])->assertOk()->assertJsonStructure(['data' => ['items' => [['answer', 'solution']]]]);
        $this->putJson($url, ['action' => 'review', 'review' => [2,3,4,3]])->assertJsonPath('data.ended', true);
        $this->putJson($url, ['action' => 'skip'])->assertConflict();

        $this->postJson("$api/interviews", ['count'=>2,'minutes'=>0,'mode'=>'timed'])->assertUnprocessable();
        foreach (['sealed','adaptive'] as $mode) {
            $session = $this->postJson("$api/interviews", ['mode'=>$mode,'count'=>2,'minutes'=>0,'type'=>'single_choice'])
                ->assertCreated()->json('data.id');
            $base = "$api/interviews/$session";
            $items = $this->getJson($base)->assertJsonPath('data.limit', 2)->json('data.items');
            $this->assertCount($mode === 'sealed' ? 2 : 1, $items);
            $first = "$base/items/".$items[0]['id'];
            $wrong = DB::table('question_options')->where('lesson_question_id', $items[0]['lesson_question_id'])
                ->orderBy('option_key')->get()->search(fn ($option) => ! $option->is_correct);
            $payload = ['action'=>'submit','response'=>'My explanation'];
            $this->putJson($first, $payload + ['choice'=>90])->assertUnprocessable();
            $this->putJson($first, $payload + ['choice'=>$wrong])->assertOk()
                ->assertJsonMissingPath('data.items.0.choice_correct')->assertJsonMissingPath('data.items.0.diagnosis');
            if ($mode === 'sealed') {
                $this->getJson($base)->assertJsonMissingPath('data.items.0.followUp');
                $this->putJson($first, ['action'=>'reveal'])->assertConflict();
                $this->putJson("$base/items/".$items[1]['id'], ['action'=>'skip'])->assertJsonPath('data.items.0.status','revealed');
            } else {
                $this->putJson($first, ['action'=>'reveal'])->assertOk();
            }
            $next = $this->putJson($first, ['action'=>'review','review'=>[4,4,4,4,4]])->assertOk()
                ->assertJsonCount(2,'data.items')->json('data.items');
            $this->assertTrue((bool) $next[0]['critical_mistake']);
            $this->assertNotSame($next[0]['lesson_question_id'], $next[1]['lesson_question_id']);
            if ($mode === 'adaptive') {
                $this->putJson("$base/items/".$next[1]['id'], ['action'=>'skip'])->assertJsonPath('data.ended',true);
            }
        }
        $senior = $this->getJson("$api/questions?engine=mysql&difficulty=senior&q=Window")->assertOk()
            ->json('data.items.0.id');
        $this->assertNotNull($senior);
        $mock = $this->postJson("$api/interviews", ['count' => 1, 'question' => $senior, 'minutes' => 0])->assertCreated()->json('data.id');
        $step = "$api/interviews/$mock/items/".DB::table('interview_session_items')->where('session_id', $mock)->value('id');
        $this->putJson($step, ['action' => 'submit', 'response' => 'My reasoning'])->assertOk()
            ->assertJsonMissingPath('data.items.0.answer')->assertJsonStructure(['data' => ['items' => [['followUp']]]]);
        $this->putJson($step, ['action' => 'reveal', 'follow' => 'A second answer'])->assertOk()
            ->assertJsonPath('data.items.0.follow_response', 'A second answer');
        $this->putJson($step, ['action' => 'review', 'review' => [0,1,1,2]])->assertOk();
        $this->getJson("$api/questions?retry=1")->assertJsonFragment(['id' => $senior]);

        $next = $this->postJson("$api/interviews", ['count' => 1, 'minutes' => 1])->assertCreated()->json('data.id');
        $url = "$api/interviews/$next/items/".DB::table('interview_session_items')->where('session_id', $next)->value('id');
        $this->travel(2)->minutes();
        $this->putJson($url, ['action' => 'submit', 'response' => 'Late'])->assertConflict();
        $this->putJson($url, ['action' => 'skip'])->assertJsonPath('data.ended', true)->assertJsonMissingPath('data.items.0.answer');
    }
}
