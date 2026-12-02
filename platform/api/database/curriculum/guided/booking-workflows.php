<?php

$review = require __DIR__.'/support/artifact-exercise.php';
$lab = require __DIR__.'/support/design-lab.php';
$locks = ['PostgreSQL explicit locking' => 'https://www.postgresql.org/docs/current/explicit-locking.html'];
$payments = ['Stripe idempotent requests' => 'https://docs.stripe.com/api/idempotent_requests'];

return [
    '39-0' => $review(
        'A capacity check is only reliable if it still holds when the hold commits. Serialize changes through a stable shared resource, even when the query for existing holds returns no rows.',
        'Protect the final seat when two requests both see an empty hold table.',
        "Session S has one available seat and no active holds.\nA locks matching hold rows and finds none; B does the same.\nBoth try to create their own hold.\nRetries reuse a client operation ID.",
        ['Identify why an empty result may leave no row to lock.', 'Choose a lock on the session row or a guarded atomic capacity update.', 'Describe what a retry and a losing request observe.'],
        'Exactly one logical hold commits. A retry of its ID returns the recorded hold instead of consuming another seat.',
        'The session row exists even when its child holds do not.',
        'Use a shared guard that all capacity-changing paths follow. Check effective capacity while holding it and commit the hold and related effect together. Persist the operation identity under a unique scope.',
        ['Synchronize A and B on separate target-engine connections.', 'Assert one committed hold and the exact remaining capacity.', 'Retry the winning operation and verify the existing hold is returned.'],
        $locks,
        'A conference has an available last seat. Its hold lookup is empty when two independent transactions begin. The team uses a stable session row and scoped operation keys.',
        [
            ['Which row gives both transactions a common lock target?', 'The specific session’s stable row', 'It exists regardless of current holds.', 'A newly inserted hold row owned by each caller', 'The two callers would lock different rows.', 'The set of matching current hold rows', 'In this scenario that set is initially empty.'],
            ['When should remaining capacity be evaluated?', 'After acquiring the shared guard within the mutation transaction', 'That prevents acceptance based on a stale check.', 'Before requesting any lock, using the result afterward', 'Capacity may change in between.', 'After publishing confirmation to the customer', 'The decision must precede acceptance.'],
            ['Which write must be consistent with the capacity effect?', 'The hold record and its operation identity', 'The allocation and authoritative occupant must agree.', 'Only the request log record', 'It does not represent a committed hold.', 'An unrelated session’s availability cache', 'The invariant is scoped to this session.'],
            ['Which assertion detects both retries and oversell?', 'After competing and replayed requests, inspect the exact distinct committed holds', 'It catches duplicate logical effects and excessive allocation.', 'Verify both requests reached the controller', 'Arrival says nothing about allocation.', 'Verify one request took more time', 'Timing alone does not establish the outcome.'],
        ],
        ['Describe the locking, insertion, and retry order.', 'Lock the stable session guard, resolve the previously recorded operation if any, check current availability, and commit the hold and capacity effect together. Return an explicit losing outcome to other operations.'],
        ['What exact database evidence demonstrates the invariant?', 'After the competing and replayed calls finish, count active holds and confirmed allocations and verify they agree with the persisted capacity. Only one operation can win the final seat.'],
        label: 'Lock an existing resource for the last seat',
    ),
    '39-1' => $review(
        'A hold and a payment are distinct facts. When a hold expires, another customer may legally receive the allocation. A verified late payment for the expired hold must enter a refund or review path without stealing another booking.',
        'Resolve a captured payment after the original allocation was reassigned.',
        "09:02 A holds seat 18.\n09:12 A’s hold expires.\n09:13 B gets seat 18.\n09:14 A’s payment provider reports capture.\nRefund acceptance can be followed by a timeout.",
        ['Record current allocation and payment truth independently.', 'Create one linked resolution record for A’s verified charge.', 'Explain how retries determine a refund already happened.'],
        'B keeps the seat. A is recorded as paid but unallocated and has one linked refund or review resolution.',
        'The callback changes what you know about the payment. It cannot restore a previously lost allocation by itself.',
        'Handle late captured payments as an explicit exception. Keep current assigned capacity intact, record refund intent or review with stable identity, and reconcile ambiguous responses from the provider.',
        ['Expire A, reserve for B, then deliver A’s verified capture.', 'Repeat the callback and assert one resolution record.', 'Simulate a refund timeout after provider acceptance and verify stable reconciliation.'],
        $payments,
        'A ferry boarding space was reassigned after a hold expired. A confirmed late charge for the original purchaser arrives twice. The first refund attempt times out after the provider may have accepted it.',
        [
            ['What happens to the current valid allocation?', 'It remains assigned to the later accepted booking', 'The expired hold lost its capacity independently of payment.', 'It returns to the original shopper automatically', 'That violates the later valid allocation.', 'It should become shared until the payment is resolved', 'The same resource cannot be granted to both.'],
            ['What should the two callbacks create?', 'One logical late-payment resolution linked to the charge', 'They report the same underlying payment.', 'One refund per callback delivery', 'That can refund the same logical charge twice.', 'No durable state because late payments only matter to the gateway', 'The application must account for its customer’s payment.'],
            ['What can the refund timeout tell the application?', 'The outcome is uncertain and should be reconciled using the stable provider operation', 'The provider may have accepted it before the timeout.', 'The provider definitely did not accept it', 'The missing response is insufficient.', 'The original reservation is now valid again', 'The timeout does not change allocation.'],
            ['Which check protects both sides of the incident?', 'Verify the later booking persists and the original charge resolves without repeated effects', 'This examines allocation and money separately.', 'Only assert a refund response eventually had status 200', 'That does not check duplicate or allocation effects.', 'Only assert the current seat is occupied', 'It does not verify the payment resolution.'],
        ],
        ['Write the states and next actions for the two customers.', 'Keep the later valid booking confirmed or held. Record the former customer’s verified charge as paid but unallocated and route one linked refund or review. Reconcile any unknown provider result by stable reference.'],
        ['Which test proves refund processing is safe after acceptance and disconnect?', 'Configure the fake provider to accept once, then lose the reply. Retry the same operation and verify one refund, the final resolved status, and unchanged valid allocation.'],
        label: 'Resolve payment after a hold is gone',
    ),
    '39-2' => $lab(
        'Half-open intervals include their start and exclude their end. Two positive-duration appointments overlap only when each starts before the other ends. This lets a second appointment start exactly when the first ends.',
        'Allow adjacent appointments while rejecting real overlaps.',
        ['Run an appointment ending at 10:30 and one starting at 10:30.', 'Make equality at an end compatible with the half-open model.', 'Check overlap on both sides, containment, and symmetry.'],
        'Starter flags adjacent appointments as a conflict. Fixed accepts the boundary and still detects overlap.',
        'For [start,end), equality of one start with the other end is the no-overlap boundary.',
        <<<'PHP'
function overlaps(array $first, array $second): bool
{
    return $first[0] <= $second[1] && $second[0] <= $first[1];
}
$appointment = [600, 630];
echo overlaps($appointment, [630, 660]) ? 'conflict' : 'adjacent', PHP_EOL;
PHP,
        '$first[0] <= $second[1] && $second[0] <= $first[1]',
        '$first[0] < $second[1] && $second[0] < $first[1]',
        ['Adjacent appointment is allowed' => '!overlaps($appointment, [630, 660])', 'Real partial overlap is rejected' => 'overlaps($appointment, [620, 650])', 'Contained interval overlaps' => 'overlaps($appointment, [610, 615])', 'Earlier adjacent appointment is allowed too' => '!overlaps($appointment, [580, 600])'],
        ['PostgreSQL ranges and exclusion constraints' => 'https://www.postgresql.org/docs/current/rangetypes.html#RANGETYPES-CONSTRAINT'],
        'A clinic books rooms on half-open intervals, comparing normalized instants. Two clinicians can attempt overlapping intervals when no appointments yet exist for the room.',
        [
            ['Can [09:00,09:30) and [09:30,10:00) coexist?', 'Yes, the first excludes the shared endpoint', 'The second starts exactly when the first stops occupying the room.', 'No, because their textual boundaries share 09:30', 'The end is exclusive.', 'Only if one uses a different display timezone', 'Display zone does not change instants.'],
            ['What database design can enforce overlapping-range rejection directly in PostgreSQL?', 'An exclusion rule combining room identity and range overlap for eligible rows', 'It checks the actual conflict between concurrent writes.', 'A unique constraint on room and start only', 'Different start times can still overlap.', 'A required non-null end column only', 'Presence does not enforce non-overlap.'],
            ['What must be decided for a local time repeated during daylight-saving fallback?', 'How the input resolves to one of the possible instants', 'Comparisons require an unambiguous target instant.', 'Assume every repeated local time is the same instant', 'The two occurrences can have different offsets.', 'Use displayed time strings as the shared concurrency guard', 'Display strings do not protect storage mutations.'],
            ['Which concurrency fixture catches a check with no shared guard?', 'Two simultaneous overlapping requests into an initially empty room schedule', 'Neither prior read finds a conflicting row.', 'Two adjacent requests run sequentially', 'They are permitted and do not contend on the same interval.', 'One request for an occupied room', 'It checks a known conflict without overlap timing.'],
        ],
        ['Explain how interval and concurrency correctness work together.', 'Normalize to unambiguous instants and represent a half-open range. Enforce overlap at a database exclusion constraint or a serialized stable resource guard, rather than depending on a preliminary lookup.'],
        ['Give a mixed fixture for time boundaries and concurrent overlap.', 'Let a back-to-back interval start at the existing end, then separately run two overlapping requests in independent transactions. Assert adjacency allowed and no overlapping committed pair.'],
    ),
    '39-3' => $review(
        'Rescheduling changes an old allocation and a target allocation together. Check authority and target capacity before releasing the current place. When both resources live in one database, a single transaction can perform the swap.',
        'Plan one safe move when another operation wants to swap in the opposite direction.',
        "A is in session 12 and wants 19. B is in 19 and wants 12.\nEach session has another free place in this fixture.\nLocal allocations share one database; price difference can require an external provider.\nRule: no loss of the original booking if the target fails.",
        ['Acquire the two session guards in a common stable order.', 'Describe the capacity check and atomic local move.', 'Keep an external price adjustment as a staged, recoverable operation.'],
        'A and B share one lock order. Successful moves adjust both allocations consistently; a failed target check leaves the original intact.',
        'Lock order should be consistent for all callers even when the source and target are reversed.',
        'Authorize the move, lock resource guards sorted by stable ID, recheck the target, and atomically update both allocations. Where money changes externally, use a documented pending and compensation policy.',
        ['Attempt two opposite moves concurrently and observe the transaction outcomes.', 'Fill the target and verify a failed move preserves the original place.', 'Inject payment adjustment failure and verify the staged recovery policy.'],
        $locks + $payments,
        'A customer wants to move from room 50 to room 20. Another move may lock them in reverse order. Losing the original reservation on an unavailable target is forbidden.',
        [
            ['In which order should both transactions acquire guards if the convention is ascending room ID?', '20 then 50', 'The common order avoids the opposite-lock pattern.', 'Always lock the source before the target', 'Reversed moves would lock the resources in different order.', 'Always lock the target before the source', 'This also reverses order between the two moves.'],
            ['When should current target capacity be checked?', 'Under shared guards in the move transaction', 'The target can change between an early check and the write.', 'Only on the confirmation screen before the request', 'That result can become stale.', 'After releasing the original reservation and committing', 'The user could lose the original when the target is full.'],
            ['When can both allocation updates commit atomically in the stated design?', 'They are covered by one local transaction against their shared database', 'Their state can be committed or rolled back together.', 'The external payment provider is called from a database callback', 'That does not make the provider part of the DB transaction.', 'Each resource is independently committed and then compared', 'A partial move can become visible.'],
            ['Which check verifies target failure preserves the old booking?', 'Make the target unavailable during the attempted move and inspect both allocations afterward', 'It tests rollback and original ownership.', 'Assert that a move to an empty target succeeds once', 'It does not test the failure requirement.', 'Confirm only that a response returns an error code', 'The original allocation still needs a persisted-state check.'],
        ],
        ['Outline a move transaction preserving the original on failure.', 'Authorize, lock both resource guards in stable order, recheck state and target capacity, and perform the switch in the same transaction. Discard the whole change when its guarded requirements fail.'],
        ['What should a test for external price differences verify?', 'Force uncertainty or refusal after staging the move and verify the system follows its explicit retention, reconciliation, or compensation policy without charging twice or losing both bookings.'],
        label: 'Move a booking without losing the original place',
    ),
    '39-4' => $review(
        'Booking recovery covers distinct stale states. An old unpaid hold needs guarded expiry. A captured payment without allocation needs reconciliation. An old pending refund needs status verification and an explicit owner.',
        'Build a recovery checklist from a status snapshot.',
        "At 12:00\nHold A expired at 11:53 and remains held.\nPayment B is verified captured, no allocation after expiry.\nRefund C has unknown provider status for 30 minutes.\nThe provider supports stable operation references.",
        ['Assign a safe recovery action and owner to each record.', 'Use guarded state transitions even in scheduled jobs.', 'Define alerts, auditing, and evidence for a resolved item.'],
        'A expires through the allocation guard, B enters one payment-resolution path, and C is checked against the provider under its original identity.',
        'The age measure is useful only when it distinguishes states with different permitted actions.',
        'Use guarded expiry, idempotent reconciliation, and stable references. Report counts and oldest age per unresolved state. Define action thresholds and maintain auditable outcomes and escalation.',
        ['Run expiry and payment confirmation concurrently and verify the legal outcome.', 'Replay a stale payment resolution and verify one intended financial effect.', 'Force an unresolved old refund and verify an actionable alert and follow-up state.'],
        ['Google SRE monitoring distributed systems' => 'https://sre.google/sre-book/monitoring-distributed-systems/'] + $payments,
        'A booking service has aged unpaid holds, paid-unallocated bookings, and refunds waiting for a provider result. Its alert currently only reports total rows older than five minutes.',
        [
            ['What improves the alert’s usefulness?', 'State-specific counts and oldest age with an owner and action for each', 'Different states have different expected lifetimes and recovery paths.', 'One combined count for every expired and confirmed record', 'It can hide which condition requires action.', 'Only reset the common age threshold more frequently', 'It does not establish what actions are needed.'],
            ['What should expire an unpaid hold?', 'A guarded transition against the same authoritative state as normal booking changes', 'A worker can race with payment or customer actions.', 'Delete the hold without checking current state', 'That can race with a legitimate confirmation.', 'Wait for every customer to refresh their own browser', 'Expiry should be enforced server-side.'],
            ['How should a stuck refund be investigated?', 'Check the provider’s result for the original stable refund operation', 'An uncertain result can already have been accepted.', 'Always issue a new refund identity', 'It risks a second financial effect.', 'Assume timeout means denied and close the case', 'The actual outcome is still unknown.'],
            ['Which audit outcome proves the recovery job worked?', 'Known final state and exactly one intended effect for the same operation', 'The audit must verify actual state and consequences.', 'The recovery job appeared in the scheduler output', 'It may have run without resolving anything.', 'The alert was manually muted', 'Muting does not close the state.'],
        ],
        ['Write a short runbook entry for the three states.', 'Expire stale holds through the booking guard, route paid-unallocated records to the resolution policy, look up existing refund identities, and escalate unresolved records with safe audit evidence.'],
        ['Give an injected failure that verifies eventual resolution without duplicate effects.', 'Simulate provider acceptance followed by a lost response. Keep the refund pending, repeat reconciliation using the original identity, and assert one provider effect and the verified final status.'],
        label: 'Recover stale booking and refund states',
    ),
];
