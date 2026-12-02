<?php

return array (
  'legacyKey' => '39-4',
  'slug' => 'booking-case-5-4',
  'title' => 'Booking · Case 5',
  'position' => 4,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Booking · Case 5, apply it to the decision \'Which monitoring and recovery jobs does booking need?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Track held and paid-unallocated age. Expire holds through the same guard.

The core idea
Reconcile unresolved payment operations.

Treat Booking · Case 5 as a contract at the boundary raised by this question: Which monitoring and recovery jobs does booking need? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Booking · Case 5 from the scenario input through the decision point to the result for \'Which monitoring and recovery jobs does booking need?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Booking · Case 5 and must resolve this concrete requirement: Which monitoring and recovery jobs does booking need? Acceptance evidence covers Track held and paid-unallocated age, Expire holds through the same guard, Reconcile unresolved payment operations, Audit changes and alert stuck refunds, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Booking · Case 5 decision answers \'Which monitoring and recovery jobs does booking need?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Booking · Case 5 implementation answers \'Which monitoring and recovery jobs does booking need?\' without proving Track held and paid-unallocated age. The result can appear correct while Audit changes and alert stuck refunds remains unverified, leaving the exact failure named by the question undetected.

Correct the Booking · Case 5 design for \'Which monitoring and recovery jobs does booking need?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Booking · Case 5 for \'Which monitoring and recovery jobs does booking need?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Track held and paid-unallocated age. Expire holds through the same guard.',
    'practical_example' => 'The team is implementing Booking · Case 5 and must resolve this concrete requirement: Which monitoring and recovery jobs does booking need? Acceptance evidence covers Track held and paid-unallocated age, Expire holds through the same guard, Reconcile unresolved payment operations, Audit changes and alert stuck refunds, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'Which monitoring and recovery jobs does booking need? Answer requirements: address Track held and paid-unallocated age; Expire holds through the same guard; Reconcile unresolved payment operations; Audit changes and alert stuck refunds. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Track held and paid-unallocated age. Expire holds through the same guard. Reconcile unresolved payment operations. Track held and paid-unallocated age. Expire holds through the same guard. The main failure to prevent is: The Booking · Case 5 implementation answers \'Which monitoring and recovery jobs does booking need?\' without proving Track held and paid-unallocated age. The result can appear correct while Audit changes and alert stuck refunds remains unverified, leaving the exact failure named by the question undetected. Verify Track held and paid-unallocated age with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 5.',
    'code' => NULL,
    'reference_solution' => 'Track held and paid-unallocated age. Expire holds through the same guard. Reconcile unresolved payment operations. Track held and paid-unallocated age. Expire holds through the same guard. The main failure to prevent is: The Booking · Case 5 implementation answers \'Which monitoring and recovery jobs does booking need?\' without proving Track held and paid-unallocated age. The result can appear correct while Audit changes and alert stuck refunds remains unverified, leaving the exact failure named by the question undetected. Verify Track held and paid-unallocated age with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 5.',
    'common_mistake' => 'The Booking · Case 5 implementation answers \'Which monitoring and recovery jobs does booking need?\' without proving Track held and paid-unallocated age. The result can appear correct while Audit changes and alert stuck refunds remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Booking · Case 5 implementation answers \'Which monitoring and recovery jobs does booking need?\' without proving Track held and paid-unallocated age. The result can appear correct while Audit changes and alert stuck refunds remains unverified, leaving the exact failure named by the question undetected.',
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
      2 => 'age',
      3 => 'unallocated',
      4 => 'expiry',
      5 => 'guard',
      6 => 'reconcile',
      7 => 'payment',
      8 => 'audit',
      9 => 'refund',
      10 => 'alert',
    ),
    'brief' => 'Track held and paid-unallocated age. Expire holds through the same guard.',
    'definition' => 'Track held and paid-unallocated age. Expire holds through the same guard. Reconcile unresolved payment operations.',
    'overview' => 
    array (
      'summary' => 'Track held and paid-unallocated age. Expire holds through the same guard.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'Which monitoring and recovery jobs does booking need?\' can violate the Booking · Case 5 guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Booking · Case 5, apply it to the decision \'Which monitoring and recovery jobs does booking need?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Booking · Case 5 guarantees for \'Which monitoring and recovery jobs does booking need?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'Track held and paid-unallocated age',
        'explanation' => 'For Booking · Case 5, explain Track held and paid-unallocated age with concrete evidence such as age, unallocated and connect that evidence to the decision \'Which monitoring and recovery jobs does booking need?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'Expire holds through the same guard',
        'explanation' => 'For Booking · Case 5, explain Expire holds through the same guard with concrete evidence such as expiry, guard and connect that evidence to the decision \'Which monitoring and recovery jobs does booking need?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'Reconcile unresolved payment operations',
        'explanation' => 'For Booking · Case 5, explain Reconcile unresolved payment operations with concrete evidence such as reconcile, payment and connect that evidence to the decision \'Which monitoring and recovery jobs does booking need?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'Audit changes and alert stuck refunds',
        'explanation' => 'For Booking · Case 5, explain Audit changes and alert stuck refunds with concrete evidence such as audit, refund, alert and connect that evidence to the decision \'Which monitoring and recovery jobs does booking need?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'Which monitoring and recovery jobs does booking need?\', locate the first state or assumption that can violate the Booking · Case 5 guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Reconcile unresolved payment operations.',
          1 => 'Treat Booking · Case 5 as a contract at the boundary raised by this question: Which monitoring and recovery jobs does booking need? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Booking · Case 5 from the scenario input through the decision point to the result for \'Which monitoring and recovery jobs does booking need?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'Track held and paid-unallocated age: For Booking · Case 5, explain Track held and paid-unallocated age with concrete evidence such as age, unallocated and connect that evidence to the decision \'Which monitoring and recovery jobs does booking need?\'.',
          1 => 'Expire holds through the same guard: For Booking · Case 5, explain Expire holds through the same guard with concrete evidence such as expiry, guard and connect that evidence to the decision \'Which monitoring and recovery jobs does booking need?\'.',
          2 => 'Reconcile unresolved payment operations: For Booking · Case 5, explain Reconcile unresolved payment operations with concrete evidence such as reconcile, payment and connect that evidence to the decision \'Which monitoring and recovery jobs does booking need?\'.',
          3 => 'Audit changes and alert stuck refunds: For Booking · Case 5, explain Audit changes and alert stuck refunds with concrete evidence such as audit, refund, alert and connect that evidence to the decision \'Which monitoring and recovery jobs does booking need?\'.',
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
          0 => 'The team is implementing Booking · Case 5 and must resolve this concrete requirement: Which monitoring and recovery jobs does booking need? Acceptance evidence covers Track held and paid-unallocated age, Expire holds through the same guard, Reconcile unresolved payment operations, Audit changes and alert stuck refunds, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Booking · Case 5 decision answers \'Which monitoring and recovery jobs does booking need?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'Which monitoring and recovery jobs does booking need?\'.',
          1 => 'Decision: apply the Booking · Case 5 rule at the component that owns the invariant.',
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
          0 => 'The Booking · Case 5 implementation answers \'Which monitoring and recovery jobs does booking need?\' without proving Track held and paid-unallocated age. The result can appear correct while Audit changes and alert stuck refunds remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Booking · Case 5 design for \'Which monitoring and recovery jobs does booking need?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Booking · Case 5 for \'Which monitoring and recovery jobs does booking need?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify Track held and paid-unallocated age with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 5.',
          1 => 'Verify Expire holds through the same guard with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 5.',
          2 => 'Verify Reconcile unresolved payment operations with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 5.',
          3 => 'Verify Audit changes and alert stuck refunds with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 5.',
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
        'title' => 'Track held and paid-unallocated age',
        'description' => 'For Booking · Case 5, explain Track held and paid-unallocated age with concrete evidence such as age, unallocated and connect that evidence to the decision \'Which monitoring and recovery jobs does booking need?\'.',
      ),
      1 => 
      array (
        'title' => 'Expire holds through the same guard',
        'description' => 'For Booking · Case 5, explain Expire holds through the same guard with concrete evidence such as expiry, guard and connect that evidence to the decision \'Which monitoring and recovery jobs does booking need?\'.',
      ),
      2 => 
      array (
        'title' => 'Reconcile unresolved payment operations',
        'description' => 'For Booking · Case 5, explain Reconcile unresolved payment operations with concrete evidence such as reconcile, payment and connect that evidence to the decision \'Which monitoring and recovery jobs does booking need?\'.',
      ),
      3 => 
      array (
        'title' => 'Audit changes and alert stuck refunds',
        'description' => 'For Booking · Case 5, explain Audit changes and alert stuck refunds with concrete evidence such as audit, refund, alert and connect that evidence to the decision \'Which monitoring and recovery jobs does booking need?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Booking · Case 5 decision',
      'scenario' => 'The team is implementing Booking · Case 5 and must resolve this concrete requirement: Which monitoring and recovery jobs does booking need? Acceptance evidence covers Track held and paid-unallocated age, Expire holds through the same guard, Reconcile unresolved payment operations, Audit changes and alert stuck refunds, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'Which monitoring and recovery jobs does booking need?',
      'decision' => 'Track held and paid-unallocated age. Expire holds through the same guard.',
      'outcome' => 'An observable result that satisfies the Booking · Case 5 guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Booking · Case 5 design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Booking · Case 5 worked artifact',
        'purpose' => 'Inspect how the Booking · Case 5 decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Booking · Case 5 decision must protect.',
        ),
        'content' => 'Decision: Booking · Case 5
Question: Which monitoring and recovery jobs does booking need?
Required guarantee: Track held and paid-unallocated age. Expire holds through the same guard.
Failure to prevent: The Booking · Case 5 implementation answers \'Which monitoring and recovery jobs does booking need?\' without proving Track held and paid-unallocated age. The result can appear correct while Audit changes and alert stuck refunds remains unverified, leaving the exact failure named by the question undetected.
Evidence: Track held and paid-unallocated age; Expire holds through the same guard; Reconcile unresolved payment operations; Audit changes and alert stuck refunds',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Booking · Case 5.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Booking · Case 5 guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Booking · Case 5 implementation answers \'Which monitoring and recovery jobs does booking need?\' without proving Track held and paid-unallocated age. The result can appear correct while Audit changes and alert stuck refunds remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Booking · Case 5 result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Booking · Case 5 and must resolve this concrete requirement: Which monitoring and recovery jobs does booking need? Acceptance evidence covers Track held and paid-unallocated age, Expire holds through the same guard, Reconcile unresolved payment operations, Audit changes and alert stuck refunds, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Booking · Case 5 implementation answers \'Which monitoring and recovery jobs does booking need?\' without proving Track held and paid-unallocated age. The result can appear correct while Audit changes and alert stuck refunds remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify Track held and paid-unallocated age with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 5.',
        1 => 'Verify Expire holds through the same guard with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 5.',
        2 => 'Verify Reconcile unresolved payment operations with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 5.',
        3 => 'Verify Audit changes and alert stuck refunds with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 5.',
      ),
      'verification' => 
      array (
        0 => 'Verify Track held and paid-unallocated age with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 5.',
        1 => 'Verify Expire holds through the same guard with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 5.',
        2 => 'Verify Reconcile unresolved payment operations with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 5.',
        3 => 'Verify Audit changes and alert stuck refunds with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 5.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Booking · Case 5 provide when answering \'Which monitoring and recovery jobs does booking need?\'?',
        'answer' => 'Track held and paid-unallocated age. Expire holds through the same guard. Reconcile unresolved payment operations.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Booking · Case 5 decisions and evidence must be traced for \'Which monitoring and recovery jobs does booking need?\'?',
        'answer' => 'Track held and paid-unallocated age: For Booking · Case 5, explain Track held and paid-unallocated age with concrete evidence such as age, unallocated and connect that evidence to the decision \'Which monitoring and recovery jobs does booking need?\'. Expire holds through the same guard: For Booking · Case 5, explain Expire holds through the same guard with concrete evidence such as expiry, guard and connect that evidence to the decision \'Which monitoring and recovery jobs does booking need?\'. Reconcile unresolved payment operations: For Booking · Case 5, explain Reconcile unresolved payment operations with concrete evidence such as reconcile, payment and connect that evidence to the decision \'Which monitoring and recovery jobs does booking need?\'. Audit changes and alert stuck refunds: For Booking · Case 5, explain Audit changes and alert stuck refunds with concrete evidence such as audit, refund, alert and connect that evidence to the decision \'Which monitoring and recovery jobs does booking need?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Booking · Case 5 to resolve \'Which monitoring and recovery jobs does booking need?\'?',
        'answer' => 'The team is implementing Booking · Case 5 and must resolve this concrete requirement: Which monitoring and recovery jobs does booking need? Acceptance evidence covers Track held and paid-unallocated age, Expire holds through the same guard, Reconcile unresolved payment operations, Audit changes and alert stuck refunds, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Booking · Case 5 while answering \'Which monitoring and recovery jobs does booking need?\', and which evidence confirms recovery?',
        'answer' => 'The Booking · Case 5 implementation answers \'Which monitoring and recovery jobs does booking need?\' without proving Track held and paid-unallocated age. The result can appear correct while Audit changes and alert stuck refunds remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Booking · Case 5',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Booking · Case 5 guarantee with the simplest alternative that could answer \'Which monitoring and recovery jobs does booking need?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Booking · Case 5, trade off Track held and paid-unallocated age against implementation complexity and the cost of proving its evidence in production for \'Which monitoring and recovery jobs does booking need?\'.',
          1 => 'For Booking · Case 5, trade off Expire holds through the same guard against implementation complexity and the cost of proving its evidence in production for \'Which monitoring and recovery jobs does booking need?\'.',
          2 => 'For Booking · Case 5, trade off Reconcile unresolved payment operations against implementation complexity and the cost of proving its evidence in production for \'Which monitoring and recovery jobs does booking need?\'.',
          3 => 'For Booking · Case 5, trade off Audit changes and alert stuck refunds against implementation complexity and the cost of proving its evidence in production for \'Which monitoring and recovery jobs does booking need?\'.',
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
        'term' => 'Track held and paid-unallocated age',
        'definition' => 'For Booking · Case 5, explain Track held and paid-unallocated age with concrete evidence such as age, unallocated and connect that evidence to the decision \'Which monitoring and recovery jobs does booking need?\'. Evidence vocabulary: age, unallocated.',
      ),
      1 => 
      array (
        'term' => 'Expire holds through the same guard',
        'definition' => 'For Booking · Case 5, explain Expire holds through the same guard with concrete evidence such as expiry, guard and connect that evidence to the decision \'Which monitoring and recovery jobs does booking need?\'. Evidence vocabulary: expiry, guard.',
      ),
      2 => 
      array (
        'term' => 'Reconcile unresolved payment operations',
        'definition' => 'For Booking · Case 5, explain Reconcile unresolved payment operations with concrete evidence such as reconcile, payment and connect that evidence to the decision \'Which monitoring and recovery jobs does booking need?\'. Evidence vocabulary: reconcile, payment.',
      ),
      3 => 
      array (
        'term' => 'Audit changes and alert stuck refunds',
        'definition' => 'For Booking · Case 5, explain Audit changes and alert stuck refunds with concrete evidence such as audit, refund, alert and connect that evidence to the decision \'Which monitoring and recovery jobs does booking need?\'. Evidence vocabulary: audit, refund, alert.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Booking · Case 5 provide when answering \'Which monitoring and recovery jobs does booking need?\'?',
        'answer' => 'Track held and paid-unallocated age. Expire holds through the same guard. Reconcile unresolved payment operations.',
      ),
      1 => 
      array (
        'question' => 'Which Booking · Case 5 decisions and evidence must be traced for \'Which monitoring and recovery jobs does booking need?\'?',
        'answer' => 'Track held and paid-unallocated age: For Booking · Case 5, explain Track held and paid-unallocated age with concrete evidence such as age, unallocated and connect that evidence to the decision \'Which monitoring and recovery jobs does booking need?\'. Expire holds through the same guard: For Booking · Case 5, explain Expire holds through the same guard with concrete evidence such as expiry, guard and connect that evidence to the decision \'Which monitoring and recovery jobs does booking need?\'. Reconcile unresolved payment operations: For Booking · Case 5, explain Reconcile unresolved payment operations with concrete evidence such as reconcile, payment and connect that evidence to the decision \'Which monitoring and recovery jobs does booking need?\'. Audit changes and alert stuck refunds: For Booking · Case 5, explain Audit changes and alert stuck refunds with concrete evidence such as audit, refund, alert and connect that evidence to the decision \'Which monitoring and recovery jobs does booking need?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Booking · Case 5 to resolve \'Which monitoring and recovery jobs does booking need?\'?',
        'answer' => 'The team is implementing Booking · Case 5 and must resolve this concrete requirement: Which monitoring and recovery jobs does booking need? Acceptance evidence covers Track held and paid-unallocated age, Expire holds through the same guard, Reconcile unresolved payment operations, Audit changes and alert stuck refunds, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Booking · Case 5 while answering \'Which monitoring and recovery jobs does booking need?\', and which evidence confirms recovery?',
        'answer' => 'The Booking · Case 5 implementation answers \'Which monitoring and recovery jobs does booking need?\' without proving Track held and paid-unallocated age. The result can appear correct while Audit changes and alert stuck refunds remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Booking · Case 5 and must resolve this concrete requirement: Which monitoring and recovery jobs does booking need? Acceptance evidence covers Track held and paid-unallocated age, Expire holds through the same guard, Reconcile unresolved payment operations, Audit changes and alert stuck refunds, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Track held and paid-unallocated age. Expire holds through the same guard.',
        'constraints' => 'The Booking · Case 5 implementation answers \'Which monitoring and recovery jobs does booking need?\' without proving Track held and paid-unallocated age. The result can appear correct while Audit changes and alert stuck refunds remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Booking · Case 5 implementation answers \'Which monitoring and recovery jobs does booking need?\' without proving Track held and paid-unallocated age. The result can appear correct while Audit changes and alert stuck refunds remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Booking · Case 5 guarantee no longer holds for the scenario.',
        'prevention' => 'Verify Track held and paid-unallocated age with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 5.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify Audit changes and alert stuck refunds with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 5.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Booking · Case 5 when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Booking · Case 5 when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify Track held and paid-unallocated age with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 5.',
      1 => 'Verify Expire holds through the same guard with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 5.',
      2 => 'Verify Reconcile unresolved payment operations with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 5.',
      3 => 'Verify Audit changes and alert stuck refunds with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 5.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'Track held and paid-unallocated age',
      'description' => 'For Booking · Case 5, explain Track held and paid-unallocated age with concrete evidence such as age, unallocated and connect that evidence to the decision \'Which monitoring and recovery jobs does booking need?\'.',
      'terms' => 
      array (
        0 => 'age',
        1 => 'unallocated',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'age',
        ),
        1 => 
        array (
          0 => 'unallocated',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'Expire holds through the same guard',
      'description' => 'For Booking · Case 5, explain Expire holds through the same guard with concrete evidence such as expiry, guard and connect that evidence to the decision \'Which monitoring and recovery jobs does booking need?\'.',
      'terms' => 
      array (
        0 => 'expiry',
        1 => 'guard',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'expiry',
        ),
        1 => 
        array (
          0 => 'guard',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'Reconcile unresolved payment operations',
      'description' => 'For Booking · Case 5, explain Reconcile unresolved payment operations with concrete evidence such as reconcile, payment and connect that evidence to the decision \'Which monitoring and recovery jobs does booking need?\'.',
      'terms' => 
      array (
        0 => 'reconcile',
        1 => 'payment',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'reconcile',
        ),
        1 => 
        array (
          0 => 'payment',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'Audit changes and alert stuck refunds',
      'description' => 'For Booking · Case 5, explain Audit changes and alert stuck refunds with concrete evidence such as audit, refund, alert and connect that evidence to the decision \'Which monitoring and recovery jobs does booking need?\'.',
      'terms' => 
      array (
        0 => 'audit',
        1 => 'refund',
        2 => 'alert',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'audit',
        ),
        1 => 
        array (
          0 => 'refund',
        ),
        2 => 
        array (
          0 => 'alert',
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
