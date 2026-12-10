<?php

/**
 * @zettly-code ZC-ZETTLY-TODO-OBSERVER-001
 *
 * @purpose Observes Todo model lifecycle events to sync with the graph service and dispatch non-blocking WAHA WhatsApp alerts on task creation.
 */

namespace App\Observers;

use App\Jobs\SendWahaTodoCreatedNotification;
use App\Models\Todo;
use App\Services\GraphSyncService;

class TodoObserver
{
    private GraphSyncService $graphSync;

    public function __construct(GraphSyncService $graphSync)
    {
        $this->graphSync = $graphSync;
    }

    /**
     * Handle the Todo "created" event.
     */
    public function created(Todo $todo): void
    {
        // Sync to graph service
        $this->graphSync->syncTodoToGraph($todo, 'node:add');

        // Dispatch non-blocking, rate-limited WAHA WhatsApp alert with randomized jitter when enabled
        if (config('services.waha.enabled', false)) {
            $jitterSeconds = app(\App\Services\WahaNotificationService::class)->nextJitterSeconds();
            SendWahaTodoCreatedNotification::dispatch($todo->id)
                ->delay(now()->addSeconds($jitterSeconds))
                ->afterCommit();
        }
    }

    /**
     * Handle the Todo "updated" event.
     */
    public function updated(Todo $todo): void
    {
        // Sync to graph service
        $this->graphSync->syncTodoToGraph($todo, 'node:update');
    }

    /**
     * Handle the Todo "deleted" event.
     */
    public function deleted(Todo $todo): void
    {
        // Sync to graph service
        $this->graphSync->deleteTodoFromGraph($todo->id);
    }
}
