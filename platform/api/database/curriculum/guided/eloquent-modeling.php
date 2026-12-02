<?php

$lab = require __DIR__.'/support/design-lab.php';
$review = require __DIR__.'/support/artifact-exercise.php';
$relations = ['Laravel Eloquent relationships' => 'https://laravel.com/docs/12.x/eloquent-relationships'];
$fixture = ['exercise' => [
    'kind' => 'fixture', 'fileName' => 'exercise.php',
    'requirements' => 'Save the script in a Laravel 12 project root with Composer dependencies installed and PDO SQLite enabled. It creates an in-memory database.',
    'runCommand' => 'php exercise.php',
]];
$eloquent = static function (string $program): string {
    $bootstrap = <<<'PHP'
require __DIR__.'/vendor/autoload.php';

use Illuminate\Container\Container;
use Illuminate\Database\Capsule\Manager;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Events\Dispatcher;

$database = new Manager();
$database->addConnection(['driver' => 'sqlite', 'database' => ':memory:', 'foreign_key_constraints' => true]);
$database->setEventDispatcher(new Dispatcher(new Container()));
$database->bootEloquent();
$connection = $database->getConnection();
PHP;

    return $bootstrap."\n\n".$program;
};

return [
    '12-0' => $lab(
        'A many-to-many link belongs in a joining table. Fields that describe the link, such as one person’s role on one project, belong on that link rather than on either parent.',
        'Load a project member’s role through its membership without changing the member model.',
        ['The fixture stores the project, the member, and their membership separately.', 'The relationship already retrieves the correct member but omits role from the pivot data.', 'Explicitly request role with withPivot. A real schema should also constrain each project/member pair to occur once.'],
        'Starter shows the member but no role. Fixed shows maintainer.',
        'Tell Eloquent which extra pivot column this relationship should return.',
        $eloquent(<<<'PHP'
final class Project extends Model
{
    public $timestamps = false;
    public function members()
    {
        return $this->belongsToMany(Member::class, 'memberships');
    }
}
final class Member extends Model { public $timestamps = false; }
foreach (['projects', 'members'] as $table) {
    $connection->getSchemaBuilder()->create($table, static function (Blueprint $table): void { $table->id(); });
}
$connection->getSchemaBuilder()->create('memberships', static function (Blueprint $table): void {
    $table->foreignId('project_id')->constrained();
    $table->foreignId('member_id')->constrained();
    $table->string('role');
    $table->unique(['project_id', 'member_id']);
});
$connection->table('projects')->insert([['id' => 1], ['id' => 2]]);
$connection->table('members')->insert(['id' => 7]);
$connection->table('memberships')->insert([
    ['project_id' => 1, 'member_id' => 7, 'role' => 'maintainer'],
    ['project_id' => 2, 'member_id' => 7, 'role' => 'viewer'],
]);
$member = Project::findOrFail(1)->members()->firstOrFail();
echo $member->pivot->role ?? 'role missing', PHP_EOL;
PHP),
        "->belongsToMany(Member::class, 'memberships');", "->belongsToMany(Member::class, 'memberships')->withPivot('role');",
        ['Correct member selected' => '$member->getKey() === 7', 'First project role retained' => '$member->pivot->role === "maintainer"', 'Same member has different link role' => 'Project::findOrFail(2)->members()->firstOrFail()->pivot->role === "viewer"', 'Membership is the owner of the role' => '!array_key_exists("role", $member->getAttributes())'],
        $relations,
        'People participate in multiple teams and each team assigns its own role to a person. The same person can be editor on one team and viewer on another.',
        [
            ['Where does the team-specific role belong?', 'On the membership joining the person to a team', 'It describes one relationship rather than either endpoint globally.', 'On the person row', 'That would permit only one global role.', 'On the team row', 'Members of one team can have different roles.'],
            ['What constraint prevents duplicate active memberships in this simple model?', 'A unique team/person pair', 'The invariant concerns the pair.', 'A unique team ID alone', 'That would prevent multiple people joining a team.', 'A unique person ID alone', 'That would prevent one person joining multiple teams.'],
            ['When should membership become a first-class model?', 'When it owns its own lifecycle or substantial behavior', 'The link can become an entity with state and transitions.', 'Whenever a table has a descriptive name', 'Naming does not imply a distinct lifecycle.', 'Only when no source relation exists', 'An assignment model still relates to its endpoints.'],
            ['P is editor in team A and viewer in B. What should an A membership lookup show?', 'Editor', 'The role is scoped to the selected membership.', 'Viewer', 'That role belongs to the B link.', 'Both as one global role', 'The link determines the result.'],
        ],
        ['Sketch the relationship and choose the database constraints.', 'Use a joining table with foreign keys and unique team/person pairs. Define belongsToMany and expose role from the pivot. Promote the record to a model if the assignment gets its own lifecycle.'],
        ['How do you prove roles come from the right links?', 'Seed one person in two teams with different roles and verify both relation outputs. Check duplicate join insertion is refused.'],
    ) + $fixture,
    '12-1' => $review(
        'A tenant scope limits database rows to the organization being operated on. Queue workers need an explicit trusted tenant context because no browser request follows the job into the worker.',
        'Define one reviewed tenant context and show where every export query applies it.',
        "Web export request: company is resolved and authorized.\nBackground job: receives an export ID from the queue.\nAuthoritative export record stores its owner company ID.\nReview needs evidence that job reads use the same scope as web reads.",
        ['The job can load the export record and its server-owned tenant context.', 'Pass that context to a reusable filter and apply it consistently across related reads. Global scope can be a useful default, but any exceptions should be reviewed.', 'Permission checks and row scope are different guarantees. Verify query results with fixtures for separate companies.'],
        'The worker uses a server-derived company scope for its data and keeps authorization at the appropriate boundary.',
        'Ask which persisted record carries the job’s tenant context.',
        'Bind the job to a persisted authorized export and derive its tenant from that record. Apply a named tenant filter in the data access boundary and review intentional scope overrides and raw queries.',
        ['Seed records for two companies with similar names.', 'Verify the authorized job returns only its owner’s records.', 'Verify a job without resolvable scope fails explicitly instead of issuing an unbounded export.'],
        ['Laravel Eloquent query scopes' => 'https://laravel.com/docs/12.x/eloquent#query-scopes', 'Laravel policies' => 'https://laravel.com/docs/12.x/authorization#creating-policies'],
        'A report executes from a saved job record. Company P owns it; the app sometimes dispatches work outside an HTTP request.',
        [
            ['Where can the job find its trusted reporting scope?', 'The authoritative report record and its persisted owner', 'This context survives the request lifecycle.', 'The previous job’s in-memory company', 'A worker can process multiple unrelated tasks.', 'A display title from the report filename', 'A filename does not establish tenant ownership.'],
            ['What does a local query scope help centralize?', 'A reusable data predicate required by reporting queries', 'Callers can apply the same filtering rule.', 'Every form’s screen labels', 'Query scopes shape results rather than UI text.', 'All authorization decisions by itself', 'Scope and ability checks are distinct.'],
            ['Why review deliberate scope overrides and raw queries?', 'They may not inherit the normal model filter', 'The required boundary must be explicit on these paths.', 'Raw queries cannot filter rows', 'They can filter, but the rule is not automatically inherited.', 'Cached results always contain only one company', 'Cache boundaries also need explicit keys and scope.'],
            ['The worker cannot establish the report’s owner. What should it do?', 'Stop without querying tenant data', 'The intended scope is unresolved.', 'Query every company as a fallback', 'That is outside the requested scope.', 'Use whichever company ran most recently', 'It could be unrelated to the report.'],
        ],
        ['Design a tenant context that is safe across HTTP and background entry points.', 'Resolve and validate the owner at each authoritative entry. Pass it explicitly to the query boundary, define required policy checks, and fail when trusted context cannot be established.'],
        ['What should a scope regression test measure?', 'Use two tenants with overlapping fixture attributes. Run both entry points and assert exact scoped IDs and no unbounded result if the job context is missing.'],
        label: 'Trace the reporting scope',
    ),
    '12-2' => $lab(
        'Mass assignment selects which model attributes may be assigned in bulk. An endpoint’s narrower intent still matters even when all supplied fields are generally fillable.',
        'Update a display name without incidentally overwriting the separate locale preference.',
        ['The profile model supports both name and locale in other workflows.', 'The starter passes the entire payload to fill.', 'Map the name explicitly for this endpoint. Keep sensitive account changes outside this ordinary update.'],
        'Starter name update also changes locale. Fixed changes only display_name.',
        'Select only the columns this particular operation owns.',
        <<<'PHP'
require __DIR__.'/vendor/autoload.php';

use Illuminate\Database\Eloquent\Model;

final class Profile extends Model {
    protected $fillable = ['display_name', 'locale'];
}
function updateDisplayName(Profile $profile, array $validated): void
{
    $profile->fill($validated);
}
$profile = new Profile(['display_name' => 'Sam', 'locale' => 'en']);
updateDisplayName($profile, ['display_name' => 'Samira', 'locale' => 'fr']);
echo $profile->getAttribute('display_name'), ' ', $profile->getAttribute('locale'), PHP_EOL;
PHP,
        '$profile->fill($validated);', '$profile->fill(["display_name" => $validated["display_name"]]);',
        ['Name is updated' => '$profile->getAttribute("display_name") === "Samira"', 'Separate locale stays unchanged' => '$profile->getAttribute("locale") === "en"', 'Only name is changed in a fresh persisted snapshot' => '(static function (): bool { $p = new Profile(["display_name" => "A", "locale" => "en"]); $p->syncOriginal(); updateDisplayName($p, ["display_name" => "B"]); return array_keys($p->getDirty()) === ["display_name"]; })()', 'Model still supports locale elsewhere' => '(new Profile(["locale" => "fr"]))->getAttribute("locale") === "fr"'],
        ['Laravel Eloquent mass assignment' => 'https://laravel.com/docs/12.x/eloquent#mass-assignment'],
        'A contact display-name endpoint receives validated display_name. The model also supports timezone updates in a different feature.',
        [
            ['Why keep an endpoint-level mapping?', 'The model’s fillable set can be broader than this operation’s intent', 'An explicit mapping defines the permitted change for one workflow.', 'Eloquent fillable checks always represent current endpoint permissions', 'It is a model assignment rule.', 'Input mapping removes the need to validate values', 'Values still need a field contract.'],
            ['Where should a restricted account change be authorized?', 'At its own operation boundary using the appropriate policy', 'A bulk attribute list alone does not establish permission.', 'In the retrieve-only profile response', 'The permission matters before the state change.', 'In an HTML input placeholder', 'A placeholder cannot enforce server policy.'],
            ['What should be used when calling fill?', 'Explicit fields selected from validated input', 'Unexpected attributes stay outside the command.', 'Every field from the raw body', 'That can exceed the operation’s intended inputs.', 'Only the model class name', 'The operation still needs actual field values.'],
            ['The name changes while timezone is present in a broader payload. What should this endpoint update?', 'Only display_name', 'This is a name-only operation.', 'Both fields automatically', 'Timezone is handled separately.', 'Neither field, because two keys were present', 'The scenario allows explicit selection of the name.'],
        ],
        ['Show how to make a name-edit action independent of mutable model rules.', 'Validate the intended display name and map it explicitly into the action. Authorize the resource update and keep separate preference or account-management changes on their own approved paths.'],
        ['Which assertion ensures a future fillable change does not widen the endpoint?', 'Invoke the name-only boundary with a fixture containing another ordinarily fillable preference. Assert the name changes and the preference remains unchanged.'],
    ) + ['exercise' => [...$fixture['exercise'], 'requirements' => 'Save the script in a Laravel 12 project root with Composer dependencies installed. It does not connect to a database.']],
    '12-3' => $review(
        'An encrypted cast can protect stored representation and decrypt on model access. That changes what the database can compare, search, or sort.',
        'Choose a data model that supports secure notes and a separate sortable public category.',
        "Appointment record: private note and a non-sensitive status category.\nNeed: read note for authorized users; filter weekly dashboard by category.\nDraft: encrypt both fields and use a conventional WHERE and index on the encrypted category.",
        ['An encrypted field can be decrypted by the model but its stored ciphertext is not the normal plaintext query value.', 'Keep the non-sensitive category queryable and apply an encrypted cast to the note if the threat model requires it.', 'Budget for ciphertext length, configured key handling, and an explicit rotation strategy. Keep note access behind resource permission.'],
        'The dashboard filters the public category without searching encrypted note bytes.',
        'Separate fields that must be queried normally from fields that only need controlled reading.',
        'Use a supported encrypted cast for the private note and a queryable representation for the non-sensitive category. Validate note access and plan key rotation, migrations, and field capacity.',
        ['Create and read back a note through the model.', 'Verify the stored value does not equal the plaintext fixture.', 'Run the exact category filter and check the expected records.'],
        ['Laravel encrypted casting' => 'https://laravel.com/docs/12.x/eloquent-mutators#encrypted-casting'],
        'A draft encrypts a searchable issue category using the same encrypted cast as a private note. Categorized counts must still run inside the database.',
        [
            ['What should be established before choosing an encrypted cast?', 'Which operations need to query the stored field', 'Encryption changes how values can be indexed and compared.', 'Only the field name length', 'The field’s required behavior matters more.', 'Whether the frontend uses dark mode', 'Theme does not determine the persistence model.'],
            ['What does access through the Eloquent model offer?', 'Decryption of the cast value through the supported application path', 'The cast transforms storage representation.', 'An unrestricted permission to view the note', 'Authorization is a separate requirement.', 'Automatic plaintext indexes on ciphertext', 'The database does not receive an ordinary plaintext field.'],
            ['What storage change should be checked before releasing the cast?', 'Column capacity for the encrypted representation', 'Ciphertext can need more space than the original text.', 'Only the display font size', 'Display does not affect stored bytes.', 'A reduction in every field’s type size', 'Encryption may expand the representation.'],
            ['Which value should the dashboard filter on in this scenario?', 'The supported queryable non-sensitive category', 'It matches the explicit reporting requirement.', 'Encrypted note content', 'This reporting action does not need private note values.', 'The encryption key', 'Key material is not application filter data.'],
        ],
        ['Describe a migration design that protects notes and retains reporting.', 'Keep the required safe sort/filter attributes queryable. Encrypt private note data through the supported cast with suitable field capacity and a planned rotation/migration path. Maintain explicit authorization.'],
        ['Which tests should establish that application behavior still works?', 'Assert an authorized model round trip, confirm plaintext is not stored, exercise the category filter, and verify that plaintext note data does not appear in unrelated responses.'],
        label: 'Separate storage protection from query needs',
    ),
    '12-4' => $lab(
        'A set-based update sends SQL directly without loading each model. Per-model saved and updated events belong to the model lifecycle and do not run for every row in a mass update.',
        'Preserve per-model audit behavior when activating pending tasks in bounded batches.',
        ['Two pending rows change in the starter.', 'The updated listener sees no model updates because the builder changed the rows directly.', 'Process the pending models via chunkById and save each when lifecycle events are required. For large operations, design an explicit stable batch effect instead if per-row overhead is unnecessary.'],
        'Starter records zero model events. Fixed records the two changed IDs.',
        'Choose a write path that actually runs the Eloquent model lifecycle.',
        $eloquent(<<<'PHP'
final class Task extends Model { public $timestamps = false; }
$connection->getSchemaBuilder()->create('tasks', static function (Blueprint $table): void {
    $table->id();
    $table->string('state');
});
$connection->table('tasks')->insert([
    ['id' => 1, 'state' => 'pending'],
    ['id' => 2, 'state' => 'pending'],
    ['id' => 3, 'state' => 'active'],
]);
$updated = [];
Task::updated(static function (Task $task) use (&$updated): void { $updated[] = $task->getKey(); });
Task::query()->where('state', 'pending')->update(['state' => 'active']);
echo json_encode($updated, JSON_THROW_ON_ERROR), PHP_EOL;
PHP),
        "Task::query()->where('state', 'pending')->update(['state' => 'active']);",
        <<<'PHP'
Task::query()->where('state', 'pending')->chunkById(2, static function ($tasks): void {
    foreach ($tasks as $task) {
        $task->state = 'active';
        $task->save();
    }
});
PHP,
        ['Every matching row became active' => 'Task::query()->where("state", "active")->count() === 3', 'Expected individual events fired' => '$updated === [1, 2]', 'No event for already-active task' => '!in_array(3, $updated, true)', 'No pending rows remain' => 'Task::query()->where("state", "pending")->count() === 0'],
        ['Laravel Eloquent events and mass updates' => 'https://laravel.com/docs/12.x/eloquent#events'],
        'A nightly operation updates orders with one builder update query. The code expects an updated listener to publish a change event for each matching model.',
        [
            ['Why can the rows change without any per-model events?', 'The builder did not retrieve and save individual models', 'It sent a set-based database operation.', 'Database changes cannot have any observable side effects', 'The issue is specifically Eloquent lifecycle events.', 'The status field is a string', 'Event dispatch does not depend on that datatype.'],
            ['What option can preserve individual model events?', 'Process bounded batches of model instances and save each changed model', 'This uses the model lifecycle explicitly.', 'Call the same bulk update from a second controller', 'That does not change event behavior.', 'Assert a listener exists without testing dispatch', 'Registration alone is insufficient.'],
            ['What alternative can support very large updates?', 'An explicit batch side-effect mechanism with durable and idempotent handling', 'Observable work can be coordinated without requiring observers per row.', 'Ignore every downstream effect', 'That breaks the stated business requirement.', 'Increase the page font size', 'Display is unrelated to execution.'],
            ['How many updated events does the single builder mass update dispatch for its matching rows?', 'Zero per-model updated events', 'Model instances were not retrieved and saved individually.', 'One event per row automatically', 'That behavior belongs to model lifecycle operations.', 'A random subset of events', 'The stated difference is deliberate.'],
        ],
        ['Choose the execution path for thousands of rows that also need downstream work.', 'Use controlled model batches if observers represent necessary per-row logic and the cost fits. Otherwise make a durable batch effect explicit. Preserve atomicity where required and make retries idempotent.'],
        ['How would you detect this regression rather than only checking the final status?', 'Run the update with known matching and nonmatching rows, then verify both their final states and the exact expected event or outbox identities.'],
    ) + $fixture,
    '12-5' => $lab(
        'An Eloquent builder describes a future SQL query. Calling get loads its rows into a collection. Filtering after that point happens in PHP and can load far more rows than the caller needs.',
        'Return the two open reports in the same order while materializing only those two rows.',
        ['The fixture counts the rows materialized by get.', 'The starter loads all five, then throws away three with a Collection filter.', 'Push the status predicate into the builder before get. Keep transformations that really need PHP in the smaller result.'],
        'Starter reports five loaded rows. Fixed reports two, with the same result IDs.',
        'Place the status filter on the builder, before get executes.',
        $eloquent(<<<'PHP'
final class Report extends Model { public $timestamps = false; }
$connection->getSchemaBuilder()->create('reports', static function (Blueprint $table): void {
    $table->id();
    $table->string('status');
});
$connection->table('reports')->insert([
    ['id' => 1, 'status' => 'closed'], ['id' => 2, 'status' => 'open'],
    ['id' => 3, 'status' => 'closed'], ['id' => 4, 'status' => 'open'],
    ['id' => 5, 'status' => 'closed'],
]);
$loaded = Report::query()->orderBy('id')->get();
$ids = $loaded->where('status', 'open')->pluck('id')->values()->all();
echo json_encode($ids, JSON_THROW_ON_ERROR), ' loaded: ', $loaded->count(), PHP_EOL;
PHP),
        "Report::query()->orderBy('id')->get();", "Report::query()->where('status', 'open')->orderBy('id')->get();",
        ['Exact order preserved' => '$ids === [2, 4]', 'Only matching rows materialized' => '$loaded->count() === 2', 'Loaded records satisfy filter' => '$loaded->every(static fn (Report $r): bool => $r->status === "open")', 'Source still has all five rows' => 'Report::query()->count() === 5'],
        ['Laravel Query Builder' => 'https://laravel.com/docs/12.x/queries', 'Laravel Collections' => 'https://laravel.com/docs/12.x/collections'],
        'A dashboard first calls Item::query()->get(), then Collection::where("state", "new"), then count(). The desired result is only the new item count.',
        [
            ['At which point does the example materialize the entire result?', 'The call to get', 'The builder runs the select and loads models into PHP.', 'When the Collection::where later executes', 'The result has already been loaded.', 'When the model class is imported', 'Importing a type does not query data.'],
            ['What should run in SQL for this result?', 'The state predicate and count aggregate', 'The database can return the single required count.', 'Only a copy of the whole dataset', 'That leaves unnecessary work and transfer.', 'The screen’s date formatting logic', 'This is unrelated to the count.'],
            ['When is a collection still useful?', 'For transformations over an already bounded loaded set', 'PHP behavior can be appropriate once the result size is controlled.', 'Whenever the data grows without limit', 'Materializing everything can exhaust memory.', 'Only when there are no records', 'Useful transformations can operate on populated sets too.'],
            ['There are 30 rows and only four are new. What should the SQL count return?', '4', 'It counts rows satisfying the state predicate.', '30', 'That ignores the required predicate.', 'An array containing the four rows', 'A count returns one numeric result.'],
        ],
        ['Rewrite the dashboard’s loading strategy and indicate where formatting could still occur.', 'Put filter and count on the builder and retrieve the aggregate. If displaying rows rather than just a number, paginate or limit in SQL and format the bounded result with a collection.'],
        ['How would you demonstrate less materialized work without changing results?', 'Seed a representative mix of states, assert the same exact result, inspect the actual SQL or query log for the database filter, and measure loaded row count or memory for comparable data sizes.'],
    ) + $fixture,
    '12-6' => $lab(
        'A one-to-one relation is a business cardinality rule. Declaring hasOne describes how a model reads a related object, but a database constraint prevents a second related record from being stored.',
        'Enforce one profile for each customer while still allowing different customers to have profiles.',
        ['A foreign key makes profile ownership refer to an existing customer.', 'The starter does not make that ownership key unique, so a second profile can be created for the same customer.', 'Make customer_id unique in profiles. Use hasOne and belongsTo for navigation, with deletion behavior chosen for the domain.'],
        'Starter accepts a duplicate profile. Fixed rejects it while permitting another customer’s profile.',
        'Enforce uniqueness on the profile’s owner key, not on the profile’s own ID.',
        $eloquent(<<<'PHP'
function addProfile($connection, int $owner): bool
{
    try {
        return $connection->table('profiles')->insert(['customer_id' => $owner]);
    } catch (Illuminate\Database\QueryException $error) {
        if ((string) $error->getCode() !== '23000') { throw $error; }
        return false;
    }
}
$connection->getSchemaBuilder()->create('customers', static function (Blueprint $table): void {
    $table->id();
});
$connection->getSchemaBuilder()->create('profiles', static function (Blueprint $table): void {
    $table->id();
    $table->foreignId('customer_id')->constrained();
});
$connection->table('customers')->insert([['id' => 1], ['id' => 2]]);
$first = addProfile($connection, 1);
$duplicate = addProfile($connection, 1);
$other = addProfile($connection, 2);
echo $duplicate ? 'duplicate allowed' : 'duplicate rejected', PHP_EOL;
PHP),
        "foreignId('customer_id')->constrained()", "foreignId('customer_id')->unique()->constrained()",
        ['First profile accepted' => '$first', 'Duplicate profile rejected' => '!$duplicate', 'Another owner can have a profile' => '$other', 'Two profiles persisted' => '$connection->table("profiles")->count() === 2', 'A nonexistent owner is rejected' => '!addProfile($connection, 3)'],
        $relations + ['Laravel foreign key constraints' => 'https://laravel.com/docs/12.x/migrations#foreign-key-constraints'],
        'Each account may have one preference row and many orders. Each order may have many lines. A unique constraint exists only on each table’s primary key.',
        [
            ['What should database uniqueness protect for preferences?', 'The owner account ID in the preferences table', 'The cardinality permits at most one row per account.', 'Only the preference row’s primary key', 'Two rows can still have different IDs and the same owner.', 'The account ID in the orders table', 'That would incorrectly limit the account to one order.'],
            ['Where does order_id belong for a one-to-many order/line relationship?', 'On the line table', 'Each line references the one order to which it belongs.', 'Only on the order table', 'An order can have several lines and needs their inverse relationship.', 'In the display label', 'The relationship needs persisted identity.'],
            ['What does declaring hasOne alone guarantee about concurrent writes?', 'It describes reads but does not enforce write uniqueness', 'The storage invariant needs a constraint or equivalent design.', 'The database rejects every second write automatically', 'No unique database rule was added by the method declaration.', 'No model can read the related row', 'The relation is usable for retrieval.'],
            ['Two writes create preferences for one account under the correct uniqueness rule. What should remain?', 'At most one preference row', 'The database enforces the owner key uniqueness.', 'Two rows with different preference IDs', 'That still violates the owner cardinality.', 'No rows by definition', 'One admissible write can succeed.'],
        ],
        ['Design the three relations and the appropriate integrity constraints.', 'Use account_id on preferences and orders, and order_id on lines. Add foreign keys to each and make only preferences.account_id unique. Define parent hasOne or hasMany and child belongsTo appropriately.'],
        ['Which storage tests verify both allowed and rejected cardinalities?', 'Assert two orders for one account work, a second preference for that account fails, and an orphan line is refused. Verify both navigation directions use the correct foreign keys.'],
    ) + $fixture,
    '12-7' => $review(
        'A polymorphic record can reference more than one kind of owner through a type and ID pair. The type is part of persistence, so it should remain stable as implementation classes move.',
        'Design stable attachment ownership for reports and audit entries and support mixed-owner reads.',
        "Attachment schema contains owner_type and owner_id.\nRows currently store PHP class names for reports and audits.\nA refactor will move those class namespaces.\nThe attachment index page loads both owner types.",
        ['A fully qualified class name turns namespace changes into stored-data changes.', 'Define stable morph aliases such as report and audit and plan a data migration for old values.', 'Authorize each resolved owner and index the type and ID pair. Normal foreign keys cannot directly target several possible owner tables with one column.'],
        'The stored aliases stay stable after the rename, and mixed-owner retrieval uses explicit relation loading.',
        'Separate the stored business identity from PHP namespace details.',
        'Use a morph map with stable aliases and migrate existing records. Define morphTo and inverse relations, authorize the resolved resource, and test mixed eager loads and missing owners.',
        ['Verify records of both types resolve after moving classes.', 'Assert type and ID together identify the correct owner when IDs overlap.', 'Compare mixed-owner query counts and test the documented missing-owner behavior.'],
        $relations,
        'Comments can belong to articles or videos. Existing rows store explicit article and video aliases. Article ID 8 and video ID 8 both exist.',
        [
            ['Which values identify the owner of a comment?', 'The owner type alias together with the owner ID', 'The same numeric ID can exist in several target tables.', 'The ID alone', 'That cannot distinguish article 8 from video 8.', 'The final class namespace alone', 'That gives no specific row ID.'],
            ['Why use explicit morph aliases?', 'To decouple stored values from namespaced PHP classes', 'The stable alias can map to a renamed implementation.', 'To remove authorization requirements', 'The resolved target still has its own policy.', 'To make all target records share one schema', 'The target tables are still distinct.'],
            ['What should a migration verify when converting old class-name values?', 'Both existing target types still resolve without orphaned references', 'A mapping change must account for stored data.', 'Only the new controller filename', 'The important behavior concerns persisted references.', 'That all historical rows disappear', 'Existing references should remain valid.'],
            ['The row stores video and ID 8. Which owner belongs to it?', 'The video with ID 8', 'The type determines the target table and model.', 'The article with ID 8', 'The numeric coincidence is irrelevant.', 'Both owners simultaneously', 'The stored pair names one owner.'],
        ],
        ['Describe how to support a renamed model and typed eager loading.', 'Register stable aliases, migrate any class-name type values, and load the intended targets for each supported type. Apply the appropriate resource authorization and verify query growth for mixed targets.'],
        ['How would you catch wrong-type resolution and invalid references?', 'Seed equal IDs in different owner tables plus a missing owner. Verify every alias resolves to the exact intended type or designated missing behavior and grants no additional permission.'],
        label: 'Review the stored ownership contract',
    ),
];
