# 01 — Analysis & Source Inputs

## Repository state (inspected 2026-12-25)

| Item | Finding |
|---|---|
| Files present | `AGENTS.md`, `design/agent-prompt.md`, `design/petkhuneh-design-system.md`, two reference PNGs |
| WordPress install | None in this repo |
| Theme / plugin | None yet |
| Local tooling | Node 24.11, npm 11.19, Docker 29, Python 3.14, Git Bash (Windows) |
| PHP / WP-CLI on host | Not available; use Docker for lint and preview |
| Existing WP on machine | `localhost:8000` from `C:\Users\reza_\Desktop\wp` (outside this repo) |

## Source images (analysed)

**Desktop concept board** (`پت_خونه؛ خانه_ای برای دوست_داشتنی_ها.png`)
- Dark evergreen hero, full width. Real dog + cat photo on the left, RTL headline on the right.
- Search bar overlaps the bottom edge of the hero, white panel, 3 parts: keyword (right), animal type (middle), submit (left).
- Category row: 6 calm tiles on `paper` background (icons + label).
- Featured listings: 4 cards. Photo 4:3 with status chip and heart at top; name, descriptor; meta row (age, city); full-width dark button.
- Mission panel: wide photo left, text right, one thin outline accent shape.
- Blog preview: 3 wide editorial cards (photo, date, title).
- Final CTA: dark rounded forest panel, headline right, button left.
- Footer: dark, brand right, link columns, social icons left.

**Mobile concept board** (`Petkhune Persian Pet Adoption UI-mobile.png`)
- Dark header: menu button, brand centered, CTA (left).
- Hero: photo top, copy overlaid, two CTAs, stacked full-width search (keyword, type, city).
- Category grid 2 columns × 3 rows.
- Mint trust strip, 3 columns.
- Listings 2-up grid.
- Mission panel, 2-up editorial cards, CTA panel, stacked footer.

**Design conflicts — design system wins**
- Image uses «ثبت آگهی رایگان» and «رایگان». Design system forbids purchase/sale framing and asks for «ثبت آگهی واگذاری». Use the design-system label.
- Image has 6 animal categories incl. «جوندگان، خزندگان». Design system lists 5: سگ، گربه، پرنده، خرگوش، سایر حیوانات. Use the 5-state design-system set; editors can add more terms later.
- Image shows «ویژه» (featured) badge and a heart (favourite) control. Favourites need real backend storage; ship only when the saved-pets feature exists, otherwise omit the control.
- All other text uses the design-system copy, not OCR text from the image.

## Brand and product decisions

- **Name:** «پی‌پی پت» / **PepePet** (domain `pepepet.ir`). «پت‌خونه» must not appear in any file, class, text domain, slug, or string.
- **Slug / text domain:** `pepepet`.
- **Role of this site:** adoption and rehoming platform for PepePet.
- **Shop handoff:** users who want supplies are led to the main shop at `https://pepepet.ir`. The adoption flow itself keeps adoption language only (no price, cart, or purchase wording).
- **Language:** Persian (`fa-IR`), RTL. All copy is in Persian; code and docs in English.

## Fixed requirements

1. Custom WordPress **block theme** (FSE), mobile-first, RTL-safe with CSS logical properties.
2. Separate **companion plugin** owns pet CPT, taxonomies, meta, moderation, submission, enquiries. Listings survive a theme change.
3. Real content and queries. No hard-coded pet cards, fake testimonials, fake guarantees.
4. Filters, sort, search, pagination must work end-to-end (server-side) or not be shown.
5. Tailwind CSS v4 with a production CLI build; `theme.json` aligned with the CSS tokens; Lucide SVG icons stored locally; self-hosted Vazirmatn Variable.
6. Accessibility WCAG 2.2 AA intent; keyboard-only flows; visible focus; 44px targets; reduced motion.
7. Homepage sections editable in Gutenberg (patterns + template parts + theme.json).
8. Deliverables: theme, plugin, README, integration note, QA note.

## Confirmed decisions (user, 2026-12-25)

1. **Brand:** Latin **PepePet** only as the wordmark. Persian copy around it. Slug and text domain `pepepet`.
2. **Shop handoff:** link to `https://pepepet.ir` in the header, a footer group, and contextual links on article/single pet pages. No price, cart, or purchase words in the adoption flow.
3. **Plugin scope v1:** full — pet CPT, taxonomies, fields, admin editing, front-end listing submission (pending review), and enquiry form (stored + email).
4. **Local preview:** new Docker Compose stack in this repo on `http://localhost:8080` with the theme and plugin bind-mounted.

## Remaining assumptions

- Shop URL `https://pepepet.ir` is the default, overridable by filter and by editing pattern links in the Site Editor.
- Target: current `wordpress:latest` (WordPress 6.7+) and PHP 8.1+; local QA uses the Docker images.
- Jalali date formatting goes through one helper; uses Parsidate if active, else a small bundled converter. No date conversion in templates.
- Saved pets, user dashboard, and report-listing are future features. They are not shown as live controls.
