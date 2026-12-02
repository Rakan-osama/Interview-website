<?php

$lab = require __DIR__.'/support/design-lab.php';
$review = require __DIR__.'/support/artifact-exercise.php';
$approval = ['OWASP transaction authorization' => 'https://cheatsheetseries.owasp.org/cheatsheets/Transaction_Authorization_Cheat_Sheet.html'];
$constraints = ['PostgreSQL constraints' => 'https://www.postgresql.org/docs/current/ddl-constraints.html'];

return [
    '53-0' => $lab(
        'Approval authorizes an exact submitted operation. Freeze its parameters or assign immutable versions. The executor verifies its current request matches the approved version and business fields before producing an effect.',
        'Reject a refund if its approved amount changed before execution.',
        ['Run the original 2500-cent payload and an edited version.', 'Bind approval to version and reviewed data, not just request identity.', 'Verify currency and order identity changes also fail.'],
        'Starter accepts any payload with the same request ID. Fixed only accepts the exact approved version and fields.',
        'The approval key must describe which operation was approved and what it would do.',
        <<<'PHP'
function canExecuteRefund(array $reviewed, array $current): bool
{
    return $reviewed['id'] === $current['id'];
}
$approved = ['id' => 21, 'version' => 1, 'amount' => 2500, 'currency' => 'EUR', 'order' => 701];
$changed = array_replace($approved, ['version' => 2, 'amount' => 12500]);
echo json_encode([canExecuteRefund($approved, $approved), canExecuteRefund($approved, $changed)]), PHP_EOL;
PHP,
        "return \$reviewed['id'] === \$current['id'];",
        'return $reviewed === $current; // The fixture uses a canonical field order and validated types.',
        ['Approved version executes' => 'canExecuteRefund($approved, $approved)', 'Changed version and amount rejected' => '!canExecuteRefund($approved, $changed)', 'Currency substitution rejected' => '!canExecuteRefund($approved, array_replace($approved, ["currency" => "USD"]))', 'Order substitution rejected' => '!canExecuteRefund($approved, array_replace($approved, ["order" => 702]))'],
        $approval,
        'A reviewer approves update R17 v3 to refund USD 70 on order 11. Before execution the maker edits the request into v4 on order 12 with the same amount.',
        [
            ['Why can the existing approval not authorize v4?', 'It is bound to the reviewed version and order, both of which changed', 'Equal amounts alone do not preserve authorization.', 'It applies because the request ID is still R17', 'A request identity can have different proposed versions.', 'It applies because no currency changed', 'Other covered parameters also matter.'],
            ['Which persistence choice supports exact comparison?', 'Retain an immutable approved payload version or its canonical fingerprint', 'The executor has a stable reference to reviewed facts.', 'Keep only the latest editable request body', 'The previous approved facts may be lost.', 'Retain only the approver’s current role', 'That does not show which contents were reviewed.'],
            ['Which effect fits the changed request?', 'Require new review under policy before execution', 'New business parameters need fresh authorization.', 'Execute then request retroactive approval automatically', 'The unapproved effect would already exist.', 'Replace the recorded old fingerprint with the new one', 'That falsely changes what the reviewer approved.'],
            ['Which additional test checks same version with divergent payload?', 'Submit a mismatched protected field with the same version number and verify the execution guard denies it', 'Version and bound payload checks defend different assumptions.', 'Verify one identical replay after successful execution only', 'That does not address field mismatch.', 'Compare generated PDF titles for different versions', 'That does not observe the effect boundary.'],
        ],
        ['Name the immutable facts and explain how an edit changes approval state.', 'Bind request, version, target, currency, amount, and relevant policy fields. An edit creates a new reviewable version and the executor denies any mismatch with the prior authorization.'],
        ['Describe a regression that shows approval can never drift to another order.', 'Approve a real test payload, modify only target order afterward, and invoke the actual executor. Assert denial and no refund effect.'],
    ),
    '53-1' => $review(
        'A vote records a reviewer decision. The execution intent represents one operation that may become eligible when quorum is met. Guard exactly one transition and durable effect even if two eligible decisions arrive together.',
        'Prevent overlapping approval requests from creating duplicate execution work.',
        "Adjustment A needs two independent reviewers.\nOne approved vote already exists.\nTwo more valid votes arrive concurrently.\nTwo workers both observe that quorum will be met.\nOnly one adjustment execution is allowed.",
        ['Separate durable decisions from the execution identity.', 'Define where quorum and the actionable-state check are evaluated.', 'Commit the one local transition and intent under a unique effect rule.'],
        'Both eligible votes follow vote policy, but a single execution intent and one subsequent business effect are recorded.',
        'The identity of a decision and the identity of the executable action have different scopes.',
        'Persist distinct authorized votes. Atomically detect the actionable transition and commit its uniquely keyed effect or outbox. Return the existing operation on replay.',
        ['Trigger concurrent votes near the quorum boundary.', 'Verify the durable vote set and one committed intent.', 'Replay work and verify one adjustment effect remains.'],
        $approval + $constraints,
        'A purchase release needs two approvals. One already exists. Two eligible additional reviewers submit overlapping decisions, and both handlers find the request eligible to release.',
        [
            ['Which additional identity needs uniqueness?', 'The release effect for this approved request version', 'Distinct decisions may lead to the same release.', 'Only the unique reviewer decision ID', 'Those independent decisions can both be legitimate.', 'The recipient’s display name', 'It does not identify the logical effect.'],
            ['Which write should be coordinated with the guarded state transition?', 'A durable release intent or outbox effect', 'A crash after transition must not lose required work.', 'A non-durable in-memory callback only', 'It may be lost after the transaction commits.', 'An unrelated app notification before any durable state', 'It does not establish safe execution.'],
            ['Why count distinct eligible reviewers?', 'The policy requires independent judgments, not repeated votes from one actor', 'A replay must not add to quorum.', 'It removes the need for execution deduplication', 'Quorum and one-time effect enforcement are separate.', 'The role model decides no vote authorization is needed', 'Each reviewer still must be authorized.'],
            ['Which test targets the race most directly?', 'Force simultaneous valid approvals around the quorum threshold and count actual release effects', 'Both observed decisions compete for one transition.', 'Complete approvals sequentially with no threshold overlap', 'It may miss the interleaving.', 'Only count submitted votes without checking release', 'It misses the duplicated effect.'],
        ],
        ['Explain how the approval and execution records work together.', 'Record distinct authorized decisions under the requested version, evaluate quorum under a guarded transition, and commit one execution record with a semantic effect key. Execute committed work replay-safely.'],
        ['Which replay test belongs after asserting quorum?', 'Deliver the same committed intent twice and assert exactly one actual release plus the already-applied result on repeat.'],
        label: 'Create one effect when concurrent votes reach quorum',
    ),
    '53-2' => $review(
        'Approval permits an operation to attempt execution. Submission, uncertain response, and confirmed settlement are separate states. Keep the original provider operation identity until an authoritative result establishes completion.',
        'Report payout status accurately after the bank request times out.',
        "10:00 review quorum reached.\n10:01 payout approved and ready.\n10:02 worker sends operation P-52.\n10:03 bank response missing; no verified result.\nSupport dashboard currently displays paid as soon as a request is approved.",
        ['Mark which evidence establishes permission, attempted execution, and outcome.', 'Display a specific unknown or processing state until reconciliation.', 'Use the saved original reference to verify provider completion.'],
        'The dashboard distinguishes approved from submitted and unknown. It shows completed only after authoritative payout evidence.',
        'An approved action is eligible work. It is not confirmation of a separate provider action.',
        'Model approval and provider execution separately. Record attempts and stable references, keep unresolved results visible, and require evidence before any completed financial status.',
        ['Verify approved-but-unsent is not displayed as paid.', 'Inject timeout after submission and verify unknown status.', 'Reconcile a confirmed result and replay it without duplicate external effect.'],
        $approval + ['Stripe payout lifecycle' => 'https://docs.stripe.com/payouts'],
        'A support payout has full approval, but the provider request returns a timeout. Statements are available later and no confirmation currently exists.',
        [
            ['What may the app assert before sending?', 'Execution is approved under the applicable policy', 'Approval supplies authority, not external movement.', 'Funds have settled', 'There is no provider execution yet.', 'The provider has already acknowledged submission', 'The request has not been sent.'],
            ['What should the app show after the timeout?', 'An unresolved execution outcome to reconcile', 'Provider processing may or may not have occurred.', 'Guaranteed failure and immediate release of all reserved funds', 'Timeout is not definitive failure.', 'Verified settlement because approval exists', 'Approval cannot verify settlement.'],
            ['Which operation should reconciliation look up?', 'The original persisted payout reference', 'A new key would address a different action.', 'A newly created provider payout with the same amount', 'This can pay twice.', 'Any payout associated with the same approver', 'That association is not operation identity.'],
            ['What change justifies displayed completed state?', 'Verified provider evidence for the expected operation and amount', 'The outcome must be authoritative and matched.', 'A new approval for the original version', 'That still concerns authorization.', 'The fact that a retry was submitted', 'Submission does not establish completion.'],
        ],
        ['Write the key states the dashboard should represent.', 'Distinguish approved, submitted, uncertain, confirmed succeeded/settled, and verified failure where applicable. Show expected next action and link to the same operation identity.'],
        ['What integration fixture verifies confirmation does not cause a second payout?', 'Simulate accepted submission with a lost response. Later provide authoritative confirmation and replay that observation, verifying one provider operation and one completed record.'],
        label: 'Display approval and bank execution as different facts',
    ),
    '53-3' => $review(
        'A useful audit trail links who proposed and reviewed an action to the exact version, policy, decision, and eventual effect. Keep evidence references access-controlled and preserve later corrections as linked records.',
        'Reconstruct an adjustment from a weak audit entry reading only “approved”.',
        "Maker M created adjustment A90 v2.\nChecker C approved under policy P7 with a reason and protected evidence.\nWorker executed local journal J42.\nA later policy review opened correction C2.\nExisting log stores current status only.",
        ['List facts needed to connect authority to actual contents.', 'Link the resulting journal and correction without overwriting prior events.', 'Choose safe references instead of raw evidence and credentials.'],
        'A reviewer can reconstruct the exact reviewed and executed operation, who acted, and what changed afterward without exposing unnecessary private data.',
        'Audit should answer what was authorized, by whom, and what actually happened next.',
        'Append scoped lifecycle records with maker and checker identities, immutable subject version, policy, protected evidence references, reasons, and execution results. Enforce access and retention for audit stores.',
        ['Verify approved amount and executed amount cross-reference the same version.', 'Exercise a later correction that appends history.', 'Inspect logs for safe IDs and no copied secret or full evidence payloads.'],
        $approval + ['OWASP logging guidance' => 'https://cheatsheetseries.owasp.org/cheatsheets/Logging_Cheat_Sheet.html'],
        'An auditor asks why a balance change of EUR 300 was posted. The workflow contains an older approved EUR 30 proposal, a newer adjustment version, and provider execution evidence. Current state alone reads completed.',
        [
            ['Which record links permission to the actual EUR 300 change?', 'The approved immutable subject version linked to the execution record', 'It establishes what was reviewed and then applied.', 'The current completed badge alone', 'That omits authorization contents and history.', 'Only the latest provider request timestamp', 'It does not show the authorized amount.'],
            ['Why retain policy version?', 'The acceptance criteria may change after the decision', 'Later reviewers need the rules used at that time.', 'It replaces the need for reviewer identity', 'Actors and rules are separate audit elements.', 'It establishes the provider’s delivery success', 'Execution needs its own evidence.'],
            ['How should sensitive supporting evidence be handled?', 'Link a protected evidence reference accessible under scoped policy', 'Useful audit can avoid unnecessary payload copies.', 'Copy every piece into unrestricted operational logs', 'That creates an exposure path.', 'Drop all correlation for evidence once the action succeeds', 'Future review then cannot reconstruct the basis.'],
            ['What should a correction do to the original event trail?', 'Append a linked correction and keep the original evidence', 'The history includes both the original decision and later repair.', 'Rewrite the first approved amount to match the correction', 'That destroys what was actually reviewed.', 'Keep only the newest state and remove old actor references', 'The audit loses provenance.'],
        ],
        ['Write the audit fields that answer “who approved this exact action and why”.', 'Include actor identities, tenant or subject, immutable version and fingerprint, policy revision, time, reason and protected evidence reference. Link resulting effects and later corrections.'],
        ['Describe a regression showing the actual posted amount is traceable.', 'Approve one immutable fixture, execute it, append a correction, and query linked audit records. Verify original and changed effects are distinguishable and secrets are absent.'],
        label: 'Build an approval audit trail that explains the actual effect',
    ),
    '53-4' => $review(
        'Maker-checker requires server-side separation and eligibility. At decision time, check current roles, tenant and amount scope, requested version, current state, and expiry. A disabled button can explain the rule but does not enforce it.',
        'Review a high-value approval that currently relies on hiding a button from the maker.',
        "Request for tenant 7, amount 30,000.\nOnly a separate approved reviewer may decide above 20,000.\nReview expires after one hour.\nThe app has web and API entry points, both using the same operation.",
        ['Define the authenticated actor and scope checks shared by both entry points.', 'Block maker self-review, expired approvals, and invalid transitions.', 'Test direct requests and overlapping valid decisions against durable state.'],
        'Only an eligible distinct reviewer can apply a live decision, and concurrent use cannot exceed the workflow’s allowed effects.',
        'The interface may express a policy, but every route must reach the authoritative enforcement boundary.',
        'Use one server-side domain policy for scoped eligibility and separation. Validate state and expiry under a durable guard and record each decision and unique execution intent under the workflow’s rules.',
        ['Send a test request as the maker and verify denial has no effect.', 'Use a different permitted checker before and after expiry.', 'Race valid decisions and verify one execution where policy requires one.'],
        $approval + ['Laravel authorization policies' => 'https://laravel.com/docs/12.x/authorization'],
        'A maker belongs to the reviewer role in another tenant and creates an adjustment in tenant A. The UI hides approve. A valid different reviewer in tenant A requests approval exactly at the cutoff, when the review is expired.',
        [
            ['Why does the maker lack permission even if the UI can send a request?', 'Server-side separation and object-scoped reviewer policy are mandatory', 'A UI control cannot supply server authorization.', 'Their reviewer role in another tenant applies automatically', 'Role scope must match the actual resource.', 'Hidden UI alone is sufficient proof of denial', 'Another entry point can still invoke the operation.'],
            ['What is the outcome for the otherwise valid reviewer exactly at expiry?', 'Deny the expired decision under the specified boundary', 'Eligibility does not override current lifecycle guards.', 'Approve because reviewer role is enough', 'The request is no longer reviewable.', 'Reset the deadline automatically upon any attempt', 'That circumvents the fixed expiry policy.'],
            ['What should happen when two valid checkers act at once?', 'Apply the guarded transition and one-time effect rules to durable state', 'Concurrent requests still need coherent allowed outcomes.', 'Treat a browser confirmation as serialized ordering', 'Multiple clients can act independently.', 'Skip state checks for trusted users', 'Privileged callers can still race.'],
            ['Which test best proves the UI is not the sole control?', 'Call the underlying endpoint as an authenticated but ineligible maker and inspect denied effects', 'It exercises actual server authority.', 'Verify the button is hidden for the maker', 'That checks presentation only.', 'Use only a permitted checker through the UI', 'The denied server path remains untested.'],
        ],
        ['Write a server-side decision gate in plain language.', 'Authenticate, locate the scoped request, verify independent reviewer eligibility and amount limits, validate current version/state/expiry, and apply one guarded decision with safe audit.'],
        ['Describe the smallest matrix for scope, separation and lifecycle.', 'Use a valid distinct checker, the maker, a cross-tenant reviewer, and a valid checker at expiry. Then overlap two eligible decisions and check durable outcomes and effects.'],
        label: 'Enforce maker-checker through the actual application boundary',
    ),
];
