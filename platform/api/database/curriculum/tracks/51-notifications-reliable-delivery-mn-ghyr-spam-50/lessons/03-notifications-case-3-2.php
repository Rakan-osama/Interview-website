<?php

return array (
  'legacyKey' => '50-2',
  'slug' => 'notifications-case-3-2',
  'title' => 'Notifications · Case 3',
  'position' => 2,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Notifications · Case 3, apply it to the decision \'How do you design notification retry policy for transient and permanent failures?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Classify transient and permanent errors. Use bounded backoff and jitter.

The core idea
Apply suppression and rate budgets.

Treat Notifications · Case 3 as a contract at the boundary raised by this question: How do you design notification retry policy for transient and permanent failures? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Notifications · Case 3 from the scenario input through the decision point to the result for \'How do you design notification retry policy for transient and permanent failures?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Notifications · Case 3 and must resolve this concrete requirement: How do you design notification retry policy for transient and permanent failures? Acceptance evidence covers Classify transient and permanent errors, Use bounded backoff and jitter, Apply suppression and rate budgets, Escalate exhausted or unknown outcomes, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Notifications · Case 3 decision answers \'How do you design notification retry policy for transient and permanent failures?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Notifications · Case 3 implementation answers \'How do you design notification retry policy for transient and permanent failures?\' without proving Classify transient and permanent errors. The result can appear correct while Escalate exhausted or unknown outcomes remains unverified, leaving the exact failure named by the question undetected.

Correct the Notifications · Case 3 design for \'How do you design notification retry policy for transient and permanent failures?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Notifications · Case 3 for \'How do you design notification retry policy for transient and permanent failures?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Classify transient and permanent errors. Use bounded backoff and jitter.',
    'practical_example' => 'The team is implementing Notifications · Case 3 and must resolve this concrete requirement: How do you design notification retry policy for transient and permanent failures? Acceptance evidence covers Classify transient and permanent errors, Use bounded backoff and jitter, Apply suppression and rate budgets, Escalate exhausted or unknown outcomes, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'How do you design notification retry policy for transient and permanent failures? Answer requirements: address Classify transient and permanent errors; Use bounded backoff and jitter; Apply suppression and rate budgets; Escalate exhausted or unknown outcomes. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Classify transient and permanent errors. Use bounded backoff and jitter. Apply suppression and rate budgets. Classify transient and permanent errors. Use bounded backoff and jitter. The main failure to prevent is: The Notifications · Case 3 implementation answers \'How do you design notification retry policy for transient and permanent failures?\' without proving Classify transient and permanent errors. The result can appear correct while Escalate exhausted or unknown outcomes remains unverified, leaving the exact failure named by the question undetected. Verify Classify transient and permanent errors with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 3.',
    'code' => NULL,
    'reference_solution' => 'Classify transient and permanent errors. Use bounded backoff and jitter. Apply suppression and rate budgets. Classify transient and permanent errors. Use bounded backoff and jitter. The main failure to prevent is: The Notifications · Case 3 implementation answers \'How do you design notification retry policy for transient and permanent failures?\' without proving Classify transient and permanent errors. The result can appear correct while Escalate exhausted or unknown outcomes remains unverified, leaving the exact failure named by the question undetected. Verify Classify transient and permanent errors with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 3.',
    'common_mistake' => 'The Notifications · Case 3 implementation answers \'How do you design notification retry policy for transient and permanent failures?\' without proving Classify transient and permanent errors. The result can appear correct while Escalate exhausted or unknown outcomes remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Notifications · Case 3 implementation answers \'How do you design notification retry policy for transient and permanent failures?\' without proving Classify transient and permanent errors. The result can appear correct while Escalate exhausted or unknown outcomes remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'notifications',
      1 => 'case',
      2 => 'transient',
      3 => 'permanent',
      4 => 'backoff',
      5 => 'jitter',
      6 => 'suppression',
      7 => 'rate',
      8 => 'unknown',
      9 => 'exhausted',
    ),
    'brief' => 'Classify transient and permanent errors. Use bounded backoff and jitter.',
    'definition' => 'Classify transient and permanent errors. Use bounded backoff and jitter. Apply suppression and rate budgets.',
    'overview' => 
    array (
      'summary' => 'Classify transient and permanent errors. Use bounded backoff and jitter.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'How do you design notification retry policy for transient and permanent failures?\' can violate the Notifications · Case 3 guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Notifications · Case 3, apply it to the decision \'How do you design notification retry policy for transient and permanent failures?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Notifications · Case 3 guarantees for \'How do you design notification retry policy for transient and permanent failures?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'Classify transient and permanent errors',
        'explanation' => 'For Notifications · Case 3, explain Classify transient and permanent errors with concrete evidence such as transient, permanent and connect that evidence to the decision \'How do you design notification retry policy for transient and permanent failures?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'Use bounded backoff and jitter',
        'explanation' => 'For Notifications · Case 3, explain Use bounded backoff and jitter with concrete evidence such as backoff, jitter and connect that evidence to the decision \'How do you design notification retry policy for transient and permanent failures?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'Apply suppression and rate budgets',
        'explanation' => 'For Notifications · Case 3, explain Apply suppression and rate budgets with concrete evidence such as suppression, rate and connect that evidence to the decision \'How do you design notification retry policy for transient and permanent failures?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'Escalate exhausted or unknown outcomes',
        'explanation' => 'For Notifications · Case 3, explain Escalate exhausted or unknown outcomes with concrete evidence such as unknown, exhausted and connect that evidence to the decision \'How do you design notification retry policy for transient and permanent failures?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'How do you design notification retry policy for transient and permanent failures?\', locate the first state or assumption that can violate the Notifications · Case 3 guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Apply suppression and rate budgets.',
          1 => 'Treat Notifications · Case 3 as a contract at the boundary raised by this question: How do you design notification retry policy for transient and permanent failures? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Notifications · Case 3 from the scenario input through the decision point to the result for \'How do you design notification retry policy for transient and permanent failures?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'Classify transient and permanent errors: For Notifications · Case 3, explain Classify transient and permanent errors with concrete evidence such as transient, permanent and connect that evidence to the decision \'How do you design notification retry policy for transient and permanent failures?\'.',
          1 => 'Use bounded backoff and jitter: For Notifications · Case 3, explain Use bounded backoff and jitter with concrete evidence such as backoff, jitter and connect that evidence to the decision \'How do you design notification retry policy for transient and permanent failures?\'.',
          2 => 'Apply suppression and rate budgets: For Notifications · Case 3, explain Apply suppression and rate budgets with concrete evidence such as suppression, rate and connect that evidence to the decision \'How do you design notification retry policy for transient and permanent failures?\'.',
          3 => 'Escalate exhausted or unknown outcomes: For Notifications · Case 3, explain Escalate exhausted or unknown outcomes with concrete evidence such as unknown, exhausted and connect that evidence to the decision \'How do you design notification retry policy for transient and permanent failures?\'.',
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
          0 => 'The team is implementing Notifications · Case 3 and must resolve this concrete requirement: How do you design notification retry policy for transient and permanent failures? Acceptance evidence covers Classify transient and permanent errors, Use bounded backoff and jitter, Apply suppression and rate budgets, Escalate exhausted or unknown outcomes, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Notifications · Case 3 decision answers \'How do you design notification retry policy for transient and permanent failures?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'How do you design notification retry policy for transient and permanent failures?\'.',
          1 => 'Decision: apply the Notifications · Case 3 rule at the component that owns the invariant.',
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
          0 => 'The Notifications · Case 3 implementation answers \'How do you design notification retry policy for transient and permanent failures?\' without proving Classify transient and permanent errors. The result can appear correct while Escalate exhausted or unknown outcomes remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Notifications · Case 3 design for \'How do you design notification retry policy for transient and permanent failures?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Notifications · Case 3 for \'How do you design notification retry policy for transient and permanent failures?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify Classify transient and permanent errors with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 3.',
          1 => 'Verify Use bounded backoff and jitter with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 3.',
          2 => 'Verify Apply suppression and rate budgets with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 3.',
          3 => 'Verify Escalate exhausted or unknown outcomes with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 3.',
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
        'title' => 'Classify transient and permanent errors',
        'description' => 'For Notifications · Case 3, explain Classify transient and permanent errors with concrete evidence such as transient, permanent and connect that evidence to the decision \'How do you design notification retry policy for transient and permanent failures?\'.',
      ),
      1 => 
      array (
        'title' => 'Use bounded backoff and jitter',
        'description' => 'For Notifications · Case 3, explain Use bounded backoff and jitter with concrete evidence such as backoff, jitter and connect that evidence to the decision \'How do you design notification retry policy for transient and permanent failures?\'.',
      ),
      2 => 
      array (
        'title' => 'Apply suppression and rate budgets',
        'description' => 'For Notifications · Case 3, explain Apply suppression and rate budgets with concrete evidence such as suppression, rate and connect that evidence to the decision \'How do you design notification retry policy for transient and permanent failures?\'.',
      ),
      3 => 
      array (
        'title' => 'Escalate exhausted or unknown outcomes',
        'description' => 'For Notifications · Case 3, explain Escalate exhausted or unknown outcomes with concrete evidence such as unknown, exhausted and connect that evidence to the decision \'How do you design notification retry policy for transient and permanent failures?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Notifications · Case 3 decision',
      'scenario' => 'The team is implementing Notifications · Case 3 and must resolve this concrete requirement: How do you design notification retry policy for transient and permanent failures? Acceptance evidence covers Classify transient and permanent errors, Use bounded backoff and jitter, Apply suppression and rate budgets, Escalate exhausted or unknown outcomes, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'How do you design notification retry policy for transient and permanent failures?',
      'decision' => 'Classify transient and permanent errors. Use bounded backoff and jitter.',
      'outcome' => 'An observable result that satisfies the Notifications · Case 3 guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Notifications · Case 3 design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Notifications · Case 3 worked artifact',
        'purpose' => 'Inspect how the Notifications · Case 3 decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Notifications · Case 3 decision must protect.',
        ),
        'content' => 'Decision: Notifications · Case 3
Question: How do you design notification retry policy for transient and permanent failures?
Required guarantee: Classify transient and permanent errors. Use bounded backoff and jitter.
Failure to prevent: The Notifications · Case 3 implementation answers \'How do you design notification retry policy for transient and permanent failures?\' without proving Classify transient and permanent errors. The result can appear correct while Escalate exhausted or unknown outcomes remains unverified, leaving the exact failure named by the question undetected.
Evidence: Classify transient and permanent errors; Use bounded backoff and jitter; Apply suppression and rate budgets; Escalate exhausted or unknown outcomes',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Notifications · Case 3.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Notifications · Case 3 guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Notifications · Case 3 implementation answers \'How do you design notification retry policy for transient and permanent failures?\' without proving Classify transient and permanent errors. The result can appear correct while Escalate exhausted or unknown outcomes remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Notifications · Case 3 result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Notifications · Case 3 and must resolve this concrete requirement: How do you design notification retry policy for transient and permanent failures? Acceptance evidence covers Classify transient and permanent errors, Use bounded backoff and jitter, Apply suppression and rate budgets, Escalate exhausted or unknown outcomes, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Notifications · Case 3 implementation answers \'How do you design notification retry policy for transient and permanent failures?\' without proving Classify transient and permanent errors. The result can appear correct while Escalate exhausted or unknown outcomes remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify Classify transient and permanent errors with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 3.',
        1 => 'Verify Use bounded backoff and jitter with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 3.',
        2 => 'Verify Apply suppression and rate budgets with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 3.',
        3 => 'Verify Escalate exhausted or unknown outcomes with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 3.',
      ),
      'verification' => 
      array (
        0 => 'Verify Classify transient and permanent errors with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 3.',
        1 => 'Verify Use bounded backoff and jitter with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 3.',
        2 => 'Verify Apply suppression and rate budgets with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 3.',
        3 => 'Verify Escalate exhausted or unknown outcomes with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 3.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Notifications · Case 3 provide when answering \'How do you design notification retry policy for transient and permanent failures?\'?',
        'answer' => 'Classify transient and permanent errors. Use bounded backoff and jitter. Apply suppression and rate budgets.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Notifications · Case 3 decisions and evidence must be traced for \'How do you design notification retry policy for transient and permanent failures?\'?',
        'answer' => 'Classify transient and permanent errors: For Notifications · Case 3, explain Classify transient and permanent errors with concrete evidence such as transient, permanent and connect that evidence to the decision \'How do you design notification retry policy for transient and permanent failures?\'. Use bounded backoff and jitter: For Notifications · Case 3, explain Use bounded backoff and jitter with concrete evidence such as backoff, jitter and connect that evidence to the decision \'How do you design notification retry policy for transient and permanent failures?\'. Apply suppression and rate budgets: For Notifications · Case 3, explain Apply suppression and rate budgets with concrete evidence such as suppression, rate and connect that evidence to the decision \'How do you design notification retry policy for transient and permanent failures?\'. Escalate exhausted or unknown outcomes: For Notifications · Case 3, explain Escalate exhausted or unknown outcomes with concrete evidence such as unknown, exhausted and connect that evidence to the decision \'How do you design notification retry policy for transient and permanent failures?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Notifications · Case 3 to resolve \'How do you design notification retry policy for transient and permanent failures?\'?',
        'answer' => 'The team is implementing Notifications · Case 3 and must resolve this concrete requirement: How do you design notification retry policy for transient and permanent failures? Acceptance evidence covers Classify transient and permanent errors, Use bounded backoff and jitter, Apply suppression and rate budgets, Escalate exhausted or unknown outcomes, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Notifications · Case 3 while answering \'How do you design notification retry policy for transient and permanent failures?\', and which evidence confirms recovery?',
        'answer' => 'The Notifications · Case 3 implementation answers \'How do you design notification retry policy for transient and permanent failures?\' without proving Classify transient and permanent errors. The result can appear correct while Escalate exhausted or unknown outcomes remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Notifications · Case 3',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Notifications · Case 3 guarantee with the simplest alternative that could answer \'How do you design notification retry policy for transient and permanent failures?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Notifications · Case 3, trade off Classify transient and permanent errors against implementation complexity and the cost of proving its evidence in production for \'How do you design notification retry policy for transient and permanent failures?\'.',
          1 => 'For Notifications · Case 3, trade off Use bounded backoff and jitter against implementation complexity and the cost of proving its evidence in production for \'How do you design notification retry policy for transient and permanent failures?\'.',
          2 => 'For Notifications · Case 3, trade off Apply suppression and rate budgets against implementation complexity and the cost of proving its evidence in production for \'How do you design notification retry policy for transient and permanent failures?\'.',
          3 => 'For Notifications · Case 3, trade off Escalate exhausted or unknown outcomes against implementation complexity and the cost of proving its evidence in production for \'How do you design notification retry policy for transient and permanent failures?\'.',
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
        'term' => 'Classify transient and permanent errors',
        'definition' => 'For Notifications · Case 3, explain Classify transient and permanent errors with concrete evidence such as transient, permanent and connect that evidence to the decision \'How do you design notification retry policy for transient and permanent failures?\'. Evidence vocabulary: transient, permanent.',
      ),
      1 => 
      array (
        'term' => 'Use bounded backoff and jitter',
        'definition' => 'For Notifications · Case 3, explain Use bounded backoff and jitter with concrete evidence such as backoff, jitter and connect that evidence to the decision \'How do you design notification retry policy for transient and permanent failures?\'. Evidence vocabulary: backoff, jitter.',
      ),
      2 => 
      array (
        'term' => 'Apply suppression and rate budgets',
        'definition' => 'For Notifications · Case 3, explain Apply suppression and rate budgets with concrete evidence such as suppression, rate and connect that evidence to the decision \'How do you design notification retry policy for transient and permanent failures?\'. Evidence vocabulary: suppression, rate.',
      ),
      3 => 
      array (
        'term' => 'Escalate exhausted or unknown outcomes',
        'definition' => 'For Notifications · Case 3, explain Escalate exhausted or unknown outcomes with concrete evidence such as unknown, exhausted and connect that evidence to the decision \'How do you design notification retry policy for transient and permanent failures?\'. Evidence vocabulary: unknown, exhausted.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Notifications · Case 3 provide when answering \'How do you design notification retry policy for transient and permanent failures?\'?',
        'answer' => 'Classify transient and permanent errors. Use bounded backoff and jitter. Apply suppression and rate budgets.',
      ),
      1 => 
      array (
        'question' => 'Which Notifications · Case 3 decisions and evidence must be traced for \'How do you design notification retry policy for transient and permanent failures?\'?',
        'answer' => 'Classify transient and permanent errors: For Notifications · Case 3, explain Classify transient and permanent errors with concrete evidence such as transient, permanent and connect that evidence to the decision \'How do you design notification retry policy for transient and permanent failures?\'. Use bounded backoff and jitter: For Notifications · Case 3, explain Use bounded backoff and jitter with concrete evidence such as backoff, jitter and connect that evidence to the decision \'How do you design notification retry policy for transient and permanent failures?\'. Apply suppression and rate budgets: For Notifications · Case 3, explain Apply suppression and rate budgets with concrete evidence such as suppression, rate and connect that evidence to the decision \'How do you design notification retry policy for transient and permanent failures?\'. Escalate exhausted or unknown outcomes: For Notifications · Case 3, explain Escalate exhausted or unknown outcomes with concrete evidence such as unknown, exhausted and connect that evidence to the decision \'How do you design notification retry policy for transient and permanent failures?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Notifications · Case 3 to resolve \'How do you design notification retry policy for transient and permanent failures?\'?',
        'answer' => 'The team is implementing Notifications · Case 3 and must resolve this concrete requirement: How do you design notification retry policy for transient and permanent failures? Acceptance evidence covers Classify transient and permanent errors, Use bounded backoff and jitter, Apply suppression and rate budgets, Escalate exhausted or unknown outcomes, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Notifications · Case 3 while answering \'How do you design notification retry policy for transient and permanent failures?\', and which evidence confirms recovery?',
        'answer' => 'The Notifications · Case 3 implementation answers \'How do you design notification retry policy for transient and permanent failures?\' without proving Classify transient and permanent errors. The result can appear correct while Escalate exhausted or unknown outcomes remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Notifications · Case 3 and must resolve this concrete requirement: How do you design notification retry policy for transient and permanent failures? Acceptance evidence covers Classify transient and permanent errors, Use bounded backoff and jitter, Apply suppression and rate budgets, Escalate exhausted or unknown outcomes, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Classify transient and permanent errors. Use bounded backoff and jitter.',
        'constraints' => 'The Notifications · Case 3 implementation answers \'How do you design notification retry policy for transient and permanent failures?\' without proving Classify transient and permanent errors. The result can appear correct while Escalate exhausted or unknown outcomes remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Notifications · Case 3 implementation answers \'How do you design notification retry policy for transient and permanent failures?\' without proving Classify transient and permanent errors. The result can appear correct while Escalate exhausted or unknown outcomes remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Notifications · Case 3 guarantee no longer holds for the scenario.',
        'prevention' => 'Verify Classify transient and permanent errors with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 3.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify Escalate exhausted or unknown outcomes with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 3.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Notifications · Case 3 when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Notifications · Case 3 when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify Classify transient and permanent errors with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 3.',
      1 => 'Verify Use bounded backoff and jitter with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 3.',
      2 => 'Verify Apply suppression and rate budgets with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 3.',
      3 => 'Verify Escalate exhausted or unknown outcomes with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 3.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'Classify transient and permanent errors',
      'description' => 'For Notifications · Case 3, explain Classify transient and permanent errors with concrete evidence such as transient, permanent and connect that evidence to the decision \'How do you design notification retry policy for transient and permanent failures?\'.',
      'terms' => 
      array (
        0 => 'transient',
        1 => 'permanent',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'transient',
        ),
        1 => 
        array (
          0 => 'permanent',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'Use bounded backoff and jitter',
      'description' => 'For Notifications · Case 3, explain Use bounded backoff and jitter with concrete evidence such as backoff, jitter and connect that evidence to the decision \'How do you design notification retry policy for transient and permanent failures?\'.',
      'terms' => 
      array (
        0 => 'backoff',
        1 => 'jitter',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'backoff',
        ),
        1 => 
        array (
          0 => 'jitter',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'Apply suppression and rate budgets',
      'description' => 'For Notifications · Case 3, explain Apply suppression and rate budgets with concrete evidence such as suppression, rate and connect that evidence to the decision \'How do you design notification retry policy for transient and permanent failures?\'.',
      'terms' => 
      array (
        0 => 'suppression',
        1 => 'rate',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'suppression',
        ),
        1 => 
        array (
          0 => 'rate',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'Escalate exhausted or unknown outcomes',
      'description' => 'For Notifications · Case 3, explain Escalate exhausted or unknown outcomes with concrete evidence such as unknown, exhausted and connect that evidence to the decision \'How do you design notification retry policy for transient and permanent failures?\'.',
      'terms' => 
      array (
        0 => 'unknown',
        1 => 'exhausted',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'unknown',
        ),
        1 => 
        array (
          0 => 'exhausted',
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
