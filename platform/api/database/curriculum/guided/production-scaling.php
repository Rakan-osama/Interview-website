<?php

$review = require __DIR__.'/support/artifact-exercise.php';
$lab = require __DIR__.'/support/design-lab.php';
$prefix = 'se:production-scaling:';
$monitoring = ['Google SRE monitoring distributed systems' => 'https://sre.google/sre-book/monitoring-distributed-systems/'];
$overload = ['Google SRE addressing cascading failures' => 'https://sre.google/sre-book/addressing-cascading-failures/'];
$resources = ['Kubernetes container resource management' => 'https://kubernetes.io/docs/concepts/configuration/manage-resources-containers/'];
$scaling = ['Kubernetes Horizontal Pod Autoscaling' => 'https://kubernetes.io/docs/tasks/run-application/horizontal-pod-autoscale/'];

return [
    $prefix.'measure-before-scaling' => $review(
        'Add capacity where work is actually waiting. Break down request time, useful throughput and saturation before changing replica counts. More callers can make an already exhausted dependency slower.',
        'Choose a scaling experiment from a slow report endpoint’s telemetry.',
        "Offered load: 200 requests/s.\nCompleted: 125/s.\nApp CPU 32%.\nDatabase pool at 100%, p95 pool wait 520 ms.\nQuery p95 after acquisition 40 ms.\nOther endpoints show normal server latency.",
        ['Identify the measured queueing stage.', 'Check database headroom and connection usage before changing the pool.', 'Propose one controlled test and a pass criterion for useful throughput and delay.'],
        'Pool wait is the dominant observed delay. Measure DB saturation and connection hold time before choosing a larger pool, less connection time, or a database change.',
        'A saturated pool can reflect either a low pool limit or a downstream system struggling with existing work.',
        'Correlate latency, throughput, and per-stage wait. Test after changing one variable under the same offered workload and check database and neighboring endpoints.',
        ['Record p95 acquisition and query time separately.', 'Compare useful throughput and saturation at equal load.', 'Verify unrelated endpoints stay within their target.'],
        $monitoring + $overload,
        'A read endpoint has 25% app CPU, 96% DB CPU, and growing SQL time as replicas increase. Client traffic is unchanged.',
        [
            ['Which evidence makes app replicas a poor first change?', 'Database saturation and rising SQL time under unchanged demand', 'More app concurrency can amplify the limiting work.', 'Application CPU is below 100%, so throughput cannot be increased at all', 'Other resources could be improved.', 'The database pool can never be the bottleneck when queries run', 'Connection wait and query execution can both limit throughput.'],
            ['Which test evaluates an index or query change fairly?', 'Replay equivalent load and compare queries, tail latency, goodput and DB costs', 'The single controlled change makes effects interpretable.', 'Lower offered load for the new version only', 'The rate difference can explain the improvement.', 'Measure main process start time', 'Start time does not measure SQL work.'],
            ['Why separate pool wait from query time?', 'They distinguish waiting for a connection from work running on one', 'Their remedies and constraints can differ.', 'They should always be numerically equal', 'They are separate intervals.', 'Only pool wait matters regardless of SQL behavior', 'Slow queries can cause pool pressure.'],
            ['Which signal confirms a change helped users?', 'More correct on-time completions at equal offered load', 'It measures the promised outcome and capacity together.', 'More requests enter without observing completion', 'That can grow backlog.', 'A smaller CPU percentage alone', 'Requests may fail quickly and still use less CPU.'],
        ],
        ['Propose the first investigation with evidence.', 'Inspect SQL plans and connection holds for the affected endpoint, and compare app and DB resource profiles before changing app capacity. Confirm any fix at the same demand.'],
        ['Give one release threshold for the experiment.', 'Require increased correct completions and lower p95 while database saturation and neighboring endpoint error rates stay within their defined bounds.'],
        label: 'Locate the actual capacity limit from measurements',
    ),
    $prefix.'vertical-horizontal-stateless' => $review(
        'Vertical scaling adds resources to each instance. Horizontal scaling adds instances. An interchangeable web tier can recover required user state from a shared or otherwise authoritative location, so any healthy replica can handle the next request.',
        'Scale a checkout API whose session and upload files live on one node.',
        "One 4-vCPU API stores sessions and unfinished exports on local disks.\nPlan: add two replicas behind a load balancer.\nTraffic can shift immediately after a node fails.\nDB connection budget cannot increase without verification.",
        ['Trace a session and export across a replica change.', 'Move required shared state behind suitable boundaries.', 'Check aggregate resource use and decide when vertical scaling remains useful.'],
        'The next replica can resume the supported workflow using shared state. Replica additions preserve the database budget and survive node failure.',
        'Sticky routing can hide a local-state dependency until an instance disappears.',
        'Share persistent session and job/file state, make generated work independently recoverable, and size shared dependency budgets across all replicas. Compare vertical and horizontal limits under measured load.',
        ['Pin successive requests to different test replicas.', 'Stop the original replica and verify recoverable state and authorized access.', 'Ramp replicas while recording total DB connections and completion rate.'],
        $resources + ['Laravel sessions' => 'https://laravel.com/docs/12.x/session'],
        'A catalog app increases workers from 3 to 9 per cluster. Each has a local cart store and opens up to 12 database sessions. The database allows 80 app connections.',
        [
            ['What is the new worst-case worker connection demand?', '108 connections', '9 × 12 can exceed the 80-connection limit.', '36 connections', 'That was the three-worker capacity.', '80 connections', 'That is the enforced supply, not potential worker demand.'],
            ['What must happen to the local cart if replica loss is supported?', 'Use shared authoritative or otherwise recoverable cart state', 'The next replica must have enough state to continue.', 'Enforce sticky routing permanently as the only remedy', 'It cannot recover data from a lost replica.', 'Increase worker memory on all nodes', 'More memory does not share cart state.'],
            ['When could vertical scaling be a practical choice?', 'A single-node workload can use more CPU or RAM and its availability obligations still hold', 'It may relieve a genuine resource limit with fewer immediate changes.', 'Shared-state failure always disappears on larger nodes', 'A larger node can still fail.', 'It automatically reduces each query’s required logical work', 'More hardware and query optimization solve different problems.'],
            ['Which test reveals stateful routing risk?', 'Create state at replica A, stop A, and send the next user action elsewhere', 'Loss of affinity is enforced.', 'Run every step through A after provisioning B', 'It never changes state ownership.', 'Only measure request count across nodes', 'Traffic distribution does not prove state survived.'],
        ],
        ['Write the steps for horizontal scaling without relying on sticky sessions.', 'Inventory per-process state, move required state to shared or durable stores, coordinate resource limits across replicas, and verify state recovery across replica replacement.'],
        ['What capacity evidence should accompany readiness?', 'Test varied replica counts under equivalent traffic and measure useful throughput, database concurrency and tail latency. Exercise a single-node loss while maintaining the promised user state.'],
        label: 'Scale a web tier with recoverable state',
    ),
    $prefix.'load-balancer' => $lab(
        'A balancer should route new traffic to replicas that are ready and eligible. A draining replica can finish admitted work while receiving no new requests. Only then does routing strategy select among available replicas.',
        'Filter unavailable and draining replicas out of new-request selection.',
        ['Run routing with a fast-looking unhealthy replica.', 'Exclude unready and draining replicas before comparing load.', 'Verify the chooser returns no target when every candidate is unavailable.'],
        'Starter picks replica A with zero active requests although it is not ready. Fixed picks eligible replica D.',
        'Least connections is a selection strategy after readiness and draining have been evaluated.',
        <<<'PHP'
function chooseReplica(array $nodes): ?string
{
    $eligible = $nodes;
    usort($eligible, fn ($left, $right) => $left['active'] <=> $right['active']);
    return $eligible[0]['id'] ?? null;
}
$nodes = [
    ['id' => 'A', 'ready' => false, 'draining' => false, 'active' => 0],
    ['id' => 'B', 'ready' => true, 'draining' => true, 'active' => 1],
    ['id' => 'C', 'ready' => true, 'draining' => false, 'active' => 12],
    ['id' => 'D', 'ready' => true, 'draining' => false, 'active' => 5],
];
echo chooseReplica($nodes), PHP_EOL;
PHP,
        '$eligible = $nodes;',
        '$eligible = array_filter($nodes, fn ($node) => $node[\'ready\'] && !$node[\'draining\']);',
        ['Least active eligible node wins' => 'chooseReplica($nodes) === "D"', 'Unready node cannot receive traffic' => 'chooseReplica([$nodes[0]]) === null', 'Draining node cannot receive new work' => 'chooseReplica([$nodes[1]]) === null', 'Healthy single node remains usable' => 'chooseReplica([$nodes[2]]) === "C"'],
        ['NGINX HTTP load balancing' => 'https://docs.nginx.com/nginx/admin-guide/load-balancer/http-load-balancer/'],
        'An HTTP balancer uses least active requests among ready replicas. Node A is draining with 1 request, B is unready with 0, and C is ready with 10.',
        [
            ['Which should receive a new request?', 'C', 'It is the only ready non-draining option.', 'A', 'It is draining existing work.', 'B', 'It is not eligible despite the low count.'],
            ['Why send no new requests to A?', 'It should finish accepted work and leave traffic eligibility cleanly', 'Continued admission can prevent draining.', 'Each active request must immediately be resent elsewhere', 'That can interrupt or repeat work.', 'Draining peers are always the targets with lowest capacity cost', 'Drain policy governs admission first.'],
            ['Which signal belongs in readiness?', 'Whether a replica can serve the intended traffic at this time', 'A process can be running before it is ready.', 'Only presence of a PID', 'That is weak evidence for serving capability.', 'Only the most recent latency average across unrelated services', 'Readiness concerns this replica and its route contract.'],
            ['What should a test observe during a rolling update?', 'New requests avoid draining/unready nodes while existing requests finish within policy', 'It exercises both outcomes of changing eligibility.', 'Only the total count of replicas stays equal', 'Some may be unready or interrupted.', 'Only the load balancing algorithm name', 'It does not verify health behavior.'],
        ],
        ['Explain admission and balancing as two separate decisions.', 'Filter by route readiness and drain state, then apply the balancing algorithm to eligible nodes. Use an explicit unavailable response when there is no target.'],
        ['Design a regression for readiness and graceful removal.', 'Make one node temporarily unready and start draining another while it holds a test request. Verify new traffic reaches only ready active nodes, and the held request completes or follows documented grace behavior.'],
    ),
    $prefix.'flash-sale-overload' => $review(
        'When demand exceeds capacity, admitting every request can make all work slower. Shed or defer noncritical demand early, preserve capacity for already accepted work, and continue to enforce inventory rules under concurrency.',
        'Protect checkout from a flash-sale burst that would overload database writes.',
        "Demand spikes to 1,400 requests/s.\nCheckout can reliably commit 300 orders/s.\nCatalog and recommendations share some resources.\nThe service can queue admission, cap concurrent writes, and omit recommendations.\nInventory may never oversell.",
        ['State where demand must be limited before it reaches the bottleneck.', 'Choose a response for work that cannot be admitted in time.', 'Identify stock correctness and user outcome signals during recovery.'],
        'Useful checkout completions stay bounded to safe capacity, excess demand gets explicit feedback, and optional work cannot starve stock writes.',
        'Requirements for data correctness do not loosen when optional features degrade.',
        'Reserve bounded critical capacity, shed or defer before saturated dependencies, and communicate retry or waiting policy. Preserve atomic inventory guards and avoid unbounded queues.',
        ['Ramp demand past the safe commit rate.', 'Verify admitted work stays useful while excess requests receive the defined response.', 'Confirm exact inventory effects and measure recovery after the burst.'],
        $overload,
        'An event burst doubles incoming orders for three minutes. Most timeouts are caused by long waits for the DB pool. The store can rate-limit admission and temporarily omit optional personalization.',
        [
            ['Which choice protects committed throughput?', 'Bound admission near the point that predicts safe DB load', 'Early control prevents excess queued work from consuming critical resources.', 'Allow every request to occupy a DB connection until timeout', 'Queueing and contention can overwhelm useful work.', 'Increase retries at both entry and database layers', 'That amplifies excess demand.'],
            ['What is an appropriate degradation?', 'Omit optional personalization while preserving checkout and inventory guards', 'The critical user outcome remains correct.', 'Skip stock validation to reduce write time', 'That violates the capacity invariant.', 'Acknowledge unpersisted orders as confirmed', 'That misstates completion.'],
            ['What should happen to rejected demand?', 'Return the documented overload or waiting response with suitable retry behavior', 'The client can distinguish admission failure from committed results.', 'Put every rejected request on an unbounded queue', 'The burst can create unbounded delay and retry pressure.', 'Silently mark it as completed', 'The order was never accepted.'],
            ['Which metric pair exposes an overload policy that masks failures?', 'Correct on-time completions and rejected or timed-out offered traffic', 'It considers useful work and unmet demand together.', 'Only the p50 of completed requests', 'Fast completed work can hide rejected and timed-out users.', 'Only app instance count', 'More instances do not prove recovery.'],
        ],
        ['Propose admission, degradation, and inventory rules.', 'Admit bounded orders based on safe downstream capacity, return explicit overload feedback, defer optional work and continue atomic allocations for accepted orders.'],
        ['What should a recovery test measure after traffic drops?', 'Measure oldest queue item and error rate until normal service returns. Verify no inventory oversell and no duplicate order effects across clients’ retries.'],
        label: 'Design an admission plan for a flash sale',
    ),
    $prefix.'autoscaling-signals' => $review(
        'Scale on a metric that reflects the work the service needs to finish. CPU can help for compute workloads. Queue lag or oldest item age can reveal delayed I/O-heavy jobs even when workers show low CPU.',
        'Choose a scaling signal and guardrails for a queue worker fleet.',
        "Workers: 4, CPU 20%.\nArrival rate: 240 jobs/s.\nCompletion rate: 160 jobs/s.\nOldest age: rises each minute.\nExternal dependency allows at most 120 concurrent calls across the fleet.",
        ['Calculate backlog growth from arrivals and completions.', 'Choose a workload signal and make scale-up bounded by dependency capacity.', 'Describe how to avoid unstable scale-in and verify recovery.'],
        'Backlog rises about 80 jobs/s before other effects. Age and throughput are relevant signals, while scale-up cannot blindly exceed the dependency budget.',
        'A low CPU percentage does not imply spare capacity in every dependency or account for service latency.',
        'Use queue age or appropriate work-per-worker metrics, cap scale and dependency concurrency, and provide stabilization for scale-in. Verify completion rate, age, and errors over a representative burst.',
        ['Apply a known increase in offered work.', 'Track fleet size, completion rate, dependency concurrency and oldest age.', 'Confirm scale-in waits for stable recovery and does not strand long work.'],
        $scaling + $monitoring,
        'A worker fleet waits on external reports. CPU remains 15%, backlog grows, and provider quotas limit parallel calls. Workers take a minute to start.',
        [
            ['Which metric best detects the user-visible delay here?', 'Oldest queued age with arrival and completion rates', 'It reflects the waiting work, even though CPU is low.', 'CPU utilization as the only trigger', 'Most time is spent waiting elsewhere.', 'Total queue bytes without age or throughput', 'It cannot directly identify service deadline miss.'],
            ['What limits useful additional workers?', 'The provider budget and the actual concurrency each worker uses', 'New workers may throttle rather than raise useful throughput.', 'The total number of labels in a deployment manifest', 'That does not control provider capacity.', 'The scaling metric’s sampling frequency alone', 'Sampling affects reaction, not maximum useful concurrency.'],
            ['Why add scale-down stabilization?', 'It avoids removing capacity in response to a short dip during recovery', 'Metrics and startup effects can vary between samples.', 'It makes dependency throttling disappear instantly', 'External capacity remains bounded.', 'It guarantees no job can fail during termination', 'Graceful shutdown and retries are separate.'],
            ['Which test checks whether startup lag matters?', 'Use a rapid burst and observe age before and after new workers become ready', 'It shows delay between demand and available capacity.', 'Add capacity one day before every test', 'This misses reaction time.', 'Only confirm the desired replica count changed', 'Desired and ready counts can differ.'],
        ],
        ['Define scaling triggers and safety caps.', 'Scale on age or work per ready worker with stabilization, enforce provider concurrency and rate ceilings, and avoid admitting more than the system can complete by its deadline.'],
        ['Describe what happens when the dependency is already at its ceiling.', 'Hold or cap worker concurrency, degrade/defer within policy, and observe provider outcomes and queue age. Scaling more workers is only useful if actual safe capacity grows.'],
        label: 'Choose an autoscaling signal for waiting work',
    ),
    $prefix.'database-scaling' => $review(
        'Database capacity can improve by removing work, making necessary work cheaper, adding read capacity, or partitioning writes. A read replica can relieve stale-tolerant queries but does not directly increase primary write throughput.',
        'Choose the next database scaling change across read and write paths.',
        "Primary CPU 93%.\nUsage: 65% historical report reads, 20% checkout writes, 15% read-after-write checkout lookups.\nReports may lag by 30 seconds; checkout must see committed changes.\nA missing report index causes full scans.",
        ['Prioritize the demonstrably expensive query and measure improvement.', 'Decide which reads may use replicas under the freshness contract.', 'Explain when write partitioning would be warranted and what it costs.'],
        'A validated report index can remove work. Historical reports may also use a sufficiently current replica. Checkout freshness and primary write limits remain separate.',
        'Moving a query changes where it runs. First check whether it can do less work.',
        'Optimize plans and connection use, track primary and replica pressure, and route reads only when their freshness policy permits. Consider partitioning when measured write or data constraints justify ownership and migration complexity.',
        ['Compare report query plans and primary resource use before/after indexing.', 'Inject replica lag and verify checkout still sees its own writes.', 'Measure write capacity independently from replica-served report load.'],
        ['PostgreSQL EXPLAIN' => 'https://www.postgresql.org/docs/current/using-explain.html', 'PostgreSQL standby and replication' => 'https://www.postgresql.org/docs/current/warm-standby.html'],
        'A database serves report scans and synchronous booking writes. An asynchronously replicated reader is available. Booking confirmation needs to immediately show the newly committed booking.',
        [
            ['Which traffic is the safer first candidate for a lagging replica?', 'Historical reads whose freshness requirements tolerate measured lag', 'They can reduce primary reads without breaking immediate visibility.', 'Every request immediately after a booking write', 'A lagging replica can omit the new booking.', 'The primary transactional booking writes', 'A read replica is not the shared write authority.'],
            ['What evidence supports fixing the report query first?', 'Representative execution plans showing excessive reads or scans', 'It identifies avoidable work before adding infrastructure.', 'Only the total number of tables in the database', 'It does not identify expensive operations.', 'The replica has a newer hostname', 'That does not establish plan quality.'],
            ['What constraint remains after moving stale-tolerant reads?', 'The primary’s own write and coordination capacity', 'Replica routing changes read pressure and does not automatically multiply writable capacity.', 'Every report must now block writes', 'Replica isolation can reduce shared work.', 'All write semantics become eventually consistent by definition', 'The original write path can remain authoritative.'],
            ['When is sharding worth considering?', 'When measured scale limits and a workable data partition justify added operational complexity', 'Cross-shard transactions, migrations, and routing carry costs.', 'As the default response to one unindexed query', 'The targeted query change may be substantially simpler.', 'Only when reads are already fully prohibited', 'Read patterns still influence partition design.'],
        ],
        ['Propose the first two actions and a clear freshness rule.', 'Fix the measurable report plan and verify impact under representative load. Route eligible historical reads to replicas with lag monitoring, while booking reads use a source that can observe the required write.'],
        ['Give a test to distinguish resilient reads from a silently stale interface.', 'Pause replica apply after committing a booking. Verify immediate confirmation can see it while a report follows its explicit stale or fallback policy.'],
        label: 'Choose database capacity changes by workload and freshness',
    ),
    $prefix.'queues-backpressure' => $lab(
        'A queue separates acceptance from execution. If arrivals exceed completions for an extended time, queue depth and wait grow. Bound admission before overload persists and report whether work was actually accepted.',
        'Enforce a bounded queue that rejects new work at capacity.',
        ['Fill a queue of two jobs and submit a third.', 'Reject further admission when depth equals capacity.', 'Process the oldest job, then verify newly available capacity can be used.'],
        'Starter accepts three jobs into the two-job queue. Fixed rejects the third until processing frees space.',
        'A queue at exactly the limit has no free slots.',
        <<<'PHP'
function admit(array &$queue, string $job, int $limit): bool
{
    if (count($queue) > $limit) { return false; }
    $queue[] = $job;
    return true;
}
$queue = [];
$first = admit($queue, 'one', 2);
$second = admit($queue, 'two', 2);
$third = admit($queue, 'three', 2);
$atLimit = $queue;
$processed = array_shift($queue);
$later = admit($queue, 'four', 2);
echo json_encode([$first, $second, $third, $atLimit, $processed, $later, $queue]), PHP_EOL;
PHP,
        'count($queue) > $limit',
        'count($queue) >= $limit',
        ['Two jobs admitted under capacity' => '$first && $second', 'Full queue rejects third without storing it' => '!$third && $atLimit === ["one", "two"]', 'Oldest work is processed first' => '$processed === "one"', 'Capacity recovers after one departure' => '$later && $queue === ["two", "four"]'],
        $overload + ['Laravel queues' => 'https://laravel.com/docs/12.x/queues'],
        'An import queue accepts 250 jobs/s but completes only 200 jobs/s for a sustained minute. Most new jobs will miss a promised completion deadline if accepted unchecked.',
        [
            ['What is approximate backlog increase over that minute?', '3,000 jobs', 'Net 50 jobs per second for 60 seconds gives 3,000.', '12,000 jobs', 'That is total completions in the interval.', '50 jobs', 'That is the growth in one second.'],
            ['Which response applies effective backpressure?', 'Bound admission and offer the documented retry or defer outcome before overloading the queue', 'It keeps newly accepted work within the service policy.', 'Accept every request then silently drop anything old', 'The user is misled about protected work.', 'Increase retry frequency at the producer whenever the queue is full', 'This can amplify workload.'],
            ['What should be atomic across several producers?', 'Checking admission capacity and recording accepted work', 'A separate count check can race and overfill the queue.', 'Every consumer updating its own dashboard log', 'Logs do not coordinate acceptance.', 'The browser calculating expected finish time', 'The browser does not own queue state.'],
            ['Which metric adds information beyond backlog depth?', 'Oldest queued age', 'The same count can represent healthy or stuck work.', 'Only the byte length of the average message', 'It does not measure delay.', 'Only the number of class names in a worker', 'That is unrelated to customer wait.'],
        ],
        ['Design backpressure with a truthful accepted-work contract.', 'Set bounded concurrent or durable queued work, refuse or defer new jobs per documented policy once full, preserve accepted identities, and alert on old or timed-out work.'],
        ['Which load test validates both admission and recovery?', 'Offer above the safe rate, check acceptance boundaries and oldest age, then return to normal load and verify completion catches up without duplicated or silently lost accepted jobs.'],
    ),
    $prefix.'timeouts-retries-circuit-breakers' => $review(
        'A timeout bounds one wait, retry chooses whether to attempt again, and a circuit breaker temporarily blocks calls to a failing dependency. Use the remaining caller deadline and separate failures that are safe to retry from permanent or uncertain writes.',
        'Review a checkout call chain that keeps retrying an unavailable optional dependency.',
        "Caller has 600 ms. After validation 400 ms remain.\nEach recommendation attempt waits 250 ms. Existing policy retries twice at the app and once at gateway.\nRecommendations can be omitted.\nProvider reports sustained failures.",
        ['Compare end-to-end budget with nested attempts.', 'Choose one retry owner and limit optional work.', 'Specify closed, open and limited probe behavior for recovery.'],
        'Optional work falls back within the caller deadline. The breaker can limit calls while failure is sustained and probe when the documented recovery conditions permit.',
        'A timeout can finish a single attempt and still leave the overall operation over budget if repeated.',
        'Use bounded per-call and overall budgets, a single retry policy with jitter and selective classification, and an open breaker that fails fast or degrades safely. Probe recovery without unleashing all queued demand.',
        ['Inject a provider hang and verify deadline end to end.', 'Observe open-state calls are skipped and fallback preserves critical work.', 'Restore provider and verify limited probes and gradual resumption.'],
        $overload + ['Microsoft circuit breaker pattern' => 'https://learn.microsoft.com/en-us/azure/architecture/patterns/circuit-breaker'],
        'A product route has 350 ms remaining. Its optional enrichment dependency is repeatedly timing out. Each call could consume 300 ms and the breaker is open.',
        [
            ['What behavior fits an open breaker and optional enrichment?', 'Skip ordinary downstream calls and serve the approved fallback promptly', 'The breaker intentionally suppresses failing work.', 'Always wait for one full downstream timeout', 'That adds avoidable latency while open.', 'Retry from both gateway and client immediately', 'That undermines failure containment.'],
            ['What does a half-open probe do?', 'Allow a limited test of dependency recovery', 'It provides evidence without restoring full traffic immediately.', 'Allocate retries to every queued request at once', 'This can recreate overload.', 'Claim recovery without contacting the dependency', 'The test needs actual dependency evidence.'],
            ['Which inputs should a retry decision consider?', 'Operation safety, failure type, elapsed work and remaining deadline', 'Retries can multiply cost and effects.', 'One global maximum attempt count only', 'That omits per-operation risk and total time.', 'Any failure if the breaker recently closed', 'Permanent failures and unsafe writes still require different behavior.'],
            ['Which observation indicates fallback preserved usefulness?', 'Correct core response arrives within its target while optional output follows degraded policy', 'Useful operation remains successful.', 'The provider call count rose despite sustained failures', 'That can indicate pressure, not recovery.', 'Every response waits for the optional field', 'The stated fallback is never used.'],
        ],
        ['Outline a combined timeout, retry and breaker policy.', 'Set an overall budget, allow eligible retries from one layer with remaining time and safe identities, open on sustained failure per policy, then use limited probes before returning to normal.'],
        ['Give an outage and recovery drill.', 'Force timeout and observe bounded downstream attempts and acceptable core response. Restore the provider and verify probe limits and recovery without a retry surge.'],
        label: 'Bound an optional dependency during failure',
    ),
    $prefix.'cdn-edge-object-storage' => $review(
        'Object storage holds named bytes; a CDN can serve eligible cached representations closer to users. Configure cache identity and freshness based on what changes the response. Keep private personalized delivery under an explicit authorization and caching policy.',
        'Design delivery for versioned public images and private invoice exports.',
        "8,000 viewers request the same public catalog thumbnail.\nAssets use content-hashed filenames.\nInvoice exports are private and user-specific.\nCDN cache key currently includes path but ignores user context.\nExports require current role checks.",
        ['Identify which representation can safely share an edge cache entry.', 'Define freshness and origin behavior for content-addressed assets.', 'Choose a separate authorized retrieval policy for invoices.'],
        'Public versioned assets can be reused at the edge. Private exports stay behind scoped authorization and a policy preventing inappropriate shared reuse.',
        'A warm cache cannot depend on a private value that the cache key and serving policy do not capture.',
        'Serve content-addressed public objects with compatible caching and constrained origin access. For exports, enforce current access and use private or no-store response policy as needed. Inspect actual headers and responses.',
        ['Verify repeated public image requests create expected cache hits.', 'Change public content and confirm its new identity serves new bytes.', 'Verify one account never receives another’s invoice through cached reuse.'],
        ['CloudFront cache-key policy' => 'https://docs.aws.amazon.com/AmazonCloudFront/latest/DeveloperGuide/controlling-the-cache-key.html', 'RFC 9111 HTTP caching' => 'https://www.rfc-editor.org/rfc/rfc9111'],
        'A website moves product thumbnails and a signed-in account summary to the same CDN. The summary differs by account but shares one URL.',
        [
            ['Which content naturally fits a widely shared cached representation?', 'Versioned public thumbnails whose bytes are the same for all viewers', 'The request identity represents the same response.', 'Personalized summaries under a path-only shared cache', 'Multiple account results would collide.', 'Current access decisions for private records without a defined policy', 'A cache should not invent authority.'],
            ['How does a content-hashed filename help deployments?', 'New bytes can be served under a new identity while old references remain stable', 'Cache freshness need not depend on a mutable filename for new versions.', 'It makes a private asset publicly authorized', 'Identity does not supply authorization.', 'It forces every cache to purge all objects', 'Old objects can retain their existing identity.'],
            ['What should verification inspect for account summaries?', 'Shared-cache policy, scoped access and responses for distinct accounts', 'Header presence and actual reuse both matter.', 'Only performance of the public homepage', 'This does not exercise private data.', 'Only the origin object filenames', 'They do not establish cache isolation.'],
            ['Which result shows CDN caching reduced origin load?', 'Higher edge hit rates paired with fewer origin reads under comparable traffic', 'It shows answer reuse at the intended boundary.', 'Fewer distinct users in the test', 'Reduced offered load is a confounder.', 'Larger CDN cache size alone', 'Capacity does not prove actual hit behavior.'],
        ],
        ['Design separate delivery paths for public assets and private exports.', 'Use immutable versioned URLs and shared caching for identical public bytes. Keep private bytes in restricted storage and enforce current authorization with appropriate cache directives.'],
        ['Which smoke test catches an accidental personalized cache leak?', 'Request the same summary route as two different synthetic accounts after warming one result. Verify different correct results and no unauthorized shared reuse.'],
        label: 'Configure shared edge reuse only for eligible representations',
    ),
    $prefix.'multi-region-capacity' => $review(
        'A regional failover needs both reachable capacity and a safe data policy. Surviving regions must absorb transferred demand without overwhelming dependencies, while write authority follows the agreed consistency and recovery rules.',
        'Evaluate whether the remaining region can serve a failover at peak load.',
        "Two regions normally serve 450 requests/s each.\nEach validated capacity is 650 requests/s for this workload.\nOne region may disappear during peak.\nWrite promotion is allowed only after authority and acceptable replay position are established.",
        ['Calculate the remaining region’s deficit if it receives all traffic.', 'Choose which work to shed or provision and how to ramp traffic.', 'Identify independent authority, data-loss, and restoration conditions.'],
        'Remaining capacity is short by 250 requests/s at tested rates. Plan additional validated headroom or deliberate degradation, and verify write promotion and recovery separately.',
        'Route traffic only after checking both capacity and ownership of durable writes.',
        'Size for the required failure mode, reserve dependency headroom, ramp failover, shed nonessential traffic appropriately, and enforce a well-tested authority and replication policy.',
        ['Rehearse regional loss at peak synthetic load.', 'Track success, queues, shared dependency saturation and data recovery.', 'Verify the old region cannot accept conflicting writes during or after transfer.'],
        $overload + ['PostgreSQL standby and failover' => 'https://www.postgresql.org/docs/current/warm-standby.html'],
        'Three regions each receive 300 requests/s. Any one can fail. The two survivors can each handle 430 at the required service level. Traffic can be divided evenly.',
        [
            ['How much aggregate safe capacity is missing after one region fails?', '40 requests/s', 'Demand remains 900 while the survivors provide 860.', '0 requests/s', 'The surviving regions cannot fully absorb 900.', '300 requests/s', 'The surviving regions have some spare capacity.'],
            ['What must a failover rehearsal simulate beyond router health?', 'The transferred peak demand and affected shared dependencies', 'A reachable region may still saturate after receiving traffic.', 'Only the HTTP health endpoint in an idle region', 'It leaves workload and data behavior untested.', 'Only ping latency between two machines', 'That does not check customer operations.'],
            ['What should precede strongly consistent write promotion?', 'Establish exclusive authority and verify applicable replication/recovery state', 'Reachability alone does not prevent conflicting writes or acknowledged loss.', 'Accept writes in every reachable region first and reconcile after testing', 'This can violate the stated consistency requirement.', 'Reset historical replication markers', 'That removes evidence used to assess recovery.'],
            ['Which measure verifies remaining capacity is enough?', 'Good throughput, tail latency, and saturation all meet targets under failed-region load', 'It validates the user outcome and health together.', 'The surviving replica count did not change', 'An unchanged count says nothing about enough headroom.', 'The failover script exited zero by itself', 'Execution status does not prove service performance.'],
        ],
        ['Describe a credible regional outage plan.', 'Calculate safe capacity for surviving regions, reserve or shed work to meet critical goals, and rehearse routing and write authority changes under a known workload. Verify recovery and rollback.'],
        ['Give measurable failover acceptance evidence.', 'Record time to restore useful traffic, peak goodput and tail latency, dependency saturation, any lost acknowledged work and correct handling of old authority.'],
        label: 'Rehearse regional failover against real capacity limits',
    ),
];
