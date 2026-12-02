<?php

return array (
  'legacyKey' => '13-2',
  'slug' => 'policies-and-gates-2',
  'title' => 'Policies and gates',
  'position' => 2,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Policies and gates, apply it to the decision \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Use policies for resource actions and gates for broader abilities. Resolve the resource in the correct tenant scope, check the authenticated actor against that resource and deny by default.

The core idea
Test cross-user IDs, alternate verbs and bulk endpoints; authentication and opaque IDs do not prevent IDOR.

Treat Policies and gates as a contract at the boundary raised by this question: When do you choose a Policy rather than a Gate, and how do you prevent IDOR? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Policies and gates from the scenario input through the decision point to the result for \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Policies and gates and must resolve this concrete requirement: When do you choose a Policy rather than a Gate, and how do you prevent IDOR? Acceptance evidence covers resource policy, general gate, resource ownership, IDOR tests, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Policies and gates decision answers \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Policies and gates implementation answers \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\' without proving resource policy. The result can appear correct while IDOR tests remains unverified, leaving the exact failure named by the question undetected.

Correct the Policies and gates design for \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Policies and gates for \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Use policies for resource actions and gates for broader abilities. Resolve the resource in the correct tenant scope, check the authenticated actor against that resource and deny by default.',
    'practical_example' => 'The team is implementing Policies and gates and must resolve this concrete requirement: When do you choose a Policy rather than a Gate, and how do you prevent IDOR? Acceptance evidence covers resource policy, general gate, resource ownership, IDOR tests, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'When do you choose a Policy rather than a Gate, and how do you prevent IDOR? Answer requirements: address resource policy; general gate; resource ownership; IDOR tests. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Use policies for resource actions and gates for broader abilities. Resolve the resource in the correct tenant scope, check the authenticated actor against that resource and deny by default. Test cross-user IDs, alternate verbs and bulk endpoints; authentication and opaque IDs do not prevent IDOR. Use policies for resource actions and gates for broader abilities. Resolve the resource in the correct tenant scope, check the authenticated actor against that resource and deny by default. The main failure to prevent is: The Policies and gates implementation answers \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\' without proving resource policy. The result can appear correct while IDOR tests remains unverified, leaving the exact failure named by the question undetected. Verify resource policy with a focused assertion, state query, log, metric, or reproducible operational check for Policies and gates.',
    'code' => NULL,
    'reference_solution' => 'Use policies for resource actions and gates for broader abilities. Resolve the resource in the correct tenant scope, check the authenticated actor against that resource and deny by default. Test cross-user IDs, alternate verbs and bulk endpoints; authentication and opaque IDs do not prevent IDOR. Use policies for resource actions and gates for broader abilities. Resolve the resource in the correct tenant scope, check the authenticated actor against that resource and deny by default. The main failure to prevent is: The Policies and gates implementation answers \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\' without proving resource policy. The result can appear correct while IDOR tests remains unverified, leaving the exact failure named by the question undetected. Verify resource policy with a focused assertion, state query, log, metric, or reproducible operational check for Policies and gates.',
    'common_mistake' => 'The Policies and gates implementation answers \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\' without proving resource policy. The result can appear correct while IDOR tests remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Policies and gates implementation answers \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\' without proving resource policy. The result can appear correct while IDOR tests remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'policies',
      1 => 'and',
      2 => 'gates',
      3 => 'policy',
      4 => 'gate',
      5 => 'tenant',
      6 => 'owner',
      7 => 'test',
      8 => 'idor',
    ),
    'brief' => 'Use policies for resource actions and gates for broader abilities. Resolve the resource in the correct tenant scope, check the authenticated actor against that resource and deny by default.',
    'definition' => 'Use policies for resource actions and gates for broader abilities. Resolve the resource in the correct tenant scope, check the authenticated actor against that resource and deny by default. Test cross-user IDs, alternate verbs and bulk endpoints; authentication and opaque IDs do not prevent IDOR.',
    'overview' => 
    array (
      'summary' => 'Use policies for resource actions and gates for broader abilities. Resolve the resource in the correct tenant scope, check the authenticated actor against that resource and deny by default.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\' can violate the Policies and gates guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Policies and gates, apply it to the decision \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Policies and gates guarantees for \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'resource policy',
        'explanation' => 'For Policies and gates, explain resource policy with concrete evidence such as policy and connect that evidence to the decision \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'general gate',
        'explanation' => 'For Policies and gates, explain general gate with concrete evidence such as gate and connect that evidence to the decision \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'resource ownership',
        'explanation' => 'For Policies and gates, explain resource ownership with concrete evidence such as tenant, owner and connect that evidence to the decision \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'IDOR tests',
        'explanation' => 'For Policies and gates, explain IDOR tests with concrete evidence such as test, idor and connect that evidence to the decision \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\', locate the first state or assumption that can violate the Policies and gates guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Test cross-user IDs, alternate verbs and bulk endpoints; authentication and opaque IDs do not prevent IDOR.',
          1 => 'Treat Policies and gates as a contract at the boundary raised by this question: When do you choose a Policy rather than a Gate, and how do you prevent IDOR? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Policies and gates from the scenario input through the decision point to the result for \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'resource policy: For Policies and gates, explain resource policy with concrete evidence such as policy and connect that evidence to the decision \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\'.',
          1 => 'general gate: For Policies and gates, explain general gate with concrete evidence such as gate and connect that evidence to the decision \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\'.',
          2 => 'resource ownership: For Policies and gates, explain resource ownership with concrete evidence such as tenant, owner and connect that evidence to the decision \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\'.',
          3 => 'IDOR tests: For Policies and gates, explain IDOR tests with concrete evidence such as test, idor and connect that evidence to the decision \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\'.',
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
          0 => 'The team is implementing Policies and gates and must resolve this concrete requirement: When do you choose a Policy rather than a Gate, and how do you prevent IDOR? Acceptance evidence covers resource policy, general gate, resource ownership, IDOR tests, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Policies and gates decision answers \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\'.',
          1 => 'Decision: apply the Policies and gates rule at the component that owns the invariant.',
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
          0 => 'The Policies and gates implementation answers \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\' without proving resource policy. The result can appear correct while IDOR tests remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Policies and gates design for \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Policies and gates for \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify resource policy with a focused assertion, state query, log, metric, or reproducible operational check for Policies and gates.',
          1 => 'Verify general gate with a focused assertion, state query, log, metric, or reproducible operational check for Policies and gates.',
          2 => 'Verify resource ownership with a focused assertion, state query, log, metric, or reproducible operational check for Policies and gates.',
          3 => 'Verify IDOR tests with a focused assertion, state query, log, metric, or reproducible operational check for Policies and gates.',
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
        'title' => 'resource policy',
        'description' => 'For Policies and gates, explain resource policy with concrete evidence such as policy and connect that evidence to the decision \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\'.',
      ),
      1 => 
      array (
        'title' => 'general gate',
        'description' => 'For Policies and gates, explain general gate with concrete evidence such as gate and connect that evidence to the decision \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\'.',
      ),
      2 => 
      array (
        'title' => 'resource ownership',
        'description' => 'For Policies and gates, explain resource ownership with concrete evidence such as tenant, owner and connect that evidence to the decision \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\'.',
      ),
      3 => 
      array (
        'title' => 'IDOR tests',
        'description' => 'For Policies and gates, explain IDOR tests with concrete evidence such as test, idor and connect that evidence to the decision \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Policies and gates decision',
      'scenario' => 'The team is implementing Policies and gates and must resolve this concrete requirement: When do you choose a Policy rather than a Gate, and how do you prevent IDOR? Acceptance evidence covers resource policy, general gate, resource ownership, IDOR tests, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?',
      'decision' => 'Use policies for resource actions and gates for broader abilities. Resolve the resource in the correct tenant scope, check the authenticated actor against that resource and deny by default.',
      'outcome' => 'An observable result that satisfies the Policies and gates guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Policies and gates design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Policies and gates worked artifact',
        'purpose' => 'Inspect how the Policies and gates decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Policies and gates decision must protect.',
        ),
        'content' => 'Decision: Policies and gates
Question: When do you choose a Policy rather than a Gate, and how do you prevent IDOR?
Required guarantee: Use policies for resource actions and gates for broader abilities. Resolve the resource in the correct tenant scope, check the authenticated actor against that resource and deny by default.
Failure to prevent: The Policies and gates implementation answers \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\' without proving resource policy. The result can appear correct while IDOR tests remains unverified, leaving the exact failure named by the question undetected.
Evidence: resource policy; general gate; resource ownership; IDOR tests',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Policies and gates.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Policies and gates guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Policies and gates implementation answers \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\' without proving resource policy. The result can appear correct while IDOR tests remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Policies and gates result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Policies and gates and must resolve this concrete requirement: When do you choose a Policy rather than a Gate, and how do you prevent IDOR? Acceptance evidence covers resource policy, general gate, resource ownership, IDOR tests, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Policies and gates implementation answers \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\' without proving resource policy. The result can appear correct while IDOR tests remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify resource policy with a focused assertion, state query, log, metric, or reproducible operational check for Policies and gates.',
        1 => 'Verify general gate with a focused assertion, state query, log, metric, or reproducible operational check for Policies and gates.',
        2 => 'Verify resource ownership with a focused assertion, state query, log, metric, or reproducible operational check for Policies and gates.',
        3 => 'Verify IDOR tests with a focused assertion, state query, log, metric, or reproducible operational check for Policies and gates.',
      ),
      'verification' => 
      array (
        0 => 'Verify resource policy with a focused assertion, state query, log, metric, or reproducible operational check for Policies and gates.',
        1 => 'Verify general gate with a focused assertion, state query, log, metric, or reproducible operational check for Policies and gates.',
        2 => 'Verify resource ownership with a focused assertion, state query, log, metric, or reproducible operational check for Policies and gates.',
        3 => 'Verify IDOR tests with a focused assertion, state query, log, metric, or reproducible operational check for Policies and gates.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Policies and gates provide when answering \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\'?',
        'answer' => 'Use policies for resource actions and gates for broader abilities. Resolve the resource in the correct tenant scope, check the authenticated actor against that resource and deny by default. Test cross-user IDs, alternate verbs and bulk endpoints; authentication and opaque IDs do not prevent IDOR.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Policies and gates decisions and evidence must be traced for \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\'?',
        'answer' => 'resource policy: For Policies and gates, explain resource policy with concrete evidence such as policy and connect that evidence to the decision \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\'. general gate: For Policies and gates, explain general gate with concrete evidence such as gate and connect that evidence to the decision \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\'. resource ownership: For Policies and gates, explain resource ownership with concrete evidence such as tenant, owner and connect that evidence to the decision \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\'. IDOR tests: For Policies and gates, explain IDOR tests with concrete evidence such as test, idor and connect that evidence to the decision \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Policies and gates to resolve \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\'?',
        'answer' => 'The team is implementing Policies and gates and must resolve this concrete requirement: When do you choose a Policy rather than a Gate, and how do you prevent IDOR? Acceptance evidence covers resource policy, general gate, resource ownership, IDOR tests, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Policies and gates while answering \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\', and which evidence confirms recovery?',
        'answer' => 'The Policies and gates implementation answers \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\' without proving resource policy. The result can appear correct while IDOR tests remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Policies and gates',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Policies and gates guarantee with the simplest alternative that could answer \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Policies and gates, trade off resource policy against implementation complexity and the cost of proving its evidence in production for \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\'.',
          1 => 'For Policies and gates, trade off general gate against implementation complexity and the cost of proving its evidence in production for \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\'.',
          2 => 'For Policies and gates, trade off resource ownership against implementation complexity and the cost of proving its evidence in production for \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\'.',
          3 => 'For Policies and gates, trade off IDOR tests against implementation complexity and the cost of proving its evidence in production for \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\'.',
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
        'term' => 'resource policy',
        'definition' => 'For Policies and gates, explain resource policy with concrete evidence such as policy and connect that evidence to the decision \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\'. Evidence vocabulary: policy.',
      ),
      1 => 
      array (
        'term' => 'general gate',
        'definition' => 'For Policies and gates, explain general gate with concrete evidence such as gate and connect that evidence to the decision \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\'. Evidence vocabulary: gate.',
      ),
      2 => 
      array (
        'term' => 'resource ownership',
        'definition' => 'For Policies and gates, explain resource ownership with concrete evidence such as tenant, owner and connect that evidence to the decision \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\'. Evidence vocabulary: tenant, owner.',
      ),
      3 => 
      array (
        'term' => 'IDOR tests',
        'definition' => 'For Policies and gates, explain IDOR tests with concrete evidence such as test, idor and connect that evidence to the decision \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\'. Evidence vocabulary: test, idor.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Policies and gates provide when answering \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\'?',
        'answer' => 'Use policies for resource actions and gates for broader abilities. Resolve the resource in the correct tenant scope, check the authenticated actor against that resource and deny by default. Test cross-user IDs, alternate verbs and bulk endpoints; authentication and opaque IDs do not prevent IDOR.',
      ),
      1 => 
      array (
        'question' => 'Which Policies and gates decisions and evidence must be traced for \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\'?',
        'answer' => 'resource policy: For Policies and gates, explain resource policy with concrete evidence such as policy and connect that evidence to the decision \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\'. general gate: For Policies and gates, explain general gate with concrete evidence such as gate and connect that evidence to the decision \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\'. resource ownership: For Policies and gates, explain resource ownership with concrete evidence such as tenant, owner and connect that evidence to the decision \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\'. IDOR tests: For Policies and gates, explain IDOR tests with concrete evidence such as test, idor and connect that evidence to the decision \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Policies and gates to resolve \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\'?',
        'answer' => 'The team is implementing Policies and gates and must resolve this concrete requirement: When do you choose a Policy rather than a Gate, and how do you prevent IDOR? Acceptance evidence covers resource policy, general gate, resource ownership, IDOR tests, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Policies and gates while answering \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\', and which evidence confirms recovery?',
        'answer' => 'The Policies and gates implementation answers \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\' without proving resource policy. The result can appear correct while IDOR tests remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Policies and gates and must resolve this concrete requirement: When do you choose a Policy rather than a Gate, and how do you prevent IDOR? Acceptance evidence covers resource policy, general gate, resource ownership, IDOR tests, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Use policies for resource actions and gates for broader abilities. Resolve the resource in the correct tenant scope, check the authenticated actor against that resource and deny by default.',
        'constraints' => 'The Policies and gates implementation answers \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\' without proving resource policy. The result can appear correct while IDOR tests remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Policies and gates implementation answers \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\' without proving resource policy. The result can appear correct while IDOR tests remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Policies and gates guarantee no longer holds for the scenario.',
        'prevention' => 'Verify resource policy with a focused assertion, state query, log, metric, or reproducible operational check for Policies and gates.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify IDOR tests with a focused assertion, state query, log, metric, or reproducible operational check for Policies and gates.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Policies and gates when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Policies and gates when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify resource policy with a focused assertion, state query, log, metric, or reproducible operational check for Policies and gates.',
      1 => 'Verify general gate with a focused assertion, state query, log, metric, or reproducible operational check for Policies and gates.',
      2 => 'Verify resource ownership with a focused assertion, state query, log, metric, or reproducible operational check for Policies and gates.',
      3 => 'Verify IDOR tests with a focused assertion, state query, log, metric, or reproducible operational check for Policies and gates.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'resource policy',
      'description' => 'For Policies and gates, explain resource policy with concrete evidence such as policy and connect that evidence to the decision \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\'.',
      'terms' => 
      array (
        0 => 'policy',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'policy',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'general gate',
      'description' => 'For Policies and gates, explain general gate with concrete evidence such as gate and connect that evidence to the decision \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\'.',
      'terms' => 
      array (
        0 => 'gate',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'gate',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'resource ownership',
      'description' => 'For Policies and gates, explain resource ownership with concrete evidence such as tenant, owner and connect that evidence to the decision \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\'.',
      'terms' => 
      array (
        0 => 'tenant',
        1 => 'owner',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'tenant',
        ),
        1 => 
        array (
          0 => 'owner',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'IDOR tests',
      'description' => 'For Policies and gates, explain IDOR tests with concrete evidence such as test, idor and connect that evidence to the decision \'When do you choose a Policy rather than a Gate, and how do you prevent IDOR?\'.',
      'terms' => 
      array (
        0 => 'test',
        1 => 'idor',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'test',
        ),
        1 => 
        array (
          0 => 'idor',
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
