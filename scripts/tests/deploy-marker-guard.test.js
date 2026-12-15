import test from 'node:test';
import assert from 'node:assert/strict';
import { readFileSync, existsSync } from 'node:fs';
import { spawnSync } from 'node:child_process';
import { fileURLToPath } from 'node:url';
import { dirname, join } from 'node:path';

const __filename = fileURLToPath(import.meta.url);
const __dirname = dirname(__filename);
const deployScript = join(__dirname, '..', 'deploy.sh');
const src = readFileSync(deployScript, 'utf8');

test('deploy.sh parses under bash -n', () => {
    const result = spawnSync('bash', ['-n', deployScript], { encoding: 'utf8' });
    assert.equal(result.status, 0, result.stderr);
});

test('already-at-target exit requires a matching deployed marker', () => {
    const markerInit = src.indexOf('MARKER_MATCH=0');
    const earlyExit = src.indexOf('Nothing to deploy.');

    assert.ok(markerInit !== -1, 'deploy.sh must compute MARKER_MATCH before the early exit');
    assert.ok(earlyExit !== -1, 'deploy.sh must keep its nothing-to-deploy exit');
    assert.ok(markerInit < earlyExit, 'marker state must be computed before the early-exit decision');

    const earlyExitCondition = src.slice(markerInit, earlyExit);
    assert.match(
        earlyExitCondition,
        /TARGET_COMMIT"\s*=\s*"\$BEFORE_COMMIT"\s*\]\s*&&\s*\[ "\$\{ZETTLY_DEPLOY_RESET_DONE:-\}" != "1" \]\s*&&\s*\[ "\$MARKER_MATCH" -eq 1 \]/,
        'early exit must additionally require MARKER_MATCH -eq 1'
    );

    assert.ok(
        fsExistsMarkerCheck(src),
        'deploy.sh must read the marker file and compare tag/sha against the target'
    );
});

function fsExistsMarkerCheck(source) {
    return (
        source.includes('/var/lib/deploy-tags/deployed/zettly') &&
        source.includes('MARKER_SHA') &&
        source.includes('MARKER_TAG')
    );
}

test('marker mismatch at target HEAD logs a rebuild instead of exiting silently', () => {
    assert.match(src, /HEAD already at target but deployed marker does not match/);
    assert.ok(existsSync(deployScript));
});
