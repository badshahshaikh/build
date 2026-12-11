<?php
/**
 * Search results.
 *
 * @package b2b-lite
 */

get_header();
get_template_part( 'template-parts/breadcrumbs' );

$b2b_found = isset( $GLOBALS['wp_query']->found_posts ) ? (int) $GLOBALS['wp_query']->found_posts : 0;
?>
<header class="page-hero">
	<div class="container">
		<p class="eyebrow"><?php esc_html_e( 'Search', 'b2b-lite' ); ?></p>
		<h1>
			<?php
			printf(
				/* translators: %s: search query */
				esc_html__( 'Results for “%s”', 'b2b-lite' ),
				esc_html( get_search_query() )
			);
			?>
		</h1>
		<p class="page-hero-lead">
			<?php
			printf(
				/* translators: %s: number of results */
				esc_html( _n( '%s product found in the catalogue.', '%s products found in the catalogue.', $b2b_found, 'b2b-lite' ) ),
				esc_html( number_format_i18n( $b2b_found ) )
			);
			?>
		</p>
		<div class="page-hero-search"><?php get_search_form(); ?></div>
	</div>
</header>

<?php get_template_part( 'template-parts/catalogue' ); ?>

<?php get_footer(); ?>
