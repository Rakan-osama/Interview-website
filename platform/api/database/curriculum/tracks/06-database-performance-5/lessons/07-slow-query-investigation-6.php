<?php

return array (
  'legacyKey' => '5-6',
  'slug' => 'slow-query-investigation-6',
  'title' => 'Slow query investigation',
  'position' => 6,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Slow query investigation, apply it to the decision \'An endpoint is slow even though query count is low. What would you measure before changing code?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Break down p95 latency into database, network, application and serialization time. Inspect slow query plans, rows scanned, result size, index use and lock waits on representative data.

The core idea
Measure memory and external calls, change one bottleneck at a time and compare before/after metrics.

Treat Slow query investigation as a contract at the boundary raised by this question: An endpoint is slow even though query count is low. What would you measure before changing code? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Slow query investigation from the scenario input through the decision point to the result for \'An endpoint is slow even though query count is low. What would you measure before changing code?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Slow query investigation and must resolve this concrete requirement: An endpoint is slow even though query count is low. What would you measure before changing code? Acceptance evidence covers latency breakdown, query plan, lock rows, before after, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Slow query investigation decision answers \'An endpoint is slow even though query count is low. What would you measure before changing code?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Slow query investigation implementation answers \'An endpoint is slow even though query count is low. What would you measure before changing code?\' without proving latency breakdown. The result can appear correct while before after remains unverified, leaving the exact failure named by the question undetected.

Correct the Slow query investigation design for \'An endpoint is slow even though query count is low. What would you measure before changing code?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Slow query investigation for \'An endpoint is slow even though query count is low. What would you measure before changing code?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Break down p95 latency into database, network, application and serialization time. Inspect slow query plans, rows scanned, result size, index use and lock waits on representative data.',
    'practical_example' => 'The team is implementing Slow query investigation and must resolve this concrete requirement: An endpoint is slow even though query count is low. What would you measure before changing code? Acceptance evidence covers latency breakdown, query plan, lock rows, before after, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'An endpoint is slow even though query count is low. What would you measure before changing code? Answer requirements: address latency breakdown; query plan; lock rows; before after. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Break down p95 latency into database, network, application and serialization time. Inspect slow query plans, rows scanned, result size, index use and lock waits on representative data. Measure memory and external calls, change one bottleneck at a time and compare before/after metrics. Break down p95 latency into database, network, application and serialization time. Inspect slow query plans, rows scanned, result size, index use and lock waits on representative data. The main failure to prevent is: The Slow query investigation implementation answers \'An endpoint is slow even though query count is low. What would you measure before changing code?\' without proving latency breakdown. The result can appear correct while before after remains unverified, leaving the exact failure named by the question undetected. Verify latency breakdown with a focused assertion, state query, log, metric, or reproducible operational check for Slow query investigation.',
    'code' => NULL,
    'reference_solution' => 'Break down p95 latency into database, network, application and serialization time. Inspect slow query plans, rows scanned, result size, index use and lock waits on representative data. Measure memory and external calls, change one bottleneck at a time and compare before/after metrics. Break down p95 latency into database, network, application and serialization time. Inspect slow query plans, rows scanned, result size, index use and lock waits on representative data. The main failure to prevent is: The Slow query investigation implementation answers \'An endpoint is slow even though query count is low. What would you measure before changing code?\' without proving latency breakdown. The result can appear correct while before after remains unverified, leaving the exact failure named by the question undetected. Verify latency breakdown with a focused assertion, state query, log, metric, or reproducible operational check for Slow query investigation.',
    'common_mistake' => 'The Slow query investigation implementation answers \'An endpoint is slow even though query count is low. What would you measure before changing code?\' without proving latency breakdown. The result can appear correct while before after remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Slow query investigation implementation answers \'An endpoint is slow even though query count is low. What would you measure before changing code?\' without proving latency breakdown. The result can appear correct while before after remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'slow',
      1 => 'query',
      2 => 'investigation',
      3 => 'p95',
      4 => 'latency',
      5 => 'explain',
      6 => 'plan',
      7 => 'lock',
      8 => 'scan',
      9 => 'measure',
      10 => 'before',
    ),
    'brief' => 'Break down p95 latency into database, network, application and serialization time. Inspect slow query plans, rows scanned, result size, index use and lock waits on representative data.',
    'definition' => 'Break down p95 latency into database, network, application and serialization time. Inspect slow query plans, rows scanned, result size, index use and lock waits on representative data. Measure memory and external calls, change one bottleneck at a time and compare before/after metrics.',
    'overview' => 
    array (
      'summary' => 'Break down p95 latency into database, network, application and serialization time. Inspect slow query plans, rows scanned, result size, index use and lock waits on representative data.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'An endpoint is slow even though query count is low. What would you measure before changing code?\' can violate the Slow query investigation guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Slow query investigation, apply it to the decision \'An endpoint is slow even though query count is low. What would you measure before changing code?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Slow query investigation guarantees for \'An endpoint is slow even though query count is low. What would you measure before changing code?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'latency breakdown',
        'explanation' => 'For Slow query investigation, explain latency breakdown with concrete evidence such as p95, latency and connect that evidence to the decision \'An endpoint is slow even though query count is low. What would you measure before changing code?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'query plan',
        'explanation' => 'For Slow query investigation, explain query plan with concrete evidence such as explain, plan and connect that evidence to the decision \'An endpoint is slow even though query count is low. What would you measure before changing code?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'lock rows',
        'explanation' => 'For Slow query investigation, explain lock rows with concrete evidence such as lock, scan and connect that evidence to the decision \'An endpoint is slow even though query count is low. What would you measure before changing code?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'before after',
        'explanation' => 'For Slow query investigation, explain before after with concrete evidence such as measure, before and connect that evidence to the decision \'An endpoint is slow even though query count is low. What would you measure before changing code?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'An endpoint is slow even though query count is low. What would you measure before changing code?\', locate the first state or assumption that can violate the Slow query investigation guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Measure memory and external calls, change one bottleneck at a time and compare before/after metrics.',
          1 => 'Treat Slow query investigation as a contract at the boundary raised by this question: An endpoint is slow even though query count is low. What would you measure before changing code? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Slow query investigation from the scenario input through the decision point to the result for \'An endpoint is slow even though query count is low. What would you measure before changing code?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'latency breakdown: For Slow query investigation, explain latency breakdown with concrete evidence such as p95, latency and connect that evidence to the decision \'An endpoint is slow even though query count is low. What would you measure before changing code?\'.',
          1 => 'query plan: For Slow query investigation, explain query plan with concrete evidence such as explain, plan and connect that evidence to the decision \'An endpoint is slow even though query count is low. What would you measure before changing code?\'.',
          2 => 'lock rows: For Slow query investigation, explain lock rows with concrete evidence such as lock, scan and connect that evidence to the decision \'An endpoint is slow even though query count is low. What would you measure before changing code?\'.',
          3 => 'before after: For Slow query investigation, explain before after with concrete evidence such as measure, before and connect that evidence to the decision \'An endpoint is slow even though query count is low. What would you measure before changing code?\'.',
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
          0 => 'The team is implementing Slow query investigation and must resolve this concrete requirement: An endpoint is slow even though query count is low. What would you measure before changing code? Acceptance evidence covers latency breakdown, query plan, lock rows, before after, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Slow query investigation decision answers \'An endpoint is slow even though query count is low. What would you measure before changing code?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'An endpoint is slow even though query count is low. What would you measure before changing code?\'.',
          1 => 'Decision: apply the Slow query investigation rule at the component that owns the invariant.',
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
          0 => 'The Slow query investigation implementation answers \'An endpoint is slow even though query count is low. What would you measure before changing code?\' without proving latency breakdown. The result can appear correct while before after remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Slow query investigation design for \'An endpoint is slow even though query count is low. What would you measure before changing code?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Slow query investigation for \'An endpoint is slow even though query count is low. What would you measure before changing code?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify latency breakdown with a focused assertion, state query, log, metric, or reproducible operational check for Slow query investigation.',
          1 => 'Verify query plan with a focused assertion, state query, log, metric, or reproducible operational check for Slow query investigation.',
          2 => 'Verify lock rows with a focused assertion, state query, log, metric, or reproducible operational check for Slow query investigation.',
          3 => 'Verify before after with a focused assertion, state query, log, metric, or reproducible operational check for Slow query investigation.',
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
        'title' => 'latency breakdown',
        'description' => 'For Slow query investigation, explain latency breakdown with concrete evidence such as p95, latency and connect that evidence to the decision \'An endpoint is slow even though query count is low. What would you measure before changing code?\'.',
      ),
      1 => 
      array (
        'title' => 'query plan',
        'description' => 'For Slow query investigation, explain query plan with concrete evidence such as explain, plan and connect that evidence to the decision \'An endpoint is slow even though query count is low. What would you measure before changing code?\'.',
      ),
      2 => 
      array (
        'title' => 'lock rows',
        'description' => 'For Slow query investigation, explain lock rows with concrete evidence such as lock, scan and connect that evidence to the decision \'An endpoint is slow even though query count is low. What would you measure before changing code?\'.',
      ),
      3 => 
      array (
        'title' => 'before after',
        'description' => 'For Slow query investigation, explain before after with concrete evidence such as measure, before and connect that evidence to the decision \'An endpoint is slow even though query count is low. What would you measure before changing code?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Slow query investigation decision',
      'scenario' => 'The team is implementing Slow query investigation and must resolve this concrete requirement: An endpoint is slow even though query count is low. What would you measure before changing code? Acceptance evidence covers latency breakdown, query plan, lock rows, before after, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'An endpoint is slow even though query count is low. What would you measure before changing code?',
      'decision' => 'Break down p95 latency into database, network, application and serialization time. Inspect slow query plans, rows scanned, result size, index use and lock waits on representative data.',
      'outcome' => 'An observable result that satisfies the Slow query investigation guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Slow query investigation design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Slow query investigation worked artifact',
        'purpose' => 'Inspect how the Slow query investigation decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Slow query investigation decision must protect.',
        ),
        'content' => 'Decision: Slow query investigation
Question: An endpoint is slow even though query count is low. What would you measure before changing code?
Required guarantee: Break down p95 latency into database, network, application and serialization time. Inspect slow query plans, rows scanned, result size, index use and lock waits on representative data.
Failure to prevent: The Slow query investigation implementation answers \'An endpoint is slow even though query count is low. What would you measure before changing code?\' without proving latency breakdown. The result can appear correct while before after remains unverified, leaving the exact failure named by the question undetected.
Evidence: latency breakdown; query plan; lock rows; before after',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Slow query investigation.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Slow query investigation guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Slow query investigation implementation answers \'An endpoint is slow even though query count is low. What would you measure before changing code?\' without proving latency breakdown. The result can appear correct while before after remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Slow query investigation result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Slow query investigation and must resolve this concrete requirement: An endpoint is slow even though query count is low. What would you measure before changing code? Acceptance evidence covers latency breakdown, query plan, lock rows, before after, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Slow query investigation implementation answers \'An endpoint is slow even though query count is low. What would you measure before changing code?\' without proving latency breakdown. The result can appear correct while before after remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify latency breakdown with a focused assertion, state query, log, metric, or reproducible operational check for Slow query investigation.',
        1 => 'Verify query plan with a focused assertion, state query, log, metric, or reproducible operational check for Slow query investigation.',
        2 => 'Verify lock rows with a focused assertion, state query, log, metric, or reproducible operational check for Slow query investigation.',
        3 => 'Verify before after with a focused assertion, state query, log, metric, or reproducible operational check for Slow query investigation.',
      ),
      'verification' => 
      array (
        0 => 'Verify latency breakdown with a focused assertion, state query, log, metric, or reproducible operational check for Slow query investigation.',
        1 => 'Verify query plan with a focused assertion, state query, log, metric, or reproducible operational check for Slow query investigation.',
        2 => 'Verify lock rows with a focused assertion, state query, log, metric, or reproducible operational check for Slow query investigation.',
        3 => 'Verify before after with a focused assertion, state query, log, metric, or reproducible operational check for Slow query investigation.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Slow query investigation provide when answering \'An endpoint is slow even though query count is low. What would you measure before changing code?\'?',
        'answer' => 'Break down p95 latency into database, network, application and serialization time. Inspect slow query plans, rows scanned, result size, index use and lock waits on representative data. Measure memory and external calls, change one bottleneck at a time and compare before/after metrics.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Slow query investigation decisions and evidence must be traced for \'An endpoint is slow even though query count is low. What would you measure before changing code?\'?',
        'answer' => 'latency breakdown: For Slow query investigation, explain latency breakdown with concrete evidence such as p95, latency and connect that evidence to the decision \'An endpoint is slow even though query count is low. What would you measure before changing code?\'. query plan: For Slow query investigation, explain query plan with concrete evidence such as explain, plan and connect that evidence to the decision \'An endpoint is slow even though query count is low. What would you measure before changing code?\'. lock rows: For Slow query investigation, explain lock rows with concrete evidence such as lock, scan and connect that evidence to the decision \'An endpoint is slow even though query count is low. What would you measure before changing code?\'. before after: For Slow query investigation, explain before after with concrete evidence such as measure, before and connect that evidence to the decision \'An endpoint is slow even though query count is low. What would you measure before changing code?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Slow query investigation to resolve \'An endpoint is slow even though query count is low. What would you measure before changing code?\'?',
        'answer' => 'The team is implementing Slow query investigation and must resolve this concrete requirement: An endpoint is slow even though query count is low. What would you measure before changing code? Acceptance evidence covers latency breakdown, query plan, lock rows, before after, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Slow query investigation while answering \'An endpoint is slow even though query count is low. What would you measure before changing code?\', and which evidence confirms recovery?',
        'answer' => 'The Slow query investigation implementation answers \'An endpoint is slow even though query count is low. What would you measure before changing code?\' without proving latency breakdown. The result can appear correct while before after remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Slow query investigation',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Slow query investigation guarantee with the simplest alternative that could answer \'An endpoint is slow even though query count is low. What would you measure before changing code?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Slow query investigation, trade off latency breakdown against implementation complexity and the cost of proving its evidence in production for \'An endpoint is slow even though query count is low. What would you measure before changing code?\'.',
          1 => 'For Slow query investigation, trade off query plan against implementation complexity and the cost of proving its evidence in production for \'An endpoint is slow even though query count is low. What would you measure before changing code?\'.',
          2 => 'For Slow query investigation, trade off lock rows against implementation complexity and the cost of proving its evidence in production for \'An endpoint is slow even though query count is low. What would you measure before changing code?\'.',
          3 => 'For Slow query investigation, trade off before after against implementation complexity and the cost of proving its evidence in production for \'An endpoint is slow even though query count is low. What would you measure before changing code?\'.',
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
        'term' => 'latency breakdown',
        'definition' => 'For Slow query investigation, explain latency breakdown with concrete evidence such as p95, latency and connect that evidence to the decision \'An endpoint is slow even though query count is low. What would you measure before changing code?\'. Evidence vocabulary: p95, latency.',
      ),
      1 => 
      array (
        'term' => 'query plan',
        'definition' => 'For Slow query investigation, explain query plan with concrete evidence such as explain, plan and connect that evidence to the decision \'An endpoint is slow even though query count is low. What would you measure before changing code?\'. Evidence vocabulary: explain, plan.',
      ),
      2 => 
      array (
        'term' => 'lock rows',
        'definition' => 'For Slow query investigation, explain lock rows with concrete evidence such as lock, scan and connect that evidence to the decision \'An endpoint is slow even though query count is low. What would you measure before changing code?\'. Evidence vocabulary: lock, scan.',
      ),
      3 => 
      array (
        'term' => 'before after',
        'definition' => 'For Slow query investigation, explain before after with concrete evidence such as measure, before and connect that evidence to the decision \'An endpoint is slow even though query count is low. What would you measure before changing code?\'. Evidence vocabulary: measure, before.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Slow query investigation provide when answering \'An endpoint is slow even though query count is low. What would you measure before changing code?\'?',
        'answer' => 'Break down p95 latency into database, network, application and serialization time. Inspect slow query plans, rows scanned, result size, index use and lock waits on representative data. Measure memory and external calls, change one bottleneck at a time and compare before/after metrics.',
      ),
      1 => 
      array (
        'question' => 'Which Slow query investigation decisions and evidence must be traced for \'An endpoint is slow even though query count is low. What would you measure before changing code?\'?',
        'answer' => 'latency breakdown: For Slow query investigation, explain latency breakdown with concrete evidence such as p95, latency and connect that evidence to the decision \'An endpoint is slow even though query count is low. What would you measure before changing code?\'. query plan: For Slow query investigation, explain query plan with concrete evidence such as explain, plan and connect that evidence to the decision \'An endpoint is slow even though query count is low. What would you measure before changing code?\'. lock rows: For Slow query investigation, explain lock rows with concrete evidence such as lock, scan and connect that evidence to the decision \'An endpoint is slow even though query count is low. What would you measure before changing code?\'. before after: For Slow query investigation, explain before after with concrete evidence such as measure, before and connect that evidence to the decision \'An endpoint is slow even though query count is low. What would you measure before changing code?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Slow query investigation to resolve \'An endpoint is slow even though query count is low. What would you measure before changing code?\'?',
        'answer' => 'The team is implementing Slow query investigation and must resolve this concrete requirement: An endpoint is slow even though query count is low. What would you measure before changing code? Acceptance evidence covers latency breakdown, query plan, lock rows, before after, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Slow query investigation while answering \'An endpoint is slow even though query count is low. What would you measure before changing code?\', and which evidence confirms recovery?',
        'answer' => 'The Slow query investigation implementation answers \'An endpoint is slow even though query count is low. What would you measure before changing code?\' without proving latency breakdown. The result can appear correct while before after remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Slow query investigation and must resolve this concrete requirement: An endpoint is slow even though query count is low. What would you measure before changing code? Acceptance evidence covers latency breakdown, query plan, lock rows, before after, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Break down p95 latency into database, network, application and serialization time. Inspect slow query plans, rows scanned, result size, index use and lock waits on representative data.',
        'constraints' => 'The Slow query investigation implementation answers \'An endpoint is slow even though query count is low. What would you measure before changing code?\' without proving latency breakdown. The result can appear correct while before after remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Slow query investigation implementation answers \'An endpoint is slow even though query count is low. What would you measure before changing code?\' without proving latency breakdown. The result can appear correct while before after remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Slow query investigation guarantee no longer holds for the scenario.',
        'prevention' => 'Verify latency breakdown with a focused assertion, state query, log, metric, or reproducible operational check for Slow query investigation.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify before after with a focused assertion, state query, log, metric, or reproducible operational check for Slow query investigation.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Slow query investigation when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Slow query investigation when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify latency breakdown with a focused assertion, state query, log, metric, or reproducible operational check for Slow query investigation.',
      1 => 'Verify query plan with a focused assertion, state query, log, metric, or reproducible operational check for Slow query investigation.',
      2 => 'Verify lock rows with a focused assertion, state query, log, metric, or reproducible operational check for Slow query investigation.',
      3 => 'Verify before after with a focused assertion, state query, log, metric, or reproducible operational check for Slow query investigation.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'latency breakdown',
      'description' => 'For Slow query investigation, explain latency breakdown with concrete evidence such as p95, latency and connect that evidence to the decision \'An endpoint is slow even though query count is low. What would you measure before changing code?\'.',
      'terms' => 
      array (
        0 => 'p95',
        1 => 'latency',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'p95',
        ),
        1 => 
        array (
          0 => 'latency',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'query plan',
      'description' => 'For Slow query investigation, explain query plan with concrete evidence such as explain, plan and connect that evidence to the decision \'An endpoint is slow even though query count is low. What would you measure before changing code?\'.',
      'terms' => 
      array (
        0 => 'explain',
        1 => 'plan',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'explain',
        ),
        1 => 
        array (
          0 => 'plan',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'lock rows',
      'description' => 'For Slow query investigation, explain lock rows with concrete evidence such as lock, scan and connect that evidence to the decision \'An endpoint is slow even though query count is low. What would you measure before changing code?\'.',
      'terms' => 
      array (
        0 => 'lock',
        1 => 'scan',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'lock',
        ),
        1 => 
        array (
          0 => 'scan',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'before after',
      'description' => 'For Slow query investigation, explain before after with concrete evidence such as measure, before and connect that evidence to the decision \'An endpoint is slow even though query count is low. What would you measure before changing code?\'.',
      'terms' => 
      array (
        0 => 'measure',
        1 => 'before',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'measure',
        ),
        1 => 
        array (
          0 => 'before',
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
