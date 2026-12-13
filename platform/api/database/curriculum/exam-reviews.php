<?php

// Each written case retains its original conclusion and receives a mechanism, check and misconception.
return [
    'track-exam:oop-solid-1' => [
        ['Renewal must reject an invalid transition even when the messaging provider is unavailable.', 'Fail SMS after a valid renewal and inspect both subscription state and the pending delivery record.', 'A provider exception must not silently change eligibility.'],
        ['The caller can substitute implementations only when their observable promises match.', 'Run the same expired, active and already-renewed fixtures through each implementation.', 'Identical method names do not establish identical postconditions.'],
    ],
    'track-exam:solid-principles' => [
        ['A declined renewal is final for that attempt while a timeout can hide a successful charge.', 'Use a fake returning an unknown outcome and assert reconciliation before another debit.', 'A boolean result conflates rejection with uncertainty.'],
        ['The earliest useful seam is the one that lets a test control the irreversible side effect.', 'Characterize existing successful renewals before extracting the gateway. Compare amounts and charge counts after each change.', 'Moving the same branch into a new class can preserve the original coupling.'],
    ],
    'track-exam:design-patterns-7' => [
        ['Independent subscribers fail separately while a synchronous wrapper shares the call stack.', 'Throw in the gateway and verify a timing sample in a finally path without swallowing the exception.', 'Timing only successful calls biases the latency distribution.'],
        ['A repository defines what callers may retrieve while a proxy controls access to the operation.', 'Record client construction as well as query count when exercising a denied account.', 'Filtering after retrieval already exposed the record to the wrong boundary.'],
        ['An export request expresses intent while completion is a fact other subscribers can replay.', 'Change the original filter after submission and verify the stored command still produces the original rows.', 'Serializing a mutable entity ID can cause workers to read later state.'],
        ['Wrapper order determines which events are observable.', 'Compare denied and permitted requests with timing outside the access gate. Expect two samples and one remote call.', 'Placing timing inside the gate loses the rejected sample.'],
        ['Signing and verification share a compatibility constraint across related products.', 'Run jobs for environments A, B and A again. Check key IDs and cross-environment verification failures.', 'A process-wide client can retain the first job’s keys.'],
        ['Independent document and output dimensions change at different rates.', 'Render a repeated font in two customer documents and assert shared descriptors with distinct text.', 'Interning mutable drawing state leaks data between renders.'],
        ['Expressions describe decisions while iteration carries traversal state.', 'Alternate two readers across two pages and compare both sequences with independent complete runs.', 'Returning one shared iterator lets a reader advance another reader’s cursor.'],
        ['Undo can restore local state only while external commitments remain reversible.', 'Edit and restore a draft before submission. After capture, assert that correction produces a separate auditable operation.', 'Restoring an old object cannot reverse a remote charge.'],
    ],
    'track-exam:laravel-authentication' => [
        ['Session cookies and automation tokens have different issuance and revocation lifetimes.', 'Verify a browser login through the session guard, then call the token endpoint from a client with an empty cookie jar.', 'A browser session may mask an invalid bearer token during a test.'],
        ['Revocation should remove only the targeted credential.', 'Create two tokens for the same account, establish both work and revoke one. Send each on a fresh request.', 'Deleting every token cannot prove selective revocation.'],
    ],
    'track-exam:laravel-authorization' => [
        ['An ability narrows credential scope while the policy checks the actor and resource relationship.', 'Test a token with the required ability against a plan belonging to a different account.', 'A first-party Sanctum request can pass an ability check without a personal token.'],
        ['Vary one permission dimension at a time to distinguish the decision boundaries.', 'Start from an allowed update, then independently remove membership, role and token scope. Verify persisted state after each denial.', 'A denial caused by a missing login says nothing about the policy.'],
    ],
    'track-exam:laravel-storage' => [
        ['A temporary URL delegates access for a bounded time once issued.', 'Inspect the disk visibility and confirm an unauthorized caller never receives a signed URL.', 'Making the underlying object public bypasses URL expiry.'],
        ['Issuance and object retrieval are separate operations.', 'Test authorization in the app, then fetch before and after expiry on a compatible test disk and clean up in a finally block.', 'A storage fake alone cannot prove the provider enforces signatures.'],
    ],
    'track-exam:laravel-localization' => [
        ['Worker processes outlive requests, so recipient preferences must travel with the job or be loaded by it.', 'Deliver zero, one and multiple reminders under two locales and compare the actual text.', 'Translating before the recipient is known freezes the wrong language.'],
        ['Fallback and locale leakage can produce the same visible output.', 'Use distinct translations for a shared key and a separate key missing in just one locale. Reverse recipient order.', 'Testing only fallback strings can hide a leaked locale.'],
    ],
    'track-exam:laravel-http-client' => [
        ['A timeout can occur after a remote reservation has already committed.', 'Reuse a provider-supported request identity and reconcile the original reservation before repeating an uncertain write.', 'Retrying every exception can allocate inventory twice.'],
        ['A fake controls the response sequence while integration exercises serialization and transport.', 'Assert exact request count, headers and body across timeout then success. Exercise provider duplicate handling in its sandbox.', 'A fake returning success twice cannot establish provider idempotency.'],
    ],
    'track-exam:laravel-testing' => [
        ['A redirect can occur for both a successful write and a rejected request.', 'Assert the target ticket ID, archived flag and unchanged tenant ownership after the request.', 'An unrelated archived ticket can satisfy an unscoped assertion.'],
        ['Hidden dependence often comes from a prior factory, cache entry or singleton.', 'Run the denial test alone, then in both orders with the allowed case. Compare the same ticket fields.', 'Database rollback does not clear external cache state.'],
    ],
    'track-exam:laravel-artisan' => [
        ['A command is a caller of the retry operation and communicates outcomes through its process status.', 'Run missing and valid IDs and inspect exit codes, job count and persisted retry identity.', 'Printing an error while returning zero misleads automation.'],
        ['Preview must exercise selection without reaching any effectful boundary.', 'Capture row state before and after preview and assert no queue dispatch or output file creation.', 'A transaction rollback cannot retract a message sent to another service.'],
    ],
    'track-exam:laravel-scheduling' => [
        ['A scheduler lock coordinates starts while a durable key protects the archive result after a crash.', 'Identify the archive by reporting period and enforce uniqueness at the write boundary.', 'Lock expiry can admit a second process before the first finishes.'],
        ['The next due invocation may see a stale lock or an already committed result.', 'Simulate interruption after commit, advance the test clock past the lock lifetime and run the same period again.', 'Clearing a lock by hand does not test recovery behavior.'],
    ],
    'track-exam:laravel-events' => [
        ['A rolled-back shipment must never become visible to subscribers.', 'Exercise both commit and rollback, then check the private subscription decision against another tenant.', 'A private channel name is not an authorization decision.'],
        ['Event dispatch and subscription authorization occur through different paths.', 'Use an actual commit boundary for dispatch and a separate authenticated request for channel access.', 'An event fake alone never invokes a channel authorization callback.'],
    ],
    'track-exam:laravel-queues' => [
        ['A lease that expires before a worker stops can allow simultaneous processing.', 'Compare configured worker timeout with the driver visibility window and bound outbound I/O independently.', 'The framework timeout alone may not interrupt blocking network calls.'],
        ['There is a gap between remote acceptance and recording success locally.', 'Make a provider stub persist receipt 92, lose its response and verify a replay returns the original delivery identity.', 'An in-memory sent flag disappears on process restart.'],
    ],
    'track-exam:laravel-notifications' => [
        ['A preference snapshot can be stale by the time the job runs.', 'Check the current preference at delivery and record the suppression reason without storing the recipient address.', 'Changing the queue delay only changes the race window.'],
        ['The ordering of dispatch, opt-out and delivery is the behavior under test.', 'Hold the job until the opt-out commits, then run the delivery path against a recording channel. Include a still-subscribed control.', 'A notification fake may intercept the call before the queued decision runs.'],
    ],
    'track-exam:laravel-migrations' => [
        ['Old workers can still read and write the previous representation during a rolling deploy.', 'Backfill in bounded primary-key ranges and compare both representations after concurrent updates.', 'Dropping the old column as soon as backfill ends breaks older readers.'],
        ['Rollback safety depends on whether the old binary can interpret newly written rows.', 'Write a fractional amount with the new release, read it with the previous release and reconcile exact minor units.', 'Migration status reports applied files, not data reversibility.'],
    ],
    'track-exam:laravel-eloquent' => [
        ['Eager loading reduces query count only when serialization uses those loaded relationships.', 'Capture queries while transforming one and twenty parents. Include relationship keys in restricted projections.', 'A resource calling the relationship query inside a loop restores the extra round trips.'],
        ['Scope correctness and query complexity are independent properties.', 'Seed matching labels in two workspaces and assert exact IDs before comparing query counts across page sizes.', 'A constant number of queries can still return another tenant’s data.'],
    ],
    'track-exam:laravel-collections' => [
        ['Streaming bounds memory only if downstream operations also release each batch.', 'Filter and project before fetching. Write rows incrementally while measuring peak allocation.', 'Calling all or collecting every mapped row defeats lazy input.'],
        ['A small fixture establishes formatting while a larger fixture exercises resource growth.', 'Compare exact headers and totals, then increase row count tenfold and record peak RSS and final row count.', 'A low peak can mean processing stopped early.'],
    ],
    'track-exam:laravel-sessions' => [
        ['A shared store makes data visible across nodes but concurrent requests can still overwrite updates.', 'Use a shared lock-capable backend where session writes must serialize and define a lock wait limit.', 'Sticky routing alone does not coordinate parallel writes.'],
        ['Node affinity can hide local storage until the first failover.', 'Write on A, read and change on B, then read again on A using the same cookie and compatible keys.', 'Requests sent repeatedly through the same affinity route prove little.'],
    ],
    'track-exam:laravel-architecture' => [
        ['The web controller owns HTTP translation while the application operation owns invoice rules.', 'Run a CLI call without a request object and compare the invoice ID and delivery record with the HTTP path.', 'Calling the controller from a command imports HTTP assumptions.'],
        ['A shared implementation can still receive conflicting defaults from its callers.', 'Exercise both paths with the same overdue invoice and compare authorization, rounding and repeated-send behavior.', 'Matching status text does not establish matching side effects.'],
    ],
    'track-exam:laravel-configuration' => [
        ['Cached settings and long-running processes can outlive the code release.', 'Build the cache with release settings and verify both a fresh request and a restarted worker select chat.', 'Editing an environment file does not update an already loaded configuration repository.'],
        ['A health route may never resolve the transport binding.', 'Send a synthetic message to a test sink via HTTP and a job and compare transport names and release IDs.', 'Logging the entire configuration can expose credentials.'],
    ],
    'track-exam:laravel-routing' => [
        ['A wildcard task parameter can consume a literal export segment.', 'Exercise the export URI and a valid task ID with routes cached and compare resolved action names.', 'Relying on a model lookup failure does not retry another route.'],
        ['A valid signature protects URL integrity while scoped binding checks the parent relationship.', 'Use a correctly signed mismatched pair, then test a correctly scoped pair immediately before and after expiry.', 'Changing the task ID without re-signing tests only signature failure.'],
    ],
    'track-exam:laravel-middleware' => [
        ['A workspace policy needs a resolved actor and target before mutation.', 'Trace entry and unwind order and record whether the handler was reached on denial.', 'An inner wrapper cannot observe requests rejected before it runs.'],
        ['Short-circuit responses skip downstream middleware.', 'Compare correlation IDs on success and denial and assert the denied request wrote no workspace rows.', 'A response header alone cannot prove that the controller was skipped.'],
    ],
    'track-exam:laravel-validation' => [
        ['Validation gives early feedback while the database arbitrates concurrent inserts.', 'Use the bound product for the update exclusion and enforce a tenant-scoped unique index.', 'Accepting an arbitrary client ID for the exclusion checks the wrong row.'],
        ['Simultaneous requests may both pass a pre-write uniqueness query.', 'Synchronize two writes to one tenant and slug and assert one durable winner. Repeat across different tenants.', 'Sequential validation tests cannot exercise a uniqueness race.'],
    ],
    'track-exam:laravel-blade' => [
        ['HTML text and embedded JavaScript require different serialization contexts.', 'Render a label with markup characters and serialize typed totals with Js::from before consuming them in script.', 'Raw interpolation bypasses HTML escaping.'],
        ['Escaped display text can be correct while totals become a string instead of an array.', 'Check the rendered text node and inspect the parsed numeric array independently.', 'A substring assertion cannot establish a JavaScript value’s type.'],
    ],
    'track-exam:laravel-service-container' => [
        ['Transport selection depends on the consumer while the trace belongs to the request lifecycle.', 'Resolve both consumers in one request and compare their transports and shared trace ID.', 'A singleton retaining a scoped trace can extend its lifetime accidentally.'],
        ['A fresh application per test cannot expose cross-request state retention.', 'Route consecutive requests to the same worker and compare two resolutions within each request as well as across requests.', 'Different worker processes can make a broken singleton appear isolated.'],
    ],
    'track-exam:laravel-cache' => [
        ['A cache lookup must preserve every dimension that changes the report or the caller’s entitlement.', 'Prime one purchase, revoke access and verify policy evaluation prevents serving the cached body.', 'A long-lived value can outlast the right to read it.'],
        ['Natural request timing makes boundary failures hard to reproduce.', 'Use a controllable store clock or a short isolated integration TTL and observe recomputation before and after expiry.', 'Changing the application clock need not advance a remote cache clock.'],
    ],
    'track-exam:laravel-packages' => [
        ['Published application configuration can override new package defaults after an upgrade.', 'Test a clean install and an existing config file with an explicit override and a missing new key.', 'Overwriting a published file destroys local choices.'],
        ['Provider discovery and configuration merging can fail independently.', 'Boot a minimal host from a locked install, then upgrade a second fixture and assert retained overrides and usable defaults.', 'Testing only the package namespace skips host registration.'],
    ],
    'track-exam:laravel-search' => [
        ['An asynchronous index is a candidate source and may lag authoritative visibility.', 'Unpublish a product while pausing indexing and enforce visibility on the returned records.', 'Filtering only when indexing leaves a stale disclosure window.'],
        ['A deterministic stale result requires controlling both the index result and database state.', 'Return a stale unpublished ID plus a visible control, then drain indexing and compare visible IDs before and after.', 'An empty index can make a broken filter appear safe.'],
    ],
    'track-exam:laravel-deployment' => [
        ['A rolling release briefly mixes producers, consumers and schemas from different versions.', 'Process a queued old payload with the new worker before removing compatibility code.', 'Deploying all images together does not drain old jobs.'],
        ['A successful health probe can mask incompatible queue payloads.', 'Enqueue a synthetic operation with a correlation ID and require a single durable result before the deadline.', 'A 202 response confirms acceptance only.'],
    ],
];
