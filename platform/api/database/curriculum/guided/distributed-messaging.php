<?php

$lab = require __DIR__.'/support/design-lab.php';
$review = require __DIR__.'/support/artifact-exercise.php';
$kafka = ['Apache Kafka design and delivery semantics' => 'https://kafka.apache.org/42/design/design/'];
$saga = ['Microsoft saga pattern' => 'https://learn.microsoft.com/en-us/azure/architecture/patterns/saga'];

return [
    '32-0' => $lab(
        'A broker can redeliver a message when a consumer commits work but crashes before acknowledging delivery. Store a processed identity alongside the business effect so the next attempt can detect the earlier commit.',
        'Repair a deterministic consumer model that credits the same event twice.',
        ['Run the same event twice, representing a missing acknowledgment.', 'Check a stable event identity before applying the credit and record the identity alongside it.', 'Verify a distinct event with the same amount still credits the account.'],
        'Starter credits 15 units twice for event e-7. Fixed applies one credit for e-7 and another for the distinct event e-8.',
        'The same amount can represent distinct credits. Use event identity as the deduplication key.',
        <<<'PHP'
function consume(array &$state, string $event, int $credit): string
{
    $state['balance'] += $credit;
    return 'applied';
}
$state = ['balance' => 0, 'processed' => []];
$first = consume($state, 'e-7', 15);
$replay = consume($state, 'e-7', 15);
$afterReplay = $state['balance'];
$other = consume($state, 'e-8', 15);
echo json_encode([$first, $replay, $other, $state]), PHP_EOL;
PHP,
        "\$state['balance'] += \$credit;",
        <<<'PHP'
if (isset($state['processed'][$event])) {
        return 'already applied';
    }
    $state['balance'] += $credit;
    $state['processed'][$event] = true;
PHP,
        ['First delivery applies the credit' => '$first === "applied"', 'Replay acknowledges existing effect' => '$replay === "already applied" && $afterReplay === 15', 'Different event can have same amount' => '$other === "applied" && $state["balance"] === 30', 'Both processed identities persisted in model' => 'array_keys($state["processed"]) === ["e-7", "e-8"]'],
        $kafka + ['PostgreSQL transactions' => 'https://www.postgresql.org/docs/current/tutorial-transactions.html'],
        'A notification consumer writes a receipt, commits it, and crashes before acknowledging. The broker delivers the same message to another consumer.',
        [
            ['Which result should a valid retry produce?', 'Recognize the existing receipt and acknowledge without creating a new copy', 'The original commit already applied the business effect.', 'Drop all later receipts for the customer', 'Other receipts may be distinct events.', 'Create and commit a second receipt', 'It duplicates the original effect.'],
            ['Why persist processed identity with the business effect?', 'The second consumer can see a consistent durable outcome', 'An in-memory flag or separate commit can leave a gap.', 'The broker automatically knows what the app committed', 'Broker acknowledgment is separate from the application transaction.', 'The message no longer needs a stable identity', 'Deduplication needs that identity.'],
            ['Which evidence tests the exact crash window?', 'Force failure after the application commit and before acknowledgment, then redeliver', 'It reproduces the uncertainty that causes duplicate attempts.', 'Check only successful delivery acknowledgment', 'There is no redelivery in that case.', 'Crash before the consumer ever sees the message', 'That has no previously committed effect.'],
            ['What changes if sending an external email is the effect?', 'The external provider needs a suitable idempotency or reconciliation strategy', 'A local SQL record cannot atomically commit with an arbitrary provider call.', 'The broker’s ordering makes every external effect atomic', 'Ordering alone does not bridge the transaction boundary.', 'The same event identity becomes irrelevant', 'A stable key can help providers deduplicate.'],
        ],
        ['Explain the transactions and acknowledgment in a duplicate-safe consumer.', 'Commit the effect and processed identity in one transaction with a unique guard, then acknowledge. On replay, read the recorded outcome and avoid repeating the mutation.'],
        ['Give failure tests before commit and after commit.', 'Before commit, simulate rollback and verify the retry applies once. After commit before acknowledgment, retry the same event and verify one persisted effect.'],
    ),
    '32-1' => $review(
        'Read-your-writes means the same session can see its own completed update. A replica can lag behind the primary. Route the relevant read to a sufficiently current source or use a causal position when the system supports it.',
        'Fix a profile page that shows an old name just after a successful write.',
        "Primary commits display_name=Rana at revision 71.\nReplica is at revision 69 and still shows Rania.\nImmediately after success the same session reloads the profile.\nThe wider product tolerates brief lag for unrelated readers.",
        ['Explain why a successful write and old replica response can both occur.', 'Select a temporary primary-read or revision-aware rule for the writing session.', 'Define what happens if the required read cannot be served within the deadline.'],
        'The writing session sees revision 71 or later under the read-your-writes policy; unrelated users may continue to read permitted replicas.',
        'Identify the minimum acceptable revision for the individual session, not just overall replica health.',
        'Route affected reads to the primary for the needed scope, or demand a compatible replicated position with bounded wait and fallback. Measure real lag and costs rather than using an unsupported fixed sleep.',
        ['Artificially delay replica apply in a test topology.', 'Write through the primary and verify the same session reads at least the written revision.', 'Measure how unrelated traffic behaves during the lag.'],
        ['PostgreSQL replication and hot standby' => 'https://www.postgresql.org/docs/current/warm-standby.html', 'Jepsen consistency model definitions' => 'https://jepsen.io/consistency/models'],
        'A user saves a delivery address and immediately confirms it on a page served from read replicas. Some replicas can lag. The requirement applies to the same session after saving.',
        [
            ['What minimum behavior must the session observe?', 'Read its own saved update or a later compatible state', 'The check is scoped to the session’s completed write.', 'Observe every other user’s concurrent writes instantly', 'That is a stronger global requirement.', 'Return any cached value with a 200 code', 'The old address does not satisfy the guarantee.'],
            ['Which targeted serving strategy can enforce it?', 'Route the affected read to the primary or a verified sufficiently current replica', 'The selected source must contain at least the written version.', 'Require an arbitrary small client delay with no freshness check', 'Lag can exceed the delay.', 'Always choose the furthest replica', 'Distance does not imply freshness.'],
            ['What does healthy replica connectivity fail to establish?', 'That the replica has applied this particular write', 'Connected replicas can still lag.', 'That the primary owns this operation', 'Application routing independently defines this.', 'That a GET response can exist', 'Reachability is distinct from read freshness.'],
            ['Which test distinguishes the requirement from luck?', 'Hold replication behind the committed position and read immediately from the same session', 'This deliberately exercises the stale window.', 'Sleep until replicas catch up before every test', 'It hides the problem.', 'Test only an account with no recent write', 'There is no session causal requirement in that case.'],
        ],
        ['Propose selective read routing and a fallback.', 'Record the needed position or flag after the successful write. Route the immediately dependent read to a current source; if waiting at a replica exceeds the deadline, use a bounded primary fallback or an explicit failure.'],
        ['How would you prove unrelated reads can still use replicas?', 'Run concurrent sessions with and without recent writes while a replica lags. Verify the writing session’s outcome and the expected routing of unaffected traffic.'],
        label: 'Preserve same-session freshness across replicas',
    ),
    '32-2' => $review(
        'Partitioned brokers typically preserve record order within one partition and allow independent partitions to progress in parallel. Key related records by the entity whose ordering matters, and still verify correct consumer processing under retries.',
        'Choose a partition key and processing contract for shipment status updates.',
        "Shipment 4 events: packed@2, dispatched@3.\nShipment 9 updates are independent.\nOrdering required per shipment, no global ordering requirement.\nProcessing can be retried after failure.",
        ['Choose the record key used for all events for one shipment.', 'Explain how multiple producers and consumers can still affect application-level order.', 'Decide how consumers handle an older revision after a newer revision is already stored.'],
        'One shipment’s records share a partition under the stated routing configuration. Other shipments can advance independently, and revision checks protect persisted state from stale processing.',
        'A broker’s append order covers one log. It does not by itself enforce the business event’s version or processing order.',
        'Set the key to shipment identity. Establish source revision rules and process or guard per-entity effects in the intended order. Observe key skew and avoid promising a total order across independent partitions.',
        ['Confirm related synthetic events use the same partition key.', 'Deliver a retry or late old revision and assert the stored shipment does not regress.', 'Check hot-key distribution and blocked partition behavior under a representative workload.'],
        $kafka,
        'A billing stream has multiple partitions and processes account revisions. Revisions for one account need ordered application, while distinct accounts can progress independently.',
        [
            ['What partition key fits that requirement?', 'Stable account ID', 'Related revisions have the same routing key.', 'A random ID for every event', 'Related events can reach different partitions.', 'The resulting HTML page title', 'It is not the account identity.'],
            ['Which ordering scope does a partitioned log provide?', 'Order within a particular partition', 'Independent partitions can advance separately.', 'One universal order across all partitions', 'The partition-local log does not define that.', 'The same time on every producer clock', 'Message ordering does not synchronize clocks.'],
            ['What if revision 5 already applied and a full-state revision 4 is redelivered?', 'Follow the stale-revision policy and preserve revision 5', 'Applying the old payload would regress state.', 'Overwrite the current state because a retry arrived later', 'Arrival time does not make that revision current.', 'Discard all future events for the account', 'Only the stale revision needs the specified handling.'],
            ['Which operational symptom shows uneven partition load?', 'One partition’s lag grows while others stay low', 'Hot keys can monopolize one subset of capacity.', 'All topics have different human-readable names', 'Names do not show traffic distribution.', 'One consumer uses a different logging format', 'That does not establish partition backlog.'],
        ],
        ['Describe an ordering contract from event creation through storage.', 'Assign entity revisions at the authoritative owner, route events by entity key, process with defined order and duplicate handling, and apply monotonic version or gap rules suited to the event type.'],
        ['What tests demonstrate per-key ordering without assuming global order?', 'Interleave two accounts, retry one revision, and assert each account’s allowed transitions and final state. Do not require one cross-account total sequence.'],
        label: 'Keep related events ordered by entity key',
    ),
    '32-3' => $review(
        'A saga coordinates local transactions across services. Compensation is another business operation and can also fail. Persist progress and retry intent, and give unresolved states a clear escalation path.',
        'Plan recovery after a reservation release fails during checkout compensation.',
        "Inventory reserved.\nPayment authorization declined.\nSaga began releasing inventory, but that service timed out.\nCheckout must not report completion while inventory status is uncertain.",
        ['Determine what is known about the inventory release.', 'Represent compensation pending and persist a stable release identity.', 'Decide when retries end and an operator or reconciliation process takes ownership.'],
        'The workflow shows an explicit unresolved compensation state until release is confirmed or routed to reconciliation. It never reports checkout success for the failed workflow.',
        'Describe what has definitely happened separately from what remains ambiguous.',
        'Record each local step and compensation state durably. Make compensation repeatable by identity, reconcile timeouts and external results, and escalate after a bounded policy. Preserve the audit trail.',
        ['Inject payment failure after inventory reserve.', 'Inject a timeout after the inventory release may have happened and replay.', 'Verify one logical release and proper handling when retries remain uncertain.'],
        $saga + ['Microsoft compensating transaction pattern' => 'https://learn.microsoft.com/en-us/azure/architecture/patterns/compensating-transaction'],
        'A hotel flow reserves a room, then fails to charge. Its compensation attempt times out, and operators cannot yet tell whether the room was released.',
        [
            ['What state should the orchestrator persist?', 'Compensation pending or uncertain with its release identity', 'The system retains recovery information without claiming success.', 'All steps rolled back automatically', 'The room reservation was an independent committed step.', 'Booking complete', 'Payment failed and release is not confirmed.'],
            ['What should a repeatable release request use?', 'The same reservation and compensation identity', 'It lets the owner find or safely repeat the same operation.', 'A randomly changing reservation ID', 'It can address the wrong reservation or effect.', 'Only the current date as release identity', 'Many releases share that date.'],
            ['How should continually unresolved compensation be handled?', 'Use bounded retries plus an explicit reconciliation or escalation workflow', 'The failure must remain visible until its effect is settled.', 'Hide the problem once a retry is scheduled', 'The business state is still unresolved.', 'Mark every similar reservation paid', 'That violates the intended payment outcome.'],
            ['Which test catches false success after a compensation timeout?', 'Assert persisted workflow remains unresolved and the user sees the expected failure state', 'It tests both durable and user-visible outcomes.', 'Only inspect that payment logging ran', 'It does not verify the overall state.', 'Only test a booking with no errors', 'The compensation branch stays untouched.'],
        ],
        ['Describe a state machine for failed reservation compensation.', 'Record failed payment and pending release, reuse the release identity on retry, confirm final release or move to reconciliation, and expose a clear workflow outcome throughout.'],
        ['Give failure-injection tests around the compensation boundary.', 'One test times out before release commits, another after release but before acknowledgment. Replay the same compensation and assert one logical release or an explicit unresolved state.'],
        label: 'Recover a failed saga compensation',
    ),
    '32-4' => $review(
        'A network partition can prevent peers from coordinating while both regions still serve clients. For a strongly consistent write, a side that cannot establish enough authority may have to reject or defer it. Other operations may safely serve explicitly stale or provisional results.',
        'Choose an outage policy for shared seat allocation and a public schedule view.',
        "Two regions lose contact.\nOne side has an authoritative majority.\nBoth can serve cached event schedules.\nRequirement: never confirm the same last seat in two regions.\nSchedules may be stale for at most the agreed period.",
        ['Choose the permitted write behavior on each side of the partition.', 'Give stale schedule reads a separate explicit policy.', 'Define post-recovery checks for confirmed seats and restored traffic.'],
        'The authorized side may confirm under the coordination policy. The isolated side declines or offers a clearly provisional request. Both may serve schedule data only within the accepted freshness policy.',
        'Apply trade-offs per operation. A cached schedule and a globally unique confirmation have different guarantees.',
        'Define the coordination requirement for confirmations, return a clear unavailable or provisional response where it cannot hold, and document independent stale-read limits. Reconcile provisional work after connectivity returns.',
        ['Partition a staging topology and attempt the same last seat from both sides.', 'Verify one or zero confirmed results according to the availability policy, never two.', 'Verify stale-read indicators and recovery when the partition heals.'],
        ['Gilbert and Lynch on consistency, availability, and partitions' => 'https://groups.csail.mit.edu/tds/papers/Gilbert/Brewer6.pdf'],
        'Two warehouse regions are partitioned. Catalog reads can be stale for two minutes. A transfer cannot reserve the same shared unit twice. Only the majority side may currently confirm a reservation.',
        [
            ['What should the minority do for a strict transfer confirmation?', 'Decline or defer without claiming confirmation', 'It cannot meet the stated coordination rule.', 'Confirm locally and rely on a later merge for a strict guarantee', 'Both sides could confirm the same unit before merging.', 'Report every previously accepted transfer missing', 'The partition does not erase known state.'],
            ['Which response can still be offered safely under the stated policy?', 'A cached catalog result within its allowed freshness window', 'This use case tolerates bounded staleness.', 'A guaranteed up-to-date remote inventory value without communication', 'The minority cannot establish current remote writes.', 'An unrestricted ability to confirm new transfers', 'That violates the coordination policy.'],
            ['What evidence would show split-brain harm?', 'Two conflicting committed confirmations for the same unit', 'The invariant was violated across the partition.', 'The servers have different names', 'Naming does not establish conflicts.', 'A public read displays a clearly allowed stale status', 'That is permitted under its own contract.'],
            ['What needs verification after restoration?', 'Authority is consistent again and provisional work resolves without duplicate effects', 'Recovery includes business state and reliable routing.', 'Only the deployment ID remained unchanged', 'That says nothing about restored write authority.', 'The network probe succeeds once with no state checks', 'Connectivity alone does not prove application recovery.'],
        ],
        ['Describe different partition behavior for reads and writes.', 'Serve catalog views only within their agreed staleness bounds. Confirm transfers only with the required authority. Return an explicit provisional or unavailable outcome elsewhere.'],
        ['What partition drill verifies safety and recovery?', 'Cut coordination between controlled replicas, exercise conflicting operations, inspect confirmed and provisional state, restore communication, and verify one valid final allocation and normal routing.'],
        label: 'Choose per-operation behavior during a partition',
    ),
];
