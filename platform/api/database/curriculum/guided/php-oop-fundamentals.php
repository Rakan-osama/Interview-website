<?php

$lab = require __DIR__.'/support/design-lab.php';
$classSources = [
    'PHP classes and objects' => 'https://www.php.net/manual/en/language.oop5.basic.php',
    'PHP properties' => 'https://www.php.net/manual/en/language.oop5.properties.php',
];

return [
    'php-oop:instance-state' => $lab(
        'A class defines an object’s fields and operations. Each instance has its own ordinary properties. A static property belongs to the class, so using one for independent shopping carts makes the carts share their item count.',
        'Give each cart initialized state and prove that changing one cart leaves the other alone.',
        ['Create two carts and call add twice on the first one.', 'Read the counts for both objects. An unexpected second count reveals shared state.', 'Move count to a private, initialized instance property and access it through $this.'],
        'The starter prints 2 / 2. The fixed program prints 2 / 0.',
        'A private field controls access. The static modifier determines whether instances share its value.',
        <<<'PHP'
final class Cart
{
    private static int $count = 0;

    public function add(): void
    {
        self::$count++;
    }

    public function count(): int
    {
        return self::$count;
    }
}
$first = new Cart();
$second = new Cart();
$first->add();
$first->add();
echo $first->count(), ' / ', $second->count(), PHP_EOL;
PHP,
        <<<'PHP'
    private static int $count = 0;

    public function add(): void
    {
        self::$count++;
    }

    public function count(): int
    {
        return self::$count;
    }
PHP,
        <<<'PHP'
    private int $count = 0;

    public function add(): void
    {
        $this->count++;
    }

    public function count(): int
    {
        return $this->count;
    }
PHP,
        ['First cart has two items' => '$first->count() === 2', 'Second cart stays empty' => '$second->count() === 0', 'New cart starts empty' => '(new Cart())->count() === 0', 'The cart instances are distinct' => '$first !== $second'],
        $classSources,
        'Two Meter objects should measure separate jobs. Meter declares private static int $samples = 0. Calling tick twice on meter A makes read() on meter B return 2.',
        [
            ['Why is meter B returning a count from meter A?', 'Both access the same static class property.', 'The static modifier shares storage across objects of the class.', 'PHP copied the int by reference when B was constructed.', 'Construction did not copy an instance field.', 'private prevents the runtime from making two instances.', 'Private visibility applies to access, not construction.'],
            ['What change gives each Meter its own state?', 'Use private int $samples = 0 and read it via $this->samples.', 'A property without static is stored per object.', 'Change the property from private static to protected static.', 'Visibility changes but the value is still shared.', 'Use a class constant for samples.', 'The job changes its sample count.'],
            ['What happens if the ordinary int property has no default and read() runs before assignment?', 'PHP throws an Error for an uninitialized typed property.', 'A typed declaration alone does not assign a value.', 'PHP assumes zero because it is the default integer.', 'There is no automatic integer default here.', 'PHP reads null because all uninitialized properties are nullable.', 'The type is int, and the property has not been initialized.'],
            ['What should a caller use if it needs to view the private count?', 'The public read() method.', 'The method makes the read part of the object’s contract.', 'A direct write to the property followed by a read.', 'Private visibility prohibits this from outside.', 'A different object’s constructor parameter.', 'That is not a query of this object.'],
        ],
        ['Repair Meter and explain the difference between class state and object state.', 'Give Meter an initialized private instance field. Increment and read through $this. The class still shares the method definitions, while every object has a separate count.'],
        ['Give a test that would have failed before the Meter fix.', 'Create two meters. Tick the first twice and assert it reads 2 while the second remains 0. Tick the second once and verify the first remains 2.'],
    ),
    'php-oop:method-parameters' => $lab(
        'Method parameters describe what a caller may send. A typed variadic parameter accepts zero or more arguments of the declared type. A method can combine a required parameter, a default value, and variadic data.',
        'Make a report method apply an optional starting total and every supplied amount.',
        ['Try the method with three inputs after the opening total.', 'Follow how PHP gathers the extra inputs into the amounts array.', 'Add the complete list and keep the declared integer return value.'],
        'The starter prints 13 for 10 + 3 + 4. The fixed program prints 17.',
        'Check what happens when the variadic list is empty.',
        <<<'PHP'
final class Total
{
    public function add(int $opening = 0, int ...$amounts): int
    {
        return $opening + ($amounts[0] ?? 0);
    }
}
$total = new Total();
echo $total->add(10, 3, 4), PHP_EOL;
PHP,
        'return $opening + ($amounts[0] ?? 0);',
        'return $opening + array_sum($amounts);',
        ['Multiple amounts' => '$total->add(10, 3, 4) === 17', 'Opening only' => '$total->add(7) === 7', 'Uses default' => '$total->add() === 0', 'Negative adjustment' => '$total->add(10, 5, -2) === 13'],
        [
            'PHP function and method arguments' => 'https://www.php.net/manual/en/functions.arguments.php',
            'PHP type declarations' => 'https://www.php.net/manual/en/language.types.declarations.php',
        ],
        'LedgerMath::add(int $opening = 0, int ...$changes): int is called as add(50, -4, -6). A second method adjust(int &$cents): void receives a local integer variable.',
        [
            ['Which array does PHP pass into the add method body as $changes?', '[-4, -6]', 'Only the arguments after opening are collected by the variadic parameter.', '[50, -4, -6]', '50 binds the first parameter.', '[-4]', 'Variadics accept every remaining argument.'],
            ['What can adjust(int &$cents) change?', 'The caller’s variable passed into the method.', 'The reference parameter aliases that variable.', 'Every variable that currently contains the same integer.', 'Equal scalar values do not imply an alias.', 'Only a copy of cents inside adjust.', 'The reference marker changes ordinary pass-by-value behavior.'],
            ['A call uses add(opening: 50). Why can renaming the parameter break it?', 'The argument name is part of that call’s contract.', 'Named callers bind by name.', 'The function’s integer return type changes automatically.', 'Return type is independent of parameter spelling.', 'Variadic parameters reject calls without a list.', 'The variadic list can be empty.'],
            ['What happens to add(50, []) with strict typing enabled at the call site?', 'PHP raises a TypeError on the array argument.', 'Each variadic argument must satisfy int.', 'PHP flattens an array argument automatically.', 'Unpacking requires explicit compatible syntax.', 'The empty array becomes the default opening value.', 'Opening has already been supplied.'],
        ],
        ['Show how you would test empty, multiple, and named-argument calls.', 'Assert add() equals 0, add(7, 2, 3) equals 12, and add(opening: 9) equals 9. Test invalid argument types separately at a strict call site.'],
        ['When would you choose an int return value over adjust(int &$cents)?', 'Use a return value when callers should explicitly assign the result and the method need not mutate caller-owned data. Test that the original input remains unchanged and the returned total is correct.'],
    ),
    'php-oop:method-overrides' => $lab(
        'An inherited public method can be replaced by a child implementation that obeys PHP’s signature rules. Calling parent::method() lets the child reuse existing behavior. A final method protects a decision that every child must keep.',
        'Extend the base invoice label without losing the identifier formatting inherited from its parent.',
        ['Inspect the base method to find which work it already guarantees.', 'Compare a priority label from the starter with a standard label.', 'Call the parent implementation and add the new priority suffix.'],
        'The starter prints priority and drops the invoice ID. The fixed version prints INV-007 priority.',
        'The prefix and zero padding already belong to the parent.',
        <<<'PHP'
class Invoice
{
    public function label(int $id): string
    {
        return sprintf('INV-%03d', $id);
    }
}
final class PriorityInvoice extends Invoice
{
    #[Override]
    public function label(int $id): string
    {
        return 'priority';
    }
}
$invoice = new PriorityInvoice();
echo $invoice->label(7), PHP_EOL;
PHP,
        "return 'priority';",
        "return parent::label(\$id).' priority';",
        ['Preserves invoice identity' => '$invoice->label(7) === "INV-007 priority"', 'Preserves a wider ID' => '$invoice->label(3140) === "INV-3140 priority"', 'Base has no priority suffix' => '(new Invoice())->label(7) === "INV-007"', 'Child is usable as an Invoice' => '$invoice instanceof Invoice'],
        [
            'PHP inheritance' => 'https://www.php.net/manual/en/language.oop5.inheritance.php',
            'PHP final keyword' => 'https://www.php.net/manual/en/language.oop5.final.php',
        ],
        'Report::format(int $id): string is public. SpecialReport extends Report and replaces format with a public override. Report also declares a final protected method named prefix.',
        [
            ['How should SpecialReport reuse the existing formatting?', 'Call parent::format($id) and append its qualifier.', 'That explicitly invokes the base implementation.', 'Call $this->format($id) inside the override with the same inputs.', 'That reaches the override again and recurses.', 'Change the inherited method to private so the child can call it.', 'A private parent method is unavailable to the child.'],
            ['Can the child replace the protected prefix method?', 'No. Its final declaration forbids overriding.', 'Visibility controls access, while final prevents replacement.', 'Yes, by declaring the new method public.', 'Broader visibility does not bypass final.', 'Yes, because the base class itself is not final.', 'A method can be individually final.'],
            ['Why could protected format(int $id) in SpecialReport fail?', 'It narrows the inherited public method’s visibility.', 'Callers must still be able to use the public contract.', 'All protected methods are forbidden in subclasses.', 'A child can declare protected methods within the relevant visibility rules.', 'The method has an int parameter.', 'The parameter agrees with the original.'],
            ['What does #[Override] detect if the parent format method is removed?', 'The child declaration no longer overrides an inherited method.', 'The attribute makes that mistake an error.', 'The child’s formatted result is too short.', 'The attribute does not inspect output.', 'Every missing implementation of an optional constructor.', 'The attribute applies to this annotated declaration.'],
        ],
        ['Describe when this subtype contributes useful behavior and how it should preserve the base contract.', 'Keep the subtype if it remains usable as a normal report while adding its qualifier. Preserve the input type, public visibility, return type, and report identifier in the result.'],
        ['Give a regression example that proves the subclass extends the base behavior.', 'Call a public consumer that accepts a Report with both report variants. Assert both include the correct zero-padded ID and only the specialized one carries a qualifier.'],
    ),
    'php-oop:object-cloning' => $lab(
        'In PHP, assigning an existing object to another variable keeps both variables pointed at the same object. The clone keyword creates a new outer object. A mutable object stored inside it stays shared until you explicitly copy that child.',
        'Make an independently editable shipping estimate without changing the accepted estimate.',
        ['Clone the estimate, then move the copied route to a different distance.', 'Observe which route field both objects still share.', 'Clone the mutable Route in the outer object’s __clone method.'],
        'The starter prints 35 / 35. The corrected copy leaves the original at 20 and prints 20 / 35.',
        'Two different outer objects can still point to the same child.',
        <<<'PHP'
final class Route
{
    public function __construct(public int $kilometers) {}
}
final class Estimate
{
    public function __construct(public Route $route, public string $currency)
    {
    }
}
$accepted = new Estimate(new Route(20), 'USD');
$draft = clone $accepted;
$draft->route->kilometers = 35;
echo $accepted->route->kilometers, ' / ', $draft->route->kilometers, PHP_EOL;
PHP,
        <<<'PHP'
    public function __construct(public Route $route, public string $currency)
    {
    }
PHP,
        <<<'PHP'
    public function __construct(public Route $route, public string $currency)
    {
    }

    public function __clone(): void
    {
        $this->route = clone $this->route;
    }
PHP,
        ['Outer object is independent' => '$accepted !== $draft', 'Route object is independent' => '$accepted->route !== $draft->route', 'Old estimate stays accepted' => '$accepted->route->kilometers === 20', 'Draft keeps new value and currency' => '$draft->route->kilometers === 35 && $draft->currency === "USD"'],
        [
            'PHP object cloning' => 'https://www.php.net/manual/en/language.oop5.cloning.php',
            'PHP objects and references' => 'https://www.php.net/manual/en/language.oop5.references.php',
        ],
        'DraftInvoice has a currency string and a mutable Address object. The team copies it using clone, then edits the new invoice’s address. The old invoice shows the same new street.',
        [
            ['Which identity relation is true immediately after a shallow clone?', 'The invoices are distinct but they still share the Address.', 'Cloning the outer object copies its property values, including the inner object identifier.', 'The invoices share their outer identity and have distinct Address objects.', 'The clone creates the outer identity first.', 'Every object reachable from the copy automatically gets a new identity.', 'The default clone is shallow.'],
            ['Which change directly enforces independent addresses?', 'Clone Address from the new invoice’s __clone method.', 'The clone hook can replace the nested value with a new object.', 'Make the address property public.', 'Visibility does not change object identity.', 'Set the copy’s currency first.', 'A scalar edit cannot copy the nested object.'],
            ['When can sharing a nested object be safe?', 'When the child value is immutable for the intended lifetime.', 'Neither caller can change the state that they share.', 'Whenever the outer objects have different IDs.', 'Different outer identities do not protect the shared child.', 'When the shared child is used at most once by either caller.', 'A single mutable write is enough to change both views.'],
            ['How does $copy = $invoice differ from clone $invoice?', 'Assignment keeps both variables referring to the same outer object.', 'The assignment copies an object identifier.', 'Assignment deep-copies the address but shares currency.', 'It creates no new invoice or address.', 'Assignment invokes __clone with a different default.', 'Only the clone operation invokes that hook.'],
        ],
        ['Explain the distinct guarantees for the outer invoice, its address, and its currency.', 'Cloning makes the invoices distinct. Their Address references still point to one object until copied explicitly. The currency is a string, so assigning a new currency to the copy leaves the old invoice’s string unchanged.'],
        ['Design an assertion that catches unwanted aliasing after clone.', 'Compare the invoice and address identities and mutate the copied address. The old address must still contain the original street. Also confirm fields intended to be copied retain their values.'],
    ),
];
