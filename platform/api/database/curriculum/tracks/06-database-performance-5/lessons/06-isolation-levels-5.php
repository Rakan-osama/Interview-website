<?php

return array (
  'legacyKey' => '5-5',
  'slug' => 'isolation-levels-5',
  'title' => 'Isolation levels',
  'position' => 5,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Isolation levels, apply it to the decision \'Can two SELECT queries inside one transaction observe different values? What determines that?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'It depends on the database, isolation level and read type. READ COMMITTED may see newly committed data across statements; REPEATABLE READ often provides a consistent snapshot for ordinary reads, with engine-specific behavior for locks.

The core idea
Define the invariant, choose locking or conditional writes and test against the production engine.

Treat Isolation levels as a contract at the boundary raised by this question: Can two SELECT queries inside one transaction observe different values? What determines that? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Isolation levels from the scenario input through the decision point to the result for \'Can two SELECT queries inside one transaction observe different values? What determines that?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Isolation levels and must resolve this concrete requirement: Can two SELECT queries inside one transaction observe different values? What determines that? Acceptance evidence covers isolation, read committed, engine nuance, test invariant, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Isolation levels decision answers \'Can two SELECT queries inside one transaction observe different values? What determines that?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Isolation levels implementation answers \'Can two SELECT queries inside one transaction observe different values? What determines that?\' without proving isolation. The result can appear correct while test invariant remains unverified, leaving the exact failure named by the question undetected.

Correct the Isolation levels design for \'Can two SELECT queries inside one transaction observe different values? What determines that?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Isolation levels for \'Can two SELECT queries inside one transaction observe different values? What determines that?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'It depends on the database, isolation level and read type. READ COMMITTED may see newly committed data across statements; REPEATABLE READ often provides a consistent snapshot for ordinary reads, with engine-specific behavior for locks.',
    'practical_example' => 'The team is implementing Isolation levels and must resolve this concrete requirement: Can two SELECT queries inside one transaction observe different values? What determines that? Acceptance evidence covers isolation, read committed, engine nuance, test invariant, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'Can two SELECT queries inside one transaction observe different values? What determines that? Answer requirements: address isolation; read committed; engine nuance; test invariant. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'It depends on the database, isolation level and read type. READ COMMITTED may see newly committed data across statements; REPEATABLE READ often provides a consistent snapshot for ordinary reads, with engine-specific behavior for locks. Define the invariant, choose locking or conditional writes and test against the production engine. It depends on the database, isolation level and read type. READ COMMITTED may see newly committed data across statements; REPEATABLE READ often provides a consistent snapshot for ordinary reads, with engine-specific behavior for locks. The main failure to prevent is: The Isolation levels implementation answers \'Can two SELECT queries inside one transaction observe different values? What determines that?\' without proving isolation. The result can appear correct while test invariant remains unverified, leaving the exact failure named by the question undetected. Verify isolation with a focused assertion, state query, log, metric, or reproducible operational check for Isolation levels.',
    'code' => NULL,
    'reference_solution' => 'It depends on the database, isolation level and read type. READ COMMITTED may see newly committed data across statements; REPEATABLE READ often provides a consistent snapshot for ordinary reads, with engine-specific behavior for locks. Define the invariant, choose locking or conditional writes and test against the production engine. It depends on the database, isolation level and read type. READ COMMITTED may see newly committed data across statements; REPEATABLE READ often provides a consistent snapshot for ordinary reads, with engine-specific behavior for locks. The main failure to prevent is: The Isolation levels implementation answers \'Can two SELECT queries inside one transaction observe different values? What determines that?\' without proving isolation. The result can appear correct while test invariant remains unverified, leaving the exact failure named by the question undetected. Verify isolation with a focused assertion, state query, log, metric, or reproducible operational check for Isolation levels.',
    'common_mistake' => 'The Isolation levels implementation answers \'Can two SELECT queries inside one transaction observe different values? What determines that?\' without proving isolation. The result can appear correct while test invariant remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Isolation levels implementation answers \'Can two SELECT queries inside one transaction observe different values? What determines that?\' without proving isolation. The result can appear correct while test invariant remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'isolation',
      1 => 'levels',
      2 => 'read committed',
      3 => 'engine',
      4 => 'database',
      5 => 'test',
      6 => 'invariant',
    ),
    'brief' => 'It depends on the database, isolation level and read type. READ COMMITTED may see newly committed data across statements; REPEATABLE READ often provides a consistent snapshot for ordinary reads, with engine-specific behavior for locks.',
    'definition' => 'It depends on the database, isolation level and read type. READ COMMITTED may see newly committed data across statements; REPEATABLE READ often provides a consistent snapshot for ordinary reads, with engine-specific behavior for locks. Define the invariant, choose locking or conditional writes and test against the production engine.',
    'overview' => 
    array (
      'summary' => 'It depends on the database, isolation level and read type. READ COMMITTED may see newly committed data across statements; REPEATABLE READ often provides a consistent snapshot for ordinary reads, with engine-specific behavior for locks.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'Can two SELECT queries inside one transaction observe different values? What determines that?\' can violate the Isolation levels guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Isolation levels, apply it to the decision \'Can two SELECT queries inside one transaction observe different values? What determines that?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Isolation levels guarantees for \'Can two SELECT queries inside one transaction observe different values? What determines that?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'isolation',
        'explanation' => 'For Isolation levels, explain isolation with concrete evidence such as isolation and connect that evidence to the decision \'Can two SELECT queries inside one transaction observe different values? What determines that?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'read committed',
        'explanation' => 'For Isolation levels, explain read committed with concrete evidence such as read committed and connect that evidence to the decision \'Can two SELECT queries inside one transaction observe different values? What determines that?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'engine nuance',
        'explanation' => 'For Isolation levels, explain engine nuance with concrete evidence such as engine, database and connect that evidence to the decision \'Can two SELECT queries inside one transaction observe different values? What determines that?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'test invariant',
        'explanation' => 'For Isolation levels, explain test invariant with concrete evidence such as test, invariant and connect that evidence to the decision \'Can two SELECT queries inside one transaction observe different values? What determines that?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'Can two SELECT queries inside one transaction observe different values? What determines that?\', locate the first state or assumption that can violate the Isolation levels guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Define the invariant, choose locking or conditional writes and test against the production engine.',
          1 => 'Treat Isolation levels as a contract at the boundary raised by this question: Can two SELECT queries inside one transaction observe different values? What determines that? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Isolation levels from the scenario input through the decision point to the result for \'Can two SELECT queries inside one transaction observe different values? What determines that?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'isolation: For Isolation levels, explain isolation with concrete evidence such as isolation and connect that evidence to the decision \'Can two SELECT queries inside one transaction observe different values? What determines that?\'.',
          1 => 'read committed: For Isolation levels, explain read committed with concrete evidence such as read committed and connect that evidence to the decision \'Can two SELECT queries inside one transaction observe different values? What determines that?\'.',
          2 => 'engine nuance: For Isolation levels, explain engine nuance with concrete evidence such as engine, database and connect that evidence to the decision \'Can two SELECT queries inside one transaction observe different values? What determines that?\'.',
          3 => 'test invariant: For Isolation levels, explain test invariant with concrete evidence such as test, invariant and connect that evidence to the decision \'Can two SELECT queries inside one transaction observe different values? What determines that?\'.',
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
          0 => 'The team is implementing Isolation levels and must resolve this concrete requirement: Can two SELECT queries inside one transaction observe different values? What determines that? Acceptance evidence covers isolation, read committed, engine nuance, test invariant, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Isolation levels decision answers \'Can two SELECT queries inside one transaction observe different values? What determines that?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'Can two SELECT queries inside one transaction observe different values? What determines that?\'.',
          1 => 'Decision: apply the Isolation levels rule at the component that owns the invariant.',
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
          0 => 'The Isolation levels implementation answers \'Can two SELECT queries inside one transaction observe different values? What determines that?\' without proving isolation. The result can appear correct while test invariant remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Isolation levels design for \'Can two SELECT queries inside one transaction observe different values? What determines that?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Isolation levels for \'Can two SELECT queries inside one transaction observe different values? What determines that?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify isolation with a focused assertion, state query, log, metric, or reproducible operational check for Isolation levels.',
          1 => 'Verify read committed with a focused assertion, state query, log, metric, or reproducible operational check for Isolation levels.',
          2 => 'Verify engine nuance with a focused assertion, state query, log, metric, or reproducible operational check for Isolation levels.',
          3 => 'Verify test invariant with a focused assertion, state query, log, metric, or reproducible operational check for Isolation levels.',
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
        'title' => 'isolation',
        'description' => 'For Isolation levels, explain isolation with concrete evidence such as isolation and connect that evidence to the decision \'Can two SELECT queries inside one transaction observe different values? What determines that?\'.',
      ),
      1 => 
      array (
        'title' => 'read committed',
        'description' => 'For Isolation levels, explain read committed with concrete evidence such as read committed and connect that evidence to the decision \'Can two SELECT queries inside one transaction observe different values? What determines that?\'.',
      ),
      2 => 
      array (
        'title' => 'engine nuance',
        'description' => 'For Isolation levels, explain engine nuance with concrete evidence such as engine, database and connect that evidence to the decision \'Can two SELECT queries inside one transaction observe different values? What determines that?\'.',
      ),
      3 => 
      array (
        'title' => 'test invariant',
        'description' => 'For Isolation levels, explain test invariant with concrete evidence such as test, invariant and connect that evidence to the decision \'Can two SELECT queries inside one transaction observe different values? What determines that?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Isolation levels decision',
      'scenario' => 'The team is implementing Isolation levels and must resolve this concrete requirement: Can two SELECT queries inside one transaction observe different values? What determines that? Acceptance evidence covers isolation, read committed, engine nuance, test invariant, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'Can two SELECT queries inside one transaction observe different values? What determines that?',
      'decision' => 'It depends on the database, isolation level and read type. READ COMMITTED may see newly committed data across statements; REPEATABLE READ often provides a consistent snapshot for ordinary reads, with engine-specific behavior for locks.',
      'outcome' => 'An observable result that satisfies the Isolation levels guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Isolation levels design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Isolation levels worked artifact',
        'purpose' => 'Inspect how the Isolation levels decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Isolation levels decision must protect.',
        ),
        'content' => 'Decision: Isolation levels
Question: Can two SELECT queries inside one transaction observe different values? What determines that?
Required guarantee: It depends on the database, isolation level and read type. READ COMMITTED may see newly committed data across statements; REPEATABLE READ often provides a consistent snapshot for ordinary reads, with engine-specific behavior for locks.
Failure to prevent: The Isolation levels implementation answers \'Can two SELECT queries inside one transaction observe different values? What determines that?\' without proving isolation. The result can appear correct while test invariant remains unverified, leaving the exact failure named by the question undetected.
Evidence: isolation; read committed; engine nuance; test invariant',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Isolation levels.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Isolation levels guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Isolation levels implementation answers \'Can two SELECT queries inside one transaction observe different values? What determines that?\' without proving isolation. The result can appear correct while test invariant remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Isolation levels result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Isolation levels and must resolve this concrete requirement: Can two SELECT queries inside one transaction observe different values? What determines that? Acceptance evidence covers isolation, read committed, engine nuance, test invariant, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Isolation levels implementation answers \'Can two SELECT queries inside one transaction observe different values? What determines that?\' without proving isolation. The result can appear correct while test invariant remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify isolation with a focused assertion, state query, log, metric, or reproducible operational check for Isolation levels.',
        1 => 'Verify read committed with a focused assertion, state query, log, metric, or reproducible operational check for Isolation levels.',
        2 => 'Verify engine nuance with a focused assertion, state query, log, metric, or reproducible operational check for Isolation levels.',
        3 => 'Verify test invariant with a focused assertion, state query, log, metric, or reproducible operational check for Isolation levels.',
      ),
      'verification' => 
      array (
        0 => 'Verify isolation with a focused assertion, state query, log, metric, or reproducible operational check for Isolation levels.',
        1 => 'Verify read committed with a focused assertion, state query, log, metric, or reproducible operational check for Isolation levels.',
        2 => 'Verify engine nuance with a focused assertion, state query, log, metric, or reproducible operational check for Isolation levels.',
        3 => 'Verify test invariant with a focused assertion, state query, log, metric, or reproducible operational check for Isolation levels.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Isolation levels provide when answering \'Can two SELECT queries inside one transaction observe different values? What determines that?\'?',
        'answer' => 'It depends on the database, isolation level and read type. READ COMMITTED may see newly committed data across statements; REPEATABLE READ often provides a consistent snapshot for ordinary reads, with engine-specific behavior for locks. Define the invariant, choose locking or conditional writes and test against the production engine.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Isolation levels decisions and evidence must be traced for \'Can two SELECT queries inside one transaction observe different values? What determines that?\'?',
        'answer' => 'isolation: For Isolation levels, explain isolation with concrete evidence such as isolation and connect that evidence to the decision \'Can two SELECT queries inside one transaction observe different values? What determines that?\'. read committed: For Isolation levels, explain read committed with concrete evidence such as read committed and connect that evidence to the decision \'Can two SELECT queries inside one transaction observe different values? What determines that?\'. engine nuance: For Isolation levels, explain engine nuance with concrete evidence such as engine, database and connect that evidence to the decision \'Can two SELECT queries inside one transaction observe different values? What determines that?\'. test invariant: For Isolation levels, explain test invariant with concrete evidence such as test, invariant and connect that evidence to the decision \'Can two SELECT queries inside one transaction observe different values? What determines that?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Isolation levels to resolve \'Can two SELECT queries inside one transaction observe different values? What determines that?\'?',
        'answer' => 'The team is implementing Isolation levels and must resolve this concrete requirement: Can two SELECT queries inside one transaction observe different values? What determines that? Acceptance evidence covers isolation, read committed, engine nuance, test invariant, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Isolation levels while answering \'Can two SELECT queries inside one transaction observe different values? What determines that?\', and which evidence confirms recovery?',
        'answer' => 'The Isolation levels implementation answers \'Can two SELECT queries inside one transaction observe different values? What determines that?\' without proving isolation. The result can appear correct while test invariant remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Isolation levels',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Isolation levels guarantee with the simplest alternative that could answer \'Can two SELECT queries inside one transaction observe different values? What determines that?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Isolation levels, trade off isolation against implementation complexity and the cost of proving its evidence in production for \'Can two SELECT queries inside one transaction observe different values? What determines that?\'.',
          1 => 'For Isolation levels, trade off read committed against implementation complexity and the cost of proving its evidence in production for \'Can two SELECT queries inside one transaction observe different values? What determines that?\'.',
          2 => 'For Isolation levels, trade off engine nuance against implementation complexity and the cost of proving its evidence in production for \'Can two SELECT queries inside one transaction observe different values? What determines that?\'.',
          3 => 'For Isolation levels, trade off test invariant against implementation complexity and the cost of proving its evidence in production for \'Can two SELECT queries inside one transaction observe different values? What determines that?\'.',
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
        'term' => 'isolation',
        'definition' => 'For Isolation levels, explain isolation with concrete evidence such as isolation and connect that evidence to the decision \'Can two SELECT queries inside one transaction observe different values? What determines that?\'. Evidence vocabulary: isolation.',
      ),
      1 => 
      array (
        'term' => 'read committed',
        'definition' => 'For Isolation levels, explain read committed with concrete evidence such as read committed and connect that evidence to the decision \'Can two SELECT queries inside one transaction observe different values? What determines that?\'. Evidence vocabulary: read committed.',
      ),
      2 => 
      array (
        'term' => 'engine nuance',
        'definition' => 'For Isolation levels, explain engine nuance with concrete evidence such as engine, database and connect that evidence to the decision \'Can two SELECT queries inside one transaction observe different values? What determines that?\'. Evidence vocabulary: engine, database.',
      ),
      3 => 
      array (
        'term' => 'test invariant',
        'definition' => 'For Isolation levels, explain test invariant with concrete evidence such as test, invariant and connect that evidence to the decision \'Can two SELECT queries inside one transaction observe different values? What determines that?\'. Evidence vocabulary: test, invariant.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Isolation levels provide when answering \'Can two SELECT queries inside one transaction observe different values? What determines that?\'?',
        'answer' => 'It depends on the database, isolation level and read type. READ COMMITTED may see newly committed data across statements; REPEATABLE READ often provides a consistent snapshot for ordinary reads, with engine-specific behavior for locks. Define the invariant, choose locking or conditional writes and test against the production engine.',
      ),
      1 => 
      array (
        'question' => 'Which Isolation levels decisions and evidence must be traced for \'Can two SELECT queries inside one transaction observe different values? What determines that?\'?',
        'answer' => 'isolation: For Isolation levels, explain isolation with concrete evidence such as isolation and connect that evidence to the decision \'Can two SELECT queries inside one transaction observe different values? What determines that?\'. read committed: For Isolation levels, explain read committed with concrete evidence such as read committed and connect that evidence to the decision \'Can two SELECT queries inside one transaction observe different values? What determines that?\'. engine nuance: For Isolation levels, explain engine nuance with concrete evidence such as engine, database and connect that evidence to the decision \'Can two SELECT queries inside one transaction observe different values? What determines that?\'. test invariant: For Isolation levels, explain test invariant with concrete evidence such as test, invariant and connect that evidence to the decision \'Can two SELECT queries inside one transaction observe different values? What determines that?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Isolation levels to resolve \'Can two SELECT queries inside one transaction observe different values? What determines that?\'?',
        'answer' => 'The team is implementing Isolation levels and must resolve this concrete requirement: Can two SELECT queries inside one transaction observe different values? What determines that? Acceptance evidence covers isolation, read committed, engine nuance, test invariant, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Isolation levels while answering \'Can two SELECT queries inside one transaction observe different values? What determines that?\', and which evidence confirms recovery?',
        'answer' => 'The Isolation levels implementation answers \'Can two SELECT queries inside one transaction observe different values? What determines that?\' without proving isolation. The result can appear correct while test invariant remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Isolation levels and must resolve this concrete requirement: Can two SELECT queries inside one transaction observe different values? What determines that? Acceptance evidence covers isolation, read committed, engine nuance, test invariant, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'It depends on the database, isolation level and read type. READ COMMITTED may see newly committed data across statements; REPEATABLE READ often provides a consistent snapshot for ordinary reads, with engine-specific behavior for locks.',
        'constraints' => 'The Isolation levels implementation answers \'Can two SELECT queries inside one transaction observe different values? What determines that?\' without proving isolation. The result can appear correct while test invariant remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Isolation levels implementation answers \'Can two SELECT queries inside one transaction observe different values? What determines that?\' without proving isolation. The result can appear correct while test invariant remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Isolation levels guarantee no longer holds for the scenario.',
        'prevention' => 'Verify isolation with a focused assertion, state query, log, metric, or reproducible operational check for Isolation levels.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify test invariant with a focused assertion, state query, log, metric, or reproducible operational check for Isolation levels.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Isolation levels when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Isolation levels when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify isolation with a focused assertion, state query, log, metric, or reproducible operational check for Isolation levels.',
      1 => 'Verify read committed with a focused assertion, state query, log, metric, or reproducible operational check for Isolation levels.',
      2 => 'Verify engine nuance with a focused assertion, state query, log, metric, or reproducible operational check for Isolation levels.',
      3 => 'Verify test invariant with a focused assertion, state query, log, metric, or reproducible operational check for Isolation levels.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'isolation',
      'description' => 'For Isolation levels, explain isolation with concrete evidence such as isolation and connect that evidence to the decision \'Can two SELECT queries inside one transaction observe different values? What determines that?\'.',
      'terms' => 
      array (
        0 => 'isolation',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'isolation',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'read committed',
      'description' => 'For Isolation levels, explain read committed with concrete evidence such as read committed and connect that evidence to the decision \'Can two SELECT queries inside one transaction observe different values? What determines that?\'.',
      'terms' => 
      array (
        0 => 'read committed',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'read committed',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'engine nuance',
      'description' => 'For Isolation levels, explain engine nuance with concrete evidence such as engine, database and connect that evidence to the decision \'Can two SELECT queries inside one transaction observe different values? What determines that?\'.',
      'terms' => 
      array (
        0 => 'engine',
        1 => 'database',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'engine',
        ),
        1 => 
        array (
          0 => 'database',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'test invariant',
      'description' => 'For Isolation levels, explain test invariant with concrete evidence such as test, invariant and connect that evidence to the decision \'Can two SELECT queries inside one transaction observe different values? What determines that?\'.',
      'terms' => 
      array (
        0 => 'test',
        1 => 'invariant',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'test',
        ),
        1 => 
        array (
          0 => 'invariant',
        ),
      ),
      'weight' => 1,
    ),
  ),
  'sourceKeys' => 
  array (
    0 => 'postgresql-docs',
    1 => 'google-sre',
    2 => 'git-book',
  ),
);
