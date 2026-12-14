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
        $choiceTypes = [QuestionType::SingleChoice->value, QuestionType::MultipleChoice->value];
        $typesByReason = [
            'rubric_placeholder' => $choiceTypes,
            'generic_distractors' => $choiceTypes,
            'scaffold_artifact' => [QuestionType::ArtifactAnalysis->value],
        ];
        $reasons = array_keys($typesByReason);
        if (array_diff($withdrawals, $reasons)) {
            throw new RuntimeException('Question withdrawal manifest contains an unknown reason');
        }

        DB::transaction(function () use ($withdrawals, $reasons, $typesByReason): void {
            foreach ($typesByReason as $reason => $types) {
                $keys = array_keys(array_filter($withdrawals, fn (string $value): bool => $value === $reason));
                foreach (array_chunk($keys, 500) as $batch) {
                    $variantCount = DB::table('question_variants')
                        ->join('questions', 'questions.id', '=', 'question_variants.question_id')
                        ->whereIn('questions.type', $types)
                        ->whereIn('question_variants.source_key', $batch)
                        ->count();
                    if ($variantCount !== count($batch)) {
                        throw new RuntimeException('Import the matching question variants before applying '.$reason);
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
