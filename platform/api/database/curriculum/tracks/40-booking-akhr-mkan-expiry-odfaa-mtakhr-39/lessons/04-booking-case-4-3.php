<?php

return array (
  'legacyKey' => '39-3',
  'slug' => 'booking-case-4-3',
  'title' => 'Booking · Case 4',
  'position' => 3,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Booking · Case 4, apply it to the decision \'How do you safely reschedule a confirmed booking?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Authorize and validate target availability. Acquire old and new resource guards in stable order.

The core idea
Swap allocation atomically when local.

Treat Booking · Case 4 as a contract at the boundary raised by this question: How do you safely reschedule a confirmed booking? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Booking · Case 4 from the scenario input through the decision point to the result for \'How do you safely reschedule a confirmed booking?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Booking · Case 4 and must resolve this concrete requirement: How do you safely reschedule a confirmed booking? Acceptance evidence covers Authorize and validate target availability, Acquire old and new resource guards in stable order, Swap allocation atomically when local, Use a staged policy for external price differences, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Booking · Case 4 decision answers \'How do you safely reschedule a confirmed booking?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Booking · Case 4 implementation answers \'How do you safely reschedule a confirmed booking?\' without proving Authorize and validate target availability. The result can appear correct while Use a staged policy for external price differences remains unverified, leaving the exact failure named by the question undetected.

Correct the Booking · Case 4 design for \'How do you safely reschedule a confirmed booking?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Booking · Case 4 for \'How do you safely reschedule a confirmed booking?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Authorize and validate target availability. Acquire old and new resource guards in stable order.',
    'practical_example' => 'The team is implementing Booking · Case 4 and must resolve this concrete requirement: How do you safely reschedule a confirmed booking? Acceptance evidence covers Authorize and validate target availability, Acquire old and new resource guards in stable order, Swap allocation atomically when local, Use a staged policy for external price differences, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'How do you safely reschedule a confirmed booking? Answer requirements: address Authorize and validate target availability; Acquire old and new resource guards in stable order; Swap allocation atomically when local; Use a staged policy for external price differences. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Authorize and validate target availability. Acquire old and new resource guards in stable order. Swap allocation atomically when local. Authorize and validate target availability. Acquire old and new resource guards in stable order. The main failure to prevent is: The Booking · Case 4 implementation answers \'How do you safely reschedule a confirmed booking?\' without proving Authorize and validate target availability. The result can appear correct while Use a staged policy for external price differences remains unverified, leaving the exact failure named by the question undetected. Verify Authorize and validate target availability with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 4.',
    'code' => NULL,
    'reference_solution' => 'Authorize and validate target availability. Acquire old and new resource guards in stable order. Swap allocation atomically when local. Authorize and validate target availability. Acquire old and new resource guards in stable order. The main failure to prevent is: The Booking · Case 4 implementation answers \'How do you safely reschedule a confirmed booking?\' without proving Authorize and validate target availability. The result can appear correct while Use a staged policy for external price differences remains unverified, leaving the exact failure named by the question undetected. Verify Authorize and validate target availability with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 4.',
    'common_mistake' => 'The Booking · Case 4 implementation answers \'How do you safely reschedule a confirmed booking?\' without proving Authorize and validate target availability. The result can appear correct while Use a staged policy for external price differences remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Booking · Case 4 implementation answers \'How do you safely reschedule a confirmed booking?\' without proving Authorize and validate target availability. The result can appear correct while Use a staged policy for external price differences remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'booking',
      1 => 'case',
      2 => 'authorize',
      3 => 'availability',
      4 => 'lock',
      5 => 'order',
      6 => 'atomic',
      7 => 'swap',
      8 => 'staged',
      9 => 'price',
      10 => 'workflow',
    ),
    'brief' => 'Authorize and validate target availability. Acquire old and new resource guards in stable order.',
    'definition' => 'Authorize and validate target availability. Acquire old and new resource guards in stable order. Swap allocation atomically when local.',
    'overview' => 
    array (
      'summary' => 'Authorize and validate target availability. Acquire old and new resource guards in stable order.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'How do you safely reschedule a confirmed booking?\' can violate the Booking · Case 4 guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Booking · Case 4, apply it to the decision \'How do you safely reschedule a confirmed booking?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Booking · Case 4 guarantees for \'How do you safely reschedule a confirmed booking?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'Authorize and validate target availability',
        'explanation' => 'For Booking · Case 4, explain Authorize and validate target availability with concrete evidence such as authorize, availability and connect that evidence to the decision \'How do you safely reschedule a confirmed booking?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'Acquire old and new resource guards in stable order',
        'explanation' => 'For Booking · Case 4, explain Acquire old and new resource guards in stable order with concrete evidence such as lock, order and connect that evidence to the decision \'How do you safely reschedule a confirmed booking?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'Swap allocation atomically when local',
        'explanation' => 'For Booking · Case 4, explain Swap allocation atomically when local with concrete evidence such as atomic, swap and connect that evidence to the decision \'How do you safely reschedule a confirmed booking?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'Use a staged policy for external price differences',
        'explanation' => 'For Booking · Case 4, explain Use a staged policy for external price differences with concrete evidence such as staged, price, workflow and connect that evidence to the decision \'How do you safely reschedule a confirmed booking?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'How do you safely reschedule a confirmed booking?\', locate the first state or assumption that can violate the Booking · Case 4 guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Swap allocation atomically when local.',
          1 => 'Treat Booking · Case 4 as a contract at the boundary raised by this question: How do you safely reschedule a confirmed booking? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Booking · Case 4 from the scenario input through the decision point to the result for \'How do you safely reschedule a confirmed booking?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'Authorize and validate target availability: For Booking · Case 4, explain Authorize and validate target availability with concrete evidence such as authorize, availability and connect that evidence to the decision \'How do you safely reschedule a confirmed booking?\'.',
          1 => 'Acquire old and new resource guards in stable order: For Booking · Case 4, explain Acquire old and new resource guards in stable order with concrete evidence such as lock, order and connect that evidence to the decision \'How do you safely reschedule a confirmed booking?\'.',
          2 => 'Swap allocation atomically when local: For Booking · Case 4, explain Swap allocation atomically when local with concrete evidence such as atomic, swap and connect that evidence to the decision \'How do you safely reschedule a confirmed booking?\'.',
          3 => 'Use a staged policy for external price differences: For Booking · Case 4, explain Use a staged policy for external price differences with concrete evidence such as staged, price, workflow and connect that evidence to the decision \'How do you safely reschedule a confirmed booking?\'.',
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
          0 => 'The team is implementing Booking · Case 4 and must resolve this concrete requirement: How do you safely reschedule a confirmed booking? Acceptance evidence covers Authorize and validate target availability, Acquire old and new resource guards in stable order, Swap allocation atomically when local, Use a staged policy for external price differences, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Booking · Case 4 decision answers \'How do you safely reschedule a confirmed booking?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'How do you safely reschedule a confirmed booking?\'.',
          1 => 'Decision: apply the Booking · Case 4 rule at the component that owns the invariant.',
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
          0 => 'The Booking · Case 4 implementation answers \'How do you safely reschedule a confirmed booking?\' without proving Authorize and validate target availability. The result can appear correct while Use a staged policy for external price differences remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Booking · Case 4 design for \'How do you safely reschedule a confirmed booking?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Booking · Case 4 for \'How do you safely reschedule a confirmed booking?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify Authorize and validate target availability with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 4.',
          1 => 'Verify Acquire old and new resource guards in stable order with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 4.',
          2 => 'Verify Swap allocation atomically when local with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 4.',
          3 => 'Verify Use a staged policy for external price differences with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 4.',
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
        'title' => 'Authorize and validate target availability',
        'description' => 'For Booking · Case 4, explain Authorize and validate target availability with concrete evidence such as authorize, availability and connect that evidence to the decision \'How do you safely reschedule a confirmed booking?\'.',
      ),
      1 => 
      array (
        'title' => 'Acquire old and new resource guards in stable order',
        'description' => 'For Booking · Case 4, explain Acquire old and new resource guards in stable order with concrete evidence such as lock, order and connect that evidence to the decision \'How do you safely reschedule a confirmed booking?\'.',
      ),
      2 => 
      array (
        'title' => 'Swap allocation atomically when local',
        'description' => 'For Booking · Case 4, explain Swap allocation atomically when local with concrete evidence such as atomic, swap and connect that evidence to the decision \'How do you safely reschedule a confirmed booking?\'.',
      ),
      3 => 
      array (
        'title' => 'Use a staged policy for external price differences',
        'description' => 'For Booking · Case 4, explain Use a staged policy for external price differences with concrete evidence such as staged, price, workflow and connect that evidence to the decision \'How do you safely reschedule a confirmed booking?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Booking · Case 4 decision',
      'scenario' => 'The team is implementing Booking · Case 4 and must resolve this concrete requirement: How do you safely reschedule a confirmed booking? Acceptance evidence covers Authorize and validate target availability, Acquire old and new resource guards in stable order, Swap allocation atomically when local, Use a staged policy for external price differences, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'How do you safely reschedule a confirmed booking?',
      'decision' => 'Authorize and validate target availability. Acquire old and new resource guards in stable order.',
      'outcome' => 'An observable result that satisfies the Booking · Case 4 guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Booking · Case 4 design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Booking · Case 4 worked artifact',
        'purpose' => 'Inspect how the Booking · Case 4 decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Booking · Case 4 decision must protect.',
        ),
        'content' => 'Decision: Booking · Case 4
Question: How do you safely reschedule a confirmed booking?
Required guarantee: Authorize and validate target availability. Acquire old and new resource guards in stable order.
Failure to prevent: The Booking · Case 4 implementation answers \'How do you safely reschedule a confirmed booking?\' without proving Authorize and validate target availability. The result can appear correct while Use a staged policy for external price differences remains unverified, leaving the exact failure named by the question undetected.
Evidence: Authorize and validate target availability; Acquire old and new resource guards in stable order; Swap allocation atomically when local; Use a staged policy for external price differences',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Booking · Case 4.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Booking · Case 4 guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Booking · Case 4 implementation answers \'How do you safely reschedule a confirmed booking?\' without proving Authorize and validate target availability. The result can appear correct while Use a staged policy for external price differences remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Booking · Case 4 result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Booking · Case 4 and must resolve this concrete requirement: How do you safely reschedule a confirmed booking? Acceptance evidence covers Authorize and validate target availability, Acquire old and new resource guards in stable order, Swap allocation atomically when local, Use a staged policy for external price differences, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Booking · Case 4 implementation answers \'How do you safely reschedule a confirmed booking?\' without proving Authorize and validate target availability. The result can appear correct while Use a staged policy for external price differences remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify Authorize and validate target availability with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 4.',
        1 => 'Verify Acquire old and new resource guards in stable order with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 4.',
        2 => 'Verify Swap allocation atomically when local with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 4.',
        3 => 'Verify Use a staged policy for external price differences with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 4.',
      ),
      'verification' => 
      array (
        0 => 'Verify Authorize and validate target availability with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 4.',
        1 => 'Verify Acquire old and new resource guards in stable order with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 4.',
        2 => 'Verify Swap allocation atomically when local with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 4.',
        3 => 'Verify Use a staged policy for external price differences with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 4.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Booking · Case 4 provide when answering \'How do you safely reschedule a confirmed booking?\'?',
        'answer' => 'Authorize and validate target availability. Acquire old and new resource guards in stable order. Swap allocation atomically when local.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Booking · Case 4 decisions and evidence must be traced for \'How do you safely reschedule a confirmed booking?\'?',
        'answer' => 'Authorize and validate target availability: For Booking · Case 4, explain Authorize and validate target availability with concrete evidence such as authorize, availability and connect that evidence to the decision \'How do you safely reschedule a confirmed booking?\'. Acquire old and new resource guards in stable order: For Booking · Case 4, explain Acquire old and new resource guards in stable order with concrete evidence such as lock, order and connect that evidence to the decision \'How do you safely reschedule a confirmed booking?\'. Swap allocation atomically when local: For Booking · Case 4, explain Swap allocation atomically when local with concrete evidence such as atomic, swap and connect that evidence to the decision \'How do you safely reschedule a confirmed booking?\'. Use a staged policy for external price differences: For Booking · Case 4, explain Use a staged policy for external price differences with concrete evidence such as staged, price, workflow and connect that evidence to the decision \'How do you safely reschedule a confirmed booking?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Booking · Case 4 to resolve \'How do you safely reschedule a confirmed booking?\'?',
        'answer' => 'The team is implementing Booking · Case 4 and must resolve this concrete requirement: How do you safely reschedule a confirmed booking? Acceptance evidence covers Authorize and validate target availability, Acquire old and new resource guards in stable order, Swap allocation atomically when local, Use a staged policy for external price differences, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Booking · Case 4 while answering \'How do you safely reschedule a confirmed booking?\', and which evidence confirms recovery?',
        'answer' => 'The Booking · Case 4 implementation answers \'How do you safely reschedule a confirmed booking?\' without proving Authorize and validate target availability. The result can appear correct while Use a staged policy for external price differences remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Booking · Case 4',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Booking · Case 4 guarantee with the simplest alternative that could answer \'How do you safely reschedule a confirmed booking?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Booking · Case 4, trade off Authorize and validate target availability against implementation complexity and the cost of proving its evidence in production for \'How do you safely reschedule a confirmed booking?\'.',
          1 => 'For Booking · Case 4, trade off Acquire old and new resource guards in stable order against implementation complexity and the cost of proving its evidence in production for \'How do you safely reschedule a confirmed booking?\'.',
          2 => 'For Booking · Case 4, trade off Swap allocation atomically when local against implementation complexity and the cost of proving its evidence in production for \'How do you safely reschedule a confirmed booking?\'.',
          3 => 'For Booking · Case 4, trade off Use a staged policy for external price differences against implementation complexity and the cost of proving its evidence in production for \'How do you safely reschedule a confirmed booking?\'.',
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
        'term' => 'Authorize and validate target availability',
        'definition' => 'For Booking · Case 4, explain Authorize and validate target availability with concrete evidence such as authorize, availability and connect that evidence to the decision \'How do you safely reschedule a confirmed booking?\'. Evidence vocabulary: authorize, availability.',
      ),
      1 => 
      array (
        'term' => 'Acquire old and new resource guards in stable order',
        'definition' => 'For Booking · Case 4, explain Acquire old and new resource guards in stable order with concrete evidence such as lock, order and connect that evidence to the decision \'How do you safely reschedule a confirmed booking?\'. Evidence vocabulary: lock, order.',
      ),
      2 => 
      array (
        'term' => 'Swap allocation atomically when local',
        'definition' => 'For Booking · Case 4, explain Swap allocation atomically when local with concrete evidence such as atomic, swap and connect that evidence to the decision \'How do you safely reschedule a confirmed booking?\'. Evidence vocabulary: atomic, swap.',
      ),
      3 => 
      array (
        'term' => 'Use a staged policy for external price differences',
        'definition' => 'For Booking · Case 4, explain Use a staged policy for external price differences with concrete evidence such as staged, price, workflow and connect that evidence to the decision \'How do you safely reschedule a confirmed booking?\'. Evidence vocabulary: staged, price, workflow.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Booking · Case 4 provide when answering \'How do you safely reschedule a confirmed booking?\'?',
        'answer' => 'Authorize and validate target availability. Acquire old and new resource guards in stable order. Swap allocation atomically when local.',
      ),
      1 => 
      array (
        'question' => 'Which Booking · Case 4 decisions and evidence must be traced for \'How do you safely reschedule a confirmed booking?\'?',
        'answer' => 'Authorize and validate target availability: For Booking · Case 4, explain Authorize and validate target availability with concrete evidence such as authorize, availability and connect that evidence to the decision \'How do you safely reschedule a confirmed booking?\'. Acquire old and new resource guards in stable order: For Booking · Case 4, explain Acquire old and new resource guards in stable order with concrete evidence such as lock, order and connect that evidence to the decision \'How do you safely reschedule a confirmed booking?\'. Swap allocation atomically when local: For Booking · Case 4, explain Swap allocation atomically when local with concrete evidence such as atomic, swap and connect that evidence to the decision \'How do you safely reschedule a confirmed booking?\'. Use a staged policy for external price differences: For Booking · Case 4, explain Use a staged policy for external price differences with concrete evidence such as staged, price, workflow and connect that evidence to the decision \'How do you safely reschedule a confirmed booking?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Booking · Case 4 to resolve \'How do you safely reschedule a confirmed booking?\'?',
        'answer' => 'The team is implementing Booking · Case 4 and must resolve this concrete requirement: How do you safely reschedule a confirmed booking? Acceptance evidence covers Authorize and validate target availability, Acquire old and new resource guards in stable order, Swap allocation atomically when local, Use a staged policy for external price differences, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Booking · Case 4 while answering \'How do you safely reschedule a confirmed booking?\', and which evidence confirms recovery?',
        'answer' => 'The Booking · Case 4 implementation answers \'How do you safely reschedule a confirmed booking?\' without proving Authorize and validate target availability. The result can appear correct while Use a staged policy for external price differences remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Booking · Case 4 and must resolve this concrete requirement: How do you safely reschedule a confirmed booking? Acceptance evidence covers Authorize and validate target availability, Acquire old and new resource guards in stable order, Swap allocation atomically when local, Use a staged policy for external price differences, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Authorize and validate target availability. Acquire old and new resource guards in stable order.',
        'constraints' => 'The Booking · Case 4 implementation answers \'How do you safely reschedule a confirmed booking?\' without proving Authorize and validate target availability. The result can appear correct while Use a staged policy for external price differences remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Booking · Case 4 implementation answers \'How do you safely reschedule a confirmed booking?\' without proving Authorize and validate target availability. The result can appear correct while Use a staged policy for external price differences remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Booking · Case 4 guarantee no longer holds for the scenario.',
        'prevention' => 'Verify Authorize and validate target availability with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 4.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify Use a staged policy for external price differences with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 4.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Booking · Case 4 when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Booking · Case 4 when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify Authorize and validate target availability with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 4.',
      1 => 'Verify Acquire old and new resource guards in stable order with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 4.',
      2 => 'Verify Swap allocation atomically when local with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 4.',
      3 => 'Verify Use a staged policy for external price differences with a focused assertion, state query, log, metric, or reproducible operational check for Booking · Case 4.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'Authorize and validate target availability',
      'description' => 'For Booking · Case 4, explain Authorize and validate target availability with concrete evidence such as authorize, availability and connect that evidence to the decision \'How do you safely reschedule a confirmed booking?\'.',
      'terms' => 
      array (
        0 => 'authorize',
        1 => 'availability',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'authorize',
        ),
        1 => 
        array (
          0 => 'availability',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'Acquire old and new resource guards in stable order',
      'description' => 'For Booking · Case 4, explain Acquire old and new resource guards in stable order with concrete evidence such as lock, order and connect that evidence to the decision \'How do you safely reschedule a confirmed booking?\'.',
      'terms' => 
      array (
        0 => 'lock',
        1 => 'order',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'lock',
        ),
        1 => 
        array (
          0 => 'order',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'Swap allocation atomically when local',
      'description' => 'For Booking · Case 4, explain Swap allocation atomically when local with concrete evidence such as atomic, swap and connect that evidence to the decision \'How do you safely reschedule a confirmed booking?\'.',
      'terms' => 
      array (
        0 => 'atomic',
        1 => 'swap',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'atomic',
        ),
        1 => 
        array (
          0 => 'swap',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'Use a staged policy for external price differences',
      'description' => 'For Booking · Case 4, explain Use a staged policy for external price differences with concrete evidence such as staged, price, workflow and connect that evidence to the decision \'How do you safely reschedule a confirmed booking?\'.',
      'terms' => 
      array (
        0 => 'staged',
        1 => 'price',
        2 => 'workflow',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'staged',
        ),
        1 => 
        array (
          0 => 'price',
        ),
        2 => 
        array (
          0 => 'workflow',
        ),
      ),
      'weight' => 1,
    ),
  ),
  'sourceKeys' => 
  array (
    0 => 'php-manual',
    1 => 'google-sre',
    2 => 'github-actions',
  ),
);
