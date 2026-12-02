<?php

return array (
  'legacyKey' => '2-7',
  'slug' => 'contract-evolution-7',
  'title' => 'Contract evolution',
  'position' => 7,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Contract evolution, apply it to the decision \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Model optional capabilities with a separate RefundGateway contract or an explicit supported-operation result and migration plan. Update consumers to require the capability they need, preserve existing charge semantics and run contract tests across implementations.

The core idea
Do not silently add an unsupported method with a fake success result.

Treat Contract evolution as a contract at the boundary raised by this question: You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Contract evolution from the scenario input through the decision point to the result for \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Contract evolution and must resolve this concrete requirement: You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways? Acceptance evidence covers capability interface, migration, consumer requirement, contract tests, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Contract evolution decision answers \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Contract evolution implementation answers \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\' without proving capability interface. The result can appear correct while contract tests remains unverified, leaving the exact failure named by the question undetected.

Correct the Contract evolution design for \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Contract evolution for \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Model optional capabilities with a separate RefundGateway contract or an explicit supported-operation result and migration plan. Update consumers to require the capability they need, preserve existing charge semantics and run contract tests across implementations.',
    'practical_example' => 'The team is implementing Contract evolution and must resolve this concrete requirement: You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways? Acceptance evidence covers capability interface, migration, consumer requirement, contract tests, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways? Answer requirements: address capability interface; migration; consumer requirement; contract tests. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Model optional capabilities with a separate RefundGateway contract or an explicit supported-operation result and migration plan. Update consumers to require the capability they need, preserve existing charge semantics and run contract tests across implementations. Do not silently add an unsupported method with a fake success result. Model optional capabilities with a separate RefundGateway contract or an explicit supported-operation result and migration plan. Update consumers to require the capability they need, preserve existing charge semantics and run contract tests across implementations. The main failure to prevent is: The Contract evolution implementation answers \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\' without proving capability interface. The result can appear correct while contract tests remains unverified, leaving the exact failure named by the question undetected. Verify capability interface with a focused assertion, state query, log, metric, or reproducible operational check for Contract evolution.',
    'code' => NULL,
    'reference_solution' => 'Model optional capabilities with a separate RefundGateway contract or an explicit supported-operation result and migration plan. Update consumers to require the capability they need, preserve existing charge semantics and run contract tests across implementations. Do not silently add an unsupported method with a fake success result. Model optional capabilities with a separate RefundGateway contract or an explicit supported-operation result and migration plan. Update consumers to require the capability they need, preserve existing charge semantics and run contract tests across implementations. The main failure to prevent is: The Contract evolution implementation answers \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\' without proving capability interface. The result can appear correct while contract tests remains unverified, leaving the exact failure named by the question undetected. Verify capability interface with a focused assertion, state query, log, metric, or reproducible operational check for Contract evolution.',
    'common_mistake' => 'The Contract evolution implementation answers \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\' without proving capability interface. The result can appear correct while contract tests remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Contract evolution implementation answers \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\' without proving capability interface. The result can appear correct while contract tests remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'contract',
      1 => 'evolution',
      2 => 'capabil',
      3 => 'refundgateway',
      4 => 'migrat',
      5 => 'consumer',
      6 => 'require',
      7 => 'test',
    ),
    'brief' => 'Model optional capabilities with a separate RefundGateway contract or an explicit supported-operation result and migration plan. Update consumers to require the capability they need, preserve existing charge semantics and run contract tests across implementations.',
    'definition' => 'Model optional capabilities with a separate RefundGateway contract or an explicit supported-operation result and migration plan. Update consumers to require the capability they need, preserve existing charge semantics and run contract tests across implementations. Do not silently add an unsupported method with a fake success result.',
    'overview' => 
    array (
      'summary' => 'Model optional capabilities with a separate RefundGateway contract or an explicit supported-operation result and migration plan. Update consumers to require the capability they need, preserve existing charge semantics and run contract tests across implementations.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\' can violate the Contract evolution guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Contract evolution, apply it to the decision \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Contract evolution guarantees for \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'capability interface',
        'explanation' => 'For Contract evolution, explain capability interface with concrete evidence such as capabil, refundgateway and connect that evidence to the decision \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'migration',
        'explanation' => 'For Contract evolution, explain migration with concrete evidence such as migrat and connect that evidence to the decision \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'consumer requirement',
        'explanation' => 'For Contract evolution, explain consumer requirement with concrete evidence such as consumer, require and connect that evidence to the decision \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'contract tests',
        'explanation' => 'For Contract evolution, explain contract tests with concrete evidence such as test and connect that evidence to the decision \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\', locate the first state or assumption that can violate the Contract evolution guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Do not silently add an unsupported method with a fake success result.',
          1 => 'Treat Contract evolution as a contract at the boundary raised by this question: You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Contract evolution from the scenario input through the decision point to the result for \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'capability interface: For Contract evolution, explain capability interface with concrete evidence such as capabil, refundgateway and connect that evidence to the decision \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\'.',
          1 => 'migration: For Contract evolution, explain migration with concrete evidence such as migrat and connect that evidence to the decision \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\'.',
          2 => 'consumer requirement: For Contract evolution, explain consumer requirement with concrete evidence such as consumer, require and connect that evidence to the decision \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\'.',
          3 => 'contract tests: For Contract evolution, explain contract tests with concrete evidence such as test and connect that evidence to the decision \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\'.',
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
          0 => 'The team is implementing Contract evolution and must resolve this concrete requirement: You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways? Acceptance evidence covers capability interface, migration, consumer requirement, contract tests, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Contract evolution decision answers \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\'.',
          1 => 'Decision: apply the Contract evolution rule at the component that owns the invariant.',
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
          0 => 'The Contract evolution implementation answers \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\' without proving capability interface. The result can appear correct while contract tests remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Contract evolution design for \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Contract evolution for \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify capability interface with a focused assertion, state query, log, metric, or reproducible operational check for Contract evolution.',
          1 => 'Verify migration with a focused assertion, state query, log, metric, or reproducible operational check for Contract evolution.',
          2 => 'Verify consumer requirement with a focused assertion, state query, log, metric, or reproducible operational check for Contract evolution.',
          3 => 'Verify contract tests with a focused assertion, state query, log, metric, or reproducible operational check for Contract evolution.',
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
        'title' => 'capability interface',
        'description' => 'For Contract evolution, explain capability interface with concrete evidence such as capabil, refundgateway and connect that evidence to the decision \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\'.',
      ),
      1 => 
      array (
        'title' => 'migration',
        'description' => 'For Contract evolution, explain migration with concrete evidence such as migrat and connect that evidence to the decision \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\'.',
      ),
      2 => 
      array (
        'title' => 'consumer requirement',
        'description' => 'For Contract evolution, explain consumer requirement with concrete evidence such as consumer, require and connect that evidence to the decision \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\'.',
      ),
      3 => 
      array (
        'title' => 'contract tests',
        'description' => 'For Contract evolution, explain contract tests with concrete evidence such as test and connect that evidence to the decision \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Contract evolution decision',
      'scenario' => 'The team is implementing Contract evolution and must resolve this concrete requirement: You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways? Acceptance evidence covers capability interface, migration, consumer requirement, contract tests, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?',
      'decision' => 'Model optional capabilities with a separate RefundGateway contract or an explicit supported-operation result and migration plan. Update consumers to require the capability they need, preserve existing charge semantics and run contract tests across implementations.',
      'outcome' => 'An observable result that satisfies the Contract evolution guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Contract evolution design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Contract evolution worked artifact',
        'purpose' => 'Inspect how the Contract evolution decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Contract evolution decision must protect.',
        ),
        'content' => 'Decision: Contract evolution
Question: You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?
Required guarantee: Model optional capabilities with a separate RefundGateway contract or an explicit supported-operation result and migration plan. Update consumers to require the capability they need, preserve existing charge semantics and run contract tests across implementations.
Failure to prevent: The Contract evolution implementation answers \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\' without proving capability interface. The result can appear correct while contract tests remains unverified, leaving the exact failure named by the question undetected.
Evidence: capability interface; migration; consumer requirement; contract tests',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Contract evolution.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Contract evolution guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Contract evolution implementation answers \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\' without proving capability interface. The result can appear correct while contract tests remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Contract evolution result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Contract evolution and must resolve this concrete requirement: You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways? Acceptance evidence covers capability interface, migration, consumer requirement, contract tests, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Contract evolution implementation answers \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\' without proving capability interface. The result can appear correct while contract tests remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify capability interface with a focused assertion, state query, log, metric, or reproducible operational check for Contract evolution.',
        1 => 'Verify migration with a focused assertion, state query, log, metric, or reproducible operational check for Contract evolution.',
        2 => 'Verify consumer requirement with a focused assertion, state query, log, metric, or reproducible operational check for Contract evolution.',
        3 => 'Verify contract tests with a focused assertion, state query, log, metric, or reproducible operational check for Contract evolution.',
      ),
      'verification' => 
      array (
        0 => 'Verify capability interface with a focused assertion, state query, log, metric, or reproducible operational check for Contract evolution.',
        1 => 'Verify migration with a focused assertion, state query, log, metric, or reproducible operational check for Contract evolution.',
        2 => 'Verify consumer requirement with a focused assertion, state query, log, metric, or reproducible operational check for Contract evolution.',
        3 => 'Verify contract tests with a focused assertion, state query, log, metric, or reproducible operational check for Contract evolution.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Contract evolution provide when answering \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\'?',
        'answer' => 'Model optional capabilities with a separate RefundGateway contract or an explicit supported-operation result and migration plan. Update consumers to require the capability they need, preserve existing charge semantics and run contract tests across implementations. Do not silently add an unsupported method with a fake success result.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Contract evolution decisions and evidence must be traced for \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\'?',
        'answer' => 'capability interface: For Contract evolution, explain capability interface with concrete evidence such as capabil, refundgateway and connect that evidence to the decision \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\'. migration: For Contract evolution, explain migration with concrete evidence such as migrat and connect that evidence to the decision \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\'. consumer requirement: For Contract evolution, explain consumer requirement with concrete evidence such as consumer, require and connect that evidence to the decision \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\'. contract tests: For Contract evolution, explain contract tests with concrete evidence such as test and connect that evidence to the decision \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Contract evolution to resolve \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\'?',
        'answer' => 'The team is implementing Contract evolution and must resolve this concrete requirement: You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways? Acceptance evidence covers capability interface, migration, consumer requirement, contract tests, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Contract evolution while answering \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\', and which evidence confirms recovery?',
        'answer' => 'The Contract evolution implementation answers \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\' without proving capability interface. The result can appear correct while contract tests remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Contract evolution',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Contract evolution guarantee with the simplest alternative that could answer \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Contract evolution, trade off capability interface against implementation complexity and the cost of proving its evidence in production for \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\'.',
          1 => 'For Contract evolution, trade off migration against implementation complexity and the cost of proving its evidence in production for \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\'.',
          2 => 'For Contract evolution, trade off consumer requirement against implementation complexity and the cost of proving its evidence in production for \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\'.',
          3 => 'For Contract evolution, trade off contract tests against implementation complexity and the cost of proving its evidence in production for \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\'.',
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
        'term' => 'capability interface',
        'definition' => 'For Contract evolution, explain capability interface with concrete evidence such as capabil, refundgateway and connect that evidence to the decision \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\'. Evidence vocabulary: capabil, refundgateway.',
      ),
      1 => 
      array (
        'term' => 'migration',
        'definition' => 'For Contract evolution, explain migration with concrete evidence such as migrat and connect that evidence to the decision \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\'. Evidence vocabulary: migrat.',
      ),
      2 => 
      array (
        'term' => 'consumer requirement',
        'definition' => 'For Contract evolution, explain consumer requirement with concrete evidence such as consumer, require and connect that evidence to the decision \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\'. Evidence vocabulary: consumer, require.',
      ),
      3 => 
      array (
        'term' => 'contract tests',
        'definition' => 'For Contract evolution, explain contract tests with concrete evidence such as test and connect that evidence to the decision \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\'. Evidence vocabulary: test.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Contract evolution provide when answering \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\'?',
        'answer' => 'Model optional capabilities with a separate RefundGateway contract or an explicit supported-operation result and migration plan. Update consumers to require the capability they need, preserve existing charge semantics and run contract tests across implementations. Do not silently add an unsupported method with a fake success result.',
      ),
      1 => 
      array (
        'question' => 'Which Contract evolution decisions and evidence must be traced for \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\'?',
        'answer' => 'capability interface: For Contract evolution, explain capability interface with concrete evidence such as capabil, refundgateway and connect that evidence to the decision \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\'. migration: For Contract evolution, explain migration with concrete evidence such as migrat and connect that evidence to the decision \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\'. consumer requirement: For Contract evolution, explain consumer requirement with concrete evidence such as consumer, require and connect that evidence to the decision \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\'. contract tests: For Contract evolution, explain contract tests with concrete evidence such as test and connect that evidence to the decision \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Contract evolution to resolve \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\'?',
        'answer' => 'The team is implementing Contract evolution and must resolve this concrete requirement: You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways? Acceptance evidence covers capability interface, migration, consumer requirement, contract tests, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Contract evolution while answering \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\', and which evidence confirms recovery?',
        'answer' => 'The Contract evolution implementation answers \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\' without proving capability interface. The result can appear correct while contract tests remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Contract evolution and must resolve this concrete requirement: You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways? Acceptance evidence covers capability interface, migration, consumer requirement, contract tests, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Model optional capabilities with a separate RefundGateway contract or an explicit supported-operation result and migration plan. Update consumers to require the capability they need, preserve existing charge semantics and run contract tests across implementations.',
        'constraints' => 'The Contract evolution implementation answers \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\' without proving capability interface. The result can appear correct while contract tests remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Contract evolution implementation answers \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\' without proving capability interface. The result can appear correct while contract tests remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Contract evolution guarantee no longer holds for the scenario.',
        'prevention' => 'Verify capability interface with a focused assertion, state query, log, metric, or reproducible operational check for Contract evolution.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify contract tests with a focused assertion, state query, log, metric, or reproducible operational check for Contract evolution.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Contract evolution when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Contract evolution when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify capability interface with a focused assertion, state query, log, metric, or reproducible operational check for Contract evolution.',
      1 => 'Verify migration with a focused assertion, state query, log, metric, or reproducible operational check for Contract evolution.',
      2 => 'Verify consumer requirement with a focused assertion, state query, log, metric, or reproducible operational check for Contract evolution.',
      3 => 'Verify contract tests with a focused assertion, state query, log, metric, or reproducible operational check for Contract evolution.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'capability interface',
      'description' => 'For Contract evolution, explain capability interface with concrete evidence such as capabil, refundgateway and connect that evidence to the decision \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\'.',
      'terms' => 
      array (
        0 => 'capabil',
        1 => 'refundgateway',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'capabil',
        ),
        1 => 
        array (
          0 => 'refundgateway',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'migration',
      'description' => 'For Contract evolution, explain migration with concrete evidence such as migrat and connect that evidence to the decision \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\'.',
      'terms' => 
      array (
        0 => 'migrat',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'migrat',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'consumer requirement',
      'description' => 'For Contract evolution, explain consumer requirement with concrete evidence such as consumer, require and connect that evidence to the decision \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\'.',
      'terms' => 
      array (
        0 => 'consumer',
        1 => 'require',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'consumer',
        ),
        1 => 
        array (
          0 => 'require',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'contract tests',
      'description' => 'For Contract evolution, explain contract tests with concrete evidence such as test and connect that evidence to the decision \'You add refund() to a PaymentGateway interface with ten implementations. How do you avoid breaking unsupported gateways?\'.',
      'terms' => 
      array (
        0 => 'test',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'test',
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
