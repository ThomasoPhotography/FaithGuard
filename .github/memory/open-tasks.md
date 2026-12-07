# Open tasks
Read me first. Keep short. Tick `[x]` then prune.

## Blocking questions for the owner
- [x] Palette: PDF design system v2.5 selected: `#0A0B0D` / `#D9A94C` (D1).
- [x] Language switcher: English only at launch (D2).
- [x] Policies: published policies are immutable; every change publishes as a new version (D3).
- [x] Email verification: deferred until later (D4).

## Engineering
- [x] Core MySQL schema/migrations and prepared PDO repositories for users, sessions, progress, policies, permissions, questionnaire rules, and private-data owner scoping
- [x] Fix registration GET endpoint and POST flow
- [x] Preferred Biblical Book select (OT/NT optgroups) + persist `preferred_book` on user
- [x] Login: CSRF → credentials → active-account check → session regenerate
- [x] Login attempt throttle: 5 per 15 minutes by keyed email/IP selector
- [x] Registration POST rate limiting: five attempts per hour per keyed client-IP selector
- [x] Logout: CSRF first (403 on fail, session intact) → invalidate DB session → destroy PHP session
- [x] PHP-only CSRF (`random_bytes` + `hash_equals`); no JS token generation
- [x] `db/config.example.php` uses placeholders; `db/config.php` git-ignored
- [x] Authenticated member routes for private-data export and erasure
- [x] `/resources.php` (alias of `/resources`): list + filter, no "Resource not found"
- [x] `/quiz.php` (alias of `/quiz`): auth gate is in place; quiz UI uses plain Continue label
- [x] Policy pages (Privacy, Cookie [7 days], Terms) + versioned policy editor gated by `policy.publish`
- [x] Router + `.htaccess` + custom 404 using `__DIR__`
- [x] Sitemap, robots, llms.txt using `__DIR__`; honour `FAITHGUARD_INDEXING`
- [x] Shared partials (`head`, `header`, `footer`, `breadcrumbs`), skip link, 8-room grid (`01`–`08`), 7-day consent banner
- [x] Use local Playfair Display + Inter when installed, otherwise safe system font fallbacks; no font CDN calls

## Content / design
- [x] Write and align contemplative copy for the eight room pages and room hub
- [ ] Review NRSVue quotation licensing before publishing scripture text
- [ ] Growth-track copy pass (pastoral tone + recovery review)

## Pending owner confirmation (defaults applied)
- [x] Bootstrap 5 self-hosted under `assets/vendor/bootstrap/`; imported in head/footer partials (D25)
- [x] Keep `/resources.php` + `/quiz.php` aliases only (D28)
- [ ] Apply review patch for refactor task 1; `faithguard-review-fixes.patch` is absent.
- [ ] Keep `api/Security` separate (D24/D26)
- [x] Use `assets/css/main.scss` as the styling source and compile `assets/css/main.css` (D35)
- [x] Guest `/account/data` → 404 (default)
- [x] Security gate 6: logout, inactive login, wildcard search, forbidden paths, CSRF, private-data privacy, uniform 404, secure cookies, and account-enumeration checks passed

## Refactor 2026-12-04 (commit after each step)
- [x] 1 Implementation directory moved to `api`; autoload, requires, and docs updated
- [x] 2 `api/init.php`; Bootstrap 5 imported in head/footer from local vendor assets
- [x] 3 Room slugs: migration 005, `RoomRepository::findBySlug`, routes, links, sitemap from DB
- [x] 4 Resources from DB: migration 006 + seed, `ResourceRepository`, filters, empty state, `/resources/{slug}`
- [x] 5 Hidden routes + admin 404 + `Visitor` (automated = guest); robots without private paths
- [x] 6 Assets; consolidated the existing plain CSS into `assets/css/main.css`; removed old CSS files
- [x] 7 Run full route matrix + `php -l` on every file
- [ ] 8 (owner approval only) consolidate db files (D26)

## Security refactor 2026-12-07
- [ ] 1 Move the session out of localStorage: "My vibe-coded app stores its auth/session token in localStorage. Migrate me to httpOnly, Secure, SameSite=Lax cookies using my Local API/database/Repository. Show the exact client + server changes, confirm no token is ever readable from window.localStorage, and tell me how to verify it in DevTools."
- [ ] 2 Enforce auth on the server, not the browser: "Audit every API route / server action in my app for missing server-side authorization. For each protected action, add a check that re-verifies the user's identity and role from the server session (and add a matching Supabase RLS policy). List which routes were unprotected and show the before/after for each."
- [ ] 3 Require email verification: "Enable required email verification in [Supabase Auth | Clerk] and block unverified users from any write/sensitive action. Show me the provider setting to flip, the server-side guard that checks email_confirmed_at , and a redirect to a "please verify" screen."
- [ ] 4 Rate-limit login / signup / reset: "Add rate limiting and temporary lockout to my login, signup, and password-reset flows. Use my Local API/database/Repository. Specify sensible limits (e.g. 5 attempts / 15 min per IP+email), the lockout behavior, and how to test that the 6th attempt is blocked."
- [ ] 5 Strong + non-breached passwords: "Enforce a strong password policy in my Local API/database/Repository: minimum length 12 with ULNS-protocol (Uppercase, Lowercase, Numbers & Special characters), block compromised passwords via the HaveIBeenPwned / leaked-password setting, and surface a clear strength error in my sign-up UI. Show the provider setting and the client validation, and confirm a known-breached password is rejected."

## Phase Tasks
### Phase 0: Decisions (made 2026-12-07)
- [x] Legal URLs: keep repo set `/legal/privacy`, `/legal/cookies`, `/legal/terms` (D32)
- [x] Resource and room URLs: slugs (D22/D23)
- [x] Member and admin paths: `/dashboard`, `/settings`, `/notebook`, `/admin/me` (D33)
- [x] No language selector; ignore "EN" and "EN · NL · FR · ES" in mockups (D2)
- [x] Rename "Hearthword" to "FaithGuard interface" in agent and memory files (D34)
- [ ] Approve Bible text: `eng_webc` (World English Bible, Catholic; public domain; 73 books via 64 + 9 apocryphal incl. ESG, DAG) (D35)
- [ ] Importer must first confirm 73 books from `eng_webc` books.json (Esther = ESG, Daniel = DAG; no EST/DAN)
- [ ] Per-citation verse reference per text (Psalms: English 51:10 vs Hebrew 51:12); fix the wireframe's "Psalm 51:12" label
- [ ] Display the API licence notice; never alter the text under the "World English Bible" name
- [ ] Choose a source for Catechism English and Latin (not in the Bible API)

### Phase 1: Shared shell and mobile layout
- [ ] `c-page-shell` wrapper for every page (sticky header, main, footer)
- [ ] Mobile header variants, 58px, 44px targets set in rem: public, auth, detail, sheet, editor, admin
- [ ] Login and registration as sheet on mobile, dialog on desktop; verified state banner slot in the login modal
- [ ] Footer: collapse to brand, two link columns, stacked legal links on mobile
- [ ] Check all current pages at 1440 / 1024 / 390 (filters wrap, no horizontal scroll)

### Phase 2: Member core (login required)
- [ ] `/dashboard`: plan, today's tasks, rooms progress, quiz results, "when it is heavy" help links
- [ ] `/settings`: profile, privacy toggles, notifications, export, delete profile (type DELETE (for now), 30-day grace)
- [ ] `/notebook` and `/notebook/{id}`: encrypted notes grouped by date and room, search, edit and delete
- [ ] "Your note" panel on rooms and resources: save, edit, delete, owner-scoped
- [ ] Twelve-week plan data model and "In your plan" links (needs your plan content [still in research])

### Phase 3: Rooms in depth
- [ ] Room in-progress state: brief explanation, "what you will learn", resource count by type
- [ ] Lessons and per-user progress; resume card on `/rooms`; badges Completed / In progress / Not started
- [ ] End questionnaire: 5 questions, 4 correct = complete, one retake after 24 hours
- [ ] Room completed state: full description, full explanation, quotations with original language

### Phase 4: Resource experience
- [ ] Detail by type: audio (player, timestamped transcript, explanation), video (captions, transcription, explanation), text (reading, explanation)
- - [ ] Citations: Scripture from the approved translation, plus Hebrew WLC (`lang="he" dir="rtl"`), Greek SBL GNT and Latin Clementine Vulgate; Catechism with Latin and English once a source is approved
- [ ] Citation importer `api/Tools/ImportCitations.php`: server-side, stores text in MySQL, no runtime calls to third parties; MIT notice (AO Lab) verbatim at the top of the file; first check which deuterocanonical books the chosen translation includes
- [ ] Per-citation `translation_id`, `source`, `license`; show the attribution under every citation
- [ ] Relabel wireframe sources: NRSVue, BHS, Nestle-Aland 28 become the translations actually used
- [ ] Verify citations (translation-reference-verifier) and confirm every text's licence before publishing

### Phase 5: Quiz
- [ ] Knowledge track: ten questions, scored, radio-group answer cards
- [ ] Growth track: six private questions, never scored, encrypted, "draft saved", skip, optional note
- [ ] Support panel: confession times, message a chaplain (needs your real contact flow)
- [ ] Pastoral-tone and recovery-specialist review of all growth copy

### Phase 6: Admin area (404 for everyone without permission)
- [ ] Admin shell: `c-admin-sidebar`, personal section first, administration below
- [ ] `/admin` overview: counts only (members, plans, completion, participation); never answers
- [ ] `/admin/me`: same personal space inside the admin shell
- [ ] Resources: new, edit (version note), delete with type-to-confirm and audit entry
- [ ] Policies: new (create only), history, delete dialog; immutable versions (D3)
- [ ] Roles and permissions, audit trail, support queue, erasure requests, data tools
- [ ] Admin queries proven to exclude growth answers and notes
- [ ] Policies and the footer read from the database; routes `/legal/{slug}`, so a newly created policy gets a working public page

### Phase 7: Email and account lifecycle (D4 deferred)
- [ ] Email verification, resend link, unverified banner
- [ ] Forgot and reset password; "keep me signed in" decision
- [ ] Export-ready and deletion-confirmation emails (30-day cancel window)
- [ ] Optional daily reading and parish letter, opt-in only, no private content in any email

### Phase 8: Hardening and release
- [ ] Route matrix with MySQL on both `php -S` and Apache
- [ ] Accessibility audit: keyboard, focus trap, contrast, reduced motion
- [ ] DB file consolidation (step 8, D26), only after owner approval
- [ ] Flatten `.github/agents` to `*.agent.md`
- [ ] Turn `FAITHGUARD_INDEXING` on only at launch