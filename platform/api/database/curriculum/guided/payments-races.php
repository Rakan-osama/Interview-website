<?php

$lab = require __DIR__.'/support/design-lab.php';
$review = require __DIR__.'/support/artifact-exercise.php';
$webhooks = ['Stripe webhook delivery and duplicates' => 'https://docs.stripe.com/webhooks'];
$idempotency = ['Stripe idempotent requests' => 'https://docs.stripe.com/api/idempotent_requests'];
$refunds = ['Stripe refunds' => 'https://docs.stripe.com/refunds'];
$transactions = ['Laravel database transactions' => 'https://laravel.com/docs/12.x/database#database-transactions'];
$sqlite = ['exercise' => [
    'kind' => 'fixture', 'fileName' => 'exercise.php', 'requirements' => 'PHP 8.3 or later with PDO SQLite. The database exists only in memory.', 'runCommand' => 'php exercise.php',
]];

return [
    '6-0' => $lab(
        'A webhook can arrive more than once. Acknowledging a retry and applying its business effect are separate decisions.',
        'Record one invoice action per verified delivery identity.',
        ['The exercise starts after provider verification and runs entirely in memory.', 'The starter records an action every time the handler is called.', 'Remember the event identity before adding the action. In production, use durable uniqueness and couple the receipt and business write in one transaction or durable workflow.'],
        'Starter records two actions for one event. Fixed records one.', 'Check whether the event identity has already been handled.',
        <<<'PHP'
function invoicePaid(array &$received, array &$actions, string $eventId, int $invoice): void
{
    $actions[] = $invoice;
}
$received = [];
$actions = [];
invoicePaid($received, $actions, 'delivery-1', 44);
invoicePaid($received, $actions, 'delivery-1', 44);
echo count($actions), PHP_EOL;
PHP,
        '    $actions[] = $invoice;',
        "    if (isset(\$received[\$eventId])) { return; }\n    \$received[\$eventId] = true;\n    \$actions[] = \$invoice;",
        ['Duplicate produces one action' => '$actions === [44]', 'Identity recorded' => 'isset($received["delivery-1"])', 'A separate delivery is accepted' => '(static function () use (&$received, &$actions): bool { invoicePaid($received, $actions, "delivery-2", 50); return $actions === [44, 50]; })()', 'Replaying the first event still has no effect' => '(static function () use (&$received, &$actions): bool { invoicePaid($received, $actions, "delivery-1", 44); return count($actions) === 2; })()'],
        $webhooks + $transactions,
        'A verified event E31 reaches two workers. Both need to add a paid receipt. One worker commits before its response is delivered.',
        [
            ['What should guarantee one recorded effect across workers?', 'An atomic durable claim using an event identity', 'A unique database constraint coordinates workers.', 'A PHP array in each worker', 'The workers do not share that memory.', 'The first worker’s response time', 'Delivery timing does not enforce uniqueness.'],
            ['Why couple the receipt and the effect durably?', 'A crash between independent writes could leave an event marked done without applying the effect', 'One transaction or a durable workflow closes that gap.', 'An event ID changes after commit', 'The event identity stays stable.', 'A retry always rolls back the previous attempt', 'A retry does not undo previous durable state.'],
            ['How should benign redelivery be handled after successful processing?', 'Acknowledge it without adding another paid receipt', 'The receipt already represents this event.', 'Reject all future events from the provider', 'Unrelated events still need processing.', 'Undo the original receipt', 'Retrying does not change the payment outcome.'],
            ['Two deliveries of E31 and one of E32 are valid and each represents a distinct operation except the retry. How many effects are expected?', 'Two', 'The retry shares an identity; the separate event is processed.', 'One', 'E32 is a separate valid operation.', 'Three', 'The retry should not add an effect.'],
        ],
        ['Design the handler’s durable boundary and note what changes for an external email.', 'Validate the provider delivery through the supported verifier, claim the event ID uniquely, and record the local receipt transactionally. Coordinate email through a durable outbox and its own logical send identity.'],
        ['How would you test crashes and concurrent redelivery?', 'Send the same verified test event through two connections and check one committed receipt. Inject a failure before commit and retry, then assert the receipt is eventually written once.'],
    ),
    '6-1' => $lab(
        'An availability read is a snapshot. Two customers can both see the final item as available. The write must check stock at the moment it claims the item.',
        'Let a conditional stock decrement decide who can reserve the item.',
        ['The fixture models two requests that observed stock equal to one.', 'The starter applies both decrements without checking the current value.', 'Require available >= requested in the UPDATE and check affected rows. In a real reservation, include the reservation record in the same transaction.'],
        'Starter accepts both attempts and stock reaches -1. Fixed accepts the first and leaves stock at zero.', 'Make the availability test part of the UPDATE predicate.',
        <<<'PHP'
function claim(PDO $db, int $units): bool
{
    if ($units <= 0) { return false; }
    $statement = $db->prepare('UPDATE inventory SET available = available - ? WHERE id = 1');
    $statement->execute([$units]);
    return $statement->rowCount() === 1;
}
$db = new PDO('sqlite::memory:');
$db->exec('CREATE TABLE inventory (id INTEGER PRIMARY KEY, available INTEGER NOT NULL)');
$db->exec('INSERT INTO inventory VALUES (1, 1)');
$first = claim($db, 1);
$second = claim($db, 1);
echo json_encode([$first, $second, $db->query('SELECT available FROM inventory')->fetchColumn()]), PHP_EOL;
PHP,
        "WHERE id = 1');\n    \$statement->execute([\$units]);",
        "WHERE id = 1 AND available >= ?');\n    \$statement->execute([\$units, \$units]);",
        ['First claim succeeds' => '$first', 'Second claim rejected' => '!$second', 'Available stock is zero' => '(int) $db->query("SELECT available FROM inventory")->fetchColumn() === 0', 'Zero claim rejected' => '!claim($db, 0)'],
        $transactions + ['Laravel query locking' => 'https://laravel.com/docs/12.x/queries#pessimistic-locking'],
        'Two checkouts read quantity 1. Each wants 1. Checkout A reaches the authoritative write before B.',
        [
            ['Which operation protects the stock invariant?', 'An atomic conditional decrement', 'The predicate evaluates against the row being updated.', 'The earlier stock read alone', 'Both callers can see the same old value.', 'An inventory number returned by the browser', 'The browser does not own the current stock.'],
            ['What should B infer from zero affected rows for this known item?', 'The stock claim did not succeed', 'The update predicate failed at write time.', 'Stock was reserved by B anyway', 'The write did not change the row.', 'The caller should decrement again blindly', 'A retry must still respect availability.'],
            ['Where should the reservation record be created?', 'In the same transaction as the successful stock claim', 'That prevents a committed deduction without a corresponding reservation.', 'Before checking stock in a separate committed transaction', 'That could leave an invalid reservation.', 'Only inside the confirmation email', 'Email does not establish durable state.'],
            ['After A and B each request 1, what result preserves the invariant?', 'A accepts, B rejects, available is zero', 'Only the first request can claim the available stock.', 'Both accept and available is -1', 'That oversells the item.', 'Both accept and available remains zero', 'Two promises would represent one available unit.'],
        ],
        ['Describe the alternative using a row lock.', 'Inside a short transaction, lock the product row, check current stock, decrement and persist the reservation. Release the lock at commit and send external notifications afterward.'],
        ['What should a two-connection test assert?', 'Start with one unit. Coordinate competing requests, assert one committed reservation, one rejection, and final stock zero. Also verify a failed transaction leaves no orphan deduction.'],
    ) + $sqlite,
    '6-2' => $review(
        'A network timeout tells you the caller did not get a response. It does not tell you whether the provider committed an operation.',
        'Choose a recovery decision that avoids assuming an unknown payment failed.',
        "10:00:00 send charge attempt with provider key order-74-charge\n10:00:02 client times out\n10:00:03 local order is awaiting result\nProvider outcome: not yet reconciled",
        ['The provider may have finished before the connection failed.', 'Keep the original logical attempt in an unknown or pending state. Correlate using its stored identity.', 'If permitted by the provider, retry with the same key and payload within its guarantee, or reconcile through the provider’s supported lookup or event path.'],
        'The order stays pending until a confirmed result is available.', 'Distinguish transport failure from an authoritative payment decision.',
        'Preserve the original logical operation and provider key. Reconcile before permitting a second independent charge. Confirm the provider-specific key lifetime and supported retry behavior.',
        ['Simulate a successful provider operation whose response is lost.', 'Retry the same operation within the documented guarantee and verify one provider effect.', 'Test a delayed event and a failed lookup while the local order remains unresolved.'],
        $idempotency,
        'A refund request times out after being sent. The refund ID is not in the response because no response arrived; the original operation key was saved.',
        [
            ['What does this timeout establish?', 'The result is unknown to the caller', 'Network failure does not establish provider state.', 'The refund definitely failed', 'The provider could have completed it.', 'The refund definitely succeeded', 'The provider could have rejected it.'],
            ['Which identity belongs to a retry of the same logical refund?', 'The already persisted operation identity', 'Stable identity lets the provider recognize the same operation within its policy.', 'A new key generated on every attempt', 'A new identity can mean a new operation.', 'The worker’s process ID', 'It does not identify the refund across retries.'],
            ['What if provider key guarantees no longer cover a retry?', 'Reconcile the existing operation before allowing another', 'A blind independent request may apply a second effect.', 'Retry indefinitely with new identities', 'That can create independent effects.', 'Mark the refund successful immediately', 'No authoritative result supports that decision.'],
            ['The provider confirms the original refund succeeded. What should the customer record show?', 'The confirmed refund once', 'The pending result can now be resolved against the original operation.', 'A new refund pending', 'A second operation is unnecessary.', 'No refund', 'That contradicts the provider outcome.'],
        ],
        ['Propose a state machine for request, timeout, and late confirmation.', 'Persist the operation identity before sending. Record ambiguous outcomes as pending, reconcile through the documented provider path, and transition only once to a confirmed result when evidence arrives.'],
        ['What failure fixture proves a timeout does not duplicate an effect?', 'Let the fake provider persist a result and drop the response, then retry the same logical request. Verify one provider record and that the local workflow eventually resolves the pending attempt.'],
        label: 'Follow the unresolved payment timeline',
    ),
    '6-3' => $lab(
        'A pending refund uses part of the amount still available for refunds. Reserve that amount before starting an external refund operation.',
        'Keep posted plus pending refunds within the captured amount.',
        ['The fixture has captured 1000, finalized 300, and already reserved 500.', 'The starter considers finalized refunds only, so it admits an additional 400.', 'Subtract both posted and reserved amounts, then atomically reserve the new amount when allowed. The in-memory exercise models the decision; production needs durable coordination.'],
        'Starter admits the new 400 request. Fixed rejects it because only 200 remains.', 'Find the money already reserved for refunds that have not settled.',
        <<<'PHP'
function reserveRefund(int $captured, int $posted, int &$pending, int $amount): bool
{
    $remaining = $captured - $posted;
    if ($amount <= 0 || $amount > $remaining) { return false; }
    $pending += $amount;
    return true;
}
$pending = 500;
$accepted = reserveRefund(1000, 300, $pending, 400);
echo $accepted ? 'accepted' : 'rejected', PHP_EOL;
PHP,
        '$captured - $posted;', '$captured - $posted - $pending;',
        ['Excess amount rejected' => '!$accepted', 'Rejection preserves reservation' => '$pending === 500', 'Exact remaining is allowed' => 'reserveRefund(1000, 300, $pending, 200)', 'After full reservation, further requests fail' => '!reserveRefund(1000, 300, $pending, 1)'],
        $refunds + $transactions,
        'A charge captured 2,000 cents. It has one posted refund of 500 and one pending refund reservation of 900.',
        [
            ['What amount remains available for a new refund?', '600 cents', 'Both posted and reserved amounts consume the available amount.', '1,500 cents', 'That ignores the pending reservation.', '1,100 cents', 'That ignores the posted refund.'],
            ['When should the reservation occur?', 'Before submitting the external refund, as a durable local decision', 'Competing requests must see the reservation.', 'After the provider finishes all work', 'Two requests could already exceed the available amount.', 'Only when sending the confirmation email', 'That is too late to coordinate the requests.'],
            ['What should happen while the provider outcome is unknown?', 'Keep the reservation and reconcile', 'Releasing it early could permit another refund for the same money.', 'Restore all available funds at once', 'An unresolved refund may later succeed.', 'Assume the provider confirmed it', 'The outcome is not yet established.'],
            ['A new request asks for 601. What does the policy decide?', 'Reject it', 'It exceeds the unreserved amount by one cent.', 'Accept it because each individual refund is below 2,000', 'The total budget is the invariant.', 'Raise the captured amount to make it fit', 'The captured amount is authoritative.'],
        ],
        ['Describe the steps from an authorized request to reconciliation.', 'Check the caller’s permission, atomically reserve the available amount with a unique refund identity, dispatch through the provider’s supported idempotent path, and settle or release the reservation only on a verified outcome.'],
        ['Which race test proves pending refunds count against the limit?', 'Run two requests whose total exceeds the remaining amount but each is valid alone. Verify only the amount permitted by the budget gets reserved and the loser does not call the provider.'],
    ),
    '6-4' => $lab(
        'A delivery timestamp and a business state version answer different questions. Receiving a message later does not make it a newer decision.',
        'Maintain the last applied provider version and ignore a stale state message.',
        ['The event pair carries provider versions 4 and 3 but arrives in that order.', 'The starter overwrites the newer state with the second delivery.', 'Keep the highest applied version and corresponding state together. Only use this comparison when the provider actually guarantees a meaningful sequence.'],
        'Starter ends in pending. Fixed stays captured at version 4.', 'Compare the incoming provider version before applying the event.',
        <<<'PHP'
function applyStatus(array $current, array $incoming): array
{
    return $incoming;
}
$captured = ['version' => 4, 'state' => 'captured'];
$pending = ['version' => 3, 'state' => 'pending'];
$result = applyStatus(applyStatus(['version' => 1, 'state' => 'pending'], $captured), $pending);
echo $result['state'], PHP_EOL;
PHP,
        'return $incoming;', 'return $incoming["version"] > $current["version"] ? $incoming : $current;',
        ['Late delivery cannot regress state' => '$result === $captured', 'Newer state applies' => 'applyStatus($pending, $captured) === $captured', 'Same version is not reapplied' => 'applyStatus($captured, ["version" => 4, "state" => "pending"]) === $captured', 'A later version still advances' => 'applyStatus($captured, ["version" => 5, "state" => "refunded"])["state"] === "refunded"'],
        $webhooks,
        'A sandbox provider supplies reliable per-payment revisions. Event revision 12 says captured, then revision 11 says authorized.',
        [
            ['Which field tells which provider state is newer here?', 'The documented per-payment revision', 'Delivery order can differ from authoritative order.', 'The order in which handlers finish', 'Worker timing is not a version guarantee.', 'The alphabetic order of the state names', 'State labels do not encode temporal order.'],
            ['What should happen when no trustworthy order is available?', 'Check allowed transitions and reconcile ambiguous cases through the authoritative provider', 'Guessing from delivery order can corrupt state.', 'Reject every event permanently', 'Events can still provide useful reconciliation signals.', 'Use the worker’s clock as the provider version', 'The two sources do not share that ordering contract.'],
            ['Where should concurrency protection live?', 'In an atomic conditional update or a locked transactional state transition', 'Independent reads and writes can lose the accepted decision.', 'In the handler’s call stack only', 'Other workers do not share that call stack.', 'Only in a customer email', 'That does not protect stored state.'],
            ['Which state should be displayed after revisions 12, 11, then duplicate 12?', 'Captured at revision 12', 'The second message is stale and the last is already applied.', 'Authorized at revision 11', 'That would regress the newer decision.', 'Unknown because duplicate delivery resets the revision', 'The existing accepted revision stays in place.'],
        ],
        ['Explain how to handle a provider with no revision field.', 'Deduplicate event identities, enforce the allowed local transitions atomically, and reconcile against the provider’s current resource when events are ambiguous. Keep an event audit trail.'],
        ['Give a test that would fail with last-message-wins processing.', 'Apply the captured event followed by the older authorization event and a duplicate captured message. Assert the recorded state remains captured and no effect is applied twice.'],
    ),
    '6-5' => $review(
        'A payment can succeed after a reservation expires. The payment and the inventory promise need separate state, then a policy that reconciles them.',
        'Decide how to handle a verified late payment when its old stock allocation has been released.',
        "12:00 reservation R held one unit\n12:10 reservation expires and unit is released\n12:11 another customer reserves that unit\n12:12 payment for R is confirmed",
        ['The payment can be recorded as confirmed independently of inventory.', 'The old reservation has expired. Treating the payment event as an unconditional reservation update would oversell.', 'Attempt to reacquire only if the business permits it and stock is available atomically. Otherwise enter the documented refund or manual-review workflow.'],
        'No fulfillment is promised against the expired allocation. The confirmed payment is reconciled to a recorded resolution.',
        'Check which facts are authoritative for stock and for payment.',
        'Record confirmed payment. Keep the original allocation expired. If the policy allows, atomically try for fresh stock. With no stock, create a unique refund or review operation and notify the customer of the pending resolution.',
        ['Replay expiry and payment in both orders with a deterministic clock.', 'Confirm stock is never allocated twice.', 'Repeat the late event and assert there is only one resolution operation.'],
        $refunds + $transactions,
        'A concert seat hold expires at 12:00, then the seat is sold to another customer. The original customer’s confirmed payment arrives at 12:01.',
        [
            ['What state should the old hold have when the payment arrives?', 'Expired unless a fresh allocation succeeds under policy', 'A payment fact does not by itself recreate inventory.', 'Automatically confirmed', 'The seat is already allocated elsewhere.', 'Deleted from every record', 'The resolution should retain the history.'],
            ['What is an appropriate resolution when no replacement is available?', 'Start the documented refund or review workflow', 'The system has a confirmed payment without fulfillable inventory.', 'Ignore the confirmed payment', 'That hides an unresolved customer outcome.', 'Promise the original seat to both parties', 'That violates inventory consistency.'],
            ['Why use a unique resolution operation?', 'Repeated events must not create several refunds or reviews', 'The operation identity persists across deliveries.', 'The timestamp always changes after expiry', 'Clock changes do not establish one logical resolution.', 'It removes the need to coordinate stock', 'Allocation still needs atomic enforcement.'],
            ['How many current seat allocations should be counted in the stated case?', 'One', 'Only the second customer currently owns the seat allocation.', 'Two', 'The expired hold is no longer an allocation.', 'Zero', 'The second purchase remains valid.'],
        ],
        ['Describe expiry and confirmation transitions that can run concurrently.', 'Use conditional transitions over the current reservation version or state. Expiry releases only a held allocation. Confirmation either consumes a valid hold or follows late-payment handling. Preserve payment independently of reservation state.'],
        ['Which fixture verifies behavior when late confirmation is retried?', 'Expire the hold, allocate the unit elsewhere, and deliver the late confirmation twice. Assert one allocation and one compensation operation with the confirmed payment still recorded.'],
        label: 'Reconcile the late-payment timeline',
    ),
    '6-6' => $lab(
        'An idempotency key usually has a scope. The same text from two independent customers should not refer to the same operation unless the contract expressly says it does.',
        'Scope one logical create operation to its actor and replay only the same submitted quantity.',
        ['The first actor creates an item with client key same.', 'The starter indexes by key text alone; the second actor inherits the first operation’s result.', 'Include the actor in the key and check the stored fingerprint on reuse. Here quantity is the whole payload and create is the only operation.'],
        'Starter refuses the second actor’s valid request. Fixed creates independent results.', 'Make the storage key match the scope of the caller-facing guarantee.',
        <<<'PHP'
function createItem(array &$operations, int $actor, string $key, int $quantity): string
{
    $scope = $key;
    if (isset($operations[$scope])) {
        $old = $operations[$scope];
        return $old['quantity'] === $quantity ? $old['id'] : 'conflict';
    }
    $id = 'item-'.(count($operations) + 1);
    $operations[$scope] = ['id' => $id, 'quantity' => $quantity];
    return $id;
}
$operations = [];
$first = createItem($operations, 1, 'same', 2);
$second = createItem($operations, 2, 'same', 3);
echo "$first $second", PHP_EOL;
PHP,
        '$scope = $key;', '$scope = $actor.":".$key;',
        ['First result recorded' => '$first === "item-1"', 'Separate actor gets separate result' => '$second === "item-2"', 'Same payload replays stable result' => 'createItem($operations, 1, "same", 2) === $first', 'Different payload conflicts' => 'createItem($operations, 1, "same", 9) === "conflict"'],
        $idempotency,
        'Two tenants independently send key X for invoice creation. Later the first tenant repeats X with a changed amount.',
        [
            ['What scope should the uniqueness constraint represent?', 'The authenticated actor or tenant plus operation and key', 'Independent callers and operation types must not collide.', 'Only the supplied text', 'That merges unrelated callers.', 'Only the request timestamp', 'A retry can use a different timestamp.'],
            ['How should reused X with a changed amount behave?', 'Return the documented conflict for mismatched payload', 'Replaying a prior result would hide the incompatible request.', 'Update the old result silently', 'An idempotent retry should not mutate the prior operation.', 'Charge again automatically', 'The same key denotes the original operation scope.'],
            ['What coordinates two simultaneous first requests on different workers?', 'A durable atomic claim protected by uniqueness', 'Both workers must observe one logical operation.', 'An application-local array', 'Each worker has its own memory.', 'Potentially different random delays', 'Timing does not guarantee exclusivity.'],
            ['The original is still running. What should an identical retry receive?', 'The documented pending response or reference to the same operation', 'The original logical operation is still unresolved.', 'A second independent creation', 'That defeats idempotency.', 'A successful result invented before completion', 'There is no completed result to replay yet.'],
        ],
        ['Define the storage and response policy for retries.', 'Persist a unique scoped key, canonical request fingerprint, operation state and result. Reject mismatches. Replay a completed response or expose a pending state, and coordinate work durably after the first claim.'],
        ['Name tests that catch scope collisions and key-reuse errors.', 'Use the same text for different actors and require independent results. Reuse it with the same input for the same actor and assert replay. Change the input and assert a conflict.'],
    ),
    '6-7' => $lab(
        'A small ledger should explain how a balance was obtained. A correction is another linked entry, so the original transaction remains available for reconciliation.',
        'Keep both charge and refund entries and derive their net amount.',
        ['A charge of 1200 is recorded under charge-7.', 'The starter stores another amount under the same key, losing the original entry.', 'Use a separate refund identity and record its link to the charge. Repeating the same refund event should leave the same entry in this exercise; production must reject conflicting reuse.'],
        'Starter reports a net of -300. Fixed retains two entries totaling 900.', 'A refund is a separate ledger operation with its own identity.',
        <<<'PHP'
function postRefund(array &$ledger, string $charge, string $refund, int $amount): void
{
    $ledger[$charge] = ['amount' => -$amount, 'charge' => $charge];
}
$ledger = ['charge-7' => ['amount' => 1200, 'charge' => null]];
postRefund($ledger, 'charge-7', 'refund-9', 300);
echo array_sum(array_column($ledger, 'amount')), PHP_EOL;
PHP,
        '$ledger[$charge] =', '$ledger[$refund] ??=',
        ['Original charge retained' => '$ledger["charge-7"]["amount"] === 1200', 'Refund linked to charge' => '($ledger["refund-9"]["charge"] ?? null) === "charge-7"', 'Net total reconciles' => 'array_sum(array_column($ledger, "amount")) === 900', 'Same refund effect preserved on retry' => '(static function () use (&$ledger): bool { postRefund($ledger, "charge-7", "refund-9", 300); return count($ledger) === 2; })()'],
        $transactions + $refunds,
        'A reconciliation report has confirmed payment P for 2,000 and confirmed refund R for 400. The ledger update overwrites P with -400.',
        [
            ['What evidence is lost by the overwrite?', 'The original charge amount and its separate history', 'The business needs both entries to explain the balance.', 'Only an optional display preference', 'The change affects accounting evidence.', 'The provider’s confirmation of every transaction', 'The specific lost local evidence is the original posted record.'],
            ['How should the refund be represented?', 'As a separately identified negative adjustment linked to P', 'Both operations can be traced and the net derived.', 'As a rewrite of the payment to zero', 'That discards both the charge and the refund amount.', 'As a second positive charge', 'The sign would move the balance incorrectly.'],
            ['What protects retrying R from posting a second adjustment?', 'A unique identity for the logical refund posting', 'Only one posting is accepted for that operation.', 'Using the amount as the sole identity', 'Different refunds can have the same amount.', 'Removing the payment row after every retry', 'That destroys history.'],
            ['What net should the two correctly posted amounts produce?', '1,600', 'The net is 2,000 minus 400.', '-400', 'The original positive entry must still count.', '2,400', 'The refund is a negative adjustment.'],
        ],
        ['Propose an append-only posting model with reconciliation.', 'Use immutable entries uniquely identified by logical operation and linked to provider references. Record refunds as adjustments referencing the charge. Post transactionally and reconcile derived balances to independently confirmed outcomes.'],
        ['Describe a test that checks both the result and its evidence.', 'Post the charge, post the refund, then retry the refund. Assert two distinct entries, their signed amounts and reference link, and the derived 1,600 total.'],
    ),
];
