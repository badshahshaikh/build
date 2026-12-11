<?php
/**
 * Product archive.
 *
 * @package b2b-lite
 */

get_header();
get_template_part( 'template-parts/breadcrumbs' );

$b2b_company = b2b_lite_company();
?>
<header class="page-hero">
	<div class="container">
		<p class="eyebrow"><?php esc_html_e( 'Gifting catalogue', 'b2b-lite' ); ?></p>
		<h1><?php esc_html_e( 'Corporate gifts & custom merchandise', 'b2b-lite' ); ?></h1>
		<p class="page-hero-lead"><?php echo esc_html( sprintf( __( 'Apparels, caps, pens, keychains, bottles, sports items, gift sets and household products from %s. Filter by category, then send a direct enquiry for bulk pricing and logo branding.', 'b2b-lite' ), $b2b_company['company_name'] ?? get_bloginfo( 'name' ) ) ); ?></p>
	</div>
</header>

<?php get_template_part( 'template-parts/catalogue' ); ?>

<?php get_footer(); ?>
