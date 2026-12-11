<?php
/**
 * Core sitemap and robots.txt integration.
 *
 * @package b2b-catalog
 */

defined( 'ABSPATH' ) || exit;

/**
 * Ensure products are included in the core sitemap.
 *
 * @param array $post_types Sitemap post types.
 * @return array
 */
function b2b_sitemap_post_types( $post_types ) {
	$product = get_post_type_object( 'product' );
	if ( $product ) {
		$post_types['product'] = $product;
	}

	unset( $post_types['enquiry'] );

	return $post_types;
}
add_filter( 'wp_sitemaps_post_types', 'b2b_sitemap_post_types' );

/**
 * Ensure product categories and brands are included in the core sitemap.
 *
 * @param array $taxonomies Sitemap taxonomies.
 * @return array
 */
function b2b_sitemap_taxonomies( $taxonomies ) {
	foreach ( array( 'product_category', 'brand' ) as $name ) {
		$taxonomy = get_taxonomy( $name );
		if ( $taxonomy ) {
			$taxonomies[ $name ] = $taxonomy;
		}
	}

	return $taxonomies;
}
add_filter( 'wp_sitemaps_taxonomies', 'b2b_sitemap_taxonomies' );

/**
 * Provide a clean virtual robots.txt.
 *
 * @param string $output Robots output.
 * @param bool   $public Whether the site is public.
 * @return string
 */
function b2b_robots_txt( $output, $public ) {
	if ( ! $public ) {
		return $output;
	}

	$lines = array(
		'User-agent: *',
		'Allow: /',
		'Disallow: /wp-admin/',
		'Allow: /wp-admin/admin-ajax.php',
		'Disallow: /?s=',
		'Disallow: /search/',
		'',
		'Sitemap: ' . home_url( '/wp-sitemap.xml' ),
		'',
	);

	return implode( "\n", $lines );
}
add_filter( 'robots_txt', 'b2b_robots_txt', 10, 2 );
