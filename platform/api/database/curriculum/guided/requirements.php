<?php

$lab = require __DIR__.'/support/design-lab.php';
$review = require __DIR__.'/support/artifact-exercise.php';
$requirements = ['NASA Systems Engineering Handbook requirements guidance' => 'https://www.nasa.gov/reference/system-engineering-handbook-appendix/'];
$slo = ['Google SRE service level objectives' => 'https://sre.google/sre-book/service-level-objectives/'];

return [
    '26-0' => $review(
        '“Real time” often hides different promises. Identify the user’s decision, the allowed age of information, when the clock starts and stops, and what users see when updates arrive late.',
        'Turn a vague real-time warehouse dashboard request into measurable acceptance criteria.',
        "Warehouse lead: show inventory changes in real time.\nDispatch needs to notice a confirmed reservation before assigning the last item.\nWarehouse can tolerate 5 seconds for 99% of confirmed changes at normal load.\nDuring outages the screen should identify stale data.",
        ['Identify the start and end timestamp of a visible update.', 'Define which operations and workload count toward the objective.', 'Specify browser behavior when the screen cannot confirm freshness.'],
        'A confirmed reservation’s commit starts the timer. The visible screen update stops it. A defined 99% target and stale-state feedback turn the request into a testable contract.',
        'The mechanism could change. Tie the requirement to what dispatchers actually observe.',
        'Specify the dashboard audience, population, workload and measurement window. Define a freshness objective measured from commit to render, plus an explicit fallback when updates cannot be verified.',
        ['Inject a completed reservation and record commit-to-render time.', 'Repeat under representative load and calculate good events over eligible events.', 'Interrupt the update stream and verify the stale indicator and recovery behavior.'],
        $requirements + $slo,
        'Dispatch says a package page must update immediately. They agree it should show 99% of committed status changes within eight seconds. Updates are confirmed only after a database commit.',
        [
            ['Which measurement matches the stated promise?', 'Committed change to visible new status', 'It spans the stakeholder’s full path.', 'Broker receive to worker dequeue only', 'It covers one internal segment.', 'Server request duration only', 'A fast response can still show stale status.'],
            ['What needs to be defined before assessing 99%?', 'The eligible population, measurement window, and workload', 'These determine which observed events count.', 'Only the color of the stale label', 'Color does not define the metric.', 'Whether push is used in every case', 'The target can be measured regardless of transport.'],
            ['What should the page show if it cannot establish freshness?', 'A truthful stale state or last verified update according to the requirement', 'Users must be able to judge whether information is current.', 'Always show a live indicator', 'That misrepresents the evidence.', 'Show every package as delivered', 'That invents domain state.'],
            ['Which test distinguishes the user promise from a fast API?', 'Delay delivery after commit and time the rendered update in a browser', 'It exercises the full path.', 'Time an endpoint that returns immediately', 'It ignores downstream delivery and rendering.', 'Check a status enum exists', 'That does not establish timing.'],
        ],
        ['Rewrite “real time” as one measurable requirement and one failure behavior.', 'For eligible committed status changes under stated conditions, 99% render within eight seconds of commit over the agreed evaluation window. If the app cannot verify freshness, display the stale state and last known update.'],
        ['Specify the evidence for stakeholders to confirm the requirement.', 'Record authoritative timestamps and visible outcomes under representative load. Report the eligible event count, on-time count, and an outage recovery example.'],
        label: 'Make an update-freshness requirement measurable',
    ),
    '26-1' => $review(
        'A measurable quality attribute names the stimulus, operating conditions, expected response, and a quantitative measure. For performance, explicitly define the eligible requests and the point where a result counts as successful.',
        'Rewrite “search must be fast” so the team can verify it before a release.',
        "Product search: 50 concurrent users, representative 100,000-item catalog, warmed index.\nObserved median 150 ms, p95 420 ms, p99 1200 ms.\nProposed target: at least 95% of eligible requests return correct results within 500 ms.",
        ['Identify the target metric and operating conditions.', 'Explain why the median alone misses the specified user experience.', 'Design a measurement that also counts errors and incorrect responses as bad outcomes.'],
        'The acceptance test measures correct responses within 500 ms over eligible requests under explicitly stated workload conditions.',
        'Slow responses and incorrect fast responses both fail the proposed user-facing condition.',
        'Define correctness, the timing boundary, measurement window, workload, and what counts in the denominator. Separate normal and overload requirements when they promise different outcomes.',
        ['Measure the defined workload and compare the good-event ratio against 95%.', 'Check performance with realistic query variety.', 'Inject errors and confirm fast errors cannot inflate compliance.'],
        $requirements + $slo,
        'An upload-preview objective is “99% of eligible previews return a valid image within 2 seconds, tested against 25 simultaneous uploads with the stated image sizes.” One run has 1,000 eligible uploads, 978 valid images within 2 seconds, 12 slow valid images, and 10 immediate errors.',
        [
            ['What good-event ratio did the run achieve?', '97.8%', 'Only the 978 correct on-time outcomes count as good.', '98.8%', 'Immediate errors are not good outcomes.', '99.0%', 'The slow valid images also miss the target.'],
            ['Does the observed run meet the stated objective?', 'No, because fewer than 99% of eligible uploads passed both conditions', 'The target combines correctness and latency.', 'Yes because errors came back quickly', 'Fast error responses do not satisfy the contract.', 'Yes if the median was under two seconds', 'Median is not the stated 99% metric.'],
            ['What protects comparability across runs?', 'Document concurrency, image sizes, workload, and timing boundaries', 'These conditions affect result interpretation.', 'Use the same chart color', 'Appearance does not establish equivalent measurements.', 'Drop the slowest operations after each run', 'That changes the eligible population.'],
            ['Why might the team also report error rate separately?', 'It distinguishes whether missed good events were correctness failures or slow results', 'The breakdown guides follow-up.', 'It changes failed requests into valid previews', 'Reporting does not change the outcome.', 'It removes the need for the combined target', 'The combined target still expresses the user promise.'],
        ],
        ['Write a testable performance statement for export preview.', 'Specify eligible formats, data sizes, concurrency, and interval. Define a good event as a correct preview delivered within the threshold, then set the required percentage.'],
        ['Which evidence would show the target was met without hiding errors?', 'Report the eligible population, fast correct count, slow correct count, and errors. Compare the good-event ratio with the stated target under the defined load.'],
        label: 'Write and assess a performance requirement',
    ),
    '26-2' => $lab(
        'A state model names valid states and transitions. It also specifies who may make each transition and what happens when a caller retries or tries to change a terminal state.',
        'Prevent a completed return from moving back to approved.',
        ['Run a requested return and a completed return through approve.', 'Allow approval only from the requested state and treat repeated approval as a defined no-op.', 'Verify denied transitions retain the original state.'],
        'Starter reopens a completed return. Fixed preserves the terminal state, while a requested return moves to approved.',
        'Use the current state to decide the next action before writing.',
        <<<'PHP'
function approve(string $status): array
{
    return ['approved', 'changed'];
}
$requested = approve('requested');
$repeat = approve('approved');
$completed = approve('completed');
$cancelled = approve('cancelled');
echo json_encode([$requested, $repeat, $completed, $cancelled]), PHP_EOL;
PHP,
        "return ['approved', 'changed'];",
        <<<'PHP'
return match ($status) {
        'requested' => ['approved', 'changed'],
        'approved' => ['approved', 'already applied'],
        default => [$status, 'rejected'],
    };
PHP,
        ['Requested becomes approved' => '$requested === ["approved", "changed"]', 'Repeat preserves state without an effect' => '$repeat === ["approved", "already applied"]', 'Completed stays completed' => '$completed === ["completed", "rejected"]', 'Cancelled stays cancelled' => '$cancelled === ["cancelled", "rejected"]'],
        $requirements,
        'A shipment moves from Created to Packed to Dispatched. Cancel is allowed only before dispatch. Retrying an already recorded dispatch returns the prior outcome without publishing another event.',
        [
            ['What should cancel do from Dispatched?', 'Reject the transition and preserve Dispatched', 'The request comes after the allowed boundary.', 'Change status to Cancelled', 'That violates the specified transition table.', 'Create a new Created shipment automatically', 'No such behavior is specified.'],
            ['What should a dispatch retry produce?', 'The existing dispatch outcome without a second event', 'The operation has a defined repeat policy.', 'A new dispatch effect every time', 'That violates the at-most-one logical event rule.', 'An unconditional cancel', 'Dispatch and cancellation have separate purposes.'],
            ['What protects the transition if two dispatchers act concurrently?', 'An atomic check and state update, with the event recorded consistently', 'Both callers cannot independently succeed from the same prior state.', 'Two independent reads followed by unconditional writes', 'The reads can race.', 'Sorting API requests by body size', 'Body size does not govern state access.'],
            ['Which extra axis belongs in the state specification?', 'Actor or guard required for each transition', 'A syntactically valid transition may still require authority.', 'The branch name of the implementation', 'Branch identity is unrelated to runtime permission.', 'The formatting style of each route file', 'Formatting does not govern legal transitions.'],
        ],
        ['Write the relevant state table for the dispatch and cancel actions.', 'List legal source states, destination, authorized actors, repeated-action outcome, expected side effects, and denial for terminal-state requests.'],
        ['Give a transition regression for duplicate and forbidden actions.', 'Dispatch a packed shipment and retry, asserting one event. Then attempt cancel and assert the status and emitted events are unchanged.'],
    ),
    '26-3' => $review(
        'A delivery slice is a small end-to-end outcome someone can use or evaluate. A thin slice can still include storage, API, interface, and tests. Deferring variants keeps the first release small without leaving its promised flow unfinished.',
        'Split a reporting feature to deliver the first usable customer outcome within one iteration.',
        "Requested: manual CSV, PDF, recurring schedules, shared links, and filters.\nThe first stakeholder needs one manual CSV of the current month on the reporting screen.\nExisting customer access rules apply.\nOne iteration can build and validate only one narrow flow.",
        ['Identify the smallest valuable workflow that starts from the user’s existing context.', 'Include essential permissions and CSV correctness in that slice.', 'List deferred capabilities and the feedback that will inform the next slice.'],
        'Ship authorized manual CSV export for the current month from the existing report screen. Defer the other formats and scheduling.',
        'A database-only task can help implementation, but it cannot demonstrate the user’s first outcome by itself.',
        'Define each slice by observable workflow and acceptance criteria. Put mandatory scope, validation, and evidence into the current outcome. Treat features that deliver different user value as later increments.',
        ['An authorized user downloads a CSV for the fixed period.', 'The CSV reflects the correct scoped records and columns.', 'The UI makes the current scope clear and a denied request produces no export.'],
        ['Agile Alliance experience report on slicing' => 'https://agilealliance.org/resources/experience-reports/a-tale-of-slicing-and-imagination/'] + $requirements,
        'A staff directory needs search, filtering by office, CSV download, and subscription notifications. The first observed user goal is finding one employee by exact name.',
        [
            ['Which increment gives a user an outcome they can evaluate?', 'Find a permitted record by exact name through the directory interface', 'It reaches from user interaction to the observable result.', 'Create a new database index with no accessible search', 'It is an implementation task alone.', 'Build a navigation tab without search results', 'A tab does not meet the goal.'],
            ['Which rule belongs in the first thin slice?', 'Existing permission rules for results', 'Usability does not remove mandatory access constraints.', 'All planned CSV and notification features', 'Those are separate outcomes under the scope.', 'A promise to add access checks after unrestricted release', 'The result must already respect permissions.'],
            ['Which evidence helps choose the next slice?', 'Observed failures to find people and actual office-filter use requests', 'It connects subsequent work to user friction.', 'The number of internal abstraction classes', 'That does not reveal users’ needs.', 'An assumption every planned feature has equal value', 'Early outcomes can inform prioritization.'],
            ['What distinguishes a vertical slice from a layer-only task?', 'It crosses the necessary layers to produce a testable user outcome', 'Layer tasks can support that slice behind the scenes.', 'It always includes every planned variant', 'A thin slice deliberately narrows variants.', 'It always avoids storage changes', 'Some usable outcomes require storage.'],
        ],
        ['Define one acceptable directory increment and its explicit omissions.', 'Deliver authorized exact-name lookup with correct match and empty cases. Defer flexible matching, office filters, export, and subscriptions until feedback supports the next increment.'],
        ['Give evidence for both success and a boundary condition.', 'An authorized user finds an eligible record by exact name. A no-match result is clear, and a record outside their scope is never included.'],
        label: 'Deliver a usable thin slice',
    ),
    '26-4' => $review(
        'Traceability connects a stakeholder need to a requirement, an implementation boundary, and its verification evidence. When a requirement changes, those links show which design decisions, tests, and operational measures need review.',
        'Find what must change when an export retention requirement falls from seven days to one day.',
        "Need N-8: temporary customer exports should expire.\nRequirement R-14: private link and file expire after seven days.\nImplementation: download controller, object retention policy, cleanup worker.\nEvidence: expiry feature test, cleanup metrics, help article.\nNew policy: expire after one day, including existing files subject to an agreed rollout rule.",
        ['Link the requirement to all affected code and non-code artifacts.', 'Identify the migration decision for files already stored.', 'Update acceptance evidence to observe both link behavior and persisted files.'],
        'The impact list includes the download rule, object retention policy, cleanup worker, expiry test, metrics, and help copy. Existing files have an explicit rollout decision.',
        'Follow the requirement through state changes, user expectations, verification, and operations.',
        'Give the policy an identifier and connect it to decisions and verification. Assess changing stored state separately from default values for new records. Update the acceptance tests and documentation with the same agreed rule.',
        ['Verify a new file before and after the one-day boundary.', 'Check an existing file against the rollout rule.', 'Confirm cleanup metrics and help wording represent the actual release behavior.'],
        $requirements,
        'Customer consent records used to expire after 90 days. A new requirement applies a shorter timeframe to future consents and explicitly keeps existing records on their original deadlines. The operations alert and test suite still say “90 days”.',
        [
            ['Which linkage is most useful for reviewing the change?', 'Need → requirements → data policy and verification evidence', 'The linkage shows decisions and checks that implement each outcome.', 'Ticket title → team chat title only', 'That does not connect the rule to enforcement.', 'Number of files changed → author name', 'That provides very little impact evidence.'],
            ['What should happen to existing records under this stated policy?', 'Keep their originally assigned expiration', 'The new rule intentionally distinguishes old and new records.', 'Recompute all dates with the new duration silently', 'That violates the explicit rollout policy.', 'Delete them immediately', 'No immediate deletion requirement was stated.'],
            ['Which evidence checks both cohorts?', 'Test one future consent under the new rule and one existing consent under its old stored date', 'This distinguishes the expected policies for separate populations.', 'Only run the original test unchanged', 'It might verify only the old case.', 'Only change the alert text', 'That does not verify storage or access behavior.'],
            ['Why review the operations alert?', 'It may encode the old expectation and could misclassify correct behavior', 'Operational thresholds are part of verification.', 'Alerts determine the retention law automatically', 'Alerts observe behavior and do not define the requirement.', 'Alerts replace feature tests', 'These cover different evidence.'],
        ],
        ['Create a brief impact list for the new consent policy.', 'Review creation and expiry storage, runtime eligibility and cleanup, existing-data handling, tests, operational alerts, and customer wording. Assign verification for both old and new records.'],
        ['What evidence makes the cohort decision traceable?', 'Link the exact effective-date policy to persisted expiration fields and two acceptance cases. Capture results at the old and new boundary and keep the policy owner visible.'],
        label: 'Trace the impact of a changed requirement',
    ),
];
