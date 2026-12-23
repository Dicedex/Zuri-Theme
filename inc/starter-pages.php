<?php
/**
 * Automatic creation of the 9 ZGL Holdings pages (with editable Gutenberg content
 * for legal pages) plus an Astra/Kadence-style Appearance -> Zuri Theme Setup screen.
 *
 * @package Zuri-Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default Gutenberg content seeded into the Terms & Conditions page so admins
 * can edit every word inside Pages -> Edit without touching PHP.
 *
 * @return string
 */
function zuri_get_default_terms_content() {
	return <<<'HTML'
<!-- wp:heading {"level":2} -->
<h2>1. General Bookings</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Submitting an inquiry or booking form on this website constitutes a request for service availability and pricing. A booking is only confirmed once ZGL Holdings issues written confirmation and any required deposit is received.</p>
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
	$email = esc_html( zuri_get_option( 'zuri_email', 'hello@zglholdings.com' ) );
	return <<<HTML
<!-- wp:heading {"level":2} -->
<h2>1. Data We Collect</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>We collect only the information you voluntarily submit through our booking and contact forms, such as your name, phone/WhatsApp number, email address, event or delivery details, and route preferences.</p>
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
 * Create any missing pages among the 9 ZGL Holdings pages and configure Home as front page.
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
			// Ensure Terms & Privacy have editable content if still blank.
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

	// If Elementor is active, automatically seed editable Elementor layouts on empty ZGL pages.
	if ( function_exists( 'zuri_seed_all_elementor_pages' ) && ( did_action( 'elementor/loaded' ) || class_exists( '\Elementor\Plugin' ) ) ) {
		zuri_seed_all_elementor_pages( false );
	}

	return $created;
}
add_action( 'after_switch_theme', 'zuri_theme_create_default_pages' );

/**
 * Register the Appearance -> Zuri Theme Setup dashboard page (Astra/Kadence-style hub).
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

	$notice = '';
	if ( isset( $_POST['zuri_create_pages_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['zuri_create_pages_nonce'] ) ), 'zuri_create_pages_action' ) ) {
		$count  = zuri_theme_create_default_pages();
		$notice = sprintf(
			/* translators: %d: number of pages created */
			_n( '%d missing page was created and configured.', '%d missing pages were created and configured.', $count, 'zuri-theme' ),
			$count
		);
		if ( 0 === $count ) {
			$notice = __( 'All 9 ZGL Holdings pages already exist and are ready to edit.', 'zuri-theme' );
		}
	} elseif ( isset( $_POST['zuri_seed_el_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['zuri_seed_el_nonce'] ) ), 'zuri_seed_el_action' ) ) {
		$force  = ! empty( $_POST['zuri_seed_el_force'] );
		$count  = function_exists( 'zuri_seed_all_elementor_pages' ) ? zuri_seed_all_elementor_pages( $force ) : 0;
		$notice = sprintf(
			/* translators: %d: number of pages populated with Elementor layouts */
			_n( 'Populated Elementor layout on %d page.', 'Populated Elementor layouts on %d pages.', $count, 'zuri-theme' ),
			$count
		);
		if ( 0 === $count ) {
			$notice = __( 'All existing ZGL pages already have Elementor content.', 'zuri-theme' );
		}
	}

	$pages             = zuri_get_required_pages();
	$has_elementor     = did_action( 'elementor/loaded' ) || class_exists( '\Elementor\Plugin' );
	$customize_url     = admin_url( 'customize.php' );
	$menus_url         = admin_url( 'nav-menus.php' );
	$inquiries_url     = admin_url( 'edit.php?post_type=zgl_inquiry' );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Zuri-Theme Setup & Quick Controls', 'zuri-theme' ); ?> <span style="font-size:13px;font-weight:normal;color:#666;">v<?php echo esc_html( ZURI_THEME_VERSION ); ?></span></h1>
		<p><?php esc_html_e( 'Manage colors, typography, header/footer, all 9 pages, Elementor layouts, and form inquiries right from WordPress.', 'zuri-theme' ); ?></p>

		<?php if ( $notice ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php echo esc_html( $notice ); ?></p></div>
		<?php endif; ?>

		<div style="display:flex;flex-wrap:wrap;gap:12px;margin:18px 0 24px;">
			<a class="button button-primary" href="<?php echo esc_url( add_query_arg( 'autofocus[panel]', 'zuri_panel_global', $customize_url ) ); ?>"><?php esc_html_e( 'Colors & Typography', 'zuri-theme' ); ?></a>
			<a class="button" href="<?php echo esc_url( add_query_arg( 'autofocus[panel]', 'zuri_panel_header_footer', $customize_url ) ); ?>"><?php esc_html_e( 'Header, Footer & Contact', 'zuri-theme' ); ?></a>
			<a class="button" href="<?php echo esc_url( add_query_arg( 'autofocus[panel]', 'zuri_panel_home', $customize_url ) ); ?>"><?php esc_html_e( 'Edit Home Sections', 'zuri-theme' ); ?></a>
			<a class="button" href="<?php echo esc_url( add_query_arg( 'autofocus[panel]', 'zuri_panel_pages', $customize_url ) ); ?>"><?php esc_html_e( 'Edit Division Pages', 'zuri-theme' ); ?></a>
			<a class="button" href="<?php echo esc_url( $menus_url ); ?>"><?php esc_html_e( 'Menus', 'zuri-theme' ); ?></a>
			<a class="button" href="<?php echo esc_url( $inquiries_url ); ?>"><?php esc_html_e( 'View ZGL Inquiries', 'zuri-theme' ); ?></a>
		</div>

		<h2><?php esc_html_e( '9 Site Pages', 'zuri-theme' ); ?></h2>
		<table class="widefat striped" style="max-width:960px;">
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

		<div style="display:flex;flex-wrap:wrap;gap:10px;margin-top:16px;">
			<form method="post">
				<?php wp_nonce_field( 'zuri_create_pages_action', 'zuri_create_pages_nonce' ); ?>
				<button type="submit" class="button button-secondary"><?php esc_html_e( 'Create / Restore Missing Pages & Legal Content', 'zuri-theme' ); ?></button>
			</form>
			<form method="post">
				<?php wp_nonce_field( 'zuri_seed_el_action', 'zuri_seed_el_nonce' ); ?>
				<button type="submit" class="button button-primary"><?php esc_html_e( 'Populate Empty Elementor Layouts', 'zuri-theme' ); ?></button>
			</form>
			<form method="post" onsubmit="return confirm('Reset ALL 9 ZGL pages to the starter Elementor designs? Any custom Elementor edits on those 9 pages will be replaced.');">
				<?php wp_nonce_field( 'zuri_seed_el_action', 'zuri_seed_el_nonce' ); ?>
				<input type="hidden" name="zuri_seed_el_force" value="1" />
				<button type="submit" class="button"><?php esc_html_e( 'Reset All 9 Elementor Layouts', 'zuri-theme' ); ?></button>
			</form>
		</div>

		<h2 style="margin-top:28px;"><?php esc_html_e( 'Booking Form Shortcodes (for Elementor & Block Editor)', 'zuri-theme' ); ?></h2>
		<p><?php esc_html_e( 'Use a Shortcode block/widget anywhere to embed a working AJAX booking form:', 'zuri-theme' ); ?></p>
		<ul style="list-style:disc;margin-left:20px;">
			<li><code>[zgl_form type="home"]</code> — <?php esc_html_e( 'General Inquiry Form', 'zuri-theme' ); ?></li>
			<li><code>[zgl_form type="kids"]</code> — <?php esc_html_e( 'Zuri Kids Booking Form', 'zuri-theme' ); ?></li>
			<li><code>[zgl_form type="luxe"]</code> — <?php esc_html_e( 'Zuri Luxe Consultation Form', 'zuri-theme' ); ?></li>
			<li><code>[zgl_form type="rose"]</code> — <?php esc_html_e( 'Zuri Rose Order / Quote Form', 'zuri-theme' ); ?></li>
			<li><code>[zgl_form type="zss"]</code> — <?php esc_html_e( 'ZSS Shuttle Booking Form', 'zuri-theme' ); ?></li>
			<li><code>[zgl_form type="contact"]</code> — <?php esc_html_e( 'Contact Us Form', 'zuri-theme' ); ?></li>
		</ul>
	</div>
	<?php
}
