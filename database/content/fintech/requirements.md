# Fintech content and assessment requirements

# PART FIVE — REAL-WORLD PRODUCTION PROBLEMS

Create an independent section named **Fintech Engineering Scenarios**.

Every scenario must explain the problem, its root cause, potential financial impact, incorrect approaches, recommended engineering solutions, trade-offs, PHP/Laravel implementation, and testing strategy.

Mandatory scenarios:

1. A user has 1,000 EGP and submits two concurrent withdrawals of 800 EGP.
2. A customer clicks the payment button five times.
3. A payment succeeds externally, but the API request times out.
4. The database transaction succeeds, but publishing the event fails.
5. The application crashes after receiving money but before updating the transaction status.
6. A payment webhook arrives three times.
7. A payment success webhook arrives after a failure event.
8. Two workers process the same financial job simultaneously.
9. A customer receives an incorrect duplicate refund.
10. A refund is requested while the original payment is still pending.
11. Two partial refunds together exceed the original captured amount.
12. A transaction is recorded in the ledger but missing from the provider's report.
13. A bank statement contains a payment missing from the internal system.
14. A provider settles an incorrect amount.
15. A wallet's stored balance differs from its ledger balance.
16. A database deadlock occurs during a money transfer.
17. A distributed lock expires before the financial operation completes.
18. A database replica returns an outdated account balance.
19. A payment provider becomes unavailable during peak hours.
20. A provider reports an unknown outcome for a payment.
21. A failed payment is incorrectly retried through another provider.
22. One step of a distributed transfer fails after another step succeeds.
23. A chargeback causes a merchant balance deficit.
24. A customer's authorization hold expires.
25. Multiple currencies introduce rounding differences.
26. A fraudulent transaction is detected after settlement.
27. A user's account is frozen while a withdrawal is pending.
28. A payment service is overwhelmed with millions of requests.
29. A merchant account becomes a database hotspot.
30. A message broker goes offline during payment processing.
31. A financial system requires recovery from a failed database backup.
32. A new deployment introduces incorrect fee calculations.
33. A schema migration locks a critical transactions table.
34. Financial reports disagree with the general ledger.
35. A settlement file is imported twice.
36. An employee attempts an unauthorized manual balance adjustment.
37. A financial report misses transactions around midnight.
38. A financial event arrives months after the relevant accounting period closes.
39. A provider changes its API response schema unexpectedly.
40. A service failover creates conflicting transaction records.
41. A user disputes a transaction that was partially refunded.
42. A scheduled loan payment job runs twice.
43. A loan is partially repaid before the installment due date.
44. An FX quote expires while a transfer is being processed.
45. A high-risk payment requires human approval, but the approval service is unavailable.
46. An operational rollback must preserve payments already committed.
47. A customer's sensitive data accidentally appears in logs.
48. A batch payout partially succeeds.
49. A financial event is replayed during disaster recovery.
50. A data warehouse calculation disagrees with financial source-of-truth records.

Do not treat retries, locks, queues, compensation, or eventual consistency as universal solutions. Explain when each solution is appropriate and what guarantees it actually provides.

---

# PART SIX — HANDS-ON PROJECTS AND INTERACTIVE LABS

## Project 1: Money Calculation Library — Junior

Build a reusable PHP Money value object that supports:

- Currency and amount.
- Addition and subtraction.
- Currency validation.
- Rounding policies.
- Percentage fees.
- Monetary allocation.
- Unit tests.

## Project 2: Digital Wallet API — Junior

Build a Laravel wallet system with:

- Wallet creation.
- Top-ups.
- Withdrawals.
- Internal transfers.
- Transaction history.
- Balance validation.
- Database transactions.
- API documentation.

## Project 3: Payment Gateway Integration — Junior to Mid-Level

Build a sandbox payment integration supporting:

- Payment creation.
- Authorization and capture.
- Payment verification.
- Webhook authentication.
- Refunds.
- Idempotency.
- Provider error handling.

## Project 4: Double-Entry Ledger — Mid-Level

Implement a reusable ledger engine supporting:

- Chart of accounts.
- Balanced journal entries.
- Immutable postings.
- Transaction fees.
- Account balances.
- Reversals.
- Pending and posted funds.
- Historical balance calculation.
- Financial integrity tests.

## Project 5: Concurrent Transfer System — Mid-Level

Build a system that safely processes concurrent withdrawals and transfers.

Compare:

- Unsafe balance updates.
- Pessimistic locking.
- Optimistic locking.
- Atomic conditional updates.

Simulate thousands of concurrent requests and verify financial invariants using automated tests.

## Project 6: Reconciliation Engine — Mid-Level

Build an automated financial reconciliation service that:

- Imports synthetic bank and provider statements.
- Compares internal and external transactions.
- Detects missing, duplicated, and mismatched transactions.
- Generates exception reports.
- Supports safe manual review.
- Reconciles settlements.

## Project 7: Loan and BNPL Engine — Mid-Level

Implement:

- Loan schedules.
- Installment calculations.
- Repayments.
- Partial repayments.
- Early settlement.
- Refund adjustments.
- Financial ledger integration.

## Project 8: Fraud Detection and Risk Engine — Mid-Level

Implement:

- Configurable risk rules.
- Transaction limits.
- Velocity checks.
- Risk scores.
- Review queues.
- Restricted transaction workflows.
- Auditable risk decisions.

## Project 9: Distributed Payment Platform — Senior

Design and implement a platform containing:

- API Gateway.
- Payment Service.
- Wallet Service.
- Ledger Service.
- Risk Service.
- Reconciliation Service.
- Notification Service.
- Message broker.
- Transactional outbox.
- Idempotent consumers.
- Saga orchestration.
- Observability.

Begin with a modular monolith and demonstrate how selected components can evolve into independently deployed services.

## Project 10: Production-Ready Fintech Platform — Senior Capstone

Combine the previous projects into a realistic financial platform.

Include:

- Architecture diagrams.
- Database ERD.
- Financial transaction sequence diagrams.
- API documentation.
- Threat model.
- Failure mode analysis.
- Automated tests.
- Load testing results.
- CI/CD pipeline.
- Monitoring dashboards.
- Reconciliation reports.
- Disaster recovery runbook.
- Architecture decision records.

All projects must use synthetic financial data and simulated or sandbox providers. Never use real customer financial information or real money.

---

# PART SEVEN — LESSON CONTENT STRUCTURE

Every lesson must contain:

1. Learning objectives.
2. Required prerequisites.
3. Why the concept matters in fintech.
4. Beginner-friendly explanation.
5. Deep technical explanation.
6. Realistic financial business scenario.
7. Visual diagram where helpful.
8. Financial or technical invariants.
9. PHP implementation.
10. Laravel implementation where relevant.
11. MySQL schema or SQL examples where relevant.
12. Incorrect implementation examples.
13. Correct implementation examples.
14. Common mistakes.
15. Production failure scenarios.
16. Performance and scalability considerations.
17. Security considerations.
18. Trade-offs and alternative solutions.
19. Automated testing examples.
20. Interview questions.
21. Practical assignments.
22. Official references.
23. Lesson summary.

Do not generate shallow content or repeat the same generic explanation across multiple lessons.

Financial examples must identify:

- Currency.
- Amount units.
- Transaction IDs.
- Expected balances.
- Debit and credit entries when applicable.
- Expected outcomes after success and failure.

---

# PART EIGHT — INTERVIEW QUESTION SYSTEM

Create a large interview question bank covering every lesson.

For each lesson, generate at least 15 unique questions, categorized as:

### Junior — 5 questions

- Conceptual understanding.
- Basic financial knowledge.
- Simple code reading.
- Basic implementation.
- Common mistakes.

### Mid-Level — 5 questions

- Real business scenarios.
- Database design.
- Debugging.
- Concurrency and financial correctness.
- Implementation trade-offs.

### Senior — 5 questions

- System design.
- Architecture decisions.
- Production incidents.
- Distributed failure scenarios.
- Scalability, reliability, and security.

Tag stretch questions that require knowledge from later modules and identify their prerequisites.

Every question must include:

- Question title.
- Full question.
- Difficulty level.
- Associated module and lesson.
- Question type.
- Professional model answer.
- Detailed explanation.
- Common incorrect answers.
- Evaluation criteria.
- Follow-up questions.
- Code or SQL solution when applicable.
- Time and space complexity when relevant.
- Alternative solutions and trade-offs.

Use multiple question formats:

- Multiple choice.
- True or false with explanation.
- Open-ended questions.
- Code output prediction.
- Debugging exercises.
- SQL challenges.
- System design questions.
- Incident investigations.
- Financial calculation problems.
- Code review exercises.

Allow the student to submit their own answer before revealing the professional answer.

Add interview practice filters by difficulty, module, topic, and completion status.

---

# PART NINE — MANDATORY INTERVIEW BENCHMARK QUESTIONS

## Junior

1. Why should money not be represented using floating-point numbers?
2. What is the difference between a debit and a credit?
3. What is double-entry accounting?
4. What is the difference between available and posted balances?
5. What is the difference between payment authorization and capture?
6. What is the difference between clearing and settlement?
7. Why do financial applications need database transactions?
8. How can you transfer money between two wallets safely?
9. What is the difference between a payment refund and a chargeback?
10. What is a payment webhook?
11. Why should financial transaction history be immutable?
12. How would you validate a currency amount?
13. What is KYC?
14. What is PCI DSS?
15. How do payment service providers interact with merchants and banks?

## Mid-Level

1. How would you prevent concurrent withdrawals from overdrawing a wallet?
2. How would you design an idempotent payment endpoint?
3. What happens when a payment provider succeeds but your request times out?
4. How would you process duplicate webhooks?
5. How would you handle out-of-order payment events?
6. Design a double-entry accounting ledger using MySQL.
7. How do you prevent concurrent partial refunds from exceeding the original payment?
8. How would you reconcile internal transactions with bank statements?
9. How do you recover from a deadlock during a transfer?
10. What happens if a queue job executes twice?
11. How do you safely reserve funds?
12. How would you rebuild a wallet balance from ledger history?
13. How do you handle financial rounding differences?
14. When would you use optimistic instead of pessimistic locking?
15. Design a payment gateway abstraction supporting multiple providers.

## Senior

1. Design a digital wallet platform serving ten million users.
2. Design a financial ledger capable of processing high transaction volumes without compromising integrity.
3. How would you implement effective exactly-once financial outcomes over at-least-once message delivery?
4. How would you handle payment processing across multiple microservices?
5. When would you use a Saga, and when would you avoid it?
6. How do you guarantee financial correctness during a database failover?
7. How would you recover from a network partition during a distributed transfer?
8. How would you implement reliable payment provider failover?
9. How would you design a real-time financial fraud monitoring platform?
10. How do you scale a ledger containing billions of journal entries?
11. How would you perform cross-shard financial transfers?
12. How would you migrate a production financial database with zero downtime?
13. How would you investigate a system-wide ledger imbalance?
14. How would you restore financial services after a major incident?
15. How would you prevent double-spending across distributed systems?
16. How do you balance availability and consistency in a payment platform?
17. How would you design a multi-currency ledger?
18. How would you design settlement and reconciliation for multiple payment providers?
19. How would you safely deploy a change to financial calculation logic?
20. Design a complete payment orchestration platform with monitoring, security, and failure recovery.

---

# PART TEN — ASSESSMENT AND PROGRESSION

Create level-based examinations.

### Junior Examination

Evaluate:

- Financial foundations.
- Accounting.
- PHP monetary calculations.
- SQL transactions.
- Basic payment lifecycles.
- Wallet API implementation.

### Mid-Level Examination

Evaluate:

- Ledger design.
- Concurrency.
- Idempotency.
- Webhooks.
- Reconciliation.
- Financial security.
- Queue reliability.
- Financial failure recovery.

### Senior Examination

Evaluate:

- Distributed architecture.
- Financial system design.
- Scalability.
- Reliability.
- Production debugging.
- Incident management.
- Disaster recovery.
- Architectural trade-offs.

Each examination must contain theoretical questions, coding exercises, debugging scenarios, and system design problems appropriate to the level.

Calculate readiness using actual assessment results, completed labs, and demonstrated competencies.

Do not assume that completing a certain number of lessons automatically makes someone a senior engineer.

Preserve free navigation between lessons.

---

# PART ELEVEN — BACKEND LAB INTEGRATION

Inspect the existing Backend Lab project before implementing this track.

Reuse the existing:

- Learning track models.
- Lesson models.
- Question bank.
- Quiz system.
- Progress system.
- Grades system.
- Interview practice section.
- Interactive code examples.
- Labs.
- Notes.
- Tasks.
- Dashboard analytics.
- Existing visual design system.

Requirements:

- Create one new track with properly ordered modules and lessons.
- Use a finance-themed emerald or teal track accent.
- Use appropriate Lucide icons.
- Add Junior, Mid-Level, Senior, and Specialized difficulty categories.
- Provide a visual track roadmap.
- Add module progress indicators.
- Add question difficulty filters.
- Add fintech interview readiness analytics.
- Support search across lessons and questions.
- Use the existing PHP syntax highlighting.
- Do not create a separate Laravel project or database.
- Do not remove or overwrite existing educational content.
- Avoid unnecessary schema changes.
- Make seeders and import operations idempotent.

---

# PART TWELVE — CONTENT QUALITY AND RESEARCH

Prioritize official and authoritative documentation:

- PCI Security Standards Council.
- OWASP.
- FATF.
- ISO 20022.
- Central Bank of Egypt.
- Egyptian Financial Regulatory Authority.
- Official payment provider documentation.
- Laravel documentation.
- MySQL documentation.
- Financial ledger engineering documentation.
- Established distributed systems engineering resources.

Differentiate universal engineering principles from provider-specific and jurisdiction-specific behavior.

Do not invent API capabilities, financial regulations, interview answers, accounting rules, or performance benchmarks.

Do not claim that the educational projects are legally compliant, certified, or ready to handle real money.

---

# PART THIRTEEN — EXECUTION PLAN

Do not attempt to generate the entire track in one operation.

## Phase 1: Audit

- Inspect the current project.
- Understand the existing learning content structure.
- Identify overlaps with existing backend tracks.
- Create a curriculum manifest containing all modules, lesson titles, difficulty levels, dependencies, and question requirements.

## Phase 2: Track Structure

- Create the fintech track.
- Create all module structures.
- Add the ordered lesson manifest.
- Validate navigation and progress integration.

## Phase 3: Junior Content

Generate the Junior modules in controlled batches.

Complete lessons, examples, questions, and labs before marking a batch as finished.

## Phase 4: Mid-Level Content

Generate the Mid-Level modules with deeper implementations and production scenarios.

## Phase 5: Senior Content

Generate Senior architecture, reliability, distributed systems, and engineering decision lessons.

## Phase 6: Specialized Modules

Generate lending, BNPL, payment orchestration, cross-border payments, banking integration, data engineering, regulatory awareness, and specialized domain content.

## Phase 7: Projects and Scenarios

Implement practical labs, financial failure simulations, and the capstone project.

## Phase 8: Assessments

Generate the interview question bank, level examinations, assessment rubrics, and readiness analytics.

## Phase 9: Quality Assurance

Verify:

- Financial calculation correctness.
- Accounting entry correctness.
- Lesson completeness.
- Question and answer accuracy.
- Code execution.
- Duplicate content.
- Source credibility.
- Module dependencies.
- Working navigation.
- Existing application regression tests.
- Database integrity.

Maintain a progress manifest that records which modules and lessons are completed, validated, or still pending.

Continue working phase by phase until the track is complete.

---

# FINAL ACCEPTANCE CRITERIA

The completed track must provide:

- All 32 modules.
- All 544 listed lesson topics.
- At least 8,160 unique categorized practice and interview questions.
- Detailed professional answers.
- At least 50 real-world financial engineering scenarios.
- 10 progressive practical projects.
- Junior, Mid-Level, and Senior examinations.
- Fintech-specific progress tracking.
- Accurate financial examples.
- Executable PHP/Laravel and SQL examples.
- Architecture diagrams.
- Production failure simulations.
- Official references.

Prioritize accuracy, depth, and useful practice over generating content quickly.

The ultimate goal is to help me explain financial architectures professionally in interviews, debug financial production problems, implement reliable monetary operations, and understand the business requirements behind fintech software.
