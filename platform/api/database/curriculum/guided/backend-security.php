<?php

$lab = require __DIR__.'/support/design-lab.php';
$review = require __DIR__.'/support/artifact-exercise.php';
$owasp = 'https://cheatsheetseries.owasp.org/cheatsheets/';

return [
    '21-0' => $review(
        'A server fetching a URL uses its own network reachability. For imports from known partners, constrain approved destinations, enforce the rule at the outbound connection boundary, and prevent redirects from moving a permitted request outside policy.',
        'Review outbound controls for a partner-only catalog feed import.',
        "Product accepts feeds only from partner.example.test over HTTPS.\nRedirects are disabled by policy.\nAcceptance fixture replaces all outbound I/O with a recording fake.\nGeneric test destination: unrelated.example.test.",
        ['Define how the app accepts only the approved HTTPS destination.', 'Define a separate egress rule around what connections are permitted.', 'Use the fake to prove rejected requests never reach the connection step.'],
        'Known approved partner requests reach the fake. Unapproved destinations and redirect responses do not cause additional requests.',
        'A validation rule on the initial request cannot govern any destination that the client subsequently follows without enforcing policy again.',
        'Choose a catalog of configured partner sources when practical. Require the expected HTTPS origin and a bounded request. Keep redirects disabled under this policy and enforce network egress restrictions independently.',
        ['Use a configured partner feed and observe one permitted synthetic request.', 'Use an unrelated test destination and assert the fake records no connection.', 'Return a redirect from the fake and verify no follow-up is attempted.'],
        ['OWASP server-side request forgery prevention' => $owasp.'Server_Side_Request_Forgery_Prevention_Cheat_Sheet.html'],
        'A supplier sync accepts three configured feeds. A proposed feature permits redirects even though the product allows only those explicit supplier origins.',
        [
            ['What design narrows caller control most directly?', 'Select a configured feed ID that the server resolves from its approved catalog', 'The application supplies the destination under its own policy.', 'Accept a complete URL when its display label is a supplier name', 'A label does not establish destination.', 'Treat any HTTPS host as a configured supplier', 'Transport security does not imply business approval.'],
            ['What should happen to a redirect when redirects are explicitly disabled?', 'Report the import could not follow the provider’s response', 'The client should only make the authorized outbound request.', 'Automatically follow it because the initial host was approved', 'An initial decision does not approve a second destination.', 'Replace the supplier identity with the response text', 'A response should not rewrite configured approval.'],
            ['What is the benefit of an independent outbound network policy?', 'It limits network reachability even if an application guard is missed', 'Different layers cover different failure modes.', 'It makes supplier responses always parse correctly', 'Network policy does not validate payload schemas.', 'It removes the need for time limits', 'Outbound timing still needs bounds.'],
            ['Which assertion proves a rejected import has no outbound effect?', 'The recording fake saw no attempted request', 'The connection boundary was never reached.', 'The interface showed a feedback banner only', 'A banner does not reveal I/O that already occurred.', 'The supplier name was displayed in uppercase', 'Formatting does not establish destination enforcement.'],
        ],
        ['Propose application and infrastructure controls for known supplier URLs.', 'Resolve configured feed identifiers, allow only approved origins and protocols, disable unnecessary redirects, and constrain outbound network access. Bound requests and record safe outcomes.'],
        ['Write the acceptance matrix for the importer.', 'Check a valid configured feed, an unapproved synthetic origin, and a synthetic redirect from an approved request. Assert exactly which outbound calls were attempted and what result the caller receives.'],
        label: 'Design a partner import allowlist',
    ),
    '21-1' => $review(
        'Secret rotation replaces a credential while keeping authorized services working. A staged rotation issues the new credential, distributes it through the secret manager, verifies real clients use it, and then revokes the old credential.',
        'Write a rotation sequence for a queue worker that caches a provider credential at startup.',
        "Provider supports two active credentials during transition.\nWeb instances reload configuration on deployment.\nLong-running workers read the credential only at startup.\nObservability shows credential version IDs, never secret values.",
        ['Choose the order so the old credential remains valid during rollout.', 'Include graceful replacement of workers and verification across every client type.', 'Define a cutoff and what to do if the old credential still appears in use.'],
        'Verified clients use the new credential before the old is revoked. Logs contain only version identifiers and outcomes.',
        'Writing a secret to the store does not imply a running worker has reloaded it.',
        'Issue a replacement, update the secret reference, roll or reload all client types, confirm new-version usage, then revoke the predecessor. If compromise is suspected, use the response policy for expedited revocation and operational impact.',
        ['Verify each client type can use the new secret in a controlled test.', 'Verify the old credential is rejected after revocation.', 'Check command output and logs for version identifiers only.'],
        ['OWASP secrets management and rotation' => $owasp.'Secrets_Management_Cheat_Sheet.html'],
        'An invoice provider allows both credential versions for ten minutes. Web instances load the new version, but report workers keep the old version in process memory.',
        [
            ['What is missing before routine old-credential revocation?', 'Refresh or restart report workers and verify new-version traffic', 'Running workers are still using the previous version.', 'Copy the previous secret into application logs for tracking', 'This would increase secret exposure.', 'Remove the new secret from the store', 'Clients need the replacement to finish rotation.'],
            ['What should observability record to distinguish versions?', 'A non-secret identifier for the credential version', 'Operators can identify usage without exposing credentials.', 'The full authorization header for every request', 'Those headers contain sensitive credentials.', 'The secret encoded as reversible text', 'Encoding is not secret protection.'],
            ['What confirms the last step completed?', 'The provider rejects the retired credential and valid requests using the replacement still succeed', 'Both revocation and service continuity are checked.', 'The secret reference was renamed', 'A rename does not revoke provider access.', 'One pod restarted successfully', 'That does not prove provider revocation.'],
            ['Which plan should be ready before the overlap window expires?', 'An explicit cutoff or controlled recovery path for clients that still have not reloaded', 'The overlap support is bounded.', 'An assumption every worker refreshes eventually', 'The observed workers load only at start.', 'A rollback that restores the old credential after it is revoked', 'Revocation can make that rollback invalid.'],
        ],
        ['Sequence creation, rollout, verification, and revocation.', 'Create a replacement with the required scope, update managed credentials, refresh all clients, verify version usage, and revoke the old credential. Verify both outcomes and update the runbook.'],
        ['How can you prove worker reload occurred without printing credentials?', 'Check authenticated canary success and provider telemetry grouped by non-secret version ID. Verify earlier-version traffic reaches zero before retirement.'],
        label: 'Rehearse secret rotation for long-running workers',
    ),
    '21-2' => $review(
        'A shell interprets command text. For controlled application operations, prefer the corresponding library API. If a process is essential, use a fixed executable and structured argument list, then validate options and values against the task’s domain.',
        'Review thumbnail generation for a library-first execution boundary.',
        "Allowed widths: 120, 240, or 480 pixels.\nInputs: stored image identity and requested width.\nAn approved thumbnail library can perform the operation.\nTest filename: Summer Market.jpg.",
        ['Validate the requested width as one of the agreed values.', 'Resolve the file through the authorized image record.', 'Use a library call and verify the filename remains one data value.'],
        'The permitted width and resolved file are passed to the library. Unsupported widths stop before any external work.',
        'The feature needs file conversion and has a suitable library; it does not require interpreting command text.',
        'Use the approved library interface with a controlled path and validated width. If some required conversion uses an external executable, pass arguments structurally without a shell and enforce allowed options, time, and output bounds.',
        ['Convert the benign case with spaces in the filename.', 'Reject an out-of-policy width and verify no conversion was attempted.', 'Capture intended process arguments in a test fake if an executable is required.'],
        ['OWASP operating-system command injection defense' => $owasp.'OS_Command_Injection_Defense_Cheat_Sheet.html'],
        'A document preview accepts A4 or Letter and stores uploads under generated paths. A supported library accepts an existing stream and a paper-size enum.',
        [
            ['Which approach is most direct for this preview?', 'Use the library with a checked enum and the resolved stream', 'It expresses the operation without shell syntax.', 'Compose a shell command line from the request fields', 'The feature has an API that avoids command interpretation.', 'Trust paper size as long as it contains a letter', 'That exceeds the declared enum.'],
            ['What should happen for an unsupported paper size?', 'Return a validation result before attempting conversion', 'The value is outside the feature contract.', 'Attempt conversion with any supplied option', 'This would allow inputs outside the known operation.', 'Silently replace the file with a blank document', 'That loses data and misstates the result.'],
            ['If an external executable becomes essential, how should inputs be supplied?', 'Use a fixed executable and structured arguments with domain validation', 'It avoids generating shell syntax from requests.', 'Keep one shell command with pieces copied from the request', 'That couples user data to command interpretation.', 'Choose the executable from the submitted filename', 'The file identity should not decide which program runs.'],
            ['Which benign filename helps verify structured argument handling?', 'A name with a space that must remain a single logical argument', 'It detects accidental whitespace splitting.', 'Only a name consisting of one letter', 'It does not exercise grouping.', 'No filename with the converter omitted', 'The expected operation is never invoked.'],
        ],
        ['Describe the conversion boundary and where checks live.', 'Validate the supported operation and size, resolve an authorized file identity, and call the library with typed data. Use a fixed executable with structured validated arguments only if no suitable library can perform the task.'],
        ['What should the conversion test observe besides success?', 'Observe correct resolved input and dimensions, a supported name containing spaces, and no converter call on invalid size. Check time and result handling for expected service errors.'],
        label: 'Choose a structured conversion interface',
    ),
    '21-3' => $lab(
        'A log should contain the fields an operator needs for diagnosis. Selecting explicit safe fields avoids copying credentials or personal details that may be present in a request now or added later.',
        'Preserve useful request context while removing full request bodies from log output.',
        ['Run the sample request with synthetic secret and contact markers.', 'Construct the log from named safe fields rather than starting from the entire request.', 'Verify the allowed fields still show the operation outcome and correlation ID.'],
        'Starter emits fake credential and contact markers. Fixed emits only the request ID, operation, and outcome.',
        'Start with an empty output schema. Add fields only if there is a concrete need and the fixture marks them safe.',
        <<<'PHP'
function logEvent(array $request): array
{
    return $request;
}
$request = [
    'request_id' => 'req-101', 'operation' => 'invoice.preview', 'outcome' => 'invalid',
    'authorization' => 'FAKE_CREDENTIAL_ABC', 'contact' => 'example@example.test',
    'extra' => ['new_secret_field' => 'FAKE_FUTURE_FIELD'],
];
$event = logEvent($request);
$encoded = json_encode($event, JSON_THROW_ON_ERROR);
echo $encoded, PHP_EOL;
PHP,
        'return $request;',
        <<<'PHP'
return [
        'request_id' => $request['request_id'],
        'operation' => $request['operation'],
        'outcome' => $request['outcome'],
    ];
PHP,
        ['Exact event schema' => 'array_keys($event) === ["request_id", "operation", "outcome"]', 'Useful outcome and request ID remain' => '$event["outcome"] === "invalid" && $event["request_id"] === "req-101"', 'Credential and contact absent' => '!str_contains($encoded, "FAKE_CREDENTIAL_ABC") && !str_contains($encoded, "example@example.test")', 'Future unknown field remains excluded' => '!str_contains($encoded, "FAKE_FUTURE_FIELD")'],
        ['OWASP logging and data exclusions' => $owasp.'Logging_Cheat_Sheet.html'],
        'A support log must show request ID, action name, and failure category. A new client adds contact information to a nested request object. Existing logging records the whole object minus the password key.',
        [
            ['Which design avoids logging future client fields by default?', 'Construct a log record from a small allowlist of known-safe fields', 'Unknown fields are excluded unless explicitly reviewed.', 'Remove only currently known top-level secret keys', 'New and nested sensitive data can remain.', 'Publish the request object only for failing requests', 'Failure data can still contain sensitive content.'],
            ['Which field supports correlating support events without exposing a credential?', 'A safe request correlation identifier', 'It links events without providing account access.', 'The current authorization header', 'That can contain a usable credential.', 'The complete reset link for the user', 'That can reveal a sensitive token.'],
            ['What should logs show for the failed action under this contract?', 'The safe operation and categorized outcome', 'Operators retain the required diagnostic information.', 'The full inbound body for context', 'The contract does not need the body.', 'Only a random number that changes across events', 'It gives no stable operational context.'],
            ['Which test exercises a future nested-field risk?', 'Pass a synthetic marker in an unknown nested field and confirm output excludes it', 'The desired protection must apply beyond current names.', 'Check the password key on one empty object', 'The nested data path stays untested.', 'Verify the log format is JSON', 'Serialization format does not select safe fields.'],
        ],
        ['Define the log event for the support workflow.', 'Use the safe request identifier, action name, and failure category. Carry only reviewed plain fields and check all sinks that receive the event.'],
        ['How would you check an exception path that previously dumped the inbound request?', 'Trigger the error using synthetic marked fields and inspect the captured log. Assert approved fields persist and no credential, contact, or unexpected nested marker appears.'],
    ),
    '21-4' => $review(
        'A data transfer format lets clients describe values without asking the server to reconstruct application objects. Parse JSON for an external contract, validate its shape and limits, then map accepted fields to internal types in application code.',
        'Replace an object restoration proposal with a versioned data contract for saved filters.',
        "Supported filter payload version: 1.\nFields: version, category, limit.\ncategory is a supported enum and limit is an integer from 1 to 100.\nUnknown fields are rejected.\nThe service owns object construction after validation.",
        ['Describe what the parser accepts and what the schema check accepts.', 'List which values reach the internal filter factory.', 'Define outcomes for malformed JSON, an unknown field, and an unsupported version.'],
        'Only validated version-1 primitive data reaches the service’s own filter constructor.',
        'JSON parsing and schema validation answer two different questions.',
        'Use a bounded JSON parser and enforce shape, types, ranges, and version. Construct the known application type from selected primitive fields. Test rejection before any downstream action.',
        ['Load a valid filter and verify exact choices passed to the factory.', 'Reject malformed or unknown-version values.', 'Verify no factory or query call occurs when validation fails.'],
        ['OWASP deserialization guidance' => $owasp.'Deserialization_Cheat_Sheet.html'],
        'A report importer accepts a client document defining date range, format, and page size. The format supports two values and page size is bounded. The team wants to load application objects from submitted data.',
        [
            ['Which interface fits the report contract?', 'Parse bounded JSON and map validated fields into a server-owned data type', 'The client describes report choices while code owns the object.', 'Accept a server class name from the request', 'That exposes implementation choices beyond the report contract.', 'Send every parsed value directly into report execution', 'Valid JSON can still have invalid fields.'],
            ['What must happen after parsing succeeds?', 'Validate structure, supported values, types, and bounds', 'Syntax validity is less specific than the report contract.', 'Trust any value because it was syntactically valid', 'Malformed business data can still be valid JSON.', 'Enable every supported application type', 'The feature needs a narrow known type.'],
            ['Where should an unsupported page size be rejected?', 'Before constructing or running a report', 'The invalid value should not cause downstream work.', 'Only after storing the report result', 'The invalid input would already have had effects.', 'In a browser-only warning', 'Server-side behavior remains exposed to invalid clients.'],
            ['Which assertion verifies validation stops downstream processing?', 'The report factory or runner receives no call for invalid input', 'The test observes the boundary.', 'Only check that the raw string is short', 'Short inputs can still violate the schema.', 'Check only whether JSON was parsed', 'That does not establish business validation.'],
        ],
        ['Define the parsing, validation, and mapping boundaries.', 'Parse JSON under size limits, validate supported version and bounded fields, then create the known report request object with only accepted values. Return errors before initiating work.'],
        ['Give a positive case and two failures to test.', 'Use one supported version with valid fields. Then test an unsupported version and an out-of-range page size. Assert neither failure reaches report construction or execution.'],
        label: 'Map validated JSON to an application type',
    ),
    '21-5' => $review(
        'A threat model starts with the thing you must protect, who can act, and where data crosses an authority boundary. Turn each prioritized concern into a control and observable check so the model can shape the design.',
        'Create a small threat model for exports that contain workspace contact data.',
        "Actors: workspace member, export admin, queue worker.\nData flow: create request → queue → object storage → application download.\nRules: only current workspace admins can download; files expire after a day; events must be auditable.",
        ['Mark the boundaries at request submission, worker execution, and file retrieval.', 'Identify where current workspace authorization, file retention, and audit events belong.', 'Write tests for role changes and for expiry using synthetic data.'],
        'The model connects each concrete data-protection rule to a control and a reproducible defensive test.',
        'Start with who can receive the export and whether that can change between steps.',
        'Track workspace ownership with the export record, apply authorization at request and download, use private storage and explicit expiry, and log safe lifecycle events. Check role changes and cleanup at their real boundaries.',
        ['Create a synthetic export as an authorized admin and download the correct archive.', 'Remove the admin role and verify the next download request cannot retrieve the file.', 'Advance the clock and verify expiry policy and cleanup effects.'],
        ['OWASP threat modeling process' => $owasp.'Threat_Modeling_Cheat_Sheet.html'],
        'A report is generated asynchronously, contains contact information, and remains available for 24 hours. Workspace roles can change while generation is underway.',
        [
            ['What should the first design pass identify?', 'Protected data, actors, data flow, and trust boundaries', 'These define the scope of threats and controls.', 'The color of the progress icon', 'Presentation does not establish the data boundary.', 'Every possible endpoint name', 'Names alone do not identify authority or data flow.'],
            ['Where is current download authorization enforced?', 'On the download request using current workspace rules', 'Permissions can change after the task is created.', 'Only when the initial job enters the queue', 'Its earlier permissions may have become stale.', 'Only when the report filename is chosen', 'A filename does not authenticate a caller.'],
            ['Which evidence supports the retention requirement?', 'A controlled expiry case that verifies access denial and cleanup according to policy', 'The expiration has both user-visible and stored-object effects.', 'A screenshot of the 24-hour label', 'The text does not prove enforcement.', 'Counting current admins', 'Role count does not prove object lifetime.'],
            ['What makes a control item actionable in the model?', 'A named boundary, an owner, and a testable expected outcome', 'The team can implement it and verify the result.', 'A general instruction to make the feature secure', 'It does not tell the team what to change or test.', 'A list of tools without a protection rule', 'Tool names do not define behavior.'],
        ],
        ['Draw the report flow and identify two priority controls.', 'Trace request to queue, storage, and download. Ensure workspace ownership follows the report and enforce current authorization on retrieval. Keep the object private with explicit expiry and auditable lifecycle events.'],
        ['How should the model be checked after a product change?', 'Update the changed actors, data flow, and boundaries. Re-evaluate prioritized controls and run the affected role, retention, and audit tests using representative synthetic records.'],
        label: 'Model a workspace export’s trust boundaries',
    ),
];
