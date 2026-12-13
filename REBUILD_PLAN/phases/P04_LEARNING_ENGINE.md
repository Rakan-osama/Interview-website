# P04 — Learning engine

Prerequisite: P03 closed with evidence.

## Steps

### P04-S01
- [ ] Implement domain/track/group/lesson relationships and routes; optional prerequisites never lock navigation.
- Evidence: record changed files, commands/results and remaining risks in tracker.

### P04-S02
- [ ] Build track cards with title, description, lesson counts, progress, level and Open/Continue; no Interview button or question-bank redirect.
- Evidence: record changed files, commands/results and remaining risks in tracker.

### P04-S03
- [ ] Build track detail with groups, lesson statuses, review links and practical exercises.
- Evidence: record changed files, commands/results and remaining risks in tracker.

### P04-S04
- [ ] Build lesson reader with compact heading, flexible content sections, references, previous/next, notes and questions.
- Evidence: record changed files, commands/results and remaining risks in tracker.

### P04-S05
- [ ] Implement explicit Mark as Completed and undo, idempotent persistence and last-opened lesson; never auto-complete from quiz or scroll.
- Evidence: record changed files, commands/results and remaining risks in tracker.

## Exit gate
Free navigation and accurate manual progress survive reload; all questions remain contextual.

Run relevant regression tests; update tracker and decision log. Do not mark complete on implementation alone. Commit a recoverable checkpoint.
