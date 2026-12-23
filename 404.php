<?php
/**
 * The template for displaying 404 (Not Found) pages.
 *
 * @package Zuri-Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<section class="zuri-page-enter">
	<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-24 text-center">
		<span class="inline-block px-4 py-1.5 rounded-full border border-gold/60 bg-gold/10 text-gold-dark text-xs font-bold tracking-[0.2em] uppercase mb-6">
			<?php esc_html_e( 'Error 404', 'zuri-theme' ); ?>
		</span>
		<h1 class="font-display text-5xl sm:text-6xl font-bold text-obsidian mb-4"><?php esc_html_e( 'Page Not Found', 'zuri-theme' ); ?></h1>
		<p class="text-gray-600 text-lg mb-10"><?php esc_html_e( 'The page you are looking for may have moved or no longer exists. Explore our divisions below.', 'zuri-theme' ); ?></p>
		<div class="flex flex-wrap justify-center gap-3">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="px-6 py-3 rounded-lg bg-gold hover:bg-gold-light text-obsidian font-bold text-sm transition-colors shadow-md">
				<?php esc_html_e( 'Return Home', 'zuri-theme' ); ?>
			</a>
			<a href="<?php echo esc_url( zuri_get_page_url( 'zuri-kids' ) ); ?>" class="px-5 py-3 rounded-lg bg-obsidian hover:bg-gold text-white hover:text-obsidian font-semibold text-sm transition-colors">
				<?php esc_html_e( 'Zuri Kids', 'zuri-theme' ); ?>
			</a>
			<a href="<?php echo esc_url( zuri_get_page_url( 'zuri-luxe' ) ); ?>" class="px-5 py-3 rounded-lg bg-obsidian hover:bg-gold text-white hover:text-obsidian font-semibold text-sm transition-colors">
				<?php esc_html_e( 'Zuri Luxe', 'zuri-theme' ); ?>
			</a>
			<a href="<?php echo esc_url( zuri_get_page_url( 'zuri-rose' ) ); ?>" class="px-5 py-3 rounded-lg bg-obsidian hover:bg-gold text-white hover:text-obsidian font-semibold text-sm transition-colors">
				<?php esc_html_e( 'Zuri Rose', 'zuri-theme' ); ?>
			</a>
			<a href="<?php echo esc_url( zuri_get_page_url( 'zss' ) ); ?>" class="px-5 py-3 rounded-lg bg-obsidian hover:bg-gold text-white hover:text-obsidian font-semibold text-sm transition-colors">
				<?php esc_html_e( 'ZSS Shuttle', 'zuri-theme' ); ?>
			</a>
		</div>
	</div>
</section>

<?php
get_footer();
