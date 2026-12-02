<?php

return array (
  'legacyKey' => '16-3',
  'slug' => 'mail-templates-and-localization-3',
  'title' => 'Mail templates and localization',
  'position' => 3,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Mail templates and localization, apply it to the decision \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Carry or resolve an explicit recipient locale and use the notification/mail localization API. Format dates and money with the business/recipient timezone and currency, translate keys and fallbacks, and avoid leaking locale state across jobs.

The core idea
Render-test Arabic/English and missing translations.

Treat Mail templates and localization as a contract at the boundary raised by this question: A queued email uses the worker’s default locale instead of the customer’s. How would you fix it? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Mail templates and localization from the scenario input through the decision point to the result for \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Mail templates and localization and must resolve this concrete requirement: A queued email uses the worker’s default locale instead of the customer’s. How would you fix it? Acceptance evidence covers explicit locale, timezone currency, state isolation, render tests, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Mail templates and localization decision answers \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Mail templates and localization implementation answers \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\' without proving explicit locale. The result can appear correct while render tests remains unverified, leaving the exact failure named by the question undetected.

Correct the Mail templates and localization design for \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Mail templates and localization for \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Carry or resolve an explicit recipient locale and use the notification/mail localization API. Format dates and money with the business/recipient timezone and currency, translate keys and fallbacks, and avoid leaking locale state across jobs.',
    'practical_example' => 'The team is implementing Mail templates and localization and must resolve this concrete requirement: A queued email uses the worker’s default locale instead of the customer’s. How would you fix it? Acceptance evidence covers explicit locale, timezone currency, state isolation, render tests, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it? Answer requirements: address explicit locale; timezone currency; state isolation; render tests. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Carry or resolve an explicit recipient locale and use the notification/mail localization API. Format dates and money with the business/recipient timezone and currency, translate keys and fallbacks, and avoid leaking locale state across jobs. Render-test Arabic/English and missing translations. Carry or resolve an explicit recipient locale and use the notification/mail localization API. Format dates and money with the business/recipient timezone and currency, translate keys and fallbacks, and avoid leaking locale state across jobs. The main failure to prevent is: The Mail templates and localization implementation answers \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\' without proving explicit locale. The result can appear correct while render tests remains unverified, leaving the exact failure named by the question undetected. Verify explicit locale with a focused assertion, state query, log, metric, or reproducible operational check for Mail templates and localization.',
    'code' => NULL,
    'reference_solution' => 'Carry or resolve an explicit recipient locale and use the notification/mail localization API. Format dates and money with the business/recipient timezone and currency, translate keys and fallbacks, and avoid leaking locale state across jobs. Render-test Arabic/English and missing translations. Carry or resolve an explicit recipient locale and use the notification/mail localization API. Format dates and money with the business/recipient timezone and currency, translate keys and fallbacks, and avoid leaking locale state across jobs. The main failure to prevent is: The Mail templates and localization implementation answers \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\' without proving explicit locale. The result can appear correct while render tests remains unverified, leaving the exact failure named by the question undetected. Verify explicit locale with a focused assertion, state query, log, metric, or reproducible operational check for Mail templates and localization.',
    'common_mistake' => 'The Mail templates and localization implementation answers \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\' without proving explicit locale. The result can appear correct while render tests remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Mail templates and localization implementation answers \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\' without proving explicit locale. The result can appear correct while render tests remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'mail',
      1 => 'templates',
      2 => 'and',
      3 => 'localization',
      4 => 'locale',
      5 => 'timezone',
      6 => 'currency',
      7 => 'state',
      8 => 'scoped',
      9 => 'test',
      10 => 'render',
    ),
    'brief' => 'Carry or resolve an explicit recipient locale and use the notification/mail localization API. Format dates and money with the business/recipient timezone and currency, translate keys and fallbacks, and avoid leaking locale state across jobs.',
    'definition' => 'Carry or resolve an explicit recipient locale and use the notification/mail localization API. Format dates and money with the business/recipient timezone and currency, translate keys and fallbacks, and avoid leaking locale state across jobs. Render-test Arabic/English and missing translations.',
    'overview' => 
    array (
      'summary' => 'Carry or resolve an explicit recipient locale and use the notification/mail localization API. Format dates and money with the business/recipient timezone and currency, translate keys and fallbacks, and avoid leaking locale state across jobs.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\' can violate the Mail templates and localization guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Mail templates and localization, apply it to the decision \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Mail templates and localization guarantees for \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'explicit locale',
        'explanation' => 'For Mail templates and localization, explain explicit locale with concrete evidence such as locale and connect that evidence to the decision \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'timezone currency',
        'explanation' => 'For Mail templates and localization, explain timezone currency with concrete evidence such as timezone, currency and connect that evidence to the decision \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'state isolation',
        'explanation' => 'For Mail templates and localization, explain state isolation with concrete evidence such as state, scoped and connect that evidence to the decision \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'render tests',
        'explanation' => 'For Mail templates and localization, explain render tests with concrete evidence such as test, render and connect that evidence to the decision \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\', locate the first state or assumption that can violate the Mail templates and localization guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Render-test Arabic/English and missing translations.',
          1 => 'Treat Mail templates and localization as a contract at the boundary raised by this question: A queued email uses the worker’s default locale instead of the customer’s. How would you fix it? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Mail templates and localization from the scenario input through the decision point to the result for \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'explicit locale: For Mail templates and localization, explain explicit locale with concrete evidence such as locale and connect that evidence to the decision \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\'.',
          1 => 'timezone currency: For Mail templates and localization, explain timezone currency with concrete evidence such as timezone, currency and connect that evidence to the decision \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\'.',
          2 => 'state isolation: For Mail templates and localization, explain state isolation with concrete evidence such as state, scoped and connect that evidence to the decision \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\'.',
          3 => 'render tests: For Mail templates and localization, explain render tests with concrete evidence such as test, render and connect that evidence to the decision \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\'.',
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
          0 => 'The team is implementing Mail templates and localization and must resolve this concrete requirement: A queued email uses the worker’s default locale instead of the customer’s. How would you fix it? Acceptance evidence covers explicit locale, timezone currency, state isolation, render tests, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Mail templates and localization decision answers \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\'.',
          1 => 'Decision: apply the Mail templates and localization rule at the component that owns the invariant.',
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
          0 => 'The Mail templates and localization implementation answers \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\' without proving explicit locale. The result can appear correct while render tests remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Mail templates and localization design for \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Mail templates and localization for \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify explicit locale with a focused assertion, state query, log, metric, or reproducible operational check for Mail templates and localization.',
          1 => 'Verify timezone currency with a focused assertion, state query, log, metric, or reproducible operational check for Mail templates and localization.',
          2 => 'Verify state isolation with a focused assertion, state query, log, metric, or reproducible operational check for Mail templates and localization.',
          3 => 'Verify render tests with a focused assertion, state query, log, metric, or reproducible operational check for Mail templates and localization.',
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
        'title' => 'explicit locale',
        'description' => 'For Mail templates and localization, explain explicit locale with concrete evidence such as locale and connect that evidence to the decision \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\'.',
      ),
      1 => 
      array (
        'title' => 'timezone currency',
        'description' => 'For Mail templates and localization, explain timezone currency with concrete evidence such as timezone, currency and connect that evidence to the decision \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\'.',
      ),
      2 => 
      array (
        'title' => 'state isolation',
        'description' => 'For Mail templates and localization, explain state isolation with concrete evidence such as state, scoped and connect that evidence to the decision \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\'.',
      ),
      3 => 
      array (
        'title' => 'render tests',
        'description' => 'For Mail templates and localization, explain render tests with concrete evidence such as test, render and connect that evidence to the decision \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Mail templates and localization decision',
      'scenario' => 'The team is implementing Mail templates and localization and must resolve this concrete requirement: A queued email uses the worker’s default locale instead of the customer’s. How would you fix it? Acceptance evidence covers explicit locale, timezone currency, state isolation, render tests, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?',
      'decision' => 'Carry or resolve an explicit recipient locale and use the notification/mail localization API. Format dates and money with the business/recipient timezone and currency, translate keys and fallbacks, and avoid leaking locale state across jobs.',
      'outcome' => 'An observable result that satisfies the Mail templates and localization guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Mail templates and localization design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Mail templates and localization worked artifact',
        'purpose' => 'Inspect how the Mail templates and localization decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Mail templates and localization decision must protect.',
        ),
        'content' => 'Decision: Mail templates and localization
Question: A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?
Required guarantee: Carry or resolve an explicit recipient locale and use the notification/mail localization API. Format dates and money with the business/recipient timezone and currency, translate keys and fallbacks, and avoid leaking locale state across jobs.
Failure to prevent: The Mail templates and localization implementation answers \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\' without proving explicit locale. The result can appear correct while render tests remains unverified, leaving the exact failure named by the question undetected.
Evidence: explicit locale; timezone currency; state isolation; render tests',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Mail templates and localization.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Mail templates and localization guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Mail templates and localization implementation answers \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\' without proving explicit locale. The result can appear correct while render tests remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Mail templates and localization result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Mail templates and localization and must resolve this concrete requirement: A queued email uses the worker’s default locale instead of the customer’s. How would you fix it? Acceptance evidence covers explicit locale, timezone currency, state isolation, render tests, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Mail templates and localization implementation answers \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\' without proving explicit locale. The result can appear correct while render tests remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify explicit locale with a focused assertion, state query, log, metric, or reproducible operational check for Mail templates and localization.',
        1 => 'Verify timezone currency with a focused assertion, state query, log, metric, or reproducible operational check for Mail templates and localization.',
        2 => 'Verify state isolation with a focused assertion, state query, log, metric, or reproducible operational check for Mail templates and localization.',
        3 => 'Verify render tests with a focused assertion, state query, log, metric, or reproducible operational check for Mail templates and localization.',
      ),
      'verification' => 
      array (
        0 => 'Verify explicit locale with a focused assertion, state query, log, metric, or reproducible operational check for Mail templates and localization.',
        1 => 'Verify timezone currency with a focused assertion, state query, log, metric, or reproducible operational check for Mail templates and localization.',
        2 => 'Verify state isolation with a focused assertion, state query, log, metric, or reproducible operational check for Mail templates and localization.',
        3 => 'Verify render tests with a focused assertion, state query, log, metric, or reproducible operational check for Mail templates and localization.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Mail templates and localization provide when answering \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\'?',
        'answer' => 'Carry or resolve an explicit recipient locale and use the notification/mail localization API. Format dates and money with the business/recipient timezone and currency, translate keys and fallbacks, and avoid leaking locale state across jobs. Render-test Arabic/English and missing translations.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Mail templates and localization decisions and evidence must be traced for \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\'?',
        'answer' => 'explicit locale: For Mail templates and localization, explain explicit locale with concrete evidence such as locale and connect that evidence to the decision \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\'. timezone currency: For Mail templates and localization, explain timezone currency with concrete evidence such as timezone, currency and connect that evidence to the decision \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\'. state isolation: For Mail templates and localization, explain state isolation with concrete evidence such as state, scoped and connect that evidence to the decision \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\'. render tests: For Mail templates and localization, explain render tests with concrete evidence such as test, render and connect that evidence to the decision \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Mail templates and localization to resolve \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\'?',
        'answer' => 'The team is implementing Mail templates and localization and must resolve this concrete requirement: A queued email uses the worker’s default locale instead of the customer’s. How would you fix it? Acceptance evidence covers explicit locale, timezone currency, state isolation, render tests, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Mail templates and localization while answering \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\', and which evidence confirms recovery?',
        'answer' => 'The Mail templates and localization implementation answers \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\' without proving explicit locale. The result can appear correct while render tests remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Mail templates and localization',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Mail templates and localization guarantee with the simplest alternative that could answer \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Mail templates and localization, trade off explicit locale against implementation complexity and the cost of proving its evidence in production for \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\'.',
          1 => 'For Mail templates and localization, trade off timezone currency against implementation complexity and the cost of proving its evidence in production for \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\'.',
          2 => 'For Mail templates and localization, trade off state isolation against implementation complexity and the cost of proving its evidence in production for \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\'.',
          3 => 'For Mail templates and localization, trade off render tests against implementation complexity and the cost of proving its evidence in production for \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\'.',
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
        'term' => 'explicit locale',
        'definition' => 'For Mail templates and localization, explain explicit locale with concrete evidence such as locale and connect that evidence to the decision \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\'. Evidence vocabulary: locale.',
      ),
      1 => 
      array (
        'term' => 'timezone currency',
        'definition' => 'For Mail templates and localization, explain timezone currency with concrete evidence such as timezone, currency and connect that evidence to the decision \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\'. Evidence vocabulary: timezone, currency.',
      ),
      2 => 
      array (
        'term' => 'state isolation',
        'definition' => 'For Mail templates and localization, explain state isolation with concrete evidence such as state, scoped and connect that evidence to the decision \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\'. Evidence vocabulary: state, scoped.',
      ),
      3 => 
      array (
        'term' => 'render tests',
        'definition' => 'For Mail templates and localization, explain render tests with concrete evidence such as test, render and connect that evidence to the decision \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\'. Evidence vocabulary: test, render.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Mail templates and localization provide when answering \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\'?',
        'answer' => 'Carry or resolve an explicit recipient locale and use the notification/mail localization API. Format dates and money with the business/recipient timezone and currency, translate keys and fallbacks, and avoid leaking locale state across jobs. Render-test Arabic/English and missing translations.',
      ),
      1 => 
      array (
        'question' => 'Which Mail templates and localization decisions and evidence must be traced for \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\'?',
        'answer' => 'explicit locale: For Mail templates and localization, explain explicit locale with concrete evidence such as locale and connect that evidence to the decision \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\'. timezone currency: For Mail templates and localization, explain timezone currency with concrete evidence such as timezone, currency and connect that evidence to the decision \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\'. state isolation: For Mail templates and localization, explain state isolation with concrete evidence such as state, scoped and connect that evidence to the decision \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\'. render tests: For Mail templates and localization, explain render tests with concrete evidence such as test, render and connect that evidence to the decision \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Mail templates and localization to resolve \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\'?',
        'answer' => 'The team is implementing Mail templates and localization and must resolve this concrete requirement: A queued email uses the worker’s default locale instead of the customer’s. How would you fix it? Acceptance evidence covers explicit locale, timezone currency, state isolation, render tests, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Mail templates and localization while answering \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\', and which evidence confirms recovery?',
        'answer' => 'The Mail templates and localization implementation answers \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\' without proving explicit locale. The result can appear correct while render tests remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Mail templates and localization and must resolve this concrete requirement: A queued email uses the worker’s default locale instead of the customer’s. How would you fix it? Acceptance evidence covers explicit locale, timezone currency, state isolation, render tests, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Carry or resolve an explicit recipient locale and use the notification/mail localization API. Format dates and money with the business/recipient timezone and currency, translate keys and fallbacks, and avoid leaking locale state across jobs.',
        'constraints' => 'The Mail templates and localization implementation answers \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\' without proving explicit locale. The result can appear correct while render tests remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Mail templates and localization implementation answers \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\' without proving explicit locale. The result can appear correct while render tests remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Mail templates and localization guarantee no longer holds for the scenario.',
        'prevention' => 'Verify explicit locale with a focused assertion, state query, log, metric, or reproducible operational check for Mail templates and localization.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify render tests with a focused assertion, state query, log, metric, or reproducible operational check for Mail templates and localization.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Mail templates and localization when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Mail templates and localization when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify explicit locale with a focused assertion, state query, log, metric, or reproducible operational check for Mail templates and localization.',
      1 => 'Verify timezone currency with a focused assertion, state query, log, metric, or reproducible operational check for Mail templates and localization.',
      2 => 'Verify state isolation with a focused assertion, state query, log, metric, or reproducible operational check for Mail templates and localization.',
      3 => 'Verify render tests with a focused assertion, state query, log, metric, or reproducible operational check for Mail templates and localization.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'explicit locale',
      'description' => 'For Mail templates and localization, explain explicit locale with concrete evidence such as locale and connect that evidence to the decision \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\'.',
      'terms' => 
      array (
        0 => 'locale',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'locale',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'timezone currency',
      'description' => 'For Mail templates and localization, explain timezone currency with concrete evidence such as timezone, currency and connect that evidence to the decision \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\'.',
      'terms' => 
      array (
        0 => 'timezone',
        1 => 'currency',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'timezone',
        ),
        1 => 
        array (
          0 => 'currency',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'state isolation',
      'description' => 'For Mail templates and localization, explain state isolation with concrete evidence such as state, scoped and connect that evidence to the decision \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\'.',
      'terms' => 
      array (
        0 => 'state',
        1 => 'scoped',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'state',
        ),
        1 => 
        array (
          0 => 'scoped',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'render tests',
      'description' => 'For Mail templates and localization, explain render tests with concrete evidence such as test, render and connect that evidence to the decision \'A queued email uses the worker’s default locale instead of the customer’s. How would you fix it?\'.',
      'terms' => 
      array (
        0 => 'test',
        1 => 'render',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'test',
        ),
        1 => 
        array (
          0 => 'render',
        ),
      ),
      'weight' => 1,
    ),
  ),
  'sourceKeys' => 
  array (
    0 => 'laravel-docs',
    1 => 'postgresql-docs',
    2 => 'google-sre',
  ),
);
