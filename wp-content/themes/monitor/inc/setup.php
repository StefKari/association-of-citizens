<?php
/**
 * Theme supports, menus and image sizes.
 *
 * @package Monitor
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers theme features.
 */
function monitor_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 76,
			'width'       => 300,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support( 'responsive-embeds' );
	add_theme_support(
		'html5',
		array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);

	register_nav_menus(
		array(
			'primary' => __( 'Glavni meni', 'monitor' ),
			'footer'  => __( 'Meni u podnožju', 'monitor' ),
		)
	);

	// Sizes chosen to match the design's aspect ratios, so the browser never
	// downloads a full-size image for a 72px thumbnail.
	add_image_size( 'monitor-thumb', 220, 220, true );   // Sidebar list.
	add_image_size( 'monitor-card', 640, 427, true );    // 3:2 card.
	add_image_size( 'monitor-hero', 1280, 800, true );   // 16:10 hero.
	add_image_size( 'monitor-wide', 1600, 0, false );    // Single article body.
}
add_action( 'after_setup_theme', 'monitor_setup' );

/**
 * Limits the excerpt to a length that fits the card design.
 *
 * @param int $length Incoming length.
 * @return int
 */
function monitor_excerpt_length( $length ) {
	return is_front_page() ? 38 : 26;
}
add_filter( 'excerpt_length', 'monitor_excerpt_length' );

/**
 * Replaces the excerpt ellipsis with a typographic one.
 *
 * @return string
 */
function monitor_excerpt_more() {
	return '…';
}
add_filter( 'excerpt_more', 'monitor_excerpt_more' );

/**
 * Serbian and English month names for the uppercase date label in the design.
 * WordPress' own locale data is not loaded for both languages at once, so the
 * theme formats dates itself from the current Polylang language.
 *
 * @param int|WP_Post|null $post Post to read the date from.
 * @return string
 */
function monitor_date_label( $post = null ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return '';
	}

	$months = array(
		'sr' => array( 'JANUAR', 'FEBRUAR', 'MART', 'APRIL', 'MAJ', 'JUN', 'JUL', 'AVGUST', 'SEPTEMBAR', 'OKTOBAR', 'NOVEMBAR', 'DECEMBAR' ),
		'en' => array( 'JANUARY', 'FEBRUARY', 'MARCH', 'APRIL', 'MAY', 'JUNE', 'JULY', 'AUGUST', 'SEPTEMBER', 'OCTOBER', 'NOVEMBER', 'DECEMBER' ),
	);

	$lang  = monitor_lang();
	$list  = isset( $months[ $lang ] ) ? $months[ $lang ] : $months['sr'];
	$day   = (int) get_the_date( 'j', $post );
	$month = $list[ (int) get_the_date( 'n', $post ) - 1 ];
	$year  = get_the_date( 'Y', $post );

	return 'sr' === $lang
		? sprintf( '%d. %s %s.', $day, $month, $year )
		: sprintf( '%s %d, %s', $month, $day, $year );
}

/**
 * Disables comments site-wide; the design has no comment UI.
 */
function monitor_close_comments( $open, $post_id ) {
	return false;
}
add_filter( 'comments_open', 'monitor_close_comments', 20, 2 );
add_filter( 'pings_open', 'monitor_close_comments', 20, 2 );

/**
 * Gallery links point at the attachment page by default. Those pages hold no
 * content and this theme redirects them to the parent article, so a reader
 * clicking a gallery image would bounce back to where they already were.
 * Point the link at the image file instead, and give it an accessible name.
 *
 * @param string $html Anchor markup.
 * @param int    $id   Attachment id.
 * @return string
 */
function monitor_attachment_link( $html, $id ) {
	$url = wp_get_attachment_url( $id );
	if ( $url ) {
		$html = preg_replace(
			'#(<a\s[^>]*href=)([\'"])[^\'"]*\2#i',
			'$1$2' . esc_url( $url ) . '$2',
			$html,
			1
		);
	}

	if ( false === stripos( $html, 'aria-label' ) ) {
		$label = get_the_title( $id );
		if ( ! $label ) {
			$label = 'sr' === monitor_lang() ? 'Uvećaj fotografiju' : 'Enlarge photo';
		}
		$html = preg_replace(
			'#<a\s#i',
			'<a aria-label="' . esc_attr( $label ) . '" ',
			$html,
			1
		);
	}

	return $html;
}
add_filter( 'wp_get_attachment_link', 'monitor_attachment_link', 10, 2 );
