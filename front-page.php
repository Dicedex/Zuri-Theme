<?php
/**
 * Front page template for ZLG Holdings (Home).
 * Every section is editable via Appearance -> Customize -> Home Page Sections
 * OR rebuilt visually with Elementor.
 *
 * @package Zuri-Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$zuri_is_elementor_preview = isset( $_GET['elementor-preview'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$zuri_is_elementor_front   = $zuri_is_elementor_preview || ( is_page() && zuri_is_elementor_page( get_queried_object_id() ) );

if ( $zuri_is_elementor_front ) :
	while ( have_posts() ) :
		the_post();
		if ( function_exists( 'zuri_elementor_data_is_empty' ) && zuri_elementor_data_is_empty( get_the_ID() ) && function_exists( 'zuri_seed_elementor_page' ) ) {
			zuri_seed_elementor_page( get_the_ID(), 'home', false );
			zuri_clear_elementor_cache();
		}
		?>
		<div class="zuri-elementor-content">
			<?php the_content(); ?>
		</div>
		<?php
	endwhile;
else :
	$zuri_hero_badge   = zuri_get_option( 'zuri_home_hero_badge', 'Multi-Service Excellence' );
	$zuri_hero_title   = zuri_get_option( 'zuri_home_hero_title', 'Refined Mobility, Bespoke Florals & Unforgettable' );
	$zuri_hero_accent  = zuri_get_option( 'zuri_home_hero_accent', 'Experiences' );
	$zuri_hero_sub     = zuri_get_option( 'zuri_home_hero_subtitle', 'Welcome to ZLG Holdings — home to four dedicated divisions delivering safe school transport, luxury event coordination, artisan floral arrangements, and executive shuttle services.' );
	$zuri_hero_img     = zuri_get_image_url( 'zuri_home_hero_image', 'https://picsum.photos/seed/zgl-luxury-corporate/1600/850' );
	$zuri_hero_buttons = zuri_get_option( 'zuri_home_hero_buttons', true );

	$zuri_cards_eyebrow = zuri_get_option( 'zuri_home_cards_eyebrow', 'Our Four Divisions' );
	$zuri_cards_heading = zuri_get_option( 'zuri_home_cards_heading', 'Signature Services' );
	$zuri_cards_intro   = zuri_get_option( 'zuri_home_cards_intro', 'Explore each specialized division and submit your tailored booking or inquiry directly online.' );

	$zuri_cards = array(
		1 => array( 'slug' => 'zuri-kids', 'title' => 'Zuri Kids', 'badge' => 'Transport', 'desc' => 'Safe, vetted, door-to-door school transport giving parents complete peace of mind every morning and afternoon.', 'btn' => 'Explore & Book', 'img' => 'https://picsum.photos/seed/zuri-kids-school/600/400', 'fallback' => 'Zuri+Kids' ),
		2 => array( 'slug' => 'zuri-luxe', 'title' => 'Zuri Luxe Interiors & Events', 'badge' => 'Interiors & Events', 'desc' => 'Bespoke interior styling and end-to-end event coordination for weddings, corporate galas, and private celebrations.', 'btn' => 'Explore & Book', 'img' => 'https://picsum.photos/seed/zuri-luxe-events/600/400', 'fallback' => 'Zuri+Luxe' ),
		3 => array( 'slug' => 'zuri-rose', 'title' => 'Zuri Rose', 'badge' => 'Florals', 'desc' => 'Custom luxury bouquets, wedding florals, and corporate installations crafted fresh to tell your story.', 'btn' => 'Order & Quote', 'img' => 'https://picsum.photos/seed/zuri-rose-florals/600/400', 'fallback' => 'Zuri+Rose' ),
		4 => array( 'slug' => 'zss', 'title' => 'Zuri Shuttle Services', 'badge' => 'Shuttle', 'desc' => 'Executive airport transfers, corporate commutes, and private group charter shuttles focused on punctuality and comfort.', 'btn' => 'Book Shuttle', 'img' => 'https://picsum.photos/seed/zss-shuttle-van/600/400', 'fallback' => 'ZSS+Shuttle' ),
	);

	$zuri_show_trust = zuri_get_option( 'zuri_home_trust_show', true );
	$zuri_trust      = array(
		1 => array( 'icon' => 'fa-shield-halved', 'title' => 'Safety First', 'desc' => 'Vetted drivers, strict protocols, and reliable oversight.' ),
		2 => array( 'icon' => 'fa-crown', 'title' => 'Excellence', 'desc' => 'High corporate standards across every touchpoint.' ),
		3 => array( 'icon' => 'fa-gem', 'title' => 'Bespoke Quality', 'desc' => 'Tailored solutions built around your exact vision.' ),
		4 => array( 'icon' => 'fa-clock', 'title' => 'Reliability', 'desc' => 'On-time execution you can count on every single day.' ),
	);

	$zuri_show_form     = zuri_get_option( 'zuri_home_form_show', true );
	$zuri_form_heading  = zuri_get_option( 'zuri_home_form_heading', 'Quick General Inquiry' );
	$zuri_form_subtitle = zuri_get_option( 'zuri_home_form_subtitle', 'Not sure which division fits best? Send us a quick message and our team will direct you.' );
	?>

<section id="page-home" class="zuri-page-enter">
	<!-- Hero Section -->
	<div class="relative bg-obsidian text-white overflow-hidden">
		<img src="<?php echo esc_url( $zuri_hero_img ); ?>"
			 alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"
			 onerror="this.src='https://placehold.co/1600x850/111111/C5A059?text=ZLG+Holdings'"
			 class="absolute inset-0 w-full h-full object-cover opacity-50" />
		<div class="hero-overlay relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 sm:py-28 lg:py-32">
			<div class="max-w-3xl">
				<?php if ( '' !== trim( $zuri_hero_badge ) ) : ?>
					<span class="inline-block px-4 py-1.5 rounded-full border border-gold/60 bg-gold/10 text-gold-light text-xs font-bold tracking-[0.2em] uppercase mb-6">
						<?php echo esc_html( $zuri_hero_badge ); ?>
					</span>
				<?php endif; ?>
				<h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight mb-6">
					<?php echo esc_html( $zuri_hero_title ); ?> <span class="text-gold-light"><?php echo esc_html( $zuri_hero_accent ); ?></span>
				</h1>
				<p class="text-gray-200 text-lg sm:text-xl leading-relaxed mb-8 max-w-2xl">
					<?php echo esc_html( $zuri_hero_sub ); ?>
				</p>
				<?php if ( $zuri_hero_buttons ) : ?>
					<div class="flex flex-wrap gap-3">
						<a href="<?php echo esc_url( zuri_get_page_url( 'zuri-kids' ) ); ?>" class="px-5 py-3 rounded-lg bg-gold hover:bg-gold-light text-obsidian font-bold text-sm transition-all shadow-lg">
							<i class="fa-solid fa-bus mr-2"></i><?php echo esc_html( zuri_get_option( 'zuri_home_card_1_title', 'Zuri Kids' ) ); ?>
						</a>
						<a href="<?php echo esc_url( zuri_get_page_url( 'zuri-luxe' ) ); ?>" class="px-5 py-3 rounded-lg bg-white/10 hover:bg-gold hover:text-obsidian border border-gold/60 text-white font-semibold text-sm backdrop-blur-sm transition-all">
							<i class="fa-solid fa-champagne-glasses mr-2"></i><?php echo esc_html( zuri_get_option( 'zuri_home_card_2_title', 'Zuri Luxe Interiors & Events' ) ); ?>
						</a>
						<a href="<?php echo esc_url( zuri_get_page_url( 'zuri-rose' ) ); ?>" class="px-5 py-3 rounded-lg bg-white/10 hover:bg-gold hover:text-obsidian border border-gold/60 text-white font-semibold text-sm backdrop-blur-sm transition-all">
							<i class="fa-solid fa-spa mr-2"></i><?php echo esc_html( zuri_get_option( 'zuri_home_card_3_title', 'Zuri Rose' ) ); ?>
						</a>
						<a href="<?php echo esc_url( zuri_get_page_url( 'zss' ) ); ?>" class="px-5 py-3 rounded-lg bg-white/10 hover:bg-gold hover:text-obsidian border border-gold/60 text-white font-semibold text-sm backdrop-blur-sm transition-all">
							<i class="fa-solid fa-van-shuttle mr-2"></i><?php echo esc_html( zuri_get_option( 'zuri_home_card_4_title', 'Zuri Shuttle Services' ) ); ?>
						</a>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>

	<!-- 4-Column Interactive Service Showcase -->
	<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20">
		<div class="text-center max-w-2xl mx-auto mb-14">
			<p class="text-gold-dark font-bold text-xs tracking-[0.2em] uppercase mb-2"><?php echo esc_html( $zuri_cards_eyebrow ); ?></p>
			<h2 class="font-display text-3xl sm:text-4xl font-bold text-obsidian gold-underline gold-underline-center pb-2"><?php echo esc_html( $zuri_cards_heading ); ?></h2>
			<p class="text-gray-600 mt-5 text-base sm:text-lg"><?php echo esc_html( $zuri_cards_intro ); ?></p>
		</div>

		<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
			<?php foreach ( $zuri_cards as $i => $card ) : ?>
				<?php
				$c_title = zuri_get_option( "zuri_home_card_{$i}_title", $card['title'] );
				$c_badge = zuri_get_option( "zuri_home_card_{$i}_badge", $card['badge'] );
				$c_desc  = zuri_get_option( "zuri_home_card_{$i}_desc", $card['desc'] );
				$c_btn   = zuri_get_option( "zuri_home_card_{$i}_btn", $card['btn'] );
				$c_img   = zuri_get_image_url( "zuri_home_card_{$i}_img", $card['img'] );
				?>
				<div class="luxury-card bg-white rounded-2xl overflow-hidden border border-gray-200 flex flex-col">
					<div class="h-48 overflow-hidden relative">
						<img src="<?php echo esc_url( $c_img ); ?>"
							 alt="<?php echo esc_attr( $c_title ); ?>"
							 onerror="this.src='<?php echo esc_url( 'https://placehold.co/600x400/1C1C1C/D4AF37?text=' . $card['fallback'] ); ?>'"
							 class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" />
						<?php if ( '' !== trim( $c_badge ) ) : ?>
							<span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-obsidian/85 text-gold-light text-xs font-bold"><?php echo esc_html( $c_badge ); ?></span>
						<?php endif; ?>
					</div>
					<div class="p-6 flex flex-col flex-grow">
						<h3 class="font-display text-2xl font-bold text-obsidian mb-2"><?php echo esc_html( $c_title ); ?></h3>
						<p class="text-gray-600 text-sm leading-relaxed flex-grow"><?php echo esc_html( $c_desc ); ?></p>
						<a href="<?php echo esc_url( zuri_get_page_url( $card['slug'] ) ); ?>" class="mt-5 w-full block text-center py-2.5 px-4 rounded-lg bg-obsidian hover:bg-gold text-white hover:text-obsidian font-bold text-sm transition-colors">
							<?php echo esc_html( $c_btn ); ?> <i class="fa-solid fa-arrow-right ml-1.5"></i>
						</a>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>

	<?php if ( $zuri_show_trust ) : ?>
		<!-- Why ZLG Holdings Trust Strip -->
		<div class="bg-obsidian text-white py-14 border-y border-gold/30">
			<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
				<div class="grid grid-cols-2 lg:grid-cols-4 gap-8 text-center">
					<?php foreach ( $zuri_trust as $i => $pillar ) : ?>
						<?php
						$t_icon  = zuri_get_option( "zuri_trust_{$i}_icon", $pillar['icon'] );
						$t_title = zuri_get_option( "zuri_trust_{$i}_title", $pillar['title'] );
						$t_desc  = zuri_get_option( "zuri_trust_{$i}_desc", $pillar['desc'] );
						?>
						<div class="p-4">
							<div class="w-12 h-12 mx-auto rounded-full bg-gold/15 border border-gold/50 flex items-center justify-center text-gold-light mb-3">
								<i class="fa-solid <?php echo esc_attr( $t_icon ); ?> text-xl"></i>
							</div>
							<h4 class="font-display text-xl font-bold text-white"><?php echo esc_html( $t_title ); ?></h4>
							<p class="text-gray-300 text-sm mt-1"><?php echo esc_html( $t_desc ); ?></p>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	<?php endif; ?>

	<?php if ( $zuri_show_form ) : ?>
		<!-- General Quick Inquiry Form -->
		<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20">
			<div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
				<div class="bg-obsidian text-white px-6 sm:px-10 py-6 border-b border-gold/40">
					<h2 class="font-display text-3xl font-bold"><?php echo esc_html( $zuri_form_heading ); ?></h2>
					<p class="text-gray-300 text-sm mt-1"><?php echo esc_html( $zuri_form_subtitle ); ?></p>
				</div>
				<div class="p-6 sm:p-10">
					<?php echo zuri_render_form( 'home' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>
			</div>
		</div>
	<?php endif; ?>

	<?php zuri_render_page_extra_content(); ?>
</section>

	<?php
endif;

get_footer();
