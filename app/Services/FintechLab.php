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
    ];

    public function run(int $lesson, int $sample): string
    {
        $lab = self::CASES[$lesson];
        $bindings = $lab['samples'][$sample][1];

        return (string) DB::selectOne($lab['query'], $bindings)->result;
    }
}
