<?php

return [
    'php-runtime:fibers' => [
        'title' => 'Fibers, suspension and worker lifetimes', 'sources' => ['lab-fibers', 'php-manual'],
        'definition' => 'A PHP Fiber owns a suspendable call stack. Suspending transfers control to its caller and resuming returns a value to the suspension point. Scheduling and nonblocking I/O remain responsibilities of the runtime around it.',
        'context' => 'PHP 8.1 or later. Trace a worker that pauses to obtain an external result. No event loop is installed.',
        'artifact' => '$f = new Fiber(fn() => 2 * Fiber::suspend(7)); $out = $f->start(); $resumed = $f->resume(5); echo $f->getReturn();',
        'mistake' => 'Wrapping a blocking database call in a Fiber still occupies the executing thread while that call waits.',
        'experiment' => 'Start two jobs in one process. Suspend both after assigning different tenant IDs to the same static field, then resume the first.',
        'terms' => ['Fiber' => 'A separately suspendable call stack.', 'Suspension' => 'Yielding control to the caller.', 'Scheduler' => 'Policy selecting which task resumes next.', 'Blocking I/O' => 'A call that prevents the thread from doing other work while waiting.'],
        'questions' => [
            ['What is the difference between a Fiber and an OS thread?', 'Fibers cooperate by suspending explicitly. The OS can schedule threads independently.', 'CPU-heavy code without suspension prevents peers in the same event loop from progressing.'],
            ['What does start return in the example?', 'The value 7 passed to suspend reaches the caller of start.', 'The multiplication has not finished. The Fiber waits for the value supplied by a later resume call.'],
            ['Which value is printed and what does resume return?', 'The program prints 10. The terminating resume returns null.', 'The suspended expression receives 5, so the function returns twice that value. Read a terminated Fiber result with getReturn.'],
            ['How would you overlap two network requests?', 'Start nonblocking requests, register readiness with an event loop and suspend each task until its operation is ready.', 'An ordinary blocking client prevents the loop from dispatching other ready work. Test with two controlled delayed endpoints.'],
            ['Why can two suspended jobs observe the wrong tenant?', 'Their stacks are separate but static fields and shared services remain process-wide.', 'Pass an immutable tenant context per job. Interleave starts and resumes and assert that each output contains its original tenant.'],
            ['How do you handle failure during a resumed operation?', 'Handle the exception around resume and put resource cleanup in a finally block inside the task.', 'Define cancellation and timeouts at the scheduler boundary. Verify that a failed job releases its connection and a subsequent job can proceed.'],
        ],
    ],
];
