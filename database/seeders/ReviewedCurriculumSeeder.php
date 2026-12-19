<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ReviewedCurriculumSeeder extends Seeder
{
    public function run(): void
    {
        $batches = json_decode(file_get_contents(database_path('content/reviewed-batches.json')), true, flags: JSON_THROW_ON_ERROR);
        $sections = json_decode(file_get_contents(database_path('content/lesson-sections.json')), true, flags: JSON_THROW_ON_ERROR);
        foreach ($batches as $batchId) {
            $this->publish($batchId, $sections);
        }
    }

    private function publish(string $batchId, array $sections): void
    {
        $entries = json_decode(file_get_contents(database_path("content/$batchId.json")), true, flags: JSON_THROW_ON_ERROR);

        DB::transaction(function () use ($entries, $batchId, $sections): void {
            foreach ($entries as $entry) {
                if (isset($entry['track_source_key'])) {
                    $this->ensureSupplementalLesson($entry);
                }
                $query = DB::table('lessons')->where('source_key', $entry['source_key'])->whereNull('retired_at');
                $lesson = (clone $query)->lockForUpdate()->first();
                if (!$lesson || $lesson->slug !== $entry['slug']) {
                    throw new RuntimeException('Import the matching source lesson before publishing '.$entry['slug']);
                }

                $article = json_decode($lesson->article, true, flags: JSON_THROW_ON_ERROR);
                $article['interview_question'] = $entry['question'];
                $article['model_answer'] = $entry['answer'];
                unset($article['common_mistake']);
                $section = $sections[$entry['slug']] ?? null;
                $content = [
                    'sections' => $section ? [[
                        'title' => $section[0],
                        'paragraphs' => [$section[1]],
                        'reference' => $section[2] ?? null,
                    ]] : [],
                    'definition' => $entry['explanation'],
                    'artifacts' => [[
                        'language' => $entry['language'] ?? 'php', 'label' => 'Worked example', 'purpose' => $entry['objective'],
                        'content' => $entry['code'], 'walkthrough' => [], 'expectedResult' => $entry['expected'],
                    ]],
                ];
                $article['learning_content'] = json_encode(
                    \App\Support\LessonGuide::publish($entry['slug'], $entry['source_key'], $content),
                    JSON_THROW_ON_ERROR
                );
                $article['reviewed_reference'] = $entry['reference'];
                $article['reviewed_batch'] = $batchId;
                $query->update([
                    'article' => json_encode($article, JSON_THROW_ON_ERROR),
                    'level' => $entry['level'],
                    'objective' => $entry['objective'],
                ]);
            }
        });
    }

    private function ensureSupplementalLesson(array $entry): void
    {
        $group = DB::table('lesson_groups')->where('source_key', $entry['track_source_key'])->lockForUpdate()->first();
        if (!$group || !str_starts_with($entry['source_key'], 'supplemental:')) {
            throw new RuntimeException('Invalid supplemental lesson identity for '.$entry['slug']);
        }

        $existing = DB::table('lessons')->where('source_key', $entry['source_key'])->first();
        if ($existing) {
            if ($existing->lesson_group_id !== $group->id || $existing->title !== $entry['title']) {
                throw new RuntimeException('Supplemental lesson identity changed for '.$entry['slug']);
            }

            return;
        }

        DB::table('lessons')->insert([
            'source_key' => $entry['source_key'],
            'lesson_group_id' => $group->id,
            'slug' => $entry['slug'],
            'title' => $entry['title'],
            'position' => DB::table('lessons')->where('lesson_group_id', $group->id)->max('position') + 1,
            'article' => '{}',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
