<?php
/**
 * The sidebar containing the main widget area.
 *
 * @package Zuri-Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! is_active_sidebar( 'primary-sidebar' ) ) {
	return;
}
?>
<aside id="secondary" class="widget-area lg:col-span-4 space-y-6" aria-label="<?php esc_attr_e( 'Primary Sidebar', 'zuri-theme' ); ?>">
	<?php dynamic_sidebar( 'primary-sidebar' ); ?>
</aside>
