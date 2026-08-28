#!/usr/bin/env bash
# Smoke-check the GCP demo WordPress + plugin without logging in as a customer.
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
# shellcheck disable=SC1091
source "${ROOT}/scripts/lib.sh"

if [[ -z "${DEMO_URL}" ]]; then
  echo "DEMO_URL is empty." >&2
  exit 1
fi

fail=0
check() {
  local name="$1"
  local url="$2"
  local needle="$3"
  echo "GET ${url}"
  body="$(curl -fsSL --max-time 30 "${url}" || true)"
  if [[ -z "${body}" ]]; then
    echo "  FAIL ${name}: empty or error response" >&2
    fail=1
    return
  fi
  if [[ -n "${needle}" && "${body}" != *"${needle}"* ]]; then
    echo "  FAIL ${name}: response did not contain '${needle}'" >&2
    fail=1
    return
  fi
  echo "  ok ${name}"
}

check "homepage/visualiser page" "${DEMO_URL}/" "pfv-root"
check "health endpoint" "${DEMO_URL}/wp-json/pfv/v1/health" '"status":"ok"'
check "bootstrap endpoint" "${DEMO_URL}/wp-json/pfv/v1/bootstrap" 'featureProfile'
check "mouldings catalogue" "${DEMO_URL}/wp-json/pfv/v1/mouldings" '"items"'

if [[ "${fail}" -ne 0 ]]; then
  echo "Smoke checks failed." >&2
  exit 1
fi

echo "Smoke checks passed against ${DEMO_URL}"
