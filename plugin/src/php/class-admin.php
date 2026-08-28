<?php
/**
 * wp-admin: Frame Visualiser > Settings.
 *
 * @package PhoenixFrameVisualiser
 */

defined( 'ABSPATH' ) || exit;

class PFV_Admin {

	public function register() {
		add_action( 'admin_menu', array( $this, 'menu' ) );
		add_action( 'admin_init', array( $this, 'handle_post' ) );
		add_action( 'admin_notices', array( $this, 'demo_notice' ) );
		add_action( 'admin_bar_menu', array( $this, 'admin_bar' ), 80 );
	}

	public function menu() {
		add_menu_page(
			__( 'Frame Visualiser', 'phoenix-frame-visualiser' ),
			__( 'Frame Visualiser', 'phoenix-frame-visualiser' ),
			'manage_phoenix_visualiser',
			'pfv-settings',
			array( $this, 'render_settings' ),
			'dashicons-art',
			58
		);
	}

	public function handle_post() {
		if ( ! isset( $_POST['pfv_settings_nonce'] ) ) {
			return;
		}
		if ( ! current_user_can( 'manage_phoenix_visualiser' ) ) {
			return;
		}
		if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['pfv_settings_nonce'] ) ), 'pfv_save_settings' ) ) {
			return;
		}

		$environment = isset( $_POST['pfv_environment'] ) ? sanitize_text_field( wp_unslash( $_POST['pfv_environment'] ) ) : 'DEMO/UAT';
		$profile     = isset( $_POST['pfv_feature_profile'] ) ? sanitize_text_field( wp_unslash( $_POST['pfv_feature_profile'] ) ) : 'enhanced';
		$email       = isset( $_POST['pfv_enquiry_email'] ) ? sanitize_email( wp_unslash( $_POST['pfv_enquiry_email'] ) ) : '';

		PFV_Settings::update(
			array(
				'environment'     => $environment,
				'feature_profile' => PFV_Settings::normalize_profile( $profile ),
				'enquiry_email'   => $email,
			)
		);

		add_settings_error(
			'pfv_settings',
			'pfv_saved',
			__( 'Settings saved.', 'phoenix-frame-visualiser' ),
			'success'
		);
	}

	public function render_settings() {
		if ( ! current_user_can( 'manage_phoenix_visualiser' ) ) {
			wp_die( esc_html__( 'You do not have permission to manage the Frame Visualiser.', 'phoenix-frame-visualiser' ) );
		}

		$settings = PFV_Settings::get();
		settings_errors( 'pfv_settings' );
		?>
		<div class="wrap">
			<h1><?php echo esc_html__( 'Frame Visualiser', 'phoenix-frame-visualiser' ); ?></h1>
			<p><?php echo esc_html__( 'Portable plugin settings. GCP is demonstration only; production remains IONOS WordPress.', 'phoenix-frame-visualiser' ); ?></p>
			<form method="post">
				<?php wp_nonce_field( 'pfv_save_settings', 'pfv_settings_nonce' ); ?>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="pfv_environment"><?php echo esc_html__( 'Environment label', 'phoenix-frame-visualiser' ); ?></label></th>
						<td>
							<input name="pfv_environment" id="pfv_environment" type="text" class="regular-text" value="<?php echo esc_attr( (string) $settings['environment'] ); ?>" />
							<p class="description"><?php echo esc_html__( 'Shown to admins and on the public bootstrap payload. Use DEMO/UAT or PRODUCTION.', 'phoenix-frame-visualiser' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="pfv_feature_profile"><?php echo esc_html__( 'Feature profile', 'phoenix-frame-visualiser' ); ?></label></th>
						<td>
							<select name="pfv_feature_profile" id="pfv_feature_profile">
								<?php foreach ( array( 'essential', 'enhanced', 'premium' ) as $profile ) : ?>
									<option value="<?php echo esc_attr( $profile ); ?>" <?php selected( $settings['feature_profile'], $profile ); ?>>
										<?php echo esc_html( ucfirst( $profile ) ); ?>
									</option>
								<?php endforeach; ?>
							</select>
							<p class="description"><?php echo esc_html__( 'Controls which modules the frontend enables. Default for this demo is Enhanced.', 'phoenix-frame-visualiser' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="pfv_enquiry_email"><?php echo esc_html__( 'Enquiry destination email', 'phoenix-frame-visualiser' ); ?></label></th>
						<td>
							<input name="pfv_enquiry_email" id="pfv_enquiry_email" type="email" class="regular-text" value="<?php echo esc_attr( (string) $settings['enquiry_email'] ); ?>" />
							<p class="description"><?php echo esc_html__( 'Test mailbox on DEMO/UAT. Production uses the Phoenix-approved address.', 'phoenix-frame-visualiser' ); ?></p>
						</td>
					</tr>
				</table>
				<?php submit_button( __( 'Save settings', 'phoenix-frame-visualiser' ) ); ?>
			</form>
			<h2><?php echo esc_html__( 'Active feature flags', 'phoenix-frame-visualiser' ); ?></h2>
			<table class="widefat striped" style="max-width: 480px;">
				<tbody>
				<?php foreach ( $settings['features'] as $key => $value ) : ?>
					<tr>
						<th><?php echo esc_html( (string) $key ); ?></th>
						<td><?php echo esc_html( is_bool( $value ) ? ( $value ? 'true' : 'false' ) : (string) $value ); ?></td>
					</tr>
				<?php endforeach; ?>
				</tbody>
			</table>
			<p>
				<?php echo esc_html__( 'Plugin version', 'phoenix-frame-visualiser' ); ?>:
				<code><?php echo esc_html( PFV_VERSION ); ?></code>
				&middot;
				<?php echo esc_html__( 'Schema', 'phoenix-frame-visualiser' ); ?>:
				<code><?php echo esc_html( (string) PFV_SCHEMA_VERSION ); ?></code>
			</p>
		</div>
		<?php
	}

	public function demo_notice() {
		$settings = PFV_Settings::get();
		$label    = strtoupper( (string) $settings['environment'] );
		if ( false === strpos( $label, 'DEMO' ) && false === strpos( $label, 'UAT' ) ) {
			return;
		}
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( ! $screen || 0 !== strpos( (string) $screen->id, 'toplevel_page_pfv' ) ) {
			return;
		}
		echo '<div class="notice notice-warning"><p>';
		echo esc_html__( 'This WordPress site is a demonstration / UAT environment. Do not copy this database onto the live Phoenix website.', 'phoenix-frame-visualiser' );
		echo '</p></div>';
	}

	/**
	 * @param WP_Admin_Bar $bar Admin bar.
	 */
	public function admin_bar( $bar ) {
		if ( ! current_user_can( 'manage_phoenix_visualiser' ) ) {
			return;
		}
		$settings = PFV_Settings::get();
		$bar->add_node(
			array(
				'id'    => 'pfv-env',
				'title' => 'PFV ' . $settings['environment'],
				'href'  => admin_url( 'admin.php?page=pfv-settings' ),
				'meta'  => array( 'title' => 'Phoenix Frame Visualiser environment' ),
			)
		);
	}
}
