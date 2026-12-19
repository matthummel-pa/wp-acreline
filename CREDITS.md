# Credits and licenses

Everything in a store zip must be GPL-compatible. This list is the Theme Check / Envato “Resources” file.

## Theme

- Acreline theme code — Matt Hummel — [GPLv2 or later](https://www.gnu.org/licenses/gpl-2.0.html)
- Sage 11 / Acorn — Roots Software LLC — [MIT](https://opensource.org/licenses/MIT) (see `LICENSE.md`)
- [Freemius WordPress SDK](https://github.com/Freemius/wordpress-sdk) — GPL-3.0-only — licensing and updates for the paid theme. Inert until the product id and public key are set. The public key is not a secret. The secret key is not in this repo.

MIT is GPL-compatible. The distributed theme is offered under GPLv2 or later.

## Fonts (bundled, self-hosted)

| Family | License | Source |
| --- | --- | --- |
| Inter | SIL OFL | https://fonts.google.com/specimen/Inter |
| Plus Jakarta Sans | SIL OFL | https://fonts.google.com/specimen/Plus+Jakarta+Sans |
| DM Sans | SIL OFL | https://fonts.google.com/specimen/DM+Sans |
| Manrope | SIL OFL | https://fonts.google.com/specimen/Manrope |
| Montserrat | SIL OFL | https://fonts.google.com/specimen/Montserrat |
| Poppins | SIL OFL | https://fonts.google.com/specimen/Poppins |
| Source Sans 3 | SIL OFL | https://fonts.google.com/specimen/Source+Sans+3 |
| Nunito Sans | SIL OFL | https://fonts.google.com/specimen/Nunito+Sans |
| Outfit | SIL OFL | https://fonts.google.com/specimen/Outfit |
| Lato | SIL OFL | https://fonts.google.com/specimen/Lato |

Latin and Latin Extended `.woff2` files ship in `public/build/assets/`, built from [Fontsource](https://fontsource.org) packages by `bin/build-fonts.mjs`. The theme makes no requests to Google Fonts. SIL Open Font License 1.1: https://openfontlicense.org

## Images

- House mark and horizontal lockup SVG — original, GPLv2 or later
  - Theme: `public/images/brand/acreline-mark.svg`, `acreline-lockup.svg`
  - Docs pack: `docs/marketplace/assets/` (same files)
- Fictional partner lockups — original, GPLv2 or later
  - Theme: `public/images/partners/*.svg` (Sample Credit Union, County Title Co., North Ridge Inspect, Mill Creek Lending, Oak Hollow Photo, Borough Insurance). Not real MLS or brokerage marks.
- Header / footer house mark — original SVG language, GPLv2 or later
- `screenshot.png` — capture of the concept homepage (1200×900)
- Homepage default still — `HeroImage::DEFAULT` (`images.unsplash.com/photo-1570129477492-45c003edd2be`, Unsplash License). Used at seed time only: the demo importer downloads it into the Media Library as "Hero · home". Pages never hotlink it; **do not** copy the binary into `public/`
- Documentation screenshots (`docs/marketplace/screenshots/`) — captures of the seeded concept site for ThemeForest extra item images
- Listing / agent / blog Unsplash photos (Unsplash License) — downloaded into the Media Library by the demo importer (since 1.6.0), never hotlinked and never bundled in `acreline.zip`

## Companion plugin

- Acreline Core — Matt Hummel — GPLv2 or later (`plugins/acreline-core`)
