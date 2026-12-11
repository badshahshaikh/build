<?php
/**
 * Single product.
 *
 * @package b2b-lite
 */

get_header();
get_template_part( 'template-parts/breadcrumbs' );

while ( have_posts() ) :
	the_post();

	$b2b_id       = get_the_ID();
	$b2b_meta     = b2b_get_product_meta( $b2b_id );
	$b2b_gallery  = b2b_get_gallery_ids( $b2b_id );
	$b2b_main_id  = $b2b_gallery ? $b2b_gallery[0] : 0;
	$b2b_category = b2b_get_primary_category( $b2b_id );
	$b2b_excerpt  = get_the_excerpt();

	if ( ! $b2b_excerpt ) {
		$b2b_excerpt = wp_trim_words( wp_strip_all_tags( get_the_content() ), 32, '…' );
	}
	?>
	<div class="container product-layout">
		<div class="product-hero">
			<div class="product-gallery" data-b2b-gallery-main>
				<?php if ( $b2b_main_id ) : ?>
					<?php b2b_the_picture( $b2b_main_id, 'b2b-large', array( 'sizes' => '(max-width: 900px) 100vw, 580px', 'loading' => 'eager', 'fetchpriority' => 'high', 'class' => 'gallery-main-img' ) ); ?>
				<?php else : ?>
					<div class="b2b-img-placeholder"><?php echo b2b_lite_icon( 'gift', 72 ); ?></div>
				<?php endif; ?>

				<?php if ( count( $b2b_gallery ) > 1 ) : ?>
					<div class="product-gallery-thumbs" aria-label="<?php esc_attr_e( 'Product images', 'b2b-lite' ); ?>">
						<?php foreach ( $b2b_gallery as $b2b_index => $b2b_image_id ) : ?>
							<?php
							$b2b_full = wp_get_attachment_image_src( $b2b_image_id, 'b2b-large' );
							if ( ! $b2b_full ) {
								$b2b_full = wp_get_attachment_image_src( $b2b_image_id, 'full' );
							}
							$b2b_srcset      = wp_get_attachment_image_srcset( $b2b_image_id, 'b2b-large' );
							$b2b_webp        = $b2b_full ? b2b_webp_url( $b2b_full[0] ) : '';
							$b2b_webp_srcset = $b2b_srcset ? b2b_webp_srcset( $b2b_srcset ) : '';
							$b2b_alt         = get_post_meta( $b2b_image_id, '_wp_attachment_image_alt', true );
							$b2b_alt         = $b2b_alt ? $b2b_alt : get_the_title();
							?>
							<button
								type="button"
								class="gallery-thumb<?php echo 0 === $b2b_index ? ' is-active' : ''; ?>"
								data-gallery-thumb
								data-src="<?php echo esc_url( $b2b_full ? $b2b_full[0] : '' ); ?>"
								data-srcset="<?php echo esc_attr( $b2b_srcset ? $b2b_srcset : '' ); ?>"
								data-webp-src="<?php echo esc_url( $b2b_webp ); ?>"
								data-webp-srcset="<?php echo esc_attr( $b2b_webp_srcset ); ?>"
								data-width="<?php echo esc_attr( $b2b_full ? $b2b_full[1] : '' ); ?>"
								data-height="<?php echo esc_attr( $b2b_full ? $b2b_full[2] : '' ); ?>"
								data-alt="<?php echo esc_attr( $b2b_alt ); ?>"
								aria-pressed="<?php echo 0 === $b2b_index ? 'true' : 'false'; ?>"
								aria-label="<?php echo esc_attr( sprintf( __( 'Show product image %d', 'b2b-lite' ), $b2b_index + 1 ) ); ?>"
							>
								<?php b2b_the_picture( $b2b_image_id, 'b2b-thumb', array( 'alt' => $b2b_alt, 'sizes' => '120px' ) ); ?>
							</button>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>

			<div class="product-summary">
				<?php if ( $b2b_category ) : ?>
					<a class="card-cat" href="<?php echo esc_url( get_term_link( $b2b_category ) ); ?>"><?php echo esc_html( $b2b_category->name ); ?></a>
				<?php endif; ?>
				<h1><?php the_title(); ?></h1>
				<p class="product-lead"><?php echo esc_html( $b2b_excerpt ); ?></p>

				<ul class="product-facts">
					<?php if ( $b2b_meta['moq'] ) : ?>
						<li><span><?php esc_html_e( 'MOQ', 'b2b-lite' ); ?></span><strong><?php echo esc_html( trim( $b2b_meta['moq'] . ' ' . $b2b_meta['unit'] ) ); ?></strong></li>
					<?php endif; ?>
					<?php if ( $b2b_meta['material'] ) : ?>
						<li><span><?php esc_html_e( 'Material', 'b2b-lite' ); ?></span><strong><?php echo esc_html( $b2b_meta['material'] ); ?></strong></li>
					<?php endif; ?>
					<?php if ( $b2b_meta['origin'] ) : ?>
						<li><span><?php esc_html_e( 'Origin', 'b2b-lite' ); ?></span><strong><?php echo esc_html( $b2b_meta['origin'] ); ?></strong></li>
					<?php endif; ?>
					<?php if ( $b2b_category ) : ?>
						<li><span><?php esc_html_e( 'Category', 'b2b-lite' ); ?></span><strong><?php echo esc_html( $b2b_category->name ); ?></strong></li>
					<?php endif; ?>
				</ul>

				<?php if ( $b2b_meta['customization'] ) : ?>
					<div class="customization-box">
						<strong><?php esc_html_e( 'Customisation', 'b2b-lite' ); ?></strong>
						<span><?php echo esc_html( $b2b_meta['customization'] ); ?></span>
					</div>
				<?php endif; ?>

				<div class="product-actions">
					<button class="btn btn-primary" type="button" data-open-enquiry><?php echo b2b_lite_icon( 'mail', 18 ); ?><?php esc_html_e( 'Get Best Price', 'b2b-lite' ); ?></button>
					<a class="btn btn-outline" href="<?php echo esc_url( b2b_tel_url() ); ?>"><?php echo b2b_lite_icon( 'phone', 18 ); ?><?php esc_html_e( 'Call Now', 'b2b-lite' ); ?></a>
					<a class="btn btn-whatsapp" href="<?php echo esc_url( b2b_whatsapp_url( b2b_product_whatsapp_message( $b2b_id ) ) ); ?>" target="_blank" rel="noopener"><?php echo b2b_lite_icon( 'whatsapp', 18 ); ?><?php esc_html_e( 'WhatsApp', 'b2b-lite' ); ?></a>
				</div>

				<ul class="product-trust">
					<li><?php echo b2b_lite_icon( 'check', 16 ); ?><?php esc_html_e( 'Bulk and project pricing', 'b2b-lite' ); ?></li>
					<li><?php echo b2b_lite_icon( 'check', 16 ); ?><?php esc_html_e( 'Logo printing and engraving', 'b2b-lite' ); ?></li>
					<li><?php echo b2b_lite_icon( 'check', 16 ); ?><?php esc_html_e( 'Pan-India dispatch', 'b2b-lite' ); ?></li>
				</ul>
			</div>
		</div>

		<div class="product-details">
			<div class="product-overview entry-content">
				<?php the_content(); ?>
			</div>

			<aside class="product-specs">
				<h2><?php esc_html_e( 'Specifications', 'b2b-lite' ); ?></h2>
				<table class="specs-table">
					<tbody>
						<?php if ( $b2b_category ) : ?>
							<tr><th scope="row"><?php esc_html_e( 'Category', 'b2b-lite' ); ?></th><td><?php echo esc_html( $b2b_category->name ); ?></td></tr>
						<?php endif; ?>
						<?php if ( $b2b_meta['moq'] ) : ?>
							<tr><th scope="row"><?php esc_html_e( 'Minimum order', 'b2b-lite' ); ?></th><td><?php echo esc_html( trim( $b2b_meta['moq'] . ' ' . $b2b_meta['unit'] ) ); ?></td></tr>
						<?php endif; ?>
						<?php if ( $b2b_meta['material'] ) : ?>
							<tr><th scope="row"><?php esc_html_e( 'Material', 'b2b-lite' ); ?></th><td><?php echo esc_html( $b2b_meta['material'] ); ?></td></tr>
						<?php endif; ?>
						<?php if ( $b2b_meta['origin'] ) : ?>
							<tr><th scope="row"><?php esc_html_e( 'Country of origin', 'b2b-lite' ); ?></th><td><?php echo esc_html( $b2b_meta['origin'] ); ?></td></tr>
						<?php endif; ?>
						<?php if ( $b2b_meta['customization'] ) : ?>
							<tr><th scope="row"><?php esc_html_e( 'Branding', 'b2b-lite' ); ?></th><td><?php echo esc_html( $b2b_meta['customization'] ); ?></td></tr>
						<?php endif; ?>
						<?php foreach ( $b2b_meta['specs'] as $b2b_spec ) : ?>
							<?php if ( '' === trim( (string) ( $b2b_spec['key'] ?? '' ) ) ) : ?>
								<?php continue; ?>
							<?php endif; ?>
							<tr><th scope="row"><?php echo esc_html( $b2b_spec['key'] ); ?></th><td><?php echo esc_html( $b2b_spec['value'] ); ?></td></tr>
						<?php endforeach; ?>
					</tbody>
				</table>
				<p class="specs-note"><?php esc_html_e( 'Specifications are indicative. Confirm critical dimensions and branding details with our sales team before ordering.', 'b2b-lite' ); ?></p>
			</aside>
		</div>

		<section class="product-enquiry-section" id="enquiry-section">
			<div class="product-enquiry-copy">
				<p class="eyebrow eyebrow-light"><?php esc_html_e( 'Request a quote', 'b2b-lite' ); ?></p>
				<h2><?php esc_html_e( 'Get the best price', 'b2b-lite' ); ?></h2>
				<p><?php esc_html_e( 'Share your quantity, branding requirement and delivery city. We will confirm availability, lead time and bulk pricing — usually within one business day.', 'b2b-lite' ); ?></p>
				<ul class="product-trust">
					<li><?php echo b2b_lite_icon( 'check', 16 ); ?><?php esc_html_e( 'No payment on this website', 'b2b-lite' ); ?></li>
					<li><?php echo b2b_lite_icon( 'check', 16 ); ?><?php esc_html_e( 'Direct response from our sales team', 'b2b-lite' ); ?></li>
					<li><?php echo b2b_lite_icon( 'check', 16 ); ?><?php esc_html_e( 'Sampling before bulk production', 'b2b-lite' ); ?></li>
				</ul>
			</div>
			<div class="enquiry-card">
				<h3><?php echo esc_html( sprintf( __( 'Enquire about %s', 'b2b-lite' ), get_the_title() ) ); ?></h3>
				<p><?php esc_html_e( 'Send your requirement and our team will reply with a quote.', 'b2b-lite' ); ?></p>
				<button class="btn btn-primary" type="button" data-open-enquiry><?php echo b2b_lite_icon( 'mail', 18 ); ?><?php esc_html_e( 'Get Best Price', 'b2b-lite' ); ?></button>
				<a class="btn btn-whatsapp" href="<?php echo esc_url( b2b_whatsapp_url( b2b_product_whatsapp_message( $b2b_id ) ) ); ?>" target="_blank" rel="noopener"><?php echo b2b_lite_icon( 'whatsapp', 18 ); ?><?php esc_html_e( 'WhatsApp Us', 'b2b-lite' ); ?></a>
				<p class="enquiry-note"><?php echo b2b_lite_icon( 'clock', 15 ); ?><?php esc_html_e( 'Response within one business day', 'b2b-lite' ); ?></p>
			</div>
		</section>
	</div>

	<?php
	$b2b_related_args = array(
		'post_type'      => 'product',
		'posts_per_page' => 4,
		'post__not_in'   => array( $b2b_id ),
		'no_found_rows'  => true,
	);

	if ( $b2b_category ) {
		$b2b_related_args['tax_query'] = array(
			array(
				'taxonomy' => 'product_category',
				'field'    => 'term_id',
				'terms'    => $b2b_category->term_id,
			),
		);
	}

	$b2b_related = new WP_Query( $b2b_related_args );

	if ( ! $b2b_related->have_posts() ) {
		$b2b_related = new WP_Query(
			array(
				'post_type'      => 'product',
				'posts_per_page' => 4,
				'post__not_in'   => array( $b2b_id ),
				'no_found_rows'  => true,
			)
		);
	}

	if ( $b2b_related->have_posts() ) :
		?>
		<section class="section section-tint related-section">
			<div class="container">
				<div class="section-head">
					<div>
						<p class="eyebrow"><?php esc_html_e( 'Keep looking', 'b2b-lite' ); ?></p>
						<h2><?php esc_html_e( 'Related products', 'b2b-lite' ); ?></h2>
					</div>
					<a class="link-more" href="<?php echo esc_url( get_post_type_archive_link( 'product' ) ); ?>"><?php esc_html_e( 'All products', 'b2b-lite' ); ?> <?php echo b2b_lite_icon( 'arrow', 16 ); ?></a>
				</div>
				<div class="product-grid">
					<?php
					while ( $b2b_related->have_posts() ) :
						$b2b_related->the_post();
						get_template_part( 'template-parts/product-card' );
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			</div>
		</section>
		<?php
	endif;

endwhile;

get_footer();
