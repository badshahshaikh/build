<?php
/**
 * Contact page template.
 *
 * Template Name: Contact Page
 *
 * @package b2b-lite
 */

get_header();
get_template_part( 'template-parts/breadcrumbs' );

$b2b_company = b2b_lite_company();
$b2b_address = isset( $b2b_company['address'] ) ? $b2b_company['address'] : '';

while ( have_posts() ) :
	the_post();
	?>
	<header class="page-hero">
		<div class="container">
			<p class="eyebrow"><?php esc_html_e( 'Get in touch', 'b2b-lite' ); ?></p>
			<h1><?php the_title(); ?></h1>
		</div>
	</header>

	<div class="container contact-layout section">
		<div class="contact-info">
			<div class="entry-content contact-intro prose">
				<?php the_content(); ?>
			</div>

			<div class="contact-card">
				<h2><?php esc_html_e( 'Company details', 'b2b-lite' ); ?></h2>
				<ul class="contact-list">
					<li>
						<span class="contact-icon"><?php echo b2b_lite_icon( 'map', 19 ); ?></span>
						<span><?php echo nl2br( esc_html( $b2b_address ) ); ?></span>
					</li>
					<li>
						<span class="contact-icon"><?php echo b2b_lite_icon( 'phone', 19 ); ?></span>
						<a href="<?php echo esc_url( b2b_tel_url() ); ?>"><?php echo esc_html( $b2b_company['phone'] ?? '' ); ?></a>
					</li>
					<li>
						<span class="contact-icon"><?php echo b2b_lite_icon( 'whatsapp', 19 ); ?></span>
						<a href="<?php echo esc_url( b2b_whatsapp_url( __( 'Hello, I have a requirement. Please share pricing and availability.', 'b2b-lite' ) ) ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $b2b_company['whatsapp'] ?? '' ); ?></a>
					</li>
					<li>
						<span class="contact-icon"><?php echo b2b_lite_icon( 'mail', 19 ); ?></span>
						<a href="mailto:<?php echo esc_attr( $b2b_company['email'] ?? '' ); ?>"><?php echo esc_html( $b2b_company['email'] ?? '' ); ?></a>
					</li>
					<?php if ( ! empty( $b2b_company['gst'] ) ) : ?>
						<li>
							<span class="contact-icon"><?php echo b2b_lite_icon( 'gst', 19 ); ?></span>
							<span><?php echo esc_html( sprintf( __( 'GSTIN: %s', 'b2b-lite' ), $b2b_company['gst'] ) ); ?></span>
						</li>
					<?php endif; ?>
					<li>
						<span class="contact-icon"><?php echo b2b_lite_icon( 'clock', 19 ); ?></span>
						<span><?php echo esc_html( $b2b_company['hours'] ?? '' ); ?></span>
					</li>
				</ul>
				<div class="contact-actions">
					<a class="btn btn-primary" href="<?php echo esc_url( b2b_tel_url() ); ?>"><?php echo b2b_lite_icon( 'phone', 17 ); ?><?php esc_html_e( 'Call now', 'b2b-lite' ); ?></a>
					<a class="btn btn-whatsapp" href="<?php echo esc_url( b2b_whatsapp_url( __( 'Hello, I have a requirement. Please share pricing and availability.', 'b2b-lite' ) ) ); ?>" target="_blank" rel="noopener"><?php echo b2b_lite_icon( 'whatsapp', 17 ); ?><?php esc_html_e( 'WhatsApp', 'b2b-lite' ); ?></a>
				</div>
			</div>
		</div>

		<div class="contact-form-column">
			<h2><?php esc_html_e( 'Send an enquiry', 'b2b-lite' ); ?></h2>
			<p class="contact-form-lead"><?php esc_html_e( 'Tell us the product, quantity and delivery city. All fields marked * are required.', 'b2b-lite' ); ?></p>
			<?php
			if ( function_exists( 'b2b_the_enquiry_form' ) ) {
				b2b_the_enquiry_form( array( 'heading' => __( 'Your requirement', 'b2b-lite' ) ) );
			}
			?>
		</div>
	</div>
	<?php
endwhile;

get_footer();
