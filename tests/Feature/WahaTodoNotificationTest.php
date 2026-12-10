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
use Tests\TestCase;

class WahaTodoNotificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Cache::flush();
        RateLimiter::clear('waha:rl:min_interval');
        RateLimiter::clear('waha:rl:per_minute');
        RateLimiter::clear('waha:rl:per_hour');
        RateLimiter::clear('waha:rl:per_day');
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
                'timeout_seconds' => 5,
                'min_interval_seconds' => 15,
                'rate_limit_per_minute' => 3,
                'rate_limit_per_hour' => 15,
                'rate_limit_per_day' => 50,
            ], $overrides),
        ]);
    }

    public function test_todo_creation_dispatches_waha_job_when_enabled(): void
    {
        Queue::fake();
        $this->enableWahaConfig();

        $user = User::factory()->create();
        $todo = Todo::factory()->create([
            'user_id' => $user->id,
            'title' => 'Verify WAHA alert dispatch',
        ]);

        Queue::assertPushed(SendWahaTodoCreatedNotification::class, function (SendWahaTodoCreatedNotification $job) use ($todo) {
            return $job->todoId === $todo->id;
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

    public function test_waha_service_sends_formatted_message_and_deduplicates_same_todo(): void
    {
        Queue::fake();
        Http::fake([
            'http://127.0.0.1:3030/api/sendText' => Http::response(['id' => 'msg-123'], 200),
        ]);

        $this->enableWahaConfig(['min_interval_seconds' => 0]);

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

        Http::assertSentCount(1);
        Http::assertSent(function ($request) use ($todo) {
            return $request->url() === 'http://127.0.0.1:3030/api/sendText'
                && $request->hasHeader('X-Api-Key', 'test-waha-key')
                && $request['session'] === 'test-session'
                && $request['chatId'] === '6287711669013@c.us'
                && str_contains($request['text'], "Task Baru di Zettly* (#{$todo->id})")
                && str_contains($request['text'], 'Deploy WAHA PoC');
        });
    }

    public function test_waha_service_enforces_min_interval_anti_ban_rate_limit(): void
    {
        Queue::fake();
        Http::fake([
            'http://127.0.0.1:3030/api/sendText' => Http::response(['id' => 'msg-1'], 200),
        ]);

        $this->enableWahaConfig(['min_interval_seconds' => 15]);

        $user = User::factory()->create();
        $todo1 = Todo::factory()->create(['user_id' => $user->id, 'title' => 'First task']);
        $todo2 = Todo::factory()->create(['user_id' => $user->id, 'title' => 'Rapid second task']);

        $service = app(WahaNotificationService::class);
        $res1 = $service->sendTodoCreatedAlert($todo1);
        $res2 = $service->sendTodoCreatedAlert($todo2);

        $this->assertTrue($res1['sent']);
        $this->assertFalse($res2['sent']);
        $this->assertSame('rate_limited_min_interval', $res2['reason']);
        Http::assertSentCount(1);
    }

    public function test_waha_service_enforces_per_minute_per_hour_and_per_day_caps(): void
    {
        Queue::fake();
        Http::fake([
            'http://127.0.0.1:3030/api/sendText' => Http::response(['id' => 'msg-ok'], 200),
        ]);

        $this->enableWahaConfig([
            'min_interval_seconds' => 0,
            'rate_limit_per_minute' => 2,
            'rate_limit_per_hour' => 15,
            'rate_limit_per_day' => 50,
        ]);

        $user = User::factory()->create();
        $service = app(WahaNotificationService::class);

        $t1 = Todo::factory()->create(['user_id' => $user->id, 'title' => 'Task 1']);
        $t2 = Todo::factory()->create(['user_id' => $user->id, 'title' => 'Task 2']);
        $t3 = Todo::factory()->create(['user_id' => $user->id, 'title' => 'Task 3']);

        $this->assertTrue($service->sendTodoCreatedAlert($t1)['sent']);
        $this->assertTrue($service->sendTodoCreatedAlert($t2)['sent']);

        $blocked = $service->sendTodoCreatedAlert($t3);
        $this->assertFalse($blocked['sent']);
        $this->assertSame('rate_limited_per_minute', $blocked['reason']);
        Http::assertSentCount(2);
    }

    public function test_waha_service_fails_safely_on_http_error(): void
    {
        Queue::fake();
        Http::fake([
            'http://127.0.0.1:3030/api/sendText' => Http::response(['error' => 'WAHA unavailable'], 500),
        ]);

        $this->enableWahaConfig(['min_interval_seconds' => 0]);

        $user = User::factory()->create();
        $todo = Todo::factory()->create(['user_id' => $user->id, 'title' => 'HTTP 500 task']);

        $res = app(WahaNotificationService::class)->sendTodoCreatedAlert($todo);

        $this->assertFalse($res['sent']);
        $this->assertSame('http_500', $res['reason']);
    }
}
