<?php

$lab = require __DIR__.'/support/design-lab.php';
$review = require __DIR__.'/support/artifact-exercise.php';
$routing = ['Laravel scoped implicit model binding' => 'https://laravel.com/docs/12.x/routing#implicit-model-binding-scoping'];
$validation = ['Laravel FormRequest validation and authorization' => 'https://laravel.com/docs/12.x/validation#form-request-validation'];
$local = ['exercise' => [
    'kind' => 'fixture', 'fileName' => 'exercise.php',
    'requirements' => 'Save the download in a Laravel 12 project root with Composer dependencies installed. Use PHP 8.3 or later.',
    'runCommand' => 'php exercise.php',
]];

return [
    '11-0' => $review(
        'The parent in a nested route tells the server where to resolve the child. Scoped binding establishes that relationship; a policy separately decides who can act.',
        'Design nested task resolution so an action only receives a task that belongs to its resolved project.',
        "Route: /projects/{project}/tasks/{task}\nRelationship: Project has many Task records.\nRequired decisions: parent scope, child membership, then permission to update.\nCurrent review note: property ownership comes from the bound relationship.",
        ['Resolve the project in the intended request scope.', 'Resolve the child using Laravel scoped binding or the parent’s task relation, with an explicit missing result.', 'Pass the resolved task to the update policy. Scope and permission protect different parts of the request path.'],
        'The route supplies an in-scope task only, and the policy still decides whether the update runs.',
        'Start with the server-known relationship rather than ownership fields included in request data.',
        'Configure scoped nested bindings, or explicitly resolve through $project->tasks(). Resolve tenant scope from request context and check the task update policy. Define not-found behavior for a missing scoped child and forbidden behavior for a policy denial.',
        ['Confirm a belonging child resolves by its documented public identifier.', 'Confirm the relation-only resolution returns no child for an unrelated fixture.', 'Assert a denied policy leaves the scoped record unchanged.'],
        $routing + ['Laravel policies' => 'https://laravel.com/docs/12.x/authorization#creating-policies'],
        'An update endpoint uses a bound Board and Card. The Card relationship is already scoped to the Board. A policy still evaluates the current viewer.',
        [
            ['What is established by the scoped binding?', 'The resolved card belongs to the resolved board', 'The relationship guides resolution.', 'The viewer can modify every card', 'The policy still controls actions.', 'The full request body is validated', 'Binding resolves route models, not arbitrary fields.'],
            ['Which input should determine the trusted parent for card resolution?', 'The board resolved through server-side request scope', 'The relationship is an authoritative basis for lookup.', 'A hidden owner field in the edit form', 'The form can contain untrusted inputs.', 'A label shown next to the update button', 'A label does not establish ownership.'],
            ['Which decision belongs to the policy?', 'Whether the actor can modify the resolved in-scope card', 'Scope does not imply update permission.', 'Which adapter connects to the database', 'Storage wiring is separate.', 'How route parameter names are displayed', 'Display naming does not determine authorization.'],
            ['The card belongs to the board but the policy denies the update. What should happen?', 'The protected update does not run', 'The relationship passed but permission did not.', 'The update proceeds because binding succeeded', 'Binding is not authorization.', 'A replacement card is created', 'The request asked to update the resolved card.'],
        ],
        ['Describe the boundary between route resolution and permission.', 'Establish the in-scope board and resolve its card through a scoped relation. Then authorize the exact action on that model before applying any validated update.'],
        ['Which checks prove the two gates act independently?', 'Test a valid in-scope card, a fixture that is not in the relationship, and an in-scope card with denied update permission. Verify only authorized work changes data.'],
        label: 'Review the nested model boundary',
    ),
    '11-1' => $lab(
        'A FormRequest separates rule checks about the submitted fields from policy checks about the actor. A valid amount cannot confer permission, and permission cannot make an invalid amount valid.',
        'Classify the four combinations of permission and validation without running the action for a rejected request.',
        ['The policy result arrives from a trusted test double.', 'The starter returns accepted for every authorized request, even when field rules report a problem.', 'Validate after the policy decision and pass only validated fields into the action. The exercise models the outcome decisions separately.'],
        'Authorized but invalid becomes validation error; denied requests remain forbidden.', 'Find the missing decision after the policy guard.',
        <<<'PHP'
function decision(bool $allowed, bool $validInput): string
{
    if (!$allowed) { return 'forbidden'; }
    return 'accepted';
}
echo decision(true, false), PHP_EOL;
PHP,
        "return 'accepted';", "return \$validInput ? 'accepted' : 'validation error';",
        ['Authorized valid request accepted' => 'decision(true, true) === "accepted"', 'Authorized invalid request rejected' => 'decision(true, false) === "validation error"', 'Denied valid request still forbidden' => 'decision(false, true) === "forbidden"', 'Denied invalid request still forbidden' => 'decision(false, false) === "forbidden"'],
        $validation,
        'A publish action uses a FormRequest. The title must be a nonempty string, and publish access depends on the resolved document and current actor.',
        [
            ['Where should the title shape requirement live?', 'In rules or a dedicated input validator', 'It concerns the submitted data shape.', 'Only in the publish permissions', 'Permissions do not validate field contents.', 'Only in frontend input attributes', 'Server-side callers may bypass the form.'],
            ['What should authorize evaluate?', 'Whether the current actor can publish the resolved document', 'That is the permission check for the precise resource.', 'Whether the title has at least one character', 'That is a field rule.', 'Whether the response uses JSON or HTML', 'Response formatting is handled separately.'],
            ['Which data should the action receive?', 'An explicit validated payload plus trusted context', 'The mapping protects the action boundary from unintended inputs.', 'All raw submitted fields', 'Unexpected fields would reach business logic.', 'Only the boolean authorization result', 'The action still needs the validated title.'],
            ['The actor is permitted but sends a blank title. Which outcome fits?', 'A validation failure without publication', 'The actor passes permission but fails the input contract.', 'Publication because the actor has access', 'Permission does not bypass rules.', 'A permission grant for all other documents', 'The request concerns one resource.'],
        ],
        ['Describe the request object and action responsibilities for publishing.', 'Use authorize or the appropriate policy to check the user and document. Use rules for field constraints. Map validated inputs to the command and let the action apply the publishing invariant and transaction.'],
        ['Give the tests that prove valid-looking requests do not bypass permission.', 'Compare an allowed actor with valid input, the same actor with an invalid title, and a denied actor with valid input. Assert only the allowed valid case makes a state change.'],
    ),
    '11-2' => $review(
        'Uniqueness during an update must distinguish keeping your own value from taking a value that belongs to another active record. Application validation improves feedback, and a matching database constraint handles races.',
        'Choose the correct update rule for an unchanged account email and a conflict with another record.',
        "Bound account: ID 42, email ava@example.test\nOther account: ID 57, email kai@example.test\nTwo attempted values for account 42: unchanged ava@example.test and occupied kai@example.test\nStarter rule: require a unique email across all rows.",
        ['The starter counts account 42 as its own conflict when the email has not changed.', 'Authorize the update and let the uniqueness rule ignore the trusted bound account.', 'Keep the database uniqueness policy aligned. Translate an eventual constraint violation into the documented feedback if another request wins a race.'],
        'The unchanged value is allowed. The value owned by account 57 remains a conflict.',
        'Exclude the row being updated, using the already bound model.',
        'Use Rule::unique for the email and ignore the trusted bound account in update validation. Keep the matching database unique constraint and handle the resulting conflict at the write boundary.',
        ['Confirm unchanged email succeeds.', 'Confirm another record’s email is rejected.', 'Verify concurrent conflicting changes leave exactly one owner of the value.'],
        ['Laravel unique validation rule and ignored models' => 'https://laravel.com/docs/12.x/validation#rule-unique'],
        'A team updates project slugs. Slugs are unique per organization, and the project is bound and authorized. One caller keeps its own slug; two others race for a new slug.',
        [
            ['What row should be ignored when validating the update?', 'Only the trusted bound project itself', 'Its unchanged value should not conflict with its own row.', 'Every row in its organization', 'That would disable the intended scoped uniqueness check.', 'Any row with a similar display name', 'Display names do not identify the row being updated.'],
            ['What must match the organization-scoped validator?', 'The database constraint for the same scope and value', 'The database handles concurrent writes even if two validations pass.', 'A global count of projects', 'A count cannot enforce unique slugs.', 'The UI display order', 'Ordering is unrelated to uniqueness.'],
            ['Why keep conflict handling at write time?', 'Another transaction can act after validation', 'A pre-check does not reserve the value.', 'The database always repeats the application validator verbatim', 'The actual constraint outcome is independent.', 'The write no longer uses the resolved organization', 'It still must use trusted scope.'],
            ['The project keeps its current slug and no other row owns it. What should validation do?', 'Pass', 'The project itself is excluded from the conflict check.', 'Reject as a duplicate of itself', 'That is the update-specific defect.', 'Move the project to another organization', 'Changing scope is outside this update.'],
        ],
        ['Specify validation and persistence for an organization-scoped project slug.', 'Use the authorized bound model for the ignore decision, scope to the trusted organization, and enforce the same organization/slug pair with a composite unique constraint. Translate conflicts without changing unrelated rows.'],
        ['Which checks expose both self-collision and race errors?', 'Keep a slug unchanged, change it to a slug held by a different project in the same organization, and run two writes claiming a free slug. Verify one of the concurrent claims survives.'],
        label: 'Inspect the two update outcomes',
    ),
    '11-3' => $lab(
        'Validate both a list and each record inside it. Being an array is only the outer shape; the application also needs bounded lengths, allowed fields, and valid element values.',
        'Accept one to three rows containing a valid product ID and positive quantity.',
        ['The starter only checks the outer list length.', 'Add a rule for each row’s allowed keys and rules for the nested fields.', 'In a real order flow, map only validated fields and derive prices separately from authoritative data.'],
        'Starter accepts the zero quantity. Fixed rejects it.', 'Add rules for items.* and the values beneath each item.',
        <<<'PHP'
require __DIR__.'/vendor/autoload.php';

use Illuminate\Translation\ArrayLoader;
use Illuminate\Translation\Translator;
use Illuminate\Validation\Factory;

function orderInput(Factory $validator, array $rows): bool
{
    return $validator->make(['items' => $rows], [
        'items' => 'required|array|list|min:1|max:3',
    ])->passes();
}
$validator = new Factory(new Translator(new ArrayLoader(), 'en'));
echo orderInput($validator, [['product_id' => 1, 'quantity' => 0]]) ? 'accepted' : 'rejected', PHP_EOL;
PHP,
        "'items' => 'required|array|list|min:1|max:3',",
        <<<'PHP'
'items' => 'required|array|list|min:1|max:3',
        'items.*' => 'required|array:product_id,quantity',
        'items.*.product_id' => 'required|integer|min:1',
        'items.*.quantity' => 'required|integer|min:1',
PHP,
        ['Accept one complete row' => 'orderInput($validator, [["product_id" => 1, "quantity" => 2]])', 'Reject zero quantity' => '!orderInput($validator, [["product_id" => 1, "quantity" => 0]])', 'Reject missing product ID' => '!orderInput($validator, [["quantity" => 3]])', 'Reject unknown row key' => '!orderInput($validator, [["product_id" => 1, "quantity" => 2, "label" => "unexpected"]])', 'Reject empty list' => '!orderInput($validator, [])'],
        ['Laravel nested array input validation' => 'https://laravel.com/docs/12.x/validation#validating-nested-array-input'],
        'A batch restock request takes 1–3 rows. Each row must have product_id and positive quantity. The application accepts only those columns.',
        [
            ['What must be checked in addition to requiring items to be an array?', 'Every row’s allowed keys and individual field values', 'An outer shape check says little about each element.', 'Only the top-level request size in bytes', 'Small requests can still contain invalid rows.', 'The account display name', 'It does not establish row validity.'],
            ['Where is a maximum of three rows enforced?', 'On the list itself', 'The count bound is independent of each row’s validity.', 'Only on the product ID field', 'The ID does not represent the list length.', 'Only by the UI add-row button', 'Other clients can send their own requests.'],
            ['What should decide whether duplicate product rows are combined?', 'An explicit domain policy and test', 'Duplicate semantics affect the resulting operation.', 'The array index order by chance', 'That does not define a stable policy.', 'The shape rule alone', 'Valid duplicates can still need a business decision.'],
            ['There are two rows, but the second quantity is zero. What should the batch validator return?', 'A validation failure identifying the second row’s quantity', 'The list size passes, but an element rule fails.', 'Success because the first row is valid', 'Every submitted row must satisfy the contract.', 'An implicit deletion of the second row', 'Silently removing data is not the stated API.'],
        ],
        ['Define the request rules and downstream mapping.', 'Require a bounded list, validate each row and both required values, and reject unrecognized keys for this API. Map validated values into an explicit command and apply product existence and duplicate rules separately.'],
        ['Give tests that distinguish outer and inner validation.', 'Check a complete valid batch, an oversized list, a row missing an ID, one with a zero quantity, and an extra key. Confirm failures do not create any batch effects.'],
    ) + $local,
    '11-4' => $lab(
        'A wildcard route can match words that belong to a specific page. Constrain what the wildcard represents so route selection follows the actual contract.',
        'Route export to the literal route and report numbers to the detail route.',
        ['The report detail route is registered first and accepts any segment.', 'When the router sees export, the wildcard matches it as a report.', 'Constrain report to a numeric identifier. Verify the named export and detail routes before and after route caching in an application.'],
        'Starter matches /reports/export to reports.show. Fixed selects reports.export.', 'The report parameter is a numeric ID.',
        <<<'PHP'
require __DIR__.'/vendor/autoload.php';

use Illuminate\Container\Container;
use Illuminate\Events\Dispatcher;
use Illuminate\Http\Request;
use Illuminate\Routing\Router;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

function selectedRoute(string $path): ?string
{
    $container = new Container();
    $router = new Router(new Dispatcher($container), $container);
    $router->get('/reports/{report}', static fn () => 'show')->name('reports.show');
    $router->get('/reports/export', static fn () => 'export')->name('reports.export');
    try {
        return $router->getRoutes()->match(Request::create($path, 'GET'))->getName();
    } catch (NotFoundHttpException) {
        return null;
    }
}
echo selectedRoute('/reports/export'), PHP_EOL;
PHP,
        "->name('reports.show');", "->whereNumber('report')->name('reports.show');",
        ['Literal export route selected' => 'selectedRoute("/reports/export") === "reports.export"', 'Numeric ID selects details' => 'selectedRoute("/reports/17") === "reports.show"', 'Unsupported segment returns not found' => 'selectedRoute("/reports/unknown") === null', 'Another numeric route matches' => 'selectedRoute("/reports/950") === "reports.show"'],
        ['Laravel route parameter constraints' => 'https://laravel.com/docs/12.x/routing#regular-expression-constraints', 'Laravel route caching' => 'https://laravel.com/docs/12.x/routing#route-caching'],
        'Routes include /tickets/archive as a literal list action and /tickets/{ticket} as a detail action where ticket is a numeric ID.',
        [
            ['What limits the detail route to its contract?', 'A numeric route constraint on ticket', 'That keeps literal words outside the ID route.', 'A shorter controller method name', 'Route matching does not inspect its length.', 'A UI label containing a number', 'The router matches the actual request path.'],
            ['What should route:list help inspect?', 'Route names, methods, patterns, and middleware', 'These are useful deployment and diagnosis inputs.', 'The initial values of each database model', 'Listing routes does not load arbitrary records.', 'The encoded response body', 'It reports routing configuration rather than responses.'],
            ['What should a release verify after building the route cache?', 'Representative requests still resolve to the intended handlers', 'The deployed cache should represent the current application routes.', 'Only that the cache file is nonempty', 'That does not prove current mappings.', 'That all route constraints were removed', 'Constraints remain part of the matching contract.'],
            ['The constrained detail route requires a number. Which route handles /tickets/archive?', 'The archive route', 'The literal path is excluded from the numeric wildcard.', 'The detail route with archive as ID', 'It cannot satisfy the numeric constraint.', 'No route can handle archive', 'The literal route is defined.'],
        ],
        ['Propose a stable route definition for archive and numeric detail.', 'Register explicit names and methods, give the literal route its own handler, and constrain the identifier route to the actual identifier grammar. Use route:list and a cached release smoke test.'],
        ['Which test requests verify the boundary?', 'Assert /tickets/archive reaches the list action, /tickets/17 reaches detail, and an unsupported word returns not found. Repeat against the release route cache.'],
    ) + $local,
    '11-5' => $lab(
        'Normalization converts accepted representations into one internal form. Decide which inputs mean false, which mean unchanged, and which are invalid before comparing or storing them.',
        'Recognize explicit boolean representations and keep omitted, null, and invalid inputs distinct.',
        ['The form sends the string false.', 'The starter casts any nonempty string to true.', 'Use a map of accepted values and a separate presence check, then return a structured decision. This keeps invalid data from becoming a valid change.'],
        'Starter converts "false" to true. Fixed converts it to false.', 'Apply an explicit mapping instead of PHP truthiness.',
        <<<'PHP'
function normalizeAlerts(array $input): array
{
    if (!array_key_exists('alerts', $input)) { return ['state' => 'unchanged']; }
    if ($input['alerts'] === null) { return ['state' => 'cleared']; }
    return ['state' => 'set', 'value' => (bool) $input['alerts']];
}
echo json_encode(normalizeAlerts(['alerts' => 'false']), JSON_THROW_ON_ERROR), PHP_EOL;
PHP,
        "return ['state' => 'set', 'value' => (bool) \$input['alerts']];",
        <<<'PHP'
$parsed = match ($input['alerts']) {
        true, 1, '1', 'true' => true,
        false, 0, '0', 'false' => false,
        default => null,
    };
    return $parsed === null ? ['state' => 'invalid'] : ['state' => 'set', 'value' => $parsed];
PHP,
        ['False string stays false' => 'normalizeAlerts(["alerts" => "false"]) === ["state" => "set", "value" => false]', 'True string stays true' => 'normalizeAlerts(["alerts" => "true"]) === ["state" => "set", "value" => true]', 'Missing is unchanged' => 'normalizeAlerts([]) === ["state" => "unchanged"]', 'Null clears' => 'normalizeAlerts(["alerts" => null]) === ["state" => "cleared"]', 'Unfamiliar value rejected' => 'normalizeAlerts(["alerts" => "sometimes"]) === ["state" => "invalid"]'],
        ['Laravel preparing input for validation' => 'https://laravel.com/docs/12.x/validation#preparing-input-for-validation', 'PHP boolean conversion' => 'https://www.php.net/manual/en/language.types.boolean.php'],
        'A partial settings request treats omitted notifications as unchanged, null as clear, and the recognized strings "true" and "false" as explicit choices.',
        [
            ['Why does a raw boolean cast not implement this input contract?', 'PHP treats most nonempty strings as true', 'The string false is nonempty and needs explicit interpretation.', 'PHP cannot represent a boolean', 'PHP has true and false values.', 'The field must always be numeric', 'The contract accepts recognized text too.'],
            ['Which check distinguishes omission from explicit null?', 'A presence check such as array_key_exists', 'It recognizes the field even when its value is null.', 'Only the null-coalescing operator', 'It collapses the two cases.', 'Only a truthiness check', 'False and missing can appear the same.'],
            ['Where should the agreed mapping be applied?', 'In request preparation or a dedicated validated-input mapper', 'Every downstream action then sees the same internal representation.', 'Unconditionally in every model getter', 'That scatters the external format logic after storage.', 'Only by changing the field label', 'The label does not normalize the value.'],
            ['The request explicitly contains "false". What should be saved?', 'False', 'This is an explicitly accepted false representation.', 'True because the string is nonempty', 'That is the starter defect.', 'No update because false equals omission', 'The key is present and expresses a choice.'],
        ],
        ['Describe a mapping that protects the partial-update semantics.', 'Check whether the field exists before interpreting its value. Preserve null when the contract says it clears a setting. Convert only the accepted true and false values, reject other forms, and pass an explicit validated command.'],
        ['Which four input cases expose accidental truthiness or null coalescing?', 'Assert the exact outcome for an omitted key, explicit null, the string false, and an unsupported nonempty string. Confirm the saved setting only changes in the allowed cases.'],
    ),
];
