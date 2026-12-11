<?php
/**
 * Shared helpers for the B2B catalogue.
 *
 * @package b2b-catalog
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default company details.
 *
 * @return array<string,string>
 */
function b2b_company_defaults() {
	return array(
		'company_name' => 'ZORIKO.IN',
		'tagline'      => 'Experts in Apparels, Caps, Pens, Keychains, Bottles & Sports Items. Also Corporate Gifting, Plastic-Steel Household & Utility Items.',
		'phone'        => '+91 8779117994',
		'whatsapp'     => '+91 8779117994',
		'email'        => 'zorikosales@gmail.com',
		'address'      => "Mumbai, Maharashtra\nIndia",
		'gst'          => '',
		'hours'        => 'Mon–Sat, 9:30 am – 7:00 pm IST',
		'website'      => 'https://zoriko.in',
		'logo'         => 0,
	);
}

/**
 * Sanitize company settings.
 *
 * @param mixed $value Raw option value.
 * @return array<string,mixed>
 */
function b2b_sanitize_company_options( $value ) {
	$defaults = b2b_company_defaults();
	$value    = is_array( $value ) ? $value : array();
	$clean    = array();

	foreach ( array( 'company_name', 'tagline', 'phone', 'whatsapp', 'email', 'gst', 'hours' ) as $key ) {
		$clean[ $key ] = isset( $value[ $key ] ) ? sanitize_text_field( $value[ $key ] ) : $defaults[ $key ];
	}

	$clean['email']   = isset( $value['email'] ) ? sanitize_email( $value['email'] ) : $defaults['email'];
	$clean['website'] = isset( $value['website'] ) ? esc_url_raw( $value['website'] ) : $defaults['website'];
	$clean['address'] = isset( $value['address'] ) ? sanitize_textarea_field( $value['address'] ) : $defaults['address'];
	$clean['logo']    = isset( $value['logo'] ) ? absint( $value['logo'] ) : 0;

	return $clean;
}

/**
 * Create the company option with sensible defaults on activation.
 */
function b2b_register_default_company_options() {
	$existing = get_option( 'b2b_company' );
	if ( false === $existing ) {
		add_option( 'b2b_company', b2b_company_defaults() );
	}
}

/**
 * Read company info.
 *
 * @param string|null $key Optional key.
 * @return mixed
 */
function b2b_get_company( $key = null ) {
	$defaults = b2b_company_defaults();
	$stored   = get_option( 'b2b_company', array() );
	$company  = wp_parse_args( is_array( $stored ) ? $stored : array(), $defaults );

	if ( null !== $key ) {
		return $company[ $key ] ?? '';
	}

	return $company;
}

/**
 * Telephone digits for a tel: link.
 *
 * @param string|null $number Optional number.
 * @return string
 */
function b2b_phone_digits( $number = null ) {
	$number = null === $number ? b2b_get_company( 'phone' ) : $number;
	$digits = preg_replace( '/[^0-9+]/', '', (string) $number );

	return (string) $digits;
}

/**
 * Build a tel: URL.
 *
 * @return string
 */
function b2b_tel_url() {
	return 'tel:' . b2b_phone_digits();
}

/**
 * Build a WhatsApp URL with an optional prefilled message.
 *
 * @param string $message Message to prefill.
 * @return string
 */
function b2b_whatsapp_url( $message = '' ) {
	$number = preg_replace( '/\D+/', '', (string) b2b_get_company( 'whatsapp' ) );
	$url    = 'https://wa.me/' . $number;

	if ( '' !== $message ) {
		$url .= '?text=' . rawurlencode( $message );
	}

	return $url;
}

/**
 * Product meta with safe defaults.
 *
 * @param int $post_id Product ID.
 * @return array<string,mixed>
 */
function b2b_get_product_meta( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();

	$specs = get_post_meta( $post_id, '_b2b_specs', true );
	$specs = is_array( $specs ) ? $specs : array();
	$specs = array_values(
		array_filter(
			$specs,
			static function ( $row ) {
				return is_array( $row ) && ( '' !== trim( (string) ( $row['key'] ?? '' ) ) || '' !== trim( (string) ( $row['value'] ?? '' ) ) );
			}
		)
	);

	$gallery = get_post_meta( $post_id, '_b2b_gallery', true );
	$gallery = is_array( $gallery ) ? array_map( 'absint', $gallery ) : array();

	return array(
		'customization' => (string) get_post_meta( $post_id, '_b2b_customization', true ),
		'moq'           => (string) get_post_meta( $post_id, '_b2b_moq', true ),
		'unit'        => (string) get_post_meta( $post_id, '_b2b_unit', true ),
		'material'    => (string) get_post_meta( $post_id, '_b2b_material', true ),
		'origin'      => (string) get_post_meta( $post_id, '_b2b_origin', true ),
		'specs'       => $specs,
		'gallery'     => array_values( array_filter( $gallery ) ),
		'featured'    => (bool) get_post_meta( $post_id, '_b2b_featured', true ),
	);
}

/**
 * All gallery image IDs for a product, featured image first.
 *
 * @param int $post_id Product ID.
 * @return int[]
 */
function b2b_get_gallery_ids( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();
	$ids     = array();

	if ( has_post_thumbnail( $post_id ) ) {
		$ids[] = (int) get_post_thumbnail_id( $post_id );
	}

	$meta = b2b_get_product_meta( $post_id );
	$ids  = array_merge( $ids, $meta['gallery'] );

	return array_values( array_unique( array_filter( array_map( 'absint', $ids ) ) ) );
}

/**
 * Trim text to a readable meta description length.
 *
 * @param string $text  Text.
 * @param int    $chars Max characters.
 * @return string
 */
function b2b_trim_text( $text, $chars = 158 ) {
	$text = trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( (string) $text ) ) );

	if ( mb_strlen( $text ) <= $chars ) {
		return $text;
	}

	$cut = mb_substr( $text, 0, $chars - 1 );
	$cut = preg_replace( '/\s+\S*$/u', '', $cut );

	return rtrim( $cut, " ,.;:-" ) . '…';
}

/**
 * Render an inline SVG icon.
 *
 * @param string $name Icon name.
 * @param int    $size Pixel size.
 * @return string
 */
function b2b_icon( $name, $size = 24 ) {
	$icons = array(
		'factory'   => '<path d="M3 21V9l6 3V9l6 3V4h3v17H3Zm3-2h2v-2H6v2Zm4 0h2v-2h-2v2Zm4 0h2v-2h-2v2Zm4 0h1v-9h-1v9Z"/>',
		'box'       => '<path d="m12 2 9 4.5v11L12 22l-9-4.5v-11L12 2Zm0 2.2L5.8 7.3 12 10.4l6.2-3.1L12 4.2ZM5 8.9v7.7l6 3v-7.7l-6-3Zm8 10.7 6-3V8.9l-6 3v7.7Z"/>',
		'shirt'     => '<path d="m9 2 3 2 3-2 5 2.5L18.5 9 16 8v13H8V8L5.5 9 4 4.5 9 2Zm1.2 2.2L8.5 5.4 7 4.6 6 7l1 .5 1.6-.8V19h6.8V6.7l1.6.8 1-.5-1-2.4-1.5.8-1.7-1L12 6.2l-1.8-2Z"/>',
		'cap'       => '<path d="M12 3a9 9 0 0 0-9 9v3h15v-2a5 5 0 0 1 3.2-4.7A9 9 0 0 0 12 3Zm-7 9a7 7 0 0 1 14 0v1H5v-1Zm0 4h14v2a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-2Z"/>',
		'pen'       => '<path d="M14.6 3.4 16.4 1.6a1.4 1.4 0 0 1 2 0l4 4a1.4 1.4 0 0 1 0 2l-1.8 1.8-6-6ZM13.2 4.8l6 6L7.8 22H2v-5.8L13.2 4.8ZM4 17.2V20h2.8L16 10.8l-2.8-2.8L4 17.2Z"/>',
		'key'       => '<path d="M15 2a7 7 0 0 0-6.7 9L2 17.3V22h4.7l1.5-1.5L9.7 22l2-2-1.5-1.5 2-2L14 15A7 7 0 1 0 15 2Zm0 2a5 5 0 1 1 0 10 5 5 0 0 1 0-10Zm0 2.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5Z"/>',
		'bottle'    => '<path d="M10 2h4v3l1.5 3v12a2 2 0 0 1-2 2h-3a2 2 0 0 1-2-2V8L10 5V2Zm2 2v1.2L10.5 8v12h3V8L12 5.2V4Z"/>',
		'ball'      => '<path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm0 2c1.6 0 3 .5 4.2 1.4L14 8.5 12 7l-2 1.5L7.8 5.4A8 8 0 0 1 12 4Zm-5.6 2.9L9 10.2 7 11.7l-3.5-1.2a8 8 0 0 1 2.9-3.6ZM4 12l3.6 1.3-1.4 3.6A8 8 0 0 1 4 12Zm4.3 6.2 1.5-3.8L12 15.8l2.2-1.2 1.4 3.6a8 8 0 0 1-7.3 0Zm8.2-1.6L15 12.7l3.5-1.2a8 8 0 0 1-2 4.1Z"/>',
		'gift'      => '<path d="M20 8h-2.2a3 3 0 0 0-4.4-4L12 5.4 10.6 4A3 3 0 0 0 6.2 8H4v4h2v10h12V12h2V8Zm-9 0H6.2A1 1 0 0 1 8 6.6L11 9.5V8Zm4 0h-2V9.5l3-2.9A1 1 0 0 1 15 8Zm-5 4v8H8v-8h2Zm4 0v8h-2v-8h2Z"/>',
		'home'      => '<path d="M12 3 2 12h3v9h6v-6h2v6h6v-9h3L12 3Zm0 2.7 5 4.5V19h-2v-6H9v6H7v-8.8l5-4.5Z"/>',
		'star'      => '<path d="M12 2.5 14.6 8.4l6.4.7-4.8 4.3 1.3 6.3L12 16.6 6.5 19.7l1.3-6.3L3 9.1l6.4-.7L12 2.5Z"/>',
		'print'     => '<path d="M7 3h10v4H7V3Zm-4 6h18v9h-4v4H7v-4H3V9Zm2 2v5h2v-4h10v4h2v-5H5Zm4 3v4h6v-4H9Z"/>',
		'tag'       => '<path d="M3 3h8l10 10-8 8L3 11V3Zm3 3v3.2l7.8 7.8L17 15.8 9.2 8H6Zm2 1.5a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3Z"/>',
		'search'    => '<path d="M10.5 3a7.5 7.5 0 1 0 4.7 13.3l5 5 1.4-1.4-5-5A7.5 7.5 0 0 0 10.5 3Zm0 2a5.5 5.5 0 1 1 0 11 5.5 5.5 0 0 1 0-11Z"/>',
		'phone'     => '<path d="M6.6 2.5 9 7.1 6.9 9.2a16 16 0 0 0 7.9 7.9l2.1-2.1 4.6 2.4v4.1c0 .8-.7 1.5-1.5 1.5C10.6 23 1 13.4 1 4c0-.8.7-1.5 1.5-1.5h4.1Z"/>',
		'whatsapp'  => '<path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2Zm0 2a8 8 0 1 1-4.1 14.8l-.4-.2-2.5.6.7-2.4-.3-.4A8 8 0 0 1 12 4Zm-3.1 4c-.2 0-.5.1-.7.4-.3.3-.8.9-.8 2s.8 2.3.9 2.4c.1.2 1.5 2.4 3.7 3.3 1.8.7 2.2.6 2.6.6.4 0 1.4-.6 1.6-1.1.2-.6.2-1 .1-1.1l-.5-.3-1.6-.8c-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.6.1-.3-.2-1.2-.5-2.2-1.4-.9-.8-1.4-1.7-1.6-2-.2-.3 0-.5.1-.6l.4-.5.3-.5v-.5l-.8-1.8c-.2-.4-.4-.4-.6-.4h-.1Z"/>',
		'mail'      => '<path d="M2 4h20v16H2V4Zm2.2 2 7.8 6 7.8-6H4.2ZM20 8.6l-8 6.2-8-6.2V18h16V8.6Z"/>',
		'check'     => '<path d="m9 16.2-3.5-3.5L4 14.2l5 5L20 8.2l-1.5-1.5L9 16.2Z"/>',
		'truck'     => '<path d="M2 4h12v3h4l4 5v6h-2a3 3 0 0 1-6 0H9a3 3 0 0 1-6 0H2V4Zm12 5v7h.2a3 3 0 0 1 5.6 0H20v-4l-2.7-3H14ZM6 16a1 1 0 1 0 0 2 1 1 0 0 0 0-2Zm12 0a1 1 0 1 0 0 2 1 1 0 0 0 0-2Z"/>',
		'shield'    => '<path d="M12 2 4 5v6c0 5 3.4 9.4 8 11 4.6-1.6 8-6 8-11V5l-8-3Zm0 2.2 6 2.3V11c0 3.8-2.4 7.2-6 8.7-3.6-1.5-6-4.9-6-8.7V6.5l6-2.3Zm-1 4.3-3 3 1.4 1.4L11 11.3l3 3 1.4-1.4-4.4-4.4Z"/>',
		'clock'     => '<path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm0 2a8 8 0 1 1 0 16 8 8 0 0 1 0-16Zm-1 3v6l5 3 .9-1.6-3.9-2.3V7h-2Z"/>',
		'arrow'     => '<path d="M12 4l-1.4 1.4L16.2 11H4v2h12.2l-5.6 5.6L12 20l8-8-8-8Z"/>',
		'filter'    => '<path d="M3 5h18v2H3V5Zm3 6h12v2H6v-2Zm3 6h6v2H9v-2Z"/>',
		'close'     => '<path d="m6.4 5 5.6 5.6L17.6 5 19 6.4 13.4 12l5.6 5.6-1.4 1.4-5.6-5.6L6.4 19 5 17.6 10.6 12 5 6.4 6.4 5Z"/>',
		'menu'      => '<path d="M3 6h18v2H3V6Zm0 5h18v2H3v-2Zm0 5h18v2H3v-2Z"/>',
		'map'       => '<path d="M12 2a7 7 0 0 0-7 7c0 5.2 7 13 7 13s7-7.8 7-13a7 7 0 0 0-7-7Zm0 4.5A2.5 2.5 0 1 1 12 11a2.5 2.5 0 0 1 0-5Z"/>',
		'gst'       => '<path d="M5 2h14v20H5V2Zm2 2v16h10V4H7Zm2 3h6v2H9V7Zm0 4h6v2H9v-2Zm0 4h4v2H9v-2Z"/>',
	);

	$path = $icons[ $name ] ?? $icons['box'];
	$size = (int) $size;

	return '<svg class="icon icon-' . esc_attr( $name ) . '" width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false">' . $path . '</svg>';
}

/**
 * Pick an icon for a product category.
 *
 * @param WP_Term|int|string $term Term object, ID or slug.
 * @return string
 */
function b2b_category_icon( $term ) {
	$slug = '';
	if ( $term instanceof WP_Term ) {
		$slug = $term->slug;
	} elseif ( is_numeric( $term ) ) {
		$t    = get_term( (int) $term, 'product_category' );
		$slug = $t instanceof WP_Term ? $t->slug : '';
	} else {
		$slug = (string) $term;
	}

	$map = array(
		'apparels'             => 'shirt',
		't-shirts'             => 'shirt',
		'polo'                 => 'shirt',
		'caps'                 => 'cap',
		'pens'                 => 'pen',
		'keychains'            => 'key',
		'bottles-sippers'      => 'bottle',
		'sports-items'         => 'ball',
		'corporate-gift-sets'  => 'gift',
		'household-utility'    => 'home',
	);

	return $map[ $slug ] ?? 'box';
}

/**
 * Breadcrumb trail data shared by templates and schema.
 *
 * @return array<int,array{label:string,url:string}>
 */
function b2b_get_breadcrumbs() {
	$items = array(
		array(
			'label' => __( 'Home', 'b2b-catalog' ),
			'url'   => home_url( '/' ),
		),
	);

	if ( is_front_page() ) {
		return array();
	}

	if ( is_singular( 'product' ) ) {
		$archive = get_post_type_archive_link( 'product' );
		if ( $archive ) {
			$items[] = array(
				'label' => __( 'Products', 'b2b-catalog' ),
				'url'   => $archive,
			);
		}

		$terms = get_the_terms( get_the_ID(), 'product_category' );
		if ( $terms && ! is_wp_error( $terms ) ) {
			$term = $terms[0];
			$link = get_term_link( $term );
			if ( ! is_wp_error( $link ) ) {
				$items[] = array(
					'label' => $term->name,
					'url'   => $link,
				);
			}
		}

		$items[] = array(
			'label' => get_the_title(),
			'url'   => get_permalink(),
		);
	} elseif ( is_tax( 'product_category' ) ) {
		$archive = get_post_type_archive_link( 'product' );
		if ( $archive ) {
			$items[] = array(
				'label' => __( 'Products', 'b2b-catalog' ),
				'url'   => $archive,
			);
		}

		$term      = get_queried_object();
		$ancestors = $term instanceof WP_Term ? array_reverse( get_ancestors( $term->term_id, 'product_category', 'taxonomy' ) ) : array();
		foreach ( $ancestors as $ancestor_id ) {
			$ancestor = get_term( $ancestor_id, 'product_category' );
			if ( $ancestor instanceof WP_Term ) {
				$link    = get_term_link( $ancestor );
				$items[] = array(
					'label' => $ancestor->name,
					'url'   => is_wp_error( $link ) ? home_url( '/' ) : $link,
				);
			}
		}

		if ( $term instanceof WP_Term ) {
			$items[] = array(
				'label' => $term->name,
				'url'   => get_term_link( $term ),
			);
		}
	} elseif ( is_tax( 'brand' ) ) {
		$archive = get_post_type_archive_link( 'product' );
		if ( $archive ) {
			$items[] = array(
				'label' => __( 'Products', 'b2b-catalog' ),
				'url'   => $archive,
			);
		}
		$items[] = array(
			'label' => single_term_title( '', false ),
			'url'   => get_term_link( get_queried_object() ),
		);
	} elseif ( is_post_type_archive( 'product' ) ) {
		$items[] = array(
			'label' => __( 'Products', 'b2b-catalog' ),
			'url'   => get_post_type_archive_link( 'product' ),
		);
	} elseif ( is_page() ) {
		$ancestors = array_reverse( get_post_ancestors( get_the_ID() ) );
		foreach ( $ancestors as $ancestor_id ) {
			$items[] = array(
				'label' => get_the_title( $ancestor_id ),
				'url'   => get_permalink( $ancestor_id ),
			);
		}
		$items[] = array(
			'label' => get_the_title(),
			'url'   => get_permalink(),
		);
	} elseif ( is_search() ) {
		$items[] = array(
			'label' => sprintf( __( 'Search: %s', 'b2b-catalog' ), get_search_query() ),
			'url'   => get_search_link(),
		);
	} elseif ( is_404() ) {
		$items[] = array(
			'label' => __( 'Page not found', 'b2b-catalog' ),
			'url'   => home_url( '/' ),
		);
	} elseif ( is_archive() ) {
		$items[] = array(
			'label' => get_the_archive_title(),
			'url'   => get_the_archive_link() ?: home_url( '/' ),
		);
	}

	return $items;
}

/**
 * Get the primary product category for a product.
 *
 * @param int $post_id Product ID.
 * @return WP_Term|null
 */
function b2b_get_primary_category( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();
	$terms   = get_the_terms( $post_id, 'product_category' );

	if ( ! $terms || is_wp_error( $terms ) ) {
		return null;
	}

	return $terms[0];
}

/**
 * Build the product enquiry WhatsApp message.
 *
 * @param int $post_id Product ID.
 * @return string
 */
function b2b_product_whatsapp_message( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();

	return sprintf(
		/* translators: %s: product name */
		__( 'Hello Zoriko, I would like a quote for "%s". Please share bulk pricing and availability.', 'b2b-catalog' ),
		get_the_title( $post_id )
	);
}

/**
 * Return the current request URL without query args, for redirects.
 *
 * @return string
 */
function b2b_current_url() {
	$path = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '/';
	$path = strtok( $path, '?' );

	return home_url( $path ? $path : '/' );
}

/**
 * Count published products.
 *
 * @return int
 */
function b2b_product_count() {
	$counts = wp_count_posts( 'product' );

	return isset( $counts->publish ) ? (int) $counts->publish : 0;
}
