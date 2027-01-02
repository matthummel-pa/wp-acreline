#!/usr/bin/env bash
#
# Build installable WordPress theme packages.
#
#   dist-theme/acreline.zip       Acreline Pro. This is the zip uploaded to Freemius.
#   dist-theme/acreline-free.zip  The free version: the same files minus every path whose
#                                 name ends in __premium_only, which is what Freemius strips
#                                 when it generates the free version from the Pro upload.
#
# Both unzip to an `acreline/` folder. Sage ships compiled assets (public/build) and a
# production Composer autoloader so the target host needs no composer/npm.
#
# Usage:
#   bin/build-theme-zip.sh            # -> dist-theme/acreline.zip + acreline-free.zip
#   OUT=/tmp/pkg bin/build-theme-zip.sh
#
set -euo pipefail

THEME_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
SLUG="acreline"
OUT_DIR="${OUT:-$THEME_DIR/dist-theme}"
STAGE_PARENT="$(mktemp -d)"
STAGE="$STAGE_PARENT/$SLUG"
trap 'rm -rf "$STAGE_PARENT"' EXIT

echo "==> Building theme assets (npm run build)"
( cd "$THEME_DIR" && npm run build )

if [ ! -f "$THEME_DIR/public/build/manifest.json" ]; then
  echo "ERROR: public/build/manifest.json missing — asset build failed." >&2
  exit 1
fi

echo "==> Staging runtime files"
mkdir -p "$STAGE"
for item in app resources public functions.php index.php style.css screenshot.png \
            comments.php theme.json composer.json composer.lock LICENSE LICENSE.md \
            license.txt readme.txt CREDITS.md CHANGELOG.md languages packages; do
  if [ -e "$THEME_DIR/$item" ]; then
    cp -a "$THEME_DIR/$item" "$STAGE/$item"
  fi
done

echo "==> Installing production Composer dependencies (--no-dev)"
( cd "$STAGE" && composer install --no-dev --optimize-autoloader --no-interaction --no-progress )

# Keep the zip small enough for common host upload limits. Third-party test suites,
# fixtures, docs and CI config never run on a WordPress site; licenses stay.
echo "==> Pruning vendor/ files that never run on a site"
find "$STAGE/vendor" -mindepth 3 \( -type d -o -type f \) \
  \( -name tests -o -name Tests -o -name test -o -name __fixtures__ -o -name docs -o -name .git -o -name .github -o -name examples \) \
  -prune -exec rm -rf {} +
find "$STAGE/vendor" -type f \
  \( \( -iname '*.md' ! -iname 'licen[cs]e*' \) -o -name 'phpunit.xml*' -o -name 'phpstan*.neon*' -o -name 'psalm*.xml' \
     -o -name '.gitattributes' -o -name '.gitignore' -o -name '.editorconfig' \) -delete
# Fail the build if pruning removed a file Composer loads (classmap or always-loaded files).
php -r '
  $missing = [];
  foreach (["autoload_classmap.php", "autoload_files.php"] as $name) {
    $path = $argv[1]."/".$name;
    if (! is_file($path)) continue;
    $missing = array_merge($missing, array_filter(require $path, fn ($file) => ! is_file($file)));
  }
  if ($missing) { fwrite(STDERR, "ERROR: pruned autoloaded files:\n".implode("\n", array_slice($missing, 0, 10))."\n"); exit(1); }
' "$STAGE/vendor/composer"

echo "==> Creating Pro zip"
mkdir -p "$OUT_DIR"
ZIP="$OUT_DIR/$SLUG.zip"
rm -f "$ZIP"
( cd "$STAGE_PARENT" && zip -rq9X "$ZIP" "$SLUG" -x '*.DS_Store' )

echo "==> Creating free zip (no __premium_only paths)"
FREE_ZIP="$OUT_DIR/$SLUG-free.zip"
rm -f "$FREE_ZIP"
# Only the theme's own app/ and resources/ hold Pro code; vendor/ is third-party.
find "$STAGE/app" "$STAGE/resources" -depth -name '*__premium_only*' -exec rm -rf {} +
if find "$STAGE" -path "$STAGE/vendor" -prune -o -name '*__premium_only*' -print | grep -q .; then
  echo "ERROR: __premium_only paths outside app/ or resources/ are not stripped by this script." >&2
  exit 1
fi
# Freemius makes the same change in the free version it generates. Without it, a free
# install opens on "enter your license key".
sed -i.bak "s/'is_premium' => true,/'is_premium' => false,/" "$STAGE/functions.php" && rm "$STAGE/functions.php.bak"
grep -q "'is_premium' => false," "$STAGE/functions.php" || { echo "ERROR: is_premium not switched off in the free zip" >&2; exit 1; }
( cd "$STAGE_PARENT" && zip -rq9X "$FREE_ZIP" "$SLUG" -x '*.DS_Store' )
rm -rf "$STAGE_PARENT"

echo "==> Created $ZIP ($(du -h "$ZIP" | cut -f1))"
echo "==> Created $FREE_ZIP ($(du -h "$FREE_ZIP" | cut -f1))"
echo "    Install with: wp theme install \"$ZIP\" --activate"
echo "    or upload via WP Admin -> Appearance -> Themes -> Add New -> Upload Theme"
