# P05 published coverage review

The reviewed batch manifest at checkpoint `e76307f` contains 51 datasets with 498 distinct active legacy lesson keys. Those lessons account for 14,720 associated questions. The other 684 legacy questions belong to 25 archived lessons whose dispositions appear in B003–B010. Use the recorded publication evidence for legacy dispositions and `coverage.csv` as the full baseline checklist. The original source scans remain useful for triage.

## Reconciliation of the 20 expanded gap candidates

| Component | Reviewed evidence or next action |
| --- | --- |
| Regex | B053 `php-pcre-match-results` executes match, no-match and malformed UTF-8 cases. |
| Xdebug | B053 `xdebug-breakpoints-and-profiling` distinguishes the two modes. The local CLI reports Xdebug is unavailable. B044 `performance-profiling` covers reading profiling evidence. |
| Load balancing | B041 `load-balancer` verifies readiness, draining, least-active selection and empty eligibility. |
| NoSQL | B053 `nosql-storage-model-choice` compares document, key-value and relational models. B042 `redis-data-structures` covers practical key-value data structures. |
| GraphQL | B053 `graphql-fields-and-resource-policy` covers an invoice query, ownership and cost bounds. |
| RPC basics | B053 `rpc-deadlines-and-retries` covers typed methods, deadline propagation and retry semantics. |
| MVC | B053 `mvc-request-to-view` traces HTTP orchestration, shared behavior and Blade rendering. |
| Hexagonal architecture | B028 `ports-adapters` covers an application-owned boundary, provider translation and a controlled test implementation. |
| DDD | B053 `ddd-bounded-context-translation` covers fulfillment and billing with independently enforced invariants. |
| PHPUnit | B053 `phpunit-boundary-assertions` exercises three fee boundaries using the installed PHPUnit assertion library. |
| Pest | B053 `pest-boundary-dataset` covers Pest syntax and named data cases. Pest is absent from local dependencies, so the fixture received documentation review. |
| TDD | B053 `tdd-red-green-refactor` executes the three stages and verifies failure counts of 1, 0 and 0. |
| Bottlenecks and measurement | B040 `measure-before-scaling` and B044 `performance-profiling` cover acquisition wait, throughput and controlled measurements. |
| Fault tolerance | B041 `multi-region-capacity` and B042 `redis-failure-modes` cover capacity under node loss, admission and durable recovery. |
| Distributed transactions | B029 `saga-compensation-failure-3` covers compensating business actions and ambiguous compensation outcomes. |
| Continuous delivery | B045 `delivery-strategies` distinguishes integration, delivery and deployment and covers a cohort stop condition. |
| Production migrations | B048 `safe-schema-migrations-2` covers mixed deployment versions, backfill reconciliation and the rollback window. |
| RBAC | B049 `roles-versus-permissions-3` assesses role-to-ability mapping, with tenant scope checked independently in `policies-and-gates-2`. |
| Payment concepts | B033 `payments-case-4-3` and B036 `marketplace-case-4-3` cover settlement and reconciliation. |
| Jobs and production bugs | B053 `failed-job-replay-runbook` covers exhausted retries, durable effects and verified replay decisions. |

## Remaining P05 work

Batch B053 is published. Both MariaDB copies reconcile 523 original and 11 supplemental lessons. See the B053 entry in `P05.md` for the verification scope.
The published-coverage.csv matrix aligns all 204 baseline topics with explicit batch and lesson references and records 188 covered, nine partial and seven missing topics. Coverage here means the topic has directly relevant teaching material. It does not imply that all examples for that topic were run. Batch B054 addresses the remaining partial and missing topic rows before the exit gate.
