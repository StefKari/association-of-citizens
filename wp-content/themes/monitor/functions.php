<?php
/**
 * Monitor theme bootstrap.
 *
 * @package Monitor
 */

defined( 'ABSPATH' ) || exit;

define( 'MONITOR_VERSION', '1.0.0' );
define( 'MONITOR_DIR', get_template_directory() );
define( 'MONITOR_URI', get_template_directory_uri() );

require_once MONITOR_DIR . '/inc/i18n.php';
require_once MONITOR_DIR . '/inc/setup.php';
require_once MONITOR_DIR . '/inc/assets.php';
require_once MONITOR_DIR . '/inc/template-tags.php';
require_once MONITOR_DIR . '/inc/home-sections.php';
require_once MONITOR_DIR . '/inc/acf-fields.php';
require_once MONITOR_DIR . '/inc/seo.php';
require_once MONITOR_DIR . '/inc/rewrites.php';
require_once MONITOR_DIR . '/inc/redirects.php';
require_once MONITOR_DIR . '/inc/contact-form.php';
require_once MONITOR_DIR . '/inc/calls.php';
