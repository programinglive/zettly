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

test('Calendar uses a compact agenda list on phones', () => {
    const calendarPath = path.resolve('resources/js/Pages/Calendar/Index.jsx');
    const source = fs.readFileSync(calendarPath, 'utf8');

    assert.match(source, /lg:hidden space-y-3/);
    assert.match(source, /Month overview/);
    assert.match(source, /viewMode !== 'month' \|\| day\.is_current_month/);
    assert.match(source, /min-h-\[56px\] rounded-lg border px-3 py-2/);
    assert.match(source, /order-1 lg:order-1 2xl:order-none 2xl:col-span-9/);
});

test('Calendar spacious redesign carries a valid zettly-code annotation', () => {
    const calendarPath = path.resolve('resources/js/Pages/Calendar/Index.jsx');
    const source = fs.readFileSync(calendarPath, 'utf8');

    assert.match(source, /@zettly-code ZC-ZETTY-CALENDAR-SPACIOUS-001/);
    assert.match(source, /@bug-fix Calendar audit 2026-12-05/);
    assert.match(source, /@root-cause A seven-column grid/);
    assert.match(source, /@tests resources\/js\/__tests__\/calendarPage\.test\.js/);
});

test('Calendar phone view has a sticky header, 7-day week strip and compact day rows', () => {
    const calendarPath = path.resolve('resources/js/Pages/Calendar/Index.jsx');
    const source = fs.readFileSync(calendarPath, 'utf8');

    assert.match(source, /sticky top-0 z-20/);
    assert.match(source, /const weekDays =/);
    assert.match(source, /aria-label="Week at a glance"/);
    assert.match(source, /snap-x snap-mandatory/);
    assert.match(source, /min-h-\[64px\]/);
    assert.match(source, /min-h-\[56px\] rounded-lg border px-3 py-2/);
    assert.doesNotMatch(source, /min-h-\[88px\] rounded-xl border p-4/);
    assert.doesNotMatch(source, /scheduled · \$\{day\.date\}/);
});

test('Calendar phone day selection scrolls the active-day inspector into view', () => {
    const calendarPath = path.resolve('resources/js/Pages/Calendar/Index.jsx');
    const source = fs.readFileSync(calendarPath, 'utf8');

    assert.match(source, /useRef/);
    assert.match(source, /inspectorRef/);
    assert.match(source, /scrollIntoView/);
    assert.match(source, /max-width: 1023px/);
});

test('Calendar desktop day cells are keyboard accessible buttons', () => {
    const calendarPath = path.resolve('resources/js/Pages/Calendar/Index.jsx');
    const source = fs.readFileSync(calendarPath, 'utf8');

    assert.match(source, /type="button"[\s\S]{0,400}aria-label=\{`Select \$\{day\.date\}`\}/);
    assert.match(source, /aria-pressed=\{isSelected\}/);
});

test('Calendar page uses the ZET-UI-001 fluid container with horizontal gutters', () => {
    const calendarPath = path.resolve('resources/js/Pages/Calendar/Index.jsx');
    const source = fs.readFileSync(calendarPath, 'utf8');

    assert.match(source, /className="w-full px-4 sm:px-6 py-3 sm:py-4 space-y-3"/);
    assert.match(source, /sticky top-0 z-20[^\n]*-mx-4[^\n]*sm:-mx-6/);
    assert.match(source, /overflow-x-auto[^\n]*pr-4/);
    assert.match(source, /min-w-\[44px\] min-h-\[64px\]/);
    assert.doesNotMatch(source, /min-w-\[52px\]/);
});

test('Calendar padding bugfix carries a valid zettly-code annotation', () => {
    const calendarPath = path.resolve('resources/js/Pages/Calendar/Index.jsx');
    const source = fs.readFileSync(calendarPath, 'utf8');

    assert.match(source, /@zettly-code ZC-ZETTY-CALENDAR-GUTTER-001/);
    assert.match(source, /@bug-fix Owner screenshot 2026-12-06/);
    assert.match(source, /@root-cause/);
    assert.match(source, /@fix/);
    assert.match(source, /@tests resources\/js\/__tests__\/calendarPage\.test\.js/);
});

test('Calendar mobile week-strip redesign carries a valid zettly-code annotation', () => {
    const calendarPath = path.resolve('resources/js/Pages/Calendar/Index.jsx');
    const source = fs.readFileSync(calendarPath, 'utf8');

    assert.match(source, /@zettly-code ZC-ZETTY-CALENDAR-WEEKSTRIP-001/);
    assert.match(source, /@bug-fix Calendar audit 2026-12-06/);
    assert.match(source, /@root-cause/);
    assert.match(source, /@fix/);
    assert.match(source, /@tests resources\/js\/__tests__\/calendarPage\.test\.js/);
});

test('AppLayout secondaryNavigation includes Calendar entry without altering primaryNavigation', () => {
    const layoutPath = path.resolve('resources/js/Layouts/AppLayout.jsx');
    const source = fs.readFileSync(layoutPath, 'utf8');

    assert.match(source, /href:\s*'\/calendar'/);
    assert.match(source, /label:\s*'Calendar'/);
});

test('Calendar inspector shows Recommended unscheduled backlog above Scheduled', () => {
    const calendarPath = path.resolve('resources/js/Pages/Calendar/Index.jsx');
    const source = fs.readFileSync(calendarPath, 'utf8');

    const recommendedIndex = source.indexOf('Recommended for {activeCell.allocation?.theme}');
    const scheduledIndex = source.indexOf('Scheduled ({activeCell.todos?.length || 0})');

    assert.notEqual(recommendedIndex, -1, 'Recommended panel heading is present');
    assert.notEqual(scheduledIndex, -1, 'Scheduled panel heading is present');
    assert.ok(recommendedIndex < scheduledIndex, 'Recommended must render before Scheduled');
    assert.match(source, /onClick=\{\(\) => handleScheduleTodo\(todo\.id, activeCell\.date\)\}/);
    assert.match(source, /@zettly-code ZC-ZETTY-CALENDAR-RECOMMENDED-TOP-001/);
});
