<?php
/**
 * Permanent redirects from the old URL scheme to the new one.
 *
 * The site used to publish posts at /%year%/%monthnum%/%day%/%postname%/.
 * The new structure is /vesti/%postname%/, so every indexed article URL
 * changes and has to be answered with a 301 rather than a 404.
 *
 * @package Monitor
 */

defined( 'ABSPATH' ) || exit;

/**
 * The permalink structure this theme expects.
 */
const MONITOR_PERMALINK_STRUCTURE = '/vesti/%postname%/';

/**
 * Matches the old dated post URL, with an optional language prefix.
 *
 * @param string $path Request path, without leading or trailing slash.
 * @return array{lang:string,slug:string}|null
 */
function monitor_parse_legacy_path( $path ) {
	$pattern = '#^(?:(?P<lang>[a-z]{2})/)?(?P<y>\d{4})/(?P<m>\d{1,2})/(?P<d>\d{1,2})/(?P<slug>[^/]+)/?$#i';
	if ( ! preg_match( $pattern, $path, $m ) ) {
		return null;
	}
	return array(
		'lang' => isset( $m['lang'] ) ? $m['lang'] : '',
		'slug' => urldecode( $m['slug'] ),
	);
}

/**
 * Sends a 301 for legacy article and date-archive URLs.
 */
function monitor_redirect_legacy() {
	if ( is_admin() || wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		return;
	}

	// Only step in when WordPress could not resolve the request itself.
	if ( ! is_404() && ! is_date() ) {
		return;
	}

	$path = isset( $_SERVER['REQUEST_URI'] ) ? wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH ) : '';
	$path = trim( (string) $path, '/' );

	// Strip the WordPress subdirectory, if the install ever lives in one.
	$home_path = trim( (string) wp_parse_url( home_url(), PHP_URL_PATH ), '/' );
	if ( $home_path && 0 === strpos( $path, $home_path . '/' ) ) {
		$path = substr( $path, strlen( $home_path ) + 1 );
	}

	$legacy = monitor_parse_legacy_path( $path );

	if ( $legacy ) {
		$post = monitor_find_post_by_slug( $legacy['slug'] );
		if ( $post ) {
			wp_safe_redirect( get_permalink( $post ), 301, 'Monitor legacy permalink' );
			exit;
		}
	}

	// A bare date archive has no equivalent in the new structure.
	if ( is_date() || preg_match( '#^(?:[a-z]{2}/)?\d{4}(/\d{1,2}){0,2}/?$#i', $path ) ) {
		wp_safe_redirect( monitor_news_url(), 301, 'Monitor date archive' );
		exit;
	}

	// Renamed pages. WordPress' own wp_old_slug_redirect() reads the "name"
	// query var, which a page request never sets, so pages are handled here.
	monitor_redirect_old_slug( $path );
}

/**
 * Sends a 301 when the last path segment matches a slug a post or page used
 * to have.
 *
 * @param string $path Request path, without leading or trailing slash.
 * @return void
 */
function monitor_redirect_old_slug( $path ) {
	global $wpdb;

	$segments = array_filter( explode( '/', $path ) );
	if ( ! $segments ) {
		return;
	}
	$slug = urldecode( (string) end( $segments ) );
	if ( '' === $slug ) {
		return;
	}

	$id = (int) $wpdb->get_var(
		$wpdb->prepare(
			"SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_wp_old_slug' AND meta_value = %s LIMIT 1",
			$slug
		)
	);
	if ( ! $id || 'publish' !== get_post_status( $id ) ) {
		return;
	}

	$target = get_permalink( $id );
	if ( $target ) {
		wp_safe_redirect( $target, 301, 'Monitor renamed slug' );
		exit;
	}
}
add_action( 'template_redirect', 'monitor_redirect_legacy', 1 );

/**
 * Finds a published post by slug, in any language.
 *
 * @param string $slug Post slug.
 * @return WP_Post|null
 */
function monitor_find_post_by_slug( $slug ) {
	$posts = get_posts(
		array(
			'name'             => $slug,
			'post_type'        => array( 'post', 'page' ),
			'post_status'      => 'publish',
			'numberposts'      => 1,
			'lang'             => '',
			'suppress_filters' => false,
		)
	);
	return $posts ? $posts[0] : null;
}

/**
 * Attachment pages carry no content of their own; send them to the article.
 */
function monitor_redirect_attachments() {
	if ( ! is_attachment() ) {
		return;
	}
	$post = get_post();
	if ( $post && $post->post_parent ) {
		wp_safe_redirect( get_permalink( $post->post_parent ), 301, 'Monitor attachment' );
		exit;
	}
	wp_safe_redirect( home_url( '/' ), 301, 'Monitor attachment' );
	exit;
}
add_action( 'template_redirect', 'monitor_redirect_attachments', 1 );

/**
 * Applies the theme's permalink structure once, on activation, and flushes
 * the rewrite rules so /vesti/<slug>/ resolves immediately.
 */
function monitor_set_permalinks() {
	if ( get_option( 'permalink_structure' ) !== MONITOR_PERMALINK_STRUCTURE ) {
		update_option( 'permalink_structure', MONITOR_PERMALINK_STRUCTURE );
	}
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'monitor_set_permalinks' );

/**
 * Leaves XML endpoints alone.
 *
 * The permalink structure ends in a slash, so WordPress' canonical redirect
 * sends /sitemap_index.xml to /sitemap_index.xml/. The sitemap answers either
 * way, but search engines then follow a pointless 301 on every fetch.
 *
 * @param string|false $redirect  Proposed URL.
 * @param string       $requested Requested URL.
 * @return string|false
 */
function monitor_no_canonical_for_xml( $redirect, $requested ) {
	if ( preg_match( '#\.xml(\?|$)#i', (string) $requested ) ) {
		return false;
	}
	return $redirect;
}
add_filter( 'redirect_canonical', 'monitor_no_canonical_for_xml', 10, 2 );
