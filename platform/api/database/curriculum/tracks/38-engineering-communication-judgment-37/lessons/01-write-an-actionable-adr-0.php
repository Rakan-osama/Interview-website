<?php

return array (
  'legacyKey' => '37-0',
  'slug' => 'write-an-actionable-adr-0',
  'title' => 'Write an actionable ADR',
  'position' => 0,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Write an actionable ADR, apply it to the decision \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Record the problem, constraints, viable alternatives, decision and consequences, plus validation evidence and measurable revisit triggers. Explain data ownership and operational trade-offs, identify uncertainty and preserve the decision context.

The core idea
Keep it concise and update/supersede deliberately when assumptions change.

Treat Write an actionable ADR as a contract at the boundary raised by this question: Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Write an actionable ADR from the scenario input through the decision point to the result for \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Write an actionable ADR and must resolve this concrete requirement: Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record? Acceptance evidence covers context alternatives, consequences, evidence, revisit, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Write an actionable ADR decision answers \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Write an actionable ADR implementation answers \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\' without proving context alternatives. The result can appear correct while revisit remains unverified, leaving the exact failure named by the question undetected.

Correct the Write an actionable ADR design for \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Write an actionable ADR for \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Record the problem, constraints, viable alternatives, decision and consequences, plus validation evidence and measurable revisit triggers. Explain data ownership and operational trade-offs, identify uncertainty and preserve the decision context.',
    'practical_example' => 'The team is implementing Write an actionable ADR and must resolve this concrete requirement: Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record? Acceptance evidence covers context alternatives, consequences, evidence, revisit, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record? Answer requirements: address context alternatives; consequences; evidence; revisit. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Record the problem, constraints, viable alternatives, decision and consequences, plus validation evidence and measurable revisit triggers. Explain data ownership and operational trade-offs, identify uncertainty and preserve the decision context. Keep it concise and update/supersede deliberately when assumptions change. Record the problem, constraints, viable alternatives, decision and consequences, plus validation evidence and measurable revisit triggers. Explain data ownership and operational trade-offs, identify uncertainty and preserve the decision context. The main failure to prevent is: The Write an actionable ADR implementation answers \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\' without proving context alternatives. The result can appear correct while revisit remains unverified, leaving the exact failure named by the question undetected. Verify context alternatives with a focused assertion, state query, log, metric, or reproducible operational check for Write an actionable ADR.',
    'code' => NULL,
    'reference_solution' => 'Record the problem, constraints, viable alternatives, decision and consequences, plus validation evidence and measurable revisit triggers. Explain data ownership and operational trade-offs, identify uncertainty and preserve the decision context. Keep it concise and update/supersede deliberately when assumptions change. Record the problem, constraints, viable alternatives, decision and consequences, plus validation evidence and measurable revisit triggers. Explain data ownership and operational trade-offs, identify uncertainty and preserve the decision context. The main failure to prevent is: The Write an actionable ADR implementation answers \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\' without proving context alternatives. The result can appear correct while revisit remains unverified, leaving the exact failure named by the question undetected. Verify context alternatives with a focused assertion, state query, log, metric, or reproducible operational check for Write an actionable ADR.',
    'common_mistake' => 'The Write an actionable ADR implementation answers \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\' without proving context alternatives. The result can appear correct while revisit remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Write an actionable ADR implementation answers \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\' without proving context alternatives. The result can appear correct while revisit remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'write',
      1 => 'actionable',
      2 => 'adr',
      3 => 'context',
      4 => 'alternative',
      5 => 'consequence',
      6 => 'trade',
      7 => 'evidence',
      8 => 'validat',
      9 => 'revisit',
      10 => 'assumption',
    ),
    'brief' => 'Record the problem, constraints, viable alternatives, decision and consequences, plus validation evidence and measurable revisit triggers. Explain data ownership and operational trade-offs, identify uncertainty and preserve the decision context.',
    'definition' => 'Record the problem, constraints, viable alternatives, decision and consequences, plus validation evidence and measurable revisit triggers. Explain data ownership and operational trade-offs, identify uncertainty and preserve the decision context. Keep it concise and update/supersede deliberately when assumptions change.',
    'overview' => 
    array (
      'summary' => 'Record the problem, constraints, viable alternatives, decision and consequences, plus validation evidence and measurable revisit triggers. Explain data ownership and operational trade-offs, identify uncertainty and preserve the decision context.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\' can violate the Write an actionable ADR guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Write an actionable ADR, apply it to the decision \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Write an actionable ADR guarantees for \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'context alternatives',
        'explanation' => 'For Write an actionable ADR, explain context alternatives with concrete evidence such as context, alternative and connect that evidence to the decision \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'consequences',
        'explanation' => 'For Write an actionable ADR, explain consequences with concrete evidence such as consequence, trade and connect that evidence to the decision \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'evidence',
        'explanation' => 'For Write an actionable ADR, explain evidence with concrete evidence such as evidence, validat and connect that evidence to the decision \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'revisit',
        'explanation' => 'For Write an actionable ADR, explain revisit with concrete evidence such as revisit, assumption and connect that evidence to the decision \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\', locate the first state or assumption that can violate the Write an actionable ADR guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Keep it concise and update/supersede deliberately when assumptions change.',
          1 => 'Treat Write an actionable ADR as a contract at the boundary raised by this question: Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Write an actionable ADR from the scenario input through the decision point to the result for \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'context alternatives: For Write an actionable ADR, explain context alternatives with concrete evidence such as context, alternative and connect that evidence to the decision \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\'.',
          1 => 'consequences: For Write an actionable ADR, explain consequences with concrete evidence such as consequence, trade and connect that evidence to the decision \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\'.',
          2 => 'evidence: For Write an actionable ADR, explain evidence with concrete evidence such as evidence, validat and connect that evidence to the decision \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\'.',
          3 => 'revisit: For Write an actionable ADR, explain revisit with concrete evidence such as revisit, assumption and connect that evidence to the decision \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\'.',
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
          0 => 'The team is implementing Write an actionable ADR and must resolve this concrete requirement: Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record? Acceptance evidence covers context alternatives, consequences, evidence, revisit, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Write an actionable ADR decision answers \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\'.',
          1 => 'Decision: apply the Write an actionable ADR rule at the component that owns the invariant.',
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
          0 => 'The Write an actionable ADR implementation answers \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\' without proving context alternatives. The result can appear correct while revisit remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Write an actionable ADR design for \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Write an actionable ADR for \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify context alternatives with a focused assertion, state query, log, metric, or reproducible operational check for Write an actionable ADR.',
          1 => 'Verify consequences with a focused assertion, state query, log, metric, or reproducible operational check for Write an actionable ADR.',
          2 => 'Verify evidence with a focused assertion, state query, log, metric, or reproducible operational check for Write an actionable ADR.',
          3 => 'Verify revisit with a focused assertion, state query, log, metric, or reproducible operational check for Write an actionable ADR.',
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
        'title' => 'context alternatives',
        'description' => 'For Write an actionable ADR, explain context alternatives with concrete evidence such as context, alternative and connect that evidence to the decision \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\'.',
      ),
      1 => 
      array (
        'title' => 'consequences',
        'description' => 'For Write an actionable ADR, explain consequences with concrete evidence such as consequence, trade and connect that evidence to the decision \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\'.',
      ),
      2 => 
      array (
        'title' => 'evidence',
        'description' => 'For Write an actionable ADR, explain evidence with concrete evidence such as evidence, validat and connect that evidence to the decision \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\'.',
      ),
      3 => 
      array (
        'title' => 'revisit',
        'description' => 'For Write an actionable ADR, explain revisit with concrete evidence such as revisit, assumption and connect that evidence to the decision \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Write an actionable ADR decision',
      'scenario' => 'The team is implementing Write an actionable ADR and must resolve this concrete requirement: Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record? Acceptance evidence covers context alternatives, consequences, evidence, revisit, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?',
      'decision' => 'Record the problem, constraints, viable alternatives, decision and consequences, plus validation evidence and measurable revisit triggers. Explain data ownership and operational trade-offs, identify uncertainty and preserve the decision context.',
      'outcome' => 'An observable result that satisfies the Write an actionable ADR guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Write an actionable ADR design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Write an actionable ADR worked artifact',
        'purpose' => 'Inspect how the Write an actionable ADR decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Write an actionable ADR decision must protect.',
        ),
        'content' => 'Decision: Write an actionable ADR
Question: Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?
Required guarantee: Record the problem, constraints, viable alternatives, decision and consequences, plus validation evidence and measurable revisit triggers. Explain data ownership and operational trade-offs, identify uncertainty and preserve the decision context.
Failure to prevent: The Write an actionable ADR implementation answers \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\' without proving context alternatives. The result can appear correct while revisit remains unverified, leaving the exact failure named by the question undetected.
Evidence: context alternatives; consequences; evidence; revisit',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Write an actionable ADR.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Write an actionable ADR guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Write an actionable ADR implementation answers \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\' without proving context alternatives. The result can appear correct while revisit remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Write an actionable ADR result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Write an actionable ADR and must resolve this concrete requirement: Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record? Acceptance evidence covers context alternatives, consequences, evidence, revisit, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Write an actionable ADR implementation answers \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\' without proving context alternatives. The result can appear correct while revisit remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify context alternatives with a focused assertion, state query, log, metric, or reproducible operational check for Write an actionable ADR.',
        1 => 'Verify consequences with a focused assertion, state query, log, metric, or reproducible operational check for Write an actionable ADR.',
        2 => 'Verify evidence with a focused assertion, state query, log, metric, or reproducible operational check for Write an actionable ADR.',
        3 => 'Verify revisit with a focused assertion, state query, log, metric, or reproducible operational check for Write an actionable ADR.',
      ),
      'verification' => 
      array (
        0 => 'Verify context alternatives with a focused assertion, state query, log, metric, or reproducible operational check for Write an actionable ADR.',
        1 => 'Verify consequences with a focused assertion, state query, log, metric, or reproducible operational check for Write an actionable ADR.',
        2 => 'Verify evidence with a focused assertion, state query, log, metric, or reproducible operational check for Write an actionable ADR.',
        3 => 'Verify revisit with a focused assertion, state query, log, metric, or reproducible operational check for Write an actionable ADR.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Write an actionable ADR provide when answering \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\'?',
        'answer' => 'Record the problem, constraints, viable alternatives, decision and consequences, plus validation evidence and measurable revisit triggers. Explain data ownership and operational trade-offs, identify uncertainty and preserve the decision context. Keep it concise and update/supersede deliberately when assumptions change.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Write an actionable ADR decisions and evidence must be traced for \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\'?',
        'answer' => 'context alternatives: For Write an actionable ADR, explain context alternatives with concrete evidence such as context, alternative and connect that evidence to the decision \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\'. consequences: For Write an actionable ADR, explain consequences with concrete evidence such as consequence, trade and connect that evidence to the decision \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\'. evidence: For Write an actionable ADR, explain evidence with concrete evidence such as evidence, validat and connect that evidence to the decision \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\'. revisit: For Write an actionable ADR, explain revisit with concrete evidence such as revisit, assumption and connect that evidence to the decision \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Write an actionable ADR to resolve \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\'?',
        'answer' => 'The team is implementing Write an actionable ADR and must resolve this concrete requirement: Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record? Acceptance evidence covers context alternatives, consequences, evidence, revisit, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Write an actionable ADR while answering \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\', and which evidence confirms recovery?',
        'answer' => 'The Write an actionable ADR implementation answers \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\' without proving context alternatives. The result can appear correct while revisit remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Write an actionable ADR',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Write an actionable ADR guarantee with the simplest alternative that could answer \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Write an actionable ADR, trade off context alternatives against implementation complexity and the cost of proving its evidence in production for \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\'.',
          1 => 'For Write an actionable ADR, trade off consequences against implementation complexity and the cost of proving its evidence in production for \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\'.',
          2 => 'For Write an actionable ADR, trade off evidence against implementation complexity and the cost of proving its evidence in production for \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\'.',
          3 => 'For Write an actionable ADR, trade off revisit against implementation complexity and the cost of proving its evidence in production for \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\'.',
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
        'term' => 'context alternatives',
        'definition' => 'For Write an actionable ADR, explain context alternatives with concrete evidence such as context, alternative and connect that evidence to the decision \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\'. Evidence vocabulary: context, alternative.',
      ),
      1 => 
      array (
        'term' => 'consequences',
        'definition' => 'For Write an actionable ADR, explain consequences with concrete evidence such as consequence, trade and connect that evidence to the decision \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\'. Evidence vocabulary: consequence, trade.',
      ),
      2 => 
      array (
        'term' => 'evidence',
        'definition' => 'For Write an actionable ADR, explain evidence with concrete evidence such as evidence, validat and connect that evidence to the decision \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\'. Evidence vocabulary: evidence, validat.',
      ),
      3 => 
      array (
        'term' => 'revisit',
        'definition' => 'For Write an actionable ADR, explain revisit with concrete evidence such as revisit, assumption and connect that evidence to the decision \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\'. Evidence vocabulary: revisit, assumption.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Write an actionable ADR provide when answering \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\'?',
        'answer' => 'Record the problem, constraints, viable alternatives, decision and consequences, plus validation evidence and measurable revisit triggers. Explain data ownership and operational trade-offs, identify uncertainty and preserve the decision context. Keep it concise and update/supersede deliberately when assumptions change.',
      ),
      1 => 
      array (
        'question' => 'Which Write an actionable ADR decisions and evidence must be traced for \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\'?',
        'answer' => 'context alternatives: For Write an actionable ADR, explain context alternatives with concrete evidence such as context, alternative and connect that evidence to the decision \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\'. consequences: For Write an actionable ADR, explain consequences with concrete evidence such as consequence, trade and connect that evidence to the decision \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\'. evidence: For Write an actionable ADR, explain evidence with concrete evidence such as evidence, validat and connect that evidence to the decision \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\'. revisit: For Write an actionable ADR, explain revisit with concrete evidence such as revisit, assumption and connect that evidence to the decision \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Write an actionable ADR to resolve \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\'?',
        'answer' => 'The team is implementing Write an actionable ADR and must resolve this concrete requirement: Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record? Acceptance evidence covers context alternatives, consequences, evidence, revisit, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Write an actionable ADR while answering \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\', and which evidence confirms recovery?',
        'answer' => 'The Write an actionable ADR implementation answers \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\' without proving context alternatives. The result can appear correct while revisit remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Write an actionable ADR and must resolve this concrete requirement: Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record? Acceptance evidence covers context alternatives, consequences, evidence, revisit, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Record the problem, constraints, viable alternatives, decision and consequences, plus validation evidence and measurable revisit triggers. Explain data ownership and operational trade-offs, identify uncertainty and preserve the decision context.',
        'constraints' => 'The Write an actionable ADR implementation answers \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\' without proving context alternatives. The result can appear correct while revisit remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Write an actionable ADR implementation answers \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\' without proving context alternatives. The result can appear correct while revisit remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Write an actionable ADR guarantee no longer holds for the scenario.',
        'prevention' => 'Verify context alternatives with a focused assertion, state query, log, metric, or reproducible operational check for Write an actionable ADR.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify revisit with a focused assertion, state query, log, metric, or reproducible operational check for Write an actionable ADR.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Write an actionable ADR when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Write an actionable ADR when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify context alternatives with a focused assertion, state query, log, metric, or reproducible operational check for Write an actionable ADR.',
      1 => 'Verify consequences with a focused assertion, state query, log, metric, or reproducible operational check for Write an actionable ADR.',
      2 => 'Verify evidence with a focused assertion, state query, log, metric, or reproducible operational check for Write an actionable ADR.',
      3 => 'Verify revisit with a focused assertion, state query, log, metric, or reproducible operational check for Write an actionable ADR.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'context alternatives',
      'description' => 'For Write an actionable ADR, explain context alternatives with concrete evidence such as context, alternative and connect that evidence to the decision \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\'.',
      'terms' => 
      array (
        0 => 'context',
        1 => 'alternative',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'context',
        ),
        1 => 
        array (
          0 => 'alternative',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'consequences',
      'description' => 'For Write an actionable ADR, explain consequences with concrete evidence such as consequence, trade and connect that evidence to the decision \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\'.',
      'terms' => 
      array (
        0 => 'consequence',
        1 => 'trade',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'consequence',
        ),
        1 => 
        array (
          0 => 'trade',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'evidence',
      'description' => 'For Write an actionable ADR, explain evidence with concrete evidence such as evidence, validat and connect that evidence to the decision \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\'.',
      'terms' => 
      array (
        0 => 'evidence',
        1 => 'validat',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'evidence',
        ),
        1 => 
        array (
          0 => 'validat',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'revisit',
      'description' => 'For Write an actionable ADR, explain revisit with concrete evidence such as revisit, assumption and connect that evidence to the decision \'Document a decision to keep a modular monolith instead of splitting services now. What belongs in the record?\'.',
      'terms' => 
      array (
        0 => 'revisit',
        1 => 'assumption',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'revisit',
        ),
        1 => 
        array (
          0 => 'assumption',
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
