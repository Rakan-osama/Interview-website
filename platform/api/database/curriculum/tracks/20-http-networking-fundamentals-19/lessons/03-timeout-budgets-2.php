<?php

return array (
  'legacyKey' => '19-2',
  'slug' => 'timeout-budgets-2',
  'title' => 'Timeout budgets',
  'position' => 2,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Timeout budgets, apply it to the decision \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Start from an end-to-end deadline, allocate connection/read budgets and cap retries inside it. Parallelize independent calls when safe, cancel or abandon work appropriately and use fallback/circuit-breaking where justified.

The core idea
Observe upstream and proxy timeouts and test latency spikes; increasing timeouts is not a capacity fix.

Treat Timeout budgets as a contract at the boundary raised by this question: A request calls three services and each gets a 30-second timeout. What is wrong with that design? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Timeout budgets from the scenario input through the decision point to the result for \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Timeout budgets and must resolve this concrete requirement: A request calls three services and each gets a 30-second timeout. What is wrong with that design? Acceptance evidence covers deadline budget, bounded retries, parallel fallback, observability, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Timeout budgets decision answers \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Timeout budgets implementation answers \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\' without proving deadline budget. The result can appear correct while observability remains unverified, leaving the exact failure named by the question undetected.

Correct the Timeout budgets design for \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Timeout budgets for \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Start from an end-to-end deadline, allocate connection/read budgets and cap retries inside it. Parallelize independent calls when safe, cancel or abandon work appropriately and use fallback/circuit-breaking where justified.',
    'practical_example' => 'The team is implementing Timeout budgets and must resolve this concrete requirement: A request calls three services and each gets a 30-second timeout. What is wrong with that design? Acceptance evidence covers deadline budget, bounded retries, parallel fallback, observability, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'A request calls three services and each gets a 30-second timeout. What is wrong with that design? Answer requirements: address deadline budget; bounded retries; parallel fallback; observability. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Start from an end-to-end deadline, allocate connection/read budgets and cap retries inside it. Parallelize independent calls when safe, cancel or abandon work appropriately and use fallback/circuit-breaking where justified. Observe upstream and proxy timeouts and test latency spikes; increasing timeouts is not a capacity fix. Start from an end-to-end deadline, allocate connection/read budgets and cap retries inside it. Parallelize independent calls when safe, cancel or abandon work appropriately and use fallback/circuit-breaking where justified. The main failure to prevent is: The Timeout budgets implementation answers \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\' without proving deadline budget. The result can appear correct while observability remains unverified, leaving the exact failure named by the question undetected. Verify deadline budget with a focused assertion, state query, log, metric, or reproducible operational check for Timeout budgets.',
    'code' => NULL,
    'reference_solution' => 'Start from an end-to-end deadline, allocate connection/read budgets and cap retries inside it. Parallelize independent calls when safe, cancel or abandon work appropriately and use fallback/circuit-breaking where justified. Observe upstream and proxy timeouts and test latency spikes; increasing timeouts is not a capacity fix. Start from an end-to-end deadline, allocate connection/read budgets and cap retries inside it. Parallelize independent calls when safe, cancel or abandon work appropriately and use fallback/circuit-breaking where justified. The main failure to prevent is: The Timeout budgets implementation answers \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\' without proving deadline budget. The result can appear correct while observability remains unverified, leaving the exact failure named by the question undetected. Verify deadline budget with a focused assertion, state query, log, metric, or reproducible operational check for Timeout budgets.',
    'common_mistake' => 'The Timeout budgets implementation answers \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\' without proving deadline budget. The result can appear correct while observability remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Timeout budgets implementation answers \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\' without proving deadline budget. The result can appear correct while observability remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'timeout',
      1 => 'budgets',
      2 => 'deadline',
      3 => 'budget',
      4 => 'retry',
      5 => 'retries',
      6 => 'parallel',
      7 => 'fallback',
      8 => 'proxy',
      9 => 'monitor',
    ),
    'brief' => 'Start from an end-to-end deadline, allocate connection/read budgets and cap retries inside it. Parallelize independent calls when safe, cancel or abandon work appropriately and use fallback/circuit-breaking where justified.',
    'definition' => 'Start from an end-to-end deadline, allocate connection/read budgets and cap retries inside it. Parallelize independent calls when safe, cancel or abandon work appropriately and use fallback/circuit-breaking where justified. Observe upstream and proxy timeouts and test latency spikes; increasing timeouts is not a capacity fix.',
    'overview' => 
    array (
      'summary' => 'Start from an end-to-end deadline, allocate connection/read budgets and cap retries inside it. Parallelize independent calls when safe, cancel or abandon work appropriately and use fallback/circuit-breaking where justified.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\' can violate the Timeout budgets guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Timeout budgets, apply it to the decision \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Timeout budgets guarantees for \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'deadline budget',
        'explanation' => 'For Timeout budgets, explain deadline budget with concrete evidence such as deadline, budget and connect that evidence to the decision \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'bounded retries',
        'explanation' => 'For Timeout budgets, explain bounded retries with concrete evidence such as retry, retries and connect that evidence to the decision \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'parallel fallback',
        'explanation' => 'For Timeout budgets, explain parallel fallback with concrete evidence such as parallel, fallback and connect that evidence to the decision \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'observability',
        'explanation' => 'For Timeout budgets, explain observability with concrete evidence such as proxy, monitor and connect that evidence to the decision \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\', locate the first state or assumption that can violate the Timeout budgets guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Observe upstream and proxy timeouts and test latency spikes; increasing timeouts is not a capacity fix.',
          1 => 'Treat Timeout budgets as a contract at the boundary raised by this question: A request calls three services and each gets a 30-second timeout. What is wrong with that design? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Timeout budgets from the scenario input through the decision point to the result for \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'deadline budget: For Timeout budgets, explain deadline budget with concrete evidence such as deadline, budget and connect that evidence to the decision \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\'.',
          1 => 'bounded retries: For Timeout budgets, explain bounded retries with concrete evidence such as retry, retries and connect that evidence to the decision \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\'.',
          2 => 'parallel fallback: For Timeout budgets, explain parallel fallback with concrete evidence such as parallel, fallback and connect that evidence to the decision \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\'.',
          3 => 'observability: For Timeout budgets, explain observability with concrete evidence such as proxy, monitor and connect that evidence to the decision \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\'.',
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
          0 => 'The team is implementing Timeout budgets and must resolve this concrete requirement: A request calls three services and each gets a 30-second timeout. What is wrong with that design? Acceptance evidence covers deadline budget, bounded retries, parallel fallback, observability, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Timeout budgets decision answers \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\'.',
          1 => 'Decision: apply the Timeout budgets rule at the component that owns the invariant.',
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
          0 => 'The Timeout budgets implementation answers \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\' without proving deadline budget. The result can appear correct while observability remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Timeout budgets design for \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Timeout budgets for \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify deadline budget with a focused assertion, state query, log, metric, or reproducible operational check for Timeout budgets.',
          1 => 'Verify bounded retries with a focused assertion, state query, log, metric, or reproducible operational check for Timeout budgets.',
          2 => 'Verify parallel fallback with a focused assertion, state query, log, metric, or reproducible operational check for Timeout budgets.',
          3 => 'Verify observability with a focused assertion, state query, log, metric, or reproducible operational check for Timeout budgets.',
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
        'title' => 'deadline budget',
        'description' => 'For Timeout budgets, explain deadline budget with concrete evidence such as deadline, budget and connect that evidence to the decision \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\'.',
      ),
      1 => 
      array (
        'title' => 'bounded retries',
        'description' => 'For Timeout budgets, explain bounded retries with concrete evidence such as retry, retries and connect that evidence to the decision \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\'.',
      ),
      2 => 
      array (
        'title' => 'parallel fallback',
        'description' => 'For Timeout budgets, explain parallel fallback with concrete evidence such as parallel, fallback and connect that evidence to the decision \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\'.',
      ),
      3 => 
      array (
        'title' => 'observability',
        'description' => 'For Timeout budgets, explain observability with concrete evidence such as proxy, monitor and connect that evidence to the decision \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Timeout budgets decision',
      'scenario' => 'The team is implementing Timeout budgets and must resolve this concrete requirement: A request calls three services and each gets a 30-second timeout. What is wrong with that design? Acceptance evidence covers deadline budget, bounded retries, parallel fallback, observability, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'A request calls three services and each gets a 30-second timeout. What is wrong with that design?',
      'decision' => 'Start from an end-to-end deadline, allocate connection/read budgets and cap retries inside it. Parallelize independent calls when safe, cancel or abandon work appropriately and use fallback/circuit-breaking where justified.',
      'outcome' => 'An observable result that satisfies the Timeout budgets guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Timeout budgets design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Timeout budgets worked artifact',
        'purpose' => 'Inspect how the Timeout budgets decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Timeout budgets decision must protect.',
        ),
        'content' => 'Decision: Timeout budgets
Question: A request calls three services and each gets a 30-second timeout. What is wrong with that design?
Required guarantee: Start from an end-to-end deadline, allocate connection/read budgets and cap retries inside it. Parallelize independent calls when safe, cancel or abandon work appropriately and use fallback/circuit-breaking where justified.
Failure to prevent: The Timeout budgets implementation answers \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\' without proving deadline budget. The result can appear correct while observability remains unverified, leaving the exact failure named by the question undetected.
Evidence: deadline budget; bounded retries; parallel fallback; observability',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Timeout budgets.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Timeout budgets guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Timeout budgets implementation answers \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\' without proving deadline budget. The result can appear correct while observability remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Timeout budgets result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Timeout budgets and must resolve this concrete requirement: A request calls three services and each gets a 30-second timeout. What is wrong with that design? Acceptance evidence covers deadline budget, bounded retries, parallel fallback, observability, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Timeout budgets implementation answers \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\' without proving deadline budget. The result can appear correct while observability remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify deadline budget with a focused assertion, state query, log, metric, or reproducible operational check for Timeout budgets.',
        1 => 'Verify bounded retries with a focused assertion, state query, log, metric, or reproducible operational check for Timeout budgets.',
        2 => 'Verify parallel fallback with a focused assertion, state query, log, metric, or reproducible operational check for Timeout budgets.',
        3 => 'Verify observability with a focused assertion, state query, log, metric, or reproducible operational check for Timeout budgets.',
      ),
      'verification' => 
      array (
        0 => 'Verify deadline budget with a focused assertion, state query, log, metric, or reproducible operational check for Timeout budgets.',
        1 => 'Verify bounded retries with a focused assertion, state query, log, metric, or reproducible operational check for Timeout budgets.',
        2 => 'Verify parallel fallback with a focused assertion, state query, log, metric, or reproducible operational check for Timeout budgets.',
        3 => 'Verify observability with a focused assertion, state query, log, metric, or reproducible operational check for Timeout budgets.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Timeout budgets provide when answering \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\'?',
        'answer' => 'Start from an end-to-end deadline, allocate connection/read budgets and cap retries inside it. Parallelize independent calls when safe, cancel or abandon work appropriately and use fallback/circuit-breaking where justified. Observe upstream and proxy timeouts and test latency spikes; increasing timeouts is not a capacity fix.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Timeout budgets decisions and evidence must be traced for \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\'?',
        'answer' => 'deadline budget: For Timeout budgets, explain deadline budget with concrete evidence such as deadline, budget and connect that evidence to the decision \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\'. bounded retries: For Timeout budgets, explain bounded retries with concrete evidence such as retry, retries and connect that evidence to the decision \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\'. parallel fallback: For Timeout budgets, explain parallel fallback with concrete evidence such as parallel, fallback and connect that evidence to the decision \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\'. observability: For Timeout budgets, explain observability with concrete evidence such as proxy, monitor and connect that evidence to the decision \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Timeout budgets to resolve \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\'?',
        'answer' => 'The team is implementing Timeout budgets and must resolve this concrete requirement: A request calls three services and each gets a 30-second timeout. What is wrong with that design? Acceptance evidence covers deadline budget, bounded retries, parallel fallback, observability, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Timeout budgets while answering \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\', and which evidence confirms recovery?',
        'answer' => 'The Timeout budgets implementation answers \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\' without proving deadline budget. The result can appear correct while observability remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Timeout budgets',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Timeout budgets guarantee with the simplest alternative that could answer \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Timeout budgets, trade off deadline budget against implementation complexity and the cost of proving its evidence in production for \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\'.',
          1 => 'For Timeout budgets, trade off bounded retries against implementation complexity and the cost of proving its evidence in production for \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\'.',
          2 => 'For Timeout budgets, trade off parallel fallback against implementation complexity and the cost of proving its evidence in production for \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\'.',
          3 => 'For Timeout budgets, trade off observability against implementation complexity and the cost of proving its evidence in production for \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\'.',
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
        'term' => 'deadline budget',
        'definition' => 'For Timeout budgets, explain deadline budget with concrete evidence such as deadline, budget and connect that evidence to the decision \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\'. Evidence vocabulary: deadline, budget.',
      ),
      1 => 
      array (
        'term' => 'bounded retries',
        'definition' => 'For Timeout budgets, explain bounded retries with concrete evidence such as retry, retries and connect that evidence to the decision \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\'. Evidence vocabulary: retry, retries.',
      ),
      2 => 
      array (
        'term' => 'parallel fallback',
        'definition' => 'For Timeout budgets, explain parallel fallback with concrete evidence such as parallel, fallback and connect that evidence to the decision \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\'. Evidence vocabulary: parallel, fallback.',
      ),
      3 => 
      array (
        'term' => 'observability',
        'definition' => 'For Timeout budgets, explain observability with concrete evidence such as proxy, monitor and connect that evidence to the decision \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\'. Evidence vocabulary: proxy, monitor.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Timeout budgets provide when answering \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\'?',
        'answer' => 'Start from an end-to-end deadline, allocate connection/read budgets and cap retries inside it. Parallelize independent calls when safe, cancel or abandon work appropriately and use fallback/circuit-breaking where justified. Observe upstream and proxy timeouts and test latency spikes; increasing timeouts is not a capacity fix.',
      ),
      1 => 
      array (
        'question' => 'Which Timeout budgets decisions and evidence must be traced for \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\'?',
        'answer' => 'deadline budget: For Timeout budgets, explain deadline budget with concrete evidence such as deadline, budget and connect that evidence to the decision \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\'. bounded retries: For Timeout budgets, explain bounded retries with concrete evidence such as retry, retries and connect that evidence to the decision \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\'. parallel fallback: For Timeout budgets, explain parallel fallback with concrete evidence such as parallel, fallback and connect that evidence to the decision \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\'. observability: For Timeout budgets, explain observability with concrete evidence such as proxy, monitor and connect that evidence to the decision \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Timeout budgets to resolve \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\'?',
        'answer' => 'The team is implementing Timeout budgets and must resolve this concrete requirement: A request calls three services and each gets a 30-second timeout. What is wrong with that design? Acceptance evidence covers deadline budget, bounded retries, parallel fallback, observability, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Timeout budgets while answering \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\', and which evidence confirms recovery?',
        'answer' => 'The Timeout budgets implementation answers \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\' without proving deadline budget. The result can appear correct while observability remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Timeout budgets and must resolve this concrete requirement: A request calls three services and each gets a 30-second timeout. What is wrong with that design? Acceptance evidence covers deadline budget, bounded retries, parallel fallback, observability, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Start from an end-to-end deadline, allocate connection/read budgets and cap retries inside it. Parallelize independent calls when safe, cancel or abandon work appropriately and use fallback/circuit-breaking where justified.',
        'constraints' => 'The Timeout budgets implementation answers \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\' without proving deadline budget. The result can appear correct while observability remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Timeout budgets implementation answers \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\' without proving deadline budget. The result can appear correct while observability remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Timeout budgets guarantee no longer holds for the scenario.',
        'prevention' => 'Verify deadline budget with a focused assertion, state query, log, metric, or reproducible operational check for Timeout budgets.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify observability with a focused assertion, state query, log, metric, or reproducible operational check for Timeout budgets.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Timeout budgets when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Timeout budgets when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify deadline budget with a focused assertion, state query, log, metric, or reproducible operational check for Timeout budgets.',
      1 => 'Verify bounded retries with a focused assertion, state query, log, metric, or reproducible operational check for Timeout budgets.',
      2 => 'Verify parallel fallback with a focused assertion, state query, log, metric, or reproducible operational check for Timeout budgets.',
      3 => 'Verify observability with a focused assertion, state query, log, metric, or reproducible operational check for Timeout budgets.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'deadline budget',
      'description' => 'For Timeout budgets, explain deadline budget with concrete evidence such as deadline, budget and connect that evidence to the decision \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\'.',
      'terms' => 
      array (
        0 => 'deadline',
        1 => 'budget',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'deadline',
        ),
        1 => 
        array (
          0 => 'budget',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'bounded retries',
      'description' => 'For Timeout budgets, explain bounded retries with concrete evidence such as retry, retries and connect that evidence to the decision \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\'.',
      'terms' => 
      array (
        0 => 'retry',
        1 => 'retries',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'retry',
        ),
        1 => 
        array (
          0 => 'retries',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'parallel fallback',
      'description' => 'For Timeout budgets, explain parallel fallback with concrete evidence such as parallel, fallback and connect that evidence to the decision \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\'.',
      'terms' => 
      array (
        0 => 'parallel',
        1 => 'fallback',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'parallel',
        ),
        1 => 
        array (
          0 => 'fallback',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'observability',
      'description' => 'For Timeout budgets, explain observability with concrete evidence such as proxy, monitor and connect that evidence to the decision \'A request calls three services and each gets a 30-second timeout. What is wrong with that design?\'.',
      'terms' => 
      array (
        0 => 'proxy',
        1 => 'monitor',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'proxy',
        ),
        1 => 
        array (
          0 => 'monitor',
        ),
      ),
      'weight' => 1,
    ),
  ),
  'sourceKeys' => 
  array (
    0 => 'http-semantics',
    1 => 'google-sre',
    2 => 'software-engineering-google',
  ),
);
