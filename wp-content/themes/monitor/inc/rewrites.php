<?php
/**
 * The /vesti/ archive route.
 *
 * Posts live at /vesti/<slug>/, which gives no archive at /vesti/ on its own.
 * The rules below add one, including the Polylang language prefix, without
 * relying on Polylang's internal rule groups.
 *
 * @package Monitor
 */

defined( 'ABSPATH' ) || exit;

/**
 * The archive base segment.
 */
const MONITOR_NEWS_BASE = 'vesti';

/**
 * Registers the archive rules, one set per non-default language plus the
 * unprefixed default.
 */
function monitor_news_rewrites() {
	$base = MONITOR_NEWS_BASE;

	// Default language: no prefix (Polylang is set to hide it).
	add_rewrite_rule( '^' . $base . '/?$', 'index.php?post_type=post&monitor_news=1', 'top' );
	add_rewrite_rule( '^' . $base . '/page/([0-9]{1,})/?$', 'index.php?post_type=post&monitor_news=1&paged=$matches[1]', 'top' );

	$default = function_exists( 'pll_default_language' ) ? pll_default_language( 'slug' ) : 'sr';

	foreach ( monitor_languages() as $lang ) {
		if ( $lang === $default ) {
			continue;
		}
		$prefix = preg_quote( $lang, '#' );
		add_rewrite_rule(
			'^' . $prefix . '/' . $base . '/?$',
			'index.php?post_type=post&monitor_news=1&lang=' . $lang,
			'top'
		);
		add_rewrite_rule(
			'^' . $prefix . '/' . $base . '/page/([0-9]{1,})/?$',
			'index.php?post_type=post&monitor_news=1&lang=' . $lang . '&paged=$matches[1]',
			'top'
		);
	}
}
add_action( 'init', 'monitor_news_rewrites' );

/**
 * Registers the marker so WordPress keeps it in the query.
 *
 * @param string[] $vars Query vars.
 * @return string[]
 */
function monitor_query_vars( $vars ) {
	$vars[] = 'monitor_news';
	return $vars;
}
add_filter( 'query_vars', 'monitor_query_vars' );

/**
 * True when the current request is the news archive.
 *
 * @return bool
 */
function monitor_is_news_archive() {
	return (bool) get_query_var( 'monitor_news' );
}

/**
 * Page size for the archive.
 *
 * @param WP_Query $query Main query.
 */
function monitor_news_query( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( ! $query->get( 'monitor_news' ) ) {
		return;
	}
	$query->set( 'posts_per_page', 12 );
	$query->set( 'ignore_sticky_posts', true );
}
add_action( 'pre_get_posts', 'monitor_news_query' );

/**
 * Forces the archive template.
 *
 * A query of nothing but post_type=post is what WordPress calls the blog
 * index, and with posts on the front page that makes is_front_page() true,
 * so front-page.php would win. The marker keeps the two apart.
 *
 * @param string $template Chosen template.
 * @return string
 */
function monitor_news_template( $template ) {
	if ( monitor_is_news_archive() ) {
		$index = locate_template( 'index.php' );
		if ( $index ) {
			return $index;
		}
	}
	return $template;
}
add_filter( 'template_include', 'monitor_news_template', 99 );
