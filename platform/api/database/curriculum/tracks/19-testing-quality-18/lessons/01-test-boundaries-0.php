<?php

return array (
  'legacyKey' => '18-0',
  'slug' => 'test-boundaries-0',
  'title' => 'Test boundaries',
  'position' => 0,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Test boundaries, apply it to the decision \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Unit-test pricing and state rules, feature-test validation/authorization and response contracts, and integration-test database constraints and provider adapters. Cover failures and retries as well as the happy path.

The core idea
Mock external boundaries deliberately and do not mistake a fully mocked feature test for end-to-end verification.

Treat Test boundaries as a contract at the boundary raised by this question: Choose unit, feature and integration tests for a checkout flow. What should each prove? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Test boundaries from the scenario input through the decision point to the result for \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Test boundaries and must resolve this concrete requirement: Choose unit, feature and integration tests for a checkout flow. What should each prove? Acceptance evidence covers unit rules, feature contract, integration real, failure cases, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Test boundaries decision answers \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Test boundaries implementation answers \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\' without proving unit rules. The result can appear correct while failure cases remains unverified, leaving the exact failure named by the question undetected.

Correct the Test boundaries design for \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Test boundaries for \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Unit-test pricing and state rules, feature-test validation/authorization and response contracts, and integration-test database constraints and provider adapters. Cover failures and retries as well as the happy path.',
    'practical_example' => 'The team is implementing Test boundaries and must resolve this concrete requirement: Choose unit, feature and integration tests for a checkout flow. What should each prove? Acceptance evidence covers unit rules, feature contract, integration real, failure cases, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'Choose unit, feature and integration tests for a checkout flow. What should each prove? Answer requirements: address unit rules; feature contract; integration real; failure cases. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Unit-test pricing and state rules, feature-test validation/authorization and response contracts, and integration-test database constraints and provider adapters. Cover failures and retries as well as the happy path. Mock external boundaries deliberately and do not mistake a fully mocked feature test for end-to-end verification. Unit-test pricing and state rules, feature-test validation/authorization and response contracts, and integration-test database constraints and provider adapters. Cover failures and retries as well as the happy path. The main failure to prevent is: The Test boundaries implementation answers \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\' without proving unit rules. The result can appear correct while failure cases remains unverified, leaving the exact failure named by the question undetected. Verify unit rules with a focused assertion, state query, log, metric, or reproducible operational check for Test boundaries.',
    'code' => NULL,
    'reference_solution' => 'Unit-test pricing and state rules, feature-test validation/authorization and response contracts, and integration-test database constraints and provider adapters. Cover failures and retries as well as the happy path. Mock external boundaries deliberately and do not mistake a fully mocked feature test for end-to-end verification. Unit-test pricing and state rules, feature-test validation/authorization and response contracts, and integration-test database constraints and provider adapters. Cover failures and retries as well as the happy path. The main failure to prevent is: The Test boundaries implementation answers \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\' without proving unit rules. The result can appear correct while failure cases remains unverified, leaving the exact failure named by the question undetected. Verify unit rules with a focused assertion, state query, log, metric, or reproducible operational check for Test boundaries.',
    'common_mistake' => 'The Test boundaries implementation answers \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\' without proving unit rules. The result can appear correct while failure cases remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Test boundaries implementation answers \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\' without proving unit rules. The result can appear correct while failure cases remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'test',
      1 => 'boundaries',
      2 => 'unit',
      3 => 'feature',
      4 => 'integration',
      5 => 'failure',
      6 => 'retry',
    ),
    'brief' => 'Unit-test pricing and state rules, feature-test validation/authorization and response contracts, and integration-test database constraints and provider adapters. Cover failures and retries as well as the happy path.',
    'definition' => 'Unit-test pricing and state rules, feature-test validation/authorization and response contracts, and integration-test database constraints and provider adapters. Cover failures and retries as well as the happy path. Mock external boundaries deliberately and do not mistake a fully mocked feature test for end-to-end verification.',
    'overview' => 
    array (
      'summary' => 'Unit-test pricing and state rules, feature-test validation/authorization and response contracts, and integration-test database constraints and provider adapters. Cover failures and retries as well as the happy path.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\' can violate the Test boundaries guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Test boundaries, apply it to the decision \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Test boundaries guarantees for \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'unit rules',
        'explanation' => 'For Test boundaries, explain unit rules with concrete evidence such as unit and connect that evidence to the decision \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'feature contract',
        'explanation' => 'For Test boundaries, explain feature contract with concrete evidence such as feature and connect that evidence to the decision \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'integration real',
        'explanation' => 'For Test boundaries, explain integration real with concrete evidence such as integration and connect that evidence to the decision \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'failure cases',
        'explanation' => 'For Test boundaries, explain failure cases with concrete evidence such as failure, retry and connect that evidence to the decision \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\', locate the first state or assumption that can violate the Test boundaries guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Mock external boundaries deliberately and do not mistake a fully mocked feature test for end-to-end verification.',
          1 => 'Treat Test boundaries as a contract at the boundary raised by this question: Choose unit, feature and integration tests for a checkout flow. What should each prove? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Test boundaries from the scenario input through the decision point to the result for \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'unit rules: For Test boundaries, explain unit rules with concrete evidence such as unit and connect that evidence to the decision \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\'.',
          1 => 'feature contract: For Test boundaries, explain feature contract with concrete evidence such as feature and connect that evidence to the decision \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\'.',
          2 => 'integration real: For Test boundaries, explain integration real with concrete evidence such as integration and connect that evidence to the decision \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\'.',
          3 => 'failure cases: For Test boundaries, explain failure cases with concrete evidence such as failure, retry and connect that evidence to the decision \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\'.',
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
          0 => 'The team is implementing Test boundaries and must resolve this concrete requirement: Choose unit, feature and integration tests for a checkout flow. What should each prove? Acceptance evidence covers unit rules, feature contract, integration real, failure cases, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Test boundaries decision answers \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\'.',
          1 => 'Decision: apply the Test boundaries rule at the component that owns the invariant.',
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
          0 => 'The Test boundaries implementation answers \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\' without proving unit rules. The result can appear correct while failure cases remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Test boundaries design for \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Test boundaries for \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify unit rules with a focused assertion, state query, log, metric, or reproducible operational check for Test boundaries.',
          1 => 'Verify feature contract with a focused assertion, state query, log, metric, or reproducible operational check for Test boundaries.',
          2 => 'Verify integration real with a focused assertion, state query, log, metric, or reproducible operational check for Test boundaries.',
          3 => 'Verify failure cases with a focused assertion, state query, log, metric, or reproducible operational check for Test boundaries.',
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
        'title' => 'unit rules',
        'description' => 'For Test boundaries, explain unit rules with concrete evidence such as unit and connect that evidence to the decision \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\'.',
      ),
      1 => 
      array (
        'title' => 'feature contract',
        'description' => 'For Test boundaries, explain feature contract with concrete evidence such as feature and connect that evidence to the decision \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\'.',
      ),
      2 => 
      array (
        'title' => 'integration real',
        'description' => 'For Test boundaries, explain integration real with concrete evidence such as integration and connect that evidence to the decision \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\'.',
      ),
      3 => 
      array (
        'title' => 'failure cases',
        'description' => 'For Test boundaries, explain failure cases with concrete evidence such as failure, retry and connect that evidence to the decision \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Test boundaries decision',
      'scenario' => 'The team is implementing Test boundaries and must resolve this concrete requirement: Choose unit, feature and integration tests for a checkout flow. What should each prove? Acceptance evidence covers unit rules, feature contract, integration real, failure cases, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'Choose unit, feature and integration tests for a checkout flow. What should each prove?',
      'decision' => 'Unit-test pricing and state rules, feature-test validation/authorization and response contracts, and integration-test database constraints and provider adapters. Cover failures and retries as well as the happy path.',
      'outcome' => 'An observable result that satisfies the Test boundaries guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Test boundaries design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Test boundaries worked artifact',
        'purpose' => 'Inspect how the Test boundaries decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Test boundaries decision must protect.',
        ),
        'content' => 'Decision: Test boundaries
Question: Choose unit, feature and integration tests for a checkout flow. What should each prove?
Required guarantee: Unit-test pricing and state rules, feature-test validation/authorization and response contracts, and integration-test database constraints and provider adapters. Cover failures and retries as well as the happy path.
Failure to prevent: The Test boundaries implementation answers \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\' without proving unit rules. The result can appear correct while failure cases remains unverified, leaving the exact failure named by the question undetected.
Evidence: unit rules; feature contract; integration real; failure cases',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Test boundaries.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Test boundaries guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Test boundaries implementation answers \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\' without proving unit rules. The result can appear correct while failure cases remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Test boundaries result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Test boundaries and must resolve this concrete requirement: Choose unit, feature and integration tests for a checkout flow. What should each prove? Acceptance evidence covers unit rules, feature contract, integration real, failure cases, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Test boundaries implementation answers \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\' without proving unit rules. The result can appear correct while failure cases remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify unit rules with a focused assertion, state query, log, metric, or reproducible operational check for Test boundaries.',
        1 => 'Verify feature contract with a focused assertion, state query, log, metric, or reproducible operational check for Test boundaries.',
        2 => 'Verify integration real with a focused assertion, state query, log, metric, or reproducible operational check for Test boundaries.',
        3 => 'Verify failure cases with a focused assertion, state query, log, metric, or reproducible operational check for Test boundaries.',
      ),
      'verification' => 
      array (
        0 => 'Verify unit rules with a focused assertion, state query, log, metric, or reproducible operational check for Test boundaries.',
        1 => 'Verify feature contract with a focused assertion, state query, log, metric, or reproducible operational check for Test boundaries.',
        2 => 'Verify integration real with a focused assertion, state query, log, metric, or reproducible operational check for Test boundaries.',
        3 => 'Verify failure cases with a focused assertion, state query, log, metric, or reproducible operational check for Test boundaries.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Test boundaries provide when answering \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\'?',
        'answer' => 'Unit-test pricing and state rules, feature-test validation/authorization and response contracts, and integration-test database constraints and provider adapters. Cover failures and retries as well as the happy path. Mock external boundaries deliberately and do not mistake a fully mocked feature test for end-to-end verification.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Test boundaries decisions and evidence must be traced for \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\'?',
        'answer' => 'unit rules: For Test boundaries, explain unit rules with concrete evidence such as unit and connect that evidence to the decision \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\'. feature contract: For Test boundaries, explain feature contract with concrete evidence such as feature and connect that evidence to the decision \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\'. integration real: For Test boundaries, explain integration real with concrete evidence such as integration and connect that evidence to the decision \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\'. failure cases: For Test boundaries, explain failure cases with concrete evidence such as failure, retry and connect that evidence to the decision \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Test boundaries to resolve \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\'?',
        'answer' => 'The team is implementing Test boundaries and must resolve this concrete requirement: Choose unit, feature and integration tests for a checkout flow. What should each prove? Acceptance evidence covers unit rules, feature contract, integration real, failure cases, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Test boundaries while answering \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\', and which evidence confirms recovery?',
        'answer' => 'The Test boundaries implementation answers \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\' without proving unit rules. The result can appear correct while failure cases remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Test boundaries',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Test boundaries guarantee with the simplest alternative that could answer \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Test boundaries, trade off unit rules against implementation complexity and the cost of proving its evidence in production for \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\'.',
          1 => 'For Test boundaries, trade off feature contract against implementation complexity and the cost of proving its evidence in production for \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\'.',
          2 => 'For Test boundaries, trade off integration real against implementation complexity and the cost of proving its evidence in production for \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\'.',
          3 => 'For Test boundaries, trade off failure cases against implementation complexity and the cost of proving its evidence in production for \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\'.',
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
        'term' => 'unit rules',
        'definition' => 'For Test boundaries, explain unit rules with concrete evidence such as unit and connect that evidence to the decision \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\'. Evidence vocabulary: unit.',
      ),
      1 => 
      array (
        'term' => 'feature contract',
        'definition' => 'For Test boundaries, explain feature contract with concrete evidence such as feature and connect that evidence to the decision \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\'. Evidence vocabulary: feature.',
      ),
      2 => 
      array (
        'term' => 'integration real',
        'definition' => 'For Test boundaries, explain integration real with concrete evidence such as integration and connect that evidence to the decision \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\'. Evidence vocabulary: integration.',
      ),
      3 => 
      array (
        'term' => 'failure cases',
        'definition' => 'For Test boundaries, explain failure cases with concrete evidence such as failure, retry and connect that evidence to the decision \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\'. Evidence vocabulary: failure, retry.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Test boundaries provide when answering \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\'?',
        'answer' => 'Unit-test pricing and state rules, feature-test validation/authorization and response contracts, and integration-test database constraints and provider adapters. Cover failures and retries as well as the happy path. Mock external boundaries deliberately and do not mistake a fully mocked feature test for end-to-end verification.',
      ),
      1 => 
      array (
        'question' => 'Which Test boundaries decisions and evidence must be traced for \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\'?',
        'answer' => 'unit rules: For Test boundaries, explain unit rules with concrete evidence such as unit and connect that evidence to the decision \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\'. feature contract: For Test boundaries, explain feature contract with concrete evidence such as feature and connect that evidence to the decision \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\'. integration real: For Test boundaries, explain integration real with concrete evidence such as integration and connect that evidence to the decision \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\'. failure cases: For Test boundaries, explain failure cases with concrete evidence such as failure, retry and connect that evidence to the decision \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Test boundaries to resolve \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\'?',
        'answer' => 'The team is implementing Test boundaries and must resolve this concrete requirement: Choose unit, feature and integration tests for a checkout flow. What should each prove? Acceptance evidence covers unit rules, feature contract, integration real, failure cases, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Test boundaries while answering \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\', and which evidence confirms recovery?',
        'answer' => 'The Test boundaries implementation answers \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\' without proving unit rules. The result can appear correct while failure cases remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Test boundaries and must resolve this concrete requirement: Choose unit, feature and integration tests for a checkout flow. What should each prove? Acceptance evidence covers unit rules, feature contract, integration real, failure cases, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Unit-test pricing and state rules, feature-test validation/authorization and response contracts, and integration-test database constraints and provider adapters. Cover failures and retries as well as the happy path.',
        'constraints' => 'The Test boundaries implementation answers \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\' without proving unit rules. The result can appear correct while failure cases remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Test boundaries implementation answers \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\' without proving unit rules. The result can appear correct while failure cases remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Test boundaries guarantee no longer holds for the scenario.',
        'prevention' => 'Verify unit rules with a focused assertion, state query, log, metric, or reproducible operational check for Test boundaries.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify failure cases with a focused assertion, state query, log, metric, or reproducible operational check for Test boundaries.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Test boundaries when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Test boundaries when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify unit rules with a focused assertion, state query, log, metric, or reproducible operational check for Test boundaries.',
      1 => 'Verify feature contract with a focused assertion, state query, log, metric, or reproducible operational check for Test boundaries.',
      2 => 'Verify integration real with a focused assertion, state query, log, metric, or reproducible operational check for Test boundaries.',
      3 => 'Verify failure cases with a focused assertion, state query, log, metric, or reproducible operational check for Test boundaries.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'unit rules',
      'description' => 'For Test boundaries, explain unit rules with concrete evidence such as unit and connect that evidence to the decision \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\'.',
      'terms' => 
      array (
        0 => 'unit',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'unit',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'feature contract',
      'description' => 'For Test boundaries, explain feature contract with concrete evidence such as feature and connect that evidence to the decision \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\'.',
      'terms' => 
      array (
        0 => 'feature',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'feature',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'integration real',
      'description' => 'For Test boundaries, explain integration real with concrete evidence such as integration and connect that evidence to the decision \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\'.',
      'terms' => 
      array (
        0 => 'integration',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'integration',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'failure cases',
      'description' => 'For Test boundaries, explain failure cases with concrete evidence such as failure, retry and connect that evidence to the decision \'Choose unit, feature and integration tests for a checkout flow. What should each prove?\'.',
      'terms' => 
      array (
        0 => 'failure',
        1 => 'retry',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'failure',
        ),
        1 => 
        array (
          0 => 'retry',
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
