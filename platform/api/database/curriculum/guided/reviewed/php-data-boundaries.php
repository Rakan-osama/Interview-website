<?php

$sample = static fn (string $title, string $code, string $expected, string $walkthrough): array =>
    ['title' => $title, 'language' => 'php', 'code' => "<?php\n".$code, 'expected' => $expected, 'walkthrough' => $walkthrough];
$idea = static fn (string $title, string $text): array => compact('title', 'text');

return [
    '0-0' => ['teaching' => [
        'sections' => [
            $idea('Strict types check calls at the PHP boundary', 'PHP can coerce some scalar arguments unless the call is made in a file with strict_types=1. The call site decides strictness for ordinary PHP function calls. Existing PHP integers still satisfy an int declaration.'),
            $idea('Validate external input before passing it to domain code', 'An HTML form often supplies a string for a quantity. Decide which external representations are valid, convert them explicitly, and call a typed operation with the validated result. A PHP type declaration does not establish that a value is within your business range.'),
        ],
        'examples' => [
            $sample('A numeric string is rejected by a strict int call', <<<'PHP'
declare(strict_types=1);
function cents(int $value): int { return $value; }
try {
    cents('125');
} catch (TypeError) {
    echo 'integer required';
}
PHP, 'integer required', 'The argument looks numeric but its PHP type is string. The function body is not called.'),
            $sample('A valid integer can still violate the business rule', <<<'PHP'
declare(strict_types=1);
function orderQuantity(int $quantity): int
{
    if ($quantity < 1) {
        throw new InvalidArgumentException('positive quantity required');
    }
    return $quantity;
}
try {
    orderQuantity(0);
} catch (InvalidArgumentException $error) {
    echo $error->getMessage();
}
PHP, 'positive quantity required', 'Zero satisfies the PHP type. The application must enforce the positive-quantity rule separately.'),
        ],
    ]],
    '0-1' => ['teaching' => [
        'sections' => [
            $idea('Choose equality based on the meaning of the value', 'Strict comparison checks both type and value. Loose comparison can convert inputs when their types differ. Normalize deliberately first if your business rule treats integer 0 and string "0" as equivalent.'),
            $idea('Use separate checks for existence, null and false-like values', 'A configuration can distinguish a missing key, a null value and a valid value of 0. array_key_exists tests membership, isset tests existence with a non-null value, and empty combines several false-like cases.'),
        ],
        'examples' => [
            $sample('Compare numbers arriving from different boundaries', <<<'PHP'
$raw = '0';
$validated = 0;
echo ($raw == $validated ? 'equal' : 'different'), '/', ($raw === $validated ? 'equal' : 'different');
PHP, 'equal/different', 'Loose comparison can coerce the numeric string. Strict comparison keeps the distinction between the raw and validated values.'),
            $sample('Tell absent and explicit null apart', <<<'PHP'
$preferences = ['limit' => null, 'retries' => 0];
echo array_key_exists('limit', $preferences) ? 'known / ' : 'missing / ';
echo isset($preferences['limit']) ? 'set / ' : 'null / ';
echo $preferences['retries'] === 0 ? 'zero' : 'different';
PHP, 'known / null / zero', 'A nullable field and a present zero both have useful meaning. Testing empty would erase that distinction.'),
        ],
    ]],
    '0-8' => ['teaching' => [
        'sections' => [
            $idea('Yield one value at a time', 'A generator resumes when the caller asks for another item. It can process input without building a whole result array when the consumer only needs one item at a time.'),
            $idea('Memory savings depend on both producer and consumer', 'Converting a generator to an array still collects all values. A generator may also read from an implementation that buffers input before yielding. Measure peak memory for the complete path, including the consumer and input driver.'),
        ],
        'examples' => [
            $sample('Stop after the first result without running the rest', <<<'PHP'
function actions(): Generator
{
    echo 'first ';
    yield 1;
    echo 'second ';
    yield 2;
}
foreach (actions() as $action) {
    echo $action;
    break;
}
PHP, 'first 1', 'The caller exits the loop immediately. Code after the first yield has not executed.'),
            $sample('Collect every result when a caller really needs an array', <<<'PHP'
function totals(): Generator
{
    yield 30;
    yield 70;
}
$collected = iterator_to_array(totals(), preserve_keys: false);
echo count($collected), '/', array_sum($collected);
PHP, '2/100', 'Converting the generator consumes every yielded value. Use it when the array is needed and the input size is bounded.'),
        ],
    ]],
    '0-13' => ['teaching' => [
        'sections' => [
            $idea('Distinguish malformed JSON from a valid null value', 'When parsing without exceptions, json_decode can return null for both valid JSON null and a decoding failure. JSON_THROW_ON_ERROR makes invalid JSON produce JsonException so the caller can distinguish the two paths.'),
            $idea('Validate fields after parsing', 'Valid JSON can still have the wrong shape, omit fields or provide values outside the accepted range. If a numeric identifier may exceed the platform integer range, use JSON_BIGINT_AS_STRING or require the producer to send it as an explicit string.'),
        ],
        'examples' => [
            $sample('Handle a valid null and a broken object separately', <<<'PHP'
foreach (['null', '{"id":'] as $body) {
    try {
        $value = json_decode($body, true, flags: JSON_THROW_ON_ERROR);
        echo $value === null ? 'valid null ' : 'value ';
    } catch (JsonException) {
        echo 'invalid JSON';
    }
}
PHP, 'valid null invalid JSON', 'The literal null is a successful parse. The incomplete object enters the exception branch.'),
            $sample('Preserve a large numeric identifier as a string', <<<'PHP'
$body = '{"id":922337203685477580812}';
$data = json_decode($body, true, flags: JSON_THROW_ON_ERROR | JSON_BIGINT_AS_STRING);
echo get_debug_type($data['id']), '/', $data['id'];
PHP, 'string/922337203685477580812', 'The string flag prevents that identifier from being approximated as a floating-point value.'),
        ],
    ]],
];
