<?php

$lab = require __DIR__.'/support/design-lab.php';
$review = require __DIR__.'/support/artifact-exercise.php';
$queues = ['Laravel queues' => 'https://laravel.com/docs/12.x/queues'];

return [
    '14-0' => $lab(
        'A queued job starts later and may run in another process. Carry stable identifiers, then load the current record and check its state when the job runs.',
        'Queue a minimal report identity and evaluate the current state at execution time.',
        ['The fixture captures a report that is eligible at dispatch time.', 'The report is cancelled before the job starts. The starter still uses the saved snapshot state.', 'Read the current record by its identifier at execution. Use the compact identity-only payload contract so request objects and snapshots do not become durable dependencies.'],
        'Starter generates a cancelled report. Fixed skips it.',
        'Capture identity at dispatch rather than relying on the old status.',
        <<<'PHP'
function enqueueReport(array $report): array
{
    return ['id' => $report['id'], 'snapshotState' => $report['state']];
}
function runReport(array $payload, array $reports): string
{
    $current = $reports[$payload['id']] ?? null;
    if (!$current) { return 'missing'; }
    return ($payload['snapshotState'] ?? null) === 'ready' ? 'generate' : 'skip';
}
$payload = enqueueReport(['id' => 3, 'state' => 'ready']);
$reports = [3 => ['state' => 'cancelled'], 4 => ['state' => 'ready']];
echo runReport($payload, $reports), PHP_EOL;
PHP,
        <<<'PHP'
return ['id' => $report['id'], 'snapshotState' => $report['state']];
}
function runReport(array $payload, array $reports): string
{
    $current = $reports[$payload['id']] ?? null;
    if (!$current) { return 'missing'; }
    return ($payload['snapshotState'] ?? null)
PHP,
        <<<'PHP'
return ['id' => $report['id']];
}
function runReport(array $payload, array $reports): string
{
    $current = $reports[$payload['id']] ?? null;
    if (!$current) { return 'missing'; }
    return $current['state']
PHP,
        ['Payload contains stable identity only' => '$payload === ["id" => 3]', 'Cancelled job skipped' => 'runReport($payload, $reports) === "skip"', 'Ready record processed' => 'runReport(enqueueReport(["id" => 4, "state" => "ready"]), $reports) === "generate"', 'Missing record has explicit outcome' => 'runReport(["id" => 95], $reports) === "missing"'],
        $queues,
        'An export is queued at 10:00. Its saved record is archived before the worker runs at 10:15. The job currently sees an old copied report state.',
        [
            ['Which payload stays meaningful across delays?', 'Stable export ID plus any required trusted context', 'The worker can reload the current record when it runs.', 'A raw browser request object', 'That includes transient and potentially unrelated data.', 'Every hydrated relation from the first request', 'The snapshot may be large or stale.'],
            ['At what point should eligibility be checked again?', 'When the worker begins the operation', 'The record may have changed after dispatch.', 'Never after the first HTTP check', 'That loses the time-varying business rule.', 'Only after producing the file', 'Work can already have happened by then.'],
            ['Which dependency should not be serialized in the job body?', 'Credentials or secret configuration', 'The worker should resolve those securely at runtime.', 'The export’s stable ID', 'That is the intentional reference.', 'A non-sensitive operation type needed by the handler', 'The job may need to distinguish supported operation variants.'],
            ['The job finds the current export archived. What should happen under the stated policy?', 'Skip or report cancellation', 'The current state no longer allows generation.', 'Output based on the original ready snapshot', 'The snapshot is no longer authoritative.', 'Invent a replacement export', 'The submitted work refers to the existing export.'],
        ],
        ['Propose a payload and worker boundary for an authorized export.', 'Send the persisted export identity. Resolve its tenant and current state through the authoritative record, then run the operation only when allowed. Keep connections and external credentials in the worker’s runtime configuration.'],
        ['Give a test for stale work in the queue.', 'Enqueue a ready export, archive it, then run the saved payload. Assert generation is skipped. Verify a separate still-ready export can be produced.'],
    ),
    '14-1' => $review(
        'A chain expresses dependent steps in order. A batch groups independent work under progress, cancellation, and completion handling.',
        'Choose the work structure for preparing source data, processing parts, and publishing a final result.',
        "Prepare a manifest.\nProcess six independent files described by that manifest.\nPublish the report only when all required file results succeed.\nA cancelled report should not start new file work.",
        ['The manifest is a prerequisite, so file processing depends on it.', 'The six file jobs are independent after preparation and can be tracked as a batch.', 'Publish only after the required batch success outcome. Define what failure and cancellation mean for already started tasks.'],
        'Preparation happens first, then grouped file work, then publication according to success policy.',
        'Identify which edges represent dependencies and which only represent grouping.',
        'Coordinate a sequential preparation step and a batch of independent file jobs. Honor cancellation at the job boundary and publish only when the required results are successful. Make each job safe to retry.',
        ['Verify no file begins before accepting the manifest.', 'Verify publication does not run while files remain pending or required files failed.', 'Cancel a batch and verify pending work honors the cancellation policy.'],
        ['Laravel job chaining and batching' => 'https://laravel.com/docs/12.x/queues#job-chaining'],
        'Generate a report index, build four independent sections, then publish an index that references all four successful sections.',
        [
            ['Which pair represents real ordering?', 'Index creation before section work', 'The sections need the prepared index.', 'Every section in a fixed arbitrary order', 'They are described as independent.', 'Publication before index creation', 'Publication relies on the generated results.'],
            ['What does a batch add for the four independent jobs?', 'Shared progress, failure, and cancellation tracking', 'Grouping expresses a collective result.', 'An enforced order by section number', 'Batch grouping alone does not impose a specific order.', 'Automatic transactional rollback of all their effects', 'Batch members can commit independently.'],
            ['Which completion condition should guard publication?', 'All required section results are successful under the policy', 'The index promises usable references.', 'Only the first section has started', 'The other sections may fail or still be missing.', 'Any job has appeared in a log', 'A log entry does not establish a successful final state.'],
            ['Three sections succeed and one required section fails. Should publish run?', 'No under the stated requirement', 'The report needs all required results.', 'Yes because the batch has activity', 'Activity is not successful completion.', 'Yes if the failing section has a higher ID', 'IDs do not change required status.'],
        ],
        ['Design the dependency workflow and describe the cancellation boundary.', 'Prepare first. Batch the independent section jobs, each checking cancellation and handling retries. Publish after confirmed required success. For work already running when cancellation arrives, document the policy and record outcomes.'],
        ['How do you test scheduling without relying on job wall-clock order?', 'Assert dependency completion before the next stage, record job and batch terminal states, and verify publication on full success only. Test required failure and cancellation separately.'],
        label: 'Choose chain and batch boundaries',
    ),
    '14-2' => $review(
        'Unique dispatch and non-overlapping execution protect different stages. Business idempotency protects the final effect when a message is retried despite those controls.',
        'Choose a dispatch identity and an execution lock for jobs updating one shared report.',
        "RefreshReport for report R can be requested twice.\nRebuildReport also writes report R and is a different job type.\nTwo workers share one authoritative report record.",
        ['A unique dispatch key can coalesce equivalent refresh requests.', 'An overlapping-execution lock scoped to report R can coordinate both job types if the configured lock identity is shared.', 'The database still needs one correct logical result and safe handling when a lock expires or a message is retried.'],
        'Dispatch deduplication keys the equivalent request; execution coordination keys the shared report.',
        'Decide which key represents identical work and which key represents a shared resource.',
        'Use a unique logical key for equivalent dispatch, a shared Report R lock for conflicting execution across supported tasks, and durable idempotency for the stored effect. Confirm multi-worker lock visibility and documented expiry behavior.',
        ['Dispatch the same refresh twice under the chosen uniqueness window.', 'Run refresh and rebuild for one report with overlapping schedules.', 'Simulate retry after the result was written and verify the durable operation is safe.'],
        ['Laravel unique jobs and overlap middleware' => 'https://laravel.com/docs/12.x/queues#unique-jobs'],
        'Two distinct jobs may rebuild the same search index. Identical requests should coalesce, but distinct jobs that touch one index must still avoid overlapping execution.',
        [
            ['Which mechanism addresses identical requests at dispatch?', 'A unique dispatch identity for the logical request', 'It can suppress duplicative enqueuing under the chosen policy.', 'Only a final report timestamp', 'It does not limit dispatch.', 'A role name from the frontend', 'A role does not identify this work.'],
            ['What should an execution lock identify?', 'The shared index or resource being modified', 'Different commands may still need the same critical section.', 'Every worker globally', 'That would block independent indices unnecessarily.', 'Only a unique delivery identifier', 'Conflicting jobs can have different delivery identifiers.'],
            ['Where must the locks be visible?', 'In a lock store shared by the workers participating in the guarantee', 'Separate local locks do not coordinate those workers.', 'Only within the requesting browser', 'Workers cannot share its state.', 'Only within each job’s stack frame', 'Stack state is not shared across work.'],
            ['A job is redelivered after its first effect committed. Which property protects the final output?', 'Durable business idempotency', 'The repeated handler recognizes the existing logical operation.', 'Assuming any job can never be retried', 'Delivery and lock outcomes do not establish that.', 'Changing the output to a random result', 'That defeats replay stability.'],
        ],
        ['Define the two keys and the reason neither replaces correctness at commit.', 'Use the request identity for dispatch and the shared index identity for execution. Coordinate on a shared lock store with documented expiry, and protect effects with persistent uniqueness and transactional updates.'],
        ['Describe separate checks for the two mechanisms.', 'Attempt equivalent dispatches to verify uniqueness. Interleave distinct jobs on the same index to verify the lock, then force a retry after commit and assert one business result.'],
        label: 'Choose dispatch and execution identities',
    ),
    '14-3' => $review(
        'A private broadcast channel has its own subscription permission decision. Choose a resource-scoped channel and a payload appropriate for its authorized readers.',
        'Complete the channel and payload design for delivery updates.',
        "Event: delivery status changed.\nAudience: currently permitted readers of the resolved delivery.\nDraft broadcast fields: delivery ID, new status, internal dispatch notes.\nSubscription design decision still required.",
        ['Scope the channel to the resolved delivery and authorize each subscription using the current resource policy.', 'Only publish the fields the subscribed feature needs. Internal notes are unnecessary for status updates.', 'Decide how permission changes affect existing subscriptions. Test an authorized listener and a denied one.'],
        'A private channel returns delivery ID and status to the authorized audience.',
        'Decide who can subscribe separately from what the event contains.',
        'Use a private per-delivery channel with explicit policy-based subscription authorization. Use a narrow event representation with only the delivery ID and client-facing status.',
        ['Confirm the intended actor can subscribe.', 'Confirm a denied fixture cannot subscribe.', 'Inspect the event format and ensure unrelated fields are not present.'],
        ['Laravel broadcast channel authorization' => 'https://laravel.com/docs/12.x/broadcasting#authorizing-channels'],
        'A shipment event should reach viewers authorized for shipment S. The event includes public status but must exclude internal pickup instructions.',
        [
            ['Where does a private-channel request need permission checked?', 'In the channel authorization decision for the resolved shipment', 'Permission is resource-specific.', 'Only when generating the display label', 'That does not control subscription.', 'Only after delivering the data to everyone', 'Authorization must precede access.'],
            ['Which fields belong in the broadcast?', 'The minimal delivery identity and status the feature uses', 'A small explicit payload protects other fields.', 'Every field on the persistence model', 'That could expose unrelated details.', 'A credential allowing new subscriptions', 'Credentials do not belong in notifications.'],
            ['What should be documented for permission changes?', 'How existing subscriptions are handled and when they reauthorize', 'Subscription lifetimes affect ongoing access.', 'That permissions can never change', 'The application may need revocation.', 'That changing a channel name grants authority', 'Naming is not a policy decision.'],
            ['The current policy denies the viewer access to shipment S. Should its private subscription succeed?', 'No', 'The shipment policy controls that subscription.', 'Yes for the status update alone', 'This scenario restricts the entire channel.', 'Yes if they saw another shipment previously', 'Permission is specific to the shipment.'],
        ],
        ['Design scoped notification delivery for a shipment.', 'Resolve the shipment in trusted scope, authorize the private channel through the resource policy, send only explicit permitted fields, and define subscription renewal or removal on access changes.'],
        ['Give a positive and negative regression for the channel.', 'Confirm a permitted viewer can subscribe and receives the expected minimal event. Confirm a denied fixture cannot subscribe, and that permission removing access follows the documented lifecycle.'],
        label: 'Review the channel and its event fields',
    ),
    '14-4' => $lab(
        'A worker can start as soon as it sees a job. Publishing while the transaction is open can refer to a record that is not committed yet or will be rolled back.',
        'Delay the simulated queue publication until successful Laravel transaction commit.',
        ['The fixture inserts a report and records the proposed publication in a test array.', 'The starter records the job immediately, including for the report that later rolls back.', 'Register the effect with the connection’s afterCommit hook. For durability across a process exit after commit, use a transactional outbox where required.'],
        'Starter records the rolled-back report. Fixed reports only the committed ID.',
        'Schedule the callback with the database connection instead of running it inline.',
        <<<'PHP'
require __DIR__.'/vendor/autoload.php';

use Illuminate\Database\Capsule\Manager;
use Illuminate\Database\DatabaseTransactionsManager;

$database = new Manager();
$database->addConnection(['driver' => 'sqlite', 'database' => ':memory:']);
$connection = $database->getConnection();
$connection->setTransactionManager(new DatabaseTransactionsManager());
$connection->statement('CREATE TABLE reports (id INTEGER PRIMARY KEY)');
$published = [];
$send = function (int $id) use (&$published): void { $published[] = $id; };
$beforeCommit = [];
foreach ([10 => false, 20 => true] as $id => $commits) {
    $connection->beginTransaction();
    $connection->table('reports')->insert(['id' => $id]);
    $send($id);
    $beforeCommit[$id] = $published;
    $commits ? $connection->commit() : $connection->rollBack();
}
echo json_encode($published, JSON_THROW_ON_ERROR), PHP_EOL;
PHP,
        '    $send($id);', '    $connection->afterCommit(static fn () => $send($id));',
        ['Rolled-back job absent' => '!in_array(10, $published, true)', 'Committed job published' => '$published === [20]', 'Nothing published inside either transaction' => '$beforeCommit === [10 => [], 20 => []]', 'Only committed row stored' => '$connection->table("reports")->pluck("id")->all() === [20]'],
        ['Laravel jobs and database transactions' => 'https://laravel.com/docs/12.x/queues#jobs-and-database-transactions'],
        'An order row is created within a transaction. The application also signals a worker that needs to look up that exact row.',
        [
            ['Why schedule the job after commit?', 'The worker should see a durable row', 'It can run in a separate transaction or process.', 'This changes the order ID itself', 'The visibility timing changes rather than its identity.', 'So validation runs after the notification', 'Validation must precede committing eligible work.'],
            ['What should happen if the order transaction rolls back?', 'Do not publish its associated successful-order job', 'The order is not authoritative.', 'Publish it with the same success meaning', 'That refers to work that did not commit.', 'Tell all consumers the order is valid', 'There is no committed order.'],
            ['What advantage can a transactional outbox add?', 'Durable publication intent stored together with the order', 'A relay can recover the handoff after a process crash.', 'A permanent guarantee delivery is never retried', 'A relay may deliver duplicates.', 'The ability to ignore transaction failures', 'A rolled-back outbox record is not persisted.'],
            ['The transaction succeeds. At what stage should the worker signal become eligible?', 'After the successful database commit', 'The worker can now read committed information.', 'Before the insert', 'There is nothing to read yet.', 'Only after the next unrelated order', 'The signal belongs to this operation.'],
        ],
        ['Choose between an after-commit callback and an outbox for a critical workflow.', 'Use after-commit scheduling to avoid pre-commit visibility. Where durability of the handoff matters, write an outbox record inside the transaction and relay it afterward with a retry-safe consumer.'],
        ['How would you verify both commit and rollback paths?', 'Observe dispatch while a transaction is still open, then assert a committed case publishes one signal and a rolled-back case publishes none. Verify the worker’s referenced row can be read.'],
    ) + ['exercise' => [
        'kind' => 'fixture', 'fileName' => 'queue-after-commit.php',
        'requirements' => 'Save in a Laravel 12 project root with Composer dependencies and PDO SQLite enabled. It uses an in-memory database and no real queue.',
        'runCommand' => 'php queue-after-commit.php',
    ]],
    '14-5' => $lab(
        'Old messages can outlive a deployment. A new worker should understand every job version still retained in the queue, or use a migration plan that deliberately isolates those versions.',
        'Teach a new worker to decode both retained version 1 and new version 2 message shapes.',
        ['Version 1 supplied reportId only and used the default locale.', 'Version 2 adds templateLocale. The starter only recognizes the new shape.', 'Keep an explicit decoder for the retained version with its original default. Reject unknown or invalid shapes deliberately rather than assuming they match the latest version.'],
        'Starter reports old job unsupported. Fixed decodes it using locale en.',
        'Handle the retained version before the new-version guard.',
        <<<'PHP'
function decode(array $payload): ?array
{
    $version = $payload['version'] ?? null;
    if (!is_int($payload['reportId'] ?? null)) { return null; }
    if ($version !== 2 || !is_string($payload['templateLocale'] ?? null)) { return null; }
    return ['reportId' => $payload['reportId'], 'locale' => $payload['templateLocale']];
}
$old = ['version' => 1, 'reportId' => 8];
echo json_encode(decode($old) ?? 'unsupported', JSON_THROW_ON_ERROR), PHP_EOL;
PHP,
        '    if ($version !== 2 || !is_string($payload[\'templateLocale\'] ?? null)) { return null; }',
        "    if (\$version === 1) { return ['reportId' => \$payload['reportId'], 'locale' => 'en']; }\n    if (\$version !== 2 || !is_string(\$payload['templateLocale'] ?? null)) { return null; }",
        ['Retained first version decodes' => 'decode($old) === ["reportId" => 8, "locale" => "en"]', 'Second version preserves locale' => 'decode(["version" => 2, "reportId" => 8, "templateLocale" => "fr"]) === ["reportId" => 8, "locale" => "fr"]', 'Malformed latest payload rejected' => 'decode(["version" => 2, "reportId" => 8]) === null', 'Unknown version rejected' => 'decode(["version" => 99, "reportId" => 8]) === null'],
        ['Laravel queue workers and deployments' => 'https://laravel.com/docs/12.x/queues#queue-workers-and-deployment'],
        'A producer changes a queued export from schema v1 to v2. Old messages still exist and workers are replaced gradually.',
        [
            ['What compatibility concern must deployment account for?', 'Messages produced before and during the rollout', 'Queue retention can outlive one process or release.', 'Only the current controller template', 'The queue payload has its own lifespan.', 'Neither producer nor worker changes', 'Both participate in the message contract.'],
            ['Which rollout keeps mixed versions safe?', 'Deploy readers that handle retained shapes before producing an incompatible new form', 'Compatibility must cover the active producer and consumer combinations.', 'Emit new messages before any compatible worker exists', 'Old workers can reject or misread them.', 'Delete pending messages to avoid testing them', 'That discards real work.'],
            ['Why should workers restart gracefully?', 'Allow in-flight work to finish or safely retry while new code starts', 'Long-lived workers otherwise may keep old code in memory.', 'To force every job to fail', 'The goal is safe continuity.', 'To delete all stored results', 'Results are independent of worker process replacement.'],
            ['A v1 message is processed by a worker that explicitly supports both versions. What should happen?', 'It follows the v1 interpretation', 'The compatibility path preserves its original semantics.', 'It must use required v2-only fields anyway', 'Those fields may not be present.', 'It becomes a v2 message automatically without validation', 'Such a conversion is not promised.'],
        ],
        ['Plan the producer, consumer and schema changes in safe release order.', 'Deploy compatible consumers and schema first, restart workers gracefully, then enable new production of messages. Remove the old decoding path only after the retained queue and rollback window no longer require it.'],
        ['Which replay fixtures demonstrate a safe rollout?', 'Replay persisted v1 and v2 payloads against the new worker, confirm their original intended outcomes, and test restart or retry with an in-flight job.'],
    ),
];
