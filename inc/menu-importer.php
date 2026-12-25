<?php
/**
 * Auto-creates and assigns all 4 real WordPress Navigation Menus under
 * Appearance -> Menus so links can be reordered, renamed, or edited visually.
 *
 * @package Zuri-Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Canonical definitions for the 4 theme menu locations.
 *
 * @return array<string, array<string, mixed>>
 */
function zuri_get_menu_definitions() {
	return array(
		'primary' => array(
			'name'  => 'ZLG Primary Menu',
			'items' => array(
				array( 'slug' => 'home', 'title' => 'Home' ),
				array( 'slug' => 'zuri-kids', 'title' => 'Zuri Kids' ),
				array( 'slug' => 'zuri-luxe', 'title' => 'Zuri Luxe' ),
				array( 'slug' => 'zuri-rose', 'title' => 'Zuri Rose' ),
				array( 'slug' => 'zss', 'title' => 'ZSS Shuttle' ),
				array( 'slug' => 'about', 'title' => 'About' ),
				array( 'slug' => 'contact', 'title' => 'Contact Us', 'classes' => 'zuri-cta' ),
			),
		),
		'footer-divisions' => array(
			'name'  => 'ZLG Footer — Divisions',
			'items' => array(
				array( 'slug' => 'zuri-kids', 'title' => 'Zuri Kids — School Transport' ),
				array( 'slug' => 'zuri-luxe', 'title' => 'Zuri Luxe — Events' ),
				array( 'slug' => 'zuri-rose', 'title' => 'Zuri Rose — Florals' ),
				array( 'slug' => 'zss', 'title' => 'ZSS — Shuttle Services' ),
			),
		),
		'footer-company' => array(
			'name'  => 'ZLG Footer — Company',
			'items' => array(
				array( 'slug' => 'home', 'title' => 'Home' ),
				array( 'slug' => 'about', 'title' => 'About Us' ),
				array( 'slug' => 'contact', 'title' => 'Contact Us' ),
			),
		),
		'footer-legal' => array(
			'name'  => 'ZLG Footer — Legal',
			'items' => array(
				array( 'slug' => 'terms', 'title' => 'Terms & Conditions' ),
				array( 'slug' => 'privacy', 'title' => 'Privacy Policy' ),
			),
		),
	);
}

/**
 * Create any missing menus, populate their page items, and assign them to theme locations.
 * Idempotent: skips already-populated menus unless $force is true.
 *
 * @param bool $force Rebuild items inside existing ZLG menus if true.
 * @return int Number of menus created or rebuilt.
 */
function zuri_create_and_assign_menus( $force = false ) {
	$defs      = zuri_get_menu_definitions();
	$locations = get_theme_mod( 'nav_menu_locations', array() );
	if ( ! is_array( $locations ) ) {
		$locations = array();
	}

	$changed = 0;

	foreach ( $defs as $location => $config ) {
		$menu_obj = wp_get_nav_menu_object( $config['name'] );

		if ( ! $menu_obj ) {
			$menu_id = wp_create_nav_menu( $config['name'] );
			if ( is_wp_error( $menu_id ) ) {
				continue;
			}
			$needs_items = true;
			$changed++;
		} else {
			$menu_id     = (int) $menu_obj->term_id;
			$existing    = wp_get_nav_menu_items( $menu_id );
			$needs_items = $force || empty( $existing );

			if ( $force && ! empty( $existing ) ) {
				foreach ( $existing as $old_item ) {
					wp_delete_post( $old_item->ID, true );
				}
				$changed++;
			}
		}

		if ( $needs_items ) {
			$position = 1;
			foreach ( $config['items'] as $item ) {
				$page = get_page_by_path( $item['slug'] );
				$args = array(
					'menu-item-title'    => $item['title'],
					'menu-item-status'   => 'publish',
					'menu-item-position' => $position++,
					'menu-item-classes'  => isset( $item['classes'] ) ? $item['classes'] : '',
				);

				if ( $page instanceof WP_Post ) {
					$args['menu-item-type']      = 'post_type';
					$args['menu-item-object']    = 'page';
					$args['menu-item-object-id'] = $page->ID;
				} else {
					$args['menu-item-type'] = 'custom';
					$args['menu-item-url']  = zuri_get_page_url( $item['slug'] );
				}

				wp_update_nav_menu_item( $menu_id, 0, $args );
			}
		}

		if ( empty( $locations[ $location ] ) || $force ) {
			$locations[ $location ] = $menu_id;
		}
	}

	set_theme_mod( 'nav_menu_locations', $locations );

	return $changed;
}
