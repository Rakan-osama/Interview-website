<?php

return array (
  'legacyKey' => '27-0',
  'slug' => 'prove-lower-bound-search-0',
  'title' => 'Prove lower-bound search',
  'position' => 0,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Prove lower-bound search, apply it to the decision \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Assume a sorted dense list. Maintain that values before low are below target and values at/after high qualify.

The core idea
Shrink high-low each iteration with the appropriate mid branch.

Treat Prove lower-bound search as a contract at the boundary raised by this question: State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Prove lower-bound search from the scenario input through the decision point to the result for \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Prove lower-bound search and must resolve this concrete requirement: State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search. Acceptance evidence covers precondition, invariant, termination, postcondition, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Prove lower-bound search decision answers \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Prove lower-bound search implementation answers \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\' without proving precondition. The result can appear correct while postcondition remains unverified, leaving the exact failure named by the question undetected.

Correct the Prove lower-bound search design for \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Prove lower-bound search for \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Assume a sorted dense list. Maintain that values before low are below target and values at/after high qualify.',
    'practical_example' => 'The team is implementing Prove lower-bound search and must resolve this concrete requirement: State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search. Acceptance evidence covers precondition, invariant, termination, postcondition, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search. Answer requirements: address precondition; invariant; termination; postcondition. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Assume a sorted dense list. Maintain that values before low are below target and values at/after high qualify. Shrink high-low each iteration with the appropriate mid branch. Assume a sorted dense list. Maintain that values before low are below target and values at/after high qualify. The main failure to prevent is: The Prove lower-bound search implementation answers \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\' without proving precondition. The result can appear correct while postcondition remains unverified, leaving the exact failure named by the question undetected. Verify precondition with a focused assertion, state query, log, metric, or reproducible operational check for Prove lower-bound search.',
    'code' => NULL,
    'reference_solution' => 'Assume a sorted dense list. Maintain that values before low are below target and values at/after high qualify. Shrink high-low each iteration with the appropriate mid branch. Assume a sorted dense list. Maintain that values before low are below target and values at/after high qualify. The main failure to prevent is: The Prove lower-bound search implementation answers \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\' without proving precondition. The result can appear correct while postcondition remains unverified, leaving the exact failure named by the question undetected. Verify precondition with a focused assertion, state query, log, metric, or reproducible operational check for Prove lower-bound search.',
    'common_mistake' => 'The Prove lower-bound search implementation answers \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\' without proving precondition. The result can appear correct while postcondition remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Prove lower-bound search implementation answers \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\' without proving precondition. The result can appear correct while postcondition remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'prove',
      1 => 'lower',
      2 => 'bound',
      3 => 'search',
      4 => 'sorted',
      5 => 'invariant',
      6 => 'shrink',
      7 => 'high-low',
      8 => 'first',
    ),
    'brief' => 'Assume a sorted dense list. Maintain that values before low are below target and values at/after high qualify.',
    'definition' => 'Assume a sorted dense list. Maintain that values before low are below target and values at/after high qualify. Shrink high-low each iteration with the appropriate mid branch.',
    'overview' => 
    array (
      'summary' => 'Assume a sorted dense list. Maintain that values before low are below target and values at/after high qualify.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\' can violate the Prove lower-bound search guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Prove lower-bound search, apply it to the decision \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Prove lower-bound search guarantees for \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'precondition',
        'explanation' => 'For Prove lower-bound search, explain precondition with concrete evidence such as sorted and connect that evidence to the decision \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'invariant',
        'explanation' => 'For Prove lower-bound search, explain invariant with concrete evidence such as invariant and connect that evidence to the decision \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'termination',
        'explanation' => 'For Prove lower-bound search, explain termination with concrete evidence such as shrink, high-low and connect that evidence to the decision \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'postcondition',
        'explanation' => 'For Prove lower-bound search, explain postcondition with concrete evidence such as first, n and connect that evidence to the decision \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\', locate the first state or assumption that can violate the Prove lower-bound search guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Shrink high-low each iteration with the appropriate mid branch.',
          1 => 'Treat Prove lower-bound search as a contract at the boundary raised by this question: State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Prove lower-bound search from the scenario input through the decision point to the result for \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'precondition: For Prove lower-bound search, explain precondition with concrete evidence such as sorted and connect that evidence to the decision \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\'.',
          1 => 'invariant: For Prove lower-bound search, explain invariant with concrete evidence such as invariant and connect that evidence to the decision \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\'.',
          2 => 'termination: For Prove lower-bound search, explain termination with concrete evidence such as shrink, high-low and connect that evidence to the decision \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\'.',
          3 => 'postcondition: For Prove lower-bound search, explain postcondition with concrete evidence such as first, n and connect that evidence to the decision \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\'.',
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
          0 => 'The team is implementing Prove lower-bound search and must resolve this concrete requirement: State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search. Acceptance evidence covers precondition, invariant, termination, postcondition, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Prove lower-bound search decision answers \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\'.',
          1 => 'Decision: apply the Prove lower-bound search rule at the component that owns the invariant.',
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
          0 => 'The Prove lower-bound search implementation answers \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\' without proving precondition. The result can appear correct while postcondition remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Prove lower-bound search design for \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Prove lower-bound search for \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify precondition with a focused assertion, state query, log, metric, or reproducible operational check for Prove lower-bound search.',
          1 => 'Verify invariant with a focused assertion, state query, log, metric, or reproducible operational check for Prove lower-bound search.',
          2 => 'Verify termination with a focused assertion, state query, log, metric, or reproducible operational check for Prove lower-bound search.',
          3 => 'Verify postcondition with a focused assertion, state query, log, metric, or reproducible operational check for Prove lower-bound search.',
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
        'title' => 'precondition',
        'description' => 'For Prove lower-bound search, explain precondition with concrete evidence such as sorted and connect that evidence to the decision \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\'.',
      ),
      1 => 
      array (
        'title' => 'invariant',
        'description' => 'For Prove lower-bound search, explain invariant with concrete evidence such as invariant and connect that evidence to the decision \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\'.',
      ),
      2 => 
      array (
        'title' => 'termination',
        'description' => 'For Prove lower-bound search, explain termination with concrete evidence such as shrink, high-low and connect that evidence to the decision \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\'.',
      ),
      3 => 
      array (
        'title' => 'postcondition',
        'description' => 'For Prove lower-bound search, explain postcondition with concrete evidence such as first, n and connect that evidence to the decision \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Prove lower-bound search decision',
      'scenario' => 'The team is implementing Prove lower-bound search and must resolve this concrete requirement: State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search. Acceptance evidence covers precondition, invariant, termination, postcondition, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.',
      'decision' => 'Assume a sorted dense list. Maintain that values before low are below target and values at/after high qualify.',
      'outcome' => 'An observable result that satisfies the Prove lower-bound search guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Prove lower-bound search design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Prove lower-bound search worked artifact',
        'purpose' => 'Inspect how the Prove lower-bound search decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Prove lower-bound search decision must protect.',
        ),
        'content' => 'Decision: Prove lower-bound search
Question: State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.
Required guarantee: Assume a sorted dense list. Maintain that values before low are below target and values at/after high qualify.
Failure to prevent: The Prove lower-bound search implementation answers \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\' without proving precondition. The result can appear correct while postcondition remains unverified, leaving the exact failure named by the question undetected.
Evidence: precondition; invariant; termination; postcondition',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Prove lower-bound search.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Prove lower-bound search guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Prove lower-bound search implementation answers \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\' without proving precondition. The result can appear correct while postcondition remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Prove lower-bound search result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Prove lower-bound search and must resolve this concrete requirement: State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search. Acceptance evidence covers precondition, invariant, termination, postcondition, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Prove lower-bound search implementation answers \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\' without proving precondition. The result can appear correct while postcondition remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify precondition with a focused assertion, state query, log, metric, or reproducible operational check for Prove lower-bound search.',
        1 => 'Verify invariant with a focused assertion, state query, log, metric, or reproducible operational check for Prove lower-bound search.',
        2 => 'Verify termination with a focused assertion, state query, log, metric, or reproducible operational check for Prove lower-bound search.',
        3 => 'Verify postcondition with a focused assertion, state query, log, metric, or reproducible operational check for Prove lower-bound search.',
      ),
      'verification' => 
      array (
        0 => 'Verify precondition with a focused assertion, state query, log, metric, or reproducible operational check for Prove lower-bound search.',
        1 => 'Verify invariant with a focused assertion, state query, log, metric, or reproducible operational check for Prove lower-bound search.',
        2 => 'Verify termination with a focused assertion, state query, log, metric, or reproducible operational check for Prove lower-bound search.',
        3 => 'Verify postcondition with a focused assertion, state query, log, metric, or reproducible operational check for Prove lower-bound search.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Prove lower-bound search provide when answering \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\'?',
        'answer' => 'Assume a sorted dense list. Maintain that values before low are below target and values at/after high qualify. Shrink high-low each iteration with the appropriate mid branch.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Prove lower-bound search decisions and evidence must be traced for \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\'?',
        'answer' => 'precondition: For Prove lower-bound search, explain precondition with concrete evidence such as sorted and connect that evidence to the decision \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\'. invariant: For Prove lower-bound search, explain invariant with concrete evidence such as invariant and connect that evidence to the decision \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\'. termination: For Prove lower-bound search, explain termination with concrete evidence such as shrink, high-low and connect that evidence to the decision \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\'. postcondition: For Prove lower-bound search, explain postcondition with concrete evidence such as first, n and connect that evidence to the decision \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Prove lower-bound search to resolve \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\'?',
        'answer' => 'The team is implementing Prove lower-bound search and must resolve this concrete requirement: State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search. Acceptance evidence covers precondition, invariant, termination, postcondition, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Prove lower-bound search while answering \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\', and which evidence confirms recovery?',
        'answer' => 'The Prove lower-bound search implementation answers \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\' without proving precondition. The result can appear correct while postcondition remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Prove lower-bound search',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Prove lower-bound search guarantee with the simplest alternative that could answer \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Prove lower-bound search, trade off precondition against implementation complexity and the cost of proving its evidence in production for \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\'.',
          1 => 'For Prove lower-bound search, trade off invariant against implementation complexity and the cost of proving its evidence in production for \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\'.',
          2 => 'For Prove lower-bound search, trade off termination against implementation complexity and the cost of proving its evidence in production for \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\'.',
          3 => 'For Prove lower-bound search, trade off postcondition against implementation complexity and the cost of proving its evidence in production for \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\'.',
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
        'term' => 'precondition',
        'definition' => 'For Prove lower-bound search, explain precondition with concrete evidence such as sorted and connect that evidence to the decision \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\'. Evidence vocabulary: sorted.',
      ),
      1 => 
      array (
        'term' => 'invariant',
        'definition' => 'For Prove lower-bound search, explain invariant with concrete evidence such as invariant and connect that evidence to the decision \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\'. Evidence vocabulary: invariant.',
      ),
      2 => 
      array (
        'term' => 'termination',
        'definition' => 'For Prove lower-bound search, explain termination with concrete evidence such as shrink, high-low and connect that evidence to the decision \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\'. Evidence vocabulary: shrink, high-low.',
      ),
      3 => 
      array (
        'term' => 'postcondition',
        'definition' => 'For Prove lower-bound search, explain postcondition with concrete evidence such as first, n and connect that evidence to the decision \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\'. Evidence vocabulary: first, n.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Prove lower-bound search provide when answering \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\'?',
        'answer' => 'Assume a sorted dense list. Maintain that values before low are below target and values at/after high qualify. Shrink high-low each iteration with the appropriate mid branch.',
      ),
      1 => 
      array (
        'question' => 'Which Prove lower-bound search decisions and evidence must be traced for \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\'?',
        'answer' => 'precondition: For Prove lower-bound search, explain precondition with concrete evidence such as sorted and connect that evidence to the decision \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\'. invariant: For Prove lower-bound search, explain invariant with concrete evidence such as invariant and connect that evidence to the decision \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\'. termination: For Prove lower-bound search, explain termination with concrete evidence such as shrink, high-low and connect that evidence to the decision \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\'. postcondition: For Prove lower-bound search, explain postcondition with concrete evidence such as first, n and connect that evidence to the decision \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Prove lower-bound search to resolve \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\'?',
        'answer' => 'The team is implementing Prove lower-bound search and must resolve this concrete requirement: State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search. Acceptance evidence covers precondition, invariant, termination, postcondition, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Prove lower-bound search while answering \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\', and which evidence confirms recovery?',
        'answer' => 'The Prove lower-bound search implementation answers \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\' without proving precondition. The result can appear correct while postcondition remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Prove lower-bound search and must resolve this concrete requirement: State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search. Acceptance evidence covers precondition, invariant, termination, postcondition, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Assume a sorted dense list. Maintain that values before low are below target and values at/after high qualify.',
        'constraints' => 'The Prove lower-bound search implementation answers \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\' without proving precondition. The result can appear correct while postcondition remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Prove lower-bound search implementation answers \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\' without proving precondition. The result can appear correct while postcondition remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Prove lower-bound search guarantee no longer holds for the scenario.',
        'prevention' => 'Verify precondition with a focused assertion, state query, log, metric, or reproducible operational check for Prove lower-bound search.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify postcondition with a focused assertion, state query, log, metric, or reproducible operational check for Prove lower-bound search.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Prove lower-bound search when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Prove lower-bound search when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify precondition with a focused assertion, state query, log, metric, or reproducible operational check for Prove lower-bound search.',
      1 => 'Verify invariant with a focused assertion, state query, log, metric, or reproducible operational check for Prove lower-bound search.',
      2 => 'Verify termination with a focused assertion, state query, log, metric, or reproducible operational check for Prove lower-bound search.',
      3 => 'Verify postcondition with a focused assertion, state query, log, metric, or reproducible operational check for Prove lower-bound search.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'precondition',
      'description' => 'For Prove lower-bound search, explain precondition with concrete evidence such as sorted and connect that evidence to the decision \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\'.',
      'terms' => 
      array (
        0 => 'sorted',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'sorted',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'invariant',
      'description' => 'For Prove lower-bound search, explain invariant with concrete evidence such as invariant and connect that evidence to the decision \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\'.',
      'terms' => 
      array (
        0 => 'invariant',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'invariant',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'termination',
      'description' => 'For Prove lower-bound search, explain termination with concrete evidence such as shrink, high-low and connect that evidence to the decision \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\'.',
      'terms' => 
      array (
        0 => 'shrink',
        1 => 'high-low',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'shrink',
        ),
        1 => 
        array (
          0 => 'high-low',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'postcondition',
      'description' => 'For Prove lower-bound search, explain postcondition with concrete evidence such as first, n and connect that evidence to the decision \'State preconditions, a loop invariant, a progress measure and a postcondition for lower-bound binary search.\'.',
      'terms' => 
      array (
        0 => 'first',
        1 => 'n',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'first',
        ),
        1 => 
        array (
          0 => 'n',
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
