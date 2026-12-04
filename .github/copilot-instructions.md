# FaithGuard — Copilot Instructions

Catholic learning platform. PHP 8+, MySQL (PDO + repository layer), Bootstrap 5 + `c-*` SCSS, vanilla JS. Dark "Hearthword" UI.

## Start of every task (Ponytail protocol)

1. Read `.github/memory/open-tasks.md` first. Nothing else until then.
2. Open only the files or line ranges the task needs (`Grep` before `Read`; never read whole directories).
3. Heavy analysis (audits, multi-file reviews, content checks) goes to a subagent. Delegate via the `faithguard-orchestrator` agent.
4. Subagents reply in 150 words or fewer unless returning full replacement files.
5. After any multi-file change or architectural decision, update memory (see below).

## Code output

- Edited files are returned as **complete replacements**. Never `// ... rest of code`, `...`, or "unchanged" placeholders.
- Paths use `__DIR__`. Never use web-server document-root globals.
- Secrets live only in `db/config.php` (git-ignored). Ship `db/config.example.php` with empty/placeholder values. Never hardcode keys.
- All SQL is parameterised and goes through the repository layer.
- Every PHP file must pass `php -l`. JS must run with no console or CSRF errors.
- No new third-party dependencies, no unrequested features, no external font/CDN calls. Self-host Playfair Display + Inter (woff2, system fallbacks). Scripts/styles from outside carry SRI.
- Respect `FAITHGUARD_INDEXING` for robots/meta/sitemap.
- All PHP implementation paths use `api/`.
- No web-server document-root globals.
- Bootstrap 5 is self-hosted under `assets/vendor/bootstrap/` and imported only in `partials/head.php` and `partials/footer.php`; no CDN or external call.
- Styling edits go in `assets/css/main.scss`; rebuild with sass `assets/css/main.scss` `assets/css/main.css` --style=compressed --no-source-map; never hand-edit `main.css`. The styling contract is `assets/css/tokens.css` for `:root` custom properties, `components.css` for shared BEM-style `c-*` component blocks and elements, and `site.css` for page composition and responsive layout. No `.scss` files or Sass compilation outside of the main entry point. The styling follows a template in terms of code style, naming, and structure. No inline styles or page-level CSS. Use `c-*` for appearance, Bootstrap grid for structure. Next to it styling is `assets/css/tokens.css` for `:root` custom properties, `components.css` for shared BEM-style `c-*` component blocks and elements, and `site.css` for page composition and responsive layout. No `.scss` files or Sass compilation outside of the main entry point. The styling follows a template in terms of code style, naming, and structure. No inline styles or page-level CSS. Use `c-*` for appearance, Bootstrap grid for structure. Styling template:
```
/*---------------------------------------/*
 # SETTINGS
/*---------------------------------------*/

/*---------------------------------------/*
 # GENERIC - BOOTSTRAP
/*---------------------------------------*/

/*---------------------------------------/*
 # ELEMENTS
/*---------------------------------------*/

/*---------------------------------------/*
 # OBJECTS
/*---------------------------------------*/

/*---------------------------------------/*
 # COMPONENTS
/*---------------------------------------*/

/*---------------------------------------/*
 # UTILITIES
/*---------------------------------------*/
```
- Rooms and resources are read from the DB; never hard-code them.
- Admin and non-public URLs return the standard 404 to unauthorised users; never 403, never a redirect.
- Database file consolidation (D26) happens only after the owner says so.

## Security non-negotiables

- CSRF tokens are minted **only in PHP**: `bin2hex(random_bytes(32))` into `$_SESSION['csrf_token']`; rendered server-side into a hidden field/meta; checked with `hash_equals()`. JS never generates or validates tokens.
- Login: validate CSRF → verify credentials → **verify account is active** → regenerate session id.
- Logout order: (1) receive request (2) validate CSRF; on failure return **403** and leave the session untouched (3) invalidate the DB session record (4) `$_SESSION = []; session_destroy();` plus cookie expiry.
- Registration includes **Preferred Biblical Book** (validated against an allow-list, persisted on the account).
- `/quiz` requires an authenticated user. Policy editor requires the `policy.publish` permission, never just "logged in".
- Growth-track answers and notes: encrypted at rest, excluded from admin views, included in member export, never logged.
- Admin and non-public URLs return the standard 404 to unauthorised users; never 403, never a redirect.

## Design tokens (60 / 30 / 10 — never invert)

| Role                                               | Share | Hex                          |
| -------------------------------------------------- | ----- | ---------------------------- |
| Background (canvas)                                | 60%   | `#121316`                    |
| Surface (nav, cards, modals, footer, borders)      | 30%   | `#1E2025` (border `#2E3138`) |
| Accent (CTAs, active nav, `01`–`08` badges, focus) | 10%   | `#D4AF37` (hover `#E8BE6A`)  |

Text `#F4F4F6`, muted `#B0B3B8`, success `#8FBF7F`, danger `#DD998B`. Gold never sets running text. Serif (Playfair) for names/questions/quotes; Inter for UI/body.
Tokens live in one SCSS partial; no page-level CSS; Bootstrap grid for structure, `c-*` for appearance.

## Structure

Pages compose partials only: `head`, `header`, `footer`, `breadcrumbs`. First tab stop is a visually hidden "Skip to main content". 7-day cookie consent banner. One H1 per page. Details: `.github/memory/architecture.md`.

## Memory (update after multi-file changes or decisions)

- `architecture.md`: structure and contracts. Rewrite the affected section, do not append history.
- `decisions.md`: one line per decision: `ID · date · decision · why`.
- `open-tasks.md`: checkbox list; tick or remove done items; add new ones.
  Keep each file under ~120 lines. Summarise, never paste code.

## Delegation

Use the `faithguard-orchestrator` agent to route work. Roster and gates are in `.github/skills/faithguard-orchestrator/SKILL.md`. Agents live in `.github/agents/`.
