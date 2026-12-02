<?php

return array (
  'legacyKey' => '40-3',
  'slug' => 'payments-case-4-3',
  'title' => 'Payments · Case 4',
  'position' => 3,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Payments · Case 4, apply it to the decision \'Explain authorization, capture, settlement and refund.\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Authorization approves or reserves subject to method rules. Capture initiates collection under provider rules.

The core idea
Settlement is a separate funds movement stage.

Treat Payments · Case 4 as a contract at the boundary raised by this question: Explain authorization, capture, settlement and refund. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Payments · Case 4 from the scenario input through the decision point to the result for \'Explain authorization, capture, settlement and refund.\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Payments · Case 4 and must resolve this concrete requirement: Explain authorization, capture, settlement and refund. Acceptance evidence covers Authorization approves or reserves subject to method rules, Capture initiates collection under provider rules, Settlement is a separate funds movement stage, Refund is a separate return workflow, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Payments · Case 4 decision answers \'Explain authorization, capture, settlement and refund.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Payments · Case 4 implementation answers \'Explain authorization, capture, settlement and refund.\' without proving Authorization approves or reserves subject to method rules. The result can appear correct while Refund is a separate return workflow remains unverified, leaving the exact failure named by the question undetected.

Correct the Payments · Case 4 design for \'Explain authorization, capture, settlement and refund.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Payments · Case 4 for \'Explain authorization, capture, settlement and refund.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Authorization approves or reserves subject to method rules. Capture initiates collection under provider rules.',
    'practical_example' => 'The team is implementing Payments · Case 4 and must resolve this concrete requirement: Explain authorization, capture, settlement and refund. Acceptance evidence covers Authorization approves or reserves subject to method rules, Capture initiates collection under provider rules, Settlement is a separate funds movement stage, Refund is a separate return workflow, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'Explain authorization, capture, settlement and refund. Answer requirements: address Authorization approves or reserves subject to method rules; Capture initiates collection under provider rules; Settlement is a separate funds movement stage; Refund is a separate return workflow. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Authorization approves or reserves subject to method rules. Capture initiates collection under provider rules. Settlement is a separate funds movement stage. Authorization approves or reserves subject to method rules. Capture initiates collection under provider rules. The main failure to prevent is: The Payments · Case 4 implementation answers \'Explain authorization, capture, settlement and refund.\' without proving Authorization approves or reserves subject to method rules. The result can appear correct while Refund is a separate return workflow remains unverified, leaving the exact failure named by the question undetected. Verify Authorization approves or reserves subject to method rules with a focused assertion, state query, log, metric, or reproducible operational check for Payments · Case 4.',
    'code' => NULL,
    'reference_solution' => 'Authorization approves or reserves subject to method rules. Capture initiates collection under provider rules. Settlement is a separate funds movement stage. Authorization approves or reserves subject to method rules. Capture initiates collection under provider rules. The main failure to prevent is: The Payments · Case 4 implementation answers \'Explain authorization, capture, settlement and refund.\' without proving Authorization approves or reserves subject to method rules. The result can appear correct while Refund is a separate return workflow remains unverified, leaving the exact failure named by the question undetected. Verify Authorization approves or reserves subject to method rules with a focused assertion, state query, log, metric, or reproducible operational check for Payments · Case 4.',
    'common_mistake' => 'The Payments · Case 4 implementation answers \'Explain authorization, capture, settlement and refund.\' without proving Authorization approves or reserves subject to method rules. The result can appear correct while Refund is a separate return workflow remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Payments · Case 4 implementation answers \'Explain authorization, capture, settlement and refund.\' without proving Authorization approves or reserves subject to method rules. The result can appear correct while Refund is a separate return workflow remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'payments',
      1 => 'case',
      2 => 'authorization',
      3 => 'reserve',
      4 => 'capture',
      5 => 'collect',
      6 => 'settlement',
      7 => 'funds',
      8 => 'refund',
      9 => 'workflow',
    ),
    'brief' => 'Authorization approves or reserves subject to method rules. Capture initiates collection under provider rules.',
    'definition' => 'Authorization approves or reserves subject to method rules. Capture initiates collection under provider rules. Settlement is a separate funds movement stage.',
    'overview' => 
    array (
      'summary' => 'Authorization approves or reserves subject to method rules. Capture initiates collection under provider rules.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'Explain authorization, capture, settlement and refund.\' can violate the Payments · Case 4 guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Payments · Case 4, apply it to the decision \'Explain authorization, capture, settlement and refund.\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Payments · Case 4 guarantees for \'Explain authorization, capture, settlement and refund.\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'Authorization approves or reserves subject to method rules',
        'explanation' => 'For Payments · Case 4, explain Authorization approves or reserves subject to method rules with concrete evidence such as authorization, reserve and connect that evidence to the decision \'Explain authorization, capture, settlement and refund.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'Capture initiates collection under provider rules',
        'explanation' => 'For Payments · Case 4, explain Capture initiates collection under provider rules with concrete evidence such as capture, collect and connect that evidence to the decision \'Explain authorization, capture, settlement and refund.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'Settlement is a separate funds movement stage',
        'explanation' => 'For Payments · Case 4, explain Settlement is a separate funds movement stage with concrete evidence such as settlement, funds and connect that evidence to the decision \'Explain authorization, capture, settlement and refund.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'Refund is a separate return workflow',
        'explanation' => 'For Payments · Case 4, explain Refund is a separate return workflow with concrete evidence such as refund, workflow and connect that evidence to the decision \'Explain authorization, capture, settlement and refund.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'Explain authorization, capture, settlement and refund.\', locate the first state or assumption that can violate the Payments · Case 4 guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Settlement is a separate funds movement stage.',
          1 => 'Treat Payments · Case 4 as a contract at the boundary raised by this question: Explain authorization, capture, settlement and refund. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Payments · Case 4 from the scenario input through the decision point to the result for \'Explain authorization, capture, settlement and refund.\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'Authorization approves or reserves subject to method rules: For Payments · Case 4, explain Authorization approves or reserves subject to method rules with concrete evidence such as authorization, reserve and connect that evidence to the decision \'Explain authorization, capture, settlement and refund.\'.',
          1 => 'Capture initiates collection under provider rules: For Payments · Case 4, explain Capture initiates collection under provider rules with concrete evidence such as capture, collect and connect that evidence to the decision \'Explain authorization, capture, settlement and refund.\'.',
          2 => 'Settlement is a separate funds movement stage: For Payments · Case 4, explain Settlement is a separate funds movement stage with concrete evidence such as settlement, funds and connect that evidence to the decision \'Explain authorization, capture, settlement and refund.\'.',
          3 => 'Refund is a separate return workflow: For Payments · Case 4, explain Refund is a separate return workflow with concrete evidence such as refund, workflow and connect that evidence to the decision \'Explain authorization, capture, settlement and refund.\'.',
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
          0 => 'The team is implementing Payments · Case 4 and must resolve this concrete requirement: Explain authorization, capture, settlement and refund. Acceptance evidence covers Authorization approves or reserves subject to method rules, Capture initiates collection under provider rules, Settlement is a separate funds movement stage, Refund is a separate return workflow, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Payments · Case 4 decision answers \'Explain authorization, capture, settlement and refund.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'Explain authorization, capture, settlement and refund.\'.',
          1 => 'Decision: apply the Payments · Case 4 rule at the component that owns the invariant.',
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
          0 => 'The Payments · Case 4 implementation answers \'Explain authorization, capture, settlement and refund.\' without proving Authorization approves or reserves subject to method rules. The result can appear correct while Refund is a separate return workflow remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Payments · Case 4 design for \'Explain authorization, capture, settlement and refund.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Payments · Case 4 for \'Explain authorization, capture, settlement and refund.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify Authorization approves or reserves subject to method rules with a focused assertion, state query, log, metric, or reproducible operational check for Payments · Case 4.',
          1 => 'Verify Capture initiates collection under provider rules with a focused assertion, state query, log, metric, or reproducible operational check for Payments · Case 4.',
          2 => 'Verify Settlement is a separate funds movement stage with a focused assertion, state query, log, metric, or reproducible operational check for Payments · Case 4.',
          3 => 'Verify Refund is a separate return workflow with a focused assertion, state query, log, metric, or reproducible operational check for Payments · Case 4.',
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
        'title' => 'Authorization approves or reserves subject to method rules',
        'description' => 'For Payments · Case 4, explain Authorization approves or reserves subject to method rules with concrete evidence such as authorization, reserve and connect that evidence to the decision \'Explain authorization, capture, settlement and refund.\'.',
      ),
      1 => 
      array (
        'title' => 'Capture initiates collection under provider rules',
        'description' => 'For Payments · Case 4, explain Capture initiates collection under provider rules with concrete evidence such as capture, collect and connect that evidence to the decision \'Explain authorization, capture, settlement and refund.\'.',
      ),
      2 => 
      array (
        'title' => 'Settlement is a separate funds movement stage',
        'description' => 'For Payments · Case 4, explain Settlement is a separate funds movement stage with concrete evidence such as settlement, funds and connect that evidence to the decision \'Explain authorization, capture, settlement and refund.\'.',
      ),
      3 => 
      array (
        'title' => 'Refund is a separate return workflow',
        'description' => 'For Payments · Case 4, explain Refund is a separate return workflow with concrete evidence such as refund, workflow and connect that evidence to the decision \'Explain authorization, capture, settlement and refund.\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Payments · Case 4 decision',
      'scenario' => 'The team is implementing Payments · Case 4 and must resolve this concrete requirement: Explain authorization, capture, settlement and refund. Acceptance evidence covers Authorization approves or reserves subject to method rules, Capture initiates collection under provider rules, Settlement is a separate funds movement stage, Refund is a separate return workflow, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'Explain authorization, capture, settlement and refund.',
      'decision' => 'Authorization approves or reserves subject to method rules. Capture initiates collection under provider rules.',
      'outcome' => 'An observable result that satisfies the Payments · Case 4 guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Payments · Case 4 design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Payments · Case 4 worked artifact',
        'purpose' => 'Inspect how the Payments · Case 4 decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Payments · Case 4 decision must protect.',
        ),
        'content' => 'Decision: Payments · Case 4
Question: Explain authorization, capture, settlement and refund.
Required guarantee: Authorization approves or reserves subject to method rules. Capture initiates collection under provider rules.
Failure to prevent: The Payments · Case 4 implementation answers \'Explain authorization, capture, settlement and refund.\' without proving Authorization approves or reserves subject to method rules. The result can appear correct while Refund is a separate return workflow remains unverified, leaving the exact failure named by the question undetected.
Evidence: Authorization approves or reserves subject to method rules; Capture initiates collection under provider rules; Settlement is a separate funds movement stage; Refund is a separate return workflow',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Payments · Case 4.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Payments · Case 4 guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Payments · Case 4 implementation answers \'Explain authorization, capture, settlement and refund.\' without proving Authorization approves or reserves subject to method rules. The result can appear correct while Refund is a separate return workflow remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Payments · Case 4 result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Payments · Case 4 and must resolve this concrete requirement: Explain authorization, capture, settlement and refund. Acceptance evidence covers Authorization approves or reserves subject to method rules, Capture initiates collection under provider rules, Settlement is a separate funds movement stage, Refund is a separate return workflow, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Payments · Case 4 implementation answers \'Explain authorization, capture, settlement and refund.\' without proving Authorization approves or reserves subject to method rules. The result can appear correct while Refund is a separate return workflow remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify Authorization approves or reserves subject to method rules with a focused assertion, state query, log, metric, or reproducible operational check for Payments · Case 4.',
        1 => 'Verify Capture initiates collection under provider rules with a focused assertion, state query, log, metric, or reproducible operational check for Payments · Case 4.',
        2 => 'Verify Settlement is a separate funds movement stage with a focused assertion, state query, log, metric, or reproducible operational check for Payments · Case 4.',
        3 => 'Verify Refund is a separate return workflow with a focused assertion, state query, log, metric, or reproducible operational check for Payments · Case 4.',
      ),
      'verification' => 
      array (
        0 => 'Verify Authorization approves or reserves subject to method rules with a focused assertion, state query, log, metric, or reproducible operational check for Payments · Case 4.',
        1 => 'Verify Capture initiates collection under provider rules with a focused assertion, state query, log, metric, or reproducible operational check for Payments · Case 4.',
        2 => 'Verify Settlement is a separate funds movement stage with a focused assertion, state query, log, metric, or reproducible operational check for Payments · Case 4.',
        3 => 'Verify Refund is a separate return workflow with a focused assertion, state query, log, metric, or reproducible operational check for Payments · Case 4.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Payments · Case 4 provide when answering \'Explain authorization, capture, settlement and refund.\'?',
        'answer' => 'Authorization approves or reserves subject to method rules. Capture initiates collection under provider rules. Settlement is a separate funds movement stage.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Payments · Case 4 decisions and evidence must be traced for \'Explain authorization, capture, settlement and refund.\'?',
        'answer' => 'Authorization approves or reserves subject to method rules: For Payments · Case 4, explain Authorization approves or reserves subject to method rules with concrete evidence such as authorization, reserve and connect that evidence to the decision \'Explain authorization, capture, settlement and refund.\'. Capture initiates collection under provider rules: For Payments · Case 4, explain Capture initiates collection under provider rules with concrete evidence such as capture, collect and connect that evidence to the decision \'Explain authorization, capture, settlement and refund.\'. Settlement is a separate funds movement stage: For Payments · Case 4, explain Settlement is a separate funds movement stage with concrete evidence such as settlement, funds and connect that evidence to the decision \'Explain authorization, capture, settlement and refund.\'. Refund is a separate return workflow: For Payments · Case 4, explain Refund is a separate return workflow with concrete evidence such as refund, workflow and connect that evidence to the decision \'Explain authorization, capture, settlement and refund.\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Payments · Case 4 to resolve \'Explain authorization, capture, settlement and refund.\'?',
        'answer' => 'The team is implementing Payments · Case 4 and must resolve this concrete requirement: Explain authorization, capture, settlement and refund. Acceptance evidence covers Authorization approves or reserves subject to method rules, Capture initiates collection under provider rules, Settlement is a separate funds movement stage, Refund is a separate return workflow, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Payments · Case 4 while answering \'Explain authorization, capture, settlement and refund.\', and which evidence confirms recovery?',
        'answer' => 'The Payments · Case 4 implementation answers \'Explain authorization, capture, settlement and refund.\' without proving Authorization approves or reserves subject to method rules. The result can appear correct while Refund is a separate return workflow remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Payments · Case 4',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Payments · Case 4 guarantee with the simplest alternative that could answer \'Explain authorization, capture, settlement and refund.\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Payments · Case 4, trade off Authorization approves or reserves subject to method rules against implementation complexity and the cost of proving its evidence in production for \'Explain authorization, capture, settlement and refund.\'.',
          1 => 'For Payments · Case 4, trade off Capture initiates collection under provider rules against implementation complexity and the cost of proving its evidence in production for \'Explain authorization, capture, settlement and refund.\'.',
          2 => 'For Payments · Case 4, trade off Settlement is a separate funds movement stage against implementation complexity and the cost of proving its evidence in production for \'Explain authorization, capture, settlement and refund.\'.',
          3 => 'For Payments · Case 4, trade off Refund is a separate return workflow against implementation complexity and the cost of proving its evidence in production for \'Explain authorization, capture, settlement and refund.\'.',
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
        'term' => 'Authorization approves or reserves subject to method rules',
        'definition' => 'For Payments · Case 4, explain Authorization approves or reserves subject to method rules with concrete evidence such as authorization, reserve and connect that evidence to the decision \'Explain authorization, capture, settlement and refund.\'. Evidence vocabulary: authorization, reserve.',
      ),
      1 => 
      array (
        'term' => 'Capture initiates collection under provider rules',
        'definition' => 'For Payments · Case 4, explain Capture initiates collection under provider rules with concrete evidence such as capture, collect and connect that evidence to the decision \'Explain authorization, capture, settlement and refund.\'. Evidence vocabulary: capture, collect.',
      ),
      2 => 
      array (
        'term' => 'Settlement is a separate funds movement stage',
        'definition' => 'For Payments · Case 4, explain Settlement is a separate funds movement stage with concrete evidence such as settlement, funds and connect that evidence to the decision \'Explain authorization, capture, settlement and refund.\'. Evidence vocabulary: settlement, funds.',
      ),
      3 => 
      array (
        'term' => 'Refund is a separate return workflow',
        'definition' => 'For Payments · Case 4, explain Refund is a separate return workflow with concrete evidence such as refund, workflow and connect that evidence to the decision \'Explain authorization, capture, settlement and refund.\'. Evidence vocabulary: refund, workflow.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Payments · Case 4 provide when answering \'Explain authorization, capture, settlement and refund.\'?',
        'answer' => 'Authorization approves or reserves subject to method rules. Capture initiates collection under provider rules. Settlement is a separate funds movement stage.',
      ),
      1 => 
      array (
        'question' => 'Which Payments · Case 4 decisions and evidence must be traced for \'Explain authorization, capture, settlement and refund.\'?',
        'answer' => 'Authorization approves or reserves subject to method rules: For Payments · Case 4, explain Authorization approves or reserves subject to method rules with concrete evidence such as authorization, reserve and connect that evidence to the decision \'Explain authorization, capture, settlement and refund.\'. Capture initiates collection under provider rules: For Payments · Case 4, explain Capture initiates collection under provider rules with concrete evidence such as capture, collect and connect that evidence to the decision \'Explain authorization, capture, settlement and refund.\'. Settlement is a separate funds movement stage: For Payments · Case 4, explain Settlement is a separate funds movement stage with concrete evidence such as settlement, funds and connect that evidence to the decision \'Explain authorization, capture, settlement and refund.\'. Refund is a separate return workflow: For Payments · Case 4, explain Refund is a separate return workflow with concrete evidence such as refund, workflow and connect that evidence to the decision \'Explain authorization, capture, settlement and refund.\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Payments · Case 4 to resolve \'Explain authorization, capture, settlement and refund.\'?',
        'answer' => 'The team is implementing Payments · Case 4 and must resolve this concrete requirement: Explain authorization, capture, settlement and refund. Acceptance evidence covers Authorization approves or reserves subject to method rules, Capture initiates collection under provider rules, Settlement is a separate funds movement stage, Refund is a separate return workflow, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Payments · Case 4 while answering \'Explain authorization, capture, settlement and refund.\', and which evidence confirms recovery?',
        'answer' => 'The Payments · Case 4 implementation answers \'Explain authorization, capture, settlement and refund.\' without proving Authorization approves or reserves subject to method rules. The result can appear correct while Refund is a separate return workflow remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Payments · Case 4 and must resolve this concrete requirement: Explain authorization, capture, settlement and refund. Acceptance evidence covers Authorization approves or reserves subject to method rules, Capture initiates collection under provider rules, Settlement is a separate funds movement stage, Refund is a separate return workflow, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Authorization approves or reserves subject to method rules. Capture initiates collection under provider rules.',
        'constraints' => 'The Payments · Case 4 implementation answers \'Explain authorization, capture, settlement and refund.\' without proving Authorization approves or reserves subject to method rules. The result can appear correct while Refund is a separate return workflow remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Payments · Case 4 implementation answers \'Explain authorization, capture, settlement and refund.\' without proving Authorization approves or reserves subject to method rules. The result can appear correct while Refund is a separate return workflow remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Payments · Case 4 guarantee no longer holds for the scenario.',
        'prevention' => 'Verify Authorization approves or reserves subject to method rules with a focused assertion, state query, log, metric, or reproducible operational check for Payments · Case 4.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify Refund is a separate return workflow with a focused assertion, state query, log, metric, or reproducible operational check for Payments · Case 4.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Payments · Case 4 when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Payments · Case 4 when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify Authorization approves or reserves subject to method rules with a focused assertion, state query, log, metric, or reproducible operational check for Payments · Case 4.',
      1 => 'Verify Capture initiates collection under provider rules with a focused assertion, state query, log, metric, or reproducible operational check for Payments · Case 4.',
      2 => 'Verify Settlement is a separate funds movement stage with a focused assertion, state query, log, metric, or reproducible operational check for Payments · Case 4.',
      3 => 'Verify Refund is a separate return workflow with a focused assertion, state query, log, metric, or reproducible operational check for Payments · Case 4.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'Authorization approves or reserves subject to method rules',
      'description' => 'For Payments · Case 4, explain Authorization approves or reserves subject to method rules with concrete evidence such as authorization, reserve and connect that evidence to the decision \'Explain authorization, capture, settlement and refund.\'.',
      'terms' => 
      array (
        0 => 'authorization',
        1 => 'reserve',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'authorization',
        ),
        1 => 
        array (
          0 => 'reserve',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'Capture initiates collection under provider rules',
      'description' => 'For Payments · Case 4, explain Capture initiates collection under provider rules with concrete evidence such as capture, collect and connect that evidence to the decision \'Explain authorization, capture, settlement and refund.\'.',
      'terms' => 
      array (
        0 => 'capture',
        1 => 'collect',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'capture',
        ),
        1 => 
        array (
          0 => 'collect',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'Settlement is a separate funds movement stage',
      'description' => 'For Payments · Case 4, explain Settlement is a separate funds movement stage with concrete evidence such as settlement, funds and connect that evidence to the decision \'Explain authorization, capture, settlement and refund.\'.',
      'terms' => 
      array (
        0 => 'settlement',
        1 => 'funds',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'settlement',
        ),
        1 => 
        array (
          0 => 'funds',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'Refund is a separate return workflow',
      'description' => 'For Payments · Case 4, explain Refund is a separate return workflow with concrete evidence such as refund, workflow and connect that evidence to the decision \'Explain authorization, capture, settlement and refund.\'.',
      'terms' => 
      array (
        0 => 'refund',
        1 => 'workflow',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'refund',
        ),
        1 => 
        array (
          0 => 'workflow',
        ),
      ),
      'weight' => 1,
    ),
  ),
  'sourceKeys' => 
  array (
    0 => 'php-closures',
    1 => 'laravel-docs',
    2 => 'owasp-top-ten',
  ),
);
