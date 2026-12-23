<?php
/**
 * The header template for Zuri-Theme.
 *
 * @package Zuri-Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$zuri_tagline = get_theme_mod( 'zuri_tagline', 'Excellence Across Every Division' );
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'min-h-screen flex flex-col' ); ?>>
<?php wp_body_open(); ?>

<?php if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'header' ) ) : ?>
<!-- ===================== STICKY HEADER ===================== -->
<header class="zuri-sticky-header sticky top-0 z-50 bg-obsidian text-white border-b border-gold/30 shadow-lg">
	<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
		<div class="flex items-center justify-between h-20">
			<!-- Brand Logo -->
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center gap-3 text-left group focus:outline-none">
				<?php if ( has_custom_logo() ) : ?>
					<?php
					$logo_id  = get_theme_mod( 'custom_logo' );
					$logo_url = wp_get_attachment_image_url( $logo_id, 'full' );
					?>
					<img src="<?php echo esc_url( $logo_url ); ?>"
						 alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"
						 class="w-10 h-10 rounded-full object-cover border-2 border-gold" />
				<?php else : ?>
					<div class="w-10 h-10 rounded-full border-2 border-gold flex items-center justify-center bg-obsidian-light group-hover:bg-gold transition-colors duration-300">
						<span class="font-display font-bold text-lg text-gold group-hover:text-obsidian">Z</span>
					</div>
				<?php endif; ?>
				<div>
					<span class="font-display text-2xl font-bold tracking-wider text-white block leading-none">ZGL <span class="text-gold-light">HOLDINGS</span></span>
					<span class="text-[10px] tracking-[0.22em] text-gray-300 uppercase"><?php echo esc_html( $zuri_tagline ); ?></span>
				</div>
			</a>

			<!-- Desktop Navigation -->
			<nav class="hidden lg:flex items-center space-x-6 text-sm font-semibold tracking-wide" aria-label="<?php esc_attr_e( 'Primary Navigation', 'zuri-theme' ); ?>">
				<?php
				if ( has_nav_menu( 'primary' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'primary',
							'container'      => false,
							'menu_class'     => 'flex items-center space-x-6 list-none m-0 p-0',
							'depth'          => 1,
						)
					);
				} else {
					zuri_default_primary_menu();
				}
				?>
			</nav>

			<!-- Mobile Menu Button -->
			<button id="mobile-menu-btn" type="button" onclick="toggleMobileMenu()" aria-label="<?php esc_attr_e( 'Toggle Menu', 'zuri-theme' ); ?>" aria-controls="mobile-menu" class="lg:hidden p-2.5 rounded-lg border border-gold/40 text-gold hover:bg-gold hover:text-obsidian transition-colors">
				<i id="mobile-menu-icon" class="fa-solid fa-bars text-xl"></i>
			</button>
		</div>
	</div>

	<!-- Mobile Navigation Drawer -->
	<div id="mobile-menu" class="hidden lg:hidden bg-obsidian-light border-t border-gold/20 px-4 pt-3 pb-6 space-y-1 shadow-2xl">
		<?php
		if ( has_nav_menu( 'primary' ) ) {
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'list-none m-0 p-0 space-y-1 zuri-mobile-nav',
					'depth'          => 1,
				)
			);
		} else {
			zuri_default_mobile_menu();
		}
		?>
		<div class="pt-2 border-t border-white/10 flex gap-3 px-2">
			<a href="<?php echo esc_url( zuri_get_page_url( 'terms' ) ); ?>" class="text-xs text-gray-300 hover:text-gold-light py-2"><?php esc_html_e( 'Terms & Conditions', 'zuri-theme' ); ?></a>
			<span class="text-gray-600 py-2">&bull;</span>
			<a href="<?php echo esc_url( zuri_get_page_url( 'privacy' ) ); ?>" class="text-xs text-gray-300 hover:text-gold-light py-2"><?php esc_html_e( 'Privacy Policy', 'zuri-theme' ); ?></a>
		</div>
	</div>
</header>
<?php endif; ?>

<!-- ===================== MAIN CONTENT AREA ===================== -->
<main class="flex-grow">
