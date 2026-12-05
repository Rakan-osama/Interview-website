<?php

$addition = require dirname(__DIR__).'/guided/support/lesson-addition.php';

return [
    $addition(
        'distributed-systems:outbox-replay', 'transactional-outbox-recovery-and-replay', 'Transactional Outbox Recovery and Replay', 'php',
        ['aws-transactional-outbox', 'laravel-12-queues'],
        'A transactional outbox records a business change and a pending event atomically in the source database. A relay can retry that event later. The receiver needs its own durable idempotency boundary because an acknowledgment can disappear.',
        'Queue failures do not have to lose committed intent, but attempts to recover an interrupted delivery can repeat downstream work.',
        'A newly generated ID per send makes a repeated event appear to be a different business action.',
        'Exercise interruption after downstream acceptance and before marking the outbox row sent. Check both durable states before and after replay.',
        'A relay and recipient idempotency check add storage and operational work in exchange for a recoverable handoff.',
        ['Outbox row' => 'One durable pending event recorded with its originating change.', 'Relay' => 'The process that publishes pending outbox records.', 'Replay' => 'Trying to deliver the same event again after interruption.', 'Consumer idempotency' => 'An arrangement that preserves one business effect for repeated delivery of the same event.'],
    ),
];
