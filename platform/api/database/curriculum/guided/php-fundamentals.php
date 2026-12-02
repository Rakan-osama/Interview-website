<?php

use App\Domain\Curriculum\GuidedLesson;

$booking = <<<'PHP'
<?php
declare(strict_types=1);

final readonly class BookingPeriod
{
    public function __construct(public DateTime $start, public DateTime $end)
    {
        if ($end <= $start) {
            throw new InvalidArgumentException('End must be after start.');
        }
    }
}

function bookingDate(string $day): DateTimeInterface
{
    return new DateTime($day, new DateTimeZone('UTC'));
}

$booking = new BookingPeriod(bookingDate('2026-12-01'), bookingDate('2026-12-05'));
$adjustedEnd = $booking->end->modify('-10 days');
echo $booking->end->format('Y-m-d'), PHP_EOL;
PHP;
$bookingFixed = str_replace(['public DateTime ', 'new DateTime('], ['public DateTimeImmutable ', 'new DateTimeImmutable('], $booking);
$bookingChecks = <<<'PHP'

function checkBooking(string $name, bool $passes): void
{
    echo ($passes ? 'PASS ' : 'FAIL '), $name, PHP_EOL;
}

checkBooking('The end stays December 5', $booking->end->format('Y-m-d') === '2026-12-05');
checkBooking('The end stays after the start', $booking->end > $booking->start);

try {
    new BookingPeriod(bookingDate('2026-12-05'), bookingDate('2026-12-05'));
    checkBooking('Equal dates are rejected', false);
} catch (InvalidArgumentException) {
    checkBooking('Equal dates are rejected', true);
}

try {
    $booking->end = bookingDate('2026-12-10');
    checkBooking('Property reassignment is rejected', false);
} catch (Error $error) {
    checkBooking('Property reassignment is rejected', true);
    echo $error->getMessage(), PHP_EOL;
}
PHP;

$bookingExam = [
    'kind' => 'code', 'language' => 'php',
    'content' => <<<'PHP'
$deadline = new DateTime('2026-12-20', new DateTimeZone('UTC'));
$schedule = new Schedule(new DateTime('2026-12-10', new DateTimeZone('UTC')), $deadline);
$deadline->modify('-15 days');
PHP,
];

$status = <<<'PHP'
<?php
declare(strict_types=1);

function status(array $payload): string
{
    $value = $payload['status'] ?? null;
    if (empty($value)) {
        throw new InvalidArgumentException('Status is required.');
    }

    return $value;
}

function displayStatus(array $payload): void
{
    try {
        echo json_encode(status($payload), JSON_THROW_ON_ERROR), PHP_EOL;
    } catch (InvalidArgumentException $error) {
        echo $error->getMessage(), PHP_EOL;
    }
}

displayStatus(['status' => '0']);
displayStatus(['status' => 'paid']);
displayStatus([]);
PHP;
$statusFixed = str_replace('empty($value)', "!is_string(\$value) || \$value === ''", $status);
$statusChecks = <<<'PHP'

foreach ([
    ['zero as text', ['status' => '0'], '0'],
    ['paid', ['status' => 'paid'], 'paid'],
    ['missing', [], null],
    ['null', ['status' => null], null],
    ['empty string', ['status' => ''], null],
    ['numeric zero', ['status' => 0], null],
] as [$name, $payload, $expected]) {
    try {
        $actual = status($payload);
    } catch (InvalidArgumentException) {
        $actual = null;
    } catch (TypeError) {
        echo 'FAIL ', $name, ' (unexpected TypeError)', PHP_EOL;
        continue;
    }
    echo ($actual === $expected ? 'PASS ' : 'FAIL '), $name, PHP_EOL;
}
PHP;
$statusExam = ['kind' => 'code', 'language' => 'php', 'content' => <<<'PHP'
function acceptsCode(array $row): bool
{
    return !empty($row['code']);
}

// Input contract: code is valid if it is a non-empty string.
PHP,
];

return [
    '0-15' => [
        'intro' => 'An invariant is a rule that must stay true while an object is in use. For a booking, the end must always be after the start. PHP readonly protects an initialized property from assignment. If the value in that property is a mutable object, its methods can still change its own state.',
        'goal' => 'Keep a booking period valid even after other code calls methods on its dates.',
        'steps' => [
            'The constructor accepts December 1 and December 5 and checks their order. Right now the booking is valid.',
            'Reading $booking->end gives the same DateTime object stored by the constructor. Calling modify on that object changes its date in place, without assigning anything to the property.',
            'Subtracting ten days makes the stored end November 25. The booking rule is broken even though PHP does not throw an error for that call.',
            'DateTimeImmutable returns a separate value from modify. With immutable dates, the booking still reads December 5. To extend a booking intentionally, create a new BookingPeriod and let its constructor check the proposed dates.',
        ],
        'expected' => 'Starter: 2026-11-25. Fixed: 2026-12-05. Run checks also shows the runtime error when attempting to reassign the readonly property.',
        'hint' => 'Change the two property types and the object created by bookingDate. Keep the constructor validation.',
        'starter' => $booking, 'solution' => $bookingFixed, 'checks' => $bookingChecks,
        'sources' => [
            ['title' => 'Readonly properties and interior mutation', 'url' => 'https://www.php.net/manual/en/language.oop5.properties.php#language.oop5.properties.readonly-properties'],
            ['title' => 'DateTimeImmutable', 'url' => 'https://www.php.net/manual/en/class.datetimeimmutable.php'],
        ],
        'questions' => [
            GuidedLesson::choice('Schedule stores both incoming DateTime values in public readonly properties and checks their order in its constructor. What does the code change?', $bookingExam, [
                ['The schedule end moves to December 15.', false, 'The modifier subtracts fifteen days from December 20.'],
                ['The schedule end moves to December 5.', true, 'The caller and schedule share the same mutable object.'],
                ['The schedule end stays December 20.', false, 'Readonly prevents replacing the property value, and the shared object is still mutable.'],
            ], 'The same DateTime instance now represents December 5, before the stored start of December 10.'),
            GuidedLesson::choice('Callers must be able to read both dates. Which property design keeps the stored dates safe from accidental mutation by those callers?', $bookingExam, [
                ['Clone the DateTime arguments once and expose the clones as public readonly properties.', false, 'A caller can still mutate a public clone returned by the property.'],
                ['Use DateTimeImmutable values for both public readonly properties.', true, 'A date operation creates a new instance and leaves the stored dates intact.'],
                ['Accept DateTimeInterface values directly as public readonly properties.', false, 'That interface also accepts mutable DateTime instances.'],
            ], 'Store immutable dates and keep constructor validation to protect the order.'),
            GuidedLesson::choice('A caller needs a schedule with an end three days later. Which implementation also validates the new period?', $bookingExam, [
                ['Call modify on the end date and return the original schedule.', false, 'With immutable dates the returned date must be used.'],
                ['Add three days and create a new Schedule with the new end date.', true, 'The constructor validates the computed pair and the original remains unchanged.'],
                ['Replace the end property through a public setter.', false, 'An initialized readonly property rejects assignment.'],
            ], 'Use the return value of the date operation and construct a fresh schedule.'),
            GuidedLesson::choice('Rerun the shown code with DateTimeImmutable used for both incoming dates and both property types. What end date does the schedule store?', $bookingExam, [
                ['2026-12-05', false, 'That would require storing the newly computed date.'],
                ['2026-12-20', true, 'The return value is discarded, so the stored object retains its date.'],
                ['2026-12-10', false, 'That is the start date.'],
            ], 'An immutable date method returns the updated value separately.'),
            GuidedLesson::question('artifact_analysis', 'Schedule must keep accepting mutable DateTime values at its input boundary. Explain how to store those dates safely, including when the caller retains a reference.', $bookingExam, 'Accept DateTimeInterface inputs and convert each input with DateTimeImmutable::createFromInterface before assigning it to a DateTimeImmutable property. Validate the converted start and end. Mutating the original caller-owned DateTime then leaves the stored value alone.'),
            GuidedLesson::question('short_answer', 'Describe a regression test that distinguishes a correct fix from constructor validation alone.', $bookingExam, 'Create a schedule with valid dates using a DateTime variable for the end. Move the same variable before the start, then assert that the schedule end still formats to 2026-12-20. Constructor validation alone accepts the valid initial pair and fails the final assertion.'),
        ],
    ],
    '0-1' => [
        'intro' => 'A required field can be present and still look false to PHP. The string "0" is a common example. Start by writing the input contract in words so the check matches actual business values.',
        'goal' => 'Accept any non-empty string as a status while rejecting missing, null, and non-string values.',
        'steps' => [
            'The null-coalescing operator reads the status or returns null when the key is missing or null.',
            'The empty check rejects "0" because PHP treats that string as false in a boolean context.',
            'A type check followed by strict equality with the empty string implements the actual contract. Integer zero is rejected and string zero is preserved.',
            'If another feature must distinguish a missing key from an explicitly null key, check array_key_exists before reading the value.',
        ],
        'expected' => 'The starter rejects "0" and the missing field. The fixed version prints "0", then "paid", then the validation message for the missing field.',
        'hint' => 'Check whether the value is a string and compare it strictly with an empty string.',
        'starter' => $status, 'solution' => $statusFixed, 'checks' => $statusChecks,
        'sources' => [
            ['title' => 'PHP empty', 'url' => 'https://www.php.net/manual/en/function.empty.php'],
            ['title' => 'PHP comparison operators', 'url' => 'https://www.php.net/manual/en/language.operators.comparison.php'],
        ],
        'questions' => [
            GuidedLesson::choice('A warehouse uses the string "0" as a bin code. Which submitted value reveals a mismatch between acceptsCode and its contract?', $statusExam, [
                ['An empty string', false, 'The implementation and contract both reject it.'],
                ['The string "0"', true, 'PHP considers "0" empty, but the contract accepts it.'],
                ['The string "A0"', false, 'The implementation and contract both accept it.'],
            ], 'The string "0" is valid under the stated contract.'),
            GuidedLesson::choice('After reading $code = $row[\'code\'] ?? null, which condition accepts exactly the stated values?', $statusExam, [
                ['isset($code) && $code !== ""', false, 'A number can pass both checks.'],
                ['is_string($code) && $code !== ""', true, 'It requires the correct type and rejects the empty string.'],
                ['is_string($code) && (bool) $code', false, 'The boolean conversion rejects "0".'],
            ], 'Use a type check and a strict comparison.'),
            GuidedLesson::choice('The endpoint now reports missing and explicitly null codes as different errors. What check should run first?', $statusExam, [
                ['isset($row["code"])', false, 'It is false for null and for a missing key.'],
                ['array_key_exists("code", $row)', true, 'It detects the presence of a key even when its value is null.'],
                ['($row["code"] ?? "") === ""', false, 'This collapses null, missing, and the empty string.'],
            ], 'Check key presence separately from value validity.'),
            GuidedLesson::choice('Predict the result of the original acceptsCode for the input ["code" => 12].', $statusExam, [
                ['false', false, 'The nonzero integer is not considered empty.'],
                ['true', true, 'The check accepts this nonzero integer because it never checks the type.'],
                ['TypeError', false, 'The function returns the boolean result of the empty check.'],
            ], 'It returns true, another mismatch with the string-only rule.'),
            GuidedLesson::question('artifact_analysis', 'Write a replacement for the function body and explain what it does with "0", integer 0, and a missing key.', $statusExam, 'Read $code = $row[\'code\'] ?? null and return is_string($code) && $code !== \'\'. This keeps the string "0"; integer 0 and a missing key fail is_string.'),
            GuidedLesson::question('short_answer', 'Choose test inputs and expected results that would catch both kinds of incorrect acceptance behavior.', $statusExam, 'Assert true for "0" and "A0", and false for integer 12, an empty string, null and a missing key. The "0" test catches incorrect rejection; the integer 12 test catches incorrect acceptance.'),
        ],
    ],
];
