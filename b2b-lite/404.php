<?php
/**
 * 404 page.
 *
 * @package b2b-lite
 */

get_header();
get_template_part( 'template-parts/breadcrumbs' );

$b2b_cats = get_terms(
	array(
		'taxonomy'   => 'product_category',
		'hide_empty' => true,
	)
);
?>
<section class="page-hero not-found-hero">
	<div class="container">
		<p class="eyebrow"><?php esc_html_e( 'Error 404', 'b2b-lite' ); ?></p>
		<h1><?php esc_html_e( 'That page has moved on.', 'b2b-lite' ); ?></h1>
		<p class="page-hero-lead"><?php esc_html_e( 'The page you were looking for is not here. Search the catalogue or start from one of the categories below.', 'b2b-lite' ); ?></p>
		<div class="not-found-search"><?php get_search_form(); ?></div>
		<div class="empty-actions">
			<a class="btn btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'b2b-lite' ); ?></a>
			<a class="btn btn-outline" href="<?php echo esc_url( get_post_type_archive_link( 'product' ) ); ?>"><?php esc_html_e( 'All products', 'b2b-lite' ); ?></a>
		</div>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="category-grid">
			<?php if ( ! is_wp_error( $b2b_cats ) ) : ?>
				<?php foreach ( $b2b_cats as $b2b_cat ) : ?>
					<a class="category-card" href="<?php echo esc_url( get_term_link( $b2b_cat ) ); ?>">
						<span class="category-icon"><?php echo b2b_lite_icon( b2b_category_icon( $b2b_cat ), 30 ); ?></span>
						<span class="category-body">
							<strong><?php echo esc_html( $b2b_cat->name ); ?></strong>
							<span><?php echo esc_html( sprintf( _n( '%s product', '%s products', $b2b_cat->count, 'b2b-lite' ), number_format_i18n( $b2b_cat->count ) ) ); ?></span>
						</span>
						<span class="category-arrow"><?php echo b2b_lite_icon( 'arrow', 17 ); ?></span>
					</a>
				<?php endforeach; ?>
			<?php endif; ?>
		</div>
	</div>
</section>

<?php get_footer(); ?>
