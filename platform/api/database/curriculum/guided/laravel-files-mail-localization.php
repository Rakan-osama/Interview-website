<?php

$lab = require __DIR__.'/support/design-lab.php';
$review = require __DIR__.'/support/artifact-exercise.php';
$files = ['Laravel filesystem' => 'https://laravel.com/docs/12.x/filesystem'];
$notifications = ['Laravel notifications' => 'https://laravel.com/docs/12.x/notifications'];

return [
    '16-0' => $review(
        'Private storage holds the bytes. A download handler decides whether the current user may receive those bytes. A temporary storage URL grants access until its expiry to whoever holds it, so its issuance belongs after the permission check.',
        'Design the download boundary for a document whose access can be revoked at any time.',
        "Workspace document: d-45\nRole: reviewers may read while assigned\nRequirement: removal takes effect on the next download request\nCurrent proposal: authorize once, then return a URL valid for one hour",
        ['Trace a download immediately after reviewer removal.', 'Decide where to enforce permission for every new download request.', 'Choose which document metadata and file contents should appear in access logs.'],
        'The endpoint checks current permission on every request and streams the stored document only when authorized.',
        'Compare the lifetime of the temporary grant with the required revocation time.',
        'Keep the object private and put the permission check on the application download route. Resolve a stored object key from the authorized document record and stream it. Use expiring storage URLs only when their validity matches the revocation policy.',
        ['Allow a currently assigned reviewer to receive the expected document.', 'Remove the reviewer and verify the application denies the next request.', 'Confirm the application serves the record’s stored file and emits a minimal audit event.'],
        $files + ['Laravel authorization' => 'https://laravel.com/docs/12.x/authorization'],
        'A finance portal promises access changes take effect on each new download. Object storage can create 15-minute temporary URLs. Managers can revoke a document reader during those 15 minutes.',
        [
            ['Where should the access rule run for this requirement?', 'On each new application download request', 'That route can observe the current permission.', 'Only when the file is uploaded', 'Access can change after upload.', 'Only when a notification is created', 'A notification is not the current download decision.'],
            ['What does a temporary object URL represent?', 'A time-limited access grant to its holder', 'The storage service can honor the grant independently until expiry.', 'A fresh Laravel policy check for each use', 'Direct storage access need not contact Laravel.', 'A guarantee that a downloaded copy can be revoked', 'A recipient can retain bytes already downloaded.'],
            ['Where does the handler get the object key?', 'From the authorized document record', 'The application ties the record to its intended stored object.', 'From the title shown in the UI', 'Titles need not be unique or stable.', 'From the preferred filename for the download', 'The display filename and storage identity have separate purposes.'],
            ['Which test exercises the revocation promise?', 'Allow a download, revoke assignment, and request again', 'This checks the decision after permission changes.', 'Check that the file extension is correct', 'The extension does not determine who can download it.', 'Change the response buffer size', 'Buffering does not determine current permission.'],
        ],
        ['Explain your approach if the team needs large downloads and immediate revocation on new requests.', 'Authorize each application request and stream without loading the whole file into memory. Consider an infrastructure-assisted streaming mechanism only if it preserves the requirement and the private-file boundary.'],
        ['Describe the access regression test and evidence.', 'Test an active reviewer, revoke assignment, and verify the next request is denied. Verify no file bytes are returned and that the allowed request streamed the expected file.'],
        label: 'Review a private document download',
    ),
    '16-1' => $review(
        'Upload validation defines what the application accepts, including required size and media type. Laravel validates a file type using content-derived MIME information for file type rules. Additional checks can be required when a file must be successfully parsed.',
        'Write upload acceptance criteria for meeting notes submitted as PDFs.',
        "Product accepts one readable PDF, at most 5 MiB.\nUploaded name is used only as a display label.\nRejected uploads must create no attachment record.\nThe file is stored privately under a generated key after acceptance.",
        ['Separate request size, file type, and whether a supported parser can read it.', 'Describe a successful and rejected flow, including how the user gets feedback.', 'If storing the file works and the DB write fails, define how to remove the temporary object.'],
        'Valid in-policy PDF is recorded under a generated key. Missing, oversized, wrong-type, and unreadable files are rejected with field feedback and no attachment record.',
        'Check the requirement “readable” independently from naming and type detection.',
        'Validate request shape, observed type, and size before acceptance. Use a supported parser to confirm the specific readability requirement. Persist under a generated private key and arrange cleanup for partial failures.',
        ['Use benign fixture files for valid, oversized, missing, and structurally unreadable inputs.', 'Assert rejected requests leave both storage and the attachment table unchanged.', 'Inject a persistence failure and assert temporary storage cleanup.'],
        $files + ['Laravel validating files' => 'https://laravel.com/docs/12.x/validation#validating-files'],
        'A team accepts one small PNG avatar, stores it privately, and needs image dimensions to build a preview. The design treats the uploaded display filename as enough evidence of the image format.',
        [
            ['Which validation best matches the preview requirement?', 'Check size and image type, then verify a supported decoder reads the dimensions', 'The preview needs an image the application can process.', 'Check the display filename only', 'The name cannot establish the content or successful decoding.', 'Check 200 from a previous user upload', 'The evidence is unrelated to this file.'],
            ['Which value belongs in the storage record as the object key?', 'An application-generated key for the accepted object', 'It is independent of user display filenames and naming collisions.', 'The first segment of the customer display name', 'It conflates identity and display metadata.', 'The image width as a string', 'Many unrelated files can share a width.'],
            ['What should happen if the decoder cannot read a file within the size limit?', 'Reject it with field feedback before creating the accepted attachment', 'It cannot fulfill the explicit preview contract.', 'Accept it because size passed', 'The checks cover different requirements.', 'Create an active attachment and ask the client to repair it', 'The service would then record something it cannot use.'],
            ['Which test verifies state after a rejected upload?', 'Assert both the attachment table and storage lack a new accepted object', 'A validation response alone cannot prove cleanup.', 'Assert the documentation title includes PNG', 'That only checks the text.', 'Verify that the HTML still has a file input', 'It proves nothing about the persistence path.'],
        ],
        ['Write a short acceptance checklist for this avatar endpoint.', 'Require exactly one image within the configured size, confirm its accepted type and readable dimensions, write a generated private key, and create the attachment only on success. Return a field error on rejection.'],
        ['Describe the regression case for a write after validation.', 'Start with a valid image, force attachment metadata persistence to fail, and assert the request reports failure and the temporary stored file is removed or queued for cleanup.'],
        label: 'Define a file acceptance test',
    ),
    '16-2' => $review(
        'Queuing puts notification delivery outside the HTTP request. A retry can run a delivery attempt again, so decide what counts as one logical notification and how the delivery channel handles duplicate attempts.',
        'Diagnose a duplicated booking email after the provider accepted the first attempt.',
        "Booking 84 uses event booking.confirmed/84.\nAttempt 1 sends reservation email. Provider accepts. Worker times out before acknowledgment.\nAttempt 2 handles the same event.\nProvider offers idempotency keys and has a documented retention window.",
        ['Identify the ambiguous outcome after the first timeout.', 'Choose a stable delivery identity scoped to event, recipient, and channel.', 'Verify the same identity on retry and show how a deliberate second message receives a distinct identity.'],
        'Within the provider’s supported window, retry uses the same delivery identity and does not send a second logical message.',
        'A worker timeout does not classify delivery as accepted or rejected.',
        'Dispatch only after the booking commits. Persist a stable delivery identity and reuse it when calling providers that support idempotency. Define how to handle uncertain outcomes outside the retention window.',
        ['Simulate provider acceptance followed by a timeout.', 'Retry and assert both attempts submit the same provider idempotency key.', 'Verify an intentional follow-up has a different key and separate delivery outcome.'],
        $notifications,
        'A billing system emails a receipt and records a database notification for each finalized payment. The mail worker retries after timing out. The two channels maintain independent outcomes.',
        [
            ['Which fields belong in a delivery identity?', 'Event, recipient, and channel', 'One event can produce several legitimate deliveries.', 'Worker process ID and start time', 'These change on a retry.', 'Only the event ID for all recipients and channels', 'Distinct deliveries would share an identity.'],
            ['Which behavior does a queue timeout establish?', 'The worker did not confirm the result in the allowed time', 'The provider might already have accepted delivery.', 'The provider certainly never saw the request', 'The timeout does not establish that outcome.', 'All other channels also failed', 'The channels have independent outcomes.'],
            ['When should the receipt be enqueued?', 'After the payment transaction successfully commits', 'The notification should represent a finalized payment.', 'Before inserting the payment record', 'The worker could notify for a payment that never commits.', 'After the next unrelated payment', 'That introduces a dependency unrelated to this receipt.'],
            ['Which test catches per-attempt key generation?', 'Compare the provider keys for two attempts of the same logical delivery', 'A retry should reuse the original identity.', 'Assert the worker logs its process ID', 'That does not verify delivery identity.', 'Compare keys for two different channel deliveries', 'Distinct channel deliveries should legitimately differ.'],
        ],
        ['Describe how you would handle a retry after an uncertain outcome.', 'Reuse the stored delivery identity within the provider’s supported window. If that window expires and no delivery status can be confirmed, follow the product policy for duplicate risk and record the uncertainty.'],
        ['Design an after-commit regression check.', 'Create one successful payment and one rolled-back payment. Verify the successful payment dispatches its receipt once logically and the rolled-back payment dispatches none.'],
        label: 'Trace a retried notification',
    ),
    '16-3' => $lab(
        'Mail is rendered later by a worker that may have a different default language. Resolve the recipient’s locale explicitly and use it for subject and body. Translation placeholders identify values that each language can position in its own way.',
        'Fix a Laravel translation fixture so each recipient gets the correct subject even when the worker default is English.',
        ['Run English and French recipients through the same worker.', 'Use the locale argument when translating the subject.', 'Verify the English fallback for a missing translation and check both personalized subjects.'],
        'Starter renders both subjects in English. Fixed renders the French subject in French and retains the English fallback.',
        'Inspect the locale parameter already present at the boundary of the rendering function.',
        <<<'PHP'
require __DIR__.'/vendor/autoload.php';

use Illuminate\Translation\ArrayLoader;
use Illuminate\Translation\Translator;

$loader = new ArrayLoader();
$loader->addMessages('en', 'mail', ['subject' => 'Receipt for :name']);
$loader->addMessages('fr', 'mail', ['subject' => 'Reçu pour :name']);
$translator = new Translator($loader, 'en');
$translator->setFallback('en');
function receiptSubject(Translator $translator, string $name, string $locale): string
{
    return $translator->get('mail.subject', ['name' => $name]);
}
$fr = receiptSubject($translator, 'Mira', 'fr');
$en = receiptSubject($translator, 'Sam', 'en');
$fallback = receiptSubject($translator, 'Ari', 'de');
echo implode(' | ', [$fr, $en, $fallback]), PHP_EOL;
PHP,
        <<<'PHP'
return $translator->get('mail.subject', ['name' => $name]);
PHP,
        <<<'PHP'
return $translator->get('mail.subject', ['name' => $name], $locale);
PHP,
        ['French has translated subject and name' => '$fr === "Reçu pour Mira"', 'English subject after French' => '$en === "Receipt for Sam"', 'Missing German falls back to English' => '$fallback === "Receipt for Ari"', 'Worker default stays English' => '$translator->getLocale() === "en"'],
        $notifications + ['Laravel localization' => 'https://laravel.com/docs/12.x/localization'],
        'A queued delivery sends booking updates in German and English from one worker. The subject comes from the recipient’s locale, while the body currently uses whichever locale the worker last set.',
        [
            ['What couples subject and body to the correct recipient?', 'Render both under the same explicitly resolved locale', 'The same delivery should use one language decision.', 'Use the locale of the last processed job for the body', 'Job order varies and recipients can use different languages.', 'Choose the language from the booking number', 'The number does not represent a language preference.'],
            ['Which consecutive-job test catches retained locale?', 'Process a German recipient immediately followed by an English recipient in the same worker', 'The second output reveals persistent locale state.', 'Start a new worker for each English recipient', 'This avoids the interleaving of locales.', 'Snapshot the translation key without rendering', 'No recipient-specific behavior is exercised.'],
            ['Why use a translation placeholder for the recipient name?', 'Each translation can place the name where it reads naturally', 'Concatenation can force one language’s grammar onto all translations.', 'It makes the message provider understand every local language', 'The application renders the translation before sending.', 'It guarantees a fallback language for all messages', 'Fallback is independently configured.'],
            ['A translation key is absent in the selected language. What should a release check verify?', 'The configured fallback renders readable subject and body values', 'This exercises the missing-key path users can encounter.', 'The test picks a random key that exists in both locales', 'That avoids the intended failure condition.', 'The worker keeps using the selected locale for the next recipient', 'The missing key provides no reason to persist that locale.'],
        ],
        ['Describe the information and rendering boundary for a localized queued notification.', 'Resolve a supported locale from the intended recipient or capture it explicitly according to the product’s preference policy. Apply it to all message fields at rendering time, configure fallback, and avoid leaking locale state to other jobs.'],
        ['Define the smallest regression test for the mixed-language output.', 'Render two differently localized jobs consecutively in one worker. Check full subject and body for each, including substitutions, plus one missing-key fallback case.'],
    ) + ['exercise' => [
        'kind' => 'fixture', 'fileName' => 'localized-receipt.php',
        'requirements' => 'Save in a Laravel 12 project root after composer install. The fixture uses an in-memory translation catalog and sends no mail.',
        'runCommand' => 'php localized-receipt.php',
    ]],
    '16-4' => $review(
        'Blade’s escaped interpolation renders dynamic values as text in ordinary HTML text contexts. Raw HTML rendering preserves markup and belongs to a path that intentionally accepts and sanitizes rich content. URL and script contexts need their own APIs and validation.',
        'Review a greeting template that promises to display a name exactly as text.',
        <<<'BLADE'
Component contract: `$displayName` is plain text.
Template under review: `<p>{!! $displayName !!}</p>`
Benign test data: `Research & Development <Group>`
Expected text: `Research & Development <Group>`
BLADE,
        ['Compare the component contract with what the raw rendering syntax does to angle brackets.', 'Switch the greeting to escaped interpolation and inspect the rendered text.', 'For a separate rich-content feature, identify where a supported sanitizing policy belongs.'],
        'The whole name displays as text, including ampersand and angle brackets.',
        'Inspect the rendered text as well as the source representation used to produce it.',
        'Use `{{ $displayName }}` in the greeting. Keep ordinary text separate from approved rich markup and use the framework’s context-appropriate APIs for other destinations.',
        ['Render a name with spaces, an ampersand, and angle brackets.', 'Assert the text content preserves the literal characters and the element contains no new markup.', 'Check ordinary names are unchanged.'],
        ['Laravel Blade displaying data' => 'https://laravel.com/docs/12.x/blade#displaying-data'],
        'A ticket heading is plain text, while an announcement body supports an allowlisted subset of rich formatting. Both currently use one generic “render HTML” helper.',
        [
            ['What rendering behavior matches the ticket heading?', 'Escaped text interpolation', 'The heading contract can include punctuation that must remain text.', 'Raw markup interpolation with no separate content policy', 'That lets formatting semantics replace literal text.', 'Strip every ampersand and angle bracket', 'That corrupts valid heading text.'],
            ['Where does the rich-content allowlist belong?', 'At a clearly defined sanitization boundary for that feature', 'The feature must decide what markup an approved rich value may contain.', 'In server logs after rendering', 'That has no influence on rendered content.', 'In the heading character limit', 'Length does not define allowed markup.'],
            ['Which test distinguishes correct text rendering from deletion?', 'Assert the rendered text still contains the original ampersand and angle brackets', 'Preserving data is part of the behavior.', 'Only assert the heading element exists', 'Its contents could still be incomplete.', 'Only check output length is smaller than the input', 'Shorter output does not establish correct rendering.'],
            ['What should a separate template use to embed structured data in JavaScript?', 'The framework’s JavaScript serialization helper', 'JavaScript has different syntax and encoding requirements from plain HTML text.', 'Copy the heading’s HTML text output directly', 'Text escaping alone does not serialize a JavaScript value.', 'Format every value as an unquoted identifier', 'General strings and objects cannot be represented that way.'],
        ],
        ['Design separate interfaces for the ticket heading and announcement body.', 'Render the heading through ordinary escaped interpolation. Pass the announcement through the feature’s supported allowlist sanitizer and reserve the rich renderer for approved output.'],
        ['Specify checks for the two rendering paths.', 'Check a literal punctuation example in the heading, then assert a known approved formatting element renders in the announcement and an unsupported harmless formatting element is removed according to policy.'],
        label: 'Review literal text and rich formatting',
    ),
    '16-5' => $lab(
        'A `finally` block runs when control leaves its matching `try`, whether work succeeds or an exception propagates. Acquire a resource before the protected work and release it once in `finally`. Preserve the original failure so callers can respond correctly.',
        'Close a temporary export stream even when encoding an item fails.',
        ['Run successful export and failing export.', 'Move the stream release to `finally` while keeping the encoding failure visible to the caller.', 'Use the four checks to verify the success payload and both stream outcomes.'],
        'The starter leaves the failed stream open. The repair closes both streams and preserves the rejection.',
        'Look for the release call that is skipped as soon as an exception interrupts the function.',
        <<<'PHP'
function exportRow($stream, string $row): string
{
    if ($row === '') {
        throw new DomainException('row required');
    }
    fwrite($stream, $row);
    rewind($stream);
    $result = stream_get_contents($stream);
    fclose($stream);
    return $result;
}
$okStream = fopen('php://temp', 'w+');
$badStream = fopen('php://temp', 'w+');
$output = exportRow($okStream, 'item:7');
$error = null;
try {
    exportRow($badStream, '');
} catch (DomainException $failure) {
    $error = $failure->getMessage();
}
echo json_encode([$output, $error, is_resource($okStream), is_resource($badStream)]), PHP_EOL;
PHP,
        <<<'PHP'
if ($row === '') {
        throw new DomainException('row required');
    }
    fwrite($stream, $row);
    rewind($stream);
    $result = stream_get_contents($stream);
    fclose($stream);
    return $result;
PHP,
        <<<'PHP'
try {
        if ($row === '') {
            throw new DomainException('row required');
        }
        fwrite($stream, $row);
        rewind($stream);
        return stream_get_contents($stream);
    } finally {
        fclose($stream);
    }
PHP,
        ['Successful export unchanged' => '$output === "item:7"', 'Success releases stream' => '!is_resource($okStream)', 'Validation error remains visible' => '$error === "row required"', 'Failure releases stream' => '!is_resource($badStream)'],
        ['PHP exception handling and finally' => 'https://www.php.net/manual/en/language.exceptions.php'] + $files,
        'A long-lived export worker creates a temporary file and may fail after writing one chunk. Successful jobs remove their temporary file. Failed jobs are accumulating files.',
        [
            ['Where should cleanup for the owned temporary file run?', 'In `finally` around the work that uses the file', 'Both early failures and successful completion leave the protected block.', 'Only after notifying the customer of success', 'That misses the failed path.', 'Only at worker startup', 'The worker can run many later failures.'],
            ['Why avoid a `return` inside cleanup?', 'It can override the original return or exception', 'Cleanup should preserve the work’s result for the caller.', 'PHP automatically interprets that return as a new transaction', 'Returns do not create a transaction.', 'It makes the file contents immutable', 'Control flow does not change file immutability.'],
            ['What should a thrown export failure mean to the queue?', 'The caller still receives the failure and can apply its retry policy', 'Closing the resource does not make the export successful.', 'The job is successful if deletion ran', 'Cleanup and domain completion are separate outcomes.', 'Every failed export must be retried forever', 'Retry policy should distinguish failures and set a bound.'],
            ['Which regression reproduces the leaked file path?', 'Inject an error after opening the file and check cleanup plus the propagated failure', 'The old success-only cleanup misses this edge.', 'Only run an export when all rows are valid', 'That does not exercise early exit.', 'Run a test that never acquires the file', 'There is nothing to release on that path.'],
        ],
        ['Explain resource ownership for the worker operation.', 'The code that creates the temporary file owns its cleanup until an explicit ownership transfer. Put normal release in `finally`, and consider a separate cleanup process for files left by abrupt worker termination.'],
        ['Describe a test that checks cleanup does not hide the failure.', 'After acquisition, throw a known write error. Assert the resource is removed once and the caller still observes the same failure. Run a separate successful export to verify its payload and cleanup.'],
    ),
];
