<?php

return array (
  'legacyKey' => '6-3',
  'slug' => 'refund-workflow-3',
  'title' => 'Refund workflow',
  'position' => 3,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Refund workflow, apply it to the decision \'Design partial refunds with two concurrent refund requests against the same payment.\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Authorize the operation and compute refundable balance from trusted ledger data. Atomically reserve the amount, persist a unique refund key and call the provider idempotently.

The core idea
Model pending/succeeded/failed states, reconcile ambiguous results and prevent total refunds exceeding the captured amount under concurrency.

Treat Refund workflow as a contract at the boundary raised by this question: Design partial refunds with two concurrent refund requests against the same payment. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Refund workflow from the scenario input through the decision point to the result for \'Design partial refunds with two concurrent refund requests against the same payment.\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Refund workflow and must resolve this concrete requirement: Design partial refunds with two concurrent refund requests against the same payment. Acceptance evidence covers authorized trusted amount, atomic reserve, idempotency, reconcile totals, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Refund workflow decision answers \'Design partial refunds with two concurrent refund requests against the same payment.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Refund workflow implementation answers \'Design partial refunds with two concurrent refund requests against the same payment.\' without proving authorized trusted amount. The result can appear correct while reconcile totals remains unverified, leaving the exact failure named by the question undetected.

Correct the Refund workflow design for \'Design partial refunds with two concurrent refund requests against the same payment.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Refund workflow for \'Design partial refunds with two concurrent refund requests against the same payment.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Authorize the operation and compute refundable balance from trusted ledger data. Atomically reserve the amount, persist a unique refund key and call the provider idempotently.',
    'practical_example' => 'The team is implementing Refund workflow and must resolve this concrete requirement: Design partial refunds with two concurrent refund requests against the same payment. Acceptance evidence covers authorized trusted amount, atomic reserve, idempotency, reconcile totals, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'Design partial refunds with two concurrent refund requests against the same payment. Answer requirements: address authorized trusted amount; atomic reserve; idempotency; reconcile totals. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Authorize the operation and compute refundable balance from trusted ledger data. Atomically reserve the amount, persist a unique refund key and call the provider idempotently. Model pending/succeeded/failed states, reconcile ambiguous results and prevent total refunds exceeding the captured amount under concurrency. Authorize the operation and compute refundable balance from trusted ledger data. Atomically reserve the amount, persist a unique refund key and call the provider idempotently. The main failure to prevent is: The Refund workflow implementation answers \'Design partial refunds with two concurrent refund requests against the same payment.\' without proving authorized trusted amount. The result can appear correct while reconcile totals remains unverified, leaving the exact failure named by the question undetected. Verify authorized trusted amount with a focused assertion, state query, log, metric, or reproducible operational check for Refund workflow.',
    'code' => NULL,
    'reference_solution' => 'Authorize the operation and compute refundable balance from trusted ledger data. Atomically reserve the amount, persist a unique refund key and call the provider idempotently. Model pending/succeeded/failed states, reconcile ambiguous results and prevent total refunds exceeding the captured amount under concurrency. Authorize the operation and compute refundable balance from trusted ledger data. Atomically reserve the amount, persist a unique refund key and call the provider idempotently. The main failure to prevent is: The Refund workflow implementation answers \'Design partial refunds with two concurrent refund requests against the same payment.\' without proving authorized trusted amount. The result can appear correct while reconcile totals remains unverified, leaving the exact failure named by the question undetected. Verify authorized trusted amount with a focused assertion, state query, log, metric, or reproducible operational check for Refund workflow.',
    'common_mistake' => 'The Refund workflow implementation answers \'Design partial refunds with two concurrent refund requests against the same payment.\' without proving authorized trusted amount. The result can appear correct while reconcile totals remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Refund workflow implementation answers \'Design partial refunds with two concurrent refund requests against the same payment.\' without proving authorized trusted amount. The result can appear correct while reconcile totals remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'refund',
      1 => 'workflow',
      2 => 'authoriz',
      3 => 'ledger',
      4 => 'atomic',
      5 => 'lock',
      6 => 'idempot',
      7 => 'reconcil',
      8 => 'balance',
    ),
    'brief' => 'Authorize the operation and compute refundable balance from trusted ledger data. Atomically reserve the amount, persist a unique refund key and call the provider idempotently.',
    'definition' => 'Authorize the operation and compute refundable balance from trusted ledger data. Atomically reserve the amount, persist a unique refund key and call the provider idempotently. Model pending/succeeded/failed states, reconcile ambiguous results and prevent total refunds exceeding the captured amount under concurrency.',
    'overview' => 
    array (
      'summary' => 'Authorize the operation and compute refundable balance from trusted ledger data. Atomically reserve the amount, persist a unique refund key and call the provider idempotently.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'Design partial refunds with two concurrent refund requests against the same payment.\' can violate the Refund workflow guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Refund workflow, apply it to the decision \'Design partial refunds with two concurrent refund requests against the same payment.\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Refund workflow guarantees for \'Design partial refunds with two concurrent refund requests against the same payment.\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'authorized trusted amount',
        'explanation' => 'For Refund workflow, explain authorized trusted amount with concrete evidence such as authoriz, ledger and connect that evidence to the decision \'Design partial refunds with two concurrent refund requests against the same payment.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'atomic reserve',
        'explanation' => 'For Refund workflow, explain atomic reserve with concrete evidence such as atomic, lock and connect that evidence to the decision \'Design partial refunds with two concurrent refund requests against the same payment.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'idempotency',
        'explanation' => 'For Refund workflow, explain idempotency with concrete evidence such as idempot and connect that evidence to the decision \'Design partial refunds with two concurrent refund requests against the same payment.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'reconcile totals',
        'explanation' => 'For Refund workflow, explain reconcile totals with concrete evidence such as reconcil, balance and connect that evidence to the decision \'Design partial refunds with two concurrent refund requests against the same payment.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'Design partial refunds with two concurrent refund requests against the same payment.\', locate the first state or assumption that can violate the Refund workflow guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Model pending/succeeded/failed states, reconcile ambiguous results and prevent total refunds exceeding the captured amount under concurrency.',
          1 => 'Treat Refund workflow as a contract at the boundary raised by this question: Design partial refunds with two concurrent refund requests against the same payment. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Refund workflow from the scenario input through the decision point to the result for \'Design partial refunds with two concurrent refund requests against the same payment.\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'authorized trusted amount: For Refund workflow, explain authorized trusted amount with concrete evidence such as authoriz, ledger and connect that evidence to the decision \'Design partial refunds with two concurrent refund requests against the same payment.\'.',
          1 => 'atomic reserve: For Refund workflow, explain atomic reserve with concrete evidence such as atomic, lock and connect that evidence to the decision \'Design partial refunds with two concurrent refund requests against the same payment.\'.',
          2 => 'idempotency: For Refund workflow, explain idempotency with concrete evidence such as idempot and connect that evidence to the decision \'Design partial refunds with two concurrent refund requests against the same payment.\'.',
          3 => 'reconcile totals: For Refund workflow, explain reconcile totals with concrete evidence such as reconcil, balance and connect that evidence to the decision \'Design partial refunds with two concurrent refund requests against the same payment.\'.',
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
          0 => 'The team is implementing Refund workflow and must resolve this concrete requirement: Design partial refunds with two concurrent refund requests against the same payment. Acceptance evidence covers authorized trusted amount, atomic reserve, idempotency, reconcile totals, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Refund workflow decision answers \'Design partial refunds with two concurrent refund requests against the same payment.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'Design partial refunds with two concurrent refund requests against the same payment.\'.',
          1 => 'Decision: apply the Refund workflow rule at the component that owns the invariant.',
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
          0 => 'The Refund workflow implementation answers \'Design partial refunds with two concurrent refund requests against the same payment.\' without proving authorized trusted amount. The result can appear correct while reconcile totals remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Refund workflow design for \'Design partial refunds with two concurrent refund requests against the same payment.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Refund workflow for \'Design partial refunds with two concurrent refund requests against the same payment.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify authorized trusted amount with a focused assertion, state query, log, metric, or reproducible operational check for Refund workflow.',
          1 => 'Verify atomic reserve with a focused assertion, state query, log, metric, or reproducible operational check for Refund workflow.',
          2 => 'Verify idempotency with a focused assertion, state query, log, metric, or reproducible operational check for Refund workflow.',
          3 => 'Verify reconcile totals with a focused assertion, state query, log, metric, or reproducible operational check for Refund workflow.',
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
        'title' => 'authorized trusted amount',
        'description' => 'For Refund workflow, explain authorized trusted amount with concrete evidence such as authoriz, ledger and connect that evidence to the decision \'Design partial refunds with two concurrent refund requests against the same payment.\'.',
      ),
      1 => 
      array (
        'title' => 'atomic reserve',
        'description' => 'For Refund workflow, explain atomic reserve with concrete evidence such as atomic, lock and connect that evidence to the decision \'Design partial refunds with two concurrent refund requests against the same payment.\'.',
      ),
      2 => 
      array (
        'title' => 'idempotency',
        'description' => 'For Refund workflow, explain idempotency with concrete evidence such as idempot and connect that evidence to the decision \'Design partial refunds with two concurrent refund requests against the same payment.\'.',
      ),
      3 => 
      array (
        'title' => 'reconcile totals',
        'description' => 'For Refund workflow, explain reconcile totals with concrete evidence such as reconcil, balance and connect that evidence to the decision \'Design partial refunds with two concurrent refund requests against the same payment.\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Refund workflow decision',
      'scenario' => 'The team is implementing Refund workflow and must resolve this concrete requirement: Design partial refunds with two concurrent refund requests against the same payment. Acceptance evidence covers authorized trusted amount, atomic reserve, idempotency, reconcile totals, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'Design partial refunds with two concurrent refund requests against the same payment.',
      'decision' => 'Authorize the operation and compute refundable balance from trusted ledger data. Atomically reserve the amount, persist a unique refund key and call the provider idempotently.',
      'outcome' => 'An observable result that satisfies the Refund workflow guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Refund workflow design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Refund workflow worked artifact',
        'purpose' => 'Inspect how the Refund workflow decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Refund workflow decision must protect.',
        ),
        'content' => 'Decision: Refund workflow
Question: Design partial refunds with two concurrent refund requests against the same payment.
Required guarantee: Authorize the operation and compute refundable balance from trusted ledger data. Atomically reserve the amount, persist a unique refund key and call the provider idempotently.
Failure to prevent: The Refund workflow implementation answers \'Design partial refunds with two concurrent refund requests against the same payment.\' without proving authorized trusted amount. The result can appear correct while reconcile totals remains unverified, leaving the exact failure named by the question undetected.
Evidence: authorized trusted amount; atomic reserve; idempotency; reconcile totals',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Refund workflow.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Refund workflow guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Refund workflow implementation answers \'Design partial refunds with two concurrent refund requests against the same payment.\' without proving authorized trusted amount. The result can appear correct while reconcile totals remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Refund workflow result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Refund workflow and must resolve this concrete requirement: Design partial refunds with two concurrent refund requests against the same payment. Acceptance evidence covers authorized trusted amount, atomic reserve, idempotency, reconcile totals, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Refund workflow implementation answers \'Design partial refunds with two concurrent refund requests against the same payment.\' without proving authorized trusted amount. The result can appear correct while reconcile totals remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify authorized trusted amount with a focused assertion, state query, log, metric, or reproducible operational check for Refund workflow.',
        1 => 'Verify atomic reserve with a focused assertion, state query, log, metric, or reproducible operational check for Refund workflow.',
        2 => 'Verify idempotency with a focused assertion, state query, log, metric, or reproducible operational check for Refund workflow.',
        3 => 'Verify reconcile totals with a focused assertion, state query, log, metric, or reproducible operational check for Refund workflow.',
      ),
      'verification' => 
      array (
        0 => 'Verify authorized trusted amount with a focused assertion, state query, log, metric, or reproducible operational check for Refund workflow.',
        1 => 'Verify atomic reserve with a focused assertion, state query, log, metric, or reproducible operational check for Refund workflow.',
        2 => 'Verify idempotency with a focused assertion, state query, log, metric, or reproducible operational check for Refund workflow.',
        3 => 'Verify reconcile totals with a focused assertion, state query, log, metric, or reproducible operational check for Refund workflow.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Refund workflow provide when answering \'Design partial refunds with two concurrent refund requests against the same payment.\'?',
        'answer' => 'Authorize the operation and compute refundable balance from trusted ledger data. Atomically reserve the amount, persist a unique refund key and call the provider idempotently. Model pending/succeeded/failed states, reconcile ambiguous results and prevent total refunds exceeding the captured amount under concurrency.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Refund workflow decisions and evidence must be traced for \'Design partial refunds with two concurrent refund requests against the same payment.\'?',
        'answer' => 'authorized trusted amount: For Refund workflow, explain authorized trusted amount with concrete evidence such as authoriz, ledger and connect that evidence to the decision \'Design partial refunds with two concurrent refund requests against the same payment.\'. atomic reserve: For Refund workflow, explain atomic reserve with concrete evidence such as atomic, lock and connect that evidence to the decision \'Design partial refunds with two concurrent refund requests against the same payment.\'. idempotency: For Refund workflow, explain idempotency with concrete evidence such as idempot and connect that evidence to the decision \'Design partial refunds with two concurrent refund requests against the same payment.\'. reconcile totals: For Refund workflow, explain reconcile totals with concrete evidence such as reconcil, balance and connect that evidence to the decision \'Design partial refunds with two concurrent refund requests against the same payment.\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Refund workflow to resolve \'Design partial refunds with two concurrent refund requests against the same payment.\'?',
        'answer' => 'The team is implementing Refund workflow and must resolve this concrete requirement: Design partial refunds with two concurrent refund requests against the same payment. Acceptance evidence covers authorized trusted amount, atomic reserve, idempotency, reconcile totals, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Refund workflow while answering \'Design partial refunds with two concurrent refund requests against the same payment.\', and which evidence confirms recovery?',
        'answer' => 'The Refund workflow implementation answers \'Design partial refunds with two concurrent refund requests against the same payment.\' without proving authorized trusted amount. The result can appear correct while reconcile totals remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Refund workflow',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Refund workflow guarantee with the simplest alternative that could answer \'Design partial refunds with two concurrent refund requests against the same payment.\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Refund workflow, trade off authorized trusted amount against implementation complexity and the cost of proving its evidence in production for \'Design partial refunds with two concurrent refund requests against the same payment.\'.',
          1 => 'For Refund workflow, trade off atomic reserve against implementation complexity and the cost of proving its evidence in production for \'Design partial refunds with two concurrent refund requests against the same payment.\'.',
          2 => 'For Refund workflow, trade off idempotency against implementation complexity and the cost of proving its evidence in production for \'Design partial refunds with two concurrent refund requests against the same payment.\'.',
          3 => 'For Refund workflow, trade off reconcile totals against implementation complexity and the cost of proving its evidence in production for \'Design partial refunds with two concurrent refund requests against the same payment.\'.',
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
        'term' => 'authorized trusted amount',
        'definition' => 'For Refund workflow, explain authorized trusted amount with concrete evidence such as authoriz, ledger and connect that evidence to the decision \'Design partial refunds with two concurrent refund requests against the same payment.\'. Evidence vocabulary: authoriz, ledger.',
      ),
      1 => 
      array (
        'term' => 'atomic reserve',
        'definition' => 'For Refund workflow, explain atomic reserve with concrete evidence such as atomic, lock and connect that evidence to the decision \'Design partial refunds with two concurrent refund requests against the same payment.\'. Evidence vocabulary: atomic, lock.',
      ),
      2 => 
      array (
        'term' => 'idempotency',
        'definition' => 'For Refund workflow, explain idempotency with concrete evidence such as idempot and connect that evidence to the decision \'Design partial refunds with two concurrent refund requests against the same payment.\'. Evidence vocabulary: idempot.',
      ),
      3 => 
      array (
        'term' => 'reconcile totals',
        'definition' => 'For Refund workflow, explain reconcile totals with concrete evidence such as reconcil, balance and connect that evidence to the decision \'Design partial refunds with two concurrent refund requests against the same payment.\'. Evidence vocabulary: reconcil, balance.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Refund workflow provide when answering \'Design partial refunds with two concurrent refund requests against the same payment.\'?',
        'answer' => 'Authorize the operation and compute refundable balance from trusted ledger data. Atomically reserve the amount, persist a unique refund key and call the provider idempotently. Model pending/succeeded/failed states, reconcile ambiguous results and prevent total refunds exceeding the captured amount under concurrency.',
      ),
      1 => 
      array (
        'question' => 'Which Refund workflow decisions and evidence must be traced for \'Design partial refunds with two concurrent refund requests against the same payment.\'?',
        'answer' => 'authorized trusted amount: For Refund workflow, explain authorized trusted amount with concrete evidence such as authoriz, ledger and connect that evidence to the decision \'Design partial refunds with two concurrent refund requests against the same payment.\'. atomic reserve: For Refund workflow, explain atomic reserve with concrete evidence such as atomic, lock and connect that evidence to the decision \'Design partial refunds with two concurrent refund requests against the same payment.\'. idempotency: For Refund workflow, explain idempotency with concrete evidence such as idempot and connect that evidence to the decision \'Design partial refunds with two concurrent refund requests against the same payment.\'. reconcile totals: For Refund workflow, explain reconcile totals with concrete evidence such as reconcil, balance and connect that evidence to the decision \'Design partial refunds with two concurrent refund requests against the same payment.\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Refund workflow to resolve \'Design partial refunds with two concurrent refund requests against the same payment.\'?',
        'answer' => 'The team is implementing Refund workflow and must resolve this concrete requirement: Design partial refunds with two concurrent refund requests against the same payment. Acceptance evidence covers authorized trusted amount, atomic reserve, idempotency, reconcile totals, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Refund workflow while answering \'Design partial refunds with two concurrent refund requests against the same payment.\', and which evidence confirms recovery?',
        'answer' => 'The Refund workflow implementation answers \'Design partial refunds with two concurrent refund requests against the same payment.\' without proving authorized trusted amount. The result can appear correct while reconcile totals remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Refund workflow and must resolve this concrete requirement: Design partial refunds with two concurrent refund requests against the same payment. Acceptance evidence covers authorized trusted amount, atomic reserve, idempotency, reconcile totals, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Authorize the operation and compute refundable balance from trusted ledger data. Atomically reserve the amount, persist a unique refund key and call the provider idempotently.',
        'constraints' => 'The Refund workflow implementation answers \'Design partial refunds with two concurrent refund requests against the same payment.\' without proving authorized trusted amount. The result can appear correct while reconcile totals remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Refund workflow implementation answers \'Design partial refunds with two concurrent refund requests against the same payment.\' without proving authorized trusted amount. The result can appear correct while reconcile totals remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Refund workflow guarantee no longer holds for the scenario.',
        'prevention' => 'Verify authorized trusted amount with a focused assertion, state query, log, metric, or reproducible operational check for Refund workflow.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify reconcile totals with a focused assertion, state query, log, metric, or reproducible operational check for Refund workflow.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Refund workflow when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Refund workflow when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify authorized trusted amount with a focused assertion, state query, log, metric, or reproducible operational check for Refund workflow.',
      1 => 'Verify atomic reserve with a focused assertion, state query, log, metric, or reproducible operational check for Refund workflow.',
      2 => 'Verify idempotency with a focused assertion, state query, log, metric, or reproducible operational check for Refund workflow.',
      3 => 'Verify reconcile totals with a focused assertion, state query, log, metric, or reproducible operational check for Refund workflow.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'authorized trusted amount',
      'description' => 'For Refund workflow, explain authorized trusted amount with concrete evidence such as authoriz, ledger and connect that evidence to the decision \'Design partial refunds with two concurrent refund requests against the same payment.\'.',
      'terms' => 
      array (
        0 => 'authoriz',
        1 => 'ledger',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'authoriz',
        ),
        1 => 
        array (
          0 => 'ledger',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'atomic reserve',
      'description' => 'For Refund workflow, explain atomic reserve with concrete evidence such as atomic, lock and connect that evidence to the decision \'Design partial refunds with two concurrent refund requests against the same payment.\'.',
      'terms' => 
      array (
        0 => 'atomic',
        1 => 'lock',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'atomic',
        ),
        1 => 
        array (
          0 => 'lock',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'idempotency',
      'description' => 'For Refund workflow, explain idempotency with concrete evidence such as idempot and connect that evidence to the decision \'Design partial refunds with two concurrent refund requests against the same payment.\'.',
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
      'label' => 'reconcile totals',
      'description' => 'For Refund workflow, explain reconcile totals with concrete evidence such as reconcil, balance and connect that evidence to the decision \'Design partial refunds with two concurrent refund requests against the same payment.\'.',
      'terms' => 
      array (
        0 => 'reconcil',
        1 => 'balance',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'reconcil',
        ),
        1 => 
        array (
          0 => 'balance',
        ),
      ),
      'weight' => 1,
    ),
  ),
  'sourceKeys' => 
  array (
    0 => 'http-semantics',
    1 => 'google-sre',
    2 => 'software-engineering-google',
  ),
);
