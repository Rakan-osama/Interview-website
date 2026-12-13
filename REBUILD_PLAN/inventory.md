# Legacy snapshot before export

Filesystem counts include ignored files. Links counted without traversal. Git and plan counts change with checkpoints. No deletion authorized by this table.

Root | Decision | Files | Links | Tracked | Responsibility and reference
---|---|---:|---:|---:|---
.dockerignore | ARCHIVE | 1 | 0 | 1 | Legacy environment and container configuration per compose.yaml
.env.docker.example | ARCHIVE | 1 | 0 | 0 | Legacy environment and container configuration per compose.yaml
.env.example | ARCHIVE | 1 | 0 | 1 | Legacy environment and container configuration per compose.yaml
.git | KEEP | 4479 | 0 | 0 | History, exclusions and execution protocol (00_START_HERE)
.github | ARCHIVE | 4 | 0 | 4 | Legacy build, setup and CI procedures tied to package.json and SPA
.gitignore | KEEP | 1 | 0 | 1 | History, exclusions and execution protocol (00_START_HERE)
.npmrc | ARCHIVE | 1 | 0 | 1 | pnpm build inputs per root package scripts
.openai | ARCHIVE | 1 | 0 | 1 | hosting.json, connector bindings and vinext fetch handler
.sites-runtime | REMOVE | 3480 | 0 | 0 | Generated store, installed JS or compiler state per .gitignore. Exclude from replacement only
app | EXTRACT | 34 | 0 | 34 | Review curriculum, mappings and fixtures against database/seeders
apps | ARCHIVE | 0 | 0 | 0 | Repair snapshots, test profiles, SQLite or storage evidence. Private only
backups | ARCHIVE | 4 | 0 | 0 | Repair snapshots, test profiles, SQLite or storage evidence. Private only
cloudflare-env.d.ts | ARCHIVE | 1 | 0 | 1 | hosting.json, connector bindings and vinext fetch handler
components | ARCHIVE | 62 | 0 | 62 | Next UI primitives and mobile hook referenced by React tree
components.json | ARCHIVE | 1 | 0 | 1 | Next UI primitives and mobile hook referenced by React tree
compose.yaml | ARCHIVE | 1 | 0 | 1 | Legacy environment and container configuration per compose.yaml
db | ARCHIVE | 2 | 0 | 2 | D1 example and unused schema per db/index.ts
docker | ARCHIVE | 2 | 0 | 2 | Legacy environment and container configuration per compose.yaml
Dockerfile | ARCHIVE | 1 | 0 | 1 | Legacy environment and container configuration per compose.yaml
docs | EXTRACT | 14 | 0 | 14 | Review curriculum, mappings and fixtures against database/seeders
drizzle | ARCHIVE | 1 | 0 | 1 | D1 example and unused schema per db/index.ts
drizzle.config.ts | ARCHIVE | 1 | 0 | 1 | D1 example and unused schema per db/index.ts
enhancement | EXTRACT | 9 | 0 | 9 | Review curriculum, mappings and fixtures against database/seeders
eslint.config.mjs | ARCHIVE | 1 | 0 | 1 | pnpm build inputs per root package scripts
examples | ARCHIVE | 2 | 0 | 2 | D1 example and unused schema per db/index.ts
hooks | ARCHIVE | 1 | 0 | 1 | Next UI primitives and mobile hook referenced by React tree
lib | ARCHIVE | 6 | 0 | 6 | hosting.json, connector bindings and vinext fetch handler
next-env.d.ts | REMOVE | 1 | 0 | 0 | Generated store, installed JS or compiler state per .gitignore. Exclude from replacement only
next.config.ts | ARCHIVE | 1 | 0 | 1 | pnpm build inputs per root package scripts
node_modules | REMOVE | 62051 | 2877 | 0 | Generated store, installed JS or compiler state per .gitignore. Exclude from replacement only
package.json | ARCHIVE | 1 | 0 | 1 | pnpm build inputs per root package scripts
packages | REWRITE | 11 | 2 | 2 | api-client contracts to web routes
platform | EXTRACT | 25737 | 32 | 980 | api/database and web/src content, storage and behavior per START-HERE. Rewrite MVC and UI separately
pnpm-lock.yaml | ARCHIVE | 1 | 0 | 1 | pnpm build inputs per root package scripts
pnpm-workspace.yaml | ARCHIVE | 1 | 0 | 1 | pnpm build inputs per root package scripts
postcss.config.mjs | ARCHIVE | 1 | 0 | 1 | pnpm build inputs per root package scripts
public | EXTRACT | 1 | 0 | 1 | favicon.svg and licensed shadcn CSS for asset and attribution review
README.md | ARCHIVE | 1 | 0 | 1 | Legacy build, setup and CI procedures tied to package.json and SPA
REBUILD_PLAN | KEEP | 25 | 0 | 0 | History, exclusions and execution protocol (00_START_HERE)
scripts | ARCHIVE | 25 | 0 | 25 | Legacy build, setup and CI procedures tied to package.json and SPA
START-HERE.md | ARCHIVE | 1 | 0 | 1 | Legacy build, setup and CI procedures tied to package.json and SPA
tests | EXTRACT | 11 | 0 | 11 | Review curriculum, mappings and fixtures against database/seeders
tsconfig.json | ARCHIVE | 1 | 0 | 1 | pnpm build inputs per root package scripts
tsconfig.tsbuildinfo | REMOVE | 1 | 0 | 0 | Generated store, installed JS or compiler state per .gitignore. Exclude from replacement only
vendor | EXTRACT | 2 | 0 | 2 | favicon.svg and licensed shadcn CSS for asset and attribution review
vite.config.ts | ARCHIVE | 1 | 0 | 1 | pnpm build inputs per root package scripts
work | ARCHIVE | 15866 | 0 | 0 | Repair snapshots, test profiles, SQLite or storage evidence. Private only
worker | ARCHIVE | 1 | 0 | 1 | hosting.json, connector bindings and vinext fetch handler
xampp-api | EXTRACT | 2 | 0 | 2 | schema.sql and progress.php profile contract for historical JSON
