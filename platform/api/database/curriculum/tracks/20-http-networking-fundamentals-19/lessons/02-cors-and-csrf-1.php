<?php

return array (
  'legacyKey' => '19-1',
  'slug' => 'cors-and-csrf-1',
  'title' => 'CORS and CSRF',
  'position' => 1,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind CORS and CSRF, apply it to the decision \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'CORS is a browser cross-origin access policy, not an authorization boundary or universal request blocker. Cookie-authenticated state-changing requests need CSRF defenses, correct SameSite settings and origin checks as appropriate.

The core idea
Configure exact trusted origins and credentials carefully; test preflight and actual requests without treating CORS as API security.

Treat CORS and CSRF as a contract at the boundary raised by this question: Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace CORS and CSRF from the scenario input through the decision point to the result for \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing CORS and CSRF and must resolve this concrete requirement: Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat. Acceptance evidence covers CORS purpose, ambient cookies, CSRF defense, configuration tests, so the review can distinguish the intended result from a superficially successful implementation.

A defensible CORS and CSRF decision answers \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The CORS and CSRF implementation answers \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\' without proving CORS purpose. The result can appear correct while configuration tests remains unverified, leaving the exact failure named by the question undetected.

Correct the CORS and CSRF design for \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of CORS and CSRF for \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'CORS is a browser cross-origin access policy, not an authorization boundary or universal request blocker. Cookie-authenticated state-changing requests need CSRF defenses, correct SameSite settings and origin checks as appropriate.',
    'practical_example' => 'The team is implementing CORS and CSRF and must resolve this concrete requirement: Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat. Acceptance evidence covers CORS purpose, ambient cookies, CSRF defense, configuration tests, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat. Answer requirements: address CORS purpose; ambient cookies; CSRF defense; configuration tests. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'CORS is a browser cross-origin access policy, not an authorization boundary or universal request blocker. Cookie-authenticated state-changing requests need CSRF defenses, correct SameSite settings and origin checks as appropriate. Configure exact trusted origins and credentials carefully; test preflight and actual requests without treating CORS as API security. CORS is a browser cross-origin access policy, not an authorization boundary or universal request blocker. Cookie-authenticated state-changing requests need CSRF defenses, correct SameSite settings and origin checks as appropriate. The main failure to prevent is: The CORS and CSRF implementation answers \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\' without proving CORS purpose. The result can appear correct while configuration tests remains unverified, leaving the exact failure named by the question undetected. Verify CORS purpose with a focused assertion, state query, log, metric, or reproducible operational check for CORS and CSRF.',
    'code' => NULL,
    'reference_solution' => 'CORS is a browser cross-origin access policy, not an authorization boundary or universal request blocker. Cookie-authenticated state-changing requests need CSRF defenses, correct SameSite settings and origin checks as appropriate. Configure exact trusted origins and credentials carefully; test preflight and actual requests without treating CORS as API security. CORS is a browser cross-origin access policy, not an authorization boundary or universal request blocker. Cookie-authenticated state-changing requests need CSRF defenses, correct SameSite settings and origin checks as appropriate. The main failure to prevent is: The CORS and CSRF implementation answers \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\' without proving CORS purpose. The result can appear correct while configuration tests remains unverified, leaving the exact failure named by the question undetected. Verify CORS purpose with a focused assertion, state query, log, metric, or reproducible operational check for CORS and CSRF.',
    'common_mistake' => 'The CORS and CSRF implementation answers \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\' without proving CORS purpose. The result can appear correct while configuration tests remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The CORS and CSRF implementation answers \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\' without proving CORS purpose. The result can appear correct while configuration tests remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'cors',
      1 => 'and',
      2 => 'csrf',
      3 => 'browser',
      4 => 'origin',
      5 => 'cookie',
      6 => 'test',
      7 => 'preflight',
    ),
    'brief' => 'CORS is a browser cross-origin access policy, not an authorization boundary or universal request blocker. Cookie-authenticated state-changing requests need CSRF defenses, correct SameSite settings and origin checks as appropriate.',
    'definition' => 'CORS is a browser cross-origin access policy, not an authorization boundary or universal request blocker. Cookie-authenticated state-changing requests need CSRF defenses, correct SameSite settings and origin checks as appropriate. Configure exact trusted origins and credentials carefully; test preflight and actual requests without treating CORS as API security.',
    'overview' => 
    array (
      'summary' => 'CORS is a browser cross-origin access policy, not an authorization boundary or universal request blocker. Cookie-authenticated state-changing requests need CSRF defenses, correct SameSite settings and origin checks as appropriate.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\' can violate the CORS and CSRF guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind CORS and CSRF, apply it to the decision \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what CORS and CSRF guarantees for \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'CORS purpose',
        'explanation' => 'For CORS and CSRF, explain CORS purpose with concrete evidence such as browser, origin and connect that evidence to the decision \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'ambient cookies',
        'explanation' => 'For CORS and CSRF, explain ambient cookies with concrete evidence such as cookie and connect that evidence to the decision \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'CSRF defense',
        'explanation' => 'For CORS and CSRF, explain CSRF defense with concrete evidence such as csrf and connect that evidence to the decision \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'configuration tests',
        'explanation' => 'For CORS and CSRF, explain configuration tests with concrete evidence such as test, preflight and connect that evidence to the decision \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\', locate the first state or assumption that can violate the CORS and CSRF guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Configure exact trusted origins and credentials carefully; test preflight and actual requests without treating CORS as API security.',
          1 => 'Treat CORS and CSRF as a contract at the boundary raised by this question: Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace CORS and CSRF from the scenario input through the decision point to the result for \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'CORS purpose: For CORS and CSRF, explain CORS purpose with concrete evidence such as browser, origin and connect that evidence to the decision \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\'.',
          1 => 'ambient cookies: For CORS and CSRF, explain ambient cookies with concrete evidence such as cookie and connect that evidence to the decision \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\'.',
          2 => 'CSRF defense: For CORS and CSRF, explain CSRF defense with concrete evidence such as csrf and connect that evidence to the decision \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\'.',
          3 => 'configuration tests: For CORS and CSRF, explain configuration tests with concrete evidence such as test, preflight and connect that evidence to the decision \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\'.',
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
          0 => 'The team is implementing CORS and CSRF and must resolve this concrete requirement: Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat. Acceptance evidence covers CORS purpose, ambient cookies, CSRF defense, configuration tests, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible CORS and CSRF decision answers \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\'.',
          1 => 'Decision: apply the CORS and CSRF rule at the component that owns the invariant.',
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
          0 => 'The CORS and CSRF implementation answers \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\' without proving CORS purpose. The result can appear correct while configuration tests remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the CORS and CSRF design for \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of CORS and CSRF for \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify CORS purpose with a focused assertion, state query, log, metric, or reproducible operational check for CORS and CSRF.',
          1 => 'Verify ambient cookies with a focused assertion, state query, log, metric, or reproducible operational check for CORS and CSRF.',
          2 => 'Verify CSRF defense with a focused assertion, state query, log, metric, or reproducible operational check for CORS and CSRF.',
          3 => 'Verify configuration tests with a focused assertion, state query, log, metric, or reproducible operational check for CORS and CSRF.',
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
        'title' => 'CORS purpose',
        'description' => 'For CORS and CSRF, explain CORS purpose with concrete evidence such as browser, origin and connect that evidence to the decision \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\'.',
      ),
      1 => 
      array (
        'title' => 'ambient cookies',
        'description' => 'For CORS and CSRF, explain ambient cookies with concrete evidence such as cookie and connect that evidence to the decision \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\'.',
      ),
      2 => 
      array (
        'title' => 'CSRF defense',
        'description' => 'For CORS and CSRF, explain CSRF defense with concrete evidence such as csrf and connect that evidence to the decision \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\'.',
      ),
      3 => 
      array (
        'title' => 'configuration tests',
        'description' => 'For CORS and CSRF, explain configuration tests with concrete evidence such as test, preflight and connect that evidence to the decision \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete CORS and CSRF decision',
      'scenario' => 'The team is implementing CORS and CSRF and must resolve this concrete requirement: Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat. Acceptance evidence covers CORS purpose, ambient cookies, CSRF defense, configuration tests, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.',
      'decision' => 'CORS is a browser cross-origin access policy, not an authorization boundary or universal request blocker. Cookie-authenticated state-changing requests need CSRF defenses, correct SameSite settings and origin checks as appropriate.',
      'outcome' => 'An observable result that satisfies the CORS and CSRF guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the CORS and CSRF design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'CORS and CSRF worked artifact',
        'purpose' => 'Inspect how the CORS and CSRF decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the CORS and CSRF decision must protect.',
        ),
        'content' => 'Decision: CORS and CSRF
Question: Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.
Required guarantee: CORS is a browser cross-origin access policy, not an authorization boundary or universal request blocker. Cookie-authenticated state-changing requests need CSRF defenses, correct SameSite settings and origin checks as appropriate.
Failure to prevent: The CORS and CSRF implementation answers \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\' without proving CORS purpose. The result can appear correct while configuration tests remains unverified, leaving the exact failure named by the question undetected.
Evidence: CORS purpose; ambient cookies; CSRF defense; configuration tests',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for CORS and CSRF.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the CORS and CSRF guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The CORS and CSRF implementation answers \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\' without proving CORS purpose. The result can appear correct while configuration tests remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The CORS and CSRF result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing CORS and CSRF and must resolve this concrete requirement: Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat. Acceptance evidence covers CORS purpose, ambient cookies, CSRF defense, configuration tests, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The CORS and CSRF implementation answers \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\' without proving CORS purpose. The result can appear correct while configuration tests remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify CORS purpose with a focused assertion, state query, log, metric, or reproducible operational check for CORS and CSRF.',
        1 => 'Verify ambient cookies with a focused assertion, state query, log, metric, or reproducible operational check for CORS and CSRF.',
        2 => 'Verify CSRF defense with a focused assertion, state query, log, metric, or reproducible operational check for CORS and CSRF.',
        3 => 'Verify configuration tests with a focused assertion, state query, log, metric, or reproducible operational check for CORS and CSRF.',
      ),
      'verification' => 
      array (
        0 => 'Verify CORS purpose with a focused assertion, state query, log, metric, or reproducible operational check for CORS and CSRF.',
        1 => 'Verify ambient cookies with a focused assertion, state query, log, metric, or reproducible operational check for CORS and CSRF.',
        2 => 'Verify CSRF defense with a focused assertion, state query, log, metric, or reproducible operational check for CORS and CSRF.',
        3 => 'Verify configuration tests with a focused assertion, state query, log, metric, or reproducible operational check for CORS and CSRF.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does CORS and CSRF provide when answering \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\'?',
        'answer' => 'CORS is a browser cross-origin access policy, not an authorization boundary or universal request blocker. Cookie-authenticated state-changing requests need CSRF defenses, correct SameSite settings and origin checks as appropriate. Configure exact trusted origins and credentials carefully; test preflight and actual requests without treating CORS as API security.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which CORS and CSRF decisions and evidence must be traced for \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\'?',
        'answer' => 'CORS purpose: For CORS and CSRF, explain CORS purpose with concrete evidence such as browser, origin and connect that evidence to the decision \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\'. ambient cookies: For CORS and CSRF, explain ambient cookies with concrete evidence such as cookie and connect that evidence to the decision \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\'. CSRF defense: For CORS and CSRF, explain CSRF defense with concrete evidence such as csrf and connect that evidence to the decision \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\'. configuration tests: For CORS and CSRF, explain configuration tests with concrete evidence such as test, preflight and connect that evidence to the decision \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use CORS and CSRF to resolve \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\'?',
        'answer' => 'The team is implementing CORS and CSRF and must resolve this concrete requirement: Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat. Acceptance evidence covers CORS purpose, ambient cookies, CSRF defense, configuration tests, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in CORS and CSRF while answering \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\', and which evidence confirms recovery?',
        'answer' => 'The CORS and CSRF implementation answers \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\' without proving CORS purpose. The result can appear correct while configuration tests remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for CORS and CSRF',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the CORS and CSRF guarantee with the simplest alternative that could answer \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For CORS and CSRF, trade off CORS purpose against implementation complexity and the cost of proving its evidence in production for \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\'.',
          1 => 'For CORS and CSRF, trade off ambient cookies against implementation complexity and the cost of proving its evidence in production for \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\'.',
          2 => 'For CORS and CSRF, trade off CSRF defense against implementation complexity and the cost of proving its evidence in production for \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\'.',
          3 => 'For CORS and CSRF, trade off configuration tests against implementation complexity and the cost of proving its evidence in production for \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\'.',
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
        'term' => 'CORS purpose',
        'definition' => 'For CORS and CSRF, explain CORS purpose with concrete evidence such as browser, origin and connect that evidence to the decision \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\'. Evidence vocabulary: browser, origin.',
      ),
      1 => 
      array (
        'term' => 'ambient cookies',
        'definition' => 'For CORS and CSRF, explain ambient cookies with concrete evidence such as cookie and connect that evidence to the decision \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\'. Evidence vocabulary: cookie.',
      ),
      2 => 
      array (
        'term' => 'CSRF defense',
        'definition' => 'For CORS and CSRF, explain CSRF defense with concrete evidence such as csrf and connect that evidence to the decision \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\'. Evidence vocabulary: csrf.',
      ),
      3 => 
      array (
        'term' => 'configuration tests',
        'definition' => 'For CORS and CSRF, explain configuration tests with concrete evidence such as test, preflight and connect that evidence to the decision \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\'. Evidence vocabulary: test, preflight.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does CORS and CSRF provide when answering \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\'?',
        'answer' => 'CORS is a browser cross-origin access policy, not an authorization boundary or universal request blocker. Cookie-authenticated state-changing requests need CSRF defenses, correct SameSite settings and origin checks as appropriate. Configure exact trusted origins and credentials carefully; test preflight and actual requests without treating CORS as API security.',
      ),
      1 => 
      array (
        'question' => 'Which CORS and CSRF decisions and evidence must be traced for \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\'?',
        'answer' => 'CORS purpose: For CORS and CSRF, explain CORS purpose with concrete evidence such as browser, origin and connect that evidence to the decision \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\'. ambient cookies: For CORS and CSRF, explain ambient cookies with concrete evidence such as cookie and connect that evidence to the decision \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\'. CSRF defense: For CORS and CSRF, explain CSRF defense with concrete evidence such as csrf and connect that evidence to the decision \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\'. configuration tests: For CORS and CSRF, explain configuration tests with concrete evidence such as test, preflight and connect that evidence to the decision \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use CORS and CSRF to resolve \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\'?',
        'answer' => 'The team is implementing CORS and CSRF and must resolve this concrete requirement: Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat. Acceptance evidence covers CORS purpose, ambient cookies, CSRF defense, configuration tests, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in CORS and CSRF while answering \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\', and which evidence confirms recovery?',
        'answer' => 'The CORS and CSRF implementation answers \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\' without proving CORS purpose. The result can appear correct while configuration tests remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing CORS and CSRF and must resolve this concrete requirement: Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat. Acceptance evidence covers CORS purpose, ambient cookies, CSRF defense, configuration tests, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'CORS is a browser cross-origin access policy, not an authorization boundary or universal request blocker. Cookie-authenticated state-changing requests need CSRF defenses, correct SameSite settings and origin checks as appropriate.',
        'constraints' => 'The CORS and CSRF implementation answers \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\' without proving CORS purpose. The result can appear correct while configuration tests remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The CORS and CSRF implementation answers \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\' without proving CORS purpose. The result can appear correct while configuration tests remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The CORS and CSRF guarantee no longer holds for the scenario.',
        'prevention' => 'Verify CORS purpose with a focused assertion, state query, log, metric, or reproducible operational check for CORS and CSRF.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify configuration tests with a focused assertion, state query, log, metric, or reproducible operational check for CORS and CSRF.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use CORS and CSRF when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add CORS and CSRF when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify CORS purpose with a focused assertion, state query, log, metric, or reproducible operational check for CORS and CSRF.',
      1 => 'Verify ambient cookies with a focused assertion, state query, log, metric, or reproducible operational check for CORS and CSRF.',
      2 => 'Verify CSRF defense with a focused assertion, state query, log, metric, or reproducible operational check for CORS and CSRF.',
      3 => 'Verify configuration tests with a focused assertion, state query, log, metric, or reproducible operational check for CORS and CSRF.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'CORS purpose',
      'description' => 'For CORS and CSRF, explain CORS purpose with concrete evidence such as browser, origin and connect that evidence to the decision \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\'.',
      'terms' => 
      array (
        0 => 'browser',
        1 => 'origin',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'browser',
        ),
        1 => 
        array (
          0 => 'origin',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'ambient cookies',
      'description' => 'For CORS and CSRF, explain ambient cookies with concrete evidence such as cookie and connect that evidence to the decision \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\'.',
      'terms' => 
      array (
        0 => 'cookie',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'cookie',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'CSRF defense',
      'description' => 'For CORS and CSRF, explain CSRF defense with concrete evidence such as csrf and connect that evidence to the decision \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\'.',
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
    3 => 
    array (
      'label' => 'configuration tests',
      'description' => 'For CORS and CSRF, explain configuration tests with concrete evidence such as test, preflight and connect that evidence to the decision \'Explain why CORS does not prevent all CSRF, and how cookie-based auth changes the threat.\'.',
      'terms' => 
      array (
        0 => 'test',
        1 => 'preflight',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'test',
        ),
        1 => 
        array (
          0 => 'preflight',
        ),
      ),
      'weight' => 1,
    ),
  ),
  'sourceKeys' => 
  array (
    0 => 'owasp-top-ten',
    1 => 'google-sre',
    2 => 'github-actions',
  ),
);
