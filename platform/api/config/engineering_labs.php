<?php

return [
    'sql-plans' => [
        'version' => 1, 'title' => 'SQL plan comparison', 'lesson' => '5-1',
        'context' => 'SQLite 3.49.2 • 10000 orders, tenant 7, paid, January 15 onward, five newest by date and id.',
        'rubric' => 'Compare scan, tenant index and covering index. Explain sort work and write cost, then specify a result-equivalence check.',
    ],
    'inventory' => [
        'version' => 1, 'title' => 'Stock race review', 'lesson' => '31-2',
        'context' => 'Two simultaneous buyers and one unit. An order insert can fail and the client can retry.',
        'rubric' => 'Show the interleaving, conditional write, rollback and duplicate request test.',
    ],
    'shortener' => [
        'version' => 1, 'title' => 'URL shortener', 'lesson' => '27-2',
        'context' => 'Ten million redirects per day, fivefold peak, one key receives 60 percent of requests.',
        'rubric' => 'Calculate peak and hot-key traffic, choose ID generation, bound revocation delay and handle collisions.',
    ],
    'analytics' => [
        'version' => 1, 'title' => 'Revenue pipeline', 'lesson' => 'warehouse:gold',
        'context' => 'Order 42 has three copies of the same USD 100 payment and one USD 20 refund. A crash precedes checkpointing.',
        'rubric' => 'Trace receipts, accepted identities and USD totals. Show replay and reconciliation.',
    ],
    'limiter' => [
        'version' => 1, 'title' => 'Rate limiter', 'lesson' => '4-4',
        'context' => 'Three nodes share a 100-write tenant limit each minute. Shared counters fail for 30 seconds.',
        'rubric' => 'Choose an atomic counter and failure policy. Test concurrent traffic, clock boundaries and tenant fairness.',
    ],
    'scheduler' => [
        'version' => 1, 'title' => 'Job scheduler', 'lesson' => '17-1',
        'context' => 'A worker pauses beyond its 20-second lease and later attempts to commit after its successor.',
        'rubric' => 'Show a rejecting destination, fencing tokens and occurrence deduplication. Verify a stale writer cannot commit.',
    ],
    'booking' => [
        'version' => 1, 'title' => 'Booking', 'lesson' => '39-0',
        'context' => 'Two customers request the final seat. Payment arrives after the original hold expires.',
        'rubric' => 'State the capacity invariant, atomic claim and expiry rules, late-charge compensation and race tests.',
    ],
    'notifications' => [
        'version' => 1, 'title' => 'Notification platform', 'lesson' => '50-3',
        'context' => 'Send 200000 messages in ten minutes. One provider acknowledges delivery then loses the response.',
        'rubric' => 'Estimate throughput, distinguish consent and delivery, design retries and a dead-letter replay policy.',
    ],
    'bulk-data' => [
        'version' => 1, 'title' => 'Import and export', 'lesson' => '52-1',
        'context' => 'Import a million quoted CSV rows. A worker stops after committing a chunk and before acknowledgement.',
        'rubric' => 'Bound memory, stage writes, protect replay identities and define when a new version is visible.',
    ],
    'tenancy' => [
        'version' => 1, 'title' => 'Multi-tenant ERP', 'lesson' => '48-0',
        'context' => 'Two tenants both have invoice 42. The operator loses access while an export is queued.',
        'rubric' => 'Specify composite keys, reauthorization at execution, isolated artifacts and an audit trail.',
    ],
    'wallet' => [
        'version' => 1, 'title' => 'Wallet ledger', 'lesson' => '41-2',
        'context' => 'Two transfers of 80 compete against a balance of 100. A retry arrives with the same request identifier.',
        'rubric' => 'Preserve balanced postings and nonnegative available funds. Show serialization, reversals and reconciliation.',
    ],
    'search' => [
        'version' => 1, 'title' => 'Search service', 'lesson' => '51-3',
        'context' => 'A delayed update arrives after deletion while a replacement index is building.',
        'rubric' => 'Guard by event version, propagate tombstones, reapply tenant filters and test a cutover with concurrent changes.',
    ],
    'review-reference' => [
        'version' => 1, 'title' => 'Review · A corrupted export', 'lesson' => '0-5',
        'context' => 'A transform doubles every amount. A second loop writes the transformed amounts to a file. Predict the file and final array and propose a one-line fix.',
        'code' => <<<'PHP'
$amounts = [1, 2, 3];
foreach ($amounts as &$amount) {
    $amount *= 2;
}
foreach ($amounts as $amount) {
    echo $amount, PHP_EOL;
}
PHP,
        'rubric' => 'Trace each write through the surviving reference. Prove the fix with unequal final values and check that the last array element still exists.',
        'review' => 'The first loop leaves [2, 4, 6] with $amount bound to the last element. The next loop assigns 2 and then 4 through that binding. By iteration three the last slot already contains 4. The file contains 2, 4, 4 on separate lines and the array ends as [2, 4, 4].',
        'fix' => 'unset($amount); // immediately after the first loop',
        'verification' => 'Unsetting the local alias preserves the element. Assert the file ends with 6 and the array is exactly [2, 4, 6]. A fixture with equal final values would mask the defect. For small data a pure array_map avoids the alias at the cost of a new array.',
        'source' => 'https://www.php.net/manual/en/control-structures.foreach.php',
    ],
    'review-count' => [
        'version' => 1, 'title' => 'Review · Queries inside a resource', 'lesson' => '5-0',
        'context' => 'A Laravel 12 endpoint must list 50 account orders with their line counts. No line attributes are shown. Assume a simple hasMany relation and no other eager loads. How many statements run?',
        'code' => <<<'PHP'
$orders = $account->orders()->with('lines')
    ->orderBy('id')->limit(50)->get();
return $orders->map(fn ($o) => [
    'id' => $o->id,
    'count' => $o->lines()->count(),
]);
PHP,
        'rubric' => 'Account for parent, eager load and explicit count queries. Preserve account scoping, zero counts and stable ordering. Compare database work and memory.',
        'review' => 'With 50 orders the endpoint issues 52 queries. The relationship method creates a builder even though the collection is loaded. Counting the property would reduce this to two queries but still hydrate every line. A projected count keeps the aggregation in SQL.',
        'fix' => <<<'PHP'
return $account->orders()->withCount('lines')
    ->orderBy('id')->limit(50)->get()
    ->map(fn ($o) => ['id' => $o->id, 'count' => $o->lines_count]);
PHP,
        'verification' => 'Record statements during retrieval and transformation for pages of one and fifty orders. Expect one statement for this block. Assert an empty order returns zero and another account is absent. Inspect the plan for an index on the line foreign key. One round trip can still conceal an expensive repeated scan.',
        'source' => 'https://laravel.com/docs/12.x/eloquent-relationships#counting-related-models',
    ],
    'review-commit' => [
        'version' => 1, 'title' => 'Review · Shipping before commit', 'lesson' => '14-4',
        'context' => 'A separate queue worker can start immediately. The connection does not defer dispatch. The audit insert can fail. Identify two different times a shipping request can go missing or become invalid.',
        'code' => <<<'PHP'
DB::transaction(function () use ($data) {
    $order = Order::create($data);
    ShipOrder::dispatch($order->id);
    AuditRow::record($order);
});
PHP,
        'rubric' => 'Distinguish visibility, rollback and a crash after commit. Specify the delivery guarantee and how a retry identifies the original shipment.',
        'review' => 'The worker may read before the transaction commits, or receive a job for a rolled-back order. Deferring dispatch until the outer transaction commits handles these cases. It cannot make a broker write atomic with the database commit.',
        'fix' => 'ShipOrder::dispatch($order->id)->afterCommit();',
        'verification' => 'Use a separate connection and a real commit boundary. Force the audit insert to fail and assert no job. Then commit and assert the worker can load the order. For required delivery, persist an outbox row in the order transaction, restart a stopped relay and deliberately replay the same shipment key. Verify one external shipment with provider-side deduplication.',
        'source' => 'https://laravel.com/docs/12.x/queues#jobs-and-database-transactions',
    ],
    'review-balance' => [
        'version' => 1, 'title' => 'Review · A balance jumps ahead', 'lesson' => 'sql-analytics:window-frames',
        'context' => 'MySQL 8.4 ledger rows 11 and 12 for one account share a timestamp and contain +10 and +20. Row 13 follows with −5. The product needs the balance after each posting in ID order within a timestamp.',
        'code' => <<<'SQL'
SELECT id, SUM(delta) OVER (
  PARTITION BY account_id ORDER BY posted_at
) AS balance
FROM ledger ORDER BY account_id, posted_at, id;
SQL,
        'rubric' => 'Calculate both sequences. Separate peer membership, the window order and final presentation. State the assumption behind the ID tie breaker.',
        'review' => 'With ORDER BY, the default frame for this aggregate includes peers through the current ordering value. Both first rows therefore show 30 and the third shows 25. The outer sort cannot change the already computed balances.',
        'fix' => <<<'SQL'
SELECT id, SUM(delta) OVER (
  PARTITION BY account_id ORDER BY posted_at, id
  ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW
) AS balance
FROM ledger ORDER BY account_id, posted_at, id;
SQL,
        'verification' => 'Expect 10, 30, 25. Insert in reverse physical order and add a second account with the same timestamp. Verify partition independence and stable results. ROWS alone does not resolve ties. If IDs do not encode the agreed posting order, use a per-account ledger sequence.',
        'source' => 'https://dev.mysql.com/doc/refman/8.4/en/window-functions-frames.html',
    ],
];
