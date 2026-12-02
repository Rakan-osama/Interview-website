<?php

return array (
  'legacyKey' => '41-0',
  'slug' => 'wallet-p2p-case-1-0',
  'title' => 'Wallet & P2P · Case 1',
  'position' => 0,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Wallet & P2P · Case 1, apply it to the decision \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Available is 40 before any transfer. Serialize or version-guard current source balance.

The core idea
One transfer succeeds and leaves available 10.

Treat Wallet & P2P · Case 1 as a contract at the boundary raised by this question: A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Wallet & P2P · Case 1 from the scenario input through the decision point to the result for \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Wallet & P2P · Case 1 and must resolve this concrete requirement: A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result. Acceptance evidence covers Available is 40 before any transfer, Serialize or version-guard current source balance, One transfer succeeds and leaves available 10, Reject the second without partial entries, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Wallet & P2P · Case 1 decision answers \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Wallet & P2P · Case 1 implementation answers \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\' without proving Available is 40 before any transfer. The result can appear correct while Reject the second without partial entries remains unverified, leaving the exact failure named by the question undetected.

Correct the Wallet & P2P · Case 1 design for \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Wallet & P2P · Case 1 for \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Available is 40 before any transfer. Serialize or version-guard current source balance.',
    'practical_example' => 'The team is implementing Wallet & P2P · Case 1 and must resolve this concrete requirement: A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result. Acceptance evidence covers Available is 40 before any transfer, Serialize or version-guard current source balance, One transfer succeeds and leaves available 10, Reject the second without partial entries, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result. Answer requirements: address Available is 40 before any transfer; Serialize or version-guard current source balance; One transfer succeeds and leaves available 10; Reject the second without partial entries. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Available is 40 before any transfer. Serialize or version-guard current source balance. One transfer succeeds and leaves available 10. Available is 40 before any transfer. Serialize or version-guard current source balance. The main failure to prevent is: The Wallet & P2P · Case 1 implementation answers \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\' without proving Available is 40 before any transfer. The result can appear correct while Reject the second without partial entries remains unverified, leaving the exact failure named by the question undetected. Verify Available is 40 before any transfer with a focused assertion, state query, log, metric, or reproducible operational check for Wallet & P2P · Case 1.',
    'code' => NULL,
    'reference_solution' => 'Available is 40 before any transfer. Serialize or version-guard current source balance. One transfer succeeds and leaves available 10. Available is 40 before any transfer. Serialize or version-guard current source balance. The main failure to prevent is: The Wallet & P2P · Case 1 implementation answers \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\' without proving Available is 40 before any transfer. The result can appear correct while Reject the second without partial entries remains unverified, leaving the exact failure named by the question undetected. Verify Available is 40 before any transfer with a focused assertion, state query, log, metric, or reproducible operational check for Wallet & P2P · Case 1.',
    'common_mistake' => 'The Wallet & P2P · Case 1 implementation answers \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\' without proving Available is 40 before any transfer. The result can appear correct while Reject the second without partial entries remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Wallet & P2P · Case 1 implementation answers \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\' without proving Available is 40 before any transfer. The result can appear correct while Reject the second without partial entries remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'wallet',
      1 => 'p2p',
      2 => 'case',
      3 => 'available',
      4 => 'lock',
      5 => 'version',
      6 => 'guard',
      7 => 'one',
      8 => 'reject',
      9 => 'atomic',
    ),
    'brief' => 'Available is 40 before any transfer. Serialize or version-guard current source balance.',
    'definition' => 'Available is 40 before any transfer. Serialize or version-guard current source balance. One transfer succeeds and leaves available 10.',
    'overview' => 
    array (
      'summary' => 'Available is 40 before any transfer. Serialize or version-guard current source balance.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\' can violate the Wallet & P2P · Case 1 guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Wallet & P2P · Case 1, apply it to the decision \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Wallet & P2P · Case 1 guarantees for \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'Available is 40 before any transfer',
        'explanation' => 'For Wallet & P2P · Case 1, explain Available is 40 before any transfer with concrete evidence such as available, 40 and connect that evidence to the decision \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'Serialize or version-guard current source balance',
        'explanation' => 'For Wallet & P2P · Case 1, explain Serialize or version-guard current source balance with concrete evidence such as lock, version, guard and connect that evidence to the decision \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'One transfer succeeds and leaves available 10',
        'explanation' => 'For Wallet & P2P · Case 1, explain One transfer succeeds and leaves available 10 with concrete evidence such as 10, one and connect that evidence to the decision \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'Reject the second without partial entries',
        'explanation' => 'For Wallet & P2P · Case 1, explain Reject the second without partial entries with concrete evidence such as reject, atomic and connect that evidence to the decision \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\', locate the first state or assumption that can violate the Wallet & P2P · Case 1 guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'One transfer succeeds and leaves available 10.',
          1 => 'Treat Wallet & P2P · Case 1 as a contract at the boundary raised by this question: A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Wallet & P2P · Case 1 from the scenario input through the decision point to the result for \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'Available is 40 before any transfer: For Wallet & P2P · Case 1, explain Available is 40 before any transfer with concrete evidence such as available, 40 and connect that evidence to the decision \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\'.',
          1 => 'Serialize or version-guard current source balance: For Wallet & P2P · Case 1, explain Serialize or version-guard current source balance with concrete evidence such as lock, version, guard and connect that evidence to the decision \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\'.',
          2 => 'One transfer succeeds and leaves available 10: For Wallet & P2P · Case 1, explain One transfer succeeds and leaves available 10 with concrete evidence such as 10, one and connect that evidence to the decision \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\'.',
          3 => 'Reject the second without partial entries: For Wallet & P2P · Case 1, explain Reject the second without partial entries with concrete evidence such as reject, atomic and connect that evidence to the decision \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\'.',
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
          0 => 'The team is implementing Wallet & P2P · Case 1 and must resolve this concrete requirement: A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result. Acceptance evidence covers Available is 40 before any transfer, Serialize or version-guard current source balance, One transfer succeeds and leaves available 10, Reject the second without partial entries, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Wallet & P2P · Case 1 decision answers \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\'.',
          1 => 'Decision: apply the Wallet & P2P · Case 1 rule at the component that owns the invariant.',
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
          0 => 'The Wallet & P2P · Case 1 implementation answers \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\' without proving Available is 40 before any transfer. The result can appear correct while Reject the second without partial entries remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Wallet & P2P · Case 1 design for \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Wallet & P2P · Case 1 for \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify Available is 40 before any transfer with a focused assertion, state query, log, metric, or reproducible operational check for Wallet & P2P · Case 1.',
          1 => 'Verify Serialize or version-guard current source balance with a focused assertion, state query, log, metric, or reproducible operational check for Wallet & P2P · Case 1.',
          2 => 'Verify One transfer succeeds and leaves available 10 with a focused assertion, state query, log, metric, or reproducible operational check for Wallet & P2P · Case 1.',
          3 => 'Verify Reject the second without partial entries with a focused assertion, state query, log, metric, or reproducible operational check for Wallet & P2P · Case 1.',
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
        'title' => 'Available is 40 before any transfer',
        'description' => 'For Wallet & P2P · Case 1, explain Available is 40 before any transfer with concrete evidence such as available, 40 and connect that evidence to the decision \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\'.',
      ),
      1 => 
      array (
        'title' => 'Serialize or version-guard current source balance',
        'description' => 'For Wallet & P2P · Case 1, explain Serialize or version-guard current source balance with concrete evidence such as lock, version, guard and connect that evidence to the decision \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\'.',
      ),
      2 => 
      array (
        'title' => 'One transfer succeeds and leaves available 10',
        'description' => 'For Wallet & P2P · Case 1, explain One transfer succeeds and leaves available 10 with concrete evidence such as 10, one and connect that evidence to the decision \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\'.',
      ),
      3 => 
      array (
        'title' => 'Reject the second without partial entries',
        'description' => 'For Wallet & P2P · Case 1, explain Reject the second without partial entries with concrete evidence such as reject, atomic and connect that evidence to the decision \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Wallet & P2P · Case 1 decision',
      'scenario' => 'The team is implementing Wallet & P2P · Case 1 and must resolve this concrete requirement: A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result. Acceptance evidence covers Available is 40 before any transfer, Serialize or version-guard current source balance, One transfer succeeds and leaves available 10, Reject the second without partial entries, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.',
      'decision' => 'Available is 40 before any transfer. Serialize or version-guard current source balance.',
      'outcome' => 'An observable result that satisfies the Wallet & P2P · Case 1 guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Wallet & P2P · Case 1 design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Wallet & P2P · Case 1 worked artifact',
        'purpose' => 'Inspect how the Wallet & P2P · Case 1 decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Wallet & P2P · Case 1 decision must protect.',
        ),
        'content' => 'Decision: Wallet & P2P · Case 1
Question: A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.
Required guarantee: Available is 40 before any transfer. Serialize or version-guard current source balance.
Failure to prevent: The Wallet & P2P · Case 1 implementation answers \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\' without proving Available is 40 before any transfer. The result can appear correct while Reject the second without partial entries remains unverified, leaving the exact failure named by the question undetected.
Evidence: Available is 40 before any transfer; Serialize or version-guard current source balance; One transfer succeeds and leaves available 10; Reject the second without partial entries',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Wallet & P2P · Case 1.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Wallet & P2P · Case 1 guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Wallet & P2P · Case 1 implementation answers \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\' without proving Available is 40 before any transfer. The result can appear correct while Reject the second without partial entries remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Wallet & P2P · Case 1 result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Wallet & P2P · Case 1 and must resolve this concrete requirement: A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result. Acceptance evidence covers Available is 40 before any transfer, Serialize or version-guard current source balance, One transfer succeeds and leaves available 10, Reject the second without partial entries, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Wallet & P2P · Case 1 implementation answers \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\' without proving Available is 40 before any transfer. The result can appear correct while Reject the second without partial entries remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify Available is 40 before any transfer with a focused assertion, state query, log, metric, or reproducible operational check for Wallet & P2P · Case 1.',
        1 => 'Verify Serialize or version-guard current source balance with a focused assertion, state query, log, metric, or reproducible operational check for Wallet & P2P · Case 1.',
        2 => 'Verify One transfer succeeds and leaves available 10 with a focused assertion, state query, log, metric, or reproducible operational check for Wallet & P2P · Case 1.',
        3 => 'Verify Reject the second without partial entries with a focused assertion, state query, log, metric, or reproducible operational check for Wallet & P2P · Case 1.',
      ),
      'verification' => 
      array (
        0 => 'Verify Available is 40 before any transfer with a focused assertion, state query, log, metric, or reproducible operational check for Wallet & P2P · Case 1.',
        1 => 'Verify Serialize or version-guard current source balance with a focused assertion, state query, log, metric, or reproducible operational check for Wallet & P2P · Case 1.',
        2 => 'Verify One transfer succeeds and leaves available 10 with a focused assertion, state query, log, metric, or reproducible operational check for Wallet & P2P · Case 1.',
        3 => 'Verify Reject the second without partial entries with a focused assertion, state query, log, metric, or reproducible operational check for Wallet & P2P · Case 1.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Wallet & P2P · Case 1 provide when answering \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\'?',
        'answer' => 'Available is 40 before any transfer. Serialize or version-guard current source balance. One transfer succeeds and leaves available 10.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Wallet & P2P · Case 1 decisions and evidence must be traced for \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\'?',
        'answer' => 'Available is 40 before any transfer: For Wallet & P2P · Case 1, explain Available is 40 before any transfer with concrete evidence such as available, 40 and connect that evidence to the decision \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\'. Serialize or version-guard current source balance: For Wallet & P2P · Case 1, explain Serialize or version-guard current source balance with concrete evidence such as lock, version, guard and connect that evidence to the decision \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\'. One transfer succeeds and leaves available 10: For Wallet & P2P · Case 1, explain One transfer succeeds and leaves available 10 with concrete evidence such as 10, one and connect that evidence to the decision \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\'. Reject the second without partial entries: For Wallet & P2P · Case 1, explain Reject the second without partial entries with concrete evidence such as reject, atomic and connect that evidence to the decision \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Wallet & P2P · Case 1 to resolve \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\'?',
        'answer' => 'The team is implementing Wallet & P2P · Case 1 and must resolve this concrete requirement: A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result. Acceptance evidence covers Available is 40 before any transfer, Serialize or version-guard current source balance, One transfer succeeds and leaves available 10, Reject the second without partial entries, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Wallet & P2P · Case 1 while answering \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\', and which evidence confirms recovery?',
        'answer' => 'The Wallet & P2P · Case 1 implementation answers \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\' without proving Available is 40 before any transfer. The result can appear correct while Reject the second without partial entries remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Wallet & P2P · Case 1',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Wallet & P2P · Case 1 guarantee with the simplest alternative that could answer \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Wallet & P2P · Case 1, trade off Available is 40 before any transfer against implementation complexity and the cost of proving its evidence in production for \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\'.',
          1 => 'For Wallet & P2P · Case 1, trade off Serialize or version-guard current source balance against implementation complexity and the cost of proving its evidence in production for \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\'.',
          2 => 'For Wallet & P2P · Case 1, trade off One transfer succeeds and leaves available 10 against implementation complexity and the cost of proving its evidence in production for \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\'.',
          3 => 'For Wallet & P2P · Case 1, trade off Reject the second without partial entries against implementation complexity and the cost of proving its evidence in production for \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\'.',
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
        'term' => 'Available is 40 before any transfer',
        'definition' => 'For Wallet & P2P · Case 1, explain Available is 40 before any transfer with concrete evidence such as available, 40 and connect that evidence to the decision \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\'. Evidence vocabulary: available, 40.',
      ),
      1 => 
      array (
        'term' => 'Serialize or version-guard current source balance',
        'definition' => 'For Wallet & P2P · Case 1, explain Serialize or version-guard current source balance with concrete evidence such as lock, version, guard and connect that evidence to the decision \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\'. Evidence vocabulary: lock, version, guard.',
      ),
      2 => 
      array (
        'term' => 'One transfer succeeds and leaves available 10',
        'definition' => 'For Wallet & P2P · Case 1, explain One transfer succeeds and leaves available 10 with concrete evidence such as 10, one and connect that evidence to the decision \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\'. Evidence vocabulary: 10, one.',
      ),
      3 => 
      array (
        'term' => 'Reject the second without partial entries',
        'definition' => 'For Wallet & P2P · Case 1, explain Reject the second without partial entries with concrete evidence such as reject, atomic and connect that evidence to the decision \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\'. Evidence vocabulary: reject, atomic.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Wallet & P2P · Case 1 provide when answering \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\'?',
        'answer' => 'Available is 40 before any transfer. Serialize or version-guard current source balance. One transfer succeeds and leaves available 10.',
      ),
      1 => 
      array (
        'question' => 'Which Wallet & P2P · Case 1 decisions and evidence must be traced for \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\'?',
        'answer' => 'Available is 40 before any transfer: For Wallet & P2P · Case 1, explain Available is 40 before any transfer with concrete evidence such as available, 40 and connect that evidence to the decision \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\'. Serialize or version-guard current source balance: For Wallet & P2P · Case 1, explain Serialize or version-guard current source balance with concrete evidence such as lock, version, guard and connect that evidence to the decision \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\'. One transfer succeeds and leaves available 10: For Wallet & P2P · Case 1, explain One transfer succeeds and leaves available 10 with concrete evidence such as 10, one and connect that evidence to the decision \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\'. Reject the second without partial entries: For Wallet & P2P · Case 1, explain Reject the second without partial entries with concrete evidence such as reject, atomic and connect that evidence to the decision \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Wallet & P2P · Case 1 to resolve \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\'?',
        'answer' => 'The team is implementing Wallet & P2P · Case 1 and must resolve this concrete requirement: A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result. Acceptance evidence covers Available is 40 before any transfer, Serialize or version-guard current source balance, One transfer succeeds and leaves available 10, Reject the second without partial entries, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Wallet & P2P · Case 1 while answering \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\', and which evidence confirms recovery?',
        'answer' => 'The Wallet & P2P · Case 1 implementation answers \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\' without proving Available is 40 before any transfer. The result can appear correct while Reject the second without partial entries remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Wallet & P2P · Case 1 and must resolve this concrete requirement: A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result. Acceptance evidence covers Available is 40 before any transfer, Serialize or version-guard current source balance, One transfer succeeds and leaves available 10, Reject the second without partial entries, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Available is 40 before any transfer. Serialize or version-guard current source balance.',
        'constraints' => 'The Wallet & P2P · Case 1 implementation answers \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\' without proving Available is 40 before any transfer. The result can appear correct while Reject the second without partial entries remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Wallet & P2P · Case 1 implementation answers \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\' without proving Available is 40 before any transfer. The result can appear correct while Reject the second without partial entries remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Wallet & P2P · Case 1 guarantee no longer holds for the scenario.',
        'prevention' => 'Verify Available is 40 before any transfer with a focused assertion, state query, log, metric, or reproducible operational check for Wallet & P2P · Case 1.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify Reject the second without partial entries with a focused assertion, state query, log, metric, or reproducible operational check for Wallet & P2P · Case 1.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Wallet & P2P · Case 1 when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Wallet & P2P · Case 1 when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify Available is 40 before any transfer with a focused assertion, state query, log, metric, or reproducible operational check for Wallet & P2P · Case 1.',
      1 => 'Verify Serialize or version-guard current source balance with a focused assertion, state query, log, metric, or reproducible operational check for Wallet & P2P · Case 1.',
      2 => 'Verify One transfer succeeds and leaves available 10 with a focused assertion, state query, log, metric, or reproducible operational check for Wallet & P2P · Case 1.',
      3 => 'Verify Reject the second without partial entries with a focused assertion, state query, log, metric, or reproducible operational check for Wallet & P2P · Case 1.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'Available is 40 before any transfer',
      'description' => 'For Wallet & P2P · Case 1, explain Available is 40 before any transfer with concrete evidence such as available, 40 and connect that evidence to the decision \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\'.',
      'terms' => 
      array (
        0 => 'available',
        1 => '40',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'available',
        ),
        1 => 
        array (
          0 => '40',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'Serialize or version-guard current source balance',
      'description' => 'For Wallet & P2P · Case 1, explain Serialize or version-guard current source balance with concrete evidence such as lock, version, guard and connect that evidence to the decision \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\'.',
      'terms' => 
      array (
        0 => 'lock',
        1 => 'version',
        2 => 'guard',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'lock',
        ),
        1 => 
        array (
          0 => 'version',
        ),
        2 => 
        array (
          0 => 'guard',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'One transfer succeeds and leaves available 10',
      'description' => 'For Wallet & P2P · Case 1, explain One transfer succeeds and leaves available 10 with concrete evidence such as 10, one and connect that evidence to the decision \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\'.',
      'terms' => 
      array (
        0 => '10',
        1 => 'one',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => '10',
        ),
        1 => 
        array (
          0 => 'one',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'Reject the second without partial entries',
      'description' => 'For Wallet & P2P · Case 1, explain Reject the second without partial entries with concrete evidence such as reject, atomic and connect that evidence to the decision \'A wallet has posted 100 and holds 60. Two transfers of 30 arrive. Design the result.\'.',
      'terms' => 
      array (
        0 => 'reject',
        1 => 'atomic',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'reject',
        ),
        1 => 
        array (
          0 => 'atomic',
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
