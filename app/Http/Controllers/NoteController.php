<?php

namespace App\Http\Controllers;

use App\Services\ProjectClassifierService;
use App\Models\Note;
use Illuminate\Http\Request;
use Inertia\Response;

/**
 * @zettly-code ZC-ZETTY-PHASE2-WEB-NOTE-001
 * @purpose Canonical web entry point for notes, delegating the existing Notes UI contract.
 * @invariant The legacy Notes/Index page keeps receiving its established props; new notes are mirrored into the notes table.
 */
class NoteController extends Controller
{
    public function index(Request $request, ProjectClassifierService $classifier): Response
    {
        // The mature Notes/Index page still reads the compatibility task view.
        // This controller is the canonical entry point while Phase 2 migrates data sources.
        return app(TodoController::class)->notes($request, $classifier);
    }
}
