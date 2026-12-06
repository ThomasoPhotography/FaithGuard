# Security Review

## Scope
Step 6 release gate for `refactor/slugs-api-assets`, reviewed 2026-12-04.

## Findings

| Severity | Status | Location | Finding | Resolution |
|----------|--------|----------|---------|------------|
| LOW | Fixed | `api/Repository/ResourceRepository.php:22-24` | `%` and `_` were not escaped in resource search. | Added explicit `ESCAPE '!'` parameter and escaping. |
| LOW | Fixed | `api/Auth/Csrf.php:50,95,183-197` | A production cookie flag misconfiguration could weaken transport protection. | Production now forces Secure cookies and HSTS; the ignored local test config is marked `testing`. |
| LOW | Fixed | `404.php:1-10`; `policy-editor.php:45`; `partials/header.php:23-41` | Unauthorized policy access could produce auth-state-dependent 404 output. | 404 pages remove session cookies and omit auth/admin UI and CSRF metadata. |
| LOW | Fixed | `api/Auth/AuthController.php:113-126,151-156` | Registration/login handling could disclose whether an account exists or is closed. | The controller returns generic responses for duplicate registration and failed login; database uniqueness errors stay internal. This also applies if an account is later deleted. |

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
- There is no account-deletion endpoint; if one is added, preserve generic auth responses so a deleted/closed account cannot be distinguished from an unknown address.

## Gate
`RELEASE: OK`
