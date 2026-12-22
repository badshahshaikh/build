<?php
/**
 * Fallback template.
 *
 * @package b2b-lite
 */

get_header();
get_template_part( 'template-parts/breadcrumbs' );
?>
<header class="page-hero">
	<div class="container">
		<h1><?php echo esc_html( is_home() ? __( 'Latest updates', 'b2b-lite' ) : get_the_archive_title() ); ?></h1>
	</div>
</header>

<div class="container page-content section">
	<?php if ( have_posts() ) : ?>
		<div class="product-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				if ( 'product' === get_post_type() ) {
					get_template_part( 'template-parts/product-card' );
				} else {
					?>
					<article class="product-card">
						<div class="card-body">
							<h2 class="card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<p class="card-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24, '…' ) ); ?></p>
							<a class="card-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read more', 'b2b-lite' ); ?></a>
						</div>
					</article>
					<?php
				}
			endwhile;
			?>
		</div>
		<?php the_posts_pagination( array( 'prev_text' => __( 'Previous', 'b2b-lite' ), 'next_text' => __( 'Next', 'b2b-lite' ) ) ); ?>
	<?php else : ?>
		<div class="empty-state">
			<h2><?php esc_html_e( 'Nothing here yet.', 'b2b-lite' ); ?></h2>
			<p><?php esc_html_e( 'Browse the product catalogue or send us a sourcing request.', 'b2b-lite' ); ?></p>
			<a class="btn btn-primary" href="<?php echo esc_url( get_post_type_archive_link( 'product' ) ); ?>"><?php esc_html_e( 'View products', 'b2b-lite' ); ?></a>
		</div>
	<?php endif; ?>
</div>

<?php get_footer(); ?>
