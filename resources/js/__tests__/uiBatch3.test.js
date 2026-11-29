import test from 'node:test';
import assert from 'node:assert/strict';
import fs from 'node:fs';
import path from 'node:path';

const PAGES = [
    ['Todo Create', 'resources/js/Pages/Todos/Create.jsx'],
    ['Todo Edit', 'resources/js/Pages/Todos/Edit.jsx'],
    ['Completed Todos', 'resources/js/Pages/Todos/Completed.jsx'],
    ['Archived Todos', 'resources/js/Pages/Todos/Archived.jsx'],
    ['Deleted Todos', 'resources/js/Pages/Todos/Deleted.jsx'],
    ['Tags', 'resources/js/Pages/Tags/Index.jsx'],
    ['Draw', 'resources/js/Pages/Draw/Index.jsx'],
    ['Draw Sync', 'resources/js/Pages/Draw/SyncIndex.jsx'],
    ['Graph', 'resources/js/Pages/Graph/Index.tsx'],
];

const read = (relativePath) => fs.readFileSync(path.resolve(relativePath), 'utf8');

test('ZET-UI-003: batch 3 pages do not add a narrow max-width container', () => {
    for (const [name, relativePath] of PAGES) {
        assert.doesNotMatch(
            read(relativePath),
            /\bmax-w-(?:3xl|4xl|5xl|6xl|7xl)\b/,
            `${name} must let AppLayout provide the full-width container`
        );
    }
});

test('ZET-UI-003: batch 3 pages keep headings compact', () => {
    for (const [name, relativePath] of PAGES) {
        assert.doesNotMatch(read(relativePath), /text-(?:3xl|4xl|5xl)\b/, `${name} must not use oversized headings`);
    }
});

test('ZET-UI-003: batch 3 pages keep restrained radii', () => {
    for (const [name, relativePath] of PAGES) {
        const source = read(relativePath);
        assert.doesNotMatch(source, /rounded-3xl/, `${name} must not use rounded-3xl`);
        assert.doesNotMatch(source, /rounded-\[2\.5rem\]/, `${name} must not use a 2.5rem radius`);
    }
});

test('ZET-UI-003: batch 3 pages use Lucide icons instead of emoji UI', () => {
    for (const [name, relativePath] of PAGES) {
        assert.doesNotMatch(read(relativePath), /\p{Extended_Pictographic}/u, `${name} must not render emoji UI`);
    }
});

test('ZET-UI-003: batch 3 list titles do not use strikethrough', () => {
    for (const [name, relativePath] of PAGES) {
        assert.doesNotMatch(read(relativePath), /line-through/, `${name} must mark state with color and icons instead of strikethrough`);
    }
});

test('ZET-UI-003: batch 3 pages keep a fluid content wrapper', () => {
    for (const [name, relativePath] of PAGES) {
        const source = read(relativePath);
        assert.match(source, /className="[^"]*\bw-full\b[^"]*"/, `${name} must keep a full-width content wrapper`);
    }
});

test('mobile-first: batch 3 pages enforce a 44px minimum touch target', () => {
    for (const [name, relativePath] of PAGES) {
        const source = read(relativePath);
        assert.match(source, /\[&_button\]:min-h-\[44px\]/, `${name} must enforce 44px buttons`);
        assert.match(source, /\[&_a\]:min-h-\[44px\]/, `${name} must enforce 44px links`);
    }
});
