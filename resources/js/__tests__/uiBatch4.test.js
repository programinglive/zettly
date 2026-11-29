import test from 'node:test';
import assert from 'node:assert/strict';
import fs from 'node:fs';
import path from 'node:path';

const ALL_PAGES = [
    ['Profile Edit', 'resources/js/Pages/Profile/Edit.jsx'],
    ['Profile Delete Form', 'resources/js/Pages/Profile/Partials/DeleteUserForm.jsx'],
    ['Profile Password Form', 'resources/js/Pages/Profile/Partials/UpdatePasswordForm.jsx'],
    ['Profile Information Form', 'resources/js/Pages/Profile/Partials/UpdateProfileInformationForm.jsx'],
    ['Organization Create', 'resources/js/Pages/Organizations/Create.jsx'],
    ['Organization Edit', 'resources/js/Pages/Organizations/Edit.jsx'],
    ['Organization Index', 'resources/js/Pages/Organizations/Index.jsx'],
    ['Organization Settings', 'resources/js/Pages/Organizations/Settings.jsx'],
    ['Organization Show', 'resources/js/Pages/Organizations/Show.jsx'],
    ['Habit Create', 'resources/js/Pages/Habits/Create.jsx'],
    ['Habit Edit', 'resources/js/Pages/Habits/Edit.jsx'],
    ['Habit Index', 'resources/js/Pages/Habits/Index.jsx'],
    ['Habit Show', 'resources/js/Pages/Habits/Show.jsx'],
];

// Partials are rendered inside Profile/Edit and inherit its fluid container and touch variants.
const TOP_LEVEL_PAGES = ALL_PAGES.filter(([name]) => !name.startsWith('Profile '));

const read = (relativePath) => fs.readFileSync(path.resolve(relativePath), 'utf8');

test('ZET-UI-003: batch 4 pages do not add a narrow max-width container', () => {
    for (const [name, relativePath] of ALL_PAGES) {
        assert.doesNotMatch(
            read(relativePath),
            /\bmax-w-(?:3xl|4xl|5xl|6xl|7xl)\b/,
            `${name} must let AppLayout provide the full-width container`
        );
    }
});

test('ZET-UI-003: batch 4 pages keep headings compact', () => {
    for (const [name, relativePath] of ALL_PAGES) {
        assert.doesNotMatch(read(relativePath), /text-(?:3xl|4xl|5xl)\b/, `${name} must not use oversized headings`);
    }
});

test('ZET-UI-003: batch 4 pages keep restrained radii', () => {
    for (const [name, relativePath] of ALL_PAGES) {
        const source = read(relativePath);
        assert.doesNotMatch(source, /rounded-3xl/, `${name} must not use rounded-3xl`);
        assert.doesNotMatch(source, /rounded-\[2\.5rem\]/, `${name} must not use a 2.5rem radius`);
    }
});

test('ZET-UI-003: batch 4 pages use Lucide icons instead of emoji UI', () => {
    for (const [name, relativePath] of ALL_PAGES) {
        assert.doesNotMatch(read(relativePath), /\p{Extended_Pictographic}/u, `${name} must not render emoji UI`);
    }
});

test('ZET-UI-003: batch 4 top-level pages keep a fluid content wrapper', () => {
    for (const [name, relativePath] of TOP_LEVEL_PAGES) {
        assert.match(read(relativePath), /className="[^"]*\bw-full\b[^"]*"/, `${name} must keep a full-width content wrapper`);
    }
});

test('mobile-first: batch 4 top-level pages enforce a 44px minimum touch target', () => {
    for (const [name, relativePath] of TOP_LEVEL_PAGES) {
        const source = read(relativePath);
        assert.match(source, /\[&_button\]:min-h-\[44px\]/, `${name} must enforce 44px buttons`);
        assert.match(source, /\[&_a\]:min-h-\[44px\]/, `${name} must enforce 44px links`);
    }
});
