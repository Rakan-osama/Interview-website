<?php

return array (
  'legacyKey' => '39-1',
  'slug' => 'booking-case-2-1',
  'title' => 'Booking · Case 2',
  'position' => 1,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Booking · Case 2, apply it to the decision \'A hold expires, B reserves it, then A payment succeeds. What happens?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Keep B allocation intact. Treat A as paid but unallocated.

The core idea
Start one linked refund or review workflow.

Treat Booking · Case 2 as a contract at the boundary raised by this question: A hold expires, B reserves it, then A payment succeeds. What happens? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Booking · Case 2 from the scenario input through the decision point to the result for \'A hold expires, B reserves it, then A payment succeeds. What happens?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Booking · Case 2 and must resolve this concrete requirement: A hold expires, B reserves it, then A payment succeeds. What happens? Acceptance evidence covers Keep B allocation intact, Treat A as paid but unallocated, Start one linked refund or review workflow, Reconcile unknown refund outcomes, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Booking · Case 2 decision answers \'A hold expires, B reserves it, then A payment succeeds. What happens?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Booking · Case 2 implementation answers \'A hold expires, B reserves it, then A payment succeeds. What happens?\' without proving Keep B allocation intact. The result can appear correct while Reconcile unknown refund outcomes remains unverified, leaving the exact failure named by the question undetected.

Correct the Booking · Case 2 design for \'A hold expires, B reserves it, then A payment succeeds. What happens?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Booking · Case 2 for \'A hold expires, B reserves it, then A payment succeeds. What happens?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Keep B allocation intact. Treat A as paid but unallocated.',
    'practical_example' => 'The team is implementing Booking · Case 2 and must resolve this concrete requirement: A hold expires, B reserves it, then A payment succeeds. What happens? Acceptance evidence covers Keep B allocation intact, Treat A as paid but unallocated, Start one linked refund or review workflow, Reconcile unknown refund outcomes, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'A hold expires, B reserves it, then A payment succeeds. What happens? Answer requirements: address Keep B allocation intact; Treat A as paid but unallocated; Start one linked refund or review workflow; Reconcile unknown refund outcomes. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Keep B allocation intact. Treat A as paid but unallocated. Start one linked refund or review workflow. Keep B allocation intact. Treat A as paid but unallocated. The main failure to prevent is: The Booking · Case 2 implementation answers \'A hold expires, B reserves it, then A payment succeeds. What happens?\' without proving Keep B allocation intact. The result can appear correct while Reconcile unknown refund outcomes remains unverified, leaving the exact failure named by the question undetected. Verify Keep B allocation intact with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 2.',
    'code' => NULL,
    'reference_solution' => 'Keep B allocation intact. Treat A as paid but unallocated. Start one linked refund or review workflow. Keep B allocation intact. Treat A as paid but unallocated. The main failure to prevent is: The Booking · Case 2 implementation answers \'A hold expires, B reserves it, then A payment succeeds. What happens?\' without proving Keep B allocation intact. The result can appear correct while Reconcile unknown refund outcomes remains unverified, leaving the exact failure named by the question undetected. Verify Keep B allocation intact with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 2.',
    'common_mistake' => 'The Booking · Case 2 implementation answers \'A hold expires, B reserves it, then A payment succeeds. What happens?\' without proving Keep B allocation intact. The result can appear correct while Reconcile unknown refund outcomes remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Booking · Case 2 implementation answers \'A hold expires, B reserves it, then A payment succeeds. What happens?\' without proving Keep B allocation intact. The result can appear correct while Reconcile unknown refund outcomes remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'booking',
      1 => 'case',
      2 => 'allocation',
      3 => 'ownership',
      4 => 'unallocated',
      5 => 'late',
      6 => 'refund',
      7 => 'review',
      8 => 'unknown',
      9 => 'reconciliation',
    ),
    'brief' => 'Keep B allocation intact. Treat A as paid but unallocated.',
    'definition' => 'Keep B allocation intact. Treat A as paid but unallocated. Start one linked refund or review workflow.',
    'overview' => 
    array (
      'summary' => 'Keep B allocation intact. Treat A as paid but unallocated.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'A hold expires, B reserves it, then A payment succeeds. What happens?\' can violate the Booking · Case 2 guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Booking · Case 2, apply it to the decision \'A hold expires, B reserves it, then A payment succeeds. What happens?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Booking · Case 2 guarantees for \'A hold expires, B reserves it, then A payment succeeds. What happens?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'Keep B allocation intact',
        'explanation' => 'For Booking · Case 2, explain Keep B allocation intact with concrete evidence such as allocation, ownership and connect that evidence to the decision \'A hold expires, B reserves it, then A payment succeeds. What happens?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'Treat A as paid but unallocated',
        'explanation' => 'For Booking · Case 2, explain Treat A as paid but unallocated with concrete evidence such as unallocated, late and connect that evidence to the decision \'A hold expires, B reserves it, then A payment succeeds. What happens?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'Start one linked refund or review workflow',
        'explanation' => 'For Booking · Case 2, explain Start one linked refund or review workflow with concrete evidence such as refund, review and connect that evidence to the decision \'A hold expires, B reserves it, then A payment succeeds. What happens?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'Reconcile unknown refund outcomes',
        'explanation' => 'For Booking · Case 2, explain Reconcile unknown refund outcomes with concrete evidence such as unknown, reconciliation and connect that evidence to the decision \'A hold expires, B reserves it, then A payment succeeds. What happens?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'A hold expires, B reserves it, then A payment succeeds. What happens?\', locate the first state or assumption that can violate the Booking · Case 2 guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Start one linked refund or review workflow.',
          1 => 'Treat Booking · Case 2 as a contract at the boundary raised by this question: A hold expires, B reserves it, then A payment succeeds. What happens? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Booking · Case 2 from the scenario input through the decision point to the result for \'A hold expires, B reserves it, then A payment succeeds. What happens?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'Keep B allocation intact: For Booking · Case 2, explain Keep B allocation intact with concrete evidence such as allocation, ownership and connect that evidence to the decision \'A hold expires, B reserves it, then A payment succeeds. What happens?\'.',
          1 => 'Treat A as paid but unallocated: For Booking · Case 2, explain Treat A as paid but unallocated with concrete evidence such as unallocated, late and connect that evidence to the decision \'A hold expires, B reserves it, then A payment succeeds. What happens?\'.',
          2 => 'Start one linked refund or review workflow: For Booking · Case 2, explain Start one linked refund or review workflow with concrete evidence such as refund, review and connect that evidence to the decision \'A hold expires, B reserves it, then A payment succeeds. What happens?\'.',
          3 => 'Reconcile unknown refund outcomes: For Booking · Case 2, explain Reconcile unknown refund outcomes with concrete evidence such as unknown, reconciliation and connect that evidence to the decision \'A hold expires, B reserves it, then A payment succeeds. What happens?\'.',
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
          0 => 'The team is implementing Booking · Case 2 and must resolve this concrete requirement: A hold expires, B reserves it, then A payment succeeds. What happens? Acceptance evidence covers Keep B allocation intact, Treat A as paid but unallocated, Start one linked refund or review workflow, Reconcile unknown refund outcomes, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Booking · Case 2 decision answers \'A hold expires, B reserves it, then A payment succeeds. What happens?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'A hold expires, B reserves it, then A payment succeeds. What happens?\'.',
          1 => 'Decision: apply the Booking · Case 2 rule at the component that owns the invariant.',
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
          0 => 'The Booking · Case 2 implementation answers \'A hold expires, B reserves it, then A payment succeeds. What happens?\' without proving Keep B allocation intact. The result can appear correct while Reconcile unknown refund outcomes remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Booking · Case 2 design for \'A hold expires, B reserves it, then A payment succeeds. What happens?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Booking · Case 2 for \'A hold expires, B reserves it, then A payment succeeds. What happens?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify Keep B allocation intact with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 2.',
          1 => 'Verify Treat A as paid but unallocated with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 2.',
          2 => 'Verify Start one linked refund or review workflow with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 2.',
          3 => 'Verify Reconcile unknown refund outcomes with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 2.',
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
        'title' => 'Keep B allocation intact',
        'description' => 'For Booking · Case 2, explain Keep B allocation intact with concrete evidence such as allocation, ownership and connect that evidence to the decision \'A hold expires, B reserves it, then A payment succeeds. What happens?\'.',
      ),
      1 => 
      array (
        'title' => 'Treat A as paid but unallocated',
        'description' => 'For Booking · Case 2, explain Treat A as paid but unallocated with concrete evidence such as unallocated, late and connect that evidence to the decision \'A hold expires, B reserves it, then A payment succeeds. What happens?\'.',
      ),
      2 => 
      array (
        'title' => 'Start one linked refund or review workflow',
        'description' => 'For Booking · Case 2, explain Start one linked refund or review workflow with concrete evidence such as refund, review and connect that evidence to the decision \'A hold expires, B reserves it, then A payment succeeds. What happens?\'.',
      ),
      3 => 
      array (
        'title' => 'Reconcile unknown refund outcomes',
        'description' => 'For Booking · Case 2, explain Reconcile unknown refund outcomes with concrete evidence such as unknown, reconciliation and connect that evidence to the decision \'A hold expires, B reserves it, then A payment succeeds. What happens?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Booking · Case 2 decision',
      'scenario' => 'The team is implementing Booking · Case 2 and must resolve this concrete requirement: A hold expires, B reserves it, then A payment succeeds. What happens? Acceptance evidence covers Keep B allocation intact, Treat A as paid but unallocated, Start one linked refund or review workflow, Reconcile unknown refund outcomes, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'A hold expires, B reserves it, then A payment succeeds. What happens?',
      'decision' => 'Keep B allocation intact. Treat A as paid but unallocated.',
      'outcome' => 'An observable result that satisfies the Booking · Case 2 guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Booking · Case 2 design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Booking · Case 2 worked artifact',
        'purpose' => 'Inspect how the Booking · Case 2 decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Booking · Case 2 decision must protect.',
        ),
        'content' => 'Decision: Booking · Case 2
Question: A hold expires, B reserves it, then A payment succeeds. What happens?
Required guarantee: Keep B allocation intact. Treat A as paid but unallocated.
Failure to prevent: The Booking · Case 2 implementation answers \'A hold expires, B reserves it, then A payment succeeds. What happens?\' without proving Keep B allocation intact. The result can appear correct while Reconcile unknown refund outcomes remains unverified, leaving the exact failure named by the question undetected.
Evidence: Keep B allocation intact; Treat A as paid but unallocated; Start one linked refund or review workflow; Reconcile unknown refund outcomes',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Booking · Case 2.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Booking · Case 2 guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Booking · Case 2 implementation answers \'A hold expires, B reserves it, then A payment succeeds. What happens?\' without proving Keep B allocation intact. The result can appear correct while Reconcile unknown refund outcomes remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Booking · Case 2 result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Booking · Case 2 and must resolve this concrete requirement: A hold expires, B reserves it, then A payment succeeds. What happens? Acceptance evidence covers Keep B allocation intact, Treat A as paid but unallocated, Start one linked refund or review workflow, Reconcile unknown refund outcomes, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Booking · Case 2 implementation answers \'A hold expires, B reserves it, then A payment succeeds. What happens?\' without proving Keep B allocation intact. The result can appear correct while Reconcile unknown refund outcomes remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify Keep B allocation intact with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 2.',
        1 => 'Verify Treat A as paid but unallocated with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 2.',
        2 => 'Verify Start one linked refund or review workflow with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 2.',
        3 => 'Verify Reconcile unknown refund outcomes with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 2.',
      ),
      'verification' => 
      array (
        0 => 'Verify Keep B allocation intact with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 2.',
        1 => 'Verify Treat A as paid but unallocated with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 2.',
        2 => 'Verify Start one linked refund or review workflow with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 2.',
        3 => 'Verify Reconcile unknown refund outcomes with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 2.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Booking · Case 2 provide when answering \'A hold expires, B reserves it, then A payment succeeds. What happens?\'?',
        'answer' => 'Keep B allocation intact. Treat A as paid but unallocated. Start one linked refund or review workflow.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Booking · Case 2 decisions and evidence must be traced for \'A hold expires, B reserves it, then A payment succeeds. What happens?\'?',
        'answer' => 'Keep B allocation intact: For Booking · Case 2, explain Keep B allocation intact with concrete evidence such as allocation, ownership and connect that evidence to the decision \'A hold expires, B reserves it, then A payment succeeds. What happens?\'. Treat A as paid but unallocated: For Booking · Case 2, explain Treat A as paid but unallocated with concrete evidence such as unallocated, late and connect that evidence to the decision \'A hold expires, B reserves it, then A payment succeeds. What happens?\'. Start one linked refund or review workflow: For Booking · Case 2, explain Start one linked refund or review workflow with concrete evidence such as refund, review and connect that evidence to the decision \'A hold expires, B reserves it, then A payment succeeds. What happens?\'. Reconcile unknown refund outcomes: For Booking · Case 2, explain Reconcile unknown refund outcomes with concrete evidence such as unknown, reconciliation and connect that evidence to the decision \'A hold expires, B reserves it, then A payment succeeds. What happens?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Booking · Case 2 to resolve \'A hold expires, B reserves it, then A payment succeeds. What happens?\'?',
        'answer' => 'The team is implementing Booking · Case 2 and must resolve this concrete requirement: A hold expires, B reserves it, then A payment succeeds. What happens? Acceptance evidence covers Keep B allocation intact, Treat A as paid but unallocated, Start one linked refund or review workflow, Reconcile unknown refund outcomes, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Booking · Case 2 while answering \'A hold expires, B reserves it, then A payment succeeds. What happens?\', and which evidence confirms recovery?',
        'answer' => 'The Booking · Case 2 implementation answers \'A hold expires, B reserves it, then A payment succeeds. What happens?\' without proving Keep B allocation intact. The result can appear correct while Reconcile unknown refund outcomes remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Booking · Case 2',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Booking · Case 2 guarantee with the simplest alternative that could answer \'A hold expires, B reserves it, then A payment succeeds. What happens?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Booking · Case 2, trade off Keep B allocation intact against implementation complexity and the cost of proving its evidence in production for \'A hold expires, B reserves it, then A payment succeeds. What happens?\'.',
          1 => 'For Booking · Case 2, trade off Treat A as paid but unallocated against implementation complexity and the cost of proving its evidence in production for \'A hold expires, B reserves it, then A payment succeeds. What happens?\'.',
          2 => 'For Booking · Case 2, trade off Start one linked refund or review workflow against implementation complexity and the cost of proving its evidence in production for \'A hold expires, B reserves it, then A payment succeeds. What happens?\'.',
          3 => 'For Booking · Case 2, trade off Reconcile unknown refund outcomes against implementation complexity and the cost of proving its evidence in production for \'A hold expires, B reserves it, then A payment succeeds. What happens?\'.',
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
        'term' => 'Keep B allocation intact',
        'definition' => 'For Booking · Case 2, explain Keep B allocation intact with concrete evidence such as allocation, ownership and connect that evidence to the decision \'A hold expires, B reserves it, then A payment succeeds. What happens?\'. Evidence vocabulary: allocation, ownership.',
      ),
      1 => 
      array (
        'term' => 'Treat A as paid but unallocated',
        'definition' => 'For Booking · Case 2, explain Treat A as paid but unallocated with concrete evidence such as unallocated, late and connect that evidence to the decision \'A hold expires, B reserves it, then A payment succeeds. What happens?\'. Evidence vocabulary: unallocated, late.',
      ),
      2 => 
      array (
        'term' => 'Start one linked refund or review workflow',
        'definition' => 'For Booking · Case 2, explain Start one linked refund or review workflow with concrete evidence such as refund, review and connect that evidence to the decision \'A hold expires, B reserves it, then A payment succeeds. What happens?\'. Evidence vocabulary: refund, review.',
      ),
      3 => 
      array (
        'term' => 'Reconcile unknown refund outcomes',
        'definition' => 'For Booking · Case 2, explain Reconcile unknown refund outcomes with concrete evidence such as unknown, reconciliation and connect that evidence to the decision \'A hold expires, B reserves it, then A payment succeeds. What happens?\'. Evidence vocabulary: unknown, reconciliation.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Booking · Case 2 provide when answering \'A hold expires, B reserves it, then A payment succeeds. What happens?\'?',
        'answer' => 'Keep B allocation intact. Treat A as paid but unallocated. Start one linked refund or review workflow.',
      ),
      1 => 
      array (
        'question' => 'Which Booking · Case 2 decisions and evidence must be traced for \'A hold expires, B reserves it, then A payment succeeds. What happens?\'?',
        'answer' => 'Keep B allocation intact: For Booking · Case 2, explain Keep B allocation intact with concrete evidence such as allocation, ownership and connect that evidence to the decision \'A hold expires, B reserves it, then A payment succeeds. What happens?\'. Treat A as paid but unallocated: For Booking · Case 2, explain Treat A as paid but unallocated with concrete evidence such as unallocated, late and connect that evidence to the decision \'A hold expires, B reserves it, then A payment succeeds. What happens?\'. Start one linked refund or review workflow: For Booking · Case 2, explain Start one linked refund or review workflow with concrete evidence such as refund, review and connect that evidence to the decision \'A hold expires, B reserves it, then A payment succeeds. What happens?\'. Reconcile unknown refund outcomes: For Booking · Case 2, explain Reconcile unknown refund outcomes with concrete evidence such as unknown, reconciliation and connect that evidence to the decision \'A hold expires, B reserves it, then A payment succeeds. What happens?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Booking · Case 2 to resolve \'A hold expires, B reserves it, then A payment succeeds. What happens?\'?',
        'answer' => 'The team is implementing Booking · Case 2 and must resolve this concrete requirement: A hold expires, B reserves it, then A payment succeeds. What happens? Acceptance evidence covers Keep B allocation intact, Treat A as paid but unallocated, Start one linked refund or review workflow, Reconcile unknown refund outcomes, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Booking · Case 2 while answering \'A hold expires, B reserves it, then A payment succeeds. What happens?\', and which evidence confirms recovery?',
        'answer' => 'The Booking · Case 2 implementation answers \'A hold expires, B reserves it, then A payment succeeds. What happens?\' without proving Keep B allocation intact. The result can appear correct while Reconcile unknown refund outcomes remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Booking · Case 2 and must resolve this concrete requirement: A hold expires, B reserves it, then A payment succeeds. What happens? Acceptance evidence covers Keep B allocation intact, Treat A as paid but unallocated, Start one linked refund or review workflow, Reconcile unknown refund outcomes, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Keep B allocation intact. Treat A as paid but unallocated.',
        'constraints' => 'The Booking · Case 2 implementation answers \'A hold expires, B reserves it, then A payment succeeds. What happens?\' without proving Keep B allocation intact. The result can appear correct while Reconcile unknown refund outcomes remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Booking · Case 2 implementation answers \'A hold expires, B reserves it, then A payment succeeds. What happens?\' without proving Keep B allocation intact. The result can appear correct while Reconcile unknown refund outcomes remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Booking · Case 2 guarantee no longer holds for the scenario.',
        'prevention' => 'Verify Keep B allocation intact with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 2.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify Reconcile unknown refund outcomes with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 2.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Booking · Case 2 when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Booking · Case 2 when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify Keep B allocation intact with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 2.',
      1 => 'Verify Treat A as paid but unallocated with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 2.',
      2 => 'Verify Start one linked refund or review workflow with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 2.',
      3 => 'Verify Reconcile unknown refund outcomes with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 2.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'Keep B allocation intact',
      'description' => 'For Booking · Case 2, explain Keep B allocation intact with concrete evidence such as allocation, ownership and connect that evidence to the decision \'A hold expires, B reserves it, then A payment succeeds. What happens?\'.',
      'terms' => 
      array (
        0 => 'allocation',
        1 => 'ownership',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'allocation',
        ),
        1 => 
        array (
          0 => 'ownership',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'Treat A as paid but unallocated',
      'description' => 'For Booking · Case 2, explain Treat A as paid but unallocated with concrete evidence such as unallocated, late and connect that evidence to the decision \'A hold expires, B reserves it, then A payment succeeds. What happens?\'.',
      'terms' => 
      array (
        0 => 'unallocated',
        1 => 'late',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'unallocated',
        ),
        1 => 
        array (
          0 => 'late',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'Start one linked refund or review workflow',
      'description' => 'For Booking · Case 2, explain Start one linked refund or review workflow with concrete evidence such as refund, review and connect that evidence to the decision \'A hold expires, B reserves it, then A payment succeeds. What happens?\'.',
      'terms' => 
      array (
        0 => 'refund',
        1 => 'review',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'refund',
        ),
        1 => 
        array (
          0 => 'review',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'Reconcile unknown refund outcomes',
      'description' => 'For Booking · Case 2, explain Reconcile unknown refund outcomes with concrete evidence such as unknown, reconciliation and connect that evidence to the decision \'A hold expires, B reserves it, then A payment succeeds. What happens?\'.',
      'terms' => 
      array (
        0 => 'unknown',
        1 => 'reconciliation',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'unknown',
        ),
        1 => 
        array (
          0 => 'reconciliation',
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
