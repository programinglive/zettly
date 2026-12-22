<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * @zettly-code ZC-ZETTLY-NOTES-SEQ-002
 * @purpose Advance pgsql notes/note_attachments sequences to MAX(id) after explicit-id mirrors left them behind.
 * @bug-fix TODOAPP-7A/7B duplicate key on notes insert.
 * @root-cause Explicit-id inserts left notes/note_attachments sequences behind MAX(id).
 * @fix Setval to MAX(id) when non-null, pgsql only.
 */
return new class extends Migration
{
    /**
     * @zettly-code ZC-ZETTLY-NOTES-SEQ-002-UP
     * @purpose Set each sequence to the table maximum id (pgsql only; no-op elsewhere or on empty tables).
     * @bug-fix TODOAPP-7A/7B sequence lag after explicit-id inserts.
     * @root-cause Sequence lag after explicit-id inserts.
     * @fix Setval pg_get_serial_sequence to MAX(id).
     */
    public function up(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        foreach (['notes', 'note_attachments'] as $table) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            $maxId = DB::table($table)->max('id');
            if ($maxId === null) {
                continue;
            }

            DB::statement(
                "SELECT setval(pg_get_serial_sequence('{$table}', 'id'), ?)",
                [(int) $maxId]
            );
        }
    }

    /**
     * @zettly-code ZC-ZETTLY-NOTES-SEQ-002-DOWN
     * @purpose No-op: sequence advancement is harmless and irreversible by design.
     * @bug-fix TODOAPP-7A/7B corrective migration has no rollback.
     * @root-cause Sequence advancement is forward-only by design.
     * @fix No-op down with explanatory comment.
     */
    public function down(): void
    {
        // Intentionally empty: advancing a sequence never needs rewinding.
    }
};
