<?php

$exam = require __DIR__.'/support/laravel-track-exam.php';

return [
    'track-exam:laravel-localization' => $exam(
        'localization',
        'Localization picks a supported language for a request or notification. Translation keys stay stable in code while the text and plural rules change with the selected locale.',
        'Render an account notification in the recipient’s locale even when a queue worker uses the default locale.',
        "Customer preference: fr. Queue worker default: en.\nEmail uses __('billing.overdue') and builds an item count by appending ' items'.",
        ['Find which identity owns the locale choice.', 'Use a stable translation key and a pluralized message with a count.', 'Pass or apply the chosen locale at the worker’s rendering boundary.'],
        'The recipient sees a French heading and the proper translated singular or plural form.',
        'A queued message may be rendered outside the request in which the preference was first read.',
        'Use the framework locale-aware notification mechanism or pass the language explicitly into the job. Translate the message and plural forms using stable keys. Use the configured fallback for missing supported translations.',
        ['Render the notification in French with counts one and two and inspect both variants.', 'Send an English fixture on the same worker afterward and check that its locale remains independent.'],
        "A nightly reminder is rendered for an English recipient and then an Arabic recipient in a long-running worker. finance.reminder is missing in one locale. A count of invoices must obey the selected locale’s plural rules.",
        [
            ['Where should the reminder get its locale?', 'From the intended recipient’s supported language preference.', 'The render must follow the recipient’s context.', 'From the worker’s most recent recipient.', 'That makes output depend on processing order.', 'From the operating system user name.', 'That does not represent the recipient’s language.'],
            ['What should the application use for count-dependent text?', 'A translation using the locale’s plural rules and the real invoice count.', 'Languages can have different plural boundaries.', 'One translated noun followed by a literal s.', 'That only approximates some English forms.', 'A separate fixed template for each number.', 'Translation mechanisms can select by count.'],
            ['How can missing finance.reminder be handled consistently?', 'Use the declared fallback locale and explicitly test the gap.', 'A predictable fallback avoids inconsistent behavior.', 'Pick a random installed language.', 'The result changes unpredictably.', 'Change the stable translation key everywhere to the English sentence.', 'That does not verify that the chosen locale has text.'],
            ['What verification catches a locale leaking into later jobs?', 'Render consecutive reminders for users with different languages in one process.', 'The scenario observes whether request-scoped state gets reset.', 'Render one reminder in a fresh process.', 'That cannot reproduce cross-job leakage.', 'Count language files on disk.', 'File presence does not check runtime locale choice.'],
        ],
        ['Specify how location-independent queued reminders can still choose the right language and plural form.', 'Carry the recipient’s locale or obtain it when rendering under the desired product semantics. Use locale-specific translation and plural handling with the actual count, then ensure locale context is scoped or restored.'],
        ['Give tests for missing translation and multiple recipients on the same worker.', 'Render a known missing key and assert the documented fallback. Render two different locales sequentially with representative counts and assert each output uses its expected language and plural form.'],
        ['Locale' => 'A language and regional context for translated output.', 'Translation key' => 'A stable lookup name for a message.', 'Plural rule' => 'The locale’s rule for choosing message forms based on a count.', 'Fallback locale' => 'The configured alternative when a requested translation is unavailable.'],
    ),
    'track-exam:laravel-http-client' => $exam(
        'http-client',
        'The HTTP client distinguishes connection failures from HTTP responses. Timeouts bound a single call, and retry decisions should reflect what the remote endpoint promises about repeated requests.',
        'Prevent duplicate fulfillment when an outbound POST has an ambiguous result.',
        "POST /provider/shipments\nRequest times out after the provider accepts it but before our app sees the response.\nRetry policy generates a fresh operation key on every attempt.",
        ['List what the timeout proves and what remains unknown.', 'Identify whether the provider supports stable request identity.', 'Use short timeouts, bounded retries, and an outcome check for ambiguous responses.'],
        'Each retry represents the same shipment operation. If the provider cannot confirm it, the app records the uncertainty for reconciliation.',
        'A client timeout is evidence that a reply did not arrive in time. It does not prove that the server did no work.',
        'Use connect and response timeouts. Reuse the same provider idempotency key for a logical shipment if supported. Retry only selected transient cases within a budget and reconcile unresolved outcomes by reference.',
        ['With Http::fake, simulate a lost reply followed by a repeat result and assert the same operation key was sent.', 'Check the retry policy does not repeat confirmed validation failures and respects the total operation budget.'],
        "A pricing adapter calls GET /quote. It receives 429 with Retry-After, then the provider can recover. The same client also sends POST /reserve, which has no provider-side deduplication and can create a real reservation.",
        [
            ['How should the quote operation respond to a 429 within its retry budget?', 'Wait as directed when feasible and retry within the deadline.', 'A rate limit can recover and the deadline limits user waiting.', 'Retry instantly in a tight loop.', 'That can compound the rate limit.', 'Treat the 429 body as a successful quote.', 'The provider did not return a usable result.'],
            ['What does a timeout on POST /reserve prove about the reservation?', 'The client does not know whether it was created.', 'The provider may have acted before the response was lost.', 'The provider definitely rejected it.', 'A network timeout does not establish provider state.', 'The provider always created exactly one reservation.', 'There is no observed success.'],
            ['What protects the total quote wait time when retries are allowed?', 'An overall operation deadline alongside per-call timeouts.', 'Several individually bounded calls can still exceed the caller’s budget.', 'Only a connect timeout.', 'Waiting for replies and backoff also consume time.', 'A new correlation ID for each call.', 'Tracing does not limit duration.'],
            ['How can a test tell whether a request used the correct provider path?', 'Fake the expected path and assert the captured method and URL.', 'That exercises the client’s intended contract.', 'Stub all outbound URLs with a successful result.', 'A wildcard can hide a malformed path.', 'Verify the provider hostname appears in configuration.', 'It does not prove the client sent the intended request.'],
        ],
        ['Define different retry policies for the quote and reservation calls.', 'Allow bounded retries for quote retrieval on selected transient failures, honoring provider throttling when the deadline permits. For an ambiguous reservation without provider deduplication, reconcile by operation reference or require a safe provider contract before repeating the write.'],
        ['What would you assert in a fake HTTP sequence and an integration test?', 'Sequence throttle and success for the quote, checking attempts and captured request details. In an integration fixture, verify deadline enforcement and provider state after an ambiguous reservation instead of relying on response codes alone.'],
        ['Connect timeout' => 'Upper bound on establishing a network connection.', 'Response timeout' => 'A bound on waiting for the remote HTTP operation.', 'Retry budget' => 'A limit on repeated work and waiting for one logical operation.', 'Ambiguous outcome' => 'A response failure that leaves the remote business effect unknown.'],
    ),
    'track-exam:laravel-testing' => $exam(
        'testing',
        'A Laravel feature test can exercise routing, authentication and persistence together. Build data with explicit factory states so the test describes the business rule instead of relying on hidden defaults.',
        'Make an invoice feature test verify authorization and durable data independently of global test execution order.',
        "Test: create an invoice through a factory and call PATCH /invoices/12 as the default test user.\nAssert response 200 and total invoice count 1.\nAnother test also creates invoices.",
        ['Give the invoice an explicit owner and read its generated ID.', 'Set up database isolation and create a foreign user fixture.', 'Assert the authorized change and verify the denial leaves the same record unchanged.'],
        'The test passes in isolation and in a suite and proves the expected write or absence of write for each caller.',
        'Assert the named fixture’s fields. A global count and status alone can hide the wrong invoice or a missing write.',
        'Use RefreshDatabase and explicit factories. Request the generated invoice ID with actingAs for each specified user. Assert response by route contract and persisted field values using the target identity.',
        ['Run the tests separately and in the full feature suite with no dependence on existing seed data.', 'Temporarily break the policy in a disposable branch and confirm the foreign-request persistence assertion catches the regression.'],
        "A Laravel test for archiving a ticket builds a random ticket and sends a request as a factory-created user. It only asserts a redirect. The owner should succeed. A different tenant should leave the ticket untouched.",
        [
            ['What belongs in the factory setup for the authorized ticket test?', 'An explicit relationship between the acting user’s tenant and the ticket.', 'It establishes the success precondition.', 'Whichever tenant the ticket factory chooses by default.', 'The default may change or produce foreign records.', 'A fixed ticket ID copied from development.', 'That ties the test to external data.'],
            ['What does assertRedirect alone prove?', 'The response redirected to a location if one was asserted.', 'The response alone does not prove the intended state change.', 'The correct ticket was archived.', 'The persisted transition needs its own assertion.', 'The application issued exactly one database query.', 'The redirect does not record query count.'],
            ['Which assertion should follow the foreign tenant’s request?', 'The target ticket still has its original archive state.', 'A denial is only safe when the forbidden effect did not occur.', 'Another test still runs afterward.', 'Test order is unrelated to ticket state.', 'The current tenant has at least one ticket.', 'That does not prove what happened to the target.'],
            ['Why choose an HTTP feature test here?', 'It exercises the route, policy, and actual persistence path together.', 'The observed failure can occur between these components.', 'Because it guarantees every edge case of the policy is covered.', 'The fixture still determines which cases are covered.', 'Because unit tests cannot run without seeded production data.', 'Unit tests can use independent fixtures.'],
        ],
        ['Sketch the fixture and assertions for one authorized ticket archive and one cross-tenant denial.', 'Create a known unarchived ticket associated with one tenant, then act as its authorized member and assert that ticket is archived. For a separate isolated fixture, act as another tenant and assert the expected denial and unchanged target record.'],
        ['Describe a check that detects suite-order dependence in archive tests.', 'Run each example alone and alongside tests using other tickets. Repeat in a different or parallelized order with isolated data. Avoid asserting global counts that depend on unrelated fixtures.'],
        ['Feature test' => 'A test that drives the application through a real framework boundary.', 'Factory state' => 'Explicit fixture attributes representing a named business condition.', 'Database isolation' => 'Reset behavior preventing other tests from changing the fixture’s assumptions.', 'Durable assertion' => 'A check of what the application actually persisted.'],
    ),
    'track-exam:laravel-artisan' => $exam(
        'artisan',
        'An Artisan command is a user interface for terminal callers and automation. Its signature defines inputs, and its exit code tells automation whether the operation succeeded.',
        'Make a repair command preview affected rows and signal failure with a nonzero exit status.',
        <<<'PHP'
protected $signature = 'orders:repair {account}';
public function handle(): int
{
    $this->repair->apply($this->argument('account'));
    return self::SUCCESS;
}
PHP,
        ['Make the account argument validated and explicit.', 'Add a dry-run option that uses the same selection as the write path.', 'Map domain failures to a useful console message and a nonzero exit status.'],
        'Automation can distinguish completion from failure. A dry run lists affected account rows without changing them.',
        'An operator may run a command repeatedly after a timeout. Scope and safe retry behavior are part of its contract.',
        'Add {--dry-run} to the signature. Validate the target account, call shared selection logic for previews, and apply changes only outside preview. Return failure when the intended work is incomplete.',
        ['Use Laravel’s console tests to assert the message and exit code for invalid input.', 'Load a fixture and assert dry-run does not modify it while the normal command applies exactly the selected changes.'],
        "php artisan exports:retry {batch} is invoked by automation. It returns 0 even when the batch does not exist. A new --dry-run option should show how many eligible records would be retried.",
        [
            ['What should an unknown batch return to the caller?', 'An error message and a nonzero exit status.', 'Automation can detect that the requested operation was not performed.', 'Exit zero with an empty line.', 'The workflow might mistake the failure for success.', 'The count of all other batches.', 'That does not help identify the bad batch argument.'],
            ['Which guarantee should --dry-run provide?', 'It uses the same selection but triggers no write or queued work.', 'A useful preview describes the real candidate set without changing state.', 'It retries a sample job to see what happens.', 'That has side effects.', 'It parses only the command name.', 'It needs to select the intended records.'],
            ['Where should the selection of retryable exports live?', 'In shared application logic used by both command modes.', 'There is one source of truth for the eligible records.', 'In two different queries copied into every command branch.', 'They can diverge during maintenance.', 'In the printed console labels.', 'Presentation does not determine eligibility.'],
            ['What does a safe retry require after automation loses command output?', 'A stable batch identity and logic that avoids repeating already-completed work.', 'The caller may try again after an ambiguous outcome.', 'A new random batch every time.', 'That disconnects the repeat from its first operation.', 'Ignoring persistence failures so the status stays zero.', 'That hides incomplete work.'],
        ],
        ['Design the behavior of the exports retry command for valid, missing, and preview paths.', 'Require an explicit batch. Return a nonzero failure for a missing batch. Select eligible records consistently, print them without dispatch in preview mode, and start only safe eligible retries in execution mode.'],
        ['How would you test the no-write contract and its exit status?', 'Exercise --dry-run with a known eligible item and assert the printed count and successful exit, with no durable change or queued work. Exercise an unknown batch and assert the error text and nonzero value.'],
        ['Signature' => 'The command declaration containing its name, options, and arguments.', 'Exit status' => 'The status code visible to the process that launched the command.', 'Dry run' => 'A preview that performs selection without committing changes.', 'Retry identity' => 'The stable identifier that allows repeated invocation to refer to the same work.'],
    ),
];
