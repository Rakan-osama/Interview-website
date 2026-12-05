<?php

$focus = require dirname(__DIR__).'/support/focused-practice.php';

return $focus([
    '25-0' => [5 => ['Distinguish reuse from duplicate values', 'For target 6, what should Two Sum return for [3] and [3, 3]?', 'For [3], return no pair because index 0 cannot be reused. For [3, 3], the distinct indices 0 and 1 form a valid pair.']],
    '25-1' => [5 => ['Check the original offset', 'The first unique ASCII byte in "aabbc" is c. What zero-based offset should the function return?', 'Expect 4. Returning the byte value or its position in a filtered list would break the offset contract.']],
    '25-2' => [5 => ['Distinguish incomplete and mismatched brackets', 'Which of "([])", "([)]" and "([" is balanced? Name the first failure for each rejected input.', 'Only ([]) is balanced. In ([)], the closing parenthesis conflicts with the latest opener. In ([, the input ends with unclosed openers.']],
    '25-3' => [5 => ['Test the sliding-window boundary', 'What is the longest no-repeat substring length for "abba"? Name one valid longest substring.', 'Expect length 2. Both "ab" and "ba" have length 2; an answer of 3 would include a repeated byte.']],
    '25-4' => [5 => ['Verify lower bound on duplicates', 'In [1, 3, 3, 7], what zero-based lower-bound index should the implementation return for 3 and for 9?', 'Expect index 1 for 3, the first matching position. Expect index 4 for 9, the end-of-array insertion position.']],
    '25-5' => [5 => ['Protect the merged end', 'Merge the closed intervals [1, 9], [2, 3] and [8, 11]. What should the final interval be?', 'Expect [1, 11]. The nested interval leaves the current end at 9, so [8, 11] still overlaps.']],
    '25-6' => [5 => ['Test repeated prefix totals', 'How many contiguous subarrays of [0, 0] sum to 0? List them by index range.', 'Expect three: [0, 0], [1, 1], and [0, 1]. Each occurrence of the same prefix sum counts as a separate starting boundary.']],
    '25-7' => [5 => ['Check the route length', 'The graph has routes A → B → D and A → C → E → D. What path length in edges should the unweighted shortest-path test expect?', 'Expect 2 edges through B. A traversal visiting the C branch first must still find the shorter route.']],
    '25-8' => [5 => ['Expose a greedy coin choice', 'With coin values 1, 3 and 4, what is the minimum number of coins for 6? Give the chosen coins.', 'Expect two coins: 3 and 3. Taking 4 first would need two more coins of value 1.']],
    '25-9' => [5 => ['Verify repeat delivery preserves the first payload', 'Events arrive as (A, created), (B, ready), (A, changed). Give the expected output when retaining the first event per ID.', 'Expect (A, created) followed by (B, ready). The second A must not replace the first payload or change arrival order.']],
    '25-10' => [5 => ['Verify a quota reset', 'A user has exhausted a fixed window ending at 12:01:00. Should a request at 12:00:59 or at 12:01:00 be admitted?', 'Reject the request before the boundary. Admit the request exactly at 12:01:00 because the new window has its own quota.']],
    '25-11' => [5 => ['Ensure a cycle is reported', 'A depends on B and B depends on A. What should the build-order operation report instead of returning the list it collected so far?', 'Report a dependency cycle or failure. A partial list cannot be treated as a successful build order.']],
    '25-12' => [5 => ['Check the remaining list tail', 'Merge [1, 2] with [3, 4, 5]. What exact result proves the code copied the remaining tail?', 'Expect [1, 2, 3, 4, 5]. The second list still has elements after the first list is exhausted.']],
    '25-13' => [5 => ['Check the buy-before-sell constraint', 'For prices [8, 10, 2, 4], what maximum profit is possible from one purchase followed by one sale?', 'Expect 2. Selling at 10 after buying at 2 would reverse the observed order and is invalid.']],
]);
