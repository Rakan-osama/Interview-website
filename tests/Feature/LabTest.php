<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\LabQuery;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LabTest extends TestCase
{
    use RefreshDatabase;

    public function test_inline_runner_is_private_and_only_accepts_lab_selects(): void
    {
        $this->postJson('/tracks/labs', ['action'=>'select'])->assertUnauthorized();
        $this->actingAs(User::factory()->create());
        foreach (['php', 'reset', 'transaction', 'analyze'] as $action) {
            $this->postJson('/tracks/labs', ['action'=>$action,'program'=>0])->assertUnprocessable();
        }
        $this->postJson('/tracks/labs', ['action'=>'select','query'=>'SELECT id FROM users'])
            ->assertUnprocessable()->assertJsonStructure(['message']);
    }

    public function test_two_sum_executes_only_the_approved_solution(): void
    {
        $this->actingAs(User::factory()->create())->get('/tracks/labs?program=3')
            ->assertOk()->assertSee('[3,3], 6')->assertSee('[1,2,3], 10');
        $this->post('/tracks/labs', ['action'=>'php', 'program'=>3, 'code'=>'echo "ignored";'])
            ->assertOk()->assertSee('Fixture passed.')->assertSee('[0,2]')->assertDontSee('ignored');
        $this->post('/tracks/labs', ['action'=>'php','program'=>4])->assertSessionHasErrors('program');
    }

    public function test_exercise_timeout_releases_the_lock(): void
    {
        config(['app.lab_timeout' => 0.001]);
        $this->actingAs(User::factory()->create())->post('/tracks/labs', ['action'=>'php', 'program'=>3])
            ->assertOk()->assertSee('exceeded the execution time limit');
        $this->post('/tracks/labs', ['action'=>'transaction'])->assertOk()->assertSee('After rollback');
    }

    public function test_compilation_uses_bound_values_and_rejects_unsupported_syntax(): void
    {
        $parser = new LabQuery();
        $this->assertSame([
            'SELECT store_id, SUM(cents) FROM lab_sales WHERE id > ? GROUP BY store_id ORDER BY store_id DESC LIMIT 200',
            [1],
        ], $parser->compile('SELECT store_id, sum(cents) FROM lab_sales WHERE id > 1 GROUP BY store_id ORDER BY store_id DESC'));
        foreach (['SELECT id FROM users', 'DELETE FROM lab_sales', 'SELECT id FROM lab_sales;',
            'SELECT id FROM lab_sales LIMIT 999', 'SELECT NOW() FROM lab_sales',
            'SELECT id FROM lab_sales UNION SELECT id FROM lab_sales',
            'SELECT id FROM lab_sales; SELECT id FROM lab_sales', str_repeat('a', 1025)] as $input) {
            try {
                $parser->compile($input);
                $this->fail('Accepted unsupported syntax.');
            } catch (\InvalidArgumentException) {
                $this->addToAssertionCount(1);
            }
        }
    }

    public function test_lab_is_private_serialized_and_rolls_back_the_fixed_update(): void
    {
        $this->get('/tracks/labs')->assertRedirect('/login');
        $this->actingAs(User::factory()->create())->get('/tracks/labs')->assertOk();
        $lock = Cache::lock('practice-lab', 15);
        $this->assertTrue($lock->get());
        $this->post('/tracks/labs', ['action'=>'reset'])->assertStatus(429);
        $lock->release();
        $this->post('/tracks/labs', ['action'=>'transaction'])->assertSee('After rollback');
        $this->assertSame(250, DB::table('lab_sales')->where('id', 1)->value('cents'));
        $this->post('/tracks/labs', ['action'=>'php','program'=>9])->assertSessionHasErrors('program');
    }
}
