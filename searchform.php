<?php
/**
 * Search form.
 *
 * @package Defter
 */

$defter_id = wp_unique_id( 'search-' );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $defter_id ); ?>"><?php esc_html_e( 'Search for:', 'defter' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $defter_id ); ?>" class="search-field" placeholder="<?php esc_attr_e( 'Search posts', 'defter' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" name="s">
	<button type="submit" class="search-submit"><?php esc_html_e( 'Search', 'defter' ); ?></button>
</form>
