<?php

$addition = require dirname(__DIR__).'/guided/support/lesson-addition.php';

return [
    ['before' => '1-9'] + $addition(
        'php-oop:instance-state', 'php-classes-and-instance-state', 'Classes, Objects and Instance State', 'php',
        ['php-oop-manual', 'php-object-references'],
        'Using new creates an instance with its own property values. A call on that object binds $this to the receiving object, allowing one method definition to work on many independent collections of fields.',
        'Application objects often model independent things such as carts, files, or drafts. Keeping mutable state on the instance prevents one user’s operation from changing another instance.',
        'A private static property is private to the class, but all of its instances still see the same static field.',
        'When a service is declared as a shared container binding, verify whether its instance fields can outlive a request before storing caller-specific data.',
        'Shared immutable constants work for domain-wide values. Mutable counts, phases and timestamps usually belong to the individual domain object.',
        ['Class' => 'Definition that declares a family of object operations and storage.', 'Instance' => 'An individual object created from a class.', 'Static property' => 'Field stored at class scope.', 'Initialization' => 'Explicit assignment that makes a typed property ready to use.'],
    ),
    ['before' => '1-9'] + $addition(
        'php-oop:method-parameters', 'php-oop-method-parameters', 'Method Parameters and Return Types', 'php',
        ['php-strict-types', 'php-named-arguments'],
        'The method signature defines how arguments bind and which value can leave the method. Pass-by-reference is an independent choice about whether the called method can update a caller’s variable.',
        'Understanding how PHP binds arguments makes calling code predictable when defaults and lists are both involved.',
        'Processing only index zero of a variadic list silently drops every later argument. The empty-list and two-value cases exercise different boundaries.',
        'Library maintainers should treat public parameter names as compatibility-sensitive whenever clients can call methods with PHP named arguments.',
        'A pure calculation usually reads clearly when the caller assigns a return value. An explicit reference parameter can make sense for a carefully documented in-place API.',
        ['Parameter' => 'A named input in the method declaration.', 'Argument' => 'A value supplied at a call site.', 'Variadic parameter' => 'The trailing parameter that collects extra arguments.', 'Reference parameter' => 'A parameter bound to storage that the calling code can observe.'],
    ),
    ['before' => '1-3'] + $addition(
        'php-oop:resource-lifetime', 'php-oop-destructors-and-cleanup', 'Destructors and Resource Cleanup', 'php',
        ['php-oop-constructors', 'php-exceptions'],
        'A destructor follows the lifetime of the PHP object, which can differ from the end of a logical operation. An explicit release in finally gives the owning code a predictable boundary for both normal returns and exceptions.',
        'Long-running processes keep resources alive across independent jobs when references or long-lived services retain their objects.',
        'Assuming destruction runs after any one method call can keep a stream or lock open until much later.',
        'Test with a reference that outlives the operation so a successful cleanup assertion cannot merely rely on PHP destroying the object immediately.',
        'A destructor fallback can help with release. Use clear ownership and safe repeated cleanup when an import or export must release resources promptly.',
        ['Destructor' => 'A PHP object method invoked when the runtime destroys that object.', 'Resource owner' => 'The part of the program responsible for acquiring and releasing a handle.', 'Finally block' => 'Code that runs as the protected block exits under normal exception and return control flow.', 'Idempotent cleanup' => 'Resource release that is safe if called again after success.'],
    ),
    ['before' => '1-6'] + $addition(
        'php-oop:method-overrides', 'php-oop-method-overrides', 'Inheritance and Method Overriding', 'php',
        ['php-oop-manual', 'php-oop-inheritance'],
        'A method call on a child dispatches to its most specific visible implementation. PHP checks compatibility during class declaration, and callers still rely on the behavioral promises made by the base class.',
        'Polymorphic callers can use different implementations when they all meet the shared contract.',
        'An override can satisfy the PHP signature while dropping mandatory behavior, such as an identifier clients depend on.',
        'Use the PHP 8.3 Override attribute to detect accidental renames of inherited methods during build or test runs.',
        'Composition avoids tight coupling to a base implementation. Inheritance is useful when a stable subtype contract and protected extension points are deliberate.',
        ['Override' => 'A more specific implementation of an inherited method.', 'Parent scope' => 'The parent:: selector for accessing the base implementation.', 'Final method' => 'An inherited operation that subclasses cannot override.', 'Visibility' => 'Access available from public callers, the inheritance family, or the declaring class.'],
    ),
    $addition(
        'php-oop:object-cloning', 'php-oop-object-cloning', 'Object Identity and Cloning', 'php',
        ['php-object-references', 'php-oop-cloning'],
        'Copying a PHP variable that holds an object preserves the original object identity. Cloning creates a new outer identity and the class can decide which mutable children to copy in its clone hook.',
        'A business workflow may need an editable draft derived from an approved object while keeping the approved data intact.',
        'A different outer identity does not show whether a nested mutable field is independent.',
        'When cloning aggregate state, inspect which children are intended to be truly independent and which references represent external services or immutable values.',
        'Copying mutable children has a cost. Immutable value objects and explicit copy factories can make the chosen copy boundary easier to audit.',
        ['Identity' => 'The particular object a variable identifies.', 'Shallow clone' => 'A new outer object whose nested object handles are initially shared.', 'Clone hook' => 'The __clone method invoked on a newly copied object.', 'Aliasing' => 'Multiple variables or properties refer to the same mutable object.'],
    ),
];
