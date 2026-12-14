<?php

namespace Database\Seeders;

use App\Enums\QuestionType;
use App\Models\Question;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class CuratedQuestionSeeder extends Seeder
{
    public function run(): void
    {
        $batches = $this->read('curated-question-batches');
        foreach ($batches as $batch) {
            $entries = $this->read($batch);
            DB::transaction(function () use ($entries): void {
                foreach ($entries as $entry) {
                    $this->publish($entry);
                }
            });
        }
    }

    private function read(string $file): array
    {
        return json_decode(file_get_contents(database_path("content/$file.json")), true, flags: JSON_THROW_ON_ERROR);
    }

    private function publish(array $entry): void
    {
        $key = 'curated:'.$entry['key'];
        $question = Question::query()->where('source_key', $entry['question_source_key'])->lockForUpdate()->firstOrFail();
        if ($question->type->value !== $entry['type'] || $question->lesson->retired_at !== null) {
            throw new RuntimeException('Curated question has the wrong type or lesson for '.$key);
        }

        $options = $entry['options'] ?? [];
        $correct = count(array_filter($options, fn (array $option): bool => $option[1]));
        if ($question->type->isChoice()
            ? ($correct < 1 || $correct >= count($options) || ($question->type === QuestionType::SingleChoice && $correct !== 1))
            : $options !== []) {
            throw new RuntimeException('Curated question has invalid choices for '.$key);
        }

        $reference = $entry['reference'];
        if (!filter_var($reference, FILTER_VALIDATE_URL) || parse_url($reference, PHP_URL_SCHEME) !== 'https') {
            throw new RuntimeException('Curated question requires an HTTPS reference for '.$key);
        }
        $details = ['title' => $entry['title'], 'reference' => $reference] + ($entry['details'] ?? []);
        $answer = json_encode($entry['answer'], JSON_THROW_ON_ERROR);
        $variant = $question->variants()->where('source_key', $key)->first();
        if ($variant) {
            $storedOptions = $variant->options()->orderBy('position')->get()
                ->map(fn ($option) => [$option->text, $option->is_correct, $option->rationale])->all();
            if ($variant->prompt !== $entry['prompt'] || $variant->answer !== $answer || $variant->details !== $details || $storedOptions !== $options) {
                throw new RuntimeException('Use a new key to change previously published question content for '.$key);
            }

            return;
        }

        $variantId = DB::table('question_variants')->insertGetId([
            'source_key' => $key,
            'question_id' => $question->id,
            'prompt' => $entry['prompt'],
            'answer' => $answer,
            'details' => json_encode($details, JSON_THROW_ON_ERROR),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        foreach ($options as $index => [$text, $isCorrect, $rationale]) {
            DB::table('question_options')->insert([
                'source_key' => $key.':'.($index + 1),
                'question_variant_id' => $variantId,
                'option_key' => 'choice-'.($index + 1),
                'text' => $text,
                'is_correct' => $isCorrect,
                'rationale' => $rationale,
                'position' => $index + 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
