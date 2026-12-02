<?php

$lab = require __DIR__.'/support/design-lab.php';
$prefix = 'se:patterns-structural:';
$patterns = ['Gamma et al., Design Patterns' => 'https://www.informit.com/store/design-patterns-elements-of-reusable-object-oriented-9780201633610', 'PHP interfaces' => 'https://www.php.net/manual/en/language.oop5.interfaces.php'];

return [
    $prefix.'adapter' => $lab(
        'An Adapter lets an existing component satisfy a contract its interface does not match. Convert both the shape and the meaning of data at that boundary. Units matter as much as field names.',
        'Adapt a carrier’s integer cents to the internal money contract.',
        ['Run the existing adapter for 1,299 cents.', 'Keep the amount in cents when mapping the vendor result.', 'Preserve currency and zero without changing the caller.'],
        'Starter returns 12 instead of 1299 cents. Fixed preserves the contract.',
        'The caller already expects minor units, so the adapter should only translate the field names.',
        <<<'PHP'
interface QuoteSource { public function quote(): array; }
final class Carrier
{
    public function __construct(private int $cents) {}
    public function estimate(): array { return ['price_cents' => $this->cents, 'iso' => 'EUR']; }
}
final class CarrierAdapter implements QuoteSource
{
    public function __construct(private Carrier $carrier) {}
    public function quote(): array
    {
        $vendor = $this->carrier->estimate();
        return ['amount' => intdiv($vendor['price_cents'], 100), 'currency' => $vendor['iso']];
    }
}
$quote = (new CarrierAdapter(new Carrier(1299)))->quote();
echo json_encode($quote), PHP_EOL;
PHP,
        'intdiv($vendor[\'price_cents\'], 100)',
        '$vendor[\'price_cents\']',
        ['Minor units preserved' => '$quote["amount"] === 1299', 'Currency mapped' => '$quote["currency"] === "EUR"', 'Zero stays a valid value' => '(new CarrierAdapter(new Carrier(0)))->quote()["amount"] === 0', 'Non-round values are exact' => '(new CarrierAdapter(new Carrier(101)))->quote()["amount"] === 101'],
        $patterns,
        'A delivery partner yields weight in kilograms and phone-order code expects integer grams. A second partner already returns grams. The ordering service should use one quote contract.',
        [
            ['Where should kilogram conversion happen?', 'In the adapter for the first partner', 'It translates the provider’s specific unit into the application’s stable contract.', 'In every quote caller after inspecting a provider flag', 'That spreads provider knowledge.', 'In the grams adapter too unconditionally', 'That would convert values already expressed in the desired unit.'],
            ['What should the common contract specify?', 'Type, unit, range, result shape and failure semantics where relevant', 'Renaming fields alone may leave semantic mismatches.', 'Only the original vendor’s field spellings', 'A caller-facing contract should be independent of vendor details.', 'Only a successful HTTP status', 'It does not describe the quote data.'],
            ['Which choice is a decorator rather than an adapter?', 'A wrapper that records metrics while retaining the same quote contract', 'It extends behavior around an already-compatible component.', 'A translator for different unit and field conventions', 'That addresses interface mismatch.', 'A vendor-specific error mapping into internal results', 'That can be adapter work.'],
            ['What detects an accidental double conversion?', 'Run a non-round representative fixture through each provider path and assert exact grams', 'Provider variants should agree on meaning despite different input units.', 'Only test zero weight', 'Double conversion still yields zero.', 'Only assert output contains a numeric field', 'A wrong unit may still be numeric.'],
        ],
        ['Design both adapters and the common source contract.', 'Each partner adapter interprets its native output and returns integer grams under explicit rounding and range policy. The caller uses only the common contract.'],
        ['Give an independent conversion fixture.', 'Use a fractional-kilogram value and a corresponding integer-gram provider value. Verify both map to the exact same accepted grams and expected error shape.'],
    ),
    $prefix.'bridge' => $lab(
        'Bridge lets two dimensions vary independently by composing an abstraction with an implementation interface. A scheduled and immediate report can each use local or remote storage without four paired subclasses.',
        'Use the chosen storage implementation from multiple report variants.',
        ['Run the scheduled report with an injected remote store.', 'Dispatch to the supplied store rather than constructing a local one in the abstraction.', 'Verify both report variants work with independent stores.'],
        'Starter always uses the local implementation. Fixed combines any report type with either store.',
        'The abstraction receives a storage interface to cross the implementation boundary.',
        <<<'PHP'
interface ReportStore { public function save(string $data): string; }
final class LocalStore implements ReportStore
{
    public function save(string $data): string { return 'local:'.$data; }
}
final class RemoteStore implements ReportStore
{
    public function save(string $data): string { return 'remote:'.$data; }
}
abstract class Report
{
    public function __construct(private ReportStore $store) {}
    abstract protected function kind(): string;
    public function publish(): string { return (new LocalStore())->save($this->kind()); }
}
final class ScheduledReport extends Report
{
    protected function kind(): string { return 'scheduled'; }
}
final class ManualReport extends Report
{
    protected function kind(): string { return 'manual'; }
}
echo (new ScheduledReport(new RemoteStore()))->publish(), PHP_EOL;
PHP,
        '(new LocalStore())->save($this->kind())',
        '$this->store->save($this->kind())',
        ['Scheduled supports remote' => '(new ScheduledReport(new RemoteStore()))->publish() === "remote:scheduled"', 'Manual supports remote' => '(new ManualReport(new RemoteStore()))->publish() === "remote:manual"', 'Manual supports local' => '(new ManualReport(new LocalStore()))->publish() === "local:manual"', 'Scheduled supports local' => '(new ScheduledReport(new LocalStore()))->publish() === "local:scheduled"'],
        $patterns,
        'Two alert workflows must send through email or push. Either transport can be used for either workflow, and each dimension will gain variants independently.',
        [
            ['What does the bridge separate?', 'Alert workflow abstractions and transport implementations', 'Either side can add variants without a cross-product hierarchy.', 'Sender and recipient of a particular message only', 'That does not identify implementation variability.', 'One transport subclass for each exact workflow/transport pair', 'This grows the combinations instead of composing them.'],
            ['Who should select a real transport?', 'Composition or runtime configuration under the application’s policy', 'Workflow code then depends on the transport interface.', 'Each workflow hardcodes a transport regardless of configuration', 'It defeats independent variation.', 'The provider chooses by inspecting private workflow classes', 'That reverses the intended dependency.'],
            ['How does the approach differ in intent from an adapter?', 'Bridge models planned independent variation; Adapter reconciles an interface mismatch', 'They can both use composition for different reasons.', 'Bridge guarantees every vendor API takes identical data', 'The shared interface is an application abstraction.', 'Adapter necessarily selects multiple independent abstraction families', 'Its purpose is compatibility.'],
            ['Which test demonstrates useful independence?', 'Exercise each workflow with both transports without modifying the workflow implementation', 'It proves the declared combinations remain available.', 'Only test one default workflow and default transport', 'Hardcoding can pass that combination.', 'Only inspect interface documentation', 'Content does not prove runtime delegation.'],
        ],
        ['Name both variation axes and their interface.', 'Workflow owns which alert to produce. Transport owns sending via a channel under one contract. Compose one of each at the application boundary.'],
        ['What matrix verifies independent change?', 'Run scheduled and immediate cases with both email and push doubles and verify each preserves its workflow message and selected channel.'],
    ),
    $prefix.'composite' => $lab(
        'Composite lets leaves and groups implement one operation. A group combines child results through that interface, so nesting works without callers inspecting every child’s concrete type.',
        'Include nested bundles in a shopping total.',
        ['Run one item, then a bundle containing another bundle.', 'Call the shared operation on all children.', 'Check empty groups and repeated items under the fixture policy.'],
        'Starter skips a nested group, returning 2. Fixed sums every child and returns 9.',
        'A bundle already implements the same `total()` operation as a single item.',
        <<<'PHP'
interface Cost { public function total(): int; }
final readonly class Item implements Cost
{
    public function __construct(private int $value) {}
    public function total(): int { return $this->value; }
}
final readonly class Bundle implements Cost
{
    public function __construct(private array $children) {}
    public function total(): int
    {
        $total = 0;
        foreach ($this->children as $child) {
            if ($child instanceof Item) { $total += $child->total(); }
        }
        return $total;
    }
}
$nested = new Bundle([new Item(2), new Bundle([new Item(3), new Item(4)])]);
echo $nested->total(), PHP_EOL;
PHP,
        'if ($child instanceof Item) { $total += $child->total(); }',
        '$total += $child->total();',
        ['Nested group contributes' => '$nested->total() === 9', 'Empty group contributes zero' => '(new Bundle([]))->total() === 0', 'Leaf can be used alone' => '(new Item(17))->total() === 17', 'Independent repeated items both count' => '(new Bundle([new Item(5), new Item(5)]))->total() === 10'],
        $patterns,
        'A folder tree counts bytes. Files know their size and containers contain files or containers. Size excludes unrelated metadata. The grouping can be nested.',
        [
            ['What operation should files and folders share?', 'An interface reporting their content size', 'A container can use the same operation on both kinds of child.', 'A mutating operation that only files can implement', 'It does not provide uniform size behavior.', 'A method returning the raw storage driver type', 'That exposes details unrelated to the recursive calculation.'],
            ['Which behavior belongs in a folder node?', 'Sum each child’s reported size', 'Child type does not need to be inspected.', 'Only count immediate file children', 'Nested folders would be lost.', 'Ask a caller to flatten every tree first', 'The composite can own this traversal.'],
            ['What must be handled if the structure allows cycles?', 'A clear graph policy and termination guard', 'The simple example assumes a tree.', 'Assume every recursion eventually ends even with cycles', 'A cycle can cause repeated traversal.', 'Remove all support for visiting leaves', 'Leaves are necessary.'],
            ['Which case exposes type branching that skips groups?', 'A group containing a nonempty nested group', 'A flat group is insufficient.', 'A node with no children', 'Both algorithms give zero.', 'One file without a parent', 'The group is never called.'],
        ],
        ['Sketch both node types and their common behavior.', 'A file returns its own bytes. A folder iterates children under the same size interface and sums their reported bytes, permitting arbitrary tree depth subject to limits.'],
        ['Give a regression for empty and nested nodes.', 'Verify an empty folder returns zero and nested folders contribute exactly their leaves, including distinct files whose sizes are equal.'],
    ),
    $prefix.'decorator' => $lab(
        'A Decorator implements the same interface as a wrapped component. It forwards the original action and adds a narrow responsibility, such as metrics or formatting, without replacing the behavior the caller expects.',
        'Add a label without replacing the underlying sender result.',
        ['Run a successful and rejected delivery through the decorator.', 'Delegate once to the wrapped sender and include its actual result.', 'Verify nested decorators still reach the concrete sender once.'],
        'Starter returns the label but never calls the inner sender. Fixed preserves the delivery result and composes two layers.',
        'Each layer adds its own information and lets the remaining stack perform its work.',
        <<<'PHP'
interface Sender { public function send(string $text): string; }
final class Mailer implements Sender
{
    public int $calls = 0;
    public function send(string $text): string { $this->calls++; return $text === '' ? 'rejected' : 'sent'; }
}
final readonly class LabelledSender implements Sender
{
    public function __construct(private Sender $inner, private string $label) {}
    public function send(string $text): string { return $this->label; }
}
$mail = new Mailer();
$layer = new LabelledSender($mail, 'timed');
$success = $layer->send('receipt');
$failed = $layer->send('');
$nested = (new LabelledSender($layer, 'logged'))->send('receipt');
echo json_encode([$success, $failed, $nested, $mail->calls]), PHP_EOL;
PHP,
        'return $this->label;',
        "return \$this->label.':'.\$this->inner->send(\$text);",
        ['Wrapped success remains visible' => '$success === "timed:sent"', 'Wrapped denial remains visible' => '$failed === "timed:rejected"', 'Decorators compose in order' => '$nested === "logged:timed:sent"', 'Each has exactly one wrapped effect' => '$mail->calls === 3'],
        $patterns,
        'A formatter adds attribution around a report generator. Another decorator adds timing. Callers still expect a report and failures defined by the report interface.',
        [
            ['What keeps the wrapper substitutable?', 'It implements the same contract and preserves required underlying behavior', 'Callers can supply a plain or decorated generator.', 'It exposes every internal field of the wrapped service', 'That is unnecessary for substitution.', 'It always returns success even when generation fails', 'That changes externally expected behavior.'],
            ['When can decorator order matter?', 'When a layer sees the input or output modified by another layer', 'Nesting order can affect behavior and evidence.', 'Only when source files are alphabetically ordered', 'Runtime composition determines order.', 'It never matters for any layers', 'Some layers are order-sensitive.'],
            ['What distinction separates this from Facade?', 'The decorator shares the wrapped interface; a facade can present a new simpler interface to several services', 'Their goals and structural relationships differ.', 'A facade must change every generated byte', 'A facade can simply orchestrate.', 'A decorator is required to construct its own concrete dependency', 'It can receive the wrapped object.'],
            ['Which regression catches dropped or repeated work?', 'Assert the real wrapped call count and return values through stacked layers', 'Both omission and duplication would be visible.', 'Only assert an outer label is present', 'A wrapper can produce the label without delegating.', 'Only test a direct call to the underlying service', 'The wrapper is not exercised.'],
        ],
        ['Explain which layer owns the original effect and which adds behavior.', 'Keep the actual generation in the wrapped component. A decorator delegates under the same public contract, then adds attributable data or observation without changing the core result unexpectedly.'],
        ['Write an order-sensitive regression for two wrappers.', 'Compose them in the approved order, run a successful and failed generation, and assert ordered metadata and one underlying call per invocation.'],
    ),
    $prefix.'facade' => $lab(
        'A Facade exposes a small entry point that coordinates a subsystem. It hides internal sequencing from callers but still propagates the results that matter, including a failure that prevents later steps.',
        'Keep the publication step behind the successful validation boundary.',
        ['Run the facade with a valid report name and an empty name.', 'Return on invalid input before calling the publisher.', 'Verify ordering and the exact visible result.'],
        'Starter publishes even after failed validation. Fixed returns rejected and performs no publish for the invalid draft.',
        'The facade owns the sequence and should check whether the first component allowed the next step.',
        <<<'PHP'
interface Validator { public function accepts(string $name): bool; }
final class NameValidator implements Validator
{
    public function accepts(string $name): bool { return trim($name) !== ''; }
}
final class Publisher
{
    public array $published = [];
    public function publish(string $name): string { $this->published[] = $name; return 'published'; }
}
final readonly class ReportFacade
{
    public function __construct(private Validator $validator, private Publisher $publisher) {}
    public function release(string $name): string
    {
        $this->validator->accepts($name);
        return $this->publisher->publish($name);
    }
}
$publisher = new Publisher();
$facade = new ReportFacade(new NameValidator(), $publisher);
$rejected = $facade->release(' ');
$approved = $facade->release('Ops');
echo json_encode([$rejected, $approved, $publisher->published]), PHP_EOL;
PHP,
        '$this->validator->accepts($name);',
        "if (!\$this->validator->accepts(\$name)) { return 'rejected'; }",
        ['Invalid draft is rejected' => '$rejected === "rejected"', 'Valid draft publishes' => '$approved === "published"', 'Only authorized valid input reaches publisher' => '$publisher->published === ["Ops"]', 'An empty string remains rejected on repeat' => '$facade->release("") === "rejected" && count($publisher->published) === 1'],
        $patterns,
        'A `PreviewFacade` front door validates an input file, renders it, stores its approved result, and returns one public outcome. A parser failure must not create an output record.',
        [
            ['Where should the ordinary call sequence live?', 'Behind the facade’s stable operation', 'Clients can invoke the use case without knowing subsystem ordering.', 'Duplicate the same sequence in each client', 'This gives each client a potentially different workflow.', 'Expose only a public pointer to the parser', 'That leaves rendering and persistence uncoordinated.'],
            ['What should happen after validation failure?', 'Return the defined failure and skip rendering and storage', 'Later effects require successful input validation.', 'Publish an empty record and return success', 'It misstates the requested result.', 'Store first and allow each caller to clean up independently', 'This complicates consistency and can leave invalid effects.'],
            ['Which risk exists if too many operations are added to one facade?', 'It can accumulate unrelated responsibilities and leak subsystem structure', 'A facade should remain focused on useful client workflows.', 'It necessarily prevents all specialized lower-level uses', 'Other authorized interfaces may still exist.', 'It can no longer delegate to other components', 'Delegation is central to its design.'],
            ['What should a focused external test observe?', 'Public result plus absence of downstream side effects on failure', 'It measures workflow behavior without relying only on private call sequence.', 'Only that the facade has a constructor', 'That does not exercise coordination.', 'Only parser behavior when called separately', 'That misses facade error propagation.'],
        ],
        ['Propose a narrow facade method and collaborators.', 'Expose createPreview with an explicit result. Internally validate, render, and persist the authorized output in the chosen order. Keep each subsystem responsibility in its own component.'],
        ['Name a failure test and an accepted test.', 'Force parsing failure and assert no output exists. With valid input, verify the complete result and expected stored derivative through the same facade.'],
    ),
    $prefix.'flyweight' => $lab(
        'A Flyweight shares immutable data common to many objects and keeps per-object state separate. The key must include all shared properties that change behavior. A wrong key can make different objects share an incompatible configuration.',
        'Share repeated marker styles without conflating distinct line widths.',
        ['Create three marker styles with repeated and different widths.', 'Include width in the immutable style identity.', 'Verify equal styles reuse an instance and different colors or widths do not collide.'],
        'Starter gives two red markers the same width. Fixed shares only equal style definitions.',
        'Position and identity of each marker stay outside the style pool. The key is only for shared style data.',
        <<<'PHP'
final readonly class Style
{
    public function __construct(public string $color, public int $width) {}
}
final class Styles
{
    private array $pool = [];
    public function for(string $color, int $width): Style
    {
        $key = $color;
        return $this->pool[$key] ??= new Style($color, $width);
    }
}
$styles = new Styles();
$thin = $styles->for('red', 1);
$thick = $styles->for('red', 3);
$same = $styles->for('red', 1);
echo json_encode([$thin, $thick, $same]), PHP_EOL;
PHP,
        '$key = $color;',
        '$key = json_encode([$color, $width], JSON_THROW_ON_ERROR);',
        ['Different widths do not collide' => '$thin !== $thick && $thick->width === 3', 'Equivalent definition reuses that instance' => '$thin === $same', 'Original thin style stays valid' => '$thin->color === "red" && $thin->width === 1', 'A new color remains distinct' => '$styles->for("blue", 1) !== $thin'],
        $patterns,
        'A map renders millions of markers. Fill color and border style take only a few combinations. Latitude, longitude, and per-marker labels vary independently.',
        [
            ['Which values belong in the flyweight?', 'Immutable fill and border style shared among equivalent markers', 'They supply reusable intrinsic state.', 'Latitude and longitude changed whenever the marker moves', 'Each marker must keep its own position.', 'Every marker’s independently editable label', 'This is per-object state.'],
            ['What makes the pool safe to share?', 'It returns immutable configurations identified by all relevant intrinsic fields', 'One consumer cannot change others’ representation.', 'All objects share one mutable style and modify it before rendering', 'Updates can leak between markers.', 'Keys distinguish only the first property even when others vary', 'Different configurations would collide.'],
            ['When may a flyweight hurt more than it helps?', 'Most values are unique and a long-lived pool grows without bounds', 'The pool then adds memory and lookup work rather than recycling shared state.', 'Several markers reuse identical immutable fields', 'That is a plausible sharing opportunity.', 'A key is computed from its actual style values', 'Correct identity is needed regardless of optimization value.'],
            ['Which measurement verifies the benefit?', 'Measure retained memory, pool growth and rendering behavior with representative reuse', 'Correctness and actual memory savings both matter.', 'Only check that a factory object was allocated', 'It does not show sharing or memory behavior.', 'Count marker positions only', 'Position count does not establish shared-style use.'],
        ],
        ['Define intrinsic and extrinsic fields for the marker use case.', 'Keep immutable color and border in the pooled style. Keep position and independently changing label with the marker or pass them on each render.'],
        ['Which regression detects both incorrect sharing and missed reuse?', 'Request equal styles twice and a style that differs in exactly one property. Check identity equality in the first case, distinct correct values in the second, and independent positions.'],
    ),
    $prefix.'proxy' => $lab(
        'A Proxy has the same interface as the real object but controls access to it. A lazy proxy can defer expensive initialization until its service operation is actually needed, then reuse that initialization within its intended scope.',
        'Delay report storage initialization and share it across repeated loads.',
        ['Construct the proxy and inspect how many underlying stores exist.', 'Move construction from the proxy constructor into the first `load()` call.', 'Verify later loads use the same instance and still return their expected data.'],
        'Starter initializes storage even if no report loads. Fixed defers it until needed and initializes once.',
        'Keep the factory callable. Resolve and cache the real store when delegating the first load.',
        <<<'PHP'
interface ReportReader { public function load(int $id): string; }
final class RealReader implements ReportReader
{
    public function load(int $id): string { return 'report-'.$id; }
}
final class LazyReader implements ReportReader
{
    private ?ReportReader $target = null;
    public function __construct(private Closure $create)
    {
        $this->target = ($this->create)();
    }
    public function load(int $id): string
    {
        return $this->target->load($id);
    }
}
$created = 0;
$reader = new LazyReader(function () use (&$created) { $created++; return new RealReader(); });
$beforeLoad = $created;
$first = $reader->load(4);
$second = $reader->load(9);
echo json_encode([$beforeLoad, $created, $first, $second]), PHP_EOL;
PHP,
        <<<'PHP'
        $this->target = ($this->create)();
    }
    public function load(int $id): string
    {
        return $this->target->load($id);
PHP,
        <<<'PHP'
    }
    public function load(int $id): string
    {
        $this->target ??= ($this->create)();
        return $this->target->load($id);
PHP,
        ['Creation was deferred' => '$beforeLoad === 0', 'First call returns requested item' => '$first === "report-4"', 'One instance was constructed' => '$created === 1', 'Second call asks the real object for its own item' => '$second === "report-9"'],
        $patterns,
        'A report service is expensive to connect. Many callers build a larger application object but never load a report. A proxy should avoid connecting until the first load and reuse the active client afterward.',
        [
            ['When should a lazy proxy construct its subject?', 'On the first operation that needs the subject', 'Construction of the proxy need not connect.', 'Always in application startup when the proxy is created', 'That defeats lazy behavior.', 'After the first real request has already returned', 'A required subject must exist before delegation.'],
            ['What public interface does the proxy implement?', 'The same report contract required by consumers', 'It can stand in for the real service.', 'A separate interface that exposes only raw driver state', 'Callers would need to change.', 'Every method in the vendor library regardless of use', 'It should match the intended application contract.'],
            ['Which test distinguishes lazy initialization from repeated creation?', 'Assert zero constructions before use, then one construction across two successful calls', 'It checks both deferral and reuse.', 'Only assert connection succeeds at startup', 'That may be eager.', 'Only assert a single load succeeds', 'It cannot measure repeated initialization.'],
            ['How would a protection proxy differ in intent?', 'It mediates permission before delegation, rather than merely postponing creation', 'Both can share the same subject interface with different access controls.', 'It must translate the subject to a different API', 'That is commonly the adapter responsibility.', 'It always exposes one new entry point for many unrelated subsystems', 'That more closely describes a facade.'],
        ],
        ['Describe deferred creation and what remains observable to clients.', 'The proxy stores a factory, initializes the subject on first need, and delegates under the same interface. Tests should distinguish construction from loading and preserve real results.'],
        ['Give a failure test for a lazy initializer.', 'If initialization fails, verify the operation returns its documented failure and never appears to have loaded a report. Test whether a later retry follows the intended policy.'],
    ),
];
