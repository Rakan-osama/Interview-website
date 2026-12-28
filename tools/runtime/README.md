# Backend Lab on Windows

## Daily use

1. Start MariaDB from the XAMPP Control Panel. Leave the main Apache setting as needed for your other work.
2. Open **Start Backend Lab** from the Windows Start menu. It checks the application database and port, starts a private Apache instance if needed and opens http://127.0.0.1:8181/. Starting twice reopens the site.
3. Use **Backend Lab Status** to check the HTTP health endpoint. Use **Stop Backend Lab** when finished. Allow about 15 seconds for Apache to drain requests and close its workers. Close the site before stopping it.

The project root also has `Start-BackendLab.cmd`. The control scripts require Windows PowerShell 5.1. To refresh shortcuts after moving the repository, stop the old instance and run the following from the new repository root.

```powershell
.\tools\runtime\Install-Controls.ps1
.\tools\runtime\BackendLab.ps1 -Action Start -NoBrowser
.\tools\runtime\BackendLab.ps1 -Action Status
.\tools\runtime\BackendLab.ps1 -Action Stop
```

## Installation details

The isolated configuration uses XAMPP's Apache executable in `C:\xampp\apache` and the existing local mod_fcgid module. Its own Apache configuration and PID are generated under `%LOCALAPPDATA%\BackendLab\run-8181`. The shared Apache configuration and system PATH are independent of this controller. XAMPP's shared Apache still loads the threaded PHP module associated with previous crashes. Attaching this project directly would require a separate configuration and stability review.

PHP 8.6.1 NTS x64 VS18 is installed under `%LOCALAPPDATA%\BackendLab\php-8.6.1`. For a verified restore use the saved Windows archive, the matching SHA-256 in the upgrade report, the original mod_fcgid.so and installed Visual C++ runtime. Create a writable tmp subdirectory. In php.ini.in replace @PHP@ with the absolute PHP directory using forward slashes, then save it as php.ini beside php.exe. The local controller expects the same PHP location. Keep the original application key, database and storage intact.

Run CLI commands from the project root. Use the private PHP and Composer so that no global tools need to change.

```powershell
$lab = Join-Path $env:LOCALAPPDATA 'BackendLab'
$php = Join-Path $lab 'php-8.6.1\php.exe'
& $php -v
& $php "$lab\composer.phar" check-platform-reqs
& $php "$lab\composer.phar" audit --locked
& $php artisan performance:report --requests
```

## Request handling

Apache binds exclusively to IPv4 loopback, checks the Host header, and serves only the public directory and the protected worker readiness check. During startup the controller issues one concurrent check per worker. Each check registers its PID and waits briefly for the others. A random per-start header and a short-lived marker outside the webroot protect the check. It returns 404 outside startup. Apache keeps the workers available for bursts. The configured process count is a finite limit. Above that limit, during recycling, or under heavy CPU or database contention, requests can still wait.

If startup fails, inspect syntax.log and error.log under run-8181, php-error.log in the PHP folder and the private Laravel log. If the port has another owner, identify it before taking any action. Never stop all httpd or php-cgi processes. Stop sends the Windows shutdown event only to a verified parent process. On this build mod_fcgid may log forced termination of idle CGI workers after the Apache threads have exited. Confirm that no workers for this instance remain.

## Verification in a test copy

Use a temporary private copy with no cached configuration, a separate SQLite fixture, synthetic accounts, tracing enabled and an application URL of http://127.0.0.1:18181. Configure the test database before starting it. The Trial switch changes the listener only. Run the controller with -Trial on every operation including Stop. Set NOTES_TEST_URL to the trial URL, NOTES_TEST_EMAIL and NOTES_TEST_PASSWORD to a synthetic account. Run `node tools/runtime/verify.mjs` to test protected paths and measure 1–12 concurrent requests. Run the browser suite separately to avoid exhausting the login rate limit. Keep tracing disabled in daily use unless collecting diagnostics.

