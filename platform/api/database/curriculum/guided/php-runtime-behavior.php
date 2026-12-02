<?php

[$checks, $exam] = require __DIR__.'/support/php-exercises.php';

$exceptions = <<<'PHP'
<?php
declare(strict_types=1);

final class SoldOut extends RuntimeException {}

function reserve(string $sku): void
{
    match ($sku) {
        'empty' => throw new SoldOut('No seats left'),
        'offline' => throw new RuntimeException('Inventory store unavailable'),
        default => null,
    };
}

function reservationStatus(string $sku): int
{
    try {
        reserve($sku);
        return 201;
    } catch (RuntimeException $problem) {
        return 409;
    }
}

echo 'Available: ', reservationStatus('available'), PHP_EOL;
echo 'Sold out: ', reservationStatus('empty'), PHP_EOL;
echo 'Offline: ', reservationStatus('offline'), PHP_EOL;
PHP;

$generators = <<<'PHP'
<?php
declare(strict_types=1);

function readRows(int $available, callable $onRead): Generator
{
    for ($id = 1; $id <= $available; $id++) {
        $onRead();
        yield ['id' => $id, 'ready' => $id % 2 === 0];
    }
}

function firstReady(iterable $rows): ?int
{
    foreach (iterator_to_array($rows, false) as $row) {
        if ($row['ready']) {
            return $row['id'];
        }
    }
    return null;
}

$reads = 0;
$countRead = function () use (&$reads): void { $reads++; };
$found = firstReady(readRows(10, $countRead));
echo "Found {$found}; read {$reads} rows", PHP_EOL;
PHP;

$finally = <<<'PHP'
<?php
declare(strict_types=1);

function importBatch(callable $read, callable $release): array
{
    try {
        return $read();
    } finally {
        $release();
        return [];
    }
}

echo json_encode(importBatch(
    static fn (): array => ['alpha', 'beta'],
    static function (): void { echo 'Released', PHP_EOL; },
)), PHP_EOL;
PHP;

$dates = <<<'PHP'
<?php
declare(strict_types=1);

function nextAppointment(DateTimeImmutable $current): DateTimeImmutable
{
    return $current->add(new DateInterval('PT24H'));
}

$current = new DateTimeImmutable('2026-03-07 09:00', new DateTimeZone('America/New_York'));
$next = nextAppointment($current);
echo $next->format('Y-m-d H:i T'), PHP_EOL;
echo ($next->getTimestamp() - $current->getTimestamp()) / 3600, ' elapsed hours', PHP_EOL;
PHP;

$login = <<<'PHP'
<?php
declare(strict_types=1);

function signIn(string $submitted, string $storedHash, callable $startSession): bool
{
    if ($submitted !== $storedHash) {
        return false;
    }
    $startSession();
    return true;
}

// Low cost keeps this exercise quick. Real credentials belong outside the source code.
$storedHash = password_hash('demo-passphrase', PASSWORD_BCRYPT, ['cost' => 4]);
$sessions = 0;
$startSession = function () use (&$sessions): void { $sessions++; };
$accepted = signIn('demo-passphrase', $storedHash, $startSession);
echo $accepted ? 'Signed in' : 'Rejected', PHP_EOL;
echo "Sessions started: {$sessions}", PHP_EOL;
PHP;

return [
    '0-2' => [
        'intro' => 'An exception carries a failure to a caller that knows how to respond. A reservation conflict and an unavailable inventory service need different responses even though both interrupt the same operation.',
        'goal' => 'Return 201 for success, 409 when a seat is sold out, and 503 when the modeled store is unavailable.',
        'steps' => [
            'reserve performs the domain operation. Its SoldOut exception means the stock rule rejected the request.',
            'SoldOut extends RuntimeException. The broad starter catch matches both types and sends 409 for an outage too.',
            'Handle SoldOut first. The next handler covers the modeled store failure and returns 503 so callers can distinguish a conflict from a temporary inability to check inventory.',
            'In a real adapter, catch a dedicated dependency exception and record the cause with a request ID. Let unexpected defects reach the application error handler.',
        ],
        'expected' => 'Starter: 201, 409, 409. Fixed: 201, 409, 503.',
        'hint' => 'Catch the more specific exception first, followed by the shared parent used by the fixture.',
        'starter' => $exceptions,
        'solution' => str_replace('catch (RuntimeException $problem)', 'catch (SoldOut $problem)', str_replace(
            "        return 409;\n    }",
            "        return 409;\n    } catch (\\RuntimeException \$problem) {\n        return 503;\n    }",
            $exceptions,
        )),
        'checks' => $checks(<<<'PHP'
checkCase('Successful reservation', reservationStatus('available') === 201);
checkCase('Sold out is a conflict', reservationStatus('empty') === 409);
checkCase('Store outage is unavailable', reservationStatus('offline') === 503);
checkCase('Outage and conflict remain distinct', reservationStatus('offline') !== reservationStatus('empty'));
PHP),
        'sources' => [['title' => 'PHP exception flow and catch ordering', 'url' => 'https://www.php.net/manual/en/control-structures.try-catch.php']],
        'questions' => $exam(<<<'PHP'
// NoSeats extends RuntimeException.
try { bookSeat($request); return 201; }
catch (RuntimeException $error) { return 503; }
catch (NoSeats $error) { return 409; }
PHP, [
            ['The seat service throws NoSeats. Which branch runs?', 'The RuntimeException handler', 'The first compatible handler matches NoSeats through inheritance.', 'The NoSeats handler', 'A later, narrower handler cannot win over an earlier match.', 'Neither handler', 'NoSeats is compatible with RuntimeException.'],
            ['Where should HTTP status selection live?', 'The HTTP adapter handling bookSeat', 'The caller at the transport boundary knows the HTTP response policy.', 'Deep within the inventory entity', 'That couples domain logic to a transport response.', 'Inside the exception base class used by every service', 'Different boundaries can handle the same failure differently.'],
            ['What evidence differentiates an outage from an actual seat conflict?', 'A recorded dependency failure correlated with the request', 'This preserves the actual failure type and ties it to the response.', 'A count of all exceptions grouped together', 'That mixes outages with normal contention.', 'A 503 result alone', 'The status is useful but does not prove which dependency failed.'],
            ['If bookSeat completes without throwing, what is returned?', '201', 'The code returns inside the try block before reaching either catch.', '409', 'The conflict handler runs only for an exception.', '503', 'No exception reaches the outage handler.'],
        ], ['Reorder the handlers and describe how you would keep programmer errors separate from dependency errors.', 'Catch NoSeats before any parent handler and map it to 409. Map an explicit InventoryUnavailable exception to 503, with a log entry that preserves the cause. Let unexpected exceptions reach the central error handler.'],
            ['Which test proves that catch ordering works?', 'Stub bookSeat to throw NoSeats and assert 409, then stub a dependency outage and assert 503. The NoSeats test would fail with the shown ordering even if the outage test passes.']),
    ],
    '0-8' => [
        'intro' => 'A generator can produce one item at a time. That only helps if the consumer asks for items one at a time too. Look at the count of rows read before a search finds the first match.',
        'goal' => 'Stop reading immediately after finding the first ready row.',
        'steps' => [
            'Calling readRows returns a generator. The loop inside starts when the consumer starts iterating.',
            'The starter converts the generator into an array before searching. That reads and stores every row, despite the early return inside the loop.',
            'Iterating over $rows directly asks for one item at a time. When ID 2 matches, the search returns and performs no later reads.',
            'For production files, open the source incrementally and place cleanup in finally. Avoid storing each result in a second list if bounded memory matters.',
        ],
        'expected' => 'Starter: Found 2; read 10 rows. Fixed: Found 2; read 2 rows.',
        'hint' => 'Remove the conversion to an array so the loop pulls from the iterable directly.',
        'starter' => $generators,
        'solution' => str_replace('iterator_to_array($rows, false)', '$rows', $generators),
        'checks' => $checks(<<<'PHP'
checkCase('First ready row is found', $found === 2);
checkCase('Search reads only two rows when a match exists', $reads === 2);
checkCase('Empty source has no result', firstReady([]) === null);
$reads = 0;
checkCase('No-match source is consumed fully', firstReady(readRows(1, $countRead)) === null && $reads === 1);
PHP),
        'sources' => [['title' => 'PHP generators overview', 'url' => 'https://www.php.net/manual/en/language.generators.overview.php']],
        'questions' => $exam(<<<'PHP'
function records(): Generator {
    foreach ([12, 20, 35] as $id) {
        echo "reading $id\n";
        yield $id;
    }
}
foreach (iterator_to_array(records(), false) as $id) {
    if ($id >= 20) { break; }
}
PHP, [
            ['Which operation forces the generator to produce all its records?', 'iterator_to_array', 'It must exhaust the generator to return a complete array.', 'Calling records by itself', 'Creating the generator does not run its loop to completion.', 'The break statement', 'That stops the outer loop after the array has already been built.'],
            ['What if the generator reads a file that must be closed even when iteration stops?', 'Put the file close in a finally block and ensure an abandoned generator is released', 'Cleanup then runs at completion or when the generator is closed by release.', 'Close only immediately after the last yield', 'That code may never be reached when the consumer stops early.', 'Have the consumer close the file by guessing its path', 'The caller does not own the open handle.'],
            ['Which downstream operation defeats bounded-memory streaming?', 'Collecting every yielded result in a growing array', 'Memory growth moves from producer to consumer.', 'Updating a single running count', 'A running count uses constant additional state.', 'Stopping at the first matching row', 'That avoids reading later records.'],
            ['If the outer loop iterates records() directly, which reads are logged?', 'reading 12, then reading 20', 'The generator resumes for each pulled value and break stops before 35.', 'reading 12, reading 20, reading 35', 'The third value would require another iteration.', 'Only reading 20', 'The consumer has to inspect 12 to decide whether it meets the condition.'],
        ], ['The real importer reads a large CSV and only needs the first invalid row. Sketch the producer and consumer responsibilities.', 'The producer opens the file, reads one CSV row at a time, yields it, and closes the handle in finally. The consumer validates each yielded row and exits when it finds an invalid row. Keep counters and diagnostic context without accumulating the whole file.'],
            ['What assertion would detect accidental eager reading even if the returned row is correct?', 'Instrument reads, arrange for the second row to be the first invalid row, and assert the returned ID and exactly two reads. An eager consumer can return the same ID while reading the entire file.']),
    ],
    '0-11' => [
        'intro' => 'Use finally to release resources regardless of how an operation exits. Returning a value from finally can replace the result the caller was supposed to receive, or even suppress a failure.',
        'goal' => 'Release the importer’s resource once while preserving the result or the original exception.',
        'steps' => [
            'The try block reads and prepares to return two rows.',
            'Before returning, PHP executes finally and calls the release callback.',
            'The starter returns [] from finally. That replaces the intended rows and would also suppress an exception thrown by read.',
            'Keep only cleanup in finally. Test success and failure separately, including release count and original error.',
        ],
        'expected' => 'Starter prints Released and []; fixed prints Released and ["alpha","beta"].',
        'hint' => 'Let finally finish after releasing the resource. Leave result selection to the try/catch path.',
        'starter' => $finally,
        'solution' => str_replace("\n        return [];", '', $finally),
        'checks' => $checks(<<<'PHP'
$released = 0;
$release = function () use (&$released): void { $released++; };
$result = importBatch(static fn (): array => ['kept'], $release);
checkCase('Success result preserved', $result === ['kept']);
checkCase('Released once on success', $released === 1);
$readError = new RuntimeException('Damaged input');
$observed = null;
try {
    importBatch(static fn (): array => throw $readError, $release);
} catch (RuntimeException $caught) {
    $observed = $caught;
}
checkCase('Original exception escapes', $observed === $readError);
checkCase('Released once on failure', $released === 2);
PHP),
        'sources' => [['title' => 'PHP finally, returning, and exceptional exits', 'url' => 'https://www.php.net/manual/en/control-structures.finally.php']],
        'questions' => $exam(<<<'PHP'
function ship(callable $send, callable $close): string {
    try { return $send(); }
    finally { $close(); return 'closed'; }
}
PHP, [
            ['If send returns "queued", why does the caller see "closed"?', 'The return in finally overrides the pending return', 'The finally block runs before the function returns to its caller.', 'The close callback changes the send callback’s return value by reference', 'The explicit return in finally determines the result here.', 'PHP ignores return statements inside try', 'Without the overriding return, try’s result is preserved.'],
            ['Which edit retains automatic cleanup and preserves send’s result?', 'Remove return "closed" from finally', 'Cleanup still runs as the function exits.', 'Move close below the try/finally block', 'A return or exception can exit before a statement below that block.', 'Call close before send', 'That can close the resource before it is used.'],
            ['Suppose close can throw while send has already thrown. What should the boundary consider?', 'Preserving the send failure and recording the cleanup failure as additional evidence', 'A new error from finally can become the primary exception, obscuring the original failure.', 'Returning "closed" so both failures disappear', 'That reports apparent success and loses both errors.', 'Ignoring the cleanup failure entirely', 'It can indicate resource state is uncertain.'],
            ['With the original script, what does the caller see if send throws and close succeeds?', '"closed"', 'The return in finally suppresses the pending exception.', 'The send exception', 'That would propagate if finally completed without overriding it.', 'An UnhandledMatchError', 'There is no match expression in this path.'],
        ], ['Write the error-handling policy you would use so the caller can distinguish successful shipment, send failure, and failed cleanup.', 'Return the send receipt in the successful path. Release the resource in finally. If cleanup can fail, record that separately and explicitly choose which failure to propagate if both happen. Never encode routine cleanup as a success return.'],
            ['Describe the minimum regression checks for resource cleanup and outcome preservation.', 'Assert the send receipt and one close call on success. Simulate a send failure, assert that the same failure reaches the caller, and assert close still ran exactly once.']),
    ],
    '0-12' => [
        'intro' => '“Tomorrow at the same local time” and “24 elapsed hours from now” are different rules across daylight-saving changes. Name the rule before choosing how to add time.',
        'goal' => 'Schedule tomorrow’s appointment at 09:00 in its original time zone, even when the offset changes.',
        'steps' => [
            'The appointment starts at 09:00 in New York the day before the spring transition.',
            'The interval PT24H adds 24 elapsed hours. Clocks move forward by one hour, so the result is 10:00 on the next local day.',
            'Use a one-day calendar interval P1D to preserve 09:00 for this daily appointment. The elapsed time is 23 hours in this example.',
            'Keep the named time zone with recurring schedule rules. An offset such as -05:00 alone cannot tell you when local rules change.',
        ],
        'expected' => 'Starter: 2026-03-08 10:00 EDT, 24 elapsed hours. Fixed: 2026-03-08 09:00 EDT, 23 elapsed hours.',
        'hint' => 'Choose a calendar interval in days instead of a duration in hours.',
        'starter' => $dates,
        'solution' => str_replace('PT24H', 'P1D', $dates),
        'checks' => $checks(<<<'PHP'
checkCase('Spring-forward local hour stays 09:00', $next->format('H:i') === '09:00');
checkCase('Spring-forward is 23 elapsed hours', $next->getTimestamp() - $current->getTimestamp() === 23 * 3600);
$beforeFall = new DateTimeImmutable('2026-10-31 09:00', $current->getTimezone());
$afterFall = nextAppointment($beforeFall);
checkCase('Fall-back local hour stays 09:00', $afterFall->format('H:i') === '09:00');
checkCase('Fall-back is 25 elapsed hours', $afterFall->getTimestamp() - $beforeFall->getTimestamp() === 25 * 3600);
PHP),
        'sources' => [['title' => 'PHP date-time arithmetic and elapsed intervals', 'url' => 'https://www.php.net/manual/en/datetime.examples-arithmetic.php']],
        'questions' => $exam(<<<'PHP'
$zone = new DateTimeZone('America/New_York');
$start = new DateTimeImmutable('2026-10-31 09:00', $zone);
$candidate = $start->add(new DateInterval('PT24H'));
PHP, [
            ['Which rule matches an appointment that keeps its local time every day?', 'Advance the local calendar date and preserve 09:00', 'A local appointment is defined in terms of the wall clock and zone rules.', 'Add exactly 86,400 elapsed seconds', 'Elapsed time and calendar time are different across a transition.', 'Store the next start with the previous offset alone', 'A fixed offset cannot account for the change.'],
            ['For a server token expiring exactly 24 elapsed hours after issue, what rule fits?', 'Use a fixed duration or compare Unix timestamps', 'Token lifetime depends on elapsed seconds independent of wall-clock changes.', 'Use the same local time on the next calendar day', 'That allows a duration of 23 or 25 hours during a transition.', 'Apply the user’s current time zone before calculating expiry', 'The absolute expiry duration is independent of display time zone.'],
            ['What should a recurring appointment retain along with the local time?', 'The named IANA time zone', 'It supplies transition rules needed to resolve future local dates.', 'Only the start date’s numeric offset', 'That offset is insufficient to determine future changes.', 'Only the original date’s UTC timestamp', 'One occurrence cannot capture the recurring local-time policy.'],
            ['Predict the New York local time of candidate after the fall-back transition.', '08:00 on November 1', 'The offset moves back by one hour. After 24 elapsed hours, the local clock is one hour earlier than a same-time recurrence.', '09:00 on November 1', 'Keeping 09:00 across this transition requires 25 elapsed hours.', '10:00 on November 1', 'The offset falls back, so it moves local clock time in the other direction.'],
        ], ['Propose a data model that supports both a recurring 09:00 appointment and an exact 24-hour cancellation cutoff.', 'Store the schedule rule with local time and named zone. Resolve each occurrence to an instant. Calculate the cancellation cutoff from that resolved instant using a fixed 24-hour duration.'],
            ['Specify two assertions that would catch accidentally implementing the recurrence as PT24H.', 'For dates spanning spring-forward and fall-back, assert the next occurrence remains at 09:00 local. Also assert 23 and 25 elapsed hours respectively so a test checks the intended time model.']),
    ],
    '0-18' => [
        'intro' => 'A password hash is a stored verifier for one secret. A session represents an already signed-in user. Verify the submitted secret first, then create authenticated session state.',
        'goal' => 'Start a session only after the submitted password verifies against the stored hash.',
        'steps' => [
            'The account has a stored hash, while the login form sends the submitted password.',
            'The starter compares those two representations as strings. Even the correct password is rejected.',
            'password_verify checks the password against the stored hash using the metadata in the hash itself.',
            'The session callback models the success boundary. In an HTTP app, regenerate the session ID when authentication succeeds and keep only the necessary principal information in the session.',
        ],
        'expected' => 'Starter: Rejected and zero sessions. Fixed: Signed in and one session.',
        'hint' => 'Use the password verification API for comparing a candidate secret with its stored verifier.',
        'starter' => $login,
        'solution' => str_replace('$submitted !== $storedHash', '!password_verify($submitted, $storedHash)', $login),
        'checks' => $checks(<<<'PHP'
checkCase('Correct password signs in', $accepted);
checkCase('Success starts exactly one session', $sessions === 1);
$before = $sessions;
checkCase('Wrong password is rejected', !signIn('another-passphrase', $storedHash, $startSession));
checkCase('Failed sign-in starts no session', $sessions === $before);
checkCase('Another independently generated hash also verifies',
    signIn('demo-passphrase', password_hash('demo-passphrase', PASSWORD_BCRYPT, ['cost' => 4]), static function (): void {}));
PHP),
        'sources' => [
            ['title' => 'PHP password_verify', 'url' => 'https://www.php.net/manual/en/function.password-verify.php'],
            ['title' => 'PHP session security configuration', 'url' => 'https://www.php.net/manual/en/session.security.ini.php'],
        ],
        'questions' => $exam(<<<'PHP'
if (password_verify($candidate, $accountHash)) {
    session_regenerate_id(true);
    $_SESSION['userId'] = $accountId;
}
PHP, [
            ['What is $accountHash used for?', 'Verifying a candidate password against stored hash metadata', 'It is a verifier that replaces storing the original password.', 'Restoring the original password text for display', 'Password verification does not reverse the hash.', 'Identifying the browser session', 'The session layer has its own identifier.'],
            ['Why can two generated hashes for the same secret differ?', 'Each password hash can contain a different generated salt', 'The verifier reads the recorded salt and algorithm information.', 'The hash is invalid if it differs', 'Distinct valid hashes can verify the same candidate.', 'PHP bases the hash only on the session cookie', 'The login session is separate from the password hash.'],
            ['Where should the authenticated principal be assigned?', 'After successful verification and session renewal', 'Authenticated session state should follow proof of identity.', 'Before checking the candidate', 'The login has not been accepted at that point.', 'Inside the password hash value', 'The hash is a verifier rather than session storage.'],
            ['Verification returns false. What happens to userId in this code?', 'This block assigns nothing', 'The body is conditional on successful password verification.', 'It becomes zero automatically', 'There is no assignment in the failed path.', 'It is always updated during session regeneration', 'The session call is inside the success block too.'],
        ], ['How would you keep credential verification separate from creating authenticated session state?', 'Load the account verifier and call password_verify to validate the submitted password. If valid, renew the session and store the principal ID. Never put the submitted password or the verifier into the session.'],
            ['What assertions would you place around the session boundary?', 'Verify that a valid password renews the session and sets the expected principal. Verify that an invalid password does not renew the session or grant an authenticated principal.']),
    ],
];
