<?php

return array (
  'legacyKey' => '38-1',
  'slug' => 'feature-controller-case-2-1',
  'title' => 'Feature Controller · Case 2',
  'position' => 1,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Feature Controller · Case 2, apply it to the decision \'Why can a database transaction not make a payment gateway call atomic?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'The provider is outside the local transaction. Avoid network calls while holding locks.

The core idea
Persist intent and outbox atomically.

Treat Feature Controller · Case 2 as a contract at the boundary raised by this question: Why can a database transaction not make a payment gateway call atomic? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Feature Controller · Case 2 from the scenario input through the decision point to the result for \'Why can a database transaction not make a payment gateway call atomic?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Feature Controller · Case 2 and must resolve this concrete requirement: Why can a database transaction not make a payment gateway call atomic? Acceptance evidence covers The provider is outside the local transaction, Avoid network calls while holding locks, Persist intent and outbox atomically, Resolve unknown outcomes through stable references, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Feature Controller · Case 2 decision answers \'Why can a database transaction not make a payment gateway call atomic?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Feature Controller · Case 2 implementation answers \'Why can a database transaction not make a payment gateway call atomic?\' without proving The provider is outside the local transaction. The result can appear correct while Resolve unknown outcomes through stable references remains unverified, leaving the exact failure named by the question undetected.

Correct the Feature Controller · Case 2 design for \'Why can a database transaction not make a payment gateway call atomic?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Feature Controller · Case 2 for \'Why can a database transaction not make a payment gateway call atomic?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'The provider is outside the local transaction. Avoid network calls while holding locks.',
    'practical_example' => 'The team is implementing Feature Controller · Case 2 and must resolve this concrete requirement: Why can a database transaction not make a payment gateway call atomic? Acceptance evidence covers The provider is outside the local transaction, Avoid network calls while holding locks, Persist intent and outbox atomically, Resolve unknown outcomes through stable references, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'Why can a database transaction not make a payment gateway call atomic? Answer requirements: address The provider is outside the local transaction; Avoid network calls while holding locks; Persist intent and outbox atomically; Resolve unknown outcomes through stable references. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'The provider is outside the local transaction. Avoid network calls while holding locks. Persist intent and outbox atomically. The provider is outside the local transaction. Avoid network calls while holding locks. The main failure to prevent is: The Feature Controller · Case 2 implementation answers \'Why can a database transaction not make a payment gateway call atomic?\' without proving The provider is outside the local transaction. The result can appear correct while Resolve unknown outcomes through stable references remains unverified, leaving the exact failure named by the question undetected. Verify The provider is outside the local transaction with a focused assertion, state query, log, metric, or reproducible operational check for Feature Controller · Case 2.',
    'code' => NULL,
    'reference_solution' => 'The provider is outside the local transaction. Avoid network calls while holding locks. Persist intent and outbox atomically. The provider is outside the local transaction. Avoid network calls while holding locks. The main failure to prevent is: The Feature Controller · Case 2 implementation answers \'Why can a database transaction not make a payment gateway call atomic?\' without proving The provider is outside the local transaction. The result can appear correct while Resolve unknown outcomes through stable references remains unverified, leaving the exact failure named by the question undetected. Verify The provider is outside the local transaction with a focused assertion, state query, log, metric, or reproducible operational check for Feature Controller · Case 2.',
    'common_mistake' => 'The Feature Controller · Case 2 implementation answers \'Why can a database transaction not make a payment gateway call atomic?\' without proving The provider is outside the local transaction. The result can appear correct while Resolve unknown outcomes through stable references remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Feature Controller · Case 2 implementation answers \'Why can a database transaction not make a payment gateway call atomic?\' without proving The provider is outside the local transaction. The result can appear correct while Resolve unknown outcomes through stable references remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'feature',
      1 => 'controller',
      2 => 'case',
      3 => 'external',
      4 => 'provider',
      5 => 'local',
      6 => 'lock',
      7 => 'network',
      8 => 'outbox',
      9 => 'intent',
      10 => 'unknown',
      11 => 'reconcile',
      12 => 'reference',
    ),
    'brief' => 'The provider is outside the local transaction. Avoid network calls while holding locks.',
    'definition' => 'The provider is outside the local transaction. Avoid network calls while holding locks. Persist intent and outbox atomically.',
    'overview' => 
    array (
      'summary' => 'The provider is outside the local transaction. Avoid network calls while holding locks.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'Why can a database transaction not make a payment gateway call atomic?\' can violate the Feature Controller · Case 2 guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Feature Controller · Case 2, apply it to the decision \'Why can a database transaction not make a payment gateway call atomic?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Feature Controller · Case 2 guarantees for \'Why can a database transaction not make a payment gateway call atomic?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'The provider is outside the local transaction',
        'explanation' => 'For Feature Controller · Case 2, explain The provider is outside the local transaction with concrete evidence such as external, provider, local and connect that evidence to the decision \'Why can a database transaction not make a payment gateway call atomic?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'Avoid network calls while holding locks',
        'explanation' => 'For Feature Controller · Case 2, explain Avoid network calls while holding locks with concrete evidence such as lock, network and connect that evidence to the decision \'Why can a database transaction not make a payment gateway call atomic?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'Persist intent and outbox atomically',
        'explanation' => 'For Feature Controller · Case 2, explain Persist intent and outbox atomically with concrete evidence such as outbox, intent and connect that evidence to the decision \'Why can a database transaction not make a payment gateway call atomic?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'Resolve unknown outcomes through stable references',
        'explanation' => 'For Feature Controller · Case 2, explain Resolve unknown outcomes through stable references with concrete evidence such as unknown, reconcile, reference and connect that evidence to the decision \'Why can a database transaction not make a payment gateway call atomic?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'Why can a database transaction not make a payment gateway call atomic?\', locate the first state or assumption that can violate the Feature Controller · Case 2 guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Persist intent and outbox atomically.',
          1 => 'Treat Feature Controller · Case 2 as a contract at the boundary raised by this question: Why can a database transaction not make a payment gateway call atomic? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Feature Controller · Case 2 from the scenario input through the decision point to the result for \'Why can a database transaction not make a payment gateway call atomic?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'The provider is outside the local transaction: For Feature Controller · Case 2, explain The provider is outside the local transaction with concrete evidence such as external, provider, local and connect that evidence to the decision \'Why can a database transaction not make a payment gateway call atomic?\'.',
          1 => 'Avoid network calls while holding locks: For Feature Controller · Case 2, explain Avoid network calls while holding locks with concrete evidence such as lock, network and connect that evidence to the decision \'Why can a database transaction not make a payment gateway call atomic?\'.',
          2 => 'Persist intent and outbox atomically: For Feature Controller · Case 2, explain Persist intent and outbox atomically with concrete evidence such as outbox, intent and connect that evidence to the decision \'Why can a database transaction not make a payment gateway call atomic?\'.',
          3 => 'Resolve unknown outcomes through stable references: For Feature Controller · Case 2, explain Resolve unknown outcomes through stable references with concrete evidence such as unknown, reconcile, reference and connect that evidence to the decision \'Why can a database transaction not make a payment gateway call atomic?\'.',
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
          0 => 'The team is implementing Feature Controller · Case 2 and must resolve this concrete requirement: Why can a database transaction not make a payment gateway call atomic? Acceptance evidence covers The provider is outside the local transaction, Avoid network calls while holding locks, Persist intent and outbox atomically, Resolve unknown outcomes through stable references, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Feature Controller · Case 2 decision answers \'Why can a database transaction not make a payment gateway call atomic?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'Why can a database transaction not make a payment gateway call atomic?\'.',
          1 => 'Decision: apply the Feature Controller · Case 2 rule at the component that owns the invariant.',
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
          0 => 'The Feature Controller · Case 2 implementation answers \'Why can a database transaction not make a payment gateway call atomic?\' without proving The provider is outside the local transaction. The result can appear correct while Resolve unknown outcomes through stable references remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Feature Controller · Case 2 design for \'Why can a database transaction not make a payment gateway call atomic?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Feature Controller · Case 2 for \'Why can a database transaction not make a payment gateway call atomic?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify The provider is outside the local transaction with a focused assertion, state query, log, metric, or reproducible operational check for Feature Controller · Case 2.',
          1 => 'Verify Avoid network calls while holding locks with a focused assertion, state query, log, metric, or reproducible operational check for Feature Controller · Case 2.',
          2 => 'Verify Persist intent and outbox atomically with a focused assertion, state query, log, metric, or reproducible operational check for Feature Controller · Case 2.',
          3 => 'Verify Resolve unknown outcomes through stable references with a focused assertion, state query, log, metric, or reproducible operational check for Feature Controller · Case 2.',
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
        'title' => 'The provider is outside the local transaction',
        'description' => 'For Feature Controller · Case 2, explain The provider is outside the local transaction with concrete evidence such as external, provider, local and connect that evidence to the decision \'Why can a database transaction not make a payment gateway call atomic?\'.',
      ),
      1 => 
      array (
        'title' => 'Avoid network calls while holding locks',
        'description' => 'For Feature Controller · Case 2, explain Avoid network calls while holding locks with concrete evidence such as lock, network and connect that evidence to the decision \'Why can a database transaction not make a payment gateway call atomic?\'.',
      ),
      2 => 
      array (
        'title' => 'Persist intent and outbox atomically',
        'description' => 'For Feature Controller · Case 2, explain Persist intent and outbox atomically with concrete evidence such as outbox, intent and connect that evidence to the decision \'Why can a database transaction not make a payment gateway call atomic?\'.',
      ),
      3 => 
      array (
        'title' => 'Resolve unknown outcomes through stable references',
        'description' => 'For Feature Controller · Case 2, explain Resolve unknown outcomes through stable references with concrete evidence such as unknown, reconcile, reference and connect that evidence to the decision \'Why can a database transaction not make a payment gateway call atomic?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Feature Controller · Case 2 decision',
      'scenario' => 'The team is implementing Feature Controller · Case 2 and must resolve this concrete requirement: Why can a database transaction not make a payment gateway call atomic? Acceptance evidence covers The provider is outside the local transaction, Avoid network calls while holding locks, Persist intent and outbox atomically, Resolve unknown outcomes through stable references, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'Why can a database transaction not make a payment gateway call atomic?',
      'decision' => 'The provider is outside the local transaction. Avoid network calls while holding locks.',
      'outcome' => 'An observable result that satisfies the Feature Controller · Case 2 guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Feature Controller · Case 2 design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Feature Controller · Case 2 worked artifact',
        'purpose' => 'Inspect how the Feature Controller · Case 2 decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Feature Controller · Case 2 decision must protect.',
        ),
        'content' => 'Decision: Feature Controller · Case 2
Question: Why can a database transaction not make a payment gateway call atomic?
Required guarantee: The provider is outside the local transaction. Avoid network calls while holding locks.
Failure to prevent: The Feature Controller · Case 2 implementation answers \'Why can a database transaction not make a payment gateway call atomic?\' without proving The provider is outside the local transaction. The result can appear correct while Resolve unknown outcomes through stable references remains unverified, leaving the exact failure named by the question undetected.
Evidence: The provider is outside the local transaction; Avoid network calls while holding locks; Persist intent and outbox atomically; Resolve unknown outcomes through stable references',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Feature Controller · Case 2.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Feature Controller · Case 2 guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Feature Controller · Case 2 implementation answers \'Why can a database transaction not make a payment gateway call atomic?\' without proving The provider is outside the local transaction. The result can appear correct while Resolve unknown outcomes through stable references remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Feature Controller · Case 2 result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Feature Controller · Case 2 and must resolve this concrete requirement: Why can a database transaction not make a payment gateway call atomic? Acceptance evidence covers The provider is outside the local transaction, Avoid network calls while holding locks, Persist intent and outbox atomically, Resolve unknown outcomes through stable references, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Feature Controller · Case 2 implementation answers \'Why can a database transaction not make a payment gateway call atomic?\' without proving The provider is outside the local transaction. The result can appear correct while Resolve unknown outcomes through stable references remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify The provider is outside the local transaction with a focused assertion, state query, log, metric, or reproducible operational check for Feature Controller · Case 2.',
        1 => 'Verify Avoid network calls while holding locks with a focused assertion, state query, log, metric, or reproducible operational check for Feature Controller · Case 2.',
        2 => 'Verify Persist intent and outbox atomically with a focused assertion, state query, log, metric, or reproducible operational check for Feature Controller · Case 2.',
        3 => 'Verify Resolve unknown outcomes through stable references with a focused assertion, state query, log, metric, or reproducible operational check for Feature Controller · Case 2.',
      ),
      'verification' => 
      array (
        0 => 'Verify The provider is outside the local transaction with a focused assertion, state query, log, metric, or reproducible operational check for Feature Controller · Case 2.',
        1 => 'Verify Avoid network calls while holding locks with a focused assertion, state query, log, metric, or reproducible operational check for Feature Controller · Case 2.',
        2 => 'Verify Persist intent and outbox atomically with a focused assertion, state query, log, metric, or reproducible operational check for Feature Controller · Case 2.',
        3 => 'Verify Resolve unknown outcomes through stable references with a focused assertion, state query, log, metric, or reproducible operational check for Feature Controller · Case 2.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Feature Controller · Case 2 provide when answering \'Why can a database transaction not make a payment gateway call atomic?\'?',
        'answer' => 'The provider is outside the local transaction. Avoid network calls while holding locks. Persist intent and outbox atomically.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Feature Controller · Case 2 decisions and evidence must be traced for \'Why can a database transaction not make a payment gateway call atomic?\'?',
        'answer' => 'The provider is outside the local transaction: For Feature Controller · Case 2, explain The provider is outside the local transaction with concrete evidence such as external, provider, local and connect that evidence to the decision \'Why can a database transaction not make a payment gateway call atomic?\'. Avoid network calls while holding locks: For Feature Controller · Case 2, explain Avoid network calls while holding locks with concrete evidence such as lock, network and connect that evidence to the decision \'Why can a database transaction not make a payment gateway call atomic?\'. Persist intent and outbox atomically: For Feature Controller · Case 2, explain Persist intent and outbox atomically with concrete evidence such as outbox, intent and connect that evidence to the decision \'Why can a database transaction not make a payment gateway call atomic?\'. Resolve unknown outcomes through stable references: For Feature Controller · Case 2, explain Resolve unknown outcomes through stable references with concrete evidence such as unknown, reconcile, reference and connect that evidence to the decision \'Why can a database transaction not make a payment gateway call atomic?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Feature Controller · Case 2 to resolve \'Why can a database transaction not make a payment gateway call atomic?\'?',
        'answer' => 'The team is implementing Feature Controller · Case 2 and must resolve this concrete requirement: Why can a database transaction not make a payment gateway call atomic? Acceptance evidence covers The provider is outside the local transaction, Avoid network calls while holding locks, Persist intent and outbox atomically, Resolve unknown outcomes through stable references, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Feature Controller · Case 2 while answering \'Why can a database transaction not make a payment gateway call atomic?\', and which evidence confirms recovery?',
        'answer' => 'The Feature Controller · Case 2 implementation answers \'Why can a database transaction not make a payment gateway call atomic?\' without proving The provider is outside the local transaction. The result can appear correct while Resolve unknown outcomes through stable references remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Feature Controller · Case 2',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Feature Controller · Case 2 guarantee with the simplest alternative that could answer \'Why can a database transaction not make a payment gateway call atomic?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Feature Controller · Case 2, trade off The provider is outside the local transaction against implementation complexity and the cost of proving its evidence in production for \'Why can a database transaction not make a payment gateway call atomic?\'.',
          1 => 'For Feature Controller · Case 2, trade off Avoid network calls while holding locks against implementation complexity and the cost of proving its evidence in production for \'Why can a database transaction not make a payment gateway call atomic?\'.',
          2 => 'For Feature Controller · Case 2, trade off Persist intent and outbox atomically against implementation complexity and the cost of proving its evidence in production for \'Why can a database transaction not make a payment gateway call atomic?\'.',
          3 => 'For Feature Controller · Case 2, trade off Resolve unknown outcomes through stable references against implementation complexity and the cost of proving its evidence in production for \'Why can a database transaction not make a payment gateway call atomic?\'.',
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
        'term' => 'The provider is outside the local transaction',
        'definition' => 'For Feature Controller · Case 2, explain The provider is outside the local transaction with concrete evidence such as external, provider, local and connect that evidence to the decision \'Why can a database transaction not make a payment gateway call atomic?\'. Evidence vocabulary: external, provider, local.',
      ),
      1 => 
      array (
        'term' => 'Avoid network calls while holding locks',
        'definition' => 'For Feature Controller · Case 2, explain Avoid network calls while holding locks with concrete evidence such as lock, network and connect that evidence to the decision \'Why can a database transaction not make a payment gateway call atomic?\'. Evidence vocabulary: lock, network.',
      ),
      2 => 
      array (
        'term' => 'Persist intent and outbox atomically',
        'definition' => 'For Feature Controller · Case 2, explain Persist intent and outbox atomically with concrete evidence such as outbox, intent and connect that evidence to the decision \'Why can a database transaction not make a payment gateway call atomic?\'. Evidence vocabulary: outbox, intent.',
      ),
      3 => 
      array (
        'term' => 'Resolve unknown outcomes through stable references',
        'definition' => 'For Feature Controller · Case 2, explain Resolve unknown outcomes through stable references with concrete evidence such as unknown, reconcile, reference and connect that evidence to the decision \'Why can a database transaction not make a payment gateway call atomic?\'. Evidence vocabulary: unknown, reconcile, reference.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Feature Controller · Case 2 provide when answering \'Why can a database transaction not make a payment gateway call atomic?\'?',
        'answer' => 'The provider is outside the local transaction. Avoid network calls while holding locks. Persist intent and outbox atomically.',
      ),
      1 => 
      array (
        'question' => 'Which Feature Controller · Case 2 decisions and evidence must be traced for \'Why can a database transaction not make a payment gateway call atomic?\'?',
        'answer' => 'The provider is outside the local transaction: For Feature Controller · Case 2, explain The provider is outside the local transaction with concrete evidence such as external, provider, local and connect that evidence to the decision \'Why can a database transaction not make a payment gateway call atomic?\'. Avoid network calls while holding locks: For Feature Controller · Case 2, explain Avoid network calls while holding locks with concrete evidence such as lock, network and connect that evidence to the decision \'Why can a database transaction not make a payment gateway call atomic?\'. Persist intent and outbox atomically: For Feature Controller · Case 2, explain Persist intent and outbox atomically with concrete evidence such as outbox, intent and connect that evidence to the decision \'Why can a database transaction not make a payment gateway call atomic?\'. Resolve unknown outcomes through stable references: For Feature Controller · Case 2, explain Resolve unknown outcomes through stable references with concrete evidence such as unknown, reconcile, reference and connect that evidence to the decision \'Why can a database transaction not make a payment gateway call atomic?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Feature Controller · Case 2 to resolve \'Why can a database transaction not make a payment gateway call atomic?\'?',
        'answer' => 'The team is implementing Feature Controller · Case 2 and must resolve this concrete requirement: Why can a database transaction not make a payment gateway call atomic? Acceptance evidence covers The provider is outside the local transaction, Avoid network calls while holding locks, Persist intent and outbox atomically, Resolve unknown outcomes through stable references, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Feature Controller · Case 2 while answering \'Why can a database transaction not make a payment gateway call atomic?\', and which evidence confirms recovery?',
        'answer' => 'The Feature Controller · Case 2 implementation answers \'Why can a database transaction not make a payment gateway call atomic?\' without proving The provider is outside the local transaction. The result can appear correct while Resolve unknown outcomes through stable references remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Feature Controller · Case 2 and must resolve this concrete requirement: Why can a database transaction not make a payment gateway call atomic? Acceptance evidence covers The provider is outside the local transaction, Avoid network calls while holding locks, Persist intent and outbox atomically, Resolve unknown outcomes through stable references, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'The provider is outside the local transaction. Avoid network calls while holding locks.',
        'constraints' => 'The Feature Controller · Case 2 implementation answers \'Why can a database transaction not make a payment gateway call atomic?\' without proving The provider is outside the local transaction. The result can appear correct while Resolve unknown outcomes through stable references remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Feature Controller · Case 2 implementation answers \'Why can a database transaction not make a payment gateway call atomic?\' without proving The provider is outside the local transaction. The result can appear correct while Resolve unknown outcomes through stable references remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Feature Controller · Case 2 guarantee no longer holds for the scenario.',
        'prevention' => 'Verify The provider is outside the local transaction with a focused assertion, state query, log, metric, or reproducible operational check for Feature Controller · Case 2.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify Resolve unknown outcomes through stable references with a focused assertion, state query, log, metric, or reproducible operational check for Feature Controller · Case 2.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Feature Controller · Case 2 when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Feature Controller · Case 2 when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify The provider is outside the local transaction with a focused assertion, state query, log, metric, or reproducible operational check for Feature Controller · Case 2.',
      1 => 'Verify Avoid network calls while holding locks with a focused assertion, state query, log, metric, or reproducible operational check for Feature Controller · Case 2.',
      2 => 'Verify Persist intent and outbox atomically with a focused assertion, state query, log, metric, or reproducible operational check for Feature Controller · Case 2.',
      3 => 'Verify Resolve unknown outcomes through stable references with a focused assertion, state query, log, metric, or reproducible operational check for Feature Controller · Case 2.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'The provider is outside the local transaction',
      'description' => 'For Feature Controller · Case 2, explain The provider is outside the local transaction with concrete evidence such as external, provider, local and connect that evidence to the decision \'Why can a database transaction not make a payment gateway call atomic?\'.',
      'terms' => 
      array (
        0 => 'external',
        1 => 'provider',
        2 => 'local',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'external',
        ),
        1 => 
        array (
          0 => 'provider',
        ),
        2 => 
        array (
          0 => 'local',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'Avoid network calls while holding locks',
      'description' => 'For Feature Controller · Case 2, explain Avoid network calls while holding locks with concrete evidence such as lock, network and connect that evidence to the decision \'Why can a database transaction not make a payment gateway call atomic?\'.',
      'terms' => 
      array (
        0 => 'lock',
        1 => 'network',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'lock',
        ),
        1 => 
        array (
          0 => 'network',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'Persist intent and outbox atomically',
      'description' => 'For Feature Controller · Case 2, explain Persist intent and outbox atomically with concrete evidence such as outbox, intent and connect that evidence to the decision \'Why can a database transaction not make a payment gateway call atomic?\'.',
      'terms' => 
      array (
        0 => 'outbox',
        1 => 'intent',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'outbox',
        ),
        1 => 
        array (
          0 => 'intent',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'Resolve unknown outcomes through stable references',
      'description' => 'For Feature Controller · Case 2, explain Resolve unknown outcomes through stable references with concrete evidence such as unknown, reconcile, reference and connect that evidence to the decision \'Why can a database transaction not make a payment gateway call atomic?\'.',
      'terms' => 
      array (
        0 => 'unknown',
        1 => 'reconcile',
        2 => 'reference',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'unknown',
        ),
        1 => 
        array (
          0 => 'reconcile',
        ),
        2 => 
        array (
          0 => 'reference',
        ),
      ),
      'weight' => 1,
    ),
  ),
  'sourceKeys' => 
  array (
    0 => 'redis-docs',
    1 => 'postgresql-docs',
    2 => 'google-sre',
  ),
);
