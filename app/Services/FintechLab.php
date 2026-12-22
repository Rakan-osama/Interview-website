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
    ];

    public function run(int $lesson, int $sample): string
    {
        $lab = self::CASES[$lesson];
        $bindings = $lab['samples'][$sample][1];

        return (string) DB::selectOne($lab['query'], $bindings)->result;
    }
}
