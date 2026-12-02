<?php

return array (
  'legacyKey' => '39-2',
  'slug' => 'booking-case-3-2',
  'title' => 'Booking · Case 3',
  'position' => 2,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Booking · Case 3, apply it to the decision \'How do you prevent overlapping doctor appointments?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Use half-open intervals and explicit timezone policy. Enforce overlap at a shared resource boundary.

The core idea
Choose exclusion constraint or stable lock model.

Treat Booking · Case 3 as a contract at the boundary raised by this question: How do you prevent overlapping doctor appointments? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Booking · Case 3 from the scenario input through the decision point to the result for \'How do you prevent overlapping doctor appointments?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Booking · Case 3 and must resolve this concrete requirement: How do you prevent overlapping doctor appointments? Acceptance evidence covers Use half-open intervals and explicit timezone policy, Enforce overlap at a shared resource boundary, Choose exclusion constraint or stable lock model, Test empty-result races and daylight-saving cases, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Booking · Case 3 decision answers \'How do you prevent overlapping doctor appointments?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Booking · Case 3 implementation answers \'How do you prevent overlapping doctor appointments?\' without proving Use half-open intervals and explicit timezone policy. The result can appear correct while Test empty-result races and daylight-saving cases remains unverified, leaving the exact failure named by the question undetected.

Correct the Booking · Case 3 design for \'How do you prevent overlapping doctor appointments?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Booking · Case 3 for \'How do you prevent overlapping doctor appointments?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Use half-open intervals and explicit timezone policy. Enforce overlap at a shared resource boundary.',
    'practical_example' => 'The team is implementing Booking · Case 3 and must resolve this concrete requirement: How do you prevent overlapping doctor appointments? Acceptance evidence covers Use half-open intervals and explicit timezone policy, Enforce overlap at a shared resource boundary, Choose exclusion constraint or stable lock model, Test empty-result races and daylight-saving cases, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'How do you prevent overlapping doctor appointments? Answer requirements: address Use half-open intervals and explicit timezone policy; Enforce overlap at a shared resource boundary; Choose exclusion constraint or stable lock model; Test empty-result races and daylight-saving cases. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Use half-open intervals and explicit timezone policy. Enforce overlap at a shared resource boundary. Choose exclusion constraint or stable lock model. Use half-open intervals and explicit timezone policy. Enforce overlap at a shared resource boundary. The main failure to prevent is: The Booking · Case 3 implementation answers \'How do you prevent overlapping doctor appointments?\' without proving Use half-open intervals and explicit timezone policy. The result can appear correct while Test empty-result races and daylight-saving cases remains unverified, leaving the exact failure named by the question undetected. Verify Use half-open intervals and explicit timezone policy with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 3.',
    'code' => NULL,
    'reference_solution' => 'Use half-open intervals and explicit timezone policy. Enforce overlap at a shared resource boundary. Choose exclusion constraint or stable lock model. Use half-open intervals and explicit timezone policy. Enforce overlap at a shared resource boundary. The main failure to prevent is: The Booking · Case 3 implementation answers \'How do you prevent overlapping doctor appointments?\' without proving Use half-open intervals and explicit timezone policy. The result can appear correct while Test empty-result races and daylight-saving cases remains unverified, leaving the exact failure named by the question undetected. Verify Use half-open intervals and explicit timezone policy with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 3.',
    'common_mistake' => 'The Booking · Case 3 implementation answers \'How do you prevent overlapping doctor appointments?\' without proving Use half-open intervals and explicit timezone policy. The result can appear correct while Test empty-result races and daylight-saving cases remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Booking · Case 3 implementation answers \'How do you prevent overlapping doctor appointments?\' without proving Use half-open intervals and explicit timezone policy. The result can appear correct while Test empty-result races and daylight-saving cases remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'booking',
      1 => 'case',
      2 => 'interval',
      3 => 'timezone',
      4 => 'overlap',
      5 => 'guard',
      6 => 'exclusion',
      7 => 'lock',
      8 => 'phantom',
      9 => 'empty',
      10 => 'dst',
    ),
    'brief' => 'Use half-open intervals and explicit timezone policy. Enforce overlap at a shared resource boundary.',
    'definition' => 'Use half-open intervals and explicit timezone policy. Enforce overlap at a shared resource boundary. Choose exclusion constraint or stable lock model.',
    'overview' => 
    array (
      'summary' => 'Use half-open intervals and explicit timezone policy. Enforce overlap at a shared resource boundary.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'How do you prevent overlapping doctor appointments?\' can violate the Booking · Case 3 guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Booking · Case 3, apply it to the decision \'How do you prevent overlapping doctor appointments?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Booking · Case 3 guarantees for \'How do you prevent overlapping doctor appointments?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'Use half-open intervals and explicit timezone policy',
        'explanation' => 'For Booking · Case 3, explain Use half-open intervals and explicit timezone policy with concrete evidence such as interval, timezone and connect that evidence to the decision \'How do you prevent overlapping doctor appointments?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'Enforce overlap at a shared resource boundary',
        'explanation' => 'For Booking · Case 3, explain Enforce overlap at a shared resource boundary with concrete evidence such as overlap, guard and connect that evidence to the decision \'How do you prevent overlapping doctor appointments?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'Choose exclusion constraint or stable lock model',
        'explanation' => 'For Booking · Case 3, explain Choose exclusion constraint or stable lock model with concrete evidence such as exclusion, lock and connect that evidence to the decision \'How do you prevent overlapping doctor appointments?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'Test empty-result races and daylight-saving cases',
        'explanation' => 'For Booking · Case 3, explain Test empty-result races and daylight-saving cases with concrete evidence such as phantom, empty, dst and connect that evidence to the decision \'How do you prevent overlapping doctor appointments?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'How do you prevent overlapping doctor appointments?\', locate the first state or assumption that can violate the Booking · Case 3 guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Choose exclusion constraint or stable lock model.',
          1 => 'Treat Booking · Case 3 as a contract at the boundary raised by this question: How do you prevent overlapping doctor appointments? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Booking · Case 3 from the scenario input through the decision point to the result for \'How do you prevent overlapping doctor appointments?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'Use half-open intervals and explicit timezone policy: For Booking · Case 3, explain Use half-open intervals and explicit timezone policy with concrete evidence such as interval, timezone and connect that evidence to the decision \'How do you prevent overlapping doctor appointments?\'.',
          1 => 'Enforce overlap at a shared resource boundary: For Booking · Case 3, explain Enforce overlap at a shared resource boundary with concrete evidence such as overlap, guard and connect that evidence to the decision \'How do you prevent overlapping doctor appointments?\'.',
          2 => 'Choose exclusion constraint or stable lock model: For Booking · Case 3, explain Choose exclusion constraint or stable lock model with concrete evidence such as exclusion, lock and connect that evidence to the decision \'How do you prevent overlapping doctor appointments?\'.',
          3 => 'Test empty-result races and daylight-saving cases: For Booking · Case 3, explain Test empty-result races and daylight-saving cases with concrete evidence such as phantom, empty, dst and connect that evidence to the decision \'How do you prevent overlapping doctor appointments?\'.',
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
          0 => 'The team is implementing Booking · Case 3 and must resolve this concrete requirement: How do you prevent overlapping doctor appointments? Acceptance evidence covers Use half-open intervals and explicit timezone policy, Enforce overlap at a shared resource boundary, Choose exclusion constraint or stable lock model, Test empty-result races and daylight-saving cases, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Booking · Case 3 decision answers \'How do you prevent overlapping doctor appointments?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'How do you prevent overlapping doctor appointments?\'.',
          1 => 'Decision: apply the Booking · Case 3 rule at the component that owns the invariant.',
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
          0 => 'The Booking · Case 3 implementation answers \'How do you prevent overlapping doctor appointments?\' without proving Use half-open intervals and explicit timezone policy. The result can appear correct while Test empty-result races and daylight-saving cases remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Booking · Case 3 design for \'How do you prevent overlapping doctor appointments?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Booking · Case 3 for \'How do you prevent overlapping doctor appointments?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify Use half-open intervals and explicit timezone policy with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 3.',
          1 => 'Verify Enforce overlap at a shared resource boundary with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 3.',
          2 => 'Verify Choose exclusion constraint or stable lock model with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 3.',
          3 => 'Verify Test empty-result races and daylight-saving cases with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 3.',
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
        'title' => 'Use half-open intervals and explicit timezone policy',
        'description' => 'For Booking · Case 3, explain Use half-open intervals and explicit timezone policy with concrete evidence such as interval, timezone and connect that evidence to the decision \'How do you prevent overlapping doctor appointments?\'.',
      ),
      1 => 
      array (
        'title' => 'Enforce overlap at a shared resource boundary',
        'description' => 'For Booking · Case 3, explain Enforce overlap at a shared resource boundary with concrete evidence such as overlap, guard and connect that evidence to the decision \'How do you prevent overlapping doctor appointments?\'.',
      ),
      2 => 
      array (
        'title' => 'Choose exclusion constraint or stable lock model',
        'description' => 'For Booking · Case 3, explain Choose exclusion constraint or stable lock model with concrete evidence such as exclusion, lock and connect that evidence to the decision \'How do you prevent overlapping doctor appointments?\'.',
      ),
      3 => 
      array (
        'title' => 'Test empty-result races and daylight-saving cases',
        'description' => 'For Booking · Case 3, explain Test empty-result races and daylight-saving cases with concrete evidence such as phantom, empty, dst and connect that evidence to the decision \'How do you prevent overlapping doctor appointments?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Booking · Case 3 decision',
      'scenario' => 'The team is implementing Booking · Case 3 and must resolve this concrete requirement: How do you prevent overlapping doctor appointments? Acceptance evidence covers Use half-open intervals and explicit timezone policy, Enforce overlap at a shared resource boundary, Choose exclusion constraint or stable lock model, Test empty-result races and daylight-saving cases, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'How do you prevent overlapping doctor appointments?',
      'decision' => 'Use half-open intervals and explicit timezone policy. Enforce overlap at a shared resource boundary.',
      'outcome' => 'An observable result that satisfies the Booking · Case 3 guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Booking · Case 3 design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Booking · Case 3 worked artifact',
        'purpose' => 'Inspect how the Booking · Case 3 decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Booking · Case 3 decision must protect.',
        ),
        'content' => 'Decision: Booking · Case 3
Question: How do you prevent overlapping doctor appointments?
Required guarantee: Use half-open intervals and explicit timezone policy. Enforce overlap at a shared resource boundary.
Failure to prevent: The Booking · Case 3 implementation answers \'How do you prevent overlapping doctor appointments?\' without proving Use half-open intervals and explicit timezone policy. The result can appear correct while Test empty-result races and daylight-saving cases remains unverified, leaving the exact failure named by the question undetected.
Evidence: Use half-open intervals and explicit timezone policy; Enforce overlap at a shared resource boundary; Choose exclusion constraint or stable lock model; Test empty-result races and daylight-saving cases',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Booking · Case 3.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Booking · Case 3 guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Booking · Case 3 implementation answers \'How do you prevent overlapping doctor appointments?\' without proving Use half-open intervals and explicit timezone policy. The result can appear correct while Test empty-result races and daylight-saving cases remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Booking · Case 3 result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Booking · Case 3 and must resolve this concrete requirement: How do you prevent overlapping doctor appointments? Acceptance evidence covers Use half-open intervals and explicit timezone policy, Enforce overlap at a shared resource boundary, Choose exclusion constraint or stable lock model, Test empty-result races and daylight-saving cases, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Booking · Case 3 implementation answers \'How do you prevent overlapping doctor appointments?\' without proving Use half-open intervals and explicit timezone policy. The result can appear correct while Test empty-result races and daylight-saving cases remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify Use half-open intervals and explicit timezone policy with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 3.',
        1 => 'Verify Enforce overlap at a shared resource boundary with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 3.',
        2 => 'Verify Choose exclusion constraint or stable lock model with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 3.',
        3 => 'Verify Test empty-result races and daylight-saving cases with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 3.',
      ),
      'verification' => 
      array (
        0 => 'Verify Use half-open intervals and explicit timezone policy with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 3.',
        1 => 'Verify Enforce overlap at a shared resource boundary with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 3.',
        2 => 'Verify Choose exclusion constraint or stable lock model with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 3.',
        3 => 'Verify Test empty-result races and daylight-saving cases with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 3.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Booking · Case 3 provide when answering \'How do you prevent overlapping doctor appointments?\'?',
        'answer' => 'Use half-open intervals and explicit timezone policy. Enforce overlap at a shared resource boundary. Choose exclusion constraint or stable lock model.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Booking · Case 3 decisions and evidence must be traced for \'How do you prevent overlapping doctor appointments?\'?',
        'answer' => 'Use half-open intervals and explicit timezone policy: For Booking · Case 3, explain Use half-open intervals and explicit timezone policy with concrete evidence such as interval, timezone and connect that evidence to the decision \'How do you prevent overlapping doctor appointments?\'. Enforce overlap at a shared resource boundary: For Booking · Case 3, explain Enforce overlap at a shared resource boundary with concrete evidence such as overlap, guard and connect that evidence to the decision \'How do you prevent overlapping doctor appointments?\'. Choose exclusion constraint or stable lock model: For Booking · Case 3, explain Choose exclusion constraint or stable lock model with concrete evidence such as exclusion, lock and connect that evidence to the decision \'How do you prevent overlapping doctor appointments?\'. Test empty-result races and daylight-saving cases: For Booking · Case 3, explain Test empty-result races and daylight-saving cases with concrete evidence such as phantom, empty, dst and connect that evidence to the decision \'How do you prevent overlapping doctor appointments?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Booking · Case 3 to resolve \'How do you prevent overlapping doctor appointments?\'?',
        'answer' => 'The team is implementing Booking · Case 3 and must resolve this concrete requirement: How do you prevent overlapping doctor appointments? Acceptance evidence covers Use half-open intervals and explicit timezone policy, Enforce overlap at a shared resource boundary, Choose exclusion constraint or stable lock model, Test empty-result races and daylight-saving cases, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Booking · Case 3 while answering \'How do you prevent overlapping doctor appointments?\', and which evidence confirms recovery?',
        'answer' => 'The Booking · Case 3 implementation answers \'How do you prevent overlapping doctor appointments?\' without proving Use half-open intervals and explicit timezone policy. The result can appear correct while Test empty-result races and daylight-saving cases remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Booking · Case 3',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Booking · Case 3 guarantee with the simplest alternative that could answer \'How do you prevent overlapping doctor appointments?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Booking · Case 3, trade off Use half-open intervals and explicit timezone policy against implementation complexity and the cost of proving its evidence in production for \'How do you prevent overlapping doctor appointments?\'.',
          1 => 'For Booking · Case 3, trade off Enforce overlap at a shared resource boundary against implementation complexity and the cost of proving its evidence in production for \'How do you prevent overlapping doctor appointments?\'.',
          2 => 'For Booking · Case 3, trade off Choose exclusion constraint or stable lock model against implementation complexity and the cost of proving its evidence in production for \'How do you prevent overlapping doctor appointments?\'.',
          3 => 'For Booking · Case 3, trade off Test empty-result races and daylight-saving cases against implementation complexity and the cost of proving its evidence in production for \'How do you prevent overlapping doctor appointments?\'.',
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
        'term' => 'Use half-open intervals and explicit timezone policy',
        'definition' => 'For Booking · Case 3, explain Use half-open intervals and explicit timezone policy with concrete evidence such as interval, timezone and connect that evidence to the decision \'How do you prevent overlapping doctor appointments?\'. Evidence vocabulary: interval, timezone.',
      ),
      1 => 
      array (
        'term' => 'Enforce overlap at a shared resource boundary',
        'definition' => 'For Booking · Case 3, explain Enforce overlap at a shared resource boundary with concrete evidence such as overlap, guard and connect that evidence to the decision \'How do you prevent overlapping doctor appointments?\'. Evidence vocabulary: overlap, guard.',
      ),
      2 => 
      array (
        'term' => 'Choose exclusion constraint or stable lock model',
        'definition' => 'For Booking · Case 3, explain Choose exclusion constraint or stable lock model with concrete evidence such as exclusion, lock and connect that evidence to the decision \'How do you prevent overlapping doctor appointments?\'. Evidence vocabulary: exclusion, lock.',
      ),
      3 => 
      array (
        'term' => 'Test empty-result races and daylight-saving cases',
        'definition' => 'For Booking · Case 3, explain Test empty-result races and daylight-saving cases with concrete evidence such as phantom, empty, dst and connect that evidence to the decision \'How do you prevent overlapping doctor appointments?\'. Evidence vocabulary: phantom, empty, dst.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Booking · Case 3 provide when answering \'How do you prevent overlapping doctor appointments?\'?',
        'answer' => 'Use half-open intervals and explicit timezone policy. Enforce overlap at a shared resource boundary. Choose exclusion constraint or stable lock model.',
      ),
      1 => 
      array (
        'question' => 'Which Booking · Case 3 decisions and evidence must be traced for \'How do you prevent overlapping doctor appointments?\'?',
        'answer' => 'Use half-open intervals and explicit timezone policy: For Booking · Case 3, explain Use half-open intervals and explicit timezone policy with concrete evidence such as interval, timezone and connect that evidence to the decision \'How do you prevent overlapping doctor appointments?\'. Enforce overlap at a shared resource boundary: For Booking · Case 3, explain Enforce overlap at a shared resource boundary with concrete evidence such as overlap, guard and connect that evidence to the decision \'How do you prevent overlapping doctor appointments?\'. Choose exclusion constraint or stable lock model: For Booking · Case 3, explain Choose exclusion constraint or stable lock model with concrete evidence such as exclusion, lock and connect that evidence to the decision \'How do you prevent overlapping doctor appointments?\'. Test empty-result races and daylight-saving cases: For Booking · Case 3, explain Test empty-result races and daylight-saving cases with concrete evidence such as phantom, empty, dst and connect that evidence to the decision \'How do you prevent overlapping doctor appointments?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Booking · Case 3 to resolve \'How do you prevent overlapping doctor appointments?\'?',
        'answer' => 'The team is implementing Booking · Case 3 and must resolve this concrete requirement: How do you prevent overlapping doctor appointments? Acceptance evidence covers Use half-open intervals and explicit timezone policy, Enforce overlap at a shared resource boundary, Choose exclusion constraint or stable lock model, Test empty-result races and daylight-saving cases, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Booking · Case 3 while answering \'How do you prevent overlapping doctor appointments?\', and which evidence confirms recovery?',
        'answer' => 'The Booking · Case 3 implementation answers \'How do you prevent overlapping doctor appointments?\' without proving Use half-open intervals and explicit timezone policy. The result can appear correct while Test empty-result races and daylight-saving cases remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Booking · Case 3 and must resolve this concrete requirement: How do you prevent overlapping doctor appointments? Acceptance evidence covers Use half-open intervals and explicit timezone policy, Enforce overlap at a shared resource boundary, Choose exclusion constraint or stable lock model, Test empty-result races and daylight-saving cases, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Use half-open intervals and explicit timezone policy. Enforce overlap at a shared resource boundary.',
        'constraints' => 'The Booking · Case 3 implementation answers \'How do you prevent overlapping doctor appointments?\' without proving Use half-open intervals and explicit timezone policy. The result can appear correct while Test empty-result races and daylight-saving cases remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Booking · Case 3 implementation answers \'How do you prevent overlapping doctor appointments?\' without proving Use half-open intervals and explicit timezone policy. The result can appear correct while Test empty-result races and daylight-saving cases remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Booking · Case 3 guarantee no longer holds for the scenario.',
        'prevention' => 'Verify Use half-open intervals and explicit timezone policy with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 3.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify Test empty-result races and daylight-saving cases with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 3.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Booking · Case 3 when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Booking · Case 3 when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify Use half-open intervals and explicit timezone policy with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 3.',
      1 => 'Verify Enforce overlap at a shared resource boundary with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 3.',
      2 => 'Verify Choose exclusion constraint or stable lock model with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 3.',
      3 => 'Verify Test empty-result races and daylight-saving cases with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 3.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'Use half-open intervals and explicit timezone policy',
      'description' => 'For Booking · Case 3, explain Use half-open intervals and explicit timezone policy with concrete evidence such as interval, timezone and connect that evidence to the decision \'How do you prevent overlapping doctor appointments?\'.',
      'terms' => 
      array (
        0 => 'interval',
        1 => 'timezone',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'interval',
        ),
        1 => 
        array (
          0 => 'timezone',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'Enforce overlap at a shared resource boundary',
      'description' => 'For Booking · Case 3, explain Enforce overlap at a shared resource boundary with concrete evidence such as overlap, guard and connect that evidence to the decision \'How do you prevent overlapping doctor appointments?\'.',
      'terms' => 
      array (
        0 => 'overlap',
        1 => 'guard',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'overlap',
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
      'label' => 'Choose exclusion constraint or stable lock model',
      'description' => 'For Booking · Case 3, explain Choose exclusion constraint or stable lock model with concrete evidence such as exclusion, lock and connect that evidence to the decision \'How do you prevent overlapping doctor appointments?\'.',
      'terms' => 
      array (
        0 => 'exclusion',
        1 => 'lock',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'exclusion',
        ),
        1 => 
        array (
          0 => 'lock',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'Test empty-result races and daylight-saving cases',
      'description' => 'For Booking · Case 3, explain Test empty-result races and daylight-saving cases with concrete evidence such as phantom, empty, dst and connect that evidence to the decision \'How do you prevent overlapping doctor appointments?\'.',
      'terms' => 
      array (
        0 => 'phantom',
        1 => 'empty',
        2 => 'dst',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'phantom',
        ),
        1 => 
        array (
          0 => 'empty',
        ),
        2 => 
        array (
          0 => 'dst',
        ),
      ),
      'weight' => 1,
    ),
  ),
  'sourceKeys' => 
  array (
    0 => 'redis-docs',
    1 => 'postgresql-docs',
    2 => 'google-sre',
  ),
);
