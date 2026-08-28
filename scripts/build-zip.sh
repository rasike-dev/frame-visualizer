#!/usr/bin/env bash
# Build the portable WordPress plugin ZIP (no node_modules, no GCP libraries).
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
PLUGIN_DIR="${ROOT}/plugin"
DIST_DIR="${ROOT}/dist"

VERSION="$(grep -E '^\s+\* Version:' "${PLUGIN_DIR}/phoenix-frame-visualiser.php" | awk '{print $3}')"
if [[ -z "${VERSION}" ]]; then
  echo "Could not read plugin version from phoenix-frame-visualiser.php" >&2
  exit 1
fi

echo "Building frontend (plugin ${VERSION})..."
(
  cd "${PLUGIN_DIR}"
  if [[ -f package-lock.json ]]; then
    npm ci
  else
    npm install
  fi
  npm run typecheck
  npm run build
)

if [[ ! -f "${PLUGIN_DIR}/assets/visualiser.js" ]]; then
  echo "Frontend build did not produce assets/visualiser.js" >&2
  exit 1
fi

STAGE="$(mktemp -d)"
trap 'rm -rf "${STAGE}"' EXIT
BUNDLE="${STAGE}/phoenix-frame-visualiser"

mkdir -p "${BUNDLE}/src" "${BUNDLE}/assets" "${DIST_DIR}"

cp "${PLUGIN_DIR}/phoenix-frame-visualiser.php" "${BUNDLE}/"
cp "${PLUGIN_DIR}/uninstall.php" "${BUNDLE}/"
cp "${PLUGIN_DIR}/readme.txt" "${BUNDLE}/"
cp -R "${PLUGIN_DIR}/src/php" "${BUNDLE}/src/php"
cp -R "${PLUGIN_DIR}/schemas" "${BUNDLE}/schemas"
cp -R "${PLUGIN_DIR}/assets/." "${BUNDLE}/assets/"
rm -f "${BUNDLE}/assets/.gitkeep"

# Guardrail: the portable ZIP must never include GCP client libraries.
if grep -RIn --exclude-dir=node_modules -E 'google/cloud|google\\\\Cloud|googleapis' "${BUNDLE}" >/dev/null 2>&1; then
  echo "Refusing to package GCP client libraries into the plugin ZIP." >&2
  exit 1
fi

ZIP_NAME="phoenix-frame-visualiser-${VERSION}.zip"
(
  cd "${STAGE}"
  zip -qr "${DIST_DIR}/${ZIP_NAME}" phoenix-frame-visualiser
)

(
  cd "${DIST_DIR}"
  if command -v shasum >/dev/null 2>&1; then
    shasum -a 256 "${ZIP_NAME}" > "${ZIP_NAME}.sha256"
  else
    sha256sum "${ZIP_NAME}" > "${ZIP_NAME}.sha256"
  fi
)

echo "Wrote ${DIST_DIR}/${ZIP_NAME}"
echo "Checksum ${DIST_DIR}/${ZIP_NAME}.sha256"
