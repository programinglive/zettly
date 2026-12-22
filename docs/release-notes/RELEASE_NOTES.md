# Zettly Release Notes (Compact)

Centralized history of notable changes, fixes, and enhancements to the Zettly platform. See [Full Release Notes](RELEASE_NOTES_FULL.md) for detailed per-version documentation.

## Version History

| Version | Date | Highlights |
|---------|------|------------|
| 1.12.5 | 2026-12-22 | **storage:** use UBLA visibility handler for GCS disk (c489b19) |
| 1.12.4 | 2026-12-22 | **storage:** write GCS attachments without legacy ACL (UBLA) (446ea40) |
| 1.12.3 | 2026-12-22 | **storage:** write GCS attachments without legacy ACL (UBLA) (446ea40) |
| 1.12.2 | 2026-12-22 | **sentry:** handle unreachable sync, notes sequences, attachment writes (ebe33d3) |
| 1.12.1 | 2026-12-18 | **calendar:** show Recommended backlog above Scheduled (c28dd8b) |
| 1.12.0 | 2026-12-18 | **calendar:** place completed todos on Asia/Jakarta completion date (5e52c83) |
| 1.11.19 | 2026-12-16 | **deps:** adopt zettly-editor 1.0.3 for shipped-CSS a11y fallback (09a6882), closes #21 #80 |
| 1.11.18 | 2026-12-15 | **build:** scan zettly-editor dist in Tailwind content (35b3c7e) |
| 1.11.17 | 2026-12-15 | **deps:** adopt zettly-editor 1.0.2 for inserter touch target and focus ring (4172e88), closes #20 |
| 1.11.16 | 2026-12-15 | **deploy:** require matching marker before skipping deploy (4f1aba4) |
| 1.11.15 | 2026-12-15 | **deps:** update zettly-editor to 1.0.1 (36872a0), closes programinglive/zettly-editor#17 |
| 1.11.14 | 2026-12-15 | **matrix:** make quadrant moves keyboard-accessible (a7a9adf), closes #74 |
| 1.11.13 | 2026-12-15 | **agent:** record deletion of leftover coding-agent GCP resources (15368e3) |
| 1.11.12 | 2026-12-10 | **agent:** pause coding-agent pilot after VM deletion (7d5f941) |
| 1.11.11 | 2026-12-08 | **calendar:** add compact week strip and sticky controls on phones (3f9854d) |
| 1.11.10 | 2026-12-06 | **journal:** restore fluid gutters and compact heading scale (31e75fe) |
| 1.11.9 | 2026-12-06 | **ui:** raise workspace controls to 44px touch targets (cf202b6) |
| 1.11.8 | 2026-12-06 | **habits:** align page with compact workspace UI standard (3b90ab4) |
| 1.11.7 | 2026-12-06 | **calendar:** add compact week strip and sticky controls on phones (3f9854d) |
| 1.11.6 | 2026-12-05 | **calendar:** let day task chips wrap instead of clipping (#72) (9b50b20) |
| 1.11.5 | 2026-12-05 | **calendar:** give phone and desktop real breathing room (#71) (a0dcaca) |
| 1.11.4 | 2026-12-05 | **calendar:** make month view readable on phone (#70) (e8c84df) |
| 1.11.3 | 2026-12-01 | **reports:** avoid missing Collection::second() when summarizing 3+ machines (abf9cd2) |
| 1.11.2 | 2026-11-29 | **notes:** add canonical notes API and mirror legacy notes (4cdbc54) |
| 1.11.1 | 2026-11-29 | **db:** rename task child tables with compatibility views (330cac9) |
| 1.11.0 | 2026-11-29 | **db:** split tasks and notes schema with compatibility aliases (5b7bbe0) |
| 1.10.31 | 2026-11-29 | **ui:** align batch 4 pages with ZET-UI-003 (f26c7e6) |
| 1.10.30 | 2026-11-29 | **ui:** align batch 2 pages with ZET-UI-003 (0461cdf) |
| 1.10.29 | 2026-11-28 | **zettly-code:** add @zettly-code annotation on DashboardController (50d2750) |
| 1.10.28 | 2026-11-27 | **sentry:** skip claimed or recently completed issues in P0 sync and expose ai_claim (91e7195) |
| 1.10.27 | 2026-11-26 | **test:** update PlaywrightSmokeTest login redirect assertion to summary.index (cdaa545) |
| 1.10.26 | 2026-11-26 | **npm:** add 6-hour npm Support #5040981 monitor with Todo feedback (7a89ed5) |
| 1.10.25 | 2026-11-25 | **sentry:** add scheduled 5-minute P0 auto-preemption for erp.beautyworld.co.id (`zettly:sentry-p0-sync`) |
| 1.10.24 | 2026-11-25 | **sentry:** eager-load DayPlanner todo (TODOAPP-70), guard retrospective user FK (TODOAPP-6Y), and exclude interactive Tinker/CLI parse errors |
| 1.10.23 | 2026-11-23 | **intelligence:** exclude superseded failed agent jobs and reconcile improvements (a18f675) |
| 1.10.22 | 2026-11-23 | **engineering:** add central zettly-code graph cloud sync and dashboard metrics (96ba34e) |
| 1.10.21 | 2026-11-22 | **engineering:** integrate open-source zettly-code into registry and docs (54bdfbe) |
| 1.10.20 | 2026-11-22 | **classify:** move typePlan and areaPlan definition before null check (100491f) |
| 1.10.19 | 2026-11-22 | **classify:** normalize stale tags on unclassified items and add todos regex (697cc77) |
| 1.10.18 | 2026-11-22 | **classify:** inspect archived tasks to normalize legacy tags (6f03a2e) |
| 1.10.17 | 2026-11-22 | **filters:** scope faceted tags to active view and eliminate tipe:todo (a639ab6) |
| 1.10.16 | 2026-11-22 | **filters:** enable multi-tag AND intersection across Area, Type, and Source (66ed3a3) |
| 1.10.15 | 2026-11-22 | **tags:** eliminate vague area:dev tags and add tasks/notes schema spec (3a04470) |
| 1.10.14 | 2026-11-22 | **tags:** eliminate tipe:other and enforce explicit canonical work types (e8fa663) |
| 1.10.13 | 2026-11-22 | **ui:** add /notes split view, /todos/{id} 2-col revamp, and ZET-UI-003 (836390d) |
| 1.10.12 | 2026-11-22 | **todos:** add email-style master-detail split view and Open-first default (5dcf809) |
| 1.10.11 | 2026-11-22 | **notes:** extend Zettelkasten canonical auto-tagging to notes (2883bb2) |
| 1.10.10 | 2026-11-22 | **notes:** overhaul /notes into calm Zettelkasten knowledge library (338eae0) |
| 1.10.9 | 2026-11-22 | **todos:** overhaul /todos into calm human-centered task workspace (d2df330) |
| 1.10.8 | 2026-11-22 | **summary:** select description and complete canonical project classification (3e49737) |
| 1.10.7 | 2026-11-22 | **summary:** add canonical Zettelkasten project classifier, CLI, and auto-tagging (9b90d1a) |
| 1.10.6 | 2026-11-22 | **priority:** fix warnings rendering, explain modal fields, and 1-click Today pinning (639550e) |
| 1.10.5 | 2026-11-22 | **summary:** make /summary default landing page for authenticated users (f4b9d89) |
| 1.10.4 | 2026-11-22 | **summary:** add executive summary dashboard with project charts and CLI (91dfec3) |
| 1.10.3 | 2026-11-22 | **dashboard:** keep Today external schedule and retrospective payload strictly bounded (0815bdf) |
| 1.10.2 | 2026-11-22 | **today:** add human retrospectives, calendar external waiting, and technical reports page (c61a200) |
| 1.9.5 | 2026-11-22 | **ui:** prevent horizontal overflow on tablet viewports with min-w-0 (61fe7fd) |
| 1.9.4 | 2026-11-22 | **ui:** compact ModeToggle and optimize Today page density and UX (13fd710) |
| 1.9.3 | 2026-11-22 | **ui:** unify sidebar text-sm sizing and organize grouped navigation (ad4dade) |
| 1.9.2 | 2026-11-22 | **ui:** show version and commit hash in layout and enable PWA autoUpdate (078f929) |
| 1.9.1 | 2026-11-22 | **ui:** standardize full-width Notion-style compact layout and typography (fbaf9cf) |
| 1.9.0 | 2026-11-22 | **intelligence:** add V1.9 effectiveness measurement loop and guarded autonomous dispatch (880b21d) |
| 1.8.0 | 2026-11-22 | **intelligence:** auto-promote safe high-priority improvements to Pareto Priority Queue (b7fd85b) |
| 1.5.4 | 2026-11-20 | **build:** make npm run build atomic to prevent missing Vite manifest during deploy (#65) (ece16e9) |
| 1.5.3 | 2026-11-19 | **security:** patch Dependabot alerts #300, #299, #297 and composer advisories (#64) (41ce6ca) |
| 1.5.2 | 2026-11-19 | **priority:** integrate weekly focus day-theme allocation into PriorityEngine, PriorityQueueBuilder, and DayPlanner (8e55bb6) |
| 1.5.1 | 2026-11-18 | **api:** support tag name in byTag, make event append idempotent, and fix auto-release cli flag (90c6e96) |
| 1.5.0 | 2026-11-18 | **calendar:** add weekly focus allocation calendar, CLI, and compact Notion UI (4cde6a3) |
| 1.4.5 | 2026-11-18 | **security:** resolve all npm audit vulnerabilities in graph-service (e8b5d3c) |
| 1.4.4 | 2026-11-18 | **ai:** explicitly configure coding_agent.models in CodingAgentPromptTest ca0c4a5 |
| 1.4.3 | 2026-11-18 | **ci:** add gitleaks secret scanning to prevent credential leaks 113eff7 |
| 1.4.2 | 2026-11-18 | **today:** apply Notion-style compact layout to Today and FocusGreeting f4612e3 |
| 1.4.1 | 2026-11-18 | **broadcasting:** re-enable authenticated /broadcasting/auth route 0eb55aa |
| 1.4.0 | 2026-11-18 | **ops:** add deploy marker accuracy, scheduled CI/CD sync, and CLI Auth Broker fd533bf |
| 1.3.1 | 2026-11-18 | **engineering:** select actual CodingAgentJob columns in registry c881eb1 |
| 1.3.0 | 2026-11-18 | **engineering:** add Engineering Control Center with drift and CI/CD timeline e86a703 |
| 1.2.0 | 2026-11-18 | **plan:** record approved Work Memory consolidation design and P0 implementation plan 09e6bfe |
| 1.1.0 | 2026-11-15 | **release:** adopt commiter release v2 (8445f43) |
| 0.12.42 | 2026-11-11 | **release:** record v0.12.41 release notes (97b9c1f) |
| 0.12.41 | 2026-11-11 | **focus:** list every active focus on the dashboard (fe28824) |
| 0.12.40 | 2026-11-11 | **deploy:** chown storage in whichever stage runs, not only the reset stage (81b1ffe) |
| 0.12.39 | 2026-11-11 | **deploy:** hand storage back to the web user after the root git reset (e8f7bfb) |
| 0.12.38 | 2026-11-11 | **focus:** add the focus board endpoint and page (2bfb4cb) |
| 0.12.37 | 2026-11-11 | **focus:** add the focus board endpoint and page (2bfb4cb) |
| 0.12.36 | 2026-11-11 | **deploy:** explain the two-stage re-exec in the script header (9e39478) |
| 0.12.35 | 2026-11-11 | **deploy:** remove the first temp copy when the script re-executes (a3ee545) |
| 0.12.34 | 2026-11-11 | explain why the deploy script re-executes the shipped version (0ad3fe1) |
| 0.12.33 | 2026-11-11 | **deploy:** run the deploy script shipped by the target release, not the previous one (9383441) |
| 0.12.32 | 2026-11-11 | **deploy:** restart queue workers so a release actually runs the new job code (a10d868) |
| 0.12.31 | 2026-11-11 | **reports:** stop the queue worker failing to resolve the report job handler (247485a) |
| 0.12.30 | 2026-11-11 | document the tag auto-deploy path to bw-app (38249ff) |
| 0.12.29 | 2026-11-11 | pin every workflow to the bw-tools runner and add a test pipeline (9543a5e) |
| 0.12.28 | 2026-11-11 | **graph:** declare services.graph.enabled so GRAPH_SERVICE_ENABLED takes effect (0a47d9e) |
| 0.12.27 | 2026-11-11 | **api:** add paginated tag-scoped todo listing endpoint (d7358ab) |
| 0.12.26 | 2026-11-10 | **release:** record v0.12.25 release notes (a779529) |
| 0.12.25 | 2026-11-10 | **agent:** consolidate Factory engineering hub features into Zettly (05643e3) |
| 0.12.24 | 2026-11-10 | **agent:** add real-time worker execution phases, live status banner, and accelerated polling (0d667bd) |
| 0.12.22 | 2026-11-10 | **release:** record v0.12.21 release notes (eb18506) |
| 0.12.21 | 2026-11-10 | **agent:** add AI magic wand prompt generator and enhancer (5689f64) |
| 0.12.17 | 2026-11-10 | record v0.12.16 release notes entry (55e8cb0) |
| 0.12.16 | 2026-11-10 | **agent:** configure custom model provider and env key for kenari codex worker (#23) (2595d59) |
| 0.12.15 | 2026-11-10 | **agent:** allow worker user to execute installed node and codex CLIs (#21) (307e08d) |
| 0.12.14 | 2026-11-10 | Owner-only coding agent control plane and private VM worker pilot |
| 0.12.13 | 2026-11-09 | record v0.12.12 release notes entry (70b7c9f) |
| 0.12.12 | 2026-11-09 | record v0.12.11 release notes entry (e6bca63) |
| 0.12.11 | 2026-11-09 | record v0.12.10 release notes entry (ccb1a4f) |
| 0.12.10 | 2026-11-09 | record v0.12.9 release notes entry (03ed672) |
| 0.12.9 | 2026-11-09 | **reports:** structured report_summaries recap store with visuals and backfill (287a2d8) |
| 0.12.8 | 2026-11-09 | record v0.12.7 release notes and guard the legacy report link (fa693b2) |
| 0.12.7 | 2026-11-09 | **cli:** add checklist subtasks, related links, attachments, and status shortcuts (bb996a0) |
| 0.12.5 | 2026-11-07 | cleanup after release (a8afd3a) |
| 0.12.4 | 2026-01-21 | cleanup after release (a4042cb) |
| 0.12.3 | 2026-01-02 | cleanup after release (e340f2d) |
| 0.12.2 | 2026-01-02 | resolve test failures in DrawGalleryTest and boardWorkspace.test.js (32cfdd2) |
| 0.12.1 | 2026-01-02 | cleanup after release (95c25c5) |
| 0.12.0 | 2026-01-01 | See CHANGELOG for details. |
| 0.11.14 | 2026-01-01 | revamp profile settings with minimal black/white design (7643e35) |

| 0.11.13 | 2026-01-01 | cleanup post release (215a8aa) |
| 0.11.12 | 2025-12-28 | **gemini:** enhance chat UI and live tests (982f1aa) |
| 0.11.11 | 2025-12-24 | **graph:** allow production origin in graph service CORS (d74cc20) |
| 0.11.10 | 2025-12-24 | **graph:** add flexible URL config for production websocket and api (3efeec4) |
| 0.11.9 | 2025-12-24 | **build:** make husky optional during installation to avoid server build failures (4dba928) |
| 0.11.8 | 2025-12-24 | **pwa:** improve install prompt behavior and fix search input accessibility (e422dbc) |
| 0.11.7 | 2025-12-24 | **tooling:** setup commiter and clean tsconfig types (e0f31ff) |
| 0.11.6 | 2025-12-07 | update documentation 0.11.5 (0efb951) |
| 0.11.5 | 2025-12-02 | use standard vite build command to ensure env vars are loaded (e503e8d) |
| 0.11.4 | 2025-12-02 | force https scheme in production (c4a9d9d) |
| 0.11.3 | 2025-12-02 | make husky installation optional in production (78f27cc) |
| 0.11.2 | 2025-12-02 | add database sync command for production to local sync (29fb811) |
| 0.11.1 | 2025-12-02 | cleanup project structure and update dependencies (85858e5) |
| 0.10.21 | 2025-11-27 | **feat:** Focus edit functionality and history auto-update |
| 0.10.20 | 2025-11-26 | **fix:** CSRF token mismatch - Refactored to use Axios with cookie-based CSRF protection |
| 0.10.19 | 2025-11-22 | **deps-dev:** bump js-yaml from 4.1.0 to 4.1.1 (754d0f7) |





















































































































## 1.12.5

Released on **2026-12-22**.

- **storage:** use UBLA visibility handler for GCS disk (c489b19)
- **storage:** write GCS attachments without legacy ACL (UBLA) (446ea40)
- **sentry:** handle unreachable sync, notes sequences, attachment writes (ebe33d3)
- **calendar:** show Recommended backlog above Scheduled (c28dd8b)
- **git:** ignore local dev-workflow artifacts (bca4199)

## 1.12.4

Released on **2026-12-22**.

- **storage:** write GCS attachments without legacy ACL (UBLA) (446ea40)
- **sentry:** handle unreachable sync, notes sequences, attachment writes (ebe33d3)
- **calendar:** show Recommended backlog above Scheduled (c28dd8b)
- **git:** ignore local dev-workflow artifacts (bca4199)

## 1.12.3

Released on **2026-12-22**.

- **storage:** write GCS attachments without legacy ACL (UBLA) (446ea40)
- **sentry:** handle unreachable sync, notes sequences, attachment writes (ebe33d3)
- **calendar:** show Recommended backlog above Scheduled (c28dd8b)
- **git:** ignore local dev-workflow artifacts (bca4199)

## 1.12.2

Released on **2026-12-22**.

- **sentry:** handle unreachable sync, notes sequences, attachment writes (ebe33d3)
- **calendar:** show Recommended backlog above Scheduled (c28dd8b)
- **git:** ignore local dev-workflow artifacts (bca4199)

## 1.12.1

Released on **2026-12-18**.

- **calendar:** show Recommended backlog above Scheduled (c28dd8b)
- **git:** ignore local dev-workflow artifacts (bca4199)

## 1.12.0

Released on **2026-12-18**.

- **calendar:** place completed todos on Asia/Jakarta completion date (5e52c83)
- **deps:** adopt zettly-editor 1.0.3 for shipped-CSS a11y fallback (09a6882), closes #21 #80
- **build:** scan zettly-editor dist in Tailwind content (35b3c7e)
- **deps:** adopt zettly-editor 1.0.2 for inserter touch target and focus ring (4172e88), closes #20
- **deploy:** require matching marker before skipping deploy (4f1aba4)
- **deps:** update zettly-editor to 1.0.1 (36872a0), closes programinglive/zettly-editor#17
- **dashboard:** anchor today in Asia/Jakarta timezone (6c552f2)
- **matrix:** make quadrant moves keyboard-accessible (a7a9adf), closes #74
- **deps:** sync lockfile for graphology-types (a38c93f)
- **agent:** record deletion of leftover coding-agent GCP resources (15368e3)
- **notifications:** add anti-ban rate-limited WAHA WhatsApp alerts for new Todos (f27a52f)
- **notifications:** add behavioral anti-ban safeguards to WAHA alerts (6ebfce8)
- sync lockfile metadata flags (ef1b436)
- **coding-agent:** refresh Kenari free-model allowlist (2c3927a)
- **agent:** pause coding-agent pilot after VM deletion (7d5f941)
- **calendar:** add compact week strip and sticky controls on phones (3f9854d)
- **release:** v1.11.10 (23ffbc4)
- **release:** v1.11.4 (a100b5c)
- **release:** v1.11.5 (ea4d363)
- **release:** v1.11.6 (5fc16bd)
- **release:** v1.11.7 (63318d9)
- **release:** v1.11.8 (eef408a)
- **release:** v1.11.9 (7a7be3c)
- **calendar:** give phone and desktop real breathing room (#71) (a0dcaca)
- **calendar:** let day task chips wrap instead of clipping (#72) (9b50b20)
- **calendar:** make month view readable on phone (#70) (e8c84df)
- **calendar:** restore horizontal gutters and fit week strip on phones (6eb6b50)
- **habits:** align page with compact workspace UI standard (3b90ab4)
- **journal:** give the entry expand toggle a 44px touch target (#73) (281f1bb)
- **journal:** restore fluid gutters and compact heading scale (31e75fe)
- **ui:** raise workspace controls to 44px touch targets (cf202b6)
- **journal:** restore fluid gutters and compact heading scale (31e75fe)
- **ui:** raise workspace controls to 44px touch targets (cf202b6)
- **habits:** align page with compact workspace UI standard (3b90ab4)
- **calendar:** add compact week strip and sticky controls on phones (3f9854d)
- **calendar:** restore horizontal gutters and fit week strip on phones (6eb6b50)
- **calendar:** let day task chips wrap instead of clipping (#72) (9b50b20)
- **calendar:** give phone and desktop real breathing room (#71) (a0dcaca)
- **calendar:** make month view readable on phone (#70) (e8c84df)
- **reports:** avoid missing Collection::second() when summarizing 3+ machines (abf9cd2)
- **notes:** add canonical notes API and mirror legacy notes (4cdbc54)
- **db:** rename task child tables with compatibility views (330cac9)

## 1.11.19

Released on **2026-12-16**.

- **deps:** adopt zettly-editor 1.0.3 for shipped-CSS a11y fallback (09a6882), closes #21 #80
- **build:** scan zettly-editor dist in Tailwind content (35b3c7e)
- **deps:** adopt zettly-editor 1.0.2 for inserter touch target and focus ring (4172e88), closes #20
- **deploy:** require matching marker before skipping deploy (4f1aba4)
- **deps:** update zettly-editor to 1.0.1 (36872a0), closes programinglive/zettly-editor#17
- **dashboard:** anchor today in Asia/Jakarta timezone (6c552f2)
- **matrix:** make quadrant moves keyboard-accessible (a7a9adf), closes #74
- **deps:** sync lockfile for graphology-types (a38c93f)
- **agent:** record deletion of leftover coding-agent GCP resources (15368e3)
- **notifications:** add anti-ban rate-limited WAHA WhatsApp alerts for new Todos (f27a52f)
- **notifications:** add behavioral anti-ban safeguards to WAHA alerts (6ebfce8)
- sync lockfile metadata flags (ef1b436)
- **coding-agent:** refresh Kenari free-model allowlist (2c3927a)
- **agent:** pause coding-agent pilot after VM deletion (7d5f941)
- **calendar:** add compact week strip and sticky controls on phones (3f9854d)
- **release:** v1.11.10 (23ffbc4)
- **release:** v1.11.4 (a100b5c)
- **release:** v1.11.5 (ea4d363)
- **release:** v1.11.6 (5fc16bd)
- **release:** v1.11.7 (63318d9)
- **release:** v1.11.8 (eef408a)
- **release:** v1.11.9 (7a7be3c)
- **calendar:** give phone and desktop real breathing room (#71) (a0dcaca)
- **calendar:** let day task chips wrap instead of clipping (#72) (9b50b20)
- **calendar:** make month view readable on phone (#70) (e8c84df)
- **calendar:** restore horizontal gutters and fit week strip on phones (6eb6b50)
- **habits:** align page with compact workspace UI standard (3b90ab4)
- **journal:** give the entry expand toggle a 44px touch target (#73) (281f1bb)
- **journal:** restore fluid gutters and compact heading scale (31e75fe)
- **ui:** raise workspace controls to 44px touch targets (cf202b6)
- **journal:** restore fluid gutters and compact heading scale (31e75fe)
- **ui:** raise workspace controls to 44px touch targets (cf202b6)
- **habits:** align page with compact workspace UI standard (3b90ab4)
- **calendar:** add compact week strip and sticky controls on phones (3f9854d)
- **calendar:** restore horizontal gutters and fit week strip on phones (6eb6b50)
- **calendar:** let day task chips wrap instead of clipping (#72) (9b50b20)
- **calendar:** give phone and desktop real breathing room (#71) (a0dcaca)
- **calendar:** make month view readable on phone (#70) (e8c84df)
- **reports:** avoid missing Collection::second() when summarizing 3+ machines (abf9cd2)
- **notes:** add canonical notes API and mirror legacy notes (4cdbc54)
- **db:** rename task child tables with compatibility views (330cac9)

## 1.11.18

Released on **2026-12-15**.

- **build:** scan zettly-editor dist in Tailwind content (35b3c7e)
- **deps:** adopt zettly-editor 1.0.2 for inserter touch target and focus ring (4172e88), closes #20
- **deploy:** require matching marker before skipping deploy (4f1aba4)
- **deps:** update zettly-editor to 1.0.1 (36872a0), closes programinglive/zettly-editor#17
- **dashboard:** anchor today in Asia/Jakarta timezone (6c552f2)
- **matrix:** make quadrant moves keyboard-accessible (a7a9adf), closes #74
- **deps:** sync lockfile for graphology-types (a38c93f)
- **agent:** record deletion of leftover coding-agent GCP resources (15368e3)
- **notifications:** add anti-ban rate-limited WAHA WhatsApp alerts for new Todos (f27a52f)
- **notifications:** add behavioral anti-ban safeguards to WAHA alerts (6ebfce8)
- sync lockfile metadata flags (ef1b436)
- **coding-agent:** refresh Kenari free-model allowlist (2c3927a)
- **agent:** pause coding-agent pilot after VM deletion (7d5f941)
- **calendar:** add compact week strip and sticky controls on phones (3f9854d)
- **release:** v1.11.10 (23ffbc4)
- **release:** v1.11.4 (a100b5c)
- **release:** v1.11.5 (ea4d363)
- **release:** v1.11.6 (5fc16bd)
- **release:** v1.11.7 (63318d9)
- **release:** v1.11.8 (eef408a)
- **release:** v1.11.9 (7a7be3c)
- **calendar:** give phone and desktop real breathing room (#71) (a0dcaca)
- **calendar:** let day task chips wrap instead of clipping (#72) (9b50b20)
- **calendar:** make month view readable on phone (#70) (e8c84df)
- **calendar:** restore horizontal gutters and fit week strip on phones (6eb6b50)
- **habits:** align page with compact workspace UI standard (3b90ab4)
- **journal:** give the entry expand toggle a 44px touch target (#73) (281f1bb)
- **journal:** restore fluid gutters and compact heading scale (31e75fe)
- **ui:** raise workspace controls to 44px touch targets (cf202b6)
- **journal:** restore fluid gutters and compact heading scale (31e75fe)
- **ui:** raise workspace controls to 44px touch targets (cf202b6)
- **habits:** align page with compact workspace UI standard (3b90ab4)
- **calendar:** add compact week strip and sticky controls on phones (3f9854d)
- **calendar:** restore horizontal gutters and fit week strip on phones (6eb6b50)
- **calendar:** let day task chips wrap instead of clipping (#72) (9b50b20)
- **calendar:** give phone and desktop real breathing room (#71) (a0dcaca)
- **calendar:** make month view readable on phone (#70) (e8c84df)
- **reports:** avoid missing Collection::second() when summarizing 3+ machines (abf9cd2)
- **notes:** add canonical notes API and mirror legacy notes (4cdbc54)
- **db:** rename task child tables with compatibility views (330cac9)

## 1.11.17

Released on **2026-12-15**.

- **deps:** adopt zettly-editor 1.0.2 for inserter touch target and focus ring (4172e88), closes #20
- **deploy:** require matching marker before skipping deploy (4f1aba4)
- **deps:** update zettly-editor to 1.0.1 (36872a0), closes programinglive/zettly-editor#17
- **dashboard:** anchor today in Asia/Jakarta timezone (6c552f2)
- **matrix:** make quadrant moves keyboard-accessible (a7a9adf), closes #74
- **deps:** sync lockfile for graphology-types (a38c93f)
- **agent:** record deletion of leftover coding-agent GCP resources (15368e3)
- **notifications:** add anti-ban rate-limited WAHA WhatsApp alerts for new Todos (f27a52f)
- **notifications:** add behavioral anti-ban safeguards to WAHA alerts (6ebfce8)
- sync lockfile metadata flags (ef1b436)
- **coding-agent:** refresh Kenari free-model allowlist (2c3927a)
- **agent:** pause coding-agent pilot after VM deletion (7d5f941)
- **calendar:** add compact week strip and sticky controls on phones (3f9854d)
- **release:** v1.11.10 (23ffbc4)
- **release:** v1.11.4 (a100b5c)
- **release:** v1.11.5 (ea4d363)
- **release:** v1.11.6 (5fc16bd)
- **release:** v1.11.7 (63318d9)
- **release:** v1.11.8 (eef408a)
- **release:** v1.11.9 (7a7be3c)
- **calendar:** give phone and desktop real breathing room (#71) (a0dcaca)
- **calendar:** let day task chips wrap instead of clipping (#72) (9b50b20)
- **calendar:** make month view readable on phone (#70) (e8c84df)
- **calendar:** restore horizontal gutters and fit week strip on phones (6eb6b50)
- **habits:** align page with compact workspace UI standard (3b90ab4)
- **journal:** give the entry expand toggle a 44px touch target (#73) (281f1bb)
- **journal:** restore fluid gutters and compact heading scale (31e75fe)
- **ui:** raise workspace controls to 44px touch targets (cf202b6)
- **journal:** restore fluid gutters and compact heading scale (31e75fe)
- **ui:** raise workspace controls to 44px touch targets (cf202b6)
- **habits:** align page with compact workspace UI standard (3b90ab4)
- **calendar:** add compact week strip and sticky controls on phones (3f9854d)
- **calendar:** restore horizontal gutters and fit week strip on phones (6eb6b50)
- **calendar:** let day task chips wrap instead of clipping (#72) (9b50b20)
- **calendar:** give phone and desktop real breathing room (#71) (a0dcaca)
- **calendar:** make month view readable on phone (#70) (e8c84df)
- **reports:** avoid missing Collection::second() when summarizing 3+ machines (abf9cd2)
- **notes:** add canonical notes API and mirror legacy notes (4cdbc54)
- **db:** rename task child tables with compatibility views (330cac9)

## 1.11.16

Released on **2026-12-15**.

- **deploy:** require matching marker before skipping deploy (4f1aba4)
- **deps:** update zettly-editor to 1.0.1 (36872a0), closes programinglive/zettly-editor#17
- **dashboard:** anchor today in Asia/Jakarta timezone (6c552f2)
- **matrix:** make quadrant moves keyboard-accessible (a7a9adf), closes #74
- **deps:** sync lockfile for graphology-types (a38c93f)
- **agent:** record deletion of leftover coding-agent GCP resources (15368e3)
- **notifications:** add anti-ban rate-limited WAHA WhatsApp alerts for new Todos (f27a52f)
- **notifications:** add behavioral anti-ban safeguards to WAHA alerts (6ebfce8)
- sync lockfile metadata flags (ef1b436)
- **coding-agent:** refresh Kenari free-model allowlist (2c3927a)
- **agent:** pause coding-agent pilot after VM deletion (7d5f941)
- **calendar:** add compact week strip and sticky controls on phones (3f9854d)
- **release:** v1.11.10 (23ffbc4)
- **release:** v1.11.4 (a100b5c)
- **release:** v1.11.5 (ea4d363)
- **release:** v1.11.6 (5fc16bd)
- **release:** v1.11.7 (63318d9)
- **release:** v1.11.8 (eef408a)
- **release:** v1.11.9 (7a7be3c)
- **calendar:** give phone and desktop real breathing room (#71) (a0dcaca)
- **calendar:** let day task chips wrap instead of clipping (#72) (9b50b20)
- **calendar:** make month view readable on phone (#70) (e8c84df)
- **calendar:** restore horizontal gutters and fit week strip on phones (6eb6b50)
- **habits:** align page with compact workspace UI standard (3b90ab4)
- **journal:** give the entry expand toggle a 44px touch target (#73) (281f1bb)
- **journal:** restore fluid gutters and compact heading scale (31e75fe)
- **ui:** raise workspace controls to 44px touch targets (cf202b6)
- **journal:** restore fluid gutters and compact heading scale (31e75fe)
- **ui:** raise workspace controls to 44px touch targets (cf202b6)
- **habits:** align page with compact workspace UI standard (3b90ab4)
- **calendar:** add compact week strip and sticky controls on phones (3f9854d)
- **calendar:** restore horizontal gutters and fit week strip on phones (6eb6b50)
- **calendar:** let day task chips wrap instead of clipping (#72) (9b50b20)
- **calendar:** give phone and desktop real breathing room (#71) (a0dcaca)
- **calendar:** make month view readable on phone (#70) (e8c84df)
- **reports:** avoid missing Collection::second() when summarizing 3+ machines (abf9cd2)
- **notes:** add canonical notes API and mirror legacy notes (4cdbc54)
- **db:** rename task child tables with compatibility views (330cac9)

## 1.11.15

Released on **2026-12-15**.

- **deps:** update zettly-editor to 1.0.1 (36872a0), closes programinglive/zettly-editor#17
- **dashboard:** anchor today in Asia/Jakarta timezone (6c552f2)
- **matrix:** make quadrant moves keyboard-accessible (a7a9adf), closes #74
- **deps:** sync lockfile for graphology-types (a38c93f)
- **agent:** record deletion of leftover coding-agent GCP resources (15368e3)
- **notifications:** add anti-ban rate-limited WAHA WhatsApp alerts for new Todos (f27a52f)
- **notifications:** add behavioral anti-ban safeguards to WAHA alerts (6ebfce8)
- sync lockfile metadata flags (ef1b436)
- **coding-agent:** refresh Kenari free-model allowlist (2c3927a)
- **agent:** pause coding-agent pilot after VM deletion (7d5f941)
- **calendar:** add compact week strip and sticky controls on phones (3f9854d)
- **release:** v1.11.10 (23ffbc4)
- **release:** v1.11.4 (a100b5c)
- **release:** v1.11.5 (ea4d363)
- **release:** v1.11.6 (5fc16bd)
- **release:** v1.11.7 (63318d9)
- **release:** v1.11.8 (eef408a)
- **release:** v1.11.9 (7a7be3c)
- **calendar:** give phone and desktop real breathing room (#71) (a0dcaca)
- **calendar:** let day task chips wrap instead of clipping (#72) (9b50b20)
- **calendar:** make month view readable on phone (#70) (e8c84df)
- **calendar:** restore horizontal gutters and fit week strip on phones (6eb6b50)
- **habits:** align page with compact workspace UI standard (3b90ab4)
- **journal:** give the entry expand toggle a 44px touch target (#73) (281f1bb)
- **journal:** restore fluid gutters and compact heading scale (31e75fe)
- **ui:** raise workspace controls to 44px touch targets (cf202b6)
- **journal:** restore fluid gutters and compact heading scale (31e75fe)
- **ui:** raise workspace controls to 44px touch targets (cf202b6)
- **habits:** align page with compact workspace UI standard (3b90ab4)
- **calendar:** add compact week strip and sticky controls on phones (3f9854d)
- **calendar:** restore horizontal gutters and fit week strip on phones (6eb6b50)
- **calendar:** let day task chips wrap instead of clipping (#72) (9b50b20)
- **calendar:** give phone and desktop real breathing room (#71) (a0dcaca)
- **calendar:** make month view readable on phone (#70) (e8c84df)
- **reports:** avoid missing Collection::second() when summarizing 3+ machines (abf9cd2)
- **notes:** add canonical notes API and mirror legacy notes (4cdbc54)
- **db:** rename task child tables with compatibility views (330cac9)

## 1.11.14

Released on **2026-12-15**.

- **matrix:** make quadrant moves keyboard-accessible (a7a9adf), closes #74
- **deps:** sync lockfile for graphology-types (a38c93f)
- **agent:** record deletion of leftover coding-agent GCP resources (15368e3)
- **notifications:** add anti-ban rate-limited WAHA WhatsApp alerts for new Todos (f27a52f)
- **notifications:** add behavioral anti-ban safeguards to WAHA alerts (6ebfce8)
- sync lockfile metadata flags (ef1b436)
- **coding-agent:** refresh Kenari free-model allowlist (2c3927a)
- **agent:** pause coding-agent pilot after VM deletion (7d5f941)
- **calendar:** add compact week strip and sticky controls on phones (3f9854d)
- **release:** v1.11.10 (23ffbc4)
- **release:** v1.11.4 (a100b5c)
- **release:** v1.11.5 (ea4d363)
- **release:** v1.11.6 (5fc16bd)
- **release:** v1.11.7 (63318d9)
- **release:** v1.11.8 (eef408a)
- **release:** v1.11.9 (7a7be3c)
- **calendar:** give phone and desktop real breathing room (#71) (a0dcaca)
- **calendar:** let day task chips wrap instead of clipping (#72) (9b50b20)
- **calendar:** make month view readable on phone (#70) (e8c84df)
- **calendar:** restore horizontal gutters and fit week strip on phones (6eb6b50)
- **habits:** align page with compact workspace UI standard (3b90ab4)
- **journal:** give the entry expand toggle a 44px touch target (#73) (281f1bb)
- **journal:** restore fluid gutters and compact heading scale (31e75fe)
- **ui:** raise workspace controls to 44px touch targets (cf202b6)
- **journal:** restore fluid gutters and compact heading scale (31e75fe)
- **ui:** raise workspace controls to 44px touch targets (cf202b6)
- **habits:** align page with compact workspace UI standard (3b90ab4)
- **calendar:** add compact week strip and sticky controls on phones (3f9854d)
- **calendar:** restore horizontal gutters and fit week strip on phones (6eb6b50)
- **calendar:** let day task chips wrap instead of clipping (#72) (9b50b20)
- **calendar:** give phone and desktop real breathing room (#71) (a0dcaca)
- **calendar:** make month view readable on phone (#70) (e8c84df)
- **reports:** avoid missing Collection::second() when summarizing 3+ machines (abf9cd2)
- **notes:** add canonical notes API and mirror legacy notes (4cdbc54)
- **db:** rename task child tables with compatibility views (330cac9)

## 1.11.13

Released on **2026-12-15**.

- **agent:** record deletion of leftover coding-agent GCP resources (15368e3)
- **notifications:** add anti-ban rate-limited WAHA WhatsApp alerts for new Todos (f27a52f)
- **notifications:** add behavioral anti-ban safeguards to WAHA alerts (6ebfce8)
- sync lockfile metadata flags (ef1b436)
- **coding-agent:** refresh Kenari free-model allowlist (2c3927a)
- **agent:** pause coding-agent pilot after VM deletion (7d5f941)
- **calendar:** add compact week strip and sticky controls on phones (3f9854d)
- **release:** v1.11.10 (23ffbc4)
- **release:** v1.11.4 (a100b5c)
- **release:** v1.11.5 (ea4d363)
- **release:** v1.11.6 (5fc16bd)
- **release:** v1.11.7 (63318d9)
- **release:** v1.11.8 (eef408a)
- **release:** v1.11.9 (7a7be3c)
- **calendar:** give phone and desktop real breathing room (#71) (a0dcaca)
- **calendar:** let day task chips wrap instead of clipping (#72) (9b50b20)
- **calendar:** make month view readable on phone (#70) (e8c84df)
- **calendar:** restore horizontal gutters and fit week strip on phones (6eb6b50)
- **habits:** align page with compact workspace UI standard (3b90ab4)
- **journal:** give the entry expand toggle a 44px touch target (#73) (281f1bb)
- **journal:** restore fluid gutters and compact heading scale (31e75fe)
- **ui:** raise workspace controls to 44px touch targets (cf202b6)
- **journal:** restore fluid gutters and compact heading scale (31e75fe)
- **ui:** raise workspace controls to 44px touch targets (cf202b6)
- **habits:** align page with compact workspace UI standard (3b90ab4)
- **calendar:** add compact week strip and sticky controls on phones (3f9854d)
- **calendar:** restore horizontal gutters and fit week strip on phones (6eb6b50)
- **calendar:** let day task chips wrap instead of clipping (#72) (9b50b20)
- **calendar:** give phone and desktop real breathing room (#71) (a0dcaca)
- **calendar:** make month view readable on phone (#70) (e8c84df)
- **reports:** avoid missing Collection::second() when summarizing 3+ machines (abf9cd2)
- **notes:** add canonical notes API and mirror legacy notes (4cdbc54)
- **db:** rename task child tables with compatibility views (330cac9)

## 1.11.12

Released on **2026-12-10**.

- **agent:** pause coding-agent pilot after VM deletion (7d5f941)
- **calendar:** add compact week strip and sticky controls on phones (3f9854d)
- **release:** v1.11.10 (23ffbc4)
- **release:** v1.11.4 (a100b5c)
- **release:** v1.11.5 (ea4d363)
- **release:** v1.11.6 (5fc16bd)
- **release:** v1.11.7 (63318d9)
- **release:** v1.11.8 (eef408a)
- **release:** v1.11.9 (7a7be3c)
- **calendar:** give phone and desktop real breathing room (#71) (a0dcaca)
- **calendar:** let day task chips wrap instead of clipping (#72) (9b50b20)
- **calendar:** make month view readable on phone (#70) (e8c84df)
- **calendar:** restore horizontal gutters and fit week strip on phones (6eb6b50)
- **habits:** align page with compact workspace UI standard (3b90ab4)
- **journal:** give the entry expand toggle a 44px touch target (#73) (281f1bb)
- **journal:** restore fluid gutters and compact heading scale (31e75fe)
- **ui:** raise workspace controls to 44px touch targets (cf202b6)
- **journal:** restore fluid gutters and compact heading scale (31e75fe)
- **ui:** raise workspace controls to 44px touch targets (cf202b6)
- **habits:** align page with compact workspace UI standard (3b90ab4)
- **calendar:** add compact week strip and sticky controls on phones (3f9854d)
- **calendar:** restore horizontal gutters and fit week strip on phones (6eb6b50)
- **calendar:** let day task chips wrap instead of clipping (#72) (9b50b20)
- **calendar:** give phone and desktop real breathing room (#71) (a0dcaca)
- **calendar:** make month view readable on phone (#70) (e8c84df)
- **reports:** avoid missing Collection::second() when summarizing 3+ machines (abf9cd2)
- **notes:** add canonical notes API and mirror legacy notes (4cdbc54)
- **db:** rename task child tables with compatibility views (330cac9)

## 1.11.11

Released on **2026-12-08**.

- **calendar:** add compact week strip and sticky controls on phones (3f9854d)
- **release:** v1.11.10 (23ffbc4)
- **release:** v1.11.4 (a100b5c)
- **release:** v1.11.5 (ea4d363)
- **release:** v1.11.6 (5fc16bd)
- **release:** v1.11.7 (63318d9)
- **release:** v1.11.8 (eef408a)
- **release:** v1.11.9 (7a7be3c)
- **calendar:** give phone and desktop real breathing room (#71) (a0dcaca)
- **calendar:** let day task chips wrap instead of clipping (#72) (9b50b20)
- **calendar:** make month view readable on phone (#70) (e8c84df)
- **calendar:** restore horizontal gutters and fit week strip on phones (6eb6b50)
- **habits:** align page with compact workspace UI standard (3b90ab4)
- **journal:** give the entry expand toggle a 44px touch target (#73) (281f1bb)
- **journal:** restore fluid gutters and compact heading scale (31e75fe)
- **ui:** raise workspace controls to 44px touch targets (cf202b6)
- **journal:** restore fluid gutters and compact heading scale (31e75fe)
- **ui:** raise workspace controls to 44px touch targets (cf202b6)
- **habits:** align page with compact workspace UI standard (3b90ab4)
- **calendar:** add compact week strip and sticky controls on phones (3f9854d)
- **calendar:** restore horizontal gutters and fit week strip on phones (6eb6b50)
- **calendar:** let day task chips wrap instead of clipping (#72) (9b50b20)
- **calendar:** give phone and desktop real breathing room (#71) (a0dcaca)
- **calendar:** make month view readable on phone (#70) (e8c84df)
- **reports:** avoid missing Collection::second() when summarizing 3+ machines (abf9cd2)
- **notes:** add canonical notes API and mirror legacy notes (4cdbc54)
- **db:** rename task child tables with compatibility views (330cac9)

## 1.11.10

Released on **2026-12-06**.

- **journal:** restore fluid gutters and compact heading scale (31e75fe)
- **ui:** raise workspace controls to 44px touch targets (cf202b6)
- **habits:** align page with compact workspace UI standard (3b90ab4)
- **calendar:** add compact week strip and sticky controls on phones (3f9854d)
- **calendar:** restore horizontal gutters and fit week strip on phones (6eb6b50)
- **calendar:** let day task chips wrap instead of clipping (#72) (9b50b20)
- **calendar:** give phone and desktop real breathing room (#71) (a0dcaca)
- **calendar:** make month view readable on phone (#70) (e8c84df)
- **reports:** avoid missing Collection::second() when summarizing 3+ machines (abf9cd2)
- **notes:** add canonical notes API and mirror legacy notes (4cdbc54)
- **db:** rename task child tables with compatibility views (330cac9)

## 1.11.9

Released on **2026-12-06**.

- **ui:** raise workspace controls to 44px touch targets (cf202b6)
- **habits:** align page with compact workspace UI standard (3b90ab4)
- **calendar:** add compact week strip and sticky controls on phones (3f9854d)
- **calendar:** restore horizontal gutters and fit week strip on phones (6eb6b50)
- **calendar:** let day task chips wrap instead of clipping (#72) (9b50b20)
- **calendar:** give phone and desktop real breathing room (#71) (a0dcaca)
- **calendar:** make month view readable on phone (#70) (e8c84df)
- **reports:** avoid missing Collection::second() when summarizing 3+ machines (abf9cd2)
- **notes:** add canonical notes API and mirror legacy notes (4cdbc54)
- **db:** rename task child tables with compatibility views (330cac9)

## 1.11.8

Released on **2026-12-06**.

- **habits:** align page with compact workspace UI standard (3b90ab4)
- **calendar:** add compact week strip and sticky controls on phones (3f9854d)
- **calendar:** restore horizontal gutters and fit week strip on phones (6eb6b50)
- **calendar:** let day task chips wrap instead of clipping (#72) (9b50b20)
- **calendar:** give phone and desktop real breathing room (#71) (a0dcaca)
- **calendar:** make month view readable on phone (#70) (e8c84df)
- **reports:** avoid missing Collection::second() when summarizing 3+ machines (abf9cd2)
- **notes:** add canonical notes API and mirror legacy notes (4cdbc54)
- **db:** rename task child tables with compatibility views (330cac9)

## 1.11.7

Released on **2026-12-06**.

- **calendar:** add compact week strip and sticky controls on phones (3f9854d)
- **calendar:** restore horizontal gutters and fit week strip on phones (6eb6b50)
- **calendar:** let day task chips wrap instead of clipping (#72) (9b50b20)
- **calendar:** give phone and desktop real breathing room (#71) (a0dcaca)
- **calendar:** make month view readable on phone (#70) (e8c84df)
- **reports:** avoid missing Collection::second() when summarizing 3+ machines (abf9cd2)
- **notes:** add canonical notes API and mirror legacy notes (4cdbc54)
- **db:** rename task child tables with compatibility views (330cac9)

## 1.11.6

Released on **2026-12-05**.

- **calendar:** let day task chips wrap instead of clipping (#72) (9b50b20)
- **calendar:** give phone and desktop real breathing room (#71) (a0dcaca)
- **calendar:** make month view readable on phone (#70) (e8c84df)
- **reports:** avoid missing Collection::second() when summarizing 3+ machines (abf9cd2)
- **notes:** add canonical notes API and mirror legacy notes (4cdbc54)
- **db:** rename task child tables with compatibility views (330cac9)

## 1.11.5

Released on **2026-12-05**.

- **calendar:** give phone and desktop real breathing room (#71) (a0dcaca)
- **calendar:** make month view readable on phone (#70) (e8c84df)
- **reports:** avoid missing Collection::second() when summarizing 3+ machines (abf9cd2)
- **notes:** add canonical notes API and mirror legacy notes (4cdbc54)
- **db:** rename task child tables with compatibility views (330cac9)

## 1.11.4

Released on **2026-12-05**.

- **calendar:** make month view readable on phone (#70) (e8c84df)
- **reports:** avoid missing Collection::second() when summarizing 3+ machines (abf9cd2)
- **notes:** add canonical notes API and mirror legacy notes (4cdbc54)
- **db:** rename task child tables with compatibility views (330cac9)

## 1.11.3

Released on **2026-12-01**.

- **reports:** avoid missing Collection::second() when summarizing 3+ machines (abf9cd2)
- **notes:** add canonical notes API and mirror legacy notes (4cdbc54)
- **db:** rename task child tables with compatibility views (330cac9)

## 1.11.2

Released on **2026-11-29**.

- **notes:** add canonical notes API and mirror legacy notes (4cdbc54)
- **db:** rename task child tables with compatibility views (330cac9)

## 1.11.1

Released on **2026-11-29**.

- **db:** rename task child tables with compatibility views (330cac9)

## 1.11.0

Released on **2026-11-29**.

- **db:** split tasks and notes schema with compatibility aliases (5b7bbe0)
- **ui:** align batch 4 pages with ZET-UI-003 (f26c7e6)
- **ui:** align batch 2 pages with ZET-UI-003 (0461cdf)
- **ui:** align batch 3 pages with ZET-UI-003 (a592ba5)
- **zettly-code:** add @zettly-code annotation on DashboardController (50d2750)
- **dashboard:** overhaul Today Priority Queue, Focus progress metrics, and Zettly public website (3d57420)
- **engineering:** add central zettly-code graph cloud sync and dashboard metrics (96ba34e)
- **engineering:** integrate open-source zettly-code into registry and docs (54bdfbe)
- **filters:** enable multi-tag AND intersection across Area, Type, and Source (66ed3a3)
- **intelligence:** add V1.9 effectiveness measurement loop and guarded autonomous dispatch (880b21d)
- **intelligence:** auto-promote safe high-priority improvements to Pareto Priority Queue (b7fd85b)
- **notes:** extend Zettelkasten canonical auto-tagging to notes (2883bb2)
- **notes:** overhaul /notes into calm Zettelkasten knowledge library (338eae0)
- **npm:** add 6-hour npm Support #5040981 monitor with Todo feedback (7a89ed5)
- **sentry:** add scheduled 5-minute P0 auto-preemption for erp.beautyworld.co.id (860567a)
- **sentry:** skip claimed or recently completed issues in P0 sync and expose ai_claim (91e7195)
- **summary:** add canonical Zettelkasten project classifier, CLI, and auto-tagging (9b90d1a)
- **summary:** add executive summary dashboard with project charts and CLI (91dfec3)
- **summary:** make /summary default landing page for authenticated users (f4b9d89)
- **today:** add human retrospectives, calendar external waiting, and technical reports page (c61a200)
- **todos:** add email-style master-detail split view and Open-first default (5dcf809)
- **todos:** overhaul /todos into calm human-centered task workspace (d2df330)
- **ui:** add /notes split view, /todos/{id} 2-col revamp, and ZET-UI-003 (836390d)
- **engineering:** apply AF-0 formatting fixes and record v2.1 audit baseline (94f09dd)
- **engineering:** migrate audit-baseline.json to Finding Identity v2.0 fingerprints (f103148)
- **release:** v1.10.0 with post-deploy verification gate (3ad759a)
- **release:** v1.10.10 (fe554d6)
- **release:** v1.10.11 (b74ba83)
- **release:** v1.10.12 (92aedce)
- **release:** v1.10.13 (3bf38ce)
- **release:** v1.10.14 (b6fac31)
- **release:** v1.10.15 (2d7e81a)
- **release:** v1.10.16 (789798e)
- **release:** v1.10.17 (2d6a8b7)
- **release:** v1.10.18 (ab52ee4)
- **release:** v1.10.19 (e0b4412)
- **release:** v1.10.2 (ffaf30f)
- **release:** v1.10.20 (e19ba6c)
- **release:** v1.10.21 (5e7d9ea)
- **release:** v1.10.22 (044f85f)
- **release:** v1.10.23 (e6e09fb)
- **release:** v1.10.24 (7cf9542)
- **release:** v1.10.25 (a3b6998)
- **release:** v1.10.26 (9eab7ec)
- **release:** v1.10.27 (7615111)
- **release:** v1.10.28 (5341b2b)
- **release:** v1.10.3 (07a99f7)
- **release:** v1.10.4 (5a29572)
- **release:** v1.10.5 (9f0c261)
- **release:** v1.10.6 (7db9247)
- **release:** v1.10.7 (bae357b)
- **release:** v1.10.8 (1b62191)
- **release:** v1.10.9 (04e7b10)
- **release:** v1.8.0 (0a646d5)
- **release:** v1.9.0 (510b43e)
- **release:** v1.9.1 (99e6cdc)
- **release:** v1.9.2 (9c5d6c3)
- **release:** v1.9.3 (4de891f)
- **release:** v1.9.4 (cb387e7)
- **release:** v1.9.5 (6c89afd)
- **tags:** eliminate tipe:other and enforce explicit canonical work types (e8fa663)
- **tags:** eliminate vague area:dev tags and add tasks/notes schema spec (3a04470)
- **ui:** align batch 1 pages to ZET-UI-003 and mobile-first touch targets (b94fc06)
- **ui:** compact ModeToggle and optimize Today page density and UX (13fd710)
- **ui:** standardize full-width Notion-style compact layout and typography (fbaf9cf)
- **ui:** unify sidebar text-sm sizing and organize grouped navigation (ad4dade)
- **ci:** disable remote npm cache on self-hosted bw-tools to prevent APAC egress spikes (ba4373c)
- **classify:** inspect archived tasks to normalize legacy tags (6f03a2e)
- **classify:** move typePlan and areaPlan definition before null check (100491f)
- **classify:** normalize stale tags on unclassified items and add todos regex (697cc77)
- **dashboard:** keep Today external schedule and retrospective payload strictly bounded (0815bdf)
- **dashboard:** sort Current Work by priority and fix focus progress UX (v1.10.1) (206605f)
- **deps:** scope minimatch override so standard-version release works (8606a1c)
- **deps:** upgrade google client chain to patched firebase/php-jwt 7 (5144fda)
- **filters:** scope faceted tags to active view and eliminate tipe:todo (a639ab6)
- **intelligence:** exclude superseded failed agent jobs and reconcile improvements (a18f675)
- **priority:** fix warnings rendering, explain modal fields, and 1-click Today pinning (639550e)
- **sentry:** eager-load DayPlanner todo, guard retrospective user FK, and ignore CLI parse errors (8aa38c5)
- **summary:** select description and complete canonical project classification (3e49737)
- **test:** update PlaywrightSmokeTest login redirect assertion to summary.index (cdaa545)
- **ui:** prevent horizontal overflow on tablet viewports with min-w-0 (61fe7fd)
- **ui:** show version and commit hash in layout and enable PWA autoUpdate (078f929)
- **sentry:** skip claimed or recently completed issues in P0 sync and expose ai_claim (91e7195)
- **test:** update PlaywrightSmokeTest login redirect assertion to summary.index (cdaa545)
- **npm:** add 6-hour npm Support #5040981 monitor with Todo feedback (7a89ed5)
- **sentry:** add scheduled 5-minute P0 auto-preemption for erp.beautyworld.co.id (860567a)
- **ci:** disable remote npm cache on self-hosted bw-tools to prevent APAC egress spikes (ba4373c)
- **sentry:** eager-load DayPlanner todo, guard retrospective user FK, and ignore CLI parse errors (8aa38c5)
- **intelligence:** exclude superseded failed agent jobs and reconcile improvements (a18f675)
- **engineering:** add central zettly-code graph cloud sync and dashboard metrics (96ba34e)
- **engineering:** integrate open-source zettly-code into registry and docs (54bdfbe)
- **classify:** move typePlan and areaPlan definition before null check (100491f)
- **classify:** normalize stale tags on unclassified items and add todos regex (697cc77)
- **classify:** inspect archived tasks to normalize legacy tags (6f03a2e)
- **filters:** scope faceted tags to active view and eliminate tipe:todo (a639ab6)
- **filters:** enable multi-tag AND intersection across Area, Type, and Source (66ed3a3)
- **tags:** eliminate vague area:dev tags and add tasks/notes schema spec (3a04470)
- **tags:** eliminate tipe:other and enforce explicit canonical work types (e8fa663)
- **ui:** add /notes split view, /todos/{id} 2-col revamp, and ZET-UI-003 (836390d)
- **todos:** add email-style master-detail split view and Open-first default (5dcf809)
- **notes:** extend Zettelkasten canonical auto-tagging to notes (2883bb2)
- **notes:** overhaul /notes into calm Zettelkasten knowledge library (338eae0)
- **todos:** overhaul /todos into calm human-centered task workspace (d2df330)
- **summary:** select description and complete canonical project classification (3e49737)
- **summary:** add canonical Zettelkasten project classifier, CLI, and auto-tagging (9b90d1a)
- **priority:** fix warnings rendering, explain modal fields, and 1-click Today pinning (639550e)
- **summary:** make /summary default landing page for authenticated users (f4b9d89)
- **summary:** add executive summary dashboard with project charts and CLI (91dfec3)
- **dashboard:** keep Today external schedule and retrospective payload strictly bounded (0815bdf)
- **today:** add human retrospectives, calendar external waiting, and technical reports page (c61a200)
- **ui:** prevent horizontal overflow on tablet viewports with min-w-0 (61fe7fd)
- **ui:** compact ModeToggle and optimize Today page density and UX (13fd710)
- **ui:** unify sidebar text-sm sizing and organize grouped navigation (ad4dade)
- **ui:** show version and commit hash in layout and enable PWA autoUpdate (078f929)
- **ui:** standardize full-width Notion-style compact layout and typography (fbaf9cf)

## 1.10.31

Released on **2026-11-29**.

- **ui:** align batch 4 pages with ZET-UI-003 (f26c7e6)
- **ui:** align batch 2 pages with ZET-UI-003 (0461cdf)
- **ui:** align batch 3 pages with ZET-UI-003 (a592ba5)
- **zettly-code:** add @zettly-code annotation on DashboardController (50d2750)
- **dashboard:** overhaul Today Priority Queue, Focus progress metrics, and Zettly public website (3d57420)
- **engineering:** add central zettly-code graph cloud sync and dashboard metrics (96ba34e)
- **engineering:** integrate open-source zettly-code into registry and docs (54bdfbe)
- **filters:** enable multi-tag AND intersection across Area, Type, and Source (66ed3a3)
- **intelligence:** add V1.9 effectiveness measurement loop and guarded autonomous dispatch (880b21d)
- **intelligence:** auto-promote safe high-priority improvements to Pareto Priority Queue (b7fd85b)
- **notes:** extend Zettelkasten canonical auto-tagging to notes (2883bb2)
- **notes:** overhaul /notes into calm Zettelkasten knowledge library (338eae0)
- **npm:** add 6-hour npm Support #5040981 monitor with Todo feedback (7a89ed5)
- **sentry:** add scheduled 5-minute P0 auto-preemption for erp.beautyworld.co.id (860567a)
- **sentry:** skip claimed or recently completed issues in P0 sync and expose ai_claim (91e7195)
- **summary:** add canonical Zettelkasten project classifier, CLI, and auto-tagging (9b90d1a)
- **summary:** add executive summary dashboard with project charts and CLI (91dfec3)
- **summary:** make /summary default landing page for authenticated users (f4b9d89)
- **today:** add human retrospectives, calendar external waiting, and technical reports page (c61a200)
- **todos:** add email-style master-detail split view and Open-first default (5dcf809)
- **todos:** overhaul /todos into calm human-centered task workspace (d2df330)
- **ui:** add /notes split view, /todos/{id} 2-col revamp, and ZET-UI-003 (836390d)
- **engineering:** apply AF-0 formatting fixes and record v2.1 audit baseline (94f09dd)
- **engineering:** migrate audit-baseline.json to Finding Identity v2.0 fingerprints (f103148)
- **release:** v1.10.0 with post-deploy verification gate (3ad759a)
- **release:** v1.10.10 (fe554d6)
- **release:** v1.10.11 (b74ba83)
- **release:** v1.10.12 (92aedce)
- **release:** v1.10.13 (3bf38ce)
- **release:** v1.10.14 (b6fac31)
- **release:** v1.10.15 (2d7e81a)
- **release:** v1.10.16 (789798e)
- **release:** v1.10.17 (2d6a8b7)
- **release:** v1.10.18 (ab52ee4)
- **release:** v1.10.19 (e0b4412)
- **release:** v1.10.2 (ffaf30f)
- **release:** v1.10.20 (e19ba6c)
- **release:** v1.10.21 (5e7d9ea)
- **release:** v1.10.22 (044f85f)
- **release:** v1.10.23 (e6e09fb)
- **release:** v1.10.24 (7cf9542)
- **release:** v1.10.25 (a3b6998)
- **release:** v1.10.26 (9eab7ec)
- **release:** v1.10.27 (7615111)
- **release:** v1.10.28 (5341b2b)
- **release:** v1.10.3 (07a99f7)
- **release:** v1.10.4 (5a29572)
- **release:** v1.10.5 (9f0c261)
- **release:** v1.10.6 (7db9247)
- **release:** v1.10.7 (bae357b)
- **release:** v1.10.8 (1b62191)
- **release:** v1.10.9 (04e7b10)
- **release:** v1.8.0 (0a646d5)
- **release:** v1.9.0 (510b43e)
- **release:** v1.9.1 (99e6cdc)
- **release:** v1.9.2 (9c5d6c3)
- **release:** v1.9.3 (4de891f)
- **release:** v1.9.4 (cb387e7)
- **release:** v1.9.5 (6c89afd)
- **tags:** eliminate tipe:other and enforce explicit canonical work types (e8fa663)
- **tags:** eliminate vague area:dev tags and add tasks/notes schema spec (3a04470)
- **ui:** align batch 1 pages to ZET-UI-003 and mobile-first touch targets (b94fc06)
- **ui:** compact ModeToggle and optimize Today page density and UX (13fd710)
- **ui:** standardize full-width Notion-style compact layout and typography (fbaf9cf)
- **ui:** unify sidebar text-sm sizing and organize grouped navigation (ad4dade)
- **ci:** disable remote npm cache on self-hosted bw-tools to prevent APAC egress spikes (ba4373c)
- **classify:** inspect archived tasks to normalize legacy tags (6f03a2e)
- **classify:** move typePlan and areaPlan definition before null check (100491f)
- **classify:** normalize stale tags on unclassified items and add todos regex (697cc77)
- **dashboard:** keep Today external schedule and retrospective payload strictly bounded (0815bdf)
- **dashboard:** sort Current Work by priority and fix focus progress UX (v1.10.1) (206605f)
- **deps:** scope minimatch override so standard-version release works (8606a1c)
- **deps:** upgrade google client chain to patched firebase/php-jwt 7 (5144fda)
- **filters:** scope faceted tags to active view and eliminate tipe:todo (a639ab6)
- **intelligence:** exclude superseded failed agent jobs and reconcile improvements (a18f675)
- **priority:** fix warnings rendering, explain modal fields, and 1-click Today pinning (639550e)
- **sentry:** eager-load DayPlanner todo, guard retrospective user FK, and ignore CLI parse errors (8aa38c5)
- **summary:** select description and complete canonical project classification (3e49737)
- **test:** update PlaywrightSmokeTest login redirect assertion to summary.index (cdaa545)
- **ui:** prevent horizontal overflow on tablet viewports with min-w-0 (61fe7fd)
- **ui:** show version and commit hash in layout and enable PWA autoUpdate (078f929)
- **sentry:** skip claimed or recently completed issues in P0 sync and expose ai_claim (91e7195)
- **test:** update PlaywrightSmokeTest login redirect assertion to summary.index (cdaa545)
- **npm:** add 6-hour npm Support #5040981 monitor with Todo feedback (7a89ed5)
- **sentry:** add scheduled 5-minute P0 auto-preemption for erp.beautyworld.co.id (860567a)
- **ci:** disable remote npm cache on self-hosted bw-tools to prevent APAC egress spikes (ba4373c)
- **sentry:** eager-load DayPlanner todo, guard retrospective user FK, and ignore CLI parse errors (8aa38c5)
- **intelligence:** exclude superseded failed agent jobs and reconcile improvements (a18f675)
- **engineering:** add central zettly-code graph cloud sync and dashboard metrics (96ba34e)
- **engineering:** integrate open-source zettly-code into registry and docs (54bdfbe)
- **classify:** move typePlan and areaPlan definition before null check (100491f)
- **classify:** normalize stale tags on unclassified items and add todos regex (697cc77)
- **classify:** inspect archived tasks to normalize legacy tags (6f03a2e)
- **filters:** scope faceted tags to active view and eliminate tipe:todo (a639ab6)
- **filters:** enable multi-tag AND intersection across Area, Type, and Source (66ed3a3)
- **tags:** eliminate vague area:dev tags and add tasks/notes schema spec (3a04470)
- **tags:** eliminate tipe:other and enforce explicit canonical work types (e8fa663)
- **ui:** add /notes split view, /todos/{id} 2-col revamp, and ZET-UI-003 (836390d)
- **todos:** add email-style master-detail split view and Open-first default (5dcf809)
- **notes:** extend Zettelkasten canonical auto-tagging to notes (2883bb2)
- **notes:** overhaul /notes into calm Zettelkasten knowledge library (338eae0)
- **todos:** overhaul /todos into calm human-centered task workspace (d2df330)
- **summary:** select description and complete canonical project classification (3e49737)
- **summary:** add canonical Zettelkasten project classifier, CLI, and auto-tagging (9b90d1a)
- **priority:** fix warnings rendering, explain modal fields, and 1-click Today pinning (639550e)
- **summary:** make /summary default landing page for authenticated users (f4b9d89)
- **summary:** add executive summary dashboard with project charts and CLI (91dfec3)
- **dashboard:** keep Today external schedule and retrospective payload strictly bounded (0815bdf)
- **today:** add human retrospectives, calendar external waiting, and technical reports page (c61a200)
- **ui:** prevent horizontal overflow on tablet viewports with min-w-0 (61fe7fd)
- **ui:** compact ModeToggle and optimize Today page density and UX (13fd710)
- **ui:** unify sidebar text-sm sizing and organize grouped navigation (ad4dade)
- **ui:** show version and commit hash in layout and enable PWA autoUpdate (078f929)
- **ui:** standardize full-width Notion-style compact layout and typography (fbaf9cf)

## 1.10.30

Released on **2026-11-29**.

- **ui:** align batch 2 pages with ZET-UI-003 (0461cdf)
- **ui:** align batch 3 pages with ZET-UI-003 (a592ba5)
- **zettly-code:** add @zettly-code annotation on DashboardController (50d2750)
- **dashboard:** overhaul Today Priority Queue, Focus progress metrics, and Zettly public website (3d57420)
- **engineering:** add central zettly-code graph cloud sync and dashboard metrics (96ba34e)
- **engineering:** integrate open-source zettly-code into registry and docs (54bdfbe)
- **filters:** enable multi-tag AND intersection across Area, Type, and Source (66ed3a3)
- **intelligence:** add V1.9 effectiveness measurement loop and guarded autonomous dispatch (880b21d)
- **intelligence:** auto-promote safe high-priority improvements to Pareto Priority Queue (b7fd85b)
- **notes:** extend Zettelkasten canonical auto-tagging to notes (2883bb2)
- **notes:** overhaul /notes into calm Zettelkasten knowledge library (338eae0)
- **npm:** add 6-hour npm Support #5040981 monitor with Todo feedback (7a89ed5)
- **sentry:** add scheduled 5-minute P0 auto-preemption for erp.beautyworld.co.id (860567a)
- **sentry:** skip claimed or recently completed issues in P0 sync and expose ai_claim (91e7195)
- **summary:** add canonical Zettelkasten project classifier, CLI, and auto-tagging (9b90d1a)
- **summary:** add executive summary dashboard with project charts and CLI (91dfec3)
- **summary:** make /summary default landing page for authenticated users (f4b9d89)
- **today:** add human retrospectives, calendar external waiting, and technical reports page (c61a200)
- **todos:** add email-style master-detail split view and Open-first default (5dcf809)
- **todos:** overhaul /todos into calm human-centered task workspace (d2df330)
- **ui:** add /notes split view, /todos/{id} 2-col revamp, and ZET-UI-003 (836390d)
- **engineering:** apply AF-0 formatting fixes and record v2.1 audit baseline (94f09dd)
- **engineering:** migrate audit-baseline.json to Finding Identity v2.0 fingerprints (f103148)
- **release:** v1.10.0 with post-deploy verification gate (3ad759a)
- **release:** v1.10.10 (fe554d6)
- **release:** v1.10.11 (b74ba83)
- **release:** v1.10.12 (92aedce)
- **release:** v1.10.13 (3bf38ce)
- **release:** v1.10.14 (b6fac31)
- **release:** v1.10.15 (2d7e81a)
- **release:** v1.10.16 (789798e)
- **release:** v1.10.17 (2d6a8b7)
- **release:** v1.10.18 (ab52ee4)
- **release:** v1.10.19 (e0b4412)
- **release:** v1.10.2 (ffaf30f)
- **release:** v1.10.20 (e19ba6c)
- **release:** v1.10.21 (5e7d9ea)
- **release:** v1.10.22 (044f85f)
- **release:** v1.10.23 (e6e09fb)
- **release:** v1.10.24 (7cf9542)
- **release:** v1.10.25 (a3b6998)
- **release:** v1.10.26 (9eab7ec)
- **release:** v1.10.27 (7615111)
- **release:** v1.10.28 (5341b2b)
- **release:** v1.10.3 (07a99f7)
- **release:** v1.10.4 (5a29572)
- **release:** v1.10.5 (9f0c261)
- **release:** v1.10.6 (7db9247)
- **release:** v1.10.7 (bae357b)
- **release:** v1.10.8 (1b62191)
- **release:** v1.10.9 (04e7b10)
- **release:** v1.8.0 (0a646d5)
- **release:** v1.9.0 (510b43e)
- **release:** v1.9.1 (99e6cdc)
- **release:** v1.9.2 (9c5d6c3)
- **release:** v1.9.3 (4de891f)
- **release:** v1.9.4 (cb387e7)
- **release:** v1.9.5 (6c89afd)
- **tags:** eliminate tipe:other and enforce explicit canonical work types (e8fa663)
- **tags:** eliminate vague area:dev tags and add tasks/notes schema spec (3a04470)
- **ui:** align batch 1 pages to ZET-UI-003 and mobile-first touch targets (b94fc06)
- **ui:** compact ModeToggle and optimize Today page density and UX (13fd710)
- **ui:** standardize full-width Notion-style compact layout and typography (fbaf9cf)
- **ui:** unify sidebar text-sm sizing and organize grouped navigation (ad4dade)
- **ci:** disable remote npm cache on self-hosted bw-tools to prevent APAC egress spikes (ba4373c)
- **classify:** inspect archived tasks to normalize legacy tags (6f03a2e)
- **classify:** move typePlan and areaPlan definition before null check (100491f)
- **classify:** normalize stale tags on unclassified items and add todos regex (697cc77)
- **dashboard:** keep Today external schedule and retrospective payload strictly bounded (0815bdf)
- **dashboard:** sort Current Work by priority and fix focus progress UX (v1.10.1) (206605f)
- **deps:** scope minimatch override so standard-version release works (8606a1c)
- **deps:** upgrade google client chain to patched firebase/php-jwt 7 (5144fda)
- **filters:** scope faceted tags to active view and eliminate tipe:todo (a639ab6)
- **intelligence:** exclude superseded failed agent jobs and reconcile improvements (a18f675)
- **priority:** fix warnings rendering, explain modal fields, and 1-click Today pinning (639550e)
- **sentry:** eager-load DayPlanner todo, guard retrospective user FK, and ignore CLI parse errors (8aa38c5)
- **summary:** select description and complete canonical project classification (3e49737)
- **test:** update PlaywrightSmokeTest login redirect assertion to summary.index (cdaa545)
- **ui:** prevent horizontal overflow on tablet viewports with min-w-0 (61fe7fd)
- **ui:** show version and commit hash in layout and enable PWA autoUpdate (078f929)
- **sentry:** skip claimed or recently completed issues in P0 sync and expose ai_claim (91e7195)
- **test:** update PlaywrightSmokeTest login redirect assertion to summary.index (cdaa545)
- **npm:** add 6-hour npm Support #5040981 monitor with Todo feedback (7a89ed5)
- **sentry:** add scheduled 5-minute P0 auto-preemption for erp.beautyworld.co.id (860567a)
- **ci:** disable remote npm cache on self-hosted bw-tools to prevent APAC egress spikes (ba4373c)
- **sentry:** eager-load DayPlanner todo, guard retrospective user FK, and ignore CLI parse errors (8aa38c5)
- **intelligence:** exclude superseded failed agent jobs and reconcile improvements (a18f675)
- **engineering:** add central zettly-code graph cloud sync and dashboard metrics (96ba34e)
- **engineering:** integrate open-source zettly-code into registry and docs (54bdfbe)
- **classify:** move typePlan and areaPlan definition before null check (100491f)
- **classify:** normalize stale tags on unclassified items and add todos regex (697cc77)
- **classify:** inspect archived tasks to normalize legacy tags (6f03a2e)
- **filters:** scope faceted tags to active view and eliminate tipe:todo (a639ab6)
- **filters:** enable multi-tag AND intersection across Area, Type, and Source (66ed3a3)
- **tags:** eliminate vague area:dev tags and add tasks/notes schema spec (3a04470)
- **tags:** eliminate tipe:other and enforce explicit canonical work types (e8fa663)
- **ui:** add /notes split view, /todos/{id} 2-col revamp, and ZET-UI-003 (836390d)
- **todos:** add email-style master-detail split view and Open-first default (5dcf809)
- **notes:** extend Zettelkasten canonical auto-tagging to notes (2883bb2)
- **notes:** overhaul /notes into calm Zettelkasten knowledge library (338eae0)
- **todos:** overhaul /todos into calm human-centered task workspace (d2df330)
- **summary:** select description and complete canonical project classification (3e49737)
- **summary:** add canonical Zettelkasten project classifier, CLI, and auto-tagging (9b90d1a)
- **priority:** fix warnings rendering, explain modal fields, and 1-click Today pinning (639550e)
- **summary:** make /summary default landing page for authenticated users (f4b9d89)
- **summary:** add executive summary dashboard with project charts and CLI (91dfec3)
- **dashboard:** keep Today external schedule and retrospective payload strictly bounded (0815bdf)
- **today:** add human retrospectives, calendar external waiting, and technical reports page (c61a200)
- **ui:** prevent horizontal overflow on tablet viewports with min-w-0 (61fe7fd)
- **ui:** compact ModeToggle and optimize Today page density and UX (13fd710)
- **ui:** unify sidebar text-sm sizing and organize grouped navigation (ad4dade)
- **ui:** show version and commit hash in layout and enable PWA autoUpdate (078f929)
- **ui:** standardize full-width Notion-style compact layout and typography (fbaf9cf)

## 1.10.29

Released on **2026-11-28**.

- **zettly-code:** add @zettly-code annotation on DashboardController (50d2750)
- **dashboard:** overhaul Today Priority Queue, Focus progress metrics, and Zettly public website (3d57420)
- **engineering:** add central zettly-code graph cloud sync and dashboard metrics (96ba34e)
- **engineering:** integrate open-source zettly-code into registry and docs (54bdfbe)
- **filters:** enable multi-tag AND intersection across Area, Type, and Source (66ed3a3)
- **intelligence:** add V1.9 effectiveness measurement loop and guarded autonomous dispatch (880b21d)
- **intelligence:** auto-promote safe high-priority improvements to Pareto Priority Queue (b7fd85b)
- **notes:** extend Zettelkasten canonical auto-tagging to notes (2883bb2)
- **notes:** overhaul /notes into calm Zettelkasten knowledge library (338eae0)
- **npm:** add 6-hour npm Support #5040981 monitor with Todo feedback (7a89ed5)
- **sentry:** add scheduled 5-minute P0 auto-preemption for erp.beautyworld.co.id (860567a)
- **sentry:** skip claimed or recently completed issues in P0 sync and expose ai_claim (91e7195)
- **summary:** add canonical Zettelkasten project classifier, CLI, and auto-tagging (9b90d1a)
- **summary:** add executive summary dashboard with project charts and CLI (91dfec3)
- **summary:** make /summary default landing page for authenticated users (f4b9d89)
- **today:** add human retrospectives, calendar external waiting, and technical reports page (c61a200)
- **todos:** add email-style master-detail split view and Open-first default (5dcf809)
- **todos:** overhaul /todos into calm human-centered task workspace (d2df330)
- **ui:** add /notes split view, /todos/{id} 2-col revamp, and ZET-UI-003 (836390d)
- **engineering:** apply AF-0 formatting fixes and record v2.1 audit baseline (94f09dd)
- **engineering:** migrate audit-baseline.json to Finding Identity v2.0 fingerprints (f103148)
- **release:** v1.10.0 with post-deploy verification gate (3ad759a)
- **release:** v1.10.10 (fe554d6)
- **release:** v1.10.11 (b74ba83)
- **release:** v1.10.12 (92aedce)
- **release:** v1.10.13 (3bf38ce)
- **release:** v1.10.14 (b6fac31)
- **release:** v1.10.15 (2d7e81a)
- **release:** v1.10.16 (789798e)
- **release:** v1.10.17 (2d6a8b7)
- **release:** v1.10.18 (ab52ee4)
- **release:** v1.10.19 (e0b4412)
- **release:** v1.10.2 (ffaf30f)
- **release:** v1.10.20 (e19ba6c)
- **release:** v1.10.21 (5e7d9ea)
- **release:** v1.10.22 (044f85f)
- **release:** v1.10.23 (e6e09fb)
- **release:** v1.10.24 (7cf9542)
- **release:** v1.10.25 (a3b6998)
- **release:** v1.10.26 (9eab7ec)
- **release:** v1.10.27 (7615111)
- **release:** v1.10.28 (5341b2b)
- **release:** v1.10.3 (07a99f7)
- **release:** v1.10.4 (5a29572)
- **release:** v1.10.5 (9f0c261)
- **release:** v1.10.6 (7db9247)
- **release:** v1.10.7 (bae357b)
- **release:** v1.10.8 (1b62191)
- **release:** v1.10.9 (04e7b10)
- **release:** v1.8.0 (0a646d5)
- **release:** v1.9.0 (510b43e)
- **release:** v1.9.1 (99e6cdc)
- **release:** v1.9.2 (9c5d6c3)
- **release:** v1.9.3 (4de891f)
- **release:** v1.9.4 (cb387e7)
- **release:** v1.9.5 (6c89afd)
- **tags:** eliminate tipe:other and enforce explicit canonical work types (e8fa663)
- **tags:** eliminate vague area:dev tags and add tasks/notes schema spec (3a04470)
- **ui:** align batch 1 pages to ZET-UI-003 and mobile-first touch targets (b94fc06)
- **ui:** compact ModeToggle and optimize Today page density and UX (13fd710)
- **ui:** standardize full-width Notion-style compact layout and typography (fbaf9cf)
- **ui:** unify sidebar text-sm sizing and organize grouped navigation (ad4dade)
- **ci:** disable remote npm cache on self-hosted bw-tools to prevent APAC egress spikes (ba4373c)
- **classify:** inspect archived tasks to normalize legacy tags (6f03a2e)
- **classify:** move typePlan and areaPlan definition before null check (100491f)
- **classify:** normalize stale tags on unclassified items and add todos regex (697cc77)
- **dashboard:** keep Today external schedule and retrospective payload strictly bounded (0815bdf)
- **dashboard:** sort Current Work by priority and fix focus progress UX (v1.10.1) (206605f)
- **deps:** scope minimatch override so standard-version release works (8606a1c)
- **deps:** upgrade google client chain to patched firebase/php-jwt 7 (5144fda)
- **filters:** scope faceted tags to active view and eliminate tipe:todo (a639ab6)
- **intelligence:** exclude superseded failed agent jobs and reconcile improvements (a18f675)
- **priority:** fix warnings rendering, explain modal fields, and 1-click Today pinning (639550e)
- **sentry:** eager-load DayPlanner todo, guard retrospective user FK, and ignore CLI parse errors (8aa38c5)
- **summary:** select description and complete canonical project classification (3e49737)
- **test:** update PlaywrightSmokeTest login redirect assertion to summary.index (cdaa545)
- **ui:** prevent horizontal overflow on tablet viewports with min-w-0 (61fe7fd)
- **ui:** show version and commit hash in layout and enable PWA autoUpdate (078f929)
- **sentry:** skip claimed or recently completed issues in P0 sync and expose ai_claim (91e7195)
- **test:** update PlaywrightSmokeTest login redirect assertion to summary.index (cdaa545)
- **npm:** add 6-hour npm Support #5040981 monitor with Todo feedback (7a89ed5)
- **sentry:** add scheduled 5-minute P0 auto-preemption for erp.beautyworld.co.id (860567a)
- **ci:** disable remote npm cache on self-hosted bw-tools to prevent APAC egress spikes (ba4373c)
- **sentry:** eager-load DayPlanner todo, guard retrospective user FK, and ignore CLI parse errors (8aa38c5)
- **intelligence:** exclude superseded failed agent jobs and reconcile improvements (a18f675)
- **engineering:** add central zettly-code graph cloud sync and dashboard metrics (96ba34e)
- **engineering:** integrate open-source zettly-code into registry and docs (54bdfbe)
- **classify:** move typePlan and areaPlan definition before null check (100491f)
- **classify:** normalize stale tags on unclassified items and add todos regex (697cc77)
- **classify:** inspect archived tasks to normalize legacy tags (6f03a2e)
- **filters:** scope faceted tags to active view and eliminate tipe:todo (a639ab6)
- **filters:** enable multi-tag AND intersection across Area, Type, and Source (66ed3a3)
- **tags:** eliminate vague area:dev tags and add tasks/notes schema spec (3a04470)
- **tags:** eliminate tipe:other and enforce explicit canonical work types (e8fa663)
- **ui:** add /notes split view, /todos/{id} 2-col revamp, and ZET-UI-003 (836390d)
- **todos:** add email-style master-detail split view and Open-first default (5dcf809)
- **notes:** extend Zettelkasten canonical auto-tagging to notes (2883bb2)
- **notes:** overhaul /notes into calm Zettelkasten knowledge library (338eae0)
- **todos:** overhaul /todos into calm human-centered task workspace (d2df330)
- **summary:** select description and complete canonical project classification (3e49737)
- **summary:** add canonical Zettelkasten project classifier, CLI, and auto-tagging (9b90d1a)
- **priority:** fix warnings rendering, explain modal fields, and 1-click Today pinning (639550e)
- **summary:** make /summary default landing page for authenticated users (f4b9d89)
- **summary:** add executive summary dashboard with project charts and CLI (91dfec3)
- **dashboard:** keep Today external schedule and retrospective payload strictly bounded (0815bdf)
- **today:** add human retrospectives, calendar external waiting, and technical reports page (c61a200)
- **ui:** prevent horizontal overflow on tablet viewports with min-w-0 (61fe7fd)
- **ui:** compact ModeToggle and optimize Today page density and UX (13fd710)
- **ui:** unify sidebar text-sm sizing and organize grouped navigation (ad4dade)
- **ui:** show version and commit hash in layout and enable PWA autoUpdate (078f929)
- **ui:** standardize full-width Notion-style compact layout and typography (fbaf9cf)

## 1.10.28

Released on **2026-11-27**.

- **sentry:** skip claimed or recently completed issues in P0 sync and expose ai_claim (91e7195)
- **test:** update PlaywrightSmokeTest login redirect assertion to summary.index (cdaa545)
- **npm:** add 6-hour npm Support #5040981 monitor with Todo feedback (7a89ed5)
- **sentry:** add scheduled 5-minute P0 auto-preemption for erp.beautyworld.co.id (860567a)
- **ci:** disable remote npm cache on self-hosted bw-tools to prevent APAC egress spikes (ba4373c)
- **sentry:** eager-load DayPlanner todo, guard retrospective user FK, and ignore CLI parse errors (8aa38c5)
- **intelligence:** exclude superseded failed agent jobs and reconcile improvements (a18f675)
- **engineering:** add central zettly-code graph cloud sync and dashboard metrics (96ba34e)
- **engineering:** integrate open-source zettly-code into registry and docs (54bdfbe)
- **classify:** move typePlan and areaPlan definition before null check (100491f)
- **classify:** normalize stale tags on unclassified items and add todos regex (697cc77)
- **classify:** inspect archived tasks to normalize legacy tags (6f03a2e)
- **filters:** scope faceted tags to active view and eliminate tipe:todo (a639ab6)
- **filters:** enable multi-tag AND intersection across Area, Type, and Source (66ed3a3)
- **tags:** eliminate vague area:dev tags and add tasks/notes schema spec (3a04470)
- **tags:** eliminate tipe:other and enforce explicit canonical work types (e8fa663)
- **ui:** add /notes split view, /todos/{id} 2-col revamp, and ZET-UI-003 (836390d)
- **todos:** add email-style master-detail split view and Open-first default (5dcf809)
- **notes:** extend Zettelkasten canonical auto-tagging to notes (2883bb2)
- **notes:** overhaul /notes into calm Zettelkasten knowledge library (338eae0)
- **todos:** overhaul /todos into calm human-centered task workspace (d2df330)
- **summary:** select description and complete canonical project classification (3e49737)
- **summary:** add canonical Zettelkasten project classifier, CLI, and auto-tagging (9b90d1a)
- **priority:** fix warnings rendering, explain modal fields, and 1-click Today pinning (639550e)
- **summary:** make /summary default landing page for authenticated users (f4b9d89)
- **summary:** add executive summary dashboard with project charts and CLI (91dfec3)
- **dashboard:** keep Today external schedule and retrospective payload strictly bounded (0815bdf)
- **today:** add human retrospectives, calendar external waiting, and technical reports page (c61a200)
- **ui:** prevent horizontal overflow on tablet viewports with min-w-0 (61fe7fd)
- **ui:** compact ModeToggle and optimize Today page density and UX (13fd710)
- **ui:** unify sidebar text-sm sizing and organize grouped navigation (ad4dade)
- **ui:** show version and commit hash in layout and enable PWA autoUpdate (078f929)
- **ui:** standardize full-width Notion-style compact layout and typography (fbaf9cf)

## 1.10.27

Released on **2026-11-26**.

- **test:** update PlaywrightSmokeTest login redirect assertion to summary.index (cdaa545)
- **npm:** add 6-hour npm Support #5040981 monitor with Todo feedback (7a89ed5)
- **sentry:** add scheduled 5-minute P0 auto-preemption for erp.beautyworld.co.id (860567a)
- **ci:** disable remote npm cache on self-hosted bw-tools to prevent APAC egress spikes (ba4373c)
- **sentry:** eager-load DayPlanner todo, guard retrospective user FK, and ignore CLI parse errors (8aa38c5)
- **intelligence:** exclude superseded failed agent jobs and reconcile improvements (a18f675)
- **engineering:** add central zettly-code graph cloud sync and dashboard metrics (96ba34e)
- **engineering:** integrate open-source zettly-code into registry and docs (54bdfbe)
- **classify:** move typePlan and areaPlan definition before null check (100491f)
- **classify:** normalize stale tags on unclassified items and add todos regex (697cc77)
- **classify:** inspect archived tasks to normalize legacy tags (6f03a2e)
- **filters:** scope faceted tags to active view and eliminate tipe:todo (a639ab6)
- **filters:** enable multi-tag AND intersection across Area, Type, and Source (66ed3a3)
- **tags:** eliminate vague area:dev tags and add tasks/notes schema spec (3a04470)
- **tags:** eliminate tipe:other and enforce explicit canonical work types (e8fa663)
- **ui:** add /notes split view, /todos/{id} 2-col revamp, and ZET-UI-003 (836390d)
- **todos:** add email-style master-detail split view and Open-first default (5dcf809)
- **notes:** extend Zettelkasten canonical auto-tagging to notes (2883bb2)
- **notes:** overhaul /notes into calm Zettelkasten knowledge library (338eae0)
- **todos:** overhaul /todos into calm human-centered task workspace (d2df330)
- **summary:** select description and complete canonical project classification (3e49737)
- **summary:** add canonical Zettelkasten project classifier, CLI, and auto-tagging (9b90d1a)
- **priority:** fix warnings rendering, explain modal fields, and 1-click Today pinning (639550e)
- **summary:** make /summary default landing page for authenticated users (f4b9d89)
- **summary:** add executive summary dashboard with project charts and CLI (91dfec3)
- **dashboard:** keep Today external schedule and retrospective payload strictly bounded (0815bdf)
- **today:** add human retrospectives, calendar external waiting, and technical reports page (c61a200)
- **ui:** prevent horizontal overflow on tablet viewports with min-w-0 (61fe7fd)
- **ui:** compact ModeToggle and optimize Today page density and UX (13fd710)
- **ui:** unify sidebar text-sm sizing and organize grouped navigation (ad4dade)
- **ui:** show version and commit hash in layout and enable PWA autoUpdate (078f929)
- **ui:** standardize full-width Notion-style compact layout and typography (fbaf9cf)

## 1.10.26

Released on **2026-11-26**.

- **npm:** add 6-hour npm Support #5040981 monitor with Todo feedback (7a89ed5)
- **sentry:** add scheduled 5-minute P0 auto-preemption for erp.beautyworld.co.id (860567a)
- **ci:** disable remote npm cache on self-hosted bw-tools to prevent APAC egress spikes (ba4373c)
- **sentry:** eager-load DayPlanner todo, guard retrospective user FK, and ignore CLI parse errors (8aa38c5)
- **intelligence:** exclude superseded failed agent jobs and reconcile improvements (a18f675)
- **engineering:** add central zettly-code graph cloud sync and dashboard metrics (96ba34e)
- **engineering:** integrate open-source zettly-code into registry and docs (54bdfbe)
- **classify:** move typePlan and areaPlan definition before null check (100491f)
- **classify:** normalize stale tags on unclassified items and add todos regex (697cc77)
- **classify:** inspect archived tasks to normalize legacy tags (6f03a2e)
- **filters:** scope faceted tags to active view and eliminate tipe:todo (a639ab6)
- **filters:** enable multi-tag AND intersection across Area, Type, and Source (66ed3a3)
- **tags:** eliminate vague area:dev tags and add tasks/notes schema spec (3a04470)
- **tags:** eliminate tipe:other and enforce explicit canonical work types (e8fa663)
- **ui:** add /notes split view, /todos/{id} 2-col revamp, and ZET-UI-003 (836390d)
- **todos:** add email-style master-detail split view and Open-first default (5dcf809)
- **notes:** extend Zettelkasten canonical auto-tagging to notes (2883bb2)
- **notes:** overhaul /notes into calm Zettelkasten knowledge library (338eae0)
- **todos:** overhaul /todos into calm human-centered task workspace (d2df330)
- **summary:** select description and complete canonical project classification (3e49737)
- **summary:** add canonical Zettelkasten project classifier, CLI, and auto-tagging (9b90d1a)
- **priority:** fix warnings rendering, explain modal fields, and 1-click Today pinning (639550e)
- **summary:** make /summary default landing page for authenticated users (f4b9d89)
- **summary:** add executive summary dashboard with project charts and CLI (91dfec3)
- **dashboard:** keep Today external schedule and retrospective payload strictly bounded (0815bdf)
- **today:** add human retrospectives, calendar external waiting, and technical reports page (c61a200)
- **ui:** prevent horizontal overflow on tablet viewports with min-w-0 (61fe7fd)
- **ui:** compact ModeToggle and optimize Today page density and UX (13fd710)
- **ui:** unify sidebar text-sm sizing and organize grouped navigation (ad4dade)
- **ui:** show version and commit hash in layout and enable PWA autoUpdate (078f929)
- **ui:** standardize full-width Notion-style compact layout and typography (fbaf9cf)

## 1.10.23

Released on **2026-11-23**.

- **intelligence:** exclude superseded failed agent jobs and reconcile improvements (a18f675)
- **engineering:** add central zettly-code graph cloud sync and dashboard metrics (96ba34e)
- **engineering:** integrate open-source zettly-code into registry and docs (54bdfbe)
- **classify:** move typePlan and areaPlan definition before null check (100491f)
- **classify:** normalize stale tags on unclassified items and add todos regex (697cc77)
- **classify:** inspect archived tasks to normalize legacy tags (6f03a2e)
- **filters:** scope faceted tags to active view and eliminate tipe:todo (a639ab6)
- **filters:** enable multi-tag AND intersection across Area, Type, and Source (66ed3a3)
- **tags:** eliminate vague area:dev tags and add tasks/notes schema spec (3a04470)
- **tags:** eliminate tipe:other and enforce explicit canonical work types (e8fa663)
- **ui:** add /notes split view, /todos/{id} 2-col revamp, and ZET-UI-003 (836390d)
- **todos:** add email-style master-detail split view and Open-first default (5dcf809)
- **notes:** extend Zettelkasten canonical auto-tagging to notes (2883bb2)
- **notes:** overhaul /notes into calm Zettelkasten knowledge library (338eae0)
- **todos:** overhaul /todos into calm human-centered task workspace (d2df330)
- **summary:** select description and complete canonical project classification (3e49737)
- **summary:** add canonical Zettelkasten project classifier, CLI, and auto-tagging (9b90d1a)
- **priority:** fix warnings rendering, explain modal fields, and 1-click Today pinning (639550e)
- **summary:** make /summary default landing page for authenticated users (f4b9d89)
- **summary:** add executive summary dashboard with project charts and CLI (91dfec3)
- **dashboard:** keep Today external schedule and retrospective payload strictly bounded (0815bdf)
- **today:** add human retrospectives, calendar external waiting, and technical reports page (c61a200)
- **ui:** prevent horizontal overflow on tablet viewports with min-w-0 (61fe7fd)
- **ui:** compact ModeToggle and optimize Today page density and UX (13fd710)
- **ui:** unify sidebar text-sm sizing and organize grouped navigation (ad4dade)
- **ui:** show version and commit hash in layout and enable PWA autoUpdate (078f929)
- **ui:** standardize full-width Notion-style compact layout and typography (fbaf9cf)

## 1.10.22

Released on **2026-11-23**.

- **engineering:** add central zettly-code graph cloud sync and dashboard metrics (96ba34e)
- **engineering:** integrate open-source zettly-code into registry and docs (54bdfbe)
- **classify:** move typePlan and areaPlan definition before null check (100491f)
- **classify:** normalize stale tags on unclassified items and add todos regex (697cc77)
- **classify:** inspect archived tasks to normalize legacy tags (6f03a2e)
- **filters:** scope faceted tags to active view and eliminate tipe:todo (a639ab6)
- **filters:** enable multi-tag AND intersection across Area, Type, and Source (66ed3a3)
- **tags:** eliminate vague area:dev tags and add tasks/notes schema spec (3a04470)
- **tags:** eliminate tipe:other and enforce explicit canonical work types (e8fa663)
- **ui:** add /notes split view, /todos/{id} 2-col revamp, and ZET-UI-003 (836390d)
- **todos:** add email-style master-detail split view and Open-first default (5dcf809)
- **notes:** extend Zettelkasten canonical auto-tagging to notes (2883bb2)
- **notes:** overhaul /notes into calm Zettelkasten knowledge library (338eae0)
- **todos:** overhaul /todos into calm human-centered task workspace (d2df330)
- **summary:** select description and complete canonical project classification (3e49737)
- **summary:** add canonical Zettelkasten project classifier, CLI, and auto-tagging (9b90d1a)
- **priority:** fix warnings rendering, explain modal fields, and 1-click Today pinning (639550e)
- **summary:** make /summary default landing page for authenticated users (f4b9d89)
- **summary:** add executive summary dashboard with project charts and CLI (91dfec3)
- **dashboard:** keep Today external schedule and retrospective payload strictly bounded (0815bdf)
- **today:** add human retrospectives, calendar external waiting, and technical reports page (c61a200)
- **ui:** prevent horizontal overflow on tablet viewports with min-w-0 (61fe7fd)
- **ui:** compact ModeToggle and optimize Today page density and UX (13fd710)
- **ui:** unify sidebar text-sm sizing and organize grouped navigation (ad4dade)
- **ui:** show version and commit hash in layout and enable PWA autoUpdate (078f929)
- **ui:** standardize full-width Notion-style compact layout and typography (fbaf9cf)

## 1.10.21

Released on **2026-11-22**.

- **engineering:** integrate open-source zettly-code into registry and docs (54bdfbe)
- **classify:** move typePlan and areaPlan definition before null check (100491f)
- **classify:** normalize stale tags on unclassified items and add todos regex (697cc77)
- **classify:** inspect archived tasks to normalize legacy tags (6f03a2e)
- **filters:** scope faceted tags to active view and eliminate tipe:todo (a639ab6)
- **filters:** enable multi-tag AND intersection across Area, Type, and Source (66ed3a3)
- **tags:** eliminate vague area:dev tags and add tasks/notes schema spec (3a04470)
- **tags:** eliminate tipe:other and enforce explicit canonical work types (e8fa663)
- **ui:** add /notes split view, /todos/{id} 2-col revamp, and ZET-UI-003 (836390d)
- **todos:** add email-style master-detail split view and Open-first default (5dcf809)
- **notes:** extend Zettelkasten canonical auto-tagging to notes (2883bb2)
- **notes:** overhaul /notes into calm Zettelkasten knowledge library (338eae0)
- **todos:** overhaul /todos into calm human-centered task workspace (d2df330)
- **summary:** select description and complete canonical project classification (3e49737)
- **summary:** add canonical Zettelkasten project classifier, CLI, and auto-tagging (9b90d1a)
- **priority:** fix warnings rendering, explain modal fields, and 1-click Today pinning (639550e)
- **summary:** make /summary default landing page for authenticated users (f4b9d89)
- **summary:** add executive summary dashboard with project charts and CLI (91dfec3)
- **dashboard:** keep Today external schedule and retrospective payload strictly bounded (0815bdf)
- **today:** add human retrospectives, calendar external waiting, and technical reports page (c61a200)
- **ui:** prevent horizontal overflow on tablet viewports with min-w-0 (61fe7fd)
- **ui:** compact ModeToggle and optimize Today page density and UX (13fd710)
- **ui:** unify sidebar text-sm sizing and organize grouped navigation (ad4dade)
- **ui:** show version and commit hash in layout and enable PWA autoUpdate (078f929)
- **ui:** standardize full-width Notion-style compact layout and typography (fbaf9cf)

## 1.10.20

Released on **2026-11-22**.

- **classify:** move typePlan and areaPlan definition before null check (100491f)
- **classify:** normalize stale tags on unclassified items and add todos regex (697cc77)
- **classify:** inspect archived tasks to normalize legacy tags (6f03a2e)
- **filters:** scope faceted tags to active view and eliminate tipe:todo (a639ab6)
- **filters:** enable multi-tag AND intersection across Area, Type, and Source (66ed3a3)
- **tags:** eliminate vague area:dev tags and add tasks/notes schema spec (3a04470)
- **tags:** eliminate tipe:other and enforce explicit canonical work types (e8fa663)
- **ui:** add /notes split view, /todos/{id} 2-col revamp, and ZET-UI-003 (836390d)
- **todos:** add email-style master-detail split view and Open-first default (5dcf809)
- **notes:** extend Zettelkasten canonical auto-tagging to notes (2883bb2)
- **notes:** overhaul /notes into calm Zettelkasten knowledge library (338eae0)
- **todos:** overhaul /todos into calm human-centered task workspace (d2df330)
- **summary:** select description and complete canonical project classification (3e49737)
- **summary:** add canonical Zettelkasten project classifier, CLI, and auto-tagging (9b90d1a)
- **priority:** fix warnings rendering, explain modal fields, and 1-click Today pinning (639550e)
- **summary:** make /summary default landing page for authenticated users (f4b9d89)
- **summary:** add executive summary dashboard with project charts and CLI (91dfec3)
- **dashboard:** keep Today external schedule and retrospective payload strictly bounded (0815bdf)
- **today:** add human retrospectives, calendar external waiting, and technical reports page (c61a200)
- **ui:** prevent horizontal overflow on tablet viewports with min-w-0 (61fe7fd)
- **ui:** compact ModeToggle and optimize Today page density and UX (13fd710)
- **ui:** unify sidebar text-sm sizing and organize grouped navigation (ad4dade)
- **ui:** show version and commit hash in layout and enable PWA autoUpdate (078f929)
- **ui:** standardize full-width Notion-style compact layout and typography (fbaf9cf)

## 1.10.19

Released on **2026-11-22**.

- **classify:** normalize stale tags on unclassified items and add todos regex (697cc77)
- **classify:** inspect archived tasks to normalize legacy tags (6f03a2e)
- **filters:** scope faceted tags to active view and eliminate tipe:todo (a639ab6)
- **filters:** enable multi-tag AND intersection across Area, Type, and Source (66ed3a3)
- **tags:** eliminate vague area:dev tags and add tasks/notes schema spec (3a04470)
- **tags:** eliminate tipe:other and enforce explicit canonical work types (e8fa663)
- **ui:** add /notes split view, /todos/{id} 2-col revamp, and ZET-UI-003 (836390d)
- **todos:** add email-style master-detail split view and Open-first default (5dcf809)
- **notes:** extend Zettelkasten canonical auto-tagging to notes (2883bb2)
- **notes:** overhaul /notes into calm Zettelkasten knowledge library (338eae0)
- **todos:** overhaul /todos into calm human-centered task workspace (d2df330)
- **summary:** select description and complete canonical project classification (3e49737)
- **summary:** add canonical Zettelkasten project classifier, CLI, and auto-tagging (9b90d1a)
- **priority:** fix warnings rendering, explain modal fields, and 1-click Today pinning (639550e)
- **summary:** make /summary default landing page for authenticated users (f4b9d89)
- **summary:** add executive summary dashboard with project charts and CLI (91dfec3)
- **dashboard:** keep Today external schedule and retrospective payload strictly bounded (0815bdf)
- **today:** add human retrospectives, calendar external waiting, and technical reports page (c61a200)
- **ui:** prevent horizontal overflow on tablet viewports with min-w-0 (61fe7fd)
- **ui:** compact ModeToggle and optimize Today page density and UX (13fd710)
- **ui:** unify sidebar text-sm sizing and organize grouped navigation (ad4dade)
- **ui:** show version and commit hash in layout and enable PWA autoUpdate (078f929)
- **ui:** standardize full-width Notion-style compact layout and typography (fbaf9cf)

## 1.10.18

Released on **2026-11-22**.

- **classify:** inspect archived tasks to normalize legacy tags (6f03a2e)
- **filters:** scope faceted tags to active view and eliminate tipe:todo (a639ab6)
- **filters:** enable multi-tag AND intersection across Area, Type, and Source (66ed3a3)
- **tags:** eliminate vague area:dev tags and add tasks/notes schema spec (3a04470)
- **tags:** eliminate tipe:other and enforce explicit canonical work types (e8fa663)
- **ui:** add /notes split view, /todos/{id} 2-col revamp, and ZET-UI-003 (836390d)
- **todos:** add email-style master-detail split view and Open-first default (5dcf809)
- **notes:** extend Zettelkasten canonical auto-tagging to notes (2883bb2)
- **notes:** overhaul /notes into calm Zettelkasten knowledge library (338eae0)
- **todos:** overhaul /todos into calm human-centered task workspace (d2df330)
- **summary:** select description and complete canonical project classification (3e49737)
- **summary:** add canonical Zettelkasten project classifier, CLI, and auto-tagging (9b90d1a)
- **priority:** fix warnings rendering, explain modal fields, and 1-click Today pinning (639550e)
- **summary:** make /summary default landing page for authenticated users (f4b9d89)
- **summary:** add executive summary dashboard with project charts and CLI (91dfec3)
- **dashboard:** keep Today external schedule and retrospective payload strictly bounded (0815bdf)
- **today:** add human retrospectives, calendar external waiting, and technical reports page (c61a200)
- **ui:** prevent horizontal overflow on tablet viewports with min-w-0 (61fe7fd)
- **ui:** compact ModeToggle and optimize Today page density and UX (13fd710)
- **ui:** unify sidebar text-sm sizing and organize grouped navigation (ad4dade)
- **ui:** show version and commit hash in layout and enable PWA autoUpdate (078f929)
- **ui:** standardize full-width Notion-style compact layout and typography (fbaf9cf)

## 1.10.17

Released on **2026-11-22**.

- **filters:** scope faceted tags to active view and eliminate tipe:todo (a639ab6)
- **filters:** enable multi-tag AND intersection across Area, Type, and Source (66ed3a3)
- **tags:** eliminate vague area:dev tags and add tasks/notes schema spec (3a04470)
- **tags:** eliminate tipe:other and enforce explicit canonical work types (e8fa663)
- **ui:** add /notes split view, /todos/{id} 2-col revamp, and ZET-UI-003 (836390d)
- **todos:** add email-style master-detail split view and Open-first default (5dcf809)
- **notes:** extend Zettelkasten canonical auto-tagging to notes (2883bb2)
- **notes:** overhaul /notes into calm Zettelkasten knowledge library (338eae0)
- **todos:** overhaul /todos into calm human-centered task workspace (d2df330)
- **summary:** select description and complete canonical project classification (3e49737)
- **summary:** add canonical Zettelkasten project classifier, CLI, and auto-tagging (9b90d1a)
- **priority:** fix warnings rendering, explain modal fields, and 1-click Today pinning (639550e)
- **summary:** make /summary default landing page for authenticated users (f4b9d89)
- **summary:** add executive summary dashboard with project charts and CLI (91dfec3)
- **dashboard:** keep Today external schedule and retrospective payload strictly bounded (0815bdf)
- **today:** add human retrospectives, calendar external waiting, and technical reports page (c61a200)
- **ui:** prevent horizontal overflow on tablet viewports with min-w-0 (61fe7fd)
- **ui:** compact ModeToggle and optimize Today page density and UX (13fd710)
- **ui:** unify sidebar text-sm sizing and organize grouped navigation (ad4dade)
- **ui:** show version and commit hash in layout and enable PWA autoUpdate (078f929)
- **ui:** standardize full-width Notion-style compact layout and typography (fbaf9cf)

## 1.10.16

Released on **2026-11-22**.

- **filters:** enable multi-tag AND intersection across Area, Type, and Source (66ed3a3)
- **tags:** eliminate vague area:dev tags and add tasks/notes schema spec (3a04470)
- **tags:** eliminate tipe:other and enforce explicit canonical work types (e8fa663)
- **ui:** add /notes split view, /todos/{id} 2-col revamp, and ZET-UI-003 (836390d)
- **todos:** add email-style master-detail split view and Open-first default (5dcf809)
- **notes:** extend Zettelkasten canonical auto-tagging to notes (2883bb2)
- **notes:** overhaul /notes into calm Zettelkasten knowledge library (338eae0)
- **todos:** overhaul /todos into calm human-centered task workspace (d2df330)
- **summary:** select description and complete canonical project classification (3e49737)
- **summary:** add canonical Zettelkasten project classifier, CLI, and auto-tagging (9b90d1a)
- **priority:** fix warnings rendering, explain modal fields, and 1-click Today pinning (639550e)
- **summary:** make /summary default landing page for authenticated users (f4b9d89)
- **summary:** add executive summary dashboard with project charts and CLI (91dfec3)
- **dashboard:** keep Today external schedule and retrospective payload strictly bounded (0815bdf)
- **today:** add human retrospectives, calendar external waiting, and technical reports page (c61a200)
- **ui:** prevent horizontal overflow on tablet viewports with min-w-0 (61fe7fd)
- **ui:** compact ModeToggle and optimize Today page density and UX (13fd710)
- **ui:** unify sidebar text-sm sizing and organize grouped navigation (ad4dade)
- **ui:** show version and commit hash in layout and enable PWA autoUpdate (078f929)
- **ui:** standardize full-width Notion-style compact layout and typography (fbaf9cf)

## 1.10.15

Released on **2026-11-22**.

- **tags:** eliminate vague area:dev tags and add tasks/notes schema spec (3a04470)
- **tags:** eliminate tipe:other and enforce explicit canonical work types (e8fa663)
- **ui:** add /notes split view, /todos/{id} 2-col revamp, and ZET-UI-003 (836390d)
- **todos:** add email-style master-detail split view and Open-first default (5dcf809)
- **notes:** extend Zettelkasten canonical auto-tagging to notes (2883bb2)
- **notes:** overhaul /notes into calm Zettelkasten knowledge library (338eae0)
- **todos:** overhaul /todos into calm human-centered task workspace (d2df330)
- **summary:** select description and complete canonical project classification (3e49737)
- **summary:** add canonical Zettelkasten project classifier, CLI, and auto-tagging (9b90d1a)
- **priority:** fix warnings rendering, explain modal fields, and 1-click Today pinning (639550e)
- **summary:** make /summary default landing page for authenticated users (f4b9d89)
- **summary:** add executive summary dashboard with project charts and CLI (91dfec3)
- **dashboard:** keep Today external schedule and retrospective payload strictly bounded (0815bdf)
- **today:** add human retrospectives, calendar external waiting, and technical reports page (c61a200)
- **ui:** prevent horizontal overflow on tablet viewports with min-w-0 (61fe7fd)
- **ui:** compact ModeToggle and optimize Today page density and UX (13fd710)
- **ui:** unify sidebar text-sm sizing and organize grouped navigation (ad4dade)
- **ui:** show version and commit hash in layout and enable PWA autoUpdate (078f929)
- **ui:** standardize full-width Notion-style compact layout and typography (fbaf9cf)

## 1.10.14

Released on **2026-11-22**.

- **tags:** eliminate tipe:other and enforce explicit canonical work types (e8fa663)
- **ui:** add /notes split view, /todos/{id} 2-col revamp, and ZET-UI-003 (836390d)
- **todos:** add email-style master-detail split view and Open-first default (5dcf809)
- **notes:** extend Zettelkasten canonical auto-tagging to notes (2883bb2)
- **notes:** overhaul /notes into calm Zettelkasten knowledge library (338eae0)
- **todos:** overhaul /todos into calm human-centered task workspace (d2df330)
- **summary:** select description and complete canonical project classification (3e49737)
- **summary:** add canonical Zettelkasten project classifier, CLI, and auto-tagging (9b90d1a)
- **priority:** fix warnings rendering, explain modal fields, and 1-click Today pinning (639550e)
- **summary:** make /summary default landing page for authenticated users (f4b9d89)
- **summary:** add executive summary dashboard with project charts and CLI (91dfec3)
- **dashboard:** keep Today external schedule and retrospective payload strictly bounded (0815bdf)
- **today:** add human retrospectives, calendar external waiting, and technical reports page (c61a200)
- **ui:** prevent horizontal overflow on tablet viewports with min-w-0 (61fe7fd)
- **ui:** compact ModeToggle and optimize Today page density and UX (13fd710)
- **ui:** unify sidebar text-sm sizing and organize grouped navigation (ad4dade)
- **ui:** show version and commit hash in layout and enable PWA autoUpdate (078f929)
- **ui:** standardize full-width Notion-style compact layout and typography (fbaf9cf)

## 1.10.13

Released on **2026-11-22**.

- **ui:** add /notes split view, /todos/{id} 2-col revamp, and ZET-UI-003 (836390d)
- **todos:** add email-style master-detail split view and Open-first default (5dcf809)
- **notes:** extend Zettelkasten canonical auto-tagging to notes (2883bb2)
- **notes:** overhaul /notes into calm Zettelkasten knowledge library (338eae0)
- **todos:** overhaul /todos into calm human-centered task workspace (d2df330)
- **summary:** select description and complete canonical project classification (3e49737)
- **summary:** add canonical Zettelkasten project classifier, CLI, and auto-tagging (9b90d1a)
- **priority:** fix warnings rendering, explain modal fields, and 1-click Today pinning (639550e)
- **summary:** make /summary default landing page for authenticated users (f4b9d89)
- **summary:** add executive summary dashboard with project charts and CLI (91dfec3)
- **dashboard:** keep Today external schedule and retrospective payload strictly bounded (0815bdf)
- **today:** add human retrospectives, calendar external waiting, and technical reports page (c61a200)
- **ui:** prevent horizontal overflow on tablet viewports with min-w-0 (61fe7fd)
- **ui:** compact ModeToggle and optimize Today page density and UX (13fd710)
- **ui:** unify sidebar text-sm sizing and organize grouped navigation (ad4dade)
- **ui:** show version and commit hash in layout and enable PWA autoUpdate (078f929)
- **ui:** standardize full-width Notion-style compact layout and typography (fbaf9cf)

## 1.10.12

Released on **2026-11-22**.

- **todos:** add email-style master-detail split view and Open-first default (5dcf809)
- **notes:** extend Zettelkasten canonical auto-tagging to notes (2883bb2)
- **notes:** overhaul /notes into calm Zettelkasten knowledge library (338eae0)
- **todos:** overhaul /todos into calm human-centered task workspace (d2df330)
- **summary:** select description and complete canonical project classification (3e49737)
- **summary:** add canonical Zettelkasten project classifier, CLI, and auto-tagging (9b90d1a)
- **priority:** fix warnings rendering, explain modal fields, and 1-click Today pinning (639550e)
- **summary:** make /summary default landing page for authenticated users (f4b9d89)
- **summary:** add executive summary dashboard with project charts and CLI (91dfec3)
- **dashboard:** keep Today external schedule and retrospective payload strictly bounded (0815bdf)
- **today:** add human retrospectives, calendar external waiting, and technical reports page (c61a200)
- **ui:** prevent horizontal overflow on tablet viewports with min-w-0 (61fe7fd)
- **ui:** compact ModeToggle and optimize Today page density and UX (13fd710)
- **ui:** unify sidebar text-sm sizing and organize grouped navigation (ad4dade)
- **ui:** show version and commit hash in layout and enable PWA autoUpdate (078f929)
- **ui:** standardize full-width Notion-style compact layout and typography (fbaf9cf)

## 1.10.11

Released on **2026-11-22**.

- **notes:** extend Zettelkasten canonical auto-tagging to notes (2883bb2)
- **notes:** overhaul /notes into calm Zettelkasten knowledge library (338eae0)
- **todos:** overhaul /todos into calm human-centered task workspace (d2df330)
- **summary:** select description and complete canonical project classification (3e49737)
- **summary:** add canonical Zettelkasten project classifier, CLI, and auto-tagging (9b90d1a)
- **priority:** fix warnings rendering, explain modal fields, and 1-click Today pinning (639550e)
- **summary:** make /summary default landing page for authenticated users (f4b9d89)
- **summary:** add executive summary dashboard with project charts and CLI (91dfec3)
- **dashboard:** keep Today external schedule and retrospective payload strictly bounded (0815bdf)
- **today:** add human retrospectives, calendar external waiting, and technical reports page (c61a200)
- **ui:** prevent horizontal overflow on tablet viewports with min-w-0 (61fe7fd)
- **ui:** compact ModeToggle and optimize Today page density and UX (13fd710)
- **ui:** unify sidebar text-sm sizing and organize grouped navigation (ad4dade)
- **ui:** show version and commit hash in layout and enable PWA autoUpdate (078f929)
- **ui:** standardize full-width Notion-style compact layout and typography (fbaf9cf)

## 1.10.10

Released on **2026-11-22**.

- **notes:** overhaul /notes into calm Zettelkasten knowledge library (338eae0)
- **todos:** overhaul /todos into calm human-centered task workspace (d2df330)
- **summary:** select description and complete canonical project classification (3e49737)
- **summary:** add canonical Zettelkasten project classifier, CLI, and auto-tagging (9b90d1a)
- **priority:** fix warnings rendering, explain modal fields, and 1-click Today pinning (639550e)
- **summary:** make /summary default landing page for authenticated users (f4b9d89)
- **summary:** add executive summary dashboard with project charts and CLI (91dfec3)
- **dashboard:** keep Today external schedule and retrospective payload strictly bounded (0815bdf)
- **today:** add human retrospectives, calendar external waiting, and technical reports page (c61a200)
- **ui:** prevent horizontal overflow on tablet viewports with min-w-0 (61fe7fd)
- **ui:** compact ModeToggle and optimize Today page density and UX (13fd710)
- **ui:** unify sidebar text-sm sizing and organize grouped navigation (ad4dade)
- **ui:** show version and commit hash in layout and enable PWA autoUpdate (078f929)
- **ui:** standardize full-width Notion-style compact layout and typography (fbaf9cf)

## 1.10.9

Released on **2026-11-22**.

- **todos:** overhaul /todos into calm human-centered task workspace (d2df330)
- **summary:** select description and complete canonical project classification (3e49737)
- **summary:** add canonical Zettelkasten project classifier, CLI, and auto-tagging (9b90d1a)
- **priority:** fix warnings rendering, explain modal fields, and 1-click Today pinning (639550e)
- **summary:** make /summary default landing page for authenticated users (f4b9d89)
- **summary:** add executive summary dashboard with project charts and CLI (91dfec3)
- **dashboard:** keep Today external schedule and retrospective payload strictly bounded (0815bdf)
- **today:** add human retrospectives, calendar external waiting, and technical reports page (c61a200)
- **ui:** prevent horizontal overflow on tablet viewports with min-w-0 (61fe7fd)
- **ui:** compact ModeToggle and optimize Today page density and UX (13fd710)
- **ui:** unify sidebar text-sm sizing and organize grouped navigation (ad4dade)
- **ui:** show version and commit hash in layout and enable PWA autoUpdate (078f929)
- **ui:** standardize full-width Notion-style compact layout and typography (fbaf9cf)

## 1.10.8

Released on **2026-11-22**.

- **summary:** select description and complete canonical project classification (3e49737)
- **summary:** add canonical Zettelkasten project classifier, CLI, and auto-tagging (9b90d1a)
- **priority:** fix warnings rendering, explain modal fields, and 1-click Today pinning (639550e)
- **summary:** make /summary default landing page for authenticated users (f4b9d89)
- **summary:** add executive summary dashboard with project charts and CLI (91dfec3)
- **dashboard:** keep Today external schedule and retrospective payload strictly bounded (0815bdf)
- **today:** add human retrospectives, calendar external waiting, and technical reports page (c61a200)
- **ui:** prevent horizontal overflow on tablet viewports with min-w-0 (61fe7fd)
- **ui:** compact ModeToggle and optimize Today page density and UX (13fd710)
- **ui:** unify sidebar text-sm sizing and organize grouped navigation (ad4dade)
- **ui:** show version and commit hash in layout and enable PWA autoUpdate (078f929)
- **ui:** standardize full-width Notion-style compact layout and typography (fbaf9cf)

## 1.10.7

Released on **2026-11-22**.

- **summary:** add canonical Zettelkasten project classifier, CLI, and auto-tagging (9b90d1a)
- **priority:** fix warnings rendering, explain modal fields, and 1-click Today pinning (639550e)
- **summary:** make /summary default landing page for authenticated users (f4b9d89)
- **summary:** add executive summary dashboard with project charts and CLI (91dfec3)
- **dashboard:** keep Today external schedule and retrospective payload strictly bounded (0815bdf)
- **today:** add human retrospectives, calendar external waiting, and technical reports page (c61a200)
- **ui:** prevent horizontal overflow on tablet viewports with min-w-0 (61fe7fd)
- **ui:** compact ModeToggle and optimize Today page density and UX (13fd710)
- **ui:** unify sidebar text-sm sizing and organize grouped navigation (ad4dade)
- **ui:** show version and commit hash in layout and enable PWA autoUpdate (078f929)
- **ui:** standardize full-width Notion-style compact layout and typography (fbaf9cf)

## 1.10.6

Released on **2026-11-22**.

- **priority:** fix warnings rendering, explain modal fields, and 1-click Today pinning (639550e)
- **summary:** make /summary default landing page for authenticated users (f4b9d89)
- **summary:** add executive summary dashboard with project charts and CLI (91dfec3)
- **dashboard:** keep Today external schedule and retrospective payload strictly bounded (0815bdf)
- **today:** add human retrospectives, calendar external waiting, and technical reports page (c61a200)
- **ui:** prevent horizontal overflow on tablet viewports with min-w-0 (61fe7fd)
- **ui:** compact ModeToggle and optimize Today page density and UX (13fd710)
- **ui:** unify sidebar text-sm sizing and organize grouped navigation (ad4dade)
- **ui:** show version and commit hash in layout and enable PWA autoUpdate (078f929)
- **ui:** standardize full-width Notion-style compact layout and typography (fbaf9cf)

## 1.10.5

Released on **2026-11-22**.

- **summary:** make /summary default landing page for authenticated users (f4b9d89)
- **summary:** add executive summary dashboard with project charts and CLI (91dfec3)
- **dashboard:** keep Today external schedule and retrospective payload strictly bounded (0815bdf)
- **today:** add human retrospectives, calendar external waiting, and technical reports page (c61a200)
- **ui:** prevent horizontal overflow on tablet viewports with min-w-0 (61fe7fd)
- **ui:** compact ModeToggle and optimize Today page density and UX (13fd710)
- **ui:** unify sidebar text-sm sizing and organize grouped navigation (ad4dade)
- **ui:** show version and commit hash in layout and enable PWA autoUpdate (078f929)
- **ui:** standardize full-width Notion-style compact layout and typography (fbaf9cf)

## 1.10.4

Released on **2026-11-22**.

- **summary:** add executive summary dashboard with project charts and CLI (91dfec3)
- **dashboard:** keep Today external schedule and retrospective payload strictly bounded (0815bdf)
- **today:** add human retrospectives, calendar external waiting, and technical reports page (c61a200)
- **ui:** prevent horizontal overflow on tablet viewports with min-w-0 (61fe7fd)
- **ui:** compact ModeToggle and optimize Today page density and UX (13fd710)
- **ui:** unify sidebar text-sm sizing and organize grouped navigation (ad4dade)
- **ui:** show version and commit hash in layout and enable PWA autoUpdate (078f929)
- **ui:** standardize full-width Notion-style compact layout and typography (fbaf9cf)

## 1.10.3

Released on **2026-11-22**.

- **dashboard:** keep Today external schedule and retrospective payload strictly bounded (0815bdf)
- **today:** add human retrospectives, calendar external waiting, and technical reports page (c61a200)
- **ui:** prevent horizontal overflow on tablet viewports with min-w-0 (61fe7fd)
- **ui:** compact ModeToggle and optimize Today page density and UX (13fd710)
- **ui:** unify sidebar text-sm sizing and organize grouped navigation (ad4dade)
- **ui:** show version and commit hash in layout and enable PWA autoUpdate (078f929)
- **ui:** standardize full-width Notion-style compact layout and typography (fbaf9cf)

## 1.10.2

Released on **2026-11-22**.

- **today:** add human retrospectives, calendar external waiting, and technical reports page (c61a200)
- **ui:** prevent horizontal overflow on tablet viewports with min-w-0 (61fe7fd)
- **ui:** compact ModeToggle and optimize Today page density and UX (13fd710)
- **ui:** unify sidebar text-sm sizing and organize grouped navigation (ad4dade)
- **ui:** show version and commit hash in layout and enable PWA autoUpdate (078f929)
- **ui:** standardize full-width Notion-style compact layout and typography (fbaf9cf)

## 1.9.5

Released on **2026-11-22**.

- **ui:** prevent horizontal overflow on tablet viewports with min-w-0 (61fe7fd)
- **ui:** compact ModeToggle and optimize Today page density and UX (13fd710)
- **ui:** unify sidebar text-sm sizing and organize grouped navigation (ad4dade)
- **ui:** show version and commit hash in layout and enable PWA autoUpdate (078f929)
- **ui:** standardize full-width Notion-style compact layout and typography (fbaf9cf)

## 1.9.4

Released on **2026-11-22**.

- **ui:** compact ModeToggle and optimize Today page density and UX (13fd710)
- **ui:** unify sidebar text-sm sizing and organize grouped navigation (ad4dade)
- **ui:** show version and commit hash in layout and enable PWA autoUpdate (078f929)
- **ui:** standardize full-width Notion-style compact layout and typography (fbaf9cf)

## 1.9.3

Released on **2026-11-22**.

- **ui:** unify sidebar text-sm sizing and organize grouped navigation (ad4dade)
- **ui:** show version and commit hash in layout and enable PWA autoUpdate (078f929)
- **ui:** standardize full-width Notion-style compact layout and typography (fbaf9cf)

## 1.9.2

Released on **2026-11-22**.

- **ui:** show version and commit hash in layout and enable PWA autoUpdate (078f929)
- **ui:** standardize full-width Notion-style compact layout and typography (fbaf9cf)

## 1.9.1

Released on **2026-11-22**.

- **ui:** standardize full-width Notion-style compact layout and typography (fbaf9cf)

## 1.9.0

Released on **2026-11-22**.

- **intelligence:** add V1.9 effectiveness measurement loop and guarded autonomous dispatch (880b21d)

## 1.8.0

Released on **2026-11-22**.

- **intelligence:** auto-promote safe high-priority improvements to Pareto Priority Queue (b7fd85b)
- **build:** make npm run build atomic to prevent missing Vite manifest during deploy (#65) (ece16e9)
- **security:** patch Dependabot alerts #300, #299, #297 and composer advisories (#64) (41ce6ca)
- **priority:** integrate weekly focus day-theme allocation into PriorityEngine, PriorityQueueBuilder, and DayPlanner (8e55bb6)
- **api:** support tag name in byTag, make event append idempotent, and fix auto-release cli flag (90c6e96)

## 1.5.4

Released on **2026-11-20**.

- **build:** make npm run build atomic to prevent missing Vite manifest during deploy (#65) (ece16e9)
- **security:** patch Dependabot alerts #300, #299, #297 and composer advisories (#64) (41ce6ca)
- **priority:** integrate weekly focus day-theme allocation into PriorityEngine, PriorityQueueBuilder, and DayPlanner (8e55bb6)
- **api:** support tag name in byTag, make event append idempotent, and fix auto-release cli flag (90c6e96)

## 1.5.3

Released on **2026-11-19**.

- **security:** patch Dependabot alerts #300, #299, #297 and composer advisories (#64) (41ce6ca)
- **priority:** integrate weekly focus day-theme allocation into PriorityEngine, PriorityQueueBuilder, and DayPlanner (8e55bb6)
- **api:** support tag name in byTag, make event append idempotent, and fix auto-release cli flag (90c6e96)

## 1.5.2

Released on **2026-11-19**.

- **priority:** integrate weekly focus day-theme allocation into PriorityEngine, PriorityQueueBuilder, and DayPlanner (8e55bb6)
- **api:** support tag name in byTag, make event append idempotent, and fix auto-release cli flag (90c6e96)

## 1.5.1

Released on **2026-11-18**.

- **api:** support tag name in byTag, make event append idempotent, and fix auto-release cli flag (90c6e96)

## 1.5.0

Released on **2026-11-18**.

- **calendar:** add weekly focus allocation calendar, CLI, and compact Notion UI (4cde6a3)
- **security:** resolve all npm audit vulnerabilities in graph-service (e8b5d3c)
- **agent:** pin due_date null in priority ordering test to prevent Faker date flakiness (11b8b46)
- **ai:** explicitly configure coding_agent.models in CodingAgentPromptTest ca0c4a5
- **agent:** enforce dependency guard and integrate priority-aware dispatch UI ddb2746
- **ai:** add feature-flagged human-reviewed AI Todo triage d805255
- **ai:** extract shared KenariClient with free-model allowlist and refactor prompt controller 518bc12
- **ci:** add gitleaks secret scanning to prevent credential leaks 113eff7
- **deps:** update graph-service lockfile to resolve dependency advisories 98250e4
- **today:** apply Notion-style compact layout to Today and FocusGreeting f4612e3
- **today:** surface FocusGreeting above Today grid and make items actionable links 6d29961
- **broadcasting:** re-enable authenticated /broadcasting/auth route 0eb55aa

## 1.4.5

Released on **2026-11-18**.

- **security:** resolve all npm audit vulnerabilities in graph-service (e8b5d3c)
- **agent:** pin due_date null in priority ordering test to prevent Faker date flakiness (11b8b46)
- **ai:** explicitly configure coding_agent.models in CodingAgentPromptTest ca0c4a5
- **agent:** enforce dependency guard and integrate priority-aware dispatch UI ddb2746
- **ai:** add feature-flagged human-reviewed AI Todo triage d805255
- **ai:** extract shared KenariClient with free-model allowlist and refactor prompt controller 518bc12
- **ci:** add gitleaks secret scanning to prevent credential leaks 113eff7
- **deps:** update graph-service lockfile to resolve dependency advisories 98250e4
- **today:** apply Notion-style compact layout to Today and FocusGreeting f4612e3
- **today:** surface FocusGreeting above Today grid and make items actionable links 6d29961
- **broadcasting:** re-enable authenticated /broadcasting/auth route 0eb55aa

## 1.4.4

Released on **2026-11-18**.

- **ai:** explicitly configure coding_agent.models in CodingAgentPromptTest ca0c4a5
- **agent:** enforce dependency guard and integrate priority-aware dispatch UI ddb2746
- **ai:** add feature-flagged human-reviewed AI Todo triage d805255
- **ai:** extract shared KenariClient with free-model allowlist and refactor prompt controller 518bc12
- **ci:** add gitleaks secret scanning to prevent credential leaks 113eff7
- **deps:** update graph-service lockfile to resolve dependency advisories 98250e4
- **today:** apply Notion-style compact layout to Today and FocusGreeting f4612e3
- **today:** surface FocusGreeting above Today grid and make items actionable links 6d29961
- **broadcasting:** re-enable authenticated /broadcasting/auth route 0eb55aa

## 1.4.3

Released on **2026-11-18**.

- **ci:** add gitleaks secret scanning to prevent credential leaks 113eff7
- **deps:** update graph-service lockfile to resolve dependency advisories 98250e4
- **today:** apply Notion-style compact layout to Today and FocusGreeting f4612e3
- **today:** surface FocusGreeting above Today grid and make items actionable links 6d29961
- **broadcasting:** re-enable authenticated /broadcasting/auth route 0eb55aa

## 1.4.2

Released on **2026-11-18**.

- **today:** apply Notion-style compact layout to Today and FocusGreeting f4612e3
- **today:** surface FocusGreeting above Today grid and make items actionable links 6d29961
- **broadcasting:** re-enable authenticated /broadcasting/auth route 0eb55aa

## 1.4.1

Released on **2026-11-18**.

- **broadcasting:** re-enable authenticated /broadcasting/auth route 0eb55aa

## 1.4.0

Released on **2026-11-18**.

- **ops:** add deploy marker accuracy, scheduled CI/CD sync, and CLI Auth Broker fd533bf
- **engineering:** select actual CodingAgentJob columns in registry c881eb1

## 1.3.1

Released on **2026-11-18**.

- **engineering:** select actual CodingAgentJob columns in registry c881eb1

## 1.3.0

Released on **2026-11-18**.

- **engineering:** add Engineering Control Center with drift and CI/CD timeline e86a703
- **ci:** pass app credential flag via preflight job output instead of step if secrets ba3e7c9
- **engineering:** preserve deployed tag when local marker is absent 0b89854

## 1.2.0

Released on **2026-11-18**.

- **plan:** record approved Work Memory consolidation design and P0 implementation plan 09e6bfe
- **api:** expose read-only weekly digest without changing report contracts f4523ce
- **nav:** regroup primary sidebar into six destinations without removing routes d8aebf4
- **priority:** implement artisan priority command, dynamic date handling, and parity tests 406889d
- **priority:** implement domain priority engine, models, migrations, api, and tests f0a9ce4
- **reports:** add headless weekly digest with provenance and not-measured metrics 46cba2f
- **reports:** show sourced weekly digest above legacy reports d836069
- **today:** add read-only aggregation props without changing dashboard contract 0d8e672
- **today:** render sourced work memory blocks with honest empty states 80f8835
- **reports:** pin bounded weekly digest response with large dataset 6014cca
- **deps:** align Tiptap lockfile versions to 3.34.0 for reproducible npm ci 55491bf
- **deps:** declare Tiptap peer packages required by zettly-editor fc3097b
- **deps:** regenerate package-lock.json with npm 10 for CI parity a88cc6c
- **deps:** regenerate package-lock.json with strict peer resolution for CI b239264
- **integration:** wire Today dashboard to PriorityQueueBuilder and fix TodoPriorityController import 5bc87eb
- **priority:** remediate PR #50 release blockers ddb670e
- **priority:** replace Vue page with React Inertia Index.jsx and validate Tiptap peer contract 1a9f7fe
- **reports:** include overdue actions, match tags case-insensitively, bound digest payloads 99a2602

## 1.1.0

Released on **2026-11-15**.

- **release:** adopt commiter release v2 (8445f43)
- **release:** record the missing 0.12.42 entry (6b18624)
- upgrade @programinglive/zettly-editor to v1.0.0 modern-only (#47) (d60d62d)
- sync CodingAgentJob default model with config and remediate brace-expansion advisory (#48) (a4ebc75)
- **release:** add protected-tag preflight, concurrency, and GitHub App token support (#49) (db89e05)
- **agent:** prune stale worktree registrations and orphan agent branches (740db74)
- **agent:** prune finished job worktrees and guard the free model allowlist at claim (19866b6)

## 0.12.42 – 📝 Documentation

Released on **2026-11-11**.

- **release:** record v0.12.41 release notes (97b9c1f)
- **agent:** expose release approval over the API for BOTOL (#37) (bc248c2)

## 0.12.41 – ✨ Features

Released on **2026-11-11**.

- **focus:** list every active focus on the dashboard (fe28824)

## 0.12.40 – 🐛 Bug Fixes

Released on **2026-11-11**.

- **deploy:** chown storage in whichever stage runs, not only the reset stage (81b1ffe)
- **release:** merge fix/deploy-chown-both-stages into main (6b87616)

## 0.12.39 – 🐛 Bug Fixes

Released on **2026-11-11**.

- **deploy:** hand storage back to the web user after the root git reset (e8f7bfb)
- **release:** merge fix/deploy-chown-after-reset into main (d8814f6)

## 0.12.38 – ✨ Features

Released on **2026-11-11**.

- **focus:** add the focus board endpoint and page (2bfb4cb)
- **release:** record v0.12.37 release notes (fe109d1)
- **deploy:** run artisan as the web user so compiled views stay writable (106557f)
- **release:** 0.12.37 🚀 (454ea1d)
- **release:** merge fix/deploy-artisan-as-web-user into main (721d07f)

## 0.12.37 – ✨ Features

Released on **2026-11-11**.

- **focus:** add the focus board endpoint and page (2bfb4cb)

## 0.12.36 – 📝 Documentation

Released on **2026-11-11**.

- **deploy:** explain the two-stage re-exec in the script header (9e39478)
- **release:** merge docs/deploy-two-stages into main (1e38ed0)

## 0.12.35 – 🐛 Bug Fixes

Released on **2026-11-11**.

- **deploy:** remove the first temp copy when the script re-executes (a3ee545)
- **release:** merge fix/deploy-tmp-cleanup into main (364698d)

## 0.12.34 – 📝 Documentation

Released on **2026-11-11**.

- explain why the deploy script re-executes the shipped version (0ad3fe1)
- **release:** merge docs/deploy-script-late-step into main (11c2d89)

## 0.12.33 – 🐛 Bug Fixes

Released on **2026-11-11**.

- **deploy:** run the deploy script shipped by the target release, not the previous one (9383441)
- **release:** merge fix/deploy-runs-target-script into main (2fea53b)

## 0.12.32 – 🐛 Bug Fixes

Released on **2026-11-11**.

- **deploy:** restart queue workers so a release actually runs the new job code (a10d868)
- **release:** merge fix/deploy-restarts-workers into main (41400dc)

## 0.12.31 – 🐛 Bug Fixes

Released on **2026-11-11**.

- **reports:** stop the queue worker failing to resolve the report job handler (247485a)
- **release:** merge fix/report-job-container-resolution into main (33735cd)

## 0.12.30 – 📝 Documentation

Released on **2026-11-11**.

- document the tag auto-deploy path to bw-app (38249ff)
- **release:** merge chore/document-auto-deploy into main (499d8dc)

## 0.12.29 – 👷 Continuous Integration

Released on **2026-11-11**.

- pin every workflow to the bw-tools runner and add a test pipeline (9543a5e)
- **release:** merge ci/bw-tools-runner-standard into main (6e862b5)

## 0.12.28 – 🐛 Bug Fixes

Released on **2026-11-11**.

- **graph:** declare services.graph.enabled so GRAPH_SERVICE_ENABLED takes effect (0a47d9e)
- **release:** merge fix/graph-sync-disable-switch into main (ccb3399)

## 0.12.27 – ✨ Features

Released on **2026-11-11**.

- **api:** add paginated tag-scoped todo listing endpoint (d7358ab)
- **api:** scope tag todos to the caller and mirror index type defaults (b44874c)
- **plan:** mark implementation steps complete (1184199)
- **release:** record v0.12.26 release notes (e2b35b6)
- **release:** merge feat/api-todos-by-tag into main (382445a)

## 0.12.26 – 📝 Documentation

Released on **2026-11-10**.

- **release:** record v0.12.25 release notes (a779529)
- **agent:** select position column on todo checklist items for PostgreSQL compatibility (4299cca)

## 0.12.25 – ✨ Features

Released on **2026-11-10**.

- **agent:** consolidate Factory engineering hub features into Zettly (05643e3)
- **release:** merge feat/consolidate-factory-to-zettly into main (1103f3b)

## 0.12.24 – ✨ Features

Released on **2026-11-10**.

- **agent:** add real-time worker execution phases, live status banner, and accelerated polling (0d667bd)

## 0.12.22 – 📝 Documentation

Released on **2026-11-10**.

- **release:** record v0.12.21 release notes (eb18506)
- migrate all workflows to bw-tools self-hosted runner (5be0eed)
- **agent:** expand instruction limit to 20k chars and clamp AI prompt generation (1b57471)

## 0.12.21 – ✨ Features

Released on **2026-11-10**.

- **agent:** add AI magic wand prompt generator and enhancer (5689f64)

## 0.12.17 – 📝 Documentation

Released on **2026-11-10**.

- record v0.12.16 release notes entry (55e8cb0)
- **agent:** complete coding job 4 (8d7eacc)
- **agent:** separate form.transform and form.post in coding agent index (5dd8ce1)
- **worker:** run composer install before php artisan key:generate in setup (#28) (f0c2ae2)

## 0.12.16 – 🐛 Bug Fixes

Released on **2026-11-10**.

- **agent:** configure custom model provider and env key for kenari codex worker (#23) (2595d59)
- **worker:** configure git author identity for automated job commits (#24) (77de58f)
- **worker:** install php-gd and configure env setup in repositories (#25) (97b2ba8)
- **agent:** add model selection with agnes-3-0-flash:free as default (#27) (dc91dee)
- add CODING_AGENT_MODELS and DEFAULT_MODEL to env.example (4f51dda)

## 0.12.15 – 🐛 Bug Fixes

Released on **2026-11-10**.

- **agent:** allow worker user to execute installed node and codex CLIs (#21) (307e08d)
- **deploy:** add zettly deploy script and owner agent config defaults (#22) (bc42c0d)

## 0.12.14 – Coding Agent Pilot

Released on **2026-11-10**.

The owner-only coding workspace, worker API, and release review records are included. The coding workspace remains disabled by default while the private VM worker and credentials are verified.

- **release:** 0.12.10 🚀 f180b30
- **release:** 0.12.11 🚀 98fc2e3
- **release:** 0.12.12 🚀 004dc49
- **release:** 0.12.13 🚀 9269931
- **release:** 0.12.9 🚀 7b2a6ce
- isolate broadcast and command environment 02e6b6b
- **agent:** add leased worker API f45abb0
- **agent:** add mobile coding workspace 645784b
- **agent:** add owner guard and job records 4ffd953
- **agent:** add owner job controls 2572482
- **agent:** add owner worker-token setup 4839b68
- **agent:** add private VM worker pilot 6be54e2
- **agent:** record exact-commit release approval 2f9c21c
- **journal:** add D:/code/zettly to the OpenCode plugin's hook search paths 85e636f
- **reports:** replace placeholder historical comparison with real data 63204de
- **reports:** structured report_summaries recap store with visuals and backfill 287a2d8
- **tags:** give drawings and journal entries zettelkasten tags ed47d76
- **tags:** normalise legacy tags onto the four zettelkasten axes 5d39526
- **ui:** show tags as axis chips and group the filter by axis f8e6429
- **agent:** clarify VM access verification cea1827
- **agent:** record verified VM access a395b0a
- design Zettly mobile coding agent c327f7f
- plan Zettly coding agent control plane 8a555c6
- record v0.12.10 release notes entry ccb1a4f
- record v0.12.11 release notes entry e6bca63
- record v0.12.12 release notes entry 70b7c9f
- record v0.12.13 release notes entry 7ebb9d6
- record v0.12.8 release notes entry a98ab9c
- record v0.12.9 release notes entry 03ed672
- **tags:** document the four tag axes, backfill and normalisation 49d03ea
- **agent:** deploy worker releases through GCP startup 91ce9e0
- **agent:** package worker release artifact 4af597a
- **agent-api:** make started_at optional so client Stop updates are accepted 8b7ae0b
- **agent:** use reachable Ubuntu mirror on pilot VM a32bb10
- **reports:** repair agent-session active time and harden sparse comparison c5ca3c9

## 0.12.13 – 📝 Documentation

Released on **2026-11-09**.

- record v0.12.12 release notes entry (70b7c9f)
- **journal:** add D:/code/zettly to the OpenCode plugin's hook search paths (85e636f)

## 0.12.12 – 📝 Documentation

Released on **2026-11-09**.

- record v0.12.11 release notes entry (e6bca63)
- **agent-api:** make started_at optional so client Stop updates are accepted (8b7ae0b)

## 0.12.11 – 📝 Documentation

Released on **2026-11-09**.

- record v0.12.10 release notes entry (ccb1a4f)
- **reports:** repair agent-session active time and harden sparse comparison (c5ca3c9)

## 0.12.10 – 📝 Documentation

Released on **2026-11-09**.

- record v0.12.9 release notes entry (03ed672)
- **reports:** replace placeholder historical comparison with real data (63204de)

## 0.12.9 – 📝 Documentation

Released on **2026-11-09**.

- record v0.12.8 release notes entry (a98ab9c)
- **reports:** structured report_summaries recap store with visuals and backfill (287a2d8)

## 0.12.8 – 📝 Documentation

Released on **2026-11-09**.

- record v0.12.7 release notes and guard the legacy report link (fa693b2)
- **reports:** human-readable recaps and digest-first reports UX (3d3880e)

## 0.12.7 – ✨ Features

Released on **2026-11-09**.

- **cli:** add checklist subtasks, related links, attachments, and status shortcuts (bb996a0)
- **reports:** add in-app reports workspace for work recaps (67f41b5)
- **deps:** lock marked, which package.json declares but the lockfile missed (c95f524)
- **cli:** allow mutable assignment for positional id shorthand and resolve endpoint (22b448f)
- **reports:** write-only catch-up for missed nights and deterministic nightly tests (3bcab57)
- **routes:** move the in-app report detail under /reports/view (62abfa3)

## 0.12.5 – 🧹 Chores

Released on **2026-11-07**.

- cleanup after release (a8afd3a)
- cleanup after release (a4042cb)
- **deps:** bump paragonie/sodium_compat from 2.4.0 to 2.5.0 (2c68918)
- **deps:** bump qs from 6.14.0 to 6.14.1 in /graph-service (c60b408)
- ignore __pycache__ in Zettly repo (a73e604)
- **kanban:** stop logging the whole board on every drag (a983097)
- **release:** 0.12.4 🚀 (e7d7b9d)
- remove committed __pycache__, add Python bytecode to .gitignore (7849938)
- **security:** keep real credentials out of .env files in the public repo (e406117)
- **testing:** remove unused GEMINI_API_KEY from .env.testing (5343dd1)
- **dashboard:** stop shipping the todo list to a page that never read it (6afb12a)
- **db:** index user_id on the eight tables that filter by it (87a9c50)
- **graph:** sync graph events through the queue (debbab1)
- **habits:** stop querying once per habit when listing habits (f53e3ce)
- **reports:** enqueue deliveries in one pass instead of one report at a time (bbf0f87)
- run the suite without a built frontend (01fd7c5)
- **tldraw:** add integration test covering the shared token class (0dfdd51)
- clarify hook file location before journal repo removal (0891a3b)
- close out Zettly CLI rollout (#11) (f59ea7c)
- **deploy:** expose the atomic build as npm run build:atomic (9513f07)
- **env:** contoh konfigurasi Reverb, buang Gemini dan Algolia (c3abb81)
- **env:** warn that APP_DEBUG must be off in production (c8f0422)
- **graph:** explain how the service runs, and why it re-seeds (b8937dc)
- journal consolidation setup and deprecation checklist (d1e926a)
- **journal:** stop telling people env vars are enough, and mark the repo checklist done (164a6d0)
- **notifications:** document and verify discord rich embed formatting (db52a98)
- refresh README for current Zettly app (b2f611d)
- **accounts:** add guarded owner merge command (5c9c5e7)
- add focus api endpoints and insomnia collection (38bbace)
- **cli:** add TLDraw shape operations (#9) (433605c)
- **cli:** add Zettly command-line client (#7) (66e4e5b)
- **errors:** give 403/404/405/419/500/503 a real page (4c7d181)
- **hook:** add cross-platform Codex hook installer + setup doc (e393346)
- **hook:** move codex_journal.py + tests + Codex setup guide into Zettly (f7e81d4)
- **journal:** add agent session ingest service with redaction and categorisation (024a3df)
- **journal:** add agent session, journal entry, and report tables (98541e6)
- **journal:** add journal entry API (2ff6561)
- **journal:** add journal models, relations, and factories (f975ece)
- **journal:** add report delivery service and queued jobs (c304d3c)
- **journal:** add report generation and channel management API (0dc3904)
- **journal:** add server-side report generator with WIB period boundaries (a1df770)
- **journal:** add the missing /journal page (0d84974)
- **journal:** add the OpenCode plugin and stop recommending env-only setup (803bd16)
- **journal:** expose agent session ingest API (93c9e75)
- **journal:** import legacy SQLite and Markdown journal data (3bfafd6)
- **journal:** schedule daily report generation and delivery (03c0ab5)
- **notifications:** format discord reports with clean structured rich embeds (3d6ebe4)
- **ops:** add queue-worker watchdog loop script (9f3611a)
- **reports:** include journal entries and todos so imported history is not blank (b8fc1ac)
- **ui:** render markdown and preserve formatting in sanitized html (26faeba)
- **zettly:** ganti Pusher dengan Reverb, hapus Algolia dan Gemini (fd84dc7)
- **accounts:** back up the resolved database connection (508995f)
- **accounts:** verify fresh backup and transferred ownership (7c7e11f)
- **api:** stop the resource wildcard from swallowing literal routes (6f6352b)
- **auth:** make GET /logout sign the user out instead of returning 405 (378bf24)
- **authz:** close three cross-user write holes (0574982)
- **build:** resolve rollup win32 module and tiptap version mismatch (c2e5af3)
- **cli:** keep attachment metadata independent of storage (#10) (e621800)
- **cli:** register Sanctum abilities middleware (#8) (99dbed5)
- **debug:** require super admin for the debug panel, and restore router.post (f34ea06)
- **deploy:** build assets beside the live directory, then swap (ffbba5c)
- **deps:** patch security advisories in composer and npm lockfiles (75a9b55)
- **deps:** unpin the Windows-only rollup binary (5e62f62)
- **errors:** show an error page instead of JSON when the database is down (8708e0d)
- **graph:** actually run the graph service (a0b63a6)
- **hook:** correct session_payload arg order + add Stop regression tests (6e52150)
- implement kanban board setting in dashboard (2bd2f83)
- **journal-hook:** stop losing events when the API token is rejected (71151d1)
- **journal:** address code-review findings on the consolidation branch (f6add34)
- **journal:** record the machine name on macOS and Linux, and fix the PS 5.1 installer (b7226c9)
- **journal:** stop dropping the body of every entry (baedba1)
- **journal:** stop printing "[object Object]" in the entry count (9bc7e7a)
- **kanban:** keep the success handler the reorder test requires (6cffbdf)
- **notifications:** deliver readable bounded digests with private report links (162345c)
- **queue:** catch graph service connection exceptions and format test suite (c940a12)
- **queue:** handle graph service connection exceptions gracefully in SyncGraphEvent (d3755c2)
- remove completed column from kanban board (bc771ff)
- remove todo board header from dashboard (6620d43)
- **reports:** bind report windows in UTC so late-night WIB sessions are included (f1b86d3)
- **reports:** cap the outstanding backlog and label it as current (764d1e6)
- **reports:** count completed work even when completed_at is missing (575b463)
- **reports:** dispatch delivery job on generate; add config-file fallback to the journal hook (d6aed76)
- **reports:** make a history backfill safe by default (44956c7)
- **reports:** make weekly and monthly requests cover their real period (6f818ec)
- **reports:** say how many completions have no date instead of hiding them (c7f1852)
- **reports:** stop attributing decades-old todos to the import day; make a stuck outbox visible (6e3aa4f)
- **reports:** stop the Discord summary from dropping the journal and projects (1982433)
- **reports:** stop the nightly job from backfilling every past period (3f9fb03)
- **security:** hapus rute dan controller debug Pusher tanpa auth (e332bf9)
- **security:** remove the diagnostic upload page (d7e5690)
- **session:** make the session cookie Secure by default in production (dc2576d)
- **system-status:** keep environment details for super admins (35870b8)
- **tldraw:** make the WebSocket handshake token actually verifiable (f5d02d0)
- **user:** stop shipping the 2FA seed to the browser (deb7cdb)

## 0.12.4 – 🧹 Chores

Released on **2026-01-21**.

- cleanup after release (a4042cb)
- **deps:** bump paragonie/sodium_compat from 2.4.0 to 2.5.0 (2c68918)
- **deps:** bump qs from 6.14.0 to 6.14.1 in /graph-service (c60b408)
- **build:** resolve rollup win32 module and tiptap version mismatch (c2e5af3)
- implement kanban board setting in dashboard (2bd2f83)
- remove completed column from kanban board (bc771ff)
- remove todo board header from dashboard (6620d43)
- add focus api endpoints and insomnia collection (38bbace)

## 0.12.3 – 🧹 Chores

Released on **2026-01-02**.

- cleanup after release (e340f2d)
- remove platform-specific dependencies and refine tag layout (012ad3e)

## 0.12.2 – 🐛 Bug Fixes

Released on **2026-01-02**.

- resolve test failures in DrawGalleryTest and boardWorkspace.test.js (32cfdd2)

## 0.12.1 – 🧹 Chores

Released on **2026-01-02**.

- cleanup after release (95c25c5)
- improve notes page layout (c937b63)
- cleanup after release (6a79ca9)
- **sidebar:** prevent multiple active links by using most specific path match (8270142)
- extract manage tags to standalone page and revamp UI宣 (401fe24)
- revamp habits module with hero headers and applayout standardization (599ebff)
- revamp todo board with premium centered layout and refined components (8541415)
- revamp todo list page with premium centered layout (1aaf271)
- **sidebar:** move todo board below dashboard for better flow (1c65bf7)
- standardize notes and drawings gallery with premium hero headers (d590176)
- standardize organization pages with premium centered layout (3a09b3e)
- standardize profile, docs, and developer portal with hero styling (9a2a140)
- standardize tags page and fix container width consistency (4f322f5)
- standardize todo module with premium hero layout and centered containers (c6edd89)

## 0.12.0

Released on **2026-01-01**.

- See CHANGELOG for details.

## 0.11.14 – ♻️ Refactors

Released on **2026-01-01**.

- revamp profile settings with minimal black/white design (7643e35)
- profile settings react warnings and accessibility issues (84aee21)
- **Habit Streaks**: Monitor your progress with the brand new habit streaks visualization.
- **Premium Notes Page**: Reimagined "My Notes" with a premium hero header, tag-based filtering, and a masonry-style card layout.
- **Organization Onboarding**: Improved invitation flow for team members joining new workspaces.
- add todo board view and fix profile menu items (bdaa1d3)
- **dashboard:** total revamp with premium hero layout and centered content (2b2d647)
- extract todo board to dedicated page and refine dashboard (32820ed)
