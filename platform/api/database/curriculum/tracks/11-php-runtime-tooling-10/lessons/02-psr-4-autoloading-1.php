<?php

return array (
  'legacyKey' => '10-1',
  'slug' => 'psr-4-autoloading-1',
  'title' => 'PSR-4 autoloading',
  'position' => 1,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind PSR-4 autoloading, apply it to the decision \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Check namespace, Composer PSR-4 mapping, file path and exact filename case. Regenerate the autoloader after correcting source and verify the class is deployed.

The core idea
Test on a case-sensitive CI environment and inspect platform requirements; do not patch vendor or add ad-hoc require statements everywhere.

Treat PSR-4 autoloading as a contract at the boundary raised by this question: A class works on Windows but fails on Linux after deployment. How do you investigate autoloading? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace PSR-4 autoloading from the scenario input through the decision point to the result for \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing PSR-4 autoloading and must resolve this concrete requirement: A class works on Windows but fails on Linux after deployment. How do you investigate autoloading? Acceptance evidence covers namespace mapping, case sensitivity, dump autoload, CI parity, so the review can distinguish the intended result from a superficially successful implementation.

A defensible PSR-4 autoloading decision answers \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The PSR-4 autoloading implementation answers \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\' without proving namespace mapping. The result can appear correct while CI parity remains unverified, leaving the exact failure named by the question undetected.

Correct the PSR-4 autoloading design for \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of PSR-4 autoloading for \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Check namespace, Composer PSR-4 mapping, file path and exact filename case. Regenerate the autoloader after correcting source and verify the class is deployed.',
    'practical_example' => 'The team is implementing PSR-4 autoloading and must resolve this concrete requirement: A class works on Windows but fails on Linux after deployment. How do you investigate autoloading? Acceptance evidence covers namespace mapping, case sensitivity, dump autoload, CI parity, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading? Answer requirements: address namespace mapping; case sensitivity; dump autoload; CI parity. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Check namespace, Composer PSR-4 mapping, file path and exact filename case. Regenerate the autoloader after correcting source and verify the class is deployed. Test on a case-sensitive CI environment and inspect platform requirements; do not patch vendor or add ad-hoc require statements everywhere. Check namespace, Composer PSR-4 mapping, file path and exact filename case. Regenerate the autoloader after correcting source and verify the class is deployed. The main failure to prevent is: The PSR-4 autoloading implementation answers \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\' without proving namespace mapping. The result can appear correct while CI parity remains unverified, leaving the exact failure named by the question undetected. Verify namespace mapping with a focused assertion, state query, log, metric, or reproducible operational check for PSR-4 autoloading.',
    'code' => NULL,
    'reference_solution' => 'Check namespace, Composer PSR-4 mapping, file path and exact filename case. Regenerate the autoloader after correcting source and verify the class is deployed. Test on a case-sensitive CI environment and inspect platform requirements; do not patch vendor or add ad-hoc require statements everywhere. Check namespace, Composer PSR-4 mapping, file path and exact filename case. Regenerate the autoloader after correcting source and verify the class is deployed. The main failure to prevent is: The PSR-4 autoloading implementation answers \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\' without proving namespace mapping. The result can appear correct while CI parity remains unverified, leaving the exact failure named by the question undetected. Verify namespace mapping with a focused assertion, state query, log, metric, or reproducible operational check for PSR-4 autoloading.',
    'common_mistake' => 'The PSR-4 autoloading implementation answers \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\' without proving namespace mapping. The result can appear correct while CI parity remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The PSR-4 autoloading implementation answers \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\' without proving namespace mapping. The result can appear correct while CI parity remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'psr',
      1 => 'autoloading',
      2 => 'namespace',
      3 => 'psr-4',
      4 => 'case',
      5 => 'autoload',
      6 => 'linux',
    ),
    'brief' => 'Check namespace, Composer PSR-4 mapping, file path and exact filename case. Regenerate the autoloader after correcting source and verify the class is deployed.',
    'definition' => 'Check namespace, Composer PSR-4 mapping, file path and exact filename case. Regenerate the autoloader after correcting source and verify the class is deployed. Test on a case-sensitive CI environment and inspect platform requirements; do not patch vendor or add ad-hoc require statements everywhere.',
    'overview' => 
    array (
      'summary' => 'Check namespace, Composer PSR-4 mapping, file path and exact filename case. Regenerate the autoloader after correcting source and verify the class is deployed.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\' can violate the PSR-4 autoloading guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind PSR-4 autoloading, apply it to the decision \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what PSR-4 autoloading guarantees for \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'namespace mapping',
        'explanation' => 'For PSR-4 autoloading, explain namespace mapping with concrete evidence such as namespace, psr-4 and connect that evidence to the decision \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'case sensitivity',
        'explanation' => 'For PSR-4 autoloading, explain case sensitivity with concrete evidence such as case and connect that evidence to the decision \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'dump autoload',
        'explanation' => 'For PSR-4 autoloading, explain dump autoload with concrete evidence such as autoload and connect that evidence to the decision \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'CI parity',
        'explanation' => 'For PSR-4 autoloading, explain CI parity with concrete evidence such as ci, linux and connect that evidence to the decision \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\', locate the first state or assumption that can violate the PSR-4 autoloading guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Test on a case-sensitive CI environment and inspect platform requirements; do not patch vendor or add ad-hoc require statements everywhere.',
          1 => 'Treat PSR-4 autoloading as a contract at the boundary raised by this question: A class works on Windows but fails on Linux after deployment. How do you investigate autoloading? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace PSR-4 autoloading from the scenario input through the decision point to the result for \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'namespace mapping: For PSR-4 autoloading, explain namespace mapping with concrete evidence such as namespace, psr-4 and connect that evidence to the decision \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\'.',
          1 => 'case sensitivity: For PSR-4 autoloading, explain case sensitivity with concrete evidence such as case and connect that evidence to the decision \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\'.',
          2 => 'dump autoload: For PSR-4 autoloading, explain dump autoload with concrete evidence such as autoload and connect that evidence to the decision \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\'.',
          3 => 'CI parity: For PSR-4 autoloading, explain CI parity with concrete evidence such as ci, linux and connect that evidence to the decision \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\'.',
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
          0 => 'The team is implementing PSR-4 autoloading and must resolve this concrete requirement: A class works on Windows but fails on Linux after deployment. How do you investigate autoloading? Acceptance evidence covers namespace mapping, case sensitivity, dump autoload, CI parity, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible PSR-4 autoloading decision answers \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\'.',
          1 => 'Decision: apply the PSR-4 autoloading rule at the component that owns the invariant.',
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
          0 => 'The PSR-4 autoloading implementation answers \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\' without proving namespace mapping. The result can appear correct while CI parity remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the PSR-4 autoloading design for \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of PSR-4 autoloading for \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify namespace mapping with a focused assertion, state query, log, metric, or reproducible operational check for PSR-4 autoloading.',
          1 => 'Verify case sensitivity with a focused assertion, state query, log, metric, or reproducible operational check for PSR-4 autoloading.',
          2 => 'Verify dump autoload with a focused assertion, state query, log, metric, or reproducible operational check for PSR-4 autoloading.',
          3 => 'Verify CI parity with a focused assertion, state query, log, metric, or reproducible operational check for PSR-4 autoloading.',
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
        'title' => 'namespace mapping',
        'description' => 'For PSR-4 autoloading, explain namespace mapping with concrete evidence such as namespace, psr-4 and connect that evidence to the decision \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\'.',
      ),
      1 => 
      array (
        'title' => 'case sensitivity',
        'description' => 'For PSR-4 autoloading, explain case sensitivity with concrete evidence such as case and connect that evidence to the decision \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\'.',
      ),
      2 => 
      array (
        'title' => 'dump autoload',
        'description' => 'For PSR-4 autoloading, explain dump autoload with concrete evidence such as autoload and connect that evidence to the decision \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\'.',
      ),
      3 => 
      array (
        'title' => 'CI parity',
        'description' => 'For PSR-4 autoloading, explain CI parity with concrete evidence such as ci, linux and connect that evidence to the decision \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete PSR-4 autoloading decision',
      'scenario' => 'The team is implementing PSR-4 autoloading and must resolve this concrete requirement: A class works on Windows but fails on Linux after deployment. How do you investigate autoloading? Acceptance evidence covers namespace mapping, case sensitivity, dump autoload, CI parity, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?',
      'decision' => 'Check namespace, Composer PSR-4 mapping, file path and exact filename case. Regenerate the autoloader after correcting source and verify the class is deployed.',
      'outcome' => 'An observable result that satisfies the PSR-4 autoloading guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the PSR-4 autoloading design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'PSR-4 autoloading worked artifact',
        'purpose' => 'Inspect how the PSR-4 autoloading decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the PSR-4 autoloading decision must protect.',
        ),
        'content' => 'Decision: PSR-4 autoloading
Question: A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?
Required guarantee: Check namespace, Composer PSR-4 mapping, file path and exact filename case. Regenerate the autoloader after correcting source and verify the class is deployed.
Failure to prevent: The PSR-4 autoloading implementation answers \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\' without proving namespace mapping. The result can appear correct while CI parity remains unverified, leaving the exact failure named by the question undetected.
Evidence: namespace mapping; case sensitivity; dump autoload; CI parity',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for PSR-4 autoloading.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the PSR-4 autoloading guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The PSR-4 autoloading implementation answers \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\' without proving namespace mapping. The result can appear correct while CI parity remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The PSR-4 autoloading result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing PSR-4 autoloading and must resolve this concrete requirement: A class works on Windows but fails on Linux after deployment. How do you investigate autoloading? Acceptance evidence covers namespace mapping, case sensitivity, dump autoload, CI parity, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The PSR-4 autoloading implementation answers \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\' without proving namespace mapping. The result can appear correct while CI parity remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify namespace mapping with a focused assertion, state query, log, metric, or reproducible operational check for PSR-4 autoloading.',
        1 => 'Verify case sensitivity with a focused assertion, state query, log, metric, or reproducible operational check for PSR-4 autoloading.',
        2 => 'Verify dump autoload with a focused assertion, state query, log, metric, or reproducible operational check for PSR-4 autoloading.',
        3 => 'Verify CI parity with a focused assertion, state query, log, metric, or reproducible operational check for PSR-4 autoloading.',
      ),
      'verification' => 
      array (
        0 => 'Verify namespace mapping with a focused assertion, state query, log, metric, or reproducible operational check for PSR-4 autoloading.',
        1 => 'Verify case sensitivity with a focused assertion, state query, log, metric, or reproducible operational check for PSR-4 autoloading.',
        2 => 'Verify dump autoload with a focused assertion, state query, log, metric, or reproducible operational check for PSR-4 autoloading.',
        3 => 'Verify CI parity with a focused assertion, state query, log, metric, or reproducible operational check for PSR-4 autoloading.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does PSR-4 autoloading provide when answering \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\'?',
        'answer' => 'Check namespace, Composer PSR-4 mapping, file path and exact filename case. Regenerate the autoloader after correcting source and verify the class is deployed. Test on a case-sensitive CI environment and inspect platform requirements; do not patch vendor or add ad-hoc require statements everywhere.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which PSR-4 autoloading decisions and evidence must be traced for \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\'?',
        'answer' => 'namespace mapping: For PSR-4 autoloading, explain namespace mapping with concrete evidence such as namespace, psr-4 and connect that evidence to the decision \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\'. case sensitivity: For PSR-4 autoloading, explain case sensitivity with concrete evidence such as case and connect that evidence to the decision \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\'. dump autoload: For PSR-4 autoloading, explain dump autoload with concrete evidence such as autoload and connect that evidence to the decision \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\'. CI parity: For PSR-4 autoloading, explain CI parity with concrete evidence such as ci, linux and connect that evidence to the decision \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use PSR-4 autoloading to resolve \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\'?',
        'answer' => 'The team is implementing PSR-4 autoloading and must resolve this concrete requirement: A class works on Windows but fails on Linux after deployment. How do you investigate autoloading? Acceptance evidence covers namespace mapping, case sensitivity, dump autoload, CI parity, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in PSR-4 autoloading while answering \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\', and which evidence confirms recovery?',
        'answer' => 'The PSR-4 autoloading implementation answers \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\' without proving namespace mapping. The result can appear correct while CI parity remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for PSR-4 autoloading',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the PSR-4 autoloading guarantee with the simplest alternative that could answer \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For PSR-4 autoloading, trade off namespace mapping against implementation complexity and the cost of proving its evidence in production for \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\'.',
          1 => 'For PSR-4 autoloading, trade off case sensitivity against implementation complexity and the cost of proving its evidence in production for \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\'.',
          2 => 'For PSR-4 autoloading, trade off dump autoload against implementation complexity and the cost of proving its evidence in production for \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\'.',
          3 => 'For PSR-4 autoloading, trade off CI parity against implementation complexity and the cost of proving its evidence in production for \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\'.',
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
        'term' => 'namespace mapping',
        'definition' => 'For PSR-4 autoloading, explain namespace mapping with concrete evidence such as namespace, psr-4 and connect that evidence to the decision \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\'. Evidence vocabulary: namespace, psr-4.',
      ),
      1 => 
      array (
        'term' => 'case sensitivity',
        'definition' => 'For PSR-4 autoloading, explain case sensitivity with concrete evidence such as case and connect that evidence to the decision \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\'. Evidence vocabulary: case.',
      ),
      2 => 
      array (
        'term' => 'dump autoload',
        'definition' => 'For PSR-4 autoloading, explain dump autoload with concrete evidence such as autoload and connect that evidence to the decision \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\'. Evidence vocabulary: autoload.',
      ),
      3 => 
      array (
        'term' => 'CI parity',
        'definition' => 'For PSR-4 autoloading, explain CI parity with concrete evidence such as ci, linux and connect that evidence to the decision \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\'. Evidence vocabulary: ci, linux.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does PSR-4 autoloading provide when answering \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\'?',
        'answer' => 'Check namespace, Composer PSR-4 mapping, file path and exact filename case. Regenerate the autoloader after correcting source and verify the class is deployed. Test on a case-sensitive CI environment and inspect platform requirements; do not patch vendor or add ad-hoc require statements everywhere.',
      ),
      1 => 
      array (
        'question' => 'Which PSR-4 autoloading decisions and evidence must be traced for \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\'?',
        'answer' => 'namespace mapping: For PSR-4 autoloading, explain namespace mapping with concrete evidence such as namespace, psr-4 and connect that evidence to the decision \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\'. case sensitivity: For PSR-4 autoloading, explain case sensitivity with concrete evidence such as case and connect that evidence to the decision \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\'. dump autoload: For PSR-4 autoloading, explain dump autoload with concrete evidence such as autoload and connect that evidence to the decision \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\'. CI parity: For PSR-4 autoloading, explain CI parity with concrete evidence such as ci, linux and connect that evidence to the decision \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use PSR-4 autoloading to resolve \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\'?',
        'answer' => 'The team is implementing PSR-4 autoloading and must resolve this concrete requirement: A class works on Windows but fails on Linux after deployment. How do you investigate autoloading? Acceptance evidence covers namespace mapping, case sensitivity, dump autoload, CI parity, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in PSR-4 autoloading while answering \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\', and which evidence confirms recovery?',
        'answer' => 'The PSR-4 autoloading implementation answers \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\' without proving namespace mapping. The result can appear correct while CI parity remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing PSR-4 autoloading and must resolve this concrete requirement: A class works on Windows but fails on Linux after deployment. How do you investigate autoloading? Acceptance evidence covers namespace mapping, case sensitivity, dump autoload, CI parity, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Check namespace, Composer PSR-4 mapping, file path and exact filename case. Regenerate the autoloader after correcting source and verify the class is deployed.',
        'constraints' => 'The PSR-4 autoloading implementation answers \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\' without proving namespace mapping. The result can appear correct while CI parity remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The PSR-4 autoloading implementation answers \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\' without proving namespace mapping. The result can appear correct while CI parity remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The PSR-4 autoloading guarantee no longer holds for the scenario.',
        'prevention' => 'Verify namespace mapping with a focused assertion, state query, log, metric, or reproducible operational check for PSR-4 autoloading.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify CI parity with a focused assertion, state query, log, metric, or reproducible operational check for PSR-4 autoloading.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use PSR-4 autoloading when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add PSR-4 autoloading when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify namespace mapping with a focused assertion, state query, log, metric, or reproducible operational check for PSR-4 autoloading.',
      1 => 'Verify case sensitivity with a focused assertion, state query, log, metric, or reproducible operational check for PSR-4 autoloading.',
      2 => 'Verify dump autoload with a focused assertion, state query, log, metric, or reproducible operational check for PSR-4 autoloading.',
      3 => 'Verify CI parity with a focused assertion, state query, log, metric, or reproducible operational check for PSR-4 autoloading.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'namespace mapping',
      'description' => 'For PSR-4 autoloading, explain namespace mapping with concrete evidence such as namespace, psr-4 and connect that evidence to the decision \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\'.',
      'terms' => 
      array (
        0 => 'namespace',
        1 => 'psr-4',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'namespace',
        ),
        1 => 
        array (
          0 => 'psr-4',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'case sensitivity',
      'description' => 'For PSR-4 autoloading, explain case sensitivity with concrete evidence such as case and connect that evidence to the decision \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\'.',
      'terms' => 
      array (
        0 => 'case',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'case',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'dump autoload',
      'description' => 'For PSR-4 autoloading, explain dump autoload with concrete evidence such as autoload and connect that evidence to the decision \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\'.',
      'terms' => 
      array (
        0 => 'autoload',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'autoload',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'CI parity',
      'description' => 'For PSR-4 autoloading, explain CI parity with concrete evidence such as ci, linux and connect that evidence to the decision \'A class works on Windows but fails on Linux after deployment. How do you investigate autoloading?\'.',
      'terms' => 
      array (
        0 => 'ci',
        1 => 'linux',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'ci',
        ),
        1 => 
        array (
          0 => 'linux',
        ),
      ),
      'weight' => 1,
    ),
  ),
  'sourceKeys' => 
  array (
    0 => 'kubernetes-docs',
    1 => 'google-sre',
    2 => 'github-actions',
  ),
);
