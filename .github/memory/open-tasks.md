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