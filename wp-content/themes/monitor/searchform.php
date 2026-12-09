<?php
/**
 * Search form.
 *
 * @package Monitor
 */

defined( 'ABSPATH' ) || exit;
?>
<form class="search-form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="s"><?php monitor_e( 'search' ); ?></label>
	<input type="search" id="s" name="s" value="<?php echo esc_attr( get_search_query() ); ?>"
	       placeholder="<?php echo esc_attr( monitor_t( 'search' ) ); ?>">
	<button class="btn" type="submit"><?php monitor_e( 'search' ); ?></button>
</form>
