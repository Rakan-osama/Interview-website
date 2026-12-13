<?php

$addition = require dirname(__DIR__).'/guided/support/lesson-addition.php';

return [
    ...(require dirname(__DIR__).'/guided/support/workshop-entries.php')('database-performance-5'),
    ['before' => '5-6'] + $addition(
        'sql-performance:partial-index', 'postgresql-partial-indexes', 'Partial Indexes and Prepared Query Plans', 'sql',
        ['postgresql-partial-indexes', 'postgresql-explain'],
        'A partial index holds entries only for rows satisfying an index predicate. The planner may use it when it can infer that every row relevant to the planned query also satisfies that predicate.',
        'This makes a targeted index possible for queue-like workloads where only a small fraction of records are currently eligible for work.',
        'The fact that current callers usually bind one popular status does not mean a reusable generic plan can assume that status.',
        'Measure the read improvement for the fixed hot predicate and observe maintenance cost when updates move rows into and out of the indexed set.',
        'A partial index can be compact for a known predicate. A general index remains useful when different subsets and broad ranges are frequent.',
        ['Index predicate' => 'The condition that determines whether an individual row belongs to a partial index.', 'Predicate implication' => 'Evidence the query conditions require the partial-index predicate to hold.', 'Generic plan' => 'A reusable prepared-statement plan that does not assume particular parameter values.', 'Index maintenance' => 'The storage and write work required when indexed values or membership change.'],
    ),
    ['before' => '5-6'] + $addition(
        'sql-performance:range-plan', 'sql-indexed-date-ranges-and-query-plans', 'Indexed Date Ranges and Query Plans', 'sql',
        ['postgresql-explain', 'postgresql-docs'],
        'A B-tree over a timestamp supports sorting and bounded lookups of stored timestamp values. Choosing a compatible predicate can let the engine navigate directly to relevant keys. A half-open interval makes adjacent reports disjoint at the boundary.',
        'Small changes to a predicate can preserve what a report returns and reduce the amount of data the engine reads.',
        'Replacing a business day with an assumed duration of 24 hours can yield an incorrect result during seasonal clock changes.',
        'Validate selective and unselective time ranges in a representative database and compare estimated rows, actual rows, and reads along with the returned data.',
        'The planner may prefer a sequential scan when the result contains a large portion of the table, even when the query is eligible for index range access.',
        ['Range condition' => 'A lower and upper bound applied to an ordered column.', 'Index condition' => 'A predicate used to locate entries in the selected index.', 'Half-open interval' => 'An interval that includes its lower endpoint and excludes its upper endpoint.', 'Selectivity' => 'The fraction of rows that satisfy a query condition.'],
    ),
];
