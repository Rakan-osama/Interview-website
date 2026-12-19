# Deep learning rollout

Keep the existing lesson identities, article data, question bank and user records. The additional learning material ships in Git and is applied by source key. Roll back the release using the previous revision. No database migration is needed.

## Progress

- P00 verified at 9dec929. The private recovery folder deep-9dec929 contains a verified complete Git bundle, the database dump with lesson inserts, source inventory, checksums, local configuration, private application storage and unrelated edits. The 531 active source keys match the 531 reviewed originals. The baseline has one artifact per lesson and no walkthroughs.
- Next implement the content contract, publication checks and legacy fallback.
- P01 passed 4 tests and 80 assertions for repeat publication, stable source identity, original practice code, output escaping and legacy navigation. Next add the Learn view.
- P02 verified in local Edge with six Complexity Analysis examples, highlighted syntax, working jump links and no document overflow at 375, 768, 1024, 1440 and 1920 px. Next wire real execution and checks.
- P03 Edge matched both rows of Complexity Analysis, edited PHP returned 42, the PHP memory limit was 32M, exec was unavailable, the host .env was inaccessible, syntax errors appeared and Stop worked. The sandbox uses srcdoc so the XAMPP frame denial header stays in place. LabTest passed 5 tests with 38 assertions. Full-program output checks and the live MariaDB fixture check continue during publication. Next add exercises.
To rebuild the static runner, copy resources/js/lesson-worker.js to worker.js in an isolated tooling directory with @php-wasm/web-8-5 and @php-wasm/universal 3.1.54 and esbuild 0.28.2. Run esbuild worker.js --bundle --external:events --external:worker_threads --format=iife --minify --loader:.wasm=empty --legal-comments=inline --outfile=dist/worker.js. Ship that file, the package license and asyncify/8_5_10/php_8_5.wasm as php.wasm. Refresh assets.sha256. No build step runs on the application server.
- P04 passed 4 learning tests with 81 assertions. Edge verified wrong and correct numeric attempts, compare and retry, editable starter and matching solution, and voluntary checklist. The runtime replay matched 184 of 187 candidate PHP examples. Fibers, Pest and CLI stream cases remain guided. Next publish the other six reference guides.
- P05 passed in Edge. All 7 reference lessons loaded at desktop and phone widths. All 26 interactive examples and supplied coding solutions matched, including the live MariaDB count results. Removed repeated callout headings from the deep lesson outline. Next publish and audit the remaining 524 guides.
