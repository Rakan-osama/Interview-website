# Single-page lesson practice

The lesson Practice tab fetches the authenticated sheet once. It retains form state across tab changes and filters. Viewing a visible card updates the existing exposure record. The question bank still excludes withdrawn and duplicate variants. Individual practice URLs remain available to the interview, group review and historical feedback screens.

Save Draft stores the working copy. Submit Answer records a separate latest submission and unlocks the professional response for that learner. Returning learners see collapsed feedback. Written and code questions use self-assessment. Run executes supported PHP in the existing browser sandbox. It does not grade the submission. MCQs use the existing server-side grading and submission UUID.

## Release evidence

- P01 verified the Git bundle and captured the database dump, configuration, files and inventory under the external practice-1aebf47 recovery directory.
- P02 audited 531 lesson sheets and 4,016 routine variants plus lesson interview prompts. Filtering and jumping stay within the lesson.
- P03 added nullable submitted_answer and submitted_at fields to both draft tables. The forward migration ran on the existing MariaDB database. Retain the columns on code rollback to preserve submitted work.
- P04 verified an edited program produced 42 in Edge. Unsupported dependency-based programs remain guided.
- P05 checked MCQ feedback and idempotent attempts. P06 verified returning learner feedback, saved drafts, ownership and unchanged neighboring answers.
- P07 passed 52 tests with 14,696 assertions. The Two Sum lesson passed desktop and mobile checks at 375, 768, 1024, 1440 and 1920 pixels in both themes. The full inventory audit checked rendered HTML. Interactive submissions were sampled.

Run php artisan migrate before serving the release and php artisan test for regression coverage. No new runtime process is required.
