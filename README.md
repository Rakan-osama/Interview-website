# Backend Lab

Start MariaDB in XAMPP, then choose **Start Backend Lab** in the Windows Start menu. It opens [Backend Lab](http://127.0.0.1:8181/). Use **Backend Lab Status** and **Stop Backend Lab** to manage the background server. No terminal needs to stay open. See the [Windows controls and CLI guide](tools/runtime/README.md).

See the [worker comparison and daily resource use](docs/performance/final.md) and the [performance report and runtime notes](docs/performance/upgrade.md) for the measurements, installation paths and rollback steps. To measure your own requests, set `PERFORMANCE_TRACING=true` in the local `.env`, browse the site and run `php artisan performance:report`. Add `--requests` to see individual timings. Turn tracing off again when finished. Run `php artisan config:clear` after changing this flag if configuration was cached.

## Installation and recovery

Use the repository root and the private PHP 8.6.1 CLI for Composer and Artisan. The controller renders a loopback-only configuration from tools/runtime/apache.conf.in. Leave the shared XAMPP virtual hosts and PHP installation unchanged.

Use the existing backend_lab MariaDB database. Keep its matching private .env, APP_KEY and storage/app together. For recovery, stop application writes, verify the external Git bundle and SQL and file digests, restore the matching revision, and restore the verified backup into the empty recovery target with the MariaDB client. Rehearse in an isolated offline directory first. Never import over live learner data. Set the database host to 127.0.0.1 and use a dedicated account limited to backend_lab.

Run composer install from the lockfile and php artisan migrate --force for pending forward migrations. Run php artisan optimize:clear after moving paths. Run php artisan test with development packages and PDO SQLite enabled. Tests use in-memory SQLite. Install with composer install --no-dev --optimize-autoloader for runtime only.

## Updates

The local log mailer writes reset messages to private storage/logs/mail-YYYY-MM-DD.log. Reset links expire in 60 minutes. For actual delivery set MAIL_MAILER=smtp, MAIL_HOST, MAIL_PORT, MAIL_SCHEME, MAIL_USERNAME, MAIL_PASSWORD and MAIL_FROM_ADDRESS privately, then clear cached configuration. Use a trusted HTTPS host and secure cookies before any public deployment.

Back up Git history, uncommitted changes, private configuration, storage, the Apache configuration and the database before updating. Use mysqldump with --single-transaction --hex-blob --order-by-primary --skip-comments --skip-dump-date and --result-file in the private recovery directory. Test restoration by comparing a deterministic re-export and checking the Git bundle with git bundle verify and a bare clone. Keep recovery files outside the repository.

For updates, use php artisan down, install the reviewed revision and locked dependencies, migrate, then run php artisan optimize:clear and php artisan up. Check the health route and sign-in. Restore the previous revision and matching data together if verification fails.

## Curriculum

Interview practice and labs are available from Learning Tracks. The five interview modes use local question records, latest objective results and exposure history. Timed rounds last ten minutes. Written work uses self-assessment.

For SQL practice, migrate first. Create the local account backend_lab_reader@127.0.0.1 with a random password, MAX_USER_CONNECTIONS 4 and MAX_STATEMENT_TIME 1. Grant only SELECT on backend_lab.lab_sales. Store the password privately as LAB_READER_PASSWORD. Verify SHOW GRANTS and denial of reads from users and writes to lab_sales. The grammar supports a single SELECT of named columns and limited aggregates, an optional numeric or NULL filter, grouping and ordering. Results are capped at 200 rows and 128 KiB. The reset and rollback examples use fixed application-owned operations.

The PHP runner uses LAB_PHP (defaults to the CLI beside the running PHP executable on Windows) with four hash-pinned programs, a 32 MiB memory limit, a five-second wall limit and a 128 KiB output limit. The local runner serializes execution. Editor text is never sent to PHP for execution. Arbitrary code execution requires a separately proven OS isolation boundary.

Back up the data before publishing. Validate reviewed manifests and their stable source keys. Run php artisan db:seed --class=ReviewedCurriculumSeeder --force for reviewed lessons, CuratedQuestionSeeder for curated variants, and BookCatalogSeeder for books. Reconcile learner records and review the published pages after changes.

