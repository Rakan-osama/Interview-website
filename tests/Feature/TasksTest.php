<?php

namespace Tests\Feature;

use App\Enums\TaskStatus;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class TasksTest extends TestCase
{
    use RefreshDatabase;

    public function test_reordering_a_long_column_uses_one_position_update(): void
    {
        $this->actingAs($user = User::factory()->create());
        foreach (range(1, 30) as $i) {
            $ids[] = DB::table('tasks')->insertGetId(['user_id' => $user->id, 'title' => "Task $i", 'position' => $i]);
        }
        DB::enableQueryLog();
        $this->patch("/tasks/{$ids[29]}/status", [
            'from_status' => 'todo', 'status' => 'todo', 'before_task' => $ids[0],
        ])->assertRedirect('/tasks');
        $writes = collect(DB::getQueryLog())->filter(fn ($q) => str_starts_with($q['query'], 'update '));
        DB::disableQueryLog();
        $this->assertCount(1, $writes);
        $this->assertSame([$ids[29], ...array_slice($ids, 0, 29)], Task::orderBy('position')->pluck('id')->all());
    }

    public function test_lesson_suggestions_are_read_only_until_confirmed_and_deduplicate(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $base = ['title' => 'Subject', 'position' => 1, 'slug' => 'subject'];
        $domain = DB::table('domains')->insertGetId($base);
        $track = DB::table('tracks')->insertGetId(['domain_id' => $domain] + $base);
        $group = DB::table('lesson_groups')->insertGetId(['track_id' => $track] + $base);
        $lessonBase = ['lesson_group_id' => $group, 'article' => '{}', 'position' => 1];
        $ignored = DB::table('lessons')->insertGetId(['title' => 'Covered', 'slug' => 'covered'] + $lessonBase);
        $lesson = DB::table('lessons')->insertGetId(['title' => 'Continue here', 'slug' => 'continue'] + $lessonBase);
        DB::table('lesson_progress')->insert(['user_id' => $owner->id, 'lesson_id' => $ignored, 'completed_at' => now()]);

        $this->actingAs($owner)->get('/tasks')->assertDontSee('Add suggested task');
        $this->get('/tasks?suggest=1')->assertOk()->assertSee('Study Continue here')->assertDontSee('Study Covered');
        $this->assertDatabaseCount('tasks', 0);
        $this->post('/tasks/suggestion', ['lesson_id' => $lesson])->assertSessionHasErrors('confirmed');
        $this->post('/tasks/suggestion', ['lesson_id' => $ignored, 'confirmed' => '1'])->assertSessionHasErrors('suggestion');
        $this->assertDatabaseCount('tasks', 0);

        $confirmed = ['lesson_id' => $lesson, 'confirmed' => '1'];
        $this->post('/tasks/suggestion', $confirmed)->assertRedirect('/tasks');
        $task = Task::sole();
        $this->assertSame($lesson, $task->suggested_lesson_id);
        $this->assertSame($track, $task->track_id);
        $this->assertSame(TaskStatus::Todo, $task->status);
        $this->post('/tasks/suggestion', $confirmed)->assertRedirect('/tasks');
        $this->assertDatabaseCount('tasks', 1);
        $this->delete('/tasks/'.$task->id)->assertRedirect('/tasks');
        $this->get('/tasks?suggest=1')->assertSee('No lesson suggestions available');
        $this->post('/tasks/suggestion', $confirmed)->assertRedirect('/tasks');
        $this->assertDatabaseCount('tasks', 1);
        $this->actingAs($other)->get('/tasks?suggest=1')->assertSee('Study Covered')->assertDontSee('Study Continue here');
        $this->assertDatabaseCount('tasks', 1);
    }

    public function test_moves_persist_relative_order_and_reject_stale_or_private_positions(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $first = DB::table('tasks')->insertGetId(['user_id' => $owner->id, 'title' => 'Task first', 'status' => 'todo', 'position' => 4]);
        $second = DB::table('tasks')->insertGetId(['user_id' => $owner->id, 'title' => 'Task second', 'status' => 'todo', 'position' => 4]);
        $destination = DB::table('tasks')->insertGetId(['user_id' => $owner->id, 'title' => 'Destination card', 'status' => 'doing', 'position' => 2]);
        $private = DB::table('tasks')->insertGetId(['user_id' => $other->id, 'title' => 'Other card', 'status' => 'doing', 'position' => 1]);
        $move = ['from_status' => 'todo', 'status' => 'doing', 'before_task' => $destination];

        $this->actingAs($owner)->get('/tasks/create')->assertOk()->assertSee('Save task');
        $this->get('/tasks/'.$first.'/edit')->assertOk()->assertSee('Task first');
        $this->get('/tasks/'.$private.'/edit')->assertNotFound();
        $this->patch('/tasks/'.$second.'/status', ['before_task' => $private] + $move)->assertSessionHasErrors('status');
        $this->assertSame(TaskStatus::Todo, Task::findOrFail($second)->status);
        $this->patch('/tasks/'.$private.'/status', $move)->assertNotFound();
        $this->patch('/tasks/'.$second.'/status', ['status' => 'todo', 'before_task' => $first] + $move)->assertRedirect('/tasks');
        $this->get('/tasks')->assertSeeInOrder(['Task second', 'Task first', 'Destination card']);
        $this->assertSame(1, Task::findOrFail($second)->position);
        $this->patch('/tasks/'.$first.'/status', $move)->assertRedirect('/tasks');
        $this->assertSame(1, Task::findOrFail($first)->position);
        $this->assertSame(2, Task::findOrFail($destination)->position);
        $this->assertSame(TaskStatus::Doing, Task::findOrFail($first)->status);
        $this->get('/tasks')->assertSeeInOrder(['Task second', 'Task first', 'Destination card']);
        $this->patch('/tasks/'.$first.'/status', ['status' => 'done', 'before_task' => null] + $move)->assertSessionHasErrors('status');
        $this->assertSame(TaskStatus::Doing, Task::findOrFail($first)->status);
        $this->patch('/tasks/'.$first.'/status', ['from_status' => 'doing', 'status' => 'done'])->assertRedirect('/tasks');
        $this->assertNotNull(Task::findOrFail($first)->completed_at);
    }

    public function test_task_fields_context_completion_and_ownership(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $base = ['title' => 'Transactions', 'position' => 1, 'slug' => 'transactions'];
        $domain = DB::table('domains')->insertGetId($base);
        $track = DB::table('tracks')->insertGetId(['domain_id' => $domain] + $base);
        $otherTrack = DB::table('tracks')->insertGetId(['domain_id' => $domain, 'slug' => 'other'] + $base);
        $group = DB::table('lesson_groups')->insertGetId(['track_id' => $track] + $base);
        $lesson = DB::table('lessons')->insertGetId(['lesson_group_id' => $group, 'article' => '{}'] + $base);
        $book = DB::table('books')->insertGetId([
            'title' => 'Example book', 'author' => 'Author', 'edition' => '1',
            'publisher_url' => 'https://example.test/book', 'level' => 'Junior', 'reading_plan' => '[]',
        ]);
        $inputs = [
            'title' => 'Review transactions', 'description' => 'Check visibility.',
            'status' => 'todo', 'priority' => 'high', 'lesson_id' => $lesson,
            'book_id' => $book, 'due_date' => '2027-01-04', 'user_id' => $other->id,
        ];

        $this->post('/tasks', $inputs)->assertRedirect('/login');
        $this->actingAs($owner)->post('/tasks', $inputs + ['track_id' => $otherTrack])->assertSessionHasErrors('lesson_id');
        $this->post('/tasks', ['due_date' => '2027-02-30'] + $inputs)->assertSessionHasErrors('due_date');
        $this->post('/tasks', $inputs)->assertRedirect('/tasks');
        $task = Task::sole();
        $this->assertSame($owner->id, $task->user_id);
        $this->assertSame($track, $task->track_id);
        $this->assertSame($lesson, $task->lesson_id);
        $this->assertSame($book, $task->book_id);
        $this->assertSame('2027-01-04', $task->due_date->toDateString());
        $this->assertSame('high', $task->priority);
        $this->assertSame('Check visibility.', $task->description);
        $this->assertSame(TaskStatus::Todo, $task->status);
        $this->assertNull($task->completed_at);
        $path = '/tasks/'.$task->id;

        $this->put($path, ['status' => 'doing'] + $inputs)->assertRedirect('/tasks');
        $this->assertSame(TaskStatus::Doing, $task->fresh()->status);
        $this->assertNull($task->fresh()->completed_at);
        $this->put($path, ['status' => 'done'] + $inputs)->assertRedirect('/tasks');
        $completed = $task->fresh()->completed_at;
        $this->assertNotNull($completed);
        $this->travel(1)->minute();
        $this->put($path, ['status' => 'done'] + $inputs)->assertRedirect('/tasks');
        $this->assertTrue($completed->equalTo($task->fresh()->completed_at));
        $this->put($path, ['status' => 'todo'] + $inputs)->assertRedirect('/tasks');
        $this->assertNull($task->fresh()->completed_at);

        $this->actingAs($other)->put($path, $inputs)->assertNotFound();
        $this->delete($path)->assertNotFound();
        $this->get('/tasks')->assertDontSee($inputs['title']);
        $this->actingAs($owner)->delete($path)->assertRedirect('/tasks');
        $this->assertSoftDeleted('tasks', ['id' => $task->id]);
        $this->get('/tasks')->assertDontSee($inputs['title']);
    }
}
