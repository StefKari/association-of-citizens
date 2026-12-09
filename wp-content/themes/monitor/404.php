<?php
/**
 * 404.
 *
 * @package Monitor
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="wrap empty">
	<h1 class="display display--page"><?php monitor_e( 'not_found_title' ); ?></h1>
	<p class="lead"><?php monitor_e( 'not_found_text' ); ?></p>
	<p style="margin-top:1.5rem">
		<a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php monitor_e( 'go_home' ); ?></a>
	</p>
	<?php get_search_form(); ?>
</div>
<?php
get_footer();
