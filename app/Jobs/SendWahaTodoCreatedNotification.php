<?php

/**
 * @zettly-code ZC-ZETTLY-WAHA-JOB-001
 *
 * @purpose Non-blocking queued job that dispatches a rate-limited WAHA WhatsApp alert for a newly created Zettly Todo without retry storms.
 */

namespace App\Jobs;

use App\Models\Todo;
use App\Services\WahaNotificationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendWahaTodoCreatedNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Never retry-storm WhatsApp notifications on transient failure.
     */
    public int $tries = 1;

    public int $timeout = 10;

    public bool $failOnTimeout = false;

    public function __construct(public readonly int $todoId) {}

    public function handle(WahaNotificationService $waha): void
    {
        if (! $waha->isEnabled()) {
            return;
        }

        $todo = Todo::with('focus')->find($this->todoId);
        if (! $todo) {
            return;
        }

        $waha->sendTodoCreatedAlert($todo);
    }
}
