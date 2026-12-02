<?php

return array (
  'legacyKey' => '21-2',
  'slug' => 'command-injection-2',
  'title' => 'Command injection',
  'position' => 2,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Command injection, apply it to the decision \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Prefer a vetted library API. If invoking a process, use an argument-array API without a shell, fixed executable and validated options/paths.

The core idea
Prevent option injection, use generated filenames, least-privileged execution and resource limits, and test malicious names without running destructive commands.

Treat Command injection as a contract at the boundary raised by this question: A thumbnail endpoint concatenates a filename into a shell command. What is the safer design? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Command injection from the scenario input through the decision point to the result for \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Command injection and must resolve this concrete requirement: A thumbnail endpoint concatenates a filename into a shell command. What is the safer design? Acceptance evidence covers no shell, argument array, option/path control, least privilege limits, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Command injection decision answers \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Command injection implementation answers \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\' without proving no shell. The result can appear correct while least privilege limits remains unverified, leaving the exact failure named by the question undetected.

Correct the Command injection design for \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Command injection for \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Prefer a vetted library API. If invoking a process, use an argument-array API without a shell, fixed executable and validated options/paths.',
    'practical_example' => 'The team is implementing Command injection and must resolve this concrete requirement: A thumbnail endpoint concatenates a filename into a shell command. What is the safer design? Acceptance evidence covers no shell, argument array, option/path control, least privilege limits, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design? Answer requirements: address no shell; argument array; option/path control; least privilege limits. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Prefer a vetted library API. If invoking a process, use an argument-array API without a shell, fixed executable and validated options/paths. Prevent option injection, use generated filenames, least-privileged execution and resource limits, and test malicious names without running destructive commands. Prefer a vetted library API. If invoking a process, use an argument-array API without a shell, fixed executable and validated options/paths. The main failure to prevent is: The Command injection implementation answers \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\' without proving no shell. The result can appear correct while least privilege limits remains unverified, leaving the exact failure named by the question undetected. Verify no shell with a focused assertion, state query, log, metric, or reproducible operational check for Command injection.',
    'code' => NULL,
    'reference_solution' => 'Prefer a vetted library API. If invoking a process, use an argument-array API without a shell, fixed executable and validated options/paths. Prevent option injection, use generated filenames, least-privileged execution and resource limits, and test malicious names without running destructive commands. Prefer a vetted library API. If invoking a process, use an argument-array API without a shell, fixed executable and validated options/paths. The main failure to prevent is: The Command injection implementation answers \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\' without proving no shell. The result can appear correct while least privilege limits remains unverified, leaving the exact failure named by the question undetected. Verify no shell with a focused assertion, state query, log, metric, or reproducible operational check for Command injection.',
    'common_mistake' => 'The Command injection implementation answers \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\' without proving no shell. The result can appear correct while least privilege limits remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Command injection implementation answers \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\' without proving no shell. The result can appear correct while least privilege limits remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'command',
      1 => 'injection',
      2 => 'shell',
      3 => 'library',
      4 => 'argument',
      5 => 'array',
      6 => 'option',
      7 => 'path',
      8 => 'privilege',
      9 => 'limit',
    ),
    'brief' => 'Prefer a vetted library API. If invoking a process, use an argument-array API without a shell, fixed executable and validated options/paths.',
    'definition' => 'Prefer a vetted library API. If invoking a process, use an argument-array API without a shell, fixed executable and validated options/paths. Prevent option injection, use generated filenames, least-privileged execution and resource limits, and test malicious names without running destructive commands.',
    'overview' => 
    array (
      'summary' => 'Prefer a vetted library API. If invoking a process, use an argument-array API without a shell, fixed executable and validated options/paths.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\' can violate the Command injection guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Command injection, apply it to the decision \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Command injection guarantees for \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'no shell',
        'explanation' => 'For Command injection, explain no shell with concrete evidence such as shell, library and connect that evidence to the decision \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'argument array',
        'explanation' => 'For Command injection, explain argument array with concrete evidence such as argument, array and connect that evidence to the decision \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'option/path control',
        'explanation' => 'For Command injection, explain option/path control with concrete evidence such as option, path and connect that evidence to the decision \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'least privilege limits',
        'explanation' => 'For Command injection, explain least privilege limits with concrete evidence such as privilege, limit and connect that evidence to the decision \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\', locate the first state or assumption that can violate the Command injection guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Prevent option injection, use generated filenames, least-privileged execution and resource limits, and test malicious names without running destructive commands.',
          1 => 'Treat Command injection as a contract at the boundary raised by this question: A thumbnail endpoint concatenates a filename into a shell command. What is the safer design? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Command injection from the scenario input through the decision point to the result for \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'no shell: For Command injection, explain no shell with concrete evidence such as shell, library and connect that evidence to the decision \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\'.',
          1 => 'argument array: For Command injection, explain argument array with concrete evidence such as argument, array and connect that evidence to the decision \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\'.',
          2 => 'option/path control: For Command injection, explain option/path control with concrete evidence such as option, path and connect that evidence to the decision \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\'.',
          3 => 'least privilege limits: For Command injection, explain least privilege limits with concrete evidence such as privilege, limit and connect that evidence to the decision \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\'.',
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
          0 => 'The team is implementing Command injection and must resolve this concrete requirement: A thumbnail endpoint concatenates a filename into a shell command. What is the safer design? Acceptance evidence covers no shell, argument array, option/path control, least privilege limits, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Command injection decision answers \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\'.',
          1 => 'Decision: apply the Command injection rule at the component that owns the invariant.',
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
          0 => 'The Command injection implementation answers \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\' without proving no shell. The result can appear correct while least privilege limits remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Command injection design for \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Command injection for \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify no shell with a focused assertion, state query, log, metric, or reproducible operational check for Command injection.',
          1 => 'Verify argument array with a focused assertion, state query, log, metric, or reproducible operational check for Command injection.',
          2 => 'Verify option/path control with a focused assertion, state query, log, metric, or reproducible operational check for Command injection.',
          3 => 'Verify least privilege limits with a focused assertion, state query, log, metric, or reproducible operational check for Command injection.',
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
        'title' => 'no shell',
        'description' => 'For Command injection, explain no shell with concrete evidence such as shell, library and connect that evidence to the decision \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\'.',
      ),
      1 => 
      array (
        'title' => 'argument array',
        'description' => 'For Command injection, explain argument array with concrete evidence such as argument, array and connect that evidence to the decision \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\'.',
      ),
      2 => 
      array (
        'title' => 'option/path control',
        'description' => 'For Command injection, explain option/path control with concrete evidence such as option, path and connect that evidence to the decision \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\'.',
      ),
      3 => 
      array (
        'title' => 'least privilege limits',
        'description' => 'For Command injection, explain least privilege limits with concrete evidence such as privilege, limit and connect that evidence to the decision \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Command injection decision',
      'scenario' => 'The team is implementing Command injection and must resolve this concrete requirement: A thumbnail endpoint concatenates a filename into a shell command. What is the safer design? Acceptance evidence covers no shell, argument array, option/path control, least privilege limits, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?',
      'decision' => 'Prefer a vetted library API. If invoking a process, use an argument-array API without a shell, fixed executable and validated options/paths.',
      'outcome' => 'An observable result that satisfies the Command injection guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Command injection design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Command injection worked artifact',
        'purpose' => 'Inspect how the Command injection decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Command injection decision must protect.',
        ),
        'content' => 'Decision: Command injection
Question: A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?
Required guarantee: Prefer a vetted library API. If invoking a process, use an argument-array API without a shell, fixed executable and validated options/paths.
Failure to prevent: The Command injection implementation answers \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\' without proving no shell. The result can appear correct while least privilege limits remains unverified, leaving the exact failure named by the question undetected.
Evidence: no shell; argument array; option/path control; least privilege limits',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Command injection.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Command injection guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Command injection implementation answers \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\' without proving no shell. The result can appear correct while least privilege limits remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Command injection result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Command injection and must resolve this concrete requirement: A thumbnail endpoint concatenates a filename into a shell command. What is the safer design? Acceptance evidence covers no shell, argument array, option/path control, least privilege limits, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Command injection implementation answers \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\' without proving no shell. The result can appear correct while least privilege limits remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify no shell with a focused assertion, state query, log, metric, or reproducible operational check for Command injection.',
        1 => 'Verify argument array with a focused assertion, state query, log, metric, or reproducible operational check for Command injection.',
        2 => 'Verify option/path control with a focused assertion, state query, log, metric, or reproducible operational check for Command injection.',
        3 => 'Verify least privilege limits with a focused assertion, state query, log, metric, or reproducible operational check for Command injection.',
      ),
      'verification' => 
      array (
        0 => 'Verify no shell with a focused assertion, state query, log, metric, or reproducible operational check for Command injection.',
        1 => 'Verify argument array with a focused assertion, state query, log, metric, or reproducible operational check for Command injection.',
        2 => 'Verify option/path control with a focused assertion, state query, log, metric, or reproducible operational check for Command injection.',
        3 => 'Verify least privilege limits with a focused assertion, state query, log, metric, or reproducible operational check for Command injection.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Command injection provide when answering \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\'?',
        'answer' => 'Prefer a vetted library API. If invoking a process, use an argument-array API without a shell, fixed executable and validated options/paths. Prevent option injection, use generated filenames, least-privileged execution and resource limits, and test malicious names without running destructive commands.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Command injection decisions and evidence must be traced for \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\'?',
        'answer' => 'no shell: For Command injection, explain no shell with concrete evidence such as shell, library and connect that evidence to the decision \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\'. argument array: For Command injection, explain argument array with concrete evidence such as argument, array and connect that evidence to the decision \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\'. option/path control: For Command injection, explain option/path control with concrete evidence such as option, path and connect that evidence to the decision \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\'. least privilege limits: For Command injection, explain least privilege limits with concrete evidence such as privilege, limit and connect that evidence to the decision \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Command injection to resolve \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\'?',
        'answer' => 'The team is implementing Command injection and must resolve this concrete requirement: A thumbnail endpoint concatenates a filename into a shell command. What is the safer design? Acceptance evidence covers no shell, argument array, option/path control, least privilege limits, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Command injection while answering \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\', and which evidence confirms recovery?',
        'answer' => 'The Command injection implementation answers \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\' without proving no shell. The result can appear correct while least privilege limits remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Command injection',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Command injection guarantee with the simplest alternative that could answer \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Command injection, trade off no shell against implementation complexity and the cost of proving its evidence in production for \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\'.',
          1 => 'For Command injection, trade off argument array against implementation complexity and the cost of proving its evidence in production for \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\'.',
          2 => 'For Command injection, trade off option/path control against implementation complexity and the cost of proving its evidence in production for \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\'.',
          3 => 'For Command injection, trade off least privilege limits against implementation complexity and the cost of proving its evidence in production for \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\'.',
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
        'term' => 'no shell',
        'definition' => 'For Command injection, explain no shell with concrete evidence such as shell, library and connect that evidence to the decision \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\'. Evidence vocabulary: shell, library.',
      ),
      1 => 
      array (
        'term' => 'argument array',
        'definition' => 'For Command injection, explain argument array with concrete evidence such as argument, array and connect that evidence to the decision \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\'. Evidence vocabulary: argument, array.',
      ),
      2 => 
      array (
        'term' => 'option/path control',
        'definition' => 'For Command injection, explain option/path control with concrete evidence such as option, path and connect that evidence to the decision \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\'. Evidence vocabulary: option, path.',
      ),
      3 => 
      array (
        'term' => 'least privilege limits',
        'definition' => 'For Command injection, explain least privilege limits with concrete evidence such as privilege, limit and connect that evidence to the decision \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\'. Evidence vocabulary: privilege, limit.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Command injection provide when answering \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\'?',
        'answer' => 'Prefer a vetted library API. If invoking a process, use an argument-array API without a shell, fixed executable and validated options/paths. Prevent option injection, use generated filenames, least-privileged execution and resource limits, and test malicious names without running destructive commands.',
      ),
      1 => 
      array (
        'question' => 'Which Command injection decisions and evidence must be traced for \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\'?',
        'answer' => 'no shell: For Command injection, explain no shell with concrete evidence such as shell, library and connect that evidence to the decision \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\'. argument array: For Command injection, explain argument array with concrete evidence such as argument, array and connect that evidence to the decision \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\'. option/path control: For Command injection, explain option/path control with concrete evidence such as option, path and connect that evidence to the decision \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\'. least privilege limits: For Command injection, explain least privilege limits with concrete evidence such as privilege, limit and connect that evidence to the decision \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Command injection to resolve \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\'?',
        'answer' => 'The team is implementing Command injection and must resolve this concrete requirement: A thumbnail endpoint concatenates a filename into a shell command. What is the safer design? Acceptance evidence covers no shell, argument array, option/path control, least privilege limits, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Command injection while answering \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\', and which evidence confirms recovery?',
        'answer' => 'The Command injection implementation answers \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\' without proving no shell. The result can appear correct while least privilege limits remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Command injection and must resolve this concrete requirement: A thumbnail endpoint concatenates a filename into a shell command. What is the safer design? Acceptance evidence covers no shell, argument array, option/path control, least privilege limits, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Prefer a vetted library API. If invoking a process, use an argument-array API without a shell, fixed executable and validated options/paths.',
        'constraints' => 'The Command injection implementation answers \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\' without proving no shell. The result can appear correct while least privilege limits remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Command injection implementation answers \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\' without proving no shell. The result can appear correct while least privilege limits remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Command injection guarantee no longer holds for the scenario.',
        'prevention' => 'Verify no shell with a focused assertion, state query, log, metric, or reproducible operational check for Command injection.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify least privilege limits with a focused assertion, state query, log, metric, or reproducible operational check for Command injection.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Command injection when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Command injection when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify no shell with a focused assertion, state query, log, metric, or reproducible operational check for Command injection.',
      1 => 'Verify argument array with a focused assertion, state query, log, metric, or reproducible operational check for Command injection.',
      2 => 'Verify option/path control with a focused assertion, state query, log, metric, or reproducible operational check for Command injection.',
      3 => 'Verify least privilege limits with a focused assertion, state query, log, metric, or reproducible operational check for Command injection.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'no shell',
      'description' => 'For Command injection, explain no shell with concrete evidence such as shell, library and connect that evidence to the decision \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\'.',
      'terms' => 
      array (
        0 => 'shell',
        1 => 'library',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'shell',
        ),
        1 => 
        array (
          0 => 'library',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'argument array',
      'description' => 'For Command injection, explain argument array with concrete evidence such as argument, array and connect that evidence to the decision \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\'.',
      'terms' => 
      array (
        0 => 'argument',
        1 => 'array',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'argument',
        ),
        1 => 
        array (
          0 => 'array',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'option/path control',
      'description' => 'For Command injection, explain option/path control with concrete evidence such as option, path and connect that evidence to the decision \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\'.',
      'terms' => 
      array (
        0 => 'option',
        1 => 'path',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'option',
        ),
        1 => 
        array (
          0 => 'path',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'least privilege limits',
      'description' => 'For Command injection, explain least privilege limits with concrete evidence such as privilege, limit and connect that evidence to the decision \'A thumbnail endpoint concatenates a filename into a shell command. What is the safer design?\'.',
      'terms' => 
      array (
        0 => 'privilege',
        1 => 'limit',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'privilege',
        ),
        1 => 
        array (
          0 => 'limit',
        ),
      ),
      'weight' => 1,
    ),
  ),
  'sourceKeys' => 
  array (
    0 => 'php-manual',
    1 => 'owasp-top-ten',
    2 => 'google-sre',
  ),
);
