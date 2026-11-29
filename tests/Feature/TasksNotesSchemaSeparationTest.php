<?php

use App\Models\Note;
use App\Models\Task;
use App\Models\Todo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class TasksNotesSchemaSeparationTest extends TestCase
{
    use RefreshDatabase;

    public function test_tasks_table_and_compatibility_view_are_available(): void
    {
        $this->assertTrue(Schema::hasTable('tasks'));
        $this->assertTrue(Schema::hasTable('notes'));
        $this->assertTrue(Schema::hasTable('note_tag'));
        $this->assertTrue(Schema::hasTable('note_attachments'));
        $this->assertTrue(Schema::hasTable('note_links'));
        $this->assertSame('tasks', (new Todo)->getTable());
        $this->assertSame('tasks', (new Task)->getTable());
        $this->assertSame('notes', (new Note)->getTable());
    }

    public function test_legacy_todos_reads_still_work_through_the_view(): void
    {
        $todo = Todo::factory()->asTask()->create(['title' => 'Schema split task']);

        $this->assertDatabaseHas('tasks', ['id' => $todo->id, 'title' => 'Schema split task']);
        $this->assertSame(1, DB::table('todos')->where('id', $todo->id)->count());
    }

    public function test_canonical_task_routes_exist_alongside_the_compatibility_alias(): void
    {
        $this->assertTrue(Route::has('api.v1.tasks.index'));
        $this->assertTrue(Route::has('api.v1.todos.index'));
        $this->assertTrue(Route::has('tasks.index'));
    }
}
