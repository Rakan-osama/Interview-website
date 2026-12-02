<?php

return array (
  'legacyKey' => '44-2',
  'slug' => 'refunds-returns-shipping-disputes-case-3-2',
  'title' => 'Refunds Returns Shipping Disputes · Case 3',
  'position' => 2,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Refunds Returns Shipping Disputes · Case 3, apply it to the decision \'How do you compute a partial refund for a discounted line?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Use the original order snapshot. Use allocated line discounts and taxes.

The core idea
Apply explicit shipping and fee policy.

Treat Refunds Returns Shipping Disputes · Case 3 as a contract at the boundary raised by this question: How do you compute a partial refund for a discounted line? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Refunds Returns Shipping Disputes · Case 3 from the scenario input through the decision point to the result for \'How do you compute a partial refund for a discounted line?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Refunds Returns Shipping Disputes · Case 3 and must resolve this concrete requirement: How do you compute a partial refund for a discounted line? Acceptance evidence covers Use the original order snapshot, Use allocated line discounts and taxes, Apply explicit shipping and fee policy, Preserve deterministic rounding totals, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Refunds Returns Shipping Disputes · Case 3 decision answers \'How do you compute a partial refund for a discounted line?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Refunds Returns Shipping Disputes · Case 3 implementation answers \'How do you compute a partial refund for a discounted line?\' without proving Use the original order snapshot. The result can appear correct while Preserve deterministic rounding totals remains unverified, leaving the exact failure named by the question undetected.

Correct the Refunds Returns Shipping Disputes · Case 3 design for \'How do you compute a partial refund for a discounted line?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Refunds Returns Shipping Disputes · Case 3 for \'How do you compute a partial refund for a discounted line?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Use the original order snapshot. Use allocated line discounts and taxes.',
    'practical_example' => 'The team is implementing Refunds Returns Shipping Disputes · Case 3 and must resolve this concrete requirement: How do you compute a partial refund for a discounted line? Acceptance evidence covers Use the original order snapshot, Use allocated line discounts and taxes, Apply explicit shipping and fee policy, Preserve deterministic rounding totals, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'How do you compute a partial refund for a discounted line? Answer requirements: address Use the original order snapshot; Use allocated line discounts and taxes; Apply explicit shipping and fee policy; Preserve deterministic rounding totals. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Use the original order snapshot. Use allocated line discounts and taxes. Apply explicit shipping and fee policy. Use the original order snapshot. Use allocated line discounts and taxes. The main failure to prevent is: The Refunds Returns Shipping Disputes · Case 3 implementation answers \'How do you compute a partial refund for a discounted line?\' without proving Use the original order snapshot. The result can appear correct while Preserve deterministic rounding totals remains unverified, leaving the exact failure named by the question undetected. Verify Use the original order snapshot with a focused assertion, state query, log, metric, or reproducible operational check for Refunds Returns Shipping Disputes · Case 3.',
    'code' => NULL,
    'reference_solution' => 'Use the original order snapshot. Use allocated line discounts and taxes. Apply explicit shipping and fee policy. Use the original order snapshot. Use allocated line discounts and taxes. The main failure to prevent is: The Refunds Returns Shipping Disputes · Case 3 implementation answers \'How do you compute a partial refund for a discounted line?\' without proving Use the original order snapshot. The result can appear correct while Preserve deterministic rounding totals remains unverified, leaving the exact failure named by the question undetected. Verify Use the original order snapshot with a focused assertion, state query, log, metric, or reproducible operational check for Refunds Returns Shipping Disputes · Case 3.',
    'common_mistake' => 'The Refunds Returns Shipping Disputes · Case 3 implementation answers \'How do you compute a partial refund for a discounted line?\' without proving Use the original order snapshot. The result can appear correct while Preserve deterministic rounding totals remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Refunds Returns Shipping Disputes · Case 3 implementation answers \'How do you compute a partial refund for a discounted line?\' without proving Use the original order snapshot. The result can appear correct while Preserve deterministic rounding totals remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'refunds',
      1 => 'returns',
      2 => 'shipping',
      3 => 'disputes',
      4 => 'case',
      5 => 'original',
      6 => 'snapshot',
      7 => 'discount',
      8 => 'tax',
      9 => 'allocation',
      10 => 'fee',
      11 => 'policy',
      12 => 'rounding',
      13 => 'total',
    ),
    'brief' => 'Use the original order snapshot. Use allocated line discounts and taxes.',
    'definition' => 'Use the original order snapshot. Use allocated line discounts and taxes. Apply explicit shipping and fee policy.',
    'overview' => 
    array (
      'summary' => 'Use the original order snapshot. Use allocated line discounts and taxes.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'How do you compute a partial refund for a discounted line?\' can violate the Refunds Returns Shipping Disputes · Case 3 guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Refunds Returns Shipping Disputes · Case 3, apply it to the decision \'How do you compute a partial refund for a discounted line?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Refunds Returns Shipping Disputes · Case 3 guarantees for \'How do you compute a partial refund for a discounted line?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'Use the original order snapshot',
        'explanation' => 'For Refunds Returns Shipping Disputes · Case 3, explain Use the original order snapshot with concrete evidence such as original, snapshot and connect that evidence to the decision \'How do you compute a partial refund for a discounted line?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'Use allocated line discounts and taxes',
        'explanation' => 'For Refunds Returns Shipping Disputes · Case 3, explain Use allocated line discounts and taxes with concrete evidence such as discount, tax, allocation and connect that evidence to the decision \'How do you compute a partial refund for a discounted line?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'Apply explicit shipping and fee policy',
        'explanation' => 'For Refunds Returns Shipping Disputes · Case 3, explain Apply explicit shipping and fee policy with concrete evidence such as shipping, fee, policy and connect that evidence to the decision \'How do you compute a partial refund for a discounted line?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'Preserve deterministic rounding totals',
        'explanation' => 'For Refunds Returns Shipping Disputes · Case 3, explain Preserve deterministic rounding totals with concrete evidence such as rounding, total and connect that evidence to the decision \'How do you compute a partial refund for a discounted line?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'How do you compute a partial refund for a discounted line?\', locate the first state or assumption that can violate the Refunds Returns Shipping Disputes · Case 3 guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Apply explicit shipping and fee policy.',
          1 => 'Treat Refunds Returns Shipping Disputes · Case 3 as a contract at the boundary raised by this question: How do you compute a partial refund for a discounted line? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Refunds Returns Shipping Disputes · Case 3 from the scenario input through the decision point to the result for \'How do you compute a partial refund for a discounted line?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'Use the original order snapshot: For Refunds Returns Shipping Disputes · Case 3, explain Use the original order snapshot with concrete evidence such as original, snapshot and connect that evidence to the decision \'How do you compute a partial refund for a discounted line?\'.',
          1 => 'Use allocated line discounts and taxes: For Refunds Returns Shipping Disputes · Case 3, explain Use allocated line discounts and taxes with concrete evidence such as discount, tax, allocation and connect that evidence to the decision \'How do you compute a partial refund for a discounted line?\'.',
          2 => 'Apply explicit shipping and fee policy: For Refunds Returns Shipping Disputes · Case 3, explain Apply explicit shipping and fee policy with concrete evidence such as shipping, fee, policy and connect that evidence to the decision \'How do you compute a partial refund for a discounted line?\'.',
          3 => 'Preserve deterministic rounding totals: For Refunds Returns Shipping Disputes · Case 3, explain Preserve deterministic rounding totals with concrete evidence such as rounding, total and connect that evidence to the decision \'How do you compute a partial refund for a discounted line?\'.',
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
          0 => 'The team is implementing Refunds Returns Shipping Disputes · Case 3 and must resolve this concrete requirement: How do you compute a partial refund for a discounted line? Acceptance evidence covers Use the original order snapshot, Use allocated line discounts and taxes, Apply explicit shipping and fee policy, Preserve deterministic rounding totals, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Refunds Returns Shipping Disputes · Case 3 decision answers \'How do you compute a partial refund for a discounted line?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'How do you compute a partial refund for a discounted line?\'.',
          1 => 'Decision: apply the Refunds Returns Shipping Disputes · Case 3 rule at the component that owns the invariant.',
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
          0 => 'The Refunds Returns Shipping Disputes · Case 3 implementation answers \'How do you compute a partial refund for a discounted line?\' without proving Use the original order snapshot. The result can appear correct while Preserve deterministic rounding totals remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Refunds Returns Shipping Disputes · Case 3 design for \'How do you compute a partial refund for a discounted line?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Refunds Returns Shipping Disputes · Case 3 for \'How do you compute a partial refund for a discounted line?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify Use the original order snapshot with a focused assertion, state query, log, metric, or reproducible operational check for Refunds Returns Shipping Disputes · Case 3.',
          1 => 'Verify Use allocated line discounts and taxes with a focused assertion, state query, log, metric, or reproducible operational check for Refunds Returns Shipping Disputes · Case 3.',
          2 => 'Verify Apply explicit shipping and fee policy with a focused assertion, state query, log, metric, or reproducible operational check for Refunds Returns Shipping Disputes · Case 3.',
          3 => 'Verify Preserve deterministic rounding totals with a focused assertion, state query, log, metric, or reproducible operational check for Refunds Returns Shipping Disputes · Case 3.',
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
        'title' => 'Use the original order snapshot',
        'description' => 'For Refunds Returns Shipping Disputes · Case 3, explain Use the original order snapshot with concrete evidence such as original, snapshot and connect that evidence to the decision \'How do you compute a partial refund for a discounted line?\'.',
      ),
      1 => 
      array (
        'title' => 'Use allocated line discounts and taxes',
        'description' => 'For Refunds Returns Shipping Disputes · Case 3, explain Use allocated line discounts and taxes with concrete evidence such as discount, tax, allocation and connect that evidence to the decision \'How do you compute a partial refund for a discounted line?\'.',
      ),
      2 => 
      array (
        'title' => 'Apply explicit shipping and fee policy',
        'description' => 'For Refunds Returns Shipping Disputes · Case 3, explain Apply explicit shipping and fee policy with concrete evidence such as shipping, fee, policy and connect that evidence to the decision \'How do you compute a partial refund for a discounted line?\'.',
      ),
      3 => 
      array (
        'title' => 'Preserve deterministic rounding totals',
        'description' => 'For Refunds Returns Shipping Disputes · Case 3, explain Preserve deterministic rounding totals with concrete evidence such as rounding, total and connect that evidence to the decision \'How do you compute a partial refund for a discounted line?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Refunds Returns Shipping Disputes · Case 3 decision',
      'scenario' => 'The team is implementing Refunds Returns Shipping Disputes · Case 3 and must resolve this concrete requirement: How do you compute a partial refund for a discounted line? Acceptance evidence covers Use the original order snapshot, Use allocated line discounts and taxes, Apply explicit shipping and fee policy, Preserve deterministic rounding totals, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'How do you compute a partial refund for a discounted line?',
      'decision' => 'Use the original order snapshot. Use allocated line discounts and taxes.',
      'outcome' => 'An observable result that satisfies the Refunds Returns Shipping Disputes · Case 3 guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Refunds Returns Shipping Disputes · Case 3 design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Refunds Returns Shipping Disputes · Case 3 worked artifact',
        'purpose' => 'Inspect how the Refunds Returns Shipping Disputes · Case 3 decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Refunds Returns Shipping Disputes · Case 3 decision must protect.',
        ),
        'content' => 'Decision: Refunds Returns Shipping Disputes · Case 3
Question: How do you compute a partial refund for a discounted line?
Required guarantee: Use the original order snapshot. Use allocated line discounts and taxes.
Failure to prevent: The Refunds Returns Shipping Disputes · Case 3 implementation answers \'How do you compute a partial refund for a discounted line?\' without proving Use the original order snapshot. The result can appear correct while Preserve deterministic rounding totals remains unverified, leaving the exact failure named by the question undetected.
Evidence: Use the original order snapshot; Use allocated line discounts and taxes; Apply explicit shipping and fee policy; Preserve deterministic rounding totals',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Refunds Returns Shipping Disputes · Case 3.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Refunds Returns Shipping Disputes · Case 3 guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Refunds Returns Shipping Disputes · Case 3 implementation answers \'How do you compute a partial refund for a discounted line?\' without proving Use the original order snapshot. The result can appear correct while Preserve deterministic rounding totals remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Refunds Returns Shipping Disputes · Case 3 result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Refunds Returns Shipping Disputes · Case 3 and must resolve this concrete requirement: How do you compute a partial refund for a discounted line? Acceptance evidence covers Use the original order snapshot, Use allocated line discounts and taxes, Apply explicit shipping and fee policy, Preserve deterministic rounding totals, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Refunds Returns Shipping Disputes · Case 3 implementation answers \'How do you compute a partial refund for a discounted line?\' without proving Use the original order snapshot. The result can appear correct while Preserve deterministic rounding totals remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify Use the original order snapshot with a focused assertion, state query, log, metric, or reproducible operational check for Refunds Returns Shipping Disputes · Case 3.',
        1 => 'Verify Use allocated line discounts and taxes with a focused assertion, state query, log, metric, or reproducible operational check for Refunds Returns Shipping Disputes · Case 3.',
        2 => 'Verify Apply explicit shipping and fee policy with a focused assertion, state query, log, metric, or reproducible operational check for Refunds Returns Shipping Disputes · Case 3.',
        3 => 'Verify Preserve deterministic rounding totals with a focused assertion, state query, log, metric, or reproducible operational check for Refunds Returns Shipping Disputes · Case 3.',
      ),
      'verification' => 
      array (
        0 => 'Verify Use the original order snapshot with a focused assertion, state query, log, metric, or reproducible operational check for Refunds Returns Shipping Disputes · Case 3.',
        1 => 'Verify Use allocated line discounts and taxes with a focused assertion, state query, log, metric, or reproducible operational check for Refunds Returns Shipping Disputes · Case 3.',
        2 => 'Verify Apply explicit shipping and fee policy with a focused assertion, state query, log, metric, or reproducible operational check for Refunds Returns Shipping Disputes · Case 3.',
        3 => 'Verify Preserve deterministic rounding totals with a focused assertion, state query, log, metric, or reproducible operational check for Refunds Returns Shipping Disputes · Case 3.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Refunds Returns Shipping Disputes · Case 3 provide when answering \'How do you compute a partial refund for a discounted line?\'?',
        'answer' => 'Use the original order snapshot. Use allocated line discounts and taxes. Apply explicit shipping and fee policy.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Refunds Returns Shipping Disputes · Case 3 decisions and evidence must be traced for \'How do you compute a partial refund for a discounted line?\'?',
        'answer' => 'Use the original order snapshot: For Refunds Returns Shipping Disputes · Case 3, explain Use the original order snapshot with concrete evidence such as original, snapshot and connect that evidence to the decision \'How do you compute a partial refund for a discounted line?\'. Use allocated line discounts and taxes: For Refunds Returns Shipping Disputes · Case 3, explain Use allocated line discounts and taxes with concrete evidence such as discount, tax, allocation and connect that evidence to the decision \'How do you compute a partial refund for a discounted line?\'. Apply explicit shipping and fee policy: For Refunds Returns Shipping Disputes · Case 3, explain Apply explicit shipping and fee policy with concrete evidence such as shipping, fee, policy and connect that evidence to the decision \'How do you compute a partial refund for a discounted line?\'. Preserve deterministic rounding totals: For Refunds Returns Shipping Disputes · Case 3, explain Preserve deterministic rounding totals with concrete evidence such as rounding, total and connect that evidence to the decision \'How do you compute a partial refund for a discounted line?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Refunds Returns Shipping Disputes · Case 3 to resolve \'How do you compute a partial refund for a discounted line?\'?',
        'answer' => 'The team is implementing Refunds Returns Shipping Disputes · Case 3 and must resolve this concrete requirement: How do you compute a partial refund for a discounted line? Acceptance evidence covers Use the original order snapshot, Use allocated line discounts and taxes, Apply explicit shipping and fee policy, Preserve deterministic rounding totals, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Refunds Returns Shipping Disputes · Case 3 while answering \'How do you compute a partial refund for a discounted line?\', and which evidence confirms recovery?',
        'answer' => 'The Refunds Returns Shipping Disputes · Case 3 implementation answers \'How do you compute a partial refund for a discounted line?\' without proving Use the original order snapshot. The result can appear correct while Preserve deterministic rounding totals remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Refunds Returns Shipping Disputes · Case 3',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Refunds Returns Shipping Disputes · Case 3 guarantee with the simplest alternative that could answer \'How do you compute a partial refund for a discounted line?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Refunds Returns Shipping Disputes · Case 3, trade off Use the original order snapshot against implementation complexity and the cost of proving its evidence in production for \'How do you compute a partial refund for a discounted line?\'.',
          1 => 'For Refunds Returns Shipping Disputes · Case 3, trade off Use allocated line discounts and taxes against implementation complexity and the cost of proving its evidence in production for \'How do you compute a partial refund for a discounted line?\'.',
          2 => 'For Refunds Returns Shipping Disputes · Case 3, trade off Apply explicit shipping and fee policy against implementation complexity and the cost of proving its evidence in production for \'How do you compute a partial refund for a discounted line?\'.',
          3 => 'For Refunds Returns Shipping Disputes · Case 3, trade off Preserve deterministic rounding totals against implementation complexity and the cost of proving its evidence in production for \'How do you compute a partial refund for a discounted line?\'.',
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
        'term' => 'Use the original order snapshot',
        'definition' => 'For Refunds Returns Shipping Disputes · Case 3, explain Use the original order snapshot with concrete evidence such as original, snapshot and connect that evidence to the decision \'How do you compute a partial refund for a discounted line?\'. Evidence vocabulary: original, snapshot.',
      ),
      1 => 
      array (
        'term' => 'Use allocated line discounts and taxes',
        'definition' => 'For Refunds Returns Shipping Disputes · Case 3, explain Use allocated line discounts and taxes with concrete evidence such as discount, tax, allocation and connect that evidence to the decision \'How do you compute a partial refund for a discounted line?\'. Evidence vocabulary: discount, tax, allocation.',
      ),
      2 => 
      array (
        'term' => 'Apply explicit shipping and fee policy',
        'definition' => 'For Refunds Returns Shipping Disputes · Case 3, explain Apply explicit shipping and fee policy with concrete evidence such as shipping, fee, policy and connect that evidence to the decision \'How do you compute a partial refund for a discounted line?\'. Evidence vocabulary: shipping, fee, policy.',
      ),
      3 => 
      array (
        'term' => 'Preserve deterministic rounding totals',
        'definition' => 'For Refunds Returns Shipping Disputes · Case 3, explain Preserve deterministic rounding totals with concrete evidence such as rounding, total and connect that evidence to the decision \'How do you compute a partial refund for a discounted line?\'. Evidence vocabulary: rounding, total.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Refunds Returns Shipping Disputes · Case 3 provide when answering \'How do you compute a partial refund for a discounted line?\'?',
        'answer' => 'Use the original order snapshot. Use allocated line discounts and taxes. Apply explicit shipping and fee policy.',
      ),
      1 => 
      array (
        'question' => 'Which Refunds Returns Shipping Disputes · Case 3 decisions and evidence must be traced for \'How do you compute a partial refund for a discounted line?\'?',
        'answer' => 'Use the original order snapshot: For Refunds Returns Shipping Disputes · Case 3, explain Use the original order snapshot with concrete evidence such as original, snapshot and connect that evidence to the decision \'How do you compute a partial refund for a discounted line?\'. Use allocated line discounts and taxes: For Refunds Returns Shipping Disputes · Case 3, explain Use allocated line discounts and taxes with concrete evidence such as discount, tax, allocation and connect that evidence to the decision \'How do you compute a partial refund for a discounted line?\'. Apply explicit shipping and fee policy: For Refunds Returns Shipping Disputes · Case 3, explain Apply explicit shipping and fee policy with concrete evidence such as shipping, fee, policy and connect that evidence to the decision \'How do you compute a partial refund for a discounted line?\'. Preserve deterministic rounding totals: For Refunds Returns Shipping Disputes · Case 3, explain Preserve deterministic rounding totals with concrete evidence such as rounding, total and connect that evidence to the decision \'How do you compute a partial refund for a discounted line?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Refunds Returns Shipping Disputes · Case 3 to resolve \'How do you compute a partial refund for a discounted line?\'?',
        'answer' => 'The team is implementing Refunds Returns Shipping Disputes · Case 3 and must resolve this concrete requirement: How do you compute a partial refund for a discounted line? Acceptance evidence covers Use the original order snapshot, Use allocated line discounts and taxes, Apply explicit shipping and fee policy, Preserve deterministic rounding totals, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Refunds Returns Shipping Disputes · Case 3 while answering \'How do you compute a partial refund for a discounted line?\', and which evidence confirms recovery?',
        'answer' => 'The Refunds Returns Shipping Disputes · Case 3 implementation answers \'How do you compute a partial refund for a discounted line?\' without proving Use the original order snapshot. The result can appear correct while Preserve deterministic rounding totals remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Refunds Returns Shipping Disputes · Case 3 and must resolve this concrete requirement: How do you compute a partial refund for a discounted line? Acceptance evidence covers Use the original order snapshot, Use allocated line discounts and taxes, Apply explicit shipping and fee policy, Preserve deterministic rounding totals, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Use the original order snapshot. Use allocated line discounts and taxes.',
        'constraints' => 'The Refunds Returns Shipping Disputes · Case 3 implementation answers \'How do you compute a partial refund for a discounted line?\' without proving Use the original order snapshot. The result can appear correct while Preserve deterministic rounding totals remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Refunds Returns Shipping Disputes · Case 3 implementation answers \'How do you compute a partial refund for a discounted line?\' without proving Use the original order snapshot. The result can appear correct while Preserve deterministic rounding totals remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Refunds Returns Shipping Disputes · Case 3 guarantee no longer holds for the scenario.',
        'prevention' => 'Verify Use the original order snapshot with a focused assertion, state query, log, metric, or reproducible operational check for Refunds Returns Shipping Disputes · Case 3.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify Preserve deterministic rounding totals with a focused assertion, state query, log, metric, or reproducible operational check for Refunds Returns Shipping Disputes · Case 3.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Refunds Returns Shipping Disputes · Case 3 when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Refunds Returns Shipping Disputes · Case 3 when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify Use the original order snapshot with a focused assertion, state query, log, metric, or reproducible operational check for Refunds Returns Shipping Disputes · Case 3.',
      1 => 'Verify Use allocated line discounts and taxes with a focused assertion, state query, log, metric, or reproducible operational check for Refunds Returns Shipping Disputes · Case 3.',
      2 => 'Verify Apply explicit shipping and fee policy with a focused assertion, state query, log, metric, or reproducible operational check for Refunds Returns Shipping Disputes · Case 3.',
      3 => 'Verify Preserve deterministic rounding totals with a focused assertion, state query, log, metric, or reproducible operational check for Refunds Returns Shipping Disputes · Case 3.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'Use the original order snapshot',
      'description' => 'For Refunds Returns Shipping Disputes · Case 3, explain Use the original order snapshot with concrete evidence such as original, snapshot and connect that evidence to the decision \'How do you compute a partial refund for a discounted line?\'.',
      'terms' => 
      array (
        0 => 'original',
        1 => 'snapshot',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'original',
        ),
        1 => 
        array (
          0 => 'snapshot',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'Use allocated line discounts and taxes',
      'description' => 'For Refunds Returns Shipping Disputes · Case 3, explain Use allocated line discounts and taxes with concrete evidence such as discount, tax, allocation and connect that evidence to the decision \'How do you compute a partial refund for a discounted line?\'.',
      'terms' => 
      array (
        0 => 'discount',
        1 => 'tax',
        2 => 'allocation',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'discount',
        ),
        1 => 
        array (
          0 => 'tax',
        ),
        2 => 
        array (
          0 => 'allocation',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'Apply explicit shipping and fee policy',
      'description' => 'For Refunds Returns Shipping Disputes · Case 3, explain Apply explicit shipping and fee policy with concrete evidence such as shipping, fee, policy and connect that evidence to the decision \'How do you compute a partial refund for a discounted line?\'.',
      'terms' => 
      array (
        0 => 'shipping',
        1 => 'fee',
        2 => 'policy',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'shipping',
        ),
        1 => 
        array (
          0 => 'fee',
        ),
        2 => 
        array (
          0 => 'policy',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'Preserve deterministic rounding totals',
      'description' => 'For Refunds Returns Shipping Disputes · Case 3, explain Preserve deterministic rounding totals with concrete evidence such as rounding, total and connect that evidence to the decision \'How do you compute a partial refund for a discounted line?\'.',
      'terms' => 
      array (
        0 => 'rounding',
        1 => 'total',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'rounding',
        ),
        1 => 
        array (
          0 => 'total',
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
