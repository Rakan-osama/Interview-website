<?php

return array (
  'legacyKey' => '22-2',
  'slug' => 'git-revert-versus-reset-2',
  'title' => 'Git revert versus reset',
  'position' => 2,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Git revert versus reset, apply it to the decision \'A bad commit is already on the shared main branch. How do you undo it safely?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Prefer git revert for a published shared commit, review the resulting diff and run relevant checks. Coordinate merge-commit reverts carefully, account for already-applied schema/data effects and deploy the validated correction.

The core idea
Use reset for appropriate local history changes without rewriting shared work unexpectedly.

Treat Git revert versus reset as a contract at the boundary raised by this question: A bad commit is already on the shared main branch. How do you undo it safely? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Git revert versus reset from the scenario input through the decision point to the result for \'A bad commit is already on the shared main branch. How do you undo it safely?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Git revert versus reset and must resolve this concrete requirement: A bad commit is already on the shared main branch. How do you undo it safely? Acceptance evidence covers revert, shared history, diff tests, schema effect, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Git revert versus reset decision answers \'A bad commit is already on the shared main branch. How do you undo it safely?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Git revert versus reset implementation answers \'A bad commit is already on the shared main branch. How do you undo it safely?\' without proving revert. The result can appear correct while schema effect remains unverified, leaving the exact failure named by the question undetected.

Correct the Git revert versus reset design for \'A bad commit is already on the shared main branch. How do you undo it safely?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Git revert versus reset for \'A bad commit is already on the shared main branch. How do you undo it safely?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Prefer git revert for a published shared commit, review the resulting diff and run relevant checks. Coordinate merge-commit reverts carefully, account for already-applied schema/data effects and deploy the validated correction.',
    'practical_example' => 'The team is implementing Git revert versus reset and must resolve this concrete requirement: A bad commit is already on the shared main branch. How do you undo it safely? Acceptance evidence covers revert, shared history, diff tests, schema effect, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'A bad commit is already on the shared main branch. How do you undo it safely? Answer requirements: address revert; shared history; diff tests; schema effect. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Prefer git revert for a published shared commit, review the resulting diff and run relevant checks. Coordinate merge-commit reverts carefully, account for already-applied schema/data effects and deploy the validated correction. Use reset for appropriate local history changes without rewriting shared work unexpectedly. Prefer git revert for a published shared commit, review the resulting diff and run relevant checks. Coordinate merge-commit reverts carefully, account for already-applied schema/data effects and deploy the validated correction. The main failure to prevent is: The Git revert versus reset implementation answers \'A bad commit is already on the shared main branch. How do you undo it safely?\' without proving revert. The result can appear correct while schema effect remains unverified, leaving the exact failure named by the question undetected. Verify revert with a focused assertion, state query, log, metric, or reproducible operational check for Git revert versus reset.',
    'code' => NULL,
    'reference_solution' => 'Prefer git revert for a published shared commit, review the resulting diff and run relevant checks. Coordinate merge-commit reverts carefully, account for already-applied schema/data effects and deploy the validated correction. Use reset for appropriate local history changes without rewriting shared work unexpectedly. Prefer git revert for a published shared commit, review the resulting diff and run relevant checks. Coordinate merge-commit reverts carefully, account for already-applied schema/data effects and deploy the validated correction. The main failure to prevent is: The Git revert versus reset implementation answers \'A bad commit is already on the shared main branch. How do you undo it safely?\' without proving revert. The result can appear correct while schema effect remains unverified, leaving the exact failure named by the question undetected. Verify revert with a focused assertion, state query, log, metric, or reproducible operational check for Git revert versus reset.',
    'common_mistake' => 'The Git revert versus reset implementation answers \'A bad commit is already on the shared main branch. How do you undo it safely?\' without proving revert. The result can appear correct while schema effect remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Git revert versus reset implementation answers \'A bad commit is already on the shared main branch. How do you undo it safely?\' without proving revert. The result can appear correct while schema effect remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'git',
      1 => 'revert',
      2 => 'versus',
      3 => 'reset',
      4 => 'shared',
      5 => 'history',
      6 => 'diff',
      7 => 'test',
      8 => 'schema',
      9 => 'data',
    ),
    'brief' => 'Prefer git revert for a published shared commit, review the resulting diff and run relevant checks. Coordinate merge-commit reverts carefully, account for already-applied schema/data effects and deploy the validated correction.',
    'definition' => 'Prefer git revert for a published shared commit, review the resulting diff and run relevant checks. Coordinate merge-commit reverts carefully, account for already-applied schema/data effects and deploy the validated correction. Use reset for appropriate local history changes without rewriting shared work unexpectedly.',
    'overview' => 
    array (
      'summary' => 'Prefer git revert for a published shared commit, review the resulting diff and run relevant checks. Coordinate merge-commit reverts carefully, account for already-applied schema/data effects and deploy the validated correction.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'A bad commit is already on the shared main branch. How do you undo it safely?\' can violate the Git revert versus reset guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Git revert versus reset, apply it to the decision \'A bad commit is already on the shared main branch. How do you undo it safely?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Git revert versus reset guarantees for \'A bad commit is already on the shared main branch. How do you undo it safely?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'revert',
        'explanation' => 'For Git revert versus reset, explain revert with concrete evidence such as revert and connect that evidence to the decision \'A bad commit is already on the shared main branch. How do you undo it safely?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'shared history',
        'explanation' => 'For Git revert versus reset, explain shared history with concrete evidence such as shared, history and connect that evidence to the decision \'A bad commit is already on the shared main branch. How do you undo it safely?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'diff tests',
        'explanation' => 'For Git revert versus reset, explain diff tests with concrete evidence such as diff, test and connect that evidence to the decision \'A bad commit is already on the shared main branch. How do you undo it safely?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'schema effect',
        'explanation' => 'For Git revert versus reset, explain schema effect with concrete evidence such as schema, data and connect that evidence to the decision \'A bad commit is already on the shared main branch. How do you undo it safely?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'A bad commit is already on the shared main branch. How do you undo it safely?\', locate the first state or assumption that can violate the Git revert versus reset guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Use reset for appropriate local history changes without rewriting shared work unexpectedly.',
          1 => 'Treat Git revert versus reset as a contract at the boundary raised by this question: A bad commit is already on the shared main branch. How do you undo it safely? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Git revert versus reset from the scenario input through the decision point to the result for \'A bad commit is already on the shared main branch. How do you undo it safely?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'revert: For Git revert versus reset, explain revert with concrete evidence such as revert and connect that evidence to the decision \'A bad commit is already on the shared main branch. How do you undo it safely?\'.',
          1 => 'shared history: For Git revert versus reset, explain shared history with concrete evidence such as shared, history and connect that evidence to the decision \'A bad commit is already on the shared main branch. How do you undo it safely?\'.',
          2 => 'diff tests: For Git revert versus reset, explain diff tests with concrete evidence such as diff, test and connect that evidence to the decision \'A bad commit is already on the shared main branch. How do you undo it safely?\'.',
          3 => 'schema effect: For Git revert versus reset, explain schema effect with concrete evidence such as schema, data and connect that evidence to the decision \'A bad commit is already on the shared main branch. How do you undo it safely?\'.',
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
          0 => 'The team is implementing Git revert versus reset and must resolve this concrete requirement: A bad commit is already on the shared main branch. How do you undo it safely? Acceptance evidence covers revert, shared history, diff tests, schema effect, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Git revert versus reset decision answers \'A bad commit is already on the shared main branch. How do you undo it safely?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'A bad commit is already on the shared main branch. How do you undo it safely?\'.',
          1 => 'Decision: apply the Git revert versus reset rule at the component that owns the invariant.',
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
          0 => 'The Git revert versus reset implementation answers \'A bad commit is already on the shared main branch. How do you undo it safely?\' without proving revert. The result can appear correct while schema effect remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Git revert versus reset design for \'A bad commit is already on the shared main branch. How do you undo it safely?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Git revert versus reset for \'A bad commit is already on the shared main branch. How do you undo it safely?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify revert with a focused assertion, state query, log, metric, or reproducible operational check for Git revert versus reset.',
          1 => 'Verify shared history with a focused assertion, state query, log, metric, or reproducible operational check for Git revert versus reset.',
          2 => 'Verify diff tests with a focused assertion, state query, log, metric, or reproducible operational check for Git revert versus reset.',
          3 => 'Verify schema effect with a focused assertion, state query, log, metric, or reproducible operational check for Git revert versus reset.',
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
        'title' => 'revert',
        'description' => 'For Git revert versus reset, explain revert with concrete evidence such as revert and connect that evidence to the decision \'A bad commit is already on the shared main branch. How do you undo it safely?\'.',
      ),
      1 => 
      array (
        'title' => 'shared history',
        'description' => 'For Git revert versus reset, explain shared history with concrete evidence such as shared, history and connect that evidence to the decision \'A bad commit is already on the shared main branch. How do you undo it safely?\'.',
      ),
      2 => 
      array (
        'title' => 'diff tests',
        'description' => 'For Git revert versus reset, explain diff tests with concrete evidence such as diff, test and connect that evidence to the decision \'A bad commit is already on the shared main branch. How do you undo it safely?\'.',
      ),
      3 => 
      array (
        'title' => 'schema effect',
        'description' => 'For Git revert versus reset, explain schema effect with concrete evidence such as schema, data and connect that evidence to the decision \'A bad commit is already on the shared main branch. How do you undo it safely?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Git revert versus reset decision',
      'scenario' => 'The team is implementing Git revert versus reset and must resolve this concrete requirement: A bad commit is already on the shared main branch. How do you undo it safely? Acceptance evidence covers revert, shared history, diff tests, schema effect, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'A bad commit is already on the shared main branch. How do you undo it safely?',
      'decision' => 'Prefer git revert for a published shared commit, review the resulting diff and run relevant checks. Coordinate merge-commit reverts carefully, account for already-applied schema/data effects and deploy the validated correction.',
      'outcome' => 'An observable result that satisfies the Git revert versus reset guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Git revert versus reset design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Git revert versus reset worked artifact',
        'purpose' => 'Inspect how the Git revert versus reset decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Git revert versus reset decision must protect.',
        ),
        'content' => 'Decision: Git revert versus reset
Question: A bad commit is already on the shared main branch. How do you undo it safely?
Required guarantee: Prefer git revert for a published shared commit, review the resulting diff and run relevant checks. Coordinate merge-commit reverts carefully, account for already-applied schema/data effects and deploy the validated correction.
Failure to prevent: The Git revert versus reset implementation answers \'A bad commit is already on the shared main branch. How do you undo it safely?\' without proving revert. The result can appear correct while schema effect remains unverified, leaving the exact failure named by the question undetected.
Evidence: revert; shared history; diff tests; schema effect',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Git revert versus reset.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Git revert versus reset guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Git revert versus reset implementation answers \'A bad commit is already on the shared main branch. How do you undo it safely?\' without proving revert. The result can appear correct while schema effect remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Git revert versus reset result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Git revert versus reset and must resolve this concrete requirement: A bad commit is already on the shared main branch. How do you undo it safely? Acceptance evidence covers revert, shared history, diff tests, schema effect, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Git revert versus reset implementation answers \'A bad commit is already on the shared main branch. How do you undo it safely?\' without proving revert. The result can appear correct while schema effect remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify revert with a focused assertion, state query, log, metric, or reproducible operational check for Git revert versus reset.',
        1 => 'Verify shared history with a focused assertion, state query, log, metric, or reproducible operational check for Git revert versus reset.',
        2 => 'Verify diff tests with a focused assertion, state query, log, metric, or reproducible operational check for Git revert versus reset.',
        3 => 'Verify schema effect with a focused assertion, state query, log, metric, or reproducible operational check for Git revert versus reset.',
      ),
      'verification' => 
      array (
        0 => 'Verify revert with a focused assertion, state query, log, metric, or reproducible operational check for Git revert versus reset.',
        1 => 'Verify shared history with a focused assertion, state query, log, metric, or reproducible operational check for Git revert versus reset.',
        2 => 'Verify diff tests with a focused assertion, state query, log, metric, or reproducible operational check for Git revert versus reset.',
        3 => 'Verify schema effect with a focused assertion, state query, log, metric, or reproducible operational check for Git revert versus reset.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Git revert versus reset provide when answering \'A bad commit is already on the shared main branch. How do you undo it safely?\'?',
        'answer' => 'Prefer git revert for a published shared commit, review the resulting diff and run relevant checks. Coordinate merge-commit reverts carefully, account for already-applied schema/data effects and deploy the validated correction. Use reset for appropriate local history changes without rewriting shared work unexpectedly.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Git revert versus reset decisions and evidence must be traced for \'A bad commit is already on the shared main branch. How do you undo it safely?\'?',
        'answer' => 'revert: For Git revert versus reset, explain revert with concrete evidence such as revert and connect that evidence to the decision \'A bad commit is already on the shared main branch. How do you undo it safely?\'. shared history: For Git revert versus reset, explain shared history with concrete evidence such as shared, history and connect that evidence to the decision \'A bad commit is already on the shared main branch. How do you undo it safely?\'. diff tests: For Git revert versus reset, explain diff tests with concrete evidence such as diff, test and connect that evidence to the decision \'A bad commit is already on the shared main branch. How do you undo it safely?\'. schema effect: For Git revert versus reset, explain schema effect with concrete evidence such as schema, data and connect that evidence to the decision \'A bad commit is already on the shared main branch. How do you undo it safely?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Git revert versus reset to resolve \'A bad commit is already on the shared main branch. How do you undo it safely?\'?',
        'answer' => 'The team is implementing Git revert versus reset and must resolve this concrete requirement: A bad commit is already on the shared main branch. How do you undo it safely? Acceptance evidence covers revert, shared history, diff tests, schema effect, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Git revert versus reset while answering \'A bad commit is already on the shared main branch. How do you undo it safely?\', and which evidence confirms recovery?',
        'answer' => 'The Git revert versus reset implementation answers \'A bad commit is already on the shared main branch. How do you undo it safely?\' without proving revert. The result can appear correct while schema effect remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Git revert versus reset',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Git revert versus reset guarantee with the simplest alternative that could answer \'A bad commit is already on the shared main branch. How do you undo it safely?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Git revert versus reset, trade off revert against implementation complexity and the cost of proving its evidence in production for \'A bad commit is already on the shared main branch. How do you undo it safely?\'.',
          1 => 'For Git revert versus reset, trade off shared history against implementation complexity and the cost of proving its evidence in production for \'A bad commit is already on the shared main branch. How do you undo it safely?\'.',
          2 => 'For Git revert versus reset, trade off diff tests against implementation complexity and the cost of proving its evidence in production for \'A bad commit is already on the shared main branch. How do you undo it safely?\'.',
          3 => 'For Git revert versus reset, trade off schema effect against implementation complexity and the cost of proving its evidence in production for \'A bad commit is already on the shared main branch. How do you undo it safely?\'.',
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
        'term' => 'revert',
        'definition' => 'For Git revert versus reset, explain revert with concrete evidence such as revert and connect that evidence to the decision \'A bad commit is already on the shared main branch. How do you undo it safely?\'. Evidence vocabulary: revert.',
      ),
      1 => 
      array (
        'term' => 'shared history',
        'definition' => 'For Git revert versus reset, explain shared history with concrete evidence such as shared, history and connect that evidence to the decision \'A bad commit is already on the shared main branch. How do you undo it safely?\'. Evidence vocabulary: shared, history.',
      ),
      2 => 
      array (
        'term' => 'diff tests',
        'definition' => 'For Git revert versus reset, explain diff tests with concrete evidence such as diff, test and connect that evidence to the decision \'A bad commit is already on the shared main branch. How do you undo it safely?\'. Evidence vocabulary: diff, test.',
      ),
      3 => 
      array (
        'term' => 'schema effect',
        'definition' => 'For Git revert versus reset, explain schema effect with concrete evidence such as schema, data and connect that evidence to the decision \'A bad commit is already on the shared main branch. How do you undo it safely?\'. Evidence vocabulary: schema, data.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Git revert versus reset provide when answering \'A bad commit is already on the shared main branch. How do you undo it safely?\'?',
        'answer' => 'Prefer git revert for a published shared commit, review the resulting diff and run relevant checks. Coordinate merge-commit reverts carefully, account for already-applied schema/data effects and deploy the validated correction. Use reset for appropriate local history changes without rewriting shared work unexpectedly.',
      ),
      1 => 
      array (
        'question' => 'Which Git revert versus reset decisions and evidence must be traced for \'A bad commit is already on the shared main branch. How do you undo it safely?\'?',
        'answer' => 'revert: For Git revert versus reset, explain revert with concrete evidence such as revert and connect that evidence to the decision \'A bad commit is already on the shared main branch. How do you undo it safely?\'. shared history: For Git revert versus reset, explain shared history with concrete evidence such as shared, history and connect that evidence to the decision \'A bad commit is already on the shared main branch. How do you undo it safely?\'. diff tests: For Git revert versus reset, explain diff tests with concrete evidence such as diff, test and connect that evidence to the decision \'A bad commit is already on the shared main branch. How do you undo it safely?\'. schema effect: For Git revert versus reset, explain schema effect with concrete evidence such as schema, data and connect that evidence to the decision \'A bad commit is already on the shared main branch. How do you undo it safely?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Git revert versus reset to resolve \'A bad commit is already on the shared main branch. How do you undo it safely?\'?',
        'answer' => 'The team is implementing Git revert versus reset and must resolve this concrete requirement: A bad commit is already on the shared main branch. How do you undo it safely? Acceptance evidence covers revert, shared history, diff tests, schema effect, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Git revert versus reset while answering \'A bad commit is already on the shared main branch. How do you undo it safely?\', and which evidence confirms recovery?',
        'answer' => 'The Git revert versus reset implementation answers \'A bad commit is already on the shared main branch. How do you undo it safely?\' without proving revert. The result can appear correct while schema effect remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Git revert versus reset and must resolve this concrete requirement: A bad commit is already on the shared main branch. How do you undo it safely? Acceptance evidence covers revert, shared history, diff tests, schema effect, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Prefer git revert for a published shared commit, review the resulting diff and run relevant checks. Coordinate merge-commit reverts carefully, account for already-applied schema/data effects and deploy the validated correction.',
        'constraints' => 'The Git revert versus reset implementation answers \'A bad commit is already on the shared main branch. How do you undo it safely?\' without proving revert. The result can appear correct while schema effect remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Git revert versus reset implementation answers \'A bad commit is already on the shared main branch. How do you undo it safely?\' without proving revert. The result can appear correct while schema effect remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Git revert versus reset guarantee no longer holds for the scenario.',
        'prevention' => 'Verify revert with a focused assertion, state query, log, metric, or reproducible operational check for Git revert versus reset.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify schema effect with a focused assertion, state query, log, metric, or reproducible operational check for Git revert versus reset.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Git revert versus reset when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Git revert versus reset when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify revert with a focused assertion, state query, log, metric, or reproducible operational check for Git revert versus reset.',
      1 => 'Verify shared history with a focused assertion, state query, log, metric, or reproducible operational check for Git revert versus reset.',
      2 => 'Verify diff tests with a focused assertion, state query, log, metric, or reproducible operational check for Git revert versus reset.',
      3 => 'Verify schema effect with a focused assertion, state query, log, metric, or reproducible operational check for Git revert versus reset.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'revert',
      'description' => 'For Git revert versus reset, explain revert with concrete evidence such as revert and connect that evidence to the decision \'A bad commit is already on the shared main branch. How do you undo it safely?\'.',
      'terms' => 
      array (
        0 => 'revert',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'revert',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'shared history',
      'description' => 'For Git revert versus reset, explain shared history with concrete evidence such as shared, history and connect that evidence to the decision \'A bad commit is already on the shared main branch. How do you undo it safely?\'.',
      'terms' => 
      array (
        0 => 'shared',
        1 => 'history',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'shared',
        ),
        1 => 
        array (
          0 => 'history',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'diff tests',
      'description' => 'For Git revert versus reset, explain diff tests with concrete evidence such as diff, test and connect that evidence to the decision \'A bad commit is already on the shared main branch. How do you undo it safely?\'.',
      'terms' => 
      array (
        0 => 'diff',
        1 => 'test',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'diff',
        ),
        1 => 
        array (
          0 => 'test',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'schema effect',
      'description' => 'For Git revert versus reset, explain schema effect with concrete evidence such as schema, data and connect that evidence to the decision \'A bad commit is already on the shared main branch. How do you undo it safely?\'.',
      'terms' => 
      array (
        0 => 'schema',
        1 => 'data',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'schema',
        ),
        1 => 
        array (
          0 => 'data',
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
