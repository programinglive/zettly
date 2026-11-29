# Tasks/Notes Schema Separation — Phase 1b (2026-11-29)

## Scope

Continuation of the approved `2026-11-22-tasks-notes-schema-separation-design.md` spec, limited to the Zettly repository:

- Renamed child tables: `todo_tag` → `task_tag`, `todo_checklist_items` → `task_checklist_items`, `todo_attachments` → `task_attachments`, `todo_status_events` → `task_status_events`, `todo_relationships` → `task_links`, `todo_dependencies` → `task_dependencies`.
- Read-only compatibility views remain under every legacy `todo_*` name so existing assertions and MCP reads keep working.
- Eloquent pivots (`Todo`, `Tag`) and child models (`TodoChecklistItem`, `TodoAttachment`, `TodoDependency`, `TodoStatusEvent`) now point at canonical `task_*` tables.
- Raw queries and validation rules in commands/controllers/priority graph updated to canonical names.

## Verification

- New regression suite `tests/Feature/TaskChildTablesTest.php`: 2 tests / 14 assertions, including a real tag pivot write landing in `task_tag` and being readable through the legacy `todo_tag` view.
- Full PHP suite: **822 passed, 1 skipped** (4283 assertions). `DashboardPayloadTest` failed once again in a full run and passed on an immediate clean rerun and in isolation — a pre-existing intermittent test, unrelated to schema changes.
- `npm test`: 195 JS + 35 CLI passed. `npm run build`: atomic swap succeeded.

## Safety

- A fresh full production backup is taken before the migration; deploy runs only through the webhook approval gate.
- Rollback drops the compatibility views, renames the tables back and removes nothing else.

## Still deferred (Phase 2)

- Drop the overloaded `type` column from `tasks`, delete copied note rows from `tasks`, and add a `NoteController` that mirrors newly created notes into `notes`.
- Move dev-workflow MCP and Zettly CLI to `/api/v1/tasks` and `/api/v1/notes`, then retire the `/api/v1/todos` alias.
- Inertia pages under `Pages/Tasks/*` and `Pages/Notes/*`.
