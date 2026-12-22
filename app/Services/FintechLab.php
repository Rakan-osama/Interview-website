<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

/** The SQL comes exclusively from these fixed exercises. No user tables or learner code. */
final class FintechLab
{
    public const CASES = [
        1 => [
            'title'=>'Should order O1 ship?',
            'task'=>'The receipt has already passed authentication. Bind it to the expected currency, amount and stage. Compare a held amount with an actual collection.',
            'query'=>"SELECT CASE WHEN ? = 'captured' AND ? = 'EGP' AND ? = 12500\n    THEN 'release' ELSE 'review' END AS result",
            'samples'=>[
                ['Verified collection', ['captured','EGP',12500], 'release'],
                ['Only authorized', ['authorized','EGP',12500], 'review'],
                ['Wrong currency', ['captured','USD',12500], 'review'],
            ],
            'limit'=>'This is a decision predicate. In production also verify merchant and order identity and prevent a second fulfillment instruction.',
        ],
        2 => [
            'title'=>'Where did the missing 300 go?',
            'task'=>'Reconcile payout B6 in piastres. Compute expected cash minus observed bank cash. A positive difference is still owed or unexplained.',
            'query'=>"SELECT ? - ? - ? AS result",
            'samples'=>[
                ['Gross, fee, bank credit', [30000,900,29100], '0'],
                ['Short bank credit', [30000,900,28800], '300'],
                ['Excess bank credit', [30000,900,29400], '-300'],
            ],
            'limit'=>'A zero residual checks the total only. Confirm account ownership and membership before closing the batch.',
        ],
        3 => [
            'title'=>'Can a second channel reserve funds?',
            'task'=>'Account D3 has 100,000 posted. Bind the account status, current holds and new request. Compare outcomes after a branch reservation or a freeze.',
            'query'=>"SELECT CASE WHEN ? = 'active' AND 100000 - ? >= ? AND ? > 0\n    THEN 'eligible' ELSE 'stop' END AS result",
            'samples'=>[
                ['Mobile first', ['active',0,80000,80000], 'eligible'],
                ['Branch reserved first', ['active',80000,80000,80000], 'stop'],
                ['Account frozen', ['frozen',0,80000,80000], 'stop'],
            ],
            'limit'=>'The last two placeholders use the same requested amount. In a real writer derive both from one value. A SELECT alone provides no concurrency guarantee.',
        ],
        4 => [
            'title'=>'Which attempts need investigation?',
            'task'=>'Inspect two simulated responses for A4 and B4. Count missing and unknown outcomes. Predict what happens when the first response is NULL.',
            'query'=>"SELECT COUNT(*) AS result FROM (\n    SELECT ? AS status UNION ALL SELECT ?\n) attempts WHERE status IS NULL OR status NOT IN ('captured','declined')",
            'samples'=>[
                ['Confirmed and declined', ['captured','declined'], '0'],
                ['Timeout and confirmed', [null,'captured'], '1'],
                ['Unknown and missing', ['unmapped',null], '2'],
            ],
            'limit'=>'SQL NOT IN alone does not match NULL. The simulated codes represent a small normalized vocabulary, independent of provider wire formats.',
        ],
        5 => [
            'title'=>'Reconcile capture and final release',
            'task'=>'A5 reserved 20,000. Assume one positive final capture. Calculate the unused reservation or mark an invalid capture for review.',
            'query'=>"SELECT CASE WHEN captured BETWEEN 1 AND 20000\n    THEN CAST(20000 - captured AS CHAR) ELSE 'review' END AS result\nFROM (SELECT ? AS captured) receipt",
            'samples'=>[
                ['Smaller final capture', [18000], '2000'],
                ['Full capture', [20000], '0'],
                ['Over capture', [20001], 'review'],
            ],
            'limit'=>'These examples assume a final capture closes the hold. Never infer the release date from this arithmetic.',
        ],
        6 => [
            'title'=>'Check the instructor allocation',
            'task'=>'Subtract the instructor allocation and platform share from the capture. Investigate either sign of a nonzero result.',
            'query'=>"SELECT ? - ? - ? AS result",
            'samples'=>[
                ['Fully allocated', [60000,54000,6000], '0'],
                ['Missing allocation', [60000,53000,6000], '1000'],
                ['Excess allocation', [60000,55000,6000], '-1000'],
            ],
            'limit'=>'The amounts are synthetic. A zero gap also requires a valid beneficiary and evidence for every allocation.',
        ],
        7 => [
            'title'=>'Compare local and partner balances by account',
            'task'=>'Count accounts where the local amount differs from the partner amount at the same cutoff.',
            'query'=>"SELECT COUNT(*) AS result FROM (\n    SELECT ? AS local_minor, ? AS partner_minor UNION ALL SELECT ?, ?\n) balances WHERE local_minor <> partner_minor",
            'samples'=>[
                ['Both accounts match', [4000,4000,6000,6000], '0'],
                ['Errors offset in aggregate', [4100,4000,5900,6000], '2'],
                ['Only the second account differs', [4000,4000,6100,6000], '1'],
            ],
            'limit'=>'This exercise assumes each pair has already been matched by account and currency. Missing accounts need separate handling.',
        ],
        8 => [
            'title'=>'Check an agent cash-out',
            'task'=>'Evaluate the request against the customer’s available wallet claim and the agent’s physical cash.',
            'query'=>"SELECT CASE WHEN requested > 0 AND available >= requested AND cash >= requested\n    THEN 'eligible' ELSE 'stop' END AS result\nFROM (SELECT ? AS available, ? AS cash, ? AS requested) withdrawal",
            'samples'=>[
                ['Both cover the request', [10000,11000,10000], 'eligible'],
                ['Agent lacks cash', [10000,9000,10000], 'stop'],
                ['Invalid zero request', [10000,9000,0], 'stop'],
            ],
            'limit'=>'This read-only fixture has no reservations. A wallet writer must protect available funds against concurrent operations.',
        ],
        9 => [
            'title'=>'Classify the loan residual after a return',
            'task'=>'Compute principal less confirmed return credit and applied repayments. A negative residual represents a customer credit under the fixture agreement.',
            'query'=>"SELECT ? - ? - ? AS result",
            'samples'=>[
                ['Two repayments and a partial return', [120000,40000,60000], '20000'],
                ['Three repayments and a partial return', [120000,40000,90000], '-10000'],
                ['Fully paid with no return', [120000,0,120000], '0'],
            ],
            'limit'=>'This fixture excludes interest and fees. Send excess to review and preserve how each applied payment was allocated.',
        ],
        10 => [
            'title'=>'Compare contribution across fee credits',
            'task'=>'Subtract both the credit to the merchant and external cost from the original service fee.',
            'query'=>"SELECT ? - ? - ? AS result",
            'samples'=>[
                ['Original fee and cost', [4000,0,2500], '1500'],
                ['Full fee credit and retained cost', [4000,4000,2500], '-2500'],
                ['Partial fee credit', [4000,1000,2500], '500'],
            ],
            'limit'=>'Payment volume is omitted because this fixture measures fee contribution. Verify invoices and charge terms before applying credits.',
        ],
        11 => [
            'title'=>'Classify a payout independently of collection',
            'task'=>'Compare expected payout and observed credit, allowing for a report that has not arrived.',
            'query'=>"SELECT CASE WHEN observed IS NULL THEN 'await statement'\n    WHEN observed = expected THEN 'matched' ELSE 'investigate' END AS result\nFROM (SELECT ? AS expected, ? AS observed) payout",
            'samples'=>[
                ['Before the bank report arrives', [16600,null], 'await statement'],
                ['Exact credit', [16600,16600], 'matched'],
                ['Short credit', [16600,16000], 'investigate'],
            ],
            'limit'=>'The settlement deadline and account identity are external to this exercise. Verify membership and adjustments before closing a match.',
        ],
        12 => [
            'title'=>'Replay the merchant payable',
            'task'=>'Add the signed merchant-side effects of the original posting, reversal and replacement.',
            'query'=>"SELECT ? + ? + ? AS result",
            'samples'=>[
                ['Correct linked history', [95000,-95000,59000], '59000'],
                ['Duplicate full reversal effect', [95000,-190000,59000], '-36000'],
                ['Missing reversal', [95000,0,59000], '154000'],
            ],
            'limit'=>'The result gives the payable in this isolated trace. Validate the opposing lines and financial references separately.',
        ],
        13 => [
            'title'=>'Match the currency of a collection',
            'task'=>'For an order expecting 25,000 EGP minor units, match both the currency and the numeric amount.',
            'query'=>"SELECT CASE WHEN ? = 'EGP' AND ? = 25000 THEN 'matched' ELSE 'review' END AS result",
            'samples'=>[
                ['EGP and matching amount', ['EGP',25000], 'matched'],
                ['Same magnitude in another currency', ['USD',25000], 'review'],
                ['EGP and short amount', ['EGP',24999], 'review'],
            ],
            'limit'=>'These are trusted normalized receipts. Real payment checks also bind account, order and original movement references.',
        ],
        14 => [
            'title'=>'Convert an ISK wire amount exactly',
            'task'=>'Compare the value at the two-place wire scale with a proposed whole ISK amount. A nonzero remainder requires review.',
            'query'=>"SELECT wire_units - whole_units * 100 AS result\nFROM (SELECT ? AS wire_units, ? AS whole_units) conversion",
            'samples'=>[
                ['Ten whole ISK', [1000,10], '0'],
                ['One wire unit cannot fit', [1001,10], '1'],
                ['Zero whole units does not match', [500,0], '500'],
            ],
            'limit'=>'Only use this factor on routes that define a two-place ISK wire amount. The fixture is bounded and assumes both currencies were validated as ISK.',
        ],
        15 => [
            'title'=>'Compare exact integer totals',
            'task'=>'Use minor units for two credits. Compute expected amount less the resulting balance.',
            'query'=>"SELECT ? - (? + ?) AS result",
            'samples'=>[
                ['Ten plus twenty', [30,10,20], '0'],
                ['A one-piastre shortage', [30,10,19], '1'],
                ['Credit and reversal', [0,29,-29], '0'],
            ],
            'limit'=>'The fixture is EGP. Use exact amounts from the API boundary through reconciliation and respect numeric limits.',
        ],
        16 => [
            'title'=>'Check a positive credit against its limit',
            'task'=>'Use a 100,000-piastre account limit. Test the current balance against the limit minus the requested credit.',
            'query'=>"SELECT CASE WHEN balance >= 0 AND credit BETWEEN 1 AND 100000 AND balance <= 100000 - credit\n    THEN 'eligible' ELSE 'stop' END AS result\nFROM (SELECT ? AS balance, ? AS credit) account_snapshot",
            'samples'=>[
                ['Exactly at the upper limit', [99975,25], 'eligible'],
                ['One above the upper limit', [99976,25], 'stop'],
                ['Negative credit rejected', [200,-10], 'stop'],
            ],
            'limit'=>'The small limit models a product constraint. Keep this condition and the resulting credit within one protected write in a real application.',
        ],
        17 => [
            'title'=>'Round an exact decimal at the posting boundary',
            'task'=>'Cast a validated decimal string to scale three and apply the database fixed-point rounding rule at scale two.',
            'query'=>"SELECT ROUND(CAST(? AS DECIMAL(8,3)), 2) AS result",
            'samples'=>[
                ['Positive tie', ['1.005'], '1.01'],
                ['Above the tie', ['1.016'], '1.02'],
                ['Negative tie', ['-1.005'], '-1.01'],
            ],
            'limit'=>'This uses MariaDB fixed-point rounding and accepts at most three decimal places. For other contractual rules, apply an explicit rounding implementation.',
        ],
        18 => [
            'title'=>'Add values using explicit decimal operands',
            'task'=>'Bind validated decimal strings, cast both to DECIMAL(12,2) and add the values without converting to a floating type.',
            'query'=>"SELECT CAST(? AS DECIMAL(12,2)) + CAST(? AS DECIMAL(12,2)) AS result",
            'samples'=>[
                ['Exact tenths', ['0.10','0.20'], '0.30'],
                ['Large coefficient and one piastre', ['9999999999.98','0.01'], '9999999999.99'],
                ['Credit and offset', ['12.34','-1.20'], '11.14'],
            ],
            'limit'=>'The bound values already satisfy the input contract. Validate precision before casting, and select a result column wide enough for the sum.',
        ],
        19 => [
            'title'=>'Gate Money addition by compatible units',
            'task'=>'Compare currencies and decimal scales before allowing a direct addition under this model.',
            'query'=>"SELECT CASE WHEN left_code = right_code AND left_scale = right_scale\n    THEN 'compatible' ELSE 'review' END AS result\nFROM (SELECT ? AS left_code, ? AS right_code, ? AS left_scale, ? AS right_scale) operands",
            'samples'=>[
                ['Same currency and scale', ['EGP','EGP',2,2], 'compatible'],
                ['Different currencies', ['EGP','SAR',2,2], 'review'],
                ['Different scales', ['EGP','EGP',2,3], 'review'],
            ],
            'limit'=>'Same-currency scales can be aligned explicitly with checked arithmetic. The fixture assumes all metadata was already validated.',
        ],
        20 => [
            'title'=>'Round whole piastres to a cash increment',
            'task'=>'Use a synthetic five-piastre cash increment. For each bounded positive input, add two and subtract the remainder after dividing by five.',
            'query'=>"SELECT shifted - (shifted % 5) AS result\nFROM (SELECT ? + 2 AS shifted) cash",
            'samples'=>[
                ['Below the midpoint', [102], '100'],
                ['Above the midpoint', [103], '105'],
                ['Exactly on an increment', [105], '105'],
            ],
            'limit'=>'This exercise addresses positive integer inputs and a synthetic cash rule. It does not alter the currency’s electronic posting scale.',
        ],
        21 => [
            'title'=>'Verify exact basis-point arithmetic',
            'task'=>'Compare basis times basis points with the proposed exact fee times 10,000. These fixture bases yield whole minor-unit fees.',
            'query'=>"SELECT ? * ? - ? * 10000 AS result",
            'samples'=>[
                ['Correct fee on an 80,000 base', [80000,125,1000], '0'],
                ['Fee is one minor unit short', [80000,125,999], '10000'],
                ['Correct fee on a 44,000 base', [44000,75,330], '0'],
            ],
            'limit'=>'The residual is in numerator units. A fractional fee needs its agreed rounding rule before comparing against a posted amount.',
        ],
        22 => [
            'title'=>'Read a combined or itemized provider fee',
            'task'=>'Return the reported commission when present. Otherwise add markup, scheme fee and interchange if the split is complete.',
            'query'=>"SELECT COALESCE(commission, markup + scheme_fee + interchange, 'review') AS result\nFROM (SELECT ? AS commission, ? AS markup, ? AS scheme_fee, ? AS interchange) fee",
            'samples'=>[
                ['Combined fee', [300,null,null,null], '300'],
                ['Itemized costs', [null,150,50,100], '300'],
                ['Incomplete breakdown', [null,150,null,100], 'review'],
            ],
            'limit'=>'Validate the exact report shape before normalization. This exercise covers one versioned convention, with positive minor-unit costs.',
        ],
        23 => [
            'title'=>'Prove allocation conservation',
            'task'=>'Subtract three accepted shares from the 1,001-piastre amount. Explain where the remaining piastre goes.',
            'query'=>"SELECT 1001 - (? + ? + ?) AS result",
            'samples'=>[
                ['Largest remainder assigned to A', [501,300,200], '0'],
                ['Only floored shares', [500,300,200], '1'],
                ['Two extras assigned', [501,301,200], '-1'],
            ],
            'limit'=>'Conservation is necessary. The agreed policy must also justify which recipient received a remainder.',
        ],
        24 => [
            'title'=>'Count residuals that cancel in aggregate',
            'task'=>'Count mismatched provider lines against expected amounts of 100 and 239 piastres.',
            'query'=>"SELECT COUNT(*) AS result FROM (\n    SELECT 100 AS expected, ? AS observed UNION ALL SELECT 239, ?\n) entries WHERE expected <> observed",
            'samples'=>[
                ['No mismatched lines', [100,239], '0'],
                ['Offsetting errors', [99,240], '2'],
                ['Single short line', [100,238], '1'],
            ],
            'limit'=>'The two entries are already matched by reference and currency. This check finds differences without claiming that rounding caused them.',
        ],
        25 => [
            'title'=>'Check the quote’s direction and time window',
            'task'=>'Quote Q25 applies from minute 58 up to minute 60, exclusive, to conversion from EGP into USD.',
            'query'=>"SELECT CASE WHEN requested_at >= 58 AND requested_at < 60 AND source_code = 'EGP' AND target_code = 'USD'\n    THEN 'eligible' ELSE 'stop' END AS result\nFROM (SELECT ? AS requested_at, ? AS source_code, ? AS target_code) requested_quote",
            'samples'=>[
                ['Within time and direction', [59,'EGP','USD'], 'eligible'],
                ['Exactly at expiry', [60,'EGP','USD'], 'stop'],
                ['Reversed direction', [59,'USD','EGP'], 'stop'],
            ],
            'limit'=>'This is a quote gate. A live transfer must also verify the owner, amount, clock source and one-time consumption policy.',
        ],
        26 => [
            'title'=>'Compare withdrawal eligibility before and after a reservation',
            'task'=>'Account V26 has 100,000 piastres posted. Check whether an 80,000-piastre withdrawal fits after current holds.',
            'query'=>"SELECT CASE WHEN held BETWEEN 0 AND 100000 AND 100000 - held >= 80000\n    THEN 'eligible' ELSE 'stop' END AS result\nFROM (SELECT ? AS held) wallet_snapshot",
            'samples'=>[
                ['No previous reservation', [0], 'eligible'],
                ['Most already reserved', [80000], 'stop'],
                ['Invalid negative hold', [-100], 'stop'],
            ],
            'limit'=>'This read-only comparison models a balance snapshot. Do the real availability check and mutation atomically to handle concurrent requests.',
        ],
        27 => [
            'title'=>'Refuse incompatible debit requests',
            'task'=>'A SAR wallet has 100 minor units. Admit only a positive SAR withdrawal up to the available amount.',
            'query'=>"SELECT CASE WHEN currency = 'SAR' AND amount_minor BETWEEN 1 AND 100\n    THEN 'eligible' ELSE 'stop' END AS result\nFROM (SELECT ? AS currency, ? AS amount_minor) withdrawal",
            'samples'=>[
                ['Valid SAR debit', ['SAR',20], 'eligible'],
                ['Negative debit', ['SAR',-20], 'stop'],
                ['Currency mismatch', ['EGP',20], 'stop'],
            ],
            'limit'=>'The fixture assumes amount_minor was parsed exactly. Check input ranges before arithmetic and verify runtime funds in a protected write.',
        ],
        28 => [
            'title'=>'Project the operator’s posted cash movements',
            'task'=>'At the reporting cutoff, include the 50,000-piastre contribution, 10,000-piastre funding receipt and later 2,500-piastre payment when effective.',
            'query'=>"SELECT COALESCE(SUM(minor),0) AS result FROM (\n    SELECT 1 AS effective_at, 50000 AS minor UNION ALL SELECT 2, 10000 UNION ALL SELECT 3, -2500\n) cash_lines WHERE effective_at <= ?",
            'samples'=>[
                ['At the capital contribution', [1], '50000'],
                ['After the confirmed top-up', [2], '60000'],
                ['After the authorized payment', [3], '57500'],
            ],
            'limit'=>'This calculates cash from accepted EGP lines only. It does not classify the offsets or determine revenue.',
        ],
        29 => [
            'title'=>'Trace the wallet and processor obligations',
            'task'=>'Start from the 10,000-piastre wallet payable. Subtract the earned wallet-funded fee and add the still-unpaid processor cost.',
            'query'=>"SELECT 10000 - ? + ? AS result",
            'samples'=>[
                ['Before earning the fee or incurring cost', [0,0], '10000'],
                ['Fee earned and processor charge accrued', [500,200], '9700'],
                ['After paying processor payable', [500,0], '9500'],
            ],
            'limit'=>'The second operand is outstanding processor payable, not a new expense on payment. These are two distinct liability accounts.',
        ],
        30 => [
            'title'=>'Test the position equation under a shared cutoff',
            'task'=>'Subtract liabilities and total equity from assets to find the residual.',
            'query'=>"SELECT ? - ? - ? AS result",
            'samples'=>[
                ['Correct ending position', [60000,9700,50300], '0'],
                ['Contributed equity only', [60000,9700,50000], '300'],
                ['Both sides of top-up omitted before other activity', [50000,0,50000], '0'],
            ],
            'limit'=>'The third case shows how a complete omission may still balance. Compare with customer claims and independent cash records.',
        ],
        31 => [
            'title'=>'Check the modeled withdrawal directions',
            'task'=>'The operator’s confirmed W31 withdrawal debits wallet payable and credits cash by equal positive EGP amounts.',
            'query'=>"SELECT CASE WHEN debit_account = 'wallet payable' AND credit_account = 'cash'\n    AND debit_minor > 0 AND debit_minor = credit_minor THEN 'withdrawal' ELSE 'review' END AS result\nFROM (SELECT ? AS debit_account, ? AS credit_account, ? AS debit_minor, ? AS credit_minor) posting",
            'samples'=>[
                ['Authorized withdrawal direction', ['wallet payable','cash',800,800], 'withdrawal'],
                ['Opposite directions despite equal totals', ['cash','wallet payable',800,800], 'review'],
                ['Correct accounts with an incomplete credit', ['wallet payable','cash',800,700], 'review'],
            ],
            'limit'=>'Account labels stand in for authorized account IDs. Verify entity, account identity, currency, operation and external evidence before posting.',
        ],
        32 => [
            'title'=>'Balance a split expense group',
            'task'=>'The proposed E32 debit is offset by a cash credit and an unpaid payable credit. Compare total debits and credits.',
            'query'=>"SELECT CASE WHEN expense > 0 AND cash_credit >= 0 AND payable_credit >= 0\n    AND expense = cash_credit + payable_credit THEN 'balanced' ELSE 'review' END AS result\nFROM (SELECT ? AS expense, ? AS cash_credit, ? AS payable_credit) posting",
            'samples'=>[
                ['One debit and two credits', [500,200,300], 'balanced'],
                ['Payable credit missing', [500,200,0], 'review'],
                ['Empty proposal', [0,0,0], 'review'],
            ],
            'limit'=>'Zero represents an omitted optional credit. Persist only nonzero valid lines, and validate event facts and authorization separately from balancing.',
        ],
    ];

    public function run(int $lesson, int $sample): string
    {
        $lab = self::CASES[$lesson];
        $bindings = $lab['samples'][$sample][1];

        return (string) DB::selectOne($lab['query'], $bindings)->result;
    }
}
