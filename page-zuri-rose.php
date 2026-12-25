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
	$zuri_hero_img   = zuri_get_image_url( 'zuri_zr_hero_img', 'https://picsum.photos/seed/zuri-rose-hero/1600/600' );
	$zuri_hero_sub   = zuri_get_option( 'zuri_zr_hero_sub', 'Artisan floral arrangements tailored for weddings, gifting, corporate spaces, and unforgettable moments.' );
	$zuri_heading    = zuri_get_option( 'zuri_zr_heading', 'Curated Floral Artistry' );
	$zuri_intro      = zuri_get_option( 'zuri_zr_intro', 'Every stem is selected for freshness, texture, and harmony. Whether you need a luxury hand-tied bouquet or full event floral styling, Zuri Rose brings your vision into bloom.' );
	$zuri_form_title = zuri_get_option( 'zuri_zr_form_title', 'Zuri Rose Order & Quote Form' );
	$zuri_form_sub   = zuri_get_option( 'zuri_zr_form_sub', 'Tell us the occasion, palette, and delivery date for a tailored floral quote.' );
	$zuri_hide_title = (bool) zuri_get_page_meta( 'hide_title', false );
	$zuri_gallery    = array(
		1 => array( 'alt' => 'Bouquet', 'default' => 'https://picsum.photos/seed/rose-gallery-1/400/400' ),
		2 => array( 'alt' => 'Wedding', 'default' => 'https://picsum.photos/seed/rose-gallery-2/400/400' ),
		3 => array( 'alt' => 'Corporate', 'default' => 'https://picsum.photos/seed/rose-gallery-3/400/400' ),
		4 => array( 'alt' => 'Centerpiece', 'default' => 'https://picsum.photos/seed/rose-gallery-4/400/400' ),
	);
	?>

<section id="page-zuri-rose" class="zuri-page-enter">
	<?php if ( ! $zuri_hide_title ) : ?>
		<div class="relative bg-obsidian text-white">
			<img src="<?php echo esc_url( $zuri_hero_img ); ?>"
				 alt="<?php esc_attr_e( 'Zuri Rose Bespoke Floral Arrangements', 'zuri-theme' ); ?>"
				 onerror="this.src='https://placehold.co/1600x600/111111/D4AF37?text=Zuri+Rose'"
				 class="absolute inset-0 w-full h-full object-cover opacity-40" />
			<div class="hero-overlay relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24">
				<span class="inline-block px-3.5 py-1 rounded-full bg-gold/20 border border-gold text-gold-light text-xs font-bold uppercase tracking-widest mb-4"><?php esc_html_e( 'ZLG Division', 'zuri-theme' ); ?></span>
				<h1 class="font-display text-4xl sm:text-5xl font-bold mb-4"><?php esc_html_e( 'Zuri Rose', 'zuri-theme' ); ?> <span class="text-gold-light"><?php esc_html_e( 'Bespoke Florals', 'zuri-theme' ); ?></span></h1>
				<p class="text-gray-200 text-lg max-w-2xl"><?php echo esc_html( $zuri_hero_sub ); ?></p>
			</div>
		</div>
	<?php endif; ?>

	<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-16">
		<div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
			<div class="lg:col-span-5 space-y-6">
				<div>
					<h2 class="font-display text-3xl font-bold text-obsidian gold-underline pb-2"><?php echo esc_html( $zuri_heading ); ?></h2>
					<p class="text-gray-600 mt-5 leading-relaxed"><?php echo esc_html( $zuri_intro ); ?></p>
				</div>
				<div class="grid grid-cols-2 gap-3">
					<?php foreach ( $zuri_gallery as $g => $item ) : ?>
						<?php $g_url = zuri_get_image_url( "zuri_zr_gallery_{$g}", $item['default'] ); ?>
						<img src="<?php echo esc_url( $g_url ); ?>"
							 alt="<?php echo esc_attr( $item['alt'] ); ?>"
							 onerror="this.src='<?php echo esc_url( 'https://placehold.co/400x400/1C1C1C/D4AF37?text=' . $item['alt'] ); ?>'"
							 class="w-full h-40 object-cover rounded-xl border border-gold/20 shadow-sm hover:opacity-90 transition-opacity" />
					<?php endforeach; ?>
				</div>
			</div>

			<div class="lg:col-span-7">
				<div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
					<div class="bg-obsidian text-white px-6 sm:px-8 py-5 border-b border-gold/40">
						<h3 class="font-display text-2xl sm:text-3xl font-bold"><?php echo esc_html( $zuri_form_title ); ?></h3>
						<p class="text-gray-300 text-sm mt-1"><?php echo esc_html( $zuri_form_sub ); ?></p>
					</div>
					<div class="p-6 sm:p-8">
						<?php echo zuri_render_form( 'rose' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</div>
				</div>
			</div>
		</div>

		<?php zuri_render_page_extra_content( 'mt-12 zuri-prose' ); ?>
	</div>
</section>

	<?php
endif;

get_footer();
