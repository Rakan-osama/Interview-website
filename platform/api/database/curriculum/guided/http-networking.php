<?php

$lab = require __DIR__.'/support/design-lab.php';
$review = require __DIR__.'/support/artifact-exercise.php';
$http = ['RFC 9110 HTTP semantics' => 'https://www.rfc-editor.org/rfc/rfc9110'];
$fetch = ['WHATWG Fetch Standard' => 'https://fetch.spec.whatwg.org/'];

return [
    '19-0' => $review(
        'A browser navigation can involve name resolution, a secure connection, an HTTP request, server work, content transfer, and rendering. Compare timings for each stage before deciding where to optimize. A reused connection changes which setup work is visible.',
        'Find the dominant delay in a synthetic network trace.',
        "Cold navigation\nDNS 0–12 ms\nConnection and TLS 12–70 ms\nRequest sent at 72 ms\nFirst byte received at 510 ms\nLast byte received at 540 ms\nApplication handler reports 30 ms of work",
        ['Compute request-to-first-byte wait and transfer duration.', 'Compare the network timeline with the handler’s own timer.', 'Choose measurements that could account for time before the PHP handler began.'],
        'Request-to-first-byte takes 438 ms and transfer takes 30 ms. Handler time alone leaves part of the waiting interval unexplained.',
        'Compare intervals that start at different boundaries before treating their values as equivalent.',
        'Use the browser timing to locate the dominant interval, then correlate with reverse proxy and application timing. Investigate routing, upstream queueing, network delay, and where each timer starts.',
        ['Compare cold and warm/reused connections.', 'Measure proxy-to-upstream and application elapsed time for the same request.', 'Verify the response body transfer time before optimizing compression.'],
        $http + ['W3C Navigation Timing' => 'https://www.w3.org/TR/navigation-timing-2/'],
        'A repeat navigation reuses its connection. DNS and connect phases add 0 ms to this trace. It spends 300 ms between request send and first byte, and 20 ms receiving the body. Handler instrumentation covers 35 ms.',
        [
            ['Which observed interval dominates?', 'Waiting for the first byte after sending the request', 'It accounts for 300 ms of the measured request.', 'DNS resolution', 'This navigation recorded no additional DNS setup.', 'Body transfer', 'Transfer took 20 ms.'],
            ['What is a reasonable interpretation of the gap from the 35 ms handler timer?', 'It includes other stages outside the handler measurement', 'Network transit, proxy work or queueing, and other server stages can take time.', 'The database definitely took all remaining time', 'The trace does not establish that.', 'The browser must have downloaded the body twice', 'The observed transfer is only 20 ms.'],
            ['Why might the connection phase be zero in the repeat case?', 'The browser reused an established connection', 'Connection setup can occur before this navigation.', 'TLS has been disabled for the origin', 'Connection reuse works with secure origins.', 'The endpoint response contained no HTML', 'Response type does not determine connection reuse.'],
            ['What would indicate body-size optimization is the first priority?', 'The measured transfer stage dominates under representative conditions', 'The suggested optimization targets the stage where time is lost.', 'The URL has several slashes', 'URL formatting provides no timing data.', 'The initial application handler is short', 'That alone does not locate the remaining delay.'],
        ],
        ['Give a procedure for investigating the first-byte gap.', 'Capture a request ID and compare browser, edge, upstream, and handler timing for the same request. Establish which boundaries each timer measures before locating the dominant wait.'],
        ['What comparison tests the benefit of connection reuse?', 'Compare a cold navigation and a repeated equivalent request under similar network conditions. Compare setup intervals separately from backend wait and transfer.'],
        label: 'Read a navigation timing trace',
    ),
    '19-1' => $review(
        'CORS controls whether browser code receives a cross-origin response under specified conditions. CSRF protection validates the intent of a credentialed state change. Keep browser response policy, authentication, and mutation authorization as distinct checks.',
        'Review a settings API for a known frontend origin and define the security checks around its update route.',
        "Approved UI: https://app.example.test\nAPI origin: https://api.example.test\nAuthentication: same-site session cookie for approved client\nMutation: update reminder preferences\nRequirement: verify the intended actor and valid CSRF token.",
        ['Describe the explicit CORS policy for the approved UI.', 'Describe the authentication, authorization, and CSRF checks required by the mutation.', 'Build tests with separate expected results for reading a response and changing preferences.'],
        'Approved frontend can read permitted responses. Invalid CSRF or authorization leaves preference state unchanged.',
        'Decide which conditions concern browser response access and which concern actual persisted mutations.',
        'Allow the required origin, methods, credentials, and headers deliberately. Keep the application’s security middleware and verify the mutation effect independently from browser CORS behavior.',
        ['Verify a legitimate browser request can update its own preferences.', 'Verify a missing token leaves the stored value unchanged.', 'Verify the browser refuses response access for an unapproved test origin.'],
        $fetch + ['Laravel CSRF protection' => 'https://laravel.com/docs/12.x/csrf'],
        'A separate frontend must update its signed-in user’s notification settings. The team configures a specific approved origin and credentialed access. A regression test sends no CSRF token.',
        [
            ['How should a session-authenticated mutation with a missing token behave?', 'The application should reject it without changing settings', 'The state change requires the application’s CSRF check.', 'Apply it because the frontend origin is approved', 'CORS settings do not satisfy the token check.', 'Apply it and hide the new value in the response', 'The persisted mutation would still occur.'],
            ['What is being tested when the browser blocks page code from reading an unapproved-origin response?', 'The browser’s cross-origin response policy', 'This is the boundary covered by CORS.', 'Whether the requested settings belong to the session user', 'Ownership is an application authorization check.', 'Whether a storage transaction committed', 'Browser response policy does not establish storage state.'],
            ['What application rule is needed after session authentication?', 'Authorize updating the target settings for the authenticated user', 'Identity and permission are separately established.', 'Check whether the payload is alphabetically sorted', 'Sorting does not establish permission.', 'Assume every authenticated user owns every settings record', 'The contract limits each user to their own settings.'],
            ['Which assertion verifies the rejected mutation had no effect?', 'Read back the settings and compare with the previous values', 'It checks persisted state beyond HTTP or browser outcomes.', 'Only check the CORS response header', 'A header is not proof of state.', 'Assert the response is smaller than the successful one', 'Response length does not establish state.'],
        ],
        ['Explain how to split browser and application checks for this feature.', 'In a real browser, verify the configured approved origin can read required responses. Through the application, exercise authentication, authorization, CSRF, and persisted state for allowed and rejected changes.'],
        ['Give one positive and one negative test for the mutation.', 'Send a valid authenticated request with the required token and verify the user’s setting changes. Repeat without the token and verify the previous value remains.'],
        label: 'Review browser access and update authorization',
    ),
    '19-2' => $lab(
        'An upstream timeout should fit inside the caller’s remaining deadline. Reserve time for local work and the response. Retrying requires the remaining budget and confidence that the operation is safe to repeat.',
        'Fix a deadline helper that gives a downstream service more time than the request can afford.',
        ['Run the normal, short-budget, and exhausted cases.', 'Subtract elapsed time and reserved response time before applying the per-attempt cap.', 'Clamp the result at zero and verify the caller can skip a downstream attempt when exhausted.'],
        'Starter always gives 450 ms. The fix produces 450 ms for a long budget, 80 ms for a short budget, and zero when exhausted.',
        'Think of the attempt cap as the upper bound of an already limited remaining budget.',
        <<<'PHP'
function timeoutBudget(int $total, int $elapsed, int $reserve, int $cap): int
{
    return $cap;
}
$long = timeoutBudget(1000, 50, 100, 450);
$short = timeoutBudget(500, 320, 100, 450);
$exhausted = timeoutBudget(500, 440, 100, 450);
$exact = timeoutBudget(500, 400, 100, 450);
echo implode(', ', [$long, $short, $exhausted, $exact]), PHP_EOL;
PHP,
        'return $cap;',
        'return max(0, min($cap, $total - $elapsed - $reserve));',
        ['Long budget honors the cap' => '$long === 450', 'Short budget honors the deadline' => '$short === 80', 'Exceeded reserve gives zero' => '$exhausted === 0', 'Exact reserve gives zero' => '$exact === 0'],
        ['Laravel HTTP client timeouts and retries' => 'https://laravel.com/docs/12.x/http-client#timeout'] + $http,
        'An API receives a 700 ms budget. It has already spent 340 ms and needs to retain 90 ms for the response. The downstream read has a configured 400 ms maximum attempt timeout.',
        [
            ['What is the maximum current attempt budget?', '270 ms', '700 minus 340 elapsed and 90 reserved leaves 270, below the configured cap.', '360 ms', 'This retains no response budget.', '400 ms', 'The per-attempt cap can still exceed the remaining deadline.'],
            ['What time should a retry consider?', 'The new remaining budget after the first attempt and any backoff', 'Elapsed time has changed since the original calculation.', 'The original 700 ms request budget from scratch', 'Retry does not reset the caller’s deadline.', 'Only the configured 400 ms attempt timeout', 'The deadline can be closer than the limit.'],
            ['What if the remaining budget cannot cover a meaningful attempt?', 'Skip the attempt and use the documented timeout or fallback result', 'It preserves the caller’s remaining time.', 'Start another attempt with the full timeout', 'That can overrun the deadline.', 'Report success before the attempt produces data', 'The result would misstate what happened.'],
            ['What extra property matters before retrying a write?', 'Whether repeating it is safe, such as through an idempotency contract', 'The first attempt may have committed even if a response was lost.', 'Whether it takes less time to serialize than a read', 'Speed alone does not prevent repeated side effects.', 'Whether the retry uses a random new operation identity', 'A new identity can create a second logical operation.'],
        ],
        ['Explain how the deadline should flow through three sequential dependencies.', 'Track the request deadline and calculate a fresh remaining budget before each call and retry. Reserve time for later required work and define how to stop or fall back when there is too little time.'],
        ['Design a deterministic test of the retry cutoff.', 'Inject a clock and a fake outcome that consumes a chosen amount of the budget. Verify no new downstream call starts when the post-failure remaining budget is below the configured threshold.'],
    ),
    '19-3' => $review(
        'A cookie carries state automatically according to browser cookie rules. An authorization header carries credentials supplied by the caller. Either can carry a token. Choose the appropriate transport for the client, then design expiration, revocation, and storage separately.',
        'Select credential transport for a same-site browser dashboard and a command-line client.',
        "Dashboard uses server-managed sessions and updates preferences.\nCLI makes authorized requests without a browser.\nBoth need expiry and revocation.\nCustomer action: sign out of the dashboard without signing out the CLI.",
        ['Choose a credential for each client and explain which client code supplies it.', 'Plan browser cookie flags and CSRF checks for mutations.', 'Define how one client can be revoked without affecting the other.'],
        'The dashboard uses a protected session cookie and the CLI supplies a scoped authorization credential. Their independent session or token records allow separate revocation.',
        'Transport determines how the credential is attached. Server-side lifecycle determines when it stops being accepted.',
        'Use secure, HTTP-only, appropriately scoped browser cookies with application CSRF checks. Use a scoped credential appropriate for a CLI and protect it in client storage. Enforce expiration and revocation at the server for both paths.',
        ['Verify the browser session cookie has the required flags.', 'Revoke the dashboard session and confirm the independently authorized CLI still works.', 'Verify a separately expired or revoked CLI credential is rejected.'],
        ['RFC 6265 HTTP state management' => 'https://www.rfc-editor.org/rfc/rfc6265'] + $http,
        'A staff dashboard uses a browser session. A separate automation client uses a bearer credential limited to report reads. Staff want to sign out of one dashboard instance while the automation continues.',
        [
            ['Which design supports independent revocation?', 'Distinct server-side session and automation credential identities', 'They permit separate lifecycle decisions.', 'One shared credential for the user and automation', 'Revoking a shared identity affects both.', 'One shared expiry displayed using two timezones', 'Display formatting does not separate the credentials.'],
            ['Where should the report-read scope be enforced?', 'On the server when the automation requests a report action', 'The resource server must enforce the credential’s authority.', 'Only in the CLI’s command help', 'Help text is not enforcement.', 'On the dashboard’s CSS state', 'Presentation does not control API access.'],
            ['Which flag limits script access to the session cookie?', 'HttpOnly', 'It restricts script access through browser cookie APIs.', 'Secure alone', 'Secure restricts transmission to secure channels but does not set script access.', 'Max-Age alone', 'Lifetime does not give the HttpOnly property.'],
            ['What behavior must a sign-out regression test prove?', 'The signed-out browser session is rejected while independently valid automation keeps access', 'That checks both intended effects.', 'A redirect appears while both credentials remain accepted', 'The session has not been effectively ended.', 'Automation loses access with browser sign-out', 'The system promises independent lifecycles.'],
        ],
        ['Define a credential lifecycle for these independent clients.', 'Issue separate credentials with least privilege and expiration. Secure browser cookie delivery and apply CSRF protection on dashboard writes. Provide separate revocation and test each independently.'],
        ['Give one test for each credential boundary.', 'Test dashboard sign-out and confirm a subsequent dashboard request is rejected. Test the authorized CLI read afterward, then revoke the CLI credential and verify its requests are rejected.'],
        label: 'Design browser and CLI credential lifecycles',
    ),
    '19-4' => $review(
        '`Cache-Control` governs whether and when cached data may be reused. A validator like `ETag` lets a client revalidate a stored representation. A `304 Not Modified` lets it retain that stored body when the representation still matches.',
        'Choose freshness and revalidation controls for public and private responses.',
        "GET /catalog returns the same public listing for everyone and should update within 60 seconds.\nGET /account/preferences contains personalized data and must not be reused by a shared cache.\nThe catalog response carries ETag: \"rev-15\".",
        ['Specify public freshness for the catalog and an appropriate private response policy.', 'Trace a catalog conditional request after freshness expires with the same ETag.', 'Describe what changes after a new catalog representation is published.'],
        'The catalog can be reused while fresh and revalidated afterward. Matching validator returns 304. A new version returns a new body and validator. Personalized preferences stay outside shared reuse.',
        'A freshness lifetime answers when to check again; a validator answers whether the body changed.',
        'Give the public catalog the approved freshness policy and a stable validator that changes with the representation. Use `private` to prohibit shared storage or `no-store` when the policy forbids storing the response at all.',
        ['Verify fresh catalog reuse and a conditional 304 after freshness ends.', 'Update the catalog and verify a request carrying the old validator receives a new body.', 'Verify the private route’s headers meet the stated storage policy.'],
        ['RFC 9111 HTTP caching' => 'https://www.rfc-editor.org/rfc/rfc9111'] + $http,
        'A news homepage is public. The archive is personalized and may be stored only in a browser-private cache. The homepage has become stale and the client sends the matching ETag in If-None-Match.',
        [
            ['What should the matching conditional GET return when the representation remains unchanged?', '304, allowing reuse of the stored response body', 'The validator confirms the current representation still matches.', '200 with an empty new body', 'That would indicate a new successful representation with an empty payload.', '409 because a previous representation exists', 'The supplied validator is part of normal conditional retrieval.'],
            ['Which directive instructs shared caches to avoid storing the personalized archive response?', '`private`', 'It reserves storage of the whole response for a private cache.', '`public`', 'It permits shared storage under applicable rules.', '`max-age=60` alone', 'A freshness lifetime does not express the required private scope.'],
            ['What is the distinction between `no-cache` and `no-store`?', '`no-cache` requires successful validation before reuse, while `no-store` forbids storage', 'Validation and storage are different controls.', 'Both unconditionally ban any storage', '`no-cache` permits storage with revalidation.', 'Both permit fresh shared reuse for an hour', 'Neither directive means one hour of freshness.'],
            ['When should a strong ETag change?', 'When the selected representation’s observable data changes', 'The strong validator identifies that representation.', 'Every time an unchanged resource is downloaded', 'An unchanged representation can reuse its validator.', 'Only when an administrator logs in', 'Authentication events alone do not identify representation changes.'],
        ],
        ['Describe the public cache behavior through a new version.', 'Serve a freshness policy and representation validator. Revalidate after freshness expires. Return 304 for a matching conditional GET, or 200 with the updated body and validator when the representation changes.'],
        ['Which checks prove personalization and freshness policies are applied?', 'Check cache headers and shared-cache behavior for the private route. For the public route, verify matching and stale validators before and after changing the underlying content.'],
        label: 'Trace conditional requests and shared reuse',
    ),
    '19-5' => $review(
        'Polling asks periodically whether anything changed. A WebSocket maintains a connection for messages in both directions. Choose based on acceptable delay, update frequency, connection cost, and how clients recover after interruptions.',
        'Compare polling and push for a status page and an interactive collaboration feature.',
        "Status board: 1,000 active tabs, accepts updates within 20 seconds, data changes five times a day.\nShared editor: expects fast two-way edits and resumes after brief disconnection.\nAssume every status tab polls every 20 seconds, evenly distributed.",
        ['Estimate the status board’s steady polling requests per second.', 'Choose a suitable starting transport for each feature under the given constraints.', 'Design reconnect behavior that recovers missed events.'],
        'Polling costs about 50 requests per second under the stated assumption. It may suit the board if that load and delay are acceptable. The editor has a stronger reason for a persistent bidirectional transport and an explicit resume protocol.',
        'A transport delivers messages while connected. Application state still needs recovery rules when delivery is interrupted.',
        'Evaluate polling with jitter and conditional requests for relaxed freshness. Evaluate WebSockets for frequent bidirectional events, with connection limits, sequence identifiers, resynchronization, and reconnect backoff.',
        ['Measure update delay and server request/connection load under representative concurrency.', 'Drop a test connection, produce new events, and verify the client resumes or reloads a snapshot.', 'Test repeated reconnects and verify the application does not apply duplicate updates.'],
        ['RFC 6455 WebSocket protocol' => 'https://www.rfc-editor.org/rfc/rfc6455'] + $http,
        'A dashboard with 2,400 open tabs polls every 30 seconds. Another feature sends frequent two-way cursor movements and must resynchronize after temporary network loss.',
        [
            ['What is approximate steady dashboard polling traffic with evenly spread clients?', '80 requests per second', '2400 divided by 30 equals 80.', '30 requests per second', 'Thirty is the interval rather than the aggregate rate.', '2,400 requests per second', 'That assumes every tab polls once per second.'],
            ['Which feature most strongly benefits from a persistent bidirectional transport?', 'The interactive cursor feature', 'It has frequent two-way updates and low latency needs.', 'The dashboard solely because it has many tabs', 'Concurrency alone does not establish the best transport.', 'Neither, because polls always have lower update latency', 'Intervals can introduce waiting between polls.'],
            ['What resolves a gap after a dropped connection?', 'Resume from an acknowledged sequence or reload a current snapshot', 'The application must handle missed updates.', 'Assume delivery continued under the old connection', 'The link was interrupted.', 'Clear the transport logs until events appear again', 'Logs do not reconcile client state.'],
            ['What should be measured before choosing the final design?', 'Update latency, requests or open connections, and reconnect workload', 'The decision depends on both user experience and resource costs.', 'Only the smallest HTTP response size', 'This leaves connection and timing costs unmeasured.', 'Only the number of UI controls', 'It does not reveal the network workload.'],
        ],
        ['Explain the choice and fallback for an interactive client.', 'Use a bidirectional persistent connection when its latency and workload fit. Track revisions, reconnect with backoff, and rebuild the view if replay cannot fill a gap.'],
        ['Design a reconnect test that catches duplicate or missing state.', 'Accept an initial revision, disconnect, generate more revisions, reconnect, and verify the view equals the authoritative state with each update applied once.'],
        label: 'Compare polling and persistent delivery',
    ),
];
