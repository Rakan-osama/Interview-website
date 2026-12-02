<?php

return array (
  'legacyKey' => '1-4',
  'slug' => 'openclosed-principle-4',
  'title' => 'Open/closed principle',
  'position' => 4,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Open/closed principle, apply it to the decision \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Extract a DiscountPolicy contract and compose applicable rules through a small resolver. Add a policy implementation for a genuinely different algorithm and test ordering and conflicts.

The core idea
Keep stable coordination unchanged while avoiding abstraction for trivial, unchanging conditions.

Treat Open/closed principle as a contract at the boundary raised by this question: DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Open/closed principle from the scenario input through the decision point to the result for \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Open/closed principle and must resolve this concrete requirement: DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework. Acceptance evidence covers policy contract, extension, ordering tests, pragmatism, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Open/closed principle decision answers \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Open/closed principle implementation answers \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\' without proving policy contract. The result can appear correct while pragmatism remains unverified, leaving the exact failure named by the question undetected.

Correct the Open/closed principle design for \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Open/closed principle for \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Extract a DiscountPolicy contract and compose applicable rules through a small resolver. Add a policy implementation for a genuinely different algorithm and test ordering and conflicts.',
    'practical_example' => 'The team is implementing Open/closed principle and must resolve this concrete requirement: DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework. Acceptance evidence covers policy contract, extension, ordering tests, pragmatism, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework. Answer requirements: address policy contract; extension; ordering tests; pragmatism. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Extract a DiscountPolicy contract and compose applicable rules through a small resolver. Add a policy implementation for a genuinely different algorithm and test ordering and conflicts. Keep stable coordination unchanged while avoiding abstraction for trivial, unchanging conditions. Extract a DiscountPolicy contract and compose applicable rules through a small resolver. Add a policy implementation for a genuinely different algorithm and test ordering and conflicts. The main failure to prevent is: The Open/closed principle implementation answers \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\' without proving policy contract. The result can appear correct while pragmatism remains unverified, leaving the exact failure named by the question undetected. Verify policy contract with a focused assertion, state query, log, metric, or reproducible operational check for Open/closed principle.',
    'code' => NULL,
    'reference_solution' => 'Extract a DiscountPolicy contract and compose applicable rules through a small resolver. Add a policy implementation for a genuinely different algorithm and test ordering and conflicts. Keep stable coordination unchanged while avoiding abstraction for trivial, unchanging conditions. Extract a DiscountPolicy contract and compose applicable rules through a small resolver. Add a policy implementation for a genuinely different algorithm and test ordering and conflicts. The main failure to prevent is: The Open/closed principle implementation answers \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\' without proving policy contract. The result can appear correct while pragmatism remains unverified, leaving the exact failure named by the question undetected. Verify policy contract with a focused assertion, state query, log, metric, or reproducible operational check for Open/closed principle.',
    'common_mistake' => 'The Open/closed principle implementation answers \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\' without proving policy contract. The result can appear correct while pragmatism remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Open/closed principle implementation answers \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\' without proving policy contract. The result can appear correct while pragmatism remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'open',
      1 => 'closed',
      2 => 'principle',
      3 => 'policy',
      4 => 'contract',
      5 => 'implement',
      6 => 'extension',
      7 => 'test',
      8 => 'order',
      9 => 'trivial',
      10 => 'simple',
    ),
    'brief' => 'Extract a DiscountPolicy contract and compose applicable rules through a small resolver. Add a policy implementation for a genuinely different algorithm and test ordering and conflicts.',
    'definition' => 'Extract a DiscountPolicy contract and compose applicable rules through a small resolver. Add a policy implementation for a genuinely different algorithm and test ordering and conflicts. Keep stable coordination unchanged while avoiding abstraction for trivial, unchanging conditions.',
    'overview' => 
    array (
      'summary' => 'Extract a DiscountPolicy contract and compose applicable rules through a small resolver. Add a policy implementation for a genuinely different algorithm and test ordering and conflicts.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\' can violate the Open/closed principle guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Open/closed principle, apply it to the decision \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Open/closed principle guarantees for \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'policy contract',
        'explanation' => 'For Open/closed principle, explain policy contract with concrete evidence such as policy, contract and connect that evidence to the decision \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'extension',
        'explanation' => 'For Open/closed principle, explain extension with concrete evidence such as implement, extension and connect that evidence to the decision \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'ordering tests',
        'explanation' => 'For Open/closed principle, explain ordering tests with concrete evidence such as test, order and connect that evidence to the decision \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'pragmatism',
        'explanation' => 'For Open/closed principle, explain pragmatism with concrete evidence such as trivial, simple and connect that evidence to the decision \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\', locate the first state or assumption that can violate the Open/closed principle guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Keep stable coordination unchanged while avoiding abstraction for trivial, unchanging conditions.',
          1 => 'Treat Open/closed principle as a contract at the boundary raised by this question: DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Open/closed principle from the scenario input through the decision point to the result for \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'policy contract: For Open/closed principle, explain policy contract with concrete evidence such as policy, contract and connect that evidence to the decision \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\'.',
          1 => 'extension: For Open/closed principle, explain extension with concrete evidence such as implement, extension and connect that evidence to the decision \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\'.',
          2 => 'ordering tests: For Open/closed principle, explain ordering tests with concrete evidence such as test, order and connect that evidence to the decision \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\'.',
          3 => 'pragmatism: For Open/closed principle, explain pragmatism with concrete evidence such as trivial, simple and connect that evidence to the decision \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\'.',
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
          0 => 'The team is implementing Open/closed principle and must resolve this concrete requirement: DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework. Acceptance evidence covers policy contract, extension, ordering tests, pragmatism, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Open/closed principle decision answers \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\'.',
          1 => 'Decision: apply the Open/closed principle rule at the component that owns the invariant.',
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
          0 => 'The Open/closed principle implementation answers \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\' without proving policy contract. The result can appear correct while pragmatism remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Open/closed principle design for \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Open/closed principle for \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify policy contract with a focused assertion, state query, log, metric, or reproducible operational check for Open/closed principle.',
          1 => 'Verify extension with a focused assertion, state query, log, metric, or reproducible operational check for Open/closed principle.',
          2 => 'Verify ordering tests with a focused assertion, state query, log, metric, or reproducible operational check for Open/closed principle.',
          3 => 'Verify pragmatism with a focused assertion, state query, log, metric, or reproducible operational check for Open/closed principle.',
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
        'title' => 'policy contract',
        'description' => 'For Open/closed principle, explain policy contract with concrete evidence such as policy, contract and connect that evidence to the decision \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\'.',
      ),
      1 => 
      array (
        'title' => 'extension',
        'description' => 'For Open/closed principle, explain extension with concrete evidence such as implement, extension and connect that evidence to the decision \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\'.',
      ),
      2 => 
      array (
        'title' => 'ordering tests',
        'description' => 'For Open/closed principle, explain ordering tests with concrete evidence such as test, order and connect that evidence to the decision \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\'.',
      ),
      3 => 
      array (
        'title' => 'pragmatism',
        'description' => 'For Open/closed principle, explain pragmatism with concrete evidence such as trivial, simple and connect that evidence to the decision \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Open/closed principle decision',
      'scenario' => 'The team is implementing Open/closed principle and must resolve this concrete requirement: DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework. Acceptance evidence covers policy contract, extension, ordering tests, pragmatism, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.',
      'decision' => 'Extract a DiscountPolicy contract and compose applicable rules through a small resolver. Add a policy implementation for a genuinely different algorithm and test ordering and conflicts.',
      'outcome' => 'An observable result that satisfies the Open/closed principle guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Open/closed principle design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Open/closed principle worked artifact',
        'purpose' => 'Inspect how the Open/closed principle decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Open/closed principle decision must protect.',
        ),
        'content' => 'Decision: Open/closed principle
Question: DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.
Required guarantee: Extract a DiscountPolicy contract and compose applicable rules through a small resolver. Add a policy implementation for a genuinely different algorithm and test ordering and conflicts.
Failure to prevent: The Open/closed principle implementation answers \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\' without proving policy contract. The result can appear correct while pragmatism remains unverified, leaving the exact failure named by the question undetected.
Evidence: policy contract; extension; ordering tests; pragmatism',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Open/closed principle.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Open/closed principle guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Open/closed principle implementation answers \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\' without proving policy contract. The result can appear correct while pragmatism remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Open/closed principle result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Open/closed principle and must resolve this concrete requirement: DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework. Acceptance evidence covers policy contract, extension, ordering tests, pragmatism, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Open/closed principle implementation answers \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\' without proving policy contract. The result can appear correct while pragmatism remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify policy contract with a focused assertion, state query, log, metric, or reproducible operational check for Open/closed principle.',
        1 => 'Verify extension with a focused assertion, state query, log, metric, or reproducible operational check for Open/closed principle.',
        2 => 'Verify ordering tests with a focused assertion, state query, log, metric, or reproducible operational check for Open/closed principle.',
        3 => 'Verify pragmatism with a focused assertion, state query, log, metric, or reproducible operational check for Open/closed principle.',
      ),
      'verification' => 
      array (
        0 => 'Verify policy contract with a focused assertion, state query, log, metric, or reproducible operational check for Open/closed principle.',
        1 => 'Verify extension with a focused assertion, state query, log, metric, or reproducible operational check for Open/closed principle.',
        2 => 'Verify ordering tests with a focused assertion, state query, log, metric, or reproducible operational check for Open/closed principle.',
        3 => 'Verify pragmatism with a focused assertion, state query, log, metric, or reproducible operational check for Open/closed principle.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Open/closed principle provide when answering \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\'?',
        'answer' => 'Extract a DiscountPolicy contract and compose applicable rules through a small resolver. Add a policy implementation for a genuinely different algorithm and test ordering and conflicts. Keep stable coordination unchanged while avoiding abstraction for trivial, unchanging conditions.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Open/closed principle decisions and evidence must be traced for \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\'?',
        'answer' => 'policy contract: For Open/closed principle, explain policy contract with concrete evidence such as policy, contract and connect that evidence to the decision \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\'. extension: For Open/closed principle, explain extension with concrete evidence such as implement, extension and connect that evidence to the decision \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\'. ordering tests: For Open/closed principle, explain ordering tests with concrete evidence such as test, order and connect that evidence to the decision \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\'. pragmatism: For Open/closed principle, explain pragmatism with concrete evidence such as trivial, simple and connect that evidence to the decision \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Open/closed principle to resolve \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\'?',
        'answer' => 'The team is implementing Open/closed principle and must resolve this concrete requirement: DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework. Acceptance evidence covers policy contract, extension, ordering tests, pragmatism, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Open/closed principle while answering \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\', and which evidence confirms recovery?',
        'answer' => 'The Open/closed principle implementation answers \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\' without proving policy contract. The result can appear correct while pragmatism remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Open/closed principle',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Open/closed principle guarantee with the simplest alternative that could answer \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Open/closed principle, trade off policy contract against implementation complexity and the cost of proving its evidence in production for \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\'.',
          1 => 'For Open/closed principle, trade off extension against implementation complexity and the cost of proving its evidence in production for \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\'.',
          2 => 'For Open/closed principle, trade off ordering tests against implementation complexity and the cost of proving its evidence in production for \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\'.',
          3 => 'For Open/closed principle, trade off pragmatism against implementation complexity and the cost of proving its evidence in production for \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\'.',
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
        'term' => 'policy contract',
        'definition' => 'For Open/closed principle, explain policy contract with concrete evidence such as policy, contract and connect that evidence to the decision \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\'. Evidence vocabulary: policy, contract.',
      ),
      1 => 
      array (
        'term' => 'extension',
        'definition' => 'For Open/closed principle, explain extension with concrete evidence such as implement, extension and connect that evidence to the decision \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\'. Evidence vocabulary: implement, extension.',
      ),
      2 => 
      array (
        'term' => 'ordering tests',
        'definition' => 'For Open/closed principle, explain ordering tests with concrete evidence such as test, order and connect that evidence to the decision \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\'. Evidence vocabulary: test, order.',
      ),
      3 => 
      array (
        'term' => 'pragmatism',
        'definition' => 'For Open/closed principle, explain pragmatism with concrete evidence such as trivial, simple and connect that evidence to the decision \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\'. Evidence vocabulary: trivial, simple.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Open/closed principle provide when answering \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\'?',
        'answer' => 'Extract a DiscountPolicy contract and compose applicable rules through a small resolver. Add a policy implementation for a genuinely different algorithm and test ordering and conflicts. Keep stable coordination unchanged while avoiding abstraction for trivial, unchanging conditions.',
      ),
      1 => 
      array (
        'question' => 'Which Open/closed principle decisions and evidence must be traced for \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\'?',
        'answer' => 'policy contract: For Open/closed principle, explain policy contract with concrete evidence such as policy, contract and connect that evidence to the decision \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\'. extension: For Open/closed principle, explain extension with concrete evidence such as implement, extension and connect that evidence to the decision \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\'. ordering tests: For Open/closed principle, explain ordering tests with concrete evidence such as test, order and connect that evidence to the decision \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\'. pragmatism: For Open/closed principle, explain pragmatism with concrete evidence such as trivial, simple and connect that evidence to the decision \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Open/closed principle to resolve \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\'?',
        'answer' => 'The team is implementing Open/closed principle and must resolve this concrete requirement: DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework. Acceptance evidence covers policy contract, extension, ordering tests, pragmatism, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Open/closed principle while answering \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\', and which evidence confirms recovery?',
        'answer' => 'The Open/closed principle implementation answers \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\' without proving policy contract. The result can appear correct while pragmatism remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Open/closed principle and must resolve this concrete requirement: DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework. Acceptance evidence covers policy contract, extension, ordering tests, pragmatism, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Extract a DiscountPolicy contract and compose applicable rules through a small resolver. Add a policy implementation for a genuinely different algorithm and test ordering and conflicts.',
        'constraints' => 'The Open/closed principle implementation answers \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\' without proving policy contract. The result can appear correct while pragmatism remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Open/closed principle implementation answers \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\' without proving policy contract. The result can appear correct while pragmatism remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Open/closed principle guarantee no longer holds for the scenario.',
        'prevention' => 'Verify policy contract with a focused assertion, state query, log, metric, or reproducible operational check for Open/closed principle.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify pragmatism with a focused assertion, state query, log, metric, or reproducible operational check for Open/closed principle.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Open/closed principle when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Open/closed principle when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify policy contract with a focused assertion, state query, log, metric, or reproducible operational check for Open/closed principle.',
      1 => 'Verify extension with a focused assertion, state query, log, metric, or reproducible operational check for Open/closed principle.',
      2 => 'Verify ordering tests with a focused assertion, state query, log, metric, or reproducible operational check for Open/closed principle.',
      3 => 'Verify pragmatism with a focused assertion, state query, log, metric, or reproducible operational check for Open/closed principle.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'policy contract',
      'description' => 'For Open/closed principle, explain policy contract with concrete evidence such as policy, contract and connect that evidence to the decision \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\'.',
      'terms' => 
      array (
        0 => 'policy',
        1 => 'contract',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'policy',
        ),
        1 => 
        array (
          0 => 'contract',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'extension',
      'description' => 'For Open/closed principle, explain extension with concrete evidence such as implement, extension and connect that evidence to the decision \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\'.',
      'terms' => 
      array (
        0 => 'implement',
        1 => 'extension',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'implement',
        ),
        1 => 
        array (
          0 => 'extension',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'ordering tests',
      'description' => 'For Open/closed principle, explain ordering tests with concrete evidence such as test, order and connect that evidence to the decision \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\'.',
      'terms' => 
      array (
        0 => 'test',
        1 => 'order',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'test',
        ),
        1 => 
        array (
          0 => 'order',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'pragmatism',
      'description' => 'For Open/closed principle, explain pragmatism with concrete evidence such as trivial, simple and connect that evidence to the decision \'DiscountService is edited for every campaign. Apply OCP without introducing an unnecessary plugin framework.\'.',
      'terms' => 
      array (
        0 => 'trivial',
        1 => 'simple',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'trivial',
        ),
        1 => 
        array (
          0 => 'simple',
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
