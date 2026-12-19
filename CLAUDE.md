@AGENTS.md

# Claude notes

Claude Code is the only agent setup for this repo. `.claude/rules/` (always-on, or path-scoped with `paths:`) and `.claude/skills/` (on request) are the only source: edit them directly. Rules for every project (review, WordPress, Sage, a11y, git) live in `~/.claude/rules/` from wp-dev-kit. When an agent repeats a mistake, fix the rule here.

## Workflow

- `/plan <idea>` — think it through before coding.
- `/review [PR#]` — senior WordPress review (uses the `wp-reviewer` subagent).
- `/ship` — checks, commit, push, PR.
- `wp-review` — WordPress Handbook checks on changed lines (CI: `python3 .github/scripts/wp-review`). Checklist: `.github/review-checklist.md`.
- Local WordPress: WordPress Studio (`studio wp …`, never plain `wp` against a Studio site). Clear Blade cache with `studio wp acorn view:clear` after template edits.
- Setting up a local site: follow the `wordpress-studio-setup` skill (`.claude/skills/wordpress-studio-setup/SKILL.md`; Studio on Mac, `bin/setup-wp.sh` on Linux/Cloud). Never run `studio site delete`.
- Free vs Pro: Pro code goes in `app/pro__premium_only/` only (`docs/FREEMIUS.md`).
