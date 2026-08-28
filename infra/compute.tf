resource "random_password" "mysql" {
  length           = 24
  special          = true
  override_special = "-_"
}

resource "random_password" "wp_admin" {
  length           = 20
  special          = true
  override_special = "-_"
}

resource "google_service_account" "vm" {
  project      = google_project.demo.project_id
  account_id   = "pfv-demo-vm"
  display_name = "Phoenix FV demo VM"
  depends_on   = [time_sleep.after_apis]
}

resource "google_compute_network" "demo" {
  project                 = google_project.demo.project_id
  name                    = "pfv-demo"
  auto_create_subnetworks = false
  depends_on              = [time_sleep.after_apis]
}

resource "google_compute_subnetwork" "demo" {
  project       = google_project.demo.project_id
  name          = "pfv-demo-${var.region}"
  ip_cidr_range = "10.10.0.0/24"
  region        = var.region
  network       = google_compute_network.demo.id
}

# IAP TCP forwarding source range. SSH is not opened to the internet.
resource "google_compute_firewall" "iap_ssh" {
  project = google_project.demo.project_id
  name    = "pfv-allow-iap-ssh"
  network = google_compute_network.demo.name

  allow {
    protocol = "tcp"
    ports    = ["22"]
  }

  source_ranges = ["35.235.240.0/20"]
  target_tags   = ["pfv-demo"]
}

resource "google_compute_firewall" "http_https" {
  project = google_project.demo.project_id
  name    = "pfv-allow-http-https"
  network = google_compute_network.demo.name

  allow {
    protocol = "tcp"
    ports    = ["80", "443"]
  }

  source_ranges = ["0.0.0.0/0"]
  target_tags   = ["pfv-demo"]
}

locals {
  bootstrap_script = templatefile("${path.module}/templates/bootstrap.sh.tftpl", {
    mysql_password    = random_password.mysql.result
    wp_admin_user     = var.wp_admin_user
    wp_admin_password = random_password.wp_admin.result
    wp_admin_email    = var.admin_email
    demo_hostname     = var.demo_hostname
    enquiry_email     = var.admin_email
  })
}

resource "google_compute_instance" "demo" {
  project      = google_project.demo.project_id
  name         = "pfv-demo"
  machine_type = var.machine_type
  zone         = var.zone
  tags         = ["pfv-demo"]
  labels       = var.labels

  boot_disk {
    initialize_params {
      image = "debian-cloud/debian-12"
      size  = var.disk_gb
      type  = "pd-standard"
    }
  }

  network_interface {
    subnetwork = google_compute_subnetwork.demo.id
    access_config {}
  }

  service_account {
    email  = google_service_account.vm.email
    scopes = ["https://www.googleapis.com/auth/logging.write"]
  }

  metadata = {
    enable-oslogin = "TRUE"
    # Debian GCE images run this guest-agent hook; cloud-init user-data is not reliable here.
    startup-script = local.bootstrap_script
  }

  allow_stopping_for_update = true

  shielded_instance_config {
    enable_secure_boot          = true
    enable_vtpm                 = true
    enable_integrity_monitoring = true
  }
}

resource "google_project_iam_member" "iap_tunnel" {
  project = google_project.demo.project_id
  role    = "roles/iap.tunnelResourceAccessor"
  member  = "user:${var.admin_email}"
}

resource "google_project_iam_member" "os_admin_login" {
  project = google_project.demo.project_id
  role    = "roles/compute.osAdminLogin"
  member  = "user:${var.admin_email}"
}

resource "google_project_iam_member" "instance_viewer" {
  project = google_project.demo.project_id
  role    = "roles/compute.viewer"
  member  = "user:${var.admin_email}"
}

resource "google_service_account_iam_member" "vm_sa_user" {
  service_account_id = google_service_account.vm.name
  role               = "roles/iam.serviceAccountUser"
  member             = "user:${var.admin_email}"
}
