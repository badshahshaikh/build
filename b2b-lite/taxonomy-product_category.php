<?php
/**
 * Product category archive.
 *
 * @package b2b-lite
 */

get_header();
get_template_part( 'template-parts/breadcrumbs' );

$b2b_term        = get_queried_object();
$b2b_description = $b2b_term instanceof WP_Term ? term_description( $b2b_term ) : '';
?>
<header class="page-hero">
	<div class="container">
		<p class="eyebrow"><?php esc_html_e( 'Gifting catalogue', 'b2b-lite' ); ?></p>
		<h1><?php echo esc_html( single_term_title( '', false ) ); ?></h1>
		<?php if ( $b2b_description ) : ?>
			<div class="page-hero-lead"><?php echo wp_kses_post( $b2b_description ); ?></div>
		<?php else : ?>
			<p class="page-hero-lead"><?php esc_html_e( 'Customisable products with logo branding, bulk pricing and pan-India delivery. Send an enquiry for MOQ and a quote.', 'b2b-lite' ); ?></p>
		<?php endif; ?>
	</div>
</header>

<?php get_template_part( 'template-parts/catalogue' ); ?>

<?php get_footer(); ?>
