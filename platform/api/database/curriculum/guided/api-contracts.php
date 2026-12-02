<?php

$lab = require __DIR__.'/support/design-lab.php';
$http = ['HTTP Semantics' => 'https://www.rfc-editor.org/rfc/rfc9110.html'];

return [
    '4-1' => $lab(
        'An API response is a contract with clients. Build the public representation from deliberately selected fields so it stays stable as internal records evolve.',
        'Return a stable order representation and preserve the difference between omitted and loaded relationships.',
        ['The starter returns the entire record, which includes an internal workflow field.', 'Select only the promised fields when rendering an order. Include items only when they were loaded.', 'An unloaded list is omitted; a loaded list can be empty. Clients can distinguish those cases.'],
        'The fixed response contains id and total only for the shown record.', 'Build a new response array rather than returning the record.',
        <<<'PHP'
function orderResource(array $record): array
{
    return $record;
}
$record = ['id' => 8, 'total' => 900, 'workflowStatus' => 'ready'];
echo json_encode(orderResource($record), JSON_THROW_ON_ERROR), PHP_EOL;
PHP,
        '    return $record;',
        <<<'PHP'
    $public = ['id' => $record['id'], 'total' => $record['total']];
    if (array_key_exists('items', $record)) {
        $public['items'] = $record['items'];
    }
    return $public;
PHP,
        ['Public fields stay stable' => 'orderResource($record) === ["id" => 8, "total" => 900]', 'Unloaded items omitted' => '!array_key_exists("items", orderResource($record))', 'Loaded empty items exposed' => 'orderResource($record + ["items" => []])["items"] === []', 'Loaded item preserved' => 'orderResource($record + ["items" => ["Pen"]])["items"] === ["Pen"]'],
        ['Laravel API resources' => 'https://laravel.com/docs/12.x/eloquent-resources', 'HTTP Problem Details' => 'https://www.rfc-editor.org/rfc/rfc9457.html'],
        'GET /orders/8 returns {id,total}. PATCH /orders/8 rejected a negative quantity. GET /orders lists paginated results.',
        [
            ['What belongs in the successful detail response?', 'The documented fields such as id and total', 'An explicit representation isolates clients from data-model changes.', 'Every field on the order model', 'Internal fields are not automatically public contract fields.', 'The database column definitions', 'Clients need a representation rather than storage metadata.'],
            ['What distinguishes the negative-quantity response from a successful resource response?', 'A validation status and structured field errors', 'The client needs a machine-readable reason tied to the invalid field.', 'A success status containing only a generic string', 'That does not signal that validation failed.', 'An empty result', 'That loses the actionable error.'],
            ['Where should navigation information for a paginated list go?', 'In documented pagination links or metadata', 'Clients can continue without guessing how the server paginates.', 'In each order’s identifier', 'An ID identifies an order and should not carry list navigation.', 'Only inside a server log', 'A client cannot navigate from server-only logs.'],
            ['A list of items has been loaded and is empty. What should a documented loaded-items response return?', 'items: []', 'The field communicates that the relationship is known to be empty.', 'Always omit items', 'Omission is reserved here for an unloaded relationship.', 'items: "unloaded"', 'The known empty value is a list.'],
        ],
        ['Design a stable resource and error shape for a new order editor.', 'Return only documented resource fields. Use 422 for field validation failures and include structured errors keyed by field. Preserve pagination metadata on list endpoints.'],
        ['How would you catch both unexpected fields and accidental API error-format changes?', 'Assert the full shape of a successful resource and confirm unrelated model fields are absent. Send invalid quantity and assert status 422 and an error specifically for quantity.'],
    ),
    '4-2' => $lab(
        'Optimistic concurrency detects a stale edit using an expected version. The version comparison and write must occur in the same database statement or protected transaction.',
        'Reject an edit from version 1 when version 2 is already stored, while still allowing an edit based on version 2.',
        ['Two editors can start from the same old version.', 'The starter statement updates the requested row regardless of its saved version.', 'Add the expected version to the UPDATE predicate and increment it in the same statement. With this fixture, zero affected rows means the existing record did not match.'],
        'Starter overwrites Blue with Green. Fixed keeps Blue after the stale update.', 'Add version to the WHERE clause and bind the expected value.',
        <<<'PHP'
function changeTitle(PDO $db, int $version, string $title): bool
{
    $query = $db->prepare('UPDATE tasks SET title = ?, version = version + 1 WHERE id = 1');
    $query->execute([$title]);
    return $query->rowCount() === 1;
}
function readTask(PDO $db): array
{
    return $db->query('SELECT title, version FROM tasks WHERE id = 1')->fetch(PDO::FETCH_ASSOC);
}
$db = new PDO('sqlite::memory:');
$db->exec('CREATE TABLE tasks (id INTEGER PRIMARY KEY, title TEXT, version INTEGER)');
$db->exec("INSERT INTO tasks VALUES (1, 'Blue', 2)");
$stale = changeTitle($db, 1, 'Green');
$afterStale = readTask($db);
$current = changeTitle($db, 2, 'Amber');
echo json_encode($afterStale, JSON_THROW_ON_ERROR), PHP_EOL;
PHP,
        "WHERE id = 1');\n    \$query->execute([\$title]);", "WHERE id = 1 AND version = ?');\n    \$query->execute([\$title, \$version]);",
        ['Stale edit rejected' => '!$stale', 'Stale edit preserves data and version' => '$afterStale === ["title" => "Blue", "version" => 2]', 'Current edit succeeds' => '$current', 'Version increments once' => 'readTask($db) === ["title" => "Amber", "version" => 3]'],
        $http,
        "UPDATE documents SET title = ?, version = version + 1 WHERE id = ? AND version = ?;\nThe client includes an If-Match header derived from its last read.",
        [
            ['What must remain atomic?', 'Comparing the expected version and updating the record', 'A detached comparison leaves a window in which another write can occur.', 'Reading the title and drawing the edit form', 'Those operations may occur long before the write.', 'Returning a response and rendering a browser notification', 'That does not protect stored state.'],
            ['What HTTP status is appropriate if If-Match evaluates false?', '412 Precondition Failed', 'The client supplied a request precondition that no longer holds.', '201 Created', 'No new successful representation was created.', '204 No Content', 'That would indicate successful execution.'],
            ['What can the client do after learning its version is stale?', 'Reload the current representation and reconcile the intended edit', 'A conditional retry should use an informed merge or user decision.', 'Discard the precondition and overwrite immediately', 'That risks losing someone else’s edit.', 'Repeat the same precondition indefinitely', 'The stale version cannot become current through retries alone.'],
            ['Version 8 is stored and the predicate expects version 7. How many rows does the UPDATE match?', 'Zero', 'The expected version differs.', 'One', 'The ID alone is insufficient to match.', 'Two', 'The predicate targets the resource identified by one ID.'],
        ],
        ['Describe the update flow when two users edit the same record.', 'Return a version validator on read. Require it on write. Apply the conditional update atomically. One update based on the original version succeeds; the other gets a precondition failure and can reload.'],
        ['Give a regression sequence that proves a lost update cannot occur.', 'Have both clients read the same version. Apply the first update and then submit the second with the original validator. Assert the second fails and the stored content and version reflect only the first update.'],
    ) + ['exercise' => ['kind' => 'fixture', 'fileName' => 'conditional-update.php', 'requirements' => 'PHP 8.3 or later with PDO SQLite enabled. The exercise uses an in-memory database.', 'runCommand' => 'php conditional-update.php']],
    '4-3' => $lab(
        'Idempotency describes the intended effect of repeating an identical request. Setting a quantity to 4 leaves it at 4 on a retry. Adding 4 twice has two effects.',
        'Implement a PUT-style set-quantity operation that keeps the same final quantity on retry.',
        ['The current quantity is 2 and the request represents a replacement value of 4.', 'The starter interprets the replacement as an increment.', 'Assign the requested value. Repeating the same assignment keeps the same state.'],
        'Starter finishes at 10. Fixed finishes at 4.', 'Read the request field as an absolute value rather than a delta.',
        <<<'PHP'
function putQuantity(int $current, int $requested): int
{
    return $current + $requested;
}
$first = putQuantity(2, 4);
$retried = putQuantity($first, 4);
echo $retried, PHP_EOL;
PHP,
        '$current + $requested', '$requested',
        ['First call replaces quantity' => '$first === 4', 'Retry keeps same quantity' => '$retried === 4', 'Zero is a replacement value' => 'putQuantity(4, 0) === 0', 'New value overwrites old value' => 'putQuantity(4, 1) === 1'],
        $http,
        "PUT /carts/7/quantity {\"quantity\":4}\nPOST /shipping/labels creates a new label\nThe first response may be lost after the server commits.",
        [
            ['What should an identical retry of the shown PUT do?', 'Leave the quantity at 4', 'The request sets the representation to the same value.', 'Add another 4', 'That would be an increment operation.', 'Create another cart', 'The request addresses an existing quantity resource.'],
            ['What can make a create-label POST safe to retry at the application level?', 'A deduplication key scoped to the caller with a stored result', 'A retry can return the original result instead of creating a new label.', 'A longer timeout only', 'The original result can still be lost.', 'A new key on each retry', 'That intentionally makes retries appear distinct.'],
            ['What does 202 Accepted tell the caller?', 'The server accepted the request for processing but has not promised completion', 'A client can track completion through a separate resource or signal.', 'The requested job already succeeded', 'Acceptance is not completion.', 'The client input was invalid', 'Validation failure is a different outcome.'],
            ['A PATCH command increments the stored quantity by 1. It runs twice from quantity 2. What is the result without deduplication?', '4', 'Each application adds one.', '3', 'That would require running it only once.', '2', 'The updates change the stored value.'],
        ],
        ['Design the result policy for a retried label creation request.', 'Scope a client-generated operation key to the caller. Store the operation fingerprint and result atomically. Replay the result for the same request and reject conflicting reuse with a different payload.'],
        ['Which test proves recovery from a lost response?', 'Commit the first request but ignore its response, retry with the same operation key, and verify the same label identifier is returned and only one label exists.'],
    ),
    '4-4' => $lab(
        'A rate limit gives a workload a fixed number of admissions within a time window. The key determines which requests share that allowance.',
        'Apply the report limit independently for each tenant and user.',
        ['The fixture gives each budget key two slots.', 'The starter uses one shared key, so one account’s reporting consumes an unrelated account’s allowance.', 'Include the endpoint, tenant, and user in the key. This exercise models one window; production should coordinate counters through a shared store.'],
        'Starter denies the second tenant after the first exhausts its budget. Fixed allows the second tenant.', 'Check which parts of the request identify the owner of the reporting budget.',
        <<<'PHP'
function reportKey(int $tenant, int $user): string
{
    return 'reports';
}
function canReport(array &$admitted, int $tenant, int $user): bool
{
    $key = reportKey($tenant, $user);
    if (($admitted[$key] ?? 0) >= 2) {
        return false;
    }
    $admitted[$key] = ($admitted[$key] ?? 0) + 1;
    return true;
}
$admitted = [];
$first = canReport($admitted, 1, 7);
$second = canReport($admitted, 1, 7);
$third = canReport($admitted, 1, 7);
$other = canReport($admitted, 2, 7);
echo $other ? 'allowed' : 'limited', PHP_EOL;
PHP,
        "return 'reports';", 'return "reports:{$tenant}:{$user}";',
        ['First request allowed' => '$first', 'Second request allowed' => '$second', 'Third request limited' => '!$third', 'Other tenant has own budget' => '$other', 'Another user has own budget' => 'canReport($admitted, 1, 8)'],
        ['Laravel rate limiting' => 'https://laravel.com/docs/12.x/rate-limiting'],
        'Reports allow two admissions per user per window. The application runs on two workers and reads an identity established by authentication.',
        [
            ['Why do worker-local counters fail this policy?', 'Each worker may enforce its own separate allowance', 'The policy is shared across requests regardless of worker.', 'They cannot store integers', 'The issue is coordination, not representation.', 'An authenticated request always uses one worker', 'Requests can be load-balanced.'],
            ['Which identity should the limit use?', 'The authenticated principal within the tenant and relevant endpoint', 'The scope should follow the ownership of the quota.', 'A name supplied in an arbitrary request field', 'The value need not represent the authenticated user.', 'The worker process ID alone', 'That merges unrelated users and separates a single user across workers.'],
            ['What happens when the report budget runs out?', 'Reject further admissions with a documented retry policy', 'The limiter protects the bounded resource and gives clients an actionable outcome.', 'Continue all work and log the excess', 'That does not enforce the budget.', 'Return cached private reports from another user', 'That changes access and correctness.'],
            ['One user runs twice on worker A and then once on worker B in the same window. What should a shared limiter do to the third request?', 'Limit it', 'The total has reached two for that principal.', 'Allow it because worker B is fresh', 'A shared limit cannot depend on the worker.', 'Reset every tenant budget', 'No window reset was described.'],
        ],
        ['Specify a production key and store for reporting limits.', 'Scope the key by report operation and trusted tenant/user identity. Use the configured shared limiter store with an atomic decrement or equivalent operation, and include a clear time-window policy.'],
        ['What tests prove both distributed enforcement and user isolation?', 'Send the same principal through two workers and assert the combined count is bounded. Assert that another principal can still use its own budget in the same window.'],
    ),
    '4-5' => $lab(
        'An API change must preserve what existing consumers read and what each field means. An additive change can introduce a new field while clients migrate.',
        'Add amountCents and keep the original v1 total field with the same values and type.',
        ['The original client expects total.', 'The starter returns only amountCents, so the consumer cannot read the old contract.', 'Return both names during the compatibility window. Verify values before removing a field in a new version.'],
        'Starter has only amountCents. Fixed has total and amountCents.', 'Make the new field additive for v1 clients.',
        <<<'PHP'
function invoiceV1(int $cents): array
{
    return ['amountCents' => $cents];
}
echo json_encode(invoiceV1(1200), JSON_THROW_ON_ERROR), PHP_EOL;
PHP,
        "['amountCents' => \$cents]", "['total' => \$cents, 'amountCents' => \$cents]",
        ['Existing v1 total stays available' => '(invoiceV1(1200)["total"] ?? null) === 1200', 'New field is available' => 'invoiceV1(1200)["amountCents"] === 1200', 'Zero existing value preserved' => '(invoiceV1(0)["total"] ?? null) === 0', 'Both fields use the same unit' => '(invoiceV1(58)["total"] ?? null) === invoiceV1(58)["amountCents"]'],
        ['Semantic Versioning specification' => 'https://semver.org/#spec-item-8'],
        'The current endpoint returns {"price": 700}, where price is integer cents. The new client wants {"priceCents": 700}.',
        [
            ['Which v1 response supports old and new consumers that allow additive fields?', 'Return both price and priceCents as integer cents', 'Old clients retain the same field while new clients can adopt the clearer name.', 'Replace price with priceCents immediately', 'Old consumers can no longer find their expected field.', 'Keep price but change it to decimal dollars', 'That changes the meaning of the value.'],
            ['Which client assumption could make even an additive field incompatible?', 'Rejection of unknown response fields', 'Strict consumer validation must be checked explicitly.', 'Reading price as cents', 'That meaning is preserved in the additive proposal.', 'Using an HTTP client library', 'The library alone does not establish schema strictness.'],
            ['What should happen before removing the v1 field?', 'Publish and validate a new contract with a migration window', 'Consumers can upgrade and deprecation can be monitored.', 'Remove the old field when tests for the new UI pass', 'That only covers the newest consumer.', 'Silently rename the field in storage and response', 'Storage and public schema changes need different treatment.'],
            ['What value should the old client still see at price?', '700 as an integer', 'Compatibility includes the old name, type, and unit.', '7.00 as decimal dollars', 'That changes the unit.', 'null', 'The existing successful field still represents a value.'],
        ],
        ['Plan a rollout that can handle strict as well as tolerant legacy consumers.', 'Identify existing consumer requirements. If additive fields are accepted, return both names during migration. Otherwise expose the new representation via a versioned contract. Keep the original price semantics and observe adoption before retirement.'],
        ['What would a contract suite assert in both versions?', 'Verify the original field, type, and unit against legacy consumers. Verify the new field, exact meaning, and agreed shape for new consumers. Include zero and a non-round value.'],
    ),
    '4-6' => $lab(
        'A cursor marks a position in an ordered list. When several rows share a timestamp, the cursor needs a second field to distinguish rows at that timestamp.',
        'Continue after the full pair of timestamp and ID without skipping tied rows.',
        ['The fixture is ordered by timestamp and then ID.', 'The starter uses only timestamp in its continuation filter, which excludes every other record from the same instant.', 'Compare both values in order. In a database, apply the same tuple to the query’s ORDER BY and continuation predicate.'],
        'Starter returns IDs [8]. Fixed returns [6,8].', 'A record with equal time and greater ID is still after the cursor.',
        <<<'PHP'
function afterCursor(array $ordered, int $time, int $id): array
{
    $after = array_filter($ordered, static fn (array $row): bool => $row['time'] > $time);
    return array_column($after, 'id');
}
$ordered = [
    ['time' => 10, 'id' => 5],
    ['time' => 10, 'id' => 6],
    ['time' => 11, 'id' => 8],
];
echo json_encode(afterCursor($ordered, 10, 5), JSON_THROW_ON_ERROR), PHP_EOL;
PHP,
        '$row[\'time\'] > $time', '$row["time"] > $time || ($row["time"] === $time && $row["id"] > $id)',
        ['Tied record retained' => 'afterCursor($ordered, 10, 5) === [6,8]', 'Current cursor excluded' => 'afterCursor($ordered, 10, 6) === [8]', 'After last returns empty' => 'afterCursor($ordered, 11, 8) === []', 'Before first returns all ordered' => 'afterCursor($ordered, 9, 0) === [5,6,8]'],
        ['Laravel cursor pagination' => 'https://laravel.com/docs/12.x/pagination#cursor-pagination'],
        'ORDER BY created_at ASC, id ASC. Ordered pairs: (10,5), (10,6), (10,9), (12,11). Page size: 2.',
        [
            ['Which values should a forward cursor store?', 'Both created_at and id of the final row on the page', 'The full order is needed to identify its position.', 'Only created_at', 'Equal timestamps would not be distinguished.', 'Only the page number', 'That represents an offset rather than an ordered position.'],
            ['Which comparison includes remaining rows from the same timestamp?', 'created_at > t OR (created_at = t AND id > id_at_cursor)', 'This matches ascending lexicographic order.', 'created_at > t', 'That skips ties.', 'created_at >= t', 'That includes rows at or before the cursor with the same time.'],
            ['What should the ordered fields provide in combination?', 'A deterministic unique order for the query result', 'Ties must be resolvable so the next page has an exact boundary.', 'A random ordering between pages', 'That would make cursor continuity unreliable.', 'A client-selected comparator that can change midstream', 'Changing it changes the meaning of the cursor.'],
            ['The first page ends at (10,6). Which IDs are next?', '9 and 11', 'The tied row with a greater ID stays ahead of the cursor.', '11 only', 'That would skip one tied row.', '6 and 9', 'The cursor row itself is already visible.'],
        ],
        ['Describe a database pagination query for these tuples.', 'Order by created_at and id, apply the matching tuple predicate for forward pagination, and use an index suitable for the query’s filters and order. Encode the last row’s full tuple in the cursor.'],
        ['What dataset catches a missing tie-breaker?', 'Create more same-timestamp rows than fit on one page. Read all pages and assert that every expected ID appears exactly once and in order.'],
    ),
    '4-7' => $lab(
        'A public API can expose friendly sort names without exposing storage names. An explicit mapping makes available sorts predictable and keeps identifiers separate from input values.',
        'Accept only the documented public fields and directions, then return a validated sort specification.',
        ['The caller chooses the public label recent.', 'The starter echoes the label itself, so it never selects the intended storage field.', 'Map the label to the corresponding column and reject unsupported choices. The exercise returns a structured sort specification and does not execute SQL.'],
        'Starter returns recent. Fixed returns created_at.', 'Use an allowlist keyed by public labels.',
        <<<'PHP'
function sortSpec(string $field, string $direction): ?array
{
    return [$field, $direction];
}
echo json_encode(sortSpec('recent', 'desc'), JSON_THROW_ON_ERROR), PHP_EOL;
PHP,
        '    return [$field, $direction];',
        <<<'PHP'
    $columns = ['recent' => 'created_at', 'name' => 'display_name'];
    if (!isset($columns[$field]) || !in_array($direction, ['asc', 'desc'], true)) {
        return null;
    }
    return [$columns[$field], $direction];
PHP,
        ['Recent alias mapped' => 'sortSpec("recent", "desc") === ["created_at", "desc"]', 'Name alias mapped' => 'sortSpec("name", "asc") === ["display_name", "asc"]', 'Unsupported field rejected' => 'sortSpec("other", "asc") === null', 'Unsupported direction rejected' => 'sortSpec("name", "sideways") === null'],
        ['Laravel ordering and query builder' => 'https://laravel.com/docs/12.x/queries#ordering'],
        'An account directory supports sort=name or sort=recent, direction=asc or desc, and an optional city filter.',
        [
            ['How should sort=recent be interpreted?', 'Through a predefined mapping from recent to a known storage field', 'That decouples the public API from the storage representation.', 'As any storage field the client picks', 'The API contract exposes a bounded set of choices.', 'As a value for the city filter', 'Sorting and filtering express different operations.'],
            ['Which values should be bound separately from the query structure?', 'Filter values such as the selected city', 'The value is data, while the server controls column and operator selection.', 'Only the response list size', 'That does not describe city value handling.', 'The public names of every database column', 'The server should decide which identifiers are allowed.'],
            ['What else should a multi-tenant directory keep in every query?', 'The server-derived tenant scope', 'Filtering and sorting cannot change which records the principal may see.', 'Sort direction as the tenant identity', 'Sort direction has no authorization meaning.', 'Only the most recently created rows globally', 'That loses the requested record boundary.'],
            ['The client asks for a sort name outside the documented set. What should the validated endpoint do?', 'Return the documented validation error', 'The input cannot be mapped to an allowed sort.', 'Choose an unrelated internal field', 'That makes the interface unpredictable.', 'Remove the tenant condition', 'The record boundary is independent of input validation.'],
        ],
        ['Specify a query-building boundary for these options.', 'Validate public field and direction enums. Map field aliases to known columns, bind typed city values, apply server-derived tenant scope, and constrain page size before executing the query.'],
        ['What tests demonstrate both correct mappings and enforced scope?', 'Test each allowed alias, invalid sort and direction, and the city filter. Put matching records in two tenants and assert only the active tenant’s records are returned under each allowed order.'],
    ),
];
