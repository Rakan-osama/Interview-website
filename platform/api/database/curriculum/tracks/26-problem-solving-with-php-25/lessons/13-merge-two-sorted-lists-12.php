<?php

return array (
  'legacyKey' => '25-12',
  'slug' => 'merge-two-sorted-lists-12',
  'title' => 'Merge two sorted lists',
  'position' => 12,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Merge two sorted lists, apply it to the decision \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Compare the two current elements and append the smaller, then append the remaining suffix. The output is always the sorted merge of consumed prefixes.

The core idea
Time O(n+m), auxiliary state O(1) excluding O(n+m) output.

Treat Merge two sorted lists as a contract at the boundary raised by this question: Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Merge two sorted lists from the scenario input through the decision point to the result for \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Merge two sorted lists and must resolve this concrete requirement: Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant. Acceptance evidence covers two pointers, sorted prefix invariant, remaining suffix, complexity, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Merge two sorted lists decision answers \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Merge two sorted lists implementation answers \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\' without proving two pointers. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected.

Correct the Merge two sorted lists design for \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Merge two sorted lists for \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Compare the two current elements and append the smaller, then append the remaining suffix. The output is always the sorted merge of consumed prefixes.',
    'practical_example' => 'The team is implementing Merge two sorted lists and must resolve this concrete requirement: Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant. Acceptance evidence covers two pointers, sorted prefix invariant, remaining suffix, complexity, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant. Answer requirements: address two pointers; sorted prefix invariant; remaining suffix; complexity. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Compare the two current elements and append the smaller, then append the remaining suffix. The output is always the sorted merge of consumed prefixes. Time O(n+m), auxiliary state O(1) excluding O(n+m) output. Compare the two current elements and append the smaller, then append the remaining suffix. The output is always the sorted merge of consumed prefixes. The main failure to prevent is: The Merge two sorted lists implementation answers \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\' without proving two pointers. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected. Verify two pointers with a focused assertion, state query, log, metric, or reproducible operational check for Merge two sorted lists.',
    'code' => 'function mergeSorted(array $a, array $b): array {
    // Sorted dense integer lists.
}',
    'reference_solution' => 'Compare the two current elements and append the smaller, then append the remaining suffix. The output is always the sorted merge of consumed prefixes. Time O(n+m), auxiliary state O(1) excluding O(n+m) output. Compare the two current elements and append the smaller, then append the remaining suffix. The output is always the sorted merge of consumed prefixes. The main failure to prevent is: The Merge two sorted lists implementation answers \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\' without proving two pointers. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected. Verify two pointers with a focused assertion, state query, log, metric, or reproducible operational check for Merge two sorted lists.',
    'common_mistake' => 'The Merge two sorted lists implementation answers \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\' without proving two pointers. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Merge two sorted lists implementation answers \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\' without proving two pointers. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'merge',
      1 => 'two',
      2 => 'sorted',
      3 => 'lists',
      4 => 'pointer',
      5 => 'invariant',
      6 => 'prefix',
      7 => 'remain',
      8 => 'suffix',
      9 => 'o(n+m)',
      10 => 'o(n + m)',
    ),
    'brief' => 'Compare the two current elements and append the smaller, then append the remaining suffix. The output is always the sorted merge of consumed prefixes.',
    'definition' => 'Compare the two current elements and append the smaller, then append the remaining suffix. The output is always the sorted merge of consumed prefixes. Time O(n+m), auxiliary state O(1) excluding O(n+m) output.',
    'overview' => 
    array (
      'summary' => 'Compare the two current elements and append the smaller, then append the remaining suffix. The output is always the sorted merge of consumed prefixes.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\' can violate the Merge two sorted lists guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Merge two sorted lists, apply it to the decision \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Merge two sorted lists guarantees for \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'two pointers',
        'explanation' => 'For Merge two sorted lists, explain two pointers with concrete evidence such as pointer and connect that evidence to the decision \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'sorted prefix invariant',
        'explanation' => 'For Merge two sorted lists, explain sorted prefix invariant with concrete evidence such as invariant, prefix and connect that evidence to the decision \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'remaining suffix',
        'explanation' => 'For Merge two sorted lists, explain remaining suffix with concrete evidence such as remain, suffix and connect that evidence to the decision \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'complexity',
        'explanation' => 'For Merge two sorted lists, explain complexity with concrete evidence such as o(n+m), o(n + m) and connect that evidence to the decision \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\', locate the first state or assumption that can violate the Merge two sorted lists guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Time O(n+m), auxiliary state O(1) excluding O(n+m) output.',
          1 => 'Treat Merge two sorted lists as a contract at the boundary raised by this question: Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Merge two sorted lists from the scenario input through the decision point to the result for \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'two pointers: For Merge two sorted lists, explain two pointers with concrete evidence such as pointer and connect that evidence to the decision \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\'.',
          1 => 'sorted prefix invariant: For Merge two sorted lists, explain sorted prefix invariant with concrete evidence such as invariant, prefix and connect that evidence to the decision \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\'.',
          2 => 'remaining suffix: For Merge two sorted lists, explain remaining suffix with concrete evidence such as remain, suffix and connect that evidence to the decision \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\'.',
          3 => 'complexity: For Merge two sorted lists, explain complexity with concrete evidence such as o(n+m), o(n + m) and connect that evidence to the decision \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\'.',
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
          0 => 'The team is implementing Merge two sorted lists and must resolve this concrete requirement: Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant. Acceptance evidence covers two pointers, sorted prefix invariant, remaining suffix, complexity, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Merge two sorted lists decision answers \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\'.',
          1 => 'Decision: apply the Merge two sorted lists rule at the component that owns the invariant.',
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
          0 => 'The Merge two sorted lists implementation answers \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\' without proving two pointers. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Merge two sorted lists design for \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Merge two sorted lists for \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify two pointers with a focused assertion, state query, log, metric, or reproducible operational check for Merge two sorted lists.',
          1 => 'Verify sorted prefix invariant with a focused assertion, state query, log, metric, or reproducible operational check for Merge two sorted lists.',
          2 => 'Verify remaining suffix with a focused assertion, state query, log, metric, or reproducible operational check for Merge two sorted lists.',
          3 => 'Verify complexity with a focused assertion, state query, log, metric, or reproducible operational check for Merge two sorted lists.',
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
        'title' => 'two pointers',
        'description' => 'For Merge two sorted lists, explain two pointers with concrete evidence such as pointer and connect that evidence to the decision \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\'.',
      ),
      1 => 
      array (
        'title' => 'sorted prefix invariant',
        'description' => 'For Merge two sorted lists, explain sorted prefix invariant with concrete evidence such as invariant, prefix and connect that evidence to the decision \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\'.',
      ),
      2 => 
      array (
        'title' => 'remaining suffix',
        'description' => 'For Merge two sorted lists, explain remaining suffix with concrete evidence such as remain, suffix and connect that evidence to the decision \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\'.',
      ),
      3 => 
      array (
        'title' => 'complexity',
        'description' => 'For Merge two sorted lists, explain complexity with concrete evidence such as o(n+m), o(n + m) and connect that evidence to the decision \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Merge two sorted lists decision',
      'scenario' => 'The team is implementing Merge two sorted lists and must resolve this concrete requirement: Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant. Acceptance evidence covers two pointers, sorted prefix invariant, remaining suffix, complexity, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.',
      'decision' => 'Compare the two current elements and append the smaller, then append the remaining suffix. The output is always the sorted merge of consumed prefixes.',
      'outcome' => 'An observable result that satisfies the Merge two sorted lists guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Merge two sorted lists design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'code',
        'language' => 'php',
        'label' => 'Merge two sorted lists worked artifact',
        'purpose' => 'Inspect how the Merge two sorted lists decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Merge two sorted lists decision must protect.',
        ),
        'content' => 'function mergeSorted(array $a, array $b): array {
    // Sorted dense integer lists.
}',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Merge two sorted lists.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Merge two sorted lists guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Merge two sorted lists implementation answers \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\' without proving two pointers. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Merge two sorted lists result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Merge two sorted lists and must resolve this concrete requirement: Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant. Acceptance evidence covers two pointers, sorted prefix invariant, remaining suffix, complexity, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Merge two sorted lists implementation answers \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\' without proving two pointers. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify two pointers with a focused assertion, state query, log, metric, or reproducible operational check for Merge two sorted lists.',
        1 => 'Verify sorted prefix invariant with a focused assertion, state query, log, metric, or reproducible operational check for Merge two sorted lists.',
        2 => 'Verify remaining suffix with a focused assertion, state query, log, metric, or reproducible operational check for Merge two sorted lists.',
        3 => 'Verify complexity with a focused assertion, state query, log, metric, or reproducible operational check for Merge two sorted lists.',
      ),
      'verification' => 
      array (
        0 => 'Verify two pointers with a focused assertion, state query, log, metric, or reproducible operational check for Merge two sorted lists.',
        1 => 'Verify sorted prefix invariant with a focused assertion, state query, log, metric, or reproducible operational check for Merge two sorted lists.',
        2 => 'Verify remaining suffix with a focused assertion, state query, log, metric, or reproducible operational check for Merge two sorted lists.',
        3 => 'Verify complexity with a focused assertion, state query, log, metric, or reproducible operational check for Merge two sorted lists.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Merge two sorted lists provide when answering \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\'?',
        'answer' => 'Compare the two current elements and append the smaller, then append the remaining suffix. The output is always the sorted merge of consumed prefixes. Time O(n+m), auxiliary state O(1) excluding O(n+m) output.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Merge two sorted lists decisions and evidence must be traced for \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\'?',
        'answer' => 'two pointers: For Merge two sorted lists, explain two pointers with concrete evidence such as pointer and connect that evidence to the decision \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\'. sorted prefix invariant: For Merge two sorted lists, explain sorted prefix invariant with concrete evidence such as invariant, prefix and connect that evidence to the decision \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\'. remaining suffix: For Merge two sorted lists, explain remaining suffix with concrete evidence such as remain, suffix and connect that evidence to the decision \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\'. complexity: For Merge two sorted lists, explain complexity with concrete evidence such as o(n+m), o(n + m) and connect that evidence to the decision \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Merge two sorted lists to resolve \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\'?',
        'answer' => 'The team is implementing Merge two sorted lists and must resolve this concrete requirement: Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant. Acceptance evidence covers two pointers, sorted prefix invariant, remaining suffix, complexity, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Merge two sorted lists while answering \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\', and which evidence confirms recovery?',
        'answer' => 'The Merge two sorted lists implementation answers \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\' without proving two pointers. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Merge two sorted lists',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Merge two sorted lists guarantee with the simplest alternative that could answer \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Merge two sorted lists, trade off two pointers against implementation complexity and the cost of proving its evidence in production for \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\'.',
          1 => 'For Merge two sorted lists, trade off sorted prefix invariant against implementation complexity and the cost of proving its evidence in production for \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\'.',
          2 => 'For Merge two sorted lists, trade off remaining suffix against implementation complexity and the cost of proving its evidence in production for \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\'.',
          3 => 'For Merge two sorted lists, trade off complexity against implementation complexity and the cost of proving its evidence in production for \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\'.',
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
        'term' => 'two pointers',
        'definition' => 'For Merge two sorted lists, explain two pointers with concrete evidence such as pointer and connect that evidence to the decision \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\'. Evidence vocabulary: pointer.',
      ),
      1 => 
      array (
        'term' => 'sorted prefix invariant',
        'definition' => 'For Merge two sorted lists, explain sorted prefix invariant with concrete evidence such as invariant, prefix and connect that evidence to the decision \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\'. Evidence vocabulary: invariant, prefix.',
      ),
      2 => 
      array (
        'term' => 'remaining suffix',
        'definition' => 'For Merge two sorted lists, explain remaining suffix with concrete evidence such as remain, suffix and connect that evidence to the decision \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\'. Evidence vocabulary: remain, suffix.',
      ),
      3 => 
      array (
        'term' => 'complexity',
        'definition' => 'For Merge two sorted lists, explain complexity with concrete evidence such as o(n+m), o(n + m) and connect that evidence to the decision \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\'. Evidence vocabulary: o(n+m), o(n + m).',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Merge two sorted lists provide when answering \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\'?',
        'answer' => 'Compare the two current elements and append the smaller, then append the remaining suffix. The output is always the sorted merge of consumed prefixes. Time O(n+m), auxiliary state O(1) excluding O(n+m) output.',
      ),
      1 => 
      array (
        'question' => 'Which Merge two sorted lists decisions and evidence must be traced for \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\'?',
        'answer' => 'two pointers: For Merge two sorted lists, explain two pointers with concrete evidence such as pointer and connect that evidence to the decision \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\'. sorted prefix invariant: For Merge two sorted lists, explain sorted prefix invariant with concrete evidence such as invariant, prefix and connect that evidence to the decision \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\'. remaining suffix: For Merge two sorted lists, explain remaining suffix with concrete evidence such as remain, suffix and connect that evidence to the decision \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\'. complexity: For Merge two sorted lists, explain complexity with concrete evidence such as o(n+m), o(n + m) and connect that evidence to the decision \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Merge two sorted lists to resolve \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\'?',
        'answer' => 'The team is implementing Merge two sorted lists and must resolve this concrete requirement: Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant. Acceptance evidence covers two pointers, sorted prefix invariant, remaining suffix, complexity, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Merge two sorted lists while answering \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\', and which evidence confirms recovery?',
        'answer' => 'The Merge two sorted lists implementation answers \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\' without proving two pointers. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Merge two sorted lists and must resolve this concrete requirement: Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant. Acceptance evidence covers two pointers, sorted prefix invariant, remaining suffix, complexity, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Compare the two current elements and append the smaller, then append the remaining suffix. The output is always the sorted merge of consumed prefixes.',
        'constraints' => 'The Merge two sorted lists implementation answers \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\' without proving two pointers. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Merge two sorted lists implementation answers \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\' without proving two pointers. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Merge two sorted lists guarantee no longer holds for the scenario.',
        'prevention' => 'Verify two pointers with a focused assertion, state query, log, metric, or reproducible operational check for Merge two sorted lists.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify complexity with a focused assertion, state query, log, metric, or reproducible operational check for Merge two sorted lists.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Merge two sorted lists when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Merge two sorted lists when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify two pointers with a focused assertion, state query, log, metric, or reproducible operational check for Merge two sorted lists.',
      1 => 'Verify sorted prefix invariant with a focused assertion, state query, log, metric, or reproducible operational check for Merge two sorted lists.',
      2 => 'Verify remaining suffix with a focused assertion, state query, log, metric, or reproducible operational check for Merge two sorted lists.',
      3 => 'Verify complexity with a focused assertion, state query, log, metric, or reproducible operational check for Merge two sorted lists.',
    ),
    'codeExamples' => 
    array (
      0 => 
      array (
        'language' => 'php',
        'label' => 'Merge two sorted lists example',
        'code' => 'function mergeSorted(array $a, array $b): array {
    // Sorted dense integer lists.
}',
        'walkthrough' => 'Locate the input. Trace the decision. Verify the result.',
        'expectedResult' => 'The example preserves the Merge two sorted lists guarantee.',
      ),
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'two pointers',
      'description' => 'For Merge two sorted lists, explain two pointers with concrete evidence such as pointer and connect that evidence to the decision \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\'.',
      'terms' => 
      array (
        0 => 'pointer',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'pointer',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'sorted prefix invariant',
      'description' => 'For Merge two sorted lists, explain sorted prefix invariant with concrete evidence such as invariant, prefix and connect that evidence to the decision \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\'.',
      'terms' => 
      array (
        0 => 'invariant',
        1 => 'prefix',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'invariant',
        ),
        1 => 
        array (
          0 => 'prefix',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'remaining suffix',
      'description' => 'For Merge two sorted lists, explain remaining suffix with concrete evidence such as remain, suffix and connect that evidence to the decision \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\'.',
      'terms' => 
      array (
        0 => 'remain',
        1 => 'suffix',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'remain',
        ),
        1 => 
        array (
          0 => 'suffix',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'complexity',
      'description' => 'For Merge two sorted lists, explain complexity with concrete evidence such as o(n+m), o(n + m) and connect that evidence to the decision \'Merge two sorted dense integer lists into a new sorted list, preserving duplicates. [1,3,3], [2,3,8] → [1,2,3,3,3,8] [], [2] → [2] [], [] → [] Do not call sort; explain the two-pointer invariant.\'.',
      'terms' => 
      array (
        0 => 'o(n+m)',
        1 => 'o(n + m)',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'o(n+m)',
        ),
        1 => 
        array (
          0 => 'o(n + m)',
        ),
      ),
      'weight' => 1,
    ),
  ),
  'sourceKeys' => 
  array (
    0 => 'google-sre',
    1 => 'git-book',
    2 => 'github-actions',
  ),
);
