<?php

$review = require __DIR__.'/support/artifact-exercise.php';
$lab = require __DIR__.'/support/design-lab.php';
$prefix = 'se:engineering-practice:';
$sre = 'https://sre.google/';

return [
    $prefix.'api-evolution' => $lab(
        'API compatibility includes response shape and meaning. If an existing client expects integer minor units, a richer money object under that same key can break it. Add a compatible field or introduce a deliberate new version and test both contracts.',
        'Add a money representation without breaking a supported invoice client.',
        ['Run the old client against the updated API response.', 'Keep `total` as an integer and expose the richer value under `money`.', 'Verify the new and old representations agree for zero and nonzero balances.'],
        'Starter makes `total` an object, so the legacy reader returns null. Fixed preserves the old representation while adding the new one.',
        'Changing the type in place is different from extending a response under a new field.',
        <<<'PHP'
function invoice(int $amount, string $currency): array
{
    return ['total' => ['minor' => $amount, 'currency' => $currency]];
}
function oldClient(array $response): ?int
{
    return is_int($response['total'] ?? null) ? $response['total'] : null;
}
$result = invoice(1290, 'EUR');
echo json_encode([$result, oldClient($result)]), PHP_EOL;
PHP,
        "return ['total' => ['minor' => \$amount, 'currency' => \$currency]];",
        "return ['total' => \$amount, 'money' => ['minor' => \$amount, 'currency' => \$currency]];",
        ['Legacy client receives minor units' => 'oldClient($result) === 1290', 'New client can read unchanged currency' => '$result["money"] === ["minor" => 1290, "currency" => "EUR"]', 'Zero remains valid for old client' => 'oldClient(invoice(0, "USD")) === 0', 'Values in both fields agree' => 'invoice(61, "USD")["money"]["minor"] === invoice(61, "USD")["total"]'],
        ['Google AIP-180 backwards compatibility' => 'https://google.aip.dev/180'],
        'A shipment API’s `status` is a known string in current clients. A new consumer needs status details and a reason. Existing connected clients may update slowly.',
        [
            ['Which change is likely compatible for tolerant clients?', 'Add a detail field while preserving status type and semantics', 'Current consumers can keep using the original contract.', 'Replace status with an object in the same version', 'Old clients expect a string.', 'Keep status as a string but redefine shipped to mean queued', 'Meaning changes can break clients too.'],
            ['What must be verified for client implementations that reject unknown fields?', 'Their actual deserialization or version-negotiation behavior', 'Additive changes do not guarantee compatibility with every strict client.', 'Only that the provider sends valid JSON', 'Valid syntax may still be rejected.', 'Only that one recently updated client works', 'Supported older clients remain in scope.'],
            ['When should an incompatible removal occur?', 'After an explicit versioning or deprecation process and evidence of supported client migration', 'Deploy timing must honor the published contract.', 'As soon as the replacement field appears', 'Older clients may still depend on the old one.', 'When the consumer with the loudest feature request adopts it', 'Other supported consumers may remain.'],
            ['Which test proves both old and new behavior?', 'Run representative legacy and new consumer contract fixtures against the deployment candidate', 'It validates actual consumed expectations.', 'Only inspect one sample response manually', 'It does not prove compatibility across clients.', 'Only test JSON parsing with no field assertions', 'It misses meaning and shape requirements.'],
        ],
        ['Propose a contract evolution plan with evidence.', 'Preserve supported status and semantics, add optional compatible details or version intentionally, run older and newer client fixtures, and publish a migration and retirement policy.'],
        ['Which cases show semantic compatibility as well as type compatibility?', 'Test existing terminal and nonterminal values with legacy behavior assertions and validate new optional reason fields independently.'],
    ),
    $prefix.'architecture-decisions' => $review(
        'An architecture decision record preserves the reasons for a choice under a particular context. Record alternatives, measured evidence, accepted trade-offs, and a condition for revisiting the decision.',
        'Write a decision record about introducing an asynchronous export worker.',
        "Gateway limit: 5 s.\nLarge exports: p95 synchronous 13 s; small exports: p95 300 ms.\nAsynchronous option: job status and one worker pool, estimated completion p95 18 s.\nProduct can accept a waiting flow for large exports.",
        ['Separate the timing requirement from the implementation preference.', 'Compare the options and include operational cost and customer experience.', 'Name who owns the chosen flow and what evidence would trigger reconsideration.'],
        'The record justifies a scoped async path for large exports with explicit completion and pending policies. Small/export variants and constraints are documented.',
        'The decisive evidence is the large request’s lifetime relative to the gateway limit, while total completion can be longer in a waiting flow.',
        'Record measurable constraints and choose a design matching them. Include operation status, monitoring, user feedback and rollback implications, along with a meaningful revisit threshold.',
        ['Verify representative small and large workflows.', 'Observe actual asynchronous tail completion and failure/retry behavior.', 'Confirm the decision trigger can be measured.'],
        ['Michael Nygard on documenting architecture decisions' => 'https://www.cognitect.com/blog/2011/11/15/documenting-architecture-decisions'],
        'A team plans to move order events to a new broker. Most current needs are met. The new broker improves replay under a representative drill but requires a new on-call skill.',
        [
            ['Which context belongs in the record?', 'Existing and expected workload, replay requirements, measured results and operating constraints', 'The outcome depends on context rather than a product name.', 'Only the headline choice and team preference', 'It omits trade-offs.', 'Only the provider’s largest observed benchmark', 'The team needs its own relevant evidence.'],
            ['Which cost must appear alongside replay benefit?', 'Operational complexity and ownership', 'The chosen system must be supported after release.', 'Only the color of the operations dashboard', 'Visual style is not the stated constraint.', 'Assume future on-call capability automatically exists', 'Ownership remains a practical requirement.'],
            ['What is a measurable revisit trigger?', 'Replay duration exceeds an agreed threshold under sustained required workload', 'The trigger changes a choice assumption.', 'Someone wants to try another tool', 'Preference alone does not falsify the decision.', 'Any provider release under any condition', 'It may not affect the relevant requirement.'],
            ['What should a later reviewer be able to reproduce?', 'The relevant alternative comparison and its decisive conditions', 'They can see whether reasoning still applies.', 'Every internal edit the same engineer made', 'This is outside a focused decision record.', 'Only the current file names used by each design', 'Names do not explain why the choice fit.'],
        ],
        ['Write a concise record of the broker decision under a realistic constraint.', 'State workload and replay goal, results and approved decision, on-call implications and cost, and owned verification/revisit criteria.'],
        ['Give evidence that could overturn the present choice.', 'Run future replay workloads through both designs. If the chosen option exceeds the agreed outcome threshold or support costs, revisit using the same explicit criteria.'],
        label: 'Record a decision someone can revisit from evidence',
    ),
    $prefix.'code-review' => $review(
        'An effective review checks behavior, failure handling, and verification before style. Give the author a concrete reproduction and explain whether the result blocks release.',
        'Review a concurrent update patch that adds a check but leaves a race.',
        "Contract: one active invitation per workspace and email.\nPatch: read to confirm no invitation, then insert.\nNo storage uniqueness rule.\nExisting test submits one valid request.\nA second change renames a local variable.",
        ['Explain the interleaving that can produce duplicate invitations.', 'Write one focused blocking comment and a regression.', 'Treat unrelated readability suggestions with an appropriate priority.'],
        'The review calls out the durable duplicate risk and asks for a shared guard. The existing single-request test does not prove concurrent behavior.',
        'Compare what the current test actually proves with the user-facing promise.',
        'Identify the guarded uniqueness or concurrency boundary. Suggest a reproducible two-request regression and separate optional style commentary.',
        ['Synchronize competing requests on the same identity.', 'Assert one active invitation and defined repeat behavior.', 'Check a permitted distinct request still succeeds.'],
        ['Google Engineering Practices code review' => 'https://google.github.io/eng-practices/review/reviewer/looking-for.html'],
        'A merge request adds refunds by checking the remaining amount from a read, then writing later. Another user can reserve against the same capture concurrently. The author includes formatting improvements and one happy-path test.',
        [
            ['Which concern is highest priority?', 'Two refunds can each pass the stale budget read and then exceed available money', 'It violates a concrete financial invariant.', 'The local variable could use a more explicit name', 'That does not address the behavior failure.', 'The successful response JSON has a different property order', 'It does not resolve the race.'],
            ['What should an actionable comment include?', 'The failing interleaving, expected invariant, and a focused verification', 'The author can reproduce and repair it.', 'Only say “does not look safe”', 'It lacks the exact problem.', 'Ask them to redesign the entire product', 'A focused change is possible.'],
            ['Which test setup matches the reported defect?', 'Two independent valid claims with one shared budget and deliberately overlapping progress', 'Both can observe the same old state.', 'Two repeated sequential reads with no writes', 'No mutation competes.', 'Only one invalid request that never reaches storage', 'The guard is not exercised.'],
            ['What does a safe review result require beyond merging?', 'Evidence the scoped behavior and failure mode were verified', 'A merge status is not behavioral proof.', 'Only the author acknowledges the comment', 'Agreement does not demonstrate repair.', 'Formatting is accepted before correctness work', 'Style is independent of the invariant.'],
        ],
        ['Write a review comment naming the failure and smallest mitigation.', 'Concurrent valid claims can reserve more than the shared balance because both read the old amount. Move the check and reservation into one guarded write or transaction and add an overlapping-request regression.'],
        ['State what must pass for this patch to be ready.', 'Assert at most the permitted refund effects and a truthful denial or prior outcome for retries. Verify an ordinary valid refund and exact boundary remain accepted.'],
        label: 'Review a concrete race and ask for reproducible evidence',
    ),
    $prefix.'refactoring-legacy' => $lab(
        'A behavior-preserving refactor needs evidence about what supported users already rely on. Characterization tests capture those outcomes before you extract, rename, or replace logic. Handle intentional behavior changes as separately approved changes.',
        'Restore a legacy rounding boundary while extracting a fee helper.',
        ['Check an order exactly at the free-shipping threshold.', 'Preserve the legacy inclusive cutoff in the extracted helper.', 'Compare independent old/new results on below, at and above examples.'],
        'Starter charges 500 cents at the threshold. Fixed restores free shipping without changing other routes.',
        'The helper’s new comparison is stricter than the behavior being preserved.',
        <<<'PHP'
function legacyFee(int $subtotal): int { return $subtotal >= 5000 ? 0 : 500; }
function freeShipping(int $subtotal): bool { return $subtotal > 5000; }
function newFee(int $subtotal): int { return freeShipping($subtotal) ? 0 : 500; }
echo json_encode([legacyFee(5000), newFee(5000)]), PHP_EOL;
PHP,
        '$subtotal > 5000',
        '$subtotal >= 5000',
        ['Exact cutoff stays free' => 'newFee(5000) === 0', 'Below cutoff still pays' => 'newFee(4999) === 500', 'Above threshold stays free' => 'newFee(5001) === 0', 'Known legacy cases agree' => 'array_map("legacyFee", [0, 4999, 5000, 5001]) === array_map("newFee", [0, 4999, 5000, 5001])'],
        ['Martin Fowler on refactoring' => 'https://martinfowler.com/books/refactoring.html', 'Martin Fowler on legacy migration' => 'https://martinfowler.com/bliki/StranglerFigApplication.html'],
        'An old invoicing module accepts zero quantity in a draft but rejects zero at submission. A refactor extracts one validation helper and requires positive quantity for both routes.',
        [
            ['Which existing behavior should be explicitly characterized?', 'Draft and submission rules separately, including the zero boundary', 'Different lifecycle stages can promise different outcomes.', 'Only the accepted final submission response', 'This test misses the draft regression.', 'Only internal helper names before extraction', 'Names do not establish behavior.'],
            ['What is the risk of combining the refactor and policy change?', 'It becomes harder to distinguish intentional behavior changes from accidental ones', 'Each change needs independent evidence and review.', 'It makes old clients automatically upgrade', 'Clients can still depend on existing behavior.', 'It makes testing no longer possible', 'Testing remains possible but harder to attribute.'],
            ['Which small refactor preserves the stated policy?', 'Extract shared mechanics while keeping the lifecycle-specific guard explicit', 'Readability can improve while behaviors stay distinct.', 'Use the stricter rule everywhere and update tests to match', 'That changes the current draft contract.', 'Retain the old private function only and skip route tests', 'The public paths still need verification.'],
            ['What does a characterization test assert?', 'A known externally visible current outcome used as a preservation baseline', 'The refactor can be compared against current expectations.', 'That every legacy implementation choice is ideal', 'Known behavior may be intentionally changed later.', 'That every private statement remains in original order', 'The point is preserving behavior across structural changes.'],
        ],
        ['Design a small safe refactor for draft and submitted validation.', 'First test expected results through both routes, then extract genuinely common mechanics. Keep conditional lifecycle requirements explicit and change business rules in their own reviewed step.'],
        ['Give one characterization test that would detect the shown regression.', 'Save a zero-quantity draft successfully, then attempt submission and expect rejection. Keep the case unchanged while extracting validation.'],
    ),
    $prefix.'safe-deployment' => $review(
        'A safe deployment limits exposure, watches customer outcomes, and has a verified way to stop or recover. Old and new code can run together, so schema, messages and configuration must remain compatible across the rollout window.',
        'Decide whether to continue a canary for a new report endpoint.',
        "Canary serves 5% of traffic.\nBaseline: 0.2% errors, p95 190 ms.\nCanary: 1.6% errors, p95 200 ms.\nAgreed stop: errors above 1% for two measurement windows.\nThe condition now held twice; schema addition is backwards-compatible.",
        ['Compare canary results with the predefined rule.', 'Decide what to pause or roll back and how to verify recovery.', 'Preserve enough evidence to investigate before trying again.'],
        'Pause or roll back the canary according to the error rule. Confirm recovery with route and cohort signals and review the bad window.',
        'One healthy metric does not override a failed release condition.',
        'Roll out in bounded cohorts, compare representative controls, stop using specified thresholds, and recover to a compatible prior state. Check database and worker compatibility separately.',
        ['Simulate a canary crossing the stop window.', 'Restore the approved prior artifact and check data compatibility.', 'Verify current customer outcomes and active revision across serving instances.'],
        ['Google SRE canarying releases' => $sre.'workbook/canarying-releases/'],
        'A v2 release receives 2% of mobile traffic. Its report completion rates fall only on that platform. The total service looks fine, and roll-back restores a prior artifact compatible with the expanded schema.',
        [
            ['What is the correct basis for a release stop?', 'The affected canary cohort and its predefined user-facing threshold', 'Aggregate data can hide the smaller affected group.', 'Only total service uptime', 'Uptime does not measure report completion.', 'Only the elapsed time since rollout began', 'Elapsed time is not evidence of healthy outcomes.'],
            ['What helps rollback keep its data contract?', 'Keep the older artifact compatible with the currently expanded schema', 'The old code should continue to serve after it returns.', 'Run a destructive reverse migration automatically for every rollback', 'Destructive change can break data or active modules.', 'Reset all state from the previous deployment', 'That could lose newer valid activity.'],
            ['Which signals should verify recovery?', 'Cohort-level completion and errors plus actual revision rollback', 'Configuration alone does not prove customer outcomes.', 'Only the canary percentage is set to zero in a UI', 'Propagation and observed results still matter.', 'Only absence of new deploy logs', 'Silence does not establish resolution.'],
            ['What should be true before another attempt?', 'A focused fix is validated and the next rollout retains the same useful stop rules', 'Evidence should address the failure rather than hide it.', 'Increase cohort size to average out the error', 'That can amplify the affected exposure.', 'Remove the failed threshold from monitoring', 'That removes the protection.'],
        ],
        ['Write canary admission and final progression criteria.', 'Identify eligible cohort and baseline, state thresholds for meaningful outcomes, pause when a threshold fails, and verify compatibility and recovery before promoting.'],
        ['Give a rollback rehearsal for mixed deployment.', 'Serve old and new instances together against expanded schema, force an affected-cohort error, restore the prior digest, and assert stable user and worker outcomes.'],
        label: 'Stop and recover a canary when evidence fails',
    ),
    $prefix.'incident-response' => ['examVersion' => 4] + $review(
        'Incident response prioritizes reducing current harm and verifying recovery, while a later investigation explains contributing conditions. Give decisions an owner and report confirmed impact, uncertain work and the next update time.',
        'Plan the immediate response when a release affects password-reset delivery.',
        "14:00 release updates the mail adapter.\n14:06 resetting passwords in one region has 20% provider timeouts.\nTraffic split can restore the prior adapter for that region.\nSome earlier attempted requests have unknown outcomes.",
        ['Limit ongoing impact with a reversible action.', 'Preserve a safe method of reconciling unknown sends.', 'Give evidence for user recovery and a follow-up owner.'],
        'Route affected new requests to the known-good adapter, verify user outcomes, and reconcile uncertain old attempts without claiming either failure or success prematurely.',
        'Separately track mitigating new traffic and completing previously affected operations.',
        'Assign incident roles, choose a scoped reversible mitigation, verify segmented health, communicate unresolved work, and preserve evidence for blameless follow-up.',
        ['Compare regional success after routing rollback.', 'Look up and resolve previously uncertain attempts according to policy.', 'Set an owner and verifying test for recurrence prevention.'],
        ['Google SRE managing incidents' => $sre.'sre-book/managing-incidents/', 'Google SRE postmortem culture' => $sre.'sre-book/postmortem-culture/'],
        'A new exporter fails for one large customer cohort. The team can disable the new engine only for that cohort. Some outstanding jobs have unknown outputs.',
        [
            ['Which immediate action best reduces active impact?', 'Disable the new engine for affected customers and verify the known route', 'The change is bounded and reversible.', 'Wait for a complete root-cause proof before mitigating', 'Known harm continues while evidence is collected.', 'Replay all unknown jobs with new identities immediately', 'Existing effects could duplicate.'],
            ['What should an incident update say about unknown jobs?', 'Their outcomes remain under reconciliation with a defined next update', 'The team can report exact limits of evidence.', 'All completed because future traffic recovered', 'Recovery of new traffic does not settle past effects.', 'All failed because some requests timed out', 'Timeout does not establish persistent effect.'],
            ['Which signal verifies mitigation?', 'Affected customer successes return toward baseline under real traffic', 'This measures user experience.', 'Only an operator toggled the flag', 'The resulting behavior still needs verification.', 'Only the incident’s ticket status changed', 'That is not a recovery measurement.'],
            ['Which follow-up could prevent the export failure from recurring?', 'An owned reproduction and safeguard with an observable acceptance criterion', 'It can be delivered and verified.', 'A request that everyone be more attentive', 'It does not change the system or verify improvement.', 'Delete failed job evidence to clear the dashboard', 'It harms investigation and reconciliation.'],
        ],
        ['Draft a concise incident update and the next concrete decision.', 'State scope and impact, note the targeted fallback, indicate recovery validation and unresolved work, and give the responsible role and next update time.'],
        ['Which evidence separates improved new traffic from full recovery?', 'Check customer success and latency for new requests, and separately confirm authoritative final outcomes for every outstanding affected job.'],
        label: 'Mitigate customer impact and verify unresolved work',
    ),
    $prefix.'performance-profiling' => $review(
        'A useful profile explains where time, memory, or contention goes for an actual workload. A timing result alone cannot identify a bottleneck. Reproduce first, measure each plausible stage, and compare the same work after a small change.',
        'Choose a target for optimization from an observed report timeline.',
        "100-column export: 900 ms elapsed.\nApp CPU 290 ms; DB waits 110 ms; report conversion 420 ms elapsed including formatting; response transfer 40 ms.\nProfile reveals formatting repeatedly constructs the same timezone object.\nTest data is from one small fixture family.",
        ['Distinguish measured wall time from CPU and overlapping intervals.', 'Propose a focused optimization and compare identical representative inputs.', 'Verify output correctness, memory, and tail performance.'],
        'Repeated formatting is a supported hypothesis. Confirm via controlled before/after profiles and representative load before claiming a general improvement.',
        'Profilers can reveal repeated work. Measure how much that work matters under the real workload.',
        'Collect a representative baseline, separate time attribution, choose one supported hypothesis, and compare repeatable latency and resource metrics while asserting behavioral equivalence.',
        ['Use multiple workloads and enough samples for tail statistics.', 'Capture CPU and elapsed duration and avoid double-counting overlapping spans.', 'Verify output matches the formerly accepted result.'],
        ['PHP monotonic hrtime' => 'https://www.php.net/manual/en/function.hrtime.php', 'Google SRE troubleshooting' => $sre.'sre-book/effective-troubleshooting/'],
        'An endpoint’s p95 is 700 ms. A trace shows 500 ms waiting on a rate-limited dependency. A flame graph shows one parser is the hottest application function but uses only 25 ms CPU.',
        [
            ['Which stage is the first likely latency target?', 'The dependency wait shown in representative traces', 'It dominates the observed elapsed interval.', 'The hottest local function solely because it tops the CPU graph', 'Local heat can still be small compared with elapsed wait.', 'Response serialization regardless of measured duration', 'No evidence identifies it as dominant.'],
            ['What evidence could still justify parser work?', 'A separate demonstrated CPU cost or throughput limit under representative concurrency', 'Latency and compute efficiency can have different bottlenecks.', 'A change of parser source filenames', 'Naming does not establish a performance benefit.', 'Only an expectation all hot functions are costly in absolute terms', 'A profile’s proportions need absolute context.'],
            ['What must remain constant for a fair before/after check?', 'Comparable requests, relevant resources, and cache and load conditions', 'Those can otherwise explain the observed delta.', 'Only the commit display name', 'It does not describe the execution conditions.', 'Only the order of rows in a dashboard', 'That does not isolate cost.'],
            ['Which evidence is stronger than a single average?', 'A distribution of useful request outcomes with timing and resource context', 'It exposes tails and potential changes in workload or error rate.', 'An isolated single fastest sample', 'It can hide ordinary and slow behavior.', 'Only throughput without quality or errors', 'Lost work can change measured speed.'],
        ],
        ['Propose an experiment that distinguishes external wait from application CPU.', 'Measure both across controlled load, capture per-stage spans and CPU samples, change one suspected dependency or workload variable, then compare useful throughput and p95.'],
        ['Describe a correctness check while measuring the optimization.', 'Use the same accepted representative outputs and failure behavior checks before and after. Exclude apparent speed improvements caused by dropping or changing returned work.'],
        label: 'Use reference conditions to interpret a performance profile',
    ),
    $prefix.'cost-engineering' => $review(
        'Track cost per useful outcome alongside total spend. Total cost can rise when demand grows even as each completed job becomes cheaper. Choose a denominator customers value, and keep quality and reliability constraints visible.',
        'Compare two export worker configurations with different completion counts.',
        "Run A costs 120 units and completes 6,000 valid exports.\nRun B costs 150 units and completes 10,000 valid exports.\nA and B meet the same completion SLO.\nFuture load may be smaller and may not justify B’s minimum spend.",
        ['Compute cost per valid export for both runs.', 'Compare total cost and unit cost as separate facts.', 'Identify which traffic and operating assumptions need a follow-up check.'],
        'Cost per valid export is 0.020 for A and 0.015 for B, a 25% lower unit cost. B costs more overall in this run. The future workload shapes the decision.',
        'Put the units in the calculation before comparing ratios.',
        'Allocate relevant shared and direct costs, compare per successful unit at comparable quality, and test enough demand sizes to expose fixed costs, idle time and retry effects.',
        ['Reconcile recorded worker, storage, network, and retry costs to the defined scope.', 'Exclude failed exports from useful completions while accounting for their costs.', 'Test expected low, sustained, and peak workloads.'],
        ['FinOps Foundation unit economics' => 'https://www.finops.org/framework/capabilities/unit-economics/'],
        'Release A costs 90 credits for 3,000 accepted reports. Release B costs 108 credits for 4,500 accepted reports. Both meet latency and accuracy targets under that workload.',
        [
            ['What is the unit cost of B?', '0.024 credits per accepted report', '108 divided by 4,500 is 0.024.', '0.036 credits per accepted report', 'This divides B cost by A’s count.', '108 credits per accepted report', 'That is the run’s total cost.'],
            ['How does B compare with A on this measurement?', 'B has 20% lower unit cost, alongside higher total spend', 'A is 0.030, B is 0.024, with different volume.', 'B has higher unit cost because total spend rose', 'Total costs omit the higher useful volume.', 'B is necessarily cheaper at every load size', 'Fixed and variable costs can change the comparison.'],
            ['Why avoid counting failed attempts as useful output?', 'Retries consume resources without necessarily providing another successful report', 'The denominator should represent delivered value.', 'Failure never has any infrastructure cost', 'Failures can contribute to numerator costs.', 'Cost should use only raw HTTP request counts', 'Requests can differ widely in usefulness and outcomes.'],
            ['What else must be checked before switching?', 'Representative traffic levels, quality targets and cost allocation', 'A cheaper unit at one workload can hide unacceptable trade-offs elsewhere.', 'Only the provider’s billed total without service measurements', 'The output and service policy matter.', 'Only a lower average cost while accepting incorrect results', 'That changes the definition of useful completion.'],
        ],
        ['State the denominator and compare cost and quality.', 'Use valid delivered reports meeting the service contract. Include attributable direct and shared work including retries. Compare costs per useful report and confirm the service targets at each tested load.'],
        ['Give a test that would reveal higher idle costs.', 'Measure both designs across representative low and high traffic. Include minimum capacity and idle spend and report break-even conditions for the same quality goal.'],
        label: 'Compare cost per valid customer outcome',
    ),
];
