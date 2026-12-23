<?php
/**
 * Front page template for ZGL Holdings (Home).
 * Fully compatible with Elementor: when edited/built with Elementor,
 * renders full-width Elementor content; otherwise renders the built-in ZGL Home layout.
 *
 * @package Zuri-Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$zuri_is_elementor_front = is_page() && zuri_is_elementor_page( get_queried_object_id() );

if ( $zuri_is_elementor_front ) :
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

<section id="page-home" class="zuri-page-enter">
	<!-- Hero Section -->
	<div class="relative bg-obsidian text-white overflow-hidden">
		<img src="https://picsum.photos/seed/zgl-luxury-corporate/1600/850"
			 alt="<?php esc_attr_e( 'ZGL Holdings Corporate Luxury', 'zuri-theme' ); ?>"
			 onerror="this.src='https://placehold.co/1600x850/111111/C5A059?text=ZGL+Holdings'"
			 class="absolute inset-0 w-full h-full object-cover opacity-50" />
		<div class="hero-overlay relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 sm:py-28 lg:py-32">
			<div class="max-w-3xl">
				<span class="inline-block px-4 py-1.5 rounded-full border border-gold/60 bg-gold/10 text-gold-light text-xs font-bold tracking-[0.2em] uppercase mb-6">
					<?php esc_html_e( 'Multi-Service Excellence', 'zuri-theme' ); ?>
				</span>
				<h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight mb-6">
					<?php esc_html_e( 'Refined Mobility, Bespoke Florals & Unforgettable', 'zuri-theme' ); ?> <span class="text-gold-light"><?php esc_html_e( 'Experiences', 'zuri-theme' ); ?></span>
				</h1>
				<p class="text-gray-200 text-lg sm:text-xl leading-relaxed mb-8 max-w-2xl">
					<?php esc_html_e( 'Welcome to ZGL Holdings — home to four dedicated divisions delivering safe school transport, luxury event coordination, artisan floral arrangements, and executive shuttle services.', 'zuri-theme' ); ?>
				</p>
				<!-- Quick-Jump Buttons -->
				<div class="flex flex-wrap gap-3">
					<a href="<?php echo esc_url( zuri_get_page_url( 'zuri-kids' ) ); ?>" class="px-5 py-3 rounded-lg bg-gold hover:bg-gold-light text-obsidian font-bold text-sm transition-all shadow-lg">
						<i class="fa-solid fa-bus mr-2"></i><?php esc_html_e( 'Zuri Kids', 'zuri-theme' ); ?>
					</a>
					<a href="<?php echo esc_url( zuri_get_page_url( 'zuri-luxe' ) ); ?>" class="px-5 py-3 rounded-lg bg-white/10 hover:bg-gold hover:text-obsidian border border-gold/60 text-white font-semibold text-sm backdrop-blur-sm transition-all">
						<i class="fa-solid fa-champagne-glasses mr-2"></i><?php esc_html_e( 'Zuri Luxe', 'zuri-theme' ); ?>
					</a>
					<a href="<?php echo esc_url( zuri_get_page_url( 'zuri-rose' ) ); ?>" class="px-5 py-3 rounded-lg bg-white/10 hover:bg-gold hover:text-obsidian border border-gold/60 text-white font-semibold text-sm backdrop-blur-sm transition-all">
						<i class="fa-solid fa-spa mr-2"></i><?php esc_html_e( 'Zuri Rose', 'zuri-theme' ); ?>
					</a>
					<a href="<?php echo esc_url( zuri_get_page_url( 'zss' ) ); ?>" class="px-5 py-3 rounded-lg bg-white/10 hover:bg-gold hover:text-obsidian border border-gold/60 text-white font-semibold text-sm backdrop-blur-sm transition-all">
						<i class="fa-solid fa-van-shuttle mr-2"></i><?php esc_html_e( 'ZSS Shuttle', 'zuri-theme' ); ?>
					</a>
				</div>
			</div>
		</div>
	</div>

	<!-- 4-Column Interactive Service Showcase -->
	<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20">
		<div class="text-center max-w-2xl mx-auto mb-14">
			<p class="text-gold-dark font-bold text-xs tracking-[0.2em] uppercase mb-2"><?php esc_html_e( 'Our Four Divisions', 'zuri-theme' ); ?></p>
			<h2 class="font-display text-3xl sm:text-4xl font-bold text-obsidian gold-underline gold-underline-center pb-2"><?php esc_html_e( 'Signature Services', 'zuri-theme' ); ?></h2>
			<p class="text-gray-600 mt-5 text-base sm:text-lg"><?php esc_html_e( 'Explore each specialized division and submit your tailored booking or inquiry directly online.', 'zuri-theme' ); ?></p>
		</div>

		<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
			<!-- Zuri Kids Card -->
			<div class="luxury-card bg-white rounded-2xl overflow-hidden border border-gray-200 flex flex-col">
				<div class="h-48 overflow-hidden relative">
					<img src="https://picsum.photos/seed/zuri-kids-school/600/400"
						 alt="<?php esc_attr_e( 'Zuri Kids School Transport', 'zuri-theme' ); ?>"
						 onerror="this.src='https://placehold.co/600x400/1C1C1C/D4AF37?text=Zuri+Kids'"
						 class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" />
					<span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-obsidian/85 text-gold-light text-xs font-bold"><?php esc_html_e( 'Transport', 'zuri-theme' ); ?></span>
				</div>
				<div class="p-6 flex flex-col flex-grow">
					<h3 class="font-display text-2xl font-bold text-obsidian mb-2"><?php esc_html_e( 'Zuri Kids', 'zuri-theme' ); ?></h3>
					<p class="text-gray-600 text-sm leading-relaxed flex-grow"><?php esc_html_e( 'Safe, vetted, door-to-door school transport giving parents complete peace of mind every morning and afternoon.', 'zuri-theme' ); ?></p>
					<a href="<?php echo esc_url( zuri_get_page_url( 'zuri-kids' ) ); ?>" class="mt-5 w-full block text-center py-2.5 px-4 rounded-lg bg-obsidian hover:bg-gold text-white hover:text-obsidian font-bold text-sm transition-colors">
						<?php esc_html_e( 'Explore & Book', 'zuri-theme' ); ?> <i class="fa-solid fa-arrow-right ml-1.5"></i>
					</a>
				</div>
			</div>

			<!-- Zuri Luxe Card -->
			<div class="luxury-card bg-white rounded-2xl overflow-hidden border border-gray-200 flex flex-col">
				<div class="h-48 overflow-hidden relative">
					<img src="https://picsum.photos/seed/zuri-luxe-events/600/400"
						 alt="<?php esc_attr_e( 'Zuri Luxe Events Coordination', 'zuri-theme' ); ?>"
						 onerror="this.src='https://placehold.co/600x400/1C1C1C/D4AF37?text=Zuri+Luxe'"
						 class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" />
					<span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-obsidian/85 text-gold-light text-xs font-bold"><?php esc_html_e( 'Events', 'zuri-theme' ); ?></span>
				</div>
				<div class="p-6 flex flex-col flex-grow">
					<h3 class="font-display text-2xl font-bold text-obsidian mb-2"><?php esc_html_e( 'Zuri Luxe', 'zuri-theme' ); ?></h3>
					<p class="text-gray-600 text-sm leading-relaxed flex-grow"><?php esc_html_e( 'End-to-end event coordination for weddings, corporate galas, and private celebrations executed with timeless poise.', 'zuri-theme' ); ?></p>
					<a href="<?php echo esc_url( zuri_get_page_url( 'zuri-luxe' ) ); ?>" class="mt-5 w-full block text-center py-2.5 px-4 rounded-lg bg-obsidian hover:bg-gold text-white hover:text-obsidian font-bold text-sm transition-colors">
						<?php esc_html_e( 'Explore & Book', 'zuri-theme' ); ?> <i class="fa-solid fa-arrow-right ml-1.5"></i>
					</a>
				</div>
			</div>

			<!-- Zuri Rose Card -->
			<div class="luxury-card bg-white rounded-2xl overflow-hidden border border-gray-200 flex flex-col">
				<div class="h-48 overflow-hidden relative">
					<img src="https://picsum.photos/seed/zuri-rose-florals/600/400"
						 alt="<?php esc_attr_e( 'Zuri Rose Bespoke Floral Arrangements', 'zuri-theme' ); ?>"
						 onerror="this.src='https://placehold.co/600x400/1C1C1C/D4AF37?text=Zuri+Rose'"
						 class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" />
					<span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-obsidian/85 text-gold-light text-xs font-bold"><?php esc_html_e( 'Florals', 'zuri-theme' ); ?></span>
				</div>
				<div class="p-6 flex flex-col flex-grow">
					<h3 class="font-display text-2xl font-bold text-obsidian mb-2"><?php esc_html_e( 'Zuri Rose', 'zuri-theme' ); ?></h3>
					<p class="text-gray-600 text-sm leading-relaxed flex-grow"><?php esc_html_e( 'Custom luxury bouquets, wedding florals, and corporate installations crafted fresh to tell your story.', 'zuri-theme' ); ?></p>
					<a href="<?php echo esc_url( zuri_get_page_url( 'zuri-rose' ) ); ?>" class="mt-5 w-full block text-center py-2.5 px-4 rounded-lg bg-obsidian hover:bg-gold text-white hover:text-obsidian font-bold text-sm transition-colors">
						<?php esc_html_e( 'Order & Quote', 'zuri-theme' ); ?> <i class="fa-solid fa-arrow-right ml-1.5"></i>
					</a>
				</div>
			</div>

			<!-- ZSS Card -->
			<div class="luxury-card bg-white rounded-2xl overflow-hidden border border-gray-200 flex flex-col">
				<div class="h-48 overflow-hidden relative">
					<img src="https://picsum.photos/seed/zss-shuttle-van/600/400"
						 alt="<?php esc_attr_e( 'ZSS Shuttle Services', 'zuri-theme' ); ?>"
						 onerror="this.src='https://placehold.co/600x400/1C1C1C/D4AF37?text=ZSS+Shuttle'"
						 class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" />
					<span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-obsidian/85 text-gold-light text-xs font-bold"><?php esc_html_e( 'Shuttle', 'zuri-theme' ); ?></span>
				</div>
				<div class="p-6 flex flex-col flex-grow">
					<h3 class="font-display text-2xl font-bold text-obsidian mb-2"><?php esc_html_e( 'ZSS', 'zuri-theme' ); ?></h3>
					<p class="text-gray-600 text-sm leading-relaxed flex-grow"><?php esc_html_e( 'Executive airport transfers, corporate commutes, and private group charter shuttles focused on punctuality and comfort.', 'zuri-theme' ); ?></p>
					<a href="<?php echo esc_url( zuri_get_page_url( 'zss' ) ); ?>" class="mt-5 w-full block text-center py-2.5 px-4 rounded-lg bg-obsidian hover:bg-gold text-white hover:text-obsidian font-bold text-sm transition-colors">
						<?php esc_html_e( 'Book Shuttle', 'zuri-theme' ); ?> <i class="fa-solid fa-arrow-right ml-1.5"></i>
					</a>
				</div>
			</div>
		</div>
	</div>

	<!-- Why ZGL Holdings Trust Strip -->
	<div class="bg-obsidian text-white py-14 border-y border-gold/30">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
			<div class="grid grid-cols-2 lg:grid-cols-4 gap-8 text-center">
				<div class="p-4">
					<div class="w-12 h-12 mx-auto rounded-full bg-gold/15 border border-gold/50 flex items-center justify-center text-gold-light mb-3">
						<i class="fa-solid fa-shield-halved text-xl"></i>
					</div>
					<h4 class="font-display text-xl font-bold text-white"><?php esc_html_e( 'Safety First', 'zuri-theme' ); ?></h4>
					<p class="text-gray-300 text-sm mt-1"><?php esc_html_e( 'Vetted drivers, strict protocols, and reliable oversight.', 'zuri-theme' ); ?></p>
				</div>
				<div class="p-4">
					<div class="w-12 h-12 mx-auto rounded-full bg-gold/15 border border-gold/50 flex items-center justify-center text-gold-light mb-3">
						<i class="fa-solid fa-crown text-xl"></i>
					</div>
					<h4 class="font-display text-xl font-bold text-white"><?php esc_html_e( 'Excellence', 'zuri-theme' ); ?></h4>
					<p class="text-gray-300 text-sm mt-1"><?php esc_html_e( 'High corporate standards across every touchpoint.', 'zuri-theme' ); ?></p>
				</div>
				<div class="p-4">
					<div class="w-12 h-12 mx-auto rounded-full bg-gold/15 border border-gold/50 flex items-center justify-center text-gold-light mb-3">
						<i class="fa-solid fa-gem text-xl"></i>
					</div>
					<h4 class="font-display text-xl font-bold text-white"><?php esc_html_e( 'Bespoke Quality', 'zuri-theme' ); ?></h4>
					<p class="text-gray-300 text-sm mt-1"><?php esc_html_e( 'Tailored solutions built around your exact vision.', 'zuri-theme' ); ?></p>
				</div>
				<div class="p-4">
					<div class="w-12 h-12 mx-auto rounded-full bg-gold/15 border border-gold/50 flex items-center justify-center text-gold-light mb-3">
						<i class="fa-solid fa-clock text-xl"></i>
					</div>
					<h4 class="font-display text-xl font-bold text-white"><?php esc_html_e( 'Reliability', 'zuri-theme' ); ?></h4>
					<p class="text-gray-300 text-sm mt-1"><?php esc_html_e( 'On-time execution you can count on every single day.', 'zuri-theme' ); ?></p>
				</div>
			</div>
		</div>
	</div>

	<!-- General Quick Inquiry Form -->
	<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20">
		<div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
			<div class="bg-obsidian text-white px-6 sm:px-10 py-6 border-b border-gold/40">
				<h2 class="font-display text-3xl font-bold"><?php esc_html_e( 'Quick General Inquiry', 'zuri-theme' ); ?></h2>
				<p class="text-gray-300 text-sm mt-1"><?php esc_html_e( 'Not sure which division fits best? Send us a quick message and our team will direct you.', 'zuri-theme' ); ?></p>
			</div>
			<div class="p-6 sm:p-10">
				<?php echo zuri_render_form( 'home' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		</div>
	</div>

	<?php if ( is_page() ) : ?>
		<?php
		while ( have_posts() ) :
			the_post();
			if ( '' !== trim( get_the_content() ) ) :
				?>
				<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16 zuri-prose">
					<?php the_content(); ?>
				</div>
				<?php
			endif;
		endwhile;
		?>
	<?php endif; ?>
</section>

	<?php
endif;

get_footer();
