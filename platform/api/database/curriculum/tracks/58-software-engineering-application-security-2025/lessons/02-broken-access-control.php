<?php

return array (
  'legacyKey' => 'se:application-security-2025:broken-access-control',
  'slug' => 'broken-access-control',
  'title' => 'A01 Broken Access Control',
  'position' => 1,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind A01 Broken Access Control, apply it to the decision \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'A01 Broken Access Control is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies broken access control, IDOR, least privilege, policy, tenant isolation, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals.

The core idea
Verification and rubric coverage: - Definition and mechanism: broken access control, IDOR, least privilege.

Treat A01 Broken Access Control as a contract at the boundary raised by this question: Explain how A01 Broken Access Control works in a production system and justify the implementation decision. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace A01 Broken Access Control from the scenario input through the decision point to the result for \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing A01 Broken Access Control and must resolve this concrete requirement: Explain how A01 Broken Access Control works in a production system and justify the implementation decision. Acceptance evidence covers Definition and mechanism, Context and trade-offs, Failure handling and verification, so the review can distinguish the intended result from a superficially successful implementation.

A defensible A01 Broken Access Control decision answers \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The A01 Broken Access Control implementation answers \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected.

Correct the A01 Broken Access Control design for \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of A01 Broken Access Control for \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'A01 Broken Access Control is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies broken access control, IDOR, least privilege, policy, tenant isolation, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals.',
    'practical_example' => 'The team is implementing A01 Broken Access Control and must resolve this concrete requirement: Explain how A01 Broken Access Control works in a production system and justify the implementation decision. Acceptance evidence covers Definition and mechanism, Context and trade-offs, Failure handling and verification, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'Explain how A01 Broken Access Control works in a production system and justify the implementation decision. Answer requirements: address Definition and mechanism; Context and trade-offs; Failure handling and verification. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'A01 Broken Access Control is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies broken access control, IDOR, least privilege, policy, tenant isolation, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals. Verification and rubric coverage: - Definition and mechanism: broken access control, IDOR, least privilege. A01 Broken Access Control is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies broken access control, IDOR, least privilege, policy, tenant isolation, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals. The main failure to prevent is: The A01 Broken Access Control implementation answers \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected. Verify Definition and mechanism with a focused assertion, state query, log, metric, or reproducible operational check for A01 Broken Access Control.',
    'code' => NULL,
    'reference_solution' => 'A01 Broken Access Control is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies broken access control, IDOR, least privilege, policy, tenant isolation, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals. Verification and rubric coverage: - Definition and mechanism: broken access control, IDOR, least privilege. A01 Broken Access Control is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies broken access control, IDOR, least privilege, policy, tenant isolation, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals. The main failure to prevent is: The A01 Broken Access Control implementation answers \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected. Verify Definition and mechanism with a focused assertion, state query, log, metric, or reproducible operational check for A01 Broken Access Control.',
    'common_mistake' => 'The A01 Broken Access Control implementation answers \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The A01 Broken Access Control implementation answers \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'a01',
      1 => 'broken',
      2 => 'access',
      3 => 'control',
      4 => 'broken access control',
      5 => 'IDOR',
      6 => 'least privilege',
      7 => 'policy',
      8 => 'tenant isolation',
      9 => 'failure',
      10 => 'monitoring',
    ),
    'brief' => 'A01 Broken Access Control is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies broken access control, IDOR, least privilege, policy, tenant isolation, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals.',
    'definition' => 'A01 Broken Access Control is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies broken access control, IDOR, least privilege, policy, tenant isolation, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals. Verification and rubric coverage: - Definition and mechanism: broken access control, IDOR, least privilege.',
    'overview' => 
    array (
      'summary' => 'A01 Broken Access Control is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies broken access control, IDOR, least privilege, policy, tenant isolation, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\' can violate the A01 Broken Access Control guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind A01 Broken Access Control, apply it to the decision \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what A01 Broken Access Control guarantees for \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'Definition and mechanism',
        'explanation' => 'For A01 Broken Access Control, explain Definition and mechanism with concrete evidence such as broken access control, IDOR, least privilege and connect that evidence to the decision \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'Context and trade-offs',
        'explanation' => 'For A01 Broken Access Control, explain Context and trade-offs with concrete evidence such as broken access control, IDOR, least privilege, policy, tenant isolation and connect that evidence to the decision \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'Failure handling and verification',
        'explanation' => 'For A01 Broken Access Control, explain Failure handling and verification with concrete evidence such as policy, tenant isolation, failure, monitoring and connect that evidence to the decision \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\', locate the first state or assumption that can violate the A01 Broken Access Control guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Verification and rubric coverage: - Definition and mechanism: broken access control, IDOR, least privilege.',
          1 => 'Treat A01 Broken Access Control as a contract at the boundary raised by this question: Explain how A01 Broken Access Control works in a production system and justify the implementation decision. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace A01 Broken Access Control from the scenario input through the decision point to the result for \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'Definition and mechanism: For A01 Broken Access Control, explain Definition and mechanism with concrete evidence such as broken access control, IDOR, least privilege and connect that evidence to the decision \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\'.',
          1 => 'Context and trade-offs: For A01 Broken Access Control, explain Context and trade-offs with concrete evidence such as broken access control, IDOR, least privilege, policy, tenant isolation and connect that evidence to the decision \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\'.',
          2 => 'Failure handling and verification: For A01 Broken Access Control, explain Failure handling and verification with concrete evidence such as policy, tenant isolation, failure, monitoring and connect that evidence to the decision \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\'.',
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
          0 => 'The team is implementing A01 Broken Access Control and must resolve this concrete requirement: Explain how A01 Broken Access Control works in a production system and justify the implementation decision. Acceptance evidence covers Definition and mechanism, Context and trade-offs, Failure handling and verification, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible A01 Broken Access Control decision answers \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\'.',
          1 => 'Decision: apply the A01 Broken Access Control rule at the component that owns the invariant.',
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
          0 => 'The A01 Broken Access Control implementation answers \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the A01 Broken Access Control design for \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of A01 Broken Access Control for \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify Definition and mechanism with a focused assertion, state query, log, metric, or reproducible operational check for A01 Broken Access Control.',
          1 => 'Verify Context and trade-offs with a focused assertion, state query, log, metric, or reproducible operational check for A01 Broken Access Control.',
          2 => 'Verify Failure handling and verification with a focused assertion, state query, log, metric, or reproducible operational check for A01 Broken Access Control.',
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
        'description' => 'For A01 Broken Access Control, explain Definition and mechanism with concrete evidence such as broken access control, IDOR, least privilege and connect that evidence to the decision \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\'.',
      ),
      1 => 
      array (
        'title' => 'Context and trade-offs',
        'description' => 'For A01 Broken Access Control, explain Context and trade-offs with concrete evidence such as broken access control, IDOR, least privilege, policy, tenant isolation and connect that evidence to the decision \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\'.',
      ),
      2 => 
      array (
        'title' => 'Failure handling and verification',
        'description' => 'For A01 Broken Access Control, explain Failure handling and verification with concrete evidence such as policy, tenant isolation, failure, monitoring and connect that evidence to the decision \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete A01 Broken Access Control decision',
      'scenario' => 'The team is implementing A01 Broken Access Control and must resolve this concrete requirement: Explain how A01 Broken Access Control works in a production system and justify the implementation decision. Acceptance evidence covers Definition and mechanism, Context and trade-offs, Failure handling and verification, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.',
      'decision' => 'A01 Broken Access Control is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies broken access control, IDOR, least privilege, policy, tenant isolation, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals.',
      'outcome' => 'An observable result that satisfies the A01 Broken Access Control guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the A01 Broken Access Control design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'A01 Broken Access Control worked artifact',
        'purpose' => 'Inspect how the A01 Broken Access Control decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the A01 Broken Access Control decision must protect.',
        ),
        'content' => 'Decision: A01 Broken Access Control
Question: Explain how A01 Broken Access Control works in a production system and justify the implementation decision.
Required guarantee: A01 Broken Access Control is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies broken access control, IDOR, least privilege, policy, tenant isolation, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals.
Failure to prevent: The A01 Broken Access Control implementation answers \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected.
Evidence: Definition and mechanism; Context and trade-offs; Failure handling and verification',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for A01 Broken Access Control.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the A01 Broken Access Control guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The A01 Broken Access Control implementation answers \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The A01 Broken Access Control result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing A01 Broken Access Control and must resolve this concrete requirement: Explain how A01 Broken Access Control works in a production system and justify the implementation decision. Acceptance evidence covers Definition and mechanism, Context and trade-offs, Failure handling and verification, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The A01 Broken Access Control implementation answers \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify Definition and mechanism with a focused assertion, state query, log, metric, or reproducible operational check for A01 Broken Access Control.',
        1 => 'Verify Context and trade-offs with a focused assertion, state query, log, metric, or reproducible operational check for A01 Broken Access Control.',
        2 => 'Verify Failure handling and verification with a focused assertion, state query, log, metric, or reproducible operational check for A01 Broken Access Control.',
      ),
      'verification' => 
      array (
        0 => 'Verify Definition and mechanism with a focused assertion, state query, log, metric, or reproducible operational check for A01 Broken Access Control.',
        1 => 'Verify Context and trade-offs with a focused assertion, state query, log, metric, or reproducible operational check for A01 Broken Access Control.',
        2 => 'Verify Failure handling and verification with a focused assertion, state query, log, metric, or reproducible operational check for A01 Broken Access Control.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does A01 Broken Access Control provide when answering \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\'?',
        'answer' => 'A01 Broken Access Control is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies broken access control, IDOR, least privilege, policy, tenant isolation, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals. Verification and rubric coverage: - Definition and mechanism: broken access control, IDOR, least privilege.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which A01 Broken Access Control decisions and evidence must be traced for \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\'?',
        'answer' => 'Definition and mechanism: For A01 Broken Access Control, explain Definition and mechanism with concrete evidence such as broken access control, IDOR, least privilege and connect that evidence to the decision \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\'. Context and trade-offs: For A01 Broken Access Control, explain Context and trade-offs with concrete evidence such as broken access control, IDOR, least privilege, policy, tenant isolation and connect that evidence to the decision \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\'. Failure handling and verification: For A01 Broken Access Control, explain Failure handling and verification with concrete evidence such as policy, tenant isolation, failure, monitoring and connect that evidence to the decision \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use A01 Broken Access Control to resolve \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\'?',
        'answer' => 'The team is implementing A01 Broken Access Control and must resolve this concrete requirement: Explain how A01 Broken Access Control works in a production system and justify the implementation decision. Acceptance evidence covers Definition and mechanism, Context and trade-offs, Failure handling and verification, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in A01 Broken Access Control while answering \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\', and which evidence confirms recovery?',
        'answer' => 'The A01 Broken Access Control implementation answers \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for A01 Broken Access Control',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the A01 Broken Access Control guarantee with the simplest alternative that could answer \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For A01 Broken Access Control, trade off Definition and mechanism against implementation complexity and the cost of proving its evidence in production for \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\'.',
          1 => 'For A01 Broken Access Control, trade off Context and trade-offs against implementation complexity and the cost of proving its evidence in production for \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\'.',
          2 => 'For A01 Broken Access Control, trade off Failure handling and verification against implementation complexity and the cost of proving its evidence in production for \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\'.',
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
        'definition' => 'For A01 Broken Access Control, explain Definition and mechanism with concrete evidence such as broken access control, IDOR, least privilege and connect that evidence to the decision \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\'. Evidence vocabulary: broken access control, IDOR, least privilege.',
      ),
      1 => 
      array (
        'term' => 'Context and trade-offs',
        'definition' => 'For A01 Broken Access Control, explain Context and trade-offs with concrete evidence such as broken access control, IDOR, least privilege, policy, tenant isolation and connect that evidence to the decision \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\'. Evidence vocabulary: broken access control, IDOR, least privilege, policy, tenant isolation.',
      ),
      2 => 
      array (
        'term' => 'Failure handling and verification',
        'definition' => 'For A01 Broken Access Control, explain Failure handling and verification with concrete evidence such as policy, tenant isolation, failure, monitoring and connect that evidence to the decision \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\'. Evidence vocabulary: policy, tenant isolation, failure, monitoring.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does A01 Broken Access Control provide when answering \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\'?',
        'answer' => 'A01 Broken Access Control is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies broken access control, IDOR, least privilege, policy, tenant isolation, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals. Verification and rubric coverage: - Definition and mechanism: broken access control, IDOR, least privilege.',
      ),
      1 => 
      array (
        'question' => 'Which A01 Broken Access Control decisions and evidence must be traced for \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\'?',
        'answer' => 'Definition and mechanism: For A01 Broken Access Control, explain Definition and mechanism with concrete evidence such as broken access control, IDOR, least privilege and connect that evidence to the decision \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\'. Context and trade-offs: For A01 Broken Access Control, explain Context and trade-offs with concrete evidence such as broken access control, IDOR, least privilege, policy, tenant isolation and connect that evidence to the decision \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\'. Failure handling and verification: For A01 Broken Access Control, explain Failure handling and verification with concrete evidence such as policy, tenant isolation, failure, monitoring and connect that evidence to the decision \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use A01 Broken Access Control to resolve \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\'?',
        'answer' => 'The team is implementing A01 Broken Access Control and must resolve this concrete requirement: Explain how A01 Broken Access Control works in a production system and justify the implementation decision. Acceptance evidence covers Definition and mechanism, Context and trade-offs, Failure handling and verification, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in A01 Broken Access Control while answering \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\', and which evidence confirms recovery?',
        'answer' => 'The A01 Broken Access Control implementation answers \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing A01 Broken Access Control and must resolve this concrete requirement: Explain how A01 Broken Access Control works in a production system and justify the implementation decision. Acceptance evidence covers Definition and mechanism, Context and trade-offs, Failure handling and verification, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'A01 Broken Access Control is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies broken access control, IDOR, least privilege, policy, tenant isolation, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals.',
        'constraints' => 'The A01 Broken Access Control implementation answers \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The A01 Broken Access Control implementation answers \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The A01 Broken Access Control guarantee no longer holds for the scenario.',
        'prevention' => 'Verify Definition and mechanism with a focused assertion, state query, log, metric, or reproducible operational check for A01 Broken Access Control.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify Failure handling and verification with a focused assertion, state query, log, metric, or reproducible operational check for A01 Broken Access Control.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use A01 Broken Access Control when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add A01 Broken Access Control when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify Definition and mechanism with a focused assertion, state query, log, metric, or reproducible operational check for A01 Broken Access Control.',
      1 => 'Verify Context and trade-offs with a focused assertion, state query, log, metric, or reproducible operational check for A01 Broken Access Control.',
      2 => 'Verify Failure handling and verification with a focused assertion, state query, log, metric, or reproducible operational check for A01 Broken Access Control.',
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
      'description' => 'For A01 Broken Access Control, explain Definition and mechanism with concrete evidence such as broken access control, IDOR, least privilege and connect that evidence to the decision \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\'.',
      'terms' => 
      array (
        0 => 'broken access control',
        1 => 'IDOR',
        2 => 'least privilege',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'broken access control',
        ),
        1 => 
        array (
          0 => 'IDOR',
        ),
        2 => 
        array (
          0 => 'least privilege',
        ),
      ),
      'weight' => 4,
    ),
    1 => 
    array (
      'label' => 'Context and trade-offs',
      'description' => 'For A01 Broken Access Control, explain Context and trade-offs with concrete evidence such as broken access control, IDOR, least privilege, policy, tenant isolation and connect that evidence to the decision \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\'.',
      'terms' => 
      array (
        0 => 'broken access control',
        1 => 'IDOR',
        2 => 'least privilege',
        3 => 'policy',
        4 => 'tenant isolation',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'broken access control',
        ),
        1 => 
        array (
          0 => 'IDOR',
        ),
        2 => 
        array (
          0 => 'least privilege',
        ),
        3 => 
        array (
          0 => 'policy',
        ),
        4 => 
        array (
          0 => 'tenant isolation',
        ),
      ),
      'weight' => 3,
    ),
    2 => 
    array (
      'label' => 'Failure handling and verification',
      'description' => 'For A01 Broken Access Control, explain Failure handling and verification with concrete evidence such as policy, tenant isolation, failure, monitoring and connect that evidence to the decision \'Explain how A01 Broken Access Control works in a production system and justify the implementation decision.\'.',
      'terms' => 
      array (
        0 => 'policy',
        1 => 'tenant isolation',
        2 => 'failure',
        3 => 'monitoring',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'policy',
        ),
        1 => 
        array (
          0 => 'tenant isolation',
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
    0 => 'owasp-top-ten',
    1 => 'google-sre',
    2 => 'github-actions',
  ),
);
