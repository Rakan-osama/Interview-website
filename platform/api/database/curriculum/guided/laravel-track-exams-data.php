<?php

$exam = require __DIR__.'/support/laravel-track-exam.php';

return [
    'track-exam:laravel-migrations' => $exam(
        'migrations',
        'A migration changes the schema shared by old and new processes during rollout. Adding a nullable field first lets both versions keep running while existing data is populated.',
        'Sequence an orders schema change so both versions remain usable during the rollout.',
        <<<'PHP'
Schema::table('orders', function (Blueprint $table) {
    $table->renameColumn('status', 'fulfillment_status');
});
// The current workers still read and write orders.status.
PHP,
        ['Identify every reader and writer of the old column.', 'Expand first by adding the new column, then establish a write and read strategy for mixed versions.', 'Schedule removal only after data parity and rollback compatibility are verified.'],
        'The old workers continue reading status while the new code gains a populated fulfillment_status. The old field is retired separately.',
        'Code rollback is only useful if the old code still understands the current schema and data.',
        'Add the new column without removing the old one. Establish compatible writers, backfill in batches, verify parity, and switch readers. Contract in a later release after draining old writers and closing the rollback window.',
        ['Run last release and current release integration tests in parallel against the expanded schema.', 'Record how many rows differ after backfill and prove the report reaches zero while representative writes continue.'],
        "An invoices table has 30 million rows and a legacy integer cents column. Workers on release 8 use cents. Release 9 introduces amount_minor and a new search index. Operations require rollback during the next 24 hours.",
        [
            ['Which migration should ship in the expansion release?', 'Add amount_minor and keep cents available.', 'Both application releases can use the expanded schema.', 'Rename cents immediately.', 'Release 8 still needs the old name.', 'Drop cents and hide the outage with queue retries.', 'Retries cannot recover a missing data contract.'],
            ['Which approach gives the strongest evidence that the backfill is safe to resume?', 'Keyset batches with repeatable updates and a recorded checkpoint.', 'Interrupted work can restart without skipping rows or multiplying writes.', 'One large transaction that must start over each time.', 'It has no resumable progress boundary.', 'Offload indexing and assume all rows were populated.', 'An index build is not a backfill proof.'],
            ['When is dropping cents compatible with this rollback requirement?', 'After the rollback window closes and no old writer or reader still needs it.', 'Removing it earlier can break the supported fallback release.', 'As soon as release 9 starts its first worker.', 'Most workers may still be on release 8.', 'After deployment on any one host.', 'The schema is shared across hosts.'],
            ['What extra check is needed when planning the PostgreSQL index operation?', 'Verify lock impact and transaction requirements on production-like data.', 'The index operation can affect availability independent of schema correctness.', 'Only estimate the number of columns in the table.', 'Column count does not measure waits or DDL behavior.', 'Confirm that the Laravel migration has a class name.', 'A valid class can still run disruptive DDL.'],
        ],
        ['Give the order of releases for moving invoice readers and writers to amount_minor.', 'Expand the schema, introduce a compatible write policy, backfill and verify parity, switch reads, and keep cents through the rollback period. Contract only after the old consumers are gone.'],
        ['What evidence does a rollback rehearsal need beyond artisan migrate:status?', 'Run the previous application version against the expanded schema after current users make representative writes. Verify read and write outcomes and the correctness of both values.'],
        ['Expansion' => 'Adding a compatible schema capability ahead of a code switch.', 'Backfill' => 'Populating existing records with a value required by a newer representation.', 'Compatibility window' => 'The period when both versions must work against shared state.', 'Contraction' => 'Removing obsolete schema after dependency and rollback checks.'],
    ),
    'track-exam:laravel-eloquent' => $exam(
        'eloquent',
        'Reading a relationship as a property can trigger an extra SQL query per record. Eager loading and relationship counts express what data the page needs before it serializes the result.',
        'Stop a subscriber list from issuing one database query per row while keeping account scope.',
        "Subscriber::where('account_id', 7)->limit(25)->get();\nFor each row, the list reads plan.name and counts visits.\nTrace: 1 subscriber query, 25 plan queries, 25 visit count queries.",
        ['Match each extra query to one use of a relationship.', 'Select eager loading for displayed plan data and a count for visits.', 'Keep ownership filtering and assert both output and query count.'],
        'The list still displays the correct plan names and visit counts, with an SQL query count that does not grow linearly with page size.',
        'If only the count is displayed, fetching every Visit model is unnecessary.',
        'Keep the account scope on the main builder. Add with("plan") and withCount("visits"), then use visits_count when formatting each result.',
        ['Use records from two accounts to verify the response boundary.', 'Measure the number of queries for two page sizes and compare it with the existing lazy-loading trace.'],
        "A project endpoint shows owner.name and open_task_count for each project in the current workspace. The code reads owner in a loop and calls tasks()->where('status', 'open')->count() for each project.",
        [
            ['How should the owner name be loaded for this response?', 'Eager load the owner relationship on the scoped project query.', 'The related owners can be loaded together.', 'Call owner()->first() once per project.', 'That adds one lookup per row.', 'Select projects without a workspace filter to deduplicate owners.', 'That can broaden the project list beyond its tenant.'],
            ['Which mechanism replaces the per-row count for open tasks?', 'A filtered withCount relationship with an explicit alias.', 'It calculates the relevant count without loading each task model.', 'An unconstrained withCount of all tasks.', 'Closed tasks would be counted as well.', 'The collection size for all projects in that workspace.', 'Project count does not measure its tasks.'],
            ['What does Project::whereKey(...)->update(...) imply for per-model observers?', 'Mass updates do not dispatch the usual model updating or updated events.', 'The affected models are not individually retrieved.', 'They run for every selected row before SQL begins.', 'The builder applies the update directly.', 'Observers run only when the result is serialized.', 'Serialization is unrelated to these events.'],
            ['How would you retain a test boundary around workspace visibility?', 'Seed two workspaces with projects and overlapping display names.', 'The response must be scoped by identity even when names are alike.', 'Create only the expected workspace.', 'That cannot catch leakage from a competitor workspace.', 'Verify every row’s owner name is nonempty.', 'It does not prove workspace membership.'],
        ],
        ['Show how to build the endpoint’s Eloquent query while keeping its response contract.', 'Start from the workspace-scoped Project builder. Eager load owner and add a constrained, aliased count for open tasks. Use the loaded relation and count attribute in the response and preserve the existing tenant scope.'],
        ['Give a test that detects both performance regression and cross-workspace data exposure.', 'Seed representative projects in two workspaces and include open and closed tasks. Verify IDs, names, and counts. Exercise two page sizes and check that query count stays bounded rather than increasing with each returned project.'],
        ['Lazy loading' => 'Performing a relationship query when the relation is first accessed.', 'Eager loading' => 'Loading necessary relations for a set of models before iterating.', 'Relationship count' => 'A derived count based on a declared relation and optional conditions.', 'Query scope' => 'A reusable constraint that narrows the Eloquent builder.'],
    ),
    'track-exam:laravel-collections' => $exam(
        'collections',
        'A collection transforms the items it already holds. Filtering on a collection after retrieval leaves the database query broad. Use the builder for data selection and the collection for shaping a bounded result.',
        'Return a small active-user list as an indexed JSON array without materializing all user records.',
        <<<'PHP'
$result = User::all()
    ->filter(fn ($user) => $user->active)
    ->take(100)
    ->map(fn ($user) => ['id' => $user->id]);
PHP,
        ['Identify which call materializes the query.', 'Move the filter, limit, and stable ordering to the builder.', 'Reindex the transformed output when preserving sparse keys would change JSON shape.'],
        'The database returns at most 100 active users in stable order and the transformed result serializes as a JSON array.',
        'Some collection operations preserve original keys. Call values() if the response contract asks for consecutive numeric positions.',
        'Apply where, orderBy on a stable key, and limit before get(). Transform the fetched users with map(), then use values() for a numeric JSON list.',
        ['Log SQL and confirm filtering, limit, and order execute in the database before PHP maps the result.', 'Render a fixture with nonconsecutive collection keys and compare the resulting JSON array shape.'],
        "An export uses User::get()->filter(...)->map(...). It holds two million records briefly, and selected records have preserved keys 3, 18, 41. The API contract is a list.",
        [
            ['Which change reduces records materialized by PHP at the source?', 'Apply the relevant WHERE conditions on the Eloquent builder before retrieving records.', 'The database can send only matching rows.', 'Use map before filter on the full collection.', 'The full query result is still already loaded.', 'Unset one entry after each iteration.', 'That does not reduce the initial retrieval.'],
            ['What does values() do on a collection with keys 3, 18, and 41?', 'Returns a collection with numeric keys 0, 1, and 2.', 'It resets the indices while keeping their item order.', 'Sorts the records by an application field.', 'Reindexing does not sort values.', 'Groups all items under key 0.', 'Each value gets its own index.'],
            ['Which boundary still needs work if the matching data alone has two million rows?', 'Process in a bounded lazy or chunked stream if the response supports it.', 'The caller must avoid buffering the full matching output too.', 'Call collect() again after producing a plain array of all rows.', 'The allocation is still unbounded.', 'Rely on values() to free database rows automatically.', 'The method only reindexes collection items.'],
            ['What should a test assert after moving filtering to SQL?', 'The same qualifying records and required JSON shape are returned.', 'Optimization must preserve public behavior.', 'Every fixture is assigned a sequential database ID.', 'Storage IDs do not define JSON indexing.', 'Only that the endpoint completes under a timeout.', 'Wrong records can still return quickly.'],
        ],
        ['Explain the responsibility of the database and the collection in the export.', 'The builder selects and orders matching rows within the intended boundary. The collection or streamed transformation maps each selected record to the public form. Reindex lists where they retain sparse numeric keys.'],
        ['Give verification for a small response and the large-file path.', 'For a small fixture, assert the ordered array and field names. For the large export, measure peak memory while verifying selected IDs and ensure the output paths do not accumulate the entire result in PHP.'],
        ['Collection' => 'An ordered set of in-memory items with transformation methods.', 'Builder' => 'The object that accumulates SQL query operations before execution.', 'Mapping' => 'Replacing each item with the result of a transformation.', 'Reindexing' => 'Assigning consecutive numerical keys while retaining item order.'],
    ),
    'track-exam:laravel-sessions' => $exam(
        'session',
        'A session connects multiple requests to server-side state. Two requests can both read the same old value and save conflicting replacements. A supported session lock can serialize routes that modify the same session.',
        'Preserve both edits from two simultaneous requests in one checkout session.',
        "Session starts with cart_count=2.\nRequest A reads 2 and saves 3. Request B reads 2 and saves 3.\nThe intended final cart_count is 4.",
        ['Write down the read, compute, and write steps for each request.', 'Choose a session driver and lock setup that coordinates requests on all app instances.', 'Check which state should instead persist in a real cart record.'],
        'Both increments are reflected as 4 in a session lock test. An independent browser session remains free to make progress.',
        'A lock only protects participants that use the same store and key for the whole read-modify-write boundary.',
        'Use supported session blocking on the relevant modifying routes with a lock-capable shared cache. Prefer a durable atomic cart operation if checkout correctness depends on the result beyond the current browser.',
        ['Send competing requests using the same session and assert the final value equals both increments.', 'Repeat with two session IDs so the locking boundary does not serialize unrelated users.'],
        "A two-node Laravel app stores sessions on a node-local file driver. The same browser alternates nodes. It also sends simultaneous requests to update checkout preferences.",
        [
            ['Why can the browser see different checkout values even without concurrency?', 'The shared cookie can reference state stored only on a different node.', 'The file session state is local to each application host.', 'PHP issues a new application identity for every route name.', 'Route names do not select the session owner.', 'A session is required to forget state on the next request.', 'Its purpose is to retain state across requests.'],
            ['Which change addresses the cross-node state issue?', 'Use shared session storage accessible to both nodes.', 'Both nodes can read the same authoritative session entry.', 'Give each node a unique cookie name for the same application.', 'That can create separate sessions.', 'Keep node-local files and delete the browser cookie after writes.', 'That discards identity across requests.'],
            ['What must be true for two simultaneous modifying routes to be protected?', 'Both participate in compatible session blocking under a shared atomic lock store.', 'One writer taking a lock cannot block a writer that ignores it.', 'Only the faster update uses session blocking.', 'The other request can still overlap.', 'Both routes return the same status code.', 'Response status does not serialize writes.'],
            ['Where should a confirmed order persist?', 'In durable application storage under its own identifier.', 'Business records should outlive any single browser session.', 'Only in session flash data.', 'Flash data is intended for short-lived messages.', 'In a temporary middleware variable.', 'The variable ends with the request.'],
        ],
        ['Choose a session setup for the two-node app and explain how it handles overlapping writes.', 'Configure shared session state and a supported distributed cache lock for the modifying routes. Keep lock times bounded. Use a transactional domain record where preferences affect irreversible fulfillment.'],
        ['Describe a test that distinguishes sticky routing from genuinely shared session storage.', 'Force a test browser’s requests onto alternating instances while reusing its session cookie. Verify previously written values are visible on both, then send overlapping writes and inspect the final state.'],
        ['Session ID' => 'The identifier used to look up a browser’s session data.', 'Session driver' => 'The configured mechanism that stores session state.', 'Session blocking' => 'A lock around participating requests that use the same session.', 'Lost update' => 'One concurrent write replaces a change based on an older read.'],
    ),
];
