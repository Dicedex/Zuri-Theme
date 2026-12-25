<?php
/**
 * Mobile-friendly favicon, theme-color, and Open Graph / Twitter Card meta fallbacks.
 * Automatically steps aside when a dedicated SEO plugin (Yoast, Rank Math, AIOSEO, SEOPress)
 * is active so duplicate meta tags are never emitted.
 *
 * @package Zuri-Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Detect whether a major SEO plugin is handling head metadata.
 *
 * @return bool
 */
function zuri_has_seo_plugin() {
	return (
		defined( 'WPSEO_VERSION' ) ||
		defined( 'RANK_MATH_VERSION' ) ||
		defined( 'AIOSEO_VERSION' ) ||
		defined( 'SEOPRESS_VERSION' )
	);
}

/**
 * Output mobile theme-color, inline SVG favicon fallback, and OG/Twitter meta tags.
 */
function zuri_output_head_meta() {
	$obsidian = sanitize_hex_color( zuri_get_option( 'zuri_color_obsidian', '#111111' ) ) ?: '#111111';
	$gold     = sanitize_hex_color( zuri_get_option( 'zuri_color_gold_light', '#D4AF37' ) ) ?: '#D4AF37';
	$brand    = zuri_get_option( 'zuri_brand_primary', 'ZLG' );
	$letter   = strtoupper( substr( trim( $brand ?: 'Z' ), 0, 1 ) );

	// Browser chrome color on mobile devices.
	printf( '<meta name="theme-color" content="%s" />' . "\n", esc_attr( $obsidian ) );

	// Crisp mobile & desktop SVG favicon fallback when no Site Icon is uploaded in WordPress.
	if ( ! has_site_icon() ) {
		$svg = sprintf(
			'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64"><circle cx="32" cy="32" r="30" fill="%s" stroke="%s" stroke-width="3"/><text x="32" y="42" text-anchor="middle" font-family="Georgia,serif" font-size="34" font-weight="700" fill="%s">%s</text></svg>',
			esc_attr( $obsidian ),
			esc_attr( $gold ),
			esc_attr( $gold ),
			esc_html( $letter )
		);
		$data_uri = 'data:image/svg+xml,' . rawurlencode( $svg );
		printf( '<link rel="icon" type="image/svg+xml" href="%s" />' . "\n", esc_attr( $data_uri ) );
		printf( '<link rel="apple-touch-icon" href="%s" />' . "\n", esc_attr( $data_uri ) );
	}

	// Skip OG/description output if a dedicated SEO plugin is active.
	if ( zuri_has_seo_plugin() ) {
		return;
	}

	$site_name = get_bloginfo( 'name' );
	if ( empty( $site_name ) ) {
		$site_name = trim( zuri_get_option( 'zuri_brand_primary', 'ZLG' ) . ' ' . zuri_get_option( 'zuri_brand_accent', 'HOLDINGS' ) );
	}

	$default_desc = zuri_get_option(
		'zuri_meta_description',
		'ZLG Holdings — safe school transport (Zuri Kids), luxury event coordination (Zuri Luxe), bespoke florals (Zuri Rose), and executive shuttle services (ZSS).'
	);

	if ( is_singular() && ! is_front_page() ) {
		$og_title = get_the_title() . ' | ' . $site_name;
		$og_url   = get_permalink();
		$excerpt  = has_excerpt() ? get_the_excerpt() : wp_strip_all_tags( get_the_content() );
		$og_desc  = $excerpt ? wp_trim_words( $excerpt, 28, '...' ) : $default_desc;
		$og_type  = is_single() ? 'article' : 'website';
	} else {
		$og_title = wp_get_document_title();
		$og_url   = home_url( '/' );
		$og_desc  = $default_desc;
		$og_type  = 'website';
	}

	$og_image = zuri_get_image_url( 'zuri_og_image', '' );
	if ( empty( $og_image ) && is_singular() && has_post_thumbnail() ) {
		$og_image = get_the_post_thumbnail_url( get_the_ID(), 'large' );
	}
	if ( empty( $og_image ) ) {
		$hero_asset = function_exists( 'zuri_get_media_asset' ) ? zuri_get_media_asset( 'home_hero' ) : array( 'url' => '' );
		$og_image   = ! empty( $hero_asset['url'] ) ? $hero_asset['url'] : '';
	}

	printf( '<meta name="description" content="%s" />' . "\n", esc_attr( $og_desc ) );
	printf( '<meta property="og:site_name" content="%s" />' . "\n", esc_attr( $site_name ) );
	printf( '<meta property="og:type" content="%s" />' . "\n", esc_attr( $og_type ) );
	printf( '<meta property="og:title" content="%s" />' . "\n", esc_attr( $og_title ) );
	printf( '<meta property="og:description" content="%s" />' . "\n", esc_attr( $og_desc ) );
	printf( '<meta property="og:url" content="%s" />' . "\n", esc_attr( esc_url( $og_url ) ) );
	if ( ! empty( $og_image ) ) {
		printf( '<meta property="og:image" content="%s" />' . "\n", esc_attr( esc_url( $og_image ) ) );
	}
	echo '<meta name="twitter:card" content="summary_large_image" />' . "\n";
	printf( '<meta name="twitter:title" content="%s" />' . "\n", esc_attr( $og_title ) );
	printf( '<meta name="twitter:description" content="%s" />' . "\n", esc_attr( $og_desc ) );
	if ( ! empty( $og_image ) ) {
		printf( '<meta name="twitter:image" content="%s" />' . "\n", esc_attr( esc_url( $og_image ) ) );
	}
}
add_action( 'wp_head', 'zuri_output_head_meta', 5 );
