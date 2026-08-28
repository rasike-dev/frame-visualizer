#!/usr/bin/env bash
# Install the versioned plugin ZIP onto the GCP WordPress demo VM via IAP + WP-CLI.
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
# shellcheck disable=SC1091
source "${ROOT}/scripts/lib.sh"

ZIP="$(ls -1t "${ROOT}/dist"/phoenix-frame-visualiser-*.zip 2>/dev/null | head -n1 || true)"
if [[ -z "${ZIP}" ]]; then
  echo "No plugin ZIP found; building one..."
  "${ROOT}/scripts/build-zip.sh"
  ZIP="$(ls -1t "${ROOT}/dist"/phoenix-frame-visualiser-*.zip | head -n1)"
fi

echo "Using artifact ${ZIP}"
echo "Waiting for WordPress bootstrap on ${GCP_INSTANCE} (${GCP_PROJECT_ID} / ${GCP_ZONE})..."

SSH=(gcloud compute ssh "${GCP_INSTANCE}"
  --project="${GCP_PROJECT_ID}"
  --zone="${GCP_ZONE}"
  --tunnel-through-iap
  --quiet)

deadline=$((SECONDS + 1200))
until "${SSH[@]}" --command 'test -f /var/lib/pfv/ready'; do
  if (( SECONDS >= deadline )); then
    echo "Timed out waiting for /var/lib/pfv/ready on the demo VM." >&2
    echo "Inspect bootstrap logs with:" >&2
    echo "  ${SSH[*]} --command 'sudo tail -n 100 /var/log/pfv-bootstrap.log'" >&2
    exit 1
  fi
  echo "  bootstrap not finished yet; retrying in 20s..."
  sleep 20
done

REMOTE_ZIP="/tmp/$(basename "${ZIP}")"
gcloud compute scp "${ZIP}" "${GCP_INSTANCE}:${REMOTE_ZIP}" \
  --project="${GCP_PROJECT_ID}" \
  --zone="${GCP_ZONE}" \
  --tunnel-through-iap \
  --quiet

"${SSH[@]}" --command "set -euo pipefail
sudo -u www-data wp plugin is-installed phoenix-frame-visualiser --path=/var/www/html && \
  sudo -u www-data wp plugin deactivate phoenix-frame-visualiser --path=/var/www/html || true
sudo -u www-data wp plugin install '${REMOTE_ZIP}' --activate --force --path=/var/www/html
sudo -u www-data wp rewrite flush --path=/var/www/html
rm -f '${REMOTE_ZIP}'
"

echo "Plugin installed on ${DEMO_URL:-the demo VM}."
echo "Next: ./scripts/smoke-demo.sh"
