# Phoenix Frame Visualiser

Custom WordPress plugin for Phoenix Art & Framing. Customers preview artwork in frames and mounts, see size-based price ranges, and submit a quotation enquiry. Production stays on the existing IONOS WordPress host. Google Cloud is a temporary demonstration / UAT environment only.

## Layout

| Path | Purpose |
| --- | --- |
| [`plugin/`](plugin/) | Portable WordPress plugin (PHP + React/Vite) |
| [`infra/`](infra/) | Terraform for the GCP demo project and VM |
| [`scripts/`](scripts/) | Build the plugin ZIP and deploy it to the demo VM |
| [`docs/`](docs/) | Proposal, technical design, and GCP demo runbook |

The same versioned plugin ZIP is installed on GCP (demo) and later on IONOS (production). Application code must not call GCP APIs.

## Quick start

1. Read [`docs/gcp-demo-runbook.md`](docs/gcp-demo-runbook.md).
2. Copy [`infra/terraform.tfvars.example`](infra/terraform.tfvars.example) to `infra/terraform.tfvars` and set org, billing, and admin email.
3. `cd infra && terraform init && terraform apply`
4. `./scripts/build-zip.sh && ./scripts/deploy-demo.sh && ./scripts/smoke-demo.sh`

## Runtime contract

- **Build time:** Node.js (Vite compiles React/TypeScript to static JS/CSS)
- **Run time:** WordPress + PHP 8.2+ + MariaDB + a standard browser
- **Not used in production:** Node, Docker, Cloud SQL, Cloud Run, GKE, Redis
