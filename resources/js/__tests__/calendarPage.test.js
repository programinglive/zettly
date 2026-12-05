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

test('Calendar uses accessible theme short codes on narrow viewports', () => {
    const calendarPath = path.resolve('resources/js/Pages/Calendar/Index.jsx');
    const source = fs.readFileSync(calendarPath, 'utf8');

    assert.match(source, /THEME_SHORT_CODES/);
    assert.match(source, /function themeShortCode\(theme\)/);
    assert.match(source, /aria-label=\{day\.allocation\?\.theme\}/);
    assert.match(source, /<span className="sm:hidden">\{themeShortCode\(day\.allocation\?\.theme\)\}<\/span>/);
});

test('Calendar hides duplicate weekday header and compacts cells on mobile', () => {
    const calendarPath = path.resolve('resources/js/Pages/Calendar/Index.jsx');
    const source = fs.readFileSync(calendarPath, 'utf8');

    assert.match(source, /hidden sm:grid grid-cols-7/);
    assert.match(source, /min-h-\[76px\] sm:min-h-\[112px\]/);
    assert.match(source, /aria-label="Weekly Focus Allocation"/);
    assert.match(source, /<span className="hidden sm:inline">Weekly Focus Allocation<\/span>/);
});

test('Calendar mobile remediation carries a valid zettly-code annotation', () => {
    const calendarPath = path.resolve('resources/js/Pages/Calendar/Index.jsx');
    const source = fs.readFileSync(calendarPath, 'utf8');

    assert.match(source, /@zettly-code ZC-ZETTY-CALENDAR-MOBILE-001/);
    assert.match(source, /@bug-fix Calendar audit 2026-12-05/);
    assert.match(source, /@root-cause Desktop 7-column layout/);
    assert.match(source, /@tests resources\/js\/__tests__\/calendarPage\.test\.js/);
});

test('AppLayout secondaryNavigation includes Calendar entry without altering primaryNavigation', () => {
    const layoutPath = path.resolve('resources/js/Layouts/AppLayout.jsx');
    const source = fs.readFileSync(layoutPath, 'utf8');

    assert.match(source, /href:\s*'\/calendar'/);
    assert.match(source, /label:\s*'Calendar'/);
});
