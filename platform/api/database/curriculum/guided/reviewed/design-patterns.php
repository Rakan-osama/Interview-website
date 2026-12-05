<?php

$example = static fn (string $title, string $code, string $expected, string $walkthrough): array =>
    ['title' => $title, 'language' => 'php', 'code' => "<?php\n".$code, 'expected' => $expected, 'walkthrough' => $walkthrough];
$reference = [['title' => 'Design Patterns by Gamma, Helm, Johnson and Vlissides', 'url' => 'https://www.informit.com/store/design-patterns-elements-of-reusable-object-oriented-9780201633610']];

return [
    'se:patterns-creational:builder' => ['teaching' => [
        'references' => $reference,
        'sections' => [
            ['title' => 'Assemble a complex value in steps', 'text' => 'A builder gathers construction choices before returning a finished object. The builder can be mutable while the returned specification is independent. Use a builder when callers need optional steps, a meaningful order, or validations across several inputs.'],
            ['title' => 'Validate when the specification becomes usable', 'text' => 'The build step is a boundary. Reject missing fields before any feature accepts the result. If construction has one or two obvious arguments, a plain constructor or named factory is usually easier to read.'],
        ],
        'examples' => [
            $example('Build independent snapshots from a reusable builder', <<<'PHP'
final readonly class ExportOptions
{
    public function __construct(public string $format) {}
}
final class ExportBuilder
{
    public string $format = 'csv';
    public function build(): ExportOptions { return new ExportOptions($this->format); }
}
$builder = new ExportBuilder();
$first = $builder->build();
$builder->format = 'json';
echo $first->format, '/', $builder->build()->format;
PHP, 'csv/json', 'The first specification is already complete. Changing the builder affects only later builds.'),
            $example('Reject a missing destination at the build boundary', <<<'PHP'
final class DeliveryPlan
{
    public ?string $destination = null;
    public function build(): array
    {
        if ($this->destination === null) {
            throw new LogicException('destination required');
        }
        return ['destination' => $this->destination];
    }
}
try {
    (new DeliveryPlan())->build();
} catch (LogicException $error) {
    echo $error->getMessage();
}
PHP, 'destination required', 'Optional assembly is fine internally. The caller must never get a finished plan with a missing destination.'),
        ],
    ]],
    'se:patterns-structural:adapter' => ['teaching' => [
        'references' => $reference,
        'sections' => [
            ['title' => 'Translate a boundary your application does not control', 'text' => 'An adapter presents the interface your application expects and translates a different interface underneath. Keep unit conversion, renamed fields and provider-specific outcome handling at this boundary.'],
            ['title' => 'Preserve meaning through the translation', 'text' => 'A matching signature is only the first step. If a provider says pending and your domain says confirmed, returning confirmed changes the business meaning. Test known values, bounds and unknown cases.'],
        ],
        'examples' => [
            $example('Normalize a provider’s minor currency units', <<<'PHP'
interface Quote { public function cents(): int; }
final class FixedQuoteAdapter implements Quote
{
    public function __construct(private array $result) {}
    public function cents(): int { return $this->result['amount_minor']; }
}
echo (new FixedQuoteAdapter(['amount_minor' => 1299]))->cents();
PHP, '1299', 'The application sees its cents() contract. The provider field name stays inside the adapter.'),
            $example('Preserve uncertainty instead of declaring success', <<<'PHP'
function translateOutcome(string $status): string
{
    return match ($status) {
        'CAPTURED' => 'confirmed',
        'DECLINED' => 'rejected',
        default => 'needs-reconciliation',
    };
}
echo translateOutcome('CAPTURED'), '/', translateOutcome('LATER');
PHP, 'confirmed/needs-reconciliation', 'Only an explicitly understood status becomes success. An unknown provider status is retained as uncertainty for follow-up.'),
        ],
    ]],
    'se:patterns-behavioral:strategy' => ['teaching' => [
        'references' => $reference,
        'sections' => [
            ['title' => 'Select a rule without duplicating the workflow', 'text' => 'A strategy is one interchangeable implementation of a shared operation. Put the variable rule behind a callable or interface. The workflow can validate input and handle the result consistently without repeating its own steps for every variation.'],
            ['title' => 'Test the contract and choose the right rule', 'text' => 'Two strategies must agree on what the input and output mean, even when their calculations produce different values. Test the rules independently and exercise the wiring where callers select one for a real use case.'],
        ],
        'examples' => [
            $example('Switch shipping policy for the same shipment', <<<'PHP'
function totalWithShipping(int $subtotal, callable $shipping): int
{
    return $subtotal + $shipping($subtotal);
}
$pickup = fn (int $subtotal): int => 0;
$courier = fn (int $subtotal): int => $subtotal >= 5000 ? 0 : 450;
echo totalWithShipping(3000, $pickup), '/', totalWithShipping(3000, $courier);
PHP, '3000/3450', 'The checkout always adds the selected shipping amount. Only the fee calculation changes.'),
            $example('Check a rule at its exact price threshold', <<<'PHP'
interface ShippingRule { public function fee(int $subtotal): int; }
final class FreeAboveThreshold implements ShippingRule {
    public function fee(int $subtotal): int { return $subtotal >= 5000 ? 0 : 450; }
}
$rule = new FreeAboveThreshold();
echo $rule->fee(4999), '/', $rule->fee(5000);
PHP, '450/0', 'These two tests prove which side of the threshold gets free shipping. Test the rule without invoking unrelated checkout services.'),
        ],
    ]],
];
