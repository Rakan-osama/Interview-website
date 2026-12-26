# Backend Lab Notes

## Run locally

Start XAMPP Apache and MariaDB and open [My Notes](http://127.0.0.1:8181/notes). Sign in with the existing learner account. The local deployment includes the compiled browser assets and the migration has already run. No Node server is required.

- **Writing.** Use Insert, type a slash or use the plus in the block gutter. Select text to format it. The grip opens block actions. Alt+Shift+Up or Down moves the selected block. Ctrl+S or Command+S saves.
- **Lesson notes.** Click into the code block to type. The sliders open block settings. The editor uses the available space inside the lesson. Narrow layouts show settings on demand, using the free side margin when available. Escape closes settings or exits fullscreen. Full editor opens the saved draft and retains the lesson. Lesson drafts shows previously saved drafts for this lesson.
- **Tables.** Pick the dimensions, drag across cells to select, then open block settings to merge or style. Drag a column boundary to resize. Right-click a cell for settings.
- **Code and diagrams.** Choose a filename and language, then use the pencil or click the source to edit. Choose Edit diagram for the graph canvas. Click or drag a shape from the palette, or choose Shape and Add node. Type immediately or double-click an existing shape to edit its text. Enter confirms, Shift+Enter adds a line, and Escape cancels the text edit. You can also select a shape or connector and edit Label. Drag between dots to connect shapes. Choose Apply diagram to commit canvas edits. Mermaid is a separate source block.
- **Studying.** Review in the reader starts a session for one note. Review in the library uses the active search, tag, track, lesson, collection and review filters. Questions, flashcards, hidden answers and definitions support private review progress.
- **Saving.** New notes enter Drafts on autosave. Save note makes them appear in the normal library. Existing notes autosave after 1.5 seconds. Wait for Saved or Draft saved before leaving. Recovery via IndexedDB is specific to the browser session. A stale revision produces a conflict with options to inspect the latest version, export or save a copy.
- **Backups.** Open Note actions in the toolbar or History and export in the reader. ZIP includes the current document, uploaded files and current review state. Restore JSON or ZIP as copy is available from a new note. A JSON file alone retains references to uploaded files. Use ZIP for portable media.

## Implementation

The existing Laravel 13 and Blade application serves local Bootstrap and Bootstrap Icons. Tiptap 3 uses native ProseMirror documents with stable block UUIDs. CodeMirror 6, X6 and Mermaid load when needed. The separate reader uses Highlight.js and lightweight SVG views. The frontend is built with esbuild from the locked npm dependencies. The code, terminal and API blocks are documentation only.

The migration adds versioned JSON content, text for search, a summary, draft and organization fields to notes. It adds colored tags, collections, revisions, original sources, links, review states and private attachment metadata. Original body and imported document fields remain in place. The reader, preview and editor use the same structured source. The legacy renderer remains available for unconverted records. The API uses the existing authenticated web routes, CSRF tokens, owner-scoped queries, validation, row locks and revision checks. Non-image files are downloads.

## Rollout and verification

The recovery checkpoint contains a verified Git bundle, project archive, Apache configuration, private storage and MariaDB exports. A separate MariaDB restore produced an identical deterministic re-export. Two final baseline exports agreed before the local migration. The identified originals comprised seven Markdown notes, one imported structured document and five tag associations. Conversion succeeded for all eight. A repeat run found zero pending records. The digest of original fields and tag associations matched after migration, including ownership, relationships, source content and timestamps. Each note had an original source and a revision. The later lesson layout fix only changes application files.

Automated checks covered 78 PHPUnit tests with 33,345 assertions, three Vitest tests and eight Chromium workflows. The browser suite exercises merged and resized tables, exact source and code copying, editable graphs, blank flowchart creation and inline label editing, valid and invalid Mermaid, review progress, failed saves, refresh recovery, concurrent editing, image upload and ZIP restore, responsiveness, a lesson-to-full-editor handoff and a long document. Windows clipboard line endings are normalized for comparison. The reader test with 30 code blocks and six graphs mounted zero CodeMirror instances. A separate combined check rendered all of the table, PHP, diagram, screenshot, callout, question and three outline anchors. All eight converted records were opened as isolated copies in both views without triggering writes.

### Development and repeatable checks

Run from the project directory using PHP 8.5, Composer and Node 22 with npm. For another installation, follow the repository README for private configuration and database recovery first. Back up the target before applying migrations.

```powershell
composer install
npm.cmd ci
npm.cmd run build
php artisan migrate --force
php artisan notes:convert
# After verifying the dry run and backup
php artisan notes:convert --apply
php vendor/bin/phpunit --do-not-cache-result
npm.cmd test
```

Browser tests create records. Run them in an isolated database and application with a test learner. Set NOTES_TEST_URL, NOTES_TEST_EMAIL and NOTES_TEST_PASSWORD. NOTES_TEST_LESSON can override the default Abstraction lesson path with another published lesson URL ending in #notes. Install Chromium with `npx.cmd playwright install chromium` or set BROWSER to an installed Chromium executable. Run `npm.cmd run e2e`.

To recover a previous installation, preserve any newer learner data first. Restore the matching code, private configuration, storage and SQL backup into a separate empty target and verify it before switching over. The additive schema deliberately has no destructive down migration.

### Limits and follow-up

- Documents are limited to 512 KiB of encoded JSON, with a separate 10 MiB limit per upload. Graphs allow 250 nodes and 500 edges. ZIP restore has a 150 MiB overall browser limit. Remote images require HTTPS and remain links.
- History retains the latest 100 ordinary snapshots plus the original migration snapshot. Autosaves share five-minute checkpoints. Restoring a version creates a new revision. ZIP backups exclude prior history. References to other notes, tracks and lessons depend on the corresponding records in the target workspace.
- Markdown flattens custom blocks, merged cells and colors. HTML is sanitized. PDF uses the browser print dialog. Visual diagrams and Mermaid source are independent. The visual templates are editable graphs and do not enforce formal UML notation. Mermaid disallows unsafe directives and external resources.
- Tests used Chromium with desktop, tablet and phone viewport sizes. Real devices, Firefox and Safari remain useful follow-up checks. Automated accessibility scans covered the tested reader screen, with keyboard checks in the editor. A complete accessibility audit is still outstanding.

See [the file inventory](files.txt) and the captured [lesson editor](lesson-fixed.png), [lesson settings](lesson-drawer.png), [full editor](note-editor.png), [insert menu](note-insert.png), [reader](note-reader.png), [diagram builder](diagram-builder.png), [shape editing](flowchart-edit.png), [dark theme](note-dark.png), [tablet](note-tablet.png), [mobile editor](note-mobile-edit.png) and [mobile reader](note-mobile.png). The screenshots use an isolated test account.
