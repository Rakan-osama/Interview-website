<?php

$lab = require __DIR__.'/support/design-lab.php';
$review = require __DIR__.'/support/artifact-exercise.php';
$algorithms = ['MIT 6.006 algorithms and data structures' => 'https://ocw.mit.edu/courses/6-006-introduction-to-algorithms-fall-2011/'];
$arrays = ['PHP array semantics' => 'https://www.php.net/manual/en/language.types.array.php'];

return [
    '23-0' => $review(
        'Big O describes how work grows with input size. Count repeated operations before timing code. A nested loop can be quadratic when both ranges grow with the same input; separate loops often add their work.',
        'Estimate the work of matching allowed IDs for 100 and 1,000 records.',
        "For each of n records, scan all n allowed IDs.\nNo early match in the measured case.\nAlternative: build an index from allowed IDs, then test each record with one lookup.",
        ['Count comparisons for n=100 and n=1000.', 'Count the index-building work separately from lookups.', 'State the memory trade-off and measure input sizes large enough to show the growth difference.'],
        'The nested scan uses 10,000 and 1,000,000 comparisons. Hash indexing can yield expected linear work with additional linear memory.',
        'Use counted comparisons and an explicit typical lookup-cost assumption before interpreting wall-clock time.',
        'Replace repeated full scans with an index when its build and storage cost fit the workload. State the assumed lookup complexity and verify operation counts at multiple sizes.',
        ['Count inner-loop comparisons.', 'Run the same inputs against indexed membership.', 'Verify duplicates and missing values preserve required behavior.'],
        $algorithms + $arrays,
        'A nightly checker compares every one of n invoices to every one of n allowed IDs. Its input grows from 500 to 1,500 with the same worst-case no-match behavior.',
        [
            ['How does the comparison count change?', 'It grows by a factor of nine', 'Tripling both nested ranges gives 3×3 work.', 'It triples', 'That accounts for only one growing range.', 'It stays constant', 'The scan checks each combination.'],
            ['What cost does a lookup index add?', 'Storage and preprocessing proportional to the indexed items', 'The faster search depends on building and holding the index.', 'No memory or build time', 'The index must be populated and stored.', 'A separate sorting pass for every invoice', 'A hash lookup index need not do that.'],
            ['What changes if the allowed list always has exactly 8 entries?', 'The repeated scan grows linearly with invoices', 'The inner bound is a constant.', 'It is always quadratic because there are two loops', 'Loop bounds determine growth.', 'It becomes constant for all invoice counts', 'The outer loop still grows.'],
            ['What provides early evidence of the proposed scaling improvement?', 'Count scans or lookups at several sizes and verify equal outputs', 'Counts isolate algorithmic work from timing noise.', 'Time one execution on a different machine', 'Hardware differences obscure growth.', 'Count source lines', 'Program length is not operation growth.'],
        ],
        ['Explain when the index is worthwhile.', 'Compare expected total lookups against the one-time build and memory cost. A very short fixed candidate list may be fine to scan. A growing repeated batch benefits if lookups remain cheap.'],
        ['How would you check semantics and growth together?', 'Use repeated, missing, and present IDs to verify identical results. Record counted operations as n increases, then measure typical and large workloads.'],
        label: 'Count comparisons before optimizing',
    ),
    '23-1' => $lab(
        'A queue removes the oldest item first. A stack removes the newest first. Choose the order from the requirement. Pending print jobs usually need FIFO; undo history usually needs LIFO.',
        'Fix print job ordering using PHP’s SPL queue.',
        ['Run three queued names through the existing drain.', 'Use normal queue removal at the front.', 'Verify empty and single-item queues stay valid.'],
        'Starter prints C, B, A. Fixed prints A, B, C.',
        'Both ends are accessible through SplQueue’s inherited operations. Use its queue-specific removal method.',
        <<<'PHP'
function printOrder(array $jobs): array
{
    $queue = new SplQueue();
    foreach ($jobs as $job) {
        $queue->enqueue($job);
    }
    $completed = [];
    while (!$queue->isEmpty()) {
        $completed[] = $queue->pop();
    }
    return $completed;
}
$result = printOrder(['A', 'B', 'C']);
echo implode(', ', $result), PHP_EOL;
PHP,
        '$queue->pop()',
        '$queue->dequeue()',
        ['Three jobs keep submission order' => '$result === ["A", "B", "C"]', 'Single job is processed' => 'printOrder(["A"]) === ["A"]', 'Empty queue is safe' => 'printOrder([]) === []', 'Duplicates are independent jobs' => 'printOrder(["A", "B", "A", "C"]) === ["A", "B", "A", "C"]'],
        ['PHP SplQueue' => 'https://www.php.net/manual/en/class.splqueue.php'] + $algorithms,
        'A support desk receives tasks J4, J5, and J6 in that order. Separately, editing an existing reply supports undo for two changes applied consecutively.',
        [
            ['Which task comes out first under FIFO?', 'J4', 'J4 was enqueued first.', 'J6', 'J6 is newest.', 'J5', 'The middle of the queue is not the front.'],
            ['Which order suits normal undo?', 'Undo the most recent edit first', 'Stack order reverses the applied sequence.', 'Undo the oldest edit first', 'That is FIFO and can leave later dependent edits.', 'Undo an arbitrary edit by index', 'That is a different editing contract.'],
            ['Why include a duplicate task label in a queue test?', 'Each enqueue is a separate arrival unless the business has a deduplication rule', 'Labels can repeat while jobs remain distinct.', 'Duplicates always indicate one corrupt job', 'Equality of labels alone does not establish identity.', 'Queue order depends on labels being unique', 'FIFO depends on enqueue order.'],
            ['What if jobs must use priority rather than arrival alone?', 'Choose a priority structure and specify how ties should behave', 'Priority changes the removal policy.', 'Use a stack for every priority case', 'Recency is not a general priority order.', 'Sort the job IDs as plain text regardless of priority', 'Text sorting need not match business priority.'],
        ],
        ['Describe the two structures in terms of removal order.', 'Use FIFO for tasks processed by arrival and LIFO for undo. If business priorities override arrival, define a priority queue and tie behavior.'],
        ['Which short test catches removal from the wrong end?', 'Enqueue distinct values A, B, C and drain the queue. Compare the exact resulting order with A, B, C.'],
    ),
    '23-2' => $lab(
        'Binary search discards half the remaining range using a consistent sorted order. Document whether duplicate matches may return any index or must return a boundary. To find the first match, retain equality as a candidate and continue searching left.',
        'Fix binary search to return the first matching offset in a sorted list.',
        ['Run the starter [1, 4, 4, 4, 9] for target 4.', 'On equality, save the found index and move the right bound left.', 'Verify absent, empty, and unique lookups.'],
        'Starter prints offset 2. Fixed prints offset 1 and returns -1 when no target exists.',
        'The first match can be earlier than the midpoint. Keep the candidate while excluding the current midpoint from the next interval.',
        <<<'PHP'
function firstIndex(array $sorted, int $target): int
{
    $low = 0;
    $high = count($sorted) - 1;
    $match = -1;
    while ($low <= $high) {
        $mid = $low + intdiv($high - $low, 2);
        if ($sorted[$mid] === $target) {
            return $mid;
        } elseif ($sorted[$mid] < $target) {
            $low = $mid + 1;
        } else {
            $high = $mid - 1;
        }
    }
    return $match;
}
$found = firstIndex([1, 4, 4, 4, 9], 4);
echo $found, PHP_EOL;
PHP,
        'return $mid;',
        "\$match = \$mid;\n            \$high = \$mid - 1;",
        ['Returns first of three duplicates' => '$found === 1', 'Unique tail is found' => 'firstIndex([1, 4, 9], 9) === 2', 'Missing interior value is rejected' => 'firstIndex([1, 4, 9], 8) === -1', 'Empty list is safe' => 'firstIndex([], 7) === -1'],
        $algorithms,
        'A time index stores numeric timestamps in ascending order. Duplicates are possible. Its API must return the earliest array offset for an exact target.',
        [
            ['Which precondition justifies discarding half the range?', 'Timestamps are sorted according to the same comparison used by the search', 'The ordering gives evidence about the discarded half.', 'Timestamps are unique', 'The contract allows duplicates.', 'The input has an odd length', 'Both even and odd lengths can work.'],
            ['When the midpoint matches, which work remains?', 'Remember the match and examine lower offsets for an earlier match', 'Equality proves a candidate rather than the first occurrence.', 'Discard all lower offsets', 'They can contain an earlier duplicate.', 'Restart from the original full range', 'That loses progress.'],
            ['Why use mid−1 for the new upper bound after equality?', 'The current midpoint has already been recorded, and the search must shrink', 'The change prevents revisiting the same endpoint.', 'It adds the midpoint as an unexamined value', 'The midpoint was already checked.', 'It assumes all duplicates are to the right', 'This moves left to find the first one.'],
            ['Which fixture catches first-match versus any-match?', 'A sorted array with repeated matches around the initial midpoint', 'Returning at the midpoint can choose a later duplicate.', 'A one-element match', 'The only match is also the first.', 'An empty array with no target', 'It exercises absence only.'],
        ],
        ['Explain the interval invariant for the first-match search.', 'Any earlier candidate is within the remaining interval. Record each equality and move the right edge inward until no earlier candidate is possible.'],
        ['Give a test for invalid input assumptions.', 'If unsorted input is forbidden, verify the published contract and validate at the boundary if required. Do not expect binary search’s result on arbitrary unsorted data to be meaningful.'],
    ),
    '23-3' => $lab(
        'For the largest k items in a stream, keep a min-heap with at most k items. The root is the smallest retained item, so it is the only retained candidate that a larger incoming item needs to replace.',
        'Keep the three largest scores without sorting or storing the entire stream.',
        ['Run the bounded heap against late low scores.', 'When the heap is full, replace its minimum only with a larger score.', 'Check duplicate scores and a stream smaller than k.'],
        'Starter loses a top score when a smaller score arrives. Fixed retains 99, 90, and 87.',
        'Compare the incoming value with the current smallest member of the winning set.',
        <<<'PHP'
function largest(iterable $scores, int $k): array
{
    if ($k <= 0) { return []; }
    $heap = new SplMinHeap();
    foreach ($scores as $score) {
        if ($heap->count() === $k) {
            $heap->extract();
        }
        $heap->insert($score);
    }
    $values = [];
    while (!$heap->isEmpty()) { $values[] = $heap->extract(); }
    return array_reverse($values);
}
$result = largest([99, 90, 87, 1, 2], 3);
echo implode(', ', $result), PHP_EOL;
PHP,
        <<<'PHP'
if ($heap->count() === $k) {
            $heap->extract();
        }
PHP,
        <<<'PHP'
if ($heap->count() === $k) {
            if ($score <= $heap->top()) {
                continue;
            }
            $heap->extract();
        }
PHP,
        ['Keeps the top three' => '$result === [99, 90, 87]', 'Retains both equal winning scores' => 'largest([5, 2, 5], 2) === [5, 5]', 'Handles fewer than k' => 'largest([1, 8], 4) === [8, 1]', 'Zero k returns nothing' => 'largest([8], 0) === []'],
        ['PHP SplMinHeap' => 'https://www.php.net/manual/en/class.splminheap.php'] + $algorithms,
        'A monitoring job keeps the largest 20 response times from a stream of one million samples. It retains measurements independently even when values tie.',
        [
            ['Which structure keeps the replacement candidate at its root?', 'A min-heap containing at most 20 samples', 'The minimum retained sample is the threshold candidate.', 'An unbounded max-heap of all samples', 'It stores the entire stream.', 'A stack of the last 20 samples', 'Recency alone does not select top values.'],
            ['A new sample is smaller than the retained minimum. What happens?', 'Discard it', 'There are already 20 samples at least as large.', 'Replace the retained minimum', 'That would drop a better sample.', 'Remove the entire heap and begin again', 'The existing wins remain valid.'],
            ['What is the usual heap memory use?', 'O(k)', 'Only the winning set is retained.', 'O(n) regardless of k', 'The design bounds retained samples by k.', 'O(1) for any arbitrary k', 'The retained set grows with k.'],
            ['What if the product needs the 20 largest distinct values?', 'Add an explicit uniqueness rule and test how duplicates affect the retained set', 'The stated behavior changes from selecting occurrences to selecting values.', 'Assume a heap automatically removes duplicates', 'A heap can store equal items.', 'Discard the first occurrence of each value without tracking it', 'It does not establish distinct results.'],
        ],
        ['Explain the heap invariant after each sample.', 'The heap stores up to k largest samples seen so far, and its root is the smallest retained sample. A larger input replaces the root when full.'],
        ['Which stream order exposes a heap that always replaces the root?', 'Begin with the actual largest values and finish with very small ones. The correct heap retains the initial winners.'],
    ),
    '23-4' => $review(
        'Breadth-first search explores nodes by distance in edges and can find a shortest route in an unweighted graph. Depth-first search follows a branch before backtracking. Both need visited tracking when cycles are possible.',
        'Find the fewest-hop route and explain how the traversal handles a cycle.',
        "Directed neighbors: A → B,C; B → A,D; C → E; D → E; E → none.\nFind the path with the fewest edges from A to E.\nVisit neighbors in the written order.",
        ['Trace the frontier and mark each entered node visited.', 'Record each node’s first predecessor so the path can be recovered.', 'Compare the first BFS path with a DFS that explores B before C.'],
        'BFS returns A → C → E in two edges. DFS can first reach E through B and D in three.',
        'The order in which nodes are first reached matters for reconstructing a shortest path.',
        'Use a FIFO frontier and mark visited when enqueuing. Record parent links to reconstruct the path. If edge weights matter, choose an algorithm that uses the specified cost model.',
        ['Check the graph containing a longer route found earlier by DFS.', 'Check a disconnected target that returns an explicit absence.', 'Check a cycle does not add the same node indefinitely.'],
        $algorithms,
        'A workflow map contains an unweighted cycle and two routes to Done. The route via X has four edges and appears first in adjacency order. The route via Y has two edges.',
        [
            ['Which traversal guarantees a two-edge first result here?', 'Breadth-first search with a FIFO frontier', 'It explores all nearer levels first.', 'Depth-first search with the stated adjacency order', 'The first discovered route can be longer.', 'Sorting node labels alone', 'Alphabetical labels do not express path length.'],
            ['When should a node usually be marked visited for this BFS?', 'When first added to the frontier', 'That prevents enqueuing it repeatedly through different parents.', 'Only after every neighbor in the graph is processed', 'Cycles can repeatedly create new work before that.', 'Only if the node is the final target', 'Other cyclic nodes also need protection.'],
            ['How is the discovered path recovered?', 'Walk first-predecessor links from target back to start', 'Each previously recorded link describes one discovery edge.', 'Sort visited node names alphabetically', 'Visit order and alphabetical order are not path ancestry.', 'Use visit counts as node identifiers', 'Counts do not retain the graph route.'],
            ['What changes if edges carry different passage costs?', 'Fewest hops may differ from least cost', 'Breadth-first search treats edges equally.', 'All shortest paths use exactly the same number of nodes as before', 'A cheap longer route may win.', 'Cycles no longer matter to traversal', 'Cycles still matter for algorithm behavior.'],
        ],
        ['Describe BFS for the requested short path and explain termination.', 'Add the start to a queue and mark it visited. Pop nodes in arrival order, add unvisited neighbors, and record their parents. Stop at the target or when the queue empties.'],
        ['Give two cases that would fail under common implementation mistakes.', 'Use a cyclic graph with an unreachable target to expose missing visited tracking, and an unweighted graph whose first DFS route is longer to expose the wrong frontier.'],
        label: 'Trace shortest-hop search on a cyclic graph',
    ),
    '23-5' => $review(
        'Choose storage by frequent operations. An ordered list gives useful traversal, while a map keyed by stable ID can avoid repeated full scans. A secondary index or extra ordering step can support a separate ordering requirement.',
        'Choose storage for a catalog with frequent ID lookups, rare sorted downloads, and updates.',
        "50,000 items.\n95% of operations fetch by stable item ID.\n4% update one existing item.\n1% exports items sorted by display name.\nTwo distinct items can share a name.",
        ['Choose the primary key for in-memory storage.', 'Describe behavior for same display name and item updates.', 'Explain whether to maintain a secondary sorted index or sort on export.'],
        'Store by stable ID. Preserve distinct items with identical names, and decide how to order exports using measured export frequency and required latency.',
        'A field can be useful for sorting yet unsuitable as the only identity key.',
        'Use an ID map for frequent keyed operations. For a rare export, sort a snapshot by name with an explicit tie-breaker. Consider a maintained ordered index if measured export or range-query needs justify update and memory costs.',
        ['Look up and update a known item by ID.', 'Verify two items with the same display name both appear.', 'Measure lookup, export, and memory with a representative catalog.'],
        $algorithms + $arrays,
        'A report registry is updated every second and is read mostly by report ID. Monthly exports sort by title. Duplicate titles are allowed.',
        [
            ['What makes a suitable primary in-memory map key?', 'Stable report ID', 'It identifies one existing report even if the title changes.', 'Current title only', 'Titles can match or change.', 'The current minute', 'Many reports can share it.'],
            ['What makes sorting on export reasonable here?', 'Exports are rare and frequent updates do not need to maintain sorted order', 'Work is deferred to the operation that requires it.', 'Sorting always costs constant time', 'Sort work depends on input size.', 'It removes the need for a stable tie-breaker', 'The output still needs its defined order for duplicate names.'],
            ['When is a maintained secondary order more attractive?', 'When range or sorted reads are frequent or have tight latency requirements', 'Faster reads can justify indexing costs.', 'When the application has no requirement to read in order', 'The index would primarily add maintenance cost.', 'Whenever a display title uses two words', 'Title length alone does not decide the workload.'],
            ['What should a workload test include?', 'Realistic lookups, updates, exports, duplicates, and memory use', 'The choice trades off behavior and multiple costs.', 'Sort only an empty collection', 'It misses performance and correctness at scale.', 'Count the number of class names', 'That cannot measure the operations.'],
        ],
        ['Propose a storage design and give the workload reason.', 'Use the stable-ID map for frequent access and replace records by key. Sort a snapshot for rare exports with deterministic ties. Measure before paying for a maintained secondary order.'],
        ['What is a realistic test after changing the storage shape?', 'Use two same-title reports with different IDs, update one, and verify keyed reads and stable export results preserve both records.'],
        label: 'Choose a structure from operation frequencies',
    ),
    '23-6' => $lab(
        'A recursive traversal needs a base case and progress toward it. Visit order depends on where the current value is handled relative to the child calls. In-order traversal visits the left side before the current value.',
        'Restore sorted output from an in-order traversal of a binary search tree.',
        ['Run the starter against an asymmetric tree.', 'Move the root value between the two recursive calls.', 'Check an empty tree and a subtree with only one child.'],
        'Starter returns [5,2,4,9]. Fixed returns [2,4,5,9].',
        'Recursive calls visit the correct subtrees. Inspect the position of the current node in the result.',
        <<<'PHP'
function values(?array $node): array
{
    if ($node === null) { return []; }
    return [$node['value'], ...values($node['left']), ...values($node['right'])];
}
function node(int $value, ?array $left = null, ?array $right = null): array
{
    return compact('value', 'left', 'right');
}
$result = values(node(5, node(2, null, node(4)), node(9)));
echo json_encode($result), PHP_EOL;
PHP,
        "[\$node['value'], ...values(\$node['left']), ...values(\$node['right'])]",
        "[...values(\$node['left']), \$node['value'], ...values(\$node['right'])]",
        ['Sorted values returned' => '$result === [2, 4, 5, 9]', 'Empty subtree contributes no values' => 'values(null) === []', 'Only left child is visited first' => 'values(node(5, node(2))) === [2, 5]', 'Single root is returned' => 'values(node(5)) === [5]'],
        $algorithms,
        'A correct binary search tree holds 10 at the root, 3 and 7 on its left side, and 12 on the right. An export must produce sorted values.',
        [
            ['Which visit order yields the requested result?', 'Left subtree, current value, right subtree', 'The search-tree ordering makes this in-order traversal sorted.', 'Current value, left subtree, right subtree', 'This emits the parent before smaller descendants.', 'Right subtree, left subtree, current value', 'This has no ascending guarantee.'],
            ['What is the empty-subtree base case?', 'Return no values', 'There is no node to process or recurse on.', 'Return the parent again', 'That duplicates actual values.', 'Recurse on the same missing node', 'That fails to make progress.'],
            ['What can make recursive call depth O(n)?', 'A highly skewed tree with one child on each level', 'Its height can equal the number of nodes.', 'A single node tree with n equal to one million', 'One node cannot have that height.', 'A perfectly balanced tree', 'Its height grows logarithmically.'],
            ['Why can repeated array merging be expensive?', 'It can copy subtree results multiple times', 'A real implementation may do more work than just visiting nodes.', 'An empty subtree always copies the entire input tree', 'The empty case simply returns.', 'Every tree iteration inherently needs sorted database writes', 'No database is involved.'],
        ],
        ['Explain why sorted output requires both the right order and a tree invariant.', 'In-order visits each left subtree before its root and each right subtree afterward. The result is sorted because binary search tree values respect that ordering at each node.'],
        ['How would you adapt this for very deep trees and large outputs?', 'Use an explicit stack with iterative in-order traversal and yield values or append to one output accumulator. Test a skewed tree and measure memory on expected inputs.'],
    ),
    '23-7' => $lab(
        'A linked-list cycle is a repeated node identity. Floyd’s method moves one pointer one node per step and the other pointer two. On an acyclic list the fast pointer reaches the end. Inside a cycle the pointers eventually meet.',
        'Fix the two-pointer algorithm so it detects cycles and leaves ordinary lists unmarked.',
        ['Run the starter against an acyclic list and cyclic list.', 'Make the fast pointer advance two nodes while keeping the existing end guard.', 'Verify that equal values in two distinct nodes do not create a cycle.'],
        'Starter flags the normal list because the pointers always stay together. Fixed detects cycles by identity and returns false for normal lists.',
        'The pointers start on the same node. They become informative only after advancing at different rates.',
        <<<'PHP'
final class LinkNode
{
    public ?LinkNode $next = null;
    public function __construct(public int $value) {}
}
function hasCycle(?LinkNode $head): bool
{
    $slow = $fast = $head;
    while ($fast !== null && $fast->next !== null) {
        $slow = $slow->next;
        $fast = $fast->next;
        if ($slow === $fast) { return true; }
    }
    return false;
}
$a = new LinkNode(7);
$a->next = new LinkNode(7);
$a->next->next = new LinkNode(8);
$b = new LinkNode(1);
$b->next = new LinkNode(2);
$b->next->next = $b;
$self = new LinkNode(3);
$self->next = $self;
echo json_encode([hasCycle($a), hasCycle($b), hasCycle($self), hasCycle(null)]), PHP_EOL;
PHP,
        '$fast = $fast->next;',
        '$fast = $fast->next->next;',
        ['No cycle despite repeated values' => '!hasCycle($a)', 'Two nodes form a cycle' => 'hasCycle($b)', 'A self-loop is a cycle' => 'hasCycle($self)', 'Empty list is safe' => '!hasCycle(null)'],
        ['PHP object comparison and identity' => 'https://www.php.net/manual/en/language.oop5.object-comparison.php'] + $algorithms,
        'Nodes store a status code that can repeat. A list validator uses two pointers and sometimes reports a cycle on a regular list with duplicate status codes.',
        [
            ['What kind of comparison detects a repeated node?', 'Identity comparison of the node objects', 'Distinct nodes may contain equal values.', 'Equality of status code only', 'Repeated values are legal without a cycle.', 'Compare how many digits each status has', 'Digit count does not describe topology.'],
            ['How should the fast pointer advance?', 'Two links at a time with a null guard', 'Relative movement allows detection while safely handling the end.', 'One link, exactly like the slow pointer', 'They would stay together after every step.', 'Restart from the head every step', 'It does not implement the expected traversal.'],
            ['What does reaching the end of the fast path mean?', 'The followed list has no cycle', 'A reachable cycle would not have an ending link.', 'A cycle with even length was found', 'A cycle still never reaches null.', 'The slow pointer must already have failed a value comparison', 'Value comparison is irrelevant.'],
            ['Which simple fixture catches comparing the values instead of nodes?', 'A noncyclic list of distinct objects with the same value', 'It separates identity from value equality.', 'Only a one-node self-cycle', 'Both comparison methods could detect it.', 'An empty list', 'There are no object comparisons.'],
        ],
        ['Explain why two different pointer speeds detect a cycle.', 'After both pointers enter a cycle, the fast pointer gains one position per iteration modulo cycle length and eventually meets the slow pointer. In a terminating list the fast pointer reaches null.'],
        ['Give three edge cases and their expected results.', 'An empty list is acyclic, a self-loop is cyclic, and a sequence of distinct nodes with equal values ending at null is acyclic.'],
    ),
];
