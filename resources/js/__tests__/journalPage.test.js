import test from 'node:test';
import assert from 'node:assert/strict';
import fs from 'node:fs';
import path from 'node:path';

const read = () => fs.readFileSync(path.resolve('resources/js/Pages/Journal/Index.jsx'), 'utf8');

test('Journal page uses the ZET-UI-001 fluid container with horizontal gutters', () => {
    const source = read();

    assert.match(source, /className="w-full px-4 sm:px-6 py-4/);
    assert.match(source, /<h1 className="[^"]*text-lg font-semibold/);
});

test('Journal page drops oversized hero typography', () => {
    const source = read();

    assert.doesNotMatch(source, /text-xl/);
    assert.doesNotMatch(source, /text-2xl/);
});

test('Journal compact layout carries a valid zettly-code annotation', () => {
    const source = read();

    assert.match(source, /@zettly-code ZC-ZETTY-JOURNAL-GUTTER-001/);
    assert.match(source, /@bug-fix Playwright audit 2026-12-06/);
    assert.match(source, /@root-cause/);
    assert.match(source, /@fix/);
    assert.match(source, /@tests resources\/js\/__tests__\/journalPage\.test\.js/);
});