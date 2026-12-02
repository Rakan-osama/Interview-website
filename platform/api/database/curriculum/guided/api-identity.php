<?php

[, $exam] = require __DIR__.'/support/php-exercises.php';
$review = static function (
    string $intro, string $goal, string $starter, array $steps, string $expected, string $hint,
    string $solution, array $verification, array $sources, string $context, array $choices, array $diagnosis, array $tests,
) use ($exam): array {
    return [
        'intro' => $intro, 'goal' => $goal, 'starter' => $starter, 'steps' => $steps, 'expected' => $expected,
        'hint' => $hint, 'solution' => $solution, 'checks' => '',
        'exercise' => ['kind' => 'artifact', 'label' => 'Review the identity integration', 'verification' => $verification],
        'sources' => array_map(static fn (string $title, string $url): array => ['title' => $title, 'url' => $url], array_keys($sources), array_values($sources)),
        'questions' => $exam($context, $choices, $diagnosis, $tests, kind: 'integration notes', language: 'text'),
    ];
};

return [
    '4-0' => $review(
        'Sanctum supports a browser session for first-party SPAs and API tokens for clients that cannot use that session. The choice follows the client and how credentials are stored and sent.',
        'Choose one supported strategy for each client and document where resource policy is enforced.',
        "Clients: same-site first-party account SPA and native mobile app\nBrowser deploy: stateful domains configured, credentialed requests enabled\nMobile deploy: no browser session available\nDraft: use the same browser session flow for both clients",
        ['The browser can use the application’s established cookie session.', 'The mobile client cannot assume that browser session is available. Choose appropriately scoped token authentication for it.', 'Authentication establishes the caller. Resource authorization still decides which account records the caller can read.'],
        'The browser uses the supported stateful SPA flow; mobile uses a scoped API token. Both routes check access to the requested resource.',
        'Separate the browser’s existing session from the native app’s authentication state.',
        "Browser SPA: Sanctum stateful cookie session with supported CSRF setup.\nNative app: Sanctum API token carried over HTTPS, with ability and revocation policy.\nBoth: explicit per-resource authorization.",
        ['Verify browser sign-in and a state-changing request using the framework’s normal CSRF flow.', 'Verify the mobile integration accepts a current scoped token and rejects a revoked one.', 'Check that an authenticated identity still gets a denial when policy denies the resource.'],
        ['Laravel Sanctum first-party SPA and API token authentication' => 'https://laravel.com/docs/12.x/sanctum'],
        'A first-party storefront SPA shares the site’s browser session. A native barcode scanner calls a small inventory API independently.',
        [
            ['Which credential fits the stated first-party SPA?', 'Its supported stateful browser session', 'The SPA can use the established cookie/session flow.', 'A token embedded in the build', 'A static credential is shared rather than tied to the signed-in person.', 'An arbitrary user ID in each request', 'A claimed ID alone does not prove identity.'],
            ['Which credential fits the independent scanner integration?', 'An individually issued, narrowly scoped API token', 'The client has no browser session and needs revocable API access.', 'A shared browser session copied to every scanner', 'That makes individual device access difficult to control.', 'No credential if the API uses JSON', 'Message format says nothing about authentication.'],
            ['What still controls access to one inventory location?', 'A server-side resource policy alongside authentication', 'A valid credential identifies the caller but location access is a separate rule.', 'Only the screen route on the client', 'Client navigation does not enforce server access policy.', 'The application theme', 'This does not affect access rules.'],
            ['A scanner’s token is revoked. What should a later inventory request with that credential do?', 'Fail authentication', 'A revoked token no longer represents a valid credential.', 'Become a browser request automatically', 'Revocation does not create a session.', 'Acquire every token ability', 'Revocation removes rather than grants access.'],
        ],
        ['Propose one flow for each client and name their shared authorization boundary.', 'Use the stateful session and supported CSRF handling for the first-party SPA. Issue a scoped, revocable token per scanner for native access. Run the location policy after authentication in both flows.'],
        ['Design a verification matrix for the two clients.', 'Exercise valid and revoked token access for the scanner and valid and unauthenticated requests for the browser. For both, check that an authenticated caller without permission is denied the location.'],
    ),
    '4-8' => $review(
        'A JWT contains claims that a verifier can trust only after validating it for the intended application. Successful signature verification does not replace issuer, audience, and lifetime checks.',
        'Turn the report API’s deployment spec into an explicit validation policy.',
        "Deployment review\nExpected issuer: company identity service\nIntended audience: reports API\nSigning policy: verifier uses the service’s trusted key set\nDraft acceptance checklist: signature valid",
        ['The trusted key and approved algorithm establish the integrity of the token under the configured signing policy.', 'The issuer and intended audience tie the claims to the application context. Lifetime checks establish whether they are current.', 'Current resource policy still determines whether a validated identity can read a particular report.'],
        'Acceptance requires a trusted signature, expected issuer, intended audience, and valid lifetime, followed by resource authorization.',
        'List what a signature proves and what application-specific restrictions remain.',
        "Use the maintained verifier with a configured issuer, audience, trusted signing keys, allowed algorithms, and bounded clock tolerance.\nReject when any required validation fails.\nApply the resource policy using the validated identity and current permissions.",
        ['Run approved fixtures with matching and nonmatching issuers and audiences.', 'Use a fixed clock to check current and expired credentials.', 'Validate the resource access decision independently of credential validity.'],
        ['JWT Best Current Practices' => 'https://www.rfc-editor.org/rfc/rfc8725.html'],
        'A verifier for a scheduling API uses the trusted corporate key set. Approved test fixtures have outcome markers for signature, issuer, audience, and expiry.',
        [
            ['Why should the API require its own audience?', 'A credential must be intended for the receiver deciding whether to accept it', 'Signature validity does not identify the intended service.', 'The audience contains the private signing key', 'It is a claim about recipients.', 'Audience removes the need for expiration', 'Audience and lifetime answer different questions.'],
            ['Which algorithm policy should the verifier use?', 'The application’s approved verifier configuration', 'Acceptance should follow trusted policy.', 'An unrestricted choice determined solely by received metadata', 'Received metadata is not the verifier’s trust policy.', 'Whichever algorithm makes verification fastest', 'Speed alone does not establish signing assurance.'],
            ['What makes expiry tests repeatable?', 'A controlled test clock and documented tolerance', 'The test can pick exact instants around the expiry boundary.', 'Waiting until a real token expires during tests', 'That introduces timing dependence.', 'Removing expiry validation in every run', 'That would skip the behavior being tested.'],
            ['The integration report says signature valid, issuer matches, audience matches, and expired beyond tolerance. What should happen?', 'Reject the credential', 'All required checks must pass.', 'Accept because the signature is good', 'An expired credential fails the acceptance policy.', 'Grant a temporary elevated permission', 'Expiry failure cannot establish additional permission.'],
        ],
        ['Which fields and inputs should a maintained JWT library receive for this service?', 'Configure expected issuer, audience, approved algorithms, trusted keys, and modest clock tolerance before validating. Obtain permission from a separate resource policy after verification.'],
        ['Describe fixtures demonstrating that valid signature alone is insufficient.', 'Begin with a trusted, current credential for this audience. Use approved test fixtures where issuer, audience, or lifetime fails one at a time and assert rejection for each.'],
    ),
    '4-9' => $review(
        'OAuth authorizes delegated access. OpenID Connect adds an authentication layer and provides an identity result. A client should choose the token that matches the operation it needs.',
        'Review a sign-in integration and map the identity and API access responsibilities to their intended token types.',
        "Client: first-party scheduling app\nFlow: supported authorization code with PKCE\nIdentity operation: establish the signed-in user\nAPI operation: list permitted schedule entries\nDraft mapping: send the ID token to the schedule API as its access credential",
        ['The authorization-code flow gets tokens without using the user’s password inside the scheduling app.', 'OpenID Connect provides an ID token for the client to validate when establishing identity.', 'The schedule API expects an access token intended for it and independently authorizes the requested operation.'],
        'The client validates the ID token for sign-in and the schedule API validates and authorizes its own access credential.',
        'Ask whether the operation needs to establish a client-side sign-in or authorize access to a resource server.',
        "Use the provider’s supported authorization-code integration with PKCE.\nValidate the OIDC sign-in response for this client using a maintained library.\nUse the schedule API’s intended access token to call it and evaluate resource permissions separately.",
        ['Check provider integration fixtures for successful sign-in and denial of a mismatched identity result.', 'Verify the API accepts its specified access credential and denies requests outside allowed scope.', 'Test expired or declined grants independently of the application’s own session lifecycle.'],
        ['OAuth 2.0 Security Best Current Practice' => 'https://www.rfc-editor.org/rfc/rfc9700.html', 'OpenID Connect Core' => 'https://openid.net/specs/openid-connect-core-1_0.html'],
        'A project dashboard uses a provider for sign-in and calls a separate project API. The supported token response includes id_token and access_token.',
        [
            ['Which token represents authentication to the OIDC client?', 'The validated ID token', 'It carries the provider’s identity result for that client.', 'Any string returned by the API', 'An arbitrary response is not a sign-in assertion.', 'The request’s outer JSON envelope', 'The envelope does not establish identity.'],
            ['Which token should the project API expect as its access credential?', 'An access token intended for the project API', 'The API enforces its own accepted credential and permissions.', 'The ID token meant for the dashboard client', 'The identity response and resource authorization serve different audiences.', 'The user’s application password', 'The API integration does not need to collect it.'],
            ['What is a benefit of using the supported provider library?', 'The protocol validation rules can be configured and applied consistently', 'Integration correctness depends on verified protocol details.', 'The application can skip authorization afterward', 'Resource access still requires a policy.', 'Tokens never expire', 'Library choice does not remove lifetime policy.'],
            ['A user signs in successfully but lacks project read permission. What should the project API do?', 'Deny the resource operation', 'Authentication alone does not grant project permission.', 'Allow it because the user exists', 'Identity and resource access are separate.', 'Silently grant project ownership', 'No change in ownership is implied.'],
        ],
        ['Explain how sign-in and resource calls use separate trust decisions.', 'Validate the OIDC identity result against the dashboard client configuration and establish its session. Present an appropriately scoped access token to the project API. The API validates the access credential and checks project policy.'],
        ['Design two integration tests that catch confusing identity and access.', 'Prove sign-in is established only after a valid identity result. Separately verify a resource request is allowed only with the API’s intended credential and project permission.'],
    ),
];
