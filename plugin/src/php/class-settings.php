<?php
/**
 * Plugin settings and feature-profile flags.
 *
 * @package PhoenixFrameVisualiser
 */

defined( 'ABSPATH' ) || exit;

class PFV_Settings {

	public const OPTION_KEY = 'pfv_settings';

	/**
	 * @return array<string, mixed>
	 */
	public static function defaults() {
		return array(
			'environment'     => 'DEMO/UAT',
			'feature_profile' => 'enhanced',
			'enquiry_email'   => '',
			'features'        => self::features_for_profile( 'enhanced' ),
			'limits'          => array(
				'max_upload_mb'      => 10,
				'preview_long_edge'  => 2048,
				'accepted_mime'      => array( 'image/jpeg', 'image/png', 'image/webp' ),
			),
			'labels'          => array(
				'price_disclaimer'    => 'Indicative only. Final quotation depends on frame, mount, glazing and final specification.',
				'cta'                 => 'Request a final quote',
				'catalogue_demo_note' => 'Illustrative demo mouldings for stakeholder review — not Phoenix production stock.',
			),
		);
	}

	/**
	 * @param string $profile essential|enhanced|premium
	 * @return array<string, mixed>
	 */
	public static function features_for_profile( $profile ) {
		$profile = self::normalize_profile( $profile );
		$enhanced = in_array( $profile, array( 'enhanced', 'premium' ), true );
		$premium  = ( 'premium' === $profile );

		return array(
			'catalogue_filters' => $enhanced,
			'double_mount'      => $enhanced,
			'sample_wall'       => $enhanced,
			'design_reference'  => $enhanced,
			'csv'               => $enhanced,
			'my_room'           => $premium,
			'compare'           => $premium,
			'save_share'        => $premium,
			'analytics_level'   => $premium ? 'enhanced' : ( $enhanced ? 'basic' : 'none' ),
		);
	}

	/**
	 * @return array<string, mixed>
	 */
	public static function get() {
		$stored = get_option( self::OPTION_KEY, array() );
		if ( ! is_array( $stored ) ) {
			$stored = array();
		}
		$settings = array_replace_recursive( self::defaults(), $stored );
		$settings['feature_profile'] = self::normalize_profile( $settings['feature_profile'] );
		$settings['features']        = self::features_for_profile( $settings['feature_profile'] );
		return $settings;
	}

	/**
	 * @param array<string, mixed> $settings Settings to persist.
	 */
	public static function update( $settings ) {
		$current = self::get();
		$merged  = array_replace_recursive( $current, $settings );
		$merged['feature_profile'] = self::normalize_profile( $merged['feature_profile'] ?? 'enhanced' );
		$merged['features']        = self::features_for_profile( $merged['feature_profile'] );
		update_option( self::OPTION_KEY, $merged, false );
	}

	/**
	 * Public bootstrap payload for the frontend (no admin-only fields).
	 *
	 * @return array<string, mixed>
	 */
	public static function public_bootstrap() {
		$settings = self::get();
		return array(
			'pluginVersion'   => PFV_VERSION,
			'schemaVersion'   => PFV_SCHEMA_VERSION,
			'environment'     => $settings['environment'],
			'stakeholderDemo' => self::is_stakeholder_demo( $settings['environment'] ),
			'featureProfile'  => $settings['feature_profile'],
			'features'        => $settings['features'],
			'limits'          => $settings['limits'],
			'labels'          => $settings['labels'],
		);
	}

	/**
	 * @param string $environment Environment label from settings.
	 */
	public static function is_stakeholder_demo( $environment ) {
		$label = strtoupper( (string) $environment );
		return false !== strpos( $label, 'DEMO' ) || false !== strpos( $label, 'UAT' );
	}

	/**
	 * @param mixed $profile Raw profile value.
	 * @return string
	 */
	public static function normalize_profile( $profile ) {
		$profile = is_string( $profile ) ? strtolower( $profile ) : '';
		if ( ! in_array( $profile, array( 'essential', 'enhanced', 'premium' ), true ) ) {
			return 'enhanced';
		}
		return $profile;
	}
}
