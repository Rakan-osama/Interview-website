<?php

return array (
  'legacyKey' => '1-1',
  'slug' => 'single-responsibility-1',
  'title' => 'Single responsibility',
  'position' => 1,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Single responsibility, apply it to the decision \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Use a FormRequest for validation and authorization, an application service to coordinate checkout, a pricing component for discounts, a gateway for charging, and a queued notification after commit. Keep the controller thin and test business rules separately.

The core idea
Verification and rubric coverage: - FormRequest: formrequest.

Treat Single responsibility as a contract at the boundary raised by this question: A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Single responsibility from the scenario input through the decision point to the result for \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Single responsibility and must resolve this concrete requirement: A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live? Acceptance evidence covers FormRequest, service business flow, gateway, notification commit, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Single responsibility decision answers \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Single responsibility implementation answers \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\' without proving FormRequest. The result can appear correct while notification commit remains unverified, leaving the exact failure named by the question undetected.

Correct the Single responsibility design for \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Single responsibility for \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Use a FormRequest for validation and authorization, an application service to coordinate checkout, a pricing component for discounts, a gateway for charging, and a queued notification after commit. Keep the controller thin and test business rules separately.',
    'practical_example' => 'The team is implementing Single responsibility and must resolve this concrete requirement: A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live? Acceptance evidence covers FormRequest, service business flow, gateway, notification commit, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live? Answer requirements: address FormRequest; service business flow; gateway; notification commit. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Use a FormRequest for validation and authorization, an application service to coordinate checkout, a pricing component for discounts, a gateway for charging, and a queued notification after commit. Keep the controller thin and test business rules separately. Verification and rubric coverage: - FormRequest: formrequest. Use a FormRequest for validation and authorization, an application service to coordinate checkout, a pricing component for discounts, a gateway for charging, and a queued notification after commit. Keep the controller thin and test business rules separately. The main failure to prevent is: The Single responsibility implementation answers \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\' without proving FormRequest. The result can appear correct while notification commit remains unverified, leaving the exact failure named by the question undetected. Verify FormRequest with a focused assertion, state query, log, metric, or reproducible operational check for Single responsibility.',
    'code' => NULL,
    'reference_solution' => 'Use a FormRequest for validation and authorization, an application service to coordinate checkout, a pricing component for discounts, a gateway for charging, and a queued notification after commit. Keep the controller thin and test business rules separately. Verification and rubric coverage: - FormRequest: formrequest. Use a FormRequest for validation and authorization, an application service to coordinate checkout, a pricing component for discounts, a gateway for charging, and a queued notification after commit. Keep the controller thin and test business rules separately. The main failure to prevent is: The Single responsibility implementation answers \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\' without proving FormRequest. The result can appear correct while notification commit remains unverified, leaving the exact failure named by the question undetected. Verify FormRequest with a focused assertion, state query, log, metric, or reproducible operational check for Single responsibility.',
    'common_mistake' => 'The Single responsibility implementation answers \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\' without proving FormRequest. The result can appear correct while notification commit remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Single responsibility implementation answers \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\' without proving FormRequest. The result can appear correct while notification commit remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'single',
      1 => 'responsibility',
      2 => 'formrequest',
      3 => 'service',
      4 => 'gateway',
      5 => 'aftercommit',
      6 => 'after commit',
      7 => 'commit',
    ),
    'brief' => 'Use a FormRequest for validation and authorization, an application service to coordinate checkout, a pricing component for discounts, a gateway for charging, and a queued notification after commit. Keep the controller thin and test business rules separately.',
    'definition' => 'Use a FormRequest for validation and authorization, an application service to coordinate checkout, a pricing component for discounts, a gateway for charging, and a queued notification after commit. Keep the controller thin and test business rules separately. Verification and rubric coverage: - FormRequest: formrequest.',
    'overview' => 
    array (
      'summary' => 'Use a FormRequest for validation and authorization, an application service to coordinate checkout, a pricing component for discounts, a gateway for charging, and a queued notification after commit. Keep the controller thin and test business rules separately.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\' can violate the Single responsibility guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Single responsibility, apply it to the decision \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Single responsibility guarantees for \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'FormRequest',
        'explanation' => 'For Single responsibility, explain FormRequest with concrete evidence such as formrequest and connect that evidence to the decision \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'service business flow',
        'explanation' => 'For Single responsibility, explain service business flow with concrete evidence such as service and connect that evidence to the decision \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'gateway',
        'explanation' => 'For Single responsibility, explain gateway with concrete evidence such as gateway and connect that evidence to the decision \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'notification commit',
        'explanation' => 'For Single responsibility, explain notification commit with concrete evidence such as aftercommit, after commit, commit and connect that evidence to the decision \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\', locate the first state or assumption that can violate the Single responsibility guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Verification and rubric coverage: - FormRequest: formrequest.',
          1 => 'Treat Single responsibility as a contract at the boundary raised by this question: A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Single responsibility from the scenario input through the decision point to the result for \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'FormRequest: For Single responsibility, explain FormRequest with concrete evidence such as formrequest and connect that evidence to the decision \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\'.',
          1 => 'service business flow: For Single responsibility, explain service business flow with concrete evidence such as service and connect that evidence to the decision \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\'.',
          2 => 'gateway: For Single responsibility, explain gateway with concrete evidence such as gateway and connect that evidence to the decision \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\'.',
          3 => 'notification commit: For Single responsibility, explain notification commit with concrete evidence such as aftercommit, after commit, commit and connect that evidence to the decision \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\'.',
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
          0 => 'The team is implementing Single responsibility and must resolve this concrete requirement: A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live? Acceptance evidence covers FormRequest, service business flow, gateway, notification commit, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Single responsibility decision answers \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\'.',
          1 => 'Decision: apply the Single responsibility rule at the component that owns the invariant.',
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
          0 => 'The Single responsibility implementation answers \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\' without proving FormRequest. The result can appear correct while notification commit remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Single responsibility design for \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Single responsibility for \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify FormRequest with a focused assertion, state query, log, metric, or reproducible operational check for Single responsibility.',
          1 => 'Verify service business flow with a focused assertion, state query, log, metric, or reproducible operational check for Single responsibility.',
          2 => 'Verify gateway with a focused assertion, state query, log, metric, or reproducible operational check for Single responsibility.',
          3 => 'Verify notification commit with a focused assertion, state query, log, metric, or reproducible operational check for Single responsibility.',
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
        'title' => 'FormRequest',
        'description' => 'For Single responsibility, explain FormRequest with concrete evidence such as formrequest and connect that evidence to the decision \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\'.',
      ),
      1 => 
      array (
        'title' => 'service business flow',
        'description' => 'For Single responsibility, explain service business flow with concrete evidence such as service and connect that evidence to the decision \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\'.',
      ),
      2 => 
      array (
        'title' => 'gateway',
        'description' => 'For Single responsibility, explain gateway with concrete evidence such as gateway and connect that evidence to the decision \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\'.',
      ),
      3 => 
      array (
        'title' => 'notification commit',
        'description' => 'For Single responsibility, explain notification commit with concrete evidence such as aftercommit, after commit, commit and connect that evidence to the decision \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Single responsibility decision',
      'scenario' => 'The team is implementing Single responsibility and must resolve this concrete requirement: A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live? Acceptance evidence covers FormRequest, service business flow, gateway, notification commit, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?',
      'decision' => 'Use a FormRequest for validation and authorization, an application service to coordinate checkout, a pricing component for discounts, a gateway for charging, and a queued notification after commit. Keep the controller thin and test business rules separately.',
      'outcome' => 'An observable result that satisfies the Single responsibility guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Single responsibility design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Single responsibility worked artifact',
        'purpose' => 'Inspect how the Single responsibility decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Single responsibility decision must protect.',
        ),
        'content' => 'Decision: Single responsibility
Question: A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?
Required guarantee: Use a FormRequest for validation and authorization, an application service to coordinate checkout, a pricing component for discounts, a gateway for charging, and a queued notification after commit. Keep the controller thin and test business rules separately.
Failure to prevent: The Single responsibility implementation answers \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\' without proving FormRequest. The result can appear correct while notification commit remains unverified, leaving the exact failure named by the question undetected.
Evidence: FormRequest; service business flow; gateway; notification commit',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Single responsibility.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Single responsibility guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Single responsibility implementation answers \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\' without proving FormRequest. The result can appear correct while notification commit remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Single responsibility result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Single responsibility and must resolve this concrete requirement: A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live? Acceptance evidence covers FormRequest, service business flow, gateway, notification commit, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Single responsibility implementation answers \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\' without proving FormRequest. The result can appear correct while notification commit remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify FormRequest with a focused assertion, state query, log, metric, or reproducible operational check for Single responsibility.',
        1 => 'Verify service business flow with a focused assertion, state query, log, metric, or reproducible operational check for Single responsibility.',
        2 => 'Verify gateway with a focused assertion, state query, log, metric, or reproducible operational check for Single responsibility.',
        3 => 'Verify notification commit with a focused assertion, state query, log, metric, or reproducible operational check for Single responsibility.',
      ),
      'verification' => 
      array (
        0 => 'Verify FormRequest with a focused assertion, state query, log, metric, or reproducible operational check for Single responsibility.',
        1 => 'Verify service business flow with a focused assertion, state query, log, metric, or reproducible operational check for Single responsibility.',
        2 => 'Verify gateway with a focused assertion, state query, log, metric, or reproducible operational check for Single responsibility.',
        3 => 'Verify notification commit with a focused assertion, state query, log, metric, or reproducible operational check for Single responsibility.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Single responsibility provide when answering \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\'?',
        'answer' => 'Use a FormRequest for validation and authorization, an application service to coordinate checkout, a pricing component for discounts, a gateway for charging, and a queued notification after commit. Keep the controller thin and test business rules separately. Verification and rubric coverage: - FormRequest: formrequest.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Single responsibility decisions and evidence must be traced for \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\'?',
        'answer' => 'FormRequest: For Single responsibility, explain FormRequest with concrete evidence such as formrequest and connect that evidence to the decision \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\'. service business flow: For Single responsibility, explain service business flow with concrete evidence such as service and connect that evidence to the decision \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\'. gateway: For Single responsibility, explain gateway with concrete evidence such as gateway and connect that evidence to the decision \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\'. notification commit: For Single responsibility, explain notification commit with concrete evidence such as aftercommit, after commit, commit and connect that evidence to the decision \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Single responsibility to resolve \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\'?',
        'answer' => 'The team is implementing Single responsibility and must resolve this concrete requirement: A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live? Acceptance evidence covers FormRequest, service business flow, gateway, notification commit, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Single responsibility while answering \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\', and which evidence confirms recovery?',
        'answer' => 'The Single responsibility implementation answers \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\' without proving FormRequest. The result can appear correct while notification commit remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Single responsibility',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Single responsibility guarantee with the simplest alternative that could answer \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Single responsibility, trade off FormRequest against implementation complexity and the cost of proving its evidence in production for \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\'.',
          1 => 'For Single responsibility, trade off service business flow against implementation complexity and the cost of proving its evidence in production for \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\'.',
          2 => 'For Single responsibility, trade off gateway against implementation complexity and the cost of proving its evidence in production for \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\'.',
          3 => 'For Single responsibility, trade off notification commit against implementation complexity and the cost of proving its evidence in production for \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\'.',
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
        'term' => 'FormRequest',
        'definition' => 'For Single responsibility, explain FormRequest with concrete evidence such as formrequest and connect that evidence to the decision \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\'. Evidence vocabulary: formrequest.',
      ),
      1 => 
      array (
        'term' => 'service business flow',
        'definition' => 'For Single responsibility, explain service business flow with concrete evidence such as service and connect that evidence to the decision \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\'. Evidence vocabulary: service.',
      ),
      2 => 
      array (
        'term' => 'gateway',
        'definition' => 'For Single responsibility, explain gateway with concrete evidence such as gateway and connect that evidence to the decision \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\'. Evidence vocabulary: gateway.',
      ),
      3 => 
      array (
        'term' => 'notification commit',
        'definition' => 'For Single responsibility, explain notification commit with concrete evidence such as aftercommit, after commit, commit and connect that evidence to the decision \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\'. Evidence vocabulary: aftercommit, after commit, commit.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Single responsibility provide when answering \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\'?',
        'answer' => 'Use a FormRequest for validation and authorization, an application service to coordinate checkout, a pricing component for discounts, a gateway for charging, and a queued notification after commit. Keep the controller thin and test business rules separately. Verification and rubric coverage: - FormRequest: formrequest.',
      ),
      1 => 
      array (
        'question' => 'Which Single responsibility decisions and evidence must be traced for \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\'?',
        'answer' => 'FormRequest: For Single responsibility, explain FormRequest with concrete evidence such as formrequest and connect that evidence to the decision \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\'. service business flow: For Single responsibility, explain service business flow with concrete evidence such as service and connect that evidence to the decision \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\'. gateway: For Single responsibility, explain gateway with concrete evidence such as gateway and connect that evidence to the decision \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\'. notification commit: For Single responsibility, explain notification commit with concrete evidence such as aftercommit, after commit, commit and connect that evidence to the decision \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Single responsibility to resolve \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\'?',
        'answer' => 'The team is implementing Single responsibility and must resolve this concrete requirement: A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live? Acceptance evidence covers FormRequest, service business flow, gateway, notification commit, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Single responsibility while answering \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\', and which evidence confirms recovery?',
        'answer' => 'The Single responsibility implementation answers \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\' without proving FormRequest. The result can appear correct while notification commit remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Single responsibility and must resolve this concrete requirement: A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live? Acceptance evidence covers FormRequest, service business flow, gateway, notification commit, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Use a FormRequest for validation and authorization, an application service to coordinate checkout, a pricing component for discounts, a gateway for charging, and a queued notification after commit. Keep the controller thin and test business rules separately.',
        'constraints' => 'The Single responsibility implementation answers \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\' without proving FormRequest. The result can appear correct while notification commit remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Single responsibility implementation answers \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\' without proving FormRequest. The result can appear correct while notification commit remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Single responsibility guarantee no longer holds for the scenario.',
        'prevention' => 'Verify FormRequest with a focused assertion, state query, log, metric, or reproducible operational check for Single responsibility.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify notification commit with a focused assertion, state query, log, metric, or reproducible operational check for Single responsibility.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Single responsibility when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Single responsibility when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify FormRequest with a focused assertion, state query, log, metric, or reproducible operational check for Single responsibility.',
      1 => 'Verify service business flow with a focused assertion, state query, log, metric, or reproducible operational check for Single responsibility.',
      2 => 'Verify gateway with a focused assertion, state query, log, metric, or reproducible operational check for Single responsibility.',
      3 => 'Verify notification commit with a focused assertion, state query, log, metric, or reproducible operational check for Single responsibility.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'FormRequest',
      'description' => 'For Single responsibility, explain FormRequest with concrete evidence such as formrequest and connect that evidence to the decision \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\'.',
      'terms' => 
      array (
        0 => 'formrequest',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'formrequest',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'service business flow',
      'description' => 'For Single responsibility, explain service business flow with concrete evidence such as service and connect that evidence to the decision \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\'.',
      'terms' => 
      array (
        0 => 'service',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'service',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'gateway',
      'description' => 'For Single responsibility, explain gateway with concrete evidence such as gateway and connect that evidence to the decision \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\'.',
      'terms' => 
      array (
        0 => 'gateway',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'gateway',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'notification commit',
      'description' => 'For Single responsibility, explain notification commit with concrete evidence such as aftercommit, after commit, commit and connect that evidence to the decision \'A controller validates orders, calculates discounts, charges cards and sends emails. Where should each responsibility live?\'.',
      'terms' => 
      array (
        0 => 'aftercommit',
        1 => 'after commit',
        2 => 'commit',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'aftercommit',
        ),
        1 => 
        array (
          0 => 'after commit',
        ),
        2 => 
        array (
          0 => 'commit',
        ),
      ),
      'weight' => 1,
    ),
  ),
  'sourceKeys' => 
  array (
    0 => 'php-manual',
    1 => 'http-semantics',
    2 => 'google-sre',
  ),
);
