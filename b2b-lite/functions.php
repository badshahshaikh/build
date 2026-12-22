<?php
/**
 * B2B Lite theme functions.
 *
 * @package b2b-lite
 */

defined( 'ABSPATH' ) || exit;

define( 'B2B_LITE_VERSION', '2.0.0' );

/**
 * Theme setup.
 */
function b2b_lite_setup() {
	load_theme_textdomain( 'b2b-lite', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 120,
			'width'       => 480,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support( 'customize-selective-refresh-widgets' );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'b2b-lite' ),
			'footer'  => __( 'Footer Menu', 'b2b-lite' ),
		)
	);

	add_image_size( 'b2b-card', 600, 600, true );
	add_image_size( 'b2b-thumb', 300, 300, true );
	add_image_size( 'b2b-large', 1200, 1200, true );
}
add_action( 'after_setup_theme', 'b2b_lite_setup' );

/**
 * Content width.
 */
function b2b_lite_content_width() {
	$GLOBALS['content_width'] = 1200;
}
add_action( 'after_setup_theme', 'b2b_lite_content_width', 0 );

/**
 * Favicon / site icon from theme assets (overridable by WP Site Icon setting).
 */
function b2b_lite_output_favicons() {
	// If a site icon is configured in WP admin, let WordPress handle it.
	if ( function_exists( 'has_site_icon' ) && has_site_icon() ) {
		return;
	}
	$base = get_template_directory_uri() . '/assets/favicon';
	echo '<link rel="icon" type="image/x-icon" href="' . esc_url( $base . '/favicon.ico' ) . '" />' . "\n";
	echo '<link rel="icon" type="image/png" sizes="32x32" href="' . esc_url( $base . '/favicon-32x32.png' ) . '" />' . "\n";
	echo '<link rel="icon" type="image/png" sizes="16x16" href="' . esc_url( $base . '/favicon-16x16.png' ) . '" />' . "\n";
	echo '<link rel="apple-touch-icon" sizes="180x180" href="' . esc_url( $base . '/apple-touch-icon.png' ) . '" />' . "\n";
	echo '<link rel="manifest" href="' . esc_url( $base . '/site.webmanifest' ) . '" />' . "\n";
	echo '<meta name="theme-color" content="#ffffff" />' . "\n";
}
add_action( 'wp_head', 'b2b_lite_output_favicons', 0 );
add_action( 'login_head', 'b2b_lite_output_favicons', 0 );
add_action( 'admin_head', 'b2b_lite_output_favicons', 0 );

/**
 * Icon helper with a safe fallback.
 *
 * @param string $name Icon name.
 * @param int    $size Size.
 * @return string
 */
function b2b_lite_icon( $name, $size = 20 ) {
	return function_exists( 'b2b_icon' ) ? b2b_icon( $name, $size ) : '';
}

/**
 * Company helper with a safe fallback.
 *
 * @param string|null $key Key.
 * @return mixed
 */
function b2b_lite_company( $key = null ) {
	if ( function_exists( 'b2b_get_company' ) ) {
		return b2b_get_company( $key );
	}

	return null === $key ? array() : '';
}

/**
 * Enqueue the single stylesheet and one deferred script.
 */
function b2b_lite_assets() {
	$css = get_template_directory() . '/assets/css/main.css';
	$js  = get_template_directory() . '/assets/js/main.js';

	wp_enqueue_style(
		'b2b-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&family=Sora:wght@600;700;800&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'b2b-icons',
		'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css',
		array(),
		'6.5.2'
	);

	wp_enqueue_style(
		'b2b-main',
		get_template_directory_uri() . '/assets/css/main.css',
		array( 'b2b-icons' ),
		file_exists( $css ) ? (string) filemtime( $css ) : B2B_LITE_VERSION
	);

	wp_enqueue_script(
		'b2b-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		file_exists( $js ) ? (string) filemtime( $js ) : B2B_LITE_VERSION,
		true
	);
	wp_script_add_data( 'b2b-main', 'strategy', 'defer' );
}
add_action( 'wp_enqueue_scripts', 'b2b_lite_assets' );
/**
 * Default page content used by the seeder. Kept in one place so it can be
 * reused by the seeder and by template fallbacks.
 *
 * @param string $slug Page slug.
 * @return array|null
 */
function b2b_lite_default_page( $slug ) {
	$pages = array(
		'about' => array(
			'title'   => __( 'About Us', 'b2b-lite' ),
			'slug'    => 'about',
			'content' => "Experience. Expertise. Excellence.\n\nEstablished in 2022, Zoriko is a gifting and manufacturing company specialising in corporate gifting, customised merchandise, promotional products and sports items.\n\nFounded by Haineel Deepak Shah, an MBA and Bachelor of Management Studies graduate with 10+ years of hands-on manufacturing experience, Zoriko combines deep industry knowledge, manufacturing expertise and a commitment to excellence.\n\nWith our corporate office in Kandivali West and our own manufacturing facilities in Mira Road and Kolbad, Thane, we have the infrastructure and capabilities to undertake in-house production of most products across our portfolio. This gives us greater control over quality, consistency, customisation and timely execution.\n\nComplementing our manufacturing capabilities is a trusted network of vendors across diverse product categories, supported by an efficient warehousing, storage and logistics team. This integrated approach enables us to manage orders seamlessly, optimise execution and consistently deliver within committed timelines. We take pride in maintaining an impressive 98-99% order execution success ratio.\n\nOur extensive experience in handling high-volume manufacturing orders for leading multinational corporations (MNCs), coupled with our strong understanding of the sports industry, enables us to cater to diverse business requirements with confidence and precision.\n\nAt Zoriko, we believe in delivering more than just products - we deliver quality, reliability and value through every order.\n\nZoriko - Your Trusted Partner in Gifting & Manufacturing.",
		),
		'couriers' => array(
			'title'   => __( 'Domestic and International Couriers', 'b2b-lite' ),
			'slug'    => 'domestic-and-international-couriers',
			'content' => "Domestic and International Couriers\n\nZoriko supports businesses that need reliable movement of gifting and promotional merchandise across India and overseas. Our warehousing, packing and logistics team coordinates with trusted domestic and international courier partners to move samples, approved production and repeat orders.\n\nDomestic couriers: pan-India dispatch through established carrier networks, with packing suited to apparel, bottles and gift sets. We coordinate delivery timelines with your team and share dispatch details once an order is ready.\n\nInternational couriers: for overseas corporate gifting and promotional requirements, we coordinate export documentation, packing and courier handover through experienced partners. Timelines and charges depend on destination, weight, volume and customs requirements.\n\nIf you already have a preferred courier account, share the details with our team and we will coordinate the handover accordingly.\n\nFor current courier options, indicative timelines and a quotation for your shipment, contact our sales team with the delivery city/country, approximate quantity and required delivery date.",
		),
		'clients-testimonials' => array(
			'title'   => __( 'Clients & Testimonials', 'b2b-lite' ),
			'slug'    => 'clients-testimonials',
			'content' => '',
		),
		'blogs-vlogs' => array(
			'title'   => __( 'Blogs & Vlogs', 'b2b-lite' ),
			'slug'    => 'blogs-vlogs',
			'content' => '',
		),
	);

	return $pages[ $slug ] ?? null;
}

/**
 * Seed required WordPress pages once on theme activation.
 */
function b2b_lite_seed_pages() {
	$slugs = array( 'about', 'couriers', 'clients-testimonials', 'blogs-vlogs' );

	foreach ( $slugs as $slug ) {
		$page = b2b_lite_default_page( $slug );
		if ( ! $page ) {
			continue;
		}

		$existing = get_page_by_path( $page['slug'], OBJECT, 'page' );
		$data     = array(
			'post_title'   => $page['title'],
			'post_name'    => $page['slug'],
			'post_content' => $page['content'],
			'post_status'  => 'publish',
			'post_type'    => 'page',
		);

		if ( $existing instanceof WP_Post ) {
			// Do not overwrite real content editors may have added.
			if ( '' === trim( (string) $page['content'] ) ) {
				continue;
			}
			if ( trim( $existing->post_content ) === trim( $page['content'] ) && $existing->post_title === $page['title'] ) {
				continue;
			}

			$data['ID'] = $existing->ID;
			wp_update_post( $data );
			continue;
		}

		wp_insert_post( $data );
	}

	b2b_lite_ensure_nav_menu();
}
add_action( 'after_switch_theme', 'b2b_lite_seed_pages' );

/**
 * Fallback menu when no menu is assigned.
 * Keeps the site navigable (and avoids a cluttered "all pages" dump).
 *
 * @return void
 */
function b2b_lite_primary_menu_fallback() {
	$items = array(
		array( 'label' => __( 'Home', 'b2b-lite' ), 'url' => home_url( '/' ) ),
		array( 'label' => __( 'Products', 'b2b-lite' ), 'url' => get_post_type_archive_link( 'product' ) ),
		array( 'label' => __( 'About', 'b2b-lite' ), 'url' => home_url( '/about/' ) ),
		array( 'label' => __( 'Clients & Testimonials', 'b2b-lite' ), 'url' => home_url( '/clients-testimonials/' ) ),
		array( 'label' => __( 'Blogs & Vlogs', 'b2b-lite' ), 'url' => home_url( '/blogs-vlogs/' ) ),
		array( 'label' => __( 'Contact', 'b2b-lite' ), 'url' => home_url( '/contact/' ) ),
	);
	echo '<ul class="menu">';
	foreach ( $items as $item ) {
		if ( empty( $item['url'] ) ) {
			continue;
		}
		echo '<li class="menu-item"><a href="' . esc_url( $item['url'] ) . '">' . esc_html( $item['label'] ) . '</a></li>';
	}
	echo '</ul>';
}

/**
 * Ensure a primary menu exists and contains key pages (non-destructive).
 * Runs on theme activation and can be called manually.
 */
function b2b_lite_ensure_nav_menu() {
	$locations = get_nav_menu_locations();
	$menu_id   = isset( $locations['primary'] ) ? (int) $locations['primary'] : 0;
	$menu_obj  = $menu_id ? wp_get_nav_menu_object( $menu_id ) : false;

	if ( ! $menu_obj ) {
		$existing = wp_get_nav_menu_object( 'Primary' );
		$menu_id  = $existing ? (int) $existing->term_id : wp_create_nav_menu( 'Primary' );
	}

	if ( is_wp_error( $menu_id ) || ! $menu_id ) {
		return;
	}

	$items = wp_get_nav_menu_items( $menu_id );
	if ( is_array( $items ) && count( $items ) >= 3 ) {
		// Menu already curated; just make sure it's assigned.
		$locations['primary'] = $menu_id;
		set_theme_mod( 'nav_menu_locations', $locations );
		return;
	}

	$desired = array(
		'home'                 => array( 'title' => __( 'Home', 'b2b-lite' ), 'url' => home_url( '/' ) ),
		'products'             => array( 'title' => __( 'Products', 'b2b-lite' ), 'url' => get_post_type_archive_link( 'product' ) ),
		'about'                => array( 'title' => __( 'About', 'b2b-lite' ), 'slug' => 'about' ),
		'clients-testimonials' => array( 'title' => __( 'Clients & Testimonials', 'b2b-lite' ), 'slug' => 'clients-testimonials' ),
		'blogs-vlogs'          => array( 'title' => __( 'Blogs & Vlogs', 'b2b-lite' ), 'slug' => 'blogs-vlogs' ),
		'contact'              => array( 'title' => __( 'Contact', 'b2b-lite' ), 'slug' => 'contact' ),
	);

	$existing_urls = array();
	if ( is_array( $items ) ) {
		foreach ( $items as $it ) {
			$existing_urls[] = untrailingslashit( (string) $it->url );
		}
	}

	$position = is_array( $items ) ? count( $items ) + 1 : 1;
	foreach ( $desired as $entry ) {
		$url     = '';
		$object  = 'custom';
		$type    = 'custom';
		$object_id = 0;

		if ( ! empty( $entry['slug'] ) ) {
			$p = get_page_by_path( $entry['slug'], OBJECT, 'page' );
			if ( ! $p ) {
				continue;
			}
			$url       = get_permalink( $p );
			$object    = 'page';
			$type      = 'post_type';
			$object_id = (int) $p->ID;
		} else {
			$url = (string) ( $entry['url'] ?? '' );
		}

		if ( ! $url ) {
			continue;
		}
		if ( in_array( untrailingslashit( $url ), $existing_urls, true ) ) {
			continue;
		}

		wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'     => $entry['title'],
				'menu-item-url'       => $url,
				'menu-item-status'    => 'publish',
				'menu-item-type'      => $type,
				'menu-item-object'    => $object,
				'menu-item-object-id' => $object_id,
				'menu-item-position'  => $position++,
			)
		);
	}

	$locations['primary'] = (int) $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );
}

/**
 * Preconnect to the font hosts so webfonts arrive faster.
 *
 * @param array  $urls          URLs.
 * @param string $relation_type Relation type.
 * @return array
 */
function b2b_lite_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
		$urls[] = 'https://cdnjs.cloudflare.com';
	}

	return $urls;
}
add_filter( 'wp_resource_hints', 'b2b_lite_resource_hints', 10, 2 );

/**
 * Critical CSS, inlined in the head.
 *
 * @return string
 */
function b2b_lite_critical_css() {
	return ':root{--red:#f04545;--red-dark:#d93a3a;--red-soft:#fff1f0;--ink:#17181c;--muted:#6f7178;--line:#ececee;--bg:#f7f7f8;--white:#fff;--green:#1fa855;--radius:16px;--container:1200px;--shadow:0 16px 42px rgba(23,24,28,.09);--font-head:"Sora","Inter",system-ui,sans-serif;--grad:linear-gradient(135deg,#f04545 0%,#ff7a52 100%);--line-red:#f6c9c6}' .
		'*,*::before,*::after{box-sizing:border-box}' .
		'html{-webkit-text-size-adjust:100%;scroll-behavior:smooth}' .
		'body{margin:0;background:var(--white);color:var(--ink);font-family:"Inter",system-ui,-apple-system,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif;font-size:16px;line-height:1.6;-webkit-font-smoothing:antialiased}' .
		'img,picture,svg{max-width:100%}img{height:auto;display:block}' .
		'a{color:var(--ink);text-decoration:none;transition:color .18s}a:hover{color:var(--red-dark)}' .
		'h1,h2,h3,h4{margin:0 0 .5em;line-height:1.18;color:var(--ink);font-family:var(--font-head);font-weight:800;letter-spacing:-.02em}' .
		'h1{font-size:clamp(2rem,4vw,3rem)}h2{font-size:clamp(1.5rem,2.6vw,2.1rem)}h3{font-size:1.1rem}' .
		'p{margin:0 0 1em}ul,ol{margin:0 0 1em;padding-left:1.2em}' .
		'.container{width:100%;max-width:var(--container);margin:0 auto;padding:0 20px}' .
		'.screen-reader-text{position:absolute!important;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}' .
		'.skip-link{position:absolute;left:-9999px;top:0;z-index:9999;padding:12px 18px;background:var(--red);color:#fff;font-weight:700}.skip-link:focus{left:12px;top:12px;color:#fff}' .
		'.icon{display:inline-block;vertical-align:-2px;flex:none}' .
		'.btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:46px;padding:12px 20px;border:1px solid transparent;border-radius:10px;font:inherit;font-weight:700;line-height:1.2;text-align:center;cursor:pointer;transition:background .18s,color .18s,border-color .18s,transform .18s}' .
		'.btn:hover{transform:translateY(-1px)}.btn-primary{background:var(--red);color:#fff;box-shadow:0 6px 16px rgba(240,69,69,.22)}.btn-primary:hover{background:var(--red-dark);color:#fff;box-shadow:0 12px 28px rgba(240,69,69,.32)}' .
		'.btn-outline{background:var(--white);border-color:var(--line);color:var(--ink)}.btn-outline:hover{border-color:var(--ink);color:var(--ink)}' .
		'.btn-ghost{background:rgba(255,255,255,.08);border-color:rgba(255,255,255,.36);color:#fff}' .
		'.btn-whatsapp{background:var(--green);color:#fff}.btn-whatsapp:hover{background:#178f47;color:#fff}.btn-sm{min-height:40px;padding:9px 15px;font-size:.9rem}' .
		'.eyebrow{display:inline-flex;align-items:center;gap:8px;margin:0 0 12px;font-size:.74rem;font-weight:800;letter-spacing:.14em;text-transform:uppercase;color:var(--red)}.eyebrow::before{content:"";width:22px;height:2px;border-radius:2px;background:currentColor}' .
		'.site-header{position:sticky;top:0;z-index:100;background:rgba(255,255,255,.97);border-bottom:1px solid var(--line);backdrop-filter:blur(8px)}' .
		'.header-inner{display:flex;align-items:center;gap:14px;min-height:72px}' .
		'.brand{display:flex;align-items:center;gap:10px;flex:0 0 auto;color:var(--ink);min-width:0}' .
		'.brand-logo,.brand img{width:auto;height:46px;max-width:200px;object-fit:contain}' .
		'.brand-mark{display:grid;place-items:center;width:40px;height:40px;border-radius:10px;background:var(--red);color:#fff}' .
		'.brand-text{display:flex;flex-direction:column;line-height:1.1}.brand-name{font-family:var(--font-head);font-size:1.18rem;font-weight:800;letter-spacing:-.025em}' .
		'.brand-tag{font-size:.6rem;font-weight:800;letter-spacing:.1em;text-transform:uppercase;color:var(--red)}' .
		'.site-nav{margin-left:10px;flex:1 1 320px;min-width:0}.site-nav ul{display:flex;align-items:center;gap:2px;margin:0;padding:0;list-style:none;flex-wrap:wrap;justify-content:flex-end}' .
		'.site-nav a{display:block;padding:8px 10px;border-radius:8px;font-size:.88rem;font-weight:600;color:var(--ink);white-space:nowrap}' .
		'.site-nav a:hover,.site-nav .current-menu-item>a{background:var(--red-soft);color:var(--red-dark)}' .
		'.header-search{flex:0 0 180px}.header-search .search-form,.nav-search .search-form{position:relative;display:flex;align-items:center}' .
		'.search-field{width:100%;min-width:0;padding:9px 40px 9px 14px;border:1px solid var(--line);border-radius:99px;background:var(--bg);font:inherit;font-size:.88rem;color:var(--ink);outline:none}' .
		'.search-submit{position:absolute;right:4px;top:50%;transform:translateY(-50%);display:grid;place-items:center;width:32px;height:32px;border:0;border-radius:50%;background:transparent;color:var(--muted);cursor:pointer}' .
		'.header-actions{display:flex;align-items:center;gap:10px;flex:0 0 auto;margin-left:8px}.header-phone{display:inline-flex;align-items:center;gap:7px;font-size:.88rem;font-weight:700;color:var(--ink);white-space:nowrap}.header-phone .icon{color:var(--red)}' .
		'.nav-toggle{display:none;align-items:center;justify-content:center;width:44px;height:44px;border:1px solid var(--line);border-radius:9px;background:#fff;color:var(--ink);cursor:pointer}.nav-search{display:none}' .
		'.hero{position:relative;overflow:hidden;padding:72px 0 80px;background:linear-gradient(180deg,#fff 0%,#fff7f5 100%)}.hero::before{content:"";position:absolute;top:-220px;right:-160px;width:560px;height:560px;border-radius:50%;background:radial-gradient(closest-side,rgba(240,69,69,.14),transparent 70%);pointer-events:none}.hero::after{content:"";position:absolute;bottom:-260px;left:-180px;width:520px;height:520px;border-radius:50%;background:radial-gradient(closest-side,rgba(255,122,82,.10),transparent 70%);pointer-events:none}' .
		'.hero-grid{position:relative;z-index:1;display:grid;grid-template-columns:1.05fr .95fr;gap:56px;align-items:center}' .
		'.hero h1{margin-bottom:18px;font-size:clamp(2.2rem,4.8vw,3.6rem);line-height:1.06;letter-spacing:-.03em}.hero h1 em{font-style:normal;background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent}' .
		'.hero-lead{max-width:54ch;font-size:1.08rem;color:var(--muted);margin-bottom:24px}' .
		'.hero-actions{display:flex;flex-wrap:wrap;gap:10px;margin-bottom:22px}' .
		'.hero-points{display:flex;flex-wrap:wrap;gap:8px;margin:0;padding:0;list-style:none;font-size:.84rem;font-weight:700}.hero-points li{display:inline-flex;align-items:center;gap:7px;padding:7px 13px;border:1px solid var(--line);border-radius:99px;background:#fff;box-shadow:0 2px 8px rgba(23,24,28,.05)}.hero-points .icon{color:var(--red)}' .
		'.hero-media{position:relative}.hero-media picture,.hero-media>img{display:block;width:100%;aspect-ratio:1/1;object-fit:cover;border-radius:26px;box-shadow:var(--shadow-lg)}.hero-media::before{content:"";position:absolute;inset:22px -14px -14px 22px;z-index:-1;border-radius:26px;background:var(--grad);opacity:.16;transform:rotate(-3deg)}' .
		'.whatsapp-float{position:fixed;left:20px;bottom:22px;z-index:95;display:grid;place-items:center;width:52px;height:52px;border-radius:50%;background:var(--green);color:#fff;box-shadow:0 10px 24px rgba(31,168,85,.35)}' .
		'.contact-tab{position:fixed;right:0;top:50%;z-index:95;transform:translateY(-50%);padding:16px 8px;border:0;border-radius:10px 0 0 10px;background:var(--red);color:#fff;font:inherit;font-size:.72rem;font-weight:800;letter-spacing:.14em;text-transform:uppercase;writing-mode:vertical-rl;cursor:pointer}' .
		'.mobile-bottom-bar{display:none}' .
		'@media (max-width:1024px){.hero-grid{grid-template-columns:1fr;gap:36px}.hero-media{max-width:560px}}' .
		'@media (max-width:1180px){.header-search,.header-phone{display:none}.nav-toggle{display:inline-flex}.site-nav{display:none;position:absolute;top:100%;left:0;right:0;margin:0;padding:14px 20px 20px;background:#fff;border-top:1px solid var(--line);border-bottom:1px solid var(--line);box-shadow:0 24px 40px rgba(23,24,28,.12);max-height:calc(100vh - 72px);overflow-y:auto}.site-nav.is-open{display:block}.site-nav ul{flex-direction:column;align-items:stretch;gap:2px}.site-nav a{padding:11px 12px;font-size:1rem;white-space:normal}.nav-search{display:block;margin-top:14px}}' .
		'@media (max-width:820px){.whatsapp-float{display:grid;left:14px;bottom:calc(84px + env(safe-area-inset-bottom));box-shadow:0 10px 24px rgba(31,168,85,.4)}.contact-tab{padding:14px 7px;font-size:.68rem}.mobile-bottom-bar{position:fixed;left:0;right:0;bottom:0;z-index:96;display:grid;grid-template-columns:repeat(3,1fr);gap:6px;padding:6px 8px calc(6px + env(safe-area-inset-bottom));background:#fff;border-top:1px solid var(--line);box-shadow:0 -6px 20px rgba(23,24,28,.07)}.bar-action{display:flex;flex-direction:column;align-items:center;gap:3px;padding:8px 4px;border:0;border-radius:10px;background:none;font:inherit;font-size:.72rem;font-weight:700;color:var(--ink);cursor:pointer}.bar-action .icon{color:var(--red)}.bar-action-primary{background:var(--red-soft);color:var(--red-dark)}html body{padding-bottom:70px}}' .
		'@media (max-width:640px){.hero{padding:56px 0 60px}.hero-actions .btn{flex:1 1 auto}.hero-points{font-size:.78rem}}';
}

/**
 * Print critical CSS.
 */
function b2b_lite_print_critical_css() {
	if ( is_admin() || is_feed() ) {
		return;
	}

	echo '<style id="b2b-critical">' . b2b_lite_critical_css() . '</style>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
add_action( 'wp_head', 'b2b_lite_print_critical_css', 1 );

/**
 * Excerpt length.
 *
 * @param int $length Length.
 * @return int
 */
function b2b_lite_excerpt_length( $length ) {
	return 26;
}
add_filter( 'excerpt_length', 'b2b_lite_excerpt_length' );

/**
 * Excerpt more.
 *
 * @return string
 */
function b2b_lite_excerpt_more() {
	return 'Ã¢â‚¬Â¦';
}
add_filter( 'excerpt_more', 'b2b_lite_excerpt_more' );

/**
 * Hide the admin bar for non-editors on the front end.
 *
 * @param bool $show Whether to show.
 * @return bool
 */
function b2b_lite_admin_bar( $show ) {
	if ( ! is_admin() && ! current_user_can( 'edit_posts' ) ) {
		return false;
	}

	return $show;
}
add_filter( 'show_admin_bar', 'b2b_lite_admin_bar' );

/**
 * Body classes.
 *
 * @param array $classes Classes.
 * @return array
 */
function b2b_lite_body_classes( $classes ) {
	if ( is_singular( 'product' ) ) {
		$classes[] = 'single-product-view';
	}

	if ( is_front_page() ) {
		$classes[] = 'is-front-page';
	}

	return $classes;
}
add_filter( 'body_class', 'b2b_lite_body_classes' );

/**
 * Turn off comments site-wide (catalogue, not a blog).
 */
function b2b_lite_close_comments() {
	return false;
}
add_filter( 'comments_open', 'b2b_lite_close_comments' );
add_filter( 'pings_open', 'b2b_lite_close_comments' );

/**
 * Remove the comments menu.
 */
function b2b_lite_remove_comments_menu() {
	remove_menu_page( 'edit-comments.php' );
}
add_action( 'admin_menu', 'b2b_lite_remove_comments_menu' );
