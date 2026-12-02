<?php

return array (
  'legacyKey' => '21-4',
  'slug' => 'insecure-deserialization-4',
  'title' => 'Insecure deserialization',
  'position' => 4,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Insecure deserialization, apply it to the decision \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Do not unserialize untrusted input. Use JSON with strict shape/type validation for plain data and avoid treating it as executable behavior.

The core idea
If legacy data must be supported, migrate to a safe format with authenticated provenance and narrowly reviewed handling; allowed_classes is not a general guarantee of safety.

Treat Insecure deserialization as a contract at the boundary raised by this question: Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Insecure deserialization from the scenario input through the decision point to the result for \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Insecure deserialization and must resolve this concrete requirement: Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange? Acceptance evidence covers avoid unserialize, JSON schema, gadget risk, migration trust, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Insecure deserialization decision answers \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Insecure deserialization implementation answers \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\' without proving avoid unserialize. The result can appear correct while migration trust remains unverified, leaving the exact failure named by the question undetected.

Correct the Insecure deserialization design for \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Insecure deserialization for \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Do not unserialize untrusted input. Use JSON with strict shape/type validation for plain data and avoid treating it as executable behavior.',
    'practical_example' => 'The team is implementing Insecure deserialization and must resolve this concrete requirement: Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange? Acceptance evidence covers avoid unserialize, JSON schema, gadget risk, migration trust, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange? Answer requirements: address avoid unserialize; JSON schema; gadget risk; migration trust. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Do not unserialize untrusted input. Use JSON with strict shape/type validation for plain data and avoid treating it as executable behavior. If legacy data must be supported, migrate to a safe format with authenticated provenance and narrowly reviewed handling; allowed_classes is not a general guarantee of safety. Do not unserialize untrusted input. Use JSON with strict shape/type validation for plain data and avoid treating it as executable behavior. The main failure to prevent is: The Insecure deserialization implementation answers \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\' without proving avoid unserialize. The result can appear correct while migration trust remains unverified, leaving the exact failure named by the question undetected. Verify avoid unserialize with a focused assertion, state query, log, metric, or reproducible operational check for Insecure deserialization.',
    'code' => NULL,
    'reference_solution' => 'Do not unserialize untrusted input. Use JSON with strict shape/type validation for plain data and avoid treating it as executable behavior. If legacy data must be supported, migrate to a safe format with authenticated provenance and narrowly reviewed handling; allowed_classes is not a general guarantee of safety. Do not unserialize untrusted input. Use JSON with strict shape/type validation for plain data and avoid treating it as executable behavior. The main failure to prevent is: The Insecure deserialization implementation answers \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\' without proving avoid unserialize. The result can appear correct while migration trust remains unverified, leaving the exact failure named by the question undetected. Verify avoid unserialize with a focused assertion, state query, log, metric, or reproducible operational check for Insecure deserialization.',
    'common_mistake' => 'The Insecure deserialization implementation answers \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\' without proving avoid unserialize. The result can appear correct while migration trust remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Insecure deserialization implementation answers \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\' without proving avoid unserialize. The result can appear correct while migration trust remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'insecure',
      1 => 'deserialization',
      2 => 'unserialize',
      3 => 'json',
      4 => 'schema',
      5 => 'gadget',
      6 => 'magic',
      7 => 'migrat',
      8 => 'authentic',
    ),
    'brief' => 'Do not unserialize untrusted input. Use JSON with strict shape/type validation for plain data and avoid treating it as executable behavior.',
    'definition' => 'Do not unserialize untrusted input. Use JSON with strict shape/type validation for plain data and avoid treating it as executable behavior. If legacy data must be supported, migrate to a safe format with authenticated provenance and narrowly reviewed handling; allowed_classes is not a general guarantee of safety.',
    'overview' => 
    array (
      'summary' => 'Do not unserialize untrusted input. Use JSON with strict shape/type validation for plain data and avoid treating it as executable behavior.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\' can violate the Insecure deserialization guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Insecure deserialization, apply it to the decision \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Insecure deserialization guarantees for \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'avoid unserialize',
        'explanation' => 'For Insecure deserialization, explain avoid unserialize with concrete evidence such as unserialize and connect that evidence to the decision \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'JSON schema',
        'explanation' => 'For Insecure deserialization, explain JSON schema with concrete evidence such as json, schema and connect that evidence to the decision \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'gadget risk',
        'explanation' => 'For Insecure deserialization, explain gadget risk with concrete evidence such as gadget, magic and connect that evidence to the decision \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'migration trust',
        'explanation' => 'For Insecure deserialization, explain migration trust with concrete evidence such as migrat, authentic and connect that evidence to the decision \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\', locate the first state or assumption that can violate the Insecure deserialization guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'If legacy data must be supported, migrate to a safe format with authenticated provenance and narrowly reviewed handling; allowed_classes is not a general guarantee of safety.',
          1 => 'Treat Insecure deserialization as a contract at the boundary raised by this question: Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Insecure deserialization from the scenario input through the decision point to the result for \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'avoid unserialize: For Insecure deserialization, explain avoid unserialize with concrete evidence such as unserialize and connect that evidence to the decision \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\'.',
          1 => 'JSON schema: For Insecure deserialization, explain JSON schema with concrete evidence such as json, schema and connect that evidence to the decision \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\'.',
          2 => 'gadget risk: For Insecure deserialization, explain gadget risk with concrete evidence such as gadget, magic and connect that evidence to the decision \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\'.',
          3 => 'migration trust: For Insecure deserialization, explain migration trust with concrete evidence such as migrat, authentic and connect that evidence to the decision \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\'.',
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
          0 => 'The team is implementing Insecure deserialization and must resolve this concrete requirement: Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange? Acceptance evidence covers avoid unserialize, JSON schema, gadget risk, migration trust, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Insecure deserialization decision answers \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\'.',
          1 => 'Decision: apply the Insecure deserialization rule at the component that owns the invariant.',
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
          0 => 'The Insecure deserialization implementation answers \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\' without proving avoid unserialize. The result can appear correct while migration trust remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Insecure deserialization design for \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Insecure deserialization for \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify avoid unserialize with a focused assertion, state query, log, metric, or reproducible operational check for Insecure deserialization.',
          1 => 'Verify JSON schema with a focused assertion, state query, log, metric, or reproducible operational check for Insecure deserialization.',
          2 => 'Verify gadget risk with a focused assertion, state query, log, metric, or reproducible operational check for Insecure deserialization.',
          3 => 'Verify migration trust with a focused assertion, state query, log, metric, or reproducible operational check for Insecure deserialization.',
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
        'title' => 'avoid unserialize',
        'description' => 'For Insecure deserialization, explain avoid unserialize with concrete evidence such as unserialize and connect that evidence to the decision \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\'.',
      ),
      1 => 
      array (
        'title' => 'JSON schema',
        'description' => 'For Insecure deserialization, explain JSON schema with concrete evidence such as json, schema and connect that evidence to the decision \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\'.',
      ),
      2 => 
      array (
        'title' => 'gadget risk',
        'description' => 'For Insecure deserialization, explain gadget risk with concrete evidence such as gadget, magic and connect that evidence to the decision \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\'.',
      ),
      3 => 
      array (
        'title' => 'migration trust',
        'description' => 'For Insecure deserialization, explain migration trust with concrete evidence such as migrat, authentic and connect that evidence to the decision \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Insecure deserialization decision',
      'scenario' => 'The team is implementing Insecure deserialization and must resolve this concrete requirement: Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange? Acceptance evidence covers avoid unserialize, JSON schema, gadget risk, migration trust, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?',
      'decision' => 'Do not unserialize untrusted input. Use JSON with strict shape/type validation for plain data and avoid treating it as executable behavior.',
      'outcome' => 'An observable result that satisfies the Insecure deserialization guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Insecure deserialization design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Insecure deserialization worked artifact',
        'purpose' => 'Inspect how the Insecure deserialization decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Insecure deserialization decision must protect.',
        ),
        'content' => 'Decision: Insecure deserialization
Question: Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?
Required guarantee: Do not unserialize untrusted input. Use JSON with strict shape/type validation for plain data and avoid treating it as executable behavior.
Failure to prevent: The Insecure deserialization implementation answers \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\' without proving avoid unserialize. The result can appear correct while migration trust remains unverified, leaving the exact failure named by the question undetected.
Evidence: avoid unserialize; JSON schema; gadget risk; migration trust',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Insecure deserialization.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Insecure deserialization guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Insecure deserialization implementation answers \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\' without proving avoid unserialize. The result can appear correct while migration trust remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Insecure deserialization result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Insecure deserialization and must resolve this concrete requirement: Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange? Acceptance evidence covers avoid unserialize, JSON schema, gadget risk, migration trust, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Insecure deserialization implementation answers \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\' without proving avoid unserialize. The result can appear correct while migration trust remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify avoid unserialize with a focused assertion, state query, log, metric, or reproducible operational check for Insecure deserialization.',
        1 => 'Verify JSON schema with a focused assertion, state query, log, metric, or reproducible operational check for Insecure deserialization.',
        2 => 'Verify gadget risk with a focused assertion, state query, log, metric, or reproducible operational check for Insecure deserialization.',
        3 => 'Verify migration trust with a focused assertion, state query, log, metric, or reproducible operational check for Insecure deserialization.',
      ),
      'verification' => 
      array (
        0 => 'Verify avoid unserialize with a focused assertion, state query, log, metric, or reproducible operational check for Insecure deserialization.',
        1 => 'Verify JSON schema with a focused assertion, state query, log, metric, or reproducible operational check for Insecure deserialization.',
        2 => 'Verify gadget risk with a focused assertion, state query, log, metric, or reproducible operational check for Insecure deserialization.',
        3 => 'Verify migration trust with a focused assertion, state query, log, metric, or reproducible operational check for Insecure deserialization.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Insecure deserialization provide when answering \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\'?',
        'answer' => 'Do not unserialize untrusted input. Use JSON with strict shape/type validation for plain data and avoid treating it as executable behavior. If legacy data must be supported, migrate to a safe format with authenticated provenance and narrowly reviewed handling; allowed_classes is not a general guarantee of safety.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Insecure deserialization decisions and evidence must be traced for \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\'?',
        'answer' => 'avoid unserialize: For Insecure deserialization, explain avoid unserialize with concrete evidence such as unserialize and connect that evidence to the decision \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\'. JSON schema: For Insecure deserialization, explain JSON schema with concrete evidence such as json, schema and connect that evidence to the decision \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\'. gadget risk: For Insecure deserialization, explain gadget risk with concrete evidence such as gadget, magic and connect that evidence to the decision \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\'. migration trust: For Insecure deserialization, explain migration trust with concrete evidence such as migrat, authentic and connect that evidence to the decision \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Insecure deserialization to resolve \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\'?',
        'answer' => 'The team is implementing Insecure deserialization and must resolve this concrete requirement: Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange? Acceptance evidence covers avoid unserialize, JSON schema, gadget risk, migration trust, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Insecure deserialization while answering \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\', and which evidence confirms recovery?',
        'answer' => 'The Insecure deserialization implementation answers \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\' without proving avoid unserialize. The result can appear correct while migration trust remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Insecure deserialization',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Insecure deserialization guarantee with the simplest alternative that could answer \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Insecure deserialization, trade off avoid unserialize against implementation complexity and the cost of proving its evidence in production for \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\'.',
          1 => 'For Insecure deserialization, trade off JSON schema against implementation complexity and the cost of proving its evidence in production for \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\'.',
          2 => 'For Insecure deserialization, trade off gadget risk against implementation complexity and the cost of proving its evidence in production for \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\'.',
          3 => 'For Insecure deserialization, trade off migration trust against implementation complexity and the cost of proving its evidence in production for \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\'.',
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
        'term' => 'avoid unserialize',
        'definition' => 'For Insecure deserialization, explain avoid unserialize with concrete evidence such as unserialize and connect that evidence to the decision \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\'. Evidence vocabulary: unserialize.',
      ),
      1 => 
      array (
        'term' => 'JSON schema',
        'definition' => 'For Insecure deserialization, explain JSON schema with concrete evidence such as json, schema and connect that evidence to the decision \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\'. Evidence vocabulary: json, schema.',
      ),
      2 => 
      array (
        'term' => 'gadget risk',
        'definition' => 'For Insecure deserialization, explain gadget risk with concrete evidence such as gadget, magic and connect that evidence to the decision \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\'. Evidence vocabulary: gadget, magic.',
      ),
      3 => 
      array (
        'term' => 'migration trust',
        'definition' => 'For Insecure deserialization, explain migration trust with concrete evidence such as migrat, authentic and connect that evidence to the decision \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\'. Evidence vocabulary: migrat, authentic.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Insecure deserialization provide when answering \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\'?',
        'answer' => 'Do not unserialize untrusted input. Use JSON with strict shape/type validation for plain data and avoid treating it as executable behavior. If legacy data must be supported, migrate to a safe format with authenticated provenance and narrowly reviewed handling; allowed_classes is not a general guarantee of safety.',
      ),
      1 => 
      array (
        'question' => 'Which Insecure deserialization decisions and evidence must be traced for \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\'?',
        'answer' => 'avoid unserialize: For Insecure deserialization, explain avoid unserialize with concrete evidence such as unserialize and connect that evidence to the decision \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\'. JSON schema: For Insecure deserialization, explain JSON schema with concrete evidence such as json, schema and connect that evidence to the decision \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\'. gadget risk: For Insecure deserialization, explain gadget risk with concrete evidence such as gadget, magic and connect that evidence to the decision \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\'. migration trust: For Insecure deserialization, explain migration trust with concrete evidence such as migrat, authentic and connect that evidence to the decision \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Insecure deserialization to resolve \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\'?',
        'answer' => 'The team is implementing Insecure deserialization and must resolve this concrete requirement: Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange? Acceptance evidence covers avoid unserialize, JSON schema, gadget risk, migration trust, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Insecure deserialization while answering \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\', and which evidence confirms recovery?',
        'answer' => 'The Insecure deserialization implementation answers \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\' without proving avoid unserialize. The result can appear correct while migration trust remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Insecure deserialization and must resolve this concrete requirement: Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange? Acceptance evidence covers avoid unserialize, JSON schema, gadget risk, migration trust, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Do not unserialize untrusted input. Use JSON with strict shape/type validation for plain data and avoid treating it as executable behavior.',
        'constraints' => 'The Insecure deserialization implementation answers \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\' without proving avoid unserialize. The result can appear correct while migration trust remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Insecure deserialization implementation answers \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\' without proving avoid unserialize. The result can appear correct while migration trust remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Insecure deserialization guarantee no longer holds for the scenario.',
        'prevention' => 'Verify avoid unserialize with a focused assertion, state query, log, metric, or reproducible operational check for Insecure deserialization.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify migration trust with a focused assertion, state query, log, metric, or reproducible operational check for Insecure deserialization.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Insecure deserialization when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Insecure deserialization when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify avoid unserialize with a focused assertion, state query, log, metric, or reproducible operational check for Insecure deserialization.',
      1 => 'Verify JSON schema with a focused assertion, state query, log, metric, or reproducible operational check for Insecure deserialization.',
      2 => 'Verify gadget risk with a focused assertion, state query, log, metric, or reproducible operational check for Insecure deserialization.',
      3 => 'Verify migration trust with a focused assertion, state query, log, metric, or reproducible operational check for Insecure deserialization.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'avoid unserialize',
      'description' => 'For Insecure deserialization, explain avoid unserialize with concrete evidence such as unserialize and connect that evidence to the decision \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\'.',
      'terms' => 
      array (
        0 => 'unserialize',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'unserialize',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'JSON schema',
      'description' => 'For Insecure deserialization, explain JSON schema with concrete evidence such as json, schema and connect that evidence to the decision \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\'.',
      'terms' => 
      array (
        0 => 'json',
        1 => 'schema',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'json',
        ),
        1 => 
        array (
          0 => 'schema',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'gadget risk',
      'description' => 'For Insecure deserialization, explain gadget risk with concrete evidence such as gadget, magic and connect that evidence to the decision \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\'.',
      'terms' => 
      array (
        0 => 'gadget',
        1 => 'magic',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'gadget',
        ),
        1 => 
        array (
          0 => 'magic',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'migration trust',
      'description' => 'For Insecure deserialization, explain migration trust with concrete evidence such as migrat, authentic and connect that evidence to the decision \'Why is unserialize on untrusted input dangerous? What would you use for a simple data exchange?\'.',
      'terms' => 
      array (
        0 => 'migrat',
        1 => 'authentic',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'migrat',
        ),
        1 => 
        array (
          0 => 'authentic',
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
