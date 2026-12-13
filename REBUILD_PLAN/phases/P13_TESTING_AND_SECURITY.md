# P13 — Testing and security

Prerequisite: P12 closed with evidence.

## Steps

### P13-S01
- [ ] Run feature/unit tests for installation, migration, routes, progress, questions, notes, tasks, books and dashboard.
- Evidence: record changed files, commands/results and remaining risks in tracker.

### P13-S02
- [ ] Test CSRF, validation, ownership, escaping, Markdown XSS, upload restrictions, private files and PHP runner isolation if enabled.
- Evidence: record changed files, commands/results and remaining risks in tracker.

### P13-S03
- [ ] Test all five pages and contextual flows in real browser across desktop/tablet/mobile; check console and keyboard access.
- Evidence: record changed files, commands/results and remaining risks in tracker.

### P13-S04
- [ ] Review curriculum coverage, source links, code correctness, question duplication and MCQ mappings; reconcile counts.
- Evidence: record changed files, commands/results and remaining risks in tracker.

### P13-S05
- [ ] Record commands, actual results, failures and blockers; fix regressions before closing.
- Evidence: record changed files, commands/results and remaining risks in tracker.

## Exit gate
All mandatory acceptance tests pass; any optional limitation clearly documented.

Run relevant regression tests; update tracker and decision log. Do not mark complete on implementation alone. Commit a recoverable checkpoint.
