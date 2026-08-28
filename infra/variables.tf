variable "org_id" {
  description = "Numeric Google Cloud organization ID that will own the demo project."
  type        = string
}

variable "billing_account" {
  description = "Billing account ID (XXXXXX-XXXXXX-XXXXXX) linked to the demo project."
  type        = string
}

variable "folder_id" {
  description = "Optional folder ID. If set, the project is created in the folder instead of the org root."
  type        = string
  default     = ""
}

variable "project_id_prefix" {
  description = "Prefix for the globally unique project ID. A short random suffix is appended."
  type        = string
  default     = "phoenix-fv-demo"
}

variable "project_name" {
  description = "Human-readable GCP project name."
  type        = string
  default     = "Phoenix FV Demo"
}

variable "region" {
  description = "Must be a Compute Engine Free Tier region: us-central1, us-west1, or us-east1."
  type        = string
  default     = "us-central1"
}

variable "zone" {
  type    = string
  default = "us-central1-a"
}

variable "machine_type" {
  description = "e2-micro is the Free Tier baseline. Use e2-small if 1 GB RAM is too tight."
  type        = string
  default     = "e2-micro"
}

variable "disk_gb" {
  description = "Standard persistent disk size. Keep at or below 30 GB for Free Tier disk allowance."
  type        = number
  default     = 20
}

variable "admin_email" {
  description = "Google account granted IAP tunnel + OS Login admin on the demo VM, and used as the WordPress admin email."
  type        = string
}

variable "wp_admin_user" {
  type    = string
  default = "pfvadmin"
}

variable "demo_hostname" {
  description = "Optional DNS name pointing at the VM. When set, cloud-init requests a Let's Encrypt certificate."
  type        = string
  default     = ""
}

variable "budget_amount_usd" {
  description = "Monthly billing budget alert for this project only."
  type        = number
  default     = 5
}

variable "quota_project" {
  description = "Project used as the ADC quota project for the Billing Budgets API. Leave empty on first apply, then set to the created project_id and re-apply."
  type        = string
  default     = ""
}

variable "labels" {
  type = map(string)
  default = {
    env        = "demo"
    app        = "frame-visualiser"
    managed-by = "terraform"
  }
}
