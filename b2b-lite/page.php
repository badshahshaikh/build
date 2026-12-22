<?php
/**
 * Standard page.
 *
 * @package b2b-lite
 */

get_header();
get_template_part( 'template-parts/breadcrumbs' );

while ( have_posts() ) :
	the_post();
	$slug      = get_post_field( 'post_name' );
	$is_about  = 'about' === $slug;
	$is_policy = in_array( $slug, array( 'domestic-and-international-couriers' ), true );
	?>
	<header class="page-hero">
		<div class="container">
			<p class="eyebrow"><?php echo esc_html( $is_about ? __( 'Company', 'b2b-lite' ) : __( 'Information', 'b2b-lite' ) ); ?></p>
			<h1><?php the_title(); ?></h1>
			<?php if ( has_excerpt() ) : ?>
				<p class="page-hero-lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
			<?php endif; ?>
		</div>
	</header>

	<article class="page-content section">
		<div class="container">
			<div class="entry-content prose">
				<?php the_content(); ?>
			</div>
		</div>
	</article>

	<?php if ( $is_about || $is_policy ) : ?>
		<section class="cta-band cta-band-compact">
			<div class="container cta-inner">
				<div>
					<h2><?php esc_html_e( 'Have a requirement to discuss?', 'b2b-lite' ); ?></h2>
					<p><?php esc_html_e( 'Send the product, quantity and delivery city. We reply within one business day.', 'b2b-lite' ); ?></p>
				</div>
				<div class="cta-actions">
					<a class="btn btn-primary" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact sales', 'b2b-lite' ); ?></a>
					<a class="cta-phone" href="<?php echo esc_url( b2b_tel_url() ); ?>"><?php echo b2b_lite_icon( 'phone', 17 ); ?><?php echo esc_html( b2b_lite_company( 'phone' ) ); ?></a>
				</div>
			</div>
		</section>
	<?php endif; ?>
	<?php
endwhile;

get_footer();
