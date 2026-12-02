<?php

return array (
  'legacyKey' => '53-1',
  'slug' => 'approval-workflows-case-2-1',
  'title' => 'Approval Workflows · Case 2',
  'position' => 1,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Approval Workflows · Case 2, apply it to the decision \'How do you stop two approvals from executing the same action twice?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Separate decisions from execution intent. Guard quorum and allowed transitions.

The core idea
Enforce unique semantic execution identity.

Treat Approval Workflows · Case 2 as a contract at the boundary raised by this question: How do you stop two approvals from executing the same action twice? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Approval Workflows · Case 2 from the scenario input through the decision point to the result for \'How do you stop two approvals from executing the same action twice?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Approval Workflows · Case 2 and must resolve this concrete requirement: How do you stop two approvals from executing the same action twice? Acceptance evidence covers Separate decisions from execution intent, Guard quorum and allowed transitions, Enforce unique semantic execution identity, Commit local effect and outbox atomically, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Approval Workflows · Case 2 decision answers \'How do you stop two approvals from executing the same action twice?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Approval Workflows · Case 2 implementation answers \'How do you stop two approvals from executing the same action twice?\' without proving Separate decisions from execution intent. The result can appear correct while Commit local effect and outbox atomically remains unverified, leaving the exact failure named by the question undetected.

Correct the Approval Workflows · Case 2 design for \'How do you stop two approvals from executing the same action twice?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Approval Workflows · Case 2 for \'How do you stop two approvals from executing the same action twice?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Separate decisions from execution intent. Guard quorum and allowed transitions.',
    'practical_example' => 'The team is implementing Approval Workflows · Case 2 and must resolve this concrete requirement: How do you stop two approvals from executing the same action twice? Acceptance evidence covers Separate decisions from execution intent, Guard quorum and allowed transitions, Enforce unique semantic execution identity, Commit local effect and outbox atomically, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'How do you stop two approvals from executing the same action twice? Answer requirements: address Separate decisions from execution intent; Guard quorum and allowed transitions; Enforce unique semantic execution identity; Commit local effect and outbox atomically. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Separate decisions from execution intent. Guard quorum and allowed transitions. Enforce unique semantic execution identity. Separate decisions from execution intent. Guard quorum and allowed transitions. The main failure to prevent is: The Approval Workflows · Case 2 implementation answers \'How do you stop two approvals from executing the same action twice?\' without proving Separate decisions from execution intent. The result can appear correct while Commit local effect and outbox atomically remains unverified, leaving the exact failure named by the question undetected. Verify Separate decisions from execution intent with a focused assertion, state query, log, metric, or reproducible operational check for Approval Workflows · Case 2.',
    'code' => NULL,
    'reference_solution' => 'Separate decisions from execution intent. Guard quorum and allowed transitions. Enforce unique semantic execution identity. Separate decisions from execution intent. Guard quorum and allowed transitions. The main failure to prevent is: The Approval Workflows · Case 2 implementation answers \'How do you stop two approvals from executing the same action twice?\' without proving Separate decisions from execution intent. The result can appear correct while Commit local effect and outbox atomically remains unverified, leaving the exact failure named by the question undetected. Verify Separate decisions from execution intent with a focused assertion, state query, log, metric, or reproducible operational check for Approval Workflows · Case 2.',
    'common_mistake' => 'The Approval Workflows · Case 2 implementation answers \'How do you stop two approvals from executing the same action twice?\' without proving Separate decisions from execution intent. The result can appear correct while Commit local effect and outbox atomically remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Approval Workflows · Case 2 implementation answers \'How do you stop two approvals from executing the same action twice?\' without proving Separate decisions from execution intent. The result can appear correct while Commit local effect and outbox atomically remains unverified, leaving the exact failure named by the question undetected.',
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
      3 => 'decision',
      4 => 'execution',
      5 => 'quorum',
      6 => 'guard',
      7 => 'unique',
      8 => 'identity',
      9 => 'atomic',
      10 => 'outbox',
    ),
    'brief' => 'Separate decisions from execution intent. Guard quorum and allowed transitions.',
    'definition' => 'Separate decisions from execution intent. Guard quorum and allowed transitions. Enforce unique semantic execution identity.',
    'overview' => 
    array (
      'summary' => 'Separate decisions from execution intent. Guard quorum and allowed transitions.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'How do you stop two approvals from executing the same action twice?\' can violate the Approval Workflows · Case 2 guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Approval Workflows · Case 2, apply it to the decision \'How do you stop two approvals from executing the same action twice?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Approval Workflows · Case 2 guarantees for \'How do you stop two approvals from executing the same action twice?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'Separate decisions from execution intent',
        'explanation' => 'For Approval Workflows · Case 2, explain Separate decisions from execution intent with concrete evidence such as decision, execution and connect that evidence to the decision \'How do you stop two approvals from executing the same action twice?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'Guard quorum and allowed transitions',
        'explanation' => 'For Approval Workflows · Case 2, explain Guard quorum and allowed transitions with concrete evidence such as quorum, guard and connect that evidence to the decision \'How do you stop two approvals from executing the same action twice?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'Enforce unique semantic execution identity',
        'explanation' => 'For Approval Workflows · Case 2, explain Enforce unique semantic execution identity with concrete evidence such as unique, identity and connect that evidence to the decision \'How do you stop two approvals from executing the same action twice?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'Commit local effect and outbox atomically',
        'explanation' => 'For Approval Workflows · Case 2, explain Commit local effect and outbox atomically with concrete evidence such as atomic, outbox and connect that evidence to the decision \'How do you stop two approvals from executing the same action twice?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'How do you stop two approvals from executing the same action twice?\', locate the first state or assumption that can violate the Approval Workflows · Case 2 guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Enforce unique semantic execution identity.',
          1 => 'Treat Approval Workflows · Case 2 as a contract at the boundary raised by this question: How do you stop two approvals from executing the same action twice? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Approval Workflows · Case 2 from the scenario input through the decision point to the result for \'How do you stop two approvals from executing the same action twice?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'Separate decisions from execution intent: For Approval Workflows · Case 2, explain Separate decisions from execution intent with concrete evidence such as decision, execution and connect that evidence to the decision \'How do you stop two approvals from executing the same action twice?\'.',
          1 => 'Guard quorum and allowed transitions: For Approval Workflows · Case 2, explain Guard quorum and allowed transitions with concrete evidence such as quorum, guard and connect that evidence to the decision \'How do you stop two approvals from executing the same action twice?\'.',
          2 => 'Enforce unique semantic execution identity: For Approval Workflows · Case 2, explain Enforce unique semantic execution identity with concrete evidence such as unique, identity and connect that evidence to the decision \'How do you stop two approvals from executing the same action twice?\'.',
          3 => 'Commit local effect and outbox atomically: For Approval Workflows · Case 2, explain Commit local effect and outbox atomically with concrete evidence such as atomic, outbox and connect that evidence to the decision \'How do you stop two approvals from executing the same action twice?\'.',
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
          0 => 'The team is implementing Approval Workflows · Case 2 and must resolve this concrete requirement: How do you stop two approvals from executing the same action twice? Acceptance evidence covers Separate decisions from execution intent, Guard quorum and allowed transitions, Enforce unique semantic execution identity, Commit local effect and outbox atomically, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Approval Workflows · Case 2 decision answers \'How do you stop two approvals from executing the same action twice?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'How do you stop two approvals from executing the same action twice?\'.',
          1 => 'Decision: apply the Approval Workflows · Case 2 rule at the component that owns the invariant.',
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
          0 => 'The Approval Workflows · Case 2 implementation answers \'How do you stop two approvals from executing the same action twice?\' without proving Separate decisions from execution intent. The result can appear correct while Commit local effect and outbox atomically remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Approval Workflows · Case 2 design for \'How do you stop two approvals from executing the same action twice?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Approval Workflows · Case 2 for \'How do you stop two approvals from executing the same action twice?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify Separate decisions from execution intent with a focused assertion, state query, log, metric, or reproducible operational check for Approval Workflows · Case 2.',
          1 => 'Verify Guard quorum and allowed transitions with a focused assertion, state query, log, metric, or reproducible operational check for Approval Workflows · Case 2.',
          2 => 'Verify Enforce unique semantic execution identity with a focused assertion, state query, log, metric, or reproducible operational check for Approval Workflows · Case 2.',
          3 => 'Verify Commit local effect and outbox atomically with a focused assertion, state query, log, metric, or reproducible operational check for Approval Workflows · Case 2.',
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
        'title' => 'Separate decisions from execution intent',
        'description' => 'For Approval Workflows · Case 2, explain Separate decisions from execution intent with concrete evidence such as decision, execution and connect that evidence to the decision \'How do you stop two approvals from executing the same action twice?\'.',
      ),
      1 => 
      array (
        'title' => 'Guard quorum and allowed transitions',
        'description' => 'For Approval Workflows · Case 2, explain Guard quorum and allowed transitions with concrete evidence such as quorum, guard and connect that evidence to the decision \'How do you stop two approvals from executing the same action twice?\'.',
      ),
      2 => 
      array (
        'title' => 'Enforce unique semantic execution identity',
        'description' => 'For Approval Workflows · Case 2, explain Enforce unique semantic execution identity with concrete evidence such as unique, identity and connect that evidence to the decision \'How do you stop two approvals from executing the same action twice?\'.',
      ),
      3 => 
      array (
        'title' => 'Commit local effect and outbox atomically',
        'description' => 'For Approval Workflows · Case 2, explain Commit local effect and outbox atomically with concrete evidence such as atomic, outbox and connect that evidence to the decision \'How do you stop two approvals from executing the same action twice?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Approval Workflows · Case 2 decision',
      'scenario' => 'The team is implementing Approval Workflows · Case 2 and must resolve this concrete requirement: How do you stop two approvals from executing the same action twice? Acceptance evidence covers Separate decisions from execution intent, Guard quorum and allowed transitions, Enforce unique semantic execution identity, Commit local effect and outbox atomically, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'How do you stop two approvals from executing the same action twice?',
      'decision' => 'Separate decisions from execution intent. Guard quorum and allowed transitions.',
      'outcome' => 'An observable result that satisfies the Approval Workflows · Case 2 guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Approval Workflows · Case 2 design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Approval Workflows · Case 2 worked artifact',
        'purpose' => 'Inspect how the Approval Workflows · Case 2 decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Approval Workflows · Case 2 decision must protect.',
        ),
        'content' => 'Decision: Approval Workflows · Case 2
Question: How do you stop two approvals from executing the same action twice?
Required guarantee: Separate decisions from execution intent. Guard quorum and allowed transitions.
Failure to prevent: The Approval Workflows · Case 2 implementation answers \'How do you stop two approvals from executing the same action twice?\' without proving Separate decisions from execution intent. The result can appear correct while Commit local effect and outbox atomically remains unverified, leaving the exact failure named by the question undetected.
Evidence: Separate decisions from execution intent; Guard quorum and allowed transitions; Enforce unique semantic execution identity; Commit local effect and outbox atomically',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Approval Workflows · Case 2.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Approval Workflows · Case 2 guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Approval Workflows · Case 2 implementation answers \'How do you stop two approvals from executing the same action twice?\' without proving Separate decisions from execution intent. The result can appear correct while Commit local effect and outbox atomically remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Approval Workflows · Case 2 result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Approval Workflows · Case 2 and must resolve this concrete requirement: How do you stop two approvals from executing the same action twice? Acceptance evidence covers Separate decisions from execution intent, Guard quorum and allowed transitions, Enforce unique semantic execution identity, Commit local effect and outbox atomically, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Approval Workflows · Case 2 implementation answers \'How do you stop two approvals from executing the same action twice?\' without proving Separate decisions from execution intent. The result can appear correct while Commit local effect and outbox atomically remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify Separate decisions from execution intent with a focused assertion, state query, log, metric, or reproducible operational check for Approval Workflows · Case 2.',
        1 => 'Verify Guard quorum and allowed transitions with a focused assertion, state query, log, metric, or reproducible operational check for Approval Workflows · Case 2.',
        2 => 'Verify Enforce unique semantic execution identity with a focused assertion, state query, log, metric, or reproducible operational check for Approval Workflows · Case 2.',
        3 => 'Verify Commit local effect and outbox atomically with a focused assertion, state query, log, metric, or reproducible operational check for Approval Workflows · Case 2.',
      ),
      'verification' => 
      array (
        0 => 'Verify Separate decisions from execution intent with a focused assertion, state query, log, metric, or reproducible operational check for Approval Workflows · Case 2.',
        1 => 'Verify Guard quorum and allowed transitions with a focused assertion, state query, log, metric, or reproducible operational check for Approval Workflows · Case 2.',
        2 => 'Verify Enforce unique semantic execution identity with a focused assertion, state query, log, metric, or reproducible operational check for Approval Workflows · Case 2.',
        3 => 'Verify Commit local effect and outbox atomically with a focused assertion, state query, log, metric, or reproducible operational check for Approval Workflows · Case 2.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Approval Workflows · Case 2 provide when answering \'How do you stop two approvals from executing the same action twice?\'?',
        'answer' => 'Separate decisions from execution intent. Guard quorum and allowed transitions. Enforce unique semantic execution identity.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Approval Workflows · Case 2 decisions and evidence must be traced for \'How do you stop two approvals from executing the same action twice?\'?',
        'answer' => 'Separate decisions from execution intent: For Approval Workflows · Case 2, explain Separate decisions from execution intent with concrete evidence such as decision, execution and connect that evidence to the decision \'How do you stop two approvals from executing the same action twice?\'. Guard quorum and allowed transitions: For Approval Workflows · Case 2, explain Guard quorum and allowed transitions with concrete evidence such as quorum, guard and connect that evidence to the decision \'How do you stop two approvals from executing the same action twice?\'. Enforce unique semantic execution identity: For Approval Workflows · Case 2, explain Enforce unique semantic execution identity with concrete evidence such as unique, identity and connect that evidence to the decision \'How do you stop two approvals from executing the same action twice?\'. Commit local effect and outbox atomically: For Approval Workflows · Case 2, explain Commit local effect and outbox atomically with concrete evidence such as atomic, outbox and connect that evidence to the decision \'How do you stop two approvals from executing the same action twice?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Approval Workflows · Case 2 to resolve \'How do you stop two approvals from executing the same action twice?\'?',
        'answer' => 'The team is implementing Approval Workflows · Case 2 and must resolve this concrete requirement: How do you stop two approvals from executing the same action twice? Acceptance evidence covers Separate decisions from execution intent, Guard quorum and allowed transitions, Enforce unique semantic execution identity, Commit local effect and outbox atomically, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Approval Workflows · Case 2 while answering \'How do you stop two approvals from executing the same action twice?\', and which evidence confirms recovery?',
        'answer' => 'The Approval Workflows · Case 2 implementation answers \'How do you stop two approvals from executing the same action twice?\' without proving Separate decisions from execution intent. The result can appear correct while Commit local effect and outbox atomically remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Approval Workflows · Case 2',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Approval Workflows · Case 2 guarantee with the simplest alternative that could answer \'How do you stop two approvals from executing the same action twice?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Approval Workflows · Case 2, trade off Separate decisions from execution intent against implementation complexity and the cost of proving its evidence in production for \'How do you stop two approvals from executing the same action twice?\'.',
          1 => 'For Approval Workflows · Case 2, trade off Guard quorum and allowed transitions against implementation complexity and the cost of proving its evidence in production for \'How do you stop two approvals from executing the same action twice?\'.',
          2 => 'For Approval Workflows · Case 2, trade off Enforce unique semantic execution identity against implementation complexity and the cost of proving its evidence in production for \'How do you stop two approvals from executing the same action twice?\'.',
          3 => 'For Approval Workflows · Case 2, trade off Commit local effect and outbox atomically against implementation complexity and the cost of proving its evidence in production for \'How do you stop two approvals from executing the same action twice?\'.',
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
        'term' => 'Separate decisions from execution intent',
        'definition' => 'For Approval Workflows · Case 2, explain Separate decisions from execution intent with concrete evidence such as decision, execution and connect that evidence to the decision \'How do you stop two approvals from executing the same action twice?\'. Evidence vocabulary: decision, execution.',
      ),
      1 => 
      array (
        'term' => 'Guard quorum and allowed transitions',
        'definition' => 'For Approval Workflows · Case 2, explain Guard quorum and allowed transitions with concrete evidence such as quorum, guard and connect that evidence to the decision \'How do you stop two approvals from executing the same action twice?\'. Evidence vocabulary: quorum, guard.',
      ),
      2 => 
      array (
        'term' => 'Enforce unique semantic execution identity',
        'definition' => 'For Approval Workflows · Case 2, explain Enforce unique semantic execution identity with concrete evidence such as unique, identity and connect that evidence to the decision \'How do you stop two approvals from executing the same action twice?\'. Evidence vocabulary: unique, identity.',
      ),
      3 => 
      array (
        'term' => 'Commit local effect and outbox atomically',
        'definition' => 'For Approval Workflows · Case 2, explain Commit local effect and outbox atomically with concrete evidence such as atomic, outbox and connect that evidence to the decision \'How do you stop two approvals from executing the same action twice?\'. Evidence vocabulary: atomic, outbox.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Approval Workflows · Case 2 provide when answering \'How do you stop two approvals from executing the same action twice?\'?',
        'answer' => 'Separate decisions from execution intent. Guard quorum and allowed transitions. Enforce unique semantic execution identity.',
      ),
      1 => 
      array (
        'question' => 'Which Approval Workflows · Case 2 decisions and evidence must be traced for \'How do you stop two approvals from executing the same action twice?\'?',
        'answer' => 'Separate decisions from execution intent: For Approval Workflows · Case 2, explain Separate decisions from execution intent with concrete evidence such as decision, execution and connect that evidence to the decision \'How do you stop two approvals from executing the same action twice?\'. Guard quorum and allowed transitions: For Approval Workflows · Case 2, explain Guard quorum and allowed transitions with concrete evidence such as quorum, guard and connect that evidence to the decision \'How do you stop two approvals from executing the same action twice?\'. Enforce unique semantic execution identity: For Approval Workflows · Case 2, explain Enforce unique semantic execution identity with concrete evidence such as unique, identity and connect that evidence to the decision \'How do you stop two approvals from executing the same action twice?\'. Commit local effect and outbox atomically: For Approval Workflows · Case 2, explain Commit local effect and outbox atomically with concrete evidence such as atomic, outbox and connect that evidence to the decision \'How do you stop two approvals from executing the same action twice?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Approval Workflows · Case 2 to resolve \'How do you stop two approvals from executing the same action twice?\'?',
        'answer' => 'The team is implementing Approval Workflows · Case 2 and must resolve this concrete requirement: How do you stop two approvals from executing the same action twice? Acceptance evidence covers Separate decisions from execution intent, Guard quorum and allowed transitions, Enforce unique semantic execution identity, Commit local effect and outbox atomically, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Approval Workflows · Case 2 while answering \'How do you stop two approvals from executing the same action twice?\', and which evidence confirms recovery?',
        'answer' => 'The Approval Workflows · Case 2 implementation answers \'How do you stop two approvals from executing the same action twice?\' without proving Separate decisions from execution intent. The result can appear correct while Commit local effect and outbox atomically remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Approval Workflows · Case 2 and must resolve this concrete requirement: How do you stop two approvals from executing the same action twice? Acceptance evidence covers Separate decisions from execution intent, Guard quorum and allowed transitions, Enforce unique semantic execution identity, Commit local effect and outbox atomically, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Separate decisions from execution intent. Guard quorum and allowed transitions.',
        'constraints' => 'The Approval Workflows · Case 2 implementation answers \'How do you stop two approvals from executing the same action twice?\' without proving Separate decisions from execution intent. The result can appear correct while Commit local effect and outbox atomically remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Approval Workflows · Case 2 implementation answers \'How do you stop two approvals from executing the same action twice?\' without proving Separate decisions from execution intent. The result can appear correct while Commit local effect and outbox atomically remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Approval Workflows · Case 2 guarantee no longer holds for the scenario.',
        'prevention' => 'Verify Separate decisions from execution intent with a focused assertion, state query, log, metric, or reproducible operational check for Approval Workflows · Case 2.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify Commit local effect and outbox atomically with a focused assertion, state query, log, metric, or reproducible operational check for Approval Workflows · Case 2.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Approval Workflows · Case 2 when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Approval Workflows · Case 2 when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify Separate decisions from execution intent with a focused assertion, state query, log, metric, or reproducible operational check for Approval Workflows · Case 2.',
      1 => 'Verify Guard quorum and allowed transitions with a focused assertion, state query, log, metric, or reproducible operational check for Approval Workflows · Case 2.',
      2 => 'Verify Enforce unique semantic execution identity with a focused assertion, state query, log, metric, or reproducible operational check for Approval Workflows · Case 2.',
      3 => 'Verify Commit local effect and outbox atomically with a focused assertion, state query, log, metric, or reproducible operational check for Approval Workflows · Case 2.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'Separate decisions from execution intent',
      'description' => 'For Approval Workflows · Case 2, explain Separate decisions from execution intent with concrete evidence such as decision, execution and connect that evidence to the decision \'How do you stop two approvals from executing the same action twice?\'.',
      'terms' => 
      array (
        0 => 'decision',
        1 => 'execution',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'decision',
        ),
        1 => 
        array (
          0 => 'execution',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'Guard quorum and allowed transitions',
      'description' => 'For Approval Workflows · Case 2, explain Guard quorum and allowed transitions with concrete evidence such as quorum, guard and connect that evidence to the decision \'How do you stop two approvals from executing the same action twice?\'.',
      'terms' => 
      array (
        0 => 'quorum',
        1 => 'guard',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'quorum',
        ),
        1 => 
        array (
          0 => 'guard',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'Enforce unique semantic execution identity',
      'description' => 'For Approval Workflows · Case 2, explain Enforce unique semantic execution identity with concrete evidence such as unique, identity and connect that evidence to the decision \'How do you stop two approvals from executing the same action twice?\'.',
      'terms' => 
      array (
        0 => 'unique',
        1 => 'identity',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'unique',
        ),
        1 => 
        array (
          0 => 'identity',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'Commit local effect and outbox atomically',
      'description' => 'For Approval Workflows · Case 2, explain Commit local effect and outbox atomically with concrete evidence such as atomic, outbox and connect that evidence to the decision \'How do you stop two approvals from executing the same action twice?\'.',
      'terms' => 
      array (
        0 => 'atomic',
        1 => 'outbox',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'atomic',
        ),
        1 => 
        array (
          0 => 'outbox',
        ),
      ),
      'weight' => 1,
    ),
  ),
  'sourceKeys' => 
  array (
    0 => 'google-sre',
    1 => 'git-book',
    2 => 'github-actions',
  ),
);
