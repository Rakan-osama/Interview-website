[Daily runtime and resource use](final.md) · [Upgrade measurements](upgrade.md)

# Backend Lab performance report

Measured on 28 December 2026 on the local Windows workstation.

## What changed

The old Apache process crashed in PHP 8.5.0's `php8ts.dll` during parallel asset loads. Four resources failed together in the baseline Chromium run. Moving application requests to FastCGI while leaving that DLL loaded still reproduced the crash. The initial isolated server ran PHP 8.5.14 NTS under FastCGI and does not load the old module. It completed the final benchmark and browser replay without a worker reset.

On port 8181, a separate Chromium run completed 108 responses without browser errors, including six batches of eight concurrent requests. The manifest now has the `application/manifest+json` MIME type. The message-port warning did not appear with extensions disabled. Its origin in the original browser profile remains unconfirmed.

The first Learn tab on **What Is Abstraction** loaded 21 resources totaling 303,864 encoded body bytes, down from 41 resources and 1,659,686 bytes. These totals include browser-cached bodies and exclude the main HTML document. Median navigation load time across three visits fell from 411 to 237 ms. The first visit to Notes now loads the editor. CodeMirror loads modes as editors enter view. Versioned vendor libraries and hashed chunks are cacheable and Apache compresses text assets.

## Timings

The [495 HTTP samples](requests.csv) include the first round. The [browser requests](browser.csv) cover sign-in and three passes through the lesson, Notes tab, tracks, notes library and Practice tab. Page fragments identify the active tab. Client timings include transfer and scheduling. Laravel timings include bootstrap, middleware, queries and rendering through the response event. Database time is a subset of Laravel time.

The table uses milliseconds and nearest-rank percentiles. It excludes the first round in each run, leaving 11 baseline and 20 final samples per endpoint. The small baseline makes its p95 the slowest observed repeat. Initial cache states and system load varied. Some routes had slower repeat medians, especially the dashboard. All final sampled route medians were below 200 ms and p95s below 500 ms.

| GET request | Median before | Median after | p95 before | p95 after | Median queries before → after |
|---|---:|---:|---:|---:|---:|
| Dashboard | 138 | 167 | 430 | 255 | 15 → 15 |
| Tracks | 158 | 127 | 4,465 | 267 | 5 → 5 |
| OOP track | 63 | 54 | 3,883 | 113 | 8 → 8 |
| Abstraction lesson | 80 | 74 | 155 | 178 | 12 → 11 |
| Practice sheet | 97 | 103 | 159 | 242 | 12 → 12 |
| Create lesson note | 163 | 87 | 229 | 211 | 12 → 11 |
| Notes | 67 | 68 | 137 | 171 | 16 → 16 |
| Review notes | 78 | 53 | 124 | 122 | 7 → 7 |
| Tasks | 80 | 45 | 142 | 138 | 4 → 4 |
| Books | 93 | 71 | 163 | 154 | 8 → 8 |
| Profile | 60 | 50 | 112 | 107 | 3 → 3 |
| Interview | 70 | 76 | 157 | 161 | 7 → 7 |
| Labs | 48 | 50 | 111 | 128 | 3 → 3 |
| Search for “abstraction” | 126 | 74 | 624 | 149 | 9 → 8 |
| Lesson lookup | 85 | 53 | 336 | 128 | 4 → 4 |

Playwright's HTTP client performed sequential authenticated GETs against a separate local Apache instance and MariaDB 10.4.28. The fixture used the site's curriculum and catalog with 84 tracks, 588 lessons and 4,536 variants, plus synthetic accounts. No learner data was copied. Both runs used database sessions and local tracing. The baseline used threaded PHP 8.5.0. The final run used PHP 8.5.14 FastCGI. The benchmark did not time every write, export or lab execution. The tests exercise those workflows separately.

## Database findings

- A sheet with 12 submitted written answers previously issued 12 extra feedback lookups. Feedback is now eager-loaded in one query. The regression test compares total query counts for 1 and 12 submitted variants. The benchmark account had no submitted answers, so this improvement does not appear in the sheet row.
- Notes batch tag writes, additional lesson validation, links, index updates and attachment copies. Export reads review states once per 12-note batch. A 12-tag autosave now has the same query count as a one-tag save.
- Moving the last of 30 tasks to the front takes one position update. Larger columns update in groups of 200 under the board lock.
- Search and interview selection reuse the existing question join. MariaDB previously reported a dependent subquery on the same table. Substring search still scans text on a miss. Repeated searches cache only public question matches for 60 seconds, so published question changes can take up to a minute to appear in search. Private results are always read for the current user. No schema migrations were required.

## Inspect a request

Set `PERFORMANCE_TRACING=true` in the local `.env`. If configuration is cached, run `php artisan config:clear`. Open the Network panel and inspect `Server-Timing` and `X-Request-ID` on Laravel responses. Apache serves static assets directly, so use the Network timing column for them. The default setting is off.

- `php artisan performance:report` sorts routes by p95 over the retained logs.
- `php artisan performance:report --requests` lists the time, request ID, status, route, elapsed time and SQL totals.
- `storage/logs/performance-YYYY-MM-DD.log` retains seven daily logs. Entries include peak memory, repeated or slow SQL fingerprints and detected lazy loads. Check requests at 300 ms or more and individual queries at 50 ms or more. A repeated fingerprint can be legitimate. Confirm scaling with multiple records. No SQL text, bindings, request bodies, cookies or query strings are included.

## Runtime and rollback

Use the [current controls](../../tools/runtime/README.md) and the private runtime backup.
