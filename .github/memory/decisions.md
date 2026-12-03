# Decisions
Format: `ID · date · decision · why`

D1 · 2026-12-03 · Palette is bg `#121316`, surface `#1E2025`, accent `#D4AF37` (tokens in one central CSS file) · owner's latest instruction; PDF v2.5 differs (`#0A0B0D`/`#D9A94C`), one-file swap if owner prefers PDF.
D2 · 2026-12-03 · No language switcher built yet · brief and PDF contradict; wireframes show EN/NL/FR/ES. Awaiting owner.
D3 · 2026-12-03 · Provisional: policy editor requires `policy.publish`; a published policy is immutable, changes publish as a new version · PDF pages 47–49 imply this but page 48 shows editing a published page. Awaiting owner.
D4 · 2026-12-03 · Login checks `is_active`; email verification deferred · brief scope.
D5 · 2026-12-03 · Clean routes (`/resources`, `/quiz`, `/rooms`, `/legal/:slug`) with `.php` aliases (`/resources.php`, `/quiz.php`) via `router.php` · brief uses `.php`, PDF uses clean routes.
D6 · 2026-12-03 · Agents are flat files in `.claude/agents/`; departments are defined in the orchestrator skill · subdirectory discovery is not guaranteed across Claude Code versions.
D7 · 2026-12-03 · Community & Forum Moderator agent writes guidelines/triage rules only; no forum is built · "no unrequested features".
D8 · 2026-12-03 · Model tiers: haiku for light/mechanical agents, sonnet otherwise · token economy.
D9 · 2026-12-03 · Use plain CSS in `assets/css`; do not add a Sass CLI/build step · the repo has no build tooling and already has the target CSS directory.
D10 · 2026-12-03 · Implement shared header, footer, breadcrumbs, skip link, 8-room home grid, and 7-day consent preference with vanilla JS · complete the scoped home/partial phase without changing auth or schema behavior.
D11 · 2026-12-03 · Throttle login by HMAC(email + `REMOTE_ADDR`) using the decoded 32-byte `security.data_key`: five failures per 15 minutes, generic 429 thereafter, 1/2/4-second progressive delay capped at four, cleared on success · prevent credential guessing without retaining raw identifiers or trusting forwarded headers.