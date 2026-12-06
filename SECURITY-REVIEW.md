# Security Review

## Scope
Step 6 release gate for `refactor/slugs-api-assets`, reviewed 2026-12-04.

## Findings

| Severity | Status | Location | Finding | Resolution |
|----------|--------|----------|---------|------------|
| LOW | Fixed | `api/Repository/ResourceRepository.php:22-24` | `%` and `_` were not escaped in resource search. | Added explicit `ESCAPE '!'` parameter and escaping. |
| HIGH | Fixed | `db/config.php:26` | Active production cookie configuration could emit non-Secure cookies. | Production environment now forces Secure cookies and HSTS, independent of the local cookie flag. |
| MEDIUM | Fixed | `404.php:1-10`; `policy-editor.php:45`; `partials/header.php:23-41` | Unauthorized policy access could produce auth-state-dependent 404 output. | 404 pages remove session cookies and omit auth/admin UI and CSRF metadata. |
| MEDIUM | Fixed | `api/Auth/AuthController.php:115,148` | Duplicate registration and login failures could disclose account existence. | Registration and failed-login responses are now indistinguishable. |

## Verification
- All 49 eligible PHP files pass `php -l`.
- Guest and authenticated ordinary-member `/admin/policies` match role-appropriate unknown-route 404 bodies and have identical 404 status behavior.
- Logout remains CSRF-first and invalidates the database session before PHP session destruction.
- Inactive accounts cannot log in.
- `%` and `_` resource searches return no broad matches.
- JavaScript does not mint CSRF tokens.
- Forbidden source-path patterns return no matches.
- Growth answers and notes remain encrypted and outside admin views, logs, and email paths.
- `db/config.php` is git-ignored and not tracked.

## Gate
`RELEASE: OK`
