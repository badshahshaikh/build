<?php
/**
 * Native meta boxes for products.
 *
 * @package b2b-catalog
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register product meta boxes.
 */
function b2b_add_product_meta_boxes() {
	add_meta_box( 'b2b-product-details', __( 'Product details', 'b2b-catalog' ), 'b2b_render_product_details_box', 'product', 'normal', 'high' );
	add_meta_box( 'b2b-product-specs', __( 'Specifications (repeatable)', 'b2b-catalog' ), 'b2b_render_product_specs_box', 'product', 'normal', 'high' );
	add_meta_box( 'b2b-product-gallery', __( 'Product gallery', 'b2b-catalog' ), 'b2b_render_product_gallery_box', 'product', 'side', 'default' );
	add_meta_box( 'b2b-testimonial-details', __( 'Testimonial details', 'b2b-catalog' ), 'b2b_render_testimonial_details_box', 'testimonial', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'b2b_add_product_meta_boxes' );

/**
 * Load admin assets on product and settings screens.
 *
 * @param string $hook Current admin page.
 */
function b2b_admin_assets( $hook ) {
	$screen = get_current_screen();
	$is_product = $screen && 'product' === $screen->post_type;
	$is_settings = 'settings_page_b2b-company' === $hook;

	if ( ! $is_product && ! $is_settings ) {
		return;
	}

	wp_enqueue_media();

	wp_enqueue_script(
		'b2b-admin',
		B2B_CATALOG_URL . 'assets/admin.js',
		array(),
		B2B_CATALOG_VERSION,
		true
	);

	wp_enqueue_style( 'b2b-admin', B2B_CATALOG_URL . 'assets/admin.css', array(), B2B_CATALOG_VERSION );
}
add_action( 'admin_enqueue_scripts', 'b2b_admin_assets' );

/**
 * Render price range, MOQ, unit, material and origin fields.
 *
 * @param WP_Post $post Product.
 */
function b2b_render_product_details_box( $post ) {
	wp_nonce_field( 'b2b_save_product_meta', 'b2b_product_meta_nonce' );
	$meta = b2b_get_product_meta( $post->ID );
	?>
	<div class="b2b-admin-grid">
		<p>
			<label for="b2b_customization"><strong><?php esc_html_e( 'Customisation options', 'b2b-catalog' ); ?></strong></label>
			<input type="text" class="widefat" id="b2b_customization" name="b2b_customization" value="<?php echo esc_attr( $meta['customization'] ); ?>" placeholder="<?php esc_attr_e( 'Logo print, embroidery, laser engraving', 'b2b-catalog' ); ?>" />
			<span class="description"><?php esc_html_e( 'How the product can be branded. Shown on the product page and used in structured data.', 'b2b-catalog' ); ?></span>
		</p>
		<p>
			<label for="b2b_moq"><strong><?php esc_html_e( 'Minimum order quantity (MOQ)', 'b2b-catalog' ); ?></strong></label>
			<input type="text" class="widefat" id="b2b_moq" name="b2b_moq" value="<?php echo esc_attr( $meta['moq'] ); ?>" placeholder="50" />
		</p>
		<p>
			<label for="b2b_unit"><strong><?php esc_html_e( 'Unit', 'b2b-catalog' ); ?></strong></label>
			<input type="text" class="widefat" id="b2b_unit" name="b2b_unit" value="<?php echo esc_attr( $meta['unit'] ); ?>" placeholder="pieces / kg / metres" />
		</p>
		<p>
			<label for="b2b_material"><strong><?php esc_html_e( 'Material', 'b2b-catalog' ); ?></strong></label>
			<input type="text" class="widefat" id="b2b_material" name="b2b_material" value="<?php echo esc_attr( $meta['material'] ); ?>" placeholder="Mild steel" />
		</p>
		<p>
			<label for="b2b_origin"><strong><?php esc_html_e( 'Country of origin', 'b2b-catalog' ); ?></strong></label>
			<input type="text" class="widefat" id="b2b_origin" name="b2b_origin" value="<?php echo esc_attr( $meta['origin'] ); ?>" placeholder="India" />
		</p>
		<p class="b2b-admin-featured">
			<label>
				<input type="checkbox" name="b2b_featured" value="1" <?php checked( $meta['featured'] ); ?> />
				<?php esc_html_e( 'Show on the home page as a featured product', 'b2b-catalog' ); ?>
			</label>
		</p>
	</div>
	<?php
}

/**
 * Render the repeatable specifications table.
 *
 * @param WP_Post $post Product.
 */
function b2b_render_product_specs_box( $post ) {
	$meta = b2b_get_product_meta( $post->ID );
	$rows = $meta['specs'];
	?>
	<p class="description"><?php esc_html_e( 'Add the specifications buyers need: material, dimensions, capacity, branding area, packaging, etc.', 'b2b-catalog' ); ?></p>
	<table class="widefat b2b-specs-table" id="b2b-specs-table">
		<thead>
			<tr>
				<th><?php esc_html_e( 'Specification', 'b2b-catalog' ); ?></th>
				<th><?php esc_html_e( 'Value', 'b2b-catalog' ); ?></th>
				<th class="b2b-specs-action"><span class="screen-reader-text"><?php esc_html_e( 'Remove', 'b2b-catalog' ); ?></span></th>
			</tr>
		</thead>
		<tbody>
			<?php
			if ( ! $rows ) {
				$rows = array( array( 'key' => '', 'value' => '' ) );
			}
			foreach ( $rows as $row ) :
				?>
				<tr>
					<td><input type="text" class="widefat" name="b2b_specs[key][]" value="<?php echo esc_attr( $row['key'] ?? '' ); ?>" placeholder="Capacity" /></td>
					<td><input type="text" class="widefat" name="b2b_specs[value][]" value="<?php echo esc_attr( $row['value'] ?? '' ); ?>" placeholder="850 × 500 × 550 mm" /></td>
					<td class="b2b-specs-action"><button type="button" class="button-link b2b-remove-spec" aria-label="<?php esc_attr_e( 'Remove specification', 'b2b-catalog' ); ?>">&times;</button></td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
	<p><button type="button" class="button" id="b2b-add-spec"><?php esc_html_e( '+ Add specification', 'b2b-catalog' ); ?></button></p>
	<script type="text/html" id="tmpl-b2b-spec-row">
		<tr>
			<td><input type="text" class="widefat" name="b2b_specs[key][]" value="" placeholder="Capacity" /></td>
			<td><input type="text" class="widefat" name="b2b_specs[value][]" value="" placeholder="850 × 500 × 550 mm" /></td>
			<td class="b2b-specs-action"><button type="button" class="button-link b2b-remove-spec" aria-label="<?php esc_attr_e( 'Remove specification', 'b2b-catalog' ); ?>">&times;</button></td>
		</tr>
	</script>
	<?php
}

/**
 * Render gallery picker.
 *
 * @param WP_Post $post Product.
 */
function b2b_render_product_gallery_box( $post ) {
	$ids = b2b_get_product_meta( $post->ID )['gallery'];
	?>
	<div class="b2b-gallery-box">
		<p class="description"><?php esc_html_e( 'Extra images shown in the product gallery. The featured image is always first.', 'b2b-catalog' ); ?></p>
		<input type="hidden" id="b2b_gallery_ids" name="b2b_gallery" value="<?php echo esc_attr( implode( ',', $ids ) ); ?>" />
		<ul class="b2b-gallery-preview" id="b2b-gallery-preview">
			<?php foreach ( $ids as $id ) : ?>
				<li data-id="<?php echo esc_attr( $id ); ?>">
					<?php echo wp_get_attachment_image( $id, 'thumbnail', false, array( 'alt' => '' ) ); ?>
					<button type="button" class="b2b-gallery-remove" aria-label="<?php esc_attr_e( 'Remove image', 'b2b-catalog' ); ?>">&times;</button>
				</li>
			<?php endforeach; ?>
		</ul>
		<p>
			<button type="button" class="button" id="b2b-gallery-add"><?php esc_html_e( 'Add gallery images', 'b2b-catalog' ); ?></button>
			<button type="button" class="button-link b2b-gallery-clear" id="b2b-gallery-clear"><?php esc_html_e( 'Clear', 'b2b-catalog' ); ?></button>
		</p>
	</div>
	<?php
}

/**
 * Save product meta boxes.
 *
 * @param int $post_id Post ID.
 */
function b2b_save_product_meta( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! isset( $_POST['b2b_product_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['b2b_product_meta_nonce'] ) ), 'b2b_save_product_meta' ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$fields = array(
		'_b2b_customization' => 'b2b_customization',
		'_b2b_moq'           => 'b2b_moq',
		'_b2b_unit'          => 'b2b_unit',
		'_b2b_material'      => 'b2b_material',
		'_b2b_origin'        => 'b2b_origin',
	);

	foreach ( $fields as $meta_key => $field ) {
		$value = isset( $_POST[ $field ] ) ? sanitize_text_field( wp_unslash( $_POST[ $field ] ) ) : '';
		if ( '' === $value ) {
			delete_post_meta( $post_id, $meta_key );
		} else {
			update_post_meta( $post_id, $meta_key, $value );
		}
	}

	if ( isset( $_POST['b2b_featured'] ) ) {
		update_post_meta( $post_id, '_b2b_featured', '1' );
	} else {
		delete_post_meta( $post_id, '_b2b_featured' );
	}

	$specs = array();
	if ( isset( $_POST['b2b_specs']['key'], $_POST['b2b_specs']['value'] ) ) {
		$keys   = (array) wp_unslash( $_POST['b2b_specs']['key'] );
		$values = (array) wp_unslash( $_POST['b2b_specs']['value'] );
		foreach ( $keys as $index => $key ) {
			$key   = sanitize_text_field( $key );
			$value = isset( $values[ $index ] ) ? sanitize_text_field( $values[ $index ] ) : '';
			if ( '' === $key && '' === $value ) {
				continue;
			}
			$specs[] = array(
				'key'   => $key,
				'value' => $value,
			);
		}
	}

	if ( $specs ) {
		update_post_meta( $post_id, '_b2b_specs', $specs );
	} else {
		delete_post_meta( $post_id, '_b2b_specs' );
	}

	$gallery = isset( $_POST['b2b_gallery'] ) ? explode( ',', sanitize_text_field( wp_unslash( $_POST['b2b_gallery'] ) ) ) : array();
	$gallery = array_values( array_unique( array_filter( array_map( 'absint', $gallery ) ) ) );
	if ( $gallery ) {
		update_post_meta( $post_id, '_b2b_gallery', $gallery );
	} else {
		delete_post_meta( $post_id, '_b2b_gallery' );
	}
}
add_action( 'save_post_product', 'b2b_save_product_meta' );


/**
 * Render testimonial meta box.
 *
 * @param WP_Post $post Post.
 */
function b2b_render_testimonial_details_box( $post ) {
	wp_nonce_field( 'b2b_save_testimonial_meta', 'b2b_testimonial_meta_nonce' );
	$company  = (string) get_post_meta( $post->ID, '_b2b_testimonial_company', true );
	$role     = (string) get_post_meta( $post->ID, '_b2b_testimonial_role', true );
	$rating   = (string) get_post_meta( $post->ID, '_b2b_testimonial_rating', true );
	$featured = (string) get_post_meta( $post->ID, '_b2b_testimonial_featured', true );
	?>
	<div class="b2b-admin-grid">
		<p>
			<label for="b2b_testimonial_company"><strong><?php esc_html_e( 'Company / Organization', 'b2b-catalog' ); ?></strong></label>
			<input type="text" class="widefat" id="b2b_testimonial_company" name="b2b_testimonial_company" value="<?php echo esc_attr( $company ); ?>" />
		</p>
		<p>
			<label for="b2b_testimonial_role"><strong><?php esc_html_e( 'Role / Title (optional)', 'b2b-catalog' ); ?></strong></label>
			<input type="text" class="widefat" id="b2b_testimonial_role" name="b2b_testimonial_role" value="<?php echo esc_attr( $role ); ?>" placeholder="<?php esc_attr_e( 'e.g. Procurement Manager', 'b2b-catalog' ); ?>" />
		</p>
		<p>
			<label for="b2b_testimonial_rating"><strong><?php esc_html_e( 'Rating (1-5, optional)', 'b2b-catalog' ); ?></strong></label>
			<input type="number" min="1" max="5" class="small-text" id="b2b_testimonial_rating" name="b2b_testimonial_rating" value="<?php echo esc_attr( $rating ); ?>" />
		</p>
		<p>
			<label>
				<input type="checkbox" name="b2b_testimonial_featured" value="1" <?php checked( $featured, '1' ); ?> />
				<strong><?php esc_html_e( 'Feature on homepage', 'b2b-catalog' ); ?></strong>
			</label>
		</p>
		<p class="description"><?php esc_html_e( 'Use the title for the person name, the main editor for the testimonial quote, and the featured image for a client photo or logo.', 'b2b-catalog' ); ?></p>
	</div>
	<?php
}

/**
 * Save testimonial meta.
 *
 * @param int $post_id Post ID.
 */
function b2b_save_testimonial_meta( $post_id ) {
	if ( ! isset( $_POST['b2b_testimonial_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['b2b_testimonial_meta_nonce'] ) ), 'b2b_save_testimonial_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( 'testimonial' !== get_post_type( $post_id ) ) {
		return;
	}

	$company  = isset( $_POST['b2b_testimonial_company'] ) ? sanitize_text_field( wp_unslash( $_POST['b2b_testimonial_company'] ) ) : '';
	$role     = isset( $_POST['b2b_testimonial_role'] ) ? sanitize_text_field( wp_unslash( $_POST['b2b_testimonial_role'] ) ) : '';
	$rating   = isset( $_POST['b2b_testimonial_rating'] ) ? absint( $_POST['b2b_testimonial_rating'] ) : 0;
	$featured = isset( $_POST['b2b_testimonial_featured'] ) ? '1' : '0';

	if ( $rating < 1 || $rating > 5 ) {
		$rating = 0;
	}

	update_post_meta( $post_id, '_b2b_testimonial_company', $company );
	update_post_meta( $post_id, '_b2b_testimonial_role', $role );
	update_post_meta( $post_id, '_b2b_testimonial_rating', $rating ? (string) $rating : '' );
	update_post_meta( $post_id, '_b2b_testimonial_featured', $featured );
}
add_action( 'save_post_testimonial', 'b2b_save_testimonial_meta' );
