<?php
/**
 * Enquiry storage, admin columns and the front-end form.
 *
 * @package b2b-catalog
 */

defined( 'ABSPATH' ) || exit;

/**
 * Available enquiry statuses.
 *
 * @return array<string,string>
 */
function b2b_enquiry_statuses() {
	return array(
		'new'       => __( 'New', 'b2b-catalog' ),
		'contacted' => __( 'Contacted', 'b2b-catalog' ),
		'quoted'    => __( 'Quoted', 'b2b-catalog' ),
		'closed'    => __( 'Closed', 'b2b-catalog' ),
	);
}

/**
 * Enquiry form.
 *
 * @param array $args Optional args: product_id, heading, compact.
 * @return string
 */
function b2b_enquiry_form( $args = array() ) {
	static $instance = 0;

	$args = wp_parse_args(
		$args,
		array(
			'product_id' => 0,
			'heading'    => __( 'Send your enquiry', 'b2b-catalog' ),
			'compact'    => false,
		)
	);

	$instance++;
	$uid        = 'b2b-enquiry-' . $instance;
	$product_id = absint( $args['product_id'] );
	$product    = $product_id ? get_post( $product_id ) : null;
	$product_name = $product instanceof WP_Post ? $product->post_title : __( 'General enquiry', 'b2b-catalog' );
	$success    = isset( $_GET['enquiry'] ) && 'success' === sanitize_key( wp_unslash( $_GET['enquiry'] ) );
	$error      = isset( $_GET['enquiry'] ) && 'error' === sanitize_key( wp_unslash( $_GET['enquiry'] ) );
	$error_msg  = isset( $_GET['enquiry_msg'] ) ? sanitize_text_field( rawurldecode( wp_unslash( $_GET['enquiry_msg'] ) ) ) : '';

	$company = b2b_get_company();

	ob_start();
	?>
	<div class="enquiry-block" id="<?php echo esc_attr( $uid ); ?>-block">
		<?php if ( $success ) : ?>
			<div class="notice notice-success enquiry-notice" role="status">
				<?php echo b2b_icon( 'check', 22 ); ?>
				<div>
					<strong><?php esc_html_e( 'Enquiry sent successfully.', 'b2b-catalog' ); ?></strong>
					<p><?php esc_html_e( 'Thank you — our sales team will contact you within one business day.', 'b2b-catalog' ); ?></p>
				</div>
			</div>
		<?php endif; ?>

		<?php if ( $error ) : ?>
			<div class="notice notice-error enquiry-notice" role="alert">
				<?php echo b2b_icon( 'close', 20 ); ?>
				<div>
					<strong><?php esc_html_e( 'We could not send your enquiry.', 'b2b-catalog' ); ?></strong>
					<p><?php echo esc_html( $error_msg ? $error_msg : __( 'Please check the form and try again, or call us directly.', 'b2b-catalog' ) ); ?></p>
				</div>
			</div>
		<?php endif; ?>

		<?php if ( ! $success ) : ?>
			<form class="enquiry-form" id="<?php echo esc_attr( $uid ); ?>" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-b2b-enquiry>
				<input type="hidden" name="action" value="b2b_enquiry" />
				<input type="hidden" name="product_id" value="<?php echo esc_attr( $product_id ); ?>" />
				<input type="hidden" name="redirect_to" value="<?php echo esc_url( b2b_current_url() ); ?>" />
				<input type="hidden" name="b2b_enquiry_nonce" value="<?php echo esc_attr( wp_create_nonce( 'b2b_enquiry_action' ) ); ?>" />

				<div class="b2b-honeypot" aria-hidden="true">
					<label for="<?php echo esc_attr( $uid ); ?>-website"><?php esc_html_e( 'Website', 'b2b-catalog' ); ?></label>
					<input type="text" id="<?php echo esc_attr( $uid ); ?>-website" name="website" value="" tabindex="-1" autocomplete="off" />
				</div>

				<p class="enquiry-form-heading"><?php echo esc_html( $args['heading'] ); ?><?php if ( $product ) : ?><span><?php echo esc_html( $product_name ); ?></span><?php endif; ?></p>

				<div class="form-grid">
					<p class="form-field">
						<label for="<?php echo esc_attr( $uid ); ?>-name"><?php esc_html_e( 'Your name', 'b2b-catalog' ); ?> <span class="req">*</span></label>
						<input type="text" id="<?php echo esc_attr( $uid ); ?>-name" name="name" required autocomplete="name" maxlength="120" />
					</p>
					<p class="form-field">
						<label for="<?php echo esc_attr( $uid ); ?>-company"><?php esc_html_e( 'Company', 'b2b-catalog' ); ?></label>
						<input type="text" id="<?php echo esc_attr( $uid ); ?>-company" name="company" autocomplete="organization" maxlength="160" />
					</p>
					<p class="form-field">
						<label for="<?php echo esc_attr( $uid ); ?>-phone"><?php esc_html_e( 'Phone / WhatsApp', 'b2b-catalog' ); ?> <span class="req">*</span></label>
						<input type="tel" id="<?php echo esc_attr( $uid ); ?>-phone" name="phone" required autocomplete="tel" inputmode="tel" maxlength="24" />
					</p>
					<p class="form-field">
						<label for="<?php echo esc_attr( $uid ); ?>-email"><?php esc_html_e( 'Email', 'b2b-catalog' ); ?></label>
						<input type="email" id="<?php echo esc_attr( $uid ); ?>-email" name="email" autocomplete="email" maxlength="160" />
					</p>
					<p class="form-field">
						<label for="<?php echo esc_attr( $uid ); ?>-quantity"><?php esc_html_e( 'Required quantity', 'b2b-catalog' ); ?></label>
						<input type="text" id="<?php echo esc_attr( $uid ); ?>-quantity" name="quantity" maxlength="80" placeholder="<?php esc_attr_e( 'e.g. 500 pieces', 'b2b-catalog' ); ?>" />
					</p>
					<p class="form-field form-field-full">
						<label for="<?php echo esc_attr( $uid ); ?>-message"><?php esc_html_e( 'Message', 'b2b-catalog' ); ?></label>
						<textarea id="<?php echo esc_attr( $uid ); ?>-message" name="message" rows="4" maxlength="5000" placeholder="<?php esc_attr_e( 'Specifications, delivery location, timeline…', 'b2b-catalog' ); ?>"></textarea>
					</p>
				</div>

				<div class="form-actions">
					<button type="submit" class="btn btn-primary"><?php esc_html_e( 'Send Enquiry', 'b2b-catalog' ); ?></button>
					<span class="form-actions-note"><?php esc_html_e( 'No payment. We reply within one business day.', 'b2b-catalog' ); ?></span>
				</div>
				<p class="form-status" role="status" aria-live="polite" data-b2b-status></p>
				<p class="form-privacy"><?php esc_html_e( 'By sending this enquiry you agree to be contacted about your requirement.', 'b2b-catalog' ); ?></p>
			</form>
		<?php endif; ?>

		<div class="enquiry-direct">
			<?php esc_html_e( 'Prefer to talk?', 'b2b-catalog' ); ?>
			<a href="<?php echo esc_url( b2b_tel_url() ); ?>"><?php echo b2b_icon( 'phone', 16 ); ?><?php echo esc_html( $company['phone'] ); ?></a>
			<a href="<?php echo esc_url( b2b_whatsapp_url( sprintf( __( 'Hello, I have an enquiry about %s.', 'b2b-catalog' ), $product_name ) ) ); ?>" target="_blank" rel="noopener"><?php echo b2b_icon( 'whatsapp', 16 ); ?><?php esc_html_e( 'WhatsApp', 'b2b-catalog' ); ?></a>
		</div>
	</div>
	<?php
	return ob_get_clean();
}

/**
 * Render the enquiry form in templates.
 *
 * @param array $args Args.
 */
function b2b_the_enquiry_form( $args = array() ) {
	echo b2b_enquiry_form( $args ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped while building.
}

/**
 * Whether the current request wants a JSON response.
 *
 * @return bool
 */
function b2b_enquiry_wants_json() {
	$accept = isset( $_SERVER['HTTP_ACCEPT'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_ACCEPT'] ) ) : '';
	$xhr    = isset( $_SERVER['HTTP_X_REQUESTED_WITH'] ) && 'XMLHttpRequest' === $_SERVER['HTTP_X_REQUESTED_WITH'];

	return false !== strpos( $accept, 'application/json' ) || $xhr;
}

/**
 * Send a success or error response for an enquiry.
 *
 * @param bool   $ok       Success.
 * @param string $message  Message.
 * @param string $redirect Redirect target for non-JS submissions.
 * @param int    $status   HTTP status for JSON.
 */
function b2b_enquiry_respond( $ok, $message, $redirect, $status = 200 ) {
	if ( b2b_enquiry_wants_json() ) {
		if ( $ok ) {
			wp_send_json_success( array( 'message' => $message ), $status );
		} else {
			wp_send_json_error( array( 'message' => $message ), $status );
		}
	}

	$args = array( 'enquiry' => $ok ? 'success' : 'error' );
	if ( ! $ok ) {
		$args['enquiry_msg'] = rawurlencode( $message );
	}

	wp_safe_redirect( add_query_arg( $args, $redirect ) . '#enquiry' );
	exit;
}

/**
 * Rate-limit keys for the current visitor.
 *
 * @return array{short:string,hour:string}
 */
function b2b_enquiry_rate_keys() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';

	return array(
		'short' => 'b2b_rl_s_' . md5( $ip ),
		'hour'  => 'b2b_rl_h_' . md5( $ip ),
	);
}

/**
 * Check rate limit. Administrators are exempt for testing.
 *
 * @return bool
 */
function b2b_enquiry_is_rate_limited() {
	if ( current_user_can( 'manage_options' ) ) {
		return false;
	}

	$keys = b2b_enquiry_rate_keys();

	if ( get_transient( $keys['short'] ) ) {
		return true;
	}

	$count = (int) get_transient( $keys['hour'] );

	return $count >= 5;
}

/**
 * Record a successful enquiry for rate limiting.
 */
function b2b_enquiry_mark_rate() {
	$keys = b2b_enquiry_rate_keys();
	set_transient( $keys['short'], 1, 20 );

	$count = (int) get_transient( $keys['hour'] );
	set_transient( $keys['hour'], $count + 1, HOUR_IN_SECONDS );
}

/**
 * Handle front-end enquiry submissions.
 */
function b2b_handle_enquiry() {
	$redirect = isset( $_POST['redirect_to'] ) ? wp_validate_redirect( esc_url_raw( wp_unslash( $_POST['redirect_to'] ) ), home_url( '/contact/' ) ) : home_url( '/contact/' );

	// Honeypot: silently accept so bots do not learn.
	if ( ! empty( $_POST['website'] ) ) {
		b2b_enquiry_respond( true, __( 'Thank you. Your enquiry has been received.', 'b2b-catalog' ), $redirect );
	}

	if ( ! isset( $_POST['b2b_enquiry_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['b2b_enquiry_nonce'] ) ), 'b2b_enquiry_action' ) ) {
		b2b_enquiry_respond( false, __( 'Security check failed. Please refresh the page and try again.', 'b2b-catalog' ), $redirect, 403 );
	}

	if ( b2b_enquiry_is_rate_limited() ) {
		b2b_enquiry_respond( false, __( 'Please wait a few seconds before sending another enquiry.', 'b2b-catalog' ), $redirect, 429 );
	}

	$name        = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$company     = isset( $_POST['company'] ) ? sanitize_text_field( wp_unslash( $_POST['company'] ) ) : '';
	$phone       = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
	$email       = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$quantity    = isset( $_POST['quantity'] ) ? sanitize_text_field( wp_unslash( $_POST['quantity'] ) ) : '';
	$message     = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';
	$product_id  = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
	$product     = $product_id ? get_post( $product_id ) : null;
	$product_name = $product instanceof WP_Post ? $product->post_title : __( 'General enquiry', 'b2b-catalog' );

	$name    = mb_substr( $name, 0, 120 );
	$company = mb_substr( $company, 0, 160 );
	$phone   = mb_substr( $phone, 0, 24 );
	$message = mb_substr( $message, 0, 5000 );
	$quantity = mb_substr( $quantity, 0, 80 );

	if ( '' === $name || '' === $phone ) {
		b2b_enquiry_respond( false, __( 'Please enter your name and phone number.', 'b2b-catalog' ), $redirect, 422 );
	}

	$phone_digits = preg_replace( '/\D+/', '', $phone );
	if ( strlen( $phone_digits ) < 7 || strlen( $phone_digits ) > 15 ) {
		b2b_enquiry_respond( false, __( 'Please enter a valid phone number with country code.', 'b2b-catalog' ), $redirect, 422 );
	}

	if ( $email && ! is_email( $email ) ) {
		b2b_enquiry_respond( false, __( 'Please enter a valid email address.', 'b2b-catalog' ), $redirect, 422 );
	}

	if ( $product_id && ! $product instanceof WP_Post ) {
		$product_id = 0;
		$product_name = __( 'General enquiry', 'b2b-catalog' );
	}

	$enquiry_id = wp_insert_post(
		array(
			'post_type'    => 'enquiry',
			'post_status'  => 'private',
			'post_title'   => $name,
			'post_content' => $message,
			'meta_input'   => array(
				'_b2b_company'     => $company,
				'_b2b_phone'       => $phone,
				'_b2b_email'       => $email,
				'_b2b_quantity'    => $quantity,
				'_b2b_product_id'  => $product_id,
				'_b2b_product_name' => $product_name,
				'_b2b_status'      => 'new',
				'_b2b_source_url'  => $redirect,
				'_b2b_ip_hash'     => wp_hash( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '' ),
				'_b2b_user_agent'  => isset( $_SERVER['HTTP_USER_AGENT'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ) : '',
			),
		),
		true
	);

	if ( is_wp_error( $enquiry_id ) || ! $enquiry_id ) {
		b2b_enquiry_respond( false, __( 'Something went wrong while saving your enquiry. Please call us instead.', 'b2b-catalog' ), $redirect, 500 );
	}

	b2b_enquiry_mark_rate();

	$to      = b2b_get_company( 'email' );
	$to      = is_email( $to ) ? $to : get_option( 'admin_email' );
	$subject = sprintf(
		/* translators: 1: company name, 2: customer name */
		__( '[%1$s] New website enquiry from %2$s', 'b2b-catalog' ),
		wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ),
		$name
	);

	$lines = array(
		__( 'A new enquiry was submitted on the website.', 'b2b-catalog' ),
		'',
		'Name: ' . $name,
		'Company: ' . ( $company ? $company : '—' ),
		'Phone: ' . $phone,
		'Email: ' . ( $email ? $email : '—' ),
		'Quantity: ' . ( $quantity ? $quantity : '—' ),
		'Product: ' . $product_name,
		'',
		'Message:',
		$message ? $message : '—',
		'',
		'View enquiry: ' . admin_url( 'post.php?post=' . (int) $enquiry_id . '&action=edit' ),
	);

	$headers = array( 'Content-Type: text/plain; charset=UTF-8' );
	if ( $email ) {
		$headers[] = 'Reply-To: ' . $name . ' <' . $email . '>';
	}

	try {
		wp_mail( $to, $subject, implode( "\n", $lines ), $headers );
	} catch ( \Throwable $e ) {
		// The enquiry is stored even when the local mail server is unavailable.
		unset( $e );
	}

	b2b_enquiry_respond( true, __( 'Thank you! Your enquiry has been received. Our sales team will contact you within one business day.', 'b2b-catalog' ), $redirect );
}
add_action( 'admin_post_b2b_enquiry', 'b2b_handle_enquiry' );
add_action( 'admin_post_nopriv_b2b_enquiry', 'b2b_handle_enquiry' );
