<?php

// Each section owns its tracks. A lesson key listed explicitly can move from its
// original manifest, keeping the same lesson record and practice history.
return [
    'php' => ['PHP Fundamentals', [
        '0' => [],
        '10' => ['title' => 'PHP Runtime and Tooling'],
    ]],
    'oop' => ['Object-Oriented Programming', [
        '1' => [
            'title' => 'PHP OOP Fundamentals',
            'description' => 'Build PHP objects with explicit state, visibility, construction rules, inheritance, composition, and polymorphism.',
            'lessons' => ['1-9', '1-3', '0-15', '1-7', '1-6', '1-8', '10-2', '10-3', '0-21'],
        ],
        '2' => ['title' => 'PHP Abstraction and Interfaces'],
    ]],
    'solid' => ['SOLID Principles', [
        'php-solid' => [
            'from' => '1', 'slug' => 'solid-principles', 'title' => 'The Five SOLID Principles',
            'description' => 'Apply single responsibility, open/closed, Liskov substitution, interface segregation, and dependency inversion with PHP examples.',
            'lessons' => ['1-1', '1-4', '1-2', '1-5', '1-0'],
        ],
    ]],
    'laravel' => ['Laravel', [
        '3' => [
            'slug' => 'laravel-architecture', 'title' => 'Laravel Architecture',
            'description' => 'Trace Laravel bootstrapping, the HTTP request lifecycle, and application boundaries.',
            'lessons' => ['3-0', '24-5'],
        ],
        'laravel-configuration' => ['from' => '3', 'slug' => 'laravel-configuration', 'title' => 'Laravel Configuration', 'description' => 'Manage environment-backed settings and configuration caches.', 'lessons' => ['3-3']],
        '11' => ['slug' => 'laravel-routing', 'title' => 'Laravel Routing', 'description' => 'Match requests, bind route models, and use signed routes.', 'lessons' => ['11-4', '11-0', '17-4']],
        'laravel-middleware' => ['from' => '3', 'slug' => 'laravel-middleware', 'title' => 'Laravel Middleware', 'description' => 'Apply request policies and control middleware order.', 'lessons' => ['3-2', '24-4']],
        'laravel-validation' => ['from' => '11', 'slug' => 'laravel-validation', 'title' => 'Laravel Request Validation', 'description' => 'Normalize form input, validate nested data, and return actionable errors.', 'lessons' => ['11-5', '11-1', '11-3', '11-2', '24-0', '11-6']],
        'laravel-blade' => ['from' => '16', 'slug' => 'laravel-blade', 'title' => 'Laravel Blade', 'description' => 'Render Blade views with safe output and reusable components.', 'lessons' => ['16-4']],
        'laravel-container' => ['from' => '3', 'slug' => 'laravel-service-container', 'title' => 'Laravel Service Container', 'description' => 'Resolve dependencies, use facades deliberately, and control binding lifetimes.', 'lessons' => ['3-1', '3-4', '3-5']],
        'laravel-migrations' => ['from' => '17', 'slug' => 'laravel-migrations', 'title' => 'Laravel Migrations', 'description' => 'Version database schemas and roll out compatible changes.', 'lessons' => ['17-2']],
        '12' => ['slug' => 'laravel-eloquent', 'title' => 'Laravel Eloquent', 'description' => 'Model records and relationships, scope queries, and control how Eloquent reads and writes data.', 'lessons' => ['12-3', '12-2', '12-0', '12-6', '12-1', '12-7', '5-0', '12-4', '5-3']],
        'laravel-collections' => ['from' => '12', 'slug' => 'laravel-collections', 'title' => 'Laravel Collections', 'description' => 'Transform collections and decide when computation belongs in a query.', 'lessons' => ['12-5']],
        'laravel-sessions' => ['from' => '15', 'slug' => 'laravel-sessions', 'title' => 'Laravel Sessions', 'description' => 'Choose session storage and manage concurrent requests that update session state.', 'lessons' => ['15-5', '15-3']],
        '13' => ['slug' => 'laravel-authentication', 'title' => 'Laravel Authentication', 'description' => 'Use guards, session login, account recovery and Sanctum to identify callers.', 'lessons' => ['13-0', '13-1', '13-4', '4-0']],
        'laravel-authorization' => ['from' => '13', 'slug' => 'laravel-authorization', 'title' => 'Laravel Authorization', 'description' => 'Enforce permissions through policies, gates and token abilities.', 'lessons' => ['13-2', '13-3', '13-5']],
        '16' => ['slug' => 'laravel-storage', 'title' => 'Laravel Filesystem', 'description' => 'Validate and store uploads, authorize downloads, and clean up abandoned files.', 'lessons' => ['16-1', '16-0', '16-5']],
        'laravel-localization' => ['from' => '16', 'slug' => 'laravel-localization', 'title' => 'Laravel Localization', 'description' => 'Select application locales and render translations for the intended audience.', 'lessons' => ['16-3']],
        'laravel-http-client' => ['from' => '24', 'slug' => 'laravel-http-client', 'title' => 'Laravel HTTP Client', 'description' => 'Call remote services with explicit timeouts, error handling, and retry rules.', 'lessons' => ['24-3', '18-2']],
        'laravel-testing' => ['from' => '18', 'slug' => 'laravel-testing', 'title' => 'Laravel Testing', 'description' => 'Use framework test tools to isolate application state and verify HTTP behavior.', 'lessons' => ['18-1']],
        '17' => ['slug' => 'laravel-artisan', 'title' => 'Laravel Artisan', 'description' => 'Write testable console commands with predictable input, output, and exit status.', 'lessons' => ['17-0']],
        'laravel-scheduling' => ['from' => '17', 'slug' => 'laravel-scheduling', 'title' => 'Laravel Scheduling', 'description' => 'Coordinate recurring tasks, overlap locks, and execution across servers.', 'lessons' => ['17-1']],
        'laravel-events' => ['from' => '14', 'slug' => 'laravel-events', 'title' => 'Laravel Events', 'description' => 'Dispatch application events and authorize their broadcast audiences.', 'lessons' => ['14-3']],
        '14' => ['slug' => 'laravel-queues', 'title' => 'Laravel Queues', 'description' => 'Dispatch background jobs reliably and operate workers across app releases.', 'lessons' => ['14-0', '14-4', '14-2', '14-1', '14-5']],
        'laravel-notifications' => ['from' => '16', 'slug' => 'laravel-notifications', 'title' => 'Laravel Notifications', 'description' => 'Deliver notifications through channels and control delivery timing.', 'lessons' => ['16-2']],
        '15' => ['slug' => 'laravel-cache', 'title' => 'Laravel Caching', 'description' => 'Scope cache keys, control regeneration, and coordinate cache updates with writes.', 'lessons' => ['15-0', '15-2', '15-1', '15-4']],
        '24' => ['slug' => 'laravel-packages', 'title' => 'Laravel Packages', 'description' => 'Evaluate package fit and integrate package services without hiding their operational cost.', 'lessons' => ['24-1']],
        'laravel-search' => ['from' => '24', 'slug' => 'laravel-search', 'title' => 'Laravel Scout', 'description' => 'Integrate search indexes and handle the delay between database changes and search results.', 'lessons' => ['24-2']],
        'laravel-deployment' => ['from' => '17', 'slug' => 'laravel-deployment', 'title' => 'Laravel Deployment', 'description' => 'Release Laravel applications with compatible changes and meaningful health checks.', 'lessons' => ['17-3', '17-5']],
    ]],
    'patterns' => ['Design Patterns', [
        'se:patterns-creational' => ['title' => 'Creational Patterns'],
        'se:patterns-structural' => ['title' => 'Structural Patterns'],
        'se:patterns-behavioral' => ['title' => 'Behavioral Patterns'],
        '7' => ['title' => 'Applied Design Patterns'],
    ]],
    'system-design' => ['System Design', [
        '8' => [], '31' => [], '32' => [], '33' => [], 'se:production-scaling' => [], 'se:cache-redis' => [],
    ]],
    'sql' => ['SQL and Databases', [
        'sql-fundamentals' => ['from' => '20', 'slug' => 'sql-fundamentals', 'title' => 'SQL Fundamentals', 'description' => 'Create tables, write and filter rows, and reason about joins, aggregates and window functions.', 'lessons' => ['20-2', '30-4', '20-3', '20-7']],
        '20' => ['title' => 'Relational Data Modeling'],
        '5' => ['title' => 'Database Performance'],
        '30' => ['title' => 'Database Internals', 'lessons' => ['30-0', '30-1', '30-2', '30-3', '20-6']],
    ]],
    'apis' => ['APIs', [
        '4' => ['title' => 'API Design'], '36' => [], '51' => [],
    ]],
    'problem-solving' => ['Problem Solving', [
        '23' => [], '25' => [], '27' => [],
    ]],
    'security' => ['Security', [
        '21' => [], '35' => [], 'se:identity-authentication' => [], 'se:application-security-2025' => [], '47' => [], '48' => [], '49' => [],
    ]],
    'computing' => ['Networking and Operating Systems', [
        '19' => [], '29' => [], '28' => [],
    ]],
    'delivery' => ['Testing and Delivery', [
        '18' => [], '34' => [], 'se:delivery-engineering' => [], '22' => [],
    ]],
    'feature-design' => ['Feature Design', [
        '26' => [], '38' => [], '39' => [], '50' => [], '52' => [], '53' => [],
    ]],
    'commerce' => ['Commerce and Payments', [
        '6' => [], '40' => [], '41' => [], '42' => [], '43' => [], '44' => [], '45' => [], '46' => [],
    ]],
    'engineering-practice' => ['Engineering Practice', [
        '37' => [], 'se:engineering-practice' => [], '9' => [],
    ]],
];
