<?php
/**
 * REST API endpoints.
 *
 * @package PhoenixFrameVisualiser
 */

defined( 'ABSPATH' ) || exit;

class PFV_REST {

	public function register() {
		add_action( 'rest_api_init', array( $this, 'register_routes' ) );
	}

	public function register_routes() {
		register_rest_route(
			PFV_REST_NAMESPACE,
			'/health',
			array(
				'methods'             => 'GET',
				'callback'            => array( $this, 'health' ),
				'permission_callback' => '__return_true',
			)
		);

		register_rest_route(
			PFV_REST_NAMESPACE,
			'/bootstrap',
			array(
				'methods'             => 'GET',
				'callback'            => array( $this, 'bootstrap' ),
				'permission_callback' => '__return_true',
			)
		);

		register_rest_route(
			PFV_REST_NAMESPACE,
			'/mouldings',
			array(
				'methods'             => 'GET',
				'callback'            => array( $this, 'mouldings' ),
				'permission_callback' => '__return_true',
				'args'                => array(
					'page'     => array(
						'type'              => 'integer',
						'default'           => 1,
						'sanitize_callback' => 'absint',
					),
					'per_page' => array(
						'type'              => 'integer',
						'default'           => 24,
						'sanitize_callback' => 'absint',
					),
					'pfv_search'   => array(
						'type'              => 'string',
						'default'           => '',
						'sanitize_callback' => 'sanitize_text_field',
					),
					'pfv_colour'   => array(
						'type'              => 'string',
						'default'           => '',
						'sanitize_callback' => 'sanitize_title',
					),
					'pfv_style'    => array(
						'type'              => 'string',
						'default'           => '',
						'sanitize_callback' => 'sanitize_title',
					),
					'pfv_material' => array(
						'type'              => 'string',
						'default'           => '',
						'sanitize_callback' => 'sanitize_title',
					),
					'pfv_category' => array(
						'type'              => 'string',
						'default'           => '',
						'sanitize_callback' => 'sanitize_title',
					),
				),
			)
		);

		register_rest_route(
			PFV_REST_NAMESPACE,
			'/mouldings/(?P<id>\d+)',
			array(
				'methods'             => 'GET',
				'callback'            => array( $this, 'moulding' ),
				'permission_callback' => '__return_true',
				'args'                => array(
					'id' => array(
						'type'              => 'integer',
						'required'          => true,
						'sanitize_callback' => 'absint',
					),
				),
			)
		);
	}

	/**
	 * @return WP_REST_Response
	 */
	public function health() {
		$settings = PFV_Settings::get();
		return new WP_REST_Response(
			array(
				'status'        => 'ok',
				'pluginVersion' => PFV_VERSION,
				'schemaVersion' => PFV_SCHEMA_VERSION,
				'environment'   => $settings['environment'],
			),
			200
		);
	}

	/**
	 * @return WP_REST_Response
	 */
	public function bootstrap() {
		$payload = PFV_Settings::public_bootstrap();
		$settings = PFV_Settings::get();
		if ( ! empty( $settings['features']['catalogue_filters'] ) ) {
			$payload['filters'] = array(
				'colours'    => PFV_Moulding_Repository::filter_options( 'pfv_colour' ),
				'styles'     => PFV_Moulding_Repository::filter_options( 'pfv_style' ),
				'materials'  => PFV_Moulding_Repository::filter_options( 'pfv_material' ),
				'categories' => PFV_Moulding_Repository::filter_options( 'pfv_category' ),
			);
		}
		$response = new WP_REST_Response( $payload, 200 );
		$response->header( 'Cache-Control', 'no-store, max-age=0' );
		return $response;
	}

	/**
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response|WP_Error
	 */
	public function mouldings( $request ) {
		if ( ! $request instanceof WP_REST_Request ) {
			return new WP_Error( 'pfv_invalid_request', __( 'Invalid request.', 'phoenix-frame-visualiser' ), array( 'status' => 400 ) );
		}

		$result = PFV_Moulding_Repository::query_public(
			array(
				'page'     => max( 1, (int) $this->param_scalar( $request, 'page', 1 ) ),
				'per_page' => max( 1, min( 48, (int) $this->param_scalar( $request, 'per_page', 24 ) ) ),
				'search'   => $this->param_scalar( $request, 'pfv_search', '' ),
				'colour'   => $this->param_scalar( $request, 'pfv_colour', '' ),
				'style'    => $this->param_scalar( $request, 'pfv_style', '' ),
				'material' => $this->param_scalar( $request, 'pfv_material', '' ),
				'category' => $this->param_scalar( $request, 'pfv_category', '' ),
			)
		);

		$response = new WP_REST_Response(
			array(
				'items'      => $result['items'],
				'total'      => $result['total'],
				'page'       => $result['page'],
				'perPage'    => $result['per_page'],
				'totalPages' => $result['total_pages'],
			),
			200
		);
		$response->header( 'Cache-Control', 'public, max-age=60' );
		return $response;
	}

	/**
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response|WP_Error
	 */
	public function moulding( $request ) {
		$item = PFV_Moulding_Repository::get_public_by_id( (int) $request->get_param( 'id' ) );
		if ( null === $item ) {
			return new WP_Error( 'pfv_moulding_not_found', __( 'Moulding not found.', 'phoenix-frame-visualiser' ), array( 'status' => 404 ) );
		}
		$response = new WP_REST_Response( $item, 200 );
		$response->header( 'Cache-Control', 'public, max-age=300' );
		return $response;
	}

	/**
	 * @param WP_REST_Request $request Request.
	 * @param string          $key     Parameter key.
	 * @param mixed           $default Default value.
	 * @return string
	 */
	private function param_scalar( $request, $key, $default = '' ) {
		$value = $request->get_param( $key );
		if ( is_scalar( $value ) ) {
			return (string) $value;
		}
		if ( null === $value ) {
			return (string) $default;
		}
		return (string) $default;
	}
}
