<?php
/**
 * The footer template for Zuri-Theme.
 *
 * @package Zuri-Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$zuri_brand_primary = zuri_get_option( 'zuri_brand_primary', 'ZLG' );
$zuri_brand_accent  = zuri_get_option( 'zuri_brand_accent', 'HOLDINGS' );
$zuri_footer_desc   = zuri_get_option( 'zuri_footer_description', 'Delivering excellence across school transport, luxury event coordination, bespoke florals, and executive shuttle services.' );
$zuri_col1_title    = zuri_get_option( 'zuri_footer_col1_title', 'Our Divisions' );
$zuri_col2_title    = zuri_get_option( 'zuri_footer_col2_title', 'Company' );
$zuri_col3_title    = zuri_get_option( 'zuri_footer_col3_title', 'Legal' );
$zuri_copyright     = zuri_get_option( 'zuri_copyright', 'ZLG Holdings (Pty) Ltd. All rights reserved.' );
$zuri_credit        = zuri_get_option( 'zuri_footer_credit', 'Crafted with elegance in Gold, White & Black.' );
$zuri_hide_footer   = (bool) zuri_get_page_meta( 'hide_footer', false );
?>
<?php do_action( 'zuri_after_content' ); ?>
</main>

<?php do_action( 'zuri_before_footer' ); ?>

<?php if ( ! $zuri_hide_footer && ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'footer' ) ) ) : ?>
<!-- ===================== FOOTER ===================== -->
<footer class="bg-obsidian text-gray-300 border-t border-gold/30 mt-auto">
	<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
		<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
			<!-- Brand Column -->
			<div class="md:col-span-1">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center gap-2.5 mb-3">
					<?php if ( has_custom_logo() ) : ?>
						<?php
						$footer_logo_id  = get_theme_mod( 'custom_logo' );
						$footer_logo_url = wp_get_attachment_image_url( $footer_logo_id, 'full' );
						?>
						<img src="<?php echo esc_url( $footer_logo_url ); ?>"
							 alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"
							 class="w-9 h-9 shrink-0 rounded-full object-cover border border-gold" />
					<?php else : ?>
						<div class="w-8 h-8 shrink-0 rounded-full border border-gold flex items-center justify-center text-gold font-display font-bold"><?php echo esc_html( substr( $zuri_brand_primary ?: 'Z', 0, 1 ) ); ?></div>
					<?php endif; ?>
					<span class="font-display text-xl font-bold text-white tracking-wider"><?php echo esc_html( $zuri_brand_primary ); ?> <span class="text-gold-light"><?php echo esc_html( $zuri_brand_accent ); ?></span></span>
				</a>
				<p class="text-sm text-gray-400 leading-relaxed"><?php echo esc_html( $zuri_footer_desc ); ?></p>
				<?php
				$zuri_socials = array(
					'instagram' => array(
						'url'   => zuri_get_option( 'zuri_social_instagram', '' ),
						'icon'  => 'fa-brands fa-instagram',
						'label' => __( 'Instagram', 'zuri-theme' ),
					),
					'facebook' => array(
						'url'   => zuri_get_option( 'zuri_social_facebook', '' ),
						'icon'  => 'fa-brands fa-facebook-f',
						'label' => __( 'Facebook', 'zuri-theme' ),
					),
					'tiktok' => array(
						'url'   => zuri_get_option( 'zuri_social_tiktok', '' ),
						'icon'  => 'fa-brands fa-tiktok',
						'label' => __( 'TikTok', 'zuri-theme' ),
					),
					'linkedin' => array(
						'url'   => zuri_get_option( 'zuri_social_linkedin', '' ),
						'icon'  => 'fa-brands fa-linkedin-in',
						'label' => __( 'LinkedIn', 'zuri-theme' ),
					),
				);
				$zuri_active_socials = array_filter(
					$zuri_socials,
					function ( $s ) {
						return ! empty( $s['url'] );
					}
				);
				if ( ! empty( $zuri_active_socials ) ) :
					?>
					<div class="flex items-center gap-2.5 mt-5">
						<?php foreach ( $zuri_active_socials as $social ) : ?>
							<a href="<?php echo esc_url( $social['url'] ); ?>"
							   target="_blank"
							   rel="noopener noreferrer"
							   aria-label="<?php echo esc_attr( $social['label'] ); ?>"
							   class="w-9 h-9 rounded-full border border-gold/50 text-gold-light hover:bg-gold hover:text-obsidian flex items-center justify-center transition-colors">
								<i class="<?php echo esc_attr( $social['icon'] ); ?> text-sm"></i>
							</a>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>

			<!-- Divisions -->
			<div>
				<h4 class="text-white font-bold uppercase text-xs tracking-widest mb-4"><?php echo esc_html( $zuri_col1_title ); ?></h4>
				<?php if ( has_nav_menu( 'footer-divisions' ) ) : ?>
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'footer-divisions',
							'container'      => false,
							'menu_class'     => 'space-y-2 text-sm',
							'depth'          => 1,
						)
					);
					?>
				<?php else : ?>
					<ul class="space-y-2 text-sm">
						<li><a href="<?php echo esc_url( zuri_get_page_url( 'zuri-kids' ) ); ?>" class="hover:text-gold-light transition-colors"><?php esc_html_e( 'Zuri Kids — School Transport', 'zuri-theme' ); ?></a></li>
						<li><a href="<?php echo esc_url( zuri_get_page_url( 'zuri-luxe' ) ); ?>" class="hover:text-gold-light transition-colors"><?php esc_html_e( 'Zuri Luxe — Events', 'zuri-theme' ); ?></a></li>
						<li><a href="<?php echo esc_url( zuri_get_page_url( 'zuri-rose' ) ); ?>" class="hover:text-gold-light transition-colors"><?php esc_html_e( 'Zuri Rose — Florals', 'zuri-theme' ); ?></a></li>
						<li><a href="<?php echo esc_url( zuri_get_page_url( 'zss' ) ); ?>" class="hover:text-gold-light transition-colors"><?php esc_html_e( 'ZSS — Shuttle Services', 'zuri-theme' ); ?></a></li>
					</ul>
				<?php endif; ?>
			</div>

			<!-- Company -->
			<div>
				<h4 class="text-white font-bold uppercase text-xs tracking-widest mb-4"><?php echo esc_html( $zuri_col2_title ); ?></h4>
				<?php if ( has_nav_menu( 'footer-company' ) ) : ?>
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'footer-company',
							'container'      => false,
							'menu_class'     => 'space-y-2 text-sm',
							'depth'          => 1,
						)
					);
					?>
				<?php else : ?>
					<ul class="space-y-2 text-sm">
						<li><a href="<?php echo esc_url( zuri_get_page_url( 'home' ) ); ?>" class="hover:text-gold-light transition-colors"><?php esc_html_e( 'Home', 'zuri-theme' ); ?></a></li>
						<li><a href="<?php echo esc_url( zuri_get_page_url( 'about' ) ); ?>" class="hover:text-gold-light transition-colors"><?php esc_html_e( 'About Us', 'zuri-theme' ); ?></a></li>
						<li><a href="<?php echo esc_url( zuri_get_page_url( 'contact' ) ); ?>" class="hover:text-gold-light transition-colors"><?php esc_html_e( 'Contact Us', 'zuri-theme' ); ?></a></li>
					</ul>
				<?php endif; ?>
			</div>

			<!-- Legal -->
			<div>
				<h4 class="text-white font-bold uppercase text-xs tracking-widest mb-4"><?php echo esc_html( $zuri_col3_title ); ?></h4>
				<?php if ( has_nav_menu( 'footer-legal' ) ) : ?>
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'footer-legal',
							'container'      => false,
							'menu_class'     => 'space-y-2 text-sm',
							'depth'          => 1,
						)
					);
					?>
				<?php else : ?>
					<ul class="space-y-2 text-sm">
						<li><a href="<?php echo esc_url( zuri_get_page_url( 'terms' ) ); ?>" class="hover:text-gold-light transition-colors"><?php esc_html_e( 'Terms & Conditions', 'zuri-theme' ); ?></a></li>
						<li><a href="<?php echo esc_url( zuri_get_page_url( 'privacy' ) ); ?>" class="hover:text-gold-light transition-colors"><?php esc_html_e( 'Privacy Policy', 'zuri-theme' ); ?></a></li>
					</ul>
				<?php endif; ?>
			</div>
		</div>

		<div class="mt-10 pt-6 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between text-xs text-gray-500">
			<p>&copy; <?php echo esc_html( gmdate( 'Y' ) . ' ' . $zuri_copyright ); ?></p>
			<?php if ( '' !== trim( $zuri_credit ) ) : ?>
				<p class="mt-2 sm:mt-0"><?php echo esc_html( $zuri_credit ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</footer>
<?php endif; ?>

<?php
$zuri_wa_show   = (bool) zuri_get_option( 'zuri_whatsapp_float_show', true );
$zuri_wa_digits = preg_replace( '/\D+/', '', zuri_get_option( 'zuri_whatsapp_number', '27820000000' ) );
$zuri_wa_msg    = zuri_get_option( 'zuri_whatsapp_message', 'Hello ZLG Holdings, I would like to inquire about your services.' );
$zuri_in_editor = isset( $_GET['elementor-preview'] ) || ( did_action( 'elementor/loaded' ) && class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->editor ) && \Elementor\Plugin::$instance->editor->is_edit_mode() ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended

if ( ! $zuri_in_editor ) :
	?>
	<!-- Back to Top Button -->
	<button id="zuri-back-to-top"
			type="button"
			onclick="window.scrollTo({ top: 0, behavior: 'smooth' })"
			aria-label="<?php esc_attr_e( 'Back to top', 'zuri-theme' ); ?>"
			class="zuri-fab zuri-back-to-top hidden">
		<i class="fa-solid fa-chevron-up"></i>
	</button>

	<?php if ( $zuri_wa_show && ! empty( $zuri_wa_digits ) ) : ?>
		<?php
		$zuri_wa_href = 'https://wa.me/' . $zuri_wa_digits;
		if ( '' !== trim( $zuri_wa_msg ) ) {
			$zuri_wa_href .= '?text=' . rawurlencode( $zuri_wa_msg );
		}
		?>
		<!-- Floating WhatsApp Chat Button -->
		<a href="<?php echo esc_url( $zuri_wa_href ); ?>"
		   target="_blank"
		   rel="noopener noreferrer"
		   aria-label="<?php esc_attr_e( 'Chat with us on WhatsApp', 'zuri-theme' ); ?>"
		   title="<?php esc_attr_e( 'Chat on WhatsApp', 'zuri-theme' ); ?>"
		   class="zuri-fab zuri-whatsapp-fab">
			<i class="fa-brands fa-whatsapp"></i>
		</a>
	<?php endif; ?>
<?php endif; ?>

<?php do_action( 'zuri_after_footer' ); ?>
<?php wp_footer(); ?>
</body>
</html>
