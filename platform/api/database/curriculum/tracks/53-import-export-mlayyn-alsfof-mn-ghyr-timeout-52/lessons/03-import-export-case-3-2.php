<?php

return array (
  'legacyKey' => '52-2',
  'slug' => 'import-export-case-3-2',
  'title' => 'Import & Export · Case 3',
  'position' => 2,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Import & Export · Case 3, apply it to the decision \'Does cancelling an import automatically undo committed rows?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Cancellation stops future work at a boundary. Committed effects remain unless compensated.

The core idea
Define provenance and undo conflict policy.

Treat Import & Export · Case 3 as a contract at the boundary raised by this question: Does cancelling an import automatically undo committed rows? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Import & Export · Case 3 from the scenario input through the decision point to the result for \'Does cancelling an import automatically undo committed rows?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Import & Export · Case 3 and must resolve this concrete requirement: Does cancelling an import automatically undo committed rows? Acceptance evidence covers Cancellation stops future work at a boundary, Committed effects remain unless compensated, Define provenance and undo conflict policy, Report partial completion accurately, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Import & Export · Case 3 decision answers \'Does cancelling an import automatically undo committed rows?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Import & Export · Case 3 implementation answers \'Does cancelling an import automatically undo committed rows?\' without proving Cancellation stops future work at a boundary. The result can appear correct while Report partial completion accurately remains unverified, leaving the exact failure named by the question undetected.

Correct the Import & Export · Case 3 design for \'Does cancelling an import automatically undo committed rows?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Import & Export · Case 3 for \'Does cancelling an import automatically undo committed rows?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Cancellation stops future work at a boundary. Committed effects remain unless compensated.',
    'practical_example' => 'The team is implementing Import & Export · Case 3 and must resolve this concrete requirement: Does cancelling an import automatically undo committed rows? Acceptance evidence covers Cancellation stops future work at a boundary, Committed effects remain unless compensated, Define provenance and undo conflict policy, Report partial completion accurately, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'Does cancelling an import automatically undo committed rows? Answer requirements: address Cancellation stops future work at a boundary; Committed effects remain unless compensated; Define provenance and undo conflict policy; Report partial completion accurately. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Cancellation stops future work at a boundary. Committed effects remain unless compensated. Define provenance and undo conflict policy. Cancellation stops future work at a boundary. Committed effects remain unless compensated. The main failure to prevent is: The Import & Export · Case 3 implementation answers \'Does cancelling an import automatically undo committed rows?\' without proving Cancellation stops future work at a boundary. The result can appear correct while Report partial completion accurately remains unverified, leaving the exact failure named by the question undetected. Verify Cancellation stops future work at a boundary with a focused assertion, state query, log, metric, or reproducible operational check for Import & Export · Case 3.',
    'code' => NULL,
    'reference_solution' => 'Cancellation stops future work at a boundary. Committed effects remain unless compensated. Define provenance and undo conflict policy. Cancellation stops future work at a boundary. Committed effects remain unless compensated. The main failure to prevent is: The Import & Export · Case 3 implementation answers \'Does cancelling an import automatically undo committed rows?\' without proving Cancellation stops future work at a boundary. The result can appear correct while Report partial completion accurately remains unverified, leaving the exact failure named by the question undetected. Verify Cancellation stops future work at a boundary with a focused assertion, state query, log, metric, or reproducible operational check for Import & Export · Case 3.',
    'common_mistake' => 'The Import & Export · Case 3 implementation answers \'Does cancelling an import automatically undo committed rows?\' without proving Cancellation stops future work at a boundary. The result can appear correct while Report partial completion accurately remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Import & Export · Case 3 implementation answers \'Does cancelling an import automatically undo committed rows?\' without proving Cancellation stops future work at a boundary. The result can appear correct while Report partial completion accurately remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'import',
      1 => 'export',
      2 => 'case',
      3 => 'boundary',
      4 => 'stop',
      5 => 'commit',
      6 => 'compensate',
      7 => 'provenance',
      8 => 'policy',
      9 => 'partial',
      10 => 'report',
    ),
    'brief' => 'Cancellation stops future work at a boundary. Committed effects remain unless compensated.',
    'definition' => 'Cancellation stops future work at a boundary. Committed effects remain unless compensated. Define provenance and undo conflict policy.',
    'overview' => 
    array (
      'summary' => 'Cancellation stops future work at a boundary. Committed effects remain unless compensated.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'Does cancelling an import automatically undo committed rows?\' can violate the Import & Export · Case 3 guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Import & Export · Case 3, apply it to the decision \'Does cancelling an import automatically undo committed rows?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Import & Export · Case 3 guarantees for \'Does cancelling an import automatically undo committed rows?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'Cancellation stops future work at a boundary',
        'explanation' => 'For Import & Export · Case 3, explain Cancellation stops future work at a boundary with concrete evidence such as boundary, stop and connect that evidence to the decision \'Does cancelling an import automatically undo committed rows?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'Committed effects remain unless compensated',
        'explanation' => 'For Import & Export · Case 3, explain Committed effects remain unless compensated with concrete evidence such as commit, compensate and connect that evidence to the decision \'Does cancelling an import automatically undo committed rows?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'Define provenance and undo conflict policy',
        'explanation' => 'For Import & Export · Case 3, explain Define provenance and undo conflict policy with concrete evidence such as provenance, policy and connect that evidence to the decision \'Does cancelling an import automatically undo committed rows?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'Report partial completion accurately',
        'explanation' => 'For Import & Export · Case 3, explain Report partial completion accurately with concrete evidence such as partial, report and connect that evidence to the decision \'Does cancelling an import automatically undo committed rows?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'Does cancelling an import automatically undo committed rows?\', locate the first state or assumption that can violate the Import & Export · Case 3 guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Define provenance and undo conflict policy.',
          1 => 'Treat Import & Export · Case 3 as a contract at the boundary raised by this question: Does cancelling an import automatically undo committed rows? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Import & Export · Case 3 from the scenario input through the decision point to the result for \'Does cancelling an import automatically undo committed rows?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'Cancellation stops future work at a boundary: For Import & Export · Case 3, explain Cancellation stops future work at a boundary with concrete evidence such as boundary, stop and connect that evidence to the decision \'Does cancelling an import automatically undo committed rows?\'.',
          1 => 'Committed effects remain unless compensated: For Import & Export · Case 3, explain Committed effects remain unless compensated with concrete evidence such as commit, compensate and connect that evidence to the decision \'Does cancelling an import automatically undo committed rows?\'.',
          2 => 'Define provenance and undo conflict policy: For Import & Export · Case 3, explain Define provenance and undo conflict policy with concrete evidence such as provenance, policy and connect that evidence to the decision \'Does cancelling an import automatically undo committed rows?\'.',
          3 => 'Report partial completion accurately: For Import & Export · Case 3, explain Report partial completion accurately with concrete evidence such as partial, report and connect that evidence to the decision \'Does cancelling an import automatically undo committed rows?\'.',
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
          0 => 'The team is implementing Import & Export · Case 3 and must resolve this concrete requirement: Does cancelling an import automatically undo committed rows? Acceptance evidence covers Cancellation stops future work at a boundary, Committed effects remain unless compensated, Define provenance and undo conflict policy, Report partial completion accurately, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Import & Export · Case 3 decision answers \'Does cancelling an import automatically undo committed rows?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'Does cancelling an import automatically undo committed rows?\'.',
          1 => 'Decision: apply the Import & Export · Case 3 rule at the component that owns the invariant.',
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
          0 => 'The Import & Export · Case 3 implementation answers \'Does cancelling an import automatically undo committed rows?\' without proving Cancellation stops future work at a boundary. The result can appear correct while Report partial completion accurately remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Import & Export · Case 3 design for \'Does cancelling an import automatically undo committed rows?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Import & Export · Case 3 for \'Does cancelling an import automatically undo committed rows?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify Cancellation stops future work at a boundary with a focused assertion, state query, log, metric, or reproducible operational check for Import & Export · Case 3.',
          1 => 'Verify Committed effects remain unless compensated with a focused assertion, state query, log, metric, or reproducible operational check for Import & Export · Case 3.',
          2 => 'Verify Define provenance and undo conflict policy with a focused assertion, state query, log, metric, or reproducible operational check for Import & Export · Case 3.',
          3 => 'Verify Report partial completion accurately with a focused assertion, state query, log, metric, or reproducible operational check for Import & Export · Case 3.',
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
        'title' => 'Cancellation stops future work at a boundary',
        'description' => 'For Import & Export · Case 3, explain Cancellation stops future work at a boundary with concrete evidence such as boundary, stop and connect that evidence to the decision \'Does cancelling an import automatically undo committed rows?\'.',
      ),
      1 => 
      array (
        'title' => 'Committed effects remain unless compensated',
        'description' => 'For Import & Export · Case 3, explain Committed effects remain unless compensated with concrete evidence such as commit, compensate and connect that evidence to the decision \'Does cancelling an import automatically undo committed rows?\'.',
      ),
      2 => 
      array (
        'title' => 'Define provenance and undo conflict policy',
        'description' => 'For Import & Export · Case 3, explain Define provenance and undo conflict policy with concrete evidence such as provenance, policy and connect that evidence to the decision \'Does cancelling an import automatically undo committed rows?\'.',
      ),
      3 => 
      array (
        'title' => 'Report partial completion accurately',
        'description' => 'For Import & Export · Case 3, explain Report partial completion accurately with concrete evidence such as partial, report and connect that evidence to the decision \'Does cancelling an import automatically undo committed rows?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Import & Export · Case 3 decision',
      'scenario' => 'The team is implementing Import & Export · Case 3 and must resolve this concrete requirement: Does cancelling an import automatically undo committed rows? Acceptance evidence covers Cancellation stops future work at a boundary, Committed effects remain unless compensated, Define provenance and undo conflict policy, Report partial completion accurately, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'Does cancelling an import automatically undo committed rows?',
      'decision' => 'Cancellation stops future work at a boundary. Committed effects remain unless compensated.',
      'outcome' => 'An observable result that satisfies the Import & Export · Case 3 guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Import & Export · Case 3 design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Import & Export · Case 3 worked artifact',
        'purpose' => 'Inspect how the Import & Export · Case 3 decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Import & Export · Case 3 decision must protect.',
        ),
        'content' => 'Decision: Import & Export · Case 3
Question: Does cancelling an import automatically undo committed rows?
Required guarantee: Cancellation stops future work at a boundary. Committed effects remain unless compensated.
Failure to prevent: The Import & Export · Case 3 implementation answers \'Does cancelling an import automatically undo committed rows?\' without proving Cancellation stops future work at a boundary. The result can appear correct while Report partial completion accurately remains unverified, leaving the exact failure named by the question undetected.
Evidence: Cancellation stops future work at a boundary; Committed effects remain unless compensated; Define provenance and undo conflict policy; Report partial completion accurately',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Import & Export · Case 3.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Import & Export · Case 3 guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Import & Export · Case 3 implementation answers \'Does cancelling an import automatically undo committed rows?\' without proving Cancellation stops future work at a boundary. The result can appear correct while Report partial completion accurately remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Import & Export · Case 3 result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Import & Export · Case 3 and must resolve this concrete requirement: Does cancelling an import automatically undo committed rows? Acceptance evidence covers Cancellation stops future work at a boundary, Committed effects remain unless compensated, Define provenance and undo conflict policy, Report partial completion accurately, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Import & Export · Case 3 implementation answers \'Does cancelling an import automatically undo committed rows?\' without proving Cancellation stops future work at a boundary. The result can appear correct while Report partial completion accurately remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify Cancellation stops future work at a boundary with a focused assertion, state query, log, metric, or reproducible operational check for Import & Export · Case 3.',
        1 => 'Verify Committed effects remain unless compensated with a focused assertion, state query, log, metric, or reproducible operational check for Import & Export · Case 3.',
        2 => 'Verify Define provenance and undo conflict policy with a focused assertion, state query, log, metric, or reproducible operational check for Import & Export · Case 3.',
        3 => 'Verify Report partial completion accurately with a focused assertion, state query, log, metric, or reproducible operational check for Import & Export · Case 3.',
      ),
      'verification' => 
      array (
        0 => 'Verify Cancellation stops future work at a boundary with a focused assertion, state query, log, metric, or reproducible operational check for Import & Export · Case 3.',
        1 => 'Verify Committed effects remain unless compensated with a focused assertion, state query, log, metric, or reproducible operational check for Import & Export · Case 3.',
        2 => 'Verify Define provenance and undo conflict policy with a focused assertion, state query, log, metric, or reproducible operational check for Import & Export · Case 3.',
        3 => 'Verify Report partial completion accurately with a focused assertion, state query, log, metric, or reproducible operational check for Import & Export · Case 3.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Import & Export · Case 3 provide when answering \'Does cancelling an import automatically undo committed rows?\'?',
        'answer' => 'Cancellation stops future work at a boundary. Committed effects remain unless compensated. Define provenance and undo conflict policy.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Import & Export · Case 3 decisions and evidence must be traced for \'Does cancelling an import automatically undo committed rows?\'?',
        'answer' => 'Cancellation stops future work at a boundary: For Import & Export · Case 3, explain Cancellation stops future work at a boundary with concrete evidence such as boundary, stop and connect that evidence to the decision \'Does cancelling an import automatically undo committed rows?\'. Committed effects remain unless compensated: For Import & Export · Case 3, explain Committed effects remain unless compensated with concrete evidence such as commit, compensate and connect that evidence to the decision \'Does cancelling an import automatically undo committed rows?\'. Define provenance and undo conflict policy: For Import & Export · Case 3, explain Define provenance and undo conflict policy with concrete evidence such as provenance, policy and connect that evidence to the decision \'Does cancelling an import automatically undo committed rows?\'. Report partial completion accurately: For Import & Export · Case 3, explain Report partial completion accurately with concrete evidence such as partial, report and connect that evidence to the decision \'Does cancelling an import automatically undo committed rows?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Import & Export · Case 3 to resolve \'Does cancelling an import automatically undo committed rows?\'?',
        'answer' => 'The team is implementing Import & Export · Case 3 and must resolve this concrete requirement: Does cancelling an import automatically undo committed rows? Acceptance evidence covers Cancellation stops future work at a boundary, Committed effects remain unless compensated, Define provenance and undo conflict policy, Report partial completion accurately, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Import & Export · Case 3 while answering \'Does cancelling an import automatically undo committed rows?\', and which evidence confirms recovery?',
        'answer' => 'The Import & Export · Case 3 implementation answers \'Does cancelling an import automatically undo committed rows?\' without proving Cancellation stops future work at a boundary. The result can appear correct while Report partial completion accurately remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Import & Export · Case 3',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Import & Export · Case 3 guarantee with the simplest alternative that could answer \'Does cancelling an import automatically undo committed rows?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Import & Export · Case 3, trade off Cancellation stops future work at a boundary against implementation complexity and the cost of proving its evidence in production for \'Does cancelling an import automatically undo committed rows?\'.',
          1 => 'For Import & Export · Case 3, trade off Committed effects remain unless compensated against implementation complexity and the cost of proving its evidence in production for \'Does cancelling an import automatically undo committed rows?\'.',
          2 => 'For Import & Export · Case 3, trade off Define provenance and undo conflict policy against implementation complexity and the cost of proving its evidence in production for \'Does cancelling an import automatically undo committed rows?\'.',
          3 => 'For Import & Export · Case 3, trade off Report partial completion accurately against implementation complexity and the cost of proving its evidence in production for \'Does cancelling an import automatically undo committed rows?\'.',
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
        'term' => 'Cancellation stops future work at a boundary',
        'definition' => 'For Import & Export · Case 3, explain Cancellation stops future work at a boundary with concrete evidence such as boundary, stop and connect that evidence to the decision \'Does cancelling an import automatically undo committed rows?\'. Evidence vocabulary: boundary, stop.',
      ),
      1 => 
      array (
        'term' => 'Committed effects remain unless compensated',
        'definition' => 'For Import & Export · Case 3, explain Committed effects remain unless compensated with concrete evidence such as commit, compensate and connect that evidence to the decision \'Does cancelling an import automatically undo committed rows?\'. Evidence vocabulary: commit, compensate.',
      ),
      2 => 
      array (
        'term' => 'Define provenance and undo conflict policy',
        'definition' => 'For Import & Export · Case 3, explain Define provenance and undo conflict policy with concrete evidence such as provenance, policy and connect that evidence to the decision \'Does cancelling an import automatically undo committed rows?\'. Evidence vocabulary: provenance, policy.',
      ),
      3 => 
      array (
        'term' => 'Report partial completion accurately',
        'definition' => 'For Import & Export · Case 3, explain Report partial completion accurately with concrete evidence such as partial, report and connect that evidence to the decision \'Does cancelling an import automatically undo committed rows?\'. Evidence vocabulary: partial, report.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Import & Export · Case 3 provide when answering \'Does cancelling an import automatically undo committed rows?\'?',
        'answer' => 'Cancellation stops future work at a boundary. Committed effects remain unless compensated. Define provenance and undo conflict policy.',
      ),
      1 => 
      array (
        'question' => 'Which Import & Export · Case 3 decisions and evidence must be traced for \'Does cancelling an import automatically undo committed rows?\'?',
        'answer' => 'Cancellation stops future work at a boundary: For Import & Export · Case 3, explain Cancellation stops future work at a boundary with concrete evidence such as boundary, stop and connect that evidence to the decision \'Does cancelling an import automatically undo committed rows?\'. Committed effects remain unless compensated: For Import & Export · Case 3, explain Committed effects remain unless compensated with concrete evidence such as commit, compensate and connect that evidence to the decision \'Does cancelling an import automatically undo committed rows?\'. Define provenance and undo conflict policy: For Import & Export · Case 3, explain Define provenance and undo conflict policy with concrete evidence such as provenance, policy and connect that evidence to the decision \'Does cancelling an import automatically undo committed rows?\'. Report partial completion accurately: For Import & Export · Case 3, explain Report partial completion accurately with concrete evidence such as partial, report and connect that evidence to the decision \'Does cancelling an import automatically undo committed rows?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Import & Export · Case 3 to resolve \'Does cancelling an import automatically undo committed rows?\'?',
        'answer' => 'The team is implementing Import & Export · Case 3 and must resolve this concrete requirement: Does cancelling an import automatically undo committed rows? Acceptance evidence covers Cancellation stops future work at a boundary, Committed effects remain unless compensated, Define provenance and undo conflict policy, Report partial completion accurately, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Import & Export · Case 3 while answering \'Does cancelling an import automatically undo committed rows?\', and which evidence confirms recovery?',
        'answer' => 'The Import & Export · Case 3 implementation answers \'Does cancelling an import automatically undo committed rows?\' without proving Cancellation stops future work at a boundary. The result can appear correct while Report partial completion accurately remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Import & Export · Case 3 and must resolve this concrete requirement: Does cancelling an import automatically undo committed rows? Acceptance evidence covers Cancellation stops future work at a boundary, Committed effects remain unless compensated, Define provenance and undo conflict policy, Report partial completion accurately, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Cancellation stops future work at a boundary. Committed effects remain unless compensated.',
        'constraints' => 'The Import & Export · Case 3 implementation answers \'Does cancelling an import automatically undo committed rows?\' without proving Cancellation stops future work at a boundary. The result can appear correct while Report partial completion accurately remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Import & Export · Case 3 implementation answers \'Does cancelling an import automatically undo committed rows?\' without proving Cancellation stops future work at a boundary. The result can appear correct while Report partial completion accurately remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Import & Export · Case 3 guarantee no longer holds for the scenario.',
        'prevention' => 'Verify Cancellation stops future work at a boundary with a focused assertion, state query, log, metric, or reproducible operational check for Import & Export · Case 3.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify Report partial completion accurately with a focused assertion, state query, log, metric, or reproducible operational check for Import & Export · Case 3.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Import & Export · Case 3 when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Import & Export · Case 3 when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify Cancellation stops future work at a boundary with a focused assertion, state query, log, metric, or reproducible operational check for Import & Export · Case 3.',
      1 => 'Verify Committed effects remain unless compensated with a focused assertion, state query, log, metric, or reproducible operational check for Import & Export · Case 3.',
      2 => 'Verify Define provenance and undo conflict policy with a focused assertion, state query, log, metric, or reproducible operational check for Import & Export · Case 3.',
      3 => 'Verify Report partial completion accurately with a focused assertion, state query, log, metric, or reproducible operational check for Import & Export · Case 3.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'Cancellation stops future work at a boundary',
      'description' => 'For Import & Export · Case 3, explain Cancellation stops future work at a boundary with concrete evidence such as boundary, stop and connect that evidence to the decision \'Does cancelling an import automatically undo committed rows?\'.',
      'terms' => 
      array (
        0 => 'boundary',
        1 => 'stop',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'boundary',
        ),
        1 => 
        array (
          0 => 'stop',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'Committed effects remain unless compensated',
      'description' => 'For Import & Export · Case 3, explain Committed effects remain unless compensated with concrete evidence such as commit, compensate and connect that evidence to the decision \'Does cancelling an import automatically undo committed rows?\'.',
      'terms' => 
      array (
        0 => 'commit',
        1 => 'compensate',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'commit',
        ),
        1 => 
        array (
          0 => 'compensate',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'Define provenance and undo conflict policy',
      'description' => 'For Import & Export · Case 3, explain Define provenance and undo conflict policy with concrete evidence such as provenance, policy and connect that evidence to the decision \'Does cancelling an import automatically undo committed rows?\'.',
      'terms' => 
      array (
        0 => 'provenance',
        1 => 'policy',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'provenance',
        ),
        1 => 
        array (
          0 => 'policy',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'Report partial completion accurately',
      'description' => 'For Import & Export · Case 3, explain Report partial completion accurately with concrete evidence such as partial, report and connect that evidence to the decision \'Does cancelling an import automatically undo committed rows?\'.',
      'terms' => 
      array (
        0 => 'partial',
        1 => 'report',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'partial',
        ),
        1 => 
        array (
          0 => 'report',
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
