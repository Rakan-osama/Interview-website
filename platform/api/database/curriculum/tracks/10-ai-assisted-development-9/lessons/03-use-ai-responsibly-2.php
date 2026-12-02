<?php

return array (
  'legacyKey' => '9-2',
  'slug' => 'use-ai-responsibly-2',
  'title' => 'Use AI responsibly',
  'position' => 2,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Use AI responsibly, apply it to the decision \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Reproduce and measure the query issue first. Prefer the smallest evidence-based change; verify package provenance, maintenance, license and necessity.

The core idea
Review the diff, run targeted regression and performance tests, avoid sending private data, and keep a rollback plan with human ownership.

Treat Use AI responsibly as a contract at the boundary raised by this question: An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Use AI responsibly from the scenario input through the decision point to the result for \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Use AI responsibly and must resolve this concrete requirement: An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process? Acceptance evidence covers measure first, small change, dependency review, verification/rollback, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Use AI responsibly decision answers \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Use AI responsibly implementation answers \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\' without proving measure first. The result can appear correct while verification/rollback remains unverified, leaving the exact failure named by the question undetected.

Correct the Use AI responsibly design for \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Use AI responsibly for \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Reproduce and measure the query issue first. Prefer the smallest evidence-based change; verify package provenance, maintenance, license and necessity.',
    'practical_example' => 'The team is implementing Use AI responsibly and must resolve this concrete requirement: An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process? Acceptance evidence covers measure first, small change, dependency review, verification/rollback, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process? Answer requirements: address measure first; small change; dependency review; verification/rollback. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Reproduce and measure the query issue first. Prefer the smallest evidence-based change; verify package provenance, maintenance, license and necessity. Review the diff, run targeted regression and performance tests, avoid sending private data, and keep a rollback plan with human ownership. Reproduce and measure the query issue first. Prefer the smallest evidence-based change; verify package provenance, maintenance, license and necessity. The main failure to prevent is: The Use AI responsibly implementation answers \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\' without proving measure first. The result can appear correct while verification/rollback remains unverified, leaving the exact failure named by the question undetected. Verify measure first with a focused assertion, state query, log, metric, or reproducible operational check for Use AI responsibly.',
    'code' => NULL,
    'reference_solution' => 'Reproduce and measure the query issue first. Prefer the smallest evidence-based change; verify package provenance, maintenance, license and necessity. Review the diff, run targeted regression and performance tests, avoid sending private data, and keep a rollback plan with human ownership. Reproduce and measure the query issue first. Prefer the smallest evidence-based change; verify package provenance, maintenance, license and necessity. The main failure to prevent is: The Use AI responsibly implementation answers \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\' without proving measure first. The result can appear correct while verification/rollback remains unverified, leaving the exact failure named by the question undetected. Verify measure first with a focused assertion, state query, log, metric, or reproducible operational check for Use AI responsibly.',
    'common_mistake' => 'The Use AI responsibly implementation answers \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\' without proving measure first. The result can appear correct while verification/rollback remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Use AI responsibly implementation answers \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\' without proving measure first. The result can appear correct while verification/rollback remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'use',
      1 => 'responsibly',
      2 => 'measure',
      3 => 'reproduce',
      4 => 'small',
      5 => 'minimal',
      6 => 'license',
      7 => 'provenance',
      8 => 'package',
      9 => 'test',
      10 => 'rollback',
    ),
    'brief' => 'Reproduce and measure the query issue first. Prefer the smallest evidence-based change; verify package provenance, maintenance, license and necessity.',
    'definition' => 'Reproduce and measure the query issue first. Prefer the smallest evidence-based change; verify package provenance, maintenance, license and necessity. Review the diff, run targeted regression and performance tests, avoid sending private data, and keep a rollback plan with human ownership.',
    'overview' => 
    array (
      'summary' => 'Reproduce and measure the query issue first. Prefer the smallest evidence-based change; verify package provenance, maintenance, license and necessity.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\' can violate the Use AI responsibly guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Use AI responsibly, apply it to the decision \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Use AI responsibly guarantees for \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'measure first',
        'explanation' => 'For Use AI responsibly, explain measure first with concrete evidence such as measure, reproduce and connect that evidence to the decision \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'small change',
        'explanation' => 'For Use AI responsibly, explain small change with concrete evidence such as small, minimal and connect that evidence to the decision \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'dependency review',
        'explanation' => 'For Use AI responsibly, explain dependency review with concrete evidence such as license, provenance, package and connect that evidence to the decision \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'verification/rollback',
        'explanation' => 'For Use AI responsibly, explain verification/rollback with concrete evidence such as test, rollback and connect that evidence to the decision \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\', locate the first state or assumption that can violate the Use AI responsibly guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Review the diff, run targeted regression and performance tests, avoid sending private data, and keep a rollback plan with human ownership.',
          1 => 'Treat Use AI responsibly as a contract at the boundary raised by this question: An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Use AI responsibly from the scenario input through the decision point to the result for \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'measure first: For Use AI responsibly, explain measure first with concrete evidence such as measure, reproduce and connect that evidence to the decision \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\'.',
          1 => 'small change: For Use AI responsibly, explain small change with concrete evidence such as small, minimal and connect that evidence to the decision \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\'.',
          2 => 'dependency review: For Use AI responsibly, explain dependency review with concrete evidence such as license, provenance, package and connect that evidence to the decision \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\'.',
          3 => 'verification/rollback: For Use AI responsibly, explain verification/rollback with concrete evidence such as test, rollback and connect that evidence to the decision \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\'.',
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
          0 => 'The team is implementing Use AI responsibly and must resolve this concrete requirement: An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process? Acceptance evidence covers measure first, small change, dependency review, verification/rollback, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Use AI responsibly decision answers \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\'.',
          1 => 'Decision: apply the Use AI responsibly rule at the component that owns the invariant.',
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
          0 => 'The Use AI responsibly implementation answers \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\' without proving measure first. The result can appear correct while verification/rollback remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Use AI responsibly design for \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Use AI responsibly for \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify measure first with a focused assertion, state query, log, metric, or reproducible operational check for Use AI responsibly.',
          1 => 'Verify small change with a focused assertion, state query, log, metric, or reproducible operational check for Use AI responsibly.',
          2 => 'Verify dependency review with a focused assertion, state query, log, metric, or reproducible operational check for Use AI responsibly.',
          3 => 'Verify verification/rollback with a focused assertion, state query, log, metric, or reproducible operational check for Use AI responsibly.',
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
        'title' => 'measure first',
        'description' => 'For Use AI responsibly, explain measure first with concrete evidence such as measure, reproduce and connect that evidence to the decision \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\'.',
      ),
      1 => 
      array (
        'title' => 'small change',
        'description' => 'For Use AI responsibly, explain small change with concrete evidence such as small, minimal and connect that evidence to the decision \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\'.',
      ),
      2 => 
      array (
        'title' => 'dependency review',
        'description' => 'For Use AI responsibly, explain dependency review with concrete evidence such as license, provenance, package and connect that evidence to the decision \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\'.',
      ),
      3 => 
      array (
        'title' => 'verification/rollback',
        'description' => 'For Use AI responsibly, explain verification/rollback with concrete evidence such as test, rollback and connect that evidence to the decision \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Use AI responsibly decision',
      'scenario' => 'The team is implementing Use AI responsibly and must resolve this concrete requirement: An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process? Acceptance evidence covers measure first, small change, dependency review, verification/rollback, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?',
      'decision' => 'Reproduce and measure the query issue first. Prefer the smallest evidence-based change; verify package provenance, maintenance, license and necessity.',
      'outcome' => 'An observable result that satisfies the Use AI responsibly guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Use AI responsibly design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Use AI responsibly worked artifact',
        'purpose' => 'Inspect how the Use AI responsibly decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Use AI responsibly decision must protect.',
        ),
        'content' => 'Decision: Use AI responsibly
Question: An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?
Required guarantee: Reproduce and measure the query issue first. Prefer the smallest evidence-based change; verify package provenance, maintenance, license and necessity.
Failure to prevent: The Use AI responsibly implementation answers \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\' without proving measure first. The result can appear correct while verification/rollback remains unverified, leaving the exact failure named by the question undetected.
Evidence: measure first; small change; dependency review; verification/rollback',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Use AI responsibly.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Use AI responsibly guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Use AI responsibly implementation answers \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\' without proving measure first. The result can appear correct while verification/rollback remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Use AI responsibly result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Use AI responsibly and must resolve this concrete requirement: An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process? Acceptance evidence covers measure first, small change, dependency review, verification/rollback, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Use AI responsibly implementation answers \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\' without proving measure first. The result can appear correct while verification/rollback remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify measure first with a focused assertion, state query, log, metric, or reproducible operational check for Use AI responsibly.',
        1 => 'Verify small change with a focused assertion, state query, log, metric, or reproducible operational check for Use AI responsibly.',
        2 => 'Verify dependency review with a focused assertion, state query, log, metric, or reproducible operational check for Use AI responsibly.',
        3 => 'Verify verification/rollback with a focused assertion, state query, log, metric, or reproducible operational check for Use AI responsibly.',
      ),
      'verification' => 
      array (
        0 => 'Verify measure first with a focused assertion, state query, log, metric, or reproducible operational check for Use AI responsibly.',
        1 => 'Verify small change with a focused assertion, state query, log, metric, or reproducible operational check for Use AI responsibly.',
        2 => 'Verify dependency review with a focused assertion, state query, log, metric, or reproducible operational check for Use AI responsibly.',
        3 => 'Verify verification/rollback with a focused assertion, state query, log, metric, or reproducible operational check for Use AI responsibly.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Use AI responsibly provide when answering \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\'?',
        'answer' => 'Reproduce and measure the query issue first. Prefer the smallest evidence-based change; verify package provenance, maintenance, license and necessity. Review the diff, run targeted regression and performance tests, avoid sending private data, and keep a rollback plan with human ownership.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Use AI responsibly decisions and evidence must be traced for \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\'?',
        'answer' => 'measure first: For Use AI responsibly, explain measure first with concrete evidence such as measure, reproduce and connect that evidence to the decision \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\'. small change: For Use AI responsibly, explain small change with concrete evidence such as small, minimal and connect that evidence to the decision \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\'. dependency review: For Use AI responsibly, explain dependency review with concrete evidence such as license, provenance, package and connect that evidence to the decision \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\'. verification/rollback: For Use AI responsibly, explain verification/rollback with concrete evidence such as test, rollback and connect that evidence to the decision \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Use AI responsibly to resolve \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\'?',
        'answer' => 'The team is implementing Use AI responsibly and must resolve this concrete requirement: An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process? Acceptance evidence covers measure first, small change, dependency review, verification/rollback, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Use AI responsibly while answering \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\', and which evidence confirms recovery?',
        'answer' => 'The Use AI responsibly implementation answers \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\' without proving measure first. The result can appear correct while verification/rollback remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Use AI responsibly',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Use AI responsibly guarantee with the simplest alternative that could answer \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Use AI responsibly, trade off measure first against implementation complexity and the cost of proving its evidence in production for \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\'.',
          1 => 'For Use AI responsibly, trade off small change against implementation complexity and the cost of proving its evidence in production for \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\'.',
          2 => 'For Use AI responsibly, trade off dependency review against implementation complexity and the cost of proving its evidence in production for \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\'.',
          3 => 'For Use AI responsibly, trade off verification/rollback against implementation complexity and the cost of proving its evidence in production for \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\'.',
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
        'term' => 'measure first',
        'definition' => 'For Use AI responsibly, explain measure first with concrete evidence such as measure, reproduce and connect that evidence to the decision \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\'. Evidence vocabulary: measure, reproduce.',
      ),
      1 => 
      array (
        'term' => 'small change',
        'definition' => 'For Use AI responsibly, explain small change with concrete evidence such as small, minimal and connect that evidence to the decision \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\'. Evidence vocabulary: small, minimal.',
      ),
      2 => 
      array (
        'term' => 'dependency review',
        'definition' => 'For Use AI responsibly, explain dependency review with concrete evidence such as license, provenance, package and connect that evidence to the decision \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\'. Evidence vocabulary: license, provenance, package.',
      ),
      3 => 
      array (
        'term' => 'verification/rollback',
        'definition' => 'For Use AI responsibly, explain verification/rollback with concrete evidence such as test, rollback and connect that evidence to the decision \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\'. Evidence vocabulary: test, rollback.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Use AI responsibly provide when answering \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\'?',
        'answer' => 'Reproduce and measure the query issue first. Prefer the smallest evidence-based change; verify package provenance, maintenance, license and necessity. Review the diff, run targeted regression and performance tests, avoid sending private data, and keep a rollback plan with human ownership.',
      ),
      1 => 
      array (
        'question' => 'Which Use AI responsibly decisions and evidence must be traced for \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\'?',
        'answer' => 'measure first: For Use AI responsibly, explain measure first with concrete evidence such as measure, reproduce and connect that evidence to the decision \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\'. small change: For Use AI responsibly, explain small change with concrete evidence such as small, minimal and connect that evidence to the decision \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\'. dependency review: For Use AI responsibly, explain dependency review with concrete evidence such as license, provenance, package and connect that evidence to the decision \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\'. verification/rollback: For Use AI responsibly, explain verification/rollback with concrete evidence such as test, rollback and connect that evidence to the decision \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Use AI responsibly to resolve \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\'?',
        'answer' => 'The team is implementing Use AI responsibly and must resolve this concrete requirement: An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process? Acceptance evidence covers measure first, small change, dependency review, verification/rollback, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Use AI responsibly while answering \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\', and which evidence confirms recovery?',
        'answer' => 'The Use AI responsibly implementation answers \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\' without proving measure first. The result can appear correct while verification/rollback remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Use AI responsibly and must resolve this concrete requirement: An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process? Acceptance evidence covers measure first, small change, dependency review, verification/rollback, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Reproduce and measure the query issue first. Prefer the smallest evidence-based change; verify package provenance, maintenance, license and necessity.',
        'constraints' => 'The Use AI responsibly implementation answers \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\' without proving measure first. The result can appear correct while verification/rollback remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Use AI responsibly implementation answers \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\' without proving measure first. The result can appear correct while verification/rollback remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Use AI responsibly guarantee no longer holds for the scenario.',
        'prevention' => 'Verify measure first with a focused assertion, state query, log, metric, or reproducible operational check for Use AI responsibly.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify verification/rollback with a focused assertion, state query, log, metric, or reproducible operational check for Use AI responsibly.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Use AI responsibly when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Use AI responsibly when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify measure first with a focused assertion, state query, log, metric, or reproducible operational check for Use AI responsibly.',
      1 => 'Verify small change with a focused assertion, state query, log, metric, or reproducible operational check for Use AI responsibly.',
      2 => 'Verify dependency review with a focused assertion, state query, log, metric, or reproducible operational check for Use AI responsibly.',
      3 => 'Verify verification/rollback with a focused assertion, state query, log, metric, or reproducible operational check for Use AI responsibly.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'measure first',
      'description' => 'For Use AI responsibly, explain measure first with concrete evidence such as measure, reproduce and connect that evidence to the decision \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\'.',
      'terms' => 
      array (
        0 => 'measure',
        1 => 'reproduce',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'measure',
        ),
        1 => 
        array (
          0 => 'reproduce',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'small change',
      'description' => 'For Use AI responsibly, explain small change with concrete evidence such as small, minimal and connect that evidence to the decision \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\'.',
      'terms' => 
      array (
        0 => 'small',
        1 => 'minimal',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'small',
        ),
        1 => 
        array (
          0 => 'minimal',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'dependency review',
      'description' => 'For Use AI responsibly, explain dependency review with concrete evidence such as license, provenance, package and connect that evidence to the decision \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\'.',
      'terms' => 
      array (
        0 => 'license',
        1 => 'provenance',
        2 => 'package',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'license',
        ),
        1 => 
        array (
          0 => 'provenance',
        ),
        2 => 
        array (
          0 => 'package',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'verification/rollback',
      'description' => 'For Use AI responsibly, explain verification/rollback with concrete evidence such as test, rollback and connect that evidence to the decision \'An AI tool proposes an unfamiliar package and a broad refactor to fix one query. What is your decision process?\'.',
      'terms' => 
      array (
        0 => 'test',
        1 => 'rollback',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'test',
        ),
        1 => 
        array (
          0 => 'rollback',
        ),
      ),
      'weight' => 1,
    ),
  ),
  'sourceKeys' => 
  array (
    0 => 'postgresql-docs',
    1 => 'google-sre',
    2 => 'software-engineering-google',
  ),
);
