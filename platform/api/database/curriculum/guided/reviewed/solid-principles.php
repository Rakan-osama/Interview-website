<?php

$example = static fn (string $title, string $code, string $expected, string $walkthrough): array =>
    ['title' => $title, 'language' => 'php', 'code' => "<?php\n".$code, 'expected' => $expected, 'walkthrough' => $walkthrough];
$section = static fn (string $title, string $text): array => compact('title', 'text');

return [
    '1-0' => ['teaching' => [
        'references' => [['title' => 'Robert C. Martin on design principles and patterns', 'url' => 'https://wnmurphy.com/assets/pdf/Robert_C._Martin_-_2000_-_Principles_and_Patterns.pdf']],
        'sections' => [
            $section('Keep the decision independent from the provider', 'A checkout service decides what to do when a charge succeeds or fails. The provider knows how to send the charge. Define a narrow payment contract at that boundary so the service can make the same decision with a real provider or a controlled fake.'),
            $section('Inject the dependency and actually use it', 'Dependency injection selects a concrete object outside the service. Dependency inversion concerns the direction of the dependency. A constructor taking an interface gains little if the method ignores it and creates its own provider.'),
        ],
        'examples' => [
            $example('Use a declined response to exercise the checkout branch', <<<'PHP'
interface PaymentPort { public function accepted(int $cents): bool; }
function checkout(PaymentPort $gateway): string
{
    return $gateway->accepted(800) ? 'send receipt' : 'show decline';
}
$declining = new class implements PaymentPort {
    public function accepted(int $cents): bool { return false; }
};
echo checkout($declining);
PHP, 'show decline', 'The application must obey the injected response. No payment network needs to be contacted to exercise this decision.'),
            $example('Record the exact request passed through a storage boundary', <<<'PHP'
interface AuditWriter { public function write(string $event): void; }
function confirmAccess(AuditWriter $audit): void { $audit->write('access-confirmed'); }
$fake = new class implements AuditWriter {
    public array $events = [];
    public function write(string $event): void { $this->events[] = $event; }
};
confirmAccess($fake);
echo implode(', ', $fake->events);
PHP, 'access-confirmed', 'An in-memory implementation proves the intended effect at the interface. A separate integration test verifies the persistent adapter.'),
        ],
    ]],
    '1-1' => ['teaching' => [
        'references' => [['title' => 'Robert C. Martin on single responsibility', 'url' => 'https://blog.cleancoder.com/uncle-bob/2014/05/08/SingleReponsibilityPrinciple.html']],
        'sections' => [
            $section('Find the reasons the code would change', 'Tax rules, email wording and receipt delivery fail and change for different reasons. If a price preview has to import an email client to compute a total, the boundary probably mixes business calculation with an unrelated effect.'),
            $section('Separate cohesive work and keep the workflow explicit', 'A workflow can call several collaborators and still have one responsibility. Putting each line in a separate class does not improve cohesion. Prefer a small calculation that can be reused and a clearly named operation that decides when to send.'),
        ],
        'examples' => [
            $example('Preview a price without producing an email', <<<'PHP'
function estimate(int $units, int $unitPrice): int { return $units * $unitPrice; }
$sent = [];
echo estimate(3, 700), '/', count($sent);
PHP, '2100/0', 'The preview needs a number and has no way to send a message. Test the total independently from delivery.'),
            $example('Send a receipt only after the accepted branch', <<<'PHP'
$messages = [];
function deliverAccepted(int $total, bool $accepted, callable $send): void
{
    if ($accepted) {
        $send("total=$total");
    }
}
$send = function (string $text) use (&$messages): void { $messages[] = $text; };
deliverAccepted(2100, false, $send);
deliverAccepted(2100, true, $send);
echo implode(', ', $messages);
PHP, 'total=2100', 'Check rejection and acceptance separately. A formatting change should not change the formula for the total.'),
        ],
    ]],
    '1-2' => ['teaching' => [
        'references' => [['title' => 'Liskov and Wing on behavioral subtyping', 'url' => 'https://www.cs.cmu.edu/~wing/publications/LiskovWing94.pdf']],
        'sections' => [
            $section('A valid substitute preserves behavior', 'A replacement can have the right type and still violate what callers expect. If save promises a readable record, replacing the store with one that ignores writes breaks those callers even though the method signatures compile.'),
            $section('Run the same contract against every implementation', 'Choose an observable promise such as reading the exact value just saved. Exercise the ordinary case and the edge case through the interface. If an adapter cannot satisfy the promise, expose a narrower interface that reflects what it can actually do.'),
        ],
        'examples' => [
            $example('Expose a dropped write through a shared contract test', <<<'PHP'
interface NoteStore { public function put(string $note): void; public function current(): ?string; }
function keepsWrittenNote(NoteStore $store): bool
{
    $store->put('Ready');
    return $store->current() === 'Ready';
}
$broken = new class implements NoteStore {
    public function put(string $note): void {}
    public function current(): ?string { return null; }
};
echo keepsWrittenNote($broken) ? 'passes' : 'fails';
PHP, 'fails', 'The fake satisfies PHP’s shape checks. The behavioral test detects that it discards a write.'),
            $example('Use a reader contract for a read-only source', <<<'PHP'
interface NoteReader { public function current(): ?string; }
final class StaticNote implements NoteReader
{
    public function current(): ?string { return 'Ready'; }
}
function display(NoteReader $notes): string { return $notes->current() ?? 'No note'; }
echo display(new StaticNote());
PHP, 'Ready', 'A read-only implementation makes no write promise. A caller that needs to save should request a different interface.'),
        ],
    ]],
    '1-4' => ['teaching' => [
        'references' => [['title' => 'Robert C. Martin on the open-closed principle', 'url' => 'https://blog.cleancoder.com/uncle-bob/2014/05/12/TheOpenClosedPrinciple.html']],
        'sections' => [
            $section('Choose one kind of behavior you expect to vary', 'If new pricing rules repeatedly require changing the same checkout flow, make a policy boundary for the rules. Keep the operation that calls the policy stable when adding a policy implementation.'),
            $section('Put policy selection at the composition point', 'Some code must choose the correct implementation. Put the selection in routing, configuration or dependency wiring. Avoid a plugin mechanism until you know which behavior actually varies.'),
        ],
        'examples' => [
            $example('Add a fee policy without editing the quote function', <<<'PHP'
function quote(int $subtotal, callable $fee): int { return $subtotal + $fee($subtotal); }
$free = fn (int $subtotal): int => 0;
$courier = fn (int $subtotal): int => 300;
echo quote(1500, $free), '/', quote(1500, $courier);
PHP, '1500/1800', 'Quote calls the selected fee policy. A new fixed fee can be added without changing the calculation flow.'),
            $example('Preserve existing behavior when adding a new formatter', <<<'PHP'
function receipt(array $rows, callable $format): string { return $format($rows); }
$csv = fn (array $rows): string => implode(',', $rows);
$json = fn (array $rows): string => json_encode($rows, JSON_THROW_ON_ERROR);
echo receipt(['x', 'y'], $csv), ' / ', receipt(['x', 'y'], $json);
PHP, 'x,y / ["x","y"]', 'The output strategy is the extension point. Keep a regression for the CSV result when adding JSON.'),
        ],
    ]],
    '1-5' => ['teaching' => [
        'references' => [['title' => 'Robert C. Martin on design principles and patterns', 'url' => 'https://wnmurphy.com/assets/pdf/Robert_C._Martin_-_2000_-_Principles_and_Patterns.pdf']],
        'sections' => [
            $section('Define interfaces around what callers actually need', 'A page that lists invoices needs to read them. A deletion command needs permission to remove a selected invoice. Making both consumers use one large interface couples their tests and implementations to operations they never call.'),
            $section('Split capabilities where their constraints differ', 'A read-only cache can implement a lookup without pretending it can persist writes. One real adapter can implement several small interfaces. Separate commands and queries when the distinction makes the dependency and its capabilities clearer.'),
        ],
        'examples' => [
            $example('Let a read-only caller depend on lookup alone', <<<'PHP'
interface ProductLookup { public function name(int $id): ?string; }
function productTitle(ProductLookup $products, int $id): string
{
    return $products->name($id) ?? 'Unknown product';
}
$catalog = new class implements ProductLookup {
    public function name(int $id): ?string { return $id === 7 ? 'Camera' : null; }
};
echo productTitle($catalog, 7), '/', productTitle($catalog, 9);
PHP, 'Camera/Unknown product', 'The test fake implements only the lookup the page needs. There is no unused delete or save operation in its contract.'),
            $example('Implement separate capabilities in one adapter', <<<'PHP'
interface Lookup { public function get(string $key): ?string; }
interface Save { public function put(string $key, string $value): void; }
final class MemoryStore implements Lookup, Save
{
    private array $items = [];
    public function get(string $key): ?string { return $this->items[$key] ?? null; }
    public function put(string $key, string $value): void { $this->items[$key] = $value; }
}
$store = new MemoryStore();
$store->put('job', 'ready');
echo $store->get('job');
PHP, 'ready', 'The application can wire the same instance to different callers. Each caller’s type still limits what it can depend on.'),
        ],
    ]],
];
