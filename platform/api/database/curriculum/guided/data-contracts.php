<?php

$lab = require __DIR__.'/support/design-lab.php';
$review = require __DIR__.'/support/artifact-exercise.php';
$schema = ['JSON Schema object properties' => 'https://json-schema.org/understanding-json-schema/reference/object'];

return [
    '36-0' => $lab(
        'In a partial update, an omitted field can mean “keep the current value” while explicit `null` can mean “clear it.” PHP’s null-coalescing operator treats both cases alike. Check key presence when absence itself has meaning.',
        'Repair a contact preference patch so explicitly clearing the nickname works.',
        ['Run a patch with no field and another with an explicit null.', 'Use a key presence check before choosing between the stored and requested value.', 'Verify both clearing and replacing the value, plus the stated handling of an empty string.'],
        'Starter keeps the old nickname after explicit null. Fixed keeps it only for omission and clears it for null.',
        'A key can exist even when reading it gives null.',
        <<<'PHP'
function updateNickname(?string $current, array $patch): ?string
{
    return $patch['nickname'] ?? $current;
}
$current = 'Nour';
echo json_encode([updateNickname($current, []), updateNickname($current, ['nickname' => null])]), PHP_EOL;
PHP,
        "return \$patch['nickname'] ?? \$current;",
        "return array_key_exists('nickname', \$patch) ? \$patch['nickname'] : \$current;",
        ['Omitted field preserves existing value' => 'updateNickname($current, []) === "Nour"', 'Explicit null clears value' => 'updateNickname($current, ["nickname" => null]) === null', 'Provided nickname replaces value' => 'updateNickname($current, ["nickname" => "Sam"]) === "Sam"', 'Empty string remains distinct in this fixture' => 'updateNickname($current, ["nickname" => ""]) === ""'],
        $schema + ['PHP array_key_exists' => 'https://www.php.net/manual/en/function.array-key-exists.php'],
        'A PATCH endpoint accepts an optional nullable `secondary_phone`. Omission keeps the saved number. Explicit null clears it. An empty string is invalid under this API.',
        [
            ['What happens for an empty JSON object?', 'Keep secondary_phone unchanged', 'The key is absent from the patch.', 'Clear it because the payload is valid', 'Clear requires explicit null.', 'Apply the creation-time default', 'A partial update uses different defaults than create.'],
            ['Which PHP check separates missing from explicit null?', '`array_key_exists`', 'It reports presence regardless of the value.', '`isset`', 'It returns false for both missing and null.', 'Null coalescing with the stored value', 'It also treats both cases alike.'],
            ['Where should empty string go under the stated input contract?', 'Reject it as invalid without clearing the value', 'Empty string and null are distinct input states.', 'Treat it as an omitted field automatically', 'Invalid supplied data should not be silently ignored.', 'Normalize every falsey value to null', 'That broadens the accepted clearing semantics.'],
            ['Which API regression confirms the semantics survive parsing and persistence?', 'Start with a saved number; issue omission, null, and empty-string cases with assertions on stored state', 'That checks all three distinct branches.', 'Call only the parser with a valid string', 'It cannot show what was persisted or how null is handled.', 'Validate required fields only at create time', 'The ambiguity concerns the patch route.'],
        ],
        ['Write the input contract for the three patch states.', 'Omitted leaves storage unchanged. Explicit null clears. A supplied matching phone string replaces. Empty or unsupported values fail validation and preserve current state.'],
        ['Give a sequence that tests both omitted and explicit clear.', 'Create a record with a saved number, patch another field and check the number survives, then patch explicit null and verify stored null.'],
    ),
    '36-1' => $review(
        'Persisted and queued events can outlive a deployment. Examine both reading directions. A newer reader may need defaults for old messages, and an older reader may need to ignore compatible additions or stay on an older stream.',
        'Evaluate an event change that adds a currency field while old consumers remain active.',
        "v1 event has amount_minor and merchant_id; currency was always defaulted to EUR.\nv2 adds currency and may eventually emit USD.\nSome v1 readers ignore unknown fields but still assume EUR.\nQueue retention: three days.",
        ['Evaluate old event to new consumer and new event to old consumer separately.', 'Decide the stage at which the producer may emit non-EUR values.', 'Build a replay matrix and a removal or rollback condition.'],
        'New readers can preserve v1 semantics by defaulting to EUR. New USD events wait for compatible consumers or use a separate versioned agreement.',
        'Parsing compatibility and business interpretation are different checks.',
        'Deploy readers that handle both intended versions before enabling traffic with the new meaning. Verify stored examples and mixed-version behavior. Remove old support only after retention and rollback requirements expire.',
        ['Replay a v1 EUR event and verify retained behavior.', 'Process a v2 USD event through an updated reader.', 'Validate behavior with any older reader active before starting new semantics.'],
        ['Apache Avro schema resolution' => 'https://avro.apache.org/docs/1.12.0/specification/#schema-resolution'] + $schema,
        'A shipping event has `weight` meaning pounds in v1. Producers want to support kilograms in v2 by adding a `unit` field. Old readers ignore `unit` and assume pounds.',
        [
            ['Is adding the field enough to safely send kilograms to all deployed readers?', 'No, old readers can parse the message while misinterpreting its value', 'Schema tolerance does not establish semantic compatibility.', 'Yes, unknown fields are ignored', 'Ignoring the field is the source of the incorrect unit.', 'Yes, after adding any default to the producer', 'Old readers still assume pounds.'],
            ['What should an updated reader assume for an old event with no unit?', 'The original v1 unit, pounds', 'Existing persisted data retains its original meaning.', 'Kilograms because that is the new preference', 'It would reinterpret historic events.', 'Reject all old events during rollout', 'The retention requirement says old events can still arrive.'],
            ['What stage permits emitting kilogram events?', 'After active relevant readers can handle them, or through a deliberately separate compatible path', 'Routing or reader compatibility must be established first.', 'As soon as the new producer code is compiled', 'Compilation does not update consumers.', 'Once one old reader ignores extra fields', 'That reader still has incorrect semantics.'],
            ['Which fixtures validate mixed compatibility?', 'Retained pounds event, explicit pounds event, and kilogram event through the appropriate deployed readers', 'They cover old meaning, new shape, and changed meaning.', 'Only a new event whose unit is pounds', 'It does not exercise the changed semantics.', 'Only compare serialized byte length', 'Size does not prove units are interpreted correctly.'],
        ],
        ['Plan implementation order and fallback for the event change.', 'Deploy readers supporting v1 default and validated v2 units first. Replay historical events, verify consumer readiness, and then enable new-unit producers or isolate them behind versioned routing.'],
        ['Give a release check that demonstrates semantic correctness.', 'Assert the same physical weight produces the same normalized result under old and new accepted representations. Verify the old active fleet never receives a new unit it misinterprets.'],
        label: 'Compare event shape with event meaning during rollout',
    ),
    '36-2' => $lab(
        '“One local calendar day later” and “86,400 elapsed seconds later” can differ when the timezone changes offset. Choose the contract first. Business schedules often use local calendar time; retry deadlines generally use elapsed time.',
        'Keep a daily reminder at 9 a.m. local time across a spring clock change.',
        ['Run a reminder starting March 8 in New York.', 'Advance one local calendar day rather than adding 86,400 seconds to the instant.', 'Verify the resulting local hour and the 23-hour elapsed gap for this fixture.'],
        'Starter lands at 10:00. Fixed lands at 09:00 the next day, with 82,800 elapsed seconds.',
        'The reminder deadline is anchored to the local calendar, so use that timezone in the calculation.',
        <<<'PHP'
function nextReminder(DateTimeImmutable $local): DateTimeImmutable
{
    return $local->setTimestamp($local->getTimestamp() + 86400);
}
$zone = new DateTimeZone('America/New_York');
$start = new DateTimeImmutable('2025-03-08 09:00:00', $zone);
$next = nextReminder($start);
$normal = nextReminder(new DateTimeImmutable('2025-03-12 09:00:00', $zone));
echo $next->format('Y-m-d H:i T'), PHP_EOL;
PHP,
        'return $local->setTimestamp($local->getTimestamp() + 86400);',
        "return \$local->modify('+1 day');",
        ['Next local day chosen' => '$next->format("Y-m-d") === "2025-03-09"', 'Remains at local 9 a.m.' => '$next->format("H:i") === "09:00"', 'Actual elapsed interval is 23 hours' => '$next->getTimestamp() - $start->getTimestamp() === 82800', 'Ordinary days stay at the same hour' => '$normal->format("Y-m-d H:i") === "2025-03-13 09:00"'],
        ['PHP date/time arithmetic' => 'https://www.php.net/manual/en/datetime.examples-arithmetic.php'],
        'A store closes every day at 18:00 in its named timezone. A reminder should run at the same local hour the next calendar day. A separate worker deadline expires after 24 elapsed hours.',
        [
            ['Which arithmetic fits the business reminder?', 'Advance the local calendar in the named timezone', 'The scheduled wall-clock hour is the requirement.', 'Always add exactly 86,400 to the Unix timestamp', 'The next local hour can change after offset transitions.', 'Add 24 to the stored local hour component with no date logic', 'It omits date and timezone rules.'],
            ['Which date rule fits the separate deadline?', 'Track elapsed duration independently from display time', 'It should not change because local clocks move.', 'Set next day at the same local hour', 'That can represent 23 or 25 elapsed hours.', 'Use the business timezone’s next midnight automatically', 'The deadline is 24 hours after its start.'],
            ['Why keep an IANA timezone ID for repeating local schedules?', 'It carries calendar offset rules over time', 'A fixed UTC offset cannot express relevant future transitions.', 'It makes every day exactly 24 hours', 'It describes changes rather than removing them.', 'It replaces the need to store the intended hour', 'The hour is still part of the recurrence contract.'],
            ['Which additional case needs a policy for a schedule at 02:30?', 'A local clock change may make that wall time absent or ambiguous', 'The application should define how to choose a valid occurrence.', 'Only whether the timestamp is positive', 'That does not resolve local occurrences.', 'No extra case because every local hour always exists exactly once', 'Offset transitions can violate that assumption.'],
        ],
        ['Describe how to store and compute the two kinds of deadline.', 'Store the daily rule with a local time and named timezone. Resolve calendar occurrences there and compare elapsed worker deadlines with instants or an appropriate clock.'],
        ['Give two dates for regression beyond ordinary days.', 'Exercise one spring-forward and one fall-back transition in the relevant location. Verify local scheduled time, elapsed-gap expectations, and any ambiguous-time policy.'],
    ),
    '36-3' => $lab(
        'Money calculations need units, currency, and a rounding policy. Integers in minor units avoid binary floating-point errors for stored amounts. The rule still needs to specify when to round, for example once on an invoice total rather than once per line.',
        'Calculate a 50% invoice discount with one final round-half-up step.',
        ['Run two lines costing 101 cents each.', 'Sum the cents, then round half of the total once.', 'Verify the midpoint, empty input, and an even total.'],
        'Starter reports 102 cents off. Fixed reports 101 cents off because it applies rounding once to the invoice total.',
        'For nonnegative integer cents, `intdiv(total + 1, 2)` computes half rounded up at an odd total.',
        <<<'PHP'
function discountHalf(array $lineCents): int
{
    return array_sum(array_map(fn (int $cents): int => intdiv($cents + 1, 2), $lineCents));
}
echo discountHalf([101, 101]), PHP_EOL;
PHP,
        'return array_sum(array_map(fn (int $cents): int => intdiv($cents + 1, 2), $lineCents));',
        'return intdiv(array_sum($lineCents) + 1, 2);',
        ['Odd item fractions cancel before invoice rounding' => 'discountHalf([101, 101]) === 101', 'Odd invoice total rounds up' => 'discountHalf([101]) === 51', 'Even invoice total is exact' => 'discountHalf([100, 200]) === 150', 'Empty invoice gives zero' => 'discountHalf([]) === 0'],
        ['PHP floating-point precision' => 'https://www.php.net/manual/en/language.types.float.php', 'PHP integer division' => 'https://www.php.net/manual/en/function.intdiv.php'],
        'A discount of 50% is computed once per invoice in one currency with integer cents, rounding half up. It has two lines of 105 cents both eligible.',
        [
            ['What discount must appear?', '105 cents', '210 divided by 2 is exactly 105.', '106 cents', 'That rounds the two 52.5-cent amounts separately.', '104 cents', 'That truncates each line separately.'],
            ['Which test identifies the policy difference?', 'Choose lines that both produce fractional minor units', 'Their independently rounded sum can differ from rounding the combined value.', 'Use only two even-cent lines at 50%', 'No fraction would distinguish policies.', 'Test only display formatting', 'Formatting cannot establish arithmetic scope.'],
            ['What must be explicit if the invoice shows allocated line discounts?', 'Allocate rounding residuals consistently so line discounts reconcile to the invoice total', 'Rounded display lines and the total need an agreed reconciliation rule.', 'Recompute each line independently without checking totals', 'That can display an inconsistent total.', 'Add a cent to every line', 'That does not guarantee the right sum.'],
            ['What changes if different currencies are included?', 'Require a defined currency conversion and rounding policy before adding amounts', 'Minor units from different currencies cannot be summed meaningfully by themselves.', 'Treat cents from currency A and currency B as interchangeable', 'Their numeric units do not represent the same value.', 'Use floats only after summing unlike currency amounts', 'The missing rule is conversion, beyond numeric representation.'],
        ],
        ['State the rounding contract and how you represent amounts.', 'Store minor units as integers for the named currency. Apply the stated rate to the sum of eligible amounts, then round once according to the published policy. Handle bounds and currency conversion explicitly.'],
        ['Give a test demonstrating the intended boundary.', 'Use two odd-cent line amounts whose independently rounded halves differ from discount on the full sum, and include one odd invoice total for round-half-up.'],
    ),
    '36-4' => $lab(
        'Valid JSON is a syntax guarantee. A data contract imposes object shape, required fields, types, ranges, and sometimes semantic relationships. A syntactically valid array can still be the wrong kind of request.',
        'Reject decoded JSON that violates the inventory update shape.',
        ['Run the input with a string quantity and with a proper integer quantity.', 'Validate object type and each required field before accepting.', 'Verify an array and a negative quantity are rejected.'],
        'Starter accepts a string quantity and an array. Fixed accepts only an object with a nonempty SKU and nonnegative integer quantity.',
        'Decode and validate in separate steps. `json_decode()` can return a scalar, array, or object for valid JSON.',
        <<<'PHP'
function validUpdate(string $json): bool
{
    try {
        $value = json_decode($json, false, 16, JSON_THROW_ON_ERROR);
    } catch (JsonException) {
        return false;
    }
    return true;
}
echo validUpdate('{"sku":"tea","quantity":"3"}') ? 'accepted' : 'rejected', PHP_EOL;
PHP,
        'return true;',
        <<<'PHP'
return $value instanceof stdClass
        && is_string($value->sku ?? null)
        && $value->sku !== ''
        && is_int($value->quantity ?? null)
        && $value->quantity >= 0;
PHP,
        ['Valid object allows zero inventory' => 'validUpdate(\'{"sku":"tea","quantity":0}\')', 'String quantity is invalid' => '!validUpdate(\'{"sku":"tea","quantity":"3"}\')', 'Wrong root and malformed inputs fail' => '!validUpdate("[]") && !validUpdate("{")', 'Missing, negative, or empty values fail' => '!validUpdate(\'{"sku":"tea"}\') && !validUpdate(\'{"sku":"tea","quantity":-1}\') && !validUpdate(\'{"sku":"","quantity":1}\')'],
        $schema + ['PHP JSON decoding' => 'https://www.php.net/manual/en/function.json-decode.php'],
        'A typed event accepts an object with string `account_id` and nonnegative integer `count`. A producer submits `{"account_id":"A7","count":"0"}` which parses successfully.',
        [
            ['Does the parsed object satisfy the stated schema?', 'No, count is a JSON string rather than an integer', 'Syntax validity is independent of the field type.', 'Yes, the string’s characters represent an integer', 'The contract does not specify coercion.', 'Yes, because zero should always be accepted', 'Numeric zero and the string form are different values.'],
            ['Which result should a correct validator give numeric zero?', 'Accept it if all required fields are valid', 'The allowed range includes zero.', 'Reject it using an empty-value check', 'Falsey checks can reject valid zero.', 'Treat it as a missing field and apply the default', 'A supplied zero has explicit meaning.'],
            ['What must be specified for unknown fields?', 'Whether the contract permits or rejects extra properties', 'The answer affects forward compatibility and validation.', 'Only the number of fields present today', 'Field presence does not describe future compatibility rules.', 'Whether extra fields appear after required fields', 'JSON object property order should not govern their validity here.'],
            ['Which tests separate parser and schema failures?', 'Malformed JSON, valid wrong root, missing field, string count, and valid integer zero', 'They exercise distinct parsing and contract boundaries.', 'Only malformed JSON and an empty body', 'They do not exercise valid-but-wrong payloads.', 'Only round-trip serialize the original producer object', 'That can preserve the type defect.'],
        ],
        ['Explain the read path from transport bytes to a typed event.', 'Decode within size/depth limits and report invalid JSON. Validate root shape and required fields against the versioned schema, then build a known domain object from accepted values.'],
        ['Give one syntax failure and two syntax-valid schema failures.', 'A truncated object is a syntax failure. A valid JSON array and an object with a quoted count should both be rejected by the contract.'],
    ),
];
