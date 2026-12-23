<?php
/**
 * Theme setup: supports, navigation menus, and widget areas.
 *
 * @package Zuri-Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Set up theme defaults and register support for WordPress & Elementor features.
 */
function zuri_theme_setup() {
	load_theme_textdomain( 'zuri-theme', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'elementor' );

	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 80,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary'          => __( 'Primary Navigation', 'zuri-theme' ),
			'footer-divisions' => __( 'Footer Divisions Menu', 'zuri-theme' ),
			'footer-company'   => __( 'Footer Company Menu', 'zuri-theme' ),
			'footer-legal'     => __( 'Footer Legal Menu', 'zuri-theme' ),
		)
	);
}
add_action( 'after_setup_theme', 'zuri_theme_setup' );

/**
 * Register widget areas (Primary Sidebar + optional Footer Widget Areas).
 */
function zuri_theme_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Primary Sidebar', 'zuri-theme' ),
			'id'            => 'primary-sidebar',
			'description'   => __( 'Widgets added here appear on blog posts, archives, and pages where the sidebar is enabled.', 'zuri-theme' ),
			'before_widget' => '<section id="%1$s" class="widget bg-white rounded-2xl border border-gray-200 shadow-sm p-6 mb-6 %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="font-display text-2xl font-bold text-obsidian gold-underline pb-2 mb-5">',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'zuri_theme_widgets_init' );
