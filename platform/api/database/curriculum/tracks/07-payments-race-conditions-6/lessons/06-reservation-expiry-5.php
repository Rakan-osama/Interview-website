<?php

return array (
  'legacyKey' => '6-5',
  'slug' => 'reservation-expiry-5',
  'title' => 'Reservation expiry',
  'position' => 5,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Reservation expiry, apply it to the decision \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Use explicit reservation and payment states with conditional atomic transitions. On late success, re-reserve stock if policy allows and availability is confirmed; otherwise refund or escalate.

The core idea
Make expiry and success handlers idempotent, record every decision and test their concurrent execution.

Treat Reservation expiry as a contract at the boundary raised by this question: Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Reservation expiry from the scenario input through the decision point to the result for \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Reservation expiry and must resolve this concrete requirement: Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens? Acceptance evidence covers state machine, atomic transitions, compensation, concurrency tests, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Reservation expiry decision answers \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Reservation expiry implementation answers \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\' without proving state machine. The result can appear correct while concurrency tests remains unverified, leaving the exact failure named by the question undetected.

Correct the Reservation expiry design for \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Reservation expiry for \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Use explicit reservation and payment states with conditional atomic transitions. On late success, re-reserve stock if policy allows and availability is confirmed; otherwise refund or escalate.',
    'practical_example' => 'The team is implementing Reservation expiry and must resolve this concrete requirement: Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens? Acceptance evidence covers state machine, atomic transitions, compensation, concurrency tests, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens? Answer requirements: address state machine; atomic transitions; compensation; concurrency tests. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Use explicit reservation and payment states with conditional atomic transitions. On late success, re-reserve stock if policy allows and availability is confirmed; otherwise refund or escalate. Make expiry and success handlers idempotent, record every decision and test their concurrent execution. Use explicit reservation and payment states with conditional atomic transitions. On late success, re-reserve stock if policy allows and availability is confirmed; otherwise refund or escalate. The main failure to prevent is: The Reservation expiry implementation answers \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\' without proving state machine. The result can appear correct while concurrency tests remains unverified, leaving the exact failure named by the question undetected. Verify state machine with a focused assertion, state query, log, metric, or reproducible operational check for Reservation expiry.',
    'code' => NULL,
    'reference_solution' => 'Use explicit reservation and payment states with conditional atomic transitions. On late success, re-reserve stock if policy allows and availability is confirmed; otherwise refund or escalate. Make expiry and success handlers idempotent, record every decision and test their concurrent execution. Use explicit reservation and payment states with conditional atomic transitions. On late success, re-reserve stock if policy allows and availability is confirmed; otherwise refund or escalate. The main failure to prevent is: The Reservation expiry implementation answers \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\' without proving state machine. The result can appear correct while concurrency tests remains unverified, leaving the exact failure named by the question undetected. Verify state machine with a focused assertion, state query, log, metric, or reproducible operational check for Reservation expiry.',
    'common_mistake' => 'The Reservation expiry implementation answers \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\' without proving state machine. The result can appear correct while concurrency tests remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Reservation expiry implementation answers \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\' without proving state machine. The result can appear correct while concurrency tests remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'reservation',
      1 => 'expiry',
      2 => 'state',
      3 => 'atomic',
      4 => 'conditional',
      5 => 'refund',
      6 => 'compensat',
      7 => 'test',
      8 => 'concurrent',
    ),
    'brief' => 'Use explicit reservation and payment states with conditional atomic transitions. On late success, re-reserve stock if policy allows and availability is confirmed; otherwise refund or escalate.',
    'definition' => 'Use explicit reservation and payment states with conditional atomic transitions. On late success, re-reserve stock if policy allows and availability is confirmed; otherwise refund or escalate. Make expiry and success handlers idempotent, record every decision and test their concurrent execution.',
    'overview' => 
    array (
      'summary' => 'Use explicit reservation and payment states with conditional atomic transitions. On late success, re-reserve stock if policy allows and availability is confirmed; otherwise refund or escalate.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\' can violate the Reservation expiry guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Reservation expiry, apply it to the decision \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Reservation expiry guarantees for \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'state machine',
        'explanation' => 'For Reservation expiry, explain state machine with concrete evidence such as state and connect that evidence to the decision \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'atomic transitions',
        'explanation' => 'For Reservation expiry, explain atomic transitions with concrete evidence such as atomic, conditional and connect that evidence to the decision \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'compensation',
        'explanation' => 'For Reservation expiry, explain compensation with concrete evidence such as refund, compensat and connect that evidence to the decision \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'concurrency tests',
        'explanation' => 'For Reservation expiry, explain concurrency tests with concrete evidence such as test, concurrent and connect that evidence to the decision \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\', locate the first state or assumption that can violate the Reservation expiry guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Make expiry and success handlers idempotent, record every decision and test their concurrent execution.',
          1 => 'Treat Reservation expiry as a contract at the boundary raised by this question: Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Reservation expiry from the scenario input through the decision point to the result for \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'state machine: For Reservation expiry, explain state machine with concrete evidence such as state and connect that evidence to the decision \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\'.',
          1 => 'atomic transitions: For Reservation expiry, explain atomic transitions with concrete evidence such as atomic, conditional and connect that evidence to the decision \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\'.',
          2 => 'compensation: For Reservation expiry, explain compensation with concrete evidence such as refund, compensat and connect that evidence to the decision \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\'.',
          3 => 'concurrency tests: For Reservation expiry, explain concurrency tests with concrete evidence such as test, concurrent and connect that evidence to the decision \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\'.',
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
          0 => 'The team is implementing Reservation expiry and must resolve this concrete requirement: Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens? Acceptance evidence covers state machine, atomic transitions, compensation, concurrency tests, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Reservation expiry decision answers \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\'.',
          1 => 'Decision: apply the Reservation expiry rule at the component that owns the invariant.',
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
          0 => 'The Reservation expiry implementation answers \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\' without proving state machine. The result can appear correct while concurrency tests remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Reservation expiry design for \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Reservation expiry for \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify state machine with a focused assertion, state query, log, metric, or reproducible operational check for Reservation expiry.',
          1 => 'Verify atomic transitions with a focused assertion, state query, log, metric, or reproducible operational check for Reservation expiry.',
          2 => 'Verify compensation with a focused assertion, state query, log, metric, or reproducible operational check for Reservation expiry.',
          3 => 'Verify concurrency tests with a focused assertion, state query, log, metric, or reproducible operational check for Reservation expiry.',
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
        'title' => 'state machine',
        'description' => 'For Reservation expiry, explain state machine with concrete evidence such as state and connect that evidence to the decision \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\'.',
      ),
      1 => 
      array (
        'title' => 'atomic transitions',
        'description' => 'For Reservation expiry, explain atomic transitions with concrete evidence such as atomic, conditional and connect that evidence to the decision \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\'.',
      ),
      2 => 
      array (
        'title' => 'compensation',
        'description' => 'For Reservation expiry, explain compensation with concrete evidence such as refund, compensat and connect that evidence to the decision \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\'.',
      ),
      3 => 
      array (
        'title' => 'concurrency tests',
        'description' => 'For Reservation expiry, explain concurrency tests with concrete evidence such as test, concurrent and connect that evidence to the decision \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Reservation expiry decision',
      'scenario' => 'The team is implementing Reservation expiry and must resolve this concrete requirement: Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens? Acceptance evidence covers state machine, atomic transitions, compensation, concurrency tests, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?',
      'decision' => 'Use explicit reservation and payment states with conditional atomic transitions. On late success, re-reserve stock if policy allows and availability is confirmed; otherwise refund or escalate.',
      'outcome' => 'An observable result that satisfies the Reservation expiry guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Reservation expiry design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Reservation expiry worked artifact',
        'purpose' => 'Inspect how the Reservation expiry decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Reservation expiry decision must protect.',
        ),
        'content' => 'Decision: Reservation expiry
Question: Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?
Required guarantee: Use explicit reservation and payment states with conditional atomic transitions. On late success, re-reserve stock if policy allows and availability is confirmed; otherwise refund or escalate.
Failure to prevent: The Reservation expiry implementation answers \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\' without proving state machine. The result can appear correct while concurrency tests remains unverified, leaving the exact failure named by the question undetected.
Evidence: state machine; atomic transitions; compensation; concurrency tests',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Reservation expiry.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Reservation expiry guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Reservation expiry implementation answers \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\' without proving state machine. The result can appear correct while concurrency tests remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Reservation expiry result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Reservation expiry and must resolve this concrete requirement: Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens? Acceptance evidence covers state machine, atomic transitions, compensation, concurrency tests, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Reservation expiry implementation answers \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\' without proving state machine. The result can appear correct while concurrency tests remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify state machine with a focused assertion, state query, log, metric, or reproducible operational check for Reservation expiry.',
        1 => 'Verify atomic transitions with a focused assertion, state query, log, metric, or reproducible operational check for Reservation expiry.',
        2 => 'Verify compensation with a focused assertion, state query, log, metric, or reproducible operational check for Reservation expiry.',
        3 => 'Verify concurrency tests with a focused assertion, state query, log, metric, or reproducible operational check for Reservation expiry.',
      ),
      'verification' => 
      array (
        0 => 'Verify state machine with a focused assertion, state query, log, metric, or reproducible operational check for Reservation expiry.',
        1 => 'Verify atomic transitions with a focused assertion, state query, log, metric, or reproducible operational check for Reservation expiry.',
        2 => 'Verify compensation with a focused assertion, state query, log, metric, or reproducible operational check for Reservation expiry.',
        3 => 'Verify concurrency tests with a focused assertion, state query, log, metric, or reproducible operational check for Reservation expiry.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Reservation expiry provide when answering \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\'?',
        'answer' => 'Use explicit reservation and payment states with conditional atomic transitions. On late success, re-reserve stock if policy allows and availability is confirmed; otherwise refund or escalate. Make expiry and success handlers idempotent, record every decision and test their concurrent execution.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Reservation expiry decisions and evidence must be traced for \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\'?',
        'answer' => 'state machine: For Reservation expiry, explain state machine with concrete evidence such as state and connect that evidence to the decision \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\'. atomic transitions: For Reservation expiry, explain atomic transitions with concrete evidence such as atomic, conditional and connect that evidence to the decision \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\'. compensation: For Reservation expiry, explain compensation with concrete evidence such as refund, compensat and connect that evidence to the decision \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\'. concurrency tests: For Reservation expiry, explain concurrency tests with concrete evidence such as test, concurrent and connect that evidence to the decision \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Reservation expiry to resolve \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\'?',
        'answer' => 'The team is implementing Reservation expiry and must resolve this concrete requirement: Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens? Acceptance evidence covers state machine, atomic transitions, compensation, concurrency tests, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Reservation expiry while answering \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\', and which evidence confirms recovery?',
        'answer' => 'The Reservation expiry implementation answers \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\' without proving state machine. The result can appear correct while concurrency tests remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Reservation expiry',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Reservation expiry guarantee with the simplest alternative that could answer \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Reservation expiry, trade off state machine against implementation complexity and the cost of proving its evidence in production for \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\'.',
          1 => 'For Reservation expiry, trade off atomic transitions against implementation complexity and the cost of proving its evidence in production for \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\'.',
          2 => 'For Reservation expiry, trade off compensation against implementation complexity and the cost of proving its evidence in production for \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\'.',
          3 => 'For Reservation expiry, trade off concurrency tests against implementation complexity and the cost of proving its evidence in production for \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\'.',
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
        'term' => 'state machine',
        'definition' => 'For Reservation expiry, explain state machine with concrete evidence such as state and connect that evidence to the decision \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\'. Evidence vocabulary: state.',
      ),
      1 => 
      array (
        'term' => 'atomic transitions',
        'definition' => 'For Reservation expiry, explain atomic transitions with concrete evidence such as atomic, conditional and connect that evidence to the decision \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\'. Evidence vocabulary: atomic, conditional.',
      ),
      2 => 
      array (
        'term' => 'compensation',
        'definition' => 'For Reservation expiry, explain compensation with concrete evidence such as refund, compensat and connect that evidence to the decision \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\'. Evidence vocabulary: refund, compensat.',
      ),
      3 => 
      array (
        'term' => 'concurrency tests',
        'definition' => 'For Reservation expiry, explain concurrency tests with concrete evidence such as test, concurrent and connect that evidence to the decision \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\'. Evidence vocabulary: test, concurrent.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Reservation expiry provide when answering \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\'?',
        'answer' => 'Use explicit reservation and payment states with conditional atomic transitions. On late success, re-reserve stock if policy allows and availability is confirmed; otherwise refund or escalate. Make expiry and success handlers idempotent, record every decision and test their concurrent execution.',
      ),
      1 => 
      array (
        'question' => 'Which Reservation expiry decisions and evidence must be traced for \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\'?',
        'answer' => 'state machine: For Reservation expiry, explain state machine with concrete evidence such as state and connect that evidence to the decision \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\'. atomic transitions: For Reservation expiry, explain atomic transitions with concrete evidence such as atomic, conditional and connect that evidence to the decision \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\'. compensation: For Reservation expiry, explain compensation with concrete evidence such as refund, compensat and connect that evidence to the decision \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\'. concurrency tests: For Reservation expiry, explain concurrency tests with concrete evidence such as test, concurrent and connect that evidence to the decision \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Reservation expiry to resolve \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\'?',
        'answer' => 'The team is implementing Reservation expiry and must resolve this concrete requirement: Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens? Acceptance evidence covers state machine, atomic transitions, compensation, concurrency tests, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Reservation expiry while answering \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\', and which evidence confirms recovery?',
        'answer' => 'The Reservation expiry implementation answers \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\' without proving state machine. The result can appear correct while concurrency tests remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Reservation expiry and must resolve this concrete requirement: Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens? Acceptance evidence covers state machine, atomic transitions, compensation, concurrency tests, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Use explicit reservation and payment states with conditional atomic transitions. On late success, re-reserve stock if policy allows and availability is confirmed; otherwise refund or escalate.',
        'constraints' => 'The Reservation expiry implementation answers \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\' without proving state machine. The result can appear correct while concurrency tests remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Reservation expiry implementation answers \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\' without proving state machine. The result can appear correct while concurrency tests remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Reservation expiry guarantee no longer holds for the scenario.',
        'prevention' => 'Verify state machine with a focused assertion, state query, log, metric, or reproducible operational check for Reservation expiry.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify concurrency tests with a focused assertion, state query, log, metric, or reproducible operational check for Reservation expiry.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Reservation expiry when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Reservation expiry when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify state machine with a focused assertion, state query, log, metric, or reproducible operational check for Reservation expiry.',
      1 => 'Verify atomic transitions with a focused assertion, state query, log, metric, or reproducible operational check for Reservation expiry.',
      2 => 'Verify compensation with a focused assertion, state query, log, metric, or reproducible operational check for Reservation expiry.',
      3 => 'Verify concurrency tests with a focused assertion, state query, log, metric, or reproducible operational check for Reservation expiry.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'state machine',
      'description' => 'For Reservation expiry, explain state machine with concrete evidence such as state and connect that evidence to the decision \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\'.',
      'terms' => 
      array (
        0 => 'state',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'state',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'atomic transitions',
      'description' => 'For Reservation expiry, explain atomic transitions with concrete evidence such as atomic, conditional and connect that evidence to the decision \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\'.',
      'terms' => 
      array (
        0 => 'atomic',
        1 => 'conditional',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'atomic',
        ),
        1 => 
        array (
          0 => 'conditional',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'compensation',
      'description' => 'For Reservation expiry, explain compensation with concrete evidence such as refund, compensat and connect that evidence to the decision \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\'.',
      'terms' => 
      array (
        0 => 'refund',
        1 => 'compensat',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'refund',
        ),
        1 => 
        array (
          0 => 'compensat',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'concurrency tests',
      'description' => 'For Reservation expiry, explain concurrency tests with concrete evidence such as test, concurrent and connect that evidence to the decision \'Inventory is reserved for 15 minutes, but a payment succeeds after the reservation expires. What happens?\'.',
      'terms' => 
      array (
        0 => 'test',
        1 => 'concurrent',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'test',
        ),
        1 => 
        array (
          0 => 'concurrent',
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
