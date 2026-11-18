#!/usr/bin/env bash
#
# Zip the demo-only purchase bar. Never upload this to Freemius or into the buyer theme.
#
# Usage: bin/pack-demo-bar.sh
#
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
OUT="${OUT:-$ROOT/dist-theme}"
STAGE="$(mktemp -d)"
SLUG="acreline-demo-bar"

mkdir -p "$STAGE/$SLUG" "$OUT"
cp -a "$ROOT/plugins/$SLUG/." "$STAGE/$SLUG/"
rm -f "$OUT/$SLUG.zip"
( cd "$STAGE" && zip -rqX "$OUT/$SLUG.zip" "$SLUG" -x '*.DS_Store' )
rm -rf "$STAGE"

echo "==> Created $OUT/$SLUG.zip"
