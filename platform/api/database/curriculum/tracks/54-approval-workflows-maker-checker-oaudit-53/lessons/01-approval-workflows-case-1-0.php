<?php

return array (
  'legacyKey' => '53-0',
  'slug' => 'approval-workflows-case-1-0',
  'title' => 'Approval Workflows · Case 1',
  'position' => 0,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Approval Workflows · Case 1, apply it to the decision \'How do you prevent changing a refund amount after approval?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Freeze or version the submitted payload. Bind decisions to fingerprint and version.

The core idea
Reject execution with mismatched approved version.

Treat Approval Workflows · Case 1 as a contract at the boundary raised by this question: How do you prevent changing a refund amount after approval? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Approval Workflows · Case 1 from the scenario input through the decision point to the result for \'How do you prevent changing a refund amount after approval?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Approval Workflows · Case 1 and must resolve this concrete requirement: How do you prevent changing a refund amount after approval? Acceptance evidence covers Freeze or version the submitted payload, Bind decisions to fingerprint and version, Reject execution with mismatched approved version, Require a new review for changed parameters, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Approval Workflows · Case 1 decision answers \'How do you prevent changing a refund amount after approval?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Approval Workflows · Case 1 implementation answers \'How do you prevent changing a refund amount after approval?\' without proving Freeze or version the submitted payload. The result can appear correct while Require a new review for changed parameters remains unverified, leaving the exact failure named by the question undetected.

Correct the Approval Workflows · Case 1 design for \'How do you prevent changing a refund amount after approval?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Approval Workflows · Case 1 for \'How do you prevent changing a refund amount after approval?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Freeze or version the submitted payload. Bind decisions to fingerprint and version.',
    'practical_example' => 'The team is implementing Approval Workflows · Case 1 and must resolve this concrete requirement: How do you prevent changing a refund amount after approval? Acceptance evidence covers Freeze or version the submitted payload, Bind decisions to fingerprint and version, Reject execution with mismatched approved version, Require a new review for changed parameters, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'How do you prevent changing a refund amount after approval? Answer requirements: address Freeze or version the submitted payload; Bind decisions to fingerprint and version; Reject execution with mismatched approved version; Require a new review for changed parameters. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Freeze or version the submitted payload. Bind decisions to fingerprint and version. Reject execution with mismatched approved version. Freeze or version the submitted payload. Bind decisions to fingerprint and version. The main failure to prevent is: The Approval Workflows · Case 1 implementation answers \'How do you prevent changing a refund amount after approval?\' without proving Freeze or version the submitted payload. The result can appear correct while Require a new review for changed parameters remains unverified, leaving the exact failure named by the question undetected. Verify Freeze or version the submitted payload with a focused assertion, state query, log, metric, or reproducible operational check for Approval Workflows · Case 1.',
    'code' => NULL,
    'reference_solution' => 'Freeze or version the submitted payload. Bind decisions to fingerprint and version. Reject execution with mismatched approved version. Freeze or version the submitted payload. Bind decisions to fingerprint and version. The main failure to prevent is: The Approval Workflows · Case 1 implementation answers \'How do you prevent changing a refund amount after approval?\' without proving Freeze or version the submitted payload. The result can appear correct while Require a new review for changed parameters remains unverified, leaving the exact failure named by the question undetected. Verify Freeze or version the submitted payload with a focused assertion, state query, log, metric, or reproducible operational check for Approval Workflows · Case 1.',
    'common_mistake' => 'The Approval Workflows · Case 1 implementation answers \'How do you prevent changing a refund amount after approval?\' without proving Freeze or version the submitted payload. The result can appear correct while Require a new review for changed parameters remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Approval Workflows · Case 1 implementation answers \'How do you prevent changing a refund amount after approval?\' without proving Freeze or version the submitted payload. The result can appear correct while Require a new review for changed parameters remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'approval',
      1 => 'workflows',
      2 => 'case',
      3 => 'freeze',
      4 => 'version',
      5 => 'fingerprint',
      6 => 'decision',
      7 => 'reject',
      8 => 'mismatch',
      9 => 'review',
      10 => 'change',
    ),
    'brief' => 'Freeze or version the submitted payload. Bind decisions to fingerprint and version.',
    'definition' => 'Freeze or version the submitted payload. Bind decisions to fingerprint and version. Reject execution with mismatched approved version.',
    'overview' => 
    array (
      'summary' => 'Freeze or version the submitted payload. Bind decisions to fingerprint and version.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'How do you prevent changing a refund amount after approval?\' can violate the Approval Workflows · Case 1 guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Approval Workflows · Case 1, apply it to the decision \'How do you prevent changing a refund amount after approval?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Approval Workflows · Case 1 guarantees for \'How do you prevent changing a refund amount after approval?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'Freeze or version the submitted payload',
        'explanation' => 'For Approval Workflows · Case 1, explain Freeze or version the submitted payload with concrete evidence such as freeze, version and connect that evidence to the decision \'How do you prevent changing a refund amount after approval?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'Bind decisions to fingerprint and version',
        'explanation' => 'For Approval Workflows · Case 1, explain Bind decisions to fingerprint and version with concrete evidence such as fingerprint, decision and connect that evidence to the decision \'How do you prevent changing a refund amount after approval?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'Reject execution with mismatched approved version',
        'explanation' => 'For Approval Workflows · Case 1, explain Reject execution with mismatched approved version with concrete evidence such as reject, mismatch and connect that evidence to the decision \'How do you prevent changing a refund amount after approval?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'Require a new review for changed parameters',
        'explanation' => 'For Approval Workflows · Case 1, explain Require a new review for changed parameters with concrete evidence such as review, change and connect that evidence to the decision \'How do you prevent changing a refund amount after approval?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'How do you prevent changing a refund amount after approval?\', locate the first state or assumption that can violate the Approval Workflows · Case 1 guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Reject execution with mismatched approved version.',
          1 => 'Treat Approval Workflows · Case 1 as a contract at the boundary raised by this question: How do you prevent changing a refund amount after approval? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Approval Workflows · Case 1 from the scenario input through the decision point to the result for \'How do you prevent changing a refund amount after approval?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'Freeze or version the submitted payload: For Approval Workflows · Case 1, explain Freeze or version the submitted payload with concrete evidence such as freeze, version and connect that evidence to the decision \'How do you prevent changing a refund amount after approval?\'.',
          1 => 'Bind decisions to fingerprint and version: For Approval Workflows · Case 1, explain Bind decisions to fingerprint and version with concrete evidence such as fingerprint, decision and connect that evidence to the decision \'How do you prevent changing a refund amount after approval?\'.',
          2 => 'Reject execution with mismatched approved version: For Approval Workflows · Case 1, explain Reject execution with mismatched approved version with concrete evidence such as reject, mismatch and connect that evidence to the decision \'How do you prevent changing a refund amount after approval?\'.',
          3 => 'Require a new review for changed parameters: For Approval Workflows · Case 1, explain Require a new review for changed parameters with concrete evidence such as review, change and connect that evidence to the decision \'How do you prevent changing a refund amount after approval?\'.',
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
          0 => 'The team is implementing Approval Workflows · Case 1 and must resolve this concrete requirement: How do you prevent changing a refund amount after approval? Acceptance evidence covers Freeze or version the submitted payload, Bind decisions to fingerprint and version, Reject execution with mismatched approved version, Require a new review for changed parameters, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Approval Workflows · Case 1 decision answers \'How do you prevent changing a refund amount after approval?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'How do you prevent changing a refund amount after approval?\'.',
          1 => 'Decision: apply the Approval Workflows · Case 1 rule at the component that owns the invariant.',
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
          0 => 'The Approval Workflows · Case 1 implementation answers \'How do you prevent changing a refund amount after approval?\' without proving Freeze or version the submitted payload. The result can appear correct while Require a new review for changed parameters remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Approval Workflows · Case 1 design for \'How do you prevent changing a refund amount after approval?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Approval Workflows · Case 1 for \'How do you prevent changing a refund amount after approval?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify Freeze or version the submitted payload with a focused assertion, state query, log, metric, or reproducible operational check for Approval Workflows · Case 1.',
          1 => 'Verify Bind decisions to fingerprint and version with a focused assertion, state query, log, metric, or reproducible operational check for Approval Workflows · Case 1.',
          2 => 'Verify Reject execution with mismatched approved version with a focused assertion, state query, log, metric, or reproducible operational check for Approval Workflows · Case 1.',
          3 => 'Verify Require a new review for changed parameters with a focused assertion, state query, log, metric, or reproducible operational check for Approval Workflows · Case 1.',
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
        'title' => 'Freeze or version the submitted payload',
        'description' => 'For Approval Workflows · Case 1, explain Freeze or version the submitted payload with concrete evidence such as freeze, version and connect that evidence to the decision \'How do you prevent changing a refund amount after approval?\'.',
      ),
      1 => 
      array (
        'title' => 'Bind decisions to fingerprint and version',
        'description' => 'For Approval Workflows · Case 1, explain Bind decisions to fingerprint and version with concrete evidence such as fingerprint, decision and connect that evidence to the decision \'How do you prevent changing a refund amount after approval?\'.',
      ),
      2 => 
      array (
        'title' => 'Reject execution with mismatched approved version',
        'description' => 'For Approval Workflows · Case 1, explain Reject execution with mismatched approved version with concrete evidence such as reject, mismatch and connect that evidence to the decision \'How do you prevent changing a refund amount after approval?\'.',
      ),
      3 => 
      array (
        'title' => 'Require a new review for changed parameters',
        'description' => 'For Approval Workflows · Case 1, explain Require a new review for changed parameters with concrete evidence such as review, change and connect that evidence to the decision \'How do you prevent changing a refund amount after approval?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Approval Workflows · Case 1 decision',
      'scenario' => 'The team is implementing Approval Workflows · Case 1 and must resolve this concrete requirement: How do you prevent changing a refund amount after approval? Acceptance evidence covers Freeze or version the submitted payload, Bind decisions to fingerprint and version, Reject execution with mismatched approved version, Require a new review for changed parameters, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'How do you prevent changing a refund amount after approval?',
      'decision' => 'Freeze or version the submitted payload. Bind decisions to fingerprint and version.',
      'outcome' => 'An observable result that satisfies the Approval Workflows · Case 1 guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Approval Workflows · Case 1 design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Approval Workflows · Case 1 worked artifact',
        'purpose' => 'Inspect how the Approval Workflows · Case 1 decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Approval Workflows · Case 1 decision must protect.',
        ),
        'content' => 'Decision: Approval Workflows · Case 1
Question: How do you prevent changing a refund amount after approval?
Required guarantee: Freeze or version the submitted payload. Bind decisions to fingerprint and version.
Failure to prevent: The Approval Workflows · Case 1 implementation answers \'How do you prevent changing a refund amount after approval?\' without proving Freeze or version the submitted payload. The result can appear correct while Require a new review for changed parameters remains unverified, leaving the exact failure named by the question undetected.
Evidence: Freeze or version the submitted payload; Bind decisions to fingerprint and version; Reject execution with mismatched approved version; Require a new review for changed parameters',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Approval Workflows · Case 1.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Approval Workflows · Case 1 guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Approval Workflows · Case 1 implementation answers \'How do you prevent changing a refund amount after approval?\' without proving Freeze or version the submitted payload. The result can appear correct while Require a new review for changed parameters remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Approval Workflows · Case 1 result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Approval Workflows · Case 1 and must resolve this concrete requirement: How do you prevent changing a refund amount after approval? Acceptance evidence covers Freeze or version the submitted payload, Bind decisions to fingerprint and version, Reject execution with mismatched approved version, Require a new review for changed parameters, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Approval Workflows · Case 1 implementation answers \'How do you prevent changing a refund amount after approval?\' without proving Freeze or version the submitted payload. The result can appear correct while Require a new review for changed parameters remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify Freeze or version the submitted payload with a focused assertion, state query, log, metric, or reproducible operational check for Approval Workflows · Case 1.',
        1 => 'Verify Bind decisions to fingerprint and version with a focused assertion, state query, log, metric, or reproducible operational check for Approval Workflows · Case 1.',
        2 => 'Verify Reject execution with mismatched approved version with a focused assertion, state query, log, metric, or reproducible operational check for Approval Workflows · Case 1.',
        3 => 'Verify Require a new review for changed parameters with a focused assertion, state query, log, metric, or reproducible operational check for Approval Workflows · Case 1.',
      ),
      'verification' => 
      array (
        0 => 'Verify Freeze or version the submitted payload with a focused assertion, state query, log, metric, or reproducible operational check for Approval Workflows · Case 1.',
        1 => 'Verify Bind decisions to fingerprint and version with a focused assertion, state query, log, metric, or reproducible operational check for Approval Workflows · Case 1.',
        2 => 'Verify Reject execution with mismatched approved version with a focused assertion, state query, log, metric, or reproducible operational check for Approval Workflows · Case 1.',
        3 => 'Verify Require a new review for changed parameters with a focused assertion, state query, log, metric, or reproducible operational check for Approval Workflows · Case 1.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Approval Workflows · Case 1 provide when answering \'How do you prevent changing a refund amount after approval?\'?',
        'answer' => 'Freeze or version the submitted payload. Bind decisions to fingerprint and version. Reject execution with mismatched approved version.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Approval Workflows · Case 1 decisions and evidence must be traced for \'How do you prevent changing a refund amount after approval?\'?',
        'answer' => 'Freeze or version the submitted payload: For Approval Workflows · Case 1, explain Freeze or version the submitted payload with concrete evidence such as freeze, version and connect that evidence to the decision \'How do you prevent changing a refund amount after approval?\'. Bind decisions to fingerprint and version: For Approval Workflows · Case 1, explain Bind decisions to fingerprint and version with concrete evidence such as fingerprint, decision and connect that evidence to the decision \'How do you prevent changing a refund amount after approval?\'. Reject execution with mismatched approved version: For Approval Workflows · Case 1, explain Reject execution with mismatched approved version with concrete evidence such as reject, mismatch and connect that evidence to the decision \'How do you prevent changing a refund amount after approval?\'. Require a new review for changed parameters: For Approval Workflows · Case 1, explain Require a new review for changed parameters with concrete evidence such as review, change and connect that evidence to the decision \'How do you prevent changing a refund amount after approval?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Approval Workflows · Case 1 to resolve \'How do you prevent changing a refund amount after approval?\'?',
        'answer' => 'The team is implementing Approval Workflows · Case 1 and must resolve this concrete requirement: How do you prevent changing a refund amount after approval? Acceptance evidence covers Freeze or version the submitted payload, Bind decisions to fingerprint and version, Reject execution with mismatched approved version, Require a new review for changed parameters, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Approval Workflows · Case 1 while answering \'How do you prevent changing a refund amount after approval?\', and which evidence confirms recovery?',
        'answer' => 'The Approval Workflows · Case 1 implementation answers \'How do you prevent changing a refund amount after approval?\' without proving Freeze or version the submitted payload. The result can appear correct while Require a new review for changed parameters remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Approval Workflows · Case 1',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Approval Workflows · Case 1 guarantee with the simplest alternative that could answer \'How do you prevent changing a refund amount after approval?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Approval Workflows · Case 1, trade off Freeze or version the submitted payload against implementation complexity and the cost of proving its evidence in production for \'How do you prevent changing a refund amount after approval?\'.',
          1 => 'For Approval Workflows · Case 1, trade off Bind decisions to fingerprint and version against implementation complexity and the cost of proving its evidence in production for \'How do you prevent changing a refund amount after approval?\'.',
          2 => 'For Approval Workflows · Case 1, trade off Reject execution with mismatched approved version against implementation complexity and the cost of proving its evidence in production for \'How do you prevent changing a refund amount after approval?\'.',
          3 => 'For Approval Workflows · Case 1, trade off Require a new review for changed parameters against implementation complexity and the cost of proving its evidence in production for \'How do you prevent changing a refund amount after approval?\'.',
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
        'term' => 'Freeze or version the submitted payload',
        'definition' => 'For Approval Workflows · Case 1, explain Freeze or version the submitted payload with concrete evidence such as freeze, version and connect that evidence to the decision \'How do you prevent changing a refund amount after approval?\'. Evidence vocabulary: freeze, version.',
      ),
      1 => 
      array (
        'term' => 'Bind decisions to fingerprint and version',
        'definition' => 'For Approval Workflows · Case 1, explain Bind decisions to fingerprint and version with concrete evidence such as fingerprint, decision and connect that evidence to the decision \'How do you prevent changing a refund amount after approval?\'. Evidence vocabulary: fingerprint, decision.',
      ),
      2 => 
      array (
        'term' => 'Reject execution with mismatched approved version',
        'definition' => 'For Approval Workflows · Case 1, explain Reject execution with mismatched approved version with concrete evidence such as reject, mismatch and connect that evidence to the decision \'How do you prevent changing a refund amount after approval?\'. Evidence vocabulary: reject, mismatch.',
      ),
      3 => 
      array (
        'term' => 'Require a new review for changed parameters',
        'definition' => 'For Approval Workflows · Case 1, explain Require a new review for changed parameters with concrete evidence such as review, change and connect that evidence to the decision \'How do you prevent changing a refund amount after approval?\'. Evidence vocabulary: review, change.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Approval Workflows · Case 1 provide when answering \'How do you prevent changing a refund amount after approval?\'?',
        'answer' => 'Freeze or version the submitted payload. Bind decisions to fingerprint and version. Reject execution with mismatched approved version.',
      ),
      1 => 
      array (
        'question' => 'Which Approval Workflows · Case 1 decisions and evidence must be traced for \'How do you prevent changing a refund amount after approval?\'?',
        'answer' => 'Freeze or version the submitted payload: For Approval Workflows · Case 1, explain Freeze or version the submitted payload with concrete evidence such as freeze, version and connect that evidence to the decision \'How do you prevent changing a refund amount after approval?\'. Bind decisions to fingerprint and version: For Approval Workflows · Case 1, explain Bind decisions to fingerprint and version with concrete evidence such as fingerprint, decision and connect that evidence to the decision \'How do you prevent changing a refund amount after approval?\'. Reject execution with mismatched approved version: For Approval Workflows · Case 1, explain Reject execution with mismatched approved version with concrete evidence such as reject, mismatch and connect that evidence to the decision \'How do you prevent changing a refund amount after approval?\'. Require a new review for changed parameters: For Approval Workflows · Case 1, explain Require a new review for changed parameters with concrete evidence such as review, change and connect that evidence to the decision \'How do you prevent changing a refund amount after approval?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Approval Workflows · Case 1 to resolve \'How do you prevent changing a refund amount after approval?\'?',
        'answer' => 'The team is implementing Approval Workflows · Case 1 and must resolve this concrete requirement: How do you prevent changing a refund amount after approval? Acceptance evidence covers Freeze or version the submitted payload, Bind decisions to fingerprint and version, Reject execution with mismatched approved version, Require a new review for changed parameters, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Approval Workflows · Case 1 while answering \'How do you prevent changing a refund amount after approval?\', and which evidence confirms recovery?',
        'answer' => 'The Approval Workflows · Case 1 implementation answers \'How do you prevent changing a refund amount after approval?\' without proving Freeze or version the submitted payload. The result can appear correct while Require a new review for changed parameters remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Approval Workflows · Case 1 and must resolve this concrete requirement: How do you prevent changing a refund amount after approval? Acceptance evidence covers Freeze or version the submitted payload, Bind decisions to fingerprint and version, Reject execution with mismatched approved version, Require a new review for changed parameters, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Freeze or version the submitted payload. Bind decisions to fingerprint and version.',
        'constraints' => 'The Approval Workflows · Case 1 implementation answers \'How do you prevent changing a refund amount after approval?\' without proving Freeze or version the submitted payload. The result can appear correct while Require a new review for changed parameters remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Approval Workflows · Case 1 implementation answers \'How do you prevent changing a refund amount after approval?\' without proving Freeze or version the submitted payload. The result can appear correct while Require a new review for changed parameters remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Approval Workflows · Case 1 guarantee no longer holds for the scenario.',
        'prevention' => 'Verify Freeze or version the submitted payload with a focused assertion, state query, log, metric, or reproducible operational check for Approval Workflows · Case 1.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify Require a new review for changed parameters with a focused assertion, state query, log, metric, or reproducible operational check for Approval Workflows · Case 1.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Approval Workflows · Case 1 when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Approval Workflows · Case 1 when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify Freeze or version the submitted payload with a focused assertion, state query, log, metric, or reproducible operational check for Approval Workflows · Case 1.',
      1 => 'Verify Bind decisions to fingerprint and version with a focused assertion, state query, log, metric, or reproducible operational check for Approval Workflows · Case 1.',
      2 => 'Verify Reject execution with mismatched approved version with a focused assertion, state query, log, metric, or reproducible operational check for Approval Workflows · Case 1.',
      3 => 'Verify Require a new review for changed parameters with a focused assertion, state query, log, metric, or reproducible operational check for Approval Workflows · Case 1.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'Freeze or version the submitted payload',
      'description' => 'For Approval Workflows · Case 1, explain Freeze or version the submitted payload with concrete evidence such as freeze, version and connect that evidence to the decision \'How do you prevent changing a refund amount after approval?\'.',
      'terms' => 
      array (
        0 => 'freeze',
        1 => 'version',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'freeze',
        ),
        1 => 
        array (
          0 => 'version',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'Bind decisions to fingerprint and version',
      'description' => 'For Approval Workflows · Case 1, explain Bind decisions to fingerprint and version with concrete evidence such as fingerprint, decision and connect that evidence to the decision \'How do you prevent changing a refund amount after approval?\'.',
      'terms' => 
      array (
        0 => 'fingerprint',
        1 => 'decision',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'fingerprint',
        ),
        1 => 
        array (
          0 => 'decision',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'Reject execution with mismatched approved version',
      'description' => 'For Approval Workflows · Case 1, explain Reject execution with mismatched approved version with concrete evidence such as reject, mismatch and connect that evidence to the decision \'How do you prevent changing a refund amount after approval?\'.',
      'terms' => 
      array (
        0 => 'reject',
        1 => 'mismatch',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'reject',
        ),
        1 => 
        array (
          0 => 'mismatch',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'Require a new review for changed parameters',
      'description' => 'For Approval Workflows · Case 1, explain Require a new review for changed parameters with concrete evidence such as review, change and connect that evidence to the decision \'How do you prevent changing a refund amount after approval?\'.',
      'terms' => 
      array (
        0 => 'review',
        1 => 'change',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'review',
        ),
        1 => 
        array (
          0 => 'change',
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
