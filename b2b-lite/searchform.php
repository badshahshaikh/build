<?php
/**
 * Search form.
 *
 * @package b2b-lite
 */

$b2b_search_id = 'search-' . wp_unique_id();
?>
<?php $b2b_search_id = wp_unique_id( 'b2b-search-' ); ?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $b2b_search_id ); ?>"><?php esc_html_e( 'Search products', 'b2b-lite' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $b2b_search_id ); ?>" class="search-field" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search products…', 'b2b-lite' ); ?>" />
	<input type="hidden" name="post_type" value="product" />
	<button type="submit" class="search-submit" aria-label="<?php esc_attr_e( 'Search', 'b2b-lite' ); ?>"><?php echo b2b_lite_icon( 'search', 18 ); ?></button>
</form>