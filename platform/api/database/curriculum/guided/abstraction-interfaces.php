<?php

$lab = require __DIR__.'/support/design-lab.php';
$interfaces = ['PHP interfaces' => 'https://www.php.net/manual/en/language.oop5.interfaces.php'];
$abstract = ['PHP abstract classes' => 'https://www.php.net/manual/en/language.oop5.abstract.php'];

return [
    '2-0' => $lab(
        'An abstraction gives callers a useful operation and hides details they should not have to know. A shipment lookup should ask for status without knowing how the storage adapter encodes it.',
        'Translate the adapter’s private status encoding at the adapter boundary.',
        ['The lookup receives an encoded value such as S.', 'The starter passes the encoding straight through so callers must understand storage details.', 'Map codes to domain status values in one place and handle unfamiliar codes explicitly.'],
        'Starter: S. Fixed: shipped.', 'Keep the storage mapping inside shipmentStatus.',
        <<<'PHP'
function shipmentStatus(string $code): string
{
    return $code;
}
echo shipmentStatus('S'), PHP_EOL;
PHP,
        'return $code;', "return match (\$code) { 'S' => 'shipped', 'P' => 'pending', default => 'unknown' };",
        ['S is shipped' => 'shipmentStatus("S") === "shipped"', 'P is pending' => 'shipmentStatus("P") === "pending"', 'New code handled' => 'shipmentStatus("X") === "unknown"', 'Missing value handled' => 'shipmentStatus("") === "unknown"'],
        $interfaces,
        '$dashboard = $repository->getRawRow($id); // status_code uses D for done and Q for queued',
        [
            ['What information should a caller of status($id) need?', 'The possible domain status values', 'The abstraction exposes meaning while hiding storage encoding.', 'The raw column names of every adapter', 'That couples all callers to storage.', 'The table indexes for every status', 'Query tuning is not part of the result contract.'],
            ['If a new adapter uses numeric codes, where should that translation occur?', 'In the new adapter or its mapper', 'The public status contract can stay stable.', 'In every dashboard widget', 'That spreads knowledge of adapter internals.', 'In the lookup ID', 'The ID identifies the row rather than describing its status.'],
            ['When can an unknown code be returned as a named unknown state?', 'When the public contract documents that outcome', 'Callers can handle a defined alternative predictably.', 'Whenever errors should disappear', 'An unknown code may still require diagnostics.', 'Only after making the field public', 'Visibility is unrelated to the mapping decision.'],
            ['The old adapter returns a row with status_code D. What should the stable status API expose?', 'done', 'It translates the old storage representation to the domain term.', 'D', 'That would expose the adapter encoding.', 'The full original row', 'The caller asked for one domain status.'],
        ],
        ['Define a repository interface that keeps the dashboard independent of storage.', 'Expose a method taking the job ID and returning documented status values or a missing result. Keep raw-row and code translation inside adapters.'],
        ['How can a test prove the dashboard is independent of encoding?', 'Use two adapters with different raw encodings representing the same state. Assert their public method returns the same domain state and the dashboard renders it identically.'],
    ),
    '2-1' => $lab(
        'An interface states what callers can do. An abstract class can also share implementation and state. Choose an interface when different implementations already have different class hierarchies.',
        'Render documents without requiring exporters to inherit the same base class.',
        ['TextExporter extends a shared base and implements Exporter.', 'CsvExporter implements Exporter but has no need for the base class.', 'Accept Exporter at the boundary. Shared code stays optional in the base class.'],
        'Starter: incompatible. Fixed: a,b.', 'The boundary can accept an interface even if some implementations share an abstract parent.',
        <<<'PHP'
interface Exporter { public function encode(array $row): string; }
abstract class TextBase implements Exporter {
    protected function separator(): string { return ' '; }
}
final class PlainExporter extends TextBase {
    public function encode(array $row): string { return implode($this->separator(), $row); }
}
final class CsvExporter implements Exporter {
    public function encode(array $row): string { return implode(',', $row); }
}
function render(TextBase $exporter, array $row): string { return $exporter->encode($row); }
function preview(Exporter $exporter, array $row): string {
    try { return render($exporter, $row); } catch (TypeError) { return 'incompatible'; }
}
echo preview(new CsvExporter(), ['a', 'b']), PHP_EOL;
PHP,
        'render(TextBase $exporter', 'render(Exporter $exporter',
        ['CSV independent of base' => 'preview(new CsvExporter(), ["a", "b"]) === "a,b"', 'Existing plain exporter works' => 'preview(new PlainExporter(), ["a", "b"]) === "a b"', 'Empty CSV rendered' => 'preview(new CsvExporter(), []) === ""', 'Plain single item preserved' => 'preview(new PlainExporter(), ["a"]) === "a"'],
        $interfaces + $abstract,
        'function deliver(AbstractMailer $mail, Message $message): void { $mail->send($message); }',
        [
            ['What dependency suffices if the caller only needs send?', 'An interface defining send', 'The caller needs the operation rather than the base implementation.', 'A parent class containing every transport option', 'Those options are not required by the caller.', 'An interface defining send and all mail server settings', 'That still exposes unrelated transport details.'],
            ['When is an abstract base useful?', 'Several compatible implementations share substantial state or a workflow', 'The base can own common implementation.', 'Every implementation must come from unrelated hierarchies', 'The interface is the flexible shared boundary in that case.', 'When callers should see transport internals', 'A base class need not expose internals.'],
            ['What PHP restriction matters for an adapter that already extends a vendor base?', 'A class can extend only one class but implement multiple interfaces', 'An interface lets the adapter satisfy another contract without changing its parent.', 'A class can extend two arbitrary classes', 'PHP classes have single inheritance.', 'An inherited class cannot implement any interface', 'Inheritance and implementation can coexist.'],
            ['An adapter implements Mailer but does not extend AbstractMailer. What happens at the shown call?', 'TypeError', 'The current signature requires the concrete inheritance relationship.', 'The send method runs', 'The type check happens before entering the function.', 'PHP attaches the base class automatically', 'PHP does not modify class inheritance dynamically.'],
        ],
        ['Redesign the mail boundary while preserving shared code where it belongs.', 'Define a Mailer interface. Type deliver against it. Let existing mailers keep the optional abstract base, while a vendor adapter implements Mailer directly.'],
        ['What test proves the abstraction does not depend on the base class?', 'Inject a Mailer test double that does not extend AbstractMailer and assert it receives the unchanged message exactly once.'],
    ),
    '2-2' => $lab(
        'A refactor can preserve a method signature while breaking its clients. Check what existing callers rely on, including how a missing result is represented.',
        'Return null when a SKU is absent, preserving a nullable lookup contract.',
        ['The caller invokes lookup for a missing SKU.', 'The starter returns zero, which is already a valid price.', 'Use null for absence. Let the caller handle a free item and an unknown item separately.'],
        'Starter: 0. Fixed: missing.', 'Use the declared nullable return value rather than a magic number.',
        <<<'PHP'
interface PriceBook { public function lookup(string $sku): ?int; }
final class MemoryPrices implements PriceBook {
    public function __construct(private array $prices) {}
    public function lookup(string $sku): ?int { return $this->prices[$sku] ?? 0; }
}
$prices = new MemoryPrices(['free' => 0, 'paid' => 200]);
echo $prices->lookup('unknown') ?? 'missing', PHP_EOL;
PHP,
        '?? 0;', '?? null;',
        ['Missing SKU is absent' => '$prices->lookup("unknown") === null', 'Free item stays zero' => '$prices->lookup("free") === 0', 'Paid item keeps price' => '$prices->lookup("paid") === 200', 'Empty catalogue works' => '(new MemoryPrices([]))->lookup("free") === null'],
        $interfaces,
        'interface UserLookup { public function email(string $id): ?string; } // null means no record; new adapter returns empty string when missing',
        [
            ['Why is empty string incompatible if the signature still compiles?', 'It changes the meaning of absence for existing callers', 'A caller testing null would take a different path.', 'PHP rejects every string return', 'The signature accepts string.', 'A nullable return can only ever be null', 'It intentionally allows two types.'],
            ['Which upgrade preserves clients using a strict null test?', 'Return null for missing data in the adapter', 'This maintains the published meaning.', 'Require each client to change its null test', 'That is a consumer migration, not a compatible adapter swap.', 'Return the ID as a string', 'That invents an email value.'],
            ['What should the shared contract test verify besides types?', 'The normal lookup and the documented missing-data outcome', 'Compatibility is visible in the caller’s branches.', 'Which database client was installed', 'Storage internals do not define lookup behavior.', 'The whitespace in method names', 'Formatting does not determine results.'],
            ['The caller runs email($id) === null and gets an empty string. What is the predicate result?', 'false', 'Strict equality distinguishes null and an empty string.', 'true', 'That would require a loose truthiness check or null.', 'TypeError', 'The signature accepts strings and the comparison is legal.'],
        ],
        ['Describe how to change missing-result semantics while giving older callers a predictable migration.', 'Keep null semantics in the old operation. Introduce a versioned operation or explicitly named adapter for the richer result and migrate consumers with tests.'],
        ['Which existing consumer test detects the incompatible refactor?', 'For a missing ID, assert that the result is strictly null and that the caller enters its missing branch. Also assert an actual present email is returned unchanged.'],
    ),
    '2-3' => $lab(
        'One object can play several roles. Requiring multiple interfaces on a client makes sense only when that operation needs every role.',
        'Make the cached report independently usable by readers and invalidators.',
        ['The snapshot cache already implements Reader and Invalidator.', 'Its invalidate method leaves a stale result in memory.', 'Clear only the local snapshot state. Reading and invalidating remain distinct capabilities.'],
        'Starter: stale. Fixed: empty.', 'Inspect what the method promises to do to its own stored value.',
        <<<'PHP'
interface Reader { public function read(): ?string; }
interface Invalidator { public function invalidate(): void; }
final class Cache implements Reader, Invalidator {
    public function __construct(private ?string $value) {}
    public function read(): ?string { return $this->value; }
    public function invalidate(): void {}
}
$cache = new Cache('stale');
$cache->invalidate();
echo $cache->read() ?? 'empty', PHP_EOL;
PHP,
        'public function invalidate(): void {}', 'public function invalidate(): void { $this->value = null; }',
        ['Invalidation clears old value' => '$cache->read() === null', 'New cache is independently readable' => '(new Cache("fresh"))->read() === "fresh"', 'Cache exposes read role' => '$cache instanceof Reader', 'Cache exposes invalidation role' => '$cache instanceof Invalidator'],
        $interfaces,
        'final class CacheStore implements Reader, Invalidator { /* operations omitted */ }',
        [
            ['What should the dashboard receive if it only reads?', 'Reader', 'The narrow role documents the required capability.', 'Reader & Invalidator', 'That would force an unused destructive capability into the contract.', 'A concrete CacheStore only', 'Other readers could fulfill the same need.'],
            ['When would a Reader & Invalidator parameter make sense?', 'An operation must observe and invalidate the same object', 'Both behaviors are part of that operation’s requirement.', 'Whenever a class implements both', 'Clients need only the capabilities they call.', 'When a reader is never allowed to invalidate', 'The narrow Reader role expresses that boundary.'],
            ['What obligation follows from implementing Invalidator?', 'Meet its documented effects in addition to its signature', 'A no-op can still violate a promised invalidation.', 'Invalidate any instance in the process', 'Scope depends on the contract and does not default to global.', 'Expose every internal cache key', 'Internal storage does not have to be public.'],
            ['A class implements Reader only. Can it be passed as Reader & Invalidator?', 'No, both are required', 'An intersection requires every listed type.', 'Yes, Reader is the first type', 'Order does not turn the intersection into a union.', 'Yes, PHP automatically supplies invalidate', 'Capabilities are not synthesized.'],
        ],
        ['Structure a read page and an administrator clear action around the two roles.', 'Inject Reader into the page and Invalidator into the clear action. Wire the same CacheStore instance or backend only where both refer to the same intended data.'],
        ['Which checks verify role isolation and successful invalidation?', 'Pass a Reader-only fake to the page, and assert the displayed value. In a separate test, read a cached value, invalidate it, then verify the old value is unavailable.'],
    ),
    '2-4' => $lab(
        'A base class can own the order of a multi-step workflow. Keep mandatory lifecycle steps in the base operation while giving subclasses a small hook for variation.',
        'Validate normalized headers before handing them to the subclass parser.',
        ['import trims the record and calls a format-specific parser.', 'The CSV hook accepts an empty line as a record, because the base never validates.', 'Reject blank records before dispatching to the parser. Every subclass now receives validated input.'],
        'Starter: one empty field. Fixed: rejected.', 'Place the guard after trimming and before invoking the subclass hook.',
        <<<'PHP'
abstract class Importer
{
    final public function import(string $line): array
    {
        return $this->parse(trim($line));
    }
    abstract protected function parse(string $line): array;
}
final class CsvImporter extends Importer {
    protected function parse(string $line): array { return explode(',', $line); }
}
function inspect(Importer $importer, string $line): array|string {
    try { return $importer->import($line); }
    catch (InvalidArgumentException) { return 'rejected'; }
}
$importer = new CsvImporter();
echo json_encode(inspect($importer, ' '), JSON_THROW_ON_ERROR), PHP_EOL;
PHP,
        'return $this->parse(trim($line));', "\$line = trim(\$line);\n        if (\$line === '') { throw new InvalidArgumentException('Record required'); }\n        return \$this->parse(\$line);",
        ['Blank is rejected' => 'inspect($importer, " ") === "rejected"', 'Empty record rejected' => 'inspect($importer, "") === "rejected"', 'CSV hook runs for valid input' => 'inspect($importer, "a,b") === ["a", "b"]', 'Normalization precedes hook' => 'inspect($importer, " a,b ") === ["a", "b"]'],
        $abstract,
        'abstract class ExportJob { final public function run(): void { $this->write(); } abstract protected function write(): void; }',
        [
            ['Where should a destination check shared by all formats live?', 'In run before write', 'The base workflow can enforce the precondition for every subtype.', 'Only in the CSV class', 'Other formats could bypass it.', 'In a caller’s optional logging path', 'Callers could omit that path.'],
            ['Why declare run final here?', 'To prevent a subtype from bypassing workflow steps', 'Subclasses can still implement the abstract hook.', 'To prevent write from being implemented', 'The hook is abstract and must be implemented by concrete classes.', 'To make run a static method', 'Final and static describe different behavior.'],
            ['Which variation fits the abstract hook?', 'Format-specific encoding and output', 'A hook can implement format behavior after shared checks.', 'Choosing whether all exports need validation', 'The common workflow owns mandatory validation.', 'Changing the public error policy per call site', 'The caller benefits from consistent outcomes.'],
            ['After a guard throws before write, how many times is write invoked?', 'Zero', 'An exception ends that control path before dispatch.', 'Once', 'There is no deferred call shown.', 'Twice', 'The workflow contains one call site.'],
        ],
        ['Design run so validation and outcome reporting apply to every format.', 'Keep run final. Validate the destination, then call the protected write hook. Handle expected failures at the boundary and record the outcome without requiring each subclass to remember common steps.'],
        ['Give two assertions showing subclasses cannot bypass the lifecycle in normal use.', 'Use a subclass that records calls. An invalid destination must result in zero write calls, and a valid destination must produce exactly one write after validation.'],
    ),
    '2-5' => $lab(
        'A contract can include guarantees about failures. Suppose a reservation must never deduct stock when it returns a decline. The boolean alone cannot tell a tester whether the promise held.',
        'Reject an oversized reservation without changing the count.',
        ['Stock begins with 3 seats.', 'The implementation deducts first, then returns false, leaving invalid state.', 'Decide whether the operation is allowed before changing the count. Verify both the result and the remaining seats.'],
        'Starter: declined with -1 seats. Fixed: declined with 3 seats.', 'Check capacity before the mutation.',
        <<<'PHP'
interface Allocation {
    public function reserve(int $seats): bool;
    public function remaining(): int;
}
final class Counter implements Allocation {
    private int $seats = 3;
    public function reserve(int $seats): bool
    {
        $this->seats -= $seats;
        return $this->seats >= 0;
    }
    public function remaining(): int { return $this->seats; }
}
$counter = new Counter();
$accepted = $counter->reserve(4);
echo ($accepted ? 'accepted' : 'declined').': '.$counter->remaining(), PHP_EOL;
PHP,
        '$this->seats -= $seats;'."\n".'        return $this->seats >= 0;', "if (\$seats <= 0 || \$seats > \$this->seats) { return false; }\n        \$this->seats -= \$seats;\n        return true;",
        ['Request declined' => '!$accepted', 'Decline leaves stock unchanged' => '$counter->remaining() === 3', 'Zero is not a reservation' => '!(new Counter())->reserve(0)', 'Taking all seats succeeds' => '(new Counter())->reserve(3)'],
        $interfaces,
        'interface Wallet { public function withdraw(int $cents): bool; public function balance(): int; } // false guarantees the balance stays unchanged',
        [
            ['What should the caller verify after a rejected withdrawal?', 'The result is false and the balance has not changed', 'Both the response and the visible state are in the contract.', 'Only the boolean result', 'A broken adapter could subtract funds before returning false.', 'Only that no error was logged', 'Logs do not establish balance correctness.'],
            ['Which operation order keeps the promise in a single-process implementation?', 'Check the request and available balance before committing a deduction', 'A failed guard returns before any state change.', 'Deduct first and always return false if remaining is negative', 'The balance changes on failure.', 'Set balance to zero and label it a rejection', 'That still violates the unchanged-state guarantee.'],
            ['What else matters when several clients withdraw concurrently?', 'The check and deduction must be atomic at the authoritative store', 'Two clients can both pass a detached check against the same old balance.', 'The return declaration should become mixed', 'The type change does not serialize updates.', 'Each client should keep a separate private balance', 'Private copies can disagree with the authoritative balance.'],
            ['Balance is 300 and the implementation deducts 400 before returning false. What balance does this flawed implementation expose?', '-100', 'The subtraction already happened and no rollback was described.', '300', 'An unchanged balance is the contract, not the flawed result.', '0', 'No clamping was described.'],
        ],
        ['State the precondition, success guarantee, and failure guarantee of withdraw.', 'Require positive cents. A successful withdrawal deducts exactly the requested amount and leaves a nonnegative balance. A rejected withdrawal returns false and leaves the balance unchanged.'],
        ['Give one test that catches a mutation followed by a correct-looking rejection.', 'Start at 300, request 400, assert false, then read the stored balance and assert exactly 300. Run the same contract test against every implementation.'],
    ),
    '2-6' => $lab(
        'A data-transfer object carries input across a boundary. A domain object owns the rules its state must satisfy. Passing input through a typed DTO does not establish a business invariant.',
        'Accept raw input into the DTO and reject negative totals when constructing the domain value.',
        ['The DTO transports cents from the request.', 'The starter Invoice stores a negative number because the integer type accepts it.', 'Validate the invoice’s business rule inside its constructor so every entry point applies it.'],
        'Starter: -5. Fixed: invalid total.', 'Keep the data carrier simple and enforce the rule where the domain value is constructed.',
        <<<'PHP'
final readonly class InvoiceInput {
    public function __construct(public int $cents) {}
}
final readonly class Invoice
{
    public int $cents;
    public function __construct(InvoiceInput $input)
    {
        $this->cents = $input->cents;
    }
}
function amount(int $cents): int|string {
    try { return (new Invoice(new InvoiceInput($cents)))->cents; }
    catch (InvalidArgumentException) { return 'invalid total'; }
}
echo amount(-5), PHP_EOL;
PHP,
        '$this->cents = $input->cents;', "if (\$input->cents < 0) { throw new InvalidArgumentException('Negative total'); }\n        \$this->cents = \$input->cents;",
        ['Negative domain total rejected' => 'amount(-5) === "invalid total"', 'Zero total allowed' => 'amount(0) === 0', 'Positive total preserved' => 'amount(450) === 450', 'DTO still carries input' => '(new InvoiceInput(-5))->cents === -5'],
        ['PHP constructors and promoted properties' => 'https://www.php.net/manual/en/language.oop5.decon.php'],
        'final readonly class BookingInput { public function __construct(public int $start, public int $end) {} }',
        [
            ['What does the DTO signature guarantee?', 'The two supplied values have the declared integer types', 'Type validation alone does not establish the relationship between them.', 'The end is always later than the start', 'The constructor contains no ordering check.', 'The booking has been persisted', 'The DTO only carries data.'],
            ['Where should the end-after-start rule be enforced?', 'At construction or transition of the domain BookingPeriod', 'That protects all routes and jobs that create the domain value.', 'Only in one HTML form', 'Direct API callers or jobs could bypass it.', 'Only when serializing a response', 'Invalid state would have existed already.'],
            ['Which task fits the boundary mapper?', 'Translate field names and construct the domain value from parsed input', 'The mapper bridges the external representation and domain API.', 'Store every booking in a global variable', 'That is unrelated to mapping.', 'Skip invalid domain rules whenever the DTO is readonly', 'Readonly does not perform business validation.'],
            ['Can the shown DTO hold start 20 and end 10?', 'Yes', 'Both arguments are well-typed integers.', 'No, readonly enforces order', 'Readonly only restricts later assignment.', 'Only with an untyped constructor', 'The values already match both types.'],
        ],
        ['Explain how a worker and web form can share the booking rule without sharing transport code.', 'Let each boundary parse its inputs into a DTO or arguments suited to that transport. Both call the same domain constructor, which enforces date order. Each boundary translates the rejection into its own error response.'],
        ['Write a direct domain test that would still catch a bypass in the HTTP form.', 'Construct BookingPeriod directly with equal or reversed dates and assert rejection. Construct it with a later end and assert the stored start and end match.'],
    ),
    '2-7' => $lab(
        'A stable contract should let old consumers keep working while new consumers adopt richer results. A versioned adapter can bridge a new result shape back to the original promise.',
        'Preserve the original integer fee while exposing the new detailed quote separately.',
        ['The detailed rate now calculates a base and a surcharge.', 'The old adapter returns only the base, so the legacy consumer undercharges.', 'Keep the old return type and map the new detail back to the documented total.'],
        'Starter: 100. Fixed: 125.', 'Use the new result to reconstruct the original promised value.',
        <<<'PHP'
interface LegacyQuote { public function cents(int $units): int; }
function detailedQuote(int $units): array
{
    return ['base' => $units * 100, 'surcharge' => $units > 0 ? 25 : 0];
}
final class LegacyAdapter implements LegacyQuote {
    public function cents(int $units): int
    {
        $detail = detailedQuote($units);
        return $detail['base'];
    }
}
$legacy = new LegacyAdapter();
echo $legacy->cents(1), PHP_EOL;
PHP,
        'return $detail[\'base\'];', 'return $detail[\'base\'] + $detail[\'surcharge\'];',
        ['Single item total preserved' => '$legacy->cents(1) === 125', 'Multi-item total preserved' => '$legacy->cents(2) === 225', 'Zero remains zero' => '$legacy->cents(0) === 0', 'New detail still exposes components' => 'detailedQuote(2) === ["base" => 200, "surcharge" => 25]'],
        $interfaces,
        '// v1 fee(): int returns the amount collected. v2 detailedFee() returns base and tax cents.',
        [
            ['What does a v1 adapter need to return?', 'Base plus tax as an integer', 'The old value represented the total collected.', 'Only the base', 'The old consumer would charge too little.', 'The full v2 array', 'That changes the return shape.'],
            ['How should a client request the breakdown?', 'Adopt the new detailed operation explicitly', 'This enables independent adoption of richer results.', 'Assume fee now returns an array', 'Older callers are entitled to the v1 signature.', 'Read the provider’s private fields', 'That bypasses stable public contracts.'],
            ['Which signals help decide when to retire the old operation?', 'Usage of the old operation and verified migration of consumers', 'The removal should follow evidence that required clients can use the new contract.', 'The number of new code lines', 'It does not reveal who still calls v1.', 'The date the new code was written', 'Age alone does not prove adoption.'],
            ['Base is 600 and tax is 90. What value should an old consumer observe?', '690', 'The legacy integer is the total.', '600', 'That drops a required component.', '[600, 90]', 'That is a new representation.'],
        ],
        ['Plan a compatible rollout for v2 while old workers still use v1.', 'Keep v1 stable and adapt it to the shared new computation. Expose v2 independently, migrate consumers with contract tests, observe remaining v1 usage, then schedule announced retirement.'],
        ['Which regression cases verify that the adapter preserves v1 behavior?', 'Run existing v1 contract tests against the adapter, including a nonzero tax case and zero values. Independently assert the v2 result exposes both components.'],
    ),
];
