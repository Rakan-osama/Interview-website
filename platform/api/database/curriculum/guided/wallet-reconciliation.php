<?php

$lab = require __DIR__.'/support/design-lab.php';
$review = require __DIR__.'/support/artifact-exercise.php';
$ledger = ['TigerBeetle financial accounting' => 'https://docs.tigerbeetle.com/coding/financial-accounting/'];
$payouts = ['Stripe payout reconciliation' => 'https://docs.stripe.com/reports/payout-reconciliation'];

return [
    '42-0' => $review(
        'A withdrawal reserves spendable funds, then can move the platform’s obligation from a wallet liability to a payout payable. When settlement is verified, reducing payable and cash records the external movement. Returns and failures have separate entries and lifecycle rules.',
        'Post the stages of an 80-unit withdrawal in a simplified single-currency ledger.',
        "Wallet balance is 120.\nRequested withdrawal is 80.\nReservation reduces availability before dispatch.\nPayout becomes payable when approved for dispatch.\nBank settlement later confirms the external cash moved.",
        ['Compute availability while funds are reserved.', 'Write the reclassification journal and the cash-settlement journal separately.', 'Explain how a subsequent bank return would preserve the original history.'],
        'Availability drops to 40. At reclassification, debit wallet liability and credit payout payable by 80. At verified settlement, debit payout payable and credit cash by 80.',
        'A pending payout is a liability transition. It is not yet a confirmed cash movement.',
        'Reserve current funds, record the payable and original operation identity, and apply the verified bank movement as a separate balanced entry. Handle failure or return through the applicable linked journals.',
        ['Verify no settlement cash entry before provider evidence.', 'Assert each journal balances and the liability transitions agree with the operation.', 'Replay settlement and verify one cash effect.'],
        $ledger + $payouts,
        'A wallet reserves 60 for a withdrawal. Approval reclassifies wallet liability into payout payable. The bank confirms settlement the next day. This fixture ignores fees.',
        [
            ['What is debited on the reclassification?', 'Wallet liability', 'The amount owed in the wallet decreases as payout payable increases.', 'Cash asset', 'Cash does not move yet in this model.', 'Payout payable', 'It grows on the credit side.'],
            ['What entry reduces cash on settlement?', 'Credit cash asset 60', 'Cash is a debit-normal asset and decreases with a credit.', 'Debit cash asset 60', 'That would increase the balance.', 'Credit wallet liability 60', 'That would re-credit the wallet without recording cash movement.'],
            ['A payout later returns. How should history show it?', 'Record a separate linked return or correction under the accounting policy', 'The cash settlement and return are distinct events.', 'Delete the original settlement record', 'That loses the actual sequence.', 'Retroactively change the original withdrawal amount to zero', 'That misstates the approved and settled history.'],
            ['Which test detects prematurely crediting cash before settlement?', 'Stop after approval and check payable is recorded while cash is unchanged', 'The two stages have separate expected balance effects.', 'Only check the final daily cash total after both stages', 'It can miss timing and intermediate-state defects.', 'Only verify the original reserve existed', 'That does not inspect ledger stages.'],
        ],
        ['Write the journal and operational boundary for approval and bank settlement.', 'At approval, debit wallet liability and credit payout payable. After verified settlement, debit payable and credit cash with stable references. Keep the original reservation and operation history traceable.'],
        ['Which regression covers retries while preserving the staged accounting?', 'Replay approval and settlement independently and verify exactly one reclassification and one settlement entry. Confirm intermediate balances match the documented stages.'],
        label: 'Post withdrawal approval and bank settlement separately',
    ),
    '42-1' => $review(
        'An unanswered bank request may already have moved funds. Restoring availability while the payout is unknown can let the customer spend funds already sent. Keep the original amount unavailable until an authoritative outcome permits the appropriate transition.',
        'Resolve an uncertain bank transfer without prematurely restoring spendable funds.',
        "Wallet posted 200; payout 150 is pending after dispatch.\nA network timeout obscured the bank response.\nA later wallet spend requests 100.\nBank supports lookup by the persisted payout reference.",
        ['Compute the maximum safely spendable amount while the payout remains uncertain.', 'Choose the lookup and settlement behavior for the original reference.', 'Distinguish definitive failure from unknown and from a later bank return.'],
        'Only 50 remains safely available under the stated policy. A timeout retains the reservation or liability state until reconciliation establishes a definite result.',
        'A local error while waiting describes the response, not the bank’s final action.',
        'Keep the pending funds unavailable and preserve the stable reference. Query or safely replay according to provider rules. Restore funds only on the verified condition defined by policy.',
        ['Simulate bank acceptance with no response to the app.', 'Attempt an excess spend while unresolved and verify denial with no partial effect.', 'Inject an authoritative failure and verify the defined restoration exactly once.'],
        $payouts + ['Stripe idempotent requests' => 'https://docs.stripe.com/api/idempotent_requests'],
        'A wallet with 140 has a pending 100 payout. The bank request timed out after transmission. The user attempts to spend another 75. Unresolved payout funds must remain reserved.',
        [
            ['What does the spend guard do before reconciliation?', 'Deny the 75 spend because only 40 is available', 'The pending payout remains reserved.', 'Allow it because posted funds are still 140', 'Posted and available differ while the obligation is pending.', 'Restore the 100 then approve the spend to reduce customer delay', 'The bank may already have paid it.'],
            ['Which local status best fits the evidence?', 'An explicit unknown result or pending reconciliation state', 'The timeout does not prove failure or success.', 'Definitely failed and eligible to release', 'There is no authoritative failure yet.', 'Settled because the request was transmitted', 'Transmission alone does not prove settlement.'],
            ['What should the worker reconcile?', 'The same durable local payout and original provider reference', 'The operation’s identity remains stable across observation attempts.', 'A new payout with a similar amount', 'That can move funds again.', 'Only the recipient name with no operation ID', 'Several payouts can share a recipient.'],
            ['When can the pending amount become available again in this fixture?', 'After verified failure or return under the documented accounting and recovery policy', 'Authoritative evidence controls availability.', 'After any fixed retry attempt count expires', 'An exhausted retry budget does not settle the bank’s state.', 'After the frontend has shown a timeout banner', 'Display is not authoritative evidence.'],
        ],
        ['Write a decision path for success, failure and continued uncertainty.', 'Reconcile the original payout. Settle on verified success, apply approved reversal/restoration on verified failure or return, and keep funds unavailable while waiting or escalating uncertainty.'],
        ['Give a failure-injection test that detects restored funds too soon.', 'Make the bank accept then lose the HTTP reply. Before lookup settles the operation, attempt a spend exceeding unreserved funds and verify it fails; reconcile the original payout and check one bank effect.'],
        label: 'Keep unknown payout funds unavailable',
    ),
    '42-2' => $lab(
        'Reconciliation compares independent records using a stable operation identity and comparable units. Gross amount, net amount, fees, currency, status, and reporting cutoff can differ for legitimate reasons that need explicit handling.',
        'Classify matched, pending, and exceptional payout details in a synthetic feed.',
        ['Run local expectations against provider rows.', 'Verify gross equals net plus fees in the same currency for this report.', 'Distinguish a missing provider row from an actual amount or currency mismatch.'],
        'Starter flags a valid report that presents net after fees. Fixed matches it and still flags true discrepancies.',
        'An allowed fee changes the reported net, which is different from a bad gross amount.',
        <<<'PHP'
function comparePayout(array $local, array $provider): string
{
    $row = $provider[$local['id']] ?? null;
    if ($row === null || $row['status'] !== 'settled') { return 'pending'; }
    if ($row['currency'] !== $local['currency']) { return 'mismatch'; }
    return $local['gross'] === $row['net'] ? 'matched' : 'mismatch';
}
$local = ['id' => 'P7', 'currency' => 'USD', 'gross' => 4000];
$report = ['P7' => ['currency' => 'USD', 'net' => 3900, 'fee' => 100, 'status' => 'settled']];
echo comparePayout($local, $report), PHP_EOL;
PHP,
        "\$local['gross'] === \$row['net']",
        "\$local['gross'] === \$row['net'] + \$row['fee']",
        ['Expected gross matches net plus fee' => 'comparePayout($local, $report) === "matched"', 'Wrong currency is an exception' => 'comparePayout(array_replace($local, ["currency" => "EUR"]), $report) === "mismatch"', 'True amount mismatch stays visible' => 'comparePayout(array_replace($local, ["gross" => 4050]), $report) === "mismatch"', 'No record yet remains pending' => 'comparePayout($local, []) === "pending"'],
        $payouts,
        'The local operation P8 has a gross payout of USD 7,000 minor units. Its provider record says USD 6,850 net, 150 fees and settled. P9 is still absent at the first reporting cutoff.',
        [
            ['Which outcome fits P8 under the stated fee convention?', 'Match gross to net plus fees after matching ID and currency', '6,850 plus 150 equals 7,000 in the same currency.', 'Flag a 150-unit shortfall by comparing gross with net directly', 'That treats the known fee as an unexplained difference.', 'Compare P8 to any batch row whose amount sums to 7,000', 'Matching operation identity is independently required.'],
            ['How should the first missing P9 report be treated?', 'Apply the defined cutoff and aging policy before declaring a mismatch or failure', 'The feed may not cover its final state yet.', 'Automatically issue a replacement payout', 'The missing row does not prove non-execution.', 'Mark the payout settled without supporting evidence', 'There is no verified provider outcome.'],
            ['What if the provider row has EUR with the same number of minor units?', 'Raise a currency mismatch under the stated USD expectation', 'Equal numbers are not equivalent across currencies.', 'Accept because the amount fields total correctly', 'The units differ.', 'Convert at a market rate and silently accept', 'No such conversion is part of the reconciliation contract.'],
            ['Which evidence should persist for exceptions?', 'Stable IDs, amounts, currencies, statuses, cutoff context and resolution ownership', 'It supports replay, investigation and closure.', 'Only the aggregate difference for the whole day', 'Individual discrepant operations can cancel each other.', 'Only the latest provider batch ID', 'That does not identify the relevant local effect or outcome.'],
        ],
        ['Design one reconciliation pass and its outcomes.', 'Match by operation identity, normalize approved units and fee treatment, compare authoritative statuses and cutoffs, then classify matched, pending or exception with repeatable evidence.'],
        ['What regression catches a coincidentally matching aggregate?', 'Use two individual payouts with opposite amount differences that cancel at batch level. Assert both mismatches are recorded despite a matching aggregate.'],
    ),
    '42-3' => $review(
        'A top-up chargeback is a new external event. Preserve the original funding and any later spending as facts. Record dispute and later financial adjustment under an approved recovery, receivable, or loss policy.',
        'Document a chargeback whose entire source wallet balance has already been spent.',
        "Top-up T9 added 50 to A’s wallet and was posted.\nA then transferred the 50 to another user.\nProvider opens a dispute and reports a debit.\nPolicy forbids silent negative balance changes.",
        ['Identify the records that remain true despite the dispute.', 'Open one linked case using the provider dispute identity.', 'Distinguish provider debit recording from how the customer’s liability or recovery is resolved.'],
        'Original funding and spending stay intact. One auditable dispute case records the external effect and uses the approved allocation or recovery policy.',
        'Historical spending being legitimate at the time does not remove the need to account for the later external reversal.',
        'Persist the linked dispute and keep original journals immutable. Have an authorized policy determine the new financial entries and any customer recovery. Record provider state and handle replay or reversal independently.',
        ['Replay the same dispute evidence and verify one linked case.', 'Check the original journals remain unchanged and the provider debit is represented accurately.', 'Exercise a dispute reversal or authorized correction with separate entries.'],
        $ledger + ['Stripe dispute process' => 'https://docs.stripe.com/disputes'],
        'A chargeback arrives for an old 100 top-up. Its current wallet balance is 20. The dispute may later be won. The platform has an approved review policy and requires immutable history.',
        [
            ['What belongs in the first durable response?', 'An auditable case tied to the original funding and provider dispute', 'It supports verification and approved next steps.', 'A rewritten original top-up with value 20', 'That changes historic funding evidence.', 'An immediate unexplained wallet debit of 100', 'That bypasses the stated policy and current balance.'],
            ['How should the provider’s actual debit be represented?', 'As a distinct verified financial event under the accounting policy', 'It needs accounting independent of the old transaction.', 'Erase the old receipt so totals look current', 'That confuses later loss with past receipt.', 'Treat it as an unrelated fee with no origin linkage', 'The effect must remain traceable to the dispute.'],
            ['If the dispute is won after a provider debit, what happens?', 'Record the verified restoration as a separate linked outcome', 'It preserves the observed sequence and exact reversal.', 'Assume no event ever occurred and delete the case', 'The audit trail would be lost.', 'Restore all prior customer balances unconditionally', 'Only approved and verified effects should post.'],
            ['Which guard avoids duplicate case or journal effects on replay?', 'Uniqueness tied to provider dispute and semantic transition or effect', 'Repeated delivery can map to one business event.', 'Check only whether the original top-up exists', 'It exists for both first delivery and replays.', 'Use the callback’s receipt timestamp as the unique business key', 'Repeated deliveries can have different timestamps.'],
        ],
        ['Explain why the chargeback is not a rewrite of the funding journal.', 'The funding and spending happened and remain historical facts. The later external debit is separate, linked, verified and applied using the approved recovery or loss policy.'],
        ['Give a review test for the insufficient-balance scenario.', 'Deliver a duplicate dispute for a spent wallet. Verify the original history, correct provider-linked entries, one case, and no automatic policy-prohibited negative balance.'],
        label: 'Record a chargeback after the funds were used',
    ),
    '42-4' => $review(
        'A manual adjustment is a privileged financial operation. Bind approval to the exact immutable request version, limit access by account and amount, and post one auditable effect. Separate requester and approver when policy requires dual control.',
        'Review a manual correction after its amount changes following approval.',
        "Operator O creates adjustment J7 v1 for wallet W, USD 25.\nReviewer R approves v1.\nA subsequent edit creates v2 for USD 250.\nPolicy requires separate approval above USD 20.\nPosting and retry paths share the same ledger.",
        ['Explain why approval of v1 cannot authorize v2.', 'Define who can request, approve, and post each immutable version.', 'Use one stable posting identity and safe audit evidence.'],
        'The changed request requires independent approval for its new exact amount. No posting occurs until approval matches the version and designated controls.',
        'Check the amount and wallet bound to the approval at posting time.',
        'Use object and amount-scoped policy, independent approver when required, approved payload fingerprint/version, and durable one-time posting identity. Record actor, reason, versions, approvals, outcome and linked journal.',
        ['Approve v1 then try to post v2 and verify denial.', 'Verify the requester cannot self-approve for this policy.', 'Retry a valid approved adjustment and verify one balanced journal and audit record.'],
        ['Laravel authorization policies' => 'https://laravel.com/docs/12.x/authorization'] + $ledger,
        'A support credit for USD 30 was approved by a second operator. The amount is later edited to USD 300 before posting. Policy requires distinct actors and approval of the exact amount.',
        [
            ['What should posting do with the changed request?', 'Require fresh approval for the new immutable version', 'Previous approval was scoped to a different amount.', 'Reuse approval because the adjustment ID did not change', 'Identity alone does not bind approved contents.', 'Post the new amount but log the old approval', 'Audit logging does not supply authorization.'],
            ['Which claim does dual control establish in this scenario?', 'The request has the required independent approver for its specific contents', 'It is a policy guard distinct from permission checks for each actor.', 'Any two authorized users can approve any amount regardless of policy', 'Amount scope remains relevant.', 'The ledger can ignore the submitted version after approval', 'Version is the core approval boundary.'],
            ['When should posting uniqueness be enforced?', 'When committing the adjustment journal and recording the effect', 'Concurrent retries must contend at the durable boundary.', 'Only in the UI button lock', 'Different clients can submit concurrently.', 'By rejecting all displays after a successful read', 'Reads are not the financial mutation.'],
            ['Which audit evidence proves the approval matched the posted record?', 'Version or fingerprint, wallet identity and amount, requester, approver, and linked journal', 'The record ties the authorization to the actual effect.', 'The generic role name of the poster only', 'It does not establish approval of those contents.', 'Only a successful HTTP response code', 'It does not preserve evidence of the approved version.'],
        ],
        ['Define an approval and posting flow that invalidates changed contents.', 'Create an immutable version, require separate policy-authorized approval for that version, and in the posting transaction verify version and scope and commit only one balanced adjustment.'],
        ['Give a negative and a repeat-safety test.', 'Approve one version and attempt to post a changed version, expecting denial. Approve the authorized version and submit concurrent posting attempts, expecting one journal and one logical effect.'],
        label: 'Bind manual adjustment approval to the posted version',
    ),
];
