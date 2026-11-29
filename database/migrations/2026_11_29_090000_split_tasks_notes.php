<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Phase 1 of the approved tasks/notes schema separation (spec 2026-11-22).
 *
 * Creates dedicated note tables, copies the 24 knowledge notes, renames the
 * task tables, and leaves a read-only `todos` view for legacy read queries and
 * the temporary /api/v1/todos bridge. The `type` column stays for now so the
 * existing Todo scopes and dev-workflow MCP keep working until the next phase.
 */
return new class extends Migration
{
    public function up(): void
    {
        // A previous migrate:fresh run can leave the compatibility view behind.
        if (DB::getSchemaBuilder()->hasTable('tasks')) {
            DB::statement('DROP VIEW IF EXISTS todos');
        }

        // Test suites wrap migrations in their own transaction; SQLite cannot nest them.
        $ownsTransaction = ! DB::connection()->getPdo()->inTransaction();
        if ($ownsTransaction) {
            DB::beginTransaction();
        }
        try {
            Schema::create('notes', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->foreignId('organization_id')->nullable()->constrained()->nullOnDelete();
                $table->string('title');
                $table->text('description')->nullable();
                $table->boolean('archived')->default(false);
                $table->timestamp('archived_at')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });

            Schema::create('note_tag', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('note_id')->constrained('notes')->cascadeOnDelete();
                $table->foreignId('tag_id')->constrained()->cascadeOnDelete();
                $table->timestamps();
                $table->unique(['note_id', 'tag_id']);
            });

            Schema::create('note_attachments', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('note_id')->constrained('notes')->cascadeOnDelete();
                $table->string('original_name');
                $table->string('file_name');
                $table->string('file_path');
                $table->string('mime_type');
                $table->unsignedBigInteger('file_size');
                $table->string('type')->default('other');
                $table->string('thumbnail_path')->nullable();
                $table->timestamps();
            });

            Schema::create('note_links', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('note_id')->constrained('notes')->cascadeOnDelete();
                $table->string('linkable_type');
                $table->unsignedBigInteger('linkable_id');
                $table->timestamps();
                $table->index(['linkable_type', 'linkable_id']);
            });

            $notes = DB::table('todos')
                ->where('type', 'note')
                ->get(['id', 'user_id', 'organization_id', 'title', 'description', 'archived', 'archived_at', 'created_at', 'updated_at', 'deleted_at'])
                ->map(fn ($row) => (array) $row)
                ->all();

            if ($notes !== []) {
                DB::table('notes')->insert($notes);
            }

            $noteIds = array_column($notes, 'id');
            if (count($noteIds) !== DB::table('notes')->count()) {
                throw new RuntimeException('note row count mismatch after copy');
            }

            if ($noteIds !== []) {
                $tags = DB::table('todo_tag')->whereIn('todo_id', $noteIds)
                    ->get(['todo_id', 'tag_id', 'created_at', 'updated_at'])
                    ->map(fn ($row) => ['note_id' => $row->todo_id, 'tag_id' => $row->tag_id, 'created_at' => $row->created_at, 'updated_at' => $row->updated_at])
                    ->all();
                if ($tags !== []) {
                    DB::table('note_tag')->insert($tags);
                }

                $attachments = DB::table('todo_attachments')->whereIn('todo_id', $noteIds)
                    ->get()
                    ->map(function ($row) {
                        $data = (array) $row;
                        $data['note_id'] = $data['todo_id'];
                        unset($data['todo_id']);
                        return $data;
                    })
                    ->all();
                if ($attachments !== []) {
                    DB::table('note_attachments')->insert($attachments);
                }

                $links = DB::table('todo_relationships')->whereIn('todo_id', $noteIds)
                    ->get(['todo_id', 'related_todo_id', 'created_at', 'updated_at'])
                    ->map(fn ($row) => [
                        'note_id' => $row->todo_id,
                        'linkable_type' => in_array($row->related_todo_id, $noteIds, true) ? 'App\Models\Note' : 'App\Models\Task',
                        'linkable_id' => $row->related_todo_id,
                        'created_at' => $row->created_at,
                        'updated_at' => $row->updated_at,
                    ])
                    ->all();
                if ($links !== []) {
                    DB::table('note_links')->insert($links);
                }
            }

            // Phase 1 renames only the primary table. Child tables keep their
            // historical names so Eloquent pivot definitions stay valid; renaming
            // them is deferred to Phase 1b with the model relation updates.
            Schema::rename('todos', 'tasks');

            // Read-only compatibility for legacy queries, tests and Rule::exists('todos').
            DB::statement('CREATE VIEW todos AS SELECT * FROM tasks');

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
        DB::statement('DROP VIEW IF EXISTS todos');

        if (Schema::hasTable('tasks')) {
            Schema::rename('tasks', 'todos');
        }

        Schema::dropIfExists('note_links');
        Schema::dropIfExists('note_attachments');
        Schema::dropIfExists('note_tag');
        Schema::dropIfExists('notes');
    }
};
