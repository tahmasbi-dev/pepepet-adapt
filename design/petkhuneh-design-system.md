# پت‌خونه — Product Design System

> **Project:** Persian pet adoption and rehoming marketplace  
> **Working brand name:** پت‌خونه (placeholder; replace after brand validation)  
> **Primary locale:** Persian (`fa-IR`)  
> **Direction:** RTL  
> **Platform:** WordPress custom block theme, Gutenberg-first  
> **Design direction:** warm editorial + Swiss-inspired grid discipline + humane, trustworthy marketplace

This document is the visual and UX source of truth for the website. The companion `wordpress-agent-prompt.md` tells the implementation agent how to build it. The homepage image is a visual reference for mood and composition, not a pixel-perfect specification.

---

## 1. Product and experience definition

پت‌خونه helps people in Iran find a suitable pet to adopt and helps current caretakers find responsible new homes for animals. It is an adoption and rehoming platform, **not an online pet shop**.

### Product principles

1. **Adoption-first language.** Use «سرپرستی»، «واگذاری»، «پذیرش سرپرستی» and «ثبت آگهی واگذاری». Never use purchase language, prices, carts, or product-sale conventions for pets.
2. **Trust through evidence.** Do not show “verified”, “vaccinated”, “healthy”, or “safe” as platform guarantees unless the relevant check or record exists. Distinguish caretaker-provided information from platform-verified information.
3. **Animal welfare before conversion.** Give enough room to the animal’s story, needs, health history, temperament, and ideal home. Do not turn a pet into a product tile.
4. **Calm, clear discovery.** Search and filters should feel easy and predictable. Keep the important filters visible; put secondary filters behind a clear control.
5. **Human, not childish.** Warmth comes from photography, language, and generous spacing—not paw-print wallpaper, cartoon illustrations, excessive rounded pills, or decorative gradients.
6. **Honest interface states.** A visible button must work. If an action is not implemented, do not present it as a working control.
7. **Privacy by default.** Public pet listings should show a city or broad area, not a caretaker’s home address or precise location.

### Primary user journeys

- Discover: homepage → search/filter → results → pet detail → contact or adoption enquiry.
- Rehome: submit listing → enter pet details → add photos → provide caretaker/location details → preview → moderation/publish.
- Learn: blog/article → care and adoption guidance → relevant listings or submission CTA.
- Return: sign in → manage listings, saved pets, and enquiries (future-ready; do not fake these features in the initial theme).

### Content voice

Friendly, respectful, reassuring, direct. Avoid guilt-based messaging, sensational claims, baby talk, and generic charity clichés.

Suggested brand line: **«هر پنجه، شایسته‌ی یک خانه‌ی امن است.»**  
Suggested homepage headline: **«یک دوست وفادار، در انتظار یک خانه‌ی امن»**  
Supporting line: «حیوانات خانگی آماده‌ی واگذاری را ببینید، درباره‌ی شرایط سرپرستی بخوانید و با آگاهی انتخاب کنید.»

---

## 2. Visual identity

### Art direction

Build a distinctive visual language around three ingredients:

- **Editorial warmth:** warm off-white backgrounds, confident Persian typography, real photography, thoughtful short copy.
- **Grid discipline:** consistent alignment, strong column structure, deliberate asymmetry in the hero, and predictable card geometry.
- **Quiet confidence:** deep evergreen navigation/hero surfaces, restrained accent color, hairline borders, subtle depth, and very few decorative elements.

The site should look like a carefully art-directed Iranian digital product—not a prebuilt marketplace theme, pet e-commerce store, or generic SaaS landing page.

### Color tokens

Use these as the initial palette. All components must consume tokens; do not invent one-off colors in individual templates.

| Token | Hex | Use |
|---|---:|---|
| `ink-950` | `#152A27` | Main text, dark surfaces |
| `forest-900` | `#123B34` | Hero, footer, dark CTA |
| `forest-800` | `#185044` | Primary button, emphasized links |
| `forest-700` | `#246653` | Hover/active green |
| `mint-400` | `#79D6B3` | Small accent, selected state, focus detail |
| `mint-100` | `#E4F3EC` | Soft highlight surface |
| `paper-100` | `#F6F4EE` | Main page background |
| `paper-200` | `#EEECE4` | Muted section/background |
| `surface-0` | `#FFFDF9` | Cards and form surfaces |
| `text-primary` | `#1D2E2B` | Primary copy |
| `text-secondary` | `#687570` | Supporting copy |
| `border-subtle` | `#E2E5DD` | Card, input, and divider borders |
| `clay-500` | `#C9785C` | Rare warm accent; editorial highlights only |
| `success` | `#247A58` | Successful state |
| `warning` | `#A86718` | Pending/attention state |
| `danger` | `#B84E4A` | Error/destructive state |

**Color rules**

- The main canvas is `paper-100`; cards are `surface-0`.
- Use `forest-900` for the hero and footer, not for every section.
- Use `forest-800` for the primary action. Mint is an accent, not a second primary CTA color.
- Clay should occupy very little of the interface. Do not use it as a general warning color.
- Never communicate status by color alone; pair each status color with a readable label and, where useful, an icon.
- Maintain WCAG 2.2 AA text contrast. Check actual foreground/background pairs rather than assuming palette combinations pass.

### Typography

**Primary Persian font:** Vazirmatn Variable, self-hosted where licensing and deployment allow.  
**Latin fallback:** Inter, followed by system UI sans-serif.  
**Stack:** `Vazirmatn, Inter, system-ui, sans-serif`.

Use a small, consistent weight range: 400 body, 500 labels/navigation, 600 card titles and controls, 700–800 display headings. Avoid using many font families or weights.

| Style | Desktop size / line height | Mobile size / line height | Weight |
|---|---|---|---|
| Display | 52 / 1.22 | 36 / 1.25 | 800 |
| H1 | 44 / 1.3 | 32 / 1.35 | 800 |
| H2 | 32 / 1.35 | 26 / 1.4 | 700 |
| H3 | 24 / 1.4 | 20 / 1.45 | 700 |
| H4 | 18 / 1.5 | 17 / 1.5 | 600 |
| Body large | 18 / 1.85 | 16 / 1.85 | 400 |
| Body | 16 / 1.85 | 15 / 1.8 | 400 |
| Small | 14 / 1.75 | 13 / 1.7 | 400–500 |
| Caption | 12 / 1.65 | 12 / 1.65 | 500 |

Typography rules:

- Persian body copy should be comfortable to read; do not compress line height to fit more content.
- Use tabular numerals for counts and numeric metadata where appropriate.
- Use Persian digits in user-facing Persian UI consistently. Normalize phone numbers and stored values separately from their display format.
- Do not use all-caps styling for Latin text in a Persian interface.
- Limit long text measures to roughly 60–75 characters where possible.

---

## 3. Layout system and geometry

### Responsive grid

- Main content maximum width: **1240px** (allow up to 1280px for wide listing grids when useful).
- Desktop grid: **12 columns**, 24px gutters.
- Tablet grid: 8 columns, 20px gutters.
- Mobile grid: 4 columns, 16px gutters.
- Outer page padding: `clamp(16px, 4vw, 56px)`; do not let text or controls touch the viewport edge.
- Content sections should align to the same shared container. Avoid arbitrary per-section widths.

### Breakpoints

Use content-driven breakpoints close to:

- `640px`: small/mobile layout changes.
- `768px`: tablet navigation and grid changes.
- `1024px`: desktop navigation and two-column layouts.
- `1280px`: wide-container behavior.

Do not design for only one device width. Validate at 360px, 390px, 768px, 1024px, 1280px, and 1440px.

### Spacing scale

Use a 4px base unit. Approved scale: `4, 8, 12, 16, 20, 24, 32, 40, 48, 64, 80, 96, 120`.

- Desktop section spacing: 80–104px vertical.
- Tablet section spacing: 64–80px.
- Mobile section spacing: 52–68px.
- Card padding: 18–24px desktop, 16px mobile.
- Form field spacing: 16–20px.
- Heading-to-description spacing: 12–16px.

Use CSS logical properties (`margin-inline`, `padding-inline`, `inset-inline`, `border-inline`) so the theme is truly RTL-safe and can support LTR later.

### Surface geometry

| Element | Radius |
|---|---:|
| Small controls / inputs | 10–12px |
| Buttons | 12px |
| Standard cards | 16px |
| Feature/mission panels | 20–24px |
| Hero media container | 24px |
| Pills / chips | 999px only when the shape communicates a chip or status |

Do not make every element a pill. Avoid excessive rounding on large page sections.

### Borders and elevation

Default card treatment:

```css
box-shadow: 0 1px 2px rgb(21 42 39 / 4%), 0 8px 24px rgb(21 42 39 / 5%);
border: 1px solid var(--color-border-subtle);
```

Use subtle borders as the primary separation method. Shadows are secondary and should be almost imperceptible at rest. On hover, a card may rise by 2px and gain a slightly stronger shadow; do not use dramatic floating-card effects.

### Motion

- Typical transition: 160–220ms, ease-out.
- Respect `prefers-reduced-motion`.
- No autoplaying carousels, parallax, bouncing elements, or scroll-jacking.
- Use motion only to clarify feedback: focus, hover, opening filters, favorite toggles, and form progress.

---

## 4. Component language

### Buttons

- Primary: forest background, surface-white text, 48–52px high.
- Secondary: transparent or white surface with subtle border and dark text.
- Tertiary: text button with a small icon; reserve for low-emphasis actions.
- Destructive: use `danger`, only for destructive actions.
- Minimum interactive target: 44×44px; aim for 48px controls.
- Include loading, disabled, hover, focus-visible, and success/error states.
- Use labels that describe actions: «جست‌وجوی آگهی‌ها», «مشاهده جزئیات», «ثبت آگهی واگذاری».

### Inputs and search

- Height: 48–54px.
- Background: white; border: subtle; radius: 12px.
- Labels must remain visible; placeholders are examples, not labels.
- Errors appear adjacent to the field and explain how to fix the issue.
- Desktop home search: one coherent search panel with animal type, province/city, and keyword; a clear submit button.
- Mobile home search: stack into a compact, full-width control group. Do not shrink fields into unreadable columns.

### Cards

**Pet listing card**

1. Photo first, 4:3 aspect ratio, consistent crop.
2. Status label over image only when relevant (e.g. «آماده واگذاری», «در انتظار بررسی»); never rely on color alone.
3. Optional favorite control with accessible name and a clear saved state.
4. Name and concise descriptor.
5. Metadata row: animal type/breed if known, city, age, and sex when supplied.
6. A clear detail link/button: «مشاهده شرایط سرپرستی».

Card rules:

- Do not show price fields.
- Never invent missing age, breed, sex, medical, or vaccination information. Omit unknown metadata or label it «نامشخص» only when that is meaningful to users.
- Keep title and metadata alignment consistent across cards.
- Use a real pet photo; use a neutral placeholder if none exists.
- Desktop: 4 columns where space permits; tablet: 2–3; mobile: 1–2 depending on available width and text legibility. Prefer one column below 380px if needed.

**Article card**

- Wide image around 16:9 or 3:2, category/date metadata, title, optional one-line excerpt.
- Do not make article cards visually identical to pet listing cards; retain a more editorial text hierarchy.

**Category tile**

- Simple icon or restrained illustration, clear category name, generous hit area.
- Categories may include سگ، گربه، پرنده، خرگوش، سایر حیوانات.
- Do not use emoji as production icons. Use a consistent line icon set or custom SVGs.

### Icons

Use one coherent line-icon family (Lucide or a similarly consistent SVG set), 1.75–2px stroke. Icons support labels; they do not replace labels. Avoid mixing emoji, filled clip-art, and unrelated icon styles.

### Badges and status labels

Use small, readable status chips, not large colorful labels. Examples:

- «منتشرشده» — success/green.
- «در انتظار بررسی» — warning/amber.
- «واگذار شد» — neutral/muted.
- «نیازمند تکمیل اطلاعات» — warning.
- «رد شده» — danger.

Only show statuses that map to real data in the platform.

---

## 5. Homepage blueprint

Build the home page in this order. Each section must have a clear job; do not add decorative sections just to make the page longer.

### A. Header / navigation

- Height: approximately 76px desktop.
- On the dark hero, header may sit within the hero surface or use a matching dark background; do not float a tiny transparent navbar over busy photography.
- RTL order: brand at the right, primary navigation near the center/right, account action and primary CTA at the left.
- Primary links: خانه، آگهی‌ها، راهنمای سرپرستی، مجله، درباره ما.
- CTA: «ثبت آگهی واگذاری».
- Mobile: compact brand, clear menu button, and a visible submission CTA. Drawer must trap focus correctly and close with Escape.

### B. Hero

- A confident, deep-evergreen hero with one strong composition: RTL copy block on the right, expressive real pet photography on the left.
- Keep hero copy concise. Headline should be the main visual anchor.
- Suggested headline: «یک دوست وفادار، در انتظار یک خانه‌ی امن».
- Suggested supporting copy: «حیوانات خانگی آماده‌ی واگذاری را پیدا کنید و با آگاهی، بهترین همراه را به خانه بیاورید.»
- Primary CTA: «دیدن آگهی‌ها».
- Secondary CTA: «ثبت آگهی واگذاری».
- Include the main search panel in or immediately below the hero: animal type, province/city, keyword, submit.
- Use no more than one decorative line/shape. No floating statistic tiles or random blobs.
- Photography should feel authentic, warm, and high quality. Avoid stock-photo clichés and artificial cut-outs.

### C. Animal categories

A calm row or grid of category tiles: سگ، گربه، پرنده، خرگوش، سایر حیوانات. Each tile links to a real filtered archive. On mobile, use a horizontally scrollable row only if it remains keyboard accessible and visibly scrollable; otherwise stack into a 2-column grid.

### D. Trust / process strip

Use three concise, evidence-based principles, e.g.:

- «اطلاعات شفاف برای انتخاب آگاهانه»
- «ارتباط مستقیم با واگذارکننده»
- «راهنمایی برای سرپرستی مسئولانه»

Do not claim platform vetting or medical verification unless those services exist.

### E. Featured / latest adoption listings

- Section heading: «حیوانات آماده‌ی واگذاری» or «تازه‌ترین آگهی‌ها».
- Optional short subtitle explaining that the listings are recently published.
- Four-card desktop grid, responsive according to the grid rules above.
- Include a clear «مشاهده همه آگهی‌ها» link.
- Cards must be populated from WordPress content, not hardcoded demo HTML.

### F. How adoption works / mission panel

Explain the process in three simple steps: دیدن آگهی‌ها → گفت‌وگو و آشنایی → توافق برای سرپرستی. Keep the panel visually quieter than the hero. A large warm image may occupy one half, copy the other half.

### G. Editorial / blog preview

- Heading: «راهنمای نگهداری و سرپرستی».
- Three article cards with a distinct editorial layout.
- Link to the blog archive.

### H. Final CTA

A strong but calm forest panel inviting caretakers to post a listing: «می‌خواهید برای یک حیوان، خانه‌ای امن پیدا کنید؟» + «ثبت آگهی واگذاری».

### I. Footer

- Brand and concise mission statement.
- Navigation groups: آگهی‌ها، راهنمای سرپرستی، مجله، درباره ما.
- Support/legal: تماس با ما، پرسش‌های متداول، حریم خصوصی، قوانین.
- Social links only when real destinations exist.
- Copyright and a clear, uncluttered mobile stacking order.

---

## 6. Essential page templates

The theme must be designed as a system of reusable page templates, not a one-off homepage.

### 6.1 Pet archive / search results

- Page title and result count.
- Search summary and active filter chips, each removable.
- Desktop: filter sidebar + results grid. Mobile: filter button opens an accessible full-height sheet or dialog.
- Core filters: animal category, province/city, age range, sex, size (only where relevant), and listing state.
- Sort: newest, recently updated; nearby only if location support is actually implemented.
- Empty state: explain that there are no matches and offer a clear “clear filters” action.
- Pagination or “load more” must be real and accessible. Do not ship an inert button.

### 6.2 Single pet detail

- Breadcrumbs.
- Photo gallery with accessible previous/next controls; no autoplay.
- Pet name, status, city, and key metadata near the top.
- Main content: story/personality, reason for rehoming if volunteered, needs/ideal home, behavior, health information.
- Clearly label caretaker-submitted medical information. Never imply veterinarian verification without evidence.
- Contact/adoption enquiry panel with clear privacy messaging. Do not publish exact home address.
- Caretaker profile with only approved public fields.
- Safety guidance and “report listing” action.
- Related listings below.

### 6.3 Submit adoption listing

A calm multi-step form, even if submission logic is implemented by a separate plugin:

1. Pet information.
2. Photos and story.
3. Location and caretaker contact.
4. Preview and submit.

Requirements:

- Visible progress indicator and step labels.
- Save-draft behavior only if actually supported.
- Explain which details are public.
- Inline validation, error summary, accessible field descriptions, and clear success/pending state.
- Do not request unnecessary sensitive information.

### 6.4 User account / dashboard (future-ready)

Provide visual patterns for a future dashboard, but do not expose fake working links before functionality exists. Future sections may include:

- My listings: edit, pause, mark as adopted, view moderation status.
- Saved pets.
- Adoption enquiries/messages.
- Profile and contact preferences.

### 6.5 Blog archive and article

- Archive: editorial card grid, categories, pagination, search if available.
- Article: readable measure, comfortable line-height, cover image, category/date/author, table of contents when long, related articles, related adoption guidance.
- Use semantic article markup and WordPress featured images.

### 6.6 Static/support pages

About, how it works, FAQ, responsible adoption guide, safety guide, contact, privacy policy, terms, report a listing, search, and 404.

---

## 7. RTL, Persian, and Iran-specific UX

- Root document must use `lang="fa-IR"` and `dir="rtl"` when Persian is active.
- Use logical CSS properties throughout. Do not manually reverse every margin/padding value.
- Check mixed-direction strings: phone numbers, Latin breed names, URLs, email addresses, and dates should use correct `dir="ltr"` or `<bdi>` isolation where appropriate.
- Use Persian digits consistently in visible Persian UI, but store numbers in normalized machine-readable form.
- Use Persian labels for provinces/cities and a searchable selector for long lists.
- Do not hard-code Jalali date conversion into individual templates. Centralize date formatting and use a maintained, tested WordPress-compatible solution if Jalali dates are required.
- Normalize Iranian phone input on the server; display a readable localized version. Never expose a phone number unexpectedly.
- Do not expose a caretaker’s precise address. City-level location is the default.
- Keep forms usable with mobile keyboards and narrow screens.
- Avoid cultural assumptions about pet ownership, household type, gender, or location.

---

## 8. Accessibility and interaction requirements

Target **WCAG 2.2 AA**.

- All flows must work with keyboard only.
- Provide visible `:focus-visible` states with sufficient contrast.
- Every form control has a persistent programmatic label; placeholders are not labels.
- Buttons and links have clear names; icon-only controls have accessible names.
- Use semantic landmarks and a single logical H1 per page.
- Images have meaningful alt text when informative; decorative imagery has empty alt text.
- Dialogs/drawers manage focus, close on Escape, and return focus to the trigger.
- Do not communicate status by color alone.
- Respect reduced motion.
- Minimum target size 44×44px.
- Keep contrast compliant for muted text, chips, disabled states, and borders.
- Announce asynchronous results/errors with appropriate live regions without being noisy.

---

## 9. WordPress implementation architecture

### Theme strategy

Build a **custom WordPress block theme** (Full Site Editing / Gutenberg-first), not a child theme of a commercial marketplace theme. Use WordPress core blocks, theme templates, template parts, synced patterns where appropriate, and a small set of custom blocks only when a clear interaction cannot be composed cleanly from core blocks.

Expected theme structure (adapt to the installed WordPress version and project conventions):

```text
wp-content/
  themes/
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
        archive-pet.html       # when a pet CPT is registered
        single-pet.html        # when a pet CPT is registered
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
          tokens.css
          components.css
          utilities.css
        js/
          navigation.js
          listing-filters.js  # only if needed and functional
        fonts/
        images/
```

Use version-appropriate template and `theme.json` APIs. Keep `functions.php` small: enqueue assets, register patterns, theme supports, and narrowly scoped hooks only.

### Separation of concerns

- **Theme:** visual presentation, templates, patterns, styles, and presentation-level interactions.
- **Companion plugin (recommended):** pet post type, taxonomies, metadata, listing moderation states, user submission, enquiries, saved pets, permissions, and domain rules.
- If a pet content model already exists, integrate with it. If not, create a clearly separated companion plugin only when necessary; do not bury business logic in the theme.
- Changing the theme must never delete or make pet listings inaccessible.
- Never store core pet/adoption data in theme options or hard-code listings into templates.

### Content model integration contract

The theme should be ready to consume a `pet` custom post type or an existing equivalent. Suggested fields/taxonomies (the domain plugin owns these):

- Pet name/title and description.
- Animal type, breed (optional), sex, approximate age, size.
- Province/city.
- Pet photos/gallery.
- Story, temperament, needs, ideal home.
- Health/vaccination/neutering details with provenance/status.
- Listing status: pending, published, adopted/closed, rejected.
- Caretaker contact/profile data with privacy controls.

Missing data must be handled gracefully; no fake defaults.

### Editor experience

- Register palette, typography, spacing, and layout tokens in `theme.json` so the Gutenberg editor matches the front end.
- Use patterns for repeatable sections. Editors should be able to reorder and edit homepage sections without editing PHP.
- Restrict arbitrary colors, font sizes, and spacing values where supported so content remains visually consistent.
- Ensure content editors can update the hero copy/image, CTA links, featured content, and footer information through WordPress—not by editing source files.

### Code quality, security, and performance

- Use WordPress APIs and coding standards; escape output, sanitize input, verify nonces, and check capabilities for any form/action.
- Use translation functions and a consistent text domain (`petkhuneh`).
- Avoid page builders and unnecessary dependencies. Do not add jQuery unless there is a specific justified need.
- Enqueue scripts/styles correctly; no inline script blobs for ordinary behavior.
- Use responsive WordPress image functions and appropriate image sizes. Eager-load only the likely LCP/hero image; lazy-load below-fold media.
- Self-host the font when appropriate. Avoid blocking third-party font/CDN dependencies.
- Keep JavaScript minimal and progressive-enhancement friendly.
- No fake listing data in production. Demo content must be clearly labelled and easy to remove.
- Provide a documented integration point for the companion plugin and short setup instructions.

---

## 10. Design tokens starter (CSS)

Use this as the CSS token source and keep `theme.json` aligned with it.

```css
:root {
  color-scheme: light;
  --color-ink-950: #152A27;
  --color-forest-900: #123B34;
  --color-forest-800: #185044;
  --color-forest-700: #246653;
  --color-mint-400: #79D6B3;
  --color-mint-100: #E4F3EC;
  --color-paper-100: #F6F4EE;
  --color-paper-200: #EEECE4;
  --color-surface-0: #FFFDF9;
  --color-text-primary: #1D2E2B;
  --color-text-secondary: #687570;
  --color-border-subtle: #E2E5DD;
  --color-clay-500: #C9785C;
  --color-success: #247A58;
  --color-warning: #A86718;
  --color-danger: #B84E4A;

  --font-sans: "Vazirmatn", "Inter", system-ui, sans-serif;
  --container-wide: 1240px;
  --container-reading: 720px;

  --space-1: 4px;
  --space-2: 8px;
  --space-3: 12px;
  --space-4: 16px;
  --space-5: 20px;
  --space-6: 24px;
  --space-8: 32px;
  --space-10: 40px;
  --space-12: 48px;
  --space-16: 64px;
  --space-20: 80px;
  --space-24: 96px;

  --radius-control: 12px;
  --radius-card: 16px;
  --radius-panel: 24px;
  --radius-pill: 999px;

  --shadow-card: 0 1px 2px rgb(21 42 39 / 4%), 0 8px 24px rgb(21 42 39 / 5%);
  --shadow-card-hover: 0 3px 8px rgb(21 42 39 / 6%), 0 14px 32px rgb(21 42 39 / 8%);

  --content-gutter: clamp(16px, 4vw, 56px);
  --section-space: clamp(52px, 7vw, 96px);
  --motion-fast: 160ms ease-out;
  --motion-base: 200ms ease-out;
}
```

---

## 11. Quality checklist / definition of done

### Visual QA

- [ ] The site has a coherent visual rhythm across homepage, archive, pet detail, blog, and static pages.
- [ ] All sections align to the same content grid.
- [ ] Typography, colors, radii, shadows, and spacing come from tokens.
- [ ] The interface looks intentional at 360px through 1440px.
- [ ] Real animal photography is treated consistently; no broken or awkward crops.
- [ ] No excessive gradients, random blobs, emoji icons, over-rounded sections, or generic marketplace styling.

### Product and content QA

- [ ] UI consistently says adoption/rehoming, never purchase/sale.
- [ ] Missing pet information is omitted or clearly identified; never fabricated.
- [ ] Medical claims and verification labels are evidence-based.
- [ ] Exact caretaker addresses and private details are not public.
- [ ] Every visible CTA has a real destination/action.

### WordPress QA

- [ ] Theme activates cleanly on the target WordPress version.
- [ ] Gutenberg editor styles match the front end.
- [ ] Homepage sections are editable through the editor.
- [ ] Pet archive/detail templates work with real WordPress content.
- [ ] Theme and domain plugin responsibilities are separated.
- [ ] No fatal PHP errors, console errors, broken assets, or deprecated API usage.
- [ ] All dynamic output is escaped and all input/actions are sanitized, nonce-protected, and capability-checked.
- [ ] No mandatory dependency on a page builder or proprietary theme.

### Accessibility and performance QA

- [ ] Keyboard-only navigation works, including mobile menu and filters.
- [ ] Focus states, labels, contrast, and target sizes meet WCAG 2.2 AA intent.
- [ ] Reduced motion is respected.
- [ ] Images have appropriate alt behavior and loading priority.
- [ ] No unnecessary JavaScript, blocking external assets, or oversized image payloads.

---

## 12. Reference image guidance

Use `petkhuneh-homepage-reference.png` for visual direction: the dark evergreen hero, RTL composition, prominent search, category navigation, listing cards, editorial preview, final CTA, and dark footer. Do not copy any garbled or inaccurate generated text from the image. Use the exact Persian copy in this document and real WordPress content. The image is a concept board, not an instruction to reproduce every decoration or spacing measurement literally.
