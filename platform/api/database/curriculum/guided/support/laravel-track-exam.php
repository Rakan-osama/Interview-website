<?php

$review = require __DIR__.'/artifact-exercise.php';

return static function (
    string $chapter,
    string $intro,
    string $goal,
    string $starter,
    array $steps,
    string $expected,
    string $hint,
    string $solution,
    array $verification,
    string $examCase,
    array $choices,
    array $diagnosis,
    array $test,
    array $terms,
) use ($review): array {
    $sourceKey = 'laravel-12-'.$chapter;
    $reference = config('curriculum_sources.sources.'.$sourceKey);

    return $review(
        $intro, $goal, $starter, $steps, $expected, $hint, $solution, $verification,
        [$reference['title'] => $reference['url'], 'Laravel 12 documentation' => 'https://laravel.com/docs/12.x'],
        $examCase, $choices, $diagnosis, $test, 'Review the practice case',
    ) + [
        'trackExam' => [
            'sourceKeys' => [$sourceKey, 'laravel-docs'],
            'terms' => $terms,
            'mechanism' => implode(' ', array_values($terms)),
            'why' => $solution,
            'pitfall' => $hint,
            'production' => $verification[0],
            'tradeoff' => $verification[1],
        ],
    ];
};
