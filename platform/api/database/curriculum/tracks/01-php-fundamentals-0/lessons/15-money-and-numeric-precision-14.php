<?php

return array (
  'legacyKey' => '0-14',
  'slug' => 'money-and-numeric-precision-14',
  'title' => 'Money and numeric precision',
  'position' => 14,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Money and numeric precision, apply it to the decision \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Represent money with integer minor units where the currency scale permits, or exact decimal arithmetic. Carry currency with the amount, define rounding at explicit boundaries and reject mixed-currency operations.

The core idea
Check overflow and test rounding, refunds and zero-decimal currencies; do not compare floating amounts for equality.

Treat Money and numeric precision as a contract at the boundary raised by this question: Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Money and numeric precision from the scenario input through the decision point to the result for \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Money and numeric precision and must resolve this concrete requirement: Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation. Acceptance evidence covers binary approximation, minor or decimal, currency rounding, boundary tests, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Money and numeric precision decision answers \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Money and numeric precision implementation answers \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\' without proving binary approximation. The result can appear correct while boundary tests remains unverified, leaving the exact failure named by the question undetected.

Correct the Money and numeric precision design for \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Money and numeric precision for \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Represent money with integer minor units where the currency scale permits, or exact decimal arithmetic. Carry currency with the amount, define rounding at explicit boundaries and reject mixed-currency operations.',
    'practical_example' => 'The team is implementing Money and numeric precision and must resolve this concrete requirement: Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation. Acceptance evidence covers binary approximation, minor or decimal, currency rounding, boundary tests, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation. Answer requirements: address binary approximation; minor or decimal; currency rounding; boundary tests. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Represent money with integer minor units where the currency scale permits, or exact decimal arithmetic. Carry currency with the amount, define rounding at explicit boundaries and reject mixed-currency operations. Check overflow and test rounding, refunds and zero-decimal currencies; do not compare floating amounts for equality. Represent money with integer minor units where the currency scale permits, or exact decimal arithmetic. Carry currency with the amount, define rounding at explicit boundaries and reject mixed-currency operations. The main failure to prevent is: The Money and numeric precision implementation answers \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\' without proving binary approximation. The result can appear correct while boundary tests remains unverified, leaving the exact failure named by the question undetected. Verify binary approximation with a focused assertion, state query, log, metric, or reproducible operational check for Money and numeric precision.',
    'code' => NULL,
    'reference_solution' => 'Represent money with integer minor units where the currency scale permits, or exact decimal arithmetic. Carry currency with the amount, define rounding at explicit boundaries and reject mixed-currency operations. Check overflow and test rounding, refunds and zero-decimal currencies; do not compare floating amounts for equality. Represent money with integer minor units where the currency scale permits, or exact decimal arithmetic. Carry currency with the amount, define rounding at explicit boundaries and reject mixed-currency operations. The main failure to prevent is: The Money and numeric precision implementation answers \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\' without proving binary approximation. The result can appear correct while boundary tests remains unverified, leaving the exact failure named by the question undetected. Verify binary approximation with a focused assertion, state query, log, metric, or reproducible operational check for Money and numeric precision.',
    'common_mistake' => 'The Money and numeric precision implementation answers \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\' without proving binary approximation. The result can appear correct while boundary tests remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Money and numeric precision implementation answers \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\' without proving binary approximation. The result can appear correct while boundary tests remains unverified, leaving the exact failure named by the question undetected.',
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
      1 => 'and',
      2 => 'numeric',
      3 => 'precision',
      4 => 'float',
      5 => 'binary',
      6 => 'minor',
      7 => 'decimal',
      8 => 'currency',
      9 => 'round',
      10 => 'test',
      11 => 'overflow',
    ),
    'brief' => 'Represent money with integer minor units where the currency scale permits, or exact decimal arithmetic. Carry currency with the amount, define rounding at explicit boundaries and reject mixed-currency operations.',
    'definition' => 'Represent money with integer minor units where the currency scale permits, or exact decimal arithmetic. Carry currency with the amount, define rounding at explicit boundaries and reject mixed-currency operations. Check overflow and test rounding, refunds and zero-decimal currencies; do not compare floating amounts for equality.',
    'overview' => 
    array (
      'summary' => 'Represent money with integer minor units where the currency scale permits, or exact decimal arithmetic. Carry currency with the amount, define rounding at explicit boundaries and reject mixed-currency operations.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\' can violate the Money and numeric precision guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Money and numeric precision, apply it to the decision \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Money and numeric precision guarantees for \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'binary approximation',
        'explanation' => 'For Money and numeric precision, explain binary approximation with concrete evidence such as float, binary and connect that evidence to the decision \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'minor or decimal',
        'explanation' => 'For Money and numeric precision, explain minor or decimal with concrete evidence such as minor, decimal and connect that evidence to the decision \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'currency rounding',
        'explanation' => 'For Money and numeric precision, explain currency rounding with concrete evidence such as currency, round and connect that evidence to the decision \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'boundary tests',
        'explanation' => 'For Money and numeric precision, explain boundary tests with concrete evidence such as test, overflow and connect that evidence to the decision \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\', locate the first state or assumption that can violate the Money and numeric precision guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Check overflow and test rounding, refunds and zero-decimal currencies; do not compare floating amounts for equality.',
          1 => 'Treat Money and numeric precision as a contract at the boundary raised by this question: Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Money and numeric precision from the scenario input through the decision point to the result for \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'binary approximation: For Money and numeric precision, explain binary approximation with concrete evidence such as float, binary and connect that evidence to the decision \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\'.',
          1 => 'minor or decimal: For Money and numeric precision, explain minor or decimal with concrete evidence such as minor, decimal and connect that evidence to the decision \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\'.',
          2 => 'currency rounding: For Money and numeric precision, explain currency rounding with concrete evidence such as currency, round and connect that evidence to the decision \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\'.',
          3 => 'boundary tests: For Money and numeric precision, explain boundary tests with concrete evidence such as test, overflow and connect that evidence to the decision \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\'.',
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
          0 => 'The team is implementing Money and numeric precision and must resolve this concrete requirement: Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation. Acceptance evidence covers binary approximation, minor or decimal, currency rounding, boundary tests, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Money and numeric precision decision answers \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\'.',
          1 => 'Decision: apply the Money and numeric precision rule at the component that owns the invariant.',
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
          0 => 'The Money and numeric precision implementation answers \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\' without proving binary approximation. The result can appear correct while boundary tests remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Money and numeric precision design for \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Money and numeric precision for \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify binary approximation with a focused assertion, state query, log, metric, or reproducible operational check for Money and numeric precision.',
          1 => 'Verify minor or decimal with a focused assertion, state query, log, metric, or reproducible operational check for Money and numeric precision.',
          2 => 'Verify currency rounding with a focused assertion, state query, log, metric, or reproducible operational check for Money and numeric precision.',
          3 => 'Verify boundary tests with a focused assertion, state query, log, metric, or reproducible operational check for Money and numeric precision.',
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
        'title' => 'binary approximation',
        'description' => 'For Money and numeric precision, explain binary approximation with concrete evidence such as float, binary and connect that evidence to the decision \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\'.',
      ),
      1 => 
      array (
        'title' => 'minor or decimal',
        'description' => 'For Money and numeric precision, explain minor or decimal with concrete evidence such as minor, decimal and connect that evidence to the decision \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\'.',
      ),
      2 => 
      array (
        'title' => 'currency rounding',
        'description' => 'For Money and numeric precision, explain currency rounding with concrete evidence such as currency, round and connect that evidence to the decision \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\'.',
      ),
      3 => 
      array (
        'title' => 'boundary tests',
        'description' => 'For Money and numeric precision, explain boundary tests with concrete evidence such as test, overflow and connect that evidence to the decision \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Money and numeric precision decision',
      'scenario' => 'The team is implementing Money and numeric precision and must resolve this concrete requirement: Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation. Acceptance evidence covers binary approximation, minor or decimal, currency rounding, boundary tests, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.',
      'decision' => 'Represent money with integer minor units where the currency scale permits, or exact decimal arithmetic. Carry currency with the amount, define rounding at explicit boundaries and reject mixed-currency operations.',
      'outcome' => 'An observable result that satisfies the Money and numeric precision guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Money and numeric precision design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Money and numeric precision worked artifact',
        'purpose' => 'Inspect how the Money and numeric precision decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Money and numeric precision decision must protect.',
        ),
        'content' => 'Decision: Money and numeric precision
Question: Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.
Required guarantee: Represent money with integer minor units where the currency scale permits, or exact decimal arithmetic. Carry currency with the amount, define rounding at explicit boundaries and reject mixed-currency operations.
Failure to prevent: The Money and numeric precision implementation answers \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\' without proving binary approximation. The result can appear correct while boundary tests remains unverified, leaving the exact failure named by the question undetected.
Evidence: binary approximation; minor or decimal; currency rounding; boundary tests',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Money and numeric precision.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Money and numeric precision guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Money and numeric precision implementation answers \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\' without proving binary approximation. The result can appear correct while boundary tests remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Money and numeric precision result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Money and numeric precision and must resolve this concrete requirement: Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation. Acceptance evidence covers binary approximation, minor or decimal, currency rounding, boundary tests, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Money and numeric precision implementation answers \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\' without proving binary approximation. The result can appear correct while boundary tests remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify binary approximation with a focused assertion, state query, log, metric, or reproducible operational check for Money and numeric precision.',
        1 => 'Verify minor or decimal with a focused assertion, state query, log, metric, or reproducible operational check for Money and numeric precision.',
        2 => 'Verify currency rounding with a focused assertion, state query, log, metric, or reproducible operational check for Money and numeric precision.',
        3 => 'Verify boundary tests with a focused assertion, state query, log, metric, or reproducible operational check for Money and numeric precision.',
      ),
      'verification' => 
      array (
        0 => 'Verify binary approximation with a focused assertion, state query, log, metric, or reproducible operational check for Money and numeric precision.',
        1 => 'Verify minor or decimal with a focused assertion, state query, log, metric, or reproducible operational check for Money and numeric precision.',
        2 => 'Verify currency rounding with a focused assertion, state query, log, metric, or reproducible operational check for Money and numeric precision.',
        3 => 'Verify boundary tests with a focused assertion, state query, log, metric, or reproducible operational check for Money and numeric precision.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Money and numeric precision provide when answering \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\'?',
        'answer' => 'Represent money with integer minor units where the currency scale permits, or exact decimal arithmetic. Carry currency with the amount, define rounding at explicit boundaries and reject mixed-currency operations. Check overflow and test rounding, refunds and zero-decimal currencies; do not compare floating amounts for equality.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Money and numeric precision decisions and evidence must be traced for \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\'?',
        'answer' => 'binary approximation: For Money and numeric precision, explain binary approximation with concrete evidence such as float, binary and connect that evidence to the decision \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\'. minor or decimal: For Money and numeric precision, explain minor or decimal with concrete evidence such as minor, decimal and connect that evidence to the decision \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\'. currency rounding: For Money and numeric precision, explain currency rounding with concrete evidence such as currency, round and connect that evidence to the decision \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\'. boundary tests: For Money and numeric precision, explain boundary tests with concrete evidence such as test, overflow and connect that evidence to the decision \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Money and numeric precision to resolve \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\'?',
        'answer' => 'The team is implementing Money and numeric precision and must resolve this concrete requirement: Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation. Acceptance evidence covers binary approximation, minor or decimal, currency rounding, boundary tests, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Money and numeric precision while answering \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\', and which evidence confirms recovery?',
        'answer' => 'The Money and numeric precision implementation answers \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\' without proving binary approximation. The result can appear correct while boundary tests remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Money and numeric precision',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Money and numeric precision guarantee with the simplest alternative that could answer \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Money and numeric precision, trade off binary approximation against implementation complexity and the cost of proving its evidence in production for \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\'.',
          1 => 'For Money and numeric precision, trade off minor or decimal against implementation complexity and the cost of proving its evidence in production for \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\'.',
          2 => 'For Money and numeric precision, trade off currency rounding against implementation complexity and the cost of proving its evidence in production for \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\'.',
          3 => 'For Money and numeric precision, trade off boundary tests against implementation complexity and the cost of proving its evidence in production for \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\'.',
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
        'term' => 'binary approximation',
        'definition' => 'For Money and numeric precision, explain binary approximation with concrete evidence such as float, binary and connect that evidence to the decision \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\'. Evidence vocabulary: float, binary.',
      ),
      1 => 
      array (
        'term' => 'minor or decimal',
        'definition' => 'For Money and numeric precision, explain minor or decimal with concrete evidence such as minor, decimal and connect that evidence to the decision \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\'. Evidence vocabulary: minor, decimal.',
      ),
      2 => 
      array (
        'term' => 'currency rounding',
        'definition' => 'For Money and numeric precision, explain currency rounding with concrete evidence such as currency, round and connect that evidence to the decision \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\'. Evidence vocabulary: currency, round.',
      ),
      3 => 
      array (
        'term' => 'boundary tests',
        'definition' => 'For Money and numeric precision, explain boundary tests with concrete evidence such as test, overflow and connect that evidence to the decision \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\'. Evidence vocabulary: test, overflow.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Money and numeric precision provide when answering \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\'?',
        'answer' => 'Represent money with integer minor units where the currency scale permits, or exact decimal arithmetic. Carry currency with the amount, define rounding at explicit boundaries and reject mixed-currency operations. Check overflow and test rounding, refunds and zero-decimal currencies; do not compare floating amounts for equality.',
      ),
      1 => 
      array (
        'question' => 'Which Money and numeric precision decisions and evidence must be traced for \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\'?',
        'answer' => 'binary approximation: For Money and numeric precision, explain binary approximation with concrete evidence such as float, binary and connect that evidence to the decision \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\'. minor or decimal: For Money and numeric precision, explain minor or decimal with concrete evidence such as minor, decimal and connect that evidence to the decision \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\'. currency rounding: For Money and numeric precision, explain currency rounding with concrete evidence such as currency, round and connect that evidence to the decision \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\'. boundary tests: For Money and numeric precision, explain boundary tests with concrete evidence such as test, overflow and connect that evidence to the decision \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Money and numeric precision to resolve \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\'?',
        'answer' => 'The team is implementing Money and numeric precision and must resolve this concrete requirement: Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation. Acceptance evidence covers binary approximation, minor or decimal, currency rounding, boundary tests, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Money and numeric precision while answering \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\', and which evidence confirms recovery?',
        'answer' => 'The Money and numeric precision implementation answers \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\' without proving binary approximation. The result can appear correct while boundary tests remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Money and numeric precision and must resolve this concrete requirement: Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation. Acceptance evidence covers binary approximation, minor or decimal, currency rounding, boundary tests, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Represent money with integer minor units where the currency scale permits, or exact decimal arithmetic. Carry currency with the amount, define rounding at explicit boundaries and reject mixed-currency operations.',
        'constraints' => 'The Money and numeric precision implementation answers \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\' without proving binary approximation. The result can appear correct while boundary tests remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Money and numeric precision implementation answers \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\' without proving binary approximation. The result can appear correct while boundary tests remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Money and numeric precision guarantee no longer holds for the scenario.',
        'prevention' => 'Verify binary approximation with a focused assertion, state query, log, metric, or reproducible operational check for Money and numeric precision.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify boundary tests with a focused assertion, state query, log, metric, or reproducible operational check for Money and numeric precision.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Money and numeric precision when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Money and numeric precision when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify binary approximation with a focused assertion, state query, log, metric, or reproducible operational check for Money and numeric precision.',
      1 => 'Verify minor or decimal with a focused assertion, state query, log, metric, or reproducible operational check for Money and numeric precision.',
      2 => 'Verify currency rounding with a focused assertion, state query, log, metric, or reproducible operational check for Money and numeric precision.',
      3 => 'Verify boundary tests with a focused assertion, state query, log, metric, or reproducible operational check for Money and numeric precision.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'binary approximation',
      'description' => 'For Money and numeric precision, explain binary approximation with concrete evidence such as float, binary and connect that evidence to the decision \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\'.',
      'terms' => 
      array (
        0 => 'float',
        1 => 'binary',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'float',
        ),
        1 => 
        array (
          0 => 'binary',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'minor or decimal',
      'description' => 'For Money and numeric precision, explain minor or decimal with concrete evidence such as minor, decimal and connect that evidence to the decision \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\'.',
      'terms' => 
      array (
        0 => 'minor',
        1 => 'decimal',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'minor',
        ),
        1 => 
        array (
          0 => 'decimal',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'currency rounding',
      'description' => 'For Money and numeric precision, explain currency rounding with concrete evidence such as currency, round and connect that evidence to the decision \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\'.',
      'terms' => 
      array (
        0 => 'currency',
        1 => 'round',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'currency',
        ),
        1 => 
        array (
          0 => 'round',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'boundary tests',
      'description' => 'For Money and numeric precision, explain boundary tests with concrete evidence such as test, overflow and connect that evidence to the decision \'Why can 0.1 + 0.2 fail an exact money comparison? Design a reliable amount representation.\'.',
      'terms' => 
      array (
        0 => 'test',
        1 => 'overflow',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'test',
        ),
        1 => 
        array (
          0 => 'overflow',
        ),
      ),
      'weight' => 1,
    ),
  ),
  'sourceKeys' => 
  array (
    0 => 'php-comparisons',
    1 => 'google-sre',
    2 => 'php-floats',
  ),
);
