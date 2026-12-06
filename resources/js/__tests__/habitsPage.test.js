import test from 'node:test';
import assert from 'node:assert/strict';
import fs from 'node:fs';
import path from 'node:path';

const readHabits = () => fs.readFileSync(path.resolve('resources/js/Pages/Habits/Index.jsx'), 'utf8');

test('Habits page uses the compact ZET-UI-001 fluid container', () => {
    const source = readHabits();

    assert.match(source, /className="w-full px-4 sm:px-6 py-4/);
    assert.match(source, /<h1 className="text-lg font-semibold/);
    assert.match(source, /\[&_button\]:min-h-\[44px\]/);
    assert.match(source, /\[&_a\]:min-h-\[44px\]/);
});

test('Habits page drops marketing-hero typography, pill radii and oversized spacing', () => {
    const source = readHabits();

    assert.doesNotMatch(source, /text-2xl/);
    assert.doesNotMatch(source, /text-xl/);
    assert.doesNotMatch(source, /rounded-\[2rem\]/);
    assert.doesNotMatch(source, /rounded-\[1\.5rem\]/);
    assert.doesNotMatch(source, /py-12/);
    assert.doesNotMatch(source, /mb-16/);
    assert.doesNotMatch(source, /py-24/);
});

test('Habits compact redesign carries a valid zettly-code annotation', () => {
    const source = readHabits();

    assert.match(source, /@zettly-code ZC-ZETTY-HABITS-COMPACT-001/);
    assert.match(source, /@bug-fix Playwright audit 2026-12-06/);
    assert.match(source, /@root-cause/);
    assert.match(source, /@fix/);
    assert.match(source, /@tests resources\/js\/__tests__\/habitsPage\.test\.js/);
});
