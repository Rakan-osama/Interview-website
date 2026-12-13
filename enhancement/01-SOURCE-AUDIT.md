# Static source audit
## Confirmed architecture
- `platform/api/composer.json`: PHP ^8.2, Laravel ^12, Sanctum ^4.
- `docs/ARCHITECTURE.md`: HTTP/application/domain/infrastructure; ULIDs, slugs, legacy keys, immutable attempts and optimistic learner text versions.
- `platform/web/src/features/curriculum/LessonPage.tsx`: Learn/Practice/Answers navigation, canonical redirects, archived work and lesson sidebar. Extend, do not replace.
- `PhpWorkspace.tsx`, `phpLab.worker.ts`, `CodeMirrorPhpEditor.tsx` in same directory: existing PHP workspace; reuse after sandbox review.
- `platform/api/database/curriculum/inventory.php`: 78 tracks, 463 entries, 184 concepts, 7 competencies, 16 guides, 12 resources, 7 projects declared.
- `database/curriculum/tracks` has 63 source track directories and 498 PHP files including manifests; not equivalent to published tracks. `CurriculumCatalog.php` assembles learning path, additions and retirements; audit effective output before deciding coverage.
- `focused-oop-solid.php` already has guarded Order and Inventory examples and concurrency follow-up. `focused-patterns.php` distinguishes simple factory and GoF Factory Method with runnable examples. KEEP and extend, not replace with shallower seeds.
- Tracks 59–61 contain all 23 GoF pattern source files. Verify effective ownership and archival links rather than add 23 duplicate lessons.
- `tracks/06-database-performance-5/lessons/01-the-n1-problem-0.php`: repeated model-answer sentences and generic failure/verification text (including “The The N+1 problem”). Replace with query logs, exact query counts, relationship keys and regression fixture; check effective compiler overrides before editing.
- Track 06 contains composite indexes, slow query investigation, deadlocks, isolation and locking; track 31 contains snapshot visibility and crash recovery; track 21 contains window functions. ENRICH or split only if effective content warrants it.
- `app/Infrastructure/AI/DeterministicRubricEvaluator.php` matches normalized evidence aliases and explicitly warns matches do not verify understanding. Do not call this semantic grading.
- `database/seeders/PracticeQuestionSeeder.php` skips existing lesson/version sets; new authored questions need deliberate version bump, not editing historical sets. `curriculum:enhance` wraps publisher and seeders in a transaction; dry-run invokes publisher only, so extend preview to cover question changes if necessary.
- Existing tests include PracticeQuestionTest, PracticeFeedbackTest, InterviewCoverageTest, GuidedLessonTest, CurriculumEnhancementPublicationTest, AssessmentTest; extend these.
## Unverified
No live DB export, no executed tests, no effective catalog dump, no browser runtime inspection. No confirmed security vulnerabilities. Raw source inventory is supplied separately. Legacy `app/` is documented as retained migration source; do not delete it.
