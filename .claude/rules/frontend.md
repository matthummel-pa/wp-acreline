---
paths:
  - "resources/css/**/*.css"
  - "resources/js/**/*.js"
  - "resources/views/**/*.blade.php"
---

# Front end

## Visual system

Tokens live in `resources/css/keystone.css` `:root`:

- Ink `#141210`, paper `#f5f4f1`, accent forest `#1f6b4a`
- No default “SaaS blue.” Keep charcoal + stone + forest.
- Layout / cards / type / photo overlays: see `ui-aesthetics.md`.
- Contrast, focus rings, 44px targets, semantics, reduced motion: see `accessibility.md`.
- Labels, input types, button states, `aria-live`: see `conversion-ux.md`.

Shared chrome: `resources/views/sections/` (header/footer) and `partials/chat.blade.php`. Header / footer nav use assigned WordPress menus (`App\Support\Navigation`) with the concept page list as fallback. Identity (phone, brand, CTA) comes from Customizer via `App\Support\Identity`.

Fonts are Customizer-driven (`app/customizer.php`, default Inter). Do not hard-code a display serif unless Matt asks.

## Assets

`npm run build` is required. Manifest is `public/build/` and **gitignored**. Missing manifest = white-screen “Vite manifest not found.”

`vite.config.js` `base` is `/wp-content/themes/acreline/public/build/`. If the folder slug changes, update `base` and rebuild.

Identity CSS (`#keystone-identity`) must print **after** `@vite` in `layouts/app.blade.php`. Compiled `keystone.css` `:root` fallbacks (`--tb-*`, `--cta-*`, `--nav-*`) load with the stylesheet and will freeze the top bar / CTA band on ink if they beat the PHP tokens.

## Homepage search

- Form id: `heroSearchForm` (`resources/js/home.js`)
- Query keys: `type`, `price`, `acreage`, `township`
- Listings page reads those params in `resources/js/listings.js` (`fType`, `fPrice`, …)
- Township option **values** are CPT meta (`Cumberland`, `Straban`, `Franklin`); labels are concept towns (North Ridge, Mill Creek, Oak Hollow)

`window.ACRELINE` is composed in `app/View/Composers/App.php` (listings URL, REST, nonce, listing payload). Prefer that over hardcoded `/listings`. Print it in `layouts/app.blade.php` **before** `@vite`, with `data-no-optimize="1"` and `data-no-defer="1"`. LiteSpeed JS delay rewrites a plain `<script>` to `type="litespeed/javascript"`; the Vite module then boots without listings data, and the first tap (mobile menu / listing cards / map pins) only loads the delayed blob.

Do **not** hide `.reveal` with `opacity: 0`. Homepage bands under the hero use `.reveal`; starting them invisible blanks the page when Vite, LiteSpeed, or IntersectionObserver misbehave. The hamburger binds only from the undelayed script at the end of `sections/header.blade.php` — `resources/js/main.js` must not add a second click handler (that opens then immediately closes). The header click uses `stopImmediatePropagation`.

Vite `public/build` URLs are excluded from LiteSpeed combine/delay in `app/setup.php`. Never ship a 1-line `import "./old-hash.js?v=…"` as the Vite entry — iOS Safari often never executes that graph.

Booking preselect is `?listing_id=` (not `?listing=` — that 404s `/book/` against the listing CPT).

Booking preselect is `?listing_id=` (not `?listing=` — that 404s `/book/` against the listing CPT).

## UI changes

Verify the changed route in a browser (or local `wp server` at `:8080`) — homepage, listings, and any page that shares the same composer data. Check desktop and a ~390px viewport when layout changes.
