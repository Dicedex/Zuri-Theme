<?php
/**
 * Template Name: Terms & Conditions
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

<section id="page-terms" class="zuri-page-enter">
	<div class="bg-obsidian text-white py-14 border-b border-gold/30">
		<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
			<h1 class="font-display text-4xl font-bold"><?php esc_html_e( 'Terms & Conditions', 'zuri-theme' ); ?></h1>
			<p class="text-gray-300 text-sm mt-2"><?php esc_html_e( 'Last updated: December 2026', 'zuri-theme' ); ?></p>
		</div>
	</div>
	<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-8 text-gray-700 leading-relaxed">
		<div class="bg-white p-8 rounded-2xl border border-gray-200 shadow-sm space-y-6">
			<div>
				<h2 class="font-display text-2xl font-bold text-obsidian mb-2"><?php esc_html_e( '1. General Bookings', 'zuri-theme' ); ?></h2>
				<p><?php esc_html_e( 'Submitting an inquiry or booking form on this website constitutes a request for service availability and pricing. A booking is only confirmed once ZGL Holdings issues written confirmation and any required deposit is received.', 'zuri-theme' ); ?></p>
			</div>
			<div>
				<h2 class="font-display text-2xl font-bold text-obsidian mb-2"><?php esc_html_e( '2. Cancellations & Refunds', 'zuri-theme' ); ?></h2>
				<p><?php esc_html_e( 'Cancellations must be communicated in writing via email or WhatsApp. Deposits for bespoke floral orders (Zuri Rose) and event bookings (Zuri Luxe) may be non-refundable once materials or vendor commitments are secured.', 'zuri-theme' ); ?></p>
			</div>
			<div>
				<h2 class="font-display text-2xl font-bold text-obsidian mb-2"><?php esc_html_e( '3. Zuri Kids Safety & Liability', 'zuri-theme' ); ?></h2>
				<p><?php esc_html_e( 'Parents/guardians must provide accurate pickup, drop-off, and emergency contact details. Children are released only to authorized individuals. While we maintain strict safety standards and vetted drivers, schedules may occasionally adjust due to traffic or weather conditions.', 'zuri-theme' ); ?></p>
			</div>
			<div>
				<h2 class="font-display text-2xl font-bold text-obsidian mb-2"><?php esc_html_e( '4. ZSS Shuttle Policies', 'zuri-theme' ); ?></h2>
				<p><?php esc_html_e( 'Passengers are expected to be ready at the agreed pickup time and location. Waiting times exceeding agreed grace periods or last-minute route changes may incur additional fees.', 'zuri-theme' ); ?></p>
			</div>

			<?php
			while ( have_posts() ) :
				the_post();
				if ( '' !== trim( get_the_content() ) ) :
					?>
					<div class="pt-4 border-t border-gray-200 zuri-prose"><?php the_content(); ?></div>
					<?php
				endif;
			endwhile;
			?>
		</div>
	</div>
</section>

	<?php
endif;

get_footer();
