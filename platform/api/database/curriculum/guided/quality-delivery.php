<?php

$lab = require __DIR__.'/support/design-lab.php';
$review = require __DIR__.'/support/artifact-exercise.php';
$testing = ['Laravel testing' => 'https://laravel.com/docs/12.x/testing'];

return [
    '34-0' => $lab(
        'A property describes behavior over a family of inputs. Sorted output is one property of merge; preserving input multiplicity is another. A useful property suite checks both, including empty lists and duplicate values.',
        'Find a missing property in a merge test that accepts duplicate loss.',
        ['Run the starter with sorted inputs that share a repeated value.', 'Add an independent frequency comparison to the property suite.', 'Verify the bad result is now rejected while a correct merge passes.'],
        'Starter says the deduplicated result is valid because it is sorted. The repaired property detects missing occurrences.',
        'Count each input value rather than only comparing the set of value names.',
        <<<'PHP'
function validMerge(array $left, array $right, array $result): bool
{
    $sorted = $result;
    sort($sorted);
    return $result === $sorted;
}
$left = [1, 2, 2];
$right = [2, 3];
echo validMerge($left, $right, [1, 2, 3]) ? 'accepted' : 'rejected', PHP_EOL;
PHP,
        'return $result === $sorted;',
        'return $result === $sorted && array_count_values($result) == array_count_values([...$left, ...$right]);',
        ['Lost duplicates rejected' => '!validMerge($left, $right, [1, 2, 3])', 'True merge accepted' => 'validMerge($left, $right, [1, 2, 2, 2, 3])', 'Unsorted result rejected' => '!validMerge($left, $right, [3, 2, 2, 2, 1])', 'Empty input identity' => 'validMerge([], [], [])'],
        ['Hypothesis project documentation on property-based tests' => 'https://hypothesis.readthedocs.io/en/latest/', 'PHP array_count_values' => 'https://www.php.net/manual/en/function.array-count-values.php'],
        'A merge function combines two sorted integer lists while keeping all entries. A proposed property checks that output is sorted. A faulty implementation emits sorted distinct values only.',
        [
            ['Which additional property kills this defect?', 'Output has the combined frequency of every input value', 'Distinct-only output drops occurrence counts.', 'Output has no values less than the smallest input', 'Deduplication can satisfy that.', 'Output is deterministic on an empty input', 'Empty input contains no duplicates.'],
            ['Why preserve both properties?', 'A shuffled correct multiset and a sorted wrong multiset should both fail', 'Each property detects a different defect.', 'One property automatically implies the other', 'Sorting and multiplicity are independent.', 'Properties only work for a written example', 'They can be evaluated across generated valid inputs.'],
            ['Which input generator stresses multiplicity?', 'Generate sorted lists from a small value range with repeated values', 'Collisions and duplicates occur often.', 'Always generate values from disjoint ranges', 'That misses shared duplicates.', 'Generate only empty lists', 'It tests one boundary only.'],
            ['What is the value of shrinking a failing case?', 'It finds a smaller counterexample that is easier to inspect', 'The relevant violation can become clearer.', 'It guarantees all large cases now pass', 'The defect remains until fixed.', 'It replaces the requirement with the failing output', 'The counterexample should be judged against the same property.'],
        ],
        ['Name two independent properties and an edge case for merge.', 'Require nondecreasing order and exact preservation of occurrence frequencies. Also check that merging any sorted input with empty returns that sorted input.'],
        ['Give a minimal counterexample for a distinct-only implementation.', 'Merge [2] and [2]. The required result is [2,2]. The sorted output [2] violates multiplicity despite meeting ordering.'],
    ),
    '34-1' => $review(
        'A stub supplies a controlled result. A spy records what was called. A fake implements behavior suitable for tests. Choose the double around a boundary with needed control and verify real integrations separately where the fake cannot provide evidence.',
        'Test receipt handling with a deterministic external mail provider while observing actual local persistence.',
        "Workflow stores a receipt and then calls a mail provider.\nTests must verify stored receipt data and whether a send was attempted.\nProvider reports accepted or temporary failure.\nStaging can run a separate provider sandbox smoke test.",
        ['Keep the real persistence boundary for the storage claim.', 'Choose a controlled provider fake or spy for the call claims.', 'Describe what the separate sandbox test should verify.'],
        'The test checks the real resulting receipt and records the intended provider call without depending on network behavior.',
        'If the claim is about persisted data, replacing the entire repository can hide that behavior.',
        'Use real application persistence for receipt outcomes and a provider boundary double for deterministic success or errors. Assert stable outgoing data only when part of the contract.',
        ['Verify a real local row is stored with the expected identity.', 'Use the double to return timeout and check the recorded delivery status.', 'Run a separate integration check for provider contract and credential configuration.'],
        $testing + ['Laravel mocking and fakes' => 'https://laravel.com/docs/12.x/mocking'],
        'A billing service must persist an attempt and send a request to a gateway. A test mocks the controller, repository, and gateway, then checks only a successful status.',
        [
            ['Which boundary should stay real to verify durable attempt state?', 'The application persistence path', 'A configured repository mock cannot establish a committed row.', 'Only the gateway simulator', 'Gateway results do not test local persistence.', 'Only the template engine', 'Rendering does not commit an attempt.'],
            ['What double helps verify outgoing gateway data?', 'A recording spy or a fake with request capture', 'It makes calls and arguments observable.', 'A constant stub with no inspection', 'It may return success without checking outbound data.', 'A mock of the calling controller itself', 'It can bypass the flow being tested.'],
            ['What separate test checks provider agreement?', 'A sandbox or provider contract verification with representative inputs', 'The local double can drift from the actual provider contract.', 'Repeat the mocked test under a different filename', 'Its modeled behavior did not change.', 'Assert internal helper call counts', 'Those do not verify the upstream integration.'],
            ['Which assertion is most stable across a refactor?', 'The stored outcome and required outward request remain correct', 'These are observable contracts.', 'Every private helper runs in the same order', 'Internal sequencing can change while keeping behavior.', 'Every variable retains its old name', 'Names are outside the contract.'],
        ],
        ['Allocate claims to the feature test and provider verification.', 'Verify local persistence and application outcome through the real flow with a controlled provider double. Use separate contract or sandbox verification for provider compatibility.'],
        ['Describe a meaningful temporary-failure test.', 'Make the fake return the expected temporary failure. Verify the stored attempt and retry state, and capture any request identity required on later attempts.'],
        label: 'Choose explicit boundaries for test doubles',
    ),
    '34-2' => $review(
        'A reproducible build can produce bit-identical artifacts from the same source, instructions, and relevant environment. Artifact promotion is a separate guarantee: deploy the artifact already tested, identified by digest.',
        'Investigate a production image that differs from the image tested in staging.',
        "CI built and tested digest sha256:aaa.\nStaging ran sha256:aaa.\nProduction rebuilt the same commit with a floating base image tag and published sha256:bbb.\nPipeline reports both as version v1.4.",
        ['Identify what can cause the digest drift.', 'Change the release plan to promote the tested digest.', 'Define independent checks for build reproducibility and artifact provenance.'],
        'Production runs the tested digest. An independent rebuild test checks whether pinned inputs and deterministic outputs reproduce it.',
        'The commit and display version do not prove two artifacts contain the same bytes.',
        'Build once for promotion, verify and attest the immutable artifact, and deploy by digest. Pin material inputs and investigate unstable files, timestamps, and environment so a separate rebuild can reproduce the image.',
        ['Compare tested and deployed immutable digests.', 'Build the same release independently with controlled inputs and compare outputs.', 'Capture provenance and demonstrate a rollback to a retained digest.'],
        ['Reproducible Builds definition' => 'https://reproducible-builds.org/docs/definition/', 'GitHub artifact attestations' => 'https://docs.github.com/en/actions/concepts/security/artifact-attestations'],
        'A frontend bundle is built from a commit in CI, then rebuilt in production from the same commit. A package was resolved from a floating dependency version on the second build.',
        [
            ['What guarantees deployment uses the tested artifact?', 'Promote the verified immutable digest from CI', 'The bytes are pinned across environments.', 'Rebuild from the same branch name', 'The branch and resolved inputs can change.', 'Reuse the display version only', 'A label can point to a different artifact.'],
            ['What change improves repeatable independent builds?', 'Pin dependencies and relevant inputs and remove sources of nondeterministic output', 'Independent builders must use matching material inputs and processes.', 'Generate a different timestamp inside every artifact intentionally', 'That can change byte output each time.', 'Omit source version information entirely', 'Source identity is a key material input.'],
            ['What does an artifact attestation help establish?', 'Verifiable claims about how the artifact was produced', 'It provides provenance under the verification policy.', 'That all functional tests always pass', 'Attestation and functional correctness are different evidence.', 'That any later rebuild automatically has the same bytes', 'Reproducibility requires a separate comparison.'],
            ['Which rollback check is strongest?', 'Deploy a previously verified retained digest and verify runtime identity', 'It recovers the actual known artifact.', 'Rebuild on the rollback branch using current floating inputs', 'The rebuilt bytes may differ.', 'Change the version label without redeploying', 'The running contents remain unchanged.'],
        ],
        ['Describe a build, verify, and deploy pipeline for immutable artifacts.', 'Build in a controlled CI environment, test and attest the resulting digest, and promote the same bytes to each environment without rebuilding. Keep previous verified digests for rollback.'],
        ['How do you detect nondeterminism even though promotion is safe?', 'Independently build identical recorded inputs, compare artifact outputs and digests, then inspect differences if the builds diverge.'],
        label: 'Trace the deployed artifact back to CI',
    ),
    '34-3' => $review(
        'An expand-and-contract rollout preserves compatibility while clients move between old and new representations. Decide how mixed versions write, when data is complete enough to switch reads, and when removal becomes irreversible for an older release.',
        'Plan a rolling change from full name to structured name fields.',
        "v1 writes full_name.\nv2 wants given_name and family_name.\nSome legacy names cannot be split reliably.\nOld web and job workers run during rollout.\nThe old application must remain usable until the rollback window closes.",
        ['List compatibility requirements for both old and new writers.', 'Choose a policy for names that cannot be converted automatically.', 'Name verification and retention criteria before removing full_name.'],
        'The expanded schema preserves original data, old and new clients can coexist with defined behavior, and uncertain names follow a visible exception path.',
        'Do not infer that backfill can always convert a field with enough accuracy for customer data.',
        'Expand first, preserve legacy writes through a compatible transition, backfill known cases under safe concurrency, verify fallback and rollback, and remove the old field only after dependent versions are gone.',
        ['Run the old and new versions against the expanded schema.', 'Verify ambiguous names remain recoverable and recent edits are not overwritten.', 'Rehearse rollback and check dependency removal before cleanup.'],
        ['Martin Fowler on parallel change' => 'https://martinfowler.com/bliki/ParallelChange.html', 'Laravel database migrations' => 'https://laravel.com/docs/12.x/migrations'],
        'A product moves from a single status_label to a code. Unknown legacy labels cannot be reliably mapped. Old workers still write labels during updates.',
        [
            ['What is the safer first schema stage?', 'Add the code while preserving the label expected by deployed versions', 'Mixed old and new versions still operate.', 'Drop the existing column before rolling out v2', 'Old workers would fail.', 'Make every unknown label map to a confirmed success', 'That corrupts business state.'],
            ['How should ambiguous historical values be handled?', 'Preserve source data and follow an explicit fallback or remediation policy', 'The migration cannot assume meanings it does not know.', 'Delete them quietly', 'That changes history without defining a policy.', 'Pick a different valid code for every run', 'Nonrepeatable choices make verification harder.'],
            ['Which condition belongs before switching all reads?', 'Verify data coverage and fallback behavior for converted and unconverted records', 'The read contract must hold for both classes.', 'Only check that the new migration file exists', 'That does not establish correct data.', 'Check one new code value in a fresh empty instance', 'It misses historical data and old writers.'],
            ['When can cleanup remove the old label?', 'After no live or approved rollback path still needs it', 'Removing it changes compatibility with old versions.', 'As soon as one v2 process starts', 'Other deployed processes can remain.', 'When the old column has a short name', 'Naming does not set rollout safety.'],
        ],
        ['Outline a migration strategy with an exception path.', 'Expand without removing existing fields, synchronize or preserve legacy writes, backfill safely with explicit exceptions, verify both representations, switch readers, and remove the legacy field after the rollback window.'],
        ['What tests establish compatibility during the mixed period?', 'Run old and new clients with representative old, new, and ambiguous data. Exercise writes during backfill, state comparisons, and rollback against the expanded schema.'],
        label: 'Verify mixed-schema rollout behavior',
    ),
    '34-4' => $lab(
        'Line coverage shows that code ran. Mutation testing changes behavior in a small way and reruns tests to see whether assertions detect the change. A surviving mutation can expose missing boundaries or a weak oracle.',
        'Strengthen a test suite that cannot distinguish `>=` from `>`.',
        ['Run correct and mutated threshold policies against the starter suite.', 'Add an exact-equality example to the acceptance data.', 'Verify both the original passes and the mutation is rejected.'],
        'Starter accepts both policies. Fixed accepts the original and kills the strict-comparison mutation.',
        'Inputs well below and above a threshold can execute the line without distinguishing equality behavior.',
        <<<'PHP'
$correct = fn (int $score): bool => $score >= 60;
$mutant = fn (int $score): bool => $score > 60;
$examples = [20 => false, 75 => true];
function acceptsSuite(callable $rule, array $examples): bool
{
    foreach ($examples as $score => $allowed) {
        if ($rule($score) !== $allowed) { return false; }
    }
    return true;
}
$baselinePass = acceptsSuite($correct, $examples);
$mutantPass = acceptsSuite($mutant, $examples);
echo json_encode([$baselinePass, $mutantPass]), PHP_EOL;
PHP,
        '$examples = [20 => false, 75 => true];',
        '$examples = [20 => false, 60 => true, 75 => true];',
        ['Correct code passes' => '$baselinePass', 'Mutant is caught' => '!$mutantPass', 'Equality oracle is present' => 'array_key_exists(60, $examples) && $examples[60] === true', 'Both ordinary branches remain verified' => '$examples[20] === false && $examples[75] === true'],
        ['Infection PHP mutation testing documentation' => 'https://infection.github.io/guide/'],
        'An upload limit accepts up to and including 5 MiB. Tests assert that 1 MiB passes and 8 MiB fails. A mutation changes `<=` to `<`.',
        [
            ['Which extra example distinguishes the correct expression?', 'Exactly 5 MiB must pass', 'The original and the strict mutant disagree on equality.', 'Exactly 8 MiB fails', 'Both reject that size.', 'Exactly 1 MiB passes', 'Both accept that size.'],
            ['Why can the mutation survive with full line coverage?', 'The exercised inputs produce identical results for both expressions', 'Coverage tracks executed lines, not assertion sensitivity.', 'The code line was never executed', 'It can be executed for both existing cases.', 'Mutation testing only checks whitespace', 'This mutation changes semantics.'],
            ['What does a killed mutation establish?', 'The suite can detect that particular behavior change', 'A targeted behavior was asserted.', 'Every possible defect is now detectable', 'A finite set of mutations does not prove all behavior.', 'The tests cannot have false positives', 'A mutation score alone does not validate all oracles.'],
            ['How should an equivalent mutation be handled?', 'Determine whether it can change observable behavior under the contract', 'A semantically equivalent change need not have a distinguishing input.', 'Always write brittle internal assertions to make it fail', 'That can couple tests to irrelevant details.', 'Delete all boundary tests', 'Those can still detect real changes.'],
        ],
        ['Explain the coverage versus sensitivity evidence for this limit.', 'Current inputs execute the comparison, but both variants agree away from equality. Add the independently expected equal limit so the changed observable result fails.'],
        ['Give a manual mutation rehearsal for this rule.', 'Run the original against below, equal, and above sizes. Temporarily use the strict comparison and confirm equality fails, then restore the intended rule.'],
    ),
];
