# Changelog

## 1.6.4

Found by running 1.6.3 on a clean WordPress 7.2. Results: `docs/qa/wordpress-7.2.md`.

- **Media Library in the editor** — The block script loads as a classic script, so its minified top-level names were global. One of them, `_`, replaced Underscore, and the Media Library did not open from an Image block. The build now wraps that file in its own function.
- **Appearance menu** — Freemius takes over the menu item it is given until the site opts in, skips, or activates a license. That was `themes.php`, so Menus, Widgets, Customize and Theme Settings disappeared and their links returned 404. It now uses Theme Settings only.
- **Free zip** — `acreline-free.zip` from GitHub still said `is_premium`, so a free install opened on "enter your license key". The build script now switches it off, as Freemius does in its own free version.
- **Releases** — From this version, GitHub releases get only `acreline-free.zip` and the installer. Tagged releases add the demo bar. The repository is public, so the Pro zip and the install pack no longer go there. Files already attached to older releases and to `theme-latest` are not removed by the workflow. Pro installs are not offered a GitHub update; they update through Freemius. Free releases are tagged `free-vX.Y.Z`: the updater in 1.6.0 to 1.6.3 reads only `vX.Y.Z` tags, so it never offers the free edition to a Pro site. Sites on those versions that update from GitHub get no notice in Dashboard → Updates: upload the 1.6.4 zip once.
- **Demo content** — Seeding permanently deleted the pages with the slugs `hello-world` and `sample-page`, even after they had been edited. It now leaves edited ones alone and moves untouched ones to the Trash.
- **Blocks** — Registered with block API version 3. WordPress logs a deprecation notice for version 2.
- **Plain pages and search** — A page without a hero block shows its title. Plain pages and search results keep a side margin. The listing page no longer runs off a 320px screen.
- **Accessibility** — Contrast of step numbers, agent stats and the Featured badge. Link names match their visible text. The hidden listing bar can't take keyboard focus. The area comparison table scrolls by keyboard. Posts without an author no longer print an empty link.
- **404 page** — The copy no longer mentions demo content.
- **Tests** — `tests/browser/compat.mjs` checks the editor, the menu, layout and contrast on a throwaway site.

## 1.6.3

- **Acreline Installer** — Some hosts cap uploads at 2 or 8 MB, so Appearance → Themes → Upload Theme rejected the 16 MB theme zip. The new `plugins/acreline-installer` plugin (8 KB zip, `acreline-installer.zip` on each release) adds **Appearance → Install Acreline**: one button downloads `acreline-free.zip` from the latest GitHub release with WordPress's own `Theme_Upgrader`, server to server, so no upload limit applies. It checks for PHP 8.3+ and WordPress 6.6+ first, asks for FTP details on hosts without direct file access, and links to Activate when done. `bin/pack-installer.sh` builds it and `deploy.yml` attaches it to the numbered release and `theme-latest`.
- **Smaller theme zip** — `bin/build-theme-zip.sh` drops third-party test suites, fixtures, docs, `.git` folders and CI config from `vendor/` (licenses stay), checks that every file in the Composer classmap is still there, and zips at maximum compression. `screenshot.png` is a 256-colour PNG (1.06 MB → 365 kB, still 1200 × 900). The free zip goes from 16.2 MB to about 14 MB.

## 1.6.2

- **Freemius upload** — Freemius rejected the 1.6.1 zip ("The SDK integration snippet must be included in the functions.php file"). Its deployment scanner reads the `fs_dynamic_init()` array straight from `functions.php` and cannot resolve the `ACRELINE_FREEMIUS_ID` / `ACRELINE_FREEMIUS_PUBLIC_KEY` constants there, so the array now has the product id and public key written out. The constants still decide whether Freemius starts, so the concept demo stays unlicensed.

## 1.6.1

- **Freemius connected** — `functions.php` now carries the Acreline product id (`48939`), its public key, and the Pro plan id (`86437`). In 1.6.0 these were empty, so `acreline_fs()` stayed off and a zip delivered by Freemius had no license screen and no Freemius updates. The concept demo stays unlicensed because the demo-bar plugin defines an empty id first. The secret key is not in the repo.

## 1.6.0

- **Free and Pro** — Acreline ships in two versions through Freemius. The free version has every template, all 32 blocks, listings, agents, showing requests, the setup wizard, and three color styles (Forest, Navy, Charcoal) with custom accent, paper, and ink. **Acreline Pro** adds five more color styles, seven more fonts, Tools → Block Generator, and support tickets on Theme Settings. Pro code lives in `app/pro__premium_only/`; Freemius strips it to make the free version, and `bin/build-theme-zip.sh` now also writes `dist-theme/acreline-free.zip`. A Pro site that drops back to free keeps its pages; Pro colors and fonts fall back to Forest and Inter. See `docs/FREEMIUS.md`.
- **Free build** — Freemius only strips *files* whose names end in `__premium_only`; a folder with that suffix is not enough. `style.css` now lists `@fs_premium_only /app/pro__premium_only/`, so the Block Generator and ticket code are left out of the free zip Freemius builds. See [Freemius: software licensing](https://freemius.com/help/documentation/wordpress-sdk/integration/software-licensing/).
- **Home schema** — The home page printed `RealEstateAgent` JSON-LD with the concept demo's fixed 555 phone and Concept Way address on every site, and used `esc_js()` inside JSON (invalid `\'`). It now uses the brand, tagline, phone, email, and address from Customize → Identity, and adds the "(Concept Demo)" name only while demo chrome is on. All JSON-LD uses `wp_json_encode()` with `JSON_HEX_TAG`.
- **Block Generator** — Block titles and field labels with an apostrophe were saved with a backslash (`O\'Neil`). `$_POST` is now unslashed before sanitizing.
- **Code standards** — Request input is unslashed and sanitized in the setup wizard, listing links, demo pages, and showing rate limits. Temporary image files are removed with `wp_delete_file()`. Translator comments on strings with placeholders. The agent star row has `role="img"` so its label is read. `wp-review` reports 0 errors on the changed lines; Pint and PHPStan level 5 pass.
- **Buyer-safe defaults** — The concept banner, author credit and color switcher defaulted to on, so a buyer's fresh install looked like the demo. They now default to on only on the concept demo (`acreline_is_concept_demo()`: the demo-bar plugin is active or the site is acreline.matthummel.com; filter `acreline/is_concept_demo`). Saved choices are kept. Sample content no longer seeds itself on a buyer's first page view: use Tools → Seed Acreline demo or the setup wizard. The "import the demo" admin notice shows only on the Dashboard, Themes and Theme Settings screens until you seed or dismiss it.
- **Residential demo** — The 11 sample listings are now homes agents actually sell: a porch colonial, starter cottage, bungalow, townhome, two-story, craftsman (pending), modern, downtown condo, duplex, one building lot, and a sold contemporary. Reseeding trashes the old farm and acreage samples only when their sample MLS numbers (SC-1001 to SC-1011) still match, so edited or real listings are left alone. Agent bios drop the farm focus, and a placeholder video link that pointed at a music video now points at an example.com placeholder.
- **Local photos** — Sample photos are downloaded into the Media Library at seed time instead of hotlinked from Unsplash. Sites seeded before 1.6.0 move their photos over automatically, a few per admin page load, until none are left. With no photo, cards fall back to the bundled image, never a remote URL.
- **Solid header** — The sticky header was translucent with a blur when scrolled, so page text showed through it. It is solid paper (`#fffcf7`) now.
- **Smaller CSS** — Tailwind's `theme(static)` (which keeps every theme variable) moved to a build-only `resources/css/theme-json.css` that feeds `theme.json`. The front-end stylesheet drops from 222.5 kB (39.0 kB gzip) to 207.6 kB (34.8 kB gzip). `theme.json` is unchanged.
- **Code standards** — A full-repo `phpcs` run (WordPress Coding Standards) went from 332 errors to 0 errors and 0 warnings. Block renders escape late, SVG icons go through `ks_kses_svg()`, request input is unslashed and sanitized, and each remaining `phpcs:ignore` says why.
- **Acreline Core 1.0.2** — Functions use the plugin's own prefix (`acreline_core_register_post_types()`, `acreline_core_create_booking_request()`); the old `keystone_core_` names still work and log a deprecation notice. Stored keys (`ks_` meta and options, the `keystone/v1` route, the `listing` / `agent` / `booking` post types) are unchanged so existing sites keep their content. Core, the demo bar and the child theme are tested up to WordPress 7.2.
- **Free download** — The `theme-latest` release now carries `acreline-free.zip` too, for the shop's "Download free" button.
- **Update notices** — Each new theme Version now gets its own GitHub release (`v1.6.0`, `v1.6.1`, …) built by `deploy.yml` when `main` changes; a push that keeps the same Version only refreshes `theme-latest`. Sites that update from GitHub (not Freemius) see the new version under Dashboard → Updates and can turn on auto-updates for the theme. The check is cached for six hours. Appearance → Update Theme still installs `theme-latest` on demand.
- **WordPress 7.2** — Tested up to 7.2 (released 8 Dec 2026) on PHP 8.3 with `WP_DEBUG` on, in Free and Pro mode. `readme.txt` tags now match `style.css`.
- **Admin copy** — Remaining "Acreline Settings" and "Acreline Support" labels (Customizer, setup wizard, docs, demo guide) now say Appearance → Theme Settings.
- **Docs** — README, `SUPPORT.md`, buyer docs, and the support/changelog pages updated for Free and Pro. README and shop screenshots recaptured from the live demo (`docs/marketplace/screenshots/live/` and `shop/`).
- **Tooling** — Claude Code is the only agent setup. `.cursor/` is gone and `.claude/` is the one place for rules and skills.

## 1.5.15

- **Form contrast** — The email and select fields on the dark listing-alert panel showed charcoal text on a dark green field (1.36:1, flagged by axe-core and the PageSpeed accessibility audit). The general field lock sets its colour with `!important`, so the panel override now does too. Text in those fields is white on `#243028` again. They stay dark when focused, so typed text is readable too.
- **Bookings stay private** — Showing requests (`booking` post type) had `show_in_rest` on, so anyone could list published bookings, with the visitor's name, the listing and the showing time in the title, at `/wp-json/wp/v2/booking`. Bookings are edited in classic metaboxes, so the REST API is now off for them, in the theme and in Acreline Core (1.0.1). The theme also filters `register_post_type_args`, so updating the theme alone closes the route on sites still running Core 1.0.0; update Core to 1.0.1 too. The `keystone/v1/bookings` form endpoint is unchanged.

## 1.5.14

- **Support tickets** — Create a ticket uses [Theme Desk](https://github.com/matthummel-pa/wp-theme-desk), the public desk shared with other themes. Choose a type and how urgent it is, add the page, and choose the system report and a copy to your WordPress email. Each ticket gets a reference (AL-…), is saved on the site, and can be sent again if mail fails. Tickets go to matt@matthummel.com. The screen also shows the latest changelog and the support note. Older tickets are removed after 12 months. Privacy export and erase include them.

## 1.5.13

- **Support** — Tickets and the support mailto go to matt@matthummel.com.

## 1.5.12

- **Theme Settings** — Office setup, feature toggles, and support are one screen under Appearance → Theme Settings. The left menu matches Cobble’s groups. Support includes the overview, a ticket to hello@matthummel.com, a system report, and the owner guides from the docs repository. Old Acreline Support and Acreline Setup links open the same page.

## 1.5.11

- **Shop** — Freemius licensing and updates, wired the same way as Cobble & Candle. Product id, public key, and plan ids are empty until they are pasted in, so the theme does not ask for a license yet. Plans match Cobble: 1 site $59.99, 5 sites $99.99, unlimited $199.99, yearly. See `docs/FREEMIUS.md`.
- **Demo** — Purchase bar plugin (`plugins/acreline-demo-bar`) for https://acreline.matthummel.com/ only. “Get this theme” goes to the existing shop product page. It is not in the buyer zip.
- **Updates** — Buyer installs that have Freemius configured hide Appearance → Update Theme and the Customizer GitHub token. Author and concept-demo installs still pull `theme-latest`.
- **Demo banner** — The fiction-only note names sample listings, 555 phones, and `@acreline-concept.test` emails.

## 1.5.10

- **Fonts** — All 10 Customizer fonts ship with the theme (latin + latin-ext `.woff2`). No requests to Google Fonts: faster first paint, no visitor IPs sent to Google, and in line with WordPress.org theme rules.
- **Home** — The hero photo is sharp on phones. Small screens get a portrait crop instead of a stretched landscape file, and the photo downloads once instead of twice.
- **Footer** — Block-widget headings (the default "Archives" / "Categories") are readable on the dark footer. They printed dark-on-dark before.

## 1.5.9

- **Settings** — Listing, agent, booking, and display toggles in Appearance → Acreline Settings default **on**. The public site now shows those extras: card badges, price/sqft, DOM, MLS, agent stats/social/calendar, booking extra fields, and a sample market snapshot. Buyers switch off what they do not want.
- **Home** — The Colors chip sits bottom-right (above the chat button) with palette dots so it is no longer hidden behind the sticky header.
- **UI** — Featured, status, specialty, and review pills use ink-on-paper or ink-on-white so labels stay readable. Homepage Pulse market stats no longer inherit white type from the snapshot block.
- **Copy** — Page-hero titles decode Gutenberg `em` markup instead of printing `u003cemu003e` on Agents and similar pages.
- **Docs** — README and marketplace screenshots recaptured as content areas (listings grid, agent cards, showing form, areas) plus mobile views.

## 1.5.8

- **Header** — The Vite bundle no longer binds a second hamburger click. The undelayed header script owns the menu and stops other click handlers, so the first tap stays open instead of opening then closing.
- **Home** — `.reveal` sections stay opaque even after theme JS runs. Compiled CSS used to hide them at `opacity: 0` until IntersectionObserver added `.in-view`, which blanked the homepage under the hero on iOS.

## 1.5.7

- **Home** — Sections under the hero stay visible if Vite or LiteSpeed never run. `.reveal` used to start at `opacity: 0` until JS added `.in-view`, so a failed module left a blank page under the fold.
- **Header** — Hamburger binds in an undelayed script in the header, so the mobile menu opens on the first tap even when the Vite file is delayed or is a stub `import`.

## 1.5.6

- **Front end** — Hostinger LiteSpeed was delaying `window.ACRELINE` until the first tap. That swallowed the hamburger / listing-card click and left map pins talking to fallback sample IDs. The config script now prints before Vite and opts out of JS delay.

## 1.5.5

- **Editor** — The block-editor color picker works again. Tailwind v4 had dumped 288 `oklch()` swatches into `theme.json` and turned off custom hex, so Gutenberg could not apply a color. The palette is now the eight Acreline hex styles plus paper, ink, and white, and the custom picker is on.

## 1.5.4

- **Accessibility** — Contrast pass on themed chrome: muted notes (`--ink-faint`), top-bar chips and CTA, primary buttons, footer / Equal Housing copy, and newsletter fine print. Token generation floors text to WCAG AA (4.5:1) and UI chrome to 3:1 so Forest, Harvest, Charcoal, Clay, Orchard, Navy, and custom pale accents stay readable. Not a “fully AA certified” claim.

## 1.5.3

- **Header** — The top bar defaults to Accent so it tracks the active color style (Forest green, Harvest gold, Orchard purple, Clay rust). Sites that already saved Dark, Light, or Custom keep that choice.
- **Header** — Identity color tokens now load after the compiled stylesheet, so the bar (and CTA band) use the scheme instead of the ink fallback.

## 1.5.2

- **Home** — Newsletter / new-listings digest is a weekly-note band: cadence stamp, neighborhood chips, three listing teasers, and a raised email card with quiet concept fine print.
- **Block** — Inspector layouts (digest, split, centered, compact), band style, form card/flush, copy, CTA label, chips, teasers (featured listings or custom), benefits, and fine-print visibility. Color styles still theme the band.

## 1.5.1

- **Home** — Partner logo strip now shows fictional sample marks. Add, remove, or replace logos from the media library. Newsletter / market-note band redesigned (desktop + mobile) with layout and form variants; demo still does not email anyone.
- **Agents** — New Team Intro block under the hero: specialty desks, snapshot stats, and sellable office copy (buyers, sellers, commercial).
- **Blocks** — Marketing blocks share band, heading-level, spacing, and HTML-anchor controls. Inspector settings now apply on the front (spotlight, booking, stats, tools, checklists, compare, topics, posts). How-it-works steps and intro CTAs are editable.
- **Seed** — Force rebuild writes partner logos into the media library and refreshes Home / Agents stacks.

## 1.5.0

- **Home & Areas** — New Region Coverage block: split map + neighborhood cards, or a bento/grid layout. Neighborhoods, methods, and CTAs are editable in the block inspector. Section bands follow the active color scheme.
- **Blocks** — Pricing plans, logo strip, and a newsletter signup (demo form — nothing is emailed). Area Grid now supports photos, card styles, and a section CTA. How We Work steps are editable.
- **Copy** — Marketing pages, FAQs, and seller docs position Acreline as a WordPress theme for real estate agents (homes, listings, showings) — not a luxury portal kit and not a farms/land niche.
- **Compliance** — Brokerage legal name, optional licenses, Fair Housing statement, MLS/IDX disclaimer slots, privacy/terms URLs, and a consent checkbox on showing/contact forms. Fill what your state and board require — this is not legal advice. Checklist: `docs/marketplace/compliance.html`.
- **Seed** — Home, Areas, Agents, Listings, Guide, and Blog stacks include the new blocks. After you install the zip, run Tools → Migrate to Blocks → Force rebuild so existing pages pick them up.

## 1.4.7

- **Home** — The marketing CTA band follows the active color scheme (`ks_accent` / `ks_paper` / `ks_ink`). Text and buttons stay readable on that surface.
- **Header** — The desktop top bar follows the active color scheme. Custom top-bar colors still override.
- **Settings** — Appearance → Acreline Settings → General: pick the site color style (same eight styles as Customize → Colors) and optionally hide the front-end color chip. On by default for the concept demo.

## 1.4.6

- **Header** — The mobile-menu contact / social / “new listing” panel follows the active color scheme. Text and icons stay readable on that surface.

## 1.4.5

- **Header** — Primary menu, hamburger, and mobile drawer follow the active color scheme (`ks_accent` / `ks_paper` / `ks_ink`). Link, hover, and current colors stay readable on the header.

## 1.4.4

- **Settings** — Homepage hero motion (Ken Burns and mobile search tilt) is on Appearance → Acreline Settings → General. Values stay saved when you leave and return. Customize → Header stays in sync.
- **Top bar** — Desktop bar and the mobile-nav copy use the active color scheme (`ks_accent` / `ks_paper` / `ks_ink`). Text and icons auto-pick a readable pair when accent-on-paper would fail. Custom colors still override.

## 1.4.3

- **Homepage hero** — The hero photo slowly pans and zooms. Headlines, the dark overlay, and the listing search stay still so they stay readable. Visitors who prefer reduced motion see a still photo.
- **Listing search on phones** — Optional: the search panel can gently follow the phone’s tilt. Off by default (battery and privacy). Does nothing if the device has no motion sensors or the visitor declines access.
- **Customizer** — Appearance → Customize → Header: “Animate homepage hero image” (on) and “Tilt listing search on mobile” (off). The two checkboxes are independent.

## 1.4.2

- **Home** — `acreline/home-hero` always paints a full-bleed rural farmhouse photo behind the copy and search form (theme default Unsplash still already used on the featured listing). Ink veil keeps white type readable; Gutenberg image picker still replaces it.
- **Seed** — `wp ks seed` / Tools → Seed / force-rebuild write `imageUrl` on the home page so older installs without a hero attachment pick up the photo.

## 1.4.1

- **Content** — Marketing pages seed the full Gutenberg stacks that `BlockMigration` already defined: agent-list + reviews on Agents; market-stats, reviews, and FAQ on Listings; how-it-works + reviews on Guide; richer Blog (topic cards, post grid, reviews).
- **Block** — New editor-editable blocks for the former Blade-only sections: `acreline/trust-strip`, `acreline/checklist`, `acreline/prep-checklist`, `acreline/compare-table`, `acreline/topic-cards`, `acreline/post-grid`.
- **Block** — `acreline/agent-list` is now registered in the Gutenberg inserter (it already rendered in PHP).
- **Templates** — Guide, Areas, Contact, and Book output only `the_content()`. Blog (`home.blade.php`) renders the posts-page block content so seeded stacks are not stranded behind hardcoded Blade.
- **Seed** — `wp ks seed` / Tools → Seed Acreline demo force-rebuilds all eight marketing page stacks. Tools → Migrate to Blocks has a Force rebuild button; `wp ks rebuild-blocks` does the same from CLI.

## 1.4.0

- **Feature** — Top bar: a configurable slim bar above the header, desktop-only (hidden at < 900 px via CSS). Controls in Appearance → Customize → Top Bar: enable toggle, four color styles (Dark / Accent / Light / Custom), custom background + text colors, announcement badge + message + optional link, CTA pill button, show/hide toggles for phone, email, address, and hours (values pulled from Identity), social icon toggles (Facebook, Instagram, YouTube, LinkedIn, X), and an optional "Allow visitors to dismiss" mode (state stored in sessionStorage).
- **Feature** — Mobile nav fallback: when the top bar is enabled all of its active items (announcement, contact details, social icons, CTA) surface automatically at the foot of the mobile slide-out nav so no content is hidden from smaller screens.
- **Accessibility** — Top bar carries `role="complementary"` and `aria-label`; announcement slot uses `role="status"`; dismiss button has a descriptive `aria-label`; all interactive elements expose `:focus-visible` rings.
- **Accessibility** — Focus trap and `aria-live` announcements added to listing modal, saved-listings drawer, and compare modal for full keyboard navigation.
- **Accessibility** — Screen-reader announcer live region injected by `listings.js`; save and compare actions announce to assistive technology.
- **Accessibility** — `aria-label` on each save and compare button updates dynamically to include the listing title.
- **Responsive** — Listing detail grid stacks to one column on narrow phones (< 380 px); mortgage calc grid stacks below 480 px; compare table enforces horizontal scroll below 600 px; compare bar wraps at 480 px; saved drawer goes full-width below 360 px.
- **Content** — Seed listings updated with richer details: open house date/time, virtual tour URL, condition, garage type, basement, utilities (water/sewer/heating/cooling), HOA, school district, flood zone, green features, outbuildings, tillable/pasture acres.
- **Content** — Seed agents updated with performance stats (homes sold, volume, avg DOM, list-to-sale ratio, review count), social links, personal website, booking/calendar URL, bio video, certifications, awards, and agent photo URL.
- **Block** — New `acreline/agent-list` Gutenberg block renders the full agent grid on the Agents page with photo/avatar, name, job title, designations, specialties, and mini-stats.
- **Docs** — `README.md` completely rewritten: screenshot gallery, top bar feature, all major features documented, matthummel.com product page coexistence section.
- **Docs** — `readme.txt`, `CHANGELOG.md`, `docs/marketplace/themeforest-listing.md`, `docs/marketplace/changelog.html`, and `docs/marketplace/buyer-guide.html` all updated.

## 1.3.3

- **Admin** — Theme Settings page completely redesigned: tabbed navigation (Listings, Agents, Bookings, Market, Labels, General), iOS-style toggle switches, sticky save bar, unsaved-changes guard, and live Market snapshot preview
- **Admin** — New Theme Support page (Appearance → Acreline Support) with quick-start guide, feature reference cards, shortcode cheatsheet, FAQ accordion, and changelog
- **Feature** — Listing comparison modal: compare up to 3 listings side-by-side from the listings grid
- **Feature** — Persistent saved listings drawer: heart icon on every card saves to `localStorage`; floating button opens the slide-out panel
- **Feature** — Sticky CTA bar on single listing pages: price + "Book a showing" appears after hero scrolls out of view
- **Feature** — Share button with Web Share API (mobile) and URL clipboard-copy fallback
- **Feature** — Print-friendly property flyer layout (`window.print()` with clean print CSS)
- **Feature** — Recently viewed listings (up to 5 in `localStorage`) rendered as chips at the bottom of each listing page
- **Feature** — Nearby listings section on single listing pages: server-rendered, same township, no API required
- **Feature** — Market snapshot shortcode `[acreline_market_snapshot]` with Market tab in Theme Settings
- **Feature** — Built-in mortgage calculator on listing detail pages: editable rate, term, and down payment
- **Feature** — Media picker for all image URL inputs in listing and agent metaboxes (native WP media library)
- **Feature** — Rich listing fields: property details, utilities, HOA, land & farm, flood zone, school district, green/eco features, smart home feature chips
- **Feature** — Advanced agent profiles: stats grid, social links, certifications/designations, intro video link, calendar booking URL, mobile number
- **Content** — Updated seeded blog post "Acreline features" covering all new differentiating capabilities
- **Docs** — `README.md` updated with new feature summary and admin screenshots section
- **Docs** — `DEVELOPMENT.md` updated with new file locations and JS module descriptions

## 1.3.2

- **Accessibility** — mobile nav close button is now a full 44×44 px touch target (WCAG 2.2 Target Size)
- **Accessibility** — concept-badge raised to 44 px min-height; light-outline buttons show a white focus ring on dark hero backgrounds
- **Accessibility** — footer column headings (`Office`, `Hours`, `Explore`) demoted from `h2` to `h3` for a correct document outline
- **Accessibility** — `<main>` gets `tabindex="-1"` so keyboard skip links land and move focus correctly
- **Accessibility** — header phone link carries a full accessible name (`Call 555…`) when the number is visually hidden at tablet widths
- **Contrast** — form notes and booking time-slot legend raised from `--ink-faint` to `--ink-soft` for WCAG AA compliance
- **Contrast** — footer copyright text opacity raised from 45 % to 58 %; calculator label from 60 % to 78 %; testimonial location and average promoted to `--ink-soft`
- **Contrast** — hero search panel gets explicit `color-scheme: light` to prevent OS dark-mode from inverting field colours
- **i18n** — hardcoded English strings in single listing, single agent, blog post single, and footer templates wrapped in `__()`; listing image alt text now uses the listing title
- **Docs** — `SUPPORT.md` block-editor note corrected (Gutenberg is enabled for pages and posts)
- **Docs** — `DEVELOPMENT.md` CSS architecture table updated with `responsive-forms.css` and `form-contrast.css`

## 1.3.1

- Single blog posts no longer fatal: adjacent / related post data is passed as arrays, not invokable view variables

## 1.3.0

- **Setup wizard** under Appearance → Acreline Setup: Welcome → Identity → Colors → Demo → Done
- Saves brand, phone, email, hours, color style, and optional demo seed without leaving wp-admin
- Opens automatically after theme activation until you finish or skip (no upsells)

## 1.2.3

- Concept demo URL is https://acreline.matthummel.com/
- readme.txt and marketplace docs point at matthummel.com/projects/acreline/ and the 01–07 screenshot set

## 1.2.2

- GitHub repository, updater, support links, and Composer package name are `matthummel-pa/wp-acreline`

## 1.2.1

- Inner marketing pages (listings, areas, guide, agents, book, contact, blog) share a taller photo hero, brand pill, and two-column lead
- Areas use numbered cards; guide and agents use a five- and three-card topic grid instead of a wall of prose
- Stored Keystone Real Estate / Adams County page fields fall back to Acreline sample-market copy
- Empty CTA fields now pick up the page defaults (PHP `+` was keeping a blank title)
- Agent emails still on `@keystone-concept.test` rewrite to `@acreline-concept.test`

## 1.2.0

- Theme folder, text domain, and Appearance → Upload Theme zip are **acreline** (not keystone-homes)
- Child theme is `acreline-child`; companion plugin is **Acreline Core** (`acreline-core`)
- Sample office default and seed site name are Acreline; concept emails `@acreline-concept.test`
- Seller pack: `acreline-1.2.0.zip` → extract, then upload inner `acreline.zip`
- Copies Customizer settings from a previous `keystone-homes` install when you first activate Acreline

## 1.1.0

- Eight color styles (Forest, Clay, Navy, Burgundy, Harvest, Lake, Orchard, Charcoal) plus accent, paper, and ink
- Header: sticky/static and standard/compact
- Front-end color switcher on the concept demo (Customize → Colors for buyers)
- Sample page, FAQ, SEO, and listing copy is generic market language for store previews

## 1.0.2

- Theme Author and Author URI are Matt Hummel / https://matthummel.com/ for ThemeForest and WordPress.org
- Footer credit default, child theme, and Acreline Core plugin header match

## 1.0.1

- Theme Name is **Acreline** (what buyers see in Appearance → Themes)
- Admin: Appearance → Acreline Setup, Tools → Seed Acreline demo
- Sample office in the preview stays Acreline until Identity is changed
- Install folder and text domain stay `acreline`

## 1.0.0

- Marketplace packaging: Customizer identity, accent color, social URLs, removable footer credit
- WordPress Primary + Footer menus (concept slugs only as fallback)
- Breadcrumbs + BreadcrumbList JSON-LD
- Appearance → Acreline Setup checklist (no upsells)
- Acreline Core companion plugin for listings / agents / bookings
- Child theme starter and Envato-style pack script
- `readme.txt`, `CREDITS.md`, text domain `acreline`
- Footer copyright is the site name; author line is optional and `rel="nofollow"`
