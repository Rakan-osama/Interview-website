<?php

return array (
  'legacyKey' => '7-1',
  'slug' => 'adapter-1',
  'title' => 'Adapter',
  'position' => 1,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Adapter, apply it to the decision \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Define an SmsSender contract owned by the application. Each adapter translates our message to the vendor payload and maps responses and errors to domain results.

The core idea
Inject the chosen adapter, protect secrets and timeouts, and contract-test both implementations with fake HTTP responses.

Treat Adapter as a contract at the boundary raised by this question: Your app uses two SMS providers with different payloads. How do you keep application code vendor independent? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Adapter from the scenario input through the decision point to the result for \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Adapter and must resolve this concrete requirement: Your app uses two SMS providers with different payloads. How do you keep application code vendor independent? Acceptance evidence covers local contract, mapping, error mapping, tests, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Adapter decision answers \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Adapter implementation answers \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\' without proving local contract. The result can appear correct while tests remains unverified, leaving the exact failure named by the question undetected.

Correct the Adapter design for \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Adapter for \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Define an SmsSender contract owned by the application. Each adapter translates our message to the vendor payload and maps responses and errors to domain results.',
    'practical_example' => 'The team is implementing Adapter and must resolve this concrete requirement: Your app uses two SMS providers with different payloads. How do you keep application code vendor independent? Acceptance evidence covers local contract, mapping, error mapping, tests, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent? Answer requirements: address local contract; mapping; error mapping; tests. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Define an SmsSender contract owned by the application. Each adapter translates our message to the vendor payload and maps responses and errors to domain results. Inject the chosen adapter, protect secrets and timeouts, and contract-test both implementations with fake HTTP responses. Define an SmsSender contract owned by the application. Each adapter translates our message to the vendor payload and maps responses and errors to domain results. The main failure to prevent is: The Adapter implementation answers \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\' without proving local contract. The result can appear correct while tests remains unverified, leaving the exact failure named by the question undetected. Verify local contract with a focused assertion, state query, log, metric, or reproducible operational check for Adapter.',
    'code' => NULL,
    'reference_solution' => 'Define an SmsSender contract owned by the application. Each adapter translates our message to the vendor payload and maps responses and errors to domain results. Inject the chosen adapter, protect secrets and timeouts, and contract-test both implementations with fake HTTP responses. Define an SmsSender contract owned by the application. Each adapter translates our message to the vendor payload and maps responses and errors to domain results. The main failure to prevent is: The Adapter implementation answers \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\' without proving local contract. The result can appear correct while tests remains unverified, leaving the exact failure named by the question undetected. Verify local contract with a focused assertion, state query, log, metric, or reproducible operational check for Adapter.',
    'common_mistake' => 'The Adapter implementation answers \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\' without proving local contract. The result can appear correct while tests remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Adapter implementation answers \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\' without proving local contract. The result can appear correct while tests remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'adapter',
      1 => 'contract',
      2 => 'interface',
      3 => 'map',
      4 => 'translat',
      5 => 'error',
      6 => 'exception',
      7 => 'test',
      8 => 'fake',
    ),
    'brief' => 'Define an SmsSender contract owned by the application. Each adapter translates our message to the vendor payload and maps responses and errors to domain results.',
    'definition' => 'Define an SmsSender contract owned by the application. Each adapter translates our message to the vendor payload and maps responses and errors to domain results. Inject the chosen adapter, protect secrets and timeouts, and contract-test both implementations with fake HTTP responses.',
    'overview' => 
    array (
      'summary' => 'Define an SmsSender contract owned by the application. Each adapter translates our message to the vendor payload and maps responses and errors to domain results.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\' can violate the Adapter guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Adapter, apply it to the decision \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Adapter guarantees for \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'local contract',
        'explanation' => 'For Adapter, explain local contract with concrete evidence such as contract, interface and connect that evidence to the decision \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'mapping',
        'explanation' => 'For Adapter, explain mapping with concrete evidence such as map, translat and connect that evidence to the decision \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'error mapping',
        'explanation' => 'For Adapter, explain error mapping with concrete evidence such as error, exception and connect that evidence to the decision \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'tests',
        'explanation' => 'For Adapter, explain tests with concrete evidence such as test, fake and connect that evidence to the decision \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\', locate the first state or assumption that can violate the Adapter guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Inject the chosen adapter, protect secrets and timeouts, and contract-test both implementations with fake HTTP responses.',
          1 => 'Treat Adapter as a contract at the boundary raised by this question: Your app uses two SMS providers with different payloads. How do you keep application code vendor independent? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Adapter from the scenario input through the decision point to the result for \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'local contract: For Adapter, explain local contract with concrete evidence such as contract, interface and connect that evidence to the decision \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\'.',
          1 => 'mapping: For Adapter, explain mapping with concrete evidence such as map, translat and connect that evidence to the decision \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\'.',
          2 => 'error mapping: For Adapter, explain error mapping with concrete evidence such as error, exception and connect that evidence to the decision \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\'.',
          3 => 'tests: For Adapter, explain tests with concrete evidence such as test, fake and connect that evidence to the decision \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\'.',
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
          0 => 'The team is implementing Adapter and must resolve this concrete requirement: Your app uses two SMS providers with different payloads. How do you keep application code vendor independent? Acceptance evidence covers local contract, mapping, error mapping, tests, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Adapter decision answers \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\'.',
          1 => 'Decision: apply the Adapter rule at the component that owns the invariant.',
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
          0 => 'The Adapter implementation answers \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\' without proving local contract. The result can appear correct while tests remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Adapter design for \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Adapter for \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify local contract with a focused assertion, state query, log, metric, or reproducible operational check for Adapter.',
          1 => 'Verify mapping with a focused assertion, state query, log, metric, or reproducible operational check for Adapter.',
          2 => 'Verify error mapping with a focused assertion, state query, log, metric, or reproducible operational check for Adapter.',
          3 => 'Verify tests with a focused assertion, state query, log, metric, or reproducible operational check for Adapter.',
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
        'title' => 'local contract',
        'description' => 'For Adapter, explain local contract with concrete evidence such as contract, interface and connect that evidence to the decision \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\'.',
      ),
      1 => 
      array (
        'title' => 'mapping',
        'description' => 'For Adapter, explain mapping with concrete evidence such as map, translat and connect that evidence to the decision \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\'.',
      ),
      2 => 
      array (
        'title' => 'error mapping',
        'description' => 'For Adapter, explain error mapping with concrete evidence such as error, exception and connect that evidence to the decision \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\'.',
      ),
      3 => 
      array (
        'title' => 'tests',
        'description' => 'For Adapter, explain tests with concrete evidence such as test, fake and connect that evidence to the decision \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Adapter decision',
      'scenario' => 'The team is implementing Adapter and must resolve this concrete requirement: Your app uses two SMS providers with different payloads. How do you keep application code vendor independent? Acceptance evidence covers local contract, mapping, error mapping, tests, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?',
      'decision' => 'Define an SmsSender contract owned by the application. Each adapter translates our message to the vendor payload and maps responses and errors to domain results.',
      'outcome' => 'An observable result that satisfies the Adapter guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Adapter design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Adapter worked artifact',
        'purpose' => 'Inspect how the Adapter decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Adapter decision must protect.',
        ),
        'content' => 'Decision: Adapter
Question: Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?
Required guarantee: Define an SmsSender contract owned by the application. Each adapter translates our message to the vendor payload and maps responses and errors to domain results.
Failure to prevent: The Adapter implementation answers \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\' without proving local contract. The result can appear correct while tests remains unverified, leaving the exact failure named by the question undetected.
Evidence: local contract; mapping; error mapping; tests',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Adapter.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Adapter guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Adapter implementation answers \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\' without proving local contract. The result can appear correct while tests remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Adapter result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Adapter and must resolve this concrete requirement: Your app uses two SMS providers with different payloads. How do you keep application code vendor independent? Acceptance evidence covers local contract, mapping, error mapping, tests, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Adapter implementation answers \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\' without proving local contract. The result can appear correct while tests remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify local contract with a focused assertion, state query, log, metric, or reproducible operational check for Adapter.',
        1 => 'Verify mapping with a focused assertion, state query, log, metric, or reproducible operational check for Adapter.',
        2 => 'Verify error mapping with a focused assertion, state query, log, metric, or reproducible operational check for Adapter.',
        3 => 'Verify tests with a focused assertion, state query, log, metric, or reproducible operational check for Adapter.',
      ),
      'verification' => 
      array (
        0 => 'Verify local contract with a focused assertion, state query, log, metric, or reproducible operational check for Adapter.',
        1 => 'Verify mapping with a focused assertion, state query, log, metric, or reproducible operational check for Adapter.',
        2 => 'Verify error mapping with a focused assertion, state query, log, metric, or reproducible operational check for Adapter.',
        3 => 'Verify tests with a focused assertion, state query, log, metric, or reproducible operational check for Adapter.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Adapter provide when answering \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\'?',
        'answer' => 'Define an SmsSender contract owned by the application. Each adapter translates our message to the vendor payload and maps responses and errors to domain results. Inject the chosen adapter, protect secrets and timeouts, and contract-test both implementations with fake HTTP responses.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Adapter decisions and evidence must be traced for \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\'?',
        'answer' => 'local contract: For Adapter, explain local contract with concrete evidence such as contract, interface and connect that evidence to the decision \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\'. mapping: For Adapter, explain mapping with concrete evidence such as map, translat and connect that evidence to the decision \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\'. error mapping: For Adapter, explain error mapping with concrete evidence such as error, exception and connect that evidence to the decision \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\'. tests: For Adapter, explain tests with concrete evidence such as test, fake and connect that evidence to the decision \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Adapter to resolve \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\'?',
        'answer' => 'The team is implementing Adapter and must resolve this concrete requirement: Your app uses two SMS providers with different payloads. How do you keep application code vendor independent? Acceptance evidence covers local contract, mapping, error mapping, tests, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Adapter while answering \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\', and which evidence confirms recovery?',
        'answer' => 'The Adapter implementation answers \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\' without proving local contract. The result can appear correct while tests remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Adapter',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Adapter guarantee with the simplest alternative that could answer \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Adapter, trade off local contract against implementation complexity and the cost of proving its evidence in production for \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\'.',
          1 => 'For Adapter, trade off mapping against implementation complexity and the cost of proving its evidence in production for \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\'.',
          2 => 'For Adapter, trade off error mapping against implementation complexity and the cost of proving its evidence in production for \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\'.',
          3 => 'For Adapter, trade off tests against implementation complexity and the cost of proving its evidence in production for \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\'.',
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
        'term' => 'local contract',
        'definition' => 'For Adapter, explain local contract with concrete evidence such as contract, interface and connect that evidence to the decision \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\'. Evidence vocabulary: contract, interface.',
      ),
      1 => 
      array (
        'term' => 'mapping',
        'definition' => 'For Adapter, explain mapping with concrete evidence such as map, translat and connect that evidence to the decision \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\'. Evidence vocabulary: map, translat.',
      ),
      2 => 
      array (
        'term' => 'error mapping',
        'definition' => 'For Adapter, explain error mapping with concrete evidence such as error, exception and connect that evidence to the decision \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\'. Evidence vocabulary: error, exception.',
      ),
      3 => 
      array (
        'term' => 'tests',
        'definition' => 'For Adapter, explain tests with concrete evidence such as test, fake and connect that evidence to the decision \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\'. Evidence vocabulary: test, fake.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Adapter provide when answering \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\'?',
        'answer' => 'Define an SmsSender contract owned by the application. Each adapter translates our message to the vendor payload and maps responses and errors to domain results. Inject the chosen adapter, protect secrets and timeouts, and contract-test both implementations with fake HTTP responses.',
      ),
      1 => 
      array (
        'question' => 'Which Adapter decisions and evidence must be traced for \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\'?',
        'answer' => 'local contract: For Adapter, explain local contract with concrete evidence such as contract, interface and connect that evidence to the decision \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\'. mapping: For Adapter, explain mapping with concrete evidence such as map, translat and connect that evidence to the decision \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\'. error mapping: For Adapter, explain error mapping with concrete evidence such as error, exception and connect that evidence to the decision \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\'. tests: For Adapter, explain tests with concrete evidence such as test, fake and connect that evidence to the decision \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Adapter to resolve \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\'?',
        'answer' => 'The team is implementing Adapter and must resolve this concrete requirement: Your app uses two SMS providers with different payloads. How do you keep application code vendor independent? Acceptance evidence covers local contract, mapping, error mapping, tests, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Adapter while answering \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\', and which evidence confirms recovery?',
        'answer' => 'The Adapter implementation answers \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\' without proving local contract. The result can appear correct while tests remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Adapter and must resolve this concrete requirement: Your app uses two SMS providers with different payloads. How do you keep application code vendor independent? Acceptance evidence covers local contract, mapping, error mapping, tests, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Define an SmsSender contract owned by the application. Each adapter translates our message to the vendor payload and maps responses and errors to domain results.',
        'constraints' => 'The Adapter implementation answers \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\' without proving local contract. The result can appear correct while tests remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Adapter implementation answers \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\' without proving local contract. The result can appear correct while tests remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Adapter guarantee no longer holds for the scenario.',
        'prevention' => 'Verify local contract with a focused assertion, state query, log, metric, or reproducible operational check for Adapter.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify tests with a focused assertion, state query, log, metric, or reproducible operational check for Adapter.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Adapter when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Adapter when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify local contract with a focused assertion, state query, log, metric, or reproducible operational check for Adapter.',
      1 => 'Verify mapping with a focused assertion, state query, log, metric, or reproducible operational check for Adapter.',
      2 => 'Verify error mapping with a focused assertion, state query, log, metric, or reproducible operational check for Adapter.',
      3 => 'Verify tests with a focused assertion, state query, log, metric, or reproducible operational check for Adapter.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'local contract',
      'description' => 'For Adapter, explain local contract with concrete evidence such as contract, interface and connect that evidence to the decision \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\'.',
      'terms' => 
      array (
        0 => 'contract',
        1 => 'interface',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'contract',
        ),
        1 => 
        array (
          0 => 'interface',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'mapping',
      'description' => 'For Adapter, explain mapping with concrete evidence such as map, translat and connect that evidence to the decision \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\'.',
      'terms' => 
      array (
        0 => 'map',
        1 => 'translat',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'map',
        ),
        1 => 
        array (
          0 => 'translat',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'error mapping',
      'description' => 'For Adapter, explain error mapping with concrete evidence such as error, exception and connect that evidence to the decision \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\'.',
      'terms' => 
      array (
        0 => 'error',
        1 => 'exception',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'error',
        ),
        1 => 
        array (
          0 => 'exception',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'tests',
      'description' => 'For Adapter, explain tests with concrete evidence such as test, fake and connect that evidence to the decision \'Your app uses two SMS providers with different payloads. How do you keep application code vendor independent?\'.',
      'terms' => 
      array (
        0 => 'test',
        1 => 'fake',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'test',
        ),
        1 => 
        array (
          0 => 'fake',
        ),
      ),
      'weight' => 1,
    ),
  ),
  'sourceKeys' => 
  array (
    0 => 'google-sre',
    1 => 'refactoring-guru-patterns',
    2 => 'github-actions',
  ),
);
