<?php

return array (
  'legacyKey' => '34-1',
  'slug' => 'test-doubles-at-the-right-boundary-1',
  'title' => 'Test doubles at the right boundary',
  'position' => 1,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Test doubles at the right boundary, apply it to the decision \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Exercise the real checkout action, replace the external gateway boundary and assert business state, request identity and error handling. Add failure, duplicate and authorization cases, and keep separate adapter contract/sandbox checks.

The core idea
Do not mistake mocked return values or dispatch assertions for end-to-end provider correctness.

Treat Test doubles at the right boundary as a contract at the boundary raised by this question: A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Test doubles at the right boundary from the scenario input through the decision point to the result for \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Test doubles at the right boundary and must resolve this concrete requirement: A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it? Acceptance evidence covers real subject, external boundary, state failures, contract integration, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Test doubles at the right boundary decision answers \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Test doubles at the right boundary implementation answers \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\' without proving real subject. The result can appear correct while contract integration remains unverified, leaving the exact failure named by the question undetected.

Correct the Test doubles at the right boundary design for \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Test doubles at the right boundary for \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Exercise the real checkout action, replace the external gateway boundary and assert business state, request identity and error handling. Add failure, duplicate and authorization cases, and keep separate adapter contract/sandbox checks.',
    'practical_example' => 'The team is implementing Test doubles at the right boundary and must resolve this concrete requirement: A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it? Acceptance evidence covers real subject, external boundary, state failures, contract integration, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it? Answer requirements: address real subject; external boundary; state failures; contract integration. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Exercise the real checkout action, replace the external gateway boundary and assert business state, request identity and error handling. Add failure, duplicate and authorization cases, and keep separate adapter contract/sandbox checks. Do not mistake mocked return values or dispatch assertions for end-to-end provider correctness. Exercise the real checkout action, replace the external gateway boundary and assert business state, request identity and error handling. Add failure, duplicate and authorization cases, and keep separate adapter contract/sandbox checks. The main failure to prevent is: The Test doubles at the right boundary implementation answers \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\' without proving real subject. The result can appear correct while contract integration remains unverified, leaving the exact failure named by the question undetected. Verify real subject with a focused assertion, state query, log, metric, or reproducible operational check for Test doubles at the right boundary.',
    'code' => NULL,
    'reference_solution' => 'Exercise the real checkout action, replace the external gateway boundary and assert business state, request identity and error handling. Add failure, duplicate and authorization cases, and keep separate adapter contract/sandbox checks. Do not mistake mocked return values or dispatch assertions for end-to-end provider correctness. Exercise the real checkout action, replace the external gateway boundary and assert business state, request identity and error handling. Add failure, duplicate and authorization cases, and keep separate adapter contract/sandbox checks. The main failure to prevent is: The Test doubles at the right boundary implementation answers \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\' without proving real subject. The result can appear correct while contract integration remains unverified, leaving the exact failure named by the question undetected. Verify real subject with a focused assertion, state query, log, metric, or reproducible operational check for Test doubles at the right boundary.',
    'common_mistake' => 'The Test doubles at the right boundary implementation answers \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\' without proving real subject. The result can appear correct while contract integration remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Test doubles at the right boundary implementation answers \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\' without proving real subject. The result can appear correct while contract integration remains unverified, leaving the exact failure named by the question undetected.',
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
      1 => 'doubles',
      2 => 'the',
      3 => 'right',
      4 => 'boundary',
      5 => 'real',
      6 => 'subject',
      7 => 'gateway',
      8 => 'state',
      9 => 'failure',
      10 => 'contract',
      11 => 'integration',
    ),
    'brief' => 'Exercise the real checkout action, replace the external gateway boundary and assert business state, request identity and error handling. Add failure, duplicate and authorization cases, and keep separate adapter contract/sandbox checks.',
    'definition' => 'Exercise the real checkout action, replace the external gateway boundary and assert business state, request identity and error handling. Add failure, duplicate and authorization cases, and keep separate adapter contract/sandbox checks. Do not mistake mocked return values or dispatch assertions for end-to-end provider correctness.',
    'overview' => 
    array (
      'summary' => 'Exercise the real checkout action, replace the external gateway boundary and assert business state, request identity and error handling. Add failure, duplicate and authorization cases, and keep separate adapter contract/sandbox checks.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\' can violate the Test doubles at the right boundary guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Test doubles at the right boundary, apply it to the decision \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Test doubles at the right boundary guarantees for \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'real subject',
        'explanation' => 'For Test doubles at the right boundary, explain real subject with concrete evidence such as real, subject and connect that evidence to the decision \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'external boundary',
        'explanation' => 'For Test doubles at the right boundary, explain external boundary with concrete evidence such as gateway, boundary and connect that evidence to the decision \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'state failures',
        'explanation' => 'For Test doubles at the right boundary, explain state failures with concrete evidence such as state, failure and connect that evidence to the decision \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'contract integration',
        'explanation' => 'For Test doubles at the right boundary, explain contract integration with concrete evidence such as contract, integration and connect that evidence to the decision \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\', locate the first state or assumption that can violate the Test doubles at the right boundary guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Do not mistake mocked return values or dispatch assertions for end-to-end provider correctness.',
          1 => 'Treat Test doubles at the right boundary as a contract at the boundary raised by this question: A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Test doubles at the right boundary from the scenario input through the decision point to the result for \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'real subject: For Test doubles at the right boundary, explain real subject with concrete evidence such as real, subject and connect that evidence to the decision \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\'.',
          1 => 'external boundary: For Test doubles at the right boundary, explain external boundary with concrete evidence such as gateway, boundary and connect that evidence to the decision \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\'.',
          2 => 'state failures: For Test doubles at the right boundary, explain state failures with concrete evidence such as state, failure and connect that evidence to the decision \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\'.',
          3 => 'contract integration: For Test doubles at the right boundary, explain contract integration with concrete evidence such as contract, integration and connect that evidence to the decision \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\'.',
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
          0 => 'The team is implementing Test doubles at the right boundary and must resolve this concrete requirement: A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it? Acceptance evidence covers real subject, external boundary, state failures, contract integration, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Test doubles at the right boundary decision answers \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\'.',
          1 => 'Decision: apply the Test doubles at the right boundary rule at the component that owns the invariant.',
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
          0 => 'The Test doubles at the right boundary implementation answers \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\' without proving real subject. The result can appear correct while contract integration remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Test doubles at the right boundary design for \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Test doubles at the right boundary for \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify real subject with a focused assertion, state query, log, metric, or reproducible operational check for Test doubles at the right boundary.',
          1 => 'Verify external boundary with a focused assertion, state query, log, metric, or reproducible operational check for Test doubles at the right boundary.',
          2 => 'Verify state failures with a focused assertion, state query, log, metric, or reproducible operational check for Test doubles at the right boundary.',
          3 => 'Verify contract integration with a focused assertion, state query, log, metric, or reproducible operational check for Test doubles at the right boundary.',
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
        'title' => 'real subject',
        'description' => 'For Test doubles at the right boundary, explain real subject with concrete evidence such as real, subject and connect that evidence to the decision \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\'.',
      ),
      1 => 
      array (
        'title' => 'external boundary',
        'description' => 'For Test doubles at the right boundary, explain external boundary with concrete evidence such as gateway, boundary and connect that evidence to the decision \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\'.',
      ),
      2 => 
      array (
        'title' => 'state failures',
        'description' => 'For Test doubles at the right boundary, explain state failures with concrete evidence such as state, failure and connect that evidence to the decision \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\'.',
      ),
      3 => 
      array (
        'title' => 'contract integration',
        'description' => 'For Test doubles at the right boundary, explain contract integration with concrete evidence such as contract, integration and connect that evidence to the decision \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Test doubles at the right boundary decision',
      'scenario' => 'The team is implementing Test doubles at the right boundary and must resolve this concrete requirement: A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it? Acceptance evidence covers real subject, external boundary, state failures, contract integration, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?',
      'decision' => 'Exercise the real checkout action, replace the external gateway boundary and assert business state, request identity and error handling. Add failure, duplicate and authorization cases, and keep separate adapter contract/sandbox checks.',
      'outcome' => 'An observable result that satisfies the Test doubles at the right boundary guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Test doubles at the right boundary design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Test doubles at the right boundary worked artifact',
        'purpose' => 'Inspect how the Test doubles at the right boundary decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Test doubles at the right boundary decision must protect.',
        ),
        'content' => 'Decision: Test doubles at the right boundary
Question: A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?
Required guarantee: Exercise the real checkout action, replace the external gateway boundary and assert business state, request identity and error handling. Add failure, duplicate and authorization cases, and keep separate adapter contract/sandbox checks.
Failure to prevent: The Test doubles at the right boundary implementation answers \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\' without proving real subject. The result can appear correct while contract integration remains unverified, leaving the exact failure named by the question undetected.
Evidence: real subject; external boundary; state failures; contract integration',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Test doubles at the right boundary.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Test doubles at the right boundary guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Test doubles at the right boundary implementation answers \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\' without proving real subject. The result can appear correct while contract integration remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Test doubles at the right boundary result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Test doubles at the right boundary and must resolve this concrete requirement: A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it? Acceptance evidence covers real subject, external boundary, state failures, contract integration, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Test doubles at the right boundary implementation answers \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\' without proving real subject. The result can appear correct while contract integration remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify real subject with a focused assertion, state query, log, metric, or reproducible operational check for Test doubles at the right boundary.',
        1 => 'Verify external boundary with a focused assertion, state query, log, metric, or reproducible operational check for Test doubles at the right boundary.',
        2 => 'Verify state failures with a focused assertion, state query, log, metric, or reproducible operational check for Test doubles at the right boundary.',
        3 => 'Verify contract integration with a focused assertion, state query, log, metric, or reproducible operational check for Test doubles at the right boundary.',
      ),
      'verification' => 
      array (
        0 => 'Verify real subject with a focused assertion, state query, log, metric, or reproducible operational check for Test doubles at the right boundary.',
        1 => 'Verify external boundary with a focused assertion, state query, log, metric, or reproducible operational check for Test doubles at the right boundary.',
        2 => 'Verify state failures with a focused assertion, state query, log, metric, or reproducible operational check for Test doubles at the right boundary.',
        3 => 'Verify contract integration with a focused assertion, state query, log, metric, or reproducible operational check for Test doubles at the right boundary.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Test doubles at the right boundary provide when answering \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\'?',
        'answer' => 'Exercise the real checkout action, replace the external gateway boundary and assert business state, request identity and error handling. Add failure, duplicate and authorization cases, and keep separate adapter contract/sandbox checks. Do not mistake mocked return values or dispatch assertions for end-to-end provider correctness.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Test doubles at the right boundary decisions and evidence must be traced for \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\'?',
        'answer' => 'real subject: For Test doubles at the right boundary, explain real subject with concrete evidence such as real, subject and connect that evidence to the decision \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\'. external boundary: For Test doubles at the right boundary, explain external boundary with concrete evidence such as gateway, boundary and connect that evidence to the decision \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\'. state failures: For Test doubles at the right boundary, explain state failures with concrete evidence such as state, failure and connect that evidence to the decision \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\'. contract integration: For Test doubles at the right boundary, explain contract integration with concrete evidence such as contract, integration and connect that evidence to the decision \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Test doubles at the right boundary to resolve \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\'?',
        'answer' => 'The team is implementing Test doubles at the right boundary and must resolve this concrete requirement: A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it? Acceptance evidence covers real subject, external boundary, state failures, contract integration, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Test doubles at the right boundary while answering \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\', and which evidence confirms recovery?',
        'answer' => 'The Test doubles at the right boundary implementation answers \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\' without proving real subject. The result can appear correct while contract integration remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Test doubles at the right boundary',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Test doubles at the right boundary guarantee with the simplest alternative that could answer \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Test doubles at the right boundary, trade off real subject against implementation complexity and the cost of proving its evidence in production for \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\'.',
          1 => 'For Test doubles at the right boundary, trade off external boundary against implementation complexity and the cost of proving its evidence in production for \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\'.',
          2 => 'For Test doubles at the right boundary, trade off state failures against implementation complexity and the cost of proving its evidence in production for \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\'.',
          3 => 'For Test doubles at the right boundary, trade off contract integration against implementation complexity and the cost of proving its evidence in production for \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\'.',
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
        'term' => 'real subject',
        'definition' => 'For Test doubles at the right boundary, explain real subject with concrete evidence such as real, subject and connect that evidence to the decision \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\'. Evidence vocabulary: real, subject.',
      ),
      1 => 
      array (
        'term' => 'external boundary',
        'definition' => 'For Test doubles at the right boundary, explain external boundary with concrete evidence such as gateway, boundary and connect that evidence to the decision \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\'. Evidence vocabulary: gateway, boundary.',
      ),
      2 => 
      array (
        'term' => 'state failures',
        'definition' => 'For Test doubles at the right boundary, explain state failures with concrete evidence such as state, failure and connect that evidence to the decision \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\'. Evidence vocabulary: state, failure.',
      ),
      3 => 
      array (
        'term' => 'contract integration',
        'definition' => 'For Test doubles at the right boundary, explain contract integration with concrete evidence such as contract, integration and connect that evidence to the decision \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\'. Evidence vocabulary: contract, integration.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Test doubles at the right boundary provide when answering \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\'?',
        'answer' => 'Exercise the real checkout action, replace the external gateway boundary and assert business state, request identity and error handling. Add failure, duplicate and authorization cases, and keep separate adapter contract/sandbox checks. Do not mistake mocked return values or dispatch assertions for end-to-end provider correctness.',
      ),
      1 => 
      array (
        'question' => 'Which Test doubles at the right boundary decisions and evidence must be traced for \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\'?',
        'answer' => 'real subject: For Test doubles at the right boundary, explain real subject with concrete evidence such as real, subject and connect that evidence to the decision \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\'. external boundary: For Test doubles at the right boundary, explain external boundary with concrete evidence such as gateway, boundary and connect that evidence to the decision \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\'. state failures: For Test doubles at the right boundary, explain state failures with concrete evidence such as state, failure and connect that evidence to the decision \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\'. contract integration: For Test doubles at the right boundary, explain contract integration with concrete evidence such as contract, integration and connect that evidence to the decision \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Test doubles at the right boundary to resolve \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\'?',
        'answer' => 'The team is implementing Test doubles at the right boundary and must resolve this concrete requirement: A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it? Acceptance evidence covers real subject, external boundary, state failures, contract integration, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Test doubles at the right boundary while answering \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\', and which evidence confirms recovery?',
        'answer' => 'The Test doubles at the right boundary implementation answers \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\' without proving real subject. The result can appear correct while contract integration remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Test doubles at the right boundary and must resolve this concrete requirement: A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it? Acceptance evidence covers real subject, external boundary, state failures, contract integration, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Exercise the real checkout action, replace the external gateway boundary and assert business state, request identity and error handling. Add failure, duplicate and authorization cases, and keep separate adapter contract/sandbox checks.',
        'constraints' => 'The Test doubles at the right boundary implementation answers \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\' without proving real subject. The result can appear correct while contract integration remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Test doubles at the right boundary implementation answers \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\' without proving real subject. The result can appear correct while contract integration remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Test doubles at the right boundary guarantee no longer holds for the scenario.',
        'prevention' => 'Verify real subject with a focused assertion, state query, log, metric, or reproducible operational check for Test doubles at the right boundary.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify contract integration with a focused assertion, state query, log, metric, or reproducible operational check for Test doubles at the right boundary.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Test doubles at the right boundary when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Test doubles at the right boundary when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify real subject with a focused assertion, state query, log, metric, or reproducible operational check for Test doubles at the right boundary.',
      1 => 'Verify external boundary with a focused assertion, state query, log, metric, or reproducible operational check for Test doubles at the right boundary.',
      2 => 'Verify state failures with a focused assertion, state query, log, metric, or reproducible operational check for Test doubles at the right boundary.',
      3 => 'Verify contract integration with a focused assertion, state query, log, metric, or reproducible operational check for Test doubles at the right boundary.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'real subject',
      'description' => 'For Test doubles at the right boundary, explain real subject with concrete evidence such as real, subject and connect that evidence to the decision \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\'.',
      'terms' => 
      array (
        0 => 'real',
        1 => 'subject',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'real',
        ),
        1 => 
        array (
          0 => 'subject',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'external boundary',
      'description' => 'For Test doubles at the right boundary, explain external boundary with concrete evidence such as gateway, boundary and connect that evidence to the decision \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\'.',
      'terms' => 
      array (
        0 => 'gateway',
        1 => 'boundary',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'gateway',
        ),
        1 => 
        array (
          0 => 'boundary',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'state failures',
      'description' => 'For Test doubles at the right boundary, explain state failures with concrete evidence such as state, failure and connect that evidence to the decision \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\'.',
      'terms' => 
      array (
        0 => 'state',
        1 => 'failure',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'state',
        ),
        1 => 
        array (
          0 => 'failure',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'contract integration',
      'description' => 'For Test doubles at the right boundary, explain contract integration with concrete evidence such as contract, integration and connect that evidence to the decision \'A payment test mocks CheckoutService::pay to return success. What has it actually verified and how do you improve it?\'.',
      'terms' => 
      array (
        0 => 'contract',
        1 => 'integration',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'contract',
        ),
        1 => 
        array (
          0 => 'integration',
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
