<?php

$lab = require __DIR__.'/support/design-lab.php';
$review = require __DIR__.'/support/artifact-exercise.php';
$sqlite = ['exercise' => [
    'kind' => 'fixture',
    'fileName' => 'exercise.php',
    'requirements' => 'Use PHP 8.3 or later with PDO SQLite. The tables are created in memory.',
    'runCommand' => 'php exercise.php',
]];

return [
    'sql-foundation:cte' => $sqlite + $lab(
        'A common table expression gives a named result to one statement. Aggregate at the intended reporting grain before joining to other tables. If a join matches several rows for one order, aggregating after the join can silently count order values more than once.',
        'Produce one revenue total and shipment count for each requested account.',
        ['Mark the relationship between orders and shipments as one-to-many.', 'Calculate order revenue and shipment counts in separate CTEs keyed by account.', 'Join each summary to the account table and handle missing values explicitly.'],
        'The starter reports 240 cents for the first account. The repaired query reports 140 cents and two shipments, and keeps the second account with zero values.',
        'Both CTEs must each produce at most one row for an account.',
        <<<'PHP'
$db = new PDO('sqlite::memory:');
$db->exec('CREATE TABLE accounts (id INTEGER PRIMARY KEY)');
$db->exec('CREATE TABLE orders (id INTEGER PRIMARY KEY, account_id INTEGER, cents INTEGER)');
$db->exec('CREATE TABLE shipments (id INTEGER PRIMARY KEY, order_id INTEGER)');
$db->exec('INSERT INTO accounts VALUES (1), (2)');
$db->exec('INSERT INTO orders VALUES (10, 1, 100), (11, 1, 40)');
$db->exec('INSERT INTO shipments VALUES (20, 10), (21, 10)');
$sql = <<<'SQL'
SELECT a.id, COALESCE(SUM(o.cents), 0) AS revenue, COUNT(s.id) AS shipments
FROM accounts a
LEFT JOIN orders o ON o.account_id = a.id
LEFT JOIN shipments s ON s.order_id = o.id
GROUP BY a.id
ORDER BY a.id
SQL;
$rows = array_map(fn ($row) => array_map('intval', $row), $db->query($sql)->fetchAll(PDO::FETCH_NUM));
echo json_encode($rows, JSON_THROW_ON_ERROR), PHP_EOL;
PHP,
        <<<'SQL'
SELECT a.id, COALESCE(SUM(o.cents), 0) AS revenue, COUNT(s.id) AS shipments
FROM accounts a
LEFT JOIN orders o ON o.account_id = a.id
LEFT JOIN shipments s ON s.order_id = o.id
GROUP BY a.id
ORDER BY a.id
SQL,
        <<<'SQL'
WITH order_revenue AS (
    SELECT account_id, SUM(cents) AS revenue FROM orders GROUP BY account_id
), shipment_count AS (
    SELECT o.account_id, COUNT(*) AS shipments
    FROM shipments s JOIN orders o ON o.id = s.order_id
    GROUP BY o.account_id
)
SELECT a.id, COALESCE(r.revenue, 0), COALESCE(s.shipments, 0)
FROM accounts a
LEFT JOIN order_revenue r ON r.account_id = a.id
LEFT JOIN shipment_count s ON s.account_id = a.id
ORDER BY a.id
SQL,
        ['Order revenue counted once' => '$rows[0][1] === 140', 'Both shipments counted' => '$rows[0][2] === 2', 'Account without orders retained' => '$rows[1] === [2, 0, 0]', 'One row per account' => 'count($rows) === 2'],
        ['PostgreSQL WITH queries' => 'https://www.postgresql.org/docs/current/queries-with.html', 'SQLite WITH clause' => 'https://sqlite.org/lang_with.html'],
        'An organization report joins subscriptions with invoices and their adjustments. One $20 invoice has two adjustments and another $20 invoice has none. The report should show gross invoice value before deductions.',
        [
            ['What gross value can a naive left join followed by SUM(invoice.amount) produce?', '$60', 'The first invoice appears twice and the no-adjustment invoice still appears once.', '$40', 'That is the correct pre-join invoice total.', '$20', 'Neither one-per-row aggregation nor the given cardinality yields that amount.'],
            ['Why is SUM(DISTINCT invoice.amount) incorrect for these fixtures?', 'It counts equal amounts only once even when they belong to separate invoices.', 'Monetary value is not invoice identity.', 'Distinct always doubles invoice values.', 'It removes duplicate values.', 'DISTINCT applies only to text fields.', 'It can apply to numeric values too.'],
            ['Which CTE granularity matches a single report row per organization?', 'One row per organization in each summary CTE.', 'Joining summaries at the same grain avoids multiplying them.', 'One invoice row per adjustment in the gross summary.', 'The adjustment join duplicates the invoice measure.', 'One global row shared by all organizations.', 'That loses the report’s organization boundary.'],
            ['What retains organizations without invoices?', 'Start from organizations and left join the invoice summary.', 'The preserved side still returns the base organization row.', 'Inner join to invoice totals.', 'Organizations without a summary match would disappear.', 'Filter WHERE invoice_total > 0 on the joined output.', 'That removes the missing or zero cases.'],
        ],
        ['Describe an organization report that returns gross billings and adjustment totals without multiplying either measure.', 'Build invoice gross and adjustments in separate named result sets. Group each by organization before joining to the organizations table. Use left joins and deliberate zero handling for missing summaries.'],
        ['Provide test fixtures that catch the many-row join bug and the DISTINCT trap.', 'Include two separate invoices with identical amounts, one with multiple adjustments and one with none. Add an organization with neither. Assert totals and exactly one row per organization.'],
    ),
    'sql-performance:partial-index' => $review(
        'A partial index contains only rows satisfying a predicate. It can help when a hot query targets a small, stable subset of a large table. PostgreSQL needs to recognize that the query’s conditions imply the index predicate.',
        'Choose a compact PostgreSQL index for consistently ordered due work.',
        <<<'SQL'
-- orders has 20 million rows, about 1% have state = 'ready'.
SELECT id FROM orders
WHERE state = 'ready' AND ready_at <= $1
ORDER BY ready_at, id LIMIT 50;
-- Current index covers (id) alone.
SQL,
        ['Choose the subset that must be in the index.', 'Choose keys matching the range and ordering.', 'Compare actual plans, returned rows and write costs before and after.'],
        'An index on (ready_at, id) WHERE state = ready can support the hot query without indexing the other states.',
        'Keep the index predicate visible and constant in this query. A generic plan cannot assume a parameter always takes one particular state.',
        "Try CREATE INDEX orders_ready_due_idx ON orders (ready_at, id) WHERE state = 'ready'. Keep ready_at bound. Measure with realistic data and account for the index work when orders enter or leave the ready state.",
        ['Run EXPLAIN (ANALYZE, BUFFERS) on a representative read-only fixture and inspect the chosen access path, actual rows, and buffer counts.', 'Check the oldest eligible IDs and measure the effect of writes and changes of state on the indexed subset.'],
        ['PostgreSQL partial indexes' => 'https://www.postgresql.org/docs/current/indexes-partial.html', 'PostgreSQL using EXPLAIN' => 'https://www.postgresql.org/docs/current/using-explain.html'],
        "A partial PostgreSQL index stores (run_at, id) WHERE status = 'queued'. The dispatcher normally looks at queued jobs. A generic prepared query has WHERE status = $1 AND run_at <= $2 ORDER BY run_at, id LIMIT 50.",
        [
            ['Why might the generic plan omit the partial index?', 'The planner cannot establish that every possible status parameter implies queued.', 'A partial index covers only the predicate-defined subset.', 'Indexes cannot have two sort columns.', 'Composite indexes support ordered keys.', 'LIMIT disables all index scans.', 'A suitable index can be useful with LIMIT.'],
            ['What expresses the hot dispatcher query’s invariant if it only ever requests queued jobs?', 'Keep status = queued as a fixed SQL condition and bind the due time.', 'The fixed equality matches the partial index predicate.', 'Remove status from the WHERE clause and filter in PHP.', 'That changes which rows can appear before the LIMIT.', 'Create one separate index for every possible run_at timestamp.', 'A timestamp range uses an ordered key.'],
            ['Which information should be checked before adopting the partial index?', 'Real status distribution, query frequency, and how often rows enter and leave the subset.', 'The benefit and write cost depend on actual workload.', 'Only the length of the index name.', 'Index naming does not determine cost.', 'Only whether one query ran faster once in a tiny fixture.', 'That is weak evidence for production.'],
            ['Which run would show actual row and buffer counts for this read?', 'EXPLAIN (ANALYZE, BUFFERS) with representative data.', 'ANALYZE executes the read and buffer reporting shows accesses.', 'EXPLAIN without ANALYZE only.', 'That can show estimates but not actual row counts.', 'Inspect the index DDL without querying.', 'Definition does not show execution.'],
        ],
        ['Propose the SQL change and rollout evidence for the queued-job dispatcher.', 'Use a fixed queued predicate and bind the deadline. Create the partial index on due time and stable ID. Verify result identities and inspect estimates, actual rows, buffers, and write impact on a realistic fixture before rollout.'],
        ['What did the partial index trade away, and how would you validate other status queries?', 'The compact index cannot serve requests that need rows outside its predicate. Inspect plans for frequently used other statuses, preserve correct results, and evaluate separate general-purpose indexes only when justified by their workload.'],
        label: 'Design and evaluate a PostgreSQL partial index',
    ),
];
