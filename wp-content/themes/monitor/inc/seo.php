<?php
/**
 * SEO output: descriptions, canonical, social cards, structured data.
 *
 * Written into the theme rather than delegated to an SEO plugin, so the
 * markup stays small and matches what the templates actually render.
 *
 * @package Monitor
 */

defined( 'ABSPATH' ) || exit;

/**
 * True when a dedicated SEO plugin is handling the document head.
 *
 * The theme ships its own meta, social cards and JSON-LD so it works alone,
 * but Rank Math or Yoast output the same tags. Emitting both would give every
 * page two titles, two canonicals and two schema graphs, so the theme yields.
 *
 * @return bool
 */
function monitor_seo_plugin_active() {
	return defined( 'RANK_MATH_VERSION' ) || defined( 'WPSEO_VERSION' );
}

/**
 * A plain-text description for the current view, capped for search results.
 *
 * @return string
 */
function monitor_meta_description() {
	$text = '';

	if ( is_singular() ) {
		$post = get_post();
		$text = monitor_field( 'summary', $post->ID );
		if ( ! $text ) {
			$text = $post->post_excerpt ? $post->post_excerpt : $post->post_content;
		}
	} elseif ( is_category() || is_tax() ) {
		$text = term_description();
	} elseif ( is_home() || is_front_page() ) {
		$text = monitor_option( 'mission_text', get_bloginfo( 'description' ) );
	}

	if ( ! $text ) {
		$text = get_bloginfo( 'description' );
	}

	$text = wp_strip_all_tags( strip_shortcodes( $text ) );
	$text = trim( preg_replace( '/\s+/u', ' ', $text ) );

	// Google truncates around 160 characters; cut on a word boundary.
	if ( mb_strlen( $text ) > 160 ) {
		$text = mb_substr( $text, 0, 157 );
		$cut  = mb_strrpos( $text, ' ' );
		if ( $cut ) {
			$text = mb_substr( $text, 0, $cut );
		}
		$text .= '…';
	}

	return $text;
}

/**
 * The canonical URL of the current view.
 *
 * @return string
 */
function monitor_canonical() {
	if ( is_singular() ) {
		return get_permalink();
	}
	if ( is_front_page() ) {
		return home_url( '/' );
	}
	if ( is_category() || is_tax() ) {
		$term = get_queried_object();
		$link = $term ? get_term_link( $term ) : '';
		return is_wp_error( $link ) ? '' : $link;
	}
	if ( is_search() ) {
		return get_search_link();
	}
	return home_url( add_query_arg( array(), $GLOBALS['wp']->request ? '/' . $GLOBALS['wp']->request . '/' : '/' ) );
}

/**
 * The image used for social previews.
 *
 * @return array{url:string,width:int,height:int}|null
 */
function monitor_share_image() {
	$id = 0;

	if ( is_singular() && has_post_thumbnail() ) {
		$id = get_post_thumbnail_id();
	}
	if ( ! $id ) {
		$id = (int) monitor_option( 'default_share_image', 0 );
	}
	if ( ! $id ) {
		return null;
	}

	$src = wp_get_attachment_image_src( $id, 'monitor-hero' );
	if ( ! $src ) {
		return null;
	}

	return array(
		'url'    => $src[0],
		'width'  => (int) $src[1],
		'height' => (int) $src[2],
	);
}

/**
 * Prints description, canonical and social-card tags.
 */
function monitor_head_meta() {
	if ( monitor_seo_plugin_active() ) {
		return;
	}

	$description = monitor_meta_description();
	$canonical   = monitor_canonical();
	$image       = monitor_share_image();
	$locale      = 'sr' === monitor_lang() ? 'sr_RS' : 'en_US';

	if ( $description ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $description ) );
	}
	if ( $canonical ) {
		printf( '<link rel="canonical" href="%s">' . "\n", esc_url( $canonical ) );
	}

	// Thin or duplicated views should not compete in the index.
	if ( is_search() || is_paged() || is_404() ) {
		echo '<meta name="robots" content="noindex, follow">' . "\n";
	} else {
		echo '<meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1">' . "\n";
	}

	printf( '<meta property="og:site_name" content="%s">' . "\n", esc_attr( get_bloginfo( 'name' ) ) );
	printf( '<meta property="og:locale" content="%s">' . "\n", esc_attr( $locale ) );
	printf( '<meta property="og:type" content="%s">' . "\n", is_singular( 'post' ) ? 'article' : 'website' );
	printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( wp_get_document_title() ) );
	if ( $description ) {
		printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $description ) );
	}
	if ( $canonical ) {
		printf( '<meta property="og:url" content="%s">' . "\n", esc_url( $canonical ) );
	}
	if ( $image ) {
		printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $image['url'] ) );
		printf( '<meta property="og:image:width" content="%d">' . "\n", $image['width'] );
		printf( '<meta property="og:image:height" content="%d">' . "\n", $image['height'] );
	}

	printf( '<meta name="twitter:card" content="%s">' . "\n", $image ? 'summary_large_image' : 'summary' );

	if ( is_singular( 'post' ) ) {
		printf( '<meta property="article:published_time" content="%s">' . "\n", esc_attr( get_the_date( DATE_W3C ) ) );
		printf( '<meta property="article:modified_time" content="%s">' . "\n", esc_attr( get_the_modified_date( DATE_W3C ) ) );
	}
}
add_action( 'wp_head', 'monitor_head_meta', 2 );

/**
 * Prints JSON-LD: the organisation and site on the home page, the article and
 * its breadcrumb trail on a post.
 */
function monitor_structured_data() {

	$org_name = monitor_option( 'org_name', get_bloginfo( 'name' ) );
	$logo_id  = (int) get_theme_mod( 'custom_logo' );
	$logo     = $logo_id ? wp_get_attachment_image_url( $logo_id, 'full' ) : '';

	$organization = array(
		'@type' => 'NGO',
		'@id'   => home_url( '/#organization' ),
		'name'  => $org_name,
		'url'   => home_url( '/' ),
	);
	if ( $logo ) {
		$organization['logo'] = array(
			'@type' => 'ImageObject',
			'url'   => $logo,
		);
	}
	$address = monitor_option( 'address' );
	if ( $address ) {
		$organization['address'] = array(
			'@type'           => 'PostalAddress',
			'addressLocality' => $address,
			'addressCountry'  => 'RS',
		);
	}
	$email = monitor_option( 'email' );
	if ( $email ) {
		$organization['email'] = $email;
	}
	$social = monitor_option( 'social', array() );
	if ( ! empty( $social ) && is_array( $social ) ) {
		$urls = array();
		foreach ( $social as $item ) {
			if ( ! empty( $item['url'] ) ) {
				$urls[] = $item['url'];
			}
		}
		if ( $urls ) {
			$organization['sameAs'] = $urls;
		}
	}

	$graph = array( $organization );

	$graph[] = array(
		'@type'      => 'WebSite',
		'@id'        => home_url( '/#website' ),
		'url'        => home_url( '/' ),
		'name'       => get_bloginfo( 'name' ),
		'inLanguage' => monitor_lang(),
		'publisher'  => array( '@id' => home_url( '/#organization' ) ),
	);

	if ( is_singular( 'post' ) ) {
		$image   = monitor_share_image();
		$article = array(
			'@type'            => 'NewsArticle',
			'@id'              => get_permalink() . '#article',
			'headline'         => wp_strip_all_tags( get_the_title() ),
			'description'      => monitor_meta_description(),
			'datePublished'    => get_the_date( DATE_W3C ),
			'dateModified'     => get_the_modified_date( DATE_W3C ),
			'inLanguage'       => monitor_lang(),
			'mainEntityOfPage' => array( '@id' => get_permalink() ),
			'publisher'        => array( '@id' => home_url( '/#organization' ) ),
			'author'           => array( '@id' => home_url( '/#organization' ) ),
		);
		if ( $image ) {
			$article['image'] = array( $image['url'] );
		}
		$graph[] = $article;

		$graph[] = array(
			'@type'           => 'BreadcrumbList',
			'@id'             => get_permalink() . '#breadcrumb',
			'itemListElement' => array(
				array(
					'@type'    => 'ListItem',
					'position' => 1,
					'name'     => 'sr' === monitor_lang() ? 'Početna' : 'Home',
					'item'     => home_url( '/' ),
				),
				array(
					'@type'    => 'ListItem',
					'position' => 2,
					'name'     => monitor_t( 'news' ),
					'item'     => monitor_news_url(),
				),
				array(
					'@type'    => 'ListItem',
					'position' => 3,
					'name'     => wp_strip_all_tags( get_the_title() ),
				),
			),
		);
	}

	$data = array(
		'@context' => 'https://schema.org',
		'@graph'   => $graph,
	);

	printf(
		'<script type="application/ld+json">%s</script>' . "\n",
		wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE )
	);
}
add_action( 'wp_head', 'monitor_structured_data', 3 );

/**
 * hreflang alternates. Polylang prints its own set; this runs only when it is
 * inactive, so the pair never appears twice.
 */
function monitor_hreflang() {
	if ( function_exists( 'pll_the_languages' ) ) {
		return;
	}
	printf(
		'<link rel="alternate" hreflang="x-default" href="%s">' . "\n",
		esc_url( home_url( '/' ) )
	);
}
add_action( 'wp_head', 'monitor_hreflang', 4 );

/**
 * Cleans up the document title separator and tail.
 *
 * @param array $parts Title parts.
 * @return array
 */
function monitor_document_title( $parts ) {
	if ( monitor_seo_plugin_active() ) {
		return $parts;
	}
	if ( is_front_page() ) {
		$parts['title']   = get_bloginfo( 'name' );
		$parts['tagline'] = 'sr' === monitor_lang()
			? 'Udruženje građana, Novi Pazar'
			: 'Citizens’ association, Novi Pazar';
	}
	return $parts;
}
add_filter( 'document_title_parts', 'monitor_document_title' );

/**
 * Uses an en dash between title and site name, as the design's wordmark does.
 *
 * @return string
 */
function monitor_title_separator() {
	return '—';
}
add_filter( 'document_title_separator', 'monitor_title_separator' );

/* -------------------------------------------------------------------------
 * News archive, for an SEO plugin that does not know the route
 *
 * /vesti/ is a custom rewrite, not a WordPress archive object, so Rank Math
 * falls back to the home page's title, description and canonical. These
 * filters hand it the right values.
 * ---------------------------------------------------------------------- */

/**
 * Title for the news archive.
 *
 * @return string
 */
function monitor_news_seo_title() {
	$page  = (int) get_query_var( 'paged' );
	$title = sprintf( '%s — %s', monitor_t( 'news' ), get_bloginfo( 'name' ) );
	if ( $page > 1 ) {
		$title = sprintf(
			'%s — %s %d — %s',
			monitor_t( 'news' ),
			'sr' === monitor_lang() ? 'strana' : 'page',
			$page,
			get_bloginfo( 'name' )
		);
	}
	return $title;
}

/**
 * Applies the archive's own title, description and canonical.
 */
function monitor_news_seo_filters() {
	if ( ! function_exists( 'monitor_is_news_archive' ) ) {
		return;
	}

	add_filter(
		'rank_math/frontend/title',
		static function ( $title ) {
			return monitor_is_news_archive() ? monitor_news_seo_title() : $title;
		}
	);

	add_filter(
		'rank_math/frontend/description',
		static function ( $desc ) {
			return monitor_is_news_archive()
				? monitor_option( 'news_intro', monitor_t( 'news_intro' ) )
				: $desc;
		}
	);

	add_filter(
		'rank_math/frontend/canonical',
		static function ( $canonical ) {
			if ( ! monitor_is_news_archive() ) {
				return $canonical;
			}
			$page = (int) get_query_var( 'paged' );
			return $page > 1
				? trailingslashit( monitor_news_url() ) . 'page/' . $page . '/'
				: monitor_news_url();
		}
	);

	// Same values when no SEO plugin is installed.
	add_filter(
		'document_title_parts',
		static function ( $parts ) {
			if ( monitor_is_news_archive() ) {
				$parts['title'] = monitor_t( 'news' );
			}
			return $parts;
		},
		20
	);
}
add_action( 'wp', 'monitor_news_seo_filters' );

/**
 * Language-aware home page title and description.
 *
 * The site description stored in WordPress exists once, in Serbian, so the
 * English home page would otherwise advertise itself in Serbian.
 */
function monitor_home_seo_filters() {
	if ( ! is_front_page() ) {
		return;
	}
	if ( function_exists( 'monitor_is_news_archive' ) && monitor_is_news_archive() ) {
		return;
	}

	$tagline = 'sr' === monitor_lang()
		? 'Udruženje građana, Novi Pazar'
		: 'Citizens’ association, Novi Pazar';

	add_filter(
		'rank_math/frontend/title',
		static function ( $title ) use ( $tagline ) {
			return sprintf( '%s — %s', get_bloginfo( 'name' ), $tagline );
		}
	);

	add_filter(
		'rank_math/frontend/description',
		static function ( $desc ) {
			$mission = monitor_option( 'mission_text' );
			if ( ! $mission ) {
				return $desc;
			}
			$mission = trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( $mission ) ) );
			if ( mb_strlen( $mission ) > 158 ) {
				$mission = mb_substr( $mission, 0, 155 );
				$cut     = mb_strrpos( $mission, ' ' );
				if ( $cut ) {
					$mission = mb_substr( $mission, 0, $cut );
				}
				$mission .= '…';
			}
			return $mission;
		}
	);
}
add_action( 'wp', 'monitor_home_seo_filters' );

/**
 * URL of the share image set for the current language.
 *
 * @return string Empty when none is set.
 */
function monitor_default_share_url() {
	$id = (int) monitor_option( 'default_share_image', 0 );
	if ( ! $id ) {
		return '';
	}
	$src = wp_get_attachment_image_src( $id, 'full' );

	return $src ? $src[0] : '';
}

/**
 * Puts the right share image on the page for Rank Math.
 *
 * Rank Math owns the Open Graph tags while it is active, and its own fallback
 * is one image for the whole site. This site has two languages, and a share
 * card in the wrong one is worse than a plain one, so the site-wide fallback
 * is swapped for the language's own wherever it turns up. A page that has a
 * picture of its own keeps it.
 *
 * @param string $image Image URL Rank Math settled on.
 * @return string
 */
function monitor_share_image_fallback( $image ) {
	$mine = monitor_default_share_url();
	if ( ! $mine ) {
		return $image;
	}
	if ( ! $image ) {
		return $mine;
	}

	$titles    = get_option( 'rank-math-options-titles' );
	$site_wide = is_array( $titles ) && ! empty( $titles['open_graph_image'] )
		? (string) $titles['open_graph_image']
		: '';

	return ( $site_wide && $image === $site_wide ) ? $mine : $image;
}
add_filter( 'rank_math/opengraph/facebook/image', 'monitor_share_image_fallback' );
add_filter( 'rank_math/opengraph/twitter/image', 'monitor_share_image_fallback' );
