import test from 'node:test';
import assert from 'node:assert/strict';
import fs from 'node:fs';
import path from 'node:path';

const read = (relativePath) => fs.readFileSync(path.resolve(relativePath), 'utf8');
const countMinHeight = (source) => (source.match(/min-h-\[44px\]/g) || []).length;

test('Summary range pills and Retrospectives link meet the 44px touch target', () => {
    const source = read('resources/js/Pages/Summary/Index.jsx');

    assert.ok(countMinHeight(source) >= 2, 'range pill template and Retrospectives link must declare a 44px minimum');
    assert.doesNotMatch(source, /className=\{`rounded px-2\.5 py-1 text-xs font-semibold/);
    assert.doesNotMatch(source, /className="inline-flex items-center gap-1 rounded-md border border-gray-200 px-2\.5 py-1/);
    assert.doesNotMatch(source, /<Link href="\/dashboard" className="text-\[11px\]/);
});

test('Tasks status tabs, New Todo and Filters controls meet the 44px touch target', () => {
    const source = read('resources/js/Pages/Todos/Index.jsx');

    assert.ok(countMinHeight(source) >= 4, 'tabs, both New Todo actions and Filters must declare a 44px minimum');
    assert.doesNotMatch(source, /className=\{`inline-flex items-center gap-1\.5 rounded-md px-2\.5 py-1 text-xs font-medium/);
    assert.doesNotMatch(source, /className="inline-flex items-center gap-1\.5 rounded-md bg-gray-900 px-3 py-1\.5/);
    assert.doesNotMatch(source, /className=\{`inline-flex items-center gap-1\.5 rounded-md border px-2\.5 py-1\.5/);
});

test('Reports period tabs meet the 44px touch target', () => {
    const source = read('resources/js/Pages/Reports/Index.jsx');

    assert.ok(countMinHeight(source) >= 1, 'period tabs must declare a 44px minimum');
    assert.doesNotMatch(source, /className=\{`rounded px-3 py-1 text-xs font-semibold tracking-wide/);
});

test('Priority Back to Today link meets the 44px touch target', () => {
    const source = read('resources/js/Pages/Priority/Index.jsx');

    assert.ok(countMinHeight(source) >= 1, 'Back to Today link must declare a 44px minimum');
    assert.doesNotMatch(source, /<Link href="\/dashboard" className="underline/);
});
