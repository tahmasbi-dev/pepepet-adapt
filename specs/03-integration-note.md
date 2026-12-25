# 03 — Integration Note

How the theme, plugin and site data fit together. Useful when extending the site, importing data, or replacing one side.

## Ownership

| Area | Owner | Notes |
|---|---|---|
| Templates, patterns, CSS, JS, icons, fonts, images | theme `pepepet` | Can be installed without the plugin; templates guard plugin helpers with `function_exists()`. |
| `pet` content model, taxonomies, statuses, meta, admin UI | plugin `pepepet-core` | |
| Archive filtering/sorting/search and pagination | plugin `pepepet-core` | All URL-driven on the main query, works without JavaScript. |
| Dynamic blocks (`pepepet/*`) | plugin `pepepet-core` | Render server-side; styled by theme CSS. |
| Form handlers (enquiry, submission) | plugin `pepepet-core` | |
| Persian digits, Jalali date, labels | plugin `pepepet-core` (`pepepet_core_*` helpers) | |

## Content model (plugin `pepepet-core`)

### Post types

| Type | Public | Archive | Notes |
|---|---|---|---|
| `pet` | yes | `/pets/` | Supports title, editor, thumbnail, author, revisions. |
| `pepepet_enquiry` | no (private) | — | Adoption requests. Created from the front end only (`create_posts => do_not_allow`). |

### Statuses

| Slug | Label | Front end |
|---|---|---|
| `publish` | آماده واگذاری | Shown in archive, search, related listings. |
| `pending` | در انتظار بررسی | Admin only; created by the public submission form. |
| `pepepet_adopted` | واگذار شد | Public at its own URL; excluded from archive and related queries. |
| `pepepet_rejected` | رد شده | Admin only. |
| `pepepet_needs_info` | نیاز به اطلاعات بیشتر | Admin only. |

### Taxonomies

- `pet_type` — `dog`, `cat`, `bird`, `rabbit`, `other` (seeded on activation, visible in REST).
- `pet_location` — hierarchical: provinces (parent) and main cities (child). Seeded on activation.

### Meta keys (`_pepepet_*`, registered in REST)

| Key | Type | Public | Used for |
|---|---|---|---|
| `sex` | `male` \| `female` | yes | card meta, filter `sex` |
| `age_months` | int | yes | card meta, filter `age` buckets |
| `size` | `small` \| `medium` \| `large` | yes | detail page |
| `breed` | text | yes | card/detail, archive search `q` |
| `gallery` | attachment ID array | yes | single gallery (first item = featured image) |
| `temperament`, `needs`, `ideal_home`, `reason` | text | yes | single pet sections |
| `health_notes` | text | yes | single pet, labelled as caretaker-provided info |
| `vaccinated`, `neutered` | `yes` \| `no` \| `unknown` | yes | detail chips/sections |
| `caretaker_name` | text | yes | shown next to the enquiry form |
| `contact_phone`, `contact_email` | text | **no** | private caretaker contact (admin only) |
| `_pepepet_demo`, `_pepepet_demo_media` | flag | no | QA seeding only |

Admin `pet` list columns show photo, type, location, status and demo flag. The edit screen has meta boxes for details, contact, gallery and status/admin actions with nonce + capability checks.

### Enquiry meta (`pepepet_enquiry`)

`_pepepet_enquiry_pet`, `_pepepet_enquiry_name`, `_pepepet_enquiry_phone`, `_pepepet_enquiry_email`, `_pepepet_enquiry_consent` (timestamp), `_pepepet_enquiry_sent` (0/1). The enquiry message is stored as `post_content`.

## Archive queries (theme expects these URL args)

| Arg | Values | Behaviour |
|---|---|---|
| `pet_type` | `pet_type` term slug | `tax_query` on `pet_type` |
| `pet_location` | `pet_location` term slug | `tax_query`, includes child cities of a province |
| `sex` | `male` \| `female` | meta query on `_pepepet_sex` |
| `age` | `under-6` \| `6-12` \| `1-3` \| `3-8` \| `over-8` | meta query `BETWEEN` on `_pepepet_age_months` |
| `q` | text | `post_title`, `post_content` and `_pepepet_breed` (LIKE) |
| `sort` | `newest` (default) \| `updated` | `date` or `modified` DESC |
| `paged` | int | pagination, 12 per page |

Applied in `pepepet_core_pre_get_posts()` to the main query on the `pet` archive; only `publish` listings are included. Pagination links are built by `pepepet_core_pagination()` via `pepepet_core_archive_url()`, which keeps active filters.

## Forms and redirects

### Enquiry form (`pepepet/pet-enquiry` block)

- Post to `admin-post.php`, action `pepepet_enquiry` (both `admin_post_` and `admin_post_nopriv_` hooked).
- Fields: `pepepet_pet_id`, `pepepet_enquiry_nonce` (`pepepet_enquiry_{pet_id}`), `pepepet_form_time`, honeypot `pepepet_website`, `pepepet_enq_name`, `pepepet_enq_phone`, `pepepet_enq_message`, `pepepet_enq_consent`.
- On success: redirect to `{pet-url}?pepepet_enquiry=success#pet-enquiry`.
- On error: redirect to `?pepepet_enquiry=error&pepepet_reason={fields|phone|consent|too_fast|rate_limit|security|invalid_pet|server}#pet-enquiry`. Typed values are stored in a 5-minute transient keyed by IP + pet ID and restored once on the error page.
- Rate limit: 5 accepted requests per IP per hour. Email goes to the listing author (or admin email). `wp_mail()` failure is recorded in `_pepepet_enquiry_sent`, the enquiry is still stored.

### Submission form (`pepepet/submit-listing` block)

- Posts to the same page; handled on `template_redirect` by `pepepet_core_handle_submission()`.
- Fields: `pepepet_submit_listing`, `pepepet_submission_nonce` (`pepepet_submit_listing`), `pepepet_form_time` (min. 3 s), honeypot `pepepet_website`; `pp_name`, `pp_type`, `pp_breed`, `pp_sex`, `pp_age`, `pp_size`, `pp_vaccinated`, `pp_neutered`, `pp_story`, `pp_temperament`, `pp_needs`, `pp_ideal_home`, `pp_reason`, `pp_health_notes`, `pp_photos[]`, `pp_location`, `pp_caretaker_name`, `pp_phone`, `pp_email`, `pp_consent`.
- No-JS: all fieldsets are shown as one long form. With JS (`form-steps.js`) the form becomes 4 steps with a review preview.
- On error: page renders with an error summary, `aria-invalid` fields, per-field messages and preserved values (`$GLOBALS['pepepet_submission']`).
- On success: creates a `pending` pet (author = current user, 0 for guests), stores meta, uploads validated photos (jpg/png/webp, size/count limits) to the gallery, rate-limits 5 per IP per hour, then redirects to `?pepepet_submitted=pending#submit-result`.
- Validation errors and upload failures are shown inline; uploaded files are checked by `pepepet_core_validate_submission_photos()` before any post is created.

## Dynamic blocks (plugin)

`pepepet/pet-search`, `pet-categories`, `pet-card`, `pet-card-meta`, `pet-status`, `pet-gallery`, `pet-details`, `pet-enquiry`, `pet-archive`, `pet-meta`, `pet-related`, `related-posts`, `breadcrumbs`, `submit-listing`.
Editor previews are rendered server-side through `render.php`; the editor placeholder script is `assets/blocks-editor.js`.

## Filters and extension points

| Hook | Type | Purpose |
|---|---|---|
| `pepepet_shop_url` | filter | URL used by theme shop links (default `https://pepepet.ir`). |
| `pepepet_core_date` | filter | Override formatted Jalali date strings. |
| `pepepet_core_age_ranges` / `pepepet_core_age_bucket_months` | functions | Age bucket definitions used by filters and submission; change both together if you edit buckets. |

`pepepet_core_date()` (helper) formats timestamps as Jalali dates with Persian digits, e.g. `۱ دی ۱۴۰۳`.
The plugin also filters `get_the_date`, `get_the_modified_date` (display formats only, machine formats such as `c` untouched) and `render_block_core/post-date` so core date blocks show Jalali dates on the front end while keeping the ISO `datetime` attribute.

## Theme templates and parts

- Templates: `front-page`, `home`, `index`, `archive`, `archive-pet`, `single`, `single-pet`, `page`, `search`, `404`, `submit-listing`.
- Parts: `header`, `footer`.
- Patterns (category `pepepet-home`, `pepepet-pages`): `hero-home`, `pet-category-grid`, `trust-strip`, `pet-listing-grid`, `mission-panel`, `steps`, `editorial-grid`, `final-cta`, `safety-note`, `shop-hint`, `page-about`, `page-how-it-works`, `page-faq`, `page-safety`, `page-contact`, `page-privacy`, `page-terms`, `page-submit-listing`.
- Page templates reference `page-*` patterns via `<!-- wp:pattern {"slug":"pepepet/page-x"} /-->` in the page content.

## Front-end scripts (theme, no jQuery)

- `navigation.js` — progressive-enhancement flag and closing the core navigation overlay after in-page anchor clicks. Focus trap, Escape and focus return are handled by the core Navigation block.
- `filters.js` — mobile filter sheet (fixed panel, backdrop, body scroll lock, focus move/trap/return, Escape close, `aria-expanded`), sort auto-submit.
- `gallery.js` — scroll-snap gallery previous/next buttons, arrow-key support on the track, live counter.
- `form-steps.js` — multi-step submission form, step validation with native `checkValidity()`, focus management, review preview.

## Assets

- Self-hosted Vazirmatn Variable font + `OFL.txt` under `assets/fonts/`.
- Lucide SVG icons under `assets/icons/` (inline via `pepepet_icon()` / `pepepet_core_icon()`).
- Hero and mission photos were generated for this project into `assets/images/` (`hero-pets.jpg`, `mission-pets.jpg`); demo pet photos are crops in `tools/qa-fixtures/`.
