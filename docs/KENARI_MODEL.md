# Kenari.id Free Models

Coding agent jobs are executed through the Kenari.id API (OpenAI-compatible endpoint at `https://kenari.id/v1`). Only free-tier chat models (`:free` suffix) may be used; paid models are rejected before any request is sent.

## Supported Models (verified 15 Dec 2026)

| Model ID | Context | Notes |
| --- | --- | --- |
| `glm-4-7-flash:free` | 200k | Default model, CODING and FAST primary; reasoning |
| `nemotron-3-ultra-550b-a55b:free` | 1M | REASONING and REVIEW primary; reasoning effort options |
| `muse-ember-1-1:free` | 1M | REASONING and REVIEW fallback; reasoning effort options |
| `solar-mini-4-5:free` | 524k | FAST fallback; reasoning effort options |
| `laguna-xs-2-1:free` | 262k | CODING fallback; reasoning |
| `beam-1-0-contributor:free` | 1M | reasoning |
| `glm-4-6v-flash:free` | 128k | vision input |
| `lfm-3-1-7b:free` | 262k | small model |
| `nemotron-3-5-lightning:free` | 1M | reasoning |
| `nemotron-3-5-super-vl:free` | 1M | vision input |
| `nemotron-3-nano-omni-30b-a3b-reasoning:free` | 256k | multimodal input |

## Configuration

- Config source: `config/coding_agent.php`
  - `models` — allowed model IDs (override with env `CODING_AGENT_MODELS`)
  - `default_model` — used when a job does not specify a model (override with env `CODING_AGENT_DEFAULT_MODEL`)
  - `model_tiers` — FAST, CODING, REASONING and REVIEW primary/fallback pairs; every entry must also appear in `models`
- Worker: `agent_worker/bootstrap.sh` writes the OpenCode provider config (`model` and the `kenari` provider model map) and `agent_worker/executor.py` keeps `FREE_MODELS` and `DEFAULT_MODEL`. Both must match `config/coding_agent.php`.
- Model selection is validated on job creation and again by `KenariClient`: a submitted model must be in `config('coding_agent.models')` and end with `:free`.

## Checking the allowlist against the gateway

Kenari retires models regularly. When it does, coding agent jobs fail with a model-not-allowed error until the allowlist is refreshed.

```bash
php artisan coding-agent:verify-models
php artisan coding-agent:verify-models --json
```

The command fetches `{kenari_base_url}/models` and exits non-zero when:

- a configured model (allowlist, default or tier) is not served as a free `chat` model;
- `config/coding_agent.php` and `agent_worker/executor.py` `FREE_MODELS` disagree;
- the gateway cannot be read.

When a model disappears, pick replacements from `/v1/models` (`pricing.free = true`, `endpoints` contains `chat`), update `config/coding_agent.php`, `agent_worker/bootstrap.sh`, `agent_worker/executor.py`, `.env.example` and any production env overrides (`CODING_AGENT_MODELS`, `CODING_AGENT_DEFAULT_MODEL`), then rerun the command.

## Notes

- All listed models carry the `:free` suffix — no per-token billing, but subject to Kenari rate limits.
- The local OpenCode catalog (`kenari-catalog-sync.cjs`) is a separate artifact; it does not change the Zettly allowlist.
