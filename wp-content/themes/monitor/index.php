<?php
/**
 * News archive and the fallback for every other listing.
 *
 * @package Monitor
 */

defined( 'ABSPATH' ) || exit;

get_header();

if ( function_exists( 'monitor_is_news_archive' ) && monitor_is_news_archive() ) {
	$monitor_title = monitor_t( 'news' );
	$monitor_intro = monitor_option( 'news_intro', monitor_t( 'news_intro' ) );
} elseif ( is_search() ) {
	$monitor_title = monitor_t( 'search_results' );
	$monitor_intro = get_search_query();
} elseif ( is_category() || is_tax() ) {
	$monitor_title = single_term_title( '', false );
	$monitor_intro = wp_strip_all_tags( term_description() );
} elseif ( is_archive() ) {
	$monitor_title = get_the_archive_title();
	$monitor_intro = '';
} else {
	$monitor_title = monitor_t( 'news' );
	$monitor_intro = monitor_option( 'news_intro', monitor_t( 'news_intro' ) );
}
?>

<div class="wrap page-head">
	<h1 class="display display--page page-head__title"><?php echo esc_html( $monitor_title ); ?></h1>
	<?php if ( $monitor_intro ) : ?>
		<p class="lead"><?php echo esc_html( $monitor_intro ); ?></p>
	<?php endif; ?>
</div>

<div class="wrap">
	<?php if ( have_posts() ) : ?>
		<div class="grid">
			<?php
			while ( have_posts() ) :
				the_post();
				monitor_card( get_post() );
			endwhile;
			?>
		</div>

		<?php
		the_posts_pagination(
			array(
				'mid_size'  => 1,
				'prev_text' => '&larr;',
				'next_text' => '&rarr;',
				'class'     => 'pagination',
			)
		);
		?>
	<?php else : ?>
		<div class="empty">
			<p class="lead"><?php monitor_e( 'nothing_found' ); ?></p>
			<?php get_search_form(); ?>
		</div>
	<?php endif; ?>
</div>

<?php get_footer(); ?>
