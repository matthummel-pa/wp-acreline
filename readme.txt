=== Acreline ===
Contributors: matthummel
Requires at least: 6.6
Tested up to: 7.2
Requires PHP: 8.3
Stable tag: 1.6.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Tags: blog, custom-colors, custom-logo, custom-menu, featured-images, footer-widgets, sticky-post, theme-options, threaded-comments, translation-ready

WordPress theme for real estate agents — listings, showing requests, Gutenberg pages. Almost no plugins.

== Description ==

Acreline is a Sage 11 WordPress theme for solo agents and small teams: searchable listings, agent bios, and showing requests. Marketing pages use Gutenberg (32 custom blocks). Listings, agents, and bookings use classic metaboxes. IDX/MLS is optional later — featured homes first.

It is meant to set up with almost no plugins. The theme zip alone runs the office. You do not need Advanced Custom Fields, Elementor, or an IDX plugin. Buyers change brand, phone, and colors from the Customizer; marketing copy from the block editor; inventory from custom-field metaboxes.

The sample office in the preview is named Acreline — replace it under Customize → Identity. This is a concept theme. Sample phones are 555 numbers. Concept emails use @acreline-concept.test. It is not a live MLS, licensed brokerage, or booking system.

Live concept demo: https://acreline.matthummel.com/
Product / concept page: https://matthummel.com/projects/acreline/
House mark and wordmark (original SVG, GPLv2) ship in public/images/brand/. Support and ThemeForest docs: https://github.com/matthummel-pa/wp-acreline/blob/main/SUPPORT.md

= Features =

* Appearance → Theme Settings: office setup, feature toggles, and support (overview, guides, system report) on one screen
* Almost no plugins — theme zip is enough; optional Acreline Core and child theme
* Gutenberg block editor for pages and posts (32 custom dynamic blocks, no page builder or shortcodes)
* Classic metaboxes for listings, agents, and bookings (no ACF required)
* Rich listing fields: property details, utilities, HOA, flood zone, school district, green/eco features, smart home chips
* Built-in mortgage calculator on listing detail pages — no plugin or API required
* Listing comparison modal: compare up to 3 listings side-by-side
* Saved listings drawer: heart icon saves to localStorage; floating button opens the slide-out panel
* Sticky CTA bar on single listing pages (price + book) after hero scrolls out
* Share button with Web Share API and URL clipboard-copy fallback; print-friendly property flyer
* Recently viewed listings and nearby listings sections on listing detail pages
* Market snapshot shortcode [acreline_market_snapshot] — enter stats in Theme Settings, embed anywhere
* Advanced agent profiles: stats grid, social links, certifications, intro video, calendar booking URL
* Media picker for all image URL inputs (listing photos, floor plans, agent photos)
* Customizer identity: brand, phone, email, address, hours, header button, removable author credit
* Custom logo under Site Identity (replaces the Acreline house mark)
* Three color styles (Forest, Navy, Charcoal) plus your own accent, paper, and ink
* Header size, sticky toggle, homepage Ken Burns hero animation (on by default), and mobile listing-search tilt (on by default)
* Demo color switcher on the concept preview (bottom-right, with palette dots)
* Inter-based typography with three self-hosted fonts per text role (Inter, DM Sans, Source Sans 3)
* WordPress menus (Primary + Footer) with a concept-page fallback
* Footer widget area
* Listing, agent, and booking templates (types registered by Acreline Core, or in-theme as a concept fallback)
* Native title, description, Open Graph, and Twitter tags (yields to Yoast / Rank Math / SEOPress / AIOSEO)
* Breadcrumbs with BreadcrumbList JSON-LD
* Translation-ready (`acreline`)

= Acreline Pro =

Everything in the free version, plus:

* Five more color styles: Clay, Burgundy, Harvest, Lake, Orchard
* Seven more self-hosted fonts: Plus Jakarta Sans, Manrope, Montserrat, Poppins, Nunito Sans, Outfit, Lato
* Tools → Block Generator: build your own blocks without code
* Support tickets from Theme Settings, and email support
* A year of updates from wp-admin

Pro is sold at https://matthummel.com/product/acreline/ . An expired Pro license stops updates and support. Pro features keep working.

= WordPress.org note =

This theme ships compiled Vite assets and an Acorn/Sage vendor tree. The directory prefers simpler classic or block themes. Treat a WP.org upload as a later lite listing, not a guaranteed first-pass approval. ThemeForest and your own store take the full pack.

== Installation ==

1. Upload `acreline` to `/wp-content/themes/` (or use the zip from Appearance → Themes → Add New).
2. Activate Acreline. The folder name must stay `acreline`.
3. Optional: install Acreline Core so listings survive a theme switch; optional child theme for CSS.
4. Go to Appearance → Theme Settings → Office setup and walk through identity, colors, and the optional demo.
5. Appearance → Customize → Identity and Site Identity (logo) for anything you skipped. No page builder.
6. Tools → Seed Acreline demo remains available if you prefer to load inventory outside the wizard.

Upload rejected as too large? The theme zip is about 14 MB and some hosts cap uploads at 2 or 8 MB. Install the small Acreline Installer plugin instead (`acreline-installer.zip` on the GitHub release): activate it, then press Install Acreline under Appearance. It downloads the free theme on the server, so the upload limit does not apply. Or extract the zip into `wp-content/themes/` with your host's File Manager or SFTP.

Store zips already include `public/build` and `vendor`. After a git clone run `npm run build` and `composer install --no-dev`. Full ThemeForest documentation: Documentation/index.html in the seller pack.

== Frequently Asked Questions ==

= Do I need extra plugins? =

No. The theme zip runs listings, agents, and showings. Optional: Acreline Core (inventory survives a theme switch), Acreline Child (CSS survives parent updates), and an SEO plugin (native tags yield to Yoast / Rank Math / SEOPress / AIOSEO). Do not install ACF or Elementor to “make the fields work.”

= Where do I change copy without editing templates? =

Customize → Identity / Colors / Header / Typography. Marketing pages and posts use the Gutenberg block editor. Listings, agents, and bookings use classic metaboxes.

= Where do I change the phone number? =

Appearance → Customize → Identity.

= How do I hide the concept demo banner? =

Customize → Identity → uncheck “Show concept demo banner and author badge.” Uncheck the credit box to drop the footer author line (WordPress.org requires the buyer’s copyright only).

= How do I turn off the homepage hero animation? =

Appearance → Theme Settings → General, or Customize → Header → uncheck “Animate homepage hero image.” The photo stays; it no longer pans. Reduced-motion visitors already see a still cover. Both screens store the same value.

= How do I turn off listing-search tilt on phones? =

Appearance → Theme Settings → General, or Customize → Header → uncheck “Tilt listing search on mobile.” On by default. The homepage search panel gently follows device tilt. It does nothing on desktop, without sensors, if permission is denied, or if the visitor prefers reduced motion. iPhone may ask for motion access.

= Where do listings live? =

In the `listing` post type. Acreline Core owns registration on a store install. This repo still registers the types in the theme when the plugin is missing so the live concept site keeps working.

= Can I use a child theme? =

Yes. The marketplace pack includes `acreline-child`.

= How do I book a showing for one listing? =

Link to the Book a showing page with `?listing_id=123` (the listing post ID). Do not use `?listing=` as a public query.

= Does this theme sync a live MLS? =

No. Sample inventory is concept data. There is no IDX/RETS feed.

= How do I update the theme? =

Free and Pro installs update from wp-admin (Dashboard → Updates). Pro updates need an active license, entered on the account screen under Appearance. You do not need a GitHub token. An expired license stops updates and support. The theme and its Pro features keep working.

Free installs with Freemius switched off use Appearance → Update Theme. Pro installs with Freemius switched off, such as the concept demo, need the Pro zip uploaded under Appearance → Themes. Fine-grained PAT: Contents: Read. Add Actions: Read and write only to trigger rebuilds. Repo: matthummel-pa/wp-acreline. See docs/FREEMIUS.md.

= Where is the license screen? =

Appearance, after the product id and public key are set in the theme. Until then there is no license menu and the Pro build runs in full. The public key is not a secret. Do not paste the secret key into the theme.

= What is the difference between Acreline and Acreline Pro? =

Acreline is free: every template, all 32 blocks, listings, agents, showing requests, the setup wizard, and three color styles. Pro adds five more color styles, seven more fonts, the Block Generator, and support tickets. If a Pro site goes back to the free version, its pages keep rendering; Pro colors and fonts fall back to Forest and Inter.

== Screenshots ==

Content-area captures of the seeded concept demo (also used on https://matthummel.com/projects/acreline/) — grids, cards, and forms, not hero-only:

1. Featured listings spotlight. (`docs/marketplace/screenshots/01-homepage.png`)
2. Listings grid — filters, status / featured pills, MLS. (`02-listings.png`)
3. Listing body — photo, price / sq ft, specs, agent, open house. (`03-listing.png`)
4. Agents — featured badge, specialty pills, reviews, stats. (`04-agents.png`)
5. Contact — office phone and address from Customize → Identity. (`05-contact.png`)
6. Areas — sample neighborhood cards. (`06-areas.png`)
7. Book a showing — writes a Booking post (concept pipeline, not a calendar). (`07-book.png`)

Also in the same folder: homepage search (`08`), mortgage calculator (`09`), intent cards (`10`), market pulse (`11`), reviews (`12`), and phone views (`m-homepage.png`, `m-listings.png`, `m-listing.png`, `m-agents.png`, `m-book.png`, `m-areas.png`, `m-contact.png`).

Theme thumbnail: screenshot.png (1200×900). Extra captures: docs/marketplace/screenshots/ (copied into Documentation/screenshots/ in the seller pack), plus public/images/brand/ for the house mark and lockup.

== Branding ==

Original house mark and horizontal lockup (not NAR / HUD / MLS artwork):

* public/images/brand/acreline-mark.svg
* public/images/brand/acreline-lockup.svg
* public/images/partners/*.svg (fictional partner marks for the logo strip)

Upload your office logo under Customize → Site Identity. Colors: Forest sample ink #141210, paper #f5f4f1, accent #1f6b4a. Footer “Equal Housing Opportunity (concept)” is sample copy — use official artwork on a licensed office. See docs/marketplace/branding.html (Documentation/branding.html in the seller pack).

== Changelog ==

= 1.6.4 =
* Fix: the Media Library opens again from image blocks in the page editor.
* Fix: a new install keeps Menus, Widgets, Customize and Theme Settings under Appearance before you opt in or activate a license.
* Fix: the free download no longer opens on a license key screen.
* Fix: loading the demo content no longer deletes a "Sample Page" or "Hello world!" you have edited. Untouched ones go to the Trash.
* Plain pages show their title, and plain pages and search results keep a side margin.
* Readable contrast on step numbers, agent stats and Featured badges.
* Blocks use block API version 3.

= 1.6.3 =
* New: Acreline Installer, a small plugin for hosts that reject the theme upload as too large. It downloads the free theme from GitHub on the server, so no upload limit applies.
* The theme zip is smaller (about 14 MB instead of 16 MB): framework test files and docs are left out, and the theme screenshot is lighter.

= 1.6.2 =
* Fixes the Freemius upload: the license snippet now has the product id and public key written out, so Freemius accepts the zip.

= 1.6.1 =
* Connects the theme to the Acreline product on Freemius, so license activation and Freemius updates work in the zips Freemius delivers.

= 1.6.0 =
* Acreline now comes in two versions on Freemius: a free download and Acreline Pro. Free has every template, all 32 blocks, listings, agents, showings, and three color styles. Pro adds five more color styles, seven more fonts, the Block Generator, and support tickets.
* Fix: the free download no longer includes the Pro folder (Freemius needs it listed in style.css).
* Fix: home page structured data uses your own name, phone, email, and address instead of the demo office.
* Fix: Block Generator titles and labels with an apostrophe no longer get a backslash.
* Your own site starts with the concept banner, author credit, and color switcher off. Sample content no longer imports itself; use Tools → Seed Acreline demo or the setup wizard.
* Sample listings are everyday homes (colonial, cottage, bungalow, townhome, condo, duplex, and more) instead of farms and acreage. Reseeding replaces only the untouched old samples.
* Sample photos are saved in your Media Library instead of loaded from Unsplash. Older demo sites move their photos over automatically.
* The sticky header is solid when you scroll, so text no longer shows through it.
* The main stylesheet is about 7% smaller.
* Code cleanup: the full theme passes the WordPress Coding Standards check with no errors.
* Acreline Core 1.0.2: functions use the acreline_core_ prefix (old names still work). Core, the demo bar, and the child theme are tested up to WordPress 7.2.
* New versions show up under Dashboard → Updates on sites that update from GitHub, and theme auto-updates work.
* Tested up to WordPress 7.2.

= 1.5.15 =
* Fix: the email and select fields on the dark "get new listings" panel showed dark text on a dark field (1.36:1). They are white on dark again.
* Security: showing requests are no longer readable through the REST API (/wp-json/wp/v2/booking), even on sites still running Acreline Core 1.0.0. Update Acreline Core to 1.0.1 as well.

= 1.5.14 =
* Support tickets use Theme Desk (https://github.com/matthummel-pa/wp-theme-desk). The form includes a type, urgency, page address, system report, and a copy to your WordPress email. Each ticket is saved with a reference number. The same screen shows the changelog and the support note.

= 1.5.13 =
* Support tickets go to matt@matthummel.com.

= 1.5.12 =
* Theme Settings is one screen for office setup, feature toggles, and support (overview, docs guides, system report, and a ticket).

= 1.5.11 =
* Own-site licensing and updates can run through Freemius, same pattern as Cobble & Candle. Product id, public key, and plan ids stay empty until pasted in. Plans: 1 site $59.99, 5 sites $99.99, unlimited $199.99, yearly.
* Demo purchase bar (color styles and Get this theme) is a separate plugin for https://acreline.matthummel.com/ and is not in the buyer zip.
* Buyer installs that have Freemius configured hide the GitHub token screen. Author installs still use Appearance → Update Theme.
* Concept demo banner reads as a fiction-only note (sample listings, 555 phones, concept emails).

= 1.5.10 =
* Fonts are bundled with the theme. All 10 Customizer fonts load from the theme folder; no requests to Google Fonts.
* Homepage hero photo is sharp on phones (portrait crop) and downloads once instead of twice.
* Footer block-widget headings (Archives, Categories) are readable on the dark footer.

= 1.5.9 =
* Public display toggles in Appearance → Acreline Settings default on (listing card extras, agent stats/social, booking fields, sample market snapshot). Turn off what you do not need.
* Colors chip sits bottom-right with palette dots so it is not hidden behind the sticky header.
* Featured, status, specialty, and review pills stay readable (ink on paper/white). Pulse market stats no longer pick up white type from the snapshot block.
* Page-hero titles decode Gutenberg emphasis instead of showing `u003cemu003e`.
* README and marketplace screenshots recaptured as content areas plus mobile views.

= 1.5.8 =
* Mobile menu: the Vite bundle no longer fights the header script. First tap stays open.
* Home: sections under the hero stay visible after theme JS runs (`.reveal` is no longer hidden at opacity 0).

= 1.5.7 =
* Home: sections under the hero stay visible if theme JS is delayed or blocked. `.reveal` no longer starts at opacity 0.
* Mobile menu opens from an undelayed header script, so the hamburger works even when the Vite bundle does not.

= 1.5.6 =
* Front end: LiteSpeed was delaying window.ACRELINE, so the first mobile tap did nothing and listing map/cards booted without live inventory. The config script now skips that delay.

= 1.5.5 =
* Block editor color picker: custom hex works again. The palette is the eight Acreline styles plus paper, ink, and white (not Tailwind’s oklch rainbow).

= 1.5.4 =
* Color contrast: muted text, top-bar chips, buttons, footer, and Equal Housing copy stay readable on every color style (Forest, Harvest, Charcoal, and the rest). Custom pale accents pick a darker text color when needed.
* This is a contrast fix, not a claim that the theme is fully WCAG certified.

= 1.5.3 =
* The top bar defaults to Accent so it tracks the active color style (Forest, Harvest, Orchard, Clay). Sites that already saved Dark, Light, or Custom keep that choice.
* Identity color tokens load after the compiled stylesheet so the bar follows the scheme instead of staying ink.

= 1.5.2 =
* Home newsletter / new-listings digest: weekly-note band with listing teasers, cadence stamp, neighborhood chips, and a raised email card. Compact bar available for tighter pages.
* Inspector controls for layout, band color, form style, copy, button, chips, teasers, benefits, and fine-print visibility. Color styles still theme the band.

= 1.5.1 =
* Partners logo strip ships fictional SVG marks and can add, remove, or replace logos from the media library.
* Home newsletter band redesigned (split / stacked / inline) and follows the color scheme.
* Agents page: new Team Intro block under the hero — desks, snapshot stats, and richer office copy.
* Custom Gutenberg blocks gain consistent band, heading, and spacing controls plus HTML anchors — settings now apply on the front.
* After you install the zip, run Tools → Migrate to Blocks → Force rebuild so Home and Agents pick up the new stacks.

= 1.5.0 =
* New Region Coverage block — split map + neighborhood cards, or bento/grid. Neighborhoods, methods, and CTAs are editable.
* New blocks: Pricing plans, logo strip, and newsletter signup (demo form — nothing is emailed).
* Area Grid supports photos, card styles, and a section CTA. How We Work steps are editable.
* Marketing pages and FAQs speak to real estate agents: homes, listings, and showings — not a luxury portal kit and not a farms/land niche.
* Compliance tools: brokerage legal name, optional licenses, Fair Housing statement, MLS/IDX disclaimer slots, privacy URL, and a consent checkbox on forms. Not legal advice — check your state commission.
* After you install the zip, run Tools → Migrate to Blocks → Force rebuild so existing pages pick up the new stacks.

= 1.4.7 =
* The homepage and marketing CTA band follows the active color scheme. Text and buttons stay readable.
* The desktop top bar follows the active color scheme. Custom top-bar colors still override.
* Appearance → Acreline Settings → General: set the site color style and hide the front-end color chip if you want.

= 1.4.6 =
* The mobile-menu contact, social, and new-listing panel follows the active color scheme. Text and icons stay readable.

= 1.4.5 =
* Primary menu, hamburger, and mobile drawer follow the active color scheme. Link, hover, and current colors stay readable on the header.

= 1.4.4 =
* Homepage hero motion toggles (Ken Burns and mobile search tilt) now live in Appearance → Acreline Settings → General and stay saved when you leave the page.
* Customize → Header shows the same saved values after you save either screen.
* Top bar (desktop and mobile nav) uses the active color scheme. Text and icons auto-pick a readable pair when accent-on-paper would fail. Custom colors still override.

= 1.4.3 =
* Homepage hero photo slowly pans and zooms. Headlines, overlay, and listing search stay still.
* Optional: on phones, the listing search panel can gently follow device tilt. Off by default. Does nothing without sensors or permission.
* Customize → Header: “Animate homepage hero image” (on) and “Tilt listing search on mobile” (off).

= 1.4.2 =
* Homepage hero now shows a full-bleed rural farmhouse photo (the theme’s existing default listing still) with the ink veil so white type stays readable. Buyers can replace it from the Home Hero block’s image picker.
* Seed and Tools → Migrate to Blocks → Force rebuild write that image URL onto the home page so older installs pick it up.

= 1.4.1 =
* Marketing pages now seed the full Gutenberg stacks: agent list on Agents, stats/reviews/FAQ on Listings, how-it-works + checklist on Guide, and a richer Blog page.
* New blocks: Trust Strip, Buyer Checklist, Showing Prep Checklist, Area Compare Table, Topic Cards, Post Grid. Agent List is registered in the editor inserter.
* Re-seed (`wp ks seed` / Tools → Seed) and Tools → Migrate to Blocks → Force rebuild overwrite page stacks so older thin content is replaced.
* Blog template renders the Blog page’s block content (`the_content`) instead of a hardcoded Blade subset.

= 1.4.0 =
* Feature: Top bar (Appearance → Customize → Top Bar) — desktop-only slim bar above the header. Four color styles (Dark / Accent / Light / Custom), custom colors, announcement badge + message + link, CTA pill, show/hide for phone/email/address/hours, social icon toggles, dismissible mode.
* Feature: Mobile nav fallback — all active top-bar items (announcement, contacts, social icons, CTA) surface at the foot of the mobile nav so no information is hidden on small screens.
* Accessibility: focus trap and aria-live announcements on listing modal, saved drawer, and compare modal.
* Accessibility: screen-reader announcer for save and compare actions; dynamic aria-label on each button.
* Responsive: listing detail grid, compare table, compare bar, mortgage calc grid, and saved drawer all stack or scroll gracefully below 380–600 px.
* Content: seed listings enriched with open house dates, virtual tour, utilities, HOA, school district, flood zone, outbuildings, and land acreage breakdowns.
* Content: seed agents enriched with performance stats, social links, bio video, certifications, and awards.
* Block: new acreline/agent-list block renders the agent grid on the Agents page.
* Docs: README.md, readme.txt, CHANGELOG.md, themeforest-listing.md, and buyer-guide.html updated for 1.4.0.

= 1.3.3 =
* Admin: Theme Settings completely redesigned — tabbed UI (Listings, Agents, Bookings, Market, Labels, General), iOS-style toggle switches, sticky save bar, and unsaved-changes guard.
* Admin: New Theme Support page (Appearance → Acreline Support) with quick start, feature reference cards, shortcode cheatsheet, FAQ accordion, and changelog.
* Feature: Listing comparison modal — compare up to 3 listings side-by-side from the grid page.
* Feature: Persistent saved listings drawer — heart icon on every card saves to localStorage; floating button opens the slide-out panel.
* Feature: Sticky CTA bar on single listing pages — price + "Book a showing" appears after the hero scrolls out of view.
* Feature: Share button with Web Share API and URL clipboard-copy fallback.
* Feature: Print-friendly property flyer layout.
* Feature: Recently viewed listings (up to 5 in localStorage) shown as chips on single listing pages.
* Feature: Nearby listings section — server-rendered same-township listings, no API required.
* Feature: Market snapshot shortcode [acreline_market_snapshot] with dedicated Market tab in Theme Settings.
* Feature: Built-in mortgage calculator on listing detail pages — no plugin or API.
* Feature: Media picker for all image URL inputs in listing and agent metaboxes.
* Feature: Rich listing fields — property details, utilities, HOA, land & farm, flood zone, school district, green/eco features, smart home chips.
* Feature: Advanced agent profiles — performance stats grid, social links, certifications, intro video, calendar booking URL, mobile number.
* Content: Updated seeded blog post covering all new differentiating features.
* Docs: README.md and readme.txt updated with new feature list.

= 1.3.2 =
* Accessibility: mobile nav close button raised to 44×44 px touch target (WCAG 2.2 Target Size).
* Accessibility: concept-badge and light-outline-button focus rings now visible on dark backgrounds.
* Accessibility: footer column headings downgraded from h2 to h3 for correct document outline.
* Accessibility: main element gets tabindex="-1" so keyboard skip links land correctly.
* Accessibility: header phone link carries a visible accessible name when the number is hidden at tablet widths.
* Contrast: form-note and booking-times legend raised from ink-faint to ink-soft for WCAG AA.
* Contrast: footer-bottom text opacity raised from .45 to .58; calc-result label from .60 to .78; testi-loc and testi-avg promoted to ink-soft.
* Contrast: hero search panel gets explicit color-scheme:light to prevent OS dark-mode override.
* i18n: hardcoded English strings in single-listing, single-agent, content-single, and footer wrapped in __().
* i18n: listing image alt text populated from listing title.
* Docs: SUPPORT.md block-editor statement corrected (Gutenberg is on for pages and posts).
* Docs: DEVELOPMENT.md CSS architecture table updated with responsive-forms.css and form-contrast.css.

= 1.3.1 =
* Fix a critical error on single blog posts (adjacent/related post data passed as arrays, not invokable view variables).

= 1.3.0 =
* Appearance → Acreline Setup wizard: identity, colors, optional demo seed.

= 1.2.3 =
* Concept demo Theme URI and docs point to https://acreline.matthummel.com/.
* readme.txt aligned with live demo, brand SVG paths, and marketplace screenshot set used on matthummel.com/projects/acreline/.

= 1.2.2 =
* GitHub repo, updater, and support links use `matthummel-pa/wp-acreline`.

= 1.2.1 =
* Marketing pages: taller photo heroes, sample-market cards, and a scannable land-buying guide. Retired Keystone / Adams County strings fall back to Acreline copy.

= 1.2.0 =
* Install folder, text domain, and theme zip are `acreline`. Child theme `acreline-child`. Companion plugin is Acreline Core.
* Sample office default is Acreline. Concept emails use `@acreline-concept.test`.

= 1.1.0 =
* Eight named color styles, paper/ink pickers, header size, and a demo style switcher.
* Sample page and listing copy is generic market language for store previews.

= 1.0.2 =
* Author credit is Matt Hummel (matthummel.com) for theme shops and WordPress.org.

= 1.0.1 =
* Theme Name is now Acreline. Sample office in the demo stays Acreline until you change Identity.

= 1.0.0 =
* Marketplace layer: Customizer identity/colors/social, WP menus, breadcrumbs, setup checklist, companion plugin, child theme, readme.txt
* Text domain is `acreline` (install folder)
* Footer copyright is the site name; author credit is optional and nofollow

== Developer notes ==

Git is Sage 11 source (Blade, Vite 8, Acorn). Store and host zips already include compiled assets — do not run Composer or npm on the client host.

Local clone and future update checklist: https://github.com/matthummel-pa/wp-acreline/blob/main/README.md

Do not rename the install folder, `ks_*` meta, or the `keystone/v1` REST namespace. Version in style.css must match this Stable tag.

== Documentation ==

Source hub: `docs/marketplace/` (seller pack copies it to Documentation/):

* index.html — contents and screenshots (start here on ThemeForest)
* buyer-guide.html — install, homepage, Customizer, fields, menus, demo, child theme, updates, translation, SEO, file map, FAQ
* branding.html — logos, Forest palette, fair housing note
* customizer.html, listings.html, templates.html, child-theme.html, translation.html, faq.html
* requirements.html — host needs + ThemeForest / TemplateMonster form fields and long description
* support.html — help channels
* sources.html — fonts, Sage/Acorn, original SVG marks, what is not bundled
* credits.html — third-party credits
* changelog.html — user-facing history
* screenshots/ — content-area + mobile item images used on the matthummel.com concept page
* assets/ — house mark, lockup, docs CSS/JS

GitHub: README.md, SUPPORT.md, docs/marketplace/. Product landing: https://matthummel.com/projects/acreline/

== Resources ==

* Inter, Google Fonts, SIL Open Font License, https://fonts.google.com/specimen/Inter
* Plus Jakarta Sans, Google Fonts, SIL OFL
* DM Sans, Google Fonts, SIL OFL
* Manrope, Google Fonts, SIL OFL
* Montserrat, Google Fonts, SIL OFL
* Poppins, Google Fonts, SIL OFL
* Source Sans 3, Google Fonts, SIL OFL
* Nunito Sans, Google Fonts, SIL OFL
* Outfit, Google Fonts, SIL OFL
* Lato, Google Fonts, SIL OFL
* Sage / Acorn, Roots, MIT, https://roots.io/sage/
* Freemius WordPress SDK, GPL-3.0-only, https://github.com/Freemius/wordpress-sdk — licensing and updates; inert until the product id and public key are set. No secret key is bundled.
* Acreline house mark and lockup SVG, Matt Hummel, GPLv2 or later
* Theme placeholders and SVG marks, Matt Hummel, GPLv2 or later
* Unsplash photographs (Unsplash License) for the sample listings, agents and posts — not bundled in the theme zip; the demo importer downloads them into the Media Library
