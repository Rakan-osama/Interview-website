<?php

$lab = require __DIR__.'/support/design-lab.php';
$review = require __DIR__.'/support/artifact-exercise.php';
$overload = ['Google SRE handling overload' => 'https://sre.google/sre-book/handling-overload/'];
$containers = ['Docker resource limits' => 'https://docs.docker.com/engine/containers/resource_constraints/', 'Kubernetes container resources' => 'https://kubernetes.io/docs/concepts/configuration/manage-resources-containers/'];

return [
    '28-0' => $review(
        'A worker helps only when something can run concurrently. At saturation, adding workers may raise queueing and contention without increasing throughput. Compare saturated resources with completed work and tail latency.',
        'Use a measured worker-count ramp to choose a starting configuration.',
        "4 virtual CPUs. CPU-heavy image conversion.\n2 workers: 18 jobs/s and p95 queue wait 220 ms.\n4 workers: 33 jobs/s and p95 110 ms.\n8 workers: 34 jobs/s and p95 280 ms; CPU saturated.\n16 workers: 32 jobs/s and p95 620 ms; context switches increase.",
        ['Compute the gain from 4 to 8 workers and compare tail wait.', 'Pick a reasonable baseline from the measured options.', 'Plan a follow-up test for workload mix and CPU versus downstream limits.'],
        'Four workers are a reasonable starting point. Eight add little throughput and substantially increase tail queue wait.',
        'Compare useful work completed with both queue delay and resource use.',
        'Run controlled worker ramps with representative jobs. Choose the range that meets throughput and latency objectives without growing contention. Verify queue backpressure and monitor the actual bottleneck.',
        ['Increase worker count with steady offered load and the same data mix.', 'Record throughput, oldest queued age, CPU, and any downstream saturation.', 'Test a representative burst and measure queue recovery.'],
        $overload,
        'Worker counts 4 and 12 produce 45 and 46 orders/s respectively. At 12, the DB connection pool is full and queue p95 triples.',
        [
            ['What likely limits useful added concurrency?', 'The database connection capacity or downstream bottleneck', 'The pool is saturated while throughput barely moves.', 'The number of HTTP routes in the service', 'There is no supporting evidence.', 'The benchmark output filename', 'Naming does not constrain service throughput.'],
            ['Which configuration is a reasonable measured starting point?', 'Four workers, if the stated throughput target and workload are met', 'It has nearly the same throughput with better tail latency.', 'Twelve simply because more workers are always faster', 'The measured tail behavior contradicts that assumption.', 'Zero workers until p95 falls', 'No work would complete.'],
            ['What should a burst check capture?', 'Queue age and recovery time, as well as completion rate and resource usage', 'A stable mean can hide a growing backlog or slow recovery.', 'Only whether every worker process exists', 'Process existence does not establish throughput.', 'Only one sampled CPU value after idle', 'It omits peak behavior.'],
            ['What can make scaling up workers effective in a different setup?', 'Measured spare capacity and independently parallelizable work', 'Concurrency can use idle resources when it does not overload another stage.', 'Setting a larger worker count in documentation', 'No runtime condition changes.', 'Lowering the alert threshold alone', 'That changes detection rather than capacity.'],
        ],
        ['Describe a worker ramp and a stopping criterion.', 'Use fixed representative offered load and step worker count while measuring good throughput, tail latency, backlog, CPU, and downstream limits. Stop increasing when useful throughput flattens or the service objective degrades.'],
        ['How do you distinguish CPU saturation from pool contention?', 'Collect CPU throttling/utilization, context switches, database pool wait, and query times during the same runs. Interpret each signal against throughput and queue age.'],
        label: 'Choose a worker count from saturation data',
    ),
    '28-1' => $review(
        'Containers commonly share a host kernel while resource controls constrain their processes. A virtual machine runs its own guest kernel. CPU and memory limits are operating constraints that affect performance and restart behavior even when the host has spare resources.',
        'Diagnose a container exit and a separate CPU slowdown in a document service.',
        "Pod limit: 256 MiB memory and 0.5 CPU.\nDuring a large document, process resident usage exceeds the configured memory budget and pod records OOMKilled.\nOther runs remain below the memory limit but show sustained CPU throttling.\nNode has spare capacity.",
        ['Separate the evidence for memory termination and CPU rate limiting.', 'Identify which application changes can lower either footprint.', 'Decide which benchmark should be run before adjusting container allocations.'],
        'The configured memory limit can trigger termination even with spare host capacity. CPU quota can explain a slowdown even without a memory breach.',
        'Inspect the workload’s own limits and observed enforcement rather than assuming the whole node is available to it.',
        'Instrument process memory and CPU throttling, then profile and bound the workload. Adjust limits and requests using measurements and resource policy. Choose VM or container based on required isolation and operating characteristics.',
        ['Repeat the workload with memory and CPU telemetry collected separately.', 'Reproduce and observe container termination in an isolated representative environment.', 'Verify improvements at the application and resource-limit boundaries.'],
        $containers,
        'A worker is capped at one CPU despite a host with eight available CPUs. Under load it runs slowly without restarting. Another worker exceeds its memory limit and restarts.',
        [
            ['Which signal supports a CPU quota explanation for the first worker?', 'CPU throttling increases during the slow requests', 'The worker is limited despite nominal host capacity.', 'A larger label is printed in startup output', 'That provides no resource evidence.', 'Only restart count is zero', 'Many reasons for slow requests do not cause a restart.'],
            ['Which evidence most directly supports the other worker exceeding memory limits?', 'The workload reports OOMKilled near its memory limit', 'It ties termination to the relevant resource boundary.', 'The host still had spare CPU cycles', 'Memory and CPU constraints are distinct.', 'The container started recently', 'Age alone does not explain restarts.'],
            ['What commonly distinguishes a VM from a container?', 'A VM includes a guest kernel while containers commonly use the host kernel', 'Their isolation and operating models differ.', 'Container memory is always unlimited', 'Container limits can be configured.', 'A VM cannot run PHP', 'Both environments can run application runtimes.'],
            ['Which decision is supported after making memory bounded?', 'Re-evaluate limits with a representative workload and required headroom', 'Allocation can be changed based on measured behavior.', 'Always remove all limits after one successful run', 'This ignores shared-host resource constraints.', 'Measure only startup and ignore document processing', 'Startup may miss the peak.'],
        ],
        ['Explain why free host resources do not rule out container resource pressure.', 'Container CPU and memory enforcement applies to the configured workload, separately from unused node capacity. Use throttling and termination evidence to tell the mechanisms apart.'],
        ['Describe an experiment that isolates a CPU limit from a memory limit.', 'Repeat a controlled workload while observing CPU throttling and memory high-water marks. Vary one limit at a time in an isolated setup and compare latency and exit reasons.'],
        label: 'Diagnose memory limits and CPU throttling',
    ),
    '28-2' => $review(
        'A CPU-bound operation spends most time computing. An I/O-bound operation spends much of its time waiting. Asynchronous I/O can overlap waiting, while parallel CPU work needs available execution capacity and bounded concurrency.',
        'Choose execution strategies for image encoding and remote status checks.',
        "Image encoding: 420 ms CPU, 30 ms waiting per task.\nStatus check: 3 ms CPU, 250 ms network wait.\nSystem has four cores and the status provider permits 20 concurrent requests.",
        ['Classify the dominant cost of each operation.', 'Choose worker or asynchronous concurrency with an explicit limit for each workload.', 'Explain how to tell whether the chosen design improves useful throughput.'],
        'CPU-heavy encoding can use parallel workers within measured CPU capacity. Status checks can overlap network waiting within the provider and deadline bounds.',
        'A promise or async wrapper does not reduce the amount of computation.',
        'Profile elapsed versus CPU time, exploit parallelism only within actual capacity, and bound in-flight I/O. Keep deadlines and backpressure for both paths.',
        ['Measure elapsed and CPU time for representative requests.', 'Ramp concurrency and record completed work and p95 outcomes.', 'Verify a slow provider does not create unbounded in-flight work.'],
        $overload + $containers,
        'A PHP service spends 75 ms computing each thumbnail and almost no time waiting. Another endpoint waits on an external metadata call for 400 ms but uses 4 ms CPU.',
        [
            ['Which workload is primarily CPU-bound?', 'Thumbnail calculation', 'Most elapsed work is computation.', 'Metadata retrieval', 'Most time is waiting on external I/O.', 'Both based on elapsed time alone', 'Elapsed and CPU costs can differ.'],
            ['What can asynchronous metadata retrieval improve?', 'It can overlap waiting for separate calls under a concurrency bound', 'The worker can make use of periods that would otherwise be idle.', 'It guarantees no provider throttling at any load', 'External limits still apply.', 'It changes the provider’s network speed', 'It changes local scheduling, not link latency.'],
            ['Why does wrapping a thumbnail calculation in a promise not automatically speed it up?', 'The same CPU work still runs without additional CPU parallelism', 'Async control flow alone does not reduce computation.', 'Promises can never carry results', 'They are a valid result abstraction.', 'It prevents all long calculations from completing', 'The difference is where computation executes.'],
            ['Which policy prevents too many concurrent metadata requests?', 'A bounded concurrency limit and explicit behavior on saturation', 'Only a controlled number remain in flight.', 'An unbounded retry loop on every failure', 'That can grow offered load.', 'A larger response indentation setting', 'Formatting does not control concurrency.'],
        ],
        ['Map both tasks to an implementation strategy and name one bottleneck for each.', 'Use bounded parallel workers for thumbnail CPU work and concurrent nonblocking I/O for metadata, capped by provider capacity. Measure CPU contention and provider wait separately.'],
        ['How can load tests show the change is beneficial?', 'Compare throughput, useful success rate, tail latency, and resource utilization at the same offered workloads before and after. Include slow dependency conditions.'],
        label: 'Choose between overlapping I/O and parallel CPU work',
    ),
    '28-3' => $lab(
        'A generator can produce one record at a time. The consumer must keep memory bounded too. Accumulating every transformed row recreates the same growth as eagerly loading the input.',
        'Write an import in bounded batches and flush the final partial batch.',
        ['Run ten input rows and observe the current storage call size.', 'Flush and clear a three-item batch during iteration.', 'Verify order and make sure the final one-row batch still writes.'],
        'Starter writes ten rows in one batch. Fixed writes batches of 3, 3, 3, and 1.',
        'Clear the buffer only after handing its content to the writer, and flush any remainder after iteration.',
        <<<'PHP'
function inputRows(int $count): iterable
{
    for ($i = 1; $i <= $count; $i++) { yield $i; }
}
function importRows(iterable $rows, callable $write): void
{
    $batch = [];
    foreach ($rows as $row) {
        $batch[] = $row;
    }
    if ($batch !== []) { $write($batch); }
}
$batches = [];
importRows(inputRows(10), function (array $rows) use (&$batches): void { $batches[] = $rows; });
$emptyBatches = [];
importRows(inputRows(0), function (array $rows) use (&$emptyBatches): void { $emptyBatches[] = $rows; });
echo json_encode(array_map('count', $batches)), PHP_EOL;
PHP,
        '$batch[] = $row;',
        <<<'PHP'
$batch[] = $row;
        if (count($batch) === 3) {
            $write($batch);
            $batch = [];
        }
PHP,
        ['Batches stay within three items' => 'array_map("count", $batches) === [3, 3, 3, 1]', 'Every row remains in order' => 'array_merge(...$batches) === range(1, 10)', 'Final partial batch is written' => '$batches[array_key_last($batches)] === [10]', 'Empty stream triggers no writes' => '$emptyBatches === []'],
        ['PHP generators' => 'https://www.php.net/manual/en/language.generators.overview.php'] + $containers,
        'An import reads one line at a time but appends every normalized record to a single array before saving. It exceeds the worker memory limit on large files.',
        [
            ['What defeats bounded memory in this design?', 'The consumer retains a normalized copy of every record', 'Streaming input does not bound a growing output buffer.', 'The file is read one line at a time', 'Incremental reads avoid holding all source rows.', 'The filenames are stored as strings', 'That is not the shown growth mechanism.'],
            ['What repair keeps storage batches useful?', 'Write bounded chunks and release each chunk after an accepted write', 'The program holds only the current chunk for output.', 'Keep a duplicate copy of each batch for the whole run', 'Retained results grow with the data.', 'Replace every write with one giant transaction array', 'The client still retains the full import in memory.'],
            ['Which case catches a forgotten final flush?', 'A file with a record count that is not divisible by batch size', 'A residual partial batch must be written.', 'Only an exact multiple of batch size', 'There is no residual buffer.', 'Only a file containing no data rows', 'The correct result is no insert.'],
            ['Which separate guarantee is needed if a batch can fail after a prior batch commits?', 'Define resume or rollback behavior and prevent duplicate persisted effects', 'Bounded memory does not establish transaction or retry semantics.', 'Double the batch size without considering failures', 'Size does not define recovery.', 'Default to reporting success on every exception', 'That misstates the import result.'],
        ],
        ['Design the read-transform-write path with bounded buffers.', 'Yield records, normalize each, write at a fixed or measured chunk limit, and clear successful batches. Flush the final partial chunk and define the failed-batch recovery policy.'],
        ['How do you verify both scaling and result correctness?', 'Measure peak memory for progressively larger files and assert fixed chunk bounds, exact output counts and identities, and correct final chunk handling.'],
    ),
    '28-4' => $review(
        'A mutex grants exclusive access to a critical section. A semaphore allows up to a fixed number of operations concurrently. A cancelled operation releases only a permit it actually acquired, and every successful acquisition needs one release.',
        'Repair cancellation accounting in a bounded conversion worker pool.',
        "Provider permits 3 conversions at once.\nA acquires a permit, then cancels while processing.\nB cancels before acquiring.\nCurrent cleanup releases one permit for both A and B.\nA separate result append requires exclusive access to a shared in-memory list.",
        ['Track which acquisitions occurred and which releases are valid.', 'Choose a semaphore for capacity and a mutex for the independent list update.', 'Design tests for errors and cancellation before and after acquisition.'],
        'A releases one acquired permit after cleanup. B releases none. Admission never allows more than three active operations.',
        'Cleanup needs to know whether acquisition succeeded before trying to release.',
        'Enclose the lifetime of each acquired permit in guaranteed cleanup, respect cancellation during wait and work, and synchronize the separate shared-state mutation with a primitive suited to its scope.',
        ['Cancel a waiter and verify the permit count remains unchanged.', 'Cancel a running job and verify its permit is released once.', 'Ramp five jobs and assert peak concurrency and correct list contents.'],
        ['PHP synchronization semaphore' => 'https://www.php.net/manual/en/class.syncsemaphore.php'] + $overload,
        'An integration allows at most two simultaneous calls. A waiting task is cancelled and cleanup increments the permit count as though it had acquired. Three active calls are later observed.',
        [
            ['What invariant did cleanup violate?', 'It released a permit that the task never acquired', 'Releasing adds available capacity without reducing actual active work.', 'Cancellation should always call the provider', 'A cancelled waiter has no reason to make a call.', 'The task was queued once', 'Queue admission and acquired permit ownership differ.'],
            ['Which primitive expresses at most two active calls?', 'A semaphore with two permits', 'Two successful acquisitions can coexist.', 'An exclusive mutex held around every entire call', 'It would allow only one active call.', 'A queue with no admission check', 'Queue existence alone does not cap parallel starts.'],
            ['Which primitive fits one mutation of a shared result list?', 'A mutex scoped to that list’s critical section', 'Mutations need exclusive access.', 'A semaphore with ten permits', 'Many writers could still enter together.', 'The cancellation flag without synchronization', 'A cancellation flag does not protect a shared list.'],
            ['Which test detects a double release after a failure path?', 'Force an error after acquisition, then admit competing tasks and assert the original maximum', 'Any inflated capacity becomes visible in the next batch.', 'Run only one successful call', 'It never exercises failure cleanup or competition.', 'Assert the failure message is shorter than the success message', 'Message length is irrelevant to permit counting.'],
        ],
        ['Describe the ownership rule for waiting, acquired, and transferred work.', 'A successful acquisition creates responsibility to release once when the protected activity ends. A cancelled waiter owns nothing. If ownership is transferred, record the transfer so only the new owner releases.'],
        ['Outline a two-path cancellation regression.', 'Cancel one task while it waits and one while it holds a permit. Verify expected results, no leaked or extra permits, and that subsequent workload still observes the concurrency cap.'],
        label: 'Account for permits across cancellation',
    ),
];
