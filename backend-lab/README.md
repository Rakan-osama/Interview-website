# Backend Lab

Start XAMPP Apache and MariaDB and open [Backend Lab](http://127.0.0.1:8181/login). The application uses Laravel, Blade, Bootstrap and MariaDB. Use one of the imported accounts. The replacement uses port 8181 and the legacy application uses port 8080 on the same XAMPP installation.

## Set up a fresh replacement

Use the verified XAMPP PHP 8.5 CLI with PDO MySQL and Composer. Enable PDO SQLite for the test suite. Run the commands from the backend-lab directory.

1. Run `composer install` from the checked-in lockfile. For a deployment without test tools use `composer install --no-dev --optimize-autoloader`.
2. Create an empty `backend_lab` database with utf8mb4 and create a dedicated local database user with privileges only on that schema. Rehearse against `backend_lab_p02_test` when restoring or testing imports. Keep both original interview databases intact.
3. Copy `.env.example` to `.env` on first install and set the local database credentials privately. Generate the application key once with `php artisan key:generate`. Keep the same key when restoring an existing installation.
4. Back up XAMPP's `apache/conf/httpd.conf` and any existing replacement include. Copy `REBUILD_PLAN/backend-lab.conf` to `C:\xampp\apache\conf\extra\backend-lab.conf`. Set its parent directory and both public paths to the actual install directory. Add `Include conf/extra/backend-lab.conf` once in `httpd.conf`. Run `& C:/xampp/apache/bin/httpd.exe -t`, then restart Apache from the XAMPP Control Panel. Keep the host on `127.0.0.1:8181` with `backend-lab/public` as its document root. [Apache virtual host configuration](../REBUILD_PLAN/backend-lab.conf)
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

## Verify and update

- Run `php artisan test` with development dependencies installed.
- From the workspace root, verify a clean post-import baseline with `php REBUILD_PLAN/reconcile.php backend_lab --reviewed --question-duplicates --curated-questions --question-withdrawals --book-catalog`. This compares snapshot records and expects the baseline counts before learners add or edit personal records.
- Check `http://127.0.0.1:8181/up` and the sign-in page. XAMPP's local phpMyAdmin can inspect the database at `http://127.0.0.1/phpmyadmin/` using the administrative listener.

For an update, record the current Git revision and back up the schema and configuration before applying the reviewed revision. Then run the following commands from `backend-lab` during a maintenance window. Use the install seed commands only when the update publishes a changed catalog or curriculum manifest.

~~~powershell
php artisan down
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize:clear
php artisan up
curl.exe --fail http://127.0.0.1:8181/up
~~~

If a command fails, keep the site in maintenance mode and inspect the failure before resuming writes. Use the prior revision and matching backup together if a database change must be rolled back.

## Back up and restore

Create a new private directory outside Apache's document roots. Copy `backend-lab/.env`, `backend-lab/storage/app`, the active Apache include and `httpd.conf` into that directory. Keep the application key with its matching database. Use a known database administrator account and a private destination. The example uses XAMPP's local root account with a password prompt. Use the local XAMPP authentication setup for that account.

~~~powershell
$backupDirectory = 'D:\Private Backups\Backend Lab-20261214'
New-Item -ItemType Directory -Path $backupDirectory
$sqlDump = Join-Path $backupDirectory 'backend_lab.sql'
& C:/xampp/mysql/bin/mysqldump.exe -h 127.0.0.1 -u root -p --single-transaction --hex-blob --skip-lock-tables --order-by-primary --skip-comments --skip-dump-date "--result-file=$sqlDump" backend_lab
if ($LASTEXITCODE -ne 0) { throw 'Database backup failed' }
Get-FileHash -Algorithm SHA256 -LiteralPath $sqlDump
~~~

Save the hashes with the backup and keep the matching Git revision or a verified Git bundle. To rehearse a restore, create a new empty utf8mb4 schema with a distinct name such as `backend_lab_restore_check` in local phpMyAdmin. Import the verified SQL dump into that schema. For a CLI import, open the new schema with the XAMPP MySQL client, run `SELECT DATABASE();`, then run `source D:/Private Backups/Backend Lab-20261214/backend_lab.sql`. Compare table inventories and row counts with the saved backup. For a byte comparison, re-export the restored schema using the same dump flags and compare SHA-256 hashes. Use a separate application copy and database account to test restore access with the matching app key. Keep the original and active databases intact during a rehearsal.

To fall back to the original site, remove or comment out only the replacement Include in the effective Apache configuration, validate syntax and restart Apache. The original site is on `http://127.0.0.1:8080/`. Keep the replacement database and matching private configuration for switching back. To roll back an update of the replacement, deploy its previous Git revision, point its private environment to the verified restored schema, reinstall the locked packages, clear caches and smoke-test before reopening it for writes.

The [original recovery evidence](../REBUILD_PLAN/P00.md) documents the original files and database restore. The [final delivery report](../REBUILD_PLAN/FINAL_REPORT.md) links to the verification results and identifies the local recovery set.
