# Single-page lesson practice

The lesson Practice tab fetches the authenticated sheet once. It retains form state across tab changes and filters. Viewing a visible card updates the existing exposure record. The question bank still excludes withdrawn and duplicate variants. Individual practice URLs remain available to the interview, group review and historical feedback screens.

Save Draft stores the working copy. Submit Answer records a separate latest submission and unlocks the professional response for that learner. Returning learners see collapsed feedback. Written and code questions use self-assessment. Run executes supported PHP in the existing browser sandbox. It does not grade the submission. MCQs use the existing server-side grading and submission UUID.

## Reviewed practice questions

Submitting the last unanswered practice card marks the lesson complete. The check includes every active card across filters. An MCQ attempt counts even when it needs review. Written and coding tasks require a saved submission. Drafts and running code do not count. Completion stays reversible through Undo completion. Opening a sheet alone never changes completion.

The [lesson inventory](practice-consolidation.md) counts all active formats. The [earlier track inventory](practice-review.md) covers open-ended questions before consolidation. Each file under `database/content/practice` uses the track slug and maps `v:` plus a variant source key or `l:` plus a lesson source key to the reviewed prompt. The application reads these files directly. Publishing the changes requires the explanation migration and no curriculum reseed.

### Keep distinct skills separate

The version 2 catalog in `database/content/practice-ideas.json` lists the open question keys for each lesson. Multiple-choice questions are outside this catalog and remain available. Each entry in `merges` records the repeated task, the kept task and a reason for treating their required work as equivalent. Keep implementation, debugging, testing and explanation separate even when they use the same example. Keep uncertain cases available.

Use `includeChecks` to append existing PHP checks to the starter and reference. Use `separateChecks` when a separate test-writing question covers those checks. In a regression exercise, the supplied implementation may deliberately fail a correct test. The professional answer explains the expected failures.

Run `php artisan practice:audit` against the populated curriculum before publication. It verifies the open question inventory, response formats and reference content. Similar wording and reductions to one exercise generate review warnings. Review possible duplicates by comparing the tasks and expected answers. The audit never removes questions.

The practice filter leaves source records and learner history in place. Earlier work on merged questions is read-only and does not resolve the kept question. Only a submission on the kept key unlocks its answer.

Use **written** for explanations, reviews and output predictions. Use **code** when the learner must produce a program, query, configuration or executable test. Use **mixed** when the response also requires a written justification. Set the editor language explicitly. An optional starter can accompany separate read-only material. Use an empty material override to remove an obsolete or solved example. Mark exercises that require external dependencies as guided.

The response endpoint accepts the code or written answer in `written_draft` and the separate rationale in `explanation`. A mixed draft may contain either field. Submitting requires both and leaves a collapsed **Show Professional Answer** control. An optional reference override supplies the matching solution for revised exercises. Existing submissions remain available to their owner.

## Release evidence

- P01 verified the Git bundle and captured the database dump, configuration, files and inventory under the external practice-1aebf47 recovery directory.
- P02 audited 531 lesson sheets and 4,016 routine variants plus lesson interview prompts. Filtering and jumping stay within the lesson.
- P03 added nullable submitted_answer and submitted_at fields to both draft tables. The forward migration ran on the existing MariaDB database. Retain the columns on code rollback to preserve submitted work.
- P04 verified an edited program produced 42 in Edge. Unsupported dependency-based programs remain guided.
- P05 checked MCQ feedback and idempotent attempts. P06 verified returning learner feedback, saved drafts, ownership and unchanged neighboring answers.
- P07 passed 52 tests with 14,696 assertions. The Two Sum lesson passed desktop and mobile checks at 375, 768, 1024, 1440 and 1920 pixels in both themes. The full inventory audit checked rendered HTML. Interactive submissions were sampled.

Run php artisan migrate before serving the release and php artisan test for regression coverage. No new runtime process is required.
