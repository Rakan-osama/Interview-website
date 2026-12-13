<?php

return [
    'reviewed_at' => '2026-11-24',
    'sources' => [
        ...require __DIR__.'/warehouse_sources.php',
        ...require __DIR__.'/engineering_sources.php',
        ...require __DIR__.'/foundation_sources.php',
        ...require __DIR__.'/interview_sources.php',
        ...require __DIR__.'/laravel_curriculum_sources.php',
        'openapi-3-1' => [
            'title' => 'OpenAPI Specification 3.1.1', 'publisher' => 'OpenAPI Initiative',
            'url' => 'https://spec.openapis.org/oas/v3.1.1.html', 'version' => '3.1.1',
            'section' => 'Operation, Response and Schema Objects', 'keywords' => ['openapi contract validation'],
        ],
        'aws-transactional-outbox' => [
            'title' => 'Transactional Outbox Pattern', 'publisher' => 'AWS',
            'url' => 'https://docs.aws.amazon.com/prescriptive-guidance/latest/cloud-design-patterns/transactional-outbox.html',
            'version' => 'Online edition', 'section' => 'Dual writes and duplicate delivery',
            'keywords' => ['transactional outbox recovery'],
        ],
        'pact-how-it-works' => [
            'title' => 'How Pact works', 'publisher' => 'Pact',
            'url' => 'https://docs.pact.io/getting_started/how_pact_works', 'version' => 'Pact documentation', 'section' => 'Consumer test and provider verification',
            'keywords' => ['consumer-driven api contract testing'],
        ],
        'pact-matching' => [
            'title' => 'Pact matching', 'publisher' => 'Pact',
            'url' => 'https://docs.pact.io/getting_started/matching', 'version' => 'Pact documentation', 'section' => 'Matching rules and examples',
            'keywords' => ['consumer matchers'],
        ],
        'otel-context-propagation' => [
            'title' => 'Context propagation', 'publisher' => 'OpenTelemetry',
            'url' => 'https://opentelemetry.io/docs/concepts/context-propagation/', 'version' => 'OpenTelemetry documentation', 'section' => 'Propagation and traces',
            'keywords' => ['trace context across api and queue'],
        ],
        'w3c-trace-context' => [
            'title' => 'Trace Context', 'publisher' => 'W3C',
            'url' => 'https://www.w3.org/TR/trace-context/', 'version' => 'W3C Recommendation', 'section' => 'Traceparent field',
            'keywords' => ['traceparent field'],
        ],
        'w3c-form-labels' => [
            'title' => 'Labeling Controls', 'publisher' => 'W3C Web Accessibility Initiative',
            'url' => 'https://www.w3.org/WAI/tutorials/forms/labels/', 'version' => 'WAI Forms Tutorial', 'section' => 'Associating labels explicitly',
            'keywords' => ['accessible forms'],
        ],
        'w3c-form-notifications' => [
            'title' => 'User Notifications', 'publisher' => 'W3C Web Accessibility Initiative',
            'url' => 'https://www.w3.org/WAI/tutorials/forms/notifications/', 'version' => 'WAI Forms Tutorial', 'section' => 'Inline feedback',
            'keywords' => ['validation feedback'],
        ],
        'php-strict-types' => [
            'title' => 'PHP Manual: Type declarations', 'publisher' => 'The PHP Documentation Group',
            'url' => 'https://www.php.net/manual/en/language.types.declarations.php', 'version' => 'PHP 8.x', 'section' => 'Strict typing',
            'keywords' => ['strict typing', 'strict_types', 'type declarations'],
        ],
        'php-comparisons' => [
            'title' => 'PHP Manual: Comparison operators', 'publisher' => 'The PHP Documentation Group',
            'url' => 'https://www.php.net/manual/en/language.operators.comparison.php', 'version' => 'PHP 8.x', 'section' => 'Comparison operators and type comparison tables',
            'keywords' => ['comparison', 'empty()', 'type juggling'],
        ],
        'php-arrays' => [
            'title' => 'PHP Manual: Arrays', 'publisher' => 'The PHP Documentation Group',
            'url' => 'https://www.php.net/manual/en/language.types.array.php', 'version' => 'PHP 8.x', 'section' => 'Key casts and array semantics',
            'keywords' => ['array key', 'key coercion', 'arrays and key'],
        ],
        'php-array-merge' => [
            'title' => 'PHP Manual: array_merge', 'publisher' => 'The PHP Documentation Group',
            'url' => 'https://www.php.net/manual/en/function.array-merge.php', 'version' => 'PHP 8.x', 'section' => 'String and numeric key behavior',
            'keywords' => ['array merge', 'array_merge', 'union operator'],
        ],
        'php-foreach' => [
            'title' => 'PHP Manual: foreach', 'publisher' => 'The PHP Documentation Group',
            'url' => 'https://www.php.net/manual/en/control-structures.foreach.php', 'version' => 'PHP 8.x', 'section' => 'foreach and references',
            'keywords' => ['foreach', 'references in foreach'],
        ],
        'php-object-references' => [
            'title' => 'PHP Manual: Objects and references', 'publisher' => 'The PHP Documentation Group',
            'url' => 'https://www.php.net/manual/en/language.oop5.references.php', 'version' => 'PHP 8.x', 'section' => 'Object identifiers and references',
            'keywords' => ['value semantics and objects', 'object identifier', 'copy-on-write'],
        ],
        'php-oop-manual' => [
            'title' => 'PHP Manual: Classes and Objects', 'publisher' => 'The PHP Documentation Group',
            'url' => 'https://www.php.net/manual/en/language.oop5.php', 'version' => 'PHP 8.x',
            'section' => 'Classes, methods, properties and visibility', 'keywords' => ['php classes', 'oop'],
        ],
        'php-oop-inheritance' => [
            'title' => 'PHP Manual: Object Inheritance', 'publisher' => 'The PHP Documentation Group',
            'url' => 'https://www.php.net/manual/en/language.oop5.inheritance.php', 'version' => 'PHP 8.x',
            'section' => 'Inherited visibility and overriding', 'keywords' => ['inheritance', 'override'],
        ],
        'php-oop-cloning' => [
            'title' => 'PHP Manual: Object Cloning', 'publisher' => 'The PHP Documentation Group',
            'url' => 'https://www.php.net/manual/en/language.oop5.cloning.php', 'version' => 'PHP 8.x',
            'section' => 'Shallow copying and the clone hook', 'keywords' => ['clone', 'object identity'],
        ],
        'php-oop-constructors' => [
            'title' => 'PHP Manual: Constructors and Destructors', 'publisher' => 'The PHP Documentation Group',
            'url' => 'https://www.php.net/manual/en/language.oop5.decon.php', 'version' => 'PHP 8.x',
            'section' => 'Object lifecycle and destruction', 'keywords' => ['constructor', 'destructor'],
        ],
        'php-oop-anonymous' => [
            'title' => 'PHP Manual: Anonymous Classes', 'publisher' => 'The PHP Documentation Group',
            'url' => 'https://www.php.net/manual/en/language.oop5.anonymous.php', 'version' => 'PHP 8.x',
            'section' => 'One-off classes implementing contracts', 'keywords' => ['anonymous classes'],
        ],
        'php-closures' => [
            'title' => 'PHP Manual: Anonymous functions', 'publisher' => 'The PHP Documentation Group',
            'url' => 'https://www.php.net/manual/en/functions.anonymous.php', 'version' => 'PHP 8.x', 'section' => 'Variable inheritance and arrow functions',
            'keywords' => ['closures', 'arrow functions', 'capture'],
        ],
        'php-generators' => [
            'title' => 'PHP Manual: Generators overview', 'publisher' => 'The PHP Documentation Group',
            'url' => 'https://www.php.net/manual/en/language.generators.overview.php', 'version' => 'PHP 8.x', 'section' => 'Generators and memory',
            'keywords' => ['generators', 'yield', 'lazy processing'],
        ],
        'php-null' => [
            'title' => 'PHP Manual: Null coalescing operator', 'publisher' => 'The PHP Documentation Group',
            'url' => 'https://www.php.net/manual/en/language.operators.comparison.php#language.operators.comparison.coalesce', 'version' => 'PHP 8.x', 'section' => 'Null coalescing',
            'keywords' => ['null handling', 'null coalescing', 'array_key_exists'],
        ],
        'php-match' => [
            'title' => 'PHP Manual: match', 'publisher' => 'The PHP Documentation Group',
            'url' => 'https://www.php.net/manual/en/control-structures.match.php', 'version' => 'PHP 8.x', 'section' => 'match expressions',
            'keywords' => ['match and enums', 'match expression'],
        ],
        'php-exceptions' => [
            'title' => 'PHP Manual: Exceptions', 'publisher' => 'The PHP Documentation Group',
            'url' => 'https://www.php.net/manual/en/language.exceptions.php', 'version' => 'PHP 8.x', 'section' => 'Exceptions and finally',
            'keywords' => ['exceptions', 'finally', 'throwable'],
        ],
        'php-datetimeimmutable' => [
            'title' => 'PHP Manual: DateTimeImmutable', 'publisher' => 'The PHP Documentation Group',
            'url' => 'https://www.php.net/manual/en/class.datetimeimmutable.php', 'version' => 'PHP 8.x', 'section' => 'Immutable date and time operations',
            'keywords' => ['datetimeimmutable', 'billing date'],
        ],
        'php-json' => [
            'title' => 'PHP Manual: json_decode', 'publisher' => 'The PHP Documentation Group',
            'url' => 'https://www.php.net/manual/en/function.json-decode.php', 'version' => 'PHP 8.x', 'section' => 'Errors, flags, and big integers',
            'keywords' => ['json failures', 'json_decode', 'malformed json'],
        ],
        'php-floats' => [
            'title' => 'PHP Manual: Floating point numbers', 'publisher' => 'The PHP Documentation Group',
            'url' => 'https://www.php.net/manual/en/language.types.float.php', 'version' => 'PHP 8.x', 'section' => 'Floating point precision',
            'keywords' => ['numeric precision', 'money', 'floating point'],
        ],
        'php-readonly' => [
            'title' => 'PHP Manual: Readonly properties', 'publisher' => 'The PHP Documentation Group',
            'url' => 'https://www.php.net/manual/en/language.oop5.properties.php#language.oop5.properties.readonly-properties', 'version' => 'PHP 8.x', 'section' => 'Readonly properties',
            'keywords' => ['readonly', 'invariants'],
        ],
        'php-named-arguments' => [
            'title' => 'PHP Manual: Function arguments', 'publisher' => 'The PHP Documentation Group',
            'url' => 'https://www.php.net/manual/en/functions.arguments.php#functions.named-arguments', 'version' => 'PHP 8.x', 'section' => 'Named arguments',
            'keywords' => ['named arguments', 'parameter name'],
        ],
        'php-unicode' => [
            'title' => 'PHP Manual: Multibyte strings', 'publisher' => 'The PHP Documentation Group',
            'url' => 'https://www.php.net/manual/en/book.mbstring.php', 'version' => 'PHP 8.x', 'section' => 'Multibyte string functions',
            'keywords' => ['string encoding', 'unicode', 'multibyte'],
        ],
        'php-passwords' => [
            'title' => 'PHP Manual: Password hashing', 'publisher' => 'The PHP Documentation Group',
            'url' => 'https://www.php.net/manual/en/book.password.php', 'version' => 'PHP 8.x', 'section' => 'Password hashing functions',
            'keywords' => ['password hashes', 'password hashing'],
        ],
        'php-iterables' => [
            'title' => 'PHP Manual: Iterable', 'publisher' => 'The PHP Documentation Group',
            'url' => 'https://www.php.net/manual/en/language.types.iterable.php', 'version' => 'PHP 8.x', 'section' => 'Iterable type',
            'keywords' => ['iterables', 'iterable'],
        ],
        'php-composite-types' => [
            'title' => 'PHP Manual: Type system', 'publisher' => 'The PHP Documentation Group',
            'url' => 'https://www.php.net/manual/en/language.types.type-system.php', 'version' => 'PHP 8.x', 'section' => 'Union and intersection types',
            'keywords' => ['union and intersection types', 'union type', 'intersection type'],
        ],
        'php-overloading' => [
            'title' => 'PHP Manual: Overloading', 'publisher' => 'The PHP Documentation Group',
            'url' => 'https://www.php.net/manual/en/language.oop5.overloading.php', 'version' => 'PHP 8.x', 'section' => 'Magic property and method overloading',
            'keywords' => ['magic methods', '__get', '__call'],
        ],
        'php-manual' => [
            'title' => 'PHP Manual', 'publisher' => 'The PHP Documentation Group',
            'url' => 'https://www.php.net/manual/en/', 'version' => 'PHP 8.4', 'section' => 'Language Reference',
            'keywords' => ['php', 'type', 'array', 'object', 'exception', 'date', 'json', 'string'],
        ],
        'laravel-docs' => [
            'title' => 'Laravel 12.x Documentation', 'publisher' => 'Laravel',
            'url' => 'https://laravel.com/docs/12.x', 'version' => 'Laravel 12.x', 'section' => 'Framework Documentation',
            'keywords' => ['laravel', 'validation', 'queue', 'cache', 'authentication', 'authorization', 'eloquent'],
        ],
        'owasp-top-ten' => [
            'title' => 'OWASP Top 10:2025', 'publisher' => 'OWASP Foundation',
            'url' => 'https://owasp.org/Top10/2025/', 'version' => '2025', 'section' => 'Web Application Security Risks',
            'keywords' => ['security', 'injection', 'access', 'authorization', 'authentication', 'secret', 'upload', 'xss', 'csrf'],
        ],
        'oauth-bcp' => [
            'title' => 'OAuth 2.0 Security Best Current Practice — RFC 9700', 'publisher' => 'IETF',
            'url' => 'https://www.rfc-editor.org/rfc/rfc9700.html', 'version' => 'RFC 9700', 'section' => 'OAuth 2.0 Security Best Current Practice',
            'keywords' => ['oauth', 'token', 'session', 'authentication', 'authorization', 'pkce', 'jwt'],
        ],
        'http-semantics' => [
            'title' => 'HTTP Semantics', 'publisher' => 'IETF',
            'url' => 'https://www.rfc-editor.org/rfc/rfc9110.html', 'version' => 'RFC 9110', 'section' => 'Methods, Status Codes, and Caching',
            'keywords' => ['http', 'api', 'rest', 'request', 'response', 'cache', 'idempotency'],
        ],
        'redis-docs' => [
            'title' => 'Redis Documentation', 'publisher' => 'Redis',
            'url' => 'https://redis.io/docs/latest/', 'version' => 'Current', 'section' => 'Data Types, Caching, and Operations',
            'keywords' => ['redis', 'cache', 'ttl', 'eviction', 'rate limit', 'lock'],
        ],
        'postgresql-docs' => [
            'title' => 'PostgreSQL Documentation', 'publisher' => 'PostgreSQL Global Development Group',
            'url' => 'https://www.postgresql.org/docs/current/', 'version' => 'Current', 'section' => 'Transactions, Indexes, and Concurrency Control',
            'keywords' => ['database', 'sql', 'transaction', 'index', 'lock', 'isolation', 'query'],
        ],
        'postgresql-sql-tutorial' => [
            'title' => 'PostgreSQL: The SQL Language', 'publisher' => 'PostgreSQL',
            'url' => 'https://www.postgresql.org/docs/current/tutorial-sql.html', 'version' => 'Current',
            'section' => 'Creating tables, querying, and changing data', 'keywords' => ['sql beginner', 'sql statements'],
        ],
        'postgresql-explain' => [
            'title' => 'PostgreSQL: Using EXPLAIN', 'publisher' => 'PostgreSQL',
            'url' => 'https://www.postgresql.org/docs/current/using-explain.html', 'version' => 'Current',
            'section' => 'Interpreting plan nodes, conditions, and actual execution', 'keywords' => ['explain analyze', 'query plans'],
        ],
        'postgresql-cte' => [
            'title' => 'PostgreSQL: WITH Queries', 'publisher' => 'PostgreSQL',
            'url' => 'https://www.postgresql.org/docs/current/queries-with.html', 'version' => 'Current',
            'section' => 'Common table expressions and materialization', 'keywords' => ['common table expressions'],
        ],
        'postgresql-partial-indexes' => [
            'title' => 'PostgreSQL: Partial Indexes', 'publisher' => 'PostgreSQL',
            'url' => 'https://www.postgresql.org/docs/current/indexes-partial.html', 'version' => 'Current',
            'section' => 'Partial-index predicates and parameterized queries', 'keywords' => ['partial indexes'],
        ],
        'kubernetes-docs' => [
            'title' => 'Kubernetes Documentation', 'publisher' => 'Cloud Native Computing Foundation',
            'url' => 'https://kubernetes.io/docs/', 'version' => 'Current', 'section' => 'Workloads, Networking, and Autoscaling',
            'keywords' => ['kubernetes', 'container', 'scaling', 'autoscaling', 'deployment', 'load balancer'],
        ],
        'google-sre' => [
            'title' => 'Site Reliability Engineering', 'publisher' => 'Google',
            'url' => 'https://sre.google/sre-book/table-of-contents/', 'version' => 'Online edition', 'section' => 'Availability, Monitoring, and Distributed Systems',
            'keywords' => ['reliability', 'monitoring', 'slo', 'latency', 'capacity', 'distributed', 'failure'],
        ],
        'software-engineering-google' => [
            'title' => 'Software Engineering at Google', 'publisher' => 'Google',
            'url' => 'https://abseil.io/resources/swe-book/html/toc.html', 'version' => 'Online edition', 'section' => 'Engineering Practices and Maintainability',
            'keywords' => ['design', 'testing', 'maintenance', 'review', 'architecture', 'pattern'],
        ],
        'clean-coder-srp' => [
            'title' => 'The Single Responsibility Principle', 'publisher' => 'Robert C. Martin',
            'url' => 'https://blog.cleancoder.com/uncle-bob/2014/05/08/SingleReponsibilityPrinciple.html',
            'version' => '2014', 'section' => 'Responsibility and actors',
            'keywords' => ['solid', 'responsibility', 'cohesion'],
        ],
        'refactoring-guru-patterns' => [
            'title' => 'Design Patterns Catalog', 'publisher' => 'Refactoring.Guru',
            'url' => 'https://refactoring.guru/design-patterns/catalog', 'version' => 'Current', 'section' => 'Creational, Structural, and Behavioral Patterns',
            'keywords' => ['pattern', 'factory', 'adapter', 'strategy', 'observer', 'decorator', 'command'],
        ],
        'git-book' => [
            'title' => 'Pro Git', 'publisher' => 'Git Project',
            'url' => 'https://git-scm.com/book/en/v2', 'version' => '2nd edition', 'section' => 'Git Internals and Distributed Workflows',
            'keywords' => ['git', 'branch', 'commit', 'merge', 'rebase', 'staging', 'pull request', 'code review'],
        ],
        'docker-build' => [
            'title' => 'Docker Build Documentation', 'publisher' => 'Docker',
            'url' => 'https://docs.docker.com/build/building/best-practices/', 'version' => 'Current', 'section' => 'Build Best Practices and Multi-stage Builds',
            'keywords' => ['docker', 'container', 'image', 'layer', 'build cache', 'compose', 'health check'],
        ],
        'github-actions' => [
            'title' => 'GitHub Actions Workflow Syntax', 'publisher' => 'GitHub',
            'url' => 'https://docs.github.com/en/actions/reference/workflows-and-actions/workflow-syntax', 'version' => 'Current', 'section' => 'Events, Jobs, Dependencies, Matrix, and Concurrency',
            'keywords' => ['github actions', 'ci', 'cd', 'workflow', 'pipeline', 'artifact', 'matrix', 'concurrency'],
        ],
        'github-actions-security' => [
            'title' => 'Security Hardening for GitHub Actions', 'publisher' => 'GitHub',
            'url' => 'https://docs.github.com/en/actions/how-tos/secure-your-work/security-harden-deployments', 'version' => 'Current', 'section' => 'Token Permissions, OIDC, Secrets, and Artifact Attestations',
            'keywords' => ['workflow security', 'oidc', 'secret', 'permission', 'provenance', 'sbom', 'deployment'],
        ],
        'owasp-authentication' => [
            'title' => 'Authentication Cheat Sheet', 'publisher' => 'OWASP Foundation',
            'url' => 'https://cheatsheetseries.owasp.org/cheatsheets/Authentication_Cheat_Sheet.html', 'version' => 'Current', 'section' => 'Authentication Controls and Session Management',
            'keywords' => ['authentication', 'password', 'mfa', 'session', 'credential'],
        ],
        'owasp-authorization' => [
            'title' => 'Authorization Cheat Sheet', 'publisher' => 'OWASP Foundation',
            'url' => 'https://cheatsheetseries.owasp.org/cheatsheets/Authorization_Cheat_Sheet.html', 'version' => 'Current', 'section' => 'Least Privilege and Permission Checks',
            'keywords' => ['authorization', 'access control', 'permission', 'tenant', 'least privilege'],
        ],
        'owasp-input-validation' => [
            'title' => 'Input Validation Cheat Sheet', 'publisher' => 'OWASP Foundation',
            'url' => 'https://cheatsheetseries.owasp.org/cheatsheets/Input_Validation_Cheat_Sheet.html', 'version' => 'Current', 'section' => 'Syntactic and Semantic Validation',
            'keywords' => ['validation', 'input', 'allowlist', 'injection', 'upload'],
        ],
        'owasp-secrets' => [
            'title' => 'Secrets Management Cheat Sheet', 'publisher' => 'OWASP Foundation',
            'url' => 'https://cheatsheetseries.owasp.org/cheatsheets/Secrets_Management_Cheat_Sheet.html', 'version' => 'Current', 'section' => 'Secret Storage, Rotation, and Access',
            'keywords' => ['secret', 'credential', 'sensitive', 'rotation', 'encryption'],
        ],
        'mysql-optimization' => [
            'title' => 'MySQL 8.4 Optimization Reference', 'publisher' => 'Oracle',
            'url' => 'https://dev.mysql.com/doc/refman/8.4/en/optimization.html', 'version' => 'MySQL 8.4', 'section' => 'Indexes, EXPLAIN, Query Optimization, and InnoDB',
            'keywords' => ['mysql', 'database', 'sql', 'schema', 'index', 'query plan', 'transaction', 'lock'],
        ],
    ],
];
