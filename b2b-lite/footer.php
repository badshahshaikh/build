<?php
/**
 * Footer.
 *
 * @package b2b-lite
 */

$b2b_company = b2b_lite_company();
$b2b_cats    = get_terms(
	array(
		'taxonomy'   => 'product_category',
		'hide_empty' => true,
		'parent'     => 0,
	)
);
$b2b_gst         = ! empty( $b2b_company['gst'] ) ? $b2b_company['gst'] : '';
$b2b_logo_id     = isset( $b2b_company['logo'] ) ? absint( $b2b_company['logo'] ) : 0;
$b2b_logo        = $b2b_logo_id ? wp_get_attachment_image_src( $b2b_logo_id, 'medium' ) : false;
$b2b_product_id  = is_singular( 'product' ) ? get_the_ID() : 0;
$b2b_wa_message  = $b2b_product_id
	? b2b_product_whatsapp_message( $b2b_product_id )
	: __( 'Hello Zoriko, I have a requirement. Please share bulk pricing and availability.', 'b2b-lite' );
?>
</main>

<footer class="site-footer">
	<div class="container footer-grid">
		<div class="footer-brand">
			<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php if ( $b2b_logo ) : ?>
					<img class="brand-logo" src="<?php echo esc_url( $b2b_logo[0] ); ?>" width="<?php echo esc_attr( $b2b_logo[1] ); ?>" height="<?php echo esc_attr( $b2b_logo[2] ); ?>" alt="<?php echo esc_attr( $b2b_company['company_name'] ?? get_bloginfo( 'name' ) ); ?>" loading="lazy" />
				<?php else : ?>
					<span class="brand-mark"><?php echo b2b_lite_icon( 'star', 22 ); ?></span>
					<span class="brand-text">
						<span class="brand-name"><?php echo esc_html( $b2b_company['company_name'] ?? get_bloginfo( 'name' ) ); ?></span>
						<span class="brand-tag"><?php esc_html_e( 'Gifting & Manufacturing', 'b2b-lite' ); ?></span>
					</span>
				<?php endif; ?>
			</a>
			<p><?php echo esc_html( $b2b_company['tagline'] ?? get_bloginfo( 'description' ) ); ?></p>
			<p><?php echo nl2br( esc_html( $b2b_company['address'] ?? '' ) ); ?></p>
			<?php if ( $b2b_gst ) : ?>
				<p><strong><?php esc_html_e( 'GSTIN:', 'b2b-lite' ); ?></strong> <?php echo esc_html( $b2b_gst ); ?></p>
			<?php endif; ?>
		</div>

		<div>
			<h2><?php esc_html_e( 'Company', 'b2b-lite' ); ?></h2>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'container'      => false,
					'menu_class'     => 'footer-menu',
					'fallback_cb'    => false,
					'depth'          => 1,
				)
			);
			?>
		</div>

		<div>
			<h2><?php esc_html_e( 'Categories', 'b2b-lite' ); ?></h2>
			<ul>
				<?php if ( ! is_wp_error( $b2b_cats ) ) : ?>
					<?php foreach ( $b2b_cats as $b2b_cat ) : ?>
						<li><a href="<?php echo esc_url( get_term_link( $b2b_cat ) ); ?>"><?php echo esc_html( $b2b_cat->name ); ?></a></li>
					<?php endforeach; ?>
				<?php endif; ?>
			</ul>
		</div>

		<div>
			<h2><?php esc_html_e( 'Talk to sales', 'b2b-lite' ); ?></h2>
			<ul class="footer-contact">
				<li><?php echo b2b_lite_icon( 'phone', 17 ); ?><a href="<?php echo esc_url( b2b_tel_url() ); ?>"><?php echo esc_html( $b2b_company['phone'] ?? '' ); ?></a></li>
				<li><?php echo b2b_lite_icon( 'whatsapp', 17 ); ?><a href="<?php echo esc_url( b2b_whatsapp_url( $b2b_wa_message ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'WhatsApp us', 'b2b-lite' ); ?></a></li>
				<li><?php echo b2b_lite_icon( 'mail', 17 ); ?><a href="mailto:<?php echo esc_attr( $b2b_company['email'] ?? '' ); ?>"><?php echo esc_html( $b2b_company['email'] ?? '' ); ?></a></li>
				<li><?php echo b2b_lite_icon( 'clock', 17 ); ?><span><?php echo esc_html( $b2b_company['hours'] ?? '' ); ?></span></li>
			</ul>
			<button class="btn btn-primary btn-sm" type="button" data-open-enquiry><?php esc_html_e( 'Send an enquiry', 'b2b-lite' ); ?></button>
		</div>
	</div>

	<div class="footer-bottom">
		<div class="container">
			<span>© <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo esc_html( $b2b_company['company_name'] ?? get_bloginfo( 'name' ) ); ?>. <?php esc_html_e( 'All rights reserved.', 'b2b-lite' ); ?></span>
			<span>
				<a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>"><?php esc_html_e( 'Privacy Policy', 'b2b-lite' ); ?></a>
				<span aria-hidden="true">·</span>
				<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact', 'b2b-lite' ); ?></a>
			</span>
		</div>
	</div>
</footer>

<a class="whatsapp-float" href="<?php echo esc_url( b2b_whatsapp_url( $b2b_wa_message ) ); ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'Chat with Zoriko on WhatsApp', 'b2b-lite' ); ?>">
	<?php echo b2b_lite_icon( 'whatsapp', 26 ); ?>
</a>

<button class="contact-tab" type="button" data-open-enquiry aria-controls="contact-panel" aria-expanded="false"><?php esc_html_e( 'Contact Us', 'b2b-lite' ); ?></button>

<div class="panel-overlay" data-close-enquiry></div>

<aside class="contact-panel" id="contact-panel" aria-labelledby="contact-panel-title" aria-hidden="true">
	<div class="contact-panel-head">
		<div>
			<h2 id="contact-panel-title"><?php esc_html_e( 'Get a bulk quote', 'b2b-lite' ); ?></h2>
			<p><?php esc_html_e( 'Reply within one business day', 'b2b-lite' ); ?></p>
		</div>
		<button class="contact-panel-close" type="button" data-close-enquiry aria-label="<?php esc_attr_e( 'Close enquiry panel', 'b2b-lite' ); ?>"><?php echo b2b_lite_icon( 'close', 22 ); ?></button>
	</div>

	<div class="contact-panel-quick">
		<a href="<?php echo esc_url( b2b_tel_url() ); ?>"><?php echo b2b_lite_icon( 'phone', 17 ); ?><?php echo esc_html( $b2b_company['phone'] ?? '' ); ?></a>
		<a href="<?php echo esc_url( b2b_whatsapp_url( $b2b_wa_message ) ); ?>" target="_blank" rel="noopener"><?php echo b2b_lite_icon( 'whatsapp', 17 ); ?><?php esc_html_e( 'WhatsApp', 'b2b-lite' ); ?></a>
	</div>

	<?php
	if ( function_exists( 'b2b_the_enquiry_form' ) ) {
		b2b_the_enquiry_form(
			array(
				'product_id' => $b2b_product_id,
				'heading'    => $b2b_product_id ? sprintf( __( 'Enquire: %s', 'b2b-lite' ), get_the_title( $b2b_product_id ) ) : __( 'Tell us your requirement', 'b2b-lite' ),
			)
		);
	}
	?>
</aside>

<nav class="mobile-bottom-bar" aria-label="<?php esc_attr_e( 'Contact actions', 'b2b-lite' ); ?>">
	<a class="bar-action" href="<?php echo esc_url( b2b_tel_url() ); ?>"><?php echo b2b_lite_icon( 'phone', 19 ); ?><span><?php esc_html_e( 'Call', 'b2b-lite' ); ?></span></a>
	<a class="bar-action" href="<?php echo esc_url( b2b_whatsapp_url( $b2b_wa_message ) ); ?>" target="_blank" rel="noopener"><?php echo b2b_lite_icon( 'whatsapp', 19 ); ?><span><?php esc_html_e( 'WhatsApp', 'b2b-lite' ); ?></span></a>
	<button class="bar-action bar-action-primary" type="button" data-open-enquiry><?php echo b2b_lite_icon( 'mail', 19 ); ?><span><?php esc_html_e( 'Enquiry', 'b2b-lite' ); ?></span></button>
</nav>

<?php wp_footer(); ?>
</body>
</html>
