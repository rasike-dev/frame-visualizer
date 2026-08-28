terraform {
  required_version = ">= 1.6.0"

  required_providers {
    google = {
      source  = "hashicorp/google"
      version = "~> 6.0"
    }
    random = {
      source  = "hashicorp/random"
      version = "~> 3.6"
    }
    time = {
      source  = "hashicorp/time"
      version = "~> 0.12"
    }
  }
}

# Org/billing operations use ADC from `gcloud auth application-default login`.
# Per-resource `project` is set after google_project.demo is created (no aliased
# provider, which cannot be configured with an unknown project_id at plan time).
# Billing Budgets with user ADC needs a quota project; set quota_project after
# the demo project exists (avoids a provider ↔ google_project cycle).
provider "google" {
  region                = var.region
  zone                  = var.zone
  user_project_override = var.quota_project != ""
  billing_project       = var.quota_project != "" ? var.quota_project : null
}
