# P02 — Database and migration

Prerequisite: P01 closed with evidence.

## Steps

### P02-S01
- [ ] Design normalized schema and relationships using the architecture reference; document indexes, unique keys and deletion policies.
- Evidence: record changed files, commands/results and remaining risks in tracker.

### P02-S02
- [ ] Create migrations and deterministic seeders with stable source keys; separate curriculum from personal data.
- Evidence: record changed files, commands/results and remaining risks in tracker.

### P02-S03
- [ ] Build repeatable import command with dry run, transactions, source ID mapping and rejected-row report.
- Evidence: record changed files, commands/results and remaining risks in tracker.

### P02-S04
- [ ] Import content and personal data into a separate database; retain legacy attempts without presenting written grades; map merged lessons explicitly.
- Evidence: record changed files, commands/results and remaining risks in tracker.

### P02-S05
- [ ] Reconcile counts, relationships, completion history and sampled content; test rerun and rollback on disposable DB.
- Evidence: record changed files, commands/results and remaining risks in tracker.

## Exit gate
No silent data loss, duplicate imports or orphaned references; original DB untouched.

Run relevant regression tests; update tracker and decision log. Do not mark complete on implementation alone. Commit a recoverable checkpoint.
