<?php

$lab = require __DIR__.'/support/design-lab.php';
$local = ['exercise' => [
    'kind' => 'fixture', 'fileName' => 'exercise.php',
    'requirements' => 'Save the download in a Laravel 12 project root with Composer dependencies installed. Use PHP 8.3 or later.',
    'runCommand' => 'php exercise.php',
]];
$lifecycle = ['Laravel request lifecycle' => 'https://laravel.com/docs/12.x/lifecycle'];
$container = ['Laravel service container and binding lifetimes' => 'https://laravel.com/docs/12.x/container'];

return [
    '3-0' => $lab(
        'Middleware wraps the operation it protects. A request travels into the handler through the middleware, and its response travels back through those same layers.',
        'Run the request through both middleware layers and verify their order around the handler.',
        ['The handler returns the current request path. It records when it ran.', 'The direct call bypasses both layers, so neither response step runs.', 'Send the request through the Laravel pipeline. The first listed layer starts first and finishes last.'],
        'The repaired trace is outer in, inner in, handler, inner out, outer out.', 'Compare calling the destination directly with passing it to Pipeline::then.',
        <<<'PHP'
require __DIR__.'/vendor/autoload.php';

use Illuminate\Container\Container;
use Illuminate\Http\Request;
use Illuminate\Pipeline\Pipeline;

function traceRequest(Request $request): array
{
    $events = [];
    $layer = static function (string $name) use (&$events): Closure {
        return static function (Request $request, Closure $next) use ($name, &$events): string {
            $events[] = "{$name} in";
            $response = $next($request);
            $events[] = "{$name} out";
            return $response;
        };
    };
    $destination = static function (Request $request) use (&$events): string {
        $events[] = 'handler';
        return $request->path();
    };
    $response = $destination($request);
    return [$response, $events];
}
echo json_encode(traceRequest(Request::create('/orders')), JSON_THROW_ON_ERROR), PHP_EOL;
PHP,
        '$destination($request)', '(new Pipeline(new Container()))->send($request)->through([$layer("outer"), $layer("inner")])->then($destination)',
        ['Nested order' => 'traceRequest(Request::create("/orders"))[1] === ["outer in", "inner in", "handler", "inner out", "outer out"]', 'Response retained' => 'traceRequest(Request::create("/orders"))[0] === "orders"', 'Another request preserved' => 'traceRequest(Request::create("/reports"))[0] === "reports"', 'Trace scoped to request' => 'count(traceRequest(Request::create("/reports"))[1]) === 5'],
        $lifecycle,
        'Audit middleware wraps Timing middleware, which wraps an Orders handler. Each middleware logs before and after calling next.',
        [
            ['Which operation receives the request after Audit calls next?', 'Timing middleware', 'The pipeline advances to the next layer.', 'The response serializer', 'The inner handler has not produced a response yet.', 'Audit again', 'Calling next advances the chain.'],
            ['Which step runs last after the handler returns?', 'Audit’s after step', 'The first middleware is the outermost wrapper.', 'Timing’s before step', 'It already ran on the way in.', 'The handler', 'Both layers resume after the handler.'],
            ['How should a test prove a middleware layer ran?', 'Assert an observable header or recorded event', 'A successful handler response alone does not prove the layer ran.', 'Assert only that the URL exists', 'Routing can work without that middleware.', 'Assert the class file is present', 'Loading a class is different from using it.'],
            ['Audit stops before calling next. How many handler invocations should the trace contain?', 'Zero', 'An early response short-circuits the rest of the pipeline.', 'One', 'The pipeline only invokes the destination if reached.', 'Two', 'There is no second invocation.'],
        ],
        ['Explain where to record total request time versus handler-only time.', 'Measure total request time around next in an outer middleware. Measure handler-only time in the handler or an innermost wrapper. Label the metrics so their scopes are clear.'],
        ['Write a trace assertion for the successful request.', 'Assert one handler event and compare the exact event order: Audit before, Timing before, handler, Timing after, Audit after.'],
    ) + $local,
    '3-1' => $lab(
        'A container can construct concrete classes from their constructor signatures. An interface still needs a binding that tells the container which implementation to use.',
        'Resolve a report service through its ReportSource contract.',
        ['Resolving the controller leads to its ReportService dependency.', 'The container reaches ReportSource, which has no concrete constructor.', 'Bind ReportSource to an adapter. Prove the wiring by swapping in a second adapter and resolving through the same entry point.'],
        'Starter reports an unbound source; fixed returns the memory report.', 'Register the contract to implementation binding before calling make.',
        <<<'PHP'
require __DIR__.'/vendor/autoload.php';

use Illuminate\Container\Container;
use Illuminate\Contracts\Container\BindingResolutionException;

interface ReportSource { public function count(): int; }
final class MemorySource implements ReportSource { public function count(): int { return 4; } }
final class EmptySource implements ReportSource { public function count(): int { return 0; } }
final class ReportService {
    public function __construct(private ReportSource $source) {}
    public function total(): int { return $this->source->count(); }
}
function createContainer(): Container
{
    return new Container();
}
function report(Container $container): int|string
{
    try { return $container->make(ReportService::class)->total(); }
    catch (BindingResolutionException) { return 'unbound source'; }
}
$container = createContainer();
echo report($container), PHP_EOL;
PHP,
        'return new Container();', '$container = new Container(); $container->bind(ReportSource::class, MemorySource::class); return $container;',
        ['Bound source resolves' => 'report($container) === 4', 'Fresh container has same binding' => 'report(createContainer()) === 4', 'Clean container fails clearly' => 'report(new Container()) === "unbound source"', 'Alternate implementation participates' => '(static function (): bool { $c = createContainer(); $c->bind(ReportSource::class, EmptySource::class); return report($c) === 0; })()'],
        $container,
        'final class ExportController { public function __construct(private ExportStorage $storage) {} } // ExportStorage is an interface',
        [
            ['What does the container need when it reaches ExportStorage?', 'A binding to a concrete implementation or factory', 'The PHP interface cannot be constructed by reflection.', 'Only a public interface name', 'Knowing the name does not identify an adapter.', 'An existing controller object in the route', 'A bound dependency can be resolved when needed.'],
            ['Where should the application register the binding?', 'At application composition, such as a service provider', 'The consumer can remain focused on export behavior.', 'In the constructor of every consumer', 'This scatters wiring details and makes overrides difficult.', 'Inside the interface method body', 'Interface methods do not define an implementation.'],
            ['How would a unit test avoid writing to disk?', 'Inject a fake implementing ExportStorage', 'The fake satisfies the contract and keeps side effects under test control.', 'Make every write to the real storage provider', 'That turns the test into an infrastructure dependency.', 'Remove the constructor requirement', 'The export still needs an observable destination.'],
            ['Without a binding, what happens while resolving this controller?', 'Dependency resolution fails', 'The container cannot instantiate ExportStorage.', 'The controller receives null automatically', 'The declaration requires a non-null interface.', 'The filesystem adapter is discovered automatically', 'There is no selection rule in the shown code.'],
        ],
        ['Design the binding so a local implementation and a production implementation can be exchanged.', 'Keep ExportStorage in the constructor. Register the concrete adapter or factory in a provider for each environment. Let tests override the binding before resolving the controller.'],
        ['What two tests distinguish broken wiring from a broken service?', 'Resolve the controller using the real configured binding in a wiring test. Test its export behavior separately with an injected fake that records the intended write.'],
    ) + $local,
    '3-2' => $lab(
        'Authentication tells the application who is making a request. Authorization decides whether that authenticated person may perform this operation on this resource.',
        'Require both a signed-in principal and a policy decision, with middleware forwarding the resulting response code.',
        ['The guard rejects anonymous requests before the handler.', 'The starter returns success for a signed-in principal even when the exercise marks permission as denied.', 'Enforce the per-resource decision before invoking business logic. Unit-test denied and allowed outcomes independently.'],
        'Starter reports 200 for a signed-in denied request; fixed reports 403.', 'Keep the authentication outcome distinct, then require the policy to pass.',
        <<<'PHP'
require __DIR__.'/vendor/autoload.php';

use Illuminate\Container\Container;
use Illuminate\Pipeline\Pipeline;

function responseStatus(?int $principal, bool $allowed): int
{
    $authenticate = static fn (array $request, Closure $next): int => $request['user'] === null ? 401 : $next($request);
    $authorize = static fn (array $request, Closure $next): int => $next($request);
    return (new Pipeline(new Container()))
        ->send(['user' => $principal, 'allowed' => $allowed])
        ->through([$authenticate, $authorize])
        ->then(static fn (array $request): int => 200);
}
echo responseStatus(7, false), PHP_EOL;
PHP,
        'static fn (array $request, Closure $next): int => $next($request)', 'static fn (array $request, Closure $next): int => $request["allowed"] ? $next($request) : 403',
        ['Anonymous response is 401' => 'responseStatus(null, false) === 401', 'Denied response is 403' => 'responseStatus(7, false) === 403', 'Allowed response succeeds' => 'responseStatus(7, true) === 200', 'Permission cannot replace authentication' => 'responseStatus(null, true) === 401'],
        ['Laravel authorization' => 'https://laravel.com/docs/12.x/authorization', 'Laravel middleware' => 'https://laravel.com/docs/12.x/middleware'],
        'GET /reports/{report} → authenticate → evaluate report policy → render report',
        [
            ['What is the purpose of the report policy?', 'Decide whether the principal may read this report', 'The identity is known, but resource permission is a separate decision.', 'Identify the request file format', 'That belongs to request parsing.', 'Build a successful response automatically', 'A decision does not replace rendering.'],
            ['What should happen when the authenticated principal is denied?', 'End the path before the render action', 'Denied requests must not run the protected operation.', 'Run the action and remove the result later', 'The action might already have caused side effects.', 'Return the report with a warning', 'The policy outcome forbids the operation.'],
            ['What extra assertion is useful for a denied write?', 'The authoritative state remains unchanged', 'The response code alone does not verify the operation was prevented.', 'The request ran faster than normal', 'Timing does not prove that no write happened.', 'The controller class exists', 'That is independent of denial behavior.'],
            ['With no principal, what response does this API convention use?', '401', 'The request lacks authentication.', '403', 'The stated convention reserves it for a policy denial after authentication.', '200', 'The protected operation is not reached.'],
        ],
        ['Place the identity and resource permission checks in the request flow.', 'Authenticate first to establish the principal. Evaluate the resource policy before any protected operation. Let the action operate only on authorized requests.'],
        ['Name the minimum integration test identities for one report.', 'Check an unauthenticated request, a signed-in principal without permission, and an authorized principal. Verify the declared responses and that only the last reaches the protected operation.'],
    ) + $local,
    '3-3' => $lab(
        'Treat environment values as inputs to configuration. Application services should read the resolved configuration so a deployment that caches it behaves like an uncached deployment.',
        'Use the configured cutoff even when the runtime environment provides no override.',
        ['The repository contains the already-resolved configuration.', 'The starter consults the runtime environment snapshot, which is empty in this exercise.', 'Read from the configuration repository. Test a custom configured value and the default for a genuinely absent setting.'],
        'Starter prints 0. Fixed prints 17.', 'Read the resolved key through Repository::get.',
        <<<'PHP'
require __DIR__.'/vendor/autoload.php';

use Illuminate\Config\Repository;

function cutoff(Repository $config, array $runtimeEnv): int
{
    return (int) ($runtimeEnv['SHIPPING_CUTOFF'] ?? 0);
}
$config = new Repository(['shipping' => ['cutoff' => 17]]);
echo cutoff($config, []), PHP_EOL;
PHP,
        '($runtimeEnv[\'SHIPPING_CUTOFF\'] ?? 0)', '$config->get("shipping.cutoff", 16)',
        ['Cached value used' => 'cutoff($config, []) === 17', 'Runtime input does not shadow resolved value' => 'cutoff($config, ["SHIPPING_CUTOFF" => 5]) === 17', 'Missing configuration uses 16' => 'cutoff(new Repository(), []) === 16', 'Different config can set noon' => 'cutoff(new Repository(["shipping" => ["cutoff" => 12]]), []) === 12'],
        ['Laravel configuration caching' => 'https://laravel.com/docs/12.x/configuration#configuration-caching'],
        'A service reads env("RECEIPT_REGION", "default") directly. config("receipts.region") has already resolved "eu".',
        [
            ['Which value should the service use?', 'The resolved receipts.region configuration', 'That is the application contract in both cached and uncached mode.', 'Any default found in service code first', 'A hard-coded default can hide a valid configured value.', 'A parsed .env file opened on each request', 'Configuration is resolved at the application boundary.'],
            ['Where belongs the env call used for this setting?', 'In a Laravel configuration file', 'The config value can then be cached consistently.', 'Inside every controller method', 'That can vary between cached and uncached modes.', 'In a response serializer', 'Representation code should not resolve deployment settings.'],
            ['What should an environment-change rollout verify?', 'The runtime config cache was rebuilt and a new request sees the intended value', 'Changing the input file alone may leave older resolved configuration in use.', 'The old cache file is still present unchanged', 'That is evidence the new input may not be reflected.', 'Only an unrelated health route returns 200', 'Health may not exercise this setting.'],
            ['The refactored service reads receipts.region. What value does it receive in the supplied scenario?', 'eu', 'That is the active resolved setting.', 'default', 'The service now reads the configured value.', 'Both defaults and overrides simultaneously', 'The lookup returns one value for the key.'],
        ],
        ['Describe how to wire an environment-defined receipt region without runtime .env reads in services.', 'Resolve the environment variable in the receipts configuration file. Read the configuration value in the service. During deployment rebuild the configuration cache and restart long-lived processes as required.'],
        ['What test distinguishes correct configuration wiring from an accidental env read?', 'Give the configuration repository a region different from both the default and the environment value. Assert the service uses the configured region. Smoke-test a cached deployment with the same expectation.'],
    ) + $local,
    '3-4' => $lab(
        'A Laravel facade provides a static-looking name for an object resolved through the container. Constructor injection exposes a service’s dependency at the place where the service is wired.',
        'Make the formatter supplied to the report service control its output.',
        ['The app container binds the headline facade to an uppercase formatter.', 'render also receives a formatter, but its static facade call ignores that argument.', 'Call the injected formatter in this service. The facade can still be used where its global container wiring is intentional.'],
        'Starter: NOTE. Fixed: [note].', 'Follow the two distinct formatter references and use the one supplied by the caller.',
        <<<'PHP'
require __DIR__.'/vendor/autoload.php';

use Illuminate\Container\Container;
use Illuminate\Support\Facades\Facade;

interface Formatter { public function format(string $input): string; }
final class Caps implements Formatter { public function format(string $input): string { return strtoupper($input); } }
final class Brackets implements Formatter { public function format(string $input): string { return '['.$input.']'; } }
final class Headline extends Facade { protected static function getFacadeAccessor(): string { return 'formatter'; } }
$container = new Container();
$container->instance('formatter', new Caps());
Headline::setFacadeApplication($container);
function render(Formatter $formatter, string $input): string
{
    return Headline::format($input);
}
echo render(new Brackets(), 'note'), PHP_EOL;
PHP,
        'Headline::format($input)', '$formatter->format($input)',
        ['Injected brackets are used' => 'render(new Brackets(), "note") === "[note]"', 'Injected caps still work' => 'render(new Caps(), "note") === "NOTE"', 'Empty value remains format-specific' => 'render(new Brackets(), "") === "[]"', 'Facade still resolves its own binding' => 'Headline::format("note") === "NOTE"'],
        ['Laravel facades and dependency injection' => 'https://laravel.com/docs/12.x/facades'],
        'public function run(Notifier $notifier): void { Alerts::send("Ready"); }',
        [
            ['Which dependency does the body actually use?', 'The object behind the Alerts facade', 'The injected parameter is ignored.', 'The notifier argument', 'No method is called on that variable.', 'No dependency at all', 'A static-looking facade still forwards to a service.'],
            ['What makes the notifier explicit in this service?', 'Call $notifier->send with the message', 'This uses the dependency the caller can see and supply.', 'Make Alerts private', 'That does not change which object gets called.', 'Delete the constructor type but keep Alerts', 'The dependency becomes less visible.'],
            ['When is a facade call testable?', 'When the framework test controls the facade binding', 'Laravel can replace the underlying object when the facade is resolved.', 'Only by contacting the external service', 'The framework can supply a test implementation.', 'Only if every method is a pure function', 'The facade may proxy an effectful mock.'],
            ['A caller injects a recorder but leaves the facade unchanged. Which records the shown call?', 'The facade-backed notifier', 'The implementation sends through Alerts.', 'The injected recorder', 'The argument is never used.', 'Both at the same time', 'There is only one call site.'],
        ],
        ['Refactor a class that calls several unrelated facades from one workflow.', 'Identify the actual operations the class needs and inject those contracts. Keep framework wiring outside the workflow. A test can then record calls without changing unrelated global bindings.'],
        ['How would you detect accidentally keeping a facade call during the refactor?', 'Supply an injected recorder and configure a different facade-backed recorder. Assert the injected recorder gets the intended message and the facade recorder receives none for this workflow.'],
    ) + $local,
    '3-5' => $lab(
        'Long-lived workers handle more than one lifecycle in the same process. Mutable request-specific state stored in a singleton can retain a value from earlier work.',
        'Give each worker lifecycle a fresh context while keeping one instance within that lifecycle.',
        ['The first job stores a reference in a context object.', 'The simulated lifecycle boundary clears the container’s scoped instances.', 'A singleton survives that boundary. Change the binding to scoped and verify the next job gets a fresh context.'],
        'Starter prints first-job for the second lifecycle. Fixed prints empty.', 'Change the lifetime of the context binding rather than clearing individual fields.',
        <<<'PHP'
require __DIR__.'/vendor/autoload.php';

use Illuminate\Container\Container;

final class JobContext { public ?string $reference = null; }
function worker(): Container
{
    $container = new Container();
    $container->singleton(JobContext::class);
    return $container;
}
$container = worker();
$first = $container->make(JobContext::class);
$first->reference = 'first-job';
$sameInFirst = $first === $container->make(JobContext::class);
$container->forgetScopedInstances();
$second = $container->make(JobContext::class);
echo $second->reference ?? 'empty', PHP_EOL;
PHP,
        '->singleton(JobContext::class)', '->scoped(JobContext::class)',
        ['Reused inside first lifecycle' => '$sameInFirst', 'New instance in second lifecycle' => '$first !== $second', 'Second lifecycle starts empty' => '$second->reference === null', 'Reused inside second lifecycle' => '$second === $container->make(JobContext::class)'],
        $container,
        '$container->singleton(ImportContext::class); // each queued import assigns its own batch metadata',
        [
            ['What can persist when the process handles the next job?', 'Mutable fields belonging to the earlier job', 'A singleton is shared for the container lifetime unless explicitly replaced.', 'Only the class name', 'The object instance itself is retained.', 'Nothing because each job implies a new process', 'The stated worker is intentionally long-lived.'],
            ['Which lifetime fits a container-managed per-job context?', 'Scoped', 'It shares within a lifecycle and is cleared when the framework starts a new one.', 'Singleton for every job', 'That shares across lifecycles.', 'Global static property', 'That also persists with the process.'],
            ['What else can cause stale context even after fixing the binding?', 'A long-lived service captures a scoped object and retains it', 'Clearing the scoped binding does not replace other references to the old object.', 'Resolving the scoped dependency inside each job', 'That uses the current lifecycle’s binding.', 'Using an immutable batch ID scalar within one job only', 'Local immutable input is not retained by that example.'],
            ['How many context instances should two independently scoped jobs receive?', 'Two', 'The second lifecycle receives a fresh context.', 'One shared instance', 'That is the singleton behavior being corrected.', 'One per method call inside each job', 'Scoped resolution can reuse the instance within the same job.'],
        ],
        ['Move per-job state out of a long-lived importer.', 'Pass the batch metadata explicitly or resolve a scoped context within each job. Keep the importer stateless with respect to job metadata and avoid capturing scoped instances in its singleton constructor.'],
        ['Describe a worker-level regression test.', 'Run two jobs on the same worker. Give the first distinctive metadata and omit it in the second. Verify the second observes its own default, and assert that the first job’s metadata is absent from its output.'],
    ) + $local,
];
