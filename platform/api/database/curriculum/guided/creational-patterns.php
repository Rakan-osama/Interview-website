<?php

$lab = require __DIR__.'/support/design-lab.php';
$prefix = 'se:patterns-creational:';
$patterns = ['Gamma et al., Design Patterns' => 'https://www.informit.com/store/design-patterns-elements-of-reusable-object-oriented-9780201633610'];
$interfaces = ['PHP interfaces' => 'https://www.php.net/manual/en/language.oop5.interfaces.php'];

return [
    $prefix.'factory-method' => $lab(
        'Factory Method puts creation behind an overridable method while keeping the surrounding workflow in one reusable class. A subclass decides which product to create; the workflow consumes the shared product interface.',
        'Let each export select its encoder without duplicating the export workflow.',
        ['Run a text export and a JSON export.', 'Use the existing factory method inside the shared `export` workflow.', 'Verify escaping and empty data remain delegated to the selected encoder.'],
        'Starter always returns text output. Fixed calls the appropriate subclass factory and preserves the common workflow.',
        'The override exists, but the shared workflow must actually call it.',
        <<<'PHP'
interface Encoder { public function encode(array $rows): string; }
final class TextEncoder implements Encoder
{
    public function encode(array $rows): string { return implode(',', $rows); }
}
final class JsonEncoder implements Encoder
{
    public function encode(array $rows): string { return json_encode($rows, JSON_THROW_ON_ERROR); }
}
abstract class Export
{
    abstract protected function encoder(): Encoder;
    public function export(array $rows): string
    {
        return (new TextEncoder())->encode($rows);
    }
}
final class TextExport extends Export
{
    protected function encoder(): Encoder { return new TextEncoder(); }
}
final class JsonExport extends Export
{
    protected function encoder(): Encoder { return new JsonEncoder(); }
}
$text = new TextExport();
$json = new JsonExport();
echo $text->export(['a', 'b']), ' / ', $json->export(['a', 'b']), PHP_EOL;
PHP,
        'return (new TextEncoder())->encode($rows);',
        'return $this->encoder()->encode($rows);',
        ['Text workflow preserves text' => '$text->export(["a", "b"]) === "a,b"', 'JSON workflow selects JSON' => '$json->export(["a", "b"]) === \'["a","b"]\'', 'JSON empty list is encoded' => '$json->export([]) === "[]"', 'Selected encoder handles punctuation' => 'json_decode($json->export(["a,b"]), true) === ["a,b"]'],
        $patterns + $interfaces,
        'A report superclass loads rows, chooses a writer, and returns the file. Subclasses specialize only writer creation. A new TSV variant requires a different instance but the same workflow.',
        [
            ['Which change fits Factory Method?', 'Override the protected writer creation method in the TSV subclass', 'The parent reuses its workflow with a different product.', 'Reimplement the entire export method in every variant', 'That duplicates the stable surrounding workflow.', 'Select the writer inside the consumer’s loop per row', 'Creation policy belongs at the designated boundary.'],
            ['What should the parent workflow depend on?', 'The shared writer interface', 'Concrete products fulfill its stable contract.', 'Every concrete writer class', 'This ties the workflow to all variants.', 'The HTTP request type of each caller', 'The workflow only needs writer behavior.'],
            ['When is straightforward dependency injection a simpler option?', 'When the writer is selected outside the workflow and no subclass variation is needed', 'An injected product can avoid a new inheritance structure.', 'Whenever products lack a common protocol', 'The workflow still needs a usable contract.', 'Only when code is unable to construct objects', 'Construction is normal in both approaches.'],
            ['Which test detects bypass of the method?', 'Exercise the parent workflow through two subclasses and compare format-specific output', 'A hardcoded writer produces the same family of output.', 'Only call the factory method directly', 'The parent workflow could still ignore it.', 'Count public methods on each writer', 'Method count does not establish that the correct writer runs.'],
        ],
        ['Sketch the creator, product interface and TSV subclass responsibilities.', 'The parent creator implements the report workflow and calls its protected factory method. Writers share an interface. The TSV-specific creator supplies the TSV writer.'],
        ['What regression proves a new writer can be added without changing the workflow?', 'Run the unchanged export path through existing and newly added subclasses and assert expected output and shared workflow effects for each.'],
    ),
    $prefix.'abstract-factory' => $lab(
        'Abstract Factory creates a compatible family of products. It is useful when several components must change together. Select one factory, and ask it for every member of the required family.',
        'Keep message and envelope renderers in the same delivery family.',
        ['Run the fixture for JSON and text factories.', 'Use the selected factory for the envelope as well as the body.', 'Check both families preserve their matching outputs.'],
        'Starter mixes JSON content with a TEXT envelope. Fixed keeps each pair consistent.',
        'The factory argument already contains all products the delivery needs.',
        <<<'PHP'
interface MessageFamily
{
    public function envelope(): Envelope;
    public function renderer(): BodyRenderer;
}
final readonly class Envelope
{
    public function __construct(public string $format) {}
}
interface BodyRenderer { public function render(string $text): string; }
final class PlainBody implements BodyRenderer
{
    public function render(string $text): string { return $text; }
}
final class JsonBody implements BodyRenderer
{
    public function render(string $text): string { return json_encode(['text' => $text], JSON_THROW_ON_ERROR); }
}
final class TextFamily implements MessageFamily
{
    public function envelope(): Envelope { return new Envelope('TEXT'); }
    public function renderer(): BodyRenderer { return new PlainBody(); }
}
final class JsonFamily implements MessageFamily
{
    public function envelope(): Envelope { return new Envelope('JSON'); }
    public function renderer(): BodyRenderer { return new JsonBody(); }
}
function deliver(MessageFamily $factory, string $text): array
{
    return [(new TextFamily())->envelope()->format, $factory->renderer()->render($text)];
}
$json = new JsonFamily();
$plain = new TextFamily();
echo json_encode(deliver($json, 'Ready')), PHP_EOL;
PHP,
        '(new TextFamily())->envelope()',
        '$factory->envelope()',
        ['JSON family keeps compatible products' => 'deliver($json, "Ready") === ["JSON", \'{"text":"Ready"}\']', 'Text family remains plain' => 'deliver($plain, "Ready") === ["TEXT", "Ready"]', 'JSON variant has no format loss' => 'json_decode(deliver($json, "a,b")[1], true) === ["text" => "a,b"]', 'Text empty content stays a text message' => 'deliver($plain, "") === ["TEXT", ""]'],
        $patterns + $interfaces,
        'A deployment uses one vendor’s signing format and matching verification format. Another vendor requires a distinct pair. The calling code should select each compatible pair together.',
        [
            ['Which abstraction groups the compatible pair?', 'An abstract factory exposing both creation operations', 'Each concrete factory supplies one family.', 'A global default verification instance shared by every vendor', 'The verifier may belong to the wrong format.', 'A builder for the common display message only', 'It does not select both family products.'],
            ['Why select one family at the composition boundary?', 'All produced objects follow the same configuration and assumptions', 'Independent selections can yield mixed incompatible variants.', 'So the caller knows every concrete format’s internals', 'The factory should hide those choices.', 'So all variants must use identical wire formats', 'Multiple families can remain distinct.'],
            ['What is one cost of adding a new product type to an existing family interface?', 'Every participating concrete factory may need to implement the new product operation', 'Family changes can touch all variants.', 'Every caller must replace its artifact history', 'This is a creation-interface change.', 'The design can no longer use testing doubles', 'The interface can still be implemented in tests.'],
            ['Which regression catches a mixed factory family?', 'Run two factory selections and verify each yields a compatible producer/consumer pair', 'It exercises the cross-product relationship.', 'Test each producer without using its related consumer', 'That can miss an incompatible composition.', 'Only count classes implementing the interface', 'The count says nothing about selected products.'],
        ],
        ['Describe the family contract and where selection happens.', 'Expose creation for compatible signing and verification components from one family. Select a concrete factory for the approved configuration and use both products through shared interfaces.'],
        ['Give one compatibility regression for each family.', 'Use a fixed benign input and prove each created counterpart pair interoperates under its own format. Assert the application composes both from the selected factory.'],
    ),
    $prefix.'builder' => $lab(
        'A Builder collects construction choices in steps and then creates a finished value. Put cross-field requirements at the final construction boundary and ensure changing the builder cannot mutate earlier completed objects.',
        'Reject an export specification that has no selected columns.',
        ['Build with a file format but no columns.', 'Check the required options at `build()`.', 'Verify finalized output survives changes to later builder calls.'],
        'Starter emits an unusable specification with no columns. Fixed raises a clear domain error at the build boundary.',
        'A staged builder can hold intermediate invalid combinations until the point where it creates a usable value.',
        <<<'PHP'
final readonly class ExportSpec
{
    public function __construct(public string $format, public array $columns) {}
}
final class SpecBuilder
{
    private array $columns = [];
    public function column(string $value): self { $this->columns[] = $value; return $this; }
    public function build(): ExportSpec
    {
        return new ExportSpec('csv', $this->columns);
    }
}
$builder = new SpecBuilder();
$emptyRejected = false;
try { $builder->build(); } catch (DomainException) { $emptyRejected = true; }
$first = $builder->column('name')->build();
$second = $builder->column('region')->build();
echo json_encode([$emptyRejected, $first, $second]), PHP_EOL;
PHP,
        "return new ExportSpec('csv', \$this->columns);",
        <<<'PHP'
if ($this->columns === []) { throw new DomainException('At least one column is required'); }
        return new ExportSpec('csv', $this->columns);
PHP,
        ['Missing columns error' => '$emptyRejected', 'Single selected field creates valid spec' => '$first->columns === ["name"]', 'Earlier completed spec stays stable' => '$second->columns === ["name", "region"] && $first->columns === ["name"]', 'Default format was preserved' => '$first->format === "csv"'],
        $patterns + ['PHP readonly properties' => 'https://www.php.net/manual/en/language.oop5.properties.php'],
        'A query builder assembles export columns, optional filters, and delivery format. A report cannot be published until at least one column is selected. A previously built spec should remain unchanged even if the builder is reused.',
        [
            ['When must the final required-field rule hold?', 'When building the finished specification', 'Steps may temporarily lack required choices.', 'Only when writing the exported file, regardless of construction', 'An unusable spec should not leave the creation boundary.', 'Before permitting the builder to exist', 'That prevents staged selection of required options.'],
            ['What should reuse of the builder do to old specifications?', 'Leave them unchanged', 'Finished values represent their own construction result.', 'Mutate every prior output to share the latest selections', 'That destroys the accepted snapshot.', 'Require all outputs share one global state', 'That prevents independent specs.'],
            ['When may a constructor be more suitable?', 'When there are few obvious arguments and little staged construction', 'A builder is helpful only when it improves clarity.', 'Whenever steps need presentational chaining even without domain benefit', 'Extra state can add maintenance cost.', 'Only if the finished object must be mutable', 'Constructors can create immutable values.'],
            ['Which test targets accidental sharing?', 'Create one spec, add more selections, create another, and verify the first is intact', 'It exercises reuse with distinct snapshots.', 'Only verify one builder call returns the same builder', 'This does not test final value independence.', 'Only check default builder method names', 'That does not inspect construction state.'],
        ],
        ['Sketch the staged and finalized objects and identify validation.', 'The builder collects choices. Its final method validates required options and creates a stable specification. The spec’s invariants also apply to any supported direct construction path.'],
        ['Give a test for invalid construction and reuse.', 'Build with no columns and expect the documented failure. Build once, modify the builder, and verify older and newer output each retain their expected values.'],
    ),
    $prefix.'prototype' => $lab(
        'Prototype creates a new object from an existing configured example. PHP cloning copies properties shallowly by default. A mutable nested object is still shared unless the clone creates an independent copy or that nested state is intentionally immutable.',
        'Clone a report preset without editing its original column selection.',
        ['Clone a preset that owns a mutable column list.', 'Implement `__clone()` to copy that owned object.', 'Verify separately configured clones stay independent.'],
        'Starter modifies the original whenever a clone changes its columns. Fixed retains the same initial values with independent column ownership.',
        'Inspect object identity inside the clone as well as the top-level copy.',
        <<<'PHP'
final class ColumnList
{
    public function __construct(public array $names) {}
}
final class Preset
{
    public function __construct(public string $format, public ColumnList $columns) {}
    public function __clone() {}
}
$base = new Preset('csv', new ColumnList(['id']));
$first = clone $base;
$second = clone $base;
$first->columns->names[] = 'name';
$second->columns->names[] = 'date';
echo json_encode([$base, $first, $second]), PHP_EOL;
PHP,
        'public function __clone() {}',
        'public function __clone() { $this->columns = clone $this->columns; }',
        ['Original selection stays unchanged' => '$base->columns->names === ["id"]', 'First clone can be edited independently' => '$first->columns->names === ["id", "name"]', 'Second clone owns its own changes' => '$second->columns->names === ["id", "date"]', 'Clones preserve format' => '$first->format === "csv" && $second->format === "csv"'],
        $patterns + ['PHP object cloning' => 'https://www.php.net/manual/en/language.oop5.cloning.php'],
        'A preset clone copies a `Theme` that owns a mutable ColorPalette object. Customizing the palette on one clone must not change its prototype or another clone.',
        [
            ['Which default explains the shared edits?', 'Cloning copies the properties shallowly, retaining the same nested object reference', 'A separate root does not automatically duplicate mutable children.', 'Clone returns the exact same top-level object in PHP', 'It creates a distinct top-level object.', 'The theme class necessarily uses a global singleton', 'Shared nested references are sufficient to explain it.'],
            ['Which correction fits owned mutable child state?', 'Clone the nested palette as part of the theme clone lifecycle', 'Each theme needs an independent owned palette.', 'Clone only the already-distinct top-level object twice', 'Repeated shallow copies can still share the palette.', 'Keep one palette mutable for all clones', 'That violates independence.'],
            ['What could be intentionally shared?', 'A truly immutable catalog lookup needed by every theme', 'Shared immutable dependencies do not create mutation leakage.', 'An editable per-theme color selection', 'It belongs to each preset instance.', 'A per-user draft carrying mutable selections', 'The caller expects independent drafts.'],
            ['Which verification exposes a shallow clone even when values initially match?', 'Mutate a nested object after cloning and inspect prototype and sibling clone', 'Copying initial values alone can appear correct.', 'Compare format and initial colors immediately after clone only', 'Shallow and independent outputs can agree before mutation.', 'Count top-level instances', 'It misses child identity.'],
        ],
        ['State which properties to copy or share and why.', 'Copy independent mutable state owned by the prototype. Preserve value properties and intentionally share immutable or external dependencies where their lifecycle requires it.'],
        ['Give a regression for two derived configurations.', 'Clone twice, mutate a different nested value in each instance, and assert original and sibling values and identities stay independent.'],
    ),
    $prefix.'singleton' => $lab(
        'A Singleton keeps one instance within a defined runtime scope. In a long-lived worker, that scope may last across multiple jobs. Share immutable configuration or a suitable service, and pass request-specific state on each invocation.',
        'Keep two jobs’ operation IDs independent while sharing a formatter.',
        ['Use the service for one job then immediately for another.', 'Remove the cached first-job identity from its formatting logic.', 'Verify a third call and repeated access still work as stated.'],
        'Starter writes every log entry with the first job ID. Fixed uses each call’s own ID while retaining the same formatter instance.',
        'A shared service does not need to store the mutable context of its previous caller.',
        <<<'PHP'
final class Formatter
{
    private static ?self $instance = null;
    private ?string $firstJob = null;
    private function __construct() {}
    public static function instance(): self { return self::$instance ??= new self(); }
    public function format(string $job, string $event): string
    {
        return ($this->firstJob ??= $job).':'.$event;
    }
}
$formatter = Formatter::instance();
$one = $formatter->format('J1', 'start');
$two = Formatter::instance()->format('J2', 'done');
echo $one, ' / ', $two, PHP_EOL;
PHP,
        <<<'PHP'
private ?string $firstJob = null;
    private function __construct() {}
    public static function instance(): self { return self::$instance ??= new self(); }
    public function format(string $job, string $event): string
    {
        return ($this->firstJob ??= $job).':'.$event;
PHP,
        <<<'PHP'
private function __construct() {}
    public static function instance(): self { return self::$instance ??= new self(); }
    public function format(string $job, string $event): string
    {
        return $job.':'.$event;
PHP,
        ['First job formats correctly' => '$one === "J1:start"', 'Second job receives its own context' => '$two === "J2:done"', 'Other events keep the requested job ID' => '$formatter->format("J3", "retry") === "J3:retry"', 'Instance remains shared in this process' => 'Formatter::instance() === $formatter'],
        $patterns + ['Laravel container singleton and scoped bindings' => 'https://laravel.com/docs/12.x/container'],
        'A long-running job runner reuses a report service. The service stored the first output locale and applies it to subsequent jobs. Sharing a service must not change the caller’s locale.',
        [
            ['What should change in the shared service?', 'Accept locale per operation or inject correctly scoped state', 'The shared object no longer owns another job’s preference.', 'Reuse the first locale as a global decision', 'That violates subsequent callers’ intent.', 'Keep the mutable locale and restart the fleet after every report', 'The behavior still relies on an unnecessary lifecycle workaround.'],
            ['What does process-local Singleton identity fail to establish?', 'That separate processes share one instance or coordinate a shared event', 'The runtime scope does not extend across nodes.', 'That code can reuse the instance in one process', 'That is the shown property.', 'That stateless shared services are possible', 'They can be safe within this scope.'],
            ['What approach helps test independent dependencies?', 'Inject the dependency or bind it to an explicit application lifecycle', 'The consumer can exercise a suitable test double or fresh scope.', 'Make every dependency a permanent global', 'Tests and callers become coupled to shared state.', 'Use only real external services for every assertion', 'That is not required by single-instance design.'],
            ['Which regression tests the specific leak?', 'Run jobs with two different locales consecutively in a single worker', 'Both calls share the actual long-lived context.', 'Test each locale in separate fresh processes only', 'That can hide reuse problems.', 'Only assert the service instance count is one', 'That says nothing about job-level output.'],
        ],
        ['Give one suitable shared object and one value that cannot live in it.', 'A stateless formatter or immutable configuration can be shared within a process. Tenant, current job, user locale, session state, and similar context belong to each operation.'],
        ['What test validates both process reuse and independent results?', 'Use the same instance across two jobs with different context, verify both outputs, and confirm changing one call has no effect on later calls.'],
    ),
];
