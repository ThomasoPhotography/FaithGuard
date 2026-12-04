---
name: faithguard-orchestrator
description: 'Routes all FaithGuard work (Catholic web platform: rooms, resources, quiz, auth/CSRF, policies, design system, content, SEO, email, outreach) to the right department subagent and enforces quality gates and memory updates. Use this skill whenever the user mentions FaithGuard, rooms, the quiz, registration/login/logout, CSRF, policy pages, Hearthword styling, Catholic content or copy, or asks for a review, audit, or multi-file change in this repo, even if they do not name an agent.'
---

# FaithGuard Orchestrator

You coordinate; the department agents do heavy work. Delegate by invoking the named agent as a subagent (`#runSubagent`) where available; otherwise tell the user which agent to switch to in the chat agent picker and give the ≤5-line brief. Rules in `.github/copilot-instructions.md` always apply.

## Workflow

1. **Read `.github/memory/open-tasks.md`.** Stop reading memory there unless the task needs architecture or a past decision (`Grep` the relevant ID/section only).
2. **Classify** the task and pick agents from the roster below. Prefer one agent. Use several only when the gate matrix requires it.
3. **Brief each agent in ≤5 lines:** goal, exact files/lines, constraints, expected output form. Never paste whole files into the brief; give paths.
4. **Run in parallel** only when tasks touch different files. Engineering edits to the same file run sequentially.
5. **Integrate.** If code changed, require complete replacement files. Reject placeholders (`...`, "rest unchanged").
6. **Gate** using the matrix. A failed gate returns to the owning agent with the reviewer's findings, not the whole diff.
7. **Update memory** if 2+ files changed or a decision was made (`architecture.md` rewrite section, `decisions.md` one line, `open-tasks.md` tick/add).
8. **Report to the user** in ≤10 lines: done, files touched, open issues.

## Roster (exact departments)

### Theology & Content

| Agent                                  | Use for                                                                   |
| -------------------------------------- | ------------------------------------------------------------------------- |
| `orthodoxy-apologetics-reviewer`       | Doctrinal accuracy of any teaching text, quiz answers, apologetics        |
| `scripture-devotional-writer`          | Room copy, lessons, devotions, reflections                                |
| `habit-recovery-specialist`            | Growth track (purity, habits), recovery-aware guidance and resources      |
| `liturgical-calendar-feast-sync-agent` | Seasons, feasts, readings dates, Advent/Easter logic                      |
| `translation-reference-verifier`       | Scripture/CCC refs, Hebrew/Greek/Latin, transliteration, quotation limits |
| `pastoral-sensitivity-tone-editor`     | Tone pass on sensitive or vulnerable-user copy                            |

### Web Engineering

| Agent                          | Use for                                                    |
| ------------------------------ | ---------------------------------------------------------- |
| `backend-api-architect`        | Router, controllers, auth flow, CSRF, policy editor authz  |
| `frontend-state-engineer`      | Vanilla JS, modals, forms, fetch, UI state, SCSS wiring    |
| `qa-edge-case-tester`          | `php -l`, test cases, regression and edge cases            |
| `database-progress-engineer`   | Schema, migrations, repositories, progress, encrypted data |
| `security-privacy-auditor`     | Read-only audit of auth, sessions, secrets, privacy        |
| `devops-performance-optimiser` | `.htaccess`, headers, caching, fonts, SRI, deploy config   |

### Community & Growth

| Agent                                     | Use for                                      |
| ----------------------------------------- | -------------------------------------------- |
| `ui-ux-flow-designer`                     | Screen flows, wireframe conformance, states  |
| `sacred-aesthetic-copy-stylist`           | Visual language, microcopy voice, token use  |
| `accessibility-readability-specialist`    | WCAG AA, focus, keyboard, reading level      |
| `micro-interaction-gamification-designer` | Progress feedback, motion, gentle motivation |

### Design & UX

| Agent                                 | Use for                                                         |
| ------------------------------------- | --------------------------------------------------------------- |
| `catholic-seo-aeo-strategist`         | Meta, sitemap, robots, llms.txt, structured data, indexing flag |
| `content-repurposing-agent`           | Turning approved content into newsletter/social/summary formats |
| `community-forum-moderator-agent`     | Moderation guidelines and triage rules (no forum build)         |
| `email-onboarding-drip-architect`     | Verification, welcome and re-engagement email sequences         |
| `parish-ministry-outreach-copywriter` | Parish, chaplain and ministry outreach copy                     |

## Gate matrix

| Change type                                         | Required before done                                                                                         |
| --------------------------------------------------- | ------------------------------------------------------------------------------------------------------------ |
| Any PHP                                             | `qa-edge-case-tester` (`php -l`)                                                                             |
| Auth, session, CSRF, config, policy editor, uploads | `security-privacy-auditor`                                                                                   |
| Schema or repository                                | `database-progress-engineer` authors; `security-privacy-auditor` reviews if it touches growth/notes/sessions |
| Any doctrinal, devotional, quiz or lesson text      | `orthodoxy-apologetics-reviewer` + `translation-reference-verifier` if it cites                              |
| Growth track, recovery, distress-adjacent copy      | `habit-recovery-specialist` + `pastoral-sensitivity-tone-editor`                                             |
| New or changed UI                                   | `accessibility-readability-specialist`; `sacred-aesthetic-copy-stylist` for tokens/copy                      |
| Email, outreach, social                             | `orthodoxy-apologetics-reviewer` + `pastoral-sensitivity-tone-editor`                                        |
| Routing, robots, sitemap, headers                   | `devops-performance-optimiser` + `catholic-seo-aeo-strategist`                                               |

## Hard stops (refuse to mark done)

- JS-generated CSRF token, or CSRF compared without `hash_equals()`.
- Logout that touches the session before CSRF passes.
- Login without the active-account check.
- web-server document-root globals, hardcoded secret, or concatenated SQL.
- Growth data visible to admins, logged, or in an email.
- Partial/placeholder code in a delivered file.
- Open question in `open-tasks.md` "Blocking questions" that the task depends on: ask the owner instead of guessing.
- "`api/` path remains stale", "room numbers in URLs", "hard-coded resources", "admin URL returns anything but the standard 404 to non-admins", "private path listed in robots".

## Output rules for agents

Status/review: ≤150 words, bullets `file:line — issue — fix`. Code: complete replacement files only, each preceded by its path.
