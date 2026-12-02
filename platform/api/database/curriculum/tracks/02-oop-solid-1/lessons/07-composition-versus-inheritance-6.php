<?php

return array (
  'legacyKey' => '1-6',
  'slug' => 'composition-versus-inheritance-6',
  'title' => 'Composition versus inheritance',
  'position' => 6,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Composition versus inheritance, apply it to the decision \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Prefer composing a DiscountPolicy or customer tier value when pricing varies independently from identity. Use inheritance only with a valid substitutable relationship and stable behavior.

The core idea
Inject policies, test tier transitions and avoid a subclass for every combination of features.

Treat Composition versus inheritance as a contract at the boundary raised by this question: A PremiumUser extends User only to change discount logic. What are the design alternatives? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Composition versus inheritance from the scenario input through the decision point to the result for \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Composition versus inheritance and must resolve this concrete requirement: A PremiumUser extends User only to change discount logic. What are the design alternatives? Acceptance evidence covers composition, is-a, independent variation, tests, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Composition versus inheritance decision answers \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Composition versus inheritance implementation answers \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\' without proving composition. The result can appear correct while tests remains unverified, leaving the exact failure named by the question undetected.

Correct the Composition versus inheritance design for \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Composition versus inheritance for \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Prefer composing a DiscountPolicy or customer tier value when pricing varies independently from identity. Use inheritance only with a valid substitutable relationship and stable behavior.',
    'practical_example' => 'The team is implementing Composition versus inheritance and must resolve this concrete requirement: A PremiumUser extends User only to change discount logic. What are the design alternatives? Acceptance evidence covers composition, is-a, independent variation, tests, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'A PremiumUser extends User only to change discount logic. What are the design alternatives? Answer requirements: address composition; is-a; independent variation; tests. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Prefer composing a DiscountPolicy or customer tier value when pricing varies independently from identity. Use inheritance only with a valid substitutable relationship and stable behavior. Inject policies, test tier transitions and avoid a subclass for every combination of features. Prefer composing a DiscountPolicy or customer tier value when pricing varies independently from identity. Use inheritance only with a valid substitutable relationship and stable behavior. The main failure to prevent is: The Composition versus inheritance implementation answers \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\' without proving composition. The result can appear correct while tests remains unverified, leaving the exact failure named by the question undetected. Verify composition with a focused assertion, state query, log, metric, or reproducible operational check for Composition versus inheritance.',
    'code' => NULL,
    'reference_solution' => 'Prefer composing a DiscountPolicy or customer tier value when pricing varies independently from identity. Use inheritance only with a valid substitutable relationship and stable behavior. Inject policies, test tier transitions and avoid a subclass for every combination of features. Prefer composing a DiscountPolicy or customer tier value when pricing varies independently from identity. Use inheritance only with a valid substitutable relationship and stable behavior. The main failure to prevent is: The Composition versus inheritance implementation answers \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\' without proving composition. The result can appear correct while tests remains unverified, leaving the exact failure named by the question undetected. Verify composition with a focused assertion, state query, log, metric, or reproducible operational check for Composition versus inheritance.',
    'common_mistake' => 'The Composition versus inheritance implementation answers \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\' without proving composition. The result can appear correct while tests remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Composition versus inheritance implementation answers \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\' without proving composition. The result can appear correct while tests remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'composition',
      1 => 'versus',
      2 => 'inheritance',
      3 => 'compos',
      4 => 'policy',
      5 => 'is-a',
      6 => 'substitut',
      7 => 'independent',
      8 => 'tier',
      9 => 'test',
    ),
    'brief' => 'Prefer composing a DiscountPolicy or customer tier value when pricing varies independently from identity. Use inheritance only with a valid substitutable relationship and stable behavior.',
    'definition' => 'Prefer composing a DiscountPolicy or customer tier value when pricing varies independently from identity. Use inheritance only with a valid substitutable relationship and stable behavior. Inject policies, test tier transitions and avoid a subclass for every combination of features.',
    'overview' => 
    array (
      'summary' => 'Prefer composing a DiscountPolicy or customer tier value when pricing varies independently from identity. Use inheritance only with a valid substitutable relationship and stable behavior.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\' can violate the Composition versus inheritance guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Composition versus inheritance, apply it to the decision \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Composition versus inheritance guarantees for \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'composition',
        'explanation' => 'For Composition versus inheritance, explain composition with concrete evidence such as compos, policy and connect that evidence to the decision \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'is-a',
        'explanation' => 'For Composition versus inheritance, explain is-a with concrete evidence such as is-a, substitut and connect that evidence to the decision \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'independent variation',
        'explanation' => 'For Composition versus inheritance, explain independent variation with concrete evidence such as independent, tier and connect that evidence to the decision \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'tests',
        'explanation' => 'For Composition versus inheritance, explain tests with concrete evidence such as test and connect that evidence to the decision \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\', locate the first state or assumption that can violate the Composition versus inheritance guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Inject policies, test tier transitions and avoid a subclass for every combination of features.',
          1 => 'Treat Composition versus inheritance as a contract at the boundary raised by this question: A PremiumUser extends User only to change discount logic. What are the design alternatives? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Composition versus inheritance from the scenario input through the decision point to the result for \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'composition: For Composition versus inheritance, explain composition with concrete evidence such as compos, policy and connect that evidence to the decision \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\'.',
          1 => 'is-a: For Composition versus inheritance, explain is-a with concrete evidence such as is-a, substitut and connect that evidence to the decision \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\'.',
          2 => 'independent variation: For Composition versus inheritance, explain independent variation with concrete evidence such as independent, tier and connect that evidence to the decision \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\'.',
          3 => 'tests: For Composition versus inheritance, explain tests with concrete evidence such as test and connect that evidence to the decision \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\'.',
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
          0 => 'The team is implementing Composition versus inheritance and must resolve this concrete requirement: A PremiumUser extends User only to change discount logic. What are the design alternatives? Acceptance evidence covers composition, is-a, independent variation, tests, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Composition versus inheritance decision answers \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\'.',
          1 => 'Decision: apply the Composition versus inheritance rule at the component that owns the invariant.',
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
          0 => 'The Composition versus inheritance implementation answers \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\' without proving composition. The result can appear correct while tests remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Composition versus inheritance design for \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Composition versus inheritance for \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify composition with a focused assertion, state query, log, metric, or reproducible operational check for Composition versus inheritance.',
          1 => 'Verify is-a with a focused assertion, state query, log, metric, or reproducible operational check for Composition versus inheritance.',
          2 => 'Verify independent variation with a focused assertion, state query, log, metric, or reproducible operational check for Composition versus inheritance.',
          3 => 'Verify tests with a focused assertion, state query, log, metric, or reproducible operational check for Composition versus inheritance.',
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
        'title' => 'composition',
        'description' => 'For Composition versus inheritance, explain composition with concrete evidence such as compos, policy and connect that evidence to the decision \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\'.',
      ),
      1 => 
      array (
        'title' => 'is-a',
        'description' => 'For Composition versus inheritance, explain is-a with concrete evidence such as is-a, substitut and connect that evidence to the decision \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\'.',
      ),
      2 => 
      array (
        'title' => 'independent variation',
        'description' => 'For Composition versus inheritance, explain independent variation with concrete evidence such as independent, tier and connect that evidence to the decision \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\'.',
      ),
      3 => 
      array (
        'title' => 'tests',
        'description' => 'For Composition versus inheritance, explain tests with concrete evidence such as test and connect that evidence to the decision \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Composition versus inheritance decision',
      'scenario' => 'The team is implementing Composition versus inheritance and must resolve this concrete requirement: A PremiumUser extends User only to change discount logic. What are the design alternatives? Acceptance evidence covers composition, is-a, independent variation, tests, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'A PremiumUser extends User only to change discount logic. What are the design alternatives?',
      'decision' => 'Prefer composing a DiscountPolicy or customer tier value when pricing varies independently from identity. Use inheritance only with a valid substitutable relationship and stable behavior.',
      'outcome' => 'An observable result that satisfies the Composition versus inheritance guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Composition versus inheritance design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Composition versus inheritance worked artifact',
        'purpose' => 'Inspect how the Composition versus inheritance decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Composition versus inheritance decision must protect.',
        ),
        'content' => 'Decision: Composition versus inheritance
Question: A PremiumUser extends User only to change discount logic. What are the design alternatives?
Required guarantee: Prefer composing a DiscountPolicy or customer tier value when pricing varies independently from identity. Use inheritance only with a valid substitutable relationship and stable behavior.
Failure to prevent: The Composition versus inheritance implementation answers \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\' without proving composition. The result can appear correct while tests remains unverified, leaving the exact failure named by the question undetected.
Evidence: composition; is-a; independent variation; tests',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Composition versus inheritance.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Composition versus inheritance guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Composition versus inheritance implementation answers \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\' without proving composition. The result can appear correct while tests remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Composition versus inheritance result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Composition versus inheritance and must resolve this concrete requirement: A PremiumUser extends User only to change discount logic. What are the design alternatives? Acceptance evidence covers composition, is-a, independent variation, tests, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Composition versus inheritance implementation answers \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\' without proving composition. The result can appear correct while tests remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify composition with a focused assertion, state query, log, metric, or reproducible operational check for Composition versus inheritance.',
        1 => 'Verify is-a with a focused assertion, state query, log, metric, or reproducible operational check for Composition versus inheritance.',
        2 => 'Verify independent variation with a focused assertion, state query, log, metric, or reproducible operational check for Composition versus inheritance.',
        3 => 'Verify tests with a focused assertion, state query, log, metric, or reproducible operational check for Composition versus inheritance.',
      ),
      'verification' => 
      array (
        0 => 'Verify composition with a focused assertion, state query, log, metric, or reproducible operational check for Composition versus inheritance.',
        1 => 'Verify is-a with a focused assertion, state query, log, metric, or reproducible operational check for Composition versus inheritance.',
        2 => 'Verify independent variation with a focused assertion, state query, log, metric, or reproducible operational check for Composition versus inheritance.',
        3 => 'Verify tests with a focused assertion, state query, log, metric, or reproducible operational check for Composition versus inheritance.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Composition versus inheritance provide when answering \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\'?',
        'answer' => 'Prefer composing a DiscountPolicy or customer tier value when pricing varies independently from identity. Use inheritance only with a valid substitutable relationship and stable behavior. Inject policies, test tier transitions and avoid a subclass for every combination of features.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Composition versus inheritance decisions and evidence must be traced for \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\'?',
        'answer' => 'composition: For Composition versus inheritance, explain composition with concrete evidence such as compos, policy and connect that evidence to the decision \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\'. is-a: For Composition versus inheritance, explain is-a with concrete evidence such as is-a, substitut and connect that evidence to the decision \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\'. independent variation: For Composition versus inheritance, explain independent variation with concrete evidence such as independent, tier and connect that evidence to the decision \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\'. tests: For Composition versus inheritance, explain tests with concrete evidence such as test and connect that evidence to the decision \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Composition versus inheritance to resolve \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\'?',
        'answer' => 'The team is implementing Composition versus inheritance and must resolve this concrete requirement: A PremiumUser extends User only to change discount logic. What are the design alternatives? Acceptance evidence covers composition, is-a, independent variation, tests, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Composition versus inheritance while answering \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\', and which evidence confirms recovery?',
        'answer' => 'The Composition versus inheritance implementation answers \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\' without proving composition. The result can appear correct while tests remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Composition versus inheritance',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Composition versus inheritance guarantee with the simplest alternative that could answer \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Composition versus inheritance, trade off composition against implementation complexity and the cost of proving its evidence in production for \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\'.',
          1 => 'For Composition versus inheritance, trade off is-a against implementation complexity and the cost of proving its evidence in production for \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\'.',
          2 => 'For Composition versus inheritance, trade off independent variation against implementation complexity and the cost of proving its evidence in production for \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\'.',
          3 => 'For Composition versus inheritance, trade off tests against implementation complexity and the cost of proving its evidence in production for \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\'.',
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
        'term' => 'composition',
        'definition' => 'For Composition versus inheritance, explain composition with concrete evidence such as compos, policy and connect that evidence to the decision \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\'. Evidence vocabulary: compos, policy.',
      ),
      1 => 
      array (
        'term' => 'is-a',
        'definition' => 'For Composition versus inheritance, explain is-a with concrete evidence such as is-a, substitut and connect that evidence to the decision \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\'. Evidence vocabulary: is-a, substitut.',
      ),
      2 => 
      array (
        'term' => 'independent variation',
        'definition' => 'For Composition versus inheritance, explain independent variation with concrete evidence such as independent, tier and connect that evidence to the decision \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\'. Evidence vocabulary: independent, tier.',
      ),
      3 => 
      array (
        'term' => 'tests',
        'definition' => 'For Composition versus inheritance, explain tests with concrete evidence such as test and connect that evidence to the decision \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\'. Evidence vocabulary: test.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Composition versus inheritance provide when answering \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\'?',
        'answer' => 'Prefer composing a DiscountPolicy or customer tier value when pricing varies independently from identity. Use inheritance only with a valid substitutable relationship and stable behavior. Inject policies, test tier transitions and avoid a subclass for every combination of features.',
      ),
      1 => 
      array (
        'question' => 'Which Composition versus inheritance decisions and evidence must be traced for \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\'?',
        'answer' => 'composition: For Composition versus inheritance, explain composition with concrete evidence such as compos, policy and connect that evidence to the decision \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\'. is-a: For Composition versus inheritance, explain is-a with concrete evidence such as is-a, substitut and connect that evidence to the decision \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\'. independent variation: For Composition versus inheritance, explain independent variation with concrete evidence such as independent, tier and connect that evidence to the decision \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\'. tests: For Composition versus inheritance, explain tests with concrete evidence such as test and connect that evidence to the decision \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Composition versus inheritance to resolve \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\'?',
        'answer' => 'The team is implementing Composition versus inheritance and must resolve this concrete requirement: A PremiumUser extends User only to change discount logic. What are the design alternatives? Acceptance evidence covers composition, is-a, independent variation, tests, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Composition versus inheritance while answering \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\', and which evidence confirms recovery?',
        'answer' => 'The Composition versus inheritance implementation answers \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\' without proving composition. The result can appear correct while tests remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Composition versus inheritance and must resolve this concrete requirement: A PremiumUser extends User only to change discount logic. What are the design alternatives? Acceptance evidence covers composition, is-a, independent variation, tests, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Prefer composing a DiscountPolicy or customer tier value when pricing varies independently from identity. Use inheritance only with a valid substitutable relationship and stable behavior.',
        'constraints' => 'The Composition versus inheritance implementation answers \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\' without proving composition. The result can appear correct while tests remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Composition versus inheritance implementation answers \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\' without proving composition. The result can appear correct while tests remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Composition versus inheritance guarantee no longer holds for the scenario.',
        'prevention' => 'Verify composition with a focused assertion, state query, log, metric, or reproducible operational check for Composition versus inheritance.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify tests with a focused assertion, state query, log, metric, or reproducible operational check for Composition versus inheritance.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Composition versus inheritance when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Composition versus inheritance when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify composition with a focused assertion, state query, log, metric, or reproducible operational check for Composition versus inheritance.',
      1 => 'Verify is-a with a focused assertion, state query, log, metric, or reproducible operational check for Composition versus inheritance.',
      2 => 'Verify independent variation with a focused assertion, state query, log, metric, or reproducible operational check for Composition versus inheritance.',
      3 => 'Verify tests with a focused assertion, state query, log, metric, or reproducible operational check for Composition versus inheritance.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'composition',
      'description' => 'For Composition versus inheritance, explain composition with concrete evidence such as compos, policy and connect that evidence to the decision \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\'.',
      'terms' => 
      array (
        0 => 'compos',
        1 => 'policy',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'compos',
        ),
        1 => 
        array (
          0 => 'policy',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'is-a',
      'description' => 'For Composition versus inheritance, explain is-a with concrete evidence such as is-a, substitut and connect that evidence to the decision \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\'.',
      'terms' => 
      array (
        0 => 'is-a',
        1 => 'substitut',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'is-a',
        ),
        1 => 
        array (
          0 => 'substitut',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'independent variation',
      'description' => 'For Composition versus inheritance, explain independent variation with concrete evidence such as independent, tier and connect that evidence to the decision \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\'.',
      'terms' => 
      array (
        0 => 'independent',
        1 => 'tier',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'independent',
        ),
        1 => 
        array (
          0 => 'tier',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'tests',
      'description' => 'For Composition versus inheritance, explain tests with concrete evidence such as test and connect that evidence to the decision \'A PremiumUser extends User only to change discount logic. What are the design alternatives?\'.',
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
