<?php

$lab = require __DIR__.'/support/design-lab.php';
$review = require __DIR__.'/support/artifact-exercise.php';
$auth = ['Laravel authentication, guards, and providers' => 'https://laravel.com/docs/12.x/authentication'];
$policy = ['Laravel gates and policies' => 'https://laravel.com/docs/12.x/authorization'];

return [
    '13-0' => $review(
        'The guard decides how this request acquires an authenticated user. The provider retrieves the user and verifies credentials against the configured source. Neither name determines what the user may do.',
        'Assign the authentication mechanism, identity source, and permission check for a browser and a separate API client.',
        "Browser: existing session-based support dashboard.\nAPI client: presents a revocable integration credential.\nExisting user records: stored in the accounts database.\nReview: protected support operations also need permissions.",
        ['Choose supported session authentication for the browser and the project’s supported token guard for the independent API client.', 'Configure a provider or token lookup appropriate to the identity source. Confirm route middleware selects the intended guard.', 'Keep the action authorization in policy rather than inferring it from the guard name.'],
        'Each route authenticates through its documented mechanism and independently checks support permissions.',
        'Separate how identity is established, where it comes from, and what the actor may do.',
        'Configure the browser session guard and the API’s supported token flow explicitly. Confirm they resolve the intended accounts and apply resource or action policies after authentication.',
        ['Exercise a supported authenticated request through each route.', 'Confirm a request without the appropriate credential remains unauthenticated.', 'Verify a signed-in viewer without the required permission does not run the support action.'],
        $auth + $policy,
        'An app has customer sessions and a separate API integration. A developer assumes that using a guard named staff grants the publish ability to any user it resolves.',
        [
            ['What responsibility belongs to the guard?', 'Establish how a request is authenticated', 'It defines the mechanism for resolving an authenticated principal.', 'Grant every resource permission', 'Permissions are independently evaluated.', 'Sort users in the database', 'Storage query details belong elsewhere.'],
            ['What responsibility belongs to a user provider?', 'Retrieve users and validate credentials for its identity store', 'It connects the guard’s authentication flow to persisted identity.', 'Grant the publish ability directly from the route name', 'Route names are not authorization.', 'Determine which HTML template renders', 'That is presentation.'],
            ['Where should a publish permission be evaluated?', 'At the action’s authorization boundary', 'The actor still needs the required ability for the resource.', 'Only in the string naming the guard', 'The guard name does not enforce it.', 'Only when writing audit logs', 'The decision must precede the effect.'],
            ['The staff guard authenticates a viewer who lacks publish permission. Should publishing run?', 'No', 'Having an authenticated principal does not grant the operation.', 'Yes, because staff is the guard name', 'That name is not a permission.', 'Only after making the viewer anonymous', 'An anonymous request does not establish staff permission.'],
        ],
        ['Design configuration and route checks for the two clients.', 'Declare the session and API authentication mechanisms in the applicable configuration and middleware. Use their intended identity sources and apply the required action policies to the resolved principal.'],
        ['What integration cases should pass before rollout?', 'Exercise both supported credentials, missing or invalid credentials, and an authenticated but unauthorized operation. Check the resulting identity and whether each protected action executed.'],
        label: 'Draw the authentication and authorization boundaries',
    ),
    '13-1' => $lab(
        'Successful login establishes a new authenticated session. Rotate the session identifier at that boundary while preserving approved session data needed by the workflow.',
        'Use the framework session API to rotate the identifier only when the simulated authentication result is successful.',
        ['The fixture uses an in-memory Laravel session store and a trusted test result.', 'The starter marks the session as signed in but does not change its identifier.', 'Call the supported regenerate operation on success. In a real logout flow, log out the guard, invalidate the session, and regenerate the CSRF token.'],
        'Starter keeps the same identifier on success. Fixed rotates it.',
        'Add the session lifecycle step after the successful authentication decision.',
        <<<'PHP'
require __DIR__.'/vendor/autoload.php';

use Illuminate\Session\ArraySessionHandler;
use Illuminate\Session\Store;

function login(Store $session, bool $verified): bool
{
    if (!$verified) { return false; }
    $session->put('signed_in', true);
    return true;
}
$session = new Store('exercise', new ArraySessionHandler(60));
$session->start();
$session->put('language', 'en');
$before = $session->getId();
$accepted = login($session, true);
$separate = new Store('exercise', new ArraySessionHandler(60));
$separate->start();
$secondBefore = $separate->getId();
$declined = login($separate, false);
echo $before === $session->getId() ? 'identifier unchanged' : 'identifier rotated', PHP_EOL;
PHP,
        "    \$session->put('signed_in', true);", "    \$session->regenerate();\n    \$session->put('signed_in', true);",
        ['Successful login rotates identifier' => '$accepted && $before !== $session->getId()', 'Authenticated marker set' => '$session->get("signed_in") === true', 'Expected workflow data preserved' => '$session->get("language") === "en"', 'Rejected login stays unauthenticated' => '!$declined && $separate->get("signed_in") === null', 'Rejected login does not enter success lifecycle' => '$secondBefore === $separate->getId()'],
        $auth + ['Laravel session ID regeneration' => 'https://laravel.com/docs/12.x/session#regenerating-the-session-id'],
        'A browser login succeeds. Later the person signs out. The team needs a repeatable test of both session lifecycle transitions.',
        [
            ['Which framework operation belongs after successful authentication?', 'Regenerate the session identifier', 'Successful login changes the lifecycle of the session.', 'Persist the supplied password in the session', 'The session should not need the password.', 'Remove every validation rule', 'That is unrelated to session transition.'],
            ['Which logout action removes the authenticated session state?', 'Log out through the guard and invalidate the session', 'This ends the current authenticated session rather than only hiding the UI.', 'Hide the account button', 'That is not a server-side state change.', 'Keep the authenticated marker indefinitely', 'That would preserve the session identity.'],
            ['What should a test assert beyond the success response?', 'The expected principal is present and the identifier was rotated', 'Both session state and lifecycle behavior are observable.', 'Only that an HTML redirect occurred', 'Redirects do not prove session changes.', 'A hard-coded identifier copied from another test', 'Session identifiers should differ instead of being hard-coded.'],
            ['If credential verification fails, what should the success branch do?', 'Nothing; the caller remains unauthenticated', 'The successful transition requires verified credentials.', 'Set the authenticated marker anyway', 'That ignores the authentication decision.', 'Treat the visitor as a different user', 'No valid identity was established.'],
        ],
        ['Sketch the normal login and logout flows using framework helpers.', 'Authenticate through the configured guard and regenerate the session on verified success. On logout, call the guard logout, invalidate the session, and regenerate the CSRF token. Keep sensitive credentials out of session data.'],
        ['Which integration assertions verify both transitions?', 'Capture the session ID before login, then assert authenticated identity and a different ID after success. Log out, verify the session no longer identifies that user, and verify protected routes require a new authenticated session.'],
    ) + ['exercise' => [
        'kind' => 'fixture', 'fileName' => 'session-lifecycle.php',
        'requirements' => 'Save in a Laravel 12 project root with Composer dependencies installed. The fixture uses an in-memory Laravel session store.',
        'runCommand' => 'php session-lifecycle.php',
    ]],
    '13-2' => $review(
        'A policy organizes decisions for a resource and action. A gate is useful for broader abilities without their own model. The endpoint still has to ask for the relevant decision.',
        'Choose the correct policy or gate for editing a report and opening a support dashboard.',
        "Action A: edit one resolved tenant report.\nAction B: open the internal support dashboard.\nInputs: authenticated actor, server-resolved tenant, and report for action A.",
        ['Edit depends on a particular report, so a report policy can evaluate update.', 'Dashboard access has no model in this design, so a named gate can express the broader ability.', 'Resolve resource scope first and use a deny-by-default matrix for each action. Check that a rejection leaves state unchanged.'],
        'Report editing checks the in-scope report policy; dashboard access checks its named ability.',
        'Decide whether each operation has a resource-specific subject.',
        'Authorize update against the resolved report using its policy. Define a dashboard ability with a gate. Keep the relevant check on every supported entry point before protected behavior.',
        ['Verify the actor/report/action combinations allowed by the policy.', 'Confirm an authenticated actor with a denied ability cannot trigger the protected work.', 'Ensure changing a dashboard permission does not implicitly grant report editing.'],
        $policy,
        'A content app has per-article editing and a global maintenance panel. It uses an authenticated principal in both workflows.',
        [
            ['Which evaluation fits per-article update?', 'A policy decision for the resolved article', 'The outcome can depend on the particular resource.', 'A global ability with no article context only', 'The resource-specific rule needs the article.', 'A screen label reading edit', 'Labels do not enforce permission.'],
            ['Which evaluation fits a maintenance panel without a model?', 'A named gate for the panel ability', 'The decision can be defined for the broader action.', 'A foreign key from the panel to every article', 'The panel has no resource subject here.', 'Only the HTTP method', 'Method selection does not express actor permission.'],
            ['Why use a test matrix rather than a single happy-path check?', 'Different actor, action, and resource combinations should yield different authorized outcomes', 'One successful case gives no evidence of denials.', 'Policy functions cannot have tests otherwise', 'They can, but a matrix covers the meaningful boundaries.', 'A denial must always return success', 'That hides outcome semantics.'],
            ['The actor can open maintenance but cannot update the article. What should an update request do?', 'Stop before modifying the article', 'The maintenance permission does not imply article update.', 'Update because any permission is enough', 'The request needs the specified ability.', 'Change the article owner automatically', 'That is a different action.'],
        ],
        ['Explain where to perform both checks in an application with a web and queued entry point.', 'Resolve trusted identity and resource context at each applicable boundary, enforce the correct policy or gate before effects, and preserve the outcome via the action’s contract.'],
        ['Give tests that verify deny-by-default behavior.', 'Test a permitted and a denied case per operation. Use a principal with maintenance permission but no article update permission and assert the maintenance result does not change the article update decision.'],
        label: 'Match each action to its permission decision',
    ),
    '13-3' => $lab(
        'A role groups abilities. An action should ask whether its ability is granted, because roles can evolve or share a permission.',
        'Recognize the rename ability from the central role map instead of a hard-coded role name.',
        ['Both editor and lead are granted rename in this exercise.', 'The starter recognizes only lead, so its decision disagrees with the central map.', 'Read the ability from the role mapping. An actual resource policy should also check scope or ownership when those affect the decision.'],
        'Starter denies the editor action. Fixed recognizes the editor’s explicit grant.',
        'Match the required ability rather than one role name.',
        <<<'PHP'
function canRename(string $role, array $grants): bool
{
    return $role === 'lead';
}
$grants = ['editor' => ['rename'], 'lead' => ['rename', 'approve'], 'viewer' => ['read']];
echo canRename('editor', $grants) ? 'allowed' : 'denied', PHP_EOL;
PHP,
        "return \$role === 'lead';", "return in_array('rename', \$grants[\$role] ?? [], true);",
        ['Editor grant recognized' => 'canRename("editor", $grants)', 'Lead grant recognized' => 'canRename("lead", $grants)', 'Viewer denied' => '!canRename("viewer", $grants)', 'Unknown role has no implicit grant' => '!canRename("unknown", $grants)', 'Removal of grant takes effect' => '!canRename("lead", ["lead" => ["approve"]])'],
        $policy,
        'BillingViewer and FinanceEditor can both read invoices, but only FinanceEditor has invoice.adjust. Resource policies must also enforce organization scope.',
        [
            ['Which check should read access ask for?', 'The invoice.read ability and resource rule', 'The behavior is shared by both roles, and scope still applies.', 'Whether the role is exactly FinanceEditor', 'That would reject another authorized role.', 'The ability to adjust', 'Read and adjust are separate actions.'],
            ['Where should role-to-ability mappings be kept?', 'In an explicitly managed central mapping or permission store', 'Policy consumers can rely on one defined set of grants.', 'In HTML titles across multiple pages', 'That is presentation rather than an authority.', 'In a duplicate rule at every caller', 'Independent copies can drift.'],
            ['What should happen after revoking an ability?', 'Update or invalidate any cached grants used by the policy', 'The policy needs current permission state.', 'Preserve the cached authorization permanently', 'That would disregard the revoked grant.', 'Delete unrelated invoice records', 'Data removal is not required to revoke permission.'],
            ['BillingViewer is in the right organization and requests invoice.adjust. What should happen?', 'Deny the adjustment', 'The role grants read rather than adjust.', 'Allow it because organization scope passed', 'Scope alone does not provide the required ability.', 'Allow if the viewer has opened an invoice previously', 'Viewing does not confer adjustment permission.'],
        ],
        ['Design the ability checks without hard-coding role labels in business operations.', 'Map roles to explicit abilities centrally, ask for the required ability, and combine it with the resource scope and policy. Define how a permission change reaches any caches.'],
        ['Which cases prove the two permission dimensions?', 'Give two different roles invoice.read and verify both can read in scope. Verify only the role with invoice.adjust can adjust, and verify a grant does not authorize work outside its organization.'],
    ),
    '13-4' => $review(
        'Password reset is a limited lifecycle, from issuing proof of control to consuming it and changing the password. Use the supported broker rather than inventing the token flow.',
        'Design one reset request response and single-use completion behavior.',
        "Draft: show different text depending on whether the email exists. Keep a usable reset grant indefinitely even after success.\nRequirements: familiar response for legitimate users, bounded reset lifetime, and one successful use.",
        ['Return generic user-facing reset-request feedback for known and unknown addresses.', 'Let the framework’s broker handle issuance and verification. Apply expiry and rate limits for the operation.', 'Consume the grant after a successful reset, avoid disclosing it in logs, and decide how existing sessions are revoked.'],
        'Only a current valid grant can reset the password, and a successful reset consumes it.',
        'Separate information available to the requester from proof the application checks.',
        'Use the supported password broker with a short configured lifetime, generic request feedback, rate limits, and single-use completion. Review URL handling, logs, and the policy for existing sessions.',
        ['Verify outward request feedback is generic in both account cases.', 'Assert valid, expired, and consumed reset states produce the intended results.', 'Check application logs do not expose reset credentials.'],
        ['Laravel password reset broker and customization' => 'https://laravel.com/docs/12.x/passwords'],
        'A production review considers reset request responses, token lifetime, and handling after a successful password change.',
        [
            ['What should ordinary reset request feedback disclose about account existence?', 'Use the same generic feedback', 'That preserves a useful flow without exposing internal account decisions.', 'Always publish whether the account exists', 'The user-facing response does not need that detail.', 'Return the reset grant directly in the response', 'The credential should use the supported delivery channel.'],
            ['Which service should issue and validate the reset proof?', 'The maintained framework broker', 'It implements the supported lifecycle and configuration.', 'A custom plaintext value saved forever', 'That conflicts with limited proof of control.', 'A role label in a browser cookie', 'A role label does not prove access to the reset channel.'],
            ['What operational detail belongs outside logs?', 'Reset credentials and sensitive URL contents', 'They can confer temporary reset authority.', 'A generic request completion metric', 'A non-sensitive metric can be useful.', 'The count of rejected expired requests', 'Aggregate counts can support monitoring.'],
            ['The reset was completed successfully. How should the same grant behave later?', 'It should be rejected as consumed', 'The proof is for one successful reset only.', 'It should remain reusable indefinitely', 'That violates the stated lifecycle.', 'It should immediately create a new grant', 'A new reset requires its own issuance.'],
        ],
        ['Design the reset workflow and identify boundaries the test suite should cover.', 'Use the broker with generic request responses and bounded issuance. Verify a current grant before changing the password, consume it on success, and handle related sessions under a documented policy.'],
        ['Propose a regression for expiration and single use.', 'Use controlled time to verify valid and expired grants. Complete one valid reset, replay the consumed grant, and assert only the first attempt updates the password.'],
        label: 'Review the reset lifecycle',
    ),
    '13-5' => $review(
        'A token ability states what that credential is permitted to request. The account, membership, and resource policy can change while the credential still exists.',
        'Apply current account and resource decisions in addition to the token’s declared ability.',
        "Credential: currently valid with report:read.\nAccount: active.\nLast month: service had membership in workspace Q.\nNow: service membership in Q was removed.\nOperation: request a report from Q.",
        ['First resolve the valid token and check the credential ability.', 'Resolve current account and workspace membership. Prior permission does not establish current permission.', 'Apply resource policy at use time. Revoke credentials when their lifecycle requires it and make denial observable without logging secrets.'],
        'The request to workspace Q is denied because current membership is missing despite the token ability.',
        'The token’s declared ability and the resource’s current permission answer different questions.',
        'Check token validity and required ability, then enforce current principal state, workspace membership, and report policy. Implement revocation through the trusted credential store.',
        ['Verify valid token, required ability, current membership, and matching resource can succeed.', 'Remove membership and verify subsequent access is denied.', 'Revoke the credential and verify it no longer authenticates a request.'],
        ['Laravel Sanctum token abilities and revocation' => 'https://laravel.com/docs/12.x/sanctum#token-abilities'] + $policy,
        'An integration token has asset:read. The actor remains active, but access to project P was removed while access to Q remains.',
        [
            ['Which condition does asset:read represent?', 'A capability of that credential', 'The credential scope is one part of the permission decision.', 'Guaranteed access to every project', 'Project permissions still apply.', 'The owner ID of all assets', 'An ability label does not identify resources.'],
            ['Where must the application look for P access now?', 'The current project membership and resource policy', 'Membership can change after token issuance.', 'Only the historical permissions in the issuance log', 'The runtime decision needs current state.', 'A screenshot of the old workspace list', 'Client evidence is not the authority.'],
            ['What does explicit token revocation change?', 'That credential no longer authenticates', 'Revocation terminates the credential’s validity.', 'All account memberships automatically disappear', 'Credential status and memberships are separate.', 'Every report is physically removed', 'Data retention is unrelated to token validity.'],
            ['What is the expected decision for reading P with the valid but insufficient token context?', 'Deny access to P', 'Current project membership is missing.', 'Allow all projects because asset:read exists', 'The ability is insufficient without resource permission.', 'Remove access to Q automatically', 'The separate current Q permission can remain valid.'],
        ],
        ['Describe a complete authorization flow for machine credentials.', 'Resolve the credential and active principal, require the operation ability, apply fresh membership and resource policy, and log a safe outcome. Define how credentials are revoked and how permission cache entries expire.'],
        ['Which matrix checks all independent boundaries?', 'Test a valid scoped request; missing ability; removed membership; denied resource; and revoked token. Verify every rejected path avoids returning or changing protected resource data.'],
        label: 'Evaluate current access, not just the token label',
    ),
];
