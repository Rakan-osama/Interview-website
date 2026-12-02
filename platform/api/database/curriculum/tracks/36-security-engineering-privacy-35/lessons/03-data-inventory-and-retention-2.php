<?php

return array (
  'legacyKey' => '35-2',
  'slug' => 'data-inventory-and-retention-2',
  'title' => 'Data inventory and retention',
  'position' => 2,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Data inventory and retention, apply it to the decision \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Inventory purpose, fields, owner, access, retention and deletion/anonymization path for each dataset. Minimize PII and secrets, restrict audit integrity/access and include replicas/search/backups in lifecycle planning.

The core idea
Validate requirements with the appropriate domain owners and test cleanup/export paths rather than inventing universal legal durations.

Treat Data inventory and retention as a contract at the boundary raised by this question: Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Data inventory and retention from the scenario input through the decision point to the result for \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing Data inventory and retention and must resolve this concrete requirement: Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset. Acceptance evidence covers purpose inventory, minimization, copy lifecycle, requirements tests, so the review can distinguish the intended result from a superficially successful implementation.

A defensible Data inventory and retention decision answers \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The Data inventory and retention implementation answers \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\' without proving purpose inventory. The result can appear correct while requirements tests remains unverified, leaving the exact failure named by the question undetected.

Correct the Data inventory and retention design for \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Data inventory and retention for \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Inventory purpose, fields, owner, access, retention and deletion/anonymization path for each dataset. Minimize PII and secrets, restrict audit integrity/access and include replicas/search/backups in lifecycle planning.',
    'practical_example' => 'The team is implementing Data inventory and retention and must resolve this concrete requirement: Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset. Acceptance evidence covers purpose inventory, minimization, copy lifecycle, requirements tests, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset. Answer requirements: address purpose inventory; minimization; copy lifecycle; requirements tests. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Inventory purpose, fields, owner, access, retention and deletion/anonymization path for each dataset. Minimize PII and secrets, restrict audit integrity/access and include replicas/search/backups in lifecycle planning. Validate requirements with the appropriate domain owners and test cleanup/export paths rather than inventing universal legal durations. Inventory purpose, fields, owner, access, retention and deletion/anonymization path for each dataset. Minimize PII and secrets, restrict audit integrity/access and include replicas/search/backups in lifecycle planning. The main failure to prevent is: The Data inventory and retention implementation answers \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\' without proving purpose inventory. The result can appear correct while requirements tests remains unverified, leaving the exact failure named by the question undetected. Verify purpose inventory with a focused assertion, state query, log, metric, or reproducible operational check for Data inventory and retention.',
    'code' => NULL,
    'reference_solution' => 'Inventory purpose, fields, owner, access, retention and deletion/anonymization path for each dataset. Minimize PII and secrets, restrict audit integrity/access and include replicas/search/backups in lifecycle planning. Validate requirements with the appropriate domain owners and test cleanup/export paths rather than inventing universal legal durations. Inventory purpose, fields, owner, access, retention and deletion/anonymization path for each dataset. Minimize PII and secrets, restrict audit integrity/access and include replicas/search/backups in lifecycle planning. The main failure to prevent is: The Data inventory and retention implementation answers \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\' without proving purpose inventory. The result can appear correct while requirements tests remains unverified, leaving the exact failure named by the question undetected. Verify purpose inventory with a focused assertion, state query, log, metric, or reproducible operational check for Data inventory and retention.',
    'common_mistake' => 'The Data inventory and retention implementation answers \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\' without proving purpose inventory. The result can appear correct while requirements tests remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The Data inventory and retention implementation answers \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\' without proving purpose inventory. The result can appear correct while requirements tests remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'data',
      1 => 'inventory',
      2 => 'and',
      3 => 'retention',
      4 => 'purpose',
      5 => 'minimiz',
      6 => 'redact',
      7 => 'backup',
      8 => 'replica',
      9 => 'test',
      10 => 'requirement',
    ),
    'brief' => 'Inventory purpose, fields, owner, access, retention and deletion/anonymization path for each dataset. Minimize PII and secrets, restrict audit integrity/access and include replicas/search/backups in lifecycle planning.',
    'definition' => 'Inventory purpose, fields, owner, access, retention and deletion/anonymization path for each dataset. Minimize PII and secrets, restrict audit integrity/access and include replicas/search/backups in lifecycle planning. Validate requirements with the appropriate domain owners and test cleanup/export paths rather than inventing universal legal durations.',
    'overview' => 
    array (
      'summary' => 'Inventory purpose, fields, owner, access, retention and deletion/anonymization path for each dataset. Minimize PII and secrets, restrict audit integrity/access and include replicas/search/backups in lifecycle planning.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\' can violate the Data inventory and retention guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Data inventory and retention, apply it to the decision \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Data inventory and retention guarantees for \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'purpose inventory',
        'explanation' => 'For Data inventory and retention, explain purpose inventory with concrete evidence such as purpose, inventory and connect that evidence to the decision \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'minimization',
        'explanation' => 'For Data inventory and retention, explain minimization with concrete evidence such as minimiz, redact and connect that evidence to the decision \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'copy lifecycle',
        'explanation' => 'For Data inventory and retention, explain copy lifecycle with concrete evidence such as backup, replica and connect that evidence to the decision \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'requirements tests',
        'explanation' => 'For Data inventory and retention, explain requirements tests with concrete evidence such as test, requirement and connect that evidence to the decision \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\', locate the first state or assumption that can violate the Data inventory and retention guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Validate requirements with the appropriate domain owners and test cleanup/export paths rather than inventing universal legal durations.',
          1 => 'Treat Data inventory and retention as a contract at the boundary raised by this question: Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Data inventory and retention from the scenario input through the decision point to the result for \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'purpose inventory: For Data inventory and retention, explain purpose inventory with concrete evidence such as purpose, inventory and connect that evidence to the decision \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\'.',
          1 => 'minimization: For Data inventory and retention, explain minimization with concrete evidence such as minimiz, redact and connect that evidence to the decision \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\'.',
          2 => 'copy lifecycle: For Data inventory and retention, explain copy lifecycle with concrete evidence such as backup, replica and connect that evidence to the decision \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\'.',
          3 => 'requirements tests: For Data inventory and retention, explain requirements tests with concrete evidence such as test, requirement and connect that evidence to the decision \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\'.',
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
          0 => 'The team is implementing Data inventory and retention and must resolve this concrete requirement: Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset. Acceptance evidence covers purpose inventory, minimization, copy lifecycle, requirements tests, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible Data inventory and retention decision answers \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\'.',
          1 => 'Decision: apply the Data inventory and retention rule at the component that owns the invariant.',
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
          0 => 'The Data inventory and retention implementation answers \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\' without proving purpose inventory. The result can appear correct while requirements tests remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the Data inventory and retention design for \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Data inventory and retention for \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify purpose inventory with a focused assertion, state query, log, metric, or reproducible operational check for Data inventory and retention.',
          1 => 'Verify minimization with a focused assertion, state query, log, metric, or reproducible operational check for Data inventory and retention.',
          2 => 'Verify copy lifecycle with a focused assertion, state query, log, metric, or reproducible operational check for Data inventory and retention.',
          3 => 'Verify requirements tests with a focused assertion, state query, log, metric, or reproducible operational check for Data inventory and retention.',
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
        'title' => 'purpose inventory',
        'description' => 'For Data inventory and retention, explain purpose inventory with concrete evidence such as purpose, inventory and connect that evidence to the decision \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\'.',
      ),
      1 => 
      array (
        'title' => 'minimization',
        'description' => 'For Data inventory and retention, explain minimization with concrete evidence such as minimiz, redact and connect that evidence to the decision \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\'.',
      ),
      2 => 
      array (
        'title' => 'copy lifecycle',
        'description' => 'For Data inventory and retention, explain copy lifecycle with concrete evidence such as backup, replica and connect that evidence to the decision \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\'.',
      ),
      3 => 
      array (
        'title' => 'requirements tests',
        'description' => 'For Data inventory and retention, explain requirements tests with concrete evidence such as test, requirement and connect that evidence to the decision \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Data inventory and retention decision',
      'scenario' => 'The team is implementing Data inventory and retention and must resolve this concrete requirement: Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset. Acceptance evidence covers purpose inventory, minimization, copy lifecycle, requirements tests, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.',
      'decision' => 'Inventory purpose, fields, owner, access, retention and deletion/anonymization path for each dataset. Minimize PII and secrets, restrict audit integrity/access and include replicas/search/backups in lifecycle planning.',
      'outcome' => 'An observable result that satisfies the Data inventory and retention guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Data inventory and retention design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'Data inventory and retention worked artifact',
        'purpose' => 'Inspect how the Data inventory and retention decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Data inventory and retention decision must protect.',
        ),
        'content' => 'Decision: Data inventory and retention
Question: Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.
Required guarantee: Inventory purpose, fields, owner, access, retention and deletion/anonymization path for each dataset. Minimize PII and secrets, restrict audit integrity/access and include replicas/search/backups in lifecycle planning.
Failure to prevent: The Data inventory and retention implementation answers \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\' without proving purpose inventory. The result can appear correct while requirements tests remains unverified, leaving the exact failure named by the question undetected.
Evidence: purpose inventory; minimization; copy lifecycle; requirements tests',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Data inventory and retention.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Data inventory and retention guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The Data inventory and retention implementation answers \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\' without proving purpose inventory. The result can appear correct while requirements tests remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The Data inventory and retention result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing Data inventory and retention and must resolve this concrete requirement: Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset. Acceptance evidence covers purpose inventory, minimization, copy lifecycle, requirements tests, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The Data inventory and retention implementation answers \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\' without proving purpose inventory. The result can appear correct while requirements tests remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify purpose inventory with a focused assertion, state query, log, metric, or reproducible operational check for Data inventory and retention.',
        1 => 'Verify minimization with a focused assertion, state query, log, metric, or reproducible operational check for Data inventory and retention.',
        2 => 'Verify copy lifecycle with a focused assertion, state query, log, metric, or reproducible operational check for Data inventory and retention.',
        3 => 'Verify requirements tests with a focused assertion, state query, log, metric, or reproducible operational check for Data inventory and retention.',
      ),
      'verification' => 
      array (
        0 => 'Verify purpose inventory with a focused assertion, state query, log, metric, or reproducible operational check for Data inventory and retention.',
        1 => 'Verify minimization with a focused assertion, state query, log, metric, or reproducible operational check for Data inventory and retention.',
        2 => 'Verify copy lifecycle with a focused assertion, state query, log, metric, or reproducible operational check for Data inventory and retention.',
        3 => 'Verify requirements tests with a focused assertion, state query, log, metric, or reproducible operational check for Data inventory and retention.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Data inventory and retention provide when answering \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\'?',
        'answer' => 'Inventory purpose, fields, owner, access, retention and deletion/anonymization path for each dataset. Minimize PII and secrets, restrict audit integrity/access and include replicas/search/backups in lifecycle planning. Validate requirements with the appropriate domain owners and test cleanup/export paths rather than inventing universal legal durations.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Data inventory and retention decisions and evidence must be traced for \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\'?',
        'answer' => 'purpose inventory: For Data inventory and retention, explain purpose inventory with concrete evidence such as purpose, inventory and connect that evidence to the decision \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\'. minimization: For Data inventory and retention, explain minimization with concrete evidence such as minimiz, redact and connect that evidence to the decision \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\'. copy lifecycle: For Data inventory and retention, explain copy lifecycle with concrete evidence such as backup, replica and connect that evidence to the decision \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\'. requirements tests: For Data inventory and retention, explain requirements tests with concrete evidence such as test, requirement and connect that evidence to the decision \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Data inventory and retention to resolve \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\'?',
        'answer' => 'The team is implementing Data inventory and retention and must resolve this concrete requirement: Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset. Acceptance evidence covers purpose inventory, minimization, copy lifecycle, requirements tests, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Data inventory and retention while answering \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\', and which evidence confirms recovery?',
        'answer' => 'The Data inventory and retention implementation answers \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\' without proving purpose inventory. The result can appear correct while requirements tests remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Data inventory and retention',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Data inventory and retention guarantee with the simplest alternative that could answer \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Data inventory and retention, trade off purpose inventory against implementation complexity and the cost of proving its evidence in production for \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\'.',
          1 => 'For Data inventory and retention, trade off minimization against implementation complexity and the cost of proving its evidence in production for \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\'.',
          2 => 'For Data inventory and retention, trade off copy lifecycle against implementation complexity and the cost of proving its evidence in production for \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\'.',
          3 => 'For Data inventory and retention, trade off requirements tests against implementation complexity and the cost of proving its evidence in production for \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\'.',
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
        'term' => 'purpose inventory',
        'definition' => 'For Data inventory and retention, explain purpose inventory with concrete evidence such as purpose, inventory and connect that evidence to the decision \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\'. Evidence vocabulary: purpose, inventory.',
      ),
      1 => 
      array (
        'term' => 'minimization',
        'definition' => 'For Data inventory and retention, explain minimization with concrete evidence such as minimiz, redact and connect that evidence to the decision \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\'. Evidence vocabulary: minimiz, redact.',
      ),
      2 => 
      array (
        'term' => 'copy lifecycle',
        'definition' => 'For Data inventory and retention, explain copy lifecycle with concrete evidence such as backup, replica and connect that evidence to the decision \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\'. Evidence vocabulary: backup, replica.',
      ),
      3 => 
      array (
        'term' => 'requirements tests',
        'definition' => 'For Data inventory and retention, explain requirements tests with concrete evidence such as test, requirement and connect that evidence to the decision \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\'. Evidence vocabulary: test, requirement.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Data inventory and retention provide when answering \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\'?',
        'answer' => 'Inventory purpose, fields, owner, access, retention and deletion/anonymization path for each dataset. Minimize PII and secrets, restrict audit integrity/access and include replicas/search/backups in lifecycle planning. Validate requirements with the appropriate domain owners and test cleanup/export paths rather than inventing universal legal durations.',
      ),
      1 => 
      array (
        'question' => 'Which Data inventory and retention decisions and evidence must be traced for \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\'?',
        'answer' => 'purpose inventory: For Data inventory and retention, explain purpose inventory with concrete evidence such as purpose, inventory and connect that evidence to the decision \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\'. minimization: For Data inventory and retention, explain minimization with concrete evidence such as minimiz, redact and connect that evidence to the decision \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\'. copy lifecycle: For Data inventory and retention, explain copy lifecycle with concrete evidence such as backup, replica and connect that evidence to the decision \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\'. requirements tests: For Data inventory and retention, explain requirements tests with concrete evidence such as test, requirement and connect that evidence to the decision \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Data inventory and retention to resolve \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\'?',
        'answer' => 'The team is implementing Data inventory and retention and must resolve this concrete requirement: Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset. Acceptance evidence covers purpose inventory, minimization, copy lifecycle, requirements tests, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Data inventory and retention while answering \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\', and which evidence confirms recovery?',
        'answer' => 'The Data inventory and retention implementation answers \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\' without proving purpose inventory. The result can appear correct while requirements tests remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing Data inventory and retention and must resolve this concrete requirement: Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset. Acceptance evidence covers purpose inventory, minimization, copy lifecycle, requirements tests, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Inventory purpose, fields, owner, access, retention and deletion/anonymization path for each dataset. Minimize PII and secrets, restrict audit integrity/access and include replicas/search/backups in lifecycle planning.',
        'constraints' => 'The Data inventory and retention implementation answers \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\' without proving purpose inventory. The result can appear correct while requirements tests remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The Data inventory and retention implementation answers \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\' without proving purpose inventory. The result can appear correct while requirements tests remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The Data inventory and retention guarantee no longer holds for the scenario.',
        'prevention' => 'Verify purpose inventory with a focused assertion, state query, log, metric, or reproducible operational check for Data inventory and retention.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify requirements tests with a focused assertion, state query, log, metric, or reproducible operational check for Data inventory and retention.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Data inventory and retention when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Data inventory and retention when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify purpose inventory with a focused assertion, state query, log, metric, or reproducible operational check for Data inventory and retention.',
      1 => 'Verify minimization with a focused assertion, state query, log, metric, or reproducible operational check for Data inventory and retention.',
      2 => 'Verify copy lifecycle with a focused assertion, state query, log, metric, or reproducible operational check for Data inventory and retention.',
      3 => 'Verify requirements tests with a focused assertion, state query, log, metric, or reproducible operational check for Data inventory and retention.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'purpose inventory',
      'description' => 'For Data inventory and retention, explain purpose inventory with concrete evidence such as purpose, inventory and connect that evidence to the decision \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\'.',
      'terms' => 
      array (
        0 => 'purpose',
        1 => 'inventory',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'purpose',
        ),
        1 => 
        array (
          0 => 'inventory',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'minimization',
      'description' => 'For Data inventory and retention, explain minimization with concrete evidence such as minimiz, redact and connect that evidence to the decision \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\'.',
      'terms' => 
      array (
        0 => 'minimiz',
        1 => 'redact',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'minimiz',
        ),
        1 => 
        array (
          0 => 'redact',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'copy lifecycle',
      'description' => 'For Data inventory and retention, explain copy lifecycle with concrete evidence such as backup, replica and connect that evidence to the decision \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\'.',
      'terms' => 
      array (
        0 => 'backup',
        1 => 'replica',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'backup',
        ),
        1 => 
        array (
          0 => 'replica',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'requirements tests',
      'description' => 'For Data inventory and retention, explain requirements tests with concrete evidence such as test, requirement and connect that evidence to the decision \'Design a retention policy for support logs, customer exports and financial audit records without treating them as one dataset.\'.',
      'terms' => 
      array (
        0 => 'test',
        1 => 'requirement',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'test',
        ),
        1 => 
        array (
          0 => 'requirement',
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
