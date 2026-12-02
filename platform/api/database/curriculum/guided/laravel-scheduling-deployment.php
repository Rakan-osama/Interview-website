<?php

$lab = require __DIR__.'/support/design-lab.php';
$review = require __DIR__.'/support/artifact-exercise.php';
$deploy = ['Laravel deployment and health checks' => 'https://laravel.com/docs/12.x/deployment'];

return [
    '17-0' => $lab(
        'A command has a contract with two audiences. People need clear output, while scripts need a reliable exit status. A dry run should report the intended changes without performing them.',
        'Repair a reminder command so preview mode and a failed write have distinct outcomes.',
        ['Run preview, successful write, and failed write.', 'Branch for preview before invoking the writer. Report failure with a nonzero status.', 'Verify the healthy execution still writes exactly once.'],
        'The starter calls the writer during preview and reports success after failure. The repair does neither.',
        'Inspect each branch’s effects and exit code separately.',
        <<<'PHP'
function reminders(bool $dryRun, callable $write): int
{
    if ($dryRun) { echo "Would send one reminder\n"; }
    if (!$write()) { echo "Could not record reminder\n"; }
    return 0;
}
$writes = 0;
$writer = function () use (&$writes) { $writes++; return true; };
$preview = reminders(true, $writer);
$writesAfterPreview = $writes;
$sent = reminders(false, $writer);
$failed = reminders(false, fn () => false);
echo "preview=$preview send=$sent failed=$failed writes=$writes\n";
PHP,
        <<<'PHP'
if ($dryRun) { echo "Would send one reminder\n"; }
    if (!$write()) { echo "Could not record reminder\n"; }
PHP,
        <<<'PHP'
if ($dryRun) {
        echo "Would send one reminder\n";
        return 0;
    }
    if (!$write()) {
        echo "Could not record reminder\n";
        return 1;
    }
PHP,
        ['Preview returns success' => '$preview === 0', 'Preview never writes' => '$writesAfterPreview === 0', 'Real success writes once and exits zero' => '$sent === 0 && $writes === 1', 'Failed write exits nonzero' => '$failed === 1'],
        ['Laravel Artisan command exit codes and tests' => 'https://laravel.com/docs/12.x/artisan'],
        'A nightly `catalog:refresh` command supports `--dry-run`. It prints “refresh planned” but writes new records, and the scheduler reports success after a write failure.',
        [
            ['Which action belongs in the preview path?', 'Calculate and report planned changes without writes', 'Operators use preview to assess the proposed effects.', 'Write the new records before printing', 'The preview would modify persisted state.', 'Set the process exit code to failure unconditionally', 'A valid preview can succeed.'],
            ['How should the scheduler detect a write failure?', 'Through a nonzero command exit status', 'Automation can read the status directly.', 'By searching for a particular color in terminal output', 'Visual rendering is not a reliable machine contract.', 'By comparing job start times', 'Timing does not identify the outcome.'],
            ['Which separation makes the command easiest to test?', 'Keep argument handling and console output in the command, persistence in a callable service', 'Tests can control business outcomes and verify effects.', 'Invoke a second hidden console process for all writes', 'It adds indirection and makes service behavior harder to observe.', 'Write state while declaring the command signature', 'Declaration precedes the user’s explicit invocation.'],
            ['Which test genuinely exercises dry-run safety?', 'Run preview with valid changes and assert the target data is unchanged', 'The test proves a meaningful preview avoids writes.', 'Run preview with an empty catalog only', 'There is no potential change to test.', 'Check only the presence of `--dry-run` in help', 'It does not exercise behavior.'],
        ],
        ['Define the contract for full success, preview, and an unsuccessful refresh.', 'Both successful refresh and valid preview can exit zero. Preview emits intended changes and writes nothing. A failed refresh reports a clear error and exits nonzero so automation can react.'],
        ['How would you prove the difference with a console test?', 'Seed a pending change, verify preview output and unchanged state, run a successful change and inspect persisted state, and inject a service failure to assert a nonzero status.'],
    ),
    '17-1' => $review(
        'Multiple replicas can each run the scheduler. Laravel `onOneServer()` coordinates one launch for a scheduled occurrence through a shared cache. `withoutOverlapping()` addresses a different problem, where a new occurrence starts while the previous run is still going.',
        'Explain two report incidents and choose the scheduling controls for each.',
        "12:00 pod-a and pod-b both launch report:daily.\n12:01 another scheduled occurrence starts while the 12:00 invocation is running.\nEach pod is using an isolated local cache store.",
        ['Classify the same-occurrence duplicate and the adjacent-occurrence overlap.', 'Choose one shared lock-capable cache and apply the appropriate control to each case.', 'Specify how the command itself protects against the effects of a retry.'],
        'The same occurrence launches once across replicas and a later occurrence respects the overlap policy.',
        'Identify which runs have the same scheduled occurrence and which are distinct.',
        'Configure supported shared cache storage, use `onOneServer()` for cross-replica leadership and `withoutOverlapping()` for successive runs. Protect important domain effects with idempotency even with scheduling coordination.',
        ['Run the same due occurrence on two test replicas against shared locks.', 'Hold the first invocation and verify the stated overlap policy for a second occurrence.', 'Replay an invocation and verify the domain result remains correct.'],
        ['Laravel single-server scheduling and overlap prevention' => 'https://laravel.com/docs/12.x/scheduling#running-tasks-on-one-server'],
        'Four pods run `schedule:run` every minute. A settlement refresh sometimes takes two minutes, and duplicate writes appear from both same-minute and successive-minute execution.',
        [
            ['What controls the same-minute launch across replicas?', '`onOneServer()` with supported shared cache', 'The replicas coordinate a leader for the occurrence.', 'One independent cache per pod', 'Those caches cannot coordinate a single launch.', 'Increasing the refresh interval alone', 'Each pod can still launch the same due occurrence.'],
            ['What controls starting the next occurrence while an earlier invocation is still running?', '`withoutOverlapping()`', 'The overlap lock spans execution.', 'Using an earlier timezone', 'Timezone does not establish mutual exclusion.', 'Using the same console output title', 'Console output does not block work.'],
            ['Why should settlement effects be independently idempotent?', 'Manual runs, retry, and failures can re-enter the operation', 'The scheduling locks only cover their defined entry paths and lifetime.', 'Each scheduler run is globally transactional', 'Scheduler coordination alone does not provide business transactions.', 'Idempotency decides which pod is the leader', 'Leadership is a scheduler decision.'],
            ['How do you verify cross-pod coordination?', 'Run a due occurrence simultaneously on two replicas and count actual launches', 'This exercises the shared lock in both processes.', 'Run two scheduler ticks sequentially on one pod', 'It avoids competing replicas.', 'Check only that a cache connection string exists', 'It does not verify mutual exclusion.'],
        ],
        ['Design the locking and retry strategy for the refresh.', 'Use a shared lock-capable store and configured single-launch and overlap controls. Key persisted effects by the settlement operation so a replay can recognize completed work.'],
        ['What evidence separates a leadership failure from an overlap failure?', 'Record scheduled time and invocation identity. Exercise two replicas at one timestamp, then extend a run over the next tick and inspect whether that separate occurrence launches.'],
        label: 'Investigate duplicate scheduler runs',
    ),
    '17-2' => $review(
        'A rolling release can serve old and new code at the same time. Expand the schema in a compatible way, populate the new representation, switch readers after checking it, then remove the old shape once the rollback window closes.',
        'Plan a column replacement while older instances still read the original column.',
        "v1 reads and writes customer_name.\nv2 wants display_name.\nRolling deploy mixes instances for 20 minutes.\nRollback to v1 must remain possible for one day.",
        ['Identify the earliest step that can safely change the schema.', 'Plan writes and backfill while both versions operate, including concurrent edits.', 'Name the checks that allow the last, destructive cleanup stage.'],
        'Both versions can serve existing and updated rows, and cleanup waits until v1 is no longer in the rollback plan.',
        'List what the older binary assumes about the schema before deciding when to remove columns.',
        'Add the new shape first. Use a coordinated compatibility release and backfill that handles concurrent updates. Compare data, switch reads, wait for old workers and the rollback window, then remove obsolete fields in a separate release.',
        ['Run both versions against the expanded schema.', 'Verify mixed-version writes and backfill preserve recent updates.', 'Test rollback until the declared cutoff. Measure lock duration on representative data.'],
        ['Laravel database migrations and column changes' => 'https://laravel.com/docs/12.x/migrations'] + $deploy,
        'A payment UI wants to replace `status_text` with `status_code`. Legacy workers process retained messages for hours. Production can roll back the web binary independently.',
        [
            ['Which schema operation comes first?', 'Add a compatible new column while retaining the old one', 'Existing workers still use the old shape.', 'Rename the old column in place', 'The legacy binary still references the old identifier.', 'Drop the text column and rebuild it only if rollback occurs', 'The old binary could already fail during rollout.'],
            ['What can go wrong during a backfill?', 'It may overwrite a value that changed concurrently', 'Backfill and live writes interact unless version or update logic guards the write.', 'It automatically disables every new worker', 'A migration does not inherently stop worker execution.', 'It only affects rows created after deployment', 'Backfill typically includes existing rows.'],
            ['When can the old field be dropped?', 'After no live or rollback path relies on it and the comparison checks pass', 'The destructive operation ends the old compatibility contract.', 'Immediately after deploying one v2 replica', 'Other replicas or old workers may still need it.', 'Once the schema command exits on staging', 'Production’s workload and running version mix still matter.'],
            ['Which verification should precede the read switch?', 'Compare authoritative values and test both versions with writes in flight', 'That evaluates data agreement and compatibility.', 'Check that the migration filename sorts alphabetically', 'Naming does not establish equivalence.', 'Run only a read on a never-updated row', 'It misses concurrent updates and conversion errors.'],
        ],
        ['Write the staged plan and include the rollback boundary.', 'Add the new shape, release compatibility logic, backfill with guards for live changes, verify parity, switch reads, then remove the legacy representation once old binaries and rollback no longer depend on it.'],
        ['Define one correctness and one operational test for the migration.', 'Verify a live update during backfill survives in the new representation. Rehearse the migration on realistic data and observe table locks and request latency.'],
        label: 'Plan a backwards-compatible migration',
    ),
    '17-3' => $review(
        'Rolling deployment is a period of mixed versions. New replicas should receive traffic only after they are ready, while old replicas finish inflight work. Workers and databases also have compatibility requirements during that same window.',
        'Write a rollout order that blocks bad replacements before healthy replicas are removed.',
        "v2 expects an additive DB column and new config.\nThree old replicas are healthy.\nThe first v2 replica starts but cannot load config.\nSome long jobs are still running in old workers.",
        ['Place the additive migration and config check before any new readiness decision.', 'Identify how the load balancer and worker orchestration should react to the failed startup.', 'Define a rollback signal using both errors and successful capacity.'],
        'Healthy old replicas remain in service when the first new instance fails readiness. A healthy replacement can join before an old instance drains.',
        'Process startup, readiness, and draining are different milestones.',
        'Prepare compatible schema and config, start a small replacement batch, verify readiness and representative requests, then drain old replicas and restart workers gracefully. Pause or roll back on sustained errors or lost capacity.',
        ['Start a replica with a known bad config and assert it receives no traffic.', 'Rehearse an update with in-flight HTTP and queue work.', 'Confirm neither normal forward rollout nor rollback introduces incompatible data or payloads.'],
        $deploy + ['Laravel queue worker deployment' => 'https://laravel.com/docs/12.x/queues#queue-workers-and-deployment'],
        'A rolling deploy immediately removes an old instance when a new process starts. Some new processes start successfully but do not yet have usable configuration. Requests begin failing.',
        [
            ['Which check should gate replacing healthy capacity?', 'Application readiness before adding the new replica to traffic', 'A running process may still be unable to serve requests.', 'Only confirmation that a process ID exists', 'That only confirms startup at the OS level.', 'The time since the previous deployment', 'Elapsed time is not evidence about this replica.'],
            ['What should happen to a replica currently serving a long request?', 'Drain active work before shutdown within the configured grace period', 'It reduces interruption of accepted requests.', 'Terminate immediately at the first healthy probe on any new instance', 'The unfinished request would be interrupted.', 'Send it all future requests until restart', 'It must stop accepting new work to finish draining.'],
            ['Why restart queue workers in a controlled way?', 'Long-running workers keep their loaded code and may be processing jobs', 'A graceful restart improves version transition without abandoning every active job.', 'HTTP readiness automatically reloads all worker memory', 'Workers have a separate lifecycle.', 'All queued jobs must be discarded before every release', 'Compatible jobs can survive releases.'],
            ['What verifies rollback stayed possible?', 'Serve traffic and replay supported queued payloads using the old binary against the current schema', 'Rollback needs real compatibility across boundaries.', 'Remove the additive column before starting any old code', 'Additive compatible changes can remain during rollback.', 'Check that a prior version archive exists', 'Availability of the archive does not prove it can run.'],
        ],
        ['Write deployment checkpoints and a clear stop condition.', 'Prepare compatible data and config, verify readiness on a canary, run representative traffic, expand with draining and graceful worker restarts, and pause or roll back if failure rate rises or capacity falls below the agreed boundary.'],
        ['Which staging failure should be deliberately injected?', 'Give a new replica invalid configuration and verify it never serves traffic, the previous replicas remain available, and the deployment stops within its expected failure window.'],
        label: 'Design a readiness-gated rollout',
    ),
    '17-4' => $review(
        'A Laravel signed URL verifies the integrity of signed route parameters and, for a temporary signed URL, its expiry. Authorization still depends on what the route promises. An invite that belongs to a particular account must enforce that account rule when redeemed.',
        'Review a signed invite before enabling real account changes.',
        "Invite ID: 501\nExpires: 15:00 UTC\nIntended account: 72\nRule: account 72 may redeem once\nThe signed-route middleware currently validates signature and expiry.",
        ['List the conditions the signed middleware checks.', 'Add the business rules for account binding and one-time redemption at the route/domain boundary.', 'Choose benign test cases for valid, expired, wrong account, and previously redeemed invites.'],
        'Only account 72 can redeem the valid invite, and only one redemption can change state.',
        'Integrity, current authorization, and one-time state are separate checks.',
        'Validate the signed request and expiry. Require the current authenticated account to match the intended recipient and apply the state transition atomically so concurrent duplicate redemption cannot produce multiple effects.',
        ['Redeem as the intended test account before expiry.', 'Verify an expired or unintended-account request leaves the invitation unchanged.', 'Exercise concurrent redemption and verify only one allowed state transition.'],
        ['Laravel signed URLs' => 'https://laravel.com/docs/12.x/urls#signed-urls'],
        'A valid signed event-approval link is tied to a designated reviewer. Access is checked against the current assignment and an event can be approved once.',
        [
            ['What can a valid signed link establish?', 'The signed URL data and its time constraint satisfy the signature check', 'This is the signed URL’s integrity and expiry contract.', 'The current account is automatically the designated reviewer', 'The application still needs the assignment rule.', 'The event has never been approved', 'Business state requires separate verification.'],
            ['Which boundary should enforce current assignment?', 'The approval action using the authenticated account and current event', 'Authorization can change since the link was generated.', 'The link’s display text alone', 'The button text is not application state.', 'The current web process ID', 'Process identity is unrelated to reviewer assignment.'],
            ['What prevents competing valid requests from approving twice?', 'An atomic conditional approval transition', 'Only the first permitted request can change the pending state.', 'Checking an HTML checkbox twice', 'UI state cannot serialize server actions.', 'Issuing links with longer validity', 'Expiry length does not enforce one-time use.'],
            ['Which fixture probes expiration at the boundary?', 'Freeze the clock and compare a request just before and just after expiry', 'A deterministic clock makes the result repeatable.', 'Refresh a production page repeatedly to wait for expiry', 'That is slow and uncontrolled.', 'Assert the URL contains a route name', 'The route name does not verify expiry enforcement.'],
        ],
        ['List the checks in a signed, account-bound approval request.', 'Verify signature and expiry, resolve the actual current account and event assignment, then do a conditional pending-to-approved mutation. Report duplicate approval according to the stated API contract.'],
        ['What evidence verifies the route applies business rules?', 'Use a valid signed URL in a wrong-account test and confirm that it cannot update the event. Also exercise legitimate and expired requests and confirm exactly one approval effect.'],
        label: 'Review an account-bound signed invitation',
    ),
    '17-5' => $review(
        'Readiness answers whether this replica should receive traffic now. Liveness answers whether the process needs a restart. A short dependency outage can make a replica unable to serve a route without implying that restarting the process will help.',
        'Choose probe behavior during a database interruption and a stuck process.',
        "Replica A boots and responds, but cannot reach the DB needed for customer requests.\nReplica B stops answering even its simple in-process check.\nProbes feed the load balancer and process supervisor independently.",
        ['Classify the symptoms of A and B separately.', 'Define what each probe depends on and how long it may wait.', 'Plan a maintenance response with an explicit 503 and recovery check.'],
        'A becomes ineligible for traffic according to the stated readiness policy. B fails liveness and can be restarted under supervisor policy.',
        'Ask whether restarting this replica would repair the specific condition.',
        'Keep the liveness path lightweight and tied to process health. Make readiness reflect the dependencies needed for the accepted workload with timeouts. Use maintenance 503 behavior deliberately and verify recovery.',
        ['Inject a database outage and observe readiness without inducing a restart loop.', 'Simulate an unresponsive process and observe supervisor action.', 'Exercise maintenance and recovery with externally observed HTTP status and traffic eligibility.'],
        $deploy + ['Laravel maintenance mode' => 'https://laravel.com/docs/12.x/configuration#maintenance-mode'],
        'A database outage causes every web pod to fail a probe that the supervisor treats as liveness. The supervisor restarts otherwise responsive processes every few seconds.',
        [
            ['Why are the restarts unhelpful in this case?', 'Restarting a responsive web process cannot repair the shared database outage', 'The probe detects a dependency problem beyond that process.', 'The database is restarted with each web pod', 'The stated database is shared and external.', 'Health probes do not cause supervisor actions', 'The supervisor is configured to restart on failed liveness.'],
            ['Which probe best represents ability to serve database-dependent requests?', 'Readiness with a bounded dependency check or equivalent status signal', 'Traffic eligibility can reflect serving capacity.', 'A probe that always reports healthy when a file exists', 'Boot artifacts do not prove database access.', 'An unbounded database query performed by liveness', 'That couples restart to dependency health and can hang.'],
            ['Which outcome fits planned service-wide maintenance?', 'A deliberate service-unavailable response according to the deployment policy', 'Clients can distinguish temporary unavailability from success.', 'An empty successful response for every action', 'It falsely reports success.', 'A restart of every process on every probe', 'That does not communicate controlled maintenance.'],
            ['What confirms readiness recovers?', 'Restore the dependency and observe traffic rejoin and representative valid requests succeed', 'It verifies the actual recovery path.', 'Record that one supervisor log line says starting', 'Startup does not establish traffic eligibility.', 'Disable the probes permanently', 'It eliminates measurement of readiness.'],
        ],
        ['Design probes for an app that needs a database on critical routes.', 'Keep liveness local to the process. For readiness, use a short timeout and check whether the app can serve its required routes. Confirm the infrastructure stops sending traffic on unready while reserving restarts for process failures.'],
        ['Describe evidence from the two distinct failure drills.', 'For dependency loss, observe readiness, accepted traffic, and restart rate. Separately hang the process, verify liveness fails, and check that the supervisor starts a replacement which becomes ready.'],
        label: 'Design readiness and liveness probes',
    ),
];
