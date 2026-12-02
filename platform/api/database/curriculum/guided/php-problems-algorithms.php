<?php

$lab = require __DIR__.'/support/design-lab.php';
$algorithms = ['MIT 6.006 algorithms and data structures' => 'https://ocw.mit.edu/courses/6-006-introduction-to-algorithms-fall-2011/'];
$arrays = ['PHP arrays' => 'https://www.php.net/manual/en/language.types.array.php'];

return [
    '25-5' => $lab(
        'Sort intervals by start before scanning. A new interval can extend the current merged end but cannot shorten it. Under a closed-interval policy, two intervals sharing an endpoint overlap.',
        'Keep an enclosing interval when a smaller one is nested inside it.',
        ['Run the starter against [1,8], [2,3], and [7,9].', 'When absorbing an overlap, preserve the greatest end seen.', 'Check disjoint intervals, touching endpoints, and empty input.'],
        'Starter returns [1,3] and [7,9]. The fix returns [1,9].',
        'The new endpoint summarizes everything merged so far.',
        <<<'PHP'
function intervals(array $items): array
{
    usort($items, fn (array $a, array $b) => $a[0] <=> $b[0]);
    $merged = [];
    foreach ($items as [$start, $end]) {
        $last = count($merged) - 1;
        if ($last >= 0 && $start <= $merged[$last][1]) {
            $merged[$last][1] = $end;
        } else {
            $merged[] = [$start, $end];
        }
    }
    return $merged;
}
echo json_encode(intervals([[1, 8], [2, 3], [7, 9]])), PHP_EOL;
PHP,
        '$merged[$last][1] = $end;',
        '$merged[$last][1] = max($merged[$last][1], $end);',
        ['Nested range cannot shorten the union' => 'intervals([[1, 8], [2, 3], [7, 9]]) === [[1, 9]]', 'Touching closed ranges overlap' => 'intervals([[5, 8], [2, 5]]) === [[2, 8]]', 'Disjoint ranges remain separate' => 'intervals([[6, 7], [1, 2]]) === [[1, 2], [6, 7]]', 'Empty input works' => 'intervals([]) === []'],
        ['PHP usort' => 'https://www.php.net/manual/en/function.usort.php'] + $algorithms,
        'A maintenance calendar merges closed time ranges [8,12], [9,10], [11,14], and [17,19].',
        [
            ['What is the merged output?', '[8,14] and [17,19]', 'The nested range does not shrink the first range, which later extends to 14.', '[8,10], [11,14], and [17,19]', 'The nested range wrongly shrinks the first.', '[8,19]', 'There is a gap after 14.'],
            ['Why sort by start before merging?', 'Later ranges can be compared with the most recent merged range', 'Earlier completed ranges end before the next start.', 'Sorting guarantees all intervals overlap', 'Disjoint ranges still exist.', 'It makes every start equal', 'Ordering does not change values.'],
            ['What comparison fits half-open ranges if touching must stay separate?', 'Next start strictly less than the merged end', 'The shared endpoint is outside the interval ending there.', 'Next start less than or equal to the merged end', 'That would merge touching ranges.', 'Next end strictly greater than the previous start only', 'That ignores whether the next start reaches the current end.'],
            ['What is the complexity for arbitrary unsorted input?', 'O(n log n) for sorting plus an O(n) merge scan', 'Sorting dominates in a comparison-based implementation.', 'O(n²) because all pairs must be examined', 'A sorted scan avoids comparing every pair.', 'O(1) time for more than one interval', 'Each interval must be considered.'],
        ],
        ['State the sweep invariant after processing an interval.', 'The result is the union of the processed intervals in sorted disjoint ranges. Only the last range can overlap the next range, and its endpoint is the greatest accumulated end.'],
        ['Give a regression that fails when a nested interval shrinks the merged end.', 'Use [1,8], [2,3], and [7,9]. The whole union is [1,9]. Include a separate closed touching case to pin down the endpoint policy.'],
    ),
    '25-6' => $lab(
        'If the running sum is S, each earlier prefix with sum S−target marks one contiguous subarray ending here. Count all occurrences of that prefix. The empty prefix has sum zero and lets subarrays start at index zero.',
        'Count target-sum subarrays that start at the first element as well as those later in the list.',
        ['Run [3] and [1,-1,1] against target 3 and target 1 respectively.', 'Seed the prefix frequency map with one zero-sum prefix.', 'Check repeated zeros and negative input.'],
        'Starter misses subarrays that begin at index zero. Fixed finds [3] and all three target-1 subarrays in [1,-1,1].',
        'Before the first element, no values have been consumed and the running sum is zero.',
        <<<'PHP'
function counts(array $values, int $target): int
{
    $prefixes = [];
    $running = $total = 0;
    foreach ($values as $value) {
        $running += $value;
        $total += $prefixes[$running - $target] ?? 0;
        $prefixes[$running] = ($prefixes[$running] ?? 0) + 1;
    }
    return $total;
}
echo counts([1, -1, 1], 1), PHP_EOL;
PHP,
        '$prefixes = [];',
        '$prefixes = [0 => 1];',
        ['Subarray starting at zero is counted' => 'counts([3], 3) === 1', 'Negative values and multiple paths' => 'counts([1, -1, 1], 1) === 3', 'Repeated zero prefixes carry frequencies' => 'counts([0, 0], 0) === 3', 'No empty subarray counted' => 'counts([], 0) === 0'],
        $arrays + $algorithms,
        'A ledger scans deltas [2, −2, 2] and needs the number of contiguous segments whose net change is 2.',
        [
            ['How many segments qualify?', '3', 'Both individual 2s and the whole list qualify.', '2', 'That misses the whole range.', '4', 'No remaining contiguous range sums to 2.'],
            ['Why store a frequency for each prefix sum?', 'Several start positions can yield the same earlier sum', 'Each earlier occurrence contributes a different subarray.', 'The running sum can never repeat', 'Zeros and signed deltas can make it repeat.', 'Only the oldest start can satisfy the target', 'Every matching earlier prefix counts.'],
            ['Why add the current prefix after looking up matches?', 'The count excludes an empty suffix ending at the same position', 'Using current prefix too early can falsely count a zero-length segment for target zero.', 'It changes all negative values to positives', 'Insertion does not change input values.', 'The array would otherwise sort itself', 'Map insertion does not sort the input.'],
            ['Why is an always-shrink-on-large-sum window insufficient for arbitrary signed values?', 'Extending the window can decrease the sum', 'The monotonic assumption is false when negatives exist.', 'A contiguous range cannot contain a negative', 'The scenario permits signed deltas.', 'A hash lookup requires values in sorted order', 'This map uses prefix values and original scan order.'],
        ],
        ['Derive the required earlier sum when current sum is S.', 'A contiguous range sum equals S minus the earlier prefix, so the required earlier value is S−target. Add its frequency, then insert the current prefix.'],
        ['Which cases detect missing zero and duplicate-frequency mistakes?', 'Use a one-element exact match and [0,0] with target zero, which should count three nonempty ranges.'],
    ),
    '25-7' => $lab(
        'Breadth-first search uses a queue to discover unweighted paths in increasing number of edges. Keep one predecessor per visited node. LIFO can find a valid route that has more edges.',
        'Find a shortest path even when the last enqueued branch leads to a longer route.',
        ['Run the graph with a short B branch and longer C branch.', 'Replace removal from the tail with FIFO removal.', 'Check direction, unreachable target, and start equal to end.'],
        'Starter takes A → C → D → E. Fixed takes A → B → E.',
        'The frontier must finish an entire distance layer before exploring the next one.',
        <<<'PHP'
function path(array $graph, string $start, string $end): ?array
{
    $frontier = new SplQueue();
    $frontier->enqueue($start);
    $parent = [$start => null];
    while (!$frontier->isEmpty()) {
        $node = $frontier->pop();
        if ($node === $end) {
            $answer = [];
            for ($at = $node; $at !== null; $at = $parent[$at]) { $answer[] = $at; }
            return array_reverse($answer);
        }
        foreach ($graph[$node] ?? [] as $neighbor) {
            if (array_key_exists($neighbor, $parent)) { continue; }
            $parent[$neighbor] = $node;
            $frontier->enqueue($neighbor);
        }
    }
    return null;
}
$graph = ['A' => ['B', 'C'], 'B' => ['E'], 'C' => ['D'], 'D' => ['A', 'E']];
echo json_encode(path($graph, 'A', 'E')), PHP_EOL;
PHP,
        '$frontier->pop()',
        '$frontier->dequeue()',
        ['Shortest route chosen' => 'path($graph, "A", "E") === ["A", "B", "E"]', 'Start equals end' => 'path($graph, "C", "C") === ["C"]', 'Unreachable target returns null' => 'path($graph, "A", "Z") === null', 'Edges remain directed' => 'path($graph, "E", "A") === null'],
        ['PHP SplQueue' => 'https://www.php.net/manual/en/class.splqueue.php'] + $algorithms,
        'A diagram has directed unweighted edges S→U,V; U→T; V→W; W→T. The queue enqueues U before V.',
        [
            ['Which returned path has the fewest edges?', 'S→U→T', 'It has two edges while the V route has three.', 'S→V→W→T', 'This is valid but longer.', 'T→U→S', 'The edges are directed the other way.'],
            ['What guarantees U and V are processed before W?', 'A FIFO frontier', 'All earlier discovered nodes at the current depth are handled first.', 'A LIFO frontier', 'It can process a newly added deeper node first.', 'Sorting each output node alphabetically', 'Sorted labels do not establish depth.'],
            ['Why store parent links rather than a copy of every path?', 'Each discovered node needs only one link for reconstruction', 'This avoids extending a full path array for every frontier entry.', 'A target never has multiple incoming edges', 'One selected predecessor is enough despite several incoming edges.', 'A path does not depend on order', 'Order and connectivity are essential.'],
            ['Which result represents a directed graph with no route to T?', 'An explicit absence after the frontier empties', 'Every reachable vertex has been considered.', 'Return T alone regardless of start', 'That is only valid when start equals T.', 'Follow edges in reverse without stating it', 'Doing so changes which paths are allowed.'],
        ],
        ['Explain why first discovery establishes shortest distance.', 'A FIFO queue expands distance layers in order. When first discovering a node through a parent at distance d, any shorter path would have discovered it in an earlier layer.'],
        ['What regression distinguishes FIFO and LIFO?', 'Use two routes of different lengths, with the most recently enqueued neighbor leading to the longer route. Verify both returned node identities and minimal length.'],
    ),
    '25-8' => $lab(
        'For unlimited positive coin denominations, the best solution for amount a can be built from an already reachable amount a−coin. Check each choice. A greedy preference for large coins can fail for some denomination sets.',
        'Find the minimum number of coins for each reachable nonnegative amount.',
        ['Run amount 6 with denominations 1, 3, 4.', 'Compare candidate counts against the best count found so far.', 'Verify zero, unreachable, and a case requiring repeated use of a denomination.'],
        'Starter can overwrite an optimum with a worse later candidate. Fixed finds two 3-value coins.',
        'An earlier combination can remain best after a new denomination is considered.',
        <<<'PHP'
function coins(array $denominations, int $amount): int
{
    $best = array_fill(0, $amount + 1, null);
    $best[0] = 0;
    for ($value = 1; $value <= $amount; $value++) {
        foreach ($denominations as $coin) {
            if ($coin > $value || $best[$value - $coin] === null) { continue; }
            $candidate = 1 + $best[$value - $coin];
            $best[$value] = $candidate;
        }
    }
    return $best[$amount] ?? -1;
}
echo coins([1, 3, 4], 6), PHP_EOL;
PHP,
        '$best[$value] = $candidate;',
        '$best[$value] = min($best[$value] ?? $candidate, $candidate);',
        ['Two 3-value coins win' => 'coins([1, 3, 4], 6) === 2', 'Exact zero requires no coins' => 'coins([2], 0) === 0', 'Unreachable is explicit' => 'coins([2, 4], 3) === -1', 'A denomination can be reused' => 'coins([4], 12) === 3'],
        $algorithms,
        'A change system may use unlimited coins 1, 3, and 4. The requested amount is 6.',
        [
            ['Which choice uses the fewest coins?', '3 + 3', 'It takes two coins and no single coin has value 6.', '4 + 1 + 1', 'Greedy produces three coins.', '1 + 1 + 1 + 1 + 1 + 1', 'That is valid but uses six.'],
            ['What does the zero-amount state store?', 'A minimum count of zero', 'Zero is reachable using no coins.', 'An unreachable sentinel', 'Zero is the base state for valid combinations.', 'The smallest denomination', 'The table stores counts.'],
            ['How do you extend an unreachable smaller amount?', 'Skip that predecessor', 'There is no valid partial combination to extend.', 'Treat its missing count as zero', 'That invents a reachable solution.', 'Always select the largest coin even when it exceeds the amount', 'It is not a valid predecessor choice.'],
            ['For A target and d denominations, what work does this table use?', 'O(A·d) time and O(A) table space', 'It scans each denomination for each amount.', 'O(log A) time and constant table storage', 'It fills every amount up to A.', 'O(d) time regardless of A', 'A controls the number of rows considered.'],
        ],
        ['State the recurrence and the base case.', 'The best for zero is zero. For every positive amount, take the minimum of one plus the best reachable state at amount minus one allowed coin. Leave it unreachable if no candidate exists.'],
        ['Which cases separate correctness from greedy and invalid initialization?', 'Use [1,3,4] with 6 to catch greedy assumptions, [2,4] with 3 to catch invalid reachability, and amount zero for the base state.'],
    ),
    '25-9' => $lab(
        'Stable deduplication counts identities already seen and appends each first occurrence to the result. Updating a keyed result on every encounter can preserve key order while silently replacing the original record.',
        'Preserve the first received event payload when the same ID appears again.',
        ['Run a feed with an updated duplicate between distinct events.', 'Store a record only the first time its ID is seen.', 'Verify exact order and payloads, not just distinct IDs.'],
        'Starter returns the replacement body for event 17. Fixed returns its original body.',
        'Two outputs can have the same IDs in the same order but different payloads.',
        <<<'PHP'
function firstEvents(array $events): array
{
    $byId = [];
    foreach ($events as $event) {
        $byId[$event['id']] = $event;
    }
    return array_values($byId);
}
$events = [['id' => 17, 'body' => 'first'], ['id' => 3, 'body' => 'other'], ['id' => 17, 'body' => 'later']];
echo json_encode(firstEvents($events)), PHP_EOL;
PHP,
        '$byId[$event[\'id\']] = $event;',
        '$byId[$event[\'id\']] ??= $event;',
        ['First payload retained' => 'firstEvents($events)[0]["body"] === "first"', 'IDs stay in first-arrival order' => 'array_column(firstEvents($events), "id") === [17, 3]', 'Distinct identical-looking bodies remain' => 'count(firstEvents([["id" => 4, "body" => "x"], ["id" => 5, "body" => "x"]])) === 2', 'Empty feed remains empty' => 'firstEvents([]) === []'],
        $arrays,
        'A feed receives A:first, B:second, A:later, and C:third. Its contract keeps the first record per event ID, in first-arrival order.',
        [
            ['Which sequence is correct?', 'A:first, B:second, C:third', 'The duplicate cannot overwrite the original.', 'A:later, B:second, C:third', 'The IDs are ordered correctly, but the payload rule fails.', 'B:second, A:later, C:third', 'This also changes the first-arrival order.'],
            ['What should determine whether two events are duplicates?', 'The event identity specified by the contract', 'Equal payloads can be distinct events.', 'Equality of every displayed field', 'A repeat ID may be delivered with different data.', 'Arrival order alone', 'The same position cannot establish identity across records.'],
            ['Which evidence is missed by testing only result length?', 'Whether the correct first payload and order survived', 'Several flawed implementations can return three items.', 'Whether the input list is larger than the output', 'Length already provides that comparison.', 'Whether the code compiled on a specific browser', 'Compilation is a different check.'],
            ['What complexity advantage does a seen-ID map provide?', 'Expected constant lookup per event and linear scan time', 'It avoids repeatedly searching the whole result.', 'No extra storage even for all unique IDs', 'The map can grow.', 'Automatic stable payload merging for duplicates', 'Merge policy must be defined in code.'],
        ],
        ['Explain the difference between stable identity order and first-payload retention.', 'Track first occurrence by identity. Preserving key insertion order alone is insufficient if later records overwrite the value stored at that key.'],
        ['Give a test that catches a map overwrite bug.', 'Use one ID twice with different payloads around a different ID. Assert exact output payloads and first-arrival identity order.'],
    ),
];
