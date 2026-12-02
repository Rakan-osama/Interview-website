<?php

return array (
  'legacyKey' => 'se:delivery:6',
  'slug' => 'compose-service-topology',
  'title' => 'Docker Compose Networks, Volumes, and Service Dependencies',
  'position' => 5,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind Docker Compose Networks, Volumes, and Service Dependencies, apply it to the decision \'Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior.\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Compose defines a reproducible multi-service environment with DNS-based service discovery, explicit networks, durable named volumes, health-aware dependencies, and role-specific commands. It models topology but does not replace application-level retries or migrations.

The core idea
Services join project networks and resolve one another by service name.

Treat Docker Compose Networks, Volumes, and Service Dependencies as a contract at the boundary raised by this question: Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace Docker Compose Networks, Volumes, and Service Dependencies from the scenario input through the decision point to the result for \'Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior.\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
New developers run six manual commands for PHP, Nginx, MariaDB, Redis, a queue worker, and a scheduler. Startup races cause connection errors, database data disappears on rebuild, and every service can reach every other service.

A defensible Docker Compose Networks, Volumes, and Service Dependencies decision answers \'Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The database is running but not ready, or a service name is replaced with localhost inside a container. Intermittent connection refusal and workers that never reach MariaDB or Redis.

Correct the Docker Compose Networks, Volumes, and Service Dependencies design for \'Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of Docker Compose Networks, Volumes, and Service Dependencies for \'Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Compose defines a reproducible multi-service environment with DNS-based service discovery, explicit networks, durable named volumes, health-aware dependencies, and role-specific commands. It models topology but does not replace application-level retries or migrations.',
    'practical_example' => 'New developers run six manual commands for PHP, Nginx, MariaDB, Redis, a queue worker, and a scheduler. Startup races cause connection errors, database data disappears on rebuild, and every service can reach every other service.',
    'interview_question' => 'Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior.',
    'model_answer' => 'Compose defines a reproducible multi-service environment with DNS-based service discovery, explicit networks, durable named volumes, health-aware dependencies, and role-specific commands. It models topology but does not replace application-level retries or migrations. Services join project networks and resolve one another by service name. Compose defines a reproducible multi-service environment with DNS-based service discovery, explicit networks, durable named volumes, health-aware dependencies, and role-specific commands. It models topology but does not replace application-level retries or migrations. The main failure to prevent is: The database is running but not ready, or a service name is replaced with localhost inside a container. Intermittent connection refusal and workers that never reach MariaDB or Redis. Verify Service discovery with a focused assertion, state query, log, metric, or reproducible operational check for Docker Compose Networks, Volumes, and Service Dependencies.',
    'code' => 'services:
  app:
    build: .
    depends_on:
      db: { condition: service_healthy }
      redis: { condition: service_healthy }
  worker:
    image: backend-lab:local
    command: php artisan queue:work --tries=3
  db:
    image: mariadb:11
    volumes: [db-data:/var/lib/mysql]
volumes:
  db-data:',
    'reference_solution' => 'Compose defines a reproducible multi-service environment with DNS-based service discovery, explicit networks, durable named volumes, health-aware dependencies, and role-specific commands. It models topology but does not replace application-level retries or migrations. Services join project networks and resolve one another by service name. Compose defines a reproducible multi-service environment with DNS-based service discovery, explicit networks, durable named volumes, health-aware dependencies, and role-specific commands. It models topology but does not replace application-level retries or migrations. The main failure to prevent is: The database is running but not ready, or a service name is replaced with localhost inside a container. Intermittent connection refusal and workers that never reach MariaDB or Redis. Verify Service discovery with a focused assertion, state query, log, metric, or reproducible operational check for Docker Compose Networks, Volumes, and Service Dependencies.',
    'common_mistake' => 'The database is running but not ready, or a service name is replaced with localhost inside a container. Intermittent connection refusal and workers that never reach MariaDB or Redis.',
    'pitfall' => 'The database is running but not ready, or a service name is replaced with localhost inside a container. Intermittent connection refusal and workers that never reach MariaDB or Redis.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'docker',
      1 => 'compose',
      2 => 'networks',
      3 => 'volumes',
      4 => 'and',
      5 => 'service',
      6 => 'dependencies',
      7 => 'service name',
      8 => 'DNS',
      9 => 'named volume',
      10 => 'persistent',
      11 => 'health check',
      12 => 'depends_on',
      13 => 'worker',
      14 => 'scheduler',
    ),
    'brief' => 'Compose defines a reproducible multi-service environment with DNS-based service discovery, explicit networks, durable named volumes, health-aware dependencies, and role-specific commands. It models topology but does not replace application-level retries or migrations.',
    'definition' => 'Compose defines a reproducible multi-service environment with DNS-based service discovery, explicit networks, durable named volumes, health-aware dependencies, and role-specific commands. It models topology but does not replace application-level retries or migrations. Services join project networks and resolve one another by service name.',
    'overview' => 
    array (
      'summary' => 'Compose defines a reproducible multi-service environment with DNS-based service discovery, explicit networks, durable named volumes, health-aware dependencies, and role-specific commands. It models topology but does not replace application-level retries or migrations.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior.\' can violate the Docker Compose Networks, Volumes, and Service Dependencies guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind Docker Compose Networks, Volumes, and Service Dependencies, apply it to the decision \'Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior.\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what Docker Compose Networks, Volumes, and Service Dependencies guarantees for \'Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior.\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'Service discovery',
        'explanation' => 'For Docker Compose Networks, Volumes, and Service Dependencies, explain Service discovery with concrete evidence such as service name, DNS and connect that evidence to the decision \'Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'Durable state',
        'explanation' => 'For Docker Compose Networks, Volumes, and Service Dependencies, explain Durable state with concrete evidence such as named volume, persistent and connect that evidence to the decision \'Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'Health dependency',
        'explanation' => 'For Docker Compose Networks, Volumes, and Service Dependencies, explain Health dependency with concrete evidence such as health check, depends_on and connect that evidence to the decision \'Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'Independent roles',
        'explanation' => 'For Docker Compose Networks, Volumes, and Service Dependencies, explain Independent roles with concrete evidence such as worker, scheduler and connect that evidence to the decision \'Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior.\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior.\', locate the first state or assumption that can violate the Docker Compose Networks, Volumes, and Service Dependencies guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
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
          0 => 'Services join project networks and resolve one another by service name.',
          1 => 'Treat Docker Compose Networks, Volumes, and Service Dependencies as a contract at the boundary raised by this question: Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior. The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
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
          0 => 'Trace Docker Compose Networks, Volumes, and Service Dependencies from the scenario input through the decision point to the result for \'Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior.\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'Service discovery: For Docker Compose Networks, Volumes, and Service Dependencies, explain Service discovery with concrete evidence such as service name, DNS and connect that evidence to the decision \'Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior.\'.',
          1 => 'Durable state: For Docker Compose Networks, Volumes, and Service Dependencies, explain Durable state with concrete evidence such as named volume, persistent and connect that evidence to the decision \'Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior.\'.',
          2 => 'Health dependency: For Docker Compose Networks, Volumes, and Service Dependencies, explain Health dependency with concrete evidence such as health check, depends_on and connect that evidence to the decision \'Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior.\'.',
          3 => 'Independent roles: For Docker Compose Networks, Volumes, and Service Dependencies, explain Independent roles with concrete evidence such as worker, scheduler and connect that evidence to the decision \'Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior.\'.',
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
          0 => 'New developers run six manual commands for PHP, Nginx, MariaDB, Redis, a queue worker, and a scheduler. Startup races cause connection errors, database data disappears on rebuild, and every service can reach every other service.',
          1 => 'A defensible Docker Compose Networks, Volumes, and Service Dependencies decision answers \'Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior.\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior.\'.',
          1 => 'Decision: apply the Docker Compose Networks, Volumes, and Service Dependencies rule at the component that owns the invariant.',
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
          0 => 'The database is running but not ready, or a service name is replaced with localhost inside a container. Intermittent connection refusal and workers that never reach MariaDB or Redis.',
          1 => 'Correct the Docker Compose Networks, Volumes, and Service Dependencies design for \'Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior.\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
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
          0 => 'Production use of Docker Compose Networks, Volumes, and Service Dependencies for \'Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior.\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify Service discovery with a focused assertion, state query, log, metric, or reproducible operational check for Docker Compose Networks, Volumes, and Service Dependencies.',
          1 => 'Verify Durable state with a focused assertion, state query, log, metric, or reproducible operational check for Docker Compose Networks, Volumes, and Service Dependencies.',
          2 => 'Verify Health dependency with a focused assertion, state query, log, metric, or reproducible operational check for Docker Compose Networks, Volumes, and Service Dependencies.',
          3 => 'Verify Independent roles with a focused assertion, state query, log, metric, or reproducible operational check for Docker Compose Networks, Volumes, and Service Dependencies.',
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
        'title' => 'Service discovery',
        'description' => 'For Docker Compose Networks, Volumes, and Service Dependencies, explain Service discovery with concrete evidence such as service name, DNS and connect that evidence to the decision \'Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior.\'.',
      ),
      1 => 
      array (
        'title' => 'Durable state',
        'description' => 'For Docker Compose Networks, Volumes, and Service Dependencies, explain Durable state with concrete evidence such as named volume, persistent and connect that evidence to the decision \'Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior.\'.',
      ),
      2 => 
      array (
        'title' => 'Health dependency',
        'description' => 'For Docker Compose Networks, Volumes, and Service Dependencies, explain Health dependency with concrete evidence such as health check, depends_on and connect that evidence to the decision \'Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior.\'.',
      ),
      3 => 
      array (
        'title' => 'Independent roles',
        'description' => 'For Docker Compose Networks, Volumes, and Service Dependencies, explain Independent roles with concrete evidence such as worker, scheduler and connect that evidence to the decision \'Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior.\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete Docker Compose Networks, Volumes, and Service Dependencies decision',
      'scenario' => 'New developers run six manual commands for PHP, Nginx, MariaDB, Redis, a queue worker, and a scheduler. Startup races cause connection errors, database data disappears on rebuild, and every service can reach every other service.',
      'input' => 'Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior.',
      'decision' => 'Compose defines a reproducible multi-service environment with DNS-based service discovery, explicit networks, durable named volumes, health-aware dependencies, and role-specific commands. It models topology but does not replace application-level retries or migrations.',
      'outcome' => 'An observable result that satisfies the Docker Compose Networks, Volumes, and Service Dependencies guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the Docker Compose Networks, Volumes, and Service Dependencies design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'code',
        'language' => 'text',
        'label' => 'Docker Compose Networks, Volumes, and Service Dependencies worked artifact',
        'purpose' => 'Inspect how the Docker Compose Networks, Volumes, and Service Dependencies decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the Docker Compose Networks, Volumes, and Service Dependencies decision must protect.',
        ),
        'content' => 'services:
  app:
    build: .
    depends_on:
      db: { condition: service_healthy }
      redis: { condition: service_healthy }
  worker:
    image: backend-lab:local
    command: php artisan queue:work --tries=3
  db:
    image: mariadb:11
    volumes: [db-data:/var/lib/mysql]
volumes:
  db-data:',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for Docker Compose Networks, Volumes, and Service Dependencies.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the Docker Compose Networks, Volumes, and Service Dependencies guarantee testable and exposes the named failure instead of hiding it.',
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
        'mistake' => 'The database is running but not ready, or a service name is replaced with localhost inside a container. Intermittent connection refusal and workers that never reach MariaDB or Redis.',
        'consequence' => 'The Docker Compose Networks, Volumes, and Service Dependencies result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'New developers run six manual commands for PHP, Nginx, MariaDB, Redis, a queue worker, and a scheduler. Startup races cause connection errors, database data disappears on rebuild, and every service can reach every other service.',
      ),
      'failure' => 'The database is running but not ready, or a service name is replaced with localhost inside a container. Intermittent connection refusal and workers that never reach MariaDB or Redis.',
      'monitoring' => 
      array (
        0 => 'Verify Service discovery with a focused assertion, state query, log, metric, or reproducible operational check for Docker Compose Networks, Volumes, and Service Dependencies.',
        1 => 'Verify Durable state with a focused assertion, state query, log, metric, or reproducible operational check for Docker Compose Networks, Volumes, and Service Dependencies.',
        2 => 'Verify Health dependency with a focused assertion, state query, log, metric, or reproducible operational check for Docker Compose Networks, Volumes, and Service Dependencies.',
        3 => 'Verify Independent roles with a focused assertion, state query, log, metric, or reproducible operational check for Docker Compose Networks, Volumes, and Service Dependencies.',
      ),
      'verification' => 
      array (
        0 => 'Verify Service discovery with a focused assertion, state query, log, metric, or reproducible operational check for Docker Compose Networks, Volumes, and Service Dependencies.',
        1 => 'Verify Durable state with a focused assertion, state query, log, metric, or reproducible operational check for Docker Compose Networks, Volumes, and Service Dependencies.',
        2 => 'Verify Health dependency with a focused assertion, state query, log, metric, or reproducible operational check for Docker Compose Networks, Volumes, and Service Dependencies.',
        3 => 'Verify Independent roles with a focused assertion, state query, log, metric, or reproducible operational check for Docker Compose Networks, Volumes, and Service Dependencies.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does Docker Compose Networks, Volumes, and Service Dependencies provide when answering \'Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior.\'?',
        'answer' => 'Compose defines a reproducible multi-service environment with DNS-based service discovery, explicit networks, durable named volumes, health-aware dependencies, and role-specific commands. It models topology but does not replace application-level retries or migrations. Services join project networks and resolve one another by service name.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which Docker Compose Networks, Volumes, and Service Dependencies decisions and evidence must be traced for \'Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior.\'?',
        'answer' => 'Service discovery: For Docker Compose Networks, Volumes, and Service Dependencies, explain Service discovery with concrete evidence such as service name, DNS and connect that evidence to the decision \'Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior.\'. Durable state: For Docker Compose Networks, Volumes, and Service Dependencies, explain Durable state with concrete evidence such as named volume, persistent and connect that evidence to the decision \'Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior.\'. Health dependency: For Docker Compose Networks, Volumes, and Service Dependencies, explain Health dependency with concrete evidence such as health check, depends_on and connect that evidence to the decision \'Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior.\'. Independent roles: For Docker Compose Networks, Volumes, and Service Dependencies, explain Independent roles with concrete evidence such as worker, scheduler and connect that evidence to the decision \'Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior.\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use Docker Compose Networks, Volumes, and Service Dependencies to resolve \'Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior.\'?',
        'answer' => 'New developers run six manual commands for PHP, Nginx, MariaDB, Redis, a queue worker, and a scheduler. Startup races cause connection errors, database data disappears on rebuild, and every service can reach every other service. The answer must identify the owner, decision, and observable result.',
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
        'question' => 'What can fail in Docker Compose Networks, Volumes, and Service Dependencies while answering \'Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior.\', and which evidence confirms recovery?',
        'answer' => 'The database is running but not ready, or a service name is replaced with localhost inside a container. Intermittent connection refusal and workers that never reach MariaDB or Redis. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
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
        'title' => 'Staff-level trade-offs for Docker Compose Networks, Volumes, and Service Dependencies',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the Docker Compose Networks, Volumes, and Service Dependencies guarantee with the simplest alternative that could answer \'Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior.\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For Docker Compose Networks, Volumes, and Service Dependencies, trade off Service discovery against implementation complexity and the cost of proving its evidence in production for \'Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior.\'.',
          1 => 'For Docker Compose Networks, Volumes, and Service Dependencies, trade off Durable state against implementation complexity and the cost of proving its evidence in production for \'Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior.\'.',
          2 => 'For Docker Compose Networks, Volumes, and Service Dependencies, trade off Health dependency against implementation complexity and the cost of proving its evidence in production for \'Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior.\'.',
          3 => 'For Docker Compose Networks, Volumes, and Service Dependencies, trade off Independent roles against implementation complexity and the cost of proving its evidence in production for \'Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior.\'.',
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
        'term' => 'Service discovery',
        'definition' => 'For Docker Compose Networks, Volumes, and Service Dependencies, explain Service discovery with concrete evidence such as service name, DNS and connect that evidence to the decision \'Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior.\'. Evidence vocabulary: service name, DNS.',
      ),
      1 => 
      array (
        'term' => 'Durable state',
        'definition' => 'For Docker Compose Networks, Volumes, and Service Dependencies, explain Durable state with concrete evidence such as named volume, persistent and connect that evidence to the decision \'Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior.\'. Evidence vocabulary: named volume, persistent.',
      ),
      2 => 
      array (
        'term' => 'Health dependency',
        'definition' => 'For Docker Compose Networks, Volumes, and Service Dependencies, explain Health dependency with concrete evidence such as health check, depends_on and connect that evidence to the decision \'Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior.\'. Evidence vocabulary: health check, depends_on.',
      ),
      3 => 
      array (
        'term' => 'Independent roles',
        'definition' => 'For Docker Compose Networks, Volumes, and Service Dependencies, explain Independent roles with concrete evidence such as worker, scheduler and connect that evidence to the decision \'Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior.\'. Evidence vocabulary: worker, scheduler.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does Docker Compose Networks, Volumes, and Service Dependencies provide when answering \'Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior.\'?',
        'answer' => 'Compose defines a reproducible multi-service environment with DNS-based service discovery, explicit networks, durable named volumes, health-aware dependencies, and role-specific commands. It models topology but does not replace application-level retries or migrations. Services join project networks and resolve one another by service name.',
      ),
      1 => 
      array (
        'question' => 'Which Docker Compose Networks, Volumes, and Service Dependencies decisions and evidence must be traced for \'Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior.\'?',
        'answer' => 'Service discovery: For Docker Compose Networks, Volumes, and Service Dependencies, explain Service discovery with concrete evidence such as service name, DNS and connect that evidence to the decision \'Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior.\'. Durable state: For Docker Compose Networks, Volumes, and Service Dependencies, explain Durable state with concrete evidence such as named volume, persistent and connect that evidence to the decision \'Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior.\'. Health dependency: For Docker Compose Networks, Volumes, and Service Dependencies, explain Health dependency with concrete evidence such as health check, depends_on and connect that evidence to the decision \'Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior.\'. Independent roles: For Docker Compose Networks, Volumes, and Service Dependencies, explain Independent roles with concrete evidence such as worker, scheduler and connect that evidence to the decision \'Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior.\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use Docker Compose Networks, Volumes, and Service Dependencies to resolve \'Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior.\'?',
        'answer' => 'New developers run six manual commands for PHP, Nginx, MariaDB, Redis, a queue worker, and a scheduler. Startup races cause connection errors, database data disappears on rebuild, and every service can reach every other service. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in Docker Compose Networks, Volumes, and Service Dependencies while answering \'Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior.\', and which evidence confirms recovery?',
        'answer' => 'The database is running but not ready, or a service name is replaced with localhost inside a container. Intermittent connection refusal and workers that never reach MariaDB or Redis. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'New developers run six manual commands for PHP, Nginx, MariaDB, Redis, a queue worker, and a scheduler. Startup races cause connection errors, database data disappears on rebuild, and every service can reach every other service.',
        'decision' => 'Compose defines a reproducible multi-service environment with DNS-based service discovery, explicit networks, durable named volumes, health-aware dependencies, and role-specific commands. It models topology but does not replace application-level retries or migrations.',
        'constraints' => 'The database is running but not ready, or a service name is replaced with localhost inside a container. Intermittent connection refusal and workers that never reach MariaDB or Redis.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The database is running but not ready, or a service name is replaced with localhost inside a container. Intermittent connection refusal and workers that never reach MariaDB or Redis.',
        'symptom' => 'The Docker Compose Networks, Volumes, and Service Dependencies guarantee no longer holds for the scenario.',
        'prevention' => 'Verify Service discovery with a focused assertion, state query, log, metric, or reproducible operational check for Docker Compose Networks, Volumes, and Service Dependencies.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify Independent roles with a focused assertion, state query, log, metric, or reproducible operational check for Docker Compose Networks, Volumes, and Service Dependencies.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use Docker Compose Networks, Volumes, and Service Dependencies when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add Docker Compose Networks, Volumes, and Service Dependencies when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify Service discovery with a focused assertion, state query, log, metric, or reproducible operational check for Docker Compose Networks, Volumes, and Service Dependencies.',
      1 => 'Verify Durable state with a focused assertion, state query, log, metric, or reproducible operational check for Docker Compose Networks, Volumes, and Service Dependencies.',
      2 => 'Verify Health dependency with a focused assertion, state query, log, metric, or reproducible operational check for Docker Compose Networks, Volumes, and Service Dependencies.',
      3 => 'Verify Independent roles with a focused assertion, state query, log, metric, or reproducible operational check for Docker Compose Networks, Volumes, and Service Dependencies.',
    ),
    'codeExamples' => 
    array (
      0 => 
      array (
        'language' => 'text',
        'label' => 'Docker Compose Networks, Volumes, and Service Dependencies example',
        'code' => 'services:
  app:
    build: .
    depends_on:
      db: { condition: service_healthy }
      redis: { condition: service_healthy }
  worker:
    image: backend-lab:local
    command: php artisan queue:work --tries=3
  db:
    image: mariadb:11
    volumes: [db-data:/var/lib/mysql]
volumes:
  db-data:',
        'walkthrough' => 'Locate the input. Trace the decision. Verify the result.',
        'expectedResult' => 'The example preserves the Docker Compose Networks, Volumes, and Service Dependencies guarantee.',
      ),
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'Service discovery',
      'description' => 'For Docker Compose Networks, Volumes, and Service Dependencies, explain Service discovery with concrete evidence such as service name, DNS and connect that evidence to the decision \'Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior.\'.',
      'terms' => 
      array (
        0 => 'service name',
        1 => 'DNS',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'service name',
          1 => 'DNS',
        ),
      ),
      'weight' => 25,
    ),
    1 => 
    array (
      'label' => 'Durable state',
      'description' => 'For Docker Compose Networks, Volumes, and Service Dependencies, explain Durable state with concrete evidence such as named volume, persistent and connect that evidence to the decision \'Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior.\'.',
      'terms' => 
      array (
        0 => 'named volume',
        1 => 'persistent',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'named volume',
          1 => 'persistent',
        ),
      ),
      'weight' => 25,
    ),
    2 => 
    array (
      'label' => 'Health dependency',
      'description' => 'For Docker Compose Networks, Volumes, and Service Dependencies, explain Health dependency with concrete evidence such as health check, depends_on and connect that evidence to the decision \'Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior.\'.',
      'terms' => 
      array (
        0 => 'health check',
        1 => 'depends_on',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'health check',
          1 => 'depends_on',
        ),
      ),
      'weight' => 25,
    ),
    3 => 
    array (
      'label' => 'Independent roles',
      'description' => 'For Docker Compose Networks, Volumes, and Service Dependencies, explain Independent roles with concrete evidence such as worker, scheduler and connect that evidence to the decision \'Design a Compose topology for the application. Explain network boundaries, persistent volumes, health checks, startup dependencies, worker and scheduler roles, migrations, and why clients still need retry behavior.\'.',
      'terms' => 
      array (
        0 => 'worker',
        1 => 'scheduler',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'worker',
          1 => 'scheduler',
        ),
      ),
      'weight' => 25,
    ),
  ),
  'sourceKeys' => 
  array (
    0 => 'software-engineering-google',
    1 => 'docker-build',
    2 => 'laravel-docs',
    3 => 'github-actions',
  ),
);
