<?php

return array (
  'legacyKey' => '27-4',
  'slug' => 'correctness-before-optimization-4',
  'title' => 'Correctness before optimization',
  'position' => 4,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Correctness before optimization, apply it to the decision \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Inspect the invalid assumption and define the input contract. Differential-test against the simple reference on bounded generated cases, include negative/edge inputs and identify the broken invariant.

The core idea
Repair or replace the algorithm, prove its reasoning, then measure complexity and practical resource use.

Treat Correctness before optimization as a contract at the boundary raised by this question: An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Correctness before optimization from the scenario input through the decision point to the result for \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Correctness before optimization and must resolve this concrete requirement: An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely? Acceptance evidence covers assumption, reference test, invariant, optimize after, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Correctness before optimization decision answers \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Correctness before optimization implementation answers \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\' without proving assumption. The result can appear correct while optimize after remains unverified, leaving the exact failure named by the question undetected.

Correct the Correctness before optimization design for \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Correctness before optimization for \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Inspect the invalid assumption and define the input contract. Differential-test against the simple reference on bounded generated cases, include negative/edge inputs and identify the broken invariant.',
    'practical_example' => 'The team is implementing Correctness before optimization and must resolve this concrete requirement: An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely? Acceptance evidence covers assumption, reference test, invariant, optimize after, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely? Answer requirements: address assumption; reference test; invariant; optimize after. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Inspect the invalid assumption and define the input contract. Differential-test against the simple reference on bounded generated cases, include negative/edge inputs and identify the broken invariant. Repair or replace the algorithm, prove its reasoning, then measure complexity and practical resource use. Inspect the invalid assumption and define the input contract. Differential-test against the simple reference on bounded generated cases, include negative/edge inputs and identify the broken invariant. The main failure to prevent is: The Correctness before optimization implementation answers \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\' without proving assumption. The result can appear correct while optimize after remains unverified, leaving the exact failure named by the question undetected. Verify assumption with a focused assertion, state query, log, metric, or reproducible operational check for Correctness before optimization.',
    'code' => NULL,
    'reference_solution' => 'Inspect the invalid assumption and define the input contract. Differential-test against the simple reference on bounded generated cases, include negative/edge inputs and identify the broken invariant. Repair or replace the algorithm, prove its reasoning, then measure complexity and practical resource use. Inspect the invalid assumption and define the input contract. Differential-test against the simple reference on bounded generated cases, include negative/edge inputs and identify the broken invariant. The main failure to prevent is: The Correctness before optimization implementation answers \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\' without proving assumption. The result can appear correct while optimize after remains unverified, leaving the exact failure named by the question undetected. Verify assumption with a focused assertion, state query, log, metric, or reproducible operational check for Correctness before optimization.',
    'common_mistake' => 'The Correctness before optimization implementation answers \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\' without proving assumption. The result can appear correct while optimize after remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Correctness before optimization implementation answers \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\' without proving assumption. The result can appear correct while optimize after remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'correctness',
      1 => 'before',
      2 => 'optimization',
      3 => 'assumption',
      4 => 'contract',
      5 => 'differential',
      6 => 'reference',
      7 => 'invariant',
      8 => 'measure',
      9 => 'prove',
    ),
    'brief' => 'Inspect the invalid assumption and define the input contract. Differential-test against the simple reference on bounded generated cases, include negative/edge inputs and identify the broken invariant.',
    'definition' => 'Inspect the invalid assumption and define the input contract. Differential-test against the simple reference on bounded generated cases, include negative/edge inputs and identify the broken invariant. Repair or replace the algorithm, prove its reasoning, then measure complexity and practical resource use.',
    'overview' => 
    array (
      'summary' => 'Inspect the invalid assumption and define the input contract. Differential-test against the simple reference on bounded generated cases, include negative/edge inputs and identify the broken invariant.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\' can violate the Correctness before optimization guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Correctness before optimization, apply it to the decision \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Correctness before optimization guarantees for \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'assumption',
        'explanation' => 'For Correctness before optimization, explain assumption with concrete evidence such as assumption, contract and connect that evidence to the decision \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'reference test',
        'explanation' => 'For Correctness before optimization, explain reference test with concrete evidence such as differential, reference and connect that evidence to the decision \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'invariant',
        'explanation' => 'For Correctness before optimization, explain invariant with concrete evidence such as invariant and connect that evidence to the decision \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'optimize after',
        'explanation' => 'For Correctness before optimization, explain optimize after with concrete evidence such as measure, prove and connect that evidence to the decision \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\', locate the first state or assumption that can violate the Correctness before optimization guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Repair or replace the algorithm, prove its reasoning, then measure complexity and practical resource use.',
          1 => 'Treat Correctness before optimization as a contract at the boundary raised by this question: An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Correctness before optimization from the scenario input through the decision point to the result for \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'assumption: For Correctness before optimization, explain assumption with concrete evidence such as assumption, contract and connect that evidence to the decision \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\'.',
          1 => 'reference test: For Correctness before optimization, explain reference test with concrete evidence such as differential, reference and connect that evidence to the decision \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\'.',
          2 => 'invariant: For Correctness before optimization, explain invariant with concrete evidence such as invariant and connect that evidence to the decision \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\'.',
          3 => 'optimize after: For Correctness before optimization, explain optimize after with concrete evidence such as measure, prove and connect that evidence to the decision \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\'.',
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
          0 => 'The team is implementing Correctness before optimization and must resolve this concrete requirement: An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely? Acceptance evidence covers assumption, reference test, invariant, optimize after, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Correctness before optimization decision answers \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\'.',
          1 => 'Decision: apply the Correctness before optimization rule at the component that owns the invariant.',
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
          0 => 'The Correctness before optimization implementation answers \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\' without proving assumption. The result can appear correct while optimize after remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Correctness before optimization design for \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Correctness before optimization for \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify assumption with a focused assertion, state query, log, metric, or reproducible operational check for Correctness before optimization.',
          1 => 'Verify reference test with a focused assertion, state query, log, metric, or reproducible operational check for Correctness before optimization.',
          2 => 'Verify invariant with a focused assertion, state query, log, metric, or reproducible operational check for Correctness before optimization.',
          3 => 'Verify optimize after with a focused assertion, state query, log, metric, or reproducible operational check for Correctness before optimization.',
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
        'title' => 'assumption',
        'description' => 'For Correctness before optimization, explain assumption with concrete evidence such as assumption, contract and connect that evidence to the decision \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\'.',
      ),
      1 => 
      array (
        'title' => 'reference test',
        'description' => 'For Correctness before optimization, explain reference test with concrete evidence such as differential, reference and connect that evidence to the decision \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\'.',
      ),
      2 => 
      array (
        'title' => 'invariant',
        'description' => 'For Correctness before optimization, explain invariant with concrete evidence such as invariant and connect that evidence to the decision \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\'.',
      ),
      3 => 
      array (
        'title' => 'optimize after',
        'description' => 'For Correctness before optimization, explain optimize after with concrete evidence such as measure, prove and connect that evidence to the decision \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Correctness before optimization decision',
      'scenario' => 'The team is implementing Correctness before optimization and must resolve this concrete requirement: An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely? Acceptance evidence covers assumption, reference test, invariant, optimize after, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?',
      'decision' => 'Inspect the invalid assumption and define the input contract. Differential-test against the simple reference on bounded generated cases, include negative/edge inputs and identify the broken invariant.',
      'outcome' => 'An observable result that satisfies the Correctness before optimization guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Correctness before optimization design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Correctness before optimization worked artifact',
        'purpose' => 'Inspect how the Correctness before optimization decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Correctness before optimization decision must protect.',
        ),
        'content' => 'Decision: Correctness before optimization
Question: An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?
Required guarantee: Inspect the invalid assumption and define the input contract. Differential-test against the simple reference on bounded generated cases, include negative/edge inputs and identify the broken invariant.
Failure to prevent: The Correctness before optimization implementation answers \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\' without proving assumption. The result can appear correct while optimize after remains unverified, leaving the exact failure named by the question undetected.
Evidence: assumption; reference test; invariant; optimize after',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Correctness before optimization.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Correctness before optimization guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Correctness before optimization implementation answers \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\' without proving assumption. The result can appear correct while optimize after remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Correctness before optimization result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Correctness before optimization and must resolve this concrete requirement: An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely? Acceptance evidence covers assumption, reference test, invariant, optimize after, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Correctness before optimization implementation answers \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\' without proving assumption. The result can appear correct while optimize after remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify assumption with a focused assertion, state query, log, metric, or reproducible operational check for Correctness before optimization.',
        1 => 'Verify reference test with a focused assertion, state query, log, metric, or reproducible operational check for Correctness before optimization.',
        2 => 'Verify invariant with a focused assertion, state query, log, metric, or reproducible operational check for Correctness before optimization.',
        3 => 'Verify optimize after with a focused assertion, state query, log, metric, or reproducible operational check for Correctness before optimization.',
      ),
      'verification' => 
      array (
        0 => 'Verify assumption with a focused assertion, state query, log, metric, or reproducible operational check for Correctness before optimization.',
        1 => 'Verify reference test with a focused assertion, state query, log, metric, or reproducible operational check for Correctness before optimization.',
        2 => 'Verify invariant with a focused assertion, state query, log, metric, or reproducible operational check for Correctness before optimization.',
        3 => 'Verify optimize after with a focused assertion, state query, log, metric, or reproducible operational check for Correctness before optimization.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Correctness before optimization provide when answering \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\'?',
        'answer' => 'Inspect the invalid assumption and define the input contract. Differential-test against the simple reference on bounded generated cases, include negative/edge inputs and identify the broken invariant. Repair or replace the algorithm, prove its reasoning, then measure complexity and practical resource use.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Correctness before optimization decisions and evidence must be traced for \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\'?',
        'answer' => 'assumption: For Correctness before optimization, explain assumption with concrete evidence such as assumption, contract and connect that evidence to the decision \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\'. reference test: For Correctness before optimization, explain reference test with concrete evidence such as differential, reference and connect that evidence to the decision \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\'. invariant: For Correctness before optimization, explain invariant with concrete evidence such as invariant and connect that evidence to the decision \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\'. optimize after: For Correctness before optimization, explain optimize after with concrete evidence such as measure, prove and connect that evidence to the decision \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Correctness before optimization to resolve \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\'?',
        'answer' => 'The team is implementing Correctness before optimization and must resolve this concrete requirement: An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely? Acceptance evidence covers assumption, reference test, invariant, optimize after, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Correctness before optimization while answering \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\', and which evidence confirms recovery?',
        'answer' => 'The Correctness before optimization implementation answers \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\' without proving assumption. The result can appear correct while optimize after remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Correctness before optimization',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Correctness before optimization guarantee with the simplest alternative that could answer \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Correctness before optimization, trade off assumption against implementation complexity and the cost of proving its evidence in production for \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\'.',
          1 => 'For Correctness before optimization, trade off reference test against implementation complexity and the cost of proving its evidence in production for \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\'.',
          2 => 'For Correctness before optimization, trade off invariant against implementation complexity and the cost of proving its evidence in production for \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\'.',
          3 => 'For Correctness before optimization, trade off optimize after against implementation complexity and the cost of proving its evidence in production for \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\'.',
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
        'term' => 'assumption',
        'definition' => 'For Correctness before optimization, explain assumption with concrete evidence such as assumption, contract and connect that evidence to the decision \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\'. Evidence vocabulary: assumption, contract.',
      ),
      1 => 
      array (
        'term' => 'reference test',
        'definition' => 'For Correctness before optimization, explain reference test with concrete evidence such as differential, reference and connect that evidence to the decision \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\'. Evidence vocabulary: differential, reference.',
      ),
      2 => 
      array (
        'term' => 'invariant',
        'definition' => 'For Correctness before optimization, explain invariant with concrete evidence such as invariant and connect that evidence to the decision \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\'. Evidence vocabulary: invariant.',
      ),
      3 => 
      array (
        'term' => 'optimize after',
        'definition' => 'For Correctness before optimization, explain optimize after with concrete evidence such as measure, prove and connect that evidence to the decision \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\'. Evidence vocabulary: measure, prove.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Correctness before optimization provide when answering \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\'?',
        'answer' => 'Inspect the invalid assumption and define the input contract. Differential-test against the simple reference on bounded generated cases, include negative/edge inputs and identify the broken invariant. Repair or replace the algorithm, prove its reasoning, then measure complexity and practical resource use.',
      ),
      1 => 
      array (
        'question' => 'Which Correctness before optimization decisions and evidence must be traced for \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\'?',
        'answer' => 'assumption: For Correctness before optimization, explain assumption with concrete evidence such as assumption, contract and connect that evidence to the decision \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\'. reference test: For Correctness before optimization, explain reference test with concrete evidence such as differential, reference and connect that evidence to the decision \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\'. invariant: For Correctness before optimization, explain invariant with concrete evidence such as invariant and connect that evidence to the decision \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\'. optimize after: For Correctness before optimization, explain optimize after with concrete evidence such as measure, prove and connect that evidence to the decision \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Correctness before optimization to resolve \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\'?',
        'answer' => 'The team is implementing Correctness before optimization and must resolve this concrete requirement: An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely? Acceptance evidence covers assumption, reference test, invariant, optimize after, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Correctness before optimization while answering \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\', and which evidence confirms recovery?',
        'answer' => 'The Correctness before optimization implementation answers \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\' without proving assumption. The result can appear correct while optimize after remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Correctness before optimization and must resolve this concrete requirement: An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely? Acceptance evidence covers assumption, reference test, invariant, optimize after, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Inspect the invalid assumption and define the input contract. Differential-test against the simple reference on bounded generated cases, include negative/edge inputs and identify the broken invariant.',
        'constraints' => 'The Correctness before optimization implementation answers \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\' without proving assumption. The result can appear correct while optimize after remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Correctness before optimization implementation answers \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\' without proving assumption. The result can appear correct while optimize after remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Correctness before optimization guarantee no longer holds for the scenario.',
        'prevention' => 'Verify assumption with a focused assertion, state query, log, metric, or reproducible operational check for Correctness before optimization.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify optimize after with a focused assertion, state query, log, metric, or reproducible operational check for Correctness before optimization.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Correctness before optimization when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Correctness before optimization when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify assumption with a focused assertion, state query, log, metric, or reproducible operational check for Correctness before optimization.',
      1 => 'Verify reference test with a focused assertion, state query, log, metric, or reproducible operational check for Correctness before optimization.',
      2 => 'Verify invariant with a focused assertion, state query, log, metric, or reproducible operational check for Correctness before optimization.',
      3 => 'Verify optimize after with a focused assertion, state query, log, metric, or reproducible operational check for Correctness before optimization.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'assumption',
      'description' => 'For Correctness before optimization, explain assumption with concrete evidence such as assumption, contract and connect that evidence to the decision \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\'.',
      'terms' => 
      array (
        0 => 'assumption',
        1 => 'contract',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'assumption',
        ),
        1 => 
        array (
          0 => 'contract',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'reference test',
      'description' => 'For Correctness before optimization, explain reference test with concrete evidence such as differential, reference and connect that evidence to the decision \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\'.',
      'terms' => 
      array (
        0 => 'differential',
        1 => 'reference',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'differential',
        ),
        1 => 
        array (
          0 => 'reference',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'invariant',
      'description' => 'For Correctness before optimization, explain invariant with concrete evidence such as invariant and connect that evidence to the decision \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\'.',
      'terms' => 
      array (
        0 => 'invariant',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'invariant',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'optimize after',
      'description' => 'For Correctness before optimization, explain optimize after with concrete evidence such as measure, prove and connect that evidence to the decision \'An O(n) algorithm fails on negative inputs while an O(n²) reference works. How do you diagnose and improve safely?\'.',
      'terms' => 
      array (
        0 => 'measure',
        1 => 'prove',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'measure',
        ),
        1 => 
        array (
          0 => 'prove',
        ),
      ),
      'weight' => 1,
    ),
  ),
  'sourceKeys' => 
  array (
    0 => 'google-sre',
    1 => 'github-actions',
    2 => 'owasp-input-validation',
  ),
);
