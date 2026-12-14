# Backend Lab

Start XAMPP Apache and MariaDB and open [Backend Lab](http://127.0.0.1:8181/login). The application uses Laravel, Blade, Bootstrap and MariaDB. Use one of the imported accounts. The replacement uses port 8181 and the legacy application uses port 8080 on the same XAMPP installation.

## Set up a fresh replacement

Use the verified XAMPP PHP 8.5 CLI with PDO MySQL and Composer. Enable PDO SQLite for the test suite. Run the commands from the backend-lab directory.

1. Run `composer install` from the checked-in lockfile. For a deployment without test tools use `composer install --no-dev --optimize-autoloader`.
2. Create an empty `backend_lab` database with utf8mb4 and create a dedicated local database user with privileges only on that schema. Rehearse against `backend_lab_p02_test` when restoring or testing imports. Keep both original interview databases intact.
3. Copy `.env.example` to `.env` on first install and set the local database credentials privately. Generate the application key once with `php artisan key:generate`. Keep the same key when restoring an existing installation.
4. Install [the Apache virtual host](../REBUILD_PLAN/backend-lab.conf) in XAMPP's `apache/conf/extra` directory. Set both backend-lab paths to the actual workspace and add one Include in `httpd.conf`. Keep backups of the original configuration. Run `httpd.exe -t` before an Apache restart. Keep the host on `127.0.0.1:8181` and point the document root to `backend-lab/public`.
5. Run migrations and import a verified private snapshot into the new schema. The import reads files from the snapshot and checks the destination database name. The first import command rehearses and rolls back. Use `--apply` only after a successful rehearsal against the intended empty replacement.

```powershell
php artisan migrate --force
php artisan db:seed --force
php -d memory_limit=512M artisan legacy:import ../backups/P00-20261213
php -d memory_limit=512M artisan legacy:import ../backups/P00-20261213 --apply
php artisan db:seed --force --class='Database\Seeders\ReviewedCurriculumSeeder'
php artisan db:seed --force --class='Database\Seeders\CuratedQuestionSeeder'
php artisan db:seed --force --class='Database\Seeders\QuestionDuplicateSeeder'
php artisan db:seed --force --class='Database\Seeders\QuestionWithdrawalSeeder'
php artisan db:seed --force --class='Database\Seeders\BookCatalogSeeder'
```

Keep the snapshot directory and application credentials outside the document root. The seed commands publish curriculum and catalog content during installation. Day-to-day use starts only Apache and MariaDB. Browser-ready dependencies are committed with license files and the [asset checksum manifest](assets.sha256). PHP examples have expected results and local execution instructions.

## Verify and recover

- Run `php artisan test` with development dependencies installed.
- From the workspace root, verify a clean post-import baseline with `php REBUILD_PLAN/reconcile.php backend_lab --reviewed --question-duplicates --curated-questions --question-withdrawals --book-catalog`. This compares snapshot records and expects the baseline counts before learners add or edit personal records.
- Keep the application reachable only from its loopback virtual host. [Environment and recovery evidence](../REBUILD_PLAN/P00.md) documents the original backup and restore rehearsal. [Performance evidence](../REBUILD_PLAN/P12.md) records the measured scope and results.
- To roll back access, disable only the replacement Include from the approved Apache configuration, verify syntax and restart Apache. Use port 8080 for the preserved legacy application. Retain the replacement database and its matching `.env` for recovery.
