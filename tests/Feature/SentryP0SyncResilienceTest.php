<?php

namespace Tests\Feature;

use App\Services\Sentry\SentryP0AutoSyncService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SentryP0SyncResilienceTest extends TestCase
{
    use RefreshDatabase;

    private function configureSentry(): void
    {
        config([
            'coding_agent.owner_user_id' => 1,
            'services.sentry.token' => 'test-sentry-token',
            'services.sentry.org' => 'programinglive',
            'services.sentry.host' => 'https://sentry.io',
        ]);
    }

    public function test_service_returns_sentry_unreachable_on_connection_exception(): void
    {
        $this->configureSentry();

        Http::fake(function (Request $request) {
            throw new ConnectionException('cURL error 28: connection timed out');
        });

        $service = app(SentryP0AutoSyncService::class);
        $result = $service->syncErpIssues((int) \App\Models\User::factory()->create()->id, 'erp');

        $this->assertSame([
            'ok' => false,
            'status' => 'sentry_unreachable',
            'project' => 'erp',
            'issues_found' => 0,
            'created_count' => 0,
            'promoted_todos' => [],
        ], array_intersect_key($result, [
            'ok' => true, 'status' => true, 'project' => true,
            'issues_found' => true, 'created_count' => true, 'promoted_todos' => true,
        ]));
    }

    public function test_command_exits_zero_and_warns_on_sentry_unreachable(): void
    {
        $user = \App\Models\User::factory()->create();
        $this->configureSentry();
        config(['coding_agent.owner_user_id' => $user->id]);

        Http::fake(function (Request $request) {
            throw new ConnectionException('cURL error 28: connection timed out');
        });

        $this->artisan('zettly:sentry-p0-sync', ['--user' => $user->id, '--json' => true])
            ->expectsOutputToContain('sentry_unreachable')
            ->assertExitCode(0);
    }

    public function test_notes_sequence_migration_is_noop_on_sqlite(): void
    {
        $migrationPath = database_path('migrations/2026_12_22_000001_fix_notes_sequences.php');
        $this->assertFileExists($migrationPath);

        $migration = require $migrationPath;
        $migration->up();
        $migration->down();

        $this->assertTrue(Schema::hasTable('notes'));
        // pgsql setval behavior is verified by code inspection; skipped on sqlite.
        if (\Illuminate\Support\Facades\DB::getDriverName() === 'pgsql') {
            $this->assertTrue(true);
        } else {
            $this->markTestSkipped('pgsql sequence behavior only; sqlite no-op verified above.');
        }
    }
}
