<?php
/**
 * Clients & Testimonials page template.
 *
 * Template Name: Clients & Testimonials
 *
 * @package b2b-lite
 */

get_header();
get_template_part( 'template-parts/breadcrumbs' );

while ( have_posts() ) :
	the_post();
	$intro = trim( (string) get_the_content() );
	?>
	<header class="page-hero">
		<div class="container">
			<p class="eyebrow"><?php esc_html_e( 'Trust & Results', 'b2b-lite' ); ?></p>
			<h1><?php the_title(); ?></h1>
			<?php if ( has_excerpt() ) : ?>
				<p class="page-hero-lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
			<?php else : ?>
				<p class="page-hero-lead"><?php esc_html_e( 'Businesses across India trust Zoriko for quality gifting, reliable timelines and consistent execution.', 'b2b-lite' ); ?></p>
			<?php endif; ?>
		</div>
	</header>

	<?php if ( $intro ) : ?>
		<section class="page-content section">
			<div class="container">
				<div class="entry-content prose">
					<?php the_content(); ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php
	$testimonials = new WP_Query(
		array(
			'post_type'      => 'testimonial',
			'posts_per_page' => 24,
			'post_status'    => 'publish',
			'orderby'        => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			),
			'no_found_rows'  => true,
		)
	);
	?>

	<section class="section <?php echo $intro ? 'section-tint' : ''; ?>">
		<div class="container">
			<div class="section-head">
				<div>
					<p class="eyebrow"><?php esc_html_e( 'Testimonials', 'b2b-lite' ); ?></p>
					<h2><?php esc_html_e( 'What our clients say', 'b2b-lite' ); ?></h2>
					<p><?php esc_html_e( 'Real feedback from teams we have supported with corporate gifting and manufacturing.', 'b2b-lite' ); ?></p>
				</div>
			</div>

			<?php if ( $testimonials->have_posts() ) : ?>
				<div class="testimonial-grid">
					<?php
					while ( $testimonials->have_posts() ) :
						$testimonials->the_post();
						$company  = (string) get_post_meta( get_the_ID(), '_b2b_testimonial_company', true );
						$role     = (string) get_post_meta( get_the_ID(), '_b2b_testimonial_role', true );
						$rating   = absint( get_post_meta( get_the_ID(), '_b2b_testimonial_rating', true ) );
						$quote    = has_excerpt() ? get_the_excerpt() : wp_trim_words( wp_strip_all_tags( get_the_content() ), 40, '...' );
						$person   = get_the_title();
						$initial  = $person ? strtoupper( mb_substr( $person, 0, 1 ) ) : 'C';
						$has_photo = has_post_thumbnail();
						?>
						<article class="testimonial-card">
							<div class="testimonial-card-top">
								<span class="testimonial-quote-mark" aria-hidden="true"><?php echo b2b_lite_icon( 'quote', 22 ); ?></span>
								<?php if ( $rating > 0 ) : ?>
									<div class="testimonial-rating" aria-label="<?php echo esc_attr( sprintf( __( 'Rated %d out of 5', 'b2b-lite' ), $rating ) ); ?>">
										<?php for ( $i = 1; $i <= 5; $i++ ) : ?>
											<span class="testimonial-star <?php echo $i <= $rating ? 'is-filled' : ''; ?>" aria-hidden="true">?</span>
										<?php endfor; ?>
									</div>
								<?php endif; ?>
							</div>
							<blockquote class="testimonial-quote">
								<p><?php echo esc_html( $quote ); ?></p>
							</blockquote>
							<footer class="testimonial-author">
								<div class="testimonial-avatar <?php echo $has_photo ? 'has-photo' : ''; ?>">
									<?php
									if ( $has_photo ) {
										the_post_thumbnail(
											'thumbnail',
											array(
												'class'   => 'testimonial-avatar-img',
												'alt'     => esc_attr( $person ),
												'loading' => 'lazy',
											)
										);
									} else {
										echo '<span class="testimonial-initial" aria-hidden="true">' . esc_html( $initial ) . '</span>';
									}
									?>
								</div>
								<div class="testimonial-meta">
									<strong class="testimonial-name"><?php echo esc_html( $person ); ?></strong>
									<?php if ( $role || $company ) : ?>
										<span class="testimonial-company">
											<?php
											$meta_line = array_filter( array( $role, $company ) );
											echo esc_html( implode( ', ', $meta_line ) );
											?>
										</span>
									<?php endif; ?>
								</div>
							</footer>
						</article>
						<?php
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			<?php else : ?>
				<div class="empty-state">
					<?php echo b2b_lite_icon( 'quote', 36 ); ?>
					<h2><?php esc_html_e( 'Testimonials coming soon', 'b2b-lite' ); ?></h2>
					<p><?php esc_html_e( 'We are gathering feedback from our clients. In the meantime, reach out and we will be happy to share references.', 'b2b-lite' ); ?></p>
					<div class="empty-actions">
						<a class="btn btn-primary" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact us', 'b2b-lite' ); ?></a>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<section class="cta-band cta-band-compact">
		<div class="container cta-inner">
			<div>
				<h2><?php esc_html_e( 'Want to be our next success story?', 'b2b-lite' ); ?></h2>
				<p><?php esc_html_e( 'Share your requirement and we will get back within one business day with options and pricing.', 'b2b-lite' ); ?></p>
			</div>
			<div class="cta-actions">
				<a class="btn btn-primary" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Get a quote', 'b2b-lite' ); ?></a>
				<a class="cta-phone" href="<?php echo esc_url( b2b_tel_url() ); ?>"><?php echo b2b_lite_icon( 'phone', 17 ); ?><?php echo esc_html( b2b_lite_company( 'phone' ) ); ?></a>
			</div>
		</div>
	</section>
	<?php
endwhile;

get_footer();
