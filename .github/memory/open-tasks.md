# Open tasks
Read me first. Keep short. Tick `[x]` then prune.

## Blocking questions for the owner
- [ ] Palette: PDF design system v2.5 says `#0A0B0D` / `#D9A94C`; brief says `#121316` / `#D4AF37`. Using brief (decisions D1). Confirm.
- [ ] Language switcher: brief wants footer switcher; PDF non-negotiable says none at launch (EN only). Not built until answered (D2).
- [ ] Policies: brief wants an Admin Policy Editor; PDF says published policies are create/delete only. Provisional rule in D3. Confirm.
- [ ] Email verification: PDF shows an unverified-account state; brief only requires an active-account check. Verification flow deferred (D4).

## Engineering
- [ ] Fix registration modal GET endpoint (HTTP 500) and POST flow
- [ ] Preferred Biblical Book select (OT/NT optgroups) + persist `preferred_book` on user
- [ ] Login: CSRF → credentials → active-account check → session regenerate
- [ ] Logout: CSRF first (403 on fail, session intact) → DB session invalidate → destroy PHP session
- [ ] PHP-only CSRF (`random_bytes` + `hash_equals`); remove any JS token generation
- [ ] `db/config.example.php` without secrets; `db/config.php` git-ignored
- [ ] `/resources.php` (alias of `/resources`): list + filter, no "Resource not found"
- [ ] `/quiz.php` (alias of `/quiz`): auth-only, clean UI, no debug label on submit
- [ ] Policy pages (Privacy, Cookie [7 days], Terms) + Admin Policy Editor gated by `policy.publish`
- [ ] Router + `.htaccess`, custom 404, sitemap, robots, llms.txt using `__DIR__`; honour `FAITHGUARD_INDEXING`
- [ ] Shared partials (`head`, `header`, `footer`, `breadcrumbs`), skip link, 8-room grid (`01`–`08`), 7-day consent banner
- [ ] Self-host Playfair Display + Inter (woff2); remove font CDN calls

## Content / design
- [ ] Review NRSVue quotation licensing before publishing scripture text
- [ ] Growth-track copy pass (pastoral tone + recovery review)