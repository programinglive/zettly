import { test } from 'node:test';
import assert from 'node:assert';
import fs from 'fs';

import path from 'node:path';

const file = path.resolve('resources/js/Components/EisenhowerMatrix.jsx');
const src = fs.readFileSync(file, 'utf8');


test('drag grip is a labelled 44px target with visible keyboard focus', () => {
  assert.ok(
    src.includes('h-11 w-11'),
    'Expected the drag grip to be a 44px (h-11 w-11) touch/keyboard target'
  );
  assert.ok(
    src.includes('aria-label={`Drag ${todo.title}'),
    'Expected the drag grip to carry an accessible label naming the task'
  );
  assert.ok(
    src.includes('focus-visible:ring'),
    'Expected the drag grip to show a visible focus ring for keyboard users'
  );
});

test('card exposes a Move-to-quadrant control that shares the drag persistence path', () => {
  assert.ok(
    src.includes('QUADRANT_OPTIONS'),
    'Expected named quadrant options for the move control'
  );
  assert.ok(
    src.includes('aria-label={`Move ${todo.title} to quadrant`}'),
    'Expected a labelled move-to-quadrant control per card'
  );
  assert.ok(
    src.includes('min-h-[44px]'),
    'Expected the move control to meet the 44px touch target minimum'
  );
  assert.ok(
    src.includes('onMoveQuadrant') && src.includes('handleMoveToQuadrant'),
    'Expected the card move control to call the parent quadrant-move handler'
  );
  assert.ok(
    src.includes('const applyQuadrantMove') && src.includes('applyQuadrantMove('),
    'Expected drag-end and the move control to share one quadrant persistence helper'
  );
});
