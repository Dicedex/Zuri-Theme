<?php
/**
 * The header template for Zuri-Theme.
 *
 * @package Zuri-Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$zuri_brand_primary = zuri_get_option( 'zuri_brand_primary', 'ZLG' );
$zuri_brand_accent  = zuri_get_option( 'zuri_brand_accent', 'HOLDINGS' );
$zuri_tagline       = zuri_get_option( 'zuri_tagline', 'Excellence Across Every Division' );
$zuri_sticky        = zuri_get_option( 'zuri_sticky_header', true );
$zuri_hide_header   = (bool) zuri_get_page_meta( 'hide_header', false );
$zuri_header_class  = $zuri_sticky ? 'zuri-sticky-header sticky top-0 z-50 ' : 'relative z-50 ';
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'min-h-screen flex flex-col' ); ?>>
<?php wp_body_open(); ?>
<a class="screen-reader-text" href="#zuri-main-content"><?php esc_html_e( 'Skip to content', 'zuri-theme' ); ?></a>

<?php do_action( 'zuri_before_header' ); ?>

<?php if ( ! $zuri_hide_header && ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'header' ) ) ) : ?>
<!-- ===================== STICKY HEADER ===================== -->
<header class="<?php echo esc_attr( $zuri_header_class ); ?>bg-obsidian text-white border-b border-gold/30 shadow-lg">
	<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
		<div class="flex items-center justify-between gap-3 h-[var(--zuri-header-h,80px)]">
			<!-- Brand Logo -->
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center gap-2.5 sm:gap-3 text-left group focus:outline-none min-w-0">
				<?php if ( has_custom_logo() ) : ?>
					<?php
					$logo_id  = get_theme_mod( 'custom_logo' );
					$logo_url = wp_get_attachment_image_url( $logo_id, 'full' );
					?>
					<img src="<?php echo esc_url( $logo_url ); ?>"
						 alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"
						 class="w-9 h-9 sm:w-10 sm:h-10 shrink-0 rounded-full object-cover border-2 border-gold" />
				<?php else : ?>
					<div class="w-9 h-9 sm:w-10 sm:h-10 shrink-0 rounded-full border-2 border-gold flex items-center justify-center bg-obsidian-light group-hover:bg-gold transition-colors duration-300">
						<span class="font-display font-bold text-base sm:text-lg text-gold group-hover:text-obsidian"><?php echo esc_html( substr( $zuri_brand_primary ?: 'Z', 0, 1 ) ); ?></span>
					</div>
				<?php endif; ?>
				<div class="min-w-0">
					<span class="zuri-brand-wordmark font-display font-bold tracking-wider text-white block leading-none truncate">
						<?php echo esc_html( $zuri_brand_primary ); ?> <span class="text-gold-light"><?php echo esc_html( $zuri_brand_accent ); ?></span>
					</span>
					<?php if ( '' !== trim( $zuri_tagline ) ) : ?>
						<span class="zuri-brand-tagline text-[10px] tracking-[0.22em] text-gray-300 uppercase block truncate"><?php echo esc_html( $zuri_tagline ); ?></span>
					<?php endif; ?>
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
			<button id="mobile-menu-btn" type="button" onclick="toggleMobileMenu()" aria-label="<?php esc_attr_e( 'Toggle Menu', 'zuri-theme' ); ?>" aria-controls="mobile-menu" aria-expanded="false" class="lg:hidden p-2.5 rounded-lg border border-gold/40 text-gold hover:bg-gold hover:text-obsidian transition-colors">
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

<?php do_action( 'zuri_after_header' ); ?>

<!-- ===================== MAIN CONTENT AREA ===================== -->
<main id="zuri-main-content" class="flex-grow">
<?php do_action( 'zuri_before_content' ); ?>
