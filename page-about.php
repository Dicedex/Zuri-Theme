<?php
/**
 * Template Name: About Us
 *
 * @package Zuri-Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

if ( zuri_is_elementor_page() ) :
	while ( have_posts() ) :
		the_post();
		?>
		<div class="zuri-elementor-content">
			<?php the_content(); ?>
		</div>
		<?php
	endwhile;
else :
	?>

<section id="page-about" class="zuri-page-enter">
	<div class="bg-obsidian text-white py-16 border-b border-gold/30">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
			<p class="text-gold-light text-xs font-bold uppercase tracking-[0.2em] mb-2"><?php esc_html_e( 'Who We Are', 'zuri-theme' ); ?></p>
			<h1 class="font-display text-4xl sm:text-5xl font-bold"><?php esc_html_e( 'About ZGL Holdings', 'zuri-theme' ); ?></h1>
		</div>
	</div>
	<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 space-y-14">
		<div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
			<div>
				<h2 class="font-display text-3xl sm:text-4xl font-bold text-obsidian gold-underline pb-2"><?php esc_html_e( 'One Standard of Excellence', 'zuri-theme' ); ?></h2>
				<p class="text-gray-700 mt-6 leading-relaxed text-base sm:text-lg">
					<?php esc_html_e( 'ZGL Holdings was founded on a simple promise: to bring corporate-grade reliability, warmth, and luxury craftsmanship to everyday and milestone services. Rather than juggling multiple uncoordinated providers, our clients trust one dedicated group.', 'zuri-theme' ); ?>
				</p>
				<p class="text-gray-700 mt-4 leading-relaxed">
					<?php esc_html_e( 'From safely transporting children with', 'zuri-theme' ); ?> <strong><?php esc_html_e( 'Zuri Kids', 'zuri-theme' ); ?></strong>
					<?php esc_html_e( 'and executives with', 'zuri-theme' ); ?> <strong><?php esc_html_e( 'ZSS', 'zuri-theme' ); ?></strong>,
					<?php esc_html_e( 'to designing unforgettable gatherings through', 'zuri-theme' ); ?> <strong><?php esc_html_e( 'Zuri Luxe', 'zuri-theme' ); ?></strong>
					<?php esc_html_e( 'and bespoke florals via', 'zuri-theme' ); ?> <strong><?php esc_html_e( 'Zuri Rose', 'zuri-theme' ); ?></strong>,
					<?php esc_html_e( 'every division shares the same commitment to punctuality, care, and attention to detail.', 'zuri-theme' ); ?>
				</p>
			</div>
			<img src="https://picsum.photos/seed/zgl-about-team/900/600"
				 alt="<?php esc_attr_e( 'About ZGL Holdings', 'zuri-theme' ); ?>"
				 onerror="this.src='https://placehold.co/900x600/1C1C1C/D4AF37?text=ZGL+Holdings+Story'"
				 class="w-full h-80 object-cover rounded-2xl shadow-lg border border-gold/30" />
		</div>

		<div class="grid grid-cols-1 md:grid-cols-2 gap-8">
			<div class="bg-white p-8 rounded-2xl border border-gray-200 shadow-sm">
				<h3 class="font-display text-2xl font-bold text-obsidian mb-3"><i class="fa-solid fa-bullseye text-gold mr-2"></i><?php esc_html_e( 'Our Mission', 'zuri-theme' ); ?></h3>
				<p class="text-gray-600 leading-relaxed"><?php esc_html_e( "To deliver dependable, safe, and elevated transport, floral, and event coordination services that simplify our clients' lives and celebrate their most important moments.", 'zuri-theme' ); ?></p>
			</div>
			<div class="bg-white p-8 rounded-2xl border border-gray-200 shadow-sm">
				<h3 class="font-display text-2xl font-bold text-obsidian mb-3"><i class="fa-solid fa-eye text-gold mr-2"></i><?php esc_html_e( 'Our Vision', 'zuri-theme' ); ?></h3>
				<p class="text-gray-600 leading-relaxed"><?php esc_html_e( "To be the region's most trusted multi-service holdings brand, recognized for integrity, timeless design, and world-class client care.", 'zuri-theme' ); ?></p>
			</div>
		</div>

		<?php
		while ( have_posts() ) :
			the_post();
			if ( '' !== trim( get_the_content() ) ) :
				?>
				<div class="zuri-prose"><?php the_content(); ?></div>
				<?php
			endif;
		endwhile;
		?>
	</div>
</section>

	<?php
endif;

get_footer();
