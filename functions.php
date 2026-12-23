<?php
/**
 * Zuri-Theme functions and definitions.
 *
 * @package Zuri-Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ZURI_THEME_VERSION', '1.1.0' );

require_once get_template_directory() . '/inc/shortcodes.php';

/**
 * Set up theme defaults and register support for various WordPress features.
 */
function zuri_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'align-wide' );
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
 * Enqueue styles and scripts.
 */
function zuri_theme_enqueue_assets() {
	// Google Fonts: Cormorant Garamond for display headings.
	wp_enqueue_style(
		'zuri-google-fonts',
		'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&display=swap',
		array(),
		null
	);

	// Font Awesome 6.5.1.
	wp_enqueue_style(
		'zuri-font-awesome',
		'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css',
		array(),
		'6.5.1'
	);

	// Tailwind CSS Play CDN (matches original HTML design tokens).
	wp_enqueue_script(
		'zuri-tailwind',
		'https://cdn.tailwindcss.com',
		array(),
		null,
		false
	);

	$tailwind_config = "tailwind.config = {
		theme: {
			extend: {
				colors: {
					gold: {
						DEFAULT: '#C5A059',
						light: '#D4AF37',
						dark: '#9F7E3D',
						soft: '#F7F1E3'
					},
					obsidian: {
						DEFAULT: '#111111',
						light: '#1C1C1C',
						muted: '#2A2A2A'
					}
				},
				fontFamily: {
					body: ['Calibri', 'Candara', 'Segoe UI', 'Optima', 'Arial', 'sans-serif'],
					display: ['\"Cormorant Garamond\"', 'Georgia', 'Calibri', 'serif']
				}
			}
		}
	};";
	wp_add_inline_script( 'zuri-tailwind', $tailwind_config, 'after' );

	// Main theme stylesheet (cache-busted via filemtime so updates apply immediately).
	$style_path = get_stylesheet_directory() . '/style.css';
	$style_ver  = file_exists( $style_path ) ? (string) filemtime( $style_path ) : ZURI_THEME_VERSION;
	wp_enqueue_style(
		'zuri-theme-style',
		get_stylesheet_uri(),
		array( 'zuri-google-fonts', 'zuri-font-awesome' ),
		$style_ver
	);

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

/**
 * Register widget area (used by sidebar.php on blog/archive templates).
 */
function zuri_theme_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Primary Sidebar', 'zuri-theme' ),
			'id'            => 'primary-sidebar',
			'description'   => __( 'Widgets added here appear on blog posts and default pages with a sidebar.', 'zuri-theme' ),
			'before_widget' => '<section id="%1$s" class="widget bg-white rounded-2xl border border-gray-200 shadow-sm p-6 mb-6 %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="font-display text-2xl font-bold text-obsidian gold-underline pb-2 mb-5">',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'zuri_theme_widgets_init' );

/**
 * Customizer settings for editable ZGL Holdings contact & brand details.
 *
 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
 */
function zuri_theme_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'zuri_contact_section',
		array(
			'title'    => __( 'ZGL Contact & Brand Details', 'zuri-theme' ),
			'priority' => 30,
		)
	);

	$settings = array(
		'zuri_tagline' => array(
			'label'   => __( 'Header Tagline', 'zuri-theme' ),
			'default' => 'Excellence Across Every Division',
			'type'    => 'text',
		),
		'zuri_phone' => array(
			'label'   => __( 'Phone / WhatsApp Display', 'zuri-theme' ),
			'default' => '+260 970 000 000',
			'type'    => 'text',
		),
		'zuri_whatsapp_number' => array(
			'label'   => __( 'WhatsApp Number (digits only, e.g. 260970000000)', 'zuri-theme' ),
			'default' => '260970000000',
			'type'    => 'text',
		),
		'zuri_email' => array(
			'label'   => __( 'Public & Notification Email', 'zuri-theme' ),
			'default' => 'hello@zglholdings.com',
			'type'    => 'email',
		),
		'zuri_hours' => array(
			'label'   => __( 'Operating Hours', 'zuri-theme' ),
			'default' => "Mon – Fri: 07:00 – 18:00\nSat: 08:00 – 14:00 (Events & Shuttles by booking)",
			'type'    => 'textarea',
		),
		'zuri_location' => array(
			'label'   => __( 'Head Office Location', 'zuri-theme' ),
			'default' => 'ZGL Holdings Head Office, Ndola, Zambia',
			'type'    => 'text',
		),
		'zuri_copyright' => array(
			'label'   => __( 'Footer Copyright Text', 'zuri-theme' ),
			'default' => 'ZGL Holdings. All rights reserved.',
			'type'    => 'text',
		),
	);

	foreach ( $settings as $key => $config ) {
		$sanitize = 'sanitize_text_field';
		if ( 'email' === $config['type'] ) {
			$sanitize = 'sanitize_email';
		} elseif ( 'textarea' === $config['type'] ) {
			$sanitize = 'sanitize_textarea_field';
		}

		$wp_customize->add_setting(
			$key,
			array(
				'default'           => $config['default'],
				'sanitize_callback' => $sanitize,
			)
		);

		$wp_customize->add_control(
			$key,
			array(
				'label'   => $config['label'],
				'section' => 'zuri_contact_section',
				'type'    => $config['type'],
			)
		);
	}
}
add_action( 'customize_register', 'zuri_theme_customize_register' );

/**
 * Register Elementor Pro Theme Builder locations (header, footer, single, archive).
 *
 * @param object $elementor_theme_manager Elementor Theme Manager instance.
 */
function zuri_register_elementor_locations( $elementor_theme_manager ) {
	if ( is_object( $elementor_theme_manager ) && method_exists( $elementor_theme_manager, 'register_all_core_location' ) ) {
		$elementor_theme_manager->register_all_core_location();
	}
}
add_action( 'elementor/theme/register_locations', 'zuri_register_elementor_locations' );

/**
 * Determine whether the current page is being edited with or built by Elementor.
 *
 * @param int|null $post_id Optional post ID. Defaults to current post ID.
 * @return bool
 */
function zuri_is_elementor_page( $post_id = null ) {
	if ( isset( $_GET['elementor-preview'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return true;
	}

	if ( did_action( 'elementor/loaded' ) && class_exists( '\Elementor\Plugin' ) ) {
		$plugin = \Elementor\Plugin::$instance;
		if ( isset( $plugin->editor ) && method_exists( $plugin->editor, 'is_edit_mode' ) && $plugin->editor->is_edit_mode() ) {
			return true;
		}
		if ( isset( $plugin->preview ) && method_exists( $plugin->preview, 'is_preview_mode' ) && $plugin->preview->is_preview_mode() ) {
			return true;
		}
	}

	$id = $post_id ? (int) $post_id : (int) get_the_ID();
	if ( ! $id ) {
		return false;
	}

	if ( 'builder' === get_post_meta( $id, '_elementor_edit_mode', true ) ) {
		return true;
	}

	if ( did_action( 'elementor/loaded' ) && class_exists( '\Elementor\Plugin' ) ) {
		$document = \Elementor\Plugin::$instance->documents->get( $id );
		if ( $document && method_exists( $document, 'is_built_with_elementor' ) && $document->is_built_with_elementor() ) {
			return true;
		}
	}

	return false;
}

/**
 * Resolve the permalink for a ZGL page slug, falling back gracefully.
 *
 * @param string $slug Page slug ('home', 'zuri-kids', etc.).
 * @return string URL.
 */
function zuri_get_page_url( $slug ) {
	if ( 'home' === $slug || '' === $slug ) {
		return home_url( '/' );
	}

	$page = get_page_by_path( $slug );
	if ( $page instanceof WP_Post && 'publish' === $page->post_status ) {
		return get_permalink( $page );
	}

	return home_url( '/' . trim( $slug, '/' ) . '/' );
}

/**
 * Helper to check if the current request matches a given page slug.
 *
 * @param string $slug Page slug.
 * @return bool
 */
function zuri_is_current_slug( $slug ) {
	if ( 'home' === $slug ) {
		return is_front_page();
	}
	return is_page( $slug );
}

/**
 * Filter wp_nav_menu link attributes so primary nav items get the gold underline styles.
 *
 * @param array    $atts Anchor attributes.
 * @param WP_Post  $item Menu item.
 * @param stdClass $args Menu arguments.
 * @return array
 */
function zuri_nav_link_attributes( $atts, $item, $args ) {
	if ( isset( $args->theme_location ) && 'primary' === $args->theme_location ) {
		if ( isset( $args->menu_class ) && strpos( $args->menu_class, 'zuri-mobile-nav' ) !== false ) {
			$active        = ( in_array( 'current-menu-item', (array) $item->classes, true ) || in_array( 'current_page_item', (array) $item->classes, true ) ) ? ' text-gold-light bg-obsidian' : ' text-white';
			$atts['class'] = 'block w-full text-left px-4 py-3 rounded-lg hover:bg-obsidian hover:text-gold-light font-semibold' . $active;
			return $atts;
		}
		$is_contact = false;
		if ( ! empty( $item->title ) && stripos( $item->title, 'contact' ) !== false ) {
			$is_contact = true;
		}
		if ( in_array( 'zuri-cta', (array) $item->classes, true ) || $is_contact ) {
			$atts['class'] = 'ml-2 px-5 py-2.5 rounded-full bg-gold hover:bg-gold-light text-obsidian font-bold transition-all shadow-md inline-block';
		} else {
			$active        = ( in_array( 'current-menu-item', (array) $item->classes, true ) || in_array( 'current_page_item', (array) $item->classes, true ) ) ? ' active-link' : '';
			$atts['class'] = 'nav-link relative py-1 text-white hover:text-gold-light transition-colors' . $active;
		}
	} elseif ( isset( $args->theme_location ) && strpos( $args->theme_location, 'footer-' ) === 0 ) {
		$atts['class'] = 'hover:text-gold-light transition-colors';
	}
	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'zuri_nav_link_attributes', 10, 3 );

/**
 * Default desktop navigation fallback when no WP menu is assigned to 'primary'.
 */
function zuri_default_primary_menu() {
	$items = array(
		'home'      => __( 'Home', 'zuri-theme' ),
		'zuri-kids' => __( 'Zuri Kids', 'zuri-theme' ),
		'zuri-luxe' => __( 'Zuri Luxe', 'zuri-theme' ),
		'zuri-rose' => __( 'Zuri Rose', 'zuri-theme' ),
		'zss'       => __( 'ZSS Shuttle', 'zuri-theme' ),
		'about'     => __( 'About', 'zuri-theme' ),
	);

	foreach ( $items as $slug => $label ) {
		$active_class = zuri_is_current_slug( $slug ) ? ' active-link' : '';
		printf(
			'<a href="%s" class="nav-link relative py-1 text-white hover:text-gold-light transition-colors%s">%s</a>',
			esc_url( zuri_get_page_url( $slug ) ),
			esc_attr( $active_class ),
			esc_html( $label )
		);
	}

	printf(
		'<a href="%s" class="ml-2 px-5 py-2.5 rounded-full bg-gold hover:bg-gold-light text-obsidian font-bold transition-all shadow-md">%s</a>',
		esc_url( zuri_get_page_url( 'contact' ) ),
		esc_html__( 'Contact Us', 'zuri-theme' )
	);
}

/**
 * Default mobile navigation fallback when no WP menu is assigned to 'primary'.
 */
function zuri_default_mobile_menu() {
	$items = array(
		'home'      => __( 'Home', 'zuri-theme' ),
		'zuri-kids' => __( 'Zuri Kids — School Transport', 'zuri-theme' ),
		'zuri-luxe' => __( 'Zuri Luxe — Events Coordination', 'zuri-theme' ),
		'zuri-rose' => __( 'Zuri Rose — Bespoke Florals', 'zuri-theme' ),
		'zss'       => __( 'ZSS — Shuttle Services', 'zuri-theme' ),
		'about'     => __( 'About Us', 'zuri-theme' ),
		'contact'   => __( 'Contact Us', 'zuri-theme' ),
	);

	foreach ( $items as $slug => $label ) {
		$active_class = zuri_is_current_slug( $slug ) ? ' text-gold-light bg-obsidian' : ' text-white';
		printf(
			'<a href="%s" class="block w-full text-left px-4 py-3 rounded-lg hover:bg-obsidian hover:text-gold-light font-semibold%s">%s</a>',
			esc_url( zuri_get_page_url( $slug ) ),
			esc_attr( $active_class ),
			esc_html( $label )
		);
	}
}

/**
 * Automatically create required ZGL Holdings pages upon theme activation if missing.
 */
function zuri_theme_create_default_pages() {
	$pages = array(
		'home' => array(
			'title'    => 'Home',
			'template' => 'default',
		),
		'zuri-kids' => array(
			'title'    => 'Zuri Kids',
			'template' => 'page-zuri-kids.php',
		),
		'zuri-luxe' => array(
			'title'    => 'Zuri Luxe',
			'template' => 'page-zuri-luxe.php',
		),
		'zuri-rose' => array(
			'title'    => 'Zuri Rose',
			'template' => 'page-zuri-rose.php',
		),
		'zss' => array(
			'title'    => 'ZSS Shuttle',
			'template' => 'page-zss.php',
		),
		'about' => array(
			'title'    => 'About Us',
			'template' => 'page-about.php',
		),
		'contact' => array(
			'title'    => 'Contact Us',
			'template' => 'page-contact.php',
		),
		'terms' => array(
			'title'    => 'Terms & Conditions',
			'template' => 'page-terms.php',
		),
		'privacy' => array(
			'title'    => 'Privacy Policy',
			'template' => 'page-privacy.php',
		),
	);

	$home_id = 0;

	foreach ( $pages as $slug => $config ) {
		$existing = get_page_by_path( $slug );
		if ( $existing instanceof WP_Post ) {
			if ( 'home' === $slug ) {
				$home_id = $existing->ID;
			}
			continue;
		}

		$page_id = wp_insert_post(
			array(
				'post_title'   => $config['title'],
				'post_name'    => $slug,
				'post_status'  => 'publish',
				'post_type'    => 'page',
				'post_content' => '',
			)
		);

		if ( $page_id && ! is_wp_error( $page_id ) ) {
			if ( 'default' !== $config['template'] ) {
				update_post_meta( $page_id, '_wp_page_template', $config['template'] );
			}
			if ( 'home' === $slug ) {
				$home_id = $page_id;
			}
		}
	}

	// Set static front page only if the user hasn't configured one yet.
	if ( $home_id && 'posts' === get_option( 'show_on_front' ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home_id );
	}
}
add_action( 'after_switch_theme', 'zuri_theme_create_default_pages' );

/**
 * Register Custom Post Type to store booking & inquiry form submissions in WP Admin.
 */
function zuri_register_inquiry_cpt() {
	register_post_type(
		'zgl_inquiry',
		array(
			'labels' => array(
				'name'          => __( 'ZGL Inquiries', 'zuri-theme' ),
				'singular_name' => __( 'Inquiry', 'zuri-theme' ),
				'menu_name'     => __( 'ZGL Inquiries', 'zuri-theme' ),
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
 * Customize admin list table columns for ZGL Inquiries.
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
 * Render custom column values for ZGL Inquiries.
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
 * Render meta box content for a single ZGL Inquiry.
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
 * Handle AJAX submission for all ZGL Holdings booking and inquiry forms.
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
		// WordPress converts spaces in form field names to underscores in $_POST; decode clean label.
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
	$ref_code   = sprintf( '#ZGL-%s-%d', $prefix, $random_num );

	// Determine client name for admin post title.
	$client_name = '';
	foreach ( array( 'Full Name', 'Parent/Guardian Name', 'Full Name / Company' ) as $name_key ) {
		if ( ! empty( $summary[ $name_key ] ) ) {
			$client_name = $summary[ $name_key ];
			break;
		}
	}

	$post_title = $client_name ? sprintf( '%s — %s', $ref_code, $client_name ) : $ref_code;

	// Save submission to WordPress database as a Custom Post Type.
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

	// Send email notification to the configured email (or WP admin email).
	$recipient = get_theme_mod( 'zuri_email', get_option( 'admin_email' ) );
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
