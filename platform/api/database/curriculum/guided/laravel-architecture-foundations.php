<?php

$review = require __DIR__.'/support/artifact-exercise.php';
$structure = 'https://laravel.com/docs/12.x/structure';
$lifecycle = 'https://laravel.com/docs/12.x/lifecycle';
$providers = 'https://laravel.com/docs/12.x/providers';

return [
    'laravel-architecture:directories' => $review(
        'Laravel starts at a different entry point for browser traffic and console commands. Both load the same application. Put HTTP input handling near controllers, application logic in an ordinary service, and schema changes in migrations.',
        'Find the directory and entry point for each responsibility in a new report export.',
        "public/index.php: checks export permissions and queries reports\napp/Http/Controllers/ExportController.php: builds the HTTP download\nroutes/console.php: duplicates the export query\napp/Models/Report.php: runs CREATE TABLE when loaded",
        ['Identify the framework entry file and the relevant route definitions.', 'Choose one service to own export selection and give HTTP and console their own caller boundaries.', 'Locate the schema definition in a migration and test both entry points.'],
        'The entry file can continue booting Laravel without report-specific rules. HTTP and console use the same export service, and table creation happens through migrations.',
        'The fact that a use case is triggered by a controller does not require all of its logic to live in the HTTP layer.',
        'Keep public/index.php as the front controller and declare URLs in the appropriate route file. Validate and authorize at the controller or command boundary. Call a shared service under app and put table changes under database/migrations.',
        ['Exercise a web route and an Artisan command with the same export fixture and compare the selected report IDs.', 'Run migration from an empty database and then boot both entry points without application code performing ad hoc DDL.'],
        ['Laravel directory structure' => $structure, 'Laravel request lifecycle' => $lifecycle],
        "Billing supports an HTTP POST and a CLI command for recalculating an account’s total. The app introduces a missing period column, and the developer has put the write and DDL in public/index.php.",
        [
            ['Where should the team place the new period-column change?', 'A migration under database/migrations.', 'The schema can then be versioned and applied separately.', 'In public/index.php before loading Laravel.', 'This ties DDL to every matching HTTP start and omits console startup.', 'In a Blade template for the billing screen.', 'Views do not own database schema.'],
            ['What should public/index.php be responsible for in this design?', 'Starting the Laravel HTTP application and handing it the request.', 'It is an entry point shared by the application’s HTTP features.', 'Making billing policy decisions before boot.', 'Those decisions need the application and the user context.', 'Implementing the CLI command arguments.', 'The Artisan entry point handles that caller.'],
            ['What should both billing entry points have in common?', 'The same application service for the recalculation.', 'It centralizes the business rule while boundaries handle caller details.', 'An HTTP Request instance even from a scheduled command.', 'The console action should not have to create a browser request.', 'A copy of the SQL statement in both places.', 'Duplicated rules can drift.'],
            ['Where should browser response formatting live?', 'In the HTTP controller or an HTTP response adapter.', 'The shared service can return the domain result.', 'In the migration that adds period.', 'Migrations manage schema rather than responses.', 'In the application’s console argument parser.', 'It serves a different entry point.'],
        ],
        ['Sketch the files you would touch and each responsibility for the billing change.', 'Add a migration for the period column. Declare a route and use a controller for HTTP authorization, validation, and response mapping. Implement or register the console command separately. Call the same billing service under app from both callers.'],
        ['What small integration test shows that the structural change worked?', 'Build a fresh schema from migrations and run the HTTP route and console command with equivalent fixtures. Check the same total lands in durable storage and each caller gets its intended output.'],
        label: 'Place a feature in the Laravel application structure',
    ),
    'laravel-architecture:providers' => $review(
        'Providers help bootstrap the Laravel application. Their register phase declares what the container can resolve. Their boot phase is for setup that needs services already registered by other providers.',
        'Fix provider initialization that starts a registry before another provider registers its dependency.',
        <<<'PHP'
final class ExportServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->make(AuditRegistry::class)->add('export');
    }
}
// A later registered AuditServiceProvider binds the AuditRegistry interface.
PHP,
        ['Trace what the first provider attempts while bindings are still being registered.', 'Move setup that needs the registry to boot.', 'Run a clean application boot and prove the extension exists for HTTP and console.'],
        'The audit registry is resolved after providers register their bindings, and the export is attached once for the application instance.',
        'Binding a service and eagerly resolving it are different behaviors at bootstrap time.',
        'Register binding definitions in register. In boot, receive or resolve the registered AuditRegistry and add the export integration. List application providers in the configured bootstrap provider list.',
        ['Start the application with both providers enabled and verify the registry contains the expected extension.', 'Exercise a framework feature or console command that uses the extension after boot.'],
        ['Laravel service providers' => $providers, 'Laravel request lifecycle' => $lifecycle],
        "AnalyticsProvider resolves Metrics during register() to add a collector. MetricsProvider binds the Metrics interface in its own register(). Changing provider sequence causes startup errors before an HTTP route executes.",
        [
            ['Where should AnalyticsProvider add a collector that needs Metrics?', 'In boot(), after service registration.', 'Bindings from other providers are available in the boot phase.', 'In register() before MetricsProvider runs.', 'The interface may still be unresolved.', 'Only in the first controller serving a page.', 'Console and subsequent boot behavior would differ.'],
            ['Where should MetricsProvider define the interface binding?', 'In register().', 'The binding can be declared before initialization that uses it.', 'In an unrelated middleware run after boot.', 'Consumers may resolve Metrics before the middleware runs.', 'In the HTML response formatter.', 'Response formatting does not establish dependencies.'],
            ['What does a provider’s lazy binding closure contribute?', 'It can delay constructing the implementation until the service is resolved.', 'Registration can declare the dependency without eagerly using it.', 'It guarantees provider registration order never matters in any code.', 'Eager work may still depend on registration timing.', 'It triggers controller actions automatically after boot.', 'It defines how to construct the requested service.'],
            ['Which check would demonstrate the collector is attached at the right lifecycle boundary?', 'Boot the application and resolve Metrics, then verify the collector is active before running an entry point.', 'It exercises actual registration and boot phases.', 'Search for the collector name in a source file.', 'Its presence does not establish that registration ran.', 'Check that a static response returns 200.', 'The response may never use Metrics.'],
        ],
        ['Lay out the corrected provider methods and explain their sequence.', 'MetricsProvider::register declares the binding. AnalyticsProvider::register remains limited to adding any required bindings. AnalyticsProvider::boot attaches the collector using the available Metrics dependency.'],
        ['Describe an application test that fails when the initialization remains in register.', 'Load AnalyticsProvider before the Metrics binding provider in a fixture. Boot the application and expect initialization to succeed once attachment moves to boot, then verify the registered collector actually receives a test metric.'],
        label: 'Separate service registration from provider boot',
    ),
];
