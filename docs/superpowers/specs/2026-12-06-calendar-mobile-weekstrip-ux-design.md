# 2026-12-06 — Calendar Mobile Week Strip UX (Short Design)

## Intent

The calendar page must be scannable and operable with one thumb on a 390px phone. The previous "spacious" redesign removed a cramped 7-column micro-grid but replaced it with 31 stacked 88px cards, so the month overview required roughly 3500px of scrolling and navigation controls scrolled out of reach.

## Goals

- Give the phone layout weekly spatial context without shrinking touch targets.
- Keep month navigation visible while scrolling.
- Remove repeated empty-state noise (`0 scheduled`, chevrons) from every day row.
- Preserve the desktop month grid and the Weekly Focus Allocation editor unchanged.

## Non-goals / anti-goals

- No backend, database, or route changes.
- No new 7-column micro-grid on phones (theme names do not fit and targets become too small).
- No production deploy in this task; visual verification runs on the local dev server.

## Constraints

- `engineering/standards/ui-ux.yaml` (`ZET-UI-001`, `ZET-UI-002`): fluid full-width container and uniform typography scale.
- Mobile-first verification at 360–390px: no page-level horizontal scrolling, touch targets at least 44×44px.
- `@zettly-code` annotation required on the modified production source file.
- Source-string regression suite: `resources/js/__tests__/calendarPage.test.js`.

## Approaches considered

1. **Week strip + compact list (chosen)** — a snap-scrolling 7-day strip derived from the active week sits above 56px day rows grouped by week; the top bar is sticky and selection scrolls the inspector into view on phones. Moderate change, low risk, keeps every date reachable and adds spatial context.
2. **Compress the list only** — shrink cards to 56px, hide empty-state text, sticky header. Fastest and lowest risk, but the month remains an undifferentiated list with no weekly orientation.
3. **Full 7-column grid on phones** — shortest vertical scroll, but theme labels are truncated and touch targets shrink below the comfortable minimum. This is exactly what the 2026-12-05 redesign moved away from, so it was rejected.

## Decisions

- `weekDays` is the 7-day slice containing the active date; it powers the phone strip and Week view, so the strip and the list stay in sync.
- Phone day rows show a theme-colour dot, the full theme name, and a count only when there are scheduled todos; no chevron.
- The inspector moves below the list on phones (`order-2`) and is revealed with `scrollIntoView` when a day is tapped; desktop ordering is unchanged.
- Desktop day cells become real `<button>` elements with `aria-label`/`aria-pressed` for keyboard access; visual layout is unchanged.
- The week strip scrollbar is hidden inside its own container; the page itself must never scroll horizontally.

## Verification evidence

- `node --test resources/js/__tests__/calendarPage.test.js`: 9/9 pass (4 new tests failed before implementation).
- `npm run test:js`: 178/178 pass. `npm run build`: success.
- `php -d xdebug.mode=off vendor/bin/phpunit --testsuite=Unit,Feature`: 828 tests, 4299 assertions, 1 skipped, OK.
- Playwright at 390px: before `main.scrollHeight = 3527px`, after `2642px`; document scroll width equals 390px (no horizontal scroll); zero buttons shorter than 44px.
- Playwright at 1440px: desktop grid unchanged; screenshots saved as `zettly-calendar-uiqa-before-1440.png` and `zettly-calendar-uiqa-after-1440.png`.
