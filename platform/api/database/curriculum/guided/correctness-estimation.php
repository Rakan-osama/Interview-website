<?php

$lab = require __DIR__.'/support/design-lab.php';
$review = require __DIR__.'/support/artifact-exercise.php';
$algorithms = ['MIT algorithms and correctness' => 'https://ocw.mit.edu/courses/6-006-introduction-to-algorithms-fall-2011/'];
$slo = ['Google SRE service level objectives' => 'https://sre.google/sre-book/service-level-objectives/'];

return [
    '27-0' => $lab(
        'A loop proof needs an invariant, a decreasing measure, and an exit argument. In lower-bound search, values strictly left of `low` are too small, while actual indices at or beyond `high` already qualify. Setting `high = mid` preserves a qualifying candidate.',
        'Repair a binary search that throws away its earliest qualifying midpoint.',
        ['Inspect the failing result when the midpoint is the first qualifying value.', 'Retain the midpoint as the upper boundary.', 'Compare the repair with a simple linear oracle across small sorted lists and targets.'],
        'The starter skips the first qualifying index. The repair agrees with the independent scan and returns the length for an absent upper result.',
        'A qualifying midpoint may itself be the answer even after the search interval narrows.',
        <<<'PHP'
function lower(array $values, int $target): int
{
    $low = 0;
    $high = count($values);
    while ($low < $high) {
        $mid = $low + intdiv($high - $low, 2);
        if ($values[$mid] < $target) {
            $low = $mid + 1;
        } else {
            $high = $mid - 1;
        }
    }
    return $low;
}
$agrees = true;
foreach ([[], [1], [1, 3, 3, 7], [2, 4, 5, 8, 8]] as $values) {
    for ($target = 0; $target <= 9; $target++) {
        $expected = 0;
        while ($expected < count($values) && $values[$expected] < $target) { $expected++; }
        $agrees = $agrees && lower($values, $target) === $expected;
    }
}
echo lower([1, 3, 7], 3), PHP_EOL;
PHP,
        '$high = $mid - 1;',
        '$high = $mid;',
        ['Qualifying midpoint is retained' => 'lower([1, 3, 7], 3) === 1', 'Duplicated target gives earliest index' => 'lower([1, 4, 4, 9], 4) === 1', 'Upper sentinel works' => 'lower([3, 4], 9) === 2', 'Independent scan agrees over all fixtures' => '$agrees'],
        $algorithms,
        'A binary search over sorted scores uses bounds low and high, initially 0 and length. It must return the first score at least the target.',
        [
            ['What is known below low?', 'All those entries are strictly below target', 'They were proved unable to satisfy the predicate.', 'All those entries are at least target', 'Qualifying entries belong on the other side.', 'Nothing, because sorting is irrelevant', 'Sorted order validates the discarded range.'],
            ['Why does high = mid preserve correctness if the midpoint qualifies?', 'The midpoint remains an upper boundary that can still be the answer', 'Any first qualifying index must be no greater than mid.', 'The midpoint must be greater than the first match by one', 'It may itself be the first match.', 'The midpoint now becomes strictly below the target', 'A bound update does not change values.'],
            ['What proves termination?', 'The nonnegative width high−low strictly decreases each loop iteration', 'Both updates shrink the remaining uncertainty.', 'The midpoint is always one', 'Its value varies.', 'The input has no duplicates', 'The loop can terminate with duplicates.'],
            ['Does matching a small set of examples prove correctness for every valid input?', 'Examples test implementations; the invariant argument covers the stated input domain', 'Both kinds of evidence answer different questions.', 'Yes, any ten examples prove the general property', 'Uncovered cases may still fail.', 'No test has any value once the algorithm is understood', 'Tests also catch coding and boundary mistakes.'],
        ],
        ['Write the initialization, maintenance, and exit arguments.', 'Initially no values below low or at or above the sentinel are in the classified ranges. Each comparison safely extends a classified side. When low equals high it separates all smaller entries from qualifying entries.'],
        ['What fixture demonstrates why high = mid−1 is wrong here?', 'Use [1,3,7] with target 3. Midpoint 1 qualifies and can be first, so excluding it and all higher indices loses the answer.'],
    ),
    '27-1' => $review(
        'Uniqueness applies to an identity rule. A reference can be globally unique, scoped to an account, or treated differently by state. Encode the agreed identity at the storage boundary where concurrent writes can be checked consistently.',
        'Specify the identity key for invoice numbers that may recur across organizations.',
        "Organization 4 invoices: INV-10, INV-11.\nOrganization 9 may also issue INV-10.\nDuplicate INV-10 in organization 4 must be rejected.\nBoth web and imports can create invoices concurrently.",
        ['Write the tuple that uniquely identifies an invoice under the business rule.', 'Use a storage constraint rather than a read-then-insert check alone.', 'Decide and document whether whitespace and case are significant.'],
        'A composite identity allows the same number in different organizations and forbids two matching identities in one organization.',
        'List records that look similar but the business considers distinct.',
        'Specify the normalization policy and use a required organization-and-number storage uniqueness rule. Keep caller-facing validation for feedback and handle constraint failures predictably.',
        ['Create the same number in two organizations.', 'Submit two concurrent inserts for the same organization and number.', 'Verify case or whitespace behavior according to the agreed rule.'],
        ['PostgreSQL unique constraints' => 'https://www.postgresql.org/docs/current/ddl-constraints.html#DDL-CONSTRAINTS-UNIQUE-CONSTRAINTS'],
        'A ticket key is unique within a workspace. `PROJ-7` is permitted once in each workspace, and imported strings are normalized according to a fixed policy.',
        [
            ['What database uniqueness expresses this rule?', 'Unique on workspace ID and normalized ticket key', 'Both dimensions identify the item.', 'Unique on normalized ticket key alone', 'It would reject legitimate matches across workspaces.', 'Unique on workspace ID alone', 'A workspace can hold many tickets.'],
            ['What bug can an application precheck miss?', 'Two workers observe no existing record and both then insert', 'The read and mutation can race.', 'The user chooses a longer title', 'Title is not part of this identity rule.', 'The database name is upper case', 'Naming does not establish the race.'],
            ['Why describe normalization explicitly?', 'It determines which input forms are considered the same identity', 'Different policies can merge or separate variants.', 'Normalization only changes interface colors', 'It changes the key data used in comparison.', 'The database should infer business intent from examples alone', 'Explicit rules are needed.'],
            ['Which two tests together demonstrate scope and uniqueness?', 'Allow the same key in two workspaces; reject a repeated normalized key within one', 'Their outcomes prove the rule is neither too broad nor too narrow.', 'Use only different keys in one workspace', 'That never attempts a collision.', 'Try only the same key once', 'One write does not exercise uniqueness.'],
        ],
        ['Write the ticket identity invariant and enforce it across entry points.', 'A workspace may have at most one ticket per normalized key. Apply one normalization rule to inputs, enforce composite uniqueness in storage, and handle rejections in each client workflow.'],
        ['Which concurrent test verifies the rule directly?', 'Use two independent writers with the same workspace and key. Wait for both results and verify exactly one committed row.'],
        label: 'Model scoped identity as a set key',
    ),
    '27-2' => $review(
        'Capacity estimates become easier to check when units are written down. Multiply rate by bytes per event to get throughput. Multiply by retention duration to estimate stored bytes, then account for overhead and the busiest operating conditions.',
        'Estimate raw event storage and peak ingest for a seven-day retention policy.',
        "Average: 250 events/second.\nPeak: 1,000 events/second.\nPayload: 400 decimal bytes per event.\nRetention: 7 days, 86,400 seconds each.\nIgnore compression and overhead in the first calculation.",
        ['Multiply average and peak rates by payload size.', 'Use average throughput for rough seven-day retention.', 'Call out replication, indexes, payload variance, and headroom as separate assumptions.'],
        'Average is 100,000 bytes/second, peak is 400,000 bytes/second, and raw seven-day storage is 60.48 GB in decimal units.',
        'Track seconds and bytes explicitly and separate a rate from a stored quantity.',
        'Model the average for retention and peaks for throughput, then include measured headroom, actual compression, replication, and synchronization costs. Verify the estimate against production-like samples.',
        ['Check unit conversion from events per second to bytes per day.', 'Compare peak ingestion with measured sustained capacity.', 'Use representative samples to estimate actual storage overhead.'],
        ['Google SRE handling overload' => 'https://sre.google/sre-book/handling-overload/'],
        'A service writes 100 events/second on average. Each event is 500 decimal bytes. Keep 24 hours of data before considering metadata and replication.',
        [
            ['What is the average raw throughput?', '50,000 bytes/second', 'Multiply event rate by bytes per event.', '5,000 bytes/second', 'That is low by a factor of ten.', '43.2 GB/second', 'This mixes storage and throughput.'],
            ['What is one day of raw storage?', '4.32 GB', '50,000 times 86,400 gives 4.32 billion bytes.', '50,000 GB', 'This treats a throughput count as stored size.', '0.05 GB', 'That ignores most of the retention duration.'],
            ['How should the estimate use a 10× peak that lasts for short bursts?', 'Size ingest paths and buffering against measured burst duration and throughput', 'Surviving a burst depends on service capacity and queue recovery.', 'Multiply the full day of raw storage by 10 without an arrival profile', 'That assumes peak for the entire day.', 'Ignore peak because daily average is known', 'Average may hide time-local overload.'],
            ['What data would refine an initial storage estimate?', 'Actual encoded event sizes, retention, and measured storage overhead', 'These determine the stored bytes rather than just payload bytes.', 'Number of test methods only', 'It does not affect storage.', 'Node package download rank', 'It has no relevance to this measurement.'],
        ],
        ['Derive throughput and retention estimates with units.', 'Multiply events per second by bytes per event, then by retention seconds for raw bytes. Evaluate replication, overhead, compression, and headroom separately.'],
        ['Propose a load test to check the burst assumption.', 'Use a measured peak rate and expected duration on a representative environment. Record backlog growth, oldest event age, and time to clear the queue after the burst.'],
        label: 'Estimate capacity with explicit units',
    ),
    '27-3' => $review(
        'A probability or percentile describes observed or modeled frequency. It permits exceptions. A guarantee states behavior that must hold under an explicit scope, such as preventing duplicate committed reservations even when submissions overlap.',
        'Separate two release statements that use fundamentally different evidence.',
        "Availability: at least 99.9% of eligible requests in a month succeed.\nCorrectness: one confirmed reservation per seat under concurrent requests.\nObserved: a test had no duplicates in 10,000 sample requests.",
        ['Explain what exceptions the monthly objective allows.', 'Decide whether passing 10,000 examples alone establishes the uniqueness guarantee.', 'Choose evidence for both the rate target and the invariant.'],
        'The rate is assessed over eligible observations. The invariant needs a mechanism that enforces it within scope plus tests for risky interleavings.',
        'State what a successful sample establishes and what the storage mechanism must enforce.',
        'Use a clearly defined denominator for the reliability target. Encode required uniqueness with an atomic transition or database constraint and verify concurrent attempts cannot both commit.',
        ['Calculate compliance from all eligible events.', 'Run a forced collision against the real storage or allocation boundary.', 'Inspect successful and rejected effects, rather than only request status.'],
        $slo + ['PostgreSQL constraint semantics' => 'https://www.postgresql.org/docs/current/ddl-constraints.html'],
        'A service allows 0.1% late deliveries in a measurement window. It also requires every committed payment reference to be unique within its merchant.',
        [
            ['Which statement is a rate objective?', 'At most 0.1% of eligible deliveries may be late', 'The metric permits a defined fraction that misses the threshold.', 'A committed reference is unique within its merchant', 'That describes an invariant, not a fraction.', 'The same reference can be allowed for different merchants', 'That defines scope, not a measured rate.'],
            ['Does a run of 100,000 requests without duplicates alone establish uniqueness?', 'No, it supports confidence but does not cover all possible write interleavings', 'The mechanism must enforce the guarantee at the authoritative boundary.', 'Yes, that is enough to prove any input domain', 'Finite sampling is not universal evidence.', 'Yes, if average latency was low', 'Latency does not prove uniqueness.'],
            ['Which action provides stronger identity enforcement?', 'Use a unique storage constraint on merchant and reference', 'All relevant writes reach the same check.', 'Increase the sample size only', 'Larger samples are still observations.', 'Log the reference after a successful write', 'Logging does not constrain concurrent commits.'],
            ['What evidence is specific to the latency-rate objective?', 'Eligible totals and late counts over the defined interval', 'These let the team calculate the specified fraction.', 'A uniqueness exception in one payment', 'That tests a different property.', 'The count of test files', 'Suite size does not measure deliveries.'],
        ],
        ['Explain the distinction using the two release criteria.', 'Use measured late-delivery frequency for the operational target. Enforce the merchant-scoped reference rule on every relevant built-in storage write and reason about concurrency there.'],
        ['What test exposes uniqueness failures a random sample could miss?', 'Synchronize two independent writes with the same merchant and reference. Verify one commits and one is handled as a conflict.'],
        label: 'Compare an error budget and an invariant',
    ),
    '27-4' => $review(
        'An optimization must preserve the stated result. Establish an independent behavioral oracle first, especially for cases that a changed algorithm handles differently. Then measure cost against the preserved behavior.',
        'Review a faster invoice filter that changes which duplicate reference is returned.',
        "Original contract returns the first row for each reference in source order.\nCandidate builds a map using unconditional assignment and returns map values.\nInput: A:original, B:next, A:duplicate.\nBenchmark: candidate is five times faster on unique references.",
        ['Write the required and candidate outputs for the duplicate input.', 'Add a regression oracle for payload identity and order.', 'Adjust the optimized structure before comparing performance on representative workloads.'],
        'The candidate violates the first-row contract. A first-write map can preserve semantics while keeping the faster membership path.',
        'Equal counts and key order can still conceal changed payloads.',
        'Use first-write semantics, verify against independently computed cases and a simple reference implementation, then benchmark representative unique and duplicate distributions.',
        ['Check exact objects and source order for repeated references.', 'Compare with a simple independent reference over generated inputs.', 'Measure time and memory only for candidates meeting the contract.'],
        $algorithms,
        'A report exporter replaces a scan with a cache of account balances. Benchmarks use accounts with no recent changes. In reality the contract requires the current balance after every committed update.',
        [
            ['What must the team establish before accepting faster reads?', 'The cache returns the current committed value under the intended consistency policy', 'Timing gains cannot change which value the feature promises.', 'Only the median response time improves', 'A faster stale result can still fail.', 'The cache implementation has fewer functions', 'Code size does not prove semantic equivalence.'],
            ['Which workload is missing from the benchmark?', 'Reads immediately following committed balance updates', 'It exercises the promise most at risk.', 'Repeated reads of accounts known never to change', 'That workload already favors stable cached results.', 'Requests to unrelated controllers', 'They do not exercise this cache.'],
            ['What should be the source for expected results?', 'A known committed balance or an independent direct-read reference', 'It verifies underlying business truth.', 'A second call to the same cached read path', 'Both reads can repeat the same stale result.', 'The largest balance in the fixture', 'That does not identify the intended record.'],
            ['When is it useful to compare multiple workload distributions?', 'After confirming correctness, to estimate benefits with realistic hit and write patterns', 'The trade-off can vary with the data distribution.', 'Only after deciding the cache must win', 'The measurement should inform the decision.', 'Never, because input mix has no effect on caches', 'Hit rate and invalidations depend on workload.'],
        ],
        ['Write the required behavioral oracle before benchmarking.', 'Use a known initial row, commit a new balance, and require the next read to reflect that value under the stated contract. Check unaffected and denied cases as applicable.'],
        ['What should be measured once the candidate passes?', 'Run the same read/write patterns against both versions and compare relevant latency, database work, and memory. Keep correctness assertions active.'],
        label: 'Protect the contract before tuning performance',
    ),
];
