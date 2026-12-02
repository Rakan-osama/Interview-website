<?php

return array (
  'legacyKey' => 'se:application-security-2025:security-misconfiguration',
  'slug' => 'security-misconfiguration',
  'title' => 'A02 Security Misconfiguration',
  'position' => 2,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind A02 Security Misconfiguration, apply it to the decision \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'A02 Security Misconfiguration is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies security misconfiguration, hardening, least privilege, configuration drift, secure default, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals.

The core idea
Verification and rubric coverage: - Definition and mechanism: security misconfiguration, hardening, least privilege.

Treat A02 Security Misconfiguration as a contract at the boundary raised by this question: Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace A02 Security Misconfiguration from the scenario input through the decision point to the result for \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing A02 Security Misconfiguration and must resolve this concrete requirement: Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision. Acceptance evidence covers Definition and mechanism, Context and trade-offs, Failure handling and verification, so the review can distinguish the intended result from a superficially successful implementation.

A defensible A02 Security Misconfiguration decision answers \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The A02 Security Misconfiguration implementation answers \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected.

Correct the A02 Security Misconfiguration design for \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of A02 Security Misconfiguration for \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'A02 Security Misconfiguration is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies security misconfiguration, hardening, least privilege, configuration drift, secure default, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals.',
    'practical_example' => 'The team is implementing A02 Security Misconfiguration and must resolve this concrete requirement: Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision. Acceptance evidence covers Definition and mechanism, Context and trade-offs, Failure handling and verification, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision. Answer requirements: address Definition and mechanism; Context and trade-offs; Failure handling and verification. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'A02 Security Misconfiguration is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies security misconfiguration, hardening, least privilege, configuration drift, secure default, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals. Verification and rubric coverage: - Definition and mechanism: security misconfiguration, hardening, least privilege. A02 Security Misconfiguration is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies security misconfiguration, hardening, least privilege, configuration drift, secure default, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals. The main failure to prevent is: The A02 Security Misconfiguration implementation answers \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected. Verify Definition and mechanism with a focused assertion, state query, log, metric, or reproducible operational check for A02 Security Misconfiguration.',
    'code' => NULL,
    'reference_solution' => 'A02 Security Misconfiguration is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies security misconfiguration, hardening, least privilege, configuration drift, secure default, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals. Verification and rubric coverage: - Definition and mechanism: security misconfiguration, hardening, least privilege. A02 Security Misconfiguration is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies security misconfiguration, hardening, least privilege, configuration drift, secure default, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals. The main failure to prevent is: The A02 Security Misconfiguration implementation answers \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected. Verify Definition and mechanism with a focused assertion, state query, log, metric, or reproducible operational check for A02 Security Misconfiguration.',
    'common_mistake' => 'The A02 Security Misconfiguration implementation answers \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The A02 Security Misconfiguration implementation answers \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'a02',
      1 => 'security',
      2 => 'misconfiguration',
      3 => 'security misconfiguration',
      4 => 'hardening',
      5 => 'least privilege',
      6 => 'configuration drift',
      7 => 'secure default',
      8 => 'failure',
      9 => 'monitoring',
    ),
    'brief' => 'A02 Security Misconfiguration is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies security misconfiguration, hardening, least privilege, configuration drift, secure default, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals.',
    'definition' => 'A02 Security Misconfiguration is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies security misconfiguration, hardening, least privilege, configuration drift, secure default, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals. Verification and rubric coverage: - Definition and mechanism: security misconfiguration, hardening, least privilege.',
    'overview' => 
    array (
      'summary' => 'A02 Security Misconfiguration is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies security misconfiguration, hardening, least privilege, configuration drift, secure default, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\' can violate the A02 Security Misconfiguration guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind A02 Security Misconfiguration, apply it to the decision \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what A02 Security Misconfiguration guarantees for \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'Definition and mechanism',
        'explanation' => 'For A02 Security Misconfiguration, explain Definition and mechanism with concrete evidence such as security misconfiguration, hardening, least privilege and connect that evidence to the decision \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'Context and trade-offs',
        'explanation' => 'For A02 Security Misconfiguration, explain Context and trade-offs with concrete evidence such as security misconfiguration, hardening, least privilege, configuration drift, secure default and connect that evidence to the decision \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'Failure handling and verification',
        'explanation' => 'For A02 Security Misconfiguration, explain Failure handling and verification with concrete evidence such as configuration drift, secure default, failure, monitoring and connect that evidence to the decision \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\', locate the first state or assumption that can violate the A02 Security Misconfiguration guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Verification and rubric coverage: - Definition and mechanism: security misconfiguration, hardening, least privilege.',
          1 => 'Treat A02 Security Misconfiguration as a contract at the boundary raised by this question: Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace A02 Security Misconfiguration from the scenario input through the decision point to the result for \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'Definition and mechanism: For A02 Security Misconfiguration, explain Definition and mechanism with concrete evidence such as security misconfiguration, hardening, least privilege and connect that evidence to the decision \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\'.',
          1 => 'Context and trade-offs: For A02 Security Misconfiguration, explain Context and trade-offs with concrete evidence such as security misconfiguration, hardening, least privilege, configuration drift, secure default and connect that evidence to the decision \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\'.',
          2 => 'Failure handling and verification: For A02 Security Misconfiguration, explain Failure handling and verification with concrete evidence such as configuration drift, secure default, failure, monitoring and connect that evidence to the decision \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\'.',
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
          0 => 'The team is implementing A02 Security Misconfiguration and must resolve this concrete requirement: Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision. Acceptance evidence covers Definition and mechanism, Context and trade-offs, Failure handling and verification, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible A02 Security Misconfiguration decision answers \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\'.',
          1 => 'Decision: apply the A02 Security Misconfiguration rule at the component that owns the invariant.',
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
          0 => 'The A02 Security Misconfiguration implementation answers \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the A02 Security Misconfiguration design for \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of A02 Security Misconfiguration for \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify Definition and mechanism with a focused assertion, state query, log, metric, or reproducible operational check for A02 Security Misconfiguration.',
          1 => 'Verify Context and trade-offs with a focused assertion, state query, log, metric, or reproducible operational check for A02 Security Misconfiguration.',
          2 => 'Verify Failure handling and verification with a focused assertion, state query, log, metric, or reproducible operational check for A02 Security Misconfiguration.',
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
        'description' => 'For A02 Security Misconfiguration, explain Definition and mechanism with concrete evidence such as security misconfiguration, hardening, least privilege and connect that evidence to the decision \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\'.',
      ),
      1 => 
      array (
        'title' => 'Context and trade-offs',
        'description' => 'For A02 Security Misconfiguration, explain Context and trade-offs with concrete evidence such as security misconfiguration, hardening, least privilege, configuration drift, secure default and connect that evidence to the decision \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\'.',
      ),
      2 => 
      array (
        'title' => 'Failure handling and verification',
        'description' => 'For A02 Security Misconfiguration, explain Failure handling and verification with concrete evidence such as configuration drift, secure default, failure, monitoring and connect that evidence to the decision \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete A02 Security Misconfiguration decision',
      'scenario' => 'The team is implementing A02 Security Misconfiguration and must resolve this concrete requirement: Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision. Acceptance evidence covers Definition and mechanism, Context and trade-offs, Failure handling and verification, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.',
      'decision' => 'A02 Security Misconfiguration is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies security misconfiguration, hardening, least privilege, configuration drift, secure default, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals.',
      'outcome' => 'An observable result that satisfies the A02 Security Misconfiguration guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the A02 Security Misconfiguration design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'A02 Security Misconfiguration worked artifact',
        'purpose' => 'Inspect how the A02 Security Misconfiguration decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the A02 Security Misconfiguration decision must protect.',
        ),
        'content' => 'Decision: A02 Security Misconfiguration
Question: Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.
Required guarantee: A02 Security Misconfiguration is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies security misconfiguration, hardening, least privilege, configuration drift, secure default, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals.
Failure to prevent: The A02 Security Misconfiguration implementation answers \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected.
Evidence: Definition and mechanism; Context and trade-offs; Failure handling and verification',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for A02 Security Misconfiguration.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the A02 Security Misconfiguration guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The A02 Security Misconfiguration implementation answers \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The A02 Security Misconfiguration result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing A02 Security Misconfiguration and must resolve this concrete requirement: Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision. Acceptance evidence covers Definition and mechanism, Context and trade-offs, Failure handling and verification, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The A02 Security Misconfiguration implementation answers \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify Definition and mechanism with a focused assertion, state query, log, metric, or reproducible operational check for A02 Security Misconfiguration.',
        1 => 'Verify Context and trade-offs with a focused assertion, state query, log, metric, or reproducible operational check for A02 Security Misconfiguration.',
        2 => 'Verify Failure handling and verification with a focused assertion, state query, log, metric, or reproducible operational check for A02 Security Misconfiguration.',
      ),
      'verification' => 
      array (
        0 => 'Verify Definition and mechanism with a focused assertion, state query, log, metric, or reproducible operational check for A02 Security Misconfiguration.',
        1 => 'Verify Context and trade-offs with a focused assertion, state query, log, metric, or reproducible operational check for A02 Security Misconfiguration.',
        2 => 'Verify Failure handling and verification with a focused assertion, state query, log, metric, or reproducible operational check for A02 Security Misconfiguration.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does A02 Security Misconfiguration provide when answering \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\'?',
        'answer' => 'A02 Security Misconfiguration is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies security misconfiguration, hardening, least privilege, configuration drift, secure default, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals. Verification and rubric coverage: - Definition and mechanism: security misconfiguration, hardening, least privilege.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which A02 Security Misconfiguration decisions and evidence must be traced for \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\'?',
        'answer' => 'Definition and mechanism: For A02 Security Misconfiguration, explain Definition and mechanism with concrete evidence such as security misconfiguration, hardening, least privilege and connect that evidence to the decision \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\'. Context and trade-offs: For A02 Security Misconfiguration, explain Context and trade-offs with concrete evidence such as security misconfiguration, hardening, least privilege, configuration drift, secure default and connect that evidence to the decision \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\'. Failure handling and verification: For A02 Security Misconfiguration, explain Failure handling and verification with concrete evidence such as configuration drift, secure default, failure, monitoring and connect that evidence to the decision \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use A02 Security Misconfiguration to resolve \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\'?',
        'answer' => 'The team is implementing A02 Security Misconfiguration and must resolve this concrete requirement: Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision. Acceptance evidence covers Definition and mechanism, Context and trade-offs, Failure handling and verification, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in A02 Security Misconfiguration while answering \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\', and which evidence confirms recovery?',
        'answer' => 'The A02 Security Misconfiguration implementation answers \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for A02 Security Misconfiguration',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the A02 Security Misconfiguration guarantee with the simplest alternative that could answer \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For A02 Security Misconfiguration, trade off Definition and mechanism against implementation complexity and the cost of proving its evidence in production for \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\'.',
          1 => 'For A02 Security Misconfiguration, trade off Context and trade-offs against implementation complexity and the cost of proving its evidence in production for \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\'.',
          2 => 'For A02 Security Misconfiguration, trade off Failure handling and verification against implementation complexity and the cost of proving its evidence in production for \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\'.',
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
        'definition' => 'For A02 Security Misconfiguration, explain Definition and mechanism with concrete evidence such as security misconfiguration, hardening, least privilege and connect that evidence to the decision \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\'. Evidence vocabulary: security misconfiguration, hardening, least privilege.',
      ),
      1 => 
      array (
        'term' => 'Context and trade-offs',
        'definition' => 'For A02 Security Misconfiguration, explain Context and trade-offs with concrete evidence such as security misconfiguration, hardening, least privilege, configuration drift, secure default and connect that evidence to the decision \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\'. Evidence vocabulary: security misconfiguration, hardening, least privilege, configuration drift, secure default.',
      ),
      2 => 
      array (
        'term' => 'Failure handling and verification',
        'definition' => 'For A02 Security Misconfiguration, explain Failure handling and verification with concrete evidence such as configuration drift, secure default, failure, monitoring and connect that evidence to the decision \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\'. Evidence vocabulary: configuration drift, secure default, failure, monitoring.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does A02 Security Misconfiguration provide when answering \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\'?',
        'answer' => 'A02 Security Misconfiguration is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies security misconfiguration, hardening, least privilege, configuration drift, secure default, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals. Verification and rubric coverage: - Definition and mechanism: security misconfiguration, hardening, least privilege.',
      ),
      1 => 
      array (
        'question' => 'Which A02 Security Misconfiguration decisions and evidence must be traced for \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\'?',
        'answer' => 'Definition and mechanism: For A02 Security Misconfiguration, explain Definition and mechanism with concrete evidence such as security misconfiguration, hardening, least privilege and connect that evidence to the decision \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\'. Context and trade-offs: For A02 Security Misconfiguration, explain Context and trade-offs with concrete evidence such as security misconfiguration, hardening, least privilege, configuration drift, secure default and connect that evidence to the decision \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\'. Failure handling and verification: For A02 Security Misconfiguration, explain Failure handling and verification with concrete evidence such as configuration drift, secure default, failure, monitoring and connect that evidence to the decision \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use A02 Security Misconfiguration to resolve \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\'?',
        'answer' => 'The team is implementing A02 Security Misconfiguration and must resolve this concrete requirement: Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision. Acceptance evidence covers Definition and mechanism, Context and trade-offs, Failure handling and verification, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in A02 Security Misconfiguration while answering \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\', and which evidence confirms recovery?',
        'answer' => 'The A02 Security Misconfiguration implementation answers \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing A02 Security Misconfiguration and must resolve this concrete requirement: Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision. Acceptance evidence covers Definition and mechanism, Context and trade-offs, Failure handling and verification, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'A02 Security Misconfiguration is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies security misconfiguration, hardening, least privilege, configuration drift, secure default, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals.',
        'constraints' => 'The A02 Security Misconfiguration implementation answers \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The A02 Security Misconfiguration implementation answers \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The A02 Security Misconfiguration guarantee no longer holds for the scenario.',
        'prevention' => 'Verify Definition and mechanism with a focused assertion, state query, log, metric, or reproducible operational check for A02 Security Misconfiguration.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify Failure handling and verification with a focused assertion, state query, log, metric, or reproducible operational check for A02 Security Misconfiguration.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use A02 Security Misconfiguration when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add A02 Security Misconfiguration when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify Definition and mechanism with a focused assertion, state query, log, metric, or reproducible operational check for A02 Security Misconfiguration.',
      1 => 'Verify Context and trade-offs with a focused assertion, state query, log, metric, or reproducible operational check for A02 Security Misconfiguration.',
      2 => 'Verify Failure handling and verification with a focused assertion, state query, log, metric, or reproducible operational check for A02 Security Misconfiguration.',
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
      'description' => 'For A02 Security Misconfiguration, explain Definition and mechanism with concrete evidence such as security misconfiguration, hardening, least privilege and connect that evidence to the decision \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\'.',
      'terms' => 
      array (
        0 => 'security misconfiguration',
        1 => 'hardening',
        2 => 'least privilege',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'security misconfiguration',
        ),
        1 => 
        array (
          0 => 'hardening',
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
      'description' => 'For A02 Security Misconfiguration, explain Context and trade-offs with concrete evidence such as security misconfiguration, hardening, least privilege, configuration drift, secure default and connect that evidence to the decision \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\'.',
      'terms' => 
      array (
        0 => 'security misconfiguration',
        1 => 'hardening',
        2 => 'least privilege',
        3 => 'configuration drift',
        4 => 'secure default',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'security misconfiguration',
        ),
        1 => 
        array (
          0 => 'hardening',
        ),
        2 => 
        array (
          0 => 'least privilege',
        ),
        3 => 
        array (
          0 => 'configuration drift',
        ),
        4 => 
        array (
          0 => 'secure default',
        ),
      ),
      'weight' => 3,
    ),
    2 => 
    array (
      'label' => 'Failure handling and verification',
      'description' => 'For A02 Security Misconfiguration, explain Failure handling and verification with concrete evidence such as configuration drift, secure default, failure, monitoring and connect that evidence to the decision \'Explain how A02 Security Misconfiguration works in a production system and justify the implementation decision.\'.',
      'terms' => 
      array (
        0 => 'configuration drift',
        1 => 'secure default',
        2 => 'failure',
        3 => 'monitoring',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'configuration drift',
        ),
        1 => 
        array (
          0 => 'secure default',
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
