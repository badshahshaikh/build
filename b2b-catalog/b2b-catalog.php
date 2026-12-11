<?php
/**
 * Plugin Name:       B2B Catalog
 * Description:       Product catalogue, enquiries, company settings, SEO and performance for a B2B enquiry-only website.
 * Version:           1.0.0
 * Requires at least: 6.4
 * Requires PHP:      8.0
 * Author:            ZORIKO.IN
 * Text Domain:       b2b-catalog
 */

defined( 'ABSPATH' ) || exit;

define( 'B2B_CATALOG_VERSION', '1.0.0' );
define( 'B2B_CATALOG_PATH', plugin_dir_path( __FILE__ ) );
define( 'B2B_CATALOG_URL', plugin_dir_url( __FILE__ ) );

require_once B2B_CATALOG_PATH . 'includes/helpers.php';
require_once B2B_CATALOG_PATH . 'includes/cpt.php';
require_once B2B_CATALOG_PATH . 'includes/meta-boxes.php';
require_once B2B_CATALOG_PATH . 'includes/settings.php';
require_once B2B_CATALOG_PATH . 'includes/enquiry.php';
require_once B2B_CATALOG_PATH . 'includes/admin-columns.php';
require_once B2B_CATALOG_PATH . 'includes/images.php';
require_once B2B_CATALOG_PATH . 'includes/performance.php';
require_once B2B_CATALOG_PATH . 'includes/seo.php';
require_once B2B_CATALOG_PATH . 'includes/schema.php';
require_once B2B_CATALOG_PATH . 'includes/sitemap.php';

/**
 * Activate: register content types, seed company defaults, then flush.
 */
function b2b_catalog_activate() {
	b2b_register_content_types();
	b2b_register_default_company_options();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'b2b_catalog_activate' );

/**
 * Deactivate: flush rewrite rules.
 */
function b2b_catalog_deactivate() {
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'b2b_catalog_deactivate' );

/**
 * Register the demo content command when WP-CLI is available.
 */
if ( defined( 'WP_CLI' ) && WP_CLI ) {
	require_once B2B_CATALOG_PATH . 'includes/seed.php';
	WP_CLI::add_command( 'b2b', 'B2B_Seed_Command' );
}
