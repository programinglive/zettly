<?php

namespace Tests\Unit\Engineering;

use PHPUnit\Framework\TestCase;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

/**
 * The GCE pilot VM zettly-coding-agent-1 (and its NAT/router) was permanently
 * deleted on 2026-12-10 while the coding-agent concept is being redesigned.
 * Runtime code, UI pages and CI must not reference it as a live host.
 */
class DeletedCodingAgentVmReferenceTest extends TestCase
{
    private const DELETED_HOST = 'zettly-coding-agent-1';

    private const SCANNED_PATHS = [
        'app',
        'config',
        'routes',
        'resources/js/Pages',
        '.github/workflows',
        'agent_worker',
    ];

    public function test_runtime_code_ui_and_ci_do_not_reference_the_deleted_vm(): void
    {
        $root = dirname(__DIR__, 3);
        $offenders = [];

        foreach (self::SCANNED_PATHS as $relative) {
            $path = $root.DIRECTORY_SEPARATOR.$relative;
            if (! is_dir($path)) {
                continue;
            }

            $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($path, RecursiveDirectoryIterator::SKIP_DOTS));
            foreach ($files as $file) {
                // Markdown may record the deletion historically; executable code may not.
                if (! $file->isFile() || strtolower($file->getExtension()) === 'md') {
                    continue;
                }
                $contents = (string) file_get_contents($file->getPathname());
                if (str_contains($contents, self::DELETED_HOST)) {
                    $offenders[] = substr($file->getPathname(), strlen($root) + 1);
                }
            }
        }

        $this->assertSame([], $offenders, 'Deleted VM '.self::DELETED_HOST.' is still referenced in: '.implode(', ', $offenders));
    }

    public function test_worker_workflow_no_longer_deploys_or_runs_on_every_main_push(): void
    {
        $workflow = (string) file_get_contents(dirname(__DIR__, 3).'/.github/workflows/coding-agent-worker.yml');

        $this->assertStringNotContainsString('worker-deploy:', $workflow);
        $this->assertStringNotContainsString('worker-release:', $workflow);
        $this->assertStringNotContainsString('gcloud compute instances', $workflow);
        $this->assertDoesNotMatchRegularExpression('/^\s*push:/m', $workflow);
    }
}
