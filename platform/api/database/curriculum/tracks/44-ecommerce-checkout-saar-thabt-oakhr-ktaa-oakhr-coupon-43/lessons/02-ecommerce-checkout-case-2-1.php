<?php

return array (
  'legacyKey' => '43-1',
  'slug' => 'ecommerce-checkout-case-2-1',
  'title' => 'Ecommerce Checkout · Case 2',
  'position' => 1,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Ecommerce Checkout · Case 2, apply it to the decision \'Why should accepted order prices be immutable snapshots?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Catalog prices can change later. Charges must match the accepted server quote.

The core idea
Refunds need original discount and tax allocation.

Treat Ecommerce Checkout · Case 2 as a contract at the boundary raised by this question: Why should accepted order prices be immutable snapshots? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Ecommerce Checkout · Case 2 from the scenario input through the decision point to the result for \'Why should accepted order prices be immutable snapshots?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Ecommerce Checkout · Case 2 and must resolve this concrete requirement: Why should accepted order prices be immutable snapshots? Acceptance evidence covers Catalog prices can change later, Charges must match the accepted server quote, Refunds need original discount and tax allocation, Store rounding and rule versions, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Ecommerce Checkout · Case 2 decision answers \'Why should accepted order prices be immutable snapshots?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Ecommerce Checkout · Case 2 implementation answers \'Why should accepted order prices be immutable snapshots?\' without proving Catalog prices can change later. The result can appear correct while Store rounding and rule versions remains unverified, leaving the exact failure named by the question undetected.

Correct the Ecommerce Checkout · Case 2 design for \'Why should accepted order prices be immutable snapshots?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Ecommerce Checkout · Case 2 for \'Why should accepted order prices be immutable snapshots?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Catalog prices can change later. Charges must match the accepted server quote.',
    'practical_example' => 'The team is implementing Ecommerce Checkout · Case 2 and must resolve this concrete requirement: Why should accepted order prices be immutable snapshots? Acceptance evidence covers Catalog prices can change later, Charges must match the accepted server quote, Refunds need original discount and tax allocation, Store rounding and rule versions, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'Why should accepted order prices be immutable snapshots? Answer requirements: address Catalog prices can change later; Charges must match the accepted server quote; Refunds need original discount and tax allocation; Store rounding and rule versions. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Catalog prices can change later. Charges must match the accepted server quote. Refunds need original discount and tax allocation. Catalog prices can change later. Charges must match the accepted server quote. The main failure to prevent is: The Ecommerce Checkout · Case 2 implementation answers \'Why should accepted order prices be immutable snapshots?\' without proving Catalog prices can change later. The result can appear correct while Store rounding and rule versions remains unverified, leaving the exact failure named by the question undetected. Verify Catalog prices can change later with a focused assertion, state query, log, metric, or reproducible operational check for Ecommerce Checkout · Case 2.',
    'code' => NULL,
    'reference_solution' => 'Catalog prices can change later. Charges must match the accepted server quote. Refunds need original discount and tax allocation. Catalog prices can change later. Charges must match the accepted server quote. The main failure to prevent is: The Ecommerce Checkout · Case 2 implementation answers \'Why should accepted order prices be immutable snapshots?\' without proving Catalog prices can change later. The result can appear correct while Store rounding and rule versions remains unverified, leaving the exact failure named by the question undetected. Verify Catalog prices can change later with a focused assertion, state query, log, metric, or reproducible operational check for Ecommerce Checkout · Case 2.',
    'common_mistake' => 'The Ecommerce Checkout · Case 2 implementation answers \'Why should accepted order prices be immutable snapshots?\' without proving Catalog prices can change later. The result can appear correct while Store rounding and rule versions remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Ecommerce Checkout · Case 2 implementation answers \'Why should accepted order prices be immutable snapshots?\' without proving Catalog prices can change later. The result can appear correct while Store rounding and rule versions remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'ecommerce',
      1 => 'checkout',
      2 => 'case',
      3 => 'price',
      4 => 'change',
      5 => 'amount',
      6 => 'quote',
      7 => 'refund',
      8 => 'allocation',
      9 => 'tax',
      10 => 'rounding',
      11 => 'version',
    ),
    'brief' => 'Catalog prices can change later. Charges must match the accepted server quote.',
    'definition' => 'Catalog prices can change later. Charges must match the accepted server quote. Refunds need original discount and tax allocation.',
    'overview' => 
    array (
      'summary' => 'Catalog prices can change later. Charges must match the accepted server quote.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'Why should accepted order prices be immutable snapshots?\' can violate the Ecommerce Checkout · Case 2 guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Ecommerce Checkout · Case 2, apply it to the decision \'Why should accepted order prices be immutable snapshots?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Ecommerce Checkout · Case 2 guarantees for \'Why should accepted order prices be immutable snapshots?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'Catalog prices can change later',
        'explanation' => 'For Ecommerce Checkout · Case 2, explain Catalog prices can change later with concrete evidence such as price, change and connect that evidence to the decision \'Why should accepted order prices be immutable snapshots?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'Charges must match the accepted server quote',
        'explanation' => 'For Ecommerce Checkout · Case 2, explain Charges must match the accepted server quote with concrete evidence such as amount, quote and connect that evidence to the decision \'Why should accepted order prices be immutable snapshots?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'Refunds need original discount and tax allocation',
        'explanation' => 'For Ecommerce Checkout · Case 2, explain Refunds need original discount and tax allocation with concrete evidence such as refund, allocation, tax and connect that evidence to the decision \'Why should accepted order prices be immutable snapshots?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'Store rounding and rule versions',
        'explanation' => 'For Ecommerce Checkout · Case 2, explain Store rounding and rule versions with concrete evidence such as rounding, version and connect that evidence to the decision \'Why should accepted order prices be immutable snapshots?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'Why should accepted order prices be immutable snapshots?\', locate the first state or assumption that can violate the Ecommerce Checkout · Case 2 guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Refunds need original discount and tax allocation.',
          1 => 'Treat Ecommerce Checkout · Case 2 as a contract at the boundary raised by this question: Why should accepted order prices be immutable snapshots? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Ecommerce Checkout · Case 2 from the scenario input through the decision point to the result for \'Why should accepted order prices be immutable snapshots?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'Catalog prices can change later: For Ecommerce Checkout · Case 2, explain Catalog prices can change later with concrete evidence such as price, change and connect that evidence to the decision \'Why should accepted order prices be immutable snapshots?\'.',
          1 => 'Charges must match the accepted server quote: For Ecommerce Checkout · Case 2, explain Charges must match the accepted server quote with concrete evidence such as amount, quote and connect that evidence to the decision \'Why should accepted order prices be immutable snapshots?\'.',
          2 => 'Refunds need original discount and tax allocation: For Ecommerce Checkout · Case 2, explain Refunds need original discount and tax allocation with concrete evidence such as refund, allocation, tax and connect that evidence to the decision \'Why should accepted order prices be immutable snapshots?\'.',
          3 => 'Store rounding and rule versions: For Ecommerce Checkout · Case 2, explain Store rounding and rule versions with concrete evidence such as rounding, version and connect that evidence to the decision \'Why should accepted order prices be immutable snapshots?\'.',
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
          0 => 'The team is implementing Ecommerce Checkout · Case 2 and must resolve this concrete requirement: Why should accepted order prices be immutable snapshots? Acceptance evidence covers Catalog prices can change later, Charges must match the accepted server quote, Refunds need original discount and tax allocation, Store rounding and rule versions, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Ecommerce Checkout · Case 2 decision answers \'Why should accepted order prices be immutable snapshots?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'Why should accepted order prices be immutable snapshots?\'.',
          1 => 'Decision: apply the Ecommerce Checkout · Case 2 rule at the component that owns the invariant.',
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
          0 => 'The Ecommerce Checkout · Case 2 implementation answers \'Why should accepted order prices be immutable snapshots?\' without proving Catalog prices can change later. The result can appear correct while Store rounding and rule versions remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Ecommerce Checkout · Case 2 design for \'Why should accepted order prices be immutable snapshots?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Ecommerce Checkout · Case 2 for \'Why should accepted order prices be immutable snapshots?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify Catalog prices can change later with a focused assertion, state query, log, metric, or reproducible operational check for Ecommerce Checkout · Case 2.',
          1 => 'Verify Charges must match the accepted server quote with a focused assertion, state query, log, metric, or reproducible operational check for Ecommerce Checkout · Case 2.',
          2 => 'Verify Refunds need original discount and tax allocation with a focused assertion, state query, log, metric, or reproducible operational check for Ecommerce Checkout · Case 2.',
          3 => 'Verify Store rounding and rule versions with a focused assertion, state query, log, metric, or reproducible operational check for Ecommerce Checkout · Case 2.',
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
        'title' => 'Catalog prices can change later',
        'description' => 'For Ecommerce Checkout · Case 2, explain Catalog prices can change later with concrete evidence such as price, change and connect that evidence to the decision \'Why should accepted order prices be immutable snapshots?\'.',
      ),
      1 => 
      array (
        'title' => 'Charges must match the accepted server quote',
        'description' => 'For Ecommerce Checkout · Case 2, explain Charges must match the accepted server quote with concrete evidence such as amount, quote and connect that evidence to the decision \'Why should accepted order prices be immutable snapshots?\'.',
      ),
      2 => 
      array (
        'title' => 'Refunds need original discount and tax allocation',
        'description' => 'For Ecommerce Checkout · Case 2, explain Refunds need original discount and tax allocation with concrete evidence such as refund, allocation, tax and connect that evidence to the decision \'Why should accepted order prices be immutable snapshots?\'.',
      ),
      3 => 
      array (
        'title' => 'Store rounding and rule versions',
        'description' => 'For Ecommerce Checkout · Case 2, explain Store rounding and rule versions with concrete evidence such as rounding, version and connect that evidence to the decision \'Why should accepted order prices be immutable snapshots?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Ecommerce Checkout · Case 2 decision',
      'scenario' => 'The team is implementing Ecommerce Checkout · Case 2 and must resolve this concrete requirement: Why should accepted order prices be immutable snapshots? Acceptance evidence covers Catalog prices can change later, Charges must match the accepted server quote, Refunds need original discount and tax allocation, Store rounding and rule versions, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'Why should accepted order prices be immutable snapshots?',
      'decision' => 'Catalog prices can change later. Charges must match the accepted server quote.',
      'outcome' => 'An observable result that satisfies the Ecommerce Checkout · Case 2 guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Ecommerce Checkout · Case 2 design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Ecommerce Checkout · Case 2 worked artifact',
        'purpose' => 'Inspect how the Ecommerce Checkout · Case 2 decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Ecommerce Checkout · Case 2 decision must protect.',
        ),
        'content' => 'Decision: Ecommerce Checkout · Case 2
Question: Why should accepted order prices be immutable snapshots?
Required guarantee: Catalog prices can change later. Charges must match the accepted server quote.
Failure to prevent: The Ecommerce Checkout · Case 2 implementation answers \'Why should accepted order prices be immutable snapshots?\' without proving Catalog prices can change later. The result can appear correct while Store rounding and rule versions remains unverified, leaving the exact failure named by the question undetected.
Evidence: Catalog prices can change later; Charges must match the accepted server quote; Refunds need original discount and tax allocation; Store rounding and rule versions',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Ecommerce Checkout · Case 2.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Ecommerce Checkout · Case 2 guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Ecommerce Checkout · Case 2 implementation answers \'Why should accepted order prices be immutable snapshots?\' without proving Catalog prices can change later. The result can appear correct while Store rounding and rule versions remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Ecommerce Checkout · Case 2 result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Ecommerce Checkout · Case 2 and must resolve this concrete requirement: Why should accepted order prices be immutable snapshots? Acceptance evidence covers Catalog prices can change later, Charges must match the accepted server quote, Refunds need original discount and tax allocation, Store rounding and rule versions, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Ecommerce Checkout · Case 2 implementation answers \'Why should accepted order prices be immutable snapshots?\' without proving Catalog prices can change later. The result can appear correct while Store rounding and rule versions remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify Catalog prices can change later with a focused assertion, state query, log, metric, or reproducible operational check for Ecommerce Checkout · Case 2.',
        1 => 'Verify Charges must match the accepted server quote with a focused assertion, state query, log, metric, or reproducible operational check for Ecommerce Checkout · Case 2.',
        2 => 'Verify Refunds need original discount and tax allocation with a focused assertion, state query, log, metric, or reproducible operational check for Ecommerce Checkout · Case 2.',
        3 => 'Verify Store rounding and rule versions with a focused assertion, state query, log, metric, or reproducible operational check for Ecommerce Checkout · Case 2.',
      ),
      'verification' => 
      array (
        0 => 'Verify Catalog prices can change later with a focused assertion, state query, log, metric, or reproducible operational check for Ecommerce Checkout · Case 2.',
        1 => 'Verify Charges must match the accepted server quote with a focused assertion, state query, log, metric, or reproducible operational check for Ecommerce Checkout · Case 2.',
        2 => 'Verify Refunds need original discount and tax allocation with a focused assertion, state query, log, metric, or reproducible operational check for Ecommerce Checkout · Case 2.',
        3 => 'Verify Store rounding and rule versions with a focused assertion, state query, log, metric, or reproducible operational check for Ecommerce Checkout · Case 2.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Ecommerce Checkout · Case 2 provide when answering \'Why should accepted order prices be immutable snapshots?\'?',
        'answer' => 'Catalog prices can change later. Charges must match the accepted server quote. Refunds need original discount and tax allocation.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Ecommerce Checkout · Case 2 decisions and evidence must be traced for \'Why should accepted order prices be immutable snapshots?\'?',
        'answer' => 'Catalog prices can change later: For Ecommerce Checkout · Case 2, explain Catalog prices can change later with concrete evidence such as price, change and connect that evidence to the decision \'Why should accepted order prices be immutable snapshots?\'. Charges must match the accepted server quote: For Ecommerce Checkout · Case 2, explain Charges must match the accepted server quote with concrete evidence such as amount, quote and connect that evidence to the decision \'Why should accepted order prices be immutable snapshots?\'. Refunds need original discount and tax allocation: For Ecommerce Checkout · Case 2, explain Refunds need original discount and tax allocation with concrete evidence such as refund, allocation, tax and connect that evidence to the decision \'Why should accepted order prices be immutable snapshots?\'. Store rounding and rule versions: For Ecommerce Checkout · Case 2, explain Store rounding and rule versions with concrete evidence such as rounding, version and connect that evidence to the decision \'Why should accepted order prices be immutable snapshots?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Ecommerce Checkout · Case 2 to resolve \'Why should accepted order prices be immutable snapshots?\'?',
        'answer' => 'The team is implementing Ecommerce Checkout · Case 2 and must resolve this concrete requirement: Why should accepted order prices be immutable snapshots? Acceptance evidence covers Catalog prices can change later, Charges must match the accepted server quote, Refunds need original discount and tax allocation, Store rounding and rule versions, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Ecommerce Checkout · Case 2 while answering \'Why should accepted order prices be immutable snapshots?\', and which evidence confirms recovery?',
        'answer' => 'The Ecommerce Checkout · Case 2 implementation answers \'Why should accepted order prices be immutable snapshots?\' without proving Catalog prices can change later. The result can appear correct while Store rounding and rule versions remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Ecommerce Checkout · Case 2',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Ecommerce Checkout · Case 2 guarantee with the simplest alternative that could answer \'Why should accepted order prices be immutable snapshots?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Ecommerce Checkout · Case 2, trade off Catalog prices can change later against implementation complexity and the cost of proving its evidence in production for \'Why should accepted order prices be immutable snapshots?\'.',
          1 => 'For Ecommerce Checkout · Case 2, trade off Charges must match the accepted server quote against implementation complexity and the cost of proving its evidence in production for \'Why should accepted order prices be immutable snapshots?\'.',
          2 => 'For Ecommerce Checkout · Case 2, trade off Refunds need original discount and tax allocation against implementation complexity and the cost of proving its evidence in production for \'Why should accepted order prices be immutable snapshots?\'.',
          3 => 'For Ecommerce Checkout · Case 2, trade off Store rounding and rule versions against implementation complexity and the cost of proving its evidence in production for \'Why should accepted order prices be immutable snapshots?\'.',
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
        'term' => 'Catalog prices can change later',
        'definition' => 'For Ecommerce Checkout · Case 2, explain Catalog prices can change later with concrete evidence such as price, change and connect that evidence to the decision \'Why should accepted order prices be immutable snapshots?\'. Evidence vocabulary: price, change.',
      ),
      1 => 
      array (
        'term' => 'Charges must match the accepted server quote',
        'definition' => 'For Ecommerce Checkout · Case 2, explain Charges must match the accepted server quote with concrete evidence such as amount, quote and connect that evidence to the decision \'Why should accepted order prices be immutable snapshots?\'. Evidence vocabulary: amount, quote.',
      ),
      2 => 
      array (
        'term' => 'Refunds need original discount and tax allocation',
        'definition' => 'For Ecommerce Checkout · Case 2, explain Refunds need original discount and tax allocation with concrete evidence such as refund, allocation, tax and connect that evidence to the decision \'Why should accepted order prices be immutable snapshots?\'. Evidence vocabulary: refund, allocation, tax.',
      ),
      3 => 
      array (
        'term' => 'Store rounding and rule versions',
        'definition' => 'For Ecommerce Checkout · Case 2, explain Store rounding and rule versions with concrete evidence such as rounding, version and connect that evidence to the decision \'Why should accepted order prices be immutable snapshots?\'. Evidence vocabulary: rounding, version.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Ecommerce Checkout · Case 2 provide when answering \'Why should accepted order prices be immutable snapshots?\'?',
        'answer' => 'Catalog prices can change later. Charges must match the accepted server quote. Refunds need original discount and tax allocation.',
      ),
      1 => 
      array (
        'question' => 'Which Ecommerce Checkout · Case 2 decisions and evidence must be traced for \'Why should accepted order prices be immutable snapshots?\'?',
        'answer' => 'Catalog prices can change later: For Ecommerce Checkout · Case 2, explain Catalog prices can change later with concrete evidence such as price, change and connect that evidence to the decision \'Why should accepted order prices be immutable snapshots?\'. Charges must match the accepted server quote: For Ecommerce Checkout · Case 2, explain Charges must match the accepted server quote with concrete evidence such as amount, quote and connect that evidence to the decision \'Why should accepted order prices be immutable snapshots?\'. Refunds need original discount and tax allocation: For Ecommerce Checkout · Case 2, explain Refunds need original discount and tax allocation with concrete evidence such as refund, allocation, tax and connect that evidence to the decision \'Why should accepted order prices be immutable snapshots?\'. Store rounding and rule versions: For Ecommerce Checkout · Case 2, explain Store rounding and rule versions with concrete evidence such as rounding, version and connect that evidence to the decision \'Why should accepted order prices be immutable snapshots?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Ecommerce Checkout · Case 2 to resolve \'Why should accepted order prices be immutable snapshots?\'?',
        'answer' => 'The team is implementing Ecommerce Checkout · Case 2 and must resolve this concrete requirement: Why should accepted order prices be immutable snapshots? Acceptance evidence covers Catalog prices can change later, Charges must match the accepted server quote, Refunds need original discount and tax allocation, Store rounding and rule versions, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Ecommerce Checkout · Case 2 while answering \'Why should accepted order prices be immutable snapshots?\', and which evidence confirms recovery?',
        'answer' => 'The Ecommerce Checkout · Case 2 implementation answers \'Why should accepted order prices be immutable snapshots?\' without proving Catalog prices can change later. The result can appear correct while Store rounding and rule versions remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Ecommerce Checkout · Case 2 and must resolve this concrete requirement: Why should accepted order prices be immutable snapshots? Acceptance evidence covers Catalog prices can change later, Charges must match the accepted server quote, Refunds need original discount and tax allocation, Store rounding and rule versions, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Catalog prices can change later. Charges must match the accepted server quote.',
        'constraints' => 'The Ecommerce Checkout · Case 2 implementation answers \'Why should accepted order prices be immutable snapshots?\' without proving Catalog prices can change later. The result can appear correct while Store rounding and rule versions remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Ecommerce Checkout · Case 2 implementation answers \'Why should accepted order prices be immutable snapshots?\' without proving Catalog prices can change later. The result can appear correct while Store rounding and rule versions remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Ecommerce Checkout · Case 2 guarantee no longer holds for the scenario.',
        'prevention' => 'Verify Catalog prices can change later with a focused assertion, state query, log, metric, or reproducible operational check for Ecommerce Checkout · Case 2.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify Store rounding and rule versions with a focused assertion, state query, log, metric, or reproducible operational check for Ecommerce Checkout · Case 2.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Ecommerce Checkout · Case 2 when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Ecommerce Checkout · Case 2 when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify Catalog prices can change later with a focused assertion, state query, log, metric, or reproducible operational check for Ecommerce Checkout · Case 2.',
      1 => 'Verify Charges must match the accepted server quote with a focused assertion, state query, log, metric, or reproducible operational check for Ecommerce Checkout · Case 2.',
      2 => 'Verify Refunds need original discount and tax allocation with a focused assertion, state query, log, metric, or reproducible operational check for Ecommerce Checkout · Case 2.',
      3 => 'Verify Store rounding and rule versions with a focused assertion, state query, log, metric, or reproducible operational check for Ecommerce Checkout · Case 2.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'Catalog prices can change later',
      'description' => 'For Ecommerce Checkout · Case 2, explain Catalog prices can change later with concrete evidence such as price, change and connect that evidence to the decision \'Why should accepted order prices be immutable snapshots?\'.',
      'terms' => 
      array (
        0 => 'price',
        1 => 'change',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'price',
        ),
        1 => 
        array (
          0 => 'change',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'Charges must match the accepted server quote',
      'description' => 'For Ecommerce Checkout · Case 2, explain Charges must match the accepted server quote with concrete evidence such as amount, quote and connect that evidence to the decision \'Why should accepted order prices be immutable snapshots?\'.',
      'terms' => 
      array (
        0 => 'amount',
        1 => 'quote',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'amount',
        ),
        1 => 
        array (
          0 => 'quote',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'Refunds need original discount and tax allocation',
      'description' => 'For Ecommerce Checkout · Case 2, explain Refunds need original discount and tax allocation with concrete evidence such as refund, allocation, tax and connect that evidence to the decision \'Why should accepted order prices be immutable snapshots?\'.',
      'terms' => 
      array (
        0 => 'refund',
        1 => 'allocation',
        2 => 'tax',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'refund',
        ),
        1 => 
        array (
          0 => 'allocation',
        ),
        2 => 
        array (
          0 => 'tax',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'Store rounding and rule versions',
      'description' => 'For Ecommerce Checkout · Case 2, explain Store rounding and rule versions with concrete evidence such as rounding, version and connect that evidence to the decision \'Why should accepted order prices be immutable snapshots?\'.',
      'terms' => 
      array (
        0 => 'rounding',
        1 => 'version',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'rounding',
        ),
        1 => 
        array (
          0 => 'version',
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
