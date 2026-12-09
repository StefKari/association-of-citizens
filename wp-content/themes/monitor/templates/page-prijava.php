<?php
/**
 * Template Name: Prijava za trening / Training application
 *
 * Carries one call for applications. The form appears only while the call is
 * open; before and after that the page states as much and shows nothing to
 * fill in, so a page can sit ready in the admin long before it is needed.
 *
 * @package Monitor
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	$monitor_id       = get_the_ID();
	$monitor_state    = monitor_call_state( $monitor_id );
	$monitor_deadline = monitor_call_deadline( $monitor_id );
	$monitor_eyebrow  = monitor_field( 'eyebrow', $monitor_id );
	$monitor_lead     = monitor_field( 'lead', $monitor_id );
	$monitor_form     = (int) monitor_field( 'form_id', $monitor_id );
	?>

	<div class="wrap wrap--narrow page-head">
		<?php if ( $monitor_eyebrow ) : ?>
			<p class="eyebrow eyebrow--rule"><?php echo esc_html( $monitor_eyebrow ); ?></p>
		<?php endif; ?>
		<h1 class="display display--page"><?php the_title(); ?></h1>
		<?php if ( $monitor_lead ) : ?>
			<p class="lead"><?php echo esc_html( $monitor_lead ); ?></p>
		<?php endif; ?>

		<?php if ( 'open' === $monitor_state && $monitor_deadline ) : ?>
			<p class="call-deadline">
				<span class="call-deadline__label"><?php monitor_e( 'call_deadline' ); ?></span>
				<time datetime="<?php echo esc_attr( gmdate( 'Y-m-d', $monitor_deadline ) ); ?>">
					<?php echo esc_html( monitor_date_long( $monitor_deadline ) ); ?>
				</time>
			</p>
		<?php endif; ?>
	</div>

	<div class="wrap wrap--narrow">
		<div class="prose">
			<?php the_content(); ?>
		</div>

		<?php if ( 'open' === $monitor_state && $monitor_form ) : ?>
			<div class="call-form gf-skin" id="prijava">
				<?php
				if ( function_exists( 'gravity_form' ) ) {
					gravity_form( $monitor_form, false, false, false, null, true );
				} else {
					printf(
						'<p class="notice notice--error">%s</p>',
						esc_html__( 'Obrazac trenutno nije dostupan.', 'monitor' )
					);
				}
				?>
			</div>
		<?php else : ?>
			<p class="notice call-notice" role="status">
				<?php
				$monitor_custom = monitor_field( 'closed_notice', $monitor_id );
				if ( $monitor_custom ) {
					echo esc_html( $monitor_custom );
				} else {
					monitor_e( 'expired' === $monitor_state ? 'call_expired' : 'call_closed' );
				}
				?>
			</p>
		<?php endif; ?>
	</div>

	<?php
endwhile;

get_footer();
