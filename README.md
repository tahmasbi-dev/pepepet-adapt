# PepePet — Adoption Platform (WordPress Block Theme + Plugin)

Persian RTL, mobile-first adoption and rehoming site for **PepePet** (`pepepet.ir`).
The site shows pets ready for rehoming, lets people send an adoption request, and lets caretakers submit a listing for review.
Pet supplies live on the main shop at <https://pepepet.ir> (linked from the header, footer and contextual shop hints).

## What is in this repo

```text
docker-compose.yml            local WordPress + MySQL stack (project `pepepet-dev`, http://localhost:8080)
package.json                  Tailwind v4 CLI build for theme CSS
tools/
  wp                          WP-CLI wrapper that runs inside the WordPress container
  seed-qa.php                 imports demo pets, articles and demo media (clearly labelled demo data)
  remove-demo.php             removes all demo posts + demo media
  qa-fixtures/*.jpg           sample pet photos used by the seeder
  .cache/                     local QA screenshots (git-ignored)
design/                       design system, agent prompt and reference boards
specs/
  01-analysis.md              inputs and constraints
  02-architecture.md          architecture and build plan
  03-integration-note.md      content model, hooks, filters and external contracts
  04-qa-note.md               what was tested, and what was not
tasks/plan.md                 milestone checklist and decisions
wp-content/
  themes/pepepet/             the block theme (installable on its own)
  plugins/pepepet-core/       domain plugin: pet listings, requests, forms, blocks
```

## Local preview

Requirements: Docker Desktop and Node 20+ (for CSS builds only).

```bash
docker compose up -d            # WordPress on http://localhost:8080
```

The stack is already configured in the dev container: WordPress 7.2 (fa_IR), PHP 8.3, permalinks `/%postname%/`, theme `pepepet` and plugin `pepepet-core` active.
Dev admin (local only): `admin` / `pepepet-dev-pass`.

### Fresh stack from scratch

1. `docker compose up -d`, then open <http://localhost:8080> and finish the WordPress install (Persian, site title `PepePet`).
2. Appearance → Themes → activate **PepePet**. Plugins → activate **PepePet Core**.
3. Settings → Permalinks → choose *Post name* and save (flushes `/pets/` archive links).
4. Create the pages used by the header navigation: `adoption-guide`, `magazine`, `about`, `faq`, `safety`, `contact`, `privacy`, `terms`, `submit-listing`.
   - Set `home` page as the static front page and `magazine` as the posts page.
   - Set page template **Submit listing** on the `submit-listing` page.
   - Page content can use the patterns under category **PepePet pages** (`page-about`, `page-how-it-works`, `page-faq`, `page-safety`, `page-contact`, `page-privacy`, `page-terms`).
5. Optional demo data (see below).

### WP-CLI helper

```bash
docker exec pepepet-dev-wordpress-1 sh -c \
  'curl -sSL -o /tmp/wp-cli.phar https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar'   # once per fresh container
./tools/wp option get siteurl
```

### Demo data (optional)

```bash
docker exec pepepet-dev-wordpress-1 mkdir -p /tmp/qa
docker cp tools/qa-fixtures/. pepepet-dev-wordpress-1:/tmp/qa/
docker cp tools/seed-qa.php pepepet-dev-wordpress-1:/tmp/seed-qa.php
./tools/wp eval-file /tmp/seed-qa.php            # 16 demo pets (incl. 2 pending + 1 adopted), 4 demo articles
./tools/wp eval-file /tmp/remove-demo.php        # removes demo pets, articles and their media
```

Demo pets are flagged with `_pepepet_demo=1`. One published demo pet intentionally has no photo to exercise the fallback placeholder.
To remove demo data, copy `tools/remove-demo.php` into the container the same way first.

## CSS build

Source CSS is in `wp-content/themes/pepepet/assets/src/` (`tokens.css`, `base.css`, `components.css`, `pages.css`, `editor.css`).
The compiled files `assets/css/main.css` and `assets/css/editor.css` are committed.

```bash
npm install
npm run build          # build both stylesheets
npm run dev            # watch main.css
```

`theme.json` holds the palette, type scale, spacing, radii, shadows and layout sizes for the editor and global styles.

## Editing content

- **Homepage**: edit the page set as the front page, or the `front-page` template in the Site Editor (Design → Editor → Templates → Front page). Sections are patterns: hero, categories, trust strip, listing grid, mission, steps, editorial, final CTA.
- **Header / footer**: Site Editor → Patterns → All template parts → `Header` / `Footer`. Navigation links are custom links inside the Header part; the shop link points to `https://pepepet.ir`.
- **Pets**: WordPress admin → **آگهیها**. Each listing has meta boxes for animal info, health notes, caretaker info (phone never shown publicly), a media gallery picker and status controls.
- **Adoption requests**: WordPress admin → آگهیها → **درخواستهای سرپرستی** (private). Requests are also emailed to the listing author (or admin email if the listing has no author).
- **New listings from the public**: `/submit-listing/` creates a `pending` listing; review it in admin and publish, mark adopted, or reject.
- **Shop link**: default `https://pepepet.ir`. Override with the `pepepet_shop_url` filter or edit the links in the header, footer and the `shop-hint` pattern.

## Before going live

- Replace placeholder contact details on the Contact page (support email/phone are intentionally not invented).
- Review the Privacy and Terms pages with a legal advisor; they are starter drafts.
- Make sure transactional email works (install an SMTP plugin or configure the host mailer). Enquiries and submissions are stored in WordPress even when `wp_mail()` fails.
- Remove demo data and add real listings and articles.
- Change the development admin password.

## QA summary

See `specs/04-qa-note.md` for tested viewports, flows, tools and known gaps.
