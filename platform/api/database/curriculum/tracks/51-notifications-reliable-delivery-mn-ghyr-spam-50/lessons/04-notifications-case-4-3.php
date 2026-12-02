<?php

return array (
  'legacyKey' => '50-3',
  'slug' => 'notifications-case-4-3',
  'title' => 'Notifications · Case 4',
  'position' => 3,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Notifications · Case 4, apply it to the decision \'Can you promise exactly-once external email delivery?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'A timeout can hide a completed send. Local uniqueness does not control provider behavior.

The core idea
Use provider dedupe or query guarantees when available.

Treat Notifications · Case 4 as a contract at the boundary raised by this question: Can you promise exactly-once external email delivery? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Notifications · Case 4 from the scenario input through the decision point to the result for \'Can you promise exactly-once external email delivery?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Notifications · Case 4 and must resolve this concrete requirement: Can you promise exactly-once external email delivery? Acceptance evidence covers A timeout can hide a completed send, Local uniqueness does not control provider behavior, Use provider dedupe or query guarantees when available, Document and test remaining duplicate risk, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Notifications · Case 4 decision answers \'Can you promise exactly-once external email delivery?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Notifications · Case 4 implementation answers \'Can you promise exactly-once external email delivery?\' without proving A timeout can hide a completed send. The result can appear correct while Document and test remaining duplicate risk remains unverified, leaving the exact failure named by the question undetected.

Correct the Notifications · Case 4 design for \'Can you promise exactly-once external email delivery?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Notifications · Case 4 for \'Can you promise exactly-once external email delivery?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'A timeout can hide a completed send. Local uniqueness does not control provider behavior.',
    'practical_example' => 'The team is implementing Notifications · Case 4 and must resolve this concrete requirement: Can you promise exactly-once external email delivery? Acceptance evidence covers A timeout can hide a completed send, Local uniqueness does not control provider behavior, Use provider dedupe or query guarantees when available, Document and test remaining duplicate risk, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'Can you promise exactly-once external email delivery? Answer requirements: address A timeout can hide a completed send; Local uniqueness does not control provider behavior; Use provider dedupe or query guarantees when available; Document and test remaining duplicate risk. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'A timeout can hide a completed send. Local uniqueness does not control provider behavior. Use provider dedupe or query guarantees when available. A timeout can hide a completed send. Local uniqueness does not control provider behavior. The main failure to prevent is: The Notifications · Case 4 implementation answers \'Can you promise exactly-once external email delivery?\' without proving A timeout can hide a completed send. The result can appear correct while Document and test remaining duplicate risk remains unverified, leaving the exact failure named by the question undetected. Verify A timeout can hide a completed send with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 4.',
    'code' => NULL,
    'reference_solution' => 'A timeout can hide a completed send. Local uniqueness does not control provider behavior. Use provider dedupe or query guarantees when available. A timeout can hide a completed send. Local uniqueness does not control provider behavior. The main failure to prevent is: The Notifications · Case 4 implementation answers \'Can you promise exactly-once external email delivery?\' without proving A timeout can hide a completed send. The result can appear correct while Document and test remaining duplicate risk remains unverified, leaving the exact failure named by the question undetected. Verify A timeout can hide a completed send with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 4.',
    'common_mistake' => 'The Notifications · Case 4 implementation answers \'Can you promise exactly-once external email delivery?\' without proving A timeout can hide a completed send. The result can appear correct while Document and test remaining duplicate risk remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Notifications · Case 4 implementation answers \'Can you promise exactly-once external email delivery?\' without proving A timeout can hide a completed send. The result can appear correct while Document and test remaining duplicate risk remains unverified, leaving the exact failure named by the question undetected.',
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
      2 => 'timeout',
      3 => 'send',
      4 => 'local',
      5 => 'provider',
      6 => 'dedupe',
      7 => 'query',
      8 => 'duplicate',
      9 => 'risk',
    ),
    'brief' => 'A timeout can hide a completed send. Local uniqueness does not control provider behavior.',
    'definition' => 'A timeout can hide a completed send. Local uniqueness does not control provider behavior. Use provider dedupe or query guarantees when available.',
    'overview' => 
    array (
      'summary' => 'A timeout can hide a completed send. Local uniqueness does not control provider behavior.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'Can you promise exactly-once external email delivery?\' can violate the Notifications · Case 4 guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Notifications · Case 4, apply it to the decision \'Can you promise exactly-once external email delivery?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Notifications · Case 4 guarantees for \'Can you promise exactly-once external email delivery?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'A timeout can hide a completed send',
        'explanation' => 'For Notifications · Case 4, explain A timeout can hide a completed send with concrete evidence such as timeout, send and connect that evidence to the decision \'Can you promise exactly-once external email delivery?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'Local uniqueness does not control provider behavior',
        'explanation' => 'For Notifications · Case 4, explain Local uniqueness does not control provider behavior with concrete evidence such as local, provider and connect that evidence to the decision \'Can you promise exactly-once external email delivery?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'Use provider dedupe or query guarantees when available',
        'explanation' => 'For Notifications · Case 4, explain Use provider dedupe or query guarantees when available with concrete evidence such as dedupe, query and connect that evidence to the decision \'Can you promise exactly-once external email delivery?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'Document and test remaining duplicate risk',
        'explanation' => 'For Notifications · Case 4, explain Document and test remaining duplicate risk with concrete evidence such as duplicate, risk and connect that evidence to the decision \'Can you promise exactly-once external email delivery?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'Can you promise exactly-once external email delivery?\', locate the first state or assumption that can violate the Notifications · Case 4 guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Use provider dedupe or query guarantees when available.',
          1 => 'Treat Notifications · Case 4 as a contract at the boundary raised by this question: Can you promise exactly-once external email delivery? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Notifications · Case 4 from the scenario input through the decision point to the result for \'Can you promise exactly-once external email delivery?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'A timeout can hide a completed send: For Notifications · Case 4, explain A timeout can hide a completed send with concrete evidence such as timeout, send and connect that evidence to the decision \'Can you promise exactly-once external email delivery?\'.',
          1 => 'Local uniqueness does not control provider behavior: For Notifications · Case 4, explain Local uniqueness does not control provider behavior with concrete evidence such as local, provider and connect that evidence to the decision \'Can you promise exactly-once external email delivery?\'.',
          2 => 'Use provider dedupe or query guarantees when available: For Notifications · Case 4, explain Use provider dedupe or query guarantees when available with concrete evidence such as dedupe, query and connect that evidence to the decision \'Can you promise exactly-once external email delivery?\'.',
          3 => 'Document and test remaining duplicate risk: For Notifications · Case 4, explain Document and test remaining duplicate risk with concrete evidence such as duplicate, risk and connect that evidence to the decision \'Can you promise exactly-once external email delivery?\'.',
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
          0 => 'The team is implementing Notifications · Case 4 and must resolve this concrete requirement: Can you promise exactly-once external email delivery? Acceptance evidence covers A timeout can hide a completed send, Local uniqueness does not control provider behavior, Use provider dedupe or query guarantees when available, Document and test remaining duplicate risk, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Notifications · Case 4 decision answers \'Can you promise exactly-once external email delivery?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'Can you promise exactly-once external email delivery?\'.',
          1 => 'Decision: apply the Notifications · Case 4 rule at the component that owns the invariant.',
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
          0 => 'The Notifications · Case 4 implementation answers \'Can you promise exactly-once external email delivery?\' without proving A timeout can hide a completed send. The result can appear correct while Document and test remaining duplicate risk remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Notifications · Case 4 design for \'Can you promise exactly-once external email delivery?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Notifications · Case 4 for \'Can you promise exactly-once external email delivery?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify A timeout can hide a completed send with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 4.',
          1 => 'Verify Local uniqueness does not control provider behavior with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 4.',
          2 => 'Verify Use provider dedupe or query guarantees when available with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 4.',
          3 => 'Verify Document and test remaining duplicate risk with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 4.',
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
        'title' => 'A timeout can hide a completed send',
        'description' => 'For Notifications · Case 4, explain A timeout can hide a completed send with concrete evidence such as timeout, send and connect that evidence to the decision \'Can you promise exactly-once external email delivery?\'.',
      ),
      1 => 
      array (
        'title' => 'Local uniqueness does not control provider behavior',
        'description' => 'For Notifications · Case 4, explain Local uniqueness does not control provider behavior with concrete evidence such as local, provider and connect that evidence to the decision \'Can you promise exactly-once external email delivery?\'.',
      ),
      2 => 
      array (
        'title' => 'Use provider dedupe or query guarantees when available',
        'description' => 'For Notifications · Case 4, explain Use provider dedupe or query guarantees when available with concrete evidence such as dedupe, query and connect that evidence to the decision \'Can you promise exactly-once external email delivery?\'.',
      ),
      3 => 
      array (
        'title' => 'Document and test remaining duplicate risk',
        'description' => 'For Notifications · Case 4, explain Document and test remaining duplicate risk with concrete evidence such as duplicate, risk and connect that evidence to the decision \'Can you promise exactly-once external email delivery?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Notifications · Case 4 decision',
      'scenario' => 'The team is implementing Notifications · Case 4 and must resolve this concrete requirement: Can you promise exactly-once external email delivery? Acceptance evidence covers A timeout can hide a completed send, Local uniqueness does not control provider behavior, Use provider dedupe or query guarantees when available, Document and test remaining duplicate risk, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'Can you promise exactly-once external email delivery?',
      'decision' => 'A timeout can hide a completed send. Local uniqueness does not control provider behavior.',
      'outcome' => 'An observable result that satisfies the Notifications · Case 4 guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Notifications · Case 4 design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Notifications · Case 4 worked artifact',
        'purpose' => 'Inspect how the Notifications · Case 4 decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Notifications · Case 4 decision must protect.',
        ),
        'content' => 'Decision: Notifications · Case 4
Question: Can you promise exactly-once external email delivery?
Required guarantee: A timeout can hide a completed send. Local uniqueness does not control provider behavior.
Failure to prevent: The Notifications · Case 4 implementation answers \'Can you promise exactly-once external email delivery?\' without proving A timeout can hide a completed send. The result can appear correct while Document and test remaining duplicate risk remains unverified, leaving the exact failure named by the question undetected.
Evidence: A timeout can hide a completed send; Local uniqueness does not control provider behavior; Use provider dedupe or query guarantees when available; Document and test remaining duplicate risk',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Notifications · Case 4.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Notifications · Case 4 guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Notifications · Case 4 implementation answers \'Can you promise exactly-once external email delivery?\' without proving A timeout can hide a completed send. The result can appear correct while Document and test remaining duplicate risk remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Notifications · Case 4 result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Notifications · Case 4 and must resolve this concrete requirement: Can you promise exactly-once external email delivery? Acceptance evidence covers A timeout can hide a completed send, Local uniqueness does not control provider behavior, Use provider dedupe or query guarantees when available, Document and test remaining duplicate risk, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Notifications · Case 4 implementation answers \'Can you promise exactly-once external email delivery?\' without proving A timeout can hide a completed send. The result can appear correct while Document and test remaining duplicate risk remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify A timeout can hide a completed send with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 4.',
        1 => 'Verify Local uniqueness does not control provider behavior with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 4.',
        2 => 'Verify Use provider dedupe or query guarantees when available with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 4.',
        3 => 'Verify Document and test remaining duplicate risk with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 4.',
      ),
      'verification' => 
      array (
        0 => 'Verify A timeout can hide a completed send with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 4.',
        1 => 'Verify Local uniqueness does not control provider behavior with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 4.',
        2 => 'Verify Use provider dedupe or query guarantees when available with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 4.',
        3 => 'Verify Document and test remaining duplicate risk with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 4.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Notifications · Case 4 provide when answering \'Can you promise exactly-once external email delivery?\'?',
        'answer' => 'A timeout can hide a completed send. Local uniqueness does not control provider behavior. Use provider dedupe or query guarantees when available.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Notifications · Case 4 decisions and evidence must be traced for \'Can you promise exactly-once external email delivery?\'?',
        'answer' => 'A timeout can hide a completed send: For Notifications · Case 4, explain A timeout can hide a completed send with concrete evidence such as timeout, send and connect that evidence to the decision \'Can you promise exactly-once external email delivery?\'. Local uniqueness does not control provider behavior: For Notifications · Case 4, explain Local uniqueness does not control provider behavior with concrete evidence such as local, provider and connect that evidence to the decision \'Can you promise exactly-once external email delivery?\'. Use provider dedupe or query guarantees when available: For Notifications · Case 4, explain Use provider dedupe or query guarantees when available with concrete evidence such as dedupe, query and connect that evidence to the decision \'Can you promise exactly-once external email delivery?\'. Document and test remaining duplicate risk: For Notifications · Case 4, explain Document and test remaining duplicate risk with concrete evidence such as duplicate, risk and connect that evidence to the decision \'Can you promise exactly-once external email delivery?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Notifications · Case 4 to resolve \'Can you promise exactly-once external email delivery?\'?',
        'answer' => 'The team is implementing Notifications · Case 4 and must resolve this concrete requirement: Can you promise exactly-once external email delivery? Acceptance evidence covers A timeout can hide a completed send, Local uniqueness does not control provider behavior, Use provider dedupe or query guarantees when available, Document and test remaining duplicate risk, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Notifications · Case 4 while answering \'Can you promise exactly-once external email delivery?\', and which evidence confirms recovery?',
        'answer' => 'The Notifications · Case 4 implementation answers \'Can you promise exactly-once external email delivery?\' without proving A timeout can hide a completed send. The result can appear correct while Document and test remaining duplicate risk remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Notifications · Case 4',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Notifications · Case 4 guarantee with the simplest alternative that could answer \'Can you promise exactly-once external email delivery?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Notifications · Case 4, trade off A timeout can hide a completed send against implementation complexity and the cost of proving its evidence in production for \'Can you promise exactly-once external email delivery?\'.',
          1 => 'For Notifications · Case 4, trade off Local uniqueness does not control provider behavior against implementation complexity and the cost of proving its evidence in production for \'Can you promise exactly-once external email delivery?\'.',
          2 => 'For Notifications · Case 4, trade off Use provider dedupe or query guarantees when available against implementation complexity and the cost of proving its evidence in production for \'Can you promise exactly-once external email delivery?\'.',
          3 => 'For Notifications · Case 4, trade off Document and test remaining duplicate risk against implementation complexity and the cost of proving its evidence in production for \'Can you promise exactly-once external email delivery?\'.',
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
        'term' => 'A timeout can hide a completed send',
        'definition' => 'For Notifications · Case 4, explain A timeout can hide a completed send with concrete evidence such as timeout, send and connect that evidence to the decision \'Can you promise exactly-once external email delivery?\'. Evidence vocabulary: timeout, send.',
      ),
      1 => 
      array (
        'term' => 'Local uniqueness does not control provider behavior',
        'definition' => 'For Notifications · Case 4, explain Local uniqueness does not control provider behavior with concrete evidence such as local, provider and connect that evidence to the decision \'Can you promise exactly-once external email delivery?\'. Evidence vocabulary: local, provider.',
      ),
      2 => 
      array (
        'term' => 'Use provider dedupe or query guarantees when available',
        'definition' => 'For Notifications · Case 4, explain Use provider dedupe or query guarantees when available with concrete evidence such as dedupe, query and connect that evidence to the decision \'Can you promise exactly-once external email delivery?\'. Evidence vocabulary: dedupe, query.',
      ),
      3 => 
      array (
        'term' => 'Document and test remaining duplicate risk',
        'definition' => 'For Notifications · Case 4, explain Document and test remaining duplicate risk with concrete evidence such as duplicate, risk and connect that evidence to the decision \'Can you promise exactly-once external email delivery?\'. Evidence vocabulary: duplicate, risk.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Notifications · Case 4 provide when answering \'Can you promise exactly-once external email delivery?\'?',
        'answer' => 'A timeout can hide a completed send. Local uniqueness does not control provider behavior. Use provider dedupe or query guarantees when available.',
      ),
      1 => 
      array (
        'question' => 'Which Notifications · Case 4 decisions and evidence must be traced for \'Can you promise exactly-once external email delivery?\'?',
        'answer' => 'A timeout can hide a completed send: For Notifications · Case 4, explain A timeout can hide a completed send with concrete evidence such as timeout, send and connect that evidence to the decision \'Can you promise exactly-once external email delivery?\'. Local uniqueness does not control provider behavior: For Notifications · Case 4, explain Local uniqueness does not control provider behavior with concrete evidence such as local, provider and connect that evidence to the decision \'Can you promise exactly-once external email delivery?\'. Use provider dedupe or query guarantees when available: For Notifications · Case 4, explain Use provider dedupe or query guarantees when available with concrete evidence such as dedupe, query and connect that evidence to the decision \'Can you promise exactly-once external email delivery?\'. Document and test remaining duplicate risk: For Notifications · Case 4, explain Document and test remaining duplicate risk with concrete evidence such as duplicate, risk and connect that evidence to the decision \'Can you promise exactly-once external email delivery?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Notifications · Case 4 to resolve \'Can you promise exactly-once external email delivery?\'?',
        'answer' => 'The team is implementing Notifications · Case 4 and must resolve this concrete requirement: Can you promise exactly-once external email delivery? Acceptance evidence covers A timeout can hide a completed send, Local uniqueness does not control provider behavior, Use provider dedupe or query guarantees when available, Document and test remaining duplicate risk, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Notifications · Case 4 while answering \'Can you promise exactly-once external email delivery?\', and which evidence confirms recovery?',
        'answer' => 'The Notifications · Case 4 implementation answers \'Can you promise exactly-once external email delivery?\' without proving A timeout can hide a completed send. The result can appear correct while Document and test remaining duplicate risk remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Notifications · Case 4 and must resolve this concrete requirement: Can you promise exactly-once external email delivery? Acceptance evidence covers A timeout can hide a completed send, Local uniqueness does not control provider behavior, Use provider dedupe or query guarantees when available, Document and test remaining duplicate risk, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'A timeout can hide a completed send. Local uniqueness does not control provider behavior.',
        'constraints' => 'The Notifications · Case 4 implementation answers \'Can you promise exactly-once external email delivery?\' without proving A timeout can hide a completed send. The result can appear correct while Document and test remaining duplicate risk remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Notifications · Case 4 implementation answers \'Can you promise exactly-once external email delivery?\' without proving A timeout can hide a completed send. The result can appear correct while Document and test remaining duplicate risk remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Notifications · Case 4 guarantee no longer holds for the scenario.',
        'prevention' => 'Verify A timeout can hide a completed send with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 4.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify Document and test remaining duplicate risk with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 4.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Notifications · Case 4 when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Notifications · Case 4 when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify A timeout can hide a completed send with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 4.',
      1 => 'Verify Local uniqueness does not control provider behavior with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 4.',
      2 => 'Verify Use provider dedupe or query guarantees when available with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 4.',
      3 => 'Verify Document and test remaining duplicate risk with a focused assertion, state query, log, metric, or reproducible operational check for Notifications · Case 4.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'A timeout can hide a completed send',
      'description' => 'For Notifications · Case 4, explain A timeout can hide a completed send with concrete evidence such as timeout, send and connect that evidence to the decision \'Can you promise exactly-once external email delivery?\'.',
      'terms' => 
      array (
        0 => 'timeout',
        1 => 'send',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'timeout',
        ),
        1 => 
        array (
          0 => 'send',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'Local uniqueness does not control provider behavior',
      'description' => 'For Notifications · Case 4, explain Local uniqueness does not control provider behavior with concrete evidence such as local, provider and connect that evidence to the decision \'Can you promise exactly-once external email delivery?\'.',
      'terms' => 
      array (
        0 => 'local',
        1 => 'provider',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'local',
        ),
        1 => 
        array (
          0 => 'provider',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'Use provider dedupe or query guarantees when available',
      'description' => 'For Notifications · Case 4, explain Use provider dedupe or query guarantees when available with concrete evidence such as dedupe, query and connect that evidence to the decision \'Can you promise exactly-once external email delivery?\'.',
      'terms' => 
      array (
        0 => 'dedupe',
        1 => 'query',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'dedupe',
        ),
        1 => 
        array (
          0 => 'query',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'Document and test remaining duplicate risk',
      'description' => 'For Notifications · Case 4, explain Document and test remaining duplicate risk with concrete evidence such as duplicate, risk and connect that evidence to the decision \'Can you promise exactly-once external email delivery?\'.',
      'terms' => 
      array (
        0 => 'duplicate',
        1 => 'risk',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'duplicate',
        ),
        1 => 
        array (
          0 => 'risk',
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
