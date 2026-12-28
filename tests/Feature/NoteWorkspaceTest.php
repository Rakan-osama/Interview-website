<?php
namespace Tests\Feature;

use App\Models\{User, Note};
use App\Services\Notes\{Convert, Document};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\{Storage, DB};
use Illuminate\Support\Str;
use Tests\TestCase;

class NoteWorkspaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_more_tags_do_not_add_queries_to_autosave(): void
    {
        $this->actingAs(User::factory()->create());
        foreach ([1, 12] as $size) {
            $data = $this->data();
            $data['tags'] = array_map(fn ($i) => "tag-$size-$i", range(1, $size));
            DB::flushQueryLog();
            DB::enableQueryLog();
            $id = $this->postJson('/notes/draft', $data)->assertOk()->json('id');
            $counts[] = count(DB::getQueryLog());
            DB::disableQueryLog();
            $this->assertSame($size, Note::findOrFail($id)->tags()->count());
        }
        $this->assertSame($counts[0], $counts[1]);
    }
    private function data(): array
    {
        return [
            "version" => 1,
            "revision" => 0,
            "draft_key" => (string) Str::uuid(),
            "title" => "Identity",
            "tags" => ["php"],
            "content" => Convert::markdown("## Contract\n\nA | B\n---|---\n1|2\n\n~~~php\n    echo 'ok';  \n~~~"),
        ];
    }
    public function test_drafts_conflicts_revision_restore_and_private_files(): void
    {
        Storage::fake("local");
        $this->actingAs($owner = User::factory()->create());
        $data = $this->data();
        $id = $this->postJson("/notes/draft", $data)->assertOk()->assertJsonPath("draft", true)->json("id");
        $this->get("/notes")->assertDontSee("Identity");
        $this->get("/notes?folder=drafts")->assertSee("Identity");
        $this->get("/search?q=Identity")->assertDontSee("Identity");
        $file = $this->postJson("/notes/$id/files", [
            "file" => UploadedFile::fake()->createWithContent("example.php", "<?php echo 42;"),
        ])
            ->assertOk()
            ->json("file");
        $this->get("/notes/$id/files/$file")
            ->assertOk()
            ->assertDownload("example.php");
        $this->postJson("/notes/$id/files", [
            "file" => UploadedFile::fake()->createWithContent("script.svg", "<svg/>"),
        ])->assertStatus(422);
        $data["manual"] = true;
        $data["revision"] = 1;
        $data["content"]["content"][] = [
            "type" => "attachment",
            "attrs" => ["id" => (string) Str::uuid(), "data" => ["file" => $file, "name" => "example.php"]],
        ];
        $this->putJson("/notes/$id/document", $data)
            ->assertOk()
            ->assertJsonPath("revision", 2);
        $this->putJson("/notes/$id/document", $data)->assertStatus(409);
        $this->getJson("/notes/$id/history/2")
            ->assertOk()
            ->assertJsonPath("content.content.2.attrs.data.source", "    echo 'ok';  \n");
        $this->get("/notes?q=contract")->assertSee("Identity");
        $this->postJson("/notes/$id/duplicate")->assertOk();
        $this->assertDatabaseCount("note_attachments", 2);
        $this->actingAs(User::factory()->create());
        foreach (["/notes/$id", "/notes/$id/history", "/notes/$id/files/$file", "/notes/$id/reviews"] as $path) {
            $this->get($path)->assertNotFound();
        }
        $this->putJson("/notes/$id/document", $data)->assertNotFound();
        $this->postJson(
            "/notes/draft",
            array_replace($data, ["draft_key" => (string) Str::uuid(), "revision" => 0]),
        )->assertStatus(422);
        $this->actingAs($owner);
        $previous = $this->getJson("/notes/$id/history/1")->json();
        $this->putJson("/notes/$id/document", $previous + ["revision" => 2, "manual" => true])
            ->assertOk()
            ->assertJsonPath("revision", 3);
        $this->getJson("/notes/$id/history/2")->assertOk();
    }
    public function test_validation_rejects_unknown_blocks_unsafe_links_and_duplicate_ids(): void
    {
        $this->actingAs(User::factory()->create());
        $data = $this->data();
        $node = $data["content"]["content"][0];
        foreach (
            [
                ["type" => "script"],
                $node,
                array_replace($node, [
                    "attrs" => ["id" => (string) Str::uuid()],
                    "content" => [
                        [
                            "type" => "text",
                            "text" => "click",
                            "marks" => [["type" => "link", "attrs" => ["href" => "javascript:alert()"]]],
                        ],
                    ],
                ]),
            ]
            as $invalid
        ) {
            $bad = $data;
            $bad["content"]["content"][] = $invalid;
            $this->postJson("/notes/draft", $bad)->assertStatus(422);
        }
        $this->assertDatabaseCount("notes", 0);
    }
    public function test_safe_conversion_is_idempotent_and_preserves_learner_data(): void
    {
        $this->actingAs($user = User::factory()->create());
        $source = "# Title\n\n- [x] Checked\n\n1. **Test**\n\n~~~php\n  test\n~~~\n\n<iframe onload=alert(1)>";
        $this->post("/notes", [
            "title" => "Study",
            "body" => $source,
            "tags" => "dev",
            "pinned" => 1,
        ])->assertRedirect();
        $before = Note::sole();
        $this->artisan("notes:convert")->assertSuccessful();
        $this->assertDatabaseCount("note_revisions", 0);
        $this->artisan("notes:convert --apply")->assertSuccessful();
        $this->artisan("notes:convert --apply")->assertSuccessful();
        $after = $before->fresh();
        $this->assertTrue($after->pinned);
        $this->assertTrue($after->updated_at->eq($before->updated_at));
        $this->assertSame(["dev"], $after->tags->pluck("name")->all());
        $this->assertSame("taskList", $after->content["content"][1]["type"]);
        $this->assertDatabaseHas("note_legacy_sources", ["note_id" => $before->id, "body" => $source]);
        $this->assertDatabaseCount("note_revisions", 1);
        $this->put("/notes/" . $before->id, ["title" => "Stale", "body" => "stale"])->assertStatus(409);
    }
    public function test_review_state_follows_the_block(): void
    {
        $this->actingAs(User::factory()->create());
        $data = $this->data();
        $key = (string) Str::uuid();
        $data["content"]["content"][] = [
            "type" => "flashcard",
            "attrs" => ["id" => $key, "data" => ["front" => "Why?", "back" => "Because."]],
        ];
        $id = $this->postJson("/notes/draft", $data + ["manual" => true])
            ->assertOk()
            ->json("id");
        $this->putJson("/notes/$id/reviews/$key", ["status" => "revision", "personal" => "My answer"])->assertOk();
        $this->get("/notes/review?review=revision")->assertOk()->assertSee("My answer");
        $this->actingAs(User::factory()->create());
        $this->get("/notes/review")->assertDontSee("My answer");
        $this->putJson("/notes/$id/reviews/$key", ["status" => "understood"])->assertNotFound();
    }
}
