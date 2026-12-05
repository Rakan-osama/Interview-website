<?php

$example = static fn (string $title, string $language, string $code, string $expected, string $walkthrough): array =>
    compact('title', 'language', 'code', 'expected', 'walkthrough') + ['runnable' => false];

return [
    '5-1' => [
        'teaching' => [
            'sections' => [
                ['title' => 'Read the index from its leading keys', 'text' => 'A multicolumn B-tree stores comparable keys in order. Equality on leading keys and a range on the next key can let the engine skip a large part of the tree. Other predicates can still be evaluated, but their position affects how much data the database needs to inspect.'],
                ['title' => 'Use the production query to choose an index', 'text' => 'Choose columns for the filters and ordering your application uses together. PostgreSQL can choose a sequential scan for broad ranges and may use skip scans in some cases. Compare actual plans and buffers on representative data before adding an index that will also increase write work.'],
            ],
            'examples' => [
                $example('Find a small page of pending exports', 'sql', <<<'SQL'
CREATE INDEX exports_account_status_created_idx
    ON exports (account_id, status, created_at DESC, id DESC);

SELECT id, created_at
FROM exports
WHERE account_id = 7 AND status = 'pending'
ORDER BY created_at DESC, id DESC
LIMIT 20;
SQL, 'On a suitable fixture, the engine can seek to account 7 and pending, then return the newest IDs in order.', 'Equality fixes the first two keys. The remaining keys match the requested sort order and make ties deterministic.'),
                $example('Compare a range that is selective with one that returns most rows', 'sql', <<<'SQL'
EXPLAIN (ANALYZE, BUFFERS)
SELECT id, created_at
FROM exports
WHERE account_id = 7
  AND status = 'pending'
  AND created_at >= TIMESTAMP '2030-02-01 00:00:00';
SQL, 'The engine reports actual rows, loops and buffers. A broader cutoff can merit a different plan.', 'Test multiple realistic dates and compare the result contract before comparing cost. ANALYZE executes the query, so use a controlled read fixture.'),
            ],
        ],
    ],
    'api-engineering:openapi-ci' => [
        'teaching' => [
            'sections' => [
                ['title' => 'Keep the contract next to the consumer’s expectation', 'text' => 'The interview site’s catalog links use the slug supplied by the track API. A field can be essential even though the HTTP response remains successful. Declare it required on each returned item rather than only on the top-level object.'],
                ['title' => 'Make the two checks fail for different reasons', 'text' => 'A description lint should catch invalid references and malformed schema declarations. A response test should exercise a fixture account against the API. Try a wrong type as well as a missing field so the test proves it validates values, not just key presence.'],
            ],
            'examples' => [
                $example('Require a string slug on each catalog item', 'yaml', <<<'YAML'
type: object
required: [data]
properties:
  data:
    type: array
    items:
      type: object
      required: [slug, lessons]
      properties:
        slug: { type: string }
        lessons: { type: array }
YAML, 'An item with slug "laravel-routing" and an empty lessons array is valid.', 'This is the response body schema. Apply it to the documented GET operation and check the status and content type in the same integration test.'),
                $example('Test failure at the actual API boundary', 'json', <<<'JSON'
{
  "data": [
    {"slug": 13, "lessons": []}
  ]
}
JSON, 'The response should fail at data[0].slug even when the endpoint returns HTTP 200.', 'In the site’s authenticated catalog feature test, change the fixture response’s slug to 13. A response validator detects the invalid member while a status-only assertion still passes.'),
            ],
        ],
    ],
    'distributed-systems:outbox-replay' => [
        'teaching' => [
            'sections' => [
                ['title' => 'Record the business change and delivery intent together', 'text' => 'Create the order and its outbox row in one transaction. Before commit, neither is a durable fact for the relay to publish. After commit, the relay can recover the event even if the web request process stops.'],
                ['title' => 'Track attempts separately from the event identity', 'text' => 'The relay can send a logical event more than once if a response or local acknowledgment is lost. Keep the original event ID for every retry. A consumer can enforce uniqueness on that ID while committing its own durable state change.'],
            ],
            'examples' => [
                $example('Rollback leaves neither an order nor a pending event', 'sql', <<<'SQL'
BEGIN;
INSERT INTO orders (id) VALUES (12);
INSERT INTO outbox (event_id) VALUES ('order-12');
ROLLBACK;
SELECT event_id FROM outbox WHERE event_id = 'order-12';
SQL, 'The final SELECT returns no rows.', 'The business change and delivery intent belong to the same database transaction. The relay must not publish an aborted change.'),
                $example('A consumer accepts the same event identity twice', 'sql', <<<'SQL'
CREATE TABLE receipts (event_id TEXT PRIMARY KEY);
INSERT INTO receipts VALUES ('order-13') ON CONFLICT (event_id) DO NOTHING;
INSERT INTO receipts VALUES ('order-13') ON CONFLICT (event_id) DO NOTHING;
SELECT COUNT(*) FROM receipts WHERE event_id = 'order-13';
SQL, 'The count is 1.', 'The recipient enforces one receipt per event. If receipt creation triggers another database change, commit those effects together or use an external idempotency contract.'),
            ],
        ],
    ],
];
