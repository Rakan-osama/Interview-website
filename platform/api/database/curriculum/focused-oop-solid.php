<?php

return [
    '1-3' => [
        'title' => 'Encapsulation',
        'definition' => 'Encapsulation gives an object ownership of its state and the rules for changing it. In PHP, private properties limit direct writes and public methods express business operations such as paying or cancelling an order.',
        'sections' => [
            [
                'Protect a business rule',
                'An order starts open. Paying it moves it to paid, and only an open order can be cancelled. Put both transitions on the object that owns the status. Validate before changing the state, so a rejected call leaves the order exactly as it was.',
            ],
            [
                'Choose the public API',
                'Constructors establish required values. Private fields and a method like cancel() give callers a clear way to request a change. A public setter that accepts every status lets callers bypass transition rules. Return immutable values or copies when callers need a snapshot of mutable data.',
            ],
            [
                'Work at the right boundary',
                'A readonly identifier stays fixed after construction. Mutable objects referenced by readonly properties can still change internally. Keep entity rules inside the object, and use a database transaction or atomic write when independent requests can update the same record.',
            ],
        ],
        'examples' => [
            [
                'An order rejects an invalid change',
                <<<'PHP'
                final class Order {
                    private string $status = 'open';
                    public function pay(): void {
                        if ($this->status !== 'open') throw new LogicException('Order is closed');
                        $this->status = 'paid';
                    }
                    public function status(): string { return $this->status; }
                }
                $order = new Order();
                $order->pay();
                try { $order->pay(); } catch (LogicException) { echo 'rejected: '; }
                echo $order->status();
                PHP,
                'rejected: paid',
                'Start from private state. The second call fails its guard and the first payment state remains visible.',
            ],
            [
                'A failed reservation leaves inventory intact',
                <<<'PHP'
                final class Inventory {
                    public function __construct(private int $stock) {
                        if ($stock < 0) throw new InvalidArgumentException();
                    }
                    public function reserve(int $quantity): bool {
                        if ($quantity < 1 || $quantity > $this->stock) return false;
                        $this->stock -= $quantity;
                        return true;
                    }
                    public function available(): int { return $this->stock; }
                }
                $inventory = new Inventory(5);
                echo (int) $inventory->reserve(2), '/', (int) $inventory->reserve(4), '/', $inventory->available();
                PHP,
                '1/0/3',
                'The reservation method owns the guard and mutation. After a request for four fails, three units remain.',
            ],
        ],
        'interview' => [
            'I let the object own its rules for changing state. Public operations validate their inputs and state transitions before mutating private properties. I verify that rejected calls preserve the original state.',
            'What changes when two shoppers reserve at once?',
            'The object rule still describes valid state. Use an atomic database operation to enforce it across requests, and test both competing transactions.',
        ],
        'practice' => [
            'Explain how you would redesign this membership so every caller must follow the renewal rule.',
            'Membership exposes public endsAt. Renewals must add positive days. An expired membership can renew from today. A failed renewal must keep its previous date.',
            [
                'Define a renewal method on the membership and restrict direct writes to endsAt.',
                'Choose the later of today and the existing end date, and validate positive days before mutation.',
                'Test active renewal, expired renewal, and an invalid renewal with an unchanged date.',
            ],
        ],
        'visual' => [
            'Availability check',
            'Reserve or reject',
            'Preserved inventory',
        ],
    ],
    '2-0' => [
        'title' => 'Abstraction',
        'definition' => 'Abstraction exposes the behavior the caller needs while keeping implementation details behind a useful boundary. A PHP interface documents operations and types. The contract also describes outcomes and failure behavior that method signatures cannot express.',
        'sections' => [
            [
                'Start with the caller',
                'Checkout needs an outcome it can use to decide whether to issue a receipt. Design the payment-facing contract around accepted, declined, and unknown outcomes. Keep provider payloads, transport logic, and vendor-specific codes inside the implementation.',
            ],
            [
                'Choose an interface or an abstract class',
                'Use an interface for a caller-facing role that unrelated classes can implement. Use an abstract class when closely related types already share state or a workflow worth maintaining together. A small function can also express an abstraction when the boundary has one simple operation.',
            ],
            [
                'Make behavior explicit',
                'A method returning bool still needs a definition for true and false. An ambiguous timeout deserves its own outcome when the provider may have committed. Test the same contract with a fake and with the concrete adapter, including invalid input and failure cases.',
            ],
        ],
        'examples' => [
            [
                'Checkout consumes a small authorization contract',
                <<<'PHP'
                interface Authorizer { public function authorize(int $minor): string; }
                final class DemoAuthorizer implements Authorizer {
                    public function authorize(int $minor): string { return 'declined'; }
                }
                function receipt(Authorizer $provider): string {
                    return $provider->authorize(700) === 'accepted' ? 'issue' : 'hold';
                }
                echo receipt(new DemoAuthorizer());
                PHP,
                'hold',
                'The checkout function sees a decision. Provider payloads and network behavior stay behind the contract.',
            ],
            [
                'A clock hides the source of time',
                <<<'PHP'
                interface Clock { public function today(): string; }
                final class FixedClock implements Clock {
                    public function today(): string { return '2026-12-08'; }
                }
                function overdue(Clock $clock, string $due): bool { return $due < $clock->today(); }
                echo overdue(new FixedClock(), '2026-12-07') ? 'overdue' : 'current';
                PHP,
                'overdue',
                'The check takes its date from a small role. A fixed date makes the boundary test deterministic.',
            ],
        ],
        'interview' => [
            'I shape the contract around what the caller needs to decide. Then I hide the implementation behind that contract and describe the observable results and failures that callers can rely on.',
            'When should checkout consume an authorizer interface, and when is a concrete class with a clear public method sufficient?',
            'Use it when callers need a shared role across implementations or the boundary needs explicit substitution. A stable single implementation may need only a clear public method.',
        ],
        'practice' => [
            'Propose an abstraction for calculating delivery quotes and describe the behavior callers can expect.',
            'Checkout reads carrier response fields rateCents, statusCode, and requestId. It must show an amount or give a clear unavailable result.',
            [
                'Define a quote operation around checkout inputs and outcomes with explicit currency and precision.',
                'Translate carrier-specific fields inside the implementation and keep diagnostics separate from decisions.',
                'Use contract tests for a normal quote, unsupported delivery, and a temporary service error.',
            ],
        ],
        'visual' => [
            'Checkout caller',
            'Quote contract',
            'Carrier implementation',
        ],
    ],
    'php-oop:method-overrides' => [
        'title' => 'Inheritance',
        'definition' => 'Inheritance lets a PHP subclass extend a parent type and inherit accessible behavior. Use it for a genuine specialization whose objects can satisfy the parent contract in every caller.',
        'sections' => [
            [
                'Trace what a subclass receives',
                'A public method may be called from outside the object, and a protected member is available inside the family. Private parent state stays under the parent’s control. If a subclass defines its own constructor and the parent requires initialization, it must call parent::__construct() explicitly.',
            ],
            [
                'Override at a narrow extension point',
                'Keep shared validation in a final workflow and expose a protected method for the behavior that varies. Keep a compatible signature and preserve the parent’s guarantees about inputs, results, errors, and side effects. A matching signature leaves room for behavioral bugs.',
            ],
            [
                'Evaluate the relationship',
                'A subclass fits when it is a valid kind of the parent and the shared workflow is stable. When shipping fees or formats vary independently, pass in a collaborator. That lets features vary independently and avoids a class per combination.',
            ],
        ],
        'examples' => [
            [
                'One invoice workflow with a customizable label',
                <<<'PHP'
                abstract class Invoice {
                    public function __construct(private int $id) {}
                    final public function label(): string { return $this->prefix() . '-' . $this->id; }
                    abstract protected function prefix(): string;
                }
                final class CreditInvoice extends Invoice {
                    protected function prefix(): string { return 'CR'; }
                }
                echo (new CreditInvoice(37))->label();
                PHP,
                'CR-37',
                'The child specializes the prefix. The parent retains the identity and the formatting rule.',
            ],
            [
                'Independent shipping behavior through a collaborator',
                <<<'PHP'
                final class LocalRate {
                    public function fee(): int { return 20; }
                }
                final class Checkout {
                    public function __construct(private LocalRate $rate) {}
                    public function total(int $subtotal): int { return $subtotal + $this->rate->fee(); }
                }
                echo (new Checkout(new LocalRate()))->total(130);
                PHP,
                '150',
                'The checkout composes a distinct rate object. An interface can be added when the caller needs several interchangeable rate implementations.',
            ],
        ],
        'interview' => [
            'I use inheritance for a substitutable specialization with shared behavior. I keep the parent’s rules in the parent, expose narrow extension points, and use composition for independent variations.',
            'What would you test for an overriding method?',
            'Run a parent-contract test against every subclass. Verify required results, accepted inputs and failure behavior, plus the one behavior that the subclass is allowed to customize.',
        ],
        'practice' => [
            'Review this inheritance choice and propose an extension point or a collaborator.',
            'A report needs JSON and CSV formatting. Reports also need standard or premium export limits. The proposal adds four report subclasses and overrides export() in each.',
            [
                'Identify file format and export limits as independent axes of variation.',
                'Keep the shared export workflow and put varying decisions behind formatter and limit collaborators.',
                'Test both formats under each limit and assert the common export guarantees in every combination.',
            ],
        ],
    ],
    '1-8' => [
        'title' => 'Polymorphism',
        'definition' => 'Polymorphism lets one caller use different implementations through the same operation. PHP dispatches an interface or parent method to the actual object, letting the caller depend on shared behavior.',
        'sections' => [
            [
                'Trace runtime dispatch',
                'A caller sends encode() to an Encoder. A JsonEncoder produces JSON and a CsvEncoder produces CSV. The caller uses the result through the common contract. Choose the concrete object at the entry point, then pass it to the caller.',
            ],
            [
                'Keep results substitutable',
                'A formatter must return the promised output for every input the shared contract accepts. A format-specific exception or an undocumented state change forces caller special cases. Define the behavior explicitly and run contract tests against the implementations.',
            ],
            [
                'Compare with other OOP tools',
                'Abstraction defines the role visible to callers. Inheritance can share implementation and supply one route to specialization. PHP interfaces also support polymorphic code for unrelated classes. A tiny fixed case distinction can be expressed directly until variation earns a shared role.',
            ],
        ],
        'examples' => [
            [
                'Different outputs through one formatting method',
                <<<'PHP'
                interface Formatter { public function render(int $value): string; }
                final class Brackets implements Formatter { public function render(int $value): string { return "[$value]"; } }
                final class Braces implements Formatter { public function render(int $value): string { return '{' . $value . '}'; } }
                foreach ([new Brackets(), new Braces()] as $formatter) echo $formatter->render(7);
                PHP,
                '[7]{7}',
                'Both objects satisfy the same narrow role. The call chooses the implementation based on the actual object.',
            ],
            [
                'An application can use two unrelated senders',
                <<<'PHP'
                interface Notifier { public function send(string $text): string; }
                final class Mail implements Notifier { public function send(string $text): string { return 'mail:' . $text; } }
                final class Sms implements Notifier { public function send(string $text): string { return 'sms:' . $text; } }
                function alertUser(Notifier $notifier): string { return $notifier->send('ready'); }
                echo alertUser(new Mail()), '/', alertUser(new Sms());
                PHP,
                'mail:ready/sms:ready',
                'The workflow stays fixed. Mail and SMS each supply a valid implementation of the same operation.',
            ],
        ],
        'interview' => [
            'I give the caller a stable operation and inject the implementation. The same call can produce different valid behavior, and all implementations must honor the shared contract.',
            'How do you keep the caller free of instanceof checks?',
            'Specify common results and failures at the boundary and choose the implementation at the composition point. Revisit the contract if callers need concrete-type checks for ordinary behavior.',
        ],
        'practice' => [
            'Describe a polymorphic design for this export workflow and show how you would verify it.',
            'Export receives one selected formatter through configuration. Both TSV and JSON must process an empty list and preserve the order of two rows.',
            [
                'Define a shared formatter accepting the agreed row shape and returning a formatted string.',
                'Choose the implementation from configuration before invoking the export workflow.',
                'Verify empty input and row order for both implementations, with assertions on their distinct encodings.',
            ],
        ],
        'visual' => [
            'Same caller',
            'Formatter interface',
            'Selected implementation',
        ],
    ],
    '1-1' => [
        'title' => 'Single Responsibility Principle',
        'definition' => 'The Single Responsibility Principle groups code around one cohesive responsibility and its reasons to change. Identify who requests changes and which decisions usually change together.',
        'sections' => [
            [
                'Find independent changes',
                'Invoice totals change with pricing policy. Templates change with communication requirements. Delivery changes with infrastructure. Keeping these behind separate responsibilities lets a preview use pricing alone and allows each rule to be tested with its own inputs.',
            ],
            [
                'Preserve the workflow',
                'An invoice workflow can coordinate pricing, recording, and notifications while owning one job, such as issuing a confirmed invoice. Move independent policy details behind focused collaborators. Keep sequencing visible and keep small operations together when they change together.',
            ],
            [
                'Check the boundary with examples',
                'Make price preview compute a total without triggering delivery. Verify a confirmed issue sends once, and a failed issue sends zero times. Apply additional boundaries when they remove demonstrated reasons for change.',
            ],
        ],
        'examples' => [
            [
                'Compute the total without delivery dependencies',
                <<<'PHP'
                final class InvoicePrice {
                    public function total(int $units, int $price): int { return $units * $price; }
                }
                echo (new InvoicePrice())->total(3, 600);
                PHP,
                '1800',
                'Pricing needs only quantity and unit price. A preview can reuse this calculation directly.',
            ],
            [
                'A workflow owns the decision to communicate',
                <<<'PHP'
                function notifyIfIssued(bool $issued, callable $send): void {
                    if ($issued) $send('invoice ready');
                }
                $messages = [];
                $send = function (string $message) use (&$messages): void { $messages[] = $message; };
                notifyIfIssued(false, $send);
                notifyIfIssued(true, $send);
                echo implode(',', $messages);
                PHP,
                'invoice ready',
                'Notification sequencing stays explicit. The delivery callable owns the outward effect.',
            ],
        ],
        'interview' => [
            'I identify reasons the code changes and group the related decisions. I keep independent pricing and delivery details separate while letting the invoice workflow coordinate them.',
            'Can a class with five methods satisfy SRP?',
            'Yes. The methods can serve one responsibility and change with the same business actor. The count of methods gives little evidence about cohesion.',
        ],
        'practice' => [
            'Identify the responsibilities in this renewal service and propose a useful split.',
            'renew() computes a loyalty price, creates a renewal record, formats an SMS, and calls the SMS provider. A quote endpoint needs the loyalty price without side effects.',
            [
                'Distinguish pricing policy, renewal orchestration, and message delivery concerns.',
                'Put the calculation behind a reusable operation and keep the renewal persistence and sequencing visible.',
                'Test a quote without persistence or SMS and check that failed renewals send zero messages.',
            ],
        ],
    ],
    '1-4' => [
        'title' => 'Open/Closed Principle',
        'definition' => 'The Open/Closed Principle keeps tested behavior stable while allowing expected variations to be added through a deliberate extension point.',
        'sections' => [
            [
                'Choose the axis that actually varies',
                'A checkout stays responsible for applying a selected discount. Discount policy changes as campaigns are added. Give the caller one small contract for that choice and keep validation or orchestration in the stable workflow.',
            ],
            [
                'Register variation outside the workflow',
                'Construct the implementation at the entry point and pass it into the pricing flow. Adding a policy still requires wiring or registration. The stable part continues to operate through the contract without gaining new case-specific decisions.',
            ],
            [
                'Compare costs and protect existing behavior',
                'Two simple, fixed cases can fit a clear conditional. When adding a policy repeatedly changes several flows or risks existing behavior, introduce an extension point. Keep tests for old policies and add a contract test for the new one.',
            ],
        ],
        'examples' => [
            [
                'Extend pricing with another rule',
                <<<'PHP'
                interface Discount { public function amount(int $subtotal): int; }
                final class Flat implements Discount { public function amount(int $subtotal): int { return min(20, $subtotal); } }
                final class TenPercent implements Discount { public function amount(int $subtotal): int { return intdiv($subtotal, 10); } }
                function price(int $subtotal, Discount $rule): int { return $subtotal - $rule->amount($subtotal); }
                echo price(300, new Flat()), '/', price(300, new TenPercent());
                PHP,
                '280/270',
                'Adding a policy leaves the price operation stable. Each rule can be exercised with the same subtotal.',
            ],
            [
                'Register a new export format at the boundary',
                <<<'PHP'
                function exportRows(array $rows, callable $encode): string { return $encode($rows); }
                $formats = ['csv' => fn (array $rows): string => implode(',', $rows)];
                $formats['lines'] = fn (array $rows): string => implode('|', $rows);
                echo exportRows(['A', 'B'], $formats['lines']);
                PHP,
                'A|B',
                'The selection table gains an entry. The export operation still accepts one encoder.',
            ],
        ],
        'interview' => [
            'I look for a variation that keeps recurring and place it behind a small extension point. Each new variation has its own implementation and tests, and the stable workflow continues to use the same contract.',
            'Where should a new policy implementation be registered so the existing caller can use it without changing its decision logic?',
            'Make it explicit in configuration or the entry point that assembles the application. Keep selection details out of the business operation.',
        ],
        'practice' => [
            'Prepare this pricing flow for a new campaign without changing existing price rules.',
            'A checkout handles standard and partner prices. A new student campaign must apply only to verified accounts. Assume policy selection happens before checkout.',
            [
                'Expose one discount operation with the context needed to check eligibility.',
                'Add and register the student policy at the selection boundary and preserve the existing checkout contract.',
                'Test verified and unverified student accounts and rerun the standard and partner price tests.',
            ],
        ],
    ],
    '1-2' => [
        'title' => 'Liskov Substitution Principle',
        'definition' => 'The Liskov Substitution Principle requires every implementation of a type to be usable wherever callers rely on that type\'s contract. Compatibility includes accepted inputs, promised results, and observable effects.',
        'sections' => [
            [
                'Read the caller contract',
                'A writable repository promises that a successful store can be read according to its documented consistency model. A caching wrapper must preserve that promise. PHP type checks enforce compatible signatures. They cannot prove that a write becomes visible in time.',
            ],
            [
                'Reason about preconditions and postconditions',
                'A subtype must accept the inputs the base contract accepts and preserve the guarantees the caller expects in return. Preserve object invariants and the documented errors. Narrow capabilities by using a different role where an implementation cannot satisfy a promise.',
            ],
            [
                'Test the whole contract',
                'Run the same test suite against all implementations. Cover valid boundaries, documented failures, and effect ordering. If a caller already handles an allowed unknown outcome, an implementation can return it under the same documented conditions.',
            ],
        ],
        'examples' => [
            [
                'A wrapper preserves immediate reads after a write',
                <<<'PHP'
                interface Counter { public function put(int $value): void; public function get(): int; }
                final class MemoryCounter implements Counter {
                    private int $value = 0;
                    public function put(int $value): void { $this->value = $value; }
                    public function get(): int { return $this->value; }
                }
                final class CachedCounter implements Counter {
                    public function __construct(private Counter $inner) {}
                    private ?int $cached = null;
                    public function put(int $value): void { $this->inner->put($value); $this->cached = null; }
                    public function get(): int { return $this->cached ??= $this->inner->get(); }
                }
                $counter = new CachedCounter(new MemoryCounter());
                $counter->get();
                $counter->put(9);
                echo $counter->get();
                PHP,
                '9',
                'The wrapper clears its cached read after the successful write, preserving the original caller promise.',
            ],
            [
                'A read-only role can expose precisely what it supports',
                <<<'PHP'
                interface Reader { public function value(): int; }
                final class Snapshot implements Reader { public function value(): int { return 12; } }
                function display(Reader $reader): string { return 'count=' . $reader->value(); }
                echo display(new Snapshot());
                PHP,
                'count=12',
                'A read-only implementation can safely fill a read-only role. A writable service would need a different contract.',
            ],
        ],
        'interview' => [
            'I compare what callers rely on with what the implementation actually guarantees. I check for stronger preconditions, weaker results, or surprise effects and verify the contract against each implementation.',
            'When does a new exception from an overriding method break the failure contract expected by callers of the parent type?',
            'Check the contract. An allowed failure type can be valid. A surprise exception for a valid input breaks callers that were promised success.',
        ],
        'practice' => [
            'Review the proposed replacement and write one common contract test.',
            'ReportStore::save accepts reports with an empty optional description. The new adapter rejects those reports. Both implementations declare the same PHP signature.',
            [
                'Identify the stronger precondition on valid empty descriptions.',
                'Allow the input or introduce a different contract and update callers that explicitly accept the restriction.',
                'Run the same test against both stores and assert that saving and reading a description-free report succeeds.',
            ],
        ],
    ],
    '1-5' => [
        'title' => 'Interface Segregation Principle',
        'definition' => 'The Interface Segregation Principle gives each kind of caller a contract with the operations it needs. Interfaces follow client roles such as viewing invoices or issuing refunds.',
        'sections' => [
            [
                'Trace operations by client',
                'A reporting page reads invoice totals. A back-office action can issue refunds. A single broad interface makes the report depend on operations it never invokes and forces limited implementations to provide irrelevant methods.',
            ],
            [
                'Split by stable capabilities',
                'Define a read capability for reporting and a separate refund capability for the back office. A full implementation may implement both interfaces. Smaller implementations and tests can satisfy the exact role each caller needs.',
            ],
            [
                'Keep cohesion and security explicit',
                'Group operations that serve the same role. Tiny interfaces for every method can add wiring without gaining clarity. A narrow interface limits what code can call. Authorization still needs to be enforced at the actual operation boundary.',
            ],
        ],
        'examples' => [
            [
                'Report using a read capability',
                <<<'PHP'
                interface InvoiceReader { public function total(): int; }
                interface RefundIssuer { public function refund(int $id): void; }
                final class DailySnapshot implements InvoiceReader { public function total(): int { return 900; } }
                function report(InvoiceReader $store): string { return 'daily=' . $store->total(); }
                echo report(new DailySnapshot());
                PHP,
                'daily=900',
                'The snapshot fulfills the read role without requiring a refund operation.',
            ],
            [
                'One object can fulfill several roles',
                <<<'PHP'
                interface Viewer { public function count(): int; }
                interface Resettable { public function reset(): void; }
                final class Meter implements Viewer, Resettable {
                    public function __construct(private int $count = 4) {}
                    public function count(): int { return $this->count; }
                    public function reset(): void { $this->count = 0; }
                }
                function inspect(Viewer $viewer): int { return $viewer->count(); }
                $meter = new Meter();
                echo inspect($meter);
                $meter->reset();
                echo '/', inspect($meter);
                PHP,
                '4/0',
                'Readers type against Viewer. A maintenance operation that owns a reset can request Resettable.',
            ],
        ],
        'interview' => [
            'I split broad contracts around what kinds of callers actually use. One implementation can fulfill multiple roles, so each client depends on the capabilities it needs.',
            'Would you give every method an interface?',
            'Start with cohesive sets of operations that change together for one client role. Split a role when you see independent clients burdened by unrelated operations.',
        ],
        'practice' => [
            'Propose interfaces for these clients and a small verification test.',
            'A public status page calls incidentStatus(). A maintenance job can also rotateKeys(). A read-only replica currently throws if rotateKeys() is called.',
            [
                'Give the status page a read-only role and a separate key-rotation role to the job.',
                'Have the read-only replica implement only the status contract and allow a full service to implement both.',
                'Verify the status page with a fake that has no rotation method and test authorization and rotation separately.',
            ],
        ],
    ],
    '1-0' => [
        'title' => 'Dependency Inversion Principle',
        'definition' => 'The Dependency Inversion Principle makes application policy depend on a contract shaped by its needs. Infrastructure implements that contract and can be selected where the application is assembled.',
        'sections' => [
            [
                'Identify policy and details',
                'Checkout decides what accepted, declined, and unknown mean for the order. An HTTP client knows how to communicate with a payment provider. The checkout contract should use application outcomes so that vendor request and response types stay in infrastructure.',
            ],
            [
                'Connect dependency direction to injection',
                'Constructor injection supplies an object from the outside. Dependency inversion is visible when the policy’s source code depends on its contract and the infrastructure adapts to it. A Laravel container binding can assemble the concrete adapter in a service provider.',
            ],
            [
                'Choose useful boundaries and test them',
                'Use an application-owned contract where a volatile or external dependency crosses a meaningful boundary. A test fake can verify policy outcomes, and an adapter test verifies provider mapping. Treat simple immutable values and stable internal collaborators according to their actual change risk.',
            ],
        ],
        'examples' => [
            [
                'A failed payment drives checkout behavior',
                <<<'PHP'
                interface ChargePort { public function charge(int $amount): string; }
                final class Checkout {
                    public function __construct(private ChargePort $charge) {}
                    public function place(int $amount): string {
                        return $this->charge->charge($amount) === 'accepted' ? 'placed' : 'needs review';
                    }
                }
                $fake = new class implements ChargePort {
                    public function charge(int $amount): string { return 'declined'; }
                };
                echo (new Checkout($fake))->place(3000);
                PHP,
                'needs review',
                'The fake supplies the real application contract. Checkout can be tested without an HTTP client.',
            ],
            [
                'Record an effect through a policy-facing contract',
                <<<'PHP'
                interface AuditPort { public function record(string $entry): void; }
                function grant(AuditPort $audit): void { $audit->record('access-granted'); }
                $memory = new class implements AuditPort {
                    public array $entries = [];
                    public function record(string $entry): void { $this->entries[] = $entry; }
                };
                grant($memory);
                echo $memory->entries[0];
                PHP,
                'access-granted',
                'Grant owns the decision about which audit entry to record. The adapter owns how the entry is stored.',
            ],
        ],
        'interview' => [
            'I define the dependency contract in terms the application needs and supply infrastructure at the composition point. That keeps business rules independent of vendor types and gives the same policy a useful test seam.',
            'How does a Laravel container binding connect a policy-facing interface to an adapter without moving that choice into the caller?',
            'It connects an application interface to a concrete adapter where the dependencies are assembled. The service still needs to rely on the interface and its behavior.',
        ],
        'practice' => [
            'Explain what must change in this order service to invert the dependency.',
            'A Laravel order service accepts VendorSdk from the container and branches on vendor codes A, D, and T to confirm, decline, or wait.',
            [
                'Define an application charge contract with accepted, declined, and unknown outcomes.',
                'Implement vendor-code translation in an adapter, and bind the contract to it outside the order service.',
                'Test all three order paths using a fake and verify vendor-code translations with adapter tests.',
            ],
        ],
        'visual' => [
            'Application policy',
            'Application contract',
            'Infrastructure adapter',
        ],
    ],
];
