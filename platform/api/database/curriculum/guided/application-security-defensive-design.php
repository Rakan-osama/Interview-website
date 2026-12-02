<?php

$review = require __DIR__.'/support/artifact-exercise.php';
$lab = require __DIR__.'/support/design-lab.php';
$prefix = 'se:application-security-2025:';
$top = ['OWASP Top 10 2025' => 'https://owasp.org/Top10/2025/'];
$cheats = 'https://cheatsheetseries.owasp.org/cheatsheets/';

return [
    $prefix.'cryptographic-failures' => $review(
        'Match a cryptographic primitive to the protection the product needs. Use established password verification, authenticated encryption for recoverable confidential data, and correctly managed keys for cryptographic operations.',
        'Choose the protection and key lifecycle for three stored values.',
        "Login password should only be checked.\nA confidential invoice reference needs authorized recovery.\nA public release manifest needs publisher authentication.\nOld encrypted invoices must remain readable during a key rotation.",
        ['Pick the protection for each asset and define who can use its secrets.', 'Plan how to detect and read older ciphertext during rotation.', 'Give negative tests for changed proof and wrong authority.'],
        'Use password hashing, authenticated encryption with managed key versions, and digital signatures for publisher-authenticated public content.',
        'A one-way verifier cannot serve a recoverable-data requirement, and signing does not hide a value.',
        'Use maintained APIs, separate key purposes and access, and explicitly version encryption records. Encrypt new data with the active key and test migration or retained read compatibility.',
        ['Verify accepted and rejected password attempts with the existing verifier.', 'Read before and after rotating representative encrypted records.', 'Reject changed authenticated or signed fixtures without publishing secrets.'],
        $top + ['OWASP cryptographic storage' => $cheats.'Cryptographic_Storage_Cheat_Sheet.html'],
        'A company must keep old confidential invoices readable after routine rotation. New writes should switch immediately to the new key version. An older ciphertext row carries its original key version.',
        [
            ['How should the reader select its approved decryption key?', 'Resolve the stored key version through a trusted key-management policy', 'This lets legitimate old records remain readable during migration.', 'Always attempt only the latest key regardless of record version', 'The old ciphertext was encrypted with a different key.', 'Require the customer to send the raw old encryption key', 'Key material belongs in managed service scope.'],
            ['What primitive fits a recoverable confidential invoice field?', 'Authenticated encryption using an approved library and key lifecycle', 'It protects confidentiality and integrity while allowing authorized recovery.', 'A one-way password hash', 'It cannot restore the value.', 'A public signature on plaintext', 'It authenticates but leaves data visible.'],
            ['Which risk remains when old keys are retained for reads?', 'Their scope and lifetime still need protection and a documented retirement policy', 'Retained keys remain capable of accessing historical records.', 'They should be copied into diagnostic logs to show they are active', 'That exposes the key material.', 'Read support makes access controls unnecessary', 'Decryption still requires authorization.'],
            ['Which check shows the rotation actually took effect?', 'Confirm new writes use the new version and approved reads still handle old fixtures', 'It verifies rollout and backwards compatibility.', 'Check only a configuration file says rotated', 'Running workers might hold prior settings.', 'Delete older ciphertext as a success criterion', 'The requirement preserves old invoice access.'],
        ],
        ['Draft encryption and rotation rules for the invoices.', 'Choose authenticated encryption and managed purpose-scoped keys, record the key version, update new writes, verify old reads, and re-encrypt or retire old keys under approved lifecycle policy.'],
        ['What negative key or content tests matter?', 'Use synthetic changed ciphertext and nonpermitted key identities. Both must fail safely without revealing plaintext, while legitimately encrypted and authorized records remain readable.'],
        label: 'Choose and verify protections by cryptographic purpose',
    ),
    $prefix.'injection' => $review(
        'Injection defense preserves the boundary between instructions and data. Bind values for SQL. Use explicit approved mapping for query structure and structured non-shell APIs for process arguments. A single escaping function does not cover every interpreter.',
        'Specify safe search for a normal product name with punctuation.',
        "Search is exact display-name match.\nExample input: O'Brien Blend.\nSort modes: newest and price_low.\nFilled SQL shape: WHERE display_name = :name.\nSort direction is mapped from the supported mode.",
        ['Keep the display string in the bound `:name` data parameter.', 'Treat sort structure separately using fixed known clauses.', 'Verify both normal punctuation and unsupported modes.'],
        'A normal apostrophe-containing name matches literally under both accepted sort choices. Unsupported choices are rejected by the contract.',
        'Bound values and fixed structure are complementary controls at this boundary.',
        'Prepare the fixed query with placeholders, bind the validated name as data, map sort options, and enforce scope and size. Prefer typed structured interfaces for other interpreter boundaries.',
        ['Find the expected exact value using a benign fixture.', 'Verify approved sort behavior and unsupported-mode denial.', 'Confirm authorization predicates stay present with each sorting option.'],
        $top + ['PHP PDO prepare' => 'https://www.php.net/manual/en/pdo.prepare.php', 'OWASP SQL injection prevention' => $cheats.'SQL_Injection_Prevention_Cheat_Sheet.html'],
        'A reporting API supports two documented column orders and an exact search value. The database driver supports data parameters. The team wants to allow free-form field or order strings through a parameter.',
        [
            ['What should a normal search string use?', 'A prepared statement value binding', 'The driver treats it as data.', 'A substituted identifier in the ORDER BY clause', 'That is unrelated to the search value.', 'A string replacement into the full statement', 'It mixes request data with query structure.'],
            ['How should the two allowed order modes work?', 'Select matching fixed query clauses through a server-owned allowlist', 'Value binding does not supply arbitrary SQL structure.', 'Bind a complete user-supplied order expression as though it were a column', 'A value placeholder does not stand for an identifier or direction.', 'Parse any clause as long as its name has no spaces', 'That does not enforce the approved query contract.'],
            ['What should a separate image-conversion operation prefer?', 'A typed image library or fixed program and structured validated arguments', 'Those options avoid building interpreter text with ordinary data.', 'Reuse SQL quoting for conversion arguments', 'Interpreter boundaries need their own handling.', 'Approve arbitrary executable flags based on a filename suffix', 'The scope of allowed operations remains unchecked.'],
            ['Which regression tests the business contract in this search?', 'Test literal punctuation, supported orders, and server rejection of an unsupported option', 'The tests cover route behavior without making inputs executable.', 'Only verify SELECT statements compile with no records', 'That misses value semantics and field policy.', 'Only test an alphanumeric string with a default sort', 'It does not distinguish the handling of punctuation or sorts.'],
        ],
        ['Write the query and input boundary in pseudocode.', 'Validate allowed mode, choose a fixed order, prepare the exact-match SQL, and bind the supplied name as data. Apply tenant scope and a page-size bound.'],
        ['Review a benign fixture for both syntax and permission.', 'Use a punctuation-containing display name and identical names in two tenants. Verify literal matching returns only the authorized scoped record.'],
        label: 'Keep search values separate from query structure',
    ),
    $prefix.'insecure-design' => $review(
        'A design can violate a business invariant even when its inputs are valid. Express permission, capacity, sequence, and one-time effects as rules the system must enforce, then verify representative interleavings and failures.',
        'Review gift-credit issuance when a retry uses a new network request ID.',
        "Customer can claim one welcome credit per account.\nTwo valid sessions submit claim concurrently.\nFrontend disables its claim button only after success.\nThe backend creates credit for each accepted request ID.",
        ['Write the rule at the business identity level.', 'Enforce it in a shared durable write boundary.', 'Distinguish network retry key from one-credit-per-account uniqueness.'],
        'One welcome credit can post per eligible account across sessions, retries, and device changes.',
        'Think in terms of how many credits the account may have, independent of what a UI lets a customer click.',
        'Guard eligibility and stable account/program identity atomically. Persist state and any intended external effect consistently, with explicit outcomes for repeats and denial.',
        ['Strike the boundary with two independent same-account requests.', 'Verify rejected claims produce no credit and unrelated eligible accounts still succeed.', 'Review any new entry points against the same policy.'],
        $top + ['OWASP threat modeling' => $cheats.'Threat_Modeling_Cheat_Sheet.html'],
        'An authenticated store account may receive a one-time introductory benefit. A browser-only control blocks a second click but the backend checks unique HTTP request IDs only.',
        [
            ['What is the actual business identity of the effect?', 'Account plus the particular one-time benefit program', 'Each eligible account may receive its logical benefit once.', 'The current request ID by itself', 'Separately valid requests can use different IDs.', 'A random ID generated separately on every posted row', 'That does not deduplicate the intended effect.'],
            ['Where should the rule be enforced?', 'At the durable business write boundary used by all clients', 'It sees concurrent requests and guards the eventual effect.', 'Only in the UI’s disabled state', 'That does not enforce other requests.', 'Only after issuing all credits, using audit review', 'The system already violated the promised limit.'],
            ['Which two experiments distinguish correctness and over-restriction?', 'Permit distinct eligible accounts, but run simultaneous claims within one account', 'The key must be scoped correctly and enforced.', 'Try the same rejected malformed request twice', 'It cannot exercise valid concurrent effects.', 'Disable the benefit and verify everyone is rejected', 'The legitimate outcome must remain available.'],
            ['What evidence belongs in the release criteria?', 'Exact final credits and authorized decision under concurrency and retry', 'It verifies user-visible effects.', 'That the UI button color changed', 'Presentation does not establish authority.', 'Only that every request had a unique trace ID', 'Trace identity does not enforce the invariant.'],
        ],
        ['Propose the shared design rule for a one-time benefit.', 'Apply actor and eligibility checks, then insert under a unique business effect identity and commit related work atomically. Repeated calls resolve the existing result.'],
        ['Give a failure drill after applying the effect.', 'Commit a benefit, lose response, and repeat via another session. Verify only one credit and a truthful recorded outcome are returned.'],
        label: 'Enforce one business effect across request paths',
    ),
    $prefix.'authentication-failures' => $review(
        'Authentication security covers sign-in, session maintenance, authenticator changes, and recovery. Give each path appropriate proof and limits. Safe feedback and rate controls can reduce abuse without making normal recovery impossible.',
        'Review a change that lets recovery immediately grant access to a privileged account.',
        "Normal admin sign-in requires MFA.\nRecovery initiation uses an email address.\nPolicy requires separately verified proof before replacing an authenticator.\nSession identifiers must renew on privilege change and old sessions follow revocation policy.",
        ['Separate recovery initiation from verified completion.', 'Specify restricted interim state and the authorization for changing credentials.', 'Check normal, denied, and legitimate recovery with synthetic accounts.'],
        'A request to recover supplies no privileged session. Only verified approved recovery can change the authenticator and apply session controls.',
        'The assurance of every path to the same privileges matters.',
        'Use established authentication and recovery flows, narrow credentials and privilege transitions, bounded attempts, safe feedback, and consistent audit and revocation policy.',
        ['Verify incomplete recovery cannot access admin routes.', 'Complete approved proof and check session rotation and intended old access behavior.', 'Compare public responses for existing and unknown test accounts.'],
        $top + ['NIST authentication and authenticator management' => 'https://pages.nist.gov/800-63-4/sp800-63b.html'],
        'A support workflow can reset a staff authentication factor. Product policy requires a verified recovery process and ending previously authenticated admin sessions after replacement.',
        [
            ['Which event should authorize replacing the factor?', 'Completion of the independently verified recovery process', 'Initiation does not supply the required proof.', 'The fact that an account recovery email was requested', 'The address alone does not establish control or policy compliance.', 'A successful help page load', 'No authentication evidence was established.'],
            ['What should happen to prior admin sessions after approved replacement?', 'Revoke them as required by the stated policy', 'Credential lifecycle changes must update accepted sessions.', 'Keep them active until their usual timeout regardless of policy', 'That violates the required invalidation.', 'Revoke only the new session', 'It does not affect existing access.'],
            ['Why bound repeated attempts?', 'Limit automated pressure on authentication and recovery while providing safe feedback', 'Defense includes both verification and abuse controls.', 'A rate limit replaces required proof', 'It does not establish account ownership.', 'A limit makes audit events irrelevant', 'Safe auditing still helps detect issues.'],
            ['What verifies the actual privilege boundary?', 'Try a protected request in recovery-pending state and after approved completion', 'It tests whether privilege depends on completed proof.', 'Only inspect the UI label for the current stage', 'Text can disagree with authorization.', 'Only test a correct normal login', 'It does not exercise the alternate path.'],
        ],
        ['Outline assurance and session behavior before and after recovery.', 'Keep the account unprivileged until required identity proof is verified, then replace the factor under policy, revoke or renew applicable sessions, and record safe notifications and audit.'],
        ['Which negative test shows no premature account change?', 'Start recovery but omit the required proof; attempt authenticator enrollment and a privileged route. Both must fail and leave credential records unchanged.'],
        label: 'Verify authentication recovery and session lifecycle',
    ),
    $prefix.'integrity-failures' => $lab(
        'An artifact digest identifies bytes. The verifier also needs trusted evidence about which digest was approved and how it was produced. A syntactically valid receipt must match the artifact and approved provenance before admission.',
        'Reject an artifact when its purported approval refers to different bytes.',
        ['Run matching and unrelated synthetic digests against a verified attestation result.', 'Require equality between the expected and observed digest after the mock verification step.', 'Verify missing trusted proof always denies admission.'],
        'Starter accepts a valid proof belonging to another artifact. Fixed requires the verified proof and the matching artifact digest.',
        'The verifier result and the artifact-to-proof binding are separate conditions.',
        <<<'PHP'
function allowedArtifact(bool $proofVerified, string $expected, string $actual): bool
{
    return $proofVerified;
}
$approved = hash('sha256', 'synthetic approved package');
$other = hash('sha256', 'synthetic unrelated package');
echo json_encode([allowedArtifact(true, $approved, $approved), allowedArtifact(true, $approved, $other)]), PHP_EOL;
PHP,
        'return $proofVerified;',
        'return $proofVerified && $expected === $actual;',
        ['Matching verified artifact passes' => 'allowedArtifact(true, $approved, $approved)', 'Proof of different artifact is insufficient' => '!allowedArtifact(true, $approved, $other)', 'Matching bytes without trustworthy proof still fail' => '!allowedArtifact(false, $approved, $approved)', 'Wrong artifact and missing proof fail' => '!allowedArtifact(false, $approved, $other)'],
        $top + ['GitHub artifact attestations' => 'https://docs.github.com/en/actions/concepts/security/artifact-attestations'],
        'A deployment has trusted verification policy for approved build identity and an attestation containing digest d1. The registry tag now points to digest d2.',
        [
            ['Can the verified evidence for d1 authorize d2?', 'No, match the immutable subject digest before admission', 'Provenance for one artifact cannot authorize different bytes.', 'Yes if both share the same mutable tag', 'A tag is not a content identity.', 'Yes if the current deployment succeeded', 'Successful execution does not establish origin.'],
            ['What must also be checked about provenance?', 'The expected issuer and build identity or policy conditions', 'A digest match alone does not establish an authorized build.', 'Only that the attestation can be parsed', 'Syntactic validity is weaker than verification.', 'Only that the artifact is larger than the old one', 'Size does not establish trusted origin.'],
            ['What differs between integrity and functionality?', 'Integrity verifies the relevant bytes/authority; tests establish behavior under covered cases', 'Both can be required independently.', 'An attestation makes all functional tests pass', 'Behavior is separate.', 'Passing tests prove provenance by themselves', 'They do not identify origin.'],
            ['Which negative fixture checks the exact binding?', 'Supply valid trusted proof for a different digest and verify admission denies it', 'Proof authenticity remains valid while subject mismatch is exercised.', 'Only supply malformed proof text', 'That tests parsing rather than subject matching.', 'Only run a successful deployment', 'That does not challenge the guard.'],
        ],
        ['Specify the verification from registry artifact to deployed subject.', 'Verify the attestation with trusted policy, match subject and actual immutable digest, check expected build identity, and deploy only an approved result.'],
        ['Which tests do you use before enabling this control?', 'Check authorized artifact success, mismatched digest, untrusted workflow identity, and missing proof. Confirm the deployment denies rejected candidates.'],
    ),
    $prefix.'logging-alerting-failures' => $review(
        'Security events need enough context and operational routing to trigger a response. Avoid credentials and raw sensitive payloads. Alert on meaningful patterns, verify receipt, and attach an owner and a next action.',
        'Repair authorization monitoring that sees errors but reaches no operator.',
        "API records unauthorized export attempts with no request correlation.\nThere were 300 from one test principal over 10 minutes.\nNo security alert fired.\nOne debug sink stores raw request headers.\nOn-call needs an actionable and privacy-safe event.",
        ['Choose safe action, outcome and correlation fields.', 'Remove raw header logging and define an observable alert.', 'Run a test event through collection, routing and ownership.'],
        'Unusual denied actions reach the assigned responder with enough safe context for triage. Raw authorization material is excluded.',
        'Logging an event and independently verifying alert delivery answer different questions.',
        'Record approved event fields, protect the sink, monitor scoped rates, and test alert routing with a runbook. Keep raw secrets and account data outside general operational logs.',
        ['Inject repeated synthetic denials and verify alert delivery.', 'Verify the runbook can locate correlated safe events.', 'Inspect log capture for absence of placeholder authorization material.'],
        $top + ['OWASP logging guidance' => $cheats.'Logging_Cheat_Sheet.html'],
        'A fraud review sees a spike in rejected approvals. Logs contain a request ID and status only. The product needs to distinguish permission denials from temporary upstream failure.',
        [
            ['Which field helps make that distinction?', 'A reviewed categorized failure reason with action and outcome', 'Operators can identify different classes of rejected work.', 'The entire credential material', 'It exposes secrets and does not define failure category.', 'Only the deployment timestamp', 'It cannot distinguish denial from upstream failure.'],
            ['What must be proven about alerting?', 'A representative event reaches the owner with the intended threshold and context', 'Log ingestion alone does not guarantee response routing.', 'Only that the alert name exists in configuration', 'The rule may fail to fire or route.', 'Only that a response code exists', 'It does not confirm detection.'],
            ['Which data is normally inappropriate in general logs?', 'Raw session, reset, or Authorization credentials', 'They may grant authority if disclosed.', 'A safe request correlation identity', 'It can support investigation.', 'A categorical result code', 'It can assist detection without exposing credentials.'],
            ['What should the runbook link?', 'Signals, expected owner, triage steps and tested escalation', 'The alert needs an actionable response.', 'Only the full source repository tree', 'It does not specify the next action.', 'Only screenshots of past dashboard colors', 'They do not guide a live diagnostic.'],
        ],
        ['Specify a safe event and identify one alert threshold.', 'Record time, scope, action, result and safe correlation. Define a scoped rate or pattern with owner and response steps, and validate its routing.'],
        ['Give a drill for both detection and data handling.', 'Generate approved synthetic events, trace the alert to the test recipient, and review telemetry for needed fields and absence of fake secrets.'],
        label: 'Verify that a safe security event reaches an owner',
    ),
    $prefix.'exceptional-conditions' => $lab(
        'An exceptional condition must produce a defined state and release owned resources. For security decisions, an unavailable authority should fail safely under policy. Preserve an observable failure so an operator can distinguish outage from a valid denial.',
        'Make an unavailable access verifier deny the protected operation.',
        ['Run valid allow, valid deny and a verifier exception.', 'Return the explicit unavailable outcome on exception.', 'Verify only actual permission produces an allowed result.'],
        'Starter treats a verifier outage as permission. Fixed returns unavailable while preserving both ordinary outcomes.',
        'Use a distinct result to keep operational visibility while denying the protected effect.',
        <<<'PHP'
function decideAccess(callable $verify): string
{
    try {
        return $verify() ? 'allow' : 'deny';
    } catch (RuntimeException) {
        return 'allow';
    }
}
$unavailable = fn () => throw new RuntimeException('synthetic provider outage');
echo json_encode([decideAccess(fn () => true), decideAccess(fn () => false), decideAccess($unavailable)]), PHP_EOL;
PHP,
        <<<'PHP'
catch (RuntimeException) {
        return 'allow';
    }
PHP,
        <<<'PHP'
catch (RuntimeException) {
        return 'unavailable';
    }
PHP,
        ['Known permission still permits' => 'decideAccess(fn () => true) === "allow"', 'Known denial still denies' => 'decideAccess(fn () => false) === "deny"', 'Untrusted provider outage is distinguishable' => 'decideAccess($unavailable) === "unavailable"', 'Dependent action admits only positive results' => 'count(array_filter([decideAccess($unavailable), decideAccess(fn () => false), decideAccess(fn () => true)], fn ($outcome) => $outcome === "allow")) === 1'],
        $top + ['PHP exception handling' => 'https://www.php.net/manual/en/language.exceptions.php'],
        'A privileged export checks current role information from a required authority. That authority times out. The policy requires current proof and distinguishes denial from temporary dependency outage.',
        [
            ['What outcome fits the timeout?', 'Fail the protected operation safely and report temporary unavailability', 'No valid current authority is available.', 'Proceed using a broad default grant', 'That would approve work with no evidence.', 'Treat all previously denied users as now authorized', 'The outage does not change permission.'],
            ['Which observation helps distinguish outage from a deliberate denial?', 'A reviewed dependency outcome category and correlation ID', 'Diagnostics should show the difference safely.', 'Only whether a response body exists', 'Both cases return a response.', 'The user’s raw credential captured in general logs', 'It is not needed for classification and can expose authority.'],
            ['What should happen if work acquired a temporary scoped resource before failure?', 'Clean it up under the documented lifecycle and preserve the failure', 'Cleanup and diagnostics both matter.', 'Leave it active until a successful request reuses it', 'That can expose or leak owned resources.', 'Mark the operation successful after cleanup', 'Cleanup does not establish the requested effect.'],
            ['Which test challenges partial effects?', 'Force failure after acquisition but before commit and verify no published export plus appropriate cleanup', 'It covers the boundary between transient and durable effects.', 'Only use a known permission denial before any work', 'That never reaches the exceptional path.', 'Only send a successful request', 'It does not verify failure cleanup.'],
        ],
        ['Describe response, effects and logging during authority outage.', 'Do not perform the privileged effect without current proof. Give the approved unavailable response, clean up owned state, and record a safe correlated dependency failure for recovery.'],
        ['What regression verifies the guard after recovery?', 'Simulate a timeout, assert no exported bytes or mutation, then restore authority and verify actual allowed and denied users receive their proper outcomes.'],
    ),
    $prefix.'browser-and-server-boundaries' => $review(
        'Browser CORS policy governs cross-origin response access. Application security decides request intent, authority, and durable effects. Server-initiated fetches have their own outbound destination and resource controls.',
        'Choose the required controls for a browser dashboard and a server-side partner lookup.',
        "Dashboard app.example.test calls api.example.test using an authorized session.\nA settings route mutates the account.\nThe API also fetches a documented HTTPS report from one configured partner origin.\nRequirements: scoped mutation, controlled response origins, bounded outbound access.",
        ['Assign CORS and authentication to their relevant boundary.', 'Apply CSRF and action permission before changing settings.', 'Validate the configured outbound destination and verify egress in an isolated test.'],
        'The browser receives only allowed cross-origin responses. Mutations enforce intent and ownership. Server fetches reach only approved destinations under bounds.',
        'A single origin-header rule cannot enforce three different trust decisions.',
        'Configure expected browser origins explicitly, enforce server-side session, CSRF and object policy, and independently constrain outbound fetch destination, redirects and resource budgets.',
        ['Verify approved browser response access and rejected CORS contexts.', 'Verify missing CSRF causes no mutation.', 'Use a recording fake and check unapproved outbound destinations are rejected before I/O.'],
        ['WHATWG Fetch' => 'https://fetch.spec.whatwg.org/', 'OWASP server-side request forgery prevention' => $cheats.'Server_Side_Request_Forgery_Prevention_Cheat_Sheet.html'],
        'A same-site web UI uses cookies and calls a separate backend origin. It updates preferences and can ask the backend to fetch a configured supplier snapshot. Both flows need independent tests.',
        [
            ['Which control governs cross-origin response visibility to UI script?', 'CORS configuration evaluated by the browser', 'It describes permitted reading of cross-origin responses.', 'The supplier egress allowlist', 'That governs backend network calls.', 'A database uniqueness constraint', 'This does not control browser response visibility.'],
            ['Which check directly applies to settings mutation intent?', 'The supported CSRF rule alongside authentication and object authorization', 'The authenticated session alone does not prove the action was initiated as intended.', 'Only a successful CORS preflight', 'It does not establish application intent and authority.', 'Only supplier API health', 'It is unrelated to the user’s mutation.'],
            ['Does browser CORS limit where the backend itself may fetch?', 'No, apply the backend’s outbound policy separately', 'The server is responsible for its actual network requests.', 'Yes, the configured frontend origin is the only reachable provider', 'These are different trust contexts.', 'Yes, if the frontend uses a secure cookie', 'Cookie protection does not implement server egress controls.'],
            ['Which pair of tests isolates state and outbound effect?', 'Reject an invalid mutation without writes and reject an unapproved synthetic outbound target without calling the fake', 'Each protects a separate observable effect.', 'Only compare response headers for two success cases', 'It omits failed effects.', 'Only check a slider’s disabled styling', 'It does not verify trust policy.'],
        ],
        ['Describe one rule per boundary for this dashboard.', 'Enforce approved browser response access using CORS, account mutation intent and authority using application checks, and known outbound origins through trusted server configuration and egress policy.'],
        ['Write the verification plan for a new forbidden fixture in each boundary.', 'Use a disallowed browser origin, a test mutation lacking required intent proof, and an unapproved synthetic supplier identity. Check blocked read, unchanged preferences and no outbound call respectively.'],
        label: 'Apply browser and server controls to their own boundaries',
    ),
];
