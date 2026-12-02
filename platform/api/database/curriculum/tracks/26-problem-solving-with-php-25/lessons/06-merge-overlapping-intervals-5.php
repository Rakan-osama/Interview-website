<?php

return array (
  'legacyKey' => '25-5',
  'slug' => 'merge-overlapping-intervals-5',
  'title' => 'Merge overlapping intervals',
  'position' => 5,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Merge overlapping intervals, apply it to the decision \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Sort by start then end and scan once, extending the last merged end when intervals overlap. Time O(n log n), output space O(n), with sort implementation overhead separate.

The core idea
This function works on a local array value.

Treat Merge overlapping intervals as a contract at the boundary raised by this question: Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Merge overlapping intervals from the scenario input through the decision point to the result for \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Merge overlapping intervals and must resolve this concrete requirement: Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated. Acceptance evidence covers sort start, merge max, boundary semantics, complexity, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Merge overlapping intervals decision answers \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Merge overlapping intervals implementation answers \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\' without proving sort start. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected.

Correct the Merge overlapping intervals design for \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Merge overlapping intervals for \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Sort by start then end and scan once, extending the last merged end when intervals overlap. Time O(n log n), output space O(n), with sort implementation overhead separate.',
    'practical_example' => 'The team is implementing Merge overlapping intervals and must resolve this concrete requirement: Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated. Acceptance evidence covers sort start, merge max, boundary semantics, complexity, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated. Answer requirements: address sort start; merge max; boundary semantics; complexity. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Sort by start then end and scan once, extending the last merged end when intervals overlap. Time O(n log n), output space O(n), with sort implementation overhead separate. This function works on a local array value. Sort by start then end and scan once, extending the last merged end when intervals overlap. Time O(n log n), output space O(n), with sort implementation overhead separate. The main failure to prevent is: The Merge overlapping intervals implementation answers \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\' without proving sort start. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected. Verify sort start with a focused assertion, state query, log, metric, or reproducible operational check for Merge overlapping intervals.',
    'code' => 'function mergeIntervals(array $intervals): array {
    // Valid closed intervals only.
}',
    'reference_solution' => 'Sort by start then end and scan once, extending the last merged end when intervals overlap. Time O(n log n), output space O(n), with sort implementation overhead separate. This function works on a local array value. Sort by start then end and scan once, extending the last merged end when intervals overlap. Time O(n log n), output space O(n), with sort implementation overhead separate. The main failure to prevent is: The Merge overlapping intervals implementation answers \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\' without proving sort start. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected. Verify sort start with a focused assertion, state query, log, metric, or reproducible operational check for Merge overlapping intervals.',
    'common_mistake' => 'The Merge overlapping intervals implementation answers \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\' without proving sort start. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Merge overlapping intervals implementation answers \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\' without proving sort start. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected.',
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
      1 => 'overlapping',
      2 => 'intervals',
      3 => 'sort',
      4 => 'max',
      5 => 'end',
      6 => 'closed',
      7 => 'touch',
      8 => 'log',
    ),
    'brief' => 'Sort by start then end and scan once, extending the last merged end when intervals overlap. Time O(n log n), output space O(n), with sort implementation overhead separate.',
    'definition' => 'Sort by start then end and scan once, extending the last merged end when intervals overlap. Time O(n log n), output space O(n), with sort implementation overhead separate. This function works on a local array value.',
    'overview' => 
    array (
      'summary' => 'Sort by start then end and scan once, extending the last merged end when intervals overlap. Time O(n log n), output space O(n), with sort implementation overhead separate.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\' can violate the Merge overlapping intervals guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Merge overlapping intervals, apply it to the decision \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Merge overlapping intervals guarantees for \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'sort start',
        'explanation' => 'For Merge overlapping intervals, explain sort start with concrete evidence such as sort and connect that evidence to the decision \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'merge max',
        'explanation' => 'For Merge overlapping intervals, explain merge max with concrete evidence such as max, end and connect that evidence to the decision \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'boundary semantics',
        'explanation' => 'For Merge overlapping intervals, explain boundary semantics with concrete evidence such as closed, touch and connect that evidence to the decision \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'complexity',
        'explanation' => 'For Merge overlapping intervals, explain complexity with concrete evidence such as log and connect that evidence to the decision \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\', locate the first state or assumption that can violate the Merge overlapping intervals guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'This function works on a local array value.',
          1 => 'Treat Merge overlapping intervals as a contract at the boundary raised by this question: Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Merge overlapping intervals from the scenario input through the decision point to the result for \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'sort start: For Merge overlapping intervals, explain sort start with concrete evidence such as sort and connect that evidence to the decision \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\'.',
          1 => 'merge max: For Merge overlapping intervals, explain merge max with concrete evidence such as max, end and connect that evidence to the decision \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\'.',
          2 => 'boundary semantics: For Merge overlapping intervals, explain boundary semantics with concrete evidence such as closed, touch and connect that evidence to the decision \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\'.',
          3 => 'complexity: For Merge overlapping intervals, explain complexity with concrete evidence such as log and connect that evidence to the decision \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\'.',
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
          0 => 'The team is implementing Merge overlapping intervals and must resolve this concrete requirement: Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated. Acceptance evidence covers sort start, merge max, boundary semantics, complexity, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Merge overlapping intervals decision answers \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\'.',
          1 => 'Decision: apply the Merge overlapping intervals rule at the component that owns the invariant.',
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
          0 => 'The Merge overlapping intervals implementation answers \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\' without proving sort start. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Merge overlapping intervals design for \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Merge overlapping intervals for \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify sort start with a focused assertion, state query, log, metric, or reproducible operational check for Merge overlapping intervals.',
          1 => 'Verify merge max with a focused assertion, state query, log, metric, or reproducible operational check for Merge overlapping intervals.',
          2 => 'Verify boundary semantics with a focused assertion, state query, log, metric, or reproducible operational check for Merge overlapping intervals.',
          3 => 'Verify complexity with a focused assertion, state query, log, metric, or reproducible operational check for Merge overlapping intervals.',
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
        'title' => 'sort start',
        'description' => 'For Merge overlapping intervals, explain sort start with concrete evidence such as sort and connect that evidence to the decision \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\'.',
      ),
      1 => 
      array (
        'title' => 'merge max',
        'description' => 'For Merge overlapping intervals, explain merge max with concrete evidence such as max, end and connect that evidence to the decision \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\'.',
      ),
      2 => 
      array (
        'title' => 'boundary semantics',
        'description' => 'For Merge overlapping intervals, explain boundary semantics with concrete evidence such as closed, touch and connect that evidence to the decision \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\'.',
      ),
      3 => 
      array (
        'title' => 'complexity',
        'description' => 'For Merge overlapping intervals, explain complexity with concrete evidence such as log and connect that evidence to the decision \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Merge overlapping intervals decision',
      'scenario' => 'The team is implementing Merge overlapping intervals and must resolve this concrete requirement: Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated. Acceptance evidence covers sort start, merge max, boundary semantics, complexity, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.',
      'decision' => 'Sort by start then end and scan once, extending the last merged end when intervals overlap. Time O(n log n), output space O(n), with sort implementation overhead separate.',
      'outcome' => 'An observable result that satisfies the Merge overlapping intervals guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Merge overlapping intervals design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'code',
        'language' => 'php',
        'label' => 'Merge overlapping intervals worked artifact',
        'purpose' => 'Inspect how the Merge overlapping intervals decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Merge overlapping intervals decision must protect.',
        ),
        'content' => 'function mergeIntervals(array $intervals): array {
    // Valid closed intervals only.
}',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Merge overlapping intervals.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Merge overlapping intervals guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Merge overlapping intervals implementation answers \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\' without proving sort start. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Merge overlapping intervals result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Merge overlapping intervals and must resolve this concrete requirement: Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated. Acceptance evidence covers sort start, merge max, boundary semantics, complexity, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Merge overlapping intervals implementation answers \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\' without proving sort start. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify sort start with a focused assertion, state query, log, metric, or reproducible operational check for Merge overlapping intervals.',
        1 => 'Verify merge max with a focused assertion, state query, log, metric, or reproducible operational check for Merge overlapping intervals.',
        2 => 'Verify boundary semantics with a focused assertion, state query, log, metric, or reproducible operational check for Merge overlapping intervals.',
        3 => 'Verify complexity with a focused assertion, state query, log, metric, or reproducible operational check for Merge overlapping intervals.',
      ),
      'verification' => 
      array (
        0 => 'Verify sort start with a focused assertion, state query, log, metric, or reproducible operational check for Merge overlapping intervals.',
        1 => 'Verify merge max with a focused assertion, state query, log, metric, or reproducible operational check for Merge overlapping intervals.',
        2 => 'Verify boundary semantics with a focused assertion, state query, log, metric, or reproducible operational check for Merge overlapping intervals.',
        3 => 'Verify complexity with a focused assertion, state query, log, metric, or reproducible operational check for Merge overlapping intervals.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Merge overlapping intervals provide when answering \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\'?',
        'answer' => 'Sort by start then end and scan once, extending the last merged end when intervals overlap. Time O(n log n), output space O(n), with sort implementation overhead separate. This function works on a local array value.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Merge overlapping intervals decisions and evidence must be traced for \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\'?',
        'answer' => 'sort start: For Merge overlapping intervals, explain sort start with concrete evidence such as sort and connect that evidence to the decision \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\'. merge max: For Merge overlapping intervals, explain merge max with concrete evidence such as max, end and connect that evidence to the decision \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\'. boundary semantics: For Merge overlapping intervals, explain boundary semantics with concrete evidence such as closed, touch and connect that evidence to the decision \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\'. complexity: For Merge overlapping intervals, explain complexity with concrete evidence such as log and connect that evidence to the decision \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Merge overlapping intervals to resolve \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\'?',
        'answer' => 'The team is implementing Merge overlapping intervals and must resolve this concrete requirement: Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated. Acceptance evidence covers sort start, merge max, boundary semantics, complexity, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Merge overlapping intervals while answering \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\', and which evidence confirms recovery?',
        'answer' => 'The Merge overlapping intervals implementation answers \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\' without proving sort start. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Merge overlapping intervals',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Merge overlapping intervals guarantee with the simplest alternative that could answer \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Merge overlapping intervals, trade off sort start against implementation complexity and the cost of proving its evidence in production for \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\'.',
          1 => 'For Merge overlapping intervals, trade off merge max against implementation complexity and the cost of proving its evidence in production for \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\'.',
          2 => 'For Merge overlapping intervals, trade off boundary semantics against implementation complexity and the cost of proving its evidence in production for \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\'.',
          3 => 'For Merge overlapping intervals, trade off complexity against implementation complexity and the cost of proving its evidence in production for \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\'.',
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
        'term' => 'sort start',
        'definition' => 'For Merge overlapping intervals, explain sort start with concrete evidence such as sort and connect that evidence to the decision \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\'. Evidence vocabulary: sort.',
      ),
      1 => 
      array (
        'term' => 'merge max',
        'definition' => 'For Merge overlapping intervals, explain merge max with concrete evidence such as max, end and connect that evidence to the decision \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\'. Evidence vocabulary: max, end.',
      ),
      2 => 
      array (
        'term' => 'boundary semantics',
        'definition' => 'For Merge overlapping intervals, explain boundary semantics with concrete evidence such as closed, touch and connect that evidence to the decision \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\'. Evidence vocabulary: closed, touch.',
      ),
      3 => 
      array (
        'term' => 'complexity',
        'definition' => 'For Merge overlapping intervals, explain complexity with concrete evidence such as log and connect that evidence to the decision \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\'. Evidence vocabulary: log.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Merge overlapping intervals provide when answering \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\'?',
        'answer' => 'Sort by start then end and scan once, extending the last merged end when intervals overlap. Time O(n log n), output space O(n), with sort implementation overhead separate. This function works on a local array value.',
      ),
      1 => 
      array (
        'question' => 'Which Merge overlapping intervals decisions and evidence must be traced for \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\'?',
        'answer' => 'sort start: For Merge overlapping intervals, explain sort start with concrete evidence such as sort and connect that evidence to the decision \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\'. merge max: For Merge overlapping intervals, explain merge max with concrete evidence such as max, end and connect that evidence to the decision \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\'. boundary semantics: For Merge overlapping intervals, explain boundary semantics with concrete evidence such as closed, touch and connect that evidence to the decision \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\'. complexity: For Merge overlapping intervals, explain complexity with concrete evidence such as log and connect that evidence to the decision \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Merge overlapping intervals to resolve \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\'?',
        'answer' => 'The team is implementing Merge overlapping intervals and must resolve this concrete requirement: Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated. Acceptance evidence covers sort start, merge max, boundary semantics, complexity, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Merge overlapping intervals while answering \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\', and which evidence confirms recovery?',
        'answer' => 'The Merge overlapping intervals implementation answers \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\' without proving sort start. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Merge overlapping intervals and must resolve this concrete requirement: Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated. Acceptance evidence covers sort start, merge max, boundary semantics, complexity, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Sort by start then end and scan once, extending the last merged end when intervals overlap. Time O(n log n), output space O(n), with sort implementation overhead separate.',
        'constraints' => 'The Merge overlapping intervals implementation answers \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\' without proving sort start. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Merge overlapping intervals implementation answers \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\' without proving sort start. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Merge overlapping intervals guarantee no longer holds for the scenario.',
        'prevention' => 'Verify sort start with a focused assertion, state query, log, metric, or reproducible operational check for Merge overlapping intervals.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify complexity with a focused assertion, state query, log, metric, or reproducible operational check for Merge overlapping intervals.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Merge overlapping intervals when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Merge overlapping intervals when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify sort start with a focused assertion, state query, log, metric, or reproducible operational check for Merge overlapping intervals.',
      1 => 'Verify merge max with a focused assertion, state query, log, metric, or reproducible operational check for Merge overlapping intervals.',
      2 => 'Verify boundary semantics with a focused assertion, state query, log, metric, or reproducible operational check for Merge overlapping intervals.',
      3 => 'Verify complexity with a focused assertion, state query, log, metric, or reproducible operational check for Merge overlapping intervals.',
    ),
    'codeExamples' => 
    array (
      0 => 
      array (
        'language' => 'php',
        'label' => 'Merge overlapping intervals example',
        'code' => 'function mergeIntervals(array $intervals): array {
    // Valid closed intervals only.
}',
        'walkthrough' => 'Locate the input. Trace the decision. Verify the result.',
        'expectedResult' => 'The example preserves the Merge overlapping intervals guarantee.',
      ),
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'sort start',
      'description' => 'For Merge overlapping intervals, explain sort start with concrete evidence such as sort and connect that evidence to the decision \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\'.',
      'terms' => 
      array (
        0 => 'sort',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'sort',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'merge max',
      'description' => 'For Merge overlapping intervals, explain merge max with concrete evidence such as max, end and connect that evidence to the decision \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\'.',
      'terms' => 
      array (
        0 => 'max',
        1 => 'end',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'max',
        ),
        1 => 
        array (
          0 => 'end',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'boundary semantics',
      'description' => 'For Merge overlapping intervals, explain boundary semantics with concrete evidence such as closed, touch and connect that evidence to the decision \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\'.',
      'terms' => 
      array (
        0 => 'closed',
        1 => 'touch',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'closed',
        ),
        1 => 
        array (
          0 => 'touch',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'complexity',
      'description' => 'For Merge overlapping intervals, explain complexity with concrete evidence such as log and connect that evidence to the decision \'Merge valid closed integer intervals; touching endpoints count as overlap. [[1,3],[2,6],[8,10],[10,12]] → [[1,6],[8,12]] [] → [] [[1,4],[2,3]] → [[1,4]] Explain sort cost and whether input is mutated.\'.',
      'terms' => 
      array (
        0 => 'log',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'log',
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
