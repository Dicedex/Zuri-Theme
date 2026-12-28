<?php
/**
 * Builds and seeds native, fully-editable Elementor layouts for all 9 ZLG Holdings pages
 * so clicking "Edit with Elementor" ALWAYS shows the complete designed page (never blank!).
 *
 * @package Zuri-Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return the Elementor elements array for a given page slug.
 *
 * @param string $slug Page slug.
 * @return array|null Elementor sections array, or null if unknown slug.
 */
function zuri_get_elementor_template_for_slug( $slug ) {
	$phone    = zuri_get_option( 'zuri_phone', '+27 83 285 8142' );
	$whatsapp = preg_replace( '/\D+/', '', zuri_get_option( 'zuri_whatsapp_number', '27832858142' ) );
	$email    = zuri_get_option( 'zuri_email', 'hello@zlgholdings.co.za' );
	$hours    = zuri_get_option( 'zuri_hours', "Mon – Fri: 07:00 – 18:00\nSat: 08:00 – 14:00 (Events & Shuttles by booking)" );
	$location = zuri_get_option( 'zuri_location', 'ZLG Holdings Head Office, Ndola, Zambia' );

	switch ( $slug ) {
		case 'home':
			$quick_btns = zuri_el_inner_section(
				'home-qbtns',
				array(
					zuri_el_column( 'hqb-1', 25, array( zuri_el_button( 'hqb-b1', 'Zuri Kids', zuri_get_page_url( 'zuri-kids' ), '#C5A059', '#111111', array( 'align' => 'justify' ) ) ), array( '_inline_size_tablet' => 50, '_inline_size_mobile' => 50 ) ),
					zuri_el_column( 'hqb-2', 25, array( zuri_el_button( 'hqb-b2', 'Zuri Luxe Interiors & Events', zuri_get_page_url( 'zuri-luxe' ), 'rgba(255,255,255,0.12)', '#FFFFFF', array( 'align' => 'justify', 'border_border' => 'solid', 'border_width' => zuri_el_dims( 1, 1, 1, 1, true ), 'border_color' => '#C5A059' ) ) ), array( '_inline_size_tablet' => 50, '_inline_size_mobile' => 50 ) ),
					zuri_el_column( 'hqb-3', 25, array( zuri_el_button( 'hqb-b3', 'Zuri Rose', zuri_get_page_url( 'zuri-rose' ), 'rgba(255,255,255,0.12)', '#FFFFFF', array( 'align' => 'justify', 'border_border' => 'solid', 'border_width' => zuri_el_dims( 1, 1, 1, 1, true ), 'border_color' => '#C5A059' ) ) ), array( '_inline_size_tablet' => 50, '_inline_size_mobile' => 50 ) ),
					zuri_el_column( 'hqb-4', 25, array( zuri_el_button( 'hqb-b4', 'Zuri Shuttle Services', zuri_get_page_url( 'zss' ), 'rgba(255,255,255,0.12)', '#FFFFFF', array( 'align' => 'justify', 'border_border' => 'solid', 'border_width' => zuri_el_dims( 1, 1, 1, 1, true ), 'border_color' => '#C5A059' ) ) ), array( '_inline_size_tablet' => 50, '_inline_size_mobile' => 50 ) ),
				),
				array(
					'content_width' => array( 'unit' => 'px', 'size' => 720 ),
					'margin'        => zuri_el_dims( 18, 0, 0, 0, false ),
				)
			);

			$hero = zuri_el_hero_section(
				'home-hero',
				'Multi-Service Excellence',
				'Refined Mobility, Bespoke Florals &amp; Unforgettable <span style="color:#D4AF37;">Experiences</span>',
				'Welcome to ZLG Holdings — home to four dedicated divisions delivering safe school transport, luxury event coordination, artisan floral arrangements, and executive shuttle services.',
				zuri_get_media_asset( 'home_hero' ),
				array( $quick_btns )
			);

			$card_defs = array(
				array( 'zk', 'Transport', 'Zuri Kids', 'Safe, vetted, door-to-door school transport giving parents complete peace of mind every morning and afternoon.', 'Explore & Book', 'zuri-kids', zuri_get_media_asset( 'card_1' ) ),
				array( 'zl', 'Interiors & Events', 'Zuri Luxe Interiors & Events', 'Bespoke interior styling and end-to-end event coordination for weddings, corporate galas, and private celebrations.', 'Explore & Book', 'zuri-luxe', zuri_get_media_asset( 'card_2' ) ),
				array( 'zr', 'Florals', 'Zuri Rose', 'Custom luxury bouquets, wedding florals, and corporate installations crafted fresh to tell your story.', 'Order & Quote', 'zuri-rose', zuri_get_media_asset( 'card_3' ) ),
				array( 'zss', 'Shuttle', 'Zuri Shuttle Services', 'Executive airport transfers, corporate commutes, and private group charter shuttles focused on punctuality and comfort.', 'Book Shuttle', 'zss', zuri_get_media_asset( 'card_4' ) ),
			);

			$card_cols = array();
			foreach ( $card_defs as $c ) {
				$card_cols[] = zuri_el_column(
					'home-card-' . $c[0],
					25,
					array(
						zuri_el_image( 'hc-img-' . $c[0], $c[6], $c[2], array( 'image_border_radius' => zuri_el_dims( 12, 12, 0, 0, false ) ) ),
						zuri_el_eyebrow( 'hc-bdg-' . $c[0], $c[1], '#9F7E3D', 'left' ),
						zuri_el_heading( 'hc-ttl-' . $c[0], $c[2], 'h3', '#111111', 26 ),
						zuri_el_text( 'hc-dsc-' . $c[0], '<p>' . esc_html( $c[3] ) . '</p>', '#4B5563', 14 ),
						zuri_el_button( 'hc-btn-' . $c[0], $c[4], zuri_get_page_url( $c[5] ), '#111111', '#FFFFFF', array( 'align' => 'justify' ) ),
					),
					array(
						'_inline_size_tablet'   => 50,
						'_inline_size_mobile'   => 100,
						'background_background' => 'classic',
						'background_color'      => '#FFFFFF',
						'border_border'         => 'solid',
						'border_width'          => zuri_el_dims( 1, 1, 1, 1, true ),
						'border_color'          => '#E5E7EB',
						'border_radius'         => zuri_el_dims( 16, 16, 16, 16, true ),
						'padding'               => zuri_el_dims( 18, 18, 22, 18, false ),
						'margin'                => zuri_el_dims( 0, 8, 16, 8, false ),
					)
				);
			}

			$services_intro = zuri_el_section(
				'home-services-hdr',
				array(
					zuri_el_column(
						'hsh-col',
						100,
						array(
							zuri_el_eyebrow( 'hsh-eye', 'Our Four Divisions', '#9F7E3D', 'center' ),
							zuri_el_heading( 'hsh-ttl', 'Signature Services', 'h2', '#111111', 42, array( 'align' => 'center' ) ),
							zuri_el_gold_divider( 'hsh-div', 'center' ),
							zuri_el_text( 'hsh-txt', '<p style="text-align:center;">Explore each specialized division and submit your tailored booking or inquiry directly online.</p>', '#4B5563', 16 ),
						)
					),
				),
				array(
					'background_background' => 'classic',
					'background_color'      => '#FAFAFA',
					'padding'               => zuri_el_dims( 72, 24, 24, 24, false ),
				)
			);

			$services_grid = zuri_el_section(
				'home-services-grid',
				$card_cols,
				array(
					'layout'                => 'boxed',
					'content_width'         => array( 'unit' => 'px', 'size' => 1280 ),
					'background_background' => 'classic',
					'background_color'      => '#FAFAFA',
					'padding'               => zuri_el_dims( 16, 16, 72, 16, false ),
				)
			);

			$trust = zuri_el_section(
				'home-trust',
				array(
					zuri_el_column( 'ht-1', 25, array( zuri_el_icon_box( 'ht-ib1', 'fas fa-shield-alt', 'Safety First', 'Vetted drivers, strict protocols, and reliable oversight.', 'top', array( 'title_color' => '#FFFFFF', 'description_color' => '#D1D5DB' ) ) ), array( '_inline_size_tablet' => 50, '_inline_size_mobile' => 50 ) ),
					zuri_el_column( 'ht-2', 25, array( zuri_el_icon_box( 'ht-ib2', 'fas fa-crown', 'Excellence', 'High corporate standards across every touchpoint.', 'top', array( 'title_color' => '#FFFFFF', 'description_color' => '#D1D5DB' ) ) ), array( '_inline_size_tablet' => 50, '_inline_size_mobile' => 50 ) ),
					zuri_el_column( 'ht-3', 25, array( zuri_el_icon_box( 'ht-ib3', 'fas fa-gem', 'Bespoke Quality', 'Tailored solutions built around your exact vision.', 'top', array( 'title_color' => '#FFFFFF', 'description_color' => '#D1D5DB' ) ) ), array( '_inline_size_tablet' => 50, '_inline_size_mobile' => 50 ) ),
					zuri_el_column( 'ht-4', 25, array( zuri_el_icon_box( 'ht-ib4', 'fas fa-clock', 'Reliability', 'On-time execution you can count on every single day.', 'top', array( 'title_color' => '#FFFFFF', 'description_color' => '#D1D5DB' ) ) ), array( '_inline_size_tablet' => 50, '_inline_size_mobile' => 50 ) ),
				),
				array(
					'layout'                => 'boxed',
					'content_width'         => array( 'unit' => 'px', 'size' => 1280 ),
					'background_background' => 'classic',
					'background_color'      => '#111111',
					'border_border'         => 'solid',
					'border_width'          => zuri_el_dims( 1, 0, 1, 0, false ),
					'border_color'          => 'rgba(197,160,89,0.35)',
					'padding'               => zuri_el_dims( 56, 24, 56, 24, false ),
				)
			);

			$inquiry = zuri_el_section(
				'home-inquiry',
				array(
					zuri_el_form_card_column(
						'home-form',
						'Quick General Inquiry',
						'Not sure which division fits best? Send us a quick message and our team will direct you.',
						'home',
						100
					),
				),
				array(
					'layout'                => 'boxed',
					'content_width'         => array( 'unit' => 'px', 'size' => 896 ),
					'background_background' => 'classic',
					'background_color'      => '#FAFAFA',
					'padding'               => zuri_el_dims( 72, 24, 72, 24, false ),
				)
			);

			return array( $hero, $services_intro, $services_grid, $trust, $inquiry );

		case 'zuri-kids':
			$hero = zuri_el_hero_section(
				'zk-hero',
				'ZLG Division',
				'Zuri Kids <span style="color:#D4AF37;">School Transport</span>',
				"Trusted, punctual, and carefully supervised door-to-door school runs designed around your child's safety and comfort.",
				zuri_get_media_asset( 'zk_hero' )
			);

			$left = zuri_el_column(
				'zk-left',
				42,
				array(
					zuri_el_heading( 'zk-h2', 'Safety You Can Trust', 'h2', '#111111', 34 ),
					zuri_el_gold_divider( 'zk-div', 'left' ),
					zuri_el_text( 'zk-intro', '<p>We treat every child in our care as family. From background-checked drivers to live journey monitoring, Zuri Kids removes the stress of the daily school run.</p>', '#4B5563', 15 ),
					zuri_el_icon_box( 'zk-f1', 'fas fa-user-check', 'Vetted & Trained Drivers', 'Experienced professionals with clean driving records and child-safety training.', 'left', array( 'background_background' => 'classic', 'background_color' => '#FFFFFF', 'padding' => zuri_el_dims( 16, 16, 16, 16, true ), 'border_border' => 'solid', 'border_width' => zuri_el_dims( 1, 1, 1, 1, true ), 'border_color' => '#E5E7EB', 'border_radius' => zuri_el_dims( 12, 12, 12, 12, true ) ) ),
					zuri_el_icon_box( 'zk-f2', 'fas fa-map-marker-alt', 'GPS-Tracked Fleet', 'Active route monitoring with timely pickup and drop-off updates for parents.', 'left', array( 'background_background' => 'classic', 'background_color' => '#FFFFFF', 'padding' => zuri_el_dims( 16, 16, 16, 16, true ), 'border_border' => 'solid', 'border_width' => zuri_el_dims( 1, 1, 1, 1, true ), 'border_color' => '#E5E7EB', 'border_radius' => zuri_el_dims( 12, 12, 12, 12, true ) ) ),
					zuri_el_icon_box( 'zk-f3', 'fas fa-home', 'Door-to-Door Reliability', 'Scheduled pickups straight from your gate to the school entrance and back.', 'left', array( 'background_background' => 'classic', 'background_color' => '#FFFFFF', 'padding' => zuri_el_dims( 16, 16, 16, 16, true ), 'border_border' => 'solid', 'border_width' => zuri_el_dims( 1, 1, 1, 1, true ), 'border_color' => '#E5E7EB', 'border_radius' => zuri_el_dims( 12, 12, 12, 12, true ) ) ),
					zuri_el_image( 'zk-img', zuri_get_media_asset( 'zk_side' ), 'Zuri Kids Transport' ),
				),
				array(
					'_inline_size_tablet' => 100,
					'_inline_size_mobile' => 100,
					'padding'             => zuri_el_dims( 0, 24, 24, 0, false ),
					'padding_tablet'      => zuri_el_dims( 0, 0, 32, 0, false ),
					'padding_mobile'      => zuri_el_dims( 0, 0, 24, 0, false ),
				)
			);

			$right = zuri_el_form_card_column( 'zk-form', 'Zuri Kids Sign-Up & Booking Form', "Register your child's school route below for availability and pricing.", 'kids', 58 );

			return array(
				$hero,
				zuri_el_section(
					'zk-main',
					array( $left, $right ),
					array(
						'layout'        => 'boxed',
						'content_width' => array( 'unit' => 'px', 'size' => 1280 ),
						'padding'       => zuri_el_dims( 64, 24, 64, 24, false ),
					)
				),
			);

		case 'zuri-luxe':
			$hero = zuri_el_hero_section(
				'zl-hero',
				'ZLG Division',
				'Zuri Luxe <span style="color:#D4AF37;">Interiors &amp; Events</span>',
				'Curated weddings, corporate galas, and milestone celebrations crafted with precision, elegance, and effortless flow.',
				zuri_get_media_asset( 'zl_hero' )
			);

			$step_style = array(
				'background_background' => 'classic',
				'background_color'      => '#FFFFFF',
				'border_border'         => 'solid',
				'border_width'          => zuri_el_dims( 0, 0, 0, 4, false ),
				'border_color'          => '#C5A059',
				'border_radius'         => zuri_el_dims( 10, 10, 10, 10, true ),
				'padding'               => zuri_el_dims( 18, 20, 18, 20, false ),
			);

			$left = zuri_el_column(
				'zl-left',
				42,
				array(
					zuri_el_heading( 'zl-h2', 'Our 3-Step Process', 'h2', '#111111', 34 ),
					zuri_el_gold_divider( 'zl-div', 'left' ),
					zuri_el_text( 'zl-intro', "<p>Whether it's an intimate luxury dinner or a grand gala, we seamlessly pair creative direction with vendor coordination—including bespoke florals from Zuri Rose.</p>", '#4B5563', 15 ),
					zuri_el_icon_box( 'zl-s1', 'fas fa-lightbulb', 'Step 01 — Discovery & Vision', 'We align on your style, guest count, venue, and budget expectations.', 'left', $step_style ),
					zuri_el_icon_box( 'zl-s2', 'fas fa-palette', 'Step 02 — Design & Coordination', 'Mood boards, timelines, decor, catering, sound, and Zuri Rose florals locked in.', 'left', $step_style ),
					zuri_el_icon_box( 'zl-s3', 'fas fa-star', 'Step 03 — Flawless Execution', 'Our on-site coordinators manage every detail so you enjoy every moment.', 'left', $step_style ),
					zuri_el_image( 'zl-img', zuri_get_media_asset( 'zl_side' ), 'Luxury Event Table Setup' ),
				),
				array(
					'_inline_size_tablet' => 100,
					'_inline_size_mobile' => 100,
					'padding'             => zuri_el_dims( 0, 24, 24, 0, false ),
					'padding_tablet'      => zuri_el_dims( 0, 0, 32, 0, false ),
					'padding_mobile'      => zuri_el_dims( 0, 0, 24, 0, false ),
				)
			);

			$right = zuri_el_form_card_column( 'zl-form', 'Zuri Luxe Event Consultation Form', 'Share your event details and our lead coordinator will prepare a bespoke proposal.', 'luxe', 58 );

			return array(
				$hero,
				zuri_el_section(
					'zl-main',
					array( $left, $right ),
					array(
						'layout'        => 'boxed',
						'content_width' => array( 'unit' => 'px', 'size' => 1280 ),
						'padding'       => zuri_el_dims( 64, 24, 64, 24, false ),
					)
				),
			);

		case 'zuri-rose':
			$hero = zuri_el_hero_section(
				'zr-hero',
				'ZLG Division',
				'Zuri Rose <span style="color:#D4AF37;">Bespoke Florals</span>',
				'Artisan floral arrangements tailored for weddings, gifting, corporate spaces, and unforgettable moments.',
				zuri_get_media_asset( 'zr_hero' )
			);

			$gal1 = zuri_el_inner_section(
				'zr-gal-r1',
				array(
					zuri_el_column( 'zrg-1', 50, array( zuri_el_image( 'zrg-i1', zuri_get_media_asset( 'zr_gallery_1' ), 'Bouquet' ) ), array( '_inline_size_tablet' => 50, '_inline_size_mobile' => 50 ) ),
					zuri_el_column( 'zrg-2', 50, array( zuri_el_image( 'zrg-i2', zuri_get_media_asset( 'zr_gallery_2' ), 'Wedding' ) ), array( '_inline_size_tablet' => 50, '_inline_size_mobile' => 50 ) ),
				)
			);
			$gal2 = zuri_el_inner_section(
				'zr-gal-r2',
				array(
					zuri_el_column( 'zrg-3', 50, array( zuri_el_image( 'zrg-i3', zuri_get_media_asset( 'zr_gallery_3' ), 'Corporate' ) ), array( '_inline_size_tablet' => 50, '_inline_size_mobile' => 50 ) ),
					zuri_el_column( 'zrg-4', 50, array( zuri_el_image( 'zrg-i4', zuri_get_media_asset( 'zr_gallery_4' ), 'Centerpiece' ) ), array( '_inline_size_tablet' => 50, '_inline_size_mobile' => 50 ) ),
				)
			);

			$left = zuri_el_column(
				'zr-left',
				42,
				array(
					zuri_el_heading( 'zr-h2', 'Curated Floral Artistry', 'h2', '#111111', 34 ),
					zuri_el_gold_divider( 'zr-div', 'left' ),
					zuri_el_text( 'zr-intro', '<p>Every stem is selected for freshness, texture, and harmony. Whether you need a luxury hand-tied bouquet or full event floral styling, Zuri Rose brings your vision into bloom.</p>', '#4B5563', 15 ),
					$gal1,
					$gal2,
				),
				array(
					'_inline_size_tablet' => 100,
					'_inline_size_mobile' => 100,
					'padding'             => zuri_el_dims( 0, 24, 24, 0, false ),
					'padding_tablet'      => zuri_el_dims( 0, 0, 32, 0, false ),
					'padding_mobile'      => zuri_el_dims( 0, 0, 24, 0, false ),
				)
			);

			$right = zuri_el_form_card_column( 'zr-form', 'Zuri Rose Order & Quote Form', 'Tell us the occasion, palette, and delivery date for a tailored floral quote.', 'rose', 58 );

			return array(
				$hero,
				zuri_el_section(
					'zr-main',
					array( $left, $right ),
					array(
						'layout'        => 'boxed',
						'content_width' => array( 'unit' => 'px', 'size' => 1280 ),
						'padding'       => zuri_el_dims( 64, 24, 64, 24, false ),
					)
				),
			);

		case 'zss':
			$hero = zuri_el_hero_section(
				'zss-hero',
				'ZLG Division',
				'Zuri <span style="color:#D4AF37;">Shuttle Services</span>',
				'Reliable executive airport transfers, corporate commutes, and private group charters across the city and beyond.',
				zuri_get_media_asset( 'zss_hero' )
			);

			$left = zuri_el_column(
				'zss-left',
				42,
				array(
					zuri_el_heading( 'zss-h2', 'Executive Fleet Highlights', 'h2', '#111111', 34 ),
					zuri_el_gold_divider( 'zss-div', 'left' ),
					zuri_el_text( 'zss-intro', '<p>Arrive relaxed and on schedule. ZSS delivers clean, air-conditioned vehicles driven by courteous professionals tailored to corporate and private itineraries.</p>', '#4B5563', 15 ),
					zuri_el_icon_box( 'zss-f1', 'fas fa-plane-arrival', 'Airport Transfers', 'Punctual flight tracking and meet-and-greet pickup.', 'left', array( 'background_background' => 'classic', 'background_color' => '#FFFFFF', 'padding' => zuri_el_dims( 14, 16, 14, 16, false ), 'border_border' => 'solid', 'border_width' => zuri_el_dims( 1, 1, 1, 1, true ), 'border_color' => '#E5E7EB', 'border_radius' => zuri_el_dims( 12, 12, 12, 12, true ) ) ),
					zuri_el_icon_box( 'zss-f2', 'fas fa-building', 'Corporate Commutes', 'Daily staff shuttles and executive transfers.', 'left', array( 'background_background' => 'classic', 'background_color' => '#FFFFFF', 'padding' => zuri_el_dims( 14, 16, 14, 16, false ), 'border_border' => 'solid', 'border_width' => zuri_el_dims( 1, 1, 1, 1, true ), 'border_color' => '#E5E7EB', 'border_radius' => zuri_el_dims( 12, 12, 12, 12, true ) ) ),
					zuri_el_icon_box( 'zss-f3', 'fas fa-users', 'Private Group Charters', 'Events, weddings, and conference logistics.', 'left', array( 'background_background' => 'classic', 'background_color' => '#FFFFFF', 'padding' => zuri_el_dims( 14, 16, 14, 16, false ), 'border_border' => 'solid', 'border_width' => zuri_el_dims( 1, 1, 1, 1, true ), 'border_color' => '#E5E7EB', 'border_radius' => zuri_el_dims( 12, 12, 12, 12, true ) ) ),
					zuri_el_image( 'zss-img', zuri_get_media_asset( 'zss_side' ), 'ZSS Shuttle Fleet' ),
				),
				array(
					'_inline_size_tablet' => 100,
					'_inline_size_mobile' => 100,
					'padding'             => zuri_el_dims( 0, 24, 24, 0, false ),
					'padding_tablet'      => zuri_el_dims( 0, 0, 32, 0, false ),
					'padding_mobile'      => zuri_el_dims( 0, 0, 24, 0, false ),
				)
			);

			$right = zuri_el_form_card_column( 'zss-form', 'ZSS Shuttle Booking Form', 'Reserve your transfer or group charter and receive quick confirmation.', 'zss', 58 );

			return array(
				$hero,
				zuri_el_section(
					'zss-main',
					array( $left, $right ),
					array(
						'layout'        => 'boxed',
						'content_width' => array( 'unit' => 'px', 'size' => 1280 ),
						'padding'       => zuri_el_dims( 64, 24, 64, 24, false ),
					)
				),
			);

		case 'about':
			$banner = zuri_el_section(
				'about-banner',
				array(
					zuri_el_column(
						'ab-col',
						100,
						array(
							zuri_el_eyebrow( 'ab-eye', 'Who We Are', '#D4AF37', 'center' ),
							zuri_el_heading( 'ab-h1', 'About ZLG Holdings', 'h1', '#FFFFFF', 48, array( 'align' => 'center' ) ),
						)
					),
				),
				array(
					'background_background' => 'classic',
					'background_color'      => '#111111',
					'border_border'         => 'solid',
					'border_width'          => zuri_el_dims( 0, 0, 1, 0, false ),
					'border_color'          => 'rgba(197,160,89,0.35)',
					'padding'               => zuri_el_dims( 64, 24, 64, 24, false ),
				)
			);

			$story = zuri_el_section(
				'about-story',
				array(
					zuri_el_column(
						'as-left',
						50,
						array(
							zuri_el_heading( 'as-h2', 'One Standard of Excellence', 'h2', '#111111', 38 ),
							zuri_el_gold_divider( 'as-div', 'left' ),
							zuri_el_text( 'as-p1', '<p>ZLG Holdings was founded on a simple promise: to bring corporate-grade reliability, warmth, and luxury craftsmanship to everyday and milestone services. Rather than juggling multiple uncoordinated providers, our clients trust one dedicated group.</p>', '#374151', 16 ),
							zuri_el_text( 'as-p2', '<p>From safely transporting children with <strong>Zuri Kids</strong> and executives with <strong>ZSS</strong>, to designing unforgettable gatherings through <strong>Zuri Luxe</strong> and bespoke florals via <strong>Zuri Rose</strong>, every division shares the same commitment to punctuality, care, and attention to detail.</p>', '#374151', 16 ),
						),
						array(
							'_inline_size_tablet' => 100,
							'_inline_size_mobile' => 100,
							'padding'             => zuri_el_dims( 16, 28, 16, 0, false ),
							'padding_tablet'      => zuri_el_dims( 0, 0, 24, 0, false ),
						)
					),
					zuri_el_column(
						'as-right',
						50,
						array(
							zuri_el_image( 'as-img', zuri_get_media_asset( 'about_img' ), 'About ZLG Holdings' ),
						),
						array(
							'_inline_size_tablet' => 100,
							'_inline_size_mobile' => 100,
						)
					),
				),
				array(
					'layout'        => 'boxed',
					'content_width' => array( 'unit' => 'px', 'size' => 1280 ),
					'padding'       => zuri_el_dims( 64, 24, 24, 24, false ),
				)
			);

			$mv = zuri_el_section(
				'about-mv',
				array(
					zuri_el_column(
						'amv-1',
						50,
						array(
							zuri_el_icon_box( 'amv-ib1', 'fas fa-bullseye', 'Our Mission', "To deliver dependable, safe, and elevated transport, floral, and event coordination services that simplify our clients' lives and celebrate their most important moments.", 'left' ),
						),
						array(
							'_inline_size_tablet'   => 50,
							'_inline_size_mobile'   => 100,
							'background_background' => 'classic',
							'background_color'      => '#FFFFFF',
							'border_border'         => 'solid',
							'border_width'          => zuri_el_dims( 1, 1, 1, 1, true ),
							'border_color'          => '#E5E7EB',
							'border_radius'         => zuri_el_dims( 16, 16, 16, 16, true ),
							'padding'               => zuri_el_dims( 28, 28, 28, 28, true ),
							'margin'                => zuri_el_dims( 0, 12, 16, 0, false ),
							'margin_mobile'         => zuri_el_dims( 0, 0, 16, 0, false ),
						)
					),
					zuri_el_column(
						'amv-2',
						50,
						array(
							zuri_el_icon_box( 'amv-ib2', 'fas fa-eye', 'Our Vision', "To be the region's most trusted multi-service holdings brand, recognized for integrity, timeless design, and world-class client care.", 'left' ),
						),
						array(
							'_inline_size_tablet'   => 50,
							'_inline_size_mobile'   => 100,
							'background_background' => 'classic',
							'background_color'      => '#FFFFFF',
							'border_border'         => 'solid',
							'border_width'          => zuri_el_dims( 1, 1, 1, 1, true ),
							'border_color'          => '#E5E7EB',
							'border_radius'         => zuri_el_dims( 16, 16, 16, 16, true ),
							'padding'               => zuri_el_dims( 28, 28, 28, 28, true ),
							'margin'                => zuri_el_dims( 0, 0, 16, 12, false ),
							'margin_mobile'         => zuri_el_dims( 0, 0, 16, 0, false ),
						)
					),
				),
				array(
					'layout'        => 'boxed',
					'content_width' => array( 'unit' => 'px', 'size' => 1280 ),
					'padding'       => zuri_el_dims( 16, 24, 72, 24, false ),
				)
			);

			return array( $banner, $story, $mv );

		case 'contact':
			$banner = zuri_el_section(
				'contact-banner',
				array(
					zuri_el_column(
						'cb-col',
						100,
						array(
							zuri_el_eyebrow( 'cb-eye', 'Get In Touch', '#D4AF37', 'center' ),
							zuri_el_heading( 'cb-h1', 'Contact ZLG Holdings', 'h1', '#FFFFFF', 48, array( 'align' => 'center' ) ),
						)
					),
				),
				array(
					'background_background' => 'classic',
					'background_color'      => '#111111',
					'border_border'         => 'solid',
					'border_width'          => zuri_el_dims( 0, 0, 1, 0, false ),
					'border_color'          => 'rgba(197,160,89,0.35)',
					'padding'               => zuri_el_dims( 64, 24, 64, 24, false ),
				)
			);

			$left = zuri_el_column(
				'ct-left',
				42,
				array(
					zuri_el_heading( 'ct-h2', 'Direct Channels', 'h2', '#D4AF37', 30 ),
					zuri_el_icon_box( 'ct-ph', 'fas fa-phone', 'Phone / WhatsApp', $phone, 'left', array( 'title_color' => '#9CA3AF', 'description_color' => '#FFFFFF' ) ),
					zuri_el_icon_box( 'ct-em', 'fas fa-envelope', 'Email', $email, 'left', array( 'title_color' => '#9CA3AF', 'description_color' => '#FFFFFF' ) ),
					zuri_el_icon_box( 'ct-hr', 'fas fa-clock', 'Operating Hours', str_replace( "\n", ' | ', $hours ), 'left', array( 'title_color' => '#9CA3AF', 'description_color' => '#E5E7EB' ) ),
					zuri_el_icon_box( 'ct-loc', 'fas fa-map-marker-alt', 'Location', $location, 'left', array( 'title_color' => '#9CA3AF', 'description_color' => '#E5E7EB' ) ),
					zuri_el_button( 'ct-wa', 'Chat on WhatsApp', 'https://wa.me/' . $whatsapp, '#C5A059', '#111111', array( 'align' => 'justify' ) ),
				),
				array(
					'_inline_size_tablet'   => 100,
					'_inline_size_mobile'   => 100,
					'background_background' => 'classic',
					'background_color'      => '#111111',
					'border_border'         => 'solid',
					'border_width'          => zuri_el_dims( 1, 1, 1, 1, true ),
					'border_color'          => 'rgba(197,160,89,0.35)',
					'border_radius'         => zuri_el_dims( 16, 16, 16, 16, true ),
					'padding'               => zuri_el_dims( 32, 32, 32, 32, true ),
					'margin'                => zuri_el_dims( 0, 20, 24, 0, false ),
					'margin_tablet'         => zuri_el_dims( 0, 0, 28, 0, false ),
					'margin_mobile'         => zuri_el_dims( 0, 0, 24, 0, false ),
				)
			);

			$right = zuri_el_form_card_column( 'ct-form', 'Send a Message', 'We typically respond within one business day.', 'contact', 58 );

			return array(
				$banner,
				zuri_el_section(
					'ct-main',
					array( $left, $right ),
					array(
						'layout'        => 'boxed',
						'content_width' => array( 'unit' => 'px', 'size' => 1280 ),
						'padding'       => zuri_el_dims( 64, 24, 64, 24, false ),
					)
				),
			);

		case 'terms':
			return array(
				zuri_el_section(
					'terms-banner',
					array(
						zuri_el_column(
							'tb-col',
							100,
							array(
								zuri_el_heading( 'tb-h1', 'Terms &amp; Conditions', 'h1', '#FFFFFF', 44 ),
								zuri_el_text( 'tb-date', '<p>Last updated: ' . esc_html( gmdate( 'F Y' ) ) . '</p>', '#D1D5DB', 14 ),
							)
						),
					),
					array(
						'layout'                => 'boxed',
						'content_width'         => array( 'unit' => 'px', 'size' => 896 ),
						'background_background' => 'classic',
						'background_color'      => '#111111',
						'border_border'         => 'solid',
						'border_width'          => zuri_el_dims( 0, 0, 1, 0, false ),
						'border_color'          => 'rgba(197,160,89,0.35)',
						'padding'               => zuri_el_dims( 56, 24, 56, 24, false ),
					)
				),
				zuri_el_section(
					'terms-body',
					array(
						zuri_el_column(
							'tb-body-col',
							100,
							array(
								zuri_el_heading( 't1-h', '1. General Bookings', 'h2', '#111111', 26 ),
								zuri_el_text( 't1-p', '<p>Submitting an inquiry or booking form on this website constitutes a request for service availability and pricing. A booking is only confirmed once ZLG Holdings (Pty) Ltd issues written confirmation and any required deposit is received.</p>', '#374151', 15 ),
								zuri_el_heading( 't2-h', '2. Cancellations &amp; Refunds', 'h2', '#111111', 26 ),
								zuri_el_text( 't2-p', '<p>Cancellations must be communicated in writing via email or WhatsApp. Deposits for bespoke floral orders (Zuri Rose) and event bookings (Zuri Luxe) may be non-refundable once materials or vendor commitments are secured.</p>', '#374151', 15 ),
								zuri_el_heading( 't3-h', '3. Zuri Kids Safety &amp; Liability', 'h2', '#111111', 26 ),
								zuri_el_text( 't3-p', '<p>Parents/guardians must provide accurate pickup, drop-off, and emergency contact details. Children are released only to authorized individuals. While we maintain strict safety standards and vetted drivers, schedules may occasionally adjust due to traffic or weather conditions.</p>', '#374151', 15 ),
								zuri_el_heading( 't4-h', '4. ZSS Shuttle Policies', 'h2', '#111111', 26 ),
								zuri_el_text( 't4-p', '<p>Passengers are expected to be ready at the agreed pickup time and location. Waiting times exceeding agreed grace periods or last-minute route changes may incur additional fees.</p>', '#374151', 15 ),
							),
							array(
								'background_background' => 'classic',
								'background_color'      => '#FFFFFF',
								'border_border'         => 'solid',
								'border_width'          => zuri_el_dims( 1, 1, 1, 1, true ),
								'border_color'          => '#E5E7EB',
								'border_radius'         => zuri_el_dims( 16, 16, 16, 16, true ),
								'padding'               => zuri_el_dims( 36, 36, 36, 36, true ),
							)
						),
					),
					array(
						'layout'        => 'boxed',
						'content_width' => array( 'unit' => 'px', 'size' => 896 ),
						'padding'       => zuri_el_dims( 48, 24, 64, 24, false ),
					)
				),
			);

		case 'privacy':
			return array(
				zuri_el_section(
					'privacy-banner',
					array(
						zuri_el_column(
							'pb-col',
							100,
							array(
								zuri_el_heading( 'pb-h1', 'Privacy Policy', 'h1', '#FFFFFF', 44 ),
								zuri_el_text( 'pb-date', '<p>Last updated: ' . esc_html( gmdate( 'F Y' ) ) . '</p>', '#D1D5DB', 14 ),
							)
						),
					),
					array(
						'layout'                => 'boxed',
						'content_width'         => array( 'unit' => 'px', 'size' => 896 ),
						'background_background' => 'classic',
						'background_color'      => '#111111',
						'border_border'         => 'solid',
						'border_width'          => zuri_el_dims( 0, 0, 1, 0, false ),
						'border_color'          => 'rgba(197,160,89,0.35)',
						'padding'               => zuri_el_dims( 56, 24, 56, 24, false ),
					)
				),
				zuri_el_section(
					'privacy-body',
					array(
						zuri_el_column(
							'pb-body-col',
							100,
							array(
								zuri_el_heading( 'p1-h', '1. Data We Collect', 'h2', '#111111', 26 ),
								zuri_el_text( 'p1-p', '<p>ZLG Holdings (Pty) Ltd collects only the information you voluntarily submit through our booking and contact forms, such as your name, phone/WhatsApp number, email address, event or delivery details, and route preferences.</p>', '#374151', 15 ),
								zuri_el_heading( 'p2-h', "2. Handling of Minors' Information (Zuri Kids)", 'h2', '#111111', 26 ),
								zuri_el_text( 'p2-p', "<p>Details submitted regarding children (name, age/grade, school, and pickup area) are strictly provided by a parent or legal guardian and are used exclusively to plan and execute safe school transport. We never sell or share minors' information with third-party marketers.</p>", '#374151', 15 ),
								zuri_el_heading( 'p3-h', '3. How Form Submissions Are Used', 'h2', '#111111', 26 ),
								zuri_el_text( 'p3-p', '<p>Your submissions are used to respond to inquiries, generate quotes, coordinate services across our divisions, and maintain booking records.</p>', '#374151', 15 ),
								zuri_el_heading( 'p4-h', '4. Your Rights &amp; Contact', 'h2', '#111111', 26 ),
								zuri_el_text( 'p4-p', '<p>You may request to update, access, or delete your personal information at any time by contacting us at <strong><a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a></strong>.</p>', '#374151', 15 ),
							),
							array(
								'background_background' => 'classic',
								'background_color'      => '#FFFFFF',
								'border_border'         => 'solid',
								'border_width'          => zuri_el_dims( 1, 1, 1, 1, true ),
								'border_color'          => '#E5E7EB',
								'border_radius'         => zuri_el_dims( 16, 16, 16, 16, true ),
								'padding'               => zuri_el_dims( 36, 36, 36, 36, true ),
							)
						),
					),
					array(
						'layout'        => 'boxed',
						'content_width' => array( 'unit' => 'px', 'size' => 896 ),
						'padding'       => zuri_el_dims( 48, 24, 64, 24, false ),
					)
				),
			);

		default:
			return null;
	}
}

/**
 * Recursively check whether an Elementor elements tree contains at least one widget.
 *
 * @param array $elements Elementor elements array.
 * @return bool
 */
function zuri_elementor_tree_has_widgets( $elements ) {
	if ( ! is_array( $elements ) ) {
		return false;
	}
	foreach ( $elements as $el ) {
		if ( ! is_array( $el ) ) {
			continue;
		}
		if ( isset( $el['elType'] ) && 'widget' === $el['elType'] ) {
			return true;
		}
		if ( ! empty( $el['elements'] ) && zuri_elementor_tree_has_widgets( $el['elements'] ) ) {
			return true;
		}
	}
	return false;
}

/**
 * Determine if a post currently has empty Elementor data (or only empty sections with 0 widgets).
 *
 * @param int $post_id Post ID.
 * @return bool
 */
function zuri_elementor_data_is_empty( $post_id ) {
	$raw = get_post_meta( $post_id, '_elementor_data', true );
	if ( empty( $raw ) ) {
		return true;
	}
	$decoded = is_string( $raw ) ? json_decode( $raw, true ) : $raw;
	if ( ! is_array( $decoded ) || empty( $decoded ) ) {
		return true;
	}
	return ! zuri_elementor_tree_has_widgets( $decoded );
}

/**
 * Delete any blank Elementor autosave revision on a post so Elementor's editor
 * never loads a stale empty autosave over newly seeded widgets.
 *
 * @param int  $post_id Post ID.
 * @param bool $force   Delete autosave even if it contains widgets.
 */
function zuri_clear_elementor_autosave( $post_id, $force = false ) {
	$autosave = wp_get_post_autosave( $post_id );
	if ( ! $autosave instanceof WP_Post ) {
		return;
	}
	if ( $force || zuri_elementor_data_is_empty( $autosave->ID ) ) {
		wp_delete_post_revision( $autosave->ID );
	}
}

/**
 * Write Elementor layout JSON onto a given page post.
 * Uses Elementor's native Document::save() when available and clears stale blank autosaves.
 *
 * @param int    $post_id Page ID.
 * @param string $slug    Page slug matching one of the 9 ZLG pages.
 * @param bool   $force   Overwrite existing Elementor content if true.
 * @return bool True if populated, false otherwise.
 */
function zuri_seed_elementor_page( $post_id, $slug, $force = false ) {
	$post_id = (int) $post_id;
	if ( ! $post_id ) {
		return false;
	}

	// Always clear any blank autosave revision that would mask seeded content in the editor.
	zuri_clear_elementor_autosave( $post_id, $force );

	if ( ! $force && ! zuri_elementor_data_is_empty( $post_id ) ) {
		return false;
	}

	$elements = zuri_get_elementor_template_for_slug( $slug );
	if ( empty( $elements ) ) {
		return false;
	}

	$version = defined( 'ELEMENTOR_VERSION' ) ? ELEMENTOR_VERSION : '3.25.0';

	update_post_meta( $post_id, '_elementor_edit_mode', 'builder' );
	update_post_meta( $post_id, '_elementor_template_type', 'wp-page' );
	update_post_meta( $post_id, '_elementor_version', $version );
	update_post_meta( $post_id, '_elementor_page_settings', array( 'hide_title' => 'yes' ) );
	update_post_meta( $post_id, '_elementor_data', wp_slash( wp_json_encode( $elements ) ) );
	delete_post_meta( $post_id, '_elementor_css' );
	clean_post_cache( $post_id );

	// Also save through Elementor's native document API so editor state & CSS regenerate cleanly.
	if ( did_action( 'elementor/loaded' ) && class_exists( '\Elementor\Plugin' ) ) {
		$plugin = \Elementor\Plugin::$instance;
		if ( isset( $plugin->documents ) && method_exists( $plugin->documents, 'get' ) ) {
			$document = $plugin->documents->get( $post_id, false );
			if ( $document && method_exists( $document, 'save' ) ) {
				$document->save(
					array(
						'elements' => $elements,
						'settings' => array( 'hide_title' => 'yes' ),
					)
				);
			}
		}
	}

	return true;
}

/**
 * Clear Elementor's compiled CSS cache so freshly seeded layouts style immediately.
 */
function zuri_clear_elementor_cache() {
	if ( did_action( 'elementor/loaded' ) && class_exists( '\Elementor\Plugin' ) ) {
		$plugin = \Elementor\Plugin::$instance;
		if ( isset( $plugin->files_manager ) && method_exists( $plugin->files_manager, 'clear_cache' ) ) {
			$plugin->files_manager->clear_cache();
		}
	}
}

/**
 * Seed Elementor layouts for all 9 ZLG pages that don't yet have Elementor content.
 * Also covers whichever page is assigned as WordPress's static Front Page (page_on_front).
 *
 * @param bool $force Overwrite existing Elementor data if true.
 * @return int Number of pages populated.
 */
function zuri_seed_all_elementor_pages( $force = false ) {
	$pages   = zuri_get_required_pages();
	$seeded  = array();
	$count   = 0;

	// Always include the currently assigned static Front Page as 'home'.
	$front_id = (int) get_option( 'page_on_front' );
	if ( $front_id ) {
		$seeded[ $front_id ] = true;
		if ( zuri_seed_elementor_page( $front_id, 'home', $force ) ) {
			$count++;
		}
	}

	foreach ( $pages as $slug => $cfg ) {
		$page = get_page_by_path( $slug );
		if ( $page instanceof WP_Post && empty( $seeded[ $page->ID ] ) ) {
			$seeded[ $page->ID ] = true;
			if ( zuri_seed_elementor_page( $page->ID, $slug, $force ) ) {
				$count++;
			}
		}
	}

	if ( $count > 0 ) {
		zuri_clear_elementor_cache();
	}

	return $count;
}

/**
 * Resolve the ZLG page slug for a given post ID (also maps the assigned Front Page to 'home').
 *
 * @param WP_Post $post Post object.
 * @return string|null
 */
function zuri_resolve_slug_for_post( $post ) {
	$required = zuri_get_required_pages();
	if ( isset( $required[ $post->post_name ] ) ) {
		return $post->post_name;
	}
	if ( (int) get_option( 'page_on_front' ) === (int) $post->ID ) {
		return 'home';
	}
	return null;
}

/**
 * Auto-seed Elementor content for any of the 9 pages right when the user clicks
 * "Edit with Elementor" if that page's Elementor canvas is currently blank.
 */
function zuri_maybe_seed_on_elementor_edit() {
	if ( ! is_admin() || ! isset( $_GET['action'] ) || 'elementor' !== $_GET['action'] || empty( $_GET['post'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return;
	}

	$post_id = absint( $_GET['post'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$post    = get_post( $post_id );
	if ( ! $post instanceof WP_Post || 'page' !== $post->post_type ) {
		return;
	}

	$slug = zuri_resolve_slug_for_post( $post );
	if ( $slug ) {
		zuri_clear_elementor_autosave( $post->ID, false );
		if ( zuri_elementor_data_is_empty( $post->ID ) ) {
			zuri_seed_elementor_page( $post->ID, $slug, false );
			zuri_clear_elementor_cache();
		}
	}
}
add_action( 'load-post.php', 'zuri_maybe_seed_on_elementor_edit', 1 );

/**
 * Also ensure the Elementor preview iframe never opens empty on the 9 ZLG pages.
 */
function zuri_maybe_seed_on_elementor_preview() {
	if ( ! isset( $_GET['elementor-preview'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return;
	}
	$post_id = absint( $_GET['elementor-preview'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$post    = get_post( $post_id );
	if ( ! $post instanceof WP_Post || 'page' !== $post->post_type ) {
		return;
	}
	$slug = zuri_resolve_slug_for_post( $post );
	if ( $slug ) {
		zuri_clear_elementor_autosave( $post->ID, false );
		if ( zuri_elementor_data_is_empty( $post->ID ) ) {
			zuri_seed_elementor_page( $post->ID, $slug, false );
			zuri_clear_elementor_cache();
		}
	}
}
add_action( 'template_redirect', 'zuri_maybe_seed_on_elementor_preview', 1 );

/**
 * One-time safe seed when Elementor is active and the theme updates or activates.
 */
function zuri_maybe_auto_seed_elementor_once() {
	if ( ! did_action( 'elementor/loaded' ) && ! class_exists( '\Elementor\Plugin' ) ) {
		return;
	}

	$flag_key = 'zuri_elementor_seeded_v1';
	if ( get_option( $flag_key ) ) {
		return;
	}

	zuri_seed_all_elementor_pages( false );
	update_option( $flag_key, ZURI_THEME_VERSION );
}
add_action( 'admin_init', 'zuri_maybe_auto_seed_elementor_once' );
