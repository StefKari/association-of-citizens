<?php
/**
 * Document head and site header.
 *
 * @package Monitor
 */

defined( 'ABSPATH' ) || exit;
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#content"><?php monitor_e( 'skip' ); ?></a>

<div class="site">
	<header class="site-header">
		<div class="wrap site-header__inner">
			<?php monitor_brand(); ?>

			<button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-nav">
				<span class="screen-reader-text"><?php monitor_e( 'menu' ); ?></span>
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
				     stroke-width="2" stroke-linecap="round" aria-hidden="true" focusable="false">
					<line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="18" y2="18"/>
				</svg>
			</button>

			<nav class="nav" id="primary-nav" aria-label="<?php esc_attr_e( 'Glavni meni', 'monitor' ); ?>">
				<?php monitor_primary_nav(); ?>
			</nav>

			<?php monitor_lang_switcher(); ?>
		</div>
	</header>

	<?php monitor_call_announcement(); ?>

	<main class="site-main" id="content">
