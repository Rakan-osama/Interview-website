<?php

[$checks, $exam] = require __DIR__.'/support/php-exercises.php';

$objects = <<<'PHP'
<?php
declare(strict_types=1);

final class CartLine
{
    public function __construct(public int $quantity) {}
}

function previewQuantity(CartLine $line, int $quantity): CartLine
{
    $preview = $line;
    $preview->quantity = $quantity;
    return $preview;
}

$cart = new CartLine(2);
$preview = previewQuantity($cart, 5);
echo "Cart: {$cart->quantity}, preview: {$preview->quantity}", PHP_EOL;
PHP;

$closures = <<<'PHP'
<?php
declare(strict_types=1);

function buildQuotes(int $baseFee, array $feeChanges): array
{
    $quote = fn (int $subtotal): int => $subtotal + $baseFee;
    $totals = [];
    foreach ($feeChanges as $baseFee) {
        $totals[] = $quote(1000);
    }
    return $totals;
}

echo json_encode(buildQuotes(100, [200, 350]), JSON_THROW_ON_ERROR), PHP_EOL;
PHP;

$match = <<<'PHP'
<?php
declare(strict_types=1);

enum ParcelState: string
{
    case Ready = 'ready';
    case Sent = 'sent';
}

function parcelLabel(string $value): string
{
    return match ($value) {
        'ready' => 'Waiting for pickup',
        'sent' => 'In transit',
    };
}

try {
    echo parcelLabel('returned'), PHP_EOL;
} catch (UnhandledMatchError $error) {
    echo get_class($error), ': ', $error->getMessage(), PHP_EOL;
}
PHP;

$matchFix = <<<'PHP'
    $state = ParcelState::tryFrom($value);
    if ($state === null) {
        return 'Unknown parcel state';
    }

    return match ($state) {
        ParcelState::Ready => 'Waiting for pickup',
        ParcelState::Sent => 'In transit',
    };
PHP;

$named = <<<'PHP'
<?php
declare(strict_types=1);

// Previously, the public first parameter was named $title.
function notification(string $heading, string $body = ''): string
{
    return $heading.': '.$body;
}

try {
    echo notification(title: 'Delivery', body: 'Today'), PHP_EOL;
} catch (Error $error) {
    echo $error->getMessage(), PHP_EOL;
}
PHP;

$iterables = <<<'PHP'
<?php
declare(strict_types=1);

function summarize(iterable $amounts): array
{
    $count = count($amounts);
    $total = 0;
    foreach ($amounts as $amount) {
        $total += $amount;
    }
    return ['count' => $count, 'total' => $total];
}

function invoices(): Generator
{
    yield 15;
    yield 20;
}

try {
    echo json_encode(summarize(invoices()), JSON_THROW_ON_ERROR), PHP_EOL;
} catch (TypeError $error) {
    echo $error->getMessage(), PHP_EOL;
}
PHP;

$types = <<<'PHP'
<?php
declare(strict_types=1);

function headline(array | Traversable | Countable $items): string
{
    $count = count($items);
    $names = [];
    foreach ($items as $item) {
        $names[] = $item;
    }
    return $count.': '.implode(', ', $names);
}

final class PageCount implements Countable
{
    public function count(): int { return 3; }
}

try {
    echo headline(new PageCount()), PHP_EOL;
} catch (TypeError $error) {
    echo get_class($error), ': ', $error->getMessage(), PHP_EOL;
}
PHP;

$magic = <<<'PHP'
<?php
declare(strict_types=1);

final class Quote
{
    public int $reads = 0;
    private array $observations = [120, 150];

    public function __get(string $name): int
    {
        if ($name !== 'total') {
            throw new LogicException('Unknown quote field.');
        }
        $index = min($this->reads++, count($this->observations) - 1);
        return $this->observations[$index];
    }
}

function renderQuote(Quote $quote): array
{
    return ['logged' => $quote->total, 'displayed' => $quote->total];
}

$quote = new Quote();
echo json_encode(renderQuote($quote), JSON_THROW_ON_ERROR), PHP_EOL;
echo "Reads: {$quote->reads}", PHP_EOL;
PHP;

$magicFix = <<<'PHP'
    public function fetchTotal(): int
    {
        $index = min($this->reads++, count($this->observations) - 1);
        return $this->observations[$index];
    }
PHP;

return [
    '0-6' => [
        'intro' => 'Assigning an object to a second variable copies its identity. Both variables then access the same instance. This matters when a preview is supposed to show a possible edit without changing the real cart.',
        'goal' => 'Return a separate cart line with the preview quantity and leave the original untouched.',
        'steps' => [
            'The original CartLine contains quantity 2. Passing it to the function gives the parameter the same object identity.',
            'The assignment to $preview copies that identity. Updating its property also changes the CartLine visible through $cart.',
            'Cloning creates a separate instance. This example stores only an integer, so the copy is independent.',
            'If the object holds other mutable objects, an ordinary clone shares those nested objects. For that design, use immutable nested values or explicitly copy objects that the new instance owns.',
        ],
        'expected' => 'Starter: Cart: 5, preview: 5. Fixed: Cart: 2, preview: 5.',
        'hint' => 'Create a new object identity before setting the preview quantity.',
        'starter' => $objects,
        'solution' => str_replace('$preview = $line;', '$preview = clone $line;', $objects),
        'checks' => $checks(<<<'PHP'
checkCase('Cart quantity is unchanged', $cart->quantity === 2);
checkCase('Preview has requested quantity', $preview->quantity === 5);
checkCase('Preview has separate identity', $cart !== $preview);
$preview->quantity = 8;
checkCase('Later preview edit remains isolated', $cart->quantity === 2);
PHP),
        'sources' => [['title' => 'PHP objects and references', 'url' => 'https://www.php.net/manual/en/language.oop5.references.php']],
        'questions' => $exam(<<<'PHP'
$original = (object) ['city' => 'Cairo'];
$candidate = $original;
$candidate->city = 'Aswan';
PHP, [
            ['Why does original now report Aswan?', 'Both variables identify the same object', 'The assignment copies the object identity, so a property write is visible from both variables.', 'PHP aliases the two variable names automatically', 'No explicit variable alias was created with =&.', 'The object is passed through a global variable', 'The shared object identity explains the result without globals.'],
            ['How can a preview change city without affecting original?', 'Clone the object before writing the property', 'The cloned object gets a separate identity and the city is a scalar.', 'Unset candidate after setting city', 'By that point the write has already changed the shared instance.', 'Assign candidate to original again after the write', 'Both variables already see the same changed instance.'],
            ['If city were a mutable Address object, what else would you check after a plain clone?', 'Whether the cloned top-level object still shares Address', 'Cloning the outer object does not recursively clone its properties.', 'Whether cloning changed the string encoding', 'The isolation issue concerns object identity.', 'Whether strict types prevented cloning', 'Strict scalar call checks do not affect cloning.'],
            ['After the shown code, candidate is reassigned to an object whose city is Giza. What does original show?', 'Aswan', 'The shared object was already changed to Aswan. Reassignment changes which object candidate identifies.', 'Giza', 'Reassigning a normal variable does not reassign another variable.', 'Cairo', 'Reassignment cannot undo the earlier property write.'],
        ], ['Change the design so preview creation is safe if a nested address is mutable.', 'Construct a new customer preview with an independent address value, or use immutable address objects and return a replacement address when modifying it. A plain clone of the outer customer alone leaves a shared mutable address.'],
            ['Give assertions that distinguish separate identity from simply storing the same visible value.', 'Assert the preview and original are different instances, change the preview’s city, then assert the original city is unchanged. If nested address state matters, repeat the assertion with a change inside that address.']),
    ],
    '0-7' => [
        'intro' => 'A closure can use values from its surrounding code. An arrow function captures those variables by value when it is created. If a quoting rule needs to use a new fee each call, pass that fee explicitly.',
        'goal' => 'Use the current fee supplied by each iteration to compute its quote.',
        'steps' => [
            'The arrow function is created while $baseFee is 100, so its captured fee is a snapshot.',
            'The outer loop later assigns 200 and 350 to its own $baseFee variable. Those assignments leave the captured number unchanged.',
            'Pass the fee as an argument to make the input visible at the call site. Every invocation now uses its own fee.',
            'A long closure can capture by reference with use (&$baseFee) if shared state is intentional. Passing a parameter gives callers more control and makes a rule easier to test in isolation.',
        ],
        'expected' => 'Starter: [1100,1100]. Fixed: [1200,1350].',
        'hint' => 'Give the arrow function a fee parameter and supply it at the point where the quote is calculated.',
        'starter' => $closures,
        'solution' => str_replace(['fn (int $subtotal): int => $subtotal + $baseFee', '$quote(1000)'], ['fn (int $subtotal, int $fee): int => $subtotal + $fee', '$quote(1000, $baseFee)'], $closures),
        'checks' => $checks(<<<'PHP'
checkCase('Each quote uses its own fee', buildQuotes(100, [200, 350]) === [1200, 1350]);
checkCase('Zero fee is accepted', buildQuotes(100, [0]) === [1000]);
checkCase('An empty change list yields no quotes', buildQuotes(100, []) === []);
checkCase('Input order is retained', buildQuotes(100, [350, 200]) === [1350, 1200]);
PHP),
        'sources' => [['title' => 'Arrow functions and captured values', 'url' => 'https://www.php.net/manual/en/functions.arrow.php']],
        'questions' => $exam(<<<'PHP'
$discount = 15;
$apply = fn (int $price): int => $price - $discount;
$discount = 30;
echo $apply(100);
PHP, [
            ['When is the captured discount read?', 'At arrow function creation', 'The separate captured value is established while discount is 15.', 'At the first call', 'The capture happens before the original assignment changes.', 'Each time the arrow function returns', 'Returning does not create a new capture.'],
            ['Which form makes the pricing rule use a discount supplied by each caller?', 'fn (int $price, int $discount): int => $price - $discount', 'The discount is explicitly passed to each invocation.', 'fn (int $price): int => $price - $discount', 'That keeps a snapshot of the outer variable.', 'function (int $price) use ($discount) { return $price - $discount; }', 'This also captures by value.'],
            ['Which long closure form reads later changes in the outer variable?', 'function (int $price) use (&$discount) { return $price - $discount; }', 'The reference capture shares the outer variable’s binding.', 'function (int $price) use ($discount) { return $price - $discount; }', 'It copies the current value instead.', 'function (int $price) { return $price - $discount; }', 'The body has no local discount variable.'],
            ['What does the shown code print?', '85', 'The function captured 15, so the later assignment does not change the subtraction.', '70', 'This would require using 30 as the actual discount.', '100', 'The captured discount still applies.'],
        ], ['A quote must keep the original offer through checkout while a live preview uses current discounts. How would you represent the two rules?', 'Persist the accepted offer’s discount with the quote and pass it explicitly into checkout. Let the preview pass the current discount. This keeps the business policy visible and avoids accidental dependence on a shared variable.'],
            ['How would you test the difference between snapshot and current pricing?', 'Create an accepted offer when the discount is 15, then change the current discount to 30. For a price of 100, assert that the accepted offer remains 85 and the live preview returns 70.']),
    ],
    '0-10' => [
        'intro' => 'A backed enum gives your application a fixed set of states. Convert unrecognized wire values at the boundary before matching on states your application understands.',
        'goal' => 'Label known parcel states and give unknown external values a deliberate fallback.',
        'steps' => [
            'The string "returned" reaches a match expression with only ready and sent arms.',
            'PHP match compares strictly and throws UnhandledMatchError when no arm matches and there is no default.',
            'ParcelState::tryFrom turns a supported string into a known case and returns null for an unknown string.',
            'Handle null at the boundary. The remaining match can list every internal case explicitly, so a future case prompts a corresponding label decision.',
        ],
        'expected' => 'Starter prints UnhandledMatchError. Fixed prints Unknown parcel state.',
        'hint' => 'Convert the string with tryFrom and handle null before matching against enum cases.',
        'starter' => $match,
        'solution' => preg_replace('/    return match \(\$value\) \{.*?\n    \};/s', $matchFix, $match),
        'checks' => $checks(<<<'PHP'
checkCase('Ready parcel gets pickup label', parcelLabel('ready') === 'Waiting for pickup');
checkCase('Sent parcel gets transit label', parcelLabel('sent') === 'In transit');
foreach (['returned', 'READY'] as $input) {
    try {
        checkCase("Unknown input: {$input}", parcelLabel($input) === 'Unknown parcel state');
    } catch (UnhandledMatchError) {
        checkCase("Unknown input: {$input}", false);
    }
}
PHP),
        'sources' => [
            ['title' => 'Strict comparison and exhaustive match expressions', 'url' => 'https://www.php.net/manual/en/control-structures.match.php'],
            ['title' => 'Backed enums, from, and tryFrom', 'url' => 'https://www.php.net/manual/en/language.enumerations.backed.php'],
        ],
        'questions' => $exam(<<<'PHP'
enum Mode: string { case Active = 'active'; case Paused = 'paused'; }
$mode = Mode::tryFrom($value);
echo match ($mode) { Mode::Active => 'on', Mode::Paused => 'off' };
PHP, [
            ['Which method safely returns null for an unknown input string?', 'Mode::tryFrom', 'tryFrom can represent an unknown backing value as null.', 'Mode::from', 'from throws ValueError for an unknown backing value.', 'Mode::cases', 'cases returns all enum cases without converting the input.'],
            ['Where should a business-friendly response for unfamiliar input be chosen?', 'After tryFrom and before the enum-only match', 'Handle the input error before branching over valid domain cases.', 'Only in the matching branch for Mode::Paused', 'An unknown value is not a Paused case.', 'By converting every unknown string to Active', 'That would silently invent a valid state.'],
            ['What is the benefit of an explicit arm for each domain case?', 'A missing decision for a newly added case can be caught by a coverage test', 'The test can iterate over Mode::cases and assert that each case has a mapping.', 'It automatically adds branches when new cases appear', 'Adding an enum case does not modify existing match expressions.', 'It changes the comparison from strict to loose', 'match still compares strictly.'],
            ['What happens when the input is "retired" in the shown script?', 'An UnhandledMatchError is thrown for null', 'tryFrom returns null, which matches neither arm.', 'ValueError is thrown by tryFrom', 'ValueError is the unknown-value behavior of from.', 'The code prints off', 'Unknown input does not map to Mode::Paused.'],
        ], ['Update the flow so invalid external state gets a controlled response without treating it as a known mode.', 'Run tryFrom on validated string input. If the result is null, return a validation error or documented unknown state. Match the known enum cases after the guard.'],
            ['Which tests cover both a new internal case and unexpected external values?', 'Verify a label for each Mode::cases entry and explicitly assert the invalid-input behavior for strings such as "retired". The first check exposes missing internal arms; the second ensures the boundary handles unsupported input.']),
    ],
    '0-16' => [
        'intro' => 'PHP named arguments make call sites read like labels. Once callers rely on a public parameter name, renaming that parameter can break them even when the parameter’s position and type stay the same.',
        'goal' => 'Keep existing named and positional callers compatible while using a clearer internal variable.',
        'steps' => [
            'The existing named caller sends title and body.',
            'The public signature now expects heading. PHP raises Error for the unknown named parameter before entering the body.',
            'Restore title in the signature and assign it to a local heading variable if the internal terminology has changed.',
            'When evolving a public API, use compatibility tests for the documented call styles. Plan explicit migration when you truly need a breaking signature change.',
        ],
        'expected' => 'Starter prints Unknown named parameter $title. Fixed prints Delivery: Today.',
        'hint' => 'The external label can stay the same while you rename variables inside the function.',
        'starter' => $named,
        'solution' => str_replace(['notification(string $heading', "    return \$heading.': '.\$body;"], ['notification(string $title', "    \$heading = \$title;\n    return \$heading.': '.\$body;"], $named),
        'checks' => $checks(<<<'PHP'
try {
    checkCase('Old named call works', notification(title: 'Delivery', body: 'Today') === 'Delivery: Today');
    checkCase('Old named call can skip body', notification(title: 'Delivery') === 'Delivery: ');
} catch (Error) {
    checkCase('Old named call works', false);
    checkCase('Old named call can skip body', false);
}
checkCase('Positional call works', notification('Delivery', 'Today') === 'Delivery: Today');
checkCase('Default body still works', notification('Delivery') === 'Delivery: ');
PHP),
        'sources' => [['title' => 'PHP function arguments and named arguments', 'url' => 'https://www.php.net/manual/en/functions.arguments.php#functions.named-arguments']],
        'questions' => $exam(<<<'PHP'
// Old signature: exportReport(string $format, bool $includeTotals = false)
function exportReport(string $type, bool $includeTotals = false): void {}
exportReport(format: 'csv', includeTotals: true);
PHP, [
            ['What broke when format was renamed to type?', 'Callers that pass format by name', 'Named binding uses the public parameter name, and the original name no longer exists.', 'All calls using the first positional argument', 'Position and value type still match.', 'Only calls that omit includeTotals', 'The default for includeTotals did not change.'],
            ['How do you keep the existing API while using type inside?', 'Retain $format in the signature and create a local $type', 'The public binding stays stable while implementation terminology can change.', 'Keep $type in the signature and assign $format inside', 'The original named call fails before the body runs.', 'Move includeTotals before $type', 'That still loses the named label and may break positional calls.'],
            ['Why does a green test that calls exportReport("csv", true) give incomplete evidence?', 'It covers position but never exercises the public label used by named callers', 'Both call styles rely on different parts of the signature.', 'It skips the body entirely because it calls by position', 'The positional call does enter the function.', 'Positional calls are always deprecated', 'Both modes are supported.'],
            ['What happens before the shown call reaches the function body?', 'PHP throws Error for the unknown named parameter format', 'Argument binding fails before execution enters the function.', 'PHP binds format to the first parameter automatically', 'Unknown names are not matched by position.', 'The call is accepted but includeTotals becomes false', 'Binding fails rather than silently changing another argument.'],
        ], ['You must introduce a new public type parameter name. Describe a migration that preserves old library consumers.', 'Keep the old entry point and its format parameter as a forwarding wrapper. Add a separately documented entry point using type. Move consumers deliberately and remove the wrapper only in an announced breaking release.'],
            ['What tests would catch this rename before a release?', 'Keep a fixture using the documented named call and one using position, both with the optional argument supplied. Add a call that omits it to verify the old default.']),
    ],
    '0-19' => [
        'intro' => 'iterable promises that a value can be used in foreach. It does not promise a count, random access, or a second pass. A documented iterable function should work with a generator as well as an array.',
        'goal' => 'Summarize amounts in a single pass over any iterable of integers.',
        'steps' => [
            'The starter works with arrays because count accepts arrays and Countable objects.',
            'A Generator can be traversed but does not implement Countable, so count throws TypeError before the first row is read.',
            'Initialize the count to zero. Inside the loop, increase the count and sum for each amount.',
            'The summary keeps only two counters and never rewinds the input. Document integer element types separately because iterable alone does not check them.',
        ],
        'expected' => 'Starter shows a TypeError. Fixed prints {"count":2,"total":35}.',
        'hint' => 'Compute the count as you traverse so counting does not require a separate operation.',
        'starter' => $iterables,
        'solution' => str_replace(['$count = count($amounts);', '        $total += $amount;'], ['$count = 0;', "        \$count++;\n        \$total += \$amount;"], $iterables),
        'checks' => $checks(<<<'PHP'
try {
    checkCase('Generator is accepted', summarize(invoices()) === ['count' => 2, 'total' => 35]);
} catch (TypeError) {
    checkCase('Generator is accepted', false);
}
checkCase('Array is accepted', summarize([4, 7]) === ['count' => 2, 'total' => 11]);
checkCase('Empty input is neutral', summarize([]) === ['count' => 0, 'total' => 0]);
checkCase('Zero is counted', summarize([0]) === ['count' => 1, 'total' => 0]);
PHP),
        'sources' => [['title' => 'PHP iterable promises array or Traversable', 'url' => 'https://www.php.net/manual/en/language.types.iterable.php']],
        'questions' => $exam(<<<'PHP'
// $rows may come from an array or a generator that reads a file.
function checkBatch(iterable $rows): int {
    if (count($rows) === 0) { return 0; }
    $valid = 0;
    foreach ($rows as $row) { if ($row['valid']) { $valid++; } }
    return $valid;
}
PHP, [
            ['Which operation exceeds the declared iterable contract?', 'Calling count on the input', 'A generator supports foreach without implementing Countable.', 'Looping with foreach', 'Traversal is the capability promised by iterable.', 'Incrementing a local counter', 'That operates on a local integer.'],
            ['What should determine whether there were any valid rows?', 'The final value of the counter after one traversal', 'An empty iterable simply leaves the counter at zero.', 'An array cast of the input', 'Casting a generator does not consume it into its yielded values.', 'A preliminary rewind of every input', 'Some iterables cannot be reset or traversed again.'],
            ['Where should the shape of each row be guaranteed?', 'At the producer boundary or through explicit validation', 'The iterable hint says nothing about the elements.', 'By declaring strict_types in the consumer alone', 'Strict typing does not enforce nested iterable element shape.', 'By checking count before the loop', 'Length gives no evidence about row fields.'],
            ['What happens if the shown code receives a Generator?', 'TypeError before validation', 'count cannot count the Generator object.', 'It returns zero for any generator', 'The generator is rejected by count rather than measured as empty.', 'It counts all matching rows normally', 'Execution never reaches the traversal.'],
        ], ['Remove the unnecessary assumption while keeping the same contract for callers.', 'Initialize the counter and iterate once, validating each row as required. Return the counter. This naturally handles an empty input and a generator without an eager collection step.'],
            ['Which test demonstrates both generator compatibility and single-pass behavior?', 'Use a generator that increments a counter when yielding. Assert correct valid-row total and exactly one yield per expected row. Test the empty generator separately.']),
    ],
    '0-20' => [
        'intro' => 'A union accepts either capability. An intersection requires both. A function that counts and traverses an object must require both operations or choose an implementation that uses fewer capabilities.',
        'goal' => 'Accept arrays and objects that are both Traversable and Countable.',
        'steps' => [
            'The starter accepts an array or any object matching either interface.',
            'PageCount implements Countable, so it enters the function. Its count says 3, but it does not supply a traversal of item names.',
            'Use a grouped intersection inside the union. An array satisfies the array branch. An object must implement both interfaces to satisfy the other branch.',
            'The type checks that both operations exist, while tests still need to verify that count and iteration agree for a concrete implementation.',
        ],
        'expected' => 'Starter prints 3: for a count-only object. Fixed shows TypeError at the call boundary.',
        'hint' => 'Put Traversable and Countable together with & inside parentheses, retaining array as an alternative.',
        'starter' => $types,
        'solution' => str_replace('array | Traversable | Countable', 'array | (Traversable & Countable)', $types),
        'checks' => $checks(<<<'PHP'
checkCase('Array accepted', headline(['alpha', 'beta']) === '2: alpha, beta');
checkCase('Countable traversable accepted', headline(new ArrayIterator(['alpha'])) === '1: alpha');
checkCase('Empty array accepted', headline([]) === '0: ');
$rejected = false;
try { headline(new PageCount()); } catch (TypeError) { $rejected = true; }
checkCase('Count-only provider rejected at the boundary', $rejected);
PHP),
        'sources' => [['title' => 'PHP union, intersection, and DNF types', 'url' => 'https://www.php.net/manual/en/language.types.declarations.php']],
        'questions' => $exam(<<<'PHP'
// The report accepts arrays or objects it can both count and traverse.
function titleFor(array | Traversable | Countable $rows): string
{
    return count($rows).' rows available';
}
PHP, [
            ['Which kind of object can pass the signature but fail count?', 'A Traversable object that is not Countable', 'The union admits either type even though count needs Countable.', 'Any array with string keys', 'PHP can count associative arrays.', 'An object implementing both interfaces', 'That object satisfies count and traversal requirements.'],
            ['Which signature expresses the whole requirement?', 'array | (Traversable & Countable)', 'Arrays are accepted independently, while objects need both interfaces.', 'array | Traversable | Countable', 'This only requires one branch.', 'Traversable & Countable', 'That rejects arrays.'],
            ['If the implementation no longer needs the count, which narrower capability requirement fits?', 'iterable', 'The function only needs traversal, which arrays and Traversable objects provide.', 'Countable', 'Counting gives no promise of traversal.', 'Traversable & Countable', 'It would still require unused counting and reject arrays.'],
            ['An ArrayIterator contains three rows. What does the shown function return?', '"3 rows available"', 'ArrayIterator supports count and the code formats that result.', 'TypeError because ArrayIterator is not an array', 'It implements interfaces accepted by the signature.', '"0 rows available"', 'The iterator contains three items.'],
        ], ['Why might you choose a single-pass implementation over an intersection type?', 'If the report only needs a count after processing, increment a counter during traversal and accept iterable. If it needs an independent count before reading, require both capabilities for objects.'],
            ['Name fixtures to verify the grouped intersection accepts what the report needs.', 'Assert valid behavior for arrays and ArrayIterator. Use a Countable-only stub and a Traversable-only generator to verify they are rejected by the grouped type.']),
    ],
    '0-21' => [
        'intro' => 'A property read can execute code through __get. If it performs I/O or reads live prices, logging the property and rendering it may fetch two different values.',
        'goal' => 'Fetch the quote total once per render and reuse the same value for diagnostics and display.',
        'steps' => [
            'Quote has no declared total property, so reading it calls __get.',
            'The starter reads total twice. In this fixture, the first read returns 120 and the second returns 150.',
            'Replace the dynamic property with a named fetchTotal method and call it once. Store its result in a local value used by both outputs.',
            'A named method tells readers there is an operation at this point. In an application, keep a snapshot if several consumers must agree on the same observation.',
        ],
        'expected' => 'Starter: {"logged":120,"displayed":150} and two reads. Fixed: {"logged":120,"displayed":120} and one read.',
        'hint' => 'Make the fetch explicit, then hold the value for the rest of the render.',
        'starter' => $magic,
        'solution' => str_replace(
            "    return ['logged' => \$quote->total, 'displayed' => \$quote->total];",
            "    \$total = \$quote->fetchTotal();\n    return ['logged' => \$total, 'displayed' => \$total];",
            preg_replace('/    public function __get.*?\n    \}/s', $magicFix, $magic),
        ),
        'checks' => $checks(<<<'PHP'
$fresh = new Quote();
$first = renderQuote($fresh);
checkCase('First observation is logged', $first['logged'] === 120);
checkCase('First observation is displayed too', $first['displayed'] === 120);
checkCase('One read ran while rendering', $fresh->reads === 1);
checkCase('Next render reads the next observation', renderQuote($fresh) === ['logged' => 150, 'displayed' => 150]);
PHP),
        'sources' => [['title' => 'PHP property overloading and __get', 'url' => 'https://www.php.net/manual/en/language.oop5.overloading.php']],
        'questions' => $exam(<<<'PHP'
// Metric has no declared value property.
function display(Metric $metric): array {
    return ['audit' => $metric->value, 'ui' => $metric->value];
}
// Metric::__get returns the next observation on each read: 4, then 9.
PHP, [
            ['Why can audit and UI disagree within one call?', 'Each property access invokes __get independently', 'The two access operations can return different observations.', 'Returning an array sorts its values', 'The values are determined before the array is returned.', 'PHP evaluates only the first property access', 'Both expressions execute to construct the array.'],
            ['What design shows at the call site that data can be fetched?', 'A named read or fetch method', 'The name makes the runtime operation visible.', 'Rename value to status', 'Another dynamic property can still hide the same work.', 'Use an automatic getter for every field', 'That broadens the hidden dispatch pattern.'],
            ['When would separate reads be reasonable here?', 'When audit and UI intentionally measure two different instants', 'That should be an explicit requirement with distinct names and expected results.', 'Whenever readings might differ', 'Variation strengthens the case for a shared observation when equality is required.', 'Only when using integer observations', 'The data type does not decide whether observations must agree.'],
            ['What array does the shown function produce with the stated observations?', '["audit" => 4, "ui" => 9]', 'The reads execute left to right as written, using separate observed values.', '["audit" => 4, "ui" => 4]', 'That would require reusing the first observation.', '["audit" => 9, "ui" => 9]', 'The first read returns 4.'],
        ], ['Rewrite the usage so rendering fetches once and explains that behavior to future maintainers.', 'Call an explicit method such as fetchValue once, assign the result to a local snapshot, and use that value for both fields. Keep cheap local getters separate from operations that can perform I/O or read external state.'],
            ['What fixture would prove the logging path does not trigger an extra fetch?', 'Use a fake source that returns one value on the first call and a different value on the second. Assert both outputs use the first value and the fake reports exactly one invocation.']),
    ],
];
