<?php

$lab = require __DIR__.'/support/design-lab.php';
$interfaces = ['PHP interfaces' => 'https://www.php.net/manual/en/language.oop5.interfaces.php'];
$constructors = ['PHP constructors' => 'https://www.php.net/manual/en/language.oop5.decon.php'];
$visibility = ['PHP visibility' => 'https://www.php.net/manual/en/language.oop5.visibility.php'];

return [
    '1-0' => $lab(
        'Checkout needs an answer from a payment gateway. If it constructs the gateway itself, the policy and the provider become hard to change independently.',
        'Use the injected gateway and surface a decline without substituting a success.',
        ['The caller passes a fake that declines payment.', 'checkout ignores it and constructs SandboxGateway, which approves every request.', 'Use the injected interface. Production can supply a real adapter and tests can supply a deterministic one.'],
        'Starter: approved. Fixed: declined.', 'Trace which object actually receives charge().',
        <<<'PHP'
interface Gateway { public function charge(int $cents): bool; }
final class SandboxGateway implements Gateway {
    public function charge(int $cents): bool { return true; }
}
final class DecliningGateway implements Gateway {
    public function charge(int $cents): bool { return false; }
}
function checkout(Gateway $gateway, int $cents): string
{
    return (new SandboxGateway())->charge($cents) ? 'approved' : 'declined';
}
echo checkout(new DecliningGateway(), 500), PHP_EOL;
PHP,
        '(new SandboxGateway())->charge($cents)', '$gateway->charge($cents)',
        ['Injected decline survives' => 'checkout(new DecliningGateway(), 500) === "declined"', 'Injected approval survives' => 'checkout(new SandboxGateway(), 500) === "approved"', 'Second decline is independent' => 'checkout(new DecliningGateway(), 1) === "declined"', 'Approval is unaffected by prior decline' => 'checkout(new SandboxGateway(), 1) === "approved"'],
        $interfaces,
        "function reserve(StockPort \$stock, string \$sku): bool {\n    return (new AlwaysAvailable())->reserve(\$sku);\n}",
        [
            ['Which implementation controls the return value?', 'AlwaysAvailable', 'The function constructs that implementation and ignores the injected port.', 'The caller’s StockPort adapter', 'The parameter is unused.', 'Both adapters', 'Only one reserve call occurs.'],
            ['Where should production select a concrete stock adapter?', 'At composition or application wiring', 'Wiring selects an implementation while the policy consumes the port.', 'Inside every reserve call', 'This keeps the dependency hard-coded.', 'Inside the SKU value', 'The SKU represents data and has no adapter-selection responsibility.'],
            ['What behavior belongs in the port contract?', 'What reservation success or failure means', 'Callers need behavioral guarantees for interchangeable adapters.', 'The SQL schema of each adapter', 'That would leak implementation detail.', 'The adapter’s private method names', 'Private methods are not part of the dependency contract.'],
            ['An injected fake declines, and AlwaysAvailable returns true. What does the shown function return?', 'true', 'It calls the hard-coded adapter.', 'false', 'That is the answer from the unused fake.', 'Both values', 'The function returns a single boolean.'],
        ],
        ['Change the code so test and production wiring can choose different stock adapters.', 'Call $stock->reserve($sku). Choose the real or fake adapter at the caller or container. Preserve the same success and decline contract for both.'],
        ['How would a test catch wiring that ignores the fake?', 'Inject a fake that records the SKU and returns false. Assert the false result and exactly one recorded call with the requested SKU.'],
    ),
    '1-1' => $lab(
        'A function that calculates totals and sends receipts has two reasons to change. Keep calculation independent so a price preview can use it without sending anything.',
        'Keep receipts as an explicit action and let preview compute a total with zero sends.',
        ['quote computes quantity times price.', 'It also executes the mail callback, so preview unexpectedly sends a receipt.', 'Remove delivery from the quote path. The caller can send only when an order is accepted.'],
        'Starter: total 300, sends 1. Fixed: total 300, sends 0.', 'Find the side effect that has no part in calculating a price.',
        <<<'PHP'
function quote(int $quantity, int $price, callable $sendReceipt): int
{
    $total = $quantity * $price;
    $sendReceipt($total);
    return $total;
}
$sends = 0;
$deliver = function (int $total) use (&$sends): void { $sends++; };
$total = quote(3, 100, $deliver);
echo "Total {$total}; sends {$sends}", PHP_EOL;
PHP,
        '    $sendReceipt($total);', '    // Delivery occurs when the caller accepts the order.',
        ['Preview does not send' => '$sends === 0', 'Price calculation unchanged' => '$total === 300', 'Zero quantity produces zero' => 'quote(0, 100, $deliver) === 0', 'Repeated previews still have no delivery' => '$sends === 0'],
        ['PHP function calls and arguments' => 'https://www.php.net/manual/en/functions.arguments.php'],
        '$summary = buildInvoice($lines); // writes invoice.pdf and emails the buyer',
        [
            ['Which concern changes when a different PDF layout is needed?', 'Rendering', 'Formatting can change independently of invoice arithmetic.', 'Tax arithmetic', 'The layout does not determine the tax.', 'The recipient’s identity', 'Changing layout need not change who receives it.'],
            ['What should a dry-run invoice operation call?', 'The calculation and preview rendering paths', 'A dry run can compute and show the invoice without delivery.', 'The production mail operation', 'That has an external effect.', 'A blank invoice stub only', 'The dry run should still calculate real totals.'],
            ['Where should accepted invoice delivery be coordinated?', 'In the application workflow after acceptance', 'The workflow decides when an external effect is permitted.', 'Inside the sum operation', 'Summing amounts should stay independent.', 'Whenever a line is read', 'Reading data would then trigger delivery.'],
            ['What happens if the current buildInvoice is called twice for preview?', 'It can email the buyer twice', 'Each call invokes the documented delivery behavior.', 'Both calls are side-effect-free', 'Delivery is part of the current call.', 'Only the first call calculates a total', 'There is no evidence of caching.'],
        ],
        ['Separate the invoice calculation, rendering, and delivery responsibilities.', 'Return an invoice summary from a calculation function. Render that summary separately. Let the accepted-order workflow persist it and request delivery. Preview can reuse calculation and rendering.'],
        ['Which assertion catches an accidental delivery during preview?', 'Use a delivery spy and assert zero delivery calls while still asserting the expected invoice totals. Separately test that acceptance requests one delivery.'],
    ),
    '1-2' => $lab(
        'Substitution is about behavior. A service promised to store notes must keep that promise even when its implementation has a compatible method signature.',
        'Make the cached repository preserve the same write/read guarantee as its callers expect.',
        ['The caller saves a note and immediately reads it by ID.', 'The cache implements the same interface but discards writes.', 'Store the value under its ID. An adapter that is truly read-only should implement a separate reader contract.'],
        'Starter: missing. Fixed: draft.', 'A declared void return still allows a meaningful state-change guarantee.',
        <<<'PHP'
interface Notes {
    public function save(string $id, string $value): void;
    public function get(string $id): ?string;
}
final class CachedNotes implements Notes {
    private array $notes = [];
    public function save(string $id, string $value): void { }
    public function get(string $id): ?string { return $this->notes[$id] ?? null; }
}
$notes = new CachedNotes();
$notes->save('a', 'draft');
echo $notes->get('a') ?? 'missing', PHP_EOL;
PHP,
        'public function save(string $id, string $value): void { }', 'public function save(string $id, string $value): void { $this->notes[$id] = $value; }',
        ['Saved note can be read' => '$notes->get("a") === "draft"', 'Unknown key is missing' => '$notes->get("missing") === null', 'Repository instances are independent' => '(new CachedNotes())->get("a") === null', 'A read does not consume the note' => '$notes->get("a") === $notes->get("a")'],
        $interfaces,
        "interface CartStore { public function save(Cart \$cart): void; }\nfinal class PreviewStore implements CartStore {\n    public function save(Cart \$cart): void { throw new LogicException('Read only'); }\n}",
        [
            ['What makes PreviewStore an unsafe substitution?', 'It refuses a write that the public contract promises', 'Type compatibility does not establish the write guarantee.', 'The method returns void', 'The contract may express effects without a return value.', 'The class is final', 'Being final does not prevent interface substitution.'],
            ['How should a genuinely read-only adapter be presented to callers?', 'Through a separate read-only contract', 'Callers can then depend on the operations the adapter supports.', 'Through the write contract with a no-op', 'That silently violates successful-save expectations.', 'Through a write contract returning false from void', 'That both changes the type and blurs the guarantee.'],
            ['Which fact should be documented for save?', 'When a saved cart becomes observable', 'Callers need to know the promised persistence or visibility.', 'The concrete storage adapter’s private fields', 'The guarantee should hold independently of private storage.', 'The name of each controller variable', 'Local variable names do not define persistence.'],
            ['What does a caller observe when it uses the shown PreviewStore?', 'LogicException on save', 'The subtype explicitly throws.', 'A persisted cart with no return value', 'The body performs no save.', 'A compile error from the signature', 'The shown signature is compatible.'],
        ],
        ['Repair the design without inventing write support for a preview.', 'Give preview callers a reader or a distinct preview operation. Services that persist carts should depend on CartStore and get an implementation that fulfills its save guarantees.'],
        ['Design a compatibility suite for the real CartStore adapters.', 'Run the same save-and-reload checks for each adapter, including a missing ID and update if promised. Assert observable stored state rather than the absence of an exception alone.'],
    ),
    '1-3' => $lab(
        'An invariant is a rule that must survive every public operation. A bounded stock counter should never become negative, regardless of which caller uses it.',
        'Reject invalid withdrawals and preserve stock after a rejected request.',
        ['Stock begins at 3.', 'The starter subtracts 4 and publishes -1.', 'Validate an operation before modifying private state. Let callers read the amount through an accessor.'],
        'Starter: -1. Fixed: stock stays 3.', 'Check both the lower bound for the request and the amount available.',
        <<<'PHP'
final class Stock
{
    private int $units = 3;
    public function take(int $units): bool
    {
        $this->units -= $units;
        return true;
    }
    public function available(): int { return $this->units; }
}
$stock = new Stock();
$stock->take(4);
echo $stock->available(), PHP_EOL;
PHP,
        '        $this->units -= $units;', "        if (\$units <= 0 || \$units > \$this->units) { return false; }\n        \$this->units -= \$units;",
        ['Failed request leaves stock unchanged' => '$stock->available() === 3', 'Zero withdrawal rejected' => '!(new Stock())->take(0)', 'Negative withdrawal rejected' => '!(new Stock())->take(-1)', 'Exact available amount can be taken' => '(new Stock())->take(3)'],
        $visibility,
        'final class Seats { public int $remaining = 3; }',
        [
            ['What is the defect in exposing remaining as writable?', 'Any caller can assign a value that violates capacity rules', 'There is no authority enforcing the allowable state changes.', 'Public properties cannot be integers', 'Public typed integer properties are valid PHP.', 'The class must be abstract', 'Abstractness does not enforce the state rule.'],
            ['Which API best concentrates the booking rule?', 'A reserve operation that validates and then updates private state', 'All callers pass through the same mutation boundary.', 'A setter that accepts any integer', 'It still admits invalid state.', 'A getter that changes remaining when read', 'Reads would then have surprising effects.'],
            ['Why check available stock before subtraction?', 'Rejected operations should leave the original state intact', 'Validate before committing a state change.', 'Integers cannot be negative in PHP', 'PHP allows negative integers.', 'Subtraction does not mutate fields', 'Assignment does write the result.'],
            ['An unguarded caller sets remaining from 3 to -1. What does the property contain?', '-1', 'The int type accepts negative integers and the public assignment succeeds.', '0', 'There is no automatic clamping.', '3', 'There is no guard in the shown class.'],
        ],
        ['Define the minimum behavior of an operation that reserves seats safely.', 'Require a positive request no greater than remaining. Subtract only after validation and expose a read accessor. Return a rejection that leaves the prior value unchanged.'],
        ['Which cases verify both acceptance and unchanged state on failure?', 'Use capacity 3. Assert an attempt for 4 fails and still leaves 3. Assert reserving exactly 3 succeeds and leaves zero. Reject zero and negative requests.'],
    ),
    '1-4' => $lab(
        'The open–closed principle is useful when a predictable family of rules changes. A stable checkout can apply an injected rule without acquiring a new branch for each promotion.',
        'Allow the caller to supply different discount policies through the same application function.',
        ['The fixture defines a callable policy that halves a subtotal.', 'The starter application function hard-codes a ten-cent reduction.', 'Use the provided rule. Keep common validation in the calling function if every rule needs it.'],
        'Starter: 90. Fixed: 50.', 'Use the callable the application already receives.',
        <<<'PHP'
function orderTotal(int $subtotal, callable $promotion): int
{
    return max(0, $subtotal - 10);
}
$half = static fn (int $amount): int => intdiv($amount, 2);
echo orderTotal(100, $half), PHP_EOL;
PHP,
        'max(0, $subtotal - 10)', 'max(0, $promotion($subtotal))',
        ['Half-price promotion supported' => 'orderTotal(100, $half) === 50', 'No-op promotion supported' => 'orderTotal(75, static fn (int $price): int => $price) === 75', 'Negative result clamped' => 'orderTotal(100, static fn (): int => -1) === 0', 'Zero subtotal handled' => 'orderTotal(0, $half) === 0'],
        ['PHP callable type' => 'https://www.php.net/manual/en/language.types.callable.php'],
        'function shippingFee(Order $order, callable $rate): int { return 500; }',
        [
            ['How can a new regional rate be added without editing this function?', 'Apply the injected rate to the order', 'The variation is delegated to the selected policy.', 'Add a new if for every region', 'That requires repeated edits to a stable caller.', 'Move the constant to another file only', 'The new location still hard-codes a single rule.'],
            ['Where should a fee floor shared by every rate be enforced?', 'At a common application boundary around the chosen rate', 'The invariant is applied consistently across strategies.', 'Only in the newest rate', 'Older rates could violate the same rule.', 'In the user’s order number', 'That field does not define fee policy.'],
            ['When is keeping a small switch reasonable?', 'When the choices are stable and extra extension machinery adds no value', 'The abstraction is useful when a genuine variation point exists.', 'Whenever a new provider is added weekly', 'Frequent editing is a sign a strategy may help.', 'Only when it switches on numeric values', 'The input representation is not the deciding factor.'],
            ['The selected rate returns 900. What does the shown function return?', '500', 'The injected callable is unused.', '900', 'The shown function never invokes it.', '1,400', 'No summation occurs.'],
        ],
        ['Show where to put rate selection and rate application for several carriers.', 'Select a rate in configuration or composition based on the carrier. Inject it into the application function. Apply shared validation and keep carrier-specific rules in the corresponding policy.'],
        ['How can you prove one new carrier does not change the existing application path?', 'Run the same application entry with two old rate fakes and a new rate fake. Assert each result follows its configured rate and retains the shared fee rules.'],
    ),
    '1-5' => $lab(
        'A reporting feature needs to read records. A contract that also requires deleting them gives the caller needless capabilities and forces read-only implementations to invent unsupported behavior.',
        'Report counts from a reader that has no delete operation.',
        ['Snapshot implements Reader only.', 'The starter summary function requires the broader Editor contract, so PHP rejects Snapshot before the function runs.', 'Require Reader. Editor extends that contract, so existing editors can still serve the report.'],
        'Starter: TypeError. Fixed: 2.', 'Type the report against the methods it actually calls.',
        <<<'PHP'
interface Reader { public function records(): array; }
interface Editor extends Reader { public function delete(string $id): void; }
final class Snapshot implements Reader {
    public function __construct(private array $rows) {}
    public function records(): array { return $this->rows; }
}
function summary(Editor $source): int { return count($source->records()); }
function inspect(Reader $input): int|string {
    try { return summary($input); }
    catch (TypeError) { return 'TypeError'; }
}
echo inspect(new Snapshot(['a', 'b'])), PHP_EOL;
PHP,
        'summary(Editor $source)', 'summary(Reader $source)',
        ['Read-only source accepted' => 'inspect(new Snapshot(["a", "b"])) === 2', 'Empty source accepted' => 'inspect(new Snapshot([])) === 0', 'One row counted' => 'inspect(new Snapshot(["a"])) === 1', 'Repeated rows counted as records' => 'inspect(new Snapshot(["a", "a"])) === 2'],
        $interfaces,
        'function downloadReport(UserAdmin $users): array { return $users->listUsers(); }',
        [
            ['Which dependency is sufficient for downloadReport?', 'A reader exposing listUsers', 'The function does not call administration operations.', 'A role editor only', 'It need not supply the list.', 'A deletion-capable repository', 'Deletion is irrelevant to downloading.'],
            ['How can an existing full administrator remain usable?', 'Have the admin contract extend the reader or implement both roles', 'It still meets the narrower requirement.', 'Add write stubs to every reader', 'That forces unsupported capabilities into narrow implementations.', 'Convert listUsers to a global singleton', 'That removes the explicit dependency without fixing its semantics.'],
            ['What risk does a broad type introduce for a reporting fake?', 'The fake must provide unrelated method implementations', 'The required surface grows beyond the scenario it models.', 'PHP forbids fakes for interfaces', 'Tests can implement interfaces.', 'The report cannot return an array', 'Return types are separate from dependency capabilities.'],
            ['PHP receives a reader that does not implement UserAdmin. What happens?', 'TypeError at the call boundary', 'The reader fails the declared argument type.', 'It calls listUsers successfully', 'The current signature rejects the input first.', 'It silently repairs the reader object', 'PHP does not add interfaces at runtime.'],
        ],
        ['Redesign the reporting and administration contracts so read-only code can be tested independently.', 'Define a UserReader with listUsers and a separate administrative role. Make the report depend on UserReader. Use a reader-only fake to test reporting.'],
        ['Which fixture proves the report no longer depends on writes?', 'Pass an object implementing only UserReader and assert its returned rows are rendered correctly. That fixture cannot satisfy the original broad type.'],
    ),
    '1-6' => $lab(
        'Use inheritance when a subtype can honestly be used everywhere its parent can. Compose a pricing rule when pricing varies independently of the object that uses it.',
        'Choose a rate per cart without defining a cart subclass for every rate.',
        ['Cart receives a rate policy.', 'The starter ignores it and applies one default charge.', 'Apply the stored policy to the subtotal. Changing the rate now changes configuration rather than the cart hierarchy.'],
        'Starter: 120. Fixed: 130.', 'Use the rate object already held by Cart.',
        <<<'PHP'
interface Rate { public function fee(int $subtotal): int; }
final class ExpressRate implements Rate {
    public function fee(int $subtotal): int { return 30; }
}
final class PickupRate implements Rate {
    public function fee(int $subtotal): int { return 0; }
}
final class Cart
{
    public function __construct(private Rate $rate) {}
    public function total(int $subtotal): int { return $subtotal + 20; }
}
echo (new Cart(new ExpressRate()))->total(100), PHP_EOL;
PHP,
        '$subtotal + 20', '$subtotal + $this->rate->fee($subtotal)',
        ['Express fee applied' => '(new Cart(new ExpressRate()))->total(100) === 130', 'Pickup fee applied' => '(new Cart(new PickupRate()))->total(100) === 100', 'Zero subtotal retains express charge' => '(new Cart(new ExpressRate()))->total(0) === 30', 'Pickup stays independent' => '(new Cart(new PickupRate()))->total(0) === 0'],
        $interfaces,
        'class MemberEmailReceipt extends MemberReceipt { /* email delivery */ } // next: MemberPdfReceipt, GuestPdfReceipt',
        [
            ['What independently changing dimensions are visible?', 'Membership and receipt delivery', 'Any member tier could pair with a delivery method.', 'Only the receipt’s ID', 'The example varies behavior across two dimensions.', 'Only PHP class visibility', 'Visibility does not explain the subclass combinations.'],
            ['Where can an email delivery component sit?', 'As a dependency of the receipt workflow', 'A caller can pair independently chosen policies.', 'As a parent of every member type', 'A member is not a kind of delivery method.', 'Inside an integer field', 'A scalar cannot implement the desired delivery contract by itself.'],
            ['When can inheritance still be appropriate?', 'When the subtype honors the parent’s supported behavior and invariants', 'Then callers can substitute it safely.', 'Whenever two classes share a few lines', 'Shared code alone does not prove substitutability.', 'Whenever a rule varies by country', 'Independent variations can usually be represented as policies.'],
            ['Two membership tiers combine with three delivery methods. How many combinations can composition represent?', 'Six combinations from independently chosen policies', 'Any of the two membership policies can use any of the three delivery methods.', 'Five combinations', 'Adding the option counts does not enumerate their pairings.', 'Two combinations', 'Delivery choices add a second dimension.'],
        ],
        ['Restructure the receipt example around independent choices.', 'Use a membership pricing policy and a delivery port. The arrival or checkout workflow chooses one instance of each and passes them to a receipt service.'],
        ['Which integration cases demonstrate independent variation?', 'Keep the membership fixed and compare email versus PDF delivery. Keep delivery fixed and compare two tiers. Assert correct receipt totals and that only the chosen delivery component runs.'],
    ),
    '1-7' => $lab(
        'Time is an input to an expiry calculation. Reading the system clock inside the operation hides that input, so a boundary test can change result as the real clock moves.',
        'Use the caller’s clock and define expiry as now greater than or equal to the deadline.',
        ['The caller supplies a deterministic clock at 100.', 'Expiry compares the deadline to the machine clock instead, potentially rejecting the value early.', 'Read time through the supplied function. Now each boundary case can run without waiting.'],
        'Starter uses real time. Fixed: active at 100 with deadline 101.', 'Use $clock() where the function reads time.',
        <<<'PHP'
function expired(int $deadline, callable $clock): bool
{
    return time() >= $deadline;
}
$at100 = static fn (): int => 100;
echo expired(101, $at100) ? 'expired' : 'active', PHP_EOL;
PHP,
        'time() >= $deadline', '$clock() >= $deadline',
        ['Before deadline remains active' => '!expired(101, $at100)', 'At deadline expires' => 'expired(100, $at100)', 'After deadline expires' => 'expired(99, $at100)', 'Different clock can advance time' => 'expired(101, static fn (): int => 101)'],
        ['PHP time returns current timestamp' => 'https://www.php.net/manual/en/function.time.php'],
        'function canCancel(int $cutoff): bool { return time() < $cutoff; }',
        [
            ['What hidden input makes a cutoff test unreliable?', 'The current machine time', 'The same explicit arguments can lead to different results.', 'The cutoff integer', 'It is already an explicit input.', 'The return type', 'It constrains the value rather than supplying time.'],
            ['Which change keeps cutoff tests independent of the wall clock?', 'Pass a controlled clock or an explicit timestamp', 'The test determines exactly what now means.', 'Sleep until the expected second', 'Scheduling jitter can still cause nondeterminism.', 'Assert only that the return type is boolean', 'That does not check the expiry rule.'],
            ['When can a static helper still be easy to test?', 'When its result depends only on explicitly supplied values', 'A pure comparison works without hidden time or global state.', 'When it reads the clock from another static class', 'The nondeterministic dependency remains.', 'When it is protected instead of public', 'Visibility does not change its input.'],
            ['With now 200 and cutoff 200, what does the shown predicate return?', 'false', 'The comparison is strictly less than.', 'true', 'Equality does not satisfy the comparison.', 'A timeout exception', 'The predicate defines no such error.'],
        ],
        ['Refactor canCancel to expose its time dependency.', 'Pass now as an integer for the pure predicate, or accept a Clock and have the boundary supply a production clock. Preserve strict less-than semantics.'],
        ['Give the three deterministic cutoff assertions.', 'With cutoff 200, assert true for now 199 and false for 200 and 201. Use a controlled clock or numeric timestamp rather than waiting.'],
    ),
    '1-8' => $lab(
        'Runtime polymorphism means the same call invokes whichever implementation was passed in. A caller can use that behavior without asking which concrete class it received.',
        'Format every row using the supplied formatter and preserve each formatter’s output.',
        ['The caller passes UpperFormatter for the same input.', 'The starter bypasses that behavior and returns the text unchanged.', 'Call the interface method. The actual object determines how that row is formatted.'],
        'Starter: draft. Fixed: DRAFT.', 'Call format on the passed interface before returning.',
        <<<'PHP'
interface Formatter { public function format(string $text): string; }
final class UpperFormatter implements Formatter {
    public function format(string $text): string { return strtoupper($text); }
}
final class TagFormatter implements Formatter {
    public function format(string $text): string { return '['.$text.']'; }
}
function renderRow(Formatter $formatter, string $value): string { return $value; }
echo renderRow(new UpperFormatter(), 'draft'), PHP_EOL;
PHP,
        '{ return $value; }', '{ return $formatter->format($value); }',
        ['Upper formatter dispatched' => 'renderRow(new UpperFormatter(), "draft") === "DRAFT"', 'Tag formatter dispatched' => 'renderRow(new TagFormatter(), "draft") === "[draft]"', 'Empty tag output' => 'renderRow(new TagFormatter(), "") === "[]"', 'Empty upper output' => 'renderRow(new UpperFormatter(), "") === ""'],
        $interfaces,
        'function serializeRow(Writer $writer, array $row): string { return $writer->encode($row); }',
        [
            ['What determines which encode body runs?', 'The runtime implementation of $writer', 'The interface permits the call and the actual object supplies the method.', 'The alphabetical order of class names', 'Dispatch depends on the object, not class-name ordering.', 'The name of the $row variable', 'The variable name does not select an implementation.'],
            ['How should a third writer be introduced?', 'Implement Writer and inject it into the caller', 'The existing call path can use any conforming writer.', 'Branch on concrete writer classes in serializeRow', 'That couples the caller to each variant.', 'Change every existing writer to the new format', 'That breaks existing behavior.'],
            ['What must all writers agree on?', 'The method signature and promised output/error semantics', 'Interchangeability involves observable behavior as well as types.', 'The same private buffering strategy', 'Internal implementation can vary.', 'The same exact output string for every format', 'Different formats can intentionally produce different representations.'],
            ['JsonWriter returns {"x":1} for the row. What does serializeRow return with this writer?', '{"x":1}', 'The caller returns the selected implementation’s result.', 'A CSV line', 'A different adapter would be needed.', 'The original array', 'The method returns the encoded string.'],
        ],
        ['Replace an instanceof chain selecting JSON or CSV with a polymorphic design.', 'Implement Writer with JSON and CSV variants, choose one at composition, and have the shared caller call encode exactly once. Keep transport-specific configuration inside each writer.'],
        ['How would one test show the same caller dispatches to two implementations?', 'Pass two fakes that return distinguishable encoded strings. Assert each result and record that both fakes receive the same input through the same entry point.'],
    ),
    '1-9' => $lab(
        'A child constructor replaces the inherited constructor unless it calls it explicitly. Forgetting that call can leave inherited fields uninitialized and skip validation.',
        'Initialize and validate every named record when a tagged subtype is constructed.',
        ['Tagged adds a tag and declares its own constructor.', 'The base constructor never runs, so reading the inherited typed field raises Error.', 'Call parent::__construct with the original ID. That initializes the field and rejects invalid IDs before the object can be used.'],
        'Starter: uninitialized. Fixed: note-1.', 'Trace what initializes the base property.',
        <<<'PHP'
class Record
{
    protected string $id;
    public function __construct(string $id)
    {
        if ($id === '') { throw new InvalidArgumentException('Empty ID'); }
        $this->id = $id;
    }
    public function id(): string { return $this->id; }
}
final class Tagged extends Record
{
    public function __construct(string $id, public readonly string $tag) {}
}
function readId(Record $record): string {
    try { return $record->id(); } catch (Error) { return 'uninitialized'; }
}
function rejectsEmpty(): bool {
    try { new Tagged('', 'news'); } catch (InvalidArgumentException) { return true; }
    return false;
}
echo readId(new Tagged('note-1', 'news')), PHP_EOL;
PHP,
        'public readonly string $tag) {}', 'public readonly string $tag) { parent::__construct($id); }',
        ['Base field initialized' => 'readId(new Tagged("note-1", "news")) === "note-1"', 'Another ID retained' => 'readId(new Tagged("note-2", "news")) === "note-2"', 'Child field preserved' => '(new Tagged("note-1", "news"))->tag === "news"', 'Invalid ID rejected at construction' => 'rejectsEmpty()'],
        $constructors,
        'class PaidInvoice extends Invoice { public function __construct(public string $providerId) {} } // Invoice::__construct initializes its number',
        [
            ['Which initialization is skipped?', 'Invoice’s constructor', 'The child declares its own constructor and does not invoke the parent.', 'The promoted providerId field', 'PHP initializes the child promotion during construction.', 'The loading of the class name', 'The class is usable enough to call its constructor.'],
            ['Where should required parent validation occur?', 'In the parent constructor or a single construction boundary it controls', 'Each subtype can then reuse the same state guarantees.', 'In the first getter call only', 'That permits constructing an invalid invoice.', 'Only in one controller', 'Other callers could bypass that controller.'],
            ['What must the child signature provide if the parent requires a number?', 'The information needed to initialize the parent number', 'The child must obtain and forward the required value.', 'Only the provider ID', 'The provider ID may not satisfy the distinct invoice number contract.', 'No values if the field is protected', 'Visibility does not initialize the field.'],
            ['What happens when a getter reads the inherited uninitialized typed number?', 'PHP raises Error', 'A typed property without an assigned value cannot be read.', 'PHP silently returns zero', 'There is no default assignment.', 'The getter invokes the parent constructor', 'A read does not trigger object construction.'],
        ],
        ['Change PaidInvoice so it is valid when construction returns.', 'Accept the invoice number and provider ID. Call parent::__construct with the number and validate any provider-specific requirements in the child.'],
        ['Which tests catch the missing constructor call without inspecting implementation?', 'Construct a valid paid invoice and read its number and provider ID. Assert that a malformed number is rejected during construction.'],
    ),
];
