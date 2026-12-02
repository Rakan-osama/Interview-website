<?php

return array (
  'legacyKey' => '25-0',
  'slug' => 'two-sum-with-stable-indices-0',
  'title' => 'Two Sum with stable indices',
  'position' => 0,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Two Sum with stable indices, apply it to the decision \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Maintain a map from previously seen value to its index. Before insertion, look for target minus the current value and return the pair.

The core idea
This preserves distinct indices, handles duplicate values and takes average O(n) time and O(n) space.

Treat Two Sum with stable indices as a contract at the boundary raised by this question: Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Two Sum with stable indices from the scenario input through the decision point to the result for \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Two Sum with stable indices and must resolve this concrete requirement: Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant. Acceptance evidence covers previous values map, lookup before insert, time and space, duplicates tests, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Two Sum with stable indices decision answers \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Two Sum with stable indices implementation answers \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\' without proving previous values map. The result can appear correct while duplicates tests remains unverified, leaving the exact failure named by the question undetected.

Correct the Two Sum with stable indices design for \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Two Sum with stable indices for \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Maintain a map from previously seen value to its index. Before insertion, look for target minus the current value and return the pair.',
    'practical_example' => 'The team is implementing Two Sum with stable indices and must resolve this concrete requirement: Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant. Acceptance evidence covers previous values map, lookup before insert, time and space, duplicates tests, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant. Answer requirements: address previous values map; lookup before insert; time and space; duplicates tests. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Maintain a map from previously seen value to its index. Before insertion, look for target minus the current value and return the pair. This preserves distinct indices, handles duplicate values and takes average O(n) time and O(n) space. Maintain a map from previously seen value to its index. Before insertion, look for target minus the current value and return the pair. The main failure to prevent is: The Two Sum with stable indices implementation answers \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\' without proving previous values map. The result can appear correct while duplicates tests remains unverified, leaving the exact failure named by the question undetected. Verify previous values map with a focused assertion, state query, log, metric, or reproducible operational check for Two Sum with stable indices.',
    'code' => 'function twoSum(array $nums, int $target): ?array {
    // Return two distinct original indices or null.
}',
    'reference_solution' => 'Maintain a map from previously seen value to its index. Before insertion, look for target minus the current value and return the pair. This preserves distinct indices, handles duplicate values and takes average O(n) time and O(n) space. Maintain a map from previously seen value to its index. Before insertion, look for target minus the current value and return the pair. The main failure to prevent is: The Two Sum with stable indices implementation answers \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\' without proving previous values map. The result can appear correct while duplicates tests remains unverified, leaving the exact failure named by the question undetected. Verify previous values map with a focused assertion, state query, log, metric, or reproducible operational check for Two Sum with stable indices.',
    'common_mistake' => 'The Two Sum with stable indices implementation answers \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\' without proving previous values map. The result can appear correct while duplicates tests remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Two Sum with stable indices implementation answers \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\' without proving previous values map. The result can appear correct while duplicates tests remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'two',
      1 => 'sum',
      2 => 'with',
      3 => 'stable',
      4 => 'indices',
      5 => 'map',
      6 => 'seen',
      7 => 'before',
      8 => 'complement',
      9 => 'o(n)',
      10 => 'duplicate',
      11 => 'test',
    ),
    'brief' => 'Maintain a map from previously seen value to its index. Before insertion, look for target minus the current value and return the pair.',
    'definition' => 'Maintain a map from previously seen value to its index. Before insertion, look for target minus the current value and return the pair. This preserves distinct indices, handles duplicate values and takes average O(n) time and O(n) space.',
    'overview' => 
    array (
      'summary' => 'Maintain a map from previously seen value to its index. Before insertion, look for target minus the current value and return the pair.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\' can violate the Two Sum with stable indices guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Two Sum with stable indices, apply it to the decision \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Two Sum with stable indices guarantees for \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'previous values map',
        'explanation' => 'For Two Sum with stable indices, explain previous values map with concrete evidence such as map, seen and connect that evidence to the decision \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'lookup before insert',
        'explanation' => 'For Two Sum with stable indices, explain lookup before insert with concrete evidence such as before, complement and connect that evidence to the decision \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'time and space',
        'explanation' => 'For Two Sum with stable indices, explain time and space with concrete evidence such as o(n) and connect that evidence to the decision \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'duplicates tests',
        'explanation' => 'For Two Sum with stable indices, explain duplicates tests with concrete evidence such as duplicate, test and connect that evidence to the decision \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\', locate the first state or assumption that can violate the Two Sum with stable indices guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'respond-to-the-production-incident',
        ),
      ),
    ),
    'sections' => 
    array (
      0 => 
      array (
        'id' => 'core-idea',
        'kind' => 'explanation',
        'level' => 'core',
        'title' => 'The core idea',
        'paragraphs' => 
        array (
          0 => 'This preserves distinct indices, handles duplicate values and takes average O(n) time and O(n) space.',
          1 => 'Treat Two Sum with stable indices as a contract at the boundary raised by this question: Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
        ),
        'bullets' => 
        array (
        ),
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
          1 => 'choose-the-sound-decision',
        ),
      ),
      1 => 
      array (
        'id' => 'how-it-works',
        'kind' => 'mechanism',
        'level' => 'core',
        'title' => 'How it works',
        'paragraphs' => 
        array (
          0 => 'Trace Two Sum with stable indices from the scenario input through the decision point to the result for \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'previous values map: For Two Sum with stable indices, explain previous values map with concrete evidence such as map, seen and connect that evidence to the decision \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\'.',
          1 => 'lookup before insert: For Two Sum with stable indices, explain lookup before insert with concrete evidence such as before, complement and connect that evidence to the decision \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\'.',
          2 => 'time and space: For Two Sum with stable indices, explain time and space with concrete evidence such as o(n) and connect that evidence to the decision \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\'.',
          3 => 'duplicates tests: For Two Sum with stable indices, explain duplicates tests with concrete evidence such as duplicate, test and connect that evidence to the decision \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\'.',
        ),
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
          1 => 'analyze-the-artifact',
        ),
      ),
      2 => 
      array (
        'id' => 'worked-example',
        'kind' => 'example',
        'level' => 'applied',
        'title' => 'Worked example',
        'paragraphs' => 
        array (
          0 => 'The team is implementing Two Sum with stable indices and must resolve this concrete requirement: Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant. Acceptance evidence covers previous values map, lookup before insert, time and space, duplicates tests, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Two Sum with stable indices decision answers \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\'.',
          1 => 'Decision: apply the Two Sum with stable indices rule at the component that owns the invariant.',
          2 => 'Output: verify a result that separates correct behavior from the named failure.',
        ),
        'relatedQuestionSlugs' => 
        array (
          0 => 'analyze-the-artifact',
          1 => 'design-the-feature-boundary',
        ),
      ),
      3 => 
      array (
        'id' => 'common-mistakes',
        'kind' => 'warning',
        'level' => 'applied',
        'title' => 'Common mistake and correction',
        'paragraphs' => 
        array (
          0 => 'The Two Sum with stable indices implementation answers \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\' without proving previous values map. The result can appear correct while duplicates tests remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Two Sum with stable indices design for \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
        ),
        'bullets' => 
        array (
        ),
        'relatedQuestionSlugs' => 
        array (
          0 => 'analyze-the-artifact',
        ),
      ),
      4 => 
      array (
        'id' => 'production-use',
        'kind' => 'production',
        'level' => 'production',
        'title' => 'Using it in production',
        'paragraphs' => 
        array (
          0 => 'Production use of Two Sum with stable indices for \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify previous values map with a focused assertion, state query, log, metric, or reproducible operational check for Two Sum with stable indices.',
          1 => 'Verify lookup before insert with a focused assertion, state query, log, metric, or reproducible operational check for Two Sum with stable indices.',
          2 => 'Verify time and space with a focused assertion, state query, log, metric, or reproducible operational check for Two Sum with stable indices.',
          3 => 'Verify duplicates tests with a focused assertion, state query, log, metric, or reproducible operational check for Two Sum with stable indices.',
        ),
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
          1 => 'respond-to-the-production-incident',
        ),
      ),
    ),
    'mechanismSteps' => 
    array (
      0 => 
      array (
        'title' => 'previous values map',
        'description' => 'For Two Sum with stable indices, explain previous values map with concrete evidence such as map, seen and connect that evidence to the decision \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\'.',
      ),
      1 => 
      array (
        'title' => 'lookup before insert',
        'description' => 'For Two Sum with stable indices, explain lookup before insert with concrete evidence such as before, complement and connect that evidence to the decision \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\'.',
      ),
      2 => 
      array (
        'title' => 'time and space',
        'description' => 'For Two Sum with stable indices, explain time and space with concrete evidence such as o(n) and connect that evidence to the decision \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\'.',
      ),
      3 => 
      array (
        'title' => 'duplicates tests',
        'description' => 'For Two Sum with stable indices, explain duplicates tests with concrete evidence such as duplicate, test and connect that evidence to the decision \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Two Sum with stable indices decision',
      'scenario' => 'The team is implementing Two Sum with stable indices and must resolve this concrete requirement: Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant. Acceptance evidence covers previous values map, lookup before insert, time and space, duplicates tests, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.',
      'decision' => 'Maintain a map from previously seen value to its index. Before insertion, look for target minus the current value and return the pair.',
      'outcome' => 'An observable result that satisfies the Two Sum with stable indices guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Two Sum with stable indices design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'code',
        'language' => 'php',
        'label' => 'Two Sum with stable indices worked artifact',
        'purpose' => 'Inspect how the Two Sum with stable indices decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Two Sum with stable indices decision must protect.',
        ),
        'content' => 'function twoSum(array $nums, int $target): ?array {
    // Return two distinct original indices or null.
}',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Two Sum with stable indices.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Two Sum with stable indices guarantee testable and exposes the named failure instead of hiding it.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'analyze-the-artifact',
        ),
      ),
    ),
    'commonMistakes' => 
    array (
      0 => 
      array (
        'mistake' => 'The Two Sum with stable indices implementation answers \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\' without proving previous values map. The result can appear correct while duplicates tests remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Two Sum with stable indices result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Two Sum with stable indices and must resolve this concrete requirement: Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant. Acceptance evidence covers previous values map, lookup before insert, time and space, duplicates tests, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Two Sum with stable indices implementation answers \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\' without proving previous values map. The result can appear correct while duplicates tests remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify previous values map with a focused assertion, state query, log, metric, or reproducible operational check for Two Sum with stable indices.',
        1 => 'Verify lookup before insert with a focused assertion, state query, log, metric, or reproducible operational check for Two Sum with stable indices.',
        2 => 'Verify time and space with a focused assertion, state query, log, metric, or reproducible operational check for Two Sum with stable indices.',
        3 => 'Verify duplicates tests with a focused assertion, state query, log, metric, or reproducible operational check for Two Sum with stable indices.',
      ),
      'verification' => 
      array (
        0 => 'Verify previous values map with a focused assertion, state query, log, metric, or reproducible operational check for Two Sum with stable indices.',
        1 => 'Verify lookup before insert with a focused assertion, state query, log, metric, or reproducible operational check for Two Sum with stable indices.',
        2 => 'Verify time and space with a focused assertion, state query, log, metric, or reproducible operational check for Two Sum with stable indices.',
        3 => 'Verify duplicates tests with a focused assertion, state query, log, metric, or reproducible operational check for Two Sum with stable indices.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Two Sum with stable indices provide when answering \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\'?',
        'answer' => 'Maintain a map from previously seen value to its index. Before insertion, look for target minus the current value and return the pair. This preserves distinct indices, handles duplicate values and takes average O(n) time and O(n) space.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Two Sum with stable indices decisions and evidence must be traced for \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\'?',
        'answer' => 'previous values map: For Two Sum with stable indices, explain previous values map with concrete evidence such as map, seen and connect that evidence to the decision \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\'. lookup before insert: For Two Sum with stable indices, explain lookup before insert with concrete evidence such as before, complement and connect that evidence to the decision \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\'. time and space: For Two Sum with stable indices, explain time and space with concrete evidence such as o(n) and connect that evidence to the decision \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\'. duplicates tests: For Two Sum with stable indices, explain duplicates tests with concrete evidence such as duplicate, test and connect that evidence to the decision \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Two Sum with stable indices to resolve \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\'?',
        'answer' => 'The team is implementing Two Sum with stable indices and must resolve this concrete requirement: Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant. Acceptance evidence covers previous values map, lookup before insert, time and space, duplicates tests, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'analyze-the-artifact',
          1 => 'design-the-feature-boundary',
        ),
      ),
      3 => 
      array (
        'id' => 'check-failure',
        'afterSection' => 'production-use',
        'question' => 'What can fail in Two Sum with stable indices while answering \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\', and which evidence confirms recovery?',
        'answer' => 'The Two Sum with stable indices implementation answers \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\' without proving previous values map. The result can appear correct while duplicates tests remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'respond-to-the-production-incident',
        ),
      ),
    ),
    'deepDives' => 
    array (
      0 => 
      array (
        'id' => 'staff-trade-offs',
        'title' => 'Staff-level trade-offs for Two Sum with stable indices',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Two Sum with stable indices guarantee with the simplest alternative that could answer \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Two Sum with stable indices, trade off previous values map against implementation complexity and the cost of proving its evidence in production for \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\'.',
          1 => 'For Two Sum with stable indices, trade off lookup before insert against implementation complexity and the cost of proving its evidence in production for \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\'.',
          2 => 'For Two Sum with stable indices, trade off time and space against implementation complexity and the cost of proving its evidence in production for \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\'.',
          3 => 'For Two Sum with stable indices, trade off duplicates tests against implementation complexity and the cost of proving its evidence in production for \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\'.',
        ),
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
          1 => 'respond-to-the-production-incident',
        ),
      ),
    ),
    'glossary' => 
    array (
      0 => 
      array (
        'term' => 'previous values map',
        'definition' => 'For Two Sum with stable indices, explain previous values map with concrete evidence such as map, seen and connect that evidence to the decision \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\'. Evidence vocabulary: map, seen.',
      ),
      1 => 
      array (
        'term' => 'lookup before insert',
        'definition' => 'For Two Sum with stable indices, explain lookup before insert with concrete evidence such as before, complement and connect that evidence to the decision \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\'. Evidence vocabulary: before, complement.',
      ),
      2 => 
      array (
        'term' => 'time and space',
        'definition' => 'For Two Sum with stable indices, explain time and space with concrete evidence such as o(n) and connect that evidence to the decision \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\'. Evidence vocabulary: o(n).',
      ),
      3 => 
      array (
        'term' => 'duplicates tests',
        'definition' => 'For Two Sum with stable indices, explain duplicates tests with concrete evidence such as duplicate, test and connect that evidence to the decision \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\'. Evidence vocabulary: duplicate, test.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Two Sum with stable indices provide when answering \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\'?',
        'answer' => 'Maintain a map from previously seen value to its index. Before insertion, look for target minus the current value and return the pair. This preserves distinct indices, handles duplicate values and takes average O(n) time and O(n) space.',
      ),
      1 => 
      array (
        'question' => 'Which Two Sum with stable indices decisions and evidence must be traced for \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\'?',
        'answer' => 'previous values map: For Two Sum with stable indices, explain previous values map with concrete evidence such as map, seen and connect that evidence to the decision \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\'. lookup before insert: For Two Sum with stable indices, explain lookup before insert with concrete evidence such as before, complement and connect that evidence to the decision \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\'. time and space: For Two Sum with stable indices, explain time and space with concrete evidence such as o(n) and connect that evidence to the decision \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\'. duplicates tests: For Two Sum with stable indices, explain duplicates tests with concrete evidence such as duplicate, test and connect that evidence to the decision \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Two Sum with stable indices to resolve \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\'?',
        'answer' => 'The team is implementing Two Sum with stable indices and must resolve this concrete requirement: Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant. Acceptance evidence covers previous values map, lookup before insert, time and space, duplicates tests, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Two Sum with stable indices while answering \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\', and which evidence confirms recovery?',
        'answer' => 'The Two Sum with stable indices implementation answers \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\' without proving previous values map. The result can appear correct while duplicates tests remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Two Sum with stable indices and must resolve this concrete requirement: Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant. Acceptance evidence covers previous values map, lookup before insert, time and space, duplicates tests, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Maintain a map from previously seen value to its index. Before insertion, look for target minus the current value and return the pair.',
        'constraints' => 'The Two Sum with stable indices implementation answers \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\' without proving previous values map. The result can appear correct while duplicates tests remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Two Sum with stable indices implementation answers \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\' without proving previous values map. The result can appear correct while duplicates tests remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Two Sum with stable indices guarantee no longer holds for the scenario.',
        'prevention' => 'Verify previous values map with a focused assertion, state query, log, metric, or reproducible operational check for Two Sum with stable indices.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify duplicates tests with a focused assertion, state query, log, metric, or reproducible operational check for Two Sum with stable indices.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Two Sum with stable indices when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Two Sum with stable indices when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify previous values map with a focused assertion, state query, log, metric, or reproducible operational check for Two Sum with stable indices.',
      1 => 'Verify lookup before insert with a focused assertion, state query, log, metric, or reproducible operational check for Two Sum with stable indices.',
      2 => 'Verify time and space with a focused assertion, state query, log, metric, or reproducible operational check for Two Sum with stable indices.',
      3 => 'Verify duplicates tests with a focused assertion, state query, log, metric, or reproducible operational check for Two Sum with stable indices.',
    ),
    'codeExamples' => 
    array (
      0 => 
      array (
        'language' => 'php',
        'label' => 'Two Sum with stable indices example',
        'code' => 'function twoSum(array $nums, int $target): ?array {
    // Return two distinct original indices or null.
}',
        'walkthrough' => 'Locate the input. Trace the decision. Verify the result.',
        'expectedResult' => 'The example preserves the Two Sum with stable indices guarantee.',
      ),
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'previous values map',
      'description' => 'For Two Sum with stable indices, explain previous values map with concrete evidence such as map, seen and connect that evidence to the decision \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\'.',
      'terms' => 
      array (
        0 => 'map',
        1 => 'seen',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'map',
        ),
        1 => 
        array (
          0 => 'seen',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'lookup before insert',
      'description' => 'For Two Sum with stable indices, explain lookup before insert with concrete evidence such as before, complement and connect that evidence to the decision \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\'.',
      'terms' => 
      array (
        0 => 'before',
        1 => 'complement',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'before',
        ),
        1 => 
        array (
          0 => 'complement',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'time and space',
      'description' => 'For Two Sum with stable indices, explain time and space with concrete evidence such as o(n) and connect that evidence to the decision \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\'.',
      'terms' => 
      array (
        0 => 'o(n)',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'o(n)',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'duplicates tests',
      'description' => 'For Two Sum with stable indices, explain duplicates tests with concrete evidence such as duplicate, test and connect that evidence to the decision \'Implement twoSum(array $nums, int $target):?array in PHP. Return distinct original indices, or null. Input: [2,7,11,15], 9 → [0,1] Input: [3,3], 6 → [0,1] Input: [1,2], 8 → null Assume integer values and representable complements; explain the one-pass invariant.\'.',
      'terms' => 
      array (
        0 => 'duplicate',
        1 => 'test',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'duplicate',
        ),
        1 => 
        array (
          0 => 'test',
        ),
      ),
      'weight' => 1,
    ),
  ),
  'sourceKeys' => 
  array (
    0 => 'php-manual',
    1 => 'google-sre',
    2 => 'github-actions',
  ),
);
