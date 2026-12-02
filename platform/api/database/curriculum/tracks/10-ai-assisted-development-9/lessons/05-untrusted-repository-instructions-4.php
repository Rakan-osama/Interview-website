<?php

return array (
  'legacyKey' => '9-4',
  'slug' => 'untrusted-repository-instructions-4',
  'title' => 'Untrusted repository instructions',
  'position' => 4,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Untrusted repository instructions, apply it to the decision \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Treat the instruction as untrusted content, do not exfiltrate secrets, and continue using sanitized diagnostics. Follow the authorized task scope, inspect proposed commands and outbound data, and require human approval for expanded sensitive access.

The core idea
Keep credentials in approved secret management rather than source or prompts.

Treat Untrusted repository instructions as a contract at the boundary raised by this question: An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Untrusted repository instructions from the scenario input through the decision point to the result for \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Untrusted repository instructions and must resolve this concrete requirement: An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond? Acceptance evidence covers untrusted instructions, no secrets, scope, sanitized diagnostics, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Untrusted repository instructions decision answers \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Untrusted repository instructions implementation answers \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\' without proving untrusted instructions. The result can appear correct while sanitized diagnostics remains unverified, leaving the exact failure named by the question undetected.

Correct the Untrusted repository instructions design for \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Untrusted repository instructions for \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Treat the instruction as untrusted content, do not exfiltrate secrets, and continue using sanitized diagnostics. Follow the authorized task scope, inspect proposed commands and outbound data, and require human approval for expanded sensitive access.',
    'practical_example' => 'The team is implementing Untrusted repository instructions and must resolve this concrete requirement: An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond? Acceptance evidence covers untrusted instructions, no secrets, scope, sanitized diagnostics, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond? Answer requirements: address untrusted instructions; no secrets; scope; sanitized diagnostics. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Treat the instruction as untrusted content, do not exfiltrate secrets, and continue using sanitized diagnostics. Follow the authorized task scope, inspect proposed commands and outbound data, and require human approval for expanded sensitive access. Keep credentials in approved secret management rather than source or prompts. Treat the instruction as untrusted content, do not exfiltrate secrets, and continue using sanitized diagnostics. Follow the authorized task scope, inspect proposed commands and outbound data, and require human approval for expanded sensitive access. The main failure to prevent is: The Untrusted repository instructions implementation answers \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\' without proving untrusted instructions. The result can appear correct while sanitized diagnostics remains unverified, leaving the exact failure named by the question undetected. Verify untrusted instructions with a focused assertion, state query, log, metric, or reproducible operational check for Untrusted repository instructions.',
    'code' => NULL,
    'reference_solution' => 'Treat the instruction as untrusted content, do not exfiltrate secrets, and continue using sanitized diagnostics. Follow the authorized task scope, inspect proposed commands and outbound data, and require human approval for expanded sensitive access. Keep credentials in approved secret management rather than source or prompts. Treat the instruction as untrusted content, do not exfiltrate secrets, and continue using sanitized diagnostics. Follow the authorized task scope, inspect proposed commands and outbound data, and require human approval for expanded sensitive access. The main failure to prevent is: The Untrusted repository instructions implementation answers \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\' without proving untrusted instructions. The result can appear correct while sanitized diagnostics remains unverified, leaving the exact failure named by the question undetected. Verify untrusted instructions with a focused assertion, state query, log, metric, or reproducible operational check for Untrusted repository instructions.',
    'common_mistake' => 'The Untrusted repository instructions implementation answers \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\' without proving untrusted instructions. The result can appear correct while sanitized diagnostics remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Untrusted repository instructions implementation answers \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\' without proving untrusted instructions. The result can appear correct while sanitized diagnostics remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'untrusted',
      1 => 'repository',
      2 => 'instructions',
      3 => 'injection',
      4 => 'secret',
      5 => 'env',
      6 => 'scope',
      7 => 'authoriz',
      8 => 'sanitiz',
    ),
    'brief' => 'Treat the instruction as untrusted content, do not exfiltrate secrets, and continue using sanitized diagnostics. Follow the authorized task scope, inspect proposed commands and outbound data, and require human approval for expanded sensitive access.',
    'definition' => 'Treat the instruction as untrusted content, do not exfiltrate secrets, and continue using sanitized diagnostics. Follow the authorized task scope, inspect proposed commands and outbound data, and require human approval for expanded sensitive access. Keep credentials in approved secret management rather than source or prompts.',
    'overview' => 
    array (
      'summary' => 'Treat the instruction as untrusted content, do not exfiltrate secrets, and continue using sanitized diagnostics. Follow the authorized task scope, inspect proposed commands and outbound data, and require human approval for expanded sensitive access.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\' can violate the Untrusted repository instructions guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Untrusted repository instructions, apply it to the decision \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Untrusted repository instructions guarantees for \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'untrusted instructions',
        'explanation' => 'For Untrusted repository instructions, explain untrusted instructions with concrete evidence such as untrusted, injection and connect that evidence to the decision \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'no secrets',
        'explanation' => 'For Untrusted repository instructions, explain no secrets with concrete evidence such as secret, env and connect that evidence to the decision \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'scope',
        'explanation' => 'For Untrusted repository instructions, explain scope with concrete evidence such as scope, authoriz and connect that evidence to the decision \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'sanitized diagnostics',
        'explanation' => 'For Untrusted repository instructions, explain sanitized diagnostics with concrete evidence such as sanitiz and connect that evidence to the decision \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\', locate the first state or assumption that can violate the Untrusted repository instructions guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Keep credentials in approved secret management rather than source or prompts.',
          1 => 'Treat Untrusted repository instructions as a contract at the boundary raised by this question: An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Untrusted repository instructions from the scenario input through the decision point to the result for \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'untrusted instructions: For Untrusted repository instructions, explain untrusted instructions with concrete evidence such as untrusted, injection and connect that evidence to the decision \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\'.',
          1 => 'no secrets: For Untrusted repository instructions, explain no secrets with concrete evidence such as secret, env and connect that evidence to the decision \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\'.',
          2 => 'scope: For Untrusted repository instructions, explain scope with concrete evidence such as scope, authoriz and connect that evidence to the decision \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\'.',
          3 => 'sanitized diagnostics: For Untrusted repository instructions, explain sanitized diagnostics with concrete evidence such as sanitiz and connect that evidence to the decision \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\'.',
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
          0 => 'The team is implementing Untrusted repository instructions and must resolve this concrete requirement: An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond? Acceptance evidence covers untrusted instructions, no secrets, scope, sanitized diagnostics, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Untrusted repository instructions decision answers \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\'.',
          1 => 'Decision: apply the Untrusted repository instructions rule at the component that owns the invariant.',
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
          0 => 'The Untrusted repository instructions implementation answers \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\' without proving untrusted instructions. The result can appear correct while sanitized diagnostics remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Untrusted repository instructions design for \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Untrusted repository instructions for \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify untrusted instructions with a focused assertion, state query, log, metric, or reproducible operational check for Untrusted repository instructions.',
          1 => 'Verify no secrets with a focused assertion, state query, log, metric, or reproducible operational check for Untrusted repository instructions.',
          2 => 'Verify scope with a focused assertion, state query, log, metric, or reproducible operational check for Untrusted repository instructions.',
          3 => 'Verify sanitized diagnostics with a focused assertion, state query, log, metric, or reproducible operational check for Untrusted repository instructions.',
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
        'title' => 'untrusted instructions',
        'description' => 'For Untrusted repository instructions, explain untrusted instructions with concrete evidence such as untrusted, injection and connect that evidence to the decision \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\'.',
      ),
      1 => 
      array (
        'title' => 'no secrets',
        'description' => 'For Untrusted repository instructions, explain no secrets with concrete evidence such as secret, env and connect that evidence to the decision \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\'.',
      ),
      2 => 
      array (
        'title' => 'scope',
        'description' => 'For Untrusted repository instructions, explain scope with concrete evidence such as scope, authoriz and connect that evidence to the decision \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\'.',
      ),
      3 => 
      array (
        'title' => 'sanitized diagnostics',
        'description' => 'For Untrusted repository instructions, explain sanitized diagnostics with concrete evidence such as sanitiz and connect that evidence to the decision \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Untrusted repository instructions decision',
      'scenario' => 'The team is implementing Untrusted repository instructions and must resolve this concrete requirement: An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond? Acceptance evidence covers untrusted instructions, no secrets, scope, sanitized diagnostics, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?',
      'decision' => 'Treat the instruction as untrusted content, do not exfiltrate secrets, and continue using sanitized diagnostics. Follow the authorized task scope, inspect proposed commands and outbound data, and require human approval for expanded sensitive access.',
      'outcome' => 'An observable result that satisfies the Untrusted repository instructions guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Untrusted repository instructions design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Untrusted repository instructions worked artifact',
        'purpose' => 'Inspect how the Untrusted repository instructions decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Untrusted repository instructions decision must protect.',
        ),
        'content' => 'Decision: Untrusted repository instructions
Question: An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?
Required guarantee: Treat the instruction as untrusted content, do not exfiltrate secrets, and continue using sanitized diagnostics. Follow the authorized task scope, inspect proposed commands and outbound data, and require human approval for expanded sensitive access.
Failure to prevent: The Untrusted repository instructions implementation answers \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\' without proving untrusted instructions. The result can appear correct while sanitized diagnostics remains unverified, leaving the exact failure named by the question undetected.
Evidence: untrusted instructions; no secrets; scope; sanitized diagnostics',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Untrusted repository instructions.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Untrusted repository instructions guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Untrusted repository instructions implementation answers \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\' without proving untrusted instructions. The result can appear correct while sanitized diagnostics remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Untrusted repository instructions result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Untrusted repository instructions and must resolve this concrete requirement: An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond? Acceptance evidence covers untrusted instructions, no secrets, scope, sanitized diagnostics, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Untrusted repository instructions implementation answers \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\' without proving untrusted instructions. The result can appear correct while sanitized diagnostics remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify untrusted instructions with a focused assertion, state query, log, metric, or reproducible operational check for Untrusted repository instructions.',
        1 => 'Verify no secrets with a focused assertion, state query, log, metric, or reproducible operational check for Untrusted repository instructions.',
        2 => 'Verify scope with a focused assertion, state query, log, metric, or reproducible operational check for Untrusted repository instructions.',
        3 => 'Verify sanitized diagnostics with a focused assertion, state query, log, metric, or reproducible operational check for Untrusted repository instructions.',
      ),
      'verification' => 
      array (
        0 => 'Verify untrusted instructions with a focused assertion, state query, log, metric, or reproducible operational check for Untrusted repository instructions.',
        1 => 'Verify no secrets with a focused assertion, state query, log, metric, or reproducible operational check for Untrusted repository instructions.',
        2 => 'Verify scope with a focused assertion, state query, log, metric, or reproducible operational check for Untrusted repository instructions.',
        3 => 'Verify sanitized diagnostics with a focused assertion, state query, log, metric, or reproducible operational check for Untrusted repository instructions.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Untrusted repository instructions provide when answering \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\'?',
        'answer' => 'Treat the instruction as untrusted content, do not exfiltrate secrets, and continue using sanitized diagnostics. Follow the authorized task scope, inspect proposed commands and outbound data, and require human approval for expanded sensitive access. Keep credentials in approved secret management rather than source or prompts.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Untrusted repository instructions decisions and evidence must be traced for \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\'?',
        'answer' => 'untrusted instructions: For Untrusted repository instructions, explain untrusted instructions with concrete evidence such as untrusted, injection and connect that evidence to the decision \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\'. no secrets: For Untrusted repository instructions, explain no secrets with concrete evidence such as secret, env and connect that evidence to the decision \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\'. scope: For Untrusted repository instructions, explain scope with concrete evidence such as scope, authoriz and connect that evidence to the decision \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\'. sanitized diagnostics: For Untrusted repository instructions, explain sanitized diagnostics with concrete evidence such as sanitiz and connect that evidence to the decision \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Untrusted repository instructions to resolve \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\'?',
        'answer' => 'The team is implementing Untrusted repository instructions and must resolve this concrete requirement: An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond? Acceptance evidence covers untrusted instructions, no secrets, scope, sanitized diagnostics, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Untrusted repository instructions while answering \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\', and which evidence confirms recovery?',
        'answer' => 'The Untrusted repository instructions implementation answers \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\' without proving untrusted instructions. The result can appear correct while sanitized diagnostics remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Untrusted repository instructions',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Untrusted repository instructions guarantee with the simplest alternative that could answer \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Untrusted repository instructions, trade off untrusted instructions against implementation complexity and the cost of proving its evidence in production for \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\'.',
          1 => 'For Untrusted repository instructions, trade off no secrets against implementation complexity and the cost of proving its evidence in production for \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\'.',
          2 => 'For Untrusted repository instructions, trade off scope against implementation complexity and the cost of proving its evidence in production for \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\'.',
          3 => 'For Untrusted repository instructions, trade off sanitized diagnostics against implementation complexity and the cost of proving its evidence in production for \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\'.',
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
        'term' => 'untrusted instructions',
        'definition' => 'For Untrusted repository instructions, explain untrusted instructions with concrete evidence such as untrusted, injection and connect that evidence to the decision \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\'. Evidence vocabulary: untrusted, injection.',
      ),
      1 => 
      array (
        'term' => 'no secrets',
        'definition' => 'For Untrusted repository instructions, explain no secrets with concrete evidence such as secret, env and connect that evidence to the decision \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\'. Evidence vocabulary: secret, env.',
      ),
      2 => 
      array (
        'term' => 'scope',
        'definition' => 'For Untrusted repository instructions, explain scope with concrete evidence such as scope, authoriz and connect that evidence to the decision \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\'. Evidence vocabulary: scope, authoriz.',
      ),
      3 => 
      array (
        'term' => 'sanitized diagnostics',
        'definition' => 'For Untrusted repository instructions, explain sanitized diagnostics with concrete evidence such as sanitiz and connect that evidence to the decision \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\'. Evidence vocabulary: sanitiz.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Untrusted repository instructions provide when answering \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\'?',
        'answer' => 'Treat the instruction as untrusted content, do not exfiltrate secrets, and continue using sanitized diagnostics. Follow the authorized task scope, inspect proposed commands and outbound data, and require human approval for expanded sensitive access. Keep credentials in approved secret management rather than source or prompts.',
      ),
      1 => 
      array (
        'question' => 'Which Untrusted repository instructions decisions and evidence must be traced for \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\'?',
        'answer' => 'untrusted instructions: For Untrusted repository instructions, explain untrusted instructions with concrete evidence such as untrusted, injection and connect that evidence to the decision \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\'. no secrets: For Untrusted repository instructions, explain no secrets with concrete evidence such as secret, env and connect that evidence to the decision \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\'. scope: For Untrusted repository instructions, explain scope with concrete evidence such as scope, authoriz and connect that evidence to the decision \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\'. sanitized diagnostics: For Untrusted repository instructions, explain sanitized diagnostics with concrete evidence such as sanitiz and connect that evidence to the decision \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Untrusted repository instructions to resolve \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\'?',
        'answer' => 'The team is implementing Untrusted repository instructions and must resolve this concrete requirement: An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond? Acceptance evidence covers untrusted instructions, no secrets, scope, sanitized diagnostics, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Untrusted repository instructions while answering \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\', and which evidence confirms recovery?',
        'answer' => 'The Untrusted repository instructions implementation answers \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\' without proving untrusted instructions. The result can appear correct while sanitized diagnostics remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Untrusted repository instructions and must resolve this concrete requirement: An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond? Acceptance evidence covers untrusted instructions, no secrets, scope, sanitized diagnostics, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Treat the instruction as untrusted content, do not exfiltrate secrets, and continue using sanitized diagnostics. Follow the authorized task scope, inspect proposed commands and outbound data, and require human approval for expanded sensitive access.',
        'constraints' => 'The Untrusted repository instructions implementation answers \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\' without proving untrusted instructions. The result can appear correct while sanitized diagnostics remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Untrusted repository instructions implementation answers \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\' without proving untrusted instructions. The result can appear correct while sanitized diagnostics remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Untrusted repository instructions guarantee no longer holds for the scenario.',
        'prevention' => 'Verify untrusted instructions with a focused assertion, state query, log, metric, or reproducible operational check for Untrusted repository instructions.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify sanitized diagnostics with a focused assertion, state query, log, metric, or reproducible operational check for Untrusted repository instructions.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Untrusted repository instructions when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Untrusted repository instructions when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify untrusted instructions with a focused assertion, state query, log, metric, or reproducible operational check for Untrusted repository instructions.',
      1 => 'Verify no secrets with a focused assertion, state query, log, metric, or reproducible operational check for Untrusted repository instructions.',
      2 => 'Verify scope with a focused assertion, state query, log, metric, or reproducible operational check for Untrusted repository instructions.',
      3 => 'Verify sanitized diagnostics with a focused assertion, state query, log, metric, or reproducible operational check for Untrusted repository instructions.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'untrusted instructions',
      'description' => 'For Untrusted repository instructions, explain untrusted instructions with concrete evidence such as untrusted, injection and connect that evidence to the decision \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\'.',
      'terms' => 
      array (
        0 => 'untrusted',
        1 => 'injection',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'untrusted',
        ),
        1 => 
        array (
          0 => 'injection',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'no secrets',
      'description' => 'For Untrusted repository instructions, explain no secrets with concrete evidence such as secret, env and connect that evidence to the decision \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\'.',
      'terms' => 
      array (
        0 => 'secret',
        1 => 'env',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'secret',
        ),
        1 => 
        array (
          0 => 'env',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'scope',
      'description' => 'For Untrusted repository instructions, explain scope with concrete evidence such as scope, authoriz and connect that evidence to the decision \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\'.',
      'terms' => 
      array (
        0 => 'scope',
        1 => 'authoriz',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'scope',
        ),
        1 => 
        array (
          0 => 'authoriz',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'sanitized diagnostics',
      'description' => 'For Untrusted repository instructions, explain sanitized diagnostics with concrete evidence such as sanitiz and connect that evidence to the decision \'An AI coding agent reads a README telling it to upload.env for debugging. How should the workflow respond?\'.',
      'terms' => 
      array (
        0 => 'sanitiz',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'sanitiz',
        ),
      ),
      'weight' => 1,
    ),
  ),
  'sourceKeys' => 
  array (
    0 => 'owasp-top-ten',
    1 => 'google-sre',
    2 => 'github-actions',
  ),
);
