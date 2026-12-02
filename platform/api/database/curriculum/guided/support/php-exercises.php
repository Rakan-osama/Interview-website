<?php

use App\Domain\Curriculum\GuidedLesson;

// Each lab has its own inputs, behavior and assertions. Only the output format is shared.
$checks = static fn (string $cases): string => <<<'PHP'

function checkCase(string $name, bool $passes): void
{
    echo ($passes ? 'PASS ' : 'FAIL '), $name, PHP_EOL;
}

PHP
.$cases;

$exam = static function (string $code, array $choices, array $diagnosis, array $test, string $kind = 'code', string $language = 'php'): array {
    $artifact = ['kind' => $kind, 'language' => $language, 'content' => $code];
    $questions = array_map(static function (array $question) use ($artifact): array {
        [$prompt, $correct, $reason, $wrong1, $why1, $wrong2, $why2] = $question;

        return GuidedLesson::choice($prompt, $artifact, [
            [$correct, true, $reason], [$wrong1, false, $why1], [$wrong2, false, $why2],
        ], $reason);
    }, $choices);

    return [
        ...$questions,
        GuidedLesson::question('artifact_analysis', $diagnosis[0], $artifact, $diagnosis[1]),
        GuidedLesson::question('short_answer', $test[0], $artifact, $test[1]),
    ];
};

return [$checks, $exam];
