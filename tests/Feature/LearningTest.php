<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LearningTest extends TestCase
{
    use RefreshDatabase;

    public function test_worked_code_and_expected_output_are_escaped(): void
    {
        $user = User::factory()->create();
        $base = ['title' => 'Output', 'position' => 1, 'slug' => 'output'];
        $domain = DB::table('domains')->insertGetId($base);
        $track = DB::table('tracks')->insertGetId(['domain_id' => $domain] + $base);
        $group = DB::table('lesson_groups')->insertGetId(['track_id' => $track] + $base);
        $code = '<?php echo "</textarea><script>example</script>";';
        $output = '</textarea><script>example</script>';
        DB::table('lessons')->insert([
            'lesson_group_id' => $group,
            'article' => json_encode([
                'interview_question' => 'What is printed?',
                'model_answer' => 'The string.',
                'learning_content' => json_encode(['artifacts' => [[
                    'language' => 'text',
                    'label' => 'Worked example',
                    'purpose' => 'Compare code and output',
                    'content' => $code,
                    'expectedResult' => $output,
                ]]], JSON_THROW_ON_ERROR),
            ], JSON_THROW_ON_ERROR),
        ] + $base);

        $this->actingAs($user)->get('/tracks/output/lessons/output')->assertOk()
            ->assertSee('data-code="application/x-httpd-php"', false)
            ->assertSee($code)->assertSee($output)->assertDontSee($output, false)
            ->assertSee('Expected result')->assertSee('Run PHP locally');
    }

    public function test_free_navigation_manual_completion_and_ownership(): void
    {
        $a = User::factory()->create();
        $b = User::factory()->create();
        $base = ['title' => 'Logic', 'position' => 1, 'slug' => 'logic'];
        DB::table('domains')->insert($base);
        DB::table('tracks')->insert($base + ['domain_id' => 1]);
        DB::table('tracks')->insert(['domain_id' => 1, 'slug' => 'other'] + $base);
        DB::table('lesson_groups')->insert(['track_id' => 1] + $base);
        foreach (['first', 'last', 'retired'] as $slug) {
            DB::table('lessons')->insert([
                'slug' => $slug, 'lesson_group_id' => 1, 'retired_at' => $slug === 'retired' ? now() : null,
                'article' => json_encode(['interview_question' => 'Why?', 'model_answer' => 'Because.']),
            ] + $base);
        }
        $path = '/tracks/logic/lessons/last';
        $this->get($path)->assertRedirect('/login');
        $this->actingAs($a);
        $this->get('/tracks/logic')->assertOk()->assertSee('Not started');
        $this->get('/tracks/logic/groups/logic/review')->assertOk()->assertSee('Why?');
        $this->get('/tracks/other/lessons/last')->assertNotFound();
        $this->get('/tracks/logic/lessons/retired')->assertNotFound();
        $this->get($path)->assertOk()->assertSee('Previous lesson')->assertDontSee('Next lesson')->assertSee('Mark as Completed');
        $this->assertDatabaseHas('lesson_progress', ['user_id' => $a->id, 'lesson_id' => 2, 'completed_at' => null]);
        $this->get('/tracks')->assertSee('Continue')->assertSee($path);
        $this->get('/tracks?status=visited')->assertSee($path)->assertDontSee('/tracks/logic/lessons/first');
        $this->get('/tracks?status=unvisited')->assertDontSee($path)->assertSee('/tracks/logic/lessons/first');
        $this->get('/tracks?q=missing&status=visited')->assertSee('No matching tracks or lessons');
        $this->get('/tracks?status=visited&level=Senior')->assertDontSee($path);
        $this->actingAs($b)->get('/tracks?status=visited')->assertDontSee($path);
        $this->actingAs($a);
        $this->put($path.'/completion', ['completed' => 1])->assertRedirect($path);
        $date = DB::table('lesson_progress')->value('completed_at');
        $this->assertNotNull($date);
        $this->travel(5)->seconds();
        $this->put($path.'/completion', ['completed' => 1])->assertRedirect($path);
        $this->get($path)->assertSee('Undo completion');
        $this->assertDatabaseCount('lesson_progress', 1);
        $this->assertSame($date, DB::table('lesson_progress')->value('completed_at'));
        $this->get('/tracks')->assertSee('1 / 2 lessons');
        $this->put($path.'/completion', ['completed'=>1,'advance'=>1])->assertRedirect('/tracks/logic');
        $this->put('/tracks/logic/lessons/first/completion', ['completed'=>1,'advance'=>1])->assertRedirect($path);
        $this->put('/tracks/logic/lessons/first/completion', ['completed'=>0])->assertRedirect();
        $this->post($path.'/notes', ['body' => '<script>private</script>'])->assertRedirect();
        $this->get($path)->assertSee('<script>private</script>')->assertDontSee('<script>private</script>', false);
        $this->actingAs($b)->get($path)->assertDontSee('private')->assertSee('Mark as Completed');
        $this->put($path.'/completion', ['completed' => 0, 'user_id' => $a->id])->assertRedirect();
        $this->actingAs($a)->get($path)->assertSee('Undo completion');
        $this->put($path.'/completion', ['completed' => 0])->assertRedirect();
        $this->get($path)->assertSee('Mark as Completed');
        $this->get('/tracks')->assertSee('0 / 2 lessons');
    }
}
