<?php

return [
    '2-0' => [
        'meaning' => ['Abstraction', 'junior', 'interview-information-hiding', 'State what the caller can do and which design decisions the boundary hides.', [
            'The caller needs a result it can use. Checkout asks for a payment decision. The adapter owns transport, payload formats, and provider error codes. Pick the boundary around the caller’s decision and expose the information it actually needs.',
            'A function can hide a calculation, a concrete class can expose a small public API, and an interface can name a role shared by implementations. The same technique applies to modules and systems.',
        ]],
        'contract' => ['Structural and behavioral contracts', 'junior', 'interview-behavioral-subtyping', 'Explain which requirements PHP verifies and which require documentation, validation, and tests.', [
            'The structural contract includes the operation name, visibility, parameter and return types, and signature compatibility. Parameter names also matter to callers using named arguments. A behavioral contract describes results, side effects, and failures that callers may rely on.',
            'A precondition is what must hold before the call. A postcondition is what holds after a successful call. An invariant is a rule the object maintains at observable boundaries. The failure contract specifies what is returned or thrown and whether state changes when the operation fails.',
            'A payment interface may return a decision after a valid amount is supplied. Accepted means checkout may advance. Declined is an explicit rejection. Unavailable describes a call known to have failed before taking effect. Unknown means the caller cannot tell whether the provider acted and needs a way to resolve the existing operation. A PHP return type alone does not express those guarantees.',
        ]],
        'interface' => ['Interface and implements', 'junior', 'interview-php-interfaces', 'Explain how a class declares a public role and how PHP checks it at a type boundary.', [
            'Interface methods are public declarations. Interfaces may extend several interfaces and declare constants. A class can implement several interfaces while extending one class. PHP uses the declared type relationship. Matching method names alone is insufficient.',
            'An interface may declare a constructor signature. Implementations still supply the behavior. PHP 8.4 added readable and writable property requirements. The implementing class supplies the property implementation or storage where needed.',
        ]],
        'abstract-class' => ['Abstract class and extends', 'junior', 'interview-php-abstract', 'Explain shared state, initialization, concrete methods, abstract requirements, and final workflow methods.', [
            'An abstract class cannot be instantiated directly. It may contain properties, constants, a constructor, concrete methods, and abstract methods. A class may be marked abstract even with no abstract methods. Concrete descendants implement the remaining requirements with compatible signatures.',
            'An abstract method declares work a concrete descendant must supply. Public and protected abstract methods are supported. A concrete method supplies an implementation. A final method prevents a descendant from overriding that operation. A common workflow can validate input in a final public method and call a protected abstract hook for the part that varies.',
        ]],
        'interface-vs-abstract' => ['Interface versus abstract class', 'junior', 'interview-php-interfaces', 'Choose a simple function, a concrete class, a caller-facing interface, an abstract base, or a combination based on the variation you actually need.', [
            'Start with a concrete method for a straightforward operation. Use an interface when callers need a stable role across different implementations. Use an abstract base when related types share meaningful state, initialization, or a workflow. Combine them when a public contract is shared by implementations that use different inheritance hierarchies.',
        ], null, [
            'columns' => ['Capability', 'Interface', 'Abstract class'],
            'rows' => [
                ['Declaration and usage', 'interface, implements', 'abstract class, extends'],
                ['Method behavior', 'Public declarations', 'Abstract and concrete methods, including final concrete methods'],
                ['State and initialization', 'No instance storage. PHP 8.4+ can declare property requirements', 'Properties, shared state and constructor implementation'],
                ['Multiple relationships', 'A class can implement several interfaces', 'A class extends at most one parent class'],
                ['Type checking', 'Any object implementing the interface', 'Any concrete object in the class hierarchy'],
                ['Direct instantiation', 'Unavailable', 'Unavailable'],
            ],
        ], [
            'language' => 'php', 'expected' => 'plain, csv',
            'code' => <<<'PHP'
interface Exporter { public function format(): string; }
abstract class TextExporter implements Exporter {
    final public function format(): string { return trim($this->name()); }
    abstract protected function name(): string;
}
final class PlainText extends TextExporter {
    protected function name(): string { return ' plain '; }
}
final class Csv implements Exporter {
    public function format(): string { return 'csv'; }
}
function describe(Exporter $exporter): string { return $exporter->format(); }
echo describe(new PlainText()) . ', ' . describe(new Csv());
PHP,
        ]],
        'type-hints' => ['Type declarations and TypeError', 'junior', 'php-strict-types', 'Predict which objects an interface, abstract-base, or concrete-class parameter can accept. Explain nominal type checking and TypeError.'],
        'dynamic-dispatch' => ['Dynamic dispatch', 'junior', 'php-oop-inheritance', 'Trace which instance method runs when the declared parameter type has several implementations.', [], ['1-8', 'dispatch']],
        'polymorphism' => ['Polymorphism and substitution', 'junior', 'interview-behavioral-subtyping', 'Explain why a caller can use the same operation through a common type and what guarantees each implementation must preserve.', [], ['1-8', 'substitution']],
        'coupling' => ['Coupling and cohesion', 'mid-level', 'interview-information-hiding', 'Spot callers that depend on provider details, and keep responsibilities that change together within a cohesive boundary.', [], ['foundation:cohesion-coupling', 'core']],
        'advantages' => ['Advantages of abstraction', 'junior', 'interview-information-hiding', 'Explain how a stable contract can reduce what consumers need to learn, allow changes behind the boundary, support substitution and testing, and let teams work independently.'],
        'costs' => ['Costs and disadvantages of abstraction', 'mid-level', 'interview-wrong-abstraction', 'Recognize extra layers, boilerplate, harder debugging, and contract rigidity. Assess runtime overhead and infrastructure scale with measurements and architecture evidence.'],
        'over-abstraction' => ['Over-abstraction, KISS, YAGNI, and DRY', 'mid-level', 'interview-wrong-abstraction', 'Choose the simplest boundary that meets the current needs and notice when shared code combines independent rules.', [
            'Use KISS to keep the design understandable and YAGNI to defer speculative variation. Use DRY to keep one authoritative representation of the same knowledge or rule. Similar code may evolve for different reasons. Allow separate logic when those responsibilities differ.',
        ]],
        'leaky-abstraction' => ['Leaky abstraction', 'mid-level', 'interview-leaky-abstractions', 'Recognize provider-specific status codes, response fields, timing assumptions, and errors that consumers are forced to interpret.', [
            'Translate provider responses and errors into domain outcomes at the adapter boundary. Preserve diagnostic context for operators. Document any operational constraint consumers still have to honor, such as an unknown result after a timeout.',
        ]],
        'wrong-abstraction' => ['Wrong abstraction', 'mid-level', 'interview-wrong-abstraction', 'Recognize a shared abstraction that mixes separate policies and grows conditionals as callers diverge.', [], ['31-3', 'core']],
        'quality' => ['Characteristics of a good abstraction', 'mid-level', 'interview-information-hiding', 'Look for a cohesive responsibility, a small stable public API, predictable results and failures, substitutability, and observable tests.'],
        'testing' => ['Abstraction and testing', 'mid-level', 'interview-test-doubles', 'Choose unit, integration, and shared contract tests, then explain the job of each of the five test doubles.', [
            'A dummy fills a required argument. A stub supplies controlled results. A fake provides a working simplified implementation. A spy records interactions. A mock checks expected interactions.',
            'Unit tests can isolate the decision. Integration tests check the real adapter and boundary. A shared contract suite can run against both a fake and an implementation to check ordinary results, invalid input, and documented failures. Provider-specific integration checks still matter.',
        ], ['18-8', 'core']],
        'solid' => ['Abstraction and all five SOLID principles', 'mid-level', 'interview-behavioral-subtyping', 'Connect SRP to cohesive responsibility, OCP to an earned extension point, LSP to substitution, ISP to caller-specific roles, and DIP to dependency direction.', [], ['1-0', 'principle']],
        'dependency-management' => ['Dependency injection, DIP, IoC, bindings, and resolution', 'mid-level', 'laravel-12-container', 'Trace how a Laravel consumer receives an implementation and where the choice is configured.', [
            'Dependency injection supplies the dependency from outside the consumer. Dependency inversion places the policy-facing contract at the boundary used by the high-level code. Inversion of control describes an external framework or mechanism taking over a responsibility such as object creation.',
            'A binding records how to satisfy a type. Resolution applies bindings and supplies constructor dependencies. In Laravel, configure the Authorizer binding at application setup and give Checkout an Authorizer constructor parameter. Checkout can receive an in-memory fake in tests.',
        ], ['3-1', 'core']],
        'levels' => ['Abstraction levels', 'mid-level', 'interview-information-hiding', 'Recognize functions, classes, interfaces, services, repositories, ORMs, modules, and system APIs as places where callers can depend on a useful boundary.'],
        'four-pillars' => ['Abstraction alongside the four OOP pillars', 'junior', 'php-oop-manual', 'Relate abstraction to what is visible, encapsulation to ownership of rules and state, inheritance to specialization, and polymorphism to behavior through a common type.'],
        'when-to-use' => ['When to add or simplify an abstraction', 'mid-level', 'interview-wrong-abstraction', 'Justify the boundary using a real variation, integration seam, shared contract, or business policy. Explain when a concrete method or function is enough.'],
        'dto' => ['DTO versus domain object', 'mid-level', 'interview-information-hiding', 'Keep transport data in a DTO and rules that protect business state in the domain object. Translate deliberately at the boundary.', [], ['31-1', 'core']],
        'evolution' => ['Contract evolution and compatibility', 'senior', 'http-semantics', 'Review changes to result meanings, required fields, errors, and named parameters. Plan compatibility tests and migration for active consumers.', [], ['4-5', 'core']],
    ],
    '1-3' => [
        'visibility' => ['Public, protected, and private visibility', 'junior', 'interview-php-visibility', 'Explain who can access each kind of member and how to expose business operations without exposing a general-purpose setter.'],
        'initialization' => ['Typed properties, constructors, and factories', 'junior', 'php-oop-constructors', 'Explain initialization, constructor promotion, valid object creation, named constructors, and why an uninitialized typed property differs from an initialized nullable property.'],
        'invariants' => ['Invariants, guards, and failed transitions', 'junior', 'interview-behavioral-subtyping', 'Identify legal states, validate before mutation, and test that a rejected transition leaves state unchanged.', [
            'For an order, establish a valid initial status during construction. Pay and cancel are operations with permitted starting states. Check those states before updating fields. Include a test that checks the object’s state after rejection, especially when an operation changes several fields.',
        ]],
        'readonly' => ['Immutable value objects, readonly, and defensive copies', 'junior', 'interview-php-properties', 'Explain why a readonly property can refer to an object that still mutates. Use an immutable value or defensive copy when callers must not be able to change shared state.'],
        'property-hooks' => ['Asymmetric visibility and property hooks', 'mid-level', 'interview-php-hooks', 'Recognize PHP 8.4 get and set hooks and restricted writes. Prefer an explicit operation when a mutation is part of a business workflow.'],
        'concurrency' => ['Enforcing invariants across requests', 'mid-level', 'interview-mysql-locks', 'Explain why two object instances can both see the same initial state. Enforce shared rules with a constraint, conditional write, or locking transaction.', [], ['5-8', 'core']],
    ],
    'php-oop:method-overrides' => [
        'specialization' => ['Single inheritance, is-a, and substitutability', 'junior', 'php-oop-inheritance', 'Explain what an extends relationship means to callers and why a class-shaped reuse opportunity does not establish a valid subtype.'],
        'parent-initialization' => ['Inherited members and parent initialization', 'junior', 'php-oop-constructors', 'Trace inherited constructors and the explicit parent constructor call when a child defines its own initialization. Explain why private parent state remains owned by the parent.'],
        'overrides' => ['Overrides, visibility, and variance', 'junior', 'interview-php-variance', 'Recognize a compatible override, visibility widening, contravariant parameters, and covariant returns. Verify the behavior promised to callers as a separate check.'],
        'final' => ['Final classes, final methods, and abstract hooks', 'junior', 'interview-php-final', 'Trace a public workflow that preserves validation order while delegating a narrow variation to a protected hook.'],
        'static-binding' => ['self, parent, and static', 'mid-level', 'interview-php-late-static', 'Predict when a reference resolves to the declaring class, its parent, or the runtime called class.'],
        'composition' => ['Composition, delegation, and traits', 'mid-level', 'interview-php-traits', 'Compare a has-a collaborator, explicit delegation, and trait reuse. Explain trait precedence, conflict resolution with insteadof, and aliases with as.'],
        'broken-subtype' => ['A compatible override with incompatible behavior', 'mid-level', 'interview-behavioral-subtyping', 'Find an override that strengthens a precondition, weakens an outcome, introduces a failure callers cannot handle, or violates a parent invariant.', [
            'Suppose a base sender promises to retry transient failures and return a normalized outcome. A subclass can keep the same return signature while throwing a new provider exception. The caller’s retry and error handling have changed even though PHP accepts the override.',
        ], ['1-2', 'principle'], null, [
            'language' => 'php', 'expected' => 'absent, present',
            'code' => <<<'PHP'
class MemberDirectory {
    // null means that no record exists.
    public function email(int $id): ?string { return null; }
}
final class CachedDirectory extends MemberDirectory {
    public function email(int $id): ?string { return ''; }
}
function membership(MemberDirectory $directory): string {
    return $directory->email(5) === null ? 'absent' : 'present';
}
echo membership(new MemberDirectory()) . ', ' . membership(new CachedDirectory());
PHP,
        ]],
    ],
    '1-8' => [
        'dispatch' => ['Declared types and runtime dispatch', 'junior', 'php-oop-inheritance', 'Follow a call through a shared type and identify the concrete instance method selected at runtime.', [
            'At a function taking an Encoder, either a JSON encoder or a CSV encoder can satisfy the shared type. Calling encode selects the instance method belonging to the object that arrived. The caller still needs an agreed way to identify the format of the result, such as a MIME type or a documented format choice.',
        ]],
        'substitution' => ['Interchangeable implementations and behavioral contracts', 'junior', 'interview-behavioral-subtyping', 'Swap two compatible implementations while preserving caller-visible results, state, side effects, and failures.', [
            'If every encoder promises to preserve column order and report malformed input consistently, both encoders must keep those promises. A compile-time check can validate their signatures. A shared compatibility test checks the promised behavior.',
        ]],
        'roles' => ['Interfaces, abstract bases, and multiple roles', 'junior', 'interview-php-interfaces', 'Choose the smallest role the caller needs. Recognize when an intersection type expresses a real need for several capabilities.'],
        'overloading' => ['Overriding and PHP overloading', 'junior', 'php-overloading', 'Distinguish inherited method overriding from PHP’s magic handling of inaccessible members through methods such as __call.'],
        'variation' => ['Conditional branching versus a Strategy', 'mid-level', 'interview-patterns', 'Keep a small fixed decision readable and extract a shared behavior when the number or ownership of variations justifies it.', [], ['se:patterns-behavioral:strategy', 'core']],
    ],
    '0-6' => [
        'identity' => ['Object identity and equality', 'junior', 'interview-php-object-comparison', 'Predict when two PHP variables designate the same instance, when two objects compare equal, and where aliasing can cause an unexpected mutation.'],
        'cloning' => ['Object cloning and shallow copies', 'mid-level', 'php-oop-cloning', 'Explain the default shallow clone and when __clone must copy a nested mutable object intentionally.'],
        'anonymous' => ['Anonymous classes and test dependencies', 'junior', 'php-oop-anonymous', 'Use a small anonymous implementation of a contract when it belongs to one local example or test.'],
        'magic' => ['Magic methods and object lifecycle', 'mid-level', 'interview-php-magic', 'Recognize construction, destruction, string conversion, serialization, cloning, and dynamic calls. Know when explicit methods make the boundary easier to reason about.'],
        'cleanup' => ['Destructors, cleanup, and resource ownership', 'mid-level', 'php-oop-constructors', 'Use explicit cleanup or finally for resources that must be released predictably. Explain object destruction and the difference between object and resource lifetimes.'],
        'static' => ['Instance state, static state, and testability', 'mid-level', 'interview-php-late-static', 'Compare per-object state with class-level state. Identify a static dependency such as a clock and replace it with an explicit boundary when deterministic tests need control.'],
    ],
    '10-1' => [
        'namespaces' => ['Namespaces, aliases, and name resolution', 'junior', 'interview-php-scope', 'Trace a relative and a fully qualified class name, then locate the file Composer loads under the PSR-4 mapping.'],
    ],
    '0-11' => [
        'error-reporting' => ['Error reporting in development and production', 'junior', 'interview-php-errors', 'Choose which details are logged for diagnosis and which safe messages are returned to clients. Explain where PHP errors and exceptions are handled.'],
    ],
    '10-4' => [
        'configuration' => ['Runtime configuration across PHP SAPIs', 'mid-level', 'interview-opcache', 'Check which php.ini, overrides, and environment a CLI command, web process, or worker actually uses. Verify when a restart is needed.'],
    ],
    '10-5' => [
        'attributes' => ['PHP attributes, reflection, and framework consumers', 'mid-level', 'interview-php-attributes', 'Explain how an attribute declares structured metadata and how runtime or analysis tooling reads it. Distinguish metadata from the code that performs the documented action.'],
    ],
    '1-1' => [
        'principle' => ['SRP, axes of change, and cohesion', 'mid-level', 'clean-coder-srp', 'Separate responsibilities with independent reasons to change. Keep changes that protect the same rule together.', [
            'A receipt formatter and a tax policy change for different reasons. Separate them where those changes have different owners. Splitting the arithmetic for a single tax rule across several services can make that rule harder to maintain.',
        ]],
    ],
    '1-4' => [
        'principle' => ['OCP and justified extension points', 'mid-level', 'interview-patterns', 'Add a new policy through a stable extension seam when repeated variations deserve one. Keep a local branch when the cases are stable and simple.', [
            'If several independently maintained discount policies keep changing, a Strategy can let one policy change without modifying the rest of checkout. Three stable rounding modes may be clearer as one small decision.',
        ]],
    ],
    '1-2' => [
        'principle' => ['LSP and observable behavioral guarantees', 'mid-level', 'interview-behavioral-subtyping', 'Describe an incompatible subtype using preconditions, postconditions, invariants, or failure behavior.', [
            'A caller may use any payment adapter that can accept a particular request and report its outcome. A replacement that rejects previously valid inputs, silently ignores fees, or commits on a documented failure violates part of that contract. Verify the outcome with a shared suite.',
        ]],
    ],
    '1-5' => [
        'principle' => ['ISP and caller-specific capabilities', 'mid-level', 'interview-php-interfaces', 'Split a contract around what its callers need. Combine roles when one operation genuinely needs both.', [
            'A read-only dashboard can use a Reader. An admin action can use an Invalidator. Making every client depend on both forces read-only test fixtures to represent the write side unnecessarily.',
        ]],
    ],
    '1-0' => [
        'principle' => ['DIP and who owns the contract', 'mid-level', 'interview-information-hiding', 'Keep business policy independent of infrastructure by owning the caller-facing contract in the policy layer.', [
            'Checkout can depend on a payment decision contract and receive a supplier adapter. Injection wires the objects. Dependency direction follows ownership of the contract. Introducing a one-to-one interface around every simple concrete helper adds maintenance without necessarily changing that direction.',
        ], ['3-1', 'core']],
    ],
];
