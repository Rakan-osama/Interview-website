<?php

return array (
  'legacyKey' => '25-7',
  'slug' => 'shortest-path-in-an-unweighted-graph-7',
  'title' => 'Shortest path in an unweighted graph',
  'position' => 7,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Shortest path in an unweighted graph, apply it to the decision \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Use BFS with a FIFO queue, storing distance and marking visited on enqueue. Return when the target is reached, or -1 after exhausting reachable vertices.

The core idea
Time O(V+E), space O(V) for the reachable graph.

Treat Shortest path in an unweighted graph as a contract at the boundary raised by this question: Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Shortest path in an unweighted graph from the scenario input through the decision point to the result for \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Shortest path in an unweighted graph and must resolve this concrete requirement: Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles. Acceptance evidence covers BFS queue, mark enqueue, distance layers, complexity, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Shortest path in an unweighted graph decision answers \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Shortest path in an unweighted graph implementation answers \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\' without proving BFS queue. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected.

Correct the Shortest path in an unweighted graph design for \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Shortest path in an unweighted graph for \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Use BFS with a FIFO queue, storing distance and marking visited on enqueue. Return when the target is reached, or -1 after exhausting reachable vertices.',
    'practical_example' => 'The team is implementing Shortest path in an unweighted graph and must resolve this concrete requirement: Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles. Acceptance evidence covers BFS queue, mark enqueue, distance layers, complexity, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles. Answer requirements: address BFS queue; mark enqueue; distance layers; complexity. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Use BFS with a FIFO queue, storing distance and marking visited on enqueue. Return when the target is reached, or -1 after exhausting reachable vertices. Time O(V+E), space O(V) for the reachable graph. Use BFS with a FIFO queue, storing distance and marking visited on enqueue. Return when the target is reached, or -1 after exhausting reachable vertices. The main failure to prevent is: The Shortest path in an unweighted graph implementation answers \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\' without proving BFS queue. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected. Verify BFS queue with a focused assertion, state query, log, metric, or reproducible operational check for Shortest path in an unweighted graph.',
    'code' => 'function shortestPath(array $graph, string $source, string $target): int {
    // String vertex IDs, unweighted directed graph.
}',
    'reference_solution' => 'Use BFS with a FIFO queue, storing distance and marking visited on enqueue. Return when the target is reached, or -1 after exhausting reachable vertices. Time O(V+E), space O(V) for the reachable graph. Use BFS with a FIFO queue, storing distance and marking visited on enqueue. Return when the target is reached, or -1 after exhausting reachable vertices. The main failure to prevent is: The Shortest path in an unweighted graph implementation answers \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\' without proving BFS queue. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected. Verify BFS queue with a focused assertion, state query, log, metric, or reproducible operational check for Shortest path in an unweighted graph.',
    'common_mistake' => 'The Shortest path in an unweighted graph implementation answers \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\' without proving BFS queue. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Shortest path in an unweighted graph implementation answers \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\' without proving BFS queue. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'shortest',
      1 => 'path',
      2 => 'unweighted',
      3 => 'graph',
      4 => 'bfs',
      5 => 'queue',
      6 => 'enqueue',
      7 => 'visited',
      8 => 'distance',
      9 => 'layer',
      10 => 'o(v+e)',
      11 => 'o(v + e)',
    ),
    'brief' => 'Use BFS with a FIFO queue, storing distance and marking visited on enqueue. Return when the target is reached, or -1 after exhausting reachable vertices.',
    'definition' => 'Use BFS with a FIFO queue, storing distance and marking visited on enqueue. Return when the target is reached, or -1 after exhausting reachable vertices. Time O(V+E), space O(V) for the reachable graph.',
    'overview' => 
    array (
      'summary' => 'Use BFS with a FIFO queue, storing distance and marking visited on enqueue. Return when the target is reached, or -1 after exhausting reachable vertices.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\' can violate the Shortest path in an unweighted graph guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Shortest path in an unweighted graph, apply it to the decision \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Shortest path in an unweighted graph guarantees for \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'BFS queue',
        'explanation' => 'For Shortest path in an unweighted graph, explain BFS queue with concrete evidence such as bfs, queue and connect that evidence to the decision \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'mark enqueue',
        'explanation' => 'For Shortest path in an unweighted graph, explain mark enqueue with concrete evidence such as enqueue, visited and connect that evidence to the decision \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'distance layers',
        'explanation' => 'For Shortest path in an unweighted graph, explain distance layers with concrete evidence such as distance, layer and connect that evidence to the decision \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'complexity',
        'explanation' => 'For Shortest path in an unweighted graph, explain complexity with concrete evidence such as o(v+e), o(v + e) and connect that evidence to the decision \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\', locate the first state or assumption that can violate the Shortest path in an unweighted graph guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Time O(V+E), space O(V) for the reachable graph.',
          1 => 'Treat Shortest path in an unweighted graph as a contract at the boundary raised by this question: Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Shortest path in an unweighted graph from the scenario input through the decision point to the result for \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'BFS queue: For Shortest path in an unweighted graph, explain BFS queue with concrete evidence such as bfs, queue and connect that evidence to the decision \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\'.',
          1 => 'mark enqueue: For Shortest path in an unweighted graph, explain mark enqueue with concrete evidence such as enqueue, visited and connect that evidence to the decision \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\'.',
          2 => 'distance layers: For Shortest path in an unweighted graph, explain distance layers with concrete evidence such as distance, layer and connect that evidence to the decision \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\'.',
          3 => 'complexity: For Shortest path in an unweighted graph, explain complexity with concrete evidence such as o(v+e), o(v + e) and connect that evidence to the decision \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\'.',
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
          0 => 'The team is implementing Shortest path in an unweighted graph and must resolve this concrete requirement: Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles. Acceptance evidence covers BFS queue, mark enqueue, distance layers, complexity, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Shortest path in an unweighted graph decision answers \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\'.',
          1 => 'Decision: apply the Shortest path in an unweighted graph rule at the component that owns the invariant.',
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
          0 => 'The Shortest path in an unweighted graph implementation answers \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\' without proving BFS queue. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Shortest path in an unweighted graph design for \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Shortest path in an unweighted graph for \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify BFS queue with a focused assertion, state query, log, metric, or reproducible operational check for Shortest path in an unweighted graph.',
          1 => 'Verify mark enqueue with a focused assertion, state query, log, metric, or reproducible operational check for Shortest path in an unweighted graph.',
          2 => 'Verify distance layers with a focused assertion, state query, log, metric, or reproducible operational check for Shortest path in an unweighted graph.',
          3 => 'Verify complexity with a focused assertion, state query, log, metric, or reproducible operational check for Shortest path in an unweighted graph.',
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
        'title' => 'BFS queue',
        'description' => 'For Shortest path in an unweighted graph, explain BFS queue with concrete evidence such as bfs, queue and connect that evidence to the decision \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\'.',
      ),
      1 => 
      array (
        'title' => 'mark enqueue',
        'description' => 'For Shortest path in an unweighted graph, explain mark enqueue with concrete evidence such as enqueue, visited and connect that evidence to the decision \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\'.',
      ),
      2 => 
      array (
        'title' => 'distance layers',
        'description' => 'For Shortest path in an unweighted graph, explain distance layers with concrete evidence such as distance, layer and connect that evidence to the decision \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\'.',
      ),
      3 => 
      array (
        'title' => 'complexity',
        'description' => 'For Shortest path in an unweighted graph, explain complexity with concrete evidence such as o(v+e), o(v + e) and connect that evidence to the decision \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Shortest path in an unweighted graph decision',
      'scenario' => 'The team is implementing Shortest path in an unweighted graph and must resolve this concrete requirement: Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles. Acceptance evidence covers BFS queue, mark enqueue, distance layers, complexity, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.',
      'decision' => 'Use BFS with a FIFO queue, storing distance and marking visited on enqueue. Return when the target is reached, or -1 after exhausting reachable vertices.',
      'outcome' => 'An observable result that satisfies the Shortest path in an unweighted graph guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Shortest path in an unweighted graph design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'code',
        'language' => 'php',
        'label' => 'Shortest path in an unweighted graph worked artifact',
        'purpose' => 'Inspect how the Shortest path in an unweighted graph decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Shortest path in an unweighted graph decision must protect.',
        ),
        'content' => 'function shortestPath(array $graph, string $source, string $target): int {
    // String vertex IDs, unweighted directed graph.
}',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Shortest path in an unweighted graph.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Shortest path in an unweighted graph guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Shortest path in an unweighted graph implementation answers \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\' without proving BFS queue. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Shortest path in an unweighted graph result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Shortest path in an unweighted graph and must resolve this concrete requirement: Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles. Acceptance evidence covers BFS queue, mark enqueue, distance layers, complexity, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Shortest path in an unweighted graph implementation answers \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\' without proving BFS queue. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify BFS queue with a focused assertion, state query, log, metric, or reproducible operational check for Shortest path in an unweighted graph.',
        1 => 'Verify mark enqueue with a focused assertion, state query, log, metric, or reproducible operational check for Shortest path in an unweighted graph.',
        2 => 'Verify distance layers with a focused assertion, state query, log, metric, or reproducible operational check for Shortest path in an unweighted graph.',
        3 => 'Verify complexity with a focused assertion, state query, log, metric, or reproducible operational check for Shortest path in an unweighted graph.',
      ),
      'verification' => 
      array (
        0 => 'Verify BFS queue with a focused assertion, state query, log, metric, or reproducible operational check for Shortest path in an unweighted graph.',
        1 => 'Verify mark enqueue with a focused assertion, state query, log, metric, or reproducible operational check for Shortest path in an unweighted graph.',
        2 => 'Verify distance layers with a focused assertion, state query, log, metric, or reproducible operational check for Shortest path in an unweighted graph.',
        3 => 'Verify complexity with a focused assertion, state query, log, metric, or reproducible operational check for Shortest path in an unweighted graph.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Shortest path in an unweighted graph provide when answering \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\'?',
        'answer' => 'Use BFS with a FIFO queue, storing distance and marking visited on enqueue. Return when the target is reached, or -1 after exhausting reachable vertices. Time O(V+E), space O(V) for the reachable graph.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Shortest path in an unweighted graph decisions and evidence must be traced for \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\'?',
        'answer' => 'BFS queue: For Shortest path in an unweighted graph, explain BFS queue with concrete evidence such as bfs, queue and connect that evidence to the decision \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\'. mark enqueue: For Shortest path in an unweighted graph, explain mark enqueue with concrete evidence such as enqueue, visited and connect that evidence to the decision \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\'. distance layers: For Shortest path in an unweighted graph, explain distance layers with concrete evidence such as distance, layer and connect that evidence to the decision \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\'. complexity: For Shortest path in an unweighted graph, explain complexity with concrete evidence such as o(v+e), o(v + e) and connect that evidence to the decision \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Shortest path in an unweighted graph to resolve \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\'?',
        'answer' => 'The team is implementing Shortest path in an unweighted graph and must resolve this concrete requirement: Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles. Acceptance evidence covers BFS queue, mark enqueue, distance layers, complexity, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Shortest path in an unweighted graph while answering \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\', and which evidence confirms recovery?',
        'answer' => 'The Shortest path in an unweighted graph implementation answers \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\' without proving BFS queue. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Shortest path in an unweighted graph',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Shortest path in an unweighted graph guarantee with the simplest alternative that could answer \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Shortest path in an unweighted graph, trade off BFS queue against implementation complexity and the cost of proving its evidence in production for \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\'.',
          1 => 'For Shortest path in an unweighted graph, trade off mark enqueue against implementation complexity and the cost of proving its evidence in production for \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\'.',
          2 => 'For Shortest path in an unweighted graph, trade off distance layers against implementation complexity and the cost of proving its evidence in production for \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\'.',
          3 => 'For Shortest path in an unweighted graph, trade off complexity against implementation complexity and the cost of proving its evidence in production for \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\'.',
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
        'term' => 'BFS queue',
        'definition' => 'For Shortest path in an unweighted graph, explain BFS queue with concrete evidence such as bfs, queue and connect that evidence to the decision \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\'. Evidence vocabulary: bfs, queue.',
      ),
      1 => 
      array (
        'term' => 'mark enqueue',
        'definition' => 'For Shortest path in an unweighted graph, explain mark enqueue with concrete evidence such as enqueue, visited and connect that evidence to the decision \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\'. Evidence vocabulary: enqueue, visited.',
      ),
      2 => 
      array (
        'term' => 'distance layers',
        'definition' => 'For Shortest path in an unweighted graph, explain distance layers with concrete evidence such as distance, layer and connect that evidence to the decision \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\'. Evidence vocabulary: distance, layer.',
      ),
      3 => 
      array (
        'term' => 'complexity',
        'definition' => 'For Shortest path in an unweighted graph, explain complexity with concrete evidence such as o(v+e), o(v + e) and connect that evidence to the decision \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\'. Evidence vocabulary: o(v+e), o(v + e).',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Shortest path in an unweighted graph provide when answering \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\'?',
        'answer' => 'Use BFS with a FIFO queue, storing distance and marking visited on enqueue. Return when the target is reached, or -1 after exhausting reachable vertices. Time O(V+E), space O(V) for the reachable graph.',
      ),
      1 => 
      array (
        'question' => 'Which Shortest path in an unweighted graph decisions and evidence must be traced for \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\'?',
        'answer' => 'BFS queue: For Shortest path in an unweighted graph, explain BFS queue with concrete evidence such as bfs, queue and connect that evidence to the decision \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\'. mark enqueue: For Shortest path in an unweighted graph, explain mark enqueue with concrete evidence such as enqueue, visited and connect that evidence to the decision \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\'. distance layers: For Shortest path in an unweighted graph, explain distance layers with concrete evidence such as distance, layer and connect that evidence to the decision \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\'. complexity: For Shortest path in an unweighted graph, explain complexity with concrete evidence such as o(v+e), o(v + e) and connect that evidence to the decision \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Shortest path in an unweighted graph to resolve \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\'?',
        'answer' => 'The team is implementing Shortest path in an unweighted graph and must resolve this concrete requirement: Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles. Acceptance evidence covers BFS queue, mark enqueue, distance layers, complexity, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Shortest path in an unweighted graph while answering \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\', and which evidence confirms recovery?',
        'answer' => 'The Shortest path in an unweighted graph implementation answers \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\' without proving BFS queue. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Shortest path in an unweighted graph and must resolve this concrete requirement: Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles. Acceptance evidence covers BFS queue, mark enqueue, distance layers, complexity, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Use BFS with a FIFO queue, storing distance and marking visited on enqueue. Return when the target is reached, or -1 after exhausting reachable vertices.',
        'constraints' => 'The Shortest path in an unweighted graph implementation answers \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\' without proving BFS queue. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Shortest path in an unweighted graph implementation answers \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\' without proving BFS queue. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Shortest path in an unweighted graph guarantee no longer holds for the scenario.',
        'prevention' => 'Verify BFS queue with a focused assertion, state query, log, metric, or reproducible operational check for Shortest path in an unweighted graph.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify complexity with a focused assertion, state query, log, metric, or reproducible operational check for Shortest path in an unweighted graph.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Shortest path in an unweighted graph when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Shortest path in an unweighted graph when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify BFS queue with a focused assertion, state query, log, metric, or reproducible operational check for Shortest path in an unweighted graph.',
      1 => 'Verify mark enqueue with a focused assertion, state query, log, metric, or reproducible operational check for Shortest path in an unweighted graph.',
      2 => 'Verify distance layers with a focused assertion, state query, log, metric, or reproducible operational check for Shortest path in an unweighted graph.',
      3 => 'Verify complexity with a focused assertion, state query, log, metric, or reproducible operational check for Shortest path in an unweighted graph.',
    ),
    'codeExamples' => 
    array (
      0 => 
      array (
        'language' => 'php',
        'label' => 'Shortest path in an unweighted graph example',
        'code' => 'function shortestPath(array $graph, string $source, string $target): int {
    // String vertex IDs, unweighted directed graph.
}',
        'walkthrough' => 'Locate the input. Trace the decision. Verify the result.',
        'expectedResult' => 'The example preserves the Shortest path in an unweighted graph guarantee.',
      ),
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'BFS queue',
      'description' => 'For Shortest path in an unweighted graph, explain BFS queue with concrete evidence such as bfs, queue and connect that evidence to the decision \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\'.',
      'terms' => 
      array (
        0 => 'bfs',
        1 => 'queue',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'bfs',
        ),
        1 => 
        array (
          0 => 'queue',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'mark enqueue',
      'description' => 'For Shortest path in an unweighted graph, explain mark enqueue with concrete evidence such as enqueue, visited and connect that evidence to the decision \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\'.',
      'terms' => 
      array (
        0 => 'enqueue',
        1 => 'visited',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'enqueue',
        ),
        1 => 
        array (
          0 => 'visited',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'distance layers',
      'description' => 'For Shortest path in an unweighted graph, explain distance layers with concrete evidence such as distance, layer and connect that evidence to the decision \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\'.',
      'terms' => 
      array (
        0 => 'distance',
        1 => 'layer',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'distance',
        ),
        1 => 
        array (
          0 => 'layer',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'complexity',
      'description' => 'For Shortest path in an unweighted graph, explain complexity with concrete evidence such as o(v+e), o(v + e) and connect that evidence to the decision \'Return the minimum edge count from source to target in a directed unweighted adjacency list, or -1. {A:[B,C], B:[D], C:[D], D:[]}, A,D → 2 Same graph, D,A → -1 Same source and target → 0 Handle cycles.\'.',
      'terms' => 
      array (
        0 => 'o(v+e)',
        1 => 'o(v + e)',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'o(v+e)',
        ),
        1 => 
        array (
          0 => 'o(v + e)',
        ),
      ),
      'weight' => 1,
    ),
  ),
  'sourceKeys' => 
  array (
    0 => 'laravel-docs',
    1 => 'google-sre',
    2 => 'docker-build',
  ),
);
