<?php

/**
 * @zettly-code ZC-KENARI-ALLOWLIST-CONFIG
 * @purpose Keeps coding-agent default and fallback models aligned with the free Kenari models the gateway serves.
 * @bug-fix Delisted ids (hy4-flash, qwen3-5-397b-a17b, north-mini-code) made every coding-agent job fail with model-not-allowed.
 * @root-cause The allowlist was hand-maintained and kenari.id retired those models with no drift check.
 * @fix Point defaults and fallbacks at currently served :free models and guard them with coding-agent:verify-models.
 * @tests tests/Feature/Ai/CodingAgentVerifyModelsCommandTest.php
 */

$defaultRepositories = [
    'zettly' => [
        'name' => 'programinglive/zettly',
        'remote' => 'programinglive/zettly',
        'base' => 'main',
        'stack' => 'Laravel',
        'checks' => 'php artisan test && npm run test:js',
    ],
    'clinic' => [
        'name' => 'beautyworld_repository/clinic',
        'remote' => 'beautyworld_repository/clinic',
        'base' => 'master',
        'stack' => 'Laravel',
        'checks' => 'vendor/bin/paratest --processes=4 --runner=WrapperRunner',
    ],
    'dev-workflow' => [
        'name' => 'programinglive/dev-workflow',
        'remote' => 'programinglive/dev-workflow',
        'base' => 'main',
        'stack' => 'Node.js',
        'checks' => 'npm test',
    ],
    'central-mcp-gateway' => [
        'name' => 'programinglive/central-mcp-gateway',
        'remote' => 'programinglive/central-mcp-gateway',
        'base' => 'main',
        'stack' => 'Node.js',
        'checks' => 'npm test',
    ],
    'notification-hub' => [
        'name' => 'programinglive/notification-hub',
        'remote' => 'programinglive/notification-hub',
        'base' => 'main',
        'stack' => 'Node.js',
        'checks' => 'npm test',
    ],
];

return [
    'enabled' => (bool) env('CODING_AGENT_ENABLED', false),
    'ai_triage_enabled' => (bool) env('CODING_AGENT_AI_TRIAGE_ENABLED', false),
    'owner_user_id' => (int) env('CODING_AGENT_OWNER_USER_ID', 1),
    'owner_email' => env('CODING_AGENT_OWNER_EMAIL', 'mahatma.mahardhika@programinglive.com'),
    'repositories' => json_decode(env('CODING_AGENT_REPOSITORIES', ''), true) ?: $defaultRepositories,
    // Only models the gateway still serves with a :free tier. Refresh this list with
    // `php artisan coding-agent:verify-models` whenever kenari.id retires a model.
    'models' => json_decode(env('CODING_AGENT_MODELS', '["beam-1-0-contributor:free","glm-4-6v-flash:free","glm-4-7-flash:free","laguna-xs-2-1:free","lfm-3-1-7b:free","muse-ember-1-1:free","nemotron-3-5-lightning:free","nemotron-3-5-super-vl:free","nemotron-3-nano-omni-30b-a3b-reasoning:free","nemotron-3-ultra-550b-a55b:free","solar-mini-4-5:free"]'), true) ?: ['glm-4-7-flash:free'],
    'default_model' => env('CODING_AGENT_DEFAULT_MODEL', 'glm-4-7-flash:free'),
    'max_concurrent_jobs' => (int) env('CODING_AGENT_MAX_CONCURRENT_JOBS', 2),
    'budgets' => [
        'per_job_tokens' => (int) env('CODING_AGENT_BUDGET_PER_JOB_TOKENS', 25000),
        'per_objective_tokens' => (int) env('CODING_AGENT_BUDGET_PER_OBJECTIVE_TOKENS', 100000),
        'daily_tokens' => (int) env('CODING_AGENT_BUDGET_DAILY_TOKENS', 500000),
        'retrospective_tokens' => (int) env('CODING_AGENT_BUDGET_RETROSPECTIVE_TOKENS', 15000),
    ],
    'model_tiers' => [
        'FAST' => [
            'primary' => 'glm-4-7-flash:free',
            'fallback' => 'solar-mini-4-5:free',
        ],
        'CODING' => [
            'primary' => 'glm-4-7-flash:free',
            'fallback' => 'laguna-xs-2-1:free',
        ],
        'REASONING' => [
            'primary' => 'nemotron-3-ultra-550b-a55b:free',
            'fallback' => 'muse-ember-1-1:free',
        ],
        'REVIEW' => [
            'primary' => 'nemotron-3-ultra-550b-a55b:free',
            'fallback' => 'muse-ember-1-1:free',
        ],
    ],
    'github_token' => env('CODING_AGENT_GITHUB_TOKEN', env('GITHUB_TOKEN')),
    'kenari_api_key' => env('CODING_AGENT_KENARI_API_KEY', env('CODING_AGENT_OPENAI_API_KEY', env('OPENAI_API_KEY'))),
    'kenari_base_url' => env('CODING_AGENT_KENARI_BASE_URL', 'https://kenari.id/v1'),
];
