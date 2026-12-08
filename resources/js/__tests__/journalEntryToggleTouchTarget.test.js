import test from 'node:test';
import assert from 'node:assert/strict';
import fs from 'node:fs';
import path from 'node:path';

/**
 * ZET-UI-005: the Journal entry expand/collapse control.
 *
 * The live 390px audit measured the "Show full entry (N characters)" button at
 * roughly 180x16 px. Sixteen pixels of height is well below the 44px minimum
 * touch target the workspace standard requires, so on a phone the control is
 * easy to miss and hard to hit. Every other page in the workspace already
 * enforces the minimum through the [&_button]:min-h-[44px] wrapper pattern.
 *
 * The button must keep its accessible label and must not become a full-width
 * block that would compete with the entry text.
 */

const JOURNAL = 'resources/js/Pages/Journal/Index.jsx';
const source = fs.readFileSync(path.resolve(JOURNAL), 'utf8');

test('ZET-UI-005: journal entry toggle declares a 44px minimum touch height', () => {
    assert.match(
        source,
        /min-h-\[44px\]/,
        'the expand/collapse control must declare min-h-[44px] so it meets the touch-target minimum',
    );
});

test('ZET-UI-005: journal entry toggle keeps its descriptive labels', () => {
    assert.match(source, /Show full entry \(/, 'the expand label must stay descriptive');
    assert.match(source, /Hide full entry/, 'the collapse label must stay descriptive');
});

test('ZET-UI-005: journal entry toggle keeps an inline flex alignment', () => {
    const buttonBlock = source.slice(source.indexOf('Show full entry (') - 600, source.indexOf('Show full entry ('));
    assert.match(buttonBlock, /inline-flex/, 'the toggle must stay inline-flex so it does not stretch full width');
    assert.match(buttonBlock, /items-center/, 'the toggle label must stay vertically centred in the larger hit area');
});
