<?php

$lab = require __DIR__.'/support/design-lab.php';
$review = require __DIR__.'/support/artifact-exercise.php';
$interface = ['PHP interfaces and implementation' => 'https://www.php.net/manual/en/language.oop5.interfaces.php'];
$events = ['Laravel events after transaction commit' => 'https://laravel.com/docs/12.x/events#dispatching-events-after-database-transactions'];
$queues = ['Laravel jobs and database transactions' => 'https://laravel.com/docs/12.x/queues#jobs-and-database-transactions'];
$container = ['Laravel container factories and bindings' => 'https://laravel.com/docs/12.x/container'];

return [
    '7-0' => $lab(
        'A strategy is one interchangeable way to produce a result. When checkout supports several rate formulas, keep their selection separate from the code that calls the chosen formula.',
        'Pick the requested rate strategy and reject an unsupported identifier.',
        ['The strategy table defines a flat fee and a weight-dependent fee.', 'The starter always calls the flat strategy.', 'Resolve the requested strategy from the supported map and call it with the weight. Keep validation and fee calculation separate.'],
        'Starter quotes 500 for three kilos. Fixed quotes 360 from the selected weight strategy.',
        'Look up the callable by its public business identifier.',
        <<<'PHP'
function quote(array $strategies, string $kind, int $kilos): ?int
{
    return $strategies['flat']($kilos);
}
$strategies = [
    'flat' => static fn (int $kilos): int => 500,
    'weight' => static fn (int $kilos): int => 120 * $kilos,
];
echo quote($strategies, 'weight', 3), PHP_EOL;
PHP,
        "return \$strategies['flat'](\$kilos);", "if (!isset(\$strategies[\$kind])) { return null; }\n    return \$strategies[\$kind](\$kilos);",
        ['Flat fee unchanged' => 'quote($strategies, "flat", 3) === 500', 'Weight fee uses requested algorithm' => 'quote($strategies, "weight", 3) === 360', 'Same rule handles another weight' => 'quote($strategies, "weight", 7) === 840', 'Unknown strategy is rejected' => 'quote($strategies, "unknown", 1) === null'],
        $interface,
        'A checkout offers fixed-rate delivery and distance-based delivery. QuoteService receives the method name and distance.',
        [
            ['Where should the distance formula live?', 'In its corresponding rate strategy', 'The checkout uses the same call regardless of formula.', 'In the payment recorder', 'That is unrelated to delivery price calculation.', 'In every caller that displays a quote', 'The calculation would become duplicated.'],
            ['What should the strategy resolver return for an unsupported method?', 'A documented rejection or absence', 'An unknown input should not silently get another method’s rate.', 'A randomly selected algorithm', 'That makes the outcome unpredictable.', 'A positive charge at any cost', 'That breaks the customer’s use of supported choices.'],
            ['What belongs at the shared application boundary?', 'Validation required by every permitted strategy', 'Common constraints should hold independently of the selected algorithm.', 'Every carrier’s private formula', 'That would defeat the separation.', 'An implementation-specific database query for all carriers', 'The public pricing step does not need every adapter detail.'],
            ['A selected formula charges 90 per kilometer. What is its quote for 4 kilometers?', '360', 'The selected algorithm receives the distance and multiplies it by 90.', '90', 'That would be the fee for a single kilometer.', 'The fixed-rate quote', 'A different strategy was selected.'],
        ],
        ['Explain how to add a third shipping method without changing QuoteService.', 'Implement the pricing contract with the new algorithm and register it under a supported method key. Keep result and error semantics consistent across strategies.'],
        ['Describe a test that catches the wrong strategy being chosen.', 'Use distinguishable strategies for the same input, request the distance method, assert its result, and verify the other strategy was not called. Also assert unknown method handling.'],
    ),
    '7-1' => $lab(
        'An adapter translates between a stable application contract and a vendor’s vocabulary. Acceptance by a vendor does not always mean completed delivery.',
        'Translate supported vendor codes into the application’s message status.',
        ['A test provider returns a compact status code.', 'The starter returns that code to the application, exposing the vendor format.', 'Map recognized results to stable application statuses and represent an unfamiliar response explicitly.'],
        'Starter prints Q. Fixed prints queued.', 'Do the provider-to-application translation inside the adapter.',
        <<<'PHP'
function vendorStatus(string $code): string
{
    return $code;
}
echo vendorStatus('Q'), PHP_EOL;
PHP,
        'return $code;', "return match (\$code) { 'Q' => 'queued', 'D' => 'delivered', 'R' => 'rejected', default => 'unknown' };",
        ['Queued status mapped' => 'vendorStatus("Q") === "queued"', 'Delivery has its own outcome' => 'vendorStatus("D") === "delivered"', 'Rejection preserved' => 'vendorStatus("R") === "rejected"', 'Unfamiliar codes stay unknown' => 'vendorStatus("Z") === "unknown"'],
        $interface,
        'A notification provider reports 202 Accepted and gives a reference. It reports eventual delivery separately. The application distinguishes queued, delivered, and rejected.',
        [
            ['Which application status should a successful initial 202 map to?', 'Queued', 'The request is accepted, while delivery is not yet confirmed.', 'Delivered', 'The provider reports that separately.', 'Rejected', 'The request was accepted for processing.'],
            ['Where should vendor-specific response fields be interpreted?', 'Inside the provider adapter', 'The rest of the application can depend on normalized outcomes.', 'In every feature issuing messages', 'That repeats translation and ties callers to a vendor.', 'In the message text', 'Message content does not define provider response semantics.'],
            ['Which responsibility stays outside the adapter?', 'The business decision about when the customer should receive a message', 'The adapter translates sending operations rather than setting business policy.', 'Mapping the provider reference', 'That is part of normalizing the provider result.', 'Translating recognized provider errors', 'That is a legitimate adapter concern.'],
            ['The provider later confirms delivery for the same reference. What’s now known?', 'The message is delivered', 'The second result supplies the completion evidence.', 'The original send was rejected', 'Delivery confirmation contradicts that.', 'The message must be sent again', 'The reference already identifies completed delivery.'],
        ],
        ['Define a small application-owned API for two message providers.', 'Accept an application message and return a normalized status and optional provider reference. Each adapter translates its wire body and maps responses. Handle uncertain outcomes explicitly.'],
        ['How would you make adapter tests independent of vendor networks?', 'Inject a fake transport, assert the exact outgoing mapping, and supply responses for accepted, delivered, rejected, and unknown outcomes. Assert the normalized result in each case.'],
    ),
    '7-2' => $lab(
        'An observer reacts to an event. If the event describes a committed change, emitting it before commit can notify someone about a change that never happened.',
        'Publish the event after the simulated transaction commits and suppress it on rollback.',
        ['The fixture records attempted event delivery in an array.', 'The starter publishes before checking the transaction result.', 'Move publication past the success guard. For durable delivery across failures, write an outbox record in the transaction and have a separate publisher relay it.'],
        'Starter publishes on rollback. Fixed publishes only after success.', 'Look for the call that happens before the commit outcome is known.',
        <<<'PHP'
function createOrder(array &$events, int $id, bool $committed): string
{
    $events[] = "OrderCreated:{$id}";
    if (!$committed) { return 'rolled back'; }
    return 'committed';
}
$observed = [];
$result = createOrder($observed, 4, false);
echo $result, ': ', count($observed), PHP_EOL;
PHP,
        "    \$events[] = \"OrderCreated:{\$id}\";\n    if (!\$committed) { return 'rolled back'; }",
        "    if (!\$committed) { return 'rolled back'; }\n    \$events[] = \"OrderCreated:{\$id}\";",
        ['Rolled back order publishes nothing' => '$observed === []', 'Rollback result stays explicit' => '$result === "rolled back"', 'Success publishes expected event' => '(static function (): bool { $events = []; return createOrder($events, 5, true) === "committed" && $events === ["OrderCreated:5"]; })()', 'Failure does not replace another event' => '(static function (): bool { $events = ["Other"]; createOrder($events, 5, false); return $events === ["Other"]; })()'],
        $events + $queues,
        'The invoice creation transaction starts. A listener emails a receipt before commit. The insert later rolls back.',
        [
            ['Which fact should the receipt represent?', 'A committed invoice creation', 'The customer-facing notification should describe real durable state.', 'Any attempted insert', 'The attempt may roll back.', 'The worker’s readiness', 'That does not establish invoice existence.'],
            ['Where should durable asynchronous publication be coordinated?', 'Through a record written with the transaction and a separate relay', 'An outbox keeps publication work tied to committed state.', 'Only in browser storage', 'It is not part of the authoritative write.', 'In an immediate network call before commit', 'The external effect could survive a rollback.'],
            ['What can happen when a durable relay retries?', 'A listener may see duplicate delivery and should be idempotent', 'Durable retry can send an already attempted message again.', 'Every retry changes the original transaction', 'Its commit has already happened.', 'The invoice starts to exist twice automatically', 'Delivery does not itself duplicate the database row.'],
            ['If the transaction rolls back and publication is correctly guarded, how many receipt notifications should be sent for it?', 'Zero', 'No committed invoice fact exists.', 'One', 'That would describe a rolled-back attempt.', 'One for every registered process', 'The commit boundary prevents publication.'],
        ],
        ['Explain when a simple after-commit hook is enough and when an outbox is useful.', 'An after-commit hook avoids pre-commit visibility problems. Use a transactional outbox if a crash after commit must not lose the notification. Make the downstream effect idempotent.'],
        ['How would you test both notification timing and reliability?', 'Roll back a write and assert no event. Commit and observe one eventually. Interrupt the relay after a send, retry, and verify the listener applies one logical effect.'],
    ),
    '7-3' => $review(
        'A repository or query service is useful when it captures a persistence rule callers would otherwise repeat. Wrapping every ORM method in a second API can add work without clarifying a decision.',
        'Decide which of two access paths warrants a domain-specific storage boundary.',
        "Admin directory: one simple paginated model query used on one page.\nOrder reconciliation: API, queue, and export all repeat the same tenant scope, unsettled filter, and oldest-first ordering.\nDraft proposal: create CRUD wrappers for every model.",
        ['The admin directory has one simple query. Direct Eloquent access can keep that path shorter.', 'Reconciliation has a shared query contract with important correctness rules.', 'Introduce an explicit findUnsettledForTenant query that owns those rules and verify the result against real rows.'],
        'Reconciliation gets a named query boundary. The simple directory stays a direct query.',
        'Find the operation with meaningful repeated policy rather than counting ORM methods.',
        'Keep the straightforward admin query at its existing application boundary. Introduce a query service for ordered unsettled records in one tenant. Keep filtering, order, and pagination semantics in that query and verify them with integration tests.',
        ['Seed unsettled and settled rows for two tenants.', 'Assert exact selected IDs in oldest-first order.', 'Use the same query contract in API, job, and export callers.'],
        ['Laravel Eloquent model queries' => 'https://laravel.com/docs/12.x/eloquent#retrieving-models'],
        'A scheduler, API, and exporter need pending subscriptions strictly scoped to the current account and sorted by renewal date. Existing code repeats its predicate in each caller.',
        [
            ['What is a useful shared abstraction here?', 'A named pending-renewals query with the business scope and ordering', 'This centralizes rules that must remain consistent.', 'One wrapper for every ORM method', 'Generic wrappers do not express the policy.', 'A UI helper that filters after retrieval', 'That moves correctness outside the authoritative query.'],
            ['Which dependency can most straightforwardly remain a direct ORM call?', 'A simple single-use application query with no repeated domain policy', 'The extra abstraction would contribute little there.', 'The three repeated reconciliation filters', 'These are candidates for a common contract.', 'Every query needing a shared security boundary', 'A common enforced query is valuable for those.'],
            ['What should a repository test validate?', 'Behavior against seeded records and stable public results', 'The test should prove scope and ordering, not only delegated method calls.', 'The exact whitespace of generated SQL only', 'Formatting does not prove its result.', 'Public access to every ORM table', 'The shared query should keep a bounded purpose.'],
            ['Account 4 has pending rows A and C and one settled row, while account 7 has pending B. What should this query return for 4?', 'A and C in renewal order', 'The query filters both account and pending state.', 'A, B, and C', 'That mixes two accounts.', 'Only the settled row', 'That applies the opposite state test.'],
        ],
        ['Design the smallest useful boundary and state which choices it owns.', 'Expose a method for pending renewals scoped to an account. It owns predicates, deterministic ordering and pagination. Use the ORM internally and avoid exposing unrelated CRUD through this interface.'],
        ['How would a regression prove all callers share the intended query?', 'Verify the query against mixed-account and mixed-state fixtures. Exercise the API and job through that boundary and assert the same expected IDs and order.'],
        label: 'Choose the persistence boundary',
    ),
    '7-4' => $lab(
        'A decorator preserves the wrapped operation’s contract and adds behavior around it. The order of decorators determines what a measurement includes.',
        'Cache prices per product while returning the same value as the underlying reader.',
        ['The cache wrapper receives a source callback.', 'The starter always calls the source. The second read repeats the work.', 'Cache by key. A metrics wrapper outside the cache can count every request; one inside can measure only source reads.'],
        'Starter calls the price source twice. Fixed calls it once for two reads of the same key.', 'Check the wrapper’s stored value before invoking the underlying operation.',
        <<<'PHP'
function cachedPrices(callable $source): Closure
{
    $cache = [];
    return static function (string $sku) use ($source, &$cache): int {
        return $source($sku);
    };
}
$calls = 0;
$price = cachedPrices(static function (string $sku) use (&$calls): int {
    $calls++;
    return $sku === 'sample' ? 0 : 30;
});
$first = $price('x');
$second = $price('x');
echo "$first $second $calls", PHP_EOL;
PHP,
        'return $source($sku);', 'return $cache[$sku] ??= $source($sku);',
        ['Original value preserved' => '$first === 30 && $second === 30', 'Repeated requests call source once' => '$calls === 1', 'Other keys have independent value' => '$price("sample") === 0', 'Zero is cached too' => '$price("sample") === 0 && $calls === 2'],
        $interface + ['Laravel cache' => 'https://laravel.com/docs/12.x/cache'],
        'PriceSource loads a price from storage. Cache wraps it. Metrics can wrap either Cache or PriceSource.',
        [
            ['Which composition measures every public quote request?', 'Metrics around Cache around PriceSource', 'Every public call enters Metrics before checking cache.', 'Cache around Metrics around PriceSource', 'Hits bypass the inner metrics layer.', 'PriceSource with no wrappers', 'It has no mechanism here for the new measurement.'],
            ['Which contract should a cache decorator implement?', 'The same pricing operation as its wrapped reader', 'Its callers should not need a special API.', 'Only a generic save operation', 'That does not satisfy the reader contract.', 'Any unrelated metrics interface', 'A decoration should still act as the wrapped service to callers.'],
            ['What needs attention when prices change?', 'Cache key scope, invalidation, and TTL', 'The wrapper can otherwise serve an old price.', 'Only the decorator class name', 'Naming does not remove stale values.', 'How many times the UI renders a label', 'That does not coordinate storage updates.'],
            ['Three reads hit one cold key, then hit the cached value twice. How many source calls should there be?', 'One', 'Only the first read misses the cache.', 'Three', 'That would bypass the cache.', 'Zero', 'The cold cache must obtain the value.'],
        ],
        ['Design a pair of decorators for public calls and storage reads.', 'Put the public counter outside the cache and storage timing inside it. Both wrappers preserve the same pricing interface. Document cache freshness policy and the meaning of each metric.'],
        ['Give a cold-then-warm test that proves both measurements are correctly placed.', 'Read one key three times, assert the same price, assert three public calls and one storage call, then invalidate the key and verify the next call reaches storage.'],
    ),
    '7-5' => $lab(
        'A factory centralizes construction of supported implementations. Selecting a factory and calling a constructed service are separate decisions.',
        'Resolve only known encoder choices and construct the selected encoder.',
        ['Factories create a fresh encoder through a callable.', 'The starter silently chooses the CSV factory whenever the type is unknown.', 'Reject unsupported values and call exactly one registered factory for a supported choice.'],
        'Starter returns csv encoder for pdf. Fixed returns unsupported.', 'A supported fallback must be deliberate; here the contract says reject.',
        <<<'PHP'
interface Encoder { public function name(): string; }
final class JsonEncoder implements Encoder { public function name(): string { return 'json encoder'; } }
final class CsvEncoder implements Encoder { public function name(): string { return 'csv encoder'; } }
function encoder(array $factories, string $kind): ?Encoder
{
    return ($factories[$kind] ?? $factories['csv'])();
}
$factories = [
    'json' => static fn (): Encoder => new JsonEncoder(),
    'csv' => static fn (): Encoder => new CsvEncoder(),
];
echo encoder($factories, 'pdf')?->name() ?? 'unsupported', PHP_EOL;
PHP,
        'return ($factories[$kind] ?? $factories[\'csv\'])();', 'return isset($factories[$kind]) ? $factories[$kind]() : null;',
        ['JSON delegates to correct factory' => 'encoder($factories, "json")?->name() === "json encoder"', 'CSV remains supported' => 'encoder($factories, "csv")?->name() === "csv encoder"', 'Unsupported PDF clearly rejected' => 'encoder($factories, "pdf") === null', 'Repeated creation yields distinct instances' => 'encoder($factories, "json") !== encoder($factories, "json")'],
        $container,
        'PrinterFactory selects registered pdf or text constructors by public identifier. Request: printer=diagram. No constructor is registered for diagram.',
        [
            ['Which behavior makes the failure clear?', 'Return the documented unsupported-printer error', 'The caller can correct the invalid choice.', 'Construct the text printer silently', 'That changes the requested output.', 'Invoke an unregistered constructor', 'There is no supported construction rule.'],
            ['Where should construction dependencies come from?', 'The registered factories or container composition', 'Consumers need a ready implementation under its interface.', 'Client-supplied implementation names', 'Public choices should map to owned registrations.', 'Inside every consumer’s render path', 'That distributes construction policy throughout the application.'],
            ['Why test that unrelated factories never ran?', 'Creating a service can allocate resources even if it is not later used', 'Targeted factory selection avoids unnecessary effects.', 'Every factory must always be run', 'Only the chosen implementation is needed.', 'Factory calls do not count as activity', 'Construction can be observable.'],
            ['A supported request selects pdf. How many registered factories should be invoked to create it?', 'One', 'The selected registration supplies the service.', 'Zero', 'It needs the selected constructor.', 'Every registered factory', 'The other implementations are unrelated.'],
        ],
        ['Design a supported-provider map whose implementations need different dependencies.', 'Map each public provider name to a factory that captures or receives its required services. Return the common interface. Reject unknown providers before invoking any constructor.'],
        ['Which test detects silent fallback for an unsupported provider?', 'Inject two recording factories, request an unknown key, and assert the documented failure and zero calls. Request a supported key and assert only its factory runs.'],
    ),
    '7-6' => $lab(
        'An application action coordinates one use case. HTTP and command-line entry points can parse different input formats and still call the same action.',
        'Keep the state change inside one action and validate its business limit for every caller.',
        ['Both entry points parse a quantity then call restock.', 'The starter allows nonpositive quantities, so the CLI can reduce stock through a restock operation.', 'Enforce positive units in the action. Every adapter shares the same outcome.'],
        'Starter reduces stock from 5 to 4. Fixed rejects the quantity and keeps 5.', 'Put the positive-unit check at the shared action boundary.',
        <<<'PHP'
function restock(int &$stock, int $units): bool
{
    $stock += $units;
    return true;
}
function restockWeb(int &$stock, array $input): bool { return restock($stock, $input['units']); }
function restockCli(int &$stock, int $units): bool { return restock($stock, $units); }
$stock = 5;
$accepted = restockCli($stock, -1);
echo ($accepted ? 'accepted' : 'rejected'), ': ', $stock, PHP_EOL;
PHP,
        '    $stock += $units;', "    if (\$units <= 0) { return false; }\n    \$stock += \$units;",
        ['CLI rejects negative input' => '!$accepted', 'Rejected action preserves state' => '$stock === 5', 'Web adapter shares zero guard' => '!restockWeb($stock, ["units" => 0])', 'Both entry points share successful update' => 'restockWeb($stock, ["units" => 2]) && restockCli($stock, 1) && $stock === 8'],
        $container + ['Laravel database transactions' => 'https://laravel.com/docs/12.x/database#database-transactions'],
        'createShipment is called from HTTP and a retrying queue worker. Both must enforce destination availability and persist the shipment with an operation identity.',
        [
            ['Where should the availability rule be shared?', 'In the use case or domain policy executed by both adapters', 'Entry points can differ while the business rule stays common.', 'Only in HTTP form rendering', 'The worker can bypass that UI.', 'Only in the queue name', 'Routing work does not enforce destination availability.'],
            ['What should a queue message supply to the action?', 'Validated command data and explicit trusted context required for authorization', 'The shared action cannot assume an HTTP session exists.', 'The original HTTP controller itself', 'The work should depend on application inputs.', 'A database password inside the command payload', 'Credentials belong to runtime configuration.'],
            ['What protects retries for the same logical shipment?', 'A stable operation identity and a defined transaction boundary', 'The use case can detect and replay a prior operation safely.', 'A unique request ID regenerated on each attempt', 'That does not identify retries of the same operation.', 'Duplicating the shipment in each adapter', 'That increases divergence and effects.'],
            ['Both entry points call the same action, and the destination is unavailable. What should happen?', 'Both fail the domain rule before committing a shipment', 'They share the same invariant even if response formatting differs.', 'HTTP fails and the worker always commits', 'That would bypass the shared rule.', 'Both should invent a destination', 'The use case was told what destination to check.'],
        ],
        ['Divide responsibilities between the HTTP handler, worker, and application action.', 'Have adapters validate transport shape and supply trusted context. The action authorizes, applies domain rules, and persists within the transaction boundary. Each adapter translates the domain outcome to its own response.'],
        ['Which integration test detects an adapter bypass?', 'Run both entry points against an unavailable destination, assert the same rejection semantics, and verify no shipment or external dispatch was committed.'],
    ),
    '7-7' => $review(
        'A domain event announces a fact that occurred. A job assigns work to a handler. Giving each a clear role helps decide who owns retries and what has already committed.',
        'Separate the committed order fact from invoice generation work.',
        "Draft: send GenerateInvoice as if it were a fact before order commit.\nListeners: reporting wants to know an order exists; finance wants an invoice file.\nThe hardest incident to recover: an order commits but the invoice job is lost.",
        ['OrderPlaced describes a committed order and can have several interested consumers.', 'GenerateInvoice is dedicated work with its own retry policy and stable operation identity.', 'Use a durable after-commit publication strategy where work must not be lost. Enforce order invariants synchronously before recording the fact.'],
        'OrderPlaced is emitted for a committed order. One invoice generation job is coordinated per logical invoice.',
        'Ask whether the message describes something that already happened or tells a handler what to do.',
        'Write the order and a durable publication record together. Relay OrderPlaced after commit. Use GenerateInvoice with an order and invoice identity, and make completion and failure observable.',
        ['Roll back the order and verify no subscriber observes an OrderPlaced fact.', 'Interrupt a committed publication and verify the relay later dispatches it.', 'Run the invoice job twice and verify one invoice outcome.'],
        $events + $queues,
        'A return becomes accepted in the database. Analytics must observe acceptance, and a worker must generate a shipping label.',
        [
            ['Which message describes the committed fact?', 'ReturnAccepted', 'The past-tense event reports what happened.', 'GenerateLabel', 'That asks a handler to do work.', 'RetryWorker', 'That describes a control action.'],
            ['Which message should the label worker own?', 'GenerateLabel with a stable return or label identity', 'The work item can retry against a known operation.', 'ReturnAccepted only, without identifying which label to create', 'The worker needs a clear task and input.', 'An unrecorded note in worker memory', 'That can disappear on restart.'],
            ['When should a consumer see the accepted-return fact?', 'After the associated state commits', 'Consumers should be able to observe the authoritative record.', 'Before validation and storage', 'The return might never be accepted.', 'Only when analytics requests it manually', 'That does not deliver the documented fact.'],
            ['An accepted return rolls back. How many committed facts should be delivered for that attempt?', 'Zero', 'The event describes committed state.', 'One', 'The attempt did not become a fact.', 'One per registered listener', 'There is no valid event for this attempt.'],
        ],
        ['Design the handoff when the application must guarantee eventual label work after acceptance.', 'Write a durable outbox record in the acceptance transaction. Relay the committed fact and coordinate an idempotent label job. Track retry failures and enforce the core acceptance rules before commit.'],
        ['Give the recovery and duplicate-delivery tests.', 'Simulate a process exit after commit before external dispatch and verify eventual work. Then replay the delivery and assert the same logical label is used.'],
        label: 'Separate the fact and the work item',
    ),
];
