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
 * Clean 24x24 stroke icons (currentColor). Unknown names fall back to a
 * generic box so the output is never empty.
 *
 * @param string $name Icon name.
 * @param int    $size Pixel size.
 * @return string
 */
function b2b_icon( $name, $size = 24 ) {
	$icons = array(
		'arrow'   => '<path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>',
		'ball'    => '<circle cx="12" cy="12" r="10"/><path d="M11.9 7.8a16 16 0 0 1 10.2 4.1"/><path d="M12 12a13 13 0 0 1-8.7 5"/><path d="M16.8 13.6a16 16 0 0 1-9.3 7.3"/><path d="M20.7 17A13 13 0 0 0 12 12a13 13 0 0 1 0-10"/><path d="M8.2 15.4A16 16 0 0 1 6.5 3.7"/>',
		'bottle'  => '<path d="M8 2h8"/><path d="M9 2v2.8a4 4 0 0 1-.7 2.2l-.6 1A4 4 0 0 0 7 10.2V20a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2v-9.8a4 4 0 0 0-.7-2.2l-.6-1A4 4 0 0 1 15 4.8V2"/><path d="M7 15a6.5 6.5 0 0 1 5 0 6.5 6.5 0 0 0 5 0"/>',
		'box'     => '<path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/>',
		'cap'     => '<path d="M12 4a8 8 0 0 0-8 8v3h16v-3a8 8 0 0 0-8-8Z"/><path d="M4 15v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/><path d="M12 4v4"/>',
		'check'   => '<path d="M20 6 9 17l-5-5"/>',
		'clock'   => '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',
		'close'   => '<path d="M18 6 6 18"/><path d="m6 6 12 12"/>',
		'factory' => '<path d="M12 16h.01"/><path d="M16 16h.01"/><path d="M3 19a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V8.5a.5.5 0 0 0-.77-.42l-4.46 2.84a.5.5 0 0 1-.77-.42v-2a.5.5 0 0 0-.77-.42L9.77 10.92A.5.5 0 0 1 9 10.5V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2z"/><path d="M8 16h.01"/>',
		'filter'  => '<path d="M10 5H3"/><path d="M12 19H3"/><path d="M14 3v4"/><path d="M16 17v4"/><path d="M21 12h-9"/><path d="M21 19h-5"/><path d="M21 5h-7"/><path d="M8 10v4"/><path d="M8 12H3"/>',
		'gift'    => '<path d="M12 7v14"/><path d="M20 11v8a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-8"/><path d="M7.5 7a1 1 0 0 1 0-5A4.8 8 0 0 1 12 7a4.8 8 0 0 1 4.5-5 1 1 0 0 1 0 5"/><rect x="3" y="7" width="18" height="4" rx="1"/>',
		'gst'     => '<path d="M13 16H8"/><path d="M14 8H8"/><path d="M16 12H8"/><path d="M4 3a1 1 0 0 1 1-1 1.3 1.3 0 0 1 .7.2l.93.6a1.3 1.3 0 0 0 1.4 0l.94-.6a1.3 1.3 0 0 1 1.4 0l.93.6a1.3 1.3 0 0 0 1.4 0l.93-.6a1.3 1.3 0 0 1 1.4 0l.94.6a1.3 1.3 0 0 0 1.4 0l.93-.6A1.3 1.3 0 0 1 19 2a1 1 0 0 1 1 1v18a1 1 0 0 1-1 1 1.3 1.3 0 0 1-.7-.2l-.93-.6a1.3 1.3 0 0 0-1.4 0l-.94.6a1.3 1.3 0 0 1-1.4 0l-.93-.6a1.3 1.3 0 0 0-1.4 0l-.93.6a1.3 1.3 0 0 1-1.4 0l-.94-.6a1.3 1.3 0 0 0-1.4 0l-.93.6a1.3 1.3 0 0 1-.7.2 1 1 0 0 1-1-1z"/>',
		'home'    => '<path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8"/><path d="M3 10a2 2 0 0 1 .71-1.53l7-6a2 2 0 0 1 2.58 0l7 6A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>',
		'key'     => '<path d="M2.59 17.41A2 2 0 0 0 2 18.83V21a1 1 0 0 0 1 1h3a1 1 0 0 0 1-1v-1a1 1 0 0 1 1-1h1a1 1 0 0 0 1-1v-1a1 1 0 0 1 1-1h.17a2 2 0 0 0 1.42-.59l.81-.81a6.5 6.5 0 1 0-4-4z"/><circle cx="16.5" cy="7.5" r=".5" fill="currentColor" stroke="none"/>',
		'mail'    => '<path d="m22 7-8.99 5.73a2 2 0 0 1-2.01 0L2 7"/><rect x="2" y="4" width="20" height="16" rx="2"/>',
		'map'     => '<path d="M20 10c0 4.99-5.54 10.19-7.4 11.8a1 1 0 0 1-1.2 0C9.54 20.19 4 14.99 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/>',
		'menu'    => '<path d="M4 5h16"/><path d="M4 12h16"/><path d="M4 19h16"/>',
		'pen'     => '<path d="M13 21h8"/><path d="M21.17 6.81a1 1 0 0 0-3.98-3.98L3.84 16.17a2 2 0 0 0-.5.83l-1.32 4.35a.5.5 0 0 0 .62.62l4.35-1.32a2 2 0 0 0 .83-.5z"/>',
		'phone'   => '<path d="M13.83 16.57a1 1 0 0 0 1.21-.3l.36-.47A2 2 0 0 1 17 15h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2A18 18 0 0 1 2 4a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v3a2 2 0 0 1-.8 1.6l-.47.35a1 1 0 0 0-.29 1.23 14 14 0 0 0 6.39 6.39"/>',
		'print'   => '<path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M6 9V3a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v6"/><rect x="6" y="14" width="12" height="8" rx="1"/>',
		'search'  => '<path d="m21 21-4.34-4.34"/><circle cx="11" cy="11" r="8"/>',
		'shield'  => '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/>',
		'shirt'   => '<path d="M20.38 3.46 16 2a4 4 0 0 1-8 0L3.62 3.46a2 2 0 0 0-1.34 2.23l.58 3.47a1 1 0 0 0 .99.84H6v10c0 1.1.9 2 2 2h8a2 2 0 0 0 2-2V10h2.15a1 1 0 0 0 .99-.84l.58-3.47a2 2 0 0 0-1.34-2.23"/>',
		'star'    => '<path d="M11.53 2.3a.53.53 0 0 1 .95 0l2.31 4.68a2.12 2.12 0 0 0 1.59 1.16l5.17.75a.53.53 0 0 1 .29.91l-3.73 3.64a2.12 2.12 0 0 0-.61 1.87l.88 5.14a.53.53 0 0 1-.77.56l-4.62-2.43a2.12 2.12 0 0 0-1.97 0l-4.62 2.43a.53.53 0 0 1-.77-.56l.88-5.14a2.12 2.12 0 0 0-.61-1.87L2.16 9.8a.53.53 0 0 1 .29-.91l5.17-.75a2.12 2.12 0 0 0 1.59-1.16z"/>',
		'tag'     => '<path d="M12.59 2.59A2 2 0 0 0 11.17 2H4a2 2 0 0 0-2 2v7.17a2 2 0 0 0 .59 1.42l8.7 8.7a2.43 2.43 0 0 0 3.42 0l6.58-6.58a2.43 2.43 0 0 0 0-3.42z"/><circle cx="7.5" cy="7.5" r=".5" fill="currentColor" stroke="none"/>',
		'truck'   => '<path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/><path d="M15 18H9"/><path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.62l-3.48-4.35A1 1 0 0 0 17.52 8H14"/><circle cx="17" cy="18" r="2"/><circle cx="7" cy="18" r="2"/>',
		'whatsapp' => '<path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5Z"/>',
	);

	$name = is_string( $name ) ? sanitize_key( $name ) : 'box';
	$path = isset( $icons[ $name ] ) ? $icons[ $name ] : $icons['box'];
	$size = max( 10, min( 96, (int) $size ) );

	$svg = '<svg class="icon icon-' . esc_attr( $name ) . '" width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $path . '</svg>';

	$allowed = array(
		'svg'    => array(
			'class'           => true,
			'width'           => true,
			'height'          => true,
			'viewBox'         => true,
			'fill'            => true,
			'stroke'          => true,
			'stroke-width'    => true,
			'stroke-linecap'  => true,
			'stroke-linejoin' => true,
			'aria-hidden'     => true,
			'focusable'       => true,
			'xmlns'           => true,
		),
		'path'   => array(
			'd'      => true,
			'fill'   => true,
			'stroke' => true,
		),
		'circle' => array(
			'cx'     => true,
			'cy'     => true,
			'r'      => true,
			'fill'   => true,
			'stroke' => true,
		),
		'rect'   => array(
			'x'      => true,
			'y'      => true,
			'width'  => true,
			'height' => true,
			'rx'     => true,
			'ry'     => true,
			'fill'   => true,
			'stroke' => true,
		),
		'line'   => array(
			'x1' => true,
			'y1' => true,
			'x2' => true,
			'y2' => true,
		),
		'polyline' => array(
			'points' => true,
		),
	);

	return wp_kses( $svg, $allowed );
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
