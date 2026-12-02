<?php

[$checks, $exam] = require __DIR__.'/php-exercises.php';

return static function (
    string $intro, string $goal, array $steps, string $expected, string $hint,
    string $program, string $before, string $after, array $cases, array $sources,
    string $examCode, array $choices, array $diagnosis, array $regression,
) use ($checks, $exam): array {
    if (substr_count($program, $before) !== 1) {
        throw new LogicException('A design lab fix must target exactly one code fragment.');
    }
    $starter = "<?php\ndeclare(strict_types=1);\n\n".$program;
    $assertions = array_map(
        static fn (string $label, string $condition): string => 'checkCase('.var_export($label, true).', '.$condition.');',
        array_keys($cases), array_values($cases),
    );

    return [
        'intro' => $intro, 'goal' => $goal, 'steps' => $steps, 'expected' => $expected, 'hint' => $hint,
        'starter' => $starter, 'solution' => str_replace($before, $after, $starter),
        'checks' => $checks(implode("\n", $assertions)),
        'sources' => array_map(static fn (string $title, string $url): array => ['title' => $title, 'url' => $url], array_keys($sources), array_values($sources)),
        'questions' => $exam($examCode, $choices, $diagnosis, $regression),
    ];
};
