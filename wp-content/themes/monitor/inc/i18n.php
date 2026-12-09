<?php
/**
 * Language helpers and interface microcopy.
 *
 * Editable content comes from ACF. The few fixed interface labels live here,
 * keyed by language, so the theme needs no compiled .mo files.
 *
 * @package Monitor
 */

defined( 'ABSPATH' ) || exit;

/**
 * Current language code, via Polylang when available.
 *
 * @return string Two-letter code, 'sr' or 'en'.
 */
function monitor_lang() {
	if ( function_exists( 'pll_current_language' ) ) {
		$lang = pll_current_language( 'slug' );
		if ( $lang ) {
			return $lang;
		}
	}
	if ( function_exists( 'pll_default_language' ) ) {
		$lang = pll_default_language( 'slug' );
		if ( $lang ) {
			return $lang;
		}
	}
	return 'sr';
}

/**
 * Returns an interface string in the current language.
 *
 * @param string $key String key.
 * @return string
 */
function monitor_t( $key ) {
	static $strings = array(
		'latest'          => array( 'sr' => 'Najnovije',            'en' => 'Latest' ),
		'news'            => array( 'sr' => 'Aktivnosti',           'en' => 'Activities' ),
		'news_intro'      => array( 'sr' => 'Sastanci, konsultacije i aktivnosti u lokalnim zajednicama.', 'en' => 'Meetings, consultations and activities in local communities.' ),
		'all_news'        => array( 'sr' => 'Sve aktivnosti',        'en' => 'All activities' ),
		'back_to_news'    => array( 'sr' => 'Sve aktivnosti',        'en' => 'All activities' ),
		'read_article'    => array( 'sr' => 'Pročitaj više',         'en' => 'Read more' ),
		'mission'         => array( 'sr' => 'Misija',                'en' => 'Mission' ),
		'more_about_us'   => array( 'sr' => 'Više o nama',           'en' => 'More about us' ),
		'related'         => array( 'sr' => 'Povezane aktivnosti',   'en' => 'Related activities' ),
		'pages'           => array( 'sr' => 'Stranice',              'en' => 'Pages' ),
		'headquarters'    => array( 'sr' => 'Sedište',               'en' => 'Headquarters' ),
		'rights'          => array( 'sr' => 'Sva prava zadržana.',   'en' => 'All rights reserved.' ),
		'call_open'       => array( 'sr' => 'Otvoren poziv',          'en' => 'Open call' ),
		'call_until'      => array( 'sr' => 'Prijave do %s',          'en' => 'Applications until %s' ),
		'call_apply'      => array( 'sr' => 'Prijavi se',             'en' => 'Apply' ),
		'call_closed'     => array( 'sr' => 'Prijave trenutno nisu otvorene.', 'en' => 'Applications are not open at the moment.' ),
		'call_expired'    => array( 'sr' => 'Rok za prijavu je istekao.',      'en' => 'The deadline for applications has passed.' ),
		'call_deadline'   => array( 'sr' => 'Rok za prijavu',         'en' => 'Application deadline' ),
		'skip'            => array( 'sr' => 'Pređi na sadržaj',      'en' => 'Skip to content' ),
		'menu'            => array( 'sr' => 'Meni',                  'en' => 'Menu' ),
		'search'          => array( 'sr' => 'Pretraga',              'en' => 'Search' ),
		'search_results'  => array( 'sr' => 'Rezultati pretrage',    'en' => 'Search results' ),
		'nothing_found'   => array( 'sr' => 'Ništa nije pronađeno.', 'en' => 'Nothing found.' ),
		'not_found_title' => array( 'sr' => 'Stranica nije pronađena', 'en' => 'Page not found' ),
		'not_found_text'  => array( 'sr' => 'Tražena stranica ne postoji ili je premeštena.', 'en' => 'The page you asked for does not exist or has moved.' ),
		'go_home'         => array( 'sr' => 'Na početnu',            'en' => 'Back home' ),
		'name'            => array( 'sr' => 'Ime i prezime',         'en' => 'Full name' ),
		'email'           => array( 'sr' => 'E-mail adresa',         'en' => 'Email address' ),
		'message'         => array( 'sr' => 'Poruka',                'en' => 'Message' ),
		'send'            => array( 'sr' => 'Pošalji poruku',        'en' => 'Send message' ),
		'sent_ok'         => array( 'sr' => 'Hvala, poruka je poslata.', 'en' => 'Thank you, your message has been sent.' ),
		'sent_fail'       => array( 'sr' => 'Poruka nije poslata. Pokušajte ponovo.', 'en' => 'The message could not be sent. Please try again.' ),
		'fill_required'   => array( 'sr' => 'Popunite sva obavezna polja.', 'en' => 'Please fill in all required fields.' ),
		'bad_email'       => array( 'sr' => 'Unesite ispravnu e-mail adresu.', 'en' => 'Please enter a valid email address.' ),
	);

	$lang = monitor_lang();

	if ( ! isset( $strings[ $key ] ) ) {
		return $key;
	}
	return isset( $strings[ $key ][ $lang ] ) ? $strings[ $key ][ $lang ] : $strings[ $key ]['sr'];
}

/**
 * Echoes an interface string, escaped.
 *
 * @param string $key String key.
 */
function monitor_e( $key ) {
	echo esc_html( monitor_t( $key ) );
}

/**
 * Permalink of a page by its template, in the current language.
 *
 * @param string $template Template file name, e.g. 'templates/page-kontakt.php'.
 * @return string URL, empty when the page does not exist.
 */
function monitor_page_url( $template ) {
	$pages = get_posts(
		array(
			'post_type'   => 'page',
			'numberposts' => 1,
			'meta_key'    => '_wp_page_template',
			'meta_value'  => $template,
			'lang'        => monitor_lang(),
			'fields'      => 'ids',
		)
	);
	return $pages ? get_permalink( $pages[0] ) : '';
}

/**
 * A date written out long, in the case Serbian needs.
 *
 * date_i18n() gives the nominative month ("30. decembar"), but these dates
 * are always read after a preposition — "do 30. decembra", "rok je 30.
 * decembra" — which takes the genitive. English is unaffected.
 *
 * @param int $timestamp Date to format.
 * @return string
 */
function monitor_date_long( $timestamp ) {
	if ( 'sr' !== monitor_lang() ) {
		return date_i18n( 'j F Y', $timestamp );
	}

	$months = array(
		1  => 'januara',
		2  => 'februara',
		3  => 'marta',
		4  => 'aprila',
		5  => 'maja',
		6  => 'juna',
		7  => 'jula',
		8  => 'avgusta',
		9  => 'septembra',
		10 => 'oktobra',
		11 => 'novembra',
		12 => 'decembra',
	);

	return sprintf(
		'%d. %s %d.',
		(int) wp_date( 'j', $timestamp ),
		$months[ (int) wp_date( 'n', $timestamp ) ],
		(int) wp_date( 'Y', $timestamp )
	);
}

/**
 * ID of the privacy policy page in the current language.
 *
 * WordPress stores one page in wp_page_for_privacy_policy; Polylang holds its
 * translations. Returns 0 when there is no published page to point at.
 *
 * @return int
 */
function monitor_privacy_page_id() {
	$id = (int) get_option( 'wp_page_for_privacy_policy' );
	if ( ! $id ) {
		return 0;
	}
	if ( function_exists( 'pll_get_post' ) ) {
		$translated = (int) pll_get_post( $id, monitor_lang() );
		if ( $translated ) {
			$id = $translated;
		}
	}
	return 'publish' === get_post_status( $id ) ? $id : 0;
}

/**
 * URL of the news archive in the current language.
 *
 * @return string
 */
function monitor_news_url() {
	// pll_home_url() is explicit about the language. home_url() is filtered by
	// Polylang too, but not reliably inside a custom rewrite's request, where
	// it can hand back the default language's root.
	if ( function_exists( 'pll_home_url' ) ) {
		return trailingslashit( pll_home_url() ) . 'vesti/';
	}
	return home_url( user_trailingslashit( 'vesti' ) );
}
