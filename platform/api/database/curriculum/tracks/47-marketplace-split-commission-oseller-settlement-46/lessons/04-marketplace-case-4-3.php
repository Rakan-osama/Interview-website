<?php

return array (
  'legacyKey' => '46-3',
  'slug' => 'marketplace-case-4-3',
  'title' => 'Marketplace · Case 4',
  'position' => 3,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Marketplace · Case 4, apply it to the decision \'What happens when a buyer refund arrives after the seller was paid?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Use the original split allocation. Create linked refund and correction operations.

The core idea
Apply seller recovery or reserve policy.

Treat Marketplace · Case 4 as a contract at the boundary raised by this question: What happens when a buyer refund arrives after the seller was paid? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Marketplace · Case 4 from the scenario input through the decision point to the result for \'What happens when a buyer refund arrives after the seller was paid?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Marketplace · Case 4 and must resolve this concrete requirement: What happens when a buyer refund arrives after the seller was paid? Acceptance evidence covers Use the original split allocation, Create linked refund and correction operations, Apply seller recovery or reserve policy, Reconcile and preserve the posted history, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Marketplace · Case 4 decision answers \'What happens when a buyer refund arrives after the seller was paid?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Marketplace · Case 4 implementation answers \'What happens when a buyer refund arrives after the seller was paid?\' without proving Use the original split allocation. The result can appear correct while Reconcile and preserve the posted history remains unverified, leaving the exact failure named by the question undetected.

Correct the Marketplace · Case 4 design for \'What happens when a buyer refund arrives after the seller was paid?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Marketplace · Case 4 for \'What happens when a buyer refund arrives after the seller was paid?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Use the original split allocation. Create linked refund and correction operations.',
    'practical_example' => 'The team is implementing Marketplace · Case 4 and must resolve this concrete requirement: What happens when a buyer refund arrives after the seller was paid? Acceptance evidence covers Use the original split allocation, Create linked refund and correction operations, Apply seller recovery or reserve policy, Reconcile and preserve the posted history, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'What happens when a buyer refund arrives after the seller was paid? Answer requirements: address Use the original split allocation; Create linked refund and correction operations; Apply seller recovery or reserve policy; Reconcile and preserve the posted history. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Use the original split allocation. Create linked refund and correction operations. Apply seller recovery or reserve policy. Use the original split allocation. Create linked refund and correction operations. The main failure to prevent is: The Marketplace · Case 4 implementation answers \'What happens when a buyer refund arrives after the seller was paid?\' without proving Use the original split allocation. The result can appear correct while Reconcile and preserve the posted history remains unverified, leaving the exact failure named by the question undetected. Verify Use the original split allocation with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 4.',
    'code' => NULL,
    'reference_solution' => 'Use the original split allocation. Create linked refund and correction operations. Apply seller recovery or reserve policy. Use the original split allocation. Create linked refund and correction operations. The main failure to prevent is: The Marketplace · Case 4 implementation answers \'What happens when a buyer refund arrives after the seller was paid?\' without proving Use the original split allocation. The result can appear correct while Reconcile and preserve the posted history remains unverified, leaving the exact failure named by the question undetected. Verify Use the original split allocation with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 4.',
    'common_mistake' => 'The Marketplace · Case 4 implementation answers \'What happens when a buyer refund arrives after the seller was paid?\' without proving Use the original split allocation. The result can appear correct while Reconcile and preserve the posted history remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Marketplace · Case 4 implementation answers \'What happens when a buyer refund arrives after the seller was paid?\' without proving Use the original split allocation. The result can appear correct while Reconcile and preserve the posted history remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'marketplace',
      1 => 'case',
      2 => 'original',
      3 => 'split',
      4 => 'linked',
      5 => 'correction',
      6 => 'recovery',
      7 => 'reserve',
      8 => 'policy',
      9 => 'reconcile',
      10 => 'history',
    ),
    'brief' => 'Use the original split allocation. Create linked refund and correction operations.',
    'definition' => 'Use the original split allocation. Create linked refund and correction operations. Apply seller recovery or reserve policy.',
    'overview' => 
    array (
      'summary' => 'Use the original split allocation. Create linked refund and correction operations.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'What happens when a buyer refund arrives after the seller was paid?\' can violate the Marketplace · Case 4 guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Marketplace · Case 4, apply it to the decision \'What happens when a buyer refund arrives after the seller was paid?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Marketplace · Case 4 guarantees for \'What happens when a buyer refund arrives after the seller was paid?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'Use the original split allocation',
        'explanation' => 'For Marketplace · Case 4, explain Use the original split allocation with concrete evidence such as original, split and connect that evidence to the decision \'What happens when a buyer refund arrives after the seller was paid?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'Create linked refund and correction operations',
        'explanation' => 'For Marketplace · Case 4, explain Create linked refund and correction operations with concrete evidence such as linked, correction and connect that evidence to the decision \'What happens when a buyer refund arrives after the seller was paid?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'Apply seller recovery or reserve policy',
        'explanation' => 'For Marketplace · Case 4, explain Apply seller recovery or reserve policy with concrete evidence such as recovery, reserve, policy and connect that evidence to the decision \'What happens when a buyer refund arrives after the seller was paid?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'Reconcile and preserve the posted history',
        'explanation' => 'For Marketplace · Case 4, explain Reconcile and preserve the posted history with concrete evidence such as reconcile, history and connect that evidence to the decision \'What happens when a buyer refund arrives after the seller was paid?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'What happens when a buyer refund arrives after the seller was paid?\', locate the first state or assumption that can violate the Marketplace · Case 4 guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Apply seller recovery or reserve policy.',
          1 => 'Treat Marketplace · Case 4 as a contract at the boundary raised by this question: What happens when a buyer refund arrives after the seller was paid? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Marketplace · Case 4 from the scenario input through the decision point to the result for \'What happens when a buyer refund arrives after the seller was paid?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'Use the original split allocation: For Marketplace · Case 4, explain Use the original split allocation with concrete evidence such as original, split and connect that evidence to the decision \'What happens when a buyer refund arrives after the seller was paid?\'.',
          1 => 'Create linked refund and correction operations: For Marketplace · Case 4, explain Create linked refund and correction operations with concrete evidence such as linked, correction and connect that evidence to the decision \'What happens when a buyer refund arrives after the seller was paid?\'.',
          2 => 'Apply seller recovery or reserve policy: For Marketplace · Case 4, explain Apply seller recovery or reserve policy with concrete evidence such as recovery, reserve, policy and connect that evidence to the decision \'What happens when a buyer refund arrives after the seller was paid?\'.',
          3 => 'Reconcile and preserve the posted history: For Marketplace · Case 4, explain Reconcile and preserve the posted history with concrete evidence such as reconcile, history and connect that evidence to the decision \'What happens when a buyer refund arrives after the seller was paid?\'.',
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
          0 => 'The team is implementing Marketplace · Case 4 and must resolve this concrete requirement: What happens when a buyer refund arrives after the seller was paid? Acceptance evidence covers Use the original split allocation, Create linked refund and correction operations, Apply seller recovery or reserve policy, Reconcile and preserve the posted history, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Marketplace · Case 4 decision answers \'What happens when a buyer refund arrives after the seller was paid?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'What happens when a buyer refund arrives after the seller was paid?\'.',
          1 => 'Decision: apply the Marketplace · Case 4 rule at the component that owns the invariant.',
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
          0 => 'The Marketplace · Case 4 implementation answers \'What happens when a buyer refund arrives after the seller was paid?\' without proving Use the original split allocation. The result can appear correct while Reconcile and preserve the posted history remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Marketplace · Case 4 design for \'What happens when a buyer refund arrives after the seller was paid?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Marketplace · Case 4 for \'What happens when a buyer refund arrives after the seller was paid?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify Use the original split allocation with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 4.',
          1 => 'Verify Create linked refund and correction operations with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 4.',
          2 => 'Verify Apply seller recovery or reserve policy with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 4.',
          3 => 'Verify Reconcile and preserve the posted history with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 4.',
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
        'title' => 'Use the original split allocation',
        'description' => 'For Marketplace · Case 4, explain Use the original split allocation with concrete evidence such as original, split and connect that evidence to the decision \'What happens when a buyer refund arrives after the seller was paid?\'.',
      ),
      1 => 
      array (
        'title' => 'Create linked refund and correction operations',
        'description' => 'For Marketplace · Case 4, explain Create linked refund and correction operations with concrete evidence such as linked, correction and connect that evidence to the decision \'What happens when a buyer refund arrives after the seller was paid?\'.',
      ),
      2 => 
      array (
        'title' => 'Apply seller recovery or reserve policy',
        'description' => 'For Marketplace · Case 4, explain Apply seller recovery or reserve policy with concrete evidence such as recovery, reserve, policy and connect that evidence to the decision \'What happens when a buyer refund arrives after the seller was paid?\'.',
      ),
      3 => 
      array (
        'title' => 'Reconcile and preserve the posted history',
        'description' => 'For Marketplace · Case 4, explain Reconcile and preserve the posted history with concrete evidence such as reconcile, history and connect that evidence to the decision \'What happens when a buyer refund arrives after the seller was paid?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Marketplace · Case 4 decision',
      'scenario' => 'The team is implementing Marketplace · Case 4 and must resolve this concrete requirement: What happens when a buyer refund arrives after the seller was paid? Acceptance evidence covers Use the original split allocation, Create linked refund and correction operations, Apply seller recovery or reserve policy, Reconcile and preserve the posted history, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'What happens when a buyer refund arrives after the seller was paid?',
      'decision' => 'Use the original split allocation. Create linked refund and correction operations.',
      'outcome' => 'An observable result that satisfies the Marketplace · Case 4 guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Marketplace · Case 4 design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Marketplace · Case 4 worked artifact',
        'purpose' => 'Inspect how the Marketplace · Case 4 decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Marketplace · Case 4 decision must protect.',
        ),
        'content' => 'Decision: Marketplace · Case 4
Question: What happens when a buyer refund arrives after the seller was paid?
Required guarantee: Use the original split allocation. Create linked refund and correction operations.
Failure to prevent: The Marketplace · Case 4 implementation answers \'What happens when a buyer refund arrives after the seller was paid?\' without proving Use the original split allocation. The result can appear correct while Reconcile and preserve the posted history remains unverified, leaving the exact failure named by the question undetected.
Evidence: Use the original split allocation; Create linked refund and correction operations; Apply seller recovery or reserve policy; Reconcile and preserve the posted history',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Marketplace · Case 4.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Marketplace · Case 4 guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Marketplace · Case 4 implementation answers \'What happens when a buyer refund arrives after the seller was paid?\' without proving Use the original split allocation. The result can appear correct while Reconcile and preserve the posted history remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Marketplace · Case 4 result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Marketplace · Case 4 and must resolve this concrete requirement: What happens when a buyer refund arrives after the seller was paid? Acceptance evidence covers Use the original split allocation, Create linked refund and correction operations, Apply seller recovery or reserve policy, Reconcile and preserve the posted history, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Marketplace · Case 4 implementation answers \'What happens when a buyer refund arrives after the seller was paid?\' without proving Use the original split allocation. The result can appear correct while Reconcile and preserve the posted history remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify Use the original split allocation with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 4.',
        1 => 'Verify Create linked refund and correction operations with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 4.',
        2 => 'Verify Apply seller recovery or reserve policy with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 4.',
        3 => 'Verify Reconcile and preserve the posted history with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 4.',
      ),
      'verification' => 
      array (
        0 => 'Verify Use the original split allocation with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 4.',
        1 => 'Verify Create linked refund and correction operations with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 4.',
        2 => 'Verify Apply seller recovery or reserve policy with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 4.',
        3 => 'Verify Reconcile and preserve the posted history with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 4.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Marketplace · Case 4 provide when answering \'What happens when a buyer refund arrives after the seller was paid?\'?',
        'answer' => 'Use the original split allocation. Create linked refund and correction operations. Apply seller recovery or reserve policy.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Marketplace · Case 4 decisions and evidence must be traced for \'What happens when a buyer refund arrives after the seller was paid?\'?',
        'answer' => 'Use the original split allocation: For Marketplace · Case 4, explain Use the original split allocation with concrete evidence such as original, split and connect that evidence to the decision \'What happens when a buyer refund arrives after the seller was paid?\'. Create linked refund and correction operations: For Marketplace · Case 4, explain Create linked refund and correction operations with concrete evidence such as linked, correction and connect that evidence to the decision \'What happens when a buyer refund arrives after the seller was paid?\'. Apply seller recovery or reserve policy: For Marketplace · Case 4, explain Apply seller recovery or reserve policy with concrete evidence such as recovery, reserve, policy and connect that evidence to the decision \'What happens when a buyer refund arrives after the seller was paid?\'. Reconcile and preserve the posted history: For Marketplace · Case 4, explain Reconcile and preserve the posted history with concrete evidence such as reconcile, history and connect that evidence to the decision \'What happens when a buyer refund arrives after the seller was paid?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Marketplace · Case 4 to resolve \'What happens when a buyer refund arrives after the seller was paid?\'?',
        'answer' => 'The team is implementing Marketplace · Case 4 and must resolve this concrete requirement: What happens when a buyer refund arrives after the seller was paid? Acceptance evidence covers Use the original split allocation, Create linked refund and correction operations, Apply seller recovery or reserve policy, Reconcile and preserve the posted history, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Marketplace · Case 4 while answering \'What happens when a buyer refund arrives after the seller was paid?\', and which evidence confirms recovery?',
        'answer' => 'The Marketplace · Case 4 implementation answers \'What happens when a buyer refund arrives after the seller was paid?\' without proving Use the original split allocation. The result can appear correct while Reconcile and preserve the posted history remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Marketplace · Case 4',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Marketplace · Case 4 guarantee with the simplest alternative that could answer \'What happens when a buyer refund arrives after the seller was paid?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Marketplace · Case 4, trade off Use the original split allocation against implementation complexity and the cost of proving its evidence in production for \'What happens when a buyer refund arrives after the seller was paid?\'.',
          1 => 'For Marketplace · Case 4, trade off Create linked refund and correction operations against implementation complexity and the cost of proving its evidence in production for \'What happens when a buyer refund arrives after the seller was paid?\'.',
          2 => 'For Marketplace · Case 4, trade off Apply seller recovery or reserve policy against implementation complexity and the cost of proving its evidence in production for \'What happens when a buyer refund arrives after the seller was paid?\'.',
          3 => 'For Marketplace · Case 4, trade off Reconcile and preserve the posted history against implementation complexity and the cost of proving its evidence in production for \'What happens when a buyer refund arrives after the seller was paid?\'.',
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
        'term' => 'Use the original split allocation',
        'definition' => 'For Marketplace · Case 4, explain Use the original split allocation with concrete evidence such as original, split and connect that evidence to the decision \'What happens when a buyer refund arrives after the seller was paid?\'. Evidence vocabulary: original, split.',
      ),
      1 => 
      array (
        'term' => 'Create linked refund and correction operations',
        'definition' => 'For Marketplace · Case 4, explain Create linked refund and correction operations with concrete evidence such as linked, correction and connect that evidence to the decision \'What happens when a buyer refund arrives after the seller was paid?\'. Evidence vocabulary: linked, correction.',
      ),
      2 => 
      array (
        'term' => 'Apply seller recovery or reserve policy',
        'definition' => 'For Marketplace · Case 4, explain Apply seller recovery or reserve policy with concrete evidence such as recovery, reserve, policy and connect that evidence to the decision \'What happens when a buyer refund arrives after the seller was paid?\'. Evidence vocabulary: recovery, reserve, policy.',
      ),
      3 => 
      array (
        'term' => 'Reconcile and preserve the posted history',
        'definition' => 'For Marketplace · Case 4, explain Reconcile and preserve the posted history with concrete evidence such as reconcile, history and connect that evidence to the decision \'What happens when a buyer refund arrives after the seller was paid?\'. Evidence vocabulary: reconcile, history.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Marketplace · Case 4 provide when answering \'What happens when a buyer refund arrives after the seller was paid?\'?',
        'answer' => 'Use the original split allocation. Create linked refund and correction operations. Apply seller recovery or reserve policy.',
      ),
      1 => 
      array (
        'question' => 'Which Marketplace · Case 4 decisions and evidence must be traced for \'What happens when a buyer refund arrives after the seller was paid?\'?',
        'answer' => 'Use the original split allocation: For Marketplace · Case 4, explain Use the original split allocation with concrete evidence such as original, split and connect that evidence to the decision \'What happens when a buyer refund arrives after the seller was paid?\'. Create linked refund and correction operations: For Marketplace · Case 4, explain Create linked refund and correction operations with concrete evidence such as linked, correction and connect that evidence to the decision \'What happens when a buyer refund arrives after the seller was paid?\'. Apply seller recovery or reserve policy: For Marketplace · Case 4, explain Apply seller recovery or reserve policy with concrete evidence such as recovery, reserve, policy and connect that evidence to the decision \'What happens when a buyer refund arrives after the seller was paid?\'. Reconcile and preserve the posted history: For Marketplace · Case 4, explain Reconcile and preserve the posted history with concrete evidence such as reconcile, history and connect that evidence to the decision \'What happens when a buyer refund arrives after the seller was paid?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Marketplace · Case 4 to resolve \'What happens when a buyer refund arrives after the seller was paid?\'?',
        'answer' => 'The team is implementing Marketplace · Case 4 and must resolve this concrete requirement: What happens when a buyer refund arrives after the seller was paid? Acceptance evidence covers Use the original split allocation, Create linked refund and correction operations, Apply seller recovery or reserve policy, Reconcile and preserve the posted history, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Marketplace · Case 4 while answering \'What happens when a buyer refund arrives after the seller was paid?\', and which evidence confirms recovery?',
        'answer' => 'The Marketplace · Case 4 implementation answers \'What happens when a buyer refund arrives after the seller was paid?\' without proving Use the original split allocation. The result can appear correct while Reconcile and preserve the posted history remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Marketplace · Case 4 and must resolve this concrete requirement: What happens when a buyer refund arrives after the seller was paid? Acceptance evidence covers Use the original split allocation, Create linked refund and correction operations, Apply seller recovery or reserve policy, Reconcile and preserve the posted history, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Use the original split allocation. Create linked refund and correction operations.',
        'constraints' => 'The Marketplace · Case 4 implementation answers \'What happens when a buyer refund arrives after the seller was paid?\' without proving Use the original split allocation. The result can appear correct while Reconcile and preserve the posted history remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Marketplace · Case 4 implementation answers \'What happens when a buyer refund arrives after the seller was paid?\' without proving Use the original split allocation. The result can appear correct while Reconcile and preserve the posted history remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Marketplace · Case 4 guarantee no longer holds for the scenario.',
        'prevention' => 'Verify Use the original split allocation with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 4.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify Reconcile and preserve the posted history with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 4.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Marketplace · Case 4 when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Marketplace · Case 4 when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify Use the original split allocation with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 4.',
      1 => 'Verify Create linked refund and correction operations with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 4.',
      2 => 'Verify Apply seller recovery or reserve policy with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 4.',
      3 => 'Verify Reconcile and preserve the posted history with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 4.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'Use the original split allocation',
      'description' => 'For Marketplace · Case 4, explain Use the original split allocation with concrete evidence such as original, split and connect that evidence to the decision \'What happens when a buyer refund arrives after the seller was paid?\'.',
      'terms' => 
      array (
        0 => 'original',
        1 => 'split',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'original',
        ),
        1 => 
        array (
          0 => 'split',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'Create linked refund and correction operations',
      'description' => 'For Marketplace · Case 4, explain Create linked refund and correction operations with concrete evidence such as linked, correction and connect that evidence to the decision \'What happens when a buyer refund arrives after the seller was paid?\'.',
      'terms' => 
      array (
        0 => 'linked',
        1 => 'correction',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'linked',
        ),
        1 => 
        array (
          0 => 'correction',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'Apply seller recovery or reserve policy',
      'description' => 'For Marketplace · Case 4, explain Apply seller recovery or reserve policy with concrete evidence such as recovery, reserve, policy and connect that evidence to the decision \'What happens when a buyer refund arrives after the seller was paid?\'.',
      'terms' => 
      array (
        0 => 'recovery',
        1 => 'reserve',
        2 => 'policy',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'recovery',
        ),
        1 => 
        array (
          0 => 'reserve',
        ),
        2 => 
        array (
          0 => 'policy',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'Reconcile and preserve the posted history',
      'description' => 'For Marketplace · Case 4, explain Reconcile and preserve the posted history with concrete evidence such as reconcile, history and connect that evidence to the decision \'What happens when a buyer refund arrives after the seller was paid?\'.',
      'terms' => 
      array (
        0 => 'reconcile',
        1 => 'history',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'reconcile',
        ),
        1 => 
        array (
          0 => 'history',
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
