resource "random_id" "project_suffix" {
  byte_length = 2
}

resource "google_project" "demo" {
  name            = var.project_name
  project_id      = "${var.project_id_prefix}-${random_id.project_suffix.hex}"
  org_id          = var.folder_id == "" ? var.org_id : null
  folder_id       = var.folder_id == "" ? null : var.folder_id
  billing_account = var.billing_account
  labels          = var.labels

  auto_create_network = false
  deletion_policy     = "DELETE"
}

locals {
  required_services = [
    "cloudresourcemanager.googleapis.com",
    "serviceusage.googleapis.com",
    "cloudbilling.googleapis.com",
    "compute.googleapis.com",
    "iam.googleapis.com",
    "iamcredentials.googleapis.com",
    "iap.googleapis.com",
    "oslogin.googleapis.com",
    "billingbudgets.googleapis.com",
  ]
}

resource "google_project_service" "services" {
  for_each = toset(local.required_services)

  project            = google_project.demo.project_id
  service            = each.value
  disable_on_destroy = false
}

resource "time_sleep" "after_apis" {
  create_duration = "45s"

  depends_on = [google_project_service.services]
}

resource "google_billing_budget" "demo" {
  count = var.quota_project != "" ? 1 : 0

  billing_account = var.billing_account
  display_name    = "Phoenix FV Demo monthly cap"

  budget_filter {
    projects = ["projects/${google_project.demo.number}"]
  }

  amount {
    specified_amount {
      currency_code = "USD"
      units         = tostring(var.budget_amount_usd)
    }
  }

  threshold_rules {
    threshold_percent = 0.5
  }

  threshold_rules {
    threshold_percent = 0.9
  }

  threshold_rules {
    threshold_percent = 1.0
  }

  depends_on = [google_project_service.services]
}
