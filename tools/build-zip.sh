#!/usr/bin/env bash
#
# Package the theme as an installable WordPress zip.
#
#   ./tools/build-zip.sh          -> dist/colophon-<version>.zip
#
# The archive contains a single top-level `colophon/` directory, which is what
# Appearance > Themes > Add New > Upload Theme expects.

set -euo pipefail

root="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
theme="$root/colophon"
version="$(grep -m1 '^Version:' "$theme/style.css" | sed 's/Version:[[:space:]]*//' | tr -d '\r')"
out="$root/dist/colophon-${version}.zip"

mkdir -p "$root/dist"
rm -f "$out"

cd "$root"
zip -r -q "$out" colophon \
  -x '*.DS_Store' \
  -x '*/.git/*' \
  -x '*/node_modules/*'

printf 'Built %s (%s)\n' "$out" "$(du -h "$out" | cut -f1)"
