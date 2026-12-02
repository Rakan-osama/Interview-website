<?php

return array (
  'legacyKey' => 'se:patterns-behavioral:template-method',
  'slug' => 'template-method',
  'title' => 'Template Method',
  'position' => 9,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Template Method, apply it to the decision \'Explain how Template Method works in a production system and justify the implementation decision.\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Template Method is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies Template Method, hook, algorithm skeleton, inheritance, Hollywood principle, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals.

The core idea
Verification and rubric coverage: - Definition and mechanism: Template Method, hook, algorithm skeleton.

Treat Template Method as a contract at the boundary raised by this question: Explain how Template Method works in a production system and justify the implementation decision. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Template Method from the scenario input through the decision point to the result for \'Explain how Template Method works in a production system and justify the implementation decision.\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Template Method and must resolve this concrete requirement: Explain how Template Method works in a production system and justify the implementation decision. Acceptance evidence covers Definition and mechanism, Context and trade-offs, Failure handling and verification, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Template Method decision answers \'Explain how Template Method works in a production system and justify the implementation decision.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Template Method implementation answers \'Explain how Template Method works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected.

Correct the Template Method design for \'Explain how Template Method works in a production system and justify the implementation decision.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Template Method for \'Explain how Template Method works in a production system and justify the implementation decision.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Template Method is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies Template Method, hook, algorithm skeleton, inheritance, Hollywood principle, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals.',
    'practical_example' => 'The team is implementing Template Method and must resolve this concrete requirement: Explain how Template Method works in a production system and justify the implementation decision. Acceptance evidence covers Definition and mechanism, Context and trade-offs, Failure handling and verification, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'Explain how Template Method works in a production system and justify the implementation decision. Answer requirements: address Definition and mechanism; Context and trade-offs; Failure handling and verification. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Template Method is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies Template Method, hook, algorithm skeleton, inheritance, Hollywood principle, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals. Verification and rubric coverage: - Definition and mechanism: Template Method, hook, algorithm skeleton. Template Method is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies Template Method, hook, algorithm skeleton, inheritance, Hollywood principle, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals. The main failure to prevent is: The Template Method implementation answers \'Explain how Template Method works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected. Verify Definition and mechanism with a focused assertion, state query, log, metric, or reproducible operational check for Template Method.',
    'code' => NULL,
    'reference_solution' => 'Template Method is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies Template Method, hook, algorithm skeleton, inheritance, Hollywood principle, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals. Verification and rubric coverage: - Definition and mechanism: Template Method, hook, algorithm skeleton. Template Method is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies Template Method, hook, algorithm skeleton, inheritance, Hollywood principle, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals. The main failure to prevent is: The Template Method implementation answers \'Explain how Template Method works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected. Verify Definition and mechanism with a focused assertion, state query, log, metric, or reproducible operational check for Template Method.',
    'common_mistake' => 'The Template Method implementation answers \'Explain how Template Method works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Template Method implementation answers \'Explain how Template Method works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'template',
      1 => 'method',
      2 => 'Template Method',
      3 => 'hook',
      4 => 'algorithm skeleton',
      5 => 'inheritance',
      6 => 'Hollywood principle',
      7 => 'failure',
      8 => 'monitoring',
    ),
    'brief' => 'Template Method is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies Template Method, hook, algorithm skeleton, inheritance, Hollywood principle, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals.',
    'definition' => 'Template Method is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies Template Method, hook, algorithm skeleton, inheritance, Hollywood principle, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals. Verification and rubric coverage: - Definition and mechanism: Template Method, hook, algorithm skeleton.',
    'overview' => 
    array (
      'summary' => 'Template Method is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies Template Method, hook, algorithm skeleton, inheritance, Hollywood principle, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'Explain how Template Method works in a production system and justify the implementation decision.\' can violate the Template Method guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Template Method, apply it to the decision \'Explain how Template Method works in a production system and justify the implementation decision.\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Template Method guarantees for \'Explain how Template Method works in a production system and justify the implementation decision.\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'Definition and mechanism',
        'explanation' => 'For Template Method, explain Definition and mechanism with concrete evidence such as Template Method, hook, algorithm skeleton and connect that evidence to the decision \'Explain how Template Method works in a production system and justify the implementation decision.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'Context and trade-offs',
        'explanation' => 'For Template Method, explain Context and trade-offs with concrete evidence such as Template Method, hook, algorithm skeleton, inheritance, Hollywood principle and connect that evidence to the decision \'Explain how Template Method works in a production system and justify the implementation decision.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'Failure handling and verification',
        'explanation' => 'For Template Method, explain Failure handling and verification with concrete evidence such as inheritance, Hollywood principle, failure, monitoring and connect that evidence to the decision \'Explain how Template Method works in a production system and justify the implementation decision.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'Explain how Template Method works in a production system and justify the implementation decision.\', locate the first state or assumption that can violate the Template Method guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Verification and rubric coverage: - Definition and mechanism: Template Method, hook, algorithm skeleton.',
          1 => 'Treat Template Method as a contract at the boundary raised by this question: Explain how Template Method works in a production system and justify the implementation decision. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Template Method from the scenario input through the decision point to the result for \'Explain how Template Method works in a production system and justify the implementation decision.\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'Definition and mechanism: For Template Method, explain Definition and mechanism with concrete evidence such as Template Method, hook, algorithm skeleton and connect that evidence to the decision \'Explain how Template Method works in a production system and justify the implementation decision.\'.',
          1 => 'Context and trade-offs: For Template Method, explain Context and trade-offs with concrete evidence such as Template Method, hook, algorithm skeleton, inheritance, Hollywood principle and connect that evidence to the decision \'Explain how Template Method works in a production system and justify the implementation decision.\'.',
          2 => 'Failure handling and verification: For Template Method, explain Failure handling and verification with concrete evidence such as inheritance, Hollywood principle, failure, monitoring and connect that evidence to the decision \'Explain how Template Method works in a production system and justify the implementation decision.\'.',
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
          0 => 'The team is implementing Template Method and must resolve this concrete requirement: Explain how Template Method works in a production system and justify the implementation decision. Acceptance evidence covers Definition and mechanism, Context and trade-offs, Failure handling and verification, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Template Method decision answers \'Explain how Template Method works in a production system and justify the implementation decision.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'Explain how Template Method works in a production system and justify the implementation decision.\'.',
          1 => 'Decision: apply the Template Method rule at the component that owns the invariant.',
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
          0 => 'The Template Method implementation answers \'Explain how Template Method works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Template Method design for \'Explain how Template Method works in a production system and justify the implementation decision.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Template Method for \'Explain how Template Method works in a production system and justify the implementation decision.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify Definition and mechanism with a focused assertion, state query, log, metric, or reproducible operational check for Template Method.',
          1 => 'Verify Context and trade-offs with a focused assertion, state query, log, metric, or reproducible operational check for Template Method.',
          2 => 'Verify Failure handling and verification with a focused assertion, state query, log, metric, or reproducible operational check for Template Method.',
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
        'title' => 'Definition and mechanism',
        'description' => 'For Template Method, explain Definition and mechanism with concrete evidence such as Template Method, hook, algorithm skeleton and connect that evidence to the decision \'Explain how Template Method works in a production system and justify the implementation decision.\'.',
      ),
      1 => 
      array (
        'title' => 'Context and trade-offs',
        'description' => 'For Template Method, explain Context and trade-offs with concrete evidence such as Template Method, hook, algorithm skeleton, inheritance, Hollywood principle and connect that evidence to the decision \'Explain how Template Method works in a production system and justify the implementation decision.\'.',
      ),
      2 => 
      array (
        'title' => 'Failure handling and verification',
        'description' => 'For Template Method, explain Failure handling and verification with concrete evidence such as inheritance, Hollywood principle, failure, monitoring and connect that evidence to the decision \'Explain how Template Method works in a production system and justify the implementation decision.\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Template Method decision',
      'scenario' => 'The team is implementing Template Method and must resolve this concrete requirement: Explain how Template Method works in a production system and justify the implementation decision. Acceptance evidence covers Definition and mechanism, Context and trade-offs, Failure handling and verification, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'Explain how Template Method works in a production system and justify the implementation decision.',
      'decision' => 'Template Method is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies Template Method, hook, algorithm skeleton, inheritance, Hollywood principle, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals.',
      'outcome' => 'An observable result that satisfies the Template Method guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Template Method design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Template Method worked artifact',
        'purpose' => 'Inspect how the Template Method decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Template Method decision must protect.',
        ),
        'content' => 'Decision: Template Method
Question: Explain how Template Method works in a production system and justify the implementation decision.
Required guarantee: Template Method is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies Template Method, hook, algorithm skeleton, inheritance, Hollywood principle, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals.
Failure to prevent: The Template Method implementation answers \'Explain how Template Method works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected.
Evidence: Definition and mechanism; Context and trade-offs; Failure handling and verification',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Template Method.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Template Method guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Template Method implementation answers \'Explain how Template Method works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Template Method result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Template Method and must resolve this concrete requirement: Explain how Template Method works in a production system and justify the implementation decision. Acceptance evidence covers Definition and mechanism, Context and trade-offs, Failure handling and verification, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Template Method implementation answers \'Explain how Template Method works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify Definition and mechanism with a focused assertion, state query, log, metric, or reproducible operational check for Template Method.',
        1 => 'Verify Context and trade-offs with a focused assertion, state query, log, metric, or reproducible operational check for Template Method.',
        2 => 'Verify Failure handling and verification with a focused assertion, state query, log, metric, or reproducible operational check for Template Method.',
      ),
      'verification' => 
      array (
        0 => 'Verify Definition and mechanism with a focused assertion, state query, log, metric, or reproducible operational check for Template Method.',
        1 => 'Verify Context and trade-offs with a focused assertion, state query, log, metric, or reproducible operational check for Template Method.',
        2 => 'Verify Failure handling and verification with a focused assertion, state query, log, metric, or reproducible operational check for Template Method.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Template Method provide when answering \'Explain how Template Method works in a production system and justify the implementation decision.\'?',
        'answer' => 'Template Method is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies Template Method, hook, algorithm skeleton, inheritance, Hollywood principle, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals. Verification and rubric coverage: - Definition and mechanism: Template Method, hook, algorithm skeleton.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Template Method decisions and evidence must be traced for \'Explain how Template Method works in a production system and justify the implementation decision.\'?',
        'answer' => 'Definition and mechanism: For Template Method, explain Definition and mechanism with concrete evidence such as Template Method, hook, algorithm skeleton and connect that evidence to the decision \'Explain how Template Method works in a production system and justify the implementation decision.\'. Context and trade-offs: For Template Method, explain Context and trade-offs with concrete evidence such as Template Method, hook, algorithm skeleton, inheritance, Hollywood principle and connect that evidence to the decision \'Explain how Template Method works in a production system and justify the implementation decision.\'. Failure handling and verification: For Template Method, explain Failure handling and verification with concrete evidence such as inheritance, Hollywood principle, failure, monitoring and connect that evidence to the decision \'Explain how Template Method works in a production system and justify the implementation decision.\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Template Method to resolve \'Explain how Template Method works in a production system and justify the implementation decision.\'?',
        'answer' => 'The team is implementing Template Method and must resolve this concrete requirement: Explain how Template Method works in a production system and justify the implementation decision. Acceptance evidence covers Definition and mechanism, Context and trade-offs, Failure handling and verification, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Template Method while answering \'Explain how Template Method works in a production system and justify the implementation decision.\', and which evidence confirms recovery?',
        'answer' => 'The Template Method implementation answers \'Explain how Template Method works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Template Method',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Template Method guarantee with the simplest alternative that could answer \'Explain how Template Method works in a production system and justify the implementation decision.\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Template Method, trade off Definition and mechanism against implementation complexity and the cost of proving its evidence in production for \'Explain how Template Method works in a production system and justify the implementation decision.\'.',
          1 => 'For Template Method, trade off Context and trade-offs against implementation complexity and the cost of proving its evidence in production for \'Explain how Template Method works in a production system and justify the implementation decision.\'.',
          2 => 'For Template Method, trade off Failure handling and verification against implementation complexity and the cost of proving its evidence in production for \'Explain how Template Method works in a production system and justify the implementation decision.\'.',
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
        'term' => 'Definition and mechanism',
        'definition' => 'For Template Method, explain Definition and mechanism with concrete evidence such as Template Method, hook, algorithm skeleton and connect that evidence to the decision \'Explain how Template Method works in a production system and justify the implementation decision.\'. Evidence vocabulary: Template Method, hook, algorithm skeleton.',
      ),
      1 => 
      array (
        'term' => 'Context and trade-offs',
        'definition' => 'For Template Method, explain Context and trade-offs with concrete evidence such as Template Method, hook, algorithm skeleton, inheritance, Hollywood principle and connect that evidence to the decision \'Explain how Template Method works in a production system and justify the implementation decision.\'. Evidence vocabulary: Template Method, hook, algorithm skeleton, inheritance, Hollywood principle.',
      ),
      2 => 
      array (
        'term' => 'Failure handling and verification',
        'definition' => 'For Template Method, explain Failure handling and verification with concrete evidence such as inheritance, Hollywood principle, failure, monitoring and connect that evidence to the decision \'Explain how Template Method works in a production system and justify the implementation decision.\'. Evidence vocabulary: inheritance, Hollywood principle, failure, monitoring.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Template Method provide when answering \'Explain how Template Method works in a production system and justify the implementation decision.\'?',
        'answer' => 'Template Method is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies Template Method, hook, algorithm skeleton, inheritance, Hollywood principle, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals. Verification and rubric coverage: - Definition and mechanism: Template Method, hook, algorithm skeleton.',
      ),
      1 => 
      array (
        'question' => 'Which Template Method decisions and evidence must be traced for \'Explain how Template Method works in a production system and justify the implementation decision.\'?',
        'answer' => 'Definition and mechanism: For Template Method, explain Definition and mechanism with concrete evidence such as Template Method, hook, algorithm skeleton and connect that evidence to the decision \'Explain how Template Method works in a production system and justify the implementation decision.\'. Context and trade-offs: For Template Method, explain Context and trade-offs with concrete evidence such as Template Method, hook, algorithm skeleton, inheritance, Hollywood principle and connect that evidence to the decision \'Explain how Template Method works in a production system and justify the implementation decision.\'. Failure handling and verification: For Template Method, explain Failure handling and verification with concrete evidence such as inheritance, Hollywood principle, failure, monitoring and connect that evidence to the decision \'Explain how Template Method works in a production system and justify the implementation decision.\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Template Method to resolve \'Explain how Template Method works in a production system and justify the implementation decision.\'?',
        'answer' => 'The team is implementing Template Method and must resolve this concrete requirement: Explain how Template Method works in a production system and justify the implementation decision. Acceptance evidence covers Definition and mechanism, Context and trade-offs, Failure handling and verification, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Template Method while answering \'Explain how Template Method works in a production system and justify the implementation decision.\', and which evidence confirms recovery?',
        'answer' => 'The Template Method implementation answers \'Explain how Template Method works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Template Method and must resolve this concrete requirement: Explain how Template Method works in a production system and justify the implementation decision. Acceptance evidence covers Definition and mechanism, Context and trade-offs, Failure handling and verification, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Template Method is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies Template Method, hook, algorithm skeleton, inheritance, Hollywood principle, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals.',
        'constraints' => 'The Template Method implementation answers \'Explain how Template Method works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Template Method implementation answers \'Explain how Template Method works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Template Method guarantee no longer holds for the scenario.',
        'prevention' => 'Verify Definition and mechanism with a focused assertion, state query, log, metric, or reproducible operational check for Template Method.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify Failure handling and verification with a focused assertion, state query, log, metric, or reproducible operational check for Template Method.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Template Method when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Template Method when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify Definition and mechanism with a focused assertion, state query, log, metric, or reproducible operational check for Template Method.',
      1 => 'Verify Context and trade-offs with a focused assertion, state query, log, metric, or reproducible operational check for Template Method.',
      2 => 'Verify Failure handling and verification with a focused assertion, state query, log, metric, or reproducible operational check for Template Method.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'Definition and mechanism',
      'description' => 'For Template Method, explain Definition and mechanism with concrete evidence such as Template Method, hook, algorithm skeleton and connect that evidence to the decision \'Explain how Template Method works in a production system and justify the implementation decision.\'.',
      'terms' => 
      array (
        0 => 'Template Method',
        1 => 'hook',
        2 => 'algorithm skeleton',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'Template Method',
        ),
        1 => 
        array (
          0 => 'hook',
        ),
        2 => 
        array (
          0 => 'algorithm skeleton',
        ),
      ),
      'weight' => 4,
    ),
    1 => 
    array (
      'label' => 'Context and trade-offs',
      'description' => 'For Template Method, explain Context and trade-offs with concrete evidence such as Template Method, hook, algorithm skeleton, inheritance, Hollywood principle and connect that evidence to the decision \'Explain how Template Method works in a production system and justify the implementation decision.\'.',
      'terms' => 
      array (
        0 => 'Template Method',
        1 => 'hook',
        2 => 'algorithm skeleton',
        3 => 'inheritance',
        4 => 'Hollywood principle',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'Template Method',
        ),
        1 => 
        array (
          0 => 'hook',
        ),
        2 => 
        array (
          0 => 'algorithm skeleton',
        ),
        3 => 
        array (
          0 => 'inheritance',
        ),
        4 => 
        array (
          0 => 'Hollywood principle',
        ),
      ),
      'weight' => 3,
    ),
    2 => 
    array (
      'label' => 'Failure handling and verification',
      'description' => 'For Template Method, explain Failure handling and verification with concrete evidence such as inheritance, Hollywood principle, failure, monitoring and connect that evidence to the decision \'Explain how Template Method works in a production system and justify the implementation decision.\'.',
      'terms' => 
      array (
        0 => 'inheritance',
        1 => 'Hollywood principle',
        2 => 'failure',
        3 => 'monitoring',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'inheritance',
        ),
        1 => 
        array (
          0 => 'Hollywood principle',
        ),
        2 => 
        array (
          0 => 'failure',
        ),
        3 => 
        array (
          0 => 'monitoring',
        ),
      ),
      'weight' => 3,
    ),
  ),
  'sourceKeys' => 
  array (
    0 => 'google-sre',
    1 => 'software-engineering-google',
    2 => 'github-actions',
  ),
);
