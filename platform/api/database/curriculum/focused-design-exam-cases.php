<?php

return [
    'oop-solid-1' => [
        'intro' => 'Review a subscription service that has several account types, notification channels, and rules for renewal. Explain which object owns each decision and how you would verify its behavior.',
        'sources' => [
            'php-oop-manual',
            'php-oop-inheritance',
        ],
        'terms' => [
            'State' => 'The subscription owns its current plan and expiry.',
            'Abstraction' => 'A notification contract exposes the operation the caller needs.',
            'Inheritance' => 'A specialization preserves the base account behavior.',
            'Polymorphism' => 'The caller uses the same operation across implementations.',
        ],
        'choices' => [
            [
                [
                    '1-3',
                ],
                'Protect subscription state',
                'Subscription has public $expiresAt. Renewal should extend an active subscription and reject negative days.',
                'Which change makes the renewal guard apply to every caller?',
                'Keep the expiry private and route changes through renew().',
                'Restrict direct writes and validate renewal before changing state.',
                'Make expiresAt public and document the rule.',
                'A caller can still write any date without invoking the guard.',
                'Add a getter and keep unrestricted setter access.',
                'Reading through a getter leaves the invalid write path available.',
            ],
            [
                [
                    '2-0',
                ],
                'Choose the notification contract',
                'A renewal workflow must notify users. The SMS client exposes sendPayload($vendorFields). A mail client expects a different request shape.',
                'Which abstraction belongs in the renewal workflow?',
                'A notifier given the recipient and the renewal message.',
                'The workflow gets a contract for its needed effect, and infrastructure maps provider payloads.',
                'The complete SMS client with its response schema.',
                'This exposes one provider\'s integration details in application policy.',
                'An interface that combines SMTP and SMS request fields.',
                'The interface would preserve provider concerns instead of modeling the renewal workflow.',
            ],
            [
                [
                    'php-oop:method-overrides',
                ],
                'Check a subclass promise',
                'Plan::durationDays() promises a positive integer. TrialPlan extends Plan and returns 0 to mean unlimited.',
                'What is the first problem with this subtype?',
                'A legal PHP signature still allows the trial to violate the base promise.',
                'Callers can legitimately use the returned value as a positive duration.',
                'Inheritance prevents returning integers.',
                'Both methods can return an integer. The behavioral guarantee is the problem.',
                'The only concern is the class name.',
                'The duration meaning is the observable compatibility issue.',
            ],
            [
                [
                    '1-8',
                ],
                'Predict interface dispatch',
                <<<'PHP'
                interface Notice { public function label(): string; }
                class Mail implements Notice { public function label(): string { return 'mail'; } }
                class Text implements Notice { public function label(): string { return 'text'; } }
                foreach ([new Text(), new Mail()] as $notice) echo $notice->label();
                PHP,
                'What does this program print?',
                'textmail',
                'Each call uses the implementation on the current object, following array order.',
                'mailtext',
                'The array invokes Text before Mail.',
                'NoticeNotice',
                'The interface defines a method contract. Each object supplies the method body.',
            ],
        ],
        'written' => [
            [
                [
                    '1-3',
                    '2-0',
                ],
                'Review a failed renewal',
                'renew($days): controller writes $subscription->expiresAt, then builds an SMS provider payload. A negative renewal leaves a changed expiry before returning an error.',
                'Propose a design that protects the subscription and keeps the renewal workflow independent of the SMS provider.',
                [
                    'Move expiry validation and mutation into a renewal operation on the subscription with private state.',
                    'Place the provider-specific mapping behind a notification contract, invoked only after a successful renewal.',
                    'Test rejected renewal with unchanged expiry and zero notifications, and a valid renewal with one notification.',
                ],
            ],
            [
                [
                    'php-oop:method-overrides',
                    '1-8',
                ],
                'Review mixed account types',
                'A paid or trial account can calculate renewal days. Trial users follow a different eligibility rule. The caller currently checks each concrete account class and calls a different method.',
                'Explain how a shared contract and an implementation choice could simplify the caller. Which behavior would you verify for every type?',
                [
                    'Define a common operation and explicit result that both paid and trial implementations can honor.',
                    'Share inheritance only where a real specialization preserves the base contract. Keep independent eligibility variation behind a collaborator where useful.',
                    'Run shared behavior tests for both eligible and ineligible accounts using the same caller path.',
                ],
            ],
        ],
    ],
    'solid-principles' => [
        'intro' => 'Review an invoice workflow as business rules, providers and requirements evolve. Propose changes with observable behavior and focused regression tests.',
        'sources' => [
            'php-oop-manual',
            'clean-coder-srp',
        ],
        'terms' => [
            'Responsibility' => 'A cohesive set of decisions with related reasons to change.',
            'Extension' => 'An expected variation added through an explicit boundary.',
            'Substitution' => 'Satisfying the caller contract across implementations.',
            'Dependency direction' => 'Application policy owns the contract infrastructure implements.',
        ],
        'choices' => [
            [
                [
                    '1-1',
                ],
                'Separate reasons for change',
                'Invoice::issue currently computes tax, renders a branded template, and decides whether delivery is permitted. Finance changes tax and branding changes templates independently.',
                'Which first change gives the workflow clearer responsibilities?',
                'Keep issue as orchestration and extract tax calculation and template rendering into cohesive collaborators.',
                'Finance and branding can change their respective rules independently, while issue retains sequencing.',
                'Make issue a collection of static methods on one shared utility.',
                'Static calls leave the independent reasons to change coupled.',
                'Place every line in a separate class.',
                'The number of classes does not establish cohesion.',
            ],
            [
                [
                    '1-4',
                ],
                'Add an eligibility policy',
                'Three promotion types already share a discount operation. A new promotion needs tenant eligibility, and two existing promotions must behave unchanged.',
                'Where should the new rule go?',
                'Add and register an eligibility-aware policy using the existing discount contract.',
                'The new variation stays behind the extension point, and existing policy paths remain stable.',
                'Duplicate the checkout for each promotion type.',
                'That grows and couples changes across workflows.',
                'Change every existing discount to accept the new promotion flag.',
                'Unrelated policies gain a dependency on the new variation.',
            ],
            [
                [
                    '1-2',
                ],
                'Preserve the write contract',
                'A Store promises that a successfully saved invoice is visible to the same request. The proposed implementation returns success after queueing a write.',
                'Does it satisfy the contract?',
                'It violates the immediate visibility guarantee.',
                'A caller can read before the queued write runs, even though save returned success.',
                'It satisfies the contract because method signatures match.',
                'Type compatibility does not supply immediate visibility.',
                'It satisfies the contract because eventual delivery is guaranteed.',
                'Eventual visibility is weaker than the stated same-request promise.',
            ],
            [
                [
                    '1-5',
                ],
                'Give readers a narrow role',
                'InvoiceReaderAndRefunds is used by a read replica and a support tool. The read replica throws for refunds.',
                'Which interface design matches the callers?',
                'Give reports an InvoiceReader and give refund operations a separate capability.',
                'Both callers can request only what they use, and the replica can fulfill its complete role.',
                'Implement every operation in one interface and throw for unsupported calls.',
                'This leaves clients depending on operations their implementation cannot honor.',
                'Give reports the concrete database connection.',
                'The page gains persistence access unrelated to its responsibility.',
            ],
        ],
        'written' => [
            [
                [
                    '1-0',
                ],
                'Invert the dependency',
                'class RenewalService { public function __construct(private VendorBilling $client) {} /* branches on VendorResponse */ }',
                'Show the contract and dependency direction you would use so the renewal policy can test both a decline and an uncertain response.',
                [
                    'Define the application-owned charge role and explicit accepted, declined and unknown results.',
                    'Adapt provider codes in infrastructure and assemble the adapter at the composition boundary.',
                    'Test policy outcomes using a fake, and test provider mappings separately.',
                ],
            ],
            [
                [
                    '1-1',
                    '1-4',
                    '1-2',
                    '1-5',
                    '1-0',
                ],
                'Review a proposed refactor',
                'One service calculates invoices and sends mail. A new payment gateway only supports authorization. Existing payment clients expect charge-and-refund behavior. Another country needs a new tax policy.',
                'Prioritize the changes that address this scenario. Identify two likely regressions and the tests you would write.',
                [
                    'Separate pricing and delivery concerns, keep issuance as orchestration, and extend tax through an explicit policy.',
                    'Use an application-owned authorization role and maintain the separate refund capability. Keep the new gateway out of paths that require a refund contract.',
                    'Test existing tax and issuance behavior, unsupported refund paths and the new gateway\'s authorization outcomes.',
                ],
            ],
        ],
    ],
    'design-patterns-7' => [
        'intro' => 'Choose design patterns for a fulfillment service with interchangeable algorithms, vendor APIs, protected data, and asynchronous work. Justify the simplest fit and verify its behavior.',
        'sources' => [
            'refactoring-guru-patterns',
            'php-oop-manual',
        ],
        'terms' => [
            'Creation' => 'Choose or assemble a product through a clear construction boundary.',
            'Structural boundary' => 'Control the contract and responsibility of collaborating objects.',
            'Behavioral policy' => 'Organize algorithms, commands, events and lifecycle changes.',
            'Domain access' => 'Expose persistence through operations the use case actually needs.',
        ],
        'choices' => [
            [
                [
                    'se:patterns-creational:factory-method',
                    'se:patterns-creational:builder',
                ],
                'Separate creation and configuration',
                'PDF and CSV exporters share validation steps and each supplies a writer. The export specification has grouped optional filters and requires at least one selected field.',
                'Which combination addresses both concerns?',
                'Factory Method for selecting the writer within the export workflow and Builder for the validated specification.',
                'The first variation is product creation by creator subtype. The second is incremental setup of one product.',
                'Builder alone for every writer and the common export workflow.',
                'Configuring a specification does not provide the creator extension point.',
                'Use a subclass for every combination of format and filter.',
                'Independent options would multiply subtypes and mix construction axes.',
            ],
            [
                [
                    'se:patterns-structural:adapter',
                    'se:patterns-structural:facade',
                ],
                'Translate a vendor and simplify a workflow',
                'A carrier returns vendor_status and costCents. Fulfillment also orchestrates packing, quoting and reserving a shipment behind a single request.',
                'Where do Adapter and Facade belong?',
                'Adapt the carrier to the quote contract and place workflow coordination behind a fulfillment facade.',
                'Adapter translates one contract. Facade presents a cohesive workflow across collaborating components.',
                'Put both roles in the carrier SDK.',
                'The SDK does not own application-scale packing and reservation.',
                'Make each caller coordinate packing and normalize vendor fields.',
                'That duplicates workflow and translation responsibilities.',
            ],
            [
                [
                    'se:patterns-behavioral:strategy',
                    'se:patterns-behavioral:state',
                ],
                'Distinguish algorithms from lifecycle',
                'A caller chooses a shipping rate formula. An order\'s ship() action changes behavior after payment, shipment and delivery.',
                'Which choices fit the two behaviors?',
                'Strategy for the selected formula and State for the lifecycle action.',
                'Formula selection comes from outside. Guarded phases govern shipping behavior.',
                'State for both, because the rate choice is passed as input.',
                'Policy selection alone does not imply a managed lifecycle transition.',
                'Strategy for both, choosing a new shipment object on every retry.',
                'That does not protect the existing shipment state and its transition rules.',
            ],
            [
                [
                    'se:patterns-behavioral:command',
                    'se:patterns-behavioral:chain-of-responsibility',
                ],
                'Route intent through an ordered request chain',
                'An HTTP request goes through identity and tenant checks before it can enqueue CancelShipment for execution.',
                'Which structure models both pieces?',
                'An ordered responsibility chain for the entry checks, and a command for the cancellation request.',
                'The chain can short-circuit before enqueueing. The command represents the business intent the handler executes.',
                'An event named CancelShipment that assumes shipping was cancelled.',
                'The business action may still be rejected. The input is a request to act.',
                'One handler that calls enqueue before checking membership.',
                'It can schedule protected work before authority is established.',
            ],
        ],
        'written' => [
            [
                [
                    'se:patterns-behavioral:observer',
                    'se:patterns-structural:decorator',
                ],
                'Separate reactions from wrappers',
                'A committed ShipmentDispatched fact should notify analytics and email. Every call to the shipping gateway needs a timing metric with its original result preserved.',
                'Describe where Observer and Decorator belong and how you would test duplicates and errors.',
                [
                    'Use a committed event with independent observers for analytics and email, and define replay identity where needed.',
                    'Wrap the gateway using its existing interface, delegate once per call, and keep caller results and exceptions intact.',
                    'Test repeated event delivery and one timing record per attempted call, including a failed gateway operation.',
                ],
            ],
            [
                [
                    'se:patterns-structural:proxy',
                    '7-3',
                ],
                'Control access to persistent records',
                'An invoicing workflow retrieves active agreements for the authenticated account. Access is forbidden for contractors, and the storage client is costly to initialize.',
                'Propose a domain access contract and a proxy. Which rules belong in each?',
                [
                    'Define a Repository operation for an active agreement scoped to an account, with explicit missing and ordering semantics as applicable.',
                    'Use a protection or lazy proxy to validate authority before establishing a costly storage client.',
                    'Verify retrieval scope against two accounts and assert a forbidden request triggers zero initialization or reads.',
                ],
            ],
            [
                [
                    'se:patterns-creational:builder',
                    'se:patterns-behavioral:command',
                    'se:patterns-behavioral:observer',
                ],
                'Review a queued export workflow',
                'An export builder remains mutable after a job is queued. Listeners treat the request as proof the export is ready. The worker can restart after storage commits.',
                'Explain how Builder, Command, and Observer would work together and what you would do on replay.',
                [
                    'Build an immutable verified specification before enqueueing, then persist its identity.',
                    'Use a command to request export creation and publish an event only once storage success is committed.',
                    'Test mutation after enqueue, restart after commit, and duplicate event handling.',
                ],
            ],
            [
                [
                    'se:patterns-structural:decorator',
                    'se:patterns-structural:proxy',
                    'se:patterns-structural:facade',
                ],
                'Explain wrapper responsibilities',
                'An export workflow calls a stored blob reader. The reader lazily opens a remote connection. An outer wrapper records every request duration.',
                'Explain which concern each object owns and where you would put timing to count rejected requests.',
                [
                    'Keep export orchestration behind a Facade and describe its failure behavior.',
                    'Put access and lazy loading in a Proxy. Keep timing in a Decorator around the contract that sees all requests to be counted.',
                    'Test denied access with zero remote calls and verify that the timing decorator preserves results and errors.',
                ],
            ],
            [
                ['se:patterns-creational:abstract-factory', 'se:patterns-creational:prototype', 'se:patterns-creational:singleton'],
                'Isolate signing configuration',
                'A long-lived worker switches from sandbox to live. A cloned preset still shares a mutable key selector with the prior job.',
                'How would you keep signing and verification compatible while isolating each job? Explain the lifetime of each object.',
                [
                    'Select a single environment-specific Abstract Factory for both signer and verifier so the two cannot drift independently.',
                    'A shallow Prototype copy aliases the key selector. Replace it with immutable configuration or clone the mutable member explicitly.',
                    'A process-wide Singleton holding the current environment can leak across jobs. Alternate environments in one worker and assert both key IDs on every job.',
                ],
            ],
            [
                ['se:patterns-structural:bridge', 'se:patterns-structural:composite', 'se:patterns-structural:flyweight'],
                'Render nested invoices',
                'Invoices and quotes each need HTML and PDF output. Bundles nest line items, and thousands of lines reuse the same typography.',
                'Where do you split the rendering dimensions, traverse the tree and share memory safely?',
                [
                    'Bridge document types to an injected renderer so adding a format does not multiply document subclasses.',
                    'Composite gives bundles and leaves one render operation. Reject ancestry cycles and verify the order of nested items.',
                    'Intern immutable font descriptors as Flyweights keyed by every style attribute. Keep customer text and coordinates per occurrence and compare allocation counts.',
                ],
            ],
            [
                ['se:patterns-behavioral:interpreter', 'se:patterns-behavioral:iterator', 'se:patterns-behavioral:visitor'],
                'Review a reporting language',
                'A report filter combines AND, OR and comparisons. A second feature needs a list of referenced fields without evaluating the filter.',
                'How do you evaluate the expression, inspect it and iterate result pages without sharing cursor state?',
                [
                    'Interpreter models each grammar rule as an expression. Test a nested OR inside an AND against a truth table and bound nesting depth.',
                    'A Visitor collects fields by node type without evaluating rows. A new node type requires every visitor to handle it.',
                    'Return a fresh Iterator per traversal. Interleave two readers and verify neither skips the first page.',
                ],
            ],
            [
                ['se:patterns-behavioral:mediator', 'se:patterns-behavioral:memento', 'se:patterns-behavioral:template-method'],
                'Recover a checkout draft',
                'Two checkout variants validate, reserve, then submit. Address changes invalidate freight quotes. Undo is requested after an external charge.',
                'Which decisions belong in the shared workflow, the coordinator and a snapshot? Where does undo stop?',
                [
                    'A Template Method fixes validation before reservation and submission. Let variants specialize only the steps that differ.',
                    'A Mediator coordinates address changes and quote invalidation. Test that one change invalidates exactly one quote.',
                    'A Memento restores private draft state before submission. After charging, reconcile the payment and issue an authorized compensation instead of restoring local state alone.',
                ],
            ],
        ],
    ],
];
