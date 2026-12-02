<?php

return array (
  'legacyKey' => '4-0',
  'slug' => 'sanctum-choices-0',
  'title' => 'Sanctum choices',
  'position' => 0,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Sanctum choices, apply it to the decision \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Use Sanctum stateful session cookies for a first-party SPA with configured stateful domains, credentialed requests and CSRF protection. Use bearer tokens for mobile, protect transport with HTTPS, restrict abilities and enforce policies.

The core idea
CORS controls browser access, not resource authorization.

Treat Sanctum choices as a contract at the boundary raised by this question: For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Sanctum choices from the scenario input through the decision point to the result for \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Sanctum choices and must resolve this concrete requirement: For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens? Acceptance evidence covers SPA cookies, CSRF, mobile bearer, abilities/policies, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Sanctum choices decision answers \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Sanctum choices implementation answers \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\' without proving SPA cookies. The result can appear correct while abilities/policies remains unverified, leaving the exact failure named by the question undetected.

Correct the Sanctum choices design for \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Sanctum choices for \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Use Sanctum stateful session cookies for a first-party SPA with configured stateful domains, credentialed requests and CSRF protection. Use bearer tokens for mobile, protect transport with HTTPS, restrict abilities and enforce policies.',
    'practical_example' => 'The team is implementing Sanctum choices and must resolve this concrete requirement: For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens? Acceptance evidence covers SPA cookies, CSRF, mobile bearer, abilities/policies, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens? Answer requirements: address SPA cookies; CSRF; mobile bearer; abilities/policies. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Use Sanctum stateful session cookies for a first-party SPA with configured stateful domains, credentialed requests and CSRF protection. Use bearer tokens for mobile, protect transport with HTTPS, restrict abilities and enforce policies. CORS controls browser access, not resource authorization. Use Sanctum stateful session cookies for a first-party SPA with configured stateful domains, credentialed requests and CSRF protection. Use bearer tokens for mobile, protect transport with HTTPS, restrict abilities and enforce policies. The main failure to prevent is: The Sanctum choices implementation answers \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\' without proving SPA cookies. The result can appear correct while abilities/policies remains unverified, leaving the exact failure named by the question undetected. Verify SPA cookies with a focused assertion, state query, log, metric, or reproducible operational check for Sanctum choices.',
    'code' => NULL,
    'reference_solution' => 'Use Sanctum stateful session cookies for a first-party SPA with configured stateful domains, credentialed requests and CSRF protection. Use bearer tokens for mobile, protect transport with HTTPS, restrict abilities and enforce policies. CORS controls browser access, not resource authorization. Use Sanctum stateful session cookies for a first-party SPA with configured stateful domains, credentialed requests and CSRF protection. Use bearer tokens for mobile, protect transport with HTTPS, restrict abilities and enforce policies. The main failure to prevent is: The Sanctum choices implementation answers \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\' without proving SPA cookies. The result can appear correct while abilities/policies remains unverified, leaving the exact failure named by the question undetected. Verify SPA cookies with a focused assertion, state query, log, metric, or reproducible operational check for Sanctum choices.',
    'common_mistake' => 'The Sanctum choices implementation answers \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\' without proving SPA cookies. The result can appear correct while abilities/policies remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Sanctum choices implementation answers \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\' without proving SPA cookies. The result can appear correct while abilities/policies remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'sanctum',
      1 => 'choices',
      2 => 'cookie',
      3 => 'session',
      4 => 'csrf',
      5 => 'bearer',
      6 => 'token',
      7 => 'polic',
      8 => 'abilit',
    ),
    'brief' => 'Use Sanctum stateful session cookies for a first-party SPA with configured stateful domains, credentialed requests and CSRF protection. Use bearer tokens for mobile, protect transport with HTTPS, restrict abilities and enforce policies.',
    'definition' => 'Use Sanctum stateful session cookies for a first-party SPA with configured stateful domains, credentialed requests and CSRF protection. Use bearer tokens for mobile, protect transport with HTTPS, restrict abilities and enforce policies. CORS controls browser access, not resource authorization.',
    'overview' => 
    array (
      'summary' => 'Use Sanctum stateful session cookies for a first-party SPA with configured stateful domains, credentialed requests and CSRF protection. Use bearer tokens for mobile, protect transport with HTTPS, restrict abilities and enforce policies.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\' can violate the Sanctum choices guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Sanctum choices, apply it to the decision \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Sanctum choices guarantees for \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'SPA cookies',
        'explanation' => 'For Sanctum choices, explain SPA cookies with concrete evidence such as cookie, session and connect that evidence to the decision \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'CSRF',
        'explanation' => 'For Sanctum choices, explain CSRF with concrete evidence such as csrf and connect that evidence to the decision \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'mobile bearer',
        'explanation' => 'For Sanctum choices, explain mobile bearer with concrete evidence such as bearer, token and connect that evidence to the decision \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'abilities/policies',
        'explanation' => 'For Sanctum choices, explain abilities/policies with concrete evidence such as polic, abilit and connect that evidence to the decision \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\', locate the first state or assumption that can violate the Sanctum choices guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'CORS controls browser access, not resource authorization.',
          1 => 'Treat Sanctum choices as a contract at the boundary raised by this question: For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Sanctum choices from the scenario input through the decision point to the result for \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'SPA cookies: For Sanctum choices, explain SPA cookies with concrete evidence such as cookie, session and connect that evidence to the decision \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\'.',
          1 => 'CSRF: For Sanctum choices, explain CSRF with concrete evidence such as csrf and connect that evidence to the decision \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\'.',
          2 => 'mobile bearer: For Sanctum choices, explain mobile bearer with concrete evidence such as bearer, token and connect that evidence to the decision \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\'.',
          3 => 'abilities/policies: For Sanctum choices, explain abilities/policies with concrete evidence such as polic, abilit and connect that evidence to the decision \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\'.',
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
          0 => 'The team is implementing Sanctum choices and must resolve this concrete requirement: For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens? Acceptance evidence covers SPA cookies, CSRF, mobile bearer, abilities/policies, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Sanctum choices decision answers \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\'.',
          1 => 'Decision: apply the Sanctum choices rule at the component that owns the invariant.',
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
          0 => 'The Sanctum choices implementation answers \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\' without proving SPA cookies. The result can appear correct while abilities/policies remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Sanctum choices design for \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Sanctum choices for \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify SPA cookies with a focused assertion, state query, log, metric, or reproducible operational check for Sanctum choices.',
          1 => 'Verify CSRF with a focused assertion, state query, log, metric, or reproducible operational check for Sanctum choices.',
          2 => 'Verify mobile bearer with a focused assertion, state query, log, metric, or reproducible operational check for Sanctum choices.',
          3 => 'Verify abilities/policies with a focused assertion, state query, log, metric, or reproducible operational check for Sanctum choices.',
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
        'title' => 'SPA cookies',
        'description' => 'For Sanctum choices, explain SPA cookies with concrete evidence such as cookie, session and connect that evidence to the decision \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\'.',
      ),
      1 => 
      array (
        'title' => 'CSRF',
        'description' => 'For Sanctum choices, explain CSRF with concrete evidence such as csrf and connect that evidence to the decision \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\'.',
      ),
      2 => 
      array (
        'title' => 'mobile bearer',
        'description' => 'For Sanctum choices, explain mobile bearer with concrete evidence such as bearer, token and connect that evidence to the decision \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\'.',
      ),
      3 => 
      array (
        'title' => 'abilities/policies',
        'description' => 'For Sanctum choices, explain abilities/policies with concrete evidence such as polic, abilit and connect that evidence to the decision \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Sanctum choices decision',
      'scenario' => 'The team is implementing Sanctum choices and must resolve this concrete requirement: For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens? Acceptance evidence covers SPA cookies, CSRF, mobile bearer, abilities/policies, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?',
      'decision' => 'Use Sanctum stateful session cookies for a first-party SPA with configured stateful domains, credentialed requests and CSRF protection. Use bearer tokens for mobile, protect transport with HTTPS, restrict abilities and enforce policies.',
      'outcome' => 'An observable result that satisfies the Sanctum choices guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Sanctum choices design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Sanctum choices worked artifact',
        'purpose' => 'Inspect how the Sanctum choices decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Sanctum choices decision must protect.',
        ),
        'content' => 'Decision: Sanctum choices
Question: For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?
Required guarantee: Use Sanctum stateful session cookies for a first-party SPA with configured stateful domains, credentialed requests and CSRF protection. Use bearer tokens for mobile, protect transport with HTTPS, restrict abilities and enforce policies.
Failure to prevent: The Sanctum choices implementation answers \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\' without proving SPA cookies. The result can appear correct while abilities/policies remains unverified, leaving the exact failure named by the question undetected.
Evidence: SPA cookies; CSRF; mobile bearer; abilities/policies',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Sanctum choices.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Sanctum choices guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Sanctum choices implementation answers \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\' without proving SPA cookies. The result can appear correct while abilities/policies remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Sanctum choices result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Sanctum choices and must resolve this concrete requirement: For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens? Acceptance evidence covers SPA cookies, CSRF, mobile bearer, abilities/policies, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Sanctum choices implementation answers \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\' without proving SPA cookies. The result can appear correct while abilities/policies remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify SPA cookies with a focused assertion, state query, log, metric, or reproducible operational check for Sanctum choices.',
        1 => 'Verify CSRF with a focused assertion, state query, log, metric, or reproducible operational check for Sanctum choices.',
        2 => 'Verify mobile bearer with a focused assertion, state query, log, metric, or reproducible operational check for Sanctum choices.',
        3 => 'Verify abilities/policies with a focused assertion, state query, log, metric, or reproducible operational check for Sanctum choices.',
      ),
      'verification' => 
      array (
        0 => 'Verify SPA cookies with a focused assertion, state query, log, metric, or reproducible operational check for Sanctum choices.',
        1 => 'Verify CSRF with a focused assertion, state query, log, metric, or reproducible operational check for Sanctum choices.',
        2 => 'Verify mobile bearer with a focused assertion, state query, log, metric, or reproducible operational check for Sanctum choices.',
        3 => 'Verify abilities/policies with a focused assertion, state query, log, metric, or reproducible operational check for Sanctum choices.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Sanctum choices provide when answering \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\'?',
        'answer' => 'Use Sanctum stateful session cookies for a first-party SPA with configured stateful domains, credentialed requests and CSRF protection. Use bearer tokens for mobile, protect transport with HTTPS, restrict abilities and enforce policies. CORS controls browser access, not resource authorization.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Sanctum choices decisions and evidence must be traced for \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\'?',
        'answer' => 'SPA cookies: For Sanctum choices, explain SPA cookies with concrete evidence such as cookie, session and connect that evidence to the decision \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\'. CSRF: For Sanctum choices, explain CSRF with concrete evidence such as csrf and connect that evidence to the decision \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\'. mobile bearer: For Sanctum choices, explain mobile bearer with concrete evidence such as bearer, token and connect that evidence to the decision \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\'. abilities/policies: For Sanctum choices, explain abilities/policies with concrete evidence such as polic, abilit and connect that evidence to the decision \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Sanctum choices to resolve \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\'?',
        'answer' => 'The team is implementing Sanctum choices and must resolve this concrete requirement: For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens? Acceptance evidence covers SPA cookies, CSRF, mobile bearer, abilities/policies, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Sanctum choices while answering \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\', and which evidence confirms recovery?',
        'answer' => 'The Sanctum choices implementation answers \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\' without proving SPA cookies. The result can appear correct while abilities/policies remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Sanctum choices',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Sanctum choices guarantee with the simplest alternative that could answer \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Sanctum choices, trade off SPA cookies against implementation complexity and the cost of proving its evidence in production for \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\'.',
          1 => 'For Sanctum choices, trade off CSRF against implementation complexity and the cost of proving its evidence in production for \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\'.',
          2 => 'For Sanctum choices, trade off mobile bearer against implementation complexity and the cost of proving its evidence in production for \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\'.',
          3 => 'For Sanctum choices, trade off abilities/policies against implementation complexity and the cost of proving its evidence in production for \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\'.',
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
        'term' => 'SPA cookies',
        'definition' => 'For Sanctum choices, explain SPA cookies with concrete evidence such as cookie, session and connect that evidence to the decision \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\'. Evidence vocabulary: cookie, session.',
      ),
      1 => 
      array (
        'term' => 'CSRF',
        'definition' => 'For Sanctum choices, explain CSRF with concrete evidence such as csrf and connect that evidence to the decision \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\'. Evidence vocabulary: csrf.',
      ),
      2 => 
      array (
        'term' => 'mobile bearer',
        'definition' => 'For Sanctum choices, explain mobile bearer with concrete evidence such as bearer, token and connect that evidence to the decision \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\'. Evidence vocabulary: bearer, token.',
      ),
      3 => 
      array (
        'term' => 'abilities/policies',
        'definition' => 'For Sanctum choices, explain abilities/policies with concrete evidence such as polic, abilit and connect that evidence to the decision \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\'. Evidence vocabulary: polic, abilit.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Sanctum choices provide when answering \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\'?',
        'answer' => 'Use Sanctum stateful session cookies for a first-party SPA with configured stateful domains, credentialed requests and CSRF protection. Use bearer tokens for mobile, protect transport with HTTPS, restrict abilities and enforce policies. CORS controls browser access, not resource authorization.',
      ),
      1 => 
      array (
        'question' => 'Which Sanctum choices decisions and evidence must be traced for \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\'?',
        'answer' => 'SPA cookies: For Sanctum choices, explain SPA cookies with concrete evidence such as cookie, session and connect that evidence to the decision \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\'. CSRF: For Sanctum choices, explain CSRF with concrete evidence such as csrf and connect that evidence to the decision \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\'. mobile bearer: For Sanctum choices, explain mobile bearer with concrete evidence such as bearer, token and connect that evidence to the decision \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\'. abilities/policies: For Sanctum choices, explain abilities/policies with concrete evidence such as polic, abilit and connect that evidence to the decision \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Sanctum choices to resolve \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\'?',
        'answer' => 'The team is implementing Sanctum choices and must resolve this concrete requirement: For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens? Acceptance evidence covers SPA cookies, CSRF, mobile bearer, abilities/policies, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Sanctum choices while answering \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\', and which evidence confirms recovery?',
        'answer' => 'The Sanctum choices implementation answers \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\' without proving SPA cookies. The result can appear correct while abilities/policies remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Sanctum choices and must resolve this concrete requirement: For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens? Acceptance evidence covers SPA cookies, CSRF, mobile bearer, abilities/policies, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Use Sanctum stateful session cookies for a first-party SPA with configured stateful domains, credentialed requests and CSRF protection. Use bearer tokens for mobile, protect transport with HTTPS, restrict abilities and enforce policies.',
        'constraints' => 'The Sanctum choices implementation answers \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\' without proving SPA cookies. The result can appear correct while abilities/policies remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Sanctum choices implementation answers \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\' without proving SPA cookies. The result can appear correct while abilities/policies remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Sanctum choices guarantee no longer holds for the scenario.',
        'prevention' => 'Verify SPA cookies with a focused assertion, state query, log, metric, or reproducible operational check for Sanctum choices.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify abilities/policies with a focused assertion, state query, log, metric, or reproducible operational check for Sanctum choices.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Sanctum choices when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Sanctum choices when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify SPA cookies with a focused assertion, state query, log, metric, or reproducible operational check for Sanctum choices.',
      1 => 'Verify CSRF with a focused assertion, state query, log, metric, or reproducible operational check for Sanctum choices.',
      2 => 'Verify mobile bearer with a focused assertion, state query, log, metric, or reproducible operational check for Sanctum choices.',
      3 => 'Verify abilities/policies with a focused assertion, state query, log, metric, or reproducible operational check for Sanctum choices.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'SPA cookies',
      'description' => 'For Sanctum choices, explain SPA cookies with concrete evidence such as cookie, session and connect that evidence to the decision \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\'.',
      'terms' => 
      array (
        0 => 'cookie',
        1 => 'session',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'cookie',
        ),
        1 => 
        array (
          0 => 'session',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'CSRF',
      'description' => 'For Sanctum choices, explain CSRF with concrete evidence such as csrf and connect that evidence to the decision \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\'.',
      'terms' => 
      array (
        0 => 'csrf',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'csrf',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'mobile bearer',
      'description' => 'For Sanctum choices, explain mobile bearer with concrete evidence such as bearer, token and connect that evidence to the decision \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\'.',
      'terms' => 
      array (
        0 => 'bearer',
        1 => 'token',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'bearer',
        ),
        1 => 
        array (
          0 => 'token',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'abilities/policies',
      'description' => 'For Sanctum choices, explain abilities/policies with concrete evidence such as polic, abilit and connect that evidence to the decision \'For a first-party SPA and a mobile client, how would you choose between Sanctum cookie authentication and API tokens?\'.',
      'terms' => 
      array (
        0 => 'polic',
        1 => 'abilit',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'polic',
        ),
        1 => 
        array (
          0 => 'abilit',
        ),
      ),
      'weight' => 1,
    ),
  ),
  'sourceKeys' => 
  array (
    0 => 'laravel-docs',
    1 => 'owasp-top-ten',
    2 => 'oauth-bcp',
  ),
);
