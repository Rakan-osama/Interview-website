<?php

return [
    'data-modeling:temporal-history' => [
        'title' => 'Temporal pricing and audit history', 'sources' => ['scd2', 'fact-grain'],
        'definition' => 'Temporal pricing separates when a price applies from when the system learned about it. A committed sale can also carry its own immutable accepted price to reproduce the actual customer agreement.',
        'context' => 'A product costs 100 until June 1 UTC and 120 afterwards. A May order is exported in July. In August an analyst corrects the historical list price to 95.',
        'artifact' => 'SELECT o.id,p.current_price FROM orders o JOIN products p ON p.id=o.product_id',
        'mistake' => 'Rebuilding invoices from a mutable catalog silently changes what earlier customers appear to have paid.',
        'experiment' => 'Insert two price intervals covering May 15. Run the historical lookup and count matching versions before committing a sale.',
        'terms' => ['Valid time' => 'When a value applies in the business domain.', 'Recorded time' => 'When the system recorded a version.', 'Snapshot' => 'An accepted value copied at the time of sale.', 'Interval' => 'A period bounded by a start and an end.'],
        'questions' => [
            ['Which price belongs on the original invoice?', 'Use the agreed amount of 100 captured when the sale completed.', 'A later correction to the catalog does not itself change the contract with the customer.'],
            ['When is valid time insufficient?', 'When a report must reproduce what was known before a retroactive correction.', 'Store recorded intervals alongside valid intervals. An August correction can change the current understanding of May while preserving July knowledge.'],
            ['Why does the proposed export return 120?', 'It joins a past order to the current product row without considering time.', 'Read the order line snapshot for billed revenue. A price history join answers a different question about the list price.'],
            ['How should adjacent pricing intervals handle midnight?', 'Use an inclusive start and exclusive end, so the June 1 boundary belongs only to the second interval.', 'Test the last instant before the change and the exact change instant using the same time zone and precision.'],
            ['How should overlapping price versions be detected?', 'Require exactly one matching price for each order instant.', 'Serialize updates for the product or enforce a supported database constraint. Concurrent writers can each pass a separate preflight query.'],
            ['What audit record would you keep for a correction?', 'Record the prior and new amounts, effective interval, actor, reason and recording time.', 'Use a new correction record. Verify a historical report as known in July still returns the prior catalog value.'],
        ],
    ],
];
