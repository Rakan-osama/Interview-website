# P12 — Cleanup and performance

Prerequisite: P11 closed with evidence.

## Steps

### P12-S01
- [ ] Reconcile legacy file inventory against new application; extract useful assets/content before removal.
- Evidence: record changed files, commands/results and remaining risks in tracker.

### P12-S02
- [ ] Remove unused React/Next/Drizzle/Cloudflare/worker/Docker/monorepo tooling from final app; keep original archive until acceptance.
- Evidence: record changed files, commands/results and remaining risks in tracker.

### P12-S03
- [ ] Remove dependencies through package managers; preserve Laravel-required files, lockfile, tests, licenses and git history.
- Evidence: record changed files, commands/results and remaining risks in tracker.

### P12-S04
- [ ] Measure query counts and page timings; fix N+1, use pagination, eager loading, indexes and lazy editors.
- Evidence: record changed files, commands/results and remaining risks in tracker.

### P12-S05
- [ ] Consolidate documentation into README and necessary references; keep backups and planning outside public web root.
- Evidence: record changed files, commands/results and remaining risks in tracker.

## Exit gate
No unnecessary runtime dependencies; measured performance and removal evidence recorded.

Run relevant regression tests; update tracker and decision log. Do not mark complete on implementation alone. Commit a recoverable checkpoint.
