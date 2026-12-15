<?php

namespace Tests\Feature\Ai;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CodingAgentVerifyModelsCommandTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config()->set('coding_agent.kenari_base_url', 'https://kenari.id/v1');
    }

    public function test_config_worker_and_tier_allowlists_agree_and_are_free(): void
    {
        $models = config('coding_agent.models');
        $default = config('coding_agent.default_model');

        $this->assertIsArray($models);
        $this->assertNotEmpty($models);

        foreach ($models as $model) {
            $this->assertStringEndsWith(':free', $model, "Configured model {$model} is not a :free model.");
        }

        $this->assertContains($default, $models, 'coding_agent.default_model must be part of coding_agent.models.');

        foreach (config('coding_agent.model_tiers') as $tier => $spec) {
            $this->assertContains($spec['primary'], $models, "Tier {$tier} primary is not in the allowlist.");
            $this->assertContains($spec['fallback'], $models, "Tier {$tier} fallback is not in the allowlist.");
        }

        $worker = $this->workerModels();
        $this->assertNotEmpty($worker, 'agent_worker/executor.py FREE_MODELS could not be read.');
        sort($models);
        sort($worker);
        $this->assertSame($models, $worker, 'PHP config and the Python worker allowlist have drifted apart.');
    }

    public function test_command_succeeds_when_the_gateway_serves_every_configured_model(): void
    {
        Http::fake(['kenari.id/v1/models' => Http::response(['data' => $this->gatewayPayload()])]);

        $this->artisan('coding-agent:verify-models', ['--json' => true])
            ->assertExitCode(0);

        Http::assertSent(fn ($request) => $request->url() === 'https://kenari.id/v1/models');
    }

    public function test_command_reports_models_the_gateway_no_longer_serves(): void
    {
        $models = config('coding_agent.models');
        $retired = $models[0];
        $payload = array_values(array_filter(
            $this->gatewayPayload(),
            fn (array $model): bool => $model['id'] !== $retired,
        ));

        Http::fake(['kenari.id/v1/models' => Http::response(['data' => $payload])]);

        $this->artisan('coding-agent:verify-models', ['--json' => true])
            ->expectsOutputToContain($retired)
            ->assertExitCode(1);
    }

    public function test_command_fails_when_the_gateway_cannot_be_read(): void
    {
        Http::fake(['kenari.id/v1/models' => Http::response('upstream error', 502)]);

        $this->artisan('coding-agent:verify-models', ['--json' => true])
            ->expectsOutputToContain('HTTP 502')
            ->assertExitCode(1);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function gatewayPayload(): array
    {
        return array_map(
            fn (string $model): array => [
                'id' => $model,
                'endpoints' => ['chat'],
                'pricing' => ['free' => true],
            ],
            config('coding_agent.models'),
        );
    }

    /**
     * @return array<int, string>
     */
    private function workerModels(): array
    {
        $source = (string) file_get_contents(base_path('agent_worker/executor.py'));
        $this->assertMatchesRegularExpression('/^FREE_MODELS\s*=\s*\((.*?)\)/ms', $source, 'FREE_MODELS tuple not found.');
        preg_match('/^FREE_MODELS\s*=\s*\((.*?)\)/ms', $source, $matches);
        preg_match_all('/[\'"]([a-z0-9.\-]+:free)[\'"]/i', $matches[1], $ids);

        return array_values(array_unique($ids[1]));
    }
}
