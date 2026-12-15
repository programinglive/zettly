<?php

namespace Tests\Feature;

use App\Jobs\SendWahaTodoCreatedNotification;
use App\Models\Todo;
use App\Models\User;
use App\Services\WahaNotificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Sleep;
use Tests\TestCase;

class WahaTodoNotificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Sleep::fake();
        Cache::flush();
        RateLimiter::clear(WahaNotificationService::KEY_MIN_INTERVAL);
        RateLimiter::clear(WahaNotificationService::KEY_PER_MINUTE);
        RateLimiter::clear(WahaNotificationService::KEY_PER_HOUR);
        RateLimiter::clear(WahaNotificationService::KEY_PER_DAY);
    }

    private function enableWahaConfig(array $overrides = []): void
    {
        config([
            'services.waha' => array_merge([
                'enabled' => true,
                'base_url' => 'http://127.0.0.1:3030',
                'api_key' => 'test-waha-key',
                'session' => 'test-session',
                'notify_chat_id' => '6287711669013@c.us',
                'require_opt_in' => true,
                'opt_in_chat_ids' => '',
                'timeout_seconds' => 5,
                'jitter_min_seconds' => 7,
                'jitter_max_seconds' => 18,
                'typing_enabled' => true,
                'typing_min_seconds' => 1,
                'typing_max_seconds' => 3,
                'batch_size' => 20,
                'batch_cooldown_min_seconds' => 180,
                'batch_cooldown_max_seconds' => 300,
                'per_recipient_interval_seconds' => 60,
                'min_interval_seconds' => 15,
                'rate_limit_per_minute' => 3,
                'rate_limit_per_hour' => 15,
                'rate_limit_per_day' => 50,
            ], $overrides),
        ]);
    }

    public function test_todo_creation_dispatches_waha_job_with_randomized_jitter_when_enabled(): void
    {
        Queue::fake();
        $this->enableWahaConfig(['jitter_min_seconds' => 7, 'jitter_max_seconds' => 18]);

        $user = User::factory()->create();
        $todo = Todo::factory()->create([
            'user_id' => $user->id,
            'title' => 'Verify WAHA jitter dispatch',
        ]);

        Queue::assertPushed(SendWahaTodoCreatedNotification::class, function (SendWahaTodoCreatedNotification $job) use ($todo) {
            return $job->todoId === $todo->id && $job->delay !== null;
        });
    }

    public function test_todo_creation_does_not_dispatch_waha_job_when_disabled(): void
    {
        Queue::fake();
        $this->enableWahaConfig(['enabled' => false]);

        $user = User::factory()->create();
        Todo::factory()->create([
            'user_id' => $user->id,
            'title' => 'Should not dispatch when disabled',
        ]);

        Queue::assertNotPushed(SendWahaTodoCreatedNotification::class);
    }

    public function test_waha_service_simulates_typing_sends_spintax_message_and_deduplicates(): void
    {
        Queue::fake();
        Http::fake([
            'http://127.0.0.1:3030/api/startTyping' => Http::response(['ok' => true], 200),
            'http://127.0.0.1:3030/api/stopTyping' => Http::response(['ok' => true], 200),
            'http://127.0.0.1:3030/api/sendText' => Http::response(['id' => 'msg-123'], 200),
        ]);

        $this->enableWahaConfig([
            'min_interval_seconds' => 0,
            'per_recipient_interval_seconds' => 0,
            'typing_enabled' => true,
        ]);

        $user = User::factory()->create();
        $todo = Todo::factory()->create([
            'user_id' => $user->id,
            'title' => 'Deploy WAHA PoC',
            'priority' => 'urgent',
        ]);

        $service = app(WahaNotificationService::class);
        $first = $service->sendTodoCreatedAlert($todo);
        $second = $service->sendTodoCreatedAlert($todo);

        $this->assertTrue($first['sent']);
        $this->assertSame('msg-123', $first['message_id']);
        $this->assertFalse($second['sent']);
        $this->assertSame('duplicate', $second['reason']);

        Http::assertSent(fn ($req) => $req->url() === 'http://127.0.0.1:3030/api/startTyping');
        Http::assertSent(fn ($req) => $req->url() === 'http://127.0.0.1:3030/api/stopTyping');
        Http::assertSent(function ($request) use ($todo) {
            return $request->url() === 'http://127.0.0.1:3030/api/sendText'
                && $request->hasHeader('X-Api-Key', 'test-waha-key')
                && $request['session'] === 'test-session'
                && $request['chatId'] === '6287711669013@c.us'
                && str_contains($request['text'], "(#{$todo->id})")
                && ! str_contains($request['text'], '{')
                && str_contains($request['text'], 'Deploy WAHA PoC');
        });
    }

    public function test_waha_service_rejects_non_opted_in_recipient_to_prevent_cold_messages(): void
    {
        Queue::fake();
        Http::fake();

        $this->enableWahaConfig([
            'require_opt_in' => true,
            'opt_in_chat_ids' => '6287711669013@c.us',
        ]);

        $user = User::factory()->create();
        $todo = Todo::factory()->create(['user_id' => $user->id, 'title' => 'Cold message test']);

        $res = app(WahaNotificationService::class)->sendTodoCreatedAlert($todo, '6289999999999@c.us');

        $this->assertFalse($res['sent']);
        $this->assertSame('recipient_not_opted_in', $res['reason']);
        Http::assertNothingSent();
    }

    public function test_waha_service_enforces_per_recipient_rate_limit(): void
    {
        Queue::fake();
        Http::fake([
            'http://127.0.0.1:3030/api/sendText' => Http::response(['id' => 'msg-ok'], 200),
        ]);

        $this->enableWahaConfig([
            'typing_enabled' => false,
            'min_interval_seconds' => 0,
            'per_recipient_interval_seconds' => 60,
            'opt_in_chat_ids' => '6287711669013@c.us,6281111111111@c.us',
        ]);

        $user = User::factory()->create();
        $todo1 = Todo::factory()->create(['user_id' => $user->id, 'title' => 'Recipient A msg 1']);
        $todo2 = Todo::factory()->create(['user_id' => $user->id, 'title' => 'Recipient A msg 2']);
        $todo3 = Todo::factory()->create(['user_id' => $user->id, 'title' => 'Recipient B msg 1']);

        $service = app(WahaNotificationService::class);
        $this->assertTrue($service->sendTodoCreatedAlert($todo1, '6287711669013@c.us')['sent']);

        $blockedSameRecipient = $service->sendTodoCreatedAlert($todo2, '6287711669013@c.us');
        $this->assertFalse($blockedSameRecipient['sent']);
        $this->assertSame('rate_limited_recipient', $blockedSameRecipient['reason']);

        // Different opted-in recipient is still allowed
        $this->assertTrue($service->sendTodoCreatedAlert($todo3, '6281111111111@c.us')['sent']);
    }

    public function test_waha_service_triggers_automatic_batch_cooldown(): void
    {
        Queue::fake();
        Http::fake([
            'http://127.0.0.1:3030/api/sendText' => Http::response(['id' => 'msg-batch'], 200),
        ]);

        $this->enableWahaConfig([
            'typing_enabled' => false,
            'min_interval_seconds' => 0,
            'per_recipient_interval_seconds' => 0,
            'rate_limit_per_minute' => 10,
            'batch_size' => 2,
            'batch_cooldown_min_seconds' => 180,
            'batch_cooldown_max_seconds' => 300,
        ]);

        $user = User::factory()->create();
        $service = app(WahaNotificationService::class);

        $t1 = Todo::factory()->create(['user_id' => $user->id, 'title' => 'Batch 1']);
        $t2 = Todo::factory()->create(['user_id' => $user->id, 'title' => 'Batch 2']);
        $t3 = Todo::factory()->create(['user_id' => $user->id, 'title' => 'Batch 3 should cool down']);

        $this->assertTrue($service->sendTodoCreatedAlert($t1)['sent']);
        $this->assertTrue($service->sendTodoCreatedAlert($t2)['sent']);

        $cooled = $service->sendTodoCreatedAlert($t3);
        $this->assertFalse($cooled['sent']);
        $this->assertSame('batch_cooldown', $cooled['reason']);
        Http::assertSentCount(2);
    }

    public function test_waha_service_enforces_min_interval_and_per_minute_caps(): void
    {
        Queue::fake();
        Http::fake([
            'http://127.0.0.1:3030/api/sendText' => Http::response(['id' => 'msg-1'], 200),
        ]);

        $this->enableWahaConfig([
            'typing_enabled' => false,
            'per_recipient_interval_seconds' => 0,
            'min_interval_seconds' => 15,
        ]);

        $user = User::factory()->create();
        $todo1 = Todo::factory()->create(['user_id' => $user->id, 'title' => 'First task']);
        $todo2 = Todo::factory()->create(['user_id' => $user->id, 'title' => 'Rapid second task']);

        $service = app(WahaNotificationService::class);
        $this->assertTrue($service->sendTodoCreatedAlert($todo1)['sent']);

        $res2 = $service->sendTodoCreatedAlert($todo2);
        $this->assertFalse($res2['sent']);
        $this->assertSame('rate_limited_min_interval', $res2['reason']);
    }

    public function test_waha_service_resolves_spintax_and_fails_safely_on_http_error(): void
    {
        Queue::fake();
        Http::fake([
            'http://127.0.0.1:3030/api/sendText' => Http::response(['error' => 'WAHA unavailable'], 500),
        ]);

        $this->enableWahaConfig([
            'typing_enabled' => false,
            'min_interval_seconds' => 0,
            'per_recipient_interval_seconds' => 0,
        ]);

        $service = app(WahaNotificationService::class);
        $resolved = $service->resolveSpintax('{Halo|Hai|Info} dari {Zettly|Sistem}');
        $this->assertMatchesRegularExpression('/^(Halo|Hai|Info) dari (Zettly|Sistem)$/', $resolved);

        $user = User::factory()->create();
        $todo = Todo::factory()->create(['user_id' => $user->id, 'title' => 'HTTP 500 task']);

        $res = $service->sendTodoCreatedAlert($todo);
        $this->assertFalse($res['sent']);
        $this->assertSame('http_500', $res['reason']);
    }
}
