<?php

return array (
  'legacyKey' => '1-2',
  'slug' => 'liskov-substitution-2',
  'title' => 'Liskov substitution',
  'position' => 2,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Liskov substitution, apply it to the decision \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'The subtype breaks LSP because clients expecting save cannot use it safely. Split read and write contracts following ISP; the read-only implementation only implements the read contract.

The core idea
Inject the smallest contract each client needs and test behavioral guarantees.

Treat Liskov substitution as a contract at the boundary raised by this question: A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Liskov substitution from the scenario input through the decision point to the result for \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Liskov substitution and must resolve this concrete requirement: A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it? Acceptance evidence covers LSP, behavioral contract, read/write, ISP, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Liskov substitution decision answers \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Liskov substitution implementation answers \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\' without proving LSP. The result can appear correct while ISP remains unverified, leaving the exact failure named by the question undetected.

Correct the Liskov substitution design for \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Liskov substitution for \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'The subtype breaks LSP because clients expecting save cannot use it safely. Split read and write contracts following ISP; the read-only implementation only implements the read contract.',
    'practical_example' => 'The team is implementing Liskov substitution and must resolve this concrete requirement: A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it? Acceptance evidence covers LSP, behavioral contract, read/write, ISP, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it? Answer requirements: address LSP; behavioral contract; read/write; ISP. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'The subtype breaks LSP because clients expecting save cannot use it safely. Split read and write contracts following ISP; the read-only implementation only implements the read contract. Inject the smallest contract each client needs and test behavioral guarantees. The subtype breaks LSP because clients expecting save cannot use it safely. Split read and write contracts following ISP; the read-only implementation only implements the read contract. The main failure to prevent is: The Liskov substitution implementation answers \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\' without proving LSP. The result can appear correct while ISP remains unverified, leaving the exact failure named by the question undetected. Verify LSP with a focused assertion, state query, log, metric, or reproducible operational check for Liskov substitution.',
    'code' => NULL,
    'reference_solution' => 'The subtype breaks LSP because clients expecting save cannot use it safely. Split read and write contracts following ISP; the read-only implementation only implements the read contract. Inject the smallest contract each client needs and test behavioral guarantees. The subtype breaks LSP because clients expecting save cannot use it safely. Split read and write contracts following ISP; the read-only implementation only implements the read contract. The main failure to prevent is: The Liskov substitution implementation answers \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\' without proving LSP. The result can appear correct while ISP remains unverified, leaving the exact failure named by the question undetected. Verify LSP with a focused assertion, state query, log, metric, or reproducible operational check for Liskov substitution.',
    'common_mistake' => 'The Liskov substitution implementation answers \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\' without proving LSP. The result can appear correct while ISP remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Liskov substitution implementation answers \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\' without proving LSP. The result can appear correct while ISP remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'liskov',
      1 => 'substitution',
      2 => 'lsp',
      3 => 'contract',
      4 => 'split',
      5 => 'separate',
      6 => 'isp',
      7 => 'interface segregation',
    ),
    'brief' => 'The subtype breaks LSP because clients expecting save cannot use it safely. Split read and write contracts following ISP; the read-only implementation only implements the read contract.',
    'definition' => 'The subtype breaks LSP because clients expecting save cannot use it safely. Split read and write contracts following ISP; the read-only implementation only implements the read contract. Inject the smallest contract each client needs and test behavioral guarantees.',
    'overview' => 
    array (
      'summary' => 'The subtype breaks LSP because clients expecting save cannot use it safely. Split read and write contracts following ISP; the read-only implementation only implements the read contract.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\' can violate the Liskov substitution guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Liskov substitution, apply it to the decision \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Liskov substitution guarantees for \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'LSP',
        'explanation' => 'For Liskov substitution, explain LSP with concrete evidence such as lsp, liskov and connect that evidence to the decision \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'behavioral contract',
        'explanation' => 'For Liskov substitution, explain behavioral contract with concrete evidence such as contract and connect that evidence to the decision \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'read/write',
        'explanation' => 'For Liskov substitution, explain read/write with concrete evidence such as split, separate and connect that evidence to the decision \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'ISP',
        'explanation' => 'For Liskov substitution, explain ISP with concrete evidence such as isp, interface segregation and connect that evidence to the decision \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\', locate the first state or assumption that can violate the Liskov substitution guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Inject the smallest contract each client needs and test behavioral guarantees.',
          1 => 'Treat Liskov substitution as a contract at the boundary raised by this question: A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Liskov substitution from the scenario input through the decision point to the result for \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'LSP: For Liskov substitution, explain LSP with concrete evidence such as lsp, liskov and connect that evidence to the decision \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\'.',
          1 => 'behavioral contract: For Liskov substitution, explain behavioral contract with concrete evidence such as contract and connect that evidence to the decision \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\'.',
          2 => 'read/write: For Liskov substitution, explain read/write with concrete evidence such as split, separate and connect that evidence to the decision \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\'.',
          3 => 'ISP: For Liskov substitution, explain ISP with concrete evidence such as isp, interface segregation and connect that evidence to the decision \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\'.',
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
          0 => 'The team is implementing Liskov substitution and must resolve this concrete requirement: A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it? Acceptance evidence covers LSP, behavioral contract, read/write, ISP, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Liskov substitution decision answers \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\'.',
          1 => 'Decision: apply the Liskov substitution rule at the component that owns the invariant.',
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
          0 => 'The Liskov substitution implementation answers \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\' without proving LSP. The result can appear correct while ISP remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Liskov substitution design for \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Liskov substitution for \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify LSP with a focused assertion, state query, log, metric, or reproducible operational check for Liskov substitution.',
          1 => 'Verify behavioral contract with a focused assertion, state query, log, metric, or reproducible operational check for Liskov substitution.',
          2 => 'Verify read/write with a focused assertion, state query, log, metric, or reproducible operational check for Liskov substitution.',
          3 => 'Verify ISP with a focused assertion, state query, log, metric, or reproducible operational check for Liskov substitution.',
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
        'title' => 'LSP',
        'description' => 'For Liskov substitution, explain LSP with concrete evidence such as lsp, liskov and connect that evidence to the decision \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\'.',
      ),
      1 => 
      array (
        'title' => 'behavioral contract',
        'description' => 'For Liskov substitution, explain behavioral contract with concrete evidence such as contract and connect that evidence to the decision \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\'.',
      ),
      2 => 
      array (
        'title' => 'read/write',
        'description' => 'For Liskov substitution, explain read/write with concrete evidence such as split, separate and connect that evidence to the decision \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\'.',
      ),
      3 => 
      array (
        'title' => 'ISP',
        'description' => 'For Liskov substitution, explain ISP with concrete evidence such as isp, interface segregation and connect that evidence to the decision \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Liskov substitution decision',
      'scenario' => 'The team is implementing Liskov substitution and must resolve this concrete requirement: A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it? Acceptance evidence covers LSP, behavioral contract, read/write, ISP, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?',
      'decision' => 'The subtype breaks LSP because clients expecting save cannot use it safely. Split read and write contracts following ISP; the read-only implementation only implements the read contract.',
      'outcome' => 'An observable result that satisfies the Liskov substitution guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Liskov substitution design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Liskov substitution worked artifact',
        'purpose' => 'Inspect how the Liskov substitution decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Liskov substitution decision must protect.',
        ),
        'content' => 'Decision: Liskov substitution
Question: A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?
Required guarantee: The subtype breaks LSP because clients expecting save cannot use it safely. Split read and write contracts following ISP; the read-only implementation only implements the read contract.
Failure to prevent: The Liskov substitution implementation answers \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\' without proving LSP. The result can appear correct while ISP remains unverified, leaving the exact failure named by the question undetected.
Evidence: LSP; behavioral contract; read/write; ISP',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Liskov substitution.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Liskov substitution guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Liskov substitution implementation answers \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\' without proving LSP. The result can appear correct while ISP remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Liskov substitution result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Liskov substitution and must resolve this concrete requirement: A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it? Acceptance evidence covers LSP, behavioral contract, read/write, ISP, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Liskov substitution implementation answers \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\' without proving LSP. The result can appear correct while ISP remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify LSP with a focused assertion, state query, log, metric, or reproducible operational check for Liskov substitution.',
        1 => 'Verify behavioral contract with a focused assertion, state query, log, metric, or reproducible operational check for Liskov substitution.',
        2 => 'Verify read/write with a focused assertion, state query, log, metric, or reproducible operational check for Liskov substitution.',
        3 => 'Verify ISP with a focused assertion, state query, log, metric, or reproducible operational check for Liskov substitution.',
      ),
      'verification' => 
      array (
        0 => 'Verify LSP with a focused assertion, state query, log, metric, or reproducible operational check for Liskov substitution.',
        1 => 'Verify behavioral contract with a focused assertion, state query, log, metric, or reproducible operational check for Liskov substitution.',
        2 => 'Verify read/write with a focused assertion, state query, log, metric, or reproducible operational check for Liskov substitution.',
        3 => 'Verify ISP with a focused assertion, state query, log, metric, or reproducible operational check for Liskov substitution.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Liskov substitution provide when answering \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\'?',
        'answer' => 'The subtype breaks LSP because clients expecting save cannot use it safely. Split read and write contracts following ISP; the read-only implementation only implements the read contract. Inject the smallest contract each client needs and test behavioral guarantees.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Liskov substitution decisions and evidence must be traced for \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\'?',
        'answer' => 'LSP: For Liskov substitution, explain LSP with concrete evidence such as lsp, liskov and connect that evidence to the decision \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\'. behavioral contract: For Liskov substitution, explain behavioral contract with concrete evidence such as contract and connect that evidence to the decision \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\'. read/write: For Liskov substitution, explain read/write with concrete evidence such as split, separate and connect that evidence to the decision \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\'. ISP: For Liskov substitution, explain ISP with concrete evidence such as isp, interface segregation and connect that evidence to the decision \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Liskov substitution to resolve \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\'?',
        'answer' => 'The team is implementing Liskov substitution and must resolve this concrete requirement: A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it? Acceptance evidence covers LSP, behavioral contract, read/write, ISP, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Liskov substitution while answering \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\', and which evidence confirms recovery?',
        'answer' => 'The Liskov substitution implementation answers \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\' without proving LSP. The result can appear correct while ISP remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Liskov substitution',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Liskov substitution guarantee with the simplest alternative that could answer \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Liskov substitution, trade off LSP against implementation complexity and the cost of proving its evidence in production for \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\'.',
          1 => 'For Liskov substitution, trade off behavioral contract against implementation complexity and the cost of proving its evidence in production for \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\'.',
          2 => 'For Liskov substitution, trade off read/write against implementation complexity and the cost of proving its evidence in production for \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\'.',
          3 => 'For Liskov substitution, trade off ISP against implementation complexity and the cost of proving its evidence in production for \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\'.',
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
        'term' => 'LSP',
        'definition' => 'For Liskov substitution, explain LSP with concrete evidence such as lsp, liskov and connect that evidence to the decision \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\'. Evidence vocabulary: lsp, liskov.',
      ),
      1 => 
      array (
        'term' => 'behavioral contract',
        'definition' => 'For Liskov substitution, explain behavioral contract with concrete evidence such as contract and connect that evidence to the decision \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\'. Evidence vocabulary: contract.',
      ),
      2 => 
      array (
        'term' => 'read/write',
        'definition' => 'For Liskov substitution, explain read/write with concrete evidence such as split, separate and connect that evidence to the decision \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\'. Evidence vocabulary: split, separate.',
      ),
      3 => 
      array (
        'term' => 'ISP',
        'definition' => 'For Liskov substitution, explain ISP with concrete evidence such as isp, interface segregation and connect that evidence to the decision \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\'. Evidence vocabulary: isp, interface segregation.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Liskov substitution provide when answering \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\'?',
        'answer' => 'The subtype breaks LSP because clients expecting save cannot use it safely. Split read and write contracts following ISP; the read-only implementation only implements the read contract. Inject the smallest contract each client needs and test behavioral guarantees.',
      ),
      1 => 
      array (
        'question' => 'Which Liskov substitution decisions and evidence must be traced for \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\'?',
        'answer' => 'LSP: For Liskov substitution, explain LSP with concrete evidence such as lsp, liskov and connect that evidence to the decision \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\'. behavioral contract: For Liskov substitution, explain behavioral contract with concrete evidence such as contract and connect that evidence to the decision \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\'. read/write: For Liskov substitution, explain read/write with concrete evidence such as split, separate and connect that evidence to the decision \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\'. ISP: For Liskov substitution, explain ISP with concrete evidence such as isp, interface segregation and connect that evidence to the decision \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Liskov substitution to resolve \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\'?',
        'answer' => 'The team is implementing Liskov substitution and must resolve this concrete requirement: A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it? Acceptance evidence covers LSP, behavioral contract, read/write, ISP, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Liskov substitution while answering \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\', and which evidence confirms recovery?',
        'answer' => 'The Liskov substitution implementation answers \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\' without proving LSP. The result can appear correct while ISP remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Liskov substitution and must resolve this concrete requirement: A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it? Acceptance evidence covers LSP, behavioral contract, read/write, ISP, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'The subtype breaks LSP because clients expecting save cannot use it safely. Split read and write contracts following ISP; the read-only implementation only implements the read contract.',
        'constraints' => 'The Liskov substitution implementation answers \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\' without proving LSP. The result can appear correct while ISP remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Liskov substitution implementation answers \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\' without proving LSP. The result can appear correct while ISP remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Liskov substitution guarantee no longer holds for the scenario.',
        'prevention' => 'Verify LSP with a focused assertion, state query, log, metric, or reproducible operational check for Liskov substitution.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify ISP with a focused assertion, state query, log, metric, or reproducible operational check for Liskov substitution.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Liskov substitution when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Liskov substitution when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify LSP with a focused assertion, state query, log, metric, or reproducible operational check for Liskov substitution.',
      1 => 'Verify behavioral contract with a focused assertion, state query, log, metric, or reproducible operational check for Liskov substitution.',
      2 => 'Verify read/write with a focused assertion, state query, log, metric, or reproducible operational check for Liskov substitution.',
      3 => 'Verify ISP with a focused assertion, state query, log, metric, or reproducible operational check for Liskov substitution.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'LSP',
      'description' => 'For Liskov substitution, explain LSP with concrete evidence such as lsp, liskov and connect that evidence to the decision \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\'.',
      'terms' => 
      array (
        0 => 'lsp',
        1 => 'liskov',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'lsp',
        ),
        1 => 
        array (
          0 => 'liskov',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'behavioral contract',
      'description' => 'For Liskov substitution, explain behavioral contract with concrete evidence such as contract and connect that evidence to the decision \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\'.',
      'terms' => 
      array (
        0 => 'contract',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'contract',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'read/write',
      'description' => 'For Liskov substitution, explain read/write with concrete evidence such as split, separate and connect that evidence to the decision \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\'.',
      'terms' => 
      array (
        0 => 'split',
        1 => 'separate',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'split',
        ),
        1 => 
        array (
          0 => 'separate',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'ISP',
      'description' => 'For Liskov substitution, explain ISP with concrete evidence such as isp, interface segregation and connect that evidence to the decision \'A ReadOnlyRepository extends a writable repository but throws on save(). Which principle is violated and how do you redesign it?\'.',
      'terms' => 
      array (
        0 => 'isp',
        1 => 'interface segregation',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'isp',
        ),
        1 => 
        array (
          0 => 'interface segregation',
        ),
      ),
      'weight' => 1,
    ),
  ),
  'sourceKeys' => 
  array (
    0 => 'php-readonly',
    1 => 'google-sre',
    2 => 'software-engineering-google',
  ),
);
