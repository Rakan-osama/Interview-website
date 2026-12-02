<?php

return array (
  'legacyKey' => '22-6',
  'slug' => 'merge-rebase-and-conflicts-6',
  'title' => 'Merge, rebase and conflicts',
  'position' => 6,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Merge, rebase and conflicts, apply it to the decision \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Use merge to preserve shared history or rebase appropriate local feature history for a linear sequence. Avoid rewriting shared commits without coordination.

The core idea
Inspect both changes and surrounding behavior, resolve deliberately, review the final diff and run relevant tests before continuing or pushing.

Treat Merge, rebase and conflicts as a contract at the boundary raised by this question: Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Merge, rebase and conflicts from the scenario input through the decision point to the result for \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Merge, rebase and conflicts and must resolve this concrete requirement: Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior? Acceptance evidence covers history rewrite, shared coordination, resolve intent, test diff, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Merge, rebase and conflicts decision answers \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Merge, rebase and conflicts implementation answers \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\' without proving history rewrite. The result can appear correct while test diff remains unverified, leaving the exact failure named by the question undetected.

Correct the Merge, rebase and conflicts design for \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Merge, rebase and conflicts for \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Use merge to preserve shared history or rebase appropriate local feature history for a linear sequence. Avoid rewriting shared commits without coordination.',
    'practical_example' => 'The team is implementing Merge, rebase and conflicts and must resolve this concrete requirement: Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior? Acceptance evidence covers history rewrite, shared coordination, resolve intent, test diff, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior? Answer requirements: address history rewrite; shared coordination; resolve intent; test diff. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Use merge to preserve shared history or rebase appropriate local feature history for a linear sequence. Avoid rewriting shared commits without coordination. Inspect both changes and surrounding behavior, resolve deliberately, review the final diff and run relevant tests before continuing or pushing. Use merge to preserve shared history or rebase appropriate local feature history for a linear sequence. Avoid rewriting shared commits without coordination. The main failure to prevent is: The Merge, rebase and conflicts implementation answers \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\' without proving history rewrite. The result can appear correct while test diff remains unverified, leaving the exact failure named by the question undetected. Verify history rewrite with a focused assertion, state query, log, metric, or reproducible operational check for Merge, rebase and conflicts.',
    'code' => NULL,
    'reference_solution' => 'Use merge to preserve shared history or rebase appropriate local feature history for a linear sequence. Avoid rewriting shared commits without coordination. Inspect both changes and surrounding behavior, resolve deliberately, review the final diff and run relevant tests before continuing or pushing. Use merge to preserve shared history or rebase appropriate local feature history for a linear sequence. Avoid rewriting shared commits without coordination. The main failure to prevent is: The Merge, rebase and conflicts implementation answers \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\' without proving history rewrite. The result can appear correct while test diff remains unverified, leaving the exact failure named by the question undetected. Verify history rewrite with a focused assertion, state query, log, metric, or reproducible operational check for Merge, rebase and conflicts.',
    'common_mistake' => 'The Merge, rebase and conflicts implementation answers \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\' without proving history rewrite. The result can appear correct while test diff remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Merge, rebase and conflicts implementation answers \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\' without proving history rewrite. The result can appear correct while test diff remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'merge',
      1 => 'rebase',
      2 => 'and',
      3 => 'conflicts',
      4 => 'history',
      5 => 'rewrite',
      6 => 'shared',
      7 => 'coordinat',
      8 => 'both',
      9 => 'intent',
      10 => 'test',
      11 => 'diff',
    ),
    'brief' => 'Use merge to preserve shared history or rebase appropriate local feature history for a linear sequence. Avoid rewriting shared commits without coordination.',
    'definition' => 'Use merge to preserve shared history or rebase appropriate local feature history for a linear sequence. Avoid rewriting shared commits without coordination. Inspect both changes and surrounding behavior, resolve deliberately, review the final diff and run relevant tests before continuing or pushing.',
    'overview' => 
    array (
      'summary' => 'Use merge to preserve shared history or rebase appropriate local feature history for a linear sequence. Avoid rewriting shared commits without coordination.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\' can violate the Merge, rebase and conflicts guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Merge, rebase and conflicts, apply it to the decision \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Merge, rebase and conflicts guarantees for \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'history rewrite',
        'explanation' => 'For Merge, rebase and conflicts, explain history rewrite with concrete evidence such as history, rewrite and connect that evidence to the decision \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'shared coordination',
        'explanation' => 'For Merge, rebase and conflicts, explain shared coordination with concrete evidence such as shared, coordinat and connect that evidence to the decision \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'resolve intent',
        'explanation' => 'For Merge, rebase and conflicts, explain resolve intent with concrete evidence such as both, intent and connect that evidence to the decision \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'test diff',
        'explanation' => 'For Merge, rebase and conflicts, explain test diff with concrete evidence such as test, diff and connect that evidence to the decision \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\', locate the first state or assumption that can violate the Merge, rebase and conflicts guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Inspect both changes and surrounding behavior, resolve deliberately, review the final diff and run relevant tests before continuing or pushing.',
          1 => 'Treat Merge, rebase and conflicts as a contract at the boundary raised by this question: Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Merge, rebase and conflicts from the scenario input through the decision point to the result for \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'history rewrite: For Merge, rebase and conflicts, explain history rewrite with concrete evidence such as history, rewrite and connect that evidence to the decision \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\'.',
          1 => 'shared coordination: For Merge, rebase and conflicts, explain shared coordination with concrete evidence such as shared, coordinat and connect that evidence to the decision \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\'.',
          2 => 'resolve intent: For Merge, rebase and conflicts, explain resolve intent with concrete evidence such as both, intent and connect that evidence to the decision \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\'.',
          3 => 'test diff: For Merge, rebase and conflicts, explain test diff with concrete evidence such as test, diff and connect that evidence to the decision \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\'.',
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
          0 => 'The team is implementing Merge, rebase and conflicts and must resolve this concrete requirement: Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior? Acceptance evidence covers history rewrite, shared coordination, resolve intent, test diff, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Merge, rebase and conflicts decision answers \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\'.',
          1 => 'Decision: apply the Merge, rebase and conflicts rule at the component that owns the invariant.',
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
          0 => 'The Merge, rebase and conflicts implementation answers \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\' without proving history rewrite. The result can appear correct while test diff remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Merge, rebase and conflicts design for \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Merge, rebase and conflicts for \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify history rewrite with a focused assertion, state query, log, metric, or reproducible operational check for Merge, rebase and conflicts.',
          1 => 'Verify shared coordination with a focused assertion, state query, log, metric, or reproducible operational check for Merge, rebase and conflicts.',
          2 => 'Verify resolve intent with a focused assertion, state query, log, metric, or reproducible operational check for Merge, rebase and conflicts.',
          3 => 'Verify test diff with a focused assertion, state query, log, metric, or reproducible operational check for Merge, rebase and conflicts.',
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
        'title' => 'history rewrite',
        'description' => 'For Merge, rebase and conflicts, explain history rewrite with concrete evidence such as history, rewrite and connect that evidence to the decision \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\'.',
      ),
      1 => 
      array (
        'title' => 'shared coordination',
        'description' => 'For Merge, rebase and conflicts, explain shared coordination with concrete evidence such as shared, coordinat and connect that evidence to the decision \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\'.',
      ),
      2 => 
      array (
        'title' => 'resolve intent',
        'description' => 'For Merge, rebase and conflicts, explain resolve intent with concrete evidence such as both, intent and connect that evidence to the decision \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\'.',
      ),
      3 => 
      array (
        'title' => 'test diff',
        'description' => 'For Merge, rebase and conflicts, explain test diff with concrete evidence such as test, diff and connect that evidence to the decision \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Merge, rebase and conflicts decision',
      'scenario' => 'The team is implementing Merge, rebase and conflicts and must resolve this concrete requirement: Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior? Acceptance evidence covers history rewrite, shared coordination, resolve intent, test diff, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?',
      'decision' => 'Use merge to preserve shared history or rebase appropriate local feature history for a linear sequence. Avoid rewriting shared commits without coordination.',
      'outcome' => 'An observable result that satisfies the Merge, rebase and conflicts guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Merge, rebase and conflicts design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Merge, rebase and conflicts worked artifact',
        'purpose' => 'Inspect how the Merge, rebase and conflicts decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Merge, rebase and conflicts decision must protect.',
        ),
        'content' => 'Decision: Merge, rebase and conflicts
Question: Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?
Required guarantee: Use merge to preserve shared history or rebase appropriate local feature history for a linear sequence. Avoid rewriting shared commits without coordination.
Failure to prevent: The Merge, rebase and conflicts implementation answers \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\' without proving history rewrite. The result can appear correct while test diff remains unverified, leaving the exact failure named by the question undetected.
Evidence: history rewrite; shared coordination; resolve intent; test diff',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Merge, rebase and conflicts.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Merge, rebase and conflicts guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Merge, rebase and conflicts implementation answers \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\' without proving history rewrite. The result can appear correct while test diff remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Merge, rebase and conflicts result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Merge, rebase and conflicts and must resolve this concrete requirement: Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior? Acceptance evidence covers history rewrite, shared coordination, resolve intent, test diff, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Merge, rebase and conflicts implementation answers \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\' without proving history rewrite. The result can appear correct while test diff remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify history rewrite with a focused assertion, state query, log, metric, or reproducible operational check for Merge, rebase and conflicts.',
        1 => 'Verify shared coordination with a focused assertion, state query, log, metric, or reproducible operational check for Merge, rebase and conflicts.',
        2 => 'Verify resolve intent with a focused assertion, state query, log, metric, or reproducible operational check for Merge, rebase and conflicts.',
        3 => 'Verify test diff with a focused assertion, state query, log, metric, or reproducible operational check for Merge, rebase and conflicts.',
      ),
      'verification' => 
      array (
        0 => 'Verify history rewrite with a focused assertion, state query, log, metric, or reproducible operational check for Merge, rebase and conflicts.',
        1 => 'Verify shared coordination with a focused assertion, state query, log, metric, or reproducible operational check for Merge, rebase and conflicts.',
        2 => 'Verify resolve intent with a focused assertion, state query, log, metric, or reproducible operational check for Merge, rebase and conflicts.',
        3 => 'Verify test diff with a focused assertion, state query, log, metric, or reproducible operational check for Merge, rebase and conflicts.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Merge, rebase and conflicts provide when answering \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\'?',
        'answer' => 'Use merge to preserve shared history or rebase appropriate local feature history for a linear sequence. Avoid rewriting shared commits without coordination. Inspect both changes and surrounding behavior, resolve deliberately, review the final diff and run relevant tests before continuing or pushing.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Merge, rebase and conflicts decisions and evidence must be traced for \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\'?',
        'answer' => 'history rewrite: For Merge, rebase and conflicts, explain history rewrite with concrete evidence such as history, rewrite and connect that evidence to the decision \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\'. shared coordination: For Merge, rebase and conflicts, explain shared coordination with concrete evidence such as shared, coordinat and connect that evidence to the decision \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\'. resolve intent: For Merge, rebase and conflicts, explain resolve intent with concrete evidence such as both, intent and connect that evidence to the decision \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\'. test diff: For Merge, rebase and conflicts, explain test diff with concrete evidence such as test, diff and connect that evidence to the decision \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Merge, rebase and conflicts to resolve \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\'?',
        'answer' => 'The team is implementing Merge, rebase and conflicts and must resolve this concrete requirement: Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior? Acceptance evidence covers history rewrite, shared coordination, resolve intent, test diff, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Merge, rebase and conflicts while answering \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\', and which evidence confirms recovery?',
        'answer' => 'The Merge, rebase and conflicts implementation answers \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\' without proving history rewrite. The result can appear correct while test diff remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Merge, rebase and conflicts',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Merge, rebase and conflicts guarantee with the simplest alternative that could answer \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Merge, rebase and conflicts, trade off history rewrite against implementation complexity and the cost of proving its evidence in production for \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\'.',
          1 => 'For Merge, rebase and conflicts, trade off shared coordination against implementation complexity and the cost of proving its evidence in production for \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\'.',
          2 => 'For Merge, rebase and conflicts, trade off resolve intent against implementation complexity and the cost of proving its evidence in production for \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\'.',
          3 => 'For Merge, rebase and conflicts, trade off test diff against implementation complexity and the cost of proving its evidence in production for \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\'.',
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
        'term' => 'history rewrite',
        'definition' => 'For Merge, rebase and conflicts, explain history rewrite with concrete evidence such as history, rewrite and connect that evidence to the decision \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\'. Evidence vocabulary: history, rewrite.',
      ),
      1 => 
      array (
        'term' => 'shared coordination',
        'definition' => 'For Merge, rebase and conflicts, explain shared coordination with concrete evidence such as shared, coordinat and connect that evidence to the decision \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\'. Evidence vocabulary: shared, coordinat.',
      ),
      2 => 
      array (
        'term' => 'resolve intent',
        'definition' => 'For Merge, rebase and conflicts, explain resolve intent with concrete evidence such as both, intent and connect that evidence to the decision \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\'. Evidence vocabulary: both, intent.',
      ),
      3 => 
      array (
        'term' => 'test diff',
        'definition' => 'For Merge, rebase and conflicts, explain test diff with concrete evidence such as test, diff and connect that evidence to the decision \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\'. Evidence vocabulary: test, diff.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Merge, rebase and conflicts provide when answering \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\'?',
        'answer' => 'Use merge to preserve shared history or rebase appropriate local feature history for a linear sequence. Avoid rewriting shared commits without coordination. Inspect both changes and surrounding behavior, resolve deliberately, review the final diff and run relevant tests before continuing or pushing.',
      ),
      1 => 
      array (
        'question' => 'Which Merge, rebase and conflicts decisions and evidence must be traced for \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\'?',
        'answer' => 'history rewrite: For Merge, rebase and conflicts, explain history rewrite with concrete evidence such as history, rewrite and connect that evidence to the decision \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\'. shared coordination: For Merge, rebase and conflicts, explain shared coordination with concrete evidence such as shared, coordinat and connect that evidence to the decision \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\'. resolve intent: For Merge, rebase and conflicts, explain resolve intent with concrete evidence such as both, intent and connect that evidence to the decision \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\'. test diff: For Merge, rebase and conflicts, explain test diff with concrete evidence such as test, diff and connect that evidence to the decision \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Merge, rebase and conflicts to resolve \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\'?',
        'answer' => 'The team is implementing Merge, rebase and conflicts and must resolve this concrete requirement: Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior? Acceptance evidence covers history rewrite, shared coordination, resolve intent, test diff, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Merge, rebase and conflicts while answering \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\', and which evidence confirms recovery?',
        'answer' => 'The Merge, rebase and conflicts implementation answers \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\' without proving history rewrite. The result can appear correct while test diff remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Merge, rebase and conflicts and must resolve this concrete requirement: Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior? Acceptance evidence covers history rewrite, shared coordination, resolve intent, test diff, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Use merge to preserve shared history or rebase appropriate local feature history for a linear sequence. Avoid rewriting shared commits without coordination.',
        'constraints' => 'The Merge, rebase and conflicts implementation answers \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\' without proving history rewrite. The result can appear correct while test diff remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Merge, rebase and conflicts implementation answers \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\' without proving history rewrite. The result can appear correct while test diff remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Merge, rebase and conflicts guarantee no longer holds for the scenario.',
        'prevention' => 'Verify history rewrite with a focused assertion, state query, log, metric, or reproducible operational check for Merge, rebase and conflicts.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify test diff with a focused assertion, state query, log, metric, or reproducible operational check for Merge, rebase and conflicts.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Merge, rebase and conflicts when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Merge, rebase and conflicts when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify history rewrite with a focused assertion, state query, log, metric, or reproducible operational check for Merge, rebase and conflicts.',
      1 => 'Verify shared coordination with a focused assertion, state query, log, metric, or reproducible operational check for Merge, rebase and conflicts.',
      2 => 'Verify resolve intent with a focused assertion, state query, log, metric, or reproducible operational check for Merge, rebase and conflicts.',
      3 => 'Verify test diff with a focused assertion, state query, log, metric, or reproducible operational check for Merge, rebase and conflicts.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'history rewrite',
      'description' => 'For Merge, rebase and conflicts, explain history rewrite with concrete evidence such as history, rewrite and connect that evidence to the decision \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\'.',
      'terms' => 
      array (
        0 => 'history',
        1 => 'rewrite',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'history',
        ),
        1 => 
        array (
          0 => 'rewrite',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'shared coordination',
      'description' => 'For Merge, rebase and conflicts, explain shared coordination with concrete evidence such as shared, coordinat and connect that evidence to the decision \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\'.',
      'terms' => 
      array (
        0 => 'shared',
        1 => 'coordinat',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'shared',
        ),
        1 => 
        array (
          0 => 'coordinat',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'resolve intent',
      'description' => 'For Merge, rebase and conflicts, explain resolve intent with concrete evidence such as both, intent and connect that evidence to the decision \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\'.',
      'terms' => 
      array (
        0 => 'both',
        1 => 'intent',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'both',
        ),
        1 => 
        array (
          0 => 'intent',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'test diff',
      'description' => 'For Merge, rebase and conflicts, explain test diff with concrete evidence such as test, diff and connect that evidence to the decision \'Compare merge and rebase on a feature branch. How do you resolve a conflict without losing either behavior?\'.',
      'terms' => 
      array (
        0 => 'test',
        1 => 'diff',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'test',
        ),
        1 => 
        array (
          0 => 'diff',
        ),
      ),
      'weight' => 1,
    ),
  ),
  'sourceKeys' => 
  array (
    0 => 'google-sre',
    1 => 'git-book',
    2 => 'github-actions',
  ),
);
