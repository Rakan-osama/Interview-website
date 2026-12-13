# Backend Lab — curriculum expansion and interview content specification

This is a content implementation handoff, not a study plan. Audience: PHP/Laravel backend engineers with roughly two years of experience, progressing toward senior-level reasoning. English-only authored content.

## Repository baseline and constraints

Public README: https://github.com/Rakan-osama/Interview-website . The README reports Laravel API under `platform/api`, React/Vite under `platform/web`, MariaDB persistence, 78 tracks, 434 lessons, 29 exams and 184 canonical concepts. The supplied seven-page screenshot matches the track counts and shows OOP (4), SOLID (5), patterns (12), database performance (10), database internals (5), and no dedicated warehouse category. These are observations, not a full source audit. Git clone was blocked by network/DNS; the local agent must inspect actual code and current curriculum before implementation. Do not assume MySQL-specific commands run on MariaDB.

## Agent contract

1. Inspect existing curriculum inventory, lesson/question schema, canonical concepts, publication revisions, CMS and assessment tests. Map each proposed lesson to an existing stable ID where possible; enrich instead of duplicating. Produce a mapping with KEEP/ENRICH/ADD/MERGE-LINK and rationale. Preserve old URLs, attempts, progress and historical question sets. Do not delete or reset learner data.
2. Use existing publication mechanism; extend schema only where necessary with additive migrations. README documents `php artisan curriculum:enhance --dry-run`, `php artisan curriculum:enhance`, and `php artisan curriculum:audit --guided-complete --teaching-complete --practice-reviewed-complete` from platform/api. Verify command signatures locally before use. Do not automatically mark generated content editorially reviewed.
3. Each lesson must contain definition, motivation, mechanism, terminology, prerequisites, worked PHP/SQL example, counterexample, trade-offs, production failure, debugging/verification, interview questions, answer rubrics, sources and version applicability. The records below supply authored seeds; expand explanations and runnable fixtures without generic filler. Keep concepts canonical and cross-link from framework-specific lessons.
4. Questions must include stable ID, type, difficulty, prompt, assumptions, expected answer, required points, acceptable alternatives, critical misconceptions, follow-up, rubric, source and optional executable fixture. Keep answers hidden until submission. Use 0–4 rubric: 0 incorrect, 1 vocabulary only, 2 correct mechanism, 3 applied reasoning, 4 trade-offs plus verification. Do not treat keyword matching as mastery. Human/self review or validated executable tests should be clearly labeled; AI feedback is advisory.
5. Add question variants only when they test distinct skills. Test migration idempotency, foreign keys, graph cycles, duplicate slugs, progress preservation, answer visibility, accessibility, authorization and tenant/account isolation. Run content audit and browser checks. Report exact changes and test results, not fabricated success.

## Website enhancements

- Track cards: show coverage by subtopic, difficulty, question count and mastery evidence; retain existing progress separately from mastery. Replace repeated generic descriptions with concrete learning outcomes.
- Lesson workspace: tabs Learn / Worked Example / Interview / Lab / References; sticky topic outline, code copy, SQL plan comparison, glossary links, keyboard navigation and accessible contrast. Keep existing navigation and responsive behavior.
- Interview mode: hidden answers, timed or untimed sessions, filters by role/topic/difficulty/question type, follow-up chains, confidence rating, bookmarks and incorrect-answer review. No mandatory study calendar.
- Question types: conceptual, compare, code review, predict output, SQL writing, plan analysis, debugging, system design, behavioral. Allow free-text reasoning and rubric-based self-review. Separate question exposure from correctness.
- SQL playground: disposable seeded database, read-only default, restricted write exercises, execution timeout, row limits, isolated credentials and no production connection. Distinguish MySQL 8.4 from MariaDB; run engine-specific fixtures in separate containers if needed. Never execute arbitrary PHP on the application host; use isolated sandbox or offline exercises.
- System design lab: requirements, capacity assumptions, diagram, API, schema, consistency, failure modes, observability and rubric; save revisions. Reuse existing feature design lab rather than creating a duplicate.
- Concept graph: one canonical definition per concept, links to examples and interview variants; resolve overlapping security/testing tracks by ownership and references, not destructive merging.
- Editorial CMS: draft/review/publish, source verification status, content hash, version applicability, broken-link checks, preview diff and rollback. Never imply generated content has been independently verified.
- Dashboard: mastery by competency, weak concepts, recent attempts, evidence from labs and mock interviews; no vanity completion score. Search across lesson text, concepts and questions with filters.

## Authored lesson and question catalog

Each entry supplies mechanism, a concrete interview prompt, answer checkpoints and practical task. These are content seeds, not claims of existing implementation. Add follow-ups and examples during integration; avoid repeating the same question across tracks.


### OOP


#### BL-001 — Encapsulation

**Teaching core:** Protect invariants through behavior rather than public setters.

**Interview question:** How would you prevent an order from becoming paid without a successful payment?

**Expected answer / rubric:** Private state, explicit transition, validated payment reference, transaction boundary; visibility alone is insufficient.

**Practical exercise:** Refactor an Order with public status into guarded methods.


#### BL-002 — Abstraction

**Teaching core:** Expose stable behavior while hiding implementation details.

**Interview question:** How would you abstract payment providers without hiding important provider differences?

**Expected answer / rubric:** Contract for common operations, explicit capabilities, normalized errors, avoid lowest-common-denominator assumptions.

**Practical exercise:** Implement a payment port and two fake adapters.


#### BL-003 — Inheritance

**Teaching core:** Subtypes inherit contracts as well as implementation.

**Interview question:** Why can a read-only repository subclass violate its parent contract?

**Expected answer / rubric:** Inherited write promises cannot be silently removed; use separate interfaces or composition.

**Practical exercise:** Replace an invalid inheritance hierarchy.


#### BL-004 — Polymorphism

**Teaching core:** Dispatch behavior through a common contract instead of branching on concrete types.

**Interview question:** Replace a growing shipping-method switch. When would you keep the switch?

**Expected answer / rubric:** Strategy objects, typed contract, selection boundary; small stable switches may be clearer.

**Practical exercise:** Implement three shipping strategies.


#### BL-005 — Composition and delegation

**Teaching core:** Build behavior from collaborating objects with independently changeable responsibilities.

**Interview question:** Why prefer composition over inheritance for notification channels?

**Expected answer / rubric:** Avoid fragile base class, combine behaviors, inject collaborators; extra indirection has cost.

**Practical exercise:** Compose retry and logging decorators.


#### BL-006 — Object identity and equality

**Teaching core:** Identity distinguishes entities; value equality compares meaningful attributes.

**Interview question:** Should two Money objects with equal amount but different currency compare equal?

**Expected answer / rubric:** No; amount and currency define value; entity equality uses identity; PHP === checks object identity.

**Practical exercise:** Implement Money equality tests.


#### BL-007 — Immutability and value objects

**Teaching core:** Immutable objects prevent aliasing-based mutation and centralize validation.

**Interview question:** Why is readonly not necessarily deep immutability in PHP?

**Expected answer / rubric:** Referenced mutable objects may change; use immutable members and defensive design.

**Practical exercise:** Build a currency-aware Money value object using integer minor units.


#### BL-008 — Interfaces versus abstract classes

**Teaching core:** Interfaces specify capabilities; abstract classes can share implementation and state.

**Interview question:** When would an abstract base class be preferable to an interface?

**Expected answer / rubric:** Stable shared algorithm or invariant, single inheritance trade-off; interfaces for independent contracts.

**Practical exercise:** Compare template method with composition.


#### BL-009 — Traits

**Teaching core:** Traits reuse implementation without defining a subtype contract.

**Interview question:** Why can a trait make dependencies difficult to discover?

**Expected answer / rubric:** Implicit required methods/properties, collisions, coupling; explicit collaborators can clarify.

**Practical exercise:** Replace a stateful trait with a service.


#### BL-010 — Association aggregation composition

**Teaching core:** Model ownership and lifecycle separately from reference direction.

**Interview question:** Should deleting a customer delete invoices?

**Expected answer / rubric:** Usually no; retention and ownership differ; association does not imply cascade.

**Practical exercise:** Model invoice and invoice lines with lifecycle rules.


#### BL-011 — Coupling cohesion and Law of Demeter

**Teaching core:** Keep related behavior together and avoid traversing internal object graphs.

**Interview question:** What is wrong with order->customer->address->country chains?

**Expected answer / rubric:** Structural coupling, fragile navigation; expose intention where appropriate, not indiscriminate wrappers.

**Practical exercise:** Refactor a shipping quote calculation.


#### BL-012 — Variance and contracts

**Teaching core:** Parameter contravariance and return covariance preserve substitutability.

**Interview question:** Can a PHP implementation narrow an interface parameter type?

**Expected answer / rubric:** Generally no; accepts fewer valid inputs; return may be more specific.

**Practical exercise:** Write valid and invalid PHP signatures.


#### BL-013 — Domain entities and aggregates

**Teaching core:** An aggregate defines a consistency boundary for related domain invariants.

**Interview question:** Should an entire customer order history be one aggregate?

**Expected answer / rubric:** Usually no; contention and size; model invariants and reference other aggregates by ID.

**Practical exercise:** Design order aggregate boundaries.


### SOLID


#### BL-014 — Single Responsibility

**Teaching core:** A module should have one coherent reason to change, often aligned to an actor.

**Interview question:** An invoice service calculates tax, renders PDF and emails customers. How would you split it?

**Expected answer / rubric:** Separate tax policy, renderer and delivery; orchestrate use case; avoid arbitrary tiny classes.

**Practical exercise:** Refactor invoice service and test each boundary.


#### BL-015 — Open Closed

**Teaching core:** Protect stable code from recurring variation through deliberate extension points.

**Interview question:** How do you add discount types without modifying checkout each time?

**Expected answer / rubric:** Strategy or rule pipeline, explicit ordering and conflict handling; avoid speculative abstraction.

**Practical exercise:** Implement discount rules with stacking policy.


#### BL-016 — Liskov Substitution

**Teaching core:** Subtypes preserve preconditions, postconditions and invariants.

**Interview question:** A payment adapter throws unsupported for a required refund method. Is this LSP?

**Expected answer / rubric:** Yes if refund is promised; separate capability or change contract; contract tests.

**Practical exercise:** Create shared adapter contract tests.


#### BL-017 — Interface Segregation

**Teaching core:** Clients depend only on capabilities they actually require.

**Interview question:** How do you split a CRUD interface for read-only reporting?

**Expected answer / rubric:** Separate query and command contracts; do not create interfaces without meaningful clients.

**Practical exercise:** Refactor reporting repository interfaces.


#### BL-018 — Dependency Inversion

**Teaching core:** High-level policy and low-level details depend on abstractions owned by appropriate boundaries.

**Interview question:** Does injecting a concrete Eloquent model automatically satisfy DIP?

**Expected answer / rubric:** No; DI is wiring, DIP is dependency direction; use ports where domain isolation matters.

**Practical exercise:** Inject a payment gateway port into checkout.


#### BL-019 — Principle trade-offs

**Teaching core:** Principles are design heuristics, not a mandate for maximum abstraction.

**Interview question:** When is a repository over Eloquent unnecessary?

**Expected answer / rubric:** Simple CRUD may gain little; add abstraction for domain boundaries, complex persistence or testing needs.

**Practical exercise:** Compare direct Eloquent and repository implementations.


### PHP


#### BL-020 — Runtime and PHP-FPM

**Teaching core:** Requests run in worker processes; OPcache stores compiled bytecode.

**Interview question:** Why does increasing pm.max_children sometimes make latency worse?

**Expected answer / rubric:** Memory pressure, DB saturation, queueing; measure worker RSS and downstream capacity.

**Practical exercise:** Calculate worker budget from measured RSS.


#### BL-021 — Memory and copy-on-write

**Teaching core:** PHP values use reference counting and copy-on-write; cycles require garbage collection.

**Interview question:** Why can a large array copy suddenly increase memory usage?

**Expected answer / rubric:** Mutation triggers separation; objects have reference-like handles; measure peak memory.

**Practical exercise:** Compare arrays and generators with memory_get_peak_usage.


#### BL-022 — Generators and iterators

**Teaching core:** Lazy iteration avoids materializing all records but resources still have lifetimes.

**Interview question:** Does yield guarantee constant memory for database exports?

**Expected answer / rubric:** No; driver buffering, retained references and output buffering matter.

**Practical exercise:** Export rows in bounded chunks.


#### BL-023 — Composer and autoloading

**Teaching core:** PSR-4 maps namespaces to paths; optimized classmaps reduce lookup overhead.

**Interview question:** What can break with authoritative classmaps?

**Expected answer / rubric:** Runtime-generated classes absent from map; build and deploy consistently.

**Practical exercise:** Inspect Composer autoload files.


#### BL-024 — Long-lived workers and fibers

**Teaching core:** Persistent workers retain process state; fibers enable cooperative suspension, not automatic parallelism.

**Interview question:** Why might a singleton leak tenant data in Octane?

**Expected answer / rubric:** Request state captured in long-lived object; scoped bindings and reset discipline.

**Practical exercise:** Create a cross-request isolation test.


### SQL


#### BL-025 — Logical query processing and NULL

**Teaching core:** WHERE filters rows before grouping; HAVING filters groups; NULL uses three-valued logic.

**Interview question:** Why can NOT IN return no rows when its subquery contains NULL?

**Expected answer / rubric:** UNKNOWN comparisons; use NOT EXISTS with intended null semantics.

**Practical exercise:** Build a NULL fixture and compare queries.


#### BL-026 — Joins and cardinality

**Teaching core:** Joins multiply rows according to matching cardinalities.

**Interview question:** Why does joining orders to items and payments inflate revenue?

**Expected answer / rubric:** Two independent one-to-many joins multiply rows; aggregate each child first.

**Practical exercise:** Write a fan-out-safe revenue query.


#### BL-027 — CTEs and recursion

**Teaching core:** CTEs name intermediate relations; recursive CTEs traverse iterative relationships.

**Interview question:** How would you query an organization hierarchy and avoid runaway recursion?

**Expected answer / rubric:** Anchor, recursive member, termination, cycle/depth guard; optimizer may merge or materialize nonrecursive CTE.

**Practical exercise:** Query descendants with depth.


#### BL-028 — Window ranking

**Teaching core:** ROW_NUMBER, RANK and DENSE_RANK differ on ties.

**Interview question:** Find the latest order per customer deterministically.

**Expected answer / rubric:** Partition customer, order timestamp DESC and unique ID DESC, filter row number in outer query.

**Practical exercise:** Implement latest and top-three per group.


#### BL-029 — Window frames

**Teaching core:** Window aggregates preserve rows; ROWS and RANGE differ on peers.

**Interview question:** Why can a running total jump across equal timestamps?

**Expected answer / rubric:** Default ordered aggregate frame may include peers; specify ROWS and deterministic ordering.

**Practical exercise:** Compare cumulative totals with duplicate dates.


#### BL-030 — LAG LEAD and analytics

**Teaching core:** Access neighboring rows without self-joins.

**Interview question:** Calculate month-over-month revenue and handle missing months.

**Expected answer / rubric:** Aggregate by month, join calendar spine, LAG, NULLIF denominator; define missing versus zero.

**Practical exercise:** Write monthly growth query.


#### BL-031 — Gaps and islands

**Teaching core:** Identify consecutive sequences using window functions and group markers.

**Interview question:** Find consecutive active days for each user.

**Expected answer / rubric:** Deduplicate days, row number/date offset or LAG boundary, aggregate groups.

**Practical exercise:** Find longest streak.


#### BL-032 — Set operations and relational division

**Teaching core:** UNION removes duplicates; UNION ALL retains them; relational division expresses all-required matches.

**Interview question:** Find customers who bought every required product.

**Expected answer / rubric:** Double NOT EXISTS or distinct matched count; handle empty required set.

**Practical exercise:** Test duplicate purchases and empty set.


### MySQL


#### BL-033 — InnoDB clustered indexes

**Teaching core:** Primary key organizes clustered records; secondary leaves contain primary key.

**Interview question:** Why does a wide random primary key affect secondary indexes?

**Expected answer / rubric:** Larger secondary entries, locality and page split trade-offs; measure workload.

**Practical exercise:** Compare integer and UUID key designs.


#### BL-034 — Composite and covering indexes

**Teaching core:** Index order follows query predicates and ordering; covering avoids additional row lookup when possible.

**Interview question:** Design an index for tenant_id equality, status equality, created_at range and descending order.

**Expected answer / rubric:** Candidate (tenant_id,status,created_at,id); verify order, selectivity and actual plan; covering has write cost.

**Practical exercise:** Compare competing indexes on synthetic orders.


#### BL-035 — Sargability

**Teaching core:** Search predicates should allow useful index access ranges.

**Interview question:** Rewrite DATE(created_at)=a date.

**Expected answer / rubric:** Use half-open timestamp range with correct timezone boundaries; functional index may be alternative.

**Practical exercise:** Compare EXPLAIN before and after.


#### BL-036 — Execution plans

**Teaching core:** EXPLAIN estimates access paths; MySQL EXPLAIN ANALYZE executes and reports iterator measurements.

**Interview question:** What does a large estimated versus actual row mismatch imply?

**Expected answer / rubric:** Statistics, skew, correlation or predicate estimates; inspect loops, actual rows and timing; refresh stats or redesign.

**Practical exercise:** Capture plan before and after index change.


#### BL-037 — Join algorithms and sorting

**Teaching core:** Optimizer chooses join order and algorithms based on cost; sorting may require extra work.

**Interview question:** Does Using filesort always mean disk I/O?

**Expected answer / rubric:** No; extra sorting algorithm may run in memory; inspect actual workload and ordering index.

**Practical exercise:** Compare ordered queries with and without index.


#### BL-038 — Statistics and histograms

**Teaching core:** Cardinality estimates guide cost-based optimization.

**Interview question:** Why might an index be ignored on a low-selectivity column?

**Expected answer / rubric:** Scanning may be cheaper; skew and stale stats matter; avoid forcing without evidence.

**Practical exercise:** Generate skewed status data and inspect estimates.


#### BL-039 — MVCC and isolation

**Teaching core:** Read views and undo versions provide consistent reads; locking reads differ.

**Interview question:** Can two repeatable-read transactions both see stock available?

**Expected answer / rubric:** Yes with nonlocking reads; use atomic conditional update or locking transaction; retry conflicts.

**Practical exercise:** Run two-session stock race.


#### BL-040 — Locks and deadlocks

**Teaching core:** Record, gap and next-key locks depend on isolation and access path.

**Interview question:** How do you handle deadlocks in checkout?

**Expected answer / rubric:** Consistent lock order, short transactions, useful indexes, bounded whole-transaction retry, idempotent external effects.

**Practical exercise:** Reproduce opposite lock order.


#### BL-041 — Redo undo and durability

**Teaching core:** Redo supports crash recovery; undo supports rollback and historical versions; binlog serves replication and recovery.

**Interview question:** What is the difference between redo and binary log?

**Expected answer / rubric:** Storage engine recovery versus server-level change stream; durability settings and coordinated commit matter.

**Practical exercise:** Document crash recovery and point-in-time restore.


#### BL-042 — Buffer pool and I/O

**Teaching core:** Buffer pool caches data and index pages; dirty pages are flushed.

**Interview question:** How diagnose high database latency after restart?

**Expected answer / rubric:** Cold cache, disk latency, working set, query mix; inspect buffer metrics and slow queries.

**Practical exercise:** Compare warm and cold workload carefully.


#### BL-043 — Replication and lag

**Teaching core:** Replicas apply primary changes asynchronously in common setups.

**Interview question:** Why can a user not see a just-created order?

**Expected answer / rubric:** Replica lag; route read-after-write to primary or use consistency mechanism.

**Practical exercise:** Simulate stale read and document routing.


#### BL-044 — Partitioning and online migrations

**Teaching core:** Partition pruning and compatible schema changes solve different problems.

**Interview question:** Does partitioning replace indexes? How add a required column safely?

**Expected answer / rubric:** No; verify pruning and indexes; expand, backfill, validate, contract; DDL lock behavior version-dependent.

**Practical exercise:** Design resumable backfill.


#### BL-045 — Performance investigation

**Teaching core:** Measure workload before tuning individual queries.

**Interview question:** An endpoint slowed from 100ms to 2s. Where do you start?

**Expected answer / rubric:** Trace latency, query count, slow log, performance schema, plans, locks, CPU/I/O; compare baseline and validate fix.

**Practical exercise:** Produce before/after p95 and query counts.


### Data modeling


#### BL-046 — Normalization and denormalization

**Teaching core:** Functional dependencies guide normalized schemas; denormalization trades consistency for read efficiency.

**Interview question:** When should order totals be stored rather than calculated?

**Expected answer / rubric:** Historical snapshot or read cost; define source of truth and transactional maintenance.

**Practical exercise:** Model order totals and reconciliation.


#### BL-047 — Constraints and tenant isolation

**Teaching core:** Database constraints enforce invariants across concurrent writers.

**Interview question:** How prevent cross-tenant foreign references?

**Expected answer / rubric:** Composite tenant-aware keys and foreign keys, scoped queries and authorization; test bypass paths.

**Practical exercise:** Create two-tenant negative tests.


#### BL-048 — Temporal and audit modeling

**Teaching core:** Separate effective business time from recorded time when needed.

**Interview question:** How reproduce a historical price after product price changes?

**Expected answer / rubric:** Snapshot transaction price or versioned effective intervals; distinguish audit history from current state.

**Practical exercise:** Model price history and as-of query.


### Warehouse


#### BL-049 — OLTP OLAP and grain

**Teaching core:** Operational writes and analytical scans have different workloads; grain defines one fact row.

**Interview question:** What is the grain of a sales fact table?

**Expected answer / rubric:** Explicit event such as one order line; prevent mixing order and line totals.

**Practical exercise:** Design sales star schema.


#### BL-050 — Bronze layer

**Teaching core:** Retain raw source payloads with provenance and ingestion metadata for replay.

**Interview question:** Should invalid source records be dropped at ingestion?

**Expected answer / rubric:** Generally retain raw or quarantine under retention/privacy rules; preserve source offset and schema version.

**Practical exercise:** Design raw order-event ingestion.


#### BL-051 — Silver layer

**Teaching core:** Validate, deduplicate, normalize and reconcile source records into reusable datasets.

**Interview question:** How handle duplicate and out-of-order CDC events?

**Expected answer / rubric:** Stable source keys, sequence/version ordering, idempotent merge, quarantine, delete handling.

**Practical exercise:** Transform duplicate order events into canonical records.


#### BL-052 — Gold layer

**Teaching core:** Publish business-ready metrics and dimensional marts at explicit grain.

**Interview question:** Why can two dashboards report different revenue?

**Expected answer / rubric:** Metric definitions, grain, refunds, time zones, freshness; shared semantic definitions and reconciliation.

**Practical exercise:** Build daily net revenue mart.


#### BL-053 — Fact and dimension tables

**Teaching core:** Facts record measurements; dimensions provide descriptive context.

**Interview question:** How model a customer changing region without rewriting history?

**Expected answer / rubric:** SCD type 2 with surrogate key and effective interval; type 1 for overwrite use cases.

**Practical exercise:** Implement as-of dimension lookup.


#### BL-054 — CDC ETL ELT and incremental loads

**Teaching core:** Capture changes and transform with replayable checkpoints.

**Interview question:** How avoid missing updates during initial snapshot and CDC handoff?

**Expected answer / rubric:** Consistent snapshot plus log position, overlap dedupe, checkpoint after durable sink write.

**Practical exercise:** Design snapshot and incremental pipeline.


#### BL-055 — Late data and backfills

**Teaching core:** Event time differs from processing time; historical outputs may need recomputation.

**Interview question:** A refund arrives three days late. What happens to gold metrics?

**Expected answer / rubric:** Apply business time policy, recompute affected partitions, publish freshness and reconcile.

**Practical exercise:** Replay late refund and compare totals.


#### BL-056 — Quality lineage and privacy

**Teaching core:** Track source-to-metric lineage and validate data contracts.

**Interview question:** How prove a daily revenue metric is trustworthy?

**Expected answer / rubric:** Completeness, uniqueness, reconciliation, freshness, lineage, ownership and access/retention controls.

**Practical exercise:** Define automated quality checks and failure alerts.


#### BL-057 — Lakehouse and columnar storage

**Teaching core:** Columnar formats favor analytical scans; table formats add metadata and transactional capabilities.

**Interview question:** When choose Parquet and a table format over a relational warehouse?

**Expected answer / rubric:** Large scans, object storage economics, update/concurrency needs, operational complexity; not required for small workloads.

**Practical exercise:** Compare MySQL mart with object-storage architecture.


### Laravel


#### BL-058 — Container resolution and lifetimes

**Teaching core:** Container resolves dependencies via bindings and reflection; singleton and scoped lifetimes differ.

**Interview question:** When use bind, singleton or scoped?

**Expected answer / rubric:** Transient, shared process/container instance, lifecycle-scoped; avoid capturing request state.

**Practical exercise:** Test service lifetime across requests/jobs.


#### BL-059 — Providers and request lifecycle

**Teaching core:** Providers register bindings then boot; middleware wraps request handling.

**Interview question:** Why avoid resolving dependent services prematurely in register?

**Expected answer / rubric:** Other providers may not yet register dependencies; separate binding registration and boot work.

**Practical exercise:** Trace request from entry point to response.


#### BL-060 — Eloquent loading and hydration

**Teaching core:** ORM converts result rows into models and resolves relations.

**Interview question:** How find and fix N+1 without loading too much data?

**Expected answer / rubric:** Query counts, constrained eager loading, select needed keys, aggregate SQL, pagination; measure memory.

**Practical exercise:** Compare withCount and eager loading.


#### BL-061 — Eloquent write semantics

**Teaching core:** Model events, mass updates and transactions have different guarantees.

**Interview question:** Why might a bulk update bypass observers?

**Expected answer / rubric:** Mass updates do not hydrate each model; explicitly implement required effects; use DB constraints.

**Practical exercise:** Test individual versus bulk update.


#### BL-062 — Queues and transaction boundaries

**Teaching core:** Queue delivery may repeat; database commit and message dispatch are separate concerns.

**Interview question:** A job runs before order commit. How prevent it?

**Expected answer / rubric:** After-commit dispatch helps visibility; outbox for durable atomic intent; idempotent handler.

**Practical exercise:** Test rollback and duplicate delivery.


#### BL-063 — Queue workers and retry policies

**Teaching core:** Workers are long-lived; timeout, retry visibility and backoff must align.

**Interview question:** Why can a job execute twice while still running?

**Expected answer / rubric:** Visibility/retry_after shorter than execution; timeout configuration, crashes; idempotency remains necessary.

**Practical exercise:** Configure and test bounded retries.


#### BL-064 — Cache and distributed locks

**Teaching core:** Cache keys and lock ownership must match data scope.

**Interview question:** How avoid cache stampede for expensive tenant reports?

**Expected answer / rubric:** Scoped keys, TTL jitter, lock or stale-while-revalidate, fallback; lease expiry and stale writes.

**Practical exercise:** Load test concurrent cache misses.


#### BL-065 — Authorization and tenancy

**Teaching core:** Authentication identifies actor; policies authorize resource access.

**Interview question:** Why is route model binding insufficient for tenant isolation?

**Expected answer / rubric:** Binding alone may resolve foreign records; scoped queries, policy checks and database constraints.

**Practical exercise:** Test cross-tenant ID access.


#### BL-066 — Zero-downtime deployments

**Teaching core:** Old and new workers may coexist during rollout.

**Interview question:** How rename a database column without breaking queued jobs?

**Expected answer / rubric:** Expand/contract, compatible payloads, backfill, restart/drain workers, rollback plan.

**Practical exercise:** Write a compatibility matrix.


### Networking


#### BL-067 — DNS TCP TLS HTTP lifecycle

**Teaching core:** Requests traverse name resolution, connection setup, TLS and HTTP processing.

**Interview question:** What happens when a user calls an HTTPS API?

**Expected answer / rubric:** DNS/cache, transport, TLS verification, HTTP, proxy/app/DB, response; connection reuse changes path.

**Practical exercise:** Trace request timings with curl.


#### BL-068 — HTTP semantics and caching

**Teaching core:** Safety and idempotency are distinct; validators enable conditional requests.

**Interview question:** Is DELETE idempotent if second response is 404?

**Expected answer / rubric:** Yes by intended effect; status can differ; authorization and side effects still matter.

**Practical exercise:** Implement ETag conditional GET.


#### BL-069 — Processes threads and I/O

**Teaching core:** Concurrency overlaps work; parallelism executes simultaneously.

**Interview question:** Why can blocking I/O exhaust PHP-FPM even with low CPU?

**Expected answer / rubric:** Workers wait on downstream calls; bounded timeouts, capacity and queues.

**Practical exercise:** Simulate slow upstream and measure saturation.


### API


#### BL-070 — Idempotency and contracts

**Teaching core:** Deduplicate operations using scoped keys and request fingerprints.

**Interview question:** How handle two simultaneous POST payment requests with same key?

**Expected answer / rubric:** Unique key, atomic claim, payload mismatch rejection, durable outcome, uncertain provider result reconciliation.

**Practical exercise:** Implement concurrent idempotency test.


#### BL-071 — Pagination and evolution

**Teaching core:** Stable ordering and compatibility prevent client breakage.

**Interview question:** Why can offset pagination skip or duplicate records?

**Expected answer / rubric:** Concurrent inserts/deletes shift offsets; keyset with unique tie-breaker; snapshot if needed.

**Practical exercise:** Implement cursor pagination.


#### BL-072 — Webhooks and external integrations

**Teaching core:** Authenticate messages and tolerate replay, delay and reordering.

**Interview question:** How process signed payment webhooks safely?

**Expected answer / rubric:** Verify raw-body signature, timestamp, event ID dedupe, durable queue, state machine, reconciliation.

**Practical exercise:** Test duplicate and out-of-order events.


### Security


#### BL-073 — Authentication and OAuth

**Teaching core:** Sessions, tokens and delegated authorization have different roles.

**Interview question:** OAuth versus OIDC versus JWT?

**Expected answer / rubric:** OAuth authorization framework, OIDC identity layer, JWT token format; validate issuer audience expiry and signature.

**Practical exercise:** Threat-model login and token flow.


#### BL-074 — Authorization and injection

**Teaching core:** Enforce object-level access and separate data from executable syntax.

**Interview question:** How prevent IDOR and SQL injection in Laravel?

**Expected answer / rubric:** Policy and tenant scope; parameter binding; allowlist identifiers; test direct object access.

**Practical exercise:** Write negative authorization and query tests.


#### BL-075 — CSRF XSS SSRF and uploads

**Teaching core:** Trust boundaries differ for browser state, rendering, outbound requests and files.

**Interview question:** Why is validating an uploaded extension insufficient?

**Expected answer / rubric:** Content validation, size, private storage, generated names, safe serving and scanning where appropriate.

**Practical exercise:** Threat-model file import pipeline.


### System design


#### BL-076 — Requirements and capacity

**Teaching core:** Translate workload assumptions into throughput, storage and latency budgets.

**Interview question:** Design a service for 10M requests/day with 5x peak.

**Expected answer / rubric:** Average about 116 rps, peak about 579 rps; size from measured capacity and headroom, define SLO.

**Practical exercise:** Write capacity worksheet with payload sizes.


#### BL-077 — Replication sharding and routing

**Teaching core:** Replicas improve reads/availability; shards divide data ownership.

**Interview question:** How choose a shard key for multi-tenant SaaS?

**Expected answer / rubric:** Tenant locality, skew/hot tenants, cross-shard queries, resharding and isolation.

**Practical exercise:** Compare tenant hash and range sharding.


#### BL-078 — Consistency CAP and PACELC

**Teaching core:** Partitions force consistency/availability choices; normal operation also trades latency and consistency.

**Interview question:** Why is CAP not simply choose any two all the time?

**Expected answer / rubric:** Trade-off during partition; formal availability and consistency meanings; distinguish isolation.

**Practical exercise:** Analyze inventory versus catalog behavior during partition.


#### BL-079 — Messaging and delivery

**Teaching core:** Acknowledgments, offsets and retries define delivery behavior.

**Interview question:** Can Kafka or RabbitMQ guarantee exactly-once business effects?

**Expected answer / rubric:** Broker guarantees have scope; external DB/payment effects require idempotency or coordinated transactions.

**Practical exercise:** Design duplicate-safe consumer and DLQ.


#### BL-080 — Outbox inbox and saga

**Teaching core:** Persist intent atomically; coordinate distributed steps with compensation.

**Interview question:** What if payment succeeds but inventory reservation fails?

**Expected answer / rubric:** Explicit state, compensation/refund, retries, reconciliation; no assumption of distributed rollback.

**Practical exercise:** Design checkout saga failure matrix.


#### BL-081 — Redis internals and caching

**Teaching core:** Data structures, eviction, persistence and replication affect guarantees.

**Interview question:** Can a Redis lock alone guarantee correctness after lease expiry?

**Expected answer / rubric:** No; stale holder may act; fencing or DB invariant needed; define failure model.

**Practical exercise:** Demonstrate stale-lock-holder scenario.


#### BL-082 — Resilience and overload

**Teaching core:** Timeouts, retry budgets, circuit breakers and backpressure limit cascading failures.

**Interview question:** Why can retries worsen an outage?

**Expected answer / rubric:** Amplification, synchronized retries, resource saturation; jitter, budgets and load shedding.

**Practical exercise:** Inject upstream timeout and measure queue growth.


#### BL-083 — Architecture and DDD

**Teaching core:** Bounded contexts separate models; ports protect domain policy.

**Interview question:** When choose modular monolith over microservices?

**Expected answer / rubric:** Independent deployment and scaling needs versus operational cost, team ownership and transactions.

**Practical exercise:** Design module boundaries and dependency tests.


#### BL-084 — Observability and SLOs

**Teaching core:** Metrics, logs and traces expose behavior; SLOs define reliability targets.

**Interview question:** Why is average latency insufficient?

**Expected answer / rubric:** Tail latency and distribution; p95/p99, error rate, saturation, workload segmentation.

**Practical exercise:** Define dashboard and alert for checkout.


#### BL-085 — Disaster recovery

**Teaching core:** Backups, restore tests, RPO and RTO define recovery capability.

**Interview question:** Is replication a backup?

**Expected answer / rubric:** No; deletion/corruption can replicate; independent retained backups and tested restores.

**Practical exercise:** Run restore drill on synthetic DB.


### Testing


#### BL-086 — Test design and contracts

**Teaching core:** Different test scopes detect different failure classes.

**Interview question:** Why do mocked repository tests miss database races?

**Expected answer / rubric:** Mocks do not model actual isolation, constraints or locks; real integration and concurrent tests.

**Practical exercise:** Test stock reservation with two connections.


#### BL-087 — Load testing and profiling

**Teaching core:** Representative workloads reveal latency, throughput and saturation.

**Interview question:** How distinguish load, stress and soak tests?

**Expected answer / rubric:** Expected load, beyond capacity, prolonged stability; warmup and realistic distribution.

**Practical exercise:** Benchmark a query-heavy endpoint.


### Delivery


#### BL-088 — Linux Docker and deployment

**Teaching core:** Processes, signals, resource limits and container networking shape runtime.

**Interview question:** Why does a container restart not guarantee graceful queue completion?

**Expected answer / rubric:** Signal handling, stop grace, visibility timeout, idempotency; monitor worker shutdown.

**Practical exercise:** Test SIGTERM during a synthetic job.


#### BL-089 — CI/CD and schema compatibility

**Teaching core:** Promote immutable artifacts with checks and rollback constraints.

**Interview question:** What if code rollback cannot undo a destructive migration?

**Expected answer / rubric:** Expand/contract, backup and forward fix; gate destructive changes separately.

**Practical exercise:** Design deployment acceptance checklist.


### Algorithms


#### BL-090 — Complexity and hash maps

**Teaching core:** Analyze time and auxiliary space; hash lookup expected constant time under assumptions.

**Interview question:** Find two numbers summing to target.

**Expected answer / rubric:** Hash map complement, O(n) expected time and O(n) space; duplicates and distinct indices.

**Practical exercise:** Implement two-sum in PHP with tests.


#### BL-091 — Two pointers and sliding window

**Teaching core:** Maintain a moving invariant over ordered or contiguous data.

**Interview question:** Find longest substring without repeated characters.

**Expected answer / rubric:** Track last position or counts; move left monotonically; O(n); define Unicode semantics.

**Practical exercise:** Test empty and repeated input.


#### BL-092 — Binary search and intervals

**Teaching core:** Search monotonic predicates; sort and merge overlapping ranges.

**Interview question:** Merge booking intervals and find available gaps.

**Expected answer / rubric:** Sort O(n log n), merge by boundary semantics; half-open intervals avoid adjacency confusion.

**Practical exercise:** Implement merge and gap finder.


#### BL-093 — Stacks queues and heaps

**Teaching core:** Choose structure based on access order and priority.

**Interview question:** Find top K frequent items without sorting all items.

**Expected answer / rubric:** Frequency map plus min-heap O(n+m log k), define ties; PHP SplPriorityQueue is max-oriented.

**Practical exercise:** Implement top K and compare sort.


#### BL-094 — Trees graphs and topological sort

**Teaching core:** Traversal and dependency ordering expose reachability and cycles.

**Interview question:** How detect circular curriculum prerequisites?

**Expected answer / rubric:** DFS colors or Kahn algorithm O(V+E); report cycle and reject invalid graph.

**Practical exercise:** Implement prerequisite validator.


#### BL-095 — Dynamic programming and greedy

**Teaching core:** DP reuses overlapping subproblems; greedy requires a correctness argument.

**Interview question:** Why does greedy coin change fail for arbitrary denominations?

**Expected answer / rubric:** Local choice not globally optimal; counterexample 1,3,4 for 6; DP recurrence.

**Practical exercise:** Implement minimum coins and test unreachable amount.


### Engineering


#### BL-096 — Debugging and incident reasoning

**Teaching core:** Form hypotheses, gather evidence and verify fixes.

**Interview question:** A release increases p99 but not median. What do you do?

**Expected answer / rubric:** Compare traces, segments, saturation, rollback criteria, isolate change, reproduce and monitor.

**Practical exercise:** Write incident report with evidence.


#### BL-097 — Technical communication and trade-offs

**Teaching core:** Explain constraints, alternatives and evidence rather than buzzwords.

**Interview question:** Describe a design decision you would reverse at higher scale.

**Expected answer / rubric:** Context, alternatives, chosen trade-off, measured trigger, migration path.

**Practical exercise:** Write an ADR for cache versus database optimization.


### Design patterns — individual lessons


#### BL-098 — Factory Method

**Teaching core:** Delegate creation to an overridable factory operation.

**Interview question:** How does Factory Method differ from a simple factory?

**Expected answer / rubric:** GoF factory method relies on polymorphic creation; simple factory centralizes selection.

**Practical exercise:** Create exporter subclasses with factory methods.


#### BL-099 — Abstract Factory

**Teaching core:** Create compatible families of related objects.

**Interview question:** How keep sandbox and live payment clients and verifiers compatible?

**Expected answer / rubric:** Family factory returns matching implementations; avoid mixing environments.

**Practical exercise:** Build sandbox/live families.


#### BL-100 — Builder

**Teaching core:** Construct complex objects incrementally.

**Interview question:** When is Builder preferable to named arguments?

**Expected answer / rubric:** Complex staged construction or validation; simple DTOs need less ceremony.

**Practical exercise:** Build a validated report query.


#### BL-101 — Prototype

**Teaching core:** Create objects by copying a prototype.

**Interview question:** What can go wrong with PHP clone?

**Expected answer / rubric:** Shallow copy of nested objects unless explicitly cloned; identity and mutable references.

**Practical exercise:** Clone report templates safely.


#### BL-102 — Singleton

**Teaching core:** Restrict instance creation and expose shared instance.

**Interview question:** Why avoid global singleton state in Laravel?

**Expected answer / rubric:** Hidden dependencies and persistent worker leaks; container lifetime is not necessarily GoF Singleton.

**Practical exercise:** Replace global config singleton with injected service.


#### BL-103 — Adapter

**Teaching core:** Translate an incompatible interface.

**Interview question:** How integrate a legacy payment SDK?

**Expected answer / rubric:** Map input, output and errors into application port; preserve meaningful semantics.

**Practical exercise:** Implement legacy gateway adapter.


#### BL-104 — Bridge

**Teaching core:** Separate abstraction and implementation into independently varying dimensions.

**Interview question:** How support multiple report types and output channels?

**Expected answer / rubric:** Separate report abstraction from renderer implementation; avoid subclass Cartesian product.

**Practical exercise:** Implement report/render bridge.


#### BL-105 — Composite

**Teaching core:** Treat individual objects and groups uniformly.

**Interview question:** How represent nested permission rules?

**Expected answer / rubric:** Common component contract, recursive evaluation, cycle prevention.

**Practical exercise:** Build AND/OR rule tree.


#### BL-106 — Decorator

**Teaching core:** Wrap an object with compatible behavior.

**Interview question:** How add metrics and retry without modifying HTTP client?

**Expected answer / rubric:** Same contract, ordered wrappers; retries must respect idempotency.

**Practical exercise:** Implement metrics decorator.


#### BL-107 — Facade

**Teaching core:** Expose a simplified subsystem interface.

**Interview question:** Is Laravel Facade identical to GoF Facade?

**Expected answer / rubric:** Laravel facades are static proxies to container services; GoF simplifies subsystem interface.

**Practical exercise:** Create checkout facade and compare.


#### BL-108 — Flyweight

**Teaching core:** Share intrinsic state while keeping extrinsic state external.

**Interview question:** When does sharing objects save memory?

**Expected answer / rubric:** Many repeated immutable values; measure overhead and avoid mutable shared state.

**Practical exercise:** Share immutable currency metadata.


#### BL-109 — Proxy

**Teaching core:** Control access to another object.

**Interview question:** How distinguish proxy from decorator?

**Expected answer / rubric:** Proxy controls access/lazy/remote behavior; decorator adds responsibility; structures may resemble.

**Practical exercise:** Implement lazy report proxy.


#### BL-110 — Chain of Responsibility

**Teaching core:** Pass request through handlers that may process or forward.

**Interview question:** How does middleware resemble a chain?

**Expected answer / rubric:** Ordered handlers, short-circuiting, explicit continuation; order affects security.

**Practical exercise:** Implement validation chain.


#### BL-111 — Command

**Teaching core:** Represent an operation as an object.

**Interview question:** Why use command objects for queued work?

**Expected answer / rubric:** Explicit intent and payload; serialization/versioning and idempotency still needed.

**Practical exercise:** Create refund command handler.


#### BL-112 — Interpreter

**Teaching core:** Represent and evaluate a small grammar.

**Interview question:** When not to build an interpreter?

**Expected answer / rubric:** Complex grammar needs established parser; avoid eval and untrusted execution.

**Practical exercise:** Evaluate simple allowlisted filter AST.


#### BL-113 — Iterator

**Teaching core:** Traverse collection without exposing representation.

**Interview question:** How does Iterator differ from Generator?

**Expected answer / rubric:** Iterator contract versus language mechanism for lazy iteration.

**Practical exercise:** Implement paginated iterator.


#### BL-114 — Mediator

**Teaching core:** Centralize interactions among collaborators.

**Interview question:** When does mediator become a god object?

**Expected answer / rubric:** Too much domain logic centralized; keep coordination focused.

**Practical exercise:** Coordinate checkout collaborators.


#### BL-115 — Memento

**Teaching core:** Capture state for restoration without exposing internals.

**Interview question:** Can memento undo an external payment?

**Expected answer / rubric:** No; external effects need compensation; snapshot only local state.

**Practical exercise:** Implement draft undo.


#### BL-116 — Observer

**Teaching core:** Notify subscribers about state changes.

**Interview question:** Why are domain events not automatically reliable messaging?

**Expected answer / rubric:** In-process observers may fail or disappear on crash; durable outbox if needed.

**Practical exercise:** Compare sync observer and queued event.


#### BL-117 — State

**Teaching core:** Delegate behavior based on current state.

**Interview question:** How prevent invalid order transitions?

**Expected answer / rubric:** Explicit transition rules and atomic persistence; enum may suffice for simple cases.

**Practical exercise:** Implement order state machine.


#### BL-118 — Strategy

**Teaching core:** Swap algorithms behind a stable contract.

**Interview question:** Strategy versus State?

**Expected answer / rubric:** Strategy selects algorithm; State models lifecycle-dependent behavior.

**Practical exercise:** Implement pricing strategies.


#### BL-119 — Template Method

**Teaching core:** Define algorithm skeleton with overridable steps.

**Interview question:** When prefer Strategy instead?

**Expected answer / rubric:** Composition avoids inheritance coupling when steps vary independently.

**Practical exercise:** Implement import pipeline skeleton.


#### BL-120 — Visitor

**Teaching core:** Add operations over stable object structures.

**Interview question:** What is the expression problem trade-off?

**Expected answer / rubric:** Easy new operations, harder new element types; double dispatch.

**Practical exercise:** Implement invoice element visitor.


#### BL-121 — Repository and Unit of Work

**Teaching core:** Abstract aggregate persistence and coordinate changes.

**Interview question:** Does Eloquent automatically provide a full Unit of Work?

**Expected answer / rubric:** Active Record saves individually; transactions coordinate atomicity; no assumption of identity map.

**Practical exercise:** Compare aggregate persistence approaches.


#### BL-122 — Specification

**Teaching core:** Compose business predicates as explicit objects.

**Interview question:** How avoid divergence between SQL and in-memory specifications?

**Expected answer / rubric:** Define semantics and contract tests; not all predicates translate efficiently.

**Practical exercise:** Build eligibility predicate and query.


#### BL-123 — CQRS and Event Sourcing

**Teaching core:** Separate read/write models; event sourcing stores events as truth.

**Interview question:** Does CQRS require event sourcing?

**Expected answer / rubric:** No; independent choices; eventual consistency, replay and schema evolution costs.

**Practical exercise:** Build projection from synthetic order events.


#### BL-124 — Transactional Outbox

**Teaching core:** Write business change and event intent in one DB transaction.

**Interview question:** What if publisher crashes after sending but before marking sent?

**Expected answer / rubric:** Duplicate delivery; stable event ID and idempotent consumer.

**Practical exercise:** Implement outbox retry fixture.


## Worked content examples to integrate

### OOP / SOLID: invariant and dependency direction

Bad: public `status` can be assigned by any caller. Better: explicit behavior, guarded state and a separate payment gateway contract. This simplified PHP example assumes PHP 8.1+ and does not implement persistence or external payment atomicity.

```php
final class Order {
    private string $status = 'pending';
    public function markPaid(string $paymentReference): void {
        if ($this->status !== 'pending' || trim($paymentReference) === '') {
            throw new DomainException('Invalid payment transition');
        }
        $this->status = 'paid';
    }
    public function status(): string { return $this->status; }
}
```

Follow-up: Can two requests still mark the same persisted order paid? Yes, each can hydrate its own pending object. Protect persisted state using an atomic conditional update or transaction with lock, and make external payment processing idempotent. Test invalid transitions and concurrent persistence separately.

### MySQL: execution plan lab

```sql
CREATE TABLE lab_orders (
 id BIGINT PRIMARY KEY, tenant_id BIGINT NOT NULL,
 status VARCHAR(20) NOT NULL, created_at DATETIME NOT NULL,
 total DECIMAL(12,2) NOT NULL
) ENGINE=InnoDB;
EXPLAIN SELECT id, created_at FROM lab_orders
WHERE tenant_id=7 AND status='paid'
AND created_at >= '2026-01-01' AND created_at < '2026-02-01'
ORDER BY created_at DESC, id DESC LIMIT 50;
CREATE INDEX ix_lab_orders ON lab_orders(tenant_id,status,created_at,id);
-- MySQL 8.0.18+: executes query; use only on disposable fixture
EXPLAIN ANALYZE SELECT id, created_at FROM lab_orders
WHERE tenant_id=7 AND status='paid'
AND created_at >= '2026-01-01' AND created_at < '2026-02-01'
ORDER BY created_at DESC, id DESC LIMIT 50;
```
Seed realistic skew and enough rows before measuring. Compare actual rows, loops, access path, sorting and latency under comparable conditions. Do not promise an index will be chosen. MariaDB uses its own ANALYZE syntax; provide separate fixture and version note.

### Window function lab

```sql
WITH ranked AS (
 SELECT id, tenant_id, total, created_at,
 ROW_NUMBER() OVER (PARTITION BY tenant_id ORDER BY created_at DESC,id DESC) AS rn,
 SUM(total) OVER (PARTITION BY tenant_id ORDER BY created_at,id
 ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW) AS running_total
 FROM lab_orders WHERE status='paid'
)
SELECT * FROM ranked WHERE rn <= 3;
```
Question: Does the running total include older paid orders not in the final three? Yes, the window is evaluated inside the CTE before outer filtering. Ask learner to predict output on ties and explain why ID is a tie-breaker.

### Warehouse lab: bronze → silver → gold

Input events: order 42 version 1 paid 100.00 USD, duplicate version 1, version 2 refunded 20.00 USD, late arrival of version 1. Bronze retains all four ingested records with source offset, event time, ingestion time and payload. Silver deduplicates by source/event identity, retains valid event history and derives current state by version; quarantine conflicting same-version payloads. Gold publishes gross 100, refund 20, net 80 at explicitly defined currency/date grain (assuming refund attribution to original sale date for this exercise). Alternative refund-date attribution is valid if documented. Never sum different currencies without a conversion policy. Replaying input must not double count. Add tests for late events, delete/tombstone, schema evolution, failed checkpoints, privacy retention and reconciliation. Medallion is a logical architecture, not a requirement to purchase a lakehouse product.

## System design interview case bank

| Case | Required design decisions | Follow-up / scoring evidence |
|---|---|---|
| URL shortener | ID generation, redirects, hot keys, expiry, abuse | Collision handling, cache invalidation, read/write ratio |
| Booking | Capacity invariant, holds, expiration, payment | Two concurrent buyers, late webhook, recovery |
| Notification platform | Preferences, queue, channel adapters, rate limits | Duplicate delivery, provider outage, DLQ replay |
| File import/export | Streaming, validation, staged writes, progress | Million rows, partial failure, retry, safe download |
| Multi-tenant ERP | Tenant boundary, authorization, indexes, audit | Cross-tenant ID, noisy neighbor, approval separation |
| Wallet ledger | Double-entry, integer minor units, idempotency | Concurrent transfers, reconciliation, immutable postings |
| Analytics pipeline | CDC, bronze/silver/gold, grain, quality | Late refund, replay, source deletion, freshness |
| Search service | Index mapping, sync, pagination, relevance | Stale index, reindex, tenant filters |
| Rate limiter | Token bucket/sliding window, atomic counters | Clock skew, distributed state failure, fairness |
| Job scheduler | Lease, retry, dedupe, durable state | Worker crash, lease expiry, overlapping execution |

For each case ask clarifying requirements first; require capacity arithmetic, API and schema, architecture, failure matrix, trade-offs and validation. Score independently across correctness, scalability, reliability, security and communication; do not demand one architecture.

## Sources and books for editorial expansion

Reference candidates below are known resources, not individually live-verified in this review. Agent must verify exact chapter/section, applicable version and claim before publication. Write original explanations, not copied book text.

| Area | Primary documentation / resource | Book |
|---|---|---|
| PHP | https://www.php.net/manual/en/ ; https://www.phpinternalsbook.com/ ; https://www.php-fig.org/psr/ | PHP Objects, Patterns, and Practice — Matt Zandstra |
| OOP/SOLID | https://refactoring.guru/ ; https://martinfowler.com/ | Refactoring (2nd ed.) — Martin Fowler; Agile Software Development, Principles, Patterns, and Practices — Robert C. Martin |
| Patterns | https://refactoring.guru/design-patterns | Design Patterns — Gamma, Helm, Johnson, Vlissides; Head First Design Patterns (2nd ed.) |
| Laravel | https://laravel.com/docs | Laravel: Up & Running — Matt Stauffer (match version) |
| SQL/MySQL | https://dev.mysql.com/doc/refman/8.4/en/ ; https://use-the-index-luke.com/ | High Performance MySQL (4th ed.) — Botros and Tinley; SQL Antipatterns — Bill Karwin |
| MariaDB | https://mariadb.com/kb/en/ | Use engine-specific documentation for plan and locking differences |
| Warehouse | https://www.kimballgroup.com/ ; https://docs.databricks.com/ ; https://debezium.io/documentation/ | The Data Warehouse Toolkit (3rd ed.) — Kimball and Ross |
| Distributed systems | https://microservices.io/ ; https://kafka.apache.org/documentation/ ; https://www.rabbitmq.com/docs | Designing Data-Intensive Applications — Martin Kleppmann (first edition) |
| Architecture | https://martinfowler.com/ | Patterns of Enterprise Application Architecture — Fowler; Domain-Driven Design — Eric Evans; Fundamentals of Software Architecture — Richards and Ford |
| HTTP/security | https://www.rfc-editor.org/rfc/rfc9110 ; https://cheatsheetseries.owasp.org/ ; https://owasp.org/ | Web Application Security — Andrew Hoffman |
| Redis | https://redis.io/docs/latest/ | Designing Data-Intensive Applications |
| Reliability | https://sre.google/books/ ; https://opentelemetry.io/docs/ | Site Reliability Engineering — Google; Release It! — Michael Nygard |
| Testing/delivery | https://docs.phpunit.de/ ; https://docs.docker.com/ | Continuous Delivery — Humble and Farley |
| Algorithms | https://neetcode.io/roadmap ; https://visualgo.net/ | Grokking Algorithms — Aditya Bhargava; Introduction to Algorithms — Cormen et al. |
| System design | https://github.com/donnemartin/system-design-primer | System Design Interview — Alex Xu |

## Career-oriented assessment outcomes

Mid-level evidence: explain a request end-to-end, diagnose N+1 and slow SQL with measurements, implement secure APIs and concurrency-safe writes, test and deploy changes, justify pattern choices. Senior-oriented evidence: reason about ambiguity, data ownership, consistency and recovery, design migration paths, quantify capacity, communicate alternatives and mentor through code review. These are competency signals, not guaranteed job titles. Add mock interview scorecards and portfolio evidence to existing competency paths, without imposing a study schedule.

## Definition of done

Every mapped lesson has substantive mechanism, specific example, distinct question, rubric and references; no placeholder boilerplate. Existing IDs/progress remain intact. New warehouse content is cross-linked to SQL and distributed systems. MySQL and MariaDB applicability is explicit. All executable examples are tested by the agent before being marked verified. Report coverage by track and unresolved gaps. This handoff has not executed PHP/SQL fixtures or inspected the local source tree; do not represent it as a completed implementation.
