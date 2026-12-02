<?php

return array (
  'legacyKey' => '21-0',
  'slug' => 'ssrf-in-url-imports-0',
  'title' => 'SSRF in URL imports',
  'position' => 0,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind SSRF in URL imports, apply it to the decision \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Prefer an allowlisted source or direct upload. Restrict schemes, destinations and ports; reject private/link-local addresses across DNS resolution and redirects, enforce outbound network policy and bound size/time.

The core idea
Use a hardened fetch path, validate content and test bypasses without accessing real internal secrets.

Treat SSRF in URL imports as a contract at the boundary raised by this question: An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace SSRF in URL imports from the scenario input through the decision point to the result for \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing SSRF in URL imports and must resolve this concrete requirement: An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it? Acceptance evidence covers destination allowlist, private IP redirects, network enforcement, limits tests, so the review can distinguish the intended result from a superficially successful implementation.

A defensible SSRF in URL imports decision answers \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The SSRF in URL imports implementation answers \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\' without proving destination allowlist. The result can appear correct while limits tests remains unverified, leaving the exact failure named by the question undetected.

Correct the SSRF in URL imports design for \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of SSRF in URL imports for \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Prefer an allowlisted source or direct upload. Restrict schemes, destinations and ports; reject private/link-local addresses across DNS resolution and redirects, enforce outbound network policy and bound size/time.',
    'practical_example' => 'The team is implementing SSRF in URL imports and must resolve this concrete requirement: An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it? Acceptance evidence covers destination allowlist, private IP redirects, network enforcement, limits tests, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it? Answer requirements: address destination allowlist; private IP redirects; network enforcement; limits tests. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Prefer an allowlisted source or direct upload. Restrict schemes, destinations and ports; reject private/link-local addresses across DNS resolution and redirects, enforce outbound network policy and bound size/time. Use a hardened fetch path, validate content and test bypasses without accessing real internal secrets. Prefer an allowlisted source or direct upload. Restrict schemes, destinations and ports; reject private/link-local addresses across DNS resolution and redirects, enforce outbound network policy and bound size/time. The main failure to prevent is: The SSRF in URL imports implementation answers \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\' without proving destination allowlist. The result can appear correct while limits tests remains unverified, leaving the exact failure named by the question undetected. Verify destination allowlist with a focused assertion, state query, log, metric, or reproducible operational check for SSRF in URL imports.',
    'code' => NULL,
    'reference_solution' => 'Prefer an allowlisted source or direct upload. Restrict schemes, destinations and ports; reject private/link-local addresses across DNS resolution and redirects, enforce outbound network policy and bound size/time. Use a hardened fetch path, validate content and test bypasses without accessing real internal secrets. Prefer an allowlisted source or direct upload. Restrict schemes, destinations and ports; reject private/link-local addresses across DNS resolution and redirects, enforce outbound network policy and bound size/time. The main failure to prevent is: The SSRF in URL imports implementation answers \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\' without proving destination allowlist. The result can appear correct while limits tests remains unverified, leaving the exact failure named by the question undetected. Verify destination allowlist with a focused assertion, state query, log, metric, or reproducible operational check for SSRF in URL imports.',
    'common_mistake' => 'The SSRF in URL imports implementation answers \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\' without proving destination allowlist. The result can appear correct while limits tests remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The SSRF in URL imports implementation answers \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\' without proving destination allowlist. The result can appear correct while limits tests remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'ssrf',
      1 => 'url',
      2 => 'imports',
      3 => 'allowlist',
      4 => 'private',
      5 => 'redirect',
      6 => 'egress',
      7 => 'network',
      8 => 'test',
      9 => 'timeout',
    ),
    'brief' => 'Prefer an allowlisted source or direct upload. Restrict schemes, destinations and ports; reject private/link-local addresses across DNS resolution and redirects, enforce outbound network policy and bound size/time.',
    'definition' => 'Prefer an allowlisted source or direct upload. Restrict schemes, destinations and ports; reject private/link-local addresses across DNS resolution and redirects, enforce outbound network policy and bound size/time. Use a hardened fetch path, validate content and test bypasses without accessing real internal secrets.',
    'overview' => 
    array (
      'summary' => 'Prefer an allowlisted source or direct upload. Restrict schemes, destinations and ports; reject private/link-local addresses across DNS resolution and redirects, enforce outbound network policy and bound size/time.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\' can violate the SSRF in URL imports guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind SSRF in URL imports, apply it to the decision \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what SSRF in URL imports guarantees for \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'destination allowlist',
        'explanation' => 'For SSRF in URL imports, explain destination allowlist with concrete evidence such as allowlist and connect that evidence to the decision \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'private IP redirects',
        'explanation' => 'For SSRF in URL imports, explain private IP redirects with concrete evidence such as private, redirect and connect that evidence to the decision \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'network enforcement',
        'explanation' => 'For SSRF in URL imports, explain network enforcement with concrete evidence such as egress, network and connect that evidence to the decision \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'limits tests',
        'explanation' => 'For SSRF in URL imports, explain limits tests with concrete evidence such as test, timeout and connect that evidence to the decision \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\', locate the first state or assumption that can violate the SSRF in URL imports guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Use a hardened fetch path, validate content and test bypasses without accessing real internal secrets.',
          1 => 'Treat SSRF in URL imports as a contract at the boundary raised by this question: An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace SSRF in URL imports from the scenario input through the decision point to the result for \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'destination allowlist: For SSRF in URL imports, explain destination allowlist with concrete evidence such as allowlist and connect that evidence to the decision \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\'.',
          1 => 'private IP redirects: For SSRF in URL imports, explain private IP redirects with concrete evidence such as private, redirect and connect that evidence to the decision \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\'.',
          2 => 'network enforcement: For SSRF in URL imports, explain network enforcement with concrete evidence such as egress, network and connect that evidence to the decision \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\'.',
          3 => 'limits tests: For SSRF in URL imports, explain limits tests with concrete evidence such as test, timeout and connect that evidence to the decision \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\'.',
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
          0 => 'The team is implementing SSRF in URL imports and must resolve this concrete requirement: An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it? Acceptance evidence covers destination allowlist, private IP redirects, network enforcement, limits tests, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible SSRF in URL imports decision answers \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\'.',
          1 => 'Decision: apply the SSRF in URL imports rule at the component that owns the invariant.',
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
          0 => 'The SSRF in URL imports implementation answers \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\' without proving destination allowlist. The result can appear correct while limits tests remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the SSRF in URL imports design for \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of SSRF in URL imports for \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify destination allowlist with a focused assertion, state query, log, metric, or reproducible operational check for SSRF in URL imports.',
          1 => 'Verify private IP redirects with a focused assertion, state query, log, metric, or reproducible operational check for SSRF in URL imports.',
          2 => 'Verify network enforcement with a focused assertion, state query, log, metric, or reproducible operational check for SSRF in URL imports.',
          3 => 'Verify limits tests with a focused assertion, state query, log, metric, or reproducible operational check for SSRF in URL imports.',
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
        'title' => 'destination allowlist',
        'description' => 'For SSRF in URL imports, explain destination allowlist with concrete evidence such as allowlist and connect that evidence to the decision \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\'.',
      ),
      1 => 
      array (
        'title' => 'private IP redirects',
        'description' => 'For SSRF in URL imports, explain private IP redirects with concrete evidence such as private, redirect and connect that evidence to the decision \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\'.',
      ),
      2 => 
      array (
        'title' => 'network enforcement',
        'description' => 'For SSRF in URL imports, explain network enforcement with concrete evidence such as egress, network and connect that evidence to the decision \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\'.',
      ),
      3 => 
      array (
        'title' => 'limits tests',
        'description' => 'For SSRF in URL imports, explain limits tests with concrete evidence such as test, timeout and connect that evidence to the decision \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete SSRF in URL imports decision',
      'scenario' => 'The team is implementing SSRF in URL imports and must resolve this concrete requirement: An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it? Acceptance evidence covers destination allowlist, private IP redirects, network enforcement, limits tests, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?',
      'decision' => 'Prefer an allowlisted source or direct upload. Restrict schemes, destinations and ports; reject private/link-local addresses across DNS resolution and redirects, enforce outbound network policy and bound size/time.',
      'outcome' => 'An observable result that satisfies the SSRF in URL imports guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the SSRF in URL imports design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'SSRF in URL imports worked artifact',
        'purpose' => 'Inspect how the SSRF in URL imports decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the SSRF in URL imports decision must protect.',
        ),
        'content' => 'Decision: SSRF in URL imports
Question: An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?
Required guarantee: Prefer an allowlisted source or direct upload. Restrict schemes, destinations and ports; reject private/link-local addresses across DNS resolution and redirects, enforce outbound network policy and bound size/time.
Failure to prevent: The SSRF in URL imports implementation answers \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\' without proving destination allowlist. The result can appear correct while limits tests remains unverified, leaving the exact failure named by the question undetected.
Evidence: destination allowlist; private IP redirects; network enforcement; limits tests',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for SSRF in URL imports.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the SSRF in URL imports guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The SSRF in URL imports implementation answers \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\' without proving destination allowlist. The result can appear correct while limits tests remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The SSRF in URL imports result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing SSRF in URL imports and must resolve this concrete requirement: An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it? Acceptance evidence covers destination allowlist, private IP redirects, network enforcement, limits tests, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The SSRF in URL imports implementation answers \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\' without proving destination allowlist. The result can appear correct while limits tests remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify destination allowlist with a focused assertion, state query, log, metric, or reproducible operational check for SSRF in URL imports.',
        1 => 'Verify private IP redirects with a focused assertion, state query, log, metric, or reproducible operational check for SSRF in URL imports.',
        2 => 'Verify network enforcement with a focused assertion, state query, log, metric, or reproducible operational check for SSRF in URL imports.',
        3 => 'Verify limits tests with a focused assertion, state query, log, metric, or reproducible operational check for SSRF in URL imports.',
      ),
      'verification' => 
      array (
        0 => 'Verify destination allowlist with a focused assertion, state query, log, metric, or reproducible operational check for SSRF in URL imports.',
        1 => 'Verify private IP redirects with a focused assertion, state query, log, metric, or reproducible operational check for SSRF in URL imports.',
        2 => 'Verify network enforcement with a focused assertion, state query, log, metric, or reproducible operational check for SSRF in URL imports.',
        3 => 'Verify limits tests with a focused assertion, state query, log, metric, or reproducible operational check for SSRF in URL imports.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does SSRF in URL imports provide when answering \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\'?',
        'answer' => 'Prefer an allowlisted source or direct upload. Restrict schemes, destinations and ports; reject private/link-local addresses across DNS resolution and redirects, enforce outbound network policy and bound size/time. Use a hardened fetch path, validate content and test bypasses without accessing real internal secrets.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which SSRF in URL imports decisions and evidence must be traced for \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\'?',
        'answer' => 'destination allowlist: For SSRF in URL imports, explain destination allowlist with concrete evidence such as allowlist and connect that evidence to the decision \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\'. private IP redirects: For SSRF in URL imports, explain private IP redirects with concrete evidence such as private, redirect and connect that evidence to the decision \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\'. network enforcement: For SSRF in URL imports, explain network enforcement with concrete evidence such as egress, network and connect that evidence to the decision \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\'. limits tests: For SSRF in URL imports, explain limits tests with concrete evidence such as test, timeout and connect that evidence to the decision \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use SSRF in URL imports to resolve \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\'?',
        'answer' => 'The team is implementing SSRF in URL imports and must resolve this concrete requirement: An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it? Acceptance evidence covers destination allowlist, private IP redirects, network enforcement, limits tests, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in SSRF in URL imports while answering \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\', and which evidence confirms recovery?',
        'answer' => 'The SSRF in URL imports implementation answers \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\' without proving destination allowlist. The result can appear correct while limits tests remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for SSRF in URL imports',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the SSRF in URL imports guarantee with the simplest alternative that could answer \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For SSRF in URL imports, trade off destination allowlist against implementation complexity and the cost of proving its evidence in production for \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\'.',
          1 => 'For SSRF in URL imports, trade off private IP redirects against implementation complexity and the cost of proving its evidence in production for \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\'.',
          2 => 'For SSRF in URL imports, trade off network enforcement against implementation complexity and the cost of proving its evidence in production for \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\'.',
          3 => 'For SSRF in URL imports, trade off limits tests against implementation complexity and the cost of proving its evidence in production for \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\'.',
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
        'term' => 'destination allowlist',
        'definition' => 'For SSRF in URL imports, explain destination allowlist with concrete evidence such as allowlist and connect that evidence to the decision \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\'. Evidence vocabulary: allowlist.',
      ),
      1 => 
      array (
        'term' => 'private IP redirects',
        'definition' => 'For SSRF in URL imports, explain private IP redirects with concrete evidence such as private, redirect and connect that evidence to the decision \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\'. Evidence vocabulary: private, redirect.',
      ),
      2 => 
      array (
        'term' => 'network enforcement',
        'definition' => 'For SSRF in URL imports, explain network enforcement with concrete evidence such as egress, network and connect that evidence to the decision \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\'. Evidence vocabulary: egress, network.',
      ),
      3 => 
      array (
        'term' => 'limits tests',
        'definition' => 'For SSRF in URL imports, explain limits tests with concrete evidence such as test, timeout and connect that evidence to the decision \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\'. Evidence vocabulary: test, timeout.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does SSRF in URL imports provide when answering \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\'?',
        'answer' => 'Prefer an allowlisted source or direct upload. Restrict schemes, destinations and ports; reject private/link-local addresses across DNS resolution and redirects, enforce outbound network policy and bound size/time. Use a hardened fetch path, validate content and test bypasses without accessing real internal secrets.',
      ),
      1 => 
      array (
        'question' => 'Which SSRF in URL imports decisions and evidence must be traced for \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\'?',
        'answer' => 'destination allowlist: For SSRF in URL imports, explain destination allowlist with concrete evidence such as allowlist and connect that evidence to the decision \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\'. private IP redirects: For SSRF in URL imports, explain private IP redirects with concrete evidence such as private, redirect and connect that evidence to the decision \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\'. network enforcement: For SSRF in URL imports, explain network enforcement with concrete evidence such as egress, network and connect that evidence to the decision \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\'. limits tests: For SSRF in URL imports, explain limits tests with concrete evidence such as test, timeout and connect that evidence to the decision \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use SSRF in URL imports to resolve \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\'?',
        'answer' => 'The team is implementing SSRF in URL imports and must resolve this concrete requirement: An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it? Acceptance evidence covers destination allowlist, private IP redirects, network enforcement, limits tests, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in SSRF in URL imports while answering \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\', and which evidence confirms recovery?',
        'answer' => 'The SSRF in URL imports implementation answers \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\' without proving destination allowlist. The result can appear correct while limits tests remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing SSRF in URL imports and must resolve this concrete requirement: An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it? Acceptance evidence covers destination allowlist, private IP redirects, network enforcement, limits tests, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Prefer an allowlisted source or direct upload. Restrict schemes, destinations and ports; reject private/link-local addresses across DNS resolution and redirects, enforce outbound network policy and bound size/time.',
        'constraints' => 'The SSRF in URL imports implementation answers \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\' without proving destination allowlist. The result can appear correct while limits tests remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The SSRF in URL imports implementation answers \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\' without proving destination allowlist. The result can appear correct while limits tests remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The SSRF in URL imports guarantee no longer holds for the scenario.',
        'prevention' => 'Verify destination allowlist with a focused assertion, state query, log, metric, or reproducible operational check for SSRF in URL imports.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify limits tests with a focused assertion, state query, log, metric, or reproducible operational check for SSRF in URL imports.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use SSRF in URL imports when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add SSRF in URL imports when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify destination allowlist with a focused assertion, state query, log, metric, or reproducible operational check for SSRF in URL imports.',
      1 => 'Verify private IP redirects with a focused assertion, state query, log, metric, or reproducible operational check for SSRF in URL imports.',
      2 => 'Verify network enforcement with a focused assertion, state query, log, metric, or reproducible operational check for SSRF in URL imports.',
      3 => 'Verify limits tests with a focused assertion, state query, log, metric, or reproducible operational check for SSRF in URL imports.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'destination allowlist',
      'description' => 'For SSRF in URL imports, explain destination allowlist with concrete evidence such as allowlist and connect that evidence to the decision \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\'.',
      'terms' => 
      array (
        0 => 'allowlist',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'allowlist',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'private IP redirects',
      'description' => 'For SSRF in URL imports, explain private IP redirects with concrete evidence such as private, redirect and connect that evidence to the decision \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\'.',
      'terms' => 
      array (
        0 => 'private',
        1 => 'redirect',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'private',
        ),
        1 => 
        array (
          0 => 'redirect',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'network enforcement',
      'description' => 'For SSRF in URL imports, explain network enforcement with concrete evidence such as egress, network and connect that evidence to the decision \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\'.',
      'terms' => 
      array (
        0 => 'egress',
        1 => 'network',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'egress',
        ),
        1 => 
        array (
          0 => 'network',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'limits tests',
      'description' => 'For SSRF in URL imports, explain limits tests with concrete evidence such as test, timeout and connect that evidence to the decision \'An endpoint fetches a user-supplied URL to import an avatar. How could SSRF occur and how do you prevent it?\'.',
      'terms' => 
      array (
        0 => 'test',
        1 => 'timeout',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'test',
        ),
        1 => 
        array (
          0 => 'timeout',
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
