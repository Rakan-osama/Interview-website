<?php

$example = static fn (string $title, string $code, string $expected, string $walkthrough): array =>
    ['title' => $title, 'language' => 'php', 'code' => $code, 'expected' => $expected, 'walkthrough' => $walkthrough];

return [
    '0-15' => [
        'teaching' => [
            'sections' => [
                ['title' => 'Define the rule before freezing the state', 'text' => 'Readonly prevents reassigning an initialized property. It does not decide whether that value is acceptable. Reject an invalid quantity or date range in the constructor, then keep the accepted fields stable.'],
                ['title' => 'An object inside a readonly property can still change', 'text' => 'A readonly property can keep the same object identity while code modifies that object. Prefer immutable nested values where callers need an actual snapshot. For dates, use DateTimeImmutable or convert a mutable DateTime before storing it.'],
            ],
            'examples' => [
                $example('Reject an invalid value before storing it', <<<'PHP'
<?php
final class InventoryCount
{
    public readonly int $units;

    public function __construct(int $units)
    {
        if ($units < 0) {
            throw new InvalidArgumentException('negative inventory');
        }
        $this->units = $units;
    }
}
try {
    new InventoryCount(-2);
} catch (InvalidArgumentException $error) {
    echo $error->getMessage();
}
PHP, 'negative inventory', 'The constructor rejects the invalid value. Readonly protects a successfully initialized property afterward.'),
                $example('See how a mutable date can move a readonly deadline', <<<'PHP'
<?php
final class Renewal
{
    public function __construct(public readonly DateTimeInterface $deadline) {}
}
$date = new DateTime('2030-06-01');
$mutableRenewal = new Renewal($date);
$stableRenewal = new Renewal(DateTimeImmutable::createFromMutable($date));
$date->modify('+2 days');
echo $mutableRenewal->deadline->format('d'), '/', $stableRenewal->deadline->format('d');
PHP, '03/01', 'Both properties are readonly, but the first still holds the original mutable object. The second captured an immutable copy.'),
            ],
        ],
    ],
    '2-2' => [
        'teaching' => [
            'sections' => [
                ['title' => 'A signature describes allowed shapes', 'text' => 'A nullable return type says PHP accepts a value of that type or null. It says nothing about which option represents a missing record. Document that meaning and test it through the public interface.'],
                ['title' => 'A replacement keeps the caller’s promises', 'text' => 'When PHP permits a narrower return type or a broader parameter type in an overriding method, the runtime type relationship is still only part of compatibility. Preserve meanings of values, failure behavior and side effects your callers use.'],
            ],
            'examples' => [
                $example('Keep a present zero separate from a missing inventory count', <<<'PHP'
<?php
function remaining(array $counts, string $sku): ?int
{
    return $counts[$sku] ?? null;
}
foreach (['clearance', 'unknown'] as $sku) {
    $count = remaining(['clearance' => 0], $sku);
    echo $count === null ? 'missing ' : "in stock: $count ";
}
PHP, 'in stock: 0 missing', 'Checking for null distinguishes the absent record from an existing record with a valid zero quantity.'),
                $example('Use a covariant return type without promising an extra behavior', <<<'PHP'
<?php
class Document {}
final class TextDocument extends Document {}
interface Parser { public function parse(string $input): Document; }
final class PlainParser implements Parser
{
    public function parse(string $input): TextDocument { return new TextDocument(); }
}
echo get_class((new PlainParser())->parse('hello'));
PHP, 'TextDocument', 'A caller expecting Document can accept TextDocument. Validation and error behavior still need their own contract.'),
            ],
        ],
    ],
];
