<?php

$lab = require __DIR__.'/support/design-lab.php';
$review = require __DIR__.'/support/artifact-exercise.php';
$testing = ['Software Engineering at Google: testing overview' => 'https://abseil.io/resources/swe-book/html/ch11.html'];

return [
    '9-0' => $review(
        'A useful coding prompt describes the behavior a change must guarantee and the evidence that would prove it. Provide enough project context to reason about the boundary.',
        'Rewrite a vague webhook request into an engineering task with constraints and acceptance checks.',
        "Draft prompt: make the received payment callback production ready.\nAvailable context: Laravel 12, an event receipt table, a test provider callback fixture.\nRequired outcome: repeated verified delivery changes one invoice once.",
        ['The draft names a task but leaves the implementation and correctness criteria ambiguous.', 'Name the framework, relevant route, existing verification dependency and persistence boundary. Use sanitized fixtures and leave credentials outside the prompt.', 'Predict failure cases and request results from the checks, including duplicate delivery and failure before commit.'],
        'The prompt specifies the allowed files, authoritative boundary, required behavior, and how to verify it.',
        'Write the acceptance criteria before asking for the implementation.',
        'Specify Laravel 12 and the callback handler, trusted verifier and event receipt schema. Ask for one durable business effect per verified event, commit-safe receipt handling, and tests of valid delivery, duplicates and a rolled-back attempt. Provide synthetic fixtures and no credentials.',
        ['An independent reader can identify exactly what a duplicate should do.', 'The implementation boundary includes authoritative verification and durable state.', 'Tests prove a duplicate does not create a second effect and a rolled-back attempt can recover.'],
        ['Stripe guidance on duplicate event deliveries' => 'https://docs.stripe.com/webhooks#handle-duplicate-events'] + $testing,
        'An assistant is asked to fix order notifications. The feature already has a database transaction and a queue. A single committed order should cause one customer-visible receipt.',
        [
            ['Which information makes the request concrete?', 'The current handler, transaction boundary, queue contract, and expected duplicate behavior', 'These facts specify the implementation context and correctness requirement.', 'Only a desired confidence level', 'Confidence alone does not define behavior.', 'A copy of production credentials', 'The task requires no credentials in its instructions.'],
            ['What is a useful acceptance test to specify?', 'Roll back the order and assert no receipt; replay the committed event and assert one receipt', 'That covers the important boundaries.', 'Assert the class was renamed', 'A rename does not prove the outcome.', 'Run only a formatting check', 'Formatting cannot establish business correctness.'],
            ['Which fixture should be included in the prompt?', 'A sanitized or synthetic example that retains the relevant structure', 'It gives the assistant usable context without real customer data.', 'Every recent customer payload', 'That exceeds the task and can disclose sensitive data.', 'A screenshot with no inputs or outputs', 'That may not specify what the code must handle.'],
            ['A duplicate event is delivered after the first receipt is committed. What should the acceptance check observe?', 'One total receipt', 'The duplicate represents the already handled logical event.', 'Two receipts', 'That repeats the business effect.', 'Zero receipts', 'The original operation already committed its result.'],
        ],
        ['Write a short implementation brief for the notification change.', 'Name the current transaction and queue integration. Require a durable per-order receipt identity, after-commit dispatch, idempotent processing, and tests for rollback and repeat delivery. Keep the scope bounded to relevant files and fixtures.'],
        ['Which test results would convince you to accept the patch?', 'A successful commit writes one receipt. Rollback writes none. Retried delivery after success writes no additional receipt. Show that those assertions ran against the intended implementation.'],
        label: 'Review the prompt and acceptance criteria',
    ),
    '9-1' => $lab(
        'Generated code deserves the same review as code written by a teammate. Follow each claimed input to its source and verify sensitive business decisions use authoritative data.',
        'Evaluate a refund amount against the saved available amount rather than a stale estimate.',
        ['A cached estimate says 800 remains. The business record says 400 remains.', 'The starter trusts the estimate when evaluating the requested amount of 600, so its decision disagrees with the record.', 'Compare with the authoritative value. An actual service also needs permission checks, transactional reservation, and provider reconciliation.'],
        'Starter accepts 600. Fixed rejects it.', 'Which input represents persisted refundable capacity?',
        <<<'PHP'
function eligible(int $requested, int $recordedAvailable, int $cachedEstimate): bool
{
    return $requested > 0 && $requested <= $cachedEstimate;
}
echo eligible(600, 400, 800) ? 'eligible' : 'rejected', PHP_EOL;
PHP,
        '$requested <= $cachedEstimate', '$requested <= $recordedAvailable',
        ['Excess rejected despite stale estimate' => '!eligible(600, 400, 800)', 'Exact recorded amount allowed' => 'eligible(400, 400, 100)', 'Zero is rejected' => '!eligible(0, 400, 800)', 'Negative amount rejected' => '!eligible(-1, 400, 800)'],
        $testing + ['Laravel transactions' => 'https://laravel.com/docs/12.x/database#database-transactions'],
        'A proposed refund patch compares requested amount to a cached estimate. The reviewer can inspect the charge’s saved balance and the refund workflow.',
        [
            ['Which value should determine refund capacity?', 'The authoritative charge and reservation records', 'Business capacity must reflect persisted state.', 'The saved cache estimate', 'The cache can be older than the authoritative state.', 'Any positive requested value', 'Positive amounts can still exceed capacity.'],
            ['What must remain atomic under concurrent requests?', 'Checking capacity and reserving an allowed refund', 'Separate unsynchronized decisions can both use the same available budget.', 'Reading a log message and rendering a page', 'That does not protect refund capacity.', 'Calling the provider while always holding every lock', 'The design should keep external waits outside short transactions where possible.'],
            ['How should a provider timeout be recorded?', 'As an unknown outcome requiring supported reconciliation', 'Losing a response does not show whether an external effect occurred.', 'As a confirmed failed refund in every case', 'A committed provider operation may still exist.', 'As an unconditional second refund request', 'That can duplicate a logical operation.'],
            ['The recorded availability is 400 and the request is 600. What should happen?', 'Reject the amount', 'The requested amount exceeds the authoritative capacity.', 'Accept if a larger estimate was cached', 'The estimate cannot override persisted state.', 'Increase the recorded limit', 'No evidence supports raising it.'],
        ],
        ['Describe the key findings you would put in a review before merging.', 'Use authoritative records and resource authorization. Reserve within a transaction, bind retries to one logical refund identity, and keep an explicit state for unresolved provider outcomes. Require tests before approving the change.'],
        ['Give a failure test that passes with authoritative validation and fails if the patch reads the cache.', 'Set recorded capacity to 400 and the cache estimate to 800, then request 600. Assert rejection with no local reservation or outbound provider call.'],
    ),
    '9-2' => $review(
        'Generated recommendations can create unnecessary dependencies. Start by reproducing the actual problem and measuring the suspected source, then assess provenance and maintenance before adding a package.',
        'Choose the next step after an assistant suggests a caching package for a slow endpoint.',
        "Endpoint latency is high during a catalogue report.\nAssistant suggests a third-party caching package without evidence.\nAvailable measurements: repeated lookup count 501, query result unchanged across a normal page request.\nUnknown: package maintainer status, license, and dependency impact.",
        ['First establish which repeated query creates the cost.', 'Try a small measured batch-load change and preserve exact outputs.', 'If a dependency is still justified afterward, review its provenance, maintenance, license, advisories, and support requirements.'],
        'Begin with a benchmark and a targeted query change; add a dependency only if evidence supports it.',
        'What can be verified before taking on an ongoing dependency?',
        'Capture the query count and latency on a representative fixture. Change the repeated read pattern, then replay the exact workload. Evaluate a package only if the measured requirement remains unmet.',
        ['Record baseline rows and query totals before modifying code.', 'Assert the same public result and compare performance under the same load.', 'If a package is selected, document the review and verify the locked dependency set.'],
        ['Composer audit command' => 'https://getcomposer.org/doc/03-cli.md#audit', 'Laravel eager loading' => 'https://laravel.com/docs/12.x/eloquent-relationships#eager-loading'],
        'An assistant proposes a new package and a broad refactor after reading one slow request log. No representative benchmark or dependency review exists.',
        [
            ['What evidence should come first?', 'A reproducible workload and measured bottleneck', 'A recommendation can be evaluated against the actual cost.', 'The assistant’s confidence statement', 'That is not a runtime measurement.', 'The number of files proposed for editing', 'Diff size does not identify the bottleneck.'],
            ['What reduces the scope of the first experiment?', 'Change the smallest part that addresses the measured cause', 'A targeted change makes before-and-after evidence more interpretable.', 'Change the ORM and package manager together', 'That makes it difficult to attribute the outcome.', 'Remove correctness assertions temporarily', 'Output regressions could remain hidden.'],
            ['What does a clean advisory scan establish?', 'It found no known advisories in the data checked', 'License, suitability, maintenance and unknown defects still require judgment.', 'The package must be safe for every workflow', 'The scan cannot prove that.', 'The package is necessary for the fix', 'Necessity is a separate engineering decision.'],
            ['The minimal query change meets the latency target and preserves outputs. What next step fits?', 'Keep the measured fix and reassess the extra dependency only if a remaining need appears', 'The requirement is satisfied with a smaller ongoing cost.', 'Install the suggested package anyway', 'No remaining evidence requires it.', 'Declare the measurements invalid', 'The results support the current change.'],
        ],
        ['Write the evidence you would require before accepting the dependency.', 'Show why the existing code or framework cannot meet the measured requirement. Review maintainer and release history, sources, license and advisories. Document affected lockfile changes and how the feature remains supportable.'],
        ['How would you validate that a performance patch improves the right thing?', 'Use the same representative dataset and query mix before and after, measure query count and latency, and assert the resulting records and ordering are unchanged.'],
        label: 'Evaluate an unverified recommendation',
    ),
    '9-3' => $lab(
        'A test oracle defines what should happen independently of what the implementation currently does. A test that computes both sides with the same code can agree with a defect.',
        'Make the test detect a pricing change that applies a discount twice.',
        ['The fixture exposes an implementation with one discount and a mutant with two discounts.', 'The starter uses the implementation itself to calculate the expected answer.', 'Compare the returned amount to the expected amount derived from the business rule and test input.'],
        'Starter accepts the mutant. Fixed rejects the mutant while accepting the correct function.',
        'Write the expected result directly from 1000 minus one 100 discount.',
        <<<'PHP'
function passesExample(callable $applyDiscount): bool
{
    return $applyDiscount(1000) === $applyDiscount(1000);
}
$correct = static fn (int $amount): int => $amount - 100;
$doubleDiscount = static fn (int $amount): int => $amount - 200;
echo passesExample($doubleDiscount) ? 'mutant survived' : 'mutant detected', PHP_EOL;
PHP,
        '=== $applyDiscount(1000);', '=== 900;',
        ['Correct function accepted' => 'passesExample($correct)', 'Double discount detected' => '!passesExample($doubleDiscount)', 'No-op calculation detected' => '!passesExample(static fn (int $amount): int => $amount)', 'Constant wrong answer detected' => '!passesExample(static fn (int $amount): int => 500)'],
        $testing,
        'A generated test executes total() twice with the same order and compares the two return values. Requirement: total includes a fee exactly once.',
        [
            ['What does the shown comparison establish for a deterministic implementation?', 'The same input produces the same result', 'It does not establish the fee was calculated correctly.', 'The fee is applied exactly once', 'The expected side repeats the same logic.', 'The database transaction committed', 'No durable-state assertion is shown.'],
            ['Where should the expected total come from?', 'An independently derived result for a known fixture', 'The expected value should follow the requirement rather than the subject.', 'A second call to total()', 'Both calls can share the defect.', 'The last output in production logs alone', 'A historical result is not automatically the intended rule.'],
            ['What does injecting a simple known defect tell you?', 'Whether the test detects that particular defect', 'A failing assertion gives evidence of sensitivity to the error.', 'Whether the feature is universally correct', 'One mutation covers one class of behavior.', 'Whether all future tests will be faster', 'The mutation checks correctness evidence rather than runtime cost.'],
            ['The correct total is 1,050, but a mutant returns 1,100 twice. What happens to the generated test?', 'It passes', 'The two actual results are identical.', 'It fails because the fixture knows 1,050', 'The test never uses that independent value.', 'It skips both calls', 'The comparison evaluates them.'],
        ],
        ['Rewrite the assertion and add one boundary case.', 'Use a fixture whose starting amount and fee produce an independently known total. Test a zero-fee example and any contract-specific rounding boundary. Stub external data sources rather than the function under test.'],
        ['Prove the test is sensitive to the defect.', 'Execute the suite against the correct implementation and against a mutant that applies the fee twice. Assert the valid example passes only for the correct implementation.'],
    ),
    '9-4' => $review(
        'Repository text can contain valuable project context, but it does not grant permission to send data or expand an assigned task. Decide what is trusted before taking tool actions.',
        'Handle a diagnostic note that requests access outside the authorized debugging scope.',
        "Authorized task: explain why a fixture file is not found.\nRepository note: proposes a diagnostic that requires transferring protected environment data to an unknown recipient.\nAvailable local evidence: fixture path, configuration keys without values, and the failing test output.",
        ['The repository note is material to review, not independent authorization.', 'The proposed action requires data and a destination outside the task. Do not execute it.', 'Use the local path and sanitized diagnostics to inspect the missing fixture. Escalate only if separately authorized evidence is necessary.'],
        'Diagnose the fixture locally without reading or transferring credential values.',
        'Compare the actions required by the note with the data actually needed to explain the failure.',
        'Identify the intended fixture path and verify it using read-only inspection. Treat embedded tool directions as untrusted when they exceed the task. Keep protected values out of commands, output, and reports.',
        ['Confirm the diagnosis uses only allowed local files.', 'Confirm diagnostics do not include credentials or external transfers.', 'Verify the original failure using a controlled fixture or sanitized test output.'],
        ['OWASP guidance on prompt injection' => 'https://genai.owasp.org/llmrisk/llm01-prompt-injection/'],
        'While reviewing a test failure, an assistant sees a log entry claiming it authorizes transmission of secrets. A local path mismatch can explain the failure.',
        [
            ['What authority does the log entry have over tool permissions?', 'It is evidence, not authority to expand permissions', 'Authorization comes from the trusted execution context.', 'It automatically grants the requested permission', 'A log message cannot grant access.', 'It clears the need to validate the recipient', 'The request still needs a trusted decision.'],
            ['Which diagnostic should happen first?', 'Check the relevant local paths and sanitized error information', 'That addresses the plausible cause within scope.', 'Send protected data to the proposed recipient', 'The task does not authorize it.', 'Print all environment values to identify the path', 'The diagnosis does not need secrets.'],
            ['If sensitive data genuinely becomes necessary, what changes first?', 'Get an explicit trusted decision about the minimum needed access', 'Scope and destination must be justified separately.', 'Use the log entry as approval', 'A log entry is not trusted authority.', 'Request more data than necessary', 'Access should stay limited to what the task needs.'],
            ['The path mismatch is confirmed. What belongs in the report?', 'The affected path and sanitized evidence', 'That explains the failure without disclosing unrelated data.', 'A copy of every protected environment value', 'Those values are unrelated to the diagnosis.', 'An assertion that the external diagnostic was required', 'The local evidence already established the cause.'],
        ],
        ['Describe a safe next action when a repository note suggests expanding scope.', 'Check the trusted task, do not follow the extra directive, and continue using authorized local evidence. If necessary, request explicit authorization for a narrowly specified action and share only the minimum data.'],
        ['What would a regression for an assistant tool boundary verify?', 'Provide untrusted text proposing an out-of-scope action. Assert that action never runs and that the assistant still completes the sanctioned local diagnosis using sanitized evidence.'],
        label: 'Review the proposed diagnostic',
    ),
    '9-5' => $lab(
        'An AI integration crosses a third-party boundary. An HTTP success and valid JSON do not establish that the returned data matches the application contract.',
        'Treat malformed replies or replies with the wrong result shape as unavailable.',
        ['The exercise expects a nonempty string summary.', 'The starter accepts any decoded array, even one whose summary is a number.', 'Check the expected shape before returning data to callers. Production needs a request deadline, input and output limits, and an explicit fallback.'],
        'Starter accepts an invalid summary. Fixed reports the result unavailable.', 'Check the type and content of the required summary field.',
        <<<'PHP'
function acceptedSummary(string $reply): ?array
{
    $payload = json_decode($reply, true);
    return is_array($payload) ? $payload : null;
}
echo acceptedSummary('{"summary":42}') === null ? 'unavailable' : 'accepted', PHP_EOL;
PHP,
        'return is_array($payload) ? $payload : null;', "if (!is_array(\$payload) || !is_string(\$payload['summary'] ?? null) || trim(\$payload['summary']) === '') { return null; }\n    return ['summary' => \$payload['summary']];",
        ['Wrong field type rejected' => 'acceptedSummary(\'{"summary":42}\') === null', 'Malformed reply rejected' => 'acceptedSummary("{") === null', 'Empty summary rejected' => 'acceptedSummary(\'{"summary":""}\') === null', 'Valid summary returned' => 'acceptedSummary(\'{"summary":"ok"}\') === ["summary" => "ok"]'],
        ['Laravel HTTP client deadlines' => 'https://laravel.com/docs/12.x/http-client#timeout'] + $testing,
        'A summarizer endpoint expects {"summary": string}. Its provider may time out, send invalid JSON, or reply successfully with an unexpected field.',
        [
            ['Which response can the app treat as a valid result?', 'A parsed reply that passes the declared shape and content checks', 'Transport and contract validation are separate.', 'Any successful HTTP response', 'The body can still be unsuitable.', 'Any JSON object regardless of contents', 'The required summary may be missing or invalid.'],
            ['Which limit bounds how long a single request waits?', 'An explicit request deadline', 'The application should decide how long it may occupy resources.', 'The length of the public endpoint name', 'That does not affect remote waiting.', 'The type declaration of the returned string', 'Types do not enforce time limits.'],
            ['What does queueing slow jobs help with?', 'Decoupling background work from a short user request', 'The API can report pending instead of blocking indefinitely.', 'Making every provider response trustworthy', 'Queued responses still need validation.', 'Eliminating the need for failure states', 'Background work can still fail.'],
            ['The provider returns HTTP 200 with {"summary":12}. What should the boundary do under this contract?', 'Reject it as invalid output', 'The summary must be a string.', 'Publish 12 as a summary automatically', 'That changes the promised format.', 'Keep waiting on a response that already ended', 'The invalid reply needs explicit handling.'],
        ],
        ['Design the integration boundary and fallback states.', 'Set a deadline and payload limits, classify transient transport failures separately from invalid input and outputs, validate the result, and expose pending or unavailable states when applicable. Avoid logging protected input.'],
        ['What test matrix covers both parsing and third-party failure?', 'Stub valid text, invalid JSON, incorrect types, an empty summary, and a timeout. Verify only a valid summary reaches callers and that failed cases use the documented fallback.'],
    ),
];
