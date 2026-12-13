# P00 — Audit and backup

Prerequisite: none; read root requirements first.

## Steps

### P00-S01
- [ ] Inspect actual repository and runtime; identify Laravel root, Next.js routes, Drizzle schema, worker dispatches, xampp-api, packages, content sources and database engines.
- Evidence: record changed files, commands/results and remaining risks in tracker.

### P00-S02
- [ ] Inventory every root file and classify KEEP/EXTRACT/REWRITE/ARCHIVE/REMOVE with references and reason; include hidden folders and generated dependencies.
- Evidence: record changed files, commands/results and remaining risks in tracker.

### P00-S03
- [ ] Export lessons, questions, answers, attempts, progress, notes and assets with stable identifiers and counts; identify conflicting sources of truth.
- Evidence: record changed files, commands/results and remaining risks in tracker.

### P00-S04
- [ ] Create Git checkpoint and database/file backups outside htdocs; test restore on disposable database.
- Evidence: record changed files, commands/results and remaining risks in tracker.

### P00-S05
- [ ] Write source-to-target mapping, dependency graph, risk register and baseline screenshots; record actual PHP, Apache, DB versions and ports.
- Evidence: record changed files, commands/results and remaining risks in tracker.

## Exit gate
Verified restore, reconciled inventory and approved non-destructive migration strategy.

Run relevant regression tests; update tracker and decision log. Do not mark complete on implementation alone. Commit a recoverable checkpoint.
