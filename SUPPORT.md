# Support — Acreline

Acreline is a **concept** WordPress theme for real estate agents. Sample listings, agents, phones, and showing requests are fiction — not a live MLS, licensed brokerage, or booking desk. IDX is optional later; the zip ships featured homes first.

Created by [Matt Hummel](https://matthummel.com/). House mark and lockup: `public/images/brand/` (GPLv2).

## Documentation (theme shops)

Open **`Documentation/index.html`** in the seller pack first. That hub is what ThemeForest / TemplateMonster reviewers expect (install, branding, screenshots, sources, changelog, listing-form paste).

| Need | Go here |
| --- | --- |
| Contents | [docs/marketplace/index.html](docs/marketplace/index.html) |
| Install, Customizer, custom fields, demo, child theme, updates, FAQ | [Buyer guide](docs/marketplace/buyer-guide.html) |
| Logos, Forest palette, fair housing note | [Branding](docs/marketplace/branding.html) |
| Host versions + listing form fields | [Requirements](docs/marketplace/requirements.html) |
| Pack support page | [support.html](docs/marketplace/support.html) |
| Sources and credits | [sources.html](docs/marketplace/sources.html) |
| Changelog | [changelog.html](docs/marketplace/changelog.html) |
| Customizer | [customizer.html](docs/marketplace/customizer.html) |
| Listings & bookings | [listings.html](docs/marketplace/listings.html) |
| How the public site looks | [Concept demo](https://acreline.matthummel.com/) |
| Theme bugs | [GitHub issues](https://github.com/matthummel-pa/wp-acreline/issues) |
| Author | [matthummel.com](https://matthummel.com/) |
| Concept office form (demo only) | [Contact on the demo](https://acreline.matthummel.com/contact/) |

**Free and Pro.** Every install gets the guides, the system report, and the changelog under **Appearance → Theme Settings → Support**. Free-version questions and bug reports go to [GitHub issues](https://github.com/matthummel-pa/wp-acreline/issues). **Acreline Pro** adds **Theme Settings → Support → Create a ticket** ([Theme Desk](https://github.com/matthummel-pa/wp-theme-desk)): tickets are emailed to the support address on your receipt and saved on the site with a reference. In the free version that screen shows a short note instead of the form. An expired Pro license keeps the Pro features but ends updates and ticket support. There is no live chat. Envato item support still follows that marketplace’s channel. Demo phones are `555` numbers (office `(555) 010-0455`). Demo emails use `@acreline-concept.test` and do not reach a real inbox.

## Upload rejected as too large

The theme zip is about 14 MB because it carries its compiled assets and framework (no Composer or npm on your host). Hosts that cap uploads at 2 or 8 MB reject it with "The uploaded file exceeds the upload_max_filesize directive" or a 413 error. Two ways around it:

1. **Acreline Installer (easiest).** Download [`acreline-installer.zip`](https://github.com/matthummel-pa/wp-acreline/releases/latest/download/acreline-installer.zip) (8 KB). Plugins → Add New → Upload Plugin, activate it, then **Appearance → Install Acreline** → Install Acreline. WordPress downloads the free theme from GitHub on the server, so the upload limit does not apply. Delete the plugin afterwards. Pro buyers: install free this way, then enter your license under Appearance → Account.
2. **File Manager or SFTP.** Extract `acreline.zip` on your computer and upload the `acreline` folder into `wp-content/themes/`, or upload the zip with your host's File Manager and extract it there.

Asking your host to raise `upload_max_filesize` and `post_max_size` above 20M also works.

## Almost no plugins

The theme zip is enough. Optional **Acreline Core** (listings survive a theme switch) and **Acreline Child** (CSS survives parent updates). Native SEO tags yield to Yoast / Rank Math / SEOPress / AIOSEO. Do not install ACF or Elementor to make fields appear — they are already metaboxes.

## Custom fields and the block editor

Identity, colors, header, typography, and logo: **Appearance → Customize**. Compliance tools (brokerage legal name, Fair Housing, IDX slots, form consent) are under Customize → Compliance or **Appearance → Theme Settings → Compliance** — not legal advice; see `docs/marketplace/compliance.html`. Homepage Ken Burns photo animation and mobile listing-search tilt are under Customize → Header and **Appearance → Theme Settings → General** (`ks_hero_ken_burns` on, `ks_hero_search_tilt` on) — both screens share the saved values. Marketing pages and posts use the **Gutenberg block editor** (32 custom blocks, plus your own from the Pro Block Generator). Listing, agent, and booking CPTs use classic metaboxes. Editing theme files does not change live posts.

## Before you file an issue

1. Confirm the theme folder is still `acreline` and you ran `npm run build` (or installed a zip that already includes `public/build`).
2. After Blade edits, clear Acorn views: `wp acorn view:clear --allow-root`.
3. Identity, colors, and the header live under **Appearance → Customize**.
4. Include WordPress version, PHP version, theme version, Free or Pro, and whether Acreline Core is active. **Theme Settings → Support** has a system report you can copy.
5. For block editor issues (blank canvas, SSR preview errors), confirm Acorn booted: `wp acorn key:generate` if needed.

## What this theme does not do

- Sync a live MLS or IDX feed
- Process payments or hold real appointments
- Replace a licensed brokerage or CRM
- Require ACF, Elementor, or a page builder
- Connect to full-site editing (FSE) — the theme uses classic templates

## Marketplace buyers

If you bought a pack (theme + child + Acreline Core), start with **Documentation/index.html**. ThemeForest questions go through that marketplace’s channel. Own-site downloads and Pro purchases use Freemius: the license and account screen is under **Appearance** once the product is configured (`docs/FREEMIUS.md`). The free download is the same theme without `app/pro__premium_only/`; activating a Pro license installs the Pro build over it and keeps your content and settings. GitHub issues are still welcome for reproducible theme bugs.

Shop links stay [matthummel.com/shop](https://matthummel.com/shop/) and [matthummel.com/product/acreline](https://matthummel.com/product/acreline/).

## Security

Do not commit GitHub tokens. The updater PAT lives in Customizer → GitHub, the Update Theme screen, or `KS_GITHUB_TOKEN` on the host. **Contents: Read** to install the zip. Add **Actions: Read and write** only to trigger rebuilds. Repo: `matthummel-pa/wp-acreline`.

Do not commit a Freemius secret key or API token. The product id and `pk_` public key are not secrets. Where they go: `docs/FREEMIUS.md`.
