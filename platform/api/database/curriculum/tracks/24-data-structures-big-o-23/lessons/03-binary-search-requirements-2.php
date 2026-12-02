<?php

return array (
  'legacyKey' => '23-2',
  'slug' => 'binary-search-requirements-2',
  'title' => 'Binary search requirements',
  'position' => 2,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Binary search requirements, apply it to the decision \'When is binary search valid and what common boundary bug can cause an infinite loop?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Binary search requires a sorted sequence or monotonic predicate. Maintain a clear interval invariant, compute mid safely and shrink the interval every iteration.

The core idea
Define the not-found result and duplicate policy, test empty/singleton/boundary cases, and distinguish O(log n) search from any prior sorting cost.

Treat Binary search requirements as a contract at the boundary raised by this question: When is binary search valid and what common boundary bug can cause an infinite loop? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Binary search requirements from the scenario input through the decision point to the result for \'When is binary search valid and what common boundary bug can cause an infinite loop?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Binary search requirements and must resolve this concrete requirement: When is binary search valid and what common boundary bug can cause an infinite loop? Acceptance evidence covers sorted monotonic, interval invariant, shrinking, boundary tests, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Binary search requirements decision answers \'When is binary search valid and what common boundary bug can cause an infinite loop?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Binary search requirements implementation answers \'When is binary search valid and what common boundary bug can cause an infinite loop?\' without proving sorted monotonic. The result can appear correct while boundary tests remains unverified, leaving the exact failure named by the question undetected.

Correct the Binary search requirements design for \'When is binary search valid and what common boundary bug can cause an infinite loop?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Binary search requirements for \'When is binary search valid and what common boundary bug can cause an infinite loop?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Binary search requires a sorted sequence or monotonic predicate. Maintain a clear interval invariant, compute mid safely and shrink the interval every iteration.',
    'practical_example' => 'The team is implementing Binary search requirements and must resolve this concrete requirement: When is binary search valid and what common boundary bug can cause an infinite loop? Acceptance evidence covers sorted monotonic, interval invariant, shrinking, boundary tests, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'When is binary search valid and what common boundary bug can cause an infinite loop? Answer requirements: address sorted monotonic; interval invariant; shrinking; boundary tests. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Binary search requires a sorted sequence or monotonic predicate. Maintain a clear interval invariant, compute mid safely and shrink the interval every iteration. Define the not-found result and duplicate policy, test empty/singleton/boundary cases, and distinguish O(log n) search from any prior sorting cost. Binary search requires a sorted sequence or monotonic predicate. Maintain a clear interval invariant, compute mid safely and shrink the interval every iteration. The main failure to prevent is: The Binary search requirements implementation answers \'When is binary search valid and what common boundary bug can cause an infinite loop?\' without proving sorted monotonic. The result can appear correct while boundary tests remains unverified, leaving the exact failure named by the question undetected. Verify sorted monotonic with a focused assertion, state query, log, metric, or reproducible operational check for Binary search requirements.',
    'code' => NULL,
    'reference_solution' => 'Binary search requires a sorted sequence or monotonic predicate. Maintain a clear interval invariant, compute mid safely and shrink the interval every iteration. Define the not-found result and duplicate policy, test empty/singleton/boundary cases, and distinguish O(log n) search from any prior sorting cost. Binary search requires a sorted sequence or monotonic predicate. Maintain a clear interval invariant, compute mid safely and shrink the interval every iteration. The main failure to prevent is: The Binary search requirements implementation answers \'When is binary search valid and what common boundary bug can cause an infinite loop?\' without proving sorted monotonic. The result can appear correct while boundary tests remains unverified, leaving the exact failure named by the question undetected. Verify sorted monotonic with a focused assertion, state query, log, metric, or reproducible operational check for Binary search requirements.',
    'common_mistake' => 'The Binary search requirements implementation answers \'When is binary search valid and what common boundary bug can cause an infinite loop?\' without proving sorted monotonic. The result can appear correct while boundary tests remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Binary search requirements implementation answers \'When is binary search valid and what common boundary bug can cause an infinite loop?\' without proving sorted monotonic. The result can appear correct while boundary tests remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'binary',
      1 => 'search',
      2 => 'requirements',
      3 => 'sort',
      4 => 'monotonic',
      5 => 'invariant',
      6 => 'interval',
      7 => 'shrink',
      8 => 'low',
      9 => 'high',
      10 => 'test',
      11 => 'empty',
    ),
    'brief' => 'Binary search requires a sorted sequence or monotonic predicate. Maintain a clear interval invariant, compute mid safely and shrink the interval every iteration.',
    'definition' => 'Binary search requires a sorted sequence or monotonic predicate. Maintain a clear interval invariant, compute mid safely and shrink the interval every iteration. Define the not-found result and duplicate policy, test empty/singleton/boundary cases, and distinguish O(log n) search from any prior sorting cost.',
    'overview' => 
    array (
      'summary' => 'Binary search requires a sorted sequence or monotonic predicate. Maintain a clear interval invariant, compute mid safely and shrink the interval every iteration.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'When is binary search valid and what common boundary bug can cause an infinite loop?\' can violate the Binary search requirements guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Binary search requirements, apply it to the decision \'When is binary search valid and what common boundary bug can cause an infinite loop?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Binary search requirements guarantees for \'When is binary search valid and what common boundary bug can cause an infinite loop?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'sorted monotonic',
        'explanation' => 'For Binary search requirements, explain sorted monotonic with concrete evidence such as sort, monotonic and connect that evidence to the decision \'When is binary search valid and what common boundary bug can cause an infinite loop?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'interval invariant',
        'explanation' => 'For Binary search requirements, explain interval invariant with concrete evidence such as invariant, interval and connect that evidence to the decision \'When is binary search valid and what common boundary bug can cause an infinite loop?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'shrinking',
        'explanation' => 'For Binary search requirements, explain shrinking with concrete evidence such as shrink, low, high and connect that evidence to the decision \'When is binary search valid and what common boundary bug can cause an infinite loop?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'boundary tests',
        'explanation' => 'For Binary search requirements, explain boundary tests with concrete evidence such as test, empty and connect that evidence to the decision \'When is binary search valid and what common boundary bug can cause an infinite loop?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'When is binary search valid and what common boundary bug can cause an infinite loop?\', locate the first state or assumption that can violate the Binary search requirements guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Define the not-found result and duplicate policy, test empty/singleton/boundary cases, and distinguish O(log n) search from any prior sorting cost.',
          1 => 'Treat Binary search requirements as a contract at the boundary raised by this question: When is binary search valid and what common boundary bug can cause an infinite loop? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Binary search requirements from the scenario input through the decision point to the result for \'When is binary search valid and what common boundary bug can cause an infinite loop?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'sorted monotonic: For Binary search requirements, explain sorted monotonic with concrete evidence such as sort, monotonic and connect that evidence to the decision \'When is binary search valid and what common boundary bug can cause an infinite loop?\'.',
          1 => 'interval invariant: For Binary search requirements, explain interval invariant with concrete evidence such as invariant, interval and connect that evidence to the decision \'When is binary search valid and what common boundary bug can cause an infinite loop?\'.',
          2 => 'shrinking: For Binary search requirements, explain shrinking with concrete evidence such as shrink, low, high and connect that evidence to the decision \'When is binary search valid and what common boundary bug can cause an infinite loop?\'.',
          3 => 'boundary tests: For Binary search requirements, explain boundary tests with concrete evidence such as test, empty and connect that evidence to the decision \'When is binary search valid and what common boundary bug can cause an infinite loop?\'.',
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
          0 => 'The team is implementing Binary search requirements and must resolve this concrete requirement: When is binary search valid and what common boundary bug can cause an infinite loop? Acceptance evidence covers sorted monotonic, interval invariant, shrinking, boundary tests, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Binary search requirements decision answers \'When is binary search valid and what common boundary bug can cause an infinite loop?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'When is binary search valid and what common boundary bug can cause an infinite loop?\'.',
          1 => 'Decision: apply the Binary search requirements rule at the component that owns the invariant.',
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
          0 => 'The Binary search requirements implementation answers \'When is binary search valid and what common boundary bug can cause an infinite loop?\' without proving sorted monotonic. The result can appear correct while boundary tests remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Binary search requirements design for \'When is binary search valid and what common boundary bug can cause an infinite loop?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Binary search requirements for \'When is binary search valid and what common boundary bug can cause an infinite loop?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify sorted monotonic with a focused assertion, state query, log, metric, or reproducible operational check for Binary search requirements.',
          1 => 'Verify interval invariant with a focused assertion, state query, log, metric, or reproducible operational check for Binary search requirements.',
          2 => 'Verify shrinking with a focused assertion, state query, log, metric, or reproducible operational check for Binary search requirements.',
          3 => 'Verify boundary tests with a focused assertion, state query, log, metric, or reproducible operational check for Binary search requirements.',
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
        'title' => 'sorted monotonic',
        'description' => 'For Binary search requirements, explain sorted monotonic with concrete evidence such as sort, monotonic and connect that evidence to the decision \'When is binary search valid and what common boundary bug can cause an infinite loop?\'.',
      ),
      1 => 
      array (
        'title' => 'interval invariant',
        'description' => 'For Binary search requirements, explain interval invariant with concrete evidence such as invariant, interval and connect that evidence to the decision \'When is binary search valid and what common boundary bug can cause an infinite loop?\'.',
      ),
      2 => 
      array (
        'title' => 'shrinking',
        'description' => 'For Binary search requirements, explain shrinking with concrete evidence such as shrink, low, high and connect that evidence to the decision \'When is binary search valid and what common boundary bug can cause an infinite loop?\'.',
      ),
      3 => 
      array (
        'title' => 'boundary tests',
        'description' => 'For Binary search requirements, explain boundary tests with concrete evidence such as test, empty and connect that evidence to the decision \'When is binary search valid and what common boundary bug can cause an infinite loop?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Binary search requirements decision',
      'scenario' => 'The team is implementing Binary search requirements and must resolve this concrete requirement: When is binary search valid and what common boundary bug can cause an infinite loop? Acceptance evidence covers sorted monotonic, interval invariant, shrinking, boundary tests, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'When is binary search valid and what common boundary bug can cause an infinite loop?',
      'decision' => 'Binary search requires a sorted sequence or monotonic predicate. Maintain a clear interval invariant, compute mid safely and shrink the interval every iteration.',
      'outcome' => 'An observable result that satisfies the Binary search requirements guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Binary search requirements design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Binary search requirements worked artifact',
        'purpose' => 'Inspect how the Binary search requirements decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Binary search requirements decision must protect.',
        ),
        'content' => 'Decision: Binary search requirements
Question: When is binary search valid and what common boundary bug can cause an infinite loop?
Required guarantee: Binary search requires a sorted sequence or monotonic predicate. Maintain a clear interval invariant, compute mid safely and shrink the interval every iteration.
Failure to prevent: The Binary search requirements implementation answers \'When is binary search valid and what common boundary bug can cause an infinite loop?\' without proving sorted monotonic. The result can appear correct while boundary tests remains unverified, leaving the exact failure named by the question undetected.
Evidence: sorted monotonic; interval invariant; shrinking; boundary tests',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Binary search requirements.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Binary search requirements guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Binary search requirements implementation answers \'When is binary search valid and what common boundary bug can cause an infinite loop?\' without proving sorted monotonic. The result can appear correct while boundary tests remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Binary search requirements result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Binary search requirements and must resolve this concrete requirement: When is binary search valid and what common boundary bug can cause an infinite loop? Acceptance evidence covers sorted monotonic, interval invariant, shrinking, boundary tests, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Binary search requirements implementation answers \'When is binary search valid and what common boundary bug can cause an infinite loop?\' without proving sorted monotonic. The result can appear correct while boundary tests remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify sorted monotonic with a focused assertion, state query, log, metric, or reproducible operational check for Binary search requirements.',
        1 => 'Verify interval invariant with a focused assertion, state query, log, metric, or reproducible operational check for Binary search requirements.',
        2 => 'Verify shrinking with a focused assertion, state query, log, metric, or reproducible operational check for Binary search requirements.',
        3 => 'Verify boundary tests with a focused assertion, state query, log, metric, or reproducible operational check for Binary search requirements.',
      ),
      'verification' => 
      array (
        0 => 'Verify sorted monotonic with a focused assertion, state query, log, metric, or reproducible operational check for Binary search requirements.',
        1 => 'Verify interval invariant with a focused assertion, state query, log, metric, or reproducible operational check for Binary search requirements.',
        2 => 'Verify shrinking with a focused assertion, state query, log, metric, or reproducible operational check for Binary search requirements.',
        3 => 'Verify boundary tests with a focused assertion, state query, log, metric, or reproducible operational check for Binary search requirements.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Binary search requirements provide when answering \'When is binary search valid and what common boundary bug can cause an infinite loop?\'?',
        'answer' => 'Binary search requires a sorted sequence or monotonic predicate. Maintain a clear interval invariant, compute mid safely and shrink the interval every iteration. Define the not-found result and duplicate policy, test empty/singleton/boundary cases, and distinguish O(log n) search from any prior sorting cost.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Binary search requirements decisions and evidence must be traced for \'When is binary search valid and what common boundary bug can cause an infinite loop?\'?',
        'answer' => 'sorted monotonic: For Binary search requirements, explain sorted monotonic with concrete evidence such as sort, monotonic and connect that evidence to the decision \'When is binary search valid and what common boundary bug can cause an infinite loop?\'. interval invariant: For Binary search requirements, explain interval invariant with concrete evidence such as invariant, interval and connect that evidence to the decision \'When is binary search valid and what common boundary bug can cause an infinite loop?\'. shrinking: For Binary search requirements, explain shrinking with concrete evidence such as shrink, low, high and connect that evidence to the decision \'When is binary search valid and what common boundary bug can cause an infinite loop?\'. boundary tests: For Binary search requirements, explain boundary tests with concrete evidence such as test, empty and connect that evidence to the decision \'When is binary search valid and what common boundary bug can cause an infinite loop?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Binary search requirements to resolve \'When is binary search valid and what common boundary bug can cause an infinite loop?\'?',
        'answer' => 'The team is implementing Binary search requirements and must resolve this concrete requirement: When is binary search valid and what common boundary bug can cause an infinite loop? Acceptance evidence covers sorted monotonic, interval invariant, shrinking, boundary tests, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Binary search requirements while answering \'When is binary search valid and what common boundary bug can cause an infinite loop?\', and which evidence confirms recovery?',
        'answer' => 'The Binary search requirements implementation answers \'When is binary search valid and what common boundary bug can cause an infinite loop?\' without proving sorted monotonic. The result can appear correct while boundary tests remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Binary search requirements',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Binary search requirements guarantee with the simplest alternative that could answer \'When is binary search valid and what common boundary bug can cause an infinite loop?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Binary search requirements, trade off sorted monotonic against implementation complexity and the cost of proving its evidence in production for \'When is binary search valid and what common boundary bug can cause an infinite loop?\'.',
          1 => 'For Binary search requirements, trade off interval invariant against implementation complexity and the cost of proving its evidence in production for \'When is binary search valid and what common boundary bug can cause an infinite loop?\'.',
          2 => 'For Binary search requirements, trade off shrinking against implementation complexity and the cost of proving its evidence in production for \'When is binary search valid and what common boundary bug can cause an infinite loop?\'.',
          3 => 'For Binary search requirements, trade off boundary tests against implementation complexity and the cost of proving its evidence in production for \'When is binary search valid and what common boundary bug can cause an infinite loop?\'.',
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
        'term' => 'sorted monotonic',
        'definition' => 'For Binary search requirements, explain sorted monotonic with concrete evidence such as sort, monotonic and connect that evidence to the decision \'When is binary search valid and what common boundary bug can cause an infinite loop?\'. Evidence vocabulary: sort, monotonic.',
      ),
      1 => 
      array (
        'term' => 'interval invariant',
        'definition' => 'For Binary search requirements, explain interval invariant with concrete evidence such as invariant, interval and connect that evidence to the decision \'When is binary search valid and what common boundary bug can cause an infinite loop?\'. Evidence vocabulary: invariant, interval.',
      ),
      2 => 
      array (
        'term' => 'shrinking',
        'definition' => 'For Binary search requirements, explain shrinking with concrete evidence such as shrink, low, high and connect that evidence to the decision \'When is binary search valid and what common boundary bug can cause an infinite loop?\'. Evidence vocabulary: shrink, low, high.',
      ),
      3 => 
      array (
        'term' => 'boundary tests',
        'definition' => 'For Binary search requirements, explain boundary tests with concrete evidence such as test, empty and connect that evidence to the decision \'When is binary search valid and what common boundary bug can cause an infinite loop?\'. Evidence vocabulary: test, empty.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Binary search requirements provide when answering \'When is binary search valid and what common boundary bug can cause an infinite loop?\'?',
        'answer' => 'Binary search requires a sorted sequence or monotonic predicate. Maintain a clear interval invariant, compute mid safely and shrink the interval every iteration. Define the not-found result and duplicate policy, test empty/singleton/boundary cases, and distinguish O(log n) search from any prior sorting cost.',
      ),
      1 => 
      array (
        'question' => 'Which Binary search requirements decisions and evidence must be traced for \'When is binary search valid and what common boundary bug can cause an infinite loop?\'?',
        'answer' => 'sorted monotonic: For Binary search requirements, explain sorted monotonic with concrete evidence such as sort, monotonic and connect that evidence to the decision \'When is binary search valid and what common boundary bug can cause an infinite loop?\'. interval invariant: For Binary search requirements, explain interval invariant with concrete evidence such as invariant, interval and connect that evidence to the decision \'When is binary search valid and what common boundary bug can cause an infinite loop?\'. shrinking: For Binary search requirements, explain shrinking with concrete evidence such as shrink, low, high and connect that evidence to the decision \'When is binary search valid and what common boundary bug can cause an infinite loop?\'. boundary tests: For Binary search requirements, explain boundary tests with concrete evidence such as test, empty and connect that evidence to the decision \'When is binary search valid and what common boundary bug can cause an infinite loop?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Binary search requirements to resolve \'When is binary search valid and what common boundary bug can cause an infinite loop?\'?',
        'answer' => 'The team is implementing Binary search requirements and must resolve this concrete requirement: When is binary search valid and what common boundary bug can cause an infinite loop? Acceptance evidence covers sorted monotonic, interval invariant, shrinking, boundary tests, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Binary search requirements while answering \'When is binary search valid and what common boundary bug can cause an infinite loop?\', and which evidence confirms recovery?',
        'answer' => 'The Binary search requirements implementation answers \'When is binary search valid and what common boundary bug can cause an infinite loop?\' without proving sorted monotonic. The result can appear correct while boundary tests remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Binary search requirements and must resolve this concrete requirement: When is binary search valid and what common boundary bug can cause an infinite loop? Acceptance evidence covers sorted monotonic, interval invariant, shrinking, boundary tests, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Binary search requires a sorted sequence or monotonic predicate. Maintain a clear interval invariant, compute mid safely and shrink the interval every iteration.',
        'constraints' => 'The Binary search requirements implementation answers \'When is binary search valid and what common boundary bug can cause an infinite loop?\' without proving sorted monotonic. The result can appear correct while boundary tests remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Binary search requirements implementation answers \'When is binary search valid and what common boundary bug can cause an infinite loop?\' without proving sorted monotonic. The result can appear correct while boundary tests remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Binary search requirements guarantee no longer holds for the scenario.',
        'prevention' => 'Verify sorted monotonic with a focused assertion, state query, log, metric, or reproducible operational check for Binary search requirements.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify boundary tests with a focused assertion, state query, log, metric, or reproducible operational check for Binary search requirements.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Binary search requirements when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Binary search requirements when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify sorted monotonic with a focused assertion, state query, log, metric, or reproducible operational check for Binary search requirements.',
      1 => 'Verify interval invariant with a focused assertion, state query, log, metric, or reproducible operational check for Binary search requirements.',
      2 => 'Verify shrinking with a focused assertion, state query, log, metric, or reproducible operational check for Binary search requirements.',
      3 => 'Verify boundary tests with a focused assertion, state query, log, metric, or reproducible operational check for Binary search requirements.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'sorted monotonic',
      'description' => 'For Binary search requirements, explain sorted monotonic with concrete evidence such as sort, monotonic and connect that evidence to the decision \'When is binary search valid and what common boundary bug can cause an infinite loop?\'.',
      'terms' => 
      array (
        0 => 'sort',
        1 => 'monotonic',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'sort',
        ),
        1 => 
        array (
          0 => 'monotonic',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'interval invariant',
      'description' => 'For Binary search requirements, explain interval invariant with concrete evidence such as invariant, interval and connect that evidence to the decision \'When is binary search valid and what common boundary bug can cause an infinite loop?\'.',
      'terms' => 
      array (
        0 => 'invariant',
        1 => 'interval',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'invariant',
        ),
        1 => 
        array (
          0 => 'interval',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'shrinking',
      'description' => 'For Binary search requirements, explain shrinking with concrete evidence such as shrink, low, high and connect that evidence to the decision \'When is binary search valid and what common boundary bug can cause an infinite loop?\'.',
      'terms' => 
      array (
        0 => 'shrink',
        1 => 'low',
        2 => 'high',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'shrink',
        ),
        1 => 
        array (
          0 => 'low',
        ),
        2 => 
        array (
          0 => 'high',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'boundary tests',
      'description' => 'For Binary search requirements, explain boundary tests with concrete evidence such as test, empty and connect that evidence to the decision \'When is binary search valid and what common boundary bug can cause an infinite loop?\'.',
      'terms' => 
      array (
        0 => 'test',
        1 => 'empty',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'test',
        ),
        1 => 
        array (
          0 => 'empty',
        ),
      ),
      'weight' => 1,
    ),
  ),
  'sourceKeys' => 
  array (
    0 => 'google-sre',
    1 => 'software-engineering-google',
    2 => 'github-actions',
  ),
);
