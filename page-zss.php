<?php
/**
 * Template Name: ZSS — Shuttle Services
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
	$zuri_hero_img   = zuri_get_image_url( 'zuri_zss_hero_img', 'https://picsum.photos/seed/zss-shuttle-hero/1600/600' );
	$zuri_hero_sub   = zuri_get_option( 'zuri_zss_hero_sub', 'Reliable executive airport transfers, corporate commutes, and private group charters across the city and beyond.' );
	$zuri_heading    = zuri_get_option( 'zuri_zss_heading', 'Executive Fleet Highlights' );
	$zuri_intro      = zuri_get_option( 'zuri_zss_intro', 'Arrive relaxed and on schedule. ZSS delivers clean, air-conditioned vehicles driven by courteous professionals tailored to corporate and private itineraries.' );
	$zuri_side_img   = zuri_get_image_url( 'zuri_zss_side_img', 'https://picsum.photos/seed/zss-fleet-interior/800/500' );
	$zuri_form_title = zuri_get_option( 'zuri_zss_form_title', 'ZSS Shuttle Booking Form' );
	$zuri_form_sub   = zuri_get_option( 'zuri_zss_form_sub', 'Reserve your transfer or group charter and receive quick confirmation.' );
	$zuri_hide_title = (bool) zuri_get_page_meta( 'hide_title', false );
	?>

<section id="page-zss" class="zuri-page-enter">
	<?php if ( ! $zuri_hide_title ) : ?>
		<div class="relative bg-obsidian text-white">
			<img src="<?php echo esc_url( $zuri_hero_img ); ?>"
				 alt="<?php esc_attr_e( 'ZSS Executive Shuttle Services', 'zuri-theme' ); ?>"
				 onerror="this.src='https://placehold.co/1600x600/111111/D4AF37?text=ZSS+Shuttle'"
				 class="absolute inset-0 w-full h-full object-cover opacity-40" />
			<div class="hero-overlay relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24">
				<span class="inline-block px-3.5 py-1 rounded-full bg-gold/20 border border-gold text-gold-light text-xs font-bold uppercase tracking-widest mb-4"><?php esc_html_e( 'ZLG Division', 'zuri-theme' ); ?></span>
				<h1 class="font-display text-4xl sm:text-5xl font-bold mb-4"><?php esc_html_e( 'Zuri', 'zuri-theme' ); ?> <span class="text-gold-light"><?php esc_html_e( 'Shuttle Services', 'zuri-theme' ); ?></span></h1>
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
				<ul class="space-y-3 text-sm text-gray-700">
					<li class="flex items-center gap-3 p-3.5 bg-white rounded-xl border border-gray-200"><i class="fa-solid fa-plane-arrival text-gold-dark text-lg w-6"></i> <span><strong><?php esc_html_e( 'Airport Transfers:', 'zuri-theme' ); ?></strong> <?php esc_html_e( 'Punctual flight tracking and meet-and-greet pickup.', 'zuri-theme' ); ?></span></li>
					<li class="flex items-center gap-3 p-3.5 bg-white rounded-xl border border-gray-200"><i class="fa-solid fa-building text-gold-dark text-lg w-6"></i> <span><strong><?php esc_html_e( 'Corporate Commutes:', 'zuri-theme' ); ?></strong> <?php esc_html_e( 'Daily staff shuttles and executive transfers.', 'zuri-theme' ); ?></span></li>
					<li class="flex items-center gap-3 p-3.5 bg-white rounded-xl border border-gray-200"><i class="fa-solid fa-users text-gold-dark text-lg w-6"></i> <span><strong><?php esc_html_e( 'Private Group Charters:', 'zuri-theme' ); ?></strong> <?php esc_html_e( 'Events, weddings, and conference logistics.', 'zuri-theme' ); ?></span></li>
				</ul>
				<img src="<?php echo esc_url( $zuri_side_img ); ?>"
					 alt="<?php esc_attr_e( 'ZSS Shuttle Fleet', 'zuri-theme' ); ?>"
					 onerror="this.src='https://placehold.co/800x500/1C1C1C/C5A059?text=ZSS+Fleet'"
					 class="w-full h-56 object-cover rounded-2xl border border-gold/30 shadow-md" />
			</div>

			<div class="lg:col-span-7">
				<div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
					<div class="bg-obsidian text-white px-6 sm:px-8 py-5 border-b border-gold/40">
						<h3 class="font-display text-2xl sm:text-3xl font-bold"><?php echo esc_html( $zuri_form_title ); ?></h3>
						<p class="text-gray-300 text-sm mt-1"><?php echo esc_html( $zuri_form_sub ); ?></p>
					</div>
					<div class="p-6 sm:p-8">
						<?php echo zuri_render_form( 'zss' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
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
