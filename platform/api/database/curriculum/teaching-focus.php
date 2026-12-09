<?php

return [
    '0-3' => [
        'presentation' => 'code',
        'opening' => ['title' => 'Two keys, one array entry', 'language' => 'php',
            'code' => <<<'PHP'
                <?php
                $map = [42 => 'integer', '42' => 'text', '042' => 'external ID'];
                echo count($map), PHP_EOL;
                echo $map[42], PHP_EOL;
                PHP,
            'expected' => "2\ntext", 'walkthrough' => 'PHP stores 42 and the string "42" under the same integer key. The string "042" keeps its original spelling as a separate key.'],
        'answer' => 'A PHP array is an ordered map with integer and string keys. PHP converts a decimal integer string such as "42" to an integer key, so later writes to 42 and "42" overwrite the same entry. Give different identifier types explicit namespaces when the domain needs them to stay distinct.',
        'followUps' => [['What would you test in an importer?', 'Put numeric 42, text "42", and the external ID "042" in the same fixture. Assert the exact number of records and their identities.']],
        'references' => [['title' => 'PHP array key conversions', 'url' => 'https://www.php.net/manual/en/language.types.array.php']],
    ],
    '0-6' => [
        'presentation' => 'code',
        'opening' => ['title' => 'Assignment shares the same object', 'language' => 'php',
            'code' => <<<'PHP'
                <?php
                $settings = (object) ['currency' => 'EGP'];
                $preview = $settings;
                $preview->currency = 'USD';
                echo $settings->currency;
                PHP,
            'expected' => 'USD', 'walkthrough' => 'Both variables refer to the same object. Changing the property through either variable changes the shared object.'],
        'answer' => 'PHP object assignment copies the object identifier. Both variables can mutate the same instance. Use a clone for independent top-level properties and decide explicitly how nested mutable objects should be copied.',
        'followUps' => [['Does cloning protect nested objects?', 'PHP performs a shallow copy by default. Test a nested mutation and use an explicit clone policy or immutable values where the nested state must be independent.']],
        'references' => [['title' => 'PHP object cloning', 'url' => 'https://www.php.net/manual/en/language.oop5.cloning.php']],
    ],
    '5-2' => [
        'presentation' => 'deep',
        'sections' => [
            ['title' => 'An invalidation race', 'text' => 'A reader misses the cache and fetches the old price. A writer commits the new price and invalidates the key. The reader then fills the empty cache with the old value. Invalidation after commit keeps rollback behavior correct, but this interleaving can still resurrect stale data.'],
            ['title' => 'Choose a freshness guarantee', 'text' => 'A short TTL can bound the lifetime of one stale entry. If a feature requires stronger freshness, consider versioned cache keys using an authoritative version, or read the authoritative store for the decision. An outbox can make invalidation retryable after a crash, and consumers still need a freshness rule when messages arrive late.'],
        ],
        'example' => ['title' => 'Read-fill competes with invalidation', 'language' => 'text',
            'code' => "Reader: cache MISS → read store version 17\nWriter: commit version 18 → invalidate cache\nReader: fill with version 17",
            'expected' => 'A later cache hit can read version 17 until expiration or another invalidation.',
            'walkthrough' => 'Control the ordering with two requests. Record both the authoritative version and the version served from the cache.'],
        'answer' => 'Use the database as the authority. In cache-aside, reads fill missing keys and successful writes invalidate affected keys after commit. Decide how much staleness is acceptable and check whether a slow reader can refill an old value.',
        'followUps' => [['When would you bypass cache?', 'Read the authoritative store for an operation whose invariant depends on current price or ownership.'], ['How would you prove the race?', 'Use barriers to pause a reader between its database fetch and cache fill, then commit and invalidate from a second writer.']],
    ],
    '5-5' => [
        'presentation' => 'deep',
        'sections' => [
            ['title' => 'Visibility and write coordination', 'text' => 'A consistent snapshot is useful for a report that runs multiple reads. A snapshot alone does not make a read-then-write business guard safe. For a wallet operation, choose an atomic conditional write or a lock covering the funds check and reservation.'],
            ['title' => 'A reproducible isolation test', 'text' => 'Use two independent PostgreSQL connections. A reads inside its transaction. B changes and commits the row. A reads again. Repeat under Read Committed and Repeatable Read with fresh fixtures, and record which statement establishes the snapshot.'],
        ],
        'example' => ['title' => 'Make the snapshot difference observable', 'language' => 'sql',
            'code' => "A: BEGIN ISOLATION LEVEL REPEATABLE READ;\nA: SELECT total FROM reports WHERE id = 1; -- 10\nB: UPDATE reports SET total = 25 WHERE id = 1; -- committed\nA: SELECT total FROM reports WHERE id = 1; -- 10\nA: COMMIT;",
            'expected' => 'A observes 10 twice at Repeatable Read. At Read Committed the second ordinary SELECT can observe 25.',
            'walkthrough' => 'Assume B uses its own connection with autocommit and the row initially stores 10. Execute each line in order.'],
        'answer' => 'Isolation controls what a transaction can observe when other transactions run. In PostgreSQL, Read Committed takes a fresh snapshot for each ordinary SELECT. Repeatable Read keeps a stable snapshot, which helps multi-query reports. A business write may still need a specific coordination strategy.',
        'followUps' => [['How would you handle a serialization failure?', 'Repeat the eligible transaction from the beginning with a bounded retry policy and keep external side effects outside the replayable work.']],
        'references' => [['title' => 'PostgreSQL transaction isolation', 'url' => 'https://www.postgresql.org/docs/18/transaction-iso.html']],
    ],
    '6-1' => [
        'presentation' => 'deep',
        'visuals' => ['wallet-race'],
        'sections' => [
            ['title' => 'Find the exact race', 'text' => 'Both requests read the same available balance. If each reserves its amount without rechecking at the write boundary, both withdrawals can go through. With 1,000 EGP available, 800 and 700 EGP then overspend by 500 EGP.'],
            ['title' => 'Pick the database guard', 'text' => 'Use a conditional UPDATE for a single guarded balance change and treat the affected-row count as part of the contract. When several related changes depend on the read, lock the balance row inside the transaction and commit the hold and withdrawal operation together. Keep provider calls outside the lock.'],
        ],
        'example' => ['title' => 'Claim available funds in one statement', 'language' => 'sql',
            'code' => "UPDATE wallet_balances\nSET available_minor = available_minor - 80000\nWHERE wallet_id = 11 AND available_minor >= 80000;",
            'expected' => 'With 100,000 piastres initially available, this request can reserve 80,000. A subsequent attempted reservation of 70,000 affects zero rows.',
            'walkthrough' => 'Row count zero means the guard did not match. Record the operation, the hold and any outbox event in the same transaction as a successful reservation.'],
        'answer' => 'I would enforce the available-funds invariant at the authoritative write, with an atomic guarded update or a locking read and reservation in one database transaction. Then I would verify two competing connections produce at most one winning withdrawal.',
        'followUps' => [['What does the losing caller see?', 'It gets a durable rejection with the original operation identity. If A won, 200 EGP remains. If B won, 300 EGP remains.'], ['Which claim would this test miss with one connection?', 'It would never establish that two independent transactions tried to reserve against the same initial funds.']],
        'references' => [['title' => 'InnoDB locking reads', 'url' => 'https://dev.mysql.com/doc/refman/8.4/en/innodb-locking-reads.html']],
    ],
    '6-2' => [
        'presentation' => 'deep', 'visuals' => ['wallet-states', 'wallet-architecture'],
        'sections' => [
            ['title' => 'Timeouts create an evidence gap', 'text' => 'A connection can time out before a request reaches the provider, while the provider processes it, or after the provider commits and loses its response. The local state should represent uncertainty until you get reliable evidence.'],
            ['title' => 'Reconcile before releasing funds', 'text' => 'Keep the original operation identity and reservation. Use an authenticated callback, provider status lookup, or settlement statement to resolve the unknown state. Apply each valid terminal transition once. Escalate stale unknown withdrawals with the original reference and an audit trail.'],
        ],
        'example' => ['title' => 'One withdrawal, two messages, one posting', 'language' => 'text',
            'code' => "withdrawal W42 → PROCESSING\nprovider ref P42 → PAID, response lost\nW42 → UNKNOWN, hold retained\nverified PAID event → COMPLETED\nduplicate PAID event → COMPLETED",
            'expected' => 'One ledger posting consumes the hold. Replaying the event leaves the ledger and status unchanged.',
            'walkthrough' => 'The local timeout only changes the confidence in the outcome. Provider evidence drives the terminal state.'],
        'answer' => 'A timeout means the response is unknown. Keep the original operation and funds reservation, reconcile against reliable provider evidence, and apply each terminal transition once.',
        'followUps' => [['What would you alert on?', 'Track how long withdrawals remain unknown and surface the original provider references for reconciliation.'], ['Can you send the withdrawal again?', 'Follow the provider’s idempotency contract and reuse its original operation identity when retry is allowed.']],
    ],
    '6-6' => [
        'presentation' => 'deep',
        'sections' => [['title' => 'Use a durable operation identity', 'text' => 'Scope the key to the actor and operation. Persist the request fingerprint with the stored result. On a compatible replay return the original operation. A repeated key for different effect-defining parameters is a conflict. In-flight operations can return their current status.']],
        'example' => ['title' => 'Separate replay from conflicting reuse', 'language' => 'text',
            'code' => "Wallet 11, key X, 70,000 → operation W1\nWallet 11, key X, 70,000 → W1\nWallet 11, key X, 60,000 → conflict\nWallet 12, key X, 70,000 → operation W2",
            'expected' => 'Two distinct operations, plus one successful replay and one conflict.',
            'walkthrough' => 'Persist the unique actor-operation-key tuple and the effect fingerprint before returning the client result.'],
        'answer' => 'Make the logical operation durable at the first accepted request. Scope the idempotency key to the authorized caller and operation, compare a canonical fingerprint, and return the existing identity for matching retries.',
        'followUps' => [['What if requests arrive simultaneously?', 'Put a unique constraint on the key scope and resolve a losing insert by reading the stored operation and comparing the fingerprint.']],
    ],
    '14-4' => [
        'presentation' => 'deep',
        'sections' => [['title' => 'Follow both failure windows', 'text' => 'Dispatching before commit can let a worker see missing data. Deferring dispatch until after commit solves the visibility problem, but a process can exit between commit and publication. Persist an outbox row in the same transaction when a committed event must be recoverable.']],
        'example' => ['title' => 'Laravel waits for the commit', 'language' => 'php',
            'code' => <<<'PHP'
                DB::transaction(function () use ($attributes) {
                    $report = Report::create($attributes);
                    GenerateReport::dispatch($report->id)->afterCommit();
                });
                PHP,
            'expected' => 'Laravel dispatches the report job after a successful commit. A rollback discards the pending dispatch.',
            'walkthrough' => 'Use a queue configuration and integration test that exercise the actual commit boundary. Simulate a process exit after commit when testing an outbox.'],
        'answer' => 'Defer any job that depends on transactional writes until the transaction commits. Use a transactional outbox when delivery intent must survive a crash after the commit and make the consuming effect safe to retry.',
        'followUps' => [['Which test distinguishes the two approaches?', 'Stop the process immediately after commit. An outbox leaves a discoverable row. An in-process callback may never run.']],
        'references' => [['title' => 'Laravel queue jobs and database transactions', 'url' => 'https://laravel.com/docs/12.x/queues#jobs-and-database-transactions'], ['title' => 'AWS transactional outbox', 'url' => 'https://docs.aws.amazon.com/prescriptive-guidance/latest/cloud-design-patterns/transactional-outbox.html']],
    ],
];
