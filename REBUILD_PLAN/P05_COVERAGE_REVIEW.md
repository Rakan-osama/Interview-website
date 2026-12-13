# P05 published coverage review

The reviewed batch manifest at checkpoint `e76307f` contains 51 datasets with 498 distinct active legacy lesson keys. Those lessons account for 14,720 associated questions. The other 684 legacy questions belong to 25 archived lessons whose dispositions appear in B003–B010. Use the recorded publication evidence for legacy dispositions and `coverage.csv` as the full baseline checklist. The original source scans remain useful for triage.

## Reconciliation of the 20 expanded gap candidates

| Component | Reviewed evidence or next action |
| --- | --- |
| Regex | Add a PHP PCRE lesson with a scoped input format and explicit match, no-match and error outcomes. |
| Xdebug | B044 `performance-profiling` covers reading profiling evidence. Add an Xdebug lesson that distinguishes breakpoint debugging from triggered profiling and verifies the available local extension. |
| Load balancing | B041 `load-balancer` verifies readiness, draining, least-active selection and empty eligibility. |
| NoSQL | B042 `redis-data-structures` covers key-value data structures. Add a storage-model comparison with document, key-value and relational use cases. |
| GraphQL | Add a small schema and query with field selection, ownership checks and query cost boundaries. |
| RPC basics | Add a typed service method with deadline and explicit retry semantics. |
| MVC | Add a request walkthrough that distinguishes route/controller orchestration, business state and Blade presentation. |
| Hexagonal architecture | B028 `ports-adapters` covers an application-owned boundary, provider translation and a controlled test implementation. |
| DDD | Add a bounded-context example with an aggregate invariant and translation across contexts. |
| PHPUnit | B045 `quality-gates` describes test layers and a duplicate-charge regression. Add an executable PHPUnit example with setup and boundary cases. |
| Pest | Add an equivalent test exercise with Pest syntax and note the local verification status. |
| TDD | Add a small red, green and refactor sequence with observable assertions. |
| Bottlenecks and measurement | B040 `measure-before-scaling` and B044 `performance-profiling` cover acquisition wait, throughput and controlled measurements. |
| Fault tolerance | B041 `multi-region-capacity` and B042 `redis-failure-modes` cover capacity under node loss, admission and durable recovery. |
| Distributed transactions | B029 `saga-compensation-failure-3` covers compensating business actions and ambiguous compensation outcomes. |
| Continuous delivery | B045 `delivery-strategies` distinguishes integration, delivery and deployment and covers a cohort stop condition. |
| Production migrations | B048 `safe-schema-migrations-2` covers mixed deployment versions, backfill reconciliation and the rollback window. |
| RBAC | B049 `roles-versus-permissions-3` assesses role-to-ability mapping, with tenant scope checked independently in `policies-and-gates-2`. |
| Payment concepts | B033 `payments-case-4-3` and B036 `marketplace-case-4-3` cover settlement and reconciliation. |
| Jobs and production bugs | B044 `incident-response` and B050 `queued-notifications-2` cover incident response and replay after uncertain provider acceptance. Add a job failure runbook exercise with an exhausted retry budget and a verified replay decision. |

## Remaining P05 work

- S03 through S05, batch B053. Add the eleven lessons identified above using stable lesson IDs and existing relevant tracks. Verify executable examples and review design cases against primary sources. Rehearse publication on the disposable database, then repeat publication on the replacement database and reconcile both against the 523 original lessons and their associated data.
- Reconcile the full topic matrix against the published content. The 20-component review above does not establish coverage for all 204 baseline topics. Resolve additional missing topics in bounded batches before running the exit gate.
