# 2026-12-06 — Workspace Touch-Target Batch (44px)

## Intent

Finish the remaining UI debt from the 2026-12-06 audit: five kinds of interactive control on four Zettly pages rendered 14–30px tall at 390px, below the mobile-first 44px minimum. The owner asked that this work be recorded on the Zettly calendar so it can be resumed tomorrow if unfinished.

## Calendar record

- Zettly Todo **#1450** — "Fix remaining sub-44px touch targets on Zettly workspace pages", due **2026-12-06**, focus 378, importance `important`, priority `not_urgent`, queue_state `backlog`.
- Description includes the explicit continuation instruction: resume on 2026-12-07 and reschedule if not finished today.
- Checklist: failing test, four page fixes, and verification/release.

## Defects and fixes

| Page | Control | Before | Fix |
|---|---|---|---|
| `/summary` | 7/30/90 Days pills | 24px | template gets `min-h-[44px]` + `inline-flex items-center` |
| `/summary` | Retrospectives link | 26px | `min-h-[44px]` + inline-flex |
| `/summary` | Open Today link | 17px | `min-h-[44px]` + inline-flex with `px-1` |
| `/todos` | Open/Completed tabs | 24px | template gets `min-h-[44px]` |
| `/todos` | New Todo (header and empty state) | 28px | `min-h-[44px]` on both links |
| `/todos` | Filters | 30px | `min-h-[44px]` |
| `/reports` | Daily/Weekly/Monthly tabs | 24px | template gets `min-h-[44px]` |
| `/priority` | Back to Today link | 14px | `min-h-[44px]` + inline-flex + `px-1` |

Every modified source file carries a matching `@zettly-code` annotation (`ZC-ZETTY-TOUCHTARGET-{SUMMARY,TODOS,REPORTS,PRIORITY}-001`).

## Verification

- `resources/js/__tests__/touchTargetsBatch.test.js`: 4 failing tests before the fix, 4/4 after.
- `npm run test:js`: 187/187 pass. PHPUnit: 828 tests / 4299 assertions, 1 skipped, OK. `npm run build`: success.
- Playwright at 390px, after: `/summary`, `/todos`, `/reports`, `/priority` each report `smallCount = 0` interactive elements below 44px and `scrollWidth = 390 = viewport`.
- Screenshots: `zettly-touchtarget-after-{summary,todos,reports,priority}-390.png`.
