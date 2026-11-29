<?php

use App\Http\Controllers\Api\CliApiController;
use App\Http\Controllers\Api\CliAuthController;
use App\Http\Controllers\Api\PriorityController;
use App\Http\Controllers\Api\TodoController;
use App\Http\Controllers\Api\TodoPriorityController;
use App\Http\Controllers\DrawingController;
use App\Http\Controllers\FocusController;
use App\Http\Controllers\PushSubscriptionController;
use App\Http\Controllers\TagController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// API Routes (Protected by Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    // Literal segments must be declared before the resource wildcard, otherwise
    // /api/todos/priorities matches todos/{todo} and 404s on route-model binding.
    Route::get('todos/priorities', [TodoController::class, 'priorities'])->name('api.todos.priorities');

    // Priority API routes
    Route::get('priority/queue', [PriorityController::class, 'queue'])->name('api.priority.queue');
    Route::get('priority/explain/{todo}', [PriorityController::class, 'explain'])->name('api.priority.explain');
    Route::post('priority/plan', [PriorityController::class, 'ensurePlan'])->name('api.priority.plan');
    Route::post('priority/plan/items', [PriorityController::class, 'commitItem'])->name('api.priority.plan.items');
    Route::delete('priority/plan/items/{todo}', [PriorityController::class, 'uncommitItem'])->name('api.priority.plan.items.delete');
    Route::get('priority/main-work', [PriorityController::class, 'mainWork'])->name('api.priority.main-work');
    Route::post('priority/main-work', [PriorityController::class, 'setMainWork'])->name('api.priority.main-work.set');
    Route::delete('priority/main-work', [PriorityController::class, 'clearMainWork'])->name('api.priority.main-work.clear');
    Route::get('priority/settings', [PriorityController::class, 'settings'])->name('api.priority.settings');
    Route::patch('priority/settings', [PriorityController::class, 'updateSettings'])->name('api.priority.settings.update');
    Route::get('priority/history', [PriorityController::class, 'history'])->name('api.priority.history');

    // Todo priority endpoints (dependencies, queue state, P0)
    Route::get('todos/{todo}/dependencies', [TodoPriorityController::class, 'dependencies'])->name('api.todos.dependencies');
    Route::post('todos/{todo}/dependencies', [TodoPriorityController::class, 'addDependency'])->name('api.todos.dependencies.add');
    Route::delete('todos/{todo}/dependencies/{dependency}', [TodoPriorityController::class, 'removeDependency'])->name('api.todos.dependencies.remove');
    Route::patch('todos/{todo}/queue-state', [TodoPriorityController::class, 'updateQueueState'])->name('api.todos.queue-state');
    Route::post('todos/{todo}/p0', [TodoPriorityController::class, 'declareP0'])->name('api.todos.p0.declare');
    Route::delete('todos/{todo}/p0', [TodoPriorityController::class, 'clearP0'])->name('api.todos.p0.clear');

    // Todo API Routes
    Route::apiResource('todos', TodoController::class)->names([
        'index' => 'api.todos.index',
        'store' => 'api.todos.store',
        'show' => 'api.todos.show',
        'update' => 'api.todos.update',
        'destroy' => 'api.todos.destroy',
    ]);
    Route::patch('todos/{todo}/toggle', [TodoController::class, 'toggle'])->name('api.todos.toggle');

    // Tag API Routes
    // Same ordering rule: /api/tags/search was reaching tags/{tag} and 404ing.
    Route::get('tags/search', [TagController::class, 'search'])->name('api.tags.search');

    Route::apiResource('tags', TagController::class)->except(['create', 'edit'])->names([
        'index' => 'api.tags.index',
        'store' => 'api.tags.store',
        'show' => 'api.tags.show',
        'update' => 'api.tags.update',
        'destroy' => 'api.tags.destroy',
    ]);
    Route::post('tags/{id}/restore', [TagController::class, 'restore'])->name('api.tags.restore');

    // Push Subscription Routes
    Route::post('push-subscriptions', [PushSubscriptionController::class, 'store'])->name('api.push-subscriptions.store');
    Route::delete('push-subscriptions', [PushSubscriptionController::class, 'destroy'])->name('api.push-subscriptions.destroy');
    Route::post('push/test', [PushSubscriptionController::class, 'test'])->name('api.push-subscriptions.test');

    // Focus API Routes
    Route::get('/focus/current', [FocusController::class, 'current'])->name('api.focus.current');
    Route::get('/focus', [FocusController::class, 'index'])->name('api.focus.index');
    Route::post('/focus', [FocusController::class, 'store'])->name('api.focus.store');
    Route::put('/focus/{focus}', [FocusController::class, 'update'])->name('api.focus.update')->whereNumber('focus');
    Route::post('/focus/{focus}/complete', [FocusController::class, 'complete'])->name('api.focus.complete')->whereNumber('focus');
    Route::delete('/focus/{focus}', [FocusController::class, 'destroy'])->name('api.focus.destroy')->whereNumber('focus');
});

// Stable API surface used by the standalone CLI. Keep /api endpoints backwards compatible.
Route::prefix('v1/coding-agent')->middleware(['auth:sanctum', 'coding-agent-worker'])->group(function () {
    Route::post('claim', [\App\Http\Controllers\Api\CodingAgentWorkerController::class, 'claim']);
    Route::post('jobs/{job}/heartbeat', [\App\Http\Controllers\Api\CodingAgentWorkerController::class, 'heartbeat']);
    Route::post('jobs/{job}/instructions', [\App\Http\Controllers\Api\CodingAgentWorkerController::class, 'instructions']);
    Route::post('jobs/{job}/events', [\App\Http\Controllers\Api\CodingAgentWorkerController::class, 'event']);
    Route::post('jobs/{job}/result', [\App\Http\Controllers\Api\CodingAgentWorkerController::class, 'result']);
    Route::post('jobs/{job}/fail', [\App\Http\Controllers\Api\CodingAgentWorkerController::class, 'fail']);
});

// Public auth endpoints are throttled; user-specific CLI routes require a scoped token.
Route::prefix('v1')->middleware('throttle:6,1')->group(function () {
    Route::post('auth/login', [CliAuthController::class, 'login'])->name('api.v1.auth.login');
    Route::post('auth/register', [CliAuthController::class, 'register'])->name('api.v1.auth.register');
    Route::post('auth/forgot-password', [CliAuthController::class, 'sendPasswordResetLink'])->name('api.v1.auth.forgot-password');
    Route::post('auth/reset-password', [CliAuthController::class, 'resetPassword'])->name('api.v1.auth.reset-password');
});

Route::prefix('v1')->middleware(['auth:sanctum', 'abilities:zettly:cli'])->group(function () {
    Route::get('dashboard', [CliApiController::class, 'dashboard'])->name('api.v1.dashboard');
    Route::get('user', fn (Request $request) => $request->user()->only(['id', 'name', 'email', 'workspace_view']))->name('api.v1.user');
    Route::get('profile', [CliApiController::class, 'profile'])->name('api.v1.profile.show');
    Route::patch('profile', [CliApiController::class, 'updateProfile'])->name('api.v1.profile.update');
    Route::put('profile/password', [CliApiController::class, 'changePassword'])->name('api.v1.profile.password');
    Route::post('auth/verification-notification', [CliApiController::class, 'resendVerification'])->middleware('throttle:6,1')->name('api.v1.auth.verification-notification');
    Route::delete('profile', [CliApiController::class, 'deleteProfile'])->name('api.v1.profile.destroy');
    Route::post('auth/token', [CliApiController::class, 'issueCliToken'])->name('api.v1.auth.token');
    Route::delete('profile/tokens/{token}', [CliApiController::class, 'deleteToken'])->name('api.v1.profile.tokens.destroy');

    // Persetujuan rilis coding agent, dipakai BOTOL dari Discord.
    Route::get('agent/jobs', [\App\Http\Controllers\Api\CodingAgentApprovalApiController::class, 'index'])->name('api.v1.agent.jobs.index');
    Route::post('agent/jobs/{job}/approve', [\App\Http\Controllers\Api\CodingAgentApprovalApiController::class, 'approve'])->name('api.v1.agent.jobs.approve');
    Route::post('agent/jobs/{job}/reject', [\App\Http\Controllers\Api\CodingAgentApprovalApiController::class, 'reject'])->name('api.v1.agent.jobs.reject');

    Route::get('todos/by-tag/{tag}', [TodoController::class, 'byTag'])->name('api.v1.todos.by-tag');
    // Canonical alias for the renamed tasks table. /api/v1/todos stays as the
    // compatibility bridge until dev-workflow MCP rolls over.
    Route::apiResource('tasks', TodoController::class)
        ->parameters(['tasks' => 'todo'])
        ->only(['index', 'store', 'show', 'update', 'destroy'])
        ->names([
            'index' => 'api.v1.tasks.index', 'store' => 'api.v1.tasks.store', 'show' => 'api.v1.tasks.show',
            'update' => 'api.v1.tasks.update', 'destroy' => 'api.v1.tasks.destroy',
        ]);
    Route::apiResource('notes', \App\Http\Controllers\Api\NoteController::class)
        ->only(['index', 'store', 'show', 'update', 'destroy'])
        ->names([
            'index' => 'api.v1.notes.index', 'store' => 'api.v1.notes.store', 'show' => 'api.v1.notes.show',
            'update' => 'api.v1.notes.update', 'destroy' => 'api.v1.notes.destroy',
        ]);
    Route::apiResource('todos', TodoController::class)->names([
        'index' => 'api.v1.todos.index', 'store' => 'api.v1.todos.store', 'show' => 'api.v1.todos.show',
        'update' => 'api.v1.todos.update', 'destroy' => 'api.v1.todos.destroy',
    ]);
    Route::patch('todos/{todo}/toggle', [App\Http\Controllers\TodoController::class, 'toggle'])->name('api.v1.todos.toggle');
    Route::post('todos/{todo}/archive', [App\Http\Controllers\TodoController::class, 'archive'])->name('api.v1.todos.archive');
    Route::post('todos/{todo}/restore', [App\Http\Controllers\TodoController::class, 'restore'])->name('api.v1.todos.restore');
    Route::post('todos/{todo}/restore-deleted', [App\Http\Controllers\TodoController::class, 'restoreDeleted'])->name('api.v1.todos.restore-deleted');
    Route::post('todos/archive-completed', [App\Http\Controllers\TodoController::class, 'archiveCompleted'])->name('api.v1.todos.archive-completed');
    Route::post('todos/{todo}/update-priority', [App\Http\Controllers\TodoController::class, 'updatePriority'])->name('api.v1.todos.update-priority');
    Route::post('todos/{todo}/update-eisenhower', [App\Http\Controllers\TodoController::class, 'updateEisenhower'])->name('api.v1.todos.update-eisenhower');
    Route::post('todos/{todo}/link', [App\Http\Controllers\TodoController::class, 'link'])->name('api.v1.todos.link');
    Route::post('todos/{todo}/unlink', [App\Http\Controllers\TodoController::class, 'unlink'])->name('api.v1.todos.unlink');
    Route::post('todos/reorder', [App\Http\Controllers\TodoController::class, 'reorder'])->name('api.v1.todos.reorder');
    Route::patch('todos/{todo}/checklist/{checklistItem}/toggle', [App\Http\Controllers\TodoController::class, 'toggleChecklistItem'])->name('api.v1.todos.checklist.toggle');

    // Priority API routes (same surface for CLI, API and UI)
    Route::get('priority/queue', [PriorityController::class, 'queue'])->name('api.v1.priority.queue');
    Route::get('priority/explain/{todo}', [PriorityController::class, 'explain'])->name('api.v1.priority.explain');
    Route::post('priority/plan', [PriorityController::class, 'ensurePlan'])->name('api.v1.priority.plan');
    Route::post('priority/plan/items', [PriorityController::class, 'commitItem'])->name('api.v1.priority.plan.items');
    Route::delete('priority/plan/items/{todo}', [PriorityController::class, 'uncommitItem'])->name('api.v1.priority.plan.items.delete');
    Route::get('priority/main-work', [PriorityController::class, 'mainWork'])->name('api.v1.priority.main-work');
    Route::post('priority/main-work', [PriorityController::class, 'setMainWork'])->name('api.v1.priority.main-work.set');
    Route::delete('priority/main-work', [PriorityController::class, 'clearMainWork'])->name('api.v1.priority.main-work.clear');
    Route::get('priority/settings', [PriorityController::class, 'settings'])->name('api.v1.priority.settings');
    Route::patch('priority/settings', [PriorityController::class, 'updateSettings'])->name('api.v1.priority.settings.update');
    Route::get('priority/history', [PriorityController::class, 'history'])->name('api.v1.priority.history');

    // Todo priority endpoints
    Route::get('todos/{todo}/dependencies', [App\Http\Controllers\Api\TodoPriorityController::class, 'dependencies'])->name('api.v1.todos.dependencies');
    Route::post('todos/{todo}/dependencies', [App\Http\Controllers\Api\TodoPriorityController::class, 'addDependency'])->name('api.v1.todos.dependencies.add');
    Route::delete('todos/{todo}/dependencies/{dependency}', [App\Http\Controllers\Api\TodoPriorityController::class, 'removeDependency'])->name('api.v1.todos.dependencies.remove');
    Route::patch('todos/{todo}/queue-state', [App\Http\Controllers\Api\TodoPriorityController::class, 'updateQueueState'])->name('api.v1.todos.queue-state');
    Route::post('todos/{todo}/p0', [App\Http\Controllers\Api\TodoPriorityController::class, 'declareP0'])->name('api.v1.todos.p0.declare');
    Route::delete('todos/{todo}/p0', [App\Http\Controllers\Api\TodoPriorityController::class, 'clearP0'])->name('api.v1.todos.p0.clear');
    Route::get('calendar', [App\Http\Controllers\CalendarController::class, 'index'])->name('api.v1.calendar.index');
    Route::put('calendar/allocations', [App\Http\Controllers\CalendarController::class, 'updateAllocations'])->name('api.v1.calendar.allocations.update');
    Route::patch('calendar/todos/{todo}/schedule', [App\Http\Controllers\CalendarController::class, 'scheduleTodo'])->name('api.v1.calendar.todos.schedule');

    Route::get('tags/search', [TagController::class, 'search'])->name('api.v1.tags.search');
    Route::apiResource('tags', TagController::class)->except(['create', 'edit'])->names([
        'index' => 'api.v1.tags.index', 'store' => 'api.v1.tags.store', 'show' => 'api.v1.tags.show',
        'update' => 'api.v1.tags.update', 'destroy' => 'api.v1.tags.destroy',
    ]);
    Route::post('tags/{id}/restore', [TagController::class, 'restore'])->name('api.v1.tags.restore');
    Route::get('focus/current', [FocusController::class, 'current'])->name('api.v1.focus.current');
    Route::get('focus/{focus}', [CliApiController::class, 'showFocus'])->name('api.v1.focus.show')->whereNumber('focus');
    Route::get('focus', [FocusController::class, 'index'])->name('api.v1.focus.index');
    Route::post('focus', [FocusController::class, 'store'])->name('api.v1.focus.store');
    Route::match(['put', 'patch'], 'focus/{focus}', [FocusController::class, 'update'])->name('api.v1.focus.update')->whereNumber('focus');
    Route::delete('focus/{focus}', [FocusController::class, 'destroy'])->name('api.v1.focus.destroy')->whereNumber('focus');
    Route::post('focus/{focus}/complete', [FocusController::class, 'complete'])->name('api.v1.focus.complete')->whereNumber('focus');
    Route::patch('focus/{focus}/status', [FocusController::class, 'updateStatus'])->name('api.v1.focus.status')->whereNumber('focus');
    Route::get('focus/{focus}/board', [FocusController::class, 'board'])->name('api.v1.focus.board')->whereNumber('focus');
    Route::get('habits', [CliApiController::class, 'habits'])->name('api.v1.habits.index');
    Route::get('habits/{habit}', [CliApiController::class, 'showHabit'])->name('api.v1.habits.show');
    Route::post('habits', [CliApiController::class, 'createHabit'])->name('api.v1.habits.store');
    Route::patch('habits/{habit}', [CliApiController::class, 'updateHabit'])->name('api.v1.habits.update');
    Route::delete('habits/{habit}', [CliApiController::class, 'deleteHabit'])->name('api.v1.habits.destroy');
    Route::post('habits/{habit}/toggle', [App\Http\Controllers\HabitController::class, 'toggle'])->name('api.v1.habits.toggle');
    Route::get('habits/{habit}/stats', [CliApiController::class, 'habitStats'])->name('api.v1.habits.stats');
    Route::get('drawings', [CliApiController::class, 'drawings'])->name('api.v1.drawings.index');
    Route::post('drawings', [DrawingController::class, 'store'])->name('api.v1.drawings.store');
    Route::get('drawings/{drawing}', [DrawingController::class, 'show'])->name('api.v1.drawings.show');
    Route::patch('drawings/{drawing}', [DrawingController::class, 'update'])->name('api.v1.drawings.update');
    Route::delete('drawings/{drawing}', [DrawingController::class, 'destroy'])->name('api.v1.drawings.destroy');
    Route::get('organizations', [CliApiController::class, 'organizations'])->name('api.v1.organizations.index');
    Route::post('organizations', [CliApiController::class, 'createOrganization'])->name('api.v1.organizations.store');
    Route::get('organizations/{organization}', [CliApiController::class, 'showOrganization'])->name('api.v1.organizations.show');
    Route::patch('organizations/{organization}', [CliApiController::class, 'updateOrganization'])->name('api.v1.organizations.update');
    Route::delete('organizations/{organization}', [CliApiController::class, 'deleteOrganization'])->name('api.v1.organizations.destroy');
    Route::post('organizations/{organization}/invite', [CliApiController::class, 'inviteOrganizationMember'])->name('api.v1.organizations.invite');
    Route::patch('organizations/{organization}/members/{member}/role', [CliApiController::class, 'updateMemberRole'])->name('api.v1.organizations.members.role');
    Route::delete('organizations/{organization}/members/{member}', [CliApiController::class, 'removeOrganizationMember'])->name('api.v1.organizations.members.destroy');
    Route::post('organizations/{organization}/leave', [CliApiController::class, 'leaveOrganization'])->name('api.v1.organizations.leave');
    Route::post('push-subscriptions', [PushSubscriptionController::class, 'store'])->name('api.v1.push-subscriptions.store');
    Route::delete('push-subscriptions', [PushSubscriptionController::class, 'destroy'])->name('api.v1.push-subscriptions.destroy');
    Route::post('push/test', [PushSubscriptionController::class, 'test'])->name('api.v1.push.test');
    Route::get('push-subscriptions', [CliApiController::class, 'pushStatus'])->name('api.v1.push-subscriptions.index');
    Route::post('todos/{todo}/attachments', [App\Http\Controllers\TodoController::class, 'uploadAttachment'])->name('api.v1.todos.attachments.upload');
    Route::get('attachments', [CliApiController::class, 'attachments'])->name('api.v1.attachments.index');
    Route::get('attachments/{attachment}', [CliApiController::class, 'showAttachment'])->name('api.v1.attachments.show');
    Route::delete('attachments/{attachment}', [App\Http\Controllers\TodoController::class, 'deleteAttachment'])->name('api.v1.attachments.destroy');
    Route::get('attachments/{attachment}/download', [App\Http\Controllers\TodoController::class, 'downloadAttachment'])->name('api.v1.attachments.download');
    Route::get('system/status', App\Http\Controllers\SystemStatusController::class)->name('api.v1.system.status');
    Route::get('graph/export', [App\Http\Controllers\Api\GraphApiController::class, 'export'])->name('api.v1.graph.export');
    Route::post('graph/rebuild', [App\Http\Controllers\Api\GraphApiController::class, 'rebuild'])->middleware('super-admin')->name('api.v1.graph.rebuild');
    Route::middleware('super-admin')->get('admin/system-monitor', App\Http\Controllers\Admin\SystemMonitorController::class)->name('api.v1.admin.system-monitor');
    Route::post('admin/email-test', [App\Http\Controllers\EmailTestController::class, 'send'])->middleware('super-admin')->name('api.v1.admin.email-test');
    Route::post('agent/sessions', [App\Http\Controllers\Api\AgentController::class, 'store'])->name('api.v1.agent.sessions.store');
    Route::post('agent/sessions/{session_id}/events', [App\Http\Controllers\Api\AgentController::class, 'storeEvent'])->name('api.v1.agent.sessions.events.store');
    Route::get('agent/sessions', [App\Http\Controllers\Api\AgentController::class, 'index'])->name('api.v1.agent.sessions.index');
    Route::post('journal/entries', [App\Http\Controllers\Api\JournalController::class, 'store'])->name('api.v1.journal.entries.store');
    Route::get('journal/entries', [App\Http\Controllers\Api\JournalController::class, 'index'])->name('api.v1.journal.entries.index');
    Route::post('reports/generate', [App\Http\Controllers\Api\ReportController::class, 'generate'])->name('api.v1.reports.generate');
    Route::post('reports/deliver', [App\Http\Controllers\Api\ReportController::class, 'deliver'])->name('api.v1.reports.deliver');
    Route::get('reports', [App\Http\Controllers\Api\ReportController::class, 'index'])->name('api.v1.reports.index');
    Route::get('reports/weekly-digest', [App\Http\Controllers\Api\ReportController::class, 'weeklyDigest'])->name('api.v1.reports.weekly-digest');
    Route::get('report-channels', [App\Http\Controllers\Api\ReportController::class, 'channels'])->name('api.v1.report-channels.index');
    Route::post('report-channels', [App\Http\Controllers\Api\ReportController::class, 'storeChannel'])->name('api.v1.report-channels.store');
    Route::delete('report-channels/{channel}', [App\Http\Controllers\Api\ReportController::class, 'destroyChannel'])->name('api.v1.report-channels.destroy');

    Route::middleware('super-admin')->prefix('engineering')->group(function () {
        Route::get('projects', [App\Http\Controllers\Api\EngineeringController::class, 'index'])->name('api.v1.engineering.projects.index');
        Route::post('code-graph/sync', [App\Http\Controllers\Api\EngineeringController::class, 'syncCodeGraph'])->name('api.v1.engineering.code-graph.sync');
        Route::get('projects/{project}', [App\Http\Controllers\Api\EngineeringController::class, 'show'])->name('api.v1.engineering.projects.show');
        Route::post('projects/{project}/sync', [App\Http\Controllers\Api\EngineeringController::class, 'sync'])->name('api.v1.engineering.projects.sync');
    });
});

Route::post('webhooks/github', [App\Http\Controllers\Api\GitHubWebhookController::class, 'handle'])->name('api.webhooks.github');

// Push routes with session auth (for web clients)
Route::middleware('auth')->group(function () {
    Route::post('push/test', [PushSubscriptionController::class, 'test'])->name('api.push-subscriptions.test-web');
});
