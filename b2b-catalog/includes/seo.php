<?php
/**
 * SEO fields and head output.
 *
 * @package b2b-catalog
 */

defined( 'ABSPATH' ) || exit;

/**
 * Add SEO meta boxes.
 */
function b2b_add_seo_meta_box() {
	foreach ( array( 'product', 'page', 'post' ) as $post_type ) {
		add_meta_box( 'b2b-seo', __( 'SEO', 'b2b-catalog' ), 'b2b_render_seo_meta_box', $post_type, 'normal', 'default' );
	}
}
add_action( 'add_meta_boxes', 'b2b_add_seo_meta_box' );

/**
 * Render SEO fields.
 *
 * @param WP_Post $post Post.
 */
function b2b_render_seo_meta_box( $post ) {
	wp_nonce_field( 'b2b_save_seo', 'b2b_seo_nonce' );
	$title       = get_post_meta( $post->ID, '_b2b_seo_title', true );
	$description = get_post_meta( $post->ID, '_b2b_seo_description', true );
	$fallback    = b2b_seo_description_for_post( $post );
	?>
	<p>
		<label for="b2b_seo_title"><strong><?php esc_html_e( 'SEO title', 'b2b-catalog' ); ?></strong></label>
		<input type="text" class="widefat" id="b2b_seo_title" name="b2b_seo_title" value="<?php echo esc_attr( $title ); ?>" maxlength="70" placeholder="<?php echo esc_attr( get_the_title( $post ) ); ?>" />
		<span class="description"><?php esc_html_e( 'Leave blank to use the page title. Keep it under 60 characters.', 'b2b-catalog' ); ?></span>
	</p>
	<p>
		<label for="b2b_seo_description"><strong><?php esc_html_e( 'Meta description', 'b2b-catalog' ); ?></strong></label>
		<textarea class="widefat" id="b2b_seo_description" name="b2b_seo_description" rows="3" maxlength="200" placeholder="<?php echo esc_attr( wp_trim_words( $fallback, 26, '' ) ); ?>"><?php echo esc_textarea( $description ); ?></textarea>
		<span class="description"><?php esc_html_e( 'Leave blank for an automatic description from the content. Aim for 150–160 characters.', 'b2b-catalog' ); ?></span>
	</p>
	<?php
}

/**
 * Save SEO fields.
 *
 * @param int $post_id Post ID.
 */
function b2b_save_seo_meta( $post_id ) {
	if ( ! isset( $_POST['b2b_seo_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['b2b_seo_nonce'] ) ), 'b2b_save_seo' ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$title       = isset( $_POST['b2b_seo_title'] ) ? sanitize_text_field( wp_unslash( $_POST['b2b_seo_title'] ) ) : '';
	$description = isset( $_POST['b2b_seo_description'] ) ? sanitize_textarea_field( wp_unslash( $_POST['b2b_seo_description'] ) ) : '';

	if ( $title ) {
		update_post_meta( $post_id, '_b2b_seo_title', $title );
	} else {
		delete_post_meta( $post_id, '_b2b_seo_title' );
	}

	if ( $description ) {
		update_post_meta( $post_id, '_b2b_seo_description', $description );
	} else {
		delete_post_meta( $post_id, '_b2b_seo_description' );
	}
}
add_action( 'save_post', 'b2b_save_seo_meta' );

/**
 * SEO fields on product category add form.
 */
function b2b_category_seo_add_fields() {
	wp_nonce_field( 'b2b_save_term_seo', 'b2b_term_seo_nonce' );
	?>
	<div class="form-field">
		<label for="b2b_term_seo_title"><?php esc_html_e( 'SEO title', 'b2b-catalog' ); ?></label>
		<input type="text" name="b2b_term_seo_title" id="b2b_term_seo_title" value="" maxlength="70" />
	</div>
	<div class="form-field">
		<label for="b2b_term_seo_description"><?php esc_html_e( 'Meta description', 'b2b-catalog' ); ?></label>
		<textarea name="b2b_term_seo_description" id="b2b_term_seo_description" rows="3" maxlength="200"></textarea>
	</div>
	<?php
}
add_action( 'product_category_add_form_fields', 'b2b_category_seo_add_fields' );

/**
 * SEO fields on product category edit form.
 *
 * @param WP_Term $term Term.
 */
function b2b_category_seo_edit_fields( $term ) {
	wp_nonce_field( 'b2b_save_term_seo', 'b2b_term_seo_nonce' );
	$title       = get_term_meta( $term->term_id, '_b2b_seo_title', true );
	$description = get_term_meta( $term->term_id, '_b2b_seo_description', true );
	?>
	<tr class="form-field">
		<th scope="row"><label for="b2b_term_seo_title"><?php esc_html_e( 'SEO title', 'b2b-catalog' ); ?></label></th>
		<td><input type="text" name="b2b_term_seo_title" id="b2b_term_seo_title" value="<?php echo esc_attr( $title ); ?>" maxlength="70" /></td>
	</tr>
	<tr class="form-field">
		<th scope="row"><label for="b2b_term_seo_description"><?php esc_html_e( 'Meta description', 'b2b-catalog' ); ?></label></th>
		<td><textarea name="b2b_term_seo_description" id="b2b_term_seo_description" rows="3" maxlength="200"><?php echo esc_textarea( $description ); ?></textarea></td>
	</tr>
	<?php
}
add_action( 'product_category_edit_form_fields', 'b2b_category_seo_edit_fields' );

/**
 * Save product category SEO fields.
 *
 * @param int $term_id Term ID.
 */
function b2b_save_category_seo( $term_id ) {
	if ( ! isset( $_POST['b2b_term_seo_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['b2b_term_seo_nonce'] ) ), 'b2b_save_term_seo' ) ) {
		return;
	}
	if ( ! current_user_can( 'manage_categories' ) ) {
		return;
	}

	$title       = isset( $_POST['b2b_term_seo_title'] ) ? sanitize_text_field( wp_unslash( $_POST['b2b_term_seo_title'] ) ) : '';
	$description = isset( $_POST['b2b_term_seo_description'] ) ? sanitize_textarea_field( wp_unslash( $_POST['b2b_term_seo_description'] ) ) : '';

	if ( $title ) {
		update_term_meta( $term_id, '_b2b_seo_title', $title );
	} else {
		delete_term_meta( $term_id, '_b2b_seo_title' );
	}

	if ( $description ) {
		update_term_meta( $term_id, '_b2b_seo_description', $description );
	} else {
		delete_term_meta( $term_id, '_b2b_seo_description' );
	}
}
add_action( 'created_product_category', 'b2b_save_category_seo' );
add_action( 'edited_product_category', 'b2b_save_category_seo' );

/**
 * Auto description for a post object.
 *
 * @param WP_Post $post Post.
 * @return string
 */
function b2b_seo_description_for_post( $post ) {
	$description = get_post_meta( $post->ID, '_b2b_seo_description', true );
	if ( $description ) {
		return $description;
	}

	if ( has_excerpt( $post ) ) {
		return b2b_trim_text( $post->post_excerpt );
	}

	$content = apply_filters( 'the_content', $post->post_content );
	$content = preg_replace( '/<[^>]+>/', ' ', $content );
	$content = html_entity_decode( (string) $content, ENT_QUOTES, 'UTF-8' );

	if ( '' !== trim( $content ) ) {
		return b2b_trim_text( $content );
	}

	return b2b_trim_text( $post->post_title . ' from ' . b2b_get_company( 'company_name' ) . '. Request a quote today.' );
}

/**
 * Current SEO title.
 *
 * @return string
 */
function b2b_seo_title() {
	if ( is_front_page() ) {
		return b2b_get_company( 'company_name' );
	}

	if ( is_singular() ) {
		$custom = get_post_meta( get_queried_object_id(), '_b2b_seo_title', true );
		return $custom ? $custom : get_the_title( get_queried_object_id() );
	}

	if ( is_tax( 'product_category' ) ) {
		$term   = get_queried_object();
		$custom = $term instanceof WP_Term ? get_term_meta( $term->term_id, '_b2b_seo_title', true ) : '';
		return $custom ? $custom : ( $term instanceof WP_Term ? $term->name : '' );
	}

	if ( is_tax( 'brand' ) ) {
		return single_term_title( '', false );
	}

	if ( is_post_type_archive( 'product' ) ) {
		return __( 'Products', 'b2b-catalog' );
	}

	if ( is_search() ) {
		/* translators: %s: search query */
		return sprintf( __( 'Search results for %s', 'b2b-catalog' ), get_search_query() );
	}

	if ( is_404() ) {
		return __( 'Page not found', 'b2b-catalog' );
	}

	return wp_get_document_title();
}

/**
 * Current meta description.
 *
 * @return string
 */
function b2b_seo_description() {
	$company = b2b_get_company( 'company_name' );

	if ( is_front_page() ) {
		return b2b_trim_text( b2b_get_company( 'tagline' ) . ' Browse apparels, caps, pens, keychains, bottles, sports items, corporate gift sets and household products. Send an enquiry for bulk pricing and logo branding.' );
	}

	if ( is_singular() ) {
		return b2b_seo_description_for_post( get_queried_object() );
	}

	if ( is_tax( 'product_category' ) ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term ) {
			$custom = get_term_meta( $term->term_id, '_b2b_seo_description', true );
			if ( $custom ) {
				return $custom;
			}
			if ( $term->description ) {
				return b2b_trim_text( $term->description );
			}
			return b2b_trim_text( sprintf( __( 'Explore %1$s from %2$s. Compare specifications, MOQ and branding options, then send a direct enquiry.', 'b2b-catalog' ), $term->name, $company ) );
		}
	}

	if ( is_tax( 'brand' ) ) {
		return b2b_trim_text( sprintf( __( 'Browse %1$s products at %2$s. Request pricing and availability directly.', 'b2b-catalog' ), single_term_title( '', false ), $company ) );
	}

	if ( is_post_type_archive( 'product' ) ) {
		return b2b_trim_text( sprintf( __( 'Browse the %1$s product catalogue — apparels, caps, pens, keychains, bottles, sports items, gift sets and household products. Enquire directly for bulk pricing.', 'b2b-catalog' ), $company ) );
	}

	if ( is_search() ) {
		/* translators: %s: search query */
		return b2b_trim_text( sprintf( __( 'Products matching “%s” in the %s catalogue.', 'b2b-catalog' ), get_search_query(), $company ) );
	}

	return b2b_trim_text( get_bloginfo( 'description' ) );
}

/**
 * Canonical URL for the current request.
 *
 * @return string
 */
function b2b_canonical_url() {
	if ( is_front_page() ) {
		return home_url( '/' );
	}

	if ( is_singular() ) {
		$canonical = wp_get_canonical_url( get_queried_object_id() );
		return $canonical ? $canonical : get_permalink( get_queried_object_id() );
	}

	if ( is_post_type_archive( 'product' ) ) {
		return b2b_paginated_url( get_post_type_archive_link( 'product' ) );
	}

	if ( is_tax( 'product_category' ) || is_tax( 'brand' ) ) {
		$term = get_queried_object();
		$link = $term instanceof WP_Term ? get_term_link( $term ) : '';
		return is_wp_error( $link ) || ! $link ? '' : b2b_paginated_url( $link );
	}

	if ( is_page() ) {
		return get_permalink( get_queried_object_id() );
	}

	return '';
}

/**
 * Add pagination to an archive URL.
 *
 * @param string $base Base URL.
 * @return string
 */
function b2b_paginated_url( $base ) {
	$paged = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );
	if ( $paged <= 1 ) {
		return $base;
	}

	return trailingslashit( $base ) . user_trailingslashit( 'page/' . $paged, 'paged' );
}

/**
 * Best image for social sharing.
 *
 * @return string
 */
function b2b_seo_image_url() {
	$attachment_id = 0;

	if ( is_singular() ) {
		$attachment_id = (int) get_post_thumbnail_id( get_queried_object_id() );
	}

	if ( ! $attachment_id ) {
		$attachment_id = (int) b2b_get_company( 'logo' );
	}

	if ( $attachment_id ) {
		$url = wp_get_attachment_image_url( $attachment_id, 'large' );
		if ( $url ) {
			return $url;
		}
	}

	return get_site_icon_url( 512 );
}

/**
 * Social image dimensions.
 *
 * @return array{0:int,1:int}
 */
function b2b_seo_image_dimensions() {
	if ( is_singular() ) {
		$id  = (int) get_post_thumbnail_id( get_queried_object_id() );
		$src = $id ? wp_get_attachment_image_src( $id, 'large' ) : false;
		if ( $src ) {
			return array( (int) $src[1], (int) $src[2] );
		}
	}

	return array( 0, 0 );
}

/**
 * Output meta description, canonical, Open Graph and Twitter tags.
 */
function b2b_seo_head() {
	if ( is_feed() || is_robots() || is_admin() ) {
		return;
	}

	$description = b2b_seo_description();
	$title       = b2b_seo_title();
	$canonical   = b2b_canonical_url();
	$image       = b2b_seo_image_url();
	$image_size  = b2b_seo_image_dimensions();
	$company     = b2b_get_company( 'company_name' );
	$type        = is_singular( 'product' ) ? 'product' : ( is_singular() ? 'article' : 'website' );
	$locale      = 'en_IN';

	echo "\n<!-- B2B Catalog SEO -->\n";

	if ( $description ) {
		echo '<meta name="description" content="' . esc_attr( $description ) . '" />' . "\n";
	}

	if ( $canonical ) {
		echo '<link rel="canonical" href="' . esc_url( $canonical ) . '" />' . "\n";
	}

	echo '<meta property="og:locale" content="' . esc_attr( $locale ) . '" />' . "\n";
	echo '<meta property="og:type" content="' . esc_attr( $type ) . '" />' . "\n";
	echo '<meta property="og:site_name" content="' . esc_attr( $company ) . '" />' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '" />' . "\n";
	if ( $description ) {
		echo '<meta property="og:description" content="' . esc_attr( $description ) . '" />' . "\n";
	}
	if ( $canonical ) {
		echo '<meta property="og:url" content="' . esc_url( $canonical ) . '" />' . "\n";
	}
	if ( $image ) {
		echo '<meta property="og:image" content="' . esc_url( $image ) . '" />' . "\n";
		if ( $image_size[0] && $image_size[1] ) {
			echo '<meta property="og:image:width" content="' . esc_attr( $image_size[0] ) . '" />' . "\n";
			echo '<meta property="og:image:height" content="' . esc_attr( $image_size[1] ) . '" />' . "\n";
		}
	}

	echo '<meta name="twitter:card" content="summary_large_image" />' . "\n";
	echo '<meta name="twitter:title" content="' . esc_attr( $title ) . '" />' . "\n";
	if ( $description ) {
		echo '<meta name="twitter:description" content="' . esc_attr( $description ) . '" />' . "\n";
	}
	if ( $image ) {
		echo '<meta name="twitter:image" content="' . esc_url( $image ) . '" />' . "\n";
	}
}
add_action( 'wp_head', 'b2b_seo_head', 4 );

/**
 * Override document title with custom SEO titles.
 *
 * @param array $parts Title parts.
 * @return array
 */
function b2b_document_title_parts( $parts ) {
	if ( is_front_page() ) {
		$parts['title']   = b2b_get_company( 'company_name' );
		$parts['tagline'] = b2b_get_company( 'tagline' );
		return $parts;
	}

	if ( is_singular() ) {
		$custom = get_post_meta( get_queried_object_id(), '_b2b_seo_title', true );
		if ( $custom ) {
			$parts['title']   = $custom;
			$parts['tagline'] = '';
		}
		return $parts;
	}

	if ( is_tax( 'product_category' ) ) {
		$term   = get_queried_object();
		$custom = $term instanceof WP_Term ? get_term_meta( $term->term_id, '_b2b_seo_title', true ) : '';
		if ( $custom ) {
			$parts['title'] = $custom;
		}
		return $parts;
	}

	if ( is_post_type_archive( 'product' ) ) {
		$parts['title'] = __( 'Products', 'b2b-catalog' );
	}

	if ( is_search() ) {
		/* translators: %s: search query */
		$parts['title'] = sprintf( __( 'Search results for %s', 'b2b-catalog' ), get_search_query() );
	}

	if ( is_404() ) {
		$parts['title'] = __( 'Page not found', 'b2b-catalog' );
	}

	return $parts;
}
add_filter( 'document_title_parts', 'b2b_document_title_parts' );

/**
 * Title separator.
 *
 * @return string
 */
function b2b_title_separator() {
	return '|';
}
add_filter( 'document_title_separator', 'b2b_title_separator' );

/**
 * Robots meta rules.
 *
 * @param array $robots Robots directives.
 * @return array
 */
function b2b_robots_meta( $robots ) {
	if ( is_search() || is_404() ) {
		$robots['noindex'] = true;
		$robots['follow']  = true;
		unset( $robots['max-image-preview'] );
		unset( $robots['max-snippet'] );
		unset( $robots['max-video-preview'] );
	}

	return $robots;
}
add_filter( 'wp_robots', 'b2b_robots_meta' );
