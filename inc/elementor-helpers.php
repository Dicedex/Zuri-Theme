<?php
/**
 * Pure helper builders producing valid Elementor JSON elements
 * (classic sections/columns/widgets for universal Elementor 2.x/3.x support).
 *
 * @package Zuri-Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Generate a deterministic, valid 7-character hex Elementor element ID.
 *
 * @param string $seed Unique label for the element.
 * @return string
 */
function zuri_el_id( $seed ) {
	return substr( md5( 'zuri-' . $seed ), 0, 7 );
}

/**
 * Helper to create an Elementor dimensions array (px).
 *
 * @param int|string $top    Top value.
 * @param int|string $right  Right value.
 * @param int|string $bottom Bottom value.
 * @param int|string $left   Left value.
 * @param bool       $linked Whether all sides are linked.
 * @return array
 */
function zuri_el_dims( $top, $right, $bottom, $left, $linked = false ) {
	return array(
		'unit'     => 'px',
		'top'      => (string) $top,
		'right'    => (string) $right,
		'bottom'   => (string) $bottom,
		'left'     => (string) $left,
		'isLinked' => $linked,
	);
}

/**
 * Create an Elementor Section element.
 *
 * @param string $seed     Unique ID seed.
 * @param array  $columns  Array of column elements.
 * @param array  $settings Extra section settings.
 * @return array
 */
function zuri_el_section( $seed, $columns, $settings = array() ) {
	return array(
		'id'       => zuri_el_id( $seed ),
		'elType'   => 'section',
		'isInner'  => false,
		'settings' => $settings,
		'elements' => $columns,
	);
}

/**
 * Create an Elementor Inner Section element.
 *
 * @param string $seed     Unique ID seed.
 * @param array  $columns  Array of column elements.
 * @param array  $settings Extra section settings.
 * @return array
 */
function zuri_el_inner_section( $seed, $columns, $settings = array() ) {
	return array(
		'id'       => zuri_el_id( $seed ),
		'elType'   => 'section',
		'isInner'  => true,
		'settings' => $settings,
		'elements' => $columns,
	);
}

/**
 * Create an Elementor Column element.
 *
 * @param string $seed     Unique ID seed.
 * @param int    $size     Percentage width (e.g. 100, 50, 25, 42, 58).
 * @param array  $elements Child widget/inner-section elements.
 * @param array  $settings Extra column settings.
 * @return array
 */
function zuri_el_column( $seed, $size, $elements, $settings = array() ) {
	$standard_sizes = array( 10, 16, 20, 25, 33, 50, 66, 75, 100 );
	$inline_size    = in_array( (int) $size, $standard_sizes, true ) ? null : (int) $size;
	return array(
		'id'       => zuri_el_id( $seed ),
		'elType'   => 'column',
		'settings' => array_merge(
			array(
				'_column_size' => (int) $size,
				'_inline_size' => $inline_size,
			),
			$settings
		),
		'elements' => $elements,
	);
}

/**
 * Create an Elementor Heading widget.
 *
 * @param string $seed     Unique ID seed.
 * @param string $title    Heading HTML/text.
 * @param string $tag      HTML tag (h1..h6, p, span).
 * @param string $color    Hex color.
 * @param int    $size     Font size in px.
 * @param array  $settings Extra settings.
 * @return array
 */
function zuri_el_heading( $seed, $title, $tag = 'h2', $color = '#111111', $size = 36, $settings = array() ) {
	$defaults = array(
		'title'                       => $title,
		'header_size'                 => $tag,
		'title_color'                 => $color,
		'typography_typography'       => 'custom',
		'typography_font_family'      => 'Cormorant Garamond',
		'typography_font_weight'      => '700',
		'typography_font_size'        => array(
			'unit' => 'px',
			'size' => $size,
		),
		'typography_font_size_tablet' => array(
			'unit' => 'px',
			'size' => (int) round( $size * 0.9 ),
		),
		'typography_font_size_mobile' => array(
			'unit' => 'px',
			'size' => (int) max( 22, round( $size * 0.72 ) ),
		),
	);

	return array(
		'id'         => zuri_el_id( $seed ),
		'elType'     => 'widget',
		'widgetType' => 'heading',
		'settings'   => array_merge( $defaults, $settings ),
		'elements'   => array(),
	);
}

/**
 * Create a small uppercase eyebrow/badge heading widget.
 *
 * @param string $seed  Unique ID seed.
 * @param string $text  Eyebrow label.
 * @param string $color Hex color.
 * @param string $align Text alignment ('left', 'center', 'right').
 * @return array
 */
function zuri_el_eyebrow( $seed, $text, $color = '#D4AF37', $align = 'left' ) {
	return array(
		'id'         => zuri_el_id( $seed ),
		'elType'     => 'widget',
		'widgetType' => 'heading',
		'settings'   => array(
			'title'                    => $text,
			'header_size'              => 'p',
			'align'                    => $align,
			'title_color'              => $color,
			'typography_typography'    => 'custom',
			'typography_font_family'   => 'Calibri',
			'typography_font_weight'   => '700',
			'typography_text_transform' => 'uppercase',
			'typography_letter_spacing' => array(
				'unit' => 'px',
				'size' => 2.2,
			),
			'typography_font_size'     => array(
				'unit' => 'px',
				'size' => 12,
			),
		),
		'elements'   => array(),
	);
}

/**
 * Create an Elementor Text Editor widget.
 *
 * @param string $seed     Unique ID seed.
 * @param string $html     HTML content.
 * @param string $color    Hex text color.
 * @param int    $size     Font size in px.
 * @param array  $settings Extra settings.
 * @return array
 */
function zuri_el_text( $seed, $html, $color = '#4B5563', $size = 16, $settings = array() ) {
	$defaults = array(
		'editor'                 => $html,
		'text_color'             => $color,
		'typography_typography'  => 'custom',
		'typography_font_family' => 'Calibri',
		'typography_font_size'   => array(
			'unit' => 'px',
			'size' => $size,
		),
		'typography_line_height' => array(
			'unit' => 'em',
			'size' => 1.65,
		),
	);

	return array(
		'id'         => zuri_el_id( $seed ),
		'elType'     => 'widget',
		'widgetType' => 'text-editor',
		'settings'   => array_merge( $defaults, $settings ),
		'elements'   => array(),
	);
}

/**
 * Create an Elementor Button widget.
 *
 * @param string $seed     Unique ID seed.
 * @param string $text     Button label.
 * @param string $url      Target URL.
 * @param string $bg       Background hex.
 * @param string $color    Text color hex.
 * @param array  $settings Extra settings.
 * @return array
 */
function zuri_el_button( $seed, $text, $url, $bg = '#C5A059', $color = '#111111', $settings = array() ) {
	$defaults = array(
		'text'                       => $text,
		'link'                       => array(
			'url'         => $url,
			'is_external' => '',
			'nofollow'    => '',
		),
		'background_color'           => $bg,
		'button_text_color'          => $color,
		'hover_color'                => '#111111',
		'button_background_hover_color' => '#D4AF37',
		'border_radius'              => zuri_el_dims( 8, 8, 8, 8, true ),
		'text_padding'               => zuri_el_dims( 12, 24, 12, 24, false ),
		'typography_typography'      => 'custom',
		'typography_font_family'     => 'Calibri',
		'typography_font_weight'     => '700',
		'typography_font_size'       => array(
			'unit' => 'px',
			'size' => 14,
		),
	);

	return array(
		'id'         => zuri_el_id( $seed ),
		'elType'     => 'widget',
		'widgetType' => 'button',
		'settings'   => array_merge( $defaults, $settings ),
		'elements'   => array(),
	);
}

/**
 * Create an Elementor Image widget.
 *
 * @param string $seed     Unique ID seed.
 * @param string $url      Image URL.
 * @param string $alt      Alt text.
 * @param array  $settings Extra settings.
 * @return array
 */
function zuri_el_image( $seed, $url, $alt = '', $settings = array(), $img_id = '' ) {
	if ( is_array( $url ) ) {
		$img_id = isset( $url['id'] ) ? $url['id'] : '';
		$url    = isset( $url['url'] ) ? $url['url'] : '';
	}
	$defaults = array(
		'image'               => array(
			'url' => $url,
			'id'  => $img_id,
			'alt' => $alt,
		),
		'image_size'          => 'full',
		'image_border_radius' => zuri_el_dims( 12, 12, 12, 12, true ),
	);

	return array(
		'id'         => zuri_el_id( $seed ),
		'elType'     => 'widget',
		'widgetType' => 'image',
		'settings'   => array_merge( $defaults, $settings ),
		'elements'   => array(),
	);
}

/**
 * Create an Elementor Icon Box widget (used for Trust Strip & Division highlights).
 *
 * @param string $seed     Unique ID seed.
 * @param string $fa_icon  Font Awesome 6 solid class (e.g. 'fas fa-shield-alt').
 * @param string $title    Box title.
 * @param string $desc     Box description.
 * @param string $position Icon position ('top' or 'left').
 * @param array  $settings Extra settings.
 * @return array
 */
function zuri_el_icon_box( $seed, $fa_icon, $title, $desc, $position = 'top', $settings = array() ) {
	$defaults = array(
		'selected_icon'             => array(
			'value'   => $fa_icon,
			'library' => 'fa-solid',
		),
		'position'                  => $position,
		'title_text'                => $title,
		'description_text'          => $desc,
		'primary_color'             => '#D4AF37',
		'title_color'               => '#111111',
		'description_color'         => '#4B5563',
		'title_typography_typography' => 'custom',
		'title_typography_font_family' => 'Cormorant Garamond',
		'title_typography_font_weight' => '700',
		'title_typography_font_size' => array(
			'unit' => 'px',
			'size' => 22,
		),
		'description_typography_typography' => 'custom',
		'description_typography_font_family' => 'Calibri',
		'description_typography_font_size' => array(
			'unit' => 'px',
			'size' => 14,
		),
	);

	return array(
		'id'         => zuri_el_id( $seed ),
		'elType'     => 'widget',
		'widgetType' => 'icon-box',
		'settings'   => array_merge( $defaults, $settings ),
		'elements'   => array(),
	);
}

/**
 * Create an Elementor Gold Accent Divider widget.
 *
 * @param string $seed  Unique ID seed.
 * @param string $align Alignment ('left', 'center', 'right').
 * @return array
 */
function zuri_el_gold_divider( $seed, $align = 'left' ) {
	return array(
		'id'         => zuri_el_id( $seed ),
		'elType'     => 'widget',
		'widgetType' => 'divider',
		'settings'   => array(
			'color'  => '#C5A059',
			'weight' => array(
				'unit' => 'px',
				'size' => 2,
			),
			'width'  => array(
				'unit' => 'px',
				'size' => 56,
			),
			'align'  => $align,
			'gap'    => array(
				'unit' => 'px',
				'size' => 8,
			),
		),
		'elements'   => array(),
	);
}

/**
 * Create an Elementor Shortcode widget (for embedding [zgl_form type="..."]).
 *
 * @param string $seed      Unique ID seed.
 * @param string $shortcode Full shortcode string.
 * @return array
 */
function zuri_el_shortcode( $seed, $shortcode ) {
	return array(
		'id'         => zuri_el_id( $seed ),
		'elType'     => 'widget',
		'widgetType' => 'shortcode',
		'settings'   => array(
			'shortcode' => $shortcode,
		),
		'elements'   => array(),
	);
}

/**
 * Build a reusable dark obsidian hero banner section with background image & gold overlay.
 *
 * @param string $seed     Unique ID seed.
 * @param string $eyebrow  Small eyebrow text.
 * @param string $title    Main H1 HTML.
 * @param string $subtitle Subtitle paragraph.
 * @param string $bg_image Hero background image URL.
 * @param array  $extra    Optional extra widgets appended inside hero column.
 * @return array
 */
function zuri_el_hero_section( $seed, $eyebrow, $title, $subtitle, $bg_image, $extra = array() ) {
	$bg_id = '';
	if ( is_array( $bg_image ) ) {
		$bg_id    = isset( $bg_image['id'] ) ? $bg_image['id'] : '';
		$bg_image = isset( $bg_image['url'] ) ? $bg_image['url'] : '';
	}
	$widgets = array(
		zuri_el_eyebrow( $seed . '-eye', $eyebrow, '#D4AF37', 'left' ),
		zuri_el_heading( $seed . '-h1', $title, 'h1', '#FFFFFF', 52, array( 'typography_line_height' => array( 'unit' => 'em', 'size' => 1.12 ) ) ),
		zuri_el_text( $seed . '-sub', '<p>' . esc_html( $subtitle ) . '</p>', '#E5E7EB', 18 ),
	);
	$widgets = array_merge( $widgets, $extra );

	return zuri_el_section(
		$seed,
		array( zuri_el_column( $seed . '-col', 100, $widgets ) ),
		array(
			'layout'                            => 'boxed',
			'content_width'                     => array( 'unit' => 'px', 'size' => 1240 ),
			'background_background'             => 'classic',
			'background_color'                  => '#111111',
			'background_image'                  => array( 'url' => $bg_image, 'id' => $bg_id ),
			'background_position'               => 'center center',
			'background_size'                   => 'cover',
			'background_overlay_background'     => 'gradient',
			'background_overlay_color'          => 'rgba(17,17,17,0.90)',
			'background_overlay_color_b'        => 'rgba(17,17,17,0.52)',
			'background_overlay_gradient_angle' => array( 'unit' => 'deg', 'size' => 120 ),
			'background_overlay_opacity'        => array( 'unit' => 'px', 'size' => 1 ),
			'padding'                           => zuri_el_dims( 96, 24, 96, 24, false ),
			'padding_mobile'                    => zuri_el_dims( 56, 16, 56, 16, false ),
		)
	);
}

/**
 * Build the styled dark-header + white-body form card column used on all booking pages.
 *
 * @param string $seed      Unique ID seed.
 * @param string $heading   Card header heading.
 * @param string $subtitle  Card header subtitle.
 * @param string $form_type Shortcode type ('home', 'kids', 'luxe', 'rose', 'zss', 'contact').
 * @param int    $col_size  Column percentage width.
 * @return array
 */
function zuri_el_form_card_column( $seed, $heading, $subtitle, $form_type, $col_size = 58 ) {
	$card_header = zuri_el_inner_section(
		$seed . '-hdr',
		array(
			zuri_el_column(
				$seed . '-hdr-col',
				100,
				array(
					zuri_el_heading( $seed . '-h', $heading, 'h3', '#FFFFFF', 28 ),
					zuri_el_text( $seed . '-s', '<p>' . esc_html( $subtitle ) . '</p>', '#D1D5DB', 14 ),
				),
				array(
					'padding' => zuri_el_dims( 24, 32, 20, 32, false ),
				)
			),
		),
		array(
			'layout'                => 'full_width',
			'gap'                   => 'no',
			'background_background' => 'classic',
			'background_color'      => '#111111',
			'border_border'         => 'solid',
			'border_width'          => zuri_el_dims( 0, 0, 2, 0, false ),
			'border_color'          => '#C5A059',
			'border_radius'         => zuri_el_dims( 16, 16, 0, 0, false ),
		)
	);

	$card_body = zuri_el_inner_section(
		$seed . '-body',
		array(
			zuri_el_column(
				$seed . '-body-col',
				100,
				array(
					zuri_el_shortcode( $seed . '-sc', '[zgl_form type="' . $form_type . '"]' ),
				),
				array(
					'padding' => zuri_el_dims( 28, 32, 32, 32, false ),
				)
			),
		),
		array(
			'layout'                => 'full_width',
			'gap'                   => 'no',
			'background_background' => 'classic',
			'background_color'      => '#FFFFFF',
			'border_border'         => 'solid',
			'border_width'          => zuri_el_dims( 0, 1, 1, 1, false ),
			'border_color'          => '#E5E7EB',
			'border_radius'         => zuri_el_dims( 0, 0, 16, 16, false ),
		)
	);

	return zuri_el_column(
		$seed . '-col',
		$col_size,
		array( $card_header, $card_body ),
		array(
			'_inline_size_tablet' => 100,
			'_inline_size_mobile' => 100,
			'padding'             => zuri_el_dims( 0, 0, 0, 0, true ),
		)
	);
}
