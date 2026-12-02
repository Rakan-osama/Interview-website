<?php

$addition = require dirname(__DIR__).'/guided/support/lesson-addition.php';

return [
    ['before' => '3-0'] + $addition(
        'laravel-architecture:directories', 'laravel-application-structure', 'Laravel Application Structure', 'php',
        ['laravel-12-structure', 'laravel-12-lifecycle'],
        'An entry point starts the framework for a particular interface. Route and command adapters translate caller input. The application operation can be shared while database schema changes run through a separate migration path.',
        'Placing each responsibility where it belongs lets another developer find it and avoids running unrelated work during every request.',
        'Putting feature operations in public/index.php makes the front controller depend on one feature and may make console behavior diverge.',
        'Trace production behavior through the selected interface and the shared operation before investigating presentation differences or database state.',
        'A small application service often makes shared behavior explicit. A separate domain module becomes helpful when coordination grows beyond a single operation.',
        ['Entry point' => 'The initial script or command that boots the application for a particular caller.', 'HTTP controller' => 'An entry adapter that handles web input and maps results to HTTP responses.', 'Console adapter' => 'The command handler that accepts explicit terminal arguments and returns an exit status.', 'Migration' => 'A versioned database schema change applied independently of an HTTP request.'],
    ),
    ['before' => '24-5'] + $addition(
        'laravel-architecture:providers', 'laravel-service-provider-lifecycle', 'Laravel Service Provider Lifecycle', 'php',
        ['laravel-12-providers', 'laravel-12-lifecycle'],
        'During bootstrapping, Laravel registers providers before invoking their boot methods. Container binding definitions belong in the registration phase. Setup that needs another provider’s registered service can then run in boot.',
        'Provider timing defects can stop the application before routes, requests or commands can supply useful diagnostics.',
        'An eager resolution in register can fail even though the same interface resolves after application startup.',
        'Test startup with all relevant real providers loaded, including conditions in which their registration sequence exposes a hidden dependency.',
        'Register dependencies lazily when possible. Keep unavoidable startup side effects bounded and visible in application health checks.',
        ['Provider' => 'A component that participates in registering or initializing application services.', 'Register phase' => 'The stage that declares dependency bindings.', 'Boot phase' => 'The stage where providers can use services after registration.', 'Lazy binding' => 'A binding that waits to construct its implementation until the container resolves it.'],
    ),
];
