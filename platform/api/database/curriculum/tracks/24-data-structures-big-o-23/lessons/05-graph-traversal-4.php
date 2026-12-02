<?php

return array (
  'legacyKey' => '23-4',
  'slug' => 'graph-traversal-4',
  'title' => 'Graph traversal',
  'position' => 4,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Graph traversal, apply it to the decision \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Represent vertices and edges with adjacency lists and track visited nodes for reachability, giving O(V+E) time. BFS finds shortest paths in unweighted graphs; DFS suits depth exploration.

The core idea
Detect directed cycles with active/finished states or topological processing, and test disconnected components and self-loops.

Treat Graph traversal as a contract at the boundary raised by this question: A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Graph traversal from the scenario input through the decision point to the result for \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Graph traversal and must resolve this concrete requirement: A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal. Acceptance evidence covers adjacency visited, BFS shortest, cycle state, complexity, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Graph traversal decision answers \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Graph traversal implementation answers \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\' without proving adjacency visited. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected.

Correct the Graph traversal design for \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Graph traversal for \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Represent vertices and edges with adjacency lists and track visited nodes for reachability, giving O(V+E) time. BFS finds shortest paths in unweighted graphs; DFS suits depth exploration.',
    'practical_example' => 'The team is implementing Graph traversal and must resolve this concrete requirement: A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal. Acceptance evidence covers adjacency visited, BFS shortest, cycle state, complexity, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal. Answer requirements: address adjacency visited; BFS shortest; cycle state; complexity. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Represent vertices and edges with adjacency lists and track visited nodes for reachability, giving O(V+E) time. BFS finds shortest paths in unweighted graphs; DFS suits depth exploration. Detect directed cycles with active/finished states or topological processing, and test disconnected components and self-loops. Represent vertices and edges with adjacency lists and track visited nodes for reachability, giving O(V+E) time. BFS finds shortest paths in unweighted graphs; DFS suits depth exploration. The main failure to prevent is: The Graph traversal implementation answers \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\' without proving adjacency visited. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected. Verify adjacency visited with a focused assertion, state query, log, metric, or reproducible operational check for Graph traversal.',
    'code' => NULL,
    'reference_solution' => 'Represent vertices and edges with adjacency lists and track visited nodes for reachability, giving O(V+E) time. BFS finds shortest paths in unweighted graphs; DFS suits depth exploration. Detect directed cycles with active/finished states or topological processing, and test disconnected components and self-loops. Represent vertices and edges with adjacency lists and track visited nodes for reachability, giving O(V+E) time. BFS finds shortest paths in unweighted graphs; DFS suits depth exploration. The main failure to prevent is: The Graph traversal implementation answers \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\' without proving adjacency visited. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected. Verify adjacency visited with a focused assertion, state query, log, metric, or reproducible operational check for Graph traversal.',
    'common_mistake' => 'The Graph traversal implementation answers \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\' without proving adjacency visited. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Graph traversal implementation answers \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\' without proving adjacency visited. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'graph',
      1 => 'traversal',
      2 => 'adjacen',
      3 => 'visited',
      4 => 'bfs',
      5 => 'unweighted',
      6 => 'active',
      7 => 'indegree',
      8 => 'o(v+e)',
      9 => 'o(v + e)',
    ),
    'brief' => 'Represent vertices and edges with adjacency lists and track visited nodes for reachability, giving O(V+E) time. BFS finds shortest paths in unweighted graphs; DFS suits depth exploration.',
    'definition' => 'Represent vertices and edges with adjacency lists and track visited nodes for reachability, giving O(V+E) time. BFS finds shortest paths in unweighted graphs; DFS suits depth exploration. Detect directed cycles with active/finished states or topological processing, and test disconnected components and self-loops.',
    'overview' => 
    array (
      'summary' => 'Represent vertices and edges with adjacency lists and track visited nodes for reachability, giving O(V+E) time. BFS finds shortest paths in unweighted graphs; DFS suits depth exploration.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\' can violate the Graph traversal guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Graph traversal, apply it to the decision \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Graph traversal guarantees for \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'adjacency visited',
        'explanation' => 'For Graph traversal, explain adjacency visited with concrete evidence such as adjacen, visited and connect that evidence to the decision \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'BFS shortest',
        'explanation' => 'For Graph traversal, explain BFS shortest with concrete evidence such as bfs, unweighted and connect that evidence to the decision \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'cycle state',
        'explanation' => 'For Graph traversal, explain cycle state with concrete evidence such as active, indegree and connect that evidence to the decision \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'complexity',
        'explanation' => 'For Graph traversal, explain complexity with concrete evidence such as o(v+e), o(v + e) and connect that evidence to the decision \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\', locate the first state or assumption that can violate the Graph traversal guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Detect directed cycles with active/finished states or topological processing, and test disconnected components and self-loops.',
          1 => 'Treat Graph traversal as a contract at the boundary raised by this question: A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Graph traversal from the scenario input through the decision point to the result for \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'adjacency visited: For Graph traversal, explain adjacency visited with concrete evidence such as adjacen, visited and connect that evidence to the decision \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\'.',
          1 => 'BFS shortest: For Graph traversal, explain BFS shortest with concrete evidence such as bfs, unweighted and connect that evidence to the decision \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\'.',
          2 => 'cycle state: For Graph traversal, explain cycle state with concrete evidence such as active, indegree and connect that evidence to the decision \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\'.',
          3 => 'complexity: For Graph traversal, explain complexity with concrete evidence such as o(v+e), o(v + e) and connect that evidence to the decision \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\'.',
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
          0 => 'The team is implementing Graph traversal and must resolve this concrete requirement: A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal. Acceptance evidence covers adjacency visited, BFS shortest, cycle state, complexity, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Graph traversal decision answers \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\'.',
          1 => 'Decision: apply the Graph traversal rule at the component that owns the invariant.',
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
          0 => 'The Graph traversal implementation answers \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\' without proving adjacency visited. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Graph traversal design for \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Graph traversal for \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify adjacency visited with a focused assertion, state query, log, metric, or reproducible operational check for Graph traversal.',
          1 => 'Verify BFS shortest with a focused assertion, state query, log, metric, or reproducible operational check for Graph traversal.',
          2 => 'Verify cycle state with a focused assertion, state query, log, metric, or reproducible operational check for Graph traversal.',
          3 => 'Verify complexity with a focused assertion, state query, log, metric, or reproducible operational check for Graph traversal.',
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
        'title' => 'adjacency visited',
        'description' => 'For Graph traversal, explain adjacency visited with concrete evidence such as adjacen, visited and connect that evidence to the decision \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\'.',
      ),
      1 => 
      array (
        'title' => 'BFS shortest',
        'description' => 'For Graph traversal, explain BFS shortest with concrete evidence such as bfs, unweighted and connect that evidence to the decision \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\'.',
      ),
      2 => 
      array (
        'title' => 'cycle state',
        'description' => 'For Graph traversal, explain cycle state with concrete evidence such as active, indegree and connect that evidence to the decision \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\'.',
      ),
      3 => 
      array (
        'title' => 'complexity',
        'description' => 'For Graph traversal, explain complexity with concrete evidence such as o(v+e), o(v + e) and connect that evidence to the decision \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Graph traversal decision',
      'scenario' => 'The team is implementing Graph traversal and must resolve this concrete requirement: A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal. Acceptance evidence covers adjacency visited, BFS shortest, cycle state, complexity, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.',
      'decision' => 'Represent vertices and edges with adjacency lists and track visited nodes for reachability, giving O(V+E) time. BFS finds shortest paths in unweighted graphs; DFS suits depth exploration.',
      'outcome' => 'An observable result that satisfies the Graph traversal guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Graph traversal design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Graph traversal worked artifact',
        'purpose' => 'Inspect how the Graph traversal decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Graph traversal decision must protect.',
        ),
        'content' => 'Decision: Graph traversal
Question: A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.
Required guarantee: Represent vertices and edges with adjacency lists and track visited nodes for reachability, giving O(V+E) time. BFS finds shortest paths in unweighted graphs; DFS suits depth exploration.
Failure to prevent: The Graph traversal implementation answers \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\' without proving adjacency visited. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected.
Evidence: adjacency visited; BFS shortest; cycle state; complexity',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Graph traversal.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Graph traversal guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Graph traversal implementation answers \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\' without proving adjacency visited. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Graph traversal result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Graph traversal and must resolve this concrete requirement: A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal. Acceptance evidence covers adjacency visited, BFS shortest, cycle state, complexity, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Graph traversal implementation answers \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\' without proving adjacency visited. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify adjacency visited with a focused assertion, state query, log, metric, or reproducible operational check for Graph traversal.',
        1 => 'Verify BFS shortest with a focused assertion, state query, log, metric, or reproducible operational check for Graph traversal.',
        2 => 'Verify cycle state with a focused assertion, state query, log, metric, or reproducible operational check for Graph traversal.',
        3 => 'Verify complexity with a focused assertion, state query, log, metric, or reproducible operational check for Graph traversal.',
      ),
      'verification' => 
      array (
        0 => 'Verify adjacency visited with a focused assertion, state query, log, metric, or reproducible operational check for Graph traversal.',
        1 => 'Verify BFS shortest with a focused assertion, state query, log, metric, or reproducible operational check for Graph traversal.',
        2 => 'Verify cycle state with a focused assertion, state query, log, metric, or reproducible operational check for Graph traversal.',
        3 => 'Verify complexity with a focused assertion, state query, log, metric, or reproducible operational check for Graph traversal.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Graph traversal provide when answering \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\'?',
        'answer' => 'Represent vertices and edges with adjacency lists and track visited nodes for reachability, giving O(V+E) time. BFS finds shortest paths in unweighted graphs; DFS suits depth exploration. Detect directed cycles with active/finished states or topological processing, and test disconnected components and self-loops.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Graph traversal decisions and evidence must be traced for \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\'?',
        'answer' => 'adjacency visited: For Graph traversal, explain adjacency visited with concrete evidence such as adjacen, visited and connect that evidence to the decision \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\'. BFS shortest: For Graph traversal, explain BFS shortest with concrete evidence such as bfs, unweighted and connect that evidence to the decision \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\'. cycle state: For Graph traversal, explain cycle state with concrete evidence such as active, indegree and connect that evidence to the decision \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\'. complexity: For Graph traversal, explain complexity with concrete evidence such as o(v+e), o(v + e) and connect that evidence to the decision \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Graph traversal to resolve \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\'?',
        'answer' => 'The team is implementing Graph traversal and must resolve this concrete requirement: A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal. Acceptance evidence covers adjacency visited, BFS shortest, cycle state, complexity, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Graph traversal while answering \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\', and which evidence confirms recovery?',
        'answer' => 'The Graph traversal implementation answers \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\' without proving adjacency visited. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Graph traversal',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Graph traversal guarantee with the simplest alternative that could answer \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Graph traversal, trade off adjacency visited against implementation complexity and the cost of proving its evidence in production for \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\'.',
          1 => 'For Graph traversal, trade off BFS shortest against implementation complexity and the cost of proving its evidence in production for \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\'.',
          2 => 'For Graph traversal, trade off cycle state against implementation complexity and the cost of proving its evidence in production for \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\'.',
          3 => 'For Graph traversal, trade off complexity against implementation complexity and the cost of proving its evidence in production for \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\'.',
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
        'term' => 'adjacency visited',
        'definition' => 'For Graph traversal, explain adjacency visited with concrete evidence such as adjacen, visited and connect that evidence to the decision \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\'. Evidence vocabulary: adjacen, visited.',
      ),
      1 => 
      array (
        'term' => 'BFS shortest',
        'definition' => 'For Graph traversal, explain BFS shortest with concrete evidence such as bfs, unweighted and connect that evidence to the decision \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\'. Evidence vocabulary: bfs, unweighted.',
      ),
      2 => 
      array (
        'term' => 'cycle state',
        'definition' => 'For Graph traversal, explain cycle state with concrete evidence such as active, indegree and connect that evidence to the decision \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\'. Evidence vocabulary: active, indegree.',
      ),
      3 => 
      array (
        'term' => 'complexity',
        'definition' => 'For Graph traversal, explain complexity with concrete evidence such as o(v+e), o(v + e) and connect that evidence to the decision \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\'. Evidence vocabulary: o(v+e), o(v + e).',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Graph traversal provide when answering \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\'?',
        'answer' => 'Represent vertices and edges with adjacency lists and track visited nodes for reachability, giving O(V+E) time. BFS finds shortest paths in unweighted graphs; DFS suits depth exploration. Detect directed cycles with active/finished states or topological processing, and test disconnected components and self-loops.',
      ),
      1 => 
      array (
        'question' => 'Which Graph traversal decisions and evidence must be traced for \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\'?',
        'answer' => 'adjacency visited: For Graph traversal, explain adjacency visited with concrete evidence such as adjacen, visited and connect that evidence to the decision \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\'. BFS shortest: For Graph traversal, explain BFS shortest with concrete evidence such as bfs, unweighted and connect that evidence to the decision \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\'. cycle state: For Graph traversal, explain cycle state with concrete evidence such as active, indegree and connect that evidence to the decision \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\'. complexity: For Graph traversal, explain complexity with concrete evidence such as o(v+e), o(v + e) and connect that evidence to the decision \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Graph traversal to resolve \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\'?',
        'answer' => 'The team is implementing Graph traversal and must resolve this concrete requirement: A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal. Acceptance evidence covers adjacency visited, BFS shortest, cycle state, complexity, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Graph traversal while answering \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\', and which evidence confirms recovery?',
        'answer' => 'The Graph traversal implementation answers \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\' without proving adjacency visited. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Graph traversal and must resolve this concrete requirement: A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal. Acceptance evidence covers adjacency visited, BFS shortest, cycle state, complexity, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Represent vertices and edges with adjacency lists and track visited nodes for reachability, giving O(V+E) time. BFS finds shortest paths in unweighted graphs; DFS suits depth exploration.',
        'constraints' => 'The Graph traversal implementation answers \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\' without proving adjacency visited. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Graph traversal implementation answers \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\' without proving adjacency visited. The result can appear correct while complexity remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Graph traversal guarantee no longer holds for the scenario.',
        'prevention' => 'Verify adjacency visited with a focused assertion, state query, log, metric, or reproducible operational check for Graph traversal.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify complexity with a focused assertion, state query, log, metric, or reproducible operational check for Graph traversal.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Graph traversal when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Graph traversal when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify adjacency visited with a focused assertion, state query, log, metric, or reproducible operational check for Graph traversal.',
      1 => 'Verify BFS shortest with a focused assertion, state query, log, metric, or reproducible operational check for Graph traversal.',
      2 => 'Verify cycle state with a focused assertion, state query, log, metric, or reproducible operational check for Graph traversal.',
      3 => 'Verify complexity with a focused assertion, state query, log, metric, or reproducible operational check for Graph traversal.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'adjacency visited',
      'description' => 'For Graph traversal, explain adjacency visited with concrete evidence such as adjacen, visited and connect that evidence to the decision \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\'.',
      'terms' => 
      array (
        0 => 'adjacen',
        1 => 'visited',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'adjacen',
        ),
        1 => 
        array (
          0 => 'visited',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'BFS shortest',
      'description' => 'For Graph traversal, explain BFS shortest with concrete evidence such as bfs, unweighted and connect that evidence to the decision \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\'.',
      'terms' => 
      array (
        0 => 'bfs',
        1 => 'unweighted',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'bfs',
        ),
        1 => 
        array (
          0 => 'unweighted',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'cycle state',
      'description' => 'For Graph traversal, explain cycle state with concrete evidence such as active, indegree and connect that evidence to the decision \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\'.',
      'terms' => 
      array (
        0 => 'active',
        1 => 'indegree',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'active',
        ),
        1 => 
        array (
          0 => 'indegree',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'complexity',
      'description' => 'For Graph traversal, explain complexity with concrete evidence such as o(v+e), o(v + e) and connect that evidence to the decision \'A dependency graph may contain cycles. Compare BFS and DFS and how you prevent infinite traversal.\'.',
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
    0 => 'google-sre',
    1 => 'software-engineering-google',
    2 => 'github-actions',
  ),
);
