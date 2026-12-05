<?php

$addition = require dirname(__DIR__).'/guided/support/lesson-addition.php';

return [
    $addition(
        'api-engineering:openapi-ci', 'openapi-contract-validation-in-ci', 'OpenAPI Contract Validation in CI', 'yaml',
        ['openapi-3-1', 'laravel-12-http-tests'],
        'A response contract names the status, media type, and acceptable payload for a particular operation. Verify the description as a document and exercise the provider in a test environment to verify it produces matching responses.',
        'The track catalog can return HTTP 200 while an accidentally removed field prevents users from opening its tracks.',
        'A declared property is not required by default. A valid description can also describe an endpoint that behaves differently from its specification.',
        'Seed an authenticated fixture for the catalog before running provider verification, and check the documented authentication failure in its own scenario.',
        'Structural contract checks catch missing fields and invalid types. Consumer-specific behavioral checks still matter for meaning, filtering and access rules.',
        ['OpenAPI operation' => 'The documented contract for one HTTP method and path.', 'Response schema' => 'The declared constraints on a response body.', 'Required property' => 'A field that must be present on the containing object.', 'Provider verification' => 'Checking the real implementation against the published contract.'],
    ),
];
