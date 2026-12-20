# UI/UX implementation specification

## Phase 0 — Audit
Inventory Blade layouts, CSS, JS, editor integration, routes and existing components. Capture baseline screenshots at 390, 768, 1024 and 1440px. Verify dashboard counts, progress semantics, question types and actual PHP/SQL execution. Record defects separately from proposals. The supplied screenshots show six screens, not the entire application.
Gate: route/component inventory and reproducible baseline.

## Phase 1 — Design system and shell
Use shared Blade components for buttons, cards, badges, tabs, breadcrumbs, inputs, empty states, alerts and code blocks. Use CSS tokens for colors, typography, spacing, borders, focus and elevation. Suggested light palette: background #F6F7FB, surface #FFFFFF, text #172033, muted #64748B, primary #4F46E5; verify contrast. Use a 4/8px spacing rhythm, 14–16px body text, 24–28px page titles, restrained borders and consistent icons. Responsive collapsible sidebar; group existing routes into Overview, Learn (Learning Tracks), Practice (Interview Practice, Labs), Personal (Notes, Tasks, Books). No duplicated features. Keep keyboard focus and accessible labels. Avoid gratuitous animations. Reuse existing asset pipeline; serve built assets through Apache.
Gate: shared components on all six observed screens, keyboard navigation, no horizontal page overflow.

## Phase 2 — Dashboard
Keep completion, remaining lessons, tasks and notes. Add clear resume action, category progress bars, recent activity and actionable review links using actual stored data. Distinguish visited, completed, unvisited and assessed; reconcile 531 total versus 528 unstudied by checking definitions rather than assuming a bug. Label curriculum milestones as completion, not professional seniority. Compact empty states. No fake charts or fabricated scores.
Gate: fresh and populated accounts display accurate independent counts and working links.

## Phase 3 — Learning catalog
Replace default seven-page flat card browsing with grouped domains and expandable tracks, search, level/status filters and progress. Retain pagination or lazy loading where needed. Show concise titles, descriptions, lesson counts and progress. Provide direct lesson search and a clear no-results state. Preserve stable URLs.
Gate: all 79 observed tracks (or actual audited count) remain discoverable; filters combine correctly; no orphaned lessons.

## Phase 4 — Lesson workspace
Desktop: lesson navigation on left, readable main content, optional sticky on-this-page outline on right. Collapse auxiliary panels on small screens. Support flexible content blocks: definition, motivation, mechanism, example, counterexample, trade-offs, diagrams, references and exercises. Do not force identical sections on every topic. Use readable 65–85 character prose measure; code may use wider space. Read-only snippets auto-size to content; long snippets have expand/collapse and copy. Editable examples explicitly enter editor mode. Display output in a separate panel. Save notes and bookmarks without losing position. Previous/next lesson controls.
Gate: Encapsulation explains invariants, visibility versus behavior, before/after code, limitations and interview questions; SQL and networking lessons use appropriate distinct layouts. No placeholder content.

## Phase 5 — Practice and interviews
Use a shared practice shell with question number, topic, difficulty, progress, previous/next and review controls. Render by question type: compact MCQ, output prediction, open-ended response, code review, executable coding, SQL and system design. Do not show edit/reset controls for read-only MCQ material. Save drafts where supported, reveal explanations after attempt or explicit reveal, distinguish self-assessment from automatic grading. Curated follow-ups and question selection only; no AI. Replace generic artifact-analysis prompts with task-specific requirements; never label a function stub as a concrete buggy implementation without evidence. Use plausible distractors and meaningful variants. Preserve attempt history.
Gate: each retained question type has a tested workflow; answers and feedback match question data; no empty submissions falsely marked correct.

## Phase 6 — Coding and SQL labs
Desktop split pane: problem statement, constraints, examples on left; editor, test cases and results on right. Mobile stacked tabs. Two Sum requires actual input/output examples, duplicate-value and no-solution tests, complexity discussion and executable PHP solution validation. Provide Run, Submit, Reset and output/error states only where implemented. SQL: schema browser, editor, results table and supported execution plan view. One database only: dedicated training tables in existing database, restricted table grants, validated statement scope, time/result limits. Do not expose unrestricted SQL or PHP execution; if isolation cannot be verified, disable unsafe modes and report blocker. No additional database or service. Distinguish MariaDB and MySQL syntax.
Gate: real permitted execution verified, unauthorized access denied, errors/timeouts handled; no additional database.

## Phase 7 — Secondary pages and polish
Apply same design system to authentication, profile, notes, tasks, books and all existing screens. Improve loading, empty, validation and error states. Ensure forms preserve input on errors and destructive actions confirm intent. Optional dark theme only after light theme is complete; no new dependency solely for theming.
Gate: every visible control works; no dead links; accessible contrast, keyboard focus and responsive layouts.

## Phase 8 — Regression and delivery
Run existing Laravel tests plus new feature tests for progress, filters, question renderers, drafts, permissions and execution boundaries. Browser-test desktop/tablet/mobile, fresh and existing users. Compare before/after screenshots. Check query counts and asset loading; avoid unnecessary libraries. Keep one Laravel root and one MariaDB database. Report changed files, tests, screenshots, limitations and final commit. Archive temporary reports outside repo after completion.
