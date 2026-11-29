<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Note;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * @zettly-code ZC-ZETTY-PHASE2-API-NOTE-001
 * @purpose Canonical REST access to the physically separated notes table.
 * @invariant Every note is scoped to the authenticated owner.
 */
class NoteController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Note::where('user_id', Auth::id());

        if ($request->boolean('archived', false)) {
            $query->where('archived', true);
        }

        return response()->json(['data' => $query->latest()->paginate(50)]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'organization_id' => ['nullable', 'integer', 'exists:organizations,id'],
        ]);

        $note = Note::create($data + ['user_id' => Auth::id()]);

        return response()->json(['data' => $note], 201);
    }

    public function show(Note $note): JsonResponse
    {
        abort_unless($note->user_id === Auth::id(), 403);

        return response()->json(['data' => $note]);
    }

    public function update(Request $request, Note $note): JsonResponse
    {
        abort_unless($note->user_id === Auth::id(), 403);

        $data = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'archived' => ['sometimes', 'boolean'],
        ]);

        $note->update($data);

        return response()->json(['data' => $note]);
    }

    public function destroy(Note $note): JsonResponse
    {
        abort_unless($note->user_id === Auth::id(), 403);
        $note->delete();

        return response()->json(['deleted' => true]);
    }
}
