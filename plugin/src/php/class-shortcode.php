<?php
/**
 * Public shortcode and asset enqueue (visualiser page only).
 *
 * @package PhoenixFrameVisualiser
 */

defined( 'ABSPATH' ) || exit;

class PFV_Shortcode {

	public function register() {
		add_shortcode( 'phoenix_frame_visualiser', array( $this, 'render' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue' ) );
	}

	public function enqueue() {
		if ( ! $this->page_has_shortcode() ) {
			return;
		}

		$css = PFV_PLUGIN_DIR . 'assets/visualiser.css';
		$js  = PFV_PLUGIN_DIR . 'assets/visualiser.js';

		if ( file_exists( $css ) ) {
			wp_enqueue_style(
				'pfv-visualiser',
				PFV_PLUGIN_URL . 'assets/visualiser.css',
				array(),
				PFV_VERSION
			);
		}

		if ( file_exists( $js ) ) {
			wp_enqueue_script(
				'pfv-visualiser',
				PFV_PLUGIN_URL . 'assets/visualiser.js',
				array(),
				PFV_VERSION,
				true
			);
		}
	}

	/**
	 * @param array<string, string>|string $atts Shortcode attributes.
	 * @return string
	 */
	public function render( $atts ) {
		unset( $atts );
		$bootstrap = PFV_Settings::public_bootstrap();
		$html      = '<div id="pfv-root" class="pfv-root" data-bootstrap="' . esc_attr( wp_json_encode( $bootstrap ) ) . '">';
		if ( ! file_exists( PFV_PLUGIN_DIR . 'assets/visualiser.js' ) ) {
			$html .= '<p class="pfv-fallback">' . esc_html__( 'The visualiser frontend has not been built yet. Run npm run build in the plugin directory.', 'phoenix-frame-visualiser' ) . '</p>';
		}
		$html .= '</div>';
		return $html;
	}

	private function page_has_shortcode() {
		if ( ! is_singular() ) {
			return false;
		}
		$post = get_post();
		if ( ! $post instanceof WP_Post ) {
			return false;
		}
		return has_shortcode( $post->post_content, 'phoenix_frame_visualiser' );
	}
}
