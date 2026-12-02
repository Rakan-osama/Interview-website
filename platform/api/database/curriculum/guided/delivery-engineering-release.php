<?php

$review = require __DIR__.'/support/artifact-exercise.php';

return [
    'se:delivery:7' => $review(
        'A rolling deployment replaces instances in batches. Blue/green keeps two environments and switches traffic between them. A canary exposes a small cohort first and compares its outcomes with the current release before expanding.',
        'Use a failing cohort to stop an unsafe rollout and preserve a route back to the old application.',
        "Control: 95,000 checkouts, 95 errors (0.10%).\nCanary: 5,000 checkouts, 150 errors (3.00%).\nGate: after >= 2,000 canary requests, stop if canary exceeds control by > 0.5 percentage points.\nRelease migration already dropped the address column read by the previous app.",
        ['Calculate the error rate gap in percentage points.', 'Decide whether the pipeline should expand traffic.', 'Replace the destructive migration with steps that allow both versions to run.'],
        'The gap is 2.90 percentage points, so stop expansion. An additive migration and delayed cleanup preserve the previous version’s ability to serve.',
        'Compare rates by version, and consider what returning traffic to the previous version actually needs.',
        'Pause rollout and assess database compatibility before moving traffic back. For the next release, add the replacement field, keep reads and writes compatible, backfill and measure coverage, and remove the old field in a separate release after the rollback window.',
        ['The gate fails on this sample even if the pooled error rate appears acceptable.', 'Both app versions can use the same schema during rollout.', 'Rollback rehearsal redirects traffic and exercises checkout on the prior version.'],
        ['Google SRE canarying releases' => 'https://sre.google/workbook/canarying-releases/'],
        "Control has 18 failures / 9,000 requests. Canary has 9 / 1,000. Stop after at least 800 canary requests if the gap is over 0.4 percentage points. A new writer still populates both old and new fields.",
        [
            ['What should the rollout controller do with this cohort?', 'Stop expansion because the gap is 0.7 percentage points.', 'The sample minimum is met and the threshold exceeded.', 'Expand because the fleet rate is 0.27%.', 'The aggregate hides the canary regression.', 'Wait until the control also exceeds the canary rate.', 'That is unrelated to the configured stop condition.'],
            ['What makes the previous reader safer during the rollback window?', 'The new writer keeps its required old field populated.', 'Shared data stays readable by both versions.', 'The canary is only ten percent of traffic.', 'Small exposure alone does not preserve compatible data.', 'The registry keeps the previous image tag.', 'The old image also requires a usable schema.'],
            ['What does blue/green switching require here?', 'A compatible shared database or an explicit data cutover plan.', 'Switching traffic does not undo database changes.', 'Dropping the old column during the switch.', 'That can break the old environment on rollback.', 'Exactly ten percent traffic forever.', 'That is not the defining behavior of blue/green.'],
            ['Why check each cohort against a contemporaneous control?', 'Shared external disturbances can affect both versions.', 'Comparing at the same time helps isolate release-specific change.', 'A control guarantees identical user traffic in every experiment.', 'Cohort selection still matters.', 'Canaries only work when there are no production errors.', 'They rely on differences that the policy can detect.'],
        ],
        ['State when a rollout controller should hold versus stop for this policy.', 'Hold while the canary has fewer than 800 requests. Stop once it has enough observations and exceeds the gap threshold. Record both sample sizes and rates.'],
        ['Describe a rollback rehearsal that exercises the data path.', 'Write sample records through the new app, direct traffic back to the prior app, and verify it can read them and complete a checkout. Keep both fields present during the exercise.'],
        label: 'Calculate a canary gate and verify the rollback path',
    ),
    'se:delivery:8' => $review(
        'An Actions workflow starts on an event. A job runs steps on its own runner. Files from an earlier step can be used by later steps in the same job. A different job needs an explicit handoff.',
        'Fix a build and test workflow that assumes job order and shared files.',
        <<<'YAML'
on: [pull_request]
jobs:
  build:
    runs-on: ubuntu-latest
    steps:
      - run: mkdir dist && printf 'fixture' > dist/app.txt
  verify:
    runs-on: ubuntu-latest
    steps:
      - run: test -s dist/app.txt
YAML,
        ['Explain the missing file even if build finishes first.', 'Gate verify on build with a job dependency.', 'Add a file handoff with the same artifact name on both jobs.'],
        'verify begins after successful build and reads the exact build artifact for that workflow run.',
        'A declared dependency controls order. The runner workspace still belongs to its job.',
        'Add an upload-artifact step after the build with name app and path dist/. Set needs: build on verify, then download the artifact named app into dist/ before testing dist/app.txt.',
        ['Confirm the workflow graph shows verify depending on build.', 'Compare a checksum from the producing job with the downloaded file.', 'Break the build deliberately in a test branch and confirm the default verify job cannot pass.'],
        ['GitHub jobs in a workflow' => 'https://docs.github.com/en/actions/using-jobs/using-jobs-in-a-workflow', 'GitHub workflow artifacts' => 'https://docs.github.com/en/actions/concepts/workflows-and-actions/workflow-artifacts'],
        "compile and evaluate are jobs in the same push run. compile creates report.json. evaluate needs the file and the originating build identity. It currently only declares needs: compile.",
        [
            ['What guarantee does needs: compile provide by default?', 'evaluate waits for successful completion of compile.', 'needs expresses job dependencies and failure gating.', 'The runner filesystem is shared after compile.', 'Job ordering does not share files.', 'evaluate checks out the branch as the last step of compile.', 'Checkout is independent of needs.'],
            ['Which handoff should carry report.json itself?', 'Upload and download a workflow artifact in the same run.', 'Artifacts transfer files across jobs.', 'Set a shell environment variable pointing to the compile path.', 'The path belongs to the first runner.', 'Set the second runner’s label equal to the first.', 'The label does not establish shared filesystem identity.'],
            ['Which handoff fits a short build identifier?', 'A step output mapped to a job output and read through needs.', 'A small scalar fits the outputs interface.', 'A local variable assigned in compile with no output mapping.', 'It ends with that shell process.', 'The workspace path as the build identifier.', 'That is a path convention, not a build identity.'],
            ['What evidence differentiates artifact verification from rebuilding?', 'The receiver compares the file digest with the producer’s recorded digest.', 'It checks identity of bytes from the first job.', 'The two jobs run the same tool name.', 'The tool can produce different bytes.', 'Both jobs finish with exit status zero.', 'Exit status alone does not establish identity.'],
        ],
        ['Repair the workflow for a generated JSON report and identify the two contracts.', 'Declare needs for successful ordering. Upload the report from compile and download it in evaluate for byte transfer. Pass the expected digest or build identifier as a job output.'],
        ['How would you exercise the failure branch of this workflow?', 'Make compile exit with an error in a fixture run and check evaluate is skipped or fails closed. Then restore compile and confirm evaluate actually reads and validates the downloaded report.'],
        label: 'Connect isolated CI jobs with explicit dependencies and outputs',
    ),
    'se:delivery:9' => $review(
        'A dependency cache speeds repeat work and can miss at any time. A release artifact is an output selected for deployment. Building again from the same commit can produce different bytes because inputs or tooling may differ.',
        'Change a deployment from rebuild-per-environment to promoting the tested package.',
        "Run 418 builds checkout.tgz with sha256 A and stages it.\nProduction checks out the same commit and builds it again, producing sha256 B.\nThe jobs share a dependency cache keyed only by branch.",
        ['Decide which digest production may deploy under an exact-promotion rule.', 'Write a cache key that captures the important dependency inputs.', 'Make deploy fail closed if the approved artifact is missing or mismatched.'],
        'Production deploys the approved bytes with digest A. A cache miss only slows dependency installation.',
        'A cache entry is an optimization. The approved artifact has its own durable identity and retention policy.',
        'Build once, store the artifact in an appropriately retained authenticated store, and record its digest and run identity. Test that artifact in staging and deploy by the approved digest. Cache dependency downloads using OS, tool or runtime version, and lockfile hash.',
        ['Compare recorded digest, staging bytes, and production bytes.', 'Repeat the build with no cache and verify it still resolves the lockfile.', 'Provide an incorrect digest to a test deployment and verify rejection before any rollout.'],
        ['GitHub dependency caching' => 'https://docs.github.com/en/actions/concepts/workflows-and-actions/dependency-caching', 'GitHub workflow artifacts' => 'https://docs.github.com/en/actions/concepts/workflows-and-actions/workflow-artifacts'],
        "Build 711 produced package digest X. Staging validated X. A second build of the same commit produced Y. The dependency cache has expired and the store still retains X.",
        [
            ['Which deployment satisfies the exact-promotion requirement for build 711?', 'Retrieve the retained artifact and confirm digest X.', 'X identifies the package that passed staging.', 'Deploy Y because its commit is the same.', 'The bytes are different.', 'Warm the cache again and deploy the newest package.', 'Cache state is unrelated to approval.'],
            ['What should happen on the next dependency cache miss?', 'Install from locked inputs and continue if verification succeeds.', 'Correctness survives an empty cache.', 'Skip dependency installation and use a global workspace cache.', 'That can silently change inputs.', 'Treat the most recent cache restored by prefix as the deployed package.', 'A dependency cache is not an approved release artifact.'],
            ['Which input should participate in the PHP dependency download cache key?', 'The Composer lockfile hash, along with platform and tool identity.', 'Dependency changes and relevant environment changes get separate keys.', 'Only a timestamp that changes during every step.', 'It prevents useful reuse.', 'Only the release approver’s username.', 'That does not describe dependency inputs.'],
            ['What should the deploy job do if the expected digest disagrees with the download?', 'Block deployment and investigate the identity mismatch.', 'The approval applies to different bytes.', 'Accept it if the downloaded archive opens.', 'A readable archive may still be different.', 'Rewrite the recorded digest after deployment.', 'That removes the prior verification boundary.'],
        ],
        ['Explain how to build once when staging and production use different runtime settings.', 'Keep runtime settings external to the package. Promote the same digest while supplying each environment’s configuration through its runtime deployment mechanism.'],
        ['Compare evidence for a cache hit with evidence for promoted bytes.', 'A cache log says installation inputs were reused. The approval record and measured hashes at staging and deploy identify the exact artifact.'],
        label: 'Promote one verified artifact across environments',
    ),
    'se:delivery:10' => $review(
        'A useful quality gate ties a required check to a failure customers would feel. Checks at different boundaries answer different questions. A unit test can validate math while an integration test verifies how a real database commits the result.',
        'Catch duplicate charges with a targeted test and prevent the pipeline from treating failures as green.',
        "Risk: duplicate idempotency key can create two charges.\nCI: lint passes, PHPUnit unit suite passes, coverage 95%.\nConcurrent integration suite exits 1 but has continue-on-error: true.\nBranch protection requires only lint and unit.",
        ['Select an integration assertion about durable side effects.', 'Make the integration failure block merge.', 'Exercise the check with an intentionally defective implementation in a test branch.'],
        'Two concurrent requests with the same key lead to one durable charge. If the integration check observes two effects, the required check fails.',
        'An HTTP reply count can differ from the number of committed business effects.',
        'Run an integration test against the supported database with simultaneous requests. Assert one committed charge and correct replay behavior. Remove continue-on-error for the gate, require the named check, and surface reproducible failure logs.',
        ['The current defective build fails the new required check.', 'After the fix, repeated runs confirm a single committed charge.', 'An infrastructure setup error also prevents an unverified green result.'],
        ['GitHub required status checks' => 'https://docs.github.com/en/repositories/configuring-branches-and-merges-in-your-repository/managing-protected-branches/about-protected-branches'],
        "A webhook persists receipts by event ID. Sequential tests are green. The same event delivered concurrently creates two inbox records against PostgreSQL. The pipeline allows the failing integration job.",
        [
            ['Which invariant should this integration gate assert?', 'One durable inbox record per event ID after overlapping deliveries.', 'It targets the observed concurrency defect.', 'Exactly two distinct HTTP response bodies.', 'Responses do not establish the persistence invariant.', 'Exactly ten percentage points of added test coverage.', 'Coverage does not encode the failure.'],
            ['What pipeline change makes the observed regression block integration?', 'Require the named integration check and propagate its failure.', 'Both branch policy and exit status must enforce the gate.', 'Upload its logs while keeping continue-on-error.', 'The check can still be green.', 'Add a comment to the pull request describing the risk.', 'That depends on manual enforcement.'],
            ['Which test storage is most appropriate for the observed race?', 'An isolated real PostgreSQL instance with representative constraints.', 'Locking and uniqueness need the actual database semantics.', 'An array in each test process.', 'Separate arrays cannot demonstrate shared transaction behavior.', 'A mock that always reports the operation succeeded.', 'The result is assumed rather than exercised.'],
            ['What should happen when the database fixture fails to initialize?', 'The required check fails and reports the fixture error.', 'The invariant could not be verified.', 'The check passes because it ran zero tests.', 'That creates a misleading green result.', 'Skip the check based only on unit coverage.', 'The unit suite does not exercise the database boundary.'],
        ],
        ['Write a test outline for the overlapping delivery case.', 'Use two independent clients, synchronize their start or critical point, send the same event ID, and query the real database after completion. Assert one durable row and expected replay behavior.'],
        ['How do you prove that the rule itself is enforced?', 'Run the known-defective fixture through a disposable PR. Confirm the named check fails, the failed PR cannot merge, and the corrected fixture clears the same gate.'],
        label: 'Create a quality gate that fails on a real concurrency defect',
    ),
    'se:delivery:11' => $review(
        'A pull request can propose code and can change what its tests execute. Treat that code as untrusted until it crosses the repository’s review boundary. Separate that execution from jobs holding deployment credentials.',
        'Turn a broad CI permission design into test-only PR jobs and narrowly authorized release jobs.',
        "Workflow design notes\n- A PR test job can execute contributed source.\n- All jobs request contents: write and id-token: write.\n- A persistent self-hosted runner handles both PR tests and production deploys.\n- Cloud policy accepts the repository name alone.",
        ['Identify every capability the PR test job actually needs.', 'Separate runner trust and credentials at the job boundary.', 'Bind the cloud role to the approved deployment identity.'],
        'The PR job can run tests with read-only content access on an isolated runner. Only the trusted, approved deployment job can obtain a narrowly scoped release identity.',
        'Check both what the workflow can request and what the credential provider is willing to issue.',
        'Use pull_request for unprivileged contributed-code tests on isolated runners with read-only contents and without secrets or OIDC. Use a protected deployment workflow and environment approval, grant id-token: write only to that job, and enforce the expected OIDC issuer, audience and subject conditions in cloud policy. Pin third-party actions to reviewed full commit SHAs.',
        ['Inspect effective job permissions and confirm the PR job has no release credentials.', 'Exercise rejected cloud authorization for an unapproved test identity in a test environment.', 'Confirm an approved deployment acquires only the scoped role and records its release identity.'],
        ['GitHub Actions secure use reference' => 'https://docs.github.com/en/actions/reference/security/secure-use', 'GitHub OpenID Connect overview' => 'https://docs.github.com/en/actions/concepts/security/openid-connect'],
        "An external PR changes application tests. The proposed pipeline uses one runner pool for PR and deployment. Only the production job needs cloud access, and deployment is restricted to the production environment.",
        [
            ['Which permission set fits the contributed-code test job?', 'Read-only repository contents when needed, with no release credentials.', 'Tests can read source without inheriting deployment authority.', 'Contents write for all jobs because deployment sometimes pushes metadata.', 'The PR job does not need that permission.', 'Production OIDC access restricted only by a job name in logs.', 'Logging does not enforce Cloud IAM claims.'],
            ['What makes a full action commit SHA different from a moving major-version tag?', 'It selects a reviewed immutable commit identity.', 'Git commit IDs identify specific content history.', 'It grants a smaller cloud role by itself.', 'Cloud role scope is separately configured.', 'It guarantees the action is appropriate without review.', 'Pinning fixes identity. Review evaluates behavior.'],
            ['Which condition distinguishes authorized cloud access here?', 'The trust policy requires the approved production deployment subject and audience.', 'The provider validates the intended identity and use.', 'Any request from any workflow in the repository.', 'That is broader than the authorized environment.', 'The step name contains production.', 'A display name does not establish trusted identity.'],
            ['What is a reason to use isolated runner environments for the two job classes?', 'PR execution should not share persistent state with deployment.', 'Shared state can cross an otherwise protected trust boundary.', 'Separate runners automatically validate every permission.', 'Permission policy is still required.', 'A single runner always guarantees identical credentials.', 'Credentials should be scoped independently.'],
        ],
        ['Describe the authority flow from review to cloud deployment.', 'Review and merge through protected branches. The trusted workflow enters the approved environment, requests a short-lived identity, and can assume only the scoped role when provider claim checks pass.'],
        ['Give two acceptance checks for the workflow’s trust boundary.', 'Verify an unapproved test identity is denied the release role in a fixture environment. Verify the approved job obtains only the expected role and can perform the permitted fixture release.'],
        label: 'Review job permissions and release identity',
    ),
    'se:delivery:12' => $review(
        'An image digest identifies content. Provenance records where and how those bytes were built. An SBOM lists components. A trusted release checks the image identity and builder policy before it changes production.',
        'Repair a container release that verifies one artifact and deploys whichever image a tag currently points to.',
        "release tag: registry.example/checkout:2026.12\nstaging: resolves to digest A, passes smoke test\nproduction: resolves same tag to digest B\nattestation: verifies digest A under the approved workflow identity\nSBOM: attached to A only",
        ['Identify the release candidate supported by the evidence.', 'Write the deployment decision as a digest and provenance check.', 'Define what evidence you need for rollback.'],
        'Only digest A has the shown attestation and staging evidence. A deployment of B is denied until separately approved.',
        'The attestation’s subject must match the bytes presented to the policy.',
        'Record the exact image reference with digest after build, produce and verify its attestation under the expected repository and workflow identity, then deploy that digest. Apply the organization’s SBOM and vulnerability policy to the same artifact and retain previously approved digests with rollback evidence.',
        ['Reject B when the release entry contains only verified evidence for A.', 'Verify the running workload reports the approved digest, accounting for platform-specific manifests when applicable.', 'Rehearse rollback to a retained approved image and check data compatibility and smoke results.'],
        ['GitHub container artifact attestations' => 'https://docs.github.com/en/actions/how-tos/secure-your-work/use-artifact-attestations/use-artifact-attestations', 'Docker image digests' => 'https://docs.docker.com/dhi/core-concepts/digests/'],
        "The release manifest approves digest D7. A valid attestation exists for D7 under the expected build workflow. Tag live now points to D8. A compatible previously approved image D6 remains in the registry.",
        [
            ['Which image reference belongs in the planned rollout?', 'The registry image reference pinned to D7.', 'The policy evidence identifies D7.', 'The live tag with an always-pull policy.', 'It currently resolves to D8.', 'D6 because it was built earlier.', 'D6 is the separate retained rollback candidate.'],
            ['What else must a verification policy check beyond a valid signature?', 'Expected provenance identity and subject digest.', 'A valid attestation must apply to this artifact and the approved builder.', 'Only the image tag pattern.', 'Tags can move and do not carry builder identity.', 'Only the age of the signature.', 'Freshness alone does not establish provenance policy.'],
            ['What does the SBOM for D7 directly provide?', 'An inventory of components reported for D7.', 'That inventory supports separate policy decisions.', 'Proof every component is free of vulnerabilities.', 'Inventory alone does not perform that assessment.', 'Proof the deployment used D7.', 'Runtime digest evidence is needed for that.'],
            ['What makes D6 usable for the planned rollback?', 'It remains available, approved, and compatible with the current environment and data.', 'Rollback needs both identity and operational compatibility.', 'It used the same moving live tag at one time.', 'The tag does not preserve exact bytes.', 'It is guaranteed to work because it has a smaller digest suffix.', 'Digest text has no ordering or compatibility meaning.'],
        ],
        ['Write a release verification sequence that blocks substitution of D8.', 'Resolve the approved digest, verify the attestation subject and builder identity for D7, pass release policy checks on D7, deploy the digest directly, and verify what runs.'],
        ['Give two distinct checks for the rollback candidate.', 'Confirm the registry retains D6 with the required evidence. Run it against the current data contract in a rehearsal and verify the critical user path.'],
        label: 'Bind container provenance and deployment to the same digest',
    ),
];
