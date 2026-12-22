<?php
/**
 * Blogs & Vlogs page template.
 *
 * Template Name: Blogs & Vlogs
 *
 * @package b2b-lite
 */

get_header();
get_template_part( 'template-parts/breadcrumbs' );

while ( have_posts() ) :
	the_post();
	$intro = trim( (string) get_the_content() );
	?>
	<header class="page-hero">
		<div class="container">
			<p class="eyebrow"><?php esc_html_e( 'Insights & Updates', 'b2b-lite' ); ?></p>
			<h1><?php the_title(); ?></h1>
			<?php if ( has_excerpt() ) : ?>
				<p class="page-hero-lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
			<?php else : ?>
				<p class="page-hero-lead"><?php esc_html_e( 'Stories, guides and videos from the Zoriko team on corporate gifting, branding and manufacturing.', 'b2b-lite' ); ?></p>
			<?php endif; ?>
		</div>
	</header>

	<?php if ( $intro ) : ?>
		<section class="page-content section">
			<div class="container">
				<div class="entry-content prose">
					<?php the_content(); ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php
	$paged = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );
	$posts_query = new WP_Query(
		array(
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'posts_per_page' => 9,
			'paged'          => $paged,
		)
	);

	$featured_vlog = new WP_Query(
		array(
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'tax_query'      => array(
				array(
					'taxonomy' => 'category',
					'field'    => 'slug',
					'terms'    => array( 'vlog', 'vlogs', 'video', 'videos' ),
				),
			),
		)
	);
	?>

	<?php if ( $featured_vlog->have_posts() ) : ?>
		<section class="section <?php echo $intro ? 'section-tint' : ''; ?>">
			<div class="container">
				<div class="section-head">
					<div>
						<p class="eyebrow"><?php esc_html_e( 'Featured vlog', 'b2b-lite' ); ?></p>
						<h2><?php esc_html_e( 'Watch our latest', 'b2b-lite' ); ?></h2>
					</div>
				</div>
				<?php
				while ( $featured_vlog->have_posts() ) :
					$featured_vlog->the_post();
					?>
					<article class="vlog-feature">
						<div class="vlog-feature-media">
							<?php
							$content = get_the_content();
							$embed   = '';
							if ( preg_match( '/https?:\/\/[^\s"\']+/', $content, $m ) ) {
								$embed = wp_oembed_get( $m[0] );
							}
							if ( $embed ) {
								echo '<div class="vlog-embed">' . $embed . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							} elseif ( has_post_thumbnail() ) {
								?>
								<a class="vlog-feature-thumb" href="<?php the_permalink(); ?>">
									<?php the_post_thumbnail( 'b2b-large', array( 'loading' => 'lazy' ) ); ?>
									<span class="vlog-play" aria-hidden="true"><?php echo b2b_lite_icon( 'play', 28 ); ?></span>
								</a>
								<?php
							}
							?>
						</div>
						<div class="vlog-feature-body">
							<p class="card-cat"><?php esc_html_e( 'Vlog', 'b2b-lite' ); ?></p>
							<h3 class="vlog-feature-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<p class="vlog-feature-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 28, '...' ) ); ?></p>
							<a class="btn btn-outline" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Watch / Read', 'b2b-lite' ); ?></a>
						</div>
					</article>
					<?php
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		</section>
	<?php endif; ?>

	<section class="section">
		<div class="container">
			<div class="section-head">
				<div>
					<p class="eyebrow"><?php esc_html_e( 'Blogs & Vlogs', 'b2b-lite' ); ?></p>
					<h2><?php esc_html_e( 'Latest from Zoriko', 'b2b-lite' ); ?></h2>
					<p><?php esc_html_e( 'Practical tips, product stories and behind-the-scenes from our manufacturing floor.', 'b2b-lite' ); ?></p>
				</div>
			</div>

			<?php if ( $posts_query->have_posts() ) : ?>
				<div class="post-grid">
					<?php
					while ( $posts_query->have_posts() ) :
						$posts_query->the_post();
						$cats      = get_the_category();
						$cat_name  = $cats ? $cats[0]->name : __( 'Update', 'b2b-lite' );
						$is_video  = false;
						foreach ( $cats as $c ) {
							if ( in_array( $c->slug, array( 'vlog', 'vlogs', 'video', 'videos' ), true ) ) {
								$is_video = true;
								break;
							}
						}
						?>
						<article class="post-card">
							<a class="post-card-media" href="<?php the_permalink(); ?>">
								<?php if ( has_post_thumbnail() ) : ?>
									<?php the_post_thumbnail( 'b2b-card', array( 'loading' => 'lazy' ) ); ?>
								<?php else : ?>
									<span class="post-card-placeholder"><?php echo b2b_lite_icon( $is_video ? 'play' : 'file', 32 ); ?></span>
								<?php endif; ?>
								<?php if ( $is_video ) : ?>
									<span class="post-card-badge"><?php echo b2b_lite_icon( 'play', 12 ); ?><?php esc_html_e( 'Vlog', 'b2b-lite' ); ?></span>
								<?php endif; ?>
							</a>
							<div class="post-card-body">
								<p class="card-cat"><?php echo esc_html( $cat_name ); ?></p>
								<h3 class="card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
								<p class="card-excerpt-2"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22, '...' ) ); ?></p>
								<div class="post-card-meta">
									<span><?php echo esc_html( get_the_date() ); ?></span>
									<a class="card-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read more', 'b2b-lite' ); ?> <?php echo b2b_lite_icon( 'arrow-right', 14 ); ?></a>
								</div>
							</div>
						</article>
						<?php
					endwhile;
					?>
				</div>

				<?php
				$pagination = paginate_links(
					array(
						'total'   => $posts_query->max_num_pages,
						'current' => $paged,
						'type'    => 'list',
						'prev_text' => __( 'Previous', 'b2b-lite' ),
						'next_text' => __( 'Next', 'b2b-lite' ),
					)
				);
				if ( $pagination ) :
					?>
					<nav class="pagination" aria-label="<?php esc_attr_e( 'Posts pagination', 'b2b-lite' ); ?>">
						<?php echo wp_kses_post( $pagination ); ?>
					</nav>
				<?php endif; ?>
				<?php wp_reset_postdata(); ?>
			<?php else : ?>
				<div class="empty-state">
					<?php echo b2b_lite_icon( 'file', 36 ); ?>
					<h2><?php esc_html_e( 'Posts coming soon', 'b2b-lite' ); ?></h2>
					<p><?php esc_html_e( 'We are working on helpful articles and videos. Check back soon or follow us for updates.', 'b2b-lite' ); ?></p>
					<div class="empty-actions">
						<a class="btn btn-primary" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact us', 'b2b-lite' ); ?></a>
						<a class="btn btn-outline" href="<?php echo esc_url( get_post_type_archive_link( 'product' ) ); ?>"><?php esc_html_e( 'Browse products', 'b2b-lite' ); ?></a>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</section>
	<?php
endwhile;

get_footer();
