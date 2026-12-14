"""Run one approved repository job in a separate Git worktree."""

import json
import os
import re
import shutil
import signal
import subprocess
import time
import urllib.error
import urllib.request
from pathlib import Path

VALID_EXECUTION_MODES = ('code_write', 'read_only', 'review')

REPOSITORY_NAME = re.compile(r'\A[a-zA-Z0-9_.-]+/[a-zA-Z0-9_.-]+\Z')
SAFE_REF = re.compile(r'\A[a-zA-Z0-9_.-]+\Z')
SAFE_MODEL = re.compile(r'\A[a-zA-Z0-9_.:-]+\Z')
SENSITIVE_PATH = re.compile(
    r'(^|/)(\.env(?:\..*)?|\.ssh|\.aws|\.config|auth\.json|.*(?:secret|credential|token|private.key).*)$',
    re.I,
)
PROTECTED_POLICY_PREFIXES = (
    'app/Services/ReleaseSafety/',
    'app/Services/CodingAgentApprovalService.php',
    'app/Support/CodingAgentRoleRegistry.php',
    'app/Http/Middleware/EnsureCodingAgentOwner.php',
    'app/Http/Middleware/EnsureCodingAgentWorker.php',
    'app/Http/Middleware/EnsureSuperAdmin.php',
    'config/coding_agent.php',
    '.github/workflows/',
    '.env',
    '.ssh',
    '.aws',
)
MODEL_PROVIDER = 'kenari'
DEFAULT_MODEL = 'glm-4-7-flash:free'
# Keep in sync with config/coding_agent.php 'models'. `php artisan coding-agent:verify-models`
# reports any id the gateway no longer serves with a :free tier.
FREE_MODELS = (
    'beam-1-0-contributor:free',
    'glm-4-6v-flash:free',
    'glm-4-7-flash:free',
    'laguna-xs-2-1:free',
    'lfm-3-1-7b:free',
    'muse-ember-1-1:free',
    'nemotron-3-5-lightning:free',
    'nemotron-3-5-super-vl:free',
    'nemotron-3-nano-omni-30b-a3b-reasoning:free',
    'nemotron-3-ultra-550b-a55b:free',
    'solar-mini-4-5:free',
)
MODEL_CREDENTIAL = 'KENARI_API_KEY'
WORKER_CREDENTIALS = ('ZETTLY_WORKER_TOKEN', 'GH_TOKEN', 'OPENAI_API_KEY', 'CODEX_API_KEY', MODEL_CREDENTIAL)
TOKEN_USAGE_PATTERN = re.compile(r'(?:tokens?|usage)\s*[:=]\s*(\d+)', re.I)


class JobExecutor:
    def __init__(self, root, repositories, target_environment='staging', run_command=None):
        self.root = Path(root).resolve()
        self.repositories = repositories
        self.target_environment = target_environment
        self.run_command = run_command or subprocess.run
        if target_environment not in ('development', 'staging', 'production'):
            raise ValueError('Invalid target environment')
        if not isinstance(repositories, dict) or not repositories:
            raise ValueError('At least one repository must be configured')
        for key, config in repositories.items():
            if not SAFE_REF.fullmatch(key) or key in ('.', '..') or not isinstance(config, dict):
                raise ValueError('Unsafe repository key')
            if not REPOSITORY_NAME.fullmatch(config.get('remote', '')):
                raise ValueError('Repository remote must be an owner/name pair')
            base = config.get('base', '')
            if not SAFE_REF.fullmatch(base) or base.startswith('.') or '..' in base:
                raise ValueError('Unsafe base branch')
            for field in ('setup', 'tests'):
                commands = config.get(field, [])
                if not isinstance(commands, list) or (field == 'tests' and not commands) or any(
                    not isinstance(command, list) or not command
                    or any(not isinstance(part, str) or not part for part in command)
                    for command in commands
                ):
                    raise ValueError(f'{field} commands must be argument arrays')

    @classmethod
    def from_environment(cls):
        config_file = os.environ.get('AGENT_REPOSITORIES_FILE')
        if config_file:
            repositories = json.loads(Path(config_file).read_text(encoding='utf-8'))
        else:
            repositories = json.loads(os.environ['AGENT_REPOSITORIES_JSON'])
        return cls(
            os.environ.get('AGENT_WORK_ROOT', '/srv/zettly-agent'),
            repositories,
            os.environ.get('AGENT_TARGET_ENVIRONMENT', 'staging'),
        )

    def repository_for(self, job):
        key = job.get('repository')
        if key not in self.repositories:
            raise ValueError('Repository is not allowlisted')
        return self.repositories[key]

    def branch_for(self, job):
        job_id = job.get('id')
        if type(job_id) is not int or job_id <= 0:
            raise ValueError('Job ID must be a positive integer')
        return f'agent/job-{job_id}'

    def check_staged_paths(self, paths):
        for raw in paths:
            normalized = raw.replace('\\', '/').lstrip('/')
            if SENSITIVE_PATH.search(normalized):
                raise ValueError('A sensitive file was staged')
            for prefix in PROTECTED_POLICY_PREFIXES:
                if normalized == prefix or normalized.startswith(prefix):
                    raise ValueError(f'Protected release/security policy path cannot be modified by agent: {normalized}')

    def mode_for(self, job):
        mode = job.get('mode') or 'code_write'
        if mode not in VALID_EXECUTION_MODES:
            raise ValueError(f'Unsupported execution mode: {mode}')
        return mode

    def command_environment(self, allow_github=False, allow_model=False, cwd=None, allow_model_api=False):
        environment = os.environ.copy()
        for name in WORKER_CREDENTIALS:
            environment.pop(name, None)
        if allow_github and os.environ.get('GH_TOKEN'):
            environment['GH_TOKEN'] = os.environ['GH_TOKEN']
        if (allow_model or allow_model_api) and os.environ.get(MODEL_CREDENTIAL):
            environment[MODEL_CREDENTIAL] = os.environ[MODEL_CREDENTIAL]
        if allow_model_api:
            model_key = (
                os.environ.get('CODEX_API_KEY')
                or os.environ.get('KENARI_API_KEY')
                or os.environ.get('OPENAI_API_KEY')
            )
            if model_key:
                environment['CODEX_API_KEY'] = model_key
        if cwd is not None:
            environment['PWD'] = str(cwd)
        return environment

    def allowed_models(self):
        configured = os.environ.get('AGENT_OPENCODE_MODELS', '')
        models = tuple(model.strip() for model in configured.split(',') if model.strip())
        return models or FREE_MODELS

    def model_reference(self, job):
        model = (job.get('model') or os.environ.get('AGENT_OPENCODE_MODEL') or DEFAULT_MODEL).strip()
        if not SAFE_MODEL.fullmatch(model):
            raise ValueError('Job model must be a safe model identifier')
        if model not in self.allowed_models():
            raise ValueError('Job model is not in the allowed free model list')
        return f'{MODEL_PROVIDER}/{model}'

    def fallback_model_reference(self, job):
        fallback = (job.get('fallback_model') or os.environ.get('AGENT_OPENCODE_FALLBACK_MODEL') or 'glm-4-7-flash:free').strip()
        if SAFE_MODEL.fullmatch(fallback) and fallback in self.allowed_models():
            return f'{MODEL_PROVIDER}/{fallback}'
        return f'{MODEL_PROVIDER}/{DEFAULT_MODEL}'

    def _run(self, argv, cwd=None, capture=False, allow_github=False):
        result = self.run_command(
            argv, cwd=cwd, text=True, stdout=subprocess.PIPE if capture else subprocess.DEVNULL,
            stderr=subprocess.DEVNULL, check=False,
            env=self.command_environment(allow_github, cwd=cwd),
        )
        if result.returncode:
            raise RuntimeError(f'{argv[0]} command failed with exit {result.returncode}')
        return result.stdout.strip() if capture else ''

    @staticmethod
    def _log_tail(log_path, limit=1500):
        try:
            data = Path(log_path).read_text(encoding='utf-8', errors='replace')
        except OSError:
            return ''
        tail = data.strip()[-limit:]
        return f': {tail}' if tail else ''

    @staticmethod
    def _extract_telemetry(log_path, prompt_chars, elapsed_ms, retries=0, fallback_used=False):
        output_text = ''
        if log_path and Path(log_path).exists():
            try:
                output_text = Path(log_path).read_text(encoding='utf-8', errors='replace')
            except OSError:
                output_text = ''
        matches = TOKEN_USAGE_PATTERN.findall(output_text)
        reported_tokens = int(matches[-1]) if matches else None
        estimated_prompt_tokens = max(1, prompt_chars // 4)
        estimated_output_tokens = max(1, len(output_text) // 4) if output_text else 0
        total_tokens = reported_tokens or (estimated_prompt_tokens + estimated_output_tokens)
        return {
            'duration_ms': int(max(0, elapsed_ms)),
            'prompt_tokens_est': estimated_prompt_tokens,
            'completion_tokens_est': estimated_output_tokens,
            'total_tokens': total_tokens,
            'token_source': 'provider_log' if reported_tokens is not None else 'char_estimate',
            'retries': int(retries),
            'fallback_used': bool(fallback_used),
            'output_summary': output_text.strip()[-1200:] if output_text else '',
        }

    def _run_with_heartbeat(self, argv, cwd, checkpoint, env=None, log_path=None):
        handle = open(log_path, 'ab') if log_path else None
        try:
            process = subprocess.Popen(
                argv, cwd=cwd, env=env or self.command_environment(cwd=cwd),
                stdout=handle if handle else subprocess.DEVNULL,
                stderr=subprocess.STDOUT if handle else subprocess.DEVNULL,
                start_new_session=os.name == 'posix',
            )
        finally:
            if handle:
                handle.close()
        try:
            while True:
                try:
                    status = process.wait(timeout=20)
                    break
                except subprocess.TimeoutExpired:
                    checkpoint()
        except BaseException:
            if os.name == 'posix':
                os.killpg(process.pid, signal.SIGTERM)
            else:
                process.terminate()
            try:
                process.wait(timeout=5)
            except subprocess.TimeoutExpired:
                if os.name == 'posix':
                    os.killpg(process.pid, signal.SIGKILL)
                else:
                    process.kill()
                process.wait()
            raise
        if status:
            raise RuntimeError(f'{argv[0]} command failed with exit {status}{self._log_tail(log_path) if log_path else ""}')

    def _try_run(self, argv, cwd=None):
        try:
            self.run_command(
                argv, cwd=cwd, text=True, stdout=subprocess.DEVNULL,
                stderr=subprocess.DEVNULL, check=False,
                env=self.command_environment(cwd=cwd),
            )
        except Exception:
            pass

    def _capture(self, argv, cwd=None):
        try:
            result = self.run_command(
                argv, cwd=cwd, text=True, stdout=subprocess.PIPE,
                stderr=subprocess.DEVNULL, check=False,
                env=self.command_environment(cwd=cwd),
            )
            return (result.stdout or '').strip()
        except Exception:
            return ''

    def prune_worktrees(self, cache, keep=None, active_job_id=None):
        """Remove finished job worktrees and their branches, keeping the newest ones."""
        jobs_dir = self.root / 'jobs'
        if not jobs_dir.is_dir():
            return []
        if keep is None:
            try:
                keep = int(os.environ.get('AGENT_KEEP_WORKTREES', '2'))
            except ValueError:
                keep = 2
        keep = max(0, keep)
        candidates = sorted(
            (path for path in jobs_dir.iterdir() if path.is_dir() and path.name.isdigit()),
            key=lambda path: int(path.name),
        )
        keep_ids = {int(path.name) for path in candidates[-keep:]} if keep else set()
        if active_job_id is not None:
            keep_ids.add(int(active_job_id))
        removed = []
        for path in candidates:
            job_id = int(path.name)
            if job_id in keep_ids:
                continue
            self._try_run(['git', '-C', str(cache), 'worktree', 'remove', '--force', str(path)], cwd=self.root)
            self._try_run(['git', '-C', str(cache), 'branch', '-D', f'agent/job-{job_id}'], cwd=self.root)
            shutil.rmtree(path, ignore_errors=True)
            removed.append(job_id)
        self._try_run(['git', '-C', str(cache), 'worktree', 'prune'], cwd=self.root)
        for line in self._capture(['git', '-C', str(cache), 'branch', '--list', 'agent/job-*'], cwd=self.root).splitlines():
            name = line.strip().lstrip('*+ ').strip()
            if not name.startswith('agent/job-'):
                continue
            try:
                job_id = int(name.rsplit('-', 1)[1])
            except ValueError:
                continue
            if job_id in keep_ids:
                continue
            self._try_run(['git', '-C', str(cache), 'branch', '-D', name], cwd=self.root)
        return removed

    def _worktree(self, job, config, checkpoint):
        key = job['repository']
        branch = self.branch_for(job)
        cache = self.root / 'repositories' / key
        raw_wt_name = str(job.get('worktree_name') or job['id']).strip()
        safe_wt_name = raw_wt_name if SAFE_REF.fullmatch(raw_wt_name) and '..' not in raw_wt_name else str(job['id'])
        worktree = self.root / 'jobs' / safe_wt_name
        self.root.mkdir(parents=True, exist_ok=True)
        cache.parent.mkdir(parents=True, exist_ok=True)
        worktree.parent.mkdir(parents=True, exist_ok=True)
        self._run(['gh', 'auth', 'setup-git'], cwd=self.root, allow_github=True)
        if not cache.exists():
            self._run_with_heartbeat(['gh', 'repo', 'clone', config['remote'], str(cache)], self.root, checkpoint, env=self.command_environment(True))
        if not (cache / '.git').exists():
            raise RuntimeError('Repository cache is not a Git checkout')
        self.prune_worktrees(cache, active_job_id=job['id'])
        if worktree.exists():
            try:
                self._run(['git', '-C', str(cache), 'worktree', 'remove', '--force', str(worktree)], cwd=self.root)
            except RuntimeError:
                shutil.rmtree(worktree, ignore_errors=True)
            try:
                self._run(['git', '-C', str(cache), 'worktree', 'prune'], cwd=self.root)
            except RuntimeError:
                pass
        try:
            self._run(['git', '-C', str(cache), 'branch', '-D', branch], cwd=self.root)
        except RuntimeError:
            pass
        self._run_with_heartbeat(['git', '-C', str(cache), 'fetch', 'origin', config['base']], self.root, checkpoint, env=self.command_environment(True))
        checkpoint()
        self._run_with_heartbeat(['git', '-C', str(cache), 'worktree', 'add', '-b', branch, str(worktree), f"origin/{config['base']}"], self.root, checkpoint)
        return worktree, branch

    @staticmethod
    def verify_provider(base_url=None, api_key=None, model=None, timeout=15):
        """Verify an OpenAI-compatible provider (e.g. Kenari) using env vars without printing secrets."""
        resolved_base = (
            base_url
            or os.environ.get('CODING_AGENT_KENARI_BASE_URL')
            or os.environ.get('KENARI_BASE_URL')
            or 'https://kenari.id/v1'
        ).rstrip('/')
        resolved_key = (
            api_key
            or os.environ.get('CODING_AGENT_KENARI_API_KEY')
            or os.environ.get('KENARI_API_KEY')
            or os.environ.get('CODEX_API_KEY')
            or os.environ.get('OPENAI_API_KEY')
        )
        resolved_model = model or os.environ.get('AGENT_OPENCODE_MODEL') or DEFAULT_MODEL
        if not resolved_key:
            raise ValueError('Provider API key is required (set KENARI_API_KEY or CODEX_API_KEY)')

        payload = json.dumps({
            'model': resolved_model,
            'messages': [{'role': 'user', 'content': 'ping'}],
            'max_tokens': 1,
        }).encode('utf-8')
        request = urllib.request.Request(
            f'{resolved_base}/chat/completions',
            data=payload,
            method='POST',
            headers={
                'Authorization': f'Bearer {resolved_key}',
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
        )
        try:
            with urllib.request.urlopen(request, timeout=timeout) as response:
                return {
                    'ok': 200 <= response.status < 300,
                    'status': response.status,
                    'base_url': resolved_base,
                    'model': resolved_model,
                }
        except urllib.error.HTTPError as error:
            return {
                'ok': False,
                'status': error.code,
                'base_url': resolved_base,
                'model': resolved_model,
                'error': f'HTTP {error.code}',
            }
        except urllib.error.URLError as error:
            return {
                'ok': False,
                'status': None,
                'base_url': resolved_base,
                'model': resolved_model,
                'error': str(error.reason),
            }

    def preflight(self):
        if not os.environ.get('GH_TOKEN'):
            raise ValueError('GH_TOKEN is required')
        if not os.environ.get(MODEL_CREDENTIAL):
            raise ValueError('KENARI_API_KEY is required')
        self._run(['gh', 'auth', 'status'], allow_github=True)
        self._run(['opencode', '--version'])

    # @zettly-code ZC-ZETTLY-WORKER-PHP-001
    # @purpose Execute CodingAgentJob in an isolated worktree with .env fallback and diagnostic setup/test log capture
    # @domain coding-agent-worker
    # @bug-fix IMP-107D72
    # @root-cause Fresh worktrees lacked .env copied from .env.example and setup/test commands ran without log_path, discarding PHPUnit stderr into opaque 'php command failed with exit 2' errors
    # @fix Copy .env.example to .env when missing and pass setup_log/test_log to _run_with_heartbeat
    # @tests V19EffectivenessAndAutonomousDispatchTest.php
    def execute(self, job, checkpoint, emit_event=None):
        start_ns = time.monotonic_ns()

        def emit(kind, detail):
            if emit_event:
                try:
                    emit_event(kind, detail)
                except Exception:
                    pass

        config = self.repository_for(job)
        branch = self.branch_for(job)
        mode = self.mode_for(job)
        role = job.get('role') or 'developer'
        is_read_only = mode in ('read_only', 'review')

        emit('worker_phase', f'Setting up repository cache and worktree for branch `{branch}` (role: `{role}`, mode: `{mode}`)...')
        worktree, branch = self._worktree(job, config, checkpoint)
        env_file = worktree / '.env'
        env_example = worktree / '.env.example'
        if not env_file.exists() and env_example.exists():
            shutil.copyfile(env_example, env_file)
        setup_log = self.root / 'jobs' / f'{job["id"]}-setup.log'
        setup_environment = self.command_environment(cwd=worktree)
        for command in config.get('setup', []):
            checkpoint()
            cmd_str = ' '.join(command)
            emit('worker_phase', f'Running setup command: `{cmd_str}`')
            self._run_with_heartbeat(command, worktree, checkpoint, env=setup_environment, log_path=setup_log)
        pending = checkpoint()
        turns = [job['instruction']]
        if pending:
            turns.append('\n'.join(pending))
        agent_environment = self.command_environment(allow_model=True, cwd=worktree)
        model = self.model_reference(job)
        fallback_model = self.fallback_model_reference(job)
        agent_log = self.root / 'jobs' / f'{job["id"]}-agent.log'
        retries = 0
        fallback_used = False

        emit('worker_phase', f'OpenCode AI agent started reasoning and implementation (role: `{role}`, model: `{model}`, mode: `{mode}`)...')
        for index, prompt in enumerate(turns):
            argv = ['opencode', 'run', '--standalone', '--auto', '--model', model]
            if index:
                argv.append('--continue')
            argv.append(prompt)
            try:
                self._run_with_heartbeat(argv, worktree, checkpoint, env=agent_environment, log_path=agent_log)
            except RuntimeError:
                if fallback_model != model:
                    retries += 1
                    fallback_used = True
                    emit('worker_phase', f'Primary model `{model}` failed; retrying with approved fallback `{fallback_model}`...')
                    fallback_argv = ['opencode', 'run', '--standalone', '--auto', '--model', fallback_model]
                    if index:
                        fallback_argv.append('--continue')
                    fallback_argv.append(prompt)
                    self._run_with_heartbeat(fallback_argv, worktree, checkpoint, env=agent_environment, log_path=agent_log)
                    model = fallback_model
                else:
                    raise

        for _ in range(3):
            pending = checkpoint()
            if not pending:
                break
            emit('worker_phase', 'Applying follow-up instruction to OpenCode AI agent...')
            self._run_with_heartbeat(
                ['opencode', 'run', '--standalone', '--auto', '--continue', '--model', model, '\n'.join(pending)],
                worktree, checkpoint, env=agent_environment, log_path=agent_log,
            )

        elapsed_ms = (time.monotonic_ns() - start_ns) // 1_000_000
        prompt_chars = sum(len(t) for t in turns)
        telemetry = self._extract_telemetry(agent_log, prompt_chars, elapsed_ms, retries=retries, fallback_used=fallback_used)

        if is_read_only:
            dirty_status = self._capture(['git', 'status', '--porcelain'], cwd=worktree)
            if dirty_status:
                raise RuntimeError(f'Permission violation: read-only/review role `{role}` modified worktree files')
            emit('worker_phase', f'Read-only/review job #{job["id"]} ({role}) completed without code mutations.')
            return {
                'branch': branch,
                'commit_sha': job.get('commit_sha'),
                'pr_url': job.get('pr_url'),
                'test_summary': f'{role} ({mode}) completed successfully',
                'tests_passed': True,
                'target_environment': self.target_environment,
                'role': role,
                'mode': mode,
                'changed_files': [],
                'diff_text': '',
                'telemetry': telemetry,
                'output_summary': telemetry['output_summary'],
            }

        summary = []
        emit('worker_phase', 'OpenCode agent finished code changes. Executing automated test suite...')
        test_log = self.root / 'jobs' / f'{job["id"]}-test.log'
        test_environment = self.command_environment(cwd=worktree)
        for command in config['tests']:
            checkpoint()
            cmd_str = ' '.join(command)
            emit('worker_phase', f'Running automated test: `{cmd_str}`')
            self._run_with_heartbeat(command, worktree, checkpoint, env=test_environment, log_path=test_log)
            summary.append(' '.join(command) + ': passed')
        checkpoint()
        emit('worker_phase', 'All tests passed. Staging and verifying diff...')
        self._run(['git', 'diff', '--check'], cwd=worktree)
        self._run(['git', 'add', '-A'], cwd=worktree)
        staged = self._run(['git', 'diff', '--cached', '--name-only'], cwd=worktree, capture=True).splitlines()
        if not staged:
            raise RuntimeError('Agent produced no code changes')
        self.check_staged_paths(staged)
        diff_text = self._capture(['git', 'diff', '--cached'], cwd=worktree)[:20000]
        author_name = os.environ.get('AGENT_GIT_AUTHOR_NAME', 'Zettly Coding Agent')
        author_email = os.environ.get('AGENT_GIT_AUTHOR_EMAIL', 'technology@edmeeclinic.com')
        self._run([
            'git', '-c', 'core.hooksPath=/dev/null',
            '-c', f'user.name={author_name}',
            '-c', f'user.email={author_email}',
            'commit', '-m', f'feat(agent): complete coding job {job["id"]}',
        ], cwd=worktree)
        sha = self._run(['git', 'rev-parse', 'HEAD'], cwd=worktree, capture=True)
        checkpoint()
        emit('worker_phase', f'Committed changes ({sha[:8]}). Pushing branch `{branch}` to origin...')
        self._run_with_heartbeat(
            ['git', '-c', 'core.hooksPath=/dev/null', 'push', '-u', 'origin', branch],
            worktree, checkpoint, env=self.command_environment(True),
        )
        body = self.root / 'jobs' / f'{job["id"]}-pull-request.md'
        body.write_text(f'Automated coding job #{job["id"]} (role: {role}).\n\nTests: {"; ".join(summary)}\n', encoding='utf-8')
        checkpoint()
        emit('worker_phase', 'Branch pushed. Creating draft pull request on GitHub...')
        pr_url = self._run([
            'gh', 'pr', 'create', '--draft', '--base', config['base'], '--head', branch,
            '--title', f'feat(agent): coding job {job["id"]}', '--body-file', str(body),
        ], cwd=worktree, capture=True, allow_github=True)
        emit('worker_phase', f'Pull request created: {pr_url}')
        elapsed_ms = (time.monotonic_ns() - start_ns) // 1_000_000
        telemetry = self._extract_telemetry(agent_log, prompt_chars, elapsed_ms, retries=retries, fallback_used=fallback_used)
        return {
            'branch': branch,
            'commit_sha': sha,
            'pr_url': pr_url,
            'test_summary': '; '.join(summary),
            'tests_passed': True,
            'target_environment': self.target_environment,
            'role': role,
            'mode': mode,
            'changed_files': staged,
            'diff_text': diff_text,
            'telemetry': telemetry,
            'output_summary': telemetry['output_summary'],
        }


if __name__ == '__main__':
    import sys

    if '--verify-provider' in sys.argv:
        result = JobExecutor.verify_provider()
        print(json.dumps(result))
        sys.exit(0 if result.get('ok') else 1)
