<?php

namespace Database\Seeders;

use App\Enums\QuestionType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class QuestionWithdrawalSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('content/question-withdrawals.json');
        $withdrawals = json_decode(file_get_contents($path), true, flags: JSON_THROW_ON_ERROR);
        $reasons = ['rubric_placeholder', 'generic_distractors'];
        if (array_diff($withdrawals, $reasons)) {
            throw new RuntimeException('Question withdrawal manifest contains an unknown reason');
        }

        DB::transaction(function () use ($withdrawals, $reasons): void {
            foreach ($reasons as $reason) {
                $keys = array_keys(array_filter($withdrawals, fn (string $value): bool => $value === $reason));
                foreach (array_chunk($keys, 500) as $batch) {
                    $choiceCount = DB::table('question_variants')
                        ->join('questions', 'questions.id', '=', 'question_variants.question_id')
                        ->whereIn('questions.type', [QuestionType::SingleChoice->value, QuestionType::MultipleChoice->value])
                        ->whereIn('question_variants.source_key', $batch)
                        ->count();
                    if ($choiceCount !== count($batch)) {
                        throw new RuntimeException('Import the matching choice variants before applying '.$reason);
                    }

                    DB::table('question_variants')->whereIn('source_key', $batch)
                        ->where(fn ($rows) => $rows->whereNull('withdrawal_reason')->orWhere('withdrawal_reason', '!=', $reason))
                        ->update(['withdrawal_reason' => $reason]);
                }
            }

            DB::table('question_variants')->whereIn('withdrawal_reason', $reasons)
                ->whereNotIn('source_key', array_keys($withdrawals))->update(['withdrawal_reason' => null]);
        });
    }
}
