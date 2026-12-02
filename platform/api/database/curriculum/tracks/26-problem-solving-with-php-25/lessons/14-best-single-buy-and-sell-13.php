<?php

return array (
  'legacyKey' => '25-13',
  'slug' => 'best-single-buy-and-sell-13',
  'title' => 'Best single buy and sell',
  'position' => 13,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Best single buy and sell, apply it to the decision \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Track the minimum earlier price and the best nonnegative difference. Evaluate selling at the current price before updating the minimum, preserving buy-before-sell semantics.

The core idea
Time O(n), space O(1).

Treat Best single buy and sell as a contract at the boundary raised by this question: For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Best single buy and sell from the scenario input through the decision point to the result for \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Best single buy and sell and must resolve this concrete requirement: For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic. Acceptance evidence covers minimum prior, buy before sell, nonnegative result, complexity, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Best single buy and sell decision answers \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Best single buy and sell implementation answers \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\' without proving minimum prior. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected.

Correct the Best single buy and sell design for \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Best single buy and sell for \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Track the minimum earlier price and the best nonnegative difference. Evaluate selling at the current price before updating the minimum, preserving buy-before-sell semantics.',
    'practical_example' => 'The team is implementing Best single buy and sell and must resolve this concrete requirement: For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic. Acceptance evidence covers minimum prior, buy before sell, nonnegative result, complexity, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic. Answer requirements: address minimum prior; buy before sell; nonnegative result; complexity. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Track the minimum earlier price and the best nonnegative difference. Evaluate selling at the current price before updating the minimum, preserving buy-before-sell semantics. Time O(n), space O(1). Track the minimum earlier price and the best nonnegative difference. Evaluate selling at the current price before updating the minimum, preserving buy-before-sell semantics. The main failure to prevent is: The Best single buy and sell implementation answers \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\' without proving minimum prior. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected. Verify minimum prior with a focused assertion, state query, log, metric, or reproducible operational check for Best single buy and sell.',
    'code' => 'function maxProfit(array $prices): int {
    // One buy, then one later sell.
}',
    'reference_solution' => 'Track the minimum earlier price and the best nonnegative difference. Evaluate selling at the current price before updating the minimum, preserving buy-before-sell semantics. Time O(n), space O(1). Track the minimum earlier price and the best nonnegative difference. Evaluate selling at the current price before updating the minimum, preserving buy-before-sell semantics. The main failure to prevent is: The Best single buy and sell implementation answers \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\' without proving minimum prior. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected. Verify minimum prior with a focused assertion, state query, log, metric, or reproducible operational check for Best single buy and sell.',
    'common_mistake' => 'The Best single buy and sell implementation answers \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\' without proving minimum prior. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Best single buy and sell implementation answers \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\' without proving minimum prior. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'best',
      1 => 'single',
      2 => 'buy',
      3 => 'and',
      4 => 'sell',
      5 => 'minimum',
      6 => 'min',
      7 => 'before',
      8 => 'earlier',
      9 => 'zero',
      10 => 'nonnegative',
      11 => 'o(n)',
      12 => 'o(1)',
    ),
    'brief' => 'Track the minimum earlier price and the best nonnegative difference. Evaluate selling at the current price before updating the minimum, preserving buy-before-sell semantics.',
    'definition' => 'Track the minimum earlier price and the best nonnegative difference. Evaluate selling at the current price before updating the minimum, preserving buy-before-sell semantics. Time O(n), space O(1).',
    'overview' => 
    array (
      'summary' => 'Track the minimum earlier price and the best nonnegative difference. Evaluate selling at the current price before updating the minimum, preserving buy-before-sell semantics.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\' can violate the Best single buy and sell guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Best single buy and sell, apply it to the decision \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Best single buy and sell guarantees for \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'minimum prior',
        'explanation' => 'For Best single buy and sell, explain minimum prior with concrete evidence such as minimum, min and connect that evidence to the decision \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'buy before sell',
        'explanation' => 'For Best single buy and sell, explain buy before sell with concrete evidence such as before, earlier and connect that evidence to the decision \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'nonnegative result',
        'explanation' => 'For Best single buy and sell, explain nonnegative result with concrete evidence such as zero, nonnegative and connect that evidence to the decision \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'complexity',
        'explanation' => 'For Best single buy and sell, explain complexity with concrete evidence such as o(n), o(1) and connect that evidence to the decision \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\', locate the first state or assumption that can violate the Best single buy and sell guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Time O(n), space O(1).',
          1 => 'Treat Best single buy and sell as a contract at the boundary raised by this question: For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Best single buy and sell from the scenario input through the decision point to the result for \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'minimum prior: For Best single buy and sell, explain minimum prior with concrete evidence such as minimum, min and connect that evidence to the decision \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\'.',
          1 => 'buy before sell: For Best single buy and sell, explain buy before sell with concrete evidence such as before, earlier and connect that evidence to the decision \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\'.',
          2 => 'nonnegative result: For Best single buy and sell, explain nonnegative result with concrete evidence such as zero, nonnegative and connect that evidence to the decision \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\'.',
          3 => 'complexity: For Best single buy and sell, explain complexity with concrete evidence such as o(n), o(1) and connect that evidence to the decision \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\'.',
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
          0 => 'The team is implementing Best single buy and sell and must resolve this concrete requirement: For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic. Acceptance evidence covers minimum prior, buy before sell, nonnegative result, complexity, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Best single buy and sell decision answers \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\'.',
          1 => 'Decision: apply the Best single buy and sell rule at the component that owns the invariant.',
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
          0 => 'The Best single buy and sell implementation answers \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\' without proving minimum prior. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Best single buy and sell design for \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Best single buy and sell for \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify minimum prior with a focused assertion, state query, log, metric, or reproducible operational check for Best single buy and sell.',
          1 => 'Verify buy before sell with a focused assertion, state query, log, metric, or reproducible operational check for Best single buy and sell.',
          2 => 'Verify nonnegative result with a focused assertion, state query, log, metric, or reproducible operational check for Best single buy and sell.',
          3 => 'Verify complexity with a focused assertion, state query, log, metric, or reproducible operational check for Best single buy and sell.',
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
        'title' => 'minimum prior',
        'description' => 'For Best single buy and sell, explain minimum prior with concrete evidence such as minimum, min and connect that evidence to the decision \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\'.',
      ),
      1 => 
      array (
        'title' => 'buy before sell',
        'description' => 'For Best single buy and sell, explain buy before sell with concrete evidence such as before, earlier and connect that evidence to the decision \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\'.',
      ),
      2 => 
      array (
        'title' => 'nonnegative result',
        'description' => 'For Best single buy and sell, explain nonnegative result with concrete evidence such as zero, nonnegative and connect that evidence to the decision \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\'.',
      ),
      3 => 
      array (
        'title' => 'complexity',
        'description' => 'For Best single buy and sell, explain complexity with concrete evidence such as o(n), o(1) and connect that evidence to the decision \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Best single buy and sell decision',
      'scenario' => 'The team is implementing Best single buy and sell and must resolve this concrete requirement: For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic. Acceptance evidence covers minimum prior, buy before sell, nonnegative result, complexity, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.',
      'decision' => 'Track the minimum earlier price and the best nonnegative difference. Evaluate selling at the current price before updating the minimum, preserving buy-before-sell semantics.',
      'outcome' => 'An observable result that satisfies the Best single buy and sell guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Best single buy and sell design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'code',
        'language' => 'php',
        'label' => 'Best single buy and sell worked artifact',
        'purpose' => 'Inspect how the Best single buy and sell decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Best single buy and sell decision must protect.',
        ),
        'content' => 'function maxProfit(array $prices): int {
    // One buy, then one later sell.
}',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Best single buy and sell.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Best single buy and sell guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Best single buy and sell implementation answers \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\' without proving minimum prior. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Best single buy and sell result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Best single buy and sell and must resolve this concrete requirement: For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic. Acceptance evidence covers minimum prior, buy before sell, nonnegative result, complexity, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Best single buy and sell implementation answers \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\' without proving minimum prior. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify minimum prior with a focused assertion, state query, log, metric, or reproducible operational check for Best single buy and sell.',
        1 => 'Verify buy before sell with a focused assertion, state query, log, metric, or reproducible operational check for Best single buy and sell.',
        2 => 'Verify nonnegative result with a focused assertion, state query, log, metric, or reproducible operational check for Best single buy and sell.',
        3 => 'Verify complexity with a focused assertion, state query, log, metric, or reproducible operational check for Best single buy and sell.',
      ),
      'verification' => 
      array (
        0 => 'Verify minimum prior with a focused assertion, state query, log, metric, or reproducible operational check for Best single buy and sell.',
        1 => 'Verify buy before sell with a focused assertion, state query, log, metric, or reproducible operational check for Best single buy and sell.',
        2 => 'Verify nonnegative result with a focused assertion, state query, log, metric, or reproducible operational check for Best single buy and sell.',
        3 => 'Verify complexity with a focused assertion, state query, log, metric, or reproducible operational check for Best single buy and sell.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Best single buy and sell provide when answering \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\'?',
        'answer' => 'Track the minimum earlier price and the best nonnegative difference. Evaluate selling at the current price before updating the minimum, preserving buy-before-sell semantics. Time O(n), space O(1).',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Best single buy and sell decisions and evidence must be traced for \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\'?',
        'answer' => 'minimum prior: For Best single buy and sell, explain minimum prior with concrete evidence such as minimum, min and connect that evidence to the decision \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\'. buy before sell: For Best single buy and sell, explain buy before sell with concrete evidence such as before, earlier and connect that evidence to the decision \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\'. nonnegative result: For Best single buy and sell, explain nonnegative result with concrete evidence such as zero, nonnegative and connect that evidence to the decision \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\'. complexity: For Best single buy and sell, explain complexity with concrete evidence such as o(n), o(1) and connect that evidence to the decision \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Best single buy and sell to resolve \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\'?',
        'answer' => 'The team is implementing Best single buy and sell and must resolve this concrete requirement: For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic. Acceptance evidence covers minimum prior, buy before sell, nonnegative result, complexity, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Best single buy and sell while answering \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\', and which evidence confirms recovery?',
        'answer' => 'The Best single buy and sell implementation answers \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\' without proving minimum prior. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Best single buy and sell',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Best single buy and sell guarantee with the simplest alternative that could answer \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Best single buy and sell, trade off minimum prior against implementation complexity and the cost of proving its evidence in production for \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\'.',
          1 => 'For Best single buy and sell, trade off buy before sell against implementation complexity and the cost of proving its evidence in production for \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\'.',
          2 => 'For Best single buy and sell, trade off nonnegative result against implementation complexity and the cost of proving its evidence in production for \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\'.',
          3 => 'For Best single buy and sell, trade off complexity against implementation complexity and the cost of proving its evidence in production for \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\'.',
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
        'term' => 'minimum prior',
        'definition' => 'For Best single buy and sell, explain minimum prior with concrete evidence such as minimum, min and connect that evidence to the decision \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\'. Evidence vocabulary: minimum, min.',
      ),
      1 => 
      array (
        'term' => 'buy before sell',
        'definition' => 'For Best single buy and sell, explain buy before sell with concrete evidence such as before, earlier and connect that evidence to the decision \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\'. Evidence vocabulary: before, earlier.',
      ),
      2 => 
      array (
        'term' => 'nonnegative result',
        'definition' => 'For Best single buy and sell, explain nonnegative result with concrete evidence such as zero, nonnegative and connect that evidence to the decision \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\'. Evidence vocabulary: zero, nonnegative.',
      ),
      3 => 
      array (
        'term' => 'complexity',
        'definition' => 'For Best single buy and sell, explain complexity with concrete evidence such as o(n), o(1) and connect that evidence to the decision \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\'. Evidence vocabulary: o(n), o(1).',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Best single buy and sell provide when answering \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\'?',
        'answer' => 'Track the minimum earlier price and the best nonnegative difference. Evaluate selling at the current price before updating the minimum, preserving buy-before-sell semantics. Time O(n), space O(1).',
      ),
      1 => 
      array (
        'question' => 'Which Best single buy and sell decisions and evidence must be traced for \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\'?',
        'answer' => 'minimum prior: For Best single buy and sell, explain minimum prior with concrete evidence such as minimum, min and connect that evidence to the decision \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\'. buy before sell: For Best single buy and sell, explain buy before sell with concrete evidence such as before, earlier and connect that evidence to the decision \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\'. nonnegative result: For Best single buy and sell, explain nonnegative result with concrete evidence such as zero, nonnegative and connect that evidence to the decision \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\'. complexity: For Best single buy and sell, explain complexity with concrete evidence such as o(n), o(1) and connect that evidence to the decision \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Best single buy and sell to resolve \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\'?',
        'answer' => 'The team is implementing Best single buy and sell and must resolve this concrete requirement: For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic. Acceptance evidence covers minimum prior, buy before sell, nonnegative result, complexity, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Best single buy and sell while answering \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\', and which evidence confirms recovery?',
        'answer' => 'The Best single buy and sell implementation answers \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\' without proving minimum prior. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Best single buy and sell and must resolve this concrete requirement: For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic. Acceptance evidence covers minimum prior, buy before sell, nonnegative result, complexity, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Track the minimum earlier price and the best nonnegative difference. Evaluate selling at the current price before updating the minimum, preserving buy-before-sell semantics.',
        'constraints' => 'The Best single buy and sell implementation answers \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\' without proving minimum prior. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Best single buy and sell implementation answers \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\' without proving minimum prior. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Best single buy and sell guarantee no longer holds for the scenario.',
        'prevention' => 'Verify minimum prior with a focused assertion, state query, log, metric, or reproducible operational check for Best single buy and sell.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify complexity with a focused assertion, state query, log, metric, or reproducible operational check for Best single buy and sell.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Best single buy and sell when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Best single buy and sell when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify minimum prior with a focused assertion, state query, log, metric, or reproducible operational check for Best single buy and sell.',
      1 => 'Verify buy before sell with a focused assertion, state query, log, metric, or reproducible operational check for Best single buy and sell.',
      2 => 'Verify nonnegative result with a focused assertion, state query, log, metric, or reproducible operational check for Best single buy and sell.',
      3 => 'Verify complexity with a focused assertion, state query, log, metric, or reproducible operational check for Best single buy and sell.',
    ),
    'codeExamples' => 
    array (
      0 => 
      array (
        'language' => 'php',
        'label' => 'Best single buy and sell example',
        'code' => 'function maxProfit(array $prices): int {
    // One buy, then one later sell.
}',
        'walkthrough' => 'Locate the input. Trace the decision. Verify the result.',
        'expectedResult' => 'The example preserves the Best single buy and sell guarantee.',
      ),
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'minimum prior',
      'description' => 'For Best single buy and sell, explain minimum prior with concrete evidence such as minimum, min and connect that evidence to the decision \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\'.',
      'terms' => 
      array (
        0 => 'minimum',
        1 => 'min',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'minimum',
        ),
        1 => 
        array (
          0 => 'min',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'buy before sell',
      'description' => 'For Best single buy and sell, explain buy before sell with concrete evidence such as before, earlier and connect that evidence to the decision \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\'.',
      'terms' => 
      array (
        0 => 'before',
        1 => 'earlier',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'before',
        ),
        1 => 
        array (
          0 => 'earlier',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'nonnegative result',
      'description' => 'For Best single buy and sell, explain nonnegative result with concrete evidence such as zero, nonnegative and connect that evidence to the decision \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\'.',
      'terms' => 
      array (
        0 => 'zero',
        1 => 'nonnegative',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'zero',
        ),
        1 => 
        array (
          0 => 'nonnegative',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'complexity',
      'description' => 'For Best single buy and sell, explain complexity with concrete evidence such as o(n), o(1) and connect that evidence to the decision \'For a nonnegative integer price list, return the maximum profit from one buy followed by a later sell, or zero. [7,1,5,3,6,4] → 5 [7,6,4,3,1] → 0 [] → 0 Assume representable integer arithmetic.\'.',
      'terms' => 
      array (
        0 => 'o(n)',
        1 => 'o(1)',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'o(n)',
        ),
        1 => 
        array (
          0 => 'o(1)',
        ),
      ),
      'weight' => 1,
    ),
  ),
  'sourceKeys' => 
  array (
    0 => 'google-sre',
    1 => 'software-engineering-google',
    2 => 'github-actions',
  ),
);
