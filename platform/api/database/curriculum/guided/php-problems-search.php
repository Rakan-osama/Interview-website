<?php

$lab = require __DIR__.'/support/design-lab.php';
$arrays = ['PHP array semantics' => 'https://www.php.net/manual/en/language.types.array.php'];
$strings = ['PHP string and byte offsets' => 'https://www.php.net/manual/en/language.types.string.php'];

return [
    '25-0' => $lab(
        'Store only values seen at earlier positions. Look for target minus the current value before indexing the current position. That gives distinct original offsets and still lets a later duplicate match the earlier one.',
        'Repair Two Sum so one element cannot be used twice.',
        ['Run a one-element target match and a two-duplicate match.', 'Move insertion below the complement check and retain the earliest stored index.', 'Check valid unordered values, no match, and duplicates.'],
        'Starter returns [0,0] for [3] and target 6. Fixed returns null, while [3,3] still returns [0,1].',
        'Just before the lookup, the map should contain only earlier offsets.',
        <<<'PHP'
function pair(array $nums, int $target): ?array
{
    $seen = [];
    foreach ($nums as $index => $value) {
        $seen[$value] ??= $index;
        $needed = $target - $value;
        if (isset($seen[$needed])) {
            return [$seen[$needed], $index];
        }
    }
    return null;
}
echo json_encode(pair([3], 6)), PHP_EOL;
PHP,
        <<<'PHP'
$seen[$value] ??= $index;
        $needed = $target - $value;
        if (isset($seen[$needed])) {
            return [$seen[$needed], $index];
        }
PHP,
        <<<'PHP'
$needed = $target - $value;
        if (isset($seen[$needed])) {
            return [$seen[$needed], $index];
        }
        $seen[$value] ??= $index;
PHP,
        ['Single element cannot match itself' => 'pair([3], 6) === null', 'Equal values can pair at different positions' => 'pair([3, 3], 6) === [0, 1]', 'Earliest earlier index retained' => 'pair([4, 4, 2], 6) === [0, 2]', 'Unordered input keeps original offsets' => 'pair([9, 1, -2], 7) === [0, 2]'],
        $arrays,
        'A reconciliation function receives [8, 3, 8, 2] and target 10. Return an original pair with the smallest right offset, then the smallest matching left offset.',
        [
            ['Which result satisfies that policy?', '[0,3]', 'The value 2 at index 3 first allows a pair. Index 0 is the earliest matching 8.', '[2,3]', 'That discards the earlier 8.', '[0,2]', 'The values at these offsets sum to 16.'],
            ['What invariant prevents one record from pairing with itself?', 'The lookup table contains only earlier indices before the complement lookup', 'The current offset does not yet exist in the table.', 'Every input value appears only once', 'Duplicates may be valid pair candidates.', 'Sort before returning offsets', 'Sorting can lose original positions.'],
            ['What does retaining the first index for a value achieve?', 'Stable earliest-left behavior when a later complement matches duplicates', 'New duplicate offsets do not overwrite the first.', 'The smallest input value is always returned', 'Order policy concerns offsets, not value magnitude.', 'The map removes every duplicate input occurrence', 'The loop still considers each occurrence.'],
            ['What is the expected complexity with ordinary hash-map lookups?', 'O(n) time and O(n) worst-case map storage', 'Each item gets a bounded number of expected constant-time operations.', 'O(n²) time because there are matching pairs', 'The algorithm does not enumerate all pairs.', 'O(1) space for arbitrary distinct inputs', 'The map can retain many different values.'],
        ],
        ['Describe the one-pass algorithm for signed integers with representable complements.', 'For each value, compute the complement and first check earlier values. Return the stored and current offsets on a hit; otherwise record the earliest offset for this value.'],
        ['Which pair of tests detects self-match without losing valid duplicate behavior?', 'Test [5] with target 10 for null and [5,5] with target 10 for [0,1].'],
    ),
    '25-1' => $lab(
        'Frequency counts tell you which bytes appear once. A second pass over the original string tells you which unique byte came first and returns its offset. This contract is ASCII, so a byte offset also identifies a character.',
        'Keep the original offset when choosing the first unique byte.',
        ['Run the starter on `swiss`.', 'Return the loop index for the first byte with frequency one.', 'Verify the no-unique and empty cases use -1.'],
        'Starter returns the byte code for w. Fixed returns offset 1.',
        '`ord()` measures a byte value. The contract asks where the byte appeared.',
        <<<'PHP'
function firstUniqueByte(string $text): int
{
    $counts = count_chars($text, 1);
    for ($index = 0; $index < strlen($text); $index++) {
        $byte = ord($text[$index]);
        if ($counts[$byte] === 1) {
            return $byte;
        }
    }
    return -1;
}
echo firstUniqueByte('swiss'), PHP_EOL;
PHP,
        'return $byte;',
        'return $index;',
        ['Swiss has first unique byte at index one' => 'firstUniqueByte("swiss") === 1', 'No unique result' => 'firstUniqueByte("aabb") === -1', 'Empty input' => 'firstUniqueByte("") === -1', 'First byte wins in original order' => 'firstUniqueByte("zabbx") === 0'],
        $strings + ['PHP count_chars' => 'https://www.php.net/manual/en/function.count-chars.php'],
        'A diagnostic ID accepts ASCII only. For `aabbQxQy`, its API should return the offset of the first byte that occurs exactly once.',
        [
            ['What should this input return?', '5', 'x is the first byte whose total count is one.', '4', 'Q occurs twice.', '120', '120 is the code for x rather than its offset.'],
            ['Why is scanning original order useful after counting?', 'The contract chooses the earliest source position', 'Frequency alone only identifies eligibility.', 'Counting has already normalized lowercase and uppercase', 'Byte counting does not perform normalization for this contract.', 'The final scan changes repeated values into unique ones', 'It only reads existing counts.'],
            ['How much storage can distinct frequency keys require on ASCII input?', 'At most the ASCII alphabet size', 'Input length does not expand the alphabet.', 'Always n unique keys', 'Repeated bytes share entries.', 'Two keys for every character regardless of input', 'ASCII bytes map to individual codes.'],
            ['If product requirements change to user-visible Unicode characters, what must be specified?', 'Grapheme segmentation, equivalence policy, and offset units', 'Byte offsets and visible character positions may differ.', 'Only increase an integer count limit', 'The missing work concerns character boundaries and equivalence.', 'Keep ASCII processing and reinterpret each byte as a grapheme', 'A grapheme can span multiple bytes and code points.'],
        ],
        ['Give the two passes and expected complexity.', 'Count ASCII byte frequencies, then scan original offsets for the first count of one. Both passes take O(n) time, and counts are bounded by the alphabet.'],
        ['Which fixture detects confusing byte values and offsets?', 'Use a first unique letter at a small nonzero index, such as w at offset 1 in swiss, and assert the offset rather than its character code.'],
    ),
    '25-2' => $lab(
        'Balanced brackets need a stack because a closing token must match the most recent unmatched opener. Remove that opener after a valid close. At the end, every opening token must have been matched.',
        'Reject an incomplete bracket sequence after scanning all its input.',
        ['Run the starter with `([` and `([])`.', 'Require the stack to be empty at the end.', 'Check a wrong closing type and a closer with no opener.'],
        'Starter accepts two open brackets. Fixed rejects the incomplete sequence and still accepts nested pairs.',
        'An early check can reject a mismatch. The final check handles unused opening tokens.',
        <<<'PHP'
function balanced(string $text): bool
{
    $pairs = [')' => '(', ']' => '[', '}' => '{'];
    $stack = [];
    foreach (str_split($text) as $token) {
        if (isset($pairs[$token])) {
            if (array_pop($stack) !== $pairs[$token]) { return false; }
        } else {
            $stack[] = $token;
        }
    }
    return true;
}
echo balanced('([') ? 'balanced' : 'unbalanced', PHP_EOL;
PHP,
        'return true;',
        'return $stack === [];',
        ['Incomplete input fails' => '!balanced("([")', 'Nested valid pairs pass' => 'balanced("([]{})")', 'Mismatched type fails' => '!balanced("([)]")', 'Unexpected closer fails' => '!balanced("]") && balanced("")'],
        ['PHP SplStack' => 'https://www.php.net/manual/en/class.splstack.php'] + $arrays,
        'A parser accepts only bracket characters and needs to classify `[{]}` and `[[[]]]`. Reports should distinguish mismatches from a sequence that merely ends too soon.',
        [
            ['Which token first violates `[{]}`?', 'The closing ]', 'The latest unmatched opener is { and requires }.', 'The opening [', 'It can be valid at the beginning.', 'Only the final }', 'The earlier ] already mismatches.'],
            ['Why does a queue fail for nested examples?', 'The most recent opener must match first', 'FIFO would compare an older opener rather than the innermost one.', 'Queues cannot store characters', 'Their removal order is the issue.', 'A queue silently drops closing tokens', 'Token handling depends on application code.'],
            ['Which state represents a premature end?', 'An unmatched opening token remains on the stack', 'A well-formed completed sequence empties the stack.', 'The stack is empty after all matching closes', 'That describes balanced input.', 'A closer mismatched before the end', 'That is a different failure location.'],
            ['What is the worst-case extra space?', 'O(n) for a long sequence of opening tokens', 'A potentially large unmatched prefix remains stored.', 'O(1) because there are only three token types', 'Depth can grow even with repeated token types.', 'O(n²) for each valid nested pair', 'Each opening requires one stack entry.'],
        ],
        ['Describe the parser invariant after each processed prefix.', 'The stack contains exactly the unmatched opening tokens from that prefix in order. Each closer must match the top, and final acceptance needs an empty stack.'],
        ['Name fixtures that distinguish wrong type, missing opener, and premature end.', 'Use ([)] for wrong type, ] for a missing opener, and (( for premature end. Include ([]) as a valid nested example.'],
    ),
    '25-3' => $lab(
        'A window of unique bytes can extend until it sees a repeated byte. Move the left edge beyond that byte’s last position only when the old position is inside the current window. The left edge never moves backwards.',
        'Repair the longest unique substring calculation for `abba`.',
        ['Trace the window at each byte of `abba`.', 'Prevent the last a from moving the left edge backwards.', 'Check empty input and input whose winning window starts in the middle.'],
        'Starter returns 3. Fixed returns 2 because the final window cannot include both bs.',
        'A recorded position can be older than the current window.',
        <<<'PHP'
function longestUnique(string $input): int
{
    $left = $best = 0;
    $last = [];
    for ($right = 0; $right < strlen($input); $right++) {
        $byte = $input[$right];
        if (isset($last[$byte])) { $left = $last[$byte] + 1; }
        $last[$byte] = $right;
        $best = max($best, $right - $left + 1);
    }
    return $best;
}
echo longestUnique('abba'), PHP_EOL;
PHP,
        '$left = $last[$byte] + 1;',
        '$left = max($left, $last[$byte] + 1);',
        ['Old occurrence cannot reopen the window' => 'longestUnique("abba") === 2', 'Middle window counted' => 'longestUnique("pwwkew") === 3', 'Unique whole input counted' => 'longestUnique("abcd") === 4', 'Empty input gives zero' => 'longestUnique("") === 0'],
        $strings + $arrays,
        'An ASCII identifier analyzer reports longest unique span length. It processes `tmmzuxt` while keeping each byte’s last index.',
        [
            ['What is the longest unique span length?', '5', 'The span mzuxt is valid. The first t lies outside the active window when the last t arrives.', '6', 'A six-byte span contains both ms.', '4', 'The last t can extend the active window.'],
            ['When should a repeated byte move the left edge?', 'When its previous position is within the current window', 'Earlier positions cannot violate the active window.', 'Every time the byte appeared anywhere', 'That can move the edge backwards.', 'Only when the repeated byte was at the right edge', 'Its old position can be anywhere inside.'],
            ['What lets the scan run in expected linear time?', 'The last-position map allows direct movement and each right position is handled once', 'The scan does not enumerate all substrings.', 'It checks every candidate substring twice', 'Enumeration would take more work.', 'It sorts the source bytes in place first', 'Sorting changes contiguous ranges.'],
            ['Which test reveals an edge that wrongly moves back?', 'Find a case where a repeated byte’s last position precedes the current left edge', 'That is the failure condition for unconditional assignment.', 'An identifier with every byte distinct', 'The repeated-byte branch never runs.', 'An empty identifier', 'No window movement occurs.'],
        ],
        ['State what the left pointer and last-position map represent.', 'The pointer marks the earliest position of the current unique suffix. The map remembers latest processed positions; a prior position affects the pointer only if it lies within the suffix.'],
        ['Compare the input scope of a byte solution and a visible-character solution.', 'The byte solution indexes individual bytes, which matches ASCII. A visible-character version must segment graphemes and define its count and normalization policy.'],
    ),
    '25-4' => $lab(
        'Lower bound is the first position whose value is at least the target. If none qualifies, return the list length, which is still a valid insertion position. A half-open interval can naturally represent that sentinel.',
        'Fix lower bound so equal values do not force insertion after duplicates.',
        ['Run the starter with [1,4,4,9] and target 4.', 'Classify equality on the qualifying side of the binary-search decision.', 'Verify empty input and targets between or beyond values.'],
        'Starter returns 3. Fixed returns 1, the first position holding at least 4.',
        'Only elements strictly below the target are known to lie before the answer.',
        <<<'PHP'
function lowerBound(array $values, int $target): int
{
    $low = 0;
    $high = count($values);
    while ($low < $high) {
        $mid = $low + intdiv($high - $low, 2);
        if ($values[$mid] <= $target) {
            $low = $mid + 1;
        } else {
            $high = $mid;
        }
    }
    return $low;
}
echo lowerBound([1, 4, 4, 9], 4), PHP_EOL;
PHP,
        '$values[$mid] <= $target',
        '$values[$mid] < $target',
        ['First equal member chosen' => 'lowerBound([1, 4, 4, 9], 4) === 1', 'Between values gives insertion point' => 'lowerBound([1, 4, 9], 2) === 1', 'Beyond all values returns length' => 'lowerBound([1, 4, 9], 10) === 3', 'Empty list insertion point is zero' => 'lowerBound([], 10) === 0'],
        ['MIT algorithm design and analysis' => 'https://ocw.mit.edu/courses/6-006-introduction-to-algorithms-fall-2011/'],
        'A sorted leaderboard stores ascending scores [5, 6, 6, 9]. The caller asks where a new score belongs before any equals.',
        [
            ['Which offset is returned for score 6?', '1', 'Index 1 is the first place with a value at least 6.', '3', 'Index 3 is after the existing equal scores.', '2', 'Index 2 lies within the equal run.'],
            ['What is returned for score 12?', '4', 'The list length is the insertion point after every value.', '3', 'That index still holds a smaller value.', '-1', 'This contract returns an insertion point even without a match.'],
            ['Which invariant describes indices below low?', 'Their values are strictly below the target', 'They cannot be the first qualifying entry.', 'They are all equal to the target', 'Equality belongs on the qualifying side.', 'They are in arbitrary order', 'The search assumes sorted input.'],
            ['How does upper bound differ?', 'It seeks the first value strictly greater than the target', 'It can skip an entire run of equals.', 'It returns the last value under the target', 'That is a different boundary.', 'It requires swapping the first and last elements', 'The distinction is the comparison predicate.'],
        ],
        ['Describe why keeping mid in the upper side is correct on equality.', 'Mid is a candidate because the predicate is at least. Set high to mid and continue looking for an earlier qualifying index.'],
        ['Give an input that distinguishes lower and upper bound, plus a sentinel check.', 'Use [2, 2, 7] and target 2 for offsets 0 versus 2. Use target 8 to verify lower bound returns 3.'],
    ),
];
