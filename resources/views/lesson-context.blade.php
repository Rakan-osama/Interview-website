@switch($lesson->slug)
    @case('encapsulation-and-invariants-3')
        <x-card class="mb-3">
            <h2>Before · Visibility alone cannot protect stock</h2>
            <p>Our invariant is that available stock never falls below zero. A private field with an unrestricted setter still lets a caller break that rule.</p>
            <x-code-block language="php" label="Counterexample" :code="'final class Stock {
    private int $available = 5;
    public function setAvailable(int $value): void {
        $this->available = $value;
    }
}
$stock = new Stock();
$stock->setAvailable(-1);'" />
            <p class="mt-3">Expose a reservation instead. Check quantity and stock before mutating either. This protects one object in memory. Concurrent orders still need a transaction or a conditional database update.</p>
            <details><summary>Interview question · Is a getter always safe?</summary>
                Returning a mutable object can expose state by reference. Prefer a value or an immutable snapshot when callers must not change it.
            </details>
        </x-card>
        @break
    @case('left-join-pitfalls-2')
        <x-card class="mb-3">
            <h2>Trace the outer join</h2>
            <table class="table">
                <caption>Only active members qualify. Every team survives.</caption>
                <thead><tr><th>Team</th><th>Input member</th><th>Joined ID</th></tr></thead>
                <tbody>
                    <tr><td>1</td><td>10, active</td><td>10</td></tr>
                    <tr><td>2</td><td>20, inactive</td><td>NULL</td></tr>
                    <tr><td>3</td><td>None</td><td>NULL</td></tr>
                </tbody>
            </table>
            <p>Moving the active filter to WHERE drops both NULL rows. In this SQLite example, inspect EXPLAIN QUERY PLAN for the team scan and the member lookup. The MariaDB lab uses EXPLAIN instead.</p>
        </x-card>
        @break
    @case('ip-routing-and-tcp-connections')
        <x-card class="mb-3">
            <h2>Opening a TCP connection</h2>
            <figure class="output-panel">
                <div>Client → SYN → Server</div>
                <div>Client ← SYN + ACK ← Server</div>
                <div>Client → ACK → Server</div>
                <figcaption class="mt-2">An acknowledgement confirms transport delivery. It cannot prove that a payment was committed.</figcaption>
            </figure>
            <p>If the response is lost, retry a payment with the same idempotency key so that the application can recognize the earlier request.</p>
        </x-card>
        @break
@endswitch
