<?php

return array (
  'legacyKey' => '5-1',
  'slug' => 'composite-indexes-1',
  'title' => 'Composite indexes',
  'position' => 1,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Composite indexes, apply it to the decision \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Inspect EXPLAIN or EXPLAIN ANALYZE with production-like data. Consider (tenant_id, status, created_at) for equality filters followed by ordering.

The core idea
Compare examined rows and latency, account for selectivity and alternative queries, and balance read gains against write and storage cost.

Treat Composite indexes as a contract at the boundary raised by this question: A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Composite indexes from the scenario input through the decision point to the result for \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Composite indexes and must resolve this concrete requirement: A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index? Acceptance evidence covers EXPLAIN, composite order, measure/selectivity, write cost, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Composite indexes decision answers \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Composite indexes implementation answers \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\' without proving EXPLAIN. The result can appear correct while write cost remains unverified, leaving the exact failure named by the question undetected.

Correct the Composite indexes design for \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Composite indexes for \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Inspect EXPLAIN or EXPLAIN ANALYZE with production-like data. Consider (tenant_id, status, created_at) for equality filters followed by ordering.',
    'practical_example' => 'The team is implementing Composite indexes and must resolve this concrete requirement: A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index? Acceptance evidence covers EXPLAIN, composite order, measure/selectivity, write cost, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index? Answer requirements: address EXPLAIN; composite order; measure/selectivity; write cost. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Inspect EXPLAIN or EXPLAIN ANALYZE with production-like data. Consider (tenant_id, status, created_at) for equality filters followed by ordering. Compare examined rows and latency, account for selectivity and alternative queries, and balance read gains against write and storage cost. Inspect EXPLAIN or EXPLAIN ANALYZE with production-like data. Consider (tenant_id, status, created_at) for equality filters followed by ordering. The main failure to prevent is: The Composite indexes implementation answers \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\' without proving EXPLAIN. The result can appear correct while write cost remains unverified, leaving the exact failure named by the question undetected. Verify EXPLAIN with a focused assertion, state query, log, metric, or reproducible operational check for Composite indexes.',
    'code' => NULL,
    'reference_solution' => 'Inspect EXPLAIN or EXPLAIN ANALYZE with production-like data. Consider (tenant_id, status, created_at) for equality filters followed by ordering. Compare examined rows and latency, account for selectivity and alternative queries, and balance read gains against write and storage cost. Inspect EXPLAIN or EXPLAIN ANALYZE with production-like data. Consider (tenant_id, status, created_at) for equality filters followed by ordering. The main failure to prevent is: The Composite indexes implementation answers \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\' without proving EXPLAIN. The result can appear correct while write cost remains unverified, leaving the exact failure named by the question undetected. Verify EXPLAIN with a focused assertion, state query, log, metric, or reproducible operational check for Composite indexes.',
    'common_mistake' => 'The Composite indexes implementation answers \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\' without proving EXPLAIN. The result can appear correct while write cost remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Composite indexes implementation answers \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\' without proving EXPLAIN. The result can appear correct while write cost remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'composite',
      1 => 'indexes',
      2 => 'explain',
      3 => 'tenant_id',
      4 => 'selectivity',
      5 => 'measure',
      6 => 'write',
      7 => 'storage',
    ),
    'brief' => 'Inspect EXPLAIN or EXPLAIN ANALYZE with production-like data. Consider (tenant_id, status, created_at) for equality filters followed by ordering.',
    'definition' => 'Inspect EXPLAIN or EXPLAIN ANALYZE with production-like data. Consider (tenant_id, status, created_at) for equality filters followed by ordering. Compare examined rows and latency, account for selectivity and alternative queries, and balance read gains against write and storage cost.',
    'overview' => 
    array (
      'summary' => 'Inspect EXPLAIN or EXPLAIN ANALYZE with production-like data. Consider (tenant_id, status, created_at) for equality filters followed by ordering.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\' can violate the Composite indexes guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Composite indexes, apply it to the decision \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Composite indexes guarantees for \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'EXPLAIN',
        'explanation' => 'For Composite indexes, explain EXPLAIN with concrete evidence such as explain and connect that evidence to the decision \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'composite order',
        'explanation' => 'For Composite indexes, explain composite order with concrete evidence such as tenant_id, composite and connect that evidence to the decision \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'measure/selectivity',
        'explanation' => 'For Composite indexes, explain measure/selectivity with concrete evidence such as selectivity, measure and connect that evidence to the decision \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'write cost',
        'explanation' => 'For Composite indexes, explain write cost with concrete evidence such as write, storage and connect that evidence to the decision \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\', locate the first state or assumption that can violate the Composite indexes guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Compare examined rows and latency, account for selectivity and alternative queries, and balance read gains against write and storage cost.',
          1 => 'Treat Composite indexes as a contract at the boundary raised by this question: A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Composite indexes from the scenario input through the decision point to the result for \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'EXPLAIN: For Composite indexes, explain EXPLAIN with concrete evidence such as explain and connect that evidence to the decision \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\'.',
          1 => 'composite order: For Composite indexes, explain composite order with concrete evidence such as tenant_id, composite and connect that evidence to the decision \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\'.',
          2 => 'measure/selectivity: For Composite indexes, explain measure/selectivity with concrete evidence such as selectivity, measure and connect that evidence to the decision \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\'.',
          3 => 'write cost: For Composite indexes, explain write cost with concrete evidence such as write, storage and connect that evidence to the decision \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\'.',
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
          0 => 'The team is implementing Composite indexes and must resolve this concrete requirement: A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index? Acceptance evidence covers EXPLAIN, composite order, measure/selectivity, write cost, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Composite indexes decision answers \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\'.',
          1 => 'Decision: apply the Composite indexes rule at the component that owns the invariant.',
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
          0 => 'The Composite indexes implementation answers \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\' without proving EXPLAIN. The result can appear correct while write cost remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Composite indexes design for \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Composite indexes for \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify EXPLAIN with a focused assertion, state query, log, metric, or reproducible operational check for Composite indexes.',
          1 => 'Verify composite order with a focused assertion, state query, log, metric, or reproducible operational check for Composite indexes.',
          2 => 'Verify measure/selectivity with a focused assertion, state query, log, metric, or reproducible operational check for Composite indexes.',
          3 => 'Verify write cost with a focused assertion, state query, log, metric, or reproducible operational check for Composite indexes.',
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
        'title' => 'EXPLAIN',
        'description' => 'For Composite indexes, explain EXPLAIN with concrete evidence such as explain and connect that evidence to the decision \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\'.',
      ),
      1 => 
      array (
        'title' => 'composite order',
        'description' => 'For Composite indexes, explain composite order with concrete evidence such as tenant_id, composite and connect that evidence to the decision \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\'.',
      ),
      2 => 
      array (
        'title' => 'measure/selectivity',
        'description' => 'For Composite indexes, explain measure/selectivity with concrete evidence such as selectivity, measure and connect that evidence to the decision \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\'.',
      ),
      3 => 
      array (
        'title' => 'write cost',
        'description' => 'For Composite indexes, explain write cost with concrete evidence such as write, storage and connect that evidence to the decision \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Composite indexes decision',
      'scenario' => 'The team is implementing Composite indexes and must resolve this concrete requirement: A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index? Acceptance evidence covers EXPLAIN, composite order, measure/selectivity, write cost, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?',
      'decision' => 'Inspect EXPLAIN or EXPLAIN ANALYZE with production-like data. Consider (tenant_id, status, created_at) for equality filters followed by ordering.',
      'outcome' => 'An observable result that satisfies the Composite indexes guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Composite indexes design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Composite indexes worked artifact',
        'purpose' => 'Inspect how the Composite indexes decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Composite indexes decision must protect.',
        ),
        'content' => 'Decision: Composite indexes
Question: A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?
Required guarantee: Inspect EXPLAIN or EXPLAIN ANALYZE with production-like data. Consider (tenant_id, status, created_at) for equality filters followed by ordering.
Failure to prevent: The Composite indexes implementation answers \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\' without proving EXPLAIN. The result can appear correct while write cost remains unverified, leaving the exact failure named by the question undetected.
Evidence: EXPLAIN; composite order; measure/selectivity; write cost',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Composite indexes.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Composite indexes guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Composite indexes implementation answers \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\' without proving EXPLAIN. The result can appear correct while write cost remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Composite indexes result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Composite indexes and must resolve this concrete requirement: A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index? Acceptance evidence covers EXPLAIN, composite order, measure/selectivity, write cost, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Composite indexes implementation answers \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\' without proving EXPLAIN. The result can appear correct while write cost remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify EXPLAIN with a focused assertion, state query, log, metric, or reproducible operational check for Composite indexes.',
        1 => 'Verify composite order with a focused assertion, state query, log, metric, or reproducible operational check for Composite indexes.',
        2 => 'Verify measure/selectivity with a focused assertion, state query, log, metric, or reproducible operational check for Composite indexes.',
        3 => 'Verify write cost with a focused assertion, state query, log, metric, or reproducible operational check for Composite indexes.',
      ),
      'verification' => 
      array (
        0 => 'Verify EXPLAIN with a focused assertion, state query, log, metric, or reproducible operational check for Composite indexes.',
        1 => 'Verify composite order with a focused assertion, state query, log, metric, or reproducible operational check for Composite indexes.',
        2 => 'Verify measure/selectivity with a focused assertion, state query, log, metric, or reproducible operational check for Composite indexes.',
        3 => 'Verify write cost with a focused assertion, state query, log, metric, or reproducible operational check for Composite indexes.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Composite indexes provide when answering \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\'?',
        'answer' => 'Inspect EXPLAIN or EXPLAIN ANALYZE with production-like data. Consider (tenant_id, status, created_at) for equality filters followed by ordering. Compare examined rows and latency, account for selectivity and alternative queries, and balance read gains against write and storage cost.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Composite indexes decisions and evidence must be traced for \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\'?',
        'answer' => 'EXPLAIN: For Composite indexes, explain EXPLAIN with concrete evidence such as explain and connect that evidence to the decision \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\'. composite order: For Composite indexes, explain composite order with concrete evidence such as tenant_id, composite and connect that evidence to the decision \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\'. measure/selectivity: For Composite indexes, explain measure/selectivity with concrete evidence such as selectivity, measure and connect that evidence to the decision \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\'. write cost: For Composite indexes, explain write cost with concrete evidence such as write, storage and connect that evidence to the decision \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Composite indexes to resolve \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\'?',
        'answer' => 'The team is implementing Composite indexes and must resolve this concrete requirement: A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index? Acceptance evidence covers EXPLAIN, composite order, measure/selectivity, write cost, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Composite indexes while answering \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\', and which evidence confirms recovery?',
        'answer' => 'The Composite indexes implementation answers \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\' without proving EXPLAIN. The result can appear correct while write cost remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Composite indexes',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Composite indexes guarantee with the simplest alternative that could answer \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Composite indexes, trade off EXPLAIN against implementation complexity and the cost of proving its evidence in production for \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\'.',
          1 => 'For Composite indexes, trade off composite order against implementation complexity and the cost of proving its evidence in production for \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\'.',
          2 => 'For Composite indexes, trade off measure/selectivity against implementation complexity and the cost of proving its evidence in production for \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\'.',
          3 => 'For Composite indexes, trade off write cost against implementation complexity and the cost of proving its evidence in production for \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\'.',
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
        'term' => 'EXPLAIN',
        'definition' => 'For Composite indexes, explain EXPLAIN with concrete evidence such as explain and connect that evidence to the decision \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\'. Evidence vocabulary: explain.',
      ),
      1 => 
      array (
        'term' => 'composite order',
        'definition' => 'For Composite indexes, explain composite order with concrete evidence such as tenant_id, composite and connect that evidence to the decision \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\'. Evidence vocabulary: tenant_id, composite.',
      ),
      2 => 
      array (
        'term' => 'measure/selectivity',
        'definition' => 'For Composite indexes, explain measure/selectivity with concrete evidence such as selectivity, measure and connect that evidence to the decision \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\'. Evidence vocabulary: selectivity, measure.',
      ),
      3 => 
      array (
        'term' => 'write cost',
        'definition' => 'For Composite indexes, explain write cost with concrete evidence such as write, storage and connect that evidence to the decision \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\'. Evidence vocabulary: write, storage.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Composite indexes provide when answering \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\'?',
        'answer' => 'Inspect EXPLAIN or EXPLAIN ANALYZE with production-like data. Consider (tenant_id, status, created_at) for equality filters followed by ordering. Compare examined rows and latency, account for selectivity and alternative queries, and balance read gains against write and storage cost.',
      ),
      1 => 
      array (
        'question' => 'Which Composite indexes decisions and evidence must be traced for \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\'?',
        'answer' => 'EXPLAIN: For Composite indexes, explain EXPLAIN with concrete evidence such as explain and connect that evidence to the decision \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\'. composite order: For Composite indexes, explain composite order with concrete evidence such as tenant_id, composite and connect that evidence to the decision \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\'. measure/selectivity: For Composite indexes, explain measure/selectivity with concrete evidence such as selectivity, measure and connect that evidence to the decision \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\'. write cost: For Composite indexes, explain write cost with concrete evidence such as write, storage and connect that evidence to the decision \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Composite indexes to resolve \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\'?',
        'answer' => 'The team is implementing Composite indexes and must resolve this concrete requirement: A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index? Acceptance evidence covers EXPLAIN, composite order, measure/selectivity, write cost, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Composite indexes while answering \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\', and which evidence confirms recovery?',
        'answer' => 'The Composite indexes implementation answers \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\' without proving EXPLAIN. The result can appear correct while write cost remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Composite indexes and must resolve this concrete requirement: A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index? Acceptance evidence covers EXPLAIN, composite order, measure/selectivity, write cost, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Inspect EXPLAIN or EXPLAIN ANALYZE with production-like data. Consider (tenant_id, status, created_at) for equality filters followed by ordering.',
        'constraints' => 'The Composite indexes implementation answers \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\' without proving EXPLAIN. The result can appear correct while write cost remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Composite indexes implementation answers \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\' without proving EXPLAIN. The result can appear correct while write cost remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Composite indexes guarantee no longer holds for the scenario.',
        'prevention' => 'Verify EXPLAIN with a focused assertion, state query, log, metric, or reproducible operational check for Composite indexes.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify write cost with a focused assertion, state query, log, metric, or reproducible operational check for Composite indexes.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Composite indexes when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Composite indexes when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify EXPLAIN with a focused assertion, state query, log, metric, or reproducible operational check for Composite indexes.',
      1 => 'Verify composite order with a focused assertion, state query, log, metric, or reproducible operational check for Composite indexes.',
      2 => 'Verify measure/selectivity with a focused assertion, state query, log, metric, or reproducible operational check for Composite indexes.',
      3 => 'Verify write cost with a focused assertion, state query, log, metric, or reproducible operational check for Composite indexes.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'EXPLAIN',
      'description' => 'For Composite indexes, explain EXPLAIN with concrete evidence such as explain and connect that evidence to the decision \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\'.',
      'terms' => 
      array (
        0 => 'explain',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'explain',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'composite order',
      'description' => 'For Composite indexes, explain composite order with concrete evidence such as tenant_id, composite and connect that evidence to the decision \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\'.',
      'terms' => 
      array (
        0 => 'tenant_id',
        1 => 'composite',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'tenant_id',
        ),
        1 => 
        array (
          0 => 'composite',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'measure/selectivity',
      'description' => 'For Composite indexes, explain measure/selectivity with concrete evidence such as selectivity, measure and connect that evidence to the decision \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\'.',
      'terms' => 
      array (
        0 => 'selectivity',
        1 => 'measure',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'selectivity',
        ),
        1 => 
        array (
          0 => 'measure',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'write cost',
      'description' => 'For Composite indexes, explain write cost with concrete evidence such as write, storage and connect that evidence to the decision \'A query filters tenant_id and status, then sorts by created_at. How do you evaluate an index?\'.',
      'terms' => 
      array (
        0 => 'write',
        1 => 'storage',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'write',
        ),
        1 => 
        array (
          0 => 'storage',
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
