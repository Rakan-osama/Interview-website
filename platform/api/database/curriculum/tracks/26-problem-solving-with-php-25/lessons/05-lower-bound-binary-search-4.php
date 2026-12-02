<?php

return array (
  'legacyKey' => '25-4',
  'slug' => 'lower-bound-binary-search-4',
  'title' => 'Lower-bound binary search',
  'position' => 4,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Lower-bound binary search, apply it to the decision \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Maintain [low, high) as the candidate interval. If nums[mid] is below target, move low to mid+1; otherwise move high to mid.

The core idea
At convergence low is the first qualifying index, possibly n.

Treat Lower-bound binary search as a contract at the boundary raised by this question: Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2 The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Lower-bound binary search from the scenario input through the decision point to the result for \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Lower-bound binary search and must resolve this concrete requirement: Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2 Acceptance evidence covers half-open invariant, shrink branches, duplicates end, complexity, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Lower-bound binary search decision answers \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Lower-bound binary search implementation answers \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\' without proving half-open invariant. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected.

Correct the Lower-bound binary search design for \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Lower-bound binary search for \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Maintain [low, high) as the candidate interval. If nums[mid] is below target, move low to mid+1; otherwise move high to mid.',
    'practical_example' => 'The team is implementing Lower-bound binary search and must resolve this concrete requirement: Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2 Acceptance evidence covers half-open invariant, shrink branches, duplicates end, complexity, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2 Answer requirements: address half-open invariant; shrink branches; duplicates end; complexity. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Maintain [low, high) as the candidate interval. If nums[mid] is below target, move low to mid+1; otherwise move high to mid. At convergence low is the first qualifying index, possibly n. Maintain [low, high) as the candidate interval. If nums[mid] is below target, move low to mid+1; otherwise move high to mid. The main failure to prevent is: The Lower-bound binary search implementation answers \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\' without proving half-open invariant. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected. Verify half-open invariant with a focused assertion, state query, log, metric, or reproducible operational check for Lower-bound binary search.',
    'code' => 'function lowerBound(array $nums, int $target): int {
    // Sorted dense integer list.
}',
    'reference_solution' => 'Maintain [low, high) as the candidate interval. If nums[mid] is below target, move low to mid+1; otherwise move high to mid. At convergence low is the first qualifying index, possibly n. Maintain [low, high) as the candidate interval. If nums[mid] is below target, move low to mid+1; otherwise move high to mid. The main failure to prevent is: The Lower-bound binary search implementation answers \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\' without proving half-open invariant. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected. Verify half-open invariant with a focused assertion, state query, log, metric, or reproducible operational check for Lower-bound binary search.',
    'common_mistake' => 'The Lower-bound binary search implementation answers \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\' without proving half-open invariant. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Lower-bound binary search implementation answers \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\' without proving half-open invariant. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'lower',
      1 => 'bound',
      2 => 'binary',
      3 => 'search',
      4 => 'interval',
      5 => 'half-open',
      6 => 'mid',
      7 => 'low',
      8 => 'high',
      9 => 'first',
      10 => 'duplicate',
      11 => 'log',
    ),
    'brief' => 'Maintain [low, high) as the candidate interval. If nums[mid] is below target, move low to mid+1; otherwise move high to mid.',
    'definition' => 'Maintain [low, high) as the candidate interval. If nums[mid] is below target, move low to mid+1; otherwise move high to mid. At convergence low is the first qualifying index, possibly n.',
    'overview' => 
    array (
      'summary' => 'Maintain [low, high) as the candidate interval. If nums[mid] is below target, move low to mid+1; otherwise move high to mid.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\' can violate the Lower-bound binary search guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Lower-bound binary search, apply it to the decision \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Lower-bound binary search guarantees for \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'half-open invariant',
        'explanation' => 'For Lower-bound binary search, explain half-open invariant with concrete evidence such as interval, half-open and connect that evidence to the decision \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'shrink branches',
        'explanation' => 'For Lower-bound binary search, explain shrink branches with concrete evidence such as mid, low, high and connect that evidence to the decision \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'duplicates end',
        'explanation' => 'For Lower-bound binary search, explain duplicates end with concrete evidence such as first, duplicate and connect that evidence to the decision \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'complexity',
        'explanation' => 'For Lower-bound binary search, explain complexity with concrete evidence such as log and connect that evidence to the decision \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\', locate the first state or assumption that can violate the Lower-bound binary search guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'At convergence low is the first qualifying index, possibly n.',
          1 => 'Treat Lower-bound binary search as a contract at the boundary raised by this question: Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2 The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Lower-bound binary search from the scenario input through the decision point to the result for \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'half-open invariant: For Lower-bound binary search, explain half-open invariant with concrete evidence such as interval, half-open and connect that evidence to the decision \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\'.',
          1 => 'shrink branches: For Lower-bound binary search, explain shrink branches with concrete evidence such as mid, low, high and connect that evidence to the decision \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\'.',
          2 => 'duplicates end: For Lower-bound binary search, explain duplicates end with concrete evidence such as first, duplicate and connect that evidence to the decision \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\'.',
          3 => 'complexity: For Lower-bound binary search, explain complexity with concrete evidence such as log and connect that evidence to the decision \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\'.',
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
          0 => 'The team is implementing Lower-bound binary search and must resolve this concrete requirement: Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2 Acceptance evidence covers half-open invariant, shrink branches, duplicates end, complexity, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Lower-bound binary search decision answers \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\'.',
          1 => 'Decision: apply the Lower-bound binary search rule at the component that owns the invariant.',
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
          0 => 'The Lower-bound binary search implementation answers \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\' without proving half-open invariant. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Lower-bound binary search design for \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Lower-bound binary search for \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify half-open invariant with a focused assertion, state query, log, metric, or reproducible operational check for Lower-bound binary search.',
          1 => 'Verify shrink branches with a focused assertion, state query, log, metric, or reproducible operational check for Lower-bound binary search.',
          2 => 'Verify duplicates end with a focused assertion, state query, log, metric, or reproducible operational check for Lower-bound binary search.',
          3 => 'Verify complexity with a focused assertion, state query, log, metric, or reproducible operational check for Lower-bound binary search.',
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
        'title' => 'half-open invariant',
        'description' => 'For Lower-bound binary search, explain half-open invariant with concrete evidence such as interval, half-open and connect that evidence to the decision \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\'.',
      ),
      1 => 
      array (
        'title' => 'shrink branches',
        'description' => 'For Lower-bound binary search, explain shrink branches with concrete evidence such as mid, low, high and connect that evidence to the decision \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\'.',
      ),
      2 => 
      array (
        'title' => 'duplicates end',
        'description' => 'For Lower-bound binary search, explain duplicates end with concrete evidence such as first, duplicate and connect that evidence to the decision \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\'.',
      ),
      3 => 
      array (
        'title' => 'complexity',
        'description' => 'For Lower-bound binary search, explain complexity with concrete evidence such as log and connect that evidence to the decision \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Lower-bound binary search decision',
      'scenario' => 'The team is implementing Lower-bound binary search and must resolve this concrete requirement: Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2 Acceptance evidence covers half-open invariant, shrink branches, duplicates end, complexity, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2',
      'decision' => 'Maintain [low, high) as the candidate interval. If nums[mid] is below target, move low to mid+1; otherwise move high to mid.',
      'outcome' => 'An observable result that satisfies the Lower-bound binary search guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Lower-bound binary search design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'code',
        'language' => 'php',
        'label' => 'Lower-bound binary search worked artifact',
        'purpose' => 'Inspect how the Lower-bound binary search decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Lower-bound binary search decision must protect.',
        ),
        'content' => 'function lowerBound(array $nums, int $target): int {
    // Sorted dense integer list.
}',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Lower-bound binary search.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Lower-bound binary search guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Lower-bound binary search implementation answers \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\' without proving half-open invariant. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Lower-bound binary search result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Lower-bound binary search and must resolve this concrete requirement: Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2 Acceptance evidence covers half-open invariant, shrink branches, duplicates end, complexity, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Lower-bound binary search implementation answers \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\' without proving half-open invariant. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify half-open invariant with a focused assertion, state query, log, metric, or reproducible operational check for Lower-bound binary search.',
        1 => 'Verify shrink branches with a focused assertion, state query, log, metric, or reproducible operational check for Lower-bound binary search.',
        2 => 'Verify duplicates end with a focused assertion, state query, log, metric, or reproducible operational check for Lower-bound binary search.',
        3 => 'Verify complexity with a focused assertion, state query, log, metric, or reproducible operational check for Lower-bound binary search.',
      ),
      'verification' => 
      array (
        0 => 'Verify half-open invariant with a focused assertion, state query, log, metric, or reproducible operational check for Lower-bound binary search.',
        1 => 'Verify shrink branches with a focused assertion, state query, log, metric, or reproducible operational check for Lower-bound binary search.',
        2 => 'Verify duplicates end with a focused assertion, state query, log, metric, or reproducible operational check for Lower-bound binary search.',
        3 => 'Verify complexity with a focused assertion, state query, log, metric, or reproducible operational check for Lower-bound binary search.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Lower-bound binary search provide when answering \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\'?',
        'answer' => 'Maintain [low, high) as the candidate interval. If nums[mid] is below target, move low to mid+1; otherwise move high to mid. At convergence low is the first qualifying index, possibly n.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Lower-bound binary search decisions and evidence must be traced for \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\'?',
        'answer' => 'half-open invariant: For Lower-bound binary search, explain half-open invariant with concrete evidence such as interval, half-open and connect that evidence to the decision \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\'. shrink branches: For Lower-bound binary search, explain shrink branches with concrete evidence such as mid, low, high and connect that evidence to the decision \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\'. duplicates end: For Lower-bound binary search, explain duplicates end with concrete evidence such as first, duplicate and connect that evidence to the decision \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\'. complexity: For Lower-bound binary search, explain complexity with concrete evidence such as log and connect that evidence to the decision \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Lower-bound binary search to resolve \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\'?',
        'answer' => 'The team is implementing Lower-bound binary search and must resolve this concrete requirement: Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2 Acceptance evidence covers half-open invariant, shrink branches, duplicates end, complexity, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Lower-bound binary search while answering \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\', and which evidence confirms recovery?',
        'answer' => 'The Lower-bound binary search implementation answers \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\' without proving half-open invariant. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Lower-bound binary search',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Lower-bound binary search guarantee with the simplest alternative that could answer \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Lower-bound binary search, trade off half-open invariant against implementation complexity and the cost of proving its evidence in production for \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\'.',
          1 => 'For Lower-bound binary search, trade off shrink branches against implementation complexity and the cost of proving its evidence in production for \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\'.',
          2 => 'For Lower-bound binary search, trade off duplicates end against implementation complexity and the cost of proving its evidence in production for \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\'.',
          3 => 'For Lower-bound binary search, trade off complexity against implementation complexity and the cost of proving its evidence in production for \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\'.',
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
        'term' => 'half-open invariant',
        'definition' => 'For Lower-bound binary search, explain half-open invariant with concrete evidence such as interval, half-open and connect that evidence to the decision \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\'. Evidence vocabulary: interval, half-open.',
      ),
      1 => 
      array (
        'term' => 'shrink branches',
        'definition' => 'For Lower-bound binary search, explain shrink branches with concrete evidence such as mid, low, high and connect that evidence to the decision \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\'. Evidence vocabulary: mid, low, high.',
      ),
      2 => 
      array (
        'term' => 'duplicates end',
        'definition' => 'For Lower-bound binary search, explain duplicates end with concrete evidence such as first, duplicate and connect that evidence to the decision \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\'. Evidence vocabulary: first, duplicate.',
      ),
      3 => 
      array (
        'term' => 'complexity',
        'definition' => 'For Lower-bound binary search, explain complexity with concrete evidence such as log and connect that evidence to the decision \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\'. Evidence vocabulary: log.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Lower-bound binary search provide when answering \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\'?',
        'answer' => 'Maintain [low, high) as the candidate interval. If nums[mid] is below target, move low to mid+1; otherwise move high to mid. At convergence low is the first qualifying index, possibly n.',
      ),
      1 => 
      array (
        'question' => 'Which Lower-bound binary search decisions and evidence must be traced for \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\'?',
        'answer' => 'half-open invariant: For Lower-bound binary search, explain half-open invariant with concrete evidence such as interval, half-open and connect that evidence to the decision \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\'. shrink branches: For Lower-bound binary search, explain shrink branches with concrete evidence such as mid, low, high and connect that evidence to the decision \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\'. duplicates end: For Lower-bound binary search, explain duplicates end with concrete evidence such as first, duplicate and connect that evidence to the decision \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\'. complexity: For Lower-bound binary search, explain complexity with concrete evidence such as log and connect that evidence to the decision \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Lower-bound binary search to resolve \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\'?',
        'answer' => 'The team is implementing Lower-bound binary search and must resolve this concrete requirement: Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2 Acceptance evidence covers half-open invariant, shrink branches, duplicates end, complexity, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Lower-bound binary search while answering \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\', and which evidence confirms recovery?',
        'answer' => 'The Lower-bound binary search implementation answers \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\' without proving half-open invariant. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Lower-bound binary search and must resolve this concrete requirement: Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2 Acceptance evidence covers half-open invariant, shrink branches, duplicates end, complexity, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Maintain [low, high) as the candidate interval. If nums[mid] is below target, move low to mid+1; otherwise move high to mid.',
        'constraints' => 'The Lower-bound binary search implementation answers \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\' without proving half-open invariant. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Lower-bound binary search implementation answers \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\' without proving half-open invariant. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Lower-bound binary search guarantee no longer holds for the scenario.',
        'prevention' => 'Verify half-open invariant with a focused assertion, state query, log, metric, or reproducible operational check for Lower-bound binary search.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify complexity with a focused assertion, state query, log, metric, or reproducible operational check for Lower-bound binary search.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Lower-bound binary search when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Lower-bound binary search when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify half-open invariant with a focused assertion, state query, log, metric, or reproducible operational check for Lower-bound binary search.',
      1 => 'Verify shrink branches with a focused assertion, state query, log, metric, or reproducible operational check for Lower-bound binary search.',
      2 => 'Verify duplicates end with a focused assertion, state query, log, metric, or reproducible operational check for Lower-bound binary search.',
      3 => 'Verify complexity with a focused assertion, state query, log, metric, or reproducible operational check for Lower-bound binary search.',
    ),
    'codeExamples' => 
    array (
      0 => 
      array (
        'language' => 'php',
        'label' => 'Lower-bound binary search example',
        'code' => 'function lowerBound(array $nums, int $target): int {
    // Sorted dense integer list.
}',
        'walkthrough' => 'Locate the input. Trace the decision. Verify the result.',
        'expectedResult' => 'The example preserves the Lower-bound binary search guarantee.',
      ),
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'half-open invariant',
      'description' => 'For Lower-bound binary search, explain half-open invariant with concrete evidence such as interval, half-open and connect that evidence to the decision \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\'.',
      'terms' => 
      array (
        0 => 'interval',
        1 => 'half-open',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'interval',
        ),
        1 => 
        array (
          0 => 'half-open',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'shrink branches',
      'description' => 'For Lower-bound binary search, explain shrink branches with concrete evidence such as mid, low, high and connect that evidence to the decision \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\'.',
      'terms' => 
      array (
        0 => 'mid',
        1 => 'low',
        2 => 'high',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'mid',
        ),
        1 => 
        array (
          0 => 'low',
        ),
        2 => 
        array (
          0 => 'high',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'duplicates end',
      'description' => 'For Lower-bound binary search, explain duplicates end with concrete evidence such as first, duplicate and connect that evidence to the decision \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\'.',
      'terms' => 
      array (
        0 => 'first',
        1 => 'duplicate',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'first',
        ),
        1 => 
        array (
          0 => 'duplicate',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'complexity',
      'description' => 'For Lower-bound binary search, explain complexity with concrete evidence such as log and connect that evidence to the decision \'Implement lowerBound for a sorted integer list. Return the first index whose value is >= target, or count($nums). [1,2,2,4], 2 → 1 [1,2,2,4], 3 → 3 [], 5 → 0 [1,2], 9 → 2\'.',
      'terms' => 
      array (
        0 => 'log',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'log',
        ),
      ),
      'weight' => 1,
    ),
  ),
  'sourceKeys' => 
  array (
    0 => 'postgresql-docs',
    1 => 'google-sre',
    2 => 'git-book',
  ),
);
