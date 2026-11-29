<?php

use App\Http\Controllers\Admin\SystemMonitorController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DrawingController;
use App\Http\Controllers\EmailTestController;
use App\Http\Controllers\FocusController;
use App\Http\Controllers\HabitController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PriorityController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\SystemStatusController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\TodoController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/developer', function () {
    return Inertia::render('Developer');
})->name('developer');

Route::get('/docs', function () {
    return Inertia::render('Docs');
})->name('docs');

// Rute debug Pusher DIHAPUS 29 Okt 2026: /test/pusher-ui dan /debug/broadcast
// tidak memakai middleware auth dan terbukti HTTP 200 tanpa login.
// /debug/broadcast mengembalikan info sesi, middleware, dan punya akses ke
// broadcasting.connections.pusher.secret. Rincian:
// docs/SECURITY-DEBUG-ROUTES-2026-10-29.md di repo bw-server-grooming.

Route::get('/legal/terms', function () {
    return Inertia::render('Legal/Terms');
})->name('legal.terms');

Route::get('/legal/privacy', function () {
    return Inertia::render('Legal/Privacy');
})->name('legal.privacy');

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth'])
    ->name('dashboard');

Route::get('/summary', \App\Http\Controllers\SummaryController::class)
    ->middleware(['auth'])
    ->name('summary.index');

Route::middleware(['auth'])->group(function () {
    Route::get('/priority', [PriorityController::class, 'index'])->name('priority.index');
    Route::post('/priority/plan/items', [PriorityController::class, 'commitItem'])->name('priority.plan.commit');
    Route::delete('/priority/plan/items/{todo}', [PriorityController::class, 'uncommitItem'])->name('priority.plan.uncommit');
    Route::get('/priority/explain/{todo}', [PriorityController::class, 'explain'])->name('priority.explain');
});

Route::middleware('auth')->group(function () {
    Route::middleware('coding-agent-owner:provision')->prefix('agent')->name('agent.')->group(function () {
        Route::get('setup', [\App\Http\Controllers\CodingAgentSetupController::class, 'index'])->name('setup');
        Route::post('setup/worker-token', [\App\Http\Controllers\CodingAgentSetupController::class, 'issueWorkerToken'])->name('setup.worker-token');
    });
    Route::middleware('coding-agent-owner')->prefix('agent')->name('agent.')->group(function () {
        Route::get('jobs', [\App\Http\Controllers\CodingAgentJobController::class, 'index'])->name('jobs.index');
        Route::get('jobs/{job}', [\App\Http\Controllers\CodingAgentJobController::class, 'show'])->name('jobs.show');
        Route::get('jobs/{job}/monitor', [\App\Http\Controllers\CodingAgentJobController::class, 'monitor'])->name('jobs.monitor');
        Route::post('jobs', [\App\Http\Controllers\CodingAgentJobController::class, 'store'])->name('jobs.store');
        Route::post('jobs/{job}/instructions', [\App\Http\Controllers\CodingAgentJobController::class, 'instruction'])->name('jobs.instructions');
        Route::post('jobs/{job}/pause', [\App\Http\Controllers\CodingAgentJobController::class, 'pause'])->name('jobs.pause');
        Route::post('jobs/{job}/resume', [\App\Http\Controllers\CodingAgentJobController::class, 'resume'])->name('jobs.resume');
        Route::post('jobs/{job}/cancel', [\App\Http\Controllers\CodingAgentJobController::class, 'cancel'])->name('jobs.cancel');
        Route::post('jobs/{job}/approve-release', [\App\Http\Controllers\CodingAgentApprovalController::class, 'store'])->name('jobs.approve-release');
        Route::post('generate-prompt', [\App\Http\Controllers\CodingAgentPromptController::class, 'generate'])->name('generate-prompt');
        Route::get('intelligence', [\App\Http\Controllers\EngineeringIntelligenceController::class, 'index'])->name('intelligence.index');
        Route::post('intelligence/generate', [\App\Http\Controllers\EngineeringIntelligenceController::class, 'generate'])->name('intelligence.generate');
    });
    Route::get('reports/{report}', \App\Http\Controllers\ReportDetailsController::class)->whereNumber('report')->name('reports.show');
    // Canonical task URLs; legacy /todos routes remain active for compatibility.
    Route::get('tasks', fn () => redirect()->to('/todos', 301))->name('tasks.index');
    Route::get('tasks/{task}', fn ($task) => redirect()->to('/todos/'.$task, 301))->name('tasks.show');
    // Special routes that need to come before resource routes
    Route::get('todos/archived', [TodoController::class, 'archived'])->name('todos.archived');
    Route::get('todos/completed', [TodoController::class, 'completed'])->name('todos.completed');
    Route::get('todos/deleted', [TodoController::class, 'deleted'])->name('todos.deleted');
    Route::post('todos/archive-completed', [TodoController::class, 'archiveCompleted'])->name('todos.archive-completed');
    Route::post('todos/{todo}/restore', [TodoController::class, 'restore'])->name('todos.restore');
    Route::post('todos/{todo}/restore-deleted', [TodoController::class, 'restoreDeleted'])->name('todos.restore-deleted');

    // Environment/version details are operator information, not user information.
    Route::get('/system-status', SystemStatusController::class)
        ->middleware('super-admin')
        ->name('system.status');

    Route::get('/engineering', [\App\Http\Controllers\EngineeringControlCenterController::class, 'index'])
        ->middleware('super-admin')
        ->name('engineering.index');

    Route::get('todos/notes', [TodoController::class, 'notes'])->name('todos.notes');
    Route::get('notes', [TodoController::class, 'notes'])->name('notes.index');
    Route::get('notes/canonical', [\App\Http\Controllers\NoteController::class, 'index'])->name('notes.canonical');
    Route::get('journal', [App\Http\Controllers\JournalController::class, 'index'])->name('journal.index');
    Route::get('journal/{entry}', [App\Http\Controllers\JournalController::class, 'show'])
        ->where('entry', '\d+')->name('journal.show');
    Route::get('todos/board', [TodoController::class, 'board'])->name('todos.board');
    Route::get('calendar', [\App\Http\Controllers\CalendarController::class, 'index'])->name('calendar.index');
    Route::put('calendar/allocations', [\App\Http\Controllers\CalendarController::class, 'updateAllocations'])->name('calendar.allocations.update');
    Route::patch('calendar/todos/{todo}/schedule', [\App\Http\Controllers\CalendarController::class, 'scheduleTodo'])->name('calendar.todos.schedule');
    Route::resource('todos', TodoController::class);
    Route::post('todos/{todo}/toggle', [TodoController::class, 'toggle'])->name('todos.toggle');
    Route::post('todos/{todo}/update-priority', [TodoController::class, 'updatePriority'])->name('todos.update-priority');
    Route::post('todos/{todo}/update-eisenhower', [TodoController::class, 'updateEisenhower'])->name('todos.update-eisenhower');
    Route::post('todos/reorder', [TodoController::class, 'reorder'])->name('todos.reorder');
    Route::post('todos/{todo}/link', [TodoController::class, 'link'])->name('todos.link');
    Route::post('todos/{todo}/unlink', [TodoController::class, 'unlink'])->name('todos.unlink');
    Route::post('todos/{todo}/archive', [TodoController::class, 'archive'])->name('todos.archive');
    Route::post('todos/{todo}/ai-triage', [App\Http\Controllers\TodoAiTriageController::class, 'suggest'])->name('todos.ai-triage.suggest');
    Route::post('todos/{todo}/ai-triage/apply', [App\Http\Controllers\TodoAiTriageController::class, 'apply'])->name('todos.ai-triage.apply');
    Route::get('/graph', [App\Http\Controllers\GraphController::class, 'index'])->name('graph.index');
    Route::patch('todos/{todo}/checklist/{checklistItem}/toggle', [TodoController::class, 'toggleChecklistItem'])->name('todos.checklist.toggle');

    Route::get('draw', [DrawingController::class, 'index'])->name('draw.index');
    Route::get('draw/create', [DrawingController::class, 'create'])->name('draw.create');
    Route::post('draw', [DrawingController::class, 'store'])->name('draw.store');
    Route::get('draw/{drawing}', [DrawingController::class, 'show'])->where('drawing', '\d+')->name('draw.show');
    Route::get('drawings/{drawing}', [DrawingController::class, 'show'])->where('drawing', '\d+')->name('drawings.show');
    Route::patch('draw/{drawing}', [DrawingController::class, 'update'])->where('drawing', '\d+')->name('draw.update');
    Route::delete('draw/{drawing}', [DrawingController::class, 'destroy'])->where('drawing', '\d+')->name('draw.destroy');

    // File attachment routes
    Route::post('todos/{todo}/attachments', [TodoController::class, 'uploadAttachment'])->name('todos.attachments.upload');
    Route::delete('attachments/{attachment}', [TodoController::class, 'deleteAttachment'])->name('attachments.delete');
    Route::get('attachments/{attachment}/download', [TodoController::class, 'downloadAttachment'])->name('attachments.download');

    // Tag management routes (web interface)
    Route::get('/manage/tags', [TagController::class, 'index'])->name('tags.index');
    Route::post('/manage/tags', [TagController::class, 'store'])->name('tags.store');
    Route::put('/manage/tags/{tag}', [TagController::class, 'update'])->name('tags.update');
    Route::delete('/manage/tags/{tag}', [TagController::class, 'destroy'])->name('tags.destroy');
    Route::post('/manage/tags/{id}/restore', [TagController::class, 'restore'])->name('tags.restore');
    Route::get('/manage/tags/search', [TagController::class, 'search'])->name('tags.search');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/profile/workspace-preference', [ProfileController::class, 'updateWorkspacePreference'])->name('profile.workspace-preference');

    Route::middleware('super-admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('system-monitor', SystemMonitorController::class)->name('system-monitor');
    });

    Route::middleware('super-admin')->group(function () {
        Route::get('/test/email', [EmailTestController::class, 'index'])->name('test.email');
        Route::post('/test/email', [EmailTestController::class, 'send'])->name('test.email.send');
    });

    // API Token Management
    Route::post('/tokens', [ProfileController::class, 'createToken'])->name('tokens.create');
    Route::delete('/tokens/{token}', [ProfileController::class, 'deleteToken'])->name('tokens.delete');

    // Diagnostic upload page removed: it was reachable by any signed-in user,
    // stored arbitrary files (client-controlled extension) on the public disk,
    // and nothing in the UI linked to it.

    // Push notification routes
    Route::post('/push-subscriptions', [\App\Http\Controllers\PushSubscriptionController::class, 'store'])->name('push-subscriptions.store');
    Route::delete('/push-subscriptions', [\App\Http\Controllers\PushSubscriptionController::class, 'destroy'])->name('push-subscriptions.destroy');
    Route::post('/push/test', [\App\Http\Controllers\PushSubscriptionController::class, 'test'])->name('push.test');

    // Rute uji Pusher DIHAPUS 29 Okt 2026: halaman uji manual yang tidak dipakai
    // fitur nyata, dan PusherTestController memuat jalur broadcast debug.

    // Focus management routes
    Route::get('/focus/current', [FocusController::class, 'current'])->name('focus.current');
Route::get('/focus/{focus}', [FocusController::class, 'boardPage'])->name('focus.board')->whereNumber('focus');
    Route::get('/focus', [FocusController::class, 'index'])->name('focus.index');
    Route::post('/focus', [FocusController::class, 'store'])->name('focus.store');
    Route::put('/focus/{focus}', [FocusController::class, 'update'])->name('focus.update')->whereNumber('focus');
    Route::post('/focus/{focus}/complete', [FocusController::class, 'complete'])->name('focus.complete')->whereNumber('focus');
    Route::delete('/focus/{focus}', [FocusController::class, 'destroy'])->name('focus.destroy')->whereNumber('focus');

    // Organization management routes
    Route::resource('organizations', OrganizationController::class);
    Route::get('organizations/{organization}/settings', [OrganizationController::class, 'settings'])->name('organizations.settings');
    Route::post('organizations/{organization}/invite', [OrganizationController::class, 'invite'])->name('organizations.invite');
    Route::delete('organizations/{organization}/members/{member}', [OrganizationController::class, 'removeMember'])->name('organizations.remove-member');
    Route::patch('organizations/{organization}/members/{member}/role', [OrganizationController::class, 'updateMemberRole'])->name('organizations.update-member-role');
    Route::post('organizations/{organization}/leave', [OrganizationController::class, 'leave'])->name('organizations.leave');

    // Habit tracking routes
    Route::resource('habits', HabitController::class);
    Route::post('habits/{habit}/toggle', [HabitController::class, 'toggle'])->name('habits.toggle');
    Route::get('habits/{habit}/stats', [HabitController::class, 'stats'])->name('habits.stats');

    // Report browsing (daily/weekly/monthly work recaps). The detail page
    // lives under /reports/view so the legacy redacted private link at
    // /reports/{report} (used by notification payloads) keeps its URI.
    Route::get('/reports', [ReportsController::class, 'index'])->name('reports.index');
    Route::get('/reports/technical', [ReportsController::class, 'technical'])->name('reports.technical');
    Route::post('/reports/generate', [ReportsController::class, 'generateNow'])->name('reports.generate');
    Route::get('/reports/view/{report}', [ReportsController::class, 'show'])->whereNumber('report')->name('reports.view');
});

require __DIR__.'/auth.php';
