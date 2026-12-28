# Backend Lab upgrade verification

## Daily startup

Start MariaDB in XAMPP. Choose **Start Backend Lab** from the Start menu. Use **Backend Lab Status** and **Stop Backend Lab** as needed. See the [runtime guide](../../tools/runtime/README.md) for CLI commands and troubleshooting.

## Request timing

The table compares 20 warm rounds of the same synthetic account workload on loopback with three simultaneous requests per group. The fixture uses SQLite with the course catalog and synthetic records. The previous run used PHP 8.5.14 with on-demand FastCGI workers. This run uses PHP 8.6.1 and 12 initialized workers. Timing includes client, Apache and application work. These trials do not measure live MariaDB timings.

Path | Previous median ms | Current median ms | Previous p95 ms | Current p95 ms | PHP median ms | DB median ms | Median queries
---|---:|---:|---:|---:|---:|---:|---:
/ | 122 | 67 | 198 | 82 | 63.65 | 28.71 | 15
/tracks/oop-solid-1 | 1085 | 30 | 1125 | 45 | 25.51 | 6.86 | 8
/tracks | 136 | 62 | 300 | 101 | 56.57 | 14.06 | 5
/tasks | 58 | 41 | 85 | 91 | 36.3 | 17.91 | 4
/tracks/oop-solid-1/lessons/what-is-abstraction-0 | 94 | 79 | 112 | 116 | 73.57 | 46.31 | 11
/search?q=abstract | 1102 | 101 | 1157 | 131 | 96.28 | 73.5 | 8
/favicon.ico | 8 | 3 | 10 | 5 | n/a | n/a | n/a
/manifest.webmanifest | 8 | 3 | 12 | 6 | n/a | n/a | n/a
/notes | 83 | 34 | 111 | 38 | 29.05 | 8.89 | 16

Reversing request order previously moved the delay to other routes. In the previous three mixed replays, 81 of 540 requests exceeded 900 ms. In the upgraded isolated replay, 0 of 540 exceeded 900 ms.

Apache overwrites the request arrival header. Dispatch time measures the gap until PHP request startup. It includes Apache processing as well as worker availability. The [upstream FastCGI bridge](https://github.com/apache/httpd-mod_fcgid/blob/trunk/modules/fcgid/fcgid_bridge.c) waits one second when a process slot is busy. Prestarting workers removed the recurring delay at ordinary concurrency. The process limit is finite. During the separate overlapping load and stability experiments, one request waited about one second for dispatch at 12-way load. Two other responses over 900 ms spent most of that time in the SQLite database.

## Dynamic requests only

Each row covers ten batches, rotating through seven authenticated routes. All 900 requests including the mixed workloads returned 200.

Concurrency | Samples | Median ms | p95 ms | p99 ms | Dispatch p95 ms | Max dispatch ms
---:|---:|---:|---:|---:|---:|---:
1 | 10 | 42 | 75 | 75 | 13.23 | 13.23
2 | 20 | 51 | 92 | 105 | 12.82 | 17.16
3 | 30 | 57 | 100 | 110 | 12.12 | 12.17
4 | 40 | 79 | 153 | 177 | 15.09 | 15.52
6 | 60 | 111 | 187 | 214 | 13.55 | 14.45
8 | 80 | 145 | 246 | 285 | 13.68 | 16.87
12 | 120 | 206 | 350 | 384 | 18.84 | 28.68

## Stability and regression checks

- During 30 minutes, 1396 synthetic requests completed with zero errors. Median and p95 HTTP times were 101 and 237 ms. The first sample for each batch rotated through dynamic and static resources.
- Observed 1 process set(s) across 119 samples. Private memory for the Apache and PHP processes ranged from 212.15 to 256.52 MiB. They used 78.8 CPU seconds between samples.
- 1867 correlated PHP requests had 0 lazy-load flags. The largest repetition count of a flagged query fingerprint was 1. The existing query-scaling tests also passed.
- Ten full background stop/start cycles passed process ownership and health checks. Apache on Windows reports termination of idle FastCGI processes at shutdown after worker threads drain. No owned processes remained after the checks.
- The PHP suite passed 90 tests on 8.6.1 and 8.5.14. All three JavaScript tests and 13 browser tests passed. The first browser run exposed missing temporary directory settings for large requests and an overlapping login throttle. Private temp directories fixed uploads and large drafts. The successful repeat kept the throttle intact.
- The manifest was served as application/manifest+json. The trial denied private paths, phpMyAdmin and the wrong Host header. The startup check returned 404 outside its protected initialization window.

## Recovery

Stop the project controller. Restore the matching source, vendor tree and project-specific runtime snapshot together. Start the backed-up isolated PHP 8.5.14 configuration on 8181. No schema migration was required. Do not overwrite current learner data when reverting code. Machine-specific paths and steps are in the private rollback report.
