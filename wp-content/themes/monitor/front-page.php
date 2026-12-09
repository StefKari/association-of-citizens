<?php
/**
 * Home: featured article, latest list, news grid, mission strip.
 *
 * @package Monitor
 */

defined( 'ABSPATH' ) || exit;

get_header();

$monitor_lang = monitor_lang();

// The editor may pin a hero post; otherwise the newest one is used.
$monitor_hero_id = (int) monitor_option( 'hero_post', 0 );
if ( $monitor_hero_id && 'publish' !== get_post_status( $monitor_hero_id ) ) {
	$monitor_hero_id = 0;
}

$monitor_recent = get_posts(
	array(
		'post_type'        => 'post',
		'post_status'      => 'publish',
		'numberposts'      => 10,
		'lang'             => $monitor_lang,
		'suppress_filters' => false,
	)
);

if ( ! $monitor_hero_id && $monitor_recent ) {
	$monitor_hero_id = $monitor_recent[0]->ID;
}

// Everything after the hero, split between the sidebar and the grid.
$monitor_rest = array_values(
	array_filter(
		$monitor_recent,
		static function ( $p ) use ( $monitor_hero_id ) {
			return (int) $p->ID !== (int) $monitor_hero_id;
		}
	)
);
$monitor_aside = array_slice( $monitor_rest, 0, 3 );
$monitor_cards = array_slice( $monitor_rest, 3, 4 );
?>

<?php if ( $monitor_hero_id ) : ?>
	<div class="wrap home-top">
		<article class="hero">
			<?php if ( has_post_thumbnail( $monitor_hero_id ) ) : ?>
				<figure class="hero__media">
					<?php
					echo get_the_post_thumbnail(
						$monitor_hero_id,
						'monitor-hero',
						array(
							'alt'   => '',
							'sizes' => '(max-width: 60rem) calc(100vw - 2rem), 45rem',
						)
					);
					?>
				</figure>
			<?php endif; ?>

			<p class="eyebrow hero__date"><?php echo esc_html( monitor_date_label( $monitor_hero_id ) ); ?></p>

			<h1 class="display display--hero hero__title">
				<a href="<?php echo esc_url( get_permalink( $monitor_hero_id ) ); ?>">
					<?php echo esc_html( get_the_title( $monitor_hero_id ) ); ?>
				</a>
			</h1>

			<p class="hero__excerpt"><?php echo esc_html( monitor_excerpt( $monitor_hero_id, 46 ) ); ?></p>

			<a class="more-link" href="<?php echo esc_url( get_permalink( $monitor_hero_id ) ); ?>">
				<?php monitor_e( 'read_article' ); ?>
			</a>
		</article>

		<?php if ( $monitor_aside ) : ?>
			<aside class="latest" aria-labelledby="latest-head">
				<h2 class="eyebrow latest__head" id="latest-head"><?php monitor_e( 'latest' ); ?></h2>
				<ul class="latest__list">
					<?php foreach ( $monitor_aside as $monitor_post ) : ?>
						<?php monitor_latest_item( $monitor_post ); ?>
					<?php endforeach; ?>
				</ul>

				<?php monitor_highlight_block(); ?>
			</aside>
		<?php endif; ?>
	</div>
<?php endif; ?>

<?php if ( $monitor_cards ) : ?>
	<section class="section" aria-labelledby="news-head">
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
<?php endif; ?>

<?php
$monitor_mission = monitor_option( 'mission_text' );
if ( $monitor_mission ) :
	$monitor_about_url = monitor_page_url( 'templates/page-o-nama.php' );
	?>
	<section class="section mission" aria-labelledby="mission-head">
		<div class="wrap mission__inner">
			<h2 class="eyebrow" id="mission-head"><?php monitor_e( 'mission' ); ?></h2>
			<div>
				<p class="mission__body"><?php echo esc_html( $monitor_mission ); ?></p>
				<?php if ( $monitor_about_url ) : ?>
					<a class="more-link" href="<?php echo esc_url( $monitor_about_url ); ?>"><?php monitor_e( 'more_about_us' ); ?></a>
				<?php endif; ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php get_footer(); ?>
