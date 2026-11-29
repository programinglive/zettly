<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Phase 1b of the approved tasks/notes schema separation.
 *
 * Renames the child tables of `tasks` to canonical task_* names and leaves
 * read-only compatibility views under the legacy todo_* names so existing
 * assertions and MCP reads keep working.
 */
return new class extends Migration
{
    private const RENAMES = [
        'todo_tag' => 'task_tag',
        'todo_checklist_items' => 'task_checklist_items',
        'todo_attachments' => 'task_attachments',
        'todo_status_events' => 'task_status_events',
        'todo_relationships' => 'task_links',
        'todo_dependencies' => 'task_dependencies',
    ];

    public function up(): void
    {
        $ownsTransaction = ! DB::connection()->getPdo()->inTransaction();
        if ($ownsTransaction) {
            DB::beginTransaction();
        }

        try {
            foreach (self::RENAMES as $old => $new) {
                if (Schema::hasTable($new) && ! Schema::hasTable($old)) {
                    DB::statement("DROP VIEW IF EXISTS {$old}");
                }
                if (Schema::hasTable($old)) {
                    Schema::rename($old, $new);
                }
                DB::statement("CREATE VIEW {$old} AS SELECT * FROM {$new}");
            }

            if ($ownsTransaction) {
                DB::commit();
            }
        } catch (Throwable $exception) {
            if ($ownsTransaction) {
                DB::rollBack();
            }
            throw $exception;
        }
    }

    public function down(): void
    {
        foreach (self::RENAMES as $old => $new) {
            DB::statement("DROP VIEW IF EXISTS {$old}");
            if (Schema::hasTable($new)) {
                Schema::rename($new, $old);
            }
        }
    }
};
