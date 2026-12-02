<?php

return array (
  'legacyKey' => '20-5',
  'slug' => 'transactions-and-external-effects-5',
  'title' => 'Transactions and external effects',
  'position' => 5,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Transactions and external effects, apply it to the decision \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Keep local invariants in one short transaction and publish durable intent via an outbox when required. Execute external effects idempotently with retries and reconciliation; use compensating actions for multi-step workflows rather than pretending rollback can reverse a sent email or captured payment.

The core idea
Verification and rubric coverage: - local scope: local, transaction.

Treat Transactions and external effects as a contract at the boundary raised by this question: Why can a DB rollback not undo an email or third-party charge? How do you coordinate them? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Transactions and external effects from the scenario input through the decision point to the result for \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Transactions and external effects and must resolve this concrete requirement: Why can a DB rollback not undo an email or third-party charge? How do you coordinate them? Acceptance evidence covers local scope, outbox, idempotent retries, compensation, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Transactions and external effects decision answers \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Transactions and external effects implementation answers \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\' without proving local scope. The result can appear correct while compensation remains unverified, leaving the exact failure named by the question undetected.

Correct the Transactions and external effects design for \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Transactions and external effects for \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Keep local invariants in one short transaction and publish durable intent via an outbox when required. Execute external effects idempotently with retries and reconciliation; use compensating actions for multi-step workflows rather than pretending rollback can reverse a sent email or captured payment.',
    'practical_example' => 'The team is implementing Transactions and external effects and must resolve this concrete requirement: Why can a DB rollback not undo an email or third-party charge? How do you coordinate them? Acceptance evidence covers local scope, outbox, idempotent retries, compensation, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them? Answer requirements: address local scope; outbox; idempotent retries; compensation. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Keep local invariants in one short transaction and publish durable intent via an outbox when required. Execute external effects idempotently with retries and reconciliation; use compensating actions for multi-step workflows rather than pretending rollback can reverse a sent email or captured payment. Verification and rubric coverage: - local scope: local, transaction. Keep local invariants in one short transaction and publish durable intent via an outbox when required. Execute external effects idempotently with retries and reconciliation; use compensating actions for multi-step workflows rather than pretending rollback can reverse a sent email or captured payment. The main failure to prevent is: The Transactions and external effects implementation answers \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\' without proving local scope. The result can appear correct while compensation remains unverified, leaving the exact failure named by the question undetected. Verify local scope with a focused assertion, state query, log, metric, or reproducible operational check for Transactions and external effects.',
    'code' => NULL,
    'reference_solution' => 'Keep local invariants in one short transaction and publish durable intent via an outbox when required. Execute external effects idempotently with retries and reconciliation; use compensating actions for multi-step workflows rather than pretending rollback can reverse a sent email or captured payment. Verification and rubric coverage: - local scope: local, transaction. Keep local invariants in one short transaction and publish durable intent via an outbox when required. Execute external effects idempotently with retries and reconciliation; use compensating actions for multi-step workflows rather than pretending rollback can reverse a sent email or captured payment. The main failure to prevent is: The Transactions and external effects implementation answers \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\' without proving local scope. The result can appear correct while compensation remains unverified, leaving the exact failure named by the question undetected. Verify local scope with a focused assertion, state query, log, metric, or reproducible operational check for Transactions and external effects.',
    'common_mistake' => 'The Transactions and external effects implementation answers \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\' without proving local scope. The result can appear correct while compensation remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Transactions and external effects implementation answers \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\' without proving local scope. The result can appear correct while compensation remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'transactions',
      1 => 'and',
      2 => 'external',
      3 => 'effects',
      4 => 'local',
      5 => 'transaction',
      6 => 'outbox',
      7 => 'idempot',
      8 => 'compensat',
      9 => 'reconcil',
    ),
    'brief' => 'Keep local invariants in one short transaction and publish durable intent via an outbox when required. Execute external effects idempotently with retries and reconciliation; use compensating actions for multi-step workflows rather than pretending rollback can reverse a sent email or captured payment.',
    'definition' => 'Keep local invariants in one short transaction and publish durable intent via an outbox when required. Execute external effects idempotently with retries and reconciliation; use compensating actions for multi-step workflows rather than pretending rollback can reverse a sent email or captured payment. Verification and rubric coverage: - local scope: local, transaction.',
    'overview' => 
    array (
      'summary' => 'Keep local invariants in one short transaction and publish durable intent via an outbox when required. Execute external effects idempotently with retries and reconciliation; use compensating actions for multi-step workflows rather than pretending rollback can reverse a sent email or captured payment.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\' can violate the Transactions and external effects guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Transactions and external effects, apply it to the decision \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Transactions and external effects guarantees for \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'local scope',
        'explanation' => 'For Transactions and external effects, explain local scope with concrete evidence such as local, transaction and connect that evidence to the decision \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'outbox',
        'explanation' => 'For Transactions and external effects, explain outbox with concrete evidence such as outbox and connect that evidence to the decision \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'idempotent retries',
        'explanation' => 'For Transactions and external effects, explain idempotent retries with concrete evidence such as idempot and connect that evidence to the decision \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'compensation',
        'explanation' => 'For Transactions and external effects, explain compensation with concrete evidence such as compensat, reconcil and connect that evidence to the decision \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\', locate the first state or assumption that can violate the Transactions and external effects guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Verification and rubric coverage: - local scope: local, transaction.',
          1 => 'Treat Transactions and external effects as a contract at the boundary raised by this question: Why can a DB rollback not undo an email or third-party charge? How do you coordinate them? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Transactions and external effects from the scenario input through the decision point to the result for \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'local scope: For Transactions and external effects, explain local scope with concrete evidence such as local, transaction and connect that evidence to the decision \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\'.',
          1 => 'outbox: For Transactions and external effects, explain outbox with concrete evidence such as outbox and connect that evidence to the decision \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\'.',
          2 => 'idempotent retries: For Transactions and external effects, explain idempotent retries with concrete evidence such as idempot and connect that evidence to the decision \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\'.',
          3 => 'compensation: For Transactions and external effects, explain compensation with concrete evidence such as compensat, reconcil and connect that evidence to the decision \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\'.',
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
          0 => 'The team is implementing Transactions and external effects and must resolve this concrete requirement: Why can a DB rollback not undo an email or third-party charge? How do you coordinate them? Acceptance evidence covers local scope, outbox, idempotent retries, compensation, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Transactions and external effects decision answers \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\'.',
          1 => 'Decision: apply the Transactions and external effects rule at the component that owns the invariant.',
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
          0 => 'The Transactions and external effects implementation answers \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\' without proving local scope. The result can appear correct while compensation remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Transactions and external effects design for \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Transactions and external effects for \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify local scope with a focused assertion, state query, log, metric, or reproducible operational check for Transactions and external effects.',
          1 => 'Verify outbox with a focused assertion, state query, log, metric, or reproducible operational check for Transactions and external effects.',
          2 => 'Verify idempotent retries with a focused assertion, state query, log, metric, or reproducible operational check for Transactions and external effects.',
          3 => 'Verify compensation with a focused assertion, state query, log, metric, or reproducible operational check for Transactions and external effects.',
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
        'title' => 'local scope',
        'description' => 'For Transactions and external effects, explain local scope with concrete evidence such as local, transaction and connect that evidence to the decision \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\'.',
      ),
      1 => 
      array (
        'title' => 'outbox',
        'description' => 'For Transactions and external effects, explain outbox with concrete evidence such as outbox and connect that evidence to the decision \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\'.',
      ),
      2 => 
      array (
        'title' => 'idempotent retries',
        'description' => 'For Transactions and external effects, explain idempotent retries with concrete evidence such as idempot and connect that evidence to the decision \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\'.',
      ),
      3 => 
      array (
        'title' => 'compensation',
        'description' => 'For Transactions and external effects, explain compensation with concrete evidence such as compensat, reconcil and connect that evidence to the decision \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Transactions and external effects decision',
      'scenario' => 'The team is implementing Transactions and external effects and must resolve this concrete requirement: Why can a DB rollback not undo an email or third-party charge? How do you coordinate them? Acceptance evidence covers local scope, outbox, idempotent retries, compensation, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?',
      'decision' => 'Keep local invariants in one short transaction and publish durable intent via an outbox when required. Execute external effects idempotently with retries and reconciliation; use compensating actions for multi-step workflows rather than pretending rollback can reverse a sent email or captured payment.',
      'outcome' => 'An observable result that satisfies the Transactions and external effects guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Transactions and external effects design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Transactions and external effects worked artifact',
        'purpose' => 'Inspect how the Transactions and external effects decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Transactions and external effects decision must protect.',
        ),
        'content' => 'Decision: Transactions and external effects
Question: Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?
Required guarantee: Keep local invariants in one short transaction and publish durable intent via an outbox when required. Execute external effects idempotently with retries and reconciliation; use compensating actions for multi-step workflows rather than pretending rollback can reverse a sent email or captured payment.
Failure to prevent: The Transactions and external effects implementation answers \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\' without proving local scope. The result can appear correct while compensation remains unverified, leaving the exact failure named by the question undetected.
Evidence: local scope; outbox; idempotent retries; compensation',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Transactions and external effects.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Transactions and external effects guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Transactions and external effects implementation answers \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\' without proving local scope. The result can appear correct while compensation remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Transactions and external effects result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Transactions and external effects and must resolve this concrete requirement: Why can a DB rollback not undo an email or third-party charge? How do you coordinate them? Acceptance evidence covers local scope, outbox, idempotent retries, compensation, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Transactions and external effects implementation answers \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\' without proving local scope. The result can appear correct while compensation remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify local scope with a focused assertion, state query, log, metric, or reproducible operational check for Transactions and external effects.',
        1 => 'Verify outbox with a focused assertion, state query, log, metric, or reproducible operational check for Transactions and external effects.',
        2 => 'Verify idempotent retries with a focused assertion, state query, log, metric, or reproducible operational check for Transactions and external effects.',
        3 => 'Verify compensation with a focused assertion, state query, log, metric, or reproducible operational check for Transactions and external effects.',
      ),
      'verification' => 
      array (
        0 => 'Verify local scope with a focused assertion, state query, log, metric, or reproducible operational check for Transactions and external effects.',
        1 => 'Verify outbox with a focused assertion, state query, log, metric, or reproducible operational check for Transactions and external effects.',
        2 => 'Verify idempotent retries with a focused assertion, state query, log, metric, or reproducible operational check for Transactions and external effects.',
        3 => 'Verify compensation with a focused assertion, state query, log, metric, or reproducible operational check for Transactions and external effects.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Transactions and external effects provide when answering \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\'?',
        'answer' => 'Keep local invariants in one short transaction and publish durable intent via an outbox when required. Execute external effects idempotently with retries and reconciliation; use compensating actions for multi-step workflows rather than pretending rollback can reverse a sent email or captured payment. Verification and rubric coverage: - local scope: local, transaction.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Transactions and external effects decisions and evidence must be traced for \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\'?',
        'answer' => 'local scope: For Transactions and external effects, explain local scope with concrete evidence such as local, transaction and connect that evidence to the decision \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\'. outbox: For Transactions and external effects, explain outbox with concrete evidence such as outbox and connect that evidence to the decision \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\'. idempotent retries: For Transactions and external effects, explain idempotent retries with concrete evidence such as idempot and connect that evidence to the decision \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\'. compensation: For Transactions and external effects, explain compensation with concrete evidence such as compensat, reconcil and connect that evidence to the decision \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Transactions and external effects to resolve \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\'?',
        'answer' => 'The team is implementing Transactions and external effects and must resolve this concrete requirement: Why can a DB rollback not undo an email or third-party charge? How do you coordinate them? Acceptance evidence covers local scope, outbox, idempotent retries, compensation, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Transactions and external effects while answering \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\', and which evidence confirms recovery?',
        'answer' => 'The Transactions and external effects implementation answers \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\' without proving local scope. The result can appear correct while compensation remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Transactions and external effects',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Transactions and external effects guarantee with the simplest alternative that could answer \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Transactions and external effects, trade off local scope against implementation complexity and the cost of proving its evidence in production for \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\'.',
          1 => 'For Transactions and external effects, trade off outbox against implementation complexity and the cost of proving its evidence in production for \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\'.',
          2 => 'For Transactions and external effects, trade off idempotent retries against implementation complexity and the cost of proving its evidence in production for \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\'.',
          3 => 'For Transactions and external effects, trade off compensation against implementation complexity and the cost of proving its evidence in production for \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\'.',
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
        'term' => 'local scope',
        'definition' => 'For Transactions and external effects, explain local scope with concrete evidence such as local, transaction and connect that evidence to the decision \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\'. Evidence vocabulary: local, transaction.',
      ),
      1 => 
      array (
        'term' => 'outbox',
        'definition' => 'For Transactions and external effects, explain outbox with concrete evidence such as outbox and connect that evidence to the decision \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\'. Evidence vocabulary: outbox.',
      ),
      2 => 
      array (
        'term' => 'idempotent retries',
        'definition' => 'For Transactions and external effects, explain idempotent retries with concrete evidence such as idempot and connect that evidence to the decision \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\'. Evidence vocabulary: idempot.',
      ),
      3 => 
      array (
        'term' => 'compensation',
        'definition' => 'For Transactions and external effects, explain compensation with concrete evidence such as compensat, reconcil and connect that evidence to the decision \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\'. Evidence vocabulary: compensat, reconcil.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Transactions and external effects provide when answering \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\'?',
        'answer' => 'Keep local invariants in one short transaction and publish durable intent via an outbox when required. Execute external effects idempotently with retries and reconciliation; use compensating actions for multi-step workflows rather than pretending rollback can reverse a sent email or captured payment. Verification and rubric coverage: - local scope: local, transaction.',
      ),
      1 => 
      array (
        'question' => 'Which Transactions and external effects decisions and evidence must be traced for \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\'?',
        'answer' => 'local scope: For Transactions and external effects, explain local scope with concrete evidence such as local, transaction and connect that evidence to the decision \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\'. outbox: For Transactions and external effects, explain outbox with concrete evidence such as outbox and connect that evidence to the decision \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\'. idempotent retries: For Transactions and external effects, explain idempotent retries with concrete evidence such as idempot and connect that evidence to the decision \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\'. compensation: For Transactions and external effects, explain compensation with concrete evidence such as compensat, reconcil and connect that evidence to the decision \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Transactions and external effects to resolve \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\'?',
        'answer' => 'The team is implementing Transactions and external effects and must resolve this concrete requirement: Why can a DB rollback not undo an email or third-party charge? How do you coordinate them? Acceptance evidence covers local scope, outbox, idempotent retries, compensation, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Transactions and external effects while answering \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\', and which evidence confirms recovery?',
        'answer' => 'The Transactions and external effects implementation answers \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\' without proving local scope. The result can appear correct while compensation remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Transactions and external effects and must resolve this concrete requirement: Why can a DB rollback not undo an email or third-party charge? How do you coordinate them? Acceptance evidence covers local scope, outbox, idempotent retries, compensation, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Keep local invariants in one short transaction and publish durable intent via an outbox when required. Execute external effects idempotently with retries and reconciliation; use compensating actions for multi-step workflows rather than pretending rollback can reverse a sent email or captured payment.',
        'constraints' => 'The Transactions and external effects implementation answers \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\' without proving local scope. The result can appear correct while compensation remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Transactions and external effects implementation answers \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\' without proving local scope. The result can appear correct while compensation remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Transactions and external effects guarantee no longer holds for the scenario.',
        'prevention' => 'Verify local scope with a focused assertion, state query, log, metric, or reproducible operational check for Transactions and external effects.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify compensation with a focused assertion, state query, log, metric, or reproducible operational check for Transactions and external effects.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Transactions and external effects when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Transactions and external effects when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify local scope with a focused assertion, state query, log, metric, or reproducible operational check for Transactions and external effects.',
      1 => 'Verify outbox with a focused assertion, state query, log, metric, or reproducible operational check for Transactions and external effects.',
      2 => 'Verify idempotent retries with a focused assertion, state query, log, metric, or reproducible operational check for Transactions and external effects.',
      3 => 'Verify compensation with a focused assertion, state query, log, metric, or reproducible operational check for Transactions and external effects.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'local scope',
      'description' => 'For Transactions and external effects, explain local scope with concrete evidence such as local, transaction and connect that evidence to the decision \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\'.',
      'terms' => 
      array (
        0 => 'local',
        1 => 'transaction',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'local',
        ),
        1 => 
        array (
          0 => 'transaction',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'outbox',
      'description' => 'For Transactions and external effects, explain outbox with concrete evidence such as outbox and connect that evidence to the decision \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\'.',
      'terms' => 
      array (
        0 => 'outbox',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'outbox',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'idempotent retries',
      'description' => 'For Transactions and external effects, explain idempotent retries with concrete evidence such as idempot and connect that evidence to the decision \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\'.',
      'terms' => 
      array (
        0 => 'idempot',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'idempot',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'compensation',
      'description' => 'For Transactions and external effects, explain compensation with concrete evidence such as compensat, reconcil and connect that evidence to the decision \'Why can a DB rollback not undo an email or third-party charge? How do you coordinate them?\'.',
      'terms' => 
      array (
        0 => 'compensat',
        1 => 'reconcil',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'compensat',
        ),
        1 => 
        array (
          0 => 'reconcil',
        ),
      ),
      'weight' => 1,
    ),
  ),
  'sourceKeys' => 
  array (
    0 => 'postgresql-docs',
    1 => 'google-sre',
    2 => 'github-actions',
  ),
);
