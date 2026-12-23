<?php
/**
 * Template Name: Zuri Kids — School Transport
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
	$zuri_hero_img   = zuri_get_image_url( 'zuri_zk_hero_img', 'https://picsum.photos/seed/zuri-kids-hero/1600/600' );
	$zuri_hero_sub   = zuri_get_option( 'zuri_zk_hero_sub', "Trusted, punctual, and carefully supervised door-to-door school runs designed around your child's safety and comfort." );
	$zuri_heading    = zuri_get_option( 'zuri_zk_heading', 'Safety You Can Trust' );
	$zuri_intro      = zuri_get_option( 'zuri_zk_intro', 'We treat every child in our care as family. From background-checked drivers to live journey monitoring, Zuri Kids removes the stress of the daily school run.' );
	$zuri_side_img   = zuri_get_image_url( 'zuri_zk_side_img', 'https://picsum.photos/seed/zuri-kids-bus-inside/800/500' );
	$zuri_form_title = zuri_get_option( 'zuri_zk_form_title', 'Zuri Kids Sign-Up & Booking Form' );
	$zuri_form_sub   = zuri_get_option( 'zuri_zk_form_sub', "Register your child's school route below for availability and pricing." );
	$zuri_hide_title = (bool) zuri_get_page_meta( 'hide_title', false );
	?>

<section id="page-zuri-kids" class="zuri-page-enter">
	<?php if ( ! $zuri_hide_title ) : ?>
		<div class="relative bg-obsidian text-white">
			<img src="<?php echo esc_url( $zuri_hero_img ); ?>"
				 alt="<?php esc_attr_e( 'Zuri Kids Safe School Transport', 'zuri-theme' ); ?>"
				 onerror="this.src='https://placehold.co/1600x600/111111/D4AF37?text=Zuri+Kids'"
				 class="absolute inset-0 w-full h-full object-cover opacity-40" />
			<div class="hero-overlay relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24">
				<span class="inline-block px-3.5 py-1 rounded-full bg-gold/20 border border-gold text-gold-light text-xs font-bold uppercase tracking-widest mb-4"><?php esc_html_e( 'ZGL Division', 'zuri-theme' ); ?></span>
				<h1 class="font-display text-4xl sm:text-5xl font-bold mb-4"><?php esc_html_e( 'Zuri Kids', 'zuri-theme' ); ?> <span class="text-gold-light"><?php esc_html_e( 'School Transport', 'zuri-theme' ); ?></span></h1>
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
					<div class="flex gap-4 p-4 rounded-xl bg-white border border-gray-200 shadow-sm">
						<div class="w-10 h-10 rounded-lg bg-gold/15 text-gold-dark flex items-center justify-center shrink-0"><i class="fa-solid fa-user-check"></i></div>
						<div>
							<h4 class="font-bold text-obsidian"><?php esc_html_e( 'Vetted & Trained Drivers', 'zuri-theme' ); ?></h4>
							<p class="text-sm text-gray-600"><?php esc_html_e( 'Experienced professionals with clean driving records and child-safety training.', 'zuri-theme' ); ?></p>
						</div>
					</div>
					<div class="flex gap-4 p-4 rounded-xl bg-white border border-gray-200 shadow-sm">
						<div class="w-10 h-10 rounded-lg bg-gold/15 text-gold-dark flex items-center justify-center shrink-0"><i class="fa-solid fa-location-dot"></i></div>
						<div>
							<h4 class="font-bold text-obsidian"><?php esc_html_e( 'GPS-Tracked Fleet', 'zuri-theme' ); ?></h4>
							<p class="text-sm text-gray-600"><?php esc_html_e( 'Active route monitoring with timely pickup and drop-off updates for parents.', 'zuri-theme' ); ?></p>
						</div>
					</div>
					<div class="flex gap-4 p-4 rounded-xl bg-white border border-gray-200 shadow-sm">
						<div class="w-10 h-10 rounded-lg bg-gold/15 text-gold-dark flex items-center justify-center shrink-0"><i class="fa-solid fa-house-circle-check"></i></div>
						<div>
							<h4 class="font-bold text-obsidian"><?php esc_html_e( 'Door-to-Door Reliability', 'zuri-theme' ); ?></h4>
							<p class="text-sm text-gray-600"><?php esc_html_e( 'Scheduled pickups straight from your gate to the school entrance and back.', 'zuri-theme' ); ?></p>
						</div>
					</div>
				</div>

				<img src="<?php echo esc_url( $zuri_side_img ); ?>"
					 alt="<?php esc_attr_e( 'Zuri Kids Transport', 'zuri-theme' ); ?>"
					 onerror="this.src='https://placehold.co/800x500/1C1C1C/C5A059?text=Safe+School+Transport'"
					 class="w-full h-56 object-cover rounded-2xl border border-gold/30 shadow-md" />
			</div>

			<div class="lg:col-span-7">
				<div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
					<div class="bg-obsidian text-white px-6 sm:px-8 py-5 border-b border-gold/40">
						<h3 class="font-display text-2xl sm:text-3xl font-bold"><?php echo esc_html( $zuri_form_title ); ?></h3>
						<p class="text-gray-300 text-sm mt-1"><?php echo esc_html( $zuri_form_sub ); ?></p>
					</div>
					<div class="p-6 sm:p-8">
						<?php echo zuri_render_form( 'kids' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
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
