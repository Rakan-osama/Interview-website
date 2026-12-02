<?php

$lab = require __DIR__.'/support/design-lab.php';
$review = require __DIR__.'/support/artifact-exercise.php';

return [
    '8-0' => $review(
        'Horizontal scaling adds interchangeable application instances. Requests can reach different instances, so the state a later request depends on needs a shared home.',
        'Make the cart and invoice download survive routing to a different application instance.',
        "Server A accepts sign-in and writes a cart session to a local file.\nServer B receives the next cart request and finds no session.\nA separate worker stores invoice.pdf on its own local disk.\nDatabase CPU: 30%. Application CPU: 92%.",
        ['The load balancer is exposing a dependency on instance-local state.', 'Use the same configured session store across instances and durable object storage for invoice files.', 'Retest requests that deliberately change instances. Measure the database and shared stores during the load ramp so adding workers does not move overload downstream.'],
        'Any healthy application instance reads the same session and finds the same invoice metadata.',
        'List the data that must survive routing to another instance or replacing a worker.',
        'Keep app nodes interchangeable. Move shared session state to the configured shared store and file bytes to object storage. Store durable metadata centrally and coordinate singleton scheduled work.',
        ['Force sign-in and cart reads through different instances.', 'Replace a web instance and verify an existing session and invoice download still work.', 'Under the same workload, compare application utilization, latency, database waits, and completed work.'],
        ['Laravel session drivers' => 'https://laravel.com/docs/12.x/session', 'Laravel filesystem storage' => 'https://laravel.com/docs/12.x/filesystem'],
        'An export API appends report metadata to a database but keeps the generated file on local disk. A load balancer distributes download requests across three replaceable app instances.',
        [
            ['Why can a valid download be missing on two instances?', 'The file bytes exist only on the instance that wrote them', 'Shared metadata does not make local files shared.', 'The database identifier changes with every node', 'The scenario says metadata is already shared.', 'A load balancer deletes new exports', 'Routing exposes local state; it does not delete the file.'],
            ['Where should generated files live?', 'In shared durable storage addressed by a stable object reference', 'Each healthy instance can retrieve the same object.', 'In a temporary directory on one app host', 'Replacement would lose the object.', 'In the client’s session token', 'A credential is not a place to distribute file bytes.'],
            ['What should a scale test observe beyond app CPU?', 'Downstream pool waits and completed work', 'Extra application concurrency can saturate shared dependencies.', 'Only the number of instance names', 'Instance count does not prove throughput.', 'Whether instance A remains permanently selected', 'That hides portability instead of proving it.'],
            ['Instance A is replaced after its export completes. What should happen to a properly persisted export?', 'It stays available through another healthy instance', 'Durable shared storage survives replacing an app node.', 'It must be regenerated for every download', 'The output is already persisted.', 'Its database identity must be reassigned', 'The reference can remain stable.'],
        ],
        ['Sketch how to move from one app instance to three without losing state.', 'Move request session state and generated files to shared services, retain stable references, and configure each instance the same way. Test cross-node requests and worker replacement before ramping traffic.'],
        ['How can a test prove the application is independent of sticky routing?', 'Force writes and subsequent reads through different instances using the same authorized identity. Replace the original instance and verify the reads still work without relying on affinity.'],
        label: 'Inspect the cross-instance trace',
    ),
    '8-1' => $lab(
        'A retrying queue may deliver one job more than once. The business operation needs a durable identity so multiple deliveries do not create multiple results.',
        'Generate at most one invoice per order even if a job is delivered twice.',
        ['The queue supplies the same order in two deliveries.', 'The starter appends an invoice every time a worker handles the order.', 'Use the order’s logical invoice identity as the key. In production, enforce it with persistent uniqueness and update state atomically.'],
        'Starter prints 2. Fixed prints 1.', 'Count logical invoices rather than worker deliveries.',
        <<<'PHP'
function generate(array &$invoices, int $order): void
{
    $invoices[] = "invoice-{$order}";
}
$invoices = [];
generate($invoices, 9);
generate($invoices, 9);
echo count($invoices), PHP_EOL;
PHP,
        '$invoices[] = "invoice-{$order}";', '$invoices[$order] ??= "invoice-{$order}";',
        ['Duplicate delivery creates one invoice' => 'count($invoices) === 1', 'Invoice linked to order' => '($invoices[9] ?? null) === "invoice-9"', 'Other order has independent invoice' => '(static function () use (&$invoices): bool { generate($invoices, 11); return ($invoices[11] ?? null) === "invoice-11"; })()', 'Retry after another job is safe' => '(static function () use (&$invoices): bool { generate($invoices, 9); return count($invoices) === 2; })()'],
        ['Laravel queues, timeouts, and retry_after' => 'https://laravel.com/docs/12.x/queues#job-expirations-and-timeouts'],
        'An invoice worker can commit its output and exit before the queue records an acknowledgement. The queue then offers the same order again.',
        [
            ['What should identify the business work?', 'The stable logical invoice operation for that order', 'The identity must survive queue redelivery.', 'A new random value per worker invocation', 'That changes on retry.', 'The time shown on the worker console', 'A timestamp need not identify one operation.'],
            ['Why should the processing timeout be shorter than retry_after in the shown Laravel configuration?', 'A stuck worker should stop before the same job becomes eligible for another worker', 'This reduces overlapping processing windows.', 'It makes every handler idempotent by itself', 'Timing cannot replace a durable operation key.', 'It stops committed work appearing in the database', 'Queue timing does not undo commits.'],
            ['What should happen to repeated transient failures?', 'Use bounded retries with backoff and expose the unresolved outcome', 'The system can recover without hiding perpetual failures.', 'Retry immediately forever', 'That can overwhelm dependencies.', 'Report success when the handler throws', 'That hides unresolved work.'],
            ['The first execution commits its invoice but never acknowledges it. What should delivery two do?', 'Find or safely reuse the same committed invoice', 'The output already exists for that logical operation.', 'Generate an independent second invoice', 'That duplicates the business outcome.', 'Undo every previously generated invoice', 'Other operations are unrelated.'],
        ],
        ['Outline the durable handler and retry configuration.', 'Persist a unique invoice identity and place output-state changes in an atomic boundary where feasible. Configure the worker timeout below the retry interval and use bounded backoff with failure reporting.'],
        ['Give a regression test for a worker crash after the commit.', 'Commit the fixture’s invoice, simulate loss of acknowledgement, then redeliver. Assert one invoice identity and the same outcome. Test concurrent redelivery if the store supports it.'],
    ),
    '8-2' => $lab(
        'A replica can serve an older committed value while it catches up. Choose the read source based on what the user needs to observe in that operation.',
        'Read a just-written setting from the primary while keeping stale-tolerant catalogue reads on the replica.',
        ['The primary holds the new value. The replica holds a previous value.', 'The starter sends both read classes to the replica.', 'Route an explicitly freshness-sensitive read to the primary. Laravel sticky reads apply within the current request unless you add a separate cross-request policy.'],
        'Starter shows old-after-save. Fixed shows new-after-save.', 'Let the caller state whether this read must observe the authoritative change.',
        <<<'PHP'
function preference(array $primary, array $replica, string $key, bool $fresh): ?string
{
    $source = $replica;
    return $source[$key] ?? null;
}
$primary = ['setting' => 'new', 'catalogue' => 'latest'];
$replica = ['setting' => 'old', 'catalogue' => 'previous'];
echo preference($primary, $replica, 'setting', true), '-after-save', PHP_EOL;
PHP,
        '$source = $replica;', '$source = $fresh ? $primary : $replica;',
        ['Freshness-sensitive read uses primary' => 'preference($primary, $replica, "setting", true) === "new"', 'Catalogue reads may use replica' => 'preference($primary, $replica, "catalogue", false) === "previous"', 'Ordinary setting read can see old value when policy permits' => 'preference($primary, $replica, "setting", false) === "old"', 'Missing item remains absent' => 'preference($primary, $replica, "missing", true) === null'],
        ['Laravel read/write connections and sticky reads' => 'https://laravel.com/docs/12.x/database#the-sticky-option'],
        'A user changes a profile setting, gets a success response, and opens settings via a second HTTP request. The secondary database still has the old value.',
        [
            ['Which source should the immediate confirmation read use if it must show the change?', 'The primary or a replica proven caught up to the required version', 'The user needs a freshness guarantee for this operation.', 'Any replica chosen without measuring lag', 'It may not have applied the recent change.', 'The oldest cache entry', 'Its age conflicts with the stated requirement.'],
            ['Does Laravel sticky guarantee the same primary routing for the second independent request?', 'No, the built-in behavior is scoped to the request cycle', 'A cross-request guarantee needs another policy.', 'Yes, it permanently pins the account to the primary', 'The option does not implement permanent affinity.', 'Yes, because every replica has zero lag', 'Replication can lag.'],
            ['What reads are good replica candidates here?', 'Views whose product contract tolerates bounded staleness', 'Replica use should follow the semantics of the read.', 'Every read immediately following a successful write', 'Some of those need read-after-write guarantees.', 'Queries that require performing a write', 'Reads and writes have distinct routing needs.'],
            ['The primary stores v4 while a replica still has v3. What can a standard read sent to that replica return?', 'v3', 'It uses the replica state currently available.', 'Always v4', 'The replica has not yet caught up.', 'An automatic redirect to the primary in every database engine', 'The scenario gives no such forwarding guarantee.'],
        ],
        ['Define a routing policy for a profile confirmation flow and an activity timeline.', 'Read the confirmation from the primary or a replica at the required version. Permit replica reads for the timeline only under its staleness budget. Monitor lag and define the fallback for unhealthy replicas.'],
        ['How would you test across two requests with explicit lag?', 'Write version 4, keep the replica fixture at version 3, then issue a separate confirmation request and assert it shows 4. Exercise the timeline under the same lag and verify its documented behavior.'],
    ),
    '8-3' => $review(
        'Replicas, table partitions, and shards address different bottlenecks. Use the observed workload to choose which physical layout is worth testing.',
        'Recommend an approach for range-based retention while leaving cross-customer writes on the existing database.',
        "Table: event_history, 400 million rows.\nCommon queries: last seven days by event_date.\nWeekly maintenance: bulk DELETE old months dominates I/O.\nPrimary CPU outside retention windows: 25%.",
        ['The expensive operation aligns with time ranges rather than tenant ownership.', 'Range partitions can let qualifying queries skip irrelevant partitions and help remove whole expired ranges.', 'Confirm pruning and retention options on the target engine. Replicas mainly help suitable reads; sharding introduces routing and cross-shard trade-offs.'],
        'Test partitions on event_date for the time-aligned workload before considering a more distributed write architecture.',
        'Identify the cost driving this investigation and the key the workload already uses.',
        'Prototype range partitions by event date on representative data. Compare range query plans, expiration work, ongoing write performance, and operational complexity before a migration.',
        ['Verify recent-date queries scan the intended subsets on the target engine.', 'Compare cleanup duration and I/O for an expired range.', 'Check query and migration behavior around partition boundaries, including the newest partition.'],
        ['PostgreSQL table partitioning and pruning' => 'https://www.postgresql.org/docs/current/ddl-partitioning.html'],
        'A large audit table is queried for the most recent day and purged by calendar month. Another team proposes tenant sharding solely to speed the monthly purge.',
        [
            ['Which approach most directly matches the time-based purge?', 'Range partitioning by the date used for retention', 'The expired ranges can align with physical partitions.', 'Tenant sharding alone', 'Time ranges may still span all tenant shards.', 'Adding a general-purpose read replica', 'That does not replace primary retention work.'],
            ['What must the query do for date pruning to be useful?', 'Use predicates the planner can relate to partition boundaries', 'Otherwise more partitions may still need examination.', 'Always select every historical record', 'That offers little opportunity to prune.', 'Sort by an unrelated label only', 'Sorting alone does not constrain the date range.'],
            ['What would justify revisiting sharding later?', 'A measured need to distribute write capacity or data ownership beyond one database', 'Sharding brings cross-shard costs and needs a concrete reason.', 'A naming preference for tables', 'Names do not justify topology changes.', 'One modest read slowdown without measurements', 'Investigate the actual source of the slowdown first.'],
            ['A query only touches this month’s range and the planner prunes the old partitions. Which work should fall?', 'Scanning rows in older partitions', 'The optimizer can skip partitions outside the predicate range.', 'Authorizing the user at the API layer', 'Partitioning does not change authentication or authorization.', 'The number of clocks in the system', 'That is unrelated to the query.'],
        ],
        ['Propose an experiment and state when you would choose a replica instead.', 'Prototype monthly partitions and compare plans and retention operations. If read traffic rather than retention dominates and permits stale reads, benchmark a replica against that separate requirement.'],
        ['Which checks protect against a misleading proof of improvement?', 'Run typical date-filtered and unfiltered queries over realistic distributions, compare affected partitions and timings, and measure maintenance plus write overhead. Verify retention boundaries and resulting row counts.'],
        label: 'Inspect the workload and retention evidence',
    ),
    '8-5' => $review(
        'During a network partition, nodes cannot always coordinate. A distributed read/write service cannot promise both a linearizable result and a successful response from all non-failing nodes for every operation under that partition.',
        'Choose explicit degraded behavior for a credit-limit write and a public catalogue read.',
        "East and West cannot communicate.\nEast owns the authoritative balance and accepts an authorized deduction.\nWest receives another deduction request and a public catalogue read.\nDraft: allow both West operations using its last known values.",
        ['The request types need different guarantees.', 'The second deduction cannot use a stale value to promise a current balance decision. Route to a known authority if reachable, or reject or defer the operation without claiming success.', 'The catalogue can show the saved snapshot if its product policy tolerates staleness. Document the difference per operation.'],
        'Do not confirm an uncertain credit write. Serve catalogue snapshots only under the documented staleness policy.',
        'Ask what can go wrong if each operation sees only an old value.',
        'Require authoritative coordination for balance-changing operations. When it is unavailable, return the documented failure or explicitly pending status. Permit a catalogue snapshot within its agreed freshness policy.',
        ['Simulate partitioned regions and assert no contradictory balance success is returned.', 'Check the precise catalogue behavior while stale reads are allowed.', 'Restore communication and verify pending operations reconcile to one result.'],
        ['Gilbert and Lynch on the CAP theorem' => 'https://dspace.mit.edu/entities/publication/dfcb6512-af44-4fc9-8e8b-1a8f28f1b53a'],
        'Two site regions cannot communicate. One site updates a finite quota. The other receives a quota-changing request and a help-center read.',
        [
            ['Which operation needs a strong current-state decision?', 'Changing the finite quota', 'Independent acceptance against old state could exceed the invariant.', 'Reading an explicitly stale-tolerant help page', 'That operation can use its documented freshness budget.', 'Both always have identical requirements', 'The product can set distinct guarantees.'],
            ['How should the disconnected site respond if it cannot coordinate the quota change?', 'Reject or defer without falsely promising a committed change', 'It protects the invariant rather than acknowledging uncertain work as complete.', 'Independently confirm the quota change', 'The local view may already be obsolete.', 'Invent the other region’s outcome', 'The evidence is unavailable.'],
            ['Why does eventual reconciliation not make stale quota decisions linearizable?', 'Clients may already have observed incompatible results during the partition', 'Later convergence does not change the earlier history.', 'Reconciliation cannot ever update remote data', 'Remote data can converge after communication returns.', 'Linearizability concerns only latency', 'It concerns observable ordering and consistency.'],
            ['If a stale-tolerant help page has a valid local snapshot, can it be served?', 'Yes, within its documented degraded policy', 'That operation trades strict freshness for responsiveness.', 'No, no route can respond during any partition', 'Different operations may choose different degraded behavior.', 'Only by confirming the quota write too', 'The two operations have independent requirements.'],
        ],
        ['Specify the degraded behavior for quota writes and help reads.', 'Route quota writes to authoritative coordination and decline or explicitly defer when it cannot be reached. Serve help snapshots only within a defined staleness policy and publish clear degraded outcomes.'],
        ['How would you verify both sides of the product trade-off?', 'Partition the test regions and verify the quota never reports conflicting successes. Verify help reads still work according to the chosen snapshot policy. Reconnect and reconcile any pending requests.'],
        label: 'Decide what to do during a partition',
    ),
    '8-6' => $review(
        'Direct upload moves file bytes from the client to object storage. The application still owns the intent, authorization, and decision about when an uploaded object can be used.',
        'Design the states from upload intent through verified availability for user documents.',
        "An authenticated user requests a document upload.\nDraft lifecycle: authorize intent → return object URL → mark file published as soon as the URL exists.\nPublished documents will be linked to a private record.",
        ['An issued URL represents temporary permission for one operation. It is not evidence that an object has been uploaded.', 'Use a server-owned object reference and record a pending intent. Verify the uploaded object matches the intent and product constraints.', 'Scan or quarantine as required before marking it available. Downloads have their own authorization decision.'],
        'An object becomes usable only after the owned intent, upload, and verification steps have succeeded.',
        'Find the state transition that occurs before the upload is actually verified.',
        'Authorize and persist an upload intent, issue a short-lived upload grant for that object, validate actual stored metadata after completion, scan as required, and transition to available. Keep the file private until it is approved.',
        ['Check that an issued grant alone leaves a pending object state.', 'Verify a valid upload can become available while an invalid file stays unavailable.', 'Verify that download authorization is enforced after the file becomes available.'],
        ['Amazon S3 upload and presigned URL behavior' => 'https://docs.aws.amazon.com/AmazonS3/latest/userguide/using-presigned-url.html'],
        'A private records app plans direct attachment uploads. At issue time the application knows the record owner and storage object key. Approval requires actual object verification.',
        [
            ['What should be persisted before sending the upload grant?', 'The authorized pending intent and server-owned object reference', 'Completion can be reconciled to an authoritative expected upload.', 'An approval flag that is already true', 'Issuing the grant does not establish verification.', 'Only the original display filename as the identity', 'A display name is not sufficient ownership or storage identity.'],
            ['What does a presigned upload grant prove once issued?', 'The holder can perform its scoped operation within the grant’s constraints', 'It does not demonstrate that the operation happened or the content is safe.', 'The application inspected the file bytes', 'The object may not exist yet.', 'Any caller may download the approved attachment', 'Upload permission does not define download policy.'],
            ['When should a record point to a usable attachment?', 'After verifying the object and passing the required approval checks', 'Availability follows evidence rather than the client’s claim.', 'Immediately when the upload grant is issued', 'That is still a pending intent.', 'Only after every unrelated upload finishes', 'Each intent has its own verification state.'],
            ['The client never sends file bytes. What state should the intent remain in until expiry or cleanup?', 'Pending', 'There is no stored object to approve.', 'Verified', 'Verification cannot succeed without a valid object.', 'Published', 'The availability conditions have not been met.'],
        ],
        ['Describe the endpoint responsibilities without routing every file byte through the application.', 'Authorize the intent, assign an object reference, and issue a scoped upload grant. When completion is reported, validate against the stored intent and actual object, then scan and approve as required. Keep downloads independently authorized.'],
        ['What cases verify the handoff and availability check?', 'Test grant issuance with no completed upload, a valid verified upload, and an upload whose actual metadata fails validation. Assert only the verified case is available and authorized for its intended reader.'],
        label: 'Review the file lifecycle',
    ),
    '8-7' => $review(
        'A service boundary changes deployment, ownership and failure handling. A module boundary can clarify who owns data and behavior before a network and operational boundary is added.',
        'Choose a reversible first step for an independently growing report workload.',
        "One team owns a modular application.\nReport generation consumes most app CPU during peak hours.\nOrder and billing transactions share a reliable local boundary.\nProposal: extract order, billing, and reports into separate services this sprint.",
        ['The measured problem is concentrated in report execution.', 'Move execution to an independently scaled worker and define the report module’s input/output contract first.', 'Only extract a service if remaining measured scaling, ownership, or deployment needs justify distributed coordination. Preserve data ownership and observability at the new boundary.'],
        'Start with an explicit report module and separately scaled workers, then reassess extraction against measured goals.',
        'Identify which dependency or scaling problem would actually be solved by splitting all three services now.',
        'Keep the order/billing transaction boundary intact. Give report execution a stable work contract and scale its workers separately. If reports later need a deployment boundary, make their data access and result ownership explicit before splitting.',
        ['Compare web p95, worker throughput, and queue age before and after separating execution.', 'Check failure handling when the report worker is unavailable.', 'Verify that the order and billing invariants remain unchanged.'],
        ['Martin Fowler on Monolith First' => 'https://martinfowler.com/bliki/MonolithFirst.html', 'Laravel queue worker architecture' => 'https://laravel.com/docs/12.x/queues'],
        'A notification subsystem has a different scaling profile, but shares a release with the commerce app. There is no current need for independent data ownership.',
        [
            ['What evidence supports separating execution first?', 'Notification runtime load grows independently of commerce web traffic', 'Independent workers can address that pressure with less coordination change.', 'Every module must have a remote API', 'Modules can have local boundaries.', 'A remote call removes deployment complexity', 'It introduces new failure and observation needs.'],
            ['Which boundary should be made explicit first?', 'The notification intent contract and its owner', 'Stable inputs and owned outcomes support either local or remote execution.', 'Every module’s private table schema as public API', 'That increases coupling.', 'Only the repository directory name', 'A folder name does not establish ownership.'],
            ['What is an added cost if the subsystem becomes a separate service?', 'Network failure handling and distributed deployment coordination', 'Cross-process dependencies can fail and evolve independently.', 'Guaranteed elimination of integration tests', 'Contracts need even more explicit verification.', 'No need for shared observability', 'Distributed changes benefit from better correlation.'],
            ['Peak load is solved by a separately scaled worker and independent deployment is still unnecessary. What is the sensible next decision?', 'Keep the successful boundary and revisit extraction when requirements change', 'The measured problem is addressed without additional topology.', 'Split every module anyway', 'There is no new evidence justifying the cost.', 'Put the heavy work back into the web request', 'That risks regressing the solved issue.'],
        ],
        ['Propose an incremental design and one evidence-based trigger for making it a service.', 'Move notification execution to its own worker pool behind a stable intent contract, then measure. Consider service extraction if independent deployment or ownership becomes a recurring, demonstrated constraint that worker scaling cannot solve.'],
        ['Which checks prove that separating the worker actually improves the application?', 'Replay peak web and notification traffic. Compare web tail latency, completed notifications, queue age, and failures. Ensure retries and unavailability do not break the commerce transaction.'],
        label: 'Evaluate the proposed service split',
    ),
];
