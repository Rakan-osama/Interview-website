<?php

$lab = require __DIR__.'/support/design-lab.php';
$fixture = ['exercise' => [
    'kind' => 'fixture',
    'fileName' => 'exercise.php',
    'requirements' => 'Use PHP 8.3 or later with PDO SQLite. The database exists in memory for this exercise.',
    'runCommand' => 'php exercise.php',
]];
$tutorial = ['PostgreSQL SQL tutorial' => 'https://www.postgresql.org/docs/current/tutorial-sql.html'];

return [
    'sql-foundation:select' => $fixture + $lab(
        'SELECT names the output columns. WHERE decides which rows qualify. SQL evaluates AND before OR, so put alternative statuses inside parentheses when they share a required account filter.',
        'Return only this account’s open and pending orders and make the row order deterministic.',
        ['Read the existing query and predict which pending rows it will include.', 'Group the status conditions or express them as an IN list.', 'Run the query again and verify the secondary order by ID when times tie.'],
        'The starter returns order IDs 3, 1, 2. The corrected query returns only 1 and 2 in that order.',
        'Treat the account and the list of valid statuses as two separate requirements.',
        <<<'PHP'
$db = new PDO('sqlite::memory:');
$db->exec('CREATE TABLE orders (id INTEGER PRIMARY KEY, account_id INTEGER NOT NULL, status TEXT NOT NULL, created_at INTEGER NOT NULL)');
$db->exec("INSERT INTO orders VALUES (1, 7, 'open', 10), (2, 7, 'pending', 10), (3, 8, 'pending', 5), (4, 7, 'closed', 2)");
$query = $db->prepare("SELECT id FROM orders WHERE account_id = ? AND status = 'open' OR status = 'pending' ORDER BY created_at, id");
$query->execute([7]);
$ids = array_map('intval', $query->fetchAll(PDO::FETCH_COLUMN));
echo implode(', ', $ids), PHP_EOL;
PHP,
        "WHERE account_id = ? AND status = 'open' OR status = 'pending'",
        "WHERE account_id = ? AND status IN ('open', 'pending')",
        ['Only expected orders appear' => '$ids === [1, 2]', 'Foreign pending order excluded' => '!in_array(3, $ids, true)', 'Closed order excluded' => '!in_array(4, $ids, true)', 'Tied timestamps ordered by ID' => '$ids === array_values(array_unique($ids)) && ($ids[0] ?? null) < ($ids[1] ?? null)'],
        $tutorial + ['SQLite SELECT' => 'https://sqlite.org/lang_select.html'],
        "SELECT id FROM tasks WHERE org_id = 4 AND priority = 'urgent' OR priority = 'normal' ORDER BY created_at LIMIT 5; Tasks from multiple organizations have matching creation times.",
        [
            ['Which foreign task can pass the existing WHERE clause?', 'An organization 9 task with normal priority.', 'The ungrouped normal alternative bypasses the organization requirement.', 'Every task from organization 9.', 'The foreign task still needs normal priority.', 'Only an urgent organization 9 task.', 'The urgent branch also requires organization 4.'],
            ['Which predicate matches the intended two-priority organization filter?', 'org_id = 4 AND priority IN (\'urgent\', \'normal\')', 'Both priorities share a single required organization condition.', 'org_id = 4 OR priority IN (\'urgent\', \'normal\')', 'The OR lets foreign tasks qualify.', 'org_id = 4 AND priority = \'urgent\' AND priority = \'normal\'', 'One scalar priority cannot equal both values at once.'],
            ['What should be added to ORDER BY to break equal creation timestamps?', 'A stable unique column such as id.', 'A unique secondary order defines which tied row appears first.', 'The same created_at expression repeated.', 'Repeating the key leaves ties.', 'A larger LIMIT value.', 'It changes how many rows appear without ordering ties.'],
            ['If the caller only needs task IDs, what is the useful projection?', 'SELECT id', 'The result contract asks for a single column.', 'SELECT COUNT(*)', 'It returns a count instead of IDs.', 'SELECT *', 'It transfers fields the caller did not request.'],
        ],
        ['Rewrite the task query to guarantee organization scope and a stable first page.', 'Use a bound organization parameter, limit the priority to the two allowed values, and order by created_at and a unique ID. Apply the limit after filtering and ordering.'],
        ['Specify rows that reveal both original SQL defects.', 'Create normal tasks in two organizations and several valid tasks with identical timestamps. Assert only the intended organization’s IDs appear and the ties follow their chosen secondary order.'],
    ),
    'sql-foundation:crud' => $fixture + $lab(
        'CREATE TABLE defines the shape and rules of a table. INSERT creates rows and UPDATE and DELETE act on every matching row. Check the WHERE clause against known data before changing persisted records.',
        'Update one inventory row and prove other warehouses and item codes stay untouched.',
        ['Compare the SELECT identifying the row with the UPDATE predicate.', 'Add both warehouse and item code to the write predicate.', 'Bind each value and inspect the affected rows and resulting quantities.'],
        'The target stock falls from 8 to 6. The same item in another warehouse stays at 20, and another item in the first warehouse stays at 9.',
        'The schema identifies a row by the combination of warehouse and item code.',
        <<<'PHP'
$db = new PDO('sqlite::memory:');
$db->exec('CREATE TABLE stock (warehouse_id INTEGER, sku TEXT, quantity INTEGER NOT NULL CHECK(quantity >= 0), PRIMARY KEY (warehouse_id, sku))');
$db->exec("INSERT INTO stock VALUES (1, 'A', 8), (2, 'A', 20), (1, 'B', 9)");
$update = $db->prepare('UPDATE stock SET quantity = quantity - ? WHERE sku = ?');
$update->execute([2, 'A']);
$affected = $update->rowCount();
$quantities = array_map('intval', $db->query('SELECT quantity FROM stock ORDER BY warehouse_id, sku')->fetchAll(PDO::FETCH_COLUMN));
echo implode(', ', $quantities), PHP_EOL;
PHP,
        <<<'PHP'
$update = $db->prepare('UPDATE stock SET quantity = quantity - ? WHERE sku = ?');
$update->execute([2, 'A']);
PHP,
        <<<'PHP'
$update = $db->prepare('UPDATE stock SET quantity = quantity - ? WHERE warehouse_id = ? AND sku = ?');
$update->execute([2, 1, 'A']);
PHP,
        ['Exactly one row updates' => '$affected === 1', 'Target is decremented' => '$quantities[0] === 6', 'Other item unchanged' => '$quantities[1] === 9', 'Other warehouse unchanged' => '$quantities[2] === 20'],
        $tutorial + ['PHP PDO prepare' => 'https://www.php.net/manual/en/pdo.prepare.php'],
        'A table named seats has PRIMARY KEY (show_id, seat_no) and boolean occupied. Seat B4 belongs to two shows. An admin wants to clear occupancy for B4 in show 11 only.',
        [
            ['Which write predicate identifies the desired seat?', 'WHERE show_id = ? AND seat_no = ? with 11 and B4 bound.', 'The predicate specifies both parts of the key.', 'WHERE seat_no = ? with B4 bound.', 'The same seat number exists for another show.', 'WHERE show_id = ? with 11 bound.', 'That can affect all seats for show 11.'],
            ['How will identical (show_id, seat_no) pairs behave under this primary key?', 'The second insert for the same pair fails.', 'The compound key identifies one row per pair.', 'The second insert silently updates the first.', 'Plain INSERT does not request an upsert.', 'No two rows can ever share show_id.', 'Only the full pair must be unique.'],
            ['What is a useful dry-run query before this specific UPDATE?', 'A SELECT of the identified row using the same predicate.', 'It exposes the intended row set without writing.', 'SELECT COUNT(*) FROM seats without any filter.', 'Total row count hides broad targeting.', 'SELECT only the maximum show_id.', 'That does not identify the requested show and seat.'],
            ['Which SQL action keeps the existing seat row and clears occupancy?', 'UPDATE the occupied column.', 'The operation changes an attribute of an existing row.', 'DELETE the identified row.', 'After deletion the seat record no longer exists.', 'INSERT the same key with occupied false.', 'A plain duplicate insert conflicts with the key.'],
        ],
        ['Write the intended seat update and describe how you would bind its inputs.', 'Update occupied to false with a WHERE predicate on both show_id and seat_no. Bind separate values for the two key columns and authorize the show before starting the write.'],
        ['Give a fixture that detects updating too many seats.', 'Create occupied B4 in show 11, B4 in show 12, and B5 in show 11. After executing the update, check only show 11 B4 is cleared and both comparison rows stay occupied.'],
    ),
    'sql-performance:range-plan' => $fixture + $lab(
        'An index on a timestamp can seek a range. Applying a function to every stored timestamp can make an ordinary index unusable for those bounds. A half-open range includes the start and excludes the next period’s start.',
        'Preserve the exact day’s rows while letting SQLite seek through the timestamp index.',
        ['Read the result IDs and SQLite’s query plan for the function predicate.', 'Rewrite it as an inclusive lower bound and exclusive upper bound.', 'Verify the result on both boundaries and look for an indexed range search.'],
        'The result remains 2 and 3. The SQLite plan changes from SCAN to SEARCH for the indexed timestamp.',
        'Use the next day’s midnight as the exclusive endpoint so fractional seconds fit naturally.',
        <<<'PHP'
$db = new PDO('sqlite::memory:');
$db->exec('CREATE TABLE orders (id INTEGER PRIMARY KEY, created_at TEXT NOT NULL)');
$db->exec('CREATE INDEX orders_created_idx ON orders (created_at)');
$db->exec("INSERT INTO orders VALUES (1, '2025-04-09 23:59:59'), (2, '2025-04-10 00:00:00'), (3, '2025-04-10 23:59:59.999'), (4, '2025-04-11 00:00:00')");
$sql = "SELECT id FROM orders WHERE date(created_at) = '2025-04-10' ORDER BY id";
$ids = array_map('intval', $db->query($sql)->fetchAll(PDO::FETCH_COLUMN));
$nodes = $db->query("EXPLAIN QUERY PLAN ".$sql)->fetchAll(PDO::FETCH_ASSOC);
$plan = implode(PHP_EOL, array_column($nodes, 'detail'));
echo implode(', ', $ids), PHP_EOL, $plan, PHP_EOL;
PHP,
        "date(created_at) = '2025-04-10'",
        "created_at >= '2025-04-10 00:00:00' AND created_at < '2025-04-11 00:00:00'",
        ['Result identity unchanged' => '$ids === [2, 3]', 'Index supplies a range search' => 'str_contains($plan, "SEARCH") && str_contains($plan, "orders_created_idx")', 'Midnight begins the day' => 'in_array(2, $ids, true)', 'Next midnight belongs to next day' => '!in_array(4, $ids, true)'],
        [
            'Using PostgreSQL EXPLAIN' => 'https://www.postgresql.org/docs/current/using-explain.html',
            'SQLite EXPLAIN QUERY PLAN' => 'https://sqlite.org/eqp.html',
        ],
        "PostgreSQL events.created_at is timestamptz and has a B-tree index. A report for a business day in Europe/Berlin applies DATE(created_at AT TIME ZONE 'Europe/Berlin'). A test plan scans many event rows.",
        [
            ['How should the caller derive the two timestamp parameters?', 'Convert each of the two local calendar midnights to an instant.', 'The consecutive local boundaries can be fewer or more than 24 hours apart.', 'Convert the opening midnight and add exactly 24 hours.', 'That can be wrong during a clock change.', 'Use UTC midnight for both limits without doing a local conversion.', 'The report is specified in Berlin time.'],
            ['Which predicate uses the plain indexed event column for the intended bounded lookup?', 'created_at >= :start AND created_at < :end', 'The column remains eligible for the range operation and adjacent windows are disjoint.', 'created_at BETWEEN :start AND :end', 'BETWEEN includes the next window’s exact opening boundary.', 'DATE(created_at) = :day', 'This changes time-zone semantics and can fail to use the plain index for the date.'],
            ['Under what workload might PostgreSQL still prefer a sequential scan?', 'When most rows match the selected range.', 'A large fraction of the table may be cheaper to read sequentially.', 'When a range predicate has both endpoints.', 'Valid bounds can be index conditions.', 'Only when the index has been deleted.', 'The planner can choose a scan with the index present.'],
            ['Which plan evidence shows a range is used as an actual index condition?', 'Index Cond lists the timestamp bounds on the relevant index scan.', 'An index condition defines which index entries qualify.', 'The query text contains the table name.', 'That is unrelated to how the executor reads the table.', 'An unrelated sort node appears near the top.', 'A sort does not establish a bounded index access path.'],
        ],
        ['Rewrite the Berlin report for correct timestamp filtering through a daylight-saving change.', 'Derive the start instant from local midnight on the report date, and the end instant from midnight of the next local date. Bind both instants in a half-open range against created_at. Compare with the local-day result for known boundary rows.'],
        ['How would you verify the query rewrite still helps on a production-like workload?', 'Run EXPLAIN ANALYZE with buffers on a safe realistic fixture, comparing returned IDs, actual rows, loops and buffers before and after. Compare selective and broad date ranges with up-to-date statistics.'],
    ),
];
