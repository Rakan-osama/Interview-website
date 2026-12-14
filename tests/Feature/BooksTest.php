<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\ReadingProgress;
use App\Models\User;
use Database\Seeders\BookCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class BooksTest extends TestCase
{
    use RefreshDatabase;

    public function test_reading_progress_tracks_status_page_dates_and_chapters_privately(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $id = DB::table('books')->insertGetId([
            'title' => 'Reading fixture', 'author' => 'Author', 'edition' => '1st',
            'publisher_url' => 'https://example.test/book', 'level' => 'Junior', 'page_count' => 200,
            'reading_plan' => json_encode(['chapters' => [2 => 'Language Basics']], JSON_THROW_ON_ERROR),
        ]);
        $path = '/books/'.$id;
        $this->actingAs($owner)->get($path)->assertOk()->assertSee('Chapter bookmark');
        $this->assertDatabaseCount('reading_progress', 0);
        $this->put($path.'/progress', ['status' => 'want_to_read'])->assertRedirect($path);
        $this->assertDatabaseHas('reading_progress', ['status' => 'want_to_read', 'page' => 0, 'started_on' => null]);

        $started = today()->subDays(3)->toDateString();
        $finished = today()->subDay()->toDateString();
        $reading = ['status' => 'reading', 'page' => 90, 'chapter' => 2, 'started_on' => $started, 'user_id' => $other->id];
        $this->put($path.'/progress', ['page' => 201] + $reading)->assertSessionHasErrors('page', null, 'readingProgress');
        $this->put($path.'/progress', ['chapter' => 3] + $reading)->assertSessionHasErrors('chapter', null, 'readingProgress');
        $this->put($path.'/progress', $reading)->assertRedirect($path);
        $this->assertDatabaseHas('reading_progress', [
            'user_id' => $owner->id, 'book_id' => $id, 'status' => 'reading',
            'percent' => 45, 'page' => 90, 'chapter' => 2, 'completed_on' => null,
        ]);
        $this->assertSame($started, ReadingProgress::sole()->started_on->toDateString());
        $this->get($path)->assertOk()->assertSee('45%');
        $this->get('/books?status=reading')->assertSee('Reading fixture')->assertSee('45%');
        $this->put($path.'/progress', ['status' => 'completed', 'completed_on' => today()->subDays(4)->toDateString()])
            ->assertSessionHasErrors('completed_on', null, 'readingProgress');
        $this->put($path.'/progress', ['status' => 'completed', 'completed_on' => $finished])->assertRedirect($path);
        $this->put($path.'/progress', ['status' => 'completed'])->assertRedirect($path);
        $this->assertDatabaseHas('reading_progress', ['status' => 'completed', 'percent' => 100, 'page' => 200]);
        $this->assertSame($finished, ReadingProgress::sole()->completed_on->toDateString());
        $this->actingAs($other)->get($path)->assertOk()->assertDontSee('100%');
        $this->get('/books?status=completed')->assertDontSee('Reading fixture');
        $this->assertDatabaseCount('reading_progress', 1);
        $this->actingAs($owner)->put($path.'/progress', $reading)->assertRedirect($path);
        $this->assertDatabaseHas('reading_progress', ['status' => 'reading', 'percent' => 45, 'completed_on' => null]);
    }

    public function test_book_plan_notes_and_tasks_stay_private_and_independent_of_progress(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $id = DB::table('books')->insertGetId([
            'title' => 'Reading context', 'author' => 'Author', 'edition' => '1st',
            'publisher_url' => 'https://example.test/book', 'level' => 'Junior', 'page_count' => 100,
            'reading_plan' => json_encode(['steps' => ['Published exercise']], JSON_THROW_ON_ERROR),
        ]);
        $path = '/books/'.$id;
        $plan = "<script>private plan</script>\nReview one example.";
        $this->actingAs($owner)->get($path)->assertOk()->assertSee('Published exercise');
        $this->put($path.'/plan', ['personal_plan' => $plan, 'user_id' => $other->id])->assertRedirect($path);
        $this->assertDatabaseHas('reading_progress', ['user_id' => $owner->id, 'status' => null, 'personal_plan' => $plan]);
        $this->get($path)->assertOk()->assertSee($plan)->assertDontSee($plan, false);
        $this->get('/books')->assertOk()->assertSee('Reading context');
        $this->get($path.'/notes/create')->assertOk()->assertSee('name="book_id"', false)
            ->assertSee('value="'.$id.'" selected', false);
        $this->get($path.'/tasks/create')->assertOk()->assertSee('name="book_id"', false)
            ->assertSee('value="'.$id.'" selected', false);
        $this->post('/notes', ['title' => 'Private book note', 'body' => 'Observation', 'book_id' => $id])->assertRedirect('/notes');
        $this->post('/tasks', ['title' => 'Private book task', 'priority' => 'normal', 'status' => 'todo', 'book_id' => $id])
            ->assertRedirect('/tasks');
        $this->get($path)->assertSee('Private book note')->assertSee('Private book task');
        $note = DB::table('notes')->where('book_id', $id)->first();
        $this->get('/notes/'.$note->id)->assertSee($path);
        $this->get('/tasks')->assertSee($path);

        $this->put($path.'/progress', ['status' => 'reading', 'page' => 25])->assertRedirect($path);
        $this->assertDatabaseHas('reading_progress', ['percent' => 25, 'personal_plan' => $plan]);
        $this->actingAs($other)->get($path)->assertOk()->assertDontSee($plan)->assertDontSee('25%')
            ->assertDontSee('Private book note')->assertDontSee('Private book task');
        $this->put($path.'/plan', ['personal_plan' => 'Other plan'])->assertRedirect($path);
        $this->assertDatabaseCount('reading_progress', 2);
        $this->actingAs($owner)->put($path.'/plan', ['personal_plan' => ''])->assertRedirect($path);
        $this->assertDatabaseHas('reading_progress', ['user_id' => $owner->id, 'percent' => 25, 'personal_plan' => null]);
    }

    public function test_verified_catalog_is_repeatable_and_linked_both_ways(): void
    {
        $catalog = json_decode(file_get_contents(database_path('content/book-catalog.json')), true, flags: JSON_THROW_ON_ERROR);
        $slugs = array_unique(array_merge(...array_column($catalog, 'tracks')));
        $domain = DB::table('domains')->insertGetId(['title' => 'Domain', 'slug' => 'domain', 'position' => 1]);
        foreach ($slugs as $slug) {
            DB::table('tracks')->insert(['title' => $slug, 'slug' => $slug, 'position' => 1, 'domain_id' => $domain]);
        }
        $this->seed(BookCatalogSeeder::class);
        $ids = Book::pluck('id', 'source_key')->all();
        $this->seed(BookCatalogSeeder::class);
        $this->assertSame($ids, Book::pluck('id', 'source_key')->all());
        $this->assertCount(count($catalog), $ids);
        foreach ($catalog as $index => $entry) {
            $book = Book::where('source_key', 'book:'.$entry['key'])->firstOrFail();
            $this->assertSame($index + 1, $book->position);
            $this->assertSame($entry['publisher_url'], $book->publisher_url);
            $this->assertSame($entry['page_count'], $book->page_count);
            $this->assertEqualsCanonicalizing($entry['tracks'], $book->tracks->pluck('slug')->all());
            $this->assertEqualsCanonicalizing($entry['skills'], $book->skills->pluck('name')->all());
        }

        $path = '/books/'.$ids['book:laravel-up-running-3e'];
        $this->get($path)->assertRedirect('/login');
        $this->actingAs(User::factory()->create())->get('/books?skill=SQL&level=Junior')->assertOk()
            ->assertSee('Learning SQL')->assertDontSee('High Performance MySQL')->assertDontSee('Programming PHP');
        $this->get($path)->assertOk()->assertSee('Matt Stauffer')->assertSee('Why read it')->assertSee('Suggested reading plan')
            ->assertSee('/tracks/laravel-blade')->assertSee('https://www.oreilly.com/library/view/laravel-up/9781098153250/');
        $this->get('/tracks/laravel-blade')->assertOk()->assertSee('Related books')->assertSee($path);
    }
}
