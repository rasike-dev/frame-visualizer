<?php
/**
 * Moulding edit-screen meta boxes.
 *
 * @package PhoenixFrameVisualiser
 */

defined( 'ABSPATH' ) || exit;

class PFV_Moulding_Admin {

	public function register() {
		add_action( 'add_meta_boxes', array( $this, 'meta_boxes' ) );
		add_action( 'save_post_pfv_moulding', array( $this, 'save' ), 10, 2 );
		add_filter( 'manage_pfv_moulding_posts_columns', array( $this, 'columns' ) );
		add_action( 'manage_pfv_moulding_posts_custom_column', array( $this, 'column_content' ), 10, 2 );
	}

	public function meta_boxes() {
		add_meta_box(
			'pfv-moulding-details',
			__( 'Moulding details', 'phoenix-frame-visualiser' ),
			array( $this, 'render_meta_box' ),
			'pfv_moulding',
			'normal',
			'high'
		);
	}

	/**
	 * @param WP_Post $post Post object.
	 */
	public function render_meta_box( $post ) {
		wp_nonce_field( 'pfv_save_moulding', 'pfv_moulding_nonce' );
		$code       = (string) get_post_meta( $post->ID, PFV_Moulding_Repository::META_CODE, true );
		$width      = (string) get_post_meta( $post->ID, PFV_Moulding_Repository::META_WIDTH_MM, true );
		$status     = (string) get_post_meta( $post->ID, PFV_Moulding_Repository::META_STATUS, true );
		$texture_id = (int) get_post_meta( $post->ID, PFV_Moulding_Repository::META_TEXTURE_ID, true );
		$sort       = (string) get_post_meta( $post->ID, PFV_Moulding_Repository::META_SORT, true );
		if ( '' === $status ) {
			$status = 'active';
		}
		$texture_url = $texture_id ? wp_get_attachment_url( $texture_id ) : '';
		?>
		<table class="form-table" role="presentation">
			<tr>
				<th scope="row"><label for="pfv_code"><?php esc_html_e( 'Code / SKU', 'phoenix-frame-visualiser' ); ?></label></th>
				<td><input name="pfv_code" id="pfv_code" type="text" class="regular-text" value="<?php echo esc_attr( $code ); ?>" required /></td>
			</tr>
			<tr>
				<th scope="row"><label for="pfv_width_mm"><?php esc_html_e( 'Visible width (mm)', 'phoenix-frame-visualiser' ); ?></label></th>
				<td><input name="pfv_width_mm" id="pfv_width_mm" type="number" step="0.1" min="1" class="small-text" value="<?php echo esc_attr( $width ); ?>" required /></td>
			</tr>
			<tr>
				<th scope="row"><label for="pfv_status"><?php esc_html_e( 'Catalogue status', 'phoenix-frame-visualiser' ); ?></label></th>
				<td>
					<select name="pfv_status" id="pfv_status">
						<option value="active" <?php selected( $status, 'active' ); ?>><?php esc_html_e( 'Active', 'phoenix-frame-visualiser' ); ?></option>
						<option value="inactive" <?php selected( $status, 'inactive' ); ?>><?php esc_html_e( 'Inactive', 'phoenix-frame-visualiser' ); ?></option>
					</select>
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="pfv_sort_priority"><?php esc_html_e( 'Sort priority', 'phoenix-frame-visualiser' ); ?></label></th>
				<td><input name="pfv_sort_priority" id="pfv_sort_priority" type="number" class="small-text" value="<?php echo esc_attr( $sort !== '' ? $sort : '0' ); ?>" /></td>
			</tr>
			<tr>
				<th scope="row"><label for="pfv_texture_id"><?php esc_html_e( 'Texture attachment ID', 'phoenix-frame-visualiser' ); ?></label></th>
				<td>
					<input name="pfv_texture_id" id="pfv_texture_id" type="number" min="0" class="small-text" value="<?php echo esc_attr( (string) $texture_id ); ?>" />
					<p class="description"><?php esc_html_e( 'Upload the moulding strip to Media Library, then paste the attachment ID here. Featured image is used as the catalogue thumbnail.', 'phoenix-frame-visualiser' ); ?></p>
					<?php if ( $texture_url ) : ?>
						<p><img src="<?php echo esc_url( $texture_url ); ?>" alt="" style="max-width:320px;height:auto;border:1px solid #ccc;" /></p>
					<?php endif; ?>
				</td>
			</tr>
		</table>
		<?php
	}

	/**
	 * @param int     $post_id Post ID.
	 * @param WP_Post $post    Post object.
	 */
	public function save( $post_id, $post ) {
		unset( $post );
		if ( ! isset( $_POST['pfv_moulding_nonce'] ) ) {
			return;
		}
		if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['pfv_moulding_nonce'] ) ), 'pfv_save_moulding' ) ) {
			return;
		}
		if ( ! current_user_can( 'manage_phoenix_visualiser' ) ) {
			return;
		}
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}

		$code = isset( $_POST['pfv_code'] ) ? sanitize_text_field( wp_unslash( $_POST['pfv_code'] ) ) : '';
		$width = isset( $_POST['pfv_width_mm'] ) ? (float) wp_unslash( $_POST['pfv_width_mm'] ) : 0;
		$status = isset( $_POST['pfv_status'] ) ? sanitize_text_field( wp_unslash( $_POST['pfv_status'] ) ) : 'inactive';
		$texture_id = isset( $_POST['pfv_texture_id'] ) ? (int) $_POST['pfv_texture_id'] : 0;
		$sort = isset( $_POST['pfv_sort_priority'] ) ? (int) $_POST['pfv_sort_priority'] : 0;

		if ( ! in_array( $status, array( 'active', 'inactive' ), true ) ) {
			$status = 'inactive';
		}

		update_post_meta( $post_id, PFV_Moulding_Repository::META_CODE, $code );
		update_post_meta( $post_id, PFV_Moulding_Repository::META_WIDTH_MM, $width );
		update_post_meta( $post_id, PFV_Moulding_Repository::META_STATUS, $status );
		update_post_meta( $post_id, PFV_Moulding_Repository::META_TEXTURE_ID, $texture_id );
		update_post_meta( $post_id, PFV_Moulding_Repository::META_SORT, $sort );
	}

	/**
	 * @param string[] $columns Column headers.
	 * @return string[]
	 */
	public function columns( $columns ) {
		$new = array();
		foreach ( $columns as $key => $label ) {
			$new[ $key ] = $label;
			if ( 'title' === $key ) {
				$new['pfv_code'] = __( 'Code', 'phoenix-frame-visualiser' );
				$new['pfv_width'] = __( 'Width (mm)', 'phoenix-frame-visualiser' );
				$new['pfv_status'] = __( 'Status', 'phoenix-frame-visualiser' );
			}
		}
		return $new;
	}

	/**
	 * @param string $column Column key.
	 * @param int    $post_id Post ID.
	 */
	public function column_content( $column, $post_id ) {
		if ( 'pfv_code' === $column ) {
			echo esc_html( (string) get_post_meta( $post_id, PFV_Moulding_Repository::META_CODE, true ) );
		}
		if ( 'pfv_width' === $column ) {
			echo esc_html( (string) get_post_meta( $post_id, PFV_Moulding_Repository::META_WIDTH_MM, true ) );
		}
		if ( 'pfv_status' === $column ) {
			echo esc_html( (string) get_post_meta( $post_id, PFV_Moulding_Repository::META_STATUS, true ) );
		}
	}
}
