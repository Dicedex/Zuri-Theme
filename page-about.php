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
	$zuri_eyebrow       = zuri_get_option( 'zuri_about_eyebrow', 'Who We Are' );
	$zuri_title         = zuri_get_option( 'zuri_about_title', 'About ZLG Holdings' );
	$zuri_heading       = zuri_get_option( 'zuri_about_heading', 'One Standard of Excellence' );
	$zuri_p1            = zuri_get_option( 'zuri_about_p1', 'ZLG Holdings was founded on a simple promise: to bring corporate-grade reliability, warmth, and luxury craftsmanship to everyday and milestone services. Rather than juggling multiple uncoordinated providers, our clients trust one dedicated group.' );
	$zuri_p2            = zuri_get_option( 'zuri_about_p2', 'From safely transporting children with Zuri Kids and executives with ZSS, to designing unforgettable gatherings through Zuri Luxe and bespoke florals via Zuri Rose, every division shares the same commitment to punctuality, care, and attention to detail.' );
	$zuri_img           = zuri_get_image_url( 'zuri_about_img', 'https://picsum.photos/seed/zgl-about-team/900/600' );
	$zuri_mission_title = zuri_get_option( 'zuri_about_mission_title', 'Our Mission' );
	$zuri_mission_text  = zuri_get_option( 'zuri_about_mission_text', "To deliver dependable, safe, and elevated transport, floral, and event coordination services that simplify our clients' lives and celebrate their most important moments." );
	$zuri_vision_title  = zuri_get_option( 'zuri_about_vision_title', 'Our Vision' );
	$zuri_vision_text   = zuri_get_option( 'zuri_about_vision_text', "To be the region's most trusted multi-service holdings brand, recognized for integrity, timeless design, and world-class client care." );
	$zuri_hide_title    = (bool) zuri_get_page_meta( 'hide_title', false );
	?>

<section id="page-about" class="zuri-page-enter">
	<?php if ( ! $zuri_hide_title ) : ?>
		<div class="bg-obsidian text-white py-16 border-b border-gold/30">
			<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
				<p class="text-gold-light text-xs font-bold uppercase tracking-[0.2em] mb-2"><?php echo esc_html( $zuri_eyebrow ); ?></p>
				<h1 class="font-display text-4xl sm:text-5xl font-bold"><?php echo esc_html( $zuri_title ); ?></h1>
			</div>
		</div>
	<?php endif; ?>
	<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 space-y-14">
		<div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
			<div>
				<h2 class="font-display text-3xl sm:text-4xl font-bold text-obsidian gold-underline pb-2"><?php echo esc_html( $zuri_heading ); ?></h2>
				<p class="text-gray-700 mt-6 leading-relaxed text-base sm:text-lg"><?php echo esc_html( $zuri_p1 ); ?></p>
				<p class="text-gray-700 mt-4 leading-relaxed"><?php echo esc_html( $zuri_p2 ); ?></p>
			</div>
			<img src="<?php echo esc_url( $zuri_img ); ?>"
				 alt="<?php echo esc_attr( $zuri_title ); ?>"
				 onerror="this.src='https://placehold.co/900x600/1C1C1C/D4AF37?text=ZLG+Holdings+Story'"
				 class="w-full h-80 object-cover rounded-2xl shadow-lg border border-gold/30" />
		</div>

		<div class="grid grid-cols-1 md:grid-cols-2 gap-8">
			<div class="bg-white p-8 rounded-2xl border border-gray-200 shadow-sm">
				<h3 class="font-display text-2xl font-bold text-obsidian mb-3"><i class="fa-solid fa-bullseye text-gold mr-2"></i><?php echo esc_html( $zuri_mission_title ); ?></h3>
				<p class="text-gray-600 leading-relaxed"><?php echo esc_html( $zuri_mission_text ); ?></p>
			</div>
			<div class="bg-white p-8 rounded-2xl border border-gray-200 shadow-sm">
				<h3 class="font-display text-2xl font-bold text-obsidian mb-3"><i class="fa-solid fa-eye text-gold mr-2"></i><?php echo esc_html( $zuri_vision_title ); ?></h3>
				<p class="text-gray-600 leading-relaxed"><?php echo esc_html( $zuri_vision_text ); ?></p>
			</div>
		</div>

		<?php zuri_render_page_extra_content( 'zuri-prose' ); ?>
	</div>
</section>

	<?php
endif;

get_footer();
