<?php

return array (
  'legacyKey' => '46-2',
  'slug' => 'marketplace-case-3-2',
  'title' => 'Marketplace · Case 3',
  'position' => 2,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Marketplace · Case 3, apply it to the decision \'How do you stop two settlement workers including the same allocation?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Define allocation identity. Claim it with a database uniqueness constraint.

The core idea
Commit claim and batch item atomically.

Treat Marketplace · Case 3 as a contract at the boundary raised by this question: How do you stop two settlement workers including the same allocation? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Marketplace · Case 3 from the scenario input through the decision point to the result for \'How do you stop two settlement workers including the same allocation?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Marketplace · Case 3 and must resolve this concrete requirement: How do you stop two settlement workers including the same allocation? Acceptance evidence covers Define allocation identity, Claim it with a database uniqueness constraint, Commit claim and batch item atomically, Make replay return the existing claim, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Marketplace · Case 3 decision answers \'How do you stop two settlement workers including the same allocation?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Marketplace · Case 3 implementation answers \'How do you stop two settlement workers including the same allocation?\' without proving Define allocation identity. The result can appear correct while Make replay return the existing claim remains unverified, leaving the exact failure named by the question undetected.

Correct the Marketplace · Case 3 design for \'How do you stop two settlement workers including the same allocation?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Marketplace · Case 3 for \'How do you stop two settlement workers including the same allocation?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Define allocation identity. Claim it with a database uniqueness constraint.',
    'practical_example' => 'The team is implementing Marketplace · Case 3 and must resolve this concrete requirement: How do you stop two settlement workers including the same allocation? Acceptance evidence covers Define allocation identity, Claim it with a database uniqueness constraint, Commit claim and batch item atomically, Make replay return the existing claim, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'How do you stop two settlement workers including the same allocation? Answer requirements: address Define allocation identity; Claim it with a database uniqueness constraint; Commit claim and batch item atomically; Make replay return the existing claim. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Define allocation identity. Claim it with a database uniqueness constraint. Commit claim and batch item atomically. Define allocation identity. Claim it with a database uniqueness constraint. The main failure to prevent is: The Marketplace · Case 3 implementation answers \'How do you stop two settlement workers including the same allocation?\' without proving Define allocation identity. The result can appear correct while Make replay return the existing claim remains unverified, leaving the exact failure named by the question undetected. Verify Define allocation identity with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 3.',
    'code' => NULL,
    'reference_solution' => 'Define allocation identity. Claim it with a database uniqueness constraint. Commit claim and batch item atomically. Define allocation identity. Claim it with a database uniqueness constraint. The main failure to prevent is: The Marketplace · Case 3 implementation answers \'How do you stop two settlement workers including the same allocation?\' without proving Define allocation identity. The result can appear correct while Make replay return the existing claim remains unverified, leaving the exact failure named by the question undetected. Verify Define allocation identity with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 3.',
    'common_mistake' => 'The Marketplace · Case 3 implementation answers \'How do you stop two settlement workers including the same allocation?\' without proving Define allocation identity. The result can appear correct while Make replay return the existing claim remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Marketplace · Case 3 implementation answers \'How do you stop two settlement workers including the same allocation?\' without proving Define allocation identity. The result can appear correct while Make replay return the existing claim remains unverified, leaving the exact failure named by the question undetected.',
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
      2 => 'allocation',
      3 => 'identity',
      4 => 'unique',
      5 => 'database',
      6 => 'atomic',
      7 => 'batch',
      8 => 'replay',
      9 => 'existing',
    ),
    'brief' => 'Define allocation identity. Claim it with a database uniqueness constraint.',
    'definition' => 'Define allocation identity. Claim it with a database uniqueness constraint. Commit claim and batch item atomically.',
    'overview' => 
    array (
      'summary' => 'Define allocation identity. Claim it with a database uniqueness constraint.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'How do you stop two settlement workers including the same allocation?\' can violate the Marketplace · Case 3 guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Marketplace · Case 3, apply it to the decision \'How do you stop two settlement workers including the same allocation?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Marketplace · Case 3 guarantees for \'How do you stop two settlement workers including the same allocation?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'Define allocation identity',
        'explanation' => 'For Marketplace · Case 3, explain Define allocation identity with concrete evidence such as allocation, identity and connect that evidence to the decision \'How do you stop two settlement workers including the same allocation?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'Claim it with a database uniqueness constraint',
        'explanation' => 'For Marketplace · Case 3, explain Claim it with a database uniqueness constraint with concrete evidence such as unique, database and connect that evidence to the decision \'How do you stop two settlement workers including the same allocation?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'Commit claim and batch item atomically',
        'explanation' => 'For Marketplace · Case 3, explain Commit claim and batch item atomically with concrete evidence such as atomic, batch and connect that evidence to the decision \'How do you stop two settlement workers including the same allocation?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'Make replay return the existing claim',
        'explanation' => 'For Marketplace · Case 3, explain Make replay return the existing claim with concrete evidence such as replay, existing and connect that evidence to the decision \'How do you stop two settlement workers including the same allocation?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'How do you stop two settlement workers including the same allocation?\', locate the first state or assumption that can violate the Marketplace · Case 3 guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Commit claim and batch item atomically.',
          1 => 'Treat Marketplace · Case 3 as a contract at the boundary raised by this question: How do you stop two settlement workers including the same allocation? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Marketplace · Case 3 from the scenario input through the decision point to the result for \'How do you stop two settlement workers including the same allocation?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'Define allocation identity: For Marketplace · Case 3, explain Define allocation identity with concrete evidence such as allocation, identity and connect that evidence to the decision \'How do you stop two settlement workers including the same allocation?\'.',
          1 => 'Claim it with a database uniqueness constraint: For Marketplace · Case 3, explain Claim it with a database uniqueness constraint with concrete evidence such as unique, database and connect that evidence to the decision \'How do you stop two settlement workers including the same allocation?\'.',
          2 => 'Commit claim and batch item atomically: For Marketplace · Case 3, explain Commit claim and batch item atomically with concrete evidence such as atomic, batch and connect that evidence to the decision \'How do you stop two settlement workers including the same allocation?\'.',
          3 => 'Make replay return the existing claim: For Marketplace · Case 3, explain Make replay return the existing claim with concrete evidence such as replay, existing and connect that evidence to the decision \'How do you stop two settlement workers including the same allocation?\'.',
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
          0 => 'The team is implementing Marketplace · Case 3 and must resolve this concrete requirement: How do you stop two settlement workers including the same allocation? Acceptance evidence covers Define allocation identity, Claim it with a database uniqueness constraint, Commit claim and batch item atomically, Make replay return the existing claim, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Marketplace · Case 3 decision answers \'How do you stop two settlement workers including the same allocation?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'How do you stop two settlement workers including the same allocation?\'.',
          1 => 'Decision: apply the Marketplace · Case 3 rule at the component that owns the invariant.',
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
          0 => 'The Marketplace · Case 3 implementation answers \'How do you stop two settlement workers including the same allocation?\' without proving Define allocation identity. The result can appear correct while Make replay return the existing claim remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Marketplace · Case 3 design for \'How do you stop two settlement workers including the same allocation?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Marketplace · Case 3 for \'How do you stop two settlement workers including the same allocation?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify Define allocation identity with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 3.',
          1 => 'Verify Claim it with a database uniqueness constraint with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 3.',
          2 => 'Verify Commit claim and batch item atomically with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 3.',
          3 => 'Verify Make replay return the existing claim with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 3.',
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
        'title' => 'Define allocation identity',
        'description' => 'For Marketplace · Case 3, explain Define allocation identity with concrete evidence such as allocation, identity and connect that evidence to the decision \'How do you stop two settlement workers including the same allocation?\'.',
      ),
      1 => 
      array (
        'title' => 'Claim it with a database uniqueness constraint',
        'description' => 'For Marketplace · Case 3, explain Claim it with a database uniqueness constraint with concrete evidence such as unique, database and connect that evidence to the decision \'How do you stop two settlement workers including the same allocation?\'.',
      ),
      2 => 
      array (
        'title' => 'Commit claim and batch item atomically',
        'description' => 'For Marketplace · Case 3, explain Commit claim and batch item atomically with concrete evidence such as atomic, batch and connect that evidence to the decision \'How do you stop two settlement workers including the same allocation?\'.',
      ),
      3 => 
      array (
        'title' => 'Make replay return the existing claim',
        'description' => 'For Marketplace · Case 3, explain Make replay return the existing claim with concrete evidence such as replay, existing and connect that evidence to the decision \'How do you stop two settlement workers including the same allocation?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Marketplace · Case 3 decision',
      'scenario' => 'The team is implementing Marketplace · Case 3 and must resolve this concrete requirement: How do you stop two settlement workers including the same allocation? Acceptance evidence covers Define allocation identity, Claim it with a database uniqueness constraint, Commit claim and batch item atomically, Make replay return the existing claim, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'How do you stop two settlement workers including the same allocation?',
      'decision' => 'Define allocation identity. Claim it with a database uniqueness constraint.',
      'outcome' => 'An observable result that satisfies the Marketplace · Case 3 guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Marketplace · Case 3 design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Marketplace · Case 3 worked artifact',
        'purpose' => 'Inspect how the Marketplace · Case 3 decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Marketplace · Case 3 decision must protect.',
        ),
        'content' => 'Decision: Marketplace · Case 3
Question: How do you stop two settlement workers including the same allocation?
Required guarantee: Define allocation identity. Claim it with a database uniqueness constraint.
Failure to prevent: The Marketplace · Case 3 implementation answers \'How do you stop two settlement workers including the same allocation?\' without proving Define allocation identity. The result can appear correct while Make replay return the existing claim remains unverified, leaving the exact failure named by the question undetected.
Evidence: Define allocation identity; Claim it with a database uniqueness constraint; Commit claim and batch item atomically; Make replay return the existing claim',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Marketplace · Case 3.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Marketplace · Case 3 guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Marketplace · Case 3 implementation answers \'How do you stop two settlement workers including the same allocation?\' without proving Define allocation identity. The result can appear correct while Make replay return the existing claim remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Marketplace · Case 3 result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Marketplace · Case 3 and must resolve this concrete requirement: How do you stop two settlement workers including the same allocation? Acceptance evidence covers Define allocation identity, Claim it with a database uniqueness constraint, Commit claim and batch item atomically, Make replay return the existing claim, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Marketplace · Case 3 implementation answers \'How do you stop two settlement workers including the same allocation?\' without proving Define allocation identity. The result can appear correct while Make replay return the existing claim remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify Define allocation identity with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 3.',
        1 => 'Verify Claim it with a database uniqueness constraint with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 3.',
        2 => 'Verify Commit claim and batch item atomically with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 3.',
        3 => 'Verify Make replay return the existing claim with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 3.',
      ),
      'verification' => 
      array (
        0 => 'Verify Define allocation identity with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 3.',
        1 => 'Verify Claim it with a database uniqueness constraint with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 3.',
        2 => 'Verify Commit claim and batch item atomically with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 3.',
        3 => 'Verify Make replay return the existing claim with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 3.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Marketplace · Case 3 provide when answering \'How do you stop two settlement workers including the same allocation?\'?',
        'answer' => 'Define allocation identity. Claim it with a database uniqueness constraint. Commit claim and batch item atomically.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Marketplace · Case 3 decisions and evidence must be traced for \'How do you stop two settlement workers including the same allocation?\'?',
        'answer' => 'Define allocation identity: For Marketplace · Case 3, explain Define allocation identity with concrete evidence such as allocation, identity and connect that evidence to the decision \'How do you stop two settlement workers including the same allocation?\'. Claim it with a database uniqueness constraint: For Marketplace · Case 3, explain Claim it with a database uniqueness constraint with concrete evidence such as unique, database and connect that evidence to the decision \'How do you stop two settlement workers including the same allocation?\'. Commit claim and batch item atomically: For Marketplace · Case 3, explain Commit claim and batch item atomically with concrete evidence such as atomic, batch and connect that evidence to the decision \'How do you stop two settlement workers including the same allocation?\'. Make replay return the existing claim: For Marketplace · Case 3, explain Make replay return the existing claim with concrete evidence such as replay, existing and connect that evidence to the decision \'How do you stop two settlement workers including the same allocation?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Marketplace · Case 3 to resolve \'How do you stop two settlement workers including the same allocation?\'?',
        'answer' => 'The team is implementing Marketplace · Case 3 and must resolve this concrete requirement: How do you stop two settlement workers including the same allocation? Acceptance evidence covers Define allocation identity, Claim it with a database uniqueness constraint, Commit claim and batch item atomically, Make replay return the existing claim, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Marketplace · Case 3 while answering \'How do you stop two settlement workers including the same allocation?\', and which evidence confirms recovery?',
        'answer' => 'The Marketplace · Case 3 implementation answers \'How do you stop two settlement workers including the same allocation?\' without proving Define allocation identity. The result can appear correct while Make replay return the existing claim remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Marketplace · Case 3',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Marketplace · Case 3 guarantee with the simplest alternative that could answer \'How do you stop two settlement workers including the same allocation?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Marketplace · Case 3, trade off Define allocation identity against implementation complexity and the cost of proving its evidence in production for \'How do you stop two settlement workers including the same allocation?\'.',
          1 => 'For Marketplace · Case 3, trade off Claim it with a database uniqueness constraint against implementation complexity and the cost of proving its evidence in production for \'How do you stop two settlement workers including the same allocation?\'.',
          2 => 'For Marketplace · Case 3, trade off Commit claim and batch item atomically against implementation complexity and the cost of proving its evidence in production for \'How do you stop two settlement workers including the same allocation?\'.',
          3 => 'For Marketplace · Case 3, trade off Make replay return the existing claim against implementation complexity and the cost of proving its evidence in production for \'How do you stop two settlement workers including the same allocation?\'.',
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
        'term' => 'Define allocation identity',
        'definition' => 'For Marketplace · Case 3, explain Define allocation identity with concrete evidence such as allocation, identity and connect that evidence to the decision \'How do you stop two settlement workers including the same allocation?\'. Evidence vocabulary: allocation, identity.',
      ),
      1 => 
      array (
        'term' => 'Claim it with a database uniqueness constraint',
        'definition' => 'For Marketplace · Case 3, explain Claim it with a database uniqueness constraint with concrete evidence such as unique, database and connect that evidence to the decision \'How do you stop two settlement workers including the same allocation?\'. Evidence vocabulary: unique, database.',
      ),
      2 => 
      array (
        'term' => 'Commit claim and batch item atomically',
        'definition' => 'For Marketplace · Case 3, explain Commit claim and batch item atomically with concrete evidence such as atomic, batch and connect that evidence to the decision \'How do you stop two settlement workers including the same allocation?\'. Evidence vocabulary: atomic, batch.',
      ),
      3 => 
      array (
        'term' => 'Make replay return the existing claim',
        'definition' => 'For Marketplace · Case 3, explain Make replay return the existing claim with concrete evidence such as replay, existing and connect that evidence to the decision \'How do you stop two settlement workers including the same allocation?\'. Evidence vocabulary: replay, existing.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Marketplace · Case 3 provide when answering \'How do you stop two settlement workers including the same allocation?\'?',
        'answer' => 'Define allocation identity. Claim it with a database uniqueness constraint. Commit claim and batch item atomically.',
      ),
      1 => 
      array (
        'question' => 'Which Marketplace · Case 3 decisions and evidence must be traced for \'How do you stop two settlement workers including the same allocation?\'?',
        'answer' => 'Define allocation identity: For Marketplace · Case 3, explain Define allocation identity with concrete evidence such as allocation, identity and connect that evidence to the decision \'How do you stop two settlement workers including the same allocation?\'. Claim it with a database uniqueness constraint: For Marketplace · Case 3, explain Claim it with a database uniqueness constraint with concrete evidence such as unique, database and connect that evidence to the decision \'How do you stop two settlement workers including the same allocation?\'. Commit claim and batch item atomically: For Marketplace · Case 3, explain Commit claim and batch item atomically with concrete evidence such as atomic, batch and connect that evidence to the decision \'How do you stop two settlement workers including the same allocation?\'. Make replay return the existing claim: For Marketplace · Case 3, explain Make replay return the existing claim with concrete evidence such as replay, existing and connect that evidence to the decision \'How do you stop two settlement workers including the same allocation?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Marketplace · Case 3 to resolve \'How do you stop two settlement workers including the same allocation?\'?',
        'answer' => 'The team is implementing Marketplace · Case 3 and must resolve this concrete requirement: How do you stop two settlement workers including the same allocation? Acceptance evidence covers Define allocation identity, Claim it with a database uniqueness constraint, Commit claim and batch item atomically, Make replay return the existing claim, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Marketplace · Case 3 while answering \'How do you stop two settlement workers including the same allocation?\', and which evidence confirms recovery?',
        'answer' => 'The Marketplace · Case 3 implementation answers \'How do you stop two settlement workers including the same allocation?\' without proving Define allocation identity. The result can appear correct while Make replay return the existing claim remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Marketplace · Case 3 and must resolve this concrete requirement: How do you stop two settlement workers including the same allocation? Acceptance evidence covers Define allocation identity, Claim it with a database uniqueness constraint, Commit claim and batch item atomically, Make replay return the existing claim, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Define allocation identity. Claim it with a database uniqueness constraint.',
        'constraints' => 'The Marketplace · Case 3 implementation answers \'How do you stop two settlement workers including the same allocation?\' without proving Define allocation identity. The result can appear correct while Make replay return the existing claim remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Marketplace · Case 3 implementation answers \'How do you stop two settlement workers including the same allocation?\' without proving Define allocation identity. The result can appear correct while Make replay return the existing claim remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Marketplace · Case 3 guarantee no longer holds for the scenario.',
        'prevention' => 'Verify Define allocation identity with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 3.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify Make replay return the existing claim with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 3.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Marketplace · Case 3 when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Marketplace · Case 3 when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify Define allocation identity with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 3.',
      1 => 'Verify Claim it with a database uniqueness constraint with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 3.',
      2 => 'Verify Commit claim and batch item atomically with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 3.',
      3 => 'Verify Make replay return the existing claim with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 3.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'Define allocation identity',
      'description' => 'For Marketplace · Case 3, explain Define allocation identity with concrete evidence such as allocation, identity and connect that evidence to the decision \'How do you stop two settlement workers including the same allocation?\'.',
      'terms' => 
      array (
        0 => 'allocation',
        1 => 'identity',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'allocation',
        ),
        1 => 
        array (
          0 => 'identity',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'Claim it with a database uniqueness constraint',
      'description' => 'For Marketplace · Case 3, explain Claim it with a database uniqueness constraint with concrete evidence such as unique, database and connect that evidence to the decision \'How do you stop two settlement workers including the same allocation?\'.',
      'terms' => 
      array (
        0 => 'unique',
        1 => 'database',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'unique',
        ),
        1 => 
        array (
          0 => 'database',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'Commit claim and batch item atomically',
      'description' => 'For Marketplace · Case 3, explain Commit claim and batch item atomically with concrete evidence such as atomic, batch and connect that evidence to the decision \'How do you stop two settlement workers including the same allocation?\'.',
      'terms' => 
      array (
        0 => 'atomic',
        1 => 'batch',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'atomic',
        ),
        1 => 
        array (
          0 => 'batch',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'Make replay return the existing claim',
      'description' => 'For Marketplace · Case 3, explain Make replay return the existing claim with concrete evidence such as replay, existing and connect that evidence to the decision \'How do you stop two settlement workers including the same allocation?\'.',
      'terms' => 
      array (
        0 => 'replay',
        1 => 'existing',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'replay',
        ),
        1 => 
        array (
          0 => 'existing',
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
