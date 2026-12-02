<?php

return array (
  'legacyKey' => '20-6',
  'slug' => 'backups-replicas-and-recovery-6',
  'title' => 'Backups, replicas and recovery',
  'position' => 6,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Backups, replicas and recovery, apply it to the decision \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'A replica can replicate destructive changes, so keep independent backups and point-in-time recovery capability as required. RPO defines acceptable data loss; RTO defines recovery time.

The core idea
Test restores into an isolated environment, verify integrity and permissions, and measure recovery against those objectives.

Treat Backups, replicas and recovery as a contract at the boundary raised by this question: Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Backups, replicas and recovery from the scenario input through the decision point to the result for \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Backups, replicas and recovery and must resolve this concrete requirement: Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test. Acceptance evidence covers replica propagation, RPO, RTO, restore test, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Backups, replicas and recovery decision answers \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Backups, replicas and recovery implementation answers \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\' without proving replica propagation. The result can appear correct while restore test remains unverified, leaving the exact failure named by the question undetected.

Correct the Backups, replicas and recovery design for \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Backups, replicas and recovery for \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'A replica can replicate destructive changes, so keep independent backups and point-in-time recovery capability as required. RPO defines acceptable data loss; RTO defines recovery time.',
    'practical_example' => 'The team is implementing Backups, replicas and recovery and must resolve this concrete requirement: Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test. Acceptance evidence covers replica propagation, RPO, RTO, restore test, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test. Answer requirements: address replica propagation; RPO; RTO; restore test. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'A replica can replicate destructive changes, so keep independent backups and point-in-time recovery capability as required. RPO defines acceptable data loss; RTO defines recovery time. Test restores into an isolated environment, verify integrity and permissions, and measure recovery against those objectives. A replica can replicate destructive changes, so keep independent backups and point-in-time recovery capability as required. RPO defines acceptable data loss; RTO defines recovery time. The main failure to prevent is: The Backups, replicas and recovery implementation answers \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\' without proving replica propagation. The result can appear correct while restore test remains unverified, leaving the exact failure named by the question undetected. Verify replica propagation with a focused assertion, state query, log, metric, or reproducible operational check for Backups, replicas and recovery.',
    'code' => NULL,
    'reference_solution' => 'A replica can replicate destructive changes, so keep independent backups and point-in-time recovery capability as required. RPO defines acceptable data loss; RTO defines recovery time. Test restores into an isolated environment, verify integrity and permissions, and measure recovery against those objectives. A replica can replicate destructive changes, so keep independent backups and point-in-time recovery capability as required. RPO defines acceptable data loss; RTO defines recovery time. The main failure to prevent is: The Backups, replicas and recovery implementation answers \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\' without proving replica propagation. The result can appear correct while restore test remains unverified, leaving the exact failure named by the question undetected. Verify replica propagation with a focused assertion, state query, log, metric, or reproducible operational check for Backups, replicas and recovery.',
    'common_mistake' => 'The Backups, replicas and recovery implementation answers \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\' without proving replica propagation. The result can appear correct while restore test remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Backups, replicas and recovery implementation answers \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\' without proving replica propagation. The result can appear correct while restore test remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'backups',
      1 => 'replicas',
      2 => 'and',
      3 => 'recovery',
      4 => 'replica',
      5 => 'delete',
      6 => 'rpo',
      7 => 'rto',
      8 => 'restore',
      9 => 'test',
    ),
    'brief' => 'A replica can replicate destructive changes, so keep independent backups and point-in-time recovery capability as required. RPO defines acceptable data loss; RTO defines recovery time.',
    'definition' => 'A replica can replicate destructive changes, so keep independent backups and point-in-time recovery capability as required. RPO defines acceptable data loss; RTO defines recovery time. Test restores into an isolated environment, verify integrity and permissions, and measure recovery against those objectives.',
    'overview' => 
    array (
      'summary' => 'A replica can replicate destructive changes, so keep independent backups and point-in-time recovery capability as required. RPO defines acceptable data loss; RTO defines recovery time.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\' can violate the Backups, replicas and recovery guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Backups, replicas and recovery, apply it to the decision \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Backups, replicas and recovery guarantees for \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'replica propagation',
        'explanation' => 'For Backups, replicas and recovery, explain replica propagation with concrete evidence such as replica, delete and connect that evidence to the decision \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'RPO',
        'explanation' => 'For Backups, replicas and recovery, explain RPO with concrete evidence such as rpo and connect that evidence to the decision \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'RTO',
        'explanation' => 'For Backups, replicas and recovery, explain RTO with concrete evidence such as rto and connect that evidence to the decision \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'restore test',
        'explanation' => 'For Backups, replicas and recovery, explain restore test with concrete evidence such as restore, test and connect that evidence to the decision \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\', locate the first state or assumption that can violate the Backups, replicas and recovery guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Test restores into an isolated environment, verify integrity and permissions, and measure recovery against those objectives.',
          1 => 'Treat Backups, replicas and recovery as a contract at the boundary raised by this question: Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Backups, replicas and recovery from the scenario input through the decision point to the result for \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'replica propagation: For Backups, replicas and recovery, explain replica propagation with concrete evidence such as replica, delete and connect that evidence to the decision \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\'.',
          1 => 'RPO: For Backups, replicas and recovery, explain RPO with concrete evidence such as rpo and connect that evidence to the decision \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\'.',
          2 => 'RTO: For Backups, replicas and recovery, explain RTO with concrete evidence such as rto and connect that evidence to the decision \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\'.',
          3 => 'restore test: For Backups, replicas and recovery, explain restore test with concrete evidence such as restore, test and connect that evidence to the decision \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\'.',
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
          0 => 'The team is implementing Backups, replicas and recovery and must resolve this concrete requirement: Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test. Acceptance evidence covers replica propagation, RPO, RTO, restore test, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Backups, replicas and recovery decision answers \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\'.',
          1 => 'Decision: apply the Backups, replicas and recovery rule at the component that owns the invariant.',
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
          0 => 'The Backups, replicas and recovery implementation answers \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\' without proving replica propagation. The result can appear correct while restore test remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Backups, replicas and recovery design for \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Backups, replicas and recovery for \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify replica propagation with a focused assertion, state query, log, metric, or reproducible operational check for Backups, replicas and recovery.',
          1 => 'Verify RPO with a focused assertion, state query, log, metric, or reproducible operational check for Backups, replicas and recovery.',
          2 => 'Verify RTO with a focused assertion, state query, log, metric, or reproducible operational check for Backups, replicas and recovery.',
          3 => 'Verify restore test with a focused assertion, state query, log, metric, or reproducible operational check for Backups, replicas and recovery.',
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
        'title' => 'replica propagation',
        'description' => 'For Backups, replicas and recovery, explain replica propagation with concrete evidence such as replica, delete and connect that evidence to the decision \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\'.',
      ),
      1 => 
      array (
        'title' => 'RPO',
        'description' => 'For Backups, replicas and recovery, explain RPO with concrete evidence such as rpo and connect that evidence to the decision \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\'.',
      ),
      2 => 
      array (
        'title' => 'RTO',
        'description' => 'For Backups, replicas and recovery, explain RTO with concrete evidence such as rto and connect that evidence to the decision \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\'.',
      ),
      3 => 
      array (
        'title' => 'restore test',
        'description' => 'For Backups, replicas and recovery, explain restore test with concrete evidence such as restore, test and connect that evidence to the decision \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Backups, replicas and recovery decision',
      'scenario' => 'The team is implementing Backups, replicas and recovery and must resolve this concrete requirement: Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test. Acceptance evidence covers replica propagation, RPO, RTO, restore test, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.',
      'decision' => 'A replica can replicate destructive changes, so keep independent backups and point-in-time recovery capability as required. RPO defines acceptable data loss; RTO defines recovery time.',
      'outcome' => 'An observable result that satisfies the Backups, replicas and recovery guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Backups, replicas and recovery design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Backups, replicas and recovery worked artifact',
        'purpose' => 'Inspect how the Backups, replicas and recovery decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Backups, replicas and recovery decision must protect.',
        ),
        'content' => 'Decision: Backups, replicas and recovery
Question: Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.
Required guarantee: A replica can replicate destructive changes, so keep independent backups and point-in-time recovery capability as required. RPO defines acceptable data loss; RTO defines recovery time.
Failure to prevent: The Backups, replicas and recovery implementation answers \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\' without proving replica propagation. The result can appear correct while restore test remains unverified, leaving the exact failure named by the question undetected.
Evidence: replica propagation; RPO; RTO; restore test',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Backups, replicas and recovery.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Backups, replicas and recovery guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Backups, replicas and recovery implementation answers \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\' without proving replica propagation. The result can appear correct while restore test remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Backups, replicas and recovery result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Backups, replicas and recovery and must resolve this concrete requirement: Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test. Acceptance evidence covers replica propagation, RPO, RTO, restore test, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Backups, replicas and recovery implementation answers \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\' without proving replica propagation. The result can appear correct while restore test remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify replica propagation with a focused assertion, state query, log, metric, or reproducible operational check for Backups, replicas and recovery.',
        1 => 'Verify RPO with a focused assertion, state query, log, metric, or reproducible operational check for Backups, replicas and recovery.',
        2 => 'Verify RTO with a focused assertion, state query, log, metric, or reproducible operational check for Backups, replicas and recovery.',
        3 => 'Verify restore test with a focused assertion, state query, log, metric, or reproducible operational check for Backups, replicas and recovery.',
      ),
      'verification' => 
      array (
        0 => 'Verify replica propagation with a focused assertion, state query, log, metric, or reproducible operational check for Backups, replicas and recovery.',
        1 => 'Verify RPO with a focused assertion, state query, log, metric, or reproducible operational check for Backups, replicas and recovery.',
        2 => 'Verify RTO with a focused assertion, state query, log, metric, or reproducible operational check for Backups, replicas and recovery.',
        3 => 'Verify restore test with a focused assertion, state query, log, metric, or reproducible operational check for Backups, replicas and recovery.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Backups, replicas and recovery provide when answering \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\'?',
        'answer' => 'A replica can replicate destructive changes, so keep independent backups and point-in-time recovery capability as required. RPO defines acceptable data loss; RTO defines recovery time. Test restores into an isolated environment, verify integrity and permissions, and measure recovery against those objectives.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Backups, replicas and recovery decisions and evidence must be traced for \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\'?',
        'answer' => 'replica propagation: For Backups, replicas and recovery, explain replica propagation with concrete evidence such as replica, delete and connect that evidence to the decision \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\'. RPO: For Backups, replicas and recovery, explain RPO with concrete evidence such as rpo and connect that evidence to the decision \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\'. RTO: For Backups, replicas and recovery, explain RTO with concrete evidence such as rto and connect that evidence to the decision \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\'. restore test: For Backups, replicas and recovery, explain restore test with concrete evidence such as restore, test and connect that evidence to the decision \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Backups, replicas and recovery to resolve \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\'?',
        'answer' => 'The team is implementing Backups, replicas and recovery and must resolve this concrete requirement: Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test. Acceptance evidence covers replica propagation, RPO, RTO, restore test, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Backups, replicas and recovery while answering \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\', and which evidence confirms recovery?',
        'answer' => 'The Backups, replicas and recovery implementation answers \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\' without proving replica propagation. The result can appear correct while restore test remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Backups, replicas and recovery',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Backups, replicas and recovery guarantee with the simplest alternative that could answer \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Backups, replicas and recovery, trade off replica propagation against implementation complexity and the cost of proving its evidence in production for \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\'.',
          1 => 'For Backups, replicas and recovery, trade off RPO against implementation complexity and the cost of proving its evidence in production for \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\'.',
          2 => 'For Backups, replicas and recovery, trade off RTO against implementation complexity and the cost of proving its evidence in production for \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\'.',
          3 => 'For Backups, replicas and recovery, trade off restore test against implementation complexity and the cost of proving its evidence in production for \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\'.',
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
        'term' => 'replica propagation',
        'definition' => 'For Backups, replicas and recovery, explain replica propagation with concrete evidence such as replica, delete and connect that evidence to the decision \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\'. Evidence vocabulary: replica, delete.',
      ),
      1 => 
      array (
        'term' => 'RPO',
        'definition' => 'For Backups, replicas and recovery, explain RPO with concrete evidence such as rpo and connect that evidence to the decision \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\'. Evidence vocabulary: rpo.',
      ),
      2 => 
      array (
        'term' => 'RTO',
        'definition' => 'For Backups, replicas and recovery, explain RTO with concrete evidence such as rto and connect that evidence to the decision \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\'. Evidence vocabulary: rto.',
      ),
      3 => 
      array (
        'term' => 'restore test',
        'definition' => 'For Backups, replicas and recovery, explain restore test with concrete evidence such as restore, test and connect that evidence to the decision \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\'. Evidence vocabulary: restore, test.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Backups, replicas and recovery provide when answering \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\'?',
        'answer' => 'A replica can replicate destructive changes, so keep independent backups and point-in-time recovery capability as required. RPO defines acceptable data loss; RTO defines recovery time. Test restores into an isolated environment, verify integrity and permissions, and measure recovery against those objectives.',
      ),
      1 => 
      array (
        'question' => 'Which Backups, replicas and recovery decisions and evidence must be traced for \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\'?',
        'answer' => 'replica propagation: For Backups, replicas and recovery, explain replica propagation with concrete evidence such as replica, delete and connect that evidence to the decision \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\'. RPO: For Backups, replicas and recovery, explain RPO with concrete evidence such as rpo and connect that evidence to the decision \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\'. RTO: For Backups, replicas and recovery, explain RTO with concrete evidence such as rto and connect that evidence to the decision \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\'. restore test: For Backups, replicas and recovery, explain restore test with concrete evidence such as restore, test and connect that evidence to the decision \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Backups, replicas and recovery to resolve \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\'?',
        'answer' => 'The team is implementing Backups, replicas and recovery and must resolve this concrete requirement: Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test. Acceptance evidence covers replica propagation, RPO, RTO, restore test, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Backups, replicas and recovery while answering \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\', and which evidence confirms recovery?',
        'answer' => 'The Backups, replicas and recovery implementation answers \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\' without proving replica propagation. The result can appear correct while restore test remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Backups, replicas and recovery and must resolve this concrete requirement: Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test. Acceptance evidence covers replica propagation, RPO, RTO, restore test, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'A replica can replicate destructive changes, so keep independent backups and point-in-time recovery capability as required. RPO defines acceptable data loss; RTO defines recovery time.',
        'constraints' => 'The Backups, replicas and recovery implementation answers \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\' without proving replica propagation. The result can appear correct while restore test remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Backups, replicas and recovery implementation answers \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\' without proving replica propagation. The result can appear correct while restore test remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Backups, replicas and recovery guarantee no longer holds for the scenario.',
        'prevention' => 'Verify replica propagation with a focused assertion, state query, log, metric, or reproducible operational check for Backups, replicas and recovery.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify restore test with a focused assertion, state query, log, metric, or reproducible operational check for Backups, replicas and recovery.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Backups, replicas and recovery when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Backups, replicas and recovery when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify replica propagation with a focused assertion, state query, log, metric, or reproducible operational check for Backups, replicas and recovery.',
      1 => 'Verify RPO with a focused assertion, state query, log, metric, or reproducible operational check for Backups, replicas and recovery.',
      2 => 'Verify RTO with a focused assertion, state query, log, metric, or reproducible operational check for Backups, replicas and recovery.',
      3 => 'Verify restore test with a focused assertion, state query, log, metric, or reproducible operational check for Backups, replicas and recovery.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'replica propagation',
      'description' => 'For Backups, replicas and recovery, explain replica propagation with concrete evidence such as replica, delete and connect that evidence to the decision \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\'.',
      'terms' => 
      array (
        0 => 'replica',
        1 => 'delete',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'replica',
        ),
        1 => 
        array (
          0 => 'delete',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'RPO',
      'description' => 'For Backups, replicas and recovery, explain RPO with concrete evidence such as rpo and connect that evidence to the decision \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\'.',
      'terms' => 
      array (
        0 => 'rpo',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'rpo',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'RTO',
      'description' => 'For Backups, replicas and recovery, explain RTO with concrete evidence such as rto and connect that evidence to the decision \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\'.',
      'terms' => 
      array (
        0 => 'rto',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'rto',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'restore test',
      'description' => 'For Backups, replicas and recovery, explain restore test with concrete evidence such as restore, test and connect that evidence to the decision \'Why is a read replica not a sufficient backup? Define RPO, RTO and a useful restore test.\'.',
      'terms' => 
      array (
        0 => 'restore',
        1 => 'test',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'restore',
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
    0 => 'http-semantics',
    1 => 'google-sre',
    2 => 'github-actions',
  ),
);
