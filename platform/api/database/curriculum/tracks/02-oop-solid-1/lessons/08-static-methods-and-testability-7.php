<?php

return array (
  'legacyKey' => '1-7',
  'slug' => 'static-methods-and-testability-7',
  'title' => 'Static methods and testability',
  'position' => 7,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Static methods and testability, apply it to the decision \'A service calls static Clock::now and global config. How would you make its tests deterministic?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Inject a Clock and explicit configuration values or a configuration object. Use a fixed clock in unit tests and test boundary times.

The core idea
Keep pure static utilities where appropriate, but avoid hidden mutable global dependencies in business logic.

Treat Static methods and testability as a contract at the boundary raised by this question: A service calls static Clock::now and global config. How would you make its tests deterministic? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Static methods and testability from the scenario input through the decision point to the result for \'A service calls static Clock::now and global config. How would you make its tests deterministic?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Static methods and testability and must resolve this concrete requirement: A service calls static Clock::now and global config. How would you make its tests deterministic? Acceptance evidence covers Clock injection, fixed time, explicit config, pure distinction, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Static methods and testability decision answers \'A service calls static Clock::now and global config. How would you make its tests deterministic?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Static methods and testability implementation answers \'A service calls static Clock::now and global config. How would you make its tests deterministic?\' without proving Clock injection. The result can appear correct while pure distinction remains unverified, leaving the exact failure named by the question undetected.

Correct the Static methods and testability design for \'A service calls static Clock::now and global config. How would you make its tests deterministic?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Static methods and testability for \'A service calls static Clock::now and global config. How would you make its tests deterministic?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Inject a Clock and explicit configuration values or a configuration object. Use a fixed clock in unit tests and test boundary times.',
    'practical_example' => 'The team is implementing Static methods and testability and must resolve this concrete requirement: A service calls static Clock::now and global config. How would you make its tests deterministic? Acceptance evidence covers Clock injection, fixed time, explicit config, pure distinction, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'A service calls static Clock::now and global config. How would you make its tests deterministic? Answer requirements: address Clock injection; fixed time; explicit config; pure distinction. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Inject a Clock and explicit configuration values or a configuration object. Use a fixed clock in unit tests and test boundary times. Keep pure static utilities where appropriate, but avoid hidden mutable global dependencies in business logic. Inject a Clock and explicit configuration values or a configuration object. Use a fixed clock in unit tests and test boundary times. The main failure to prevent is: The Static methods and testability implementation answers \'A service calls static Clock::now and global config. How would you make its tests deterministic?\' without proving Clock injection. The result can appear correct while pure distinction remains unverified, leaving the exact failure named by the question undetected. Verify Clock injection with a focused assertion, state query, log, metric, or reproducible operational check for Static methods and testability.',
    'code' => NULL,
    'reference_solution' => 'Inject a Clock and explicit configuration values or a configuration object. Use a fixed clock in unit tests and test boundary times. Keep pure static utilities where appropriate, but avoid hidden mutable global dependencies in business logic. Inject a Clock and explicit configuration values or a configuration object. Use a fixed clock in unit tests and test boundary times. The main failure to prevent is: The Static methods and testability implementation answers \'A service calls static Clock::now and global config. How would you make its tests deterministic?\' without proving Clock injection. The result can appear correct while pure distinction remains unverified, leaving the exact failure named by the question undetected. Verify Clock injection with a focused assertion, state query, log, metric, or reproducible operational check for Static methods and testability.',
    'common_mistake' => 'The Static methods and testability implementation answers \'A service calls static Clock::now and global config. How would you make its tests deterministic?\' without proving Clock injection. The result can appear correct while pure distinction remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Static methods and testability implementation answers \'A service calls static Clock::now and global config. How would you make its tests deterministic?\' without proving Clock injection. The result can appear correct while pure distinction remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'static',
      1 => 'methods',
      2 => 'and',
      3 => 'testability',
      4 => 'clock',
      5 => 'inject',
      6 => 'fixed',
      7 => 'fake',
      8 => 'config',
      9 => 'pure',
    ),
    'brief' => 'Inject a Clock and explicit configuration values or a configuration object. Use a fixed clock in unit tests and test boundary times.',
    'definition' => 'Inject a Clock and explicit configuration values or a configuration object. Use a fixed clock in unit tests and test boundary times. Keep pure static utilities where appropriate, but avoid hidden mutable global dependencies in business logic.',
    'overview' => 
    array (
      'summary' => 'Inject a Clock and explicit configuration values or a configuration object. Use a fixed clock in unit tests and test boundary times.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'A service calls static Clock::now and global config. How would you make its tests deterministic?\' can violate the Static methods and testability guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Static methods and testability, apply it to the decision \'A service calls static Clock::now and global config. How would you make its tests deterministic?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Static methods and testability guarantees for \'A service calls static Clock::now and global config. How would you make its tests deterministic?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'Clock injection',
        'explanation' => 'For Static methods and testability, explain Clock injection with concrete evidence such as clock, inject and connect that evidence to the decision \'A service calls static Clock::now and global config. How would you make its tests deterministic?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'fixed time',
        'explanation' => 'For Static methods and testability, explain fixed time with concrete evidence such as fixed, fake and connect that evidence to the decision \'A service calls static Clock::now and global config. How would you make its tests deterministic?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'explicit config',
        'explanation' => 'For Static methods and testability, explain explicit config with concrete evidence such as config and connect that evidence to the decision \'A service calls static Clock::now and global config. How would you make its tests deterministic?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'pure distinction',
        'explanation' => 'For Static methods and testability, explain pure distinction with concrete evidence such as pure and connect that evidence to the decision \'A service calls static Clock::now and global config. How would you make its tests deterministic?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'A service calls static Clock::now and global config. How would you make its tests deterministic?\', locate the first state or assumption that can violate the Static methods and testability guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Keep pure static utilities where appropriate, but avoid hidden mutable global dependencies in business logic.',
          1 => 'Treat Static methods and testability as a contract at the boundary raised by this question: A service calls static Clock::now and global config. How would you make its tests deterministic? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Static methods and testability from the scenario input through the decision point to the result for \'A service calls static Clock::now and global config. How would you make its tests deterministic?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'Clock injection: For Static methods and testability, explain Clock injection with concrete evidence such as clock, inject and connect that evidence to the decision \'A service calls static Clock::now and global config. How would you make its tests deterministic?\'.',
          1 => 'fixed time: For Static methods and testability, explain fixed time with concrete evidence such as fixed, fake and connect that evidence to the decision \'A service calls static Clock::now and global config. How would you make its tests deterministic?\'.',
          2 => 'explicit config: For Static methods and testability, explain explicit config with concrete evidence such as config and connect that evidence to the decision \'A service calls static Clock::now and global config. How would you make its tests deterministic?\'.',
          3 => 'pure distinction: For Static methods and testability, explain pure distinction with concrete evidence such as pure and connect that evidence to the decision \'A service calls static Clock::now and global config. How would you make its tests deterministic?\'.',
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
          0 => 'The team is implementing Static methods and testability and must resolve this concrete requirement: A service calls static Clock::now and global config. How would you make its tests deterministic? Acceptance evidence covers Clock injection, fixed time, explicit config, pure distinction, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Static methods and testability decision answers \'A service calls static Clock::now and global config. How would you make its tests deterministic?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'A service calls static Clock::now and global config. How would you make its tests deterministic?\'.',
          1 => 'Decision: apply the Static methods and testability rule at the component that owns the invariant.',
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
          0 => 'The Static methods and testability implementation answers \'A service calls static Clock::now and global config. How would you make its tests deterministic?\' without proving Clock injection. The result can appear correct while pure distinction remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Static methods and testability design for \'A service calls static Clock::now and global config. How would you make its tests deterministic?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Static methods and testability for \'A service calls static Clock::now and global config. How would you make its tests deterministic?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify Clock injection with a focused assertion, state query, log, metric, or reproducible operational check for Static methods and testability.',
          1 => 'Verify fixed time with a focused assertion, state query, log, metric, or reproducible operational check for Static methods and testability.',
          2 => 'Verify explicit config with a focused assertion, state query, log, metric, or reproducible operational check for Static methods and testability.',
          3 => 'Verify pure distinction with a focused assertion, state query, log, metric, or reproducible operational check for Static methods and testability.',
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
        'title' => 'Clock injection',
        'description' => 'For Static methods and testability, explain Clock injection with concrete evidence such as clock, inject and connect that evidence to the decision \'A service calls static Clock::now and global config. How would you make its tests deterministic?\'.',
      ),
      1 => 
      array (
        'title' => 'fixed time',
        'description' => 'For Static methods and testability, explain fixed time with concrete evidence such as fixed, fake and connect that evidence to the decision \'A service calls static Clock::now and global config. How would you make its tests deterministic?\'.',
      ),
      2 => 
      array (
        'title' => 'explicit config',
        'description' => 'For Static methods and testability, explain explicit config with concrete evidence such as config and connect that evidence to the decision \'A service calls static Clock::now and global config. How would you make its tests deterministic?\'.',
      ),
      3 => 
      array (
        'title' => 'pure distinction',
        'description' => 'For Static methods and testability, explain pure distinction with concrete evidence such as pure and connect that evidence to the decision \'A service calls static Clock::now and global config. How would you make its tests deterministic?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Static methods and testability decision',
      'scenario' => 'The team is implementing Static methods and testability and must resolve this concrete requirement: A service calls static Clock::now and global config. How would you make its tests deterministic? Acceptance evidence covers Clock injection, fixed time, explicit config, pure distinction, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'A service calls static Clock::now and global config. How would you make its tests deterministic?',
      'decision' => 'Inject a Clock and explicit configuration values or a configuration object. Use a fixed clock in unit tests and test boundary times.',
      'outcome' => 'An observable result that satisfies the Static methods and testability guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Static methods and testability design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Static methods and testability worked artifact',
        'purpose' => 'Inspect how the Static methods and testability decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Static methods and testability decision must protect.',
        ),
        'content' => 'Decision: Static methods and testability
Question: A service calls static Clock::now and global config. How would you make its tests deterministic?
Required guarantee: Inject a Clock and explicit configuration values or a configuration object. Use a fixed clock in unit tests and test boundary times.
Failure to prevent: The Static methods and testability implementation answers \'A service calls static Clock::now and global config. How would you make its tests deterministic?\' without proving Clock injection. The result can appear correct while pure distinction remains unverified, leaving the exact failure named by the question undetected.
Evidence: Clock injection; fixed time; explicit config; pure distinction',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Static methods and testability.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Static methods and testability guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Static methods and testability implementation answers \'A service calls static Clock::now and global config. How would you make its tests deterministic?\' without proving Clock injection. The result can appear correct while pure distinction remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Static methods and testability result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Static methods and testability and must resolve this concrete requirement: A service calls static Clock::now and global config. How would you make its tests deterministic? Acceptance evidence covers Clock injection, fixed time, explicit config, pure distinction, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Static methods and testability implementation answers \'A service calls static Clock::now and global config. How would you make its tests deterministic?\' without proving Clock injection. The result can appear correct while pure distinction remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify Clock injection with a focused assertion, state query, log, metric, or reproducible operational check for Static methods and testability.',
        1 => 'Verify fixed time with a focused assertion, state query, log, metric, or reproducible operational check for Static methods and testability.',
        2 => 'Verify explicit config with a focused assertion, state query, log, metric, or reproducible operational check for Static methods and testability.',
        3 => 'Verify pure distinction with a focused assertion, state query, log, metric, or reproducible operational check for Static methods and testability.',
      ),
      'verification' => 
      array (
        0 => 'Verify Clock injection with a focused assertion, state query, log, metric, or reproducible operational check for Static methods and testability.',
        1 => 'Verify fixed time with a focused assertion, state query, log, metric, or reproducible operational check for Static methods and testability.',
        2 => 'Verify explicit config with a focused assertion, state query, log, metric, or reproducible operational check for Static methods and testability.',
        3 => 'Verify pure distinction with a focused assertion, state query, log, metric, or reproducible operational check for Static methods and testability.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Static methods and testability provide when answering \'A service calls static Clock::now and global config. How would you make its tests deterministic?\'?',
        'answer' => 'Inject a Clock and explicit configuration values or a configuration object. Use a fixed clock in unit tests and test boundary times. Keep pure static utilities where appropriate, but avoid hidden mutable global dependencies in business logic.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Static methods and testability decisions and evidence must be traced for \'A service calls static Clock::now and global config. How would you make its tests deterministic?\'?',
        'answer' => 'Clock injection: For Static methods and testability, explain Clock injection with concrete evidence such as clock, inject and connect that evidence to the decision \'A service calls static Clock::now and global config. How would you make its tests deterministic?\'. fixed time: For Static methods and testability, explain fixed time with concrete evidence such as fixed, fake and connect that evidence to the decision \'A service calls static Clock::now and global config. How would you make its tests deterministic?\'. explicit config: For Static methods and testability, explain explicit config with concrete evidence such as config and connect that evidence to the decision \'A service calls static Clock::now and global config. How would you make its tests deterministic?\'. pure distinction: For Static methods and testability, explain pure distinction with concrete evidence such as pure and connect that evidence to the decision \'A service calls static Clock::now and global config. How would you make its tests deterministic?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Static methods and testability to resolve \'A service calls static Clock::now and global config. How would you make its tests deterministic?\'?',
        'answer' => 'The team is implementing Static methods and testability and must resolve this concrete requirement: A service calls static Clock::now and global config. How would you make its tests deterministic? Acceptance evidence covers Clock injection, fixed time, explicit config, pure distinction, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Static methods and testability while answering \'A service calls static Clock::now and global config. How would you make its tests deterministic?\', and which evidence confirms recovery?',
        'answer' => 'The Static methods and testability implementation answers \'A service calls static Clock::now and global config. How would you make its tests deterministic?\' without proving Clock injection. The result can appear correct while pure distinction remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Static methods and testability',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Static methods and testability guarantee with the simplest alternative that could answer \'A service calls static Clock::now and global config. How would you make its tests deterministic?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Static methods and testability, trade off Clock injection against implementation complexity and the cost of proving its evidence in production for \'A service calls static Clock::now and global config. How would you make its tests deterministic?\'.',
          1 => 'For Static methods and testability, trade off fixed time against implementation complexity and the cost of proving its evidence in production for \'A service calls static Clock::now and global config. How would you make its tests deterministic?\'.',
          2 => 'For Static methods and testability, trade off explicit config against implementation complexity and the cost of proving its evidence in production for \'A service calls static Clock::now and global config. How would you make its tests deterministic?\'.',
          3 => 'For Static methods and testability, trade off pure distinction against implementation complexity and the cost of proving its evidence in production for \'A service calls static Clock::now and global config. How would you make its tests deterministic?\'.',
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
        'term' => 'Clock injection',
        'definition' => 'For Static methods and testability, explain Clock injection with concrete evidence such as clock, inject and connect that evidence to the decision \'A service calls static Clock::now and global config. How would you make its tests deterministic?\'. Evidence vocabulary: clock, inject.',
      ),
      1 => 
      array (
        'term' => 'fixed time',
        'definition' => 'For Static methods and testability, explain fixed time with concrete evidence such as fixed, fake and connect that evidence to the decision \'A service calls static Clock::now and global config. How would you make its tests deterministic?\'. Evidence vocabulary: fixed, fake.',
      ),
      2 => 
      array (
        'term' => 'explicit config',
        'definition' => 'For Static methods and testability, explain explicit config with concrete evidence such as config and connect that evidence to the decision \'A service calls static Clock::now and global config. How would you make its tests deterministic?\'. Evidence vocabulary: config.',
      ),
      3 => 
      array (
        'term' => 'pure distinction',
        'definition' => 'For Static methods and testability, explain pure distinction with concrete evidence such as pure and connect that evidence to the decision \'A service calls static Clock::now and global config. How would you make its tests deterministic?\'. Evidence vocabulary: pure.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Static methods and testability provide when answering \'A service calls static Clock::now and global config. How would you make its tests deterministic?\'?',
        'answer' => 'Inject a Clock and explicit configuration values or a configuration object. Use a fixed clock in unit tests and test boundary times. Keep pure static utilities where appropriate, but avoid hidden mutable global dependencies in business logic.',
      ),
      1 => 
      array (
        'question' => 'Which Static methods and testability decisions and evidence must be traced for \'A service calls static Clock::now and global config. How would you make its tests deterministic?\'?',
        'answer' => 'Clock injection: For Static methods and testability, explain Clock injection with concrete evidence such as clock, inject and connect that evidence to the decision \'A service calls static Clock::now and global config. How would you make its tests deterministic?\'. fixed time: For Static methods and testability, explain fixed time with concrete evidence such as fixed, fake and connect that evidence to the decision \'A service calls static Clock::now and global config. How would you make its tests deterministic?\'. explicit config: For Static methods and testability, explain explicit config with concrete evidence such as config and connect that evidence to the decision \'A service calls static Clock::now and global config. How would you make its tests deterministic?\'. pure distinction: For Static methods and testability, explain pure distinction with concrete evidence such as pure and connect that evidence to the decision \'A service calls static Clock::now and global config. How would you make its tests deterministic?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Static methods and testability to resolve \'A service calls static Clock::now and global config. How would you make its tests deterministic?\'?',
        'answer' => 'The team is implementing Static methods and testability and must resolve this concrete requirement: A service calls static Clock::now and global config. How would you make its tests deterministic? Acceptance evidence covers Clock injection, fixed time, explicit config, pure distinction, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Static methods and testability while answering \'A service calls static Clock::now and global config. How would you make its tests deterministic?\', and which evidence confirms recovery?',
        'answer' => 'The Static methods and testability implementation answers \'A service calls static Clock::now and global config. How would you make its tests deterministic?\' without proving Clock injection. The result can appear correct while pure distinction remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Static methods and testability and must resolve this concrete requirement: A service calls static Clock::now and global config. How would you make its tests deterministic? Acceptance evidence covers Clock injection, fixed time, explicit config, pure distinction, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Inject a Clock and explicit configuration values or a configuration object. Use a fixed clock in unit tests and test boundary times.',
        'constraints' => 'The Static methods and testability implementation answers \'A service calls static Clock::now and global config. How would you make its tests deterministic?\' without proving Clock injection. The result can appear correct while pure distinction remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Static methods and testability implementation answers \'A service calls static Clock::now and global config. How would you make its tests deterministic?\' without proving Clock injection. The result can appear correct while pure distinction remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Static methods and testability guarantee no longer holds for the scenario.',
        'prevention' => 'Verify Clock injection with a focused assertion, state query, log, metric, or reproducible operational check for Static methods and testability.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify pure distinction with a focused assertion, state query, log, metric, or reproducible operational check for Static methods and testability.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Static methods and testability when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Static methods and testability when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify Clock injection with a focused assertion, state query, log, metric, or reproducible operational check for Static methods and testability.',
      1 => 'Verify fixed time with a focused assertion, state query, log, metric, or reproducible operational check for Static methods and testability.',
      2 => 'Verify explicit config with a focused assertion, state query, log, metric, or reproducible operational check for Static methods and testability.',
      3 => 'Verify pure distinction with a focused assertion, state query, log, metric, or reproducible operational check for Static methods and testability.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'Clock injection',
      'description' => 'For Static methods and testability, explain Clock injection with concrete evidence such as clock, inject and connect that evidence to the decision \'A service calls static Clock::now and global config. How would you make its tests deterministic?\'.',
      'terms' => 
      array (
        0 => 'clock',
        1 => 'inject',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'clock',
        ),
        1 => 
        array (
          0 => 'inject',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'fixed time',
      'description' => 'For Static methods and testability, explain fixed time with concrete evidence such as fixed, fake and connect that evidence to the decision \'A service calls static Clock::now and global config. How would you make its tests deterministic?\'.',
      'terms' => 
      array (
        0 => 'fixed',
        1 => 'fake',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'fixed',
        ),
        1 => 
        array (
          0 => 'fake',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'explicit config',
      'description' => 'For Static methods and testability, explain explicit config with concrete evidence such as config and connect that evidence to the decision \'A service calls static Clock::now and global config. How would you make its tests deterministic?\'.',
      'terms' => 
      array (
        0 => 'config',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'config',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'pure distinction',
      'description' => 'For Static methods and testability, explain pure distinction with concrete evidence such as pure and connect that evidence to the decision \'A service calls static Clock::now and global config. How would you make its tests deterministic?\'.',
      'terms' => 
      array (
        0 => 'pure',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'pure',
        ),
      ),
      'weight' => 1,
    ),
  ),
  'sourceKeys' => 
  array (
    0 => 'owasp-top-ten',
    1 => 'redis-docs',
    2 => 'postgresql-docs',
  ),
);
