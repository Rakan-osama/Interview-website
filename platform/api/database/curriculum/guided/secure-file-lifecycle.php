<?php

$lab = require __DIR__.'/support/design-lab.php';
$review = require __DIR__.'/support/artifact-exercise.php';
$storage = ['Laravel filesystem' => 'https://laravel.com/docs/12.x/filesystem'];
$uploads = ['OWASP file upload guidance' => 'https://cheatsheetseries.owasp.org/cheatsheets/File_Upload_Cheat_Sheet.html'];
$signed = ['Amazon S3 presigned URL permissions and expiry' => 'https://docs.aws.amazon.com/AmazonS3/latest/userguide/using-presigned-url.html'];

return [
    '49-0' => $review(
        'Direct upload sends file bytes directly from a client to object storage. The server still owns authorization, the scoped destination, and final acceptance. An upload acknowledgment only says storage received bytes.',
        'Design direct upload for expense attachments that remain quarantined until approved.',
        "Actor 12 can attach files to draft expense 81 for tenant 4.\nServer allocates an opaque object key and short-lived upload permission.\nAttachment maximum is 4 MiB.\nOnce storage reports success, server validates the exact object and queues review.",
        ['Create a record that ties the upload to actor, object key and expense.', 'Choose which size, lifetime and object key constraints the upload mechanism can enforce; verify application limits afterward.', 'Define when retrieval becomes permitted.'],
        'Upload is bounded and tied to the authorized expense. The stored object remains private and is accepted only after server-side verification and processing.',
        'Issuing an upload capability and accepting uploaded content happen at different boundaries.',
        'Authorize and persist a narrow upload intent, issue the provider’s bounded mechanism, then verify intended identifier, size and metadata against the actual uploaded object. Process privately and promote only a validated artifact.',
        ['Exercise an authorized intent and verify private object state.', 'Verify an oversized or wrong-object completion cannot activate the attachment.', 'Verify processing approval is required before a permitted download.'],
        $uploads + $signed,
        'A profile photo is uploaded directly to private object storage. The browser reports success and submits an object identifier. The server tracks authorized upload intents and scan state.',
        [
            ['Which identifier may the server accept at completion?', 'The exact object allocated in the matching scoped intent', 'It ties uploaded bytes to the authorized operation.', 'Any object in the bucket with a matching filename', 'A display name does not prove intent or scope.', 'Only the username supplied anew in the completion body', 'This ignores the stored authority and object key.'],
            ['What does browser upload success prove?', 'The storage request returned success to the browser', 'It does not establish application validation or file eligibility.', 'The object passed server-side review', 'Review is a later separate step.', 'The object must now become public', 'Storage success does not change privacy policy.'],
            ['Which limits are needed even with a short expiry?', 'The supported upload scope and size policy plus verification of the actual object', 'A low TTL is not a size or content policy.', 'Only the number of uploader components on the page', 'UI components do not constrain storage.', 'Only type text supplied by the browser', 'Client metadata is not authoritative content evidence.'],
            ['What should the UI show before scan approval?', 'A private pending or reviewing state without access to unapproved content', 'The state should reflect the file lifecycle.', 'A normal active attachment with public preview', 'It has not passed the acceptance boundary.', 'An immediate finalized record based on browser file selected', 'Selection does not establish upload or validation.'],
        ],
        ['Write the upload intent and acceptance workflow.', 'Establish actor and expense scope, allocate an opaque key, issue short-lived permission with supported bounds, verify the expected stored object server-side, then process and publish only after approval.'],
        ['Which test catches trusting a completion call before verifying storage?', 'Submit completion for the wrong or missing test object and assert the specified error and no active attachment. Verify an intended object enters pending review rather than active state.'],
        label: 'Bind a direct upload to a verified intent',
    ),
    '49-1' => $review(
        'The upload name and declared type are metadata from the client. Content inspection and a supported decoder give stronger evidence for the allowed media type, but processing should still have explicit limits and an isolated serving policy.',
        'Review image acceptance for a preview service.',
        "Accepted types: JPEG and PNG.\nMaximum uploaded size: 3 MiB.\nMaximum decoded dimensions: 4000×4000.\nA benign fixture file is named vacation.png but is plain text.\nThe service generates and serves its own safe preview representation.",
        ['Reject unsupported content even when the extension appears valid.', 'Define size, decoded dimensions and resource checks before promotion.', 'Verify the service publishes the intended safe derivative under the correct delivery policy.'],
        'The mislabeled fixture is rejected. Valid supported images within bounds are processed in a controlled environment and only authorized derivatives are served.',
        'The decoder contract and the upload byte limit control different risks.',
        'Use layered validation including an allowlist, content type observation, bounded decoding and actual image constraints. Quarantine originals and serve expected derivatives through a safe configured context.',
        ['Try a valid image and benign mislabeled text file.', 'Use an image that exceeds the defined dimensions and verify controlled rejection.', 'Verify an allowed preview has the expected response type and authorization.'],
        $uploads + $storage,
        'A photo pipeline accepts only two image formats. It sees a file with a matching extension, but the decoder says its contents are unsupported. Another valid file expands beyond the accepted pixel limit.',
        [
            ['Which conclusion follows for the first file?', 'Reject it because the policy requires supported decoded content', 'Filename alone does not establish image content.', 'Accept if its client-provided MIME agrees with the extension', 'Both are supplied by the client.', 'Store it as an accepted original but simply omit the preview', 'The stated acceptance condition has failed.'],
            ['Which policy addresses the second file?', 'Limit decoded dimensions and resource use independently of uploaded byte size', 'A compressed representation and decoded memory footprint differ.', 'Increase the dimension cap automatically for small uploads', 'Compressed size is not a reliable decoded limit.', 'Measure only the extension length', 'Naming does not bound decoding.'],
            ['When can an approved derivative become visible?', 'After the processor produces the expected safe output and access policy allows retrieval', 'Processing success and authorization are separate conditions.', 'When the user submits a filename', 'No output exists yet.', 'As soon as direct storage responds', 'It has not gone through accepted processing.'],
            ['Which regression verifies the scanner is not the sole guard?', 'Use benign wrong-format and over-limit fixtures, and inspect all acceptance outcomes', 'These enforce independent type and resource rules.', 'Use only an accepted low-resolution picture', 'Negative validation paths are untouched.', 'Check only that the upload queue eventually empties', 'Queue completion does not establish acceptance correctness.'],
        ],
        ['Describe the layers between upload and serving.', 'Use private quarantine, check policy on stored bytes, verify decodable supported format under bounds, generate known safe output, and authorize serving with expected response metadata.'],
        ['Which test proves mislabeled content cannot become an active attachment?', 'Upload a benign text fixture named like an image and assert it remains rejected, yields no derivative, and cannot be retrieved as an approved image.'],
        label: 'Validate uploaded content and processing limits',
    ),
    '49-2' => $lab(
        'A file processor can crash after storing a derivative and before recording local completion. Bind output identity to immutable input identity and pipeline version. Retry can then verify and adopt the same output or rebuild it safely.',
        'Make a crashed-then-retried file job resolve one output identity.',
        ['Run two attempts for the same input version.', 'Build the output key from the input identity and pipeline version, not the attempt.', 'Verify changed input versions and changed pipelines remain distinct.'],
        'Starter names two objects for one logical output. Fixed chooses one identity for both attempts.',
        'The job attempt is operational evidence but does not describe the derivative bytes.',
        <<<'PHP'
function outputKey(int $document, int $inputVersion, int $pipelineVersion, int $attempt): string
{
    return "preview/$document/$inputVersion/$pipelineVersion/$attempt";
}
$first = outputKey(40, 5, 2, 1);
$retry = outputKey(40, 5, 2, 2);
$newInput = outputKey(40, 6, 2, 1);
$newPipeline = outputKey(40, 5, 3, 1);
echo json_encode([$first, $retry, $newInput, $newPipeline]), PHP_EOL;
PHP,
        '"preview/$document/$inputVersion/$pipelineVersion/$attempt"',
        '"preview/$document/$inputVersion/$pipelineVersion"',
        ['Retry chooses original output' => '$first === $retry', 'Different input versions remain distinct' => '$newInput !== $first', 'Different pipelines remain distinct' => '$newPipeline !== $first', 'Another document keeps its own identity' => 'outputKey(41, 5, 2, 1) !== $first'],
        $storage + ['Amazon S3 conditional writes' => 'https://docs.aws.amazon.com/AmazonS3/latest/userguide/conditional-writes.html'],
        'A thumbnail worker writes output for a known document content version and pipeline revision, then stops before committing result metadata. A retry is started by a different worker process.',
        [
            ['Which key shape lets the retry find the intended output?', 'Document scope, immutable input version and pipeline revision', 'The logical output identity is stable across attempts.', 'Worker PID and current timestamp', 'Retries use different values.', 'Document’s current filename only', 'Different contents or revisions can share it.'],
            ['When is adopting an existing object appropriate?', 'After verifying it belongs to the intended output identity and meets validation requirements', 'Existence by itself does not establish correct or complete bytes.', 'For every object matching only the filename', 'Names can refer to different or incomplete files.', 'Only when a process ran under the same PID', 'The retry can be in any worker.'],
            ['Which change should create a different derivative identity?', 'A change to input content version or processing revision', 'It can change expected output.', 'A retry that is restating the same operation', 'It should target the same logical derivative.', 'A rename of an operational alert unrelated to processing', 'It does not alter the output contract.'],
            ['Which cleanup needs explicit scoping?', 'Orphaned or stuck output processing for objects not referenced by a live valid operation', 'Cleanup should not remove another active version.', 'Delete all derivatives after every retry regardless of references', 'That can delete live data.', 'Remove only output logs with no object inventory', 'That does not reconcile orphan storage.'],
        ],
        ['Explain the commit gap and how restart closes it.', 'Persist intended output identity, write with safe create/replacement rules, verify and commit metadata. On retry, inspect the expected object and adopt or rebuild it under the same identity.'],
        ['Which injected fault proves the repair?', 'Stop after object creation but before result metadata. Run the same job again and verify one valid object, one active metadata reference, and no duplicate publication.'],
    ),
    '49-3' => $review(
        'A signed download link is a temporary capability. The application authorizes issuance, while the storage provider may honor the link until expiry independently of later role changes. Keep credentials out of logs and choose serving based on required revocation behavior.',
        'Compare link-based access and application streaming for reports with immediate revocation.',
        "Reports stored privately.\nCurrent plan issues a 10-minute signed download URL to authorized users.\nRequirement: loss of access must block every new retrieval immediately.\nAnalytics captures navigation metadata by default.",
        ['Separate verifying issuance from enforcing current authorization on retrieval.', 'Identify the mismatch between link lifetime and immediate revocation.', 'Ensure any routing and analytics avoid capturing full URLs that are grants.'],
        'A private application route with current checks can match the stated immediate requirement for new retrievals. Temporary storage links need a policy that accepts their provider behavior.',
        'Expiration only sets the grant’s lifetime. It does not necessarily mirror application membership.',
        'Authorize before issuing any scoped short-lived capability, keep it private and out of logs, and choose a current-authorization serving path if immediate revocation is required. Verify the exact provider and deployment behavior.',
        ['Retrieve the authorized record and verify its private response.', 'Remove the privilege and assert the next application retrieval is denied.', 'Capture telemetry and verify it omits the signed URL and other capability material.'],
        $signed + $storage,
        'A support app issues temporary direct object links. A tenant manager loses their role while a previously issued link is still within its stated expiry. Product requires immediate revocation on new retrieval.',
        [
            ['Why can the existing link violate the product requirement?', 'Storage may honor the already issued capability independently until it expires', 'An application role change does not necessarily reach the provider’s grant decision.', 'Signed URLs do not have any expiry support', 'They can have expiry, but it is a separate boundary.', 'Issuance verification automatically reruns whenever the link is used', 'Direct storage retrieval may bypass the app entirely.'],
            ['What serving model can check current app permission per request?', 'An authorized application download route using private storage', 'The new request crosses the current policy boundary.', 'A longer link issued before the manager was removed', 'That increases the period of independent access.', 'Only an object display name prefixed with tenant ID', 'Naming does not enforce the current role.'],
            ['What issue does a full signed URL in diagnostics create?', 'Someone with access to that diagnostic may obtain a valid temporary grant', 'A bearer-style capability needs protection wherever copied.', 'The provider automatically shortens expiry when the URL is logged', 'Logging does not alter provider expiry.', 'The object becomes encrypted under a new key', 'Diagnostic handling does not change the object.'],
            ['Which test demonstrates actual revocation behavior?', 'Obtain authorized access, revoke the role, and make another retrieval at the relevant boundary', 'It verifies both semantics and timing.', 'Only assert all new URLs expire eventually', 'That does not measure immediate revocation.', 'Only inspect the issuance controller code', 'The storage provider may enforce a different runtime contract.'],
        ],
        ['Choose between issuance and per-use authorization for this policy.', 'Use per-request authorization with private object retrieval for the immediate requirement. Where the policy accepts a short independent grant, authorize the issuance and scope, expire and protect the capability.'],
        ['Give a verification for role loss and capability leakage.', 'Retrieve before and after revocation, assert the required denial, and capture sanitized logs and analytics to ensure no similarly sensitive grant is emitted.'],
        label: 'Match download authorization to revocation requirements',
    ),
    '49-4' => $review(
        'Document deletion can affect an original, several derivatives, metadata, and backups. Validate ownership and retention. Track each intended removal and reconcile partial results so the app can block reads without falsely reporting physical cleanup complete.',
        'Design a recoverable private document deletion when one derivative store is unavailable.',
        "Doc D82 belongs to tenant 4, no active retention hold.\nObjects: original, preview, OCR output.\nOriginal and preview delete successfully; OCR delete times out.\nProduct hides a document once approved deletion begins but reports cleanup progress separately.",
        ['Validate authority and the stated retention rule before starting.', 'Persist the operation and exact owned objects.', 'Mark intended deletion state, retry the uncertain derivative removal, and verify completion accurately.'],
        'D82 is hidden once deletion starts. Storage cleanup remains pending until every required owned object’s outcome is verified.',
        'Application visibility and verified object deletion answer different questions.',
        'Use authenticated ownership and retention checks, persist a versioned list of owned artifacts, revoke access as required, and retry/reconcile deletions independently. Keep an approved audit record without content.',
        ['Verify a retention-blocked delete leaves all state and file data unchanged.', 'Timeout one derivative cleanup and assert reads are denied while cleanup remains pending.', 'Retry and verify all tracked objects and metadata reconcile to the complete state.'],
        $storage + ['NIST Privacy Framework' => 'https://www.nist.gov/privacy-framework'],
        'An approved deletion for D60 covers a private source file and two generated copies. One copy deletes, the other returns an uncertain timeout. A live neighboring document has a similarly named object.',
        [
            ['What should the cleanup worker target?', 'Only exact managed object identities tied to the approved D60 operation', 'A similar name does not establish ownership.', 'Every object with a shared name prefix regardless of owner', 'This can delete another tenant’s valid document.', 'Only object names supplied by the current browser request', 'Deletion should follow the authoritative inventory.'],
            ['When should cleanup be called complete?', 'When all required removals are verified under the applicable policy', 'Timeout leaves an unresolved result.', 'After any one derivative is removed', 'Other copies may still exist.', 'Immediately after hiding the document in the UI', 'Logical access and storage cleanup differ.'],
            ['What does a documented retention hold change?', 'Whether deletion may begin, or how the request is staged under policy', 'The policy must govern approved removal.', 'Only the log severity after deletion already happened', 'Enforce the hold before irreversible effects.', 'It lets any requester delete more assets', 'Retention does not extend requester authority.'],
            ['Which operational check protects against a retry damaging neighbors?', 'Retry exact owned identifiers and verify a neighboring document still exists', 'It observes operation scoping under failure.', 'Verify the common name still appears in UI cache', 'Cache contents do not prove object survival.', 'Only look for expected deletion of one known object', 'An unrelated object could still be affected.'],
        ],
        ['Outline the state changes from approved request through complete cleanup.', 'Validate scope, owner and holds. Persist owned object identities and enter deleting. Enforce access policy, process removal with retries, reconcile authoritative storage outcomes and audit completion.'],
        ['How would you test partial deletion and reconciliation?', 'Force a timeout on one derivative while others delete. Verify the app denies access, cleanup stays pending, and a scoped retry removes the intended object while preserving unrelated data.'],
        label: 'Delete a private document and derivatives with verified cleanup',
    ),
];
