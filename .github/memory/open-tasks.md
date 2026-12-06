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