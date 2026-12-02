<?php

$lab = require __DIR__.'/support/design-lab.php';
$review = require __DIR__.'/support/artifact-exercise.php';
$tenants = ['OWASP multi-tenant security' => 'https://cheatsheetseries.owasp.org/cheatsheets/Multi_Tenant_Security_Cheat_Sheet.html'];
$queues = ['Laravel queue worker lifecycle' => 'https://laravel.com/docs/12.x/queues'];

return [
    '48-0' => $review(
        'In a shared-table application, tenant identity is part of the resource boundary. Scope queries and relationships to the authorized tenant. Storage constraints and database row policies can provide additional enforcement when configured for the actual application role.',
        'Review CRM data isolation when customer IDs are local to each tenant.',
        "Tenant 4 and tenant 9 each have customer 18.\nRecords are shared tables.\nNotes belong to a customer within a tenant.\nRecords also flow to jobs, search, and exported files.",
        ['Model customer identity as tenant and local ID.', 'Prevent a note from referencing a customer in another tenant.', 'Identify tenant enforcement in both web and non-web access paths.'],
        'Both customer IDs coexist, tenant-local notes stay associated, and reads, exports, and derived data observe approved scope.',
        'Follow parent and child relationships as well as the initial tenant-filtered query.',
        'Resolve membership first, always scope queries to trusted tenant, and enforce composite identities and scoped references where applicable. Verify raw queries, workers, cache, search, and downloads separately.',
        ['Read each tenant’s local customer with identical ID and check exact records.', 'Attempt an invalid cross-tenant note relationship and verify its storage guard.', 'Run worker and data-export fixtures for separate tenants through actual entry points.'],
        $tenants + ['PostgreSQL row security' => 'https://www.postgresql.org/docs/current/ddl-rowsecurity.html'],
        'A project API shares Project and Task tables between tenants. Task numbers are unique within a tenant. Each task must point to a project belonging to that same tenant.',
        [
            ['What logical key can represent task identity?', 'Tenant ID plus local task number', 'The same number can be legitimate in different tenants.', 'Local task number alone across all tenants', 'It is not globally unique under the stated data model.', 'Project display name plus task number', 'Display names do not define stable ownership.'],
            ['How can the database enforce task-to-project scope?', 'Reference the allowed tenant and project identity together', 'The composite link prevents a mixed-tenant parent.', 'Use a non-null project code without tenant context', 'Identical local IDs can exist in several scopes.', 'Validate tenant equality only during a later search rebuild', 'A cross-tenant relationship could already be persisted.'],
            ['Which detail matters when relying on PostgreSQL row policy?', 'Test policy enforcement with the actual application database role and context', 'Privileged roles and owner behavior can differ from normal app enforcement.', 'Only verify the policy exists in migration text', 'It may not govern the runtime role.', 'Assume all database readers see the same result', 'Policy can depend on role and setting.'],
            ['Which coverage is needed beyond normal controller tests?', 'Tenant-aware workers, raw queries, files and search routes', 'They can access data outside the usual ORM entry point.', 'Only ORM shape validation for one tenant', 'It can miss all non-web paths.', 'Only route count per tenant', 'It does not establish returned data and effects.'],
        ],
        ['Describe the defense in depth for a tenant-local task object.', 'Resolve actual tenant membership, scope application access, tie task identity and references to the tenant, and consider verified storage policies. Preserve scope in derived and async workflows.'],
        ['Give a fixture measuring read, relationship and background isolation.', 'Create identical local IDs in two tenants, verify scoped reads, attempt a cross-tenant reference, and run export or worker loading to confirm the allowed records stay separate.'],
        label: 'Protect tenant scope in shared records and relationships',
    ),
    '48-1' => $review(
        'A tenant header can tell the server which workspace a user chose. It cannot prove membership. Resolve the requested workspace, verify the actor’s current membership and action authority, and only then propagate tenant context.',
        'Accept workspace selection without trusting its raw header as authorization.',
        "User 12 has viewer access to W4 and editor access to W8.\nRequest selects W4.\nAction tries to edit a W4 customer.\nQueue jobs should receive only context established by the server.",
        ['Determine the role for the actual workspace in this request.', 'Keep chosen tenant and authenticated actor distinct when authorizing the operation.', 'Specify which validated fields can move into the job payload.'],
        'The application resolves W4 but denies edit for its viewer. Editor rights in W8 do not transfer into W4.',
        'A person’s strongest role is not a substitute for the role in the selected workspace.',
        'Allow a tenant selector as input, verify its server-side membership and policy against the signed-in identity, and propagate only authorized tenant context. Recheck current permissions later if required by the operation.',
        ['Verify the same actor can exercise allowed W4 read and W8 edit.', 'Verify W4 edit and an unassigned workspace selection fail safely.', 'Assert a denied request leaves storage and job dispatch untouched.'],
        $tenants + ['Laravel authorization' => 'https://laravel.com/docs/12.x/authorization'],
        'A user belongs to Workspace A as an owner and Workspace B as a reader. An update request selects B in a header. The app previously reused the user’s strongest global role.',
        [
            ['Which role controls the operation?', 'Reader in B for this scoped action', 'Authority is derived from current membership in the selected workspace.', 'Owner in A because it is the strongest permission', 'That role applies to different data.', 'The role the request names alongside the workspace', 'Submitted privilege labels are not proof.'],
            ['What should a trusted downstream context carry?', 'The validated workspace and actor identity, plus the information required by the policy', 'The server establishes context before propagation.', 'The unvalidated header copied through every component', 'A selection is not authorization.', 'A boolean saying the actor is admin somewhere', 'That loses relevant scope.'],
            ['What if the membership is missing entirely?', 'Use the documented deny behavior before any scoped effect', 'Authentication alone does not grant workspace access.', 'Default to the last tenant used by a worker', 'That can use another user’s scope.', 'Apply the weakest global role as read access to any tenant', 'There is no membership for this tenant.'],
            ['Which test catches strongest-role leakage?', 'Compare same actor’s authorized A edit and denied B edit', 'The actor remains constant while membership scope changes.', 'Use two anonymous users with no roles', 'Neither can express the scope bug.', 'Verify the header reaches the controller without making an edit', 'Passing input does not establish use of the correct permission.'],
        ],
        ['Write the trust boundary for workspace selection and propagation.', 'Authenticate the actor, resolve the selected workspace, establish current membership and role for the actual action, and pass only the server-authorized identifiers to downstream work.'],
        ['Give a regression with same-user distinct roles.', 'Let an owner in A and reader in B exercise the same edit route in both contexts. Assert A succeeds, B is denied, and B storage and jobs remain unchanged.'],
        label: 'Validate a selected tenant before downstream use',
    ),
    '48-2' => $lab(
        'Long-lived workers can retain mutable state across jobs. Set trusted context for each operation and clear it on both success and failure. Explicit context passed to the handler can reduce reliance on process-wide state.',
        'Clear tenant context when a worker handler fails.',
        ['Run a failing tenant 4 job and inspect the worker context immediately afterward.', 'Put context cleanup in a `finally` block around the job.', 'Verify tenant 8 is seen independently and no context remains after either path.'],
        'Starter leaves tenant 4 installed after failure. Fixed clears it and preserves the failure for the caller.',
        'A line after a throwing handler can be skipped. It needs a guaranteed cleanup boundary.',
        <<<'PHP'
function executeTenantJob(?int &$context, int $tenant, callable $handler): int
{
    $context = $tenant;
    $result = $handler($context);
    $context = null;
    return $result;
}
$context = null;
$message = '';
try {
    executeTenantJob($context, 4, fn () => throw new RuntimeException('import failed'));
} catch (RuntimeException $failure) {
    $message = $failure->getMessage();
}
$afterFailure = $context;
$second = executeTenantJob($context, 8, fn (int $active) => $active);
echo json_encode([$afterFailure, $second, $context, $message]), PHP_EOL;
PHP,
        <<<'PHP'
$result = $handler($context);
    $context = null;
    return $result;
PHP,
        <<<'PHP'
try {
        return $handler($context);
    } finally {
        $context = null;
    }
PHP,
        ['Failure leaves no tenant context' => '$afterFailure === null', 'Later job sees its own tenant' => '$second === 8', 'Success leaves worker clean too' => '$context === null', 'Original exception stays visible' => '$message === "import failed"'],
        $queues + ['Laravel application context' => 'https://laravel.com/docs/12.x/context'],
        'A long-lived worker processes failed tenant A work, then a tenant B report. The worker’s app container includes a mutable tenant context consumed by both logging and query code.',
        [
            ['Why can failure in A matter when B starts?', 'The same worker process can retain A’s state if cleanup was skipped', 'Worker reuse makes process lifetime longer than job lifetime.', 'A batch failure always restarts every PHP worker', 'The worker may continue after handling the exception.', 'B’s report automatically inherits permissions from any previous job', 'That would violate the isolation rule.'],
            ['Where should cleanup run?', 'On every job exit path, including exceptions', 'Both successful and failed work must release context.', 'Only after acknowledgments with no exception', 'Those are only the successful paths.', 'Only when the worker exits for deployment', 'Many other jobs can run first.'],
            ['How should B’s authorized context be established?', 'From trusted validated job identity, scoped to this execution', 'The handler should resolve an explicit current job scope.', 'From the last job’s context if the new scope is unavailable', 'Missing context should not fall back to another tenant.', 'Only from the route name that originally dispatched it', 'Route names do not identify authorized tenant data.'],
            ['Which sequence best tests cross-job risk?', 'Run a failing A job and successful B job in the same worker, inspecting state between them', 'A new process per job may hide the retained state.', 'Run one authorized B job in a fresh worker', 'It does not exercise prior failures.', 'Assert all jobs were dispatched to the same queue', 'Queue identity does not prove cleanup.'],
        ],
        ['Give setup, execution, and cleanup rules for each job.', 'Resolve trusted scope and set it for the handler. Ensure failure propagates as intended and cleanup runs in guaranteed exit handling. Deny context-dependent work when context cannot be established.'],
        ['Which test should inspect both query scope and error reporting?', 'Run a throwing tenant A job and a real tenant B report without restarting the worker. Verify the first error remains recorded and B reads exactly its own scoped data.'],
    ),
    '48-3' => $review(
        'Derived data can cross tenant boundaries even when database queries are scoped. Cache keys must represent tenant and relevant policy. Exported files need unique private object identities and current authorization at download.',
        'Repair a tenant dashboard using shared cache and export identities.',
        "Both tenants request the same date range.\nCache key currently reports:summary:current-month.\nExport object currently reports/current.csv.\nOne tenant’s analyst can download only their tenant’s authorized result.",
        ['Name the tenant and policy dimensions needed for cache reuse.', 'Give each export a distinct server-managed identity and record its scope.', 'Authorize retrieval independently of cache and file naming.'],
        'Tenant results stay isolated across cache hits and exports. File possession alone does not grant cross-tenant access.',
        'Follow the identity of results through every derived storage location.',
        'Namespace cache entries by tenant and other result-shaping policy. Keep exports private under generated scoped object identities. Resolve each through an authorized database record and enforce retention.',
        ['Warm one tenant’s cache then run the same query as another.', 'Generate both exports concurrently and compare object keys and bytes.', 'Attempt retrieval by an unauthorized member and verify no file data is returned.'],
        $tenants + ['Laravel filesystem' => 'https://laravel.com/docs/12.x/filesystem'],
        'Two organizations use identical report filters. Their datasets differ. Exports can be generated concurrently, and report access depends on role as well as organization.',
        [
            ['What dimensions should the cache consider?', 'Tenant and any filters or policy dimensions that change visible results', 'Sharing is safe only when the answer is genuinely equivalent.', 'Only filters because the SQL already contains a tenant filter', 'A warm cache can bypass the query entirely.', 'Only tenant even when different roles see different fields', 'Role-dependent responses may collide within one tenant.'],
            ['Which detail prevents concurrent export overwrite?', 'A distinct generated key for each relevant export identity', 'The objects no longer share a fixed name.', 'One shared basename with no tenant or export scope', 'Concurrent writes can overwrite each other.', 'A policy check after both write the same object', 'The data has already collided.'],
            ['What does download authorization need?', 'Current user permission on the export’s persisted scoped record', 'An object key only identifies storage.', 'Only a successful cache hit for the dashboard', 'A report cache does not authorize file retrieval.', 'Only possession of an unexpired file name', 'Names do not establish permission.'],
            ['Which test detects a collision hidden on cold cache?', 'Warm tenant A then request identical filters as tenant B', 'The second request should not reuse A’s result.', 'Clear all cache before every request', 'That removes the overlapping entry.', 'Only verify both cache entries expire eventually', 'Expiry does not demonstrate isolation while entries exist.'],
        ],
        ['Propose the cache and export identity shapes.', 'Scope cache keys by trusted tenant, normalized filters and applicable policy. Use a generated private object per export record and preserve its tenant and purpose for authorized download and cleanup.'],
        ['Which end-to-end test covers information, effects, and authorization?', 'Generate two same-filter exports for separate tenants, validate exact output, and test authorized and denied downloads. Warm one cache and repeat both scoped requests.'],
        label: 'Keep cached results and exports tenant-scoped',
    ),
    '48-4' => $review(
        'Tenant onboarding can span database records, storage, and asynchronous services. Persist an operation with replay-safe steps. Expose readiness only after the essential resources and access controls are verified.',
        'Resume a tenant creation after external storage succeeded but its local response was lost.',
        "Operation T24 creates workspace, private storage prefix, and scoped admin membership.\nWorkspace row committed.\nProvider created the storage prefix, but worker crashed before noting success.\nUI needs pending, ready, and recovery-required outcomes.",
        ['Persist stable identities before calling external services.', 'Resolve existing side effects safely when a step is resumed.', 'Define readiness checks and approved cleanup for a cancelled or irrecoverable creation.'],
        'Worker reuses the original operation and adopts verified existing resources. The tenant becomes ready only after required steps and access checks pass.',
        'A durable workflow does not have to redo completed effects after a crash.',
        'Track steps and results by stable identity, use idempotent or reconciled provisioning actions, verify required configuration, and record pending and failure states. Define safe cleanup for resources the workflow owns.',
        ['Interrupt between provider creation and local acknowledgment.', 'Resume and verify one shared workspace and prefix, with correct permissions.', 'Cancel an incomplete operation and verify only its owned resources enter cleanup.'],
        ['Microsoft saga pattern' => 'https://learn.microsoft.com/en-us/azure/architecture/patterns/saga'] + $queues,
        'Workspace creation needs a customer record, private file resources, and validated administrator access. A status flag currently turns ready after the database insert even if other steps have failed.',
        [
            ['When should the app expose ready?', 'After all required resources and scoped access are verified', 'The ready state should predict a usable tenant.', 'Immediately after assigning a customer ID', 'That does not verify files or access.', 'After sending a welcome message even if setup is pending', 'Notification does not prove readiness.'],
            ['What should a retry do if file provisioning outcome is uncertain?', 'Resolve the existing intended resource using its stable identity', 'That avoids duplicate resources when a provider already acted.', 'Always construct a new resource name', 'This can produce duplicates or orphan data.', 'Mark provisioning successful without checking the result', 'The status would lack evidence.'],
            ['What should cleanup be scoped to?', 'Resources and effects owned by that proven provisioning operation', 'Other tenants’ resources must stay intact.', 'All resources of the same provider type', 'It crosses the operation and tenant boundary.', 'Any resource whose creation time matches', 'Time alone does not establish ownership.'],
            ['Which drill demonstrates recoverability?', 'Crash after one external step and resume the same persisted operation', 'It exercises ambiguous completion and stable step identity.', 'Only create three tenants successfully from scratch', 'No partial state occurs.', 'Only verify the onboarding form has required fields', 'It does not test external effects.'],
        ],
        ['Define a provisioning state model and retry contract.', 'Persist initial intent and stable identities, run bounded recoverable stages, verify ownership and access, then mark ready. Retry or reconcile incomplete steps and escalate or clean up according to policy.'],
        ['Which verification proves no early readiness and no duplicate resources?', 'Interrupt after the external create, observe pending, resume with the same identity, and require one verified resource set before ready.'],
        label: 'Resume tenant onboarding after a partial failure',
    ),
];
