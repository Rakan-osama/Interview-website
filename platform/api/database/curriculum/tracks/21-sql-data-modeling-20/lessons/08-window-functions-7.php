<?php

$entry = require database_path('curriculum/guided/support/canonical-entry.php');

return $entry('20-7', 'window-functions-7', 'Window functions', 7, [
    'language' => 'sql', 'sourceKeys' => ['lab-ranking', 'lab-windows'],
    'mechanism' => 'A window function adds an analytical result to each qualifying row. PARTITION BY restarts the calculation for each group. The ordering inside OVER ranks the rows independently of the final display order.',
    'why' => 'A customer dashboard needs every column of the latest order. Grouping by customer and selecting MAX(created_at) loses the row identity and a join on timestamp can return ties.',
    'pitfall' => 'Two orders can share a timestamp. ROW_NUMBER still assigns separate numbers, but the winner is unspecified without another ordering key.',
    'production' => 'Compare selected IDs with known winners for an empty group, a single order, two tied times and two different customers. Inspect the sort work before assuming an index avoids it.',
    'tradeoff' => 'Selecting exactly one winner requires an explicit tie policy. For shared first place, use RANK with timestamp alone. For a count per customer without row detail, an ordinary GROUP BY is simpler.',
    'terms' => [
        'Partition' => 'Rows whose window function is computed together.',
        'ROW_NUMBER' => 'A unique position for each row within its partition.',
        'RANK' => 'Peers share a rank and consume positions, leaving gaps after a tie.',
        'DENSE_RANK' => 'Peers share a rank and the next distinct value advances by one.',
    ],
    'keywords' => ['window', 'ROW_NUMBER', 'DENSE_RANK', 'tie'],
    'checks' => [
        ['What does PARTITION BY customer_id restart?', 'Each customer gets an independent sequence beginning at one.'],
        ['For scores 9, 9, 7 what ranks does RANK assign in descending order?', 'The ranks are 1, 1 and 3.'],
        ['What would DENSE_RANK return for those scores?', 'The dense ranks are 1, 1 and 2.'],
        ['Why filter the row number in an outer query?', 'The same query block applies WHERE before calculating its window results.'],
    ],
    'interview' => 'Return one latest order per customer, including the complete winning row. How should tied dates and unknown dates be handled?',
    'answer' => 'Assume missing dates are ineligible and the higher ID wins a time tie. In MySQL 8.4 use WITH ranked AS (SELECT o.*, ROW_NUMBER() OVER (PARTITION BY customer_id ORDER BY created_at DESC, id DESC) AS rn FROM orders o WHERE created_at IS NOT NULL) SELECT * FROM ranked WHERE rn = 1. The outer block filters an already computed rank. Customers with only unknown dates have no qualifying order. To retain every customer, left join the winners to customers and keep the rank condition in the join predicate.',
]);
