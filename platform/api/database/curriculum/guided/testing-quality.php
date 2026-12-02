<?php

$lab = require __DIR__.'/support/design-lab.php';
$review = require __DIR__.'/support/artifact-exercise.php';
$testing = ['Laravel testing and parallel execution' => 'https://laravel.com/docs/12.x/testing'];
$db = ['Laravel database testing' => 'https://laravel.com/docs/12.x/database-testing'];

return [
    '18-0' => $review(
        'Choose the smallest test boundary that can observe the failure. A pure test can verify arithmetic cheaply. A database integration test can observe a database constraint, and an HTTP feature test can observe routing, validation, and serialized error behavior.',
        'Map three failures in a reservation service to the test boundaries that can observe them.',
        "Reservation total is rounded incorrectly for three guests.\nA database uniqueness rule must allow only one active reservation per seat.\nPublic API must return the documented 409 body on a conflict.",
        ['List the observable behavior for each failure.', 'Choose a pure calculation test, database test, or HTTP feature test for each contract.', 'Explain which failure a fake store cannot reproduce.'],
        'Arithmetic is covered cheaply, real storage verifies the uniqueness guarantee, and an HTTP test checks the public conflict response.',
        'Put the real dependency inside the test only when its behavior is part of the assertion.',
        'Test rounding through the pure calculation, uniqueness with the actual storage engine and schema, and the public contract through a JSON request to the application. Avoid asserting private implementation calls where observable behavior is sufficient.',
        ['Use a manually calculated total for the pure case.', 'Assert duplicate active rows are rejected using actual schema.', 'Assert the real HTTP endpoint returns 409 with the documented stable error field.'],
        $testing + $db,
        'An export feature has a date formatting policy, a database uniqueness requirement, and a route that must return an attachment header.',
        [
            ['Which boundary should cover date formatting without booting the app?', 'A pure formatter test with controlled inputs', 'It directly observes formatting rules.', 'A browser journey requiring the full deployment', 'It includes many unrelated dependencies.', 'A schema inspection alone', 'Schema metadata cannot verify a formatted date.'],
            ['Which test increases confidence in the actual uniqueness guarantee?', 'Attempt competing writes against the real schema', 'The storage engine enforces the rule under its own semantics.', 'Configure a mock to throw the desired exception', 'That only asserts the behavior supplied by the test.', 'Check the export button label', 'The UI does not enforce a database uniqueness constraint.'],
            ['Where should the attachment header be verified?', 'In a feature test through the public route', 'The actual response includes middleware and response building.', 'In a formatter test returning a filename', 'That does not check the outgoing header.', 'By checking one stored database value', 'The value does not establish how the response is sent.'],
            ['What makes a private-method assertion fragile?', 'It can fail during a refactor that preserves public behavior', 'The test binds itself to the implementation shape.', 'Private methods always change every day', 'Change frequency depends on the codebase.', 'Private methods cannot ever be called by production', 'They are internal to their class and can still execute.'],
        ],
        ['Allocate the export checks across three levels.', 'Use a pure test for controlled date inputs, a database integration test for uniqueness, and an HTTP feature test for the attachment response contract.'],
        ['Give a symptom a fake-storage test could miss.', 'A fake can allow two rows that real storage rejects or ignore transaction behavior. Exercise that specific guarantee on the same engine and schema that enforce it.'],
        label: 'Choose the smallest useful test boundary',
    ),
    '18-1' => $review(
        'A fixture factory helps declare the minimum valid record. Explicit attributes show what the test actually depends on. Test isolation resets state so individual tests do not depend on execution order.',
        'Remove order dependence from a test that assumes it owns all active projects.',
        "Test A creates two active projects without database reset.\nTest B creates a factory default project and expects the global active count to be 1.\nFactory default is currently active.\nB passes by itself and fails when A runs first.",
        ['Identify both hidden dependencies in B.', 'Give it an isolated database state and explicit fixtures that describe the behavior.', 'Decide if filtering by the test’s own organization gives a better assertion than global counting.'],
        'B passes alone and in reordered or parallel runs, and the test states explicitly which records should match.',
        'Separate the factory’s hidden default from the earlier test’s persisted data.',
        'Use isolated test storage and Laravel’s appropriate reset strategy. Set active state explicitly, create a non-matching record, and assert on business scope and exact expected identities.',
        ['Run B alone and after A.', 'Run with parallel test processes and isolated database names.', 'Include an inactive project and assert it is excluded.'],
        $db + $testing,
        'A test expects one paid invoice. It uses a generic factory, a live shared Redis namespace, and global counts. The test passes alone and fails intermittently with parallel execution.',
        [
            ['What makes the invoice example self-explanatory?', 'Specify paid state and organization explicitly in the factory call', 'These are inputs to the behavior being tested.', 'Rely on the factory’s current first state', 'That implicit contract can change.', 'Assign random payment states to every invoice', 'Random state obscures which behavior the test intends.'],
            ['What must be isolated beyond SQL?', 'The external cache namespace used by each test process', 'Rows can be isolated while Redis keys still collide.', 'Only stdout from each PHP process', 'Console separation does not isolate data.', 'The spelling of each test method', 'Method names do not change cache sharing.'],
            ['What assertion is strongest for an organization-scoped list?', 'The response contains the specific matching invoice and excludes the known nonmatching invoices', 'It proves filtering and identity.', 'The application returned one invoice from anywhere', 'It can return the wrong invoice with the same count.', 'The database is nonempty', 'That does not observe the feature’s query.'],
            ['Which execution pattern helps detect residual order dependence?', 'Run the test alone, reordered, and with isolated parallel workers', 'These expose hidden dependencies in different ways.', 'Only run the suite in its existing order', 'A stable order may hide accidental setup.', 'Always seed the output of the previous test', 'That preserves the dependency.'],
        ],
        ['Redesign the fixture with the smallest data set that verifies filtering.', 'Create two invoices in the same organization with explicit paid and unpaid states, plus a paid invoice in another organization. Reset storage per test and assert exact matching identity.'],
        ['Explain why database reset did not eliminate the Redis interference.', 'Database transactions and refreshes do not reset the shared Redis namespace. Use a suitable isolated cache or namespace and exercise test concurrency again.'],
        label: 'Repair an order-dependent test',
    ),
    '18-2' => $review(
        'An HTTP fake lets tests control the remote result. Strong integration tests also assert the outgoing method, URL, and relevant payload. Bound the fake to expected requests and reject unexpected network calls.',
        'Tighten a permissive quote-provider fake that returns success for any URL.',
        "Current fake: Http::fake(['*' => Http::response(['quote_id' => 'q7'], 200)]);\nContract: POST https://shipping.example.test/quotes with postal_code and weight_grams.\nA provider 429 must become the app's documented temporary failure response.",
        ['List which wrong outbound requests the wildcard could conceal.', 'Create separate success and 429 cases for the expected endpoint and prevent stray requests.', 'Check the public outcome and the captured outbound request.'],
        'A wrong URL, method, or missing field fails the test. The success and rate-limit outcomes are both verified.',
        'Control the remote response and inspect the request that led to it.',
        'Register endpoint-specific fakes, disable stray requests, and use `Http::assertSent()` to inspect method, URL, and required request data. Use error-specific fakes to exercise supported fallback behavior.',
        ['Use a capture assertion for the successful request.', 'Inject 429 and verify the app returns the documented temporary outcome.', 'Try a deliberately unmatched test URL and verify the suite refuses the unexpected network request.'],
        ['Laravel HTTP client testing' => 'https://laravel.com/docs/12.x/http-client#testing'],
        'The inventory provider accepts `POST /holds` with sku and quantity. Application tests fake all URLs with one successful response and only check that a local hold is shown.',
        [
            ['Which assertion catches a changed HTTP verb?', 'Assert the captured request used POST', 'Remote success from the fake alone does not constrain method.', 'Assert the local hold label', 'A permissive fake can still produce that label.', 'Assert the request completed quickly', 'Duration does not identify the method.'],
            ['How should unknown outbound URLs behave in this suite?', 'Fail before making a network request', 'This exposes unexpected integrations without contacting a real system.', 'Go through to the real provider', 'Tests would depend on external state and could have side effects.', 'Return the same fake hold success', 'That masks configuration and routing mistakes.'],
            ['Which separate case checks handling of a provider outage?', 'Return a fake 503 and assert the local failure contract', 'It makes the error deterministic.', 'Run the same successful fixture twice', 'The failure branch remains untested.', 'Check the spelling of the provider alias', 'Naming gives no evidence about runtime behavior.'],
            ['What does this fake-based test establish?', 'The app builds and handles requests according to the modeled contract', 'The behavior comes from controlled fixtures and request inspection.', 'The real provider currently accepts all request variants', 'The provider is not contacted by this test.', 'The service has no risk of production rate limits', 'Rate limits are an external operating behavior.'],
        ],
        ['Outline a success test with both sides of the boundary.', 'Fake only the allowed endpoint with a valid hold response. Prevent stray calls. Assert the recorded POST, SKU, and quantity and verify the visible hold state.'],
        ['What test covers a short-lived provider failure?', 'Return the relevant error status or connection failure and assert the app’s error mapping and whether it recorded or retried the operation according to policy.'],
        label: 'Strengthen an HTTP integration fake',
    ),
    '18-3' => $review(
        'An authorization matrix is a table of principals, resources, actions, and expected outcomes. Each axis matters. Two users with the same role can receive different decisions when one owns the resource and the other belongs to a different workspace.',
        'Fill in the authorization matrix and test both outcomes for a support ticket.',
        "Rule: within its workspace, a ticket is readable by its requester or an assigned responder.\nSupport staff cannot delete tickets.\nRows: requester, assigned responder, unassigned responder, equivalent role from another workspace.\nActions: read and delete.",
        ['Assign allow or deny to all eight cells.', 'Use the public route and verify that a denied mutation leaves state intact.', 'Add a row for revoked assignment and test the changed read decision.'],
        'Only the requester and assigned responder in the workspace can read. The stated actors cannot delete. Revoking assignment changes the responder’s read result.',
        'Ownership, assignment, scope, and operation each change what the case proves.',
        'Make each matrix row explicit in test data. Exercise the enforced route and assert decisions and effects. Include pairs that differ in one condition to catch rules that are too broad or too strict.',
        ['Use the same role and different workspace as an independent variation.', 'Exercise allowed reads as well as denials.', 'Verify no delete side effects in the denied cases.'],
        ['Laravel testing authorization and policies' => 'https://laravel.com/docs/12.x/authorization'] + $testing,
        'An expense reviewer may read assigned expenses and approve only pending assigned expenses in the same organization. The test suite checks one successful approval.',
        [
            ['Which pairing isolates organization scope?', 'Two otherwise equivalent reviewers in different organizations', 'The organization is the changed dimension.', 'A reviewer and an anonymous caller', 'They differ across several conditions.', 'Two expense titles of different lengths', 'Title does not vary caller scope.'],
            ['Which pair isolates the status requirement for approval?', 'Pending and finalized expenses assigned to the same reviewer', 'Assignment and caller stay constant.', 'Two pending expenses with different currencies', 'Both are in the same status.', 'One review and one export operation', 'The action is also changing.'],
            ['What must a denied approval test inspect beyond response status?', 'The payment and approval state remain unchanged', 'Denial should prevent the mutation.', 'The browser language setting', 'Language does not establish the persistence result.', 'The total number of test files', 'Test inventory does not observe the effect.'],
            ['Why retain positive cases next to negative cases?', 'They catch rules that are too restrictive as well as too permissive', 'Correct behavior needs legitimate actions to succeed.', 'Positive cases make the denied status optional', 'Both sides still have independent assertions.', 'Positive cases can replace role-specific fixture setup', 'Correct roles remain necessary.'],
        ],
        ['Write a minimal matrix covering the approval decision axes.', 'Use assigned same-organization pending as the positive case, then change status, assignment, and organization one at a time. Exercise the read rule separately where allowed states differ.'],
        ['Which evidence should accompany a denied-action assertion?', 'Record the expected denial, then reload the expense and verify no approval timestamp, state transition, or downstream event appeared.'],
        label: 'Build an authorization test matrix',
    ),
    '18-4' => $review(
        'Sleeping makes a race test depend on timing. A barrier lets a test pause both operations at a meaningful checkpoint and release them in a controlled order. Use independent database connections when the contract depends on concurrent transactions.',
        'Turn a flaky seat allocation test into a controlled race for the last seat.',
        "Attempt A begins on connection A, reads one remaining seat.\nAttempt B begins on connection B, reads one remaining seat.\nA test currently starts B after sleep(1) and checks only the two HTTP codes.\nContract: exactly one reservation commits and capacity never goes negative.",
        ['Place synchronization checkpoints around the conflicting reads and writes.', 'Explain how to arrange committed setup visible to both database connections.', 'Assert persisted reservations and remaining capacity after both operations finish.'],
        'The race follows a deliberate interleaving, has bounded waits, and verifies one committed effect.',
        'Wait for an observed checkpoint instead of inferring progress from elapsed seconds.',
        'Use explicit synchronization around the relevant interleaving, a real compatible database, independent connections, and committed fixtures. Assert final state and both returned outcomes.',
        ['Show both operations reach the selected checkpoint within a bounded timeout.', 'Release the operations in the intended order.', 'Verify exactly one committed reservation and capacity equals zero.'],
        $testing + $db,
        'A warehouse has stock=1. Two checkout processes can both read the count before trying to reserve it. The flaky test uses two fixed sleeps.',
        [
            ['What replaces the sleep that assumes both reads finished?', 'A barrier that records both reads reached their checkpoints', 'The test proceeds based on evidence of the interleaving.', 'A longer fixed sleep', 'It is still an assumption about scheduling.', 'A simultaneous assertion in the parent with no synchronization', 'The child processes may still be working.'],
            ['Why commit the fixture before starting the two workers?', 'Both independent transactions must see the initial stock row', 'Uncommitted setup can be invisible to other connections.', 'Fixtures must never contain stock', 'The stock record is central to the case.', 'Committing setup disables concurrent writes', 'It provides visible starting state.'],
            ['What should the test assert at the end?', 'One committed reservation and zero remaining units', 'The invariant concerns real persisted effects.', 'Only that both HTTP requests returned a response', 'Two responses do not establish their effects.', 'That worker A has the smaller process ID', 'Process IDs do not decide validity.'],
            ['What prevents a failed synchronization step from hanging the test suite?', 'Give every barrier and worker join a bounded timeout', 'The test can report the stalled checkpoint.', 'Retry indefinitely until scheduling changes', 'Unbounded retries can consume the suite.', 'Remove all diagnostics during synchronization', 'It makes the failing interleaving harder to identify.'],
        ],
        ['Design a deterministic race test for the final stock unit.', 'Commit a one-unit fixture. Start independent operations, block both after the controlled read where appropriate, then release them to contend. Assert final count, reservations, and accepted/rejected outcomes.'],
        ['Which diagnosis would distinguish isolation setup from the stock defect?', 'Record whether each worker saw the initial fixture and reached its barrier. A missing fixture indicates setup or isolation problems. Two committed reservations despite correct setup violate the intended guarantee.'],
        label: 'Plan a controlled concurrent test',
    ),
    '18-5' => $lab(
        'A test oracle is what tells the test whether the result is correct. If expected values use the same faulty calculation as production, the test can pass while the behavior is wrong. An independent example can expose the disagreement.',
        'Fix a test that repeats the duplicate-item bug in an invoice grouping function.',
        ['Run the flawed test and observe it reports success for the wrong count.', 'Replace the copied calculation with an independently specified count.', 'Check both duplicate and distinct entries to pin down the intended contract.'],
        'The starter says the incorrect invoice count is correct. The repaired oracle reports that the application result disagrees with the requirement.',
        'You are repairing the test oracle. The demonstration intentionally leaves the application defect visible.',
        <<<'PHP'
function billedItems(array $skus): int
{
    return count($skus); // Defect: the requirement bills each distinct SKU once.
}
$invoice = ['tea', 'tea', 'milk'];
$actual = billedItems($invoice);
$expected = count($invoice);
$distinctExpected = 2;
$distinctActual = billedItems(['tea', 'milk']);
$reportsPass = $actual === $expected;
echo json_encode([$actual, $expected, $reportsPass]), PHP_EOL;
PHP,
        '$expected = count($invoice);',
        '$expected = 2; // One charge for tea and one for milk.',
        ['Oracle expects two unique SKUs' => '$expected === 2', 'Oracle detects discrepancy' => '$reportsPass === false', 'Application defect remains visible' => '$actual === 3', 'Distinct-only behavior still agrees with its contract' => '$distinctActual === $distinctExpected'],
        $testing,
        'Discount code should total prices in integer cents and round the final 10% discount once. A regression test computes expected by calling the production calculator a second time.',
        [
            ['Which expected value is independent?', 'A manually computed boundary fixture with a specified rounding result', 'The oracle expresses the policy without repeating the implementation.', 'The result returned by calling the same calculator twice', 'This tests consistency with itself.', 'A snapshot regenerated on every test run', 'It can adopt the current defect automatically.'],
            ['Which example distinguishes rounding per item from rounding once?', 'Choose line amounts whose fractional discounts produce different totals under the two policies', 'The competing implementations must disagree to catch the defect.', 'Use only round-dollar prices', 'The policies may return identical totals.', 'Use an empty invoice only', 'No rounding decision is exercised.'],
            ['What should happen before the production fix?', 'The independent regression assertion fails with the expected and actual amounts', 'That establishes the test catches the observed defect.', 'The test ignores the result until deployment', 'It cannot demonstrate detection.', 'The independently computed expected value is changed to the observed result', 'That aligns the test with the bug.'],
            ['Which future change should keep the test passing?', 'A refactor that preserves the stated rounded total', 'The test is about public behavior.', 'Any change of the public rounding policy without suite edits', 'The business contract would have changed.', 'Only a change that preserves the calculator’s internal helper order', 'The order is irrelevant if it preserves the required result.'],
        ],
        ['Explain how to find a fixture that catches the rounding regression.', 'Compute expected values directly from the policy and choose input where round-once differs from round-per-item. Observe the failure before fixing the calculator.'],
        ['Describe the verification after repairing the production code.', 'Run the regression with the same independent expected amount, plus a boundary and a regular example. Confirm no expected value was recomputed from production code.'],
    ),
    '18-6' => $lab(
        'Time is an input to expiration logic. Pass it through a clock or function argument so the same test can examine one second before expiry, the exact boundary, and one second after.',
        'Correct the boundary for a code that is valid strictly before its expiration time.',
        ['Run three controlled UTC timestamps around the expiry.', 'Change the comparison to match the strict boundary in the requirement.', 'Keep the pre-expiry behavior intact and verify the same instant represented in another timezone.'],
        'Starter incorrectly returns true at expiry. Fixed returns true before it and false from the expiry instant onward.',
        '“Strictly before” tells you whether equality must be accepted.',
        <<<'PHP'
function usable(DateTimeImmutable $now, DateTimeImmutable $expiry): bool
{
    return $now <= $expiry;
}
$expiry = new DateTimeImmutable('2025-04-12T09:00:00+00:00');
$before = usable($expiry->modify('-1 second'), $expiry);
$at = usable($expiry, $expiry);
$after = usable($expiry->modify('+1 second'), $expiry);
$sameInstant = usable(new DateTimeImmutable('2025-04-12T11:00:00+02:00'), $expiry);
echo json_encode([$before, $at, $after, $sameInstant]), PHP_EOL;
PHP,
        'return $now <= $expiry;',
        'return $now < $expiry;',
        ['One second before is usable' => '$before', 'At the boundary is expired' => '!$at', 'One second after is expired' => '!$after', 'Same instant at another offset is expired' => '!$sameInstant'],
        ['Laravel interacting with time in tests' => 'https://laravel.com/docs/12.x/mocking#interacting-with-time', 'PHP DateTimeImmutable' => 'https://www.php.net/manual/en/class.datetimeimmutable.php'],
        'A reservation hold is active for every instant strictly earlier than its stored expiry. CI sometimes fails when the test sleeps for one second before checking the boundary.',
        [
            ['How should the test control the boundary timestamp?', 'Inject the clock or pass a fixed instant into the rule', 'The test can choose precise inputs without delays.', 'Sleep longer before each assertion', 'It remains timing-based and can overshoot the boundary.', 'Use the timestamp of the latest commit as system time', 'It couples a domain test to repository activity.'],
            ['What result is expected at the exact expiry instant?', 'Inactive, because active means strictly earlier', 'Equality does not satisfy the requirement.', 'Active for one additional second by definition', 'The policy gives no grace period.', 'An indeterminate answer based on request duration', 'The chosen instant alone determines the result.'],
            ['Two displayed timezone values describe the same instant. What should happen?', 'They produce the same result for the expiry comparison', 'The policy compares instants.', 'The larger hour on the clock always expires later', 'Offsets affect how an instant is displayed.', 'Only the string with a plus sign is accepted', 'String form is incidental to the instant comparison.'],
            ['Which case catches an accidental inclusive comparator?', 'A fixed case exactly equal to expiry', 'Strict and inclusive comparators disagree at equality.', 'Only a timestamp five hours earlier', 'Both comparators commonly return true.', 'Only a timestamp after expiry', 'Both comparators commonly return false.'],
        ],
        ['Write a boundary test plan for reservation expiry.', 'Use a controlled clock and verify before, exactly at, and after expiry. Include equivalent instants with different display offsets to verify parsing and comparison.'],
        ['Which design applies when the rule is “until midnight in the customer timezone”?', 'Derive that midnight using the named customer timezone and calendar date first, then compare instants. Add cases around offset changes instead of assuming every day lasts 24 hours.'],
    ),
    '18-7' => $review(
        'A performance regression test needs a reproducible signal. Query count is useful for an N+1 bug because increasing the row count also increases the query count. Latency benchmarks complement it under controlled conditions.',
        'Choose a stable test for a product list that loads one extra category query per product.',
        "1 product: 2 SQL queries; 80 products: 81 SQL queries.\nProduct payload includes category name.\nCI wall time varies with worker load.\nProposed fix: eager-load categories for the list.",
        ['Identify the pattern in the measured query counts.', 'Define a representative fixture size and an assertion around the measured endpoint operation.', 'Verify the category fields remain correct after changing the query plan.'],
        'The category query count is bounded as product count grows, and the API still returns the correct category data.',
        'Count relevant SQL calls only during the operation under test, after fixture setup.',
        'Measure the endpoint with a small and larger fixture set, filter out setup queries and unrelated framework work as appropriate, and assert a meaningful bound near the affected relation. Pair the bound with correct response assertions.',
        ['Compare query behavior for one product and a representative page.', 'Assert response fields and known category identities.', 'Use a controlled benchmark separately to evaluate end-to-end latency and memory when needed.'],
        ['Laravel Eloquent eager loading' => 'https://laravel.com/docs/12.x/eloquent-relationships#eager-loading'] + $testing,
        'An API endpoint lists 40 projects with owner names. The team fixed repeated owner queries. A CI test only asserts total time is under 35 ms on shared runners.',
        [
            ['Which measurement directly detects the original repeated-query shape?', 'Relevant query count as the project count increases', 'The original work grows by a query per row.', 'Total PHP process startup time', 'It does not isolate the changed behavior.', 'The size of the CI log file', 'Log volume is not the query pattern.'],
            ['When should query collection start?', 'After building fixtures, around the endpoint call under test', 'Setup statements should not dominate the measured signal.', 'Before migrations are run', 'Migrations add unrelated statements.', 'After the endpoint response is complete', 'The relevant queries already happened.'],
            ['Why assert owner data as well?', 'A response that drops owner names could satisfy a low query budget', 'Performance and response correctness both matter.', 'Response content determines all database timings', 'Timings depend on other factors too.', 'Owner checks force the test to use real customers', 'Synthetic fixtures are sufficient.'],
            ['Which extra test detects memory growth caused by a different change?', 'A workload benchmark with representative page sizes and memory observations', 'Query count alone cannot measure memory consumption.', 'Lower the query count baseline without measuring memory', 'The budgets are different.', 'Run the existing timing assertion repeatedly until one succeeds', 'That does not yield useful memory evidence.'],
        ],
        ['Design a two-size test for an N+1 owner regression.', 'Create small and representative-page datasets. Capture SQL during each request, check the owner-related query count is bounded, and verify each project returns its true owner name.'],
        ['What evidence would support a latency claim after the query fix?', 'Run comparable workloads in a controlled environment and report relevant percentiles with query counts, data sizes, and cache conditions. A CI query budget is supporting evidence of the removed mechanism.'],
        label: 'Build a stable query-regression check',
    ),
];
