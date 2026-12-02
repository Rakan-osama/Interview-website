<?php

return array (
  'legacyKey' => '5-7',
  'slug' => 'soft-deletes-and-uniqueness-7',
  'title' => 'Soft deletes and uniqueness',
  'position' => 7,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Soft deletes and uniqueness, apply it to the decision \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Choose whether the identity remains reserved or can be reused. Align application validation and database constraints with that policy using an engine-supported strategy, and define restore conflicts.

The core idea
Test delete, re-registration and restore concurrently; do not assume adding nullable deleted_at to a unique index behaves uniformly.

Treat Soft deletes and uniqueness as a contract at the boundary raised by this question: A soft-deleted user still blocks a unique email. Why, and what policy would you choose? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Soft deletes and uniqueness from the scenario input through the decision point to the result for \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Soft deletes and uniqueness and must resolve this concrete requirement: A soft-deleted user still blocks a unique email. Why, and what policy would you choose? Acceptance evidence covers retained row, policy, database constraint, restore tests, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Soft deletes and uniqueness decision answers \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Soft deletes and uniqueness implementation answers \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\' without proving retained row. The result can appear correct while restore tests remains unverified, leaving the exact failure named by the question undetected.

Correct the Soft deletes and uniqueness design for \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Soft deletes and uniqueness for \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Choose whether the identity remains reserved or can be reused. Align application validation and database constraints with that policy using an engine-supported strategy, and define restore conflicts.',
    'practical_example' => 'The team is implementing Soft deletes and uniqueness and must resolve this concrete requirement: A soft-deleted user still blocks a unique email. Why, and what policy would you choose? Acceptance evidence covers retained row, policy, database constraint, restore tests, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'A soft-deleted user still blocks a unique email. Why, and what policy would you choose? Answer requirements: address retained row; policy; database constraint; restore tests. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Choose whether the identity remains reserved or can be reused. Align application validation and database constraints with that policy using an engine-supported strategy, and define restore conflicts. Test delete, re-registration and restore concurrently; do not assume adding nullable deleted_at to a unique index behaves uniformly. Choose whether the identity remains reserved or can be reused. Align application validation and database constraints with that policy using an engine-supported strategy, and define restore conflicts. The main failure to prevent is: The Soft deletes and uniqueness implementation answers \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\' without proving retained row. The result can appear correct while restore tests remains unverified, leaving the exact failure named by the question undetected. Verify retained row with a focused assertion, state query, log, metric, or reproducible operational check for Soft deletes and uniqueness.',
    'code' => NULL,
    'reference_solution' => 'Choose whether the identity remains reserved or can be reused. Align application validation and database constraints with that policy using an engine-supported strategy, and define restore conflicts. Test delete, re-registration and restore concurrently; do not assume adding nullable deleted_at to a unique index behaves uniformly. Choose whether the identity remains reserved or can be reused. Align application validation and database constraints with that policy using an engine-supported strategy, and define restore conflicts. The main failure to prevent is: The Soft deletes and uniqueness implementation answers \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\' without proving retained row. The result can appear correct while restore tests remains unverified, leaving the exact failure named by the question undetected. Verify retained row with a focused assertion, state query, log, metric, or reproducible operational check for Soft deletes and uniqueness.',
    'common_mistake' => 'The Soft deletes and uniqueness implementation answers \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\' without proving retained row. The result can appear correct while restore tests remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Soft deletes and uniqueness implementation answers \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\' without proving retained row. The result can appear correct while restore tests remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'soft',
      1 => 'deletes',
      2 => 'and',
      3 => 'uniqueness',
      4 => 'row',
      5 => 'policy',
      6 => 'reuse',
      7 => 'unique',
      8 => 'constraint',
      9 => 'restore',
      10 => 'test',
    ),
    'brief' => 'Choose whether the identity remains reserved or can be reused. Align application validation and database constraints with that policy using an engine-supported strategy, and define restore conflicts.',
    'definition' => 'Choose whether the identity remains reserved or can be reused. Align application validation and database constraints with that policy using an engine-supported strategy, and define restore conflicts. Test delete, re-registration and restore concurrently; do not assume adding nullable deleted_at to a unique index behaves uniformly.',
    'overview' => 
    array (
      'summary' => 'Choose whether the identity remains reserved or can be reused. Align application validation and database constraints with that policy using an engine-supported strategy, and define restore conflicts.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\' can violate the Soft deletes and uniqueness guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Soft deletes and uniqueness, apply it to the decision \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Soft deletes and uniqueness guarantees for \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'retained row',
        'explanation' => 'For Soft deletes and uniqueness, explain retained row with concrete evidence such as row, soft and connect that evidence to the decision \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'policy',
        'explanation' => 'For Soft deletes and uniqueness, explain policy with concrete evidence such as policy, reuse and connect that evidence to the decision \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'database constraint',
        'explanation' => 'For Soft deletes and uniqueness, explain database constraint with concrete evidence such as unique, constraint and connect that evidence to the decision \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'restore tests',
        'explanation' => 'For Soft deletes and uniqueness, explain restore tests with concrete evidence such as restore, test and connect that evidence to the decision \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\', locate the first state or assumption that can violate the Soft deletes and uniqueness guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Test delete, re-registration and restore concurrently; do not assume adding nullable deleted_at to a unique index behaves uniformly.',
          1 => 'Treat Soft deletes and uniqueness as a contract at the boundary raised by this question: A soft-deleted user still blocks a unique email. Why, and what policy would you choose? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Soft deletes and uniqueness from the scenario input through the decision point to the result for \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'retained row: For Soft deletes and uniqueness, explain retained row with concrete evidence such as row, soft and connect that evidence to the decision \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\'.',
          1 => 'policy: For Soft deletes and uniqueness, explain policy with concrete evidence such as policy, reuse and connect that evidence to the decision \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\'.',
          2 => 'database constraint: For Soft deletes and uniqueness, explain database constraint with concrete evidence such as unique, constraint and connect that evidence to the decision \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\'.',
          3 => 'restore tests: For Soft deletes and uniqueness, explain restore tests with concrete evidence such as restore, test and connect that evidence to the decision \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\'.',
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
          0 => 'The team is implementing Soft deletes and uniqueness and must resolve this concrete requirement: A soft-deleted user still blocks a unique email. Why, and what policy would you choose? Acceptance evidence covers retained row, policy, database constraint, restore tests, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Soft deletes and uniqueness decision answers \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\'.',
          1 => 'Decision: apply the Soft deletes and uniqueness rule at the component that owns the invariant.',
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
          0 => 'The Soft deletes and uniqueness implementation answers \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\' without proving retained row. The result can appear correct while restore tests remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Soft deletes and uniqueness design for \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Soft deletes and uniqueness for \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify retained row with a focused assertion, state query, log, metric, or reproducible operational check for Soft deletes and uniqueness.',
          1 => 'Verify policy with a focused assertion, state query, log, metric, or reproducible operational check for Soft deletes and uniqueness.',
          2 => 'Verify database constraint with a focused assertion, state query, log, metric, or reproducible operational check for Soft deletes and uniqueness.',
          3 => 'Verify restore tests with a focused assertion, state query, log, metric, or reproducible operational check for Soft deletes and uniqueness.',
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
        'title' => 'retained row',
        'description' => 'For Soft deletes and uniqueness, explain retained row with concrete evidence such as row, soft and connect that evidence to the decision \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\'.',
      ),
      1 => 
      array (
        'title' => 'policy',
        'description' => 'For Soft deletes and uniqueness, explain policy with concrete evidence such as policy, reuse and connect that evidence to the decision \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\'.',
      ),
      2 => 
      array (
        'title' => 'database constraint',
        'description' => 'For Soft deletes and uniqueness, explain database constraint with concrete evidence such as unique, constraint and connect that evidence to the decision \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\'.',
      ),
      3 => 
      array (
        'title' => 'restore tests',
        'description' => 'For Soft deletes and uniqueness, explain restore tests with concrete evidence such as restore, test and connect that evidence to the decision \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Soft deletes and uniqueness decision',
      'scenario' => 'The team is implementing Soft deletes and uniqueness and must resolve this concrete requirement: A soft-deleted user still blocks a unique email. Why, and what policy would you choose? Acceptance evidence covers retained row, policy, database constraint, restore tests, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?',
      'decision' => 'Choose whether the identity remains reserved or can be reused. Align application validation and database constraints with that policy using an engine-supported strategy, and define restore conflicts.',
      'outcome' => 'An observable result that satisfies the Soft deletes and uniqueness guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Soft deletes and uniqueness design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Soft deletes and uniqueness worked artifact',
        'purpose' => 'Inspect how the Soft deletes and uniqueness decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Soft deletes and uniqueness decision must protect.',
        ),
        'content' => 'Decision: Soft deletes and uniqueness
Question: A soft-deleted user still blocks a unique email. Why, and what policy would you choose?
Required guarantee: Choose whether the identity remains reserved or can be reused. Align application validation and database constraints with that policy using an engine-supported strategy, and define restore conflicts.
Failure to prevent: The Soft deletes and uniqueness implementation answers \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\' without proving retained row. The result can appear correct while restore tests remains unverified, leaving the exact failure named by the question undetected.
Evidence: retained row; policy; database constraint; restore tests',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Soft deletes and uniqueness.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Soft deletes and uniqueness guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Soft deletes and uniqueness implementation answers \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\' without proving retained row. The result can appear correct while restore tests remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Soft deletes and uniqueness result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Soft deletes and uniqueness and must resolve this concrete requirement: A soft-deleted user still blocks a unique email. Why, and what policy would you choose? Acceptance evidence covers retained row, policy, database constraint, restore tests, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Soft deletes and uniqueness implementation answers \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\' without proving retained row. The result can appear correct while restore tests remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify retained row with a focused assertion, state query, log, metric, or reproducible operational check for Soft deletes and uniqueness.',
        1 => 'Verify policy with a focused assertion, state query, log, metric, or reproducible operational check for Soft deletes and uniqueness.',
        2 => 'Verify database constraint with a focused assertion, state query, log, metric, or reproducible operational check for Soft deletes and uniqueness.',
        3 => 'Verify restore tests with a focused assertion, state query, log, metric, or reproducible operational check for Soft deletes and uniqueness.',
      ),
      'verification' => 
      array (
        0 => 'Verify retained row with a focused assertion, state query, log, metric, or reproducible operational check for Soft deletes and uniqueness.',
        1 => 'Verify policy with a focused assertion, state query, log, metric, or reproducible operational check for Soft deletes and uniqueness.',
        2 => 'Verify database constraint with a focused assertion, state query, log, metric, or reproducible operational check for Soft deletes and uniqueness.',
        3 => 'Verify restore tests with a focused assertion, state query, log, metric, or reproducible operational check for Soft deletes and uniqueness.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Soft deletes and uniqueness provide when answering \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\'?',
        'answer' => 'Choose whether the identity remains reserved or can be reused. Align application validation and database constraints with that policy using an engine-supported strategy, and define restore conflicts. Test delete, re-registration and restore concurrently; do not assume adding nullable deleted_at to a unique index behaves uniformly.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Soft deletes and uniqueness decisions and evidence must be traced for \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\'?',
        'answer' => 'retained row: For Soft deletes and uniqueness, explain retained row with concrete evidence such as row, soft and connect that evidence to the decision \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\'. policy: For Soft deletes and uniqueness, explain policy with concrete evidence such as policy, reuse and connect that evidence to the decision \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\'. database constraint: For Soft deletes and uniqueness, explain database constraint with concrete evidence such as unique, constraint and connect that evidence to the decision \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\'. restore tests: For Soft deletes and uniqueness, explain restore tests with concrete evidence such as restore, test and connect that evidence to the decision \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Soft deletes and uniqueness to resolve \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\'?',
        'answer' => 'The team is implementing Soft deletes and uniqueness and must resolve this concrete requirement: A soft-deleted user still blocks a unique email. Why, and what policy would you choose? Acceptance evidence covers retained row, policy, database constraint, restore tests, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Soft deletes and uniqueness while answering \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\', and which evidence confirms recovery?',
        'answer' => 'The Soft deletes and uniqueness implementation answers \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\' without proving retained row. The result can appear correct while restore tests remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Soft deletes and uniqueness',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Soft deletes and uniqueness guarantee with the simplest alternative that could answer \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Soft deletes and uniqueness, trade off retained row against implementation complexity and the cost of proving its evidence in production for \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\'.',
          1 => 'For Soft deletes and uniqueness, trade off policy against implementation complexity and the cost of proving its evidence in production for \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\'.',
          2 => 'For Soft deletes and uniqueness, trade off database constraint against implementation complexity and the cost of proving its evidence in production for \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\'.',
          3 => 'For Soft deletes and uniqueness, trade off restore tests against implementation complexity and the cost of proving its evidence in production for \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\'.',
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
        'term' => 'retained row',
        'definition' => 'For Soft deletes and uniqueness, explain retained row with concrete evidence such as row, soft and connect that evidence to the decision \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\'. Evidence vocabulary: row, soft.',
      ),
      1 => 
      array (
        'term' => 'policy',
        'definition' => 'For Soft deletes and uniqueness, explain policy with concrete evidence such as policy, reuse and connect that evidence to the decision \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\'. Evidence vocabulary: policy, reuse.',
      ),
      2 => 
      array (
        'term' => 'database constraint',
        'definition' => 'For Soft deletes and uniqueness, explain database constraint with concrete evidence such as unique, constraint and connect that evidence to the decision \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\'. Evidence vocabulary: unique, constraint.',
      ),
      3 => 
      array (
        'term' => 'restore tests',
        'definition' => 'For Soft deletes and uniqueness, explain restore tests with concrete evidence such as restore, test and connect that evidence to the decision \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\'. Evidence vocabulary: restore, test.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Soft deletes and uniqueness provide when answering \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\'?',
        'answer' => 'Choose whether the identity remains reserved or can be reused. Align application validation and database constraints with that policy using an engine-supported strategy, and define restore conflicts. Test delete, re-registration and restore concurrently; do not assume adding nullable deleted_at to a unique index behaves uniformly.',
      ),
      1 => 
      array (
        'question' => 'Which Soft deletes and uniqueness decisions and evidence must be traced for \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\'?',
        'answer' => 'retained row: For Soft deletes and uniqueness, explain retained row with concrete evidence such as row, soft and connect that evidence to the decision \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\'. policy: For Soft deletes and uniqueness, explain policy with concrete evidence such as policy, reuse and connect that evidence to the decision \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\'. database constraint: For Soft deletes and uniqueness, explain database constraint with concrete evidence such as unique, constraint and connect that evidence to the decision \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\'. restore tests: For Soft deletes and uniqueness, explain restore tests with concrete evidence such as restore, test and connect that evidence to the decision \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Soft deletes and uniqueness to resolve \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\'?',
        'answer' => 'The team is implementing Soft deletes and uniqueness and must resolve this concrete requirement: A soft-deleted user still blocks a unique email. Why, and what policy would you choose? Acceptance evidence covers retained row, policy, database constraint, restore tests, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Soft deletes and uniqueness while answering \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\', and which evidence confirms recovery?',
        'answer' => 'The Soft deletes and uniqueness implementation answers \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\' without proving retained row. The result can appear correct while restore tests remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Soft deletes and uniqueness and must resolve this concrete requirement: A soft-deleted user still blocks a unique email. Why, and what policy would you choose? Acceptance evidence covers retained row, policy, database constraint, restore tests, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Choose whether the identity remains reserved or can be reused. Align application validation and database constraints with that policy using an engine-supported strategy, and define restore conflicts.',
        'constraints' => 'The Soft deletes and uniqueness implementation answers \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\' without proving retained row. The result can appear correct while restore tests remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Soft deletes and uniqueness implementation answers \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\' without proving retained row. The result can appear correct while restore tests remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Soft deletes and uniqueness guarantee no longer holds for the scenario.',
        'prevention' => 'Verify retained row with a focused assertion, state query, log, metric, or reproducible operational check for Soft deletes and uniqueness.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify restore tests with a focused assertion, state query, log, metric, or reproducible operational check for Soft deletes and uniqueness.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Soft deletes and uniqueness when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Soft deletes and uniqueness when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify retained row with a focused assertion, state query, log, metric, or reproducible operational check for Soft deletes and uniqueness.',
      1 => 'Verify policy with a focused assertion, state query, log, metric, or reproducible operational check for Soft deletes and uniqueness.',
      2 => 'Verify database constraint with a focused assertion, state query, log, metric, or reproducible operational check for Soft deletes and uniqueness.',
      3 => 'Verify restore tests with a focused assertion, state query, log, metric, or reproducible operational check for Soft deletes and uniqueness.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'retained row',
      'description' => 'For Soft deletes and uniqueness, explain retained row with concrete evidence such as row, soft and connect that evidence to the decision \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\'.',
      'terms' => 
      array (
        0 => 'row',
        1 => 'soft',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'row',
        ),
        1 => 
        array (
          0 => 'soft',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'policy',
      'description' => 'For Soft deletes and uniqueness, explain policy with concrete evidence such as policy, reuse and connect that evidence to the decision \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\'.',
      'terms' => 
      array (
        0 => 'policy',
        1 => 'reuse',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'policy',
        ),
        1 => 
        array (
          0 => 'reuse',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'database constraint',
      'description' => 'For Soft deletes and uniqueness, explain database constraint with concrete evidence such as unique, constraint and connect that evidence to the decision \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\'.',
      'terms' => 
      array (
        0 => 'unique',
        1 => 'constraint',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'unique',
        ),
        1 => 
        array (
          0 => 'constraint',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'restore tests',
      'description' => 'For Soft deletes and uniqueness, explain restore tests with concrete evidence such as restore, test and connect that evidence to the decision \'A soft-deleted user still blocks a unique email. Why, and what policy would you choose?\'.',
      'terms' => 
      array (
        0 => 'restore',
        1 => 'test',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'restore',
        ),
        1 => 
        array (
          0 => 'test',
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
