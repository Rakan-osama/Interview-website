<?php

return array (
  'legacyKey' => 'se:engineering-practice:refactoring-legacy',
  'slug' => 'refactoring-legacy',
  'title' => 'Safe Refactoring of Legacy Code',
  'position' => 3,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Safe Refactoring of Legacy Code, apply it to the decision \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Safe Refactoring of Legacy Code is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies refactoring, characterization test, seam, branch by abstraction, feature flag, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals.

The core idea
Verification and rubric coverage: - Definition and mechanism: refactoring, characterization test, seam.

Treat Safe Refactoring of Legacy Code as a contract at the boundary raised by this question: Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Safe Refactoring of Legacy Code from the scenario input through the decision point to the result for \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Safe Refactoring of Legacy Code and must resolve this concrete requirement: Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision. Acceptance evidence covers Definition and mechanism, Context and trade-offs, Failure handling and verification, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Safe Refactoring of Legacy Code decision answers \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Safe Refactoring of Legacy Code implementation answers \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected.

Correct the Safe Refactoring of Legacy Code design for \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Safe Refactoring of Legacy Code for \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Safe Refactoring of Legacy Code is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies refactoring, characterization test, seam, branch by abstraction, feature flag, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals.',
    'practical_example' => 'The team is implementing Safe Refactoring of Legacy Code and must resolve this concrete requirement: Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision. Acceptance evidence covers Definition and mechanism, Context and trade-offs, Failure handling and verification, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision. Answer requirements: address Definition and mechanism; Context and trade-offs; Failure handling and verification. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Safe Refactoring of Legacy Code is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies refactoring, characterization test, seam, branch by abstraction, feature flag, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals. Verification and rubric coverage: - Definition and mechanism: refactoring, characterization test, seam. Safe Refactoring of Legacy Code is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies refactoring, characterization test, seam, branch by abstraction, feature flag, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals. The main failure to prevent is: The Safe Refactoring of Legacy Code implementation answers \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected. Verify Definition and mechanism with a focused assertion, state query, log, metric, or reproducible operational check for Safe Refactoring of Legacy Code.',
    'code' => NULL,
    'reference_solution' => 'Safe Refactoring of Legacy Code is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies refactoring, characterization test, seam, branch by abstraction, feature flag, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals. Verification and rubric coverage: - Definition and mechanism: refactoring, characterization test, seam. Safe Refactoring of Legacy Code is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies refactoring, characterization test, seam, branch by abstraction, feature flag, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals. The main failure to prevent is: The Safe Refactoring of Legacy Code implementation answers \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected. Verify Definition and mechanism with a focused assertion, state query, log, metric, or reproducible operational check for Safe Refactoring of Legacy Code.',
    'common_mistake' => 'The Safe Refactoring of Legacy Code implementation answers \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Safe Refactoring of Legacy Code implementation answers \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'safe',
      1 => 'refactoring',
      2 => 'legacy',
      3 => 'code',
      4 => 'characterization test',
      5 => 'seam',
      6 => 'branch by abstraction',
      7 => 'feature flag',
      8 => 'failure',
      9 => 'monitoring',
    ),
    'brief' => 'Safe Refactoring of Legacy Code is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies refactoring, characterization test, seam, branch by abstraction, feature flag, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals.',
    'definition' => 'Safe Refactoring of Legacy Code is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies refactoring, characterization test, seam, branch by abstraction, feature flag, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals. Verification and rubric coverage: - Definition and mechanism: refactoring, characterization test, seam.',
    'overview' => 
    array (
      'summary' => 'Safe Refactoring of Legacy Code is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies refactoring, characterization test, seam, branch by abstraction, feature flag, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\' can violate the Safe Refactoring of Legacy Code guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Safe Refactoring of Legacy Code, apply it to the decision \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Safe Refactoring of Legacy Code guarantees for \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'Definition and mechanism',
        'explanation' => 'For Safe Refactoring of Legacy Code, explain Definition and mechanism with concrete evidence such as refactoring, characterization test, seam and connect that evidence to the decision \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'Context and trade-offs',
        'explanation' => 'For Safe Refactoring of Legacy Code, explain Context and trade-offs with concrete evidence such as refactoring, characterization test, seam, branch by abstraction, feature flag and connect that evidence to the decision \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'Failure handling and verification',
        'explanation' => 'For Safe Refactoring of Legacy Code, explain Failure handling and verification with concrete evidence such as branch by abstraction, feature flag, failure, monitoring and connect that evidence to the decision \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\', locate the first state or assumption that can violate the Safe Refactoring of Legacy Code guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Verification and rubric coverage: - Definition and mechanism: refactoring, characterization test, seam.',
          1 => 'Treat Safe Refactoring of Legacy Code as a contract at the boundary raised by this question: Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Safe Refactoring of Legacy Code from the scenario input through the decision point to the result for \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'Definition and mechanism: For Safe Refactoring of Legacy Code, explain Definition and mechanism with concrete evidence such as refactoring, characterization test, seam and connect that evidence to the decision \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\'.',
          1 => 'Context and trade-offs: For Safe Refactoring of Legacy Code, explain Context and trade-offs with concrete evidence such as refactoring, characterization test, seam, branch by abstraction, feature flag and connect that evidence to the decision \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\'.',
          2 => 'Failure handling and verification: For Safe Refactoring of Legacy Code, explain Failure handling and verification with concrete evidence such as branch by abstraction, feature flag, failure, monitoring and connect that evidence to the decision \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\'.',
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
          0 => 'The team is implementing Safe Refactoring of Legacy Code and must resolve this concrete requirement: Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision. Acceptance evidence covers Definition and mechanism, Context and trade-offs, Failure handling and verification, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Safe Refactoring of Legacy Code decision answers \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\'.',
          1 => 'Decision: apply the Safe Refactoring of Legacy Code rule at the component that owns the invariant.',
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
          0 => 'The Safe Refactoring of Legacy Code implementation answers \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Safe Refactoring of Legacy Code design for \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Safe Refactoring of Legacy Code for \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify Definition and mechanism with a focused assertion, state query, log, metric, or reproducible operational check for Safe Refactoring of Legacy Code.',
          1 => 'Verify Context and trade-offs with a focused assertion, state query, log, metric, or reproducible operational check for Safe Refactoring of Legacy Code.',
          2 => 'Verify Failure handling and verification with a focused assertion, state query, log, metric, or reproducible operational check for Safe Refactoring of Legacy Code.',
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
        'description' => 'For Safe Refactoring of Legacy Code, explain Definition and mechanism with concrete evidence such as refactoring, characterization test, seam and connect that evidence to the decision \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\'.',
      ),
      1 => 
      array (
        'title' => 'Context and trade-offs',
        'description' => 'For Safe Refactoring of Legacy Code, explain Context and trade-offs with concrete evidence such as refactoring, characterization test, seam, branch by abstraction, feature flag and connect that evidence to the decision \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\'.',
      ),
      2 => 
      array (
        'title' => 'Failure handling and verification',
        'description' => 'For Safe Refactoring of Legacy Code, explain Failure handling and verification with concrete evidence such as branch by abstraction, feature flag, failure, monitoring and connect that evidence to the decision \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Safe Refactoring of Legacy Code decision',
      'scenario' => 'The team is implementing Safe Refactoring of Legacy Code and must resolve this concrete requirement: Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision. Acceptance evidence covers Definition and mechanism, Context and trade-offs, Failure handling and verification, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.',
      'decision' => 'Safe Refactoring of Legacy Code is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies refactoring, characterization test, seam, branch by abstraction, feature flag, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals.',
      'outcome' => 'An observable result that satisfies the Safe Refactoring of Legacy Code guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Safe Refactoring of Legacy Code design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Safe Refactoring of Legacy Code worked artifact',
        'purpose' => 'Inspect how the Safe Refactoring of Legacy Code decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Safe Refactoring of Legacy Code decision must protect.',
        ),
        'content' => 'Decision: Safe Refactoring of Legacy Code
Question: Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.
Required guarantee: Safe Refactoring of Legacy Code is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies refactoring, characterization test, seam, branch by abstraction, feature flag, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals.
Failure to prevent: The Safe Refactoring of Legacy Code implementation answers \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected.
Evidence: Definition and mechanism; Context and trade-offs; Failure handling and verification',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Safe Refactoring of Legacy Code.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Safe Refactoring of Legacy Code guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Safe Refactoring of Legacy Code implementation answers \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Safe Refactoring of Legacy Code result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Safe Refactoring of Legacy Code and must resolve this concrete requirement: Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision. Acceptance evidence covers Definition and mechanism, Context and trade-offs, Failure handling and verification, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Safe Refactoring of Legacy Code implementation answers \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify Definition and mechanism with a focused assertion, state query, log, metric, or reproducible operational check for Safe Refactoring of Legacy Code.',
        1 => 'Verify Context and trade-offs with a focused assertion, state query, log, metric, or reproducible operational check for Safe Refactoring of Legacy Code.',
        2 => 'Verify Failure handling and verification with a focused assertion, state query, log, metric, or reproducible operational check for Safe Refactoring of Legacy Code.',
      ),
      'verification' => 
      array (
        0 => 'Verify Definition and mechanism with a focused assertion, state query, log, metric, or reproducible operational check for Safe Refactoring of Legacy Code.',
        1 => 'Verify Context and trade-offs with a focused assertion, state query, log, metric, or reproducible operational check for Safe Refactoring of Legacy Code.',
        2 => 'Verify Failure handling and verification with a focused assertion, state query, log, metric, or reproducible operational check for Safe Refactoring of Legacy Code.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Safe Refactoring of Legacy Code provide when answering \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\'?',
        'answer' => 'Safe Refactoring of Legacy Code is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies refactoring, characterization test, seam, branch by abstraction, feature flag, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals. Verification and rubric coverage: - Definition and mechanism: refactoring, characterization test, seam.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Safe Refactoring of Legacy Code decisions and evidence must be traced for \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\'?',
        'answer' => 'Definition and mechanism: For Safe Refactoring of Legacy Code, explain Definition and mechanism with concrete evidence such as refactoring, characterization test, seam and connect that evidence to the decision \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\'. Context and trade-offs: For Safe Refactoring of Legacy Code, explain Context and trade-offs with concrete evidence such as refactoring, characterization test, seam, branch by abstraction, feature flag and connect that evidence to the decision \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\'. Failure handling and verification: For Safe Refactoring of Legacy Code, explain Failure handling and verification with concrete evidence such as branch by abstraction, feature flag, failure, monitoring and connect that evidence to the decision \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Safe Refactoring of Legacy Code to resolve \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\'?',
        'answer' => 'The team is implementing Safe Refactoring of Legacy Code and must resolve this concrete requirement: Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision. Acceptance evidence covers Definition and mechanism, Context and trade-offs, Failure handling and verification, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Safe Refactoring of Legacy Code while answering \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\', and which evidence confirms recovery?',
        'answer' => 'The Safe Refactoring of Legacy Code implementation answers \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Safe Refactoring of Legacy Code',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Safe Refactoring of Legacy Code guarantee with the simplest alternative that could answer \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Safe Refactoring of Legacy Code, trade off Definition and mechanism against implementation complexity and the cost of proving its evidence in production for \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\'.',
          1 => 'For Safe Refactoring of Legacy Code, trade off Context and trade-offs against implementation complexity and the cost of proving its evidence in production for \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\'.',
          2 => 'For Safe Refactoring of Legacy Code, trade off Failure handling and verification against implementation complexity and the cost of proving its evidence in production for \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\'.',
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
        'definition' => 'For Safe Refactoring of Legacy Code, explain Definition and mechanism with concrete evidence such as refactoring, characterization test, seam and connect that evidence to the decision \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\'. Evidence vocabulary: refactoring, characterization test, seam.',
      ),
      1 => 
      array (
        'term' => 'Context and trade-offs',
        'definition' => 'For Safe Refactoring of Legacy Code, explain Context and trade-offs with concrete evidence such as refactoring, characterization test, seam, branch by abstraction, feature flag and connect that evidence to the decision \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\'. Evidence vocabulary: refactoring, characterization test, seam, branch by abstraction, feature flag.',
      ),
      2 => 
      array (
        'term' => 'Failure handling and verification',
        'definition' => 'For Safe Refactoring of Legacy Code, explain Failure handling and verification with concrete evidence such as branch by abstraction, feature flag, failure, monitoring and connect that evidence to the decision \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\'. Evidence vocabulary: branch by abstraction, feature flag, failure, monitoring.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Safe Refactoring of Legacy Code provide when answering \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\'?',
        'answer' => 'Safe Refactoring of Legacy Code is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies refactoring, characterization test, seam, branch by abstraction, feature flag, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals. Verification and rubric coverage: - Definition and mechanism: refactoring, characterization test, seam.',
      ),
      1 => 
      array (
        'question' => 'Which Safe Refactoring of Legacy Code decisions and evidence must be traced for \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\'?',
        'answer' => 'Definition and mechanism: For Safe Refactoring of Legacy Code, explain Definition and mechanism with concrete evidence such as refactoring, characterization test, seam and connect that evidence to the decision \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\'. Context and trade-offs: For Safe Refactoring of Legacy Code, explain Context and trade-offs with concrete evidence such as refactoring, characterization test, seam, branch by abstraction, feature flag and connect that evidence to the decision \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\'. Failure handling and verification: For Safe Refactoring of Legacy Code, explain Failure handling and verification with concrete evidence such as branch by abstraction, feature flag, failure, monitoring and connect that evidence to the decision \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Safe Refactoring of Legacy Code to resolve \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\'?',
        'answer' => 'The team is implementing Safe Refactoring of Legacy Code and must resolve this concrete requirement: Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision. Acceptance evidence covers Definition and mechanism, Context and trade-offs, Failure handling and verification, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Safe Refactoring of Legacy Code while answering \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\', and which evidence confirms recovery?',
        'answer' => 'The Safe Refactoring of Legacy Code implementation answers \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Safe Refactoring of Legacy Code and must resolve this concrete requirement: Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision. Acceptance evidence covers Definition and mechanism, Context and trade-offs, Failure handling and verification, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Safe Refactoring of Legacy Code is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies refactoring, characterization test, seam, branch by abstraction, feature flag, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals.',
        'constraints' => 'The Safe Refactoring of Legacy Code implementation answers \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Safe Refactoring of Legacy Code implementation answers \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Safe Refactoring of Legacy Code guarantee no longer holds for the scenario.',
        'prevention' => 'Verify Definition and mechanism with a focused assertion, state query, log, metric, or reproducible operational check for Safe Refactoring of Legacy Code.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify Failure handling and verification with a focused assertion, state query, log, metric, or reproducible operational check for Safe Refactoring of Legacy Code.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Safe Refactoring of Legacy Code when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Safe Refactoring of Legacy Code when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify Definition and mechanism with a focused assertion, state query, log, metric, or reproducible operational check for Safe Refactoring of Legacy Code.',
      1 => 'Verify Context and trade-offs with a focused assertion, state query, log, metric, or reproducible operational check for Safe Refactoring of Legacy Code.',
      2 => 'Verify Failure handling and verification with a focused assertion, state query, log, metric, or reproducible operational check for Safe Refactoring of Legacy Code.',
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
      'description' => 'For Safe Refactoring of Legacy Code, explain Definition and mechanism with concrete evidence such as refactoring, characterization test, seam and connect that evidence to the decision \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\'.',
      'terms' => 
      array (
        0 => 'refactoring',
        1 => 'characterization test',
        2 => 'seam',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'refactoring',
        ),
        1 => 
        array (
          0 => 'characterization test',
        ),
        2 => 
        array (
          0 => 'seam',
        ),
      ),
      'weight' => 4,
    ),
    1 => 
    array (
      'label' => 'Context and trade-offs',
      'description' => 'For Safe Refactoring of Legacy Code, explain Context and trade-offs with concrete evidence such as refactoring, characterization test, seam, branch by abstraction, feature flag and connect that evidence to the decision \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\'.',
      'terms' => 
      array (
        0 => 'refactoring',
        1 => 'characterization test',
        2 => 'seam',
        3 => 'branch by abstraction',
        4 => 'feature flag',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'refactoring',
        ),
        1 => 
        array (
          0 => 'characterization test',
        ),
        2 => 
        array (
          0 => 'seam',
        ),
        3 => 
        array (
          0 => 'branch by abstraction',
        ),
        4 => 
        array (
          0 => 'feature flag',
        ),
      ),
      'weight' => 3,
    ),
    2 => 
    array (
      'label' => 'Failure handling and verification',
      'description' => 'For Safe Refactoring of Legacy Code, explain Failure handling and verification with concrete evidence such as branch by abstraction, feature flag, failure, monitoring and connect that evidence to the decision \'Explain how Safe Refactoring of Legacy Code works in a production system and justify the implementation decision.\'.',
      'terms' => 
      array (
        0 => 'branch by abstraction',
        1 => 'feature flag',
        2 => 'failure',
        3 => 'monitoring',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'branch by abstraction',
        ),
        1 => 
        array (
          0 => 'feature flag',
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
