<?php

$lab = require __DIR__.'/support/design-lab.php';
$review = require __DIR__.'/support/artifact-exercise.php';
$cache = ['Laravel cache and atomic locks' => 'https://laravel.com/docs/12.x/cache'];
$sessions = ['Laravel session drivers and blocking' => 'https://laravel.com/docs/12.x/session'];

return [
    '15-0' => $lab(
        'A cache key describes which requests may share the same answer. Include every dimension that changes the answer, such as the workspace and locale for a translated catalog. Take the workspace from validated application context.',
        'Fix a catalog key so two workspaces and two locales each get the correct cached text.',
        ['Run the four catalog calls and inspect the repeated response.', 'Build the key from the trusted workspace and locale as well as the catalog name.', 'Run the checks again, including two requests that should legitimately share an answer.'],
        'The starter returns the first cached catalog for every call. The repair keeps separate variants and reuses an identical request.',
        'The cache loader already returns the correct value on misses. Inspect the key built before the lookup.',
        <<<'PHP'
function catalog(array &$cache, int $workspace, string $locale): string
{
    $key = 'catalog:v1';
    return $cache[$key] ??= "catalog for $workspace in $locale";
}
$values = [];
$starter = catalog($values, 4, 'en');
$otherWorkspace = catalog($values, 9, 'en');
$otherLocale = catalog($values, 4, 'ar');
$repeat = catalog($values, 4, 'en');
echo implode(' | ', [$starter, $otherWorkspace, $otherLocale, $repeat]), PHP_EOL;
PHP,
        <<<'PHP'
$key = 'catalog:v1';
PHP,
        <<<'PHP'
$key = "catalog:v1:workspace:$workspace:locale:$locale";
PHP,
        ['Original response matches' => '$starter === "catalog for 4 in en"', 'Second workspace has its own response' => '$otherWorkspace === "catalog for 9 in en"', 'Arabic variant has its own response' => '$otherLocale === "catalog for 4 in ar"', 'Repeat reuses its entry' => '$repeat === $starter && count($values) === 3'],
        $cache,
        'An invoice summary changes by organization, invoice ID, and requested currency. An application deployment changes its cached output schema. IDs are scoped to the organization.',
        [
            ['What identifies one valid cached result?', 'Organization, invoice, currency, and schema version', 'Each business dimension changes the output and the version identifies its shape.', 'Organization, invoice, and version', 'Two requested currencies could share one entry.', 'Invoice, currency, and version', 'Locally scoped invoice IDs can repeat across organizations.'],
            ['Where should the key get the organization?', 'The authorized organization resolved for the request', 'Access decisions precede using the cached result.', 'The organization used by the last worker request', 'Workers can reuse processes across unrelated requests.', 'A display name extracted from the price summary', 'Display names are not stable scope identifiers.'],
            ['One invoice changes. Which invalidation scopes the operation?', 'The affected invoice variants within the organization', 'Other organizations and invoices can keep useful cached values.', 'The invoice ID across every organization', 'Unrelated local IDs may be evicted unnecessarily.', 'Only the most recent currency fetched', 'Other cached currencies can remain stale.'],
            ['Which test catches a dimension missing from the key?', 'Warm one invoice in EUR, then request the same invoice in USD', 'The second request must reach its own variant while the first key is warm.', 'Read a single EUR invoice twice', 'This tests reuse but cannot expose the missing currency dimension.', 'Clear the cache before each currency request', 'The collision depends on an existing conflicting entry.'],
        ],
        ['Explain why fewer cache entries can indicate an incorrect optimization.', 'A low key count is suspicious if different requests legitimately produce different results and are being collapsed into one entry. Write down the inputs that determine the response and compare them with the key dimensions.'],
        ['Describe a regression suite around the key.', 'Warm one variant, change one dimension at a time, and verify every response. Repeat the original request and verify that it reuses the existing entry.'],
    ),
    '15-1' => $review(
        'A Redis expiration is a time limit on a key. Eviction is Redis making room under memory pressure, and its policy determines which keys are eligible. A cache reader should handle a miss even before its configured TTL.',
        'Diagnose why a recomputable lookup disappears while its TTL is positive.',
        "Redis `maxmemory-policy` is `allkeys-lru`.\n09:00 product:900 written with TTL 900 seconds\n09:05 INFO stats delta: expired_keys=0, evicted_keys=81\n09:05 GET product:900 returns nil\nCache misses trigger a read from the authoritative product database.",
        ['Calculate the expected remaining TTL if the key had survived.', 'Compare the miss with both metrics. Identify eviction as consistent with the incident, then consider other explanations for individual misses.', 'Show how the read path reconstructs the response and identify which metrics show the effect on origin load.'],
        'The key had about 600 seconds remaining by age. Eviction is consistent with this miss and the aggregate counters do not identify the individual key.',
        'Treat `expired_keys` and `evicted_keys` as aggregate counters and reason about the observed time window.',
        'Use an eviction policy aligned with the store and treat ordinary cache entries as disposable. Evaluate memory headroom, eviction rate, cache hit rate, and database load together. Keep state with a different durability requirement in a separately designed store.',
        ['Run a controlled memory-pressure test with test cache entries and observe eviction before expiry.', 'Verify cache misses return the correct product through fallback.', 'Record database read rate while varying cache pressure.'],
        ['Redis eviction policies and monitoring' => 'https://redis.io/docs/latest/develop/reference/eviction/'],
        'The cache uses `volatile-lru`. Most keys have no TTL. Writes begin receiving memory-limit errors even though the instance contains many keys.',
        [
            ['Which entries are eligible under this policy?', 'Keys with an expiration', 'Volatile policies select from keys with a TTL.', 'All keys ordered by last access', 'That describes the allkeys variant.', 'Only entries with zero remaining TTL', 'Eligible keys can still have time remaining.'],
            ['Why might writes fail while thousands of keys exist?', 'Most existing keys are ineligible and the eligible pool cannot free sufficient memory', 'The policy can run out of candidates.', 'Redis requires the cache hit rate to fall before it evicts', 'Memory thresholds and the configured policy determine eviction.', 'A policy change has already moved the keys to disk', 'Eviction frees memory by removing entries.'],
            ['Which operational signal helps distinguish eviction from normal TTL expiry?', 'Deltas for evicted_keys and expired_keys', 'The counters track separate causes.', 'Mean network latency by itself', 'Different incidents can produce similar latency.', 'Key prefix length over time', 'It gives no direct evidence of deletion causes.'],
            ['Why keep critical coordination data out of a disposable allkeys cache?', 'Eviction can remove coordination state before the application releases it', 'The cache memory policy changes available guarantees.', 'Coordination values are always larger than responses', 'Size depends on the implementation.', 'A dedicated store automatically guarantees perfect durability', 'Durability still depends on its configuration and failure model.'],
        ],
        ['Explain how you would evaluate a switch to an allkeys eviction policy.', 'Inventory the stored data and confirm all entries on that instance can safely disappear. Test memory pressure and measure hit rate, evictions, and origin load before rollout.'],
        ['Describe evidence that fallback works after early disappearance.', 'Write a key with a long TTL, remove it through controlled pressure, and call the normal read path. Assert it returns the authoritative value and observe a rebuild with correct behavior on a later hit.'],
        label: 'Diagnose a Redis memory-pressure incident',
    ),
    '15-2' => $review(
        'A stampede happens when many workers see the same cache miss and repeat expensive work. An atomic lock can let one worker rebuild a given key. After locking, check the cache again because another worker may already have filled it.',
        'Repair a timeline where a lock is present but two workers rebuild the same report.',
        "Worker A cache.get('report:7') -> MISS\nWorker B cache.get('report:7') -> MISS\nA acquires report:7:build, queries DB, stores result, releases\nB then acquires report:7:build, queries DB, stores result, releases",
        ['Mark the time each worker saw its miss and the time each acquired the lock.', 'Place a second lookup within the lock and compare the new trace.', 'Define what callers should receive if they cannot lock within a fixed wait budget.'],
        'A rebuilds the report. B acquires the lock, sees the result from A, and returns without another expensive read.',
        'The lock serializes access, but B is using a decision made outside the critical section.',
        'Use a shared atomic lock scoped to the cache key, recheck inside, and then rebuild on a confirmed miss. Set a bounded wait and an appropriate lease. Where the product permits stale results, explicitly define how old they may be.',
        ['Expire one hot test key and make two workers reach the first miss before either rebuilds.', 'Record that both receive the correct response and exactly one expensive rebuild runs under the expected timing.', 'Test lock timeout with a controlled short wait and verify the documented fallback.'],
        $cache,
        'On a four-worker deployment, a menu key expires during lunch peak. The application wraps database reload in an atomic lock, but the chronologically second contender repeats the reload after the first finishes.',
        [
            ['Which change addresses the repeated reload in this trace?', 'Read the same cache key again after acquiring the lock', 'The first worker may have already set the fresh value.', 'Begin each reload in a background thread before taking the lock', 'That starts duplicate work earlier.', 'Use a random lock key per request', 'Each request would acquire a different lock.'],
            ['Why should the lock store coordinate across the worker processes?', 'Contenders must contend for the same lease', 'A process-local lock cannot serialize work across processes.', 'Workers need their PHP globals to match', 'The shared store coordinates only the relevant lock state.', 'A shared store removes the need for a timeout', 'Waiting still needs an upper bound.'],
            ['A rebuild can exceed the lease. What risk remains?', 'Another worker may acquire the lease while the first rebuild still runs', 'The lock guarantee lasts for the lease duration.', 'Redis automatically extends every Laravel lock', 'The given lease is finite.', 'The cached menu must immediately disappear', 'The cached value and lock lifetime are independent.'],
            ['How does TTL jitter help after bulk warming many keys?', 'It spreads expirations for different keys over time', 'This reduces coincident origin load from many keys.', 'It ensures each individual key has only one rebuilder', 'Jitter does not coordinate concurrent callers for a single key.', 'It prevents eviction under memory pressure', 'Capacity and eviction policy still control that behavior.'],
        ],
        ['Write pseudocode for the critical path with a bounded wait.', 'Return a fresh hit immediately. Otherwise try the shared key-specific lock with a bounded wait. After acquiring, recheck and rebuild only if still missing. On timeout apply the agreed fallback or controlled error.'],
        ['How would you prove the fix during a load test?', 'Coordinate simultaneous requests at a known miss, count calls across worker processes against the origin, verify their results, and exercise the timeout path separately.'],
        label: 'Prevent a duplicate cache rebuild',
    ),
    '15-3' => $review(
        'Two requests can read the same session before either writes it. If both save their original snapshot plus one change, the last writer can erase the first. Laravel session blocking can serialize compatible routes sharing a session ID.',
        'Reconstruct a lost update to a shopping cart and choose where the consistency rule belongs.',
        "Initial session.cart = [tea]\nA reads [tea]\nB reads [tea]\nA saves [tea, milk]\nB saves [tea, bread]\nA and B both returned 200.",
        ['Trace the final persisted list and identify which write disappeared.', 'Identify routes that must participate in the same per-session blocking policy.', 'Decide whether a cart shared across different devices needs an authoritative record outside the session.'],
        'The final list originally lacks milk. Serializing participating operations for the same session lets B read the newer list. A shared cross-device cart requires its own consistency rule.',
        'Identify the scope of the lock and the scope of the business entity separately.',
        'Enable session blocking for participating routes with an atomic-lock-capable store. If multiple sessions can edit the same cart, use authoritative cart storage with atomic updates or optimistic concurrency control.',
        ['Drive two parallel requests with the same session cookie and verify both changes remain.', 'Inspect lock contention and the response when the wait time is exceeded.', 'If the cart is shared, repeat with different authenticated sessions referring to the same cart record.'],
        $sessions,
        'A shopping cart is now shared between an authenticated mobile session and a browser session. Session blocking has stopped one browser tab from losing another tab’s edit, but two devices can still overwrite the cart.',
        [
            ['Why is the remaining race possible?', 'The devices have different session IDs', 'Per-session locks do not cover the shared cart record.', 'Session blocking only protects GET routes', 'Blocking depends on route configuration and the chosen lock store.', 'SQLite deduplicates identical cart item IDs', 'There is no evidence of ID duplication.'],
            ['Which change protects the authoritative cart across devices?', 'Add concurrency protection to cart record mutations', 'The mutation boundary then covers both sessions.', 'Increase the TTL on both sessions', 'Expiration does not order concurrent writes.', 'Ask each device to retry the same stale full overwrite', 'That can repeat the lost update.'],
            ['What does a version check contribute?', 'It can reject a write based on an outdated revision', 'The caller can reload and reconcile if appropriate.', 'It combines every conflicting change automatically', 'Conflict resolution still needs domain rules.', 'It ensures writes have a constant response time', 'Version checks do not guarantee latency.'],
            ['What test specifically exercises the cross-device risk?', 'Run two different sessions editing the same cart at a controlled overlap', 'Different session IDs reveal isolation gaps.', 'Run two requests in order from the same device', 'Sequential requests avoid the interleaving.', 'Try concurrent updates to two different carts', 'The test does not contend on the same cart.'],
        ],
        ['Describe the guarantees at the session and cart boundaries.', 'A shared session lock orders participating requests for the same session. An authoritative cart record needs its own atomic operation or version check to protect edits from every session.'],
        ['Show how you would reproduce the defect reliably.', 'Use test barriers to make both sessions read the same cart revision before either writes. Verify both intended changes remain or the stale mutation receives an explicit conflict.'],
        label: 'Repair a session write race',
    ),
    '15-4' => $lab(
        'The database and cache are separate systems. When a write transaction may roll back, wait for commit before invalidating its cached view. Even after-commit invalidation can need durable retry if the process dies after the database commits.',
        'Move cache invalidation to a committed boundary and prove the rollback branch leaves the original cache entry intact.',
        ['Run one failed change and one successful change in this deterministic transaction model.', 'Remove the invalidation at transaction entry and run it after the new value commits.', 'Verify the next cache miss after commit reloads the new database value.'],
        'The starter invalidates both times. Fixed invalidates once, after a committed change.',
        'A rejected transaction preserves the prior authoritative value. Its cache entry is still useful.',
        <<<'PHP'
$database = ['price' => 20];
$cache = ['price' => 20];
$invalidations = 0;
function updatePrice(int $candidate, bool $commit): void
{
    global $database, $cache, $invalidations;
    unset($cache['price']);
    $invalidations++;
    if (!$commit) {
        return;
    }
    $database['price'] = $candidate;
}
updatePrice(99, false);
$afterRollback = [$database['price'], $cache['price'] ?? null, $invalidations];
updatePrice(35, true);
$afterCommit = [$database['price'], $cache['price'] ?? null, $invalidations];
$refill = $cache['price'] ??= $database['price'];
echo json_encode([$afterRollback, $afterCommit, $refill]), PHP_EOL;
PHP,
        <<<'PHP'
unset($cache['price']);
    $invalidations++;
    if (!$commit) {
        return;
    }
    $database['price'] = $candidate;
PHP,
        <<<'PHP'
if (!$commit) {
        return;
    }
    $database['price'] = $candidate;
    unset($cache['price']);
    $invalidations++;
PHP,
        ['Rollback preserves the price and cache' => '$afterRollback === [20, 20, 0]', 'Commit writes the new price and invalidates once' => '$afterCommit === [35, null, 1]', 'Next read loads the new value' => '$refill === 35 && $cache["price"] === 35', 'Only one invalidation occurred overall' => '$invalidations === 1'],
        $cache + ['Laravel database transactions' => 'https://laravel.com/docs/12.x/database#database-transactions'],
        'A reader can refill a cached profile from the old committed row while a writer is still inside a transaction. The writer cleared the key immediately after starting the transaction.',
        [
            ['Why can this sequence leave the old profile cached?', 'The reader refills from the previously committed version before the writer completes', 'There is no second invalidation after the actual commit in this sequence.', 'The old row must already have been deleted', 'The trace says the reader can still see the previous committed row.', 'Laravel applies the cache value to the database on commit', 'The cache and database are independent systems.'],
            ['When should the normal invalidation be triggered?', 'After successful commit of the authoritative write', 'A rollback should not publish a change notification for the write.', 'Before attempting validation', 'The database value may never change.', 'Once at application startup', 'Later writes still need invalidation.'],
            ['What remains if the process crashes after commit and before cache invalidation?', 'The database can be current while the cached copy stays old', 'Cross-system effects are not atomic in this design.', 'The database commit is automatically reversed', 'Cache failure does not roll back a completed transaction.', 'The in-memory callback is guaranteed to run in another process', 'An in-memory callback has no durable handoff by itself.'],
            ['What provides a durable way to retry invalidation?', 'Record an invalidation event in the same database transaction and process it with retries', 'The intended post-commit work then survives a crash.', 'Use only a shorter lock timeout on the database', 'It does not record the needed effect.', 'Increase the cache TTL', 'That can prolong the inconsistent cached value.'],
        ],
        ['Explain how premature invalidation can create stale cache entries.', 'It opens a window in which another reader reloads the old committed database value. Move the normal invalidation after commit and account separately for concurrent fills and lost notifications.'],
        ['Specify useful rollback and commit regression checks.', 'Warm the old value. Roll back an update and verify the value persists without an invalidation. Commit a second update and verify the next read refreshes from the source.'],
    ),
    '15-5' => $review(
        'A server-side session driver determines where requests recover session state. With several interchangeable web instances, file sessions on local disks disappear from the user’s perspective when their next request lands elsewhere. A shared store changes availability and operating costs.',
        'Select a driver for a stateless web tier and define how to validate a migration.',
        "Deployment: three pods with independent ephemeral disks, no load-balancer affinity.\nDatabase already supports a session table.\nShared Redis instance uses allkeys-lru for disposable product cache entries.\nAcceptance: a logged-in user's session survives routing to another pod.",
        ['Rule out drivers whose data disappears on another request or pod.', 'Choose a shared option aligned with the requirements and explain what to measure.', 'Describe how existing sessions will be handled during the change.'],
        'A shared database-backed session store satisfies the placement requirement using the stated infrastructure. Test database load and define migration behavior for existing sessions.',
        'Follow one session ID between pods and distinguish the browser cookie from server-side session contents.',
        'Use the shared database driver for the stated setup and measure read/write overhead, retention cleanup, and availability. Reconsider Redis if a suitable shared instance and persistence/eviction policy are provided.',
        ['Log in on pod A and pass the same cookie to pods B and C.', 'Restart pod A and verify session continuity through the other pods.', 'Validate expiration and document whether existing users keep sessions or sign in again during driver switching.'],
        $sessions,
        'A team moves from one PHP server to four web replicas. They have a shared SQL database but currently use local file sessions. Requests are deliberately balanced across replicas.',
        [
            ['What causes one user to see alternating authenticated and anonymous responses?', 'Only the original replica holds the local session data', 'The browser cookie can survive while another replica cannot load the state.', 'Each replica has a different PHP route order', 'Route order does not explain the stated session storage scope.', 'SQL isolation hides committed session writes', 'The active driver is local files.'],
            ['Which driver choice satisfies the placement requirement in the scenario?', 'Shared database-backed sessions', 'Every replica can read the shared session table.', 'One local directory on each replica', 'Identical path names do not create shared files.', 'Array sessions', 'They are not persisted between requests.'],
            ['What needs a specific check if the team chooses Redis later?', 'Eviction, persistence, and availability behavior for session state', 'Losing a stored session can sign a user out.', 'Whether Redis requires one pod per user', 'All replicas can use a shared Redis service.', 'Whether file session paths use Linux separators', 'They are outside a Redis-backed design.'],
            ['Which test distinguishes shared persistence from accidental load-balancer stickiness?', 'Send the exact same session cookie to two explicitly chosen replicas', 'The test forces a location change.', 'Refresh the page on one replica twice', 'The same machine can find local files.', 'Only verify that the browser received a cookie', 'Cookie receipt does not prove the other replicas can load the backing state.'],
        ],
        ['Propose a session migration with a clear user-visible impact.', 'Choose the shared driver, prepare the schema and access, verify all replicas read the same session, and decide whether to migrate existing state or accept a one-time reauthentication. Coordinate configuration during rollout.'],
        ['Which maintenance checks belong in the release verification?', 'Verify cross-replica login, expiry and deletion behavior, and representative session-store latency and load. Exercise a store outage and confirm application behavior matches the operating plan.'],
        label: 'Choose session storage for replicas',
    ),
];
