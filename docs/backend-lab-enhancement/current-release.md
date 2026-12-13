# Backend Lab · 13 December 2026

## Published scope

All 498 active sets in local XAMPP match the effective compiled source by stable lesson key and current version. The release contains 469 teaching lessons and 29 exams across 79 tracks. The current bank exposes 2,820 questions for practice and reserves 180 for exams. The database retains 15,404 questions across all versions. Six sets advanced, adding 42 rows and retaining the 36 prior rows.

[Before the release](diversity-audit.md) · [All current sets](effective-catalog.tsv) · [Seed ownership](ownership.tsv)

## Implementation and follow-up plan

| Classification | Scope and owner | Result and next check |
| --- | --- | --- |
| KEEP | Existing Laravel publisher, authenticated routes, canonical lesson IDs, React lesson tabs, historical question keys | Snapshot comparison preserved 523 lesson identities including archives, 15,362 prior questions, 26,988 options, 21,565 rubric rows, two users, 16 attempts, 14 practice attempts, 12 drafts, 67 responses, one note and one task. |
| ENRICH | platform/api/app/Domain/Curriculum/Catalog/LessonContentCompiler.php | Replaced imported failure guidance in 398 active entries with existing lesson artifacts, distractor rationales, checks and outcomes. Check prompts now include their input. Editorial work remains on independent examples and avoiding overlap with assessment. |
| ADD | platform/api/database/curriculum/interview-variants.php | New cases for 1-3, 1-2, 5-0 and 14-4 at v11, distributed-systems:outbox-replay at v9 and sql-analytics:window-frames at v6. Each set has seven items. Reviewers should independently check the changed constraints, resolution and scoring weights. |
| MERGE-LINK | platform/api/app/Http/Controllers/PracticeController.php and platform/web/src/features/curriculum/PracticeStage.tsx | Open the latest published set by default and keep prior saved attempts under history. Twelve of the original fourteen attempts used older versions. |
| ADD | platform/api/app/Domain/Assessment/InterviewSelection.php and platform/api/app/Http/Controllers/InterviewController.php | Track exposure, prefer unseen families and use objective decisions and self-review for adaptive selection. Session IDs pin issued versions. Sealed sessions hold answers until all items have been submitted or skipped. |
| ENRICH | platform/web/src/features/shell/AppShell.tsx, features/curriculum/TrackPage.tsx and features/interview | Navy navigation, teal states, light cards, collapsible groups, independent scrolling, visible set versions, sealed mock links and recovery navigation on unknown paths. |
| KEEP | Existing lab notebook and fixtures | Keep database execution isolated from learner data. Query execution remains disabled pending sandbox validation. |

## Technical review

The runtime remains PHP 8.5 and Laravel 12. The [PHP support table](https://www.php.net/supported-versions.php) lists 8.6. The [Laravel 13 release notes](https://laravel.com/php/docs/releases) describe the newer framework. The [queue documentation](https://laravel.com/docs/13.x/queues) covers commit timing. Durable delivery is a separate application concern. [Eloquent relationships](https://laravel.com/php/docs/eloquent-relationships) document the keys required in restricted projections. [PHP variance](https://www.php.net/manual/en/language.oop5.variance.php) covers compatible type signatures. Contract tests check observable behavior.

The statement example uses [MySQL 8.4 window frames](https://dev.mysql.com/doc/refman/8.4/en/window-functions-frames.html). [MySQL 8.4](https://dev.mysql.com/doc/refman/8.4/en/explain.html) and [MySQL 9.7](https://dev.mysql.com/doc/refman/9.7/en/explain.html) differ in JSON support for measured plans. [MariaDB ANALYZE FORMAT=JSON](https://mariadb.com/docs/server/reference/sql-statements/administrative-sql-statements/analyze-and-explain-statements/analyze-format-json) has its own runtime fields. See the [MariaDB maintenance policy](https://mariadb.org/about/) for the 12.3 LTS line. The SQL fixtures remain labeled by measured engine and version. The 10.4.28 capture cannot stand in for results on a newer engine. [React versions](https://react.dev/versions) documents the current UI release line. No dependencies were upgraded.

## Quality limits and next batches

Automated version checks and coverage audits passed. Independent editorial review is pending. There are 610 explicit follow-ups. Most sets still have six items and 2,742 questions retain the broad applied label. Only six families gained new independently authored scenario variants in this release. The bank includes pending material. No automated process marks it reviewed. Selection uses option correctness, exposure and rubric ratings. It cannot infer reasoning from free text or certify mastery.

1. Review the three near-duplicate pairs in the baseline, repeated direct answers and generic foundation follow-ups. For every change publish a new version and replay a historical attempt in SQLite.
2. Add distinct diagnosis, counterexample and verification variants to remaining families. Preserve base weights where scoring changes have no approval. Check written alternatives and partial credit with a second reviewer.
3. Extend the interface tests to keyboard-only and screen reader journeys, offline resumption and external source availability. The catalog link checker verifies internal destinations through Laravel and the browser script exercises the sidebar and representative lesson journeys.
4. Verify captured MySQL and newer MariaDB outputs separately in disposable environments. Recheck remaining claims against the appropriate primary reference before marking a lesson technically reviewed.

## Verification record

- Local XAMPP migration batch 14 applied. The repeat preview reported 498 unchanged entries, no creations, no retirements, no pending sets and zero conflicts. The strict report returned zero findings. The coverage audit counted 1,199 interview points and 79 track cases.
- Twenty selected PHP tests passed across the original run and targeted reruns. Five initially failed. The fixes aligned transfer and variant assertions with authored answers, removed duplicate exercise execution from the test and separated request counters for interview starts, responses and lab submissions. The nine-test rerun passed 5,632 assertions. A later studio rerun passed 680 assertions. The runs overlap.
- TypeScript, ESLint, 17 frontend tests and Vite build passed. Vite warned about chunks over 250 kB. The local tracks page and its current hashed script returned HTTP 200.
- Edge desktop and mobile smoke flows passed on SQLite. The links-only check opened 20 sidebar destinations and checked unknown path recovery. The PHP catalog checker resolved 79 tracks, 498 lesson and exam paths, 206 concepts, 16 guides and seven projects.
- External source URLs were sampled. Full external reachability, cross-browser coverage, live learner account interaction and the entire repository test suite were outside this verification run.
- The final Edge track run confirmed the LSP version badge, sealed mock link, filtered variant and update notice. After the last integrity check, seven approved application backups and the temporary SQL and JSON verification pair were removed. Only the two MySQL repair items remain in the backups directory. There is no application rollback dump there.
