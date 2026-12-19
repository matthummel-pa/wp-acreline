<p align="center">
  <a href="https://acreline.matthummel.com/"><img src="docs/assets/readme/banner.svg" alt="Acreline — WordPress theme for real estate agents. Sage 11, Acorn, Blade, Tailwind CSS v4, Vite, PHP 8.3, WordPress 6.6+." width="1100" /></a>
</p>

<p align="center">
  <a href="https://github.com/matthummel-pa/wp-acreline/actions/workflows/main.yml"><img src="https://github.com/matthummel-pa/wp-acreline/actions/workflows/main.yml/badge.svg" alt="Build and lint" /></a>
  <a href="https://github.com/matthummel-pa/wp-acreline/actions/workflows/deploy.yml"><img src="https://github.com/matthummel-pa/wp-acreline/actions/workflows/deploy.yml/badge.svg" alt="Theme zip" /></a>
  <a href="https://github.com/matthummel-pa/wp-acreline/releases/tag/theme-latest"><img src="https://img.shields.io/badge/release-theme--latest-1f6b4a" alt="theme-latest release" /></a>
  <a href="CHANGELOG.md"><img src="https://img.shields.io/badge/version-1.6.0-155539" alt="Version 1.6.0" /></a>
  <img src="https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white" alt="PHP 8.3+" />
  <img src="https://img.shields.io/badge/WordPress-6.6%2B-21759B?logo=wordpress&logoColor=white" alt="WordPress 6.6+" />
  <img src="https://img.shields.io/badge/Sage-11-525DDC" alt="Sage 11" />
  <a href="LICENSE.md"><img src="https://img.shields.io/badge/license-GPLv2%2B-3c763d" alt="GPLv2 or later" /></a>
</p>

# Acreline

**Acreline** is a WordPress theme for **solo real estate agents and small teams**: featured homes, agent bios, and showing requests on Gutenberg marketing pages that the office edits itself. It ships listings, agents, and bookings as proper post types, a five-step setup wizard, three color styles (eight with Pro), and one-click updates — with **no page builder, no ACF, and no IDX subscription** required on day one.

Screenshots from the live concept demo at [acreline.matthummel.com](https://acreline.matthummel.com/). Sample listings, agents, and phones are fiction. Captured 19 Dec 2026 (1.6.0). The 1280 × 800 shop-page set is in [`docs/marketplace/screenshots/shop/`](docs/marketplace/screenshots/shop/).

| Home | Listings |
| --- | --- |
| [![Home: hero search, sample listings, and a showing request](docs/marketplace/screenshots/live/01-homepage.webp)](docs/marketplace/screenshots/live/01-homepage.webp) | [![Listings grid with type, price, acreage, and area filters](docs/marketplace/screenshots/live/02-listings.webp)](docs/marketplace/screenshots/live/02-listings.webp) |
| **Listing** | **Agents** |
| [![Listing detail with price, open house, and the listing agent](docs/marketplace/screenshots/live/03-listing.webp)](docs/marketplace/screenshots/live/03-listing.webp) | [![Agents page with sample team profiles](docs/marketplace/screenshots/live/04-agents.webp)](docs/marketplace/screenshots/live/04-agents.webp) |
| **Book a showing** | **Contact** |
| [![Showing request form](docs/marketplace/screenshots/live/05-book.webp)](docs/marketplace/screenshots/live/05-book.webp) | [![Contact the office](docs/marketplace/screenshots/live/06-contact.webp)](docs/marketplace/screenshots/live/06-contact.webp) |
| **Areas** | **Guide** |
| [![Neighborhood pages for the sample areas](docs/marketplace/screenshots/live/07-areas.webp)](docs/marketplace/screenshots/live/07-areas.webp) | [![Buyer guide page](docs/marketplace/screenshots/live/08-guide.webp)](docs/marketplace/screenshots/live/08-guide.webp) |
| **Blog** | |
| [![Blog for agent notes](docs/marketplace/screenshots/live/09-blog.webp)](docs/marketplace/screenshots/live/09-blog.webp) | |

This README is for three readers: **buyers** evaluating the theme, **developers** who will extend or review it, and **hiring managers** who want to see how I take a WordPress product from an empty scaffold to a marketplace-ready release.

| | |
| --- | --- |
| **Live demo** | [acreline.matthummel.com](https://acreline.matthummel.com/) — fiction-only sample data (`555` phones, `@acreline-concept.test` emails) |
| **Project page** | [matthummel.com/projects/acreline](https://matthummel.com/projects/acreline/) · [support hub](https://matthummel.com/support/acreline/) · [issues](https://github.com/matthummel-pa/wp-acreline/issues) |
| **Stack** | Sage 11 · Acorn 6 · Blade · Tailwind CSS v4 · Vite 8 · PHP 8.3+ · WordPress 6.6+ (tested to 7.2) |
| **Size** | 14 PHP modules + 3 Pro modules (~16k lines in `app/`) · 42 Blade templates · 33 registered block types · ~5.6k lines of CSS · 39 Customizer + 78 Theme Settings fields |
| **History** | 234 commits on 22 working days · 37 releases (1.0.0 → 1.6.0, Aug 28 → Dec 2026) |
| **Quality gates** | Pint · WordPress Coding Standards on changed lines (`wp-review`) · PHPStan level 5 · Vite build on Node 20/22 · Pint on PHP 8.3/8.4/8.5 · `theme.json` validation |
| **Ships as** | `acreline.zip` (compiled assets + production vendor), optional `acreline-child.zip` and `acreline-core.zip`, HTML buyer docs |
| **License** | [GPLv2 or later](LICENSE.md) · Sage and Acorn remain MIT |

Earlier marketplace captures, including phone screens, stay in [`docs/marketplace/screenshots/`](docs/marketplace/screenshots/).

## Contents

- [Why Acreline](#why-acreline)
- [Features](#features)
- [Architecture](#architecture)
- [How it was built](#how-it-was-built)
- [Engineering practices](#engineering-practices)
- [What I learned](#what-i-learned)
- [Install (buyers)](#install-buyers)
- [Develop (this repo)](#develop-this-repo)
- [Release and updates](#release-and-updates)
- [Repository map](#repository-map)
- [Documentation](#documentation)
- [Related repositories](#related-repositories)
- [License and credits](#license-and-credits)

## Why Acreline

Houzez, RealHomes, and WPResidence are built as listing portals: page builder, ACF Pro, an IDX subscription, and a settings panel the size of a CRM. Most agents need a site that shows their homes, their face, and a way to book a showing — and that their office can edit on a Tuesday.

| Decision | What it means for the buyer |
| --- | --- |
| **Core Gutenberg only** | Every marketing page is server-rendered blocks. The editor preview is the live page. No builder license to renew. |
| **Listings, agents, bookings are post types** | Real data with real fields (MLS, HOA, flood zone, open house, virtual tour; agent stats, designations; booking pipeline). Switch themes and **Acreline Core** keeps it all. |
| **Everything a buyer changes is a setting** | Identity, compliance text, colors, typography, top bar, header behavior — Customizer and **Appearance → Theme Settings**. Zero code for brand changes. |
| **Zero-plugin footprint** | Mortgage calculator, listing compare, saved listings, market snapshot, native SEO tags, contact and booking forms — all in the theme. SEO yields automatically to Yoast / Rank Math / SEOPress / AIOSEO when present. |
| **Honest demo** | Fiction-only data, labelled as such. Not a live MLS, not a licensed brokerage. Marketplace reviewers and buyers see exactly what they get. |
| **Self-hosted fonts** | Three Customizer fonts (ten with Pro) ship as `.woff2` — no Google Fonts requests, faster first paint, no visitor IPs leaving the site. |

## Features

<details open>
<summary><strong>Listings, agents, and showings</strong></summary>

- **Listing** post type: type, price, beds, baths, sqft, acres, township, MLS, status; utilities, HOA, school district, flood zone; open house date/time; virtual and video tour; floor plan; green/eco and smart-home chips; outbuildings, tillable and pasture acres.
- **Agent** post type: photo, bio, performance stats (homes sold, volume, average DOM, list-to-sale, reviews), designations, social links, intro video, calendar URL, awards, team.
- **Booking** post type: showing type, date, time, assigned agent, client contact, buyer type, attendees, communication preference; pipeline Requested → Confirmed → Completed.
- **Listing grid** with type / price / area / status filters, grid and map views. **Compare** up to three listings. **Saved listings** drawer (localStorage). **Recently viewed** chips. **Nearby listings** by township, server-rendered.
- **Sticky CTA bar**, **share and print** (Web Share API + print flyer), **mortgage calculator**, `[acreline_market_snapshot]` shortcode.
- Native WordPress media picker on every image field.
</details>

<details open>
<summary><strong>32 server-rendered Gutenberg blocks</strong></summary>

Home Hero (Ken Burns photo, mobile tilt), Page Hero, Intent Cards, Featured Listings Spotlight, Booking Form Section, Market Stats, How It Works, Agent Tools, Area Grid, Region Coverage, Pricing Plans, Logo Strip, Newsletter, CTA Band, Intro Section, Listing Grid, Tools Section, Compare Table, Checklist, FAQ List, Reviews, Contact Form, Office Info, Trust Strip, Agent List, Topic Cards, Post Grid, SEO Content, plus page-section wrappers — all registered in [`app/blocks.php`](app/blocks.php) with editor assets in `resources/js/blocks/`.

- **Block Generator** (Pro, Tools → Block Generator): compose a custom block from fields without writing PHP.
- **Migrate to Blocks**: converts legacy page copy into block layouts.
- **Eight pages pre-built on install** (Home, Listings, Areas, Guide, Agents, Contact, Book a showing, Blog) from block patterns.
</details>

<details open>
<summary><strong>Customizer, Theme Settings, and the setup wizard</strong></summary>

- **Appearance → Theme Settings** — one page for office setup, feature toggles (listings, agents, bookings, market, labels, general), and support. Support has an overview, the owner guides, and a system report. Pro adds the Theme Desk ticket form.
- **Customizer**: Identity (name, tagline, phone, email, address, hours, header CTA, footer blurb, demo banner), Compliance (brokerage legal name, licenses, Fair Housing, MLS/IDX slots, privacy/terms, form consent), Colors (Forest · Navy · Charcoal free; Clay · Burgundy · Harvest · Lake · Orchard with Pro; plus pickers), Header (sticky, height, hero motion), Top Bar, Typography (3 fonts free, 10 with Pro, 14–20 px base), Social, GitHub token.
- **Top bar** (desktop; items fold into the mobile drawer): social, announcement badge, phone/email/address/hours, CTA pill, dismiss, four color styles.
</details>

<details open>
<summary><strong>Accessibility, SEO, performance</strong></summary>

- WCAG 2.2 AA target: contrast-checked color styles, 44 px targets, visible focus, skip link, semantic landmarks, reduced-motion respected by the hero animation and tilt.
- Native SEO: document title, meta description, canonical, Open Graph, Twitter cards, `BreadcrumbList` JSON-LD; steps aside when an SEO plugin is active.
- Server-rendered pages, hashed Vite assets, responsive hero crops (portrait on phones), self-hosted fonts, no third-party scripts.
</details>

<details open>
<summary><strong>Operations</strong></summary>

- **Free and Pro**: Freemius builds the free download from this repo by stripping `app/pro__premium_only/` ([docs/FREEMIUS.md](docs/FREEMIUS.md)). Pro plans: 1 site, 5 sites, unlimited, yearly. The account screen is under Appearance. An expired license stops updates and support only. Live demo: [acreline.matthummel.com](https://acreline.matthummel.com/).
- **Author / demo updates**: Appearance → Update Theme installs the `theme-latest` GitHub Release zip with a read-only PAT (Customizer → GitHub or `KS_GITHUB_TOKEN`). That screen hides when Freemius is on. Content and settings are untouched.
- **Demo seed** (Tools → Seed Acreline demo) and `bin/seed-cpts.php` for local data.
- **Packs**: `bin/build-theme-zip.sh`, `bin/build-install-pack.sh`, `bin/build-marketplace-pack.sh` produce the WordPress zip, a regular-host install pack, and the ThemeForest-style pack with HTML docs.
</details>

## Architecture

<p align="center"><img src="docs/assets/readme/architecture.svg" alt="Architecture diagram: request lane (WordPress → Acorn → app modules → Blade → Vite), content lane (listing/agent/booking post types; Customizer, Theme Settings, wizard), buyer-tools lane (Block Generator, calculators, native SEO), ship lane (PR → Actions → theme-latest → Update Theme → demo site)" width="1100" /></p>

**Request.** WordPress resolves the template; `functions.php` boots Acorn and loads the `app/*.php` modules (one concern each: post types, blocks, Block Generator, Customizer, Theme Settings, wizard, support page, demo content, updater, filters, marketplace chrome). Blade views render with `{{ }}` escaping; blocks render server-side so the editor preview matches the page; Vite's manifest maps hashed CSS/JS.

**Content.** Listings, agents, and bookings are post types with meta boxes and a native media picker. The optional **Acreline Core** plugin registers the same types so content survives a theme switch. Everything a buyer changes lives in the Customizer or Theme Settings; demo content is seeded behind a version flag and never overwrites edits.

**Buyer tools.** Calculators, compare, saved listings, and the market snapshot are small JS modules and shortcodes — no external APIs, no accounts. SEO tags are native and defer to a plugin when one is active.

**Ship.** Pull requests run Pint, `wp-review` (WordPress Coding Standards on changed lines), the Vite build on Node 20 and 22, Pint on PHP 8.3–8.5, and `theme.json` validation. Merging to `main` builds `acreline.zip` and the install pack and publishes Release `theme-latest`. A version tag runs `release-freemius.yml` (GitHub Release plus a pending Freemius upload). Buyer sites update from wp-admin.

Design tokens: Forest ink `#141210`, paper `#f5f4f1`, accent `#1f6b4a` (hover `#155539`) — see [`BRAND.md`](BRAND.md). Marks: `public/images/brand/acreline-mark.svg` and `acreline-lockup.svg`.

## How it was built

**Starting point.** The visual design began as a static concept, [`realtor-keystone-homes-and-land-theme`](https://github.com/matthummel-pa/realtor-keystone-homes-and-land-theme). On 2026-08-28 I ported it to a fresh Sage 11 scaffold and rebuilt every section as a server-rendered block. 1.0.0 was marketplace-ready: Customizer identity, menus, breadcrumbs with JSON-LD, the setup checklist, the Core plugin, child theme, pack script, `readme.txt`, and credits.

| Version | What landed |
| --- | --- |
| 1.0.x – 1.1 | Marketplace packaging, Core plugin, child theme, Envato-style pack, text domain, credits |
| 1.2.x – 1.3.x | Gutenberg blocks for every page, Block Generator and Migrate to Blocks, eight pre-built pages, setup wizard |
| 1.4.x | Listing data model (utilities, HOA, open house, tours, land fields), agent stats and designations, booking pipeline, compare / saved / recently viewed / nearby |
| 1.5.0 – 1.5.9 | Eight color styles, top bar, typography controls, compliance section, hero motion with reduced-motion support, Theme Settings tabs, Support page |
| 1.5.10 – 1.5.15 | Self-hosted fonts (no Google requests), sharp portrait hero crop on phones, footer widget contrast, booking REST hardening |
| 1.6.0 | Free + Pro on Freemius: Pro color styles, fonts, Block Generator and Theme Desk tickets behind one `acreline_is_pro()` gate; honest home schema; WordPress 7.2 |

**Working method.** Small PRs named after the change; every PR gets Pint, WPCS on changed lines, the matrix build, and a review before merge. After each release I audit the live demo (keyboard pass, contrast, Lighthouse) and the marketplace checklist (Theme Check, plugin-territory rules, no admin upsells). The `.claude/rules/*.md` files encode the project's non-negotiables — fiction-only data, WCAG 2.2, native SEO, marketplace rules — so AI-assisted edits stay inside them.

**AI as a pair.** Claude drafts first versions and runs audits; I review, run, and test every line that ships. The commit history is the record: 234 reviewable commits, not a generated dump.

## Engineering practices

| Practice | Here |
| --- | --- |
| **Server-rendered blocks** | `render_callback` for every block; what the editor shows is what visitors get. No block-only React islands. |
| **Content outlives the theme** | Post types mirrored in Acreline Core; demo seed behind a flag; nothing deletes buyer content. |
| **Escape late, sanitize early** | Blade `{{ }}`, `esc_url()` on links, `wp_unslash()` + `sanitize_*()` on every request value, nonce + capability on every write. |
| **Automated gates** | [`main.yml`](.github/workflows/main.yml): Node 20/22 build + `theme.json` check, Pint on PHP 8.3/8.4/8.5. [`wp-review.yml`](.github/workflows/wp-review.yml): WordPress Coding Standards on changed lines. PHPStan level 5 with WordPress stubs. |
| **Marketplace discipline** | `readme.txt`, `CREDITS.md`, GPL notices, `.pot` in `languages/`, Theme Check helpers in `app/marketplace.php`, buyer docs in `docs/marketplace/`. |
| **Accessible by default** | WCAG 2.2 AA rules in `.claude/rules/accessibility.md`; motion honors `prefers-reduced-motion`; 44 px targets; focus rings. |
| **Honest demo** | Fiction-only data, labelled banner, `555` numbers, `.test` emails — enforced by a project rule. |
| **Docs ship with code** | CHANGELOG entry per release; `DEVELOPMENT.md` for the repo, `SUPPORT.md` and HTML docs for buyers. |

## What I learned

1. **A theme for a niche is a data model first.** The listing, agent, and booking fields took longer than any layout — and they are what makes the theme useful rather than pretty.
2. **Put the content in a plugin, even when you ship a theme.** Buyers switch themes. Acreline Core exists so their listings do not vanish when they do.
3. **Server-rendered blocks remove a whole class of "it looked different in the editor" tickets.** One render path, one truth.
4. **Settings beat code for buyers, and settings need a front door.** The five-step wizard turned a 40-field Customizer into a ten-minute setup.
5. **Self-host the fonts.** Dropping Google Fonts was faster, private, and required for WordPress.org rules — all three for one change.
6. **Motion needs an off switch.** Ken Burns and device-tilt are delightful until someone with vestibular issues loads the page; both honor reduced motion and have toggles.
7. **Marketplace rules shape architecture.** "Plugin territory" (no CPTs in a theme) is why Core exists; "no admin upsells" is why the Support page is documentation, not marketing.
8. **Fiction-only data is a feature.** It keeps the demo honest, keeps reviewers calm, and avoids ever implying an MLS feed exists.
9. **Phones need their own hero crop.** A stretched landscape photo on a 390 px screen cost LCP and looked wrong; a portrait source and one download fixed both.
10. **Encode the rules you keep repeating.** The project rule files cut review churn more than any single refactor.

## Install (buyers)

1. Extract the outer `acreline-*.zip`. Do **not** upload the outer file.
2. **Appearance → Themes → Add New → Upload Theme** → choose the inner **`acreline.zip`** → Activate. Keep the folder named `acreline`.
3. **Appearance → Theme Settings → Office setup** — brand, colors, optional demo seed.
4. **Appearance → Customize → Identity** — phone, email, address, hours, header CTA, logo.
5. Optional: upload `acreline-child.zip` (CSS that survives updates) and `acreline-core.zip` (content that survives a theme switch).

Requirements: WordPress 6.6+, PHP 8.3+, Apache or Nginx. **No Composer or npm on the host** — the zip ships compiled assets and production vendor. Full walkthrough with screenshots: `Documentation/index.html` in the pack, or [docs/marketplace/](docs/marketplace/).

## Develop (this repo)

```bash
git clone https://github.com/matthummel-pa/wp-acreline.git acreline
cd acreline
composer install && npm install && npm run build

# WordPress Studio (Mac) or bin/setup-wp.sh (Linux / cloud) stands up a local site;
# the theme folder must be named `acreline` (Vite base).
wp theme activate acreline
wp acorn view:clear
```

| Command | Purpose |
| --- | --- |
| `npm run dev` / `npm run build` | Vite HMR / production build to `public/build/` |
| `vendor/bin/pint --test` | PHP style |
| `vendor/bin/phpstan analyse` | Static analysis (level 5) |
| `wp-review --base origin/main` | WordPress Coding Standards on changed lines |
| `bin/seed-cpts.php` | Local listings, agents, bookings |
| `bin/build-theme-zip.sh` | The `acreline.zip` a buyer uploads |
| `bin/build-marketplace-pack.sh` | Theme + child + Core + HTML docs pack |

Details: [`DEVELOPMENT.md`](DEVELOPMENT.md) (stack, file map, blocks, packaging, gotchas) · [`AGENTS.md`](AGENTS.md) (cloud setup, project rules).

## Release and updates

```text
PR merged to main
  └─ deploy.yml: composer --no-dev · npm run build · build-theme-zip.sh · build-install-pack.sh
       └─ GitHub Release "theme-latest" (acreline.zip + install pack)
            └─ Buyer site: Appearance → Update Theme → Install latest zip from GitHub
release.yml (manual): bump style.css, commit, tag vX.Y.Z
```

Updates never touch pages, posts, uploads, or settings.

Shop buyers, after the Freemius product id is filled in, update through Freemius. They do not need a GitHub token. Author and concept-demo installs keep [Appearance → Update Theme](docs/marketplace/buyer-guide.html) and a fine-grained PAT with **Contents: Read**. Sell links stay [matthummel.com/shop](https://matthummel.com/shop/) and [matthummel.com/product/acreline](https://matthummel.com/product/acreline/). Details: [`docs/FREEMIUS.md`](docs/FREEMIUS.md).

## Repository map

```text
app/                 post-types · blocks · block-generator · customizer · theme-settings · setup-wizard · theme-support · demo-content · theme-updater · github · filters · marketplace · setup · admin
resources/views/     Blade layouts, sections, partials, block views
resources/css/       app.css (@theme tokens) + editor.css
resources/js/        Front-end modules and blocks/ editor scripts
plugins/acreline-core/   Companion plugin: listings, agents, bookings
child-theme/         Starter child theme
bin/                 build-theme-zip · build-install-pack · build-marketplace-pack · build-fonts · seed-cpts · setup-wp
docs/marketplace/    Buyer docs hub, guide, compliance checklist, screenshots
docs/assets/readme/  README graphics · docs/archive/ previous READMEs
.github/workflows/   main.yml · wp-review.yml · deploy.yml · release.yml
```

## Documentation

| File | Purpose |
| --- | --- |
| [`SUPPORT.md`](SUPPORT.md) | Support channels, what the theme does not do, security |
| [`docs/FREEMIUS.md`](docs/FREEMIUS.md) | Where to paste the Freemius product id and public key, license menu, updater |
| [`DEVELOPMENT.md`](DEVELOPMENT.md) | Local setup, build, file locations, blocks, packaging, deploy |
| [`CHANGELOG.md`](CHANGELOG.md) | Version history |
| [`BRAND.md`](BRAND.md) | Palette and marks |
| [`docs/marketplace/`](docs/marketplace/) | Buyer docs hub (`index.html`), buyer guide, compliance checklist, screenshots |
| [`readme.txt`](readme.txt) · [`CREDITS.md`](CREDITS.md) · [`LICENSE.md`](LICENSE.md) | Marketplace parser file, third-party credits, GPL |
| [`docs/archive/`](docs/archive/) | Earlier versions of this README |

## Related repositories

| Repo | What it is |
| --- | --- |
| [matthummel-theme](https://github.com/matthummel-pa/matthummel-theme) | The site that sells and documents Acreline (project page, shop, support hub) |
| [wp-walkridge](https://github.com/matthummel-pa/wp-walkridge) | Sister theme for guided tours, same Sage 11 foundation, WooCommerce bookings |
| [wp-cobbleandcandle](https://github.com/matthummel-pa/wp-cobbleandcandle) | Block theme for restaurants, taverns, and inns |
| [realtor-keystone-homes-and-land-theme](https://github.com/matthummel-pa/realtor-keystone-homes-and-land-theme) | The static concept Acreline's design was ported from |
| [wp-dev-kit](https://github.com/matthummel-pa/wp-dev-kit) | `wp-review`, review checklist, and the agent rules used across repos |

## License and credits

GPLv2 or later — [`license.txt`](license.txt), [`LICENSE.md`](LICENSE.md). Third-party notices in [`CREDITS.md`](CREDITS.md). Sage and Acorn (Roots) remain MIT. Demo photographs and fonts are listed with their licenses in CREDITS.

Author: [Matt Hummel](https://matthummel.com/) · Live demo: [acreline.matthummel.com](https://acreline.matthummel.com/) · Open for WordPress work: [matthummel.com/hire](https://matthummel.com/hire/)
