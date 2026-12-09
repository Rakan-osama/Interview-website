# Interview Platform

An English-only backend interview-preparation platform containing 78 active learning tracks, 463 entries (434 teaching lessons and 29 track exams), 184 canonical concepts, 7 ordered competency paths, 16 feature-design guides, 12 resources, and 7 applied projects.

The platform teaches concepts before interview practice, with worked examples, separate transfer scenarios, prerequisites, vocabulary, persistent learner answers, and progress tracking. Junior, Mid-level, and Senior Backend paths reuse the same lessons alongside delivery, caching, security, and relational-data competency hubs. Concepts have explicit definitions and example owners rather than inheriting content from an arbitrary linked lesson.

## Applications

- `platform/api`: Laravel REST API, Sanctum session authentication, MariaDB persistence, curriculum revisions, and queued assessments.
- `platform/web`: React/Vite SPA with route-level loading, offline mutation support, structured lesson pages, progress, projects, and CMS features.
- `scripts`: repeatable XAMPP setup, migration, validation, and content tools.
- `.github/workflows`: pinned, least-privilege CI, release, provenance, and protected deployment pipelines.
- `Dockerfile` and `compose.yaml`: production-style PHP-FPM, Nginx, MariaDB, Redis, queue-worker, and scheduler topology.
- `app`: preserved legacy migration source until every cleanup and rollback gate is approved.

For local setup and exact run commands, begin with [START-HERE.md](START-HERE.md). Architecture and dependency rules are documented in [docs/ARCHITECTURE.md](docs/ARCHITECTURE.md).

Learner accounts, answers, attempts, and progress are stored in MariaDB and remain available after signing in again. Authored curriculum and interface content use English and global left-to-right layout; learner-entered text remains unrestricted.

From `platform/api`, run `php artisan curriculum:audit --guided-complete --teaching-complete --practice-reviewed-complete` to check the versioned publication inventory, teaching coverage, project cases, prerequisite graph, source links, question rubrics, and placeholder definitions. Inventory expectations live in `database/curriculum/inventory.php`.

To update an existing installation, run `php artisan migrate --force`, preview with `php artisan curriculum:enhance --dry-run`, then run `php artisan curriculum:enhance`. Publication preserves lesson identities and historical question sets; it updates authored concepts, domain guides, projects, reading guidance, and role paths transactionally. The command does not recreate accounts or learner progress.

Structural checks and assembled teaching examples are not independent editorial approval. Review status is bound to the effective content hash; changed material needs review. Legacy deterministic feedback reports vocabulary coverage and cannot establish conceptual mastery. Claim-source links may remain explicitly unverified until reviewed.

Delivery and container operations are documented in [docs/DELIVERY.md](docs/DELIVERY.md).

For local desktop/mobile smoke checks, start Laravel and run `node scripts/check-curriculum-browser.mjs`. The check uses Edge by default (`BROWSER_BINARY` can select another Chromium binary), creates and removes its own synthetic learner without sending email, and saves screenshots under the ignored `work/` directory.
