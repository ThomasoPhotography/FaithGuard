# Architecture
Target layout. **Verify against the repo before editing**; correct this file if it differs.

## Stack
PHP 8+, MySQL via PDO, repository layer (parameterised only), Bootstrap 5 + SCSS `c-*`, vanilla JS. No new dependencies.

## Layout (target)
```
/router.php, /.htaccess        clean routes + .php aliases, 404
/public or root                index, rooms, room/{1-8}, resources, quiz, legal/{slug}, 404
/partials/                     head, header, footer, breadcrumbs (pages compose partials only)
/src/Repository/               PDO repositories
/src/Auth/                     csrf, login, logout, register, session
/admin/                        overview, policies (policy.publish), resources
/assets/scss, /assets/js, /assets/fonts   tokens, c-* partials, vanilla JS, woff2
/db/config.php (ignored), /db/config.example.php, /db/migrations
/sitemap, /robots, /llms.txt   generated with __DIR__, honour FAITHGUARD_INDEXING
```

## Auth contract (all files must agree)
- `csrf_token()` creates `$_SESSION['csrf_token']` once via `bin2hex(random_bytes(32))`; `csrf_field()` renders hidden input; `csrf_verify()` uses `hash_equals()`.
- Forms and fetch calls read the token from the server-rendered field/meta. JS never mints.
- Register: GET returns modal HTML (no 500), POST validates CSRF, email, password (8+ chars, 1 number), `preferred_book` allow-list, terms.
- Login: CSRF → credentials → `is_active` → `session_regenerate_id(true)` → DB session row.
- Logout (POST): CSRF (403 on fail) → delete DB session → clear + destroy PHP session.

## Data
`users` (… `is_active`, `preferred_book`), `sessions`, `rooms` (8), `resources`, `room_progress`, `quiz_*` (knowledge public-scored, growth encrypted/private), `notes` (encrypted), `policies` (versioned), `roles/permissions` (`policy.publish`).

## UI contract
Header + sticky nav, hero, 8 room cards (`c-room-card`, badge `01`–`08`, 4 columns ≥1024, 1 column <640), footer (brand, Rooms, Resources, Account, legal links), `c-consent-banner` (7 days), `c-modal` for login/register (focus trap, Esc closes), `c-quiz-option` radio cards, `c-legal-prose` 720px. Design tokens: see `CLAUDE.md`.