# Target architecture
Use conventional Laravel MVC, web routes and server-rendered Blade. Small same-origin JSON endpoints only when needed. Controllers orchestrate; FormRequests validate; models define relationships; services only for complex selection/import/analytics. No repository/interface layer by default.

```text
backend-lab/
  app/Http/Controllers/{Dashboard,Learning,Question,Note,Task,Book}Controller.php
  app/Http/Requests/                 # validation
  app/Models/                        # Eloquent relationships
  app/Services/                      # only justified business logic
  app/Console/Commands/              # explicit content import/maintenance
  bootstrap/                         # Laravel bootstrapping
  config/                            # framework settings
  database/migrations/               # schema source of truth
  database/seeders/                  # deterministic seeds
  database/content/                  # curated source datasets, private
  public/index.php                   # sole web entry
  public/assets/css/                 # Bootstrap overrides, tokens
  public/assets/js/                  # small feature modules
  public/assets/vendor/              # local browser-ready dependencies
  resources/views/layouts/           # app shell
  resources/views/components/        # shared UI and code editor
  resources/views/dashboard/
  resources/views/learning/          # tracks, lessons, group review
  resources/views/notes/
  resources/views/tasks/
  resources/views/books/
  routes/web.php
  storage/                           # private files/logs
  tests/Feature/
  tests/Unit/
  .env.example
  .gitignore
  artisan
  composer.json
  composer.lock
  README.md
```
Keep all other required Laravel files; tree is illustrative, not a deletion whitelist. vendor installed via Composer, not manually edited. No public backups or secrets. Apache virtual host public root plus deny private paths through default localhost alias. Suggested URL backend-lab.local; verify hosts and ports.

## Data model
Domains 1:N tracks; tracks 1:N groups; groups 1:N lessons. Lessons have stable slug/source key, level, ordering, flexible content and references. Progress unique user/lesson (or explicit single-user owner), completed_at and last_opened_at. Questions belong to lesson, variants to question, options to variant with stable correct IDs; attempts store variant, option, correctness and date only for MCQ; optional written drafts separate. Group reviews select existing questions without duplicating them. Notes optional lesson/track/book links, tags pivot; tasks status/position/priority/due date and optional links; books and track/skill pivots; reading progress unique owner/book. Define FK policies and indexes for ownership, status, order, lookup and attempt history. Use transactions, unique constraints and idempotent imports. Derived metrics computed from records. No redundant enterprise audit/event infrastructure. Preserve auth if necessary; restrict local access and ownership.
