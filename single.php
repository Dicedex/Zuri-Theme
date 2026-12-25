<?php
/**
 * Single post template.
 * Respects Elementor, Elementor Pro Theme Builder, and per-page ZLG Page Settings.
 *
 * @package Zuri-Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'single' ) ) :
	?>

<section class="zuri-page-enter">
	<?php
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
			$zuri_sidebar_mode = zuri_get_page_meta( 'sidebar', 'default' );
			$zuri_show_sidebar = ( 'disable' !== $zuri_sidebar_mode ) && is_active_sidebar( 'primary-sidebar' );
			?>
			<?php if ( ! $zuri_hide_title ) : ?>
				<div class="bg-obsidian text-white py-14 border-b border-gold/30">
					<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
						<p class="text-gold-light text-xs font-bold uppercase tracking-[0.2em] mb-2">
							<?php echo esc_html( get_the_date() ); ?>
						</p>
						<h1 class="font-display text-4xl sm:text-5xl font-bold"><?php the_title(); ?></h1>
					</div>
				</div>
			<?php endif; ?>

			<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
				<div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
					<article id="post-<?php the_ID(); ?>" <?php post_class( ( $zuri_show_sidebar ? 'lg:col-span-8' : 'lg:col-span-12 max-w-4xl mx-auto w-full' ) . ' bg-white p-8 sm:p-10 rounded-2xl border border-gray-200 shadow-sm text-gray-700 zuri-prose' ); ?>>
						<?php if ( has_post_thumbnail() ) : ?>
							<div class="mb-8 overflow-hidden rounded-xl border border-gold/30">
								<?php the_post_thumbnail( 'large', array( 'class' => 'w-full h-auto object-cover' ) ); ?>
							</div>
						<?php endif; ?>

						<?php the_content(); ?>

						<div class="mt-10 pt-6 border-t border-gray-200 flex flex-wrap justify-between gap-4 text-sm font-semibold">
							<div><?php previous_post_link( '%link', '&larr; %title' ); ?></div>
							<div><?php next_post_link( '%link', '%title &rarr;' ); ?></div>
						</div>
					</article>

					<?php
					if ( $zuri_show_sidebar ) {
						get_sidebar();
					}
					?>
				</div>
			</div>
			<?php
		endif;
	endwhile;
	?>
</section>

	<?php
endif;

get_footer();
