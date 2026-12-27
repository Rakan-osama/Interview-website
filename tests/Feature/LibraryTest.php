<?php
namespace Tests\Feature;
use App\Models\{Note, Tag, User};
use App\Services\Notes\{Workspace, Convert};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class LibraryTest extends TestCase
{
    use RefreshDatabase;
    private function note($user, $title = 'Concurrency', $extra = [])
    {
        return Workspace::commit(
            $user,
            null,
            $extra + [
                'title' => $title,
                'content' => Convert::markdown("Lost update and ACID\n\n~~~php\nlockForUpdate();\n~~~"),
                'revision' => 0,
                'draft_key' => (string) Str::uuid(),
            ],
            'manual',
        );
    }
    private function folder($name, $parent_id = null)
    {
        return $this->postJson(
            '/notes/library/collections',
            compact('name', 'parent_id') + ['action' => 'save'],
        )
            ->assertOk()
            ->json('id');
    }
    private function bulk($action, $ids, $data = [])
    {
        return $this->postJson('/notes/library/notes', compact('action', 'ids') + $data);
    }
    public function test_tree_lifecycle_preserves_content_and_rejects_cycles_and_stale_changes(): void
    {
        $this->actingAs($user = User::factory()->create());
        $root = $this->folder('Database');
        $child = $this->folder('Race Conditions', $root);
        $other = $this->folder('Other');
        $this->folder('Race Conditions', $other);
        $this->postJson('/notes/library/collections', [
            'action' => 'save',
            'name' => 'Updated',
            'id' => $root,
            'parent_id' => $child,
        ])->assertUnprocessable();
        $note = $this->note($user);
        $this->bulk('move', [$note->id], ['collection' => $child])->assertOk();
        $this->bulk(
            'pinned',
            [$note->id],
            ['value' => true, 'revision' => $note->revision],
        )->assertConflict();
        $this->get("/notes?collection=$root")
            ->assertOk()
            ->assertSee('Concurrency');
        $this->get("/notes?collection=$root&direct=1")
            ->assertOk()
            ->assertDontSee('Concurrency');
        $this->postJson('/notes/library/collections', [
            'action' => 'remove',
            'id' => $root,
            'confirm' => true,
        ])->assertOk();
        $this->assertDatabaseHas('note_collections', ['id' => $child, 'parent_id' => null]);
        $this->postJson('/notes/library/collections', [
            'action' => 'remove',
            'id' => $child,
            'parent_id' => $other,
            'confirm' => true,
        ])->assertOk();
        $this->assertSame($other, $note->fresh()->collection_id);
        $this->assertEquals($note->content, $note->fresh()->content);
        $this->assertTrue($note->updated_at->eq($note->fresh()->updated_at));
        $this->postJson('/notes/library/collections', [
            'action' => 'remove',
            'id' => $other,
            'confirm' => true,
            'delete_notes' => true,
        ])->assertUnprocessable();
        $this->postJson('/notes/library/collections', [
            'action' => 'remove',
            'id' => $other,
            'confirm' => true,
            'delete_notes' => true,
            'confirm_name' => 'Other',
        ])->assertOk();
        $this->assertSoftDeleted('notes', ['id' => $note->id]);
    }
    public function test_bulk_tags_smart_views_and_owner_boundaries(): void
    {
        $this->actingAs($one = User::factory()->create());
        $a = $this->note($one, 'Apple', ['tags' => ['db', 'database']]);
        $b = $this->note($one, 'Beta', ['tags' => ['db']]);
        $tag = Tag::where('name', 'db')->first();
        $other = Tag::where('name', 'database')->first();
        $this->postJson('/notes/library/smart', [
            'action' => 'save',
            'name' => 'DB',
            'filters' => ['tags' => [$tag->id]],
        ])->assertOk();
        $this->postJson('/notes/library/tags', [
            'action' => 'merge',
            'id' => $tag->id,
            'target' => $other->id,
        ])->assertOk();
        $this->assertDatabaseCount('note_tag', 2);
        $this->assertSame(
            [$other->id],
            json_decode(DB::table('note_saved_filters')->value('filters'), true)['tags'],
        );
        $ids = [$a->id, $b->id];
        $this->bulk('remove', $ids, ['tags' => [$other->id]])->assertOk();
        $this->bulk('add', $ids, ['tags' => [$other->id]])->assertOk();
        $this->postJson('/notes/library/notes', [
            'all' => true,
            'action' => 'pinned',
            'expected' => 2,
            'filters' => ['tags' => [$other->id]],
            'value' => true,
        ])->assertOk();
        $this->assertEquals(2, Note::where('pinned', true)->count());
        $this->bulk('archive', $ids, ['value' => true])->assertOk();
        $this->get('/notes')->assertDontSee('Apple');
        $this->get('/notes?folder=archive')->assertSee('Apple');
        $folder = $this->folder('Private');
        $this->actingAs($two = User::factory()->create());
        $my = $this->note($two);
        $this->bulk('delete', [$my->id, $a->id], ['confirm' => true])->assertConflict();
        $this->bulk('move', [$my->id], ['collection' => $folder])->assertNotFound();
        $this->bulk('export', $ids)->assertConflict();
        $this->bulk('add', [$my->id], ['tags' => [$other->id]])->assertNotFound();
        $this->get('/notes')->assertDontSee('Private')->assertDontSee('Apple');
        $this->assertDatabaseCount('notes', 3);
    }
    public function test_study_aggregates_only_current_blocks_and_manual_status_until_next_answer(): void
    {
        $this->actingAs($user = User::factory()->create());
        $doc = Convert::markdown('Practice');
        foreach ([1, 2] as $index) {
            $doc['content'][] = [
                'type' => 'flashcard',
                'attrs' => [
                    'id' => ($keys[$index] = (string) Str::uuid()),
                    'data' => ['front' => 'Q', 'back' => 'A'],
                ],
            ];
        }
        $note = $this->note($user, 'Study', ['content' => $doc]);
        $mark = fn($i, $status, $answer = false) => $this->putJson("/notes/$note->id/reviews/" . $keys[$i], [
            'status' => $status,
            'answer_only' => $answer,
            'personal' => 'answer',
        ])->assertOk();
        $mark(1, 'understood', true);
        $this->assertSame('new', $note->fresh()->review_status);
        $mark(1, 'understood');
        $this->assertSame('learning', $note->fresh()->review_status);
        $mark(2, 'revision');
        $this->assertSame('revision', $note->fresh()->review_status);
        $this->get('/notes?folder=revision')->assertSee('Study');
        $this->bulk(
            'review',
            [$note->id],
            ['status' => 'learning', 'due' => today()->toDateString()],
        )->assertOk();
        $this->get('/notes?smart=due')->assertSee('Study');
        $mark(2, 'revision', true);
        $this->assertSame('learning', $note->fresh()->review_status);
        $mark(2, 'understood');
        $this->assertSame('mastered', $note->fresh()->review_status);
        $this->assertDatabaseCount('note_review_history', 4);
    }
    public function test_search_filters_grouping_and_preferences(): void
    {
        $this->actingAs($user = User::factory()->create());
        $doc = Convert::markdown("First\n\n~~~php\n\$var->run();\n~~~");
        $doc['content'][] = [
            'type' => 'diagram',
            'attrs' => [
                'id' => (string) Str::uuid(),
                'data' => [
                    'kind' => 'Flowchart',
                    'graph' => [
                        'nodes' => [
                            [
                                'id' => (string) Str::uuid(),
                                'label' => 'Semaphore',
                                'shape' => 'Process',
                                'x' => 0,
                                'y' => 0,
                                'width' => 50,
                                'height' => 50,
                                'stroke' => '#000000',
                                'color' => '#fff123',
                            ],
                        ],
                        'edges' => [],
                    ],
                ],
            ],
        ];
        $n = $this->note($user, 'Transactions', ['content' => $doc, 'tags' => ['db', 'php']]);
        $this->note($user, 'Unrelated');
        $this->get('/notes?language=php&types[]=code&types[]=diagram&q=Semaphore')
            ->assertOk()
            ->assertSee('Transactions')
            ->assertDontSee('Unrelated')
            ->assertSee('<mark>Semaphore</mark>', false);
        $this->getJson('/search?q=Semaphore')->assertJsonPath('Notes.0.title', 'Transactions');
        $this->postJson('/notes/library/preferences', [
            'view' => 'grouped',
            'group' => 'tag',
            'sort' => 'desc',
        ])->assertOk();
        $this->get('/notes')->assertOk()->assertSeeText('db (1)');
        $this->get('/notes/' . $n->id)->assertOk();
        $this->assertNotNull($n->fresh()->last_viewed_at);
        $this->get('/notes?folder=viewed')->assertSee('Transactions')->assertDontSee('Unrelated');
        $this->artisan('notes:index --apply')->assertSuccessful();
    }
    public function test_manual_order_and_restorable_bulk_packages(): void
    {
        $this->actingAs($user = User::factory()->create());
        $a = $this->note($user, 'First example');
        $b = $this->note($user, 'Second example');
        $this->bulk('reorder', [$b->id], ['before' => $a->id])->assertOk();
        $this->get('/notes?sort=manual')
            ->assertOk()
            ->assertSeeInOrder(['Second example', 'First example']);
        $download = $this->bulk('export', [$a->id, $b->id])
            ->assertOk()
            ->assertDownload('notes.zip');
        $zip = new \ZipArchive();
        $file = $download->baseResponse->getFile()->getPathname();
        $this->assertTrue($zip->open($file));
        $this->assertSame(2, $zip->numFiles);
        $this->assertStringStartsWith('PK', $zip->getFromName("note-$a->id.zip"));
        $zip->close();
        unlink($file);
    }
    public function test_additional_lesson_relationship_is_searchable(): void
    {
        $this->actingAs($user = User::factory()->create());
        $base = ['title' => 'Patterns', 'position' => 1, 'slug' => 'patterns'];
        $domain = DB::table('domains')->insertGetId($base);
        $track = DB::table('tracks')->insertGetId(['domain_id' => $domain] + $base);
        $group = DB::table('lesson_groups')->insertGetId(['track_id' => $track] + $base);
        $lesson = DB::table('lessons')->insertGetId(
            ['lesson_group_id' => $group, 'article' => '{}', 'slug' => 'builder', 'title' => 'Builder'] +
                $base,
        );
        $n = $this->note($user, 'Construction', ['lesson_ids' => [$lesson]]);
        $this->get('/tracks/patterns/lessons/builder')->assertOk()->assertSee('Construction');
        $this->get("/notes?lesson=$lesson&track=$track&q=Builder&view=grouped&group=track")
            ->assertOk()
            ->assertSee('Construction');
        $this->get('/notes/' . $n->id)->assertSee('/tracks/patterns/lessons/builder');
    }
}
