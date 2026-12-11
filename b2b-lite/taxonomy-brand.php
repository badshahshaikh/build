<?php
/**
 * Brand archive.
 *
 * @package b2b-lite
 */

get_header();
get_template_part( 'template-parts/breadcrumbs' );

$b2b_term = get_queried_object();
?>
<header class="page-hero">
	<div class="container">
		<p class="eyebrow"><?php esc_html_e( 'Brand', 'b2b-lite' ); ?></p>
		<h1><?php echo esc_html( single_term_title( '', false ) ); ?></h1>
		<?php if ( $b2b_term instanceof WP_Term && $b2b_term->description ) : ?>
			<div class="page-hero-lead"><?php echo wp_kses_post( term_description( $b2b_term ) ); ?></div>
		<?php else : ?>
			<p class="page-hero-lead"><?php esc_html_e( 'Products from this brand, with specifications, MOQ and branding options shown up front.', 'b2b-lite' ); ?></p>
		<?php endif; ?>
	</div>
</header>

<?php get_template_part( 'template-parts/catalogue' ); ?>

<?php get_footer(); ?>
