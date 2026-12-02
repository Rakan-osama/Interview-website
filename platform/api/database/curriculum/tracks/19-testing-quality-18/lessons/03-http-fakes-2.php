<?php

return array (
  'legacyKey' => '18-2',
  'slug' => 'http-fakes-2',
  'title' => 'HTTP fakes',
  'position' => 2,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind HTTP fakes, apply it to the decision \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Fake success, error, timeout and malformed responses; assert URL, headers, body and call count without leaking credentials. Prevent stray requests.

The core idea
Keep a separate contract/sandbox integration check for provider compatibility and verify official docs; do not fake the adapter method under test.

Treat HTTP fakes as a contract at the boundary raised by this question: An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace HTTP fakes from the scenario input through the decision point to the result for \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing HTTP fakes and must resolve this concrete requirement: An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test? Acceptance evidence covers request assertions, failure cases, no stray calls, real contract check, so the review can distinguish the intended result from a superficially successful implementation.

A defensible HTTP fakes decision answers \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The HTTP fakes implementation answers \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\' without proving request assertions. The result can appear correct while real contract check remains unverified, leaving the exact failure named by the question undetected.

Correct the HTTP fakes design for \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of HTTP fakes for \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Fake success, error, timeout and malformed responses; assert URL, headers, body and call count without leaking credentials. Prevent stray requests.',
    'practical_example' => 'The team is implementing HTTP fakes and must resolve this concrete requirement: An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test? Acceptance evidence covers request assertions, failure cases, no stray calls, real contract check, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test? Answer requirements: address request assertions; failure cases; no stray calls; real contract check. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Fake success, error, timeout and malformed responses; assert URL, headers, body and call count without leaking credentials. Prevent stray requests. Keep a separate contract/sandbox integration check for provider compatibility and verify official docs; do not fake the adapter method under test. Fake success, error, timeout and malformed responses; assert URL, headers, body and call count without leaking credentials. Prevent stray requests. The main failure to prevent is: The HTTP fakes implementation answers \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\' without proving request assertions. The result can appear correct while real contract check remains unverified, leaving the exact failure named by the question undetected. Verify request assertions with a focused assertion, state query, log, metric, or reproducible operational check for HTTP fakes.',
    'code' => NULL,
    'reference_solution' => 'Fake success, error, timeout and malformed responses; assert URL, headers, body and call count without leaking credentials. Prevent stray requests. Keep a separate contract/sandbox integration check for provider compatibility and verify official docs; do not fake the adapter method under test. Fake success, error, timeout and malformed responses; assert URL, headers, body and call count without leaking credentials. Prevent stray requests. The main failure to prevent is: The HTTP fakes implementation answers \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\' without proving request assertions. The result can appear correct while real contract check remains unverified, leaving the exact failure named by the question undetected. Verify request assertions with a focused assertion, state query, log, metric, or reproducible operational check for HTTP fakes.',
    'common_mistake' => 'The HTTP fakes implementation answers \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\' without proving request assertions. The result can appear correct while real contract check remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The HTTP fakes implementation answers \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\' without proving request assertions. The result can appear correct while real contract check remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'http',
      1 => 'fakes',
      2 => 'header',
      3 => 'body',
      4 => 'timeout',
      5 => 'error',
      6 => 'stray',
      7 => 'prevent',
      8 => 'sandbox',
      9 => 'integration',
    ),
    'brief' => 'Fake success, error, timeout and malformed responses; assert URL, headers, body and call count without leaking credentials. Prevent stray requests.',
    'definition' => 'Fake success, error, timeout and malformed responses; assert URL, headers, body and call count without leaking credentials. Prevent stray requests. Keep a separate contract/sandbox integration check for provider compatibility and verify official docs; do not fake the adapter method under test.',
    'overview' => 
    array (
      'summary' => 'Fake success, error, timeout and malformed responses; assert URL, headers, body and call count without leaking credentials. Prevent stray requests.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\' can violate the HTTP fakes guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind HTTP fakes, apply it to the decision \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what HTTP fakes guarantees for \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'request assertions',
        'explanation' => 'For HTTP fakes, explain request assertions with concrete evidence such as header, body and connect that evidence to the decision \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'failure cases',
        'explanation' => 'For HTTP fakes, explain failure cases with concrete evidence such as timeout, error and connect that evidence to the decision \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'no stray calls',
        'explanation' => 'For HTTP fakes, explain no stray calls with concrete evidence such as stray, prevent and connect that evidence to the decision \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'real contract check',
        'explanation' => 'For HTTP fakes, explain real contract check with concrete evidence such as sandbox, integration and connect that evidence to the decision \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\', locate the first state or assumption that can violate the HTTP fakes guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Keep a separate contract/sandbox integration check for provider compatibility and verify official docs; do not fake the adapter method under test.',
          1 => 'Treat HTTP fakes as a contract at the boundary raised by this question: An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace HTTP fakes from the scenario input through the decision point to the result for \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'request assertions: For HTTP fakes, explain request assertions with concrete evidence such as header, body and connect that evidence to the decision \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\'.',
          1 => 'failure cases: For HTTP fakes, explain failure cases with concrete evidence such as timeout, error and connect that evidence to the decision \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\'.',
          2 => 'no stray calls: For HTTP fakes, explain no stray calls with concrete evidence such as stray, prevent and connect that evidence to the decision \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\'.',
          3 => 'real contract check: For HTTP fakes, explain real contract check with concrete evidence such as sandbox, integration and connect that evidence to the decision \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\'.',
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
          0 => 'The team is implementing HTTP fakes and must resolve this concrete requirement: An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test? Acceptance evidence covers request assertions, failure cases, no stray calls, real contract check, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible HTTP fakes decision answers \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\'.',
          1 => 'Decision: apply the HTTP fakes rule at the component that owns the invariant.',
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
          0 => 'The HTTP fakes implementation answers \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\' without proving request assertions. The result can appear correct while real contract check remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the HTTP fakes design for \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of HTTP fakes for \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify request assertions with a focused assertion, state query, log, metric, or reproducible operational check for HTTP fakes.',
          1 => 'Verify failure cases with a focused assertion, state query, log, metric, or reproducible operational check for HTTP fakes.',
          2 => 'Verify no stray calls with a focused assertion, state query, log, metric, or reproducible operational check for HTTP fakes.',
          3 => 'Verify real contract check with a focused assertion, state query, log, metric, or reproducible operational check for HTTP fakes.',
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
        'title' => 'request assertions',
        'description' => 'For HTTP fakes, explain request assertions with concrete evidence such as header, body and connect that evidence to the decision \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\'.',
      ),
      1 => 
      array (
        'title' => 'failure cases',
        'description' => 'For HTTP fakes, explain failure cases with concrete evidence such as timeout, error and connect that evidence to the decision \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\'.',
      ),
      2 => 
      array (
        'title' => 'no stray calls',
        'description' => 'For HTTP fakes, explain no stray calls with concrete evidence such as stray, prevent and connect that evidence to the decision \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\'.',
      ),
      3 => 
      array (
        'title' => 'real contract check',
        'description' => 'For HTTP fakes, explain real contract check with concrete evidence such as sandbox, integration and connect that evidence to the decision \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete HTTP fakes decision',
      'scenario' => 'The team is implementing HTTP fakes and must resolve this concrete requirement: An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test? Acceptance evidence covers request assertions, failure cases, no stray calls, real contract check, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?',
      'decision' => 'Fake success, error, timeout and malformed responses; assert URL, headers, body and call count without leaking credentials. Prevent stray requests.',
      'outcome' => 'An observable result that satisfies the HTTP fakes guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the HTTP fakes design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'HTTP fakes worked artifact',
        'purpose' => 'Inspect how the HTTP fakes decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the HTTP fakes decision must protect.',
        ),
        'content' => 'Decision: HTTP fakes
Question: An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?
Required guarantee: Fake success, error, timeout and malformed responses; assert URL, headers, body and call count without leaking credentials. Prevent stray requests.
Failure to prevent: The HTTP fakes implementation answers \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\' without proving request assertions. The result can appear correct while real contract check remains unverified, leaving the exact failure named by the question undetected.
Evidence: request assertions; failure cases; no stray calls; real contract check',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for HTTP fakes.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the HTTP fakes guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The HTTP fakes implementation answers \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\' without proving request assertions. The result can appear correct while real contract check remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The HTTP fakes result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing HTTP fakes and must resolve this concrete requirement: An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test? Acceptance evidence covers request assertions, failure cases, no stray calls, real contract check, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The HTTP fakes implementation answers \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\' without proving request assertions. The result can appear correct while real contract check remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify request assertions with a focused assertion, state query, log, metric, or reproducible operational check for HTTP fakes.',
        1 => 'Verify failure cases with a focused assertion, state query, log, metric, or reproducible operational check for HTTP fakes.',
        2 => 'Verify no stray calls with a focused assertion, state query, log, metric, or reproducible operational check for HTTP fakes.',
        3 => 'Verify real contract check with a focused assertion, state query, log, metric, or reproducible operational check for HTTP fakes.',
      ),
      'verification' => 
      array (
        0 => 'Verify request assertions with a focused assertion, state query, log, metric, or reproducible operational check for HTTP fakes.',
        1 => 'Verify failure cases with a focused assertion, state query, log, metric, or reproducible operational check for HTTP fakes.',
        2 => 'Verify no stray calls with a focused assertion, state query, log, metric, or reproducible operational check for HTTP fakes.',
        3 => 'Verify real contract check with a focused assertion, state query, log, metric, or reproducible operational check for HTTP fakes.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does HTTP fakes provide when answering \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\'?',
        'answer' => 'Fake success, error, timeout and malformed responses; assert URL, headers, body and call count without leaking credentials. Prevent stray requests. Keep a separate contract/sandbox integration check for provider compatibility and verify official docs; do not fake the adapter method under test.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which HTTP fakes decisions and evidence must be traced for \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\'?',
        'answer' => 'request assertions: For HTTP fakes, explain request assertions with concrete evidence such as header, body and connect that evidence to the decision \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\'. failure cases: For HTTP fakes, explain failure cases with concrete evidence such as timeout, error and connect that evidence to the decision \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\'. no stray calls: For HTTP fakes, explain no stray calls with concrete evidence such as stray, prevent and connect that evidence to the decision \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\'. real contract check: For HTTP fakes, explain real contract check with concrete evidence such as sandbox, integration and connect that evidence to the decision \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use HTTP fakes to resolve \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\'?',
        'answer' => 'The team is implementing HTTP fakes and must resolve this concrete requirement: An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test? Acceptance evidence covers request assertions, failure cases, no stray calls, real contract check, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in HTTP fakes while answering \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\', and which evidence confirms recovery?',
        'answer' => 'The HTTP fakes implementation answers \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\' without proving request assertions. The result can appear correct while real contract check remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for HTTP fakes',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the HTTP fakes guarantee with the simplest alternative that could answer \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For HTTP fakes, trade off request assertions against implementation complexity and the cost of proving its evidence in production for \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\'.',
          1 => 'For HTTP fakes, trade off failure cases against implementation complexity and the cost of proving its evidence in production for \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\'.',
          2 => 'For HTTP fakes, trade off no stray calls against implementation complexity and the cost of proving its evidence in production for \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\'.',
          3 => 'For HTTP fakes, trade off real contract check against implementation complexity and the cost of proving its evidence in production for \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\'.',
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
        'term' => 'request assertions',
        'definition' => 'For HTTP fakes, explain request assertions with concrete evidence such as header, body and connect that evidence to the decision \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\'. Evidence vocabulary: header, body.',
      ),
      1 => 
      array (
        'term' => 'failure cases',
        'definition' => 'For HTTP fakes, explain failure cases with concrete evidence such as timeout, error and connect that evidence to the decision \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\'. Evidence vocabulary: timeout, error.',
      ),
      2 => 
      array (
        'term' => 'no stray calls',
        'definition' => 'For HTTP fakes, explain no stray calls with concrete evidence such as stray, prevent and connect that evidence to the decision \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\'. Evidence vocabulary: stray, prevent.',
      ),
      3 => 
      array (
        'term' => 'real contract check',
        'definition' => 'For HTTP fakes, explain real contract check with concrete evidence such as sandbox, integration and connect that evidence to the decision \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\'. Evidence vocabulary: sandbox, integration.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does HTTP fakes provide when answering \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\'?',
        'answer' => 'Fake success, error, timeout and malformed responses; assert URL, headers, body and call count without leaking credentials. Prevent stray requests. Keep a separate contract/sandbox integration check for provider compatibility and verify official docs; do not fake the adapter method under test.',
      ),
      1 => 
      array (
        'question' => 'Which HTTP fakes decisions and evidence must be traced for \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\'?',
        'answer' => 'request assertions: For HTTP fakes, explain request assertions with concrete evidence such as header, body and connect that evidence to the decision \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\'. failure cases: For HTTP fakes, explain failure cases with concrete evidence such as timeout, error and connect that evidence to the decision \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\'. no stray calls: For HTTP fakes, explain no stray calls with concrete evidence such as stray, prevent and connect that evidence to the decision \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\'. real contract check: For HTTP fakes, explain real contract check with concrete evidence such as sandbox, integration and connect that evidence to the decision \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use HTTP fakes to resolve \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\'?',
        'answer' => 'The team is implementing HTTP fakes and must resolve this concrete requirement: An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test? Acceptance evidence covers request assertions, failure cases, no stray calls, real contract check, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in HTTP fakes while answering \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\', and which evidence confirms recovery?',
        'answer' => 'The HTTP fakes implementation answers \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\' without proving request assertions. The result can appear correct while real contract check remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing HTTP fakes and must resolve this concrete requirement: An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test? Acceptance evidence covers request assertions, failure cases, no stray calls, real contract check, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Fake success, error, timeout and malformed responses; assert URL, headers, body and call count without leaking credentials. Prevent stray requests.',
        'constraints' => 'The HTTP fakes implementation answers \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\' without proving request assertions. The result can appear correct while real contract check remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The HTTP fakes implementation answers \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\' without proving request assertions. The result can appear correct while real contract check remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The HTTP fakes guarantee no longer holds for the scenario.',
        'prevention' => 'Verify request assertions with a focused assertion, state query, log, metric, or reproducible operational check for HTTP fakes.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify real contract check with a focused assertion, state query, log, metric, or reproducible operational check for HTTP fakes.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use HTTP fakes when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add HTTP fakes when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify request assertions with a focused assertion, state query, log, metric, or reproducible operational check for HTTP fakes.',
      1 => 'Verify failure cases with a focused assertion, state query, log, metric, or reproducible operational check for HTTP fakes.',
      2 => 'Verify no stray calls with a focused assertion, state query, log, metric, or reproducible operational check for HTTP fakes.',
      3 => 'Verify real contract check with a focused assertion, state query, log, metric, or reproducible operational check for HTTP fakes.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'request assertions',
      'description' => 'For HTTP fakes, explain request assertions with concrete evidence such as header, body and connect that evidence to the decision \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\'.',
      'terms' => 
      array (
        0 => 'header',
        1 => 'body',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'header',
        ),
        1 => 
        array (
          0 => 'body',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'failure cases',
      'description' => 'For HTTP fakes, explain failure cases with concrete evidence such as timeout, error and connect that evidence to the decision \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\'.',
      'terms' => 
      array (
        0 => 'timeout',
        1 => 'error',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'timeout',
        ),
        1 => 
        array (
          0 => 'error',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'no stray calls',
      'description' => 'For HTTP fakes, explain no stray calls with concrete evidence such as stray, prevent and connect that evidence to the decision \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\'.',
      'terms' => 
      array (
        0 => 'stray',
        1 => 'prevent',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'stray',
        ),
        1 => 
        array (
          0 => 'prevent',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'real contract check',
      'description' => 'For HTTP fakes, explain real contract check with concrete evidence such as sandbox, integration and connect that evidence to the decision \'An adapter test uses Http::fake. What assertions make it useful, and what still needs a real integration test?\'.',
      'terms' => 
      array (
        0 => 'sandbox',
        1 => 'integration',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'sandbox',
        ),
        1 => 
        array (
          0 => 'integration',
        ),
      ),
      'weight' => 1,
    ),
  ),
  'sourceKeys' => 
  array (
    0 => 'http-semantics',
    1 => 'google-sre',
    2 => 'refactoring-guru-patterns',
  ),
);
