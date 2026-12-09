<?php
/**
 * Single news article.
 *
 * @package Monitor
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$monitor_caption = monitor_field( 'image_caption', get_the_ID() );
	?>

	<div class="wrap wrap--narrow">
		<a class="back-link" href="<?php echo esc_url( monitor_news_url() ); ?>"><?php monitor_e( 'back_to_news' ); ?></a>
	</div>

	<article <?php post_class(); ?>>
		<header class="wrap wrap--narrow article__head">
			<p class="eyebrow article__date"><?php echo esc_html( monitor_date_label() ); ?></p>
			<h1 class="display display--page article__title"><?php the_title(); ?></h1>
		</header>

		<?php if ( has_post_thumbnail() ) : ?>
			<div class="wrap">
				<figure class="article__media">
					<?php
					the_post_thumbnail(
						'monitor-wide',
						array(
							'fetchpriority' => 'high',
							'loading'       => 'eager',
							'sizes'         => '(max-width: 75rem) calc(100vw - 3rem), 73.75rem',
						)
					);
					?>
					<?php if ( $monitor_caption ) : ?>
						<figcaption><?php echo esc_html( $monitor_caption ); ?></figcaption>
					<?php endif; ?>
				</figure>
			</div>
		<?php endif; ?>

		<div class="wrap wrap--narrow">
			<div class="prose entry-content">
				<?php the_content(); ?>
			</div>

			<footer class="article__foot">
				<a class="more-link" href="<?php echo esc_url( monitor_news_url() ); ?>"><?php monitor_e( 'all_news' ); ?></a>
			</footer>
		</div>
	</article>

	<?php
	// Related: newest siblings in the same language, excluding this one.
	$monitor_related = get_posts(
		array(
			'post_type'        => 'post',
			'post_status'      => 'publish',
			'numberposts'      => 3,
			'post__not_in'     => array( get_the_ID() ),
			'lang'             => monitor_lang(),
			'suppress_filters' => false,
		)
	);
	if ( $monitor_related ) :
		?>
		<section class="section related" aria-labelledby="related-head">
			<div class="wrap">
				<h2 class="eyebrow section-head" id="related-head"><?php monitor_e( 'related' ); ?></h2>
				<div class="grid">
					<?php foreach ( $monitor_related as $monitor_post ) : ?>
						<?php monitor_card( $monitor_post ); ?>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
		<?php
	endif;

endwhile;

get_footer();
