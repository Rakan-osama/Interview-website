<?php

$review = require __DIR__.'/support/artifact-exercise.php';
$lab = require __DIR__.'/support/design-lab.php';

$lessons = [
    'api-engineering:openapi-ci' => $review(
        'An OpenAPI description states what requests and responses consumers can rely on. A description can be syntactically valid while the implementation still returns incompatible data. Check the specification and verify real responses from a running application.',
        'Catch a response field change to this site’s track catalog in CI.',
        <<<'YAML'
GET /api/v1/tracks
Expected JSON for a successful authenticated request:
  data:
    - slug: laravel-routing
      lessons: []
Actual response after an accidental rename:
  data:
    - path: laravel-routing
      lessons: []
YAML,
        ['Find the response field consumers rely on as the track identifier.', 'Make slug required on each data item in the OpenAPI response.', 'Authenticate against a controlled fixture application and check its actual status, content type and body against that operation’s schema.'],
        'Both descriptions can parse, but the actual response without the required slug fails the contract check.',
        'A schema property is optional unless the relevant object schema lists it under required.',
        'Keep the published slug field while clients depend on it. Run syntax validation for the description, then validate a real successful response against the declared contract in a separate CI check.',
        ['Validate against fixtures containing a required slug, a missing slug, and a numeric slug.', 'Run the operation with a valid test account and check the expected response, then exercise the documented unauthenticated response separately.'],
        ['OpenAPI 3.1.1 Specification' => 'https://spec.openapis.org/oas/v3.1.1.html', 'Laravel HTTP tests' => 'https://laravel.com/docs/12.x/http-tests'],
        "GET /api/v1/tracks promises data items with a required string slug and array lessons. A refactor returns path instead of slug. The specification lint passes and the test only checks HTTP 200.",
        [
            ['Why did the specification lint pass despite the missing slug in the service response?', 'It validated the description, without comparing the live response to the schema.', 'The description and application execution provide different evidence.', 'A 200 response guarantees every documented response field.', 'HTTP status alone does not validate a schema.', 'OpenAPI cannot express a required item field.', 'Required fields are supported on object schemas.'],
            ['Which validation would catch an integer slug?', 'Validate the actual successful response against the operation schema.', 'A required type constrains the actual value.', 'Only check the key is present.', 'A present value may still have the wrong type.', 'Compare the operation ID to the route name.', 'An identifier comparison does not inspect data types.'],
            ['Where does required: [slug] belong for this contract?', 'On the schema for each object inside data.', 'It applies to the object with the slug property.', 'On the top-level response object next to data.', 'Slug is nested inside a data item.', 'On the string schema for slug itself.', 'Required applies to property names on an enclosing object.'],
            ['What should the provider do if existing clients still read slug?', 'Keep slug while adding a deliberate migration path for the new field.', 'The provider honors the published response contract during migration.', 'Delete slug and update the description in the same commit.', 'That can break consumers using the prior contract.', 'Skip validation when additional properties are permitted.', 'The required field still matters.'],
        ],
        ['Design two distinct CI checks for the track catalog API and name what each check proves.', 'Validate the OpenAPI document for valid structure and references. Run the authenticated catalog operation in a fixture environment and match status, JSON content type, and the actual response schema including required slug and lessons.'],
        ['What should a failing fixture demonstrate when slug is replaced by path?', 'Keep the same sample track and a 200 status. Remove slug in the implementation fixture, assert schema validation fails at the data item, restore slug, and assert the same test now passes.'],
        label: 'Verify the actual track catalog response against its contract',
    ),
    'distributed-systems:outbox-replay' => ['exercise' => [
        'kind' => 'fixture', 'fileName' => 'exercise.php', 'requirements' => 'PHP 8.3 with PDO SQLite. Both databases run in memory.',
        'runCommand' => 'php exercise.php',
    ]] + $lab(
        'An outbox records a business change and an event to deliver in the same database transaction. The relay can fail after the recipient accepts the event and before it marks the row delivered. Replay must reuse the event’s durable identity.',
        'Recover from an interrupted relay while applying a shipment notification only once.',
        ['Run the fixture, which sends an outbox row and then retries that row after a simulated crash.', 'Compare the single persisted event with both provider-side receipts.', 'Use the persisted event ID as the recipient-side idempotency key.'],
        'The starter creates two provider receipts. The fixed relay produces one receipt and marks the committed outbox row as delivered after the retry.',
        'A retry is a new delivery attempt for the same event. Its deduplication key must identify the event.',
        <<<'PHP'
$orders = new PDO('sqlite::memory:');
$recipient = new PDO('sqlite::memory:');
$orders->exec('CREATE TABLE orders (id INTEGER PRIMARY KEY)');
$orders->exec('CREATE TABLE outbox (event_id TEXT PRIMARY KEY, delivered INTEGER DEFAULT 0)');
$recipient->exec('CREATE TABLE receipts (event_id TEXT PRIMARY KEY)');
function placeOrder(PDO $db, int $id, bool $commit): void
{
    $db->beginTransaction();
    $db->prepare('INSERT INTO orders VALUES (?)')->execute([$id]);
    $db->prepare('INSERT INTO outbox (event_id) VALUES (?)')->execute(['order-'.$id]);
    $commit ? $db->commit() : $db->rollBack();
}
function relay(PDO $orders, PDO $recipient, bool $interrupt): void
{
    $eventId = $orders->query('SELECT event_id FROM outbox WHERE delivered = 0')->fetchColumn();
    if ($eventId === false) {
        return;
    }
    $deliveryKey = bin2hex(random_bytes(8));
    $recipient->prepare('INSERT OR IGNORE INTO receipts VALUES (?)')->execute([$deliveryKey]);
    if (! $interrupt) {
        $orders->prepare('UPDATE outbox SET delivered = 1 WHERE event_id = ?')->execute([$eventId]);
    }
}
placeOrder($orders, 12, false);
placeOrder($orders, 13, true);
relay($orders, $recipient, true);
$pendingAfterInterrupt = (int) $orders->query('SELECT COUNT(*) FROM outbox WHERE delivered = 0')->fetchColumn();
relay($orders, $recipient, false);
echo 'Receipts: ', $recipient->query('SELECT COUNT(*) FROM receipts')->fetchColumn(), PHP_EOL;
PHP,
        '$deliveryKey = bin2hex(random_bytes(8));',
        '$deliveryKey = $eventId;',
        [
            'Rolled back order created no event' => '(int) $orders->query("SELECT COUNT(*) FROM outbox")->fetchColumn() === 1',
            'Crash leaves event pending' => '$pendingAfterInterrupt === 1',
            'Replay does not repeat the effect' => '(int) $recipient->query("SELECT COUNT(*) FROM receipts")->fetchColumn() === 1',
            'Successful retry marks the event delivered' => '(int) $orders->query("SELECT COUNT(*) FROM outbox WHERE delivered = 1")->fetchColumn() === 1',
        ],
        ['AWS transactional outbox guidance' => 'https://docs.aws.amazon.com/prescriptive-guidance/latest/cloud-design-patterns/transactional-outbox.html', 'Laravel queues and database transactions' => 'https://laravel.com/docs/12.x/queues#jobs-and-database-transactions'],
        "A settlement write and outbox event E17 commit together. The relay sends E17, the downstream system records it, and the relay crashes before recording success. The next relay run reads E17 again.",
        [
            ['Which identity should the settlement relay use on the second send?', 'The committed event ID E17.', 'Stable identity lets the consumer detect a repeated delivery of one fact.', 'The new process ID.', 'The relay can restart with a different process ID.', 'An identifier generated only after downstream acknowledgment.', 'The downstream needs the key before it can acknowledge.'],
            ['What should survive if the settlement transaction rolls back?', 'Neither the settlement write nor its outbox row.', 'Both must share the transaction boundary.', 'Only the outbox event.', 'The event would describe a settlement that did not commit.', 'A sent marker with no event.', 'There is no committed intent to relay.'],
            ['Which state can distinguish an interrupted relay from a lost business transaction?', 'The committed event still exists in pending state.', 'Durable intent survives the relay’s failure.', 'The relay process started at least once.', 'That does not establish a committed settlement.', 'The network client returned no exception.', 'The crash can occur after network success.'],
            ['Why does dispatch after commit alone leave a recovery gap?', 'The process can exit after commit and before external dispatch.', 'The broker may never receive the event without a durable pending record.', 'After-commit dispatch sends before the write.', 'It runs after the transaction succeeds.', 'The database rollback automatically cancels downstream effects.', 'A local transaction does not undo an external effect.'],
        ],
        ['Explain how you would make the E17 consumer safe when the relay sends it twice.', 'Use E17 as the consumer’s deduplication identity. Record that identity atomically with the consumer’s local change, or use a downstream API that provides an idempotency guarantee for that key.'],
        ['What three observations would prove recovery after a crash between sending E17 and marking it delivered?', 'Verify E17 is pending immediately after the crash. Replay it with the same event ID and verify only one downstream effect exists. Verify the relay eventually marks the row delivered.'],
    ),
];

$reviews = [
    'api-engineering:openapi-ci' => [
        ['Description check' => 'Validate the structure and references of the OpenAPI document.',
            'Actual response' => 'Exercise the authenticated catalog endpoint against a controlled fixture.',
            'Protocol contract' => 'Verify that the status and media type match the documented operation.',
            'Body contract' => 'Check each returned item for the required string slug and array lessons.'],
        ['Fault injected' => 'Replace slug with path while retaining the same fixture.',
            'Isolate cause' => 'Keep a 200 response so HTTP status does not explain the test failure.',
            'Failure location' => 'Expect the response validator to identify the missing field on a data item.',
            'Proof of repair' => 'Restore slug and require the same check to pass.'],
    ],
    'distributed-systems:outbox-replay' => [
        ['Stable identity' => 'Reuse E17 for both deliveries of the same event.',
            'Consumer deduplication' => 'Detect an already processed event using a durable consumer-side record.',
            'Atomic effect' => 'Commit the deduplication record and local business effect together or use an idempotent downstream API.',
            'Replay behavior' => 'A second delivery can be acknowledged without applying the effect again.'],
        ['Failure injection' => 'Crash the relay after downstream acceptance and before the delivered marker.',
            'Pending evidence' => 'Check E17 still exists in pending state immediately afterward.',
            'Effect count' => 'Verify a replay using E17 leaves exactly one downstream business effect.',
            'Observed recovery' => 'Verify the relay eventually marks E17 delivered.'],
    ],
];
foreach ($reviews as $key => $rubrics) {
    $lessons[$key]['examVersion'] = 5;
    foreach ($lessons[$key]['questions'] as $position => &$question) {
        $question['weight'] = $position < 4 ? 15 : 20;
        if ($position >= 4) {
            foreach ($rubrics[$position - 4] as $label => $description) {
                $question['rubric'][] = ['label' => $label, 'description' => $description, 'weight' => 25];
            }
        }
    }
    unset($question);
}

return $lessons;
