<?php

$lab = require __DIR__.'/support/design-lab.php';
$review = require __DIR__.'/support/artifact-exercise.php';
$db = ['Laravel database transactions' => 'https://laravel.com/docs/12.x/database#database-transactions'];
$queues = ['Laravel jobs and database transactions' => 'https://laravel.com/docs/12.x/queues#jobs-and-database-transactions'];

return [
    '38-0' => $review(
        'Before writing a controller, describe the customer outcome, actors, authoritative state, and failure rules. For paid capacity, settle when a place becomes held, when payment confirms it, when the hold expires, and what happens if a payment result arrives late.',
        'Write a small feature design for reserving a prepaid workshop seat.',
        "Workshop has 12 places.\nCustomer gets a 10-minute hold before paying.\nSupport can view unresolved payments.\nNo double confirmed seat, no charge should remain without an explicit resolution path.\nProvider can report payment asynchronously.",
        ['List customer, payment integration, and support responsibilities.', 'Draft a state table with capacity and payment invariants and ownership.', 'Write acceptance cases for expiry, duplicate notification, and captured payment after hold expiry.'],
        'The design says precisely what is accepted, who owns each decision, and how normal, expired and uncertain results are reconciled.',
        'Write decisions the schema needs to represent before choosing columns or routes.',
        'Describe the states, transitions, authority, capacity, deadlines, idempotency, and recovery path. Use concrete acceptance cases to make the behavior testable before selecting transport or schema details.',
        ['Hold an available seat and complete timely payment.', 'Expire an unpaid hold and return its capacity.', 'Deliver a late captured payment and verify the defined refund or exception path without automatically rebooking.'],
        ['NASA requirement definition and verification' => 'https://www.nasa.gov/reference/system-engineering-handbook-appendix/'] + $db,
        'A museum sells timed entry for 30 visitors. A slot hold is valid for six minutes, payment completes asynchronously, and customer support handles ambiguous callbacks.',
        [
            ['Which requirement should be settled before choosing tables?', 'Which states consume capacity and what payment can confirm from each state', 'The schema must represent the authoritative reservation rules.', 'Only whether the controller should use singular or plural names', 'Naming does not resolve capacity or payment behavior.', 'Whether availability can be computed exclusively from provider totals', 'Provider payments alone do not describe holds and released places.'],
            ['Which actor may report payment but should not solely own capacity?', 'The payment provider', 'It owns payment status, while the booking system decides allocation.', 'The booking system through the allocation rule', 'That is the stated capacity authority.', 'The visitor viewing their receipt', 'A viewer does not report verified payment.'],
            ['Which unresolved decision is exposed by an accepted payment after hold expiry?', 'Whether to refund or reconcile the payment without exceeding capacity', 'The late confirmation crosses the expiry and payment boundaries.', 'Whether the slot must always reopen publicly', 'Its capacity may already have been assigned.', 'Whether to convert a timeout into a confirmed charge immediately', 'A timeout does not confirm a payment.'],
            ['Which acceptance check proves the critical overlap behavior?', 'Compete for the last capacity and inspect committed holds/confirmations', 'It checks actual allocatable state where conflict matters.', 'Only load a fully booked screen', 'The overlap is never exercised.', 'Only verify a valid payment for a large empty slot', 'Capacity contention does not arise.'],
        ],
        ['Write the main paid-booking requirements you would agree before schema design.', 'Define actors and authoritative outcomes, when holds consume capacity, how payment moves a booking, expiry and late results, duplicate handling, and support ownership. Give acceptance examples for each.'],
        ['Which test demonstrates an exception can be recovered without allocating an unavailable place?', 'Expire a held place, assign it elsewhere, then inject a valid late payment result. Verify the first booking stays unconfirmed and the payment enters the approved refund or reconciliation flow.'],
        label: 'Specify paid booking before creating the controller',
    ),
    '38-1' => $review(
        'A local database cannot roll a separate provider’s operation back. Holding local locks during a slow network call can also exhaust capacity. Persist the intent and outbox together, send through a worker, and distinguish an uncertain timeout from a known rejection.',
        'Repair checkout that holds a seat lock while asking a gateway to charge.',
        "BEGIN; lock seat; insert booking; call payment gateway.\nGateway accepts but reply is lost.\nLocal timeout rolls back the booking.\nNo durable payment reference was saved before the call.",
        ['Explain why a database rollback does not resolve the external effect.', 'Move provider delivery out of the seat transaction while preserving the intent durably.', 'Define an identity and status lookup for ambiguous payment outcomes.'],
        'Reservation state and payment intent commit together. A worker uses the stable reference, and uncertainty can be reconciled without silently charging again.',
        'Shorten the lock lifetime but keep the ability to recover from a crash between transaction and payment delivery.',
        'Commit a booking state and outbox row in one local transaction. Use an idempotency key appropriate to the provider and resolve timeouts by replay or lookup per contract. Reconcile late charges through an agreed state transition.',
        ['Roll back the local transaction and verify no committed outbox item can be processed.', 'Crash after commit before delivery and verify the worker finds the durable work.', 'Simulate acceptance before timeout and verify safe reconciliation with the same logical operation.'],
        $db + $queues + ['Stripe idempotent requests' => 'https://docs.stripe.com/api/idempotent_requests'],
        'An application calls a payment gateway inside a database transaction. The provider accepted a request, but the local client timed out and rolled back the order.',
        [
            ['What did the local rollback undo?', 'Participating database changes only', 'The provider owns its independent payment state.', 'The provider charge automatically', 'There is no shared transaction between the two.', 'Only the HTTP client’s timeout setting', 'That setting is not the durable order mutation.'],
            ['What should be persisted atomically before sending?', 'The pending order and durable payment intent or outbox record', 'A worker can recover the intended operation after local commit.', 'Only a log line after the gateway responds', 'It leaves no durable intent if the response is lost.', 'A confirmed order before any payment authority exists', 'That misstates unresolved payment.'],
            ['What should the retry use to address an ambiguous acceptance?', 'The stable provider identity and the defined replay or status lookup', 'It lets the system resolve the original operation.', 'A fresh payment identity for every timeout', 'It can create a second logical payment.', 'The order’s temporary UI view ID', 'A display identifier does not establish provider operation identity.'],
            ['What critical effect is improved by removing the network call from the transaction?', 'Local locks are held for a bounded local write rather than remote wait', 'Other reservations no longer wait for provider latency under that lock.', 'The provider is guaranteed never to time out', 'External failures can still happen.', 'No payment state needs persistence', 'Durable intent remains central to recovery.'],
        ],
        ['Give a sequence for order, outbox, provider, and response handling.', 'Persist pending order and outbox atomically. Process committed work with a stable provider key. Mark known outcomes and reconcile ambiguous responses without allocating a second operation.'],
        ['Which injected failures verify both sides of the commit boundary?', 'Force rollback before a local commit and check no committed event exists. After a successful commit, interrupt the worker before and after provider acceptance and verify delivery resumes safely.'],
        label: 'Separate local commitment from payment delivery',
    ),
    '38-2' => $lab(
        'A transition contract checks the current state, authority, and business guards before deciding the new state. A duplicate valid notification may be a stable no-op, but an expired booking cannot be confirmed by the ordinary path.',
        'Require a live hold before booking confirmation and make duplicate paid notifications harmless.',
        ['Run paid confirmation from held, expired, and confirmed states.', 'Confirm only held bookings and distinguish duplicates from late outcomes.', 'Verify an unverified payment still cannot confirm a valid hold.'],
        'Starter confirms an expired booking. Fixed sends that outcome to the late-payment path and reports repeated confirmation without a second effect.',
        'Payment validity is necessary. Check whether the current booking state also allows confirmation.',
        <<<'PHP'
function confirm(string $state, bool $paymentVerified): array
{
    if (!$paymentVerified) { return [$state, 'payment rejected']; }
    return ['confirmed', 'emit confirmation'];
}
$normal = confirm('held', true);
$repeat = confirm('confirmed', true);
$late = confirm('expired', true);
$unknown = confirm('held', false);
echo json_encode([$normal, $repeat, $late, $unknown]), PHP_EOL;
PHP,
        "return ['confirmed', 'emit confirmation'];",
        <<<'PHP'
return match ($state) {
        'held' => ['confirmed', 'emit confirmation'],
        'confirmed' => ['confirmed', 'already confirmed'],
        default => [$state, 'requires reconciliation'],
    };
PHP,
        ['Active verified hold confirms' => '$normal === ["confirmed", "emit confirmation"]', 'Duplicate confirmation has no new effect' => '$repeat === ["confirmed", "already confirmed"]', 'Expired booking stays expired' => '$late === ["expired", "requires reconciliation"]', 'Unverified payment cannot confirm' => '$unknown === ["held", "payment rejected"]'],
        $db,
        'A verified asynchronous payment references a particular held ticket. The ticket may be active, expired, or already confirmed. The team will run two callback workers concurrently.',
        [
            ['What should an expired ticket do on a late, verified charge?', 'Keep its expired booking state and route the charge to explicit reconciliation', 'Payment is valid but the ordinary capacity guard is no longer satisfied.', 'Confirm it because payment verification covers capacity', 'Payment status is independent of allocation rights.', 'Treat the charge as certainly declined', 'Its verified acceptance is part of the evidence.'],
            ['What must happen when two workers try the allowed transition at once?', 'Atomic state and effect guards allow one new confirmation', 'A read-only check by both workers can race.', 'Both may emit distinct confirmation events for the same booking', 'The required logical effect is singular.', 'The provider chooses which database transaction wins', 'The application owns durable booking state.'],
            ['Which data should the transition validate before accepting the event?', 'Verified provider identity, booking reference, amount/currency and current state as applicable', 'The event must match this authorized operation and its guards.', 'Only whether an event field says paid', 'A status field alone does not establish authority or matching data.', 'Only whether the callback arrived before the next web request', 'Request ordering is not a verification rule.'],
            ['Which regression distinguishes valid repeat and illegal new confirmation?', 'Replay the same verified notification and inspect one emitted logical effect, then test verified late payment', 'The two undesired paths have different outcomes.', 'Send a signed callback only once', 'It avoids repeats and invalid states.', 'Compare charge amount without opening the booking', 'It does not establish capacity and state behavior.'],
        ],
        ['Write a transition row for active held and expired bookings.', 'On a verified matching payment, active held becomes confirmed with one durable effect. Expired stays expired and enters payment reconciliation. Already confirmed legitimate repeats return the recorded outcome.'],
        ['Which concurrent test proves the effect is atomic and repeat safe?', 'Start from an active hold and deliver equivalent verified notifications simultaneously. Assert one transition and one durable confirmation effect with consistent final state.'],
    ),
    '38-3' => $review(
        'An oversell guarantee must hold where the competing writes meet. A shared conditional update can grant a hold only while capacity remains. Include holds and confirmations in the authoritative capacity calculation and expire holds consistently.',
        'Review a two-session interleaving for a slot with one remaining unit.',
        "A reads remaining=1. B reads remaining=1.\nA creates a hold and writes remaining=0.\nB creates a different hold and also writes remaining=0.\nBoth cases can become confirmed concurrently.",
        ['Explain why the final counter of zero does not establish a correct allocation.', 'Write a conditional allocation update or choose a transaction lock around a truthful current count.', 'Test simultaneous holds, expiry release, and late confirmation.'],
        'One hold succeeds and one receives unavailable. The durable count and hold records agree under the chosen guard.',
        'Check both the capacity counter and every record that occupies a unit.',
        'Use one authoritative update or lock scope for competing allocations. Persist the hold in the same transaction, condition expiry and confirmation on current state, and observe duplicate/retry behavior.',
        ['Run two actual target-engine transactions with synchronized contention.', 'Assert one committed hold, zero remaining, and a defined losing response.', 'Expire the hold and verify a late payment cannot overbook a subsequent valid hold.'],
        $db + ['Laravel pessimistic locking' => 'https://laravel.com/docs/12.x/queries#pessimistic-locking'],
        'For a single slot, an update uses `remaining=remaining-1 WHERE slot_id=? AND remaining>0`. Creating the resulting hold happens in the same transaction. Two buyers request the last place.',
        [
            ['What does a zero-row capacity update mean?', 'This request did not acquire a unit', 'The current conditional guard did not allow the change.', 'It acquired a free unit without changing remaining', 'A successful allocation must have its intended atomic effect.', 'It should create a hold and reconcile the counter later', 'That would violate durable consistency.'],
            ['Why create the hold in the same transaction?', 'A failed hold insert must not leave capacity consumed without a matching hold', 'The counter and occupant are one state change.', 'The check can then be moved outside storage entirely', 'The database is still the shared authority.', 'Because the provider can then be rolled back with the slot', 'Provider effects are outside the local DB transaction.'],
            ['What should expiry and a late callback compete on?', 'The current authoritative hold state under a guarded transition', 'Each decision must observe or serialize the same relevant state.', 'The first front-end timer that fires', 'Browser timers do not establish committed state.', 'The textual sort order of provider references', 'That ordering does not define allocation authority.'],
            ['Which evidence detects the lost-occupancy bug in the starter?', 'Assert both remaining capacity and number of committed active holds', 'Either count alone can miss disagreement.', 'Assert only that the counter is not negative', 'The counter can be zero while two holds exist.', 'Assert only that both HTTP calls finished', 'Completion does not prove valid allocation.'],
        ],
        ['Define the capacity invariant and a guarded write boundary.', 'Active holds plus confirmations cannot exceed the slot capacity. Reserve capacity under a shared conditional write or lock and record the matching hold atomically.'],
        ['Propose a regression for expiry racing confirmation.', 'Synchronize expiry release and verified confirmation on one hold. Confirm only the transition allowed by the final guarded state, and verify total occupancy and payment resolution.'],
        label: 'Prove a paid booking cannot oversell',
    ),
    '38-4' => $review(
        'A pending state is operable when someone owns its deadline, alerts describe actionable age or failure, retries preserve identity, and stakeholders can reconcile uncertain outcomes without editing data blindly.',
        'Draft the operations criteria for payment-intent records stuck in pending.',
        "Normal provider response: under two minutes.\nAt 14:05, 22 pending payments are older than 15 minutes, each with a stable provider reference.\nSupport can view state, operators own reconciliation, and normal retries are bounded.",
        ['Define metrics that show volume and age separately.', 'Set an alert and give its owner a safe lookup and reconciliation workflow.', 'Specify which state changes should be audited and which evidence closes an exception.'],
        'An on-call owner can identify old entries, check provider state, and reconcile or escalate safely. The audit trail shows how each case ended.',
        'Pending is a real state with a deadline, not a label that hides the lack of an outcome.',
        'Track state age and counts, document expected completion and stale thresholds, use stable references for status checks and repeatable recovery, and retain safe audited decisions.',
        ['Inject a provider delay and verify the stale alert triggers at the chosen threshold.', 'Replay resolution using the saved reference and verify no duplicate charge.', 'Verify resolved entries leave the pending queue and actions are auditable.'],
        ['Google SRE monitoring distributed systems' => 'https://sre.google/sre-book/monitoring-distributed-systems/'] + $queues,
        'A delivery-confirmation workflow owns pending records. Backlog count stays 12 for ten minutes, but the oldest unconfirmed record grows from 30 seconds to 11 minutes. Normal completion takes under one minute.',
        [
            ['Which signal identifies a specific stale-work problem?', 'Age of the oldest pending record compared with its completion objective', 'Flat count can hide records that never progress.', 'The count alone with no time dimension', 'It does not show how long an item has been pending.', 'Only the number of newer records inserted', 'New arrival activity does not resolve old work.'],
            ['What should a safe recovery runbook start from?', 'Look up the original durable operation identity and confirmed provider outcome', 'Actions must reconcile the same logical operation.', 'Create a new operation for every old record', 'That may duplicate external effects.', 'Mark every old record as complete without evidence', 'This hides unresolved outcomes.'],
            ['Which alert detail helps the receiver act?', 'The affected state, age threshold, owner, and link to an approved runbook', 'The alert connects signal to an actionable response.', 'Only a fleet-wide uptime number', 'It does not identify the pending workflow.', 'The complete underlying customer payload', 'Extra data can be sensitive and is not needed for routing the alert.'],
            ['Which result verifies recovery rather than mere alert silence?', 'Pending age returns below threshold and affected records have verified final outcomes', 'Both metrics and individual state matter.', 'Disable the alert rule', 'That changes notification, not state.', 'Wait until total traffic falls after hours', 'Older records may still be unresolved.'],
        ],
        ['Write a brief on-call procedure for an unexpectedly old pending record.', 'Identify the record and stable reference, observe local state and provider status, apply the approved repeatable reconciliation, audit the outcome, and escalate unresolved cases.'],
        ['How would you rehearse the exception workflow?', 'Inject a confirmed provider outcome the worker did not record, let the stale alert fire, and verify the operator procedure records the correct final state without repeating the provider operation.'],
        label: 'Make pending workflows operable',
    ),
];
