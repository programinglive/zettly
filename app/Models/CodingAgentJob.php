<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @zettly-code ZC-KENARI-ALLOWLIST-JOB-MODEL
 * @purpose Keeps coding-agent default and fallback models aligned with the free Kenari models the gateway serves.
 * @bug-fix Delisted ids (hy4-flash, qwen3-5-397b-a17b, north-mini-code) made every coding-agent job fail with model-not-allowed.
 * @root-cause The allowlist was hand-maintained and kenari.id retired those models with no drift check.
 * @fix Point defaults and fallbacks at currently served :free models and guard them with coding-agent:verify-models.
 * @tests tests/Feature/Ai/CodingAgentVerifyModelsCommandTest.php
 */
class CodingAgentJob extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'todo_id', 'workflow_task_id', 'parent_job_id', 'handoff_from_job_id',
        'repository', 'role', 'execution_mode', 'routing_profile', 'instruction', 'model',
        'client_request_id', 'status', 'lease_token_hash', 'leased_until',
        'last_heartbeat_at', 'branch', 'commit_sha', 'pr_url', 'test_summary',
        'tests_passed', 'target_environment', 'artifact_output',
        'reversibility_classification', 'risk_level', 'reversibility_assessment',
        'delivery_stage', 'merge_sha', 'release_tag', 'artifact_digest',
        'production_revision', 'delivery_state',
        'expected_files', 'worktree_slot', 'integration_status', 'token_budget',
    ];

    protected $hidden = ['lease_token_hash'];

    /**
     * @zettly-code ZC-KENARI-ALLOWLIST-JOB-MODEL-BOOTED
     * @purpose CodingAgentJob.php::booted keeps coding-agent model defaults on free Kenari models the gateway serves.
     * @bug-fix Delisted ids (hy4-flash, qwen3-5-397b-a17b, north-mini-code) made every coding-agent job fail with model-not-allowed.
     * @root-cause The allowlist was hand-maintained and kenari.id retired those models with no drift check.
     * @fix Use currently served :free models and guard them with coding-agent:verify-models.
     * @tests tests/Feature/Ai/CodingAgentVerifyModelsCommandTest.php
     */

    protected static function booted(): void
    {
        static::creating(function (self $job): void {
            if (empty($job->model)) {
                $job->model = config('coding_agent.default_model', 'glm-4-7-flash:free');
            }
            if (empty($job->role)) {
                $job->role = 'developer';
            }
            if (empty($job->execution_mode)) {
                $job->execution_mode = 'code_write';
            }
            if (empty($job->routing_profile)) {
                $job->routing_profile = 'STANDARD';
            }
        });
    }

    protected function casts(): array
    {
        return [
            'leased_until' => 'datetime',
            'last_heartbeat_at' => 'datetime',
            'tests_passed' => 'boolean',
            'artifact_output' => 'array',
            'reversibility_assessment' => 'array',
            'delivery_state' => 'array',
            'expected_files' => 'array',
            'token_budget' => 'integer',
        ];
    }

    public function todo(): BelongsTo
    {
        return $this->belongsTo(Todo::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(CodingAgentJobEvent::class, 'coding_agent_job_id');
    }

    public function approvals(): HasMany
    {
        return $this->hasMany(CodingAgentApproval::class, 'coding_agent_job_id');
    }

    public function hasCurrentApproval(): bool
    {
        if (! $this->commit_sha || ! $this->target_environment) {
            return false;
        }

        return $this->approvals()->where('repository', $this->repository)
            ->where('target_environment', $this->target_environment)
            ->where('commit_sha', $this->commit_sha)->exists();
    }
}
