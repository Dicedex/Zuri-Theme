<?php
/**
 * Astra/Kadence-style WordPress Customizer panels for editing every section,
 * color, font, image, header, footer, and page setting without touching code.
 *
 * @package Zuri-Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Helper to register a Customizer control + setting concisely.
 *
 * @param WP_Customize_Manager $wp_customize Customizer object.
 * @param string               $id           Setting ID.
 * @param string               $section      Section ID.
 * @param string               $label        Control label.
 * @param mixed                $default      Default value.
 * @param string               $type         Control type (text, textarea, email, url, number, checkbox, select, color, image).
 * @param array                $extra        Optional extra control args (choices, input_attrs, description).
 */
function zuri_add_customizer_control( $wp_customize, $id, $section, $label, $default, $type = 'text', $extra = array() ) {
	switch ( $type ) {
		case 'color':
			$sanitize = 'sanitize_hex_color';
			break;
		case 'email':
			$sanitize = 'sanitize_email';
			break;
		case 'url':
		case 'image':
			$sanitize = 'esc_url_raw';
			break;
		case 'textarea':
			$sanitize = 'sanitize_textarea_field';
			break;
		case 'number':
			$sanitize = 'absint';
			break;
		case 'checkbox':
			$sanitize = 'zuri_sanitize_checkbox';
			break;
		default:
			$sanitize = 'sanitize_text_field';
			break;
	}

	$wp_customize->add_setting(
		$id,
		array(
			'default'           => $default,
			'sanitize_callback' => $sanitize,
		)
	);

	$control_args = array_merge(
		array(
			'label'   => $label,
			'section' => $section,
			'type'    => $type,
		),
		$extra
	);

	if ( 'color' === $type ) {
		$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $id, $control_args ) );
	} elseif ( 'image' === $type ) {
		unset( $control_args['type'] );
		$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, $id, $control_args ) );
	} else {
		$wp_customize->add_control( $id, $control_args );
	}
}

/**
 * Sanitize checkbox value.
 *
 * @param mixed $checked Input value.
 * @return bool
 */
function zuri_sanitize_checkbox( $checked ) {
	return ( isset( $checked ) && true == $checked );
}

/**
 * Register all Zuri-Theme Customizer panels, sections, and controls.
 *
 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
 */
function zuri_theme_customize_register( $wp_customize ) {
	// =========================================================================
	// 1. GLOBAL DESIGN PANEL (Colors, Typography, Layout)
	// =========================================================================
	$wp_customize->add_panel(
		'zuri_panel_global',
		array(
			'title'    => __( 'Global Design', 'zuri-theme' ),
			'priority' => 25,
		)
	);

	// Colors.
	$wp_customize->add_section(
		'zuri_section_colors',
		array(
			'title' => __( 'Brand Colors', 'zuri-theme' ),
			'panel' => 'zuri_panel_global',
		)
	);
	$colors = array(
		'zuri_color_gold'           => array( __( 'Primary Gold', 'zuri-theme' ), '#C5A059' ),
		'zuri_color_gold_light'     => array( __( 'Gold Light (Hover / Accent)', 'zuri-theme' ), '#D4AF37' ),
		'zuri_color_gold_dark'      => array( __( 'Gold Dark (Text Links)', 'zuri-theme' ), '#9F7E3D' ),
		'zuri_color_gold_soft'      => array( __( 'Gold Soft Tint', 'zuri-theme' ), '#F7F1E3' ),
		'zuri_color_obsidian'       => array( __( 'Obsidian / Dark Surface', 'zuri-theme' ), '#111111' ),
		'zuri_color_obsidian_light' => array( __( 'Obsidian Light', 'zuri-theme' ), '#1C1C1C' ),
		'zuri_color_bg'             => array( __( 'Page Background', 'zuri-theme' ), '#FAFAFA' ),
		'zuri_color_text'           => array( __( 'Body Text', 'zuri-theme' ), '#111111' ),
	);
	foreach ( $colors as $id => $cfg ) {
		zuri_add_customizer_control( $wp_customize, $id, 'zuri_section_colors', $cfg[0], $cfg[1], 'color' );
	}

	// Typography.
	$wp_customize->add_section(
		'zuri_section_typography',
		array(
			'title' => __( 'Typography', 'zuri-theme' ),
			'panel' => 'zuri_panel_global',
		)
	);
	$font_choices = array();
	foreach ( zuri_get_font_choices() as $key => $font ) {
		$font_choices[ $key ] = $font['label'];
	}
	zuri_add_customizer_control( $wp_customize, 'zuri_font_heading', 'zuri_section_typography', __( 'Display / Heading Font', 'zuri-theme' ), 'cormorant', 'select', array( 'choices' => $font_choices ) );
	zuri_add_customizer_control( $wp_customize, 'zuri_font_body', 'zuri_section_typography', __( 'Body Font', 'zuri-theme' ), 'calibri', 'select', array( 'choices' => $font_choices ) );
	zuri_add_customizer_control(
		$wp_customize,
		'zuri_base_font_size',
		'zuri_section_typography',
		__( 'Base Font Size (px)', 'zuri-theme' ),
		16,
		'number',
		array( 'input_attrs' => array( 'min' => 13, 'max' => 22, 'step' => 1 ) )
	);

	// Layout.
	$wp_customize->add_section(
		'zuri_section_layout',
		array(
			'title' => __( 'Container & Layout', 'zuri-theme' ),
			'panel' => 'zuri_panel_global',
		)
	);
	zuri_add_customizer_control(
		$wp_customize,
		'zuri_container_width',
		'zuri_section_layout',
		__( 'Max Container Width (px)', 'zuri-theme' ),
		1280,
		'number',
		array( 'input_attrs' => array( 'min' => 960, 'max' => 1600, 'step' => 20 ) )
	);

	// SEO & Social Sharing fallback.
	$wp_customize->add_section(
		'zuri_section_seo',
		array(
			'title'       => __( 'SEO & Social Sharing Fallback', 'zuri-theme' ),
			'panel'       => 'zuri_panel_global',
			'description' => __( 'Used automatically for WhatsApp/Facebook previews when Yoast, Rank Math, AIOSEO, or SEOPress is not active.', 'zuri-theme' ),
		)
	);
	zuri_add_customizer_control(
		$wp_customize,
		'zuri_meta_description',
		'zuri_section_seo',
		__( 'Default Meta Description', 'zuri-theme' ),
		'ZLG Holdings — safe school transport (Zuri Kids), luxury event coordination (Zuri Luxe), bespoke florals (Zuri Rose), and executive shuttle services (ZSS).',
		'textarea'
	);
	zuri_add_customizer_control(
		$wp_customize,
		'zuri_og_image',
		'zuri_section_seo',
		__( 'Default Social Share Image (1200×630 recommended)', 'zuri-theme' ),
		'',
		'image'
	);

	// =========================================================================
	// 2. HEADER, FOOTER & CONTACT PANEL
	// =========================================================================
	$wp_customize->add_panel(
		'zuri_panel_header_footer',
		array(
			'title'    => __( 'Header, Footer & Contact', 'zuri-theme' ),
			'priority' => 26,
		)
	);

	// Header.
	$wp_customize->add_section(
		'zuri_section_header',
		array(
			'title' => __( 'Header Settings', 'zuri-theme' ),
			'panel' => 'zuri_panel_header_footer',
		)
	);
	zuri_add_customizer_control( $wp_customize, 'zuri_brand_primary', 'zuri_section_header', __( 'Brand Name (White Part)', 'zuri-theme' ), 'ZLG', 'text' );
	zuri_add_customizer_control( $wp_customize, 'zuri_brand_accent', 'zuri_section_header', __( 'Brand Name (Gold Part)', 'zuri-theme' ), 'HOLDINGS', 'text' );
	zuri_add_customizer_control( $wp_customize, 'zuri_tagline', 'zuri_section_header', __( 'Header Tagline', 'zuri-theme' ), 'All things Beautiful', 'text' );
	zuri_add_customizer_control( $wp_customize, 'zuri_sticky_header', 'zuri_section_header', __( 'Enable Sticky Header', 'zuri-theme' ), true, 'checkbox' );
	zuri_add_customizer_control( $wp_customize, 'zuri_header_cta_text', 'zuri_section_header', __( 'Header Button Text (blank to hide)', 'zuri-theme' ), 'Contact Us', 'text' );
	zuri_add_customizer_control( $wp_customize, 'zuri_header_cta_url', 'zuri_section_header', __( 'Header Button Custom URL (blank = Contact page)', 'zuri-theme' ), '', 'url' );

	// Footer.
	$wp_customize->add_section(
		'zuri_section_footer',
		array(
			'title' => __( 'Footer Settings', 'zuri-theme' ),
			'panel' => 'zuri_panel_header_footer',
		)
	);
	zuri_add_customizer_control( $wp_customize, 'zuri_footer_description', 'zuri_section_footer', __( 'Footer Brand Description', 'zuri-theme' ), 'Delivering excellence across school transport, luxury event coordination, bespoke florals, and executive shuttle services.', 'textarea' );
	zuri_add_customizer_control( $wp_customize, 'zuri_footer_col1_title', 'zuri_section_footer', __( 'Column 1 Heading', 'zuri-theme' ), 'Our Divisions', 'text' );
	zuri_add_customizer_control( $wp_customize, 'zuri_footer_col2_title', 'zuri_section_footer', __( 'Column 2 Heading', 'zuri-theme' ), 'Company', 'text' );
	zuri_add_customizer_control( $wp_customize, 'zuri_footer_col3_title', 'zuri_section_footer', __( 'Column 3 Heading', 'zuri-theme' ), 'Legal', 'text' );
	zuri_add_customizer_control( $wp_customize, 'zuri_copyright', 'zuri_section_footer', __( 'Footer Copyright Text', 'zuri-theme' ), 'ZLG Holdings (Pty) Ltd. All rights reserved.', 'text' );
	zuri_add_customizer_control( $wp_customize, 'zuri_footer_credit', 'zuri_section_footer', __( 'Footer Right-Side Note', 'zuri-theme' ), 'Crafted with elegance in Gold, White & Black.', 'text' );

	// Contact details.
	$wp_customize->add_section(
		'zuri_contact_section',
		array(
			'title' => __( 'Contact & Inquiry Settings', 'zuri-theme' ),
			'panel' => 'zuri_panel_header_footer',
		)
	);
	zuri_add_customizer_control( $wp_customize, 'zuri_phone', 'zuri_contact_section', __( 'Phone / WhatsApp Display', 'zuri-theme' ), '+27 83 285 8142', 'text' );
	zuri_add_customizer_control(
		$wp_customize,
		'zuri_whatsapp_number',
		'zuri_contact_section',
		__( 'WhatsApp Number (digits only)', 'zuri-theme' ),
		'27832858142',
		'text',
		array( 'description' => __( 'Enter country code + number without + or leading 0 (e.g. 27832858142). Updates both the floating WhatsApp button and Contact page.', 'zuri-theme' ) )
	);
	zuri_add_customizer_control( $wp_customize, 'zuri_email', 'zuri_contact_section', __( 'Public Contact Email', 'zuri-theme' ), 'hello@zlgholdings.co.za', 'email' );
	zuri_add_customizer_control( $wp_customize, 'zuri_notification_email', 'zuri_contact_section', __( 'Form Notification Email (blank = Public Email)', 'zuri-theme' ), 'hello@zlgholdings.co.za', 'email' );
	zuri_add_customizer_control( $wp_customize, 'zuri_hours', 'zuri_contact_section', __( 'Operating Hours', 'zuri-theme' ), "Mon – Fri: 07:00 – 18:00\nSat: 08:00 – 14:00 (Events & Shuttles by booking)", 'textarea' );
	zuri_add_customizer_control( $wp_customize, 'zuri_location', 'zuri_contact_section', __( 'Head Office Location', 'zuri-theme' ), 'ZLG Holdings Head Office, Ndola, Zambia', 'text' );
	zuri_add_customizer_control( $wp_customize, 'zuri_whatsapp_float_show', 'zuri_contact_section', __( 'Show Floating WhatsApp Button', 'zuri-theme' ), true, 'checkbox' );
	zuri_add_customizer_control( $wp_customize, 'zuri_whatsapp_message', 'zuri_contact_section', __( 'WhatsApp Pre-filled Message', 'zuri-theme' ), 'Hello ZLG Holdings, I would like to inquire about your services.', 'text' );

	// Social Media Links.
	$wp_customize->add_section(
		'zuri_section_social',
		array(
			'title'       => __( 'Social Media Links', 'zuri-theme' ),
			'panel'       => 'zuri_panel_header_footer',
			'description' => __( 'Leave a field blank to hide that icon from the footer.', 'zuri-theme' ),
		)
	);
	zuri_add_customizer_control( $wp_customize, 'zuri_social_instagram', 'zuri_section_social', __( 'Instagram URL', 'zuri-theme' ), '', 'url' );
	zuri_add_customizer_control( $wp_customize, 'zuri_social_facebook', 'zuri_section_social', __( 'Facebook URL', 'zuri-theme' ), '', 'url' );
	zuri_add_customizer_control( $wp_customize, 'zuri_social_tiktok', 'zuri_section_social', __( 'TikTok URL', 'zuri-theme' ), '', 'url' );
	zuri_add_customizer_control( $wp_customize, 'zuri_social_linkedin', 'zuri_section_social', __( 'LinkedIn URL', 'zuri-theme' ), '', 'url' );

	// =========================================================================
	// 3. HOME PAGE PANEL
	// =========================================================================
	$wp_customize->add_panel(
		'zuri_panel_home',
		array(
			'title'    => __( 'Home Page Sections', 'zuri-theme' ),
			'priority' => 27,
		)
	);

	// Hero.
	$wp_customize->add_section( 'zuri_home_hero', array( 'title' => __( 'Hero Section', 'zuri-theme' ), 'panel' => 'zuri_panel_home' ) );
	zuri_add_customizer_control( $wp_customize, 'zuri_home_hero_badge', 'zuri_home_hero', __( 'Badge Text', 'zuri-theme' ), 'Multi-Service Excellence', 'text' );
	zuri_add_customizer_control( $wp_customize, 'zuri_home_hero_title', 'zuri_home_hero', __( 'Headline', 'zuri-theme' ), 'Refined Mobility, Bespoke Florals & Unforgettable', 'text' );
	zuri_add_customizer_control( $wp_customize, 'zuri_home_hero_accent', 'zuri_home_hero', __( 'Headline Gold Highlight Word', 'zuri-theme' ), 'Experiences', 'text' );
	zuri_add_customizer_control( $wp_customize, 'zuri_home_hero_subtitle', 'zuri_home_hero', __( 'Subtitle', 'zuri-theme' ), 'Welcome to ZLG Holdings — home to four dedicated divisions delivering safe school transport, luxury event coordination, artisan floral arrangements, and executive shuttle services.', 'textarea' );
	zuri_add_customizer_control( $wp_customize, 'zuri_home_hero_image', 'zuri_home_hero', __( 'Hero Background Image', 'zuri-theme' ), 'https://picsum.photos/seed/zgl-luxury-corporate/1600/850', 'image' );
	zuri_add_customizer_control( $wp_customize, 'zuri_home_hero_buttons', 'zuri_home_hero', __( 'Show Division Quick-Jump Buttons', 'zuri-theme' ), true, 'checkbox' );

	// 4 Division Cards.
	$wp_customize->add_section( 'zuri_home_cards', array( 'title' => __( 'Signature Services (4 Cards)', 'zuri-theme' ), 'panel' => 'zuri_panel_home' ) );
	zuri_add_customizer_control( $wp_customize, 'zuri_home_cards_eyebrow', 'zuri_home_cards', __( 'Eyebrow Text', 'zuri-theme' ), 'Our Four Divisions', 'text' );
	zuri_add_customizer_control( $wp_customize, 'zuri_home_cards_heading', 'zuri_home_cards', __( 'Section Heading', 'zuri-theme' ), 'Signature Services', 'text' );
	zuri_add_customizer_control( $wp_customize, 'zuri_home_cards_intro', 'zuri_home_cards', __( 'Section Intro', 'zuri-theme' ), 'Explore each specialized division and submit your tailored booking or inquiry directly online.', 'textarea' );

	$card_defaults = array(
		1 => array( 'Zuri Kids', 'Transport', 'Safe, vetted, door-to-door school transport giving parents complete peace of mind every morning and afternoon.', 'Explore & Book', 'https://picsum.photos/seed/zuri-kids-school/600/400' ),
		2 => array( 'Zuri Luxe Interiors & Events', 'Interiors & Events', 'Bespoke interior styling and end-to-end event coordination for weddings, corporate galas, and private celebrations.', 'Explore & Book', 'https://picsum.photos/seed/zuri-luxe-events/600/400' ),
		3 => array( 'Zuri Rose', 'Florals', 'Custom luxury bouquets, wedding florals, and corporate installations crafted fresh to tell your story.', 'Order & Quote', 'https://picsum.photos/seed/zuri-rose-florals/600/400' ),
		4 => array( 'Zuri Shuttle Services', 'Shuttle', 'Executive airport transfers, corporate commutes, and private group charter shuttles focused on punctuality and comfort.', 'Book Shuttle', 'https://picsum.photos/seed/zss-shuttle-van/600/400' ),
	);
	foreach ( $card_defaults as $i => $d ) {
		zuri_add_customizer_control( $wp_customize, "zuri_home_card_{$i}_title", 'zuri_home_cards', sprintf( __( 'Card %d: Title', 'zuri-theme' ), $i ), $d[0], 'text' );
		zuri_add_customizer_control( $wp_customize, "zuri_home_card_{$i}_badge", 'zuri_home_cards', sprintf( __( 'Card %d: Badge', 'zuri-theme' ), $i ), $d[1], 'text' );
		zuri_add_customizer_control( $wp_customize, "zuri_home_card_{$i}_desc", 'zuri_home_cards', sprintf( __( 'Card %d: Description', 'zuri-theme' ), $i ), $d[2], 'textarea' );
		zuri_add_customizer_control( $wp_customize, "zuri_home_card_{$i}_btn", 'zuri_home_cards', sprintf( __( 'Card %d: Button Label', 'zuri-theme' ), $i ), $d[3], 'text' );
		zuri_add_customizer_control( $wp_customize, "zuri_home_card_{$i}_img", 'zuri_home_cards', sprintf( __( 'Card %d: Image', 'zuri-theme' ), $i ), $d[4], 'image' );
	}

	// Trust Strip.
	$wp_customize->add_section( 'zuri_home_trust', array( 'title' => __( 'Trust Strip (4 Pillars)', 'zuri-theme' ), 'panel' => 'zuri_panel_home' ) );
	zuri_add_customizer_control( $wp_customize, 'zuri_home_trust_show', 'zuri_home_trust', __( 'Show Trust Strip', 'zuri-theme' ), true, 'checkbox' );
	$trust_defaults = array(
		1 => array( 'fa-shield-halved', 'Safety First', 'Vetted drivers, strict protocols, and reliable oversight.' ),
		2 => array( 'fa-crown', 'Excellence', 'High corporate standards across every touchpoint.' ),
		3 => array( 'fa-gem', 'Bespoke Quality', 'Tailored solutions built around your exact vision.' ),
		4 => array( 'fa-clock', 'Reliability', 'On-time execution you can count on every single day.' ),
	);
	foreach ( $trust_defaults as $i => $t ) {
		zuri_add_customizer_control( $wp_customize, "zuri_trust_{$i}_icon", 'zuri_home_trust', sprintf( __( 'Pillar %d: Font Awesome Icon Class', 'zuri-theme' ), $i ), $t[0], 'text' );
		zuri_add_customizer_control( $wp_customize, "zuri_trust_{$i}_title", 'zuri_home_trust', sprintf( __( 'Pillar %d: Title', 'zuri-theme' ), $i ), $t[1], 'text' );
		zuri_add_customizer_control( $wp_customize, "zuri_trust_{$i}_desc", 'zuri_home_trust', sprintf( __( 'Pillar %d: Description', 'zuri-theme' ), $i ), $t[2], 'text' );
	}

	// Inquiry Form Section.
	$wp_customize->add_section( 'zuri_home_form', array( 'title' => __( 'Quick Inquiry Section', 'zuri-theme' ), 'panel' => 'zuri_panel_home' ) );
	zuri_add_customizer_control( $wp_customize, 'zuri_home_form_show', 'zuri_home_form', __( 'Show Quick Inquiry Form', 'zuri-theme' ), true, 'checkbox' );
	zuri_add_customizer_control( $wp_customize, 'zuri_home_form_heading', 'zuri_home_form', __( 'Form Heading', 'zuri-theme' ), 'Quick General Inquiry', 'text' );
	zuri_add_customizer_control( $wp_customize, 'zuri_home_form_subtitle', 'zuri_home_form', __( 'Form Subtitle', 'zuri-theme' ), 'Not sure which division fits best? Send us a quick message and our team will direct you.', 'textarea' );

	// =========================================================================
	// 4. DIVISION & COMPANY PAGES PANEL
	// =========================================================================
	$wp_customize->add_panel(
		'zuri_panel_pages',
		array(
			'title'    => __( 'Division & Company Pages', 'zuri-theme' ),
			'priority' => 28,
		)
	);

	// Zuri Kids.
	$wp_customize->add_section( 'zuri_page_kids', array( 'title' => __( 'Zuri Kids Page', 'zuri-theme' ), 'panel' => 'zuri_panel_pages' ) );
	zuri_add_customizer_control( $wp_customize, 'zuri_zk_hero_img', 'zuri_page_kids', __( 'Hero Background Image', 'zuri-theme' ), 'https://picsum.photos/seed/zuri-kids-hero/1600/600', 'image' );
	zuri_add_customizer_control( $wp_customize, 'zuri_zk_hero_sub', 'zuri_page_kids', __( 'Hero Subtitle', 'zuri-theme' ), "Trusted, punctual, and carefully supervised door-to-door school runs designed around your child's safety and comfort.", 'textarea' );
	zuri_add_customizer_control( $wp_customize, 'zuri_zk_heading', 'zuri_page_kids', __( 'Left Column Heading', 'zuri-theme' ), 'Safety You Can Trust', 'text' );
	zuri_add_customizer_control( $wp_customize, 'zuri_zk_intro', 'zuri_page_kids', __( 'Left Column Intro', 'zuri-theme' ), 'We treat every child in our care as family. From background-checked drivers to live journey monitoring, Zuri Kids removes the stress of the daily school run.', 'textarea' );
	zuri_add_customizer_control( $wp_customize, 'zuri_zk_side_img', 'zuri_page_kids', __( 'Feature Image', 'zuri-theme' ), 'https://picsum.photos/seed/zuri-kids-bus-inside/800/500', 'image' );
	zuri_add_customizer_control( $wp_customize, 'zuri_zk_form_title', 'zuri_page_kids', __( 'Form Heading', 'zuri-theme' ), 'Zuri Kids Sign-Up & Booking Form', 'text' );
	zuri_add_customizer_control( $wp_customize, 'zuri_zk_form_sub', 'zuri_page_kids', __( 'Form Subtitle', 'zuri-theme' ), "Register your child's school route below for availability and pricing.", 'text' );

	// Zuri Luxe.
	$wp_customize->add_section( 'zuri_page_luxe', array( 'title' => __( 'Zuri Luxe Page', 'zuri-theme' ), 'panel' => 'zuri_panel_pages' ) );
	zuri_add_customizer_control( $wp_customize, 'zuri_zl_hero_img', 'zuri_page_luxe', __( 'Hero Background Image', 'zuri-theme' ), 'https://picsum.photos/seed/zuri-luxe-hero/1600/600', 'image' );
	zuri_add_customizer_control( $wp_customize, 'zuri_zl_hero_sub', 'zuri_page_luxe', __( 'Hero Subtitle', 'zuri-theme' ), 'Curated weddings, corporate galas, and milestone celebrations crafted with precision, elegance, and effortless flow.', 'textarea' );
	zuri_add_customizer_control( $wp_customize, 'zuri_zl_heading', 'zuri_page_luxe', __( 'Left Column Heading', 'zuri-theme' ), 'Our 3-Step Process', 'text' );
	zuri_add_customizer_control( $wp_customize, 'zuri_zl_intro', 'zuri_page_luxe', __( 'Left Column Intro', 'zuri-theme' ), "Whether it's an intimate luxury dinner or a grand gala, we seamlessly pair creative direction with vendor coordination—including bespoke florals from Zuri Rose.", 'textarea' );
	zuri_add_customizer_control( $wp_customize, 'zuri_zl_side_img', 'zuri_page_luxe', __( 'Feature Image', 'zuri-theme' ), 'https://picsum.photos/seed/zuri-luxe-gala/800/500', 'image' );
	zuri_add_customizer_control( $wp_customize, 'zuri_zl_form_title', 'zuri_page_luxe', __( 'Form Heading', 'zuri-theme' ), 'Zuri Luxe Event Consultation Form', 'text' );
	zuri_add_customizer_control( $wp_customize, 'zuri_zl_form_sub', 'zuri_page_luxe', __( 'Form Subtitle', 'zuri-theme' ), 'Share your event details and our lead coordinator will prepare a bespoke proposal.', 'text' );

	// Zuri Rose.
	$wp_customize->add_section( 'zuri_page_rose', array( 'title' => __( 'Zuri Rose Page', 'zuri-theme' ), 'panel' => 'zuri_panel_pages' ) );
	zuri_add_customizer_control( $wp_customize, 'zuri_zr_hero_img', 'zuri_page_rose', __( 'Hero Background Image', 'zuri-theme' ), 'https://picsum.photos/seed/zuri-rose-hero/1600/600', 'image' );
	zuri_add_customizer_control( $wp_customize, 'zuri_zr_hero_sub', 'zuri_page_rose', __( 'Hero Subtitle', 'zuri-theme' ), 'Artisan floral arrangements tailored for weddings, gifting, corporate spaces, and unforgettable moments.', 'textarea' );
	zuri_add_customizer_control( $wp_customize, 'zuri_zr_heading', 'zuri_page_rose', __( 'Left Column Heading', 'zuri-theme' ), 'Curated Floral Artistry', 'text' );
	zuri_add_customizer_control( $wp_customize, 'zuri_zr_intro', 'zuri_page_rose', __( 'Left Column Intro', 'zuri-theme' ), 'Every stem is selected for freshness, texture, and harmony. Whether you need a luxury hand-tied bouquet or full event floral styling, Zuri Rose brings your vision into bloom.', 'textarea' );
	for ( $g = 1; $g <= 4; $g++ ) {
		zuri_add_customizer_control( $wp_customize, "zuri_zr_gallery_{$g}", 'zuri_page_rose', sprintf( __( 'Gallery Image %d', 'zuri-theme' ), $g ), "https://picsum.photos/seed/rose-gallery-{$g}/400/400", 'image' );
	}
	zuri_add_customizer_control( $wp_customize, 'zuri_zr_form_title', 'zuri_page_rose', __( 'Form Heading', 'zuri-theme' ), 'Zuri Rose Order & Quote Form', 'text' );
	zuri_add_customizer_control( $wp_customize, 'zuri_zr_form_sub', 'zuri_page_rose', __( 'Form Subtitle', 'zuri-theme' ), 'Tell us the occasion, palette, and delivery date for a tailored floral quote.', 'text' );

	// ZSS.
	$wp_customize->add_section( 'zuri_page_zss', array( 'title' => __( 'ZSS Shuttle Page', 'zuri-theme' ), 'panel' => 'zuri_panel_pages' ) );
	zuri_add_customizer_control( $wp_customize, 'zuri_zss_hero_img', 'zuri_page_zss', __( 'Hero Background Image', 'zuri-theme' ), 'https://picsum.photos/seed/zss-shuttle-hero/1600/600', 'image' );
	zuri_add_customizer_control( $wp_customize, 'zuri_zss_hero_sub', 'zuri_page_zss', __( 'Hero Subtitle', 'zuri-theme' ), 'Reliable executive airport transfers, corporate commutes, and private group charters across the city and beyond.', 'textarea' );
	zuri_add_customizer_control( $wp_customize, 'zuri_zss_heading', 'zuri_page_zss', __( 'Left Column Heading', 'zuri-theme' ), 'Executive Fleet Highlights', 'text' );
	zuri_add_customizer_control( $wp_customize, 'zuri_zss_intro', 'zuri_page_zss', __( 'Left Column Intro', 'zuri-theme' ), 'Arrive relaxed and on schedule. ZSS delivers clean, air-conditioned vehicles driven by courteous professionals tailored to corporate and private itineraries.', 'textarea' );
	zuri_add_customizer_control( $wp_customize, 'zuri_zss_side_img', 'zuri_page_zss', __( 'Feature Image', 'zuri-theme' ), 'https://picsum.photos/seed/zss-fleet-interior/800/500', 'image' );
	zuri_add_customizer_control( $wp_customize, 'zuri_zss_form_title', 'zuri_page_zss', __( 'Form Heading', 'zuri-theme' ), 'ZSS Shuttle Booking Form', 'text' );
	zuri_add_customizer_control( $wp_customize, 'zuri_zss_form_sub', 'zuri_page_zss', __( 'Form Subtitle', 'zuri-theme' ), 'Reserve your transfer or group charter and receive quick confirmation.', 'text' );

	// About.
	$wp_customize->add_section( 'zuri_page_about', array( 'title' => __( 'About Page', 'zuri-theme' ), 'panel' => 'zuri_panel_pages' ) );
	zuri_add_customizer_control( $wp_customize, 'zuri_about_eyebrow', 'zuri_page_about', __( 'Banner Eyebrow', 'zuri-theme' ), 'Who We Are', 'text' );
	zuri_add_customizer_control( $wp_customize, 'zuri_about_title', 'zuri_page_about', __( 'Banner Title', 'zuri-theme' ), 'About ZLG Holdings', 'text' );
	zuri_add_customizer_control( $wp_customize, 'zuri_about_heading', 'zuri_page_about', __( 'Story Heading', 'zuri-theme' ), 'One Standard of Excellence', 'text' );
	zuri_add_customizer_control( $wp_customize, 'zuri_about_p1', 'zuri_page_about', __( 'Story Paragraph 1', 'zuri-theme' ), 'ZLG Holdings was founded on a simple promise: to bring corporate-grade reliability, warmth, and luxury craftsmanship to everyday and milestone services. Rather than juggling multiple uncoordinated providers, our clients trust one dedicated group.', 'textarea' );
	zuri_add_customizer_control( $wp_customize, 'zuri_about_p2', 'zuri_page_about', __( 'Story Paragraph 2', 'zuri-theme' ), 'From safely transporting children with Zuri Kids and executives with ZSS, to designing unforgettable gatherings through Zuri Luxe and bespoke florals via Zuri Rose, every division shares the same commitment to punctuality, care, and attention to detail.', 'textarea' );
	zuri_add_customizer_control( $wp_customize, 'zuri_about_img', 'zuri_page_about', __( 'Story Image', 'zuri-theme' ), 'https://picsum.photos/seed/zgl-about-team/900/600', 'image' );
	zuri_add_customizer_control( $wp_customize, 'zuri_about_mission_title', 'zuri_page_about', __( 'Mission Title', 'zuri-theme' ), 'Our Mission', 'text' );
	zuri_add_customizer_control( $wp_customize, 'zuri_about_mission_text', 'zuri_page_about', __( 'Mission Text', 'zuri-theme' ), "To deliver dependable, safe, and elevated transport, floral, and event coordination services that simplify our clients' lives and celebrate their most important moments.", 'textarea' );
	zuri_add_customizer_control( $wp_customize, 'zuri_about_vision_title', 'zuri_page_about', __( 'Vision Title', 'zuri-theme' ), 'Our Vision', 'text' );
	zuri_add_customizer_control( $wp_customize, 'zuri_about_vision_text', 'zuri_page_about', __( 'Vision Text', 'zuri-theme' ), "To be the region's most trusted multi-service holdings brand, recognized for integrity, timeless design, and world-class client care.", 'textarea' );

	// Contact.
	$wp_customize->add_section( 'zuri_page_contact', array( 'title' => __( 'Contact Page', 'zuri-theme' ), 'panel' => 'zuri_panel_pages' ) );
	zuri_add_customizer_control( $wp_customize, 'zuri_contact_eyebrow', 'zuri_page_contact', __( 'Banner Eyebrow', 'zuri-theme' ), 'Get In Touch', 'text' );
	zuri_add_customizer_control( $wp_customize, 'zuri_contact_title', 'zuri_page_contact', __( 'Banner Title', 'zuri-theme' ), 'Contact ZLG Holdings', 'text' );
	zuri_add_customizer_control( $wp_customize, 'zuri_contact_channels_title', 'zuri_page_contact', __( 'Channels Card Heading', 'zuri-theme' ), 'Direct Channels', 'text' );
	zuri_add_customizer_control( $wp_customize, 'zuri_contact_form_title', 'zuri_page_contact', __( 'Form Heading', 'zuri-theme' ), 'Send a Message', 'text' );
	zuri_add_customizer_control( $wp_customize, 'zuri_contact_form_sub', 'zuri_page_contact', __( 'Form Subtitle', 'zuri-theme' ), 'We typically respond within one business day.', 'text' );
}
add_action( 'customize_register', 'zuri_theme_customize_register' );
