# Backend Lab implementation and release evidence

13 December 2026 · Published to local XAMPP · Independent editorial review pending

The supplied specifications are in `enhancement/`. Initial publication rehearsals and browser checks used disposable SQLite databases. After explicit approval, we backed up the local XAMPP application database, applied the three migrations in batch 13 and published the curriculum. The audit passed. A second preview showed all 498 entries unchanged, zero retirements and no conflicts.

## Current publication

[Latest release, verification and remaining work](current-release.md) covers the subsequent update across all 498 sets. The current bank has 2,820 practice questions and 180 exam questions. See the [pre-release quality audit](diversity-audit.md). The earlier release record below describes the initial rollout.

## Initial audit and ownership

[Seed decisions](seeds.tsv) cover BL-001 through BL-124. [Ownership](ownership.tsv) maps each decision to the stable track and lesson keys, question version, primary source and review state. A row can refer to a restored key. [Effective catalog](effective-catalog.tsv) lists the 498 compiled entries, including track exams. [Changed files](changed-files.tsv) lists the working tree changes under the application and scripts. The input package is excluded.

| Measure | Configured baseline | Rehearsed catalog |
| --- | ---: | ---: |
| Active tracks | 78 | 79 |
| Teaching lessons | 434 | 469 |
| Track exams | 29 | 29 |
| Canonical concepts | 184 | 206 |
| Current questions | 2,780 | 2,994 |
| Standalone GoF patterns | 11 | 23 |

The source inventory includes manifests and retired definitions. Counts above use effective active records. The publisher preview reported 22 new lessons, 431 changed entries including 13 restorations, 67 unchanged entries and 65 changed tracks. Its changed count includes creations. It reported zero retirements and 22 new concepts. Immutable questions are versioned separately from lesson changes. The preview adds 498 sets containing 2,994 questions with no version conflict. Historical sets stay accessible by ID and version.

## Implementation batches

1. **Keep and restore.** Preserve the existing Laravel catalog, chapter URLs, guided PHP workspace, lesson tabs, project guides, competency paths and learner state. In `platform/api/app/Domain/Curriculum/FocusedDesign.php` restore Abstract Factory, Prototype, Singleton, Bridge, Composite, Flyweight, Interpreter, Iterator, Mediator, Memento, Template Method and Visitor. Restore PHP Traits at `10-2`. Keep Repository as a separate enterprise pattern. Retain other archive mappings.
2. **Enrich.** Existing lesson files in `platform/api/database/curriculum/tracks/` and the lesson compiler reuse the corresponding authored examples, explanations and verification. The compiler preserves section identifiers. `foundation-questions.php`, `foundation-interviews.php`, `interview-explanations.php` and `exam-reviews.php` contain question and scenario edits. The patterns exam now has 12 questions. Older Laravel track exams advance from version 3 to 4 and retain the prior objective weighting.
3. **Add and link.** Under `platform/api/database/curriculum/`, `workshops/`, `additions/` and `guided/engineering-workshops.php` supply 22 new lessons. They include PHP runtime work, domain modeling, MySQL internals, analytic SQL and a nine-lesson warehouse track. Existing entries remain the owners for related material. The concept seeder links new concepts and claims. Version and source metadata are in `platform/api/config/engineering_sources.php` and `warehouse_sources.php`.
4. **Interview Studio.** `/questions` and `/interview-studio` share a searchable current bank. Sessions pin question IDs. A response may have a confidence rating and follow-up. The server releases keys on explicit reveal. Four self-ratings and a critical misconception flag support review. Skips, saved questions and submitted answers have distinct states. Submitted responses survive reload. In-page drafts survive question switching only. The competency page distinguishes evidence from completion. Self-ratings are learner judgments.
5. **Labs.** `/labs` includes a plan comparison, five code reviews, four standalone design problems and six linked feature guides. The notebook records immutable revisions for 16 definitions in `platform/api/config/engineering_labs.php`. Use synthetic data. The API stores private evidence as text. It does not execute submissions or automatically redact sensitive data.
6. **Publication.** `QuestionSetAudit.php` provides the data for `curriculum:report` and the enhancement command. The preview and real command reject version conflicts, including changes to authored rubrics and option rationales. Three additive migrations introduce interview sessions, items, bookmarks, follow-up responses, lab definitions and runs. Original lesson, question and learner tables retain their identities.

## Validation and limits

- On a new SQLite file, migrations and seeds completed. `php artisan curriculum:validate` accepted 498 entries. `php artisan curriculum:audit --guided-complete --teaching-complete --practice-reviewed-complete` passed for 498 guided entries, 469 teaching and practice entries, 79 track cases, 1,199 interview coverage points and 29 exam lists. A repeat `curriculum:enhance --dry-run` returned 498 unchanged, no new sets, no new concepts, no conflicts and no retirements.
- `curriculum:report --strict` detects exact normalized prompt duplication, repeated model sentences, identical answer fields and a known generic mistake phrase. These checks cannot establish semantic originality, correctness or editorial approval.
- 1,090 current questions are written or artifact-based. There are 604 explicit question follow-ups across all 469 teaching lessons. The difficulty distribution is 2,742 applied, 12 production, 22 junior, 66 mid-level, 130 senior and 22 advanced. Role filters and exercise difficulty describe different things. Some legacy prompts still need calibration, more alternatives and question-specific follow-ups. Some legacy auxiliary content still uses repetitive language and some worked comparisons reuse the related workshop. The compatibility fields should be reviewed alongside the rendered lesson.
- No learner SQL execution is enabled. [MariaDB fixture](fixtures/mariadb-10.4.sql) and [captured output](fixtures/mariadb-10.4-capture.tsv) use an isolated MariaDB 10.4.28 instance with networking disabled. The SQLite plans use SQLite 3.49.2. The [MySQL 8.4 fixture](fixtures/mysql-8.4.sql) is unexecuted because that server was unavailable. Capture each plan on the named engine before comparison. Repeated warm timings are still needed. [MySQL EXPLAIN ANALYZE](https://dev.mysql.com/doc/refman/8.4/en/explain.html) and [MariaDB ANALYZE](https://mariadb.com/docs/server/reference/sql-statements/administrative-sql-statements/analyze-and-explain-statements/analyze-statement) execute a statement. Never run these fixtures against a learner database.
- Before enabling execution, prove isolation from host files, credentials and networking, per-run disposal, time, CPU and memory limits, cancellation and row limits. Browser PHP uses the existing WASM workspace. No arbitrary learner code runs on the API host.
- Independent technical review and full offline browser conflict testing remain open. No AI assessment was added. The display of automated coverage does not confer mastery.

## Test record

These are separate, partly overlapping selections. The entire repository suite was not run.

| Check | Result |
| --- | --- |
| Selected PHPUnit curriculum, publication, historical resume, Studio, workshop, competency and admin checks | 15 passed, 50,575 assertions |
| Stale drafts and notes, retired redirects and practice answer hiding | 4 passed, 62 assertions |
| Restored keys with archived slugs, saved drafts and 78 question IDs | 1 passed, 56 assertions |
| EngineeringWorkshopTest including final balance fixture and reverse insertion order | 3 passed, 14 assertions |
| PHP reference example on XAMPP PHP 8.5 | Observed 2, 4, 4 before the fix and 2, 4, 6 after |
| TypeScript, ESLint, React Vitest and production Vite build | Passed, 17 tests across five files. Build warns about chunks above 250 kB |
| Headless Edge, desktop and mobile | Passed, including keyboard start, question switching, resume, reveal, self-review, lab revision save, review disclosure and legacy routes. Synthetic account removed |
| Strict report and whitespace check | 498 entries, no current strict findings. No tracked diff whitespace findings |

Earlier runs exposed a shortened PKCE explanation, hidden multiple-choice detail, a console-output dependency in the publication check and a keyboard test timeout. The affected checks passed after correction. The guided PHP exercise run also exercised the expected failing starters and fixed examples. Database-backed tests used SQLite and do not establish production MariaDB migration performance or concurrent locking behavior.

## Local publication record

The original rollout created interview_platform_before_studio_20261213_0438.sql. It contains 52 application table definitions and data, 247,279,829 bytes. Its SHA-256 is 2ada2a7c86360e923f69689bce218413a713a62975ad651f1fcdbb72bc805da0. Server events and routines were excluded after MariaDB denied event access. This backup has not been restore-tested.

Before and after publication, the original 501 lesson IDs, legacy keys and slugs matched. Row hashes matched for all 12,368 original questions, 21,276 options, 19,600 rubric criteria, two users, 16 attempts, 12 practice attempts, 67 responses, 12 drafts, one learning note and one study task. That release contained 15,362 question rows including history. Learner data and backup files stay outside version control.

The app shell now has a scrolling navigation region between the brand and account controls. Dashboard shortcuts expose the interview studio, bank and labs without opening the mobile menu. Desktop and mobile navigation tests run against the isolated browser account.

## Future releases and recovery

Obtain approval for live changes. Take a verified backup, rehearse restoration, review migrations and compare the preview with this inventory. Apply the additive migrations before enabling the new UI or API. Rerun the read-only report and preview immediately before any approved publication. Resolve every immutable-set conflict at source with a new version. After publication rerun the strict coverage audit, check the 13 restored routes and historical attempts, and confirm another preview is empty. Review content hashes in the editorial queue.

If rollout fails, disable the new entry points and restore the compatible application build. Preserve the additive tables, saved revisions, attempts and new question rows. Roll back content through reviewed forward corrections and newer question versions. A destructive migration rollback would discard new learner work. Reconcile intervening writes before any recovery from backup.
