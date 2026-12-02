<?php

$addition = require dirname(__DIR__).'/guided/support/lesson-addition.php';

return [
    $addition(
        'php-oop:anonymous-classes', 'php-oop-anonymous-class-implementations', 'Anonymous Classes and Substitutable Dependencies', 'php',
        ['php-oop-anonymous', 'php-oop-manual'],
        'An anonymous class declaration creates a concrete implementation without a name you choose. It can implement interfaces and satisfy the same type checks and visibility rules as a named class.',
        'A small concrete replacement helps verify behavior when the real dependency performs external work such as sending mail or reading the current time.',
        'A constructor typed to one production class rejects another implementation even if both implement the same intended interface.',
        'Choose production implementations at the entry point and keep the identifier or API consumed by the service stable enough to support alternatives.',
        'Use an anonymous implementation for a focused local substitute. A named substitute pays off when tests need to reuse substantial behavior.',
        ['Anonymous class' => 'A class defined in an expression without a user-supplied persistent class name.', 'Interface implementation' => 'A concrete fulfillment of all required public method signatures.', 'Test fake' => 'A controlled implementation used to verify behavior without an external service.', 'Composition boundary' => 'A place that selects concrete dependencies for the application.'],
    ),
];
