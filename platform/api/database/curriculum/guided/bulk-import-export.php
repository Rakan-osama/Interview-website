<?php

$lab = require __DIR__.'/support/design-lab.php';
$review = require __DIR__.'/support/artifact-exercise.php';
$queues = ['Laravel queue batching' => 'https://laravel.com/docs/12.x/queues#job-batching'];
$transactions = ['PostgreSQL transactions' => 'https://www.postgresql.org/docs/current/tutorial-transactions.html'];

return [
    '52-0' => $lab(
        'A large import should return an operation identity and run in controlled background work. Parse records incrementally, store bounded batches and per-row outcomes, and checkpoint at a committed boundary. Limit workers so the import cannot exhaust shared database capacity.',
        'Stream quoted CSV fields instead of splitting each line on commas.',
        ['Run the fixture with a quoted comma in a product name.', 'Use PHP’s CSV record parser on the existing stream.', 'Run the checks for quoted values, an ordinary row, and end of file.'],
        'Starter reads an extra column for North, Ltd. Fixed preserves it as one field and keeps the record shape.',
        'A quoted delimiter is part of a field. The record parser owns that distinction.',
        <<<'PHP'
function csvRows($stream): iterable
{
    while (($line = fgets($stream)) !== false) {
        yield explode(',', rtrim($line, "\r\n"));
    }
}
$stream = fopen('php://temp', 'w+');
fwrite($stream, "12,\"North, Ltd.\"\n14,South\n15,\"A \"\"quoted\"\" name\"\n");
rewind($stream);
$rows = iterator_to_array(csvRows($stream), false);
fclose($stream);
echo json_encode($rows), PHP_EOL;
PHP,
        <<<'PHP'
while (($line = fgets($stream)) !== false) {
        yield explode(',', rtrim($line, "\r\n"));
    }
PHP,
        <<<'PHP'
while (($row = fgetcsv($stream, separator: ',', enclosure: '"', escape: '')) !== false) {
        yield $row;
    }
PHP,
        ['Quoted comma parsed as a value' => '$rows[0] === ["12", "North, Ltd."]', 'Ordinary row stays correct' => '$rows[1] === ["14", "South"]', 'Escaped quotes preserve intended text' => '$rows[2] === ["15", "A \"quoted\" name"]', 'No extra record at EOF' => 'count($rows) === 3'],
        ['PHP CSV record parsing' => 'https://www.php.net/manual/en/function.fgetcsv.php'] + $queues,
        'An import receives a one-million-row CSV with quoted separators. Requests have a strict timeout and the database serves live writes. Customers need progress and individual validation errors.',
        [
            ['Which web response best fits the requirement?', 'Persist an operation and return its ID for progress while bounded background work processes the file', 'The web request need not hold the whole import workload.', 'Read all lines into memory before returning success', 'It can exceed memory and the request deadline.', 'Begin a background job but return “finished” immediately', 'Progress and errors are not yet known.'],
            ['How should records be parsed?', 'Use a streaming CSV parser that understands the chosen quoting and delimiter contract', 'Quoting can make a comma ordinary field content.', 'Split every line at every comma', 'Quoted separators will change the number of columns.', 'Load the complete file into one array first', 'Parsing can proceed incrementally.'],
            ['What should a checkpoint represent?', 'Durably committed progress and associated row outcomes', 'Restarts should not skip work whose effect never committed.', 'The most recent row seen by any worker in memory', 'Reading ahead is not completed work.', 'The total bytes originally uploaded', 'Size alone does not identify completion.'],
            ['Which measure reveals impact on the live database?', 'Live read/write latency, pool saturation, and import throughput under controlled concurrency', 'The job competes with active customer requests.', 'Only max file size in the request validation rule', 'It does not measure processing load.', 'Only progress percentage shown in the UI', 'Progress does not show contention for shared capacity.'],
        ],
        ['Outline ingestion from upload to resume-aware processing.', 'Store the authorized file and operation, parse records as a stream, validate and write bounded chunks with stable row identities, and commit row results plus progress. Bound concurrency and report errors.'],
        ['Which test demonstrates memory safety and real CSV correctness?', 'Use representative growing sizes and quoted fields, observe bounded processing memory and chunk sizes, and assert exact accepted and rejected records. The small exercise accumulates only its three outputs for display.'],
    ),
    '52-1' => $review(
        'A chunk may commit but lose its acknowledgment. Record stable import and row identities and the relevant domain uniqueness. Update durable progress consistently with effects so a retry can safely distinguish completed and pending rows.',
        'Recover an import chunk after its worker crashes just after committing.',
        "Import F14, chunk rows 101–200.\nRows 101–180 accepted, 181–200 rejected with validation details.\nThe transaction commits results and customer updates.\nWorker crashes before broker acknowledgment; the same chunk is delivered again.",
        ['Choose stable identities for source rows and customer business records.', 'Check what progress and row state already committed.', 'Return the existing outcomes on replay rather than adding rows twice.'],
        'Replay finds the recorded accepted and rejected results. Durable progress and the business effects stay consistent and no customer update is repeated logically.',
        'A queue acknowledgment and a database commit belong to different boundaries.',
        'Identify each row under immutable input and operation identity, guard business writes, and commit output and progress together when feasible. Reconcile durable markers and explicitly re-run only unfinished work.',
        ['Force a crash before commit and verify replay does all intended work once.', 'Force a crash after commit but before acknowledgment and verify no duplicate effects.', 'Validate progress matches persisted row outcomes in both cases.'],
        $transactions + $queues,
        'A batch importer commits 20 approved product updates, then disappears before acknowledging queue delivery. The retry sees the same immutable file and chunk range.',
        [
            ['What query helps resolve replay safely?', 'Read durable outcomes for the same import and source row identities', 'They can show which effects already committed.', 'Read only the current worker’s temporary progress pointer', 'It may have been lost in the crash.', 'Count all products globally', 'Aggregate size cannot resolve these updates.'],
            ['What happens if progress advances before business writes commit?', 'A retry may skip rows whose effects never landed', 'Progress and effects no longer agree.', 'Every skipped row is automatically imported by the broker', 'The broker does not know local row decisions.', 'The batch automatically rolls back progress in another service', 'Separate durability domains need explicit coordination.'],
            ['Which identity is unsuitable as the sole stable row key?', 'A new random ID generated on every retry', 'It cannot connect the same source row across attempts.', 'The immutable import identity and stable source row number', 'This identifies a record in the same immutable input.', 'The documented canonical external business key for the target', 'It can support deduplicated domain updates.'],
            ['How should known row validation failures appear after replay?', 'Return their same recorded outcomes without reapplying other rows', 'Failed validation is part of durable import evidence.', 'Silently mark each retried row accepted', 'That misstates validation.', 'Treat all existing import outcomes as duplicate product effects', 'Result tracking and business changes serve different purposes.'],
        ],
        ['Describe row uniqueness and checkpoint consistency together.', 'Use immutable source identity plus row coordinate, add appropriate domain guards, and persist effects together with the row result and progress. Acknowledgment follows durable proof.'],
        ['Give a two-case crash regression plan.', 'Interrupt before commit and after commit before acknowledgment. Replay the same chunk in both cases and verify one intended result per row and correct aggregate counters.'],
        label: 'Resume an import chunk without repeating committed effects',
    ),
    '52-2' => $review(
        'Cancellation stops work at a defined boundary. An earlier committed chunk remains durable. Undoing it requires a separate compensation policy that accounts for later edits and records who changed each row.',
        'Report accurate cancellation after 300 rows have already been published.',
        "Import targets 1,000 rows.\nRows 1–300 committed; rows 301–350 are in flight.\nUser requests cancellation.\nA staff member subsequently edited one previously imported record.\nPolicy permits a separate selective undo request.",
        ['State when the in-flight chunk checks cancellation and what it may finish.', 'Report committed and unprocessed counts accurately.', 'Use row provenance and version checks for any later undo policy.'],
        'Future work stops at the agreed checkpoint. Already committed effects remain unless separately compensated; an independently edited row receives the stated conflict treatment.',
        'Cancellation and reversing prior writes are distinct user actions with distinct guarantees.',
        'Use a durable cancellation flag checked at defined work boundaries. Preserve per-row provenance, report the known partial outcome, and use an approved compare-and-update condition for selective compensation.',
        ['Cancel before any chunk and after a committed chunk in separate cases.', 'Assert state of in-flight work under the documented boundary.', 'Attempt undo of a row modified after import and verify explicit conflict handling.'],
        $queues + $transactions,
        'A customer cancels a catalog import after two chunks commit. Some imported items have since been edited in the main application. A later request asks to undo the cancelled import.',
        [
            ['What does cancellation establish by itself?', 'Future work stops according to the specified processing boundary', 'Earlier commits remain durable until compensated.', 'Every earlier commit is automatically rolled back', 'Commit cannot be reversed by a local cancellation flag.', 'The source upload immediately disappears from all stores', 'Retention and cancellation are different policies.'],
            ['Which row can be especially risky to revert blindly?', 'A row updated by a separate actor after the import', 'Reversal could erase legitimate subsequent changes.', 'An unprocessed row with no change', 'There is no import effect there.', 'Only a rejected input that never reached storage', 'It has no committed effect to compensate.'],
            ['What should the cancellation result report?', 'Committed, rejected, and unprocessed counts as applicable', 'The user needs the actual partial outcome.', 'One blanket success for all planned rows', 'Many rows were not processed.', 'Only the upload byte size', 'Size does not report changed records.'],
            ['Which evidence permits selective undo?', 'Stable source and target provenance plus the applied version or previous value', 'It lets the system detect a later conflicting edit.', 'Only the current operator name', 'It does not identify what was changed.', 'Only the current total row count', 'Counts cannot identify effects or conflicts.'],
        ],
        ['Describe the cancellation and optional compensation contracts separately.', 'Cancellation prevents further eligible chunks and accurately reports partial commits. Compensation evaluates attributable effects under an explicit policy, detects post-import changes, and applies authorized corrections.'],
        ['Give tests for both no-work and already-committed cancellation cases.', 'Cancel before processing, then repeat after one durable batch while another waits. Verify only the appropriate committed outcome survives and no new chunks start past the defined boundary.'],
        label: 'Cancel a bulk import without hiding partial effects',
    ),
    '52-3' => $review(
        'Atomic visibility means readers see one complete validated generation. The data can be processed in batches in private staging. After checks pass, publish through a short transaction or version switch that replaces the active generation.',
        'Design a catalog refresh that never exposes halfway imported records.',
        "Active generation G12 has 1,000,000 visible items.\nG13 loads in 5,000-row chunks.\nOne later chunk fails validation.\nReaders must see only a complete published generation and can tolerate delayed publication.",
        ['Separate staging writes from what public readers can query.', 'Choose a validation and version-switch boundary.', 'Define recovery if the import fails before and after publication.'],
        'Before publication all readers still see G12. A complete valid G13 becomes visible only through an approved atomic switch.',
        'Long-running parsing and validating do not have to hold production locks for the whole operation.',
        'Load immutable staging under a new generation, verify totals and semantic constraints, and switch the active pointer with a short atomic write. Preserve rollback and cleanup rules for old and incomplete generations.',
        ['Read during staging and verify only the old generation is visible.', 'Fail validation and verify the active generation does not change.', 'Publish a valid generation and run concurrent observations for mixed or partial output.'],
        $transactions + ['PostgreSQL bulk load with COPY' => 'https://www.postgresql.org/docs/current/sql-copy.html'],
        'A product catalog replacement builds several batches offline. Web users should see either the prior complete catalog or the replacement. A rollback must remain available for 24 hours.',
        [
            ['What boundary naturally controls public visibility?', 'A short atomic switch of the approved active generation', 'Private staging can proceed before the version becomes eligible.', 'Let readers select the highest staged generation ID before validation', 'They may receive an incomplete draft.', 'Use a side effect every time a batch commits directly to visible rows', 'That exposes partial generations.'],
            ['What happens when the last staged chunk fails validation?', 'Keep the previous published version and report the failed staging result', 'An incomplete generation is not eligible for release.', 'Publish all earlier successful chunks', 'That breaks atomic visibility.', 'Clear the old version now so users cannot compare', 'That creates unnecessary interruption.'],
            ['Why retain the previous generation after switch?', 'It supports rollback while the agreed window is open', 'Rollback needs known complete prior data.', 'It should be appended to public results together with the new version', 'The contract allows one generation at a time.', 'It lets active readers use all versions without checking a version', 'Readers still require one coherent intent.'],
            ['What check is strongest around the actual publish operation?', 'Observe concurrent readers before, during, and after switching and confirm complete allowed generations', 'It tests public visibility at the right boundary.', 'Only inspect staging row counts after successful loading', 'That does not check reader behavior.', 'Only time how long the first chunk takes', 'That does not establish a coherent public cutover.'],
        ],
        ['Write the staging, validation, publish, and rollback sequence.', 'Create a new staged generation, load it in bounded chunks and validate it, then switch the active generation atomically. Keep the previous known-good generation through its rollback window.'],
        ['Which test verifies partial staging stays private?', 'Read through public entry points while some new chunks have committed to staging and one is withheld. Assert all results reference the old generation until the validated switch.'],
        label: 'Publish one complete catalog after staged processing',
    ),
    '52-4' => $review(
        'A secure export needs explicit data scope, time semantics, artifact lifetime, and serving policy. A spreadsheet may interpret a text cell as a formula, so choose an export format or target-specific text handling appropriate for user-controlled strings.',
        'Design an expiring tenant export with an agreed data snapshot.',
        "Export includes tenant-scoped customer IDs and user-entered labels.\nProduct promises values as of approval, not eventual processing time.\nResult is private and eligible for download for 12 hours.\nTarget clients include spreadsheet applications.",
        ['Describe how the worker obtains the approved data version and fields.', 'Authorize both creation and private retrieval independently.', 'Choose a spreadsheet-safe text policy and verify cleanup and diagnostic boundaries.'],
        'Authorized users receive the intended approved snapshot from a private expiring artifact. Untrusted labels cannot silently acquire spreadsheet behavior under the supported policy.',
        'Decide what each cell is meant to represent and which data revision the report promises.',
        'Capture a stable approved snapshot or version, use tenant-scoped generation and authorization, and manage private retention. Use explicit text-typed spreadsheet cells or a verified target-specific CSV policy, and report safe categorized errors.',
        ['Change data after approval and verify the export matches its promised reference time.', 'Check expired and cross-tenant retrieval cannot return content.', 'Export benign boundary strings and verify supported clients interpret them as literal text.'],
        ['Laravel filesystem' => 'https://laravel.com/docs/12.x/filesystem', 'OWASP spreadsheet CSV interpretation guidance' => 'https://owasp.org/www-community/attacks/CSV_Injection'],
        'A weekly export promises an immutable Monday snapshot. Workers may run on Wednesday. Customer display names are exported into a spreadsheet, and retrieval requires current tenant permission.',
        [
            ['Which source should the worker use?', 'The authorized historical version or materialized Monday snapshot', 'The worker’s execution date should not redefine report contents.', 'The latest editable table without timestamp contract', 'It could contain Wednesday changes.', 'Monday filename paired with Wednesday data', 'The label would misrepresent the snapshot.'],
            ['What is required when a user attempts download?', 'Check current scoped permission and expiry under the stated policy', 'Authorization at generation alone is stale by retrieval.', 'Accept any requester with the report basename', 'A filename does not authorize disclosure.', 'Extend expiry on every failed retrieval attempt', 'Denied calls should not alter retention.'],
            ['Why is quoting a value as an ordinary CSV field alone insufficient for the spreadsheet contract?', 'CSV quoting defines data syntax but may not control how an application interprets opened cells', 'Application semantics need an explicit defensive policy.', 'Quoting all values gives each cell a reliable spreadsheet text type', 'CSV does not encode a dedicated typed-cell schema.', 'Quoted cells cannot contain legitimate punctuation', 'Quoted content can preserve punctuation.'],
            ['Which evidence checks retention and error handling?', 'Observe expiry and scoped cleanup, then inspect error paths for approved minimal diagnostics', 'This verifies both artifact lifecycle and data boundaries.', 'Only test that a valid output can be opened once', 'Valid retrieval does not exercise expiry or errors.', 'Log full customer rows so failures are reproducible', 'Safe reproductions can use synthetic fixtures instead.'],
        ],
        ['Write the security and consistency boundaries for export.', 'Authorize creation and retrieval, use an explicitly scoped data version and approved fields, produce a private expiring artifact, encode untrusted strings under a verified reader policy, and keep errors free of unnecessary source data.'],
        ['Give a test sequence for data drift, expiry, and cell interpretation.', 'Approve the snapshot, change live data, generate and compare results. Check authorized and denied retrieval before and after expiration. Open synthetic text cells in supported clients and verify literal rendering.'],
        label: 'Export a private, scoped and reproducible snapshot',
    ),
];
