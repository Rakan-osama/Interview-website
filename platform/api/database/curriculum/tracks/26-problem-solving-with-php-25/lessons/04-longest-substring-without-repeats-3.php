<?php

return array (
  'legacyKey' => '25-3',
  'slug' => 'longest-substring-without-repeats-3',
  'title' => 'Longest substring without repeats',
  'position' => 3,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Longest substring without repeats, apply it to the decision \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Track the last index of each byte and a left boundary. On a repeated byte, set left to max(left, lastIndex+1), then update the best window length.

The core idea
The boundary never moves backward.

Treat Longest substring without repeats as a contract at the boundary raised by this question: Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Longest substring without repeats from the scenario input through the decision point to the result for \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Longest substring without repeats and must resolve this concrete requirement: Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings. Acceptance evidence covers sliding window, last index map, monotonic left, complexity, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Longest substring without repeats decision answers \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Longest substring without repeats implementation answers \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\' without proving sliding window. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected.

Correct the Longest substring without repeats design for \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Longest substring without repeats for \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Track the last index of each byte and a left boundary. On a repeated byte, set left to max(left, lastIndex+1), then update the best window length.',
    'practical_example' => 'The team is implementing Longest substring without repeats and must resolve this concrete requirement: Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings. Acceptance evidence covers sliding window, last index map, monotonic left, complexity, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings. Answer requirements: address sliding window; last index map; monotonic left; complexity. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Track the last index of each byte and a left boundary. On a repeated byte, set left to max(left, lastIndex+1), then update the best window length. The boundary never moves backward. Track the last index of each byte and a left boundary. On a repeated byte, set left to max(left, lastIndex+1), then update the best window length. The main failure to prevent is: The Longest substring without repeats implementation answers \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\' without proving sliding window. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected. Verify sliding window with a focused assertion, state query, log, metric, or reproducible operational check for Longest substring without repeats.',
    'code' => 'function longestUnique(string $s): int {
    // ASCII bytes.
}',
    'reference_solution' => 'Track the last index of each byte and a left boundary. On a repeated byte, set left to max(left, lastIndex+1), then update the best window length. The boundary never moves backward. Track the last index of each byte and a left boundary. On a repeated byte, set left to max(left, lastIndex+1), then update the best window length. The main failure to prevent is: The Longest substring without repeats implementation answers \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\' without proving sliding window. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected. Verify sliding window with a focused assertion, state query, log, metric, or reproducible operational check for Longest substring without repeats.',
    'common_mistake' => 'The Longest substring without repeats implementation answers \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\' without proving sliding window. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Longest substring without repeats implementation answers \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\' without proving sliding window. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'longest',
      1 => 'substring',
      2 => 'without',
      3 => 'repeats',
      4 => 'window',
      5 => 'last',
      6 => 'map',
      7 => 'max',
      8 => 'never',
      9 => 'o(n)',
    ),
    'brief' => 'Track the last index of each byte and a left boundary. On a repeated byte, set left to max(left, lastIndex+1), then update the best window length.',
    'definition' => 'Track the last index of each byte and a left boundary. On a repeated byte, set left to max(left, lastIndex+1), then update the best window length. The boundary never moves backward.',
    'overview' => 
    array (
      'summary' => 'Track the last index of each byte and a left boundary. On a repeated byte, set left to max(left, lastIndex+1), then update the best window length.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\' can violate the Longest substring without repeats guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Longest substring without repeats, apply it to the decision \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Longest substring without repeats guarantees for \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'sliding window',
        'explanation' => 'For Longest substring without repeats, explain sliding window with concrete evidence such as window and connect that evidence to the decision \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'last index map',
        'explanation' => 'For Longest substring without repeats, explain last index map with concrete evidence such as last, map and connect that evidence to the decision \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'monotonic left',
        'explanation' => 'For Longest substring without repeats, explain monotonic left with concrete evidence such as max, never and connect that evidence to the decision \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'complexity',
        'explanation' => 'For Longest substring without repeats, explain complexity with concrete evidence such as o(n) and connect that evidence to the decision \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\', locate the first state or assumption that can violate the Longest substring without repeats guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'The boundary never moves backward.',
          1 => 'Treat Longest substring without repeats as a contract at the boundary raised by this question: Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Longest substring without repeats from the scenario input through the decision point to the result for \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'sliding window: For Longest substring without repeats, explain sliding window with concrete evidence such as window and connect that evidence to the decision \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\'.',
          1 => 'last index map: For Longest substring without repeats, explain last index map with concrete evidence such as last, map and connect that evidence to the decision \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\'.',
          2 => 'monotonic left: For Longest substring without repeats, explain monotonic left with concrete evidence such as max, never and connect that evidence to the decision \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\'.',
          3 => 'complexity: For Longest substring without repeats, explain complexity with concrete evidence such as o(n) and connect that evidence to the decision \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\'.',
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
          0 => 'The team is implementing Longest substring without repeats and must resolve this concrete requirement: Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings. Acceptance evidence covers sliding window, last index map, monotonic left, complexity, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Longest substring without repeats decision answers \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\'.',
          1 => 'Decision: apply the Longest substring without repeats rule at the component that owns the invariant.',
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
          0 => 'The Longest substring without repeats implementation answers \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\' without proving sliding window. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Longest substring without repeats design for \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Longest substring without repeats for \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify sliding window with a focused assertion, state query, log, metric, or reproducible operational check for Longest substring without repeats.',
          1 => 'Verify last index map with a focused assertion, state query, log, metric, or reproducible operational check for Longest substring without repeats.',
          2 => 'Verify monotonic left with a focused assertion, state query, log, metric, or reproducible operational check for Longest substring without repeats.',
          3 => 'Verify complexity with a focused assertion, state query, log, metric, or reproducible operational check for Longest substring without repeats.',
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
        'title' => 'sliding window',
        'description' => 'For Longest substring without repeats, explain sliding window with concrete evidence such as window and connect that evidence to the decision \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\'.',
      ),
      1 => 
      array (
        'title' => 'last index map',
        'description' => 'For Longest substring without repeats, explain last index map with concrete evidence such as last, map and connect that evidence to the decision \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\'.',
      ),
      2 => 
      array (
        'title' => 'monotonic left',
        'description' => 'For Longest substring without repeats, explain monotonic left with concrete evidence such as max, never and connect that evidence to the decision \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\'.',
      ),
      3 => 
      array (
        'title' => 'complexity',
        'description' => 'For Longest substring without repeats, explain complexity with concrete evidence such as o(n) and connect that evidence to the decision \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Longest substring without repeats decision',
      'scenario' => 'The team is implementing Longest substring without repeats and must resolve this concrete requirement: Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings. Acceptance evidence covers sliding window, last index map, monotonic left, complexity, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.',
      'decision' => 'Track the last index of each byte and a left boundary. On a repeated byte, set left to max(left, lastIndex+1), then update the best window length.',
      'outcome' => 'An observable result that satisfies the Longest substring without repeats guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Longest substring without repeats design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'code',
        'language' => 'php',
        'label' => 'Longest substring without repeats worked artifact',
        'purpose' => 'Inspect how the Longest substring without repeats decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Longest substring without repeats decision must protect.',
        ),
        'content' => 'function longestUnique(string $s): int {
    // ASCII bytes.
}',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Longest substring without repeats.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Longest substring without repeats guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Longest substring without repeats implementation answers \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\' without proving sliding window. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Longest substring without repeats result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Longest substring without repeats and must resolve this concrete requirement: Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings. Acceptance evidence covers sliding window, last index map, monotonic left, complexity, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Longest substring without repeats implementation answers \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\' without proving sliding window. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify sliding window with a focused assertion, state query, log, metric, or reproducible operational check for Longest substring without repeats.',
        1 => 'Verify last index map with a focused assertion, state query, log, metric, or reproducible operational check for Longest substring without repeats.',
        2 => 'Verify monotonic left with a focused assertion, state query, log, metric, or reproducible operational check for Longest substring without repeats.',
        3 => 'Verify complexity with a focused assertion, state query, log, metric, or reproducible operational check for Longest substring without repeats.',
      ),
      'verification' => 
      array (
        0 => 'Verify sliding window with a focused assertion, state query, log, metric, or reproducible operational check for Longest substring without repeats.',
        1 => 'Verify last index map with a focused assertion, state query, log, metric, or reproducible operational check for Longest substring without repeats.',
        2 => 'Verify monotonic left with a focused assertion, state query, log, metric, or reproducible operational check for Longest substring without repeats.',
        3 => 'Verify complexity with a focused assertion, state query, log, metric, or reproducible operational check for Longest substring without repeats.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Longest substring without repeats provide when answering \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\'?',
        'answer' => 'Track the last index of each byte and a left boundary. On a repeated byte, set left to max(left, lastIndex+1), then update the best window length. The boundary never moves backward.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Longest substring without repeats decisions and evidence must be traced for \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\'?',
        'answer' => 'sliding window: For Longest substring without repeats, explain sliding window with concrete evidence such as window and connect that evidence to the decision \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\'. last index map: For Longest substring without repeats, explain last index map with concrete evidence such as last, map and connect that evidence to the decision \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\'. monotonic left: For Longest substring without repeats, explain monotonic left with concrete evidence such as max, never and connect that evidence to the decision \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\'. complexity: For Longest substring without repeats, explain complexity with concrete evidence such as o(n) and connect that evidence to the decision \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Longest substring without repeats to resolve \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\'?',
        'answer' => 'The team is implementing Longest substring without repeats and must resolve this concrete requirement: Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings. Acceptance evidence covers sliding window, last index map, monotonic left, complexity, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Longest substring without repeats while answering \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\', and which evidence confirms recovery?',
        'answer' => 'The Longest substring without repeats implementation answers \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\' without proving sliding window. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Longest substring without repeats',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Longest substring without repeats guarantee with the simplest alternative that could answer \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Longest substring without repeats, trade off sliding window against implementation complexity and the cost of proving its evidence in production for \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\'.',
          1 => 'For Longest substring without repeats, trade off last index map against implementation complexity and the cost of proving its evidence in production for \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\'.',
          2 => 'For Longest substring without repeats, trade off monotonic left against implementation complexity and the cost of proving its evidence in production for \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\'.',
          3 => 'For Longest substring without repeats, trade off complexity against implementation complexity and the cost of proving its evidence in production for \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\'.',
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
        'term' => 'sliding window',
        'definition' => 'For Longest substring without repeats, explain sliding window with concrete evidence such as window and connect that evidence to the decision \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\'. Evidence vocabulary: window.',
      ),
      1 => 
      array (
        'term' => 'last index map',
        'definition' => 'For Longest substring without repeats, explain last index map with concrete evidence such as last, map and connect that evidence to the decision \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\'. Evidence vocabulary: last, map.',
      ),
      2 => 
      array (
        'term' => 'monotonic left',
        'definition' => 'For Longest substring without repeats, explain monotonic left with concrete evidence such as max, never and connect that evidence to the decision \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\'. Evidence vocabulary: max, never.',
      ),
      3 => 
      array (
        'term' => 'complexity',
        'definition' => 'For Longest substring without repeats, explain complexity with concrete evidence such as o(n) and connect that evidence to the decision \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\'. Evidence vocabulary: o(n).',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Longest substring without repeats provide when answering \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\'?',
        'answer' => 'Track the last index of each byte and a left boundary. On a repeated byte, set left to max(left, lastIndex+1), then update the best window length. The boundary never moves backward.',
      ),
      1 => 
      array (
        'question' => 'Which Longest substring without repeats decisions and evidence must be traced for \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\'?',
        'answer' => 'sliding window: For Longest substring without repeats, explain sliding window with concrete evidence such as window and connect that evidence to the decision \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\'. last index map: For Longest substring without repeats, explain last index map with concrete evidence such as last, map and connect that evidence to the decision \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\'. monotonic left: For Longest substring without repeats, explain monotonic left with concrete evidence such as max, never and connect that evidence to the decision \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\'. complexity: For Longest substring without repeats, explain complexity with concrete evidence such as o(n) and connect that evidence to the decision \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Longest substring without repeats to resolve \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\'?',
        'answer' => 'The team is implementing Longest substring without repeats and must resolve this concrete requirement: Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings. Acceptance evidence covers sliding window, last index map, monotonic left, complexity, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Longest substring without repeats while answering \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\', and which evidence confirms recovery?',
        'answer' => 'The Longest substring without repeats implementation answers \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\' without proving sliding window. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Longest substring without repeats and must resolve this concrete requirement: Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings. Acceptance evidence covers sliding window, last index map, monotonic left, complexity, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Track the last index of each byte and a left boundary. On a repeated byte, set left to max(left, lastIndex+1), then update the best window length.',
        'constraints' => 'The Longest substring without repeats implementation answers \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\' without proving sliding window. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Longest substring without repeats implementation answers \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\' without proving sliding window. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Longest substring without repeats guarantee no longer holds for the scenario.',
        'prevention' => 'Verify sliding window with a focused assertion, state query, log, metric, or reproducible operational check for Longest substring without repeats.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify complexity with a focused assertion, state query, log, metric, or reproducible operational check for Longest substring without repeats.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Longest substring without repeats when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Longest substring without repeats when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify sliding window with a focused assertion, state query, log, metric, or reproducible operational check for Longest substring without repeats.',
      1 => 'Verify last index map with a focused assertion, state query, log, metric, or reproducible operational check for Longest substring without repeats.',
      2 => 'Verify monotonic left with a focused assertion, state query, log, metric, or reproducible operational check for Longest substring without repeats.',
      3 => 'Verify complexity with a focused assertion, state query, log, metric, or reproducible operational check for Longest substring without repeats.',
    ),
    'codeExamples' => 
    array (
      0 => 
      array (
        'language' => 'php',
        'label' => 'Longest substring without repeats example',
        'code' => 'function longestUnique(string $s): int {
    // ASCII bytes.
}',
        'walkthrough' => 'Locate the input. Trace the decision. Verify the result.',
        'expectedResult' => 'The example preserves the Longest substring without repeats guarantee.',
      ),
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'sliding window',
      'description' => 'For Longest substring without repeats, explain sliding window with concrete evidence such as window and connect that evidence to the decision \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\'.',
      'terms' => 
      array (
        0 => 'window',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'window',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'last index map',
      'description' => 'For Longest substring without repeats, explain last index map with concrete evidence such as last, map and connect that evidence to the decision \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\'.',
      'terms' => 
      array (
        0 => 'last',
        1 => 'map',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'last',
        ),
        1 => 
        array (
          0 => 'map',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'monotonic left',
      'description' => 'For Longest substring without repeats, explain monotonic left with concrete evidence such as max, never and connect that evidence to the decision \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\'.',
      'terms' => 
      array (
        0 => 'max',
        1 => 'never',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'max',
        ),
        1 => 
        array (
          0 => 'never',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'complexity',
      'description' => 'For Longest substring without repeats, explain complexity with concrete evidence such as o(n) and connect that evidence to the decision \'Return the maximum length of a substring without repeated ASCII bytes. "abcabcbb" → 3 "bbbbb" → 1 "abba" → 2 "" → 0 Do not enumerate all substrings.\'.',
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
  ),
  'sourceKeys' => 
  array (
    0 => 'php-manual',
    1 => 'postgresql-docs',
    2 => 'google-sre',
  ),
);
