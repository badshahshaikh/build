<?php
/**
 * JSON-LD structured data.
 *
 * @package b2b-catalog
 */

defined( 'ABSPATH' ) || exit;

/**
 * Parse the company address into a schema PostalAddress.
 *
 * @return array
 */
function b2b_schema_address() {
	$address = (string) b2b_get_company( 'address' );
	$lines   = array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', $address ) ) );

	return array(
		'@type'           => 'PostalAddress',
		'streetAddress'   => implode( ', ', $lines ),
		'addressCountry'  => 'IN',
	);
}

/**
 * Organization + LocalBusiness + WebSite + breadcrumb + product graph.
 */
function b2b_output_schema() {
	if ( is_feed() || is_robots() || is_admin() ) {
		return;
	}

	$company = b2b_get_company();
	$logo_id = absint( $company['logo'] );
	$logo    = $logo_id ? wp_get_attachment_image_url( $logo_id, 'full' ) : '';
	$home    = home_url( '/' );
	$graph   = array();

	$organization = array(
		'@type'       => 'Organization',
		'@id'         => $home . '#organization',
		'name'        => $company['company_name'],
		'alternateName' => 'Zoriko',
		'description' => $company['tagline'],
		'url'         => $home,
		'email'       => $company['email'],
		'telephone'   => $company['phone'],
		'address'     => b2b_schema_address(),
		'areaServed'  => array(
			'@type' => 'Country',
			'name'  => 'India',
		),
		'knowsAbout'  => array( 'Corporate gifting', 'Promotional apparel', 'Caps', 'Pens', 'Keychains', 'Drinkware', 'Sports items', 'Household and utility products' ),
		'contactPoint' => array(
			'@type'             => 'ContactPoint',
			'contactType'       => 'sales',
			'telephone'         => $company['phone'],
			'email'             => $company['email'],
			'areaServed'        => 'IN',
			'availableLanguage' => array( 'English', 'Hindi' ),
		),
	);
	if ( $logo ) {
		$organization['logo'] = array(
			'@type' => 'ImageObject',
			'url'   => $logo,
		);
	}
	if ( ! empty( $company['website'] ) ) {
		$organization['sameAs'] = array( $company['website'] );
	}
	if ( $company['gst'] ) {
		$organization['taxID'] = $company['gst'];
	}
	$graph[] = $organization;

	$local_business = array(
		'@type'       => 'LocalBusiness',
		'@id'         => $home . '#localbusiness',
		'name'        => $company['company_name'],
		'description' => $company['tagline'],
		'url'         => $home,
		'telephone'   => $company['phone'],
		'email'       => $company['email'],
		'address'     => b2b_schema_address(),
		'areaServed'  => array(
			'@type' => 'Country',
			'name'  => 'India',
		),
		'priceRange'  => '₹₹',
		'currenciesAccepted' => 'INR',
		'parentOrganization' => array( '@id' => $home . '#organization' ),
	);
	if ( $logo ) {
		$local_business['image'] = $logo;
	}
	if ( $company['hours'] ) {
		$local_business['openingHours'] = $company['hours'];
	}
	$graph[] = $local_business;

	$graph[] = array(
		'@type'      => 'WebSite',
		'@id'        => $home . '#website',
		'url'        => $home,
		'name'       => $company['company_name'],
		'publisher'  => array( '@id' => $home . '#organization' ),
		'inLanguage' => 'en-IN',
		'potentialAction' => array(
			'@type'       => 'SearchAction',
			'target'      => array(
				'@type'       => 'EntryPoint',
				'urlTemplate' => $home . '?s={search_term_string}&post_type=product',
			),
			'query-input' => 'required name=search_term_string',
		),
	);

	$breadcrumbs = b2b_get_breadcrumbs();
	if ( count( $breadcrumbs ) > 1 && ! is_404() && ! is_search() ) {
		$items = array();
		foreach ( $breadcrumbs as $index => $crumb ) {
			if ( empty( $crumb['url'] ) ) {
				continue;
			}
			$items[] = array(
				'@type'    => 'ListItem',
				'position' => $index + 1,
				'name'     => $crumb['label'],
				'item'     => $crumb['url'],
			);
		}
		if ( $items ) {
			$graph[] = array(
				'@type'           => 'BreadcrumbList',
				'@id'             => b2b_canonical_url() . '#breadcrumb',
				'itemListElement' => $items,
			);
		}
	}

	if ( is_singular( 'product' ) ) {
		$post_id = get_queried_object_id();
		$meta    = b2b_get_product_meta( $post_id );
		$images  = array();
		foreach ( array_slice( b2b_get_gallery_ids( $post_id ), 0, 6 ) as $image_id ) {
			$url = wp_get_attachment_image_url( $image_id, 'large' );
			if ( $url ) {
				$images[] = $url;
			}
		}

		$brands  = get_the_terms( $post_id, 'brand' );
		$brand   = $brands && ! is_wp_error( $brands ) ? $brands[0]->name : $company['company_name'];
		$category = b2b_get_primary_category( $post_id );
		$description = b2b_seo_description_for_post( get_post( $post_id ) );

		$product = array(
			'@type'       => 'Product',
			'@id'         => get_permalink( $post_id ) . '#product',
			'name'        => get_the_title( $post_id ),
			'url'         => get_permalink( $post_id ),
			'description' => $description,
			'brand'       => array(
				'@type' => 'Brand',
				'name'  => $brand,
			),
			'category'    => $category ? $category->name : __( 'Corporate gifting', 'b2b-catalog' ),
			'seller'      => array( '@id' => $home . '#organization' ),
		);

		if ( $images ) {
			$product['image'] = $images;
		}
		if ( $meta['material'] ) {
			$product['material'] = $meta['material'];
		}
		if ( $meta['origin'] ) {
			$product['countryOfOrigin'] = $meta['origin'];
		}

		$properties = array();
		foreach ( $meta['specs'] as $spec ) {
			if ( '' === trim( (string) ( $spec['key'] ?? '' ) ) ) {
				continue;
			}
			$properties[] = array(
				'@type' => 'PropertyValue',
				'name'  => $spec['key'],
				'value' => $spec['value'],
			);
		}
		if ( $meta['moq'] ) {
			$properties[] = array(
				'@type' => 'PropertyValue',
				'name'  => __( 'Minimum order quantity', 'b2b-catalog' ),
				'value' => trim( $meta['moq'] . ' ' . $meta['unit'] ),
			);
		}
		if ( $properties ) {
			$product['additionalProperty'] = $properties;
		}

		$graph[] = $product;
	}

	if ( ( is_post_type_archive( 'product' ) || is_tax( 'product_category' ) || is_tax( 'brand' ) ) && isset( $GLOBALS['wp_query']->posts ) ) {
		$items = array();
		$index = 1;
		foreach ( $GLOBALS['wp_query']->posts as $post ) {
			if ( 'product' !== $post->post_type ) {
				continue;
			}
			$items[] = array(
				'@type'    => 'ListItem',
				'position' => $index,
				'url'      => get_permalink( $post ),
				'name'     => get_the_title( $post ),
			);
			$index++;
		}
		if ( $items ) {
			$graph[] = array(
				'@type'           => 'ItemList',
				'name'            => b2b_seo_title(),
				'itemListElement' => $items,
			);
		}
	}

	$data = array(
		'@context' => 'https://schema.org',
		'@graph'   => $graph,
	);

	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP ) . '</script>' . "\n";
}
add_action( 'wp_head', 'b2b_output_schema', 20 );
