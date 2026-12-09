<?php
/**
 * Home page.
 *
 * Opens with the three editorial sections — mission, areas of work and the
 * closing statement — and ends with the four most recent activities.
 *
 * @package Monitor
 */

defined( 'ABSPATH' ) || exit;

get_header();

monitor_section_mission();
monitor_section_areas();
monitor_section_statement();

$monitor_cards = get_posts(
	array(
		'post_type'        => 'post',
		'post_status'      => 'publish',
		'numberposts'      => 4,
		'lang'             => monitor_lang(),
		'suppress_filters' => false,
	)
);

if ( $monitor_cards ) :
	?>
	<section class="section latest-activities" aria-labelledby="news-head">
		<div class="wrap">
			<div class="section-head">
				<div class="section-head__text">
					<h2 class="eyebrow" id="news-head"><?php monitor_e( 'news' ); ?></h2>
					<p class="section-head__title">
						<?php echo esc_html( monitor_option( 'news_intro', monitor_t( 'news_intro' ) ) ); ?>
					</p>
				</div>
				<a class="more-link" href="<?php echo esc_url( monitor_news_url() ); ?>"><?php monitor_e( 'all_news' ); ?></a>
			</div>

			<div class="grid grid--4">
				<?php foreach ( $monitor_cards as $monitor_post ) : ?>
					<?php monitor_card( $monitor_post ); ?>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php
endif;

get_footer();
