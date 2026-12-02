<?php

return array (
  'legacyKey' => '2-1',
  'slug' => 'interface-or-abstract-class-1',
  'title' => 'Interface or abstract class?',
  'position' => 1,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Interface or abstract class?, apply it to the decision \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Keep a PaymentGateway interface for consumers. An abstract base may share implementation if there is a stable is-a relationship, but PHP allows only one parent class.

The core idea
Prefer composing a RetryPolicy when retry behavior varies independently; implementations can satisfy multiple interfaces.

Treat Interface or abstract class? as a contract at the boundary raised by this question: Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Interface or abstract class? from the scenario input through the decision point to the result for \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Interface or abstract class? and must resolve this concrete requirement: Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition? Acceptance evidence covers contract, shared implementation, single inheritance, composition retry, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Interface or abstract class? decision answers \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Interface or abstract class? implementation answers \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\' without proving contract. The result can appear correct while composition retry remains unverified, leaving the exact failure named by the question undetected.

Correct the Interface or abstract class? design for \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Interface or abstract class? for \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Keep a PaymentGateway interface for consumers. An abstract base may share implementation if there is a stable is-a relationship, but PHP allows only one parent class.',
    'practical_example' => 'The team is implementing Interface or abstract class? and must resolve this concrete requirement: Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition? Acceptance evidence covers contract, shared implementation, single inheritance, composition retry, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition? Answer requirements: address contract; shared implementation; single inheritance; composition retry. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Keep a PaymentGateway interface for consumers. An abstract base may share implementation if there is a stable is-a relationship, but PHP allows only one parent class. Prefer composing a RetryPolicy when retry behavior varies independently; implementations can satisfy multiple interfaces. Keep a PaymentGateway interface for consumers. An abstract base may share implementation if there is a stable is-a relationship, but PHP allows only one parent class. The main failure to prevent is: The Interface or abstract class? implementation answers \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\' without proving contract. The result can appear correct while composition retry remains unverified, leaving the exact failure named by the question undetected. Verify contract with a focused assertion, state query, log, metric, or reproducible operational check for Interface or abstract class?.',
    'code' => NULL,
    'reference_solution' => 'Keep a PaymentGateway interface for consumers. An abstract base may share implementation if there is a stable is-a relationship, but PHP allows only one parent class. Prefer composing a RetryPolicy when retry behavior varies independently; implementations can satisfy multiple interfaces. Keep a PaymentGateway interface for consumers. An abstract base may share implementation if there is a stable is-a relationship, but PHP allows only one parent class. The main failure to prevent is: The Interface or abstract class? implementation answers \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\' without proving contract. The result can appear correct while composition retry remains unverified, leaving the exact failure named by the question undetected. Verify contract with a focused assertion, state query, log, metric, or reproducible operational check for Interface or abstract class?.',
    'common_mistake' => 'The Interface or abstract class? implementation answers \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\' without proving contract. The result can appear correct while composition retry remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Interface or abstract class? implementation answers \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\' without proving contract. The result can appear correct while composition retry remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'interface',
      1 => 'abstract',
      2 => 'class',
      3 => 'contract',
      4 => 'shared',
      5 => 'single',
      6 => 'one parent',
      7 => 'composition',
      8 => 'retrypolicy',
    ),
    'brief' => 'Keep a PaymentGateway interface for consumers. An abstract base may share implementation if there is a stable is-a relationship, but PHP allows only one parent class.',
    'definition' => 'Keep a PaymentGateway interface for consumers. An abstract base may share implementation if there is a stable is-a relationship, but PHP allows only one parent class. Prefer composing a RetryPolicy when retry behavior varies independently; implementations can satisfy multiple interfaces.',
    'overview' => 
    array (
      'summary' => 'Keep a PaymentGateway interface for consumers. An abstract base may share implementation if there is a stable is-a relationship, but PHP allows only one parent class.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\' can violate the Interface or abstract class? guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Interface or abstract class?, apply it to the decision \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Interface or abstract class? guarantees for \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'contract',
        'explanation' => 'For Interface or abstract class?, explain contract with concrete evidence such as contract, interface and connect that evidence to the decision \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'shared implementation',
        'explanation' => 'For Interface or abstract class?, explain shared implementation with concrete evidence such as shared and connect that evidence to the decision \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'single inheritance',
        'explanation' => 'For Interface or abstract class?, explain single inheritance with concrete evidence such as single, one parent and connect that evidence to the decision \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'composition retry',
        'explanation' => 'For Interface or abstract class?, explain composition retry with concrete evidence such as composition, retrypolicy and connect that evidence to the decision \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\', locate the first state or assumption that can violate the Interface or abstract class? guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Prefer composing a RetryPolicy when retry behavior varies independently; implementations can satisfy multiple interfaces.',
          1 => 'Treat Interface or abstract class? as a contract at the boundary raised by this question: Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Interface or abstract class? from the scenario input through the decision point to the result for \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'contract: For Interface or abstract class?, explain contract with concrete evidence such as contract, interface and connect that evidence to the decision \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\'.',
          1 => 'shared implementation: For Interface or abstract class?, explain shared implementation with concrete evidence such as shared and connect that evidence to the decision \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\'.',
          2 => 'single inheritance: For Interface or abstract class?, explain single inheritance with concrete evidence such as single, one parent and connect that evidence to the decision \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\'.',
          3 => 'composition retry: For Interface or abstract class?, explain composition retry with concrete evidence such as composition, retrypolicy and connect that evidence to the decision \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\'.',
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
          0 => 'The team is implementing Interface or abstract class? and must resolve this concrete requirement: Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition? Acceptance evidence covers contract, shared implementation, single inheritance, composition retry, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Interface or abstract class? decision answers \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\'.',
          1 => 'Decision: apply the Interface or abstract class? rule at the component that owns the invariant.',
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
          0 => 'The Interface or abstract class? implementation answers \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\' without proving contract. The result can appear correct while composition retry remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Interface or abstract class? design for \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Interface or abstract class? for \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify contract with a focused assertion, state query, log, metric, or reproducible operational check for Interface or abstract class?.',
          1 => 'Verify shared implementation with a focused assertion, state query, log, metric, or reproducible operational check for Interface or abstract class?.',
          2 => 'Verify single inheritance with a focused assertion, state query, log, metric, or reproducible operational check for Interface or abstract class?.',
          3 => 'Verify composition retry with a focused assertion, state query, log, metric, or reproducible operational check for Interface or abstract class?.',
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
        'title' => 'contract',
        'description' => 'For Interface or abstract class?, explain contract with concrete evidence such as contract, interface and connect that evidence to the decision \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\'.',
      ),
      1 => 
      array (
        'title' => 'shared implementation',
        'description' => 'For Interface or abstract class?, explain shared implementation with concrete evidence such as shared and connect that evidence to the decision \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\'.',
      ),
      2 => 
      array (
        'title' => 'single inheritance',
        'description' => 'For Interface or abstract class?, explain single inheritance with concrete evidence such as single, one parent and connect that evidence to the decision \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\'.',
      ),
      3 => 
      array (
        'title' => 'composition retry',
        'description' => 'For Interface or abstract class?, explain composition retry with concrete evidence such as composition, retrypolicy and connect that evidence to the decision \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Interface or abstract class? decision',
      'scenario' => 'The team is implementing Interface or abstract class? and must resolve this concrete requirement: Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition? Acceptance evidence covers contract, shared implementation, single inheritance, composition retry, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?',
      'decision' => 'Keep a PaymentGateway interface for consumers. An abstract base may share implementation if there is a stable is-a relationship, but PHP allows only one parent class.',
      'outcome' => 'An observable result that satisfies the Interface or abstract class? guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Interface or abstract class? design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Interface or abstract class? worked artifact',
        'purpose' => 'Inspect how the Interface or abstract class? decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Interface or abstract class? decision must protect.',
        ),
        'content' => 'Decision: Interface or abstract class?
Question: Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?
Required guarantee: Keep a PaymentGateway interface for consumers. An abstract base may share implementation if there is a stable is-a relationship, but PHP allows only one parent class.
Failure to prevent: The Interface or abstract class? implementation answers \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\' without proving contract. The result can appear correct while composition retry remains unverified, leaving the exact failure named by the question undetected.
Evidence: contract; shared implementation; single inheritance; composition retry',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Interface or abstract class?.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Interface or abstract class? guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Interface or abstract class? implementation answers \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\' without proving contract. The result can appear correct while composition retry remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Interface or abstract class? result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Interface or abstract class? and must resolve this concrete requirement: Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition? Acceptance evidence covers contract, shared implementation, single inheritance, composition retry, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Interface or abstract class? implementation answers \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\' without proving contract. The result can appear correct while composition retry remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify contract with a focused assertion, state query, log, metric, or reproducible operational check for Interface or abstract class?.',
        1 => 'Verify shared implementation with a focused assertion, state query, log, metric, or reproducible operational check for Interface or abstract class?.',
        2 => 'Verify single inheritance with a focused assertion, state query, log, metric, or reproducible operational check for Interface or abstract class?.',
        3 => 'Verify composition retry with a focused assertion, state query, log, metric, or reproducible operational check for Interface or abstract class?.',
      ),
      'verification' => 
      array (
        0 => 'Verify contract with a focused assertion, state query, log, metric, or reproducible operational check for Interface or abstract class?.',
        1 => 'Verify shared implementation with a focused assertion, state query, log, metric, or reproducible operational check for Interface or abstract class?.',
        2 => 'Verify single inheritance with a focused assertion, state query, log, metric, or reproducible operational check for Interface or abstract class?.',
        3 => 'Verify composition retry with a focused assertion, state query, log, metric, or reproducible operational check for Interface or abstract class?.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Interface or abstract class? provide when answering \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\'?',
        'answer' => 'Keep a PaymentGateway interface for consumers. An abstract base may share implementation if there is a stable is-a relationship, but PHP allows only one parent class. Prefer composing a RetryPolicy when retry behavior varies independently; implementations can satisfy multiple interfaces.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Interface or abstract class? decisions and evidence must be traced for \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\'?',
        'answer' => 'contract: For Interface or abstract class?, explain contract with concrete evidence such as contract, interface and connect that evidence to the decision \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\'. shared implementation: For Interface or abstract class?, explain shared implementation with concrete evidence such as shared and connect that evidence to the decision \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\'. single inheritance: For Interface or abstract class?, explain single inheritance with concrete evidence such as single, one parent and connect that evidence to the decision \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\'. composition retry: For Interface or abstract class?, explain composition retry with concrete evidence such as composition, retrypolicy and connect that evidence to the decision \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Interface or abstract class? to resolve \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\'?',
        'answer' => 'The team is implementing Interface or abstract class? and must resolve this concrete requirement: Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition? Acceptance evidence covers contract, shared implementation, single inheritance, composition retry, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Interface or abstract class? while answering \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\', and which evidence confirms recovery?',
        'answer' => 'The Interface or abstract class? implementation answers \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\' without proving contract. The result can appear correct while composition retry remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Interface or abstract class?',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Interface or abstract class? guarantee with the simplest alternative that could answer \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Interface or abstract class?, trade off contract against implementation complexity and the cost of proving its evidence in production for \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\'.',
          1 => 'For Interface or abstract class?, trade off shared implementation against implementation complexity and the cost of proving its evidence in production for \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\'.',
          2 => 'For Interface or abstract class?, trade off single inheritance against implementation complexity and the cost of proving its evidence in production for \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\'.',
          3 => 'For Interface or abstract class?, trade off composition retry against implementation complexity and the cost of proving its evidence in production for \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\'.',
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
        'term' => 'contract',
        'definition' => 'For Interface or abstract class?, explain contract with concrete evidence such as contract, interface and connect that evidence to the decision \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\'. Evidence vocabulary: contract, interface.',
      ),
      1 => 
      array (
        'term' => 'shared implementation',
        'definition' => 'For Interface or abstract class?, explain shared implementation with concrete evidence such as shared and connect that evidence to the decision \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\'. Evidence vocabulary: shared.',
      ),
      2 => 
      array (
        'term' => 'single inheritance',
        'definition' => 'For Interface or abstract class?, explain single inheritance with concrete evidence such as single, one parent and connect that evidence to the decision \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\'. Evidence vocabulary: single, one parent.',
      ),
      3 => 
      array (
        'term' => 'composition retry',
        'definition' => 'For Interface or abstract class?, explain composition retry with concrete evidence such as composition, retrypolicy and connect that evidence to the decision \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\'. Evidence vocabulary: composition, retrypolicy.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Interface or abstract class? provide when answering \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\'?',
        'answer' => 'Keep a PaymentGateway interface for consumers. An abstract base may share implementation if there is a stable is-a relationship, but PHP allows only one parent class. Prefer composing a RetryPolicy when retry behavior varies independently; implementations can satisfy multiple interfaces.',
      ),
      1 => 
      array (
        'question' => 'Which Interface or abstract class? decisions and evidence must be traced for \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\'?',
        'answer' => 'contract: For Interface or abstract class?, explain contract with concrete evidence such as contract, interface and connect that evidence to the decision \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\'. shared implementation: For Interface or abstract class?, explain shared implementation with concrete evidence such as shared and connect that evidence to the decision \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\'. single inheritance: For Interface or abstract class?, explain single inheritance with concrete evidence such as single, one parent and connect that evidence to the decision \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\'. composition retry: For Interface or abstract class?, explain composition retry with concrete evidence such as composition, retrypolicy and connect that evidence to the decision \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Interface or abstract class? to resolve \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\'?',
        'answer' => 'The team is implementing Interface or abstract class? and must resolve this concrete requirement: Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition? Acceptance evidence covers contract, shared implementation, single inheritance, composition retry, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Interface or abstract class? while answering \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\', and which evidence confirms recovery?',
        'answer' => 'The Interface or abstract class? implementation answers \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\' without proving contract. The result can appear correct while composition retry remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Interface or abstract class? and must resolve this concrete requirement: Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition? Acceptance evidence covers contract, shared implementation, single inheritance, composition retry, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Keep a PaymentGateway interface for consumers. An abstract base may share implementation if there is a stable is-a relationship, but PHP allows only one parent class.',
        'constraints' => 'The Interface or abstract class? implementation answers \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\' without proving contract. The result can appear correct while composition retry remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Interface or abstract class? implementation answers \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\' without proving contract. The result can appear correct while composition retry remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Interface or abstract class? guarantee no longer holds for the scenario.',
        'prevention' => 'Verify contract with a focused assertion, state query, log, metric, or reproducible operational check for Interface or abstract class?.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify composition retry with a focused assertion, state query, log, metric, or reproducible operational check for Interface or abstract class?.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Interface or abstract class? when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Interface or abstract class? when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify contract with a focused assertion, state query, log, metric, or reproducible operational check for Interface or abstract class?.',
      1 => 'Verify shared implementation with a focused assertion, state query, log, metric, or reproducible operational check for Interface or abstract class?.',
      2 => 'Verify single inheritance with a focused assertion, state query, log, metric, or reproducible operational check for Interface or abstract class?.',
      3 => 'Verify composition retry with a focused assertion, state query, log, metric, or reproducible operational check for Interface or abstract class?.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'contract',
      'description' => 'For Interface or abstract class?, explain contract with concrete evidence such as contract, interface and connect that evidence to the decision \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\'.',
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
      'label' => 'shared implementation',
      'description' => 'For Interface or abstract class?, explain shared implementation with concrete evidence such as shared and connect that evidence to the decision \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\'.',
      'terms' => 
      array (
        0 => 'shared',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'shared',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'single inheritance',
      'description' => 'For Interface or abstract class?, explain single inheritance with concrete evidence such as single, one parent and connect that evidence to the decision \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\'.',
      'terms' => 
      array (
        0 => 'single',
        1 => 'one parent',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'single',
        ),
        1 => 
        array (
          0 => 'one parent',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'composition retry',
      'description' => 'For Interface or abstract class?, explain composition retry with concrete evidence such as composition, retrypolicy and connect that evidence to the decision \'Two gateways share retry logic but have different charge implementations. When would you use an interface, an abstract class, or composition?\'.',
      'terms' => 
      array (
        0 => 'composition',
        1 => 'retrypolicy',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'composition',
        ),
        1 => 
        array (
          0 => 'retrypolicy',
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
