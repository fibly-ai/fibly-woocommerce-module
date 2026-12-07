#!/usr/bin/env bash
# Builds fibly.zip with the plugin in a top-level fibly/ folder.
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
BUILD="$ROOT/build"

rm -rf "$BUILD" "$ROOT/fibly.zip"
mkdir -p "$BUILD/fibly/languages"
cp "$ROOT/fibly.php" "$ROOT/uninstall.php" "$ROOT/readme.txt" "$ROOT/LICENSE" "$BUILD/fibly/"
cp "$ROOT"/languages/*.pot "$ROOT"/languages/*.po "$ROOT"/languages/*.mo "$BUILD/fibly/languages/"

(cd "$BUILD" && zip -qr "$ROOT/fibly.zip" fibly)
rm -rf "$BUILD"
echo "Built $ROOT/fibly.zip"
