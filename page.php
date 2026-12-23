<?php
/**
 * Default template for standard WordPress pages (supports Elementor out of the box).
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
		?>
		<section class="zuri-page-enter">
			<div class="bg-obsidian text-white py-14 border-b border-gold/30">
				<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
					<h1 class="font-display text-4xl sm:text-5xl font-bold"><?php the_title(); ?></h1>
				</div>
			</div>

			<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'bg-white p-8 sm:p-10 rounded-2xl border border-gray-200 shadow-sm text-gray-700 zuri-prose' ); ?>>
					<?php the_content(); ?>
				</article>
			</div>
		</section>
		<?php
	endif;
endwhile;

get_footer();
