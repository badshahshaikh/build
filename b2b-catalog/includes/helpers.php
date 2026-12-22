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
 * Render an icon using Font Awesome 6 Free.
 *
 * Maps theme icon names to FA classes. Unknown names fall back to a safe
 * generic icon so output is never empty.
 *
 * @param string $name Icon name.
 * @param int    $size Pixel size.
 * @return string
 */
function b2b_icon( $name, $size = 24 ) {
	$map = array(
		'arrow'       => 'fa-solid fa-arrow-right',
		'arrow-right' => 'fa-solid fa-arrow-right',
		'ball'        => 'fa-solid fa-futbol',
		'bottle'      => 'fa-solid fa-bottle-water',
		'box'         => 'fa-solid fa-box-open',
		'cap'         => 'fa-solid fa-hat-cowboy',
		'check'       => 'fa-solid fa-check',
		'clock'       => 'fa-regular fa-clock',
		'close'       => 'fa-solid fa-xmark',
		'factory'     => 'fa-solid fa-industry',
		'file'        => 'fa-regular fa-file-lines',
		'filter'      => 'fa-solid fa-sliders',
		'gift'        => 'fa-solid fa-gift',
		'gst'         => 'fa-solid fa-file-invoice',
		'home'        => 'fa-solid fa-house',
		'key'         => 'fa-solid fa-key',
		'mail'        => 'fa-solid fa-envelope',
		'map'         => 'fa-solid fa-location-dot',
		'menu'        => 'fa-solid fa-bars',
		'pen'         => 'fa-solid fa-pen',
		'phone'       => 'fa-solid fa-phone',
		'play'        => 'fa-solid fa-play',
		'print'       => 'fa-solid fa-print',
		'quote'       => 'fa-solid fa-quote-left',
		'search'      => 'fa-solid fa-magnifying-glass',
		'shield'      => 'fa-solid fa-shield-halved',
		'shirt'       => 'fa-solid fa-shirt',
		'star'        => 'fa-solid fa-star',
		'tag'         => 'fa-solid fa-tag',
		'truck'       => 'fa-solid fa-truck',
		'whatsapp'    => 'fa-brands fa-whatsapp',
		'facebook'    => 'fa-brands fa-facebook-f',
		'instagram'   => 'fa-brands fa-instagram',
	);

	$name  = is_string( $name ) ? sanitize_key( $name ) : 'box';
	$class = isset( $map[ $name ] ) ? $map[ $name ] : $map['box'];
	$size  = max( 10, min( 96, (int) $size ) );

	return '<i class="icon icon-' . esc_attr( $name ) . ' ' . esc_attr( $class ) . '" style="font-size:' . $size . 'px" aria-hidden="true"></i>';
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
