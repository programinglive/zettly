<?php

namespace App\Http\Controllers\Api;

use App\Domain\Priority\DependencyGraph;
use App\Models\CodingAgentJob;
use App\Services\AgentSessionIngestor;
use App\Services\AiOrganization\AiCtoOrchestratorService;
use App\Support\CodingAgentRoleRegistry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * @zettly-code ZC-KENARI-ALLOWLIST-WORKER-CONTROLLER
 * @purpose Keeps coding-agent default and fallback models aligned with the free Kenari models the gateway serves.
 * @bug-fix Delisted ids (hy4-flash, qwen3-5-397b-a17b, north-mini-code) made every coding-agent job fail with model-not-allowed.
 * @root-cause The allowlist was hand-maintained and kenari.id retired those models with no drift check.
 * @fix Point defaults and fallbacks at currently served :free models and guard them with coding-agent:verify-models.
 * @tests tests/Feature/Ai/CodingAgentVerifyModelsCommandTest.php
 */
class CodingAgentWorkerController
{
    private const LEASE_SECONDS = 120;

    /**
     * @zettly-code ZC-KENARI-ALLOWLIST-WORKER-CONTROLLER-CLAIM
     * @purpose CodingAgentWorkerController.php::claim keeps coding-agent model defaults on free Kenari models the gateway serves.
     * @bug-fix Delisted ids (hy4-flash, qwen3-5-397b-a17b, north-mini-code) made every coding-agent job fail with model-not-allowed.
     * @root-cause The allowlist was hand-maintained and kenari.id retired those models with no drift check.
     * @fix Use currently served :free models and guard them with coding-agent:verify-models.
     * @tests tests/Feature/Ai/CodingAgentVerifyModelsCommandTest.php
     */

    public function claim(Request $request): JsonResponse
    {
        $claim = DB::transaction(function () use ($request): ?array {
            $allowedModels = config('coding_agent.models', []);
            $defaultModel = config('coding_agent.default_model', 'glm-4-7-flash:free');
            $maxConcurrent = max(1, (int) config('coding_agent.max_concurrent_jobs', 2));
            $userId = (int) $request->user()->id;

            // Enforce configurable daily token budget before claiming new work
            $dailyBudget = (int) config('coding_agent.budgets.daily_tokens', 500000);
            $todayJobs = CodingAgentJob::query()
                ->where('user_id', $userId)
                ->where('updated_at', '>=', now()->startOfDay())
                ->get(['artifact_output']);
            $dailyTokensUsed = 0;
            foreach ($todayJobs as $tj) {
                $art = is_array($tj->artifact_output) ? $tj->artifact_output : [];
                $dailyTokensUsed += (int) ($art['telemetry']['total_tokens'] ?? 0);
            }
            if ($dailyBudget > 0 && $dailyTokensUsed >= $dailyBudget) {
                return null;
            }

            // Inspect currently active (non-expired running) jobs to enforce concurrency slots and file-overlap isolation
            $activeRunning = CodingAgentJob::query()
                ->where('user_id', $userId)
                ->where('status', 'running')
                ->where('leased_until', '>', now())
                ->lockForUpdate()
                ->get();

            if ($activeRunning->count() >= $maxConcurrent) {
                return null;
            }

            $activeExpectedFiles = [];
            $usedSlots = [];
            foreach ($activeRunning as $runningJob) {
                if ($runningJob->worktree_slot) {
                    $usedSlots[] = $runningJob->worktree_slot;
                }
                if (is_array($runningJob->expected_files)) {
                    foreach ($runningJob->expected_files as $f) {
                        $activeExpectedFiles[] = ltrim(str_replace('\\', '/', (string) $f), '/');
                    }
                }
            }

            $blockedTodoIds = array_keys((new DependencyGraph($userId))->blockedIds());
            $skippedIds = [];

            // A job created before the free allowlist changed can still be
            // queued with a paid model. Fail it here instead of handing it to
            // the worker, so no paid model can ever start.
            // Jobs whose Todo is blocked by unresolved dependencies or file overlap are skipped
            // (left queued) so they resume automatically once unblocked.
            for ($attempt = 0; $attempt < 15; $attempt++) {
                $job = CodingAgentJob::query()->where('user_id', $userId)
                    ->when($blockedTodoIds !== [], fn ($q) => $q->whereNotIn('todo_id', $blockedTodoIds))
                    ->when($skippedIds !== [], fn ($q) => $q->whereNotIn('id', $skippedIds))
                    ->where(function ($query) {
                        $query->where('status', 'queued')
                            ->orWhere(function ($expired) {
                                $expired->where('status', 'running')->where('leased_until', '<', now());
                            });
                    })->orderBy('id')->lockForUpdate()->first();

                if (! $job) {
                    return null;
                }

                // Parallel execution eligibility check: if another active job has overlapping expected_files, skip this job for now
                $candidateFiles = is_array($job->expected_files)
                    ? array_map(fn ($f) => ltrim(str_replace('\\', '/', (string) $f), '/'), $job->expected_files)
                    : [];
                if ($activeExpectedFiles !== [] && $candidateFiles !== [] && array_intersect($activeExpectedFiles, $candidateFiles) !== []) {
                    $skippedIds[] = $job->id;

                    continue;
                }

                $model = $job->model ?? $defaultModel;
                if ($allowedModels && ! in_array($model, $allowedModels, true)) {
                    $job->update([
                        'status' => 'failed',
                        'test_summary' => "Model {$model} is not in the free allowlist; the job was not started.",
                        'lease_token_hash' => null,
                        'leased_until' => null,
                    ]);

                    continue;
                }

                $role = $job->role ?? 'developer';
                $roleProfile = CodingAgentRoleRegistry::find($role);
                $fallbackModel = $roleProfile['model_policy']['fallback'] ?? 'glm-4-7-flash:free';

                $slotIndex = 1;
                while (in_array("slot-{$slotIndex}", $usedSlots, true)) {
                    $slotIndex++;
                }
                $worktreeSlot = $job->worktree_slot ?: "slot-{$slotIndex}";
                $worktreeName = $job->workflow_task_id
                    ? "wf-{$job->workflow_task_id}-{$role}-{$job->id}"
                    : "job-{$job->id}-{$role}";

                $leaseToken = Str::random(64);
                $job->update([
                    'status' => 'running',
                    'worktree_slot' => $worktreeSlot,
                    'lease_token_hash' => hash('sha256', $leaseToken),
                    'leased_until' => now()->addSeconds(self::LEASE_SECONDS),
                    'last_heartbeat_at' => now(),
                ]);

                return [
                    'id' => $job->id,
                    'repository' => $job->repository,
                    'role' => $role,
                    'routing_profile' => $job->routing_profile ?? 'STANDARD',
                    'mode' => $job->execution_mode ?? 'code_write',
                    'instruction' => $job->instruction,
                    'model' => $model,
                    'fallback_model' => $fallbackModel,
                    'worktree_slot' => $worktreeSlot,
                    'worktree_name' => $worktreeName,
                    'expected_files' => $candidateFiles,
                    'token_budget' => $job->token_budget ?? (int) config('coding_agent.budgets.per_job_tokens', 25000),
                    'branch' => $job->branch,
                    'commit_sha' => $job->commit_sha,
                    'pr_url' => $job->pr_url,
                    'lease_token' => $leaseToken,
                    'leased_until' => $job->leased_until->toIso8601String(),
                ];
            }

            return null;
        });

        return $claim ? response()->json(['data' => $claim]) : response()->json(null, 204);
    }

    public function heartbeat(Request $request, CodingAgentJob $job): JsonResponse
    {
        $data = $request->validate(['lease_token' => ['required', 'string']]);
        $job = $this->leasedJob($request, $job, $data['lease_token']);
        $job->update([
            'last_heartbeat_at' => now(),
            'leased_until' => now()->addSeconds(self::LEASE_SECONDS),
        ]);

        return response()->json(['success' => true]);
    }

    public function event(Request $request, CodingAgentJob $job): JsonResponse
    {
        $data = $request->validate([
            'lease_token' => ['required', 'string'],
            'event_key' => ['required', 'string', 'max:64'],
            'kind' => ['required', 'string', 'max:40'],
            'detail' => ['nullable', 'string', 'max:20000'],
            'occurred_at' => ['required', 'date'],
        ]);
        $job = $this->leasedJob($request, $job, $data['lease_token']);
        $job->events()->firstOrCreate(
            ['event_key' => $data['event_key']],
            [
                'kind' => $data['kind'],
                'detail' => isset($data['detail']) ? AgentSessionIngestor::redact($data['detail'], 2000) : null,
                'occurred_at' => $data['occurred_at'],
            ]
        );

        return response()->json(['success' => true]);
    }

    public function instructions(Request $request, CodingAgentJob $job): JsonResponse
    {
        $data = $request->validate([
            'lease_token' => ['required', 'string'],
            'after_id' => ['sometimes', 'integer', 'min:0'],
        ]);
        $job = $this->leasedJob($request, $job, $data['lease_token']);
        $instructions = $job->events()->where('kind', 'instruction')
            ->where('id', '>', $data['after_id'] ?? 0)
            ->orderBy('id')->limit(50)->get(['id', 'detail', 'occurred_at']);

        return response()->json(['data' => $instructions]);
    }

    public function result(Request $request, CodingAgentJob $job, AiCtoOrchestratorService $orchestrator): JsonResponse
    {
        $job = $this->leasedJob($request, $job, (string) $request->input('lease_token', ''));
        $isReadOnlyRole = in_array($job->execution_mode, ['read_only', 'review'], true);

        $data = $request->validate([
            'lease_token' => ['required', 'string'],
            'branch' => ['required', 'string', 'max:191'],
            'commit_sha' => $isReadOnlyRole
                ? ['nullable', 'string', 'regex:/\A(?:[0-9a-f]{40}|[0-9a-f]{64})\z/']
                : ['required', 'string', 'regex:/\A(?:[0-9a-f]{40}|[0-9a-f]{64})\z/'],
            'pr_url' => ['nullable', 'url', 'max:2048'],
            'test_summary' => ['required', 'string', 'max:2000'],
            'tests_passed' => ['required', 'boolean'],
            'target_environment' => ['required', 'string', 'in:development,staging,production'],
            'changed_files' => ['sometimes', 'array'],
            'changed_files.*' => ['string', 'max:500'],
            'diff_text' => ['sometimes', 'nullable', 'string', 'max:25000'],
            'telemetry' => ['sometimes', 'nullable', 'array'],
            'output_summary' => ['sometimes', 'nullable', 'string', 'max:4000'],
            'qa_verdict' => ['sometimes', 'string', 'in:passed,failed'],
            'security_verdict' => ['sometimes', 'string', 'in:passed,failed'],
            'review_verdict' => ['sometimes', 'string', 'in:approved,rejected'],
        ]);

        unset($data['lease_token']);
        $data['test_summary'] = AgentSessionIngestor::redact($data['test_summary'], 2000);
        if (isset($data['output_summary'])) {
            $data['output_summary'] = AgentSessionIngestor::redact($data['output_summary'], 2000);
        }

        if ($job->workflow_task_id !== null) {
            $orchestrator->completeRoleJob($job, $data);

            return response()->json(['success' => true]);
        }

        $job->update([
            'branch' => $data['branch'],
            'commit_sha' => $data['commit_sha'] ?? $job->commit_sha,
            'pr_url' => $data['pr_url'] ?? $job->pr_url,
            'test_summary' => $data['test_summary'],
            'tests_passed' => $data['tests_passed'],
            'target_environment' => $data['target_environment'],
            'artifact_output' => $data,
            'status' => $data['tests_passed'] ? 'review' : 'failed',
            'lease_token_hash' => null,
            'leased_until' => null,
        ]);

        return response()->json(['success' => true]);
    }

    public function fail(Request $request, CodingAgentJob $job, AiCtoOrchestratorService $orchestrator): JsonResponse
    {
        $data = $request->validate([
            'lease_token' => ['required', 'string'],
            'summary' => ['required', 'string', 'max:2000'],
        ]);
        $job = $this->leasedJob($request, $job, $data['lease_token']);
        $redacted = AgentSessionIngestor::redact($data['summary'], 2000);

        if ($job->workflow_task_id !== null) {
            $orchestrator->failRoleJob($job, $redacted);

            return response()->json(['success' => true]);
        }

        $job->update([
            'status' => 'failed',
            'test_summary' => $redacted,
            'tests_passed' => false,
            'lease_token_hash' => null,
            'leased_until' => null,
        ]);

        return response()->json(['success' => true]);
    }

    private function leasedJob(Request $request, CodingAgentJob $job, string $leaseToken): CodingAgentJob
    {
        $job = CodingAgentJob::query()->whereKey($job->id)
            ->where('user_id', $request->user()->id)->firstOrFail();
        abort_unless(
            $job->status === 'running'
                && $job->leased_until?->isFuture()
                && is_string($job->lease_token_hash)
                && hash_equals($job->lease_token_hash, hash('sha256', $leaseToken)),
            409,
            'The job lease is no longer valid.'
        );

        return $job;
    }
}
