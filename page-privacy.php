<?php
/**
 * Template Name: Privacy Policy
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
	$zuri_email = get_theme_mod( 'zuri_email', 'hello@zglholdings.com' );
	?>

<section id="page-privacy" class="zuri-page-enter">
	<div class="bg-obsidian text-white py-14 border-b border-gold/30">
		<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
			<h1 class="font-display text-4xl font-bold"><?php esc_html_e( 'Privacy Policy', 'zuri-theme' ); ?></h1>
			<p class="text-gray-300 text-sm mt-2"><?php esc_html_e( 'Last updated: December 2026', 'zuri-theme' ); ?></p>
		</div>
	</div>
	<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-8 text-gray-700 leading-relaxed">
		<div class="bg-white p-8 rounded-2xl border border-gray-200 shadow-sm space-y-6">
			<div>
				<h2 class="font-display text-2xl font-bold text-obsidian mb-2"><?php esc_html_e( '1. Data We Collect', 'zuri-theme' ); ?></h2>
				<p><?php esc_html_e( 'We collect only the information you voluntarily submit through our booking and contact forms, such as your name, phone/WhatsApp number, email address, event or delivery details, and route preferences.', 'zuri-theme' ); ?></p>
			</div>
			<div>
				<h2 class="font-display text-2xl font-bold text-obsidian mb-2"><?php esc_html_e( "2. Handling of Minors' Information (Zuri Kids)", 'zuri-theme' ); ?></h2>
				<p><?php esc_html_e( "Details submitted regarding children (name, age/grade, school, and pickup area) are strictly provided by a parent or legal guardian and are used exclusively to plan and execute safe school transport. We never sell or share minors' information with third-party marketers.", 'zuri-theme' ); ?></p>
			</div>
			<div>
				<h2 class="font-display text-2xl font-bold text-obsidian mb-2"><?php esc_html_e( '3. How Form Submissions Are Used', 'zuri-theme' ); ?></h2>
				<p><?php esc_html_e( 'Your submissions are used to respond to inquiries, generate quotes, coordinate services across our divisions, and maintain booking records.', 'zuri-theme' ); ?></p>
			</div>
			<div>
				<h2 class="font-display text-2xl font-bold text-obsidian mb-2"><?php esc_html_e( '4. Your Rights & Contact', 'zuri-theme' ); ?></h2>
				<p>
					<?php esc_html_e( 'You may request to update, access, or delete your personal information at any time by contacting us at', 'zuri-theme' ); ?>
					<strong><a href="mailto:<?php echo esc_attr( $zuri_email ); ?>" class="text-gold-dark underline"><?php echo esc_html( $zuri_email ); ?></a></strong>.
				</p>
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
