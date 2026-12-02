<?php

return array (
  'legacyKey' => '46-0',
  'slug' => 'marketplace-case-1-0',
  'title' => 'Marketplace · Case 1',
  'position' => 0,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Marketplace · Case 1, apply it to the decision \'A buyer pays 100 with a platform fee of 10. How do you model the split?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Persist gross 100, seller allocation 90 and fee 10. Keep the commission rule snapshot.

The core idea
Record seller payable separately from platform revenue.

Treat Marketplace · Case 1 as a contract at the boundary raised by this question: A buyer pays 100 with a platform fee of 10. How do you model the split? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Marketplace · Case 1 from the scenario input through the decision point to the result for \'A buyer pays 100 with a platform fee of 10. How do you model the split?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Marketplace · Case 1 and must resolve this concrete requirement: A buyer pays 100 with a platform fee of 10. How do you model the split? Acceptance evidence covers Persist gross 100, seller allocation 90 and fee 10, Keep the commission rule snapshot, Record seller payable separately from platform revenue, Account for provider fees and settlement separately, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Marketplace · Case 1 decision answers \'A buyer pays 100 with a platform fee of 10. How do you model the split?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Marketplace · Case 1 implementation answers \'A buyer pays 100 with a platform fee of 10. How do you model the split?\' without proving Persist gross 100, seller allocation 90 and fee 10. The result can appear correct while Account for provider fees and settlement separately remains unverified, leaving the exact failure named by the question undetected.

Correct the Marketplace · Case 1 design for \'A buyer pays 100 with a platform fee of 10. How do you model the split?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Marketplace · Case 1 for \'A buyer pays 100 with a platform fee of 10. How do you model the split?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Persist gross 100, seller allocation 90 and fee 10. Keep the commission rule snapshot.',
    'practical_example' => 'The team is implementing Marketplace · Case 1 and must resolve this concrete requirement: A buyer pays 100 with a platform fee of 10. How do you model the split? Acceptance evidence covers Persist gross 100, seller allocation 90 and fee 10, Keep the commission rule snapshot, Record seller payable separately from platform revenue, Account for provider fees and settlement separately, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'A buyer pays 100 with a platform fee of 10. How do you model the split? Answer requirements: address Persist gross 100, seller allocation 90 and fee 10; Keep the commission rule snapshot; Record seller payable separately from platform revenue; Account for provider fees and settlement separately. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Persist gross 100, seller allocation 90 and fee 10. Keep the commission rule snapshot. Record seller payable separately from platform revenue. Persist gross 100, seller allocation 90 and fee 10. Keep the commission rule snapshot. The main failure to prevent is: The Marketplace · Case 1 implementation answers \'A buyer pays 100 with a platform fee of 10. How do you model the split?\' without proving Persist gross 100, seller allocation 90 and fee 10. The result can appear correct while Account for provider fees and settlement separately remains unverified, leaving the exact failure named by the question undetected. Verify Persist gross 100, seller allocation 90 and fee 10 with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 1.',
    'code' => NULL,
    'reference_solution' => 'Persist gross 100, seller allocation 90 and fee 10. Keep the commission rule snapshot. Record seller payable separately from platform revenue. Persist gross 100, seller allocation 90 and fee 10. Keep the commission rule snapshot. The main failure to prevent is: The Marketplace · Case 1 implementation answers \'A buyer pays 100 with a platform fee of 10. How do you model the split?\' without proving Persist gross 100, seller allocation 90 and fee 10. The result can appear correct while Account for provider fees and settlement separately remains unverified, leaving the exact failure named by the question undetected. Verify Persist gross 100, seller allocation 90 and fee 10 with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 1.',
    'common_mistake' => 'The Marketplace · Case 1 implementation answers \'A buyer pays 100 with a platform fee of 10. How do you model the split?\' without proving Persist gross 100, seller allocation 90 and fee 10. The result can appear correct while Account for provider fees and settlement separately remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Marketplace · Case 1 implementation answers \'A buyer pays 100 with a platform fee of 10. How do you model the split?\' without proving Persist gross 100, seller allocation 90 and fee 10. The result can appear correct while Account for provider fees and settlement separately remains unverified, leaving the exact failure named by the question undetected.',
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
      2 => '100',
      3 => 'snapshot',
      4 => 'rule',
      5 => 'payable',
      6 => 'revenue',
      7 => 'fee',
      8 => 'settlement',
    ),
    'brief' => 'Persist gross 100, seller allocation 90 and fee 10. Keep the commission rule snapshot.',
    'definition' => 'Persist gross 100, seller allocation 90 and fee 10. Keep the commission rule snapshot. Record seller payable separately from platform revenue.',
    'overview' => 
    array (
      'summary' => 'Persist gross 100, seller allocation 90 and fee 10. Keep the commission rule snapshot.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'A buyer pays 100 with a platform fee of 10. How do you model the split?\' can violate the Marketplace · Case 1 guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Marketplace · Case 1, apply it to the decision \'A buyer pays 100 with a platform fee of 10. How do you model the split?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Marketplace · Case 1 guarantees for \'A buyer pays 100 with a platform fee of 10. How do you model the split?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'Persist gross 100, seller allocation 90 and fee 10',
        'explanation' => 'For Marketplace · Case 1, explain Persist gross 100, seller allocation 90 and fee 10 with concrete evidence such as 100, 90, 10 and connect that evidence to the decision \'A buyer pays 100 with a platform fee of 10. How do you model the split?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'Keep the commission rule snapshot',
        'explanation' => 'For Marketplace · Case 1, explain Keep the commission rule snapshot with concrete evidence such as snapshot, rule and connect that evidence to the decision \'A buyer pays 100 with a platform fee of 10. How do you model the split?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'Record seller payable separately from platform revenue',
        'explanation' => 'For Marketplace · Case 1, explain Record seller payable separately from platform revenue with concrete evidence such as payable, revenue and connect that evidence to the decision \'A buyer pays 100 with a platform fee of 10. How do you model the split?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'Account for provider fees and settlement separately',
        'explanation' => 'For Marketplace · Case 1, explain Account for provider fees and settlement separately with concrete evidence such as fee, settlement and connect that evidence to the decision \'A buyer pays 100 with a platform fee of 10. How do you model the split?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'A buyer pays 100 with a platform fee of 10. How do you model the split?\', locate the first state or assumption that can violate the Marketplace · Case 1 guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Record seller payable separately from platform revenue.',
          1 => 'Treat Marketplace · Case 1 as a contract at the boundary raised by this question: A buyer pays 100 with a platform fee of 10. How do you model the split? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Marketplace · Case 1 from the scenario input through the decision point to the result for \'A buyer pays 100 with a platform fee of 10. How do you model the split?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'Persist gross 100, seller allocation 90 and fee 10: For Marketplace · Case 1, explain Persist gross 100, seller allocation 90 and fee 10 with concrete evidence such as 100, 90, 10 and connect that evidence to the decision \'A buyer pays 100 with a platform fee of 10. How do you model the split?\'.',
          1 => 'Keep the commission rule snapshot: For Marketplace · Case 1, explain Keep the commission rule snapshot with concrete evidence such as snapshot, rule and connect that evidence to the decision \'A buyer pays 100 with a platform fee of 10. How do you model the split?\'.',
          2 => 'Record seller payable separately from platform revenue: For Marketplace · Case 1, explain Record seller payable separately from platform revenue with concrete evidence such as payable, revenue and connect that evidence to the decision \'A buyer pays 100 with a platform fee of 10. How do you model the split?\'.',
          3 => 'Account for provider fees and settlement separately: For Marketplace · Case 1, explain Account for provider fees and settlement separately with concrete evidence such as fee, settlement and connect that evidence to the decision \'A buyer pays 100 with a platform fee of 10. How do you model the split?\'.',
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
          0 => 'The team is implementing Marketplace · Case 1 and must resolve this concrete requirement: A buyer pays 100 with a platform fee of 10. How do you model the split? Acceptance evidence covers Persist gross 100, seller allocation 90 and fee 10, Keep the commission rule snapshot, Record seller payable separately from platform revenue, Account for provider fees and settlement separately, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Marketplace · Case 1 decision answers \'A buyer pays 100 with a platform fee of 10. How do you model the split?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'A buyer pays 100 with a platform fee of 10. How do you model the split?\'.',
          1 => 'Decision: apply the Marketplace · Case 1 rule at the component that owns the invariant.',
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
          0 => 'The Marketplace · Case 1 implementation answers \'A buyer pays 100 with a platform fee of 10. How do you model the split?\' without proving Persist gross 100, seller allocation 90 and fee 10. The result can appear correct while Account for provider fees and settlement separately remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Marketplace · Case 1 design for \'A buyer pays 100 with a platform fee of 10. How do you model the split?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Marketplace · Case 1 for \'A buyer pays 100 with a platform fee of 10. How do you model the split?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify Persist gross 100, seller allocation 90 and fee 10 with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 1.',
          1 => 'Verify Keep the commission rule snapshot with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 1.',
          2 => 'Verify Record seller payable separately from platform revenue with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 1.',
          3 => 'Verify Account for provider fees and settlement separately with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 1.',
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
        'title' => 'Persist gross 100, seller allocation 90 and fee 10',
        'description' => 'For Marketplace · Case 1, explain Persist gross 100, seller allocation 90 and fee 10 with concrete evidence such as 100, 90, 10 and connect that evidence to the decision \'A buyer pays 100 with a platform fee of 10. How do you model the split?\'.',
      ),
      1 => 
      array (
        'title' => 'Keep the commission rule snapshot',
        'description' => 'For Marketplace · Case 1, explain Keep the commission rule snapshot with concrete evidence such as snapshot, rule and connect that evidence to the decision \'A buyer pays 100 with a platform fee of 10. How do you model the split?\'.',
      ),
      2 => 
      array (
        'title' => 'Record seller payable separately from platform revenue',
        'description' => 'For Marketplace · Case 1, explain Record seller payable separately from platform revenue with concrete evidence such as payable, revenue and connect that evidence to the decision \'A buyer pays 100 with a platform fee of 10. How do you model the split?\'.',
      ),
      3 => 
      array (
        'title' => 'Account for provider fees and settlement separately',
        'description' => 'For Marketplace · Case 1, explain Account for provider fees and settlement separately with concrete evidence such as fee, settlement and connect that evidence to the decision \'A buyer pays 100 with a platform fee of 10. How do you model the split?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Marketplace · Case 1 decision',
      'scenario' => 'The team is implementing Marketplace · Case 1 and must resolve this concrete requirement: A buyer pays 100 with a platform fee of 10. How do you model the split? Acceptance evidence covers Persist gross 100, seller allocation 90 and fee 10, Keep the commission rule snapshot, Record seller payable separately from platform revenue, Account for provider fees and settlement separately, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'A buyer pays 100 with a platform fee of 10. How do you model the split?',
      'decision' => 'Persist gross 100, seller allocation 90 and fee 10. Keep the commission rule snapshot.',
      'outcome' => 'An observable result that satisfies the Marketplace · Case 1 guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Marketplace · Case 1 design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Marketplace · Case 1 worked artifact',
        'purpose' => 'Inspect how the Marketplace · Case 1 decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Marketplace · Case 1 decision must protect.',
        ),
        'content' => 'Decision: Marketplace · Case 1
Question: A buyer pays 100 with a platform fee of 10. How do you model the split?
Required guarantee: Persist gross 100, seller allocation 90 and fee 10. Keep the commission rule snapshot.
Failure to prevent: The Marketplace · Case 1 implementation answers \'A buyer pays 100 with a platform fee of 10. How do you model the split?\' without proving Persist gross 100, seller allocation 90 and fee 10. The result can appear correct while Account for provider fees and settlement separately remains unverified, leaving the exact failure named by the question undetected.
Evidence: Persist gross 100, seller allocation 90 and fee 10; Keep the commission rule snapshot; Record seller payable separately from platform revenue; Account for provider fees and settlement separately',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Marketplace · Case 1.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Marketplace · Case 1 guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Marketplace · Case 1 implementation answers \'A buyer pays 100 with a platform fee of 10. How do you model the split?\' without proving Persist gross 100, seller allocation 90 and fee 10. The result can appear correct while Account for provider fees and settlement separately remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Marketplace · Case 1 result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Marketplace · Case 1 and must resolve this concrete requirement: A buyer pays 100 with a platform fee of 10. How do you model the split? Acceptance evidence covers Persist gross 100, seller allocation 90 and fee 10, Keep the commission rule snapshot, Record seller payable separately from platform revenue, Account for provider fees and settlement separately, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Marketplace · Case 1 implementation answers \'A buyer pays 100 with a platform fee of 10. How do you model the split?\' without proving Persist gross 100, seller allocation 90 and fee 10. The result can appear correct while Account for provider fees and settlement separately remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify Persist gross 100, seller allocation 90 and fee 10 with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 1.',
        1 => 'Verify Keep the commission rule snapshot with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 1.',
        2 => 'Verify Record seller payable separately from platform revenue with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 1.',
        3 => 'Verify Account for provider fees and settlement separately with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 1.',
      ),
      'verification' => 
      array (
        0 => 'Verify Persist gross 100, seller allocation 90 and fee 10 with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 1.',
        1 => 'Verify Keep the commission rule snapshot with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 1.',
        2 => 'Verify Record seller payable separately from platform revenue with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 1.',
        3 => 'Verify Account for provider fees and settlement separately with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 1.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Marketplace · Case 1 provide when answering \'A buyer pays 100 with a platform fee of 10. How do you model the split?\'?',
        'answer' => 'Persist gross 100, seller allocation 90 and fee 10. Keep the commission rule snapshot. Record seller payable separately from platform revenue.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Marketplace · Case 1 decisions and evidence must be traced for \'A buyer pays 100 with a platform fee of 10. How do you model the split?\'?',
        'answer' => 'Persist gross 100, seller allocation 90 and fee 10: For Marketplace · Case 1, explain Persist gross 100, seller allocation 90 and fee 10 with concrete evidence such as 100, 90, 10 and connect that evidence to the decision \'A buyer pays 100 with a platform fee of 10. How do you model the split?\'. Keep the commission rule snapshot: For Marketplace · Case 1, explain Keep the commission rule snapshot with concrete evidence such as snapshot, rule and connect that evidence to the decision \'A buyer pays 100 with a platform fee of 10. How do you model the split?\'. Record seller payable separately from platform revenue: For Marketplace · Case 1, explain Record seller payable separately from platform revenue with concrete evidence such as payable, revenue and connect that evidence to the decision \'A buyer pays 100 with a platform fee of 10. How do you model the split?\'. Account for provider fees and settlement separately: For Marketplace · Case 1, explain Account for provider fees and settlement separately with concrete evidence such as fee, settlement and connect that evidence to the decision \'A buyer pays 100 with a platform fee of 10. How do you model the split?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Marketplace · Case 1 to resolve \'A buyer pays 100 with a platform fee of 10. How do you model the split?\'?',
        'answer' => 'The team is implementing Marketplace · Case 1 and must resolve this concrete requirement: A buyer pays 100 with a platform fee of 10. How do you model the split? Acceptance evidence covers Persist gross 100, seller allocation 90 and fee 10, Keep the commission rule snapshot, Record seller payable separately from platform revenue, Account for provider fees and settlement separately, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Marketplace · Case 1 while answering \'A buyer pays 100 with a platform fee of 10. How do you model the split?\', and which evidence confirms recovery?',
        'answer' => 'The Marketplace · Case 1 implementation answers \'A buyer pays 100 with a platform fee of 10. How do you model the split?\' without proving Persist gross 100, seller allocation 90 and fee 10. The result can appear correct while Account for provider fees and settlement separately remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Marketplace · Case 1',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Marketplace · Case 1 guarantee with the simplest alternative that could answer \'A buyer pays 100 with a platform fee of 10. How do you model the split?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Marketplace · Case 1, trade off Persist gross 100, seller allocation 90 and fee 10 against implementation complexity and the cost of proving its evidence in production for \'A buyer pays 100 with a platform fee of 10. How do you model the split?\'.',
          1 => 'For Marketplace · Case 1, trade off Keep the commission rule snapshot against implementation complexity and the cost of proving its evidence in production for \'A buyer pays 100 with a platform fee of 10. How do you model the split?\'.',
          2 => 'For Marketplace · Case 1, trade off Record seller payable separately from platform revenue against implementation complexity and the cost of proving its evidence in production for \'A buyer pays 100 with a platform fee of 10. How do you model the split?\'.',
          3 => 'For Marketplace · Case 1, trade off Account for provider fees and settlement separately against implementation complexity and the cost of proving its evidence in production for \'A buyer pays 100 with a platform fee of 10. How do you model the split?\'.',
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
        'term' => 'Persist gross 100, seller allocation 90 and fee 10',
        'definition' => 'For Marketplace · Case 1, explain Persist gross 100, seller allocation 90 and fee 10 with concrete evidence such as 100, 90, 10 and connect that evidence to the decision \'A buyer pays 100 with a platform fee of 10. How do you model the split?\'. Evidence vocabulary: 100, 90, 10.',
      ),
      1 => 
      array (
        'term' => 'Keep the commission rule snapshot',
        'definition' => 'For Marketplace · Case 1, explain Keep the commission rule snapshot with concrete evidence such as snapshot, rule and connect that evidence to the decision \'A buyer pays 100 with a platform fee of 10. How do you model the split?\'. Evidence vocabulary: snapshot, rule.',
      ),
      2 => 
      array (
        'term' => 'Record seller payable separately from platform revenue',
        'definition' => 'For Marketplace · Case 1, explain Record seller payable separately from platform revenue with concrete evidence such as payable, revenue and connect that evidence to the decision \'A buyer pays 100 with a platform fee of 10. How do you model the split?\'. Evidence vocabulary: payable, revenue.',
      ),
      3 => 
      array (
        'term' => 'Account for provider fees and settlement separately',
        'definition' => 'For Marketplace · Case 1, explain Account for provider fees and settlement separately with concrete evidence such as fee, settlement and connect that evidence to the decision \'A buyer pays 100 with a platform fee of 10. How do you model the split?\'. Evidence vocabulary: fee, settlement.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Marketplace · Case 1 provide when answering \'A buyer pays 100 with a platform fee of 10. How do you model the split?\'?',
        'answer' => 'Persist gross 100, seller allocation 90 and fee 10. Keep the commission rule snapshot. Record seller payable separately from platform revenue.',
      ),
      1 => 
      array (
        'question' => 'Which Marketplace · Case 1 decisions and evidence must be traced for \'A buyer pays 100 with a platform fee of 10. How do you model the split?\'?',
        'answer' => 'Persist gross 100, seller allocation 90 and fee 10: For Marketplace · Case 1, explain Persist gross 100, seller allocation 90 and fee 10 with concrete evidence such as 100, 90, 10 and connect that evidence to the decision \'A buyer pays 100 with a platform fee of 10. How do you model the split?\'. Keep the commission rule snapshot: For Marketplace · Case 1, explain Keep the commission rule snapshot with concrete evidence such as snapshot, rule and connect that evidence to the decision \'A buyer pays 100 with a platform fee of 10. How do you model the split?\'. Record seller payable separately from platform revenue: For Marketplace · Case 1, explain Record seller payable separately from platform revenue with concrete evidence such as payable, revenue and connect that evidence to the decision \'A buyer pays 100 with a platform fee of 10. How do you model the split?\'. Account for provider fees and settlement separately: For Marketplace · Case 1, explain Account for provider fees and settlement separately with concrete evidence such as fee, settlement and connect that evidence to the decision \'A buyer pays 100 with a platform fee of 10. How do you model the split?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Marketplace · Case 1 to resolve \'A buyer pays 100 with a platform fee of 10. How do you model the split?\'?',
        'answer' => 'The team is implementing Marketplace · Case 1 and must resolve this concrete requirement: A buyer pays 100 with a platform fee of 10. How do you model the split? Acceptance evidence covers Persist gross 100, seller allocation 90 and fee 10, Keep the commission rule snapshot, Record seller payable separately from platform revenue, Account for provider fees and settlement separately, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Marketplace · Case 1 while answering \'A buyer pays 100 with a platform fee of 10. How do you model the split?\', and which evidence confirms recovery?',
        'answer' => 'The Marketplace · Case 1 implementation answers \'A buyer pays 100 with a platform fee of 10. How do you model the split?\' without proving Persist gross 100, seller allocation 90 and fee 10. The result can appear correct while Account for provider fees and settlement separately remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Marketplace · Case 1 and must resolve this concrete requirement: A buyer pays 100 with a platform fee of 10. How do you model the split? Acceptance evidence covers Persist gross 100, seller allocation 90 and fee 10, Keep the commission rule snapshot, Record seller payable separately from platform revenue, Account for provider fees and settlement separately, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Persist gross 100, seller allocation 90 and fee 10. Keep the commission rule snapshot.',
        'constraints' => 'The Marketplace · Case 1 implementation answers \'A buyer pays 100 with a platform fee of 10. How do you model the split?\' without proving Persist gross 100, seller allocation 90 and fee 10. The result can appear correct while Account for provider fees and settlement separately remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Marketplace · Case 1 implementation answers \'A buyer pays 100 with a platform fee of 10. How do you model the split?\' without proving Persist gross 100, seller allocation 90 and fee 10. The result can appear correct while Account for provider fees and settlement separately remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Marketplace · Case 1 guarantee no longer holds for the scenario.',
        'prevention' => 'Verify Persist gross 100, seller allocation 90 and fee 10 with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 1.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify Account for provider fees and settlement separately with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 1.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Marketplace · Case 1 when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Marketplace · Case 1 when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify Persist gross 100, seller allocation 90 and fee 10 with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 1.',
      1 => 'Verify Keep the commission rule snapshot with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 1.',
      2 => 'Verify Record seller payable separately from platform revenue with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 1.',
      3 => 'Verify Account for provider fees and settlement separately with a focused assertion, state query, log, metric, or reproducible operational check for Marketplace · Case 1.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'Persist gross 100, seller allocation 90 and fee 10',
      'description' => 'For Marketplace · Case 1, explain Persist gross 100, seller allocation 90 and fee 10 with concrete evidence such as 100, 90, 10 and connect that evidence to the decision \'A buyer pays 100 with a platform fee of 10. How do you model the split?\'.',
      'terms' => 
      array (
        0 => '100',
        1 => '90',
        2 => '10',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => '100',
        ),
        1 => 
        array (
          0 => '90',
        ),
        2 => 
        array (
          0 => '10',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'Keep the commission rule snapshot',
      'description' => 'For Marketplace · Case 1, explain Keep the commission rule snapshot with concrete evidence such as snapshot, rule and connect that evidence to the decision \'A buyer pays 100 with a platform fee of 10. How do you model the split?\'.',
      'terms' => 
      array (
        0 => 'snapshot',
        1 => 'rule',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'snapshot',
        ),
        1 => 
        array (
          0 => 'rule',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'Record seller payable separately from platform revenue',
      'description' => 'For Marketplace · Case 1, explain Record seller payable separately from platform revenue with concrete evidence such as payable, revenue and connect that evidence to the decision \'A buyer pays 100 with a platform fee of 10. How do you model the split?\'.',
      'terms' => 
      array (
        0 => 'payable',
        1 => 'revenue',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'payable',
        ),
        1 => 
        array (
          0 => 'revenue',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'Account for provider fees and settlement separately',
      'description' => 'For Marketplace · Case 1, explain Account for provider fees and settlement separately with concrete evidence such as fee, settlement and connect that evidence to the decision \'A buyer pays 100 with a platform fee of 10. How do you model the split?\'.',
      'terms' => 
      array (
        0 => 'fee',
        1 => 'settlement',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'fee',
        ),
        1 => 
        array (
          0 => 'settlement',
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
