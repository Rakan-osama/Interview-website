<?php

namespace Tests\Feature;

use App\Models\Note;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class NotesTest extends TestCase
{
    use RefreshDatabase;

    public function test_lesson_notes_share_the_editor_preview_and_private_library_filters(): void
    {
        $owner = User::factory()->create();
        $base = ['title'=>'Patterns', 'position'=>1, 'slug'=>'patterns'];
        $domain = DB::table('domains')->insertGetId($base);
        $track = DB::table('tracks')->insertGetId(['domain_id'=>$domain] + $base);
        $group = DB::table('lesson_groups')->insertGetId(['track_id'=>$track] + $base);
        $lesson = DB::table('lessons')->insertGetId([
            'lesson_group_id'=>$group, 'article'=>'{}', 'slug'=>'builder', 'title'=>'Builder',
        ] + $base);
        $path = '/tracks/patterns/lessons/builder';
        $body = "**Design**\n\n- First\n- Second\n\n```php\necho 42;\n```\n\n<script>unsafe()</script>";
        $this->actingAs($owner)->post('/notes/preview', ['body'=>$body])->assertOk()
            ->assertSee('<strong>Design</strong>', false)->assertSee('<li>First</li>', false)
            ->assertSee('data-snippet', false)->assertDontSee('<script>unsafe()', false);
        $this->assertDatabaseCount('notes', 0);
        $this->post($path.'/notes', [
            'title'=>'Construction steps', 'tags'=>'PHP, php, design', 'pinned'=>1,
            'lesson_id'=>999, 'track_id'=>999, 'body'=>$body,
        ])->assertRedirect($path.'#notes');
        $note = Note::sole();
        $this->assertSame($lesson, $note->lesson_id);
        $this->assertTrue($note->pinned);
        $this->assertSame(['design','php'], $note->tags->pluck('name')->all());
        $this->post('/notes', ['title'=>'Loose thoughts', 'body'=>'General']);
        foreach ([$path, "/notes?lesson=$lesson&tag=php", "/notes?track=$track", '/notes?folder=pinned'] as $url) {
            $this->get($url)->assertOk()->assertSee('Construction steps')->assertDontSee('Loose thoughts')
                ->assertSee(route('notes.show', $note))->assertDontSee(route('notes.edit', $note))
                ->assertSee('Design First Second')->assertSee('#php')
                ->assertDontSee('<strong>Design</strong>', false)->assertDontSee('echo 42;');
        }
        $this->get(route('notes.show', $note))->assertOk()->assertSee('<strong>Design</strong>', false)
            ->assertSee('echo 42;')->assertSee('data-snippet', false)->assertSee(route('notes.edit', $note));
        $this->get('/notes?folder=general')->assertSee('Loose thoughts')->assertDontSee('Construction steps');
        $this->actingAs(User::factory()->create())->get("/notes?lesson=$lesson")
            ->assertDontSee('Construction steps')->assertDontSee('Builder');
    }

    public function test_note_list_filters_and_the_reader_escapes_markdown_and_code(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $fence = str_repeat(chr(96), 3);
        $code = '</textarea><script>badCode</script>';
        $body = "# Study\n\nIndex selectivity 90%\n\n[unsafe](javascript:alert%281%29)\n\n<script>badMarkup</script>\n\n"
            .$fence."sql\n".$code."\n".$fence;
        $this->actingAs($owner)->get('/notes/create')->assertOk()->assertSee('Save note');
        $this->post('/notes', ['title' => 'Pinned search note', 'body' => $body, 'pinned' => 1, 'tags' => 'data'])
            ->assertRedirect('/notes');
        $this->post('/notes', ['title' => 'Newest note', 'body' => 'Another item', 'tags' => 'algorithms'])
            ->assertRedirect('/notes');
        $this->actingAs($other)->post('/notes', ['title' => 'Other private note', 'body' => 'Index selectivity 90%', 'tags' => 'data'])
            ->assertRedirect('/notes');

        $path = '/notes/'.Note::where('title', 'Pinned search note')->value('id');
        $this->get($path)->assertNotFound();
        $this->get($path.'/edit')->assertNotFound();
        $this->actingAs($owner)->get('/notes')->assertSeeInOrder(['Pinned search note', 'Newest note'])
            ->assertDontSee('Other private note');
        $this->get('/notes?q=90%25&tag=data')->assertOk()->assertSee('Pinned search note')
            ->assertDontSee('Newest note')->assertDontSee('Other private note');
        $this->get('/notes?q=90%25&tag=algorithms')->assertOk()->assertSee('No matching notes');
        $this->get('/notes?q=%25')->assertOk()->assertSee('Pinned search note')->assertDontSee('Newest note');
        $this->get($path)->assertOk()->assertSee('<h1>Study</h1>', false)
            ->assertSee('data-code="text/x-sql"', false)->assertSee('/assets/js/snippets.js')->assertDontSee('data-editor-edit')
            ->assertSee($code)->assertDontSee($code, false)->assertDontSee('<script>badMarkup</script>', false)
            ->assertDontSee('href="javascript:', false);
        $this->get($path.'/edit')->assertOk()->assertSee('Pinned search note')->assertSee($code);
    }

    public function test_imported_document_is_readable_and_preserved_after_edit(): void
    {
        $owner = User::factory()->create();
        $document = [
            'type' => 'doc',
            'content' => [
                ['type' => 'heading', 'attrs' => ['level' => 2], 'content' => [
                    ['type' => 'text', 'text' => 'Original heading'],
                ]],
                ['type' => 'paragraph', 'content' => [
                    ['type' => 'text', 'text' => 'Original body *literal*', 'marks' => [['type' => 'bold']]],
                ]],
                ['type' => 'codeBlock', 'attrs' => ['language' => 'php'], 'content' => [
                    ['type' => 'text', 'text' => '<?php echo "search beyond the preview";'],
                ]],
            ],
        ];
        $id = DB::table('notes')->insertGetId([
            'user_id' => $owner->id, 'title' => 'Imported note', 'body' => 'Short preview',
            'document' => json_encode($document, JSON_THROW_ON_ERROR),
        ]);
        $path = '/notes/'.$id;
        $this->actingAs($owner)->get('/notes?q=beyond+the+preview')->assertOk()->assertSee('Imported note');
        $this->get($path)->assertOk()->assertSee('Original heading')->assertSee('search beyond the preview')
            ->assertSee('Original body *literal*')->assertSee('data-code="application/x-httpd-php"', false);
        $title = '<script>note title</script>';
        $this->put($path, ['title' => $title, 'body' => 'Updated body'])->assertRedirect('/notes');
        $this->get($path)->assertOk()->assertSee('Updated body')->assertDontSee('Original heading')
            ->assertSee($title)->assertDontSee($title, false);
        $this->assertSame($document, Note::findOrFail($id)->document);
    }

    public function test_owner_can_save_link_pin_tag_and_delete_notes(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $base = ['title' => 'Logic', 'position' => 1, 'slug' => 'logic'];
        $domain = DB::table('domains')->insertGetId($base);
        $track = DB::table('tracks')->insertGetId(['domain_id' => $domain] + $base);
        $otherTrack = DB::table('tracks')->insertGetId(['domain_id' => $domain, 'slug' => 'other'] + $base);
        $group = DB::table('lesson_groups')->insertGetId(['track_id' => $track] + $base);
        $lesson = DB::table('lessons')->insertGetId([
            'lesson_group_id' => $group,
            'article' => json_encode(['interview_question' => 'Why?', 'model_answer' => 'Because.']),
        ] + $base);
        $body = "\n    echo 'keep indentation';  \n";
        $payload = ['title' => 'Pinned general note', 'body' => $body, 'pinned' => 1, 'tags' => 'PHP, php, 0'];

        $this->post('/notes', $payload)->assertRedirect('/login');
        $this->actingAs($owner)->post('/notes', $payload + ['user_id' => $other->id])->assertRedirect('/notes');
        $note = Note::sole();
        $this->assertSame($owner->id, $note->user_id);
        $this->assertSame($body, $note->body);
        $this->assertNotNull($note->created_at);
        $this->assertTrue($note->pinned);
        $this->assertTrue($note->body_is_markdown);
        $this->assertNull($note->lesson_id);
        $this->assertNull($note->track_id);
        $this->assertSame(['0', 'php'], $note->tags()->pluck('name')->all());
        $path = '/notes/'.$note->id;

        $this->put($path, $payload + ['lesson_id' => $lesson, 'track_id' => $otherTrack])->assertSessionHasErrors('lesson_id');
        $this->assertNull($note->fresh()->track_id);
        $this->put($path, $payload + ['track_id' => $track])->assertRedirect('/notes');
        $this->assertSame($track, $note->fresh()->track_id);
        $this->assertNull($note->fresh()->lesson_id);
        $this->travel(1)->minute();
        $this->put($path, ['tags' => 'database', 'pinned' => 0, 'lesson_id' => $lesson] + $payload)->assertRedirect('/notes');
        $updated = $note->fresh();
        $this->assertTrue($updated->updated_at->gt($note->updated_at));
        $this->assertSame($lesson, $updated->lesson_id);
        $this->assertSame($track, $updated->track_id);
        $this->assertFalse($updated->pinned);
        $this->assertSame(['database'], $updated->tags()->pluck('name')->all());

        $lessonPath = '/tracks/logic/lessons/logic';
        $this->get($lessonPath)->assertOk()->assertSee($lessonPath.'/notes/create')->assertSee($path);
        $this->get($lessonPath.'/notes/create')->assertOk()->assertSee($lessonPath.'#notes')
            ->assertSee('name="lesson_id"', false)->assertSee('value="'.$lesson.'" selected', false);
        $this->get('/tracks/other/lessons/logic/notes/create')->assertNotFound();
        $this->get($path)->assertOk()->assertSee($lessonPath);

        $this->actingAs($other)->put($path, $payload)->assertNotFound();
        $this->get($lessonPath)->assertOk()->assertDontSee('Pinned general note');
        $this->delete($path)->assertNotFound();
        $this->post('/notes', $payload)->assertRedirect('/notes');
        $this->assertDatabaseHas('tags', ['user_id' => $other->id, 'name' => 'php']);

        $this->actingAs($owner)->delete($path)->assertRedirect('/notes');
        $this->assertSoftDeleted('notes', ['id' => $note->id]);
        $this->get('/notes')->assertDontSee($payload['title']);
        $this->get($lessonPath)->assertDontSee($payload['title']);
    }
}
