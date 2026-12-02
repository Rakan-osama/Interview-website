<?php

return array (
  'legacyKey' => '36-3',
  'slug' => 'money-precision-and-rounding-3',
  'title' => 'Money precision and rounding',
  'position' => 3,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Money precision and rounding, apply it to the decision \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Carry currency and exact amount representation, define currency scale, rounding mode/stage and intermediate precision, and reject unsupported mixed-currency operations. Check numeric bounds and test tie rounding, refunds and zero-decimal currencies.

The core idea
Avoid floating equality or a hard-coded two-decimal assumption as the money model.

Treat Money precision and rounding as a contract at the boundary raised by this question: Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Money precision and rounding from the scenario input through the decision point to the result for \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Money precision and rounding and must resolve this concrete requirement: Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals? Acceptance evidence covers currency scale, rounding policy, bounds precision, edge tests, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Money precision and rounding decision answers \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Money precision and rounding implementation answers \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\' without proving currency scale. The result can appear correct while edge tests remains unverified, leaving the exact failure named by the question undetected.

Correct the Money precision and rounding design for \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Money precision and rounding for \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Carry currency and exact amount representation, define currency scale, rounding mode/stage and intermediate precision, and reject unsupported mixed-currency operations. Check numeric bounds and test tie rounding, refunds and zero-decimal currencies.',
    'practical_example' => 'The team is implementing Money precision and rounding and must resolve this concrete requirement: Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals? Acceptance evidence covers currency scale, rounding policy, bounds precision, edge tests, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals? Answer requirements: address currency scale; rounding policy; bounds precision; edge tests. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Carry currency and exact amount representation, define currency scale, rounding mode/stage and intermediate precision, and reject unsupported mixed-currency operations. Check numeric bounds and test tie rounding, refunds and zero-decimal currencies. Avoid floating equality or a hard-coded two-decimal assumption as the money model. Carry currency and exact amount representation, define currency scale, rounding mode/stage and intermediate precision, and reject unsupported mixed-currency operations. Check numeric bounds and test tie rounding, refunds and zero-decimal currencies. The main failure to prevent is: The Money precision and rounding implementation answers \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\' without proving currency scale. The result can appear correct while edge tests remains unverified, leaving the exact failure named by the question undetected. Verify currency scale with a focused assertion, state query, log, metric, or reproducible operational check for Money precision and rounding.',
    'code' => NULL,
    'reference_solution' => 'Carry currency and exact amount representation, define currency scale, rounding mode/stage and intermediate precision, and reject unsupported mixed-currency operations. Check numeric bounds and test tie rounding, refunds and zero-decimal currencies. Avoid floating equality or a hard-coded two-decimal assumption as the money model. Carry currency and exact amount representation, define currency scale, rounding mode/stage and intermediate precision, and reject unsupported mixed-currency operations. Check numeric bounds and test tie rounding, refunds and zero-decimal currencies. The main failure to prevent is: The Money precision and rounding implementation answers \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\' without proving currency scale. The result can appear correct while edge tests remains unverified, leaving the exact failure named by the question undetected. Verify currency scale with a focused assertion, state query, log, metric, or reproducible operational check for Money precision and rounding.',
    'common_mistake' => 'The Money precision and rounding implementation answers \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\' without proving currency scale. The result can appear correct while edge tests remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Money precision and rounding implementation answers \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\' without proving currency scale. The result can appear correct while edge tests remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'money',
      1 => 'precision',
      2 => 'and',
      3 => 'rounding',
      4 => 'currency',
      5 => 'scale',
      6 => 'round',
      7 => 'overflow',
      8 => 'test',
      9 => 'refund',
    ),
    'brief' => 'Carry currency and exact amount representation, define currency scale, rounding mode/stage and intermediate precision, and reject unsupported mixed-currency operations. Check numeric bounds and test tie rounding, refunds and zero-decimal currencies.',
    'definition' => 'Carry currency and exact amount representation, define currency scale, rounding mode/stage and intermediate precision, and reject unsupported mixed-currency operations. Check numeric bounds and test tie rounding, refunds and zero-decimal currencies. Avoid floating equality or a hard-coded two-decimal assumption as the money model.',
    'overview' => 
    array (
      'summary' => 'Carry currency and exact amount representation, define currency scale, rounding mode/stage and intermediate precision, and reject unsupported mixed-currency operations. Check numeric bounds and test tie rounding, refunds and zero-decimal currencies.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\' can violate the Money precision and rounding guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Money precision and rounding, apply it to the decision \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Money precision and rounding guarantees for \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'currency scale',
        'explanation' => 'For Money precision and rounding, explain currency scale with concrete evidence such as currency, scale and connect that evidence to the decision \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'rounding policy',
        'explanation' => 'For Money precision and rounding, explain rounding policy with concrete evidence such as round and connect that evidence to the decision \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'bounds precision',
        'explanation' => 'For Money precision and rounding, explain bounds precision with concrete evidence such as overflow, precision and connect that evidence to the decision \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'edge tests',
        'explanation' => 'For Money precision and rounding, explain edge tests with concrete evidence such as test, refund and connect that evidence to the decision \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\', locate the first state or assumption that can violate the Money precision and rounding guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Avoid floating equality or a hard-coded two-decimal assumption as the money model.',
          1 => 'Treat Money precision and rounding as a contract at the boundary raised by this question: Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Money precision and rounding from the scenario input through the decision point to the result for \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'currency scale: For Money precision and rounding, explain currency scale with concrete evidence such as currency, scale and connect that evidence to the decision \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\'.',
          1 => 'rounding policy: For Money precision and rounding, explain rounding policy with concrete evidence such as round and connect that evidence to the decision \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\'.',
          2 => 'bounds precision: For Money precision and rounding, explain bounds precision with concrete evidence such as overflow, precision and connect that evidence to the decision \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\'.',
          3 => 'edge tests: For Money precision and rounding, explain edge tests with concrete evidence such as test, refund and connect that evidence to the decision \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\'.',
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
          0 => 'The team is implementing Money precision and rounding and must resolve this concrete requirement: Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals? Acceptance evidence covers currency scale, rounding policy, bounds precision, edge tests, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Money precision and rounding decision answers \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\'.',
          1 => 'Decision: apply the Money precision and rounding rule at the component that owns the invariant.',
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
          0 => 'The Money precision and rounding implementation answers \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\' without proving currency scale. The result can appear correct while edge tests remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Money precision and rounding design for \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Money precision and rounding for \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify currency scale with a focused assertion, state query, log, metric, or reproducible operational check for Money precision and rounding.',
          1 => 'Verify rounding policy with a focused assertion, state query, log, metric, or reproducible operational check for Money precision and rounding.',
          2 => 'Verify bounds precision with a focused assertion, state query, log, metric, or reproducible operational check for Money precision and rounding.',
          3 => 'Verify edge tests with a focused assertion, state query, log, metric, or reproducible operational check for Money precision and rounding.',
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
        'title' => 'currency scale',
        'description' => 'For Money precision and rounding, explain currency scale with concrete evidence such as currency, scale and connect that evidence to the decision \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\'.',
      ),
      1 => 
      array (
        'title' => 'rounding policy',
        'description' => 'For Money precision and rounding, explain rounding policy with concrete evidence such as round and connect that evidence to the decision \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\'.',
      ),
      2 => 
      array (
        'title' => 'bounds precision',
        'description' => 'For Money precision and rounding, explain bounds precision with concrete evidence such as overflow, precision and connect that evidence to the decision \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\'.',
      ),
      3 => 
      array (
        'title' => 'edge tests',
        'description' => 'For Money precision and rounding, explain edge tests with concrete evidence such as test, refund and connect that evidence to the decision \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Money precision and rounding decision',
      'scenario' => 'The team is implementing Money precision and rounding and must resolve this concrete requirement: Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals? Acceptance evidence covers currency scale, rounding policy, bounds precision, edge tests, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?',
      'decision' => 'Carry currency and exact amount representation, define currency scale, rounding mode/stage and intermediate precision, and reject unsupported mixed-currency operations. Check numeric bounds and test tie rounding, refunds and zero-decimal currencies.',
      'outcome' => 'An observable result that satisfies the Money precision and rounding guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Money precision and rounding design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Money precision and rounding worked artifact',
        'purpose' => 'Inspect how the Money precision and rounding decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Money precision and rounding decision must protect.',
        ),
        'content' => 'Decision: Money precision and rounding
Question: Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?
Required guarantee: Carry currency and exact amount representation, define currency scale, rounding mode/stage and intermediate precision, and reject unsupported mixed-currency operations. Check numeric bounds and test tie rounding, refunds and zero-decimal currencies.
Failure to prevent: The Money precision and rounding implementation answers \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\' without proving currency scale. The result can appear correct while edge tests remains unverified, leaving the exact failure named by the question undetected.
Evidence: currency scale; rounding policy; bounds precision; edge tests',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Money precision and rounding.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Money precision and rounding guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Money precision and rounding implementation answers \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\' without proving currency scale. The result can appear correct while edge tests remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Money precision and rounding result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Money precision and rounding and must resolve this concrete requirement: Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals? Acceptance evidence covers currency scale, rounding policy, bounds precision, edge tests, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Money precision and rounding implementation answers \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\' without proving currency scale. The result can appear correct while edge tests remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify currency scale with a focused assertion, state query, log, metric, or reproducible operational check for Money precision and rounding.',
        1 => 'Verify rounding policy with a focused assertion, state query, log, metric, or reproducible operational check for Money precision and rounding.',
        2 => 'Verify bounds precision with a focused assertion, state query, log, metric, or reproducible operational check for Money precision and rounding.',
        3 => 'Verify edge tests with a focused assertion, state query, log, metric, or reproducible operational check for Money precision and rounding.',
      ),
      'verification' => 
      array (
        0 => 'Verify currency scale with a focused assertion, state query, log, metric, or reproducible operational check for Money precision and rounding.',
        1 => 'Verify rounding policy with a focused assertion, state query, log, metric, or reproducible operational check for Money precision and rounding.',
        2 => 'Verify bounds precision with a focused assertion, state query, log, metric, or reproducible operational check for Money precision and rounding.',
        3 => 'Verify edge tests with a focused assertion, state query, log, metric, or reproducible operational check for Money precision and rounding.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Money precision and rounding provide when answering \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\'?',
        'answer' => 'Carry currency and exact amount representation, define currency scale, rounding mode/stage and intermediate precision, and reject unsupported mixed-currency operations. Check numeric bounds and test tie rounding, refunds and zero-decimal currencies. Avoid floating equality or a hard-coded two-decimal assumption as the money model.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Money precision and rounding decisions and evidence must be traced for \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\'?',
        'answer' => 'currency scale: For Money precision and rounding, explain currency scale with concrete evidence such as currency, scale and connect that evidence to the decision \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\'. rounding policy: For Money precision and rounding, explain rounding policy with concrete evidence such as round and connect that evidence to the decision \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\'. bounds precision: For Money precision and rounding, explain bounds precision with concrete evidence such as overflow, precision and connect that evidence to the decision \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\'. edge tests: For Money precision and rounding, explain edge tests with concrete evidence such as test, refund and connect that evidence to the decision \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Money precision and rounding to resolve \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\'?',
        'answer' => 'The team is implementing Money precision and rounding and must resolve this concrete requirement: Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals? Acceptance evidence covers currency scale, rounding policy, bounds precision, edge tests, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Money precision and rounding while answering \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\', and which evidence confirms recovery?',
        'answer' => 'The Money precision and rounding implementation answers \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\' without proving currency scale. The result can appear correct while edge tests remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Money precision and rounding',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Money precision and rounding guarantee with the simplest alternative that could answer \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Money precision and rounding, trade off currency scale against implementation complexity and the cost of proving its evidence in production for \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\'.',
          1 => 'For Money precision and rounding, trade off rounding policy against implementation complexity and the cost of proving its evidence in production for \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\'.',
          2 => 'For Money precision and rounding, trade off bounds precision against implementation complexity and the cost of proving its evidence in production for \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\'.',
          3 => 'For Money precision and rounding, trade off edge tests against implementation complexity and the cost of proving its evidence in production for \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\'.',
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
        'term' => 'currency scale',
        'definition' => 'For Money precision and rounding, explain currency scale with concrete evidence such as currency, scale and connect that evidence to the decision \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\'. Evidence vocabulary: currency, scale.',
      ),
      1 => 
      array (
        'term' => 'rounding policy',
        'definition' => 'For Money precision and rounding, explain rounding policy with concrete evidence such as round and connect that evidence to the decision \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\'. Evidence vocabulary: round.',
      ),
      2 => 
      array (
        'term' => 'bounds precision',
        'definition' => 'For Money precision and rounding, explain bounds precision with concrete evidence such as overflow, precision and connect that evidence to the decision \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\'. Evidence vocabulary: overflow, precision.',
      ),
      3 => 
      array (
        'term' => 'edge tests',
        'definition' => 'For Money precision and rounding, explain edge tests with concrete evidence such as test, refund and connect that evidence to the decision \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\'. Evidence vocabulary: test, refund.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Money precision and rounding provide when answering \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\'?',
        'answer' => 'Carry currency and exact amount representation, define currency scale, rounding mode/stage and intermediate precision, and reject unsupported mixed-currency operations. Check numeric bounds and test tie rounding, refunds and zero-decimal currencies. Avoid floating equality or a hard-coded two-decimal assumption as the money model.',
      ),
      1 => 
      array (
        'question' => 'Which Money precision and rounding decisions and evidence must be traced for \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\'?',
        'answer' => 'currency scale: For Money precision and rounding, explain currency scale with concrete evidence such as currency, scale and connect that evidence to the decision \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\'. rounding policy: For Money precision and rounding, explain rounding policy with concrete evidence such as round and connect that evidence to the decision \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\'. bounds precision: For Money precision and rounding, explain bounds precision with concrete evidence such as overflow, precision and connect that evidence to the decision \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\'. edge tests: For Money precision and rounding, explain edge tests with concrete evidence such as test, refund and connect that evidence to the decision \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Money precision and rounding to resolve \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\'?',
        'answer' => 'The team is implementing Money precision and rounding and must resolve this concrete requirement: Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals? Acceptance evidence covers currency scale, rounding policy, bounds precision, edge tests, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Money precision and rounding while answering \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\', and which evidence confirms recovery?',
        'answer' => 'The Money precision and rounding implementation answers \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\' without proving currency scale. The result can appear correct while edge tests remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Money precision and rounding and must resolve this concrete requirement: Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals? Acceptance evidence covers currency scale, rounding policy, bounds precision, edge tests, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Carry currency and exact amount representation, define currency scale, rounding mode/stage and intermediate precision, and reject unsupported mixed-currency operations. Check numeric bounds and test tie rounding, refunds and zero-decimal currencies.',
        'constraints' => 'The Money precision and rounding implementation answers \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\' without proving currency scale. The result can appear correct while edge tests remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Money precision and rounding implementation answers \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\' without proving currency scale. The result can appear correct while edge tests remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Money precision and rounding guarantee no longer holds for the scenario.',
        'prevention' => 'Verify currency scale with a focused assertion, state query, log, metric, or reproducible operational check for Money precision and rounding.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify edge tests with a focused assertion, state query, log, metric, or reproducible operational check for Money precision and rounding.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Money precision and rounding when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Money precision and rounding when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify currency scale with a focused assertion, state query, log, metric, or reproducible operational check for Money precision and rounding.',
      1 => 'Verify rounding policy with a focused assertion, state query, log, metric, or reproducible operational check for Money precision and rounding.',
      2 => 'Verify bounds precision with a focused assertion, state query, log, metric, or reproducible operational check for Money precision and rounding.',
      3 => 'Verify edge tests with a focused assertion, state query, log, metric, or reproducible operational check for Money precision and rounding.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'currency scale',
      'description' => 'For Money precision and rounding, explain currency scale with concrete evidence such as currency, scale and connect that evidence to the decision \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\'.',
      'terms' => 
      array (
        0 => 'currency',
        1 => 'scale',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'currency',
        ),
        1 => 
        array (
          0 => 'scale',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'rounding policy',
      'description' => 'For Money precision and rounding, explain rounding policy with concrete evidence such as round and connect that evidence to the decision \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\'.',
      'terms' => 
      array (
        0 => 'round',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'round',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'bounds precision',
      'description' => 'For Money precision and rounding, explain bounds precision with concrete evidence such as overflow, precision and connect that evidence to the decision \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\'.',
      'terms' => 
      array (
        0 => 'overflow',
        1 => 'precision',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'overflow',
        ),
        1 => 
        array (
          0 => 'precision',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'edge tests',
      'description' => 'For Money precision and rounding, explain edge tests with concrete evidence such as test, refund and connect that evidence to the decision \'Calculate a discounted price and tax for multiple currencies. What must you define before choosing integer minor units or decimals?\'.',
      'terms' => 
      array (
        0 => 'test',
        1 => 'refund',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'test',
        ),
        1 => 
        array (
          0 => 'refund',
        ),
      ),
      'weight' => 1,
    ),
  ),
  'sourceKeys' => 
  array (
    0 => 'php-floats',
    1 => 'google-sre',
    2 => 'github-actions',
  ),
);
