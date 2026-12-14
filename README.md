# Backend Lab

Start XAMPP Apache and MariaDB. Open [Backend Lab](http://127.0.0.1:8181/login). This workspace runs on Windows with XAMPP PHP 8.5, Laravel 13, Blade and locally bundled Bootstrap and CodeMirror assets.

## Installation and recovery

Use the repository root for Composer and Artisan. Configure a loopback-only Apache virtual host on 127.0.0.1:8181, deny the repository directory, and allow local access with AllowOverride All only for its public directory. Enable PHP, rewrite and headers. Validate with httpd.exe -t before restarting. Check /up, /login and denial of /.env. The XAMPP phpMyAdmin alias belongs on the local administrative listener.

Use the existing backend_lab MariaDB database. Keep its matching private .env, APP_KEY and storage/app together. For recovery, stop application writes, verify the external Git bundle and SQL and file digests, restore the matching revision, and restore the verified backup into the empty recovery target with the MariaDB client. Rehearse in an isolated offline directory first. Never import over live learner data. Set the database host to 127.0.0.1 and use a dedicated account limited to backend_lab.

Run composer install from the lockfile and php artisan migrate --force for pending forward migrations. Run php artisan optimize:clear after moving paths. Run php artisan test with development packages and PDO SQLite enabled. Tests use in-memory SQLite. Install with composer install --no-dev --optimize-autoloader for runtime only.

## Updates

The local log mailer writes reset messages to private storage/logs/mail-YYYY-MM-DD.log. Reset links expire in 60 minutes. For actual delivery set MAIL_MAILER=smtp, MAIL_HOST, MAIL_PORT, MAIL_SCHEME, MAIL_USERNAME, MAIL_PASSWORD and MAIL_FROM_ADDRESS privately, then clear cached configuration. Use a trusted HTTPS host and secure cookies before any public deployment.

Back up Git history, uncommitted changes, private configuration, storage, the Apache configuration and the database before updating. Use mysqldump with --single-transaction --hex-blob --order-by-primary --skip-comments --skip-dump-date and --result-file in the private recovery directory. Test restoration by comparing a deterministic re-export and checking the Git bundle with git bundle verify and a bare clone. Keep recovery files outside the repository.

For updates, use php artisan down, install the reviewed revision and locked dependencies, migrate, then run php artisan optimize:clear and php artisan up. Check the health route and sign-in. Restore the previous revision and matching data together if verification fails.

## Curriculum

Back up the data before publishing. Validate reviewed manifests and their stable source keys. Run php artisan db:seed --class=ReviewedCurriculumSeeder --force for reviewed lessons, CuratedQuestionSeeder for curated variants, and BookCatalogSeeder for books. Reconcile learner records and review the published pages after changes.

