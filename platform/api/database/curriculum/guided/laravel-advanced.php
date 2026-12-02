<?php

$lab = require __DIR__.'/support/design-lab.php';
$review = require __DIR__.'/support/artifact-exercise.php';

return [
    '24-0' => $lab(
        'Use a custom rule when a domain validation condition deserves one name and reusable implementation. Keep basic shape checks in the request and use existing validated data for cross-field comparisons. Report failure on the field the user can correct.',
        'Apply a one-day minimum gap to a request date range without rejecting the exact minimum.',
        ['Run same-day, exactly one day, and reversed ranges.', 'Apply the policy using the already validated UTC dates.', 'Verify valid ranges remain valid whether the gap is one day or longer.'],
        'The starter allows same-day input. The fix rejects it and still allows an exact one-day interval.',
        'Work with the earliest allowed date, which is one day after the start.',
        <<<'PHP'
function validEnd(DateTimeImmutable $start, DateTimeImmutable $end): bool
{
    return $end >= $start;
}
$start = new DateTimeImmutable('2025-03-10T00:00:00Z');
$same = validEnd($start, $start);
$minimum = validEnd($start, $start->modify('+1 day'));
$later = validEnd($start, $start->modify('+3 days'));
$reversed = validEnd($start, $start->modify('-1 day'));
echo json_encode([$same, $minimum, $later, $reversed]), PHP_EOL;
PHP,
        'return $end >= $start;',
        "return \$end >= \$start->modify('+1 day');",
        ['Same day rejected' => '!$same', 'Minimum valid gap accepted' => '$minimum', 'Longer valid range accepted' => '$later', 'Reversed range rejected' => '!$reversed'],
        ['Laravel custom validation rules' => 'https://laravel.com/docs/12.x/validation#custom-validation-rules'],
        'Two booking forms share a policy requiring departure at least 48 hours after arrival. Input dates might be absent, malformed, or valid timestamps.',
        [
            ['Which responsibility belongs in a named reusable rule or policy?', 'Compare normalized arrival and departure against the minimum interval', 'This is the shared business condition.', 'Attach backend routes to form buttons', 'Routing is unrelated to the interval.', 'Persist the booking when the rule passes', 'Validation does not own the write.'],
            ['How should malformed timestamps be handled?', 'Validate shape before making an interval comparison', 'The domain comparison assumes defined instants.', 'Treat them all as midnight', 'That invents dates the requester did not supply.', 'Let the comparison emit an unrelated error', 'The caller needs a useful field-level failure.'],
            ['Where should actionable interval feedback appear?', 'On the departure field that must satisfy the interval', 'It tells the caller what to adjust.', 'Only in a server log', 'The caller would lack feedback.', 'On an unrelated form field', 'That points to the wrong input.'],
            ['Which input detects accidental strict inequality at the minimum?', 'Exactly 48 hours apart', 'It should pass an “at least” condition.', 'A 72-hour interval', 'Both comparisons can accept it.', 'An interval of zero', 'Both comparisons reject it.'],
        ],
        ['Show how to apply the same rule in both booking forms.', 'Validate and normalize timestamps, then invoke one shared interval rule and give departure-specific feedback if it fails. Keep persistence and authorization at their own boundaries.'],
        ['Design a boundary-focused test set.', 'Check exactly 48 hours, one unit under, a longer interval, and malformed arrival or departure input. Verify a failed request reports the relevant field.'],
    ),
    '24-1' => $review(
        'A package adds dependency risk and ongoing upgrade work. Evaluate whether it solves the needed problem, whether it fits the application’s runtime and license needs, and whether the application can replace it later.',
        'Review two CSV packages for a large supported export job.',
        "Requirement: stream 500,000 records within a 128 MiB process.\nPackage A is popular, returns a full array, and targets an older Laravel major.\nPackage B exposes a streaming iterator and supports the current runtime. Its transitive dependencies and license still need review.",
        ['Use the workload requirement before comparing popularity.', 'Define compatibility, maintenance, supply-chain, and memory evidence to collect.', 'Design a narrow wrapper so a future replacement does not touch the public API.'],
        'Package B merits a bounded compatibility and memory trial. Selection still depends on measured workload behavior, license, and dependency review.',
        'Treat package popularity as one signal. The 128 MiB constraint is explicit.',
        'Test a representative export, check supported versions and project maintenance, inspect direct and transitive dependencies and advisories, and keep package-specific details behind the application boundary.',
        ['Run a representative large export with a memory measurement and verify row correctness.', 'Inspect the locked dependency graph and run Composer audit.', 'Review license compatibility and test upgrading the wrapper against a future supported release.'],
        ['Composer audit command' => 'https://getcomposer.org/doc/03-cli.md#audit', 'Composer schema and license' => 'https://getcomposer.org/doc/04-schema.md#license'],
        'A PDF feature needs deterministic output and must run within the service’s version constraints. One package has many downloads but no compatible version. Another is compatible with a smaller ecosystem and has not yet been tested.',
        [
            ['Which evaluation should happen before popularity decides?', 'Prove runtime compatibility and verify the relevant document workflow', 'The package must meet functional and operational constraints.', 'Install whichever has the most downloads', 'Popularity does not establish compatibility.', 'Choose only by package name length', 'Naming gives no feasibility evidence.'],
            ['Which Composer evidence helps evaluate known dependency advisories?', 'Audit against the locked package graph', 'It checks published advisory information for installed versions.', 'Only open the homepage', 'A homepage does not show the version-specific graph.', 'Run a formatter', 'Formatting does not report advisories.'],
            ['How can the application control replacement cost?', 'Put package-specific types and behavior behind a narrow interface', 'Callers depend on an application-owned contract.', 'Return internal package objects from the public API', 'This exposes the dependency to consumers.', 'Use package globals in unrelated modules', 'This spreads coupling.'],
            ['What is a meaningful acceptance test?', 'Render representative inputs and compare the expected content and resource behavior', 'It verifies the workload under the intended runtime.', 'Check only that composer install exits zero', 'Installation does not validate the rendering workflow.', 'Count classes in the dependency', 'Class count does not establish output quality.'],
        ],
        ['Explain a go/no-go decision for the compatible PDF library.', 'Check version fit, license, security, maintenance, and transitive impact. Run an isolated realistic proof against output and resource requirements and keep the application contract separate.'],
        ['How would you prove replacement would be manageable?', 'Create an application-owned interface, run the same contract against the package implementation and a test double, and check that responses never depend on package-specific objects.'],
        label: 'Evaluate a package against a real workload',
    ),
    '24-2' => $review(
        'A search index is usually a derived view. The database remains authoritative. Queued updates can lag behind current writes, so design catch-up, delete propagation, and safe index rebuilding.',
        'Diagnose product search returning an outdated title after the DB update succeeds.',
        "14:00 product 19 title becomes Cotton Tote in the SQL database.\n14:02 search still returns Canvas Tote.\nQueue shows an indexing backlog.\nProduct deletion must remove visibility even when index updates lag.",
        ['Compare authoritative state and index state using the same product identity.', 'Define how indexing retries and deletes are handled.', 'Decide which visibility guarantees require checking current state before showing a result.'],
        'Index lag explains the stale search result. Reconciliation and read-side policy handle catch-up and visibility requirements.',
        'An index entry can be useful for ranking even when its state is not the current authority.',
        'Make indexing a retriable derived update, handle deletions or tombstones, and observe index lag. Where visibility requirements demand, recheck authoritative visibility before returning from search.',
        ['Pause indexing in staging and update a title.', 'Resume the worker and verify search catches up.', 'Delete or hide an item and assert the specified visibility rule while the index still has the older entry.'],
        ['Laravel Scout indexing and search' => 'https://laravel.com/docs/12.x/scout'],
        'A search index is rebuilt in the background. During rebuild, customers update product titles and delist products. Old and new indexes are available separately.',
        [
            ['What must happen before switching to the rebuilt index?', 'Confirm catch-up on intervening writes and verify expected results', 'A bulk scan can miss newer changes if they are not replayed.', 'Drop the existing index then begin the rebuild', 'This can interrupt all reads.', 'Disable all product updates indefinitely', 'The stated design permits concurrent writes.'],
            ['Which source determines current delisting?', 'The authoritative product record or canonical visibility rule', 'Index lag may expose older state without a check.', 'The oldest cached search result', 'It can reflect a prior catalog state.', 'The count of index aliases', 'Alias count does not determine business visibility.'],
            ['What makes replay safer?', 'Idempotent updates keyed by stable product identity with version ordering where needed', 'Retry and out-of-order events should not restore stale values.', 'Assign a new index identity for every retry', 'That can create duplicates.', 'Suppress delete events until the next full rebuild', 'That can keep obsolete entries visible.'],
            ['Which metric directly shows the index is falling behind?', 'Age of the latest unprocessed update and end-to-end indexing lag', 'It measures freshness between systems.', 'Only the SQL table’s record count', 'Counts can match despite stale fields.', 'Only in-memory cache size', 'It does not capture indexing progress.'],
        ],
        ['Plan a rebuild that does not lose writes during the switch.', 'Build a replacement index from authoritative data, capture or replay changes during the build, verify freshness and visibility, then switch reads using the engine’s controlled mechanism. Retain a compatible rollback path.'],
        ['Give a regression test for deletion during backlog.', 'Pause index updates, delist a product, and exercise search while its index entry remains. Assert the intended visibility policy, then resume and verify the index catches up.'],
        label: 'Diagnose search indexing lag',
    ),
    '24-3' => $review(
        'HTTP resilience uses bounded timeouts, explicit retry conditions, and a cap on total work. Laravel’s HTTP client lets you control connection and response timing and which failures warrant retry. A mutation can need a stable idempotency key before retry is safe.',
        'Design a retry policy for a shipping quote read and a parcel creation mutation.',
        "Quote read: transient network failures allowed to retry.\nParcel creation: provider supports a stable idempotency key.\nBoth must finish within 700 ms.\nValidation 422 is permanent for the same unmodified payload.",
        ['Define separate decisions for connection failure, 422, and ambiguous mutation timeout.', 'Set a bounded policy using the available overall deadline, backoff, and a retry cap.', 'Use a recording fake to observe retry count, identities, and final response.'],
        'Permanent validation errors return without retry. Eligible retries fit the deadline. Repeated parcel creation attempts use the same logical key.',
        'The endpoint’s action and provider outcome both affect retry safety.',
        'Use short bounded connection and response settings, retry only explicitly eligible results, and recalculate remaining deadline. Require idempotency support or reconciliation for ambiguous writes.',
        ['Inject a transient quote failure followed by success.', 'Inject 422 and assert one attempt.', 'Simulate ambiguous parcel acceptance and assert subsequent attempts use the original key.'],
        ['Laravel HTTP client timeout and retry' => 'https://laravel.com/docs/12.x/http-client#timeout'],
        'A provider call reads return eligibility, and a separate call creates the return. All failures are currently retried three times. One bad request gets four 422 results. One write timeout might already have created a return.',
        [
            ['Which result should bypass identical retries?', 'A permanent validation 422 for the same payload', 'The next identical call is not expected to fix invalid data.', 'A transient network error on a read under budget', 'That can be eligible for a bounded retry.', 'A documented temporary unavailability error under policy', 'That may be retryable under the stated conditions.'],
            ['What allows a safe retry of the ambiguous write under provider support?', 'Reuse the logical return’s stable idempotency key', 'The provider can treat attempts as belonging to one operation.', 'Use a different return identifier on every retry', 'That may create several returns.', 'Ignore the initial operation result entirely', 'The first operation might have succeeded.'],
            ['What does a retry count cap fail to bound on its own?', 'Total elapsed time from call duration and backoff', 'A few attempts can still exceed the full deadline.', 'The number of attempts', 'The cap constrains attempts directly.', 'The meaning of HTTP response headers', 'The cap does not redefine HTTP semantics.'],
            ['Which test verifies the retry classifier?', 'Fake permanent 422 and check exactly one request, then fake an eligible transient error', 'This exercises both sides of the eligibility decision.', 'Change the provider URL and never run the test', 'That provides no runtime evidence.', 'Assert only the UI shows a spinner', 'The spinner does not show retry decisions.'],
        ],
        ['Define the policy for provider reads and ambiguous writes.', 'Allow selected transient read retries within the deadline. For mutations, use the supported stable identity or reconcile before retries. Return permanent failures directly.'],
        ['Name the evidence you would capture from a fake integration.', 'Capture each attempt’s elapsed budget, request and outcome, and stable identity where applicable. Verify the permanent case stops and the deadline prevents further attempts.'],
        label: 'Choose retries from failure and operation type',
    ),
    '24-4' => $lab(
        'Middleware wraps a request handler. On the way in, earlier middleware supplies context or enforces conditions for later steps. On the way out, control returns back through that nesting. Document ordering dependencies in tests.',
        'Resolve the current workspace before applying its rate limit.',
        ['Run the starter and inspect which key the limiter sees.', 'Arrange the middleware composition so workspace resolution runs before quota evaluation.', 'Verify different workspaces stay independent and the response unwinds in reverse order.'],
        'Starter rate-limits both requests under a shared anonymous bucket. The fix uses their separate resolved workspaces.',
        'Read the outer call as the first middleware to run on the way in.',
        <<<'PHP'
function resolveWorkspace(string $name, array &$events, callable $next): string
{
    $events[] = 'workspace:before';
    $result = $next($name);
    $events[] = 'workspace:after';
    return $result;
}
function limit(?string $workspace, array &$events, callable $next): string
{
    $events[] = 'limit:'.($workspace ?? 'anonymous');
    return $next();
}
function handle(string $name, array &$events): string
{
    return limit(null, $events, function () use ($name, &$events) {
        return resolveWorkspace($name, $events, fn () => 'ok');
    });
}
$events = [];
$status = handle('north', $events);
$other = [];
handle('south', $other);
echo implode(', ', $events), PHP_EOL;
PHP,
        <<<'PHP'
return limit(null, $events, function () use ($name, &$events) {
        return resolveWorkspace($name, $events, fn () => 'ok');
    });
PHP,
        <<<'PHP'
return resolveWorkspace($name, $events, function (string $workspace) use (&$events) {
        return limit($workspace, $events, fn () => 'ok');
    });
PHP,
        ['Request reaches the handler' => '$status === "ok"', 'North has its own quota key' => 'in_array("limit:north", $events, true)', 'South has its own quota key' => 'in_array("limit:south", $other, true)', 'Events show inbound order and outward completion' => '$events === ["workspace:before", "limit:north", "workspace:after"]'],
        ['Laravel middleware and priority ordering' => 'https://laravel.com/docs/12.x/middleware'],
        'An organization-scoped API has authentication, organization resolution, and a rate limiter that uses the resolved organization. Logs show every authenticated customer shares the fallback quota.',
        [
            ['Which order satisfies the stated dependencies?', 'Authenticate, resolve authorized organization, then apply its quota', 'The quota needs trusted resolved context.', 'Apply quota with the fallback first, then resolve the organization', 'The first decision would still use the wrong bucket.', 'Resolve authorization after writing the response', 'Context and permission are needed before the action.'],
            ['What signals that a middleware blocks rather than forwards?', 'It returns a response without invoking the next step', 'Later middleware and the handler do not run on that path.', 'It changes its class name', 'Naming does not change control flow.', 'It receives the request as an argument', 'Both blocking and forwarding middleware receive it.'],
            ['When does timing logic around the downstream call see its result?', 'After downstream middleware and the route return', 'The stack unwinds outward.', 'Before downstream begins execution', 'No downstream result exists yet.', 'Only after restarting all workers', 'Response handling is part of each request.'],
            ['Which test detects incorrect scope sharing?', 'Exercise two organizations and assert their quota counters are independent', 'It observes the business consequence of the order.', 'Use only one organization', 'The fallback may appear valid with a single actor.', 'Check the type of the quota configuration field', 'Type alone does not establish middleware resolution order.'],
        ],
        ['Describe the middleware dependency and how to enforce it.', 'Resolve trusted organization context before application of the quota that uses it. Configure framework middleware ordering and exercise the real route with multiple organizations.'],
        ['What regression verifies early rejection?', 'Send a request that fails authentication or organization authorization and assert the handler does not run. Confirm allowed requests reach their correct quota and handler.'],
    ),
    '24-5' => $review(
        'A module owns a business capability and makes a small set of operations available to others. Application interfaces and service container bindings let you use a module without depending on every internal class or table it owns.',
        'Extract an order-to-inventory boundary from a controller that writes both modules’ records.',
        "Orders controller validates checkout and writes order state.\nIt also updates inventory rows directly and knows warehouse table details.\nAnother caller reserves inventory for phone orders.\nBusiness rule: available stock must never go below zero.",
        ['Name the inventory capability and the outcome the order flow needs.', 'Move invariant enforcement into the module owning stock.', 'Define which database and retry guarantees the cross-module operation requires.'],
        'Both callers use the same reservation contract and stock policy. Orders no longer needs inventory schema details.',
        'Ask which module can change its table design without changing the other caller’s business operation.',
        'Expose a typed reservation operation from Inventory. Keep its data and stock consistency internal. Decide explicitly how order and inventory state coordinate on success, failure, and retry.',
        ['Exercise both callers against the same reservation contract.', 'Assert insufficient stock cannot produce persistent availability below zero.', 'Verify order behavior when inventory refuses or times out.'],
        ['Laravel service container' => 'https://laravel.com/docs/12.x/container'],
        'Two modules update dispatch schedules directly in a third module’s tables. The dispatch team needs to change its representation of booked slots without coordinating unrelated controllers.',
        [
            ['Which design gives Dispatch ownership of its invariant?', 'Expose a reservation operation and keep slot storage within Dispatch', 'Callers rely on business behavior instead of table shape.', 'Let each caller duplicate slot availability checks', 'That spreads the policy and can cause inconsistent rules.', 'Expose all table fields as shared globals', 'Changes leak through the entire application.'],
            ['What belongs in the interface result?', 'An explicit reservation success or expected refusal useful to the caller', 'It communicates business outcomes without storage details.', 'The exact set of SQL statements executed', 'Statements expose an implementation detail.', 'A vaguely truthy object with unspecified fields', 'Callers need a reliable contract.'],
            ['Which design choice requires agreement across modules?', 'How failed or uncertain reservations affect the caller’s own change and retry', 'An interface alone does not define consistency across business operations.', 'The casing of internal table column names', 'Internal names can vary if the contract holds.', 'The number of private helpers in Dispatch', 'That is an implementation detail.'],
            ['How do you test that a backing storage refactor is safe for callers?', 'Run the same application-level reservation contract against the changed implementation', 'The old behavior should remain observable through the module boundary.', 'Check the new tables have shorter names', 'The name length says nothing about behavior.', 'Disable integration tests during the refactor', 'That leaves the boundary unverified.'],
        ],
        ['Sketch the caller, public operation, and owning module.', 'The caller submits a typed slot reservation request. Dispatch owns allocation and storage and returns a defined outcome. The caller handles refusal or ambiguity according to agreed consistency policy.'],
        ['Describe the reusable tests for the module interface.', 'Check successful reservation, documented refusal, duplicate or retried requests where relevant, and the dispatch schedule outcome. Run the same contract after changing storage.'],
        label: 'Design a module-owned reservation boundary',
    ),
];
