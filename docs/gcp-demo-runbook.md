# GCP demonstration environment runbook

Phoenix Frame Visualiser uses **one portable WordPress plugin ZIP**. Google Cloud hosts a temporary WordPress VM for stakeholder demonstration and UAT. Production remains the client’s existing IONOS WordPress site. Do not copy the demo database onto production.

## What this environment is

| Item | Value |
| --- | --- |
| Purpose | DEMO/UAT only |
| Topology | 1 × `e2-micro` VM, 20 GB `pd-standard`, MariaDB on the same VM |
| Region | `us-central1` (Free Tier eligible, with `us-west1` / `us-east1`) |
| Public ports | TCP 80 and 443 |
| SSH | Identity-Aware Proxy only (`35.235.240.0/20`). Port 22 is not open to the internet |
| Application runtime | Nginx, PHP-FPM 8.2, WordPress, WP-CLI |
| Not provisioned | Cloud SQL, Cloud Run, GKE, Redis, load balancer, Cloud CDN, Cloud Storage as app storage |

The plugin must not import Google Cloud client libraries. Node.js is used only to compile the frontend.

## Prerequisites

- `gcloud` authenticated as a user who can create projects in the org (`roles/resourcemanager.projectCreator`) and attach billing (`roles/billing.user`)
- Application Default Credentials: `gcloud auth application-default login`
- Terraform >= 1.6
- Node.js 22 (for the plugin ZIP build)
- Optional: a DNS `A` record if you want Let’s Encrypt on the demo host

Confirm org and billing:

```bash
gcloud organizations list
gcloud billing accounts list
gcloud auth list
```

## 1. Create the demo project and VM

```bash
cd infra
cp terraform.tfvars.example terraform.tfvars   # if you do not already have one
# Set org_id, billing_account, admin_email
terraform init
terraform apply
terraform output
terraform output -raw wp_admin_password
```

Apply typically takes a few minutes for APIs and the VM. WordPress bootstrap via the instance `startup-script` takes longer on `e2-micro` (often 8–15 minutes). The VM writes `/var/lib/pfv/ready` when Nginx + WordPress are up.

On Google Debian images the guest agent runs **`startup-script`**, not cloud-init `user-data`. Re-apply after changing the bootstrap script, then reboot the VM so it runs again (`gcloud compute instances reset pfv-demo ...`).

After the first apply, set `quota_project` in `terraform.tfvars` to the new `project_id` and apply again. That creates the USD 5 billing budget (the Billing Budgets API requires a quota project when using user ADC).

Useful outputs: `project_id`, `demo_url`, `wp_admin_url`, `wp_admin_user`, `ssh_command`.

If 1 GB RAM is too tight during a live demo, set `machine_type = "e2-small"` and apply again. That leaves Free Tier.

## 2. Build and install the plugin

From the repository root:

```bash
./scripts/build-zip.sh
./scripts/deploy-demo.sh
./scripts/smoke-demo.sh
```

`deploy-demo.sh` waits for `/var/lib/pfv/ready`, copies the ZIP through IAP, and runs `wp plugin install --activate`. That is the same artifact class IONOS will receive later.

Smoke checks:

- Visualiser page contains `#pfv-root`
- `GET /wp-json/pfv/v1/health` returns `"status":"ok"`
- `GET /wp-json/pfv/v1/bootstrap` returns feature flags

## 3. TLS (optional)

Leave `demo_hostname` empty to serve HTTP on the ephemeral public IP. If you need a stable stakeholder URL:

1. Reserve or note the current VM IP (`terraform output -raw external_ip`).
2. Create a DNS `A` record.
3. Set `demo_hostname` in `terraform.tfvars` and apply, **or** SSH in and run `certbot --nginx`.

Stopping the VM can change an ephemeral IP. Keep the instance running during the demo window, or later attach a reserved address.

## 4. Day-to-day operations

SSH:

```bash
gcloud compute ssh pfv-demo --project="$(terraform -chdir=infra output -raw project_id)" \
  --zone=us-central1-a --tunnel-through-iap
```

Bootstrap log: `sudo tail -n 200 /var/log/pfv-bootstrap.log`

WordPress debug log: `/var/www/html/wp-content/debug.log` (display of PHP errors is off).

Stop to save money (IP may change):

```bash
gcloud compute instances stop pfv-demo --project=PROJECT_ID --zone=us-central1-a
```

Tear down the whole demo:

```bash
cd infra && terraform destroy
```

## 5. Cost guardrails

- Machine: `e2-micro`; disk: 20 GB standard HDD
- Monthly billing budget alert: USD 5 (see `google_billing_budget`)
- External IP and egress beyond the Free Tier 1 GB North America allowance are billable
- Do not add Cloud SQL, a load balancer, or extra VMs to this project

## 6. Production boundary

- Never export this WordPress database onto phoenixframing.co.uk
- Production install is: backup IONOS → install the **same versioned ZIP** → load Phoenix catalogue/settings → smoke test → point the existing visualiser link
- Enquiry email on this VM is the demo admin address. Phoenix’s mailbox is configured only on IONOS

## Troubleshooting

| Symptom | What to check |
| --- | --- |
| `terraform apply` cannot create the project | Org `projectCreator` and billing `user` on the active `gcloud` account |
| SSH times out | Confirm you used `--tunnel-through-iap` and that your user has `roles/iap.tunnelResourceAccessor` |
| Deploy waits then times out | `sudo tail /var/log/pfv-bootstrap.log` and `sudo journalctl -u google-startup-scripts -u cloud-init` |
| 502 from Nginx | PHP-FPM socket: `ls /run/php/` and `systemctl status php8.2-fpm` |
| Health URL 404 | Plugin not activated; re-run `./scripts/deploy-demo.sh` |
| Visualiser page has no UI | Frontend not in the ZIP; confirm `plugin/assets/visualiser.js` after `npm run build` |
