# Backend Lab Notes Library

Open [My Notes](http://127.0.0.1:8181/notes) with XAMPP Apache and MariaDB running. The local installation includes compiled assets. Wait for any open drafts to finish saving and refresh once after an upgrade.

## Sidebar controls

The left button toggles the main navigation. The Folders button independently hides or shows the Notes sidebar. Both controls stay accessible while scrolling. At 1080 CSS pixels and below, folders open in a drawer. Escape, Close, or a tap outside dismisses the drawer. Resizing to desktop restores the saved preference.

[Expanded](sidebar-open.png) ? [Collapsed](sidebar-collapsed.png) ? [Mobile](sidebar-phone.png)

## Organizing notes

- Use the plus beside Collections to add a folder. A learning track can suggest its name. Hover or focus a folder to open its menu, create a subfolder, change its icon or color, move it, or delete it. The deletion dialog shows affected items, including drafts and archived notes. Keeping contents moves direct notes and promotes the subfolders. Deleting a branch and its notes requires typing the folder name. Notes use soft deletion.
- Drag a note onto a folder or use Move to collection. A folder includes descendants. Click Including subfolders for direct notes only. Use Manual order and drag cards within a folder and section, or use Move up and Move down. Drag folders to sort them or choose another parent in the folder editor.
- Use Select to work across pages. Select all matching includes off-page matches. A filter change resets selection. The actions menu also opens the read-only preview and ZIP export. Unpack a multi-note ZIP to access individual restorable packages.
- Open the Tags settings to create, recolor, rename or merge tags. The full editor suggests tags, supports nested collection paths, and lets you choose additional lessons. On a lesson, choose Full editor to change or remove lesson relationships.
- Search uses title, searchable content, tags, lessons, tracks and collections. Use Filter to combine languages and required block types. Flowcharts count as diagrams. Click a filter chip to remove it. Use the plus beside Smart collections to save the current filters. Use Ctrl+K or Command+K for workspace search. The text editor keeps its link shortcut.
- Use the three view buttons to choose Grid, List or Grouped. A note with multiple tags or lessons can appear under multiple group headings. The header counts unique notes. Pinned results have their own section. Groups can continue on another page.
- More views includes Recently edited, Mastered, Drafts and Archived. Unorganized counts published notes without a folder. Navigation counts refer to the chosen category before applying extra search filters.
- Click a card's status icon to set a review status and optional date. Any current block marked Needs revision means Needs review. All current study blocks understood means Mastered. Partial progress means Learning. No graded results means Not reviewed. A manual choice remains until the next graded answer. Editing a personal answer alone does not grade a block. Review dates are explicit and use the application's UTC date.

## Implementation and migration

The authenticated Laravel library reuses Blade, Bootstrap, MariaDB and the existing editor, document validator and renderer. A separate TypeScript entry point handles navigation, dialogs, selections and URL state. SortableJS provides folder dragging. Click anywhere on a card to open the note. Use the card menu to move it to a collection or Select for bulk actions.

The new migration extends note_collections with a parent, position, icon and color. Sibling uniqueness replaces per-account name uniqueness. Owner locks serialize tree updates and allow validation of root names and cycle prevention. Notes gain position, viewing and review fields. New tables store note_content_types, note_languages, note_lesson, note_preferences, note_saved_filters and note_review_history. The old note_tag and note_review_states tables remain authoritative for tags and study blocks. No document format conversion is required.

The indexer validates documents and rebuilds derived metadata in batches. The existing full-text index on title and search_text supports text ranking. Escaped substring searches also cover code symbols and short terms. A shared owner-scoped query serves the library and review actions. Card queries fetch a page of 24 records and bounded snippets. The reader loads on demand. Metadata actions invalidate stale editor revisions. Viewing and study actions do not change the content edit date.

The original installation contained 8 published notes and 4 drafts, all unfiled, with 1 collection and 5 tag assignments. The implementation does not automatically move them. The recovery directory outside the project contains the source archive, verified Git bundle, private storage, database exports and original-record fingerprints. To recover, preserve newer writes first and restore a matching checkpoint in isolation before switching. The migration has no destructive rollback.

## Verification

- 84 PHPUnit tests with 33,424 assertions, 3 Vitest tests and 9 Playwright workflows passed in the isolated installation. Tests include privacy, cycles, moving and ordering, merging tags, stale versions, study aggregation, secondary lessons, bulk ZIPs, browser drag-and-drop, preview, search, paging controls, accessibility checks and existing notes workflows.
- MariaDB 10.4.28 with 1,000 synthetic notes, ten warm controller and Blade renders per query after two warmups. The default view measured 62.8 ms median and 112.4 ms maximum with 16 queries. Content search matching 250 notes measured 181.5 ms median and 286.5 ms maximum with 16 queries. Short-term search measured 129.7 ms median. Grouped view measured 74.6 ms median. Timings exclude browser, network and authentication. See the implementation [file list](files.txt).
- Chromium screenshots use an isolated learner and sample content. [Grid and nested folders](grid.png), [List](list.png), [Grouped](grouped.png), [Filters](filters.png), [Search](search.png), [Ctrl+K](quick.png), [Bulk selection](bulk.png), [Save smart collection](smart.png), [Dark](dark.png), [Mobile](mobile.png), [Mobile navigation](drawer.png).

## Rebuild and test

On a new installation, follow the repository README first. Back up before migration. These commands use PHP 8.5, the PHP zip extension, Composer and Node 22.

```powershell
composer install
npm.cmd ci
npm.cmd run build
php artisan migrate --force
php artisan notes:index
# After a successful validation
php artisan notes:index --apply
php vendor/bin/phpunit --do-not-cache-result
npm.cmd test
```

Run browser tests only with an isolated test learner and database. Set NOTES_TEST_URL, NOTES_TEST_EMAIL, NOTES_TEST_PASSWORD and optionally BROWSER and NOTES_TEST_LESSON, then run `npm.cmd run e2e`.

## Limits

Chromium viewport tests do not cover physical touch devices, Firefox or Safari. Accessibility scans covered selected screens. Benchmark figures are local measurements. Substring searches can still scan the owner's matching rows. ZIP generation uses temporary disk space and the existing importer has a 150 MiB limit per package. Restoring related lessons depends on their availability. Manual order is scoped to the current folder and section. The app provides no new recycle-bin UI.
