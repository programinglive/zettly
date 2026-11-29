# Tasks/Notes Schema Separation — Phase 1 (2026-11-29)

## What shipped

Todo #1126, Phase 1 of the approved `2026-11-22-tasks-notes-schema-separation-design.md` spec:

- `todos` renamed to `tasks`; `Todo`, `Task` and `Note` models added/updated.
- Dedicated `notes`, `note_tag`, `note_attachments` and `note_links` tables created; all existing `type = 'note'` rows and their tags/attachments/links are copied with row-count assertions inside a transaction.
- Read-only `todos` view retained so legacy tests, `Rule::exists('todos')` and dev-workflow MCP reads keep working.
- Canonical `/tasks` and `/api/v1/tasks` aliases added; `/todos` and `/api/v1/todos` stay as the compatibility bridge.
- Raw `DB::table('todos')` writes in commands/controllers changed to `tasks`, plus qualified `todos.*` column references.

## Safety

- Full production `pg_dump` taken and verified **before** any schema write: `/tmp/prod_zettly_pre_schema_split_20261129T085648Z.sql.gz`, gzip valid, sha256 `93c2460826e428c87947968afd47feec1cc59269f4f137bcada7fa2af7db9418`, uploaded to GCS pre-repair.
- Migration is transaction-wrapped with a note row-count assertion; rollback reverses the rename and drops the new note tables.
- Classification: `CONDITIONALLY_REVERSIBLE` — restore requires the verified off-host dump.

## Verification

- New regression suite `tests/Feature/TasksNotesSchemaSeparationTest.php`: 3 tests / 13 assertions.
- Full suite: **820 passed, 1 skipped** (4269 assertions). One intermittent `DashboardPayloadTest` failure was observed once and disappeared on a clean rerun; that test passes in isolation.
- `npm test`: 195 JS + 35 CLI passed. `npm run build`: atomic swap succeeded.

## Deferred to Phase 1b / Phase 2

- Child table renames (`todo_tag` → `task_tag`, etc.) and their Eloquent pivot definitions.
- Dropping the overloaded `type` column from `tasks` and deleting copied note rows from `tasks`.
- `NoteController` for the dedicated notes table and syncing newly created notes into `notes`.
- Switching dev-workflow MCP and Zettly CLI to `/api/v1/tasks` and `/api/v1/notes`, then retiring the `/api/v1/todos` alias.
- Inertia pages under `Pages/Tasks/*` and `Pages/Notes/*`.

This phase deliberately keeps those surfaces working through compatibility aliases so no active AI session is disrupted.
