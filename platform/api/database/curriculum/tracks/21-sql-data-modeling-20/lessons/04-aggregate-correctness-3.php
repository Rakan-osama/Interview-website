<?php

return array (
  'legacyKey' => '20-3',
  'slug' => 'aggregate-correctness-3',
  'title' => 'Aggregate correctness',
  'position' => 3,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Aggregate correctness, apply it to the decision \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Inspect cardinalities and define the result grain. Pre-aggregate items and payments by order in separate subqueries/CTEs before joining, or use separate targeted queries.

The core idea
Validate totals against independent fixtures with multiple children; SUM(DISTINCT amount) can wrongly collapse equal legitimate amounts.

Treat Aggregate correctness as a contract at the boundary raised by this question: A join from orders to items and payments doubles the sales total. How do you diagnose and fix it? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Aggregate correctness from the scenario input through the decision point to the result for \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Aggregate correctness and must resolve this concrete requirement: A join from orders to items and payments doubles the sales total. How do you diagnose and fix it? Acceptance evidence covers fanout, grain, preaggregate, distinct warning, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Aggregate correctness decision answers \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Aggregate correctness implementation answers \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\' without proving fanout. The result can appear correct while distinct warning remains unverified, leaving the exact failure named by the question undetected.

Correct the Aggregate correctness design for \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Aggregate correctness for \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Inspect cardinalities and define the result grain. Pre-aggregate items and payments by order in separate subqueries/CTEs before joining, or use separate targeted queries.',
    'practical_example' => 'The team is implementing Aggregate correctness and must resolve this concrete requirement: A join from orders to items and payments doubles the sales total. How do you diagnose and fix it? Acceptance evidence covers fanout, grain, preaggregate, distinct warning, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it? Answer requirements: address fanout; grain; preaggregate; distinct warning. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Inspect cardinalities and define the result grain. Pre-aggregate items and payments by order in separate subqueries/CTEs before joining, or use separate targeted queries. Validate totals against independent fixtures with multiple children; SUM(DISTINCT amount) can wrongly collapse equal legitimate amounts. Inspect cardinalities and define the result grain. Pre-aggregate items and payments by order in separate subqueries/CTEs before joining, or use separate targeted queries. The main failure to prevent is: The Aggregate correctness implementation answers \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\' without proving fanout. The result can appear correct while distinct warning remains unverified, leaving the exact failure named by the question undetected. Verify fanout with a focused assertion, state query, log, metric, or reproducible operational check for Aggregate correctness.',
    'code' => NULL,
    'reference_solution' => 'Inspect cardinalities and define the result grain. Pre-aggregate items and payments by order in separate subqueries/CTEs before joining, or use separate targeted queries. Validate totals against independent fixtures with multiple children; SUM(DISTINCT amount) can wrongly collapse equal legitimate amounts. Inspect cardinalities and define the result grain. Pre-aggregate items and payments by order in separate subqueries/CTEs before joining, or use separate targeted queries. The main failure to prevent is: The Aggregate correctness implementation answers \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\' without proving fanout. The result can appear correct while distinct warning remains unverified, leaving the exact failure named by the question undetected. Verify fanout with a focused assertion, state query, log, metric, or reproducible operational check for Aggregate correctness.',
    'common_mistake' => 'The Aggregate correctness implementation answers \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\' without proving fanout. The result can appear correct while distinct warning remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Aggregate correctness implementation answers \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\' without proving fanout. The result can appear correct while distinct warning remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'aggregate',
      1 => 'correctness',
      2 => 'fan',
      3 => 'cardinal',
      4 => 'grain',
      5 => 'order',
      6 => 'subquer',
      7 => 'cte',
      8 => 'distinct',
    ),
    'brief' => 'Inspect cardinalities and define the result grain. Pre-aggregate items and payments by order in separate subqueries/CTEs before joining, or use separate targeted queries.',
    'definition' => 'Inspect cardinalities and define the result grain. Pre-aggregate items and payments by order in separate subqueries/CTEs before joining, or use separate targeted queries. Validate totals against independent fixtures with multiple children; SUM(DISTINCT amount) can wrongly collapse equal legitimate amounts.',
    'overview' => 
    array (
      'summary' => 'Inspect cardinalities and define the result grain. Pre-aggregate items and payments by order in separate subqueries/CTEs before joining, or use separate targeted queries.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\' can violate the Aggregate correctness guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Aggregate correctness, apply it to the decision \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Aggregate correctness guarantees for \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'fanout',
        'explanation' => 'For Aggregate correctness, explain fanout with concrete evidence such as fan, cardinal and connect that evidence to the decision \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'grain',
        'explanation' => 'For Aggregate correctness, explain grain with concrete evidence such as grain, order and connect that evidence to the decision \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'preaggregate',
        'explanation' => 'For Aggregate correctness, explain preaggregate with concrete evidence such as aggregate, subquer, cte and connect that evidence to the decision \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'distinct warning',
        'explanation' => 'For Aggregate correctness, explain distinct warning with concrete evidence such as distinct and connect that evidence to the decision \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\', locate the first state or assumption that can violate the Aggregate correctness guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Validate totals against independent fixtures with multiple children; SUM(DISTINCT amount) can wrongly collapse equal legitimate amounts.',
          1 => 'Treat Aggregate correctness as a contract at the boundary raised by this question: A join from orders to items and payments doubles the sales total. How do you diagnose and fix it? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Aggregate correctness from the scenario input through the decision point to the result for \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'fanout: For Aggregate correctness, explain fanout with concrete evidence such as fan, cardinal and connect that evidence to the decision \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\'.',
          1 => 'grain: For Aggregate correctness, explain grain with concrete evidence such as grain, order and connect that evidence to the decision \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\'.',
          2 => 'preaggregate: For Aggregate correctness, explain preaggregate with concrete evidence such as aggregate, subquer, cte and connect that evidence to the decision \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\'.',
          3 => 'distinct warning: For Aggregate correctness, explain distinct warning with concrete evidence such as distinct and connect that evidence to the decision \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\'.',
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
          0 => 'The team is implementing Aggregate correctness and must resolve this concrete requirement: A join from orders to items and payments doubles the sales total. How do you diagnose and fix it? Acceptance evidence covers fanout, grain, preaggregate, distinct warning, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Aggregate correctness decision answers \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\'.',
          1 => 'Decision: apply the Aggregate correctness rule at the component that owns the invariant.',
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
          0 => 'The Aggregate correctness implementation answers \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\' without proving fanout. The result can appear correct while distinct warning remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Aggregate correctness design for \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Aggregate correctness for \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify fanout with a focused assertion, state query, log, metric, or reproducible operational check for Aggregate correctness.',
          1 => 'Verify grain with a focused assertion, state query, log, metric, or reproducible operational check for Aggregate correctness.',
          2 => 'Verify preaggregate with a focused assertion, state query, log, metric, or reproducible operational check for Aggregate correctness.',
          3 => 'Verify distinct warning with a focused assertion, state query, log, metric, or reproducible operational check for Aggregate correctness.',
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
        'title' => 'fanout',
        'description' => 'For Aggregate correctness, explain fanout with concrete evidence such as fan, cardinal and connect that evidence to the decision \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\'.',
      ),
      1 => 
      array (
        'title' => 'grain',
        'description' => 'For Aggregate correctness, explain grain with concrete evidence such as grain, order and connect that evidence to the decision \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\'.',
      ),
      2 => 
      array (
        'title' => 'preaggregate',
        'description' => 'For Aggregate correctness, explain preaggregate with concrete evidence such as aggregate, subquer, cte and connect that evidence to the decision \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\'.',
      ),
      3 => 
      array (
        'title' => 'distinct warning',
        'description' => 'For Aggregate correctness, explain distinct warning with concrete evidence such as distinct and connect that evidence to the decision \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Aggregate correctness decision',
      'scenario' => 'The team is implementing Aggregate correctness and must resolve this concrete requirement: A join from orders to items and payments doubles the sales total. How do you diagnose and fix it? Acceptance evidence covers fanout, grain, preaggregate, distinct warning, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?',
      'decision' => 'Inspect cardinalities and define the result grain. Pre-aggregate items and payments by order in separate subqueries/CTEs before joining, or use separate targeted queries.',
      'outcome' => 'An observable result that satisfies the Aggregate correctness guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Aggregate correctness design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Aggregate correctness worked artifact',
        'purpose' => 'Inspect how the Aggregate correctness decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Aggregate correctness decision must protect.',
        ),
        'content' => 'Decision: Aggregate correctness
Question: A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?
Required guarantee: Inspect cardinalities and define the result grain. Pre-aggregate items and payments by order in separate subqueries/CTEs before joining, or use separate targeted queries.
Failure to prevent: The Aggregate correctness implementation answers \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\' without proving fanout. The result can appear correct while distinct warning remains unverified, leaving the exact failure named by the question undetected.
Evidence: fanout; grain; preaggregate; distinct warning',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Aggregate correctness.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Aggregate correctness guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Aggregate correctness implementation answers \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\' without proving fanout. The result can appear correct while distinct warning remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Aggregate correctness result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Aggregate correctness and must resolve this concrete requirement: A join from orders to items and payments doubles the sales total. How do you diagnose and fix it? Acceptance evidence covers fanout, grain, preaggregate, distinct warning, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Aggregate correctness implementation answers \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\' without proving fanout. The result can appear correct while distinct warning remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify fanout with a focused assertion, state query, log, metric, or reproducible operational check for Aggregate correctness.',
        1 => 'Verify grain with a focused assertion, state query, log, metric, or reproducible operational check for Aggregate correctness.',
        2 => 'Verify preaggregate with a focused assertion, state query, log, metric, or reproducible operational check for Aggregate correctness.',
        3 => 'Verify distinct warning with a focused assertion, state query, log, metric, or reproducible operational check for Aggregate correctness.',
      ),
      'verification' => 
      array (
        0 => 'Verify fanout with a focused assertion, state query, log, metric, or reproducible operational check for Aggregate correctness.',
        1 => 'Verify grain with a focused assertion, state query, log, metric, or reproducible operational check for Aggregate correctness.',
        2 => 'Verify preaggregate with a focused assertion, state query, log, metric, or reproducible operational check for Aggregate correctness.',
        3 => 'Verify distinct warning with a focused assertion, state query, log, metric, or reproducible operational check for Aggregate correctness.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Aggregate correctness provide when answering \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\'?',
        'answer' => 'Inspect cardinalities and define the result grain. Pre-aggregate items and payments by order in separate subqueries/CTEs before joining, or use separate targeted queries. Validate totals against independent fixtures with multiple children; SUM(DISTINCT amount) can wrongly collapse equal legitimate amounts.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Aggregate correctness decisions and evidence must be traced for \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\'?',
        'answer' => 'fanout: For Aggregate correctness, explain fanout with concrete evidence such as fan, cardinal and connect that evidence to the decision \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\'. grain: For Aggregate correctness, explain grain with concrete evidence such as grain, order and connect that evidence to the decision \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\'. preaggregate: For Aggregate correctness, explain preaggregate with concrete evidence such as aggregate, subquer, cte and connect that evidence to the decision \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\'. distinct warning: For Aggregate correctness, explain distinct warning with concrete evidence such as distinct and connect that evidence to the decision \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Aggregate correctness to resolve \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\'?',
        'answer' => 'The team is implementing Aggregate correctness and must resolve this concrete requirement: A join from orders to items and payments doubles the sales total. How do you diagnose and fix it? Acceptance evidence covers fanout, grain, preaggregate, distinct warning, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Aggregate correctness while answering \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\', and which evidence confirms recovery?',
        'answer' => 'The Aggregate correctness implementation answers \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\' without proving fanout. The result can appear correct while distinct warning remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Aggregate correctness',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Aggregate correctness guarantee with the simplest alternative that could answer \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Aggregate correctness, trade off fanout against implementation complexity and the cost of proving its evidence in production for \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\'.',
          1 => 'For Aggregate correctness, trade off grain against implementation complexity and the cost of proving its evidence in production for \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\'.',
          2 => 'For Aggregate correctness, trade off preaggregate against implementation complexity and the cost of proving its evidence in production for \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\'.',
          3 => 'For Aggregate correctness, trade off distinct warning against implementation complexity and the cost of proving its evidence in production for \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\'.',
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
        'term' => 'fanout',
        'definition' => 'For Aggregate correctness, explain fanout with concrete evidence such as fan, cardinal and connect that evidence to the decision \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\'. Evidence vocabulary: fan, cardinal.',
      ),
      1 => 
      array (
        'term' => 'grain',
        'definition' => 'For Aggregate correctness, explain grain with concrete evidence such as grain, order and connect that evidence to the decision \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\'. Evidence vocabulary: grain, order.',
      ),
      2 => 
      array (
        'term' => 'preaggregate',
        'definition' => 'For Aggregate correctness, explain preaggregate with concrete evidence such as aggregate, subquer, cte and connect that evidence to the decision \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\'. Evidence vocabulary: aggregate, subquer, cte.',
      ),
      3 => 
      array (
        'term' => 'distinct warning',
        'definition' => 'For Aggregate correctness, explain distinct warning with concrete evidence such as distinct and connect that evidence to the decision \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\'. Evidence vocabulary: distinct.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Aggregate correctness provide when answering \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\'?',
        'answer' => 'Inspect cardinalities and define the result grain. Pre-aggregate items and payments by order in separate subqueries/CTEs before joining, or use separate targeted queries. Validate totals against independent fixtures with multiple children; SUM(DISTINCT amount) can wrongly collapse equal legitimate amounts.',
      ),
      1 => 
      array (
        'question' => 'Which Aggregate correctness decisions and evidence must be traced for \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\'?',
        'answer' => 'fanout: For Aggregate correctness, explain fanout with concrete evidence such as fan, cardinal and connect that evidence to the decision \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\'. grain: For Aggregate correctness, explain grain with concrete evidence such as grain, order and connect that evidence to the decision \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\'. preaggregate: For Aggregate correctness, explain preaggregate with concrete evidence such as aggregate, subquer, cte and connect that evidence to the decision \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\'. distinct warning: For Aggregate correctness, explain distinct warning with concrete evidence such as distinct and connect that evidence to the decision \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Aggregate correctness to resolve \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\'?',
        'answer' => 'The team is implementing Aggregate correctness and must resolve this concrete requirement: A join from orders to items and payments doubles the sales total. How do you diagnose and fix it? Acceptance evidence covers fanout, grain, preaggregate, distinct warning, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Aggregate correctness while answering \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\', and which evidence confirms recovery?',
        'answer' => 'The Aggregate correctness implementation answers \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\' without proving fanout. The result can appear correct while distinct warning remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Aggregate correctness and must resolve this concrete requirement: A join from orders to items and payments doubles the sales total. How do you diagnose and fix it? Acceptance evidence covers fanout, grain, preaggregate, distinct warning, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Inspect cardinalities and define the result grain. Pre-aggregate items and payments by order in separate subqueries/CTEs before joining, or use separate targeted queries.',
        'constraints' => 'The Aggregate correctness implementation answers \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\' without proving fanout. The result can appear correct while distinct warning remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Aggregate correctness implementation answers \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\' without proving fanout. The result can appear correct while distinct warning remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Aggregate correctness guarantee no longer holds for the scenario.',
        'prevention' => 'Verify fanout with a focused assertion, state query, log, metric, or reproducible operational check for Aggregate correctness.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify distinct warning with a focused assertion, state query, log, metric, or reproducible operational check for Aggregate correctness.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Aggregate correctness when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Aggregate correctness when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify fanout with a focused assertion, state query, log, metric, or reproducible operational check for Aggregate correctness.',
      1 => 'Verify grain with a focused assertion, state query, log, metric, or reproducible operational check for Aggregate correctness.',
      2 => 'Verify preaggregate with a focused assertion, state query, log, metric, or reproducible operational check for Aggregate correctness.',
      3 => 'Verify distinct warning with a focused assertion, state query, log, metric, or reproducible operational check for Aggregate correctness.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'fanout',
      'description' => 'For Aggregate correctness, explain fanout with concrete evidence such as fan, cardinal and connect that evidence to the decision \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\'.',
      'terms' => 
      array (
        0 => 'fan',
        1 => 'cardinal',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'fan',
        ),
        1 => 
        array (
          0 => 'cardinal',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'grain',
      'description' => 'For Aggregate correctness, explain grain with concrete evidence such as grain, order and connect that evidence to the decision \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\'.',
      'terms' => 
      array (
        0 => 'grain',
        1 => 'order',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'grain',
        ),
        1 => 
        array (
          0 => 'order',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'preaggregate',
      'description' => 'For Aggregate correctness, explain preaggregate with concrete evidence such as aggregate, subquer, cte and connect that evidence to the decision \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\'.',
      'terms' => 
      array (
        0 => 'aggregate',
        1 => 'subquer',
        2 => 'cte',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'aggregate',
        ),
        1 => 
        array (
          0 => 'subquer',
        ),
        2 => 
        array (
          0 => 'cte',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'distinct warning',
      'description' => 'For Aggregate correctness, explain distinct warning with concrete evidence such as distinct and connect that evidence to the decision \'A join from orders to items and payments doubles the sales total. How do you diagnose and fix it?\'.',
      'terms' => 
      array (
        0 => 'distinct',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'distinct',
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
