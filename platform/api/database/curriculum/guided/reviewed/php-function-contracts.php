<?php

use App\Domain\Curriculum\GuidedLesson;

[$checks, $exam] = require dirname(__DIR__).'/support/php-exercises.php';

$export = <<<'PHP'
<?php
declare(strict_types=1);

function exportReport(string $type, bool $includeTotals = false): string
{
    return $type.($includeTotals ? ':totals' : ':rows');
}
PHP;
$exportChecks = $checks(<<<'PHP'
$acceptedNamedCall = false;
$acceptedDefault = false;
try {
    $acceptedNamedCall = exportReport(format: 'csv', includeTotals: true) === 'csv:totals';
    $acceptedDefault = exportReport(format: 'json') === 'json:rows';
} catch (Error) {
    // A renamed parameter can fail before the body runs.
}
checkCase('Documented named arguments', $acceptedNamedCall);
checkCase('Named call with default', $acceptedDefault);
checkCase('Existing positional call', exportReport('csv', true) === 'csv:totals');
checkCase('Explicit false still selects rows', exportReport('json', false) === 'json:rows');
PHP);
$exportFix = <<<'PHP'
<?php
declare(strict_types=1);

function exportReport(string $format, bool $includeTotals = false): string
{
    $type = $format;
    return $type.($includeTotals ? ':totals' : ':rows');
}
PHP;
$exportQuestions = $exam(
    <<<'PHP'
function exportReport(string $type, bool $includeTotals = false): string {
    return $type.($includeTotals ? ':totals' : ':rows');
}
exportReport(format: 'csv', includeTotals: true);
PHP,
    [
        ['Which public call fails at binding time with the renamed exportReport signature?', "exportReport(format: 'csv', includeTotals: true)", 'The function declares type, so PHP reports an unknown named parameter format before entering the body.', "exportReport('csv', true)", 'The position and type of each argument stayed the same.', "exportReport(type: 'csv')", 'The new parameter name matches and PHP uses false for the omitted optional argument.'],
        ['What does exportReport(type: "csv") return with the shown signature?', 'csv:rows', 'The call binds type and uses the default false for includeTotals.', 'csv:totals', 'The branch that adds totals needs a true value.', 'An error about includeTotals', 'includeTotals is optional.'],
        ['Which change preserves old named callers while keeping the clearer internal variable?', 'Restore the public parameter $format and assign it to $type inside the function.', 'Binding uses the declaration. A local assignment preserves implementation terminology.', 'Keep $type public and add $format as a local variable.', 'Unknown named parameters fail before local variables exist.', 'Change only the order of the parameters.', 'The name format is still missing.'],
        ['What claim does a green exportReport("csv", true) test establish?', 'Existing callers that bind by position still receive the requested totals.', 'It exercises the positional contract without exercising the old public name.', 'Every documented named call remains compatible.', 'The test does not bind format by name.', 'The default false still works.', 'This test provides the optional argument.'],
    ],
    ['Repair exportReport and keep its existing named and positional calls working.', 'Restore the public name format and use a local variable if desired. Preserve the false default and the original rows or totals output.'],
    ['List three regression calls for the old exportReport contract and specify the expected result for each call.', 'Assert exportReport(format: "csv", includeTotals: true) returns csv:totals. Assert exportReport("csv", true) returns csv:totals. Assert exportReport(format: "json") returns json:rows because the default is false.'],
);
$exportQuestions[4]['artifact'] = ['kind' => 'php-practice', 'language' => 'php', 'content' => $export, 'checks' => $exportChecks, 'expected' => 'Four checks pass. The named CSV call returns csv:totals and the default JSON call returns json:rows.'];
$exportQuestions[4]['answer']['code'] = $exportFix;
$exportQuestions[4]['weight'] = 0;
$exportQuestions[4]['rubric'] = [
    ['label' => 'Named call', 'description' => 'Keep the public argument named format.'],
    ['label' => 'Positional call', 'description' => 'Preserve argument order and accepted types.'],
    ['label' => 'Default', 'description' => 'Keep includeTotals optional with a false default.'],
    ['label' => 'Output', 'description' => 'Return the format plus the rows or totals suffix as requested.'],
];
$exportQuestions[5]['rubric'] = [
    ['label' => 'Named compatibility', 'description' => 'Call exportReport using format: and verify csv:totals.', 'weight' => 35],
    ['label' => 'Positional compatibility', 'description' => 'Call exportReport using positional arguments and verify csv:totals.', 'weight' => 25],
    ['label' => 'Optional default', 'description' => 'Omit includeTotals and assert that the result ends in :rows.', 'weight' => 25],
    ['label' => 'Regression evidence', 'description' => 'Explain how the named fixture detects a failure the positional fixture cannot.', 'weight' => 15],
];
$exportQuestions[5]['weight'] = 40;

$closureQuestions = $exam(
    <<<'PHP'
$fee = 5;
$snapshot = function (int $price) use ($fee): int { return $price + $fee; };
$live = function (int $price) use (&$fee): int { return $price + $fee; };
$fee = 9;
PHP,
    [
        ['What does $snapshot(20) return after the fee changes to 9?', '25', 'The snapshot closure captured the value 5 when the function was created.', '29', 'That is the live closure reading the referenced variable.', '20', 'The captured fee is added to the input.'],
        ['What does $live(20) return after the fee changes to 9?', '29', 'Capture by reference reads the current value of the shared variable.', '25', 'Only the by-value capture keeps the original fee.', '9', 'The closure also adds the price.'],
        ['Which form captures the current integer automatically by value?', 'fn (int $price): int => $price + $fee', 'An arrow function implicitly captures the outside scalar value.', 'function (int $price): int { return $price + $fee; }', 'An ordinary closure needs a use clause for this local variable.', 'function (int $price) use (&$fee): int { return $price + $fee; }', 'The explicit ampersand requests reference capture.'],
        ['What can changing a field of a captured mutable object affect?', 'Both the closure and the caller can observe the mutation on the same object.', 'Copying the variable’s value does not clone the underlying object.', 'Only a private copy that the closure creates automatically.', 'There is no automatic object clone.', 'Every object of the same class.', 'Only references to the same object observe the change.'],
    ],
    ['A quote must keep its original fee after the fee table reloads. Which capture would you choose, and what happens if the fee is held in a mutable settings object?', 'Capture the scalar fee by value at quote time. If you capture the settings object itself, later mutations to its fields remain visible. Read the scalar first or take an immutable snapshot.'],
    ['Give an exact test that distinguishes the snapshot and live quote calculations after the fee changes.', 'Set the fee to 5, create both closures, and change the fee to 9. For price 20, assert that the snapshot yields 25 and the live closure yields 29.'],
);
$closureQuestions[4]['rubric'] = [
    ['label' => 'Snapshot choice', 'description' => 'Choose by-value capture of the scalar fee.'],
    ['label' => 'Capture timing', 'description' => 'Explain that the scalar is captured when the closure is created.'],
    ['label' => 'Mutable object', 'description' => 'Explain that subsequent changes to the same settings object can be observed.'],
    ['label' => 'Enforce stability', 'description' => 'Read a scalar first or create an immutable snapshot of the settings.'],
];
$closureQuestions[5]['rubric'] = [
    ['label' => 'Setup', 'description' => 'Start with a fee of 5 and price of 20.'],
    ['label' => 'Timing', 'description' => 'Create both closures before changing the fee to 9.'],
    ['label' => 'Snapshot assertion', 'description' => 'Expect 25 when reading the captured original value.'],
    ['label' => 'Reference assertion', 'description' => 'Expect 29 when reading the currently referenced fee.'],
];

foreach ($exportQuestions as $position => &$question) {
    $question['weight'] ??= 15;
}
unset($question);
foreach ($closureQuestions as $position => &$question) {
    $question['weight'] = $position < 4 ? 15 : 20;
}
unset($question);

return [
    '0-16' => [
        'examVersion' => 5,
        'questions' => $exportQuestions,
        'teaching' => [
            'sections' => [
                ['title' => 'How PHP binds an argument', 'text' => 'PHP matches a positional argument to the next parameter in order. It matches a named argument to the exact parameter name. A call can supply named arguments out of order and omit optional parameters. An unknown name on an ordinary non-variadic function fails before it enters the body.'],
                ['title' => 'Why changing the name can break a release', 'text' => 'Tests that call a public method only by position can pass when named callers already fail. If a library documents a parameter name, keep it stable or introduce a new entry point and give callers time to migrate. An internal variable can be renamed independently.'],
            ],
            'examples' => [
                ['title' => 'Skip an optional parameter by naming the next one', 'language' => 'php', 'code' => "<?php\nfunction label(string \$name, string \$prefix = 'Order', bool \$upper = false): string {\n    \$label = \$prefix.' '.\$name;\n    return \$upper ? strtoupper(\$label) : \$label;\n}\necho label('A7', upper: true);", 'expected' => 'ORDER A7', 'walkthrough' => 'A7 binds to name by position. Naming upper lets prefix keep its default Order.'],
                ['title' => 'Keep an existing public API when renaming a variable', 'language' => 'php', 'code' => $exportFix."\necho exportReport(format: 'csv', includeTotals: true);", 'expected' => 'csv:totals', 'walkthrough' => 'The caller still binds the old name. The implementation can use type internally. The practice exercise checks the same public contract across more inputs.'],
            ],
        ],
    ],
    '0-7' => [
        'examVersion' => 5,
        'questions' => $closureQuestions,
        'teaching' => [
            'sections' => [
                ['title' => 'Arguments and captured state', 'text' => 'A closure is a function value. Callers provide its arguments each time they invoke it. Capture is separate. It gives the function access to values from where it was created. An arrow function captures outside variables by value automatically.'],
                ['title' => 'When an earlier value should stay fixed', 'text' => 'Capture the price or fee when making a quote that must stay stable. Use reference capture only when the function deliberately needs the current variable. Capturing a mutable object by value still shares the object itself.'],
            ],
            'examples' => [
                ['title' => 'Compare a saved value and a live variable', 'language' => 'php', 'code' => <<<'PHP'
<?php
$message = 'hello';
$saved = function () use ($message): string { return $message; };
$live = function () use (&$message): string { return $message; };
$message = 'world';
echo $saved(), ' / ', $live();
PHP, 'expected' => 'hello / world', 'walkthrough' => 'The saved closure captured hello at creation. The live closure references the variable changed to world.'],
                ['title' => 'Add a captured fee to a call-time price', 'language' => 'php', 'code' => <<<'PHP'
<?php
$fee = 5;
$total = fn (int $price): int => $price + $fee;
$fee = 9;
echo $total(20), ' / ', $total(30);
PHP, 'expected' => '25 / 35', 'walkthrough' => 'The two calls provide different prices, but the closure captured the original fee of 5.'],
            ],
        ],
    ],
];
