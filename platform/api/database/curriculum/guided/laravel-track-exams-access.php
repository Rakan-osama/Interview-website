<?php

$exam = require __DIR__.'/support/laravel-track-exam.php';

return [
    'track-exam:laravel-authentication' => $exam(
        'authentication',
        'An authentication guard determines how Laravel identifies the caller. A provider supplies the users. Browser sessions and personal API tokens represent different ways of holding an authenticated identity.',
        'Make a web login renew session identity and handle web and API clients through their intended guards.',
        <<<'PHP'
if (Auth::attempt($credentials)) {
    return redirect()->intended('/account');
}
// The session identifier is the same before and after login.
PHP,
        ['Identify where the credentials become an authenticated session.', 'Regenerate the session after authentication succeeds.', 'Decide how a first-party browser and an independent CLI should prove identity.'],
        'A successful browser login changes the session identifier. The authenticated account resolves correctly, and failed credentials create no logged-in identity.',
        'The fact that a login produced a redirect is weaker evidence than the session and identity before and after.',
        'After a successful browser Auth::attempt, regenerate the session before redirecting. Use the browser session for first-party web authentication and deliberately scoped tokens for independent API clients when appropriate.',
        ['Capture the test session ID before and after a successful login and assert it changed.', 'Verify one failed credential flow and one revoked independent token flow return no authenticated user.'],
        "The team provides a first-party SPA and a separate automation client. Browser credentials use a web guard and user provider. Revocation should stop the automation client without logging the person out of the SPA.",
        [
            ['What fits independent revocation for automation?', 'Issue a separately revocable API token for the automation client.', 'The credential has its own lifecycle apart from the browser session.', 'Share the current browser session identifier.', 'The credentials would be coupled.', 'Store the user’s plaintext password in automation.', 'That identity secret is too broad for separate revocation.'],
            ['What is the provider responsible for?', 'Retrieving the user record for the authentication mechanism.', 'User retrieval and credential context are distinct configuration concerns.', 'Choosing whether an account can edit each invoice.', 'That belongs to authorization.', 'Rendering the failed login view.', 'Presentation is independent of user retrieval.'],
            ['What should a browser session logout do?', 'Log the user out, invalidate the session, and regenerate the CSRF token.', 'The prior authenticated state should no longer be usable.', 'Delete all API tokens for the user unconditionally.', 'That has wider impact than browser logout.', 'Remove only the welcome message.', 'That leaves the authenticated identity intact.'],
            ['What happens to an explicitly revoked automation token on the next token-authenticated request?', 'The request cannot authenticate with that token.', 'The persisted token identity is no longer accepted.', 'Only its browser session gets renamed.', 'The browser session is independent.', 'The request silently becomes the most recent browser user.', 'The client must present its own valid credentials.'],
        ],
        ['Design distinct login and revocation flows for the first-party SPA and the automation client.', 'Use the first-party stateful session flow with the intended CSRF protections. Give automation its own scoped token. Revoke that token by identity and keep the user’s browser session independent.'],
        ['Describe a test proving token revocation is effective and isolated.', 'Present a valid automation token and record an authenticated result. Revoke the token and repeat the request expecting it to fail authentication. Verify the existing browser cookie still reaches the web account.'],
        ['Guard' => 'The mechanism Laravel uses to authenticate a request.', 'User provider' => 'The strategy used to retrieve an authenticatable user.', 'Session regeneration' => 'Issuing a fresh authenticated session identifier at the login boundary.', 'Token revocation' => 'Making one issued API credential invalid independently of other credentials.'],
    ),
    'track-exam:laravel-authorization' => $exam(
        'authorization',
        'Authentication identifies the user. A policy answers whether that user may take a specific action on a specific resource. Roles and token abilities are inputs to that decision.',
        'Protect an invoice update so team roles cannot grant access to records from another team.',
        <<<'PHP'
public function update(User $user, Invoice $invoice): bool
{
    return $user->role === 'manager';
}
PHP,
        ['List the user, operation, and invoice data the policy needs.', 'Add the requirement that the user manages the invoice’s own team.', 'Verify both positive and negative cases through the real update route.'],
        'A manager can modify an invoice in their own team. A manager for another team cannot cause a write.',
        'A shared role name does not identify the tenant the role applies to.',
        'Authorize update with the Invoice policy at the server boundary. Confirm the user has the required permission in the particular invoice’s team and preserve explicit denials.',
        ['Execute the intended update as a manager of the owning team and assert the new data was saved.', 'Repeat as a manager of an unrelated team and as a viewer in the owning team and verify the invoice remains unchanged.'],
        "An authenticated client submits a change to a billing plan. It has the billing:write token ability. The user is a workspace A owner, while the requested plan belongs to B. Some routes hide inaccessible plan IDs.",
        [
            ['What does billing:write by itself establish?', 'That the token passed the named ability check.', 'The model and tenant decision must still be evaluated.', 'That the client may modify every plan.', 'The ability does not grant ownership.', 'That the plan belongs to the token’s user.', 'The authorized resource needs a policy check.'],
            ['Which facts should PlanPolicy use for the update decision?', 'The authenticated user, target plan, and their workspace membership and permission.', 'Permissions must be scoped to the actual resource.', 'Only the submitted workspace_id from the request.', 'An input field does not prove membership.', 'Only the existence of a write-enabled token.', 'The token may still belong to an unrelated user.'],
            ['What can Laravel use when the policy intentionally hides denied resource IDs?', 'A denial represented as Not Found.', 'A policy may use denyAsNotFound when that is the endpoint contract.', 'A successful response with a fake plan.', 'That produces misleading results.', 'An unhandled runtime exception.', 'Failure should be intentionally mapped.'],
            ['Which assertion is critical after a denied billing write?', 'No plan data or associated business side effects changed.', 'The authorization gate must precede effects.', 'The browser cannot display the edit button.', 'An API caller can submit directly.', 'A test invoice exists in the database.', 'That does not verify the denied write.'],
        ],
        ['Design the policy boundary for a plan update by token or browser session.', 'Authenticate the caller, require the appropriate token ability for token clients, then evaluate the policy against the actual plan and membership. Deny through the endpoint’s selected 403 or hiding-404 contract before starting side effects.'],
        ['Build a minimal decision matrix for the plan update.', 'Exercise an authorized owner, an owner from a different workspace, a viewer from the correct workspace, and a token missing the relevant ability. Assert status and persistence for each attempt.'],
        ['Policy' => 'A class grouping decisions about actions on a model.', 'Gate' => 'A named or model-related authorization check applied before an effect.', 'Token ability' => 'A constraint attached to a token that narrows permitted operations.', 'Tenant ownership' => 'The business relationship that identifies which workspace owns a record.'],
    ),
    'track-exam:laravel-storage' => $exam(
        'filesystem',
        'A filesystem disk defines where Laravel reads and writes files. File visibility and object ownership are separate. Downloads should check ownership before returning a file or issuing a temporary URL.',
        'Replace a public access path with a private, authorized download for uploaded invoices.',
        <<<'PHP'
$path = $request->file('invoice')->store('invoices', 'public');
return Storage::disk('public')->url($path);
PHP,
        ['Identify how a URL derived from the public disk is exposed.', 'Store the upload on a private disk and relate its key to a verified account.', 'Check ownership before the application issues a download response.'],
        'The invoice has a retrievable private object key, and only the owning account can obtain a download through the intended application boundary.',
        'An object key is a storage identifier. It does not itself establish whether a requester is allowed to obtain the object.',
        'Validate the upload, use the private disk with a generated path, and persist the storage key with the owning record. Serve the response after an authorization check or issue a short-lived URL when the configured disk supports it.',
        ['Test private file existence on the configured disk and verify the app did not publish a static URL.', 'Assert both permitted and denied download paths and exercise cleanup on an abandoned upload.'],
        "A private report is stored at reports/7/r913.pdf. An endpoint issues a signed download URL after looking up report ID. Account 9 guesses the report ID, which belongs to account 7. The disk supports temporary URLs.",
        [
            ['Which check should occur before issuing the temporary URL?', 'Authorize the requester against the owning report record.', 'The URL may be sufficient to fetch the object until expiry.', 'Only check the object’s PDF extension.', 'File type is irrelevant to ownership.', 'Only confirm the bucket is private.', 'That does not protect a URL issued to an unauthorized caller.'],
            ['What should the database store for future retrieval?', 'A generated storage key and the owning report identity.', 'The application can resolve the current disk policy after authorization.', 'A temporary URL as the permanent identifier.', 'The URL eventually expires.', 'Only the full user-entered upload name.', 'Names can collide and are not durable access identities.'],
            ['How should a preview test verify unauthorized access?', 'Check a foreign caller receives no signed URL or file body.', 'The denial must block both supported access paths.', 'Verify that the HTML button is hidden.', 'The endpoint might still issue a URL.', 'Verify account 7 can fetch its file.', 'This covers only the success case.'],
            ['What should cleanup check before deleting old temporary objects?', 'An authoritative object lifecycle or reference and a retry-safe deletion policy.', 'Age alone can remove active objects.', 'Delete everything whose filename includes an account number.', 'Naming does not identify abandoned state.', 'Delete archived objects before checking ownership.', 'That can remove legitimate user data.'],
        ],
        ['Design a private report download flow with short-lived URLs.', 'Load the report record through the authorized account scope, check the action, and ask the correct filesystem disk for a short-lived URL tied to that report’s stored key. Return an appropriate failure without issuing a URL for a missing or foreign record.'],
        ['How do you verify authorized use, expiration, and cleanup with a test fixture?', 'Check an owner receives the expected object before expiry and a foreign account receives no URL. Use the real URL-signing mechanism in an integration test for expiry. Verify cleanup removes only unreferenced temporary records and objects.'],
        ['Disk' => 'A Laravel filesystem configuration for a specific storage target.', 'Object key' => 'A storage-relative identifier for an object.', 'Private visibility' => 'A storage policy that prevents ordinary public access.', 'Temporary URL' => 'An expiring access link issued through an authorized path.'],
    ),
];
