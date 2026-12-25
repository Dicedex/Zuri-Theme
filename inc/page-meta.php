<?php
/**
 * Astra/Kadence-style per-page & per-post layout meta box ("ZLG Page Settings").
 *
 * Allows disabling the header, footer, or title banner, toggling the sidebar,
 * and choosing container width on any individual page or post.
 *
 * @package Zuri-Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Retrieve a per-page layout setting with a safe default.
 *
 * @param string   $key     Meta key suffix (e.g. 'hide_header').
 * @param mixed    $default Default value.
 * @param int|null $post_id Optional post ID.
 * @return mixed
 */
function zuri_get_page_meta( $key, $default = '', $post_id = null ) {
	$id = $post_id ? (int) $post_id : (int) get_queried_object_id();
	if ( ! $id || is_home() || is_archive() || is_search() || is_404() ) {
		return $default;
	}
	$value = get_post_meta( $id, '_zuri_' . $key, true );
	return ( '' === $value ) ? $default : $value;
}

/**
 * Register the ZLG Page Settings meta box on pages and posts.
 */
function zuri_add_page_settings_meta_box() {
	foreach ( array( 'page', 'post' ) as $screen ) {
		add_meta_box(
			'zuri_page_settings',
			__( 'ZLG Page Settings', 'zuri-theme' ),
			'zuri_render_page_settings_meta_box',
			$screen,
			'side',
			'default'
		);
	}
}
add_action( 'add_meta_boxes', 'zuri_add_page_settings_meta_box' );

/**
 * Render the ZLG Page Settings side meta box.
 *
 * @param WP_Post $post Current post object.
 */
function zuri_render_page_settings_meta_box( $post ) {
	wp_nonce_field( 'zuri_page_settings_save', 'zuri_page_settings_nonce' );

	$hide_header = get_post_meta( $post->ID, '_zuri_hide_header', true );
	$hide_footer = get_post_meta( $post->ID, '_zuri_hide_footer', true );
	$hide_title  = get_post_meta( $post->ID, '_zuri_hide_title', true );
	$layout      = get_post_meta( $post->ID, '_zuri_content_layout', true ) ?: 'default';
	$sidebar     = get_post_meta( $post->ID, '_zuri_sidebar', true ) ?: 'default';
	?>
	<p style="margin-bottom:8px;">
		<label><input type="checkbox" name="zuri_hide_header" value="1" <?php checked( $hide_header, '1' ); ?> /> <?php esc_html_e( 'Hide Header', 'zuri-theme' ); ?></label>
	</p>
	<p style="margin-bottom:8px;">
		<label><input type="checkbox" name="zuri_hide_footer" value="1" <?php checked( $hide_footer, '1' ); ?> /> <?php esc_html_e( 'Hide Footer', 'zuri-theme' ); ?></label>
	</p>
	<p style="margin-bottom:12px;">
		<label><input type="checkbox" name="zuri_hide_title" value="1" <?php checked( $hide_title, '1' ); ?> /> <?php esc_html_e( 'Hide Title Banner', 'zuri-theme' ); ?></label>
	</p>

	<p style="margin-bottom:4px;"><label for="zuri_content_layout"><strong><?php esc_html_e( 'Content Layout', 'zuri-theme' ); ?></strong></label></p>
	<select id="zuri_content_layout" name="zuri_content_layout" style="width:100%;margin-bottom:12px;">
		<option value="default" <?php selected( $layout, 'default' ); ?>><?php esc_html_e( 'Theme Default', 'zuri-theme' ); ?></option>
		<option value="contained" <?php selected( $layout, 'contained' ); ?>><?php esc_html_e( 'Contained (Narrow)', 'zuri-theme' ); ?></option>
		<option value="full-width" <?php selected( $layout, 'full-width' ); ?>><?php esc_html_e( 'Full Width', 'zuri-theme' ); ?></option>
	</select>

	<p style="margin-bottom:4px;"><label for="zuri_sidebar"><strong><?php esc_html_e( 'Sidebar', 'zuri-theme' ); ?></strong></label></p>
	<select id="zuri_sidebar" name="zuri_sidebar" style="width:100%;">
		<option value="default" <?php selected( $sidebar, 'default' ); ?>><?php esc_html_e( 'Theme Default', 'zuri-theme' ); ?></option>
		<option value="enable" <?php selected( $sidebar, 'enable' ); ?>><?php esc_html_e( 'Show Sidebar', 'zuri-theme' ); ?></option>
		<option value="disable" <?php selected( $sidebar, 'disable' ); ?>><?php esc_html_e( 'No Sidebar', 'zuri-theme' ); ?></option>
	</select>
	<?php
}

/**
 * Save ZLG Page Settings meta values safely.
 *
 * @param int $post_id Post ID being saved.
 */
function zuri_save_page_settings_meta( $post_id ) {
	if ( ! isset( $_POST['zuri_page_settings_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['zuri_page_settings_nonce'] ) ), 'zuri_page_settings_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	foreach ( array( 'hide_header', 'hide_footer', 'hide_title' ) as $flag ) {
		if ( ! empty( $_POST[ 'zuri_' . $flag ] ) ) {
			update_post_meta( $post_id, '_zuri_' . $flag, '1' );
		} else {
			delete_post_meta( $post_id, '_zuri_' . $flag );
		}
	}

	$allowed_layouts = array( 'default', 'contained', 'full-width' );
	$layout          = isset( $_POST['zuri_content_layout'] ) ? sanitize_key( wp_unslash( $_POST['zuri_content_layout'] ) ) : 'default';
	if ( in_array( $layout, $allowed_layouts, true ) ) {
		update_post_meta( $post_id, '_zuri_content_layout', $layout );
	}

	$allowed_sidebars = array( 'default', 'enable', 'disable' );
	$sidebar          = isset( $_POST['zuri_sidebar'] ) ? sanitize_key( wp_unslash( $_POST['zuri_sidebar'] ) ) : 'default';
	if ( in_array( $sidebar, $allowed_sidebars, true ) ) {
		update_post_meta( $post_id, '_zuri_sidebar', $sidebar );
	}
}
add_action( 'save_post', 'zuri_save_page_settings_meta' );
