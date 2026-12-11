<?php
/**
 * Front-end performance cleanup.
 *
 * @package b2b-catalog
 */

defined( 'ABSPATH' ) || exit;

/**
 * Remove emoji detection and styles.
 */
function b2b_disable_emojis() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
	remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
	remove_action( 'wp_head', 'wp_oembed_add_host_js' );
	remove_action( 'rest_api_init', 'wp_oembed_register_route' );
	wp_deregister_script( 'wp-embed' );
}
add_action( 'init', 'b2b_disable_emojis' );

/**
 * Strip unnecessary head output.
 */
function b2b_clean_head() {
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head', 10 );
	remove_action( 'wp_head', 'adjacent_posts_rel_link_wp_head', 10 );
	remove_action( 'wp_head', 'rel_canonical' );
	remove_action( 'wp_head', 'rest_output_link_wp_head', 10 );
	remove_action( 'template_redirect', 'rest_output_link_header', 11 );
	remove_action( 'wp_head', 'feed_links_extra', 3 );
}
add_action( 'init', 'b2b_clean_head' );

/**
 * Remove the WordPress.org resource hint.
 *
 * @param array  $urls          Hint URLs.
 * @param string $relation_type Relation type.
 * @return array
 */
function b2b_resource_hints( $urls, $relation_type ) {
	if ( 'dns-prefetch' === $relation_type ) {
		$urls = array_filter(
			$urls,
			static function ( $url ) {
				return false === strpos( $url, 's.w.org' );
			}
		);
	}

	return $urls;
}
add_filter( 'wp_resource_hints', 'b2b_resource_hints', 10, 2 );

/**
 * Drop block, global and dashicon CSS; release jQuery on the front end.
 */
function b2b_dequeue_frontend_assets() {
	if ( is_admin() ) {
		return;
	}

	foreach ( array( 'wp-block-library', 'wp-block-library-theme', 'classic-theme-styles', 'global-styles', 'core-block-supports', 'wp-block-template-skip-link' ) as $handle ) {
		wp_dequeue_style( $handle );
	}

	if ( ! is_user_logged_in() ) {
		wp_deregister_style( 'dashicons' );
	}

	wp_dequeue_script( 'jquery' );
	wp_dequeue_script( 'jquery-core' );
	wp_dequeue_script( 'jquery-migrate' );
	wp_deregister_script( 'jquery' );

	wp_dequeue_script( 'comment-reply' );
	wp_dequeue_script( 'wp-polyfill' );
	wp_dequeue_script( 'wp-polyfill-inert' );
	wp_dequeue_script( 'regenerator-runtime' );
}
add_action( 'wp_enqueue_scripts', 'b2b_dequeue_frontend_assets', 100 );

/**
 * Remove global styles inline output.
 */
function b2b_remove_global_styles() {
	remove_action( 'wp_enqueue_scripts', 'wp_enqueue_global_styles' );
	remove_action( 'wp_footer', 'wp_enqueue_global_styles' );
	remove_action( 'wp_enqueue_scripts', 'wp_enqueue_classic_theme_styles' );
}
add_action( 'init', 'b2b_remove_global_styles' );

/**
 * Disable XML-RPC.
 *
 * @param bool $enabled Whether XML-RPC is enabled.
 * @return bool
 */
function b2b_disable_xmlrpc( $enabled ) {
	return false;
}
add_filter( 'xmlrpc_enabled', 'b2b_disable_xmlrpc' );

/**
 * Remove the oEmbed discovery header from REST responses.
 */
add_filter( 'embed_oembed_discover', '__return_false' );

/**
 * Keep feeds tidy: remove generator and comment feeds from head.
 */
remove_action( 'wp_head', 'feed_links_extra', 3 );
