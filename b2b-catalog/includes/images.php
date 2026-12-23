<?php
/**
 * WebP generation and responsive picture markup.
 *
 * @package b2b-catalog
 */

defined( 'ABSPATH' ) || exit;

/**
 * Convert a JPEG or PNG file to WebP.
 *
 * @param string $file Absolute file path.
 * @return string|false WebP path on success.
 */
function b2b_convert_image_to_webp( $file ) {
	if ( ! function_exists( 'imagewebp' ) || ! is_file( $file ) ) {
		return false;
	}

	$extension = strtolower( pathinfo( $file, PATHINFO_EXTENSION ) );
	if ( ! in_array( $extension, array( 'jpg', 'jpeg', 'png' ), true ) ) {
		return false;
	}

	$webp = preg_replace( '/\.(jpe?g|png)$/i', '.webp', $file );
	if ( ! $webp || $webp === $file ) {
		return false;
	}

	if ( is_file( $webp ) && filemtime( $webp ) >= filemtime( $file ) ) {
		return $webp;
	}

	$image = false;
	if ( 'png' === $extension ) {
		$image = @imagecreatefrompng( $file ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
		if ( $image ) {
			imagepalettetotruecolor( $image );
			imagealphablending( $image, true );
			imagesavealpha( $image, true );
		}
	} else {
		$image = @imagecreatefromjpeg( $file ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
	}

	if ( ! $image ) {
		return false;
	}

	$written = @imagewebp( $image, $webp, 82 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
	imagedestroy( $image );

	return $written ? $webp : false;
}

/**
 * Generate WebP copies for every uploaded image size.
 *
 * @param array $metadata      Attachment metadata.
 * @param int   $attachment_id Attachment ID.
 * @return array
 */
function b2b_generate_webp( $metadata, $attachment_id ) {
	$mime = get_post_mime_type( $attachment_id );
	if ( ! in_array( $mime, array( 'image/jpeg', 'image/png' ), true ) ) {
		return $metadata;
	}

	$main = get_attached_file( $attachment_id );
	if ( $main ) {
		b2b_convert_image_to_webp( $main );
	}

	if ( ! empty( $metadata['sizes'] ) && $main ) {
		$directory = trailingslashit( dirname( $main ) );
		foreach ( $metadata['sizes'] as $size ) {
			if ( ! empty( $size['file'] ) ) {
				b2b_convert_image_to_webp( $directory . $size['file'] );
			}
		}
	}

	return $metadata;
}
add_filter( 'wp_generate_attachment_metadata', 'b2b_generate_webp', 20, 2 );

/**
 * Delete WebP copies when an attachment is deleted.
 *
 * @param int $attachment_id Attachment ID.
 */
function b2b_delete_webp( $attachment_id ) {
	$metadata = wp_get_attachment_metadata( $attachment_id );
	$main     = get_attached_file( $attachment_id );
	$files    = array();

	if ( $main ) {
		$files[] = $main;
		if ( ! empty( $metadata['sizes'] ) ) {
			foreach ( $metadata['sizes'] as $size ) {
				if ( ! empty( $size['file'] ) ) {
					$files[] = trailingslashit( dirname( $main ) ) . $size['file'];
				}
			}
		}
	}

	foreach ( $files as $file ) {
		$webp = preg_replace( '/\.(jpe?g|png)$/i', '.webp', $file );
		if ( $webp && $webp !== $file && is_file( $webp ) ) {
			@unlink( $webp ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged, WordPress.WP.AlternativeFunctions.unlink_unlink
		}
	}
}
add_action( 'delete_attachment', 'b2b_delete_webp' );

/**
 * Find the WebP equivalent of an uploads URL.
 *
 * @param string $url Image URL.
 * @return string Empty when no WebP exists.
 */
function b2b_webp_url( $url ) {
	$uploads = wp_get_upload_dir();
	if ( empty( $uploads['baseurl'] ) || 0 !== strpos( $url, $uploads['baseurl'] ) ) {
		return '';
	}

	$relative = substr( $url, strlen( $uploads['baseurl'] ) );
	$relative = strtok( $relative, '?' );
	$path     = $uploads['basedir'] . $relative;
	$webp     = preg_replace( '/\.(jpe?g|png)$/i', '.webp', $path );

	if ( $webp && $webp !== $path && is_file( $webp ) ) {
		return preg_replace( '/\.(jpe?g|png)$/i', '.webp', $url );
	}

	return '';
}

/**
 * Convert a srcset string to WebP equivalents when the files exist.
 *
 * @param string $srcset Standard srcset.
 * @return string
 */
function b2b_webp_srcset( $srcset ) {
	$items = preg_split( '/,\s*/', (string) $srcset );
	$webp  = array();

	foreach ( $items as $item ) {
		$parts = preg_split( '/\s+/', trim( $item ) );
		if ( empty( $parts[0] ) ) {
			continue;
		}
		$url = b2b_webp_url( $parts[0] );
		if ( $url ) {
			$webp[] = $url . ( isset( $parts[1] ) ? ' ' . $parts[1] : '' );
		}
	}

	return implode( ', ', $webp );
}

/**
 * Placeholder markup when no image exists.
 *
 * @return string
 */
function b2b_image_placeholder() {
	return '<div class="b2b-img-placeholder" aria-hidden="true">' . b2b_icon( 'box', 48 ) . '</div>';
}

/**
 * Responsive <picture> markup with WebP source, dimensions and lazy loading.
 *
 * @param int    $attachment_id Attachment ID.
 * @param string $size          Image size.
 * @param array  $attr          Optional attributes: class, sizes, loading, fetchpriority, alt.
 * @return string
 */
function b2b_picture( $attachment_id, $size = 'b2b-card', $attr = array() ) {
	$attachment_id = absint( $attachment_id );
	if ( ! $attachment_id ) {
		return b2b_image_placeholder();
	}

	$src = wp_get_attachment_image_src( $attachment_id, $size );
	if ( ! $src ) {
		$src = wp_get_attachment_image_src( $attachment_id, 'full' );
	}
	if ( ! $src ) {
		return b2b_image_placeholder();
	}

	$alt = $attr['alt'] ?? get_post_meta( $attachment_id, '_wp_attachment_image_alt', true );
	if ( '' === $alt ) {
		$alt = get_the_title( $attachment_id );
	}

	$class           = trim( 'b2b-img ' . ( $attr['class'] ?? '' ) );
	$sizes_attr      = $attr['sizes'] ?? '(max-width: 640px) 100vw, (max-width: 1024px) 50vw, 33vw';
	$loading         = $attr['loading'] ?? 'lazy';
	$fetchpriority   = $attr['fetchpriority'] ?? '';
	$srcset          = wp_get_attachment_image_srcset( $attachment_id, $size );
	$webp_src        = b2b_webp_url( $src[0] );
	$webp_srcset     = $srcset ? b2b_webp_srcset( $srcset ) : '';
	$width           = (int) $src[1];
	$height          = (int) $src[2];

	$img_attr = ' src="' . esc_url( $src[0] ) . '" width="' . esc_attr( $width ) . '" height="' . esc_attr( $height ) . '" alt="' . esc_attr( $alt ) . '" class="' . esc_attr( $class ) . '" loading="' . esc_attr( $loading ) . '" decoding="async"';

	if ( $srcset ) {
		$img_attr .= ' srcset="' . esc_attr( $srcset ) . '" sizes="' . esc_attr( $sizes_attr ) . '"';
	}
	if ( $fetchpriority ) {
		$img_attr .= ' fetchpriority="' . esc_attr( $fetchpriority ) . '"';
	}

	$picture = '<picture>';
	if ( $webp_src ) {
		$picture .= '<source type="image/webp" srcset="' . esc_attr( $webp_srcset ? $webp_srcset : $webp_src ) . '"' . ( $srcset ? ' sizes="' . esc_attr( $sizes_attr ) . '"' : '' ) . ' />';
	}
	$picture .= '<img' . $img_attr . ' />';
	$picture .= '</picture>';

	return $picture;
}

/**
 * Echo b2b_picture().
 *
 * @param int    $attachment_id Attachment ID.
 * @param string $size          Size.
 * @param array  $attr          Attributes.
 */
function b2b_the_picture( $attachment_id, $size = 'b2b-card', $attr = array() ) {
	echo b2b_picture( $attachment_id, $size, $attr ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in helper.
}

/**
 * Lazy-load oEmbed iframes (e.g. the featured vlog) so third-party
 * players do not download until they are near the viewport.
 *
 * @param string $html oEmbed HTML.
 * @return string
 */
function b2b_lazy_oembed_iframe( $html ) {
	if ( false !== strpos( $html, '<iframe' ) && false === strpos( $html, 'loading=' ) ) {
		$html = str_replace( '<iframe', '<iframe loading="lazy"', $html );
	}
	return $html;
}
add_filter( 'oembed_dataparse', 'b2b_lazy_oembed_iframe' );
