<?php
/**
 * Plugin bootstrapper.
 *
 * @package PhoenixFrameVisualiser
 */

defined( 'ABSPATH' ) || exit;

class PFV_Plugin {

	/**
	 * @var PFV_Plugin|null
	 */
	private static $instance = null;

	/**
	 * @return PFV_Plugin
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	public function init() {
		load_plugin_textdomain( 'phoenix-frame-visualiser', false, dirname( plugin_basename( PFV_PLUGIN_FILE ) ) . '/languages' );

		( new PFV_Post_Types() )->register();
		( new PFV_Moulding_Admin() )->register();
		( new PFV_REST() )->register();
		( new PFV_Admin() )->register();
		( new PFV_Shortcode() )->register();
	}
}
