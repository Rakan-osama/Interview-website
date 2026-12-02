<?php

return array (
  'legacyKey' => '2-0',
  'slug' => 'what-is-abstraction-0',
  'title' => 'What is abstraction?',
  'position' => 0,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind What is abstraction?, apply it to the decision \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Abstraction exposes essential behavior while hiding implementation details. Checkout calls charge without knowing HTTP authentication or vendor payloads.

The core idea
A PHP interface can express that contract, but abstraction is a design concept also achievable through classes and APIs.

Treat What is abstraction? as a contract at the boundary raised by this question: Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace What is abstraction? from the scenario input through the decision point to the result for \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing What is abstraction? and must resolve this concrete requirement: Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface? Acceptance evidence covers Criterion, Criterion 1, interface, payment, so the review can distinguish the intended result from a superficially successful implementation.

A defensible What is abstraction? decision answers \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The What is abstraction? implementation answers \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\' without proving Criterion. The result can appear correct while payment remains unverified, leaving the exact failure named by the question undetected.

Correct the What is abstraction? design for \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of What is abstraction? for \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Abstraction exposes essential behavior while hiding implementation details. Checkout calls charge without knowing HTTP authentication or vendor payloads.',
    'practical_example' => 'The team is implementing What is abstraction? and must resolve this concrete requirement: Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface? Acceptance evidence covers Criterion, Criterion 1, interface, payment, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface? Answer requirements: address Required Evidence; Required Evidence; interface; payment. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Abstraction exposes essential behavior while hiding implementation details. Checkout calls charge without knowing HTTP authentication or vendor payloads. A PHP interface can express that contract, but abstraction is a design concept also achievable through classes and APIs. Abstraction exposes essential behavior while hiding implementation details. Checkout calls charge without knowing HTTP authentication or vendor payloads. The main failure to prevent is: The What is abstraction? implementation answers \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\' without proving Criterion. The result can appear correct while payment remains unverified, leaving the exact failure named by the question undetected. Verify Criterion with a focused assertion, state query, log, metric, or reproducible operational check for What is abstraction?.',
    'code' => NULL,
    'reference_solution' => 'Abstraction exposes essential behavior while hiding implementation details. Checkout calls charge without knowing HTTP authentication or vendor payloads. A PHP interface can express that contract, but abstraction is a design concept also achievable through classes and APIs. Abstraction exposes essential behavior while hiding implementation details. Checkout calls charge without knowing HTTP authentication or vendor payloads. The main failure to prevent is: The What is abstraction? implementation answers \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\' without proving Criterion. The result can appear correct while payment remains unverified, leaving the exact failure named by the question undetected. Verify Criterion with a focused assertion, state query, log, metric, or reproducible operational check for What is abstraction?.',
    'common_mistake' => 'The What is abstraction? implementation answers \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\' without proving Criterion. The result can appear correct while payment remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The What is abstraction? implementation answers \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\' without proving Criterion. The result can appear correct while payment remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'what',
      1 => 'abstraction',
      2 => 'hid',
      3 => 'behavior',
      4 => 'contract',
      5 => 'charge',
      6 => 'payment',
    ),
    'brief' => 'Abstraction exposes essential behavior while hiding implementation details. Checkout calls charge without knowing HTTP authentication or vendor payloads.',
    'definition' => 'Abstraction exposes essential behavior while hiding implementation details. Checkout calls charge without knowing HTTP authentication or vendor payloads. A PHP interface can express that contract, but abstraction is a design concept also achievable through classes and APIs.',
    'overview' => 
    array (
      'summary' => 'Abstraction exposes essential behavior while hiding implementation details. Checkout calls charge without knowing HTTP authentication or vendor payloads.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\' can violate the What is abstraction? guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind What is abstraction?, apply it to the decision \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what What is abstraction? guarantees for \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'Criterion',
        'explanation' => 'For What is abstraction?, explain Criterion with concrete evidence such as hid and connect that evidence to the decision \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'Criterion 1',
        'explanation' => 'For What is abstraction?, explain Criterion 1 with concrete evidence such as behavior and connect that evidence to the decision \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'interface',
        'explanation' => 'For What is abstraction?, explain interface with concrete evidence such as contract and connect that evidence to the decision \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'payment',
        'explanation' => 'For What is abstraction?, explain payment with concrete evidence such as charge, payment and connect that evidence to the decision \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\', locate the first state or assumption that can violate the What is abstraction? guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'A PHP interface can express that contract, but abstraction is a design concept also achievable through classes and APIs.',
          1 => 'Treat What is abstraction? as a contract at the boundary raised by this question: Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace What is abstraction? from the scenario input through the decision point to the result for \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'Criterion: For What is abstraction?, explain Criterion with concrete evidence such as hid and connect that evidence to the decision \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\'.',
          1 => 'Criterion 1: For What is abstraction?, explain Criterion 1 with concrete evidence such as behavior and connect that evidence to the decision \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\'.',
          2 => 'interface: For What is abstraction?, explain interface with concrete evidence such as contract and connect that evidence to the decision \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\'.',
          3 => 'payment: For What is abstraction?, explain payment with concrete evidence such as charge, payment and connect that evidence to the decision \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\'.',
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
          0 => 'The team is implementing What is abstraction? and must resolve this concrete requirement: Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface? Acceptance evidence covers Criterion, Criterion 1, interface, payment, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible What is abstraction? decision answers \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\'.',
          1 => 'Decision: apply the What is abstraction? rule at the component that owns the invariant.',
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
          0 => 'The What is abstraction? implementation answers \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\' without proving Criterion. The result can appear correct while payment remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the What is abstraction? design for \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of What is abstraction? for \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify Criterion with a focused assertion, state query, log, metric, or reproducible operational check for What is abstraction?.',
          1 => 'Verify Criterion 1 with a focused assertion, state query, log, metric, or reproducible operational check for What is abstraction?.',
          2 => 'Verify interface with a focused assertion, state query, log, metric, or reproducible operational check for What is abstraction?.',
          3 => 'Verify payment with a focused assertion, state query, log, metric, or reproducible operational check for What is abstraction?.',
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
        'title' => 'Criterion',
        'description' => 'For What is abstraction?, explain Criterion with concrete evidence such as hid and connect that evidence to the decision \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\'.',
      ),
      1 => 
      array (
        'title' => 'Criterion 1',
        'description' => 'For What is abstraction?, explain Criterion 1 with concrete evidence such as behavior and connect that evidence to the decision \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\'.',
      ),
      2 => 
      array (
        'title' => 'interface',
        'description' => 'For What is abstraction?, explain interface with concrete evidence such as contract and connect that evidence to the decision \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\'.',
      ),
      3 => 
      array (
        'title' => 'payment',
        'description' => 'For What is abstraction?, explain payment with concrete evidence such as charge, payment and connect that evidence to the decision \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete What is abstraction? decision',
      'scenario' => 'The team is implementing What is abstraction? and must resolve this concrete requirement: Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface? Acceptance evidence covers Criterion, Criterion 1, interface, payment, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?',
      'decision' => 'Abstraction exposes essential behavior while hiding implementation details. Checkout calls charge without knowing HTTP authentication or vendor payloads.',
      'outcome' => 'An observable result that satisfies the What is abstraction? guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the What is abstraction? design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'What is abstraction? worked artifact',
        'purpose' => 'Inspect how the What is abstraction? decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the What is abstraction? decision must protect.',
        ),
        'content' => 'Decision: What is abstraction?
Question: Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?
Required guarantee: Abstraction exposes essential behavior while hiding implementation details. Checkout calls charge without knowing HTTP authentication or vendor payloads.
Failure to prevent: The What is abstraction? implementation answers \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\' without proving Criterion. The result can appear correct while payment remains unverified, leaving the exact failure named by the question undetected.
Evidence: Criterion; Criterion 1; interface; payment',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for What is abstraction?.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the What is abstraction? guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The What is abstraction? implementation answers \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\' without proving Criterion. The result can appear correct while payment remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The What is abstraction? result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing What is abstraction? and must resolve this concrete requirement: Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface? Acceptance evidence covers Criterion, Criterion 1, interface, payment, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The What is abstraction? implementation answers \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\' without proving Criterion. The result can appear correct while payment remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify Criterion with a focused assertion, state query, log, metric, or reproducible operational check for What is abstraction?.',
        1 => 'Verify Criterion 1 with a focused assertion, state query, log, metric, or reproducible operational check for What is abstraction?.',
        2 => 'Verify interface with a focused assertion, state query, log, metric, or reproducible operational check for What is abstraction?.',
        3 => 'Verify payment with a focused assertion, state query, log, metric, or reproducible operational check for What is abstraction?.',
      ),
      'verification' => 
      array (
        0 => 'Verify Criterion with a focused assertion, state query, log, metric, or reproducible operational check for What is abstraction?.',
        1 => 'Verify Criterion 1 with a focused assertion, state query, log, metric, or reproducible operational check for What is abstraction?.',
        2 => 'Verify interface with a focused assertion, state query, log, metric, or reproducible operational check for What is abstraction?.',
        3 => 'Verify payment with a focused assertion, state query, log, metric, or reproducible operational check for What is abstraction?.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does What is abstraction? provide when answering \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\'?',
        'answer' => 'Abstraction exposes essential behavior while hiding implementation details. Checkout calls charge without knowing HTTP authentication or vendor payloads. A PHP interface can express that contract, but abstraction is a design concept also achievable through classes and APIs.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which What is abstraction? decisions and evidence must be traced for \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\'?',
        'answer' => 'Criterion: For What is abstraction?, explain Criterion with concrete evidence such as hid and connect that evidence to the decision \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\'. Criterion 1: For What is abstraction?, explain Criterion 1 with concrete evidence such as behavior and connect that evidence to the decision \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\'. interface: For What is abstraction?, explain interface with concrete evidence such as contract and connect that evidence to the decision \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\'. payment: For What is abstraction?, explain payment with concrete evidence such as charge, payment and connect that evidence to the decision \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use What is abstraction? to resolve \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\'?',
        'answer' => 'The team is implementing What is abstraction? and must resolve this concrete requirement: Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface? Acceptance evidence covers Criterion, Criterion 1, interface, payment, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in What is abstraction? while answering \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\', and which evidence confirms recovery?',
        'answer' => 'The What is abstraction? implementation answers \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\' without proving Criterion. The result can appear correct while payment remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for What is abstraction?',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the What is abstraction? guarantee with the simplest alternative that could answer \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For What is abstraction?, trade off Criterion against implementation complexity and the cost of proving its evidence in production for \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\'.',
          1 => 'For What is abstraction?, trade off Criterion 1 against implementation complexity and the cost of proving its evidence in production for \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\'.',
          2 => 'For What is abstraction?, trade off interface against implementation complexity and the cost of proving its evidence in production for \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\'.',
          3 => 'For What is abstraction?, trade off payment against implementation complexity and the cost of proving its evidence in production for \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\'.',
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
        'term' => 'Criterion',
        'definition' => 'For What is abstraction?, explain Criterion with concrete evidence such as hid and connect that evidence to the decision \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\'. Evidence vocabulary: hid.',
      ),
      1 => 
      array (
        'term' => 'Criterion 1',
        'definition' => 'For What is abstraction?, explain Criterion 1 with concrete evidence such as behavior and connect that evidence to the decision \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\'. Evidence vocabulary: behavior.',
      ),
      2 => 
      array (
        'term' => 'interface',
        'definition' => 'For What is abstraction?, explain interface with concrete evidence such as contract and connect that evidence to the decision \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\'. Evidence vocabulary: contract.',
      ),
      3 => 
      array (
        'term' => 'payment',
        'definition' => 'For What is abstraction?, explain payment with concrete evidence such as charge, payment and connect that evidence to the decision \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\'. Evidence vocabulary: charge, payment.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does What is abstraction? provide when answering \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\'?',
        'answer' => 'Abstraction exposes essential behavior while hiding implementation details. Checkout calls charge without knowing HTTP authentication or vendor payloads. A PHP interface can express that contract, but abstraction is a design concept also achievable through classes and APIs.',
      ),
      1 => 
      array (
        'question' => 'Which What is abstraction? decisions and evidence must be traced for \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\'?',
        'answer' => 'Criterion: For What is abstraction?, explain Criterion with concrete evidence such as hid and connect that evidence to the decision \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\'. Criterion 1: For What is abstraction?, explain Criterion 1 with concrete evidence such as behavior and connect that evidence to the decision \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\'. interface: For What is abstraction?, explain interface with concrete evidence such as contract and connect that evidence to the decision \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\'. payment: For What is abstraction?, explain payment with concrete evidence such as charge, payment and connect that evidence to the decision \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use What is abstraction? to resolve \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\'?',
        'answer' => 'The team is implementing What is abstraction? and must resolve this concrete requirement: Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface? Acceptance evidence covers Criterion, Criterion 1, interface, payment, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in What is abstraction? while answering \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\', and which evidence confirms recovery?',
        'answer' => 'The What is abstraction? implementation answers \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\' without proving Criterion. The result can appear correct while payment remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing What is abstraction? and must resolve this concrete requirement: Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface? Acceptance evidence covers Criterion, Criterion 1, interface, payment, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Abstraction exposes essential behavior while hiding implementation details. Checkout calls charge without knowing HTTP authentication or vendor payloads.',
        'constraints' => 'The What is abstraction? implementation answers \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\' without proving Criterion. The result can appear correct while payment remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The What is abstraction? implementation answers \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\' without proving Criterion. The result can appear correct while payment remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The What is abstraction? guarantee no longer holds for the scenario.',
        'prevention' => 'Verify Criterion with a focused assertion, state query, log, metric, or reproducible operational check for What is abstraction?.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify payment with a focused assertion, state query, log, metric, or reproducible operational check for What is abstraction?.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use What is abstraction? when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add What is abstraction? when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify Criterion with a focused assertion, state query, log, metric, or reproducible operational check for What is abstraction?.',
      1 => 'Verify Criterion 1 with a focused assertion, state query, log, metric, or reproducible operational check for What is abstraction?.',
      2 => 'Verify interface with a focused assertion, state query, log, metric, or reproducible operational check for What is abstraction?.',
      3 => 'Verify payment with a focused assertion, state query, log, metric, or reproducible operational check for What is abstraction?.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'Criterion',
      'description' => 'For What is abstraction?, explain Criterion with concrete evidence such as hid and connect that evidence to the decision \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\'.',
      'terms' => 
      array (
        0 => 'hid',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'hid',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'Criterion 1',
      'description' => 'For What is abstraction?, explain Criterion 1 with concrete evidence such as behavior and connect that evidence to the decision \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\'.',
      'terms' => 
      array (
        0 => 'behavior',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'behavior',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'interface',
      'description' => 'For What is abstraction?, explain interface with concrete evidence such as contract and connect that evidence to the decision \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\'.',
      'terms' => 
      array (
        0 => 'contract',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'contract',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'payment',
      'description' => 'For What is abstraction?, explain payment with concrete evidence such as charge, payment and connect that evidence to the decision \'Explain abstraction using a payment checkout example. Is abstraction the same thing as a PHP interface?\'.',
      'terms' => 
      array (
        0 => 'charge',
        1 => 'payment',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'charge',
        ),
        1 => 
        array (
          0 => 'payment',
        ),
      ),
      'weight' => 1,
    ),
  ),
  'sourceKeys' => 
  array (
    0 => 'php-manual',
    1 => 'google-sre',
    2 => 'github-actions',
  ),
);
