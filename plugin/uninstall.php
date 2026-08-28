<?php
/**
 * Plugin uninstall: remove settings only. Catalogue/enquiry tables are not created in 0.1.0.
 *
 * @package PhoenixFrameVisualiser
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'pfv_settings' );
delete_option( 'pfv_schema_version' );

$role = get_role( 'administrator' );
if ( $role ) {
	$role->remove_cap( 'manage_phoenix_visualiser' );
}

remove_role( 'pfv_manager' );
