<?php
/**
 * Main fallback template file.
 *
 * @package Zuri-Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'archive' ) ) :
?>

<section class="zuri-page-enter">
	<div class="bg-obsidian text-white py-14 border-b border-gold/30">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
			<p class="text-gold-light text-xs font-bold uppercase tracking-[0.2em] mb-2"><?php esc_html_e( 'ZGL Holdings', 'zuri-theme' ); ?></p>
			<h1 class="font-display text-4xl sm:text-5xl font-bold">
				<?php
				if ( is_archive() ) {
					the_archive_title();
				} elseif ( is_search() ) {
					printf( esc_html__( 'Search Results for: %s', 'zuri-theme' ), esc_html( get_search_query() ) );
				} else {
					esc_html_e( 'Latest Updates', 'zuri-theme' );
				}
				?>
			</h1>
		</div>
	</div>

	<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
		<div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
			<div class="<?php echo is_active_sidebar( 'primary-sidebar' ) ? 'lg:col-span-8' : 'lg:col-span-12'; ?> space-y-6">
				<?php if ( have_posts() ) : ?>
					<?php while ( have_posts() ) : the_post(); ?>
						<article id="post-<?php the_ID(); ?>" <?php post_class( 'luxury-card bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-sm' ); ?>>
							<?php if ( has_post_thumbnail() ) : ?>
								<a href="<?php the_permalink(); ?>" class="block h-56 overflow-hidden">
									<?php the_post_thumbnail( 'large', array( 'class' => 'w-full h-full object-cover hover:scale-105 transition-transform duration-500' ) ); ?>
								</a>
							<?php endif; ?>
							<div class="p-6 sm:p-8">
								<p class="text-gold-dark text-xs font-bold uppercase tracking-widest mb-2"><?php echo esc_html( get_the_date() ); ?></p>
								<h2 class="font-display text-3xl font-bold text-obsidian mb-3">
									<a href="<?php the_permalink(); ?>" class="hover:text-gold-dark transition-colors"><?php the_title(); ?></a>
								</h2>
								<div class="text-gray-600 text-sm leading-relaxed mb-5">
									<?php the_excerpt(); ?>
								</div>
								<a href="<?php the_permalink(); ?>" class="inline-flex items-center px-5 py-2.5 rounded-lg bg-obsidian hover:bg-gold text-white hover:text-obsidian font-bold text-sm transition-colors">
									<?php esc_html_e( 'Read More', 'zuri-theme' ); ?> <i class="fa-solid fa-arrow-right ml-1.5"></i>
								</a>
							</div>
						</article>
					<?php endwhile; ?>

					<div class="pt-4">
						<?php the_posts_pagination( array( 'class' => 'flex gap-2 justify-center text-sm font-semibold' ) ); ?>
					</div>
				<?php else : ?>
					<div class="bg-white rounded-2xl border border-gray-200 p-10 text-center">
						<h2 class="font-display text-3xl font-bold text-obsidian mb-3"><?php esc_html_e( 'Nothing Found', 'zuri-theme' ); ?></h2>
						<p class="text-gray-600 mb-6"><?php esc_html_e( 'It seems we could not find what you were looking for. Explore our services from the homepage.', 'zuri-theme' ); ?></p>
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="inline-block px-6 py-3 rounded-lg bg-gold hover:bg-gold-light text-obsidian font-bold text-sm transition-colors">
							<?php esc_html_e( 'Back to Home', 'zuri-theme' ); ?>
						</a>
					</div>
				<?php endif; ?>
			</div>

			<?php get_sidebar(); ?>
		</div>
	</div>
</section>

<?php
endif;

get_footer();
