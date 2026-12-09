<?php

return [
    'se:patterns-creational:factory-method' => [
        'choice' => ['Factory Method and Abstract Factory', 'mid-level', 'interview-patterns', 'Use Factory Method when an extension point selects one product and Abstract Factory when clients need a consistent family of related products. Avoid forcing an inheritance tree on simple construction.'],
        'singleton' => ['Singleton and container-managed lifetimes', 'mid-level', 'interview-patterns', 'Explain how implicit global access hides dependencies and state lifetime. Compare an injected shared service, a request-scoped service, and explicit single ownership.'],
    ],
    'se:patterns-creational:builder' => [
        'choice' => ['Builder, Prototype, and ordinary construction', 'mid-level', 'interview-patterns', 'Use Builder for staged construction with validation at build time. Use Prototype when cloning a known starting configuration makes sense and nested state is copied deliberately. Consider a constructor for a small valid state.'],
    ],
    'se:patterns-structural:adapter' => [
        'choice' => ['Adapter, Facade, and Bridge', 'mid-level', 'interview-patterns', 'Adapt an incompatible contract, simplify a subsystem behind a Facade, or use Bridge when two dimensions need to evolve independently. Check that the created boundary actually protects callers from change.'],
    ],
    'se:patterns-structural:decorator' => [
        'choice' => ['Decorator and Proxy', 'mid-level', 'interview-patterns', 'Decorate an interface with composable behavior and use a Proxy to control access to an underlying object. Specify ordering and preserve the wrapped contract, especially around exceptions and side effects.'],
        'composite' => ['Composite and tree-shaped behavior', 'mid-level', 'interview-patterns', 'Use Composite when callers can treat leaf and group operations uniformly. Define traversal, ownership, and cycle prevention for nested structures.'],
    ],
    'se:patterns-structural:facade' => [
        'choice' => ['Facade and Adapter', 'mid-level', 'interview-patterns', 'Provide a simpler entry point over several operations, and keep that interface cohesive. Use an Adapter when a caller needs compatibility with an existing role.'],
    ],
    'se:patterns-structural:proxy' => [
        'choice' => ['Proxy and Flyweight', 'mid-level', 'interview-patterns', 'Use a Proxy to control access, remote calls, or lazy initialization. Use Flyweight to share immutable intrinsic state and keep caller-specific state outside the shared object. Measure the benefit before adding indirection.'],
    ],
    'se:patterns-behavioral:strategy' => [
        'choice' => ['Strategy, State, and Template Method', 'mid-level', 'interview-patterns', 'Inject an interchangeable algorithm with Strategy. Use State for behavior that follows lifecycle transitions. Use Template Method when a base operation owns a fixed workflow and delegates narrow hooks.'],
        'interpreter' => ['Interpreter and rule representation', 'senior', 'interview-patterns', 'Know when a small stable grammar earns a structured interpreter. Compare an existing parser or a simple lookup when the grammar grows or remains tiny.'],
    ],
    'se:patterns-behavioral:observer' => [
        'choice' => ['Observer, Mediator, and queue-backed events', 'mid-level', 'interview-patterns', 'Use Observer for one-to-many notification and Mediator to centralize interactions among peers. Define ordering, subscriber failures, retries, and observability when events leave the process.'],
    ],
    'se:patterns-behavioral:command' => [
        'choice' => ['Command, Memento, and durable undo', 'mid-level', 'interview-patterns', 'Represent a request as an object when it must be queued or audited. Use a Memento for a restorable snapshot. Handle external side effects with a compensating operation when state restoration alone cannot undo them.'],
    ],
    'se:patterns-behavioral:state' => [
        'choice' => ['State, transition tables, and Strategy', 'mid-level', 'interview-patterns', 'Make legal transitions and failure outcomes explicit. Consider a table for a compact lifecycle and State objects when each lifecycle state has substantial behavior.'],
    ],
    'se:patterns-behavioral:chain-of-responsibility' => [
        'choice' => ['Chain of Responsibility and middleware', 'mid-level', 'interview-patterns', 'Trace ordering, short-circuiting, and what happens when no handler accepts the request. Name which handlers observe exceptions or responses on the way back.'],
        'iterator' => ['Iterator and traversal without exposing representation', 'junior', 'interview-patterns', 'Expose sequential traversal independently from storage. Decide whether traversal can be repeated and how mutations or cursor lifetimes affect consumers.'],
        'visitor' => ['Visitor and double dispatch', 'senior', 'interview-patterns', 'Use Visitor to add operations over a comparatively stable set of element types. Explain why adding an element type then requires changes to visitors.'],
    ],
    '7-3' => [
        'choice' => ['Repository, Active Record, and Eloquent', 'mid-level', 'interview-repository', 'Use a Repository for domain-oriented access where the boundary pays for itself. Recognize Active Record as tying record persistence to the model, and avoid a wrapper that simply repeats every Eloquent operation.'],
        'active-record' => ['When direct Active Record is enough', 'mid-level', 'interview-active-record', 'Keep simple persistence readable with direct model operations. Introduce a separate read or write abstraction when domain operations and query requirements earn it.'],
    ],
];
