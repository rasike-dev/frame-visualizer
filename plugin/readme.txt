=== Phoenix Frame Visualiser ===
Contributors: phoenix-art-framing
Requires at least: 6.4
Tested up to: 6.7
Requires PHP: 8.2
Stable tag: 0.2.0
License: GPLv2 or later

Browser-side frame visualiser for Phoenix Art & Framing. Same ZIP for GCP demo and IONOS production.

== Description ==

Customers upload artwork, enter dimensions, preview frame and mount combinations, see a Phoenix-defined size-based price range, and submit a quotation enquiry.

This 0.1.0 scaffold ships the shortcode, REST bootstrap/health endpoints, feature flags, and a placeholder UI. Canvas rendering and catalogue administration follow in later releases.

== Installation ==

1. Build the frontend (`npm ci && npm run build` in `/plugin`) or use the versioned ZIP from `scripts/build-zip.sh`.
2. Install and activate the plugin ZIP in WordPress.
3. Add the `[phoenix_frame_visualiser]` shortcode to a page.

== Changelog ==

= 0.2.0 =
* Moulding catalogue module with REST API, admin CPT, and illustrative demo seed.
