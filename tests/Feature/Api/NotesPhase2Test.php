<?php

namespace Tests\Feature\Api;

use App\Models\Note;
use App\Models\Todo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class NotesPhase2Test extends TestCase
{
    use RefreshDatabase;

    public function test_legacy_note_writes_are_mirrored_into_notes_table(): void
    {
        $user = User::factory()->create();
        $todo = Todo::factory()->asNote()->create([
            'user_id' => $user->id,
            'title' => 'Knowledge note',
            'description' => 'Phase 2 mirror check',
        ]);

        $this->assertDatabaseHas('notes', [
            'id' => $todo->id,
            'user_id' => $user->id,
            'title' => 'Knowledge note',
        ]);
    }

    public function test_note_api_creates_a_canonical_note(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user, ['zettly:cli']);

        $response = $this->postJson(route('api.v1.notes.store'), [
            'title' => 'API note',
            'description' => 'Created through the canonical API',
        ]);

        $response->assertCreated();
        $this->assertDatabaseHas('notes', ['user_id' => $user->id, 'title' => 'API note']);
        $this->assertTrue(Note::where('user_id', $user->id)->where('title', 'API note')->exists());
    }

    public function test_notes_web_route_uses_the_canonical_page(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('notes.canonical'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page->component('Notes/Index'));
    }
}
