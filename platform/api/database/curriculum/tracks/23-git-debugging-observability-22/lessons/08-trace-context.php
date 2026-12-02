<?php

$entry = require dirname(__DIR__, 3).'/guided/support/canonical-entry.php';

return $entry('22-7', 'trace-context-across-api-and-queue', 'Trace context across an API and queue worker', 7, [
    'keywords' => ['trace context', 'queue worker'],
    'language' => 'php',
    'why' => 'When a request schedules work elsewhere, a shared trace helps reveal whether delay happened before publication, in the queue, or during processing.',
    'mechanism' => 'A propagator injects context into a supported carrier at the sending boundary and extracts it at the receiving boundary before creating or linking a processing span.',
    'pitfall' => 'Giving every processing span a fresh trace root by default makes successful work appear disconnected from the initiating request.',
    'production' => 'Choose the supported instrumentation for the messaging system. Inspect the emitted spans to confirm the expected parent or link semantics for the chosen processing model.',
    'tradeoff' => 'Batch consumption can make a single parent relationship misleading. Appropriate span links can preserve references to several independently published messages.',
    'interview' => 'How do you carry trace context across an API and queue worker and verify the spans are actually connected?',
    'answer' => 'Use the instrumentation SDK to inject the producer context into the queue message metadata. At the worker, extract that context before starting the processing span and follow the messaging convention for a parent or span link. Keep stable business correlation separately and avoid embedding protected payload or credential data in tracing metadata. Verify the expected trace IDs and relationships in a controlled API-to-worker fixture. Also test processing when context is missing so telemetry problems do not prevent ordinary work.',
    'terms' => ['trace' => 'A correlated set of spans for a distributed operation.', 'span' => 'One recorded unit of work within a trace.', 'carrier' => 'The transport structure holding propagation metadata.', 'span link' => 'Explicit relationship to another span that need not be the direct parent.'],
    'checks' => [
        ['What must survive serializing an asynchronous job to continue its trace?', 'The supported propagation context must be carried in the message metadata.'],
        ['Why do the API and worker spans have different span identifiers?', 'They represent different units of work, even when they belong to the same trace.'],
        ['How can a processing span represent several independent producer contexts?', 'It can use links to represent the relevant relationships.'],
        ['What should happen to ordinary job processing when optional context is absent?', 'The worker can create a new root span and still process the job normally.'],
    ],
    'sourceKeys' => ['otel-context-propagation', 'w3c-trace-context'],
]);
