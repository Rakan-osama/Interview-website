# Decision log

Record ID, date, phase, decision, alternatives, rationale, consequences and verification.

Initial proposed decisions: clean sibling rebuild; preserve legacy backup; Laravel/Blade/Bootstrap; local static editor assets; manual tasks plus confirmed suggestions; optional daily recommendation; safe runner conditional; curriculum level not professional certification. Validate environment and record any deviations.

D001 · 2026-12-13 · P00 · Engineering approval under the requested non-destructive rebuild. Adopt P00.md crosswalk and isolated backend-lab/ sibling of platform/ with separate database and loopback Apache binding. In-place upgrade rejected because overlapping seed snapshots and two accounts risk data loss. Retain authentication. Private local backups verified against 59 tables and 544 extracted files. This approves preparation only, no deletion or cutover.

D002 · 2026-12-13 · P01 · Use 127.0.0.1:8181 to avoid hosts edits and LAN exposure. Laravel 13 on PHP 8.5, database sessions, file cache and sync queue. Sibling backend-lab has no shared application dependencies. No self-registration as existing owners will be migrated. Evidence P01.md.

D003 · 2026-12-13 · P02 · Preserve source IDs because 5,606 lesson/slug pairs repeat. Map only explicit successors. Insert-only import from pinned P00 archive to avoid overwriting subsequent user edits. No new written grades. Historical MCQ choices scored from snapshot keys and distinguishable by source_key. P02.md and reconcile.php record checks.

D004 · 2026-12-13 · P03 · Use Bootstrap offcanvas under 992px and 220px rail above. Preserve only broad retired route redirects where exact semantic links are unknown. P03.md captures layout checks.

D005 · 2026-12-13 · P04 · Scope lesson and group routes through track relationships. Review references embedded questions directly. Show Unassigned for unknown levels pending P05. Render original HTTPS references with no claim of editorial verification. See P04.md.

D006 · 2026-12-13 · P05 · Use stable supplemental lesson keys and the existing lesson groups for new curriculum topics. The reviewed seeder appends new lessons to their track group and repeats publication without creating duplicates. This avoids introducing a separate curriculum model. Reconciliation distinguishes supplemental records from the 523 legacy originals. Evidence P05.md B053.

D007 · 2026-12-13 · P05 · Use published-coverage.csv as the evidence mapping for all 204 baseline topics. The original lexical inventory remains available for candidate discovery. Distinguish reviewed design exercises from executed examples in evidence. See P05.md for database, batch and route verification.

D008 · 2026-12-13 · P06 · Grade the two imported choice types only. Preserve original choice option IDs and use the existing unique attempt source key for scoped retry identity. Track variant viewing separately for unseen-first group practice, and derive incorrect review from each learner's latest choice attempt. Preserve lesson-level historical drafts as owner-only reference text. See P06.md for verification.

D009 · 2026-12-14 · P06 · Consolidate choice assessments in routine selection when their lesson, prompt, candidate inputs and grading agree exactly. Keep each original question and historical link. Surface distinct feedback after an authorized submission. Similar wording and differing open-ended answers still require editorial review. Evidence P06.md.

D010 · 2026-12-14 · P06 · Withdraw identified rubric placeholders and choices with a complete generic template signature from new scoring. Keep their original records and historical results. Store the editorial reason on the variant, with the repeatable manifest as publication input. Each affected lesson retains a routine choice question. Evidence P06.md.

D011. 2026-12-14. P06. Store explicitly saved written practice drafts by owner and variant. Keep the imported lesson-level draft as a separate read-only reference. Saving, clearing and revealing leave assessment history untouched. Preserve whitespace for code answers. Evidence in P06.md.

D012. 2026-12-14. P07. Keep the existing pinned CodeMirror 5 installation as the shared lightweight editor and add upstream static modes. The replacement serves all assets directly from Apache. Use curriculum results and local execution instructions because isolation requirements could not be demonstrated on the Windows host. Evidence in P07.md.

D013. 2026-12-14. P08. Preserve the legacy note document while allowing Markdown edits. Render imported document blocks in the existing shared code editor and derive a lesson note's track from the parent lesson. Keep deleted notes recoverable in the database. Tags remain private to their owner. Evidence in P08.md.

D014. 2026-12-14. P09. Use an owner-row transaction to serialize valid board position changes while preserving completion timestamps. Suggestions use private progress and require a separate confirmation. Preserve their original lesson identity for deduplication and soft-delete discarded tasks. Evidence in P09.md.

D015. 2026-12-14. P10. Use publisher-listed edition page counts and publisher-backed chapter bookmarks. Derive percent from pages and completion. Store the personal reading plan in the existing owner/book record with an optional status. Link reading notes and tasks through their existing book keys. Evidence in P10.md.

D016. 2026-12-14. P11. Require complete coverage at each populated level and all lower levels for a curriculum milestone. Review existing supported advanced exercises for Senior designation because all published lessons were labeled Junior or Mid-Level. Change only level metadata for selected exercises, with no changes to lesson content, identities or progress. Evidence in P11.md.

D017. 2026-12-14. P11. Count lessons as unstudied until opened or manually completed, and calculate current MCQ weakness from the latest owner attempt. Bookmarks express an independent learner choice. Recommendations are optional and the existing task confirmation route controls task creation. Evidence in P11.md.

D018. 2026-12-14. P12. Deploy only backend-lab/public and preserve the separate original application for rollback. Keep the framework and exercised test tools. Remove unused starter queue/console settings and the unused mocking development packages through Composer. Use owner-scoped projections and joins supported by measured route profiles. Evidence in P12.md.

D019. 2026-12-14. P13. Declare PHP example extension requirements in their existing lesson metadata and use the PHP manual's current exception-handling pages in the publication. Retain the previous work and local CLI execution decision. Evidence in P13.md.

D020. 2026-12-14. P14. Keep the verified workspace installation and loopback virtual host on port 8181. Rehearse recovery in dedicated schemas and retain both the P00 original set and a separate replacement recovery set. Evidence in P14.md.
