<?php

$sample = static fn (string $title, string $language, string $code, string $expected, string $walkthrough): array =>
    compact('title', 'language', 'code', 'expected', 'walkthrough') + ['runnable' => false];

return [
    '20-2' => ['teaching' => [
        'references' => [['title' => 'PostgreSQL table expressions and join conditions', 'url' => 'https://www.postgresql.org/docs/current/queries-table-expressions.html']],
        'sections' => [
            ['title' => 'A left join first decides which right rows match', 'text' => 'The ON condition determines matching rows. If none match, the result preserves the left row and fills the right fields with NULL. WHERE is evaluated on the joined result and can remove that preserved row.'],
            ['title' => 'Distinguish zero children from unqualified children', 'text' => 'A customer with an unpaid invoice and a customer without invoices should both display zero when counting paid invoices. Filter paid status while matching and count a non-null child identifier.'],
        ],
        'examples' => [
            $sample('Keep every customer and count only paid invoices', 'sql', <<<'SQL'
SELECT c.id, COUNT(i.id) AS paid_invoices
FROM customers c
LEFT JOIN invoices i
  ON i.customer_id = c.id AND i.status = 'paid'
GROUP BY c.id ORDER BY c.id;
SQL, 'If A has one paid invoice, B has only a draft, and C has none, the counts are 1, 0 and 0.', 'The join can create a NULL-extended row for B and C. COUNT(i.id) excludes that NULL.'),
            $sample('See why COUNT(*) reports one row for a missing match', 'sql', <<<'SQL'
SELECT c.id, COUNT(*) AS result_rows, COUNT(i.id) AS matched_invoices
FROM customers c
LEFT JOIN invoices i ON i.customer_id = c.id
GROUP BY c.id;
SQL, 'A customer without invoices has result_rows = 1 and matched_invoices = 0.', 'COUNT(*) counts the preserved result row. Counting a non-null child identifier measures real invoice matches.'),
        ],
    ]],
    '20-7' => ['teaching' => [
        'references' => [['title' => 'PostgreSQL window functions tutorial', 'url' => 'https://www.postgresql.org/docs/current/tutorial-window.html']],
        'sections' => [
            ['title' => 'Compute a value while keeping the original rows', 'text' => 'GROUP BY summarizes several records into one. Window functions keep each record and add a value calculated over related records. PARTITION BY chooses the group and ORDER BY defines the sequence for operations such as row numbering.'],
            ['title' => 'Specify ties and window boundaries deliberately', 'text' => 'A timestamp can tie. Add a stable unique key if the result must pick one record. For running totals, an explicit ROWS frame makes it clear you want one transaction at a time and not all peers that share the same ordering value.'],
        ],
        'examples' => [
            $sample('Select the most recent event for every queue', 'sql', <<<'SQL'
WITH ranked AS (
  SELECT id, queue_id, ROW_NUMBER() OVER (
    PARTITION BY queue_id ORDER BY created_at DESC, id DESC
  ) AS row_number
  FROM queue_events
)
SELECT queue_id, id
FROM ranked WHERE row_number = 1 ORDER BY queue_id;
SQL, 'The query returns one event per nonempty queue. When timestamps tie, the larger ID wins.', 'The window adds ranks without discarding records. The outer query filters those ranks.'),
            $sample('Compute a running balance with a clear ordering', 'sql', <<<'SQL'
SELECT id, amount, SUM(amount) OVER (
  PARTITION BY wallet_id ORDER BY occurred_at, id
  ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW
) AS balance
FROM ledger_entries
ORDER BY wallet_id, occurred_at, id;
SQL, 'For the same wallet, entries 10, -3 and 2 in order show 10, 7 and 9.', 'The partition restarts the accumulator for each wallet and the frame ends on the current row.'),
        ],
    ]],
    '4-3' => ['teaching' => [
        'references' => [
            ['title' => 'HTTP Semantics and idempotent methods', 'url' => 'https://www.rfc-editor.org/rfc/rfc9110.html#section-9.2.2'],
            ['title' => 'Stripe idempotent requests', 'url' => 'https://docs.stripe.com/api/idempotent_requests'],
        ],
        'sections' => [
            ['title' => 'Retries can repeat a request after its effect succeeded', 'text' => 'A timeout tells the caller it did not get a response in time. It does not say what the server did. HTTP method semantics and any documented idempotency-key support determine whether a repeat is appropriate.'],
            ['title' => 'Define one identity per logical operation', 'text' => 'Scope the operation key to the intended caller and operation. Associate it with the accepted request and resulting outcome. Return the recorded result for an equivalent retry and stop a request that reuses the key with incompatible inputs according to the API contract.'],
        ],
        'examples' => [
            $sample('Read the same status again after a response timeout', 'http', <<<'HTTP'
GET /orders/12 HTTP/1.1

GET /orders/12 HTTP/1.1
HTTP, 'The second attempt reads current order 12 state without creating a second order.', 'GET is intended as a safe read. Time passed between calls, so the response can change even though the intended server-side effect is unchanged.'),
            $sample('Retry shipment creation with the same operation identity', 'http', <<<'HTTP'
POST /shipments HTTP/1.1
Idempotency-Key: shipment-order-12-v1
Content-Type: application/json

{"order_id":12,"service":"standard"}
HTTP, 'If this API supports the key and has committed the shipment, repeating the same request returns the recorded outcome without starting another shipment.', 'Reusing the key with service "express" is a different operation body. Verify the configured mismatch behavior and that the first shipment remains the only effect.'),
        ],
    ]],
];
