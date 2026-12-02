<?php

return array (
  'legacyKey' => '1-0',
  'slug' => 'dependency-inversion-0',
  'title' => 'Dependency inversion',
  'position' => 0,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Dependency inversion, apply it to the decision \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Inject PaymentGateway through the constructor. StripeGateway and FakeGateway implement the contract.

The core idea
Bind the interface to StripeGateway in a service provider and override the binding with the fake in tests.

Treat Dependency inversion as a contract at the boundary raised by this question: CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Dependency inversion from the scenario input through the decision point to the result for \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Dependency inversion and must resolve this concrete requirement: CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests. Acceptance evidence covers constructor injection, interface contract, container binding, fake, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Dependency inversion decision answers \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Dependency inversion implementation answers \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\' without proving constructor injection. The result can appear correct while fake remains unverified, leaving the exact failure named by the question undetected.

Correct the Dependency inversion design for \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Dependency inversion for \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Inject PaymentGateway through the constructor. StripeGateway and FakeGateway implement the contract.',
    'practical_example' => 'The team is implementing Dependency inversion and must resolve this concrete requirement: CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests. Acceptance evidence covers constructor injection, interface contract, container binding, fake, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests. Answer requirements: address constructor injection; interface contract; container binding; fake. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Inject PaymentGateway through the constructor. StripeGateway and FakeGateway implement the contract. Bind the interface to StripeGateway in a service provider and override the binding with the fake in tests. Inject PaymentGateway through the constructor. StripeGateway and FakeGateway implement the contract. The main failure to prevent is: The Dependency inversion implementation answers \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\' without proving constructor injection. The result can appear correct while fake remains unverified, leaving the exact failure named by the question undetected. Verify constructor injection with a focused assertion, state query, log, metric, or reproducible operational check for Dependency inversion.',
    'code' => NULL,
    'reference_solution' => 'Inject PaymentGateway through the constructor. StripeGateway and FakeGateway implement the contract. Bind the interface to StripeGateway in a service provider and override the binding with the fake in tests. Inject PaymentGateway through the constructor. StripeGateway and FakeGateway implement the contract. The main failure to prevent is: The Dependency inversion implementation answers \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\' without proving constructor injection. The result can appear correct while fake remains unverified, leaving the exact failure named by the question undetected. Verify constructor injection with a focused assertion, state query, log, metric, or reproducible operational check for Dependency inversion.',
    'common_mistake' => 'The Dependency inversion implementation answers \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\' without proving constructor injection. The result can appear correct while fake remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Dependency inversion implementation answers \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\' without proving constructor injection. The result can appear correct while fake remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'dependency',
      1 => 'inversion',
      2 => 'constructor',
      3 => '__construct',
      4 => 'interface',
      5 => 'contract',
      6 => 'bind',
      7 => 'provider',
      8 => 'fake',
      9 => 'mock',
    ),
    'brief' => 'Inject PaymentGateway through the constructor. StripeGateway and FakeGateway implement the contract.',
    'definition' => 'Inject PaymentGateway through the constructor. StripeGateway and FakeGateway implement the contract. Bind the interface to StripeGateway in a service provider and override the binding with the fake in tests.',
    'overview' => 
    array (
      'summary' => 'Inject PaymentGateway through the constructor. StripeGateway and FakeGateway implement the contract.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\' can violate the Dependency inversion guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Dependency inversion, apply it to the decision \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Dependency inversion guarantees for \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'constructor injection',
        'explanation' => 'For Dependency inversion, explain constructor injection with concrete evidence such as constructor, __construct and connect that evidence to the decision \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'interface contract',
        'explanation' => 'For Dependency inversion, explain interface contract with concrete evidence such as interface, contract and connect that evidence to the decision \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'container binding',
        'explanation' => 'For Dependency inversion, explain container binding with concrete evidence such as bind, provider and connect that evidence to the decision \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'fake',
        'explanation' => 'For Dependency inversion, explain fake with concrete evidence such as fake, mock and connect that evidence to the decision \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\', locate the first state or assumption that can violate the Dependency inversion guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Bind the interface to StripeGateway in a service provider and override the binding with the fake in tests.',
          1 => 'Treat Dependency inversion as a contract at the boundary raised by this question: CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Dependency inversion from the scenario input through the decision point to the result for \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'constructor injection: For Dependency inversion, explain constructor injection with concrete evidence such as constructor, __construct and connect that evidence to the decision \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\'.',
          1 => 'interface contract: For Dependency inversion, explain interface contract with concrete evidence such as interface, contract and connect that evidence to the decision \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\'.',
          2 => 'container binding: For Dependency inversion, explain container binding with concrete evidence such as bind, provider and connect that evidence to the decision \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\'.',
          3 => 'fake: For Dependency inversion, explain fake with concrete evidence such as fake, mock and connect that evidence to the decision \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\'.',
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
          0 => 'The team is implementing Dependency inversion and must resolve this concrete requirement: CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests. Acceptance evidence covers constructor injection, interface contract, container binding, fake, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Dependency inversion decision answers \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\'.',
          1 => 'Decision: apply the Dependency inversion rule at the component that owns the invariant.',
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
          0 => 'The Dependency inversion implementation answers \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\' without proving constructor injection. The result can appear correct while fake remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Dependency inversion design for \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Dependency inversion for \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify constructor injection with a focused assertion, state query, log, metric, or reproducible operational check for Dependency inversion.',
          1 => 'Verify interface contract with a focused assertion, state query, log, metric, or reproducible operational check for Dependency inversion.',
          2 => 'Verify container binding with a focused assertion, state query, log, metric, or reproducible operational check for Dependency inversion.',
          3 => 'Verify fake with a focused assertion, state query, log, metric, or reproducible operational check for Dependency inversion.',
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
        'title' => 'constructor injection',
        'description' => 'For Dependency inversion, explain constructor injection with concrete evidence such as constructor, __construct and connect that evidence to the decision \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\'.',
      ),
      1 => 
      array (
        'title' => 'interface contract',
        'description' => 'For Dependency inversion, explain interface contract with concrete evidence such as interface, contract and connect that evidence to the decision \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\'.',
      ),
      2 => 
      array (
        'title' => 'container binding',
        'description' => 'For Dependency inversion, explain container binding with concrete evidence such as bind, provider and connect that evidence to the decision \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\'.',
      ),
      3 => 
      array (
        'title' => 'fake',
        'description' => 'For Dependency inversion, explain fake with concrete evidence such as fake, mock and connect that evidence to the decision \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Dependency inversion decision',
      'scenario' => 'The team is implementing Dependency inversion and must resolve this concrete requirement: CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests. Acceptance evidence covers constructor injection, interface contract, container binding, fake, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.',
      'decision' => 'Inject PaymentGateway through the constructor. StripeGateway and FakeGateway implement the contract.',
      'outcome' => 'An observable result that satisfies the Dependency inversion guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Dependency inversion design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Dependency inversion worked artifact',
        'purpose' => 'Inspect how the Dependency inversion decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Dependency inversion decision must protect.',
        ),
        'content' => 'Decision: Dependency inversion
Question: CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.
Required guarantee: Inject PaymentGateway through the constructor. StripeGateway and FakeGateway implement the contract.
Failure to prevent: The Dependency inversion implementation answers \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\' without proving constructor injection. The result can appear correct while fake remains unverified, leaving the exact failure named by the question undetected.
Evidence: constructor injection; interface contract; container binding; fake',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Dependency inversion.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Dependency inversion guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Dependency inversion implementation answers \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\' without proving constructor injection. The result can appear correct while fake remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Dependency inversion result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Dependency inversion and must resolve this concrete requirement: CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests. Acceptance evidence covers constructor injection, interface contract, container binding, fake, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Dependency inversion implementation answers \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\' without proving constructor injection. The result can appear correct while fake remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify constructor injection with a focused assertion, state query, log, metric, or reproducible operational check for Dependency inversion.',
        1 => 'Verify interface contract with a focused assertion, state query, log, metric, or reproducible operational check for Dependency inversion.',
        2 => 'Verify container binding with a focused assertion, state query, log, metric, or reproducible operational check for Dependency inversion.',
        3 => 'Verify fake with a focused assertion, state query, log, metric, or reproducible operational check for Dependency inversion.',
      ),
      'verification' => 
      array (
        0 => 'Verify constructor injection with a focused assertion, state query, log, metric, or reproducible operational check for Dependency inversion.',
        1 => 'Verify interface contract with a focused assertion, state query, log, metric, or reproducible operational check for Dependency inversion.',
        2 => 'Verify container binding with a focused assertion, state query, log, metric, or reproducible operational check for Dependency inversion.',
        3 => 'Verify fake with a focused assertion, state query, log, metric, or reproducible operational check for Dependency inversion.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Dependency inversion provide when answering \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\'?',
        'answer' => 'Inject PaymentGateway through the constructor. StripeGateway and FakeGateway implement the contract. Bind the interface to StripeGateway in a service provider and override the binding with the fake in tests.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Dependency inversion decisions and evidence must be traced for \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\'?',
        'answer' => 'constructor injection: For Dependency inversion, explain constructor injection with concrete evidence such as constructor, __construct and connect that evidence to the decision \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\'. interface contract: For Dependency inversion, explain interface contract with concrete evidence such as interface, contract and connect that evidence to the decision \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\'. container binding: For Dependency inversion, explain container binding with concrete evidence such as bind, provider and connect that evidence to the decision \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\'. fake: For Dependency inversion, explain fake with concrete evidence such as fake, mock and connect that evidence to the decision \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Dependency inversion to resolve \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\'?',
        'answer' => 'The team is implementing Dependency inversion and must resolve this concrete requirement: CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests. Acceptance evidence covers constructor injection, interface contract, container binding, fake, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Dependency inversion while answering \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\', and which evidence confirms recovery?',
        'answer' => 'The Dependency inversion implementation answers \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\' without proving constructor injection. The result can appear correct while fake remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Dependency inversion',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Dependency inversion guarantee with the simplest alternative that could answer \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Dependency inversion, trade off constructor injection against implementation complexity and the cost of proving its evidence in production for \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\'.',
          1 => 'For Dependency inversion, trade off interface contract against implementation complexity and the cost of proving its evidence in production for \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\'.',
          2 => 'For Dependency inversion, trade off container binding against implementation complexity and the cost of proving its evidence in production for \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\'.',
          3 => 'For Dependency inversion, trade off fake against implementation complexity and the cost of proving its evidence in production for \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\'.',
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
        'term' => 'constructor injection',
        'definition' => 'For Dependency inversion, explain constructor injection with concrete evidence such as constructor, __construct and connect that evidence to the decision \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\'. Evidence vocabulary: constructor, __construct.',
      ),
      1 => 
      array (
        'term' => 'interface contract',
        'definition' => 'For Dependency inversion, explain interface contract with concrete evidence such as interface, contract and connect that evidence to the decision \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\'. Evidence vocabulary: interface, contract.',
      ),
      2 => 
      array (
        'term' => 'container binding',
        'definition' => 'For Dependency inversion, explain container binding with concrete evidence such as bind, provider and connect that evidence to the decision \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\'. Evidence vocabulary: bind, provider.',
      ),
      3 => 
      array (
        'term' => 'fake',
        'definition' => 'For Dependency inversion, explain fake with concrete evidence such as fake, mock and connect that evidence to the decision \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\'. Evidence vocabulary: fake, mock.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Dependency inversion provide when answering \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\'?',
        'answer' => 'Inject PaymentGateway through the constructor. StripeGateway and FakeGateway implement the contract. Bind the interface to StripeGateway in a service provider and override the binding with the fake in tests.',
      ),
      1 => 
      array (
        'question' => 'Which Dependency inversion decisions and evidence must be traced for \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\'?',
        'answer' => 'constructor injection: For Dependency inversion, explain constructor injection with concrete evidence such as constructor, __construct and connect that evidence to the decision \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\'. interface contract: For Dependency inversion, explain interface contract with concrete evidence such as interface, contract and connect that evidence to the decision \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\'. container binding: For Dependency inversion, explain container binding with concrete evidence such as bind, provider and connect that evidence to the decision \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\'. fake: For Dependency inversion, explain fake with concrete evidence such as fake, mock and connect that evidence to the decision \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Dependency inversion to resolve \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\'?',
        'answer' => 'The team is implementing Dependency inversion and must resolve this concrete requirement: CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests. Acceptance evidence covers constructor injection, interface contract, container binding, fake, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Dependency inversion while answering \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\', and which evidence confirms recovery?',
        'answer' => 'The Dependency inversion implementation answers \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\' without proving constructor injection. The result can appear correct while fake remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Dependency inversion and must resolve this concrete requirement: CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests. Acceptance evidence covers constructor injection, interface contract, container binding, fake, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Inject PaymentGateway through the constructor. StripeGateway and FakeGateway implement the contract.',
        'constraints' => 'The Dependency inversion implementation answers \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\' without proving constructor injection. The result can appear correct while fake remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Dependency inversion implementation answers \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\' without proving constructor injection. The result can appear correct while fake remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Dependency inversion guarantee no longer holds for the scenario.',
        'prevention' => 'Verify constructor injection with a focused assertion, state query, log, metric, or reproducible operational check for Dependency inversion.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify fake with a focused assertion, state query, log, metric, or reproducible operational check for Dependency inversion.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Dependency inversion when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Dependency inversion when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify constructor injection with a focused assertion, state query, log, metric, or reproducible operational check for Dependency inversion.',
      1 => 'Verify interface contract with a focused assertion, state query, log, metric, or reproducible operational check for Dependency inversion.',
      2 => 'Verify container binding with a focused assertion, state query, log, metric, or reproducible operational check for Dependency inversion.',
      3 => 'Verify fake with a focused assertion, state query, log, metric, or reproducible operational check for Dependency inversion.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'constructor injection',
      'description' => 'For Dependency inversion, explain constructor injection with concrete evidence such as constructor, __construct and connect that evidence to the decision \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\'.',
      'terms' => 
      array (
        0 => 'constructor',
        1 => '__construct',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'constructor',
        ),
        1 => 
        array (
          0 => '__construct',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'interface contract',
      'description' => 'For Dependency inversion, explain interface contract with concrete evidence such as interface, contract and connect that evidence to the decision \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\'.',
      'terms' => 
      array (
        0 => 'interface',
        1 => 'contract',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'interface',
        ),
        1 => 
        array (
          0 => 'contract',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'container binding',
      'description' => 'For Dependency inversion, explain container binding with concrete evidence such as bind, provider and connect that evidence to the decision \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\'.',
      'terms' => 
      array (
        0 => 'bind',
        1 => 'provider',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'bind',
        ),
        1 => 
        array (
          0 => 'provider',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'fake',
      'description' => 'For Dependency inversion, explain fake with concrete evidence such as fake, mock and connect that evidence to the decision \'CheckoutService directly creates StripeGateway. Refactor it so a fake gateway can be used in tests.\'.',
      'terms' => 
      array (
        0 => 'fake',
        1 => 'mock',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'fake',
        ),
        1 => 
        array (
          0 => 'mock',
        ),
      ),
      'weight' => 1,
    ),
  ),
  'sourceKeys' => 
  array (
    0 => 'owasp-top-ten',
    1 => 'kubernetes-docs',
    2 => 'google-sre',
  ),
);
