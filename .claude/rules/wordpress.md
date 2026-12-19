# WordPress standards (wp-dev-kit)

Security lives in `wp-review.md`, accessibility (WCAG 2.2 AA) in `accessibility.md`, prefixes and text domain (`acreline`) in `marketplace.md` §8.4. This file covers the rest.

## Coding standards
- Follow https://developer.wordpress.org/coding-standards/wordpress-coding-standards/. `phpcs` (config: `phpcs.xml.dist`) must report 0 errors on PHP files you touched. Pint owns formatting; WPCS owns security, i18n and WP API usage.
- In Claude Code, a hook runs phpcs after every PHP edit. Fix what it reports.
- Never add `phpcs:ignore` without a comment saying why.

## theme.json
- Keep `"$schema": "https://schemas.wp.org/trunk/theme.json"` and `"version": 3`. Only use keys from https://developer.wordpress.org/block-editor/reference-guides/theme-json-reference/theme-json-living/. If unsure, check; don't invent settings.
- Palette rules (hex, `custom: true`, `disableTailwindColors`) are in `theme-sage.md`.

## Accessibility claims
- Never claim "this is accessible". Say what you tested (pa11y / axe / Lighthouse) and that a manual keyboard + VoiceOver pass is still needed.

## Before a PR
- Run `wp-review`, `phpcs`, `composer analyse` (PHPStan), `vendor/bin/pint --test` and `npm run build`, then ask the `wp-security-reviewer` subagent to review the diff.
- One tool writes, a different tool reviews (Claude GitHub Action / CodeRabbit). Matt approves anything that ships.
