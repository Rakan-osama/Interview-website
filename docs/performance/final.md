# Backend Lab daily runtime

Verified on 29 December 2026. Start MariaDB in XAMPP, then choose **Start Backend Lab** in the Windows Start menu. Open [Backend Lab](http://127.0.0.1:8181/). Close the **Backend Lab Status** dialog before another action. Finish saving work and choose **Stop Backend Lab** when done. Allow about 15 seconds for shutdown.

## Why four PHP workers

The [upgrade tests](upgrade.md) used 12 warm workers to cover up to 12 simultaneous requests. For one learner, four was the smallest tested pool that avoided the one-second FastCGI retry during four simultaneous requests.

Each pool served seven sequential pages and five groups of four authenticated requests on the isolated SQLite fixture. All 108 requests returned HTTP 200. The table uses the 20 concurrent samples per pool. Dispatch includes Apache processing before PHP starts. Memory is summed private memory of PHP processes after each run.

| Workers | HTTP p95 | Longest dispatch | Dispatch over 900 ms | PHP MiB |
|---:|---:|---:|---:|---:|
| 2 | 1,088 ms | 1,017.29 ms | 10 | 38.4 |
| 4 | 142 ms | 13.96 ms | 0 | 78.5 |
| 8 | 133 ms | 12.73 ms | 0 | 138.6 |
| 12 | 141 ms | 12.97 ms | 0 | 201.2 |

More than four simultaneous dynamic requests can still queue. The longer stability run in the upgrade report used 12 workers.

## Resource samples

Each cell shows CPU as a percentage of eight logical processors, followed by private memory in MiB. CPU uses elapsed process time over 4 seconds stopped, 6 seconds idle on 8181 and 10 seconds browsing. Memory is a snapshot at the end of each interval.

| Component | Stopped | Idle | Browsing |
|---|---:|---:|---:|
| Private Apache pair | 0% / 0 | 0% / 10.6 | 0.019% / 11.8 |
| Four PHP workers | 0% / 0 | 0% / 65.4 | 0.662% / 80.5 |
| Shared MariaDB | 0% / 258.0 | 0% / 258.3 | 0% / 258.0 |
| Shared XAMPP Apache pair | 0% / 39.6 | 0% / 39.6 | 0% / 39.6 |
| Persistent controller | None | None | None |

Browsing used 14 paced authenticated page requests with synthetic data on 18181 while the live server was stopped. MariaDB was idle during this sample. Live database load, browser memory and whole-device peaks remain unmeasured. Zero indicates no measurable CPU time in the interval. The private server used 76 MiB idle and 92.3 MiB browsing. No sustained CPU spike appeared in these samples.

## Startup and verification

The [Windows controller](../../tools/runtime/README.md) uses Windows PowerShell, XAMPP's Apache executable with its own loopback configuration, mod_fcgid and PHP 8.6.1 NTS. Its Apache parent and child serve Laravel 13.49.0 with the existing backend_lab database on local XAMPP MariaDB. The shared Apache still loads the PHP module implicated in earlier crashes. Keeping the listener separate avoids changing other sites. Tracing is off by default.

Start launched the server and invoked the default browser. A second Start preserved the same process IDs. The Status dialog reported the correct URL. Stop released port 8181 and all six private processes. Shared Apache and MariaDB kept their process IDs. Restart passed checks for login, health and manifest. Browser tab visibility could not be independently verified. No terminal, scheduled task or new service is required.

All 90 PHP, 3 JavaScript and 13 isolated browser tests passed. Composer reported zero locked dependency advisories. No dependency or live database changes were needed.

## Cleanup and recovery

Removed 32 documentation screenshots, 132 loose UI test images, eight obsolete planning, inventory or configuration files and one PHPUnit cache. The 173 files totaled 12,845,361 bytes. A verified copy remains outside the project, so the smaller project does not imply equivalent free disk space.

On this workstation, open `%LOCALAPPDATA%\LabUpgrade-20261228-2348\cleanup` for the removed file list, original files under `source`, measurement JSON, test results, `temporary.csv` and `Manual-cleanup.md`. The 50 external entries awaiting manual cleanup total 802,800,005 bytes (765.61 MiB). Automatic removal was blocked. Both backup junctions were detached and their targets preserved.

To undo the worker change, stop the server, restore only `tools\runtime\BackendLab.ps1` from the cleanup snapshot and start again. For a removed document or image, copy its matching relative path back from the snapshot. Preserve subsequent edits. For a full version rollback follow `%LOCALAPPDATA%\LabUpgrade-20261228-2348\reports\Rollback.md`. Keep all backups, the verified SQL dump and original vendor directory. No database restore is needed for this cleanup.
