# Zettly Schema Phase 2 — Notes Domain (Zettly-only, 2026-11-29)

## Scope

Zettly-side portion of Phase 2 of the approved tasks/notes schema split. The dev-workflow MCP rollover is deliberately excluded because another AI session owns `dev-workflow-mcp-server`.

- Added `App\Models\Note` backed canonical REST controller `/api/v1/notes` with owner-scoped CRUD.
- Added canonical web entry point `/notes/canonical` using `App\Http\Controllers\NoteController`; the mature legacy `/notes` page and `/todos/notes` alias remain unchanged.
- `Todo::saved` now mirrors `type = 'note'` rows into the `notes` table, including soft-delete state, so notes created through the legacy UI are present in the dedicated table.
- Kept `/api/v1/todos` and `/todos` compatibility aliases intact.

## Verification

- New regression suite `tests/Feature/Api/NotesPhase2Test.php`: 3 tests / 14 assertions (legacy mirror, canonical note API with `zettly:cli` ability, canonical web route).
- Full PHP suite: **825 passed, 1 skipped** (4297 assertions). `DashboardPayloadTest` intermittently reported 513-byte growth in repeated runs and passed on a clean rerun; pre-existing flake unrelated to notes.
- `npm test`: 195 JS + 35 CLI passed. `npm run build`: atomic swap succeeded.

## Deferred

- MCP/CLI switch to `/api/v1/tasks` and `/api/v1/notes`, then retirement of `/api/v1/todos`.
- Dropping the `type` column from `tasks` and deleting copied note rows from `tasks`.
- Replacing the legacy `Pages/Notes/Index.jsx` data source with the canonical notes API.
