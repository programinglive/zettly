<?php

/**
 * @zettly-code ZC-ZETTLY-SERVICES-CFG-001
 *
 * @purpose Third-party service credentials configuration including GitHub and Sentry API tokens for automated P0 issue ingestion.
 */
return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'graph' => [
        // SyncGraphEvent posts to this service on every todo write. When the
        // service is not running, the switch must be reachable so the operator
        // can stop the job instead of letting it throw and retry into
        // failed_jobs. A missing key made GRAPH_SERVICE_ENABLED a no-op.
        'enabled' => (bool) env('GRAPH_SERVICE_ENABLED', true),
        'url' => env('GRAPH_SERVICE_URL', 'http://localhost:3001'),
        'api_url' => env('GRAPH_API_URL'),
        'ws_url' => env('GRAPH_WS_URL'),
    ],

    'github' => [
        'token' => env('CODING_AGENT_GITHUB_TOKEN', env('GITHUB_TOKEN')),
        'webhook_secret' => env('GITHUB_WEBHOOK_SECRET'),
    ],

    'sentry' => [
        'token' => env('SENTRY_ACCESS_TOKEN', env('SENTRY_TOKEN')),
        'org' => env('SENTRY_ORG', 'programinglive'),
        'host' => env('SENTRY_HOST', 'https://sentry.io'),
    ],

    'devworkflow_monitor' => [
        'url' => env('DEVWF_MONITOR_URL', 'http://100.77.138.14:3100'),
        'token' => env('DEVWF_MONITOR_TOKEN', ''),
    ],

    'waha' => [
        'enabled' => (bool) env('WAHA_ENABLED', false),
        'base_url' => env('WAHA_BASE_URL', 'http://127.0.0.1:3030'),
        'api_key' => env('WAHA_API_KEY', ''),
        'session' => env('WAHA_SESSION', 'default'),
        'notify_chat_id' => env('WAHA_NOTIFY_CHAT_ID', ''),
        'require_opt_in' => (bool) env('WAHA_REQUIRE_OPT_IN', true),
        'opt_in_chat_ids' => env('WAHA_OPT_IN_CHAT_IDS', ''),
        'timeout_seconds' => (int) env('WAHA_TIMEOUT_SECONDS', 5),
        'jitter_min_seconds' => (int) env('WAHA_JITTER_MIN_SECONDS', 7),
        'jitter_max_seconds' => (int) env('WAHA_JITTER_MAX_SECONDS', 18),
        'typing_enabled' => (bool) env('WAHA_TYPING_ENABLED', true),
        'typing_min_seconds' => (int) env('WAHA_TYPING_MIN_SECONDS', 1),
        'typing_max_seconds' => (int) env('WAHA_TYPING_MAX_SECONDS', 3),
        'batch_size' => (int) env('WAHA_BATCH_SIZE', 20),
        'batch_cooldown_min_seconds' => (int) env('WAHA_BATCH_COOLDOWN_MIN_SECONDS', 180),
        'batch_cooldown_max_seconds' => (int) env('WAHA_BATCH_COOLDOWN_MAX_SECONDS', 300),
        'per_recipient_interval_seconds' => (int) env('WAHA_PER_RECIPIENT_INTERVAL_SECONDS', 60),
        'min_interval_seconds' => (int) env('WAHA_MIN_INTERVAL_SECONDS', 15),
        'rate_limit_per_minute' => (int) env('WAHA_RATE_LIMIT_PER_MINUTE', 3),
        'rate_limit_per_hour' => (int) env('WAHA_RATE_LIMIT_PER_HOUR', 15),
        'rate_limit_per_day' => (int) env('WAHA_RATE_LIMIT_PER_DAY', 50),
    ],

];
