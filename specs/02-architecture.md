# 02 — Architecture & Build Plan

## Repository layout

```text
/                        project root (docs, tooling, dev stack)
  docker-compose.yml     local WP + MariaDB/MySQL, mounts theme + plugin
  package.json           Tailwind CLI v4 build scripts
  README.md              install, activate, editor use, preview
  specs/                 analysis, architecture, integration note, QA note
  tasks/plan.md          milestone checklist (progress tracking)
  wp-content/
    themes/pepepet/      the block theme (independently installable)
      style.css          theme header + minimal fallback
      theme.json         tokens -> editor + front end
      functions.php      small: supports, assets, patterns, body classes, helper include
      templates/         front-page, home, index, page, single, archive, search, 404,
                         archive-pet, single-pet, page-submit-listing
      parts/             header, footer, mobile-nav, cta-shop, safety-note
      patterns/          homepage + reusable + support pages (PHP header + block HTML)
      inc/               icons.php, template-tags.php, block-styles.php (presentation only)
      assets/
        src/             Tailwind entry + CSS sources (tokens, base, components, pages)
        css/main.css     compiled, minified output (committed)
        css/editor.css   editor bridge styles (compiled)
        js/*.js          small vanilla modules (menu, filters, gallery, form steps)
        icons/*.svg      Lucide SVGs (local)
        fonts/           Vazirmatn Variable woff2 + OFL license
        images/          generated hero, mission, placeholder photos
    plugins/pepepet-core/ companion domain plugin (separately installable)
      pepepet-core.php
      includes/          cpt.php, taxonomies.php, meta.php, statuses.php, seed.php,
                         submission.php, enquiry.php, query.php, blocks.php,
                         helpers.php (digits, date, labels, icons data)
      blocks/            dynamic blocks (block.json + render.php + editor.js where needed)
      assets/            admin.css/js, front-form.js
```

## Responsibility boundary

| Concern | Theme (`pepepet`) | Plugin (`pepepet-core`) |
|---|---|---|
| Templates, patterns, CSS, typography, icons, layout | yes | — |
| Header/footer/nav, presentation JS | yes | — |
| `pet` CPT, taxonomies, statuses | — | yes |
| Meta fields, sanitising, admin meta boxes | — | yes |
| Pet archive filters / sort / search query handling | — | yes |
| Submission form handling + moderation states | — | yes |
| Enquiry storage + notification | — | yes |
| Dynamic blocks that need domain data | — | yes (render only; styling via theme CSS) |
| Display helpers (Persian digits, labels, Jalali) | — | yes (shared via `pepepet_core_*`) |

The theme must degrade gracefully if the plugin is missing: pet templates are skipped by WP, and theme templates guard all plugin helper calls with `function_exists`.

## Content model (plugin owned)

- **CPT `pet`**: public, has archive (`/آگهی‌ها/` or `/pets/`), supports title, editor, thumbnail, author, revisions.
- **Taxonomy `pet_type`** (hierarchical): سگ، گربه، پرنده، خرگوش، سایر حیوانات.
- **Taxonomy `pet_location`** (hierarchical): province terms, child city terms. Seeded with provinces + main cities on activation.
- **Post statuses**: `publish` → «آماده واگذاری»; `pending` → «در انتظار بررسی»; `pepepet_adopted` → «واگذار شد»; `pepepet_rejected` → «رد شده».
- **Meta** (all prefixed `_pepepet_`, registered for REST):
  - `sex` (male|female), `age_months` (int), `size` (small|medium|large), `breed` (text)
  - `gallery` (attachment IDs), `temperament`, `needs`, `ideal_home`, `reason`
  - `health_notes`, `vaccinated` (yes|no|unknown), `neutered` (yes|no|unknown) — all labelled «اطلاعات ارائه‌شده توسط واگذارکننده»
  - `caretaker_name` (public), `contact_phone` (never public), contact email from author
- **CPT `pepepet_enquiry`**: private, stores enquiry (pet, sender name, phone, message, consent timestamp).
- **Archive filters (GET, server-side)**: `pet_type`, `pet_location` (term slug), `sex`, `age` (bucketed), `q`, `orderby` (newest|updated), `paged`. Handled in `pre_get_posts` on the main pet archive query. Pagination is normal `paginate_links` / core Query Pagination.

## Templates and patterns

**Templates**
- `front-page.html` — sequence A–I from the design system using registered patterns/parts.
- `archive-pet.html` — heading, result count, active filter chips, sort form, filter sidebar (desktop) + native `<dialog>` sheet (mobile), query loop with card pattern, pagination, empty state with reset.
- `single-pet.html` — breadcrumbs, gallery, name/status/location/meta, story (post content), info sections, caretaker panel, enquiry form, safety note, related listings.
- `home.html`, `index.html`, `archive.html`, `search.html`, `single.html`, `page.html`, `404.html`.
- `page-submit-listing` template via custom template `templates/submit-listing.html` (or page pattern) → renders the plugin submission form.

**Patterns (theme)**
Homepage: `hero-home`, `pet-category-grid`, `trust-strip`, `pet-listing-grid`, `mission-panel`, `steps`, `editorial-grid`, `final-cta`.
Cards: `pet-card`, `article-card`, `empty-pets`.
Support pages: `page-about`, `page-how-it-works`, `page-faq`, `page-safety`, `page-contact`, `page-legal`, `page-submit-listing` (shell + form shortcode/block), `cta-shop`.

**Dynamic blocks (plugin, server rendered)**
- `pepepet/pet-search` — GET form: keyword, type, location, submit. Works without JS.
- `pepepet/pet-categories` — term tiles with Lucide icons, links to filtered archive.
- `pepepet/pet-card-meta` — type · city · age · sex, omits unknown values, Persian digits, icons.
- `pepepet/pet-status` — status chip from post status (label + icon, not colour-only).
- `pepepet/pet-gallery` — accessible scroll-snap gallery with prev/next buttons, no autoplay.
- `pepepet/pet-details` — renders non-empty info sections; labels caretaker health source.
- `pepepet/pet-enquiry` — enquiry form posting to `admin-post.php` (nonce, honeypot, capability-free public form with rate limiting) → stores enquiry, sends email.
- `pepepet/pet-filters` — sidebar/sheet filter form + sort + active chips + reset (GET, server-side).
- `pepepet/pet-related` — related published pets by same type.
- `pepepet/submit-listing` — multi-step form shell (JS enhances; no-JS falls back to one long form), creates `pending` pet.
- `pepepet/breadcrumbs` — accessible breadcrumb trail.

All blocks render escaped HTML; editor scripts use `wp.element.createElement` (no build step), so `npm run build` is only needed for CSS.

## Design system in code

- `theme.json` v3: color palette = design tokens, fluid font sizes matching the type scale, spacing scale, layout `contentSize 720px` / `wideSize 1240px`, radii, shadows, custom tokens (`--pepepet-*`) for consistent CSS variables, per-block defaults for buttons/inputs aligned with the component language.
- Tailwind v4 CLI (`@tailwindcss/cli`) compiles `assets/src/main.css` → `assets/css/main.css` (minified), scanning `templates/`, `parts/`, `patterns/`, `inc/`, `assets/js/`, plugin `blocks/` + `includes/` render files.
- Source CSS is split: `tokens.css`, `base.css` (reset touches, typography, focus, reduced motion, RTL), `components.css` (buttons, inputs, cards, chips, header, footer, hero, filter sheet), `pages.css` (archive, single pet, blog, forms). Tailwind utilities only for small layout helpers in custom PHP templates; no dynamic class concatenation.
- Logical properties everywhere (no left/right physical properties; carousels use flex + scroll-snap).
- Self-hosted Vazirmatn Variable woff2 (`font-display: swap`, preload primary weight) + OFL license file; stack `Vazirmatn, Inter, system-ui, sans-serif` (Inter falls through to system UI).
- Lucide icons: inline SVG from local files, 24px viewBox, stroke-width 1.75, currentColor.
- Images: generated authentic pet photos for hero (dog+cat, left-focused composition), mission panel, and neutral placeholder. Optimised WebP/JPEG; hero image `fetchpriority="high"`, `loading="eager"`; all below-fold images `loading="lazy"`.

## Front-end behaviour (minimal JS, progressive enhancement)

- `navigation.js`: mobile drawer via `<dialog>`/details fallback, focus trap, Escape close, focus return; header state.
- `filters.js`: opens/closes filter sheet on mobile, submits GET form, syncs chips; works without JS only if filters are reachable (fallback: `<details>` visible sidebar).
- `gallery.js`: prev/next scroll buttons, keyboard arrows, slide counter live region.
- `form-steps.js`: multi-step submission progress, inline validation, error summary; no-JS shows single long form.
- No jQuery. Files enqueued with `defer`. No third-party runtime assets.

## Security, i18n, performance

- Escape all output (`esc_html`, `esc_attr`, `esc_url`, `wp_kses_post`), sanitise input, nonce all forms, capability checks (admin meta boxes, moderation), `current_user_can` for anything privileged. Phone numbers stored normalised (09xxxxxxxxx), shown with Persian digits.
- Text domain `pepepet` for theme strings; plugin text domain `pepepet-core`. All Persian UI strings translatable.
- To be verified: no PHP warnings, no console errors, no 404 assets, no deprecated APIs.

## QA plan

- `php -l` for every PHP file (via Docker `php:8.3-cli`), `theme.json` valid JSON, WP activation check with `WP_DEBUG=true` and no notices.
- Screenshots + interaction checks at 360, 390, 768, 1024, 1280, 1440 via agent-browser (Chrome): menu keyboard/Escape/focus return, mobile filter sheet, gallery, pagination, search/filter results, submission (admin-created pending listing) and enquiry.
- Accessibility: landmarks, one H1, labels, focus visible, target size, contrast spot-check, reduced-motion.
- Content QA: no sale vocabulary in adoption flow, no fabricated claims, no exact addresses, health labels accurate.

## Milestones

See `tasks/plan.md`.

## Out of scope for v1 (documented, not shown as live controls)

Saved pets, user dashboard, listing report flow, load-more AJAX, notifying caretakers by SMS.
