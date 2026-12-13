<?php

$addition = require dirname(__DIR__).'/guided/support/lesson-addition.php';

return [
    ...(require dirname(__DIR__).'/guided/support/workshop-entries.php')('sql-fundamentals'),
    ['before' => '20-2'] + $addition(
        'sql-foundation:select', 'sql-select-where-order-by', 'SELECT, WHERE and ORDER BY', 'sql',
        ['postgresql-sql-tutorial', 'postgresql-docs'],
        'A SELECT statement returns a relation with only its named columns. Predicates choose which input rows reach that result. Rows with equal sort keys need a stable tie-breaker if the caller expects deterministic order.',
        'A correct listing needs both access to the intended records and predictable ordering. Filtering and sorting implement two separate parts of that contract.',
        'An OR branch can bypass a required scope when it is left outside its intended parentheses.',
        'Review tenant-filtered queries with representative foreign data and tightly controlled pagination fixtures so accidental predicate broadening is visible in tests.',
        'Database optimizers can reorganize evaluation internally. Express logical grouping explicitly and check outcomes against representative equality, null and comparison cases.',
        ['Projection' => 'The columns and computed expressions included in the result.', 'Predicate' => 'A logical condition that a row has to satisfy.', 'Operator precedence' => 'The order in which SQL combines operators without parentheses.', 'Tie-breaker' => 'A secondary sort key that orders rows sharing a primary value.'],
    ),
    ['before' => '20-7'] + $addition(
        'sql-foundation:cte', 'sql-common-table-expressions', 'Common Table Expressions and Report Grain', 'sql',
        ['postgresql-cte', 'postgresql-sql-tutorial'],
        'A WITH clause names intermediate results used within the statement. Group each measure by the key that identifies an output row, then join the summaries at that grain to preserve their meaning.',
        'An apparently valid join can make financial totals wrong because the input row count for a measure has changed.',
        'SUM DISTINCT compares numeric values and can accidentally remove two separate invoices with equal amounts.',
        'Recalculate selected totals with independent queries and add fixtures with multiple child rows, repeated amounts, and missing child data.',
        'Named stages clarify row grain. Check the execution plan before assuming that writing a CTE changes or improves physical execution.',
        ['Common table expression' => 'A named query result available to the statement that declared it.', 'Grain' => 'The identity of the facts represented by one row in a result.', 'Fan-out' => 'Increase in rows when one input row matches multiple other rows.', 'Pre-aggregation' => 'Computing summaries before joins that could multiply the source rows.'],
    ),
    ['before' => 'sql-foundation:select'] + $addition(
        'sql-foundation:crud', 'sql-create-insert-update-delete', 'Create, Insert, Update and Delete', 'sql',
        ['postgresql-sql-tutorial', 'postgresql-docs'],
        'A table definition assigns names, types, and constraints. Inserts add records. An update or delete uses its predicate to identify a set, and a compound key needs all relevant parts to identify a single record.',
        'The distinction between a table definition and a write operation helps a developer predict both allowed data and the rows a statement can change.',
        'Checking the total row count gives no assurance that an UPDATE or DELETE matched the intended business record.',
        'In bulk maintenance workflows, preview the affected set with the same predicates in a test or controlled transaction, and verify rows at the edges of tenant and business-key boundaries.',
        'A primary key is a durable identity rule. Scoped application updates still need to identify the exact row and authorize the action when the table stores more than one organization.',
        ['DDL' => 'Statements that define or change the schema.', 'INSERT' => 'A statement that adds rows and subjects them to constraints.', 'Write predicate' => 'The condition controlling which stored rows a statement may change.', 'Compound key' => 'A key whose identifying value is a combination of columns.'],
    ),
];
