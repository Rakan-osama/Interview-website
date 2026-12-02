<?php

$lab = require __DIR__.'/support/design-lab.php';
$constructors = ['PHP constructors and destructors' => 'https://www.php.net/manual/en/language.oop5.decon.php'];

return [
    'php-oop:resource-lifetime' => $lab(
        'An object can own a resource that needs to close after use. A destructor runs when PHP destroys the object. If cleanup has a specific business deadline, put a deliberate close operation in finally so success and failure release it at that boundary.',
        'Close a simulated file when an import fails, even while the caller retains the file object.',
        ['Run the rejected import and inspect whether the file is still open in the catch block.', 'Keep the destructor as a fallback. Place the explicit close in finally.', 'Repeat a valid import and confirm that it closes the file too.'],
        'The failed import prints still open initially and closed after the repair. A successful import still returns the result and also closes the file.',
        'The caller references the file after the operation. The destructor has no reason to run yet.',
        <<<'PHP'
final class ImportFile
{
    public bool $open = true;

    public function close(): void
    {
        $this->open = false;
    }

    public function __destruct()
    {
        $this->close();
    }
}
function importFile(ImportFile $file, bool $reject): int
{
    if ($reject) {
        throw new InvalidArgumentException('Invalid header');
    }
    return 8;
}
$rejected = new ImportFile();
try {
    importFile($rejected, true);
} catch (InvalidArgumentException $error) {
    $message = $error->getMessage();
    echo $rejected->open ? 'still open' : 'closed', PHP_EOL;
}
$accepted = new ImportFile();
$rows = importFile($accepted, false);
PHP,
        <<<'PHP'
    if ($reject) {
        throw new InvalidArgumentException('Invalid header');
    }
    return 8;
PHP,
        <<<'PHP'
    try {
        if ($reject) {
            throw new InvalidArgumentException('Invalid header');
        }
        return 8;
    } finally {
        $file->close();
    }
PHP,
        ['Rejected file closed before the caller handles failure' => '!$rejected->open', 'Original exception remains available' => '$message === "Invalid header"', 'Successful file closed' => '!$accepted->open', 'Successful import returns its row count' => '$rows === 8'],
        $constructors + ['PHP finally blocks' => 'https://www.php.net/manual/en/language.exceptions.php'],
        'An ExportStream holds a live stream. A queue worker retains its ExportStream object in a local array for debugging. serializeExport throws before calling close, and the next job starts before cleanup.',
        [
            ['Why might ExportStream::__destruct not run before the next job begins?', 'The worker still holds a reference to the object.', 'Its lifetime extends beyond the failed export operation.', 'A thrown exception disables all destructors for the process.', 'The issue is the live reference, not the presence of an exception.', 'The destructor cannot run for an object with public methods.', 'Method visibility does not decide object lifetime.'],
            ['Where should explicit close occur if it is required after either export outcome?', 'In a finally block around the work using the stream.', 'Finally runs even when the protected work returns or throws normally.', 'Only after the return statement in the successful function.', 'That statement is unreachable.', 'Only in the next job before it reads its own records.', 'The original job owns cleanup for the current stream.'],
            ['What must close handle if the destructor later calls it again?', 'A repeated close should be safe or should detect the already closed state.', 'Cleanup may occur at two boundaries when the fallback is retained.', 'It should reopen the stream before closing it.', 'That can create a new side effect.', 'It should always throw for a closed stream.', 'A destructor throwing during cleanup can obscure the failure.'],
            ['Which design makes the resource owner clearest?', 'An explicit owning export operation that acquires and releases the stream.', 'Its lifetime is visible at one boundary.', 'The calling code assumes PHP will always free it before the next logical job.', 'The reference can outlive the job.', 'Every helper independently closes the same open resource.', 'Multiple owners obscure who can still use the stream.'],
        ],
        ['Show how the export preserves its original exception while closing its stream.', 'Wrap the operation with try and finally and keep the close action safe to call again. Avoid replacing a legitimate export exception with an unrelated cleanup error. Preserve both pieces of evidence if closing can independently fail.'],
        ['Design a test that shows explicit cleanup whenever a live reference delays destruction.', 'Keep a reference to the stream outside serialization, force an exception, and assert the resource is already closed while the object remains available. Repeat a successful export to verify its return value and cleanup.'],
    ),
    'php-oop:anonymous-classes' => $lab(
        'An anonymous class is useful for a one-off implementation of an interface. A test can pass a small in-memory object to the same constructor that expects a production implementation, so the service does not need special logic for tests.',
        'Test an order’s outward message with an anonymous recording implementation.',
        ['Find the constructor type that blocks the recording implementation.', 'Depend on the NoticeSender interface so both implementations are accepted.', 'Verify the service sends the intended message only when the input is ready.'],
        'The starter declines the recording implementation. The fixed service accepts it and records exactly one expected order message.',
        'Put the shared contract in the parameter type. Keep the concrete production class as a choice at the entry point.',
        <<<'PHP'
interface NoticeSender
{
    public function send(string $message): void;
}
class MailNoticeSender implements NoticeSender
{
    public function send(string $message): void {}
}
final class OrderNotice
{
    public function __construct(private MailNoticeSender $sender) {}

    public function publish(int $orderNumber, bool $ready): void
    {
        if ($ready) {
            $this->sender->send("Order {$orderNumber} is ready");
        }
    }
}
$recording = new class implements NoticeSender {
    public array $messages = [];
    public function send(string $message): void { $this->messages[] = $message; }
};
$accepted = true;
try {
    $notice = new OrderNotice($recording);
    $notice->publish(14, true);
    $notice->publish(15, false);
} catch (TypeError) {
    $accepted = false;
}
echo $accepted ? implode(', ', $recording->messages) : 'sender not accepted', PHP_EOL;
PHP,
        'private MailNoticeSender $sender',
        'private NoticeSender $sender',
        ['Test implementation accepted' => '$accepted', 'Ready message delivered' => 'in_array("Order 14 is ready", $recording->messages, true)', 'Not-ready message ignored' => '!in_array("Order 15 is ready", $recording->messages, true)', 'Production implementation accepted' => 'new OrderNotice(new MailNoticeSender()) instanceof OrderNotice'],
        [
            'PHP anonymous classes' => 'https://www.php.net/manual/en/language.oop5.anonymous.php',
            'PHP object interfaces' => 'https://www.php.net/manual/en/language.oop5.interfaces.php',
        ],
        'InvoiceReminder depends on Clock::now(): DateTimeImmutable. Its tests need a fixed local time but the production application uses SystemClock.',
        [
            ['What is the useful role of an anonymous class in the reminder test?', 'Implement Clock with a fixed now() value for this test.', 'It satisfies the production-facing contract without contacting external state.', 'Extend a final SystemClock to change its private time fields.', 'A final class cannot be extended and private state is not an extension boundary.', 'Change the system clock for the whole host.', 'That affects unrelated processes and makes tests fragile.'],
            ['What must the anonymous Clock implement to satisfy PHP?', 'The declared interface method with a compatible public signature.', 'An anonymous implementation follows the same interface rules as a named one.', 'Every method present on SystemClock.', 'Only the Clock interface defines the required operations.', 'A static method called time with any return type.', 'That does not implement the interface contract.'],
            ['When would a named fake become clearer?', 'When several tests need the same reusable behavior and setup.', 'A named class can prevent duplication across tests.', 'Whenever the type implements an interface.', 'Both named and anonymous classes may implement interfaces.', 'Only when the return type is a date.', 'The choice depends on ownership and reuse.'],
            ['Which class should the application choose at runtime for real current time?', 'SystemClock selected at the composition boundary.', 'Production wires the real dependency while tests can supply an alternative.', 'The fixed fake from the most recent test.', 'Tests should not change production wiring.', 'The value returned by the Clock interface itself.', 'An interface declaration provides no implementation.'],
        ],
        ['Show how to inject a test clock without changing the reminder code’s business rules.', 'Type the constructor against Clock. Supply SystemClock at application wiring. Construct an anonymous Clock for the test that returns a known DateTimeImmutable value and call the same reminder operation.'],
        ['What fixed-time cases make the reminder test meaningful?', 'Check just before and at the deadline. State whether equality should send the reminder. Confirm both outcomes depend on the injected clock value rather than the host time.'],
    ),
];
