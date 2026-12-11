<?php
/**
 * Breadcrumbs.
 *
 * @package b2b-lite
 */

if ( ! function_exists( 'b2b_get_breadcrumbs' ) ) {
	return;
}

$b2b_crumbs = b2b_get_breadcrumbs();

if ( count( $b2b_crumbs ) < 2 ) {
	return;
}
?>
<nav class="breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'b2b-lite' ); ?>">
	<div class="container">
		<ol>
			<?php foreach ( $b2b_crumbs as $b2b_index => $b2b_crumb ) : ?>
				<li>
					<?php if ( $b2b_index < count( $b2b_crumbs ) - 1 && ! empty( $b2b_crumb['url'] ) ) : ?>
						<a href="<?php echo esc_url( $b2b_crumb['url'] ); ?>"><?php echo esc_html( $b2b_crumb['label'] ); ?></a>
					<?php else : ?>
						<span aria-current="page"><?php echo esc_html( $b2b_crumb['label'] ); ?></span>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</nav>
