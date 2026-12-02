<?php

$lab = require __DIR__.'/support/design-lab.php';
$review = require __DIR__.'/support/artifact-exercise.php';
$ledger = ['TigerBeetle financial accounting' => 'https://docs.tigerbeetle.com/coding/financial-accounting/'];
$holds = ['TigerBeetle two-phase transfers' => 'https://docs.tigerbeetle.com/coding/two-phase-transfers/'];
$locks = ['PostgreSQL explicit locking' => 'https://www.postgresql.org/docs/current/explicit-locking.html'];

return [
    '41-0' => $lab(
        'Available funds account for active reservations. In this model, available equals posted minus holds. A concurrent send must compare current availability under a shared source-wallet guard and persist both sides together.',
        'Stop spending money reserved by an active hold.',
        ['Run two sequential 30-unit sends as a deterministic model of serialized requests.', 'Check availability using both posted funds and current active holds.', 'Verify the rejected send creates no additional balance or journal effect.'],
        'Starter allows both sends using posted funds. Fixed allows one and leaves 10 available while preserving the original hold.',
        'Availability is the part of posted funds still free for new operations.',
        <<<'PHP'
function send(array &$wallet, array &$receiver, int $amount, array &$journal): bool
{
    if ($wallet['posted'] < $amount) { return false; }
    $wallet['posted'] -= $amount;
    $receiver['posted'] += $amount;
    $journal[] = [-$amount, $amount];
    return true;
}
$wallet = ['posted' => 100, 'holds' => 60];
$receiver = ['posted' => 0];
$journal = [];
$first = send($wallet, $receiver, 30, $journal);
$second = send($wallet, $receiver, 30, $journal);
echo json_encode([$first, $second, $wallet, $receiver, $journal]), PHP_EOL;
PHP,
        "\$wallet['posted'] < \$amount",
        "\$wallet['posted'] - \$wallet['holds'] < \$amount",
        ['First send succeeds' => '$first', 'Second send is denied' => '!$second', 'Ten units remain available' => '$wallet["posted"] - $wallet["holds"] === 10', 'Only one complete journal and receiver credit' => '$receiver["posted"] === 30 && $journal === [[-30, 30]]'],
        $holds + $locks,
        'A wallet has posted 250 and active reservations of 160, all in the same currency. Two independent 60-unit sends target different recipients.',
        [
            ['How much is available before either send?', '90', 'Subtract 160 active holds from 250 posted.', '250', 'That overlooks reserved funds.', '160', 'That amount is reserved.'],
            ['Assuming serialized changes and no other activity, what should happen?', 'One send succeeds and the other is denied, leaving 30 available', 'The first consumes 60 from 90, so the second cannot consume 60.', 'Both succeed, leaving 130 posted and no overdraft concern', 'The remaining posted amount is already partly reserved.', 'Both are denied because any active hold freezes the entire wallet', 'This model reserves only the held amount.'],
            ['What guard is needed when recipients differ?', 'Serialize or version-check the same source wallet’s available funds', 'The competing requests draw from one source.', 'Lock only each separate recipient', 'The sender is the contested resource.', 'Lock only the unique transfer ID belonging to each request', 'These are independent logical transfers with different IDs.'],
            ['What should a denied send write in this model?', 'No posted transfer journal entries or receiver credit', 'The invariant protects against partial effects.', 'Only a receiver credit for retry later', 'That creates an unbalanced business effect.', 'A debit without receiver credit until support reconciles', 'The transfer must commit as one operation.'],
        ],
        ['Describe a transaction for both competing writes.', 'Authorize and validate the send, apply a shared source availability guard, and atomically write both sides under a unique operation identity. When the guard denies, leave account and journals unchanged.'],
        ['Which concurrency test confirms the denied branch does not post partial entries?', 'Run two independent sends at the same starting balance and force overlap. Inspect source, both recipients, active holds, and journal to verify one complete transfer.'],
    ),
    '41-1' => $review(
        'In a platform ledger, cash held by the platform is an asset and funds owed to users are liabilities. Debit and credit describe account sides. Increases use the normal side of that account type, so an asset increases with a debit and a liability increases with a credit.',
        'Post a funding operation and a later peer-to-peer transfer.',
        "A funds a wallet with 100.\nPlatform records its cash asset and liability owed to A.\nA later sends 30 to B, within the same currency and platform.\nIgnore fees.",
        ['Label each involved account and its type.', 'Write the debit and credit for funding.', 'Write the two liability movements for transfer and compute balances.'],
        'Funding debits cash 100 and credits A liability 100. Transfer debits A liability 30 and credits B liability 30. Cash remains 100; A is owed 70 and B 30.',
        'Ask if the liability owed to each user increases or decreases from the platform’s perspective.',
        'Create one balanced journal per logical operation and currency. Debit assets when they grow, credit liabilities when they grow, and reverse those directions when reducing each type.',
        ['Verify every journal’s debit total equals its credit total in one currency.', 'Verify cash stays fixed for peer transfer and obligations move correctly.', 'Check both balance amounts and account types in the expected entries.'],
        $ledger,
        'A platform records funding of 80 for A and a later internal transfer of 25 from A to B. The funding adds cash to the platform and there are no fees.',
        [
            ['Which entry increases platform cash on funding?', 'Debit cash asset 80', 'Cash is a debit-normal asset.', 'Credit cash asset 80', 'That would reduce a debit-normal balance.', 'Credit A wallet liability 80 instead of touching cash', 'It records the liability side without the funding asset side.'],
            ['Which entry increases the amount owed to A at funding?', 'Credit A wallet liability 80', 'A liability increases on its normal credit side.', 'Debit A wallet liability 80', 'That would reduce the obligation.', 'Credit B wallet liability 80', 'A received the funding.'],
            ['Which two entries record the peer transfer?', 'Debit A liability 25; credit B liability 25', 'The platform owes A less and B more.', 'Credit A liability 25; debit B liability 25', 'The direction is reversed.', 'Debit platform cash and credit B liability 25', 'The internal movement does not receive new cash.'],
            ['What is the resulting platform cash after both operations?', '80', 'The internal transfer reallocates obligations without moving cash.', '55', 'That confuses A’s remaining balance with total cash.', '105', 'The transfer did not add external funds.'],
        ],
        ['Write the balanced funding and transfer journals.', 'Funding debits cash 80 and credits A liability 80. Transfer debits A liability 25 and credits B liability 25. A retains 55 and B gains 25; platform cash stays 80.'],
        ['How would you test the balance projection independently from journal balance?', 'Assert equal debit/credit totals for each journal, then use the account-normality rules to verify exact cash and distinct user-liability projections.'],
        label: 'Post funding and peer transfer by account type',
    ),
    '41-2' => $review(
        'Balanced journals ensure debits equal credits within a currency. A balanced journal can still be wrong if it spends more than authorized, moves the wrong amount, or repeats an existing transfer. Domain checks are independent of the accounting equality.',
        'Review two balanced transfers that jointly overspend a source wallet.',
        "Available funds: 100.\nTransfer T1 debits source liability 70 and credits B liability 70.\nTransfer T2 debits source liability 70 and credits C liability 70.\nBoth checked the original available funds before writing.",
        ['Verify each journal’s equality and calculate the combined source effect.', 'State the violated domain invariant.', 'Add an atomic guarded availability decision and an operation identity rule.'],
        'Both journals are individually balanced, but accepting both exceeds 100 available. One source update must be denied under the stated policy.',
        'Check the combined result against business authority and funds, beyond the accounting condition for each journal.',
        'Validate authorization, amount, currency and operation identity. Check current source availability under a shared guard and commit balancing entries and related state atomically.',
        ['Attempt both spends through independent transactions.', 'Assert no available balance below the allowed floor.', 'Verify one complete balanced journal and no partial second effect.'],
        $ledger + $locks,
        'A prepaid account permits no negative available balance. Two legitimate 45-unit transfers each see 70 available. Both produce a debit and credit of 45 if written.',
        [
            ['What does journal equality prove here?', 'Each transfer has matching debit and credit amounts', 'It does not validate the shared balance constraint.', 'Both transfers are valid because every entry balances', 'The combined debit exceeds available funds.', 'Each recipient is authorized because amounts match', 'Entry balance does not determine authorization.'],
            ['What should serialize or conditionally guard both writes?', 'The current source account availability', 'Both transfers consume the same funds.', 'The destination balances only', 'They can differ, while the shared source stays contested.', 'Their separate unique operation IDs alone', 'Distinct valid IDs do not prevent overspending.'],
            ['What should currency validation verify?', 'The journal’s per-currency accounting and the supported operation’s currency contract', 'Numbers from unlike currencies cannot simply cancel.', 'The displayed currency label alone', 'A label does not establish journal values and units.', 'Only that one entry uses the source’s displayed symbol', 'The other accounts’ units also matter.'],
            ['Which regression distinguishes duplicate protection from availability protection?', 'Run two distinct operation IDs whose combined amount exceeds current funds', 'Deduplication cannot collapse legitimate distinct operations.', 'Send the same request twice with one key', 'That primarily tests duplicate handling.', 'Only assert each prepared journal is balanced', 'Both can balance despite overspending.'],
        ],
        ['Describe independent accounting and business guards.', 'Ensure equal debits and credits per currency and post both sides atomically. Also enforce authorization, amount, stable effect identity, and current available balance at the shared source guard.'],
        ['Give a persisted-state test proving both controls.', 'Race two distinct transfers of 45 against 70. Verify one committed journal balances and the denied transfer left no partial entries, with source availability 25.'],
        label: 'Separate balanced entries from authorized spending',
    ),
    '41-3' => $review(
        'A hold reserves part of posted balance, so it lowers availability without moving posted funds. Capture posts the money movement and consumes the hold. Do those two local changes together so the amount is never double-counted.',
        'Compute posted and available amounts before and after capture of a full hold.',
        "Posted=100, active hold=40, available=60.\nA verified capture for exactly the 40-unit hold arrives.\nThe event may be replayed after the worker commits.\nNo unrelated activity occurs.",
        ['Calculate posted and available after capture and hold consumption.', 'Describe how one transaction records the journal and updates hold state.', 'Define what repeat capture and late release operations observe.'],
        'Posted becomes 60, active hold becomes zero, and available remains 60. Repeat processing creates no new posted or hold effects.',
        'Capture moves the reserved amount from a pending effect into a posted effect.',
        'Transition the active hold under a shared guard, post its balanced journal, and mark the held amount consumed in one transaction. Use unique capture identity and explicit replay outcomes.',
        ['Capture a full active hold and assert amounts before and after.', 'Replay the same capture and verify one journal.', 'Race a release and a capture under policy and verify one terminal hold outcome.'],
        $holds + $ledger,
        'A wallet has posted 120, one active hold of 35, and no other holds. The entire 35 is now captured successfully.',
        [
            ['How much was available before capture?', '85', '120 posted minus 35 held equals 85.', '120', 'Active reserved funds reduce availability.', '35', 'That is the held amount.'],
            ['What are posted and available after full capture?', 'Posted 85 and available 85', 'The posted amount moves down and the hold is no longer reserved.', 'Posted 85 and available 50', 'That continues subtracting a consumed hold.', 'Posted 120 and available 120', 'That would release the hold without posting the capture.'],
            ['Which actions belong in one local transaction?', 'Post the capture journal and mark the hold consumed under the guard', 'They represent two parts of the same logical state change.', 'Post the journal, then always release the hold in an independent scheduled task', 'That can expose inconsistent availability after partial failure.', 'Consume the hold before verifying the capture or posting anything', 'That releases funds with no committed capture.'],
            ['What should a replay do after successful capture?', 'Return or acknowledge the recorded effect without charging again', 'The hold is terminal and the capture is already recorded.', 'Run a second debit if posted funds allow it', 'This would repeat the logical charge.', 'Treat the hold as newly available for capture', 'A consumed hold cannot be captured again.'],
        ],
        ['Write the before/after balances and the transaction boundary.', 'Start with 120 posted, 35 held, and 85 available. Commit one balanced capture and consume the hold atomically. End at 85 posted with zero held and 85 available.'],
        ['Which regression catches both double capture and improper release?', 'Apply capture, replay it, and attempt late release. Verify one capture journal, unchanged availability after replay, and no additional capacity release.'],
        label: 'Capture and consume a wallet hold atomically',
    ),
    '41-4' => $review(
        'A posted ledger is corrected with a new linked journal that preserves history. A reversal may need funds the receiver no longer has. Apply an explicit authorized recovery policy and do not mark the original transfer erased.',
        'Design correction when the recipient no longer holds the original transfer amount.',
        "Original transfer A→B: 45, posted.\nB now has 15 available.\nPolicy forbids automatic negative available balance.\nSupport can review a recovery case; a reversal needs independent authorization.",
        ['Identify which original evidence stays intact.', 'Choose pending or reviewed recovery because the normal full reversal guard fails.', 'Link future authorized correction to the original transaction and guard it against duplicate attempts.'],
        'The posted original stays intact. No automatic full reversal posts against insufficient funds. A linked case records the approved recovery path.',
        'A mathematically equal opposite journal would still need to satisfy authorization and funds policy.',
        'Preserve immutable history, create a separate linked correction or recovery record, and apply funds and authorization rules. Use approved negative-balance or partial recovery only if the product explicitly defines it.',
        ['Attempt normal full reversal with insufficient funds and verify no unapproved posted effect.', 'Authorize a later permitted correction and inspect both journal records and their link.', 'Replay the correction and verify one logical effect and audit trail.'],
        $ledger + ['TigerBeetle correcting transfers' => 'https://docs.tigerbeetle.com/coding/recipes/correcting-transfers/'],
        'B received 70 from A yesterday and has 20 available today. A reversal request is authorized, but policy forbids automatic overdraft and only manual review may allow partial recovery.',
        [
            ['Can the automatic full reversal post from B immediately?', 'No, the current available balance is insufficient under the policy', 'Authorization of the request does not override the funds guard.', 'Yes, because the original credit was 70', 'Those funds are no longer fully available.', 'Yes, as long as the two reversal entries sum to zero', 'Journal equality does not make the spend permissible.'],
            ['What should happen to the original 70-unit transfer?', 'Retain the original posted journal and link a new recovery record', 'History must represent the original event and subsequent decision.', 'Change the original amount to 20 before attempting reversal', 'That rewrites what happened.', 'Delete the original and regenerate it after review', 'That loses durable audit continuity.'],
            ['What should prevent repeated reviewer submissions from posting multiple corrections?', 'A stable semantic correction identity and atomic uniqueness guard', 'Retries should resolve one logical operation.', 'Use only each request’s arrival timestamp as identity', 'Repeated submissions would look distinct.', 'Check if the original transfer has ever existed', 'That does not uniquely identify a correction.'],
            ['What shows why automatic action stopped?', 'Recorded insufficient-funds outcome, original link, and authorized next owner', 'It supports safe escalation and later review.', 'The original debit direction alone', 'It does not record current availability or failure policy.', 'Only a generic “payment failed” log', 'It lacks enough evidence to resume the case.'],
        ],
        ['Propose the operational outcomes for both insufficient and later sufficient funds.', 'On insufficient funds, preserve history and open a linked authorized recovery case. If policy later allows an actual reversal, post a separate balanced correction with a stable identity and evidence.'],
        ['Name the assertions for a safe correction workflow.', 'Check original and correction records, balances, authorization, and relation between records. Replay the operation and verify history and financial effects are not duplicated.'],
        label: 'Correct a posted transfer without rewriting history',
    ),
];
