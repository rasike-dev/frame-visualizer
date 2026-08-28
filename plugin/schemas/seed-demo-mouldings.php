<?php
/**
 * WP-CLI helper: seed illustrative demo mouldings.
 *
 * Usage (on the WordPress host):
 *   wp eval-file wp-content/plugins/phoenix-frame-visualiser/schemas/seed-demo-mouldings.php
 *
 * @package PhoenixFrameVisualiser
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit( "Run via WP-CLI eval-file inside WordPress.\n" );
}

if ( ! class_exists( 'PFV_Moulding_Seeder' ) ) {
	exit( "Phoenix Frame Visualiser plugin is not active.\n" );
}

$force = in_array( '--force', $GLOBALS['argv'] ?? array(), true );
$result = PFV_Moulding_Seeder::seed_demo( $force );
echo wp_json_encode( $result, JSON_PRETTY_PRINT ) . "\n";
