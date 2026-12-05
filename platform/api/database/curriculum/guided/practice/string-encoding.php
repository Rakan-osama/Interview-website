<?php

use App\Domain\Curriculum\GuidedLesson;

[$checks] = require dirname(__DIR__).'/support/php-exercises.php';

$starter = <<<'PHP'
<?php
declare(strict_types=1);

if (!extension_loaded('mbstring')) {
    fwrite(STDERR, "This exercise requires mbstring. Enable it in local PHP and run php exercise.php.\n");
    exit(1);
}

function originalFitsLabel(string $label, int $limit): bool
{
    return strlen($label) <= $limit;
}

function fixedFitsLabel(string $label, int $limit): bool
{
    return mb_check_encoding($label, 'UTF-8') && mb_strlen($label, 'UTF-8') <= $limit;
}

$cases = [
    'resume' => true,
    // Add the other three inputs and their expected booleans.
];

$result = static fn (bool $value): string => $value ? 'accept' : 'reject';
foreach ($cases as $label => $shouldFit) {
    $original = originalFitsLabel($label, 6);
    $fixed = fixedFitsLabel($label, 6);
    $printable = mb_check_encoding($label, 'UTF-8') ? $label : 'invalid UTF-8 (hex '.bin2hex($label).')';
    echo $printable, ': expected ', $result($shouldFit),
        ' | original ', $result($original), $original === $shouldFit ? ' (pass)' : ' (fail)',
        ' | fixed ', $result($fixed), $fixed === $shouldFit ? ' (pass)' : ' (fail)', PHP_EOL;
}
PHP;

$solution = str_replace(
    '    // Add the other three inputs and their expected booleans.',
    <<<'PHP'
    'résumé' => true,
    'résuméx' => false,
    "\xFF" => false,
PHP,
    $starter,
);

$assertions = $checks(<<<'PHP'
checkCase('Accept six ASCII code points', ($cases['resume'] ?? null) === true);
checkCase('Accept six code points including accents', ($cases['résumé'] ?? null) === true);
checkCase('Reject seven code points', ($cases['résuméx'] ?? null) === false);
checkCase('Reject malformed UTF-8', ($cases["\xFF"] ?? null) === false);
PHP);

return [
    '0-17' => static function (array $lesson) use ($starter, $assertions, $solution): array {
        $lesson['examVersion'] = 6;
        $question = GuidedLesson::question(
            'short_answer',
            'Complete the test cases for fitsLabel with a limit of 6. Set the expected result for resume, résumé, résuméx, and the byte "\xFF". Run the file to compare the original and fixed implementations.',
            ['kind' => 'php-practice', 'language' => 'php', 'content' => $starter, 'checks' => $assertions,
                'requirements' => 'For the local fallback, enable mbstring in PHP 8.3 and run php exercise.php.',
                'expected' => 'All four cases pass against the fixed validator. The original rejects résumé and accepts the malformed byte.'],
            'Accept resume and résumé. Reject résuméx and the malformed byte. The original measures bytes, so it rejects résumé even though it has six code points. It also accepts the malformed byte because it counts bytes without validating UTF-8.',
        );
        $lesson['questions'][5] = $question + ['title' => 'Write the regression tests', 'weight' => 0, 'rubric' => []];
        $lesson['questions'][5]['answer']['code'] = $solution;
        $lesson['questions'][4]['title'] = 'Fix the label validator';
        $lesson['questions'][4]['prompt'] = 'Fix fitsLabel so café passes a four-code-point limit, cafés fails it, and malformed UTF-8 is rejected.';
        for ($position = 0; $position < 4; $position++) {
            $lesson['questions'][$position]['weight'] = 25;
        }

        return $lesson;
    },
];
