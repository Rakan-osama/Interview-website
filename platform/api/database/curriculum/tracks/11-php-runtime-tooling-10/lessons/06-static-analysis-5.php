<?php

return array (
  'legacyKey' => '10-5',
  'slug' => 'static-analysis-5',
  'title' => 'Static analysis',
  'position' => 5,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Static analysis, apply it to the decision \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Run static analysis in CI with accurate types and a managed baseline, progressively reducing suppressions. It can catch inconsistent returns, nullability and invalid calls across unexecuted paths.

The core idea
Keep behavioral, integration and concurrency tests because analysis cannot prove business correctness or external system behavior.

Treat Static analysis as a contract at the boundary raised by this question: What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Static analysis from the scenario input through the decision point to the result for \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Static analysis and must resolve this concrete requirement: What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove? Acceptance evidence covers types nullability, CI baseline, behavior tests, limitations, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Static analysis decision answers \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Static analysis implementation answers \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\' without proving types nullability. The result can appear correct while limitations remains unverified, leaving the exact failure named by the question undetected.

Correct the Static analysis design for \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Static analysis for \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Run static analysis in CI with accurate types and a managed baseline, progressively reducing suppressions. It can catch inconsistent returns, nullability and invalid calls across unexecuted paths.',
    'practical_example' => 'The team is implementing Static analysis and must resolve this concrete requirement: What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove? Acceptance evidence covers types nullability, CI baseline, behavior tests, limitations, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove? Answer requirements: address types nullability; CI baseline; behavior tests; limitations. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Run static analysis in CI with accurate types and a managed baseline, progressively reducing suppressions. It can catch inconsistent returns, nullability and invalid calls across unexecuted paths. Keep behavioral, integration and concurrency tests because analysis cannot prove business correctness or external system behavior. Run static analysis in CI with accurate types and a managed baseline, progressively reducing suppressions. It can catch inconsistent returns, nullability and invalid calls across unexecuted paths. The main failure to prevent is: The Static analysis implementation answers \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\' without proving types nullability. The result can appear correct while limitations remains unverified, leaving the exact failure named by the question undetected. Verify types nullability with a focused assertion, state query, log, metric, or reproducible operational check for Static analysis.',
    'code' => NULL,
    'reference_solution' => 'Run static analysis in CI with accurate types and a managed baseline, progressively reducing suppressions. It can catch inconsistent returns, nullability and invalid calls across unexecuted paths. Keep behavioral, integration and concurrency tests because analysis cannot prove business correctness or external system behavior. Run static analysis in CI with accurate types and a managed baseline, progressively reducing suppressions. It can catch inconsistent returns, nullability and invalid calls across unexecuted paths. The main failure to prevent is: The Static analysis implementation answers \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\' without proving types nullability. The result can appear correct while limitations remains unverified, leaving the exact failure named by the question undetected. Verify types nullability with a focused assertion, state query, log, metric, or reproducible operational check for Static analysis.',
    'common_mistake' => 'The Static analysis implementation answers \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\' without proving types nullability. The result can appear correct while limitations remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Static analysis implementation answers \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\' without proving types nullability. The result can appear correct while limitations remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'static',
      1 => 'analysis',
      2 => 'type',
      3 => 'null',
      4 => 'baseline',
      5 => 'test',
      6 => 'business',
      7 => 'external',
    ),
    'brief' => 'Run static analysis in CI with accurate types and a managed baseline, progressively reducing suppressions. It can catch inconsistent returns, nullability and invalid calls across unexecuted paths.',
    'definition' => 'Run static analysis in CI with accurate types and a managed baseline, progressively reducing suppressions. It can catch inconsistent returns, nullability and invalid calls across unexecuted paths. Keep behavioral, integration and concurrency tests because analysis cannot prove business correctness or external system behavior.',
    'overview' => 
    array (
      'summary' => 'Run static analysis in CI with accurate types and a managed baseline, progressively reducing suppressions. It can catch inconsistent returns, nullability and invalid calls across unexecuted paths.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\' can violate the Static analysis guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Static analysis, apply it to the decision \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Static analysis guarantees for \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'types nullability',
        'explanation' => 'For Static analysis, explain types nullability with concrete evidence such as type, null and connect that evidence to the decision \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'CI baseline',
        'explanation' => 'For Static analysis, explain CI baseline with concrete evidence such as ci, baseline and connect that evidence to the decision \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'behavior tests',
        'explanation' => 'For Static analysis, explain behavior tests with concrete evidence such as test and connect that evidence to the decision \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'limitations',
        'explanation' => 'For Static analysis, explain limitations with concrete evidence such as business, external and connect that evidence to the decision \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\', locate the first state or assumption that can violate the Static analysis guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Keep behavioral, integration and concurrency tests because analysis cannot prove business correctness or external system behavior.',
          1 => 'Treat Static analysis as a contract at the boundary raised by this question: What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Static analysis from the scenario input through the decision point to the result for \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'types nullability: For Static analysis, explain types nullability with concrete evidence such as type, null and connect that evidence to the decision \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\'.',
          1 => 'CI baseline: For Static analysis, explain CI baseline with concrete evidence such as ci, baseline and connect that evidence to the decision \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\'.',
          2 => 'behavior tests: For Static analysis, explain behavior tests with concrete evidence such as test and connect that evidence to the decision \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\'.',
          3 => 'limitations: For Static analysis, explain limitations with concrete evidence such as business, external and connect that evidence to the decision \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\'.',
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
          0 => 'The team is implementing Static analysis and must resolve this concrete requirement: What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove? Acceptance evidence covers types nullability, CI baseline, behavior tests, limitations, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Static analysis decision answers \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\'.',
          1 => 'Decision: apply the Static analysis rule at the component that owns the invariant.',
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
          0 => 'The Static analysis implementation answers \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\' without proving types nullability. The result can appear correct while limitations remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Static analysis design for \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Static analysis for \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify types nullability with a focused assertion, state query, log, metric, or reproducible operational check for Static analysis.',
          1 => 'Verify CI baseline with a focused assertion, state query, log, metric, or reproducible operational check for Static analysis.',
          2 => 'Verify behavior tests with a focused assertion, state query, log, metric, or reproducible operational check for Static analysis.',
          3 => 'Verify limitations with a focused assertion, state query, log, metric, or reproducible operational check for Static analysis.',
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
        'title' => 'types nullability',
        'description' => 'For Static analysis, explain types nullability with concrete evidence such as type, null and connect that evidence to the decision \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\'.',
      ),
      1 => 
      array (
        'title' => 'CI baseline',
        'description' => 'For Static analysis, explain CI baseline with concrete evidence such as ci, baseline and connect that evidence to the decision \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\'.',
      ),
      2 => 
      array (
        'title' => 'behavior tests',
        'description' => 'For Static analysis, explain behavior tests with concrete evidence such as test and connect that evidence to the decision \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\'.',
      ),
      3 => 
      array (
        'title' => 'limitations',
        'description' => 'For Static analysis, explain limitations with concrete evidence such as business, external and connect that evidence to the decision \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Static analysis decision',
      'scenario' => 'The team is implementing Static analysis and must resolve this concrete requirement: What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove? Acceptance evidence covers types nullability, CI baseline, behavior tests, limitations, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?',
      'decision' => 'Run static analysis in CI with accurate types and a managed baseline, progressively reducing suppressions. It can catch inconsistent returns, nullability and invalid calls across unexecuted paths.',
      'outcome' => 'An observable result that satisfies the Static analysis guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Static analysis design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Static analysis worked artifact',
        'purpose' => 'Inspect how the Static analysis decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Static analysis decision must protect.',
        ),
        'content' => 'Decision: Static analysis
Question: What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?
Required guarantee: Run static analysis in CI with accurate types and a managed baseline, progressively reducing suppressions. It can catch inconsistent returns, nullability and invalid calls across unexecuted paths.
Failure to prevent: The Static analysis implementation answers \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\' without proving types nullability. The result can appear correct while limitations remains unverified, leaving the exact failure named by the question undetected.
Evidence: types nullability; CI baseline; behavior tests; limitations',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Static analysis.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Static analysis guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Static analysis implementation answers \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\' without proving types nullability. The result can appear correct while limitations remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Static analysis result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Static analysis and must resolve this concrete requirement: What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove? Acceptance evidence covers types nullability, CI baseline, behavior tests, limitations, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Static analysis implementation answers \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\' without proving types nullability. The result can appear correct while limitations remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify types nullability with a focused assertion, state query, log, metric, or reproducible operational check for Static analysis.',
        1 => 'Verify CI baseline with a focused assertion, state query, log, metric, or reproducible operational check for Static analysis.',
        2 => 'Verify behavior tests with a focused assertion, state query, log, metric, or reproducible operational check for Static analysis.',
        3 => 'Verify limitations with a focused assertion, state query, log, metric, or reproducible operational check for Static analysis.',
      ),
      'verification' => 
      array (
        0 => 'Verify types nullability with a focused assertion, state query, log, metric, or reproducible operational check for Static analysis.',
        1 => 'Verify CI baseline with a focused assertion, state query, log, metric, or reproducible operational check for Static analysis.',
        2 => 'Verify behavior tests with a focused assertion, state query, log, metric, or reproducible operational check for Static analysis.',
        3 => 'Verify limitations with a focused assertion, state query, log, metric, or reproducible operational check for Static analysis.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Static analysis provide when answering \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\'?',
        'answer' => 'Run static analysis in CI with accurate types and a managed baseline, progressively reducing suppressions. It can catch inconsistent returns, nullability and invalid calls across unexecuted paths. Keep behavioral, integration and concurrency tests because analysis cannot prove business correctness or external system behavior.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Static analysis decisions and evidence must be traced for \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\'?',
        'answer' => 'types nullability: For Static analysis, explain types nullability with concrete evidence such as type, null and connect that evidence to the decision \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\'. CI baseline: For Static analysis, explain CI baseline with concrete evidence such as ci, baseline and connect that evidence to the decision \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\'. behavior tests: For Static analysis, explain behavior tests with concrete evidence such as test and connect that evidence to the decision \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\'. limitations: For Static analysis, explain limitations with concrete evidence such as business, external and connect that evidence to the decision \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Static analysis to resolve \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\'?',
        'answer' => 'The team is implementing Static analysis and must resolve this concrete requirement: What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove? Acceptance evidence covers types nullability, CI baseline, behavior tests, limitations, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Static analysis while answering \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\', and which evidence confirms recovery?',
        'answer' => 'The Static analysis implementation answers \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\' without proving types nullability. The result can appear correct while limitations remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Static analysis',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Static analysis guarantee with the simplest alternative that could answer \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Static analysis, trade off types nullability against implementation complexity and the cost of proving its evidence in production for \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\'.',
          1 => 'For Static analysis, trade off CI baseline against implementation complexity and the cost of proving its evidence in production for \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\'.',
          2 => 'For Static analysis, trade off behavior tests against implementation complexity and the cost of proving its evidence in production for \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\'.',
          3 => 'For Static analysis, trade off limitations against implementation complexity and the cost of proving its evidence in production for \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\'.',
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
        'term' => 'types nullability',
        'definition' => 'For Static analysis, explain types nullability with concrete evidence such as type, null and connect that evidence to the decision \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\'. Evidence vocabulary: type, null.',
      ),
      1 => 
      array (
        'term' => 'CI baseline',
        'definition' => 'For Static analysis, explain CI baseline with concrete evidence such as ci, baseline and connect that evidence to the decision \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\'. Evidence vocabulary: ci, baseline.',
      ),
      2 => 
      array (
        'term' => 'behavior tests',
        'definition' => 'For Static analysis, explain behavior tests with concrete evidence such as test and connect that evidence to the decision \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\'. Evidence vocabulary: test.',
      ),
      3 => 
      array (
        'term' => 'limitations',
        'definition' => 'For Static analysis, explain limitations with concrete evidence such as business, external and connect that evidence to the decision \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\'. Evidence vocabulary: business, external.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Static analysis provide when answering \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\'?',
        'answer' => 'Run static analysis in CI with accurate types and a managed baseline, progressively reducing suppressions. It can catch inconsistent returns, nullability and invalid calls across unexecuted paths. Keep behavioral, integration and concurrency tests because analysis cannot prove business correctness or external system behavior.',
      ),
      1 => 
      array (
        'question' => 'Which Static analysis decisions and evidence must be traced for \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\'?',
        'answer' => 'types nullability: For Static analysis, explain types nullability with concrete evidence such as type, null and connect that evidence to the decision \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\'. CI baseline: For Static analysis, explain CI baseline with concrete evidence such as ci, baseline and connect that evidence to the decision \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\'. behavior tests: For Static analysis, explain behavior tests with concrete evidence such as test and connect that evidence to the decision \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\'. limitations: For Static analysis, explain limitations with concrete evidence such as business, external and connect that evidence to the decision \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Static analysis to resolve \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\'?',
        'answer' => 'The team is implementing Static analysis and must resolve this concrete requirement: What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove? Acceptance evidence covers types nullability, CI baseline, behavior tests, limitations, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Static analysis while answering \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\', and which evidence confirms recovery?',
        'answer' => 'The Static analysis implementation answers \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\' without proving types nullability. The result can appear correct while limitations remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Static analysis and must resolve this concrete requirement: What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove? Acceptance evidence covers types nullability, CI baseline, behavior tests, limitations, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Run static analysis in CI with accurate types and a managed baseline, progressively reducing suppressions. It can catch inconsistent returns, nullability and invalid calls across unexecuted paths.',
        'constraints' => 'The Static analysis implementation answers \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\' without proving types nullability. The result can appear correct while limitations remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Static analysis implementation answers \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\' without proving types nullability. The result can appear correct while limitations remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Static analysis guarantee no longer holds for the scenario.',
        'prevention' => 'Verify types nullability with a focused assertion, state query, log, metric, or reproducible operational check for Static analysis.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify limitations with a focused assertion, state query, log, metric, or reproducible operational check for Static analysis.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Static analysis when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Static analysis when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify types nullability with a focused assertion, state query, log, metric, or reproducible operational check for Static analysis.',
      1 => 'Verify CI baseline with a focused assertion, state query, log, metric, or reproducible operational check for Static analysis.',
      2 => 'Verify behavior tests with a focused assertion, state query, log, metric, or reproducible operational check for Static analysis.',
      3 => 'Verify limitations with a focused assertion, state query, log, metric, or reproducible operational check for Static analysis.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'types nullability',
      'description' => 'For Static analysis, explain types nullability with concrete evidence such as type, null and connect that evidence to the decision \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\'.',
      'terms' => 
      array (
        0 => 'type',
        1 => 'null',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'type',
        ),
        1 => 
        array (
          0 => 'null',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'CI baseline',
      'description' => 'For Static analysis, explain CI baseline with concrete evidence such as ci, baseline and connect that evidence to the decision \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\'.',
      'terms' => 
      array (
        0 => 'ci',
        1 => 'baseline',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'ci',
        ),
        1 => 
        array (
          0 => 'baseline',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'behavior tests',
      'description' => 'For Static analysis, explain behavior tests with concrete evidence such as test and connect that evidence to the decision \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\'.',
      'terms' => 
      array (
        0 => 'test',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'test',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'limitations',
      'description' => 'For Static analysis, explain limitations with concrete evidence such as business, external and connect that evidence to the decision \'What can PHPStan or Psalm catch that unit tests may miss, and what can they not prove?\'.',
      'terms' => 
      array (
        0 => 'business',
        1 => 'external',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'business',
        ),
        1 => 
        array (
          0 => 'external',
        ),
      ),
      'weight' => 1,
    ),
  ),
  'sourceKeys' => 
  array (
    0 => 'php-manual',
    1 => 'google-sre',
    2 => 'github-actions',
  ),
);
