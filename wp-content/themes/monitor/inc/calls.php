<?php
/**
 * Open calls for applications.
 *
 * The association runs trainings in bursts: a call opens, runs for a few
 * weeks, then closes until the next programme. Rather than publishing and
 * unpublishing a page each time, a call page carries its own state, and
 * nothing about it reaches the front of the site until that state says open.
 *
 * @package Monitor
 */

defined( 'ABSPATH' ) || exit;

const MONITOR_CALL_TEMPLATE = 'templates/page-prijava.php';
const MONITOR_CALL_CACHE    = 'monitor_open_call_';

/**
 * State of a call page: open, closed, or past its deadline.
 *
 * A deadline that has passed closes the call on its own, so a forgotten
 * switch cannot leave a form collecting applications after the fact.
 *
 * @param int $post_id Page ID.
 * @return string One of 'open', 'closed', 'expired'.
 */
function monitor_call_state( $post_id ) {
	if ( 'open' !== monitor_field( 'call_status', $post_id ) ) {
		return 'closed';
	}

	$deadline = monitor_call_deadline( $post_id );
	if ( $deadline && $deadline < current_time( 'timestamp' ) ) {
		return 'expired';
	}

	return 'open';
}

/**
 * Deadline of a call as a timestamp, taken to the end of that day.
 *
 * @param int $post_id Page ID.
 * @return int Timestamp, or 0 when no deadline is set.
 */
function monitor_call_deadline( $post_id ) {
	$raw = monitor_field( 'deadline', $post_id );
	if ( ! $raw ) {
		return 0;
	}

	// ACF stores a date picker as Ymd. Build it in the site's own timezone:
	// a deadline built in the server's zone and printed back in the site's can
	// land a day late, which on a deadline is not a rounding error.
	$date = DateTime::createFromFormat( 'Ymd', $raw, wp_timezone() );
	if ( ! $date ) {
		return 0;
	}
	$date->setTime( 23, 59, 59 );

	return $date->getTimestamp();
}

/**
 * The open call in the current language, if there is one.
 *
 * Returns 0 whenever no page is open, which is what keeps the announcement
 * and every other trace of a call off the site between programmes.
 *
 * @return int Page ID, or 0.
 */
function monitor_open_call() {
	$lang   = monitor_lang();
	$cached = get_transient( MONITOR_CALL_CACHE . $lang );
	if ( false !== $cached ) {
		return (int) $cached;
	}

	$pages = get_posts(
		array(
			'post_type'        => 'page',
			'post_status'      => 'publish',
			'numberposts'      => 20,
			'meta_key'         => '_wp_page_template',
			'meta_value'       => MONITOR_CALL_TEMPLATE,
			'lang'             => $lang,
			'fields'           => 'ids',
			'suppress_filters' => false,
		)
	);

	$open = 0;
	foreach ( $pages as $id ) {
		if ( 'open' === monitor_call_state( $id ) ) {
			$open = $id;
			break;
		}
	}

	set_transient( MONITOR_CALL_CACHE . $lang, $open, HOUR_IN_SECONDS );

	return $open;
}

/**
 * Drops the cached lookup whenever a page is saved.
 *
 * @param int $post_id Saved post.
 */
function monitor_clear_call_cache( $post_id ) {
	if ( 'page' !== get_post_type( $post_id ) ) {
		return;
	}
	foreach ( array( 'sr', 'en' ) as $lang ) {
		delete_transient( MONITOR_CALL_CACHE . $lang );
	}
}
add_action( 'save_post', 'monitor_clear_call_cache' );
add_action( 'trashed_post', 'monitor_clear_call_cache' );

/**
 * Slim announcement below the header, shown only while a call is open.
 */
function monitor_call_announcement() {
	$id = monitor_open_call();
	if ( ! $id || is_page( $id ) ) {
		return;
	}
	if ( ! monitor_field( 'announce', $id ) ) {
		return;
	}

	$summary  = monitor_field( 'summary', $id );
	$deadline = monitor_call_deadline( $id );
	?>
	<aside class="call-bar">
		<div class="wrap call-bar__inner">
			<p class="call-bar__text">
				<span class="call-bar__flag"><?php monitor_e( 'call_open' ); ?></span>
				<?php echo esc_html( $summary ? $summary : get_the_title( $id ) ); ?>
				<?php if ( $deadline ) : ?>
					<span class="call-bar__deadline">
						<?php
						printf(
							/* translators: %s: formatted deadline date. */
							esc_html( monitor_t( 'call_until' ) ),
							esc_html( monitor_date_long( $deadline ) )
						);
						?>
					</span>
				<?php endif; ?>
			</p>
			<a class="call-bar__link" href="<?php echo esc_url( get_permalink( $id ) ); ?>">
				<?php monitor_e( 'call_apply' ); ?>
			</a>
		</div>
	</aside>
	<?php
}

/**
 * Whether the page being rendered is a call that is not open.
 *
 * @return bool
 */
function monitor_call_is_hidden() {
	return is_page_template( MONITOR_CALL_TEMPLATE ) && 'open' !== monitor_call_state( get_the_ID() );
}

/**
 * Keeps a call page out of search results unless it is open.
 *
 * A page for a programme that has ended, or one still being prepared, has no
 * business ranking for anything. Rank Math owns the robots tag while it is
 * active, so it is filtered there; wp_robots covers the case where it is not.
 *
 * @param array $robots Robots directives.
 * @return array
 */
function monitor_call_robots( $robots ) {
	if ( monitor_call_is_hidden() ) {
		unset( $robots['index'] );
		$robots['noindex'] = true;
		$robots['follow']  = true;
	}
	return $robots;
}
add_filter( 'wp_robots', 'monitor_call_robots' );

/**
 * The same, in the shape Rank Math passes around.
 *
 * @param array $robots Robots directives.
 * @return array
 */
function monitor_call_robots_rank_math( $robots ) {
	if ( monitor_call_is_hidden() ) {
		unset( $robots['index'] );
		$robots['noindex'] = 'noindex';
	}
	return $robots;
}
add_filter( 'rank_math/frontend/robots', 'monitor_call_robots_rank_math' );

/**
 * Keeps a call that is not open out of the sitemap as well.
 *
 * @param bool $include Whether to include the post.
 * @param int  $post_id Post being considered.
 * @return bool
 */
function monitor_call_sitemap( $include, $post_id ) {
	if ( MONITOR_CALL_TEMPLATE === get_post_meta( $post_id, '_wp_page_template', true )
		&& 'open' !== monitor_call_state( $post_id ) ) {
		return false;
	}
	return $include;
}
add_filter( 'rank_math/sitemap/entry', 'monitor_call_sitemap_entry', 10, 3 );

/**
 * Adapts the sitemap check to Rank Math's three-argument filter.
 *
 * @param array  $url    Sitemap entry.
 * @param string $type   Entry type.
 * @param object $object Post object.
 * @return array|false
 */
function monitor_call_sitemap_entry( $url, $type, $object ) {
	if ( 'post' === $type && isset( $object->ID ) && ! monitor_call_sitemap( true, $object->ID ) ) {
		return false;
	}
	return $url;
}
