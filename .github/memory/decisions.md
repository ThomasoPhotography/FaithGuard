# Decisions
Format: `ID · date · decision · why`

D1 · 2026-12-03 · Palette is PDF bg `#0A0B0D`, PDF accent `#D9A94C`; use PDF v2.5 with surface `#1E2025` and text tokens (tokens in one central CSS file) · owner selected PDF palette.
D2 · 2026-12-03 · Launch in English only; do not build a language switcher · owner selected English-only launch.
D3 · 2026-12-03 · Policy editor requires `policy.publish`; published policies are immutable, and every change publishes as a new version · owner selected versioned policy changes.
D4 · 2026-12-03 · Login checks `is_active`; email verification is deferred · owner selected later implementation.
D5 · 2026-12-03 · Clean routes (`/resources`, `/quiz`, `/rooms`, `/legal/:slug`) with `.php` aliases (`/resources.php`, `/quiz.php`) via `router.php` · brief uses `.php`, PDF uses clean routes.
D6 · 2026-12-03 · Agents are flat files in `.claude/agents/`; departments are defined in the orchestrator skill · subdirectory discovery is not guaranteed across Claude Code versions.
D7 · 2026-12-03 · Community & Forum Moderator agent writes guidelines/triage rules only; no forum is built · "no unrequested features".
D8 · 2026-12-03 · Model tiers: haiku for light/mechanical agents, sonnet otherwise · token economy.
D9 · 2026-12-03 · Use plain CSS in `assets/css`; do not add a Sass CLI/build step · the repo has no build tooling and already has the target CSS directory.
D10 · 2026-12-03 · Implement shared header, footer, breadcrumbs, skip link, 8-room home grid, and 7-day consent preference with vanilla JS · complete the scoped home/partial phase without changing auth or schema behavior.
D11 · 2026-12-03 · Throttle login by HMAC(email + resolved client IP) using the decoded 32-byte `security.data_key`: five failures per 15 minutes, generic 429 thereafter, 1/2/4-second progressive delay capped at four, cleared on success · prevent credential guessing without retaining raw identifiers or trusting arbitrary forwarded headers.
D12 · 2026-12-03 · Styling uses plain CSS with custom properties and BEM-style `c-*` class names; do not add SCSS or Sass tooling · assets/css exists, no build tooling exists, and CSS custom properties cover the token/shared-component needs.
D13 · 2026-12-03 · Phase 1 data model uses migration 003 for canonical preferred-book and status/attempt constraints; policies publish as immutable new versions and are gated by `policy.publish` · repository enforcement and database constraints share the core contract.
D14 · 2026-12-03 · Phase 3 UI uses plain CSS custom properties and c-* components, native dialogs with explicit focus traps, 7-day consent cookies, and an auth-gated plain-label quiz · no Sass/build tooling and no JS-generated CSRF.
D15 · 2026-12-03 · Use local Playfair Display/Inter if installed, otherwise local system font stacks; no WOFF2 source files are available and no external fonts are allowed · preserve typography safely without CDN dependencies.
D16 · 2026-12-03 · Keep dynamic and Apache security policies aligned, apply HSTS only when transport is secure, and resolve indexing from `FAITHGUARD_INDEXING` before config · headers must cover both PHP and static responses without prematurely creating SEO files.
D17 · 2026-12-03 · Limit registration to five CSRF-verified POST attempts per hour by keyed client-IP selector; honor X-Forwarded-For only through explicitly trusted exact-IP proxies · constrain automated account creation without storing raw addresses or trusting arbitrary proxy headers.
D18 · 2026-12-03 · Enforce published-policy immutability both in `PolicyRepository` (insert-only versioning) and MySQL triggers; public legal pages render the latest effective escaped version · prevent accidental/direct mutation while exposing the actual published policy.
D19 · 2026-12-03 · Serve robots.txt, sitemap.xml, and llms.txt through PHP and list only canonical public routes · indexing switch must govern generated discovery output and private URLs must stay undisclosed.
D20 · 2026-12-04 · Eight room taxonomy is Sacred Scripture, Sacraments, Prayer & Devotion, Church Teaching, Saints, Liturgy & Seasons, Moral Life, and Community & Mission · aligns room pages and hub copy with the canonical FaithGuard formation structure.
D21 · 2026-12-04 · Members can export or erase their encrypted growth answers, questionnaire results, and notes at `/account/data`; account deletion is not included · provide owner-scoped privacy controls without implying account erasure.