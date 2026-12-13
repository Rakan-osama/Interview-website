# Backend Lab

Run XAMPP Apache and MariaDB only. Open http://127.0.0.1:8181/login on this PC. The legacy site stays on port 8080. No public registration or default account. Account import belongs to P02.

For a fresh checkout use PHP 8.5 with PDO MySQL and Composer. Run composer install in this folder. Copy .env.example to .env only on first setup. Set a unique password for a database user scoped to a new backend_lab schema (utf8mb4), with data and migration privileges. Set DB_PASSWORD privately. Run php artisan key:generate once and php artisan migrate. Never target either interview database.

Install the adjacent REBUILD_PLAN/backend-lab.conf as C:/xampp/apache/conf/extra/backend-lab.conf after adapting both absolute paths. Include it once from httpd.conf. Back up configuration first, run httpd -t and restart Apache. No hosts entry needed. To roll back disable only that Include, recheck syntax and restart. Preserve the new database and private .env.

Run php artisan test with SQLite memory support. Browser files under public/assets/vendor are pinned npm distributions via jsDelivr, with upstream LICENSE files and assets.sha256. No asset build required.
