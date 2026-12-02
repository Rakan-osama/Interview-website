<?php

return array (
  'legacyKey' => '51-3',
  'slug' => 'search-filtering-case-4-3',
  'title' => 'Search & Filtering · Case 4',
  'position' => 3,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Search & Filtering · Case 4, apply it to the decision \'How can an old search update resurrect a deleted record?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Events can arrive out of order. Keep source versions and delete semantics.

The core idea
Reject stale updates against newer tombstones.

Treat Search & Filtering · Case 4 as a contract at the boundary raised by this question: How can an old search update resurrect a deleted record? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Search & Filtering · Case 4 from the scenario input through the decision point to the result for \'How can an old search update resurrect a deleted record?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Search & Filtering · Case 4 and must resolve this concrete requirement: How can an old search update resurrect a deleted record? Acceptance evidence covers Events can arrive out of order, Keep source versions and delete semantics, Reject stale updates against newer tombstones, Test rebuild catch-up with concurrent writes, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Search & Filtering · Case 4 decision answers \'How can an old search update resurrect a deleted record?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Search & Filtering · Case 4 implementation answers \'How can an old search update resurrect a deleted record?\' without proving Events can arrive out of order. The result can appear correct while Test rebuild catch-up with concurrent writes remains unverified, leaving the exact failure named by the question undetected.

Correct the Search & Filtering · Case 4 design for \'How can an old search update resurrect a deleted record?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Search & Filtering · Case 4 for \'How can an old search update resurrect a deleted record?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Events can arrive out of order. Keep source versions and delete semantics.',
    'practical_example' => 'The team is implementing Search & Filtering · Case 4 and must resolve this concrete requirement: How can an old search update resurrect a deleted record? Acceptance evidence covers Events can arrive out of order, Keep source versions and delete semantics, Reject stale updates against newer tombstones, Test rebuild catch-up with concurrent writes, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'How can an old search update resurrect a deleted record? Answer requirements: address Events can arrive out of order; Keep source versions and delete semantics; Reject stale updates against newer tombstones; Test rebuild catch-up with concurrent writes. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Events can arrive out of order. Keep source versions and delete semantics. Reject stale updates against newer tombstones. Events can arrive out of order. Keep source versions and delete semantics. The main failure to prevent is: The Search & Filtering · Case 4 implementation answers \'How can an old search update resurrect a deleted record?\' without proving Events can arrive out of order. The result can appear correct while Test rebuild catch-up with concurrent writes remains unverified, leaving the exact failure named by the question undetected. Verify Events can arrive out of order with a focused assertion, state query, log, metric, or reproducible operational check for Search & Filtering · Case 4.',
    'code' => NULL,
    'reference_solution' => 'Events can arrive out of order. Keep source versions and delete semantics. Reject stale updates against newer tombstones. Events can arrive out of order. Keep source versions and delete semantics. The main failure to prevent is: The Search & Filtering · Case 4 implementation answers \'How can an old search update resurrect a deleted record?\' without proving Events can arrive out of order. The result can appear correct while Test rebuild catch-up with concurrent writes remains unverified, leaving the exact failure named by the question undetected. Verify Events can arrive out of order with a focused assertion, state query, log, metric, or reproducible operational check for Search & Filtering · Case 4.',
    'common_mistake' => 'The Search & Filtering · Case 4 implementation answers \'How can an old search update resurrect a deleted record?\' without proving Events can arrive out of order. The result can appear correct while Test rebuild catch-up with concurrent writes remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Search & Filtering · Case 4 implementation answers \'How can an old search update resurrect a deleted record?\' without proving Events can arrive out of order. The result can appear correct while Test rebuild catch-up with concurrent writes remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'search',
      1 => 'filtering',
      2 => 'case',
      3 => 'order',
      4 => 'event',
      5 => 'version',
      6 => 'delete',
      7 => 'stale',
      8 => 'tombstone',
      9 => 'rebuild',
      10 => 'concurrent',
    ),
    'brief' => 'Events can arrive out of order. Keep source versions and delete semantics.',
    'definition' => 'Events can arrive out of order. Keep source versions and delete semantics. Reject stale updates against newer tombstones.',
    'overview' => 
    array (
      'summary' => 'Events can arrive out of order. Keep source versions and delete semantics.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'How can an old search update resurrect a deleted record?\' can violate the Search & Filtering · Case 4 guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Search & Filtering · Case 4, apply it to the decision \'How can an old search update resurrect a deleted record?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Search & Filtering · Case 4 guarantees for \'How can an old search update resurrect a deleted record?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'Events can arrive out of order',
        'explanation' => 'For Search & Filtering · Case 4, explain Events can arrive out of order with concrete evidence such as order, event and connect that evidence to the decision \'How can an old search update resurrect a deleted record?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'Keep source versions and delete semantics',
        'explanation' => 'For Search & Filtering · Case 4, explain Keep source versions and delete semantics with concrete evidence such as version, delete and connect that evidence to the decision \'How can an old search update resurrect a deleted record?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'Reject stale updates against newer tombstones',
        'explanation' => 'For Search & Filtering · Case 4, explain Reject stale updates against newer tombstones with concrete evidence such as stale, tombstone and connect that evidence to the decision \'How can an old search update resurrect a deleted record?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'Test rebuild catch-up with concurrent writes',
        'explanation' => 'For Search & Filtering · Case 4, explain Test rebuild catch-up with concurrent writes with concrete evidence such as rebuild, concurrent and connect that evidence to the decision \'How can an old search update resurrect a deleted record?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'How can an old search update resurrect a deleted record?\', locate the first state or assumption that can violate the Search & Filtering · Case 4 guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Reject stale updates against newer tombstones.',
          1 => 'Treat Search & Filtering · Case 4 as a contract at the boundary raised by this question: How can an old search update resurrect a deleted record? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Search & Filtering · Case 4 from the scenario input through the decision point to the result for \'How can an old search update resurrect a deleted record?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'Events can arrive out of order: For Search & Filtering · Case 4, explain Events can arrive out of order with concrete evidence such as order, event and connect that evidence to the decision \'How can an old search update resurrect a deleted record?\'.',
          1 => 'Keep source versions and delete semantics: For Search & Filtering · Case 4, explain Keep source versions and delete semantics with concrete evidence such as version, delete and connect that evidence to the decision \'How can an old search update resurrect a deleted record?\'.',
          2 => 'Reject stale updates against newer tombstones: For Search & Filtering · Case 4, explain Reject stale updates against newer tombstones with concrete evidence such as stale, tombstone and connect that evidence to the decision \'How can an old search update resurrect a deleted record?\'.',
          3 => 'Test rebuild catch-up with concurrent writes: For Search & Filtering · Case 4, explain Test rebuild catch-up with concurrent writes with concrete evidence such as rebuild, concurrent and connect that evidence to the decision \'How can an old search update resurrect a deleted record?\'.',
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
          0 => 'The team is implementing Search & Filtering · Case 4 and must resolve this concrete requirement: How can an old search update resurrect a deleted record? Acceptance evidence covers Events can arrive out of order, Keep source versions and delete semantics, Reject stale updates against newer tombstones, Test rebuild catch-up with concurrent writes, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Search & Filtering · Case 4 decision answers \'How can an old search update resurrect a deleted record?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'How can an old search update resurrect a deleted record?\'.',
          1 => 'Decision: apply the Search & Filtering · Case 4 rule at the component that owns the invariant.',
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
          0 => 'The Search & Filtering · Case 4 implementation answers \'How can an old search update resurrect a deleted record?\' without proving Events can arrive out of order. The result can appear correct while Test rebuild catch-up with concurrent writes remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Search & Filtering · Case 4 design for \'How can an old search update resurrect a deleted record?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Search & Filtering · Case 4 for \'How can an old search update resurrect a deleted record?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify Events can arrive out of order with a focused assertion, state query, log, metric, or reproducible operational check for Search & Filtering · Case 4.',
          1 => 'Verify Keep source versions and delete semantics with a focused assertion, state query, log, metric, or reproducible operational check for Search & Filtering · Case 4.',
          2 => 'Verify Reject stale updates against newer tombstones with a focused assertion, state query, log, metric, or reproducible operational check for Search & Filtering · Case 4.',
          3 => 'Verify Test rebuild catch-up with concurrent writes with a focused assertion, state query, log, metric, or reproducible operational check for Search & Filtering · Case 4.',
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
        'title' => 'Events can arrive out of order',
        'description' => 'For Search & Filtering · Case 4, explain Events can arrive out of order with concrete evidence such as order, event and connect that evidence to the decision \'How can an old search update resurrect a deleted record?\'.',
      ),
      1 => 
      array (
        'title' => 'Keep source versions and delete semantics',
        'description' => 'For Search & Filtering · Case 4, explain Keep source versions and delete semantics with concrete evidence such as version, delete and connect that evidence to the decision \'How can an old search update resurrect a deleted record?\'.',
      ),
      2 => 
      array (
        'title' => 'Reject stale updates against newer tombstones',
        'description' => 'For Search & Filtering · Case 4, explain Reject stale updates against newer tombstones with concrete evidence such as stale, tombstone and connect that evidence to the decision \'How can an old search update resurrect a deleted record?\'.',
      ),
      3 => 
      array (
        'title' => 'Test rebuild catch-up with concurrent writes',
        'description' => 'For Search & Filtering · Case 4, explain Test rebuild catch-up with concurrent writes with concrete evidence such as rebuild, concurrent and connect that evidence to the decision \'How can an old search update resurrect a deleted record?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Search & Filtering · Case 4 decision',
      'scenario' => 'The team is implementing Search & Filtering · Case 4 and must resolve this concrete requirement: How can an old search update resurrect a deleted record? Acceptance evidence covers Events can arrive out of order, Keep source versions and delete semantics, Reject stale updates against newer tombstones, Test rebuild catch-up with concurrent writes, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'How can an old search update resurrect a deleted record?',
      'decision' => 'Events can arrive out of order. Keep source versions and delete semantics.',
      'outcome' => 'An observable result that satisfies the Search & Filtering · Case 4 guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Search & Filtering · Case 4 design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Search & Filtering · Case 4 worked artifact',
        'purpose' => 'Inspect how the Search & Filtering · Case 4 decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Search & Filtering · Case 4 decision must protect.',
        ),
        'content' => 'Decision: Search & Filtering · Case 4
Question: How can an old search update resurrect a deleted record?
Required guarantee: Events can arrive out of order. Keep source versions and delete semantics.
Failure to prevent: The Search & Filtering · Case 4 implementation answers \'How can an old search update resurrect a deleted record?\' without proving Events can arrive out of order. The result can appear correct while Test rebuild catch-up with concurrent writes remains unverified, leaving the exact failure named by the question undetected.
Evidence: Events can arrive out of order; Keep source versions and delete semantics; Reject stale updates against newer tombstones; Test rebuild catch-up with concurrent writes',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Search & Filtering · Case 4.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Search & Filtering · Case 4 guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Search & Filtering · Case 4 implementation answers \'How can an old search update resurrect a deleted record?\' without proving Events can arrive out of order. The result can appear correct while Test rebuild catch-up with concurrent writes remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Search & Filtering · Case 4 result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Search & Filtering · Case 4 and must resolve this concrete requirement: How can an old search update resurrect a deleted record? Acceptance evidence covers Events can arrive out of order, Keep source versions and delete semantics, Reject stale updates against newer tombstones, Test rebuild catch-up with concurrent writes, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Search & Filtering · Case 4 implementation answers \'How can an old search update resurrect a deleted record?\' without proving Events can arrive out of order. The result can appear correct while Test rebuild catch-up with concurrent writes remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify Events can arrive out of order with a focused assertion, state query, log, metric, or reproducible operational check for Search & Filtering · Case 4.',
        1 => 'Verify Keep source versions and delete semantics with a focused assertion, state query, log, metric, or reproducible operational check for Search & Filtering · Case 4.',
        2 => 'Verify Reject stale updates against newer tombstones with a focused assertion, state query, log, metric, or reproducible operational check for Search & Filtering · Case 4.',
        3 => 'Verify Test rebuild catch-up with concurrent writes with a focused assertion, state query, log, metric, or reproducible operational check for Search & Filtering · Case 4.',
      ),
      'verification' => 
      array (
        0 => 'Verify Events can arrive out of order with a focused assertion, state query, log, metric, or reproducible operational check for Search & Filtering · Case 4.',
        1 => 'Verify Keep source versions and delete semantics with a focused assertion, state query, log, metric, or reproducible operational check for Search & Filtering · Case 4.',
        2 => 'Verify Reject stale updates against newer tombstones with a focused assertion, state query, log, metric, or reproducible operational check for Search & Filtering · Case 4.',
        3 => 'Verify Test rebuild catch-up with concurrent writes with a focused assertion, state query, log, metric, or reproducible operational check for Search & Filtering · Case 4.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Search & Filtering · Case 4 provide when answering \'How can an old search update resurrect a deleted record?\'?',
        'answer' => 'Events can arrive out of order. Keep source versions and delete semantics. Reject stale updates against newer tombstones.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Search & Filtering · Case 4 decisions and evidence must be traced for \'How can an old search update resurrect a deleted record?\'?',
        'answer' => 'Events can arrive out of order: For Search & Filtering · Case 4, explain Events can arrive out of order with concrete evidence such as order, event and connect that evidence to the decision \'How can an old search update resurrect a deleted record?\'. Keep source versions and delete semantics: For Search & Filtering · Case 4, explain Keep source versions and delete semantics with concrete evidence such as version, delete and connect that evidence to the decision \'How can an old search update resurrect a deleted record?\'. Reject stale updates against newer tombstones: For Search & Filtering · Case 4, explain Reject stale updates against newer tombstones with concrete evidence such as stale, tombstone and connect that evidence to the decision \'How can an old search update resurrect a deleted record?\'. Test rebuild catch-up with concurrent writes: For Search & Filtering · Case 4, explain Test rebuild catch-up with concurrent writes with concrete evidence such as rebuild, concurrent and connect that evidence to the decision \'How can an old search update resurrect a deleted record?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Search & Filtering · Case 4 to resolve \'How can an old search update resurrect a deleted record?\'?',
        'answer' => 'The team is implementing Search & Filtering · Case 4 and must resolve this concrete requirement: How can an old search update resurrect a deleted record? Acceptance evidence covers Events can arrive out of order, Keep source versions and delete semantics, Reject stale updates against newer tombstones, Test rebuild catch-up with concurrent writes, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Search & Filtering · Case 4 while answering \'How can an old search update resurrect a deleted record?\', and which evidence confirms recovery?',
        'answer' => 'The Search & Filtering · Case 4 implementation answers \'How can an old search update resurrect a deleted record?\' without proving Events can arrive out of order. The result can appear correct while Test rebuild catch-up with concurrent writes remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Search & Filtering · Case 4',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Search & Filtering · Case 4 guarantee with the simplest alternative that could answer \'How can an old search update resurrect a deleted record?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Search & Filtering · Case 4, trade off Events can arrive out of order against implementation complexity and the cost of proving its evidence in production for \'How can an old search update resurrect a deleted record?\'.',
          1 => 'For Search & Filtering · Case 4, trade off Keep source versions and delete semantics against implementation complexity and the cost of proving its evidence in production for \'How can an old search update resurrect a deleted record?\'.',
          2 => 'For Search & Filtering · Case 4, trade off Reject stale updates against newer tombstones against implementation complexity and the cost of proving its evidence in production for \'How can an old search update resurrect a deleted record?\'.',
          3 => 'For Search & Filtering · Case 4, trade off Test rebuild catch-up with concurrent writes against implementation complexity and the cost of proving its evidence in production for \'How can an old search update resurrect a deleted record?\'.',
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
        'term' => 'Events can arrive out of order',
        'definition' => 'For Search & Filtering · Case 4, explain Events can arrive out of order with concrete evidence such as order, event and connect that evidence to the decision \'How can an old search update resurrect a deleted record?\'. Evidence vocabulary: order, event.',
      ),
      1 => 
      array (
        'term' => 'Keep source versions and delete semantics',
        'definition' => 'For Search & Filtering · Case 4, explain Keep source versions and delete semantics with concrete evidence such as version, delete and connect that evidence to the decision \'How can an old search update resurrect a deleted record?\'. Evidence vocabulary: version, delete.',
      ),
      2 => 
      array (
        'term' => 'Reject stale updates against newer tombstones',
        'definition' => 'For Search & Filtering · Case 4, explain Reject stale updates against newer tombstones with concrete evidence such as stale, tombstone and connect that evidence to the decision \'How can an old search update resurrect a deleted record?\'. Evidence vocabulary: stale, tombstone.',
      ),
      3 => 
      array (
        'term' => 'Test rebuild catch-up with concurrent writes',
        'definition' => 'For Search & Filtering · Case 4, explain Test rebuild catch-up with concurrent writes with concrete evidence such as rebuild, concurrent and connect that evidence to the decision \'How can an old search update resurrect a deleted record?\'. Evidence vocabulary: rebuild, concurrent.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Search & Filtering · Case 4 provide when answering \'How can an old search update resurrect a deleted record?\'?',
        'answer' => 'Events can arrive out of order. Keep source versions and delete semantics. Reject stale updates against newer tombstones.',
      ),
      1 => 
      array (
        'question' => 'Which Search & Filtering · Case 4 decisions and evidence must be traced for \'How can an old search update resurrect a deleted record?\'?',
        'answer' => 'Events can arrive out of order: For Search & Filtering · Case 4, explain Events can arrive out of order with concrete evidence such as order, event and connect that evidence to the decision \'How can an old search update resurrect a deleted record?\'. Keep source versions and delete semantics: For Search & Filtering · Case 4, explain Keep source versions and delete semantics with concrete evidence such as version, delete and connect that evidence to the decision \'How can an old search update resurrect a deleted record?\'. Reject stale updates against newer tombstones: For Search & Filtering · Case 4, explain Reject stale updates against newer tombstones with concrete evidence such as stale, tombstone and connect that evidence to the decision \'How can an old search update resurrect a deleted record?\'. Test rebuild catch-up with concurrent writes: For Search & Filtering · Case 4, explain Test rebuild catch-up with concurrent writes with concrete evidence such as rebuild, concurrent and connect that evidence to the decision \'How can an old search update resurrect a deleted record?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Search & Filtering · Case 4 to resolve \'How can an old search update resurrect a deleted record?\'?',
        'answer' => 'The team is implementing Search & Filtering · Case 4 and must resolve this concrete requirement: How can an old search update resurrect a deleted record? Acceptance evidence covers Events can arrive out of order, Keep source versions and delete semantics, Reject stale updates against newer tombstones, Test rebuild catch-up with concurrent writes, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Search & Filtering · Case 4 while answering \'How can an old search update resurrect a deleted record?\', and which evidence confirms recovery?',
        'answer' => 'The Search & Filtering · Case 4 implementation answers \'How can an old search update resurrect a deleted record?\' without proving Events can arrive out of order. The result can appear correct while Test rebuild catch-up with concurrent writes remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Search & Filtering · Case 4 and must resolve this concrete requirement: How can an old search update resurrect a deleted record? Acceptance evidence covers Events can arrive out of order, Keep source versions and delete semantics, Reject stale updates against newer tombstones, Test rebuild catch-up with concurrent writes, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Events can arrive out of order. Keep source versions and delete semantics.',
        'constraints' => 'The Search & Filtering · Case 4 implementation answers \'How can an old search update resurrect a deleted record?\' without proving Events can arrive out of order. The result can appear correct while Test rebuild catch-up with concurrent writes remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Search & Filtering · Case 4 implementation answers \'How can an old search update resurrect a deleted record?\' without proving Events can arrive out of order. The result can appear correct while Test rebuild catch-up with concurrent writes remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Search & Filtering · Case 4 guarantee no longer holds for the scenario.',
        'prevention' => 'Verify Events can arrive out of order with a focused assertion, state query, log, metric, or reproducible operational check for Search & Filtering · Case 4.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify Test rebuild catch-up with concurrent writes with a focused assertion, state query, log, metric, or reproducible operational check for Search & Filtering · Case 4.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Search & Filtering · Case 4 when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Search & Filtering · Case 4 when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify Events can arrive out of order with a focused assertion, state query, log, metric, or reproducible operational check for Search & Filtering · Case 4.',
      1 => 'Verify Keep source versions and delete semantics with a focused assertion, state query, log, metric, or reproducible operational check for Search & Filtering · Case 4.',
      2 => 'Verify Reject stale updates against newer tombstones with a focused assertion, state query, log, metric, or reproducible operational check for Search & Filtering · Case 4.',
      3 => 'Verify Test rebuild catch-up with concurrent writes with a focused assertion, state query, log, metric, or reproducible operational check for Search & Filtering · Case 4.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'Events can arrive out of order',
      'description' => 'For Search & Filtering · Case 4, explain Events can arrive out of order with concrete evidence such as order, event and connect that evidence to the decision \'How can an old search update resurrect a deleted record?\'.',
      'terms' => 
      array (
        0 => 'order',
        1 => 'event',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'order',
        ),
        1 => 
        array (
          0 => 'event',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'Keep source versions and delete semantics',
      'description' => 'For Search & Filtering · Case 4, explain Keep source versions and delete semantics with concrete evidence such as version, delete and connect that evidence to the decision \'How can an old search update resurrect a deleted record?\'.',
      'terms' => 
      array (
        0 => 'version',
        1 => 'delete',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'version',
        ),
        1 => 
        array (
          0 => 'delete',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'Reject stale updates against newer tombstones',
      'description' => 'For Search & Filtering · Case 4, explain Reject stale updates against newer tombstones with concrete evidence such as stale, tombstone and connect that evidence to the decision \'How can an old search update resurrect a deleted record?\'.',
      'terms' => 
      array (
        0 => 'stale',
        1 => 'tombstone',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'stale',
        ),
        1 => 
        array (
          0 => 'tombstone',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'Test rebuild catch-up with concurrent writes',
      'description' => 'For Search & Filtering · Case 4, explain Test rebuild catch-up with concurrent writes with concrete evidence such as rebuild, concurrent and connect that evidence to the decision \'How can an old search update resurrect a deleted record?\'.',
      'terms' => 
      array (
        0 => 'rebuild',
        1 => 'concurrent',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'rebuild',
        ),
        1 => 
        array (
          0 => 'concurrent',
        ),
      ),
      'weight' => 1,
    ),
  ),
  'sourceKeys' => 
  array (
    0 => 'php-manual',
    1 => 'google-sre',
    2 => 'github-actions',
  ),
);
