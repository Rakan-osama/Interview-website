<?php

return array (
  'legacyKey' => '20-7',
  'slug' => 'window-functions-7',
  'title' => 'Window functions',
  'position' => 7,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Window functions, apply it to the decision \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Use ROW_NUMBER() OVER (PARTITION BY customer_id ORDER BY created_at DESC, id DESC) in a CTE/subquery and filter row number one outside it. Define null-date policy and supporting indexes, and test duplicate timestamps.

The core idea
The window result usually cannot be referenced in the same SELECT WHERE phase.

Treat Window functions as a contract at the boundary raised by this question: Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Window functions from the scenario input through the decision point to the result for \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Window functions and must resolve this concrete requirement: Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking. Acceptance evidence covers partition rank, deterministic tie, outer filter, null tests, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Window functions decision answers \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Window functions implementation answers \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\' without proving partition rank. The result can appear correct while null tests remains unverified, leaving the exact failure named by the question undetected.

Correct the Window functions design for \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Window functions for \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Use ROW_NUMBER() OVER (PARTITION BY customer_id ORDER BY created_at DESC, id DESC) in a CTE/subquery and filter row number one outside it. Define null-date policy and supporting indexes, and test duplicate timestamps.',
    'practical_example' => 'The team is implementing Window functions and must resolve this concrete requirement: Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking. Acceptance evidence covers partition rank, deterministic tie, outer filter, null tests, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking. Answer requirements: address partition rank; deterministic tie; outer filter; null tests. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Use ROW_NUMBER() OVER (PARTITION BY customer_id ORDER BY created_at DESC, id DESC) in a CTE/subquery and filter row number one outside it. Define null-date policy and supporting indexes, and test duplicate timestamps. The window result usually cannot be referenced in the same SELECT WHERE phase. Use ROW_NUMBER() OVER (PARTITION BY customer_id ORDER BY created_at DESC, id DESC) in a CTE/subquery and filter row number one outside it. Define null-date policy and supporting indexes, and test duplicate timestamps. The main failure to prevent is: The Window functions implementation answers \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\' without proving partition rank. The result can appear correct while null tests remains unverified, leaving the exact failure named by the question undetected. Verify partition rank with a focused assertion, state query, log, metric, or reproducible operational check for Window functions.',
    'code' => NULL,
    'reference_solution' => 'Use ROW_NUMBER() OVER (PARTITION BY customer_id ORDER BY created_at DESC, id DESC) in a CTE/subquery and filter row number one outside it. Define null-date policy and supporting indexes, and test duplicate timestamps. The window result usually cannot be referenced in the same SELECT WHERE phase. Use ROW_NUMBER() OVER (PARTITION BY customer_id ORDER BY created_at DESC, id DESC) in a CTE/subquery and filter row number one outside it. Define null-date policy and supporting indexes, and test duplicate timestamps. The main failure to prevent is: The Window functions implementation answers \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\' without proving partition rank. The result can appear correct while null tests remains unverified, leaving the exact failure named by the question undetected. Verify partition rank with a focused assertion, state query, log, metric, or reproducible operational check for Window functions.',
    'common_mistake' => 'The Window functions implementation answers \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\' without proving partition rank. The result can appear correct while null tests remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Window functions implementation answers \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\' without proving partition rank. The result can appear correct while null tests remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'window',
      1 => 'functions',
      2 => 'row_number',
      3 => 'partition',
      4 => 'tie',
      5 => 'cte',
      6 => 'subquery',
      7 => 'null',
      8 => 'test',
    ),
    'brief' => 'Use ROW_NUMBER() OVER (PARTITION BY customer_id ORDER BY created_at DESC, id DESC) in a CTE/subquery and filter row number one outside it. Define null-date policy and supporting indexes, and test duplicate timestamps.',
    'definition' => 'Use ROW_NUMBER() OVER (PARTITION BY customer_id ORDER BY created_at DESC, id DESC) in a CTE/subquery and filter row number one outside it. Define null-date policy and supporting indexes, and test duplicate timestamps. The window result usually cannot be referenced in the same SELECT WHERE phase.',
    'overview' => 
    array (
      'summary' => 'Use ROW_NUMBER() OVER (PARTITION BY customer_id ORDER BY created_at DESC, id DESC) in a CTE/subquery and filter row number one outside it. Define null-date policy and supporting indexes, and test duplicate timestamps.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\' can violate the Window functions guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Window functions, apply it to the decision \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Window functions guarantees for \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'partition rank',
        'explanation' => 'For Window functions, explain partition rank with concrete evidence such as row_number, partition and connect that evidence to the decision \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'deterministic tie',
        'explanation' => 'For Window functions, explain deterministic tie with concrete evidence such as id, tie and connect that evidence to the decision \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'outer filter',
        'explanation' => 'For Window functions, explain outer filter with concrete evidence such as cte, subquery and connect that evidence to the decision \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'null tests',
        'explanation' => 'For Window functions, explain null tests with concrete evidence such as null, test and connect that evidence to the decision \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\', locate the first state or assumption that can violate the Window functions guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'The window result usually cannot be referenced in the same SELECT WHERE phase.',
          1 => 'Treat Window functions as a contract at the boundary raised by this question: Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Window functions from the scenario input through the decision point to the result for \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'partition rank: For Window functions, explain partition rank with concrete evidence such as row_number, partition and connect that evidence to the decision \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\'.',
          1 => 'deterministic tie: For Window functions, explain deterministic tie with concrete evidence such as id, tie and connect that evidence to the decision \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\'.',
          2 => 'outer filter: For Window functions, explain outer filter with concrete evidence such as cte, subquery and connect that evidence to the decision \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\'.',
          3 => 'null tests: For Window functions, explain null tests with concrete evidence such as null, test and connect that evidence to the decision \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\'.',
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
          0 => 'The team is implementing Window functions and must resolve this concrete requirement: Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking. Acceptance evidence covers partition rank, deterministic tie, outer filter, null tests, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Window functions decision answers \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\'.',
          1 => 'Decision: apply the Window functions rule at the component that owns the invariant.',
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
          0 => 'The Window functions implementation answers \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\' without proving partition rank. The result can appear correct while null tests remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Window functions design for \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Window functions for \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify partition rank with a focused assertion, state query, log, metric, or reproducible operational check for Window functions.',
          1 => 'Verify deterministic tie with a focused assertion, state query, log, metric, or reproducible operational check for Window functions.',
          2 => 'Verify outer filter with a focused assertion, state query, log, metric, or reproducible operational check for Window functions.',
          3 => 'Verify null tests with a focused assertion, state query, log, metric, or reproducible operational check for Window functions.',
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
        'title' => 'partition rank',
        'description' => 'For Window functions, explain partition rank with concrete evidence such as row_number, partition and connect that evidence to the decision \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\'.',
      ),
      1 => 
      array (
        'title' => 'deterministic tie',
        'description' => 'For Window functions, explain deterministic tie with concrete evidence such as id, tie and connect that evidence to the decision \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\'.',
      ),
      2 => 
      array (
        'title' => 'outer filter',
        'description' => 'For Window functions, explain outer filter with concrete evidence such as cte, subquery and connect that evidence to the decision \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\'.',
      ),
      3 => 
      array (
        'title' => 'null tests',
        'description' => 'For Window functions, explain null tests with concrete evidence such as null, test and connect that evidence to the decision \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Window functions decision',
      'scenario' => 'The team is implementing Window functions and must resolve this concrete requirement: Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking. Acceptance evidence covers partition rank, deterministic tie, outer filter, null tests, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.',
      'decision' => 'Use ROW_NUMBER() OVER (PARTITION BY customer_id ORDER BY created_at DESC, id DESC) in a CTE/subquery and filter row number one outside it. Define null-date policy and supporting indexes, and test duplicate timestamps.',
      'outcome' => 'An observable result that satisfies the Window functions guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Window functions design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Window functions worked artifact',
        'purpose' => 'Inspect how the Window functions decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Window functions decision must protect.',
        ),
        'content' => 'Decision: Window functions
Question: Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.
Required guarantee: Use ROW_NUMBER() OVER (PARTITION BY customer_id ORDER BY created_at DESC, id DESC) in a CTE/subquery and filter row number one outside it. Define null-date policy and supporting indexes, and test duplicate timestamps.
Failure to prevent: The Window functions implementation answers \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\' without proving partition rank. The result can appear correct while null tests remains unverified, leaving the exact failure named by the question undetected.
Evidence: partition rank; deterministic tie; outer filter; null tests',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Window functions.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Window functions guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Window functions implementation answers \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\' without proving partition rank. The result can appear correct while null tests remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Window functions result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Window functions and must resolve this concrete requirement: Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking. Acceptance evidence covers partition rank, deterministic tie, outer filter, null tests, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Window functions implementation answers \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\' without proving partition rank. The result can appear correct while null tests remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify partition rank with a focused assertion, state query, log, metric, or reproducible operational check for Window functions.',
        1 => 'Verify deterministic tie with a focused assertion, state query, log, metric, or reproducible operational check for Window functions.',
        2 => 'Verify outer filter with a focused assertion, state query, log, metric, or reproducible operational check for Window functions.',
        3 => 'Verify null tests with a focused assertion, state query, log, metric, or reproducible operational check for Window functions.',
      ),
      'verification' => 
      array (
        0 => 'Verify partition rank with a focused assertion, state query, log, metric, or reproducible operational check for Window functions.',
        1 => 'Verify deterministic tie with a focused assertion, state query, log, metric, or reproducible operational check for Window functions.',
        2 => 'Verify outer filter with a focused assertion, state query, log, metric, or reproducible operational check for Window functions.',
        3 => 'Verify null tests with a focused assertion, state query, log, metric, or reproducible operational check for Window functions.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Window functions provide when answering \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\'?',
        'answer' => 'Use ROW_NUMBER() OVER (PARTITION BY customer_id ORDER BY created_at DESC, id DESC) in a CTE/subquery and filter row number one outside it. Define null-date policy and supporting indexes, and test duplicate timestamps. The window result usually cannot be referenced in the same SELECT WHERE phase.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Window functions decisions and evidence must be traced for \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\'?',
        'answer' => 'partition rank: For Window functions, explain partition rank with concrete evidence such as row_number, partition and connect that evidence to the decision \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\'. deterministic tie: For Window functions, explain deterministic tie with concrete evidence such as id, tie and connect that evidence to the decision \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\'. outer filter: For Window functions, explain outer filter with concrete evidence such as cte, subquery and connect that evidence to the decision \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\'. null tests: For Window functions, explain null tests with concrete evidence such as null, test and connect that evidence to the decision \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Window functions to resolve \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\'?',
        'answer' => 'The team is implementing Window functions and must resolve this concrete requirement: Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking. Acceptance evidence covers partition rank, deterministic tie, outer filter, null tests, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Window functions while answering \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\', and which evidence confirms recovery?',
        'answer' => 'The Window functions implementation answers \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\' without proving partition rank. The result can appear correct while null tests remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Window functions',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Window functions guarantee with the simplest alternative that could answer \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Window functions, trade off partition rank against implementation complexity and the cost of proving its evidence in production for \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\'.',
          1 => 'For Window functions, trade off deterministic tie against implementation complexity and the cost of proving its evidence in production for \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\'.',
          2 => 'For Window functions, trade off outer filter against implementation complexity and the cost of proving its evidence in production for \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\'.',
          3 => 'For Window functions, trade off null tests against implementation complexity and the cost of proving its evidence in production for \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\'.',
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
        'term' => 'partition rank',
        'definition' => 'For Window functions, explain partition rank with concrete evidence such as row_number, partition and connect that evidence to the decision \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\'. Evidence vocabulary: row_number, partition.',
      ),
      1 => 
      array (
        'term' => 'deterministic tie',
        'definition' => 'For Window functions, explain deterministic tie with concrete evidence such as id, tie and connect that evidence to the decision \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\'. Evidence vocabulary: id, tie.',
      ),
      2 => 
      array (
        'term' => 'outer filter',
        'definition' => 'For Window functions, explain outer filter with concrete evidence such as cte, subquery and connect that evidence to the decision \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\'. Evidence vocabulary: cte, subquery.',
      ),
      3 => 
      array (
        'term' => 'null tests',
        'definition' => 'For Window functions, explain null tests with concrete evidence such as null, test and connect that evidence to the decision \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\'. Evidence vocabulary: null, test.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Window functions provide when answering \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\'?',
        'answer' => 'Use ROW_NUMBER() OVER (PARTITION BY customer_id ORDER BY created_at DESC, id DESC) in a CTE/subquery and filter row number one outside it. Define null-date policy and supporting indexes, and test duplicate timestamps. The window result usually cannot be referenced in the same SELECT WHERE phase.',
      ),
      1 => 
      array (
        'question' => 'Which Window functions decisions and evidence must be traced for \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\'?',
        'answer' => 'partition rank: For Window functions, explain partition rank with concrete evidence such as row_number, partition and connect that evidence to the decision \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\'. deterministic tie: For Window functions, explain deterministic tie with concrete evidence such as id, tie and connect that evidence to the decision \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\'. outer filter: For Window functions, explain outer filter with concrete evidence such as cte, subquery and connect that evidence to the decision \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\'. null tests: For Window functions, explain null tests with concrete evidence such as null, test and connect that evidence to the decision \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Window functions to resolve \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\'?',
        'answer' => 'The team is implementing Window functions and must resolve this concrete requirement: Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking. Acceptance evidence covers partition rank, deterministic tie, outer filter, null tests, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Window functions while answering \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\', and which evidence confirms recovery?',
        'answer' => 'The Window functions implementation answers \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\' without proving partition rank. The result can appear correct while null tests remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Window functions and must resolve this concrete requirement: Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking. Acceptance evidence covers partition rank, deterministic tie, outer filter, null tests, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Use ROW_NUMBER() OVER (PARTITION BY customer_id ORDER BY created_at DESC, id DESC) in a CTE/subquery and filter row number one outside it. Define null-date policy and supporting indexes, and test duplicate timestamps.',
        'constraints' => 'The Window functions implementation answers \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\' without proving partition rank. The result can appear correct while null tests remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Window functions implementation answers \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\' without proving partition rank. The result can appear correct while null tests remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Window functions guarantee no longer holds for the scenario.',
        'prevention' => 'Verify partition rank with a focused assertion, state query, log, metric, or reproducible operational check for Window functions.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify null tests with a focused assertion, state query, log, metric, or reproducible operational check for Window functions.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Window functions when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Window functions when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify partition rank with a focused assertion, state query, log, metric, or reproducible operational check for Window functions.',
      1 => 'Verify deterministic tie with a focused assertion, state query, log, metric, or reproducible operational check for Window functions.',
      2 => 'Verify outer filter with a focused assertion, state query, log, metric, or reproducible operational check for Window functions.',
      3 => 'Verify null tests with a focused assertion, state query, log, metric, or reproducible operational check for Window functions.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'partition rank',
      'description' => 'For Window functions, explain partition rank with concrete evidence such as row_number, partition and connect that evidence to the decision \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\'.',
      'terms' => 
      array (
        0 => 'row_number',
        1 => 'partition',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'row_number',
        ),
        1 => 
        array (
          0 => 'partition',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'deterministic tie',
      'description' => 'For Window functions, explain deterministic tie with concrete evidence such as id, tie and connect that evidence to the decision \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\'.',
      'terms' => 
      array (
        0 => 'id',
        1 => 'tie',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'id',
        ),
        1 => 
        array (
          0 => 'tie',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'outer filter',
      'description' => 'For Window functions, explain outer filter with concrete evidence such as cte, subquery and connect that evidence to the decision \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\'.',
      'terms' => 
      array (
        0 => 'cte',
        1 => 'subquery',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'cte',
        ),
        1 => 
        array (
          0 => 'subquery',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'null tests',
      'description' => 'For Window functions, explain null tests with concrete evidence such as null, test and connect that evidence to the decision \'Return the newest record per customer while retaining all columns. Explain ROW_NUMBER and deterministic tie-breaking.\'.',
      'terms' => 
      array (
        0 => 'null',
        1 => 'test',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'null',
        ),
        1 => 
        array (
          0 => 'test',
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
