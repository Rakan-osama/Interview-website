# Fintech Backend Engineering delivery log

## P01 audit

Baseline 1103594. Local Git bundle storage/app/pre-fintech.bundle verified complete. MariaDB dump storage/app/pre-fintech.sql completed, 11297775 bytes, SHA256 c3ae582d8df91d4056a2783ec671b76b477f60f29273644d4198c0b8a607dd7f. No restore performed. PHPUnit passed 55 tests and 14740 assertions. MariaDB 10.4.28, 79 active tracks, 531 active lessons and 4016 eligible variants. BCMath is available in host PHP, browser capabilities require separate checks.

Manifest range boundaries are inclusive. Module dependencies are suggested preparation. Inside a module use prior topics as the reading sequence. No access gates. Each topic requires five questions at each of three difficulties. Original numbered titles and requirements are retained under database/content/fintech. All 544 consecutive topics, 32 groups, 50 incidents and 50 benchmark prompts counted.

Overlap map for editorial comparison

- Payments & Race Conditions (8), Reliable Payment Processing (5) overlap modules 5, 11–13. Compare new cases against existing timeout, idempotency and webhook prompts.
- Wallets and P2P Ledger Design (5), Top-ups, Withdrawals, and Reconciliation (5) overlap modules 6, 10, 14. Require explicit posting traces and counterparty evidence.
- Returns, Refunds, and Disputes (5), Marketplace Settlement (5) overlap modules 15 and 27. Add settlement file and fee evidence.
- Subscription Billing and Entitlements (5), Approval Workflows and Audit Trails (5) overlap modules 31–32. Separate financial decisions from application permissions.

## Publication

releases.json is the ordered allowlist of verified publication batches. Unlisted topics remain pending. Research catalog links are starting points. Confirm claims, exact scope and dates for each release. Keep examples synthetic, defensive and non-operational. No compliance certification or real money.

## P02 track structure

Validated the dry run and published the track and 32 ordered groups twice. No blank lessons inserted. The dedicated roadmap rendered 544 numbered rows in Chromium at 390px dark and 1366px light. Core milestone totals remain 32, 477 and 22. 30 focused PHPUnit tests and 485 assertions passed. Catalog and interview links activate on first release. Stable global slugs fintech-N and source keys fintech:lN:qK. Use php artisan fintech:publish --dry-run before publishing. Existing mismatched content aborts the transaction. No schema migration.

Next P03 batch B001, lessons 1–5. Check lesson examples, references, mixed question difficulty and repeat import before counting them.

## P03 Junior · B001 published 2026-12-22

Lessons 1–5 in module 1. 75 questions across three levels, 15 runnable PHP examples, 10 warmups, five Laravel labs with 15 MariaDB cases. 35 host PHP checks (examples, starters and solutions) and all 15 MariaDB outcomes passed. No exact prompt matches to existing rows at import. Semantic uniqueness across the whole bank has not been certified. Repeating publication preserved IDs. Chromium on XAMPP ran all 15 worked examples, first SQL case in each lab, loaded 15 questions per page, narrowed to five Senior questions, tested written and choice submission, opened a Senior interview and counted 80 tracks. Widths 390 and 1366 checked.

Source review on 2026-12-22: FSB for scope (1), Visa and Adyen for actor roles and stages (2, 4, 5), Adyen settlement for reconciliation (2, 5), Paymob processed vs response callback (1, 4), Stripe API idempotency (4). CBE digital bank and payment licensing announcements are awareness references only (3, 4). Official search excerpts available, direct automated CBE retrieval rejected. Recheck current rules before publishing legal specifics. All figures, dates, posting assumptions and adapter status codes are teaching fixtures.

One initial Apache request failed with MissingAppKeyException. Repeated concurrent requests did not reliably reproduce this prior intermittent error. Scoped Laravel dotenv to request-local adapters on threaded Apache only, preserving the key and console behavior. Full browser replay and 18 concurrent requests returned successfully. Monitor for recurrence. Core badge depends on 428 core lessons. Global activity totals reflect published lessons, existing engineering levels exclude fintech.

Next B002 · research and author topics 6–12. Add 105 independently reviewed questions, 21 examples and 7 labs. Use progress.json for remaining scope. Keep later phases pending.

## P03 Junior · B002 published 2026-12-22

Module 1 is complete at 12 lessons and 180 questions. Added seven lessons, 105 questions, 21 worked PHP examples, 14 warmups, seven Laravel labs and 21 read-only MariaDB cases. All 49 PHP checks in the new batch passed, including the intended differences in starters. All 36 MariaDB fixture outputs passed. All 105 normalized new prompts differed from each other and the live prompt bank. Semantic duplication review across the full bank remains pending. PHPUnit passed 59 tests and 14,946 assertions.

The publisher dry run, batch import and repeat full import succeeded. Existing core milestones still counted 32, 477 and 22 lessons. Reviewed Stripe for merchant responsibility, OCC for US partnership risk, Google and GSMA for wallet distinctions, CFPB, NAIC and SEC for product mechanics, Adyen for fees and lifecycle, Paymob for callback roles, and Modern Treasury and Laravel for corrections and transactional boundaries. Regional legal specifics remain outside these exercises.

Initial Chromium runs encountered connection resets. The Windows Application log identified Apache worker crashes in php8ts.dll 8.5.0. Earlier crashes also appear in the Apache log. A follow-up browser replay used the same repository static assets supplied by the harness and live XAMPP for application routes. The roadmap, both viewport sizes, all seven lessons, 21 PHP runs, seven SQL exercises, difficulty filtering, choice and written submissions, and Senior interview navigation passed in that replay. Full static asset delivery under the affected Apache environment remains unstable. No XAMPP settings were changed.

Next batch B003 covers lessons 13–17. Follow the publication checklist and verify runtime behavior on XAMPP.

## P03 Junior · B003 published 2026-12-22

Published lessons 13–17 in the money representation module. The track totals 17 lessons and 255 questions. Added 75 questions, 15 worked PHP examples, ten warmups, five Laravel labs and 15 MariaDB fixture cases. Checked SIX and Adyen for code and scale conventions, BIS for fiat context, PHP for binary floating point, integers and BCMath, and MariaDB and MySQL for exact SQL types. The examples are synthetic and the fixed-point SQL exercise targets the existing MariaDB engine. SQLite treats DECIMAL with binary numeric affinity, so its endpoint test verifies fixture wiring and the rounding result is tested on MariaDB.

All 35 host PHP executions and 51 MariaDB cases passed. All 75 normalized prompts differed from existing prompts and one another. PHPUnit passed 60 tests and 15,022 assertions. Import dry run and repeat import passed. Core milestone counts still read 32, 477 and 22.

Chromium with repository static assets and live XAMPP routes passed both viewport sizes, all 15 worked examples, each lesson’s first SQL case, question filters, choice and written submissions, and interview launch. On lesson 17 Chromium edited and ran a PHP answer, submitted it, then reloaded to confirm the saved code and collapsed professional answer.

Next batch B004 covers lessons 18–22. Review PHP BCMath support in the exact browser runtime as well as XAMPP PHP. Verify the signed rounding examples and review the pricing contract examples before publishing.

## P03 Junior · B004 published 2026-12-22

Published lessons 18–22. The track totals 22 lessons and 330 questions. Added 75 questions, 15 worked PHP examples, ten warmups and five Laravel labs with 15 MariaDB cases. Consulted MySQL and MariaDB for expression types and rounding, PHP for BCMath and its rounding modes, Stripe for invoice tax configuration, and Adyen for report column shapes. The tax rates and fee tariffs in the examples are synthetic.

All 35 host PHP executions and 66 MariaDB cases passed. The browser runner executed BCMath multiplication and rounding. All 75 new normalized prompts differed from existing prompts and one another. PHPUnit passed 61 tests and 15,078 assertions. The fixture test advances its clock to exercise all read-only cases without changing the application’s rate limit. Dry run, batch import and repeat import passed. Core milestones still counted 32, 477 and 22 lessons.

Chromium with repository static assets and live XAMPP routes passed both viewport sizes, all 15 PHP examples, first SQL case per lesson, practice difficulty filtering, three question interaction types, saved coding draft restoration, collapsed solution after reload and Senior interview launch.

Next B005 · Module 2 · lessons 23–27. Verify conservation, deterministic allocation, quote direction and expiry, signed arithmetic bounds and idempotent transaction effects.

## P03 Junior · B005 published 2026-12-22

Module 2 is complete. The track totals 27 lessons and 405 questions. Released lessons 23–27 with 75 questions, 15 PHP examples, ten warmups and 15 new MariaDB cases. Reviewed Brick Money for allocation behavior, Adyen and Stripe for currency roles, MariaDB for constraints and signed storage, and PHP for numeric bounds. The quotes, rates, amounts and authorization rules are synthetic.

All 35 new host PHP executions and all 81 MariaDB cases passed. The 75 new normalized prompts differed from existing prompts and one another. PHPUnit passed 62 tests and 15,153 assertions. Dry run, batch import and repeat import passed. Core milestones still counted 32, 477 and 22 lessons.

Chromium with repository static assets and live XAMPP routes passed both viewport sizes, all 15 worked examples, each lesson’s first SQL case, practice filters, choice and written submission, interview launch, and a saved coding attempt that restored with the professional answer collapsed.

Next B006 · Module 3 · lessons 28–32. Build the first accounting batch around one small wallet operator’s books. Use the IFRS Conceptual Framework for financial elements, OpenStax for journal and trial balance mechanics, and the existing ledger references for engineering guarantees. Review account classification, signed debit and credit examples and per-currency equality before publication.

## P03 Junior · B006 published 2026-12-22

Published the first five lessons in accounting fundamentals. The track totals 32 lessons, 480 categorized questions, 96 worked PHP examples, 64 warmups and 32 Laravel labs. Reviewed the IFRS Conceptual Framework for account elements, OpenStax for journal and trial balance mechanics, and Modern Treasury for posting integrity and per-currency balance. The wallet example represents a synthetic entity with approved assumptions for the exercises.

All 35 new host PHP executions and all 96 MariaDB fixture cases passed. The 75 new normalized prompts differed from existing prompts and one another. PHPUnit passed 63 tests and 15,224 assertions. Dry run, batch import and repeat import passed. Core milestones still counted 32, 477 and 22 lessons.

Chromium with repository static assets and live XAMPP routes passed both viewport sizes, all 15 new PHP examples, each new lesson’s first SQL case, question filters, choice and written submissions, coding execution and answer persistence, and Senior interview navigation. The native Apache worker instability noted in B002 remains an environmental issue.

Next B007 · Module 3 · lessons 33–37. Extend the same synthetic wallet operator to a versioned chart of accounts, journal group and line validation, a wallet subledger tie-out, normal balance projections and a reserve-to-available calculation. Start by checking docs and sources for those five concepts and the existing module fixtures. Author the 75 new questions and add the five SQL fixtures before allowlisting a batch. Keep the Junior phase in progress until all 122 lessons pass.
