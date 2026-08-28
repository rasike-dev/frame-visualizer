<?php
/**
 * Demo moulding catalogue seeder (illustrative samples — not Phoenix production stock).
 *
 * @package PhoenixFrameVisualiser
 */

defined( 'ABSPATH' ) || exit;

class PFV_Moulding_Seeder {

	public const OPTION_SEEDED = 'pfv_demo_mouldings_seeded';

	/**
	 * @param bool $force Re-seed even if already marked complete.
	 * @return array{created: int, skipped: bool, message: string}
	 */
	public static function seed_demo( $force = false ) {
		if ( ! $force && get_option( self::OPTION_SEEDED ) ) {
			return array(
				'created' => 0,
				'skipped' => true,
				'message' => 'Demo mouldings already seeded.',
			);
		}

		if ( ! function_exists( 'imagecreatetruecolor' ) ) {
			return array(
				'created' => 0,
				'skipped' => true,
				'message' => 'GD extension unavailable; cannot generate demo textures.',
			);
		}

		// CPT/taxonomies register on init; ensure they exist when seeding during activation.
		$post_types = new PFV_Post_Types();
		$post_types->register_post_types();
		$post_types->register_taxonomies();

		self::ensure_terms();

		$items = array(
			array(
				'title'    => 'Demo Classic Black',
				'code'     => 'DEMO-BLK-20',
				'width'    => 20,
				'sort'     => 10,
				'colour'   => 'black',
				'style'    => 'contemporary',
				'material' => 'wood',
				'category' => 'demo',
				'rgb'      => array( 28, 25, 23 ),
				'grain'    => false,
			),
			array(
				'title'    => 'Demo Natural Oak',
				'code'     => 'DEMO-OAK-30',
				'width'    => 30,
				'sort'     => 20,
				'colour'   => 'oak',
				'style'    => 'traditional',
				'material' => 'wood',
				'category' => 'demo',
				'rgb'      => array( 168, 122, 72 ),
				'grain'    => true,
			),
			array(
				'title'    => 'Demo Soft White',
				'code'     => 'DEMO-WHT-25',
				'width'    => 25,
				'sort'     => 30,
				'colour'   => 'white',
				'style'    => 'contemporary',
				'material' => 'wood',
				'category' => 'demo',
				'rgb'      => array( 245, 242, 236 ),
				'grain'    => false,
			),
			array(
				'title'    => 'Demo Antique Gilt',
				'code'     => 'DEMO-GLD-35',
				'width'    => 35,
				'sort'     => 40,
				'colour'   => 'gold',
				'style'    => 'traditional',
				'material' => 'metal',
				'category' => 'demo',
				'rgb'      => array( 186, 148, 58 ),
				'grain'    => true,
			),
			array(
				'title'    => 'Demo Dark Walnut',
				'code'     => 'DEMO-WAL-40',
				'width'    => 40,
				'sort'     => 50,
				'colour'   => 'walnut',
				'style'    => 'traditional',
				'material' => 'wood',
				'category' => 'demo',
				'rgb'      => array( 92, 64, 42 ),
				'grain'    => true,
			),
			array(
				'title'    => 'Demo Brushed Silver',
				'code'     => 'DEMO-SLV-22',
				'width'    => 22,
				'sort'     => 60,
				'colour'   => 'silver',
				'style'    => 'contemporary',
				'material' => 'metal',
				'category' => 'demo',
				'rgb'      => array( 176, 178, 181 ),
				'grain'    => true,
			),
		);

		$created = 0;
		$updated = 0;
		foreach ( $items as $item ) {
			$existing_id = self::find_by_code( $item['code'] );
			if ( $existing_id ) {
				wp_set_object_terms( $existing_id, $item['colour'], 'pfv_colour', false );
				wp_set_object_terms( $existing_id, $item['style'], 'pfv_style', false );
				wp_set_object_terms( $existing_id, $item['material'], 'pfv_material', false );
				wp_set_object_terms( $existing_id, $item['category'], 'pfv_category', false );
				++$updated;
				continue;
			}
			$attachment_id = self::upload_texture( $item['code'], $item['rgb'], (bool) $item['grain'] );
			if ( ! $attachment_id ) {
				continue;
			}

			$post_id = wp_insert_post(
				array(
					'post_type'   => 'pfv_moulding',
					'post_status' => 'publish',
					'post_title'  => $item['title'],
				),
				true
			);
			if ( is_wp_error( $post_id ) ) {
				continue;
			}

			update_post_meta( $post_id, PFV_Moulding_Repository::META_CODE, $item['code'] );
			update_post_meta( $post_id, PFV_Moulding_Repository::META_WIDTH_MM, $item['width'] );
			update_post_meta( $post_id, PFV_Moulding_Repository::META_STATUS, 'active' );
			update_post_meta( $post_id, PFV_Moulding_Repository::META_TEXTURE_ID, $attachment_id );
			update_post_meta( $post_id, PFV_Moulding_Repository::META_SORT, $item['sort'] );
			set_post_thumbnail( $post_id, $attachment_id );

			wp_set_object_terms( $post_id, $item['colour'], 'pfv_colour', false );
			wp_set_object_terms( $post_id, $item['style'], 'pfv_style', false );
			wp_set_object_terms( $post_id, $item['material'], 'pfv_material', false );
			wp_set_object_terms( $post_id, $item['category'], 'pfv_category', false );

			++$created;
		}

		update_option( self::OPTION_SEEDED, 1, false );

		return array(
			'created' => $created,
			'updated' => $updated,
			'skipped' => false,
			'message' => sprintf( 'Seeded %d and updated %d illustrative demo moulding(s).', $created, $updated ),
		);
	}

	private static function ensure_terms() {
		$map = array(
			'pfv_colour'   => array( 'black', 'oak', 'white', 'gold', 'walnut', 'silver' ),
			'pfv_style'    => array( 'contemporary', 'traditional' ),
			'pfv_material' => array( 'wood', 'metal' ),
			'pfv_category' => array( 'demo' ),
		);
		foreach ( $map as $taxonomy => $slugs ) {
			foreach ( $slugs as $slug ) {
				if ( ! term_exists( $slug, $taxonomy ) ) {
					wp_insert_term( ucfirst( $slug ), $taxonomy, array( 'slug' => $slug ) );
				}
			}
		}
	}

	/**
	 * @param string $code Moulding code.
	 */
	private static function find_by_code( $code ) {
		$posts = get_posts(
			array(
				'post_type'      => 'pfv_moulding',
				'post_status'    => 'any',
				'posts_per_page' => 1,
				'meta_key'       => PFV_Moulding_Repository::META_CODE,
				'meta_value'     => $code,
				'fields'         => 'ids',
			)
		);
		return ! empty( $posts ) ? (int) $posts[0] : 0;
	}

	/**
	 * @param string $code  File basename.
	 * @param int[]  $rgb   Base colour.
	 * @param bool   $grain Add subtle grain variation.
	 * @return int Attachment ID or 0.
	 */
	private static function upload_texture( $code, $rgb, $grain ) {
		$width  = 512;
		$height = 96;
		$image  = imagecreatetruecolor( $width, $height );
		if ( ! $image ) {
			return 0;
		}

		for ( $y = 0; $y < $height; ++$y ) {
			for ( $x = 0; $x < $width; ++$x ) {
				$r = $rgb[0];
				$g = $rgb[1];
				$b = $rgb[2];
				if ( $grain ) {
					$noise = (int) ( ( $x + $y ) % 7 ) - 3;
					$r     = max( 0, min( 255, $r + $noise ) );
					$g     = max( 0, min( 255, $g + $noise ) );
					$b     = max( 0, min( 255, $b + $noise ) );
				}
				$color = imagecolorallocate( $image, $r, $g, $b );
				imagesetpixel( $image, $x, $y, $color );
			}
		}

		ob_start();
		imagepng( $image );
		$png = (string) ob_get_clean();
		imagedestroy( $image );

		$filename = sanitize_file_name( strtolower( $code ) . '-texture.png' );
		$upload   = wp_upload_bits( $filename, null, $png );
		if ( ! empty( $upload['error'] ) ) {
			return 0;
		}

		$attachment = array(
			'post_mime_type' => 'image/png',
			'post_title'     => $code . ' texture',
			'post_content'   => '',
			'post_status'    => 'inherit',
		);
		$attachment_id = wp_insert_attachment( $attachment, $upload['file'] );
		if ( ! $attachment_id || is_wp_error( $attachment_id ) ) {
			return 0;
		}

		require_once ABSPATH . 'wp-admin/includes/image.php';
		$metadata = wp_generate_attachment_metadata( $attachment_id, $upload['file'] );
		wp_update_attachment_metadata( $attachment_id, $metadata );

		return (int) $attachment_id;
	}
}
