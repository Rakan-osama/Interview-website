# P01 — Clean Laravel foundation

Prerequisite: P00 closed with evidence.

## Steps

### P01-S01
- [ ] Create a fresh Laravel application in a separate working directory using a PHP-compatible supported version; do not overwrite legacy repository.
- Evidence: record changed files, commands/results and remaining risks in tracker.

### P01-S02
- [ ] Configure Blade, Bootstrap 5, local CSS/JS/icons and static editor assets; no React, SPA, separate API, Node runtime, Redis or Docker dependency.
- Evidence: record changed files, commands/results and remaining risks in tracker.

### P01-S03
- [ ] Set up web routes, controllers, Eloquent, form requests, sessions and simple authentication if needed; preserve personal data protection.
- Evidence: record changed files, commands/results and remaining risks in tracker.

### P01-S04
- [ ] Trace and replace required queue jobs with bounded synchronous operations or explicit maintenance imports; test uploads without workers.
- Evidence: record changed files, commands/results and remaining risks in tracker.

### P01-S05
- [ ] Create local Apache virtual host targeting public; block default localhost access to private project paths; verify XAMPP compatibility early.
- Evidence: record changed files, commands/results and remaining risks in tracker.

## Exit gate
Fresh application runs on Apache/MySQL with no serve, queue or frontend dev processes.

Run relevant regression tests; update tracker and decision log. Do not mark complete on implementation alone. Commit a recoverable checkpoint.
