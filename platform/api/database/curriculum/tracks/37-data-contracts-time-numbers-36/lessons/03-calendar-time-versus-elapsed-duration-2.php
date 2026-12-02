<?php

return array (
  'legacyKey' => '36-2',
  'slug' => 'calendar-time-versus-elapsed-duration-2',
  'title' => 'Calendar time versus elapsed duration',
  'position' => 2,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Calendar time versus elapsed duration, apply it to the decision \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Model billing with a named business timezone and explicit calendar/month-end/DST policy, storing instants and required context consistently. Measure elapsed timeout with an appropriate monotonic clock and deadline budget.

The core idea
Inject/freeze clocks in tests and cover leap dates, DST boundaries and exact expiry behavior.

Treat Calendar time versus elapsed duration as a contract at the boundary raised by this question: A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Calendar time versus elapsed duration from the scenario input through the decision point to the result for \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Calendar time versus elapsed duration and must resolve this concrete requirement: A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models? Acceptance evidence covers calendar timezone, monotonic, business boundaries, test clock, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Calendar time versus elapsed duration decision answers \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Calendar time versus elapsed duration implementation answers \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\' without proving calendar timezone. The result can appear correct while test clock remains unverified, leaving the exact failure named by the question undetected.

Correct the Calendar time versus elapsed duration design for \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Calendar time versus elapsed duration for \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Model billing with a named business timezone and explicit calendar/month-end/DST policy, storing instants and required context consistently. Measure elapsed timeout with an appropriate monotonic clock and deadline budget.',
    'practical_example' => 'The team is implementing Calendar time versus elapsed duration and must resolve this concrete requirement: A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models? Acceptance evidence covers calendar timezone, monotonic, business boundaries, test clock, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models? Answer requirements: address calendar timezone; monotonic; business boundaries; test clock. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Model billing with a named business timezone and explicit calendar/month-end/DST policy, storing instants and required context consistently. Measure elapsed timeout with an appropriate monotonic clock and deadline budget. Inject/freeze clocks in tests and cover leap dates, DST boundaries and exact expiry behavior. Model billing with a named business timezone and explicit calendar/month-end/DST policy, storing instants and required context consistently. Measure elapsed timeout with an appropriate monotonic clock and deadline budget. The main failure to prevent is: The Calendar time versus elapsed duration implementation answers \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\' without proving calendar timezone. The result can appear correct while test clock remains unverified, leaving the exact failure named by the question undetected. Verify calendar timezone with a focused assertion, state query, log, metric, or reproducible operational check for Calendar time versus elapsed duration.',
    'code' => NULL,
    'reference_solution' => 'Model billing with a named business timezone and explicit calendar/month-end/DST policy, storing instants and required context consistently. Measure elapsed timeout with an appropriate monotonic clock and deadline budget. Inject/freeze clocks in tests and cover leap dates, DST boundaries and exact expiry behavior. Model billing with a named business timezone and explicit calendar/month-end/DST policy, storing instants and required context consistently. Measure elapsed timeout with an appropriate monotonic clock and deadline budget. The main failure to prevent is: The Calendar time versus elapsed duration implementation answers \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\' without proving calendar timezone. The result can appear correct while test clock remains unverified, leaving the exact failure named by the question undetected. Verify calendar timezone with a focused assertion, state query, log, metric, or reproducible operational check for Calendar time versus elapsed duration.',
    'common_mistake' => 'The Calendar time versus elapsed duration implementation answers \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\' without proving calendar timezone. The result can appear correct while test clock remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Calendar time versus elapsed duration implementation answers \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\' without proving calendar timezone. The result can appear correct while test clock remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'calendar',
      1 => 'time',
      2 => 'versus',
      3 => 'elapsed',
      4 => 'duration',
      5 => 'timezone',
      6 => 'monotonic',
      7 => 'dst',
      8 => 'month',
      9 => 'test',
      10 => 'clock',
    ),
    'brief' => 'Model billing with a named business timezone and explicit calendar/month-end/DST policy, storing instants and required context consistently. Measure elapsed timeout with an appropriate monotonic clock and deadline budget.',
    'definition' => 'Model billing with a named business timezone and explicit calendar/month-end/DST policy, storing instants and required context consistently. Measure elapsed timeout with an appropriate monotonic clock and deadline budget. Inject/freeze clocks in tests and cover leap dates, DST boundaries and exact expiry behavior.',
    'overview' => 
    array (
      'summary' => 'Model billing with a named business timezone and explicit calendar/month-end/DST policy, storing instants and required context consistently. Measure elapsed timeout with an appropriate monotonic clock and deadline budget.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\' can violate the Calendar time versus elapsed duration guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Calendar time versus elapsed duration, apply it to the decision \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Calendar time versus elapsed duration guarantees for \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'calendar timezone',
        'explanation' => 'For Calendar time versus elapsed duration, explain calendar timezone with concrete evidence such as timezone, calendar and connect that evidence to the decision \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'monotonic',
        'explanation' => 'For Calendar time versus elapsed duration, explain monotonic with concrete evidence such as monotonic and connect that evidence to the decision \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'business boundaries',
        'explanation' => 'For Calendar time versus elapsed duration, explain business boundaries with concrete evidence such as dst, month and connect that evidence to the decision \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'test clock',
        'explanation' => 'For Calendar time versus elapsed duration, explain test clock with concrete evidence such as test, clock and connect that evidence to the decision \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\', locate the first state or assumption that can violate the Calendar time versus elapsed duration guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Inject/freeze clocks in tests and cover leap dates, DST boundaries and exact expiry behavior.',
          1 => 'Treat Calendar time versus elapsed duration as a contract at the boundary raised by this question: A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Calendar time versus elapsed duration from the scenario input through the decision point to the result for \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'calendar timezone: For Calendar time versus elapsed duration, explain calendar timezone with concrete evidence such as timezone, calendar and connect that evidence to the decision \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\'.',
          1 => 'monotonic: For Calendar time versus elapsed duration, explain monotonic with concrete evidence such as monotonic and connect that evidence to the decision \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\'.',
          2 => 'business boundaries: For Calendar time versus elapsed duration, explain business boundaries with concrete evidence such as dst, month and connect that evidence to the decision \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\'.',
          3 => 'test clock: For Calendar time versus elapsed duration, explain test clock with concrete evidence such as test, clock and connect that evidence to the decision \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\'.',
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
          0 => 'The team is implementing Calendar time versus elapsed duration and must resolve this concrete requirement: A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models? Acceptance evidence covers calendar timezone, monotonic, business boundaries, test clock, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Calendar time versus elapsed duration decision answers \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\'.',
          1 => 'Decision: apply the Calendar time versus elapsed duration rule at the component that owns the invariant.',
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
          0 => 'The Calendar time versus elapsed duration implementation answers \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\' without proving calendar timezone. The result can appear correct while test clock remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Calendar time versus elapsed duration design for \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Calendar time versus elapsed duration for \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify calendar timezone with a focused assertion, state query, log, metric, or reproducible operational check for Calendar time versus elapsed duration.',
          1 => 'Verify monotonic with a focused assertion, state query, log, metric, or reproducible operational check for Calendar time versus elapsed duration.',
          2 => 'Verify business boundaries with a focused assertion, state query, log, metric, or reproducible operational check for Calendar time versus elapsed duration.',
          3 => 'Verify test clock with a focused assertion, state query, log, metric, or reproducible operational check for Calendar time versus elapsed duration.',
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
        'title' => 'calendar timezone',
        'description' => 'For Calendar time versus elapsed duration, explain calendar timezone with concrete evidence such as timezone, calendar and connect that evidence to the decision \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\'.',
      ),
      1 => 
      array (
        'title' => 'monotonic',
        'description' => 'For Calendar time versus elapsed duration, explain monotonic with concrete evidence such as monotonic and connect that evidence to the decision \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\'.',
      ),
      2 => 
      array (
        'title' => 'business boundaries',
        'description' => 'For Calendar time versus elapsed duration, explain business boundaries with concrete evidence such as dst, month and connect that evidence to the decision \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\'.',
      ),
      3 => 
      array (
        'title' => 'test clock',
        'description' => 'For Calendar time versus elapsed duration, explain test clock with concrete evidence such as test, clock and connect that evidence to the decision \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Calendar time versus elapsed duration decision',
      'scenario' => 'The team is implementing Calendar time versus elapsed duration and must resolve this concrete requirement: A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models? Acceptance evidence covers calendar timezone, monotonic, business boundaries, test clock, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?',
      'decision' => 'Model billing with a named business timezone and explicit calendar/month-end/DST policy, storing instants and required context consistently. Measure elapsed timeout with an appropriate monotonic clock and deadline budget.',
      'outcome' => 'An observable result that satisfies the Calendar time versus elapsed duration guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Calendar time versus elapsed duration design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Calendar time versus elapsed duration worked artifact',
        'purpose' => 'Inspect how the Calendar time versus elapsed duration decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Calendar time versus elapsed duration decision must protect.',
        ),
        'content' => 'Decision: Calendar time versus elapsed duration
Question: A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?
Required guarantee: Model billing with a named business timezone and explicit calendar/month-end/DST policy, storing instants and required context consistently. Measure elapsed timeout with an appropriate monotonic clock and deadline budget.
Failure to prevent: The Calendar time versus elapsed duration implementation answers \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\' without proving calendar timezone. The result can appear correct while test clock remains unverified, leaving the exact failure named by the question undetected.
Evidence: calendar timezone; monotonic; business boundaries; test clock',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Calendar time versus elapsed duration.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Calendar time versus elapsed duration guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Calendar time versus elapsed duration implementation answers \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\' without proving calendar timezone. The result can appear correct while test clock remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Calendar time versus elapsed duration result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Calendar time versus elapsed duration and must resolve this concrete requirement: A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models? Acceptance evidence covers calendar timezone, monotonic, business boundaries, test clock, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Calendar time versus elapsed duration implementation answers \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\' without proving calendar timezone. The result can appear correct while test clock remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify calendar timezone with a focused assertion, state query, log, metric, or reproducible operational check for Calendar time versus elapsed duration.',
        1 => 'Verify monotonic with a focused assertion, state query, log, metric, or reproducible operational check for Calendar time versus elapsed duration.',
        2 => 'Verify business boundaries with a focused assertion, state query, log, metric, or reproducible operational check for Calendar time versus elapsed duration.',
        3 => 'Verify test clock with a focused assertion, state query, log, metric, or reproducible operational check for Calendar time versus elapsed duration.',
      ),
      'verification' => 
      array (
        0 => 'Verify calendar timezone with a focused assertion, state query, log, metric, or reproducible operational check for Calendar time versus elapsed duration.',
        1 => 'Verify monotonic with a focused assertion, state query, log, metric, or reproducible operational check for Calendar time versus elapsed duration.',
        2 => 'Verify business boundaries with a focused assertion, state query, log, metric, or reproducible operational check for Calendar time versus elapsed duration.',
        3 => 'Verify test clock with a focused assertion, state query, log, metric, or reproducible operational check for Calendar time versus elapsed duration.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Calendar time versus elapsed duration provide when answering \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\'?',
        'answer' => 'Model billing with a named business timezone and explicit calendar/month-end/DST policy, storing instants and required context consistently. Measure elapsed timeout with an appropriate monotonic clock and deadline budget. Inject/freeze clocks in tests and cover leap dates, DST boundaries and exact expiry behavior.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Calendar time versus elapsed duration decisions and evidence must be traced for \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\'?',
        'answer' => 'calendar timezone: For Calendar time versus elapsed duration, explain calendar timezone with concrete evidence such as timezone, calendar and connect that evidence to the decision \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\'. monotonic: For Calendar time versus elapsed duration, explain monotonic with concrete evidence such as monotonic and connect that evidence to the decision \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\'. business boundaries: For Calendar time versus elapsed duration, explain business boundaries with concrete evidence such as dst, month and connect that evidence to the decision \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\'. test clock: For Calendar time versus elapsed duration, explain test clock with concrete evidence such as test, clock and connect that evidence to the decision \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Calendar time versus elapsed duration to resolve \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\'?',
        'answer' => 'The team is implementing Calendar time versus elapsed duration and must resolve this concrete requirement: A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models? Acceptance evidence covers calendar timezone, monotonic, business boundaries, test clock, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Calendar time versus elapsed duration while answering \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\', and which evidence confirms recovery?',
        'answer' => 'The Calendar time versus elapsed duration implementation answers \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\' without proving calendar timezone. The result can appear correct while test clock remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Calendar time versus elapsed duration',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Calendar time versus elapsed duration guarantee with the simplest alternative that could answer \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Calendar time versus elapsed duration, trade off calendar timezone against implementation complexity and the cost of proving its evidence in production for \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\'.',
          1 => 'For Calendar time versus elapsed duration, trade off monotonic against implementation complexity and the cost of proving its evidence in production for \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\'.',
          2 => 'For Calendar time versus elapsed duration, trade off business boundaries against implementation complexity and the cost of proving its evidence in production for \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\'.',
          3 => 'For Calendar time versus elapsed duration, trade off test clock against implementation complexity and the cost of proving its evidence in production for \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\'.',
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
        'term' => 'calendar timezone',
        'definition' => 'For Calendar time versus elapsed duration, explain calendar timezone with concrete evidence such as timezone, calendar and connect that evidence to the decision \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\'. Evidence vocabulary: timezone, calendar.',
      ),
      1 => 
      array (
        'term' => 'monotonic',
        'definition' => 'For Calendar time versus elapsed duration, explain monotonic with concrete evidence such as monotonic and connect that evidence to the decision \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\'. Evidence vocabulary: monotonic.',
      ),
      2 => 
      array (
        'term' => 'business boundaries',
        'definition' => 'For Calendar time versus elapsed duration, explain business boundaries with concrete evidence such as dst, month and connect that evidence to the decision \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\'. Evidence vocabulary: dst, month.',
      ),
      3 => 
      array (
        'term' => 'test clock',
        'definition' => 'For Calendar time versus elapsed duration, explain test clock with concrete evidence such as test, clock and connect that evidence to the decision \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\'. Evidence vocabulary: test, clock.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Calendar time versus elapsed duration provide when answering \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\'?',
        'answer' => 'Model billing with a named business timezone and explicit calendar/month-end/DST policy, storing instants and required context consistently. Measure elapsed timeout with an appropriate monotonic clock and deadline budget. Inject/freeze clocks in tests and cover leap dates, DST boundaries and exact expiry behavior.',
      ),
      1 => 
      array (
        'question' => 'Which Calendar time versus elapsed duration decisions and evidence must be traced for \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\'?',
        'answer' => 'calendar timezone: For Calendar time versus elapsed duration, explain calendar timezone with concrete evidence such as timezone, calendar and connect that evidence to the decision \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\'. monotonic: For Calendar time versus elapsed duration, explain monotonic with concrete evidence such as monotonic and connect that evidence to the decision \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\'. business boundaries: For Calendar time versus elapsed duration, explain business boundaries with concrete evidence such as dst, month and connect that evidence to the decision \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\'. test clock: For Calendar time versus elapsed duration, explain test clock with concrete evidence such as test, clock and connect that evidence to the decision \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Calendar time versus elapsed duration to resolve \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\'?',
        'answer' => 'The team is implementing Calendar time versus elapsed duration and must resolve this concrete requirement: A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models? Acceptance evidence covers calendar timezone, monotonic, business boundaries, test clock, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Calendar time versus elapsed duration while answering \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\', and which evidence confirms recovery?',
        'answer' => 'The Calendar time versus elapsed duration implementation answers \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\' without proving calendar timezone. The result can appear correct while test clock remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Calendar time versus elapsed duration and must resolve this concrete requirement: A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models? Acceptance evidence covers calendar timezone, monotonic, business boundaries, test clock, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Model billing with a named business timezone and explicit calendar/month-end/DST policy, storing instants and required context consistently. Measure elapsed timeout with an appropriate monotonic clock and deadline budget.',
        'constraints' => 'The Calendar time versus elapsed duration implementation answers \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\' without proving calendar timezone. The result can appear correct while test clock remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Calendar time versus elapsed duration implementation answers \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\' without proving calendar timezone. The result can appear correct while test clock remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Calendar time versus elapsed duration guarantee no longer holds for the scenario.',
        'prevention' => 'Verify calendar timezone with a focused assertion, state query, log, metric, or reproducible operational check for Calendar time versus elapsed duration.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify test clock with a focused assertion, state query, log, metric, or reproducible operational check for Calendar time versus elapsed duration.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Calendar time versus elapsed duration when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Calendar time versus elapsed duration when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify calendar timezone with a focused assertion, state query, log, metric, or reproducible operational check for Calendar time versus elapsed duration.',
      1 => 'Verify monotonic with a focused assertion, state query, log, metric, or reproducible operational check for Calendar time versus elapsed duration.',
      2 => 'Verify business boundaries with a focused assertion, state query, log, metric, or reproducible operational check for Calendar time versus elapsed duration.',
      3 => 'Verify test clock with a focused assertion, state query, log, metric, or reproducible operational check for Calendar time versus elapsed duration.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'calendar timezone',
      'description' => 'For Calendar time versus elapsed duration, explain calendar timezone with concrete evidence such as timezone, calendar and connect that evidence to the decision \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\'.',
      'terms' => 
      array (
        0 => 'timezone',
        1 => 'calendar',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'timezone',
        ),
        1 => 
        array (
          0 => 'calendar',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'monotonic',
      'description' => 'For Calendar time versus elapsed duration, explain monotonic with concrete evidence such as monotonic and connect that evidence to the decision \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\'.',
      'terms' => 
      array (
        0 => 'monotonic',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'monotonic',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'business boundaries',
      'description' => 'For Calendar time versus elapsed duration, explain business boundaries with concrete evidence such as dst, month and connect that evidence to the decision \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\'.',
      'terms' => 
      array (
        0 => 'dst',
        1 => 'month',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'dst',
        ),
        1 => 
        array (
          0 => 'month',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'test clock',
      'description' => 'For Calendar time versus elapsed duration, explain test clock with concrete evidence such as test, clock and connect that evidence to the decision \'A monthly bill is due at local midnight and a request timeout lasts 5 seconds. Why do these need different time models?\'.',
      'terms' => 
      array (
        0 => 'test',
        1 => 'clock',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'test',
        ),
        1 => 
        array (
          0 => 'clock',
        ),
      ),
      'weight' => 1,
    ),
  ),
  'sourceKeys' => 
  array (
    0 => 'http-semantics',
    1 => 'redis-docs',
    2 => 'postgresql-docs',
  ),
);
