# 2026-12-06 — Journal Page Gutters & Heading Scale

## Intent

Continue the Zettly UI audit on pages not yet covered. `/journal` was the clear outlier: at 390px its wrapper had **0px horizontal padding**, so the title, filter bar and timeline cards were flush against the viewport edge, and its h1 used a 20px hero scale.

## Audit context

At 390px, the remaining pages measured:

| Page | Gutters | h1 | Sub-44px controls |
|---|---|---|---|
| `/journal` | **0px** | 20px | 0 |
| `/draw` | 16px | 24px | 0 |
| `/graph` | full-screen canvas | n/a | 0 |
| `/manage/tags` | 16px | 24px | 0 |
| `/organizations` | 16px | 24px | 0 |
| `/profile` | 16px | 24px | 0 |

`/journal` was fixed first because zero gutters is the most severe readability defect. The 24px h1 on the other index pages is a separate, mechanical heading-scale batch.

## Change

- Wrapper: `w-full py-6 sm:py-8` → `w-full px-4 sm:px-6 py-4 space-y-4`.
- h1: `mt-3 text-xl sm:text-2xl` → `mt-2 text-lg font-semibold`.
- `@zettly-code ZC-ZETTY-JOURNAL-GUTTER-001` annotation added.
- Timeline layout, filters and 44px controls unchanged.

## Verification

- `resources/js/__tests__/journalPage.test.js`: 3 failing tests before the fix, 3/3 after.
- `npm run test:js`: 190/190 pass. PHPUnit: 828 tests / 4299 assertions, 1 skipped, OK. `npm run build`: success.
- Playwright: 390px `padL = padR = 16px`, h1 18px, `scrollWidth = 390 = viewport`; 1440px `padL = 24px`, `scrollWidth = 1440`.
- Screenshots: `zettly-audit2-journal-before-390.png`, `zettly-audit2-journal-after-390.png`, `zettly-audit2-journal-after-1440.png`.