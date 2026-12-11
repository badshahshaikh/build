<?php
/**
 * Company Info settings page.
 *
 * @package b2b-catalog
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the setting, section and fields.
 */
function b2b_register_company_settings() {
	register_setting(
		'b2b_company_group',
		'b2b_company',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'b2b_sanitize_company_options',
			'default'           => b2b_company_defaults(),
		)
	);

	add_settings_section(
		'b2b_company_main',
		__( 'Company details', 'b2b-catalog' ),
		'__return_false',
		'b2b-company'
	);

	$fields = array(
		'company_name' => array( __( 'Company name', 'b2b-catalog' ), 'text' ),
		'tagline'      => array( __( 'Tagline', 'b2b-catalog' ), 'text' ),
		'phone'        => array( __( 'Phone number', 'b2b-catalog' ), 'text' ),
		'whatsapp'     => array( __( 'WhatsApp number', 'b2b-catalog' ), 'text' ),
		'email'        => array( __( 'Email address', 'b2b-catalog' ), 'email' ),
		'website'      => array( __( 'Website', 'b2b-catalog' ), 'text' ),
		'address'      => array( __( 'Address', 'b2b-catalog' ), 'textarea' ),
		'gst'          => array( __( 'GST number (optional)', 'b2b-catalog' ), 'text' ),
		'hours'        => array( __( 'Business hours', 'b2b-catalog' ), 'text' ),
		'logo'         => array( __( 'Company logo', 'b2b-catalog' ), 'logo' ),
	);

	foreach ( $fields as $key => $field ) {
		add_settings_field(
			'b2b_company_' . $key,
			$field[0],
			'b2b_render_company_field',
			'b2b-company',
			'b2b_company_main',
			array(
				'key'  => $key,
				'type' => $field[1],
			)
		);
	}
}
add_action( 'admin_init', 'b2b_register_company_settings' );

/**
 * Render one settings field.
 *
 * @param array $args Field args.
 */
function b2b_render_company_field( $args ) {
	$company = b2b_get_company();
	$key     = $args['key'];
	$type    = $args['type'];
	$value   = $company[ $key ] ?? '';
	$name    = 'b2b_company[' . $key . ']';

	if ( 'textarea' === $type ) {
		echo '<textarea class="large-text" rows="4" id="b2b_company_' . esc_attr( $key ) . '" name="' . esc_attr( $name ) . '">' . esc_textarea( $value ) . '</textarea>';
	} elseif ( 'logo' === $type ) {
		$logo_id  = absint( $value );
		$logo_url = $logo_id ? wp_get_attachment_image_url( $logo_id, 'medium' ) : '';
		?>
		<div class="b2b-logo-field">
			<input type="hidden" id="b2b_company_logo" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $logo_id ); ?>" />
			<div class="b2b-logo-preview" id="b2b-logo-preview">
				<?php if ( $logo_url ) : ?>
					<img src="<?php echo esc_url( $logo_url ); ?>" alt="" />
				<?php endif; ?>
			</div>
			<button type="button" class="button" id="b2b-logo-upload"><?php esc_html_e( 'Choose logo', 'b2b-catalog' ); ?></button>
			<button type="button" class="button-link" id="b2b-logo-remove"><?php esc_html_e( 'Remove', 'b2b-catalog' ); ?></button>
			<p class="description"><?php esc_html_e( 'Used in the header, footer and structured data. A transparent PNG or SVG-to-PNG works best.', 'b2b-catalog' ); ?></p>
		</div>
		<?php
	} else {
		echo '<input type="' . esc_attr( $type ) . '" class="regular-text" id="b2b_company_' . esc_attr( $key ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $value ) . '" />';
	}

	if ( 'phone' === $key || 'whatsapp' === $key ) {
		echo '<p class="description">' . esc_html__( 'Include the country code, for example +91 8779117994.', 'b2b-catalog' ) . '</p>';
	}
	if ( 'website' === $key ) {
		echo '<p class="description">' . esc_html__( 'Shown in the footer and used as the company profile link in structured data.', 'b2b-catalog' ) . '</p>';
	}
	if ( 'gst' === $key ) {
		echo '<p class="description">' . esc_html__( 'Optional. Shown on the contact page and in LocalBusiness structured data when provided.', 'b2b-catalog' ) . '</p>';
	}
}

/**
 * Add the settings page.
 */
function b2b_add_company_settings_page() {
	$page = add_options_page(
		__( 'Company Info', 'b2b-catalog' ),
		__( 'Company Info', 'b2b-catalog' ),
		'manage_options',
		'b2b-company',
		'b2b_render_company_settings_page'
	);
}

/**
 * Settings page markup.
 */
function b2b_render_company_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Company Info', 'b2b-catalog' ); ?></h1>
		<p><?php esc_html_e( 'These details appear across the website — header, footer, contact page, enquiry emails and structured data.', 'b2b-catalog' ); ?></p>
		<form method="post" action="options.php">
			<?php
			settings_fields( 'b2b_company_group' );
			do_settings_sections( 'b2b-company' );
			submit_button( __( 'Save company info', 'b2b-catalog' ) );
			?>
		</form>
	</div>
	<?php
}
add_action( 'admin_menu', 'b2b_add_company_settings_page' );
