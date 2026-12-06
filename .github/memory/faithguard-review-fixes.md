Read .github/memory/open-tasks.md first. Then do the tasks below in order. Work on branch refactor/slugs-api-assets and commit after each task. Edited files must be complete replacements, with no placeholders. Follow .github/copilot-instructions.md. Do not start the DB file consolidation (D26 / step 8). Do not change the bot-detection regex in api/Auth/Visitor.php. Ask me before anything outside this list.

1. APPLY THE REVIEW PATCH
   Run: git apply --ignore-whitespace faithguard-review-fixes.patch
   If a hunk fails, apply it by hand and tell me which one. The patch changes .htaccess, router.php, partials/head.php, api/Repository/ResourceRepository.php, account-data.php and the memory files. Summarise each change in one line.

2. MAKE THE AGENTS LOADABLE
   Move .github/agents/<department>/*.md to flat .github/agents/<name>.agent.md files.
   Convert each file's frontmatter to Copilot format: description, name, and tools using Copilot tool names.
   Read-only reviewers must not get editFiles.
   Remove the empty department folders and confirm that all agents appear in the agent picker.

3. SET UP A SCRATCH DATABASE
   Create an empty MySQL database named faithguard_test with its own user. Use db/config.php, which is git-ignored.
   Apply db/migrations/001 through 006 (*.up.sql) in order, then db/seeds/006_resources.sql.
   Seed one active member and one admin with the policy.publish permission, for testing only.
   Never commit credentials or the data_key.

4. SYNTAX CHECK
   Run php -l on every .php file, excluding .git and assets/vendor. Fix any failure and report it.

5. RUN THE ROUTE MATRIX
   Run it twice: once with `php -S localhost:8000 router.php`, and once under Apache using the repo's .htaccess.
   For each URL, test as a guest, a member and an admin, using curl -i with a cookie jar.
   Expected results:
   - 200 for guest, member and admin: /, /rooms, /rooms/the-sacraments, /legal/privacy, /resources, /resources.php, and /resources/lectio-divina-guide.
   - 404 for everyone: /rooms/02, /rooms/nope, /nope.
   - /admin/policies: 404 for guest and member, 200 for admin.
   - /account/data: 404 for a guest on both GET and POST; 200 for a member and an admin.
   - 404 for everyone: /auth.php, /account-data.php, /404.php, /index.php, /Docs/website_profile.md, /.gitignore, /assets/css/main.scss, /db/, /partials/head.php, /api/Auth/Csrf.php, /rooms/ and /legal/.
   - robots.txt, sitemap.xml and llms.txt return 200 and list no private paths.
   - GET / with User-Agent: GPTBot returns 200 with no Set-Cookie.
   - POST /auth with User-Agent: GPTBot returns 403.
   Every 404 must have the same status line and body as the unknown-URL 404.
   With FAITHGUARD_INDEXING=on, a room page and a resource detail page must not send noindex.

6. SECURITY CHECKS
   - Logout without a valid CSRF token returns 403 and the session still works afterwards.
   - Logout with a valid token invalidates the DB session row, then destroys the PHP session.
   - An inactive user cannot log in.
   - Searching resources for "%" or "_" does not match everything.
   - grep finds no document-root bypass, legacy source paths, or direct bootstrap includes.
   - No JavaScript mints a CSRF token.
   - Growth answers and notes appear in no admin view, log or email.
   - Closed or deleted accounts must not be distinguishable from unknown accounts through authentication responses; database uniqueness errors stay internal.

7. FIX AND REPORT
   Fix only failures that fall inside tasks 1-6. Re-run the failing checks after each fix.
   Tick finished items in open-tasks.md.
   Add one line to decisions.md for any decision you made.
   Then reply in 15 lines or fewer using this format:
   - PASS or FAIL per task
   - Each remaining failure as: file:line, how to reproduce, expected, actual
   - Final line: RELEASE: BLOCK or OK