<?php

$lab = require __DIR__.'/support/design-lab.php';
$review = require __DIR__.'/support/artifact-exercise.php';
$postgres = 'https://www.postgresql.org/docs/current/';

return [
    '30-0' => $review(
        'A functional dependency says one set of fields determines another. If employee ID determines current team, copying the team name into every time entry risks inconsistent updates. Store the current fact at its owner and keep historical copies only when the product requires them.',
        'Identify the source of conflicting department names in an expense sheet.',
        "Expense 51: employee 8, department 4, department_name=Sales.\nExpense 71: employee 9, department 4, department_name=Revenue.\nBusiness rule: reports show the current department name; department ID determines it.",
        ['Write the determinant and dependent field.', 'Explain the update anomaly visible in the two rows.', 'Move the current name to its owning relation and keep a stable key reference.'],
        'Department 4 has one current name. Its rename is one write, and expenses use the current name through their reference.',
        'Changes to a fact are easier to keep consistent when the fact has one authoritative owner.',
        'Store current department names by department ID and enforce references to existing departments. If a separate historical report requires past names, model and verify that requirement explicitly.',
        ['Rename department 4 once and verify both current report rows show the new name.', 'Reject an expense that references an invalid department.', 'Confirm the historical requirement separately before backfilling old values.'],
        ['PostgreSQL references and uniqueness constraints' => $postgres.'ddl-constraints.html'],
        'A school stores classroom name with each course session. Classroom ID determines its current name. A room rename updated only half the sessions. Current views must show the new name, while approved historical room listings preserve the name printed at approval.',
        [
            ['Where does the current classroom name belong?', 'On the classroom record keyed by its ID', 'The current name is determined once by that ID.', 'On every session as independently editable current data', 'Duplicates can diverge after updates.', 'Only in the approved historical listing', 'The current view still needs an authoritative value.'],
            ['Which anomaly does a partial rename expose?', 'An update anomaly across duplicated facts', 'The copies now disagree about the same current fact.', 'A missing primary key on every user record', 'The evidence concerns room-name inconsistency.', 'A failure to preserve row insertion order', 'Order does not explain conflicting values.'],
            ['What should retain the old printed name?', 'An explicit historical snapshot or immutable version for the approved document', 'Its requirement is about the name at approval.', 'Every current classroom record', 'That would prevent it from representing the current name.', 'An arbitrary result from a mutable cache', 'It does not guarantee historical recovery.'],
            ['Which check demonstrates successful normalization?', 'Change one current classroom row and verify all relevant current sessions reflect it', 'It tests the intended authoritative link.', 'Verify the current view still displays conflicting names for one room', 'That indicates the anomaly remains.', 'Count table names only', 'Table count does not establish behavior.'],
        ],
        ['Model the classroom relationship and the approved-history requirement.', 'Relate sessions to the classroom identity and resolve its current name through the relationship. Store an explicit issued name or immutable version for approved historical data.'],
        ['Which regression verifies both requirements after a rename?', 'Rename a classroom after approving a listing. Current sessions display the new name, while reopening the approved listing displays the original name.'],
        label: 'Model one owner for a current fact',
    ),
    '30-1' => $review(
        'An index should serve frequent query predicates and requested order. With a B-tree, equality on the leading column can isolate a subset before scanning a range or ordered portion of the next column. Verify candidate indexes on representative distributions.',
        'Choose an index for a tenant’s newest orders and measure the resulting plan.',
        "Query: SELECT id, created_at FROM orders WHERE tenant_id = ? AND created_at >= ? ORDER BY created_at DESC LIMIT 30.\n1 million orders; each tenant has a fraction of them.\nWrites are common.\nCandidate indexes: tenant_id; created_at; (tenant_id, created_at).",
        ['Identify the equality predicate, range predicate, and sort column.', 'Choose a candidate indexing both relevant columns and explain the lookup order.', 'Check reads with EXPLAIN and compare insert overhead and storage.'],
        'A B-tree starting with tenant_id then created_at is a candidate for this shape. The execution plan and representative measurements decide whether to keep it.',
        'Treat an index as a workload hypothesis, not an order to the optimizer.',
        'Test the tenant-and-time index with data that reflects tenant sizes and date skew. Inspect actual plan, sort, scanned rows and buffers. Include write throughput and index size when evaluating trade-offs.',
        ['Capture the current and candidate plan for representative tenant and date inputs.', 'Verify logical output and ordering remain correct.', 'Measure maintenance cost under a representative write load.'],
        ['PostgreSQL multicolumn indexes' => $postgres.'indexes-multicolumn.html', 'PostgreSQL EXPLAIN' => $postgres.'using-explain.html'],
        'A shipment lookup uses warehouse_id equality, time range, and descending time order for its first 20 results. Warehouses differ greatly in size.',
        [
            ['Which B-tree is a good initial candidate?', '(warehouse_id, shipped_at)', 'It provides the equality prefix followed by ordered/range access.', '(random flag, location label)', 'Neither is part of the query shape.', '(shipped_at) alone as a universally best choice', 'Time alone may scan other warehouses.'],
            ['Why run tests for a small and large warehouse?', 'Selectivity and chosen plans can vary with the data distribution', 'A single easy case can hide work on common inputs.', 'Every warehouse gets a different SQL dialect', 'Data size does not change the dialect.', 'The index enforces exact row counts across warehouses', 'An index accelerates access and does not change cardinality.'],
            ['Which index cost matters in write-heavy workloads?', 'Storage and maintenance overhead on inserts and updates', 'Writes may modify index entries.', 'The number of keyboard shortcuts available to operators', 'That is unrelated to database work.', 'A guarantee that reads always slow down', 'The goal is to improve relevant reads.'],
            ['Which comparison gives useful plan evidence?', 'Actual rows, buffers, sort behavior, and timing with representative parameters', 'Measurements reflect executed work.', 'Only the index name alphabetically', 'Naming does not establish access behavior.', 'Only a timing on an empty table', 'It does not exercise realistic row distribution.'],
        ],
        ['Propose a candidate and explain why its column order fits.', 'Start with warehouse ID equality, then shipment time for the range and ordering. Inspect the actual plan and compare with alternatives against the production-like workload.'],
        ['What evidence could justify dropping the candidate after trial?', 'Poor selectivity or little measured improvement, plus meaningful maintenance or storage overhead, can outweigh its value. Check multiple workload classes before deciding.'],
        label: 'Pick and test an index for a concrete query',
    ),
    '30-2' => $review(
        'MVCC keeps row versions so transactions can read a consistent view. PostgreSQL Read Committed acquires a fresh snapshot per statement. Repeatable Read can retain its earlier view across statements. Holding snapshots open can keep older versions needed for visibility.',
        'Explain why a long report sees an old price after a separate transaction succeeds.',
        "A begins Repeatable Read, SELECT returns price 20.\nB updates price to 35 and commits.\nA repeats the SELECT and reads 20.\nC starts afterward and reads 35.",
        ['Identify each transaction’s snapshot boundary.', 'Predict A’s result if the same statements instead use Read Committed.', 'Explain the effect of leaving A open while many updates continue.'],
        'A’s Repeatable Read view remains stable. A later Read Committed statement can see B’s committed price. Long snapshots can hold back cleanup of older rows they still need.',
        'Choose the view by transaction/isolation semantics, then trace commits in timestamp order.',
        'Use the appropriate isolation level for the report’s consistency contract. Keep transactions short where possible, and avoid long idle transactions that retain snapshots or other resources.',
        ['Use independent PostgreSQL sessions and synchronize execute/commit order.', 'Compare outputs under Read Committed and Repeatable Read.', 'Monitor long transaction age and cleanup behavior with representative update load.'],
        ['PostgreSQL MVCC introduction' => $postgres.'mvcc-intro.html', 'PostgreSQL transaction isolation' => $postgres.'transaction-iso.html'],
        'Under PostgreSQL Repeatable Read, A reads 12 before B commits an update to 15. A makes the same read again after B commits. A does not modify the row.',
        [
            ['What should A see on the repeated read?', '12 from its retained view', 'Its snapshot was established before B committed.', '15 from B in every isolation level', 'This isolation keeps an earlier snapshot.', 'No row because B committed', 'The original row version remains visible to A.'],
            ['What can the same sequence yield at Read Committed?', 'A later statement can see 15', 'Each statement takes a fresh applicable view.', 'The snapshot is always fixed at BEGIN', 'That is not Read Committed’s statement behavior.', 'A can see all uncommitted B changes by default', 'Read Committed does not allow dirty reads.'],
            ['What cost can repeated idle, long snapshots create?', 'Retention of row versions that a still-active view can need', 'Reclaiming them too early would break visibility.', 'Directly deleting newly committed rows', 'Read views do not delete newer rows.', 'Automatic upgrades to a different database engine', 'Snapshots are engine behavior.'],
            ['What test setup verifies isolation independently?', 'Two separate connections with intentionally ordered reads, writes, and commit', 'The test creates real concurrent snapshot boundaries.', 'One connection without an open transaction', 'This cannot simulate two distinct transaction views.', 'Mock the expected price for both reads', 'That does not test engine behavior.'],
        ],
        ['Explain how a report can need Repeatable Read and still require operational limits.', 'It can need an internally consistent view across multiple statements, but the transaction should have a bounded lifetime to avoid holding older versions or resources longer than intended.'],
        ['Show a two-session regression sequence.', 'Start A and read the old value, commit B’s update, then read again in A. Assert stable output with Repeatable Read and a new value in the subsequent Read Committed statement.'],
        label: 'Trace an MVCC snapshot across commits',
    ),
    '30-3' => $review(
        'Write-ahead logging records changes before affected data pages need to reach durable storage. Recovery can replay logged changes. Whether a recently acknowledged write survives depends on the engine’s acknowledgment, flushing, storage, and replication guarantees.',
        'Read crash-recovery evidence and distinguish recoverable data from an acknowledgment at a weaker durability setting.',
        "Database runs with normal write-ahead logging.\nA is acknowledged with local synchronous commit, its WAL is durably flushed.\nB is acknowledged with asynchronous commit, its latest WAL may not yet be flushed.\nHost then crashes while both table pages may still be dirty.",
        ['Identify the durable recovery evidence for A.', 'Explain the possible loss of B without promising that B is always lost.', 'Separate local durability from failover durability to a replica.'],
        'A can be recovered from flushed WAL if durable storage survives. B may be lost if WAL had not become durable. Replicated durability needs additional policy and evidence.',
        'Ask what had actually reached durable storage at acknowledgment.',
        'Match commit configuration to acceptable data loss, document what a success response means, check durable storage assumptions, and rehearse recovery and failover on isolated data.',
        ['Record acknowledgments and recovered transaction identities in a crash drill.', 'Test failover separately rather than treating a local crash and replica promotion as equivalent.', 'Check invariants and compare data-loss windows to the stated objective.'],
        ['PostgreSQL write-ahead log' => $postgres.'wal-intro.html', 'PostgreSQL asynchronous commit' => $postgres.'wal-async-commit.html'],
        'A service acknowledges acceptance after a locally durable database commit. Later it fails over to an asynchronous remote replica. Operators assume the last acknowledged write is necessarily present there.',
        [
            ['What additional fact is needed for that claim?', 'The relevant WAL reached the replica’s required durable state before acknowledgment or failover', 'Local guarantees do not establish remote progress.', 'The database table has an integer primary key', 'This is unrelated to replication acknowledgment.', 'The original client used a short request timeout', 'Timeout does not measure replica state.'],
            ['Why can table pages be dirty after a durable commit?', 'Durable WAL can preserve the change before the corresponding pages flush', 'Recovery can replay it.', 'Durable commit never needs any stable storage', 'The guarantee relies on persistence of the relevant log.', 'The transaction remained uncommitted', 'Pages and commit records can flush on different schedules.'],
            ['What should a failover drill compare?', 'Acknowledged business operations and their outcomes on the promoted replica', 'This observes data loss at the actual boundary.', 'Only the count of remaining containers', 'Container counts do not show the recovered transactions.', 'Only how quickly the DNS name changed', 'Routing speed does not prove data integrity.'],
            ['Which setting deserves explicit review if acknowledged loss is unacceptable?', 'Commit and replication acknowledgment requirements', 'They control when success can be reported relative to persistence.', 'Process working directory', 'It is unrelated to replication policy.', 'The title of the runbook', 'The title does not enforce durability.'],
        ],
        ['Explain the difference between local crash recovery and disaster failover.', 'A local database can replay WAL that survived locally. A promoted replica can only recover what it has received and persisted under its policy. Define both guarantees explicitly.'],
        ['Describe a drill that measures acknowledged loss.', 'Generate identifiable writes and capture their acknowledged status. Force the planned failure in staging, restore or fail over, and compare recovered identities and invariants with the original acknowledgments.'],
        label: 'Trace what actually survived a crash',
    ),
    '30-4' => $lab(
        '`NULL` represents missing data, and ordinary SQL equality with NULL does not evaluate to true. Outer joins also produce NULL on an unmatched side. Count a non-null matched identifier when a report should count real related rows.',
        'Fix a report that counts one ticket for a user with no ticket.',
        ['Run a grouped left join with users who have zero, one, and two tickets.', 'Change the count expression to a right-side identifier declared non-null on real rows.', 'Verify the no-ticket user remains in the report with count zero.'],
        'Starter reports one ticket for user 2. Fixed reports zero and retains user 2.',
        '`COUNT(*)` counts joined rows, including the placeholder row preserved by a left join.',
        <<<'PHP'
$db = new PDO('sqlite::memory:');
$db->exec("CREATE TABLE users (id INTEGER PRIMARY KEY);
    CREATE TABLE tickets (id INTEGER PRIMARY KEY, user_id INTEGER NOT NULL);
    INSERT INTO users VALUES (1), (2), (3);
    INSERT INTO tickets VALUES (10, 1), (20, 3), (21, 3)");
$counts = $db->query('SELECT users.id, COUNT(*) FROM users
    LEFT JOIN tickets ON tickets.user_id = users.id
    GROUP BY users.id ORDER BY users.id')->fetchAll(PDO::FETCH_KEY_PAIR);
echo json_encode($counts), PHP_EOL;
PHP,
        'COUNT(*)',
        'COUNT(tickets.id)',
        ['All users still appear' => 'array_keys($counts) === [1, 2, 3]', 'One ticket counted once' => '$counts[1] === 1', 'No tickets gives zero' => '$counts[2] === 0', 'Two real tickets counted' => '$counts[3] === 2'],
        ['PostgreSQL comparison predicates' => $postgres.'functions-comparison.html', 'PostgreSQL aggregate functions' => $postgres.'functions-aggregate.html'],
        'A report left-joins teams to tasks and groups by team. It must show every team and count real attached tasks, including those whose optional notes are NULL.',
        [
            ['Which expression counts all actual tasks?', '`COUNT(task.id)` with a non-null task primary key', 'It counts matched tasks and ignores the synthetic NULL for no match.', '`COUNT(task.notes)`', 'It would exclude tasks whose optional notes are missing.', '`COUNT(*)`', 'An unmatched team still contributes a preserved row.'],
            ['What should `task.notes = NULL` be replaced with when testing missing notes?', '`task.notes IS NULL`', 'Ordinary equality against NULL gives unknown.', '`task.notes = ""`', 'An empty string is a different value.', '`task.notes > NULL`', 'The ordinary comparison is still unknown.'],
            ['How many rows can one team produce before grouping if it has three matching tasks?', 'Three rows in the joined result', 'Each match contributes one output row.', 'One row because left joins deduplicate left identity', 'Outer joins preserve unmatched rows and produce all matches.', 'Zero because notes can be NULL', 'Task presence does not depend on notes in the stated join.'],
            ['What can happen after joining task comments as another one-to-many relation?', 'Tasks can appear repeatedly and inflate a task count', 'Join cardinality changes before aggregation.', 'Every group automatically stays at one row in every intermediate result', 'Grouping occurs after joins.', 'The SQL runner makes missing notes non-null', 'Joining does not fill optional values automatically.'],
        ],
        ['Explain why zero tasks can produce one row but zero counted identifiers.', 'The left join preserves the team and fills right columns with NULL. COUNT(task.id) skips NULL and therefore reports zero for this group.'],
        ['Give a fixture that distinguishes count-star, optional field, and real task count.', 'Use a team with no tasks and another with tasks, one with missing notes. Check every team remains and that both real tasks count despite a NULL notes field.'],
    ) + ['exercise' => [
        'kind' => 'fixture', 'fileName' => 'sql-null-cardinality.php',
        'requirements' => 'PHP CLI with PDO SQLite. Uses a fresh in-memory database.',
        'runCommand' => 'php sql-null-cardinality.php',
    ]],
];
