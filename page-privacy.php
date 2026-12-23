<?php
/**
 * Template Name: Privacy Policy
 *
 * Editable directly inside Pages -> Edit (Block Editor or Elementor).
 * Falls back to the default privacy clauses if the page body is empty.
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
		$zuri_hide_title = (bool) zuri_get_page_meta( 'hide_title', false );
		?>
		<section id="page-privacy" class="zuri-page-enter">
			<?php if ( ! $zuri_hide_title ) : ?>
				<div class="bg-obsidian text-white py-14 border-b border-gold/30">
					<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
						<h1 class="font-display text-4xl font-bold"><?php the_title(); ?></h1>
						<p class="text-gray-300 text-sm mt-2">
							<?php
							printf(
								/* translators: %s: last modified date */
								esc_html__( 'Last updated: %s', 'zuri-theme' ),
								esc_html( get_the_modified_date( 'F Y' ) )
							);
							?>
						</p>
					</div>
				</div>
			<?php endif; ?>
			<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 text-gray-700 leading-relaxed">
				<div class="bg-white p-8 rounded-2xl border border-gray-200 shadow-sm zuri-prose">
					<?php
					if ( '' !== trim( get_the_content() ) ) {
						the_content();
					} else {
						echo wp_kses_post( zuri_get_default_privacy_content() );
					}
					?>
				</div>
			</div>
		</section>
		<?php
	endif;
endwhile;

get_footer();
