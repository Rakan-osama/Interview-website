<?php

$review = require __DIR__.'/support/artifact-exercise.php';

return [
    'se:delivery:1' => $review(
        'A commit points to a tree that describes a snapshot. Trees map file names to blobs and subtrees. The index holds the version you plan to commit, so editing a file after staging can leave two versions of it in play.',
        'Read the working tree and index, then undo a published change while preserving shared history.',
        <<<'TEXT'
git status --short
MM config.ini
git diff --cached
+timeout=5
git diff
-timeout=5
+timeout=9

main: A -- B -- C     B set timeout=5; C changed logging
proposal: reset main to A and force-push
TEXT,
        ['Predict the timeout if you run git commit now.', 'Choose which commit to revert to undo the timeout change.', 'Use git show HEAD:config.ini and git log --oneline to verify content and ancestry.'],
        'The staged snapshot contains timeout=5. Reverting B creates a new commit after C and retains C’s logging change if the changes are independent.',
        'Read the first status column as the index and the second as the working tree.',
        "Inspect git diff --cached before committing. To undo B on shared main, create a branch at current main, run git revert B (substitute the commit ID) and submit it through the usual review flow.",
        ['The staged version can be inspected with git show :config.ini.', 'The new history contains both C and a revert commit.', 'The final snapshot has the prior timeout and keeps the logging behavior.'],
        ['Git objects' => 'https://git-scm.com/book/en/v2/Git-Internals-Git-Objects', 'git revert' => 'https://git-scm.com/docs/git-revert'],
        "A--B--C on main. B changes tax rounding and C adds a log statement. Local config.php is staged at precision=2 and edited afterward to precision=3.",
        [
            ['Which precision would a plain git commit record from this index?', '2', 'Commit uses the staged copy.', '3', 'The later edit is unstaged.', 'The precision at C', 'The index contains a newer staged version.'],
            ['Where does Git associate config.php with its stored content?', 'A tree entry points to a blob.', 'The entry includes the file path component and object ID.', 'A blob contains the file path in its object identity.', 'A blob represents content.', 'A branch stores the file manifest.', 'A branch points to a commit.'],
            ['Which operation best reverses the published rounding change while keeping C?', 'Revert B from current main.', 'A new commit records the inverse of B.', 'Reset main to A and push.', 'That moves away from C and may be rejected.', 'Revert C from main.', 'That removes the logging change.'],
            ['What should you expect from a successful revert of the independent B?', 'C remains an ancestor of the new tip.', 'The revert appends a commit.', 'C moves to a reflog-only entry.', 'C remains in reachable history.', 'B is deleted from the object database.', 'The original commit remains in ancestry.'],
        ],
        ['Explain how to diagnose the two local versions before committing.', 'Use git diff --cached for what will be committed and git diff for remaining edits. Stage the later edit if you want it included.'],
        ['How would you confirm the rollback in code and history?', 'Compare the final rounding behavior with A and verify the logging change from C still works. Inspect the new tip and its ancestors.'],
        label: 'Read the index and recover shared history',
    ),
    'se:delivery:2' => $review(
        'A pull request collects evidence for a particular change. Branch protection enforces the conditions server-side. When two approved changes interact, the integration candidate also needs testing.',
        'Close the gap between tests on a PR and tests on the code that reaches main.',
        "main = M0. PR A and PR B each pass against M0.\nA merges first and renames the customer_id field.\nB reads customer_id. Its check still refers to M0.\nRule: one approval and passing stale PR check. Direct pushes allowed for maintainers.",
        ['Identify which tested SHA differs from the proposed merge candidate.', 'Choose a freshness mechanism and review policy.', 'Define two attempted updates that the server should reject.'],
        'Integration is blocked when B fails against the updated base, even though its original checks passed.',
        'Think about the content being certified by each successful check.',
        'Require review and a named CI check on an up-to-date integration candidate. Use strict status checks or a merge queue. Configure CI for merge_group when using a queue. Limit bypasses and dismiss stale approvals when reviewed changes materially change.',
        ['Reproduce the check failure on the combined code.', 'Verify a direct push by an ordinary maintainer is blocked under the configured policy.', 'Confirm a clean, approved candidate still merges.'],
        ['GitHub protected branches' => 'https://docs.github.com/en/repositories/configuring-branches-and-merges-in-your-repository/managing-protected-branches/about-protected-branches', 'GitHub merge queues' => 'https://docs.github.com/en/repositories/configuring-branches-and-merges-in-your-repository/configuring-pull-request-merges/managing-a-merge-queue'],
        "The new schema from PR 14 merges first. PR 15 passed data-contract on the old base. The new merge queue has no check result on its merge group.",
        [
            ['Which success would justify integrating PR 15 under a fresh-check rule?', 'data-contract passes for the integration candidate containing PR 14.', 'That is the schema the integrated change uses.', 'A rerun passes for the original old-base SHA.', 'It still exercises the old schema.', 'A reviewer approves the description again.', 'That does not run the integration check.'],
            ['Which workflow event starts checks for the GitHub merge group?', 'merge_group', 'The queue has its own test candidate and event.', 'pull_request_review only', 'A review event does not identify the queue candidate.', 'push to main only', 'That would run after integration.'],
            ['Which rule closes the bypass for ordinary direct pushes?', 'Require a PR for protected branch updates and restrict bypass.', 'The server enforces the path for updates.', 'Require PRs in a CONTRIBUTING file.', 'That communicates policy but does not enforce it.', 'Apply a PR label after the tests finish.', 'A direct push has no PR label.'],
            ['When is dismissing stale approval useful?', 'After the reviewed diff changes.', 'The prior review applied to different content.', 'Every time an unchanged CI job is rerun.', 'A rerun alone need not change the diff.', 'Only after the merge completes.', 'Approval should protect the pending integration.'],
        ],
        ['Write a policy that prevents PR 15 from merging until it passes on the new schema.', 'Require successful data-contract on the current integration candidate plus approval and restrict direct writes. Configure the queue-triggered workflow and keep the required check name consistent.'],
        ['Describe a controlled test of this policy.', 'In a test repo, queue a schema change then an incompatible reader. Capture the second merge-group check failure and confirm main lacks the incompatible commit. Fix the reader and verify it can merge.'],
        label: 'Review the SHA behind a green pull request',
    ),
    'se:delivery:3' => $review(
        'An image is a set of immutable layers and configuration. A container adds a writable layer that is usually discarded on replacement. The build context is the set of files the builder can access for instructions such as COPY.',
        'Keep private and unnecessary fixtures out of a build and predict what survives container replacement.',
        <<<'TEXT'
FROM php:8.3-cli
WORKDIR /app
COPY . .
RUN rm .env

Build context contains src/, .git/, .env with dummy values, and tmp/.
The app writes reports to /app/reports inside the running container.
TEXT,
        ['Identify which layer first includes .env.', 'Write a .dockerignore and narrow the COPY instructions.', 'Decide where reports belong if they must survive container replacement.'],
        'The earlier COPY can retain the dummy .env in a layer. The corrected build never copies it. A named volume or external store retains reports across container replacement.',
        'A removal changes the final view. Earlier layers can still contain the original bytes.',
        "Place .env, .git and tmp/ in .dockerignore, copy explicit paths such as COPY src/ /app/src/, and provide runtime configuration outside the build context. Mount a named volume at /app/reports for the single-host exercise.",
        ['Use a dummy marker and inspect saved layers for the marker.', 'Inspect the effective context exclusions and confirm the application files load.', 'Write a sample report, recreate the container with the same volume, and read the report.'],
        ['Docker build context' => 'https://docs.docker.com/build/concepts/context/', 'Docker storage volumes' => 'https://docs.docker.com/engine/storage/volumes/'],
        "Image repo:preview points to digest D1 today and D2 tomorrow. D1 copies a dummy local-key.txt and removes it later. The container writes /queue/items without a mount.",
        [
            ['Which image reference will identify D1 tomorrow?', 'repo@sha256 with the complete D1 digest.', 'The digest identifies the content.', 'repo:preview with an always-pull policy.', 'That can intentionally resolve to D2.', 'The container name beside repo:preview.', 'The container name does not fix registry content.'],
            ['Where could the dummy local-key.txt still exist after RUN rm?', 'In the earlier layer created by COPY.', 'Deleting it later leaves earlier layer content.', 'Only in the container writable layer.', 'It was introduced at image build time.', 'Only in the Git commit metadata.', 'The COPY layer itself has the bytes.'],
            ['Which fixture is likely lost when the container gets replaced?', 'Items written to its unmounted /queue/items directory.', 'The replacement has a fresh writable layer.', 'The base image filesystem.', 'The image can be reused.', 'An unrelated named volume attached elsewhere.', 'A named volume has its own lifecycle.'],
            ['Which change keeps a local test fixture out of the build context?', 'Exclude it through .dockerignore at the context root.', 'The builder receives the filtered set.', 'Delete the fixture in the last RUN.', 'It enters the context before that instruction.', 'Make the fixture read-only on the host.', 'That does not exclude it.'],
        ],
        ['Explain why a shell listing inside D1 is incomplete evidence about the dummy key.', 'The merged filesystem hides deleted files. Inspect the saved image layers. Rebuild with context exclusions and verify the fixture never enters any layer.'],
        ['Outline a persistence check after fixing /queue/items.', 'Write an item to a named volume mounted at /queue/items, remove the test container, start its replacement with the same volume, and assert the item is readable.'],
        label: 'Inspect Docker context, layers and persistence',
    ),
    'se:delivery:4' => $review(
        'Docker reuses cached instruction results when their inputs match. Composer’s locked dependency list changes less often than application source. Copy the lockfile first so a small PHP edit can preserve the dependency layer.',
        'Repair a PHP image build that reinstalls dependencies on every source edit and ships build tools.',
        <<<'DOCKER'
FROM composer:2
WORKDIR /app
COPY . .
RUN composer install --no-dev
CMD ["php", "public/index.php"]
DOCKER,
        ['Find the instruction that changes on every PHP edit.', 'Use a build stage and copy only runtime inputs into the final stage.', 'Predict cache results for a source edit, then for a lockfile edit.'],
        'A source-only edit reuses dependency installation. A lockfile edit rebuilds it. The final stage contains the app and installed dependencies.',
        'If Composer scripts need source, run them once the relevant source is present.',
        "Use compatible PHP platform requirements across both stages. In the builder, COPY composer.json composer.lock ./ then RUN composer install --no-dev --no-scripts --no-autoloader. Copy reviewed source files, generate the production autoloader and run any required vetted build scripts. Copy the prepared app into a PHP runtime stage and validate extensions there.",
        ['Use ordinary build progress to see the install layer report CACHED after a source-only change.', 'Change a dependency through Composer and check that the install layer reruns.', 'In the runtime stage smoke-test the autoloader and check PHP platform requirements against the deployment runtime.'],
        ['Docker multi-stage builds' => 'https://docs.docker.com/build/building/multi-stage/', 'Docker cache optimization' => 'https://docs.docker.com/build/cache/optimize/'],
        "Builder copies composer.json and composer.lock, installs with --no-autoloader, then copies src/. A second build edits only src/Price.php. The runtime has no intl extension.",
        [
            ['Which step can reuse its cache after the Price.php edit?', 'The dependency install before source is copied.', 'Its instruction and inputs are unchanged.', 'The COPY of src/.', 'Price.php is part of its inputs.', 'The first autoload dump after COPY src/.', 'Its preceding build state has changed.'],
            ['Which change should invalidate the dependency layer?', 'Updating composer.lock for a package upgrade.', 'The layer depends on the lockfile bytes.', 'Changing only a README excluded from context.', 'It contributes nothing to the layer.', 'Changing a running container’s name.', 'That occurs outside the build.'],
            ['What must happen after installing with --no-autoloader?', 'Generate autoload files when the app sources are present.', 'Runtime needs the autoloader, and class maps may need source.', 'Copy vendor and assume the files exist.', 'The install explicitly skipped generation.', 'Install Composer on every running container.', 'Runtime can use generated files from the builder.'],
            ['What evidence catches the missing intl extension before rollout?', 'A platform requirement check and application smoke test in the final image.', 'Builder success alone leaves this runtime gap.', 'A cached composer install in the builder.', 'The builder can have a different extension set.', 'An image size comparison before and after the change.', 'Image size cannot demonstrate extension availability.'],
        ],
        ['Describe the smallest stage split that keeps build tools out of runtime.', 'Build vendor and autoload files in a builder with matching platform requirements. Copy the application, generated dependencies and runtime assets into a smaller PHP stage.'],
        ['How would you distinguish a lucky quick rebuild from correct cache ordering?', 'Compare per-step output across two rebuilds. A source-only change should reuse dependency install, while a legitimate lockfile change should recompute it.'],
        label: 'Repair a Composer build and verify cache invalidation',
    ),
    'se:delivery:5' => $review(
        'An image can run with narrowly scoped permissions. Start by identifying what the process must read and write. A report tool may only need a temporary scratch directory, and its durable result can go to object storage.',
        'Preserve the report job’s required writes while removing broad container privileges.',
        <<<'YAML'
services:
  report:
    image: billing-report:fixture
    user: "0:0"
    privileged: true
    volumes:
      - ./input:/input
    # writes /tmp/render/output.pdf during export
YAML,
        ['Mark input as read-only and determine which directory needs ephemeral writes.', 'Set the runtime user and enforce least privilege.', 'Test normal export and an accidental write outside scratch.'],
        'The job runs as UID 10001 and can write temporary files under /tmp. The input mount and application filesystem reject writes.',
        'Prepare runtime paths so the intended UID has the access it needs.',
        "Set user: '10001:10001', privileged: false, read_only: true, cap_drop: [ALL], and ./input:/input:ro. Give /tmp a bounded writable tmpfs, for example /tmp:rw,size=64m,mode=1777 on a supported Linux engine. Make image files and input readable by the runtime UID. Send durable output to its approved destination.",
        ['Check the effective UID and capabilities inside the fixture container.', 'Confirm the export succeeds and /input rejects a test write.', 'Confirm /tmp accepts temporary data and loses it when the container is replaced.'],
        ['Docker Compose service runtime options' => 'https://docs.docker.com/reference/compose-file/services/'],
        "A worker reads /templates and writes /tmp/job. A trial sets read_only: true and UID 10001. It now fails with EROFS on /tmp/job.",
        [
            ['Which change fixes the observed EROFS with the smallest write scope?', 'Mount a writable tmpfs at /tmp.', 'The worker needs ephemeral writes only there.', 'Disable read_only for the entire root filesystem.', 'This grants a broader write scope than required.', 'Switch back to UID 0.', 'The filesystem is still read-only.'],
            ['Which choice protects the mounted templates from accidental edits?', 'Declare the templates mount read-only.', 'The mount has its own write policy.', 'Drop one unrelated capability.', 'Normal file writes can still be possible on a writable mount.', 'Set the container’s name to readonly-worker.', 'Naming does not enforce access.'],
            ['What must be checked when migrating to UID 10001?', 'Access to input plus write access to explicitly allowed paths.', 'The new identity needs the job’s required permissions.', 'Only whether the image tag resolves.', 'Pulling an image does not test process access.', 'Only whether the host user also has UID 10001.', 'Effective mount and file permissions are the actual requirements.'],
            ['When is tmpfs unsuitable for the resulting document?', 'When the document must survive replacement and has no durable copy.', 'tmpfs contents are temporary.', 'When the worker writes it before the job finishes.', 'Temporary writes are the intended use.', 'When predefined input is mounted read-only.', 'Input and output lifecycles are independent.'],
        ],
        ['Diagnose EROFS and propose the narrow permission change.', 'EROFS reflects a write to a read-only mount. Keep the root filesystem read-only. Add narrowly scoped scratch space, keep templates read-only, and verify the runtime user can write to scratch.'],
        ['Which checks prove the fixed worker remains usable and restricted?', 'Process a known template, check the exported artifact, verify writes to /templates and the root filesystem fail, and confirm temporary data disappears on replacement.'],
        label: 'Keep a report container writable only where it needs it',
    ),
    'se:delivery:6' => $review(
        'Service names are DNS names on a Compose network. Localhost inside the web container means that web container. Startup order determines which process starts first. Readiness determines when it can serve useful requests.',
        'Fix the app database address and handle both initial boot and a later database restart.',
        <<<'YAML'
services:
  api:
    image: checkout-api:fixture
    environment:
      DB_HOST: localhost
      DB_PORT: "15432"
    depends_on: [db]
  db:
    image: postgres:16
    ports: ["15432:5432"]
    # Local database environment omitted from this excerpt.
YAML,
        ['Identify the target that localhost actually reaches.', 'Set the port for traffic inside the Compose network.', 'Define a readiness check and a later reconnection test.'],
        'The api connects to db:5432. A database health check can gate startup, and the app can recover from a later replaced connection.',
        '15432 is the port mapped on the host. Peers use the listening port in the database container.',
        'Set DB_HOST=db and DB_PORT=5432. Add a pg_isready health check scoped to the test database and use depends_on with condition: service_healthy. Use bounded connection retries and recreate broken connections when the database becomes available.',
        ['Render docker compose config and inspect the service settings.', 'Boot from a clean fixture database and verify the first request eventually succeeds.', 'Restart the database while the api is live and check the observed recovery after reconnection.'],
        ['Docker Compose networking' => 'https://docs.docker.com/compose/how-tos/networking/', 'Docker Compose startup order' => 'https://docs.docker.com/compose/how-tos/startup-order/'],
        "api and store are on the default Compose network. store listens at 5432, published as 15432. A database replacement changes its container IP and closes established connections.",
        [
            ['Which address should the api use?', 'store:5432', 'The service name resolves within the Compose network and peers use the container port.', 'localhost:15432', 'That targets the api container itself.', 'store:15432', '15432 is the published host port.'],
            ['What does service_healthy contribute before api startup?', 'It waits for the configured dependency health check to pass.', 'Startup is gated on the selected health signal.', 'It makes every future SQL statement succeed.', 'Later availability and SQL failures still happen.', 'It preserves the original store IP.', 'The service may be replaced.'],
            ['What should stale database sockets do after replacement?', 'Close and reconnect by service name under a bounded retry policy.', 'New connections can resolve the replacement instance.', 'Reconnect indefinitely without delay or a deadline.', 'That can overload clients and the recovering database.', 'Continue querying the old connection until the original IP returns.', 'The original connection may never come back.'],
            ['When can the host port mapping be removed?', 'When access is needed only by peers on the Compose network.', 'Internal routing uses the service address and container port.', 'Whenever a health check is enabled.', 'Health checking does not determine host access needs.', 'Only if the database changes its internal port.', 'Host and container mappings differ independently.'],
        ],
        ['Differentiate the connection failure expected at boot from the one after replacement.', 'Wrong host or port stays wrong even after database readiness. An existing socket can fail when a healthy replacement appears, so recover by opening a new connection through service DNS.'],
        ['Design a check that can catch a restart bug missed by the first startup test.', 'Start the stack, prove one request works, replace the database service in the fixture, observe transient failures, and verify normal requests recover within the stated deadline without restarting the API.'],
        label: 'Fix and verify a Compose database connection',
    ),
];
