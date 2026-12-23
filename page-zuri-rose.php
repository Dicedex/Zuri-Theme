<?php
/**
 * Template Name: Zuri Rose — Bespoke Florals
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

<section id="page-zuri-rose" class="zuri-page-enter">
	<div class="relative bg-obsidian text-white">
		<img src="https://picsum.photos/seed/zuri-rose-hero/1600/600"
			 alt="<?php esc_attr_e( 'Zuri Rose Bespoke Floral Arrangements', 'zuri-theme' ); ?>"
			 onerror="this.src='https://placehold.co/1600x600/111111/D4AF37?text=Zuri+Rose'"
			 class="absolute inset-0 w-full h-full object-cover opacity-40" />
		<div class="hero-overlay relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24">
			<span class="inline-block px-3.5 py-1 rounded-full bg-gold/20 border border-gold text-gold-light text-xs font-bold uppercase tracking-widest mb-4"><?php esc_html_e( 'ZGL Division', 'zuri-theme' ); ?></span>
			<h1 class="font-display text-4xl sm:text-5xl font-bold mb-4"><?php esc_html_e( 'Zuri Rose', 'zuri-theme' ); ?> <span class="text-gold-light"><?php esc_html_e( 'Bespoke Florals', 'zuri-theme' ); ?></span></h1>
			<p class="text-gray-200 text-lg max-w-2xl"><?php esc_html_e( 'Artisan floral arrangements tailored for weddings, gifting, corporate spaces, and unforgettable moments.', 'zuri-theme' ); ?></p>
		</div>
	</div>

	<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-16">
		<div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
			<!-- Left: Floral Gallery Grid -->
			<div class="lg:col-span-5 space-y-6">
				<div>
					<h2 class="font-display text-3xl font-bold text-obsidian gold-underline pb-2"><?php esc_html_e( 'Curated Floral Artistry', 'zuri-theme' ); ?></h2>
					<p class="text-gray-600 mt-5 leading-relaxed"><?php esc_html_e( 'Every stem is selected for freshness, texture, and harmony. Whether you need a luxury hand-tied bouquet or full event floral styling, Zuri Rose brings your vision into bloom.', 'zuri-theme' ); ?></p>
				</div>
				<div class="grid grid-cols-2 gap-3">
					<img src="https://picsum.photos/seed/rose-gallery-1/400/400" alt="<?php esc_attr_e( 'Floral Arrangement 1', 'zuri-theme' ); ?>" onerror="this.src='https://placehold.co/400x400/1C1C1C/D4AF37?text=Bouquet'" class="w-full h-40 object-cover rounded-xl border border-gold/20 shadow-sm hover:opacity-90 transition-opacity" />
					<img src="https://picsum.photos/seed/rose-gallery-2/400/400" alt="<?php esc_attr_e( 'Floral Arrangement 2', 'zuri-theme' ); ?>" onerror="this.src='https://placehold.co/400x400/1C1C1C/D4AF37?text=Wedding'" class="w-full h-40 object-cover rounded-xl border border-gold/20 shadow-sm hover:opacity-90 transition-opacity" />
					<img src="https://picsum.photos/seed/rose-gallery-3/400/400" alt="<?php esc_attr_e( 'Floral Arrangement 3', 'zuri-theme' ); ?>" onerror="this.src='https://placehold.co/400x400/1C1C1C/D4AF37?text=Corporate'" class="w-full h-40 object-cover rounded-xl border border-gold/20 shadow-sm hover:opacity-90 transition-opacity" />
					<img src="https://picsum.photos/seed/rose-gallery-4/400/400" alt="<?php esc_attr_e( 'Floral Arrangement 4', 'zuri-theme' ); ?>" onerror="this.src='https://placehold.co/400x400/1C1C1C/D4AF37?text=Centerpiece'" class="w-full h-40 object-cover rounded-xl border border-gold/20 shadow-sm hover:opacity-90 transition-opacity" />
				</div>
			</div>

			<!-- Right: Zuri Rose Order Form -->
			<div class="lg:col-span-7">
				<div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
					<div class="bg-obsidian text-white px-6 sm:px-8 py-5 border-b border-gold/40">
						<h3 class="font-display text-2xl sm:text-3xl font-bold"><?php esc_html_e( 'Zuri Rose Order & Quote Form', 'zuri-theme' ); ?></h3>
						<p class="text-gray-300 text-sm mt-1"><?php esc_html_e( 'Tell us the occasion, palette, and delivery date for a tailored floral quote.', 'zuri-theme' ); ?></p>
					</div>
					<div class="p-6 sm:p-8">
						<?php echo zuri_render_form( 'rose' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</div>
				</div>
			</div>
		</div>

		<?php
		while ( have_posts() ) :
			the_post();
			if ( '' !== trim( get_the_content() ) ) :
				?>
				<div class="mt-12 zuri-prose"><?php the_content(); ?></div>
				<?php
			endif;
		endwhile;
		?>
	</div>
</section>

	<?php
endif;

get_footer();
