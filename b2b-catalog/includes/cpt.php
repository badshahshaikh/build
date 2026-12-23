<?php
/**
 * Content types and taxonomies.
 *
 * @package b2b-catalog
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register products, enquiries and their taxonomies.
 */
function b2b_register_content_types() {
	register_post_type(
		'product',
		array(
			'labels'             => array(
				'name'               => __( 'Products', 'b2b-catalog' ),
				'singular_name'      => __( 'Product', 'b2b-catalog' ),
				'menu_name'          => __( 'Products', 'b2b-catalog' ),
				'add_new'            => __( 'Add Product', 'b2b-catalog' ),
				'add_new_item'       => __( 'Add New Product', 'b2b-catalog' ),
				'edit_item'          => __( 'Edit Product', 'b2b-catalog' ),
				'new_item'           => __( 'New Product', 'b2b-catalog' ),
				'view_item'          => __( 'View Product', 'b2b-catalog' ),
				'search_items'       => __( 'Search Products', 'b2b-catalog' ),
				'not_found'          => __( 'No products found.', 'b2b-catalog' ),
				'not_found_in_trash' => __( 'No products found in Trash.', 'b2b-catalog' ),
				'all_items'          => __( 'All Products', 'b2b-catalog' ),
				'featured_image'     => __( 'Main product image', 'b2b-catalog' ),
				'set_featured_image' => __( 'Set main product image', 'b2b-catalog' ),
			),
			'description'        => __( 'B2B product catalogue entries.', 'b2b-catalog' ),
			'public'             => true,
			'publicly_queryable' => true,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'show_in_rest'       => true,
			'menu_position'      => 20,
			'menu_icon'          => 'dashicons-products',
			'capability_type'    => 'post',
			'hierarchical'       => false,
			'has_archive'        => 'products',
			'rewrite'            => array(
				'slug'       => 'products',
				'with_front' => false,
			),
			'supports'           => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
			'taxonomies'         => array( 'product_category', 'brand' ),
		)
	);

	register_taxonomy(
		'product_category',
		array( 'product' ),
		array(
			'labels'            => array(
				'name'          => __( 'Product Categories', 'b2b-catalog' ),
				'singular_name' => __( 'Product Category', 'b2b-catalog' ),
				'search_items'  => __( 'Search Categories', 'b2b-catalog' ),
				'all_items'     => __( 'All Categories', 'b2b-catalog' ),
				'parent_item'   => __( 'Parent Category', 'b2b-catalog' ),
				'edit_item'     => __( 'Edit Category', 'b2b-catalog' ),
				'update_item'   => __( 'Update Category', 'b2b-catalog' ),
				'add_new_item'  => __( 'Add New Category', 'b2b-catalog' ),
				'menu_name'     => __( 'Categories', 'b2b-catalog' ),
			),
			'description'       => __( 'Hierarchical categories for products.', 'b2b-catalog' ),
			'public'            => true,
			'publicly_queryable' => true,
			'hierarchical'      => true,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array(
				'slug'         => 'product-category',
				'with_front'   => false,
				'hierarchical' => true,
			),
		)
	);

	register_taxonomy(
		'brand',
		array( 'product' ),
		array(
			'labels'            => array(
				'name'          => __( 'Brands', 'b2b-catalog' ),
				'singular_name' => __( 'Brand', 'b2b-catalog' ),
				'search_items'  => __( 'Search Brands', 'b2b-catalog' ),
				'all_items'     => __( 'All Brands', 'b2b-catalog' ),
				'edit_item'     => __( 'Edit Brand', 'b2b-catalog' ),
				'update_item'   => __( 'Update Brand', 'b2b-catalog' ),
				'add_new_item'  => __( 'Add New Brand', 'b2b-catalog' ),
				'menu_name'     => __( 'Brands', 'b2b-catalog' ),
			),
			'description'       => __( 'Manufacturer or supplier brands.', 'b2b-catalog' ),
			'public'            => true,
			'publicly_queryable' => true,
			'hierarchical'      => false,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array(
				'slug'       => 'brand',
				'with_front' => false,
			),
		)
	);

	register_post_type(
		'enquiry',
		array(
			'labels'              => array(
				'name'          => __( 'Enquiries', 'b2b-catalog' ),
				'singular_name' => __( 'Enquiry', 'b2b-catalog' ),
				'menu_name'     => __( 'Enquiries', 'b2b-catalog' ),
				'edit_item'     => __( 'Enquiry Details', 'b2b-catalog' ),
				'view_item'     => __( 'View Enquiry', 'b2b-catalog' ),
				'search_items'  => __( 'Search Enquiries', 'b2b-catalog' ),
				'not_found'     => __( 'No enquiries yet.', 'b2b-catalog' ),
				'all_items'     => __( 'All Enquiries', 'b2b-catalog' ),
			),
			'description'         => __( 'Private enquiries received from the website.', 'b2b-catalog' ),
			'public'              => false,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_rest'        => false,
			'menu_position'       => 21,
			'menu_icon'           => 'dashicons-email-alt',
			'capability_type'     => 'post',
			'map_meta_cap'        => true,
			'hierarchical'        => false,
			'has_archive'         => false,
			'rewrite'             => false,
			'query_var'           => false,
			'supports'            => array( 'title' ),
		)
	);

	register_post_type(
		'testimonial',
		array(
			'labels'             => array(
				'name'               => __( 'Testimonials', 'b2b-catalog' ),
				'singular_name'      => __( 'Testimonial', 'b2b-catalog' ),
				'menu_name'          => __( 'Testimonials', 'b2b-catalog' ),
				'add_new'            => __( 'Add Testimonial', 'b2b-catalog' ),
				'add_new_item'       => __( 'Add New Testimonial', 'b2b-catalog' ),
				'edit_item'          => __( 'Edit Testimonial', 'b2b-catalog' ),
				'new_item'           => __( 'New Testimonial', 'b2b-catalog' ),
				'view_item'          => __( 'View Testimonial', 'b2b-catalog' ),
				'search_items'       => __( 'Search Testimonials', 'b2b-catalog' ),
				'not_found'          => __( 'No testimonials found.', 'b2b-catalog' ),
				'not_found_in_trash' => __( 'No testimonials found in Trash.', 'b2b-catalog' ),
				'all_items'          => __( 'All Testimonials', 'b2b-catalog' ),
				'featured_image'     => __( 'Client photo / logo', 'b2b-catalog' ),
				'set_featured_image' => __( 'Set client photo / logo', 'b2b-catalog' ),
			),
			'description'        => __( 'Client testimonials shown on the website.', 'b2b-catalog' ),
			'public'             => false,
			'publicly_queryable' => false,
			'exclude_from_search'=> true,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'show_in_rest'       => true,
			'menu_position'      => 22,
			'menu_icon'          => 'dashicons-format-quote',
			'capability_type'    => 'post',
			'map_meta_cap'       => true,
			'hierarchical'       => false,
			'has_archive'        => false,
			'rewrite'            => false,
			'query_var'          => false,
			'supports'           => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
		)
	);
}
add_action( 'init', 'b2b_register_content_types', 5 );

/**
 * Product archive: results per page, filters and search post type.
 *
 * @param WP_Query $query Main query.
 */
function b2b_pre_get_posts( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}

	$is_product_context = $query->is_post_type_archive( 'product' ) || $query->is_tax( array( 'product_category', 'brand' ) ) || ( $query->is_search() && 'product' === $query->get( 'post_type' ) );

	if ( $is_product_context ) {
		$query->set( 'posts_per_page', 9 );
	}

	if ( ! $is_product_context ) {
		return;
	}

	$tax_query = array();

	$category = isset( $_GET['product_category'] ) ? sanitize_title( wp_unslash( $_GET['product_category'] ) ) : '';
	if ( $category ) {
		$tax_query[] = array(
			'taxonomy' => 'product_category',
			'field'    => 'slug',
			'terms'    => $category,
		);
	}

	$brands = isset( $_GET['brand'] ) ? (array) wp_unslash( $_GET['brand'] ) : array();
	$brands = array_filter( array_map( 'sanitize_title', $brands ) );
	if ( $brands ) {
		$tax_query[] = array(
			'taxonomy' => 'brand',
			'field'    => 'slug',
			'terms'    => $brands,
		);
	}

	if ( $tax_query ) {
		$existing = $query->get( 'tax_query' );
		$query->set( 'tax_query', array_merge( is_array( $existing ) ? $existing : array(), $tax_query ) );
	}
}
add_action( 'pre_get_posts', 'b2b_pre_get_posts' );

/**
 * Use the product search form for product searches.
 *
 * @param string $form Search form markup.
 * @return string
 */
function b2b_search_form( $form = '' ) {
	$value = get_search_query();
	$uid   = wp_unique_id( 'b2b-search-' );

	return '<form role="search" style="
    margin: auto;
" method="get" class="search-form" action="' . esc_url( home_url( '/' ) ) . '">' .
		'<label class="screen-reader-text" for="' . esc_attr( $uid ) . '">' . esc_html__( 'Search products', 'b2b-catalog' ) . '</label>' .
		'<input type="search" id="' . esc_attr( $uid ) . '" class="search-field" name="s" value="' . esc_attr( $value ) . '" placeholder="' . esc_attr__( 'Search products…', 'b2b-catalog' ) . '" />' .
		'<input type="hidden" name="post_type" value="product" />' .
		'<button type="submit" class="search-submit" aria-label="' . esc_attr__( 'Search', 'b2b-catalog' ) . '">' . b2b_icon( 'search', 20 ) . '</button>' .
		'</form>';
}
add_filter( 'get_search_form', 'b2b_search_form' );
