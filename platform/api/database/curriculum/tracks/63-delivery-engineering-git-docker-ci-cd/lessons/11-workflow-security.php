<?php

return array (
  'legacyKey' => 'se:delivery:11',
  'slug' => 'workflow-security',
  'title' => 'Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats',
  'position' => 10,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats, apply it to the decision \'Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation.\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'CI workflows execute attacker-influenced code near source, tokens, artifacts, and deployment authority. Secure workflows minimize token permissions, pin third-party actions, separate untrusted pull requests, protect secrets, and prefer short-lived OIDC credentials.

The core idea
Workflow security treats event payloads, branch content, action code, caches, artifacts, and runners as trust boundaries.

Treat Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats as a contract at the boundary raised by this question: Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats from the scenario input through the decision point to the result for \'Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation.\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
An open-source repository accepts fork pull requests and deploys to a cloud account. A proposed workflow change prints environment values, replaces a third-party action tag, and uses `pull_request_target` while checking out the contributor branch.

A defensible Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats decision answers \'Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
Untrusted code gains a write token, secret, persistent runner, or privileged downstream artifact channel. Unexpected releases, token use, modified tags, exfiltration, or cloud actions outside the approved job.

Correct the Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats design for \'Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats for \'Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'CI workflows execute attacker-influenced code near source, tokens, artifacts, and deployment authority. Secure workflows minimize token permissions, pin third-party actions, separate untrusted pull requests, protect secrets, and prefer short-lived OIDC credentials.',
    'practical_example' => 'An open-source repository accepts fork pull requests and deploys to a cloud account. A proposed workflow change prints environment values, replaces a third-party action tag, and uses `pull_request_target` while checking out the contributor branch.',
    'interview_question' => 'Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation.',
    'model_answer' => 'CI workflows execute attacker-influenced code near source, tokens, artifacts, and deployment authority. Secure workflows minimize token permissions, pin third-party actions, separate untrusted pull requests, protect secrets, and prefer short-lived OIDC credentials. Workflow security treats event payloads, branch content, action code, caches, artifacts, and runners as trust boundaries. CI workflows execute attacker-influenced code near source, tokens, artifacts, and deployment authority. Secure workflows minimize token permissions, pin third-party actions, separate untrusted pull requests, protect secrets, and prefer short-lived OIDC credentials. The main failure to prevent is: Untrusted code gains a write token, secret, persistent runner, or privileged downstream artifact channel. Unexpected releases, token use, modified tags, exfiltration, or cloud actions outside the approved job. Verify Least privilege with a focused assertion, state query, log, metric, or reproducible operational check for Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats.',
    'code' => 'permissions:
  contents: read
  id-token: write
environment: production
steps:
  - uses: actions/checkout@<full-commit-sha>
    with: { persist-credentials: false }
  - name: Obtain short-lived cloud identity
    uses: cloud/login@<full-commit-sha>',
    'reference_solution' => 'CI workflows execute attacker-influenced code near source, tokens, artifacts, and deployment authority. Secure workflows minimize token permissions, pin third-party actions, separate untrusted pull requests, protect secrets, and prefer short-lived OIDC credentials. Workflow security treats event payloads, branch content, action code, caches, artifacts, and runners as trust boundaries. CI workflows execute attacker-influenced code near source, tokens, artifacts, and deployment authority. Secure workflows minimize token permissions, pin third-party actions, separate untrusted pull requests, protect secrets, and prefer short-lived OIDC credentials. The main failure to prevent is: Untrusted code gains a write token, secret, persistent runner, or privileged downstream artifact channel. Unexpected releases, token use, modified tags, exfiltration, or cloud actions outside the approved job. Verify Least privilege with a focused assertion, state query, log, metric, or reproducible operational check for Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats.',
    'common_mistake' => 'Untrusted code gains a write token, secret, persistent runner, or privileged downstream artifact channel. Unexpected releases, token use, modified tags, exfiltration, or cloud actions outside the approved job.',
    'pitfall' => 'Untrusted code gains a write token, secret, persistent runner, or privileged downstream artifact channel. Unexpected releases, token use, modified tags, exfiltration, or cloud actions outside the approved job.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'workflow',
      1 => 'security',
      2 => 'permissions',
      3 => 'pinned',
      4 => 'actions',
      5 => 'secrets',
      6 => 'oidc',
      7 => 'and',
      8 => 'fork',
      9 => 'threats',
      10 => 'read-only',
      11 => 'full commit SHA',
      12 => 'pin',
      13 => 'untrusted',
      14 => 'pull_request_target',
      15 => 'OIDC',
      16 => 'short-lived',
    ),
    'brief' => 'CI workflows execute attacker-influenced code near source, tokens, artifacts, and deployment authority. Secure workflows minimize token permissions, pin third-party actions, separate untrusted pull requests, protect secrets, and prefer short-lived OIDC credentials.',
    'definition' => 'CI workflows execute attacker-influenced code near source, tokens, artifacts, and deployment authority. Secure workflows minimize token permissions, pin third-party actions, separate untrusted pull requests, protect secrets, and prefer short-lived OIDC credentials. Workflow security treats event payloads, branch content, action code, caches, artifacts, and runners as trust boundaries.',
    'overview' => 
    array (
      'summary' => 'CI workflows execute attacker-influenced code near source, tokens, artifacts, and deployment authority. Secure workflows minimize token permissions, pin third-party actions, separate untrusted pull requests, protect secrets, and prefer short-lived OIDC credentials.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation.\' can violate the Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats, apply it to the decision \'Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation.\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats guarantees for \'Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation.\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'Least privilege',
        'explanation' => 'For Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats, explain Least privilege with concrete evidence such as permissions, read-only and connect that evidence to the decision \'Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'Immutable actions',
        'explanation' => 'For Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats, explain Immutable actions with concrete evidence such as full commit SHA, pin and connect that evidence to the decision \'Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'Fork isolation',
        'explanation' => 'For Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats, explain Fork isolation with concrete evidence such as untrusted, pull_request_target and connect that evidence to the decision \'Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'Short-lived identity',
        'explanation' => 'For Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats, explain Short-lived identity with concrete evidence such as OIDC, short-lived and connect that evidence to the decision \'Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation.\', locate the first state or assumption that can violate the Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Workflow security treats event payloads, branch content, action code, caches, artifacts, and runners as trust boundaries.',
          1 => 'Treat Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats as a contract at the boundary raised by this question: Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats from the scenario input through the decision point to the result for \'Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation.\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'Least privilege: For Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats, explain Least privilege with concrete evidence such as permissions, read-only and connect that evidence to the decision \'Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation.\'.',
          1 => 'Immutable actions: For Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats, explain Immutable actions with concrete evidence such as full commit SHA, pin and connect that evidence to the decision \'Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation.\'.',
          2 => 'Fork isolation: For Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats, explain Fork isolation with concrete evidence such as untrusted, pull_request_target and connect that evidence to the decision \'Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation.\'.',
          3 => 'Short-lived identity: For Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats, explain Short-lived identity with concrete evidence such as OIDC, short-lived and connect that evidence to the decision \'Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation.\'.',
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
          0 => 'An open-source repository accepts fork pull requests and deploys to a cloud account. A proposed workflow change prints environment values, replaces a third-party action tag, and uses `pull_request_target` while checking out the contributor branch.',
          1 => 'A defensible Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats decision answers \'Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation.\'.',
          1 => 'Decision: apply the Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats rule at the component that owns the invariant.',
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
          0 => 'Untrusted code gains a write token, secret, persistent runner, or privileged downstream artifact channel. Unexpected releases, token use, modified tags, exfiltration, or cloud actions outside the approved job.',
          1 => 'Correct the Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats design for \'Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats for \'Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify Least privilege with a focused assertion, state query, log, metric, or reproducible operational check for Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats.',
          1 => 'Verify Immutable actions with a focused assertion, state query, log, metric, or reproducible operational check for Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats.',
          2 => 'Verify Fork isolation with a focused assertion, state query, log, metric, or reproducible operational check for Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats.',
          3 => 'Verify Short-lived identity with a focused assertion, state query, log, metric, or reproducible operational check for Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats.',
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
        'title' => 'Least privilege',
        'description' => 'For Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats, explain Least privilege with concrete evidence such as permissions, read-only and connect that evidence to the decision \'Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation.\'.',
      ),
      1 => 
      array (
        'title' => 'Immutable actions',
        'description' => 'For Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats, explain Immutable actions with concrete evidence such as full commit SHA, pin and connect that evidence to the decision \'Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation.\'.',
      ),
      2 => 
      array (
        'title' => 'Fork isolation',
        'description' => 'For Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats, explain Fork isolation with concrete evidence such as untrusted, pull_request_target and connect that evidence to the decision \'Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation.\'.',
      ),
      3 => 
      array (
        'title' => 'Short-lived identity',
        'description' => 'For Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats, explain Short-lived identity with concrete evidence such as OIDC, short-lived and connect that evidence to the decision \'Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation.\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats decision',
      'scenario' => 'An open-source repository accepts fork pull requests and deploys to a cloud account. A proposed workflow change prints environment values, replaces a third-party action tag, and uses `pull_request_target` while checking out the contributor branch.',
      'input' => 'Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation.',
      'decision' => 'CI workflows execute attacker-influenced code near source, tokens, artifacts, and deployment authority. Secure workflows minimize token permissions, pin third-party actions, separate untrusted pull requests, protect secrets, and prefer short-lived OIDC credentials.',
      'outcome' => 'An observable result that satisfies the Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'code',
        'language' => 'text',
        'label' => 'Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats worked artifact',
        'purpose' => 'Inspect how the Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats decision must protect.',
        ),
        'content' => 'permissions:
  contents: read
  id-token: write
environment: production
steps:
  - uses: actions/checkout@<full-commit-sha>
    with: { persist-credentials: false }
  - name: Obtain short-lived cloud identity
    uses: cloud/login@<full-commit-sha>',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'Untrusted code gains a write token, secret, persistent runner, or privileged downstream artifact channel. Unexpected releases, token use, modified tags, exfiltration, or cloud actions outside the approved job.',
        'consequence' => 'The Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'An open-source repository accepts fork pull requests and deploys to a cloud account. A proposed workflow change prints environment values, replaces a third-party action tag, and uses `pull_request_target` while checking out the contributor branch.',
      ),
      'failure' => 'Untrusted code gains a write token, secret, persistent runner, or privileged downstream artifact channel. Unexpected releases, token use, modified tags, exfiltration, or cloud actions outside the approved job.',
      'monitoring' => 
      array (
        0 => 'Verify Least privilege with a focused assertion, state query, log, metric, or reproducible operational check for Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats.',
        1 => 'Verify Immutable actions with a focused assertion, state query, log, metric, or reproducible operational check for Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats.',
        2 => 'Verify Fork isolation with a focused assertion, state query, log, metric, or reproducible operational check for Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats.',
        3 => 'Verify Short-lived identity with a focused assertion, state query, log, metric, or reproducible operational check for Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats.',
      ),
      'verification' => 
      array (
        0 => 'Verify Least privilege with a focused assertion, state query, log, metric, or reproducible operational check for Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats.',
        1 => 'Verify Immutable actions with a focused assertion, state query, log, metric, or reproducible operational check for Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats.',
        2 => 'Verify Fork isolation with a focused assertion, state query, log, metric, or reproducible operational check for Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats.',
        3 => 'Verify Short-lived identity with a focused assertion, state query, log, metric, or reproducible operational check for Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats provide when answering \'Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation.\'?',
        'answer' => 'CI workflows execute attacker-influenced code near source, tokens, artifacts, and deployment authority. Secure workflows minimize token permissions, pin third-party actions, separate untrusted pull requests, protect secrets, and prefer short-lived OIDC credentials. Workflow security treats event payloads, branch content, action code, caches, artifacts, and runners as trust boundaries.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats decisions and evidence must be traced for \'Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation.\'?',
        'answer' => 'Least privilege: For Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats, explain Least privilege with concrete evidence such as permissions, read-only and connect that evidence to the decision \'Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation.\'. Immutable actions: For Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats, explain Immutable actions with concrete evidence such as full commit SHA, pin and connect that evidence to the decision \'Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation.\'. Fork isolation: For Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats, explain Fork isolation with concrete evidence such as untrusted, pull_request_target and connect that evidence to the decision \'Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation.\'. Short-lived identity: For Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats, explain Short-lived identity with concrete evidence such as OIDC, short-lived and connect that evidence to the decision \'Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation.\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats to resolve \'Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation.\'?',
        'answer' => 'An open-source repository accepts fork pull requests and deploys to a cloud account. A proposed workflow change prints environment values, replaces a third-party action tag, and uses `pull_request_target` while checking out the contributor branch. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats while answering \'Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation.\', and which evidence confirms recovery?',
        'answer' => 'Untrusted code gains a write token, secret, persistent runner, or privileged downstream artifact channel. Unexpected releases, token use, modified tags, exfiltration, or cloud actions outside the approved job. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats guarantee with the simplest alternative that could answer \'Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation.\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats, trade off Least privilege against implementation complexity and the cost of proving its evidence in production for \'Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation.\'.',
          1 => 'For Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats, trade off Immutable actions against implementation complexity and the cost of proving its evidence in production for \'Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation.\'.',
          2 => 'For Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats, trade off Fork isolation against implementation complexity and the cost of proving its evidence in production for \'Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation.\'.',
          3 => 'For Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats, trade off Short-lived identity against implementation complexity and the cost of proving its evidence in production for \'Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation.\'.',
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
        'term' => 'Least privilege',
        'definition' => 'For Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats, explain Least privilege with concrete evidence such as permissions, read-only and connect that evidence to the decision \'Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation.\'. Evidence vocabulary: permissions, read-only.',
      ),
      1 => 
      array (
        'term' => 'Immutable actions',
        'definition' => 'For Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats, explain Immutable actions with concrete evidence such as full commit SHA, pin and connect that evidence to the decision \'Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation.\'. Evidence vocabulary: full commit SHA, pin.',
      ),
      2 => 
      array (
        'term' => 'Fork isolation',
        'definition' => 'For Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats, explain Fork isolation with concrete evidence such as untrusted, pull_request_target and connect that evidence to the decision \'Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation.\'. Evidence vocabulary: untrusted, pull_request_target.',
      ),
      3 => 
      array (
        'term' => 'Short-lived identity',
        'definition' => 'For Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats, explain Short-lived identity with concrete evidence such as OIDC, short-lived and connect that evidence to the decision \'Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation.\'. Evidence vocabulary: OIDC, short-lived.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats provide when answering \'Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation.\'?',
        'answer' => 'CI workflows execute attacker-influenced code near source, tokens, artifacts, and deployment authority. Secure workflows minimize token permissions, pin third-party actions, separate untrusted pull requests, protect secrets, and prefer short-lived OIDC credentials. Workflow security treats event payloads, branch content, action code, caches, artifacts, and runners as trust boundaries.',
      ),
      1 => 
      array (
        'question' => 'Which Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats decisions and evidence must be traced for \'Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation.\'?',
        'answer' => 'Least privilege: For Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats, explain Least privilege with concrete evidence such as permissions, read-only and connect that evidence to the decision \'Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation.\'. Immutable actions: For Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats, explain Immutable actions with concrete evidence such as full commit SHA, pin and connect that evidence to the decision \'Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation.\'. Fork isolation: For Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats, explain Fork isolation with concrete evidence such as untrusted, pull_request_target and connect that evidence to the decision \'Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation.\'. Short-lived identity: For Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats, explain Short-lived identity with concrete evidence such as OIDC, short-lived and connect that evidence to the decision \'Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation.\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats to resolve \'Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation.\'?',
        'answer' => 'An open-source repository accepts fork pull requests and deploys to a cloud account. A proposed workflow change prints environment values, replaces a third-party action tag, and uses `pull_request_target` while checking out the contributor branch. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats while answering \'Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation.\', and which evidence confirms recovery?',
        'answer' => 'Untrusted code gains a write token, secret, persistent runner, or privileged downstream artifact channel. Unexpected releases, token use, modified tags, exfiltration, or cloud actions outside the approved job. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'An open-source repository accepts fork pull requests and deploys to a cloud account. A proposed workflow change prints environment values, replaces a third-party action tag, and uses `pull_request_target` while checking out the contributor branch.',
        'decision' => 'CI workflows execute attacker-influenced code near source, tokens, artifacts, and deployment authority. Secure workflows minimize token permissions, pin third-party actions, separate untrusted pull requests, protect secrets, and prefer short-lived OIDC credentials.',
        'constraints' => 'Untrusted code gains a write token, secret, persistent runner, or privileged downstream artifact channel. Unexpected releases, token use, modified tags, exfiltration, or cloud actions outside the approved job.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'Untrusted code gains a write token, secret, persistent runner, or privileged downstream artifact channel. Unexpected releases, token use, modified tags, exfiltration, or cloud actions outside the approved job.',
        'symptom' => 'The Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats guarantee no longer holds for the scenario.',
        'prevention' => 'Verify Least privilege with a focused assertion, state query, log, metric, or reproducible operational check for Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify Short-lived identity with a focused assertion, state query, log, metric, or reproducible operational check for Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify Least privilege with a focused assertion, state query, log, metric, or reproducible operational check for Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats.',
      1 => 'Verify Immutable actions with a focused assertion, state query, log, metric, or reproducible operational check for Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats.',
      2 => 'Verify Fork isolation with a focused assertion, state query, log, metric, or reproducible operational check for Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats.',
      3 => 'Verify Short-lived identity with a focused assertion, state query, log, metric, or reproducible operational check for Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats.',
    ),
    'codeExamples' => 
    array (
      0 => 
      array (
        'language' => 'text',
        'label' => 'Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats example',
        'code' => 'permissions:
  contents: read
  id-token: write
environment: production
steps:
  - uses: actions/checkout@<full-commit-sha>
    with: { persist-credentials: false }
  - name: Obtain short-lived cloud identity
    uses: cloud/login@<full-commit-sha>',
        'walkthrough' => 'Locate the input. Trace the decision. Verify the result.',
        'expectedResult' => 'The example preserves the Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats guarantee.',
      ),
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'Least privilege',
      'description' => 'For Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats, explain Least privilege with concrete evidence such as permissions, read-only and connect that evidence to the decision \'Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation.\'.',
      'terms' => 
      array (
        0 => 'permissions',
        1 => 'read-only',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'permissions',
          1 => 'read-only',
        ),
      ),
      'weight' => 25,
    ),
    1 => 
    array (
      'label' => 'Immutable actions',
      'description' => 'For Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats, explain Immutable actions with concrete evidence such as full commit SHA, pin and connect that evidence to the decision \'Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation.\'.',
      'terms' => 
      array (
        0 => 'full commit SHA',
        1 => 'pin',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'full commit SHA',
          1 => 'pin',
        ),
      ),
      'weight' => 25,
    ),
    2 => 
    array (
      'label' => 'Fork isolation',
      'description' => 'For Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats, explain Fork isolation with concrete evidence such as untrusted, pull_request_target and connect that evidence to the decision \'Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation.\'.',
      'terms' => 
      array (
        0 => 'untrusted',
        1 => 'pull_request_target',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'untrusted',
          1 => 'pull_request_target',
        ),
      ),
      'weight' => 25,
    ),
    3 => 
    array (
      'label' => 'Short-lived identity',
      'description' => 'For Workflow Security: Permissions, Pinned Actions, Secrets, OIDC, and Fork Threats, explain Short-lived identity with concrete evidence such as OIDC, short-lived and connect that evidence to the decision \'Threat-model this workflow and redesign it. Cover event choice, untrusted checkout, token permissions, action pinning, secret availability, artifact poisoning, environment approval, OIDC claims, and runner isolation.\'.',
      'terms' => 
      array (
        0 => 'OIDC',
        1 => 'short-lived',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'OIDC',
          1 => 'short-lived',
        ),
      ),
      'weight' => 25,
    ),
  ),
  'sourceKeys' => 
  array (
    0 => 'owasp-top-ten',
    1 => 'github-actions-security',
    2 => 'oauth-bcp',
    3 => 'postgresql-docs',
    4 => 'owasp-secrets',
  ),
);
