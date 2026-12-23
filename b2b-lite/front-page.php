<?php
/**
 * Front page.
 *
 * @package b2b-lite
 */

get_header();

$b2b_company = b2b_lite_company();
$b2b_cats    = get_terms(
	array(
		'taxonomy'   => 'product_category',
		'hide_empty' => true,
		'parent'     => 0,
	)
);

$b2b_featured_query = new WP_Query(
	array(
		'post_type'      => 'product',
		'posts_per_page' => 3,
		'meta_key'       => '_b2b_featured',
		'meta_value'     => '1',
		'no_found_rows'  => true,
	)
);

if ( ! $b2b_featured_query->have_posts() ) {
	$b2b_featured_query = new WP_Query(
		array(
			'post_type'      => 'product',
			'posts_per_page' => 3,
			'no_found_rows'  => true,
		)
	);
}

$b2b_hero_image = 0;
if ( ! empty( $b2b_featured_query->posts[0] ) ) {
	$b2b_hero_image = (int) get_post_thumbnail_id( $b2b_featured_query->posts[0]->ID );
}
?>

<section class="hero hero-video">
	<div class="hero-video-bg" aria-hidden="true">
		<video class="hero-video-media" autoplay muted loop playsinline preload="metadata" poster="<?php echo esc_url( get_template_directory_uri() . '/assets/video/hero-poster.jpg' ); ?>">
			<source src="<?php echo esc_url( get_template_directory_uri() . '/assets/video/hero.mp4' ); ?>" type="video/mp4">
		</video>
		<span class="hero-video-overlay"></span>
	</div>
	<div class="container hero-grid">
		<div class="hero-copy">
			<p class="eyebrow"><?php esc_html_e( 'Gifting & Manufacturing', 'b2b-lite' ); ?></p>
			<h1><?php esc_html_e( 'Branded gifts your team', 'b2b-lite' ); ?> <em><?php esc_html_e( 'actually keeps.', 'b2b-lite' ); ?></em></h1>
			<p class="hero-lead"><?php esc_html_e( 'Apparels, caps, pens, keychains, bottles, sports items, corporate gift sets and plastic-steel household products — customised with your logo and delivered pan-India.', 'b2b-lite' ); ?></p>

			<div class="hero-actions">
				<a class="btn btn-primary" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php echo b2b_lite_icon( 'mail', 18 ); ?><?php esc_html_e( 'Get Bulk Quote', 'b2b-lite' ); ?></a>
				<a class="btn btn-whatsapp" href="<?php echo esc_url( b2b_whatsapp_url( __( 'Hello Zoriko, I would like a bulk quote for corporate gifting.', 'b2b-lite' ) ) ); ?>" target="_blank" rel="noopener"><?php echo b2b_lite_icon( 'whatsapp', 18 ); ?><?php esc_html_e( 'WhatsApp Us', 'b2b-lite' ); ?></a>
			</div>

			<ul class="hero-points">
				<li><?php echo b2b_lite_icon( 'print', 17 ); ?><?php esc_html_e( 'Logo printing', 'b2b-lite' ); ?></li>
				<li><?php echo b2b_lite_icon( 'tag', 17 ); ?><?php esc_html_e( 'Bulk pricing', 'b2b-lite' ); ?></li>
				<li><?php echo b2b_lite_icon( 'truck', 17 ); ?><?php esc_html_e( 'Pan-India delivery', 'b2b-lite' ); ?></li>
				<li><?php echo b2b_lite_icon( 'clock', 17 ); ?><?php esc_html_e( '24-hour response', 'b2b-lite' ); ?></li>
			</ul>
		</div>

		<div class="hero-media hero-media-video-note" aria-hidden="true">
			<div class="hero-badge">
				<?php echo b2b_lite_icon( 'star', 26 ); ?>
				<span><strong><?php esc_html_e( 'MOQ from 25', 'b2b-lite' ); ?></strong> <?php esc_html_e( 'Sampling before bulk', 'b2b-lite' ); ?></span>
			</div>
		</div>
	</div>
</section>

<section class="section category-section">
	<div class="container">
		<div class="section-head" data-reveal>
			<div>
				<p class="eyebrow"><?php esc_html_e( 'Catalogue', 'b2b-lite' ); ?></p>
				<h2><?php esc_html_e( 'Shop by category', 'b2b-lite' ); ?></h2>
				<p><?php esc_html_e( 'Eight gifting and utility ranges, ready for your logo.', 'b2b-lite' ); ?></p>
			</div>
			<a class="link-more" href="<?php echo esc_url( get_post_type_archive_link( 'product' ) ); ?>"><?php esc_html_e( 'All products', 'b2b-lite' ); ?> <?php echo b2b_lite_icon( 'arrow', 16 ); ?></a>
		</div>
		<div class="category-grid">
			<?php if ( ! is_wp_error( $b2b_cats ) ) : ?>
				<?php foreach ( $b2b_cats as $b2b_cat ) : ?>
					<a class="category-card" data-reveal href="<?php echo esc_url( get_term_link( $b2b_cat ) ); ?>">
						<span class="category-icon"><?php echo b2b_lite_icon( b2b_category_icon( $b2b_cat ), 30 ); ?></span>
						<span class="category-body">
							<strong><?php echo esc_html( $b2b_cat->name ); ?></strong>
							<span><?php echo esc_html( $b2b_cat->description ? wp_trim_words( $b2b_cat->description, 8, 'â€¦' ) : sprintf( _n( '%s product', '%s products', $b2b_cat->count, 'b2b-lite' ), number_format_i18n( $b2b_cat->count ) ) ); ?></span>
						</span>
						<span class="category-count"><?php echo esc_html( $b2b_cat->count ); ?></span>
						<span class="category-arrow"><?php echo b2b_lite_icon( 'arrow', 17 ); ?></span>
					</a>
				<?php endforeach; ?>
			<?php endif; ?>
		</div>
	</div>
</section>

<section class="section section-tint">
	<div class="container">
		<div class="section-head" data-reveal>
			<div>
				<p class="eyebrow"><?php esc_html_e( 'Popular right now', 'b2b-lite' ); ?></p>
				<h2><?php esc_html_e( 'Featured products', 'b2b-lite' ); ?></h2>
			</div>
			<a class="link-more" href="<?php echo esc_url( get_post_type_archive_link( 'product' ) ); ?>"><?php esc_html_e( 'Browse the catalogue', 'b2b-lite' ); ?> <?php echo b2b_lite_icon( 'arrow', 16 ); ?></a>
		</div>

		<?php if ( $b2b_featured_query->have_posts() ) : ?>
			<div class="product-grid">
				<?php
				while ( $b2b_featured_query->have_posts() ) :
					$b2b_featured_query->the_post();
					get_template_part( 'template-parts/product-card' );
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		<?php else : ?>
			<p><?php esc_html_e( 'Products are being added. Please check back soon or send us your requirement.', 'b2b-lite' ); ?></p>
		<?php endif; ?>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="section-head" data-reveal>
			<div>
				<p class="eyebrow"><?php esc_html_e( 'Why Zoriko', 'b2b-lite' ); ?></p>
				<h2><?php esc_html_e( 'One partner for branded merchandise', 'b2b-lite' ); ?></h2>
				<p><?php esc_html_e( 'Sourcing, sampling, branding and dispatch â€” handled by one team.', 'b2b-lite' ); ?></p>
			</div>
		</div>
		<div class="why-grid">
			<div class="why-card" data-reveal>
				<span class="why-icon"><?php echo b2b_lite_icon( 'print', 24 ); ?></span>
				<h3><?php esc_html_e( 'Customisation', 'b2b-lite' ); ?></h3>
				<p><?php esc_html_e( 'Screen printing, embroidery, laser engraving, UV print and debossing on every product range.', 'b2b-lite' ); ?></p>
			</div>
			<div class="why-card" data-reveal>
				<span class="why-icon"><?php echo b2b_lite_icon( 'tag', 24 ); ?></span>
				<h3><?php esc_html_e( 'Bulk pricing', 'b2b-lite' ); ?></h3>
				<p><?php esc_html_e( 'Rates structured for 50, 500 or 5,000 pieces, with clear MOQs and quantity breaks.', 'b2b-lite' ); ?></p>
			</div>
			<div class="why-card" data-reveal>
				<span class="why-icon"><?php echo b2b_lite_icon( 'star', 24 ); ?></span>
				<h3><?php esc_html_e( 'Logo printing', 'b2b-lite' ); ?></h3>
				<p><?php esc_html_e( 'Approved digital or physical proofs before production, so your logo looks right every time.', 'b2b-lite' ); ?></p>
			</div>
			<div class="why-card" data-reveal>
				<span class="why-icon"><?php echo b2b_lite_icon( 'truck', 24 ); ?></span>
				<h3><?php esc_html_e( 'Pan-India delivery', 'b2b-lite' ); ?></h3>
				<p><?php esc_html_e( 'Dispatch to one office or multiple locations, with tracking and GST invoicing.', 'b2b-lite' ); ?></p>
			</div>
		</div>
	</div>
</section>

<section class="section section-tint">
	<div class="container print-grid">
		<div class="print-copy">
			<p class="eyebrow"><?php esc_html_e( 'Your logo, done properly', 'b2b-lite' ); ?></p>
			<h2><?php esc_html_e( 'Logo printing & branding', 'b2b-lite' ); ?></h2>
			<p><?php esc_html_e( 'The right branding method depends on the product and the artwork. We advise on placement, colour and durability, then produce a sample for approval.', 'b2b-lite' ); ?></p>
			<div class="print-methods">
				<div class="print-method"><strong><?php esc_html_e( 'Screen printing', 'b2b-lite' ); ?></strong><span><?php esc_html_e( 'T-shirts, bottles, pens', 'b2b-lite' ); ?></span></div>
				<div class="print-method"><strong><?php esc_html_e( 'Embroidery', 'b2b-lite' ); ?></strong><span><?php esc_html_e( 'Polos, caps, bags', 'b2b-lite' ); ?></span></div>
				<div class="print-method"><strong><?php esc_html_e( 'Laser engraving', 'b2b-lite' ); ?></strong><span><?php esc_html_e( 'Metal pens, keychains, steel', 'b2b-lite' ); ?></span></div>
				<div class="print-method"><strong><?php esc_html_e( 'UV & foil print', 'b2b-lite' ); ?></strong><span><?php esc_html_e( 'Gift boxes, plastic, leather', 'b2b-lite' ); ?></span></div>
			</div>
			<a class="btn btn-outline" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Discuss your branding', 'b2b-lite' ); ?> <?php echo b2b_lite_icon( 'arrow', 16 ); ?></a>
		</div>
		<div class="print-media" aria-hidden="true">
			<div class="tile why-card" data-reveal><span class="why-icon"><?php echo b2b_lite_icon( 'shirt', 22 ); ?></span><h3><?php esc_html_e( 'Apparel', 'b2b-lite' ); ?></h3></div>
			<div class="tile why-card" data-reveal><span class="why-icon"><?php echo b2b_lite_icon( 'cap', 22 ); ?></span><h3><?php esc_html_e( 'Caps', 'b2b-lite' ); ?></h3></div>
			<div class="tile why-card" data-reveal><span class="why-icon"><?php echo b2b_lite_icon( 'bottle', 22 ); ?></span><h3><?php esc_html_e( 'Drinkware', 'b2b-lite' ); ?></h3></div>
			<div class="tile why-card" data-reveal><span class="why-icon"><?php echo b2b_lite_icon( 'gift', 22 ); ?></span><h3><?php esc_html_e( 'Gift sets', 'b2b-lite' ); ?></h3></div>
		</div>
	</div>
</section>

<section class="cta-band">
	<div class="container cta-inner" data-reveal>
		<div>
			<p class="eyebrow eyebrow-light"><?php esc_html_e( 'Ready to order?', 'b2b-lite' ); ?></p>
			<h2><?php esc_html_e( 'Send your requirement. Get a real answer.', 'b2b-lite' ); ?></h2>
			<p><?php esc_html_e( 'Share the product, quantity, branding and delivery city. We will confirm availability, lead time and bulk pricing.', 'b2b-lite' ); ?></p>
		</div>
		<div class="cta-actions">
			<a class="btn btn-primary" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Get Bulk Quote', 'b2b-lite' ); ?> <?php echo b2b_lite_icon( 'arrow', 16 ); ?></a>
			<a class="btn btn-ghost" href="<?php echo esc_url( b2b_whatsapp_url( __( 'Hello Zoriko, I have a requirement. Please share bulk pricing and availability.', 'b2b-lite' ) ) ); ?>" target="_blank" rel="noopener"><?php echo b2b_lite_icon( 'whatsapp', 18 ); ?><?php esc_html_e( 'WhatsApp Us', 'b2b-lite' ); ?></a>
			<a class="cta-phone" href="<?php echo esc_url( b2b_tel_url() ); ?>"><?php echo b2b_lite_icon( 'phone', 17 ); ?><?php echo esc_html( $b2b_company['phone'] ?? '' ); ?></a>
		</div>
	</div>
</section>

<?php get_footer(); ?>
