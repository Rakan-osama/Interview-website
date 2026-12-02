<?php

return array (
  'legacyKey' => '1-5',
  'slug' => 'interface-segregation-5',
  'title' => 'Interface segregation',
  'position' => 5,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Interface segregation, apply it to the decision \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Introduce a query-focused ReadRepository or reporting query contract, with write and sync capabilities in separate role-based interfaces. Inject only the required read contract into the reporter.

The core idea
Preserve consistent semantics and test implementations without forcing unsupported methods or dummy exceptions.

Treat Interface segregation as a contract at the boundary raised by this question: A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Interface segregation from the scenario input through the decision point to the result for \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Interface segregation and must resolve this concrete requirement: A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract. Acceptance evidence covers read contract, separate roles, small dependency, contract tests, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Interface segregation decision answers \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Interface segregation implementation answers \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\' without proving read contract. The result can appear correct while contract tests remains unverified, leaving the exact failure named by the question undetected.

Correct the Interface segregation design for \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Interface segregation for \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Introduce a query-focused ReadRepository or reporting query contract, with write and sync capabilities in separate role-based interfaces. Inject only the required read contract into the reporter.',
    'practical_example' => 'The team is implementing Interface segregation and must resolve this concrete requirement: A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract. Acceptance evidence covers read contract, separate roles, small dependency, contract tests, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract. Answer requirements: address read contract; separate roles; small dependency; contract tests. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Introduce a query-focused ReadRepository or reporting query contract, with write and sync capabilities in separate role-based interfaces. Inject only the required read contract into the reporter. Preserve consistent semantics and test implementations without forcing unsupported methods or dummy exceptions. Introduce a query-focused ReadRepository or reporting query contract, with write and sync capabilities in separate role-based interfaces. Inject only the required read contract into the reporter. The main failure to prevent is: The Interface segregation implementation answers \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\' without proving read contract. The result can appear correct while contract tests remains unverified, leaving the exact failure named by the question undetected. Verify read contract with a focused assertion, state query, log, metric, or reproducible operational check for Interface segregation.',
    'code' => NULL,
    'reference_solution' => 'Introduce a query-focused ReadRepository or reporting query contract, with write and sync capabilities in separate role-based interfaces. Inject only the required read contract into the reporter. Preserve consistent semantics and test implementations without forcing unsupported methods or dummy exceptions. Introduce a query-focused ReadRepository or reporting query contract, with write and sync capabilities in separate role-based interfaces. Inject only the required read contract into the reporter. The main failure to prevent is: The Interface segregation implementation answers \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\' without proving read contract. The result can appear correct while contract tests remains unverified, leaving the exact failure named by the question undetected. Verify read contract with a focused assertion, state query, log, metric, or reproducible operational check for Interface segregation.',
    'common_mistake' => 'The Interface segregation implementation answers \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\' without proving read contract. The result can appear correct while contract tests remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Interface segregation implementation answers \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\' without proving read contract. The result can appear correct while contract tests remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'interface',
      1 => 'segregation',
      2 => 'read',
      3 => 'query',
      4 => 'separate',
      5 => 'split',
      6 => 'inject',
      7 => 'test',
    ),
    'brief' => 'Introduce a query-focused ReadRepository or reporting query contract, with write and sync capabilities in separate role-based interfaces. Inject only the required read contract into the reporter.',
    'definition' => 'Introduce a query-focused ReadRepository or reporting query contract, with write and sync capabilities in separate role-based interfaces. Inject only the required read contract into the reporter. Preserve consistent semantics and test implementations without forcing unsupported methods or dummy exceptions.',
    'overview' => 
    array (
      'summary' => 'Introduce a query-focused ReadRepository or reporting query contract, with write and sync capabilities in separate role-based interfaces. Inject only the required read contract into the reporter.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\' can violate the Interface segregation guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Interface segregation, apply it to the decision \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Interface segregation guarantees for \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'read contract',
        'explanation' => 'For Interface segregation, explain read contract with concrete evidence such as read, query and connect that evidence to the decision \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'separate roles',
        'explanation' => 'For Interface segregation, explain separate roles with concrete evidence such as separate, split and connect that evidence to the decision \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'small dependency',
        'explanation' => 'For Interface segregation, explain small dependency with concrete evidence such as inject and connect that evidence to the decision \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'contract tests',
        'explanation' => 'For Interface segregation, explain contract tests with concrete evidence such as test and connect that evidence to the decision \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\', locate the first state or assumption that can violate the Interface segregation guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Preserve consistent semantics and test implementations without forcing unsupported methods or dummy exceptions.',
          1 => 'Treat Interface segregation as a contract at the boundary raised by this question: A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Interface segregation from the scenario input through the decision point to the result for \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'read contract: For Interface segregation, explain read contract with concrete evidence such as read, query and connect that evidence to the decision \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\'.',
          1 => 'separate roles: For Interface segregation, explain separate roles with concrete evidence such as separate, split and connect that evidence to the decision \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\'.',
          2 => 'small dependency: For Interface segregation, explain small dependency with concrete evidence such as inject and connect that evidence to the decision \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\'.',
          3 => 'contract tests: For Interface segregation, explain contract tests with concrete evidence such as test and connect that evidence to the decision \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\'.',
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
          0 => 'The team is implementing Interface segregation and must resolve this concrete requirement: A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract. Acceptance evidence covers read contract, separate roles, small dependency, contract tests, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Interface segregation decision answers \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\'.',
          1 => 'Decision: apply the Interface segregation rule at the component that owns the invariant.',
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
          0 => 'The Interface segregation implementation answers \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\' without proving read contract. The result can appear correct while contract tests remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Interface segregation design for \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Interface segregation for \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify read contract with a focused assertion, state query, log, metric, or reproducible operational check for Interface segregation.',
          1 => 'Verify separate roles with a focused assertion, state query, log, metric, or reproducible operational check for Interface segregation.',
          2 => 'Verify small dependency with a focused assertion, state query, log, metric, or reproducible operational check for Interface segregation.',
          3 => 'Verify contract tests with a focused assertion, state query, log, metric, or reproducible operational check for Interface segregation.',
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
        'title' => 'read contract',
        'description' => 'For Interface segregation, explain read contract with concrete evidence such as read, query and connect that evidence to the decision \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\'.',
      ),
      1 => 
      array (
        'title' => 'separate roles',
        'description' => 'For Interface segregation, explain separate roles with concrete evidence such as separate, split and connect that evidence to the decision \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\'.',
      ),
      2 => 
      array (
        'title' => 'small dependency',
        'description' => 'For Interface segregation, explain small dependency with concrete evidence such as inject and connect that evidence to the decision \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\'.',
      ),
      3 => 
      array (
        'title' => 'contract tests',
        'description' => 'For Interface segregation, explain contract tests with concrete evidence such as test and connect that evidence to the decision \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Interface segregation decision',
      'scenario' => 'The team is implementing Interface segregation and must resolve this concrete requirement: A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract. Acceptance evidence covers read contract, separate roles, small dependency, contract tests, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.',
      'decision' => 'Introduce a query-focused ReadRepository or reporting query contract, with write and sync capabilities in separate role-based interfaces. Inject only the required read contract into the reporter.',
      'outcome' => 'An observable result that satisfies the Interface segregation guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Interface segregation design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Interface segregation worked artifact',
        'purpose' => 'Inspect how the Interface segregation decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Interface segregation decision must protect.',
        ),
        'content' => 'Decision: Interface segregation
Question: A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.
Required guarantee: Introduce a query-focused ReadRepository or reporting query contract, with write and sync capabilities in separate role-based interfaces. Inject only the required read contract into the reporter.
Failure to prevent: The Interface segregation implementation answers \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\' without proving read contract. The result can appear correct while contract tests remains unverified, leaving the exact failure named by the question undetected.
Evidence: read contract; separate roles; small dependency; contract tests',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Interface segregation.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Interface segregation guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Interface segregation implementation answers \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\' without proving read contract. The result can appear correct while contract tests remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Interface segregation result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Interface segregation and must resolve this concrete requirement: A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract. Acceptance evidence covers read contract, separate roles, small dependency, contract tests, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Interface segregation implementation answers \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\' without proving read contract. The result can appear correct while contract tests remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify read contract with a focused assertion, state query, log, metric, or reproducible operational check for Interface segregation.',
        1 => 'Verify separate roles with a focused assertion, state query, log, metric, or reproducible operational check for Interface segregation.',
        2 => 'Verify small dependency with a focused assertion, state query, log, metric, or reproducible operational check for Interface segregation.',
        3 => 'Verify contract tests with a focused assertion, state query, log, metric, or reproducible operational check for Interface segregation.',
      ),
      'verification' => 
      array (
        0 => 'Verify read contract with a focused assertion, state query, log, metric, or reproducible operational check for Interface segregation.',
        1 => 'Verify separate roles with a focused assertion, state query, log, metric, or reproducible operational check for Interface segregation.',
        2 => 'Verify small dependency with a focused assertion, state query, log, metric, or reproducible operational check for Interface segregation.',
        3 => 'Verify contract tests with a focused assertion, state query, log, metric, or reproducible operational check for Interface segregation.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Interface segregation provide when answering \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\'?',
        'answer' => 'Introduce a query-focused ReadRepository or reporting query contract, with write and sync capabilities in separate role-based interfaces. Inject only the required read contract into the reporter. Preserve consistent semantics and test implementations without forcing unsupported methods or dummy exceptions.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Interface segregation decisions and evidence must be traced for \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\'?',
        'answer' => 'read contract: For Interface segregation, explain read contract with concrete evidence such as read, query and connect that evidence to the decision \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\'. separate roles: For Interface segregation, explain separate roles with concrete evidence such as separate, split and connect that evidence to the decision \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\'. small dependency: For Interface segregation, explain small dependency with concrete evidence such as inject and connect that evidence to the decision \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\'. contract tests: For Interface segregation, explain contract tests with concrete evidence such as test and connect that evidence to the decision \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Interface segregation to resolve \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\'?',
        'answer' => 'The team is implementing Interface segregation and must resolve this concrete requirement: A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract. Acceptance evidence covers read contract, separate roles, small dependency, contract tests, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Interface segregation while answering \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\', and which evidence confirms recovery?',
        'answer' => 'The Interface segregation implementation answers \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\' without proving read contract. The result can appear correct while contract tests remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Interface segregation',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Interface segregation guarantee with the simplest alternative that could answer \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Interface segregation, trade off read contract against implementation complexity and the cost of proving its evidence in production for \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\'.',
          1 => 'For Interface segregation, trade off separate roles against implementation complexity and the cost of proving its evidence in production for \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\'.',
          2 => 'For Interface segregation, trade off small dependency against implementation complexity and the cost of proving its evidence in production for \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\'.',
          3 => 'For Interface segregation, trade off contract tests against implementation complexity and the cost of proving its evidence in production for \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\'.',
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
        'term' => 'read contract',
        'definition' => 'For Interface segregation, explain read contract with concrete evidence such as read, query and connect that evidence to the decision \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\'. Evidence vocabulary: read, query.',
      ),
      1 => 
      array (
        'term' => 'separate roles',
        'definition' => 'For Interface segregation, explain separate roles with concrete evidence such as separate, split and connect that evidence to the decision \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\'. Evidence vocabulary: separate, split.',
      ),
      2 => 
      array (
        'term' => 'small dependency',
        'definition' => 'For Interface segregation, explain small dependency with concrete evidence such as inject and connect that evidence to the decision \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\'. Evidence vocabulary: inject.',
      ),
      3 => 
      array (
        'term' => 'contract tests',
        'definition' => 'For Interface segregation, explain contract tests with concrete evidence such as test and connect that evidence to the decision \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\'. Evidence vocabulary: test.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Interface segregation provide when answering \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\'?',
        'answer' => 'Introduce a query-focused ReadRepository or reporting query contract, with write and sync capabilities in separate role-based interfaces. Inject only the required read contract into the reporter. Preserve consistent semantics and test implementations without forcing unsupported methods or dummy exceptions.',
      ),
      1 => 
      array (
        'question' => 'Which Interface segregation decisions and evidence must be traced for \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\'?',
        'answer' => 'read contract: For Interface segregation, explain read contract with concrete evidence such as read, query and connect that evidence to the decision \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\'. separate roles: For Interface segregation, explain separate roles with concrete evidence such as separate, split and connect that evidence to the decision \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\'. small dependency: For Interface segregation, explain small dependency with concrete evidence such as inject and connect that evidence to the decision \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\'. contract tests: For Interface segregation, explain contract tests with concrete evidence such as test and connect that evidence to the decision \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Interface segregation to resolve \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\'?',
        'answer' => 'The team is implementing Interface segregation and must resolve this concrete requirement: A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract. Acceptance evidence covers read contract, separate roles, small dependency, contract tests, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Interface segregation while answering \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\', and which evidence confirms recovery?',
        'answer' => 'The Interface segregation implementation answers \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\' without proving read contract. The result can appear correct while contract tests remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Interface segregation and must resolve this concrete requirement: A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract. Acceptance evidence covers read contract, separate roles, small dependency, contract tests, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Introduce a query-focused ReadRepository or reporting query contract, with write and sync capabilities in separate role-based interfaces. Inject only the required read contract into the reporter.',
        'constraints' => 'The Interface segregation implementation answers \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\' without proving read contract. The result can appear correct while contract tests remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Interface segregation implementation answers \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\' without proving read contract. The result can appear correct while contract tests remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Interface segregation guarantee no longer holds for the scenario.',
        'prevention' => 'Verify read contract with a focused assertion, state query, log, metric, or reproducible operational check for Interface segregation.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify contract tests with a focused assertion, state query, log, metric, or reproducible operational check for Interface segregation.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Interface segregation when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Interface segregation when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify read contract with a focused assertion, state query, log, metric, or reproducible operational check for Interface segregation.',
      1 => 'Verify separate roles with a focused assertion, state query, log, metric, or reproducible operational check for Interface segregation.',
      2 => 'Verify small dependency with a focused assertion, state query, log, metric, or reproducible operational check for Interface segregation.',
      3 => 'Verify contract tests with a focused assertion, state query, log, metric, or reproducible operational check for Interface segregation.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'read contract',
      'description' => 'For Interface segregation, explain read contract with concrete evidence such as read, query and connect that evidence to the decision \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\'.',
      'terms' => 
      array (
        0 => 'read',
        1 => 'query',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'read',
        ),
        1 => 
        array (
          0 => 'query',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'separate roles',
      'description' => 'For Interface segregation, explain separate roles with concrete evidence such as separate, split and connect that evidence to the decision \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\'.',
      'terms' => 
      array (
        0 => 'separate',
        1 => 'split',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'separate',
        ),
        1 => 
        array (
          0 => 'split',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'small dependency',
      'description' => 'For Interface segregation, explain small dependency with concrete evidence such as inject and connect that evidence to the decision \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\'.',
      'terms' => 
      array (
        0 => 'inject',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'inject',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'contract tests',
      'description' => 'For Interface segregation, explain contract tests with concrete evidence such as test and connect that evidence to the decision \'A reporting client depends on Repository with export, save, delete and sync. It only reads. Redesign the contract.\'.',
      'terms' => 
      array (
        0 => 'test',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'test',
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
