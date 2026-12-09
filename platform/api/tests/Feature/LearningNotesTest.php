<?php

namespace Tests\Feature;

use App\Models\Lesson;
use App\Models\Track;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

final class LearningNotesTest extends TestCase
{
    use RefreshDatabase;

    private const ROOT = '/api/v1/me/notes';

    public function test_untitled_note_round_trips_formatted_text_code_checklists_and_tables(): void
    {
        $this->actingAs(User::factory()->create());
        $url = self::ROOT.'/'.Str::uuid();
        $code = "\n    if (true) {\n        return 1;\n    }\n";
        $data = $this->body([
            'document' => ['type' => 'doc', 'content' => [
                ['type' => 'paragraph', 'content' => [
                    ['type' => 'text', 'text' => 'Today '],
                    ['type' => 'text', 'text' => 'I learned', 'marks' => [['type' => 'bold'], ['type' => 'textStyle', 'attrs' => ['fontSize' => '20px']]]],
                ]],
                ['type' => 'codeBlock', 'attrs' => ['language' => 'php'], 'content' => [['type' => 'text', 'text' => $code]]],
                ['type' => 'taskList', 'content' => [
                    ['type' => 'taskItem', 'attrs' => ['checked' => true], 'content' => [$this->paragraph('Practice')]],
                ]],
                ['type' => 'table', 'content' => [
                    ['type' => 'tableRow', 'content' => [
                        ['type' => 'tableHeader', 'attrs' => ['colspan' => 1, 'rowspan' => 1, 'colwidth' => [185], 'align' => null], 'content' => [$this->paragraph('Topic')]],
                    ]],
                    ['type' => 'tableRow', 'content' => [
                        ['type' => 'tableCell', 'attrs' => ['colspan' => 1, 'rowspan' => 1, 'colwidth' => [185], 'align' => null], 'content' => [$this->paragraph('Transactions')]],
                    ]],
                ]],
            ]],
        ]);

        $this->putJson($url, $data)->assertCreated()->assertJsonPath('data.version', 1)->assertJsonPath('data.title', null);
        $this->putJson($url, $data)->assertOk()->assertJsonPath('data.version', 1);
        $this->getJson($url)->assertOk()->assertJsonPath('data.document.content.0.content.0.text', 'Today ')
            ->assertJsonPath('data.document.content.1.content.0.text', $code)
            ->assertJsonPath('data.document.content.3.content.1.content.0.attrs.colwidth.0', 185)
            ->assertJsonPath('data.document', $data['document']);
        $this->getJson(self::ROOT)->assertOk()->assertJsonMissingPath('data.items.0.document')
            ->assertJsonPath('data.items.0.date', '2026-12-08')->assertJsonPath('data.items.0.preview', 'Today I learned if (true) { return 1; } Practice Topic Transactions');
    }

    public function test_linked_lesson_lifecycle_and_account_isolation(): void
    {
        $this->getJson(self::ROOT)->assertUnauthorized();
        $owner = User::factory()->create();
        $this->actingAs($owner);
        $custom = ['id' => (string) Str::uuid(), 'title' => 'Transactions lab'];
        $this->postJson(self::ROOT.'/custom-lessons', $custom)->assertCreated();
        $this->postJson(self::ROOT.'/custom-lessons', $custom)->assertOk();
        $this->getJson(self::ROOT.'/custom-lessons')->assertOk()->assertJsonPath('data.0.title', 'Transactions lab');
        $url = self::ROOT.'/'.Str::uuid();
        $customLink = ['kind' => 'custom', 'id' => $custom['id']];
        $this->putJson($url, $this->body(['title' => 'Custom note', 'lesson' => $customLink]))->assertCreated()
            ->assertJsonPath('data.lesson.title', $custom['title']);
        $this->putJson(self::ROOT.'/'.Str::uuid(), $this->body(['lesson' => $customLink, 'date' => '2026-12-07']))->assertCreated();
        $this->getJson(self::ROOT)->assertJsonPath('data.items.0.title', 'Custom note')->assertJsonPath('data.items.1.lesson.id', $custom['id']);

        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $this->getJson($url)->assertNotFound();
        $this->deleteJson($url, ['version' => 1])->assertNotFound();
        $this->putJson($url, $this->body(['version' => 1]))->assertConflict();
        $this->getJson(self::ROOT)->assertJsonCount(0, 'data.items');
        $this->getJson(self::ROOT.'/custom-lessons')->assertJsonCount(0, 'data');
        $this->putJson(self::ROOT.'/'.Str::uuid(), $this->body(['lesson' => $customLink]))->assertUnprocessable();

        $this->actingAs($owner);
        $track = Track::create(['slug' => 'notes-track', 'title' => 'Track', 'legacy_key' => 'notes-track']);
        $lesson = Lesson::create([
            'track_id' => $track->id, 'slug' => 'notes-lesson', 'title' => 'Lesson', 'legacy_key' => 'notes-lesson',
            'explanation' => 'Example', 'interview_question' => 'Question', 'model_answer' => 'Answer',
        ]);
        $curriculumLink = ['kind' => 'curriculum', 'id' => $lesson->id];
        $this->putJson($url, $this->body(['version' => 1, 'lesson' => $curriculumLink]))->assertOk()
            ->assertJsonPath('data.lesson.href', '/tracks/notes-track/lessons/notes-lesson');
        $lesson->update(['retired_at' => now()]);
        $this->getJson($url)->assertOk()->assertJsonPath('data.lesson.href', null);
        $this->putJson($url, $this->body(['version' => 2, 'lesson' => $curriculumLink]))->assertOk();
        $this->putJson(self::ROOT.'/'.Str::uuid(), $this->body(['lesson' => $curriculumLink]))->assertUnprocessable();
        $lesson->delete();
        $this->getJson($url)->assertOk()->assertJsonPath('data.lesson', null)->assertJsonPath('data.document.content.0.content.0.text', 'Learning note');
        $this->deleteJson($url, ['version' => 2])->assertConflict();
        $this->deleteJson($url, ['version' => 3])->assertNoContent();
    }

    public function test_stale_writes_and_unsupported_document_values_are_rejected(): void
    {
        $this->actingAs(User::factory()->create());
        $url = self::ROOT.'/'.Str::uuid();
        $this->putJson($url, $this->body(['lesson' => []]))->assertUnprocessable();
        $this->putJson($url, $this->body(['date' => '2026-02-31']))->assertUnprocessable();
        $this->putJson($url, $this->body(['document' => ['type' => 'doc', 'content' => [['type' => 'image']]]]))->assertUnprocessable();
        $this->putJson($url, $this->body(['document' => ['type' => 'doc', 'content' => [[
            'type' => 'paragraph', 'content' => [['type' => 'text', 'text' => 'link', 'marks' => [['type' => 'link', 'attrs' => ['href' => 'data:text/plain,example']]]]],
        ]]]]))->assertUnprocessable();
        $initial = $this->body(['title' => 'Initial']);
        $this->putJson($url, $initial)->assertCreated();
        $next = $this->body(['title' => 'Saved changes', 'version' => 1]);
        $this->putJson($url, $next)->assertOk()->assertJsonPath('data.version', 2);
        $this->putJson($url, $next)->assertOk()->assertJsonPath('data.version', 2);
        $this->putJson($url, $this->body(['title' => 'Stale changes', 'version' => 1]))->assertConflict();
        $this->getJson($url)->assertJsonPath('data.title', 'Saved changes');
    }

    private function body(array $overrides = []): array
    {
        return $overrides + [
            'date' => '2026-12-08', 'title' => null, 'lesson' => null, 'version' => 0,
            'saveId' => (string) Str::uuid(), 'document' => ['type' => 'doc', 'content' => [$this->paragraph('Learning note')]],
        ];
    }

    private function paragraph(string $text): array
    {
        return ['type' => 'paragraph', 'content' => [['type' => 'text', 'text' => $text]]];
    }
}
