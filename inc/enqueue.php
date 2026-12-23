<?php
/**
 * Asset enqueuing and dynamic CSS custom properties driven by the Customizer.
 *
 * @package Zuri-Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return selectable display & body font stacks (Astra/Kadence-style).
 *
 * @return array<string, array<string, string>>
 */
function zuri_get_font_choices() {
	return array(
		'cormorant' => array(
			'label' => __( 'Cormorant Garamond (Luxury Serif)', 'zuri-theme' ),
			'stack' => '"Cormorant Garamond", Georgia, Calibri, serif',
			'gfont' => 'Cormorant+Garamond:wght@500;600;700',
		),
		'playfair' => array(
			'label' => __( 'Playfair Display (Editorial Serif)', 'zuri-theme' ),
			'stack' => '"Playfair Display", Georgia, serif',
			'gfont' => 'Playfair+Display:wght@500;600;700',
		),
		'calibri' => array(
			'label' => __( 'Calibri / Clean Sans', 'zuri-theme' ),
			'stack' => 'Calibri, Candara, "Segoe UI", Optima, Arial, sans-serif',
			'gfont' => '',
		),
		'inter' => array(
			'label' => __( 'Inter (Modern Sans)', 'zuri-theme' ),
			'stack' => '"Inter", "Segoe UI", Arial, sans-serif',
			'gfont' => 'Inter:wght@400;500;600;700',
		),
		'lato' => array(
			'label' => __( 'Lato (Warm Sans)', 'zuri-theme' ),
			'stack' => '"Lato", "Segoe UI", Arial, sans-serif',
			'gfont' => 'Lato:wght@400;700',
		),
	);
}

/**
 * Enqueue styles, dynamic Customizer variables, Tailwind config, and theme scripts.
 */
function zuri_theme_enqueue_assets() {
	$fonts        = zuri_get_font_choices();
	$heading_key  = zuri_get_option( 'zuri_font_heading', 'cormorant' );
	$body_key     = zuri_get_option( 'zuri_font_body', 'calibri' );
	$heading_font = isset( $fonts[ $heading_key ] ) ? $fonts[ $heading_key ] : $fonts['cormorant'];
	$body_font    = isset( $fonts[ $body_key ] ) ? $fonts[ $body_key ] : $fonts['calibri'];

	// Load only the Google Fonts actually selected.
	$gfont_families = array();
	if ( ! empty( $heading_font['gfont'] ) ) {
		$gfont_families[] = $heading_font['gfont'];
	}
	if ( ! empty( $body_font['gfont'] ) && $body_font['gfont'] !== $heading_font['gfont'] ) {
		$gfont_families[] = $body_font['gfont'];
	}
	if ( ! empty( $gfont_families ) ) {
		$gfont_url = 'https://fonts.googleapis.com/css2?family=' . implode( '&family=', $gfont_families ) . '&display=swap';
		wp_enqueue_style( 'zuri-google-fonts', $gfont_url, array(), null );
	}

	// Font Awesome 6.5.1.
	wp_enqueue_style(
		'zuri-font-awesome',
		'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css',
		array(),
		'6.5.1'
	);

	// Dynamic design tokens from Customizer.
	$gold           = sanitize_hex_color( zuri_get_option( 'zuri_color_gold', '#C5A059' ) ) ?: '#C5A059';
	$gold_light     = sanitize_hex_color( zuri_get_option( 'zuri_color_gold_light', '#D4AF37' ) ) ?: '#D4AF37';
	$gold_dark      = sanitize_hex_color( zuri_get_option( 'zuri_color_gold_dark', '#9F7E3D' ) ) ?: '#9F7E3D';
	$gold_soft      = sanitize_hex_color( zuri_get_option( 'zuri_color_gold_soft', '#F7F1E3' ) ) ?: '#F7F1E3';
	$obsidian       = sanitize_hex_color( zuri_get_option( 'zuri_color_obsidian', '#111111' ) ) ?: '#111111';
	$obsidian_light = sanitize_hex_color( zuri_get_option( 'zuri_color_obsidian_light', '#1C1C1C' ) ) ?: '#1C1C1C';
	$bg_color       = sanitize_hex_color( zuri_get_option( 'zuri_color_bg', '#FAFAFA' ) ) ?: '#FAFAFA';
	$text_color     = sanitize_hex_color( zuri_get_option( 'zuri_color_text', '#111111' ) ) ?: '#111111';
	$base_size      = absint( zuri_get_option( 'zuri_base_font_size', 16 ) );
	if ( $base_size < 13 || $base_size > 22 ) {
		$base_size = 16;
	}
	$container_max = absint( zuri_get_option( 'zuri_container_width', 1280 ) );
	if ( $container_max < 960 || $container_max > 1600 ) {
		$container_max = 1280;
	}

	// Tailwind CSS Play CDN wired to Customizer colors & fonts.
	wp_enqueue_script(
		'zuri-tailwind',
		'https://cdn.tailwindcss.com',
		array(),
		null,
		false
	);

	$tailwind_config = sprintf(
		'tailwind.config = {
			theme: {
				extend: {
					colors: {
						gold: {
							DEFAULT: %1$s,
							light: %2$s,
							dark: %3$s,
							soft: %4$s
						},
						obsidian: {
							DEFAULT: %5$s,
							light: %6$s,
							muted: "#2A2A2A"
						}
					},
					fontFamily: {
						body: %7$s,
						display: %8$s
					}
				}
			}
		};',
		wp_json_encode( $gold ),
		wp_json_encode( $gold_light ),
		wp_json_encode( $gold_dark ),
		wp_json_encode( $gold_soft ),
		wp_json_encode( $obsidian ),
		wp_json_encode( $obsidian_light ),
		wp_json_encode( array( $body_font['stack'] ) ),
		wp_json_encode( array( $heading_font['stack'] ) )
	);
	wp_add_inline_script( 'zuri-tailwind', $tailwind_config, 'after' );

	// Main theme stylesheet (cache-busted via filemtime).
	$style_path = get_stylesheet_directory() . '/style.css';
	$style_ver  = file_exists( $style_path ) ? (string) filemtime( $style_path ) : ZURI_THEME_VERSION;
	$style_deps = array( 'zuri-font-awesome' );
	if ( ! empty( $gfont_families ) ) {
		$style_deps[] = 'zuri-google-fonts';
	}

	wp_enqueue_style(
		'zuri-theme-style',
		get_stylesheet_uri(),
		$style_deps,
		$style_ver
	);

	// Output CSS custom properties so Customizer changes reflect instantly everywhere.
	$custom_css = sprintf(
		':root {
			--zuri-gold: %1$s;
			--zuri-gold-light: %2$s;
			--zuri-gold-dark: %3$s;
			--zuri-gold-soft: %4$s;
			--zuri-obsidian: %5$s;
			--zuri-obsidian-light: %6$s;
			--zuri-bg: %7$s;
			--zuri-text: %8$s;
			--zuri-font-heading: %9$s;
			--zuri-font-body: %10$s;
			--zuri-container: %11$dpx;
		}
		html { font-size: %12$dpx; }
		body { font-family: var(--zuri-font-body); background-color: var(--zuri-bg); color: var(--zuri-text); }
		h1, h2, h3, .font-display { font-family: var(--zuri-font-heading); }
		.max-w-7xl { max-width: var(--zuri-container); }
		.gold-underline::after { background: linear-gradient(90deg, var(--zuri-gold), var(--zuri-gold-light)); }
		.nav-link.active-link, .nav-link.current-menu-item { color: var(--zuri-gold-light); }
		.nav-link.active-link::after, .nav-link.current-menu-item::after { background-color: var(--zuri-gold-light); }
		.luxury-card:hover { border-color: var(--zuri-gold); }
		.zgl-input:focus { border-color: var(--zuri-gold); }',
		$gold,
		$gold_light,
		$gold_dark,
		$gold_soft,
		$obsidian,
		$obsidian_light,
		$bg_color,
		$text_color,
		$heading_font['stack'],
		$body_font['stack'],
		$container_max,
		$base_size
	);
	wp_add_inline_style( 'zuri-theme-style', $custom_css );

	// Theme JavaScript (mobile menu + AJAX booking form handling).
	$script_path = get_template_directory() . '/assets/js/theme.js';
	$script_ver  = file_exists( $script_path ) ? (string) filemtime( $script_path ) : ZURI_THEME_VERSION;
	wp_enqueue_script(
		'zuri-theme-script',
		get_template_directory_uri() . '/assets/js/theme.js',
		array(),
		$script_ver,
		true
	);

	wp_localize_script(
		'zuri-theme-script',
		'zuriTheme',
		array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'zgl_form_nonce' ),
			'homeUrl' => home_url( '/' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'zuri_theme_enqueue_assets' );
