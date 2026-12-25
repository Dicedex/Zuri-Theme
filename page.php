<?php
/**
 * Default template for standard WordPress pages.
 * Respects Elementor and per-page ZLG Page Settings (title banner, layout, sidebar).
 *
 * @package Zuri-Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	if ( zuri_is_elementor_page() ) :
		?>
		<div class="zuri-elementor-content">
			<?php the_content(); ?>
		</div>
		<?php
	else :
		$zuri_hide_title   = (bool) zuri_get_page_meta( 'hide_title', false );
		$zuri_layout       = zuri_get_page_meta( 'content_layout', 'default' );
		$zuri_sidebar_mode = zuri_get_page_meta( 'sidebar', 'default' );
		$zuri_show_sidebar = ( 'enable' === $zuri_sidebar_mode ) && is_active_sidebar( 'primary-sidebar' );
		$zuri_wrap_class   = ( 'full-width' === $zuri_layout ) ? 'w-full px-4 sm:px-6 lg:px-8 py-12' : ( $zuri_show_sidebar ? 'max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12' : 'max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12' );
		?>
		<section class="zuri-page-enter">
			<?php if ( ! $zuri_hide_title ) : ?>
				<div class="bg-obsidian text-white py-14 border-b border-gold/30">
					<div class="<?php echo esc_attr( 'full-width' === $zuri_layout ? 'w-full px-4 sm:px-6 lg:px-8' : 'max-w-4xl mx-auto px-4 sm:px-6 lg:px-8' ); ?>">
						<h1 class="font-display text-4xl sm:text-5xl font-bold"><?php the_title(); ?></h1>
					</div>
				</div>
			<?php endif; ?>

			<div class="<?php echo esc_attr( $zuri_wrap_class ); ?>">
				<?php if ( $zuri_show_sidebar ) : ?>
					<div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
						<article id="post-<?php the_ID(); ?>" <?php post_class( 'lg:col-span-8 bg-white p-8 sm:p-10 rounded-2xl border border-gray-200 shadow-sm text-gray-700 zuri-prose' ); ?>>
							<?php the_content(); ?>
						</article>
						<?php get_sidebar(); ?>
					</div>
				<?php else : ?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'bg-white p-8 sm:p-10 rounded-2xl border border-gray-200 shadow-sm text-gray-700 zuri-prose' ); ?>>
						<?php the_content(); ?>
					</article>
				<?php endif; ?>
			</div>
		</section>
		<?php
	endif;
endwhile;

get_footer();
