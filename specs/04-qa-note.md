# 04 — QA Note

What was checked, how, and what was not.

## Environment

| Item | Value |
|---|---|
| Preview | `http://localhost:8080` (Docker project `pepepet-dev`) |
| WordPress / PHP | WordPress 7.2, PHP 8.3.38, locale `fa_IR`, permalinks `/%postname%/` |
| Browser | Headless Chrome driven by `agent-browser` 0.45.1 |
| Theme / plugin | `pepepet` / `pepepet-core` active |
| Fixtures | 13 published pets (1 without photo, on purpose) + 2 pending + 1 adopted, 4 articles (3 categories) |
| Debug log | Cleared before final pass; 0 lines after visiting all main pages and admin screens |

## Checks that passed

### PHP and CSS

- `php -l` passes for all theme and plugin PHP files (checked in the WordPress container).
- `npm run build` completes with no errors; `assets/css/main.css` and `editor.css` are rebuilt.
- `theme.json` loads (editor and global styles work; colours/typography resolve on the front end).

### Layout and responsiveness

- No horizontal overflow (`scrollWidth === innerWidth`) on 10 pages (home, `/pets/`, single pet, submit, article, adoption guide, about, contact, FAQ, magazine) at 360, 768, 1024 and 1440 px.
- Screenshots reviewed at 390, 768, 1024, 1280 and 1440 px for the homepage, plus 1280/390 for archive, single pet, article and submit form, and 1024 for guide, contact, magazine, about, 404.
- RTL layout uses logical properties throughout. Homepage hero, category grid, 2-up mobile cards, mission panel, editorial cards, CTA and footer match the reference boards at desktop and mobile widths.
- Header: mobile/tablet (< 1024) shows CTA on the left, centred wordmark, hamburger on the right; desktop shows inline navigation, shop link and CTA. Header and footer are flush with page content.
- Mobile navigation overlay uses the forest theme, full-width RTL items, close button at the top-left, and opens/closes with focus handling.
- Mobile filter sheet opens as a fixed full-height panel with backdrop, locks body scroll, moves focus into the panel, and returns focus to the open button after Escape.
- No JavaScript console errors or failed asset requests were recorded during the browser sessions.

### Functional flows

- Archive filters are server-side and URL-driven:
  - `?pet_type=cat` → 4 results; `?pet_location=tehran` → 6; `?sex=female` → 7; `?age=under-6` → 1; `?pet_type=dog&sex=male&sort=updated` → 2.
  - `?q=` searches name, breed and story: `میکس` → 4, `پرشین` → 1, `پنجول` → 1, unknown term → 0 with empty state.
  - Pagination: 12 cards on page 1, `/pets/page/2/` shows the 13th pet; links keep filters.
  - Archive shows only published listings; an adopted listing is excluded from the archive and related listings but remains viewable at its own URL.
- Single pet page: gallery, status chip, meta row, story, details, caretaker info, enquiry form, safety note, shop hint and related listings render.
- Enquiry form:
  - Valid submit → redirect to `?pepepet_enquiry=success#pet-enquiry`, success notice, private `pepepet_enquiry` post stored.
  - Invalid submit (bad phone / short message / no consent) → redirect with error reason, alert announced (`role="alert"`, autofocus), typed values preserved once, no enquiry stored.
- Submission form:
  - Empty step 1 + “next” → native validation blocks progress and focuses the first invalid field.
  - Filled step 1 + “next” → moves to step 2, progress indicator updates.
  - Full submit with JS → redirect to `?pepepet_submitted=pending#submit-result`, success alert, new `pending` pet stored with meta; pending pets do not appear in the archive.
  - Server-side validation without JS (POST): returns 200 with an error summary, 11 `aria-invalid` fields, per-field messages and preserved entered values; no post created.
- Admin smoke test (logged in as dev admin): `edit.php?post_type=pet`, pet edit screen (meta boxes present), new pet screen, enquiry list and themes screen all return 200 with no fatal errors and no debug-log output.

### Block editor / Site Editor validation
After fixing block markup (group blocks saved with `<article>` now declare `"tagName":"article"`; the contact list items have proper `<li>` tags; the steps pattern has valid block JSON), all 11 theme templates, both template parts (header, footer) and all 10 pages were opened in the editors and checked through `wp.data.select('core/block-editor').getBlocks()`: **0 invalid blocks** in every one. The front page template and page templates using `wp:pattern` expand and validate cleanly.

### Content QA

- Purchase vocabulary (خرید، قیمت، سبد، پرداخت، سفارش، فروش) appears only in statements that PepePet does not sell animals or charge for adoption — never as a call to action in the adoption flow.
- Shop handoff links: header, footer and `shop-hint` pattern point to `https://pepepet.ir`.
- Health information on listing pages is labelled as provided by the caretaker.

## Not verified or known gaps

- **Real email delivery was not verified**: `wp_mail()` is called on enquiry and submission, but the local stack has no SMTP service, so mailbox delivery and formatting were not checked. Enquiries are stored regardless; `_pepepet_enquiry_sent` records whether `wp_mail()` returned true.
- **Cross-browser testing was not done**: only Chromium via `agent-browser`. Firefox and Safari were not tested.
- **Site Editor**: templates, parts and pages now open in the editors with 0 invalid blocks (see above). Visual editing/publish actions and inserting new patterns from the pattern inserter were not exercised.
- **Editor stylesheet** (`editor.css`) is enqueued and compiled but was not visually checked inside the block editor.
- **Gallery keyboard arrows** are implemented in `gallery.js` but were not exercised in the browser; only rendering and layout were checked.
- **Screen reader testing** was not performed. Accessibility checks were limited to landmarks/H1 presence, labelled controls, `aria-invalid`, alerts, focus movement and target sizes in the styles.
- **Reduced-motion** rules exist in CSS but were not simulated in the browser.
- **Photo uploads** from the submission form were not tested with real image files (validation code exists and form validation was tested without files).
- **Placeholder content still to replace before launch**:
  - Contact page has no real support email/phone yet; it shows a neutral “coming soon” note instead.
  - Privacy and Terms are starter drafts and say so; they need legal review.
  - Demo data is present in the dev database; run `tools/remove-demo.php` before launch.
- **Demo pet without photo** (“بلوط”) intentionally shows the fallback placeholder; this is expected.
- **Environment**: the local preview is on `http://localhost:8080`; the `WP_DEBUG` log is writable in the dev container only (`debug.log` was root-owned initially and was made writable for QA).
