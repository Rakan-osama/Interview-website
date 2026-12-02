<?php

return array (
  'legacyKey' => '1-8',
  'slug' => 'runtime-polymorphism-8',
  'title' => 'Runtime polymorphism',
  'position' => 8,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Runtime polymorphism, apply it to the decision \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Accept the PaymentGateway contract and call its operation; runtime method dispatch chooses the concrete implementation. Keep vendor branching in a resolver/adapter boundary, preserve result/error semantics and share contract tests.

The core idea
Polymorphism is about substitutable behavior, not merely two classes having similar method names.

Treat Runtime polymorphism as a contract at the boundary raised by this question: How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Runtime polymorphism from the scenario input through the decision point to the result for \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Runtime polymorphism and must resolve this concrete requirement: How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService? Acceptance evidence covers contract call, runtime dispatch, no vendor branching, behavioral tests, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Runtime polymorphism decision answers \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Runtime polymorphism implementation answers \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\' without proving contract call. The result can appear correct while behavioral tests remains unverified, leaving the exact failure named by the question undetected.

Correct the Runtime polymorphism design for \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Runtime polymorphism for \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Accept the PaymentGateway contract and call its operation; runtime method dispatch chooses the concrete implementation. Keep vendor branching in a resolver/adapter boundary, preserve result/error semantics and share contract tests.',
    'practical_example' => 'The team is implementing Runtime polymorphism and must resolve this concrete requirement: How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService? Acceptance evidence covers contract call, runtime dispatch, no vendor branching, behavioral tests, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService? Answer requirements: address contract call; runtime dispatch; no vendor branching; behavioral tests. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Accept the PaymentGateway contract and call its operation; runtime method dispatch chooses the concrete implementation. Keep vendor branching in a resolver/adapter boundary, preserve result/error semantics and share contract tests. Polymorphism is about substitutable behavior, not merely two classes having similar method names. Accept the PaymentGateway contract and call its operation; runtime method dispatch chooses the concrete implementation. Keep vendor branching in a resolver/adapter boundary, preserve result/error semantics and share contract tests. The main failure to prevent is: The Runtime polymorphism implementation answers \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\' without proving contract call. The result can appear correct while behavioral tests remains unverified, leaving the exact failure named by the question undetected. Verify contract call with a focused assertion, state query, log, metric, or reproducible operational check for Runtime polymorphism.',
    'code' => NULL,
    'reference_solution' => 'Accept the PaymentGateway contract and call its operation; runtime method dispatch chooses the concrete implementation. Keep vendor branching in a resolver/adapter boundary, preserve result/error semantics and share contract tests. Polymorphism is about substitutable behavior, not merely two classes having similar method names. Accept the PaymentGateway contract and call its operation; runtime method dispatch chooses the concrete implementation. Keep vendor branching in a resolver/adapter boundary, preserve result/error semantics and share contract tests. The main failure to prevent is: The Runtime polymorphism implementation answers \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\' without proving contract call. The result can appear correct while behavioral tests remains unverified, leaving the exact failure named by the question undetected. Verify contract call with a focused assertion, state query, log, metric, or reproducible operational check for Runtime polymorphism.',
    'common_mistake' => 'The Runtime polymorphism implementation answers \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\' without proving contract call. The result can appear correct while behavioral tests remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Runtime polymorphism implementation answers \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\' without proving contract call. The result can appear correct while behavioral tests remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'runtime',
      1 => 'polymorphism',
      2 => 'contract',
      3 => 'interface',
      4 => 'dispatch',
      5 => 'resolver',
      6 => 'adapter',
      7 => 'test',
      8 => 'substitut',
    ),
    'brief' => 'Accept the PaymentGateway contract and call its operation; runtime method dispatch chooses the concrete implementation. Keep vendor branching in a resolver/adapter boundary, preserve result/error semantics and share contract tests.',
    'definition' => 'Accept the PaymentGateway contract and call its operation; runtime method dispatch chooses the concrete implementation. Keep vendor branching in a resolver/adapter boundary, preserve result/error semantics and share contract tests. Polymorphism is about substitutable behavior, not merely two classes having similar method names.',
    'overview' => 
    array (
      'summary' => 'Accept the PaymentGateway contract and call its operation; runtime method dispatch chooses the concrete implementation. Keep vendor branching in a resolver/adapter boundary, preserve result/error semantics and share contract tests.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\' can violate the Runtime polymorphism guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Runtime polymorphism, apply it to the decision \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Runtime polymorphism guarantees for \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'contract call',
        'explanation' => 'For Runtime polymorphism, explain contract call with concrete evidence such as contract, interface and connect that evidence to the decision \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'runtime dispatch',
        'explanation' => 'For Runtime polymorphism, explain runtime dispatch with concrete evidence such as runtime, dispatch and connect that evidence to the decision \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'no vendor branching',
        'explanation' => 'For Runtime polymorphism, explain no vendor branching with concrete evidence such as resolver, adapter and connect that evidence to the decision \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'behavioral tests',
        'explanation' => 'For Runtime polymorphism, explain behavioral tests with concrete evidence such as test, substitut and connect that evidence to the decision \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\', locate the first state or assumption that can violate the Runtime polymorphism guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Polymorphism is about substitutable behavior, not merely two classes having similar method names.',
          1 => 'Treat Runtime polymorphism as a contract at the boundary raised by this question: How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Runtime polymorphism from the scenario input through the decision point to the result for \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'contract call: For Runtime polymorphism, explain contract call with concrete evidence such as contract, interface and connect that evidence to the decision \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\'.',
          1 => 'runtime dispatch: For Runtime polymorphism, explain runtime dispatch with concrete evidence such as runtime, dispatch and connect that evidence to the decision \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\'.',
          2 => 'no vendor branching: For Runtime polymorphism, explain no vendor branching with concrete evidence such as resolver, adapter and connect that evidence to the decision \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\'.',
          3 => 'behavioral tests: For Runtime polymorphism, explain behavioral tests with concrete evidence such as test, substitut and connect that evidence to the decision \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\'.',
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
          0 => 'The team is implementing Runtime polymorphism and must resolve this concrete requirement: How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService? Acceptance evidence covers contract call, runtime dispatch, no vendor branching, behavioral tests, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Runtime polymorphism decision answers \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\'.',
          1 => 'Decision: apply the Runtime polymorphism rule at the component that owns the invariant.',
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
          0 => 'The Runtime polymorphism implementation answers \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\' without proving contract call. The result can appear correct while behavioral tests remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Runtime polymorphism design for \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Runtime polymorphism for \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify contract call with a focused assertion, state query, log, metric, or reproducible operational check for Runtime polymorphism.',
          1 => 'Verify runtime dispatch with a focused assertion, state query, log, metric, or reproducible operational check for Runtime polymorphism.',
          2 => 'Verify no vendor branching with a focused assertion, state query, log, metric, or reproducible operational check for Runtime polymorphism.',
          3 => 'Verify behavioral tests with a focused assertion, state query, log, metric, or reproducible operational check for Runtime polymorphism.',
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
        'title' => 'contract call',
        'description' => 'For Runtime polymorphism, explain contract call with concrete evidence such as contract, interface and connect that evidence to the decision \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\'.',
      ),
      1 => 
      array (
        'title' => 'runtime dispatch',
        'description' => 'For Runtime polymorphism, explain runtime dispatch with concrete evidence such as runtime, dispatch and connect that evidence to the decision \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\'.',
      ),
      2 => 
      array (
        'title' => 'no vendor branching',
        'description' => 'For Runtime polymorphism, explain no vendor branching with concrete evidence such as resolver, adapter and connect that evidence to the decision \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\'.',
      ),
      3 => 
      array (
        'title' => 'behavioral tests',
        'description' => 'For Runtime polymorphism, explain behavioral tests with concrete evidence such as test, substitut and connect that evidence to the decision \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Runtime polymorphism decision',
      'scenario' => 'The team is implementing Runtime polymorphism and must resolve this concrete requirement: How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService? Acceptance evidence covers contract call, runtime dispatch, no vendor branching, behavioral tests, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?',
      'decision' => 'Accept the PaymentGateway contract and call its operation; runtime method dispatch chooses the concrete implementation. Keep vendor branching in a resolver/adapter boundary, preserve result/error semantics and share contract tests.',
      'outcome' => 'An observable result that satisfies the Runtime polymorphism guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Runtime polymorphism design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Runtime polymorphism worked artifact',
        'purpose' => 'Inspect how the Runtime polymorphism decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Runtime polymorphism decision must protect.',
        ),
        'content' => 'Decision: Runtime polymorphism
Question: How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?
Required guarantee: Accept the PaymentGateway contract and call its operation; runtime method dispatch chooses the concrete implementation. Keep vendor branching in a resolver/adapter boundary, preserve result/error semantics and share contract tests.
Failure to prevent: The Runtime polymorphism implementation answers \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\' without proving contract call. The result can appear correct while behavioral tests remains unverified, leaving the exact failure named by the question undetected.
Evidence: contract call; runtime dispatch; no vendor branching; behavioral tests',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Runtime polymorphism.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Runtime polymorphism guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Runtime polymorphism implementation answers \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\' without proving contract call. The result can appear correct while behavioral tests remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Runtime polymorphism result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Runtime polymorphism and must resolve this concrete requirement: How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService? Acceptance evidence covers contract call, runtime dispatch, no vendor branching, behavioral tests, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Runtime polymorphism implementation answers \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\' without proving contract call. The result can appear correct while behavioral tests remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify contract call with a focused assertion, state query, log, metric, or reproducible operational check for Runtime polymorphism.',
        1 => 'Verify runtime dispatch with a focused assertion, state query, log, metric, or reproducible operational check for Runtime polymorphism.',
        2 => 'Verify no vendor branching with a focused assertion, state query, log, metric, or reproducible operational check for Runtime polymorphism.',
        3 => 'Verify behavioral tests with a focused assertion, state query, log, metric, or reproducible operational check for Runtime polymorphism.',
      ),
      'verification' => 
      array (
        0 => 'Verify contract call with a focused assertion, state query, log, metric, or reproducible operational check for Runtime polymorphism.',
        1 => 'Verify runtime dispatch with a focused assertion, state query, log, metric, or reproducible operational check for Runtime polymorphism.',
        2 => 'Verify no vendor branching with a focused assertion, state query, log, metric, or reproducible operational check for Runtime polymorphism.',
        3 => 'Verify behavioral tests with a focused assertion, state query, log, metric, or reproducible operational check for Runtime polymorphism.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Runtime polymorphism provide when answering \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\'?',
        'answer' => 'Accept the PaymentGateway contract and call its operation; runtime method dispatch chooses the concrete implementation. Keep vendor branching in a resolver/adapter boundary, preserve result/error semantics and share contract tests. Polymorphism is about substitutable behavior, not merely two classes having similar method names.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Runtime polymorphism decisions and evidence must be traced for \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\'?',
        'answer' => 'contract call: For Runtime polymorphism, explain contract call with concrete evidence such as contract, interface and connect that evidence to the decision \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\'. runtime dispatch: For Runtime polymorphism, explain runtime dispatch with concrete evidence such as runtime, dispatch and connect that evidence to the decision \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\'. no vendor branching: For Runtime polymorphism, explain no vendor branching with concrete evidence such as resolver, adapter and connect that evidence to the decision \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\'. behavioral tests: For Runtime polymorphism, explain behavioral tests with concrete evidence such as test, substitut and connect that evidence to the decision \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Runtime polymorphism to resolve \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\'?',
        'answer' => 'The team is implementing Runtime polymorphism and must resolve this concrete requirement: How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService? Acceptance evidence covers contract call, runtime dispatch, no vendor branching, behavioral tests, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Runtime polymorphism while answering \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\', and which evidence confirms recovery?',
        'answer' => 'The Runtime polymorphism implementation answers \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\' without proving contract call. The result can appear correct while behavioral tests remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Runtime polymorphism',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Runtime polymorphism guarantee with the simplest alternative that could answer \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Runtime polymorphism, trade off contract call against implementation complexity and the cost of proving its evidence in production for \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\'.',
          1 => 'For Runtime polymorphism, trade off runtime dispatch against implementation complexity and the cost of proving its evidence in production for \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\'.',
          2 => 'For Runtime polymorphism, trade off no vendor branching against implementation complexity and the cost of proving its evidence in production for \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\'.',
          3 => 'For Runtime polymorphism, trade off behavioral tests against implementation complexity and the cost of proving its evidence in production for \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\'.',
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
        'term' => 'contract call',
        'definition' => 'For Runtime polymorphism, explain contract call with concrete evidence such as contract, interface and connect that evidence to the decision \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\'. Evidence vocabulary: contract, interface.',
      ),
      1 => 
      array (
        'term' => 'runtime dispatch',
        'definition' => 'For Runtime polymorphism, explain runtime dispatch with concrete evidence such as runtime, dispatch and connect that evidence to the decision \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\'. Evidence vocabulary: runtime, dispatch.',
      ),
      2 => 
      array (
        'term' => 'no vendor branching',
        'definition' => 'For Runtime polymorphism, explain no vendor branching with concrete evidence such as resolver, adapter and connect that evidence to the decision \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\'. Evidence vocabulary: resolver, adapter.',
      ),
      3 => 
      array (
        'term' => 'behavioral tests',
        'definition' => 'For Runtime polymorphism, explain behavioral tests with concrete evidence such as test, substitut and connect that evidence to the decision \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\'. Evidence vocabulary: test, substitut.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Runtime polymorphism provide when answering \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\'?',
        'answer' => 'Accept the PaymentGateway contract and call its operation; runtime method dispatch chooses the concrete implementation. Keep vendor branching in a resolver/adapter boundary, preserve result/error semantics and share contract tests. Polymorphism is about substitutable behavior, not merely two classes having similar method names.',
      ),
      1 => 
      array (
        'question' => 'Which Runtime polymorphism decisions and evidence must be traced for \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\'?',
        'answer' => 'contract call: For Runtime polymorphism, explain contract call with concrete evidence such as contract, interface and connect that evidence to the decision \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\'. runtime dispatch: For Runtime polymorphism, explain runtime dispatch with concrete evidence such as runtime, dispatch and connect that evidence to the decision \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\'. no vendor branching: For Runtime polymorphism, explain no vendor branching with concrete evidence such as resolver, adapter and connect that evidence to the decision \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\'. behavioral tests: For Runtime polymorphism, explain behavioral tests with concrete evidence such as test, substitut and connect that evidence to the decision \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Runtime polymorphism to resolve \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\'?',
        'answer' => 'The team is implementing Runtime polymorphism and must resolve this concrete requirement: How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService? Acceptance evidence covers contract call, runtime dispatch, no vendor branching, behavioral tests, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Runtime polymorphism while answering \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\', and which evidence confirms recovery?',
        'answer' => 'The Runtime polymorphism implementation answers \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\' without proving contract call. The result can appear correct while behavioral tests remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Runtime polymorphism and must resolve this concrete requirement: How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService? Acceptance evidence covers contract call, runtime dispatch, no vendor branching, behavioral tests, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Accept the PaymentGateway contract and call its operation; runtime method dispatch chooses the concrete implementation. Keep vendor branching in a resolver/adapter boundary, preserve result/error semantics and share contract tests.',
        'constraints' => 'The Runtime polymorphism implementation answers \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\' without proving contract call. The result can appear correct while behavioral tests remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Runtime polymorphism implementation answers \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\' without proving contract call. The result can appear correct while behavioral tests remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Runtime polymorphism guarantee no longer holds for the scenario.',
        'prevention' => 'Verify contract call with a focused assertion, state query, log, metric, or reproducible operational check for Runtime polymorphism.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify behavioral tests with a focused assertion, state query, log, metric, or reproducible operational check for Runtime polymorphism.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Runtime polymorphism when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Runtime polymorphism when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify contract call with a focused assertion, state query, log, metric, or reproducible operational check for Runtime polymorphism.',
      1 => 'Verify runtime dispatch with a focused assertion, state query, log, metric, or reproducible operational check for Runtime polymorphism.',
      2 => 'Verify no vendor branching with a focused assertion, state query, log, metric, or reproducible operational check for Runtime polymorphism.',
      3 => 'Verify behavioral tests with a focused assertion, state query, log, metric, or reproducible operational check for Runtime polymorphism.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'contract call',
      'description' => 'For Runtime polymorphism, explain contract call with concrete evidence such as contract, interface and connect that evidence to the decision \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\'.',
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
      'label' => 'runtime dispatch',
      'description' => 'For Runtime polymorphism, explain runtime dispatch with concrete evidence such as runtime, dispatch and connect that evidence to the decision \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\'.',
      'terms' => 
      array (
        0 => 'runtime',
        1 => 'dispatch',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'runtime',
        ),
        1 => 
        array (
          0 => 'dispatch',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'no vendor branching',
      'description' => 'For Runtime polymorphism, explain no vendor branching with concrete evidence such as resolver, adapter and connect that evidence to the decision \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\'.',
      'terms' => 
      array (
        0 => 'resolver',
        1 => 'adapter',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'resolver',
        ),
        1 => 
        array (
          0 => 'adapter',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'behavioral tests',
      'description' => 'For Runtime polymorphism, explain behavioral tests with concrete evidence such as test, substitut and connect that evidence to the decision \'How can two objects with the same payment contract behave differently without instanceof checks in CheckoutService?\'.',
      'terms' => 
      array (
        0 => 'test',
        1 => 'substitut',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'test',
        ),
        1 => 
        array (
          0 => 'substitut',
        ),
      ),
      'weight' => 1,
    ),
  ),
  'sourceKeys' => 
  array (
    0 => 'php-manual',
    1 => 'google-sre',
    2 => 'git-book',
  ),
);
