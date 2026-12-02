<?php

$lab = require __DIR__.'/support/design-lab.php';
$review = require __DIR__.'/support/artifact-exercise.php';
$tcp = ['RFC 9293 TCP' => 'https://www.rfc-editor.org/rfc/rfc9293'];
$http = ['RFC 9110 HTTP semantics' => 'https://www.rfc-editor.org/rfc/rfc9110'];

return [
    '29-0' => $review(
        'TCP delivers an ordered byte stream while the connection works. That does not tell a caller whether a business write committed if the response disappears. A retry needs a stable operation identity and an application-level record of the effect.',
        'Trace an invoice request that times out after the server commits it.',
        "Client sends CreateInvoice with operation ID op-8.\nDatabase commits invoice 31.\nConnection drops before the client receives the result.\nClient retries the same logical operation.\nRequirement: it must return invoice 31 and create no second invoice.",
        ['Identify the latest state the client can actually confirm.', 'Decide where the operation identity and outcome should persist.', 'Specify what to do if the same ID arrives with a different request payload.'],
        'A timed-out caller has an uncertain outcome. The server uses durable operation state to return invoice 31 for the legitimate retry.',
        'Transport acknowledgment and application commitment are separate observations.',
        'Require a stable identity scoped to the authenticated caller and operation. Store it and the mutation outcome consistently. Validate payload equivalence for reuse and resolve concurrent retries atomically.',
        ['Commit, then interrupt the response using a local test double.', 'Retry with the same identity and verify exactly one committed invoice.', 'Reuse that identity with changed data and verify the defined conflict outcome.'],
        $tcp + $http,
        'An order client loses its connection while waiting for response. The server may have committed the order. The next call uses the same authenticated account and operation key.',
        [
            ['What does the missing response establish?', 'The client has no confirmed business outcome', 'The database might already have committed.', 'The server certainly rolled back', 'The lost response does not establish transaction state.', 'TCP will retry the whole order after reconnect automatically', 'TCP operates on transport bytes, not business operations.'],
            ['What should a valid logical retry reuse?', 'Its existing operation identity', 'This allows the server to find the original effect.', 'A new key for every network attempt', 'That can allocate new effects.', 'The connection’s source port as identity', 'Ports can change and do not identify the business operation.'],
            ['Where should the server maintain a definitive outcome?', 'A durable record consistent with the committed mutation', 'The decision should survive reconnects and process restarts.', 'Only an in-memory variable in the original process', 'The value can be lost on restart.', 'Only in the response header that may disappear', 'A lost response is the original failure mode.'],
            ['How should a same-key changed payload behave?', 'Follow a defined conflict or mismatch response', 'The key is already bound to a particular logical operation.', 'Treat it silently as an unrelated new write', 'That bypasses the identity policy.', 'Assume network order proves both payloads are equivalent', 'Ordering does not prove content equivalence.'],
        ],
        ['Explain why reliability of the stream does not settle whether the order committed.', 'The application can commit and then lose the response, leaving the client uncertain. Use a stable key and durable outcome so a later call can resolve original state without creating a second order.'],
        ['Design a test proving duplicate prevention across an ambiguous failure.', 'Inject a disconnect after commit but before the response, reconnect with the same operation key and payload, and assert the same order identity and one persisted effect.'],
        label: 'Trace an uncertain commit over a reliable stream',
    ),
    '29-1' => $review(
        'DNS TTL controls how long a cached DNS answer may be reused. A connection that already exists can continue reaching the old address independently, so plan DNS cache transition and connection draining separately.',
        'Read a cutover timeline where old server traffic remains after DNS changes.',
        "09:00 cached DNS answers have TTL 3600 s.\n09:10 authoritative TTL drops to 60 s.\n09:12 address changes.\nSome clients reuse previously opened HTTP connections.\nOld origin must remain available until operational cutover checks pass.",
        ['Explain why the previous cached TTL still matters.', 'Distinguish fresh resolutions from existing sessions.', 'Plan measurements and an overlap window for a safe cutover.'],
        'Previously cached answers need time to age out, and existing connections may persist independently. Observe both before removing old capacity.',
        'A new DNS setting does not rewrite a resolver’s cached expiry or a connection’s destination.',
        'Lower TTL early enough for previous cached answers to expire, then switch while serving both endpoints. Measure fresh lookups and old-origin traffic. Arrange graceful draining according to the connection policy.',
        ['Compare authoritative and representative recursive resolver answers.', 'Observe reused and new connections independently during the overlap.', 'Confirm old-origin traffic and long-lived sessions meet the cutoff policy.'],
        ['RFC 1034 DNS caching and TTL' => 'https://www.rfc-editor.org/rfc/rfc1034'] + $tcp,
        'An origin record changes at 14:00. A resolver obtained the old record at 13:55 with 1,800 seconds TTL, and a client has an open connection to the old origin.',
        [
            ['Until when can a normally cached answer remain valid under that TTL?', '14:25', 'Thirty minutes after 13:55 is 14:25.', '14:00 exactly', 'The authoritative change does not reset an existing cached lifetime.', '14:30', 'The original lookup happened five minutes before the change.'],
            ['What can happen to the already-open connection after re-resolution starts returning the new address?', 'It can keep carrying traffic to the old origin until closed or drained', 'The existing connection has its own peer.', 'It automatically switches servers without reconnecting', 'DNS does not move an open connection.', 'It immediately drops whenever a TTL expires', 'DNS expiry and connection lifecycle are separate.'],
            ['When should the team lower TTL to reduce an upcoming cutover window?', 'Before the change, with enough time for earlier higher-TTL answers to expire', 'Already cached answers retain their original validity.', 'Only immediately after turning off the old server', 'Clients can still use old answers.', 'Never, because TTL has no relationship to cache reuse', 'TTL governs normal cached answer lifetime.'],
            ['Which observation supports removing the old origin?', 'Resolver checks plus measured old-origin traffic and session drain satisfy the cutoff', 'It checks both sources of continued use.', 'Only an authoritative DNS query shows the new answer', 'That does not check caches or open connections.', 'The cutover’s ticket now says done', 'Ticket status does not measure traffic.'],
        ],
        ['Plan a safe cutover with overlap.', 'Reduce TTL early, prepare the new origin, change DNS, and keep old capacity while observing cache aging and older connections. Drain according to policy and retain a tested rollback.'],
        ['Describe two measurements that isolate the old-traffic causes.', 'Query representative resolvers for their answer and TTL. Separately compare new connections with established sessions in old-origin telemetry.'],
        label: 'Plan a DNS cutover with old connections',
    ),
    '29-2' => $review(
        'Forwarded headers describe information relayed by a proxy. Treat these values as trusted only when they come through configured trusted infrastructure that overwrites or handles the fields according to policy.',
        'Design correct scheme and client information for an app behind a designated edge proxy.',
        "Browser HTTPS terminates at a configured reverse proxy.\nThe proxy connects to the app over a private network.\nThe app generates redirect URLs and logs client addresses.\nOnly the configured edge is expected to supply trusted forwarding metadata.",
        ['Describe the edge’s responsibility for canonical proxy metadata.', 'Configure the app to trust forwarding information from its actual edge only.', 'Test externally generated URL scheme and handling of traffic outside the trusted path.'],
        'The app generates HTTPS redirects for legitimate forwarded traffic and does not treat untrusted forwarding fields as authoritative.',
        'The value of a header is separate from the authority of the immediate peer that delivered it.',
        'Configure trusted proxies and expected header sets explicitly. Enforce edge-to-app reachability and known proxy handling. Verify application scheme and client address using controlled requests from both trust contexts.',
        ['Send a request through the configured TLS-terminating edge.', 'Verify generated public URLs and safe logged metadata.', 'Exercise the app’s fallback with an untrusted synthetic peer and confirm supplied forwarding fields are ignored.'],
        ['RFC 7239 forwarded metadata and security considerations' => 'https://www.rfc-editor.org/rfc/rfc7239', 'Laravel configuring trusted proxies' => 'https://laravel.com/docs/12.x/requests#configuring-trusted-proxies'],
        'A web app sees internal HTTP connections from a configured reverse proxy and must generate public HTTPS links. Some internal requests can also reach the app directly for health checks.',
        [
            ['When should forwarding metadata determine the public scheme?', 'When the request comes through the configured trusted proxy path', 'The app has an expected authority for these fields.', 'Whenever the header is present', 'Presence does not establish trust.', 'Only when the route is named home', 'Trust follows connection context rather than route naming.'],
            ['How should the edge handle the canonical forwarded scheme value?', 'Set it from known connection information according to its proxy policy', 'The app depends on an authoritative description of public transport.', 'Choose a scheme from arbitrary client form input', 'Form data cannot describe transport reliably.', 'Remove all evidence of the incoming scheme', 'The app then cannot consistently produce the expected URLs.'],
            ['What does the app’s direct peer address represent behind the proxy?', 'The immediate proxy connection, with client context available only through the trusted policy', 'Direct connection metadata observes the nearest network peer.', 'Always the browser’s public address', 'The proxy is the immediate peer in this topology.', 'Always the database address', 'Database connections are unrelated to the inbound HTTP request.'],
            ['Which regression tests both scheme correctness and trust filtering?', 'Compare an edge-forwarded HTTPS request with a synthetic direct untrusted request', 'The policy should differ by peer trust.', 'Only open the site on one desktop browser', 'It may never exercise the direct path.', 'Assert every connection is HTTPS at the app process', 'TLS terminates at the proxy in this scenario.'],
        ],
        ['Specify the reverse proxy and application trust boundaries.', 'The edge sets canonical metadata and the application trusts only configured peer paths and required fields. Restrict ingress, check externally visible URL scheme, and avoid treating forwarded client address as identity.'],
        ['Give a deterministic acceptance test.', 'Send the equivalent synthetic request through the configured proxy and an untrusted direct fixture. Check the expected scheme and peer interpretation for each, covering correct generation and safe fallback.'],
        label: 'Design forwarded-header trust boundaries',
    ),
    '29-3' => $review(
        'TLS verification checks that a service presents a trusted certificate for the expected identity. A bearer credential should be sent only after the expected connection is authenticated. Diagnose bad trust configuration while keeping peer and hostname verification enabled.',
        'Handle a certificate mismatch during a service hostname migration.',
        "Expected URL: https://payments.example.test.\nNew service certificate covers billing.example.test only.\nClient rejects the connection.\nThe client has an application bearer credential for the expected payments service.",
        ['Identify which verification rule the stated certificate fails.', 'Choose whether certificate issuance or the expected hostname configuration should change.', 'Define monitoring and synthetic tests for normal and failed verification.'],
        'A valid certificate for the intended service restores the verified connection. A failing handshake produces no application credential delivery.',
        'Certificate chain trust and matching the intended service identity are separate conditions.',
        'Fix certificate coverage, trust roots, or authorized hostname configuration according to the actual deployment plan. Keep verification enabled and never record application credentials in diagnostics.',
        ['Test a trusted certificate matching the expected service identity.', 'Verify a synthetic mismatched or untrusted certificate stops communication before application data is sent.', 'Inspect logs for safe certificate and connection diagnostic fields.'],
        ['RFC 9525 service identity in TLS' => 'https://www.rfc-editor.org/rfc/rfc9525', 'Laravel HTTP client' => 'https://laravel.com/docs/12.x/http-client'],
        'A reporting client expects reports.example.test. A trusted CA signed the certificate, but the certificate’s only DNS identity is export.example.test. Operators want to recover connectivity safely.',
        [
            ['Which condition is failing?', 'The presented service identity does not match the client’s expected hostname', 'A trusted chain can still cover another service.', 'The client secret has definitely expired', 'Application authentication has not been reached.', 'TLS cannot work with domain names', 'Expected DNS identities are a standard use case.'],
            ['Which repair preserves the intended identity?', 'Deploy valid certificate coverage for the expected endpoint or deliberately migrate the endpoint identity', 'Correct configuration satisfies verification instead of removing it.', 'Skip hostname verification for all requests', 'That weakens the connection’s identity guarantee.', 'Send the credential before completing connection verification', 'That exposes it outside the accepted trust decision.'],
            ['Which distinction matters for diagnosis?', 'A valid signing chain and the expected service name must both pass', 'Checking only one condition is incomplete.', 'A signed certificate is always valid for every hostname', 'Certificates cover specific identities.', 'An HTTP response from any server proves expected path ownership', 'The intended service identity is a separate check.'],
            ['Which negative test demonstrates the credential boundary?', 'Present a synthetic certificate mismatch and verify the application does not send the test credential', 'The connection must be rejected before protected application data.', 'Use only a successful request without a credential', 'That does not exercise failure before authentication data.', 'Log the entire authorization header on mismatch', 'The diagnostic path must protect the credential too.'],
        ],
        ['Explain the repair sequence for a misconfigured certificate.', 'Confirm the intended hostname, inspect the served certificate and trust configuration, correct certificate coverage or deliberately change the endpoint, and verify authorized connectivity while keeping verification enabled.'],
        ['Identify minimum positive and negative fixtures.', 'Use a trusted matching test certificate for a successful synthetic request and a separate mismatched identity for rejection. Confirm no protected application data is sent on failure.'],
        label: 'Diagnose TLS identity verification',
    ),
    '29-4' => $lab(
        'TCP exposes bytes in order, but read chunks do not align with application messages. Framing defines where each message ends. A delimiter reader must preserve incomplete bytes until a later chunk completes them.',
        'Decode LF-delimited status messages across synthetic input chunks.',
        ['Run chunks that split one message and contain a second complete message.', 'Keep the unfinished line in the buffer instead of dropping it.', 'Verify another chunk can complete the buffer and two messages can arrive together.'],
        'The starter loses the prefix `hel`. Fixed produces `hello` and `ok`, then retains `par` until a later chunk completes `partial`.',
        'After splitting, the final piece is the remainder. An empty remainder is valid after a delimiter.',
        <<<'PHP'
function readFrames(string &$buffer, string $chunk): array
{
    $parts = explode("\n", $buffer.$chunk);
    $last = array_pop($parts);
    $buffer = '';
    return $parts;
}
$buffer = '';
$first = readFrames($buffer, 'hel');
$second = readFrames($buffer, "lo\nok\npar");
$remainder = $buffer;
$third = readFrames($buffer, "tial\n");
echo json_encode([$first, $second, $remainder, $third]), PHP_EOL;
PHP,
        "\$buffer = '';\n    return \$parts;",
        "\$buffer = \$last;\n    return \$parts;",
        ['Incomplete frame emits no message' => '$first === []', 'Cross-chunk and coalesced complete frames decoded' => '$second === ["hello", "ok"]', 'Incomplete suffix is retained' => '$remainder === "par"', 'Final input completes exactly one frame' => '$third === ["partial"] && $buffer === ""'],
        $tcp + ['PHP explode' => 'https://www.php.net/manual/en/function.explode.php'],
        'A local test feeds an LF-delimited protocol byte chunks `one\ntw`, then `o\nthree\n`. Each complete message is dispatched separately.',
        [
            ['What should the reader emit after the first chunk?', 'Only one, while retaining tw', 'The second message has not ended.', 'one and tw', 'tw is an incomplete suffix.', 'Nothing at all', 'The first delimiter completed one frame.'],
            ['What should the second chunk emit?', 'two and three', 'The suffix joins the new bytes to form two completed lines.', 'o and three', 'That would have dropped previous bytes.', 'one, two, and three again', 'one was already dispatched from the first chunk.'],
            ['How should it handle a frame that grows beyond the documented size without a separator?', 'Apply the agreed maximum buffer and close or report a framing error', 'A bounded buffer limits resource growth.', 'Keep all bytes indefinitely', 'The buffer can grow without bound.', 'Treat each network read as a complete message', 'Reads are not application frames.'],
            ['Which test best exercises coalescing?', 'Supply two complete delimited messages in a single chunk', 'The decoder must emit both in order.', 'Use only one character with no delimiter', 'That exercises a partial frame only.', 'Reset the parser before each byte', 'That drops the maintained state.'],
        ],
        ['Describe a framing contract sufficient for two implementations to agree.', 'Define the delimiter or length field, encoding and escaping rules, maximum message and buffer sizes, and behavior for incomplete data at EOF. Consume complete frames and retain the unfinished remainder.'],
        ['Which test cases exercise chunk boundaries independently of transport?', 'Feed a message split across chunks, multiple messages in one chunk, an oversized or unfinished frame, and the documented empty-frame behavior. Compare exact emitted messages and retained data.'],
    ),
];
