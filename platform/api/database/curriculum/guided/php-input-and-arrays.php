<?php

[$checks, $exam] = require __DIR__.'/support/php-exercises.php';

$strict = <<<'PHP'
<?php
declare(strict_types=1);

function totalCents(int $quantity, int $unitPrice): int
{
    return $quantity * $unitPrice;
}

function receipt(array $input): string
{
    $quantity = $input['quantity'] ?? null;
    try {
        return totalCents($quantity, 250).' cents';
    } catch (TypeError $error) {
        return (string) $error;
    }
}

echo receipt(['quantity' => '3']), PHP_EOL;
PHP;

$strictFix = <<<'PHP'
    if (is_string($quantity) && preg_match('/\A[1-9][0-9]{0,2}\z/', $quantity) === 1) {
        $quantity = (int) $quantity;
    }

    if (!is_int($quantity) || $quantity < 1 || $quantity > 999) {
        return 'Quantity must be a whole number from 1 to 999.';
    }

    return totalCents($quantity, 250).' cents';
PHP;

$keys = <<<'PHP'
<?php
declare(strict_types=1);

function customerIndex(array $rows): array
{
    $index = [];
    foreach ($rows as $row) {
        $index[$row['id']] = $row['name'];
    }
    return $index;
}

// The importer treats a numeric ID and a text ID as different kinds of identifier.
echo json_encode(customerIndex([
    ['id' => 7, 'name' => 'Sam'],
    ['id' => '7', 'name' => 'Nora'],
    ['id' => '07', 'name' => 'Mina'],
]), JSON_THROW_ON_ERROR), PHP_EOL;
PHP;

$merge = <<<'PHP'
<?php
declare(strict_types=1);

function applyPriceUpdates(array $current, array $updates): array
{
    return array_merge($current, $updates);
}

// Keys are product IDs, and values are prices in cents.
$prices = applyPriceUpdates([42 => 1200, 57 => 800], [42 => 1500, 93 => 900]);
echo json_encode($prices, JSON_THROW_ON_ERROR), PHP_EOL;
PHP;

$references = <<<'PHP'
<?php
declare(strict_types=1);

function applyDiscounts(array $prices): array
{
    foreach ($prices as &$price) {
        $price -= 10;
    }

    foreach ($prices as $price) {
        // Read each discounted price here to build a receipt.
    }
    return $prices;
}

echo json_encode(applyDiscounts([100, 200, 300]), JSON_THROW_ON_ERROR), PHP_EOL;
PHP;

$null = <<<'PHP'
<?php
declare(strict_types=1);

function reminderMinutes(array $patch, ?int $current): ?int
{
    return $patch['reminderMinutes'] ?? $current;
}

// Omit the key to keep the reminder. Send null to disable it.
echo json_encode(reminderMinutes(['reminderMinutes' => null], 15)), PHP_EOL;
PHP;

$json = <<<'PHP'
<?php
declare(strict_types=1);

function importItems(string $body): array
{
    return json_decode($body, true) ?? [];
}

try {
    echo json_encode(importItems('["widget",')), PHP_EOL;
} catch (JsonException | UnexpectedValueException $error) {
    echo get_class($error), ': ', $error->getMessage(), PHP_EOL;
}
PHP;

$jsonFix = <<<'PHP'
    $items = json_decode($body, false, 512, JSON_THROW_ON_ERROR);
    if (!is_array($items) || count(array_filter($items, 'is_string')) !== count($items)) {
        throw new UnexpectedValueException('Expected a JSON list of strings.');
    }
    return $items;
PHP;

$money = <<<'PHP'
<?php
declare(strict_types=1);

function cents(string $amount): int
{
    return (int) ((float) $amount * 100);
}

echo cents('0.29'), PHP_EOL;
PHP;

$moneyFix = <<<'PHP'
    if (preg_match('/\A(0|[1-9][0-9]{0,5})\.([0-9]{2})\z/', $amount, $parts) !== 1) {
        throw new InvalidArgumentException('Expected a decimal from 0.00 through 999999.99.');
    }
    return (int) $parts[1] * 100 + (int) $parts[2];
PHP;

$encoding = <<<'PHP'
<?php
declare(strict_types=1);

function fitsLabel(string $label, int $maxCodePoints): bool
{
    return strlen($label) <= $maxCodePoints;
}

echo fitsLabel('café', 4) ? 'Accepted' : 'Rejected', PHP_EOL;
PHP;

$encodingFix = <<<'PHP'
    if (!mb_check_encoding($label, 'UTF-8')) {
        return false;
    }
    return mb_strlen($label, 'UTF-8') <= $maxCodePoints;
PHP;

return [
    '0-0' => [
        'intro' => 'PHP function types protect the boundary of the function. A checkout may receive the text "3" from a form, while pricing code needs the integer 3. The strict call fails until the form value is validated and converted.',
        'goal' => 'Accept quantity 1–999 as an integer or a string of decimal digits without leading zeroes.',
        'steps' => [
            'The form value is a string. The ?? operator supplies null when the key is absent.',
            'This file declares strict types, so PHP checks the input before totalCents runs and throws TypeError for the string "3". The multiplication is never reached.',
            'The fix explicitly accepts only well-formed strings, then converts them. Checking the range and type after normalization also covers native integers, missing values and fractional input.',
            'In a multi-file app, strict scalar argument checking depends on the calling file. Put validation where input enters and keep a typed signature on the pricing function.',
        ],
        'expected' => 'Starter: TypeError on "3". Fixed: 750 cents. Input "3.5" should produce a validation message.',
        'hint' => 'Validate the string before casting. Casting "3.5" straight to int would silently change the input.',
        'starter' => $strict,
        'solution' => preg_replace('/    try \{.*?\} catch \(TypeError \$error\) \{.*?\n    \}/s', $strictFix, $strict),
        'checks' => $checks(<<<'PHP'
$invalid = 'Quantity must be a whole number from 1 to 999.';
checkCase('Form string is normalized', receipt(['quantity' => '3']) === '750 cents');
checkCase('Native integer is accepted', receipt(['quantity' => 4]) === '1000 cents');
checkCase('Fraction stays invalid', receipt(['quantity' => '3.5']) === $invalid);
checkCase('Missing value gets a validation message', receipt([]) === $invalid);
checkCase('Out of range integer is rejected', receipt(['quantity' => 1000]) === $invalid);
PHP),
        'sources' => [['title' => 'PHP strict typing and type declarations', 'url' => 'https://www.php.net/manual/en/language.types.declarations.php#language.types.declarations.strict']],
        'questions' => $exam(<<<'PHP'
// The caller receives an order count from a form.
declare(strict_types=1);
function subtotal(int $count): int { return $count * 400; }
echo subtotal($_POST['count']);
PHP, [
            ['The form sends the string "2". Where does execution stop?', 'At the typed function call with TypeError', 'The caller is strict and its argument is a string. The body never runs.', 'At the multiplication with TypeError', 'The argument check runs before multiplication.', 'It prints 800', 'That would require passing an integer or coercing the string.'],
            ['Which file controls scalar argument checking if subtotal is moved into pricing.php?', 'The file making the call', 'PHP uses the calling file’s strictness for the argument.', 'pricing.php alone', 'The callee’s declaration cannot make an external weak call strict.', 'The entry file for the entire application', 'Strictness is evaluated for the file containing the call.'],
            ['The order contract requires a positive whole count. Why check the text before casting?', 'Casting can turn a fractional string into a different accepted count', 'Casting "2.9" to int truncates it to 2 and hides invalid input.', 'Casting any string always throws', 'A numeric string can be converted.', 'The function requires the original text', 'The function intentionally accepts an integer.'],
            ['After a valid count is normalized to integer 2, what is the exact output?', '800', 'The typed call succeeds and two units cost 800 cents.', '2', 'The function returns the subtotal, not the count.', 'TypeError', 'The argument now has the required type.'],
        ], ['Describe a fix that accepts integers and well-formed positive decimal strings and rejects "2.9".', 'At the request boundary check for native integers or a complete match against the allowed decimal grammar. Convert only validated text, check size after normalization, and pass the integer into subtotal. Return a validation error to the caller for bad input.'],
            ['Give one normal and two failure cases that would catch accidental coercion.', 'Assert that "2" returns 800, "2.9" returns a validation error rather than 800, and missing count returns a validation error rather than reaching subtotal. Include integer 0 if the positive-count rule is important to the checkout.']),
    ],
    '0-3' => [
        'intro' => 'PHP arrays can store values by key. Some keys are converted during insertion, so integer 7 and string "7" refer to the same slot. An importer can overwrite a row if its own identity rules differ from PHP’s key rules.',
        'goal' => 'Index integer IDs and text IDs without merging their namespaces.',
        'steps' => [
            'The first row stores Sam under the integer key 7.',
            'The second row arrives with string "7". PHP converts that valid decimal integer key to integer 7 and overwrites Sam.',
            'String "07" keeps its leading zero and remains a string key.',
            'Prefix the key with the ID kind. The strings int:7 and text:7 preserve the original distinction and are safe to use for deterministic lookup.',
        ],
        'expected' => 'Starter: two rows survive. Fixed: three rows survive, including both 7 and "7".',
        'hint' => 'Choose a prefix from the type of the original ID before putting the value into the array.',
        'starter' => $keys,
        'solution' => str_replace(
            '$index[$row[\'id\']] = $row[\'name\'];',
            '$id = $row[\'id\'];'."\n".'        $key = (is_int($id) ? \'int:\' : \'text:\').$id;'."\n".'        $index[$key] = $row[\'name\'];',
            $keys,
        ),
        'checks' => $checks(<<<'PHP'
$index = customerIndex([
    ['id' => 7, 'name' => 'Sam'],
    ['id' => '7', 'name' => 'Nora'],
    ['id' => '07', 'name' => 'Mina'],
]);
checkCase('All three rows survive', count($index) === 3);
checkCase('Integer ID retained', ($index['int:7'] ?? null) === 'Sam');
checkCase('Text ID retained', ($index['text:7'] ?? null) === 'Nora');
checkCase('Leading zero preserved', ($index['text:07'] ?? null) === 'Mina');
PHP),
        'sources' => [['title' => 'PHP array key casts', 'url' => 'https://www.php.net/manual/en/language.types.array.php']],
        'questions' => $exam(<<<'PHP'
$vendor = [];
$vendor[12] = 'warehouse';
$vendor['12'] = 'marketplace';
$vendor['012'] = 'legacy';
PHP, [
            ['Which value is stored under integer key 12 at the end?', 'marketplace', 'String "12" is converted to the same integer key and overwrites the first value.', 'warehouse', 'The later write updates the same key.', 'legacy', '"012" retains its own text key.'],
            ['Why does casting each ID to string before using it as a key fail?', 'The resulting decimal strings can still become integer keys during insertion', 'The conversion occurs when assigning the key, after the explicit cast.', 'Casting distinguishes the original ID types', 'Both values become the same string "12".', 'PHP arrays forbid string keys', 'Non-numeric strings are normal array keys.'],
            ['Two suppliers may issue the same integer ID. What extra input should go into their key?', 'The supplier namespace plus the original ID kind and value', 'The lookup must reflect every part of the application identity.', 'The order in which records arrived', 'Arrival order does not give a stable identity for future lookups.', 'A constant prefix common to both suppliers', 'A common prefix does not separate suppliers.'],
            ['How many entries does count($vendor) return?', '2', 'The numeric keys collide and the padded key remains separate.', '3', 'Three assignments do not guarantee three distinct keys.', '1', 'The padded key survives independently.'],
        ], ['Explain how to preserve the ID type in each lookup and why the fix must apply on both writes and reads.', 'Generate a key such as int:12 or text:12 with one shared key function. All insertions and lookups should call it so they agree on the encoding. Validate that the input is an integer or a string before indexing.'],
            ['Give a test case that catches numeric coercion and loss of leading zeroes.', 'Insert integer 12, text "12", and text "012" with three different values. Assert three entries and assert that a lookup by each of those inputs returns its original value.']),
    ],
    '0-4' => [
        'intro' => 'Ask what the keys mean before combining two arrays. Product IDs are identifiers. A price update should replace a matching ID while preserving all the keys.',
        'goal' => 'Apply price updates keyed by integer product ID without renumbering the IDs.',
        'steps' => [
            'The current prices contain IDs 42 and 57. The updates replace 42 and introduce 93.',
            'array_merge appends numeric-keyed values and gives them new indexes, so the result prints as a four-element JSON list.',
            'array_replace keeps the original keys, overwrites 42, keeps 57, and adds 93.',
            'The + operator also preserves keys, but it keeps the left value on collisions. That fits defaults prioritized on the left, while this update contract requires the right value.',
        ],
        'expected' => 'Starter: [1200,800,1500,900]. Fixed: {"42":1500,"57":800,"93":900}.',
        'hint' => 'Use an operation that preserves numeric keys and takes the right-hand value on duplicate keys.',
        'starter' => $merge,
        'solution' => str_replace('array_merge', 'array_replace', $merge),
        'checks' => $checks(<<<'PHP'
checkCase('Existing price updated', ($prices[42] ?? null) === 1500);
checkCase('Unchanged price retained', ($prices[57] ?? null) === 800);
checkCase('New ID inserted', ($prices[93] ?? null) === 900);
checkCase('Original key order retained', array_keys($prices) === [42, 57, 93]);
checkCase('Empty updates are a no-op', applyPriceUpdates([42 => 1200], []) === [42 => 1200]);
PHP),
        'sources' => [
            ['title' => 'PHP array_merge and numeric key renumbering', 'url' => 'https://www.php.net/manual/en/function.array-merge.php'],
            ['title' => 'PHP array_replace and key precedence', 'url' => 'https://www.php.net/manual/en/function.array-replace.php'],
        ],
        'questions' => $exam(<<<'PHP'
$base = [10 => 'draft', 13 => 'ready'];
$changes = [10 => 'approved', 16 => 'queued'];
PHP, [
            ['The change list wins on conflict and keys are ticket IDs. Which operation applies this rule?', 'array_replace($base, $changes)', 'It preserves the keys and uses the latter value on collision.', '$base + $changes', 'The left side keeps ticket 10 as draft.', 'array_merge($base, $changes)', 'That appends both numeric-keyed values and renumbers them.'],
            ['Which operator implements a left-hand override with right-hand defaults?', '$base + $changes', 'The union keeps all left entries and adds right entries with absent keys.', 'array_replace($base, $changes)', 'That gives the right side precedence.', 'array_merge($base, $changes)', 'The numeric key identities would be lost.'],
            ['How would array_merge behave if the ticket keys were "T10", "T13", and "T16"?', 'It would preserve the text keys and replace the duplicate "T10"', 'For string keys, the later value overwrites an earlier one.', 'It would still produce indexes 0 through 3', 'Renumbering applies to numeric keys.', 'It would keep "draft" under "T10"', 'That is the left-precedence behavior of the union.'],
            ['Predict array_keys($base + $changes).', '[10, 13, 16]', 'The union retains the left keys and adds the missing right key.', '[0, 1, 2, 3]', 'Renumbering numeric keys is array_merge behavior.', '[10, 13]', 'The union does include newly introduced IDs.'],
        ], ['A function was reused for both an ordered list of events and this map of ticket IDs. What API change would make the difference clear?', 'Use separate operations. For event lists, append both lists in order. For ticket updates, replace values by ticket key and preserve those keys. Separate names and parameter documentation make the required behavior observable.'],
            ['Write one regression assertion that distinguishes the desired result from both array_merge and the left-first union.', 'Assert strict equality with [10 => "approved", 13 => "ready", 16 => "queued"]. The union retains "draft", and array_merge produces four renumbered entries.']),
    ],
    '0-5' => [
        'intro' => 'With foreach by reference, the loop variable becomes another name for an array element. After the loop, it still points at the final element. Reusing that variable can change data during a loop that looks read-only.',
        'goal' => 'Apply the discount once to each price and keep the resulting list stable during receipt generation.',
        'steps' => [
            'The first loop uses &$price, so subtracting 10 writes into each array element.',
            'At the end of that loop, $price still refers to the last entry, now 290.',
            'The second loop assigns each value to $price, writing through that surviving reference. It ends with 190 in the last entry instead of 290.',
            'unset($price) releases the variable binding without removing any element. Alternatively, write to $prices[$key] in an ordinary loop and avoid creating a reference.',
        ],
        'expected' => 'Starter: [90,190,190]. Fixed: [90,190,290].',
        'hint' => 'Immediately after the by-reference loop, unset the loop variable itself.',
        'starter' => $references,
        'solution' => str_replace('    foreach ($prices as $price)', "    unset(\$price);\n\n    foreach (\$prices as \$price)", $references),
        'checks' => $checks(<<<'PHP'
checkCase('All three discounted prices retained', applyDiscounts([100, 200, 300]) === [90, 190, 290]);
checkCase('Two distinct prices stay distinct', applyDiscounts([60, 90]) === [50, 80]);
checkCase('One item is discounted', applyDiscounts([90]) === [80]);
checkCase('Empty array stays empty', applyDiscounts([]) === []);
PHP),
        'sources' => [['title' => 'PHP foreach references and lingering loop variables', 'url' => 'https://www.php.net/manual/en/control-structures.foreach.php']],
        'questions' => $exam(<<<'PHP'
$levels = [1, 4, 7];
foreach ($levels as &$level) { $level *= 2; }
foreach ($levels as $level) { /* read levels for an audit log */ }
PHP, [
            ['Which operation writes to the last array slot during the second loop?', 'Assigning the current value to $level on each iteration', '$level remains bound to the last element after the first loop.', 'Executing a statement inside the empty loop body', 'The write happens when foreach assigns the loop variable.', 'The first loop’s final multiplication runs twice', 'The first loop finishes before the accidental writes occur.'],
            ['Where should unset($level) go to keep the two loops safe?', 'Between the loops', 'It clears the binding before PHP assigns a value for the second loop.', 'Only after the second loop', 'The last slot has already been overwritten by then.', 'Replace it with unset($levels[2])', 'That deletes the last element rather than releasing the binding.'],
            ['How can the first loop update entries without leaving a reference?', 'Loop over key and value normally and assign to $levels[$key]', 'The array update is explicit and the loop variable stays independent.', 'Copy $level to another variable at the end', 'Copying its value leaves the original binding active.', 'Move the multiplication into the second loop', 'Changing where multiplication occurs does not release the reference.'],
            ['What is $levels after both original loops?', '[2, 8, 8]', 'The first loop produces [2, 8, 14]. The second loop overwrites the last slot with values read through the loop, ending on 8.', '[2, 8, 14]', 'This is the state after only the first loop.', '[2, 2, 2]', 'Earlier elements stay unchanged while only the last slot is overwritten.'],
        ], ['Explain why changing only the variable name in the second loop makes this example pass but leaves a hazard for future edits.', 'The new variable is independent, so it avoids writing through $level. The original binding still exists. A later assignment to $level can still change the last entry, so clean it up immediately or use explicit indexed updates.'],
            ['Give a regression input that detects the bug and explain why a one-item array is weak evidence.', 'Use at least two items with distinct final values, such as [1, 4, 7], and assert [2, 8, 14] after both loops. A one-item array can write its sole value back to itself and hide the bug.']),
    ],
    '0-9' => [
        'intro' => 'In a partial update, omitting a field can mean “leave it alone” while sending null means “clear it.” PHP’s null-coalescing operator treats those two inputs alike.',
        'goal' => 'Keep the reminder when the key is absent, disable it when its value is null, and treat 0 as an immediate reminder.',
        'steps' => [
            'The existing reminder is 15 minutes. The input explicitly includes the key with a null value.',
            'The ?? operator falls back to 15 for null. That works for missing keys, but it also undoes a deliberate clear.',
            'array_key_exists first asks whether the client sent the field. If present, use its value even if that value is null or 0.',
            'The fixture assumes validated input. A real HTTP boundary should reject invalid values before applying the patch and preserve the distinction after deserialization.',
        ],
        'expected' => 'Starter prints 15 for an explicit clear. Fixed prints null.',
        'hint' => 'Test for the existence of the key separately from reading its value.',
        'starter' => $null,
        'solution' => str_replace('$patch[\'reminderMinutes\'] ?? $current', 'array_key_exists(\'reminderMinutes\', $patch) ? $patch[\'reminderMinutes\'] : $current', $null),
        'checks' => $checks(<<<'PHP'
checkCase('Omitted key retains reminder', reminderMinutes([], 15) === 15);
checkCase('Null clears existing reminder', reminderMinutes(['reminderMinutes' => null], 15) === null);
checkCase('Zero remains an explicit value', reminderMinutes(['reminderMinutes' => 0], 15) === 0);
checkCase('A cleared existing value stays cleared', reminderMinutes([], null) === null);
PHP),
        'sources' => [['title' => 'array_key_exists and null values', 'url' => 'https://www.php.net/manual/en/function.array-key-exists.php']],
        'questions' => $exam(<<<'PHP'
// A profile PATCH uses null to clear a public display name.
$name = $patch['displayName'] ?? $profile['displayName'];
PHP, [
            ['Which patch silently fails to clear the existing name?', '["displayName" => null]', 'The operator substitutes the old name when the left value is null.', '[]', 'Omission is supposed to keep the value.', '["displayName" => "Mina"]', 'A provided non-null string replaces the value.'],
            ['Which condition distinguishes omitted from explicitly null?', 'array_key_exists("displayName", $patch)', 'It tests presence even when a value is null.', 'isset($patch["displayName"])', 'isset is false for both inputs.', 'empty($patch["displayName"])', 'It also treats many supplied values as empty.'],
            ['Which storage rule supports a deliberate clear?', 'Allow null in the validated field and nullable storage column', 'The write must preserve the clear operation through both boundaries.', 'Replace every null with the old value', 'That discards a deliberate clear.', 'Automatically remove null keys from the patch', 'That turns an explicit clear into omission.'],
            ['Existing name is "Mona". What does the shown expression return for a patch containing an empty string?', 'An empty string', 'The left value exists and is not null; ?? does not test truthiness.', '"Mona"', 'The operator does not fall back on an empty string.', 'null', 'No conversion to null is performed here.'],
        ], ['How should validation and updates work if missing, null and text have three distinct meanings?', 'Detect field presence before applying defaults. If omitted, issue no update. If null, write null. Otherwise validate and write allowed text. Keep the presence test separate from validation.'],
            ['What sequence of requests would prove that a stored name can be cleared and stays cleared?', 'Start with a non-null name, apply a patch omitting that field and assert it remains unchanged. Send an explicit null and verify the stored value is null. Send another patch that omits the field and verify it stays null.']),
    ],
    '0-13' => [
        'intro' => 'JSON syntax and your API’s data shape are separate checks. Decoding malformed JSON and decoding the valid JSON value null can both produce PHP null unless you ask for a decoding exception.',
        'goal' => 'Accept a JSON list of item-name strings, reject broken syntax, and reject valid JSON with the wrong shape.',
        'steps' => [
            'The sample body is missing the rest of its list. The starter converts the null result of decoding into an empty list.',
            'That looks like a successful import of no items. Adding JSON_THROW_ON_ERROR exposes the actual syntax error as JsonException.',
            'With associative mode off, JSON objects decode to objects and JSON lists decode to arrays. This preserves the distinction between {} and [].',
            'After decoding, check the list and its item types. Treat wrong shape as a validation failure even when the JSON is syntactically valid.',
        ],
        'expected' => 'Starter prints []. Fixed prints JsonException: Syntax error.',
        'hint' => 'Ask json_decode to throw, then validate the decoded value separately from parsing.',
        'starter' => $json,
        'solution' => str_replace('    return json_decode($body, true) ?? [];', $jsonFix, $json),
        'checks' => $checks(<<<'PHP'
checkCase('Valid empty list is accepted', importItems('[]') === []);
checkCase('Valid names are kept', importItems('["widget","cable"]') === ['widget', 'cable']);
foreach (['["widget",' => JsonException::class, 'null' => UnexpectedValueException::class,
          '{}' => UnexpectedValueException::class, '[1]' => UnexpectedValueException::class] as $body => $kind) {
    $failure = null;
    try { importItems($body); } catch (Throwable $error) { $failure = $error; }
    checkCase("Reject {$body} as {$kind}", $failure instanceof $kind);
}
PHP),
        'sources' => [['title' => 'json_decode return values and JSON_THROW_ON_ERROR', 'url' => 'https://www.php.net/manual/en/function.json-decode.php']],
        'questions' => $exam(<<<'PHP'
$events = json_decode($message, true) ?? [];
// A queue worker expects a JSON list of string event names.
PHP, [
            ['Which distinct inputs both become an empty array with this expression?', 'Broken JSON and valid JSON null', 'Decoding returns null for both here, then ?? supplies the empty list.', 'Only a valid empty array', 'The fallback also handles failed decoding.', 'A valid JSON number and a valid JSON string', 'Both decode to non-null scalars.'],
            ['Which change exposes the syntax failure?', 'Use JSON_THROW_ON_ERROR', 'PHP raises JsonException when the body is malformed.', 'Call array_values on the result', 'That does not explain why the decoder failed.', 'Increase the decoding depth without further checks', 'Malformed syntax remains malformed.'],
            ['The input "[]" should pass and "{}" should fail. Which approach retains that distinction?', 'Decode objects as objects, then require an array', 'Associative mode flattens an empty JSON object and an empty array to the same PHP value.', 'Always decode to associative arrays, then check is_array', 'Both empty values would satisfy the check.', 'Compare the decoded value with an untyped empty check', 'An empty check cannot distinguish the input shapes.'],
            ['With JSON_THROW_ON_ERROR, what is the result of decoding valid JSON null?', 'PHP null with no decoding exception', 'The null literal is valid JSON. A separate shape check can reject it.', 'JsonException', 'Valid syntax does not raise a decoding exception.', 'An empty array', 'That would require an explicit fallback.'],
        ], ['Design parsing and validation so a queue can separate malformed messages from valid empty batches.', 'Decode once with JSON_THROW_ON_ERROR, handle JsonException as a malformed message, and validate that the parsed value is a list of strings. Accept [] as a successful empty batch and reject objects, scalars, or invalid elements as contract failures.'],
            ['List tests that distinguish syntax, shape, and a valid empty batch.', 'Assert [] succeeds, malformed ["ready", raises a syntax exception, and null, {}, and [42] fail shape validation. Assert ["ready"] returns exactly one string.']),
    ],
    '0-14' => [
        'intro' => 'Money expressed as decimal text should be parsed into minor units exactly. A binary float stores an approximation and casting a number just below 29 to int truncates it to 28.',
        'goal' => 'Convert decimal prices with exactly two fractional digits into exact integer cents.',
        'steps' => [
            'The starter parses "0.29" as a float and multiplies it by 100.',
            'The result is slightly below 29 in ordinary binary floating point. The int cast truncates it.',
            'Validate the complete input as a whole part, a decimal point, and two digits. Build cents from those integer pieces directly.',
            'This contract sets an upper limit that fits the integer range. For systems with multiple currencies, store the currency and agree on its minor-unit scale.',
        ],
        'expected' => 'Starter prints 28. Fixed prints 29.',
        'hint' => 'Split a validated decimal into major and minor units and use integer math for both.',
        'starter' => $money,
        'solution' => str_replace('    return (int) ((float) $amount * 100);', $moneyFix, $money),
        'checks' => $checks(<<<'PHP'
checkCase('29 cents are exact', cents('0.29') === 29);
checkCase('Whole and fractional amount is exact', cents('12.05') === 1205);
checkCase('Zero accepted', cents('0.00') === 0);
checkCase('Maximum amount accepted', cents('999999.99') === 99999999);
foreach (['1.234', '1e2', '-1.20', '1000000.00'] as $input) {
    $rejected = false;
    try { cents($input); } catch (InvalidArgumentException) { $rejected = true; }
    checkCase("Reject {$input}", $rejected);
}
PHP),
        'sources' => [['title' => 'PHP floating-point precision and comparison', 'url' => 'https://www.php.net/manual/en/language.types.float.php']],
        'questions' => $exam(<<<'PHP'
function invoiceCents(string $amount): int {
    return (int) ((float) $amount * 100);
}
PHP, [
            ['Why can invoiceCents("0.29") be one cent short?', 'Binary representation is approximate, and converting to int truncates', 'The floating intermediate can fall below the exact integer boundary.', 'The * operator ignores cents', 'Multiplication still includes the fractional value.', 'PHP stores the string amount in octal', 'The explicit float conversion is decimal parsing.'],
            ['The input contract accepts exactly two decimal places. Where should excess precision be rejected?', 'At the input boundary before conversion', 'That prevents invalid input from being silently rounded or truncated.', 'Only when displaying the amount', 'The stored value might already be wrong.', 'After casting to int', 'The extra fractional information is already lost.'],
            ['What additional field must accompany an integer amount used for multiple currencies?', 'Currency code', 'The same integer can represent different monetary values and units for different currencies.', 'The shopper’s name', 'It does not determine the minor-unit scale.', 'Whether the amount was typed on mobile', 'The device does not define the monetary unit.'],
            ['A validated input is "12.05". What integer should exact parsing produce?', '1205', 'Twelve whole units contribute 1200 and the fractional part contributes 5.', '1250', 'That would correspond to "12.50".', '1200', 'That drops the fractional units.'],
        ], ['Explain an exact parsing strategy and how to avoid overflow for this fixed-scale invoice field.', 'Require a bounded decimal grammar, parse the whole and fractional digit groups as integers, and compute whole * 100 + minor. Choose a maximum whose scaled value fits the platform integer width.'],
            ['Give examples that would catch truncation, a missing fractional zero, and silent rounding.', 'Assert "0.29" becomes 29, "12.05" becomes 1205, and "1.234" is rejected under the two-decimal contract.']),
    ],
    '0-17' => [
        'intro' => 'UTF-8 can represent one code point with several bytes. Use the unit required by the limit. Byte counts, code-point counts, and user-perceived character counts can all differ.',
        'goal' => 'Limit valid UTF-8 labels by Unicode code points.',
        'steps' => [
            'The visible sample café uses four code points. Its precomposed é is two bytes in UTF-8, making the entire label five bytes.',
            'strlen counts bytes, so the starter rejects a label that fits the four-code-point rule.',
            'Validate UTF-8 with mb_check_encoding and use mb_strlen with the explicit encoding. That makes the unit independent of the server’s default encoding.',
            'A decomposed e plus combining accent counts as two code points. If the requirement counts what users see as one character, choose grapheme segmentation instead.',
        ],
        'expected' => 'Starter prints Rejected. Fixed prints Accepted. This lab requires PHP mbstring.',
        'hint' => 'Check the UTF-8 encoding first, then use a function that counts code points.',
        'starter' => $encoding,
        'solution' => str_replace('    return strlen($label) <= $maxCodePoints;', $encodingFix, $encoding),
        'checks' => $checks(<<<'PHP'
checkCase('Four ASCII code points fit', fitsLabel('name', 4));
checkCase('Precomposed café fits', fitsLabel('café', 4));
checkCase('Five code points do not fit', !fitsLabel('cafés', 4));
checkCase('Combining accent is an extra code point', !fitsLabel("cafe\u{0301}", 4));
checkCase('Invalid UTF-8 is rejected', !fitsLabel("\xff", 4));
PHP),
        'sources' => [['title' => 'mb_strlen counts characters in the selected encoding', 'url' => 'https://www.php.net/manual/en/function.mb-strlen.php']],
        'questions' => $exam(<<<'PHP'
$label = 'résumé'; // precomposed é
$fits = strlen($label) <= 6;
PHP, [
            ['Why can this reject a label with six code points?', 'strlen measures bytes, and each precomposed é uses two UTF-8 bytes', 'The string contains eight bytes even though it has six code points.', 'The string has eight code points', 'Two bytes for é still represent one code point.', 'PHP removes accented characters before counting', 'strlen counts all bytes without interpreting characters.'],
            ['A storage API promises a maximum of six bytes. Which measure fits that contract?', 'strlen after verifying the input encoding', 'A byte cap concerns the encoded payload size.', 'mb_strlen with UTF-8', 'A code-point count could allow more bytes.', 'Count visually displayed characters', 'Display units do not define storage size.'],
            ['If the requirement counts each visible letter with a combining accent as one character, what should you measure?', 'Grapheme clusters', 'A cluster can group a base letter and combining marks into one displayed unit.', 'Raw UTF-8 bytes', 'A cluster can occupy several bytes.', 'Only the number of Unicode code points', 'A base character and its mark can be separate code points.'],
            ['What does strlen("résumé") return for the shown UTF-8 text?', '8', 'Four ASCII letters use one byte each and two é characters use two bytes each.', '6', 'That is the code-point count.', '12', 'In UTF-8 the ASCII letters do not require two bytes each.'],
        ], ['Define separate checks if a UI limit is based on code points but an external payload also has a byte cap.', 'Validate the text as UTF-8, check its code-point count with mb_strlen, then check the encoded payload size in bytes. Report which rule fails so the two limits stay distinguishable.'],
            ['Give a boundary test suite that makes a byte-count implementation fail visibly.', 'At a limit of six code points, accept "résumé" and "resume", reject seven code points, and reject invalid UTF-8. Include a decomposed accent if the spec intentionally counts code points rather than graphemes.']),
    ],
];
