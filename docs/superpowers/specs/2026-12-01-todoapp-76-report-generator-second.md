# Bugfix Spec: Sentry TODOAPP-76 (`Collection::second` in `ReportGenerator`)

## Root Cause

`App\Services\ReportGenerator::summarize()` (`app/Services/ReportGenerator.php`) formats the active machines phrase across three branches:

- `1` machine: `$machines->first()`
- `2` machines: `$machines->first()` and `$machines->last()`
- `3+` machines: called `$machines->second()`, which does not exist on `Illuminate\Support\Collection` and threw `BadMethodCallException: Method Illuminate\Support\Collection::second does not exist.` (Sentry `TODOAPP-76`, 3 events at the 2026-11-30 23:55 WIB daily/monthly cutoff).

## Fix

- Replaced `$machines->second()` with positional `$machines->values()->get(1)` and singular/plural wording (`1 more machine` vs `N more machines`).
- Added `@zettly-code ZC-ZETTLY-REPORT-GEN-001` bugfix annotation on `App\Services\ReportGenerator`.
- Added strict TDD regression tests in `tests/Unit/ReportGeneratorTest.php` covering 3 distinct machines (singular) and 4 distinct machines (plural).

## Verification

- TDD Red: `tests/Unit/ReportGeneratorTest.php` failed on the 2 new tests with `BadMethodCallException: Method Illuminate\Support\Collection::second does not exist.` at `app/Services/ReportGenerator.php:505`.
- TDD Green: `tests/Unit/ReportGeneratorTest.php` passed (`27 tests, 68 assertions`).
- Report test suites (Unit + Feature, 11 files): `100 tests, 518 assertions` passed.
- Full PHPUnit suite (`vendor/bin/phpunit`, 828 tests): 826 passed, 1 skipped, 1 pre-existing intermittent `DashboardPayloadTest` 512/513-byte Faker prop-size flake; `DashboardPayloadTest` passed standalone (`8 tests, 106 assertions`).
- `npm run test`: `test:js` (`171/171`) and `test:cli` (`35/35`) passed.
