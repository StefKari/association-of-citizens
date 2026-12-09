<?php
/**
 * Template Name: Kontakt / Contact
 *
 * @package Monitor
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	$monitor_eyebrow = monitor_field( 'eyebrow', get_the_ID() );
	$monitor_lead    = monitor_field( 'lead', get_the_ID() );
	$monitor_address = monitor_option( 'address' );
	$monitor_state   = monitor_contact_state();
	?>

	<section class="section">
		<div class="wrap contact">
			<div>
				<?php if ( $monitor_eyebrow ) : ?>
					<p class="eyebrow eyebrow--rule"><?php echo esc_html( $monitor_eyebrow ); ?></p>
				<?php endif; ?>
				<h1 class="display display--page" style="margin-top:1rem"><?php the_title(); ?></h1>
				<?php if ( $monitor_lead ) : ?>
					<p class="lead"><?php echo esc_html( $monitor_lead ); ?></p>
				<?php endif; ?>
				<?php if ( $monitor_address ) : ?>
					<p class="place"><?php monitor_pin_icon(); ?><span><?php echo esc_html( $monitor_address ); ?></span></p>
				<?php endif; ?>
			</div>

			<div class="contact-form gf-skin">
				<?php
				$monitor_gf = (int) monitor_option( 'contact_form_id' );
				if ( $monitor_gf && function_exists( 'gravity_form' ) ) :
					// Gravity Forms keeps the entries, so a message is no longer
					// lost if the mail does not go out.
					gravity_form( $monitor_gf, false, false, false, null, true );
				else :
					// Fallback while no form is chosen: the theme's own, which
					// mails and stores nothing.
					if ( 'sent' === $monitor_state['status'] ) :
						?>
						<p class="notice" role="status"><?php monitor_e( 'sent_ok' ); ?></p>
						<?php
					elseif ( $monitor_state['error'] ) :
						?>
						<p class="notice notice--error" role="alert"><?php echo esc_html( $monitor_state['error'] ); ?></p>
						<?php
					endif;
					?>
					<form class="form" method="post" action="<?php echo esc_url( get_permalink() . '#kontakt-forma' ); ?>" id="kontakt-forma">
						<?php wp_nonce_field( 'monitor_contact', 'monitor_contact_nonce' ); ?>
						<input type="hidden" name="monitor_contact_submit" value="1">
						<p style="position:absolute;left:-9999px" aria-hidden="true">
							<label for="monitor-website">Website</label>
							<input type="text" id="monitor-website" name="monitor_website" tabindex="-1" autocomplete="off">
						</p>

						<div class="form__row">
							<p class="field">
								<label for="monitor-name"><?php monitor_e( 'name' ); ?></label>
								<input type="text" id="monitor-name" name="monitor_name" required
								       value="<?php echo esc_attr( $monitor_state['values']['name'] ); ?>">
							</p>
							<p class="field">
								<label for="monitor-email"><?php monitor_e( 'email' ); ?></label>
								<input type="email" id="monitor-email" name="monitor_email" required
								       value="<?php echo esc_attr( $monitor_state['values']['email'] ); ?>">
							</p>
						</div>

						<p class="field">
							<label for="monitor-message"><?php monitor_e( 'message' ); ?></label>
							<textarea id="monitor-message" name="monitor_message" required><?php echo esc_textarea( $monitor_state['values']['message'] ); ?></textarea>
						</p>

						<p><button class="btn" type="submit"><?php monitor_e( 'send' ); ?></button></p>
					</form>
					<?php
				endif;
				?>
			</div>
		</div>
	</section>

	<?php
	$monitor_extra = trim( wp_strip_all_tags( get_the_content() ) );
	if ( $monitor_extra ) :
		?>
		<section class="section">
			<div class="wrap wrap--narrow prose"><?php the_content(); ?></div>
		</section>
		<?php
	endif;

endwhile;

get_footer();
