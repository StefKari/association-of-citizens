<?php
/**
 * Template Name: O nama / About
 *
 * Two-column editorial layout: label and title on the left, body on the
 * right, followed by areas of work and a pull quote.
 *
 * @package Monitor
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	$monitor_eyebrow = monitor_field( 'eyebrow', get_the_ID() );
	$monitor_lead    = monitor_field( 'lead', get_the_ID() );
	$monitor_body    = monitor_field( 'body', get_the_ID() );
	$monitor_areas   = monitor_field( 'areas', get_the_ID(), array() );
	$monitor_quote   = monitor_field( 'pullquote', get_the_ID() );
	?>

	<section class="section">
		<div class="wrap split">
			<div class="split__aside">
				<?php if ( $monitor_eyebrow ) : ?>
					<p class="eyebrow eyebrow--rule"><?php echo esc_html( $monitor_eyebrow ); ?></p>
				<?php endif; ?>
				<h1 class="display display--page" style="margin-top:1rem"><?php the_title(); ?></h1>
				<?php if ( $monitor_lead ) : ?>
					<p class="lead"><?php echo esc_html( $monitor_lead ); ?></p>
				<?php endif; ?>
			</div>

			<div class="split__body">
				<?php
				// The ACF body wins; the page editor is the fallback so nothing
				// is lost for pages that were never filled in.
				echo $monitor_body ? wp_kses_post( $monitor_body ) : wp_kses_post( get_the_content() );
				?>
			</div>
		</div>
	</section>

	<?php if ( ! empty( $monitor_areas ) && is_array( $monitor_areas ) ) : ?>
		<hr class="rule">
		<section class="section" aria-labelledby="areas-head">
			<div class="wrap">
				<p class="eyebrow eyebrow--rule" id="areas-head">
					<?php echo 'sr' === monitor_lang() ? 'Oblasti rada' : 'Areas of work'; ?>
				</p>
				<ul class="pills">
					<?php foreach ( $monitor_areas as $monitor_item ) : ?>
						<?php if ( ! empty( $monitor_item['area'] ) ) : ?>
							<li><?php echo esc_html( $monitor_item['area'] ); ?></li>
						<?php endif; ?>
					<?php endforeach; ?>
				</ul>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( $monitor_quote ) : ?>
		<section class="section">
			<div class="wrap">
				<blockquote class="pullquote"><?php echo esc_html( $monitor_quote ); ?></blockquote>
			</div>
		</section>
	<?php endif; ?>

	<?php
endwhile;

get_footer();
