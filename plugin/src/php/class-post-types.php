<?php
/**
 * Custom post types and taxonomies for the visualiser catalogue.
 *
 * @package PhoenixFrameVisualiser
 */

defined( 'ABSPATH' ) || exit;

class PFV_Post_Types {

	public function register() {
		add_action( 'init', array( $this, 'register_post_types' ) );
		add_action( 'init', array( $this, 'register_taxonomies' ) );
	}

	public function register_post_types() {
		register_post_type(
			'pfv_moulding',
			array(
				'labels'              => array(
					'name'          => __( 'Mouldings', 'phoenix-frame-visualiser' ),
					'singular_name' => __( 'Moulding', 'phoenix-frame-visualiser' ),
					'add_new_item'  => __( 'Add moulding', 'phoenix-frame-visualiser' ),
					'edit_item'     => __( 'Edit moulding', 'phoenix-frame-visualiser' ),
				),
				'public'              => false,
				'show_ui'             => true,
				'show_in_menu'        => 'pfv-settings',
				'show_in_rest'        => false,
				'capability_type'     => 'post',
				'map_meta_cap'        => true,
				'hierarchical'        => false,
				'supports'            => array( 'title', 'thumbnail' ),
				'has_archive'         => false,
				'rewrite'             => false,
				'menu_icon'           => 'dashicons-art',
			)
		);
	}

	public function register_taxonomies() {
		$taxonomies = array(
			'pfv_colour'   => __( 'Colours', 'phoenix-frame-visualiser' ),
			'pfv_style'    => __( 'Styles', 'phoenix-frame-visualiser' ),
			'pfv_material' => __( 'Materials', 'phoenix-frame-visualiser' ),
			'pfv_category' => __( 'Categories', 'phoenix-frame-visualiser' ),
		);

		foreach ( $taxonomies as $slug => $label ) {
			register_taxonomy(
				$slug,
				array( 'pfv_moulding' ),
				array(
					'labels'            => array(
						'name' => $label,
					),
					'public'            => false,
					'show_ui'           => true,
					'show_admin_column' => true,
					'hierarchical'      => true,
					'rewrite'           => false,
					'show_in_rest'      => false,
				)
			);
		}
	}
}
