<?php
/**
 * Zuri-Theme bootstrap file.
 *
 * Follows a modular Astra/Kadence-style architecture where each feature
 * lives in its own focused file inside /inc/.
 *
 * @package Zuri-Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ZURI_THEME_VERSION', '1.1.1' );

$zuri_modules = array(
	'/inc/helpers.php',
	'/inc/setup.php',
	'/inc/enqueue.php',
	'/inc/seo-meta.php',
	'/inc/customizer.php',
	'/inc/page-meta.php',
	'/inc/media-importer.php',
	'/inc/menu-importer.php',
	'/inc/wpforms-integration.php',
	'/inc/shortcodes.php',
	'/inc/inquiries.php',
	'/inc/elementor-helpers.php',
	'/inc/elementor-pages.php',
	'/inc/starter-pages.php',
);

foreach ( $zuri_modules as $zuri_module ) {
	require_once get_template_directory() . $zuri_module;
}
