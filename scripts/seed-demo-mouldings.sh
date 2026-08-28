#!/usr/bin/env bash
# Seed illustrative demo mouldings on the GCP WordPress demo VM.
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
# shellcheck disable=SC1091
source "${ROOT}/scripts/lib.sh"

FORCE="${1:-}"
SSH=(gcloud compute ssh "${GCP_INSTANCE}"
  --project="${GCP_PROJECT_ID}"
  --zone="${GCP_ZONE}"
  --tunnel-through-iap
  --quiet)

echo "Seeding demo mouldings on ${GCP_INSTANCE}..."
if [[ "${FORCE}" == "--force" ]]; then
  "${SSH[@]}" --command "sudo -u www-data wp option delete pfv_demo_mouldings_seeded --path=/var/www/html || true"
fi

"${SSH[@]}" --command "sudo -u www-data wp eval 'echo wp_json_encode(PFV_Moulding_Seeder::seed_demo($([[ \"${FORCE}\" == \"--force\" ]] && echo true || echo false)));' --path=/var/www/html"

echo "Done. Reload the visualiser page to browse the demo catalogue."
