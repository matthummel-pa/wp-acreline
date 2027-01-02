# Acreline on WordPress 7.2

**Date:** January 2, 2027
**Result:** 1.6.3 failed. 1.6.4 passed.
**Tested by:** Claude Code, for Matt Hummel

## Versions

| | |
| --- | --- |
| WordPress | 7.2, clean install |
| Acreline | 1.6.3 (first run), then 1.6.4, Free and Pro zips from `bin/build-theme-zip.sh` |
| Acreline Core / child theme | 1.0.2 / 1.0.0 |
| PHP / database | 8.3.6 / MariaDB 10.11.14 |
| Browser | Chromium, run by Playwright |
| Debug | `WP_DEBUG` and `WP_DEBUG_LOG` on |

## Method

1. Install the Free zip, activate it, and load the demo content with `wp ks seed`. That trashes the untouched Sample Page, so publish a page with the slug `sample-page` made of core blocks (paragraph, heading, list, quote, table).
2. Run `tests/browser/compat.mjs`. It opens 17 pages at 320, 768 and 1280px, runs axe-core with the WCAG 2.2 A and AA rules, inserts the blocks and patterns in the editor, opens the Media Library from an Image block, and opens the admin screens.
3. Install the Pro zip with Freemius switched off and Acreline Core active, and run the same test.
4. Do the steps below by script, and read the debug log.

## Results

| Check | 1.6.3 | 1.6.4 |
| --- | --- | --- |
| Automated checks, Free, Freemius on | 373 passed, 61 failed | 434 passed, 0 failed |
| Automated checks, Pro, Freemius off, Core active | not run | 434 passed, 0 failed |
| Media Library opens from an Image block | **failed** | passed |
| Menus, Widgets, Customize and Theme Settings are in the menu on a new install | **failed** | passed |
| A new Free install offers Skip, not a license key screen | **failed** | passed |
| Demo loading keeps an edited "Sample Page" and trashes an untouched "Hello world!" | **failed** (from the code) | passed |
| Showing request creates a booking | not run | passed |
| Contact form shows its confirmation | not run | passed on the demo; mail delivery not tested |
| Block Generator saves a block and the page shows it (Pro) | not run | passed |
| Child theme: home, listings, contact, a plain page, search, 404 | not run | passed |
| PHP errors or notices from the theme | none found | none found |

Many of the 61 failures are one fault repeated across three page sizes. The Media Library and menu faults are in the theme and were not traced to WordPress 7.2.

1.6.3 already said "Tested up to: 7.2". This is the first recorded run behind that line.

## Limits

- One server, one browser engine. Safari, Firefox and real phones were not tested.
- The network was closed, so opting in to Freemius, activating a license, update checks and avatars were not tested. The Pro run had Freemius switched off.
- No other plugins were active, apart from Acreline Core in the Pro run.
- Automated accessibility checks find only some problems. A manual keyboard and VoiceOver pass is still needed.
- Upgrades from an older live site were not tested.
