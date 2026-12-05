<?php

namespace App\Domain\Assessment;

use App\Models\LessonQuestion;

final class PracticeRubric
{
    public static function for(LessonQuestion $question): array
    {
        if ($question->version >= 5) {
            return $question->criteria->map(fn ($criterion): array => [
                'id' => $criterion->id, 'label' => $criterion->label,
                'description' => $criterion->description, 'weight' => (int) $criterion->weight,
            ])->all();
        }

        // Older question sets have an authored worked answer but their stored
        // rubric describes the lesson as a whole. Use the question's own answer.
        return self::fromWorkedAnswer((string) ($question->answer['detailed'] ?? ''));
    }

    public static function fromWorkedAnswer(string $answer): array
    {
        $answer = trim($answer);
        if ($answer === '') {
            return [];
        }
        $claims = preg_split('/(?<=[.!?])\s+(?=[A-Z])/u', $answer, 4) ?: [$answer];
        $count = count($claims);
        $weight = intdiv(100, $count);

        return array_map(static fn (int $index, string $claim): array => [
            'id' => 'worked-answer-'.($index + 1),
            'label' => 'Expected point '.($index + 1),
            'description' => $claim,
            'weight' => $weight + ($index === 0 ? 100 % $count : 0),
        ], array_keys($claims), $claims);
    }
}
