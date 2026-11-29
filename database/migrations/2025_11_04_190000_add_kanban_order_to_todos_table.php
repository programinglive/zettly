<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('todos', function (Blueprint $table) {
            $table->unsignedInteger('kanban_order')->nullable()->after('importance');
        });

        $counters = [];

        // Backfill existing todos with a deterministic order per user + board column.
        // Uses raw DB so this historical migration works before/after the tasks rename.
        DB::table('todos')
            ->orderBy('user_id')
            ->orderBy('is_completed')
            ->orderBy('priority')
            ->orderBy('importance')
            ->orderBy('created_at')
            ->orderBy('id')
            ->chunk(500, function ($todos) use (&$counters) {
                foreach ($todos as $todo) {
                    if ($todo->type !== 'todo' || $todo->archived) {
                        continue;
                    }

                    $columnKey = $todo->is_completed
                        ? 'completed'
                        : sprintf('pending:%s:%s', $todo->importance ?? 'not_important', $todo->priority ?? 'not_urgent');
                    $userId = $todo->user_id;

                    if (! isset($counters[$userId])) {
                        $counters[$userId] = [];
                    }

                    if (! isset($counters[$userId][$columnKey])) {
                        $counters[$userId][$columnKey] = 0;
                    }

                    $counters[$userId][$columnKey]++;

                    DB::table('todos')
                        ->where('id', $todo->id)
                        ->update(['kanban_order' => $counters[$userId][$columnKey]]);
                }
            });
    }

    public function down(): void
    {
        Schema::table('todos', function (Blueprint $table) {
            $table->dropColumn('kanban_order');
        });
    }
};
