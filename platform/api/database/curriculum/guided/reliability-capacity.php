<?php

$lab = require __DIR__.'/support/design-lab.php';
$review = require __DIR__.'/support/artifact-exercise.php';
$slo = ['Google SRE Workbook implementing SLOs' => 'https://sre.google/workbook/implementing-slos/'];
$load = ['Google SRE addressing cascading failures' => 'https://sre.google/sre-book/addressing-cascading-failures/'];

return [
    '33-0' => $review(
        'A service-level indicator measures a user-relevant outcome. An objective specifies the target and measurement window. Define good and eligible events so fast errors, partial results, and synthetic traffic have deliberate treatment.',
        'Write an SLO for checkout confirmation using order results and elapsed time.',
        "Monthly data: 200,000 eligible real checkout attempts.\n198,800 completed with the correct order confirmation within 2 seconds.\nThe remaining eligible attempts were slow, errors, or wrong results.\nTarget proposed: 99.5% good events over 30 days.",
        ['State the SLI and calculate the measured ratio.', 'Calculate the allowed number of bad events for the stated population.', 'Decide whether the result consumes more than the whole error budget.'],
        '99.4% good means 1,200 bad. At 99.5%, the budget is 1,000 bad events, so this population exceeds it by 200.',
        'Use the same eligible denominator for the observed ratio and the budget.',
        'Measure complete correct results within the promised time at the user boundary. Document eligibility and use the rolling window consistently. Report bad event counts, budget consumption, and the causes of misses.',
        ['Check that timeouts and wrong results remain in the denominator.', 'Compare from known fixture totals with the dashboard calculation.', 'Verify cohort breakouts reveal users with worse results.'],
        $slo,
        'A completed shipment lookup counts as good only if it returns the correct result in 300 ms. A window contains 50,000 eligible requests and 49,920 good ones. Target is 99.9%.',
        [
            ['How many bad events are allowed at this volume?', '50', '0.1% of 50,000 equals 50.', '80', 'That is the observed bad count.', '500', 'That corresponds to a 1% budget.'],
            ['By how many events did the service exceed the budget?', '30', '80 bad minus 50 allowed is 30.', '50', 'That is the allowed count, not the excess.', '80', 'That ignores the allowance.'],
            ['Should an incorrect result returned in 60 ms count as good?', 'No, correctness and timing must both pass', 'A fast wrong result fails the user outcome.', 'Yes because the latency goal passed', 'The contract also requires the correct result.', 'Exclude it automatically from all measurements', 'It is an eligible failure under the stated policy.'],
            ['Which window definition must be fixed to interpret compliance?', 'The period and treatment of eligible attempts across that period', 'The target only has meaning for a defined measurement interval and population.', 'The chart line width only', 'Display style does not define the window.', 'The hardware vendor only', 'The vendor does not determine eligibility.'],
        ],
        ['Write an SLI and SLO statement for shipment lookup.', 'Count eligible real lookup attempts and those returning correct data within 300 ms. Target at least 99.9% good over the agreed rolling window, with explicit eligibility and exclusions.'],
        ['How would you validate the instrumentation before trusting the dashboard?', 'Inject known successes, slow results, errors, and wrong-result fixtures. Compare the exact expected counts with recorded metrics and ensure labels do not obscure affected cohorts.'],
        label: 'Compute and interpret an SLO error budget',
    ),
    '33-1' => $review(
        'Little’s Law relates long-run averages at a stable system boundary: average items in the system equals throughput times average time in the system. Use consistent units and the same population for all three values.',
        'Estimate in-flight work and identify when a growing backlog invalidates the quick estimate.',
        "At steady load, 120 requests complete per second.\nMean elapsed time from entry to exit: 250 ms.\nNext interval: arrivals rise to 180/s but completions stay around 120/s, and backlog grows throughout.",
        ['Convert 250 ms to seconds and estimate the stable in-flight mean.', 'Explain why the growing phase cannot be treated as the same steady-state sample.', 'State what you would measure separately for a queue-only estimate.'],
        'The stable system averages about 30 requests in flight. The accumulating phase needs a separate backlog analysis.',
        'Use mean time and check the system boundary before multiplying.',
        'Apply the relationship to a representative stable interval using consistent rates and times. During growth, measure arrivals, completions, and backlog trend explicitly. Use wait time for a queue-only boundary.',
        ['Count average active and queued requests for the same system boundary.', 'Compute arrival and completion rates over a suitable window.', 'Compare measured average in-flight work with the estimate, and examine instability separately.'],
        ['John D. C. Little’s original proof' => 'https://bpb-us-e1.wpmucdn.com/sites.mit.edu/dist/9/2055/files/2020/05/ContentServer.pdf'] + $load,
        'A booking API completes 80 requests per second in a settled interval. Mean end-to-end elapsed time is 0.4 seconds and p95 is 1.1 seconds.',
        [
            ['What is the estimated mean number in the system?', '32', '80 per second times 0.4 seconds gives 32 in-flight requests.', '88', 'That incorrectly substitutes p95 for the mean.', '0.005', 'That divides elapsed time by throughput and yields the wrong units.'],
            ['If measuring only the waiting line, what time metric should be used?', 'Mean time spent waiting in that line', 'The time boundary must match the counted items.', 'Total time including all request work', 'That belongs to a larger system boundary.', 'The longest completed request in the month', 'Little’s Law uses the corresponding long-run mean.'],
            ['What signals instability in a measurement interval?', 'Arrivals exceed completions and backlog grows persistently', 'The interval is accumulating work rather than closely matching steady conditions.', 'Rates and queue size fluctuate narrowly around their usual values', 'That may still be representative of stable operation.', 'The request name includes the word booking', 'Naming is irrelevant to stationarity.'],
            ['How should the estimate be used for sizing worker concurrency?', 'As one planning estimate, then validate with measured variance and tail latency', 'Mean concurrency does not directly describe bursts or p95 time.', 'Treat 32 as a guaranteed maximum', 'It is an average, not a bound.', 'Treat 88 as a required fixed worker count', 'A tail percentile times mean throughput is not that conclusion.'],
        ],
        ['Derive the estimate and state the assumptions.', 'Multiply consistent steady throughput by mean elapsed time at the same boundary. Confirm that the observed window does not contain growing backlog and that the same eligible events are counted.'],
        ['Which extra observations would you gather for a burst?', 'Measure arrivals, departures, maximum and oldest backlog, and recovery time. Compare the transient with the stable period instead of assuming one average explains both.'],
        label: 'Estimate concurrency at a consistent boundary',
    ),
    '33-2' => $lab(
        'Retries at several layers multiply their maximum attempts. If each of three layers can make three tries, one call can become 27 leaf attempts. Choose a retry owner and cap timing and total work.',
        'Stop an upstream retry wrapper from multiplying the leaf retry budget.',
        ['Run the deterministic failure model across gateway, service, and client layers.', 'Leave retry ownership with the downstream client in this model by making upstream layers forward once.', 'Verify the leaf retry count on full failure and on an early success.'],
        'Starter allows 27 leaf attempts during an outage. Fixed limits them to 3.',
        'The `attempt` helper may call its input multiple times. Count nested uses.',
        <<<'PHP'
function attempt(int $limit, callable $call): bool
{
    for ($i = 0; $i < $limit; $i++) {
        if ($call()) { return true; }
    }
    return false;
}
function request(callable $leaf): bool
{
    return attempt(3, fn () => attempt(3, fn () => attempt(3, $leaf)));
}
$failureCalls = 0;
$failed = request(function () use (&$failureCalls) { $failureCalls++; return false; });
$successCalls = 0;
$succeeded = request(function () use (&$successCalls) { return ++$successCalls === 2; });
echo json_encode([$failed, $failureCalls, $succeeded, $successCalls]), PHP_EOL;
PHP,
        'return attempt(3, fn () => attempt(3, fn () => attempt(3, $leaf)));',
        'return attempt(3, $leaf);',
        ['Outage makes at most three calls' => '$failureCalls === 3', 'Outage outcome remains failure' => '$failed === false', 'Successful retry stops early' => '$succeeded && $successCalls === 2', 'Immediate success calls once' => '(function () { $calls = 0; return request(function () use (&$calls) { $calls++; return true; }) && $calls === 1; })()'],
        $load + ['AWS Builders’ Library timeouts, retries and jitter' => 'https://aws.amazon.com/builders-library/timeouts-retries-and-backoff-with-jitter/'],
        'An HTTP gateway, application, and database adapter each permits a maximum of two attempts on retryable failures. Assume all downstream attempts fail.',
        [
            ['What maximum leaf-attempt count does this create?', '8', 'Each independent limit multiplies the nested work: 2×2×2.', '6', 'Adding the counts ignores nested retries.', '2', 'That would hold with a single retry owner.'],
            ['How does jitter help retry backoff?', 'It spreads retry times so clients are less likely to retry in lockstep', 'This lowers burst synchronization.', 'It makes each attempt free', 'The operation still uses resources.', 'It removes the need for a retry cap', 'Total work still needs a bound.'],
            ['Which failures should the retry owner select?', 'Only documented transient cases where repeating is safe and useful within the deadline', 'Some failures are permanent or could duplicate effects.', 'Every 4xx and 5xx without exception', 'Failure types differ in recoverability and safety.', 'Only successes', 'A success should usually stop retrying.'],
            ['What shows retries are worsening an incident?', 'Leaf request volume rises while useful successes fall and overload grows', 'Extra attempts add load without restoring good outcomes.', 'The request URL is unchanged', 'URL stability is expected across attempts.', 'The first attempt uses the original timeout setting', 'That alone does not establish amplification.'],
        ],
        ['Design a bounded retry policy for the three layers.', 'Choose the layer with enough operation context, then limit its attempts and total elapsed budget. Back off with jitter, retry only eligible outcomes, and ensure write idempotency or reconciliation.'],
        ['Which outage test proves retry work is bounded?', 'Force the leaf to fail and record total attempts and elapsed budget at all layers. Verify the maximum, then test a recovered early attempt and permanent failure.'],
    ),
    '33-3' => $review(
        'Average load hides bursts, and average latency hides slow users. A meaningful load test describes offered traffic, completion, error rate, percentiles, resource saturation, and queue recovery. An open-arrival model can expose overload that waiting clients otherwise mask.',
        'Review two load runs where the faster mean hides worse tail behavior.',
        "Run A steady: 300 offered requests/s, mean 170 ms, p99 470 ms, errors 0.2%.\nRun B burst: 600 offered requests/s for 90 s, mean 160 ms, p99 3.1 s, errors 9%, and backlog clears in 140 s.\nGoal: correct results for at least 99% of eligible requests, p99 below 1 s.",
        ['Identify which results determine whether the burst meets acceptance.', 'Explain why a low mean can coexist with slow and failed users.', 'Add a recovery observation and a test that preserves the intended offered arrival rate.'],
        'The burst fails both tail and error goals despite its lower mean. Recovery duration should be reported alongside the burst.',
        'Fast failures can reduce mean response time without providing any successful service.',
        'Model realistic arrivals and request mixes and report percentiles, correctness, dropped or timed-out work, saturation, and post-burst recovery. Define thresholds for both steady and transient behavior.',
        ['Record offered and actually completed requests and their outcomes.', 'Check that request arrival does not unintentionally slow when server latency rises.', 'Measure time to drain and restore normal service after the burst.'],
        $load + ['Grafana k6 open and closed workload models' => 'https://grafana.com/docs/k6/latest/using-k6/scenarios/concepts/open-vs-closed/'],
        'A throughput trial reports 400 attempted requests/s, an average latency below target, p99 at four seconds, and 7% failures. Another trial uses a closed set of clients that send one operation only after the previous response.',
        [
            ['Which report matters if the requirement is p99 below one second?', 'The p99 of four seconds fails the target', 'A low mean cannot override the specified tail measure.', 'The mean proves the p99 is acceptable', 'They describe different parts of the distribution.', 'Ignore p99 unless every request fails', 'Tail outcomes matter to the stated objective.'],
            ['What behavior of the closed client model can conceal overload?', 'Offered arrivals can drop automatically as responses slow', 'Waiting clients send fewer subsequent requests.', 'It always imposes a fixed arrival rate', 'That is an open-arrival characteristic.', 'It cannot record a single timing value', 'It can record timings but models different demand.'],
            ['Which signal shows recovery after a burst?', 'Backlog and oldest-job age return to baseline under normal arrivals', 'This measures whether queued excess work cleared.', 'The load test stopped producing log lines', 'That does not show the app is healthy.', 'The test title no longer says burst', 'Naming is not evidence.'],
            ['What should be included in correctness reporting?', 'Actual good responses and rejected, incorrect, or timed-out attempts', 'Both successful throughput and failed demand matter.', 'Only completed 2xx responses', 'This can hide errors and dropped work.', 'Only all scheduled request timestamps', 'They do not establish outcomes.'],
        ],
        ['Design a staged load test for the stated service.', 'Use representative traffic at steady, peak, and recovery phases. Control arrival model, compare offered and completed rates, and collect correctness, latency distributions, resource usage, and backlog age.'],
        ['Explain how low mean latency can coexist with widespread failure.', 'Rapid errors or many fast requests can dominate a mean while a subset times out or experiences a high tail. Report both correctness and percentile criteria with a consistent denominator.'],
        label: 'Read latency tails, errors, and overload recovery',
    ),
    '33-4' => $review(
        'A bulkhead isolates resources so one class of work cannot consume every worker or connection. Graceful degradation preserves the critical operation by limiting an optional feature and communicating what was omitted.',
        'Protect checkout when a recommendation service becomes slow.',
        "Checkout and recommendations share a 40-slot thread pool.\nRecommendation times out slowly and occupies all slots under peak traffic.\nCheckout can proceed without recommendations.\nOrder persistence remains required.",
        ['Identify critical and optional flows.', 'Design separate bounded resources and a fallback for unavailable recommendations.', 'Specify what outcome counts as successful checkout during the outage.'],
        'Checkout keeps capacity for required work. Recommendation failures omit optional content under a clear fallback. Order persistence still has to succeed.',
        'Preserve the critical outcome while limiting optional work close to the constrained resource.',
        'Separate or reserve critical concurrency, apply timeouts and bounded admission to optional work, and return a clear degraded result where permitted. Monitor both critical success and optional degradation.',
        ['Make recommendations hang and send concurrent checkout traffic.', 'Verify checkout retains capacity and recommendations degrade within budget.', 'Restore the dependency and check recovery without a secondary surge.'],
        $load + ['Microsoft Azure bulkhead pattern' => 'https://learn.microsoft.com/en-us/azure/architecture/patterns/bulkhead'],
        'A booking service calls an optional similarity service for suggestions. A required reservation call shares its connection pool. The suggestion service slows down enough to consume the pool.',
        [
            ['Which change isolates the required call?', 'Separate bounded resource allocations for reservation and suggestion traffic', 'Optional work can no longer take all required capacity.', 'Make every optional call wait forever', 'That holds resources longer during failure.', 'Mark suggestions as required for booking', 'That worsens user impact and violates the stated design.'],
            ['What should happen when the optional budget is exhausted?', 'Omit or serve a documented fallback for suggestions', 'Reservation can still meet its contract.', 'Pretend the reservation is confirmed before receiving it', 'Reservation remains required.', 'Block all new bookings until suggestions recover', 'The system can preserve the critical path.'],
            ['What is a useful limit of bulkheads?', 'They protect shared capacity only at the boundaries actually isolated', 'Another shared dependency can still become a bottleneck.', 'They guarantee every downstream service remains healthy', 'Isolation reduces spread but does not repair external failures.', 'They remove the need to measure traffic', 'Resources still need sizing.'],
            ['Which drill exercises overload confinement?', 'Stall optional calls under realistic traffic and measure required success and latency', 'The result shows whether saturation reaches the critical path.', 'Check that optional calls succeed when no traffic exists', 'The contention mechanism is absent.', 'Rename the pool and inspect the new name', 'The name does not show separate capacity.'],
        ],
        ['Design bulkheads and a fallback for the booking feature.', 'Reserve or separate connection capacity, cap concurrent optional work, and apply a short timeout with a defined fallback. Verify the mutation still uses its required reservation path.'],
        ['How should recovery be verified after the dependency returns?', 'Confirm normal optional success gradually recovers without exhausting required capacity. Observe both pool metrics and user outcomes throughout the transition.'],
        label: 'Contain optional-service failure without losing critical work',
    ),
];
