<?php

return array (
  'legacyKey' => '18-1',
  'slug' => 'factories-and-isolation-1',
  'title' => 'Factories and isolation',
  'position' => 1,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Factories and isolation, apply it to the decision \'Your tests pass individually but fail as a suite. How do you investigate shared state?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Look for order dependence in database fixtures, cache, static variables, environment, time and files. Use factories with explicit relevant state, isolate or reset external stores and freeze time where needed.

The core idea
Run in varied order and parallel safely, keeping assertions independent of incidental IDs or timestamps.

Treat Factories and isolation as a contract at the boundary raised by this question: Your tests pass individually but fail as a suite. How do you investigate shared state? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Factories and isolation from the scenario input through the decision point to the result for \'Your tests pass individually but fail as a suite. How do you investigate shared state?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Factories and isolation and must resolve this concrete requirement: Your tests pass individually but fail as a suite. How do you investigate shared state? Acceptance evidence covers shared state, factories, time isolation, order independence, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Factories and isolation decision answers \'Your tests pass individually but fail as a suite. How do you investigate shared state?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Factories and isolation implementation answers \'Your tests pass individually but fail as a suite. How do you investigate shared state?\' without proving shared state. The result can appear correct while order independence remains unverified, leaving the exact failure named by the question undetected.

Correct the Factories and isolation design for \'Your tests pass individually but fail as a suite. How do you investigate shared state?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Factories and isolation for \'Your tests pass individually but fail as a suite. How do you investigate shared state?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Look for order dependence in database fixtures, cache, static variables, environment, time and files. Use factories with explicit relevant state, isolate or reset external stores and freeze time where needed.',
    'practical_example' => 'The team is implementing Factories and isolation and must resolve this concrete requirement: Your tests pass individually but fail as a suite. How do you investigate shared state? Acceptance evidence covers shared state, factories, time isolation, order independence, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'Your tests pass individually but fail as a suite. How do you investigate shared state? Answer requirements: address shared state; factories; time isolation; order independence. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Look for order dependence in database fixtures, cache, static variables, environment, time and files. Use factories with explicit relevant state, isolate or reset external stores and freeze time where needed. Run in varied order and parallel safely, keeping assertions independent of incidental IDs or timestamps. Look for order dependence in database fixtures, cache, static variables, environment, time and files. Use factories with explicit relevant state, isolate or reset external stores and freeze time where needed. The main failure to prevent is: The Factories and isolation implementation answers \'Your tests pass individually but fail as a suite. How do you investigate shared state?\' without proving shared state. The result can appear correct while order independence remains unverified, leaving the exact failure named by the question undetected. Verify shared state with a focused assertion, state query, log, metric, or reproducible operational check for Factories and isolation.',
    'code' => NULL,
    'reference_solution' => 'Look for order dependence in database fixtures, cache, static variables, environment, time and files. Use factories with explicit relevant state, isolate or reset external stores and freeze time where needed. Run in varied order and parallel safely, keeping assertions independent of incidental IDs or timestamps. Look for order dependence in database fixtures, cache, static variables, environment, time and files. Use factories with explicit relevant state, isolate or reset external stores and freeze time where needed. The main failure to prevent is: The Factories and isolation implementation answers \'Your tests pass individually but fail as a suite. How do you investigate shared state?\' without proving shared state. The result can appear correct while order independence remains unverified, leaving the exact failure named by the question undetected. Verify shared state with a focused assertion, state query, log, metric, or reproducible operational check for Factories and isolation.',
    'common_mistake' => 'The Factories and isolation implementation answers \'Your tests pass individually but fail as a suite. How do you investigate shared state?\' without proving shared state. The result can appear correct while order independence remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Factories and isolation implementation answers \'Your tests pass individually but fail as a suite. How do you investigate shared state?\' without proving shared state. The result can appear correct while order independence remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'factories',
      1 => 'and',
      2 => 'isolation',
      3 => 'state',
      4 => 'cache',
      5 => 'factory',
      6 => 'time',
      7 => 'freeze',
      8 => 'order',
      9 => 'parallel',
    ),
    'brief' => 'Look for order dependence in database fixtures, cache, static variables, environment, time and files. Use factories with explicit relevant state, isolate or reset external stores and freeze time where needed.',
    'definition' => 'Look for order dependence in database fixtures, cache, static variables, environment, time and files. Use factories with explicit relevant state, isolate or reset external stores and freeze time where needed. Run in varied order and parallel safely, keeping assertions independent of incidental IDs or timestamps.',
    'overview' => 
    array (
      'summary' => 'Look for order dependence in database fixtures, cache, static variables, environment, time and files. Use factories with explicit relevant state, isolate or reset external stores and freeze time where needed.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'Your tests pass individually but fail as a suite. How do you investigate shared state?\' can violate the Factories and isolation guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Factories and isolation, apply it to the decision \'Your tests pass individually but fail as a suite. How do you investigate shared state?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Factories and isolation guarantees for \'Your tests pass individually but fail as a suite. How do you investigate shared state?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'shared state',
        'explanation' => 'For Factories and isolation, explain shared state with concrete evidence such as state, cache and connect that evidence to the decision \'Your tests pass individually but fail as a suite. How do you investigate shared state?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'factories',
        'explanation' => 'For Factories and isolation, explain factories with concrete evidence such as factory, factories and connect that evidence to the decision \'Your tests pass individually but fail as a suite. How do you investigate shared state?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'time isolation',
        'explanation' => 'For Factories and isolation, explain time isolation with concrete evidence such as time, freeze and connect that evidence to the decision \'Your tests pass individually but fail as a suite. How do you investigate shared state?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'order independence',
        'explanation' => 'For Factories and isolation, explain order independence with concrete evidence such as order, parallel and connect that evidence to the decision \'Your tests pass individually but fail as a suite. How do you investigate shared state?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'Your tests pass individually but fail as a suite. How do you investigate shared state?\', locate the first state or assumption that can violate the Factories and isolation guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Run in varied order and parallel safely, keeping assertions independent of incidental IDs or timestamps.',
          1 => 'Treat Factories and isolation as a contract at the boundary raised by this question: Your tests pass individually but fail as a suite. How do you investigate shared state? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Factories and isolation from the scenario input through the decision point to the result for \'Your tests pass individually but fail as a suite. How do you investigate shared state?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'shared state: For Factories and isolation, explain shared state with concrete evidence such as state, cache and connect that evidence to the decision \'Your tests pass individually but fail as a suite. How do you investigate shared state?\'.',
          1 => 'factories: For Factories and isolation, explain factories with concrete evidence such as factory, factories and connect that evidence to the decision \'Your tests pass individually but fail as a suite. How do you investigate shared state?\'.',
          2 => 'time isolation: For Factories and isolation, explain time isolation with concrete evidence such as time, freeze and connect that evidence to the decision \'Your tests pass individually but fail as a suite. How do you investigate shared state?\'.',
          3 => 'order independence: For Factories and isolation, explain order independence with concrete evidence such as order, parallel and connect that evidence to the decision \'Your tests pass individually but fail as a suite. How do you investigate shared state?\'.',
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
          0 => 'The team is implementing Factories and isolation and must resolve this concrete requirement: Your tests pass individually but fail as a suite. How do you investigate shared state? Acceptance evidence covers shared state, factories, time isolation, order independence, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Factories and isolation decision answers \'Your tests pass individually but fail as a suite. How do you investigate shared state?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'Your tests pass individually but fail as a suite. How do you investigate shared state?\'.',
          1 => 'Decision: apply the Factories and isolation rule at the component that owns the invariant.',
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
          0 => 'The Factories and isolation implementation answers \'Your tests pass individually but fail as a suite. How do you investigate shared state?\' without proving shared state. The result can appear correct while order independence remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Factories and isolation design for \'Your tests pass individually but fail as a suite. How do you investigate shared state?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Factories and isolation for \'Your tests pass individually but fail as a suite. How do you investigate shared state?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify shared state with a focused assertion, state query, log, metric, or reproducible operational check for Factories and isolation.',
          1 => 'Verify factories with a focused assertion, state query, log, metric, or reproducible operational check for Factories and isolation.',
          2 => 'Verify time isolation with a focused assertion, state query, log, metric, or reproducible operational check for Factories and isolation.',
          3 => 'Verify order independence with a focused assertion, state query, log, metric, or reproducible operational check for Factories and isolation.',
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
        'title' => 'shared state',
        'description' => 'For Factories and isolation, explain shared state with concrete evidence such as state, cache and connect that evidence to the decision \'Your tests pass individually but fail as a suite. How do you investigate shared state?\'.',
      ),
      1 => 
      array (
        'title' => 'factories',
        'description' => 'For Factories and isolation, explain factories with concrete evidence such as factory, factories and connect that evidence to the decision \'Your tests pass individually but fail as a suite. How do you investigate shared state?\'.',
      ),
      2 => 
      array (
        'title' => 'time isolation',
        'description' => 'For Factories and isolation, explain time isolation with concrete evidence such as time, freeze and connect that evidence to the decision \'Your tests pass individually but fail as a suite. How do you investigate shared state?\'.',
      ),
      3 => 
      array (
        'title' => 'order independence',
        'description' => 'For Factories and isolation, explain order independence with concrete evidence such as order, parallel and connect that evidence to the decision \'Your tests pass individually but fail as a suite. How do you investigate shared state?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Factories and isolation decision',
      'scenario' => 'The team is implementing Factories and isolation and must resolve this concrete requirement: Your tests pass individually but fail as a suite. How do you investigate shared state? Acceptance evidence covers shared state, factories, time isolation, order independence, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'Your tests pass individually but fail as a suite. How do you investigate shared state?',
      'decision' => 'Look for order dependence in database fixtures, cache, static variables, environment, time and files. Use factories with explicit relevant state, isolate or reset external stores and freeze time where needed.',
      'outcome' => 'An observable result that satisfies the Factories and isolation guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Factories and isolation design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Factories and isolation worked artifact',
        'purpose' => 'Inspect how the Factories and isolation decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Factories and isolation decision must protect.',
        ),
        'content' => 'Decision: Factories and isolation
Question: Your tests pass individually but fail as a suite. How do you investigate shared state?
Required guarantee: Look for order dependence in database fixtures, cache, static variables, environment, time and files. Use factories with explicit relevant state, isolate or reset external stores and freeze time where needed.
Failure to prevent: The Factories and isolation implementation answers \'Your tests pass individually but fail as a suite. How do you investigate shared state?\' without proving shared state. The result can appear correct while order independence remains unverified, leaving the exact failure named by the question undetected.
Evidence: shared state; factories; time isolation; order independence',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Factories and isolation.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Factories and isolation guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Factories and isolation implementation answers \'Your tests pass individually but fail as a suite. How do you investigate shared state?\' without proving shared state. The result can appear correct while order independence remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Factories and isolation result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Factories and isolation and must resolve this concrete requirement: Your tests pass individually but fail as a suite. How do you investigate shared state? Acceptance evidence covers shared state, factories, time isolation, order independence, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Factories and isolation implementation answers \'Your tests pass individually but fail as a suite. How do you investigate shared state?\' without proving shared state. The result can appear correct while order independence remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify shared state with a focused assertion, state query, log, metric, or reproducible operational check for Factories and isolation.',
        1 => 'Verify factories with a focused assertion, state query, log, metric, or reproducible operational check for Factories and isolation.',
        2 => 'Verify time isolation with a focused assertion, state query, log, metric, or reproducible operational check for Factories and isolation.',
        3 => 'Verify order independence with a focused assertion, state query, log, metric, or reproducible operational check for Factories and isolation.',
      ),
      'verification' => 
      array (
        0 => 'Verify shared state with a focused assertion, state query, log, metric, or reproducible operational check for Factories and isolation.',
        1 => 'Verify factories with a focused assertion, state query, log, metric, or reproducible operational check for Factories and isolation.',
        2 => 'Verify time isolation with a focused assertion, state query, log, metric, or reproducible operational check for Factories and isolation.',
        3 => 'Verify order independence with a focused assertion, state query, log, metric, or reproducible operational check for Factories and isolation.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Factories and isolation provide when answering \'Your tests pass individually but fail as a suite. How do you investigate shared state?\'?',
        'answer' => 'Look for order dependence in database fixtures, cache, static variables, environment, time and files. Use factories with explicit relevant state, isolate or reset external stores and freeze time where needed. Run in varied order and parallel safely, keeping assertions independent of incidental IDs or timestamps.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Factories and isolation decisions and evidence must be traced for \'Your tests pass individually but fail as a suite. How do you investigate shared state?\'?',
        'answer' => 'shared state: For Factories and isolation, explain shared state with concrete evidence such as state, cache and connect that evidence to the decision \'Your tests pass individually but fail as a suite. How do you investigate shared state?\'. factories: For Factories and isolation, explain factories with concrete evidence such as factory, factories and connect that evidence to the decision \'Your tests pass individually but fail as a suite. How do you investigate shared state?\'. time isolation: For Factories and isolation, explain time isolation with concrete evidence such as time, freeze and connect that evidence to the decision \'Your tests pass individually but fail as a suite. How do you investigate shared state?\'. order independence: For Factories and isolation, explain order independence with concrete evidence such as order, parallel and connect that evidence to the decision \'Your tests pass individually but fail as a suite. How do you investigate shared state?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Factories and isolation to resolve \'Your tests pass individually but fail as a suite. How do you investigate shared state?\'?',
        'answer' => 'The team is implementing Factories and isolation and must resolve this concrete requirement: Your tests pass individually but fail as a suite. How do you investigate shared state? Acceptance evidence covers shared state, factories, time isolation, order independence, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Factories and isolation while answering \'Your tests pass individually but fail as a suite. How do you investigate shared state?\', and which evidence confirms recovery?',
        'answer' => 'The Factories and isolation implementation answers \'Your tests pass individually but fail as a suite. How do you investigate shared state?\' without proving shared state. The result can appear correct while order independence remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Factories and isolation',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Factories and isolation guarantee with the simplest alternative that could answer \'Your tests pass individually but fail as a suite. How do you investigate shared state?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Factories and isolation, trade off shared state against implementation complexity and the cost of proving its evidence in production for \'Your tests pass individually but fail as a suite. How do you investigate shared state?\'.',
          1 => 'For Factories and isolation, trade off factories against implementation complexity and the cost of proving its evidence in production for \'Your tests pass individually but fail as a suite. How do you investigate shared state?\'.',
          2 => 'For Factories and isolation, trade off time isolation against implementation complexity and the cost of proving its evidence in production for \'Your tests pass individually but fail as a suite. How do you investigate shared state?\'.',
          3 => 'For Factories and isolation, trade off order independence against implementation complexity and the cost of proving its evidence in production for \'Your tests pass individually but fail as a suite. How do you investigate shared state?\'.',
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
        'term' => 'shared state',
        'definition' => 'For Factories and isolation, explain shared state with concrete evidence such as state, cache and connect that evidence to the decision \'Your tests pass individually but fail as a suite. How do you investigate shared state?\'. Evidence vocabulary: state, cache.',
      ),
      1 => 
      array (
        'term' => 'factories',
        'definition' => 'For Factories and isolation, explain factories with concrete evidence such as factory, factories and connect that evidence to the decision \'Your tests pass individually but fail as a suite. How do you investigate shared state?\'. Evidence vocabulary: factory, factories.',
      ),
      2 => 
      array (
        'term' => 'time isolation',
        'definition' => 'For Factories and isolation, explain time isolation with concrete evidence such as time, freeze and connect that evidence to the decision \'Your tests pass individually but fail as a suite. How do you investigate shared state?\'. Evidence vocabulary: time, freeze.',
      ),
      3 => 
      array (
        'term' => 'order independence',
        'definition' => 'For Factories and isolation, explain order independence with concrete evidence such as order, parallel and connect that evidence to the decision \'Your tests pass individually but fail as a suite. How do you investigate shared state?\'. Evidence vocabulary: order, parallel.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Factories and isolation provide when answering \'Your tests pass individually but fail as a suite. How do you investigate shared state?\'?',
        'answer' => 'Look for order dependence in database fixtures, cache, static variables, environment, time and files. Use factories with explicit relevant state, isolate or reset external stores and freeze time where needed. Run in varied order and parallel safely, keeping assertions independent of incidental IDs or timestamps.',
      ),
      1 => 
      array (
        'question' => 'Which Factories and isolation decisions and evidence must be traced for \'Your tests pass individually but fail as a suite. How do you investigate shared state?\'?',
        'answer' => 'shared state: For Factories and isolation, explain shared state with concrete evidence such as state, cache and connect that evidence to the decision \'Your tests pass individually but fail as a suite. How do you investigate shared state?\'. factories: For Factories and isolation, explain factories with concrete evidence such as factory, factories and connect that evidence to the decision \'Your tests pass individually but fail as a suite. How do you investigate shared state?\'. time isolation: For Factories and isolation, explain time isolation with concrete evidence such as time, freeze and connect that evidence to the decision \'Your tests pass individually but fail as a suite. How do you investigate shared state?\'. order independence: For Factories and isolation, explain order independence with concrete evidence such as order, parallel and connect that evidence to the decision \'Your tests pass individually but fail as a suite. How do you investigate shared state?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Factories and isolation to resolve \'Your tests pass individually but fail as a suite. How do you investigate shared state?\'?',
        'answer' => 'The team is implementing Factories and isolation and must resolve this concrete requirement: Your tests pass individually but fail as a suite. How do you investigate shared state? Acceptance evidence covers shared state, factories, time isolation, order independence, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Factories and isolation while answering \'Your tests pass individually but fail as a suite. How do you investigate shared state?\', and which evidence confirms recovery?',
        'answer' => 'The Factories and isolation implementation answers \'Your tests pass individually but fail as a suite. How do you investigate shared state?\' without proving shared state. The result can appear correct while order independence remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Factories and isolation and must resolve this concrete requirement: Your tests pass individually but fail as a suite. How do you investigate shared state? Acceptance evidence covers shared state, factories, time isolation, order independence, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Look for order dependence in database fixtures, cache, static variables, environment, time and files. Use factories with explicit relevant state, isolate or reset external stores and freeze time where needed.',
        'constraints' => 'The Factories and isolation implementation answers \'Your tests pass individually but fail as a suite. How do you investigate shared state?\' without proving shared state. The result can appear correct while order independence remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Factories and isolation implementation answers \'Your tests pass individually but fail as a suite. How do you investigate shared state?\' without proving shared state. The result can appear correct while order independence remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Factories and isolation guarantee no longer holds for the scenario.',
        'prevention' => 'Verify shared state with a focused assertion, state query, log, metric, or reproducible operational check for Factories and isolation.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify order independence with a focused assertion, state query, log, metric, or reproducible operational check for Factories and isolation.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Factories and isolation when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Factories and isolation when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify shared state with a focused assertion, state query, log, metric, or reproducible operational check for Factories and isolation.',
      1 => 'Verify factories with a focused assertion, state query, log, metric, or reproducible operational check for Factories and isolation.',
      2 => 'Verify time isolation with a focused assertion, state query, log, metric, or reproducible operational check for Factories and isolation.',
      3 => 'Verify order independence with a focused assertion, state query, log, metric, or reproducible operational check for Factories and isolation.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'shared state',
      'description' => 'For Factories and isolation, explain shared state with concrete evidence such as state, cache and connect that evidence to the decision \'Your tests pass individually but fail as a suite. How do you investigate shared state?\'.',
      'terms' => 
      array (
        0 => 'state',
        1 => 'cache',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'state',
        ),
        1 => 
        array (
          0 => 'cache',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'factories',
      'description' => 'For Factories and isolation, explain factories with concrete evidence such as factory, factories and connect that evidence to the decision \'Your tests pass individually but fail as a suite. How do you investigate shared state?\'.',
      'terms' => 
      array (
        0 => 'factory',
        1 => 'factories',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'factory',
        ),
        1 => 
        array (
          0 => 'factories',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'time isolation',
      'description' => 'For Factories and isolation, explain time isolation with concrete evidence such as time, freeze and connect that evidence to the decision \'Your tests pass individually but fail as a suite. How do you investigate shared state?\'.',
      'terms' => 
      array (
        0 => 'time',
        1 => 'freeze',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'time',
        ),
        1 => 
        array (
          0 => 'freeze',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'order independence',
      'description' => 'For Factories and isolation, explain order independence with concrete evidence such as order, parallel and connect that evidence to the decision \'Your tests pass individually but fail as a suite. How do you investigate shared state?\'.',
      'terms' => 
      array (
        0 => 'order',
        1 => 'parallel',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'order',
        ),
        1 => 
        array (
          0 => 'parallel',
        ),
      ),
      'weight' => 1,
    ),
  ),
  'sourceKeys' => 
  array (
    0 => 'postgresql-docs',
    1 => 'google-sre',
    2 => 'github-actions',
  ),
);
