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
        foreach ($batches as $batchId) {
            $this->publish($batchId);
        }
    }

    private function publish(string $batchId): void
    {
        $entries = json_decode(file_get_contents(database_path("content/$batchId.json")), true, flags: JSON_THROW_ON_ERROR);

        DB::transaction(function () use ($entries, $batchId): void {
            foreach ($entries as $entry) {
                $query = DB::table('lessons')->where('source_key', $entry['source_key'])->whereNull('retired_at');
                $lesson = (clone $query)->lockForUpdate()->first();
                if (!$lesson || $lesson->slug !== $entry['slug']) {
                    throw new RuntimeException('Import the matching source lesson before publishing '.$entry['slug']);
                }

                $article = json_decode($lesson->article, true, flags: JSON_THROW_ON_ERROR);
                $article['interview_question'] = $entry['question'];
                $article['model_answer'] = $entry['answer'];
                unset($article['common_mistake']);
                $article['learning_content'] = json_encode([
                    'definition' => $entry['explanation'],
                    'artifacts' => [[
                        'language' => $entry['language'] ?? 'php', 'label' => 'Worked example', 'purpose' => $entry['objective'],
                        'content' => $entry['code'], 'walkthrough' => [], 'expectedResult' => $entry['expected'],
                    ]],
                ], JSON_THROW_ON_ERROR);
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
}
