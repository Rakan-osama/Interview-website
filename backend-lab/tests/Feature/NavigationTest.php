<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class NavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_five_destinations_and_private_lists(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $row = ['user_id' => $other->id, 'title' => 'Confidential'];
        DB::table('notes')->insert($row + ['body' => 'private']);
        DB::table('tasks')->insert($row + ['position' => 1]);
        $pages = ['/' => 'Dashboard', '/tracks' => 'Learning Tracks', '/notes' => 'My Notes',
            '/tasks' => 'My Tasks', '/books' => 'Books'];
        foreach ($pages as $path => $label) {
            $this->get($path)->assertRedirect('/login');
        }
        $this->actingAs($user);
        foreach (['planner' => '/tasks', 'resources' => '/books', 'questions' => '/tracks',
            'concepts/example' => '/tracks', 'progress' => '/'] as $old => $new) {
            $this->get('/'.$old)->assertRedirect($new);
        }
        foreach ($pages as $path => $label) {
            $response = $this->get($path)->assertOk()->assertSeeInOrder(array_values($pages))
                ->assertSee('<h1 class="mb-3">'.$label.'</h1>', false)->assertDontSee('Confidential');
            preg_match('~<nav aria-label="Primary".*?</nav>~s', $response->getContent(), $match);
            $this->assertSame(5, substr_count($match[0], '<a '));
            $this->assertSame(1, substr_count($match[0], 'aria-current'));
        }
    }
}
