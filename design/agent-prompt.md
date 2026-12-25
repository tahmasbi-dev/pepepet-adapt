# Agent Prompt — Build the پت‌خونه WordPress Theme

You are acting as a senior product designer, UX engineer, and WordPress block-theme developer. Your task is to implement a polished, production-minded WordPress theme from scratch for a Persian RTL pet adoption and rehoming platform.

## Inputs and source of truth

Read `petkhuneh-design-system.md` completely before making changes. Treat it as the source of truth for the product, visual identity, layout geometry, components, templates, RTL behavior, accessibility, and WordPress architecture.

Use `petkhuneh-homepage-reference.png` as a visual mood and composition reference only. Do not reproduce generated/garbled text from the image. Use the exact Persian labels and copy in the design system, and improve any visual details that conflict with its rules.

The working brand name is «پت‌خونه». Keep the brand text centralized/configurable where practical so it can be renamed later.

## Primary objective

Build a complete, reusable custom WordPress **block theme** (Gutenberg / Full Site Editing) with a distinctive warm-editorial design language, strong grid discipline, responsive RTL layouts, and reusable patterns. It must not look like a generic pet shop, marketplace starter, commercial theme demo, or AI-generated landing page.

Do not stop after creating a static homepage mockup. Implement actual WordPress templates and reusable components that render real content.

## Phase 1 — Inspect before coding

1. Inspect the repository, current WordPress version, PHP version, existing theme/plugins, available build tooling, and current content model.
2. Identify whether a `pet` custom post type or equivalent already exists. Inspect its actual fields and taxonomies rather than guessing.
3. Check how the project is run locally and how the theme is deployed. Preserve existing project conventions where they are sound.
4. Report a brief implementation plan and assumptions, then proceed. Do not ask the user to repeat information already supplied in the design file.
5. Do not overwrite or delete unrelated files. Do not introduce a build tool unless it materially improves the result.

## Phase 2 — Establish the design system in code

1. Create a standalone theme with a clear slug, e.g. `petkhuneh`.
2. Implement the global design tokens in `theme.json` and CSS so the WordPress editor and front end stay visually aligned.
3. Use Vazirmatn Variable as the primary Persian font when the font asset is available and licensing is appropriate. Provide robust system fallbacks. Do not hotlink a third-party font service as a requirement for the site to render.
4. Implement the color palette, typography scale, spacing system, container widths, responsive grid, radii, borders, shadows, focus states, and motion rules from the design system.
5. Use CSS logical properties. The site must be genuinely RTL-safe rather than a left-to-right design with text alignment flipped.
6. Build a cohesive icon system using one consistent SVG/line-icon family. Do not use emoji as production icons.
7. Keep CSS organized by tokens, base/layout, components, and page-specific needs. Avoid scattered overrides and one-off values.

## Phase 3 — Build the theme architecture

Use a modern custom block theme compatible with the installed WordPress version. Prefer core blocks, block templates, template parts, and registered patterns. Use custom blocks only when a real reusable interaction cannot be achieved cleanly with core blocks.

Create a maintainable structure similar to:

```text
petkhuneh/
  style.css
  theme.json
  functions.php
  templates/
    front-page.html
    home.html
    index.html
    page.html
    single.html
    archive.html
    search.html
    404.html
    archive-pet.html
    single-pet.html
  parts/
    header.html
    footer.html
  patterns/
    hero-home.php
    pet-category-grid.php
    pet-listing-grid.php
    editorial-grid.php
    mission-panel.php
    final-cta.php
  assets/
    css/
    js/
    fonts/
    images/
```

Adapt the exact files and template APIs to the installed WordPress release. Do not use outdated or deprecated theme APIs.

### Architecture boundary — important

- The **theme** owns presentation: templates, patterns, CSS, typography, layout, and presentation-level interactions.
- A **companion plugin** should own domain functionality: pet post type, taxonomies, metadata, listing moderation, public submission, user permissions, saved pets, enquiries, and other adoption workflows.
- If that plugin or content model already exists, integrate with it. If it does not exist and is necessary to render real pet listings, create a separate, independently installable plugin skeleton or a minimal content-model plugin. Do not put custom post type registration, adoption workflow rules, or important data storage into `functions.php`.
- Never make pet listings disappear or become inaccessible if the theme is changed.
- Do not invent backend workflows. A control that cannot work yet must be omitted or shown as a clearly labelled future capability, not presented as a live button.

## Phase 4 — Implement the pages and patterns

Implement the following pages/templates using reusable patterns and real WordPress queries:

### Homepage

Follow the exact sequence in the design system:

1. Header/navigation.
2. Deep-evergreen RTL hero with a strong Persian headline, concise supporting copy, real pet photography, primary/secondary CTA, and a usable search panel.
3. Animal category navigation.
4. Evidence-based trust/process strip.
5. Featured/latest adoption listings in a responsive card grid.
6. How adoption works / mission panel.
7. Latest blog articles.
8. Final listing-submission CTA.
9. Footer.

The hero should use a disciplined asymmetrical grid: Persian copy on the right, animal photography on the left. Keep the visual hierarchy confident and restrained. Avoid floating stat cards, random blobs, excessive gradients, excessive pills, excessive shadows, or unnecessary decorative paw prints.

### Pet archive/search

- Show page heading, result count, active filters, sort control, filter sidebar on desktop, and accessible filter dialog/sheet on mobile.
- Support the filters the real content model can support (at minimum animal type and city/province if those fields exist).
- Use actual WordPress query variables and server-side filtering where practical. Do not create a cosmetic filter UI that does not filter results.
- Provide pagination or a working “load more” flow. If it is not implemented, use normal pagination.
- Build a useful empty state and reset-filters action.

### Single pet detail

- Breadcrumbs, accessible photo gallery, pet name/status/location/key metadata, story, needs/ideal-home information, caretaker-provided health details, contact/enquiry area, safety guidance, report action if the backend supports it, and related listings.
- Do not display private addresses or unverified health claims.
- Label the source of health information accurately.

### Blog

- Blog archive with editorial cards and working pagination.
- Single article template with readable content width, cover image, category/date/author, heading hierarchy, and related posts.

### Supporting templates

Build reusable page patterns for About, how it works, FAQ, safety guide, contact, privacy, terms, and 404. Content can be editor-managed; do not hardcode a complete fake content library.

### Submission experience

Create a visual pattern/template for a multi-step adoption listing form if there is an existing submission plugin or backend endpoint. Wire it to the real implementation. If no backend exists, create a clearly documented integration contract and a presentational prototype that is not falsely represented as a live submission flow.

## Phase 5 — WordPress editor experience

1. Make homepage sections editable in Gutenberg: hero copy/image, CTA labels/URLs, category links, featured content selection, mission copy/image, blog content, and footer content.
2. Register reusable patterns for repeated sections.
3. Match front-end and editor styles through `theme.json` and editor styles.
4. Constrain editor palette, font sizes, and spacing to the design tokens where supported.
5. Ensure content authors can edit text and media without touching PHP or CSS.
6. Use WordPress translation functions and the `petkhuneh` text domain for user-facing strings.

## Phase 6 — Responsive, RTL, and accessibility behavior

Test at 360px, 390px, 768px, 1024px, 1280px, and 1440px.

- Root Persian document uses `lang="fa-IR"` and `dir="rtl"`.
- Use logical CSS properties throughout.
- Handle mixed RTL/LTR data such as phone numbers, emails, URLs, and Latin breed names using appropriate direction isolation (`bdi`/`dir`).
- Use Persian digits consistently in the visible UI; normalize stored values separately.
- Do not implement ad-hoc Jalali date conversion in templates. Centralize date formatting and use a maintained solution if needed.
- Mobile navigation and filter dialogs must be keyboard operable, manage focus correctly, close with Escape, and return focus to their trigger.
- Target WCAG 2.2 AA: semantic landmarks, labels, focus-visible, contrast, keyboard access, 44px minimum target sizes, non-color status cues, reduced-motion support, and useful alt text.
- No hover-only functionality.

## Phase 7 — Security, performance, and quality

- Follow WordPress coding standards and supported APIs.
- Escape all dynamic output (`esc_html`, `esc_attr`, `esc_url`, appropriate `wp_kses` usage).
- Sanitize input, verify nonces, and check capabilities for any action or form handled in the theme/plugin.
- Use WordPress media APIs and responsive image sizes. Give the likely LCP hero image appropriate priority; lazy-load below-fold images.
- Minimize JavaScript; use progressive enhancement and no jQuery unless justified.
- Avoid external runtime dependencies, page builders, unnecessary animation libraries, or blocking third-party assets.
- Avoid hard-coded pet listings and placeholder testimonials/reviews. Use real WordPress content or clearly marked development fixtures.
- Confirm there are no PHP warnings/fatal errors, broken assets, console errors, invalid links, or deprecated APIs.

## Required deliverables

1. Complete custom block theme source.
2. Companion domain plugin only if required by the existing project state; keep it separate from the theme.
3. Homepage, pet archive, single pet, blog archive, single article, standard page, search, and 404 templates.
4. Reusable patterns for the key homepage and content sections.
5. A short `README.md` covering installation, activation, required plugins/content model, editor usage, theme structure, and local preview.
6. A short integration note documenting the pet fields/taxonomies/queries expected by the theme.
7. A QA note listing tested viewport sizes, WordPress/PHP versions, accessibility checks, and any unimplemented backend features.

## Acceptance criteria

The work is not complete until:

- The theme activates cleanly on the target WordPress version.
- The homepage is visually cohesive and clearly follows the design system.
- The site has working RTL navigation and correct responsive behavior.
- Homepage content can be edited in WordPress.
- Pet archive and single pet templates render actual content from the site's data model.
- Filters and pagination either work end-to-end or are not presented as functional controls.
- Blog templates render WordPress posts correctly.
- The design is consistent across the homepage and inner pages.
- No purchase/cart/price vocabulary appears in the adoption flow.
- No fabricated medical, verification, review, or listing information appears.
- Security, accessibility, and performance requirements above have been addressed.

## Working method

Work directly in the repository. First inspect and plan, then implement the complete vertical slice. After implementation, run the available WordPress/PHP linting, tests, and build checks; inspect the rendered pages at desktop and mobile widths; fix visual and functional issues rather than merely reporting them. If something is blocked by missing credentials, plugins, or backend functionality, complete the parts that can be completed and document the exact blocker and integration point.

## Frontend Technology Decisions

### Styling
- Use Tailwind CSS v4.
- Build a proper production CSS pipeline using Tailwind CLI or Vite.
- Ensure all PHP templates, block files, patterns, and JavaScript sources are scanned for utility classes.
- Avoid dynamically concatenated utility class names that Tailwind cannot detect.
- Use `theme.json` for WordPress global styles and editor consistency.
- Establish semantic design tokens for colors, spacing, typography, radii, shadows, and breakpoints.
- Keep the implementation mobile-first.

### Icons
- Use Lucide SVG icons as the primary icon system.
- Never use emoji as interface icons.
- Keep icon dimensions, stroke widths, and visual weight consistent.
- Store required local SVG assets in the theme.
- Use custom SVG illustrations only when appropriate icons are unavailable.
- Avoid loading entire icon libraries or relying on external icon CDNs.

### Frontend Interactivity
- Prefer the native WordPress Interactivity API for reactive frontend interactions.
- Use local component state for isolated UI behavior.
- Use shared Interactivity API stores only when multiple components need the same state.
- Keep search, filters, sorting, and pagination URL-driven and server-rendered wherever practical.
- Use WordPress user meta or appropriate backend storage for persistent user preferences and favorites.
- Preserve progressive enhancement: important content and functionality must remain accessible without JavaScript.

### State Management
- Do NOT introduce Redux, Redux Toolkit, Zustand, or React solely for frontend state management.
- Do not turn the WordPress frontend into a client-side React application.
- Keep the architecture modular so Redux Toolkit can be introduced later if a genuine complex React application is developed.

### Architecture
- Separate presentation, frontend behavior, and business logic.
- Keep pet listing and adoption functionality in a dedicated plugin, not the presentation theme.
- Keep reusable components independent of specific pages.
- Avoid unnecessary dependencies and global JavaScript.
- Optimize the final CSS and JavaScript for production.