# Coding Agent Control Plane

This pilot lets the configured, verified owner create and review coding jobs from Zettly on a phone. Each job belongs to an existing personal Todo. A separate worker host polls the API (no host is provisioned while the pilot is paused; see Current status) and reports progress. Zettly records approval for an exact repository, target environment, and Git commit SHA; it does not start a release pipeline.

## Configuration

The feature is off by default. Set `CODING_AGENT_ENABLED=true`, `CODING_AGENT_OWNER_USER_ID` to the existing Zettly user's numeric ID, and `CODING_AGENT_OWNER_EMAIL=mahatma.mahardhika@programinglive.com` only after the worker pilot is verified. Set `CODING_AGENT_REPOSITORIES` to a JSON object mapping stable keys to approved repository metadata (or shorthand remote strings), for example:

```json
{
  "zettly": {
    "name": "programinglive/zettly",
    "remote": "programinglive/zettly",
    "base": "main",
    "stack": "Laravel",
    "checks": "php artisan test && npm run test:js"
  }
}
```

Verify the resulting Laravel config before enabling (`App\Support\CodingAgentRepositoryRegistry`). The browser accepts only keys in this allowlist, and `/agent/setup` displays the full registered Project & Repository Registry.

The configured owner can open `/agent/setup` while jobs are disabled and issue a dedicated Sanctum token with the **exact** `coding-agent:worker` ability. A normal `*` token is rejected by the worker middleware. A newly issued token revokes the previous worker token and appears only once; store it in the worker host's secret manager, never in a repository or chat. The owner must keep a verified email. Only the configured owner ID and email can open `/agent/jobs` or `/agent/setup`; another super administrator is denied.

## Browser workflow (Consolidated Engineering Hub)

1. Open `/agent/jobs` in the Zettly PWA (or click **Dispatch to Coding Agent** directly on any personal Todo page `/todos/{id}`, which links to `/agent/jobs?todo_id={id}`).
2. When a Todo is selected, Zettly automatically matches its `proyek:*` tag to the registered repository and allows one-click loading of the Todo's description, checklist items (Definition of Done), and repository verification command (`checks`) into the agent specification. The browser keeps a `client_request_id` across retries so a dropped connection cannot create the same job twice.
3. `/agent/jobs` also surfaces the **14-Day Engineering Recap** (`Today`, `This Week`, `This Month`, `All Completed` in `Asia/Jakarta` timezone, 14-day bar strip, and per-repository breakdown), **Active AI Coding Sessions**, and **Engineering Pipeline stage filters** (`All`, `Queued`, `Running`, `Needs Input`, `Review / PR Ready`, `Completed`, `Failed / Cancelled`).
2. The job page shows persisted status, worker heartbeat, recent activity, and controls to pause, resume, cancel, or send a follow-up instruction. Offline actions are disabled; reloading reads the saved state.
3. The worker submits a branch, commit SHA, test summary, and target environment. Approval is available only for a reviewed artifact with passing tests. Approval stores the exact SHA and marks the job `release_pending`.
4. A future repository-specific CI adapter must independently verify that the recorded approval still matches the repository, environment, and SHA before any release. No route in this pilot deploys code or edits a production server.

## Worker API

All routes below require `Authorization: Bearer <dedicated-worker-token>` and `CODING_AGENT_ENABLED=true`. The worker claims jobs through outbound HTTPS polling; Zettly does not connect to the VM.

| Method | Path | Purpose |
| --- | --- | --- |
| POST | `/api/v1/coding-agent/claim` | Claim one queued or expired running job; returns ID, repository key, instruction, lease token, and lease expiry. Returns HTTP 204 when empty. |
| POST | `/api/v1/coding-agent/jobs/{id}/heartbeat` | Renew a valid lease with `lease_token`. |
| POST | `/api/v1/coding-agent/jobs/{id}/instructions` | Read at most 50 follow-up instructions after an event ID. Send `lease_token` and optional `after_id` in the JSON body. |
| POST | `/api/v1/coding-agent/jobs/{id}/events` | Append `event_key`, `kind`, `detail`, `occurred_at`, and `lease_token`. Repeating an event key is idempotent. Detail is redacted and bounded before storage. |
| POST | `/api/v1/coding-agent/jobs/{id}/result` | Submit `lease_token`, `branch`, `commit_sha`, `pr_url` (optional), `test_summary`, `tests_passed`, and `target_environment`. A passing result enters review; a failing result enters failed. |
| POST | `/api/v1/coding-agent/jobs/{id}/fail` | Mark a leased job failed with `lease_token` and a bounded `summary` when no commit exists. |

Lease tokens expire after 120 seconds and are stored only as hashes. The worker must stop work if a heartbeat or instruction request returns HTTP 409, such as when the owner pauses or cancels the job or another worker reclaims an expired lease. The worker cannot approve a release. A browser session and a generic CLI token cannot use these routes.

The worker should perform all code changes on a branch, run local tests, use Conventional Commits, and submit changes through the repository's CI/CD workflow. Read-only production diagnostics and the existing approved operational commands remain separate from code changes.

## Current status: pilot paused (since 2026-12-10)

The coding-agent pilot is **paused** while the owner redesigns the automated-development concept. No worker host is provisioned:

- The GCE pilot VM `zettly-coding-agent-1` (and its disk) in `phrasal-ground-377312` was **permanently deleted** on 2026-12-10, together with the idle `zettly-agent-nat` Cloud NAT and `zettly-agent-router`. It had been `TERMINATED` since 2026-11-29. Do not reference it as a live host. The deletion is recorded in `central-mcp-gateway` (`src/knowledge/instances.yaml`) and `bw-server-grooming` (`docs/MIGRASI-BW-TOOLS-PHRASAL-GROUND-2026-12-10.md`).
- `CODING_AGENT_ENABLED` stays `false`. The control plane (`/agent/jobs`, `/agent/setup`, worker API) and the `agent_worker/` source remain in the repository so a future concept can reuse them.
- `.github/workflows/coding-agent-worker.yml` now only runs the worker unit tests on pull requests that touch the worker or its API. The tag-triggered release and the VM deploy job were removed; restore them from git history (before 2026-12-10) and point them at the new host when a new execution model is chosen.
- All remaining GCP resources that served the deleted VM in `phrasal-ground-377312` were also deleted on 2026-12-10: `zettly-agent-vpc`, `zettly-agent-subnet`, `zettly-agent-allow-iap-ssh`, the `zettly-agent-github` Workload Identity pool, the `zettlyAgentReleaseDeployer` custom IAM role (and binding), the `zettly-agent-deployer` and `zettly-coding-agent` service accounts, and the three `zettly-agent-*` Secret Manager secrets (`zettly-agent-worker-token`, `zettly-agent-github-token`, `zettly-agent-openai-api-key`). Zero `zettly-agent-*` resources remain active in GCP.

Before resuming: provision a worker host, issue a new worker token from `/agent/setup`, run a disposable competing-claim test and an end-to-end phone smoke test, verify the exact-SHA review flow, and only then set `CODING_AGENT_ENABLED=true`.

The worker itself runs OpenCode against the Kenari.ID provider using free models only. `CODING_AGENT_MODELS` lists free Kenari model IDs and the worker rejects any job model outside that free allowlist. The release bootstrap retires Codex on the worker host and installs the Antigravity CLI (`agy`) for manual coding.
