<?php
/**
 * Site footer.
 *
 * @package Monitor
 */

defined( 'ABSPATH' ) || exit;

$monitor_about   = monitor_option( 'footer_about' );
$monitor_address = monitor_option( 'address' );
$monitor_social  = monitor_option( 'social', array() );
?>
	</main><!-- .site-main -->

	<footer class="site-footer">
		<div class="wrap">
			<div class="site-footer__top">
				<div>
					<?php monitor_brand(); ?>
					<?php if ( $monitor_about ) : ?>
						<p class="site-footer__about"><?php echo esc_html( $monitor_about ); ?></p>
					<?php endif; ?>
				</div>

				<div>
					<h2 class="eyebrow"><?php monitor_e( 'pages' ); ?></h2>
					<?php
					if ( has_nav_menu( 'footer' ) ) {
						wp_nav_menu(
							array(
								'theme_location' => 'footer',
								'container'      => false,
								'depth'          => 1,
								'fallback_cb'    => false,
							)
						);
					} else {
						echo '<ul>';
						printf(
							'<li><a href="%s">%s</a></li>',
							esc_url( monitor_news_url() ),
							esc_html( monitor_t( 'news' ) )
						);
						wp_list_pages(
							array(
								'title_li' => '',
								'depth'    => 1,
								'number'   => 4,
							)
						);
						echo '</ul>';
					}
					?>
				</div>

				<div>
					<h2 class="eyebrow"><?php monitor_e( 'headquarters' ); ?></h2>
					<?php if ( $monitor_address ) : ?>
						<p class="place"><?php monitor_pin_icon(); ?><span><?php echo esc_html( $monitor_address ); ?></span></p>
					<?php endif; ?>
					<?php if ( ! empty( $monitor_social ) && is_array( $monitor_social ) ) : ?>
						<ul style="margin-top:1rem">
							<?php foreach ( $monitor_social as $monitor_item ) : ?>
								<?php if ( ! empty( $monitor_item['url'] ) ) : ?>
									<li>
										<a href="<?php echo esc_url( $monitor_item['url'] ); ?>" rel="noopener">
											<?php echo esc_html( $monitor_item['label'] ? $monitor_item['label'] : $monitor_item['url'] ); ?>
										</a>
									</li>
								<?php endif; ?>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</div>
			</div>

			<div class="site-footer__bottom">
				<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php monitor_e( 'rights' ); ?></span>
				<?php
				$monitor_privacy = monitor_privacy_page_id();
				if ( $monitor_privacy ) :
					?>
					<span class="site-footer__legal">
						<a href="<?php echo esc_url( get_permalink( $monitor_privacy ) ); ?>">
							<?php echo esc_html( get_the_title( $monitor_privacy ) ); ?>
						</a>
					</span>
				<?php endif; ?>
				<span class="site-footer__credit">
					Created at
					<a href="https://www.linkedin.com/in/stefan-karadzic-25409319a/"
					   rel="noopener noreferrer" target="_blank">Kari</a>
				</span>
			</div>
		</div>
	</footer>
</div><!-- .site -->

<?php wp_footer(); ?>
</body>
</html>
