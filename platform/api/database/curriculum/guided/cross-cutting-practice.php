<?php

$lab = require __DIR__.'/support/design-lab.php';

return [
    '18-8' => $lab(
        'A consumer-driven contract records the part of a response that a real client depends on. Provider verification compares that expectation with the provider’s actual output.',
        'Fix the provider response while keeping an independently written consumer expectation unchanged.',
        ['The consumer fixture expects an orderRef string and a known state.', 'The provider returns reference instead of orderRef, so verification identifies the missing consumer field.', 'Publish the expected field and keep additive fields when the contract permits them. In Pact, publish the consumer interaction and verify it against the provider in CI.'],
        'Starter verification reports missing orderRef. Fixed verification reports compatible.', 'Compare the consumer’s required key with the provider’s actual key.',
        <<<'PHP'
function provider(string $reference): array
{
    return ['reference' => $reference, 'state' => 'ready'];
}
function verifyConsumer(array $response): ?string
{
    if (!array_key_exists('orderRef', $response)) { return 'missing orderRef'; }
    if (!is_string($response['orderRef']) || $response['orderRef'] === '') { return 'invalid orderRef'; }
    if (($response['state'] ?? null) !== 'ready') { return 'unexpected state'; }
    return null;
}
echo verifyConsumer(provider('order-99')) ?? 'compatible', PHP_EOL;
PHP,
        "'reference' => \$reference", "'orderRef' => \$reference",
        ['Provider matches the consumer' => 'verifyConsumer(provider("order-99")) === null', 'An extra documented field does not break this consumer' => 'verifyConsumer(provider("order-99") + ["encoding" => "v2"]) === null', 'Wrong type is rejected' => 'verifyConsumer(["orderRef" => 99, "state" => "ready"]) === "invalid orderRef"', 'Wrong state is rejected' => 'verifyConsumer(["orderRef" => "order-99", "state" => "pending"]) === "unexpected state"'],
        ['How Pact consumer and provider verification works' => 'https://docs.pact.io/getting_started/how_pact_works', 'Pact matching rules' => 'https://docs.pact.io/getting_started/matching'],
        'A parcel client requires trackingId as a nonempty string for a ready shipment. The new provider returns trackId and state without trackingId.',
        [
            ['Who establishes the required field expectation in this exercise?', 'The consumer that reads trackingId', 'The contract captures a real consumer dependency.', 'The latest implementation snapshot', 'That could merely record the incompatible response.', 'The release dashboard color', 'It does not describe the response shape.'],
            ['Where does provider verification run?', 'Against the provider response for the documented interaction', 'It compares actual behavior with the consumer contract.', 'Only against the consumer’s own stub', 'That does not prove the provider fulfills the interaction.', 'Against an unrelated database row', 'The consumer depends on the response contract.'],
            ['What should a matcher enforce here?', 'The presence and nonempty string meaning of trackingId', 'The precise sample ID can vary while its required shape stays stable.', 'The same literal fixture ID for every shipment', 'That would overspecify this stated consumer need.', 'Only that the body contains JSON', 'Valid JSON can still omit or mistype the field.'],
            ['The verified response has trackId only. What happens?', 'The consumer verification fails', 'The required trackingId is absent.', 'The verifier automatically aliases the names', 'No alias is part of the stated contract.', 'The consumer must discard the state field', 'The problem is the missing identifier field.'],
        ],
        ['Plan a compatible provider change and independent consumer/provider checks.', 'Keep trackingId in the existing response and add the new name only if consumers tolerate additive fields. Keep the consumer test written from its actual needs, then run provider verification for that saved interaction.'],
        ['Describe checks for the original consumer and a new one.', 'Verify the required original field and its type against the provider. Add a separate interaction for the new consumer’s needs and verify both. Confirm a provider response with only the renamed field fails the old contract.'],
    ),
    '22-7' => $lab(
        'Trace context lets a worker continue a trace that started in an API request. Treat queue metadata as the propagation carrier and use a maintained propagator in real integrations.',
        'Pass the parent’s trace identity through the queue carrier so the worker span joins the same trace.',
        ['The API has a synthetic test trace and span identifier.', 'The starter sends empty message headers. The worker therefore uses a fresh root span.', 'Pass the trace context into the carrier and extract it at the worker. This fixture illustrates correlation deterministically; an actual integration should let the instrumentation SDK construct and validate the propagation header.'],
        'Starter joins a new trace. Fixed joins the API trace and records its parent span.',
        'Check what metadata survives when work leaves the API process.',
        <<<'PHP'
function message(array $context): array
{
    return ['body' => ['id' => 19], 'headers' => []];
}
function work(array $message): array
{
    $parent = $message['headers']['traceContext'] ?? null;
    return ['trace' => $parent['trace'] ?? 'worker-root', 'parent' => $parent['span'] ?? null, 'workedOn' => $message['body']['id']];
}
$api = ['trace' => 'api-trace-1', 'span' => 'enqueue-span'];
$span = work(message($api));
echo json_encode($span, JSON_THROW_ON_ERROR), PHP_EOL;
PHP,
        "'headers' => []", "'headers' => ['traceContext' => \$context]",
        ['Worker joins the same trace' => '$span["trace"] === "api-trace-1"', 'Worker identifies the parent span' => '$span["parent"] === "enqueue-span"', 'Payload is unchanged' => '$span["workedOn"] === 19', 'Missing context creates a new root' => 'work(["body" => ["id" => 20], "headers" => []]) === ["trace" => "worker-root", "parent" => null, "workedOn" => 20]'],
        ['OpenTelemetry context propagation' => 'https://opentelemetry.io/docs/concepts/context-propagation/', 'W3C Trace Context' => 'https://www.w3.org/TR/trace-context/'],
        'An API publishes an export job under trace T4. The captured queue headers omit propagation context. The worker reports a new root span in trace T9.',
        [
            ['Where is the continuity lost?', 'At the message handoff, where propagation context is absent', 'The worker cannot infer the API trace from an independent process.', 'In the public filename of the export', 'The filename is unrelated to propagation.', 'Because all traces must end at the API', 'Message processing can be part of distributed traces.'],
            ['What should the producer do?', 'Inject the current context into the supported message carrier', 'That makes the trace identity available at consumption.', 'Add the user’s credential as a trace property', 'Tracing does not require credential propagation.', 'Change the trace ID randomly before sending', 'That does not continue the existing trace.'],
            ['What should the consumer do before processing?', 'Extract the context with the supported propagator and establish its processing span', 'The processing span then has an explicit trace relationship.', 'Use the latest trace from another job in memory', 'That could join unrelated work.', 'Assume the producer context globally persists', 'Process boundaries do not share in-memory request context.'],
            ['In this parent/child exercise, what should the fixed worker report?', 'Trace T4 with its own worker span and the intended parent reference', 'The trace ID is shared while each span retains its own identity.', 'Trace T9 recreated on every call', 'That repeats the missing-propagation symptom.', 'The exact same span identity as the API', 'A new processing span needs its own identity.'],
        ],
        ['Outline an integration that survives asynchronous delivery.', 'Use the OpenTelemetry SDK to inject context into message metadata at publish time and extract it on consumption. Record the appropriate parent or link for the messaging model. Keep telemetry independent of authorization.'],
        ['How would an integration test verify one API and worker trace?', 'Collect spans from a known request and its queued job. Assert their trace IDs and modeled parent or link relationship, then check a message without context is handled safely.'],
    ),
    '11-6' => $lab(
        'Accessible validation helps users identify a field, understand what went wrong, and fix it without relying on color or placeholder text.',
        'Associate an explicit label and actionable validation message with an invalid email field.',
        ['The starter renders an email input and nearby error text without a programmatic relationship.', 'Connect a visible label using for, and connect the specific error using aria-describedby on the invalid field.', 'Check the generated relationships, then open the HTML and use only the keyboard to move through the form. If you have a screen reader, confirm the field name and error are announced together.'],
        'Fixed markup names the email field and associates its error. Structural checks pass, with keyboard and assistive-technology checks documented separately.', 'Match the identifiers on the label, input, and error text.',
        <<<'PHP'
$html = <<<'HTML'
<!doctype html>
<html lang="en">
<meta charset="utf-8">
<title>Contact email exercise</title>
<form>
  <p>Email address</p>
  <input id="email" type="email" name="email">
  <p id="email-error">Enter an email address such as name@example.test.</p>
  <button type="submit">Save email</button>
</form>
</html>
HTML;
if (in_array('--html', $argv ?? [], true)) {
    echo $html;
    exit;
}
$document = new DOMDocument();
$document->loadHTML($html);
$xpath = new DOMXPath($document);
echo $xpath->query('//label[@for="email"]')->length === 1 ? 'label connected' : 'label missing', PHP_EOL;
PHP,
        "  <p>Email address</p>\n  <input id=\"email\" type=\"email\" name=\"email\">",
        "  <label for=\"email\">Email address</label>\n  <input id=\"email\" type=\"email\" name=\"email\" aria-invalid=\"true\" aria-describedby=\"email-error\">",
        ['Visible label targets email' => '$xpath->query(\'//label[@for="email" and normalize-space(.)="Email address"]\')->length === 1', 'Error detail references the existing message' => '$xpath->query(\'//input[@id="email" and @aria-describedby="email-error"]\')->length === 1 && $xpath->query(\'//p[@id="email-error"]\')->length === 1', 'Invalid state exposed' => '$xpath->query(\'//input[@id="email" and @aria-invalid="true"]\')->length === 1', 'Native submit remains available' => '$xpath->query(\'//button[@type="submit"]\')->length === 1'],
        ['W3C labeling form controls' => 'https://www.w3.org/WAI/tutorials/forms/labels/', 'W3C validation and notifications' => 'https://www.w3.org/WAI/tutorials/forms/notifications/'],
        'A shipping form shows an error next to postalCode. The field currently has only a placeholder, and an error below it has the id postal-error.',
        [
            ['Which change gives the field a stable visible and programmatic name?', 'A visible label whose for targets the input ID', 'The associated label remains available while typing.', 'A different placeholder color', 'The placeholder is not a persistent label.', 'Remove the nearby message', 'That does not give the control a name.'],
            ['How can the inline error be associated with the field?', 'Reference postal-error from aria-describedby on the invalid field', 'The identifier ties the message text to that input.', 'Rename the input to message', 'That alone does not establish the relationship.', 'Put all errors in a separate unrelated page', 'The user needs to know which input has the error.'],
            ['Which keyboard check should be performed?', 'Tab to the field and the action and verify the focus is visible and order makes sense', 'Keyboard users need to find and correct the field.', 'Only click the field with the mouse', 'That does not exercise keyboard navigation.', 'Remove the button from tab order', 'Users should be able to reach the action.'],
            ['The input error is corrected and revalidated. What should the rendered state do?', 'Clear the invalid state and stop referencing a stale error', 'Programmatic state should describe the new result.', 'Keep aria-invalid true forever', 'That misrepresents the corrected value.', 'Remove the field label', 'The input still needs its name.'],
        ],
        ['Propose markup and feedback behavior for a Laravel form field with a server validation error.', 'Give the field a visible associated label. Render specific actionable error text with an identifier, associate it with the invalid input and expose the updated invalid state. Preserve keyboard access and clear stale feedback after successful validation.'],
        ['Describe complementary automated and manual checks.', 'Check label and error references programmatically. Submit invalid input, navigate using only the keyboard, and confirm assistive technology can identify the field and the associated error. Correct it and verify the invalid state clears.'],
    ) + ['exercise' => [
        'kind' => 'fixture', 'fileName' => 'accessible-form.php',
        'requirements' => 'Use PHP 8.3 or later with the DOM extension. Open form.html in a browser after checking the script. Tab to the email field and submit button, then inspect the field name and its error with your accessibility tools.',
        'runCommand' => "php accessible-form.php\nphp accessible-form.php --html > form.html",
    ]],
];
