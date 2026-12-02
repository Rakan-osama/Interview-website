<?php

$lab = require __DIR__.'/support/design-lab.php';
$algorithms = ['MIT 6.006 algorithms and data structures' => 'https://ocw.mit.edu/courses/6-006-introduction-to-algorithms-fall-2011/'];
$arrays = ['PHP array semantics' => 'https://www.php.net/manual/en/language.types.array.php'];

return [
    '25-10' => $lab(
        'A fixed-window limiter counts attempts within explicit time buckets. For a 10-second window, use an integer bucket index so seconds 0 through 9 share a budget and second 10 starts a new one.',
        'Reset quota at the start of the next window without sharing counts between users.',
        ['Run the same user’s requests at seconds 0, 9, 9, and 10.', 'Include the current window index in the key.', 'Verify a second user has a separate budget.'],
        'Starter denies the first request at second 10. Fixed starts a new budget at 10.',
        'Use the timestamp divided by the period with integer flooring for nonnegative time.',
        <<<'PHP'
function allow(array &$counts, string $user, int $seconds): bool
{
    $key = $user;
    $counts[$key] = ($counts[$key] ?? 0) + 1;
    return $counts[$key] <= 2;
}
$counts = [];
$outcomes = [allow($counts, 'amy', 0), allow($counts, 'amy', 9), allow($counts, 'amy', 9), allow($counts, 'amy', 10)];
$other = allow($counts, 'lee', 9);
$newSecond = allow($counts, 'amy', 11);
$newThird = allow($counts, 'amy', 11);
echo json_encode($outcomes), PHP_EOL;
PHP,
        '$key = $user;',
        '$key = $user.\':\'.intdiv($seconds, 10);',
        ['Original quota applies' => 'array_slice($outcomes, 0, 3) === [true, true, false]', 'Boundary resets quota' => '$outcomes[3]', 'Users have independent quota' => '$other', 'New window has its own maximum' => '$newSecond && !$newThird'],
        ['PHP intdiv' => 'https://www.php.net/manual/en/function.intdiv.php', 'Laravel rate limiting' => 'https://laravel.com/docs/12.x/rate-limiting'],
        'An upload limiter allows two requests per user in each fixed minute. One user sends two accepted requests at second 59 and tries two more at second 60.',
        [
            ['How many of those four attempts can the fixed-window policy accept?', 'All four', 'Two fall in each adjacent bucket.', 'Only two', 'That would be a different rolling policy.', 'Only three', 'The two windows have separate equal allowances.'],
            ['What should identify the counter?', 'The user and current window bucket', 'Both dimensions distinguish the intended budgets.', 'Only the user', 'Their quota then never changes by window.', 'Only the current second', 'That shares accounts and resets too frequently.'],
            ['What matters when multiple instances increment the same counter?', 'Use shared atomic counter operations with bounded entry retention', 'Each request must contribute as intended across replicas.', 'Allow each replica to enforce its own complete per-user quota', 'A user may multiply their budget across replicas.', 'Place the counter in a browser-only variable', 'The server has no enforceable shared result.'],
            ['Which test exposes accidental use of a sliding policy?', 'Send requests immediately before and after the exact bucket boundary', 'The fixed policy permits both new allocations.', 'Send one initial request', 'Both policies can accept it.', 'Only test users with no previous requests', 'That does not exercise the boundary.'],
        ],
        ['Explain fixed-window accounting and the edge burst.', 'Key by subject and integer time bucket, then atomically check the count against the period limit. A caller may use the old and new quotas in quick succession around a boundary.'],
        ['Specify two boundary checks and one distributed check.', 'Test exhausted quota just before rollover, fresh quota at rollover, and synchronized requests to different servers against one shared counter.'],
    ),
    '25-11' => $lab(
        'A build order must put each dependency before its consumers. Kahn’s algorithm starts with tasks with no unresolved prerequisites, then updates their dependents. Work left after the queue empties indicates that the dependencies cannot all be satisfied.',
        'Report a dependency cycle instead of silently returning a partial build order.',
        ['Run a graph with an independent task and a two-task cycle.', 'Compare the number of outputs with the number of tasks.', 'Verify several valid orders satisfy dependency positions.'],
        'Starter returns just `lint` for the cyclic example. Fixed reports null.',
        'An empty frontier can mean completion or that every remaining task has an unresolved prerequisite.',
        <<<'PHP'
function buildOrder(array $dependencies): ?array
{
    $remaining = array_map('count', $dependencies);
    $dependents = [];
    $queue = new SplQueue();
    foreach ($dependencies as $task => $requires) {
        if ($remaining[$task] === 0) { $queue->enqueue($task); }
        foreach ($requires as $prerequisite) { $dependents[$prerequisite][] = $task; }
    }
    $order = [];
    while (!$queue->isEmpty()) {
        $task = $queue->dequeue();
        $order[] = $task;
        foreach ($dependents[$task] ?? [] as $dependent) {
            if (--$remaining[$dependent] === 0) { $queue->enqueue($dependent); }
        }
    }
    return $order;
}
$cycle = ['lint' => [], 'A' => ['B'], 'B' => ['A']];
echo json_encode(buildOrder($cycle)), PHP_EOL;
PHP,
        'return $order;',
        'return count($order) === count($dependencies) ? $order : null;',
        ['Partial cycle is rejected' => 'buildOrder($cycle) === null', 'Prerequisite precedes dependent' => 'buildOrder(["publish" => ["compile"], "compile" => []]) === ["compile", "publish"]', 'Self-cycle is rejected' => 'buildOrder(["build" => ["build"]]) === null', 'Empty graph is valid' => 'buildOrder([]) === []'],
        ['PHP SplQueue' => 'https://www.php.net/manual/en/class.splqueue.php'] + $algorithms,
        'A build graph contains Setup, Compile requiring Setup, Lint with no prerequisites, and Package requiring Compile and Lint.',
        [
            ['Which complete order is valid?', 'Lint, Setup, Compile, Package', 'Each prerequisite appears before its dependent.', 'Setup, Package, Compile, Lint', 'Package appears before its requirements.', 'Compile, Setup, Lint, Package', 'Compile occurs before Setup.'],
            ['What should the test assert if independent tasks have no tie rule?', 'Each required ordering relation and complete membership', 'Several valid orders may satisfy the graph.', 'Only one arbitrary global ordering', 'It can reject valid topological sorts.', 'Only that Package comes last in one simple fixture', 'It leaves other prerequisite edges unchecked.'],
            ['What does the algorithm observe on a graph with a cycle?', 'The queue can empty while tasks remain unprocessed', 'Every node in the cycle depends on another unresolved node.', 'Every task is repeatedly enqueued', 'This algorithm enqueues only zero-indegree tasks.', 'The cycle automatically receives a valid linear order', 'A cycle makes the edge constraints incompatible.'],
            ['Why validate referenced prerequisite names before sorting?', 'An unknown task should receive an input error rather than be mistaken for a cycle', 'Missing references and cycles are different invalid graph conditions.', 'Missing tasks always sort first', 'A dependency cannot be fulfilled by an undefined task.', 'Names must be sorted alphabetically for the algorithm to work', 'The graph’s edges determine dependency order.'],
        ],
        ['Explain how prerequisite counts control readiness.', 'Initialize each task with its count of unresolved prerequisites. Queue the zero-count tasks. Removing a completed task decrements its dependents, and just-ready tasks enter the queue.'],
        ['Which cases prove the function handles both legal flexibility and cycles?', 'Use independent prerequisites and check edges rather than one exact order. Add a graph with a cycle plus an independent task and require explicit rejection of the partial result.'],
    ),
    '25-12' => $lab(
        'Merge two sorted collections by consuming the smaller front item at each step. When either collection runs out, the remainder of the other is already sorted and must be included.',
        'Restore the tail of a sorted list after the other list is consumed.',
        ['Run lists [1,4] and [2,3,8].', 'Append the unconsumed suffix of each input after the main loop.', 'Verify first and second exhaustion, duplicates, and one empty input.'],
        'Starter outputs [1,2,3,4]. Fixed includes the final 8.',
        'The loop ends as soon as either side runs out, so the other side can still contain values.',
        <<<'PHP'
function mergeSorted(array $left, array $right): array
{
    $i = $j = 0;
    $output = [];
    while ($i < count($left) && $j < count($right)) {
        if ($left[$i] <= $right[$j]) {
            $output[] = $left[$i++];
        } else {
            $output[] = $right[$j++];
        }
    }
    return $output;
}
echo json_encode(mergeSorted([1, 4], [2, 3, 8])), PHP_EOL;
PHP,
        'return $output;',
        'return [...$output, ...array_slice($left, $i), ...array_slice($right, $j)];',
        ['Right tail retained' => 'mergeSorted([1, 4], [2, 3, 8]) === [1, 2, 3, 4, 8]', 'Left tail retained' => 'mergeSorted([1, 9], [2, 3]) === [1, 2, 3, 9]', 'All duplicate occurrences retained' => 'mergeSorted([1, 1], [1, 1]) === [1, 1, 1, 1]', 'An empty input leaves the other intact' => 'mergeSorted([], [2, 3]) === [2, 3]'],
        $algorithms + $arrays,
        'Two services send sorted timestamps [1,5,5,9] and [2,5]. The merged result must keep every occurrence. Ties should take the left input first.',
        [
            ['Which complete sequence is expected?', '[1,2,5,5,5,9]', 'All three 5s and the remaining 9 are retained.', '[1,2,5,9]', 'This incorrectly deduplicates repeated timestamps.', '[1,2,5,5,5]', 'This drops the remainder of the left input.'],
            ['What comparison supports left-first ties?', 'Take the left item when left is less than or equal to right', 'Equality consumes the left source first.', 'Take the right item whenever the values are equal', 'That reverses the declared tie rule.', 'Skip both equal entries', 'Both occurrences must remain.'],
            ['How much time should an ordinary two-pointer merge take?', 'O(n+m)', 'It consumes every item with constant merge work per step.', 'O(n·m)', 'It does not compare every combination.', 'O(log(n+m)) for a complete materialized output', 'It must emit all n+m items.'],
            ['How should a linked-list version attach what remains?', 'Connect the output tail to the remaining already-sorted chain', 'The suffix needs no further cross-list comparison.', 'Drop the remainder to keep node ownership simple', 'That loses required records.', 'Restart comparisons from both original heads', 'That duplicates earlier output and can cause a cycle with reused nodes.'],
        ],
        ['State the invariant for the merged prefix.', 'It contains the smallest consumed items in sorted order, and either current head is the least unused item from its own source. When the other source ends, append the remaining suffix.'],
        ['Which regression cases detect both lost tails and unstable tie handling?', 'Use each side as the first to exhaust, an empty input, and equal timestamps with source labels. The source labels let the test observe left-first ties.'],
    ),
    '25-13' => $lab(
        'For a single buy and later sell, each price is a candidate sale. Subtract the smallest purchase price seen earlier, then update the minimum for later sales. If no profitable trade exists, return zero under this contract.',
        'Prevent the algorithm from treating a later cheap price as an earlier purchase.',
        ['Run [9,8,2] and observe the invalid profit produced from the entire list minimum.', 'Track the minimum encountered during the left-to-right scan.', 'Check a profitable middle opportunity, falling prices, and an empty input.'],
        'Starter claims profit 6 on [9,8,2]. Fixed returns 0.',
        'A sale on day one may not use the price from the final day as its purchase.',
        <<<'PHP'
function profit(array $prices): int
{
    if ($prices === []) { return 0; }
    $minimum = min($prices);
    $best = 0;
    foreach (array_slice($prices, 1) as $price) {
        $best = max($best, $price - $minimum);
        $minimum = min($minimum, $price);
    }
    return $best;
}
echo profit([9, 8, 2]), PHP_EOL;
PHP,
        '$minimum = min($prices);',
        '$minimum = $prices[0];',
        ['Falling prices cannot yield positive profit' => 'profit([9, 8, 2]) === 0', 'Later sale after minimum is used' => 'profit([7, 1, 5, 3, 6, 4]) === 5', 'Best sale can precede the cheapest price' => 'profit([4, 8, 1, 2]) === 4', 'Zero or one day cannot produce profit' => 'profit([]) === 0 && profit([7]) === 0'],
        $algorithms + $arrays,
        'A sensor optimization problem has chronological values [6,10,2,5]. One action can register a starting value and a later action can measure a gain. No action is acceptable if no gain exists.',
        [
            ['What is the maximum legal gain?', '4', 'Starting at 6 and measuring 10 is best. The later 2 can only precede 5.', '8', 'That pairs a later start at 2 with an earlier result at 10.', '3', 'That overlooks the earlier legal improvement.'],
            ['What state is sufficient for each new reading?', 'Lowest earlier reading and best gain found so far', 'Those values summarize candidates needed for the next step.', 'Global minimum and global maximum without positions', 'Their order may violate the contract.', 'Only the previous reading', 'The best candidate could be much earlier.'],
            ['Which result fits a decreasing series under the stated policy?', 'Zero, by choosing no action', 'Every later value would lose under a performed pair.', 'The largest drop as a positive gain', 'That reverses the direction.', 'An arbitrary negative result', 'The contract permits avoiding a loss.'],
            ['What extra output is required if the caller needs the two dates?', 'Track the selected minimum index and store the buy/sell indices when best improves', 'Profit alone cannot reconstruct a stable tie policy without more work.', 'Return the best amount twice', 'Amounts are not source positions.', 'Sort the values before reading the positions', 'Sorting breaks chronology.'],
        ],
        ['Explain the minimum-price invariant before processing a sale.', 'Keep the minimum price among earlier entries. Evaluate the current sale with that value, keep the best positive candidate, and add this day to the minimum for future sales.'],
        ['Give a fixture where the global extrema fail and explain the expected gain.', 'Use [6,10,2,5]. The global difference is 8 but uses the 2 too late. The correct best trade is 6 to 10 for 4.'],
    ),
];
