<?php

/**
 * @zettly-code ZC-ZETTLY-WAHA-SERVICE-001
 *
 * @purpose Rate-limited, fail-safe WAHA WhatsApp notification service for alerting on new Zettly Todos without risking WhatsApp account bans.
 */

namespace App\Services;

use App\Models\Todo;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Throwable;

class WahaNotificationService
{
    private const KEY_MIN_INTERVAL = 'waha:rl:min_interval';

    private const KEY_PER_MINUTE = 'waha:rl:per_minute';

    private const KEY_PER_HOUR = 'waha:rl:per_hour';

    private const KEY_PER_DAY = 'waha:rl:per_day';

    public function isEnabled(): bool
    {
        if (! config('services.waha.enabled', false)) {
            return false;
        }

        return filled(config('services.waha.base_url'))
            && filled(config('services.waha.api_key'))
            && filled(config('services.waha.session'))
            && filled(config('services.waha.notify_chat_id'));
    }

    /**
     * Send a rate-limited WhatsApp notification for a newly created Todo.
     *
     * @return array{sent: bool, reason: string, message_id: ?string}
     */
    public function sendTodoCreatedAlert(Todo $todo): array
    {
        if (! $this->isEnabled()) {
            return ['sent' => false, 'reason' => 'disabled', 'message_id' => null];
        }

        $dedupKey = sprintf('waha:dedup:todo:%d', $todo->id);
        if (Cache::has($dedupKey)) {
            Log::info('WAHA notification skipped (duplicate todo)', ['todo_id' => $todo->id]);

            return ['sent' => false, 'reason' => 'duplicate', 'message_id' => null];
        }

        $rateLimitBlock = $this->checkRateLimits();
        if ($rateLimitBlock !== null) {
            Log::warning('WAHA notification suppressed by anti-ban rate limit', [
                'todo_id' => $todo->id,
                'limit' => $rateLimitBlock,
            ]);

            return ['sent' => false, 'reason' => $rateLimitBlock, 'message_id' => null];
        }

        $this->recordRateLimitHits();
        Cache::put($dedupKey, true, now()->addHours(24));

        $baseUrl = rtrim((string) config('services.waha.base_url'), '/');
        $timeout = max(1, (int) config('services.waha.timeout_seconds', 5));

        try {
            $response = Http::withHeaders([
                'X-Api-Key' => (string) config('services.waha.api_key'),
                'Accept' => 'application/json',
            ])
                ->connectTimeout(min(3, $timeout))
                ->timeout($timeout)
                ->post("{$baseUrl}/api/sendText", [
                    'session' => (string) config('services.waha.session'),
                    'chatId' => (string) config('services.waha.notify_chat_id'),
                    'text' => $this->formatTodoCreatedMessage($todo),
                ]);

            if (! $response->successful()) {
                Log::warning('WAHA sendText returned non-2xx response', [
                    'todo_id' => $todo->id,
                    'status' => $response->status(),
                    'body' => Str::limit($response->body(), 300),
                ]);

                return ['sent' => false, 'reason' => 'http_'.$response->status(), 'message_id' => null];
            }

            $messageId = $response->json('id');
            Log::info('WAHA todo-created notification sent', [
                'todo_id' => $todo->id,
                'message_id' => $messageId,
            ]);

            return ['sent' => true, 'reason' => 'sent', 'message_id' => is_string($messageId) ? $messageId : null];
        } catch (Throwable $e) {
            Log::warning('WAHA sendText failed safely', [
                'todo_id' => $todo->id,
                'error' => $e->getMessage(),
            ]);

            return ['sent' => false, 'reason' => 'exception', 'message_id' => null];
        }
    }

    /**
     * Check all anti-ban rate limit tiers before recording any hits.
     */
    private function checkRateLimits(): ?string
    {
        $minInterval = max(0, (int) config('services.waha.min_interval_seconds', 15));
        if ($minInterval > 0 && RateLimiter::tooManyAttempts(self::KEY_MIN_INTERVAL, 1)) {
            return 'rate_limited_min_interval';
        }

        $perMinute = max(1, (int) config('services.waha.rate_limit_per_minute', 3));
        if (RateLimiter::tooManyAttempts(self::KEY_PER_MINUTE, $perMinute)) {
            return 'rate_limited_per_minute';
        }

        $perHour = max(1, (int) config('services.waha.rate_limit_per_hour', 15));
        if (RateLimiter::tooManyAttempts(self::KEY_PER_HOUR, $perHour)) {
            return 'rate_limited_per_hour';
        }

        $perDay = max(1, (int) config('services.waha.rate_limit_per_day', 50));
        if (RateLimiter::tooManyAttempts(self::KEY_PER_DAY, $perDay)) {
            return 'rate_limited_per_day';
        }

        return null;
    }

    private function recordRateLimitHits(): void
    {
        $minInterval = max(0, (int) config('services.waha.min_interval_seconds', 15));
        if ($minInterval > 0) {
            RateLimiter::hit(self::KEY_MIN_INTERVAL, $minInterval);
        }

        RateLimiter::hit(self::KEY_PER_MINUTE, 60);
        RateLimiter::hit(self::KEY_PER_HOUR, 3600);
        RateLimiter::hit(self::KEY_PER_DAY, 86400);
    }

    private function formatTodoCreatedMessage(Todo $todo): string
    {
        $title = Str::limit(trim((string) $todo->title), 160);
        $focusTitle = $todo->relationLoaded('focus') && $todo->focus
            ? Str::limit(trim((string) $todo->focus->title), 80)
            : null;
        $priority = $todo->priority ?? 'normal';
        $status = $todo->status ?? 'pending';
        $appUrl = rtrim((string) config('app.url', 'https://zettly.programinglive.com'), '/');

        $lines = [
            "📋 *Task Baru di Zettly* (#{$todo->id})",
            $title,
        ];

        if ($focusTitle) {
            $lines[] = "🎯 Focus: {$focusTitle}";
        }

        $lines[] = "⚡ Prioritas: {$priority} | Status: {$status}";
        $lines[] = "{$appUrl}/todos/{$todo->id}";

        return implode("\n", $lines);
    }
}
