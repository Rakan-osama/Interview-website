<?php

$lab = require __DIR__.'/support/design-lab.php';
$review = require __DIR__.'/support/artifact-exercise.php';
$constraints = ['PostgreSQL constraints' => 'https://www.postgresql.org/docs/current/ddl-constraints.html'];
$tables = ['PostgreSQL table expressions' => 'https://www.postgresql.org/docs/current/queries-table-expressions.html'];
$sqlite = static function (array $lesson, string $file): array {
    return $lesson + ['exercise' => [
        'kind' => 'fixture', 'fileName' => $file,
        'requirements' => 'PHP CLI with PDO SQLite. The database lives in memory and resets on every run.',
        'runCommand' => 'php '.$file,
    ]];
};

return [
    '20-0' => $sqlite($lab(
        'A schema invariant is a condition the database must enforce for every row or write path. For an inventory count, `NOT NULL` requires a known value and `CHECK` can prevent values below zero. Application validation can give friendly feedback before the database enforces the final guarantee.',
        'Add a database invariant that accepts zero stock and rejects negative stock.',
        ['Run direct inserts with zero, positive, null, and negative values.', 'Add a SQL check to the table definition while retaining the required-value rule.', 'Verify rejected writes leave only the two valid rows.'],
        'Starter persists a negative count. Fixed rejects it while still accepting a temporarily empty product.',
        'The schema already enforces presence. Add the independent lower-bound rule.',
        <<<'PHP'
$db = new PDO('sqlite::memory:');
$db->exec('CREATE TABLE stock (quantity INTEGER NOT NULL)');
function put(PDO $db, ?int $quantity): bool
{
    try {
        return $db->prepare('INSERT INTO stock (quantity) VALUES (?)')->execute([$quantity]);
    } catch (PDOException $error) {
        if ($error->getCode() !== '23000') { throw $error; }
        return false;
    }
}
$zero = put($db, 0);
$positive = put($db, 4);
$unknown = put($db, null);
$negative = put($db, -2);
$stored = $db->query('SELECT quantity FROM stock ORDER BY quantity')->fetchAll(PDO::FETCH_COLUMN);
echo json_encode($stored), PHP_EOL;
PHP,
        'quantity INTEGER NOT NULL)',
        'quantity INTEGER NOT NULL CHECK (quantity >= 0))',
        ['Boundary zero is allowed' => '$zero', 'Positive is allowed' => '$positive', 'Null is rejected' => '!$unknown', 'Negative is rejected without leaving a row' => '!$negative && $stored === [0, 4]'],
        $constraints,
        'A product may have zero available seats, but available_seats is always known and must be nonnegative. Both scheduled imports and the public application write to the table.',
        [
            ['Which schema rule expresses both facts?', '`NOT NULL` together with `CHECK (available_seats >= 0)`', 'Presence and range have independent meanings.', 'Only `CHECK (available_seats > 0)`', 'Zero must remain valid and presence is still separate.', 'Only an index on available_seats', 'An ordinary index does not enforce this range.'],
            ['Why place the constraint at storage as well as HTTP validation?', 'Imports and other writers reach the same durable boundary', 'Every writer must preserve the invariant.', 'It automatically supplies perfect UI error messages', 'Applications still need appropriate feedback.', 'It avoids testing the scheduled import', 'Imports still need their own behavior checks.'],
            ['What should a migration do before adding this constraint to old data?', 'Inspect existing violations and decide the correct backfill or remediation', 'Previously accepted rows may fail the new rule.', 'Replace every invalid value with zero without evaluating meaning', 'A repair should preserve the meaning of data.', 'Disable write validation forever', 'That fails the stated requirement.'],
            ['Which direct-write exercise tests the boundary best?', 'Attempt zero, null, and a negative count and inspect persisted rows', 'These cases check both conditions and failed-write effects.', 'Insert two positive values only', 'That cannot distinguish the starter from the intended schema.', 'Test one HTTP status without inspecting database behavior', 'It does not establish the rule applies to other writers.'],
        ],
        ['Write the availability invariant and where it should be enforced.', 'A stock quantity is known and at least zero. Enforce it with NOT NULL and a lower-bound check in the schema, and validate in application entry points for helpful messages.'],
        ['Which existing-data evidence is needed before rollout?', 'Count and inspect present null or negative rows, resolve their true values or policy, and run migration and direct-write cases on representative data.'],
    ), 'schema-invariants.php'),
    '20-1' => $review(
        'Normalize facts that have one current owner, such as a customer’s preferred contact name. Snapshot facts that a historical document promises to preserve, such as the billing name and price when an invoice was issued.',
        'Decide which data should follow the current customer record and which belongs to the issued invoice.',
        "Customer changes legal billing name on June 5.\nInvoice 301 was issued June 1 and promises to show the name and prices accepted on that date.\nOpen checkout should use the customer's current address and catalog prices.",
        ['Separate facts by their required time of truth.', 'Choose which identity reference and immutable-at-issue fields belong on the invoice.', 'Trace how the invoice reprints after the customer and catalog change.'],
        'Checkout sees current values. Reprinting invoice 301 yields the issued billing name and prices while retaining the customer identity link.',
        'Ask whether readers need the current value or the value as promised when the document was issued.',
        'Keep current customer and catalog facts in their authoritative tables. At issuance capture the fields required to reproduce the legal document, or reference a retained immutable version. Treat changes after issue as explicit corrections.',
        ['Issue a document using a known name and amount.', 'Change current name and catalog price, then verify the old invoice remains the same.', 'Verify a new order uses the updated values.'],
        $constraints + $tables,
        'An issued quote has a guaranteed price and offer wording for 30 days. Product prices and wording can change every day. Customers can also update their preferred display name.',
        [
            ['Which values should a reopened issued quote retain?', 'The guaranteed amount and the wording from its version at issue', 'They are promises about a past event.', 'Today’s catalog amount and wording', 'They may change the original offer.', 'Only the product ID with no guaranteed values or version', 'A mutable current record cannot reproduce the original.'],
            ['How should a current greeting resolve the preferred name?', 'Read the authoritative current customer profile', 'The greeting requests current information.', 'Always use the oldest issued quote', 'That is a historical document for another purpose.', 'Copy the current name into every existing quote', 'That alters historical state without need.'],
            ['What is one alternative to copying every issued field into the quote row?', 'Reference a retained immutable version that can reproduce the offer', 'The version preserves past information with a different representation.', 'Use the mutable product row with a date in the UI', 'The date label does not recover older values.', 'Retain only the current wording in an untracked cache', 'The historical version can disappear.'],
            ['Which test distinguishes snapshots from live references?', 'Issue a quote, change current catalog price and wording, and reopen the same quote', 'The historical read must observe original terms despite the changes.', 'Read the quote twice before changing any data', 'Both designs can return the same values.', 'Rename a PHP field and check it still compiles', 'It does not test the historical guarantee.'],
        ],
        ['Choose the persisted fields for an issued quote and current account view.', 'Persist issued terms or an immutable version reference with the customer identity. Resolve current account display fields from the current profile. Define the policy for explicit amendments.'],
        ['How would you test both behaviors together?', 'After issuing a known quote, change catalog data and the profile. Verify the issued terms stay the same, the current greeting changes, and a newly issued quote receives current prices.'],
        label: 'Model current facts and issued snapshots',
    ),
    '20-2' => $sqlite($lab(
        'A `LEFT JOIN` preserves left rows without a match by giving the right columns NULL. A `WHERE` condition on the right columns can then remove those rows. Put match eligibility in `ON` when the left rows must be retained.',
        'Keep every team visible when matching only active members.',
        ['Run the query for a team with an active member, one with an inactive member, and one with no members.', 'Move the active-member predicate into the join condition.', 'Verify both unmatched teams remain with NULL member values.'],
        'Starter prints one team. Fixed prints three and preserves the intended active-member filter.',
        'A right-side NULL is the expected representation of no qualifying match.',
        <<<'PHP'
$db = new PDO('sqlite::memory:');
$db->exec("CREATE TABLE teams (id INTEGER PRIMARY KEY);
    CREATE TABLE members (id INTEGER PRIMARY KEY, team_id INTEGER, active INTEGER);
    INSERT INTO teams VALUES (1), (2), (3);
    INSERT INTO members VALUES (10, 1, 1), (20, 2, 0)");
$rows = $db->query('SELECT teams.id, members.id AS member
    FROM teams LEFT JOIN members ON members.team_id = teams.id
    WHERE members.active = 1 ORDER BY teams.id')->fetchAll(PDO::FETCH_KEY_PAIR);
echo json_encode($rows), PHP_EOL;
PHP,
        <<<'SQL'
ON members.team_id = teams.id
    WHERE members.active = 1 ORDER
SQL,
        <<<'SQL'
ON members.team_id = teams.id AND members.active = 1
    ORDER
SQL,
        ['All teams are preserved' => 'array_keys($rows) === [1, 2, 3]', 'Active member matches' => '($rows[1] ?? null) === 10', 'Inactive-only team stays unmatched' => 'array_key_exists(2, $rows) && $rows[2] === null', 'Empty team stays unmatched' => 'array_key_exists(3, $rows) && $rows[3] === null'],
        $tables,
        'A customer report lists every customer with their paid invoices. Two customers have no paid invoice. One has an unpaid invoice and the other has no invoice rows at all.',
        [
            ['Where does the paid filter belong?', 'In the LEFT JOIN condition when determining which invoices match', 'Customers without a qualifying invoice still need a row.', 'In a WHERE clause requiring a paid invoice', 'It removes left rows with no qualifying result.', 'Only in the column alias', 'An alias does not control matching.'],
            ['What represents the right side for the unpaid-only customer?', 'NULL invoice columns for no qualifying match', 'No paid invoice satisfies the joined condition.', 'The unpaid invoice’s ID with state silently changed to paid', 'Joining does not change stored state.', 'A new invoice ID generated by the query', 'A read does not create new invoice identities.'],
            ['Why is `WHERE paid OR invoice.id IS NULL` insufficient with the original join?', 'An unpaid-only row can match the join and still fail both WHERE conditions', 'No NULL-extended row is generated for a customer who matched an unpaid invoice.', 'Adding OR always changes it to an inner join', 'The exact predicates determine row behavior.', 'The WHERE clause changes every paid invoice to NULL', 'Filter conditions do not mutate values.'],
            ['Which count gives zero paid invoices for an unmatched customer group?', '`COUNT(invoice.id)`', 'It excludes NULL right-hand identifiers.', '`COUNT(*)`', 'The customer’s preserved row still counts.', '`COUNT(customer.id)`', 'The left row has a non-null ID.'],
        ],
        ['Write the relationship and qualifying conditions for the report.', 'LEFT JOIN invoices ON invoices.customer_id = customers.id AND invoices.state = paid, using the proper literal or binding. Keep any left-customer filters separate.'],
        ['What test verifies this query handles both unmatched cases?', 'Create a paid customer, an unpaid-only customer, and a customer with no invoices. Verify all three appear and the last two have no matching paid invoice.'],
    ), 'left-join.php'),
    '20-3' => $review(
        'Aggregates operate on the rows produced by the joins. Joining two independent sets of children can multiply rows before `SUM` runs. Aggregate at the child’s natural grain first, then join the resulting parent-level totals.',
        'Explain why a receipt report shows inflated charges and refunds.',
        "Order 70 has charges of 800 and 800 cents and refunds of 100 and 300 cents.\nThe query joins orders → charges and orders → refunds by order ID, then sums both amounts.\nThe joined rows are (800,100), (800,300), (800,100), (800,300).",
        ['Compute the correct charge and refund totals and compare with the joined sums.', 'Write two grouped subqueries with at most one row per order.', 'Use left joins to retain orders with no component rows and choose an explicit zero convention.'],
        'Charge total is 1,600 cents and refund total is 400 cents. The joined-only query produces 3,200 and 800.',
        'The two equal-valued charges are both real. Deduplicating amounts is a different operation from uniquing charge records.',
        'Group charges and refunds separately by order ID, then join those results to orders. Use COALESCE for missing aggregates where the contract calls for zero.',
        ['Use a record with two charges and two refunds.', 'Include two legitimate charges with the same amount.', 'Verify orders missing refunds remain visible with zero refund cents.'],
        ['PostgreSQL aggregate functions' => 'https://www.postgresql.org/docs/current/functions-aggregate.html'] + $tables,
        'One order has three line items and two payments. Joining all three tables creates six rows for that order. A report needs grand totals of both payment amounts and quantities.',
        [
            ['Why is the payment total multiplied?', 'Each payment repeats once per matched line item', 'The join produces rows at the combinations grain.', 'The database always rounds decimals up', 'The shown pattern comes from row multiplication.', 'Grouping by order ID makes the source rows unique', 'Grouping combines their values after the join.'],
            ['What do you do before joining two independent totals?', 'Aggregate each child table by order ID', 'Each subquery returns one row per order.', 'Sort both child tables by amount', 'Ordering does not change the count of joined combinations.', 'Add a single DISTINCT across amount values', 'Different records can carry equal amounts.'],
            ['How should an order with no payments appear when the contract requires showing it?', 'Keep the order with a LEFT JOIN and present the missing total as zero', 'The order remains at the report grain.', 'Require a payment row using INNER JOIN', 'That removes the order.', 'Copy the sum from the previous order', 'That violates both scope and correctness.'],
            ['Which test catches a deceptive `SUM(DISTINCT amount)` repair?', 'Use two legitimate payments with the same amount', 'Both amounts should count and DISTINCT would collapse them.', 'Use one payment only', 'Both approaches can agree.', 'Use payments with every amount different', 'That will not reveal equal-amount collapse.'],
        ],
        ['Sketch the corrected report shape and cardinality.', 'Build one line-item aggregate per order and one payment aggregate per order. Join them to a single order row and define how to represent missing aggregates.'],
        ['Give a regression fixture for a missing and a multiplied outcome.', 'Use one order with repeated-value payments and multiple items, and a second order with items but no payments. Verify exact per-order values and both orders present.'],
        label: 'Fix totals inflated by join fan-out',
    ),
    '20-4' => $review(
        'A prepared statement binds data values separately from SQL text. Identifiers and sort directions are part of SQL syntax. Map a small set of allowed UI sort keys to fixed query clauses and bind the actual search values.',
        'Build a safe, predictable lookup query contract for known product sort controls.',
        "Allowed sort inputs: price_low and newest.\nFixed SQL choices: price_cents ASC and created_at DESC.\nFilter input: exact product display name.\nUse benign test name: O'Brien Blend.\nUnrecognized sort option: relevance.",
        ['Classify the name as data and the sort choices as fixed syntax.', 'Specify one prepared query with a bound name value and a finite sort map.', 'Decide whether the app rejects an unrecognized key or uses a documented default.'],
        'The name matches exactly, each supported sort produces its intended order, and an unrecognized key follows explicit policy.',
        'Match a UI key to a known clause. The application never needs to interpret arbitrary SQL instructions from the caller.',
        'Use a prepared value placeholder for the display name. Resolve the sort to one predefined clause before composing the statement. Choose and test explicit behavior for unknown keys.',
        ['Find the benign apostrophe-containing name by exact match.', 'Verify both approved sort options with values in a different insertion order.', 'Verify an unsupported option takes the chosen error or default path.'],
        ['PHP PDO preparation and parameter rules' => 'https://www.php.net/manual/en/pdo.prepare.php'],
        'A customer lookup takes an exact display name and a sort enum. The two supported sort modes are “alphabetical” and “recently_added”.',
        [
            ['How should the exact display name be passed?', 'As a value binding in a prepared statement', 'The driver treats it as data.', 'As a generated column identifier', 'A name value is not a column name.', 'As a textual replacement in the sort clause', 'The search term and sort expression have different purposes.'],
            ['How should the query select the sort expression?', 'Map each allowed enum to a fixed clause in code', 'Only supported syntax choices then reach the SQL builder.', 'Bind the full clause as a value parameter', 'A value placeholder does not stand for SQL syntax.', 'Use the customer’s display name as the sort expression', 'That value is unrelated to the chosen ordering.'],
            ['What does an apostrophe-name fixture check?', 'A normal name with punctuation remains a valid data value', 'Punctuation should not change the structure of the query.', 'Every possible database dialect returns the same collation order', 'An exact-value fixture does not test collation across engines.', 'A new dynamic sort can never be added', 'The allowlist can be extended deliberately.'],
            ['What should an unsupported enum do?', 'Use the documented default or respond with a validation error', 'Behavior stays within approved query shapes.', 'Execute whatever text the enum supplies', 'The input falls outside the contract.', 'Remove the authorization filter to keep the query simple', 'Sort validation does not change who can read records.'],
        ],
        ['Write pseudocode for approved sort selection and value binding.', 'Parse the sort as a supported enum. Choose its fixed clause and prepare the statement with a value placeholder for the name. Execute with the display name bound as data.'],
        ['Describe three regression inputs for the lookup.', 'Use an apostrophe-containing display name, both supported sort keys with rows whose order differs, and one unsupported sort key. Check the result or validation contract for each.'],
        label: 'Separate SQL values from allowed sort syntax',
    ),
    '20-5' => $review(
        'A database transaction covers participating database writes. An email provider or payment gateway has its own state. Commit a durable record of intended external work alongside the business change, and design the worker for uncertain results and retries.',
        'Repair an order flow that sends a confirmation for an order that later rolls back.',
        "Begin DB transaction.\nWrite order 72.\nSend confirmation through mail provider.\nA constraint failure rolls the DB transaction back.\nThe provider has already accepted the message.",
        ['Identify which effects the DB rollback can reverse.', 'Write an order and an outbox event atomically, then deliver from a separate worker.', 'Specify the delivery identity and the handling of provider acceptance followed by timeout.'],
        'A rollback removes both order and outbox event. A successful commit leaves a durable event that can be retried with an appropriate delivery identity.',
        'Move the external side effect across the commit boundary without losing the intention when a process dies.',
        'Store the order and outbox event in one transaction. After commit, have a worker process the durable event with a stable identity and delivery policy, acknowledging it according to known provider outcomes.',
        ['Force rollback and assert the external fake receives no call.', 'Commit and simulate a restart before delivery, then process the durable event.', 'Exercise an ambiguous result and verify stable identity on retry.'],
        ['PostgreSQL transactions tutorial' => 'https://www.postgresql.org/docs/current/tutorial-transactions.html', 'Laravel jobs and database transactions' => 'https://laravel.com/docs/12.x/queues#jobs-and-database-transactions'],
        'A purchase commits to SQL and then schedules a confirmation. The application process disappears between those steps. The provider supports stable idempotency keys.',
        [
            ['What demonstrates the gap in the current sequence?', 'The database purchase exists without durable evidence of remaining notification work', 'A process crash can lose the in-memory handoff.', 'The database must roll back every completed purchase', 'The database already committed.', 'The provider has marked the email accepted', 'The crash can happen before any provider request.'],
            ['What should the purchase transaction record?', 'The purchase and outbox event in the same transaction', 'They commit or roll back together.', 'Only the intended email subject in a temporary variable', 'The variable cannot survive the crash.', 'An already-delivered state before contacting the provider', 'That misstates external delivery.'],
            ['Which value should provider retries reuse?', 'A stable idempotency key for the logical delivery', 'Repeated attempts should refer to the same effect.', 'A new timestamp as identity on every retry', 'This could represent a new delivery each time.', 'The worker’s memory address', 'It changes between attempts.'],
            ['What happens to the outbox event when the purchase write rolls back?', 'The event is rolled back as part of the same transaction', 'The worker has no committed event to deliver.', 'It gets sent before SQL checks finish', 'Delivery should consume committed work.', 'It remains durable but claims success', 'That contradicts the atomic handoff.'],
        ],
        ['Describe the commitment and retry boundaries.', 'Commit order and outbox record together. Deliver after commit through a worker. Acknowledge after an understood provider result and preserve the key and retry state for ambiguous results.'],
        ['Give a regression that detects lost notifications after commit.', 'Commit the purchase and terminate the request process before delivery. Restart the worker, confirm the event is still present, and verify the expected logical delivery.'],
        label: 'Repair an external side effect around commit',
    ),
    '20-6' => $review(
        'A replica can improve availability but may copy a destructive change. Backups and retained logs let you reconstruct a past state. Recovery point objective is acceptable data loss. Recovery time objective is acceptable outage duration.',
        'Use a restore drill timeline to decide which recovery objectives were met.',
        "Erroneous delete at 14:06:30.\nReplica applied delete at 14:06:35.\nLast recoverable transaction before delete at 14:06:20.\nService unavailable from 14:07 to 14:42.\nTargets: at most 60 seconds data loss and at most 30 minutes service outage.",
        ['Compute the gap between the target event and the last valid state.', 'Compute the measured outage and compare with its separate target.', 'Describe validation required before putting a restored copy into service.'],
        'The 10-second recovery-point gap meets the target. The 35-minute outage exceeds the recovery time target.',
        'Measure the data-loss window and elapsed unavailability using different timestamps.',
        'Restore the base backup and retained logs to immediately before the bad event in an isolated database. Check critical data and rehearse the cutover. Use drill timings to improve recovery steps and staffing.',
        ['Verify the restore includes a known transaction from before the target.', 'Verify the destructive change is absent and critical invariants hold.', 'Time detection, decision, restore, validation, and cutover separately.'],
        ['PostgreSQL backup and restore' => 'https://www.postgresql.org/docs/current/backup.html'],
        'An accidental bulk update occurs at 10:30:00 and reaches all replicas. A restore selects 10:29:40. The service resumes 26 minutes after the outage began. Targets are 10 seconds RPO and 30 minutes RTO.',
        [
            ['Which objective was missed?', 'The recovery-point target', 'The recovered point is 20 seconds before the change, exceeding the 10-second target.', 'Only the recovery time target', 'The observed 26 minutes is within 30 minutes.', 'Neither target', 'The recovered state falls outside acceptable data loss.'],
            ['Why is switching to the current replica insufficient?', 'The replica also applied the mistaken update', 'Availability copies can reflect the same bad logical state.', 'Replicas can never be used for availability', 'They can still help with some failure modes.', 'Replicas always retain a full independent backup history', 'Replication is not backup retention.'],
            ['Which evidence makes a backup useful for this incident?', 'A validated restore to a known pre-update point', 'The exercise must prove the required recovery state is achievable.', 'A backup job that emits a successful log only', 'That does not demonstrate data can be recovered.', 'The newest replica has the same data', 'That data already contains the incorrect update.'],
            ['What must be established before cutover?', 'Critical records, consistency, and app behavior match the chosen recovery point', 'Restore success at the database command level is only one checkpoint.', 'The restored database has the same name as production', 'Naming does not prove correct contents.', 'The previous backup artifact can be removed', 'That is unrelated to validation and can discard recovery options.'],
        ],
        ['Sketch a recovery drill for a logical delete.', 'Pick and document a recovery target before the delete, restore isolated data and retained logs to that point, verify critical rows and application behavior, and measure restoration through service recovery.'],
        ['How do you use the drill results to plan improvements?', 'Compare measured data loss and downtime with their targets independently. Identify whether log retention, restore throughput, validation, or cutover time drove each gap.'],
        label: 'Evaluate a database restore drill',
    ),
    '20-7' => $sqlite($lab(
        'A window function computes across related rows without collapsing them into one group. `PARTITION BY` restarts the calculation for each entity. A deterministic order needs a tie-breaker if values such as timestamps can repeat.',
        'Return the latest activity per project, breaking timestamp ties by event ID.',
        ['Run the starter with two projects and a tied timestamp.', 'Partition the ranking by project and retain the existing descending event order.', 'Verify the latest event for each project is present.'],
        'Starter returns one most recent event across the entire table. Fixed returns one event per project.',
        'Ask how many separate sequences of row numbers the query needs.',
        <<<'PHP'
$db = new PDO('sqlite::memory:');
$db->exec("CREATE TABLE activity (id INTEGER PRIMARY KEY, project_id INTEGER, happened_at INTEGER);
    INSERT INTO activity VALUES (1, 17, 3), (2, 17, 5), (3, 17, 5), (4, 29, 6), (5, 29, 4)");
$results = $db->query('WITH ranked AS (
    SELECT id, project_id, ROW_NUMBER() OVER (ORDER BY happened_at DESC, id DESC) AS position
    FROM activity
) SELECT project_id, id FROM ranked WHERE position = 1 ORDER BY project_id')->fetchAll(PDO::FETCH_KEY_PAIR);
echo json_encode($results), PHP_EOL;
PHP,
        'OVER (ORDER BY happened_at DESC, id DESC)',
        'OVER (PARTITION BY project_id ORDER BY happened_at DESC, id DESC)',
        ['Exactly two project entries' => 'count($results) === 2', 'Timestamp tie picks higher ID' => '($results[17] ?? null) === 3', 'Later timestamp beats ID alone' => '($results[29] ?? null) === 4', 'Entries stay ordered by project' => 'array_keys($results) === [17, 29]'],
        ['PostgreSQL window functions tutorial' => 'https://www.postgresql.org/docs/current/tutorial-window.html'],
        'A package dashboard must show one latest status per shipment. Multiple shipments use the same time range and two events can share the same timestamp. Higher event ID wins ties.',
        [
            ['Which field partitions the ranking?', 'Shipment ID', 'Each shipment needs an independent latest event.', 'Timestamp', 'Each time would have its own partition, defeating latest per shipment.', 'Status text', 'Different shipments can share a status.'],
            ['What defines the order within each partition?', 'Event timestamp descending, then event ID descending', 'It orders by recency and applies the required tie-breaker.', 'Event ID descending with no timestamp', 'An ID can be added later for an older event.', 'Status text and package weight', 'These do not define most recent.'],
            ['What is the role of the outer filter on row number 1?', 'Select one ranked event per partition', 'The window computation assigned ranking before selection.', 'Return the first shipment from the table only', 'Each partition has an event numbered one.', 'Remove necessary tie-breaker information', 'The winner was already determined by the window order.'],
            ['Why is a grouped MAX(timestamp) alone insufficient?', 'It returns a value rather than choosing the complete winning row after ties', 'Several events can share the maximum timestamp.', 'It can never find a maximum', 'It can find the maximum but does not express this complete query.', 'Grouping deletes the underlying older rows', 'It changes the query result only.'],
        ],
        ['Outline a query for one deterministic latest event per shipment.', 'Rank events with ROW_NUMBER partitioned by shipment and ordered by timestamp then event ID. Use an outer query to keep row number one.'],
        ['Which two conditions should the ranking fixture include?', 'Use several shipments with overlapping times and at least one tie within a shipment. Verify every shipment is present and the correct complete event wins each ranking.'],
    ), 'window-functions.php'),
    '20-8' => $review(
        'A foreign key prevents a child from referencing a nonexistent parent. The parent deletion action expresses domain ownership. Cascade can remove dependent records, restrict can preserve referenced parents, and set null can represent an optional relationship.',
        'Assign deletion rules separately to payment evidence, draft rows, and an optional assignment.',
        "Payment evidence must remain readable after a customer account is closed.\nDraft cart items are owned by their draft cart and may disappear with it.\nA project can remain unassigned if its coordinator is removed.",
        ['Choose a retention strategy for payment evidence and its parent identity.', 'Decide where cascading deletion reflects ownership.', 'Verify the optional assignment column is nullable if using SET NULL.'],
        'Evidence stays intact, deleting a disposable draft removes its dependent items, and removing a coordinator leaves a valid unassigned project.',
        'Follow the child’s business lifetime and decide whether it can exist without that exact parent.',
        'Prevent deletion of a still-required payment parent or retain a policy-compliant historical identity. Cascade only for truly disposable owned draft items. Use a nullable foreign key with SET NULL for optional assignment.',
        ['Attempt each parent deletion through the actual database.', 'Verify expected retained, cascaded, and detached child rows.', 'Test that invalid child references still cannot be inserted.'],
        $constraints,
        'A team owns disposable draft preferences. Incident reports must retain responsibility evidence. An optional on-call alias may become NULL if its contact record leaves.',
        [
            ['Which relation is the strongest candidate for CASCADE?', 'Draft preferences owned entirely by the deleted team', 'The child lifetime ends with the parent under the stated policy.', 'Responsibility evidence on incident reports', 'Those records have an independent retention requirement.', 'The optional alias on an incident report with needed report history', 'Removing the contact can detach the alias while retaining the report.'],
            ['What does `SET NULL` require for this assignment?', 'A nullable foreign key column and a meaningful unassigned state', 'A null update must be allowed by both schema and domain.', 'A NOT NULL foreign key with no default', 'Null would violate the column requirement.', 'No foreign key constraint at all', 'SET NULL is a foreign-key action.'],
            ['How should mandatory evidence influence parent deletion?', 'Block removal while referenced or preserve the required historical identity through an explicit policy', 'The evidence must remain valid according to retention requirements.', 'Cascade every relation by default', 'This can delete required evidence.', 'Retry the same destructive action continuously', 'Retry does not resolve retention requirements.'],
            ['Which observation proves a cascade has not crossed its intended boundary?', 'Verify the intended child rows disappear while independently retained rows remain intact', 'It measures both the allowed effect and the protected data.', 'Check only the parent delete status', 'A successful status does not reveal effects on relations.', 'Compare foreign key names alphabetically', 'Names do not prove behavior.'],
        ],
        ['Choose constraints for the three given relationships.', 'Cascade only disposable owned drafts, retain required evidence and the relevant historical identity, and detach optional nullable assignments with SET NULL.'],
        ['Write a small deletion-policy integration test plan.', 'Seed one parent with each intended child type. Use actual database constraints, attempt the deletion, and assert the exact status and resulting records for each policy.'],
        label: 'Choose foreign-key deletion behavior',
    ),
];
