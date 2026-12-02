<?php

return array (
  'legacyKey' => '18-5',
  'slug' => 'regression-and-test-oracles-5',
  'title' => 'Regression and test oracles',
  'position' => 5,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Regression and test oracles, apply it to the decision \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Reproduce the failing behavior independently, make the test fail against the old implementation and assert a user-visible invariant. Remove mocks that bypass the defect, include the boundary input and run the relevant integration path.

The core idea
Review for false positives and ensure the fix does not merely hard-code the fixture.

Treat Regression and test oracles as a contract at the boundary raised by this question: A bug fix test passes before the fix. What does that tell you? How do you improve it? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Regression and test oracles from the scenario input through the decision point to the result for \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Regression and test oracles and must resolve this concrete requirement: A bug fix test passes before the fix. What does that tell you? How do you improve it? Acceptance evidence covers fail before fix, independent expected, correct boundary, no hardcode, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Regression and test oracles decision answers \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Regression and test oracles implementation answers \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\' without proving fail before fix. The result can appear correct while no hardcode remains unverified, leaving the exact failure named by the question undetected.

Correct the Regression and test oracles design for \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Regression and test oracles for \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Reproduce the failing behavior independently, make the test fail against the old implementation and assert a user-visible invariant. Remove mocks that bypass the defect, include the boundary input and run the relevant integration path.',
    'practical_example' => 'The team is implementing Regression and test oracles and must resolve this concrete requirement: A bug fix test passes before the fix. What does that tell you? How do you improve it? Acceptance evidence covers fail before fix, independent expected, correct boundary, no hardcode, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'A bug fix test passes before the fix. What does that tell you? How do you improve it? Answer requirements: address fail before fix; independent expected; correct boundary; no hardcode. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Reproduce the failing behavior independently, make the test fail against the old implementation and assert a user-visible invariant. Remove mocks that bypass the defect, include the boundary input and run the relevant integration path. Review for false positives and ensure the fix does not merely hard-code the fixture. Reproduce the failing behavior independently, make the test fail against the old implementation and assert a user-visible invariant. Remove mocks that bypass the defect, include the boundary input and run the relevant integration path. The main failure to prevent is: The Regression and test oracles implementation answers \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\' without proving fail before fix. The result can appear correct while no hardcode remains unverified, leaving the exact failure named by the question undetected. Verify fail before fix with a focused assertion, state query, log, metric, or reproducible operational check for Regression and test oracles.',
    'code' => NULL,
    'reference_solution' => 'Reproduce the failing behavior independently, make the test fail against the old implementation and assert a user-visible invariant. Remove mocks that bypass the defect, include the boundary input and run the relevant integration path. Review for false positives and ensure the fix does not merely hard-code the fixture. Reproduce the failing behavior independently, make the test fail against the old implementation and assert a user-visible invariant. Remove mocks that bypass the defect, include the boundary input and run the relevant integration path. The main failure to prevent is: The Regression and test oracles implementation answers \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\' without proving fail before fix. The result can appear correct while no hardcode remains unverified, leaving the exact failure named by the question undetected. Verify fail before fix with a focused assertion, state query, log, metric, or reproducible operational check for Regression and test oracles.',
    'common_mistake' => 'The Regression and test oracles implementation answers \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\' without proving fail before fix. The result can appear correct while no hardcode remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Regression and test oracles implementation answers \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\' without proving fail before fix. The result can appear correct while no hardcode remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'regression',
      1 => 'and',
      2 => 'test',
      3 => 'oracles',
      4 => 'fail',
      5 => 'before',
      6 => 'expected',
      7 => 'invariant',
      8 => 'boundary',
      9 => 'mock',
      10 => 'hard-code',
      11 => 'hardcode',
    ),
    'brief' => 'Reproduce the failing behavior independently, make the test fail against the old implementation and assert a user-visible invariant. Remove mocks that bypass the defect, include the boundary input and run the relevant integration path.',
    'definition' => 'Reproduce the failing behavior independently, make the test fail against the old implementation and assert a user-visible invariant. Remove mocks that bypass the defect, include the boundary input and run the relevant integration path. Review for false positives and ensure the fix does not merely hard-code the fixture.',
    'overview' => 
    array (
      'summary' => 'Reproduce the failing behavior independently, make the test fail against the old implementation and assert a user-visible invariant. Remove mocks that bypass the defect, include the boundary input and run the relevant integration path.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\' can violate the Regression and test oracles guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Regression and test oracles, apply it to the decision \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Regression and test oracles guarantees for \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'fail before fix',
        'explanation' => 'For Regression and test oracles, explain fail before fix with concrete evidence such as fail, before and connect that evidence to the decision \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'independent expected',
        'explanation' => 'For Regression and test oracles, explain independent expected with concrete evidence such as expected, invariant and connect that evidence to the decision \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'correct boundary',
        'explanation' => 'For Regression and test oracles, explain correct boundary with concrete evidence such as boundary, mock and connect that evidence to the decision \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'no hardcode',
        'explanation' => 'For Regression and test oracles, explain no hardcode with concrete evidence such as hard-code, hardcode and connect that evidence to the decision \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\', locate the first state or assumption that can violate the Regression and test oracles guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Review for false positives and ensure the fix does not merely hard-code the fixture.',
          1 => 'Treat Regression and test oracles as a contract at the boundary raised by this question: A bug fix test passes before the fix. What does that tell you? How do you improve it? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Regression and test oracles from the scenario input through the decision point to the result for \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'fail before fix: For Regression and test oracles, explain fail before fix with concrete evidence such as fail, before and connect that evidence to the decision \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\'.',
          1 => 'independent expected: For Regression and test oracles, explain independent expected with concrete evidence such as expected, invariant and connect that evidence to the decision \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\'.',
          2 => 'correct boundary: For Regression and test oracles, explain correct boundary with concrete evidence such as boundary, mock and connect that evidence to the decision \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\'.',
          3 => 'no hardcode: For Regression and test oracles, explain no hardcode with concrete evidence such as hard-code, hardcode and connect that evidence to the decision \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\'.',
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
          0 => 'The team is implementing Regression and test oracles and must resolve this concrete requirement: A bug fix test passes before the fix. What does that tell you? How do you improve it? Acceptance evidence covers fail before fix, independent expected, correct boundary, no hardcode, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Regression and test oracles decision answers \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\'.',
          1 => 'Decision: apply the Regression and test oracles rule at the component that owns the invariant.',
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
          0 => 'The Regression and test oracles implementation answers \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\' without proving fail before fix. The result can appear correct while no hardcode remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Regression and test oracles design for \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Regression and test oracles for \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify fail before fix with a focused assertion, state query, log, metric, or reproducible operational check for Regression and test oracles.',
          1 => 'Verify independent expected with a focused assertion, state query, log, metric, or reproducible operational check for Regression and test oracles.',
          2 => 'Verify correct boundary with a focused assertion, state query, log, metric, or reproducible operational check for Regression and test oracles.',
          3 => 'Verify no hardcode with a focused assertion, state query, log, metric, or reproducible operational check for Regression and test oracles.',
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
        'title' => 'fail before fix',
        'description' => 'For Regression and test oracles, explain fail before fix with concrete evidence such as fail, before and connect that evidence to the decision \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\'.',
      ),
      1 => 
      array (
        'title' => 'independent expected',
        'description' => 'For Regression and test oracles, explain independent expected with concrete evidence such as expected, invariant and connect that evidence to the decision \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\'.',
      ),
      2 => 
      array (
        'title' => 'correct boundary',
        'description' => 'For Regression and test oracles, explain correct boundary with concrete evidence such as boundary, mock and connect that evidence to the decision \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\'.',
      ),
      3 => 
      array (
        'title' => 'no hardcode',
        'description' => 'For Regression and test oracles, explain no hardcode with concrete evidence such as hard-code, hardcode and connect that evidence to the decision \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Regression and test oracles decision',
      'scenario' => 'The team is implementing Regression and test oracles and must resolve this concrete requirement: A bug fix test passes before the fix. What does that tell you? How do you improve it? Acceptance evidence covers fail before fix, independent expected, correct boundary, no hardcode, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'A bug fix test passes before the fix. What does that tell you? How do you improve it?',
      'decision' => 'Reproduce the failing behavior independently, make the test fail against the old implementation and assert a user-visible invariant. Remove mocks that bypass the defect, include the boundary input and run the relevant integration path.',
      'outcome' => 'An observable result that satisfies the Regression and test oracles guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Regression and test oracles design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Regression and test oracles worked artifact',
        'purpose' => 'Inspect how the Regression and test oracles decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Regression and test oracles decision must protect.',
        ),
        'content' => 'Decision: Regression and test oracles
Question: A bug fix test passes before the fix. What does that tell you? How do you improve it?
Required guarantee: Reproduce the failing behavior independently, make the test fail against the old implementation and assert a user-visible invariant. Remove mocks that bypass the defect, include the boundary input and run the relevant integration path.
Failure to prevent: The Regression and test oracles implementation answers \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\' without proving fail before fix. The result can appear correct while no hardcode remains unverified, leaving the exact failure named by the question undetected.
Evidence: fail before fix; independent expected; correct boundary; no hardcode',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Regression and test oracles.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Regression and test oracles guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Regression and test oracles implementation answers \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\' without proving fail before fix. The result can appear correct while no hardcode remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Regression and test oracles result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Regression and test oracles and must resolve this concrete requirement: A bug fix test passes before the fix. What does that tell you? How do you improve it? Acceptance evidence covers fail before fix, independent expected, correct boundary, no hardcode, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Regression and test oracles implementation answers \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\' without proving fail before fix. The result can appear correct while no hardcode remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify fail before fix with a focused assertion, state query, log, metric, or reproducible operational check for Regression and test oracles.',
        1 => 'Verify independent expected with a focused assertion, state query, log, metric, or reproducible operational check for Regression and test oracles.',
        2 => 'Verify correct boundary with a focused assertion, state query, log, metric, or reproducible operational check for Regression and test oracles.',
        3 => 'Verify no hardcode with a focused assertion, state query, log, metric, or reproducible operational check for Regression and test oracles.',
      ),
      'verification' => 
      array (
        0 => 'Verify fail before fix with a focused assertion, state query, log, metric, or reproducible operational check for Regression and test oracles.',
        1 => 'Verify independent expected with a focused assertion, state query, log, metric, or reproducible operational check for Regression and test oracles.',
        2 => 'Verify correct boundary with a focused assertion, state query, log, metric, or reproducible operational check for Regression and test oracles.',
        3 => 'Verify no hardcode with a focused assertion, state query, log, metric, or reproducible operational check for Regression and test oracles.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Regression and test oracles provide when answering \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\'?',
        'answer' => 'Reproduce the failing behavior independently, make the test fail against the old implementation and assert a user-visible invariant. Remove mocks that bypass the defect, include the boundary input and run the relevant integration path. Review for false positives and ensure the fix does not merely hard-code the fixture.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Regression and test oracles decisions and evidence must be traced for \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\'?',
        'answer' => 'fail before fix: For Regression and test oracles, explain fail before fix with concrete evidence such as fail, before and connect that evidence to the decision \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\'. independent expected: For Regression and test oracles, explain independent expected with concrete evidence such as expected, invariant and connect that evidence to the decision \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\'. correct boundary: For Regression and test oracles, explain correct boundary with concrete evidence such as boundary, mock and connect that evidence to the decision \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\'. no hardcode: For Regression and test oracles, explain no hardcode with concrete evidence such as hard-code, hardcode and connect that evidence to the decision \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Regression and test oracles to resolve \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\'?',
        'answer' => 'The team is implementing Regression and test oracles and must resolve this concrete requirement: A bug fix test passes before the fix. What does that tell you? How do you improve it? Acceptance evidence covers fail before fix, independent expected, correct boundary, no hardcode, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Regression and test oracles while answering \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\', and which evidence confirms recovery?',
        'answer' => 'The Regression and test oracles implementation answers \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\' without proving fail before fix. The result can appear correct while no hardcode remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Regression and test oracles',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Regression and test oracles guarantee with the simplest alternative that could answer \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Regression and test oracles, trade off fail before fix against implementation complexity and the cost of proving its evidence in production for \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\'.',
          1 => 'For Regression and test oracles, trade off independent expected against implementation complexity and the cost of proving its evidence in production for \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\'.',
          2 => 'For Regression and test oracles, trade off correct boundary against implementation complexity and the cost of proving its evidence in production for \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\'.',
          3 => 'For Regression and test oracles, trade off no hardcode against implementation complexity and the cost of proving its evidence in production for \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\'.',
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
        'term' => 'fail before fix',
        'definition' => 'For Regression and test oracles, explain fail before fix with concrete evidence such as fail, before and connect that evidence to the decision \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\'. Evidence vocabulary: fail, before.',
      ),
      1 => 
      array (
        'term' => 'independent expected',
        'definition' => 'For Regression and test oracles, explain independent expected with concrete evidence such as expected, invariant and connect that evidence to the decision \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\'. Evidence vocabulary: expected, invariant.',
      ),
      2 => 
      array (
        'term' => 'correct boundary',
        'definition' => 'For Regression and test oracles, explain correct boundary with concrete evidence such as boundary, mock and connect that evidence to the decision \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\'. Evidence vocabulary: boundary, mock.',
      ),
      3 => 
      array (
        'term' => 'no hardcode',
        'definition' => 'For Regression and test oracles, explain no hardcode with concrete evidence such as hard-code, hardcode and connect that evidence to the decision \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\'. Evidence vocabulary: hard-code, hardcode.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Regression and test oracles provide when answering \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\'?',
        'answer' => 'Reproduce the failing behavior independently, make the test fail against the old implementation and assert a user-visible invariant. Remove mocks that bypass the defect, include the boundary input and run the relevant integration path. Review for false positives and ensure the fix does not merely hard-code the fixture.',
      ),
      1 => 
      array (
        'question' => 'Which Regression and test oracles decisions and evidence must be traced for \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\'?',
        'answer' => 'fail before fix: For Regression and test oracles, explain fail before fix with concrete evidence such as fail, before and connect that evidence to the decision \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\'. independent expected: For Regression and test oracles, explain independent expected with concrete evidence such as expected, invariant and connect that evidence to the decision \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\'. correct boundary: For Regression and test oracles, explain correct boundary with concrete evidence such as boundary, mock and connect that evidence to the decision \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\'. no hardcode: For Regression and test oracles, explain no hardcode with concrete evidence such as hard-code, hardcode and connect that evidence to the decision \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Regression and test oracles to resolve \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\'?',
        'answer' => 'The team is implementing Regression and test oracles and must resolve this concrete requirement: A bug fix test passes before the fix. What does that tell you? How do you improve it? Acceptance evidence covers fail before fix, independent expected, correct boundary, no hardcode, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Regression and test oracles while answering \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\', and which evidence confirms recovery?',
        'answer' => 'The Regression and test oracles implementation answers \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\' without proving fail before fix. The result can appear correct while no hardcode remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Regression and test oracles and must resolve this concrete requirement: A bug fix test passes before the fix. What does that tell you? How do you improve it? Acceptance evidence covers fail before fix, independent expected, correct boundary, no hardcode, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Reproduce the failing behavior independently, make the test fail against the old implementation and assert a user-visible invariant. Remove mocks that bypass the defect, include the boundary input and run the relevant integration path.',
        'constraints' => 'The Regression and test oracles implementation answers \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\' without proving fail before fix. The result can appear correct while no hardcode remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Regression and test oracles implementation answers \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\' without proving fail before fix. The result can appear correct while no hardcode remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Regression and test oracles guarantee no longer holds for the scenario.',
        'prevention' => 'Verify fail before fix with a focused assertion, state query, log, metric, or reproducible operational check for Regression and test oracles.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify no hardcode with a focused assertion, state query, log, metric, or reproducible operational check for Regression and test oracles.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Regression and test oracles when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Regression and test oracles when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify fail before fix with a focused assertion, state query, log, metric, or reproducible operational check for Regression and test oracles.',
      1 => 'Verify independent expected with a focused assertion, state query, log, metric, or reproducible operational check for Regression and test oracles.',
      2 => 'Verify correct boundary with a focused assertion, state query, log, metric, or reproducible operational check for Regression and test oracles.',
      3 => 'Verify no hardcode with a focused assertion, state query, log, metric, or reproducible operational check for Regression and test oracles.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'fail before fix',
      'description' => 'For Regression and test oracles, explain fail before fix with concrete evidence such as fail, before and connect that evidence to the decision \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\'.',
      'terms' => 
      array (
        0 => 'fail',
        1 => 'before',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'fail',
        ),
        1 => 
        array (
          0 => 'before',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'independent expected',
      'description' => 'For Regression and test oracles, explain independent expected with concrete evidence such as expected, invariant and connect that evidence to the decision \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\'.',
      'terms' => 
      array (
        0 => 'expected',
        1 => 'invariant',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'expected',
        ),
        1 => 
        array (
          0 => 'invariant',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'correct boundary',
      'description' => 'For Regression and test oracles, explain correct boundary with concrete evidence such as boundary, mock and connect that evidence to the decision \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\'.',
      'terms' => 
      array (
        0 => 'boundary',
        1 => 'mock',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'boundary',
        ),
        1 => 
        array (
          0 => 'mock',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'no hardcode',
      'description' => 'For Regression and test oracles, explain no hardcode with concrete evidence such as hard-code, hardcode and connect that evidence to the decision \'A bug fix test passes before the fix. What does that tell you? How do you improve it?\'.',
      'terms' => 
      array (
        0 => 'hard-code',
        1 => 'hardcode',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'hard-code',
        ),
        1 => 
        array (
          0 => 'hardcode',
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
