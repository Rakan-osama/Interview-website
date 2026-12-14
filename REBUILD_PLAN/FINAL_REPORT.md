# Backend Lab delivery report

The replacement runs at [127.0.0.1:8181](http://127.0.0.1:8181/login) through XAMPP Apache 2.4.56, PHP 8.5.0, Laravel 13.46.0, Blade, Bootstrap 5.3.8 and MariaDB 10.4.28. Daily use requires starting Apache and MariaDB. The replacement is installed in `backend-lab/` and Apache serves `backend-lab/public`. The original application remains on port 8080.

## Architecture and dependency disposition

| Area | Original | Replacement |
|---|---|---|
| Application | Laravel 12 API and React/Vite SPA under `platform/`. Separate working trees include a Next/vinext/Cloudflare path and a PHP progress connector. | Laravel MVC, Blade, Bootstrap, Eloquent and small browser JS modules. The five primary destinations are Dashboard, Learning Tracks, My Notes, My Tasks and Books. |
| State | Two audited MariaDB schemas, SQLite test snapshots and a configured D1 code path. | One dedicated application schema with 13 migrations and 28 tables. The original owner IDs and record identities are mapped through stable source keys. |
| Runtime | SPA build tooling, database queue jobs, rich editors and in-browser PHP tooling. | Apache and MariaDB serve the site. Bootstrap, Bootstrap Icons and CodeMirror 5 with selected modes ship as static files. Sessions are encrypted in MariaDB. Composer and Artisan are used for setup and maintenance. |
| Cleanup | Legacy application trees, original assets, dependency manifests and databases remain available for recovery. | Removed the starter inspiration command, unused queue backend configuration, Mockery, Hamcrest and unused Composer plugin allowances from the replacement. Kept Laravel, the synchronous connection, the importer, the exercised dev test stack, and the licensed static assets. |

The checked-in lock contains 74 runtime packages and 28 development packages. Static assets have 22 verified hashes, including three licenses. The original tracked application files match the P00 checkpoint. The detailed audited inventory and the rationale behind the measured cleanup are recorded in [P00](P00.md) and [P12](P12.md).

## Curriculum and preserved data

| Record | Original | Final and disposition |
|---|---:|---|
| Lessons | 523 | 547 total. Rewrote 498 originals and added 24 lessons to cover the published 204-topic baseline. Kept 25 archived originals, 8 with successors and 17 without. |
| Published lesson levels | | 32 Junior, 468 Mid-Level, 22 Senior. The 522 lessons span 79 of 83 tracks and 9 of 10 domains. The other tracks and domain remain in the database for archive references. |
| Questions and variants | 15,404 source questions | 15,404 questions and 15,467 variants. The extra 63 variants are curated. |
| Answer options | 27,048 | 27,188, including 140 curated options. |
| Practice disposition | | 6,830 duplicate links and 2,408 editorial withdrawals. These overlap. The current query finds 6,050 distinct routine variants attached to active lessons. The source records remain addressable or archived according to their lesson disposition. |
| Personal data | 2 users, 1 learning note, 1 study task, 12 lesson drafts and historical practice | Identities, note, task and drafts carried forward. 146 owner-linked archival records. 44 historical MCQ attempts with 45 selected options reconciled, including 31 correct and 13 incorrect. Written feedback stays private and outside grading. |
| Books | No reading states to transfer | 11 verified editions, 33 book-to-track links and 16 book-to-skill links. Reading progress starts empty. |

The original exports also retain educational metadata, visuals, archival assessment payloads and the separate unassigned profile. Only records with provable ownership or curriculum mappings were imported into the corresponding live features. [Migration evidence](P02.md) · [Topic matrix](published-coverage.csv) · [Curriculum evidence](P05.md) · [Question evidence](P06.md)

## Verified features

| Section | Behavior verified in the deployed workspace |
|---|---|
| Dashboard | Actual learner progress, zero-state and completion undo, bookmarks, latest MCQ review signals and optional recommendations. Creating a suggested task requires confirmation. |
| Learning Tracks | Free navigation, stable lesson and review routes, manual progress, contextual written drafts and reference reveal, immediate MCQ feedback, and the shared highlighted editor. |
| My Notes | Owner-only notes, search, tags, pinning, contextual links, Markdown and code display, and recoverable deletion. |
| My Tasks | Three persistent statuses, pointer and keyboard moves, task ordering, and explicitly confirmed suggestions. |
| Books | Publisher-backed edition metadata, reading plans, page and chapter progress, completion, and contextual notes and tasks. |

## Acceptance and recovery evidence

- The final regression suite passed **34 tests and 721 assertions**. A fresh MariaDB schema ran all 13 migrations. Live security checks covered ownership, CSRF, validation, escaping, session rotation, private file protection and the upload and PHP execution boundaries. The locked Composer audit found zero advisories or abandoned packages. [Security and test evidence](P13.md)
- All **61 curriculum verifier groups** passed. That includes 246 executable PHP examples, 276 documentation-reviewed design exercises, 46 curated PHP fixture cases and the published topic mapping. The two database copies passed 19 count and 41 foreign-key checks. [Curriculum verification scope](P13.md)
- Edge ran the five primary and nine contextual pages at **1440, 1024, 768 and 390 CSS pixels**, with keyboard navigation and zero application console or request errors in the full P13 matrix. The P14 post-restart HTTP and Edge checks exercised persistence across all five sections. Local screenshots are beneath `backups/P00-20261213/` in the P13 Edge matrix and the P14 dashboard, practice, notes, board and books run directories. Detailed run locations and results are in [P13](P13.md) and [P14](P14.md).
- Apache and MariaDB restarted, health and login returned 200, and local phpMyAdmin displayed the final schema. The final MariaDB backup restored **28 tables and 59,117 rows** into a new schema and produced a byte-identical re-export. [Deployment and restore evidence](P14.md)
- Original recovery is retained under `backups/P00-20261213/`. The original SQL restore covered 59 tables and 82,830 rows. The original Git bundle, both SQL dumps, the local file tar and two manifests passed their stored hashes. The replacement recovery set under `backups/P14-20261214/` holds the current SQL dump, configuration, storage archive, Git bundle and SHA-256 manifest. Both sets contain private material and are on the same machine. [Original recovery drill](P00.md)

## Operation and known limits

- [Installation, update, backup and rollback instructions](../backend-lab/README.md)
- [Signed-off acceptance checklist](07_ACCEPTANCE_CRITERIA.md) and [phase tracker](05_PROGRESS_TRACKER.md)

PHP examples use local CLI execution and documented expected results. Design cases were reviewed against their references. The original questions, options and history were reconciled for preservation. Individual exercise and distractor validation is scoped to the curated variants and the documented legacy template and duplicate checks. The deployed replacement is intended for the local Windows/XAMPP host.
