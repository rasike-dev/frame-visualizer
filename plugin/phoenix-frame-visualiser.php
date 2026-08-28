<?php
/**
 * Plugin Name:       Phoenix Frame Visualiser
 * Plugin URI:        https://phoenixframing.co.uk/frame-visualiser/
 * Description:       Customer-facing frame visualiser for Phoenix Art & Framing. Browser-side preview, size-based price guidance, and quotation enquiry. Portable between the GCP demo host and IONOS WordPress production.
 * Version:           0.3.4
 * Requires at least: 6.4
 * Requires PHP:      8.2
 * Author:            Phoenix Art & Framing
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       phoenix-frame-visualiser
 *
 * @package PhoenixFrameVisualiser
 */

defined( 'ABSPATH' ) || exit;

define( 'PFV_VERSION', '0.3.4' );
define( 'PFV_SCHEMA_VERSION', 2 );
define( 'PFV_PLUGIN_FILE', __FILE__ );
define( 'PFV_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'PFV_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'PFV_REST_NAMESPACE', 'pfv/v1' );

require_once PFV_PLUGIN_DIR . 'src/php/class-settings.php';
require_once PFV_PLUGIN_DIR . 'src/php/class-post-types.php';
require_once PFV_PLUGIN_DIR . 'src/php/class-moulding-repository.php';
require_once PFV_PLUGIN_DIR . 'src/php/class-moulding-admin.php';
require_once PFV_PLUGIN_DIR . 'src/php/class-moulding-seeder.php';
require_once PFV_PLUGIN_DIR . 'src/php/class-activator.php';
require_once PFV_PLUGIN_DIR . 'src/php/class-rest.php';
require_once PFV_PLUGIN_DIR . 'src/php/class-admin.php';
require_once PFV_PLUGIN_DIR . 'src/php/class-shortcode.php';
require_once PFV_PLUGIN_DIR . 'src/php/class-plugin.php';

register_activation_hook( PFV_PLUGIN_FILE, array( 'PFV_Activator', 'activate' ) );
register_deactivation_hook( PFV_PLUGIN_FILE, array( 'PFV_Activator', 'deactivate' ) );

add_action(
	'plugins_loaded',
	static function () {
		PFV_Plugin::instance()->init();
	}
);
