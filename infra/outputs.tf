output "project_id" {
  value = google_project.demo.project_id
}

output "project_number" {
  value = google_project.demo.number
}

output "zone" {
  value = var.zone
}

output "instance_name" {
  value = google_compute_instance.demo.name
}

output "external_ip" {
  value = google_compute_instance.demo.network_interface[0].access_config[0].nat_ip
}

output "demo_url" {
  value = var.demo_hostname != "" ? "https://${var.demo_hostname}" : "http://${google_compute_instance.demo.network_interface[0].access_config[0].nat_ip}"
}

output "wp_admin_url" {
  value = var.demo_hostname != "" ? "https://${var.demo_hostname}/wp-admin/" : "http://${google_compute_instance.demo.network_interface[0].access_config[0].nat_ip}/wp-admin/"
}

output "wp_admin_user" {
  value = var.wp_admin_user
}

output "wp_admin_password" {
  value     = random_password.wp_admin.result
  sensitive = true
}

output "ssh_command" {
  value = "gcloud compute ssh ${google_compute_instance.demo.name} --project=${google_project.demo.project_id} --zone=${var.zone} --tunnel-through-iap"
}

output "budget_name" {
  value = try(google_billing_budget.demo[0].display_name, "not-created-set-quota_project-and-reapply")
}
