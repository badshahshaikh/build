<?php
/**
 * Enquiry admin columns, filters and details box.
 *
 * @package b2b-catalog
 */

defined( 'ABSPATH' ) || exit;

/**
 * Enquiry list columns.
 *
 * @param array $columns Existing columns.
 * @return array
 */
function b2b_enquiry_columns( $columns ) {
	return array(
		'cb'           => $columns['cb'],
		'title'        => __( 'Name', 'b2b-catalog' ),
		'company'      => __( 'Company', 'b2b-catalog' ),
		'phone'        => __( 'Phone', 'b2b-catalog' ),
		'product'      => __( 'Product', 'b2b-catalog' ),
		'enquiry_date' => __( 'Date', 'b2b-catalog' ),
		'status'       => __( 'Status', 'b2b-catalog' ),
	);
}
add_filter( 'manage_enquiry_posts_columns', 'b2b_enquiry_columns' );

/**
 * Render enquiry column content.
 *
 * @param string $column  Column key.
 * @param int    $post_id Enquiry ID.
 */
function b2b_enquiry_column_content( $column, $post_id ) {
	switch ( $column ) {
		case 'company':
			echo esc_html( get_post_meta( $post_id, '_b2b_company', true ) ?: '—' );
			break;
		case 'phone':
			$phone = get_post_meta( $post_id, '_b2b_phone', true );
			if ( $phone ) {
				echo '<a href="tel:' . esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ) . '">' . esc_html( $phone ) . '</a>';
			} else {
				echo '—';
			}
			break;
		case 'product':
			$product_id   = (int) get_post_meta( $post_id, '_b2b_product_id', true );
			$product_name = get_post_meta( $post_id, '_b2b_product_name', true );
			if ( $product_id && 'product' === get_post_type( $product_id ) ) {
				echo '<a href="' . esc_url( get_edit_post_link( $product_id ) ) . '">' . esc_html( get_the_title( $product_id ) ) . '</a>';
			} else {
				echo esc_html( $product_name ?: __( 'General enquiry', 'b2b-catalog' ) );
			}
			break;
		case 'enquiry_date':
			echo esc_html( get_the_date( 'd M Y, g:i a', $post_id ) );
			break;
		case 'status':
			$status  = get_post_meta( $post_id, '_b2b_status', true ) ?: 'new';
			$labels  = b2b_enquiry_statuses();
			$label   = $labels[ $status ] ?? $labels['new'];
			echo '<span class="b2b-status b2b-status-' . esc_attr( $status ) . '">' . esc_html( $label ) . '</span>';
			break;
	}
}
add_action( 'manage_enquiry_posts_custom_column', 'b2b_enquiry_column_content', 10, 2 );

/**
 * Make phone/product columns sortable? Keep date sorting only.
 *
 * @param array $columns Sortable columns.
 * @return array
 */
function b2b_enquiry_sortable_columns( $columns ) {
	$columns['enquiry_date'] = 'date';
	return $columns;
}
add_filter( 'manage_edit-enquiry_sortable_columns', 'b2b_enquiry_sortable_columns' );

/**
 * Enquiry details meta box.
 */
function b2b_add_enquiry_meta_box() {
	add_meta_box( 'b2b-enquiry-details', __( 'Enquiry details', 'b2b-catalog' ), 'b2b_render_enquiry_meta_box', 'enquiry', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'b2b_add_enquiry_meta_box' );

/**
 * Render the enquiry details.
 *
 * @param WP_Post $post Enquiry.
 */
function b2b_render_enquiry_meta_box( $post ) {
	wp_nonce_field( 'b2b_save_enquiry', 'b2b_enquiry_meta_nonce' );
	$fields = array(
		__( 'Company', 'b2b-catalog' )  => get_post_meta( $post->ID, '_b2b_company', true ),
		__( 'Phone', 'b2b-catalog' )    => get_post_meta( $post->ID, '_b2b_phone', true ),
		__( 'Email', 'b2b-catalog' )    => get_post_meta( $post->ID, '_b2b_email', true ),
		__( 'Quantity', 'b2b-catalog' ) => get_post_meta( $post->ID, '_b2b_quantity', true ),
		__( 'Product', 'b2b-catalog' )  => get_post_meta( $post->ID, '_b2b_product_name', true ),
		__( 'Source', 'b2b-catalog' )   => get_post_meta( $post->ID, '_b2b_source_url', true ),
		__( 'Received', 'b2b-catalog' ) => get_the_date( 'd M Y, g:i a', $post->ID ),
	);
	$status = get_post_meta( $post->ID, '_b2b_status', true ) ?: 'new';
	?>
	<table class="widefat striped b2b-enquiry-details">
		<tbody>
			<?php foreach ( $fields as $label => $value ) : ?>
				<tr>
					<th scope="row"><?php echo esc_html( $label ); ?></th>
					<td>
						<?php
						if ( 'Email' === $label && $value && is_email( $value ) ) {
							echo '<a href="mailto:' . esc_attr( $value ) . '">' . esc_html( $value ) . '</a>';
						} elseif ( 'Phone' === $label && $value ) {
							echo '<a href="tel:' . esc_attr( preg_replace( '/[^0-9+]/', '', $value ) ) . '">' . esc_html( $value ) . '</a>';
						} else {
							echo esc_html( $value ?: '—' );
						}
						?>
					</td>
				</tr>
			<?php endforeach; ?>
			<tr>
				<th scope="row"><label for="b2b_enquiry_status"><?php esc_html_e( 'Status', 'b2b-catalog' ); ?></label></th>
				<td>
					<select name="b2b_enquiry_status" id="b2b_enquiry_status">
						<?php foreach ( b2b_enquiry_statuses() as $key => $label ) : ?>
							<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $status, $key ); ?>><?php echo esc_html( $label ); ?></option>
						<?php endforeach; ?>
					</select>
				</td>
			</tr>
		</tbody>
	</table>
	<?php if ( $post->post_content ) : ?>
		<h3><?php esc_html_e( 'Message', 'b2b-catalog' ); ?></h3>
		<div class="b2b-enquiry-message"><?php echo nl2br( esc_html( $post->post_content ) ); ?></div>
	<?php endif; ?>
	<?php
}

/**
 * Save enquiry status.
 *
 * @param int $post_id Enquiry ID.
 */
function b2b_save_enquiry_meta( $post_id ) {
	if ( ! isset( $_POST['b2b_enquiry_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['b2b_enquiry_meta_nonce'] ) ), 'b2b_save_enquiry' ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( isset( $_POST['b2b_enquiry_status'] ) ) {
		$status = sanitize_key( wp_unslash( $_POST['b2b_enquiry_status'] ) );
		if ( array_key_exists( $status, b2b_enquiry_statuses() ) ) {
			update_post_meta( $post_id, '_b2b_status', $status );
		}
	}
}
add_action( 'save_post_enquiry', 'b2b_save_enquiry_meta' );

/**
 * Filter enquiry list by status.
 *
 * @param string $post_type Current post type.
 */
function b2b_enquiry_status_filter( $post_type ) {
	if ( 'enquiry' !== $post_type ) {
		return;
	}

	$current = isset( $_GET['enquiry_status'] ) ? sanitize_key( wp_unslash( $_GET['enquiry_status'] ) ) : '';
	?>
	<select name="enquiry_status">
		<option value=""><?php esc_html_e( 'All statuses', 'b2b-catalog' ); ?></option>
		<?php foreach ( b2b_enquiry_statuses() as $key => $label ) : ?>
			<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $current, $key ); ?>><?php echo esc_html( $label ); ?></option>
		<?php endforeach; ?>
	</select>
	<?php
}
add_action( 'restrict_manage_posts', 'b2b_enquiry_status_filter' );

/**
 * Apply the status filter to the enquiry query.
 *
 * @param WP_Query $query Query.
 */
function b2b_filter_enquiries_by_status( $query ) {
	if ( ! is_admin() || ! $query->is_main_query() || 'enquiry' !== $query->get( 'post_type' ) ) {
		return;
	}

	$status = isset( $_GET['enquiry_status'] ) ? sanitize_key( wp_unslash( $_GET['enquiry_status'] ) ) : '';
	if ( $status && array_key_exists( $status, b2b_enquiry_statuses() ) ) {
		$query->set(
			'meta_query',
			array(
				array(
					'key'   => '_b2b_status',
					'value' => $status,
				),
			)
		);
	}
}
add_action( 'pre_get_posts', 'b2b_filter_enquiries_by_status' );
