<?php

$lab = require __DIR__.'/support/design-lab.php';
$review = require __DIR__.'/support/artifact-exercise.php';
$refund = ['Stripe refunds' => 'https://docs.stripe.com/refunds'];
$disputes = ['Stripe disputes' => 'https://docs.stripe.com/disputes'];
$transactions = ['Laravel database transactions' => 'https://laravel.com/docs/12.x/database#database-transactions'];

return [
    '44-0' => $lab(
        'A refund budget counts both confirmed refunds and unresolved reservations. When a refund remains pending, it already occupies part of the available budget. Claim new amounts atomically so requests cannot both act on the same remaining balance.',
        'Reject a second refund that would exceed the remaining captured amount.',
        ['Start with captured 100, refunded 30, and pending reservations of 50.', 'Deduct pending reservations from the amount available to request.', 'Verify an exact remaining claim succeeds and the next claim fails.'],
        'Starter permits a 25-unit refund. Fixed rejects it, allows an exact 20-unit refund with clean state, and then denies more.',
        'The amount a new operation may claim is smaller than capture minus confirmed refunds.',
        <<<'PHP'
function requestRefund(array &$state, int $amount): bool
{
    $available = $state['captured'] - $state['refunded'];
    if ($amount <= 0 || $amount > $available) { return false; }
    $state['pending'] += $amount;
    return true;
}
$base = ['captured' => 100, 'refunded' => 30, 'pending' => 50];
$state = $base;
$tooMuch = requestRefund($state, 25);
$afterDenied = $state;
$state = $base;
$boundary = requestRefund($state, 20);
$more = requestRefund($state, 1);
echo json_encode([$tooMuch, $boundary, $more, $state]), PHP_EOL;
PHP,
        "\$state['captured'] - \$state['refunded'];",
        "\$state['captured'] - \$state['refunded'] - \$state['pending'];",
        ['Above-cap claim rejected' => '!$tooMuch', 'Denied claim has no effect' => '$afterDenied === $base', 'Exact remaining amount succeeds' => '$boundary && $state["pending"] === 70', 'Subsequent claim is denied' => '!$more'],
        $refund + $transactions,
        'A charge captured 160. Settled refunds total 45 and unresolved reserved refunds total 75. Two valid 30-unit requests arrive from separate workflows.',
        [
            ['How much can be reserved before the two requests?', '40', 'Subtract both 45 and 75 from 160.', '115', 'That disregards pending reservations.', '85', 'That disregards settled refunds.'],
            ['How many of the two requests can be accepted?', 'One; it leaves 10 still available', 'The atomic budget prevents two claims of 30 against 40.', 'Both, since each fits the initial 40', 'One uses funds that the other cannot claim.', 'Neither, because any pending refund freezes the full balance', 'The stated policy reserves only the pending amounts.'],
            ['When may a reservation be released for a failed provider refund?', 'After verified failure under the provider and application policy', 'A timeout alone does not establish failure.', 'Immediately after a response timeout', 'The provider may have executed the refund.', 'Only after adding the amount to settled refunds', 'A confirmed failure does not count as a completed refund.'],
            ['Which regression distinguishes the budget guard from duplicate detection?', 'Race two distinct refund identities with combined request above the remaining budget', 'Distinct IDs can each be legitimate yet contend for the same capture.', 'Replay the same key twice against ample budget', 'That mainly covers idempotency.', 'Test one refund with no previous or pending amounts', 'It does not exercise the consumed budget.'],
        ],
        ['Specify the authoritative refund reservation invariant.', 'Within one captured payment and currency, confirmed refunds plus active reservations must not exceed capture. Check and claim under one atomic guard and resolve each status by stable identity.'],
        ['What should a regression inspect after one request loses?', 'Verify the remaining budget, unchanged prior refunds, and the exact persisted accepted reservation. The rejected request must not send a provider operation.'],
    ),
    '44-1' => $review(
        'A refund establishes a financial result. Physical stock returns need receipt and inspection evidence. An item that arrived may become sellable, quarantined, or written off, and the inventory movement needs an independent replay guard.',
        'Separate refund and inventory decisions for two returned items.',
        "Line A: customer refunded as a goodwill exception; no item sent back.\nLine B: parcel arrived and was inspected; product packaging is damaged.\nWarehouse policy quarantines damaged returns.\nA receipt event can be delivered twice.",
        ['Classify the financial and physical status for each line.', 'Decide which warehouse movement may post for each item.', 'Use receipt or inspection identity to handle repeated events.'],
        'A creates no inventory movement. B gets one quarantine movement and does not automatically increase sellable stock.',
        'The state that changes customer money does not establish where an item is or its condition.',
        'Use separate refund, return receipt, inspection, and inventory states. Record inventory movement from an authorized inspection decision and guard it by stable movement identity.',
        ['Verify a refund without receipt leaves inventory unchanged.', 'Verify a damaged receipt moves only to quarantine.', 'Replay inspected receipt and assert one movement.'],
        $refund + $transactions,
        'A seller refunded customer X without return. Customer Y’s item has arrived and passed inspection for resale. The system currently increments sellable stock whenever any refund succeeds.',
        [
            ['Which item can increase sellable stock under this policy?', 'Y’s received and approved item', 'The inventory rule requires receipt and inspection evidence.', 'X’s refunded item', 'There is no observed return.', 'Both items once their money paths settle', 'Payment state does not prove both items physically returned.'],
            ['What should an item classified unsafe for resale do?', 'Follow the recorded quarantine or write-off policy', 'Receipt does not make item quantity sellable automatically.', 'Increase sellable inventory before completing inspection', 'That carries unsuitable inventory in available stock.', 'Trigger a second refund in every case', 'Inventory classification does not define another refund.'],
            ['Which key best protects replay of a physical movement?', 'The authorized return/inspection identity and effect type', 'It binds the movement to a physical event.', 'The earlier payment refund ID alone', 'Physical returns can be separate from refund records.', 'The batch delivery timestamp', 'Delivery can repeat with a new timestamp.'],
            ['What should a refund-only regression assert?', 'Refund status changes and inventory totals remain unchanged', 'It distinguishes the financial and stock effects.', 'Only that refund success persisted', 'The old stock side effect could still occur.', 'Only that stock stays the same before the refund', 'The risk appears after applying the refund.'],
        ],
        ['Describe when inventory may move and which record owns that fact.', 'Move inventory after accepted warehouse evidence, scoped by return and inspection. Refund status is separately owned and does not by itself post stock changes.'],
        ['Give tests for sellable, damaged, and refund-only cases.', 'Verify resale restores one sellable unit, damaged produces only its prescribed quarantine effect, and refund-only preserves stock. Replay physical records to validate deduplication.'],
        label: 'Record financial refunds separately from returned stock',
    ),
    '44-2' => $review(
        'A partial refund should use the accepted order’s line allocations, including the original discount and tax. Specify whether shipping or fees are refunded. Allocate rounding residuals so all partial refunds reconcile to the original total under the chosen policy.',
        'Calculate a return from the original snapshot after the live catalog has changed.',
        "Accepted line A: item 2,000 cents less allocated discount 300 plus tax 170.\nAccepted line B: item 1,000 less discount 100 plus tax 90.\nShipping 400 is refundable only when all lines are returned.\nCurrent catalog prices differ. Only line A is returned.",
        ['Compute the line refund from the amounts stored at acceptance.', 'Apply the separate shipping rule.', 'State how to handle cent residuals when later refunding several partial units.'],
        'Line A receives 1,870 cents under the stated policy. Shipping is excluded for this partial return.',
        'Use original allocated amounts, and keep distinct decisions for taxes, shipping and rounding.',
        'Read immutable per-line amounts and use the accepted allocation policy. Track each refunded unit and residual cents so repeated partial refunds remain bounded and deterministic.',
        ['Change live catalog before calculating the return and confirm old amounts are used.', 'Check partial return excludes shipping under the rule.', 'Refund all units through separate calls and check totals/residuals match the full allowed amount.'],
        $refund,
        'An accepted line originally costs 1,500 cents, has an allocated discount of 200 and tax of 130. Shipping of 350 is nonrefundable for a single-line return. The current item price rose to 1,800.',
        [
            ['What line refund follows the stated rule?', '1,430 cents', 'Use the original 1,500−200+130.', '1,730 cents', 'That uses the changed catalog price.', '1,780 cents', 'That incorrectly includes shipping.'],
            ['Why retain per-line discounts rather than only the basket discount total?', 'Partial refunds need the original allocation for the particular line or unit', 'A full-order total may have several possible allocations.', 'An order can never have more than one refund', 'Partial returns can be separate operations.', 'The current price makes past allocations irrelevant', 'The accepted terms govern the refund.'],
            ['How should rounding across multiple partial returns be controlled?', 'Define deterministic unit allocations and track residual cents across the lifecycle', 'This keeps combined effects within the accepted total.', 'Round each refund independently and ignore the reconciled total', 'Independently valid-looking results can exceed the original.', 'Always choose the largest rounding residual for each request', 'That does not ensure total consistency.'],
            ['Which negative test targets the mutable-data mistake?', 'Change catalog or tax rules after acceptance and check the actual refund amount for the same line', 'The old facts and live values differ in this test.', 'Refund immediately with unchanged price rules', 'The faulty and intended implementations can agree.', 'Render a current catalog listing only', 'That does not observe refund behavior.'],
        ],
        ['Show the calculation and source fields.', 'Use existing original unit and quantity, allocated discount and tax. For this line use 1,500−200+130=1,430 cents and exclude shipping under the scenario’s policy.'],
        ['How would you test incomplete and final refunds on a three-unit discounted line?', 'Refund units separately under a fixed allocation policy, verify each incremental amount, then compare the combined cents with the full allowed refund. Replay one event to prove it does not double count.'],
        label: 'Calculate a refund from the accepted line snapshot',
    ),
    '44-3' => $review(
        'A refund timeout does not release its reservation. The provider may already have moved money. Record the outcome as unresolved and reconcile the same refund identity. Release or move the reserved amount only according to authoritative evidence.',
        'Handle a lost response from the provider after executing a requested refund.',
        "Charge captured 120.\nRefund R17 reserves 70 and sends provider key K17.\nThe provider may have accepted the refund, but response is lost.\nAnother valid request asks to reserve 60 on the same charge.",
        ['Compute what remains available while R17 is unresolved.', 'Choose an identity to use for lookup or a documented safe retry.', 'Describe distinct transitions for verified success and verified failure.'],
        'Only 50 remains available while R17 is unresolved, so the 60 request cannot reserve. Reconciliation of K17 later confirms or releases the amount exactly once.',
        'Time spent waiting does not by itself change money movement or refund capacity.',
        'Persist the refund and reserved amount with a durable identity. Resolve provider evidence outside the local reservation transaction. Apply verified success or failure under a guarded transition, preserving the amount while unknown.',
        ['Accept at the provider then discard its reply.', 'Attempt another reservation above the remaining capacity and verify denial.', 'Complete reconciliation and replay the final observation.'],
        $refund + ['Stripe idempotent requests' => 'https://docs.stripe.com/api/idempotent_requests'],
        'A merchant requests a 40 refund against a 90 payment. Network fails after transmission and before the reply. A wait timer expires after ten minutes.',
        [
            ['How much remains eligible for a separate reservation while the first is unresolved?', '50', 'The first 40 remains reserved.', '90', 'This would release the uncertain refund prematurely.', '40', 'That is reserved, not the separate remainder.'],
            ['What should expiry of a local wait timer change?', 'Move to the documented reconciliation or escalation path without inventing an outcome', 'The provider can still have processed it.', 'Release the 40 as definitively failed', 'Local timeout supplies no definitive provider evidence.', 'Allocate another identical refund under a new key', 'That can return funds twice.'],
            ['Which provider evidence informs completion?', 'Authoritative status of the original refund operation', 'The claim needs the tied business effect.', 'Any successful refund of an equal amount', 'Several refunds can share an amount.', 'A healthy response from an unrelated endpoint', 'Reachability does not settle this refund.'],
            ['What is an appropriate replay outcome after confirmed success?', 'Return the recorded success without moving the money again', 'The same refund must have one logical effect.', 'Re-release the reserved amount as additional available budget', 'Successful refunds already consume the refundable amount.', 'Create a fresh operation matching the same payment and amount', 'That is a new financial effect.'],
        ],
        ['Describe local and provider state after timeout and eventual successful reconciliation.', 'Keep the local reservation and unknown status after timeout. Check the original provider reference. On verified success mark the refund completed and account for its amount without restoring refund capacity.'],
        ['Specify a test proving the system cannot overrefund across that uncertainty.', 'Simulate after-acceptance loss of response, race another claim above the remaining amount, and confirm the original succeeds once while the second is denied.'],
        label: 'Reconcile an uncertain refund under its original identity',
    ),
    '44-4' => $review(
        'A dispute is a case with its own external identity, deadlines and money effects. It can overlap a refund request. A policy must decide how to avoid duplicate compensation while preserving evidence and independently reconciling both workflows.',
        'Investigate a pending refund and a dispute reported for the same payment.',
        "Payout provider shows refund R43 pending for 65.\nProvider also opens dispute D12 on the original 65 capture.\nEvidence submission deadline is four days away.\nLocal policy requires authorized case review for overlapping effects.",
        ['Link both workflows to the original payment and preserve separate states.', 'Identify what needs authoritative status and which actions must wait for policy review.', 'Define an evidence owner and verify final combined financial effects.'],
        'One linked case tracks dispute status and deadline. The existing refund is reconciled under its own identity while any new action follows combined-compensation policy.',
        'A new dispute is independent from the refund workflow even when both concern the same financial amount.',
        'Record case and refund identities, verify allowed actions with the provider, protect case evidence, and reconcile fees and monetary effects independently. Use guarded decisions for any additional compensation.',
        ['Simulate refund still pending when a dispute opens.', 'Verify new compensation is held or approved according to policy and existing state is preserved.', 'Compare final refund, dispute movement, fees, and ledger entries.'],
        $disputes + $refund,
        'One payment has an existing partial refund and a new full-amount dispute. The system currently closes the dispute automatically whenever it sees refund state partially refunded.',
        [
            ['What is the defect in automatic closure?', 'Partial refund does not resolve the distinct dispute case', 'The case can remain open with deadlines and financial effects.', 'Partial refunds never coexist with dispute cases', 'The scenario explicitly has both.', 'The dispute should erase the refund entry', 'Past refund evidence must remain visible.'],
            ['Which view supports a safe next action?', 'Both provider outcomes and amounts linked to the same original payment', 'Combined exposure can be evaluated without conflating records.', 'A single last-updated timestamp on the order', 'That does not establish which effects occurred.', 'Only the dispute’s amount without refund data', 'It can miss previous compensation.'],
            ['What should be tracked for evidence?', 'Case deadline, authorized access, source material and accountable owner', 'The evidence itself may be sensitive and the response time bounded.', 'Every original customer record in an unrestricted log', 'This is broader than the case’s need.', 'Only whether someone opened the dispute screen', 'That does not prove submissions or deadlines.'],
            ['Which regression tests financial closure?', 'Replay both kinds of provider notices and verify each resulting effect and combined reconciliation', 'Both workflows can produce independent amounts and repeats.', 'Only verify the dispute’s UI now says closed', 'That does not show actual movements.', 'Compare only the refund amount to the original order total', 'It omits the dispute, fees and reversals.'],
        ],
        ['Design an overlap case review procedure.', 'Link refund and dispute to the same capture, check separate provider outcomes and deadlines, preserve authorized evidence, and decide any additional action using the joint compensation policy. Reconcile actual money effects at closure.'],
        ['Which test demonstrates the two workflows do not duplicate compensation?', 'Combine an already executed partial refund with an overlapping dispute and replay notices. Verify each independently approved ledger effect exactly once and reconcile the total against provider records.'],
        label: 'Track an overlapping dispute and refund separately',
    ),
];
