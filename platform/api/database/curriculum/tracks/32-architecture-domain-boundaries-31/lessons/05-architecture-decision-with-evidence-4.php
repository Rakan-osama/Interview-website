<?php

return array (
  'legacyKey' => '31-4',
  'slug' => 'architecture-decision-with-evidence-4',
  'title' => 'Architecture decision with evidence',
  'position' => 4,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Architecture decision with evidence, apply it to the decision \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Document workload, team ownership, deployment needs and data consistency constraints. Compare operational complexity and isolation benefits, propose a reversible step and measure bottlenecks.

The core idea
Record an ADR with consequences and revisit triggers, and define service/data contracts before extraction instead of choosing by popularity.

Treat Architecture decision with evidence as a contract at the boundary raised by this question: Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Architecture decision with evidence from the scenario input through the decision point to the result for \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Architecture decision with evidence and must resolve this concrete requirement: Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision? Acceptance evidence covers context constraints, tradeoffs, reversible evidence, ADR revisit, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Architecture decision with evidence decision answers \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Architecture decision with evidence implementation answers \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\' without proving context constraints. The result can appear correct while ADR revisit remains unverified, leaving the exact failure named by the question undetected.

Correct the Architecture decision with evidence design for \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Architecture decision with evidence for \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Document workload, team ownership, deployment needs and data consistency constraints. Compare operational complexity and isolation benefits, propose a reversible step and measure bottlenecks.',
    'practical_example' => 'The team is implementing Architecture decision with evidence and must resolve this concrete requirement: Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision? Acceptance evidence covers context constraints, tradeoffs, reversible evidence, ADR revisit, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision? Answer requirements: address context constraints; tradeoffs; reversible evidence; ADR revisit. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Document workload, team ownership, deployment needs and data consistency constraints. Compare operational complexity and isolation benefits, propose a reversible step and measure bottlenecks. Record an ADR with consequences and revisit triggers, and define service/data contracts before extraction instead of choosing by popularity. Document workload, team ownership, deployment needs and data consistency constraints. Compare operational complexity and isolation benefits, propose a reversible step and measure bottlenecks. The main failure to prevent is: The Architecture decision with evidence implementation answers \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\' without proving context constraints. The result can appear correct while ADR revisit remains unverified, leaving the exact failure named by the question undetected. Verify context constraints with a focused assertion, state query, log, metric, or reproducible operational check for Architecture decision with evidence.',
    'code' => NULL,
    'reference_solution' => 'Document workload, team ownership, deployment needs and data consistency constraints. Compare operational complexity and isolation benefits, propose a reversible step and measure bottlenecks. Record an ADR with consequences and revisit triggers, and define service/data contracts before extraction instead of choosing by popularity. Document workload, team ownership, deployment needs and data consistency constraints. Compare operational complexity and isolation benefits, propose a reversible step and measure bottlenecks. The main failure to prevent is: The Architecture decision with evidence implementation answers \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\' without proving context constraints. The result can appear correct while ADR revisit remains unverified, leaving the exact failure named by the question undetected. Verify context constraints with a focused assertion, state query, log, metric, or reproducible operational check for Architecture decision with evidence.',
    'common_mistake' => 'The Architecture decision with evidence implementation answers \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\' without proving context constraints. The result can appear correct while ADR revisit remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Architecture decision with evidence implementation answers \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\' without proving context constraints. The result can appear correct while ADR revisit remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'architecture',
      1 => 'decision',
      2 => 'with',
      3 => 'evidence',
      4 => 'constraint',
      5 => 'team',
      6 => 'complex',
      7 => 'cost',
      8 => 'measure',
      9 => 'revers',
      10 => 'adr',
      11 => 'revisit',
    ),
    'brief' => 'Document workload, team ownership, deployment needs and data consistency constraints. Compare operational complexity and isolation benefits, propose a reversible step and measure bottlenecks.',
    'definition' => 'Document workload, team ownership, deployment needs and data consistency constraints. Compare operational complexity and isolation benefits, propose a reversible step and measure bottlenecks. Record an ADR with consequences and revisit triggers, and define service/data contracts before extraction instead of choosing by popularity.',
    'overview' => 
    array (
      'summary' => 'Document workload, team ownership, deployment needs and data consistency constraints. Compare operational complexity and isolation benefits, propose a reversible step and measure bottlenecks.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\' can violate the Architecture decision with evidence guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Architecture decision with evidence, apply it to the decision \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Architecture decision with evidence guarantees for \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'context constraints',
        'explanation' => 'For Architecture decision with evidence, explain context constraints with concrete evidence such as constraint, team and connect that evidence to the decision \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'tradeoffs',
        'explanation' => 'For Architecture decision with evidence, explain tradeoffs with concrete evidence such as complex, cost and connect that evidence to the decision \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'reversible evidence',
        'explanation' => 'For Architecture decision with evidence, explain reversible evidence with concrete evidence such as measure, revers and connect that evidence to the decision \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'ADR revisit',
        'explanation' => 'For Architecture decision with evidence, explain ADR revisit with concrete evidence such as adr, revisit and connect that evidence to the decision \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\', locate the first state or assumption that can violate the Architecture decision with evidence guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Record an ADR with consequences and revisit triggers, and define service/data contracts before extraction instead of choosing by popularity.',
          1 => 'Treat Architecture decision with evidence as a contract at the boundary raised by this question: Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Architecture decision with evidence from the scenario input through the decision point to the result for \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'context constraints: For Architecture decision with evidence, explain context constraints with concrete evidence such as constraint, team and connect that evidence to the decision \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\'.',
          1 => 'tradeoffs: For Architecture decision with evidence, explain tradeoffs with concrete evidence such as complex, cost and connect that evidence to the decision \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\'.',
          2 => 'reversible evidence: For Architecture decision with evidence, explain reversible evidence with concrete evidence such as measure, revers and connect that evidence to the decision \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\'.',
          3 => 'ADR revisit: For Architecture decision with evidence, explain ADR revisit with concrete evidence such as adr, revisit and connect that evidence to the decision \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\'.',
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
          0 => 'The team is implementing Architecture decision with evidence and must resolve this concrete requirement: Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision? Acceptance evidence covers context constraints, tradeoffs, reversible evidence, ADR revisit, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Architecture decision with evidence decision answers \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\'.',
          1 => 'Decision: apply the Architecture decision with evidence rule at the component that owns the invariant.',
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
          0 => 'The Architecture decision with evidence implementation answers \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\' without proving context constraints. The result can appear correct while ADR revisit remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Architecture decision with evidence design for \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Architecture decision with evidence for \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify context constraints with a focused assertion, state query, log, metric, or reproducible operational check for Architecture decision with evidence.',
          1 => 'Verify tradeoffs with a focused assertion, state query, log, metric, or reproducible operational check for Architecture decision with evidence.',
          2 => 'Verify reversible evidence with a focused assertion, state query, log, metric, or reproducible operational check for Architecture decision with evidence.',
          3 => 'Verify ADR revisit with a focused assertion, state query, log, metric, or reproducible operational check for Architecture decision with evidence.',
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
        'title' => 'context constraints',
        'description' => 'For Architecture decision with evidence, explain context constraints with concrete evidence such as constraint, team and connect that evidence to the decision \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\'.',
      ),
      1 => 
      array (
        'title' => 'tradeoffs',
        'description' => 'For Architecture decision with evidence, explain tradeoffs with concrete evidence such as complex, cost and connect that evidence to the decision \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\'.',
      ),
      2 => 
      array (
        'title' => 'reversible evidence',
        'description' => 'For Architecture decision with evidence, explain reversible evidence with concrete evidence such as measure, revers and connect that evidence to the decision \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\'.',
      ),
      3 => 
      array (
        'title' => 'ADR revisit',
        'description' => 'For Architecture decision with evidence, explain ADR revisit with concrete evidence such as adr, revisit and connect that evidence to the decision \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Architecture decision with evidence decision',
      'scenario' => 'The team is implementing Architecture decision with evidence and must resolve this concrete requirement: Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision? Acceptance evidence covers context constraints, tradeoffs, reversible evidence, ADR revisit, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?',
      'decision' => 'Document workload, team ownership, deployment needs and data consistency constraints. Compare operational complexity and isolation benefits, propose a reversible step and measure bottlenecks.',
      'outcome' => 'An observable result that satisfies the Architecture decision with evidence guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Architecture decision with evidence design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Architecture decision with evidence worked artifact',
        'purpose' => 'Inspect how the Architecture decision with evidence decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Architecture decision with evidence decision must protect.',
        ),
        'content' => 'Decision: Architecture decision with evidence
Question: Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?
Required guarantee: Document workload, team ownership, deployment needs and data consistency constraints. Compare operational complexity and isolation benefits, propose a reversible step and measure bottlenecks.
Failure to prevent: The Architecture decision with evidence implementation answers \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\' without proving context constraints. The result can appear correct while ADR revisit remains unverified, leaving the exact failure named by the question undetected.
Evidence: context constraints; tradeoffs; reversible evidence; ADR revisit',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Architecture decision with evidence.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Architecture decision with evidence guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Architecture decision with evidence implementation answers \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\' without proving context constraints. The result can appear correct while ADR revisit remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Architecture decision with evidence result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Architecture decision with evidence and must resolve this concrete requirement: Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision? Acceptance evidence covers context constraints, tradeoffs, reversible evidence, ADR revisit, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Architecture decision with evidence implementation answers \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\' without proving context constraints. The result can appear correct while ADR revisit remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify context constraints with a focused assertion, state query, log, metric, or reproducible operational check for Architecture decision with evidence.',
        1 => 'Verify tradeoffs with a focused assertion, state query, log, metric, or reproducible operational check for Architecture decision with evidence.',
        2 => 'Verify reversible evidence with a focused assertion, state query, log, metric, or reproducible operational check for Architecture decision with evidence.',
        3 => 'Verify ADR revisit with a focused assertion, state query, log, metric, or reproducible operational check for Architecture decision with evidence.',
      ),
      'verification' => 
      array (
        0 => 'Verify context constraints with a focused assertion, state query, log, metric, or reproducible operational check for Architecture decision with evidence.',
        1 => 'Verify tradeoffs with a focused assertion, state query, log, metric, or reproducible operational check for Architecture decision with evidence.',
        2 => 'Verify reversible evidence with a focused assertion, state query, log, metric, or reproducible operational check for Architecture decision with evidence.',
        3 => 'Verify ADR revisit with a focused assertion, state query, log, metric, or reproducible operational check for Architecture decision with evidence.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Architecture decision with evidence provide when answering \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\'?',
        'answer' => 'Document workload, team ownership, deployment needs and data consistency constraints. Compare operational complexity and isolation benefits, propose a reversible step and measure bottlenecks. Record an ADR with consequences and revisit triggers, and define service/data contracts before extraction instead of choosing by popularity.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Architecture decision with evidence decisions and evidence must be traced for \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\'?',
        'answer' => 'context constraints: For Architecture decision with evidence, explain context constraints with concrete evidence such as constraint, team and connect that evidence to the decision \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\'. tradeoffs: For Architecture decision with evidence, explain tradeoffs with concrete evidence such as complex, cost and connect that evidence to the decision \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\'. reversible evidence: For Architecture decision with evidence, explain reversible evidence with concrete evidence such as measure, revers and connect that evidence to the decision \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\'. ADR revisit: For Architecture decision with evidence, explain ADR revisit with concrete evidence such as adr, revisit and connect that evidence to the decision \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Architecture decision with evidence to resolve \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\'?',
        'answer' => 'The team is implementing Architecture decision with evidence and must resolve this concrete requirement: Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision? Acceptance evidence covers context constraints, tradeoffs, reversible evidence, ADR revisit, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Architecture decision with evidence while answering \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\', and which evidence confirms recovery?',
        'answer' => 'The Architecture decision with evidence implementation answers \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\' without proving context constraints. The result can appear correct while ADR revisit remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Architecture decision with evidence',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Architecture decision with evidence guarantee with the simplest alternative that could answer \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Architecture decision with evidence, trade off context constraints against implementation complexity and the cost of proving its evidence in production for \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\'.',
          1 => 'For Architecture decision with evidence, trade off tradeoffs against implementation complexity and the cost of proving its evidence in production for \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\'.',
          2 => 'For Architecture decision with evidence, trade off reversible evidence against implementation complexity and the cost of proving its evidence in production for \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\'.',
          3 => 'For Architecture decision with evidence, trade off ADR revisit against implementation complexity and the cost of proving its evidence in production for \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\'.',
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
        'term' => 'context constraints',
        'definition' => 'For Architecture decision with evidence, explain context constraints with concrete evidence such as constraint, team and connect that evidence to the decision \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\'. Evidence vocabulary: constraint, team.',
      ),
      1 => 
      array (
        'term' => 'tradeoffs',
        'definition' => 'For Architecture decision with evidence, explain tradeoffs with concrete evidence such as complex, cost and connect that evidence to the decision \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\'. Evidence vocabulary: complex, cost.',
      ),
      2 => 
      array (
        'term' => 'reversible evidence',
        'definition' => 'For Architecture decision with evidence, explain reversible evidence with concrete evidence such as measure, revers and connect that evidence to the decision \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\'. Evidence vocabulary: measure, revers.',
      ),
      3 => 
      array (
        'term' => 'ADR revisit',
        'definition' => 'For Architecture decision with evidence, explain ADR revisit with concrete evidence such as adr, revisit and connect that evidence to the decision \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\'. Evidence vocabulary: adr, revisit.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Architecture decision with evidence provide when answering \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\'?',
        'answer' => 'Document workload, team ownership, deployment needs and data consistency constraints. Compare operational complexity and isolation benefits, propose a reversible step and measure bottlenecks. Record an ADR with consequences and revisit triggers, and define service/data contracts before extraction instead of choosing by popularity.',
      ),
      1 => 
      array (
        'question' => 'Which Architecture decision with evidence decisions and evidence must be traced for \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\'?',
        'answer' => 'context constraints: For Architecture decision with evidence, explain context constraints with concrete evidence such as constraint, team and connect that evidence to the decision \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\'. tradeoffs: For Architecture decision with evidence, explain tradeoffs with concrete evidence such as complex, cost and connect that evidence to the decision \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\'. reversible evidence: For Architecture decision with evidence, explain reversible evidence with concrete evidence such as measure, revers and connect that evidence to the decision \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\'. ADR revisit: For Architecture decision with evidence, explain ADR revisit with concrete evidence such as adr, revisit and connect that evidence to the decision \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Architecture decision with evidence to resolve \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\'?',
        'answer' => 'The team is implementing Architecture decision with evidence and must resolve this concrete requirement: Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision? Acceptance evidence covers context constraints, tradeoffs, reversible evidence, ADR revisit, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Architecture decision with evidence while answering \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\', and which evidence confirms recovery?',
        'answer' => 'The Architecture decision with evidence implementation answers \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\' without proving context constraints. The result can appear correct while ADR revisit remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Architecture decision with evidence and must resolve this concrete requirement: Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision? Acceptance evidence covers context constraints, tradeoffs, reversible evidence, ADR revisit, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Document workload, team ownership, deployment needs and data consistency constraints. Compare operational complexity and isolation benefits, propose a reversible step and measure bottlenecks.',
        'constraints' => 'The Architecture decision with evidence implementation answers \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\' without proving context constraints. The result can appear correct while ADR revisit remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Architecture decision with evidence implementation answers \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\' without proving context constraints. The result can appear correct while ADR revisit remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Architecture decision with evidence guarantee no longer holds for the scenario.',
        'prevention' => 'Verify context constraints with a focused assertion, state query, log, metric, or reproducible operational check for Architecture decision with evidence.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify ADR revisit with a focused assertion, state query, log, metric, or reproducible operational check for Architecture decision with evidence.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Architecture decision with evidence when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Architecture decision with evidence when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify context constraints with a focused assertion, state query, log, metric, or reproducible operational check for Architecture decision with evidence.',
      1 => 'Verify tradeoffs with a focused assertion, state query, log, metric, or reproducible operational check for Architecture decision with evidence.',
      2 => 'Verify reversible evidence with a focused assertion, state query, log, metric, or reproducible operational check for Architecture decision with evidence.',
      3 => 'Verify ADR revisit with a focused assertion, state query, log, metric, or reproducible operational check for Architecture decision with evidence.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'context constraints',
      'description' => 'For Architecture decision with evidence, explain context constraints with concrete evidence such as constraint, team and connect that evidence to the decision \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\'.',
      'terms' => 
      array (
        0 => 'constraint',
        1 => 'team',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'constraint',
        ),
        1 => 
        array (
          0 => 'team',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'tradeoffs',
      'description' => 'For Architecture decision with evidence, explain tradeoffs with concrete evidence such as complex, cost and connect that evidence to the decision \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\'.',
      'terms' => 
      array (
        0 => 'complex',
        1 => 'cost',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'complex',
        ),
        1 => 
        array (
          0 => 'cost',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'reversible evidence',
      'description' => 'For Architecture decision with evidence, explain reversible evidence with concrete evidence such as measure, revers and connect that evidence to the decision \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\'.',
      'terms' => 
      array (
        0 => 'measure',
        1 => 'revers',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'measure',
        ),
        1 => 
        array (
          0 => 'revers',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'ADR revisit',
      'description' => 'For Architecture decision with evidence, explain ADR revisit with concrete evidence such as adr, revisit and connect that evidence to the decision \'Choose between a modular monolith and extracting a reporting service for a small team. What evidence belongs in the decision?\'.',
      'terms' => 
      array (
        0 => 'adr',
        1 => 'revisit',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'adr',
        ),
        1 => 
        array (
          0 => 'revisit',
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
