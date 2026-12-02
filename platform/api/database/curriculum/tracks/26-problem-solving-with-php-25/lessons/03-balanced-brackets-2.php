<?php

return array (
  'legacyKey' => '25-2',
  'slug' => 'balanced-brackets-2',
  'title' => 'Balanced brackets',
  'position' => 2,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Balanced brackets, apply it to the decision \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Push opening brackets. For each closing bracket, pop and require the matching opener; reject unknown characters or an empty stack.

The core idea
Accept only if the stack is empty at the end.

Treat Balanced brackets as a contract at the boundary raised by this question: Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Balanced brackets from the scenario input through the decision point to the result for \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Balanced brackets and must resolve this concrete requirement: Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity. Acceptance evidence covers stack LIFO, matching order, empty at end, complexity tests, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Balanced brackets decision answers \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Balanced brackets implementation answers \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\' without proving stack LIFO. The result can appear correct while complexity tests remains unverified, leaving the exact failure named by the question undetected.

Correct the Balanced brackets design for \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Balanced brackets for \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Push opening brackets. For each closing bracket, pop and require the matching opener; reject unknown characters or an empty stack.',
    'practical_example' => 'The team is implementing Balanced brackets and must resolve this concrete requirement: Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity. Acceptance evidence covers stack LIFO, matching order, empty at end, complexity tests, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity. Answer requirements: address stack LIFO; matching order; empty at end; complexity tests. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Push opening brackets. For each closing bracket, pop and require the matching opener; reject unknown characters or an empty stack. Accept only if the stack is empty at the end. Push opening brackets. For each closing bracket, pop and require the matching opener; reject unknown characters or an empty stack. The main failure to prevent is: The Balanced brackets implementation answers \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\' without proving stack LIFO. The result can appear correct while complexity tests remains unverified, leaving the exact failure named by the question undetected. Verify stack LIFO with a focused assertion, state query, log, metric, or reproducible operational check for Balanced brackets.',
    'code' => 'function balanced(string $s): bool {
    // Input alphabet is ()[]{}.
}',
    'reference_solution' => 'Push opening brackets. For each closing bracket, pop and require the matching opener; reject unknown characters or an empty stack. Accept only if the stack is empty at the end. Push opening brackets. For each closing bracket, pop and require the matching opener; reject unknown characters or an empty stack. The main failure to prevent is: The Balanced brackets implementation answers \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\' without proving stack LIFO. The result can appear correct while complexity tests remains unverified, leaving the exact failure named by the question undetected. Verify stack LIFO with a focused assertion, state query, log, metric, or reproducible operational check for Balanced brackets.',
    'common_mistake' => 'The Balanced brackets implementation answers \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\' without proving stack LIFO. The result can appear correct while complexity tests remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Balanced brackets implementation answers \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\' without proving stack LIFO. The result can appear correct while complexity tests remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'balanced',
      1 => 'brackets',
      2 => 'stack',
      3 => 'lifo',
      4 => 'match',
      5 => 'pop',
      6 => 'empty',
      7 => 'o(n)',
      8 => 'test',
    ),
    'brief' => 'Push opening brackets. For each closing bracket, pop and require the matching opener; reject unknown characters or an empty stack.',
    'definition' => 'Push opening brackets. For each closing bracket, pop and require the matching opener; reject unknown characters or an empty stack. Accept only if the stack is empty at the end.',
    'overview' => 
    array (
      'summary' => 'Push opening brackets. For each closing bracket, pop and require the matching opener; reject unknown characters or an empty stack.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\' can violate the Balanced brackets guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Balanced brackets, apply it to the decision \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Balanced brackets guarantees for \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'stack LIFO',
        'explanation' => 'For Balanced brackets, explain stack LIFO with concrete evidence such as stack, lifo and connect that evidence to the decision \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'matching order',
        'explanation' => 'For Balanced brackets, explain matching order with concrete evidence such as match, pop and connect that evidence to the decision \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'empty at end',
        'explanation' => 'For Balanced brackets, explain empty at end with concrete evidence such as empty and connect that evidence to the decision \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'complexity tests',
        'explanation' => 'For Balanced brackets, explain complexity tests with concrete evidence such as o(n), test and connect that evidence to the decision \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\', locate the first state or assumption that can violate the Balanced brackets guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Accept only if the stack is empty at the end.',
          1 => 'Treat Balanced brackets as a contract at the boundary raised by this question: Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Balanced brackets from the scenario input through the decision point to the result for \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'stack LIFO: For Balanced brackets, explain stack LIFO with concrete evidence such as stack, lifo and connect that evidence to the decision \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\'.',
          1 => 'matching order: For Balanced brackets, explain matching order with concrete evidence such as match, pop and connect that evidence to the decision \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\'.',
          2 => 'empty at end: For Balanced brackets, explain empty at end with concrete evidence such as empty and connect that evidence to the decision \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\'.',
          3 => 'complexity tests: For Balanced brackets, explain complexity tests with concrete evidence such as o(n), test and connect that evidence to the decision \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\'.',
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
          0 => 'The team is implementing Balanced brackets and must resolve this concrete requirement: Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity. Acceptance evidence covers stack LIFO, matching order, empty at end, complexity tests, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Balanced brackets decision answers \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\'.',
          1 => 'Decision: apply the Balanced brackets rule at the component that owns the invariant.',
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
          0 => 'The Balanced brackets implementation answers \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\' without proving stack LIFO. The result can appear correct while complexity tests remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Balanced brackets design for \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Balanced brackets for \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify stack LIFO with a focused assertion, state query, log, metric, or reproducible operational check for Balanced brackets.',
          1 => 'Verify matching order with a focused assertion, state query, log, metric, or reproducible operational check for Balanced brackets.',
          2 => 'Verify empty at end with a focused assertion, state query, log, metric, or reproducible operational check for Balanced brackets.',
          3 => 'Verify complexity tests with a focused assertion, state query, log, metric, or reproducible operational check for Balanced brackets.',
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
        'title' => 'stack LIFO',
        'description' => 'For Balanced brackets, explain stack LIFO with concrete evidence such as stack, lifo and connect that evidence to the decision \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\'.',
      ),
      1 => 
      array (
        'title' => 'matching order',
        'description' => 'For Balanced brackets, explain matching order with concrete evidence such as match, pop and connect that evidence to the decision \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\'.',
      ),
      2 => 
      array (
        'title' => 'empty at end',
        'description' => 'For Balanced brackets, explain empty at end with concrete evidence such as empty and connect that evidence to the decision \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\'.',
      ),
      3 => 
      array (
        'title' => 'complexity tests',
        'description' => 'For Balanced brackets, explain complexity tests with concrete evidence such as o(n), test and connect that evidence to the decision \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Balanced brackets decision',
      'scenario' => 'The team is implementing Balanced brackets and must resolve this concrete requirement: Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity. Acceptance evidence covers stack LIFO, matching order, empty at end, complexity tests, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.',
      'decision' => 'Push opening brackets. For each closing bracket, pop and require the matching opener; reject unknown characters or an empty stack.',
      'outcome' => 'An observable result that satisfies the Balanced brackets guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Balanced brackets design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'code',
        'language' => 'php',
        'label' => 'Balanced brackets worked artifact',
        'purpose' => 'Inspect how the Balanced brackets decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Balanced brackets decision must protect.',
        ),
        'content' => 'function balanced(string $s): bool {
    // Input alphabet is ()[]{}.
}',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Balanced brackets.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Balanced brackets guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Balanced brackets implementation answers \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\' without proving stack LIFO. The result can appear correct while complexity tests remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Balanced brackets result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Balanced brackets and must resolve this concrete requirement: Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity. Acceptance evidence covers stack LIFO, matching order, empty at end, complexity tests, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Balanced brackets implementation answers \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\' without proving stack LIFO. The result can appear correct while complexity tests remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify stack LIFO with a focused assertion, state query, log, metric, or reproducible operational check for Balanced brackets.',
        1 => 'Verify matching order with a focused assertion, state query, log, metric, or reproducible operational check for Balanced brackets.',
        2 => 'Verify empty at end with a focused assertion, state query, log, metric, or reproducible operational check for Balanced brackets.',
        3 => 'Verify complexity tests with a focused assertion, state query, log, metric, or reproducible operational check for Balanced brackets.',
      ),
      'verification' => 
      array (
        0 => 'Verify stack LIFO with a focused assertion, state query, log, metric, or reproducible operational check for Balanced brackets.',
        1 => 'Verify matching order with a focused assertion, state query, log, metric, or reproducible operational check for Balanced brackets.',
        2 => 'Verify empty at end with a focused assertion, state query, log, metric, or reproducible operational check for Balanced brackets.',
        3 => 'Verify complexity tests with a focused assertion, state query, log, metric, or reproducible operational check for Balanced brackets.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Balanced brackets provide when answering \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\'?',
        'answer' => 'Push opening brackets. For each closing bracket, pop and require the matching opener; reject unknown characters or an empty stack. Accept only if the stack is empty at the end.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Balanced brackets decisions and evidence must be traced for \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\'?',
        'answer' => 'stack LIFO: For Balanced brackets, explain stack LIFO with concrete evidence such as stack, lifo and connect that evidence to the decision \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\'. matching order: For Balanced brackets, explain matching order with concrete evidence such as match, pop and connect that evidence to the decision \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\'. empty at end: For Balanced brackets, explain empty at end with concrete evidence such as empty and connect that evidence to the decision \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\'. complexity tests: For Balanced brackets, explain complexity tests with concrete evidence such as o(n), test and connect that evidence to the decision \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Balanced brackets to resolve \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\'?',
        'answer' => 'The team is implementing Balanced brackets and must resolve this concrete requirement: Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity. Acceptance evidence covers stack LIFO, matching order, empty at end, complexity tests, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Balanced brackets while answering \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\', and which evidence confirms recovery?',
        'answer' => 'The Balanced brackets implementation answers \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\' without proving stack LIFO. The result can appear correct while complexity tests remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Balanced brackets',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Balanced brackets guarantee with the simplest alternative that could answer \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Balanced brackets, trade off stack LIFO against implementation complexity and the cost of proving its evidence in production for \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\'.',
          1 => 'For Balanced brackets, trade off matching order against implementation complexity and the cost of proving its evidence in production for \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\'.',
          2 => 'For Balanced brackets, trade off empty at end against implementation complexity and the cost of proving its evidence in production for \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\'.',
          3 => 'For Balanced brackets, trade off complexity tests against implementation complexity and the cost of proving its evidence in production for \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\'.',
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
        'term' => 'stack LIFO',
        'definition' => 'For Balanced brackets, explain stack LIFO with concrete evidence such as stack, lifo and connect that evidence to the decision \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\'. Evidence vocabulary: stack, lifo.',
      ),
      1 => 
      array (
        'term' => 'matching order',
        'definition' => 'For Balanced brackets, explain matching order with concrete evidence such as match, pop and connect that evidence to the decision \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\'. Evidence vocabulary: match, pop.',
      ),
      2 => 
      array (
        'term' => 'empty at end',
        'definition' => 'For Balanced brackets, explain empty at end with concrete evidence such as empty and connect that evidence to the decision \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\'. Evidence vocabulary: empty.',
      ),
      3 => 
      array (
        'term' => 'complexity tests',
        'definition' => 'For Balanced brackets, explain complexity tests with concrete evidence such as o(n), test and connect that evidence to the decision \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\'. Evidence vocabulary: o(n), test.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Balanced brackets provide when answering \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\'?',
        'answer' => 'Push opening brackets. For each closing bracket, pop and require the matching opener; reject unknown characters or an empty stack. Accept only if the stack is empty at the end.',
      ),
      1 => 
      array (
        'question' => 'Which Balanced brackets decisions and evidence must be traced for \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\'?',
        'answer' => 'stack LIFO: For Balanced brackets, explain stack LIFO with concrete evidence such as stack, lifo and connect that evidence to the decision \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\'. matching order: For Balanced brackets, explain matching order with concrete evidence such as match, pop and connect that evidence to the decision \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\'. empty at end: For Balanced brackets, explain empty at end with concrete evidence such as empty and connect that evidence to the decision \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\'. complexity tests: For Balanced brackets, explain complexity tests with concrete evidence such as o(n), test and connect that evidence to the decision \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Balanced brackets to resolve \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\'?',
        'answer' => 'The team is implementing Balanced brackets and must resolve this concrete requirement: Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity. Acceptance evidence covers stack LIFO, matching order, empty at end, complexity tests, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Balanced brackets while answering \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\', and which evidence confirms recovery?',
        'answer' => 'The Balanced brackets implementation answers \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\' without proving stack LIFO. The result can appear correct while complexity tests remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Balanced brackets and must resolve this concrete requirement: Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity. Acceptance evidence covers stack LIFO, matching order, empty at end, complexity tests, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Push opening brackets. For each closing bracket, pop and require the matching opener; reject unknown characters or an empty stack.',
        'constraints' => 'The Balanced brackets implementation answers \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\' without proving stack LIFO. The result can appear correct while complexity tests remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Balanced brackets implementation answers \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\' without proving stack LIFO. The result can appear correct while complexity tests remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Balanced brackets guarantee no longer holds for the scenario.',
        'prevention' => 'Verify stack LIFO with a focused assertion, state query, log, metric, or reproducible operational check for Balanced brackets.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify complexity tests with a focused assertion, state query, log, metric, or reproducible operational check for Balanced brackets.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Balanced brackets when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Balanced brackets when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify stack LIFO with a focused assertion, state query, log, metric, or reproducible operational check for Balanced brackets.',
      1 => 'Verify matching order with a focused assertion, state query, log, metric, or reproducible operational check for Balanced brackets.',
      2 => 'Verify empty at end with a focused assertion, state query, log, metric, or reproducible operational check for Balanced brackets.',
      3 => 'Verify complexity tests with a focused assertion, state query, log, metric, or reproducible operational check for Balanced brackets.',
    ),
    'codeExamples' => 
    array (
      0 => 
      array (
        'language' => 'php',
        'label' => 'Balanced brackets example',
        'code' => 'function balanced(string $s): bool {
    // Input alphabet is ()[]{}.
}',
        'walkthrough' => 'Locate the input. Trace the decision. Verify the result.',
        'expectedResult' => 'The example preserves the Balanced brackets guarantee.',
      ),
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'stack LIFO',
      'description' => 'For Balanced brackets, explain stack LIFO with concrete evidence such as stack, lifo and connect that evidence to the decision \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\'.',
      'terms' => 
      array (
        0 => 'stack',
        1 => 'lifo',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'stack',
        ),
        1 => 
        array (
          0 => 'lifo',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'matching order',
      'description' => 'For Balanced brackets, explain matching order with concrete evidence such as match, pop and connect that evidence to the decision \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\'.',
      'terms' => 
      array (
        0 => 'match',
        1 => 'pop',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'match',
        ),
        1 => 
        array (
          0 => 'pop',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'empty at end',
      'description' => 'For Balanced brackets, explain empty at end with concrete evidence such as empty and connect that evidence to the decision \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\'.',
      'terms' => 
      array (
        0 => 'empty',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'empty',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'complexity tests',
      'description' => 'For Balanced brackets, explain complexity tests with concrete evidence such as o(n), test and connect that evidence to the decision \'Validate a string containing only ()[]{}; reject other characters. "([]){}" → true "([)]" → false "" → true Explain the stack invariant and complexity.\'.',
      'terms' => 
      array (
        0 => 'o(n)',
        1 => 'test',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'o(n)',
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
    0 => 'php-manual',
    1 => 'google-sre',
    2 => 'github-actions',
  ),
);
