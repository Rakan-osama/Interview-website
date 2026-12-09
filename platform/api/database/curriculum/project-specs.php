<?php

return [
    'project-0' => ['booking', ['39-0', '39-1', '6-0', '6-2', '6-5'], 'Fixture: capacity 1, two buyers, one hold expiring at 12:00, payment success arriving at 12:01.'],
    'project-1' => ['bulk-data', ['48-0', '52-0', '52-1', '52-2', '28-3'], 'Fixture: tenants A and B, a 10,000-row CSV with 2 invalid rows and 3 repeated identities, and a worker restart after the first committed chunk.'],
    'project-2' => ['payments', ['19-2', '24-3', '6-2', '6-6', '33-2'], 'Fixture: a fake provider with success, explicit decline, response loss after commit and retryable failure modes; no live credentials.'],
    'delivery' => ['blueprint', ['se:delivery:3', 'se:delivery:4', 'se:delivery:8', 'se:delivery:11', 'se:delivery:12'], 'Fixture: one source commit, one built image digest, a failing health check and a previous healthy image digest. Promote the same tested bytes and rehearse rollback.'],
    'redis-incident' => ['notifications', ['15-1', '15-2', '8-4', '33-2'], 'Fixture: a slow fake delivery provider, growing oldest-job age, bounded worker concurrency and a Redis instance constrained to a small memory budget.'],
    'secure-api' => ['tenancy', ['13-2', '13-5', '48-0', '48-2', '21-5'], 'Fixture: two tenants with matching local resource numbers, an administrator whose membership is revoked and a queued export requested before revocation.'],
    'transactional-database' => ['checkout', ['20-0', '20-5', '5-1', '5-8', '30-3'], 'Fixture: one product, two concurrent buyers, a reusable coupon and a price change between order creation and payment. Record the database engine and isolation level.'],
];
