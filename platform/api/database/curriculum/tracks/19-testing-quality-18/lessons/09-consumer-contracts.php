<?php

$entry = require dirname(__DIR__, 3).'/guided/support/canonical-entry.php';

return $entry('18-8', 'consumer-driven-api-contract-testing', 'Consumer-driven API contract testing', 8, [
    'keywords' => ['consumer-driven api contract testing'],
    'language' => 'php',
    'why' => 'A service can pass its own tests while accidentally removing the field a deployed client needs.',
    'mechanism' => 'A consumer records its expectations from a meaningful interaction. Provider verification checks the implementation against that independent record.',
    'pitfall' => 'Regenerating expectations from a changed provider response can bless the incompatibility the test was supposed to detect.',
    'production' => 'Publish interactions for supported consumer versions and feed provider verification results into the deployment compatibility decision.',
    'tradeoff' => 'Only require behavior the client actually needs. Matching every literal example can make harmless response variations look like regressions.',
    'interview' => 'Explain how consumer-driven API contract testing would catch an incompatible field rename in a provider response.',
    'answer' => 'Start from an interaction the consumer performs and record the response keys, types and semantics it actually uses. Run the consumer against the contract fixture, then run provider verification against the provider implementation in a known starting state. When a renamed field would break a supported consumer, restore the old field or introduce a versioned migration. Keep the old expectation active until that consumer can retire it, and distinguish compatibility checks from broader behavior and security tests.',
    'terms' => ['consumer' => 'Client relying on an observable API interaction.', 'provider state' => 'Known starting condition used to verify the interaction.', 'matcher' => 'Rule specifying which variations the client accepts.', 'provider verification' => 'Execution of recorded consumer expectations against the provider.'],
    'checks' => [
        ['Why does passing a consumer stub test alone not prove compatibility?', 'The real provider might return a different result from the stub.'],
        ['What does a provider starting state make repeatable?', 'The service can respond to the recorded interaction with the same required setup.'],
        ['When is a content matcher better than requiring one literal parcel ID?', 'When the consumer needs a string identifier but the particular example value can vary.'],
        ['Why retain the old consumer contract during a migration?', 'Consumers running the old version may still require its behavior.'],
    ],
    'sourceKeys' => ['pact-how-it-works', 'pact-matching'],
]);
