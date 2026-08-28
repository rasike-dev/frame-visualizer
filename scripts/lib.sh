#!/usr/bin/env bash
# Resolve demo VM connection details from Terraform outputs or environment.
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
INFRA_DIR="${ROOT}/infra"

if [[ -f "${ROOT}/.env" ]]; then
  # shellcheck disable=SC1091
  set -a
  source "${ROOT}/.env"
  set +a
fi

tf_output() {
  terraform -chdir="${INFRA_DIR}" output -raw "$1" 2>/dev/null || true
}

GCP_PROJECT_ID="${GCP_PROJECT_ID:-$(tf_output project_id)}"
GCP_ZONE="${GCP_ZONE:-$(tf_output zone)}"
GCP_INSTANCE="${GCP_INSTANCE:-$(tf_output instance_name)}"
DEMO_URL="${DEMO_URL:-$(tf_output demo_url)}"

if [[ -z "${GCP_PROJECT_ID}" || -z "${GCP_ZONE}" || -z "${GCP_INSTANCE}" ]]; then
  echo "Could not resolve GCP_PROJECT_ID / GCP_ZONE / GCP_INSTANCE." >&2
  echo "Apply Terraform in infra/ or set values in .env." >&2
  exit 1
fi

export GCP_PROJECT_ID GCP_ZONE GCP_INSTANCE DEMO_URL ROOT
