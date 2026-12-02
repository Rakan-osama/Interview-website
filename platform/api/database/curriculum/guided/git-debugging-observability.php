<?php

$lab = require __DIR__.'/support/design-lab.php';
$review = require __DIR__.'/support/artifact-exercise.php';
$signals = ['OpenTelemetry signals' => 'https://opentelemetry.io/docs/concepts/signals/'];
$incident = ['Google SRE Workbook incident response' => 'https://sre.google/workbook/incident-response/'];
$undo = ['Git revert manual' => 'https://git-scm.com/docs/git-revert', 'Git reset manual' => 'https://git-scm.com/docs/git-reset'];

return [
    '22-0' => $review(
        'A 500 is a symptom, not a cause. Use a request ID to connect a user-visible error to the relevant server event. Find the smallest deterministic example that distinguishes your hypothesis and write a regression before changing code.',
        'Diagnose why checkout fails when the shipping rule is absent.',
        "12:02 request c-17 POST /checkout → 500\n12:02 c-17 pricing starts, optional shipping rule lookup returns no row\n12:02 c-17 TypeError: computeFee() expected ShippingRule, null given\n12:02 c-18 POST /checkout with a configured rule → 201\nContract: no applicable rule yields 422 and leaves the cart open.",
        ['Identify the request and the first evidence where its path diverges.', 'Build one checkout fixture with no rule and one with a valid rule.', 'Handle the missing-rule outcome before calling the calculator. Verify both response and cart state.'],
        'The absent rule gives the promised 422 with the cart open. A valid rule continues to create a checkout.',
        'Anchor the diagnosis on correlated request c-17 before interpreting other log lines.',
        'Check for the missing domain configuration at the lookup boundary and map it to the documented failure. Preserve unexpected errors as genuine failures with safe correlated diagnostics.',
        ['Reproduce missing rule in a feature test and first confirm the failing contract.', 'After the change, assert 422 and no checkout created.', 'Verify successful checkout for a configured rule.'],
        $signals + ['Laravel error handling' => 'https://laravel.com/docs/12.x/errors'],
        'An export route gives 500 for an account with no report template. The trace shows a template lookup returns null, then the renderer expects a Template. A configured account succeeds. Missing template should return 409.',
        [
            ['Which event first supports the hypothesis?', 'The failing request’s template lookup returns no result', 'It precedes the type error on the same request.', 'A separate successful export has a large response', 'It provides no evidence about the failing path.', 'An earlier deployment log shows the pipeline completed', 'That does not identify this exception.'],
            ['What is the smallest appropriate change?', 'Handle absent template according to the domain contract before rendering', 'The caller receives 409 for the known condition.', 'Catch every exception and return a successful export', 'That hides unexpected failures and produces a false result.', 'Invent a template without checking business rules', 'It changes the intended export behavior.'],
            ['How can adjacent server events be tied to the request?', 'Use a carried request or trace identifier', 'It attributes signals across the same operation.', 'Match only the timestamp rounded to the minute', 'Concurrent requests can share that timestamp.', 'Compare the letter count in each log message', 'Message size does not identify the operation.'],
            ['Which pair verifies the change?', 'Assert 409 without file creation for missing template and normal success for a valid template', 'It covers the repaired and unaffected paths.', 'Assert every request now has smaller latency', 'The defect concerns behavior rather than speed.', 'Assert the renderer class still exists', 'Its existence does not verify missing data behavior.'],
        ],
        ['State a causal hypothesis and the patch boundary.', 'A missing report template reaches a renderer that requires a valid Template. Detect the known absence before rendering, map it to 409, and retain safe diagnostics for unexpected failures.'],
        ['What will convince you the patch fixes this user outcome?', 'Reproduce it through the route with the same fixture, verify status and no stored export, and test one configured-account success.'],
        label: 'Diagnose a correlated checkout failure',
    ),
    '22-1' => $review(
        'Metrics summarize how much and how often. Logs record discrete events and useful context. Traces connect stages of one operation. Use each signal for the question it can answer and keep high-cardinality identifiers out of metric labels.',
        'Correlate a rate spike, a slow trace span, and a few detailed log events.',
        "Metric: p95 /report rises from 220 ms to 950 ms.\nSample trace t-40: template service 710 ms of a 910 ms request.\nCorrelated log: template cache miss after a version change.\nOnly five traces were sampled.",
        ['Use the metric to establish timing and scope of the change.', 'Use the individual trace and log to propose a testable explanation.', 'Choose evidence to measure whether the suspected pattern affects the wider population.'],
        'The signals support a cache-miss hypothesis for sampled requests. A population-level comparison can show whether that mechanism explains the service-wide change.',
        'Be explicit about what a single request can and cannot say about the whole request rate.',
        'Use aggregated rate and latency metrics to confirm severity, traces for per-operation attribution, and correlated logs for sampled details. Add low-cardinality outcome metrics or a controlled warm/cold comparison to assess prevalence.',
        ['Segment latency by route and service version.', 'Inspect representative traces and correlate relevant log events using safe IDs.', 'Check latency and cache miss rates after warming or rolling back in a controlled environment.'],
        $signals,
        'A queue’s processing latency rises, and two sampled traces show a storage wait. A detailed log says one request used a cold cache. You need to decide whether cold cache is widespread enough to explain the incident.',
        [
            ['Which signal establishes population-level latency over time?', 'A queue processing latency histogram', 'Aggregated distribution supports percentiles and comparisons.', 'One slow span', 'It represents one traced operation.', 'A count of lines in a developer console', 'It does not measure processing duration.'],
            ['Which signal shows where a specific job spent time?', 'Its trace and timed spans', 'The trace describes connected stages of that operation.', 'A deployment date alone', 'It gives chronology but no time attribution.', 'A total month-to-date job count', 'It omits individual operation timing.'],
            ['What graph would help verify the hypothesis at population scale?', 'Cache outcome rates and latency grouped by outcome and version', 'The comparison can establish prevalence and association.', 'One metric label for every raw job ID', 'This creates high cardinality and does not efficiently answer the population question.', 'The team’s weekly commit count', 'It does not measure cache behavior.'],
            ['What does one correlated cache-miss log establish?', 'That a particular operation recorded a cache miss', 'The log provides event detail for that operation.', 'Every observed slow request had that same cause', 'One example does not establish prevalence.', 'A cache miss always means a code defect', 'Misses can be normal under the intended cache policy.'],
        ],
        ['Build an investigation sequence for this latency jump.', 'Confirm rate, affected queues and version, sample relevant traces for time attribution, correlate safe log details, then measure the suspected cache outcome on a broader population.'],
        ['Which evidence would alter your hypothesis?', 'If cold and warm jobs show similar latency or misses are too rare to explain the observed tail, compare other storage and queue stages before attributing causality.'],
        label: 'Match telemetry to the diagnosis question',
    ),
    '22-2' => $review(
        'Git revert records a new commit that undoes a previous change while keeping the existing graph. Reset moves the current branch or index according to mode. A bad commit already on a shared branch usually calls for a reviewed revert.',
        'Select the undo method for a bad shared commit with good work after it.',
        "Shared main: A → B (bad fee) → C (valid notice change).\nColleagues have already branched from C.\nRequirement: remove B’s effect while retaining C and preserving published history.",
        ['Draw the resulting commit history after a revert of B.', 'Identify why moving main back to A would affect C and downstream branches.', 'Choose focused tests for the fee and valid notice behavior.'],
        'The result contains a new undo commit after C. The fee is corrected and the valid notice is retained.',
        'The task changes the contents introduced by B while preserving the identity and ancestry of published commits.',
        'Prepare a revert of the specific bad commit, resolve any overlap with subsequent work, run the relevant tests, and deliver it through the shared branch’s normal review workflow.',
        ['Check the new commit retains C as an ancestor.', 'Verify the fee returns to its intended value.', 'Verify the separate notice change survives undo.'],
        $undo,
        'A pushed tax change T is wrong. A documentation commit D follows it on a branch teammates have fetched. The team needs a normal patch restoring previous tax results and preserving D.',
        [
            ['Which operation fits the published history requirement?', 'Revert T in a new commit after D', 'It preserves both original commit identities and undoes the chosen effect.', 'Reset shared history to the parent of T', 'That also removes D from the branch’s reachable tip.', 'Revert D because it is the newest commit', 'D does not contain the unwanted tax change.'],
            ['Which evidence verifies D remains in history?', 'D is an ancestor of the new branch tip', 'It remains part of the published graph.', 'D’s message was copied into the new undo commit', 'Copying text does not preserve commit ancestry.', 'The branch still has the same display name', 'Names do not prove graph contents.'],
            ['What if T conflicts with a later patch?', 'Resolve the conflict while preserving the intended later behavior and test the merge of effects', 'Undo interacts with current code, which may have evolved.', 'Remove all later patches unconditionally', 'That violates the preservation requirement.', 'Mark conflict resolved before inspecting the files', 'That can leave the wrong outcome.'],
            ['When can moving a branch through reset make sense?', 'For intentional local history changes before publication, after checking working state', 'The operation can be appropriate within a local branch workflow.', 'Whenever published history must keep all commit IDs', 'Moving a published branch changes its ancestry relationship.', 'Only to add a new undo commit', 'Reset is not the operation that creates such a commit.'],
        ],
        ['Describe how to undo the shared tax patch while keeping the docs.', 'Identify T, apply a revert on a review branch from the shared tip, resolve any conflicts, and verify both tax behavior and D’s preserved changes before merging.'],
        ['Which checks should a reviewer use?', 'Inspect the new commit’s focused changes and ancestry. Run the tax regression and verify the valid documentation change remains present.'],
        label: 'Undo a shared change without losing later commits',
    ),
    '22-3' => $lab(
        'A useful review comment identifies an observable consequence and proposes a check. Read the contract, inspect a case where the patch can change it, then distinguish a behavior blocker from optional formatting feedback.',
        'Review a batch counter whose early return skips valid later rows.',
        ['Run a batch with an invalid row followed by a valid one.', 'Trace the loop to find what stops iteration.', 'Repair the control flow and use a regression that proves records after the invalid row still count.'],
        'The starter stops at the first invalid row. The repair skips only that row and processes the rest.',
        'Consider how `return` and `continue` affect code after this line.',
        <<<'PHP'
function countValid(array $rows): int
{
    $count = 0;
    foreach ($rows as $row) {
        if ($row['sku'] === '') {
            return $count;
        }
        $count++;
    }
    return $count;
}
$mixed = countValid([['sku' => 'X'], ['sku' => ''], ['sku' => 'Z']]);
echo $mixed, PHP_EOL;
PHP,
        "if (\$row['sku'] === '') {\n            return \$count;",
        "if (\$row['sku'] === '') {\n            continue;",
        ['Later valid item remains counted' => '$mixed === 2', 'All valid rows count' => 'countValid([["sku" => "X"], ["sku" => "Z"]]) === 2', 'All rejected rows give zero' => 'countValid([["sku" => ""]]) === 0', 'Empty batch is valid' => 'countValid([]) === 0'],
        ['Google Engineering Practices code review' => 'https://google.github.io/eng-practices/review/reviewer/looking-for.html', 'PHP continue' => 'https://www.php.net/manual/en/control-structures.continue.php'],
        'A CSV import promises to report invalid rows and keep going. The patch returns immediately when email validation fails. The only test imports a file containing valid records.',
        [
            ['Which comment identifies a behavior blocker?', 'An invalid middle row stops processing, so later valid records are missing', 'It identifies the affected user outcome and location.', 'The test file name has two underscores', 'The contract failure has higher consequence.', 'The author chose a different editor', 'That does not affect validity.'],
            ['Which test makes the consequence visible?', 'Import a valid row, an invalid row, and another valid row', 'The trailing expected result distinguishes skip from early return.', 'Import only one valid row', 'This still avoids the failure branch.', 'Only import an empty file', 'That does not exercise an invalid row.'],
            ['What must the repaired result verify?', 'Both valid rows are imported and the invalid row is reported according to policy', 'It checks continuation and error feedback.', 'The patch deletes all invalid input before any reporting', 'The reported invalid row is required.', 'The entire operation returns success with no inspectable state', 'That cannot show whether rows were omitted.'],
            ['How should a separate naming suggestion be handled?', 'State it as optional if it does not affect the contract', 'The author can distinguish blocking from optional feedback.', 'Present it as the only blocking issue', 'That leaves the substantive regression unresolved.', 'Use naming feedback to skip reading the tests', 'Tests inform contract confidence.'],
        ],
        ['Write a review comment locating the defect and suggesting a fix.', 'The return on an invalid row ends the entire batch, so later records are discarded despite the stated skip policy. Record this error and continue the loop. Add a test with a valid row after the invalid one.'],
        ['Which proof satisfies the contract while keeping the change focused?', 'The import reports exactly the intended rejected row and preserves both valid rows when the input sequence contains all three.'],
    ),
    '22-4' => $review(
        'Incident mitigation reduces harm while the cause may still be uncertain. Use evidence to choose a reversible action. Confirm user impact recedes, then investigate remaining causes and turn findings into owned follow-up work.',
        'Choose a mitigation for a checkout incident affecting one newly enabled region.',
        "12:00 feature enabled for EU.\n12:03 EU checkout success falls from 99% to 75%. Other regions stay near 99%.\n12:06 team can disable the EU feature flag without reverting data.\nGlobal average still reads 97% success.",
        ['Identify the affected users and compare the segmented and global readings.', 'Pick the smallest reversible mitigation that acts on the affected population.', 'Choose recovery signals and decide what to investigate afterward.'],
        'Disable the new feature for the affected cohort, monitor EU success, and retain incident evidence for follow-up.',
        'A global average can hide a large regression in a smaller group.',
        'Coordinate an incident owner and choose a bounded reversible mitigation. Validate recovery through segmented customer outcomes and error/budget signals. Record chronology and owners for follow-up.',
        ['Observe pre/post mitigation success rates for the same EU cohort.', 'Confirm unrelated cohorts do not regress.', 'Preserve the deployment and telemetry timeline for a later review.'],
        $incident,
        'A new card form reduces checkout success only for mobile iOS. The release has a client-specific disable flag. Overall checkout remains above the aggregate alert threshold.',
        [
            ['Which metric best captures immediate impact?', 'Checkout success segmented by client and release cohort', 'Aggregate traffic can hide harm to one smaller group.', 'Only the global average', 'That can be dominated by unaffected clients.', 'Build job duration', 'It does not measure checkout outcomes.'],
            ['What mitigation is smallest under these constraints?', 'Disable the new card form for affected clients and monitor behavior', 'The scoped flag is reversible and keeps unrelated release effects.', 'Delete current order data', 'The problem concerns client behavior and deletion causes harm.', 'Keep the form on until the root cause is fully proven', 'Users continue to experience an available reversible risk.'],
            ['What evidence shows recovery?', 'Affected-cohort completion returns near baseline while error and retry signals stabilize', 'It checks user outcomes rather than just configuration.', 'The release flag is off in one screenshot', 'That does not establish the customer result.', 'One engineer’s test succeeds once', 'A single success is weaker than cohort recovery.'],
            ['What action belongs after stabilization?', 'Investigate and document contributing factors with owned preventative changes', 'Stabilization and prevention are separate steps.', 'Declare the flag switch proved the only cause', 'The mitigation provides evidence but can leave other contributing factors open.', 'Erase incident timestamps', 'The timeline supports investigation.'],
        ],
        ['Write a short incident update for operational readers.', 'State affected cohort and observed severity, identify incident ownership, note the scoped flag change, and name the metric used to verify recovery and when the next update is due.'],
        ['What should a follow-up acceptance check prove?', 'A representative affected-client test catches the behavior before enabling the form again. Track the mitigation signal and define a comparable rollback point for the staged re-release.'],
        label: 'Choose and verify a reversible mitigation',
    ),
    '22-5' => $review(
        'A running process and a healthy worker are different observations. Look at queue progress, memory, process state, and supervisor history together. Use graceful replacement or documented operational controls before forcing termination.',
        'Explain a worker incident from queue symptoms and supervisor output.',
        "12:10 worker PID 207 exits, supervisor records termination by the memory limit.\n12:10 supervisor starts PID 314.\n12:11 queue backlog starts to fall.\nA 20-minute export was in flight at exit.\nQueue retries jobs that did not acknowledge completion.",
        ['Separate the evidence of process failure, restart, and business recovery.', 'Identify the in-flight job’s possible states around the failure.', 'Choose which memory and job metrics would verify a mitigation and prevent duplicate effects.'],
        'The supervisor restarted the process and queue throughput recovered. The export outcome still needs reconciliation and the work may be retried.',
        'A process ID change confirms replacement, while queue and application signals confirm progress.',
        'Inspect supervisor termination reason and resource data, check queue latency and job effects, and design workers for bounded resource usage and safe retries. Use graceful restart for intended releases where supported.',
        ['Record restart rate and memory before and after a representative export.', 'Verify the backlog and oldest-job age recover.', 'Run a controlled restart and verify in-flight work is safely retried or completed.'],
        ['Laravel queue worker deployment and process supervision' => 'https://laravel.com/docs/12.x/queues#supervisor-configuration'],
        'A report worker disappears, the supervisor starts a replacement, and the dashboard shows a flat queue depth. The oldest job age grows and the report has not been delivered.',
        [
            ['Which observation challenges “the worker is healthy”?', 'Oldest-job age grows and the user-facing result remains missing', 'A worker can exist without useful progress.', 'The supervisor displays a new PID', 'That establishes replacement, not job progress.', 'The deployment directory exists', 'Its existence does not show active processing.'],
            ['Which evidence helps determine why the old worker exited?', 'Supervisor termination reason and resource telemetry', 'Together they distinguish expected restart from failure modes.', 'The number of letters in the command name', 'The name gives no termination evidence.', 'Only the order of unrelated HTTP routes', 'Routes do not explain worker exit.'],
            ['What should be verified before replaying the report?', 'Whether external delivery may have happened and how retry identity is preserved', 'The worker can exit before recording its result.', 'Whether the new PID is larger than the old one', 'PID order does not determine delivery.', 'Whether the output was formatted for a terminal', 'Delivery state is the concern.'],
            ['How can a fix be verified under load?', 'Exercise representative jobs and confirm resource bounds, job age, and correct effects', 'Process time and user outcomes both matter.', 'Only check the service can fork a process', 'That exercises a narrow startup action.', 'Restart continuously during every request', 'That does not establish stable operation.'],
        ],
        ['Propose an evidence sequence after a worker replacement.', 'Confirm the reason for exit, determine what happened to any in-flight job, and watch backlog, age, processing success and delivery outcomes after replacement.'],
        ['Design a graceful-restart rehearsal.', 'Start representative jobs, initiate the supported graceful restart, and verify the expected handling of active work, retry identities, and the new worker’s ability to process queued jobs.'],
        label: 'Read a worker restart and backlog timeline',
    ),
    '22-6' => $review(
        'Merge preserves the source commit identities and can create a commit with two parents. Rebase replays a commit sequence on a new base and creates new commit IDs. Conflict resolution must preserve the intended behavior from both sides.',
        'Resolve overlapping changes to pricing and validation while preserving published ancestry.',
        "Shared topic: A → B (require positive quantity).\nMain: A → C (fee rounds once).\nTwo colleagues have work based on B.\nConflict: pricing function on both branches.\nContract: reject invalid quantity and round only the final fee.",
        ['Choose how to integrate the shared topic without replacing B’s commit identity.', 'Describe the combined code behavior rather than blindly choosing a conflict side.', 'Select a test for each intended change and one combined case.'],
        'Both published commits remain ancestors of the integration and the resolved file implements both contracts.',
        'The team’s dependency on the published commit identity matters separately from whether the final code is correct.',
        'Use the project’s merge process for shared history. Read both sides and resolve to the combined behavior. Run targeted tests and inspect graph ancestry before completing integration.',
        ['Verify B and C are both ancestors of the integrated tip.', 'Assert zero or negative quantities fail according to policy.', 'Use an amount where per-item and final rounding differ and check the intended total.'],
        ['Git merge manual' => 'https://git-scm.com/docs/git-merge', 'Git rebase manual' => 'https://git-scm.com/docs/git-rebase'],
        'Two commits change the same email formatter. The published topic adds locale selection, while main adds escaping for plain-text rendering in HTML. Reviewers are based on the published topic commit.',
        [
            ['Which integration choice retains both original commit identities?', 'Merge the shared histories and resolve the conflict', 'Both original sides remain in the integration ancestry.', 'Rebase the published topic and require new commit IDs', 'That rewrites the topic commits.', 'Take the main-side file and remove the topic history', 'That loses intended changes and ancestry.'],
            ['What should the resolved formatter preserve?', 'Locale selection and appropriate text escaping', 'Both changes express separate behavior contracts.', 'Whatever side has the latest timestamp', 'Time alone does not settle the combined requirement.', 'Only the side with fewer lines', 'Diff size is unrelated to correct behavior.'],
            ['When is rebase a reasonable alternative?', 'For deliberate updating of a private branch whose commits can be replaced', 'Unpublished history can often be rewritten safely.', 'When every published commit must retain its exact identity', 'Rebase creates new commit identities for replayed commits.', 'When it is important that conflict resolution needs no review', 'Rebase can still produce meaningful conflicts.'],
            ['Which evidence proves both behavior changes survived?', 'Render a non-default locale with punctuation requiring plain-text HTML handling', 'A combined fixture exercises both requirements.', 'Count conflict marker lines before editing', 'That alone does not validate the resolution.', 'Check only that a merge commit message exists', 'History shape does not prove behavior.'],
        ],
        ['Explain the integration decision for the shared branch.', 'Use a merge so published ancestry is preserved. Review the overlapping formatter edits and combine locale resolution with context-appropriate rendering before running both changes’ tests.'],
        ['Describe a focused regression suite for the conflict resolution.', 'Check a default greeting, a translated greeting, and a translated name containing punctuation that must render as literal text. Inspect the integrated graph for both ancestors.'],
        label: 'Resolve a conflict without discarding either contract',
    ),
];
