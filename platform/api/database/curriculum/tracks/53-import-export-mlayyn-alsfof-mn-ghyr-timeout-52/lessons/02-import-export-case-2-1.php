<?php

return array (
  'legacyKey' => '52-1',
  'slug' => 'import-export-case-2-1',
  'title' => 'Import & Export · Case 2',
  'position' => 1,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Import & Export · Case 2, apply it to the decision \'How do you make chunk retries safe after a crash?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Assign stable source and business identities. Enforce row and domain uniqueness.

The core idea
Commit effects with consistent progress.

Treat Import & Export · Case 2 as a contract at the boundary raised by this question: How do you make chunk retries safe after a crash? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Import & Export · Case 2 from the scenario input through the decision point to the result for \'How do you make chunk retries safe after a crash?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Import & Export · Case 2 and must resolve this concrete requirement: How do you make chunk retries safe after a crash? Acceptance evidence covers Assign stable source and business identities, Enforce row and domain uniqueness, Commit effects with consistent progress, Test crash before and after acknowledgment, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Import & Export · Case 2 decision answers \'How do you make chunk retries safe after a crash?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Import & Export · Case 2 implementation answers \'How do you make chunk retries safe after a crash?\' without proving Assign stable source and business identities. The result can appear correct while Test crash before and after acknowledgment remains unverified, leaving the exact failure named by the question undetected.

Correct the Import & Export · Case 2 design for \'How do you make chunk retries safe after a crash?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Import & Export · Case 2 for \'How do you make chunk retries safe after a crash?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Assign stable source and business identities. Enforce row and domain uniqueness.',
    'practical_example' => 'The team is implementing Import & Export · Case 2 and must resolve this concrete requirement: How do you make chunk retries safe after a crash? Acceptance evidence covers Assign stable source and business identities, Enforce row and domain uniqueness, Commit effects with consistent progress, Test crash before and after acknowledgment, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'How do you make chunk retries safe after a crash? Answer requirements: address Assign stable source and business identities; Enforce row and domain uniqueness; Commit effects with consistent progress; Test crash before and after acknowledgment. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Assign stable source and business identities. Enforce row and domain uniqueness. Commit effects with consistent progress. Assign stable source and business identities. Enforce row and domain uniqueness. The main failure to prevent is: The Import & Export · Case 2 implementation answers \'How do you make chunk retries safe after a crash?\' without proving Assign stable source and business identities. The result can appear correct while Test crash before and after acknowledgment remains unverified, leaving the exact failure named by the question undetected. Verify Assign stable source and business identities with a focused assertion, state query, log, metric, or reproducible operational check for Import & Export · Case 2.',
    'code' => NULL,
    'reference_solution' => 'Assign stable source and business identities. Enforce row and domain uniqueness. Commit effects with consistent progress. Assign stable source and business identities. Enforce row and domain uniqueness. The main failure to prevent is: The Import & Export · Case 2 implementation answers \'How do you make chunk retries safe after a crash?\' without proving Assign stable source and business identities. The result can appear correct while Test crash before and after acknowledgment remains unverified, leaving the exact failure named by the question undetected. Verify Assign stable source and business identities with a focused assertion, state query, log, metric, or reproducible operational check for Import & Export · Case 2.',
    'common_mistake' => 'The Import & Export · Case 2 implementation answers \'How do you make chunk retries safe after a crash?\' without proving Assign stable source and business identities. The result can appear correct while Test crash before and after acknowledgment remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Import & Export · Case 2 implementation answers \'How do you make chunk retries safe after a crash?\' without proving Assign stable source and business identities. The result can appear correct while Test crash before and after acknowledgment remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'import',
      1 => 'export',
      2 => 'case',
      3 => 'identity',
      4 => 'business',
      5 => 'unique',
      6 => 'domain',
      7 => 'commit',
      8 => 'checkpoint',
      9 => 'crash',
      10 => 'ack',
    ),
    'brief' => 'Assign stable source and business identities. Enforce row and domain uniqueness.',
    'definition' => 'Assign stable source and business identities. Enforce row and domain uniqueness. Commit effects with consistent progress.',
    'overview' => 
    array (
      'summary' => 'Assign stable source and business identities. Enforce row and domain uniqueness.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'How do you make chunk retries safe after a crash?\' can violate the Import & Export · Case 2 guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Import & Export · Case 2, apply it to the decision \'How do you make chunk retries safe after a crash?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Import & Export · Case 2 guarantees for \'How do you make chunk retries safe after a crash?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'Assign stable source and business identities',
        'explanation' => 'For Import & Export · Case 2, explain Assign stable source and business identities with concrete evidence such as identity, business and connect that evidence to the decision \'How do you make chunk retries safe after a crash?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'Enforce row and domain uniqueness',
        'explanation' => 'For Import & Export · Case 2, explain Enforce row and domain uniqueness with concrete evidence such as unique, domain and connect that evidence to the decision \'How do you make chunk retries safe after a crash?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'Commit effects with consistent progress',
        'explanation' => 'For Import & Export · Case 2, explain Commit effects with consistent progress with concrete evidence such as commit, checkpoint and connect that evidence to the decision \'How do you make chunk retries safe after a crash?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'Test crash before and after acknowledgment',
        'explanation' => 'For Import & Export · Case 2, explain Test crash before and after acknowledgment with concrete evidence such as crash, ack and connect that evidence to the decision \'How do you make chunk retries safe after a crash?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'How do you make chunk retries safe after a crash?\', locate the first state or assumption that can violate the Import & Export · Case 2 guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Commit effects with consistent progress.',
          1 => 'Treat Import & Export · Case 2 as a contract at the boundary raised by this question: How do you make chunk retries safe after a crash? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Import & Export · Case 2 from the scenario input through the decision point to the result for \'How do you make chunk retries safe after a crash?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'Assign stable source and business identities: For Import & Export · Case 2, explain Assign stable source and business identities with concrete evidence such as identity, business and connect that evidence to the decision \'How do you make chunk retries safe after a crash?\'.',
          1 => 'Enforce row and domain uniqueness: For Import & Export · Case 2, explain Enforce row and domain uniqueness with concrete evidence such as unique, domain and connect that evidence to the decision \'How do you make chunk retries safe after a crash?\'.',
          2 => 'Commit effects with consistent progress: For Import & Export · Case 2, explain Commit effects with consistent progress with concrete evidence such as commit, checkpoint and connect that evidence to the decision \'How do you make chunk retries safe after a crash?\'.',
          3 => 'Test crash before and after acknowledgment: For Import & Export · Case 2, explain Test crash before and after acknowledgment with concrete evidence such as crash, ack and connect that evidence to the decision \'How do you make chunk retries safe after a crash?\'.',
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
          0 => 'The team is implementing Import & Export · Case 2 and must resolve this concrete requirement: How do you make chunk retries safe after a crash? Acceptance evidence covers Assign stable source and business identities, Enforce row and domain uniqueness, Commit effects with consistent progress, Test crash before and after acknowledgment, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Import & Export · Case 2 decision answers \'How do you make chunk retries safe after a crash?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'How do you make chunk retries safe after a crash?\'.',
          1 => 'Decision: apply the Import & Export · Case 2 rule at the component that owns the invariant.',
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
          0 => 'The Import & Export · Case 2 implementation answers \'How do you make chunk retries safe after a crash?\' without proving Assign stable source and business identities. The result can appear correct while Test crash before and after acknowledgment remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Import & Export · Case 2 design for \'How do you make chunk retries safe after a crash?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Import & Export · Case 2 for \'How do you make chunk retries safe after a crash?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify Assign stable source and business identities with a focused assertion, state query, log, metric, or reproducible operational check for Import & Export · Case 2.',
          1 => 'Verify Enforce row and domain uniqueness with a focused assertion, state query, log, metric, or reproducible operational check for Import & Export · Case 2.',
          2 => 'Verify Commit effects with consistent progress with a focused assertion, state query, log, metric, or reproducible operational check for Import & Export · Case 2.',
          3 => 'Verify Test crash before and after acknowledgment with a focused assertion, state query, log, metric, or reproducible operational check for Import & Export · Case 2.',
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
        'title' => 'Assign stable source and business identities',
        'description' => 'For Import & Export · Case 2, explain Assign stable source and business identities with concrete evidence such as identity, business and connect that evidence to the decision \'How do you make chunk retries safe after a crash?\'.',
      ),
      1 => 
      array (
        'title' => 'Enforce row and domain uniqueness',
        'description' => 'For Import & Export · Case 2, explain Enforce row and domain uniqueness with concrete evidence such as unique, domain and connect that evidence to the decision \'How do you make chunk retries safe after a crash?\'.',
      ),
      2 => 
      array (
        'title' => 'Commit effects with consistent progress',
        'description' => 'For Import & Export · Case 2, explain Commit effects with consistent progress with concrete evidence such as commit, checkpoint and connect that evidence to the decision \'How do you make chunk retries safe after a crash?\'.',
      ),
      3 => 
      array (
        'title' => 'Test crash before and after acknowledgment',
        'description' => 'For Import & Export · Case 2, explain Test crash before and after acknowledgment with concrete evidence such as crash, ack and connect that evidence to the decision \'How do you make chunk retries safe after a crash?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Import & Export · Case 2 decision',
      'scenario' => 'The team is implementing Import & Export · Case 2 and must resolve this concrete requirement: How do you make chunk retries safe after a crash? Acceptance evidence covers Assign stable source and business identities, Enforce row and domain uniqueness, Commit effects with consistent progress, Test crash before and after acknowledgment, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'How do you make chunk retries safe after a crash?',
      'decision' => 'Assign stable source and business identities. Enforce row and domain uniqueness.',
      'outcome' => 'An observable result that satisfies the Import & Export · Case 2 guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Import & Export · Case 2 design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Import & Export · Case 2 worked artifact',
        'purpose' => 'Inspect how the Import & Export · Case 2 decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Import & Export · Case 2 decision must protect.',
        ),
        'content' => 'Decision: Import & Export · Case 2
Question: How do you make chunk retries safe after a crash?
Required guarantee: Assign stable source and business identities. Enforce row and domain uniqueness.
Failure to prevent: The Import & Export · Case 2 implementation answers \'How do you make chunk retries safe after a crash?\' without proving Assign stable source and business identities. The result can appear correct while Test crash before and after acknowledgment remains unverified, leaving the exact failure named by the question undetected.
Evidence: Assign stable source and business identities; Enforce row and domain uniqueness; Commit effects with consistent progress; Test crash before and after acknowledgment',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Import & Export · Case 2.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Import & Export · Case 2 guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Import & Export · Case 2 implementation answers \'How do you make chunk retries safe after a crash?\' without proving Assign stable source and business identities. The result can appear correct while Test crash before and after acknowledgment remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Import & Export · Case 2 result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Import & Export · Case 2 and must resolve this concrete requirement: How do you make chunk retries safe after a crash? Acceptance evidence covers Assign stable source and business identities, Enforce row and domain uniqueness, Commit effects with consistent progress, Test crash before and after acknowledgment, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Import & Export · Case 2 implementation answers \'How do you make chunk retries safe after a crash?\' without proving Assign stable source and business identities. The result can appear correct while Test crash before and after acknowledgment remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify Assign stable source and business identities with a focused assertion, state query, log, metric, or reproducible operational check for Import & Export · Case 2.',
        1 => 'Verify Enforce row and domain uniqueness with a focused assertion, state query, log, metric, or reproducible operational check for Import & Export · Case 2.',
        2 => 'Verify Commit effects with consistent progress with a focused assertion, state query, log, metric, or reproducible operational check for Import & Export · Case 2.',
        3 => 'Verify Test crash before and after acknowledgment with a focused assertion, state query, log, metric, or reproducible operational check for Import & Export · Case 2.',
      ),
      'verification' => 
      array (
        0 => 'Verify Assign stable source and business identities with a focused assertion, state query, log, metric, or reproducible operational check for Import & Export · Case 2.',
        1 => 'Verify Enforce row and domain uniqueness with a focused assertion, state query, log, metric, or reproducible operational check for Import & Export · Case 2.',
        2 => 'Verify Commit effects with consistent progress with a focused assertion, state query, log, metric, or reproducible operational check for Import & Export · Case 2.',
        3 => 'Verify Test crash before and after acknowledgment with a focused assertion, state query, log, metric, or reproducible operational check for Import & Export · Case 2.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Import & Export · Case 2 provide when answering \'How do you make chunk retries safe after a crash?\'?',
        'answer' => 'Assign stable source and business identities. Enforce row and domain uniqueness. Commit effects with consistent progress.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Import & Export · Case 2 decisions and evidence must be traced for \'How do you make chunk retries safe after a crash?\'?',
        'answer' => 'Assign stable source and business identities: For Import & Export · Case 2, explain Assign stable source and business identities with concrete evidence such as identity, business and connect that evidence to the decision \'How do you make chunk retries safe after a crash?\'. Enforce row and domain uniqueness: For Import & Export · Case 2, explain Enforce row and domain uniqueness with concrete evidence such as unique, domain and connect that evidence to the decision \'How do you make chunk retries safe after a crash?\'. Commit effects with consistent progress: For Import & Export · Case 2, explain Commit effects with consistent progress with concrete evidence such as commit, checkpoint and connect that evidence to the decision \'How do you make chunk retries safe after a crash?\'. Test crash before and after acknowledgment: For Import & Export · Case 2, explain Test crash before and after acknowledgment with concrete evidence such as crash, ack and connect that evidence to the decision \'How do you make chunk retries safe after a crash?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Import & Export · Case 2 to resolve \'How do you make chunk retries safe after a crash?\'?',
        'answer' => 'The team is implementing Import & Export · Case 2 and must resolve this concrete requirement: How do you make chunk retries safe after a crash? Acceptance evidence covers Assign stable source and business identities, Enforce row and domain uniqueness, Commit effects with consistent progress, Test crash before and after acknowledgment, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Import & Export · Case 2 while answering \'How do you make chunk retries safe after a crash?\', and which evidence confirms recovery?',
        'answer' => 'The Import & Export · Case 2 implementation answers \'How do you make chunk retries safe after a crash?\' without proving Assign stable source and business identities. The result can appear correct while Test crash before and after acknowledgment remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Import & Export · Case 2',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Import & Export · Case 2 guarantee with the simplest alternative that could answer \'How do you make chunk retries safe after a crash?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Import & Export · Case 2, trade off Assign stable source and business identities against implementation complexity and the cost of proving its evidence in production for \'How do you make chunk retries safe after a crash?\'.',
          1 => 'For Import & Export · Case 2, trade off Enforce row and domain uniqueness against implementation complexity and the cost of proving its evidence in production for \'How do you make chunk retries safe after a crash?\'.',
          2 => 'For Import & Export · Case 2, trade off Commit effects with consistent progress against implementation complexity and the cost of proving its evidence in production for \'How do you make chunk retries safe after a crash?\'.',
          3 => 'For Import & Export · Case 2, trade off Test crash before and after acknowledgment against implementation complexity and the cost of proving its evidence in production for \'How do you make chunk retries safe after a crash?\'.',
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
        'term' => 'Assign stable source and business identities',
        'definition' => 'For Import & Export · Case 2, explain Assign stable source and business identities with concrete evidence such as identity, business and connect that evidence to the decision \'How do you make chunk retries safe after a crash?\'. Evidence vocabulary: identity, business.',
      ),
      1 => 
      array (
        'term' => 'Enforce row and domain uniqueness',
        'definition' => 'For Import & Export · Case 2, explain Enforce row and domain uniqueness with concrete evidence such as unique, domain and connect that evidence to the decision \'How do you make chunk retries safe after a crash?\'. Evidence vocabulary: unique, domain.',
      ),
      2 => 
      array (
        'term' => 'Commit effects with consistent progress',
        'definition' => 'For Import & Export · Case 2, explain Commit effects with consistent progress with concrete evidence such as commit, checkpoint and connect that evidence to the decision \'How do you make chunk retries safe after a crash?\'. Evidence vocabulary: commit, checkpoint.',
      ),
      3 => 
      array (
        'term' => 'Test crash before and after acknowledgment',
        'definition' => 'For Import & Export · Case 2, explain Test crash before and after acknowledgment with concrete evidence such as crash, ack and connect that evidence to the decision \'How do you make chunk retries safe after a crash?\'. Evidence vocabulary: crash, ack.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Import & Export · Case 2 provide when answering \'How do you make chunk retries safe after a crash?\'?',
        'answer' => 'Assign stable source and business identities. Enforce row and domain uniqueness. Commit effects with consistent progress.',
      ),
      1 => 
      array (
        'question' => 'Which Import & Export · Case 2 decisions and evidence must be traced for \'How do you make chunk retries safe after a crash?\'?',
        'answer' => 'Assign stable source and business identities: For Import & Export · Case 2, explain Assign stable source and business identities with concrete evidence such as identity, business and connect that evidence to the decision \'How do you make chunk retries safe after a crash?\'. Enforce row and domain uniqueness: For Import & Export · Case 2, explain Enforce row and domain uniqueness with concrete evidence such as unique, domain and connect that evidence to the decision \'How do you make chunk retries safe after a crash?\'. Commit effects with consistent progress: For Import & Export · Case 2, explain Commit effects with consistent progress with concrete evidence such as commit, checkpoint and connect that evidence to the decision \'How do you make chunk retries safe after a crash?\'. Test crash before and after acknowledgment: For Import & Export · Case 2, explain Test crash before and after acknowledgment with concrete evidence such as crash, ack and connect that evidence to the decision \'How do you make chunk retries safe after a crash?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Import & Export · Case 2 to resolve \'How do you make chunk retries safe after a crash?\'?',
        'answer' => 'The team is implementing Import & Export · Case 2 and must resolve this concrete requirement: How do you make chunk retries safe after a crash? Acceptance evidence covers Assign stable source and business identities, Enforce row and domain uniqueness, Commit effects with consistent progress, Test crash before and after acknowledgment, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Import & Export · Case 2 while answering \'How do you make chunk retries safe after a crash?\', and which evidence confirms recovery?',
        'answer' => 'The Import & Export · Case 2 implementation answers \'How do you make chunk retries safe after a crash?\' without proving Assign stable source and business identities. The result can appear correct while Test crash before and after acknowledgment remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Import & Export · Case 2 and must resolve this concrete requirement: How do you make chunk retries safe after a crash? Acceptance evidence covers Assign stable source and business identities, Enforce row and domain uniqueness, Commit effects with consistent progress, Test crash before and after acknowledgment, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Assign stable source and business identities. Enforce row and domain uniqueness.',
        'constraints' => 'The Import & Export · Case 2 implementation answers \'How do you make chunk retries safe after a crash?\' without proving Assign stable source and business identities. The result can appear correct while Test crash before and after acknowledgment remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Import & Export · Case 2 implementation answers \'How do you make chunk retries safe after a crash?\' without proving Assign stable source and business identities. The result can appear correct while Test crash before and after acknowledgment remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Import & Export · Case 2 guarantee no longer holds for the scenario.',
        'prevention' => 'Verify Assign stable source and business identities with a focused assertion, state query, log, metric, or reproducible operational check for Import & Export · Case 2.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify Test crash before and after acknowledgment with a focused assertion, state query, log, metric, or reproducible operational check for Import & Export · Case 2.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Import & Export · Case 2 when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Import & Export · Case 2 when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify Assign stable source and business identities with a focused assertion, state query, log, metric, or reproducible operational check for Import & Export · Case 2.',
      1 => 'Verify Enforce row and domain uniqueness with a focused assertion, state query, log, metric, or reproducible operational check for Import & Export · Case 2.',
      2 => 'Verify Commit effects with consistent progress with a focused assertion, state query, log, metric, or reproducible operational check for Import & Export · Case 2.',
      3 => 'Verify Test crash before and after acknowledgment with a focused assertion, state query, log, metric, or reproducible operational check for Import & Export · Case 2.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'Assign stable source and business identities',
      'description' => 'For Import & Export · Case 2, explain Assign stable source and business identities with concrete evidence such as identity, business and connect that evidence to the decision \'How do you make chunk retries safe after a crash?\'.',
      'terms' => 
      array (
        0 => 'identity',
        1 => 'business',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'identity',
        ),
        1 => 
        array (
          0 => 'business',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'Enforce row and domain uniqueness',
      'description' => 'For Import & Export · Case 2, explain Enforce row and domain uniqueness with concrete evidence such as unique, domain and connect that evidence to the decision \'How do you make chunk retries safe after a crash?\'.',
      'terms' => 
      array (
        0 => 'unique',
        1 => 'domain',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'unique',
        ),
        1 => 
        array (
          0 => 'domain',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'Commit effects with consistent progress',
      'description' => 'For Import & Export · Case 2, explain Commit effects with consistent progress with concrete evidence such as commit, checkpoint and connect that evidence to the decision \'How do you make chunk retries safe after a crash?\'.',
      'terms' => 
      array (
        0 => 'commit',
        1 => 'checkpoint',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'commit',
        ),
        1 => 
        array (
          0 => 'checkpoint',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'Test crash before and after acknowledgment',
      'description' => 'For Import & Export · Case 2, explain Test crash before and after acknowledgment with concrete evidence such as crash, ack and connect that evidence to the decision \'How do you make chunk retries safe after a crash?\'.',
      'terms' => 
      array (
        0 => 'crash',
        1 => 'ack',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'crash',
        ),
        1 => 
        array (
          0 => 'ack',
        ),
      ),
      'weight' => 1,
    ),
  ),
  'sourceKeys' => 
  array (
    0 => 'google-sre',
    1 => 'git-book',
    2 => 'github-actions',
  ),
);
