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
        $exact = json_decode(file_get_contents(database_path('content/question-duplicates.json')), true, flags: JSON_THROW_ON_ERROR);
        $choices = json_decode(file_get_contents(database_path('content/question-choice-equivalents.json')), true, flags: JSON_THROW_ON_ERROR);
        $written = json_decode(file_get_contents(database_path('content/question-written-equivalents.json')), true, flags: JSON_THROW_ON_ERROR);
        $equivalent = $choices + $written;
        $mapping = $exact + $equivalent;
        if (array_intersect_key($choices, $written)
            || array_intersect_key($exact, $equivalent)
            || array_intersect_key($mapping, array_flip($equivalent))
            || array_intersect_key($exact, array_flip($exact))) {
            throw new RuntimeException('Duplicate and equivalent question links must converge on retained variants');
        }

        DB::transaction(function () use ($mapping, $equivalent, $choices, $written): void {
            foreach (array_chunk($mapping, 500, preserve_keys: true) as $batch) {
                $roots = array_map(fn ($key) => $equivalent[$key] ?? $key, $batch);
                $variants = QuestionVariant::query()->with(['question', 'options'])
                    ->whereIn('source_key', array_unique([...array_keys($batch), ...array_values($batch), ...array_values($roots)]))
                    ->lockForUpdate()->get()->keyBy('source_key');
                foreach ($batch as $duplicateKey => $retainedKey) {
                    $duplicate = $variants->get($duplicateKey);
                    $retained = $variants->get($retainedKey);
                    $root = $variants->get($roots[$duplicateKey]);
                    if (!$duplicate || !$retained || !$root || $root->duplicate_of_variant_id !== null
                        || $this->assessment($duplicate) !== $this->assessment($retained)
                        || (!isset($equivalent[$duplicateKey]) && $duplicate->answer !== $retained->answer)
                        || (isset($choices[$duplicateKey]) && !$duplicate->question->type->isChoice())
                        || (isset($written[$duplicateKey]) && ($duplicate->question->type->isChoice() || $duplicate->options->isNotEmpty()))
                        || ($root->id !== $retained->id && $this->assessment($duplicate) !== $this->assessment($root))) {
                        throw new RuntimeException('Cannot publish duplicate variant link for '.$duplicateKey);
                    }

                    if ($duplicate->duplicate_of_variant_id !== $root->id) {
                        DB::table('question_variants')->where('id', $duplicate->id)
                            ->update(['duplicate_of_variant_id' => $root->id]);
                    }
                }
            }
        });
    }

    private function assessment(QuestionVariant $variant): array
    {
        $question = $variant->question;

        return [
            $question->lesson_id, $question->title, $question->type, $variant->prompt,
            $variant->details['context'] ?? null, $variant->details['artifact'] ?? null,
            $variant->options->map(fn (QuestionOption $option) => [
                $option->text, $option->is_correct, $option->rationale,
            ])->sort()->values()->all(),
        ];
    }
}
