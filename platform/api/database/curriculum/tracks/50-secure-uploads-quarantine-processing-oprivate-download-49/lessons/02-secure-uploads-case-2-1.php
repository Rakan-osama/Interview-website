<?php

return array (
  'legacyKey' => '49-1',
  'slug' => 'secure-uploads-case-2-1',
  'title' => 'Secure Uploads · Case 2',
  'position' => 1,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Secure Uploads · Case 2, apply it to the decision \'Why is checking the filename extension insufficient?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'The client controls name and MIME. Inspect content under an allowlist policy.

The core idea
Limit parser and decompression resources.

Treat Secure Uploads · Case 2 as a contract at the boundary raised by this question: Why is checking the filename extension insufficient? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Secure Uploads · Case 2 from the scenario input through the decision point to the result for \'Why is checking the filename extension insufficient?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Secure Uploads · Case 2 and must resolve this concrete requirement: Why is checking the filename extension insufficient? Acceptance evidence covers The client controls name and MIME, Inspect content under an allowlist policy, Limit parser and decompression resources, Serve content in a safe execution context, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Secure Uploads · Case 2 decision answers \'Why is checking the filename extension insufficient?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Secure Uploads · Case 2 implementation answers \'Why is checking the filename extension insufficient?\' without proving The client controls name and MIME. The result can appear correct while Serve content in a safe execution context remains unverified, leaving the exact failure named by the question undetected.

Correct the Secure Uploads · Case 2 design for \'Why is checking the filename extension insufficient?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Secure Uploads · Case 2 for \'Why is checking the filename extension insufficient?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'The client controls name and MIME. Inspect content under an allowlist policy.',
    'practical_example' => 'The team is implementing Secure Uploads · Case 2 and must resolve this concrete requirement: Why is checking the filename extension insufficient? Acceptance evidence covers The client controls name and MIME, Inspect content under an allowlist policy, Limit parser and decompression resources, Serve content in a safe execution context, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'Why is checking the filename extension insufficient? Answer requirements: address The client controls name and MIME; Inspect content under an allowlist policy; Limit parser and decompression resources; Serve content in a safe execution context. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'The client controls name and MIME. Inspect content under an allowlist policy. Limit parser and decompression resources. The client controls name and MIME. Inspect content under an allowlist policy. The main failure to prevent is: The Secure Uploads · Case 2 implementation answers \'Why is checking the filename extension insufficient?\' without proving The client controls name and MIME. The result can appear correct while Serve content in a safe execution context remains unverified, leaving the exact failure named by the question undetected. Verify The client controls name and MIME with a focused assertion, state query, log, metric, or reproducible operational check for Secure Uploads · Case 2.',
    'code' => NULL,
    'reference_solution' => 'The client controls name and MIME. Inspect content under an allowlist policy. Limit parser and decompression resources. The client controls name and MIME. Inspect content under an allowlist policy. The main failure to prevent is: The Secure Uploads · Case 2 implementation answers \'Why is checking the filename extension insufficient?\' without proving The client controls name and MIME. The result can appear correct while Serve content in a safe execution context remains unverified, leaving the exact failure named by the question undetected. Verify The client controls name and MIME with a focused assertion, state query, log, metric, or reproducible operational check for Secure Uploads · Case 2.',
    'common_mistake' => 'The Secure Uploads · Case 2 implementation answers \'Why is checking the filename extension insufficient?\' without proving The client controls name and MIME. The result can appear correct while Serve content in a safe execution context remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Secure Uploads · Case 2 implementation answers \'Why is checking the filename extension insufficient?\' without proving The client controls name and MIME. The result can appear correct while Serve content in a safe execution context remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'secure',
      1 => 'uploads',
      2 => 'case',
      3 => 'client',
      4 => 'mime',
      5 => 'content',
      6 => 'allowlist',
      7 => 'resource',
      8 => 'limit',
      9 => 'serve',
      10 => 'execution',
    ),
    'brief' => 'The client controls name and MIME. Inspect content under an allowlist policy.',
    'definition' => 'The client controls name and MIME. Inspect content under an allowlist policy. Limit parser and decompression resources.',
    'overview' => 
    array (
      'summary' => 'The client controls name and MIME. Inspect content under an allowlist policy.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'Why is checking the filename extension insufficient?\' can violate the Secure Uploads · Case 2 guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Secure Uploads · Case 2, apply it to the decision \'Why is checking the filename extension insufficient?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Secure Uploads · Case 2 guarantees for \'Why is checking the filename extension insufficient?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'The client controls name and MIME',
        'explanation' => 'For Secure Uploads · Case 2, explain The client controls name and MIME with concrete evidence such as client, mime and connect that evidence to the decision \'Why is checking the filename extension insufficient?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'Inspect content under an allowlist policy',
        'explanation' => 'For Secure Uploads · Case 2, explain Inspect content under an allowlist policy with concrete evidence such as content, allowlist and connect that evidence to the decision \'Why is checking the filename extension insufficient?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'Limit parser and decompression resources',
        'explanation' => 'For Secure Uploads · Case 2, explain Limit parser and decompression resources with concrete evidence such as resource, limit and connect that evidence to the decision \'Why is checking the filename extension insufficient?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'Serve content in a safe execution context',
        'explanation' => 'For Secure Uploads · Case 2, explain Serve content in a safe execution context with concrete evidence such as serve, execution and connect that evidence to the decision \'Why is checking the filename extension insufficient?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'Why is checking the filename extension insufficient?\', locate the first state or assumption that can violate the Secure Uploads · Case 2 guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Limit parser and decompression resources.',
          1 => 'Treat Secure Uploads · Case 2 as a contract at the boundary raised by this question: Why is checking the filename extension insufficient? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Secure Uploads · Case 2 from the scenario input through the decision point to the result for \'Why is checking the filename extension insufficient?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'The client controls name and MIME: For Secure Uploads · Case 2, explain The client controls name and MIME with concrete evidence such as client, mime and connect that evidence to the decision \'Why is checking the filename extension insufficient?\'.',
          1 => 'Inspect content under an allowlist policy: For Secure Uploads · Case 2, explain Inspect content under an allowlist policy with concrete evidence such as content, allowlist and connect that evidence to the decision \'Why is checking the filename extension insufficient?\'.',
          2 => 'Limit parser and decompression resources: For Secure Uploads · Case 2, explain Limit parser and decompression resources with concrete evidence such as resource, limit and connect that evidence to the decision \'Why is checking the filename extension insufficient?\'.',
          3 => 'Serve content in a safe execution context: For Secure Uploads · Case 2, explain Serve content in a safe execution context with concrete evidence such as serve, execution and connect that evidence to the decision \'Why is checking the filename extension insufficient?\'.',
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
          0 => 'The team is implementing Secure Uploads · Case 2 and must resolve this concrete requirement: Why is checking the filename extension insufficient? Acceptance evidence covers The client controls name and MIME, Inspect content under an allowlist policy, Limit parser and decompression resources, Serve content in a safe execution context, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Secure Uploads · Case 2 decision answers \'Why is checking the filename extension insufficient?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'Why is checking the filename extension insufficient?\'.',
          1 => 'Decision: apply the Secure Uploads · Case 2 rule at the component that owns the invariant.',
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
          0 => 'The Secure Uploads · Case 2 implementation answers \'Why is checking the filename extension insufficient?\' without proving The client controls name and MIME. The result can appear correct while Serve content in a safe execution context remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Secure Uploads · Case 2 design for \'Why is checking the filename extension insufficient?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Secure Uploads · Case 2 for \'Why is checking the filename extension insufficient?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify The client controls name and MIME with a focused assertion, state query, log, metric, or reproducible operational check for Secure Uploads · Case 2.',
          1 => 'Verify Inspect content under an allowlist policy with a focused assertion, state query, log, metric, or reproducible operational check for Secure Uploads · Case 2.',
          2 => 'Verify Limit parser and decompression resources with a focused assertion, state query, log, metric, or reproducible operational check for Secure Uploads · Case 2.',
          3 => 'Verify Serve content in a safe execution context with a focused assertion, state query, log, metric, or reproducible operational check for Secure Uploads · Case 2.',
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
        'title' => 'The client controls name and MIME',
        'description' => 'For Secure Uploads · Case 2, explain The client controls name and MIME with concrete evidence such as client, mime and connect that evidence to the decision \'Why is checking the filename extension insufficient?\'.',
      ),
      1 => 
      array (
        'title' => 'Inspect content under an allowlist policy',
        'description' => 'For Secure Uploads · Case 2, explain Inspect content under an allowlist policy with concrete evidence such as content, allowlist and connect that evidence to the decision \'Why is checking the filename extension insufficient?\'.',
      ),
      2 => 
      array (
        'title' => 'Limit parser and decompression resources',
        'description' => 'For Secure Uploads · Case 2, explain Limit parser and decompression resources with concrete evidence such as resource, limit and connect that evidence to the decision \'Why is checking the filename extension insufficient?\'.',
      ),
      3 => 
      array (
        'title' => 'Serve content in a safe execution context',
        'description' => 'For Secure Uploads · Case 2, explain Serve content in a safe execution context with concrete evidence such as serve, execution and connect that evidence to the decision \'Why is checking the filename extension insufficient?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Secure Uploads · Case 2 decision',
      'scenario' => 'The team is implementing Secure Uploads · Case 2 and must resolve this concrete requirement: Why is checking the filename extension insufficient? Acceptance evidence covers The client controls name and MIME, Inspect content under an allowlist policy, Limit parser and decompression resources, Serve content in a safe execution context, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'Why is checking the filename extension insufficient?',
      'decision' => 'The client controls name and MIME. Inspect content under an allowlist policy.',
      'outcome' => 'An observable result that satisfies the Secure Uploads · Case 2 guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Secure Uploads · Case 2 design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Secure Uploads · Case 2 worked artifact',
        'purpose' => 'Inspect how the Secure Uploads · Case 2 decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Secure Uploads · Case 2 decision must protect.',
        ),
        'content' => 'Decision: Secure Uploads · Case 2
Question: Why is checking the filename extension insufficient?
Required guarantee: The client controls name and MIME. Inspect content under an allowlist policy.
Failure to prevent: The Secure Uploads · Case 2 implementation answers \'Why is checking the filename extension insufficient?\' without proving The client controls name and MIME. The result can appear correct while Serve content in a safe execution context remains unverified, leaving the exact failure named by the question undetected.
Evidence: The client controls name and MIME; Inspect content under an allowlist policy; Limit parser and decompression resources; Serve content in a safe execution context',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Secure Uploads · Case 2.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Secure Uploads · Case 2 guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Secure Uploads · Case 2 implementation answers \'Why is checking the filename extension insufficient?\' without proving The client controls name and MIME. The result can appear correct while Serve content in a safe execution context remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Secure Uploads · Case 2 result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Secure Uploads · Case 2 and must resolve this concrete requirement: Why is checking the filename extension insufficient? Acceptance evidence covers The client controls name and MIME, Inspect content under an allowlist policy, Limit parser and decompression resources, Serve content in a safe execution context, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Secure Uploads · Case 2 implementation answers \'Why is checking the filename extension insufficient?\' without proving The client controls name and MIME. The result can appear correct while Serve content in a safe execution context remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify The client controls name and MIME with a focused assertion, state query, log, metric, or reproducible operational check for Secure Uploads · Case 2.',
        1 => 'Verify Inspect content under an allowlist policy with a focused assertion, state query, log, metric, or reproducible operational check for Secure Uploads · Case 2.',
        2 => 'Verify Limit parser and decompression resources with a focused assertion, state query, log, metric, or reproducible operational check for Secure Uploads · Case 2.',
        3 => 'Verify Serve content in a safe execution context with a focused assertion, state query, log, metric, or reproducible operational check for Secure Uploads · Case 2.',
      ),
      'verification' => 
      array (
        0 => 'Verify The client controls name and MIME with a focused assertion, state query, log, metric, or reproducible operational check for Secure Uploads · Case 2.',
        1 => 'Verify Inspect content under an allowlist policy with a focused assertion, state query, log, metric, or reproducible operational check for Secure Uploads · Case 2.',
        2 => 'Verify Limit parser and decompression resources with a focused assertion, state query, log, metric, or reproducible operational check for Secure Uploads · Case 2.',
        3 => 'Verify Serve content in a safe execution context with a focused assertion, state query, log, metric, or reproducible operational check for Secure Uploads · Case 2.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Secure Uploads · Case 2 provide when answering \'Why is checking the filename extension insufficient?\'?',
        'answer' => 'The client controls name and MIME. Inspect content under an allowlist policy. Limit parser and decompression resources.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Secure Uploads · Case 2 decisions and evidence must be traced for \'Why is checking the filename extension insufficient?\'?',
        'answer' => 'The client controls name and MIME: For Secure Uploads · Case 2, explain The client controls name and MIME with concrete evidence such as client, mime and connect that evidence to the decision \'Why is checking the filename extension insufficient?\'. Inspect content under an allowlist policy: For Secure Uploads · Case 2, explain Inspect content under an allowlist policy with concrete evidence such as content, allowlist and connect that evidence to the decision \'Why is checking the filename extension insufficient?\'. Limit parser and decompression resources: For Secure Uploads · Case 2, explain Limit parser and decompression resources with concrete evidence such as resource, limit and connect that evidence to the decision \'Why is checking the filename extension insufficient?\'. Serve content in a safe execution context: For Secure Uploads · Case 2, explain Serve content in a safe execution context with concrete evidence such as serve, execution and connect that evidence to the decision \'Why is checking the filename extension insufficient?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Secure Uploads · Case 2 to resolve \'Why is checking the filename extension insufficient?\'?',
        'answer' => 'The team is implementing Secure Uploads · Case 2 and must resolve this concrete requirement: Why is checking the filename extension insufficient? Acceptance evidence covers The client controls name and MIME, Inspect content under an allowlist policy, Limit parser and decompression resources, Serve content in a safe execution context, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Secure Uploads · Case 2 while answering \'Why is checking the filename extension insufficient?\', and which evidence confirms recovery?',
        'answer' => 'The Secure Uploads · Case 2 implementation answers \'Why is checking the filename extension insufficient?\' without proving The client controls name and MIME. The result can appear correct while Serve content in a safe execution context remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Secure Uploads · Case 2',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Secure Uploads · Case 2 guarantee with the simplest alternative that could answer \'Why is checking the filename extension insufficient?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Secure Uploads · Case 2, trade off The client controls name and MIME against implementation complexity and the cost of proving its evidence in production for \'Why is checking the filename extension insufficient?\'.',
          1 => 'For Secure Uploads · Case 2, trade off Inspect content under an allowlist policy against implementation complexity and the cost of proving its evidence in production for \'Why is checking the filename extension insufficient?\'.',
          2 => 'For Secure Uploads · Case 2, trade off Limit parser and decompression resources against implementation complexity and the cost of proving its evidence in production for \'Why is checking the filename extension insufficient?\'.',
          3 => 'For Secure Uploads · Case 2, trade off Serve content in a safe execution context against implementation complexity and the cost of proving its evidence in production for \'Why is checking the filename extension insufficient?\'.',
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
        'term' => 'The client controls name and MIME',
        'definition' => 'For Secure Uploads · Case 2, explain The client controls name and MIME with concrete evidence such as client, mime and connect that evidence to the decision \'Why is checking the filename extension insufficient?\'. Evidence vocabulary: client, mime.',
      ),
      1 => 
      array (
        'term' => 'Inspect content under an allowlist policy',
        'definition' => 'For Secure Uploads · Case 2, explain Inspect content under an allowlist policy with concrete evidence such as content, allowlist and connect that evidence to the decision \'Why is checking the filename extension insufficient?\'. Evidence vocabulary: content, allowlist.',
      ),
      2 => 
      array (
        'term' => 'Limit parser and decompression resources',
        'definition' => 'For Secure Uploads · Case 2, explain Limit parser and decompression resources with concrete evidence such as resource, limit and connect that evidence to the decision \'Why is checking the filename extension insufficient?\'. Evidence vocabulary: resource, limit.',
      ),
      3 => 
      array (
        'term' => 'Serve content in a safe execution context',
        'definition' => 'For Secure Uploads · Case 2, explain Serve content in a safe execution context with concrete evidence such as serve, execution and connect that evidence to the decision \'Why is checking the filename extension insufficient?\'. Evidence vocabulary: serve, execution.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Secure Uploads · Case 2 provide when answering \'Why is checking the filename extension insufficient?\'?',
        'answer' => 'The client controls name and MIME. Inspect content under an allowlist policy. Limit parser and decompression resources.',
      ),
      1 => 
      array (
        'question' => 'Which Secure Uploads · Case 2 decisions and evidence must be traced for \'Why is checking the filename extension insufficient?\'?',
        'answer' => 'The client controls name and MIME: For Secure Uploads · Case 2, explain The client controls name and MIME with concrete evidence such as client, mime and connect that evidence to the decision \'Why is checking the filename extension insufficient?\'. Inspect content under an allowlist policy: For Secure Uploads · Case 2, explain Inspect content under an allowlist policy with concrete evidence such as content, allowlist and connect that evidence to the decision \'Why is checking the filename extension insufficient?\'. Limit parser and decompression resources: For Secure Uploads · Case 2, explain Limit parser and decompression resources with concrete evidence such as resource, limit and connect that evidence to the decision \'Why is checking the filename extension insufficient?\'. Serve content in a safe execution context: For Secure Uploads · Case 2, explain Serve content in a safe execution context with concrete evidence such as serve, execution and connect that evidence to the decision \'Why is checking the filename extension insufficient?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Secure Uploads · Case 2 to resolve \'Why is checking the filename extension insufficient?\'?',
        'answer' => 'The team is implementing Secure Uploads · Case 2 and must resolve this concrete requirement: Why is checking the filename extension insufficient? Acceptance evidence covers The client controls name and MIME, Inspect content under an allowlist policy, Limit parser and decompression resources, Serve content in a safe execution context, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Secure Uploads · Case 2 while answering \'Why is checking the filename extension insufficient?\', and which evidence confirms recovery?',
        'answer' => 'The Secure Uploads · Case 2 implementation answers \'Why is checking the filename extension insufficient?\' without proving The client controls name and MIME. The result can appear correct while Serve content in a safe execution context remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Secure Uploads · Case 2 and must resolve this concrete requirement: Why is checking the filename extension insufficient? Acceptance evidence covers The client controls name and MIME, Inspect content under an allowlist policy, Limit parser and decompression resources, Serve content in a safe execution context, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'The client controls name and MIME. Inspect content under an allowlist policy.',
        'constraints' => 'The Secure Uploads · Case 2 implementation answers \'Why is checking the filename extension insufficient?\' without proving The client controls name and MIME. The result can appear correct while Serve content in a safe execution context remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Secure Uploads · Case 2 implementation answers \'Why is checking the filename extension insufficient?\' without proving The client controls name and MIME. The result can appear correct while Serve content in a safe execution context remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Secure Uploads · Case 2 guarantee no longer holds for the scenario.',
        'prevention' => 'Verify The client controls name and MIME with a focused assertion, state query, log, metric, or reproducible operational check for Secure Uploads · Case 2.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify Serve content in a safe execution context with a focused assertion, state query, log, metric, or reproducible operational check for Secure Uploads · Case 2.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Secure Uploads · Case 2 when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Secure Uploads · Case 2 when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify The client controls name and MIME with a focused assertion, state query, log, metric, or reproducible operational check for Secure Uploads · Case 2.',
      1 => 'Verify Inspect content under an allowlist policy with a focused assertion, state query, log, metric, or reproducible operational check for Secure Uploads · Case 2.',
      2 => 'Verify Limit parser and decompression resources with a focused assertion, state query, log, metric, or reproducible operational check for Secure Uploads · Case 2.',
      3 => 'Verify Serve content in a safe execution context with a focused assertion, state query, log, metric, or reproducible operational check for Secure Uploads · Case 2.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'The client controls name and MIME',
      'description' => 'For Secure Uploads · Case 2, explain The client controls name and MIME with concrete evidence such as client, mime and connect that evidence to the decision \'Why is checking the filename extension insufficient?\'.',
      'terms' => 
      array (
        0 => 'client',
        1 => 'mime',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'client',
        ),
        1 => 
        array (
          0 => 'mime',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'Inspect content under an allowlist policy',
      'description' => 'For Secure Uploads · Case 2, explain Inspect content under an allowlist policy with concrete evidence such as content, allowlist and connect that evidence to the decision \'Why is checking the filename extension insufficient?\'.',
      'terms' => 
      array (
        0 => 'content',
        1 => 'allowlist',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'content',
        ),
        1 => 
        array (
          0 => 'allowlist',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'Limit parser and decompression resources',
      'description' => 'For Secure Uploads · Case 2, explain Limit parser and decompression resources with concrete evidence such as resource, limit and connect that evidence to the decision \'Why is checking the filename extension insufficient?\'.',
      'terms' => 
      array (
        0 => 'resource',
        1 => 'limit',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'resource',
        ),
        1 => 
        array (
          0 => 'limit',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'Serve content in a safe execution context',
      'description' => 'For Secure Uploads · Case 2, explain Serve content in a safe execution context with concrete evidence such as serve, execution and connect that evidence to the decision \'Why is checking the filename extension insufficient?\'.',
      'terms' => 
      array (
        0 => 'serve',
        1 => 'execution',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'serve',
        ),
        1 => 
        array (
          0 => 'execution',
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
