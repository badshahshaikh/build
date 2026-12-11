<?php
/**
 * Product card.
 *
 * @package b2b-lite
 */

$b2b_meta      = b2b_get_product_meta();
$b2b_category  = b2b_get_primary_category();
$b2b_image_ids = b2b_get_gallery_ids();
$b2b_image_id  = $b2b_image_ids ? $b2b_image_ids[0] : 0;
?>
<article class="product-card" data-reveal>
	<a class="card-media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php b2b_the_picture( $b2b_image_id, 'b2b-card', array( 'sizes' => '(max-width: 640px) 100vw, (max-width: 1024px) 50vw, 33vw' ) ); ?>
	</a>
	<div class="card-body">
		<?php if ( $b2b_category ) : ?>
			<a class="card-cat" href="<?php echo esc_url( get_term_link( $b2b_category ) ); ?>"><?php echo esc_html( $b2b_category->name ); ?></a>
		<?php endif; ?>
		<h2 class="card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
		<p class="card-excerpt-2"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18, 'â€¦' ) ); ?></p>
		<dl class="card-meta">
			<?php if ( $b2b_meta['moq'] ) : ?>
				<div>
					<dt><?php esc_html_e( 'MOQ', 'b2b-lite' ); ?></dt>
					<dd><?php echo esc_html( trim( $b2b_meta['moq'] . ' ' . $b2b_meta['unit'] ) ); ?></dd>
				</div>
			<?php endif; ?>
			<?php if ( $b2b_meta['material'] ) : ?>
				<div>
					<dt><?php esc_html_e( 'Material', 'b2b-lite' ); ?></dt>
					<dd><?php echo esc_html( $b2b_meta['material'] ); ?></dd>
				</div>
			<?php endif; ?>
		</dl>
		<div class="card-footer">
			<a class="btn btn-primary btn-sm" href="<?php the_permalink(); ?>#enquiry-section"><?php esc_html_e( 'Get Quote', 'b2b-lite' ); ?></a>
			<a class="card-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read More', 'b2b-lite' ); ?> <?php echo b2b_lite_icon( 'arrow', 15 ); ?></a>
		</div>
	</div>
</article>
