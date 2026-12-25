# Tasks & Progress — PepePet Adoption

Status legend: `[ ]` to do · `[~]` in progress · `[x]` done · `[!]` blocked

Current state: **implementation complete; local QA largely done; remaining items are launch content/handoff notes.**
Last updated: 2026-12-25.

## M0 — Discovery and plan
- [x] Read `AGENTS.md`, design prompt, design system, both reference images
- [x] Inspect repo, tooling, Docker, WP availability
- [x] Write `specs/01-analysis.md` and `specs/02-architecture.md`
- [x] Write `tasks/plan.md`
- [x] Get answers to open questions (brand, shop handoff, plugin scope, local preview)
  - Brand: Latin "PepePet" only, slug `pepepet`
  - Shop handoff: header + footer + contextual links to pepepet.ir
  - Plugin: full v1 (content model + submission + enquiry)
  - Preview: project Docker Compose on port 8080

## M1 — Foundation
- [x] Decide repository layout and dev stack per answers
- [x] Project Docker Compose (local WP + DB) and base theme/plugin skeleton
- [x] Tailwind v4 CLI pipeline + source CSS split (tokens, base, components, pages)
- [x] `theme.json` tokens aligned with `specs` (colors, type scale, spacing, radii, shadows, layout)
- [x] Fonts: download and self-host Vazirmatn Variable + OFL license
- [x] Lucide SVG icon set (local files) + `pepepet_icon()` helper
- [x] Generate/optimise pet photography (hero, mission, placeholder)

## M2 — Companion plugin (`pepepet-core`)
- [x] Register `pet` CPT, `pet_type`, `pet_location`, custom statuses
- [x] Register meta + REST exposure + sanitising
- [x] Seed terms on activation + rewrite flush
- [x] Admin meta boxes for pet fields + status controls (smoke-tested: screens load, meta boxes present)
- [x] Helpers: Persian digits, age/sex/size labels, central Jalali date (+ filter for core date blocks)
- [x] Archive query handling (filters, sort, search on name/breed/story) server-side
- [x] Enquiry CPT + handler + notification (stored + redirects verified; email send not deliverable locally)
- [x] Submission handler (pending listing, uploads, validation)
- [x] Dynamic blocks with `block.json` + render.php (+ vanilla editor scripts)

## M3 — Theme templates and patterns
- [x] Header/footer template parts: nav, mobile overlay, shop link, CTA
- [x] Homepage patterns: hero, categories, trust strip, listings, mission, steps, editorial, final CTA
- [x] `front-page.html` assembled from patterns
- [x] Pet archive template: heading, count, chips, sort, sidebar/sheet filters, cards, pagination, empty state
- [x] Single pet template: breadcrumbs, gallery, meta, story, details, caretaker, enquiry, safety, related
- [x] Blog archive + single article
- [x] Search, 404, page
- [x] Submit listing template
- [x] Support page patterns: about, how it works, FAQ, safety, contact, privacy, terms

## M4 — Front-end behaviour and styling
- [x] Global CSS for core blocks (buttons, inputs, query cards, navigation) — unlayered, loaded after global styles so theme components win
- [x] Mobile nav drawer: core overlay with theme styling; Escape/focus return verified
- [x] Mobile filter sheet: open/Escape/focus return/backdrop/`aria-expanded` verified; `:target` no-JS fallback kept
- [x] Gallery controls + keyboard — arrows implemented; keyboard not exercised in browser (see QA note)
- [x] Multi-step submission (progressive enhancement; no-JS fallback submits as one long form)
- [x] RTL and mixed-direction checks (phone `dir="ltr"`, Latin wordmark) — visually checked 360–1440
- [~] Reduced motion, focus-visible, target sizes — rules present; not simulated/measured in browser
- [x] Shop handoff links per answers (pepepet.ir), no purchase vocabulary in adoption flow

## M5 — Editor experience
- [x] theme.json editor styles match front end (`editor.css` enqueued) — not visually checked in editor
- [x] Patterns registered with categories and headings
- [x] Homepage editable via Site Editor; document steps in README — all templates/parts/pages open in editors with 0 invalid blocks
- [x] Palette / font size / spacing constraints set

## M6 — Local QA
- [x] Activate theme + plugin cleanly (WP_DEBUG log clean after final pass)
- [x] `php -l` all files; `theme.json` loads
- [x] Seed development fixtures (demo pets, posts, media; remove-demo script fixed for custom statuses)
- [x] Screenshots at 360, 390, 768, 1024, 1280, 1440; overflow checks and visual fixes applied
- [x] Functional checks: search, filters, sort, pagination, empty state, single pet, enquiry (success + error), submission (JS steps + server validation + pending listing)
- [~] Keyboard/Escape/focus checks: mobile menu and filter sheet verified; gallery keys and full tab-order audit not done
- [x] Console/network check: no JS console errors or failed assets in browser sessions
- [x] Content QA: no sale CTA vocabulary, no fabricated claims, health labels, privacy note on forms
- [x] Debug mu-plugin removed; test pets/enquiries created during QA deleted

## M7 — Documentation and handoff
- [x] README.md (install, activate, editor usage, structure, local preview, demo data)
- [x] specs/03-integration-note.md (fields, taxonomies, queries, hooks, forms)
- [x] specs/04-qa-note.md (tested viewports, versions, checks, gaps)
- [x] Final review of acceptance criteria against the request

## Known follow-ups before launch (not code blockers)
- Replace contact page placeholder with real support email/phone.
- Legal review of Privacy and Terms draft text and publish real versions.
- Configure SMTP / transactional email and confirm inbox delivery for enquiries.
- Remove demo data (`tools/remove-demo.php`) and add real listings/articles.
- Change the development admin password.

## Decisions log
- Brand wordmark: **PepePet** (Latin only); all slugs/text domain: `pepepet`.
- Shop link: `https://pepepet.ir` in header, footer group, and contextual hints on article + single pet pages.
- Companion plugin `pepepet-core`: full v1 (CPT, taxonomies, meta, admin, submission → pending, enquiries stored + emailed).
- Local preview: project `docker-compose.yml` on port 8080, bind-mounting theme and plugin.
- CSS layers: theme CSS is unlayered and loaded after WordPress global styles, because layered component CSS lost to unlayered core/global styles.
- Archive: only `publish` listings; adopted listings stay viewable at their own URL but are excluded from archive/related.
- Header: mobile/tablet (<1024) uses the navigation overlay; core default overlay is disabled via higher-specificity theme rules.
