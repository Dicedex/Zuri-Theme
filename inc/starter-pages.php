<?php
/**
 * Automatic creation of the 9 ZLG Holdings pages plus an Astra/Kadence-style
 * Appearance -> Zuri Theme Setup hub that manages:
 *  - All 9 Site Pages (with editable Gutenberg legal content)
 *  - Starter Media Library imports (wp-content/uploads/)
 *  - All 4 real WordPress Menus (Appearance -> Menus)
 *  - All 6 WPForms forms (WPForms -> All Forms)
 *  - Native editable Elementor layouts (with real Media Library IDs)
 *
 * @package Zuri-Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default Gutenberg content seeded into the Terms & Conditions page.
 *
 * @return string
 */
function zuri_get_default_terms_content() {
	return <<<'HTML'
<!-- wp:heading {"level":2} -->
<h2>1. General Bookings</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Submitting an inquiry or booking form on this website constitutes a request for service availability and pricing. A booking is only confirmed once ZLG Holdings (Pty) Ltd issues written confirmation and any required deposit is received.</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":2} -->
<h2>2. Cancellations &amp; Refunds</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Cancellations must be communicated in writing via email or WhatsApp. Deposits for bespoke floral orders (Zuri Rose) and event bookings (Zuri Luxe) may be non-refundable once materials or vendor commitments are secured.</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":2} -->
<h2>3. Zuri Kids Safety &amp; Liability</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Parents/guardians must provide accurate pickup, drop-off, and emergency contact details. Children are released only to authorized individuals. While we maintain strict safety standards and vetted drivers, schedules may occasionally adjust due to traffic or weather conditions.</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":2} -->
<h2>4. ZSS Shuttle Policies</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Passengers are expected to be ready at the agreed pickup time and location. Waiting times exceeding agreed grace periods or last-minute route changes may incur additional fees.</p>
<!-- /wp:paragraph -->
HTML;
}

/**
 * Default Gutenberg content seeded into the Privacy Policy page.
 *
 * @return string
 */
function zuri_get_default_privacy_content() {
	$email = esc_html( zuri_get_option( 'zuri_email', 'hello@zlgholdings.co.za' ) );
	return <<<HTML
<!-- wp:heading {"level":2} -->
<h2>1. Data We Collect</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>ZLG Holdings (Pty) Ltd collects only the information you voluntarily submit through our booking and contact forms, such as your name, phone/WhatsApp number, email address, event or delivery details, and route preferences.</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":2} -->
<h2>2. Handling of Minors' Information (Zuri Kids)</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Details submitted regarding children (name, age/grade, school, and pickup area) are strictly provided by a parent or legal guardian and are used exclusively to plan and execute safe school transport. We never sell or share minors' information with third-party marketers.</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":2} -->
<h2>3. How Form Submissions Are Used</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Your submissions are used to respond to inquiries, generate quotes, coordinate services across our divisions, and maintain booking records.</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":2} -->
<h2>4. Your Rights &amp; Contact</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>You may request to update, access, or delete your personal information at any time by contacting us at <strong><a href="mailto:{$email}">{$email}</a></strong>.</p>
<!-- /wp:paragraph -->
HTML;
}

/**
 * Create any missing pages among the 9 ZLG Holdings pages, assign Home as front page,
 * and wire default menus / WPForms / Elementor safely when available.
 *
 * @return int Number of newly created pages.
 */
function zuri_theme_create_default_pages() {
	$pages   = zuri_get_required_pages();
	$home_id = 0;
	$created = 0;

	foreach ( $pages as $slug => $config ) {
		$existing = get_page_by_path( $slug );
		if ( $existing instanceof WP_Post ) {
			if ( 'home' === $slug ) {
				$home_id = $existing->ID;
			}
			if ( '' === trim( $existing->post_content ) && in_array( $slug, array( 'terms', 'privacy' ), true ) ) {
				$seed_content = ( 'terms' === $slug ) ? zuri_get_default_terms_content() : zuri_get_default_privacy_content();
				wp_update_post(
					array(
						'ID'           => $existing->ID,
						'post_content' => $seed_content,
					)
				);
			}
			continue;
		}

		$content = '';
		if ( 'terms' === $slug ) {
			$content = zuri_get_default_terms_content();
		} elseif ( 'privacy' === $slug ) {
			$content = zuri_get_default_privacy_content();
		}

		$page_id = wp_insert_post(
			array(
				'post_title'   => $config['title'],
				'post_name'    => $slug,
				'post_status'  => 'publish',
				'post_type'    => 'page',
				'post_content' => $content,
			)
		);

		if ( $page_id && ! is_wp_error( $page_id ) ) {
			$created++;
			if ( 'default' !== $config['template'] ) {
				update_post_meta( $page_id, '_wp_page_template', $config['template'] );
			}
			if ( 'home' === $slug ) {
				$home_id = $page_id;
			}
		}
	}

	if ( $home_id && 'posts' === get_option( 'show_on_front' ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home_id );
	}

	// Auto-create & assign real WordPress menus.
	if ( function_exists( 'zuri_create_and_assign_menus' ) ) {
		zuri_create_and_assign_menus( false );
	}

	// Auto-create WPForms forms if WPForms is installed & active.
	if ( function_exists( 'zuri_create_wpforms' ) && function_exists( 'zuri_is_wpforms_active' ) && zuri_is_wpforms_active() ) {
		zuri_create_wpforms( false );
	}

	// Auto-seed Elementor layouts if Elementor is active.
	if ( function_exists( 'zuri_seed_all_elementor_pages' ) && ( did_action( 'elementor/loaded' ) || class_exists( '\Elementor\Plugin' ) ) ) {
		zuri_seed_all_elementor_pages( false );
	}

	return $created;
}
add_action( 'after_switch_theme', 'zuri_theme_create_default_pages' );

/**
 * Register the Appearance -> Zuri Theme Setup dashboard page.
 */
function zuri_register_theme_setup_page() {
	add_theme_page(
		__( 'Zuri Theme Setup', 'zuri-theme' ),
		__( 'Zuri Theme Setup', 'zuri-theme' ),
		'manage_options',
		'zuri-theme-setup',
		'zuri_render_theme_setup_page'
	);
}
add_action( 'admin_menu', 'zuri_register_theme_setup_page' );

/**
 * Render the Appearance -> Zuri Theme Setup dashboard screen.
 */
function zuri_render_theme_setup_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$notices = array();

	if ( isset( $_POST['zuri_setup_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['zuri_setup_nonce'] ) ), 'zuri_setup_action' ) ) {
		$action = isset( $_POST['zuri_action'] ) ? sanitize_key( wp_unslash( $_POST['zuri_action'] ) ) : '';

		if ( 'full_setup' === $action ) {
			$pages_created = zuri_theme_create_default_pages();
			$media_stats   = zuri_import_starter_media();
			$menus_changed = zuri_create_and_assign_menus( false );
			$wpf_stats     = zuri_create_wpforms( false );
			$el_count      = ( did_action( 'elementor/loaded' ) || class_exists( '\Elementor\Plugin' ) ) ? zuri_seed_all_elementor_pages( false ) : 0;

			$notices[] = sprintf(
				'Starter setup complete: %d pages created, %d media imported (%d already present, %d failed), %d menus created, %d WPForms created, %d empty Elementor layouts populated.',
				$pages_created,
				$media_stats['imported'],
				$media_stats['existing'],
				$media_stats['failed'],
				$menus_changed,
				$wpf_stats['created'],
				$el_count
			);
		} elseif ( 'pages' === $action ) {
			$count     = zuri_theme_create_default_pages();
			$notices[] = $count ? sprintf( '%d missing page(s) created and configured.', $count ) : 'All 9 ZLG Holdings pages already exist.';
		} elseif ( 'media' === $action ) {
			$m         = zuri_import_starter_media();
			$notices[] = sprintf( 'Media Library import finished: %d imported, %d already present, %d failed.', $m['imported'], $m['existing'], $m['failed'] );
		} elseif ( 'menus' === $action ) {
			$count     = zuri_create_and_assign_menus( false );
			$notices[] = $count ? sprintf( '%d navigation menu(s) created and assigned.', $count ) : 'All 4 navigation menus already exist and are assigned.';
		} elseif ( 'wpforms' === $action ) {
			$w = zuri_create_wpforms( false );
			if ( ! $w['active'] ) {
				$notices[] = 'WPForms is not active yet. Install & activate WPForms Lite first, then click again.';
			} else {
				$notices[] = sprintf( 'WPForms sync finished: %d created, %d already present.', $w['created'], $w['existing'] );
			}
		} elseif ( 'wpforms_reset' === $action ) {
			$w         = zuri_create_wpforms( true );
			$notices[] = $w['active'] ? sprintf( '%d WPForms form(s) rebuilt with theme defaults.', $w['created'] ) : 'WPForms is not active yet.';
		} elseif ( 'el_populate' === $action ) {
			$count     = zuri_seed_all_elementor_pages( false );
			$notices[] = $count ? sprintf( 'Populated Elementor layout on %d empty page(s).', $count ) : 'All existing ZLG pages already have Elementor content.';
		} elseif ( 'el_reset' === $action ) {
			$count     = zuri_seed_all_elementor_pages( true );
			$notices[] = sprintf( 'Reset %d page(s) to the starter Elementor designs (using Media Library images).', $count );
		}
	}

	$pages         = zuri_get_required_pages();
	$menu_defs     = zuri_get_menu_definitions();
	$menu_locs     = get_theme_mod( 'nav_menu_locations', array() );
	$media_status  = zuri_get_media_import_status();
	$wpf_active    = zuri_is_wpforms_active();
	$wpf_defs      = zuri_get_wpforms_definitions();
	$has_elementor = did_action( 'elementor/loaded' ) || class_exists( '\Elementor\Plugin' );
	$customize_url = admin_url( 'customize.php' );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Zuri-Theme Setup & Starter Import', 'zuri-theme' ); ?> <span style="font-size:13px;font-weight:normal;color:#666;">v<?php echo esc_html( ZURI_THEME_VERSION ); ?></span></h1>
		<p><?php esc_html_e( 'Populate your WordPress Pages, Media Library, Menus, WPForms, and Elementor layouts cleanly—just like Astra / Kadence Starter Templates.', 'zuri-theme' ); ?></p>

		<?php foreach ( $notices as $msg ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php echo esc_html( $msg ); ?></p></div>
		<?php endforeach; ?>

		<?php if ( ! $wpf_active ) : ?>
			<div class="notice notice-warning"><p>
				<strong><?php esc_html_e( 'WPForms not detected:', 'zuri-theme' ); ?></strong>
				<?php esc_html_e( 'The theme is currently using its built-in fallback AJAX forms (saved in ZLG Inquiries). To edit all 6 forms visually in WPForms,', 'zuri-theme' ); ?>
				<a href="<?php echo esc_url( admin_url( 'plugin-install.php?s=wpforms+lite&tab=search&type=term' ) ); ?>"><strong><?php esc_html_e( 'install & activate WPForms Lite', 'zuri-theme' ); ?></strong></a>,
				<?php esc_html_e( 'then return here and click Create / Sync WPForms.', 'zuri-theme' ); ?>
			</p></div>
		<?php endif; ?>

		<!-- One-Click Full Setup Banner -->
		<div style="background:#111111;color:#FFFFFF;border:1px solid #C5A059;border-radius:10px;padding:20px 24px;margin:18px 0 22px;max-width:980px;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:16px;">
			<div>
				<h2 style="color:#D4AF37;margin:0 0 4px;font-size:18px;"><?php esc_html_e( 'One-Click Full Starter Setup', 'zuri-theme' ); ?></h2>
				<p style="color:#D1D5DB;margin:0;"><?php esc_html_e( 'Creates the 9 pages, imports all 17 images into Media Library, creates & assigns all 4 menus, creates all 6 WPForms (if active), and syncs Elementor layouts with local image IDs.', 'zuri-theme' ); ?></p>
			</div>
			<form method="post">
				<?php wp_nonce_field( 'zuri_setup_action', 'zuri_setup_nonce' ); ?>
				<input type="hidden" name="zuri_action" value="full_setup" />
				<button type="submit" class="button button-primary button-hero" style="background:#C5A059;border-color:#C5A059;color:#111111;font-weight:700;">
					<?php esc_html_e( 'Run Full Starter Setup', 'zuri-theme' ); ?>
				</button>
			</form>
		</div>

		<!-- Quick Customizer Links -->
		<div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:24px;">
			<a class="button" href="<?php echo esc_url( add_query_arg( 'autofocus[panel]', 'zuri_panel_global', $customize_url ) ); ?>"><?php esc_html_e( 'Colors & Typography', 'zuri-theme' ); ?></a>
			<a class="button" href="<?php echo esc_url( add_query_arg( 'autofocus[panel]', 'zuri_panel_header_footer', $customize_url ) ); ?>"><?php esc_html_e( 'Header, Footer & Contact', 'zuri-theme' ); ?></a>
			<a class="button" href="<?php echo esc_url( admin_url( 'upload.php' ) ); ?>"><?php esc_html_e( 'Media Library', 'zuri-theme' ); ?></a>
			<a class="button" href="<?php echo esc_url( admin_url( 'nav-menus.php' ) ); ?>"><?php esc_html_e( 'Menus', 'zuri-theme' ); ?></a>
			<?php if ( $wpf_active ) : ?>
				<a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=wpforms-overview' ) ); ?>"><?php esc_html_e( 'WPForms', 'zuri-theme' ); ?></a>
			<?php endif; ?>
			<a class="button" href="<?php echo esc_url( admin_url( 'edit.php?post_type=zgl_inquiry' ) ); ?>"><?php esc_html_e( 'Fallback ZLG Inquiries', 'zuri-theme' ); ?></a>
		</div>

		<!-- Media Library Status -->
		<h2><?php esc_html_e( '1. Starter Media Library', 'zuri-theme' ); ?></h2>
		<p>
			<strong><?php echo esc_html( $media_status['count'] . ' / ' . $media_status['total'] ); ?></strong>
			<?php esc_html_e( 'starter images imported into', 'zuri-theme' ); ?> <code>wp-content/uploads/</code>.
		</p>
		<form method="post" style="margin-bottom:24px;">
			<?php wp_nonce_field( 'zuri_setup_action', 'zuri_setup_nonce' ); ?>
			<input type="hidden" name="zuri_action" value="media" />
			<button type="submit" class="button"><?php esc_html_e( 'Import Starter Media to Library', 'zuri-theme' ); ?></button>
		</form>

		<!-- 4 Menus Table -->
		<h2><?php esc_html_e( '2. Navigation Menus (Appearance → Menus)', 'zuri-theme' ); ?></h2>
		<table class="widefat striped" style="max-width:980px;">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Location', 'zuri-theme' ); ?></th>
					<th><?php esc_html_e( 'Menu Name', 'zuri-theme' ); ?></th>
					<th><?php esc_html_e( 'Status', 'zuri-theme' ); ?></th>
					<th><?php esc_html_e( 'Action', 'zuri-theme' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $menu_defs as $loc => $cfg ) : ?>
					<?php
					$assigned_id = isset( $menu_locs[ $loc ] ) ? (int) $menu_locs[ $loc ] : 0;
					$menu_obj    = $assigned_id ? wp_get_nav_menu_object( $assigned_id ) : false;
					?>
					<tr>
						<td><code><?php echo esc_html( $loc ); ?></code></td>
						<td><strong><?php echo esc_html( $menu_obj ? $menu_obj->name : $cfg['name'] ); ?></strong></td>
						<td>
							<?php if ( $menu_obj ) : ?>
								<span style="color:#0a7d32;font-weight:600;"><?php esc_html_e( 'Assigned', 'zuri-theme' ); ?></span>
							<?php else : ?>
								<span style="color:#b32d2e;font-weight:600;"><?php esc_html_e( 'Using fallback', 'zuri-theme' ); ?></span>
							<?php endif; ?>
						</td>
						<td>
							<a href="<?php echo esc_url( $menu_obj ? admin_url( 'nav-menus.php?action=edit&menu=' . $menu_obj->term_id ) : admin_url( 'nav-menus.php' ) ); ?>"><?php esc_html_e( 'Edit in Menus', 'zuri-theme' ); ?></a>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
		<form method="post" style="margin:12px 0 26px;">
			<?php wp_nonce_field( 'zuri_setup_action', 'zuri_setup_nonce' ); ?>
			<input type="hidden" name="zuri_action" value="menus" />
			<button type="submit" class="button"><?php esc_html_e( 'Create / Assign Missing Menus', 'zuri-theme' ); ?></button>
		</form>

		<!-- 6 WPForms Table -->
		<h2><?php esc_html_e( '3. Booking & Inquiry Forms (WPForms)', 'zuri-theme' ); ?></h2>
		<table class="widefat striped" style="max-width:980px;">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Form', 'zuri-theme' ); ?></th>
					<th><?php esc_html_e( 'Theme Shortcode', 'zuri-theme' ); ?></th>
					<th><?php esc_html_e( 'WPForms Status', 'zuri-theme' ); ?></th>
					<th><?php esc_html_e( 'Action', 'zuri-theme' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $wpf_defs as $key => $cfg ) : ?>
					<?php $fid = $wpf_active ? zuri_get_wpform_id( $key ) : 0; ?>
					<tr>
						<td><strong><?php echo esc_html( $cfg['title'] ); ?></strong></td>
						<td><code>[zgl_form type="<?php echo esc_html( $key ); ?>"]</code></td>
						<td>
							<?php if ( $fid ) : ?>
								<span style="color:#0a7d32;font-weight:600;"><?php printf( 'Active (ID #%d)', (int) $fid ); ?></span>
							<?php elseif ( $wpf_active ) : ?>
								<span style="color:#b32d2e;font-weight:600;"><?php esc_html_e( 'Not created yet', 'zuri-theme' ); ?></span>
							<?php else : ?>
								<span style="color:#9a6700;font-weight:600;"><?php esc_html_e( 'Fallback AJAX active', 'zuri-theme' ); ?></span>
							<?php endif; ?>
						</td>
						<td>
							<?php if ( $fid ) : ?>
								<a href="<?php echo esc_url( admin_url( 'admin.php?page=wpforms-builder&view=fields&form_id=' . $fid ) ); ?>"><?php esc_html_e( 'Edit in WPForms', 'zuri-theme' ); ?></a>
							<?php else : ?>
								—
							<?php endif; ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
		<div style="display:flex;flex-wrap:wrap;gap:10px;margin:12px 0 26px;">
			<form method="post">
				<?php wp_nonce_field( 'zuri_setup_action', 'zuri_setup_nonce' ); ?>
				<input type="hidden" name="zuri_action" value="wpforms" />
				<button type="submit" class="button"><?php esc_html_e( 'Create / Sync WPForms', 'zuri-theme' ); ?></button>
			</form>
			<?php if ( $wpf_active ) : ?>
				<form method="post" onsubmit="return confirm('Reset all 6 WPForms forms back to the default ZLG fields and notifications?');">
					<?php wp_nonce_field( 'zuri_setup_action', 'zuri_setup_nonce' ); ?>
					<input type="hidden" name="zuri_action" value="wpforms_reset" />
					<button type="submit" class="button"><?php esc_html_e( 'Reset WPForms to Defaults', 'zuri-theme' ); ?></button>
				</form>
			<?php endif; ?>
		</div>

		<!-- 9 Site Pages Table -->
		<h2><?php esc_html_e( '4. All 9 Site Pages & Elementor Layouts', 'zuri-theme' ); ?></h2>
		<table class="widefat striped" style="max-width:980px;">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Page', 'zuri-theme' ); ?></th>
					<th><?php esc_html_e( 'Slug', 'zuri-theme' ); ?></th>
					<th><?php esc_html_e( 'Purpose', 'zuri-theme' ); ?></th>
					<th><?php esc_html_e( 'Status', 'zuri-theme' ); ?></th>
					<th><?php esc_html_e( 'Actions', 'zuri-theme' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $pages as $slug => $cfg ) : ?>
					<?php $p = get_page_by_path( $slug ); ?>
					<tr>
						<td><strong><?php echo esc_html( $cfg['title'] ); ?></strong></td>
						<td><code><?php echo esc_html( $slug ); ?></code></td>
						<td><?php echo esc_html( $cfg['role'] ); ?></td>
						<td>
							<?php if ( $p instanceof WP_Post ) : ?>
								<span style="color:#0a7d32;font-weight:600;"><?php echo esc_html( ucfirst( $p->post_status ) ); ?></span>
								<?php if ( $has_elementor && function_exists( 'zuri_elementor_data_is_empty' ) ) : ?>
									<br />
									<small style="color:<?php echo zuri_elementor_data_is_empty( $p->ID ) ? '#b32d2e' : '#0a7d32'; ?>;">
										<?php echo zuri_elementor_data_is_empty( $p->ID ) ? esc_html__( 'Elementor: Empty', 'zuri-theme' ) : esc_html__( 'Elementor: Ready', 'zuri-theme' ); ?>
									</small>
								<?php endif; ?>
							<?php else : ?>
								<span style="color:#b32d2e;font-weight:600;"><?php esc_html_e( 'Missing', 'zuri-theme' ); ?></span>
							<?php endif; ?>
						</td>
						<td>
							<?php if ( $p instanceof WP_Post ) : ?>
								<a href="<?php echo esc_url( get_edit_post_link( $p->ID ) ); ?>"><?php esc_html_e( 'Edit', 'zuri-theme' ); ?></a>
								<?php if ( $has_elementor ) : ?>
									| <a href="<?php echo esc_url( admin_url( 'post.php?post=' . $p->ID . '&action=elementor' ) ); ?>"><?php esc_html_e( 'Elementor', 'zuri-theme' ); ?></a>
								<?php endif; ?>
								| <a href="<?php echo esc_url( get_permalink( $p->ID ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'View', 'zuri-theme' ); ?></a>
							<?php else : ?>
								—
							<?php endif; ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
		<div style="display:flex;flex-wrap:wrap;gap:10px;margin-top:12px;">
			<form method="post">
				<?php wp_nonce_field( 'zuri_setup_action', 'zuri_setup_nonce' ); ?>
				<input type="hidden" name="zuri_action" value="pages" />
				<button type="submit" class="button"><?php esc_html_e( 'Create / Restore Missing Pages', 'zuri-theme' ); ?></button>
			</form>
			<form method="post">
				<?php wp_nonce_field( 'zuri_setup_action', 'zuri_setup_nonce' ); ?>
				<input type="hidden" name="zuri_action" value="el_populate" />
				<button type="submit" class="button"><?php esc_html_e( 'Populate Empty Elementor Layouts', 'zuri-theme' ); ?></button>
			</form>
			<form method="post" onsubmit="return confirm('Reset ALL 9 ZLG pages to the starter Elementor designs (with local Media Library images)? Any custom Elementor edits on those 9 pages will be replaced.');">
				<?php wp_nonce_field( 'zuri_setup_action', 'zuri_setup_nonce' ); ?>
				<input type="hidden" name="zuri_action" value="el_reset" />
				<button type="submit" class="button"><?php esc_html_e( 'Reset All 9 Elementor Layouts', 'zuri-theme' ); ?></button>
			</form>
		</div>
	</div>
	<?php
}
