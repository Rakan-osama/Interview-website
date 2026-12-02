<?php

$review = require __DIR__.'/support/artifact-exercise.php';
$lab = require __DIR__.'/support/design-lab.php';
$transfers = ['Stripe separate charges and transfers' => 'https://docs.stripe.com/connect/separate-charges-and-transfers'];
$payouts = ['Stripe payout reconciliation' => 'https://docs.stripe.com/reports/payout-reconciliation'];
$constraints = ['PostgreSQL uniqueness constraints' => 'https://www.postgresql.org/docs/current/ddl-constraints.html'];

return [
    '46-0' => $review(
        'A marketplace payment can be allocated across seller payable and platform revenue. Preserve the accepted split and commission rule. Provider processing fees and payout movement are separate facts whose accounting depends on the agreed responsibility.',
        'Reconstruct a 100-unit sale with platform commission and provider fee.',
        "Buyer gross: 100.\nCommission snapshot: 10 owed to platform.\nSeller allocation: 90.\nProvider subtracts a fee of 3 from marketplace funds; platform bears this fee.\nPayout to seller is still pending.",
        ['Show how the charge is allocated before the provider fee.', 'Track platform revenue, provider expense, and seller payable independently.', 'Explain why the payout statement does not redefine the original split.'],
        'Gross 100 splits into seller payable 90 and commission 10. The distinct platform fee expense of 3 does not reduce the seller’s 90 in this policy.',
        'Distinguish what was agreed with the seller from what the provider deducts from the platform.',
        'Store immutable gross and allocation components, their currency and rule versions. Reconcile provider fee and settlement records separately and retain seller payable until its approved lifecycle advances.',
        ['Verify allocations reconcile to gross under the accepted version.', 'Change commission afterwards and verify the existing order remains unchanged.', 'Check payout-report net, fee and seller payable agree under the policy.'],
        $transfers + $payouts,
        'An order contains USD 250 gross. The seller earns USD 215, the platform commission is USD 35, and the separately measured USD 7 processing fee is borne by the platform. A future order uses a new commission rate.',
        [
            ['What is the seller payable for the original order?', 'USD 215', 'The original allocation determines entitlement and the platform bears the processing fee.', 'USD 208', 'That incorrectly charges the provider fee to the seller.', 'USD 243', 'That omits the agreed platform commission.'],
            ['Which fact must a later refund or correction use?', 'The stored original allocation and commission terms', 'A later rule version does not redefine the original transaction.', 'The most recently published marketplace fee', 'It applies to newer transactions under policy.', 'The provider’s net payout alone', 'That includes independent fee and payout effects.'],
            ['Which boundary owns the provider fee?', 'A distinct expense or allocation under the agreed responsibility', 'It is separate from the gross seller/platform split.', 'The seller’s allocation by default in every marketplace', 'Responsibility depends on the agreement.', 'The order’s gross amount as a replacement for commission', 'Gross and expenses remain separate facts.'],
            ['Why track seller payable independently of confirmed payout?', 'An obligation can exist before cash goes to the seller', 'Settlement eligibility and external payout occur later.', 'Payable and payout always appear at the same instant', 'The lifecycle can include delay and holds.', 'To increase the seller’s payout each time the journal is read', 'Reading an obligation does not create a new effect.'],
        ],
        ['Write the split and fee accounting facts for the order.', 'Record gross USD 250, seller payable USD 215, platform commission USD 35, and separate provider expense USD 7 under the chosen accounting policy. Retain original allocation version.'],
        ['What fixture checks the correction uses historical terms?', 'Change the commission rule after the order is committed, then process a correction and verify its allocation uses the original order’s saved terms.'],
        label: 'Model gross, seller allocation, commission, and fees',
    ),
    '46-1' => $review(
        'Successful collection funds an order, but a seller may become eligible for payout only after delivery, a return window, onboarding, and risk checks. Eligibility calculates payable scope. External execution moves the approved funds.',
        'Compute which seller allocations are eligible for a scheduled payout.',
        "Order A allocation 70: paid and delivered, return window still open.\nOrder B allocation 40: all windows closed, but 10 under a risk reserve.\nSeller onboarding is verified.\nPolicy pays only eligible amounts outside their reserve.",
        ['Identify which payment and delivery facts are insufficient alone.', 'Compute the eligible total under the stated policy.', 'Separate a settled allocation claim from a provider payout result.'],
        'The eligible amount is 30. The other amounts remain pending or reserved until the documented requirements change.',
        'Work from each allocation’s eligibility evidence and exclusions, not just paid totals.',
        'Compute eligibility from the current verified fulfillment, return, reserve and account requirements. Atomically claim the eligible portion before starting payout and reconcile provider outcomes independently.',
        ['Verify paid-but-ineligible allocation stays outside a payout batch.', 'Verify the reserved portion is withheld.', 'Run the eligible calculation again after settlement and confirm no second claim.'],
        $transfers + ['Stripe connected account payout schedules' => 'https://docs.stripe.com/connect/manage-payout-schedule'],
        'Two seller allocations of 80 and 60 are paid. Only the second finished its return window. Of that second allocation, 15 is reserved. All other seller requirements pass.',
        [
            ['What is eligible now under this policy?', '45', '60 is eligible before its 15 reserve deduction.', '140', 'That treats all paid allocations as immediately eligible.', '125', 'That deducts reserve but ignores the return window.'],
            ['What separate state should a successful eligibility calculation create?', 'A durable allocation claim or payout preparation under its scope', 'The calculation is separate from the later provider result.', 'An irrevocably confirmed payout from the external bank', 'No external evidence was produced by the local calculation.', 'A second order payment for both allocations', 'The orders already have their payment facts.'],
            ['What if the seller’s payout onboarding requirements fail before execution?', 'Apply the current policy and prevent payout until permitted', 'Eligibility and execution can require distinct checks.', 'Execute because collection is already successful', 'Payment success does not prove beneficiary eligibility.', 'Erase existing seller allocations', 'The underlying obligations still require accurate records.'],
            ['Which test catches paying too early after capture?', 'Capture an order with an open return window and verify it is not claimed', 'The eligibility check must use that non-payment condition.', 'Use only an order with every condition already satisfied', 'Both policies may pay it.', 'Assert the provider token is configured', 'Integration setup does not test eligibility.'],
        ],
        ['Describe eligible amount calculation and payout proof separately.', 'Check delivery, return deadlines, reserves and seller standing for each allocation. Claim eligible funds durably. Then execute and reconcile the actual payout under its stable identity.'],
        ['Describe a test for reserve release without duplicate payment.', 'Pay the eligible unreserved portion, release the remaining reserve under policy, and run selection again. Verify only the newly eligible amount enters a later payout.'],
        label: 'Distinguish collection from seller payout eligibility',
    ),
    '46-2' => $lab(
        'A settlement batch and its allocation claims are local obligations. Two workers can select the same eligible allocation. Use a unique allocation claim and commit it with the batch item. A retry reads the existing claim.',
        'Repair a local model that pays one allocation through two independent batches.',
        ['Apply selection of the same allocation from batch A and batch B.', 'Resolve an existing allocation claim before appending a batch item.', 'Verify a different allocation can still join batch B.'],
        'Starter puts allocation 71 in both batches. Fixed associates it only with A, while B receives allocation 73.',
        'Use allocation identity for exclusivity across batches, even when their batch identities differ.',
        <<<'PHP'
function claim(array &$state, int $allocation, string $batch): string
{
    $state['claims'][$allocation] = $batch;
    $state['items'][$batch][] = $allocation;
    return $batch;
}
$state = ['claims' => [], 'items' => []];
$first = claim($state, 71, 'A');
$second = claim($state, 71, 'B');
$again = claim($state, 71, 'A');
$other = claim($state, 73, 'B');
echo json_encode($state), PHP_EOL;
PHP,
        "\$state['claims'][\$allocation] = \$batch;",
        <<<'PHP'
if (isset($state['claims'][$allocation])) {
        return $state['claims'][$allocation];
    }
    $state['claims'][$allocation] = $batch;
PHP,
        ['Original claim wins' => '$first === "A" && $state["claims"][71] === "A"', 'Second batch resolves original claim' => '$second === "A"', 'Same-batch replay adds no item' => '$again === "A" && $state["items"]["A"] === [71]', 'Different allocation still joins B' => '$other === "B" && $state["items"]["B"] === [73]'],
        $constraints + $payouts,
        'Two payout batch workers select the same eligible allocation X. Both can read before either commits. Each batch has its own identity.',
        [
            ['What must be unique across batches?', 'The settlement claim for allocation X', 'A batch-scoped uniqueness rule alone cannot stop the second batch.', 'Only each pair of batch ID and allocation ID', 'Both batches could legitimately hold one identical allocation by this index.', 'Only the payout run date', 'Distinct valid batches can share a date.'],
            ['What should commit together?', 'Allocation claim and corresponding batch item', 'A crash should not leave one without the other.', 'Claim now, unrelated append later without recovery', 'Then an allocation may be permanently marked claimed without an item.', 'Provider confirmation before local eligibility is recorded', 'That reverses the required coordination.'],
            ['What should the losing concurrent worker observe?', 'The existing claim or a documented already-claimed result', 'The uniqueness boundary identifies the one logical allocation.', 'Automatically allocate a new identifier for the same amount', 'That can repeat the seller payout.', 'Modify the winner’s batch without checking authority', 'It changes an existing decision without justification.'],
            ['Which failure test distinguishes the naive precheck from durable protection?', 'Synchronize workers after both select X, then let both try to commit', 'Both can pass before the actual shared guard is applied.', 'Run one worker on an empty report', 'No claim conflict occurs.', 'Use two workers processing unrelated sellers', 'They may not contend for the same allocation.'],
        ],
        ['Propose schema and transaction constraints for the batch process.', 'Use an agreed unique settlement claim identity per allocatable amount and insert it in the same transaction as its batch item. Resolve uniqueness conflict by reading the existing outcome.'],
        ['What should a retry after local commit verify?', 'Repeat selection and claim after a simulated crash. Assert one committed item linked to X and no claim-only or item-only state.'],
    ),
    '46-3' => $review(
        'A buyer refund after seller payout changes obligations through new linked operations. Use the original split. Depending on policy, the seller share can come from a reserve, later receipts, a receivable, or an approved loss path.',
        'Construct a correction after a seller payout has already settled.',
        "Original purchase gross 100, seller 90, platform fee 10.\nSeller payout settled.\nBuyer is owed a 40-unit partial refund.\nOriginal split applies proportionally in this fixture.\nSeller reserve contains 15 recoverable units.",
        ['Calculate the seller and platform shares of the refund.', 'Apply the seller reserve and identify the remaining recovery or receivable.', 'Keep the posted original payment and payout intact.'],
        'The buyer refund is 40. Original split attributes 36 to seller recovery and 4 to platform commission reversal. Fifteen from reserve leaves 21 to handle under the approved policy.',
        'Start with original allocations before considering who presently has the funds.',
        'Record a new buyer refund and linked corrections that preserve original allocation. Apply the documented seller and platform policy, then verify provider movements and status without erasing posted history.',
        ['Verify historical split applies after a commission change.', 'Check seller reserve, remaining recovery, and refund state reconcile.', 'Replay a provider callback and verify no duplicate correction.'],
        $transfers + $payouts,
        'An original sale is 200, with 150 seller and 50 commission. The seller has already been paid and the buyer now receives a 60 refund. The refund follows the original 75/25 split.',
        [
            ['How much of the refund belongs to the seller side?', '45', '75% of the 60 refund is 45.', '60', 'That ignores the platform share.', '15', 'That is the commission share.'],
            ['How should the original seller payout be represented after the refund?', 'Keep its record and post a separately linked correction or recovery', 'The payout occurred and remains historical truth.', 'Delete it so the recent balance is easier to compute', 'It would hide actual external movement.', 'Change its original amount to the net after refund', 'That conflates separate events.'],
            ['What governs seller recovery when available reserve is too small?', 'The agreed recovery, receivable, offset, or loss policy', 'The system must not invent an unauthorized debit.', 'Always deduct an arbitrary amount from another seller', 'That would violate ownership.', 'Always mark the entire recovery settled', 'It may still be unresolved.'],
            ['What evidence proves the combined outcome?', 'Linked entries plus verified refund, payout and recovery records and amounts', 'The parts must reconcile while retaining their original identities.', 'Only show the buyer’s refund email', 'That cannot prove seller recovery or provider state.', 'Only compare the latest balance with the original gross', 'Other obligations and movement can affect the result.'],
        ],
        ['Explain the two transactional histories after the buyer refund.', 'Keep the original sale and seller payout as posted. Record separate buyer refund and seller/platform correction for the original allocation. Apply approved seller recovery and reconcile actual movements.'],
        ['Give a regression for refund after payout with a later commission change.', 'Change the commission schedule after a paid order. Process its partial refund and assert original share amounts, unchanged historic records, correct reserve use, and one logical correction under replay.'],
        label: 'Correct seller allocations after a settled payout',
    ),
    '46-4' => $review(
        'Payout approval must authorize the actual amount and destination executed. Bind it to a verified beneficiary version and immutable request fingerprint. If the beneficiary changes, pause the old approval and apply the required reapproval policy.',
        'Review a payout whose beneficiary changes after approval.',
        "Payout K: seller S, USD 500, verified beneficiary version 4.\nMaker M creates the request and Checker C approves its exact fingerprint.\nSeller updates the beneficiary to version 5 before execution.\nPolicy mandates reapproval when the execution beneficiary differs.",
        ['Identify which version the approval covers.', 'Decide what happens if the execution would use the newer destination.', 'Record safe approval and routing identity without exposing full account details.'],
        'The operation cannot silently pay version 5 with approval for version 4. It waits for the required policy decision or reapproval.',
        'A mutable seller record and the verified execution beneficiary must not collapse into one implicit lookup.',
        'Snapshot the verified beneficiary version and bind approval to seller, amount, currency and payout identity. Recheck policy at execution and reject changed approved facts. Use one logical provider operation and a minimal audit trail.',
        ['Approve a payout, change beneficiary, then attempt execution.', 'Approve the applicable version under policy and verify it routes exactly once.', 'Inspect the audit record for actor, version, fingerprint and effect without raw account details.'],
        $payouts + ['Laravel authorization policies' => 'https://laravel.com/docs/12.x/authorization'],
        'A finance team approved USD 1,200 for seller S and beneficiary b7. Before the scheduled worker runs, seller S replaces its account with b8 under a policy requiring fresh approval for beneficiary changes.',
        [
            ['Can the worker pay b8 under the original approval?', 'No; the approval does not cover b8', 'The approved beneficiary is an immutable part of the operation.', 'Yes if seller ID is still S', 'The destination changed despite the same seller.', 'Yes if the currency remains USD', 'Matching currency is insufficient.'],
            ['Which fields should the approval bind?', 'Payout identity, seller, verified beneficiary version, amount and currency', 'They define what may actually execute.', 'Only the approved amount', 'Two beneficiaries can receive an equal amount.', 'Only the maker’s name and creation time', 'They do not identify the approved financial effect.'],
            ['What should a repeated valid execution attempt do?', 'Use the same logical payout and existing provider identity', 'It avoids multiple payouts for one authorization.', 'Generate a new approved operation automatically', 'That changes the authorization and effect.', 'Change the beneficiary to the latest verified value on every retry', 'A retry must not silently alter approved contents.'],
            ['Which evidence helps investigate a blocked execution?', 'Versioned approval, actor references, considered beneficiary version and denial reason', 'This shows the control without exposing raw account data.', 'Only the date the bank detail changed', 'It omits the approval/effect relationship.', 'Only a generic pending state', 'It does not reveal why the guard stopped execution.'],
        ],
        ['Specify what gets verified before execution and on an edit.', 'Verify current authority, bound payload and beneficiary version, and stable payout identity. Any mutation of approved facts requires the prescribed reapproval and cannot reuse the original authorization.'],
        ['Give a regression for stale approval and legitimate retry.', 'Approve b7 and attempt substitution of b8, expecting no payout. Approve b8 under policy, retry the exact request, and verify one provider payout and a clear audit trail.'],
        label: 'Bind payout approval to a verified beneficiary version',
    ),
];
