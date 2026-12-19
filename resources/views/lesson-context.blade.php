@switch($lesson->slug)
    @case('complexity-analysis-0')
        @if(isset($content['guide'])) @break @endif
        <section class="concept-panel">
            <h2>How the work grows</h2>
            <p>Compare two lists of the same size with no matching IDs. Increasing both lists tenfold multiplies the nested scan's work by 100. Building a lookup set and checking each record takes ten times as many operations.</p>
            <x-learning.results :columns="['IDs per list','Nested comparisons','Set inserts + lookups']" :rows="[['100','10,000','200'],['1,000','1,000,000','2,000']]" caption="Operation counts for the worked example. Individual operations can take different amounts of time." />
            <a href="#examples">Explore the PHP example <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
        </section>
        @break
    @case('encapsulation-and-invariants-3')
        @if(isset($content['guide'])) @break @endif
        <p>Stock cannot fall below zero. A private field still permits invalid writes through an unrestricted public setter.</p>
        <x-learning.comparison language="php" filename="Inventory.php"
            :before="'final class Stock {
    private int $available = 5;
    public function setAvailable(int $value): void {
        $this->available = $value;
    }
}
$stock = new Stock();
$stock->setAvailable(-1);'"
            :after="'final class Inventory
{
    private int $stock = 10;

    public function reserve(int $quantity): void
    {
        if ($quantity <= 0 || $quantity > $this->stock) {
            throw new InvalidArgumentException(\'Invalid quantity\');
        }
        $this->stock -= $quantity;
    }
}'">The setter accepts −1. Validate a reservation before changing stock.</x-learning.comparison>
        <x-learning.callout title="Trade-off">A method protects one instance. Concurrent orders still need a transaction or a conditional database update.</x-learning.callout>
        <x-learning.callout title="Interview tip">Is a getter always safe? A mutable return object can expose state. Consider an immutable snapshot.</x-learning.callout>
        @break
    @case('left-join-pitfalls-2')
        <x-learning.comparison language="sql"
            before="SELECT teams.id, members.id
FROM teams
LEFT JOIN members ON members.team_id = teams.id
WHERE members.active = 1;"
            after="SELECT teams.id, members.id
FROM teams
LEFT JOIN members
  ON members.team_id = teams.id AND members.active = 1
ORDER BY teams.id;">The WHERE condition rejects unmatched rows and teams whose only members are inactive. The ON clause filters matches while preserving every team.</x-learning.comparison>
        <x-learning.results :columns="['Team','Input member','Joined ID']" :rows="[[1,'10, active',10],[2,'20, inactive',null],[3,'None',null]]" caption="Trace the outer join with the example data" />
        <x-learning.plan query="SELECT t.id, m.id FROM teams t LEFT JOIN members m ON m.team_id = t.id AND m.active = 1 ORDER BY t.id;">
            Inspect how SQLite scans teams and finds qualifying members. MariaDB uses EXPLAIN. Index choices depend on statistics and available indexes.
        </x-learning.plan>
        <x-learning.callout title="Interview tip">What happens with two active members? The team appears twice, once for each match. COUNT(m.id) excludes the NULL produced by an unmatched row.</x-learning.callout>
        @break
    @case('ip-routing-and-tcp-connections')
        <h2>Opening a TCP connection</h2>
        <figure class="output-panel">
            <div>Client → SYN → Server</div>
            <div>Client ← SYN + ACK ← Server</div>
            <div>Client → ACK → Server</div>
        </figure>
        <x-learning.callout title="Payment retry scenario">TCP acknowledgement does not prove that a payment was committed. If the response is lost, retry with the same idempotency key.</x-learning.callout>
        @break
    @case('load-balancer')
        <h2>Choosing an eligible replica</h2>
        <x-learning.diagram name="load-balancer" caption="Exclude unhealthy and draining replicas before comparing active requests. D has five requests and C has twelve." />
        <x-learning.callout title="Trade-off">Counting requests ignores their cost. A replica with one slow report may be busier than one serving several cached lookups.</x-learning.callout>
        @break
    @case('transactional-outbox-recovery-and-replay')
        <h2>After an interrupted delivery</h2>
        <x-learning.diagram name="outbox" caption="Write the order and event in one transaction. A relay can retry delivery, so the recipient deduplicates by event ID." />
        @break
    @case('two-sum-with-stable-indices-0')
        <h2>Performance comparison</h2>
        <x-learning.results :columns="['Approach','Time','Extra space']" :rows="[['Check each pair','O(n²)','O(1)'],['Remember earliest indices','Expected O(n)','O(n)']]" caption="The hash map trades memory for fewer lookups." />
        <a href="{{ route('labs',['program'=>3]) }}">Run the six Two Sum tests</a>
        @break
@endswitch
