<?php
/**
 * Moulding catalogue queries and API formatting.
 *
 * @package PhoenixFrameVisualiser
 */

defined( 'ABSPATH' ) || exit;

class PFV_Moulding_Repository {

	public const META_CODE       = '_pfv_code';
	public const META_WIDTH_MM   = '_pfv_width_mm';
	public const META_STATUS     = '_pfv_status';
	public const META_TEXTURE_ID = '_pfv_texture_id';
	public const META_SORT       = '_pfv_sort_priority';

	/**
	 * @param array<string, mixed> $args Query arguments.
	 * @return array{items: array<int, array<string, mixed>>, total: int, page: int, per_page: int, total_pages: int}
	 */
	public static function query_public( $args = array() ) {
		$page     = max( 1, (int) ( $args['page'] ?? 1 ) );
		$per_page = max( 1, min( 48, (int) ( $args['per_page'] ?? 24 ) ) );
		$search   = isset( $args['search'] ) ? sanitize_text_field( (string) $args['search'] ) : '';

		$query_args = array(
			'post_type'      => 'pfv_moulding',
			'post_status'    => 'publish',
			'posts_per_page' => $per_page,
			'paged'          => $page,
			'orderby'        => array(
				'meta_value_num' => 'ASC',
				'title'          => 'ASC',
			),
			'meta_key'       => self::META_SORT,
			'meta_query'     => array(
				array(
					'key'   => self::META_STATUS,
					'value' => 'active',
				),
			),
		);

		if ( '' !== $search ) {
			$query_args['s'] = $search;
		}

		$tax_query = array();
		foreach ( array( 'colour' => 'pfv_colour', 'style' => 'pfv_style', 'material' => 'pfv_material', 'category' => 'pfv_category' ) as $param => $taxonomy ) {
			if ( empty( $args[ $param ] ) ) {
				continue;
			}
			$tax_query[] = array(
				'taxonomy' => $taxonomy,
				'field'    => 'slug',
				'terms'    => sanitize_title( (string) $args[ $param ] ),
			);
		}
		if ( ! empty( $tax_query ) ) {
			$query_args['tax_query'] = array_merge( array( 'relation' => 'AND' ), $tax_query );
		}

		$query = new WP_Query( $query_args );
		$items = array();
		foreach ( $query->posts as $post ) {
			if ( $post instanceof WP_Post ) {
				$formatted = self::format_public_summary( $post );
				if ( null !== $formatted ) {
					$items[] = $formatted;
				}
			}
		}

		$total = (int) $query->found_posts;
		return array(
			'items'       => $items,
			'total'       => $total,
			'page'        => $page,
			'per_page'    => $per_page,
			'total_pages' => (int) max( 1, ceil( $total / $per_page ) ),
		);
	}

	/**
	 * @param int $id Post ID.
	 * @return array<string, mixed>|null
	 */
	public static function get_public_by_id( $id ) {
		$post = get_post( (int) $id );
		if ( ! $post instanceof WP_Post || 'pfv_moulding' !== $post->post_type || 'publish' !== $post->post_status ) {
			return null;
		}
		if ( 'active' !== (string) get_post_meta( $post->ID, self::META_STATUS, true ) ) {
			return null;
		}
		return self::format_public_detail( $post );
	}

	/**
	 * @param WP_Post $post Moulding post.
	 * @return array<string, mixed>|null
	 */
	public static function format_public_summary( $post ) {
		$detail = self::format_public_detail( $post );
		if ( null === $detail ) {
			return null;
		}
		unset( $detail['textureUrl'] );
		return $detail;
	}

	/**
	 * @param WP_Post $post Moulding post.
	 * @return array<string, mixed>|null
	 */
	public static function format_public_detail( $post ) {
		$code = (string) get_post_meta( $post->ID, self::META_CODE, true );
		$width = (float) get_post_meta( $post->ID, self::META_WIDTH_MM, true );
		$texture_id = (int) get_post_meta( $post->ID, self::META_TEXTURE_ID, true );

		if ( '' === $code || $width <= 0 || $texture_id <= 0 ) {
			return null;
		}

		$texture_url = wp_get_attachment_url( $texture_id );
		if ( ! $texture_url ) {
			return null;
		}

		$thumb_url = get_the_post_thumbnail_url( $post, 'thumbnail' );
		if ( ! $thumb_url ) {
			$thumb_url = $texture_url;
		}

		return array(
			'id'           => $post->ID,
			'title'        => get_the_title( $post ),
			'code'         => $code,
			'widthMm'      => $width,
			'thumbnailUrl' => $thumb_url,
			'textureUrl'   => $texture_url,
			'colour'       => self::first_term_slug( $post->ID, 'pfv_colour' ),
			'style'        => self::first_term_slug( $post->ID, 'pfv_style' ),
			'material'     => self::first_term_slug( $post->ID, 'pfv_material' ),
			'category'     => self::first_term_slug( $post->ID, 'pfv_category' ),
		);
	}

	/**
	 * @param int    $post_id  Post ID.
	 * @param string $taxonomy Taxonomy slug.
	 */
	private static function first_term_slug( $post_id, $taxonomy ) {
		$terms = get_the_terms( $post_id, $taxonomy );
		if ( ! is_array( $terms ) || empty( $terms ) ) {
			return '';
		}
		$term = $terms[0];
		return $term instanceof WP_Term ? $term->slug : '';
	}

	/**
	 * @return array<int, string>
	 */
	public static function filter_options( $taxonomy ) {
		$terms = get_terms(
			array(
				'taxonomy'   => $taxonomy,
				'hide_empty' => true,
			)
		);
		if ( is_wp_error( $terms ) || ! is_array( $terms ) ) {
			return array();
		}
		$options = array();
		foreach ( $terms as $term ) {
			if ( $term instanceof WP_Term ) {
				$options[] = array(
					'slug'  => $term->slug,
					'label' => $term->name,
				);
			}
		}
		return $options;
	}
}
