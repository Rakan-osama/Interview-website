<?php

return array (
  'legacyKey' => '50-0',
  'slug' => 'notifications-case-1-0',
  'title' => 'Notifications · Case 1',
  'position' => 0,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Notifications · Case 1, apply it to the decision \'How do you avoid sending order confirmation for rolled-back orders?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Commit domain state and durable outbox together. Do not send under the transaction lock.

The core idea
Create one semantic notification intent.

Treat Notifications · Case 1 as a contract at the boundary raised by this question: How do you avoid sending order confirmation for rolled-back orders? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Notifications · Case 1 from the scenario input through the decision point to the result for \'How do you avoid sending order confirmation for rolled-back orders?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Notifications · Case 1 and must resolve this concrete requirement: How do you avoid sending order confirmation for rolled-back orders? Acceptance evidence covers Commit domain state and durable outbox together, Do not send under the transaction lock, Create one semantic notification intent, Test rollback and post-commit crash windows, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Notifications · Case 1 decision answers \'How do you avoid sending order confirmation for rolled-back orders?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Notifications · Case 1 implementation answers \'How do you avoid sending order confirmation for rolled-back orders?\' without proving Commit domain state and durable outbox together. The result can appear correct while Test rollback and post-commit crash windows remains unverified, leaving the exact failure named by the question undetected.

Correct the Notifications · Case 1 design for \'How do you avoid sending order confirmation for rolled-back orders?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Notifications · Case 1 for \'How do you avoid sending order confirmation for rolled-back orders?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Commit domain state and durable outbox together. Do not send under the transaction lock.',
    'practical_example' => 'The team is implementing Notifications · Case 1 and must resolve this concrete requirement: How do you avoid sending order confirmation for rolled-back orders? Acceptance evidence covers Commit domain state and durable outbox together, Do not send under the transaction lock, Create one semantic notification intent, Test rollback and post-commit crash windows, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'How do you avoid sending order confirmation for rolled-back orders? Answer requirements: address Commit domain state and durable outbox together; Do not send under the transaction lock; Create one semantic notification intent; Test rollback and post-commit crash windows. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Commit domain state and durable outbox together. Do not send under the transaction lock. Create one semantic notification intent. Commit domain state and durable outbox together. Do not send under the transaction lock. The main failure to prevent is: The Notifications · Case 1 implementation answers \'How do you avoid sending order confirmation for rolled-back orders?\' without proving Commit domain state and durable outbox together. The result can appear correct while Test rollback and post-commit crash windows remains unverified, leaving the exact failure named by the question undetected. Verify Commit domain state and durable outbox together with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 1.',
    'code' => NULL,
    'reference_solution' => 'Commit domain state and durable outbox together. Do not send under the transaction lock. Create one semantic notification intent. Commit domain state and durable outbox together. Do not send under the transaction lock. The main failure to prevent is: The Notifications · Case 1 implementation answers \'How do you avoid sending order confirmation for rolled-back orders?\' without proving Commit domain state and durable outbox together. The result can appear correct while Test rollback and post-commit crash windows remains unverified, leaving the exact failure named by the question undetected. Verify Commit domain state and durable outbox together with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 1.',
    'common_mistake' => 'The Notifications · Case 1 implementation answers \'How do you avoid sending order confirmation for rolled-back orders?\' without proving Commit domain state and durable outbox together. The result can appear correct while Test rollback and post-commit crash windows remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Notifications · Case 1 implementation answers \'How do you avoid sending order confirmation for rolled-back orders?\' without proving Commit domain state and durable outbox together. The result can appear correct while Test rollback and post-commit crash windows remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'notifications',
      1 => 'case',
      2 => 'outbox',
      3 => 'commit',
      4 => 'lock',
      5 => 'send',
      6 => 'intent',
      7 => 'unique',
      8 => 'rollback',
      9 => 'crash',
    ),
    'brief' => 'Commit domain state and durable outbox together. Do not send under the transaction lock.',
    'definition' => 'Commit domain state and durable outbox together. Do not send under the transaction lock. Create one semantic notification intent.',
    'overview' => 
    array (
      'summary' => 'Commit domain state and durable outbox together. Do not send under the transaction lock.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'How do you avoid sending order confirmation for rolled-back orders?\' can violate the Notifications · Case 1 guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Notifications · Case 1, apply it to the decision \'How do you avoid sending order confirmation for rolled-back orders?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Notifications · Case 1 guarantees for \'How do you avoid sending order confirmation for rolled-back orders?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'Commit domain state and durable outbox together',
        'explanation' => 'For Notifications · Case 1, explain Commit domain state and durable outbox together with concrete evidence such as outbox, commit and connect that evidence to the decision \'How do you avoid sending order confirmation for rolled-back orders?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'Do not send under the transaction lock',
        'explanation' => 'For Notifications · Case 1, explain Do not send under the transaction lock with concrete evidence such as lock, send and connect that evidence to the decision \'How do you avoid sending order confirmation for rolled-back orders?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'Create one semantic notification intent',
        'explanation' => 'For Notifications · Case 1, explain Create one semantic notification intent with concrete evidence such as intent, unique and connect that evidence to the decision \'How do you avoid sending order confirmation for rolled-back orders?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'Test rollback and post-commit crash windows',
        'explanation' => 'For Notifications · Case 1, explain Test rollback and post-commit crash windows with concrete evidence such as rollback, crash and connect that evidence to the decision \'How do you avoid sending order confirmation for rolled-back orders?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'How do you avoid sending order confirmation for rolled-back orders?\', locate the first state or assumption that can violate the Notifications · Case 1 guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Create one semantic notification intent.',
          1 => 'Treat Notifications · Case 1 as a contract at the boundary raised by this question: How do you avoid sending order confirmation for rolled-back orders? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Notifications · Case 1 from the scenario input through the decision point to the result for \'How do you avoid sending order confirmation for rolled-back orders?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'Commit domain state and durable outbox together: For Notifications · Case 1, explain Commit domain state and durable outbox together with concrete evidence such as outbox, commit and connect that evidence to the decision \'How do you avoid sending order confirmation for rolled-back orders?\'.',
          1 => 'Do not send under the transaction lock: For Notifications · Case 1, explain Do not send under the transaction lock with concrete evidence such as lock, send and connect that evidence to the decision \'How do you avoid sending order confirmation for rolled-back orders?\'.',
          2 => 'Create one semantic notification intent: For Notifications · Case 1, explain Create one semantic notification intent with concrete evidence such as intent, unique and connect that evidence to the decision \'How do you avoid sending order confirmation for rolled-back orders?\'.',
          3 => 'Test rollback and post-commit crash windows: For Notifications · Case 1, explain Test rollback and post-commit crash windows with concrete evidence such as rollback, crash and connect that evidence to the decision \'How do you avoid sending order confirmation for rolled-back orders?\'.',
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
          0 => 'The team is implementing Notifications · Case 1 and must resolve this concrete requirement: How do you avoid sending order confirmation for rolled-back orders? Acceptance evidence covers Commit domain state and durable outbox together, Do not send under the transaction lock, Create one semantic notification intent, Test rollback and post-commit crash windows, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Notifications · Case 1 decision answers \'How do you avoid sending order confirmation for rolled-back orders?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'How do you avoid sending order confirmation for rolled-back orders?\'.',
          1 => 'Decision: apply the Notifications · Case 1 rule at the component that owns the invariant.',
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
          0 => 'The Notifications · Case 1 implementation answers \'How do you avoid sending order confirmation for rolled-back orders?\' without proving Commit domain state and durable outbox together. The result can appear correct while Test rollback and post-commit crash windows remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Notifications · Case 1 design for \'How do you avoid sending order confirmation for rolled-back orders?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Notifications · Case 1 for \'How do you avoid sending order confirmation for rolled-back orders?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify Commit domain state and durable outbox together with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 1.',
          1 => 'Verify Do not send under the transaction lock with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 1.',
          2 => 'Verify Create one semantic notification intent with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 1.',
          3 => 'Verify Test rollback and post-commit crash windows with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 1.',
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
        'title' => 'Commit domain state and durable outbox together',
        'description' => 'For Notifications · Case 1, explain Commit domain state and durable outbox together with concrete evidence such as outbox, commit and connect that evidence to the decision \'How do you avoid sending order confirmation for rolled-back orders?\'.',
      ),
      1 => 
      array (
        'title' => 'Do not send under the transaction lock',
        'description' => 'For Notifications · Case 1, explain Do not send under the transaction lock with concrete evidence such as lock, send and connect that evidence to the decision \'How do you avoid sending order confirmation for rolled-back orders?\'.',
      ),
      2 => 
      array (
        'title' => 'Create one semantic notification intent',
        'description' => 'For Notifications · Case 1, explain Create one semantic notification intent with concrete evidence such as intent, unique and connect that evidence to the decision \'How do you avoid sending order confirmation for rolled-back orders?\'.',
      ),
      3 => 
      array (
        'title' => 'Test rollback and post-commit crash windows',
        'description' => 'For Notifications · Case 1, explain Test rollback and post-commit crash windows with concrete evidence such as rollback, crash and connect that evidence to the decision \'How do you avoid sending order confirmation for rolled-back orders?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Notifications · Case 1 decision',
      'scenario' => 'The team is implementing Notifications · Case 1 and must resolve this concrete requirement: How do you avoid sending order confirmation for rolled-back orders? Acceptance evidence covers Commit domain state and durable outbox together, Do not send under the transaction lock, Create one semantic notification intent, Test rollback and post-commit crash windows, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'How do you avoid sending order confirmation for rolled-back orders?',
      'decision' => 'Commit domain state and durable outbox together. Do not send under the transaction lock.',
      'outcome' => 'An observable result that satisfies the Notifications · Case 1 guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Notifications · Case 1 design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Notifications · Case 1 worked artifact',
        'purpose' => 'Inspect how the Notifications · Case 1 decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Notifications · Case 1 decision must protect.',
        ),
        'content' => 'Decision: Notifications · Case 1
Question: How do you avoid sending order confirmation for rolled-back orders?
Required guarantee: Commit domain state and durable outbox together. Do not send under the transaction lock.
Failure to prevent: The Notifications · Case 1 implementation answers \'How do you avoid sending order confirmation for rolled-back orders?\' without proving Commit domain state and durable outbox together. The result can appear correct while Test rollback and post-commit crash windows remains unverified, leaving the exact failure named by the question undetected.
Evidence: Commit domain state and durable outbox together; Do not send under the transaction lock; Create one semantic notification intent; Test rollback and post-commit crash windows',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Notifications · Case 1.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Notifications · Case 1 guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Notifications · Case 1 implementation answers \'How do you avoid sending order confirmation for rolled-back orders?\' without proving Commit domain state and durable outbox together. The result can appear correct while Test rollback and post-commit crash windows remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Notifications · Case 1 result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Notifications · Case 1 and must resolve this concrete requirement: How do you avoid sending order confirmation for rolled-back orders? Acceptance evidence covers Commit domain state and durable outbox together, Do not send under the transaction lock, Create one semantic notification intent, Test rollback and post-commit crash windows, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Notifications · Case 1 implementation answers \'How do you avoid sending order confirmation for rolled-back orders?\' without proving Commit domain state and durable outbox together. The result can appear correct while Test rollback and post-commit crash windows remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify Commit domain state and durable outbox together with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 1.',
        1 => 'Verify Do not send under the transaction lock with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 1.',
        2 => 'Verify Create one semantic notification intent with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 1.',
        3 => 'Verify Test rollback and post-commit crash windows with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 1.',
      ),
      'verification' => 
      array (
        0 => 'Verify Commit domain state and durable outbox together with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 1.',
        1 => 'Verify Do not send under the transaction lock with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 1.',
        2 => 'Verify Create one semantic notification intent with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 1.',
        3 => 'Verify Test rollback and post-commit crash windows with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 1.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Notifications · Case 1 provide when answering \'How do you avoid sending order confirmation for rolled-back orders?\'?',
        'answer' => 'Commit domain state and durable outbox together. Do not send under the transaction lock. Create one semantic notification intent.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Notifications · Case 1 decisions and evidence must be traced for \'How do you avoid sending order confirmation for rolled-back orders?\'?',
        'answer' => 'Commit domain state and durable outbox together: For Notifications · Case 1, explain Commit domain state and durable outbox together with concrete evidence such as outbox, commit and connect that evidence to the decision \'How do you avoid sending order confirmation for rolled-back orders?\'. Do not send under the transaction lock: For Notifications · Case 1, explain Do not send under the transaction lock with concrete evidence such as lock, send and connect that evidence to the decision \'How do you avoid sending order confirmation for rolled-back orders?\'. Create one semantic notification intent: For Notifications · Case 1, explain Create one semantic notification intent with concrete evidence such as intent, unique and connect that evidence to the decision \'How do you avoid sending order confirmation for rolled-back orders?\'. Test rollback and post-commit crash windows: For Notifications · Case 1, explain Test rollback and post-commit crash windows with concrete evidence such as rollback, crash and connect that evidence to the decision \'How do you avoid sending order confirmation for rolled-back orders?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Notifications · Case 1 to resolve \'How do you avoid sending order confirmation for rolled-back orders?\'?',
        'answer' => 'The team is implementing Notifications · Case 1 and must resolve this concrete requirement: How do you avoid sending order confirmation for rolled-back orders? Acceptance evidence covers Commit domain state and durable outbox together, Do not send under the transaction lock, Create one semantic notification intent, Test rollback and post-commit crash windows, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Notifications · Case 1 while answering \'How do you avoid sending order confirmation for rolled-back orders?\', and which evidence confirms recovery?',
        'answer' => 'The Notifications · Case 1 implementation answers \'How do you avoid sending order confirmation for rolled-back orders?\' without proving Commit domain state and durable outbox together. The result can appear correct while Test rollback and post-commit crash windows remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Notifications · Case 1',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Notifications · Case 1 guarantee with the simplest alternative that could answer \'How do you avoid sending order confirmation for rolled-back orders?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Notifications · Case 1, trade off Commit domain state and durable outbox together against implementation complexity and the cost of proving its evidence in production for \'How do you avoid sending order confirmation for rolled-back orders?\'.',
          1 => 'For Notifications · Case 1, trade off Do not send under the transaction lock against implementation complexity and the cost of proving its evidence in production for \'How do you avoid sending order confirmation for rolled-back orders?\'.',
          2 => 'For Notifications · Case 1, trade off Create one semantic notification intent against implementation complexity and the cost of proving its evidence in production for \'How do you avoid sending order confirmation for rolled-back orders?\'.',
          3 => 'For Notifications · Case 1, trade off Test rollback and post-commit crash windows against implementation complexity and the cost of proving its evidence in production for \'How do you avoid sending order confirmation for rolled-back orders?\'.',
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
        'term' => 'Commit domain state and durable outbox together',
        'definition' => 'For Notifications · Case 1, explain Commit domain state and durable outbox together with concrete evidence such as outbox, commit and connect that evidence to the decision \'How do you avoid sending order confirmation for rolled-back orders?\'. Evidence vocabulary: outbox, commit.',
      ),
      1 => 
      array (
        'term' => 'Do not send under the transaction lock',
        'definition' => 'For Notifications · Case 1, explain Do not send under the transaction lock with concrete evidence such as lock, send and connect that evidence to the decision \'How do you avoid sending order confirmation for rolled-back orders?\'. Evidence vocabulary: lock, send.',
      ),
      2 => 
      array (
        'term' => 'Create one semantic notification intent',
        'definition' => 'For Notifications · Case 1, explain Create one semantic notification intent with concrete evidence such as intent, unique and connect that evidence to the decision \'How do you avoid sending order confirmation for rolled-back orders?\'. Evidence vocabulary: intent, unique.',
      ),
      3 => 
      array (
        'term' => 'Test rollback and post-commit crash windows',
        'definition' => 'For Notifications · Case 1, explain Test rollback and post-commit crash windows with concrete evidence such as rollback, crash and connect that evidence to the decision \'How do you avoid sending order confirmation for rolled-back orders?\'. Evidence vocabulary: rollback, crash.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Notifications · Case 1 provide when answering \'How do you avoid sending order confirmation for rolled-back orders?\'?',
        'answer' => 'Commit domain state and durable outbox together. Do not send under the transaction lock. Create one semantic notification intent.',
      ),
      1 => 
      array (
        'question' => 'Which Notifications · Case 1 decisions and evidence must be traced for \'How do you avoid sending order confirmation for rolled-back orders?\'?',
        'answer' => 'Commit domain state and durable outbox together: For Notifications · Case 1, explain Commit domain state and durable outbox together with concrete evidence such as outbox, commit and connect that evidence to the decision \'How do you avoid sending order confirmation for rolled-back orders?\'. Do not send under the transaction lock: For Notifications · Case 1, explain Do not send under the transaction lock with concrete evidence such as lock, send and connect that evidence to the decision \'How do you avoid sending order confirmation for rolled-back orders?\'. Create one semantic notification intent: For Notifications · Case 1, explain Create one semantic notification intent with concrete evidence such as intent, unique and connect that evidence to the decision \'How do you avoid sending order confirmation for rolled-back orders?\'. Test rollback and post-commit crash windows: For Notifications · Case 1, explain Test rollback and post-commit crash windows with concrete evidence such as rollback, crash and connect that evidence to the decision \'How do you avoid sending order confirmation for rolled-back orders?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Notifications · Case 1 to resolve \'How do you avoid sending order confirmation for rolled-back orders?\'?',
        'answer' => 'The team is implementing Notifications · Case 1 and must resolve this concrete requirement: How do you avoid sending order confirmation for rolled-back orders? Acceptance evidence covers Commit domain state and durable outbox together, Do not send under the transaction lock, Create one semantic notification intent, Test rollback and post-commit crash windows, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Notifications · Case 1 while answering \'How do you avoid sending order confirmation for rolled-back orders?\', and which evidence confirms recovery?',
        'answer' => 'The Notifications · Case 1 implementation answers \'How do you avoid sending order confirmation for rolled-back orders?\' without proving Commit domain state and durable outbox together. The result can appear correct while Test rollback and post-commit crash windows remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Notifications · Case 1 and must resolve this concrete requirement: How do you avoid sending order confirmation for rolled-back orders? Acceptance evidence covers Commit domain state and durable outbox together, Do not send under the transaction lock, Create one semantic notification intent, Test rollback and post-commit crash windows, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Commit domain state and durable outbox together. Do not send under the transaction lock.',
        'constraints' => 'The Notifications · Case 1 implementation answers \'How do you avoid sending order confirmation for rolled-back orders?\' without proving Commit domain state and durable outbox together. The result can appear correct while Test rollback and post-commit crash windows remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Notifications · Case 1 implementation answers \'How do you avoid sending order confirmation for rolled-back orders?\' without proving Commit domain state and durable outbox together. The result can appear correct while Test rollback and post-commit crash windows remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Notifications · Case 1 guarantee no longer holds for the scenario.',
        'prevention' => 'Verify Commit domain state and durable outbox together with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 1.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify Test rollback and post-commit crash windows with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 1.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Notifications · Case 1 when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Notifications · Case 1 when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify Commit domain state and durable outbox together with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 1.',
      1 => 'Verify Do not send under the transaction lock with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 1.',
      2 => 'Verify Create one semantic notification intent with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 1.',
      3 => 'Verify Test rollback and post-commit crash windows with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 1.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'Commit domain state and durable outbox together',
      'description' => 'For Notifications · Case 1, explain Commit domain state and durable outbox together with concrete evidence such as outbox, commit and connect that evidence to the decision \'How do you avoid sending order confirmation for rolled-back orders?\'.',
      'terms' => 
      array (
        0 => 'outbox',
        1 => 'commit',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'outbox',
        ),
        1 => 
        array (
          0 => 'commit',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'Do not send under the transaction lock',
      'description' => 'For Notifications · Case 1, explain Do not send under the transaction lock with concrete evidence such as lock, send and connect that evidence to the decision \'How do you avoid sending order confirmation for rolled-back orders?\'.',
      'terms' => 
      array (
        0 => 'lock',
        1 => 'send',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'lock',
        ),
        1 => 
        array (
          0 => 'send',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'Create one semantic notification intent',
      'description' => 'For Notifications · Case 1, explain Create one semantic notification intent with concrete evidence such as intent, unique and connect that evidence to the decision \'How do you avoid sending order confirmation for rolled-back orders?\'.',
      'terms' => 
      array (
        0 => 'intent',
        1 => 'unique',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'intent',
        ),
        1 => 
        array (
          0 => 'unique',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'Test rollback and post-commit crash windows',
      'description' => 'For Notifications · Case 1, explain Test rollback and post-commit crash windows with concrete evidence such as rollback, crash and connect that evidence to the decision \'How do you avoid sending order confirmation for rolled-back orders?\'.',
      'terms' => 
      array (
        0 => 'rollback',
        1 => 'crash',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'rollback',
        ),
        1 => 
        array (
          0 => 'crash',
        ),
      ),
      'weight' => 1,
    ),
  ),
  'sourceKeys' => 
  array (
    0 => 'redis-docs',
    1 => 'postgresql-docs',
    2 => 'google-sre',
  ),
);
