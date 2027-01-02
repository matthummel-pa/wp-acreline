# Selling Acreline through Freemius

Freemius is the merchant of record: checkout, sales tax and VAT, the license key, the receipt, the zip, and updates. The theme stays GPLv2 or later.

Acreline is **freemium** (Matt, Dec 2026). Cobble & Candle is premium-only; Acreline is not.

- **Acreline (free)** — a free download from Freemius. Every template, all 32 blocks, listings, agents, showing requests, the setup wizard, native SEO, three color styles (Forest, Navy, Charcoal) with custom accent, paper, and ink, and three fonts (Inter, DM Sans, Source Sans 3).
- **Acreline Pro** — paid. Adds five more color styles (Clay, Burgundy, Harvest, Lake, Orchard), seven more fonts, Tools → Block Generator, and Theme Desk support tickets on Theme Settings, plus email support and a year of updates.

An expired Pro license stops updates and support. Pro features keep working as long as the plan's "block features after expiry" setting stays off.

## How the free version is made

This repo is the Pro build. You upload only the Pro zip. Freemius generates the free zip from it.

- Pro-only code lives in `app/pro__premium_only/`. Freemius's deployment removes every *file* whose name ends in `__premium_only` (before the extension) from the free version. A folder name with that suffix is not documented as enough, so `style.css` also lists the folder with `@fs_premium_only /app/pro__premium_only/` ([software licensing docs](https://freemius.com/help/documentation/wordpress-sdk/integration/software-licensing/)). Add any new Pro folder to that line. Keep Pro code in that folder; do not sprinkle `is__premium_only()` blocks through Blade.
- `functions.php` loads `app/pro__premium_only/pro.php` only when `acreline_is_pro()` is true. That is the one gate: Pro folder present, and (when Freemius is configured) `can_use_premium_code()` true. With Freemius off (dev checkout, concept demo) the Pro folder alone turns Pro on.
- Freemius changes `'is_premium' => true` to `false` in the free version it generates.
- Pro adds choices through filters (`acreline/color_schemes`, `acreline/fonts`). Free code never calls a Pro function directly; it checks `acreline_is_pro()` or `function_exists()`.
- `bin/build-theme-zip.sh` writes `dist-theme/acreline.zip` (Pro, the Freemius upload) and `dist-theme/acreline-free.zip` (the same files minus `__premium_only` paths) so you can test the free version before Freemius exists. The release workflow checks the free zip has no Pro files.
- Downgrades are safe: pages built with Pro keep rendering (the custom block still renders saved Block Generator blocks), and Pro colors and fonts fall back to Forest and Inter.

The shop page stays on matthummel.com. Do not add a second product URL. Public links remain:

- https://matthummel.com/shop/
- https://matthummel.com/product/acreline/

Checkout itself is the Freemius overlay on that shop page (Cobble’s `freemius` block in `matthummel-theme` `resources/data/product-catalog.json`). Acreline’s catalog entry is still `coming_soon` and has no `freemius` block until the product exists. That catalog edit is the shop theme, not this repo.

## In this repo

| Piece | Where | State |
| --- | --- | --- |
| Freemius WordPress SDK | `composer.json` (`freemius/wordpress-sdk` ^2.13) | Installed with Composer. Ships in `vendor/` inside `acreline.zip`. Not committed. |
| SDK init | top of `functions.php` | Inert. Product id, public key, and plan ids are empty on purpose. |
| Plan ladder | `acreline_freemius_plans()` | Pro: 1 site $59.99, 5 sites $99.99, unlimited $199.99, billed yearly. The Free plan needs no id in code. |
| Pro gate | `acreline_is_pro()` in `functions.php` | Pro folder present and, with Freemius on, a license or trial that allows premium code. |
| Pro code | `app/pro__premium_only/` | Stripped from the free version. |
| Purchase bar | `plugins/acreline-demo-bar` | Demo site only (`https://acreline.matthummel.com/`). Not in the buyer zip and not uploaded to Freemius. |
| Tagged release | `.github/workflows/release-freemius.yml` | Builds `acreline.zip` (Pro) and `acreline-free.zip`, attaches the free zip and the demo-bar zip to the GitHub Release, uploads only the Pro zip to Freemius as **pending** when the API token is set. |
| `theme-latest` | `.github/workflows/deploy.yml` | Uploads the free zip and installer only. Older files on that release stay until someone deletes them. |

The SDK is GPL-3.0-only. The theme is GPL-2.0-or-later. It is listed in `CREDITS.md`. Many GPL-2.0-or-later products bundle it; keep it on the lawyer pass.

## Where to paste Freemius values

Freemius → your Acreline product → **SDK Integration**.

| Value | Paste it here | Secret? |
| --- | --- | --- |
| Product id (numeric) | `ACRELINE_FREEMIUS_ID` in `functions.php`, or `define('ACRELINE_FREEMIUS_ID', '…');` in `wp-config.php` before the theme loads | No |
| Public key (`pk_…`) | `ACRELINE_FREEMIUS_PUBLIC_KEY` in `functions.php`, or the same `define()` in `wp-config.php` | No. It ships in every Freemius product. |
| Secret key | Nowhere in git. Local testing only: `define('WP_FS__acreline_SECRET_KEY', '…');` in that site’s `wp-config.php` | Yes |
| API token | GitHub secret `FREEMIUS_API_TOKEN` (Developer Dashboard → Product → API & Keys, product-scoped Bearer token) | Yes |
| Product id for the upload workflow | GitHub variable `FREEMIUS_PRODUCT_ID` (the same numeric id) | No |
| Checkout plan id | `ACRELINE_FREEMIUS_PLAN_ID` | No. One plan, same as Cobble’s overlay. |
| Tier plan ids, only if Freemius creates one id per row | `ACRELINE_FREEMIUS_PLAN_SINGLE`, `ACRELINE_FREEMIUS_PLAN_FIVE`, `ACRELINE_FREEMIUS_PLAN_UNLIMITED` | No. Leave empty when the three prices are license counts on the one plan. |

Leave either theme constant empty and `acreline_fs()` returns null: no opt-in, no license menu. The id must be all digits and the public key must match `pk_` plus at least 8 letters or digits. Anything else stays inert.

`wp-config.php` or a plugin that loads first can define the constants before `functions.php`. An empty id wins, which is how the concept demo stays unlicensed after the real id is committed (Cobble’s demo bar does the same). Or:

```php
add_filter('acreline/freemius_enabled', '__return_false');
```

The array passed to `fs_dynamic_init()` stays literal. Do not assign it to a variable first. Freemius reads that array from `functions.php`. Slug is `acreline` (theme folder). Type is `theme`. Freemium: `is_premium` true, `has_premium_version` true, `has_paid_plans` true, no `is_premium_only`. Not on WordPress.org (`is_org_compliant` false).

## License menu

When both values are set, Freemius adds the account page under **Appearance** (`themes.php`). That is the license and account screen. The support forum tab is off (`support` => false). Buyer help stays on **Appearance → Theme Settings → Support** and `SUPPORT.md`.

## Updates

| Install | What updates the theme |
| --- | --- |
| Freemius id overridden to empty (concept demo via the demo-bar plugin, or `define('ACRELINE_FREEMIUS_ID', '');` in a local or author site's `wp-config.php`) | Free edition: **Appearance → Update Theme**, from GitHub Release `theme-latest`. Token in Customizer → GitHub or `KS_GITHUB_TOKEN`. Pro, such as the concept demo: upload the Pro zip under **Appearance → Themes**. |
| Freemius configured (the default since 1.6.1: product `48939` is in `functions.php`) | Freemius. Free installs get free updates; Pro installs get Pro updates with an active license. The GitHub screen and the Customizer GitHub section hide so buyers are not asked for a token. |
| Your own site, Freemius on, you still want the GitHub screen | `add_filter('acreline/show_github_updater', '__return_true');` |

`deploy.yml` publishes only the free zip and the installer, because the repository is public. Buyers see a new version only after you set the Freemius deployment to **Released**.

## Plans

Freemius creates a **Free** plan for every freemium product. It needs no id in this repo. The paid side matches Cobble’s live checkout: one annual Pro plan, and the shop overlay sends that plan id and a license count (`1`, `5`, or `unlimited`). Every Pro tier includes a year of updates, email support, and a 30-day refund. Leave "block features after expiry" off so Pro features keep working when a license lapses.

| Constant | Tier | Licenses | Price | Billing |
| --- | --- | --- | --- | --- |
| `ACRELINE_FREEMIUS_PLAN_ID` | The plan the overlay opens | — | — | Annual, auto-renew |
| `ACRELINE_FREEMIUS_PLAN_SINGLE` | 1 site | 1 | $59.99 | Annual |
| `ACRELINE_FREEMIUS_PLAN_FIVE` | 5 sites | 5 | $99.99 | Annual |
| `ACRELINE_FREEMIUS_PLAN_UNLIMITED` | Unlimited sites | unlimited (`0` in the catalog, `unlimited` in the overlay) | $199.99 | Annual |

`acreline_freemius_plans()` returns that ladder. An empty tier id falls back to `ACRELINE_FREEMIUS_PLAN_ID`.

Live demo URL, in the theme header and in Freemius: **https://acreline.matthummel.com/**

Buy links stay https://matthummel.com/shop/ and https://matthummel.com/product/acreline/ . The purchase bar’s “Get this theme” button defaults to the product URL.

## Shop catalog (other repo)

In `matthummel-theme`, Cobble’s product object has a `freemius` block: `store_id`, `product_id`, `plan_id`, `public_key`, and tiers. Acreline’s entry is still `coming_soon` and has no `freemius` block. After the dashboard product exists, add the block with the ids you pasted above, the same three tiers, and turn `coming_soon` off. Cobble’s store id in that file is `21514` (the shop account, not a secret). Confirm it in the dashboard before copying it.

## Purchase bar

`plugins/acreline-demo-bar` is the Cobble demo bar, for Acreline: style chips, “Get this theme”, close, and a sample-content strip. It ships as `acreline-demo-bar.zip` on the GitHub Release only. The theme zip and the Freemius upload do not contain it. Install it on https://acreline.matthummel.com/ . Settings → Demo bar. It defines `ACRELINE_FREEMIUS_ID` as empty so that site never shows the opt-in.

The theme still prints the fiction-only disclaimer. That line is part of the theme. The purchase bar is not.

## One-time Freemius dashboard

This repo cannot create the product. In the Freemius dashboard:

1. Add a product. Type **Theme**, name **Acreline**, slug `acreline`, business model **Freemium**. Set the live preview / demo URL to https://acreline.matthummel.com/ .
2. Keep the **Free** plan Freemius adds. Add one annual **Pro** plan with auto-renew and a 30-day refund, priced the way Cobble’s overlay sells: **1 license $59.99**, **5 licenses $99.99**, **unlimited $199.99**. Leave "block features after expiry" off.
3. If the UI instead asks for three separate paid plans, name them **1 site**, **5 sites**, and **Unlimited sites** with those same prices and license caps, all annual.
4. Open **SDK Integration**. Paste the product id into `ACRELINE_FREEMIUS_ID` and the public key into `ACRELINE_FREEMIUS_PUBLIC_KEY`. Paste the overlay plan id into `ACRELINE_FREEMIUS_PLAN_ID`. Paste per-tier ids into the three tier constants only when Freemius created separate plans. Leave the secret key out of git.
5. GitHub → Settings → Secrets and variables → Actions: secret `FREEMIUS_API_TOKEN`, variable `FREEMIUS_PRODUCT_ID`. Without them the tag workflow still attaches the zip and skips the upload with a warning.
6. In `matthummel-theme`, add Acreline’s `freemius` catalog block (same fields as Cobble) and turn off `coming_soon`. Point the buy button at the existing shop URLs. The overlay JS already lives in that theme. The product page also needs a "Download free" button for the Free plan (Freemius checkout with the free plan id collects an email and hands over the free zip). That button is a shop-theme change, not this repo.
7. On the concept demo, install `acreline-demo-bar` and leave the theme’s Freemius id empty.

## Releasing a version

1. Bump `Version:` in `style.css` and `Stable tag` in `readme.txt` together. Add a short note to `CHANGELOG.md`.
2. Merge to `main`, then tag: `git tag vX.Y.Z && git push origin vX.Y.Z`, for example `v1.6.1` (the tag must match `style.css`).
3. `.github/workflows/release-freemius.yml` builds `dist-theme/acreline.zip` (Pro) and `dist-theme/acreline-free.zip` and, on a tag, attaches the free one to the GitHub Release and uploads the Pro zip to Freemius as **pending**. Freemius generates its own free version from that upload. Actions → Release (GitHub + Freemius) → Run workflow is a dry run: it builds and checks the zip and does not publish.
4. In Freemius → **Deployment**, download both the free and Pro versions Freemius generated, install each on a staging site, check the free one has no Block Generator and only three color styles, then set the release mode to **Released** (or **Beta**).

GitHub releases are tagged `free-vX.Y.Z`, not `vX.Y.Z`. The updater in 1.6.0 to 1.6.3 offers any `vX.Y.Z` release marked Latest, so a free zip there would replace Pro. For the same reason, keep the old `acreline.zip` on `theme-latest` while any Pro copy of 1.6.3 or older is in use: without it, **Update Theme** in those versions installs the free zip.

`release.yml` (manual version bump) is separate. Prefer the tag above once `style.css` and `readme.txt` already match.

## Local testing

After the id and public key are filled in, add this to the Studio site’s `wp-config.php` only:

```php
define( 'WP_FS__DEV_MODE', true );
define( 'WP_FS__SKIP_EMAIL_ACTIVATION', true );
define( 'WP_FS__acreline_SECRET_KEY', '...' );
```

Accept the opt-in, activate a test license from SDK Integration, and confirm the front end is unchanged and `debug.log` has no PHP notices. Then deactivate the license and confirm Pro switches off (three color styles, no Block Generator) without errors. To try the free version, install `dist-theme/acreline-free.zip`.

## Concept demo

https://acreline.matthummel.com/ must not show the opt-in. Until you paste a real id, the constants are already empty. After you paste one, define `ACRELINE_FREEMIUS_ID` as `''` in that site’s `wp-config.php`, or filter `acreline/freemius_enabled` to false. Sample phones stay `555` numbers. Emails stay `@acreline-concept.test`.
