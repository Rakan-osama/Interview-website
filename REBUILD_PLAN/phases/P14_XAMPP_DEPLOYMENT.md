# P14 — XAMPP deployment

Prerequisite: P13 closed with evidence.

## Steps

### P14-S01
- [x] Prepare installation under C:\xampp\htdocs\backend-lab (adjust actual path); configure Apache DocumentRoot to public and deny private paths via all host aliases.
- Evidence: record changed files, commands/results and remaining risks in tracker.

### P14-S02
- [x] Configure .env, app key, DB, sessions and local assets; use Composer and Artisan only for setup/maintenance.
- Evidence: record changed files, commands/results and remaining risks in tracker.

### P14-S03
- [x] Import verified content and personal data into final DB; verify phpMyAdmin access and backup/restore.
- Evidence: record changed files, commands/results and remaining risks in tracker.

### P14-S04
- [x] Restart Apache/MySQL and test without artisan serve, queue:work, npm, Node, Redis or Docker; test full workflow.
- Evidence: record changed files, commands/results and remaining risks in tracker.

### P14-S05
- [ ] Write exact installation, update, backup and rollback instructions; produce final delivery report with counts, removed files and test evidence; retain legacy backup.
- Evidence: record changed files, commands/results and remaining risks in tracker.

## Exit gate
Daily usage requires only Apache and MySQL; final acceptance checklist signed off by evidence.

Run relevant regression tests; update tracker and decision log. Do not mark complete on implementation alone. Commit a recoverable checkpoint.
