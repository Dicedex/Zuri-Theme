<?php
/**
 * Template Name: Contact Us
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
	$zuri_phone    = get_theme_mod( 'zuri_phone', '+260 970 000 000' );
	$zuri_whatsapp = preg_replace( '/\D+/', '', get_theme_mod( 'zuri_whatsapp_number', '260970000000' ) );
	$zuri_email    = get_theme_mod( 'zuri_email', 'hello@zglholdings.com' );
	$zuri_hours    = get_theme_mod( 'zuri_hours', "Mon – Fri: 07:00 – 18:00\nSat: 08:00 – 14:00 (Events & Shuttles by booking)" );
	$zuri_location = get_theme_mod( 'zuri_location', 'ZGL Holdings Head Office, Ndola, Zambia' );
	?>

<section id="page-contact" class="zuri-page-enter">
	<div class="bg-obsidian text-white py-16 border-b border-gold/30">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
			<p class="text-gold-light text-xs font-bold uppercase tracking-[0.2em] mb-2"><?php esc_html_e( 'Get In Touch', 'zuri-theme' ); ?></p>
			<h1 class="font-display text-4xl sm:text-5xl font-bold"><?php esc_html_e( 'Contact ZGL Holdings', 'zuri-theme' ); ?></h1>
		</div>
	</div>
	<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
		<div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
			<!-- Contact Details -->
			<div class="lg:col-span-5 space-y-6">
				<div class="bg-obsidian text-white p-8 rounded-2xl border border-gold/30 shadow-xl space-y-6">
					<h2 class="font-display text-3xl font-bold text-gold-light"><?php esc_html_e( 'Direct Channels', 'zuri-theme' ); ?></h2>
					<div class="flex items-start gap-4">
						<i class="fa-solid fa-phone text-gold text-xl mt-1"></i>
						<div>
							<p class="text-xs uppercase tracking-wider text-gray-400"><?php esc_html_e( 'Phone / WhatsApp', 'zuri-theme' ); ?></p>
							<p class="font-bold text-lg"><?php echo esc_html( $zuri_phone ); ?></p>
						</div>
					</div>
					<div class="flex items-start gap-4">
						<i class="fa-solid fa-envelope text-gold text-xl mt-1"></i>
						<div>
							<p class="text-xs uppercase tracking-wider text-gray-400"><?php esc_html_e( 'Email', 'zuri-theme' ); ?></p>
							<p class="font-bold">
								<a href="mailto:<?php echo esc_attr( $zuri_email ); ?>" class="hover:text-gold-light transition-colors"><?php echo esc_html( $zuri_email ); ?></a>
							</p>
						</div>
					</div>
					<div class="flex items-start gap-4">
						<i class="fa-solid fa-clock text-gold text-xl mt-1"></i>
						<div>
							<p class="text-xs uppercase tracking-wider text-gray-400"><?php esc_html_e( 'Operating Hours', 'zuri-theme' ); ?></p>
							<p class="text-sm text-gray-200"><?php echo nl2br( esc_html( $zuri_hours ) ); ?></p>
						</div>
					</div>
					<div class="flex items-start gap-4">
						<i class="fa-solid fa-location-dot text-gold text-xl mt-1"></i>
						<div>
							<p class="text-xs uppercase tracking-wider text-gray-400"><?php esc_html_e( 'Location', 'zuri-theme' ); ?></p>
							<p class="text-sm text-gray-200"><?php echo esc_html( $zuri_location ); ?></p>
						</div>
					</div>
					<a href="<?php echo esc_url( 'https://wa.me/' . $zuri_whatsapp ); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center w-full py-3 rounded-lg bg-gold hover:bg-gold-light text-obsidian font-bold text-sm transition-colors">
						<i class="fa-brands fa-whatsapp text-lg mr-2"></i> <?php esc_html_e( 'Chat on WhatsApp', 'zuri-theme' ); ?>
					</a>
				</div>
			</div>

			<!-- Contact Form -->
			<div class="lg:col-span-7">
				<div class="bg-white p-6 sm:p-10 rounded-2xl shadow-xl border border-gray-200">
					<h3 class="font-display text-3xl font-bold text-obsidian mb-2"><?php esc_html_e( 'Send a Message', 'zuri-theme' ); ?></h3>
					<p class="text-gray-600 text-sm mb-6"><?php esc_html_e( 'We typically respond within one business day.', 'zuri-theme' ); ?></p>
					<?php echo zuri_render_form( 'contact' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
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
