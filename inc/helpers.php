<?php
/**
 * Shared helper functions, navigation fallbacks, and Elementor detection.
 *
 * @package Zuri-Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Retrieve a theme option from Customizer with a guaranteed default.
 *
 * @param string $key     Setting ID.
 * @param mixed  $default Default fallback value.
 * @return mixed
 */
function zuri_get_option( $key, $default = '' ) {
	return get_theme_mod( $key, $default );
}

/**
 * Retrieve an image URL from a Customizer setting (supports attachment ID or URL).
 *
 * @param string $key          Customizer setting ID.
 * @param string $fallback_url Default URL if unset.
 * @return string
 */
function zuri_get_image_url( $key, $fallback_url = '' ) {
	$val = get_theme_mod( $key, $fallback_url );
	if ( empty( $val ) ) {
		return $fallback_url;
	}
	if ( is_numeric( $val ) ) {
		$url = wp_get_attachment_image_url( (int) $val, 'full' );
		return $url ? $url : $fallback_url;
	}
	return $val;
}

/**
 * Return the canonical list of the 9 ZLG Holdings pages.
 *
 * @return array<string, array<string, string>>
 */
function zuri_get_required_pages() {
	return array(
		'home' => array(
			'title'    => 'Home',
			'template' => 'default',
			'role'     => __( 'Front Page (Hero, Divisions, Trust Strip & Inquiry Form)', 'zuri-theme' ),
		),
		'zuri-kids' => array(
			'title'    => 'Zuri Kids',
			'template' => 'page-zuri-kids.php',
			'role'     => __( 'School Transport Division & Booking Form', 'zuri-theme' ),
		),
		'zuri-luxe' => array(
			'title'    => 'Zuri Luxe',
			'template' => 'page-zuri-luxe.php',
			'role'     => __( 'Events Coordination Division & Consultation Form', 'zuri-theme' ),
		),
		'zuri-rose' => array(
			'title'    => 'Zuri Rose',
			'template' => 'page-zuri-rose.php',
			'role'     => __( 'Bespoke Florals Division, Gallery & Order Form', 'zuri-theme' ),
		),
		'zss' => array(
			'title'    => 'ZSS',
			'template' => 'page-zss.php',
			'role'     => __( 'Shuttle Services Division & Booking Form', 'zuri-theme' ),
		),
		'about' => array(
			'title'    => 'About',
			'template' => 'page-about.php',
			'role'     => __( 'Company Story, Mission & Vision', 'zuri-theme' ),
		),
		'contact' => array(
			'title'    => 'Contact',
			'template' => 'page-contact.php',
			'role'     => __( 'Direct Channels, WhatsApp & Contact Form', 'zuri-theme' ),
		),
		'terms' => array(
			'title'    => 'Terms & Conditions',
			'template' => 'page-terms.php',
			'role'     => __( 'Editable Legal Policy (Block Editor / Elementor)', 'zuri-theme' ),
		),
		'privacy' => array(
			'title'    => 'Privacy Policy',
			'template' => 'page-privacy.php',
			'role'     => __( 'Editable Privacy Policy (Block Editor / Elementor)', 'zuri-theme' ),
		),
	);
}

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
 * Resolve the permalink for a ZLG page slug, falling back gracefully.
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
 * Check if the current request matches a given page slug.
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
 * Filter wp_nav_menu link attributes so primary & footer menus inherit theme styling.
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
		$is_contact = ! empty( $item->title ) && stripos( $item->title, 'contact' ) !== false;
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

	$cta_text = zuri_get_option( 'zuri_header_cta_text', 'Contact Us' );
	$cta_url  = zuri_get_option( 'zuri_header_cta_url', '' );
	if ( empty( $cta_url ) ) {
		$cta_url = zuri_get_page_url( 'contact' );
	}

	if ( '' !== trim( $cta_text ) ) {
		printf(
			'<a href="%s" class="ml-2 px-5 py-2.5 rounded-full bg-gold hover:bg-gold-light text-obsidian font-bold transition-all shadow-md">%s</a>',
			esc_url( $cta_url ),
			esc_html( $cta_text )
		);
	}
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
 * Render editable rich text or fallback HTML inside page templates.
 * Allows WYSIWYG editing inside Pages -> Edit while preserving defaults out of the box.
 *
 * @param string $meta_key Optional page-level customizer default fallback.
 */
function zuri_render_page_extra_content( $container_class = 'max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16 zuri-prose' ) {
	if ( ! is_page() ) {
		return;
	}
	while ( have_posts() ) :
		the_post();
		if ( '' !== trim( get_the_content() ) ) :
			?>
			<div class="<?php echo esc_attr( $container_class ); ?>">
				<?php the_content(); ?>
			</div>
			<?php
		endif;
	endwhile;
}
