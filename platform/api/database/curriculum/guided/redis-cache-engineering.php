<?php

$lab = require __DIR__.'/support/design-lab.php';
$review = require __DIR__.'/support/artifact-exercise.php';
$prefix = 'se:cache-redis:';
$laravel = ['Laravel cache and locks' => 'https://laravel.com/docs/12.x/cache'];
$aside = ['Microsoft cache-aside pattern' => 'https://learn.microsoft.com/en-us/azure/architecture/patterns/cache-aside'];
$redis = ['Redis key eviction' => 'https://redis.io/docs/latest/develop/reference/eviction/'];

return [
    $prefix.'cache-decision' => $review(
        'Caching pays when expensive results repeat within their acceptable freshness window. Measure hit opportunity, origin cost, and correctness. Some requests should read the authority because serving an old answer would break a promise.',
        'Choose which two endpoints should use bounded reuse.',
        "Product facets: identical for many consumers; 30-second lag allowed; 70 ms DB cost.\nFinal wallet authorization: must reflect current balance.\nAdmin diagnostic export: unique parameters and used once.\nStatus panel: repeats same view and tolerates five seconds of lag.",
        ['Rank candidates by reuse and permissible staleness.', 'Define a freshness and failure policy for the chosen candidates.', 'State how to compare hit rate and actual origin work.'],
        'Product facets and status are plausible. Wallet authorization needs current guarded state, and mostly unique exports offer little reuse.',
        'Ask what the user can safely do with a result that is slightly old.',
        'Start with repeatable read paths whose stale bounds are explicit. Measure useful hit ratio and origin work, test misses and updates, and keep the mutation guard authoritative.',
        ['Measure requests sharing the same identity over one TTL.', 'Change underlying state and verify the allowed freshness window.', 'Inject cache loss and verify the authoritative fallback or controlled error.'],
        $aside + $laravel,
        'An inventory browsing page tolerates five seconds of old display values. Reservations must never accept a unit already sold. Browse inputs repeat often.',
        [
            ['What is the better cache candidate?', 'The browsing representation under a five-second policy', 'It has safe bounded reuse and repeat traffic.', 'The final allocation decision alone', 'A stale decision may allocate sold inventory.', 'Every request forever after its first read', 'The stated freshness limit still applies.'],
            ['What should be compared when claiming benefit?', 'Useful hit rate and origin load under comparable offered traffic', 'A cache can add latency without reducing actual work.', 'Only size of the cache instance', 'Allocated bytes alone do not measure benefit.', 'Only count of successful API routes', 'It does not show avoided database work.'],
            ['How does a sale affect the cached browse response?', 'It follows the bounded freshness and invalidation contract', 'Some short staleness is accepted for display only.', 'A valid cached result authorizes the next order', 'Reservation must consult the authoritative guard.', 'Each sale requires clearing every unrelated cache key', 'Scope invalidation to affected results.'],
            ['Which failure behavior must be planned?', 'What clients see and how origin load is bounded when the cache is unavailable', 'A cold or failed cache can suddenly shift demand to the origin.', 'Always let unlimited callers rebuild concurrently', 'That can overload the authority.', 'Promise zero latency during cache failure', 'The actual result depends on fallback capacity.'],
        ],
        ['Decide where to cache and record the guard that preserves correctness.', 'Cache the repeated browse representation within its permitted age. Treat checkout allocation as an independent guarded authoritative write, and bound demand on cache misses.'],
        ['Give evidence for value and safety.', 'Compare latency and origin reads at controlled load with or without warm cache. Sell the final unit while browsing is stale and verify checkout rejects extra allocation.'],
        label: 'Choose caching using workload and freshness evidence',
    ),
    $prefix.'cache-patterns' => $review(
        'Cache-aside loads from the source on a miss and writes the cache afterward. Write-through coordinates a write path with an updated cache. Write-behind accepts delayed persistence and needs explicit durability and loss handling.',
        'Choose a read/write pattern for a product configuration service.',
        "Reads repeat across many users.\nDB is the write authority.\nThe service tolerates a short stale read after commit.\nA process crash must never lose a successful configuration write.",
        ['Compare which path updates authoritative storage first.', 'Pick a cache pattern and describe the read miss.', 'Account for post-commit invalidation and missed notifications.'],
        'A DB-first cache-aside strategy can fit the stated durability and freshness. A write-behind design needs stronger evidence before reporting success.',
        'Start by deciding what an acknowledged write promises.',
        'Persist acknowledged changes in the authority. Use lazy cached reads and targeted invalidation or refresh. Align retries and distributed failure behavior with the stated freshness and durability.',
        ['Warm the cache, write and commit a changed value, then check bounded stale behavior.', 'Interrupt after commit before invalidation and verify recovery.', 'Test repeated miss behavior at realistic load.'],
        $aside + $laravel,
        'A price setting must be durable when the UI reports saved. Product tolerates slightly stale discovery while pricing accepts only current authority.',
        [
            ['Which path safely acknowledges a successful save under these assumptions?', 'Commit the authoritative database write before acknowledging', 'The cache can disappear without losing the saved configuration.', 'Write only volatile cache and acknowledge before scheduling persistence', 'A crash can lose a reported successful write.', 'Update an edge key and rely on later reads to repair the database', 'That provides no immediate durable write guarantee.'],
            ['What does a cache-aside miss do?', 'Read authoritative data and populate an eligible entry', 'The application fills missing data on demand.', 'Persist every user edit directly into the cache without database involvement', 'That describes a different write design.', 'Return the previous value forever when no entry exists', 'There is no valid reusable entry.'],
            ['What can happen if the process dies after commit before invalidation?', 'The older cache entry can remain until expiry or durable recovery', 'The effects crossed two systems.', 'The database commit necessarily rolls back', 'It already committed.', 'Every cache implementation automatically receives a database update', 'There is no universal coupling.'],
            ['Which test distinguishes durable write from display freshness?', 'Commit then simulate cache loss and verify persisted state plus documented on-screen behavior', 'It observes both boundaries independently.', 'Only check UI assigns the right color to saved', 'Display feedback cannot prove durability.', 'Only count successful cache sets', 'A cache set alone does not prove authoritative persistence.'],
        ],
        ['Describe cache-aside and explain why it fits this case.', 'Read the cache first, load authoritative data on misses, commit edits to the DB, and invalidate or refresh affected cache entries according to the stale policy.'],
        ['What would make write-behind an acceptable different design?', 'The accepted write contract would need a durable recoverable queue or explicit weaker acknowledgment semantics, along with tested replay and loss limits.'],
        label: 'Choose a read/write cache pattern from durability needs',
    ),
    $prefix.'cache-key-design' => $lab(
        'A cache key must distinguish every input that changes an answer. A report for the same workspace and period can still differ by currency or visibility policy. The context must already be validated before computing its cache identity.',
        'Give approved currency variants independent report cache entries.',
        ['Warm the same workspace and month in EUR, then request USD.', 'Include currency in the query identity.', 'Verify other workspaces and duplicate identical requests behave correctly.'],
        'Starter returns the EUR report to the USD request. Fixed keeps both representations while reusing identical requests.',
        'Compare the inputs the underlying report uses with the inputs that identify a cached answer.',
        <<<'PHP'
function cachedReport(array &$store, int $workspace, string $month, string $currency): string
{
    $key = "report:v3:$workspace:$month";
    return $store[$key] ??= "$workspace/$month/$currency";
}
$store = [];
$eur = cachedReport($store, 4, '2025-05', 'EUR');
$usd = cachedReport($store, 4, '2025-05', 'USD');
$other = cachedReport($store, 9, '2025-05', 'EUR');
$same = cachedReport($store, 4, '2025-05', 'EUR');
echo json_encode([$eur, $usd, $other, $same]), PHP_EOL;
PHP,
        '"report:v3:$workspace:$month"',
        '"report:v3:$workspace:$month:$currency"',
        ['EUR gets its own report' => '$eur === "4/2025-05/EUR"', 'USD gets its own report' => '$usd === "4/2025-05/USD"', 'Other workspace remains isolated' => '$other === "9/2025-05/EUR"', 'Identical request reuses an entry' => '$same === $eur && count($store) === 3'],
        $laravel,
        'An invoice list varies with tenant, locale, normalized filter, and visibility policy. Users with separate permitted fields can call the same path.',
        [
            ['Which identity supports sharing?', 'Include every validated dimension that changes the cached representation', 'Same URL does not imply a same answer.', 'Use tenant and URL only despite policy differences', 'Visibility variants can collide.', 'Use the raw Authorization header as all request identity', 'It omits filters and may retain secrets.'],
            ['Why normalize filters before computing the key?', 'Equivalent accepted forms can use the same entry', 'Canonical representation reduces unnecessary fragmentation.', 'It bypasses permission checks for trusted filter names', 'Scope is still mandatory.', 'It makes every filter combination equivalent', 'Different semantics still need separate entries.'],
            ['When should the namespace version change?', 'When incompatible response shape or semantics need a new generation', 'Old cached representations would otherwise be reused.', 'On every cache lookup', 'That removes useful sharing.', 'Only when the database server’s hostname changes', 'Service meaning, not host naming, guides versioning.'],
            ['Which test catches policy collisions?', 'Warm a privileged result, then request the same filter using a less privileged actor', 'It exercises differing visibility under shared routing.', 'Clear the cache between requests', 'No existing representation can collide.', 'Only check current store total size', 'Size does not show which result each actor saw.'],
        ],
        ['Define a tenant-aware deterministic key and its inputs.', 'Use validated tenant, policy dimension, canonical filter values, locale, and representation version. Use a stable structured encoding and avoid including sensitive raw credentials.'],
        ['Give a two-scope regression after changing representation shape.', 'Warm one old version and two current policy variants. Verify each returns the correct shape and visibility, and identical requests still reuse their own entry.'],
    ),
    $prefix.'ttl-invalidation' => $review(
        'A TTL caps normal reuse when a key survives, but invalidation can make a change visible sooner. A correct design accounts for missed invalidations, concurrent fills, and the stale data clients can actually tolerate.',
        'Find the race where an invalidation before commit causes another stale fill.',
        "1. Writer removes product:7 while still holding an open transaction.\n2. Reader misses, reads old committed price 40 and rebuilds.\n3. Writer commits price 45.\n4. Cache continues returning 40 for its 60-second TTL.",
        ['Trace which database state the reader can see before commit.', 'Move invalidation to an appropriate post-commit boundary and describe remaining fill risks.', 'Specify observability, bounded TTL, and durable invalidation recovery when required.'],
        'Post-commit invalidation removes the older value in this timeline. A stricter guarantee also needs a policy for in-flight fills and missed notifications.',
        'Separate the intended chronology from what survives a crash in another system.',
        'Commit authoritative updates before invalidating. Bound TTL, retry durable invalidation if the freshness contract requires it, and use revision-aware fills or other coordination for concurrent writes and readers.',
        ['Hold a transaction while issuing a read and compare before/after fix.', 'Inject commit followed by an invalidation failure.', 'Verify a delayed older cache fill cannot violate the required policy.'],
        $aside + $laravel,
        'A report cache has 10-minute TTL and its content must reflect a committed disablement within 20 seconds. Invalidation jobs can be delayed or missed.',
        [
            ['Does the 10-minute TTL alone satisfy the requirement?', 'No, the TTL permits a much longer stale window', 'Another enforced mechanism or shorter reuse bound is needed.', 'Yes if the cache was populated before disablement', 'That is exactly the stale case.', 'Yes if average invalidation takes less than 20 seconds', 'The fallback on missed invalidation can violate the target.'],
            ['What state should a normal invalidation follow?', 'A committed change in the authoritative system', 'Removing too early can permit refill with old committed data.', 'The start of a transaction before validation', 'The transaction may still fail or be invisible to readers.', 'Only an incoming request that never writes', 'It does not announce the authoritative mutation.'],
            ['What supports a stronger freshness promise under delayed events?', 'A tested age or source-revision enforcement path that meets the deadline', 'It bounds actual reuse independently of best-effort delivery.', 'An increased TTL to reduce repeated work', 'It increases potential staleness.', 'An unobserved scheduled purge once per day', 'It does not meet the cutoff.'],
            ['Which test challenges more than the healthy path?', 'Delay invalidation and a pre-commit read’s fill separately and compare visible results', 'Both scenarios can leave older data cached.', 'Only test a successful cache hit without updates', 'It says nothing about freshness after change.', 'Delete every test key before every read', 'It hides stale reuse conditions.'],
        ],
        ['Describe a revision or TTL design that can meet 20 seconds.', 'Use a compatible short bound or current revision check, target after-commit invalidation, and verify durable retries and delayed fills meet the actual business cutoff.'],
        ['Which test establishes a time bound for disablement?', 'Warm an old value, commit the change, suppress the normal invalidation, and advance a controlled clock through the deadline. Verify the required affected response or safe denial.'],
        label: 'Reason about TTL, invalidation and stale refill',
    ),
    $prefix.'stampede-hot-keys' => $review(
        'A hot key can cause many simultaneous rebuilds when it expires. Coordinate a single refresh for that key and decide what waiting requests receive. Jitter spreads expiry of many keys but does not serialize rebuilds of a specific key.',
        'Protect a slow origin when one landing-page key expires for hundreds of requests.',
        "500 requests see one expired catalog key within one second.\nRebuild cost is 200 database reads.\nA recent stale response is allowed for up to 30 seconds.\nThe refresh worker can fail or outlive its lease.",
        ['Choose a stable shared lock and recheck the cache after acquisition.', 'Serve bounded stale or a controlled result while refresh runs.', 'Plan lease expiry, fallback, and hot-key observation.'],
        'One eligible rebuild runs in the normal lock window, while waiting requests follow the documented stale or failure path with bounded origin pressure.',
        'Distinguish a single popular key from many keys expiring at the same time.',
        'Use a shared per-key guard and bounded lock wait/recheck, serve approved stale responses, and protect the origin when refresh fails. Add expiry jitter where many independent keys need it.',
        ['Expire one key with concurrent readers and count rebuilds.', 'Stall rebuild beyond the lease and verify failure handling.', 'Check stale age at the allowed cutoff and observe origin concurrency.'],
        $laravel + $aside,
        'A dashboard is allowed to return a snapshot at most 20 seconds old. One expensive participant-count key expires while 800 requests arrive together.',
        [
            ['What reduces duplicate refresh for the same missing key?', 'A shared per-key rebuild guard and a cache recheck after acquiring it', 'Only a caller seeing a genuine miss under the guard rebuilds.', 'Different lock names generated for every call', 'They do not coordinate the same work.', 'Only adding TTL jitter across unrelated keys', 'This protects from synchronized expiry of several keys, not duplicate work for one.'],
            ['What can customers receive during a bounded successful refresh?', 'A within-policy stale snapshot when the contract permits it', 'It limits waits without exceeding the stated age.', 'The oldest known snapshot indefinitely', 'It may exceed the promised bound.', 'A successful answer with guessed values', 'The response needs valid data under policy.'],
            ['Why verify lock lease behavior?', 'A delayed owner can outlive the lease and allow overlapping rebuilds', 'A finite lease is not an unlimited exclusive guarantee.', 'The lease automatically preserves every value in the cache', 'It governs lock ownership, not value persistence.', 'All applications can safely leave locks indefinitely', 'That can block recovery.'],
            ['Which metric most directly observes a stampede?', 'Origin rebuild calls for that key during the same expiry window', 'It shows duplicate expensive work.', 'Number of user interface controls', 'That does not observe refresh behavior.', 'Number of different cache namespaces in the app', 'That cannot establish per-key contention.'],
        ],
        ['Describe how the refresh path handles a warm, stale and unusable entry.', 'Return fresh data immediately. For eligible stale data, return it while one guarded refresh proceeds. For unusable misses, use bounded waiting and a documented fallback or error.'],
        ['Which test catches locking that omits a second cache check?', 'Start two callers on the same initial miss, let one rebuild, then allow the other to acquire the lock. Verify only the first ran the expensive rebuild.'],
        label: 'Coordinate one hot-key refresh under sudden load',
    ),
    $prefix.'redis-memory-eviction' => $review(
        'Redis eviction removes keys under configured memory pressure. Ordinary derived cache values can be rebuilt. Sessions, locks, and other coordination state need a deployment policy that matches what happens if a key disappears unexpectedly.',
        'Choose distinct capacity policies for disposable cache values and coordination.',
        "One Redis instance stores search results with TTLs and job coordination keys.\nPolicy is allkeys-lru.\nDuring load, evicted_keys grows while expired_keys changes little.\nJob coordination expects state for its documented life.",
        ['Interpret the two counters and the eviction eligibility.', 'Decide which state tolerates disposal and which needs stronger isolation/policy.', 'Plan headroom and test the behavior of each store under pressure.'],
        'Search values may disappear and rebuild. Shared allkeys eviction can also remove coordination keys, so choose appropriate isolation, sizing, and failure policies.',
        'A TTL does not promise a key remains present until expiry.',
        'Keep disposable values separate from state with stronger availability or coordination requirements. Select and test maxmemory policy fit, monitor evictions and errors, and verify fallback or failure under pressure.',
        ['Apply controlled pressure to disposable keys and verify origin fallback.', 'Exercise capacity or store failure for coordination and inspect its safe outcome.', 'Track evictions, faults, hit ratio and required coordination health separately.'],
        $redis,
        'A Redis repository with `volatile-lru` stores 8,000 keys without TTL and 1,000 with TTL. Under pressure the expiring set becomes small and some writes fail.',
        [
            ['Which keys are eligible under volatile-lru?', 'Keys whose expiry is set', 'Volatile policies restrict candidates to expiring keys.', 'All keys in the database', 'That belongs to an allkeys policy.', 'Only keys that already expired', 'A key can be evicted before TTL runs out.'],
            ['Why might write errors appear when non-expiring keys remain?', 'The eligible eviction pool can be insufficient to reclaim the needed memory', 'The policy does not use unexpiring keys as candidates.', 'More retained keys always means more candidates under any policy', 'Candidate rules differ.', 'Expiry counters prove all failed writes were due to deleted values', 'Counters need interpretation with the actual memory policy.'],
            ['Why investigate a shared disposable store for locks?', 'Unplanned key removal can alter expected coordination', 'The lock lifecycle depends on its store’s real behavior.', 'Every lock is automatically reassigned to the correct worker after eviction', 'Eviction provides no such coordination guarantee.', 'Using a lock eliminates Redis memory pressure', 'Locks are also data.'],
            ['Which signals together diagnose the operating condition?', 'Memory headroom, evicted and expired deltas, rejected writes and cache hit effects', 'They show the observed pressure and resulting behavior.', 'Key name lengths alone', 'Lengths do not show memory-limit enforcement or effects.', 'Total requests with no error classification', 'It does not distinguish eviction and expiry.'],
        ],
        ['Choose a policy for ordinary cache and non-disposable coordination.', 'Use an eviction policy suited to disposable copies and size it against origin demand. Isolate or redesign coordination based on its lifecycle and failure model, and test all store-pressure outcomes.'],
        ['How do you demonstrate a cache cannot be relied on for retention?', 'Set a positive TTL, induce controlled memory pressure in an isolated test, and compare expiry metrics and misses. Verify the authoritative path still returns correct data.'],
        label: 'Read eviction evidence and isolate critical state',
    ),
    $prefix.'redis-data-structures' => $review(
        'Redis gives different operations to strings, hashes, sets, sorted sets, and streams. Choose the structure that directly supports a workload’s identity, ordering, membership, and lifecycle requirements.',
        'Choose Redis structures for three independent operational views.',
        "Visit counter increments a number atomically.\nUnique active tags use membership checks.\nLeaderboard returns the top 10 accounts by score, sometimes with equal scores.\nA separate event consumer needs replay and acknowledgment semantics.",
        ['Choose strings with numeric increment, sets, sorted sets, and streams for the respective operations.', 'Specify a stable member identity and tie policy for rankings.', 'Name the retention and durability limits for replay.'],
        'Each structure supports the intended operation without reading and rewriting a large serialized object. Ranked and replay outputs have explicit tie and retention rules.',
        'Identify the frequent query or mutation before choosing a storage shape.',
        'Use atomic increments for simple numeric counters, sets for membership, sorted sets for score order, and streams when their append and consumer semantics fit. Specify lifecycle and failure behavior separately.',
        ['Exercise concurrent increments and verify the total.', 'Insert repeated members and verify membership behavior and intended rank ties.', 'Test replay, pending consumer work and retention in an isolated Redis instance.'],
        ['Redis data types' => 'https://redis.io/docs/latest/develop/data-types/'],
        'A dashboard frequently asks for the best 20 sellers by score, updates scores by stable seller ID, and maintains a separate set of opted-in sellers.',
        [
            ['Which structure directly supports score-ordered retrieval?', 'A sorted set keyed by seller as member', 'Score is used for ranking and membership stays identified.', 'An ordinary set only', 'It does not rank by score.', 'A single string containing all serialized rows', 'Application-side rewrites and sorts may be required.'],
            ['Which structure supports distinct opt-in membership?', 'An ordinary set of seller IDs', 'It naturally expresses membership and uniqueness.', 'A list with one entry for every repeated click', 'Duplicates do not express current membership cleanly.', 'A sorted set where score is a random value', 'Random rank is unnecessary for this query.'],
            ['What extra decision is needed for equal ranking scores?', 'Define tie behavior and verify it matches supported ordering', 'Same scores can still need stable order or shared rank.', 'Every score must become unique by loss of business data', 'The requirement allows ties.', 'Tie order is always insertion order for all Redis structures', 'Ordering is structure-dependent.'],
            ['When does a stream fit better than a membership set?', 'When ordered event history and managed consumption are needed', 'Event lifecycle differs from current membership.', 'When the only request is “is seller A active”', 'A simple set can express that directly.', 'When updates must be forbidden by definition', 'Streams support appending records.'],
        ],
        ['Choose ranking and membership structures and explain the primary operations.', 'Use sorted-set score updates and top-range queries for ranking, and separate set add/remove/membership for opt-in. Specify ties and retention.'],
        ['What tests verify correct ranking updates rather than just insertion?', 'Update two distinct existing sellers, exercise equal scores, and assert the defined top ordering and one member per seller.'],
        label: 'Choose Redis structures by operation and lifecycle',
    ),
    $prefix.'redis-failure-modes' => $review(
        'A cache outage can shift demand to the authority. A failover can also lose some recently written state under asynchronous replication. Classify data by its tolerance for absence and choose different fallbacks for reads and correctness-critical controls.',
        'Respond to Redis failover for catalog reads and a shared coordination control.',
        "Catalog cache can be missing.\nOrigin can sustain only 200 additional requests/s.\nAfter failover, several recently written entries may be missing.\nA separate lock controls an irreversible export notification effect.",
        ['Bound cache miss traffic during failover.', 'Avoid assuming an old Redis lock is authoritative after losing its state.', 'Define a durable effect guard for notifications and a rehearsal for restore.'],
        'Catalog traffic uses bounded fallback and recovery. The irreversible effect still has a durable one-time guard even when Redis state is uncertain.',
        'Classify what can be reconstructed and what may cause a duplicate business effect if it disappears.',
        'Use short timeouts and bounded origin admission. Keep critical effect idempotency in authoritative storage or apply a safe unavailable policy. Test failover, reconnect, lagged state, and cache warming separately.',
        ['Interrupt the Redis connection and inspect protected-origin concurrency.', 'Promote a lagged replica in a test setup and replay an operation with a lost cache marker.', 'Verify the durable effect is not duplicated and the cache recovers.'],
        ['Redis replication and acknowledged-write limitations' => 'https://redis.io/docs/latest/operate/oss_and_stack/management/replication/'] + $redis,
        'A Redis-backed dashboard fails over. The database has limited headroom and the cache is cold. Workers previously used disposable Redis flags to remember sent notifications.',
        [
            ['Which response protects dashboard availability?', 'Bound origin fallbacks and optionally serve within-policy stale responses while warming', 'Unlimited misses can overload the database.', 'Force every request to rebuild independently right away', 'Recovery can cause a stampede.', 'Disable timeouts while the cache reconnects', 'Requests may then accumulate without bounds.'],
            ['What might an asynchronous replication failover fail to preserve?', 'Some recent writes that did not reach the promoted replica', 'Replication acknowledgment and durable recovery guarantees depend on deployment.', 'Every key whose TTL was over one minute', 'TTL alone does not determine replication state.', 'Only values that were read twice', 'Read count does not define replication.'],
            ['What protects the notification from a lost disposable marker?', 'A durable semantic idempotency record and the provider’s supported effect policy', 'The correctness guarantee survives the loss of cache state.', 'A longer TTL for the lost flag', 'It does not prevent failover loss.', 'A second independent marker in the same disposable setup without stronger guarantees', 'It can share the same failure mode.'],
            ['How can a drill validate safe restoration?', 'Measure origin pressure and correct replay outcomes under a controlled failover and warm-up', 'It tests availability and correctness at real boundaries.', 'Only check that the Redis process restarted', 'Restart does not establish restored state or safe load.', 'Only verify snapshot filename', 'Naming does not prove recovery.'],
        ],
        ['Write a fallback policy for both dashboard reads and deduplication.', 'Use bounded read fallback and gradual warming, retaining the allowed freshness policy. Use durable idempotency and reconciliation for sends, or stop their effect path temporarily when required evidence is unavailable.'],
        ['Give an end-to-end failure check for losing a recent key.', 'Create a known recent cache flag, promote a replica without it in staging, and replay the same intent. Assert one durable notification effect and bounded database read demand.'],
        label: 'Survive Redis loss without compromising authoritative effects',
    ),
];
