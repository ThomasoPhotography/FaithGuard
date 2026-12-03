# Architecture
Current tree and contracts. `db/config.php` is local and ignored; `db/config.example.php` contains placeholders only.

## Stack
PHP 8+, MySQL via PDO, repository layer (parameterised only), plain CSS, vanilla JS. No Sass/build step or external runtime dependencies. Design tokens are centralized in `assets/css/tokens.css`; component styles use `c-*` selectors.

CSS structure: use `assets/css/tokens.css` for `:root` custom properties, `components.css` for shared BEM-style `c-*` component blocks and elements, and `site.css` for page composition and responsive layout. Do not introduce `.scss` files or Sass compilation.

## Implemented tree
```
/.htaccess, /router.php, /404.php   clean route dispatch, static-file pass-through, custom 404, db/.git denial
/index.php, /auth.php               home and auth endpoint at repository root
/partials/                          head.php, header.php, footer.php, breadcrumbs.php
/src/Auth/                          CSRF, auth controller and bootstrap
/src/Database/                      PDO connection factory
/src/Repository/                    users, sessions, progress, questionnaire, private data, login attempts
/src/Security/                      AES-256-GCM encrypted-field helper
/assets/css/                         tokens.css, components.css, site.css
/assets/js/                          application.js
/assets/uploads/                     logo and favicon
/db/config.php                       local configuration (ignored)
/db/config.example.php               placeholder setup template
/db/migrations/                      core schema and login-attempt migrations
```

## Routes and remaining scaffold
`/` and `/rooms` show the home grid; `/auth.php?route=register|login|logout` handles auth, and `/auth` aliases the endpoint. `/resources[.php]` and `/quiz[.php]` are routed only when their page files exist; those pages are not implemented yet and currently return the custom 404. Legal/admin pages, sitemap, robots, and llms.txt remain unimplemented; indexing must honour `FAITHGUARD_INDEXING`. Existing PHP pages compose shared partials only.

## Auth contract
- `FaithGuard\Auth\Csrf::token()` mints `$_SESSION['csrf_token']` with `bin2hex(random_bytes(32))`; `field()` renders it server-side; `verify()` uses `hash_equals()`. JS never mints or validates tokens.
- Registration GET returns server-rendered form HTML; POST validates CSRF, email, password (8+ chars, 1 number), terms, and the canonical preferred-book allow-list.
- Login checks CSRF, then limits the HMAC selector for normalized email + `REMOTE_ADDR` to 5 attempts per 15 minutes; generic 429 follows, with 1/2/4-second delays capped at 4 seconds. Success clears the selector's history. Registration throttling is not implemented.
- Login then verifies credentials and `is_active`, regenerates the session id, and stores the hashed session id in the DB.
- Shared page head revalidates the DB session and active account for logged-in sessions; stale/inactive sessions are invalidated and cleared.
- Logout (POST): CSRF (403 on failure, session untouched) → invalidate DB session → clear/destroy PHP session and expire cookie.
- `session.cookie_secure` is trusted configuration for HTTPS/offload deployments. CSP, nosniff, referrer policy, and HSTS are configured for dynamic responses; `.htaccess` supplies static-response headers and denies web access to `db/`, `.git/`, and `.github/`.

## Data and privacy
Schema includes users (`is_active`, `preferred_book`), hashed sessions, 8 rooms, progress, questionnaire attempts, encrypted growth answers/notes, login attempts, policies, and permissions. Growth data uses AES-256-GCM with the configured data key. Repository methods provide owner-filtered export and erasure, but member-facing export/erasure routes are not implemented.

## UI contract
Header + sticky nav, hero, 8 room cards (`c-room-card`, badges `01`–`08`, 4 columns ≥1024 and 1 column <640), footer, 7-day consent banner, accessible login/register dialogs, skip link first in focus order. CSS/JS are local; registration markup is rendered server-side rather than inserted from fetched HTML.
