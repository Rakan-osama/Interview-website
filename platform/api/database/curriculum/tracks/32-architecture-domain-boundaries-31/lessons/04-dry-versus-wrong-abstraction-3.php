<?php

return array (
  'legacyKey' => '31-3',
  'slug' => 'dry-versus-wrong-abstraction-3',
  'title' => 'DRY versus wrong abstraction',
  'position' => 3,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind DRY versus wrong abstraction, apply it to the decision \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Compare domain meaning and reasons to change before merging. Share stable primitives if useful while keeping independently governed rules separate, name them explicitly and test each policy.

The core idea
Refactor once a coherent abstraction emerges; avoid a boolean-flag matrix that couples unrelated lifecycles.

Treat DRY versus wrong abstraction as a contract at the boundary raised by this question: Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace DRY versus wrong abstraction from the scenario input through the decision point to the result for \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing DRY versus wrong abstraction and must resolve this concrete requirement: Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function? Acceptance evidence covers domain meaning, change reasons, small shared primitive, tests tradeoff, so the review can distinguish the intended result from a superficially successful implementation.

A defensible DRY versus wrong abstraction decision answers \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The DRY versus wrong abstraction implementation answers \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\' without proving domain meaning. The result can appear correct while tests tradeoff remains unverified, leaving the exact failure named by the question undetected.

Correct the DRY versus wrong abstraction design for \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of DRY versus wrong abstraction for \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Compare domain meaning and reasons to change before merging. Share stable primitives if useful while keeping independently governed rules separate, name them explicitly and test each policy.',
    'practical_example' => 'The team is implementing DRY versus wrong abstraction and must resolve this concrete requirement: Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function? Acceptance evidence covers domain meaning, change reasons, small shared primitive, tests tradeoff, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function? Answer requirements: address domain meaning; change reasons; small shared primitive; tests tradeoff. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Compare domain meaning and reasons to change before merging. Share stable primitives if useful while keeping independently governed rules separate, name them explicitly and test each policy. Refactor once a coherent abstraction emerges; avoid a boolean-flag matrix that couples unrelated lifecycles. Compare domain meaning and reasons to change before merging. Share stable primitives if useful while keeping independently governed rules separate, name them explicitly and test each policy. The main failure to prevent is: The DRY versus wrong abstraction implementation answers \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\' without proving domain meaning. The result can appear correct while tests tradeoff remains unverified, leaving the exact failure named by the question undetected. Verify domain meaning with a focused assertion, state query, log, metric, or reproducible operational check for DRY versus wrong abstraction.',
    'code' => NULL,
    'reference_solution' => 'Compare domain meaning and reasons to change before merging. Share stable primitives if useful while keeping independently governed rules separate, name them explicitly and test each policy. Refactor once a coherent abstraction emerges; avoid a boolean-flag matrix that couples unrelated lifecycles. Compare domain meaning and reasons to change before merging. Share stable primitives if useful while keeping independently governed rules separate, name them explicitly and test each policy. The main failure to prevent is: The DRY versus wrong abstraction implementation answers \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\' without proving domain meaning. The result can appear correct while tests tradeoff remains unverified, leaving the exact failure named by the question undetected. Verify domain meaning with a focused assertion, state query, log, metric, or reproducible operational check for DRY versus wrong abstraction.',
    'common_mistake' => 'The DRY versus wrong abstraction implementation answers \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\' without proving domain meaning. The result can appear correct while tests tradeoff remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The DRY versus wrong abstraction implementation answers \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\' without proving domain meaning. The result can appear correct while tests tradeoff remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'dry',
      1 => 'versus',
      2 => 'wrong',
      3 => 'abstraction',
      4 => 'meaning',
      5 => 'domain',
      6 => 'change',
      7 => 'lifecycle',
      8 => 'primitive',
      9 => 'stable',
      10 => 'test',
      11 => 'flag',
    ),
    'brief' => 'Compare domain meaning and reasons to change before merging. Share stable primitives if useful while keeping independently governed rules separate, name them explicitly and test each policy.',
    'definition' => 'Compare domain meaning and reasons to change before merging. Share stable primitives if useful while keeping independently governed rules separate, name them explicitly and test each policy. Refactor once a coherent abstraction emerges; avoid a boolean-flag matrix that couples unrelated lifecycles.',
    'overview' => 
    array (
      'summary' => 'Compare domain meaning and reasons to change before merging. Share stable primitives if useful while keeping independently governed rules separate, name them explicitly and test each policy.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\' can violate the DRY versus wrong abstraction guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind DRY versus wrong abstraction, apply it to the decision \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what DRY versus wrong abstraction guarantees for \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'domain meaning',
        'explanation' => 'For DRY versus wrong abstraction, explain domain meaning with concrete evidence such as meaning, domain and connect that evidence to the decision \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'change reasons',
        'explanation' => 'For DRY versus wrong abstraction, explain change reasons with concrete evidence such as change, lifecycle and connect that evidence to the decision \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'small shared primitive',
        'explanation' => 'For DRY versus wrong abstraction, explain small shared primitive with concrete evidence such as primitive, stable and connect that evidence to the decision \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'tests tradeoff',
        'explanation' => 'For DRY versus wrong abstraction, explain tests tradeoff with concrete evidence such as test, flag and connect that evidence to the decision \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\', locate the first state or assumption that can violate the DRY versus wrong abstraction guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Refactor once a coherent abstraction emerges; avoid a boolean-flag matrix that couples unrelated lifecycles.',
          1 => 'Treat DRY versus wrong abstraction as a contract at the boundary raised by this question: Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace DRY versus wrong abstraction from the scenario input through the decision point to the result for \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'domain meaning: For DRY versus wrong abstraction, explain domain meaning with concrete evidence such as meaning, domain and connect that evidence to the decision \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\'.',
          1 => 'change reasons: For DRY versus wrong abstraction, explain change reasons with concrete evidence such as change, lifecycle and connect that evidence to the decision \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\'.',
          2 => 'small shared primitive: For DRY versus wrong abstraction, explain small shared primitive with concrete evidence such as primitive, stable and connect that evidence to the decision \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\'.',
          3 => 'tests tradeoff: For DRY versus wrong abstraction, explain tests tradeoff with concrete evidence such as test, flag and connect that evidence to the decision \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\'.',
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
          0 => 'The team is implementing DRY versus wrong abstraction and must resolve this concrete requirement: Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function? Acceptance evidence covers domain meaning, change reasons, small shared primitive, tests tradeoff, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible DRY versus wrong abstraction decision answers \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\'.',
          1 => 'Decision: apply the DRY versus wrong abstraction rule at the component that owns the invariant.',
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
          0 => 'The DRY versus wrong abstraction implementation answers \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\' without proving domain meaning. The result can appear correct while tests tradeoff remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the DRY versus wrong abstraction design for \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of DRY versus wrong abstraction for \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify domain meaning with a focused assertion, state query, log, metric, or reproducible operational check for DRY versus wrong abstraction.',
          1 => 'Verify change reasons with a focused assertion, state query, log, metric, or reproducible operational check for DRY versus wrong abstraction.',
          2 => 'Verify small shared primitive with a focused assertion, state query, log, metric, or reproducible operational check for DRY versus wrong abstraction.',
          3 => 'Verify tests tradeoff with a focused assertion, state query, log, metric, or reproducible operational check for DRY versus wrong abstraction.',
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
        'title' => 'domain meaning',
        'description' => 'For DRY versus wrong abstraction, explain domain meaning with concrete evidence such as meaning, domain and connect that evidence to the decision \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\'.',
      ),
      1 => 
      array (
        'title' => 'change reasons',
        'description' => 'For DRY versus wrong abstraction, explain change reasons with concrete evidence such as change, lifecycle and connect that evidence to the decision \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\'.',
      ),
      2 => 
      array (
        'title' => 'small shared primitive',
        'description' => 'For DRY versus wrong abstraction, explain small shared primitive with concrete evidence such as primitive, stable and connect that evidence to the decision \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\'.',
      ),
      3 => 
      array (
        'title' => 'tests tradeoff',
        'description' => 'For DRY versus wrong abstraction, explain tests tradeoff with concrete evidence such as test, flag and connect that evidence to the decision \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete DRY versus wrong abstraction decision',
      'scenario' => 'The team is implementing DRY versus wrong abstraction and must resolve this concrete requirement: Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function? Acceptance evidence covers domain meaning, change reasons, small shared primitive, tests tradeoff, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?',
      'decision' => 'Compare domain meaning and reasons to change before merging. Share stable primitives if useful while keeping independently governed rules separate, name them explicitly and test each policy.',
      'outcome' => 'An observable result that satisfies the DRY versus wrong abstraction guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the DRY versus wrong abstraction design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'DRY versus wrong abstraction worked artifact',
        'purpose' => 'Inspect how the DRY versus wrong abstraction decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the DRY versus wrong abstraction decision must protect.',
        ),
        'content' => 'Decision: DRY versus wrong abstraction
Question: Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?
Required guarantee: Compare domain meaning and reasons to change before merging. Share stable primitives if useful while keeping independently governed rules separate, name them explicitly and test each policy.
Failure to prevent: The DRY versus wrong abstraction implementation answers \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\' without proving domain meaning. The result can appear correct while tests tradeoff remains unverified, leaving the exact failure named by the question undetected.
Evidence: domain meaning; change reasons; small shared primitive; tests tradeoff',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for DRY versus wrong abstraction.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the DRY versus wrong abstraction guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The DRY versus wrong abstraction implementation answers \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\' without proving domain meaning. The result can appear correct while tests tradeoff remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The DRY versus wrong abstraction result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing DRY versus wrong abstraction and must resolve this concrete requirement: Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function? Acceptance evidence covers domain meaning, change reasons, small shared primitive, tests tradeoff, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The DRY versus wrong abstraction implementation answers \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\' without proving domain meaning. The result can appear correct while tests tradeoff remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify domain meaning with a focused assertion, state query, log, metric, or reproducible operational check for DRY versus wrong abstraction.',
        1 => 'Verify change reasons with a focused assertion, state query, log, metric, or reproducible operational check for DRY versus wrong abstraction.',
        2 => 'Verify small shared primitive with a focused assertion, state query, log, metric, or reproducible operational check for DRY versus wrong abstraction.',
        3 => 'Verify tests tradeoff with a focused assertion, state query, log, metric, or reproducible operational check for DRY versus wrong abstraction.',
      ),
      'verification' => 
      array (
        0 => 'Verify domain meaning with a focused assertion, state query, log, metric, or reproducible operational check for DRY versus wrong abstraction.',
        1 => 'Verify change reasons with a focused assertion, state query, log, metric, or reproducible operational check for DRY versus wrong abstraction.',
        2 => 'Verify small shared primitive with a focused assertion, state query, log, metric, or reproducible operational check for DRY versus wrong abstraction.',
        3 => 'Verify tests tradeoff with a focused assertion, state query, log, metric, or reproducible operational check for DRY versus wrong abstraction.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does DRY versus wrong abstraction provide when answering \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\'?',
        'answer' => 'Compare domain meaning and reasons to change before merging. Share stable primitives if useful while keeping independently governed rules separate, name them explicitly and test each policy. Refactor once a coherent abstraction emerges; avoid a boolean-flag matrix that couples unrelated lifecycles.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which DRY versus wrong abstraction decisions and evidence must be traced for \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\'?',
        'answer' => 'domain meaning: For DRY versus wrong abstraction, explain domain meaning with concrete evidence such as meaning, domain and connect that evidence to the decision \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\'. change reasons: For DRY versus wrong abstraction, explain change reasons with concrete evidence such as change, lifecycle and connect that evidence to the decision \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\'. small shared primitive: For DRY versus wrong abstraction, explain small shared primitive with concrete evidence such as primitive, stable and connect that evidence to the decision \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\'. tests tradeoff: For DRY versus wrong abstraction, explain tests tradeoff with concrete evidence such as test, flag and connect that evidence to the decision \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use DRY versus wrong abstraction to resolve \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\'?',
        'answer' => 'The team is implementing DRY versus wrong abstraction and must resolve this concrete requirement: Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function? Acceptance evidence covers domain meaning, change reasons, small shared primitive, tests tradeoff, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in DRY versus wrong abstraction while answering \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\', and which evidence confirms recovery?',
        'answer' => 'The DRY versus wrong abstraction implementation answers \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\' without proving domain meaning. The result can appear correct while tests tradeoff remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for DRY versus wrong abstraction',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the DRY versus wrong abstraction guarantee with the simplest alternative that could answer \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For DRY versus wrong abstraction, trade off domain meaning against implementation complexity and the cost of proving its evidence in production for \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\'.',
          1 => 'For DRY versus wrong abstraction, trade off change reasons against implementation complexity and the cost of proving its evidence in production for \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\'.',
          2 => 'For DRY versus wrong abstraction, trade off small shared primitive against implementation complexity and the cost of proving its evidence in production for \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\'.',
          3 => 'For DRY versus wrong abstraction, trade off tests tradeoff against implementation complexity and the cost of proving its evidence in production for \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\'.',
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
        'term' => 'domain meaning',
        'definition' => 'For DRY versus wrong abstraction, explain domain meaning with concrete evidence such as meaning, domain and connect that evidence to the decision \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\'. Evidence vocabulary: meaning, domain.',
      ),
      1 => 
      array (
        'term' => 'change reasons',
        'definition' => 'For DRY versus wrong abstraction, explain change reasons with concrete evidence such as change, lifecycle and connect that evidence to the decision \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\'. Evidence vocabulary: change, lifecycle.',
      ),
      2 => 
      array (
        'term' => 'small shared primitive',
        'definition' => 'For DRY versus wrong abstraction, explain small shared primitive with concrete evidence such as primitive, stable and connect that evidence to the decision \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\'. Evidence vocabulary: primitive, stable.',
      ),
      3 => 
      array (
        'term' => 'tests tradeoff',
        'definition' => 'For DRY versus wrong abstraction, explain tests tradeoff with concrete evidence such as test, flag and connect that evidence to the decision \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\'. Evidence vocabulary: test, flag.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does DRY versus wrong abstraction provide when answering \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\'?',
        'answer' => 'Compare domain meaning and reasons to change before merging. Share stable primitives if useful while keeping independently governed rules separate, name them explicitly and test each policy. Refactor once a coherent abstraction emerges; avoid a boolean-flag matrix that couples unrelated lifecycles.',
      ),
      1 => 
      array (
        'question' => 'Which DRY versus wrong abstraction decisions and evidence must be traced for \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\'?',
        'answer' => 'domain meaning: For DRY versus wrong abstraction, explain domain meaning with concrete evidence such as meaning, domain and connect that evidence to the decision \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\'. change reasons: For DRY versus wrong abstraction, explain change reasons with concrete evidence such as change, lifecycle and connect that evidence to the decision \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\'. small shared primitive: For DRY versus wrong abstraction, explain small shared primitive with concrete evidence such as primitive, stable and connect that evidence to the decision \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\'. tests tradeoff: For DRY versus wrong abstraction, explain tests tradeoff with concrete evidence such as test, flag and connect that evidence to the decision \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use DRY versus wrong abstraction to resolve \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\'?',
        'answer' => 'The team is implementing DRY versus wrong abstraction and must resolve this concrete requirement: Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function? Acceptance evidence covers domain meaning, change reasons, small shared primitive, tests tradeoff, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in DRY versus wrong abstraction while answering \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\', and which evidence confirms recovery?',
        'answer' => 'The DRY versus wrong abstraction implementation answers \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\' without proving domain meaning. The result can appear correct while tests tradeoff remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing DRY versus wrong abstraction and must resolve this concrete requirement: Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function? Acceptance evidence covers domain meaning, change reasons, small shared primitive, tests tradeoff, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Compare domain meaning and reasons to change before merging. Share stable primitives if useful while keeping independently governed rules separate, name them explicitly and test each policy.',
        'constraints' => 'The DRY versus wrong abstraction implementation answers \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\' without proving domain meaning. The result can appear correct while tests tradeoff remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The DRY versus wrong abstraction implementation answers \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\' without proving domain meaning. The result can appear correct while tests tradeoff remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The DRY versus wrong abstraction guarantee no longer holds for the scenario.',
        'prevention' => 'Verify domain meaning with a focused assertion, state query, log, metric, or reproducible operational check for DRY versus wrong abstraction.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify tests tradeoff with a focused assertion, state query, log, metric, or reproducible operational check for DRY versus wrong abstraction.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use DRY versus wrong abstraction when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add DRY versus wrong abstraction when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify domain meaning with a focused assertion, state query, log, metric, or reproducible operational check for DRY versus wrong abstraction.',
      1 => 'Verify change reasons with a focused assertion, state query, log, metric, or reproducible operational check for DRY versus wrong abstraction.',
      2 => 'Verify small shared primitive with a focused assertion, state query, log, metric, or reproducible operational check for DRY versus wrong abstraction.',
      3 => 'Verify tests tradeoff with a focused assertion, state query, log, metric, or reproducible operational check for DRY versus wrong abstraction.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'domain meaning',
      'description' => 'For DRY versus wrong abstraction, explain domain meaning with concrete evidence such as meaning, domain and connect that evidence to the decision \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\'.',
      'terms' => 
      array (
        0 => 'meaning',
        1 => 'domain',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'meaning',
        ),
        1 => 
        array (
          0 => 'domain',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'change reasons',
      'description' => 'For DRY versus wrong abstraction, explain change reasons with concrete evidence such as change, lifecycle and connect that evidence to the decision \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\'.',
      'terms' => 
      array (
        0 => 'change',
        1 => 'lifecycle',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'change',
        ),
        1 => 
        array (
          0 => 'lifecycle',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'small shared primitive',
      'description' => 'For DRY versus wrong abstraction, explain small shared primitive with concrete evidence such as primitive, stable and connect that evidence to the decision \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\'.',
      'terms' => 
      array (
        0 => 'primitive',
        1 => 'stable',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'primitive',
        ),
        1 => 
        array (
          0 => 'stable',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'tests tradeoff',
      'description' => 'For DRY versus wrong abstraction, explain tests tradeoff with concrete evidence such as test, flag and connect that evidence to the decision \'Two tax rules look similar but change for different regulatory reasons. Should they be merged into one configurable function?\'.',
      'terms' => 
      array (
        0 => 'test',
        1 => 'flag',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'test',
        ),
        1 => 
        array (
          0 => 'flag',
        ),
      ),
      'weight' => 1,
    ),
  ),
  'sourceKeys' => 
  array (
    0 => 'google-sre',
    1 => 'git-book',
    2 => 'github-actions',
  ),
);
