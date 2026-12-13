<?php

$entry = require database_path('curriculum/guided/support/canonical-entry.php');

return $entry('5-0', 'the-n1-problem-0', 'The N+1 problem', 0, [
    'language' => 'php',
    'sourceKeys' => ['lab-laravel-relations', 'laravel-12-eloquent'],
    'mechanism' => 'Reading an unloaded Eloquent relationship as a property can issue SQL. When a serializer repeats that operation for N models, the original listing query is followed by up to N relationship queries.',
    'why' => 'Network round trips grow with page size even if every individual customer lookup is fast and indexed.',
    'pitfall' => 'Selecting only the order ID omits customer_id. The eager loader then lacks the foreign key needed to attach the related customer, so a low query count can hide missing names.',
    'production' => 'Capture the SQL fingerprint and invocation count while rendering the response. Compare two page sizes. A repeated customer lookup with different bound IDs points to lazy loading during serialization.',
    'tradeoff' => 'Eager loading still hydrates every selected child. For a badge showing only the number of published posts, constrain withCount instead. For an export, batch parents and measure peak memory as well as round trips.',
    'terms' => [
        'N+1' => 'One parent query followed by a separate lookup for each unloaded parent.',
        'Eager loading' => 'Fetch related rows in a batch and match them to the parent collection.',
        'Relationship key' => 'A local or foreign identifier required to associate retrieved rows.',
        'Query budget' => 'A tested upper bound on database trips for a defined fixture and rendering path.',
    ],
    'keywords' => ['N+1', 'Eloquent', 'query count', 'eager loading'],
    'checks' => [
        ['Why can rendering 100 orders trigger 101 reads?', 'Accessing an unloaded customer on each order can execute 100 individual lookups after the initial SELECT.'],
        ['Which identifiers must a constrained customer load keep?', 'Retain orders.customer_id and customers.id to match the two result sets.'],
        ['What changes when the response only shows the number of posts?', 'Use a constrained count to avoid materializing all post objects.'],
        ['Why check names alongside the query budget?', 'A missing foreign key can suppress relationship queries and return empty names.'],
    ],
    'interview' => 'An orders endpoint issues 101 queries for 100 orders while rendering customer names. Diagnose the N+1 problem and prove the repair.',
    'answer' => 'With 100 orders and 100 non-null customer references, loading orders once and touching each unloaded customer relation issues 101 queries. Eager-load with Order::with("customer:id,name")->select("id","customer_id")->get() so Eloquent can match customers to orders by key. With this fixture expect two SELECTs, one for orders and one for customers. A length-aware paginator adds a separate count query. Capture statements with DB::listen around the read and serialization only. Repeat with 10 and 100 orders and assert a constant two reads and correct customer names. A missing customer_id can silently produce empty relationships even when the query budget passes.',
]);
