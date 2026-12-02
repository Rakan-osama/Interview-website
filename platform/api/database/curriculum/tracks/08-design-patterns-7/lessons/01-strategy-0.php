<?php

return array (
  'legacyKey' => '7-0',
  'slug' => 'strategy-0',
  'title' => 'Strategy',
  'position' => 0,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Strategy, apply it to the decision \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Define a ShippingStrategy contract with quote(), implement carrier-specific strategies and choose one through a resolver. Inject dependencies and unit-test each algorithm.

The core idea
Keep a simple conditional when behavior is small and stable; avoid creating abstractions without meaningful variation.

Treat Strategy as a contract at the boundary raised by this question: Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Strategy from the scenario input through the decision point to the result for \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Strategy and must resolve this concrete requirement: Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill? Acceptance evidence covers contract, implementations, resolver, tradeoff, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Strategy decision answers \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Strategy implementation answers \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\' without proving contract. The result can appear correct while tradeoff remains unverified, leaving the exact failure named by the question undetected.

Correct the Strategy design for \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Strategy for \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Define a ShippingStrategy contract with quote(), implement carrier-specific strategies and choose one through a resolver. Inject dependencies and unit-test each algorithm.',
    'practical_example' => 'The team is implementing Strategy and must resolve this concrete requirement: Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill? Acceptance evidence covers contract, implementations, resolver, tradeoff, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill? Answer requirements: address contract; implementations; resolver; tradeoff. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Define a ShippingStrategy contract with quote(), implement carrier-specific strategies and choose one through a resolver. Inject dependencies and unit-test each algorithm. Keep a simple conditional when behavior is small and stable; avoid creating abstractions without meaningful variation. Define a ShippingStrategy contract with quote(), implement carrier-specific strategies and choose one through a resolver. Inject dependencies and unit-test each algorithm. The main failure to prevent is: The Strategy implementation answers \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\' without proving contract. The result can appear correct while tradeoff remains unverified, leaving the exact failure named by the question undetected. Verify contract with a focused assertion, state query, log, metric, or reproducible operational check for Strategy.',
    'code' => NULL,
    'reference_solution' => 'Define a ShippingStrategy contract with quote(), implement carrier-specific strategies and choose one through a resolver. Inject dependencies and unit-test each algorithm. Keep a simple conditional when behavior is small and stable; avoid creating abstractions without meaningful variation. Define a ShippingStrategy contract with quote(), implement carrier-specific strategies and choose one through a resolver. Inject dependencies and unit-test each algorithm. The main failure to prevent is: The Strategy implementation answers \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\' without proving contract. The result can appear correct while tradeoff remains unverified, leaving the exact failure named by the question undetected. Verify contract with a focused assertion, state query, log, metric, or reproducible operational check for Strategy.',
    'common_mistake' => 'The Strategy implementation answers \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\' without proving contract. The result can appear correct while tradeoff remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Strategy implementation answers \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\' without proving contract. The result can appear correct while tradeoff remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'strategy',
      1 => 'contract',
      2 => 'interface',
      3 => 'strateg',
      4 => 'carrier',
      5 => 'resolver',
      6 => 'resolve',
      7 => 'factory',
      8 => 'overkill',
      9 => 'simple',
      10 => 'stable',
    ),
    'brief' => 'Define a ShippingStrategy contract with quote(), implement carrier-specific strategies and choose one through a resolver. Inject dependencies and unit-test each algorithm.',
    'definition' => 'Define a ShippingStrategy contract with quote(), implement carrier-specific strategies and choose one through a resolver. Inject dependencies and unit-test each algorithm. Keep a simple conditional when behavior is small and stable; avoid creating abstractions without meaningful variation.',
    'overview' => 
    array (
      'summary' => 'Define a ShippingStrategy contract with quote(), implement carrier-specific strategies and choose one through a resolver. Inject dependencies and unit-test each algorithm.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\' can violate the Strategy guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Strategy, apply it to the decision \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Strategy guarantees for \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'contract',
        'explanation' => 'For Strategy, explain contract with concrete evidence such as contract, interface and connect that evidence to the decision \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'implementations',
        'explanation' => 'For Strategy, explain implementations with concrete evidence such as strateg, carrier and connect that evidence to the decision \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'resolver',
        'explanation' => 'For Strategy, explain resolver with concrete evidence such as resolver, resolve, factory and connect that evidence to the decision \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'tradeoff',
        'explanation' => 'For Strategy, explain tradeoff with concrete evidence such as overkill, simple, stable and connect that evidence to the decision \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\', locate the first state or assumption that can violate the Strategy guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Keep a simple conditional when behavior is small and stable; avoid creating abstractions without meaningful variation.',
          1 => 'Treat Strategy as a contract at the boundary raised by this question: Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Strategy from the scenario input through the decision point to the result for \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'contract: For Strategy, explain contract with concrete evidence such as contract, interface and connect that evidence to the decision \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\'.',
          1 => 'implementations: For Strategy, explain implementations with concrete evidence such as strateg, carrier and connect that evidence to the decision \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\'.',
          2 => 'resolver: For Strategy, explain resolver with concrete evidence such as resolver, resolve, factory and connect that evidence to the decision \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\'.',
          3 => 'tradeoff: For Strategy, explain tradeoff with concrete evidence such as overkill, simple, stable and connect that evidence to the decision \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\'.',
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
          0 => 'The team is implementing Strategy and must resolve this concrete requirement: Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill? Acceptance evidence covers contract, implementations, resolver, tradeoff, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Strategy decision answers \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\'.',
          1 => 'Decision: apply the Strategy rule at the component that owns the invariant.',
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
          0 => 'The Strategy implementation answers \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\' without proving contract. The result can appear correct while tradeoff remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Strategy design for \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Strategy for \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify contract with a focused assertion, state query, log, metric, or reproducible operational check for Strategy.',
          1 => 'Verify implementations with a focused assertion, state query, log, metric, or reproducible operational check for Strategy.',
          2 => 'Verify resolver with a focused assertion, state query, log, metric, or reproducible operational check for Strategy.',
          3 => 'Verify tradeoff with a focused assertion, state query, log, metric, or reproducible operational check for Strategy.',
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
        'description' => 'For Strategy, explain contract with concrete evidence such as contract, interface and connect that evidence to the decision \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\'.',
      ),
      1 => 
      array (
        'title' => 'implementations',
        'description' => 'For Strategy, explain implementations with concrete evidence such as strateg, carrier and connect that evidence to the decision \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\'.',
      ),
      2 => 
      array (
        'title' => 'resolver',
        'description' => 'For Strategy, explain resolver with concrete evidence such as resolver, resolve, factory and connect that evidence to the decision \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\'.',
      ),
      3 => 
      array (
        'title' => 'tradeoff',
        'description' => 'For Strategy, explain tradeoff with concrete evidence such as overkill, simple, stable and connect that evidence to the decision \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Strategy decision',
      'scenario' => 'The team is implementing Strategy and must resolve this concrete requirement: Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill? Acceptance evidence covers contract, implementations, resolver, tradeoff, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?',
      'decision' => 'Define a ShippingStrategy contract with quote(), implement carrier-specific strategies and choose one through a resolver. Inject dependencies and unit-test each algorithm.',
      'outcome' => 'An observable result that satisfies the Strategy guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Strategy design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Strategy worked artifact',
        'purpose' => 'Inspect how the Strategy decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Strategy decision must protect.',
        ),
        'content' => 'Decision: Strategy
Question: Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?
Required guarantee: Define a ShippingStrategy contract with quote(), implement carrier-specific strategies and choose one through a resolver. Inject dependencies and unit-test each algorithm.
Failure to prevent: The Strategy implementation answers \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\' without proving contract. The result can appear correct while tradeoff remains unverified, leaving the exact failure named by the question undetected.
Evidence: contract; implementations; resolver; tradeoff',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Strategy.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Strategy guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Strategy implementation answers \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\' without proving contract. The result can appear correct while tradeoff remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Strategy result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Strategy and must resolve this concrete requirement: Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill? Acceptance evidence covers contract, implementations, resolver, tradeoff, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Strategy implementation answers \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\' without proving contract. The result can appear correct while tradeoff remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify contract with a focused assertion, state query, log, metric, or reproducible operational check for Strategy.',
        1 => 'Verify implementations with a focused assertion, state query, log, metric, or reproducible operational check for Strategy.',
        2 => 'Verify resolver with a focused assertion, state query, log, metric, or reproducible operational check for Strategy.',
        3 => 'Verify tradeoff with a focused assertion, state query, log, metric, or reproducible operational check for Strategy.',
      ),
      'verification' => 
      array (
        0 => 'Verify contract with a focused assertion, state query, log, metric, or reproducible operational check for Strategy.',
        1 => 'Verify implementations with a focused assertion, state query, log, metric, or reproducible operational check for Strategy.',
        2 => 'Verify resolver with a focused assertion, state query, log, metric, or reproducible operational check for Strategy.',
        3 => 'Verify tradeoff with a focused assertion, state query, log, metric, or reproducible operational check for Strategy.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Strategy provide when answering \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\'?',
        'answer' => 'Define a ShippingStrategy contract with quote(), implement carrier-specific strategies and choose one through a resolver. Inject dependencies and unit-test each algorithm. Keep a simple conditional when behavior is small and stable; avoid creating abstractions without meaningful variation.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Strategy decisions and evidence must be traced for \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\'?',
        'answer' => 'contract: For Strategy, explain contract with concrete evidence such as contract, interface and connect that evidence to the decision \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\'. implementations: For Strategy, explain implementations with concrete evidence such as strateg, carrier and connect that evidence to the decision \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\'. resolver: For Strategy, explain resolver with concrete evidence such as resolver, resolve, factory and connect that evidence to the decision \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\'. tradeoff: For Strategy, explain tradeoff with concrete evidence such as overkill, simple, stable and connect that evidence to the decision \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Strategy to resolve \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\'?',
        'answer' => 'The team is implementing Strategy and must resolve this concrete requirement: Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill? Acceptance evidence covers contract, implementations, resolver, tradeoff, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Strategy while answering \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\', and which evidence confirms recovery?',
        'answer' => 'The Strategy implementation answers \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\' without proving contract. The result can appear correct while tradeoff remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Strategy',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Strategy guarantee with the simplest alternative that could answer \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Strategy, trade off contract against implementation complexity and the cost of proving its evidence in production for \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\'.',
          1 => 'For Strategy, trade off implementations against implementation complexity and the cost of proving its evidence in production for \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\'.',
          2 => 'For Strategy, trade off resolver against implementation complexity and the cost of proving its evidence in production for \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\'.',
          3 => 'For Strategy, trade off tradeoff against implementation complexity and the cost of proving its evidence in production for \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\'.',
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
        'definition' => 'For Strategy, explain contract with concrete evidence such as contract, interface and connect that evidence to the decision \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\'. Evidence vocabulary: contract, interface.',
      ),
      1 => 
      array (
        'term' => 'implementations',
        'definition' => 'For Strategy, explain implementations with concrete evidence such as strateg, carrier and connect that evidence to the decision \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\'. Evidence vocabulary: strateg, carrier.',
      ),
      2 => 
      array (
        'term' => 'resolver',
        'definition' => 'For Strategy, explain resolver with concrete evidence such as resolver, resolve, factory and connect that evidence to the decision \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\'. Evidence vocabulary: resolver, resolve, factory.',
      ),
      3 => 
      array (
        'term' => 'tradeoff',
        'definition' => 'For Strategy, explain tradeoff with concrete evidence such as overkill, simple, stable and connect that evidence to the decision \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\'. Evidence vocabulary: overkill, simple, stable.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Strategy provide when answering \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\'?',
        'answer' => 'Define a ShippingStrategy contract with quote(), implement carrier-specific strategies and choose one through a resolver. Inject dependencies and unit-test each algorithm. Keep a simple conditional when behavior is small and stable; avoid creating abstractions without meaningful variation.',
      ),
      1 => 
      array (
        'question' => 'Which Strategy decisions and evidence must be traced for \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\'?',
        'answer' => 'contract: For Strategy, explain contract with concrete evidence such as contract, interface and connect that evidence to the decision \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\'. implementations: For Strategy, explain implementations with concrete evidence such as strateg, carrier and connect that evidence to the decision \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\'. resolver: For Strategy, explain resolver with concrete evidence such as resolver, resolve, factory and connect that evidence to the decision \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\'. tradeoff: For Strategy, explain tradeoff with concrete evidence such as overkill, simple, stable and connect that evidence to the decision \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Strategy to resolve \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\'?',
        'answer' => 'The team is implementing Strategy and must resolve this concrete requirement: Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill? Acceptance evidence covers contract, implementations, resolver, tradeoff, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Strategy while answering \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\', and which evidence confirms recovery?',
        'answer' => 'The Strategy implementation answers \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\' without proving contract. The result can appear correct while tradeoff remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Strategy and must resolve this concrete requirement: Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill? Acceptance evidence covers contract, implementations, resolver, tradeoff, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Define a ShippingStrategy contract with quote(), implement carrier-specific strategies and choose one through a resolver. Inject dependencies and unit-test each algorithm.',
        'constraints' => 'The Strategy implementation answers \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\' without proving contract. The result can appear correct while tradeoff remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Strategy implementation answers \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\' without proving contract. The result can appear correct while tradeoff remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Strategy guarantee no longer holds for the scenario.',
        'prevention' => 'Verify contract with a focused assertion, state query, log, metric, or reproducible operational check for Strategy.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify tradeoff with a focused assertion, state query, log, metric, or reproducible operational check for Strategy.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Strategy when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Strategy when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify contract with a focused assertion, state query, log, metric, or reproducible operational check for Strategy.',
      1 => 'Verify implementations with a focused assertion, state query, log, metric, or reproducible operational check for Strategy.',
      2 => 'Verify resolver with a focused assertion, state query, log, metric, or reproducible operational check for Strategy.',
      3 => 'Verify tradeoff with a focused assertion, state query, log, metric, or reproducible operational check for Strategy.',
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
      'description' => 'For Strategy, explain contract with concrete evidence such as contract, interface and connect that evidence to the decision \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\'.',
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
      'label' => 'implementations',
      'description' => 'For Strategy, explain implementations with concrete evidence such as strateg, carrier and connect that evidence to the decision \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\'.',
      'terms' => 
      array (
        0 => 'strateg',
        1 => 'carrier',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'strateg',
        ),
        1 => 
        array (
          0 => 'carrier',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'resolver',
      'description' => 'For Strategy, explain resolver with concrete evidence such as resolver, resolve, factory and connect that evidence to the decision \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\'.',
      'terms' => 
      array (
        0 => 'resolver',
        1 => 'resolve',
        2 => 'factory',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'resolver',
        ),
        1 => 
        array (
          0 => 'resolve',
        ),
        2 => 
        array (
          0 => 'factory',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'tradeoff',
      'description' => 'For Strategy, explain tradeoff with concrete evidence such as overkill, simple, stable and connect that evidence to the decision \'Shipping calculation has a growing switch for each carrier. How could Strategy help, and when would it be overkill?\'.',
      'terms' => 
      array (
        0 => 'overkill',
        1 => 'simple',
        2 => 'stable',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'overkill',
        ),
        1 => 
        array (
          0 => 'simple',
        ),
        2 => 
        array (
          0 => 'stable',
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
