<?php
/**
 * Markup helpers shared by the templates.
 *
 * @package Monitor
 */

defined( 'ABSPATH' ) || exit;

/**
 * Site brand: the custom logo when one is set, a wordmark otherwise.
 */
function monitor_brand() {
	$home = home_url( '/' );
	?>
	<a class="brand" href="<?php echo esc_url( $home ); ?>" rel="home">
		<?php
		$logo_id = (int) get_theme_mod( 'custom_logo' );
		if ( $logo_id ) {
			echo wp_get_attachment_image(
				$logo_id,
				'full',
				false,
				array(
					'class'         => 'brand__mark',
					'alt'           => get_bloginfo( 'name' ),
					'fetchpriority' => 'high',
					'decoding'      => 'sync',
				)
			);
		} else {
			printf( '<span class="brand__fallback">%s</span>', esc_html( get_bloginfo( 'name' ) ) );
		}
		?>
		<span class="brand__text">
			<?php echo 'sr' === monitor_lang() ? 'Udruženje građana<br>Novi Pazar' : 'Citizens&rsquo; association<br>Novi Pazar'; ?>
		</span>
	</a>
	<?php
}

/**
 * SR / EN pill switcher. Falls back to nothing when Polylang is inactive.
 */
function monitor_lang_switcher() {
	if ( ! function_exists( 'pll_the_languages' ) ) {
		return;
	}

	$langs = pll_the_languages(
		array(
			'raw'                    => 1,
			'hide_if_no_translation' => 0,
			'display_names_as'       => 'slug',
		)
	);

	if ( empty( $langs ) || count( $langs ) < 2 ) {
		return;
	}

	// The design puts the site's own language first, whatever order Polylang
	// happens to return.
	$default = function_exists( 'pll_default_language' ) ? pll_default_language( 'slug' ) : 'sr';
	usort(
		$langs,
		static function ( $a, $b ) use ( $default ) {
			if ( $a['slug'] === $default ) {
				return -1;
			}
			if ( $b['slug'] === $default ) {
				return 1;
			}
			return strcmp( $a['slug'], $b['slug'] );
		}
	);
	?>
	<div class="langs" role="group" aria-label="<?php esc_attr_e( 'Jezik', 'monitor' ); ?>">
		<?php foreach ( $langs as $lang ) : ?>
			<?php if ( ! empty( $lang['current_lang'] ) ) : ?>
				<span class="is-current" aria-current="true"><?php echo esc_html( strtoupper( $lang['slug'] ) ); ?></span>
			<?php else : ?>
				<a href="<?php echo esc_url( $lang['url'] ); ?>" lang="<?php echo esc_attr( $lang['slug'] ); ?>"
				   hreflang="<?php echo esc_attr( $lang['locale'] ); ?>">
					<?php echo esc_html( strtoupper( $lang['slug'] ) ); ?>
				</a>
			<?php endif; ?>
		<?php endforeach; ?>
	</div>
	<?php
}

/**
 * One news card.
 *
 * @param int|WP_Post|null $post Post.
 */
/**
 * Stand-in for a card whose post carries no featured image.
 *
 * Keeps the grid even — a card without a picture beside cards with one reads
 * as a loading failure — and says whose site it is while doing so.
 */
function monitor_card_placeholder() {
	$logo_id = (int) get_theme_mod( 'custom_logo' );
	?>
	<figure class="card__media card__media--empty" aria-hidden="true">
		<?php
		if ( $logo_id ) {
			echo wp_get_attachment_image(
				$logo_id,
				'medium',
				false,
				array(
					'class'    => 'card__placeholder',
					'alt'      => '',
					// Not lazy: WordPress gives lazy images sizes="auto", and its
					// own rule then reserves 3000x1500 for them, which this
					// element has no intrinsic ratio to override. It is the same
					// cached logo on every card anyway.
					'loading'  => 'eager',
					'decoding' => 'async',
				)
			);
		} else {
			printf( '<span class="card__placeholder-text">%s</span>', esc_html( get_bloginfo( 'name' ) ) );
		}
		?>
	</figure>
	<?php
}

function monitor_card( $post = null ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return;
	}
	?>
	<article class="card">
		<?php if ( has_post_thumbnail( $post ) ) : ?>
			<figure class="card__media">
				<?php
				// No link here: the title link is stretched over the whole card,
				// so the image needs neither a duplicate link nor a tab stop.
				echo get_the_post_thumbnail(
					$post,
					'monitor-card',
					array(
						'alt'      => '',
						'sizes'    => '(max-width: 44rem) calc(100vw - 2rem), (max-width: 60rem) 45vw, 23rem',
						'loading'  => 'lazy',
						'decoding' => 'async',
					)
				);
				?>
			</figure>
		<?php else : ?>
			<?php monitor_card_placeholder(); ?>
		<?php endif; ?>
		<p class="meta card__date"><?php echo esc_html( monitor_date_label( $post ) ); ?></p>
		<h3 class="card__title">
			<a href="<?php echo esc_url( get_permalink( $post ) ); ?>"><?php echo esc_html( get_the_title( $post ) ); ?></a>
		</h3>
		<p class="card__excerpt"><?php echo esc_html( monitor_excerpt( $post, 26 ) ); ?></p>
	</article>
	<?php
}

/**
 * Plain-text excerpt of a fixed word count, regardless of how the editor
 * filled the post (manual excerpt, or body text).
 *
 * @param int|WP_Post|null $post  Post.
 * @param int              $words Word count.
 * @return string
 */
function monitor_excerpt( $post = null, $words = 26 ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return '';
	}
	$text = $post->post_excerpt ? $post->post_excerpt : $post->post_content;
	$text = strip_shortcodes( $text );
	$text = wp_strip_all_tags( $text );
	return wp_trim_words( $text, $words, '…' );
}


/**
 * Inline location pin icon.
 */
function monitor_pin_icon() {
	echo '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>';
}

/**
 * Renders the primary menu, falling back to the site's pages when no menu is
 * assigned in the current language.
 */
function monitor_primary_nav() {
	if ( has_nav_menu( 'primary' ) ) {
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'depth'          => 1,
				'fallback_cb'    => false,
			)
		);
		return;
	}

	$items = array(
		home_url( '/' )      => 'sr' === monitor_lang() ? 'Početna' : 'Home',
		monitor_news_url()   => monitor_t( 'news' ),
	);
	echo '<ul>';
	foreach ( $items as $url => $label ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( $url ), esc_html( $label ) );
	}
	echo '</ul>';
}
