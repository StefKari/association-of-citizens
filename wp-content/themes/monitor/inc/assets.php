<?php
/**
 * Front-end assets and performance housekeeping.
 *
 * @package Monitor
 */

defined( 'ABSPATH' ) || exit;

/**
 * Enqueues the stylesheet and the small navigation script.
 */
function monitor_assets() {
	// main.css is the source; main.min.css is what ships. Define SCRIPT_DEBUG
	// to work against the readable file.
	$min      = ! ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG );
	$css_name = $min && file_exists( MONITOR_DIR . '/assets/css/main.min.css' ) ? 'main.min.css' : 'main.css';
	$css      = MONITOR_DIR . '/assets/css/' . $css_name;
	$js       = MONITOR_DIR . '/assets/js/main.js';

	wp_enqueue_style(
		'monitor',
		MONITOR_URI . '/assets/css/' . $css_name,
		array(),
		file_exists( $css ) ? (string) filemtime( $css ) : MONITOR_VERSION
	);

	wp_enqueue_script(
		'monitor',
		MONITOR_URI . '/assets/js/main.js',
		array(),
		file_exists( $js ) ? (string) filemtime( $js ) : MONITOR_VERSION,
		array( 'strategy' => 'defer', 'in_footer' => true )
	);
}
add_action( 'wp_enqueue_scripts', 'monitor_assets' );

/**
 * Preloads the two font files needed for the first paint, so text does not
 * wait for the stylesheet to be parsed before the fetch starts.
 */
function monitor_preload_fonts() {
	// Serbian text draws from both subsets at once: the diacritics live in
	// latin-ext, everything else in latin. Preloading only one of the pair
	// leaves the other to be discovered after the stylesheet is parsed, which
	// delays the first full paint of the text.
	$fonts = array(
		'/assets/fonts/inter-tight-normal-latin.woff2',
		'/assets/fonts/inter-tight-normal-latin-ext.woff2',
		'/assets/fonts/fraunces-normal-latin.woff2',
		'/assets/fonts/fraunces-normal-latin-ext.woff2',
	);
	foreach ( $fonts as $font ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( MONITOR_URI . $font )
		);
	}
}
add_action( 'wp_head', 'monitor_preload_fonts', 1 );

/**
 * Removes front-end output the design never uses. Each of these costs a
 * request or inline bytes on every page.
 */
function monitor_trim_head() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
	remove_action( 'wp_head', 'rest_output_link_wp_head' );
	remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
}
add_action( 'init', 'monitor_trim_head' );

/**
 * Drops the block editor stylesheets on the front end: the theme is classic
 * and loads none of those rules.
 */
function monitor_dequeue_block_styles() {
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'wp-block-library-theme' );
	wp_dequeue_style( 'global-styles' );
	wp_dequeue_style( 'classic-theme-styles' );
}
add_action( 'wp_enqueue_scripts', 'monitor_dequeue_block_styles', 100 );

/**
 * Marks the first in-view image as high priority and leaves the rest lazy.
 * WordPress already lazy-loads, but it cannot know which image is the hero.
 *
 * @param array  $attr       Attributes.
 * @param object $attachment Attachment post.
 * @param string $size       Requested size.
 * @return array
 */
function monitor_image_priority( $attr, $attachment, $size ) {
	if ( 'monitor-hero' === $size ) {
		$attr['loading']       = 'eager';
		$attr['fetchpriority'] = 'high';
		$attr['decoding']      = 'async';
	}
	return $attr;
}
add_filter( 'wp_get_attachment_image_attributes', 'monitor_image_priority', 10, 3 );
