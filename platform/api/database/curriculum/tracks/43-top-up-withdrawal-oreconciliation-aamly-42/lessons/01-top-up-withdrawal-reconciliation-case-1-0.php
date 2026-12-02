<?php

return array (
  'legacyKey' => '42-0',
  'slug' => 'top-up-withdrawal-reconciliation-case-1-0',
  'title' => 'Top-up Withdrawal Reconciliation · Case 1',
  'position' => 0,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Top-up Withdrawal Reconciliation · Case 1, apply it to the decision \'Model an 80 withdrawal before and after bank settlement.\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Reserve available funds first. Reclassify wallet liability into payout payable.

The core idea
On settlement debit payable and credit cash asset.

Treat Top-up Withdrawal Reconciliation · Case 1 as a contract at the boundary raised by this question: Model an 80 withdrawal before and after bank settlement. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Top-up Withdrawal Reconciliation · Case 1 from the scenario input through the decision point to the result for \'Model an 80 withdrawal before and after bank settlement.\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Top-up Withdrawal Reconciliation · Case 1 and must resolve this concrete requirement: Model an 80 withdrawal before and after bank settlement. Acceptance evidence covers Reserve available funds first, Reclassify wallet liability into payout payable, On settlement debit payable and credit cash asset, Use separate journals for failure or later return, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Top-up Withdrawal Reconciliation · Case 1 decision answers \'Model an 80 withdrawal before and after bank settlement.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Top-up Withdrawal Reconciliation · Case 1 implementation answers \'Model an 80 withdrawal before and after bank settlement.\' without proving Reserve available funds first. The result can appear correct while Use separate journals for failure or later return remains unverified, leaving the exact failure named by the question undetected.

Correct the Top-up Withdrawal Reconciliation · Case 1 design for \'Model an 80 withdrawal before and after bank settlement.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Top-up Withdrawal Reconciliation · Case 1 for \'Model an 80 withdrawal before and after bank settlement.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Reserve available funds first. Reclassify wallet liability into payout payable.',
    'practical_example' => 'The team is implementing Top-up Withdrawal Reconciliation · Case 1 and must resolve this concrete requirement: Model an 80 withdrawal before and after bank settlement. Acceptance evidence covers Reserve available funds first, Reclassify wallet liability into payout payable, On settlement debit payable and credit cash asset, Use separate journals for failure or later return, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'Model an 80 withdrawal before and after bank settlement. Answer requirements: address Reserve available funds first; Reclassify wallet liability into payout payable; On settlement debit payable and credit cash asset; Use separate journals for failure or later return. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Reserve available funds first. Reclassify wallet liability into payout payable. On settlement debit payable and credit cash asset. Reserve available funds first. Reclassify wallet liability into payout payable. The main failure to prevent is: The Top-up Withdrawal Reconciliation · Case 1 implementation answers \'Model an 80 withdrawal before and after bank settlement.\' without proving Reserve available funds first. The result can appear correct while Use separate journals for failure or later return remains unverified, leaving the exact failure named by the question undetected. Verify Reserve available funds first with a focused assertion, state query, log, metric, or reproducible operational check for Top-up Withdrawal Reconciliation · Case 1.',
    'code' => NULL,
    'reference_solution' => 'Reserve available funds first. Reclassify wallet liability into payout payable. On settlement debit payable and credit cash asset. Reserve available funds first. Reclassify wallet liability into payout payable. The main failure to prevent is: The Top-up Withdrawal Reconciliation · Case 1 implementation answers \'Model an 80 withdrawal before and after bank settlement.\' without proving Reserve available funds first. The result can appear correct while Use separate journals for failure or later return remains unverified, leaving the exact failure named by the question undetected. Verify Reserve available funds first with a focused assertion, state query, log, metric, or reproducible operational check for Top-up Withdrawal Reconciliation · Case 1.',
    'common_mistake' => 'The Top-up Withdrawal Reconciliation · Case 1 implementation answers \'Model an 80 withdrawal before and after bank settlement.\' without proving Reserve available funds first. The result can appear correct while Use separate journals for failure or later return remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Top-up Withdrawal Reconciliation · Case 1 implementation answers \'Model an 80 withdrawal before and after bank settlement.\' without proving Reserve available funds first. The result can appear correct while Use separate journals for failure or later return remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'top',
      1 => 'withdrawal',
      2 => 'reconciliation',
      3 => 'case',
      4 => 'hold',
      5 => 'reserve',
      6 => 'payable',
      7 => 'liability',
      8 => 'settlement',
      9 => 'cash',
      10 => 'failure',
      11 => 'return',
      12 => 'journal',
    ),
    'brief' => 'Reserve available funds first. Reclassify wallet liability into payout payable.',
    'definition' => 'Reserve available funds first. Reclassify wallet liability into payout payable. On settlement debit payable and credit cash asset.',
    'overview' => 
    array (
      'summary' => 'Reserve available funds first. Reclassify wallet liability into payout payable.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'Model an 80 withdrawal before and after bank settlement.\' can violate the Top-up Withdrawal Reconciliation · Case 1 guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Top-up Withdrawal Reconciliation · Case 1, apply it to the decision \'Model an 80 withdrawal before and after bank settlement.\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Top-up Withdrawal Reconciliation · Case 1 guarantees for \'Model an 80 withdrawal before and after bank settlement.\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'Reserve available funds first',
        'explanation' => 'For Top-up Withdrawal Reconciliation · Case 1, explain Reserve available funds first with concrete evidence such as hold, reserve and connect that evidence to the decision \'Model an 80 withdrawal before and after bank settlement.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'Reclassify wallet liability into payout payable',
        'explanation' => 'For Top-up Withdrawal Reconciliation · Case 1, explain Reclassify wallet liability into payout payable with concrete evidence such as payable, liability and connect that evidence to the decision \'Model an 80 withdrawal before and after bank settlement.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'On settlement debit payable and credit cash asset',
        'explanation' => 'For Top-up Withdrawal Reconciliation · Case 1, explain On settlement debit payable and credit cash asset with concrete evidence such as settlement, cash and connect that evidence to the decision \'Model an 80 withdrawal before and after bank settlement.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'Use separate journals for failure or later return',
        'explanation' => 'For Top-up Withdrawal Reconciliation · Case 1, explain Use separate journals for failure or later return with concrete evidence such as failure, return, journal and connect that evidence to the decision \'Model an 80 withdrawal before and after bank settlement.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'Model an 80 withdrawal before and after bank settlement.\', locate the first state or assumption that can violate the Top-up Withdrawal Reconciliation · Case 1 guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'On settlement debit payable and credit cash asset.',
          1 => 'Treat Top-up Withdrawal Reconciliation · Case 1 as a contract at the boundary raised by this question: Model an 80 withdrawal before and after bank settlement. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Top-up Withdrawal Reconciliation · Case 1 from the scenario input through the decision point to the result for \'Model an 80 withdrawal before and after bank settlement.\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'Reserve available funds first: For Top-up Withdrawal Reconciliation · Case 1, explain Reserve available funds first with concrete evidence such as hold, reserve and connect that evidence to the decision \'Model an 80 withdrawal before and after bank settlement.\'.',
          1 => 'Reclassify wallet liability into payout payable: For Top-up Withdrawal Reconciliation · Case 1, explain Reclassify wallet liability into payout payable with concrete evidence such as payable, liability and connect that evidence to the decision \'Model an 80 withdrawal before and after bank settlement.\'.',
          2 => 'On settlement debit payable and credit cash asset: For Top-up Withdrawal Reconciliation · Case 1, explain On settlement debit payable and credit cash asset with concrete evidence such as settlement, cash and connect that evidence to the decision \'Model an 80 withdrawal before and after bank settlement.\'.',
          3 => 'Use separate journals for failure or later return: For Top-up Withdrawal Reconciliation · Case 1, explain Use separate journals for failure or later return with concrete evidence such as failure, return, journal and connect that evidence to the decision \'Model an 80 withdrawal before and after bank settlement.\'.',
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
          0 => 'The team is implementing Top-up Withdrawal Reconciliation · Case 1 and must resolve this concrete requirement: Model an 80 withdrawal before and after bank settlement. Acceptance evidence covers Reserve available funds first, Reclassify wallet liability into payout payable, On settlement debit payable and credit cash asset, Use separate journals for failure or later return, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Top-up Withdrawal Reconciliation · Case 1 decision answers \'Model an 80 withdrawal before and after bank settlement.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'Model an 80 withdrawal before and after bank settlement.\'.',
          1 => 'Decision: apply the Top-up Withdrawal Reconciliation · Case 1 rule at the component that owns the invariant.',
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
          0 => 'The Top-up Withdrawal Reconciliation · Case 1 implementation answers \'Model an 80 withdrawal before and after bank settlement.\' without proving Reserve available funds first. The result can appear correct while Use separate journals for failure or later return remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Top-up Withdrawal Reconciliation · Case 1 design for \'Model an 80 withdrawal before and after bank settlement.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Top-up Withdrawal Reconciliation · Case 1 for \'Model an 80 withdrawal before and after bank settlement.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify Reserve available funds first with a focused assertion, state query, log, metric, or reproducible operational check for Top-up Withdrawal Reconciliation · Case 1.',
          1 => 'Verify Reclassify wallet liability into payout payable with a focused assertion, state query, log, metric, or reproducible operational check for Top-up Withdrawal Reconciliation · Case 1.',
          2 => 'Verify On settlement debit payable and credit cash asset with a focused assertion, state query, log, metric, or reproducible operational check for Top-up Withdrawal Reconciliation · Case 1.',
          3 => 'Verify Use separate journals for failure or later return with a focused assertion, state query, log, metric, or reproducible operational check for Top-up Withdrawal Reconciliation · Case 1.',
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
        'title' => 'Reserve available funds first',
        'description' => 'For Top-up Withdrawal Reconciliation · Case 1, explain Reserve available funds first with concrete evidence such as hold, reserve and connect that evidence to the decision \'Model an 80 withdrawal before and after bank settlement.\'.',
      ),
      1 => 
      array (
        'title' => 'Reclassify wallet liability into payout payable',
        'description' => 'For Top-up Withdrawal Reconciliation · Case 1, explain Reclassify wallet liability into payout payable with concrete evidence such as payable, liability and connect that evidence to the decision \'Model an 80 withdrawal before and after bank settlement.\'.',
      ),
      2 => 
      array (
        'title' => 'On settlement debit payable and credit cash asset',
        'description' => 'For Top-up Withdrawal Reconciliation · Case 1, explain On settlement debit payable and credit cash asset with concrete evidence such as settlement, cash and connect that evidence to the decision \'Model an 80 withdrawal before and after bank settlement.\'.',
      ),
      3 => 
      array (
        'title' => 'Use separate journals for failure or later return',
        'description' => 'For Top-up Withdrawal Reconciliation · Case 1, explain Use separate journals for failure or later return with concrete evidence such as failure, return, journal and connect that evidence to the decision \'Model an 80 withdrawal before and after bank settlement.\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Top-up Withdrawal Reconciliation · Case 1 decision',
      'scenario' => 'The team is implementing Top-up Withdrawal Reconciliation · Case 1 and must resolve this concrete requirement: Model an 80 withdrawal before and after bank settlement. Acceptance evidence covers Reserve available funds first, Reclassify wallet liability into payout payable, On settlement debit payable and credit cash asset, Use separate journals for failure or later return, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'Model an 80 withdrawal before and after bank settlement.',
      'decision' => 'Reserve available funds first. Reclassify wallet liability into payout payable.',
      'outcome' => 'An observable result that satisfies the Top-up Withdrawal Reconciliation · Case 1 guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Top-up Withdrawal Reconciliation · Case 1 design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Top-up Withdrawal Reconciliation · Case 1 worked artifact',
        'purpose' => 'Inspect how the Top-up Withdrawal Reconciliation · Case 1 decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Top-up Withdrawal Reconciliation · Case 1 decision must protect.',
        ),
        'content' => 'Decision: Top-up Withdrawal Reconciliation · Case 1
Question: Model an 80 withdrawal before and after bank settlement.
Required guarantee: Reserve available funds first. Reclassify wallet liability into payout payable.
Failure to prevent: The Top-up Withdrawal Reconciliation · Case 1 implementation answers \'Model an 80 withdrawal before and after bank settlement.\' without proving Reserve available funds first. The result can appear correct while Use separate journals for failure or later return remains unverified, leaving the exact failure named by the question undetected.
Evidence: Reserve available funds first; Reclassify wallet liability into payout payable; On settlement debit payable and credit cash asset; Use separate journals for failure or later return',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Top-up Withdrawal Reconciliation · Case 1.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Top-up Withdrawal Reconciliation · Case 1 guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Top-up Withdrawal Reconciliation · Case 1 implementation answers \'Model an 80 withdrawal before and after bank settlement.\' without proving Reserve available funds first. The result can appear correct while Use separate journals for failure or later return remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Top-up Withdrawal Reconciliation · Case 1 result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Top-up Withdrawal Reconciliation · Case 1 and must resolve this concrete requirement: Model an 80 withdrawal before and after bank settlement. Acceptance evidence covers Reserve available funds first, Reclassify wallet liability into payout payable, On settlement debit payable and credit cash asset, Use separate journals for failure or later return, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Top-up Withdrawal Reconciliation · Case 1 implementation answers \'Model an 80 withdrawal before and after bank settlement.\' without proving Reserve available funds first. The result can appear correct while Use separate journals for failure or later return remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify Reserve available funds first with a focused assertion, state query, log, metric, or reproducible operational check for Top-up Withdrawal Reconciliation · Case 1.',
        1 => 'Verify Reclassify wallet liability into payout payable with a focused assertion, state query, log, metric, or reproducible operational check for Top-up Withdrawal Reconciliation · Case 1.',
        2 => 'Verify On settlement debit payable and credit cash asset with a focused assertion, state query, log, metric, or reproducible operational check for Top-up Withdrawal Reconciliation · Case 1.',
        3 => 'Verify Use separate journals for failure or later return with a focused assertion, state query, log, metric, or reproducible operational check for Top-up Withdrawal Reconciliation · Case 1.',
      ),
      'verification' => 
      array (
        0 => 'Verify Reserve available funds first with a focused assertion, state query, log, metric, or reproducible operational check for Top-up Withdrawal Reconciliation · Case 1.',
        1 => 'Verify Reclassify wallet liability into payout payable with a focused assertion, state query, log, metric, or reproducible operational check for Top-up Withdrawal Reconciliation · Case 1.',
        2 => 'Verify On settlement debit payable and credit cash asset with a focused assertion, state query, log, metric, or reproducible operational check for Top-up Withdrawal Reconciliation · Case 1.',
        3 => 'Verify Use separate journals for failure or later return with a focused assertion, state query, log, metric, or reproducible operational check for Top-up Withdrawal Reconciliation · Case 1.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Top-up Withdrawal Reconciliation · Case 1 provide when answering \'Model an 80 withdrawal before and after bank settlement.\'?',
        'answer' => 'Reserve available funds first. Reclassify wallet liability into payout payable. On settlement debit payable and credit cash asset.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Top-up Withdrawal Reconciliation · Case 1 decisions and evidence must be traced for \'Model an 80 withdrawal before and after bank settlement.\'?',
        'answer' => 'Reserve available funds first: For Top-up Withdrawal Reconciliation · Case 1, explain Reserve available funds first with concrete evidence such as hold, reserve and connect that evidence to the decision \'Model an 80 withdrawal before and after bank settlement.\'. Reclassify wallet liability into payout payable: For Top-up Withdrawal Reconciliation · Case 1, explain Reclassify wallet liability into payout payable with concrete evidence such as payable, liability and connect that evidence to the decision \'Model an 80 withdrawal before and after bank settlement.\'. On settlement debit payable and credit cash asset: For Top-up Withdrawal Reconciliation · Case 1, explain On settlement debit payable and credit cash asset with concrete evidence such as settlement, cash and connect that evidence to the decision \'Model an 80 withdrawal before and after bank settlement.\'. Use separate journals for failure or later return: For Top-up Withdrawal Reconciliation · Case 1, explain Use separate journals for failure or later return with concrete evidence such as failure, return, journal and connect that evidence to the decision \'Model an 80 withdrawal before and after bank settlement.\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Top-up Withdrawal Reconciliation · Case 1 to resolve \'Model an 80 withdrawal before and after bank settlement.\'?',
        'answer' => 'The team is implementing Top-up Withdrawal Reconciliation · Case 1 and must resolve this concrete requirement: Model an 80 withdrawal before and after bank settlement. Acceptance evidence covers Reserve available funds first, Reclassify wallet liability into payout payable, On settlement debit payable and credit cash asset, Use separate journals for failure or later return, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Top-up Withdrawal Reconciliation · Case 1 while answering \'Model an 80 withdrawal before and after bank settlement.\', and which evidence confirms recovery?',
        'answer' => 'The Top-up Withdrawal Reconciliation · Case 1 implementation answers \'Model an 80 withdrawal before and after bank settlement.\' without proving Reserve available funds first. The result can appear correct while Use separate journals for failure or later return remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Top-up Withdrawal Reconciliation · Case 1',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Top-up Withdrawal Reconciliation · Case 1 guarantee with the simplest alternative that could answer \'Model an 80 withdrawal before and after bank settlement.\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Top-up Withdrawal Reconciliation · Case 1, trade off Reserve available funds first against implementation complexity and the cost of proving its evidence in production for \'Model an 80 withdrawal before and after bank settlement.\'.',
          1 => 'For Top-up Withdrawal Reconciliation · Case 1, trade off Reclassify wallet liability into payout payable against implementation complexity and the cost of proving its evidence in production for \'Model an 80 withdrawal before and after bank settlement.\'.',
          2 => 'For Top-up Withdrawal Reconciliation · Case 1, trade off On settlement debit payable and credit cash asset against implementation complexity and the cost of proving its evidence in production for \'Model an 80 withdrawal before and after bank settlement.\'.',
          3 => 'For Top-up Withdrawal Reconciliation · Case 1, trade off Use separate journals for failure or later return against implementation complexity and the cost of proving its evidence in production for \'Model an 80 withdrawal before and after bank settlement.\'.',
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
        'term' => 'Reserve available funds first',
        'definition' => 'For Top-up Withdrawal Reconciliation · Case 1, explain Reserve available funds first with concrete evidence such as hold, reserve and connect that evidence to the decision \'Model an 80 withdrawal before and after bank settlement.\'. Evidence vocabulary: hold, reserve.',
      ),
      1 => 
      array (
        'term' => 'Reclassify wallet liability into payout payable',
        'definition' => 'For Top-up Withdrawal Reconciliation · Case 1, explain Reclassify wallet liability into payout payable with concrete evidence such as payable, liability and connect that evidence to the decision \'Model an 80 withdrawal before and after bank settlement.\'. Evidence vocabulary: payable, liability.',
      ),
      2 => 
      array (
        'term' => 'On settlement debit payable and credit cash asset',
        'definition' => 'For Top-up Withdrawal Reconciliation · Case 1, explain On settlement debit payable and credit cash asset with concrete evidence such as settlement, cash and connect that evidence to the decision \'Model an 80 withdrawal before and after bank settlement.\'. Evidence vocabulary: settlement, cash.',
      ),
      3 => 
      array (
        'term' => 'Use separate journals for failure or later return',
        'definition' => 'For Top-up Withdrawal Reconciliation · Case 1, explain Use separate journals for failure or later return with concrete evidence such as failure, return, journal and connect that evidence to the decision \'Model an 80 withdrawal before and after bank settlement.\'. Evidence vocabulary: failure, return, journal.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Top-up Withdrawal Reconciliation · Case 1 provide when answering \'Model an 80 withdrawal before and after bank settlement.\'?',
        'answer' => 'Reserve available funds first. Reclassify wallet liability into payout payable. On settlement debit payable and credit cash asset.',
      ),
      1 => 
      array (
        'question' => 'Which Top-up Withdrawal Reconciliation · Case 1 decisions and evidence must be traced for \'Model an 80 withdrawal before and after bank settlement.\'?',
        'answer' => 'Reserve available funds first: For Top-up Withdrawal Reconciliation · Case 1, explain Reserve available funds first with concrete evidence such as hold, reserve and connect that evidence to the decision \'Model an 80 withdrawal before and after bank settlement.\'. Reclassify wallet liability into payout payable: For Top-up Withdrawal Reconciliation · Case 1, explain Reclassify wallet liability into payout payable with concrete evidence such as payable, liability and connect that evidence to the decision \'Model an 80 withdrawal before and after bank settlement.\'. On settlement debit payable and credit cash asset: For Top-up Withdrawal Reconciliation · Case 1, explain On settlement debit payable and credit cash asset with concrete evidence such as settlement, cash and connect that evidence to the decision \'Model an 80 withdrawal before and after bank settlement.\'. Use separate journals for failure or later return: For Top-up Withdrawal Reconciliation · Case 1, explain Use separate journals for failure or later return with concrete evidence such as failure, return, journal and connect that evidence to the decision \'Model an 80 withdrawal before and after bank settlement.\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Top-up Withdrawal Reconciliation · Case 1 to resolve \'Model an 80 withdrawal before and after bank settlement.\'?',
        'answer' => 'The team is implementing Top-up Withdrawal Reconciliation · Case 1 and must resolve this concrete requirement: Model an 80 withdrawal before and after bank settlement. Acceptance evidence covers Reserve available funds first, Reclassify wallet liability into payout payable, On settlement debit payable and credit cash asset, Use separate journals for failure or later return, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Top-up Withdrawal Reconciliation · Case 1 while answering \'Model an 80 withdrawal before and after bank settlement.\', and which evidence confirms recovery?',
        'answer' => 'The Top-up Withdrawal Reconciliation · Case 1 implementation answers \'Model an 80 withdrawal before and after bank settlement.\' without proving Reserve available funds first. The result can appear correct while Use separate journals for failure or later return remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Top-up Withdrawal Reconciliation · Case 1 and must resolve this concrete requirement: Model an 80 withdrawal before and after bank settlement. Acceptance evidence covers Reserve available funds first, Reclassify wallet liability into payout payable, On settlement debit payable and credit cash asset, Use separate journals for failure or later return, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Reserve available funds first. Reclassify wallet liability into payout payable.',
        'constraints' => 'The Top-up Withdrawal Reconciliation · Case 1 implementation answers \'Model an 80 withdrawal before and after bank settlement.\' without proving Reserve available funds first. The result can appear correct while Use separate journals for failure or later return remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Top-up Withdrawal Reconciliation · Case 1 implementation answers \'Model an 80 withdrawal before and after bank settlement.\' without proving Reserve available funds first. The result can appear correct while Use separate journals for failure or later return remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Top-up Withdrawal Reconciliation · Case 1 guarantee no longer holds for the scenario.',
        'prevention' => 'Verify Reserve available funds first with a focused assertion, state query, log, metric, or reproducible operational check for Top-up Withdrawal Reconciliation · Case 1.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify Use separate journals for failure or later return with a focused assertion, state query, log, metric, or reproducible operational check for Top-up Withdrawal Reconciliation · Case 1.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Top-up Withdrawal Reconciliation · Case 1 when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Top-up Withdrawal Reconciliation · Case 1 when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify Reserve available funds first with a focused assertion, state query, log, metric, or reproducible operational check for Top-up Withdrawal Reconciliation · Case 1.',
      1 => 'Verify Reclassify wallet liability into payout payable with a focused assertion, state query, log, metric, or reproducible operational check for Top-up Withdrawal Reconciliation · Case 1.',
      2 => 'Verify On settlement debit payable and credit cash asset with a focused assertion, state query, log, metric, or reproducible operational check for Top-up Withdrawal Reconciliation · Case 1.',
      3 => 'Verify Use separate journals for failure or later return with a focused assertion, state query, log, metric, or reproducible operational check for Top-up Withdrawal Reconciliation · Case 1.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'Reserve available funds first',
      'description' => 'For Top-up Withdrawal Reconciliation · Case 1, explain Reserve available funds first with concrete evidence such as hold, reserve and connect that evidence to the decision \'Model an 80 withdrawal before and after bank settlement.\'.',
      'terms' => 
      array (
        0 => 'hold',
        1 => 'reserve',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'hold',
        ),
        1 => 
        array (
          0 => 'reserve',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'Reclassify wallet liability into payout payable',
      'description' => 'For Top-up Withdrawal Reconciliation · Case 1, explain Reclassify wallet liability into payout payable with concrete evidence such as payable, liability and connect that evidence to the decision \'Model an 80 withdrawal before and after bank settlement.\'.',
      'terms' => 
      array (
        0 => 'payable',
        1 => 'liability',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'payable',
        ),
        1 => 
        array (
          0 => 'liability',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'On settlement debit payable and credit cash asset',
      'description' => 'For Top-up Withdrawal Reconciliation · Case 1, explain On settlement debit payable and credit cash asset with concrete evidence such as settlement, cash and connect that evidence to the decision \'Model an 80 withdrawal before and after bank settlement.\'.',
      'terms' => 
      array (
        0 => 'settlement',
        1 => 'cash',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'settlement',
        ),
        1 => 
        array (
          0 => 'cash',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'Use separate journals for failure or later return',
      'description' => 'For Top-up Withdrawal Reconciliation · Case 1, explain Use separate journals for failure or later return with concrete evidence such as failure, return, journal and connect that evidence to the decision \'Model an 80 withdrawal before and after bank settlement.\'.',
      'terms' => 
      array (
        0 => 'failure',
        1 => 'return',
        2 => 'journal',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'failure',
        ),
        1 => 
        array (
          0 => 'return',
        ),
        2 => 
        array (
          0 => 'journal',
        ),
      ),
      'weight' => 1,
    ),
  ),
  'sourceKeys' => 
  array (
    0 => 'redis-docs',
    1 => 'google-sre',
    2 => 'github-actions',
  ),
);
