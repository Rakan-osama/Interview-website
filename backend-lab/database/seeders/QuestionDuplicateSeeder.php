<?php

namespace Database\Seeders;

use App\Models\QuestionOption;
use App\Models\QuestionVariant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class QuestionDuplicateSeeder extends Seeder
{
    public function run(): void
    {
        $mapping = json_decode(file_get_contents(database_path('content/question-duplicates.json')), true, flags: JSON_THROW_ON_ERROR);
        if (array_intersect_key($mapping, array_flip($mapping))) {
            throw new RuntimeException('Duplicate links must point to retained variants');
        }

        DB::transaction(function () use ($mapping): void {
            foreach (array_chunk($mapping, 500, preserve_keys: true) as $batch) {
                $variants = QuestionVariant::query()->with(['question', 'options'])
                    ->whereIn('source_key', array_unique([...array_keys($batch), ...array_values($batch)]))
                    ->lockForUpdate()->get()->keyBy('source_key');
                foreach ($batch as $duplicateKey => $retainedKey) {
                    $duplicate = $variants->get($duplicateKey);
                    $retained = $variants->get($retainedKey);
                    if (!$duplicate || !$retained || $retained->duplicate_of_variant_id !== null
                        || $this->content($duplicate) !== $this->content($retained)) {
                        throw new RuntimeException('Cannot publish duplicate variant link for '.$duplicateKey);
                    }

                    if ($duplicate->duplicate_of_variant_id !== $retained->id) {
                        DB::table('question_variants')->where('id', $duplicate->id)
                            ->update(['duplicate_of_variant_id' => $retained->id]);
                    }
                }
            }
        });
    }

    private function content(QuestionVariant $variant): array
    {
        $question = $variant->question;

        return [
            $question->lesson_id, $question->title, $question->type, $variant->prompt, $variant->answer,
            $variant->details['context'] ?? null, $variant->details['artifact'] ?? null,
            $variant->options->map(fn (QuestionOption $option) => [
                $option->text, $option->is_correct, $option->rationale,
            ])->sort()->values()->all(),
        ];
    }
}
