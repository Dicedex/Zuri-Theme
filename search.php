<?php
/**
 * Search results template for Zuri-Theme.
 *
 * @package Zuri-Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<section class="zuri-page-enter">
	<div class="bg-obsidian text-white py-14 border-b border-gold/30">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
			<p class="text-gold-light text-xs font-bold uppercase tracking-[0.2em] mb-2"><?php esc_html_e( 'Search', 'zuri-theme' ); ?></p>
			<h1 class="font-display text-4xl sm:text-5xl font-bold">
				<?php
				printf(
					/* translators: %s: search query */
					esc_html__( 'Results for: %s', 'zuri-theme' ),
					esc_html( get_search_query() )
				);
				?>
			</h1>
		</div>
	</div>

	<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
		<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="mb-10 flex flex-col sm:flex-row gap-3">
			<label class="screen-reader-text" for="zuri-search-field"><?php esc_html_e( 'Search for:', 'zuri-theme' ); ?></label>
			<input id="zuri-search-field" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search divisions, pages, or services...', 'zuri-theme' ); ?>" class="zgl-input flex-grow px-4 py-3 rounded-lg border border-gray-300 bg-white text-sm" />
			<button type="submit" class="px-7 py-3 rounded-lg bg-gold hover:bg-gold-light text-obsidian font-bold text-sm transition-colors">
				<i class="fa-solid fa-magnifying-glass mr-1.5"></i><?php esc_html_e( 'Search', 'zuri-theme' ); ?>
			</button>
		</form>

		<?php if ( have_posts() ) : ?>
			<div class="space-y-5">
				<?php while ( have_posts() ) : the_post(); ?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'luxury-card bg-white rounded-2xl border border-gray-200 p-6 sm:p-8 shadow-sm' ); ?>>
						<p class="text-gold-dark text-xs font-bold uppercase tracking-widest mb-1.5"><?php echo esc_html( get_post_type() ); ?></p>
						<h2 class="font-display text-3xl font-bold text-obsidian mb-2">
							<a href="<?php the_permalink(); ?>" class="hover:text-gold-dark transition-colors"><?php the_title(); ?></a>
						</h2>
						<div class="text-gray-600 text-sm leading-relaxed mb-4"><?php the_excerpt(); ?></div>
						<a href="<?php the_permalink(); ?>" class="inline-flex items-center px-5 py-2.5 rounded-lg bg-obsidian hover:bg-gold text-white hover:text-obsidian font-bold text-sm transition-colors">
							<?php esc_html_e( 'View Page', 'zuri-theme' ); ?> <i class="fa-solid fa-arrow-right ml-1.5"></i>
						</a>
					</article>
				<?php endwhile; ?>
			</div>

			<div class="pt-8">
				<?php the_posts_pagination( array( 'class' => 'flex gap-2 justify-center text-sm font-semibold' ) ); ?>
			</div>
		<?php else : ?>
			<div class="bg-white rounded-2xl border border-gray-200 p-10 text-center">
				<h2 class="font-display text-3xl font-bold text-obsidian mb-3"><?php esc_html_e( 'No Results Found', 'zuri-theme' ); ?></h2>
				<p class="text-gray-600 mb-6"><?php esc_html_e( 'Try a different keyword or jump directly to one of our divisions below.', 'zuri-theme' ); ?></p>
				<div class="flex flex-wrap justify-center gap-3">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="px-6 py-3 rounded-lg bg-gold hover:bg-gold-light text-obsidian font-bold text-sm transition-colors"><?php esc_html_e( 'Home', 'zuri-theme' ); ?></a>
					<a href="<?php echo esc_url( zuri_get_page_url( 'zuri-kids' ) ); ?>" class="px-5 py-3 rounded-lg bg-obsidian hover:bg-gold text-white hover:text-obsidian font-semibold text-sm transition-colors"><?php esc_html_e( 'Zuri Kids', 'zuri-theme' ); ?></a>
					<a href="<?php echo esc_url( zuri_get_page_url( 'zuri-luxe' ) ); ?>" class="px-5 py-3 rounded-lg bg-obsidian hover:bg-gold text-white hover:text-obsidian font-semibold text-sm transition-colors"><?php esc_html_e( 'Zuri Luxe', 'zuri-theme' ); ?></a>
					<a href="<?php echo esc_url( zuri_get_page_url( 'zuri-rose' ) ); ?>" class="px-5 py-3 rounded-lg bg-obsidian hover:bg-gold text-white hover:text-obsidian font-semibold text-sm transition-colors"><?php esc_html_e( 'Zuri Rose', 'zuri-theme' ); ?></a>
					<a href="<?php echo esc_url( zuri_get_page_url( 'zss' ) ); ?>" class="px-5 py-3 rounded-lg bg-obsidian hover:bg-gold text-white hover:text-obsidian font-semibold text-sm transition-colors"><?php esc_html_e( 'ZSS Shuttle', 'zuri-theme' ); ?></a>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
