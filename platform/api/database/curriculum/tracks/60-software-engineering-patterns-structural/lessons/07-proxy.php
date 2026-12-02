<?php

return array (
  'legacyKey' => 'se:patterns-structural:proxy',
  'slug' => 'proxy',
  'title' => 'Proxy',
  'position' => 6,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Proxy, apply it to the decision \'Explain how Proxy works in a production system and justify the implementation decision.\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Proxy is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies Proxy, lazy loading, remote proxy, access control, N+1, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals.

The core idea
Verification and rubric coverage: - Definition and mechanism: Proxy, lazy loading, remote proxy.

Treat Proxy as a contract at the boundary raised by this question: Explain how Proxy works in a production system and justify the implementation decision. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Proxy from the scenario input through the decision point to the result for \'Explain how Proxy works in a production system and justify the implementation decision.\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Proxy and must resolve this concrete requirement: Explain how Proxy works in a production system and justify the implementation decision. Acceptance evidence covers Definition and mechanism, Context and trade-offs, Failure handling and verification, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Proxy decision answers \'Explain how Proxy works in a production system and justify the implementation decision.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Proxy implementation answers \'Explain how Proxy works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected.

Correct the Proxy design for \'Explain how Proxy works in a production system and justify the implementation decision.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Proxy for \'Explain how Proxy works in a production system and justify the implementation decision.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Proxy is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies Proxy, lazy loading, remote proxy, access control, N+1, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals.',
    'practical_example' => 'The team is implementing Proxy and must resolve this concrete requirement: Explain how Proxy works in a production system and justify the implementation decision. Acceptance evidence covers Definition and mechanism, Context and trade-offs, Failure handling and verification, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'Explain how Proxy works in a production system and justify the implementation decision. Answer requirements: address Definition and mechanism; Context and trade-offs; Failure handling and verification. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Proxy is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies Proxy, lazy loading, remote proxy, access control, N+1, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals. Verification and rubric coverage: - Definition and mechanism: Proxy, lazy loading, remote proxy. Proxy is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies Proxy, lazy loading, remote proxy, access control, N+1, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals. The main failure to prevent is: The Proxy implementation answers \'Explain how Proxy works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected. Verify Definition and mechanism with a focused assertion, state query, log, metric, or reproducible operational check for Proxy.',
    'code' => NULL,
    'reference_solution' => 'Proxy is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies Proxy, lazy loading, remote proxy, access control, N+1, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals. Verification and rubric coverage: - Definition and mechanism: Proxy, lazy loading, remote proxy. Proxy is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies Proxy, lazy loading, remote proxy, access control, N+1, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals. The main failure to prevent is: The Proxy implementation answers \'Explain how Proxy works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected. Verify Definition and mechanism with a focused assertion, state query, log, metric, or reproducible operational check for Proxy.',
    'common_mistake' => 'The Proxy implementation answers \'Explain how Proxy works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Proxy implementation answers \'Explain how Proxy works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'proxy',
      1 => 'Proxy',
      2 => 'lazy loading',
      3 => 'remote proxy',
      4 => 'access control',
      5 => 'N+1',
      6 => 'failure',
      7 => 'monitoring',
    ),
    'brief' => 'Proxy is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies Proxy, lazy loading, remote proxy, access control, N+1, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals.',
    'definition' => 'Proxy is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies Proxy, lazy loading, remote proxy, access control, N+1, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals. Verification and rubric coverage: - Definition and mechanism: Proxy, lazy loading, remote proxy.',
    'overview' => 
    array (
      'summary' => 'Proxy is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies Proxy, lazy loading, remote proxy, access control, N+1, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'Explain how Proxy works in a production system and justify the implementation decision.\' can violate the Proxy guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Proxy, apply it to the decision \'Explain how Proxy works in a production system and justify the implementation decision.\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Proxy guarantees for \'Explain how Proxy works in a production system and justify the implementation decision.\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'Definition and mechanism',
        'explanation' => 'For Proxy, explain Definition and mechanism with concrete evidence such as Proxy, lazy loading, remote proxy and connect that evidence to the decision \'Explain how Proxy works in a production system and justify the implementation decision.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'Context and trade-offs',
        'explanation' => 'For Proxy, explain Context and trade-offs with concrete evidence such as Proxy, lazy loading, remote proxy, access control, N+1 and connect that evidence to the decision \'Explain how Proxy works in a production system and justify the implementation decision.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'Failure handling and verification',
        'explanation' => 'For Proxy, explain Failure handling and verification with concrete evidence such as access control, N+1, failure, monitoring and connect that evidence to the decision \'Explain how Proxy works in a production system and justify the implementation decision.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'Explain how Proxy works in a production system and justify the implementation decision.\', locate the first state or assumption that can violate the Proxy guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Verification and rubric coverage: - Definition and mechanism: Proxy, lazy loading, remote proxy.',
          1 => 'Treat Proxy as a contract at the boundary raised by this question: Explain how Proxy works in a production system and justify the implementation decision. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Proxy from the scenario input through the decision point to the result for \'Explain how Proxy works in a production system and justify the implementation decision.\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'Definition and mechanism: For Proxy, explain Definition and mechanism with concrete evidence such as Proxy, lazy loading, remote proxy and connect that evidence to the decision \'Explain how Proxy works in a production system and justify the implementation decision.\'.',
          1 => 'Context and trade-offs: For Proxy, explain Context and trade-offs with concrete evidence such as Proxy, lazy loading, remote proxy, access control, N+1 and connect that evidence to the decision \'Explain how Proxy works in a production system and justify the implementation decision.\'.',
          2 => 'Failure handling and verification: For Proxy, explain Failure handling and verification with concrete evidence such as access control, N+1, failure, monitoring and connect that evidence to the decision \'Explain how Proxy works in a production system and justify the implementation decision.\'.',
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
          0 => 'The team is implementing Proxy and must resolve this concrete requirement: Explain how Proxy works in a production system and justify the implementation decision. Acceptance evidence covers Definition and mechanism, Context and trade-offs, Failure handling and verification, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Proxy decision answers \'Explain how Proxy works in a production system and justify the implementation decision.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'Explain how Proxy works in a production system and justify the implementation decision.\'.',
          1 => 'Decision: apply the Proxy rule at the component that owns the invariant.',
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
          0 => 'The Proxy implementation answers \'Explain how Proxy works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Proxy design for \'Explain how Proxy works in a production system and justify the implementation decision.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Proxy for \'Explain how Proxy works in a production system and justify the implementation decision.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify Definition and mechanism with a focused assertion, state query, log, metric, or reproducible operational check for Proxy.',
          1 => 'Verify Context and trade-offs with a focused assertion, state query, log, metric, or reproducible operational check for Proxy.',
          2 => 'Verify Failure handling and verification with a focused assertion, state query, log, metric, or reproducible operational check for Proxy.',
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
        'description' => 'For Proxy, explain Definition and mechanism with concrete evidence such as Proxy, lazy loading, remote proxy and connect that evidence to the decision \'Explain how Proxy works in a production system and justify the implementation decision.\'.',
      ),
      1 => 
      array (
        'title' => 'Context and trade-offs',
        'description' => 'For Proxy, explain Context and trade-offs with concrete evidence such as Proxy, lazy loading, remote proxy, access control, N+1 and connect that evidence to the decision \'Explain how Proxy works in a production system and justify the implementation decision.\'.',
      ),
      2 => 
      array (
        'title' => 'Failure handling and verification',
        'description' => 'For Proxy, explain Failure handling and verification with concrete evidence such as access control, N+1, failure, monitoring and connect that evidence to the decision \'Explain how Proxy works in a production system and justify the implementation decision.\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Proxy decision',
      'scenario' => 'The team is implementing Proxy and must resolve this concrete requirement: Explain how Proxy works in a production system and justify the implementation decision. Acceptance evidence covers Definition and mechanism, Context and trade-offs, Failure handling and verification, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'Explain how Proxy works in a production system and justify the implementation decision.',
      'decision' => 'Proxy is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies Proxy, lazy loading, remote proxy, access control, N+1, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals.',
      'outcome' => 'An observable result that satisfies the Proxy guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Proxy design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Proxy worked artifact',
        'purpose' => 'Inspect how the Proxy decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Proxy decision must protect.',
        ),
        'content' => 'Decision: Proxy
Question: Explain how Proxy works in a production system and justify the implementation decision.
Required guarantee: Proxy is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies Proxy, lazy loading, remote proxy, access control, N+1, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals.
Failure to prevent: The Proxy implementation answers \'Explain how Proxy works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected.
Evidence: Definition and mechanism; Context and trade-offs; Failure handling and verification',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Proxy.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Proxy guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Proxy implementation answers \'Explain how Proxy works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Proxy result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Proxy and must resolve this concrete requirement: Explain how Proxy works in a production system and justify the implementation decision. Acceptance evidence covers Definition and mechanism, Context and trade-offs, Failure handling and verification, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Proxy implementation answers \'Explain how Proxy works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify Definition and mechanism with a focused assertion, state query, log, metric, or reproducible operational check for Proxy.',
        1 => 'Verify Context and trade-offs with a focused assertion, state query, log, metric, or reproducible operational check for Proxy.',
        2 => 'Verify Failure handling and verification with a focused assertion, state query, log, metric, or reproducible operational check for Proxy.',
      ),
      'verification' => 
      array (
        0 => 'Verify Definition and mechanism with a focused assertion, state query, log, metric, or reproducible operational check for Proxy.',
        1 => 'Verify Context and trade-offs with a focused assertion, state query, log, metric, or reproducible operational check for Proxy.',
        2 => 'Verify Failure handling and verification with a focused assertion, state query, log, metric, or reproducible operational check for Proxy.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Proxy provide when answering \'Explain how Proxy works in a production system and justify the implementation decision.\'?',
        'answer' => 'Proxy is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies Proxy, lazy loading, remote proxy, access control, N+1, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals. Verification and rubric coverage: - Definition and mechanism: Proxy, lazy loading, remote proxy.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Proxy decisions and evidence must be traced for \'Explain how Proxy works in a production system and justify the implementation decision.\'?',
        'answer' => 'Definition and mechanism: For Proxy, explain Definition and mechanism with concrete evidence such as Proxy, lazy loading, remote proxy and connect that evidence to the decision \'Explain how Proxy works in a production system and justify the implementation decision.\'. Context and trade-offs: For Proxy, explain Context and trade-offs with concrete evidence such as Proxy, lazy loading, remote proxy, access control, N+1 and connect that evidence to the decision \'Explain how Proxy works in a production system and justify the implementation decision.\'. Failure handling and verification: For Proxy, explain Failure handling and verification with concrete evidence such as access control, N+1, failure, monitoring and connect that evidence to the decision \'Explain how Proxy works in a production system and justify the implementation decision.\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Proxy to resolve \'Explain how Proxy works in a production system and justify the implementation decision.\'?',
        'answer' => 'The team is implementing Proxy and must resolve this concrete requirement: Explain how Proxy works in a production system and justify the implementation decision. Acceptance evidence covers Definition and mechanism, Context and trade-offs, Failure handling and verification, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Proxy while answering \'Explain how Proxy works in a production system and justify the implementation decision.\', and which evidence confirms recovery?',
        'answer' => 'The Proxy implementation answers \'Explain how Proxy works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Proxy',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Proxy guarantee with the simplest alternative that could answer \'Explain how Proxy works in a production system and justify the implementation decision.\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Proxy, trade off Definition and mechanism against implementation complexity and the cost of proving its evidence in production for \'Explain how Proxy works in a production system and justify the implementation decision.\'.',
          1 => 'For Proxy, trade off Context and trade-offs against implementation complexity and the cost of proving its evidence in production for \'Explain how Proxy works in a production system and justify the implementation decision.\'.',
          2 => 'For Proxy, trade off Failure handling and verification against implementation complexity and the cost of proving its evidence in production for \'Explain how Proxy works in a production system and justify the implementation decision.\'.',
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
        'definition' => 'For Proxy, explain Definition and mechanism with concrete evidence such as Proxy, lazy loading, remote proxy and connect that evidence to the decision \'Explain how Proxy works in a production system and justify the implementation decision.\'. Evidence vocabulary: Proxy, lazy loading, remote proxy.',
      ),
      1 => 
      array (
        'term' => 'Context and trade-offs',
        'definition' => 'For Proxy, explain Context and trade-offs with concrete evidence such as Proxy, lazy loading, remote proxy, access control, N+1 and connect that evidence to the decision \'Explain how Proxy works in a production system and justify the implementation decision.\'. Evidence vocabulary: Proxy, lazy loading, remote proxy, access control, N+1.',
      ),
      2 => 
      array (
        'term' => 'Failure handling and verification',
        'definition' => 'For Proxy, explain Failure handling and verification with concrete evidence such as access control, N+1, failure, monitoring and connect that evidence to the decision \'Explain how Proxy works in a production system and justify the implementation decision.\'. Evidence vocabulary: access control, N+1, failure, monitoring.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Proxy provide when answering \'Explain how Proxy works in a production system and justify the implementation decision.\'?',
        'answer' => 'Proxy is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies Proxy, lazy loading, remote proxy, access control, N+1, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals. Verification and rubric coverage: - Definition and mechanism: Proxy, lazy loading, remote proxy.',
      ),
      1 => 
      array (
        'question' => 'Which Proxy decisions and evidence must be traced for \'Explain how Proxy works in a production system and justify the implementation decision.\'?',
        'answer' => 'Definition and mechanism: For Proxy, explain Definition and mechanism with concrete evidence such as Proxy, lazy loading, remote proxy and connect that evidence to the decision \'Explain how Proxy works in a production system and justify the implementation decision.\'. Context and trade-offs: For Proxy, explain Context and trade-offs with concrete evidence such as Proxy, lazy loading, remote proxy, access control, N+1 and connect that evidence to the decision \'Explain how Proxy works in a production system and justify the implementation decision.\'. Failure handling and verification: For Proxy, explain Failure handling and verification with concrete evidence such as access control, N+1, failure, monitoring and connect that evidence to the decision \'Explain how Proxy works in a production system and justify the implementation decision.\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Proxy to resolve \'Explain how Proxy works in a production system and justify the implementation decision.\'?',
        'answer' => 'The team is implementing Proxy and must resolve this concrete requirement: Explain how Proxy works in a production system and justify the implementation decision. Acceptance evidence covers Definition and mechanism, Context and trade-offs, Failure handling and verification, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Proxy while answering \'Explain how Proxy works in a production system and justify the implementation decision.\', and which evidence confirms recovery?',
        'answer' => 'The Proxy implementation answers \'Explain how Proxy works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Proxy and must resolve this concrete requirement: Explain how Proxy works in a production system and justify the implementation decision. Acceptance evidence covers Definition and mechanism, Context and trade-offs, Failure handling and verification, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Proxy is a deliberate engineering decision rather than a default tool. A strong design defines the problem and boundary first, applies Proxy, lazy loading, remote proxy, access control, N+1, failure, monitoring, handles the main failure path explicitly, and verifies the outcome with tests and production signals.',
        'constraints' => 'The Proxy implementation answers \'Explain how Proxy works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Proxy implementation answers \'Explain how Proxy works in a production system and justify the implementation decision.\' without proving Definition and mechanism. The result can appear correct while Failure handling and verification remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Proxy guarantee no longer holds for the scenario.',
        'prevention' => 'Verify Definition and mechanism with a focused assertion, state query, log, metric, or reproducible operational check for Proxy.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify Failure handling and verification with a focused assertion, state query, log, metric, or reproducible operational check for Proxy.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Proxy when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Proxy when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify Definition and mechanism with a focused assertion, state query, log, metric, or reproducible operational check for Proxy.',
      1 => 'Verify Context and trade-offs with a focused assertion, state query, log, metric, or reproducible operational check for Proxy.',
      2 => 'Verify Failure handling and verification with a focused assertion, state query, log, metric, or reproducible operational check for Proxy.',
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
      'description' => 'For Proxy, explain Definition and mechanism with concrete evidence such as Proxy, lazy loading, remote proxy and connect that evidence to the decision \'Explain how Proxy works in a production system and justify the implementation decision.\'.',
      'terms' => 
      array (
        0 => 'Proxy',
        1 => 'lazy loading',
        2 => 'remote proxy',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'Proxy',
        ),
        1 => 
        array (
          0 => 'lazy loading',
        ),
        2 => 
        array (
          0 => 'remote proxy',
        ),
      ),
      'weight' => 4,
    ),
    1 => 
    array (
      'label' => 'Context and trade-offs',
      'description' => 'For Proxy, explain Context and trade-offs with concrete evidence such as Proxy, lazy loading, remote proxy, access control, N+1 and connect that evidence to the decision \'Explain how Proxy works in a production system and justify the implementation decision.\'.',
      'terms' => 
      array (
        0 => 'Proxy',
        1 => 'lazy loading',
        2 => 'remote proxy',
        3 => 'access control',
        4 => 'N+1',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'Proxy',
        ),
        1 => 
        array (
          0 => 'lazy loading',
        ),
        2 => 
        array (
          0 => 'remote proxy',
        ),
        3 => 
        array (
          0 => 'access control',
        ),
        4 => 
        array (
          0 => 'N+1',
        ),
      ),
      'weight' => 3,
    ),
    2 => 
    array (
      'label' => 'Failure handling and verification',
      'description' => 'For Proxy, explain Failure handling and verification with concrete evidence such as access control, N+1, failure, monitoring and connect that evidence to the decision \'Explain how Proxy works in a production system and justify the implementation decision.\'.',
      'terms' => 
      array (
        0 => 'access control',
        1 => 'N+1',
        2 => 'failure',
        3 => 'monitoring',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'access control',
        ),
        1 => 
        array (
          0 => 'N+1',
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
