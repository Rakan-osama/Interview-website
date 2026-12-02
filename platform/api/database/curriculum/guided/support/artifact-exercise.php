<?php

[, $exam] = require __DIR__.'/php-exercises.php';

return static function (
    string $intro, string $goal, string $starter, array $steps, string $expected, string $hint,
    string $solution, array $verification, array $sources, string $context, array $choices,
    array $diagnosis, array $tests, string $label,
) use ($exam): array {
    return [
        'intro' => $intro, 'goal' => $goal, 'starter' => $starter, 'steps' => $steps, 'expected' => $expected,
        'hint' => $hint, 'solution' => $solution, 'checks' => '',
        'exercise' => ['kind' => 'artifact', 'label' => $label, 'verification' => $verification],
        'sources' => array_map(static fn (string $title, string $url): array => ['title' => $title, 'url' => $url], array_keys($sources), array_values($sources)),
        'questions' => $exam($context, $choices, $diagnosis, $tests, kind: 'case evidence', language: 'text'),
    ];
};
