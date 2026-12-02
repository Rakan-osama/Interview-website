<?php

return array (
  'legacyKey' => '25-10',
  'slug' => 'fixed-window-request-limiter-10',
  'title' => 'Fixed-window request limiter',
  'position' => 10,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Fixed-window request limiter, apply it to the decision \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Count attempts per fixed window and allow the first L. Sorted timestamps let us keep only the current window for O(n) time, O(1) auxiliary state excluding output.

The core idea
Fixed windows permit boundary bursts.

Treat Fixed-window request limiter as a contract at the boundary raised by this question: Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Fixed-window request limiter from the scenario input through the decision point to the result for \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Fixed-window request limiter and must resolve this concrete requirement: Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative. Acceptance evidence covers window division, count attempts, complexity, distributed atomic, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Fixed-window request limiter decision answers \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Fixed-window request limiter implementation answers \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\' without proving window division. The result can appear correct while distributed atomic remains unverified, leaving the exact failure named by the question undetected.

Correct the Fixed-window request limiter design for \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Fixed-window request limiter for \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Count attempts per fixed window and allow the first L. Sorted timestamps let us keep only the current window for O(n) time, O(1) auxiliary state excluding output.',
    'practical_example' => 'The team is implementing Fixed-window request limiter and must resolve this concrete requirement: Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative. Acceptance evidence covers window division, count attempts, complexity, distributed atomic, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative. Answer requirements: address window division; count attempts; complexity; distributed atomic. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Count attempts per fixed window and allow the first L. Sorted timestamps let us keep only the current window for O(n) time, O(1) auxiliary state excluding output. Fixed windows permit boundary bursts. Count attempts per fixed window and allow the first L. Sorted timestamps let us keep only the current window for O(n) time, O(1) auxiliary state excluding output. The main failure to prevent is: The Fixed-window request limiter implementation answers \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\' without proving window division. The result can appear correct while distributed atomic remains unverified, leaving the exact failure named by the question undetected. Verify window division with a focused assertion, state query, log, metric, or reproducible operational check for Fixed-window request limiter.',
    'code' => 'function allowRequests(array $timestamps, int $windowSeconds, int $limit): array {
    // Sorted nonnegative integers, W and L positive.
}',
    'reference_solution' => 'Count attempts per fixed window and allow the first L. Sorted timestamps let us keep only the current window for O(n) time, O(1) auxiliary state excluding output. Fixed windows permit boundary bursts. Count attempts per fixed window and allow the first L. Sorted timestamps let us keep only the current window for O(n) time, O(1) auxiliary state excluding output. The main failure to prevent is: The Fixed-window request limiter implementation answers \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\' without proving window division. The result can appear correct while distributed atomic remains unverified, leaving the exact failure named by the question undetected. Verify window division with a focused assertion, state query, log, metric, or reproducible operational check for Fixed-window request limiter.',
    'common_mistake' => 'The Fixed-window request limiter implementation answers \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\' without proving window division. The result can appear correct while distributed atomic remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Fixed-window request limiter implementation answers \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\' without proving window division. The result can appear correct while distributed atomic remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'fixed',
      1 => 'window',
      2 => 'request',
      3 => 'limiter',
      4 => 'intdiv',
      5 => 'count',
      6 => 'attempt',
      7 => 'o(n)',
      8 => 'o(1)',
      9 => 'atomic',
      10 => 'redis',
    ),
    'brief' => 'Count attempts per fixed window and allow the first L. Sorted timestamps let us keep only the current window for O(n) time, O(1) auxiliary state excluding output.',
    'definition' => 'Count attempts per fixed window and allow the first L. Sorted timestamps let us keep only the current window for O(n) time, O(1) auxiliary state excluding output. Fixed windows permit boundary bursts.',
    'overview' => 
    array (
      'summary' => 'Count attempts per fixed window and allow the first L. Sorted timestamps let us keep only the current window for O(n) time, O(1) auxiliary state excluding output.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\' can violate the Fixed-window request limiter guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Fixed-window request limiter, apply it to the decision \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Fixed-window request limiter guarantees for \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'window division',
        'explanation' => 'For Fixed-window request limiter, explain window division with concrete evidence such as intdiv, window and connect that evidence to the decision \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'count attempts',
        'explanation' => 'For Fixed-window request limiter, explain count attempts with concrete evidence such as count, attempt and connect that evidence to the decision \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'complexity',
        'explanation' => 'For Fixed-window request limiter, explain complexity with concrete evidence such as o(n), o(1) and connect that evidence to the decision \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'distributed atomic',
        'explanation' => 'For Fixed-window request limiter, explain distributed atomic with concrete evidence such as atomic, redis and connect that evidence to the decision \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\', locate the first state or assumption that can violate the Fixed-window request limiter guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Fixed windows permit boundary bursts.',
          1 => 'Treat Fixed-window request limiter as a contract at the boundary raised by this question: Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Fixed-window request limiter from the scenario input through the decision point to the result for \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'window division: For Fixed-window request limiter, explain window division with concrete evidence such as intdiv, window and connect that evidence to the decision \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\'.',
          1 => 'count attempts: For Fixed-window request limiter, explain count attempts with concrete evidence such as count, attempt and connect that evidence to the decision \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\'.',
          2 => 'complexity: For Fixed-window request limiter, explain complexity with concrete evidence such as o(n), o(1) and connect that evidence to the decision \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\'.',
          3 => 'distributed atomic: For Fixed-window request limiter, explain distributed atomic with concrete evidence such as atomic, redis and connect that evidence to the decision \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\'.',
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
          0 => 'The team is implementing Fixed-window request limiter and must resolve this concrete requirement: Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative. Acceptance evidence covers window division, count attempts, complexity, distributed atomic, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Fixed-window request limiter decision answers \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\'.',
          1 => 'Decision: apply the Fixed-window request limiter rule at the component that owns the invariant.',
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
          0 => 'The Fixed-window request limiter implementation answers \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\' without proving window division. The result can appear correct while distributed atomic remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Fixed-window request limiter design for \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Fixed-window request limiter for \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify window division with a focused assertion, state query, log, metric, or reproducible operational check for Fixed-window request limiter.',
          1 => 'Verify count attempts with a focused assertion, state query, log, metric, or reproducible operational check for Fixed-window request limiter.',
          2 => 'Verify complexity with a focused assertion, state query, log, metric, or reproducible operational check for Fixed-window request limiter.',
          3 => 'Verify distributed atomic with a focused assertion, state query, log, metric, or reproducible operational check for Fixed-window request limiter.',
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
        'title' => 'window division',
        'description' => 'For Fixed-window request limiter, explain window division with concrete evidence such as intdiv, window and connect that evidence to the decision \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\'.',
      ),
      1 => 
      array (
        'title' => 'count attempts',
        'description' => 'For Fixed-window request limiter, explain count attempts with concrete evidence such as count, attempt and connect that evidence to the decision \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\'.',
      ),
      2 => 
      array (
        'title' => 'complexity',
        'description' => 'For Fixed-window request limiter, explain complexity with concrete evidence such as o(n), o(1) and connect that evidence to the decision \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\'.',
      ),
      3 => 
      array (
        'title' => 'distributed atomic',
        'description' => 'For Fixed-window request limiter, explain distributed atomic with concrete evidence such as atomic, redis and connect that evidence to the decision \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Fixed-window request limiter decision',
      'scenario' => 'The team is implementing Fixed-window request limiter and must resolve this concrete requirement: Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative. Acceptance evidence covers window division, count attempts, complexity, distributed atomic, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.',
      'decision' => 'Count attempts per fixed window and allow the first L. Sorted timestamps let us keep only the current window for O(n) time, O(1) auxiliary state excluding output.',
      'outcome' => 'An observable result that satisfies the Fixed-window request limiter guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Fixed-window request limiter design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'code',
        'language' => 'php',
        'label' => 'Fixed-window request limiter worked artifact',
        'purpose' => 'Inspect how the Fixed-window request limiter decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Fixed-window request limiter decision must protect.',
        ),
        'content' => 'function allowRequests(array $timestamps, int $windowSeconds, int $limit): array {
    // Sorted nonnegative integers, W and L positive.
}',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Fixed-window request limiter.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Fixed-window request limiter guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Fixed-window request limiter implementation answers \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\' without proving window division. The result can appear correct while distributed atomic remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Fixed-window request limiter result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Fixed-window request limiter and must resolve this concrete requirement: Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative. Acceptance evidence covers window division, count attempts, complexity, distributed atomic, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Fixed-window request limiter implementation answers \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\' without proving window division. The result can appear correct while distributed atomic remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify window division with a focused assertion, state query, log, metric, or reproducible operational check for Fixed-window request limiter.',
        1 => 'Verify count attempts with a focused assertion, state query, log, metric, or reproducible operational check for Fixed-window request limiter.',
        2 => 'Verify complexity with a focused assertion, state query, log, metric, or reproducible operational check for Fixed-window request limiter.',
        3 => 'Verify distributed atomic with a focused assertion, state query, log, metric, or reproducible operational check for Fixed-window request limiter.',
      ),
      'verification' => 
      array (
        0 => 'Verify window division with a focused assertion, state query, log, metric, or reproducible operational check for Fixed-window request limiter.',
        1 => 'Verify count attempts with a focused assertion, state query, log, metric, or reproducible operational check for Fixed-window request limiter.',
        2 => 'Verify complexity with a focused assertion, state query, log, metric, or reproducible operational check for Fixed-window request limiter.',
        3 => 'Verify distributed atomic with a focused assertion, state query, log, metric, or reproducible operational check for Fixed-window request limiter.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Fixed-window request limiter provide when answering \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\'?',
        'answer' => 'Count attempts per fixed window and allow the first L. Sorted timestamps let us keep only the current window for O(n) time, O(1) auxiliary state excluding output. Fixed windows permit boundary bursts.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Fixed-window request limiter decisions and evidence must be traced for \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\'?',
        'answer' => 'window division: For Fixed-window request limiter, explain window division with concrete evidence such as intdiv, window and connect that evidence to the decision \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\'. count attempts: For Fixed-window request limiter, explain count attempts with concrete evidence such as count, attempt and connect that evidence to the decision \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\'. complexity: For Fixed-window request limiter, explain complexity with concrete evidence such as o(n), o(1) and connect that evidence to the decision \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\'. distributed atomic: For Fixed-window request limiter, explain distributed atomic with concrete evidence such as atomic, redis and connect that evidence to the decision \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Fixed-window request limiter to resolve \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\'?',
        'answer' => 'The team is implementing Fixed-window request limiter and must resolve this concrete requirement: Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative. Acceptance evidence covers window division, count attempts, complexity, distributed atomic, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Fixed-window request limiter while answering \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\', and which evidence confirms recovery?',
        'answer' => 'The Fixed-window request limiter implementation answers \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\' without proving window division. The result can appear correct while distributed atomic remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Fixed-window request limiter',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Fixed-window request limiter guarantee with the simplest alternative that could answer \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Fixed-window request limiter, trade off window division against implementation complexity and the cost of proving its evidence in production for \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\'.',
          1 => 'For Fixed-window request limiter, trade off count attempts against implementation complexity and the cost of proving its evidence in production for \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\'.',
          2 => 'For Fixed-window request limiter, trade off complexity against implementation complexity and the cost of proving its evidence in production for \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\'.',
          3 => 'For Fixed-window request limiter, trade off distributed atomic against implementation complexity and the cost of proving its evidence in production for \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\'.',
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
        'term' => 'window division',
        'definition' => 'For Fixed-window request limiter, explain window division with concrete evidence such as intdiv, window and connect that evidence to the decision \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\'. Evidence vocabulary: intdiv, window.',
      ),
      1 => 
      array (
        'term' => 'count attempts',
        'definition' => 'For Fixed-window request limiter, explain count attempts with concrete evidence such as count, attempt and connect that evidence to the decision \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\'. Evidence vocabulary: count, attempt.',
      ),
      2 => 
      array (
        'term' => 'complexity',
        'definition' => 'For Fixed-window request limiter, explain complexity with concrete evidence such as o(n), o(1) and connect that evidence to the decision \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\'. Evidence vocabulary: o(n), o(1).',
      ),
      3 => 
      array (
        'term' => 'distributed atomic',
        'definition' => 'For Fixed-window request limiter, explain distributed atomic with concrete evidence such as atomic, redis and connect that evidence to the decision \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\'. Evidence vocabulary: atomic, redis.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Fixed-window request limiter provide when answering \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\'?',
        'answer' => 'Count attempts per fixed window and allow the first L. Sorted timestamps let us keep only the current window for O(n) time, O(1) auxiliary state excluding output. Fixed windows permit boundary bursts.',
      ),
      1 => 
      array (
        'question' => 'Which Fixed-window request limiter decisions and evidence must be traced for \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\'?',
        'answer' => 'window division: For Fixed-window request limiter, explain window division with concrete evidence such as intdiv, window and connect that evidence to the decision \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\'. count attempts: For Fixed-window request limiter, explain count attempts with concrete evidence such as count, attempt and connect that evidence to the decision \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\'. complexity: For Fixed-window request limiter, explain complexity with concrete evidence such as o(n), o(1) and connect that evidence to the decision \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\'. distributed atomic: For Fixed-window request limiter, explain distributed atomic with concrete evidence such as atomic, redis and connect that evidence to the decision \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Fixed-window request limiter to resolve \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\'?',
        'answer' => 'The team is implementing Fixed-window request limiter and must resolve this concrete requirement: Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative. Acceptance evidence covers window division, count attempts, complexity, distributed atomic, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Fixed-window request limiter while answering \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\', and which evidence confirms recovery?',
        'answer' => 'The Fixed-window request limiter implementation answers \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\' without proving window division. The result can appear correct while distributed atomic remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Fixed-window request limiter and must resolve this concrete requirement: Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative. Acceptance evidence covers window division, count attempts, complexity, distributed atomic, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Count attempts per fixed window and allow the first L. Sorted timestamps let us keep only the current window for O(n) time, O(1) auxiliary state excluding output.',
        'constraints' => 'The Fixed-window request limiter implementation answers \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\' without proving window division. The result can appear correct while distributed atomic remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Fixed-window request limiter implementation answers \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\' without proving window division. The result can appear correct while distributed atomic remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Fixed-window request limiter guarantee no longer holds for the scenario.',
        'prevention' => 'Verify window division with a focused assertion, state query, log, metric, or reproducible operational check for Fixed-window request limiter.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify distributed atomic with a focused assertion, state query, log, metric, or reproducible operational check for Fixed-window request limiter.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Fixed-window request limiter when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Fixed-window request limiter when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify window division with a focused assertion, state query, log, metric, or reproducible operational check for Fixed-window request limiter.',
      1 => 'Verify count attempts with a focused assertion, state query, log, metric, or reproducible operational check for Fixed-window request limiter.',
      2 => 'Verify complexity with a focused assertion, state query, log, metric, or reproducible operational check for Fixed-window request limiter.',
      3 => 'Verify distributed atomic with a focused assertion, state query, log, metric, or reproducible operational check for Fixed-window request limiter.',
    ),
    'codeExamples' => 
    array (
      0 => 
      array (
        'language' => 'php',
        'label' => 'Fixed-window request limiter example',
        'code' => 'function allowRequests(array $timestamps, int $windowSeconds, int $limit): array {
    // Sorted nonnegative integers, W and L positive.
}',
        'walkthrough' => 'Locate the input. Trace the decision. Verify the result.',
        'expectedResult' => 'The example preserves the Fixed-window request limiter guarantee.',
      ),
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'window division',
      'description' => 'For Fixed-window request limiter, explain window division with concrete evidence such as intdiv, window and connect that evidence to the decision \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\'.',
      'terms' => 
      array (
        0 => 'intdiv',
        1 => 'window',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'intdiv',
        ),
        1 => 
        array (
          0 => 'window',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'count attempts',
      'description' => 'For Fixed-window request limiter, explain count attempts with concrete evidence such as count, attempt and connect that evidence to the decision \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\'.',
      'terms' => 
      array (
        0 => 'count',
        1 => 'attempt',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'count',
        ),
        1 => 
        array (
          0 => 'attempt',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'complexity',
      'description' => 'For Fixed-window request limiter, explain complexity with concrete evidence such as o(n), o(1) and connect that evidence to the decision \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\'.',
      'terms' => 
      array (
        0 => 'o(n)',
        1 => 'o(1)',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'o(n)',
        ),
        1 => 
        array (
          0 => 'o(1)',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'distributed atomic',
      'description' => 'For Fixed-window request limiter, explain distributed atomic with concrete evidence such as atomic, redis and connect that evidence to the decision \'Implement an IN-MEMORY single-process fixed-window limiter for sorted integer timestamps in seconds. Window length W>0, limit L>0. Each arrival consumes one attempt, including denied ones. Return an allow/deny list. [0,0,1,10], W=10,L=2 → [true,true,false,true] [9,10], W=10,L=1 → [true,true] Explain boundary bursts and a distributed alternative.\'.',
      'terms' => 
      array (
        0 => 'atomic',
        1 => 'redis',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'atomic',
        ),
        1 => 
        array (
          0 => 'redis',
        ),
      ),
      'weight' => 1,
    ),
  ),
  'sourceKeys' => 
  array (
    0 => 'http-semantics',
    1 => 'google-sre',
    2 => 'github-actions',
  ),
);
