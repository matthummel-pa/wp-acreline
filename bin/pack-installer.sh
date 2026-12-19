#!/usr/bin/env bash
#
# Zip the Acreline Installer plugin. Buyers whose host rejects the ~14 MB theme upload
# install this small plugin instead; it downloads acreline-free.zip server to server.
#
# Usage: bin/pack-installer.sh   # -> dist-theme/acreline-installer.zip
#
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
OUT="${OUT:-$ROOT/dist-theme}"
STAGE="$(mktemp -d)"
SLUG="acreline-installer"

mkdir -p "$STAGE/$SLUG" "$OUT"
cp -a "$ROOT/plugins/$SLUG/." "$STAGE/$SLUG/"
rm -f "$OUT/$SLUG.zip"
( cd "$STAGE" && zip -rq9X "$OUT/$SLUG.zip" "$SLUG" -x '*.DS_Store' )
rm -rf "$STAGE"

echo "==> Created $OUT/$SLUG.zip ($(du -h "$OUT/$SLUG.zip" | cut -f1))"
