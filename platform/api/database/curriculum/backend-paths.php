<?php

return [
    'junior-backend' => [
        'title' => 'Junior Backend Engineer',
        'summary' => 'Learn the language and runtime, reason about simple programs, then build and test an authorized database-backed HTTP feature.',
        'outcomes' => ['Explain PHP value and object behavior', 'Trace HTTP requests and SQL queries', 'Implement a validated and authorized Laravel feature', 'Write meaningful regression tests'],
        'modules' => [
            ['Language and objects', ['0-0', '0-1', '0-3', '0-9', '0-13', '0-6', '1-3', '2-0', 'php-oop:method-overrides', '1-8']],
            ['Algorithms and correctness', ['23-0', 'foundation:asymptotic-bounds', '23-1', '23-2', '25-0', '25-2', '25-12', '27-4']],
            ['HTTP and relational data', ['19-0', '19-3', '4-1', '4-3', 'sql-foundation:crud', 'sql-foundation:select', '20-0', '20-2', '20-3']],
            ['Build a Laravel feature', ['laravel-architecture:directories', '3-0', '11-4', '11-1', '13-0', '13-2', '12-0', '5-0', '18-0', '18-1', '22-0']],
        ],
    ],
    'mid-level-backend' => [
        'title' => 'Mid-level Backend Engineer',
        'summary' => 'Design maintainable boundaries, protect concurrent data changes and ship a tested feature with observable failure handling.',
        'outcomes' => ['Apply SOLID with justified boundaries', 'Protect transactional invariants', 'Choose algorithms and indexes from workload', 'Operate queues and release compatible changes'],
        'modules' => [
            ['Design and change', ['1-1', '1-4', '1-2', '1-5', '1-0', 'foundation:cohesion-coupling', 'foundation:modular-monoliths', 'foundation:ports-adapters', '31-1', '31-2', '31-3', 'php-oop:object-relationships', 'enterprise-patterns:specification']],
            ['Cost and concurrency', ['foundation:amortized-analysis', 'foundation:hashing-collisions', 'foundation:sorting-stability', 'foundation:processes-threads', 'foundation:virtual-memory', 'foundation:file-descriptors', 'foundation:atomicity-races', '5-1', '5-5', '5-8', '20-5', 'mysql:execution-plans', 'sql-analytics:window-frames', 'php-runtime:fibers']],
            ['Reliable application work', ['14-0', '14-4', '15-0', '15-2', '6-0', '6-6', '18-4', '18-5', '18-8', '22-7']],
            ['Deliver and maintain', ['foundation:requirements-verification', 'foundation:iterative-risk', 'foundation:technical-debt', '22-3', '34-2', '34-3', '17-3', '22-4']],
        ],
    ],
    'senior-backend' => [
        'title' => 'Senior Backend Engineer',
        'summary' => 'Evaluate distributed guarantees, capacity and security trade-offs, then justify a recoverable design with measurable evidence.',
        'outcomes' => ['Reason about consistency and partial failure', 'Evaluate architecture costs and alternatives', 'Define capacity and recovery evidence', 'Communicate and review high-risk engineering decisions'],
        'modules' => [
            ['Advanced reasoning', ['foundation:balanced-search-trees', 'foundation:tries-prefixes', 'foundation:backtracking', 'foundation:dijkstra', 'foundation:visibility-ordering', 'foundation:logical-clocks', '27-0', '27-2', '27-3']],
            ['Distributed boundaries', ['8-5', '32-0', '32-1', '32-2', '32-3', '32-4', 'distributed-systems:outbox-replay', 'foundation:cqrs-event-sourcing', '31-4']],
            ['Capacity and recovery', ['33-0', '33-1', '33-2', '33-3', '33-4', '20-6', '30-2', '30-3', '35-2', '21-5', 'mysql:buffer-pool', 'mysql:optimizer-statistics', 'warehouse:gold', 'warehouse:cdc-incremental', 'warehouse:late-data']],
            ['Technical leadership', ['37-0', '37-1', '37-2', '37-3', '37-4', 'se:engineering-practice:cost-engineering', 'se:engineering-practice:incident-response', 'se:delivery:12']],
        ],
    ],
];
