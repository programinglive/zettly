import test from 'node:test';
import assert from 'node:assert/strict';
import fs from 'node:fs';
import path from 'node:path';

test('Calendar page renders compact Notion-style Week/Month views and Weekly Focus Allocation editor', () => {
    const calendarPath = path.resolve('resources/js/Pages/Calendar/Index.jsx');
    const source = fs.readFileSync(calendarPath, 'utf8');

    assert.match(source, /Weekly Focus Allocation/);
    assert.match(source, /Beautyworld|ProgramingLive|schedule/);
    assert.match(source, /\/calendar\/allocations/);
    assert.match(source, /\/calendar\/todos\//);
});

test('Calendar removes the redundant weekly focus strip and gives desktop cells room', () => {
    const calendarPath = path.resolve('resources/js/Pages/Calendar/Index.jsx');
    const source = fs.readFileSync(calendarPath, 'utf8');

    assert.doesNotMatch(source, /Compact Weekly Focus Strip/);
    assert.match(source, /min-h-\[116px\] p-3/);
    assert.match(source, /text-sm font-medium[\s\S]{0,200}day\.allocation\?\.theme/);
    assert.match(source, /line-clamp-2 break-words leading-snug/);
});

test('Calendar uses a spacious agenda list on phones', () => {
    const calendarPath = path.resolve('resources/js/Pages/Calendar/Index.jsx');
    const source = fs.readFileSync(calendarPath, 'utf8');

    assert.match(source, /lg:hidden space-y-3/);
    assert.match(source, /Month overview/);
    assert.match(source, /viewMode !== 'month' \|\| day\.is_current_month/);
    assert.match(source, /min-h-\[88px\] rounded-xl border p-4/);
    assert.match(source, /order-2 lg:order-1 2xl:order-none 2xl:col-span-9/);
});

test('Calendar spacious redesign carries a valid zettly-code annotation', () => {
    const calendarPath = path.resolve('resources/js/Pages/Calendar/Index.jsx');
    const source = fs.readFileSync(calendarPath, 'utf8');

    assert.match(source, /@zettly-code ZC-ZETTY-CALENDAR-SPACIOUS-001/);
    assert.match(source, /@bug-fix Calendar audit 2026-12-05/);
    assert.match(source, /@root-cause A seven-column grid/);
    assert.match(source, /@tests resources\/js\/__tests__\/calendarPage\.test\.js/);
});

test('AppLayout secondaryNavigation includes Calendar entry without altering primaryNavigation', () => {
    const layoutPath = path.resolve('resources/js/Layouts/AppLayout.jsx');
    const source = fs.readFileSync(layoutPath, 'utf8');

    assert.match(source, /href:\s*'\/calendar'/);
    assert.match(source, /label:\s*'Calendar'/);
});
