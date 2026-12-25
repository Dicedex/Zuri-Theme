<?php
/**
 * Media Library importer: downloads starter images into wp-content/uploads/,
 * creates real WordPress attachments (with thumbnails & alt text), and binds
 * them to Customizer theme_mods and Elementor widgets.
 *
 * @package Zuri-Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Canonical manifest of starter images used across ZLG Holdings.
 *
 * @return array<string, array<string, string>>
 */
function zuri_get_media_manifest() {
	return array(
		'home_hero' => array(
			'url'      => 'https://picsum.photos/seed/zgl-luxury-corporate/1600/850',
			'filename' => 'zgl-home-hero.jpg',
			'title'    => 'ZLG Holdings — Home Hero',
			'alt'      => 'ZLG Holdings Corporate Luxury',
			'mod'      => 'zuri_home_hero_image',
		),
		'card_1' => array(
			'url'      => 'https://picsum.photos/seed/zuri-kids-school/600/400',
			'filename' => 'zuri-kids-card.jpg',
			'title'    => 'Zuri Kids — Service Card',
			'alt'      => 'Zuri Kids School Transport',
			'mod'      => 'zuri_home_card_1_img',
		),
		'card_2' => array(
			'url'      => 'https://picsum.photos/seed/zuri-luxe-events/600/400',
			'filename' => 'zuri-luxe-card.jpg',
			'title'    => 'Zuri Luxe — Service Card',
			'alt'      => 'Zuri Luxe Events Coordination',
			'mod'      => 'zuri_home_card_2_img',
		),
		'card_3' => array(
			'url'      => 'https://picsum.photos/seed/zuri-rose-florals/600/400',
			'filename' => 'zuri-rose-card.jpg',
			'title'    => 'Zuri Rose — Service Card',
			'alt'      => 'Zuri Rose Bespoke Floral Arrangements',
			'mod'      => 'zuri_home_card_3_img',
		),
		'card_4' => array(
			'url'      => 'https://picsum.photos/seed/zss-shuttle-van/600/400',
			'filename' => 'zss-shuttle-card.jpg',
			'title'    => 'ZSS — Service Card',
			'alt'      => 'ZSS Shuttle Services',
			'mod'      => 'zuri_home_card_4_img',
		),
		'zk_hero' => array(
			'url'      => 'https://picsum.photos/seed/zuri-kids-hero/1600/600',
			'filename' => 'zuri-kids-hero.jpg',
			'title'    => 'Zuri Kids — Hero Banner',
			'alt'      => 'Zuri Kids Safe School Transport',
			'mod'      => 'zuri_zk_hero_img',
		),
		'zk_side' => array(
			'url'      => 'https://picsum.photos/seed/zuri-kids-bus-inside/800/500',
			'filename' => 'zuri-kids-feature.jpg',
			'title'    => 'Zuri Kids — Fleet Feature',
			'alt'      => 'Zuri Kids Transport',
			'mod'      => 'zuri_zk_side_img',
		),
		'zl_hero' => array(
			'url'      => 'https://picsum.photos/seed/zuri-luxe-hero/1600/600',
			'filename' => 'zuri-luxe-hero.jpg',
			'title'    => 'Zuri Luxe — Hero Banner',
			'alt'      => 'Zuri Luxe Events Coordination',
			'mod'      => 'zuri_zl_hero_img',
		),
		'zl_side' => array(
			'url'      => 'https://picsum.photos/seed/zuri-luxe-gala/800/500',
			'filename' => 'zuri-luxe-gala.jpg',
			'title'    => 'Zuri Luxe — Event Setup',
			'alt'      => 'Luxury Event Table Setup',
			'mod'      => 'zuri_zl_side_img',
		),
		'zr_hero' => array(
			'url'      => 'https://picsum.photos/seed/zuri-rose-hero/1600/600',
			'filename' => 'zuri-rose-hero.jpg',
			'title'    => 'Zuri Rose — Hero Banner',
			'alt'      => 'Zuri Rose Bespoke Floral Arrangements',
			'mod'      => 'zuri_zr_hero_img',
		),
		'zr_gallery_1' => array(
			'url'      => 'https://picsum.photos/seed/rose-gallery-1/400/400',
			'filename' => 'zuri-rose-gallery-1.jpg',
			'title'    => 'Zuri Rose — Gallery Bouquet',
			'alt'      => 'Zuri Rose Bouquet Arrangement',
			'mod'      => 'zuri_zr_gallery_1',
		),
		'zr_gallery_2' => array(
			'url'      => 'https://picsum.photos/seed/rose-gallery-2/400/400',
			'filename' => 'zuri-rose-gallery-2.jpg',
			'title'    => 'Zuri Rose — Gallery Wedding',
			'alt'      => 'Zuri Rose Wedding Florals',
			'mod'      => 'zuri_zr_gallery_2',
		),
		'zr_gallery_3' => array(
			'url'      => 'https://picsum.photos/seed/rose-gallery-3/400/400',
			'filename' => 'zuri-rose-gallery-3.jpg',
			'title'    => 'Zuri Rose — Gallery Corporate',
			'alt'      => 'Zuri Rose Corporate Florals',
			'mod'      => 'zuri_zr_gallery_3',
		),
		'zr_gallery_4' => array(
			'url'      => 'https://picsum.photos/seed/rose-gallery-4/400/400',
			'filename' => 'zuri-rose-gallery-4.jpg',
			'title'    => 'Zuri Rose — Gallery Centerpiece',
			'alt'      => 'Zuri Rose Table Centerpiece',
			'mod'      => 'zuri_zr_gallery_4',
		),
		'zss_hero' => array(
			'url'      => 'https://picsum.photos/seed/zss-shuttle-hero/1600/600',
			'filename' => 'zss-shuttle-hero.jpg',
			'title'    => 'ZSS Shuttle — Hero Banner',
			'alt'      => 'ZSS Executive Shuttle Services',
			'mod'      => 'zuri_zss_hero_img',
		),
		'zss_side' => array(
			'url'      => 'https://picsum.photos/seed/zss-fleet-interior/800/500',
			'filename' => 'zss-shuttle-fleet.jpg',
			'title'    => 'ZSS Shuttle — Executive Fleet',
			'alt'      => 'ZSS Shuttle Fleet',
			'mod'      => 'zuri_zss_side_img',
		),
		'about_img' => array(
			'url'      => 'https://picsum.photos/seed/zgl-about-team/900/600',
			'filename' => 'zgl-about-story.jpg',
			'title'    => 'ZLG Holdings — About Story',
			'alt'      => 'About ZLG Holdings',
			'mod'      => 'zuri_about_img',
		),
	);
}

/**
 * Find an existing Media Library attachment ID previously imported by a manifest key.
 *
 * @param string $key Manifest key.
 * @return int Attachment ID, or 0 if not found.
 */
function zuri_find_imported_media_id( $key ) {
	$existing = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_key'       => '_zuri_media_key',
			'meta_value'     => $key,
		)
	);
	return ! empty( $existing ) ? (int) $existing[0] : 0;
}

/**
 * Retrieve attachment ID + URL for a starter image key (prefers local Media Library,
 * falls back to Customizer URL or manifest placeholder URL).
 *
 * @param string $key          Manifest key (e.g. 'home_hero').
 * @param string $fallback_url Optional fallback URL.
 * @return array{id: int|string, url: string}
 */
function zuri_get_media_asset( $key, $fallback_url = '' ) {
	$manifest = zuri_get_media_manifest();
	$mod_key  = isset( $manifest[ $key ]['mod'] ) ? $manifest[ $key ]['mod'] : '';
	if ( '' === $fallback_url && isset( $manifest[ $key ]['url'] ) ) {
		$fallback_url = $manifest[ $key ]['url'];
	}

	$att_id = zuri_find_imported_media_id( $key );
	if ( $att_id ) {
		$url = wp_get_attachment_image_url( $att_id, 'full' );
		if ( $url ) {
			return array(
				'id'  => $att_id,
				'url' => $url,
			);
		}
	}

	if ( $mod_key ) {
		$mod_url = zuri_get_image_url( $mod_key, $fallback_url );
		return array(
			'id'  => '',
			'url' => $mod_url,
		);
	}

	return array(
		'id'  => '',
		'url' => $fallback_url,
	);
}

/**
 * Import all starter images into wp-content/uploads/ and bind them to Customizer settings.
 * Idempotent: skips images already present in Media Library unless deleted.
 *
 * @return array{imported: int, existing: int, failed: int}
 */
function zuri_import_starter_media() {
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$manifest = zuri_get_media_manifest();
	$map      = get_option( 'zuri_imported_media', array() );
	if ( ! is_array( $map ) ) {
		$map = array();
	}

	$stats = array(
		'imported' => 0,
		'existing' => 0,
		'failed'   => 0,
	);

	foreach ( $manifest as $key => $item ) {
		$existing_id = zuri_find_imported_media_id( $key );
		if ( $existing_id ) {
			$url = wp_get_attachment_url( $existing_id );
			if ( $url ) {
				set_theme_mod( $item['mod'], $url );
				$map[ $key ] = array( 'id' => $existing_id, 'url' => $url );
			}
			$stats['existing']++;
			continue;
		}

		// Prefer bundled local file in /assets/images/ if present; otherwise sideload from URL.
		$local_path = get_template_directory() . '/assets/images/' . $item['filename'];
		if ( file_exists( $local_path ) ) {
			$tmp_file = wp_tempnam( $item['filename'] );
			if ( ! $tmp_file || ! copy( $local_path, $tmp_file ) ) {
				$stats['failed']++;
				continue;
			}
		} else {
			$tmp_file = download_url( $item['url'], 25 );
			if ( is_wp_error( $tmp_file ) ) {
				$stats['failed']++;
				continue;
			}
		}

		$file_array = array(
			'name'     => $item['filename'],
			'tmp_name' => $tmp_file,
		);

		$att_id = media_handle_sideload( $file_array, 0, $item['title'] );
		if ( is_wp_error( $att_id ) ) {
			if ( file_exists( $tmp_file ) ) {
				@unlink( $tmp_file ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
			}
			$stats['failed']++;
			continue;
		}

		update_post_meta( $att_id, '_zuri_media_key', $key );
		update_post_meta( $att_id, '_wp_attachment_image_alt', $item['alt'] );

		$url = wp_get_attachment_url( $att_id );
		if ( $url ) {
			set_theme_mod( $item['mod'], $url );
			$map[ $key ] = array( 'id' => (int) $att_id, 'url' => $url );
		}

		$stats['imported']++;
	}

	update_option( 'zuri_imported_media', $map );

	return $stats;
}

/**
 * Count how many starter media items are currently imported into the Media Library.
 *
 * @return array{count: int, total: int}
 */
function zuri_get_media_import_status() {
	$manifest = zuri_get_media_manifest();
	$count    = 0;
	foreach ( array_keys( $manifest ) as $key ) {
		if ( zuri_find_imported_media_id( $key ) ) {
			$count++;
		}
	}
	return array(
		'count' => $count,
		'total' => count( $manifest ),
	);
}
