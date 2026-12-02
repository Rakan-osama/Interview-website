<?php

return array (
  'legacyKey' => '25-6',
  'slug' => 'count-subarrays-with-a-target-sum-6',
  'title' => 'Count subarrays with a target sum',
  'position' => 6,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Count subarrays with a target sum, apply it to the decision \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Initialize prefix frequency 0 to one. For each new prefix sum, add frequency(prefix-k) to the answer before recording the new prefix.

The core idea
This counts distinct starting boundaries, including subarrays beginning at index zero.

Treat Count subarrays with a target sum as a contract at the boundary raised by this question: Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Count subarrays with a target sum from the scenario input through the decision point to the result for \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Count subarrays with a target sum and must resolve this concrete requirement: Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable. Acceptance evidence covers prefix sum, initial zero, count before insert, negative and complexity, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Count subarrays with a target sum decision answers \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Count subarrays with a target sum implementation answers \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\' without proving prefix sum. The result can appear correct while negative and complexity remains unverified, leaving the exact failure named by the question undetected.

Correct the Count subarrays with a target sum design for \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Count subarrays with a target sum for \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Initialize prefix frequency 0 to one. For each new prefix sum, add frequency(prefix-k) to the answer before recording the new prefix.',
    'practical_example' => 'The team is implementing Count subarrays with a target sum and must resolve this concrete requirement: Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable. Acceptance evidence covers prefix sum, initial zero, count before insert, negative and complexity, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable. Answer requirements: address prefix sum; initial zero; count before insert; negative and complexity. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Initialize prefix frequency 0 to one. For each new prefix sum, add frequency(prefix-k) to the answer before recording the new prefix. This counts distinct starting boundaries, including subarrays beginning at index zero. Initialize prefix frequency 0 to one. For each new prefix sum, add frequency(prefix-k) to the answer before recording the new prefix. The main failure to prevent is: The Count subarrays with a target sum implementation answers \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\' without proving prefix sum. The result can appear correct while negative and complexity remains unverified, leaving the exact failure named by the question undetected. Verify prefix sum with a focused assertion, state query, log, metric, or reproducible operational check for Count subarrays with a target sum.',
    'code' => 'function countTargetSubarrays(array $nums, int $k): int {
    // Negative integers allowed.
}',
    'reference_solution' => 'Initialize prefix frequency 0 to one. For each new prefix sum, add frequency(prefix-k) to the answer before recording the new prefix. This counts distinct starting boundaries, including subarrays beginning at index zero. Initialize prefix frequency 0 to one. For each new prefix sum, add frequency(prefix-k) to the answer before recording the new prefix. The main failure to prevent is: The Count subarrays with a target sum implementation answers \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\' without proving prefix sum. The result can appear correct while negative and complexity remains unverified, leaving the exact failure named by the question undetected. Verify prefix sum with a focused assertion, state query, log, metric, or reproducible operational check for Count subarrays with a target sum.',
    'common_mistake' => 'The Count subarrays with a target sum implementation answers \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\' without proving prefix sum. The result can appear correct while negative and complexity remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Count subarrays with a target sum implementation answers \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\' without proving prefix sum. The result can appear correct while negative and complexity remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'count',
      1 => 'subarrays',
      2 => 'with',
      3 => 'target',
      4 => 'sum',
      5 => 'prefix',
      6 => 'zero',
      7 => 'before',
      8 => 'frequenc',
      9 => 'negative',
      10 => 'o(n)',
    ),
    'brief' => 'Initialize prefix frequency 0 to one. For each new prefix sum, add frequency(prefix-k) to the answer before recording the new prefix.',
    'definition' => 'Initialize prefix frequency 0 to one. For each new prefix sum, add frequency(prefix-k) to the answer before recording the new prefix. This counts distinct starting boundaries, including subarrays beginning at index zero.',
    'overview' => 
    array (
      'summary' => 'Initialize prefix frequency 0 to one. For each new prefix sum, add frequency(prefix-k) to the answer before recording the new prefix.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\' can violate the Count subarrays with a target sum guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Count subarrays with a target sum, apply it to the decision \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Count subarrays with a target sum guarantees for \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'prefix sum',
        'explanation' => 'For Count subarrays with a target sum, explain prefix sum with concrete evidence such as prefix and connect that evidence to the decision \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'initial zero',
        'explanation' => 'For Count subarrays with a target sum, explain initial zero with concrete evidence such as zero and connect that evidence to the decision \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'count before insert',
        'explanation' => 'For Count subarrays with a target sum, explain count before insert with concrete evidence such as before, frequenc and connect that evidence to the decision \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'negative and complexity',
        'explanation' => 'For Count subarrays with a target sum, explain negative and complexity with concrete evidence such as negative, o(n) and connect that evidence to the decision \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\', locate the first state or assumption that can violate the Count subarrays with a target sum guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'This counts distinct starting boundaries, including subarrays beginning at index zero.',
          1 => 'Treat Count subarrays with a target sum as a contract at the boundary raised by this question: Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Count subarrays with a target sum from the scenario input through the decision point to the result for \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'prefix sum: For Count subarrays with a target sum, explain prefix sum with concrete evidence such as prefix and connect that evidence to the decision \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\'.',
          1 => 'initial zero: For Count subarrays with a target sum, explain initial zero with concrete evidence such as zero and connect that evidence to the decision \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\'.',
          2 => 'count before insert: For Count subarrays with a target sum, explain count before insert with concrete evidence such as before, frequenc and connect that evidence to the decision \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\'.',
          3 => 'negative and complexity: For Count subarrays with a target sum, explain negative and complexity with concrete evidence such as negative, o(n) and connect that evidence to the decision \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\'.',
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
          0 => 'The team is implementing Count subarrays with a target sum and must resolve this concrete requirement: Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable. Acceptance evidence covers prefix sum, initial zero, count before insert, negative and complexity, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Count subarrays with a target sum decision answers \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\'.',
          1 => 'Decision: apply the Count subarrays with a target sum rule at the component that owns the invariant.',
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
          0 => 'The Count subarrays with a target sum implementation answers \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\' without proving prefix sum. The result can appear correct while negative and complexity remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Count subarrays with a target sum design for \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Count subarrays with a target sum for \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify prefix sum with a focused assertion, state query, log, metric, or reproducible operational check for Count subarrays with a target sum.',
          1 => 'Verify initial zero with a focused assertion, state query, log, metric, or reproducible operational check for Count subarrays with a target sum.',
          2 => 'Verify count before insert with a focused assertion, state query, log, metric, or reproducible operational check for Count subarrays with a target sum.',
          3 => 'Verify negative and complexity with a focused assertion, state query, log, metric, or reproducible operational check for Count subarrays with a target sum.',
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
        'title' => 'prefix sum',
        'description' => 'For Count subarrays with a target sum, explain prefix sum with concrete evidence such as prefix and connect that evidence to the decision \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\'.',
      ),
      1 => 
      array (
        'title' => 'initial zero',
        'description' => 'For Count subarrays with a target sum, explain initial zero with concrete evidence such as zero and connect that evidence to the decision \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\'.',
      ),
      2 => 
      array (
        'title' => 'count before insert',
        'description' => 'For Count subarrays with a target sum, explain count before insert with concrete evidence such as before, frequenc and connect that evidence to the decision \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\'.',
      ),
      3 => 
      array (
        'title' => 'negative and complexity',
        'description' => 'For Count subarrays with a target sum, explain negative and complexity with concrete evidence such as negative, o(n) and connect that evidence to the decision \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Count subarrays with a target sum decision',
      'scenario' => 'The team is implementing Count subarrays with a target sum and must resolve this concrete requirement: Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable. Acceptance evidence covers prefix sum, initial zero, count before insert, negative and complexity, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.',
      'decision' => 'Initialize prefix frequency 0 to one. For each new prefix sum, add frequency(prefix-k) to the answer before recording the new prefix.',
      'outcome' => 'An observable result that satisfies the Count subarrays with a target sum guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Count subarrays with a target sum design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'code',
        'language' => 'php',
        'label' => 'Count subarrays with a target sum worked artifact',
        'purpose' => 'Inspect how the Count subarrays with a target sum decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Count subarrays with a target sum decision must protect.',
        ),
        'content' => 'function countTargetSubarrays(array $nums, int $k): int {
    // Negative integers allowed.
}',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Count subarrays with a target sum.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Count subarrays with a target sum guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Count subarrays with a target sum implementation answers \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\' without proving prefix sum. The result can appear correct while negative and complexity remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Count subarrays with a target sum result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Count subarrays with a target sum and must resolve this concrete requirement: Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable. Acceptance evidence covers prefix sum, initial zero, count before insert, negative and complexity, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Count subarrays with a target sum implementation answers \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\' without proving prefix sum. The result can appear correct while negative and complexity remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify prefix sum with a focused assertion, state query, log, metric, or reproducible operational check for Count subarrays with a target sum.',
        1 => 'Verify initial zero with a focused assertion, state query, log, metric, or reproducible operational check for Count subarrays with a target sum.',
        2 => 'Verify count before insert with a focused assertion, state query, log, metric, or reproducible operational check for Count subarrays with a target sum.',
        3 => 'Verify negative and complexity with a focused assertion, state query, log, metric, or reproducible operational check for Count subarrays with a target sum.',
      ),
      'verification' => 
      array (
        0 => 'Verify prefix sum with a focused assertion, state query, log, metric, or reproducible operational check for Count subarrays with a target sum.',
        1 => 'Verify initial zero with a focused assertion, state query, log, metric, or reproducible operational check for Count subarrays with a target sum.',
        2 => 'Verify count before insert with a focused assertion, state query, log, metric, or reproducible operational check for Count subarrays with a target sum.',
        3 => 'Verify negative and complexity with a focused assertion, state query, log, metric, or reproducible operational check for Count subarrays with a target sum.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Count subarrays with a target sum provide when answering \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\'?',
        'answer' => 'Initialize prefix frequency 0 to one. For each new prefix sum, add frequency(prefix-k) to the answer before recording the new prefix. This counts distinct starting boundaries, including subarrays beginning at index zero.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Count subarrays with a target sum decisions and evidence must be traced for \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\'?',
        'answer' => 'prefix sum: For Count subarrays with a target sum, explain prefix sum with concrete evidence such as prefix and connect that evidence to the decision \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\'. initial zero: For Count subarrays with a target sum, explain initial zero with concrete evidence such as zero and connect that evidence to the decision \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\'. count before insert: For Count subarrays with a target sum, explain count before insert with concrete evidence such as before, frequenc and connect that evidence to the decision \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\'. negative and complexity: For Count subarrays with a target sum, explain negative and complexity with concrete evidence such as negative, o(n) and connect that evidence to the decision \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Count subarrays with a target sum to resolve \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\'?',
        'answer' => 'The team is implementing Count subarrays with a target sum and must resolve this concrete requirement: Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable. Acceptance evidence covers prefix sum, initial zero, count before insert, negative and complexity, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Count subarrays with a target sum while answering \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\', and which evidence confirms recovery?',
        'answer' => 'The Count subarrays with a target sum implementation answers \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\' without proving prefix sum. The result can appear correct while negative and complexity remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Count subarrays with a target sum',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Count subarrays with a target sum guarantee with the simplest alternative that could answer \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Count subarrays with a target sum, trade off prefix sum against implementation complexity and the cost of proving its evidence in production for \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\'.',
          1 => 'For Count subarrays with a target sum, trade off initial zero against implementation complexity and the cost of proving its evidence in production for \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\'.',
          2 => 'For Count subarrays with a target sum, trade off count before insert against implementation complexity and the cost of proving its evidence in production for \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\'.',
          3 => 'For Count subarrays with a target sum, trade off negative and complexity against implementation complexity and the cost of proving its evidence in production for \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\'.',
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
        'term' => 'prefix sum',
        'definition' => 'For Count subarrays with a target sum, explain prefix sum with concrete evidence such as prefix and connect that evidence to the decision \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\'. Evidence vocabulary: prefix.',
      ),
      1 => 
      array (
        'term' => 'initial zero',
        'definition' => 'For Count subarrays with a target sum, explain initial zero with concrete evidence such as zero and connect that evidence to the decision \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\'. Evidence vocabulary: zero.',
      ),
      2 => 
      array (
        'term' => 'count before insert',
        'definition' => 'For Count subarrays with a target sum, explain count before insert with concrete evidence such as before, frequenc and connect that evidence to the decision \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\'. Evidence vocabulary: before, frequenc.',
      ),
      3 => 
      array (
        'term' => 'negative and complexity',
        'definition' => 'For Count subarrays with a target sum, explain negative and complexity with concrete evidence such as negative, o(n) and connect that evidence to the decision \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\'. Evidence vocabulary: negative, o(n).',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Count subarrays with a target sum provide when answering \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\'?',
        'answer' => 'Initialize prefix frequency 0 to one. For each new prefix sum, add frequency(prefix-k) to the answer before recording the new prefix. This counts distinct starting boundaries, including subarrays beginning at index zero.',
      ),
      1 => 
      array (
        'question' => 'Which Count subarrays with a target sum decisions and evidence must be traced for \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\'?',
        'answer' => 'prefix sum: For Count subarrays with a target sum, explain prefix sum with concrete evidence such as prefix and connect that evidence to the decision \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\'. initial zero: For Count subarrays with a target sum, explain initial zero with concrete evidence such as zero and connect that evidence to the decision \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\'. count before insert: For Count subarrays with a target sum, explain count before insert with concrete evidence such as before, frequenc and connect that evidence to the decision \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\'. negative and complexity: For Count subarrays with a target sum, explain negative and complexity with concrete evidence such as negative, o(n) and connect that evidence to the decision \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Count subarrays with a target sum to resolve \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\'?',
        'answer' => 'The team is implementing Count subarrays with a target sum and must resolve this concrete requirement: Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable. Acceptance evidence covers prefix sum, initial zero, count before insert, negative and complexity, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Count subarrays with a target sum while answering \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\', and which evidence confirms recovery?',
        'answer' => 'The Count subarrays with a target sum implementation answers \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\' without proving prefix sum. The result can appear correct while negative and complexity remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Count subarrays with a target sum and must resolve this concrete requirement: Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable. Acceptance evidence covers prefix sum, initial zero, count before insert, negative and complexity, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Initialize prefix frequency 0 to one. For each new prefix sum, add frequency(prefix-k) to the answer before recording the new prefix.',
        'constraints' => 'The Count subarrays with a target sum implementation answers \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\' without proving prefix sum. The result can appear correct while negative and complexity remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Count subarrays with a target sum implementation answers \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\' without proving prefix sum. The result can appear correct while negative and complexity remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Count subarrays with a target sum guarantee no longer holds for the scenario.',
        'prevention' => 'Verify prefix sum with a focused assertion, state query, log, metric, or reproducible operational check for Count subarrays with a target sum.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify negative and complexity with a focused assertion, state query, log, metric, or reproducible operational check for Count subarrays with a target sum.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Count subarrays with a target sum when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Count subarrays with a target sum when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify prefix sum with a focused assertion, state query, log, metric, or reproducible operational check for Count subarrays with a target sum.',
      1 => 'Verify initial zero with a focused assertion, state query, log, metric, or reproducible operational check for Count subarrays with a target sum.',
      2 => 'Verify count before insert with a focused assertion, state query, log, metric, or reproducible operational check for Count subarrays with a target sum.',
      3 => 'Verify negative and complexity with a focused assertion, state query, log, metric, or reproducible operational check for Count subarrays with a target sum.',
    ),
    'codeExamples' => 
    array (
      0 => 
      array (
        'language' => 'php',
        'label' => 'Count subarrays with a target sum example',
        'code' => 'function countTargetSubarrays(array $nums, int $k): int {
    // Negative integers allowed.
}',
        'walkthrough' => 'Locate the input. Trace the decision. Verify the result.',
        'expectedResult' => 'The example preserves the Count subarrays with a target sum guarantee.',
      ),
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'prefix sum',
      'description' => 'For Count subarrays with a target sum, explain prefix sum with concrete evidence such as prefix and connect that evidence to the decision \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\'.',
      'terms' => 
      array (
        0 => 'prefix',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'prefix',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'initial zero',
      'description' => 'For Count subarrays with a target sum, explain initial zero with concrete evidence such as zero and connect that evidence to the decision \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\'.',
      'terms' => 
      array (
        0 => 'zero',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'zero',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'count before insert',
      'description' => 'For Count subarrays with a target sum, explain count before insert with concrete evidence such as before, frequenc and connect that evidence to the decision \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\'.',
      'terms' => 
      array (
        0 => 'before',
        1 => 'frequenc',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'before',
        ),
        1 => 
        array (
          0 => 'frequenc',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'negative and complexity',
      'description' => 'For Count subarrays with a target sum, explain negative and complexity with concrete evidence such as negative, o(n) and connect that evidence to the decision \'Count contiguous subarrays whose sum equals k; negative integers are allowed. [1,1,1], 2 → 2 [1,-1,0], 0 → 3 [], 0 → 0 Assume all intermediate integer arithmetic is representable.\'.',
      'terms' => 
      array (
        0 => 'negative',
        1 => 'o(n)',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'negative',
        ),
        1 => 
        array (
          0 => 'o(n)',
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
