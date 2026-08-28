<?php
/**
 * Activation / deactivation hooks.
 *
 * @package PhoenixFrameVisualiser
 */

defined( 'ABSPATH' ) || exit;

class PFV_Activator {

	public static function activate() {
		$admin = get_role( 'administrator' );
		if ( $admin ) {
			$admin->add_cap( 'manage_phoenix_visualiser' );
		}

		add_role(
			'pfv_manager',
			__( 'Frame Visualiser Manager', 'phoenix-frame-visualiser' ),
			array(
				'read'                       => true,
				'upload_files'               => true,
				'manage_phoenix_visualiser'  => true,
			)
		);

		if ( false === get_option( PFV_Settings::OPTION_KEY, false ) ) {
			add_option( PFV_Settings::OPTION_KEY, PFV_Settings::defaults(), '', false );
		}

		update_option( 'pfv_schema_version', PFV_SCHEMA_VERSION, false );
		flush_rewrite_rules( false );

		// Seed illustrative demo catalogue when running in DEMO/UAT (idempotent).
		$settings = PFV_Settings::get();
		$env      = strtoupper( (string) $settings['environment'] );
		if ( false !== strpos( $env, 'DEMO' ) || false !== strpos( $env, 'UAT' ) ) {
			PFV_Moulding_Seeder::seed_demo();
		}
	}

	public static function deactivate() {
		flush_rewrite_rules( false );
	}
}
