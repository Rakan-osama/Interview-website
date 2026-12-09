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
            $load = static fn (string $file): array => require $file;
            $catalog = [];
            foreach (glob(database_path('curriculum/guided/*.php')) ?: [] as $file) {
                $batch = $load($file);
                if (array_intersect_key($catalog, $batch)) {
                    throw new \LogicException("Duplicate guided lesson in {$file}.");
                }
                $catalog += $batch;
            }
            foreach (glob(database_path('curriculum/guided/reviewed/*.php')) ?: [] as $file) {
                foreach ($load($file) as $key => $revision) {
                    if (! isset($catalog[$key]) || (isset($revision['questions'])
                        && ($catalog[$key]['examVersion'] ?? 3) >= ($revision['examVersion'] ?? 0))) {
                        throw new \LogicException("Question-set review for {$key} must advance an existing version.");
                    }
                    $catalog[$key] = array_replace($catalog[$key], $revision);
                }
            }
            $catalog = array_map(BrowserPractice::addTo(...), $catalog);
            foreach (glob(database_path('curriculum/guided/practice/*.php')) ?: [] as $file) {
                foreach ($load($file) as $key => $revise) {
                    $previous = $catalog[$key] ?? throw new \LogicException("Unknown practice lesson {$key}.");
                    $revised = $revise($previous);
                    if (str_starts_with($key, 'track-exam:') || $revised['examVersion'] <= ($previous['examVersion'] ?? 3)) {
                        throw new \LogicException("Invalid practice revision for {$key}.");
                    }
                    $catalog[$key] = $revised + ['practiceReviewed' => true];
                }
            }
            $lessons = [];
            foreach ($catalog as $key => $lesson) {
                $lessons[$key] = FocusedDesign::topic($key)
                    ? FocusedDesign::revise($key, $lesson)
                    : TeachingMaterial::expand($key, $lesson);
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
