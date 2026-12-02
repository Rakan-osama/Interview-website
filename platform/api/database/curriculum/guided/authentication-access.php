<?php

$review = require __DIR__.'/support/artifact-exercise.php';
$lab = require __DIR__.'/support/design-lab.php';
$auth = ['Laravel authentication' => 'https://laravel.com/docs/12.x/authentication'];
$policies = ['Laravel authorization policies' => 'https://laravel.com/docs/12.x/authorization'];
$sessions = ['OWASP session management' => 'https://cheatsheetseries.owasp.org/cheatsheets/Session_Management_Cheat_Sheet.html'];

return [
    '47-0' => $review(
        'Authentication establishes who is making a request. Object authorization decides whether that user can perform this action on this object now. Resolve the resource within trusted tenant scope and check the action’s policy and state.',
        'Design an order cancellation check that protects other users and completed orders.',
        "Ava belongs to tenant 4 and owns pending order 81.\nOrder 82 in tenant 4 belongs to another user.\nTenant 9 has a distinct order 81.\nDelivered orders cannot be canceled by customers.",
        ['Identify which tenant comes from trusted request context.', 'Apply ownership and state rules to the intended object and action.', 'Design a positive and three distinct denial cases.'],
        'Ava can cancel her pending order in tenant 4. Other-owner, other-tenant, and delivered cases remain unchanged.',
        'An order ID may locate a record only after the application establishes who and which tenant the lookup is for.',
        'Use a tenant-scoped order lookup and action policy. Preserve current state and apply the mutation under a suitable transaction where state can race. Keep denials consistent with the product’s resource-disclosure policy.',
        ['Verify the allowed result and exact persisted state.', 'Check another user in the same tenant separately from another tenant.', 'Assert a denied operation produces no order or downstream effect.'],
        $policies,
        'A signed-in employee can view orders belonging to their account, but only account managers may cancel pending orders. Other accounts can use the same public order suffix.',
        [
            ['What represents trusted scope for the lookup?', 'The authorized account associated with the authenticated request', 'A public suffix alone can identify records in different accounts.', 'The account identifier passed in the request without membership validation', 'A requester can be authenticated without that account permission.', 'All users with the same role title globally', 'Roles still have object and tenant scope.'],
            ['Which action check is needed for cancellation?', 'Current manager authority on that order and a cancellable state', 'View permission and cancellation have separate rules.', 'Only proof the employee ever viewed an order', 'Reads do not grant mutations.', 'Only that a pending order with that suffix exists anywhere', 'The guard must apply to the scoped resource.'],
            ['Which comparison isolates role authorization?', 'Try the same pending order as an authorized manager and a read-only employee in that account', 'The account and state stay fixed while the role changes.', 'Compare a manager on a pending order and an employee on a delivered order', 'Both role and state differ.', 'Compare two similarly named accounts without checking roles', 'That does not isolate the requested condition.'],
            ['What should be checked after denied cancellation?', 'Order state and side effects remain unchanged', 'A denial response alone does not prove nothing was written.', 'Status code only, even if a cancellation record exists', 'That would miss the core invariant.', 'Only that an empty response body is returned', 'Formatting does not show correctness of the mutation boundary.'],
        ],
        ['Write the application decision path for cancellation.', 'Authenticate, resolve trusted account and order, authorize the action and current state, and use a guarded write. Return the documented denial without creating effects when any rule fails.'],
        ['Which matrix covers scope and state without conflating them?', 'Use one valid manager and pending order, then independently vary tenant, role, and status. Inspect durable state and emitted effects after all denied cases.'],
        label: 'Scope an authenticated order action',
    ),
    '47-1' => $review(
        'Password verification is one authentication step. If policy requires MFA, keep the flow in a restricted challenge state until it succeeds. Regenerate the session identifier when establishing authenticated privilege and configure safe transport and logging.',
        'Trace a login from anonymous session to MFA challenge to full account access.',
        "Browser begins with anonymous session ID anon-1.\nPassword verification passes.\nAccount requires MFA for full access.\nReports endpoint requires complete authentication.\nAudit needs the login outcome, never password or challenge values.",
        ['Identify what privileges exist before and after MFA.', 'Specify session rotation and previous-session handling at authentication boundaries.', 'Design safe audit data and verify the browser session configuration.'],
        'Reports are denied while MFA is incomplete. Full authentication uses a regenerated session ID and records a useful non-secret audit event.',
        'Password success can establish the next challenge without granting all logged-in privileges.',
        'Use the established framework authentication and challenge flow, regenerate identifiers on privilege change, and apply intended cookie and expiry policy. Log only reviewed event fields.',
        ['Assert password success alone cannot enter the protected route.', 'Verify successful MFA completes login and regenerates the session identifier.', 'Check audit output excludes synthetic secret and challenge markers.'],
        $auth + $sessions,
        'A staff account requires MFA. Password verification passed and the browser has not finished its challenge. An audit stream records stage transitions.',
        [
            ['Should the browser access a fully authenticated reporting route now?', 'No, the route requires completion of the MFA challenge', 'Password success alone does not satisfy this policy.', 'Yes, because the browser already has a session', 'A session can represent anonymous or incomplete authentication.', 'Yes, if the request comes from the same browser tab', 'Tab identity does not replace MFA.'],
            ['Which state change needs session identifier regeneration under the policy?', 'Establishing authenticated privilege', 'The new privilege must belong to a renewed session identity.', 'Opening the anonymous sign-in screen only', 'That is not the privilege transition being protected.', 'Changing the read-only report sort field', 'Sorting does not elevate privilege.'],
            ['What should the audit include?', 'Outcome, safe account or correlation identity, and applicable stage', 'It supports investigation without disclosing credentials.', 'The challenge response for verification later', 'The audit does not need secret verification material.', 'A full session cookie for joining events', 'That exposes the session credential.'],
            ['Which test separates incomplete mode from completed authentication?', 'Call the same protected route after password-only and after successful MFA', 'The actions are identical except for completed authentication.', 'Only verify the MFA route renders', 'It does not prove access enforcement.', 'Only inspect callback logging after a failed password', 'That is an earlier independent branch.'],
        ],
        ['Describe the login stages and their permissions.', 'Anonymous can start login. Verified password may create a short-lived restricted challenge. Complete MFA before establishing full privilege and rotate the session identifier. Record safe stage outcomes.'],
        ['Which test checks a security property independently of UX?', 'After entering the challenge stage, call the protected endpoint directly in the test. Confirm denial until completion, then verify the new session works and the old identity lacks full privilege.'],
        label: 'Complete privilege checks before establishing the session',
    ),
    '47-2' => $review(
        'A password reset challenge is short-lived, purpose-bound, and single-use. Also protect its stored representation, use a consistent public request response, and decide which active sessions or credentials are revoked after a completed reset.',
        'Make two simultaneous uses of one reset challenge produce one password change.',
        "Account has two active browser sessions.\nA reset challenge is valid for 20 minutes and stored in a protected form.\nTwo requests submit the same issued challenge concurrently.\nProduct requires revocation of all previous browser sessions after success.",
        ['Describe how the challenge is issued and scoped.', 'Bind valid consumption and password change in an appropriate atomic boundary.', 'Specify publicly safe error messages and the intended revocation effect.'],
        'One request changes the password and consumes the challenge. The other cannot change it again. Old browser sessions are revoked according to policy.',
        'A validity check followed later by an unguarded update can be observed as valid by multiple requests.',
        'Use the framework’s established reset provisions with safe token storage, bounded lifetime, uniform initiation response, and enforced one-time redemption. Verify concurrency and apply current session revocation policy.',
        ['Request a reset for existing and absent test accounts and compare public behavior.', 'Race two redemptions of one challenge and check one successful change.', 'Verify expired challenges and old sessions cannot authenticate after the applicable event.'],
        ['Laravel password reset' => 'https://laravel.com/docs/12.x/passwords', 'OWASP forgot password guidance' => 'https://cheatsheetseries.owasp.org/cheatsheets/Forgot_Password_Cheat_Sheet.html'],
        'A password-reset endpoint validates a challenge, then calls a separate unguarded process that replaces the password and deletes the challenge. Product requires one successful use at most.',
        [
            ['What is the missing guarantee?', 'Atomic or otherwise equivalent single-consumption protection across competing redemptions', 'Two reads can initially observe a challenge that is still available.', 'A longer expiry to reduce concurrent requests', 'A longer lifetime does not serialize redemption.', 'A readable token in log entries for support', 'Log access should not expose reset credentials.'],
            ['What does purpose binding constrain?', 'The challenge’s account and authorized action', 'It narrows what the proof can change.', 'Only the account identity, letting the same challenge authorize any sensitive action for it', 'Account scope alone does not restrict how the token may be used.', 'Only the challenge expiration timestamp', 'Expiry is separate from intended purpose.'],
            ['What should a public reset-request response avoid?', 'Disclosing whether the supplied account exists', 'The request flow should not leak account existence through its response.', 'Giving any user-facing feedback at all', 'A consistent helpful message is possible.', 'Removing every internal audit field', 'Safe restricted audit context can still be appropriate.'],
            ['Which regression verifies one-time consumption?', 'Submit two concurrent uses and verify exactly one durable password change and no further valid redemption', 'It exercises the check/write race in the contract.', 'Open the same reset form twice before submitting', 'Opening a form alone does not consume a challenge.', 'Only verify a new code can be issued for another account', 'That is a separate operation.'],
        ],
        ['Write the safe reset contract from request through completed effect.', 'Respond consistently, issue and store a protected short-lived account-bound challenge, validate and consume it once with the intended password update, and revoke sessions as required.'],
        ['Give one boundary and one concurrent verification.', 'Attempt redemption exactly at expiry, then race independent uses of a fresh challenge. Confirm one successful effect, previous sessions behave according to policy, and audit avoids secrets.'],
        label: 'Make password reset single-use and revocable',
    ),
    '47-3' => $review(
        'Cookies work well for first-party browsers using established session support and CSRF protections. Nonbrowser API clients may need scoped bearer credentials. Evaluate how credentials are transmitted and stored, plus requirements for expiry, revocation, and independent clients.',
        'Choose access flows for a first-party dashboard and a deployed automation agent.',
        "Dashboard and API share a first-party deployment.\nBrowser users need normal session sign-out and protected mutations.\nAutomation needs read-only invoice access without an interactive browser.\nOperations needs to revoke each independently.",
        ['Compare automatic cookies and explicit authorization for the two clients.', 'Identify appropriate browser mutation and token-storage protections.', 'Define expiry and independent revocation tests.'],
        'Use a supported scoped browser session and a separately managed machine credential for the stated automation. Each has its own lifecycle and required controls.',
        'Start with the client, required authority, and applicable risk rather than assuming a token format settles the whole design.',
        'Use established framework sessions for the first-party dashboard and an approved scoped machine access flow for automation. Enforce object policy, secure handling, expiry, and revocation at the server.',
        ['Confirm browser uses appropriate protected cookie settings and CSRF validation.', 'Verify automation can read but cannot mutate invoices.', 'Revoke one credential and confirm the independent other client still works.'],
        ['Laravel Sanctum SPA and token authentication' => 'https://laravel.com/docs/12.x/sanctum'] + $sessions,
        'An internal dashboard logs in humans. A service runs nightly invoice downloads with no browser. The company requires independent access revocation and no automation write permission.',
        [
            ['Which choice fits the dashboard under these stated conditions?', 'Server-managed browser session with secure cookie handling and CSRF protection', 'It fits first-party browser identity and managed sign-out.', 'An unrestricted long-lived token placed in every page’s source', 'It broadens storage exposure and authority.', 'A shared automation credential copied into every browser', 'It removes independent user identity and revocation.'],
            ['Which credential best fits the automation’s permission requirement?', 'A separately managed credential restricted to invoice reads', 'It can be rotated and revoked independently.', 'Each user’s browser cookie copied to the nightly job', 'It does not represent appropriate scoped automation identity.', 'A global full-access service key', 'The job needs only one narrow capability.'],
            ['How do you test independent revocation?', 'Revoke one specific credential and exercise both its denial and the other client’s continued access', 'It verifies distinct lifecycle identities.', 'Verify only that the revoked credential is denied', 'The other client may have been revoked too.', 'Verify only that automation works while a browser session exists', 'That does not exercise either revocation path.'],
            ['What does using an API token fail to establish on its own?', 'Safe storage and an enforced expiration, scope, and revocation policy', 'The representation does not enforce its lifecycle by itself.', 'That the API can receive an authorization header', 'Header support is a protocol detail, not the cited lifecycle gap.', 'That the GUI has a database session table', 'Automation does not depend on that implementation.'],
        ],
        ['Propose the two lifecycle flows and their enforcement boundaries.', 'Use a supported protected browser session for humans and independently stored scoped machine credentials for the job. Check scope and object permission on every relevant request and verify rotation and revocation.'],
        ['Which authorization verification should complement token revocation tests?', 'Use a valid automation read credential on a write endpoint, expecting denial and unchanged state. Verify the same credential still reads an eligible invoice.'],
        label: 'Choose access transport and credential scope by client',
    ),
    '47-4' => $lab(
        'A queued worker runs later. If the contract requires current authority, preserve the trusted actor and tenant identity and check their current permission before any sensitive effect. A saved boolean from enqueue time cannot reflect later revocation.',
        'Prevent an export job from running after membership changes.',
        ['Run the queued export with a valid membership, then after removal.', 'Resolve permission from the current tenant and actor record.', 'Verify another tenant or missing actor cannot inherit approval.'],
        'Starter allows export after membership is revoked. Fixed denies it while a currently authorized member still succeeds.',
        'The saved job contains the identity needed to look up permission again.',
        <<<'PHP'
function mayExport(array $job, array $access): bool
{
    return $job['allowedWhenQueued'];
}
$job = ['tenant' => 4, 'actor' => 12, 'allowedWhenQueued' => true];
$before = mayExport($job, [4 => [12 => true]]);
$revoked = mayExport($job, [4 => [], 9 => [12 => true]]);
echo json_encode([$before, $revoked]), PHP_EOL;
PHP,
        "return \$job['allowedWhenQueued'];",
        "return (\$access[\$job['tenant']][\$job['actor']] ?? false) === true;",
        ['Current valid permission allows export' => '$before', 'Revoked tenant denies even if another tenant allows' => '!$revoked', 'Missing context fails closed' => '!mayExport($job, [])', 'Explicit denial is respected on retry' => '!mayExport($job, [4 => [12 => false]])'],
        $policies + ['Laravel queued job lifecycle' => 'https://laravel.com/docs/12.x/queues'],
        'An administrator queues a private report. Membership is revoked after submission and product policy requires current authorization at execution. The job can retry at least once.',
        [
            ['Which facts should the durable job preserve?', 'Trusted report, actor, and tenant identity for current lookup', 'These identify the authoritative permission to check.', 'Only a serialized snapshot saying the actor was allowed', 'That cannot represent later revocation.', 'The full original browser session and headers', 'The worker needs narrow trusted context, not credentials.'],
            ['When should current permission be checked?', 'Before each still-pending sensitive execution under the chosen policy', 'A retry can occur after an authority change.', 'Only on the original web page', 'Worker execution occurs later.', 'Only after publishing the archive', 'The effect would already happen.'],
            ['Does an active role for the same person in another tenant allow this job?', 'No, the report and permission must match the job’s trusted tenant', 'The required authority is scoped to the relevant data.', 'Yes, role names grant permission globally', 'Equal role labels in different tenants are distinct authority.', 'Yes, if the other tenant has a similar display name', 'Display names do not establish membership.'],
            ['Which test catches a retry using stale permission?', 'Queue while authorized, revoke before execution, and run the same payload again', 'It exercises permission changes after intent was recorded.', 'Only execute while permission stays enabled', 'Both implementations may allow it.', 'Only check that a job was placed on the queue', 'No sensitive effect is verified.'],
        ],
        ['Define current versus snapshot authority and choose one for this job.', 'Current authority means checking the matching tenant and actor before the effect. Snapshot authority preserves an explicitly granted earlier decision. This workflow requires current checks on all pending attempts.'],
        ['What should the regression inspect beyond the worker result?', 'Verify no archive, download grant, or notification containing the report appears after revocation, and exercise the legitimate authorized path separately.'],
    ),
];
