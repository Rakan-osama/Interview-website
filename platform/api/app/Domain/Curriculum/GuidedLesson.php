<?php

namespace App\Domain\Curriculum;

final class GuidedLesson
{
    public static function find(?string $key): ?array
    {
        return self::all()[$key] ?? null;
    }

    public static function all(): array
    {
        static $lessons;
        if ($lessons === null) {
            $lessons = [];
            foreach (glob(database_path('curriculum/guided/*.php')) ?: [] as $file) {
                $batch = require $file;
                if (array_intersect_key($lessons, $batch)) {
                    throw new \LogicException("Duplicate guided lesson in {$file}.");
                }
                $lessons += $batch;
            }
        }

        return $lessons;
    }

    public static function choice(string $prompt, array $artifact, array $options, string $explanation): array
    {
        return self::question('single_choice', $prompt, $artifact, $explanation) + [
            'options' => array_map(
                fn (array $option): array => ['text' => $option[0], 'correct' => $option[1], 'rationale' => $option[2]],
                $options,
            ),
        ];
    }

    public static function question(string $type, string $prompt, array $artifact, string $explanation): array
    {
        return [
            'type' => $type,
            'prompt' => $prompt,
            'artifact' => $artifact,
            'answer' => [
                'direct' => $explanation,
                'reasoning' => $explanation,
                'detailed' => $explanation,
                'commonMistake' => 'Check the proposed answer against the exact input and the observed behavior.',
            ],
        ];
    }
}
