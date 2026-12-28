<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class SearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_search_is_private_and_obeys_ownership_and_limits(): void
    {
        $path = '/search?q=Index';
        $this->getJson($path)->assertUnauthorized();
        $owner = User::factory()->create();
        $other = User::factory()->create();
        foreach ([$owner, $other] as $user) {
            $row = ['user_id'=>$user->id, 'title'=>'Index for '.$user->id];
            DB::table('notes')->insert($row + ['body'=>'Confidential content']);
            DB::table('tasks')->insert($row + ['position'=>1]);
        }
        $this->actingAs($owner)->getJson($path)->assertOk()->assertJsonCount(1,'Notes')->assertJsonCount(1,'Tasks')
            ->assertJsonPath('Notes.0.title','Index for '.$owner->id)
            ->assertJsonPath('Tasks.0.title','Index for '.$owner->id)->assertDontSee('Confidential content');
        $this->actingAs($other)->getJson($path)->assertOk()
            ->assertJsonPath('Notes.0.title', 'Index for '.$other->id)
            ->assertJsonPath('Tasks.0.title', 'Index for '.$other->id);
        $this->getJson('/search?q=I')->assertUnprocessable();
        $this->getJson('/search?q=%25%25')->assertExactJson([]);
    }
}
