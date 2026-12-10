<?php

/**
 * @zettly-code ZC-ZETTLY-WAHA-SERVICE-001
 *
 * @purpose Rate-limited, behaviorally hardened WAHA WhatsApp notification service with randomized jitter, typing simulation, batch cooldown, per-recipient throttling, spintax variation, and opt-in allowlist enforcement.
 */

namespace App\Services;

use App\Models\Todo;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Sleep;
use Illuminate\Support\Str;
use Throwable;

class WahaNotificationService
{
    public const KEY_MIN_INTERVAL = 'waha:rl:min_interval';

    public const KEY_PER_MINUTE = 'waha:rl:per_minute';

    public const KEY_PER_HOUR = 'waha:rl:per_hour';

    public const KEY_PER_DAY = 'waha:rl:per_day';

    public const KEY_BATCH_COUNT = 'waha:batch:count';

    public const KEY_BATCH_COOLDOWN = 'waha:batch:cooldown';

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
     * Return a randomized jitter delay in seconds (default 7-18s) so outbound
     * notifications never follow a constant robotic interval.
     */
    public function nextJitterSeconds(): int
    {
        $min = max(0, (int) config('services.waha.jitter_min_seconds', 7));
        $max = max($min, (int) config('services.waha.jitter_max_seconds', 18));

        return $max === $min ? $min : random_int($min, $max);
    }

    /**
     * Enforce opt-in allowlist to prevent cold messages to unverified contacts.
     */
    public function isRecipientOptedIn(string $chatId): bool
    {
        if (! config('services.waha.require_opt_in', true)) {
            return filled($chatId);
        }

        $normalizedTarget = trim($chatId);
        if ($normalizedTarget === '') {
            return false;
        }

        $allowed = collect(explode(',', (string) config('services.waha.opt_in_chat_ids', '')))
            ->push((string) config('services.waha.notify_chat_id', ''))
            ->map(fn (string $id) => trim($id))
            ->filter()
            ->unique()
            ->values();

        return $allowed->contains($normalizedTarget);
    }

    /**
     * Resolve {option A|option B|option C} spintax patterns randomly so
     * outbound messages vary naturally instead of repeating identical text.
     */
    public function resolveSpintax(string $template): string
    {
        return (string) preg_replace_callback('/\{([^{}]+)\}/', function (array $matches): string {
            $options = explode('|', $matches[1]);

            return $options[random_int(0, count($options) - 1)];
        }, $template);
    }

    /**
     * Send a behaviorally hardened, rate-limited WhatsApp notification for a newly created Todo.
     *
     * @return array{sent: bool, reason: string, message_id: ?string}
     */
    public function sendTodoCreatedAlert(Todo $todo, ?string $targetChatId = null): array
    {
        if (! $this->isEnabled()) {
            return ['sent' => false, 'reason' => 'disabled', 'message_id' => null];
        }

        $chatId = trim((string) ($targetChatId ?? config('services.waha.notify_chat_id', '')));
        if (! $this->isRecipientOptedIn($chatId)) {
            Log::warning('WAHA notification blocked: recipient is not opted in', [
                'todo_id' => $todo->id,
                'chat_id' => $chatId,
            ]);

            return ['sent' => false, 'reason' => 'recipient_not_opted_in', 'message_id' => null];
        }

        $dedupKey = sprintf('waha:dedup:todo:%d:%s', $todo->id, md5($chatId));
        if (Cache::has($dedupKey)) {
            Log::info('WAHA notification skipped (duplicate todo)', ['todo_id' => $todo->id]);

            return ['sent' => false, 'reason' => 'duplicate', 'message_id' => null];
        }

        if (Cache::has(self::KEY_BATCH_COOLDOWN)) {
            Log::warning('WAHA notification suppressed during automatic batch cooldown', [
                'todo_id' => $todo->id,
            ]);

            return ['sent' => false, 'reason' => 'batch_cooldown', 'message_id' => null];
        }

        $rateLimitBlock = $this->checkRateLimits($chatId);
        if ($rateLimitBlock !== null) {
            Log::warning('WAHA notification suppressed by anti-ban rate limit', [
                'todo_id' => $todo->id,
                'chat_id' => $chatId,
                'limit' => $rateLimitBlock,
            ]);

            return ['sent' => false, 'reason' => $rateLimitBlock, 'message_id' => null];
        }

        $this->recordRateLimitHits($chatId);
        Cache::put($dedupKey, true, now()->addHours(24));

        $baseUrl = rtrim((string) config('services.waha.base_url'), '/');
        $timeout = max(1, (int) config('services.waha.timeout_seconds', 5));

        try {
            if (config('services.waha.typing_enabled', true)) {
                $this->simulateTyping($baseUrl, $chatId, $timeout);
            }

            $response = Http::withHeaders([
                'X-Api-Key' => (string) config('services.waha.api_key'),
                'Accept' => 'application/json',
            ])
                ->connectTimeout(min(3, $timeout))
                ->timeout($timeout)
                ->post("{$baseUrl}/api/sendText", [
                    'session' => (string) config('services.waha.session'),
                    'chatId' => $chatId,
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

            $this->recordBatchProgress();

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
     * Simulate human typing (startTyping -> 1-3s randomized pause -> stopTyping)
     * before sending a text message. Best-effort: failures never abort sendText.
     */
    private function simulateTyping(string $baseUrl, string $chatId, int $timeout): void
    {
        $session = (string) config('services.waha.session');
        $headers = [
            'X-Api-Key' => (string) config('services.waha.api_key'),
            'Accept' => 'application/json',
        ];
        $payload = [
            'session' => $session,
            'chatId' => $chatId,
        ];

        try {
            Http::withHeaders($headers)
                ->connectTimeout(min(2, $timeout))
                ->timeout(min(3, $timeout))
                ->post("{$baseUrl}/api/startTyping", $payload);

            $min = max(0, (int) config('services.waha.typing_min_seconds', 1));
            $max = max($min, (int) config('services.waha.typing_max_seconds', 3));
            $pause = $max === $min ? $min : random_int($min, $max);
            if ($pause > 0) {
                Sleep::for($pause)->seconds();
            }

            Http::withHeaders($headers)
                ->connectTimeout(min(2, $timeout))
                ->timeout(min(3, $timeout))
                ->post("{$baseUrl}/api/stopTyping", $payload);
        } catch (Throwable $e) {
            Log::debug('WAHA typing simulation skipped', ['error' => $e->getMessage()]);
        }
    }

    private function recipientRateLimitKey(string $chatId): string
    {
        return 'waha:rl:recipient:'.md5($chatId);
    }

    /**
     * Check per-recipient and global anti-ban rate limit tiers before recording any hits.
     */
    private function checkRateLimits(string $chatId): ?string
    {
        $perRecipientSeconds = max(0, (int) config('services.waha.per_recipient_interval_seconds', 60));
        if ($perRecipientSeconds > 0 && RateLimiter::tooManyAttempts($this->recipientRateLimitKey($chatId), 1)) {
            return 'rate_limited_recipient';
        }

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

    private function recordRateLimitHits(string $chatId): void
    {
        $perRecipientSeconds = max(0, (int) config('services.waha.per_recipient_interval_seconds', 60));
        if ($perRecipientSeconds > 0) {
            RateLimiter::hit($this->recipientRateLimitKey($chatId), $perRecipientSeconds);
        }

        $minInterval = max(0, (int) config('services.waha.min_interval_seconds', 15));
        if ($minInterval > 0) {
            RateLimiter::hit(self::KEY_MIN_INTERVAL, $minInterval);
        }

        RateLimiter::hit(self::KEY_PER_MINUTE, 60);
        RateLimiter::hit(self::KEY_PER_HOUR, 3600);
        RateLimiter::hit(self::KEY_PER_DAY, 86400);
    }

    /**
     * After every batch_size (default 20) sent messages, pause outbound delivery
     * for a randomized 3-5 minute cooldown window to mimic organic human pacing.
     */
    private function recordBatchProgress(): void
    {
        $batchSize = max(0, (int) config('services.waha.batch_size', 20));
        if ($batchSize === 0) {
            return;
        }

        $count = (int) Cache::get(self::KEY_BATCH_COUNT, 0) + 1;
        if ($count >= $batchSize) {
            $minCooldown = max(60, (int) config('services.waha.batch_cooldown_min_seconds', 180));
            $maxCooldown = max($minCooldown, (int) config('services.waha.batch_cooldown_max_seconds', 300));
            $cooldownSeconds = $maxCooldown === $minCooldown ? $minCooldown : random_int($minCooldown, $maxCooldown);

            Cache::put(self::KEY_BATCH_COOLDOWN, now()->addSeconds($cooldownSeconds)->timestamp, now()->addSeconds($cooldownSeconds));
            Cache::put(self::KEY_BATCH_COUNT, 0, now()->addHours(24));

            Log::info('WAHA automatic batch cooldown activated', [
                'batch_size' => $batchSize,
                'cooldown_seconds' => $cooldownSeconds,
            ]);

            return;
        }

        Cache::put(self::KEY_BATCH_COUNT, $count, now()->addHours(24));
    }

    private function formatTodoCreatedMessage(Todo $todo): string
    {
        $header = $this->resolveSpintax('{📋 *Task Baru di Zettly*|📝 *Todo Baru Tercatat*|✨ *Update Task Zettly*|🔔 *Task Baru Masuk*}');
        $title = Str::limit(trim((string) $todo->title), 160);
        $focusTitle = $todo->relationLoaded('focus') && $todo->focus
            ? Str::limit(trim((string) $todo->focus->title), 80)
            : null;
        $priority = $todo->priority ?? 'normal';
        $status = $todo->status ?? 'pending';
        $appUrl = rtrim((string) config('app.url', 'https://zettly.programinglive.com'), '/');

        $lines = [
            "{$header} (#{$todo->id})",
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
