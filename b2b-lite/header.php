<?php
/**
 * Header.
 *
 * @package b2b-lite
 */

$b2b_company = b2b_lite_company();
$b2b_logo_id = isset( $b2b_company['logo'] ) ? absint( $b2b_company['logo'] ) : 0;
$b2b_logo    = $b2b_logo_id ? wp_get_attachment_image_src( $b2b_logo_id, 'medium' ) : false;
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<script>document.documentElement.classList.add('js');try{if(sessionStorage.getItem('zk_intro')&&location.search.indexOf('zk-intro=1')<0)document.documentElement.classList.add('zk-seen')}catch(e){}</script>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'b2b-lite' ); ?></a>
<?php get_template_part( 'template-parts/intro' ); ?>

<?php $b2b_address_flat = isset( $b2b_company['address'] ) ? trim( (string) preg_replace( '/\s+/', ' · ', $b2b_company['address'] ) ) : ''; ?>
<div class="topbar">
	<div class="container topbar-inner">
		<?php if ( $b2b_address_flat ) : ?>
			<span class="topbar-item"><?php echo b2b_lite_icon( 'map', 13 ); ?><?php echo esc_html( $b2b_address_flat ); ?></span>
		<?php endif; ?>
		<?php if ( ! empty( $b2b_company['hours'] ) ) : ?>
			<span class="topbar-item topbar-hours"><?php echo b2b_lite_icon( 'clock', 13 ); ?><?php echo esc_html( $b2b_company['hours'] ); ?></span>
		<?php endif; ?>
		<span class="topbar-spacer"></span>
		<?php if ( ! empty( $b2b_company['email'] ) ) : ?>
			<a class="topbar-item" href="mailto:<?php echo esc_attr( $b2b_company['email'] ); ?>"><?php echo b2b_lite_icon( 'mail', 13 ); ?><?php echo esc_html( $b2b_company['email'] ); ?></a>
		<?php endif; ?>
		<a class="topbar-item topbar-phone" href="<?php echo esc_url( b2b_tel_url() ); ?>"><?php echo b2b_lite_icon( 'phone', 13 ); ?><?php echo esc_html( $b2b_company['phone'] ?? '' ); ?></a>
	</div>
	<div class="container topbar-rotate" aria-hidden="true">
		<?php if ( $b2b_address_flat ) : ?><span><?php echo b2b_lite_icon( 'map', 13 ); ?><?php echo esc_html( $b2b_address_flat ); ?></span><?php endif; ?>
		<span><?php echo b2b_lite_icon( 'phone', 13 ); ?><?php echo esc_html( $b2b_company['phone'] ?? '' ); ?></span>
		<?php if ( ! empty( $b2b_company['email'] ) ) : ?><span><?php echo b2b_lite_icon( 'mail', 13 ); ?><?php echo esc_html( $b2b_company['email'] ); ?></span><?php endif; ?>
	</div>
</div>

<header class="site-header" id="site-header">
	<div class="container header-inner">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
			<?php if ( $b2b_logo ) : ?>
				<img class="brand-logo" src="<?php echo esc_url( $b2b_logo[0] ); ?>" width="<?php echo esc_attr( $b2b_logo[1] ); ?>" height="<?php echo esc_attr( $b2b_logo[2] ); ?>" alt="<?php echo esc_attr( $b2b_company['company_name'] ?? get_bloginfo( 'name' ) ); ?>" loading="eager" fetchpriority="high" decoding="async" />
			<?php else : ?>
				<span class="brand-mark"><?php echo b2b_lite_icon( 'star', 22 ); ?></span>
				<span class="brand-text">
					<span class="brand-name"><?php echo esc_html( $b2b_company['company_name'] ?? get_bloginfo( 'name' ) ); ?></span>
					<span class="brand-tag"><?php esc_html_e( 'Gifting & Manufacturing', 'b2b-lite' ); ?></span>
				</span>
			<?php endif; ?>
		</a>

		<nav class="site-nav" id="site-nav" aria-label="<?php esc_attr_e( 'Primary navigation', 'b2b-lite' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location'  => 'primary',
					'container'       => false,
					'menu_class'      => 'menu',
					'menu_id'         => 'primary-menu',
					'fallback_cb'     => 'b2b_lite_primary_menu_fallback',
					'depth'           => 2,
					'walker'          => new B2B_Lite_Nav_Walker(),
					'b2b_more_limit'  => (int) apply_filters( 'b2b_lite_nav_visible_items', 6 ),
				)
			);
			?>
			<div class="nav-search"><?php get_search_form(); ?></div>
		</nav>

		<div class="header-search"><?php get_search_form(); ?></div>

		<div class="header-actions">
			<a class="header-phone" href="<?php echo esc_url( b2b_tel_url() ); ?>">
				<?php echo b2b_lite_icon( 'phone', 17 ); ?>
				<span><?php echo esc_html( $b2b_company['phone'] ?? '' ); ?></span>
			</a>
			<a class="btn btn-primary btn-sm header-cta" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Get Quote', 'b2b-lite' ); ?></a>
			<button class="nav-toggle" type="button" aria-controls="site-nav" aria-expanded="false" aria-label="<?php esc_attr_e( 'Open menu', 'b2b-lite' ); ?>">
				<?php echo b2b_lite_icon( 'menu', 24 ); ?>
			</button>
		</div>
	</div>
</header>

<main id="main" class="site-main">
