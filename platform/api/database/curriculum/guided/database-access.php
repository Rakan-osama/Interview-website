<?php

$lab = require __DIR__.'/support/design-lab.php';
$local = ['exercise' => [
    'kind' => 'fixture', 'fileName' => 'exercise.php',
    'requirements' => 'Use PHP 8.3 or later with PDO SQLite. The fixture creates an in-memory database.',
    'runCommand' => 'php exercise.php',
]];
$offsetBackfill = <<<'PHP'
        $select = $db->prepare('SELECT id FROM entries WHERE processed = 0 ORDER BY id LIMIT 2 OFFSET ?');
        $select->bindValue(1, $cursor, PDO::PARAM_INT);
        $select->execute();
        $batch = $select->fetchAll(PDO::FETCH_COLUMN);
        if ($batch === []) { return $visited; }
        $update = $db->prepare('UPDATE entries SET processed = 1 WHERE id = ?');
        foreach ($batch as $id) {
            $update->execute([$id]);
            $visited[] = $id;
        }
        $cursor += count($batch);
PHP;
$keysetBackfill = str_replace(
    ['WHERE processed = 0 ORDER BY id LIMIT 2 OFFSET ?', '$cursor += count($batch);'],
    ['WHERE processed = 0 AND id > ? ORDER BY id LIMIT 2', '$cursor = (int) end($batch);'],
    $offsetBackfill,
);

return [
    '5-1' => $lab(
        'A composite index arranges keys in column order. When a query fixes the leading columns with equality, the database can often read the relevant entries in the order of the next column.',
        'Use a composite SQLite index to filter the tenant and status and return rows ordered by creation time.',
        ['The starter table has no index for the two filters and ordering. Inspect the query plan.', 'The index groups entries by tenant, then status, then time. Once the first two values are fixed, the remaining entries are already ordered.', 'The local plan uses SQLite wording. Compare plans and examined rows on the production engine with representative data before making the same index choice there.'],
        'Starter scans and sorts. Fixed uses the composite index and preserves ordered IDs.', 'Place the equality keys before the order key in the index.',
        <<<'PHP'
$db = new PDO('sqlite::memory:');
$db->exec('CREATE TABLE orders (id INTEGER PRIMARY KEY, tenant_id INTEGER, status TEXT, created_at INTEGER)');
$db->exec("INSERT INTO orders VALUES (1, 7, 'open', 20), (2, 7, 'closed', 15), (3, 8, 'open', 12), (4, 7, 'open', 10)");
// Build the report index here.
$sql = "SELECT id FROM orders WHERE tenant_id = 7 AND status = 'open' ORDER BY created_at";
$plan = implode(' | ', array_column($db->query('EXPLAIN QUERY PLAN '.$sql)->fetchAll(PDO::FETCH_ASSOC), 'detail'));
$ids = $db->query($sql)->fetchAll(PDO::FETCH_COLUMN);
echo $plan, PHP_EOL, json_encode($ids, JSON_THROW_ON_ERROR), PHP_EOL;
PHP,
        '// Build the report index here.', '$db->exec("CREATE INDEX orders_report_idx ON orders (tenant_id, status, created_at)");',
        ['Report uses intended index' => 'str_contains($plan, "orders_report_idx")', 'No separate sort for this fixture' => '!str_contains($plan, "TEMP B-TREE")', 'Results retain filter and ordering' => '$ids === [4, 1]', 'Order count remains two' => 'count($ids) === 2'],
        ['MySQL multiple-column indexes' => 'https://dev.mysql.com/doc/refman/8.4/en/multiple-column-indexes.html', 'SQLite query plan output' => 'https://sqlite.org/eqp.html'],
        "WHERE team_id = ? AND state = ? ORDER BY occurred_at ASC\nBaseline plan: broad scan, then explicit sort.",
        [
            ['Which index is a sensible candidate for this query?', '(team_id, state, occurred_at)', 'The equality-constrained prefix can leave matching rows ordered by occurred_at.', '(occurred_at) alone', 'That can order rows but may scan many outside the team and state filters.', '(state) alone', 'That does not align both filters and order.'],
            ['What evidence should determine whether to keep the index?', 'Representative query plans, rows examined, and workload measurements', 'Index costs and selectivity depend on the workload and engine.', 'Only the index name', 'Naming does not prove the planner chooses it.', 'One run on an empty table', 'An empty dataset cannot demonstrate production selectivity.'],
            ['What trade-off comes with adding an index?', 'Extra storage and maintenance on writes', 'Database writes must maintain index entries.', 'The table can no longer have a primary key', 'Multiple indexes can exist.', 'Every lookup automatically becomes constant time', 'An index has its own search and maintenance costs.'],
            ['If team and state are fixed and matching timestamps are 12 and 8, in what order should results come back?', '8 then 12', 'The query requests ascending time within the selected group.', '12 then 8', 'That is descending order.', 'Either, because equality removes ORDER BY', 'The order clause still applies.'],
        ],
        ['Propose an index and a validation method, including write costs.', 'Try a composite index with team and state before occurrence time. Compare before and after plans on a representative dataset and check rows examined, latency, sort work, and impact on writes.'],
        ['Which tests help ensure the change preserves correctness and helps the target query?', 'Use fixtures with multiple teams and states. Assert exact rows and ordering, then compare the plan and measured work for the same query over realistic data.'],
    ) + $local,
    '5-2' => $lab(
        'Cache-aside reads serve a cached value until it is invalidated or expires. A price update needs to invalidate the cache only after the authoritative write succeeds.',
        'Remove the cached price after the committed update, while preserving it when an update is declined.',
        ['The cache initially holds 200, matching the store.', 'The starter commits 250 but leaves 200 in the cache, so reads can still show the old price.', 'Invalidate after the commit outcome is known. This fixture uses a success flag; real applications should attach the action to the transaction’s commit boundary.'],
        'Starter reads 200 after success. Fixed reads 250 and repopulates the cache.', 'Look immediately after the successful store assignment.',
        <<<'PHP'
function changePrice(array &$store, array &$cache, string $sku, int $amount, bool $committed): void
{
    if (!$committed) { return; }
    $store[$sku] = $amount;
}
function readPrice(array $store, array &$cache, string $sku): int
{
    return $cache[$sku] ??= $store[$sku];
}
$store = ['pen' => 200, 'pad' => 100];
$cache = $store;
changePrice($store, $cache, 'pen', 250, true);
$observed = readPrice($store, $cache, 'pen');
echo $observed, PHP_EOL;
PHP,
        '$store[$sku] = $amount;', '$store[$sku] = $amount;'."\n".'    unset($cache[$sku]);',
        ['Fresh price visible' => '$observed === 250', 'Cache reflects authoritative value after next read' => '$cache["pen"] === 250', 'Other products retained' => '$cache["pad"] === 100', 'Rejected update leaves price and cache intact' => '(static function () use (&$store, &$cache): bool { changePrice($store, $cache, "pen", 1, false); return $store["pen"] === 250 && $cache["pen"] === 250; })()'],
        ['Laravel cache' => 'https://laravel.com/docs/12.x/cache', 'Laravel database transactions' => 'https://laravel.com/docs/12.x/database#database-transactions'],
        "Catalogue item K: cached price 400. A database update to 450 commits. A later attempted update to 470 rolls back.",
        [
            ['When should the key be invalidated for the successful change?', 'After commit', 'The authoritative new value is then available to cache readers.', 'Before the transaction decides its outcome', 'A refill can read the old value and persist it.', 'Only after a later unrelated product changes', 'That does not tie invalidation to the write.'],
            ['Which key scope avoids clearing every item?', 'A product key including the necessary catalogue or tenant scope', 'The invalidation targets the affected visible entry.', 'One global value for every product', 'Unrelated records would share the same key.', 'A random value generated for each read', 'Reads would no longer find a predictable entry.'],
            ['What does a bounded TTL provide?', 'A limit on the lifetime of a stale entry in simple cases', 'It is a backstop when direct invalidation is delayed or missed.', 'A guarantee that every read immediately sees a commit', 'An entry may remain present until invalidation or expiry.', 'Automatic transaction rollback', 'TTL does not affect database state.'],
            ['After the successful commit and the later rollback, what price should a fresh read show?', '450', 'The second write never became authoritative.', '470', 'The later change rolled back.', '400', 'The first update committed.'],
        ],
        ['Describe a write and cache consistency policy for price updates.', 'Commit authoritative data first, then invalidate the scoped key or advance its generation. Use a bounded TTL as a backstop. Track failures and decide how to prevent a racing refill from reintroducing stale data when strict freshness is required.'],
        ['Give a test sequence that covers commit and rollback.', 'Prime the cache, commit a different value, and assert the next read sees that value. Roll back a later change and assert the committed price is still observed.'],
    ),
    '5-3' => $lab(
        'Offset pagination counts positions in the result that exists at query time. In a backfill, marking a row processed changes that result and shifts later rows under the offset.',
        'Process every row in batches using its stable ID as the continuation boundary.',
        ['The first batch processes IDs 1 and 2. They no longer match processed = 0.', 'An offset of two starts after the first two remaining rows, skipping IDs 3 and 4.', 'Filter for IDs greater than the last processed ID instead. Update the checkpoint only after the batch succeeds.'],
        'Starter leaves IDs 3 and 4 unprocessed. Fixed leaves none.', 'Advance using the last ID read rather than a count of rows no longer present.',
        <<<'PHP'
$db = new PDO('sqlite::memory:');
$db->exec('CREATE TABLE entries (id INTEGER PRIMARY KEY, processed INTEGER NOT NULL)');
$db->exec('INSERT INTO entries VALUES (1,0), (2,0), (3,0), (4,0), (5,0)');
function backfill(PDO $db): array
{
    $cursor = 0;
    $visited = [];
    while (true) {
        $select = $db->prepare('SELECT id FROM entries WHERE processed = 0 ORDER BY id LIMIT 2 OFFSET ?');
        $select->bindValue(1, $cursor, PDO::PARAM_INT);
        $select->execute();
        $batch = $select->fetchAll(PDO::FETCH_COLUMN);
        if ($batch === []) { return $visited; }
        $update = $db->prepare('UPDATE entries SET processed = 1 WHERE id = ?');
        foreach ($batch as $id) {
            $update->execute([$id]);
            $visited[] = $id;
        }
        $cursor += count($batch);
    }
}
$visited = backfill($db);
echo json_encode($visited, JSON_THROW_ON_ERROR), PHP_EOL;
PHP,
        $offsetBackfill, $keysetBackfill,
        ['Every ID visited in order' => '$visited === [1, 2, 3, 4, 5]', 'No unprocessed entries' => '(int) $db->query("SELECT COUNT(*) FROM entries WHERE processed = 0")->fetchColumn() === 0', 'Last batch can be partial' => 'end($visited) === 5', 'Re-running does no extra work' => 'backfill($db) === []'],
        ['Laravel chunking records by ID' => 'https://laravel.com/docs/12.x/eloquent#chunking-results'],
        'A worker repeatedly queries ORDER BY id LIMIT 2 OFFSET n WHERE migrated = 0, then marks its two selected rows as migrated.',
        [
            ['Why does increasing the offset skip work?', 'Processed rows disappear from the filtered result before the next query', 'The remaining rows shift into earlier positions.', 'ORDER BY id randomly sorts the rows', 'The order itself is deterministic.', 'Updating a row changes its primary key', 'The fixture changes only whether it matches the filter.'],
            ['Which cursor is safe for these updates?', 'Last processed ID from the stable ordered key', 'The continuation boundary does not depend on how many rows still match.', 'The number of records originally present', 'That is a count rather than an ordered key.', 'The value of migrated', 'Many rows share that value.'],
            ['When should a persisted checkpoint move?', 'After successful completion of its batch', 'A retry should be able to process a failed batch again.', 'Before running the batch', 'A failed batch may then never get retried.', 'Whenever the connection is opened', 'Connecting does not establish completed work.'],
            ['Initially IDs 11,12,13,14,15 are pending. The first batch removes 11 and 12 from that result. What does OFFSET 2 now start from?', '15', 'The remaining order is 13,14,15; skipping two starts at 15.', '13', 'That is the result with no offset.', '14', 'That would use offset one.'],
        ],
        ['Sketch a resumable backfill that stops at a captured high-water mark.', 'Capture a maximum ID if new rows should be outside this run. Read batches in ID order after the checkpoint, bounded by that maximum. Apply idempotent updates and store the last successful ID after each batch.'],
        ['Describe a failure-and-resume test.', 'Seed five pending rows with batch size two. Interrupt after one committed batch, resume, assert exact final coverage and verify the first two rows did not receive duplicate side effects.'],
    ) + $local,
    '5-7' => $lab(
        'A soft-deleted record still exists. If the business lets a new active item reuse its slug, the database constraint must enforce uniqueness among active rows.',
        'Allow slug reuse after soft deletion, while still rejecting two active rows with the same slug.',
        ['The starter uses a unique index across every row.', 'The old row is deleted logically but still occupies the slug in that index.', 'SQLite supports a partial unique index whose predicate selects active rows. A later restore still needs to handle conflicts with the new active row.'],
        'Starter rejects reuse. Fixed permits reuse and rejects duplicate active rows and conflicting restores.',
        'Apply the uniqueness rule to the active-row predicate.',
        <<<'PHP'
function writeSlug(PDO $db, string $slug, ?string $deletedAt): bool
{
    try {
        return $db->prepare('INSERT INTO entries(slug, deleted_at) VALUES (?, ?)')->execute([$slug, $deletedAt]);
    } catch (PDOException $error) {
        if ($error->getCode() !== '23000') { throw $error; }
        return false;
    }
}
function restore(PDO $db, int $id): bool
{
    try {
        return $db->prepare('UPDATE entries SET deleted_at = NULL WHERE id = ?')->execute([$id]);
    } catch (PDOException $error) {
        if ($error->getCode() !== '23000') { throw $error; }
        return false;
    }
}
$db = new PDO('sqlite::memory:');
$db->exec('CREATE TABLE entries (id INTEGER PRIMARY KEY, slug TEXT NOT NULL, deleted_at TEXT)');
$db->exec('CREATE UNIQUE INDEX entries_slug ON entries (slug)');
$createdOld = writeSlug($db, 'guide', '2026-02-01');
$reused = writeSlug($db, 'guide', null);
$duplicate = writeSlug($db, 'guide', null);
$restored = restore($db, 1);
echo $reused ? 'allowed' : 'rejected', PHP_EOL;
PHP,
        'UNIQUE INDEX entries_slug ON entries (slug)', 'UNIQUE INDEX entries_slug ON entries (slug) WHERE deleted_at IS NULL',
        ['Archived row stored' => '$createdOld', 'Slug can be reused by a new active row' => '$reused', 'Duplicate active slug rejected' => '!$duplicate', 'Conflicting restore rejected' => '!$restored', 'Unrelated slug still allowed' => 'writeSlug($db, "another-guide", null)'],
        ['SQLite partial indexes' => 'https://sqlite.org/partialindex.html', 'Laravel soft deleting' => 'https://laravel.com/docs/12.x/eloquent#soft-deleting'],
        'Inventory handles may be reused after an item is archived. Two active items with the same handle are forbidden. Restoring an archived item can conflict.',
        [
            ['Where does the invariant need enforcement under concurrent creates?', 'An engine-appropriate database constraint', 'Two writers can both pass a separate application pre-check.', 'Only the form validator', 'The form cannot coordinate concurrent transactions.', 'Only the archive listing screen', 'Listing logic does not enforce writes.'],
            ['What does a partial index predicate select in this policy?', 'Rows that are currently active', 'Uniqueness applies to the namespace that the policy defines.', 'All archived rows only', 'That would not enforce active uniqueness.', 'Only the most recently created row', 'That would allow duplicates in other active rows.'],
            ['What must restore do when the archived row’s handle is already in use?', 'Report a conflict and preserve the current active row', 'Restore must respect the same invariant as creation.', 'Activate both because one is older', 'That violates active uniqueness.', 'Overwrite the current item silently', 'That would discard an unrelated incumbent.'],
            ['One archived row has handle h and no active item uses it. Should a new active row with h be accepted under this policy?', 'Yes', 'Archived rows do not reserve the active namespace.', 'No, archiving always reserves names', 'That is a different business policy.', 'Only if all old records are physically removed', 'The problem explicitly permits coexistence with archived rows.'],
        ],
        ['Explain how to apply this policy on an engine without partial indexes.', 'Choose an engine-supported representation for the active namespace and enforce it with a unique constraint, for example an active reservation table updated transactionally. Specify the restore conflict behavior explicitly.'],
        ['Give the regression sequence for creation, archive, reuse, and restore.', 'Create an active item, reject a duplicate, archive it, then create an active replacement with the same handle. Attempt restore and assert a conflict with only the replacement active.'],
    ) + $local,
];
