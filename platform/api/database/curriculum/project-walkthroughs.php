<?php

// Lesson indices refer to the ordered references in project-specs.php.
return [
    'project-0' => [
        'overview' => 'Build a booking system that reserves limited capacity, holds it for a predictable time, and handles a payment that arrives after the hold expires.',
        'architecture' => 'Client → booking API → session, hold and booking tables. The booking transaction serializes changes for one session. An expiry worker releases timed-out holds. The authenticated payment inbox records provider events and routes late success to compensation.',
        'decisions' => ['Use the session as the capacity coordination boundary.', 'Give expiry and confirmation guarded transitions so each hold reaches exactly one terminal outcome.', 'Handle late provider success with an auditable refund rather than issuing an extra seat.'],
        'milestones' => [
            'capacity' => ['Model capacity and holds', [
                'schema' => ['Model a session and its holds', 'Write the schema, hold expiry rule, and capacity invariant.', 'Load a session with one seat and demonstrate that expired holds consume zero capacity.', [0, 1]],
                'reserve' => ['Implement the reserve endpoint', 'Validate ownership and claim capacity inside one transaction.', 'Race two callers for the final seat and assert that only one hold is active.', [1, 2]],
            ]],
            'confirmation' => ['Confirm, expire, and compensate', [
                'expiry' => ['Implement expiry and confirmation', 'Guard transitions from active to expired or confirmed.', 'Run both transitions concurrently and check that capacity changes once.', [2, 3]],
                'late-payment' => ['Handle payment after hold expiry', 'Record the provider event and place a compensation request.', 'Replay the late event twice and verify one refund request and zero new bookings.', [3, 4]],
            ]],
        ],
    ],
    'project-1' => [
        'overview' => 'Build a multi-tenant CSV import that a learner can resume after a worker restart and inspect down to the invalid row.',
        'architecture' => 'Upload API → private file store and import-run record → chunk workers → staging rows and tenant-owned domain records. Each chunk commits effects and its checkpoint together. A status endpoint reports committed, rejected and pending rows.',
        'decisions' => ['Scope import runs, files, and record identity to the owning tenant.', 'Reject invalid rows with line-level reasons and preserve valid rows.', 'Choose bounded chunk sizes based on measured memory and transaction duration.'],
        'milestones' => [
            'intake' => ['Accept and validate an import', [
                'upload' => ['Create the upload and status contract', 'Persist tenant ownership, file identity, and status.', 'Verify that a second tenant cannot access the import status or file.', [0, 1]],
                'parse' => ['Parse rows with bounded memory', 'Stream the file and record row-level validation failures.', 'Use the 10,000-row fixture and report the two invalid row numbers.', [1, 2]],
            ]],
            'application' => ['Apply chunks and resume', [
                'chunk' => ['Commit rows with a checkpoint', 'Write tenant-scoped records and update each chunk checkpoint transactionally.', 'Replay a chunk containing repeated identities and compare final record counts.', [2, 3]],
                'resume' => ['Rehearse worker restart', 'Restart after the first committed chunk and resume from persisted state.', 'Compare final records and the import report with an uninterrupted run.', [3, 4]],
            ]],
        ],
    ],
    'project-2' => [
        'overview' => 'Build a sandbox wallet and payment service. A user can check an available balance, initiate a withdrawal, and follow it until it posts or the hold is released. A fake payment provider makes failures repeatable.',
        'architecture' => 'Client → REST API → authorization → wallet and payment service. MySQL or MariaDB holds the ledger, withdrawal, hold, and outbox tables. Workers submit payouts using the same provider identity on every safe retry. Verified provider callbacks and reconciliation can settle an unknown outcome.',
        'decisions' => ['Store EGP as integer piastres. Posted balance comes from ledger entries, and available balance subtracts active holds.', 'Coordinate the funds check and reservation in one database transaction. Lock wallet rows in a stable order when an operation touches multiple accounts.', 'Commit the withdrawal and outbox row together. Keep network calls outside that transaction and make each consumer idempotent.', 'Treat a lost response as unknown. Retain the hold until verified provider evidence resolves the operation.'],
        'milestones' => [
            'ledger' => ['Build the wallet ledger', [
                'balance-model' => ['Define the ledger and available balance', 'Create account, entry, operation, and hold tables using integer piastres. Write the balance query.', 'Seed 100,000 piastres and verify that a hold for 80,000 leaves 20,000 available.', [2, 3]],
                'reserve-funds' => ['Serialize competing withdrawals', 'Lock the wallet row, check spendable funds, and reserve the amount in one transaction.', 'Run two independent sessions for 800 and 700 EGP against 1,000 EGP. Assert one accepted hold and a nonnegative available balance.', [2, 3]],
            ]],
            'provider' => ['Send and track a withdrawal', [
                'operation-key' => ['Make submission idempotent', 'Store one operation per account and request key, with a fingerprint of the requested amount, currency, and destination.', 'Replay the same request and assert the same operation ID. Change the amount under the same key and assert a conflict.', [0, 1]],
                'fake-provider' => ['Exercise success, decline, and timeout', 'Write a fake provider with success, declined, temporary failure, and success followed by response loss modes.', 'Verify that a confirmed decline releases the hold and an ambiguous timeout leaves it reserved.', [0, 3]],
                'outbox' => ['Deliver provider requests through an outbox', 'Persist the operation and outbox row atomically. Dispatch with a stable provider identity and bounded retries.', 'Stop the worker after provider acceptance. Restart it and prove that one provider operation remains.', [1, 4]],
            ]],
            'recovery' => ['Reconcile and verify', [
                'reconcile' => ['Resolve an unknown withdrawal', 'Fetch the provider result by the original operation identity. Apply callbacks only when their transition is valid.', 'Deliver duplicate and out-of-order events. Assert one final ledger posting or one release.', [0, 4]],
                'review' => ['Record operational evidence', 'Capture state transitions, available balance, final ledger totals, and an alert for stale unknown withdrawals.', 'Demonstrate balanced postings, one provider operation, and an actionable operator procedure.', [2, 4]],
            ]],
        ],
    ],
    'delivery' => [
        'overview' => 'Build a delivery workflow that promotes the same tested artifact to staging and production and can revert to a previously healthy version.',
        'architecture' => 'Source commit → CI build and tests → OCI registry → staging health checks → protected production promotion. The registry digest is the release identity. Health checks and a deployment record drive rollback.',
        'decisions' => ['Build once and promote by immutable digest.', 'Grant publication credentials only to trusted deployment jobs.', 'Choose a schema compatibility window that allows the previous application version to run after a rollback.'],
        'milestones' => [
            'build' => ['Build and identify the artifact', [
                'digest' => ['Build and test an immutable image', 'Produce an image digest and record the commit and test results bound to it.', 'Verify that the deployment reads the digest from the build output.', [0, 1]],
                'trust' => ['Separate build and deployment permissions', 'Limit publishing and promotion to protected jobs with short-lived credentials.', 'Run a fork-style job with mock permissions and verify it cannot publish.', [1, 2]],
            ]],
            'release' => ['Promote and roll back', [
                'stage' => ['Gate promotion on staging health', 'Deploy the digest to staging and check the health endpoint and a minimal user flow.', 'Inject a failed health check and verify that production is untouched.', [2, 3]],
                'rollback' => ['Restore a previous healthy digest', 'Record the previous artifact and rehearse redeployment with a compatible database.', 'Compare the running digest and health evidence before and after rollback.', [3, 4]],
            ]],
        ],
    ],
    'redis-incident' => [
        'overview' => 'Run a notification queue under a slow provider and finite Redis memory. Find the bottleneck, contain it, and recover without repeating accepted notifications.',
        'architecture' => 'API records notification intent in the database → queue publisher admits work to Redis → bounded worker pool calls the fake provider. Database operation identity and provider acknowledgement anchor replay. Metrics track queue age and provider latency.',
        'decisions' => ['Keep durable notification intent outside the broker.', 'Set concurrency, retry budgets, and queue admission using measured provider capacity.', 'Alert on oldest-job age alongside queue size and provider latency.'],
        'milestones' => [
            'baseline' => ['Build and measure the queue', [
                'notification' => ['Persist intent and run a worker', 'Create tenant-scoped notification identity and an idempotent delivery job.', 'Replay one job and verify that it cannot create a second accepted notification.', [0, 2]],
                'measure' => ['Measure queue and provider limits', 'Collect queue age, size, processing rate, and provider latency.', 'Run the slow-provider fixture and show which metric first signals saturation.', [1, 2]],
            ]],
            'incident' => ['Contain overload and recover', [
                'backpressure' => ['Bound retries and admitted work', 'Enforce worker concurrency, bounded retries, and explicit admission limits.', 'Sustain the overload fixture and show bounded worker concurrency and eventual decline in oldest-job age.', [0, 1, 3]],
                'recovery' => ['Recover and inspect delivery evidence', 'Restore provider capacity and reconcile pending durable intents.', 'Verify accepted delivery count against distinct operation identities.', [2, 3]],
            ]],
        ],
    ],
    'secure-api' => [
        'overview' => 'Build an API where two tenants may use the same local resource number. Ensure requests and queued exports remain scoped to current membership.',
        'architecture' => 'Authenticated client → tenant membership guard → scoped resource service → tenant-keyed tables. Export requests record actor and tenant. The worker checks current authorization before reading and publishing an export.',
        'decisions' => ['Use the authenticated membership and route tenant as the authorization context.', 'Apply the same tenant constraint to resource lookup, writes, and exports.', 'Recheck permissions during job execution and download so a revoked membership cannot reuse a previously allowed action.'],
        'milestones' => [
            'boundary' => ['Model the tenant boundary', [
                'membership' => ['Create membership and scoped resources', 'Define tenant, membership, role and resource constraints.', 'Seed two tenants with equal local identifiers and verify both can be addressed independently.', [0, 1]],
                'authorization' => ['Authorize reads and writes', 'Apply a tenant policy to routes and resolve resources inside the authorized tenant.', 'Use fixture accounts to verify same-tenant success and cross-tenant denial.', [1, 2]],
            ]],
            'exports' => ['Protect queued work and exports', [
                'worker' => ['Recheck permission in the export worker', 'Persist the initiating actor and tenant, then authorize before job execution.', 'Revoke membership between enqueue and execution and verify no export is produced.', [2, 3]],
                'review' => ['Verify delivery and audit evidence', 'Authorize file access and record actor, tenant, operation, and outcome in logs.', 'Exercise approved and rejected access paths and check audit records for each.', [3, 4]],
            ]],
        ],
    ],
    'transactional-database' => [
        'overview' => 'Build a checkout that protects the last item and the last coupon use while preserving the price agreed when the order was created.',
        'architecture' => 'Checkout API → cart and price lookup → transaction for order snapshot, stock reservation, and coupon reservation. A payment callback and an expiry worker compete through guarded order transitions.',
        'decisions' => ['Snapshot the agreed prices and rounding policy on the order.', 'Use one transaction for stock and coupon claims and acquire resource locks in a consistent order.', 'Treat payment arriving after expiry as a separate recovery case.'],
        'milestones' => [
            'model' => ['Capture price and reservation rules', [
                'price-snapshot' => ['Store the agreed order amounts', 'Record currency, unit prices, discounts, and rounding with order lines.', 'Change the catalog price and prove that the existing order total stays fixed.', [0, 1]],
                'guard-stock' => ['Claim stock and coupon atomically', 'Create both reservations under one transactional boundary.', 'Run two sessions for the last unit and coupon. Assert one winner, then force a rollback and check both counters.', [1, 2, 3]],
            ]],
            'close' => ['Settle the checkout safely', [
                'expiry-race' => ['Coordinate expiry and payment success', 'Add guarded terminal transitions and write the compensation policy.', 'Deliver success after expiry and confirm that stock is not restored twice and recovery is recorded.', [2, 3]],
                'evidence' => ['Verify the concurrency assumptions', 'Record the database engine, isolation level, and SQL used for reservation.', 'Repeat the deterministic concurrency checks from separate database connections.', [3, 4]],
            ]],
        ],
    ],
];
