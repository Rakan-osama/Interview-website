<?php

return [
    'se:patterns-creational:factory-method' => [
        'title' => 'Factory Method',
        'definition' => 'Factory Method lets a subclass choose which product a shared workflow creates. The workflow consumes the product through a common contract and keeps its own steps stable.',
        'sections' => [
            [
                'Trace creator and product',
                'The base exporter owns the export sequence and calls a protected encoder factory method. A JSON exporter supplies a JSON encoder. The workflow uses the encoder’s common operation and keeps creation details at the extension point.',
            ],
            [
                'Choose a creation technique',
                'A simple factory resolves a small set of configured choices in a function or map. GoF Factory Method fits a creator hierarchy with a useful shared workflow. Abstract Factory coordinates a family of compatible products, such as a writer and parser using the same format.',
            ],
            [
                'Control the coupling',
                'Prefer an injected factory or a small function when only selection varies. If a creator hierarchy earns its place, test the common workflow and verify each new subclass returns a product that honors the contract.',
            ],
        ],
        'examples' => [
            [
                'Exporters choose an encoder',
                <<<'PHP'
                interface Encoder { public function encode(string $line): string; }
                abstract class Exporter {
                    final public function export(string $line): string { return $this->encoder()->encode(trim($line)); }
                    abstract protected function encoder(): Encoder;
                }
                final class JsonExporter extends Exporter {
                    protected function encoder(): Encoder {
                        return new class implements Encoder {
                            public function encode(string $line): string { return json_encode($line, JSON_THROW_ON_ERROR); }
                        };
                    }
                }
                echo (new JsonExporter())->export('  ready  ');
                PHP,
                '"ready"',
                'The base creator trims the input and its factory method supplies the encoder through the product interface.',
            ],
            [
                'A small factory is enough for configured choices',
                <<<'PHP'
                function makeWriter(string $format): Closure {
                    return match ($format) {
                        'upper' => fn(string $line) => strtoupper($line),
                        'lower' => fn(string $line) => strtolower($line),
                        default => throw new InvalidArgumentException('Unknown format'),
                    };
                }
                echo makeWriter('upper')('ready');
                PHP,
                'READY',
                'The selection is centralized in a function. A hierarchy would add structure here without a shared creator workflow.',
            ],
        ],
        'interview' => [
            'I use Factory Method when a shared workflow needs a product whose concrete class depends on the creator subtype. The creator constructs the product at a narrow extension point.',
            'How does a simple factory choose a product, and where does Factory Method put that decision?',
            'A simple factory selects a product in a function or object. Factory Method delegates product construction to a creator’s overridable method.',
        ],
        'practice' => [
            'Explain which creation technique fits this service and how you would test it.',
            'Two exporters validate, normalize and attach the same metadata. Each export format needs its own writer. A second feature simply maps a format string to a thumbnail encoder.',
            [
                'Keep the shared exporter workflow in one place and let each creator supply its writer contract.',
                'Use a simple selector for the independent thumbnail mapping.',
                'Verify common normalization and metadata for each writer and an explicit failure for unsupported selector input.',
            ],
        ],
    ],
    'se:patterns-creational:builder' => [
        'title' => 'Builder',
        'definition' => 'Builder collects construction options in steps and produces a valid product at build time. It fits objects with several optional inputs or rules involving combinations of options.',
        'sections' => [
            [
                'Separate preparation from the result',
                'Collect report columns and filters through named methods, and validate them together when building the specification. Publish the completed specification as an immutable snapshot so further builder calls cannot change a report already queued.',
            ],
            [
                'Choose how to validate',
                'Validate simple invalid values early, and check whole-object invariants in build. Treat the builder’s own lifecycle explicitly: either create one per request or reset all mutable state before reuse.',
            ],
            [
                'Compare to simpler construction',
                'A constructor with named arguments often reads well for a small number of options. Builder becomes useful when clients share preset sequences, configure independent options progressively, or need a clear boundary before a product can be used.',
            ],
        ],
        'examples' => [
            [
                'Build a validated export specification',
                <<<'PHP'
                final readonly class ExportSpec {
                    public function __construct(public array $columns) {
                        if ($columns === []) throw new InvalidArgumentException('Choose columns');
                    }
                }
                final class ExportBuilder {
                    private array $columns = [];
                    public function column(string $name): self { $this->columns[] = $name; return $this; }
                    public function build(): ExportSpec { return new ExportSpec($this->columns); }
                }
                echo implode(',', (new ExportBuilder())->column('id')->column('total')->build()->columns);
                PHP,
                'id,total',
                'Named construction steps lead to one snapshot. The product constructor still enforces its invariant.',
            ],
            [
                'Two builds produce different snapshots',
                <<<'PHP'
                final class FilterBuilder {
                    private array $filters = [];
                    public function add(string $filter): self { $this->filters[] = $filter; return $this; }
                    public function build(): array { return $this->filters; }
                }
                $builder = (new FilterBuilder())->add('paid');
                $first = $builder->build();
                $second = $builder->add('recent')->build();
                echo implode(',', $first), '/', implode(',', $second);
                PHP,
                'paid/paid,recent',
                'The first product is a snapshot of the scalar filter values. It stays unchanged after building a second specification.',
            ],
        ],
        'interview' => [
            'I put optional construction steps on a builder and enforce whole-object rules when it creates an immutable product.',
            'What if options take only two parameters?',
            'Use named arguments or a small validated value object if that makes the construction clear. Reserve a builder for useful construction complexity.',
        ],
        'practice' => [
            'Design a builder contract and checks for this report.',
            'CSV export has optional date filter, timezone and selected columns. At least one column is required. The caller can request a second report with additional columns.',
            [
                'Let named methods collect options and validate all required input before returning the export specification.',
                'Return a snapshot and make reuse behavior explicit.',
                'Test missing columns and confirm that adding a column for the second report leaves the first report\'s columns unchanged.',
            ],
        ],
    ],
    'se:patterns-structural:adapter' => [
        'title' => 'Adapter',
        'definition' => 'Adapter makes an existing collaborator satisfy the contract its caller already expects. It translates operations, data representation, and failure semantics at the integration boundary.',
        'sections' => [
            [
                'Draw the boundary',
                'The application requests a quote in minor currency units. The carrier SDK replies with a provider-specific record. Treat the quote port as the target, the SDK as the adaptee, and the translator as the adapter.',
            ],
            [
                'Map units and outcomes explicitly',
                'Translate fixed decimal strings without losing precision. Map meaningful provider states to the application’s outcomes and specify how missing or unknown codes behave. A conversion failure deserves a visible, testable result.',
            ],
            [
                'Verify both sides',
                'Use a fake carrier to test exact mappings at boundary values and unexpected responses. Verify the real provider contract in integration where possible. Keep retries and other policies in a layer whose responsibilities warrant them.',
            ],
        ],
        'examples' => [
            [
                'Translate a vendor quote to minor units',
                <<<'PHP'
                interface Quotes { public function amountMinor(): int; }
                final class Carrier {
                    public function quote(): array { return ['whole' => 12, 'fraction' => 50]; }
                }
                final class CarrierAdapter implements Quotes {
                    public function __construct(private Carrier $carrier) {}
                    public function amountMinor(): int {
                        $quote = $this->carrier->quote();
                        return 100 * $quote['whole'] + $quote['fraction'];
                    }
                }
                echo (new CarrierAdapter(new Carrier()))->amountMinor();
                PHP,
                '1250',
                'The adapter translates the vendor shape and units into the application contract.',
            ],
            [
                'Make unknown statuses visible',
                <<<'PHP'
                function toShipmentStatus(string $carrierStatus): string {
                    return match ($carrierStatus) {
                        'OK' => 'accepted',
                        'REJECT' => 'declined',
                        default => 'unknown',
                    };
                }
                echo toShipmentStatus('WAIT'), '/', toShipmentStatus('OK');
                PHP,
                'unknown/accepted',
                'This mapping can sit inside an adapter. A new code stays distinguishable from accepted, so callers can follow a safe policy.',
            ],
        ],
        'interview' => [
            'I wrap the incompatible collaborator with an adapter that implements the caller\'s target contract. It translates shapes, units, and errors in one place.',
            'How would you tell Adapter apart from Decorator?',
            'Adapter translates between contracts. Decorator keeps the caller contract and adds behavior around the wrapped implementation.',
        ],
        'practice' => [
            'Review the integration contract and specify how the adapter should handle the sample responses.',
            'Carrier A reports [\'currency\'=>\'EGP\',\'amount\'=>\'45.20\'] or [\'error\'=>\'unsupported_zone\']; checkout expects amountMinor or a quote-unavailable outcome.',
            [
                'Keep the existing checkout contract and translate the carrier response in the adapter.',
                'Convert the exact decimal to 4520 minor units and map unsupported_zone to the agreed unavailable result.',
                'Verify exact precision, unsupported delivery, and explicit handling when the payload is malformed.',
            ],
        ],
        'visual' => [
            'Checkout quote port',
            'Carrier adapter',
            'Vendor API',
        ],
    ],
    'se:patterns-structural:decorator' => [
        'title' => 'Decorator',
        'definition' => 'Decorator wraps an object through the same caller-facing interface to add behavior before or after delegation. The underlying implementation still provides the core operation.',
        'sections' => [
            [
                'Keep the same contract',
                'A logging sender implements the same Sender contract as the real sender. It delegates the send once, records evidence, and returns the same result or propagates the same error policy.',
            ],
            [
                'Reason about wrapper order',
                'A cache outside logging records cache misses only when the logger is inside that cache. A logger around the cache sees hits and misses. Specify the intended observations and effects before composing wrappers.',
            ],
            [
                'Protect behavior at failure boundaries',
                'Logging, retries, and caching each have their own costs. Decide whether an auxiliary failure can interrupt the original operation. Retry a mutation only when the delegated effect supports safe repetition.',
            ],
        ],
        'examples' => [
            [
                'Record the result and preserve it',
                <<<'PHP'
                interface Sender { public function send(string $body): string; }
                final class BasicSender implements Sender { public function send(string $body): string { return 'sent:' . $body; } }
                final class RecordingSender implements Sender {
                    public array $log = [];
                    public function __construct(private Sender $inner) {}
                    public function send(string $body): string {
                        $result = $this->inner->send($body);
                        $this->log[] = $result;
                        return $result;
                    }
                }
                $sender = new RecordingSender(new BasicSender());
                echo $sender->send('ready'), '/', count($sender->log);
                PHP,
                'sent:ready/1',
                'The decorator preserves the sender\'s return and records one completed call.',
            ],
            [
                'Wrapper order changes observed events',
                <<<'PHP'
                function around(string $label, callable $operation): Closure {
                    return function () use ($label, $operation): string { return $label . '(' . $operation() . ')'; };
                }
                echo around('audit', around('cache', fn () => 'load'))();
                PHP,
                'audit(cache(load))',
                'This callable example traces outer and inner wrapper order. Actual decorators should preserve the underlying operation\'s public behavior.',
            ],
        ],
        'interview' => [
            'I use a decorator to add a responsibility around an implementation while keeping its interface. I verify that delegation and return behavior still meet the original contract.',
            'How would changing the order of caching and metrics decorators change the requests counted by each layer?',
            'Instrumentation outside a cache counts all calls. Instrumentation inside it sees only requests that reach the wrapped service.',
        ],
        'practice' => [
            'Design a metrics decorator for this interface and explain its failure policy.',
            'FileStore::read returns the content or throws NotFound. The decorator must count every attempt and report durations, even when a read fails.',
            [
                'Implement FileStore, call the wrapped read once, and preserve results and NotFound.',
                'Record timing even on failure and define how failure in metrics recording is handled.',
                'Test successful and missing reads, exact delegation counts, and the intended result when the metrics sink is unavailable.',
            ],
        ],
    ],
    'se:patterns-structural:facade' => [
        'title' => 'Facade',
        'definition' => 'Facade gives callers one concise entry point to a subsystem that coordinates several smaller operations behind it.',
        'sections' => [
            [
                'Identify the common workflow',
                'A publishing facade validates a draft, saves the accepted document, and arranges publication. Callers request publishing without knowing the coordination details. Specialists can still use the underlying parts for separate legitimate work.',
            ],
            [
                'Define the workflow contract',
                'State what the entry point returns and what happens if validation or persistence fails. Keep coordination in the facade and domain rules with the components that own them. Persist consistent state before sending effects that depend on it.',
            ],
            [
                'Keep the facade cohesive',
                'A facade can organize one workflow without absorbing every action of several subsystems. In Laravel, a class named Facade is a framework mechanism for resolving services. Check the actual workflow responsibilities when describing a GoF facade.',
            ],
        ],
        'examples' => [
            [
                'Publish through a single entry point',
                <<<'PHP'
                final class Publishing {
                    public function publish(string $draft): string {
                        $clean = $this->validate($draft);
                        return $this->store($clean);
                    }
                    private function validate(string $draft): string {
                        if (trim($draft) === '') throw new InvalidArgumentException('Draft is empty');
                        return trim($draft);
                    }
                    private function store(string $draft): string { return 'stored:' . $draft; }
                }
                echo (new Publishing())->publish(' release ');
                PHP,
                'stored:release',
                'The public entry point hides the validation and persistence sequence from its caller.',
            ],
            [
                'Reject before a side effect',
                <<<'PHP'
                final class InvoicePublishing {
                    public function __construct(private Closure $save) {}
                    public function issue(int $total): string {
                        if ($total < 1) return 'rejected';
                        return ($this->save)($total);
                    }
                }
                $count = 0;
                $publisher = new InvoicePublishing(function (int $total) use (&$count): string { $count++; return "saved:$total"; });
                echo $publisher->issue(0), '/', $count;
                PHP,
                'rejected/0',
                'A rejected command gives a stable result and prevents persistence from being invoked.',
            ],
        ],
        'interview' => [
            'I give callers a stable entry point for common subsystem workflows. I keep individual business rules in their owners and establish a clear failure boundary for the facade.',
            'How would you choose between a Facade that simplifies a subsystem and an Adapter that matches an existing client contract?',
            'The facade offers a simpler entry point to a workflow. The adapter fits one incompatible collaborator into a contract the caller already needs.',
        ],
        'practice' => [
            'Define the facade operations and failure outcomes for this subsystem.',
            'Publishing an export validates a request, creates metadata, stores a file and returns a download handle. Invalid configuration must leave no metadata or file.',
            [
                'Expose one publishExport operation with explicit accepted and invalid results.',
                'Validate before writes and define cleanup or compensation if a later storage step fails.',
                'Test invalid configuration, successful publication, and a file-store failure after metadata creation.',
            ],
        ],
    ],
    'se:patterns-structural:proxy' => [
        'title' => 'Proxy',
        'definition' => 'Proxy stands in for another object through the same contract and controls access to it. Typical purposes include lazy initialization, access checks, or representing a remote object locally.',
        'sections' => [
            [
                'Know what is being controlled',
                'A lazy report proxy delays construction of a storage client until first use. The proxy receives calls through the ReportSource contract and delegates to the initialized source. Choose ownership for the underlying connection before making it reusable.',
            ],
            [
                'Keep failure semantics honest',
                'A remote proxy makes calling syntax familiar. Callers still need to understand latency, timeouts and uncertainty. A protection proxy checks access before the delegated operation and computes its scope from trusted context.',
            ],
            [
                'Distinguish intent from shape',
                'Proxy and Decorator can both implement the wrapped interface. Describe which responsibility leads the design. Proxy governs access or loading, while a decorator adds an effect around execution.',
            ],
        ],
        'examples' => [
            [
                'Construct a costly resource lazily',
                <<<'PHP'
                interface Reports { public function read(): string; }
                final class LazyReports implements Reports {
                    private ?Reports $inner = null;
                    public function __construct(private Closure $create) {}
                    public function read(): string { return ($this->inner ??= ($this->create)())->read(); }
                }
                $loads = 0;
                $reports = new LazyReports(function () use (&$loads): Reports {
                    $loads++;
                    return new class implements Reports { public function read(): string { return 'report'; } };
                });
                echo $loads, '/', $reports->read(), '/', $reports->read(), '/', $loads;
                PHP,
                '0/report/report/1',
                'Creating the proxy does not open the dependency. Both reads share one initialized implementation.',
            ],
            [
                'Verify authority before loading',
                <<<'PHP'
                function gatedRead(bool $allowed, callable $read): string {
                    if (!$allowed) return 'denied';
                    return $read();
                }
                $calls = 0;
                echo gatedRead(false, function () use (&$calls): string { $calls++; return 'report'; }), '/', $calls;
                PHP,
                'denied/0',
                'A protection proxy can use this gate before delegating. The allowed decision comes from a trusted authorization check.',
            ],
        ],
        'interview' => [
            'I use a proxy to control access to the real object while preserving the caller contract. For a lazy proxy I verify initialization count and failure behavior.',
            'Which timeout and failure guarantees must a remote Proxy expose to callers of its shared interface?',
            'Document timeout and error behavior in the contract. Treat uncertain writes as uncertain and use an operation identity if the remote protocol supports safe retries.',
        ],
        'practice' => [
            'Design the initialization and access policy for this proxy.',
            'An archive store is expensive to create. Unauthorized reads must incur zero store calls. One long-running worker handles reads for several users.',
            [
                'Authorize each call using trusted identity and scope before loading the store.',
                'Reuse only resources safe to share across authorized calls and avoid retaining tenant-specific identity in the shared proxy.',
                'Test denied access without initialization, repeated reads with one authorized initialization, and isolation for a second user.',
            ],
        ],
    ],
    'se:patterns-behavioral:strategy' => [
        'title' => 'Strategy',
        'definition' => 'Strategy makes interchangeable algorithms available behind a common operation. The caller chooses a policy and invokes it without carrying each algorithm’s branching logic.',
        'sections' => [
            [
                'Identify an algorithm choice',
                'A parcel needs a price. Standard and priority delivery use different formulas but accept the same input and produce a quote. Keep eligibility and user selection at the boundary, then pass the selected pricing policy to checkout.',
            ],
            [
                'Preserve interchangeable behavior',
                'Standardize money units, rounding, acceptable weights, and unsupported outcomes in the contract. A strategy can be a PHP object or callable. Test each policy with the same boundary inputs and its expected result.',
            ],
            [
                'Choose an appropriate scale',
                'Two fixed cases may be readable in one conditional. A policy that recurs in multiple callers or changes independently often benefits from explicit separation. Different operational phases suggest a state model rather than independent algorithm selection.',
            ],
        ],
        'examples' => [
            [
                'Apply two shipment pricing strategies',
                <<<'PHP'
                interface Rate { public function quote(int $kg): int; }
                final class StandardRate implements Rate { public function quote(int $kg): int { return 200 + 50 * $kg; } }
                final class ExpressRate implements Rate { public function quote(int $kg): int { return 400 + 80 * $kg; } }
                function checkoutRate(Rate $rate, int $kg): int { return $rate->quote($kg); }
                echo checkoutRate(new StandardRate(), 3), '/', checkoutRate(new ExpressRate(), 3);
                PHP,
                '350/640',
                'The selected algorithm changes the price while checkout always invokes the same contract.',
            ],
            [
                'Use a callable for a small policy',
                <<<'PHP'
                function lineTotal(int $amount, callable $discount): int { return $amount - $discount($amount); }
                echo lineTotal(600, fn(int $amount): int => intdiv($amount, 5));
                PHP,
                '480',
                'A function is enough when the strategy has one operation and no dependency state.',
            ],
        ],
        'interview' => [
            'I use Strategy when the same operation has interchangeable algorithms and the choice is made externally. I keep the input and output contract consistent across policies.',
            'How would you decide between a Strategy selected by a caller and behavior selected by the object’s current State?',
            'State behavior changes with an object\'s current phase and guarded transitions. Strategy communicates an externally selected policy.',
        ],
        'practice' => [
            'Propose a strategy contract for this API and explain validation.',
            'A quote API supports weekend and weekday pricing for the same delivery request. A third pricing mode is expected, and its quotes must use integer minor units.',
            [
                'Define one rate operation with explicit inputs, output units and supported boundaries.',
                'Choose the strategy at the request boundary through an explicit registry.',
                'Verify each algorithm independently and test an unknown strategy selection.',
            ],
        ],
    ],
    'se:patterns-behavioral:observer' => [
        'title' => 'Observer',
        'definition' => 'Observer lets a publisher notify registered subscribers when a domain event occurs. Subscribers own their reactions and the publisher can release a new subscriber from knowledge of the original workflow.',
        'sections' => [
            [
                'Trace a publication',
                'After an invoice is issued, an event can inform a receipt listener and an analytics listener. The event names the fact and carries useful immutable identifiers. Each listener owns its effect. Keep the number of subscriptions and their lifetimes visible.',
            ],
            [
                'Decide synchronous or durable delivery',
                'A PHP observer call can execute inline in registration order. A queue dispatch requests background work. For effects that must survive a crash after a database commit, persist delivery intent with the transaction and use a durable relay.',
            ],
            [
                'Handle duplicates and listener failures',
                'Decide how sync failures propagate or isolate workers for async reactions. At-least-once delivery can repeat events. Use a business or event identity and enforce idempotency where effects need it. Avoid hidden ordering dependencies between independent observers.',
            ],
        ],
        'examples' => [
            [
                'Notify two listeners about one fact',
                <<<'PHP'
                final class IssuedEvents {
                    private array $listeners = [];
                    public function register(callable $listener): void { $this->listeners[] = $listener; }
                    public function issued(int $id): void {
                        foreach ($this->listeners as $listener) $listener($id);
                    }
                }
                $events = new IssuedEvents();
                $events->register(fn (int $id) => print "email:$id");
                $events->register(fn (int $id) => print "/audit:$id");
                $events->issued(41);
                PHP,
                'email:41/audit:41',
                'Both registered listeners react to the same fact, and the publisher does not choose their effects.',
            ],
            [
                'Guard a repeated event at the consumer',
                <<<'PHP'
                $seen = [];
                function recordOnce(array &$seen, string $event): bool {
                    if (isset($seen[$event])) return false;
                    $seen[$event] = true;
                    return true;
                }
                echo (int) recordOnce($seen, 'issued-41'), '/', (int) recordOnce($seen, 'issued-41');
                PHP,
                '1/0',
                'The in-memory illustration shows an event identity. A durable consumer would enforce identity together with the effect.',
            ],
        ],
        'interview' => [
            'I publish a fact once at the intended business boundary and let subscribers own their reactions. I choose explicit delivery guarantees and make repeatable effects safe.',
            'When can a queued listener see missing state?',
            'A listener can start before the write commits if the job is dispatched too early. Use an appropriate after-commit or durable delivery mechanism and test rollback.',
        ],
        'practice' => [
            'Design the event and listener boundaries here and verify a crash and retry case.',
            'An issued document triggers delivery and analytics. The document and its issue record are saved in one transaction. The process may stop immediately after commit.',
            [
                'Name one event for the committed fact and describe which data subscribers receive.',
                'Persist durable delivery intent in the document transaction and give each consumer an event identity for safe replay.',
                'Test rollback, crash after commit, and delivery of the same event twice.',
            ],
        ],
        'visual' => [
            'Issue document',
            'Publish committed event',
            'Notify subscribers',
        ],
    ],
    'se:patterns-behavioral:command' => [
        'title' => 'Command',
        'definition' => 'Command represents a request to perform an action as a value or object. A handler or receiver owns execution, so callers can invoke, validate, or route that request consistently.',
        'sections' => [
            [
                'Separate request and execution',
                'A CancelOrder command carries the target order and required actor context. Its handler authorizes and changes the state. A controller or worker can submit the same intent without duplicating domain rules.',
            ],
            [
                'Define a clear distinction from a fact',
                'A command asks for an effect and can be rejected. An event reports a fact that has already occurred. A job is a delivery mechanism that can carry a command or react to an event.',
            ],
            [
                'Choose boundaries for queued work',
                'For queued commands, persist stable identifiers and authorize at the execution boundary when authority can change. Keep the current state guard in the handler and make duplicate submissions safe where required.',
            ],
        ],
        'examples' => [
            [
                'Run different requests through one invoker',
                <<<'PHP'
                interface Command { public function execute(): string; }
                final class CancelOrder implements Command {
                    public function __construct(private int $id) {}
                    public function execute(): string { return 'cancel:' . $this->id; }
                }
                final class PreviewOrder implements Command {
                    public function execute(): string { return 'preview'; }
                }
                function dispatch(Command $command): string { return $command->execute(); }
                echo dispatch(new CancelOrder(41)), '/', dispatch(new PreviewOrder());
                PHP,
                'cancel:41/preview',
                'The invoker calls the selected command. Each command owns the representation of the request and its execution contract.',
            ],
            [
                'A command value can carry stable identity',
                <<<'PHP'
                final readonly class RebuildReport {
                    public function __construct(public int $id, public string $operationId) {}
                }
                function trace(RebuildReport $command): string { return $command->operationId . ':' . $command->id; }
                echo trace(new RebuildReport(11, 'rebuild-11'));
                PHP,
                'rebuild-11:11',
                'A separate handler can consume this value from a queue. Stable identifiers help it find authoritative state.',
            ],
        ],
        'interview' => [
            'I model the requested action as a command and put authority and business validation at execution. For background delivery, I use stable identifiers and an explicit retry policy.',
            'How do you distinguish a command from an event?',
            'CancelOrder expresses an intent. OrderCancelled asserts a transition already happened.',
        ],
        'practice' => [
            'Explain the command API, handler checks, and a retry test.',
            'A support panel and scheduled cleanup both request cancellation of expired reservations. A worker can receive the command twice.',
            [
                'Define the command using reservation identity and enough actor context to evaluate authority.',
                'Put authorization, expiry and the cancellable-state guard in the handler.',
                'Replay the operation and verify capacity is released once and both callers use the same business rule.',
            ],
        ],
    ],
    'se:patterns-behavioral:state' => [
        'title' => 'State',
        'definition' => 'State changes an object\'s behavior as its lifecycle state changes. Explicit transitions define which commands are allowed in each phase and what evidence is needed to move forward.',
        'sections' => [
            [
                'Describe legal transitions',
                'An order can ship when paid, and delivery closes the shipment workflow. Draw states, commands, guards and outcomes. Treat unexpected transitions explicitly and ensure a repeated command cannot duplicate a terminal effect.',
            ],
            [
                'Choose the representation',
                'A small state machine can be a PHP enum and a method with explicit guards. Separate state objects can organize larger phase-specific behavior. Keep transitions owned by the domain, whichever representation you choose.',
            ],
            [
                'Persist guarded transitions',
                'When concurrent workers operate on the same record, check and update the persisted state atomically. Record side effects or their delivery intent with the transition when they must happen once. Verify out-of-order and duplicate commands.',
            ],
        ],
        'examples' => [
            [
                'A small guarded shipping lifecycle',
                <<<'PHP'
                enum Stage { case Paid; case Shipped; case Delivered; }
                final class Order {
                    private Stage $stage = Stage::Paid;
                    public function ship(): bool {
                        if ($this->stage !== Stage::Paid) return false;
                        $this->stage = Stage::Shipped;
                        return true;
                    }
                    public function stage(): string { return $this->stage->name; }
                }
                $order = new Order();
                echo (int) $order->ship(), '/', (int) $order->ship(), '/', $order->stage();
                PHP,
                '1/0/Shipped',
                'Shipping is allowed once from Paid. A repeated call leaves the current state alone.',
            ],
            [
                'The same request behaves differently by phase',
                <<<'PHP'
                interface DispatchState { public function request(): string; }
                final class Ready implements DispatchState { public function request(): string { return 'send package'; } }
                final class Waiting implements DispatchState { public function request(): string { return 'wait for payment'; } }
                foreach ([new Waiting(), new Ready()] as $state) echo $state->request(), '|';
                PHP,
                'wait for payment|send package|',
                'If states grow into substantive behavior, each state can implement the same method. The context still owns permitted transitions.',
            ],
        ],
        'interview' => [
            'I model lifecycle phases as explicit states and put each command behind a guarded transition. I test forbidden and duplicated commands as well as the successful transition.',
            'When would separate State objects make a lifecycle easier to extend than a compact transition table?',
            'Use them when several operations have meaningful state-specific behavior. A small enum with a clear transition function can be simpler to inspect.',
        ],
        'practice' => [
            'Model this lifecycle and identify a regression test.',
            'A document starts Draft, moves to Approved, and then Published. A job may try to publish before approval or publish twice. Notifications follow publication.',
            [
                'Define permitted transitions and reject Publish from Draft.',
                'Make the Approved-to-Published transition authoritative and produce notification intent once.',
                'Test out-of-order and duplicate Publish commands and verify the final state and notification total.',
            ],
        ],
        'visual' => [
            'Draft',
            'Approved',
            'Published',
        ],
    ],
    'se:patterns-behavioral:chain-of-responsibility' => [
        'title' => 'Chain of Responsibility',
        'definition' => 'Chain of Responsibility passes a request through ordered handlers. Each handler can process it, forward it, or stop the chain according to its contract.',
        'sections' => [
            [
                'Choose how the chain terminates',
                'A support chain may stop at the first handler that can handle a ticket. HTTP middleware can forward a request through several handlers, possibly short-circuiting with a response. Define the behavior when nobody handles the request.',
            ],
            [
                'Make ordering an explicit decision',
                'Authorization should occur before a handler performs protected work. Validation, tracing and throttling depend on their intended scope. Register handlers in one inspectable place and avoid hidden side effects on paths that forward.',
            ],
            [
                'Test short-circuit and fall-through',
                'Use a recording handler or callable to trace ordering, arguments, and effects. Test accepted, rejected, and unmatched requests. Add an explicit final handler where the caller needs a stable fallback response.',
            ],
        ],
        'examples' => [
            [
                'First matching handler owns the ticket',
                <<<'PHP'
                function route(string $ticket, array $handlers): string {
                    foreach ($handlers as $handler) {
                        if (($result = $handler($ticket)) !== null) return $result;
                    }
                    return 'unassigned';
                }
                $handlers = [fn (string $ticket) => $ticket === 'billing' ? 'finance' : null,
                             fn (string $ticket) => $ticket === 'login' ? 'identity' : null];
                echo route('login', $handlers), '/', route('other', $handlers);
                PHP,
                'identity/unassigned',
                'Each handler may return null to forward. The chain has a visible fallback.',
            ],
            [
                'Middleware can stop before application work',
                <<<'PHP'
                $routeCalls = 0;
                $route = function () use (&$routeCalls): string { $routeCalls++; return 'ok'; };
                $guard = fn (bool $allowed, callable $next): string => $allowed ? $next() : 'forbidden';
                echo $guard(false, $route), '/', $routeCalls;
                PHP,
                'forbidden/0',
                'A guard with a next callback controls whether processing reaches a later handler.',
            ],
        ],
        'interview' => [
            'I define handler order, what forwarding means, and how the default result is returned. I prove short-circuiting by checking the handlers that actually ran.',
            'When an authorization handler rejects a request, which later handlers run and which earlier handlers can still observe the response?',
            'Return a rejection at that link. Later handlers that mutate protected resources should receive zero calls.',
        ],
        'practice' => [
            'Define the ordering and test for this API request chain.',
            'A request passes through identity lookup, tenant authorization and route execution. Unknown identity and forbidden tenant require separate responses.',
            [
                'Place identity resolution before tenant authorization and both before the route mutates data.',
                'Define explicit responses and short-circuit rejected requests.',
                'Record execution order for an allowed request and verify zero route calls after each rejection.',
            ],
        ],
        'visual' => [
            'Resolve identity',
            'Check authority',
            'Run route',
        ],
    ],
    '7-3' => [
        'title' => 'Repository',
        'definition' => 'Repository provides a domain-oriented interface for retrieving and storing entities or aggregates. It can isolate persistence details when a domain workflow benefits from stable access semantics.',
        'sections' => [
            [
                'Use domain language',
                'An unpaidInvoiceIdsForAccount operation names which invoices a use case needs and can enforce the scope at the persistence boundary. A repository may use SQL, Eloquent, or an in-memory implementation, and it provides a documented result with precise ownership and ordering.',
            ],
            [
                'Keep boundaries useful',
                'A thin wrapper with one method per ORM call often adds little. For straightforward framework queries, direct Eloquent can remain clear. A domain repository earns its place when it provides useful semantics, aggregate boundaries, or storage independence.',
            ],
            [
                'Preserve consistency across implementations',
                'Specify missing records, sort order, transactional guarantees and any scope rules. Ensure the database implementation and test substitute agree. Use integration tests for query behavior and tests of the real transaction boundary.',
            ],
        ],
        'examples' => [
            [
                'A domain read selects overdue invoices for an account',
                <<<'PHP'
                interface OverdueInvoices { public function idsForAccount(int $account): array; }
                final class MemoryOverdue implements OverdueInvoices {
                    public function idsForAccount(int $account): array {
                        return [3 => [17, 19], 4 => [22]][$account] ?? [];
                    }
                }
                function countOverdue(OverdueInvoices $invoices, int $account): int { return count($invoices->idsForAccount($account)); }
                echo countOverdue(new MemoryOverdue(), 3);
                PHP,
                '2',
                'The use case receives domain results through a common interface. A SQL implementation must use matching scope and semantics.',
            ],
            [
                'Make ordering explicit for the caller',
                <<<'PHP'
                function pendingIds(array $rows, int $owner): array {
                    $ids = array_keys(array_filter($rows, fn (array $row): bool => $row['owner'] === $owner && !$row['paid']));
                    sort($ids);
                    return $ids;
                }
                echo implode(',', pendingIds([18=>['owner'=>3,'paid'=>false], 8=>['owner'=>3,'paid'=>false], 5=>['owner'=>4,'paid'=>false]], 3));
                PHP,
                '8,18',
                'The retrieval contract can promise ascending IDs and scope every result. Assert those properties when replacing the storage implementation.',
            ],
        ],
        'interview' => [
            'I use a repository when it provides a meaningful domain access contract. I agree on scope, missing data and consistency, and test the persistence implementation against those promises.',
            'When is a direct Eloquent query sufficient, and when does a Repository protect a meaningful domain operation?',
            'Use a direct query when the access is simple, framework-specific and has no meaningful domain boundary. Keep tenant scoping and verification explicit.',
        ],
        'practice' => [
            'Choose an access boundary for each request and give a verification case.',
            'An admin page filters and paginates product rows. A billing workflow must fetch the active billing agreement for a customer and use it without loading another customer\'s agreement.',
            [
                'Use a direct scoped query for presentation-oriented product pagination when it stays simple.',
                'Provide a billing-focused lookup with explicit account, active status and missing-record behavior.',
                'Test two accounts with identical local identifiers and verify the billing result always belongs to the requesting account.',
            ],
        ],
    ],
];
