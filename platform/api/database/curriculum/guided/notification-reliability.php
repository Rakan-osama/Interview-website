<?php

$lab = require __DIR__.'/support/design-lab.php';
$review = require __DIR__.'/support/artifact-exercise.php';
$notify = ['Laravel notifications' => 'https://laravel.com/docs/12.x/notifications'];
$ses = ['Amazon SES event publishing' => 'https://docs.aws.amazon.com/ses/latest/dg/monitor-using-event-publishing.html'];
$retry = ['AWS Builders’ Library retry and jitter guidance' => 'https://aws.amazon.com/builders-library/timeouts-retries-and-backoff-with-jitter/'];

return [
    '50-0' => $review(
        'Send an order confirmation only for a committed order. A transactional outbox stores order and intended notification in the same commit, so a rollback leaves neither and a crash after commit leaves work the worker can recover.',
        'Repair a confirmation flow in two distinct failure windows.',
        "Flow A sends mail while its order insert is in a transaction. The transaction later rolls back.\nFlow B commits the order, then plans to enqueue mail. Process crashes before enqueue.\nRequirement: one recoverable intent per committed confirmation.",
        ['Trace what goes wrong before and after the order commit.', 'Place the durable notification intent in the same transaction as the order.', 'Define the semantic identity and asynchronous delivery boundary.'],
        'Rolled-back orders have no committed intent. Committed orders have a recoverable intent even if their request process exits.',
        'Moving a transient call after commit solves ordering but does not make the remaining action durable.',
        'Commit order and uniquely keyed outbox intent together. Deliver from committed records outside the order transaction and use a stable event, recipient, and channel identity for retries.',
        ['Inject rollback and verify no deliverable intent or outgoing call.', 'Commit then stop before any worker runs and verify recoverability.', 'Replay a delivery and verify the same logical intent identity.'],
        ['Microsoft transactional outbox design' => 'https://learn.microsoft.com/en-us/azure/architecture/databases/guide/transactional-out-box-cosmos', 'Laravel jobs and database transactions' => 'https://laravel.com/docs/12.x/queues#jobs-and-database-transactions'] + $notify,
        'A ticket request writes ticket state, then calls a mail provider before committing. The ticket insert is rolled back after provider acceptance. Another design dispatches a job after commit from memory only.',
        [
            ['Which failure affects the first design?', 'A customer can receive confirmation for a rolled-back ticket', 'The provider effect is outside the local transaction.', 'The email necessarily rolls back with the ticket', 'The provider already accepted it independently.', 'The ticket cannot later fail because mail succeeded', 'Local DB work can still roll back.'],
            ['Which failure affects the second design?', 'A process crash can lose in-memory work after the ticket commits', 'Durable intent has not been recorded.', 'The transaction automatically commits a mail intent', 'The proposal keeps it only in memory.', 'The email can only speak about a rolled-back ticket', 'It might instead be absent for a committed one.'],
            ['Which values identify the logical confirmation?', 'The ticket event, recipient, and delivery channel', 'These distinguish valid separate notifications from retries.', 'The worker’s start timestamp alone', 'It changes across attempts.', 'Only the email template name', 'Many different tickets need the same template.'],
            ['When should provider work run?', 'Outside the order transaction, from recoverable committed intent', 'It does not hold business locks through provider latency.', 'Before durable order state exists', 'The intent might describe a failed request.', 'Only after deleting the outbox record', 'A crash could lose the only evidence of unpaid work.'],
        ],
        ['Explain why each proposed placement fails and give a durable timeline.', 'Sending inside can notify a rollback; calling from transient memory afterward can lose a committed notification. Write the outbox together with the order, then deliver asynchronously from committed state.'],
        ['Which tests demonstrate safe recovery?', 'Roll back a test ticket and observe zero intents. Commit another, then interrupt delivery startup. Resume the worker and verify it finds the one durable notification.'],
        label: 'Commit a confirmation intent with the order',
    ),
    '50-1' => $review(
        'Provider acceptance means the provider took responsibility for processing the send request. A delivery event usually says the recipient’s mail server accepted it. Neither proves the recipient read it. Bounce and complaint feedback are separate verified outcomes.',
        'Read an acceptance, delayed delivery, and complaint timeline.',
        "10:00 provider accepts message M7.\n10:01 no delivery callback yet.\n10:04 provider reports delivery to recipient server.\n10:20 provider reports a complaint.\nCallbacks can be repeated.",
        ['Label the strongest evidence available at each time.', 'Specify how to handle verified callbacks without repeating effects.', 'Apply the applicable suppression policy without resending just because a callback was delayed.'],
        'Track accepted and delivered independently, record the complaint once, and apply the defined future suppression rule. Missing early feedback does not trigger a blind resend.',
        'The absence of a callback is not a verified provider failure.',
        'Store stable message and callback identities, authenticate incoming events, preserve the provider’s actual outcome and timing, and apply idempotent state and suppression policies.',
        ['Delay callback and verify no unsolicited retry.', 'Deliver callback twice and verify one state effect.', 'Inject a complaint and verify appropriate suppression plus safe diagnostics.'],
        $ses + $notify,
        'The provider accepted a message request and returned message ID P17. No delivery callback has arrived yet. A later verified bounce for P17 then arrives twice.',
        [
            ['What does the initial acceptance establish?', 'The provider accepted the processing request', 'Recipient delivery is not yet confirmed.', 'The message definitely reached an inbox', 'A later bounce can show it did not reach the receiving server.', 'The user opened it', 'Request acceptance does not observe reading.'],
            ['What should missing feedback alone trigger?', 'The documented waiting, lookup, or reconciliation policy', 'Unknown feedback does not justify a fresh send automatically.', 'A new send every minute until callback appears', 'It can deliver repeated messages.', 'An immediate permanent bounce classification', 'There is no bounce evidence yet.'],
            ['How should the duplicate bounce be handled?', 'Record its logical effect once after verification', 'Transport replay should not duplicate suppression or counters.', 'Reset message state to accepted again on each replay', 'It discards the verified later outcome.', 'Create a different message ID to store the bounce', 'The bounce belongs to P17.'],
            ['What may a delivery callback still leave unknown?', 'Whether a particular person actually opened or read the message', 'Recipient server acceptance is not personal receipt evidence.', 'Whether the callback mentions a message identity', 'The stated provider can report P17.', 'Whether the request was ever submitted to a provider', 'The acceptance already provides that evidence.'],
        ],
        ['Describe an event model that supports accepted, delivered and bounced.', 'Track the original message and verified provider events separately. Derive status under explicit rules, deduplicate outcome effects, and report exactly what each stage establishes.'],
        ['What recovery would you test for missing callback and later verified bounce?', 'Delay feedback and verify the configured lookup or waiting behavior. Then deliver the bounce twice and confirm one final classification and matching suppression effect.'],
        label: 'Interpret notification delivery evidence by stage',
    ),
    '50-2' => $lab(
        'A retry policy classifies outcomes. Temporary throttling may merit bounded backoff, while a definitive invalid recipient does not. Apply the deadline, provider rules, per-recipient suppression and a shared rate budget.',
        'Retry only explicitly transient provider outcomes in a deterministic model.',
        ['Run throttled, unavailable, invalid-recipient and uncertain timeout outcomes.', 'Replace the wide retry condition with an explicit list of eligible failures.', 'Verify the model stops after the configured attempt cap.'],
        'Starter retries invalid recipients and unknown outcomes. Fixed retries throttled and unavailable results only while attempts remain.',
        'An unknown result needs reconciliation, which is a different path from an ordinary retry in this fixture.',
        <<<'PHP'
function shouldRetry(string $outcome, int $attempt): bool
{
    return $outcome !== 'accepted' && $attempt < 3;
}
foreach (['accepted', 'throttled', 'unavailable', 'invalid-recipient', 'unknown'] as $outcome) {
    echo $outcome, ': ', shouldRetry($outcome, 1) ? 'retry' : 'stop', PHP_EOL;
}
PHP,
        'return $outcome !== \'accepted\' && $attempt < 3;',
        'return in_array($outcome, [\'throttled\', \'unavailable\'], true) && $attempt < 3;',
        ['Transient types may retry' => 'shouldRetry("throttled", 1) && shouldRetry("unavailable", 2)', 'Permanent failure not repeated' => '!shouldRetry("invalid-recipient", 1)', 'Unknown follows own policy' => '!shouldRetry("unknown", 1)', 'Accepted and exhausted attempts are not repeated' => '!shouldRetry("accepted", 1) && !shouldRetry("throttled", 3)'],
        $retry + $ses,
        'A sender receives temporary throttling, permanent invalid recipient, and uncertain timeout after submit in different jobs. The service can query delivery state for existing message IDs.',
        [
            ['Which outcome fits a standard bounded retry?', 'Temporary throttling when the deadline and provider rules permit', 'It can clear after a suitable wait.', 'Permanent invalid recipient for the identical address', 'Repeating the same destination cannot repair that failure.', 'Accepted submission with a verified provider identity', 'It does not need another send.'],
            ['What should an uncertain post-submit timeout do?', 'Use the documented lookup or same-identity recovery rules', 'It may already represent an accepted message.', 'Always send again with a new identity', 'This may duplicate delivery.', 'Always mark as a permanent recipient bounce', 'No bounce has been established.'],
            ['Why use jitter along with backoff?', 'To spread retries across workers after a correlated failure', 'Delays without variation can align retry traffic.', 'To ensure no retry needs request bounds', 'Deadline and attempt caps still apply.', 'To turn permanent responses into temporary ones', 'Classification stays independent.'],
            ['Which condition should stop regular attempts even for throttling?', 'The configured attempt or elapsed budget is exhausted', 'Retry work must remain bounded.', 'The server has just recorded an initial throttling result', 'Such a result can be eligible under policy.', 'A different recipient has already received a message', 'That alone does not exhaust this logical operation.'],
        ],
        ['Classify each provider outcome and define limits.', 'Retry transient throttle or service unavailability with bounded jitter and rate budgets. Suppress permanent destination failures. Reconcile ambiguous post-submit attempts under the original identity.'],
        ['Which test proves the system does not harm recipients during recovery?', 'Use a fake permanent error and verify it never repeats, then simulate a transient outage across many messages and check jitter, rate and deadline bounds.'],
    ),
    '50-3' => $review(
        'Local uniqueness can ensure one logical send intent while a provider still sees multiple attempts. An accepted send can be followed by a lost response. An external exactly-once claim needs matching provider guarantees and a specified scope.',
        'Evaluate a delivery guarantee given an email provider without documented deduplication.',
        "One local outbox intent per recipient and template.\nWorker submits provider request.\nProvider accepts but response disappears.\nProvider contract has no documented idempotency or lookup for ambiguous requests.",
        ['State which effect the local unique constraint covers.', 'Explain why the provider outcome remains uncertain.', 'Choose how to communicate and handle residual duplicate versus missing-send risk.'],
        'The service guarantees one local logical intent. External send remains uncertain after the lost response, and any retry policy must account for possible duplicate or missed delivery.',
        'Specify the boundary and evidence before promising exactly once.',
        'Use a durable identity for local work. Prefer a provider contract with supported dedupe or lookup when the outcome demands it. Otherwise document bounded recovery behavior and residual risk.',
        ['Inject acceptance with a lost response and inspect retry outcomes.', 'Confirm local intent cannot be duplicated by other triggers.', 'With a provider fake that supports dedupe, assert replays use the same key and scope.'],
        $ses + $retry,
        'A single local reminder operation is protected by a unique key. Its provider receives a request but the worker loses the connection before any result. The provider has no documented deduplication for this API.',
        [
            ['What exactly does the local key protect?', 'Creation of one logical reminder intent in local storage', 'It does not constrain arbitrary external provider work.', 'The recipient will read exactly one reminder', 'Neither local state nor provider acceptance establishes reading.', 'No provider request will ever be retried', 'A local intent can have multiple attempts.'],
            ['What dilemma exists after the timeout?', 'Retry could duplicate an accepted send; stopping could omit a send that never occurred', 'The result is missing and the provider offers no resolution mechanism in this scenario.', 'Both actions guarantee precisely one external result', 'No evidence supports that guarantee.', 'The timeout proves only stopping is safe and successful', 'A lost response cannot settle delivery.'],
            ['What would improve recoverability if available?', 'Provider support for a documented stable dedupe key or result query', 'It helps observe or constrain external effects.', 'A larger number of local unique indexes', 'Local storage cannot independently enforce remote behavior.', 'An immediate retry with varied message contents', 'It may create further distinct external operations.'],
            ['What should the product record about a missing response?', 'The unresolved outcome and the approved next action', 'It gives downstream work and operators accurate state.', 'Definitely sent or definitely failed without evidence', 'Either can be incorrect.', 'A new reminder unrelated to the original operation', 'That loses the connection needed for safe recovery.'],
        ],
        ['Explain the delivery claim you can make given the provider contract.', 'One durable local intent can be enforced. External email cannot be claimed exactly once after ambiguous outcomes without suitable provider guarantees. Document the selected recovery policy and limitations.'],
        ['Design a test that exposes the remaining provider risk.', 'Allow provider acceptance and hide the response. Run the approved retry or reconciliation policy and observe both scenario outcomes, confirming local uniqueness and how external duplicate risk is bounded.'],
        label: 'Scope exactly-once claims to actual guarantees',
    ),
    '50-4' => $review(
        'Purpose determines which notification rule applies. Marketing, purchase receipts, and required security alerts can have separate consent and channel policies. Apply the policy on the server using a trusted purpose and current preferences.',
        'Resolve preference decisions for campaigns, receipts and account security alerts.',
        "Account has opted out of email promotions.\nEmail receipts are requested for purchases.\nProduct policy sends critical sign-in alerts independently over the approved channel.\nWorker stores only minimal suppression reason and category in operational logs.",
        ['Assign each notification a trusted provider-independent purpose.', 'Determine which user and channel preferences apply per category.', 'Write audit evidence that cannot reveal message contents or tokens.'],
        'Promotional email is suppressed. The qualifying receipt and security alert follow their specified separate paths and record only safe outcomes.',
        'A single global marketing preference cannot determine all necessary event categories.',
        'Classify purpose at intent creation, enforce current category and channel rules near delivery, and keep critical policies explicit. Log a safe suppression reason, and avoid placing secret links or content in diagnostics.',
        ['Verify marketing opt-out blocks a campaign job.', 'Verify the same user receives an eligible receipt and qualifying alert under the stated policy.', 'Assert suppression diagnostics omit addresses and secret message payloads where not needed.'],
        $notify + ['NIST Privacy Framework' => 'https://www.nist.gov/privacy-framework'],
        'A product has SMS marketing opt-out, email receipt opt-in, and an independently defined security challenge flow. Jobs can wait long enough for preferences to change.',
        [
            ['What should a promotional SMS check at send time?', 'The current purpose-specific SMS preference and applicable policy', 'The queued decision can become stale and channels have different settings.', 'The user’s email receipt preference', 'It belongs to another category and channel.', 'Only whether a previous promotional send succeeded', 'Prior delivery does not establish current permission.'],
            ['What governs the security challenge?', 'Its separate verified product and credential-delivery rule', 'It cannot be treated as marketing merely because it uses a channel.', 'Whichever preference flag was written most recently', 'Recency does not identify applicable purpose.', 'Marketing opt-out applied as the sole policy for every challenge', 'The stated product separates these concerns.'],
            ['Which log record is appropriate for suppression?', 'A safe intent ID, purpose, channel, and categorized reason', 'It preserves reviewable behavior without storing message secrets.', 'A copy of the entire provider payload', 'It may include unnecessary personal or secret data.', 'The most recent verified challenge code', 'The log has no need for credential material.'],
            ['Which test detects using a snapshot from enqueue?', 'Queue a campaign job, change the consent setting, then run the same job', 'The current policy should be applied when required.', 'Submit a receipt with the same preferences throughout', 'It does not exercise the changed state window.', 'Only check that the preferences screen saved a value', 'That does not verify delivery policy.'],
        ],
        ['Describe the place where purpose and consent are decided.', 'Set a trusted purpose in domain code, resolve current category/channel preferences where the product requires, apply independent security policies, and audit safe delivery or suppression outcomes.'],
        ['Name a three-case preference regression.', 'Suppress opted-out SMS marketing after a change, deliver an approved email receipt, and verify the separately allowed security message under its own policy without logging secret content.'],
        label: 'Apply notification preferences by category and channel',
    ),
];
