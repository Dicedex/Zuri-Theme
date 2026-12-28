<?php
/**
 * ZLG Inquiries Custom Post Type, admin UI, and AJAX form submission handler.
 *
 * @package Zuri-Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Custom Post Type to store booking & inquiry form submissions in WP Admin.
 */
function zuri_register_inquiry_cpt() {
	register_post_type(
		'zgl_inquiry',
		array(
			'labels' => array(
				'name'          => __( 'ZLG Inquiries', 'zuri-theme' ),
				'singular_name' => __( 'Inquiry', 'zuri-theme' ),
				'menu_name'     => __( 'ZLG Inquiries', 'zuri-theme' ),
				'all_items'     => __( 'All Inquiries', 'zuri-theme' ),
				'view_item'     => __( 'View Inquiry', 'zuri-theme' ),
				'search_items'  => __( 'Search Inquiries', 'zuri-theme' ),
				'not_found'     => __( 'No inquiries found.', 'zuri-theme' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => true,
			'menu_icon'       => 'dashicons-email-alt2',
			'menu_position'   => 25,
			'capability_type' => 'post',
			'capabilities'    => array(
				'create_posts' => 'do_not_allow',
			),
			'map_meta_cap'    => true,
			'supports'        => array( 'title' ),
		)
	);
}
add_action( 'init', 'zuri_register_inquiry_cpt' );

/**
 * Customize admin list table columns for ZLG Inquiries.
 *
 * @param array $columns Default columns.
 * @return array
 */
function zuri_inquiry_columns( $columns ) {
	return array(
		'cb'       => $columns['cb'],
		'title'    => __( 'Reference & Client', 'zuri-theme' ),
		'division' => __( 'Division', 'zuri-theme' ),
		'phone'    => __( 'Phone / WhatsApp', 'zuri-theme' ),
		'email'    => __( 'Email', 'zuri-theme' ),
		'date'     => __( 'Submitted', 'zuri-theme' ),
	);
}
add_filter( 'manage_zgl_inquiry_posts_columns', 'zuri_inquiry_columns' );

/**
 * Render custom column values for ZLG Inquiries.
 *
 * @param string $column  Column key.
 * @param int    $post_id Post ID.
 */
function zuri_inquiry_column_content( $column, $post_id ) {
	$fields = get_post_meta( $post_id, '_zgl_fields', true );
	if ( ! is_array( $fields ) ) {
		$fields = array();
	}

	switch ( $column ) {
		case 'division':
			echo esc_html( get_post_meta( $post_id, '_zgl_division_label', true ) );
			break;
		case 'phone':
			echo esc_html( isset( $fields['Phone / WhatsApp'] ) ? $fields['Phone / WhatsApp'] : '—' );
			break;
		case 'email':
			echo esc_html( isset( $fields['Email'] ) ? $fields['Email'] : '—' );
			break;
	}
}
add_action( 'manage_zgl_inquiry_posts_custom_column', 'zuri_inquiry_column_content', 10, 2 );

/**
 * Add read-only meta box displaying all submitted booking fields in WP Admin.
 */
function zuri_inquiry_add_meta_box() {
	add_meta_box(
		'zgl_inquiry_details',
		__( 'Submission Details', 'zuri-theme' ),
		'zuri_inquiry_render_meta_box',
		'zgl_inquiry',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'zuri_inquiry_add_meta_box' );

/**
 * Render meta box content for a single ZLG Inquiry.
 *
 * @param WP_Post $post Current post.
 */
function zuri_inquiry_render_meta_box( $post ) {
	$ref_code = get_post_meta( $post->ID, '_zgl_ref_code', true );
	$division = get_post_meta( $post->ID, '_zgl_division_label', true );
	$fields   = get_post_meta( $post->ID, '_zgl_fields', true );

	echo '<table class="widefat striped" style="margin-top:8px;"><tbody>';
	echo '<tr><th style="width:220px;"><strong>' . esc_html__( 'Reference Number', 'zuri-theme' ) . '</strong></th><td>' . esc_html( $ref_code ) . '</td></tr>';
	echo '<tr><th><strong>' . esc_html__( 'Division / Form', 'zuri-theme' ) . '</strong></th><td>' . esc_html( $division ) . '</td></tr>';

	if ( is_array( $fields ) ) {
		foreach ( $fields as $label => $value ) {
			echo '<tr><th><strong>' . esc_html( $label ) . '</strong></th><td>' . nl2br( esc_html( $value ) ) . '</td></tr>';
		}
	}

	echo '</tbody></table>';
}

/**
 * Handle AJAX submission for all ZLG Holdings booking and inquiry forms.
 */
function zuri_handle_ajax_form_submission() {
	check_ajax_referer( 'zgl_form_nonce', 'nonce' );

	// Honeypot check: reject silently if filled by a bot.
	if ( ! empty( $_POST['zgl_website_url'] ) ) {
		wp_send_json_error( array( 'message' => __( 'Submission could not be processed.', 'zuri-theme' ) ), 400 );
	}

	$prefix_map = array(
		'GH'  => 'General Inquiry',
		'ZK'  => 'Zuri Kids — School Transport',
		'ZL'  => 'Zuri Luxe — Events Coordination',
		'ZR'  => 'Zuri Rose — Bespoke Florals',
		'ZSS' => 'ZSS — Shuttle Services',
		'CT'  => 'Contact Us',
	);

	$prefix = isset( $_POST['zgl_prefix'] ) ? strtoupper( sanitize_text_field( wp_unslash( $_POST['zgl_prefix'] ) ) ) : 'GH';
	if ( ! isset( $prefix_map[ $prefix ] ) ) {
		$prefix = 'GH';
	}
	$division_label = $prefix_map[ $prefix ];

	$reserved_keys = array( 'action', 'nonce', 'zgl_prefix', 'zgl_key', 'zgl_website_url', 'Terms Accepted', 'Terms_Accepted' );
	$summary       = array();

	foreach ( $_POST as $raw_key => $raw_value ) {
		$clean_key = trim( str_replace( '_', ' ', sanitize_text_field( wp_unslash( $raw_key ) ) ) );

		if ( in_array( $raw_key, $reserved_keys, true ) || in_array( $clean_key, $reserved_keys, true ) ) {
			continue;
		}

		if ( is_array( $raw_value ) ) {
			$sanitized_values = array_filter( array_map( 'sanitize_text_field', wp_unslash( $raw_value ) ) );
			$value            = implode( ', ', $sanitized_values );
		} else {
			$value = sanitize_textarea_field( wp_unslash( $raw_value ) );
		}

		if ( '' !== $value ) {
			$summary[ $clean_key ] = $value;
		}
	}

	if ( empty( $summary ) ) {
		wp_send_json_error( array( 'message' => __( 'Please fill in the required fields before submitting.', 'zuri-theme' ) ), 400 );
	}

	$random_num = wp_rand( 1000, 9999 );
	$ref_code   = sprintf( '#ZLG-%s-%d', $prefix, $random_num );

	$client_name = '';
	foreach ( array( 'Full Name', 'Parent/Guardian Name', 'Full Name / Company' ) as $name_key ) {
		if ( ! empty( $summary[ $name_key ] ) ) {
			$client_name = $summary[ $name_key ];
			break;
		}
	}

	$post_title = $client_name ? sprintf( '%s — %s', $ref_code, $client_name ) : $ref_code;

	$post_id = wp_insert_post(
		array(
			'post_type'   => 'zgl_inquiry',
			'post_status' => 'publish',
			'post_title'  => $post_title,
		)
	);

	if ( $post_id && ! is_wp_error( $post_id ) ) {
		update_post_meta( $post_id, '_zgl_ref_code', $ref_code );
		update_post_meta( $post_id, '_zgl_division_label', $division_label );
		update_post_meta( $post_id, '_zgl_fields', $summary );
	}

	$recipient = trim( (string) zuri_get_option( 'zuri_notification_email', '' ) );
	if ( ! is_email( $recipient ) ) {
		$recipient = trim( (string) zuri_get_option( 'zuri_email', 'hello@zlgholdings.co.za' ) );
	}
	if ( ! is_email( $recipient ) ) {
		$recipient = 'hello@zlgholdings.co.za';
	}
	if ( is_email( $recipient ) ) {
		$email_subject = sprintf( '[%s] New %s Request', $ref_code, $division_label );
		$email_lines   = array(
			sprintf( 'Reference: %s', $ref_code ),
			sprintf( 'Division: %s', $division_label ),
			'',
			'Submission Details:',
			'-------------------',
		);

		foreach ( $summary as $label => $value ) {
			$email_lines[] = sprintf( '%s: %s', $label, $value );
		}

		$headers = array( 'Content-Type: text/plain; charset=UTF-8' );
		if ( ! empty( $summary['Email'] ) && is_email( $summary['Email'] ) ) {
			$headers[] = 'Reply-To: ' . sanitize_email( $summary['Email'] );
		}

		wp_mail( $recipient, $email_subject, implode( "\n", $email_lines ), $headers );
	}

	wp_send_json_success(
		array(
			'refCode' => $ref_code,
			'summary' => $summary,
		)
	);
}
add_action( 'wp_ajax_zgl_submit_form', 'zuri_handle_ajax_form_submission' );
add_action( 'wp_ajax_nopriv_zgl_submit_form', 'zuri_handle_ajax_form_submission' );
