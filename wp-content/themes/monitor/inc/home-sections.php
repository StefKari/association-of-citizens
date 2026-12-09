<?php
/**
 * The three editorial sections on the home page.
 *
 * Each renders only when its content is filled in on the per-language
 * options page, so an empty field leaves no empty band behind.
 *
 * @package Monitor
 */

defined( 'ABSPATH' ) || exit;

/**
 * Mission: headline and text on the left, figures beneath, photograph right.
 */
function monitor_section_mission() {
	$text = monitor_option( 'mission_text' );
	if ( ! $text ) {
		return;
	}

	$title   = monitor_option( 'mission_title' );
	$image   = (int) monitor_option( 'mission_image', 0 );
	$caption = monitor_option( 'mission_caption' );
	$stats   = monitor_option( 'stats', array() );
	$about   = monitor_page_url( 'templates/page-o-nama.php' );
	?>
	<section class="section mission" aria-labelledby="mission-head">
		<div class="wrap mission__grid">
			<div>
				<p class="eyebrow eyebrow--rule" id="mission-head"><?php monitor_e( 'mission' ); ?></p>

				<?php
				if ( $title ) :
					// This is the opening section of the home page, so its headline is
					// the page's h1. Elsewhere it stays a section heading.
					$tag = is_front_page() ? 'h1' : 'h2';
					printf(
						'<%1$s class="display mission__title">%2$s</%1$s>',
						$tag,
						esc_html( $title )
					);
				endif;
				?>

				<p class="lead mission__text"><?php echo esc_html( $text ); ?></p>

				<?php if ( ! empty( $stats ) && is_array( $stats ) ) : ?>
					<dl class="stats">
						<?php foreach ( $stats as $stat ) : ?>
							<?php if ( empty( $stat['value'] ) ) { continue; } ?>
							<div class="stats__item">
								<dt class="stats__num"><?php echo esc_html( $stat['value'] ); ?></dt>
								<dd class="stats__label"><?php echo esc_html( $stat['label'] ); ?></dd>
							</div>
						<?php endforeach; ?>
					</dl>
				<?php endif; ?>

				<?php if ( $about ) : ?>
					<a class="more-link" href="<?php echo esc_url( $about ); ?>"><?php monitor_e( 'more_about_us' ); ?></a>
				<?php endif; ?>
			</div>

			<?php if ( $image ) : ?>
				<figure class="mission__media">
					<?php
					echo wp_get_attachment_image(
						$image,
						'monitor-card',
						false,
						array(
							'alt'           => '',
							'sizes'         => '(max-width: 60rem) calc(100vw - 2rem), 28rem',
							// First image on the page: never defer it.
							'loading'       => 'eager',
							'fetchpriority' => 'high',
							'decoding'      => 'async',
						)
					);
					?>
					<?php if ( $caption ) : ?>
						<figcaption><?php echo esc_html( $caption ); ?></figcaption>
					<?php endif; ?>
				</figure>
			<?php endif; ?>
		</div>
	</section>
	<?php
}

/**
 * Areas of work: photograph left, the five fields right.
 */
function monitor_section_areas() {
	$title = monitor_option( 'areas_title' );
	$list  = monitor_option( 'areas_list', array() );
	if ( ! $title || empty( $list ) || ! is_array( $list ) ) {
		return;
	}

	$text  = monitor_option( 'areas_text' );
	$image = (int) monitor_option( 'areas_image', 0 );
	?>
	<section class="section areas" aria-labelledby="areas-head">
		<div class="wrap areas__grid">
			<?php if ( $image ) : ?>
				<figure class="areas__media">
					<?php
					echo wp_get_attachment_image(
						$image,
						'monitor-card',
						false,
						array(
							'alt'      => '',
							'sizes'    => '(max-width: 60rem) calc(100vw - 2rem), 30rem',
							// Second section: below the fold on every common viewport.
							'loading'  => 'lazy',
							'decoding' => 'async',
						)
					);
					?>
				</figure>
			<?php endif; ?>

			<div>
				<p class="eyebrow eyebrow--rule" id="areas-head">
					<?php echo 'sr' === monitor_lang() ? 'Oblasti rada' : 'Areas of work'; ?>
				</p>
				<h2 class="display areas__title"><?php echo esc_html( $title ); ?></h2>
				<?php if ( $text ) : ?>
					<p class="lead"><?php echo esc_html( $text ); ?></p>
				<?php endif; ?>
				<ul class="pills">
					<?php foreach ( $list as $item ) : ?>
						<?php if ( ! empty( $item['area'] ) ) : ?>
							<li><?php echo esc_html( $item['area'] ); ?></li>
						<?php endif; ?>
					<?php endforeach; ?>
				</ul>
				<a class="more-link" href="<?php echo esc_url( monitor_news_url() ); ?>"><?php monitor_e( 'all_news' ); ?></a>
			</div>
		</div>
	</section>
	<?php
}

/**
 * Closing statement: a line from the association's own texts, set over a
 * darkened photograph, with figures alongside.
 */
function monitor_section_statement() {
	$quote = monitor_option( 'highlight_title' );
	if ( ! $quote ) {
		return;
	}

	$eyebrow = monitor_option( 'highlight_eyebrow' );
	$text    = monitor_option( 'highlight_text' );
	$image   = (int) monitor_option( 'highlight_image', 0 );
	$url     = monitor_option( 'highlight_url' );
	$label   = monitor_option( 'highlight_label' );
	?>
	<section class="statement" aria-labelledby="statement-head">
		<?php if ( $image ) : ?>
			<?php
			// Full size: the band spans the viewport, and a cropped size would
			// throw away the width this photograph needs.
			echo wp_get_attachment_image(
				$image,
				'full',
				false,
				array(
					'class'       => 'statement__bg',
					'alt'         => '',
					'aria-hidden' => 'true',
					'loading'     => 'lazy',
					'decoding'    => 'async',
					'sizes'       => '100vw',
				)
			);
			?>
			<span class="statement__veil" aria-hidden="true"></span>
		<?php endif; ?>

		<div class="wrap statement__grid">
			<div>
				<?php if ( $eyebrow ) : ?>
					<p class="eyebrow eyebrow--rule" id="statement-head"><?php echo esc_html( $eyebrow ); ?></p>
				<?php endif; ?>
				<blockquote class="statement__quote"><?php echo esc_html( $quote ); ?></blockquote>
				<?php if ( $text ) : ?>
					<p class="statement__text"><?php echo esc_html( $text ); ?></p>
				<?php endif; ?>
				<?php if ( $url ) : ?>
					<a class="more-link" href="<?php echo esc_url( $url ); ?>">
						<?php echo esc_html( $label ? $label : monitor_t( 'more_about_us' ) ); ?>
					</a>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<?php
}
