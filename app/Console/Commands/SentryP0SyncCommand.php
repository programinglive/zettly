<?php

namespace App\Console\Commands;

use App\Services\Sentry\SentryP0AutoSyncService;
use Illuminate\Console\Command;

/**
 * @zettly-code ZC-ZETTLY-SENTRY-P0-CMD-001
 *
 * @purpose Artisan CLI command (zettly:sentry-p0-sync) to poll Sentry for unresolved erp.beautyworld.co.id issues and promote them to live P0 Todos committed to Today (#1 Priority).
 */
class SentryP0SyncCommand extends Command
{
    protected $signature = 'zettly:sentry-p0-sync
        {--user= : Target owner user ID}
        {--project=erp : Sentry project slug to enforce as P0 priority}
        {--json : Output machine-readable JSON}';

    protected $description = 'Automatically poll unresolved Sentry issues for erp.beautyworld.co.id (project:erp) and promote them to live P0 Todos committed to Today (#1 Priority).';

    /**
     * @zettly-code ZC-ZETTLY-SENTRY-P0-79
     * @purpose Treat sentry_unreachable as transient: warn and exit SUCCESS so the next scheduled run retries.
     * @bug-fix TODOAPP-79 failed sync runs reported as hard failures.
     * @root-cause Command had no transient unreachable branch, so network failures surfaced as hard failures.
     * @fix Warn and return SUCCESS on sentry_unreachable so the next scheduled run retries.
     */
    public function handle(SentryP0AutoSyncService $service): int
    {
        $userId = $this->option('user') ? (int) $this->option('user') : null;
        $project = trim((string) ($this->option('project') ?: 'erp'));

        $result = $service->syncErpIssues($userId, $project);

        if (($result['status'] ?? null) === 'sentry_unreachable') {
            $this->warn('Sentry P0 Auto-Sync: Sentry unreachable (transient); next scheduled run will retry.');

            if ($this->option('json')) {
                $this->line((string) json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
            }

            return self::SUCCESS;
        }

        if ($this->option('json')) {
            $this->line((string) json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        } else {
            $this->info(sprintf(
                'Sentry P0 Auto-Sync [%s]: status=%s issues_found=%d created=%d',
                $result['project'],
                $result['status'],
                $result['issues_found'],
                $result['created_count']
            ));
        }

        return self::SUCCESS;
    }
}
