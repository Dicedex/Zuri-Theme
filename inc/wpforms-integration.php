<?php
/**
 * WPForms integration: auto-creates all 6 ZLG Holdings forms inside
 * WP Admin -> WPForms -> All Forms with exact fields, AJAX submit,
 * notifications, honeypot/antispam, and styled Gold/Obsidian confirmations.
 *
 * When WPForms is active and the mapped form exists, [zgl_form type="..."]
 * renders the live WPForms form automatically; otherwise it falls back cleanly
 * to the built-in zero-plugin AJAX form.
 *
 * @package Zuri-Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Check whether WPForms (Lite or Pro) is installed and active.
 *
 * @return bool
 */
function zuri_is_wpforms_active() {
	return function_exists( 'wpforms' ) || post_type_exists( 'wpforms' );
}

/**
 * Normalize a form type alias ('zk' -> 'kids', 'gh' -> 'home', etc.).
 *
 * @param string $type Raw form type.
 * @return string Canonical key.
 */
function zuri_normalize_form_type( $type ) {
	$map = array(
		'home'    => 'home',
		'gh'      => 'home',
		'kids'    => 'kids',
		'zk'      => 'kids',
		'luxe'    => 'luxe',
		'zl'      => 'luxe',
		'rose'    => 'rose',
		'zr'      => 'rose',
		'zss'     => 'zss',
		'contact' => 'contact',
		'ct'      => 'contact',
	);
	$key = strtolower( trim( $type ) );
	return isset( $map[ $key ] ) ? $map[ $key ] : 'home';
}

/**
 * Return the full WPForms field & settings schema for each of the 6 ZLG forms.
 *
 * @return array<string, array<string, mixed>>
 */
function zuri_get_wpforms_definitions() {
	$terms_url   = zuri_get_page_url( 'terms' );
	$privacy_url = zuri_get_page_url( 'privacy' );
	$terms_label = sprintf(
		'I agree to the <a href="%s" target="_blank" rel="noopener">Terms &amp; Conditions</a> and <a href="%s" target="_blank" rel="noopener">Privacy Policy</a>.',
		esc_url( $terms_url ),
		esc_url( $privacy_url )
	);

	$terms_choice = array(
		'1' => array(
			'label' => $terms_label,
			'value' => 'Yes',
		),
	);

	return array(
		'home' => array(
			'title'       => 'ZLG — General Inquiry',
			'prefix'      => 'GH',
			'submit_text' => 'Send Inquiry',
			'fields'      => array(
				'1' => array( 'id' => '1', 'type' => 'text', 'label' => 'Full Name', 'required' => '1', 'size' => 'large', 'placeholder' => 'e.g., Thandiwe Banda', 'css' => 'wpforms-one-half wpforms-first' ),
				'2' => array( 'id' => '2', 'type' => 'text', 'label' => 'Phone / WhatsApp', 'required' => '1', 'size' => 'large', 'placeholder' => '+27 82 XXX XXXX', 'css' => 'wpforms-one-half' ),
				'3' => array( 'id' => '3', 'type' => 'email', 'label' => 'Email Address', 'required' => '1', 'size' => 'large', 'placeholder' => 'you@example.com', 'css' => 'wpforms-one-half wpforms-first' ),
				'4' => array(
					'id'          => '4',
					'type'        => 'select',
					'label'       => 'Division of Interest',
					'required'    => '1',
					'size'        => 'large',
					'placeholder' => 'Select a division...',
					'css'         => 'wpforms-one-half',
					'choices'     => array(
						'1' => array( 'label' => 'Zuri Kids (School Transport)', 'value' => '' ),
						'2' => array( 'label' => 'Zuri Luxe (Events Coordination)', 'value' => '' ),
						'3' => array( 'label' => 'Zuri Rose (Bespoke Florals)', 'value' => '' ),
						'4' => array( 'label' => 'ZSS (Shuttle Services)', 'value' => '' ),
						'5' => array( 'label' => 'General / Corporate Partnership', 'value' => '' ),
					),
				),
				'5' => array( 'id' => '5', 'type' => 'textarea', 'label' => 'How can we help?', 'required' => '1', 'size' => 'large', 'placeholder' => 'Tell us a bit about your request...' ),
				'6' => array( 'id' => '6', 'type' => 'checkbox', 'label' => 'Agreement', 'label_hide' => '1', 'required' => '1', 'choices' => $terms_choice ),
			),
		),

		'kids' => array(
			'title'       => 'ZLG — Zuri Kids Booking',
			'prefix'      => 'ZK',
			'submit_text' => 'Submit Zuri Kids Booking Request',
			'fields'      => array(
				'1' => array( 'id' => '1', 'type' => 'text', 'label' => 'Parent / Guardian Name', 'required' => '1', 'size' => 'large', 'placeholder' => 'e.g., Lerato Mokoena', 'css' => 'wpforms-one-half wpforms-first' ),
				'2' => array( 'id' => '2', 'type' => 'text', 'label' => 'Phone / WhatsApp', 'required' => '1', 'size' => 'large', 'placeholder' => '+27 82 XXX XXXX', 'css' => 'wpforms-one-half' ),
				'3' => array( 'id' => '3', 'type' => 'email', 'label' => 'Email Address', 'required' => '1', 'size' => 'large', 'placeholder' => 'you@example.com', 'css' => 'wpforms-one-half wpforms-first' ),
				'4' => array( 'id' => '4', 'type' => 'text', 'label' => "Child's Name", 'required' => '1', 'size' => 'large', 'placeholder' => 'e.g., Amahle Mokoena', 'css' => 'wpforms-one-half' ),
				'5' => array( 'id' => '5', 'type' => 'text', 'label' => 'Age / Grade', 'required' => '1', 'size' => 'large', 'placeholder' => 'e.g., 8 yrs / Grade 3', 'css' => 'wpforms-one-half wpforms-first' ),
				'6' => array( 'id' => '6', 'type' => 'text', 'label' => 'School Name', 'required' => '1', 'size' => 'large', 'placeholder' => 'e.g., Sandton Primary School', 'css' => 'wpforms-one-half' ),
				'7' => array( 'id' => '7', 'type' => 'text', 'label' => 'Pickup & Drop-off Area', 'required' => '1', 'size' => 'large', 'placeholder' => 'Neighborhood, street, or landmark' ),
				'8' => array(
					'id'          => '8',
					'type'        => 'select',
					'label'       => 'Trip Type',
					'required'    => '1',
					'size'        => 'large',
					'placeholder' => 'Select trip type...',
					'css'         => 'wpforms-one-half wpforms-first',
					'choices'     => array(
						'1' => array( 'label' => 'Round-Trip (Morning & Afternoon)', 'value' => '' ),
						'2' => array( 'label' => 'One-Way Morning Only', 'value' => '' ),
						'3' => array( 'label' => 'One-Way Afternoon Only', 'value' => '' ),
					),
				),
				'9'  => array( 'id' => '9', 'type' => 'text', 'label' => 'Preferred Start Date', 'required' => '1', 'size' => 'large', 'placeholder' => 'YYYY-MM-DD', 'css' => 'wpforms-one-half' ),
				'10' => array( 'id' => '10', 'type' => 'textarea', 'label' => 'Additional Notes', 'required' => '0', 'size' => 'large', 'placeholder' => 'Allergies, authorized pickup contacts, or special instructions...' ),
				'11' => array(
					'id'         => '11',
					'type'       => 'checkbox',
					'label'      => 'Agreement',
					'label_hide' => '1',
					'required'   => '1',
					'choices'    => array(
						'1' => array(
							'label' => str_replace( 'Policy</a>.', "Policy</a> regarding minors' transport information.", $terms_label ),
							'value' => 'Yes',
						),
					),
				),
			),
		),

		'luxe' => array(
			'title'       => 'ZLG — Zuri Luxe Event Consultation',
			'prefix'      => 'ZL',
			'submit_text' => 'Request Event Consultation',
			'fields'      => array(
				'1' => array( 'id' => '1', 'type' => 'text', 'label' => 'Full Name', 'required' => '1', 'size' => 'large', 'placeholder' => 'e.g., Naledi Dlamini', 'css' => 'wpforms-one-half wpforms-first' ),
				'2' => array( 'id' => '2', 'type' => 'text', 'label' => 'Phone / WhatsApp', 'required' => '1', 'size' => 'large', 'placeholder' => '+27 82 XXX XXXX', 'css' => 'wpforms-one-half' ),
				'3' => array( 'id' => '3', 'type' => 'email', 'label' => 'Email Address', 'required' => '1', 'size' => 'large', 'placeholder' => 'you@example.com', 'css' => 'wpforms-one-half wpforms-first' ),
				'4' => array(
					'id'          => '4',
					'type'        => 'select',
					'label'       => 'Event Type',
					'required'    => '1',
					'size'        => 'large',
					'placeholder' => 'Select event type...',
					'css'         => 'wpforms-one-half',
					'choices'     => array(
						'1' => array( 'label' => 'Wedding', 'value' => '' ),
						'2' => array( 'label' => 'Corporate Gala / Conference', 'value' => '' ),
						'3' => array( 'label' => 'Private Celebration / Birthday', 'value' => '' ),
						'4' => array( 'label' => 'Bridal / Baby Shower', 'value' => '' ),
						'5' => array( 'label' => 'Other', 'value' => '' ),
					),
				),
				'5' => array( 'id' => '5', 'type' => 'text', 'label' => 'Target Event Date', 'required' => '1', 'size' => 'large', 'placeholder' => 'YYYY-MM-DD', 'css' => 'wpforms-one-third wpforms-first' ),
				'6' => array( 'id' => '6', 'type' => 'text', 'label' => 'Venue / Location', 'required' => '1', 'size' => 'large', 'placeholder' => 'City or venue', 'css' => 'wpforms-one-third' ),
				'7' => array( 'id' => '7', 'type' => 'number', 'label' => 'Estimated Guests', 'required' => '1', 'size' => 'large', 'placeholder' => 'e.g., 150', 'css' => 'wpforms-one-third' ),
				'8' => array(
					'id'      => '8',
					'type'    => 'checkbox',
					'label'   => 'Services Needed',
					'choices' => array(
						'1' => array( 'label' => 'Full Planning', 'value' => '' ),
						'2' => array( 'label' => 'Decor & Styling', 'value' => '' ),
						'3' => array( 'label' => 'Catering Coordination', 'value' => '' ),
						'4' => array( 'label' => 'Sound / MC', 'value' => '' ),
						'5' => array( 'label' => 'Bespoke Floral via Zuri Rose', 'value' => '' ),
					),
				),
				'9' => array(
					'id'          => '9',
					'type'        => 'select',
					'label'       => 'Estimated Budget Range',
					'required'    => '1',
					'size'        => 'large',
					'placeholder' => 'Select budget range...',
					'choices'     => array(
						'1' => array( 'label' => 'Standard Package', 'value' => '' ),
						'2' => array( 'label' => 'Mid-Range Custom', 'value' => '' ),
						'3' => array( 'label' => 'Luxury Full-Service', 'value' => '' ),
						'4' => array( 'label' => 'Corporate / Bespoke Quote', 'value' => '' ),
					),
				),
				'10' => array( 'id' => '10', 'type' => 'textarea', 'label' => 'Vision & Event Details', 'required' => '1', 'size' => 'large', 'placeholder' => 'Describe your theme, colors, and priorities...' ),
				'11' => array( 'id' => '11', 'type' => 'checkbox', 'label' => 'Agreement', 'label_hide' => '1', 'required' => '1', 'choices' => $terms_choice ),
			),
		),

		'rose' => array(
			'title'       => 'ZLG — Zuri Rose Floral Order',
			'prefix'      => 'ZR',
			'submit_text' => 'Submit Floral Order Request',
			'fields'      => array(
				'1' => array( 'id' => '1', 'type' => 'text', 'label' => 'Full Name', 'required' => '1', 'size' => 'large', 'placeholder' => 'e.g., Naledi Dlamini', 'css' => 'wpforms-one-half wpforms-first' ),
				'2' => array( 'id' => '2', 'type' => 'text', 'label' => 'Phone / WhatsApp', 'required' => '1', 'size' => 'large', 'placeholder' => '+27 82 XXX XXXX', 'css' => 'wpforms-one-half' ),
				'3' => array( 'id' => '3', 'type' => 'email', 'label' => 'Email Address', 'required' => '1', 'size' => 'large', 'placeholder' => 'you@example.com', 'css' => 'wpforms-one-half wpforms-first' ),
				'4' => array(
					'id'          => '4',
					'type'        => 'select',
					'label'       => 'Occasion',
					'required'    => '1',
					'size'        => 'large',
					'placeholder' => 'Select occasion...',
					'css'         => 'wpforms-one-half',
					'choices'     => array(
						'1' => array( 'label' => 'Wedding', 'value' => '' ),
						'2' => array( 'label' => 'Birthday', 'value' => '' ),
						'3' => array( 'label' => 'Corporate', 'value' => '' ),
						'4' => array( 'label' => 'Sympathy', 'value' => '' ),
						'5' => array( 'label' => 'Anniversary', 'value' => '' ),
						'6' => array( 'label' => 'Other', 'value' => '' ),
					),
				),
				'5' => array( 'id' => '5', 'type' => 'text', 'label' => 'Preferred Colors / Flowers', 'size' => 'large', 'placeholder' => 'e.g., White roses, gold accents', 'css' => 'wpforms-one-half wpforms-first' ),
				'6' => array(
					'id'          => '6',
					'type'        => 'select',
					'label'       => 'Budget Range',
					'required'    => '1',
					'size'        => 'large',
					'placeholder' => 'Select budget...',
					'css'         => 'wpforms-one-half',
					'choices'     => array(
						'1' => array( 'label' => 'Classic Bouquet', 'value' => '' ),
						'2' => array( 'label' => 'Signature Luxury Box', 'value' => '' ),
						'3' => array( 'label' => 'Event / Bulk Arrangement', 'value' => '' ),
						'4' => array( 'label' => 'Custom Quote', 'value' => '' ),
					),
				),
				'7'  => array( 'id' => '7', 'type' => 'text', 'label' => 'Delivery Date', 'required' => '1', 'size' => 'large', 'placeholder' => 'YYYY-MM-DD', 'css' => 'wpforms-one-half wpforms-first' ),
				'8'  => array( 'id' => '8', 'type' => 'text', 'label' => 'Delivery Address', 'required' => '1', 'size' => 'large', 'placeholder' => 'Street / Area / Venue', 'css' => 'wpforms-one-half' ),
				'9'  => array( 'id' => '9', 'type' => 'textarea', 'label' => 'Arrangement Description', 'required' => '1', 'size' => 'large', 'placeholder' => 'Share style, card message, or reference ideas...' ),
				'10' => array( 'id' => '10', 'type' => 'checkbox', 'label' => 'Agreement', 'label_hide' => '1', 'required' => '1', 'choices' => $terms_choice ),
			),
		),

		'zss' => array(
			'title'       => 'ZLG — ZSS Shuttle Booking',
			'prefix'      => 'ZSS',
			'submit_text' => 'Book ZSS Shuttle',
			'fields'      => array(
				'1' => array( 'id' => '1', 'type' => 'text', 'label' => 'Full Name / Company', 'required' => '1', 'size' => 'large', 'placeholder' => 'e.g., Sipho Nkosi or Acme (Pty) Ltd', 'css' => 'wpforms-one-half wpforms-first' ),
				'2' => array( 'id' => '2', 'type' => 'text', 'label' => 'Phone / WhatsApp', 'required' => '1', 'size' => 'large', 'placeholder' => '+27 82 XXX XXXX', 'css' => 'wpforms-one-half' ),
				'3' => array( 'id' => '3', 'type' => 'email', 'label' => 'Email Address', 'required' => '1', 'size' => 'large', 'placeholder' => 'you@example.com', 'css' => 'wpforms-one-half wpforms-first' ),
				'4' => array(
					'id'          => '4',
					'type'        => 'select',
					'label'       => 'Service Type',
					'required'    => '1',
					'size'        => 'large',
					'placeholder' => 'Select service...',
					'css'         => 'wpforms-one-half',
					'choices'     => array(
						'1' => array( 'label' => 'Airport Transfer', 'value' => '' ),
						'2' => array( 'label' => 'Corporate Commute', 'value' => '' ),
						'3' => array( 'label' => 'Private Group Charter', 'value' => '' ),
						'4' => array( 'label' => 'Event Shuttle', 'value' => '' ),
					),
				),
				'5' => array( 'id' => '5', 'type' => 'text', 'label' => 'Pickup Location', 'required' => '1', 'size' => 'large', 'placeholder' => 'e.g., OR Tambo Airport or Sandton', 'css' => 'wpforms-one-half wpforms-first' ),
				'6' => array( 'id' => '6', 'type' => 'text', 'label' => 'Drop-off Location', 'required' => '1', 'size' => 'large', 'placeholder' => 'e.g., Rosebank Hotel or office address', 'css' => 'wpforms-one-half' ),
				'7' => array( 'id' => '7', 'type' => 'text', 'label' => 'Date & Time', 'required' => '1', 'size' => 'large', 'placeholder' => 'YYYY-MM-DD HH:MM', 'css' => 'wpforms-one-third wpforms-first' ),
				'8' => array( 'id' => '8', 'type' => 'number', 'label' => 'Passengers', 'required' => '1', 'size' => 'large', 'placeholder' => 'e.g., 6', 'css' => 'wpforms-one-third' ),
				'9' => array(
					'id'       => '9',
					'type'     => 'select',
					'label'    => 'Trip Type',
					'required' => '1',
					'size'     => 'large',
					'css'      => 'wpforms-one-third',
					'choices'  => array(
						'1' => array( 'label' => 'One-Way', 'value' => '' ),
						'2' => array( 'label' => 'Return', 'value' => '' ),
					),
				),
				'10' => array( 'id' => '10', 'type' => 'textarea', 'label' => 'Special Requests', 'required' => '0', 'size' => 'large', 'placeholder' => 'Flight number, luggage notes, or child seats...' ),
				'11' => array( 'id' => '11', 'type' => 'checkbox', 'label' => 'Agreement', 'label_hide' => '1', 'required' => '1', 'choices' => $terms_choice ),
			),
		),

		'contact' => array(
			'title'       => 'ZLG — Contact Us',
			'prefix'      => 'CT',
			'submit_text' => 'Send Message',
			'fields'      => array(
				'1' => array( 'id' => '1', 'type' => 'text', 'label' => 'Full Name', 'required' => '1', 'size' => 'large', 'placeholder' => 'e.g., Thabo Khumalo', 'css' => 'wpforms-one-half wpforms-first' ),
				'2' => array( 'id' => '2', 'type' => 'text', 'label' => 'Phone / WhatsApp', 'required' => '1', 'size' => 'large', 'placeholder' => '+27 82 XXX XXXX', 'css' => 'wpforms-one-half' ),
				'3' => array( 'id' => '3', 'type' => 'email', 'label' => 'Email Address', 'required' => '1', 'size' => 'large', 'placeholder' => 'you@example.com' ),
				'4' => array( 'id' => '4', 'type' => 'text', 'label' => 'Subject', 'required' => '1', 'size' => 'large', 'placeholder' => 'How can we help you?' ),
				'5' => array( 'id' => '5', 'type' => 'textarea', 'label' => 'Message', 'required' => '1', 'size' => 'large', 'placeholder' => 'Write your message here...' ),
				'6' => array( 'id' => '6', 'type' => 'checkbox', 'label' => 'Agreement', 'label_hide' => '1', 'required' => '1', 'choices' => $terms_choice ),
			),
		),
	);
}

/**
 * Find an existing WPForms post ID by our theme key.
 *
 * @param string $key Canonical form key ('home', 'kids', 'luxe', 'rose', 'zss', 'contact').
 * @return int Post ID or 0.
 */
function zuri_get_wpform_id( $key ) {
	$key = zuri_normalize_form_type( $key );
	$map = get_option( 'zuri_wpforms_map', array() );

	if ( is_array( $map ) && ! empty( $map[ $key ] ) ) {
		$post = get_post( (int) $map[ $key ] );
		if ( $post instanceof WP_Post && 'wpforms' === $post->post_type && 'publish' === $post->post_status ) {
			return (int) $post->ID;
		}
	}

	$found = get_posts(
		array(
			'post_type'      => 'wpforms',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_key'       => '_zuri_wpforms_key',
			'meta_value'     => $key,
		)
	);

	if ( ! empty( $found ) ) {
		$id = (int) $found[0];
		if ( ! is_array( $map ) ) {
			$map = array();
		}
		$map[ $key ] = $id;
		update_option( 'zuri_wpforms_map', $map );
		return $id;
	}

	return 0;
}

/**
 * Create (or update when $force is true) all 6 ZLG Holdings forms inside WPForms.
 *
 * @param bool $force Overwrite existing form JSON definitions if true.
 * @return array{created: int, existing: int, active: bool}
 */
function zuri_create_wpforms( $force = false ) {
	$result = array(
		'created'  => 0,
		'existing' => 0,
		'active'   => zuri_is_wpforms_active(),
	);

	if ( ! $result['active'] ) {
		return $result;
	}

	$defs      = zuri_get_wpforms_definitions();
	$map       = get_option( 'zuri_wpforms_map', array() );
	$recipient = trim( (string) zuri_get_option( 'zuri_notification_email', '' ) );
	if ( ! is_email( $recipient ) ) {
		$recipient = trim( (string) zuri_get_option( 'zuri_email', 'hello@zlgholdings.co.za' ) );
	}
	if ( ! is_email( $recipient ) ) {
		$recipient = 'hello@zlgholdings.co.za';
	}
	if ( ! is_array( $map ) ) {
		$map = array();
	}

	foreach ( $defs as $key => $cfg ) {
		$existing_id = zuri_get_wpform_id( $key );
		if ( $existing_id && ! $force ) {
			$map[ $key ] = $existing_id;
			$result['existing']++;
			continue;
		}

		$post_id = $existing_id;
		if ( ! $post_id ) {
			$post_id = wp_insert_post(
				array(
					'post_title'   => $cfg['title'],
					'post_status'  => 'publish',
					'post_type'    => 'wpforms',
					'post_content' => '{}',
				)
			);
			if ( ! $post_id || is_wp_error( $post_id ) ) {
				continue;
			}
		}

		$next_field_id = count( $cfg['fields'] ) + 1;

		$form_data = array(
			'id'       => (string) $post_id,
			'field_id' => $next_field_id,
			'fields'   => $cfg['fields'],
			'settings' => array(
				'form_title'             => $cfg['title'],
				'form_desc'              => '',
				'form_class'             => 'zgl-wpform',
				'submit_text'            => $cfg['submit_text'],
				'submit_text_processing' => 'Submitting...',
				'submit_class'           => 'zgl-wpform-submit',
				'ajax_submit'            => '1',
				'honeypot'               => '1',
				'antispam'               => '1',
				'notification_enable'    => '1',
				'notifications'          => array(
					'1' => array(
						'email'          => $recipient,
						'subject'        => sprintf( '[ZLG-%s] New %s', $cfg['prefix'], $cfg['title'] ),
						'sender_name'    => get_bloginfo( 'name' ),
						'sender_address' => '{admin_email}',
						'replyto'        => '{field_id="3"}',
						'message'        => '{all_fields}',
					),
				),
				'confirmations'          => array(
					'1' => array(
						'type'           => 'message',
						'message'        => '<div class="zgl-wpform-confirm"><p class="zgl-confirm-eyebrow">Request Received</p><h4 class="zgl-confirm-title">Booking Confirmed</h4><p>Thank you for choosing ZLG Holdings. Our team has received your request and will contact you shortly.</p></div>',
						'message_scroll' => '1',
					),
				),
			),
			'meta'     => array(
				'template' => 'blank',
			),
		);

		wp_update_post(
			array(
				'ID'           => $post_id,
				'post_title'   => $cfg['title'],
				'post_content' => wp_slash( wp_json_encode( $form_data ) ),
			)
		);
		update_post_meta( $post_id, '_zuri_wpforms_key', $key );

		$map[ $key ] = (int) $post_id;
		$result['created']++;
	}

	update_option( 'zuri_wpforms_map', $map );

	return $result;
}

/**
 * Automatically create WPForms forms once WPForms is active in WP Admin.
 */
function zuri_maybe_auto_create_wpforms() {
	if ( ! zuri_is_wpforms_active() ) {
		return;
	}
	if ( get_option( 'zuri_wpforms_seeded_v1' ) ) {
		return;
	}
	zuri_create_wpforms( false );
	update_option( 'zuri_wpforms_seeded_v1', ZURI_THEME_VERSION );
}
add_action( 'admin_init', 'zuri_maybe_auto_create_wpforms', 20 );
