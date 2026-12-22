<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\CurriculumProgress;
use App\Services\FintechCurriculum;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class FintechTest extends TestCase
{
    use RefreshDatabase;

    private const PATH = '/tracks/fintech-backend-engineering';

    public function test_fixtures_accept_only_known_examples_and_use_bound_parameters(): void
    {
        $this->get('/tracks/labs/fintech/1/0')->assertRedirect('/login');
        $this->actingAs(User::factory()->create());
        $requestCount = 0;
        foreach (\App\Services\FintechLab::CASES as $n => $lab) {
            foreach ($lab['samples'] as $index => $sample) {
                if ($requestCount === 50) {
                    $this->travel(61)->seconds();
                    $requestCount = 0;
                }
                $requestCount++;
                // SQLite uses binary numeric affinity for DECIMAL. Verify
                // these exact decimal outputs on the live MariaDB engine.
                if (in_array($n, [17, 18], true) && DB::getDriverName() === 'sqlite') {
                    $this->getJson("/tracks/labs/fintech/$n/$index")->assertOk()->assertJsonPath('expected', $sample[2]);
                    continue;
                }
                $this->getJson("/tracks/labs/fintech/$n/$index")->assertOk()->assertJson(['result'=>$sample[2]]);
            }
        }
        $this->getJson('/tracks/labs/fintech/1/99')->assertNotFound();
    }

    public function test_release_is_atomic_repeatable_and_independent_of_existing_milestones(): void
    {
        $user = User::factory()->create();
        $curriculum = app(FintechCurriculum::class);
        $core = app(CurriculumProgress::class);
        $before = $core->for($user)['milestones'];
        $plan = $curriculum->plan();
        $this->assertSame([122,168,138,116], array_values(array_count_values(array_column($plan['topics'],'level'))));
        $counts = $curriculum->publish(true,'B001');
        $this->assertDatabaseCount('tracks',0);
        $this->assertSame(['modules'=>32,'lessons'=>5,'questions'=>75], $counts);
        $curriculum->publish(false,'B001');
        $this->actingAs($user)->put(self::PATH.'/lessons/fintech-1/completion',['completed'=>1])->assertRedirect();
        $curriculum->publish(false,'B001');
        $this->assertSame($before,$core->for($user)['milestones']);
        $this->assertDatabaseCount('lesson_groups',32);
        $this->assertDatabaseCount('question_variants',75);
        $this->assertDatabaseCount('question_options',15);
        $this->get(self::PATH)->assertOk()->assertSee('1 completed')->assertSee('Financial ERP Integrations')
            ->assertDontSee('href="'.url(self::PATH.'/lessons/fintech-544').'"',false);
        $this->get('/tracks')->assertOk()->assertSee('Explore roadmap');
        $this->get('/search?q=Fintech')->assertOk()->assertSee('Fintech Backend Engineering');
        foreach (range(2,5) as $n) {
            $this->put(self::PATH."/lessons/fintech-$n/completion",['completed'=>1])->assertRedirect();
        }
        $track = $core->for($user)['domains']->first()['tracks']->first();
        $this->assertSame('In progress', $track['status']);
        $this->assertSame(428, $track['total']);
        DB::table('questions')->where('source_key','fintech:l5:q15')->update(['title'=>'Local edit']);
        try {
            $curriculum->publish(false,'B001');
            $this->fail('Expected conflict');
        } catch (\RuntimeException $error) {
            $this->assertStringContainsString('Unexpected title', $error->getMessage());
        }
        $this->assertDatabaseHas('questions',['title'=>'Local edit']);
    }

    public function test_question_difficulty_is_independent_of_lesson_and_answers_are_private(): void
    {
        app(FintechCurriculum::class)->publish(false,'B001');
        $user = User::factory()->create();
        $this->actingAs($user);
        foreach (range(1,5) as $i) {
            $lesson = self::PATH."/lessons/fintech-$i";
            $this->get($lesson)->assertOk()->assertSee('Core ideas')->assertSee('Example 3 of 3');
            $sheet = $this->get($lesson.'/practice/sheet')->assertOk()->assertDontSee('Professional answer');
            foreach (['Junior','Mid-Level','Senior'] as $level) {
                $this->assertSame(5,substr_count($sheet->getContent(),'data-level="'.$level.'"'));
            }
        }
        $id = DB::table('question_variants')->where('source_key','fintech:l1:q11')->value('id');
        $filters = ['mode'=>'fintech','level'=>'Senior','module'=>1,'status'=>'unanswered'];
        $path = self::PATH.'/lessons/fintech-1/practice';
        $this->get('/tracks/interview?fintech=1')->assertOk()->assertSee('Fintech practice');
        $this->post('/tracks/interview',$filters)->assertSessionHas('round.current',$id);
        $this->get("$path/$id")->assertOk()->assertDontSee('Freeze an order quote');
        $this->postJson("$path/respond/$id",['action'=>'submit','written_draft'=>'Use separate owners for payment and order.'])
            ->assertOk()->assertSee('Freeze an order quote');
        $filters['status'] = 'answered';
        $this->post('/tracks/interview',$filters)->assertSessionHas('round.current',$id);
        $this->actingAs(User::factory()->create())->post('/tracks/interview',$filters)->assertSessionMissing('round');
    }

    public function test_introductory_module_is_complete_and_every_lesson_has_a_mixed_practice_sheet(): void
    {
        $curriculum = app(FintechCurriculum::class);
        $curriculum->publish(false, 'B001');
        $curriculum->publish(false, 'B002');
        $ids = DB::table('lessons')->orderBy('position')->pluck('id', 'slug');
        $curriculum->publish(false, 'B002');
        $this->assertEquals($ids, DB::table('lessons')->orderBy('position')->pluck('id', 'slug'));
        $this->assertDatabaseCount('question_variants', 180);

        $this->actingAs(User::factory()->create());
        foreach (range(6, 12) as $number) {
            $path = self::PATH."/lessons/fintech-$number";
            $this->get($path)->assertOk()->assertSee('Core ideas')->assertSee('Example 3 of 3');
            $sheet = $this->get($path.'/practice/sheet')->assertOk()->assertDontSee('Professional answer');
            foreach (['Junior', 'Mid-Level', 'Senior'] as $level) {
                $this->assertSame(5, substr_count($sheet->getContent(), 'data-level="'.$level.'"'));
            }
        }
    }

    public function test_currency_and_precision_lessons_import_with_their_practice_and_references(): void
    {
        $curriculum = app(FintechCurriculum::class);
        $this->assertSame(['modules'=>32,'lessons'=>5,'questions'=>75], $curriculum->publish(false, 'B003'));
        $this->actingAs(User::factory()->create());

        foreach (range(13, 17) as $number) {
            $path = self::PATH."/lessons/fintech-$number";
            $this->get($path)->assertOk()->assertSee('Core ideas')->assertSee('References')->assertSee('Example 3 of 3');
            $sheet = $this->get($path.'/practice/sheet')->assertOk()->assertDontSee('Professional answer');
            foreach (['Junior', 'Mid-Level', 'Senior'] as $level) {
                $this->assertSame(5, substr_count($sheet->getContent(), 'data-level="'.$level.'"'));
            }
        }
    }

    public function test_fee_and_rounding_lessons_import_with_their_practice(): void
    {
        $curriculum = app(FintechCurriculum::class);
        $this->assertSame(['modules'=>32,'lessons'=>5,'questions'=>75], $curriculum->publish(false, 'B004'));
        $this->actingAs(User::factory()->create());

        foreach (range(18, 22) as $number) {
            $path = self::PATH."/lessons/fintech-$number";
            $this->get($path)->assertOk()->assertSee('Example 3 of 3')->assertSee('References');
            $this->get($path.'/practice/sheet')->assertOk()->assertDontSee('Professional answer');
        }
    }

    public function test_all_money_representation_topics_have_published_guides_and_practice(): void
    {
        $curriculum = app(FintechCurriculum::class);
        foreach (['B003', 'B004', 'B005'] as $batch) {
            $this->assertSame(['modules'=>32,'lessons'=>5,'questions'=>75], $curriculum->publish(false, $batch));
        }
        $this->assertDatabaseCount('lessons', 15);
        $this->assertDatabaseCount('question_variants', 225);
        $this->actingAs(User::factory()->create());

        foreach (range(23, 27) as $number) {
            $path = self::PATH."/lessons/fintech-$number";
            $this->get($path)->assertOk()->assertSee('Example 3 of 3')->assertSee('References');
            $sheet = $this->get($path.'/practice/sheet')->assertOk()->assertDontSee('Professional answer');
            foreach (['Junior', 'Mid-Level', 'Senior'] as $level) {
                $this->assertSame(5, substr_count($sheet->getContent(), 'data-level="'.$level.'"'));
            }
        }
    }

    public function test_accounting_foundations_import_with_mixed_practice_and_source_references(): void
    {
        $curriculum = app(FintechCurriculum::class);
        $this->assertSame(['modules'=>32,'lessons'=>5,'questions'=>75], $curriculum->publish(false, 'B006'));
        $this->actingAs(User::factory()->create());

        foreach (range(28, 32) as $number) {
            $path = self::PATH."/lessons/fintech-$number";
            $this->get($path)->assertOk()->assertSee('Example 3 of 3')->assertSee('References');
            $sheet = $this->get($path.'/practice/sheet')->assertOk()->assertDontSee('Professional answer');
            foreach (['Junior', 'Mid-Level', 'Senior'] as $level) {
                $this->assertSame(5, substr_count($sheet->getContent(), 'data-level="'.$level.'"'));
            }
        }
    }
}
