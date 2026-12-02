<?php

$lab = require __DIR__.'/support/design-lab.php';
$prefix = 'se:patterns-behavioral:';
$patterns = ['Gamma et al., Design Patterns' => 'https://www.informit.com/store/design-patterns-elements-of-reusable-object-oriented-9780201633610'];

return [
    $prefix.'memento' => $lab(
        'A Memento captures enough private state to restore an earlier valid value. The caretaker stores the snapshot while the originator controls capturing and restoring it. Copy mutable state or use immutable snapshot values so later edits cannot change earlier history.',
        'Restore the title and revision of a draft from its saved snapshot.',
        ['Capture a draft, rename it and increment its revision.', 'Restore both captured fields.', 'Verify another snapshot can restore a distinct saved revision.'],
        'Starter restores the title but leaves the revision from a later edit. Fixed restores both saved values.',
        'A snapshot represents a coherent known state, not one field selected by the caretaker.',
        <<<'PHP'
final readonly class DraftSnapshot
{
    public function __construct(public string $title, public int $revision) {}
}
final class Draft
{
    public function __construct(private string $title, private int $revision) {}
    public function rename(string $title): void { $this->title = $title; $this->revision++; }
    public function snapshot(): DraftSnapshot { return new DraftSnapshot($this->title, $this->revision); }
    public function restore(DraftSnapshot $snapshot): void
    {
        $this->title = $snapshot->title;
    }
}
$draft = new Draft('Plan', 1);
$before = $draft->snapshot();
$draft->rename('Revised');
$after = $draft->snapshot();
$draft->restore($before);
$restored = $draft->snapshot();
echo json_encode($restored), PHP_EOL;
PHP,
        '$this->title = $snapshot->title;',
        "\$this->title = \$snapshot->title;\n        \$this->revision = \$snapshot->revision;",
        ['Title is restored' => '$restored->title === "Plan"', 'Revision is restored' => '$restored->revision === 1', 'Later snapshot remains distinct' => '$after->title === "Revised" && $after->revision === 2', 'Original snapshot remains intact' => '$before->title === "Plan" && $before->revision === 1'],
        $patterns,
        'An editor supports undo of a local draft. Each snapshot follows a specific document revision and includes content and selection. A separate system has already sent a notification after one edit.',
        [
            ['What should normal undo restore?', 'The document state represented by the chosen saved snapshot', 'Its relevant fields should agree as one coherent state.', 'Only the most recently edited field for every snapshot', 'That can create a combination that never existed.', 'The external notification state automatically', 'A local snapshot cannot undo independent external effects.'],
            ['What responsibility belongs to the caretaker?', 'Store and select the appropriate snapshot without independently editing it', 'The originator defines correct capture and restore.', 'Recompute the originator’s internal fields for each undo', 'That exposes and duplicates originator logic.', 'Mutate older snapshots whenever an edit arrives', 'That destroys history.'],
            ['What risk arises with complex mutable children?', 'The snapshot can be changed indirectly through shared references', 'Independent values or copies preserve prior state.', 'All copies retain exact separate mutable state by definition', 'Shallow copying does not guarantee child independence.', 'Only external callbacks can change them', 'Local shared references can also do so.'],
            ['Which regression demonstrates complete restoration?', 'Edit several related fields and restore a prior revision, then compare the complete expected state', 'It detects partial snapshots and partial restores.', 'Only test a content value already equal to the snapshot', 'That does not verify actual restoration.', 'Only count available undo entries', 'Count does not verify saved state.'],
        ],
        ['Identify originator, caretaker and snapshot for this editor.', 'The draft captures and restores its complete approved local state. The history component selects immutable snapshots without editing their internals.'],
        ['How would you verify local undo does not pretend to roll back an external effect?', 'Restore local content and inspect it, then separately verify the recorded sent notification remains historical. Apply any required correction through its own workflow.'],
    ),
    $prefix.'observer' => $lab(
        'Observer notifies subscribed parties of an event without the publisher knowing each subscriber’s business work. Distinguish registration, fan-out, failure and durability policies. A synchronous callback loop does not survive process failure by itself.',
        'Notify every registered observer once in a small publisher.',
        ['Register two independent observers and emit one update.', 'Remove the return that stops after notifying the first observer.', 'Verify empty subscription set and multiple independent observers.'],
        'Starter reports only the first observer result. Fixed reaches both in registration order in this fixture.',
        'The loop should only return after it has collected every observer’s result.',
        <<<'PHP'
final class StatusUpdates
{
    private array $listeners = [];
    public function subscribe(callable $listener): void { $this->listeners[] = $listener; }
    public function publish(string $event): array
    {
        $observed = [];
        foreach ($this->listeners as $listener) {
            $observed[] = $listener($event);
            return $observed;
        }
        return $observed;
    }
}
$source = new StatusUpdates();
$source->subscribe(fn ($event) => 'audit:'.$event);
$source->subscribe(fn ($event) => 'stats:'.$event);
echo json_encode($source->publish('ready')), PHP_EOL;
PHP,
        "\n            return \$observed;",
        '',
        ['Both observers receive ready' => '$source->publish("ready") === ["audit:ready", "stats:ready"]', 'Next event reaches both too' => '$source->publish("changed") === ["audit:changed", "stats:changed"]', 'No subscribers returns no outcomes' => '(new StatusUpdates())->publish("ready") === []', 'One event schedules one callback per listener' => 'count($source->publish("fresh")) === 2'],
        $patterns + ['Laravel events' => 'https://laravel.com/docs/12.x/events'],
        'A completed export notifies metrics, audit, and user messaging subscribers. User messaging must retry on independent provider failure. The others should not be missed merely because one callback fails.',
        [
            ['Which design responsibility belongs to the publisher?', 'Emit the defined event without owning subscriber-specific work', 'Subscribers independently react to that event.', 'Know how every subscriber stores its own data', 'That couples publisher to implementations.', 'Run only whichever subscriber registered first', 'The requirement has several independent consumers.'],
            ['What does ordinary synchronous Observer fail to guarantee?', 'Durable retry and isolation from subscriber failure', 'An in-process callback can be interrupted or can throw.', 'That all listeners can share the event format', 'They can if the contract is designed.', 'That direct subscription is possible', 'Registration is part of this pattern.'],
            ['Which addition supports recoverable user messaging?', 'Durable committed delivery intent and a replay-safe worker', 'It survives process loss and tracks the external effect.', 'Put all side effects directly inside the observer registration function', 'Registration behavior is not durable delivery.', 'Ignore every failure while marking messages sent', 'This misstates the effect.'],
            ['How should one structured regression test fan-out?', 'Publish one event and observe delivery to each expected listener exactly as defined', 'A single successful observer is insufficient evidence.', 'Assert the event occurred without checking listeners', 'It cannot detect dropped subscribers.', 'Count all events at midnight only', 'Aggregate count can hide which observer missed which event.'],
        ],
        ['Describe when synchronous and durable observers make sense.', 'Use synchronous listeners when their completion and failure belong to the same process and policy. Use a durable event or intent for required independently retried work.'],
        ['Give a regression to ensure no missed effect when one subscriber fails.', 'Inject failure in one listener and exercise the intended isolation/durable retry boundary. Verify the remaining accepted effects and the failed listener’s explicit pending outcome.'],
    ),
    $prefix.'state' => $lab(
        'State moves behavior into representations of lifecycle states. Each state can implement different responses to the same operation. Keep illegal transitions explicit and verify retries from terminal states.',
        'Keep a delivered order terminal when the ship action runs again.',
        ['Run `ship` in ready and delivered states.', 'Give Delivered an explicit no-op action.', 'Verify the order context delegates to its current state.'],
        'Starter sends a delivered order backward to shipped. Fixed returns its delivered state.',
        'The same method has different legal outcomes in different state objects.',
        <<<'PHP'
interface OrderState { public function ship(): string; }
final class Ready implements OrderState
{
    public function ship(): string { return 'shipped'; }
}
final class Delivered implements OrderState
{
    public function ship(): string { return 'shipped'; }
}
final readonly class Delivery
{
    public function __construct(private OrderState $state) {}
    public function ship(): string { return $this->state->ship(); }
}
echo (new Delivery(new Delivered()))->ship(), PHP_EOL;
PHP,
        <<<'PHP'
final class Delivered implements OrderState
{
    public function ship(): string { return 'shipped'; }
}
PHP,
        <<<'PHP'
final class Delivered implements OrderState
{
    public function ship(): string { return 'delivered'; }
}
PHP,
        ['Ready can ship' => '(new Delivery(new Ready()))->ship() === "shipped"', 'Delivered stays terminal' => '(new Delivery(new Delivered()))->ship() === "delivered"', 'Terminal retry returns same result' => '(new Delivered())->ship() === "delivered"', 'Ready and delivered have distinct outcomes' => '(new Ready())->ship() !== (new Delivered())->ship()'],
        $patterns,
        'A submission may be Draft or Published. Submit from Draft may publish once; Submit from Published returns its existing outcome without sending another notification.',
        [
            ['Which object decides how Submit behaves now?', 'The current lifecycle state through the agreed transition contract', 'Behavior depends on the submission’s state.', 'A construction factory that only selects the initial type', 'The object can evolve after construction.', 'A global configurable rule independent of the current state', 'It would miss lifecycle-specific behavior.'],
            ['What differentiates this from swapping Strategy?', 'State changes as part of the lifecycle and defines legal transitions', 'Strategy commonly selects an algorithm for existing work.', 'Both always require storing state in one static singleton', 'Neither requires that design.', 'State never needs to keep current context', 'The operation must know the current state.'],
            ['What protects a real terminal transition under concurrent requests?', 'A guarded durable transition and one-time effect identity', 'Two threads can see the same old state otherwise.', 'Using objects alone without checking storage boundaries', 'Object types do not coordinate distinct workers.', 'Assign a unique new notification per request', 'This would permit duplicates.'],
            ['Which test catches illegal terminal behavior?', 'Run the same operation against an already completed instance', 'The terminal behavior must differ from initial success.', 'Only run the ordinary Draft flow once', 'It never exercises the terminal case.', 'Only view a list of state names', 'Naming does not determine allowed behavior.'],
        ],
        ['Describe two state classes and their common operation.', 'Draft can apply the publish transition once under the authority guard. Published returns previous state without emitting another effect. The context delegates to the current state.'],
        ['Give a replay and concurrence regression.', 'Apply the normal publish once and replay it. Then run two requests against the same starting draft under controlled overlap and check one committed event.'],
    ),
    $prefix.'strategy' => $lab(
        'Strategy lets a context use one of several algorithms through a common interface. Select the algorithm from explicit configuration or domain rules and keep business input and result contracts consistent across variants.',
        'Apply the chosen shipping-price policy to the same shipment.',
        ['Run flat and by-weight policies against a 3 kg shipment.', 'Use the policy passed into checkout instead of a hardcoded default.', 'Verify zero and heavier shipments under the defined rules.'],
        'Starter always returns 500 cents. Fixed returns 600 cents for 3 kg on the weight policy and 500 cents on the flat policy.',
        'The calculation is already available on the passed strategy.',
        <<<'PHP'
interface ShippingRate { public function cents(int $kg): int; }
final class FlatRate implements ShippingRate
{
    public function cents(int $kg): int { return 500; }
}
final class WeightRate implements ShippingRate
{
    public function cents(int $kg): int { return 200 * $kg; }
}
function cost(int $kg, ShippingRate $strategy): int
{
    return (new FlatRate())->cents($kg);
}
echo cost(3, new WeightRate()), PHP_EOL;
PHP,
        '(new FlatRate())->cents($kg)',
        '$strategy->cents($kg)',
        ['Weight policy is selected' => 'cost(3, new WeightRate()) === 600', 'Flat policy is selected' => 'cost(3, new FlatRate()) === 500', 'Different weight changes weight policy' => 'cost(7, new WeightRate()) === 1400', 'Weight rule handles zero under its stated policy' => 'cost(0, new WeightRate()) === 0'],
        $patterns,
        'A pricing service supports fixed discount and volume discount. Both take the same validated order from checkout and return integer cents. The selected policy can vary by agreed merchant configuration.',
        [
            ['Which code should own a volume formula?', 'The configured volume strategy behind the shared discount contract', 'The rest of the checkout need not hardcode every formula.', 'The command that schedules an unrelated export', 'It has a different responsibility.', 'A generic controller that recalculates after every strategy call', 'That bypasses the chosen algorithm.'],
            ['Where should selection normally occur?', 'At the composition or policy boundary that knows the approved configuration', 'Pricing consumes an explicit policy selection.', 'Inside each strategy, randomly handing off on every run', 'That makes pricing choice unclear and unstable.', 'Only inside each individual discount calculation’s loop', 'Selection can happen before calculation.'],
            ['What contract should all strategies preserve?', 'Accepted inputs, amount units, and documented validation or result meaning', 'Interchangeability needs behavioral compatibility.', 'The same numerical result for every order', 'Algorithms can intentionally price differently.', 'The same internal implementation', 'Their purpose is to vary implementation.'],
            ['Which test detects reverting to a hardcoded policy?', 'Run the same order under two approved policies whose outcomes differ', 'An ignored strategy would produce the same result.', 'Compare cases that both intentionally return zero', 'They cannot distinguish policy selection.', 'Only run each strategy directly', 'The context may still bypass the selected one.'],
        ],
        ['Define the discount interface and how strategy selection remains controlled.', 'Accept validated order data and return documented minor units. Resolve a supported policy from authorized configuration and pass the chosen strategy into checkout.'],
        ['Give tests for independent rules and effective use.', 'Write numerical boundary cases for each algorithm and run a context test where swapping policy yields the two distinct expected amounts.'],
    ),
    $prefix.'template-method' => $lab(
        'Template Method keeps a workflow sequence in a shared superclass and lets subclasses implement selected steps. Keep invariant steps in the template so customizations do not silently skip prerequisites.',
        'Build previews before publishing them regardless of output format.',
        ['Run two subclasses through the shared template.', 'Pass the prepared result to the subtype’s formatting step.', 'Verify the result records validation, formatting, and publication in the intended order.'],
        'Starter formats the original padded input. Fixed formats the normalized output and preserves the shared sequence.',
        'A preparation step matters only if later steps use its result.',
        <<<'PHP'
abstract class Preview
{
    final public function create(string $input): array
    {
        $normalized = trim($input);
        $events = ['prepared'];
        if ($normalized === '') { return ['rejected', '', $events]; }
        $output = $this->format($input);
        $events[] = 'formatted';
        $events[] = 'published';
        return ['ready', $output, $events];
    }
    abstract protected function format(string $ready): string;
}
final class UpperPreview extends Preview
{
    protected function format(string $ready): string { return strtoupper($ready); }
}
final class TextPreview extends Preview
{
    protected function format(string $ready): string { return $ready; }
}
$upper = new UpperPreview();
$text = new TextPreview();
echo json_encode($upper->create('  draft  ')), PHP_EOL;
PHP,
        '$this->format($input)',
        '$this->format($normalized)',
        ['Upper variant receives prepared input' => '$upper->create("  draft ")[1] === "DRAFT"', 'Text variant receives prepared input' => '$text->create("  draft ")[1] === "draft"', 'Shared step ordering is intact' => '$text->create("a")[2] === ["prepared", "formatted", "published"]', 'Invalid draft bypasses customization and publication' => '$upper->create(" ") === ["rejected", "", ["prepared"]]'],
        $patterns,
        'An importer always parses and validates first, then applies vendor-specific transformation, then commits a record. Vendors must not override validation and commit order.',
        [
            ['What belongs in the template?', 'The invariant parse, validate, transform, and commit sequence', 'Every subtype retains the workflow contract.', 'Only vendor-specific field mapping', 'That is the variation point.', 'Every possible vendor adapter independently duplicated', 'The shared algorithm should be one place.'],
            ['Which step is a suitable hook?', 'Vendor-specific transformation of already validated data', 'It is the intended behavior variation.', 'Whether invalid rows may commit despite the common rule', 'That contradicts the invariant.', 'Ownership of the ledger transaction for every unrelated component', 'The hook should remain focused.'],
            ['How does Strategy differ in common use?', 'It typically composes a separate interchangeable calculation rather than overriding steps in a shared algorithm', 'Template Method usually fixes a superclass skeleton.', 'It cannot reuse a common interface', 'Shared algorithm contracts are typical.', 'Template Method never allows overriding anything', 'Selected steps are intentionally specialized.'],
            ['What test detects a subclass receiving the wrong data stage?', 'Use input whose parsed or normalized representation differs and check subclass output', 'The correct hook boundary changes the observable output.', 'Use only one already normalized value', 'The starter might pass.', 'Only count subclasses', 'It does not establish what data the hook sees.'],
        ],
        ['Name the invariant stages and one variation point.', 'The parent owns parse and validation before transformation and commits only a valid result. Vendor subclasses implement the specific transformation of validated data.'],
        ['Give tests for consistent order and early failure.', 'Use two valid variants and observe their expected distinct transformations after validation. Supply invalid input and assert no transform/commit effect.'],
    ),
    $prefix.'visitor' => $lab(
        'Visitor moves new operations across a relatively stable set of element types into separate visitor implementations. Each element accepts a visitor and directs it to the type-specific visit method. Adding a new element type can then require changing visitor contracts.',
        'Dispatch text and headings to their correct operation-specific methods.',
        ['Run a rendering visitor over a title and a paragraph.', 'Call the heading-specific visit method from Heading.', 'Verify both render and summary operations through the element interface.'],
        'Starter renders the heading as a paragraph. Fixed dispatches by concrete element type while preserving the independent operation.',
        'The element identifies its own type when calling back to the visitor.',
        <<<'PHP'
interface Node { public function accept(NodeVisitor $visitor): string; }
interface NodeVisitor
{
    public function heading(string $text): string;
    public function paragraph(string $text): string;
}
final readonly class Heading implements Node
{
    public function __construct(private string $text) {}
    public function accept(NodeVisitor $visitor): string { return $visitor->paragraph($this->text); }
}
final readonly class Paragraph implements Node
{
    public function __construct(private string $text) {}
    public function accept(NodeVisitor $visitor): string { return $visitor->paragraph($this->text); }
}
final class RenderVisitor implements NodeVisitor
{
    public function heading(string $text): string { return '# '.$text; }
    public function paragraph(string $text): string { return $text; }
}
final class OutlineVisitor implements NodeVisitor
{
    public function heading(string $text): string { return 'title:'.$text; }
    public function paragraph(string $text): string { return ''; }
}
$heading = new Heading('Plan');
$body = new Paragraph('Details');
$render = new RenderVisitor();
$outline = new OutlineVisitor();
echo json_encode([$heading->accept($render), $body->accept($render), $heading->accept($outline)]), PHP_EOL;
PHP,
        <<<'PHP'
final readonly class Heading implements Node
{
    public function __construct(private string $text) {}
    public function accept(NodeVisitor $visitor): string { return $visitor->paragraph($this->text); }
}
PHP,
        <<<'PHP'
final readonly class Heading implements Node
{
    public function __construct(private string $text) {}
    public function accept(NodeVisitor $visitor): string { return $visitor->heading($this->text); }
}
PHP,
        ['Renderer uses heading operation' => '$heading->accept($render) === "# Plan"', 'Renderer uses paragraph operation' => '$body->accept($render) === "Details"', 'Outline uses heading-specific result' => '$heading->accept($outline) === "title:Plan"', 'Outline omits ordinary paragraphs' => '$body->accept($outline) === ""'],
        $patterns,
        'Document elements are Heading, List, and Paragraph. Several different operations render, count, or analyze the same stable element types. Each operation has different behavior per element type.',
        [
            ['What owns the rendering logic if using a Visitor?', 'A rendering visitor with a method for each supported element', 'Element types delegate the external operation.', 'One giant element superclass that knows every possible analysis', 'New operations would modify the element hierarchy.', 'Only a factory that creates the elements', 'Construction does not implement analysis behavior.'],
            ['What should a List element do on accept?', 'Call the list-specific visitor method', 'It dispatches using its concrete element type.', 'Select an arbitrary visitor method by registration order', 'The behavior must match element type.', 'Directly format all output on behalf of every visitor', 'That would defeat separation of operations.'],
            ['What cost appears when adding a new element kind?', 'The visitor contract and relevant visitors may all need updates', 'The pattern favors stable element types and changing operations.', 'It requires rewriting all unrelated storage records', 'Type interface changes do not inherently change storage.', 'Every existing visitor automatically knows the new type’s rules', 'The desired behavior must be defined.'],
            ['Which test catches dispatch to the wrong method?', 'Run several visitors over several distinct node types and verify type-specific results', 'This checks both dimensions.', 'Only compare two visitors on one paragraph', 'A mistaken heading path can remain untested.', 'Only check that `accept` is publicly callable', 'Visibility alone does not prove delegation.'],
        ],
        ['Sketch how an element and visitor collaborate for a list.', 'List implements accept, and invokes the supplied visitor’s list operation with required data. Each concrete visitor owns its own list behavior along with the other element operations.'],
        ['Which evidence tells you Visitor fits the expected change pattern?', 'Review upcoming changes for stable element kinds and several new operations. Then run cross-element tests for each added visitor to verify predictable dispatch.'],
    ),
];
