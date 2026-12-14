<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Throwable;

/**
 * Report coding-agent model ids that the Kenari gateway no longer serves.
 *
 * The allowlist is hand-maintained in config/coding_agent.php, app fallbacks and
 * agent_worker/executor.py. When kenari.id retires a model every coding-agent job
 * fails with a model-not-allowed error, so this command compares the configured
 * ids with the gateway catalogue and the worker allowlist.
 */
/**
 * @zettly-code ZC-KENARI-ALLOWLIST-VERIFY-COMMAND
 * @purpose Keeps coding-agent default and fallback models aligned with the free Kenari models the gateway serves.
 * @bug-fix Delisted ids (hy4-flash, qwen3-5-397b-a17b, north-mini-code) made every coding-agent job fail with model-not-allowed.
 * @root-cause The allowlist was hand-maintained and kenari.id retired those models with no drift check.
 * @fix Point defaults and fallbacks at currently served :free models and guard them with coding-agent:verify-models.
 * @tests tests/Feature/Ai/CodingAgentVerifyModelsCommandTest.php
 */
class CodingAgentVerifyModelsCommand extends Command
{
    protected $signature = 'coding-agent:verify-models
        {--json : Emit the report as JSON}';

    protected $description = 'Verify the coding-agent Kenari allowlist against the live gateway model catalogue and the worker allowlist.';

    /**
     * @zettly-code ZC-KENARI-ALLOWLIST-VERIFY-COMMAND-HANDLE
     * @purpose CodingAgentVerifyModelsCommand.php::handle keeps coding-agent model defaults on free Kenari models the gateway serves.
     * @bug-fix Delisted ids (hy4-flash, qwen3-5-397b-a17b, north-mini-code) made every coding-agent job fail with model-not-allowed.
     * @root-cause The allowlist was hand-maintained and kenari.id retired those models with no drift check.
     * @fix Use currently served :free models and guard them with coding-agent:verify-models.
     * @tests tests/Feature/Ai/CodingAgentVerifyModelsCommandTest.php
     */

    public function handle(): int
    {
        $report = [
            'checked_at' => now()->toIso8601String(),
            'config_models' => $this->configuredModels(),
            'default_model' => (string) config('coding_agent.default_model', ''),
            'tier_models' => $this->tierModels(),
            'worker_models' => $this->workerModels(),
            'stale_models' => [],
            'config_worker_mismatch' => [],
            'errors' => [],
        ];

        $served = $this->servedFreeChatModels($report);
        if ($served === null) {
            return $this->emit($report, false);
        }

        $required = array_values(array_unique(array_merge(
            $report['config_models'],
            [$report['default_model']],
            $report['tier_models'],
        )));

        $report['stale_models'] = array_values(array_diff($required, $served));
        $report['config_worker_mismatch'] = array_values(array_unique(array_merge(
            array_diff($report['config_models'], $report['worker_models']),
            array_diff($report['worker_models'], $report['config_models']),
        )));

        $ok = $report['stale_models'] === [] && $report['config_worker_mismatch'] === [];

        return $this->emit($report, $ok);
    }

    /**
     * @return array<int, string>
     */
    private function configuredModels(): array
    {
        $models = config('coding_agent.models', []);

        return is_array($models)
            ? array_values(array_filter(array_map('trim', $models), static fn ($m): bool => is_string($m) && $m !== ''))
            : [];
    }

    /**
     * @return array<int, string>
     */
    private function tierModels(): array
    {
        $tiers = config('coding_agent.model_tiers', []);
        if (! is_array($tiers)) {
            return [];
        }

        $models = [];
        foreach ($tiers as $spec) {
            if (! is_array($spec)) {
                continue;
            }
            foreach (['primary', 'fallback'] as $key) {
                if (isset($spec[$key]) && is_string($spec[$key])) {
                    $models[] = trim($spec[$key]);
                }
            }
        }

        return array_values(array_filter($models));
    }

    /**
     * Read the worker allowlist so PHP config and the Python worker cannot drift.
     *
     * @return array<int, string>
     */
    private function workerModels(): array
    {
        $path = base_path('agent_worker/executor.py');
        if (! is_file($path)) {
            return [];
        }

        $source = (string) file_get_contents($path);
        if (! preg_match('/^FREE_MODELS\s*=\s*\((.*?)\)/ms', $source, $matches)) {
            return [];
        }

        preg_match_all('/[\'"]([a-z0-9.\-]+:free)[\'"]/i', $matches[1], $ids);

        return array_values(array_unique($ids[1]));
    }

    /**
     * Fetch the gateway catalogue and return the free chat model ids.
     *
     * @param  array<string, mixed>  $report
     * @return array<int, string>|null Null when the gateway could not be read.
     */
    private function servedFreeChatModels(array &$report): ?array
    {
        $baseUrl = rtrim((string) config('coding_agent.kenari_base_url', 'https://kenari.id/v1'), '/');

        try {
            $response = Http::acceptJson()->timeout(20)->get($baseUrl.'/models');
        } catch (Throwable $exception) {
            $report['errors'][] = 'Gateway request failed: '.$exception->getMessage();

            return null;
        }

        if (! $response->successful()) {
            $report['errors'][] = 'Gateway responded with HTTP '.$response->status();

            return null;
        }

        $data = $response->json('data');
        if (! is_array($data)) {
            $report['errors'][] = 'Gateway response has no data array.';

            return null;
        }

        $served = [];
        foreach ($data as $model) {
            if (! is_array($model) || ! isset($model['id']) || ! is_string($model['id'])) {
                continue;
            }
            $endpoints = is_array($model['endpoints'] ?? null) ? $model['endpoints'] : [];
            $free = (bool) ($model['pricing']['free'] ?? false);
            if ($free && in_array('chat', $endpoints, true)) {
                $served[] = $model['id'];
            }
        }

        return array_values(array_unique($served));
    }

    /**
     * @param  array<string, mixed>  $report
     */
    /**
     * @zettly-code ZC-KENARI-ALLOWLIST-VERIFY-COMMAND-EMIT
     * @purpose CodingAgentVerifyModelsCommand.php::emit keeps coding-agent model defaults on free Kenari models the gateway serves.
     * @bug-fix Delisted ids (hy4-flash, qwen3-5-397b-a17b, north-mini-code) made every coding-agent job fail with model-not-allowed.
     * @root-cause The allowlist was hand-maintained and kenari.id retired those models with no drift check.
     * @fix Use currently served :free models and guard them with coding-agent:verify-models.
     * @tests tests/Feature/Ai/CodingAgentVerifyModelsCommandTest.php
     */
    private function emit(array $report, bool $ok): int
    {
        if ($this->option('json')) {
            $this->line((string) json_encode($report + ['ok' => $ok], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        } else {
            $this->line('Configured models: '.count($report['config_models']));
            $this->line('Default model: '.$report['default_model']);
            if ($report['errors'] !== []) {
                foreach ($report['errors'] as $error) {
                    $this->error($error);
                }
            }
            foreach ($report['stale_models'] as $model) {
                $this->warn('Not served as a free chat model: '.$model);
            }
            foreach ($report['config_worker_mismatch'] as $model) {
                $this->warn('Config/worker allowlist mismatch: '.$model);
            }
            $this->line($ok ? 'Allowlist matches the gateway and the worker.' : 'Allowlist needs attention.');
        }

        return $ok ? self::SUCCESS : self::FAILURE;
    }
}
