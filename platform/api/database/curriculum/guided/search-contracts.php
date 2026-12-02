<?php

$lab = require __DIR__.'/support/design-lab.php';
$review = require __DIR__.'/support/artifact-exercise.php';
$scout = ['Laravel Scout search integration' => 'https://laravel.com/docs/12.x/scout'];
$query = ['Laravel Query Builder' => 'https://laravel.com/docs/12.x/queries'];

return [
    '51-0' => $lab(
        'A cursor must represent the sort position completely. For descending `created_at, id`, a next-page item has an earlier time or the same time with a lower ID. Using only time skips other items at the same timestamp.',
        'Keep same-timestamp records in the next page.',
        ['Run the cursor after record 9 at time 100.', 'Include the ID tie-breaker in the next-page predicate.', 'Verify page size, ordinary older records, and an exhausted cursor.'],
        'Starter skips record 8 at time 100. Fixed returns it before older records.',
        'Mirror every ordered column and its direction in the seek predicate.',
        <<<'PHP'
function nextIds(array $sorted, array $cursor, int $limit): array
{
    $eligible = array_filter($sorted, function (array $row) use ($cursor): bool {
        return $row['time'] < $cursor['time'];
    });
    return array_column(array_slice($eligible, 0, $limit), 'id');
}
$records = [['time' => 100, 'id' => 9], ['time' => 100, 'id' => 8], ['time' => 99, 'id' => 7], ['time' => 97, 'id' => 6]];
$cursor = ['time' => 100, 'id' => 9];
echo json_encode(nextIds($records, $cursor, 2)), PHP_EOL;
PHP,
        "return \$row['time'] < \$cursor['time'];",
        <<<'PHP'
return $row['time'] < $cursor['time']
            || ($row['time'] === $cursor['time'] && $row['id'] < $cursor['id']);
PHP,
        ['Tied record and next older record are included' => 'nextIds($records, $cursor, 2) === [8, 7]', 'Page limit is applied' => 'nextIds($records, $cursor, 1) === [8]', 'Older strict boundary continues correctly' => 'nextIds($records, ["time" => 99, "id" => 7], 3) === [6]', 'No remaining records returns empty list' => 'nextIds($records, ["time" => 97, "id" => 6], 3) === []'],
        ['Laravel cursor pagination' => 'https://laravel.com/docs/12.x/pagination#cursor-pagination'] + $query,
        'A marketplace lists results by price ascending, then ID ascending. A cursor points to (price 7, ID 12). The same query has rows (7, 11), (7, 13), and (8, 1).',
        [
            ['Which row should be first after the cursor?', '(7, 13)', 'It is the next larger complete sort tuple.', '(8, 1)', 'This skips an eligible equal-price row.', '(7, 11)', 'Its tuple is earlier in the declared order.'],
            ['Why include ID in the cursor?', 'It makes the position unique when primary sort values tie', 'Ordering among ties determines page boundaries.', 'It makes price sorting unnecessary', 'Price remains the primary criterion.', 'It automatically freezes every record across future requests', 'A seek cursor does not create a database snapshot.'],
            ['What must the cursor be bound to?', 'The relevant filter, sort, and authorized query context', 'A position from one result set need not make sense in another.', 'The last result byte length alone', 'Length does not define ordering or eligibility.', 'Any future sort using the same ID column', 'Changing sort changes cursor semantics.'],
            ['Which case reveals a mistaken snapshot promise?', 'Update a sortable value between page requests and inspect documented behavior', 'A live query can shift placement after cursor issuance.', 'Read all pages over static fixed fixtures only', 'It validates seek logic but not changing data.', 'Compare equal prices on the first page only', 'The snapshot question concerns across requests.'],
        ],
        ['Write the ascending predicate after price P and ID I.', 'Select rows where price is greater than P or price equals P and ID is greater than I. Match this tuple to the query’s exact ordering and context.'],
        ['Give a pagination regression for tied values and changed filters.', 'Use a page ending inside an equal-price group and verify all later IDs appear once. Change filters when reusing a cursor and verify the documented context mismatch behavior.'],
    ),
    '51-1' => $review(
        'Allow authorized filter combinations using a structured contract. Map approved fields and operators to fixed query behavior, bind data values, and bound complexity. Apply tenant visibility before choosing which rows count toward a page.',
        'Design a catalog filter API with bounded constraints and one mandatory scope.',
        "Allowed filters: category equality, price_min, price_max.\nAllowed sorts: newest and price ascending.\nMaximum 50 results.\nOnly active catalog rows in the authorized tenant are visible.\nUnknown operators are rejected.",
        ['Map known input names to explicit field and operator rules.', 'Validate and bind approved filter values.', 'Apply tenant and visibility conditions before ordering and paging.'],
        'Known filters yield scoped results under the limit. Unsupported or malformed inputs fail with clear feedback and no unauthorized records.',
        'The contract independently defines SQL structure, value data, query scope, and resource limits.',
        'Use a strict filter schema and finite operator/sort mapping. Bind parsed values, enforce required tenant visibility predicates, and bound pages and filter complexity.',
        ['Test each supported plan with benign values and the approved sorts.', 'Reject unsupported fields and oversized requests.', 'Use the same filters across two tenants and verify pagination is correct within each scope.'],
        $query + ['PHP PDO preparation' => 'https://www.php.net/manual/en/pdo.prepare.php'],
        'A multi-tenant list offers rating at least N, category equality, and sort by newest. Client requests are restricted to a documented set of fields, operators and values.',
        [
            ['How should query structure be chosen?', 'Map documented filter and sort keys to approved SQL/query-builder operations', 'The request describes an allowed feature rather than arbitrary syntax.', 'Bind the entire operator and column expression as one data value', 'Value parameters do not represent SQL structure.', 'Trust any operator the client recognizes', 'The server owns query and resource policy.'],
            ['Where should tenant visibility be applied?', 'In the scoped query before limit and pagination', 'Only eligible rows should compete for page positions.', 'After fetching an unrestricted page and discarding forbidden rows', 'This can leak counts or produce misleading sparse pages.', 'Only when creating the cursor, not when seeking later pages', 'Every result must remain scoped.'],
            ['What should an unsupported field do under the contract?', 'Return the documented validation error', 'It keeps interpretation explicit and within known query shapes.', 'Ignore the tenant policy to simplify the fallback', 'Scope remains mandatory.', 'Treat it as an approved field if it uses a common type', 'Type is not field authorization.'],
            ['What limits resource-intensive queries?', 'Bounded filter combinations, predicate values and page size as applicable', 'Limits should cover actual workload dimensions.', 'Only a maximum page count in the UI', 'Direct clients can submit different requests.', 'Only a fixed sort method', 'Other predicates and sizes can still drive cost.'],
        ],
        ['Define the filter controls from request validation through execution.', 'Parse known keys and ranges, choose fixed query operations, bind values and enforce tenant visibility and page size. Reject unknown inputs according to the contract.'],
        ['Which test proves scoping happens before pagination?', 'Arrange interleaved qualifying-looking rows from multiple tenants. Page one for tenant A must contain the expected number and identity of A’s visible records, with no contribution from B.'],
        label: 'Expose bounded filters through a scoped query contract',
    ),
    '51-2' => $review(
        'Search can reflect inventory before a recent update has been indexed. Treat displayed stock as a discovery hint. The guarded checkout write is authoritative for whether units can actually be reserved.',
        'Design the customer result when a search card still shows a recently sold item.',
        "Search index reports two units at revision 24.\nInventory database has zero units at revision 25.\nCustomer adds one to cart, then attempts checkout.\nProduct specifies a clear stock-conflict response and refreshed options.",
        ['Identify why the two readings can differ without either process failing.', 'Choose the boundary that protects the actual reservation.', 'Define conflict feedback and how to observe lag and recovery.'],
        'Checkout rejects the item under its current stock guard. The user receives a clear conflict, and delayed indexing can catch up independently.',
        'The product can display search data before it has made any commitment to reserve.',
        'Use search for candidate discovery. Check authoritative current stock under a guarded reservation write. Return the documented conflict or updated quote and observe indexing lag.',
        ['Pause an index worker and sell the last units.', 'Attempt checkout from a stale result and inspect stock and order state.', 'Resume indexing and verify search freshness recovers.'],
        $scout + ['PostgreSQL transaction isolation' => 'https://www.postgresql.org/docs/current/transaction-iso.html'],
        'The index says one unit is available. The database sold the last unit moments later. Before indexing catches up, a different customer submits an order relying on that search card.',
        [
            ['Which state decides whether the new order reserves stock?', 'The authoritative current stock at the guarded checkout boundary', 'Search can be behind the most recent allocation.', 'The latest stock value displayed to the browser', 'It can be a stale projection.', 'The timestamp of the most recent completed search request', 'Recent search can still read an old indexed record.'],
            ['What should the customer receive for no current stock?', 'The documented stock conflict or revised offer', 'It communicates that checkout could not honor the old availability.', 'A confirmed order without inventory, regardless of policy', 'The feature requires truthful guarded availability.', 'The same success response with an invisible change to quantity', 'The customer should see and accept any material change.'],
            ['What measurement helps validate indexing recovery?', 'End-to-end lag from inventory update to indexed state', 'It measures freshness across the relevant systems.', 'Only average SQL query time', 'Fast queries do not tell whether index work is delayed.', 'Only number of result cards on a page', 'Result count can stay constant while availability is stale.'],
            ['Which regression targets this exact race?', 'Expose the older search state while verifying checkout cannot allocate sold-out inventory', 'The two data planes are intentionally out of sync.', 'Synchronize all systems before testing checkout', 'The stale window disappears.', 'Only test an unavailable item after search already removed it', 'It does not exercise stale positive availability.'],
        ],
        ['Explain the flow from search hint to authoritative allocation.', 'Show available search information as a projection, validate price/stock at checkout, commit a guarded inventory decision, and return a clear conflict or updated offer when current facts differ.'],
        ['Give a safe recovery test with delayed index work.', 'Hold the projection, sell the unit, and prove checkout rejects attempts from old search results. Resume the indexer and assert the product’s search status catches up.'],
        label: 'Use authoritative inventory when search is stale',
    ),
    '51-3' => $lab(
        'An old index update can arrive after a delete. Keep the newer deletion version as a tombstone so the projector can reject incoming stale versions. A live rebuild needs a compatible way to replay updates received during the scan.',
        'Prevent a deleted item from coming back after a delayed event.',
        ['Run update v4, delete v6, and delayed update v5.', 'Ignore versions no newer than the stored record, including a tombstone.', 'Verify a legitimate later update is accepted only because this fixture explicitly allows re-creation.'],
        'Starter resurrects the item at v5. Fixed retains the v6 tombstone and accepts the allowed v7 example only.',
        'A deleted projection can still retain enough version evidence to reject old events.',
        <<<'PHP'
function project(?array $current, array $event): array
{
    return $event;
}
$v4 = ['version' => 4, 'visible' => true];
$v5 = ['version' => 5, 'visible' => true];
$v6 = ['version' => 6, 'visible' => false];
$v7 = ['version' => 7, 'visible' => true];
$after = project(project(project(null, $v4), $v6), $v5);
echo json_encode($after), PHP_EOL;
PHP,
        'return $event;',
        "return \$current !== null && \$event['version'] <= \$current['version'] ? \$current : \$event;",
        ['First version is applied' => 'project(null, $v4) === $v4', 'Late old event cannot replace tombstone' => '$after === $v6', 'Repeated deletion is safe' => 'project($v6, $v6) === $v6', 'Allowed newer creation applies' => 'project($after, $v7) === $v7'],
        $scout + ['Apache Kafka design and log compaction' => 'https://kafka.apache.org/42/design/design/'],
        'A search consumer applies product revision 12 as a delete. Revision 11 then arrives late. The importer will also rebuild the projection while new updates occur.',
        [
            ['What should happen to revision 11?', 'Reject it as stale relative to the revision 12 deletion', 'The later record version remains authoritative.', 'Apply it because it arrived after the delete', 'Arrival does not determine source version order.', 'Discard all future revisions permanently', 'Later authorized re-creation is a separate policy choice.'],
            ['Why keep version metadata after removing visible content?', 'It preserves evidence of the newer state for stale-event comparison', 'Deleting all metadata can make old events look new.', 'It ensures clients see the deleted content forever', 'Tombstone metadata need not expose content.', 'It eliminates all need for replay monitoring', 'Replay and retention still need operational checks.'],
            ['What must a live rebuild handle?', 'Changes during the scan, including deletions, before switching readers', 'A point-in-time scan alone can miss later mutations.', 'Only the fastest possible scan with no recorded update position', 'Speed does not guarantee completeness.', 'Recreating every historical record regardless of current source state', 'That ignores current deletion status.'],
            ['Which sequence verifies a no-resurrection rule?', 'Apply a newer delete, then replay an older update and inspect visibility', 'The stale event is deliberately delivered out of order.', 'Apply an update and delete in source order only', 'That can work without a stale guard.', 'Only count the total number of indexed records', 'The deleted item can reappear while an unrelated item is removed.'],
        ],
        ['Explain the state held for both live records and tombstones.', 'Retain the authoritative entity version regardless of visibility. Apply only approved newer events, and keep deletion evidence long enough to cover known retries and rebuild paths.'],
        ['Give a rebuild rehearsal with an update during catch-up.', 'Begin a snapshot rebuild, delete a listed item during the scan, then replay through the observed current watermark. Verify the replacement index does not expose the item before switching.'],
    ),
    '51-4' => $review(
        'Choose a search engine from relevance, query, and operating requirements. A database may meet simple text search now. A dedicated index can improve specific features but costs synchronization, access control, and operational work.',
        'Choose between database text search and a dedicated projection based on measured needs.',
        "Catalog has 30,000 products.\nSQL text search meets p95 of 70 ms against a 100 ms goal.\nNew requirement: typo tolerance and relevance across multilingual fields.\nTeam can operate another system only with an owner and lag/rebuild plan.",
        ['Separate performance already met from unmet relevance needs.', 'Define a judged query set and compare known options.', 'Include lifecycle, authorization, cost and freshness before choosing.'],
        'The selection depends on measured relevance and operational feasibility. Dedicated search is justified only if it delivers needed behavior enough to cover its consistency and ownership costs.',
        'Use quality evidence on real query shapes, beyond a latency score for one query.',
        'Collect relevance cases and current query metrics. Prototype database and dedicated options under realistic data. Evaluate privacy/scope, sync, rebuild, degraded behavior, cost and ownership.',
        ['Give both options the same judged queries and expected relevant results.', 'Measure latency under representative workload.', 'Test update, delete, tenant authorization, and rebuild behavior before enabling an external projection.'],
        $scout + ['PostgreSQL full-text search' => 'https://www.postgresql.org/docs/current/textsearch.html'],
        'Existing SQL text search satisfies latency but has poor ranking on misspelled customer queries. A dedicated engine prototype ranks better on a small sample. Deployment would need asynchronous synchronization.',
        [
            ['What evidence best justifies the extra system?', 'Measured relevance gains on representative labeled queries plus acceptable operational costs', 'This addresses the unmet requirement and its trade-off.', 'A lower latency for a single unrelated exact-ID lookup', 'That does not validate the ranking problem.', 'An assumption database search cannot ever rank text', 'Database options can already support multiple search features.'],
            ['Which new operational problem may appear?', 'Search can lag or diverge from authoritative writes', 'An asynchronous projection needs monitoring and recovery.', 'All database writes become automatically more durable', 'Adding an index does not change primary durability.', 'The search result can no longer be sorted', 'Dedicated systems can support sorting, depending on the design.'],
            ['What should happen to authorization in a projected search?', 'Apply current appropriate visibility rules throughout query and retrieval', 'A separate store can otherwise expose stale or private data.', 'Assume the initial indexing permission permanently authorizes every future read', 'Permissions can change.', 'Only add policy checks to the database UI', 'Projection consumers can bypass that interface.'],
            ['Which smoke test complements relevance and latency?', 'Rebuild with concurrent changes and verify scoped results and freshness prior to switch', 'It exercises an expected operational lifecycle.', 'Only count how many filters the new engine supports', 'That does not verify synchronization.', 'Check first-page latency with two records', 'It is not representative and says nothing about consistency.'],
        ],
        ['Make a recommendation framed as a decision under evidence.', 'Keep the simpler system if SQL can meet measured ranking and latency needs. If a prototype materially improves required relevance, adopt only with a tested sync, private-query, recovery and ownership plan.'],
        ['Which metrics will tell you if the decision works after rollout?', 'Track relevance and no-result rates for representative queries, latency, indexing lag, and recovered versus unresolved rebuild or sync errors.'],
        label: 'Choose search infrastructure from evidence',
    ),
];
