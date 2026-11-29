<?php

use App\Models\Tag;
use App\Models\Todo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class TaskChildTablesTest extends TestCase
{
    use RefreshDatabase;

    public function test_child_tables_are_renamed_and_legacy_views_are_readable(): void
    {
        foreach (['task_tag', 'task_checklist_items', 'task_attachments', 'task_status_events', 'task_links', 'task_dependencies'] as $table) {
            $this->assertTrue(Schema::hasTable($table), "Missing canonical table: {$table}");
        }

        foreach (['todo_tag', 'todo_checklist_items', 'todo_attachments', 'todo_status_events', 'todo_relationships', 'todo_dependencies'] as $view) {
            $this->assertSame(0, DB::table($view)->count(), "Legacy view should be readable: {$view}");
        }
    }

    public function test_tag_pivot_writes_land_in_task_tag_and_reads_via_legacy_view(): void
    {
        $user = \App\Models\User::factory()->create();
        $todo = Todo::factory()->asTask()->create(['user_id' => $user->id]);
        $tag = Tag::factory()->create(['user_id' => $user->id, 'name' => 'proyek:zettly']);

        $todo->tags()->attach($tag);

        $this->assertSame(1, DB::table('task_tag')->where('todo_id', $todo->id)->where('tag_id', $tag->id)->count());
        $this->assertSame(1, DB::table('todo_tag')->where('todo_id', $todo->id)->where('tag_id', $tag->id)->count());
    }
}
