<?php
/**
 * Template Name: Zuri Luxe — Events Coordination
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
	$zuri_hero_img   = zuri_get_image_url( 'zuri_zl_hero_img', 'https://picsum.photos/seed/zuri-luxe-hero/1600/600' );
	$zuri_hero_sub   = zuri_get_option( 'zuri_zl_hero_sub', 'Curated weddings, corporate galas, and milestone celebrations crafted with precision, elegance, and effortless flow.' );
	$zuri_heading    = zuri_get_option( 'zuri_zl_heading', 'Our 3-Step Process' );
	$zuri_intro      = zuri_get_option( 'zuri_zl_intro', "Whether it's an intimate luxury dinner or a grand gala, we seamlessly pair creative direction with vendor coordination—including bespoke florals from Zuri Rose." );
	$zuri_side_img   = zuri_get_image_url( 'zuri_zl_side_img', 'https://picsum.photos/seed/zuri-luxe-gala/800/500' );
	$zuri_form_title = zuri_get_option( 'zuri_zl_form_title', 'Zuri Luxe Event Consultation Form' );
	$zuri_form_sub   = zuri_get_option( 'zuri_zl_form_sub', 'Share your event details and our lead coordinator will prepare a bespoke proposal.' );
	$zuri_hide_title = (bool) zuri_get_page_meta( 'hide_title', false );
	?>

<section id="page-zuri-luxe" class="zuri-page-enter">
	<?php if ( ! $zuri_hide_title ) : ?>
		<div class="relative bg-obsidian text-white">
			<img src="<?php echo esc_url( $zuri_hero_img ); ?>"
				 alt="<?php esc_attr_e( 'Zuri Luxe Events Coordination', 'zuri-theme' ); ?>"
				 onerror="this.src='https://placehold.co/1600x600/111111/D4AF37?text=Zuri+Luxe'"
				 class="absolute inset-0 w-full h-full object-cover opacity-40" />
			<div class="hero-overlay relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24">
				<span class="inline-block px-3.5 py-1 rounded-full bg-gold/20 border border-gold text-gold-light text-xs font-bold uppercase tracking-widest mb-4"><?php esc_html_e( 'ZGL Division', 'zuri-theme' ); ?></span>
				<h1 class="font-display text-4xl sm:text-5xl font-bold mb-4"><?php esc_html_e( 'Zuri Luxe', 'zuri-theme' ); ?> <span class="text-gold-light"><?php esc_html_e( 'Events Coordination', 'zuri-theme' ); ?></span></h1>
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
				<div class="space-y-4">
					<div class="p-5 rounded-xl bg-white border-l-4 border-gold shadow-sm">
						<span class="text-xs font-bold text-gold-dark uppercase tracking-wider"><?php esc_html_e( 'Step 01', 'zuri-theme' ); ?></span>
						<h4 class="font-display text-xl font-bold text-obsidian"><?php esc_html_e( 'Discovery & Vision', 'zuri-theme' ); ?></h4>
						<p class="text-sm text-gray-600 mt-1"><?php esc_html_e( 'We align on your style, guest count, venue, and budget expectations.', 'zuri-theme' ); ?></p>
					</div>
					<div class="p-5 rounded-xl bg-white border-l-4 border-gold shadow-sm">
						<span class="text-xs font-bold text-gold-dark uppercase tracking-wider"><?php esc_html_e( 'Step 02', 'zuri-theme' ); ?></span>
						<h4 class="font-display text-xl font-bold text-obsidian"><?php esc_html_e( 'Design & Coordination', 'zuri-theme' ); ?></h4>
						<p class="text-sm text-gray-600 mt-1"><?php esc_html_e( 'Mood boards, timelines, decor, catering, sound, and Zuri Rose florals locked in.', 'zuri-theme' ); ?></p>
					</div>
					<div class="p-5 rounded-xl bg-white border-l-4 border-gold shadow-sm">
						<span class="text-xs font-bold text-gold-dark uppercase tracking-wider"><?php esc_html_e( 'Step 03', 'zuri-theme' ); ?></span>
						<h4 class="font-display text-xl font-bold text-obsidian"><?php esc_html_e( 'Flawless Execution', 'zuri-theme' ); ?></h4>
						<p class="text-sm text-gray-600 mt-1"><?php esc_html_e( 'Our on-site coordinators manage every detail so you enjoy every moment.', 'zuri-theme' ); ?></p>
					</div>
				</div>
				<img src="<?php echo esc_url( $zuri_side_img ); ?>"
					 alt="<?php esc_attr_e( 'Luxury Event Table Setup', 'zuri-theme' ); ?>"
					 onerror="this.src='https://placehold.co/800x500/1C1C1C/C5A059?text=Zuri+Luxe+Events'"
					 class="w-full h-56 object-cover rounded-2xl border border-gold/30 shadow-md" />
			</div>

			<div class="lg:col-span-7">
				<div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
					<div class="bg-obsidian text-white px-6 sm:px-8 py-5 border-b border-gold/40">
						<h3 class="font-display text-2xl sm:text-3xl font-bold"><?php echo esc_html( $zuri_form_title ); ?></h3>
						<p class="text-gray-300 text-sm mt-1"><?php echo esc_html( $zuri_form_sub ); ?></p>
					</div>
					<div class="p-6 sm:p-8">
						<?php echo zuri_render_form( 'luxe' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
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
