<?php
/**
 * Contact form handling for the contact page template.
 *
 * Kept in the theme rather than a form plugin: the design has exactly one
 * form with three fields, and a plugin would add scripts to every page.
 *
 * @package Monitor
 */

defined( 'ABSPATH' ) || exit;

/**
 * Submission state for the current request.
 *
 * @return array{status:string,error:string,values:array{name:string,email:string,message:string}}
 */
function monitor_contact_state() {
	static $state = null;

	if ( null !== $state ) {
		return $state;
	}

	$state = array(
		'status' => '',
		'error'  => '',
		'values' => array(
			'name'    => '',
			'email'   => '',
			'message' => '',
		),
	);

	if ( empty( $_POST['monitor_contact_submit'] ) ) {
		return $state;
	}

	if ( ! isset( $_POST['monitor_contact_nonce'] )
		|| ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['monitor_contact_nonce'] ) ), 'monitor_contact' ) ) {
		$state['error'] = monitor_t( 'sent_fail' );
		return $state;
	}

	// Honeypot: real people leave it empty.
	if ( ! empty( $_POST['monitor_website'] ) ) {
		$state['status'] = 'sent';
		return $state;
	}

	$name    = isset( $_POST['monitor_name'] ) ? sanitize_text_field( wp_unslash( $_POST['monitor_name'] ) ) : '';
	$email   = isset( $_POST['monitor_email'] ) ? sanitize_email( wp_unslash( $_POST['monitor_email'] ) ) : '';
	$message = isset( $_POST['monitor_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['monitor_message'] ) ) : '';

	$state['values'] = array(
		'name'    => $name,
		'email'   => $email,
		'message' => $message,
	);

	if ( '' === $name || '' === $email || '' === $message ) {
		$state['error'] = monitor_t( 'fill_required' );
		return $state;
	}

	if ( ! is_email( $email ) ) {
		$state['error'] = monitor_t( 'bad_email' );
		return $state;
	}

	$to = monitor_field( 'send_to', get_the_ID() );
	if ( ! $to ) {
		$to = monitor_option( 'email' );
	}
	if ( ! $to ) {
		$to = get_option( 'admin_email' );
	}

	$subject = sprintf(
		/* translators: %s: sender name. */
		'sr' === monitor_lang() ? 'Poruka sa sajta — %s' : 'Website message — %s',
		$name
	);

	$body = sprintf(
		"%s: %s\n%s: %s\n\n%s\n",
		monitor_t( 'name' ),
		$name,
		monitor_t( 'email' ),
		$email,
		$message
	);

	$headers = array(
		'Content-Type: text/plain; charset=UTF-8',
		sprintf( 'Reply-To: %s <%s>', $name, $email ),
	);

	$sent = wp_mail( $to, $subject, $body, $headers );

	if ( $sent ) {
		$state['status'] = 'sent';
		$state['values'] = array(
			'name'    => '',
			'email'   => '',
			'message' => '',
		);
	} else {
		$state['error'] = monitor_t( 'sent_fail' );
	}

	return $state;
}
