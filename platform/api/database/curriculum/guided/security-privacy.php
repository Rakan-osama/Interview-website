<?php

$lab = require __DIR__.'/support/design-lab.php';
$review = require __DIR__.'/support/artifact-exercise.php';
$owasp = 'https://cheatsheetseries.owasp.org/cheatsheets/';
$privacy = ['NIST Privacy Framework' => 'https://www.nist.gov/privacy-framework'];

return [
    '35-0' => $review(
        'Choose the primitive from the required property. Password hashes support slow verification without recovery. Authenticated encryption protects recoverable confidential data. A MAC authenticates bytes with a shared key, while a digital signature supports verification with a public key.',
        'Choose controls for passwords, recoverable customer records, shared-key callbacks, and public verification.',
        "1. Login checks a supplied password, with no need to recover the original.\n2. Authorized staff must recover an encrypted customer reference.\n3. Two services share a key and must verify callback integrity.\n4. Downloaders must verify release manifests without signing authority.",
        ['Assign a primitive to each objective and explain key ownership.', 'Identify which methods do and do not conceal content.', 'Define safe verification behavior when a check fails.'],
        'Use a password hash, authenticated encryption, a shared-key MAC, and a digital signature respectively. Keep key rotation and verification decisions explicit.',
        'Ask who can verify, who can recover, and whether confidentiality is part of the requirement.',
        'Use supported library primitives and key management. Document the desired property and verify it with data appropriate to that contract. Treat replay handling as an additional protocol requirement.',
        ['Verify a password without recovering it.', 'Check authenticated decryption succeeds only with appropriate key and intact data.', 'Exercise MAC and signature verification with controlled wrong-key or changed-content fixtures.'],
        ['OWASP cryptographic storage' => $owasp.'Cryptographic_Storage_Cheat_Sheet.html', 'PHP password hashing' => 'https://www.php.net/manual/en/book.password.php', 'PHP Sodium' => 'https://www.php.net/manual/en/book.sodium.php'],
        'A publisher wants customers to verify a visible price-list manifest without possessing a secret that could issue valid manifests. Separately, the company needs to recover archived confidential values for authorized readers.',
        [
            ['Which primitive best fits the public verification goal?', 'A digital signature with a public verification key', 'The verifier need not have the private signing key.', 'An HMAC with the verification key shared with every customer', 'That also gives customers the shared ability to create MACs.', 'A public checksum distributed alongside the manifest without a trusted source', 'It does not establish publisher authenticity.'],
            ['What fits the recoverable confidential record?', 'Authenticated encryption with managed keys', 'Authorized readers can recover contents while other parties cannot and integrity is checked.', 'A password hash', 'It is designed for verification without recovery.', 'A digital signature on plaintext', 'Signing does not conceal the content.'],
            ['What additional rule helps distinguish a valid old manifest from the current authorized release?', 'Validate trusted release identity or revision under a freshness and replay policy', 'A previously signed document can remain cryptographically valid.', 'Increase the signature size alone', 'Size does not define which release is current.', 'Use the plaintext checksum as a replacement for authorization', 'A checksum does not bind the release to a trusted publisher.'],
            ['Which observation confirms the public key has the intended role?', 'It verifies existing valid signatures without needing private signing material', 'Public verification is separated from signature creation.', 'Every authorized reader knows the same signing secret', 'That is a different trust model.', 'The original manifest cannot be read after verification', 'Manifests are meant to be visible.'],
        ],
        ['Choose a primitive for each protected asset and justify key ownership.', 'Sign the visible manifest with a protected private key and publish the corresponding trusted public key. Encrypt recoverable confidential values with authenticated encryption and restrict approved decryption keys.'],
        ['Give negative tests that verify the chosen properties.', 'Change a signed fixture and verify validation fails. Use a wrong key or changed ciphertext for encrypted data and confirm no plaintext is accepted. Test an old valid manifest against freshness policy.'],
        label: 'Choose a primitive from the required property',
    ),
    '35-1' => $review(
        'Treat an exposed credential as compromised until revoked. Removing it from a source file reduces future exposure but does not invalidate copies. Contain access, replace the key through approved channels, and use scoped logs to assess impacted operations.',
        'Triage a synthetic read-only provider credential found in build logs.',
        "The provider credential could read billing exports.\nIt appeared in logs for two hours and was downloadable by some build users.\nProvider can revoke the key independently of issuing a new one.\nKeep evidence of exposure window and account activity.",
        ['Identify the containment action that stops further credential use.', 'Find affected applications and rotate them to a properly scoped replacement.', 'Define which records and owners support the investigation.'],
        'The old key is revoked, legitimate access and service recovery are verified, and the potential exposure scope is documented without recirculating the credential.',
        'Cleaning up the original log entry does not revoke already distributed copies.',
        'Revoke or restrict the credential promptly in line with incident policy, provision a replacement through the secret manager, check provider activity against its scope, and fix the leak path. Preserve minimally necessary evidence.',
        ['Verify the retired key is rejected and the replacement works.', 'Check the affected service is using the intended scope and version.', 'Run a fake-secret build fixture and verify it is absent from logs and generated artifacts.'],
        ['OWASP secrets management and incident response' => $owasp.'Secrets_Management_Cheat_Sheet.html'],
        'An API read token was copied into a debug artifact. The artifact is now hidden. The token is still active and successfully checks provider access during a controlled test.',
        [
            ['What action ends the old token’s authorization?', 'Revoke it at the provider or otherwise disable its permission', 'Artifact removal does not change server authorization.', 'Remove it only from the visible build artifact', 'Earlier copies can still be used.', 'Change the variable name used by the application', 'The provider validates token material, not local names.'],
            ['What evidence helps determine the response scope?', 'The token’s permissions, exposure window, access logs, and known artifact readers', 'These bound potential and observed impact.', 'Only the number of times the build was re-run', 'Build count cannot establish provider usage or permissions.', 'Only current provider health', 'Availability does not describe access during exposure.'],
            ['What should replacement verification cover?', 'The new credential has required least privilege and dependencies can use it', 'Service continuity must be restored without broadening permissions.', 'Every former permission is always kept by default', 'The incident can reveal unnecessary scope.', 'The new credential is copied into the same debug log for comparison', 'That repeats the original leak.'],
            ['Which prevention test addresses this source directly?', 'Run the build with a synthetic marker and inspect expected outputs for exclusion', 'It tests the path previously exposing the value.', 'Only verify the token appears encrypted in the secret manager', 'It does not test the debug output path.', 'Rotate periodically without inspecting output', 'Rotation alone leaves repeated leakage possible.'],
        ],
        ['State the immediate recovery order and the verification.', 'Contain or revoke the exposed token, scope its use and the leakage window, deploy a least-privilege replacement, verify retired rejection and legitimate operation, and repair and test the output path.'],
        ['Which evidence should survive without redistributing the token itself?', 'Preserve time windows, access and security events, affected systems, a non-secret token identifier, and incident decisions through approved channels.'],
        label: 'Respond to a credential leak safely',
    ),
    '35-2' => $review(
        'A data inventory maps what is collected, why it is needed, where it goes, who can access it, and when it is removed. Retention needs verification across primary data, derived copies, and workflows that can restore older copies.',
        'Map identity-search data and set a product retention policy across active and backup stores.',
        "Support search collects email for case lookup.\nApplication store, search index, structured telemetry, and backups are in scope.\nThe feature needs the link for 30 days after closure.\nOperational aggregate counts need no email addresses.",
        ['Inventory each storage or transfer path and its owner.', 'Separate the email lookup purpose from metrics that need only aggregate counts.', 'Explain how active deletion and backup recovery behavior will be verified.'],
        'Email remains only in necessary scoped stores for the approved period, derived reads stop returning expired records, and restore handling is explicitly tested.',
        'Trace downstream copies separately. Deleting the primary row alone does not describe every destination.',
        'Record purpose and scope per field, minimize copies, and implement service-specific lifetimes and access rules. Verify how retained backups are protected and how restores reapply active retention rules.',
        ['Check the inventory against actual data flows and log schemas.', 'Expire a synthetic closed case and verify the app and index no longer expose it.', 'Restore a test backup and verify the approved expiry and deletion procedures are reapplied.'],
        $privacy,
        'A product stores delivery contact information in an order database and a query index. Analytics needs aggregate regional counts. The approved policy removes active contact lookup 14 days after delivery.',
        [
            ['Which decision minimizes analytics data?', 'Compute regional counts without shipping raw contact data to analytics', 'The analytical purpose can use aggregate results.', 'Copy all contact fields so future metrics are possible', 'That expands collection beyond the stated need.', 'Replace field labels while retaining all values', 'Renaming does not limit data collection.'],
            ['What should be verified after active deletion?', 'The delivery data is absent from both primary lookup and derived index results', 'Both paths can expose information independently.', 'Only the database delete returned success', 'An index can still contain the entry.', 'The archive metric still has the original address', 'The metric needs only aggregate figures.'],
            ['How should restores relate to retention?', 'Reapply the approved policy where necessary before restored data is active', 'A backup may reintroduce records no longer eligible for access.', 'Assume backups could never contain previously active records', 'Historical backups are expected to contain older state.', 'Keep all restored copies active indefinitely', 'This would violate the stated active retention requirement.'],
            ['Which information belongs in the inventory?', 'Field purpose, store and transfer paths, owners, access, retention and deletion behavior', 'It makes system obligations traceable.', 'Only user-facing form labels', 'Labels do not account for internal copies.', 'Only the deployed database service names', 'Service names omit purposes and data flow.'],
        ],
        ['Draft the minimum inventory entry for an email field used in case lookup.', 'Record the purpose, storage and transfer destinations, authorized roles, data owner, retention start and end, and deletion and backup procedures. Exclude it from unrelated metrics.'],
        ['Describe how to validate the expiry path end to end.', 'Use a synthetic identity, observe permitted lookup before expiry, advance to expiry, and verify the database view and index no longer expose it. Test relevant restoration handling.'],
        label: 'Inventory data copies and verify retention',
    ),
    '35-3' => $review(
        'Export features combine access control, sensitive data handling, and long-lived copies. Make a data-flow model and connect each prioritized risk to a control, owner, and test at the affected boundary.',
        'Review an audit-log export that can outlive a support role assignment.',
        "Support manager requests export for workspace W.\nQueue worker builds a private archive.\nApplication offers retrieval for 12 hours and records access.\nA role may be revoked while the job runs.\nPolicy: only current authorized managers may receive contents.",
        ['Map request, worker, storage, and retrieval boundaries.', 'Place authorization and expiration checks where outcomes are decided.', 'Choose minimal access events that reveal neither archive contents nor secret links.'],
        'The request and actual download respect required scope, revocation is honored, and lifecycle events provide audit evidence.',
        'Review when authority can change and which stage still controls access to content.',
        'Use scoped query and trusted worker inputs, private storage, a short approved lifetime, and current download authorization. Document cleanup and test role changes and lifecycle events.',
        ['Request and retrieve as an allowed synthetic manager.', 'Revoke the role before retrieval and confirm the app denies it.', 'Advance to expiry and check storage cleanup and minimal audit signals.'],
        ['OWASP threat modeling guidance' => $owasp.'Threat_Modeling_Cheat_Sheet.html'] + $privacy,
        'An organization export contains audit events. Members may lose export privileges after job submission. Links can be shared by recipients. The product requires authorization at the moment archive content is requested.',
        [
            ['Which boundary must enforce current privileges?', 'The archive retrieval operation', 'Authorization there reflects changes that occurred after job creation.', 'Only the controller that requested the job', 'Its decision may be stale by retrieval.', 'The worker’s initial request log only', 'A log does not enforce access.'],
            ['What supports the product rule when a link is shared?', 'Require authenticated current authorization when retrieving archive bytes', 'Possession of a link alone must not authorize access.', 'A long-lived bearer URL issued at job submission', 'It may remain usable after revocation.', 'A clear text workspace name in the filename', 'Naming does not enforce privileges.'],
            ['What belongs in a useful access audit record?', 'Scoped resource identity, actor or approved identifier, time, and outcome', 'It allows review without copying the exported contents.', 'A copy of the archive contents', 'That creates another unneeded sensitive store.', 'The full transfer token or URL', 'That may expose credentials or a direct access grant.'],
            ['What test catches stale permission assumptions?', 'Request as an allowed manager, revoke permission, then attempt retrieval', 'The operation crosses the policy-change boundary.', 'Run two allowed requests without changing privileges', 'Both may pass with a stale policy.', 'Run the cleanup worker before archive creation', 'That does not check revocation.'],
        ],
        ['Propose three controls and where each is enforced.', 'At submission, verify workspace and actor scope. At generation, enforce scoped data selection and private storage. At download, require current authorization, enforce expiry, and record safe audit events.'],
        ['Describe a negative test with an expected auditable outcome.', 'Create an export while authorized, revoke the role, and try retrieval. Verify the response returns no content and a minimal denial event exists.'],
        label: 'Threat-model the life of an export archive',
    ),
    '35-4' => $lab(
        'A model request is a data transfer. Build it from the fields approved for the task. Filtering only one known secret field leaves unexpected or nested data eligible. Treat the provider call and any prompt logging as separate boundaries to verify.',
        'Construct a minimal AI support request from approved tags and issue category.',
        ['Run the fixture with fake contact and attachment data.', 'Build the provider payload with only the approved fields.', 'Check that a future unknown field never reaches the example request.'],
        'The starter submits whole ticket data. The fix includes only two synthetic task fields.',
        'Start from the approved task schema rather than from the raw ticket.',
        <<<'PHP'
function assistantInput(array $ticket): array
{
    return $ticket;
}
$ticket = [
    'category' => 'shipping', 'tags' => ['late', 'tracking'],
    'contact' => 'customer@example.test',
    'attachments' => ['SYNTHETIC_PRIVATE_FILE'],
    'later' => ['reference' => 'SYNTHETIC_FUTURE_REGION'],
];
$payload = assistantInput($ticket);
$bytes = json_encode($payload, JSON_THROW_ON_ERROR);
echo $bytes, PHP_EOL;
PHP,
        'return $ticket;',
        "return ['category' => \$ticket['category'], 'tags' => \$ticket['tags']];",
        ['Exact approved schema' => 'array_keys($payload) === ["category", "tags"]', 'Approved data retained' => '$payload === ["category" => "shipping", "tags" => ["late", "tracking"]]', 'Contact and attachment excluded' => '!str_contains($bytes, "customer@example.test") && !str_contains($bytes, "SYNTHETIC_PRIVATE_FILE")', 'Unrecognized nested fields excluded' => '!str_contains($bytes, "SYNTHETIC_FUTURE_REGION")'],
        $privacy + ['NIST generative AI risk-management profile' => 'https://www.nist.gov/publications/artificial-intelligence-risk-management-framework-generative-artificial-intelligence'],
        'A support AI job needs a product category and approved diagnostic codes. Tickets also hold names, contact details, and unrestricted notes. The team tests an integration with a fake recording the provider body.',
        [
            ['Which outbound contract best fits the allowed use?', 'A bounded payload built from the approved category and diagnostic-code fields', 'The task can operate with product data only.', 'A full ticket after removing the customer name', 'Several remaining fields may still carry private data.', 'Full notes because the model was told to ignore personal details', 'The data has already crossed the boundary.'],
            ['Which test detects future nested-data transfer?', 'Insert a synthetic marker in a newly introduced nested field and inspect captured outbound bytes', 'The boundary should exclude unknown input regardless of structure.', 'Assert one top-level name is absent', 'That does not cover future or nested fields.', 'Only verify the provider responds quickly', 'Timing says nothing about submitted data.'],
            ['What should apply to the approved diagnostic-code fields?', 'Enforce the expected enum or structured format for each allowed field', 'Approved field names alone do not constrain arbitrary values.', 'Allow raw notes inside those fields without validation', 'This can expand what is transferred beyond the approved contract.', 'Add full attachment content to improve accuracy', 'It is outside the stated task need.'],
            ['What other boundary merits independent review?', 'Application prompt logging, provider retention, and access to outputs', 'Narrow input alone does not control all resulting life-cycle risks.', 'Provider retention alone, because local log retention follows it automatically', 'Local diagnostics have an independent policy.', 'Only filters on the UI that displays output', 'UI checks do not govern how prompts and results are stored.'],
        ],
        ['Define the outbound boundary for support categorization.', 'Use enumerated application fields that fulfill the task and omit arbitrary notes and identifiers. Validate the selected values, use approved provider handling, and apply the same data-minimization policy to diagnostics.'],
        ['How do you verify the actual serialized request remains small and approved?', 'Feed diverse test tickets containing synthetic sensitive markers. Capture outgoing payload and relevant logs. Assert exact allowed keys and values and absence of every synthetic marker.'],
    ),
];
