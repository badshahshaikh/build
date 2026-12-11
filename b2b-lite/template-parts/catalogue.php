<?php
/**
 * Catalogue layout with filters, product grid and pagination.
 *
 * @package b2b-lite
 */

$b2b_archive = get_post_type_archive_link( 'product' );
$b2b_archive = $b2b_archive ? $b2b_archive : home_url( '/products/' );

$b2b_current_cat = '';
if ( is_tax( 'product_category' ) ) {
	$b2b_term = get_queried_object();
	$b2b_current_cat = $b2b_term instanceof WP_Term ? $b2b_term->slug : '';
} elseif ( isset( $_GET['product_category'] ) ) {
	$b2b_current_cat = sanitize_title( wp_unslash( $_GET['product_category'] ) );
}

$b2b_current_brands = array();
if ( is_tax( 'brand' ) ) {
	$b2b_term = get_queried_object();
	if ( $b2b_term instanceof WP_Term ) {
		$b2b_current_brands[] = $b2b_term->slug;
	}
}
if ( isset( $_GET['brand'] ) ) {
	$b2b_current_brands = array_merge( $b2b_current_brands, array_map( 'sanitize_title', (array) wp_unslash( $_GET['brand'] ) ) );
}
$b2b_current_brands = array_unique( array_filter( $b2b_current_brands ) );

$b2b_search_value = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : get_search_query();

$b2b_categories = get_terms(
	array(
		'taxonomy'   => 'product_category',
		'hide_empty' => true,
	)
);
$b2b_brands = get_terms(
	array(
		'taxonomy'   => 'brand',
		'hide_empty' => true,
	)
);

$b2b_found = isset( $GLOBALS['wp_query']->found_posts ) ? (int) $GLOBALS['wp_query']->found_posts : 0;
?>
<div class="catalogue-layout container">
	<aside class="filters" id="catalogue-filters" aria-label="<?php esc_attr_e( 'Product filters', 'b2b-lite' ); ?>">
		<div class="filters-head">
			<h2><?php esc_html_e( 'Filter products', 'b2b-lite' ); ?></h2>
			<button type="button" class="filters-close" data-filters-close aria-label="<?php esc_attr_e( 'Close filters', 'b2b-lite' ); ?>"><?php echo b2b_lite_icon( 'close', 22 ); ?></button>
		</div>

		<form class="filters-form" method="get" action="<?php echo esc_url( $b2b_archive ); ?>">
			<input type="hidden" name="post_type" value="product" />

			<div class="filter-group">
				<label for="filter-search"><?php esc_html_e( 'Search', 'b2b-lite' ); ?></label>
				<div class="filter-search">
					<input type="search" id="filter-search" name="s" value="<?php echo esc_attr( $b2b_search_value ); ?>" placeholder="<?php esc_attr_e( 'Product or material', 'b2b-lite' ); ?>" />
					<button type="submit" aria-label="<?php esc_attr_e( 'Search', 'b2b-lite' ); ?>"><?php echo b2b_lite_icon( 'search', 18 ); ?></button>
				</div>
			</div>

			<div class="filter-group">
				<label for="filter-category"><?php esc_html_e( 'Category', 'b2b-lite' ); ?></label>
				<select name="product_category" id="filter-category">
					<option value=""><?php esc_html_e( 'All categories', 'b2b-lite' ); ?></option>
					<?php if ( ! is_wp_error( $b2b_categories ) ) : ?>
						<?php foreach ( $b2b_categories as $b2b_category ) : ?>
							<option value="<?php echo esc_attr( $b2b_category->slug ); ?>" <?php selected( $b2b_current_cat, $b2b_category->slug ); ?>>
								<?php echo esc_html( $b2b_category->name ); ?> (<?php echo esc_html( $b2b_category->count ); ?>)
							</option>
						<?php endforeach; ?>
					<?php endif; ?>
				</select>
			</div>

			<?php if ( ! is_wp_error( $b2b_brands ) && $b2b_brands ) : ?>
				<div class="filter-group">
					<span class="filter-label"><?php esc_html_e( 'Brand', 'b2b-lite' ); ?></span>
					<?php foreach ( $b2b_brands as $b2b_brand ) : ?>
						<label class="filter-check">
							<input type="checkbox" name="brand[]" value="<?php echo esc_attr( $b2b_brand->slug ); ?>" <?php checked( in_array( $b2b_brand->slug, $b2b_current_brands, true ) ); ?> />
							<span><?php echo esc_html( $b2b_brand->name ); ?></span>
							<em><?php echo esc_html( $b2b_brand->count ); ?></em>
						</label>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<div class="filter-actions">
				<button type="submit" class="btn btn-primary"><?php esc_html_e( 'Apply filters', 'b2b-lite' ); ?></button>
				<a class="filter-reset" href="<?php echo esc_url( $b2b_archive ); ?>"><?php esc_html_e( 'Reset', 'b2b-lite' ); ?></a>
			</div>
		</form>

		<div class="filter-help">
			<strong><?php esc_html_e( 'Cannot find it?', 'b2b-lite' ); ?></strong>
			<p><?php esc_html_e( 'Tell us the specification and quantity — we will source it.', 'b2b-lite' ); ?></p>
			<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Send a sourcing request', 'b2b-lite' ); ?> <?php echo b2b_lite_icon( 'arrow', 14 ); ?></a>
		</div>
	</aside>

	<div class="catalogue-results">
		<div class="results-bar">
			<p>
				<?php
				printf(
					/* translators: %s: number of products */
					esc_html( _n( '%s product', '%s products', $b2b_found, 'b2b-lite' ) ),
					'<strong>' . esc_html( number_format_i18n( $b2b_found ) ) . '</strong>'
				);
				?>
				<?php if ( $b2b_search_value ) : ?>
					<span class="results-query"><?php echo esc_html( sprintf( __( 'for “%s”', 'b2b-lite' ), $b2b_search_value ) ); ?></span>
				<?php endif; ?>
			</p>
			<button type="button" class="btn btn-outline btn-sm filters-toggle" data-filters-toggle aria-controls="catalogue-filters" aria-expanded="false"><?php echo b2b_lite_icon( 'filter', 17 ); ?><?php esc_html_e( 'Filters', 'b2b-lite' ); ?></button>
		</div>

		<?php if ( have_posts() ) : ?>
			<div class="product-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/product-card' );
				endwhile;
				?>
			</div>

			<?php
			the_posts_pagination(
				array(
					'mid_size'           => 1,
					'prev_text'          => __( 'Previous', 'b2b-lite' ),
					'next_text'          => __( 'Next', 'b2b-lite' ),
					'screen_reader_text' => __( 'Products navigation', 'b2b-lite' ),
					'class'              => 'pagination',
				)
			);
			?>
		<?php else : ?>
			<div class="empty-state">
				<?php echo b2b_lite_icon( 'search', 40 ); ?>
				<h2><?php esc_html_e( 'No products matched.', 'b2b-lite' ); ?></h2>
				<p><?php esc_html_e( 'Try a different keyword or clear the filters. We can also source a specification on request.', 'b2b-lite' ); ?></p>
				<div class="empty-actions">
					<a class="btn btn-primary" href="<?php echo esc_url( $b2b_archive ); ?>"><?php esc_html_e( 'View all products', 'b2b-lite' ); ?></a>
					<a class="btn btn-outline" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Request sourcing', 'b2b-lite' ); ?></a>
				</div>
			</div>
		<?php endif; ?>
	</div>
</div>
