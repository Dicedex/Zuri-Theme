<?php
/**
 * Reusable booking & inquiry form renderer + Elementor/WordPress shortcodes.
 *
 * Usage in WordPress or Elementor Shortcode widget:
 *   [zgl_form type="home"]
 *   [zgl_form type="kids"]
 *   [zgl_form type="luxe"]
 *   [zgl_form type="rose"]
 *   [zgl_form type="zss"]
 *   [zgl_form type="contact"]
 *
 * @package Zuri-Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Render the terms acceptance checkbox row shared by all forms.
 *
 * @param string $suffix Optional trailing text after the Privacy Policy link.
 */
function zuri_render_terms_checkbox( $suffix = '.' ) {
	?>
	<label class="flex items-start gap-2.5 text-xs text-gray-600 cursor-pointer pt-1">
		<input type="checkbox" name="Terms Accepted" value="Yes" required class="mt-0.5 accent-gold w-4 h-4" />
		<span>
			<?php esc_html_e( 'I agree to the', 'zuri-theme' ); ?>
			<a href="<?php echo esc_url( zuri_get_page_url( 'terms' ) ); ?>" class="text-gold-dark font-bold underline"><?php esc_html_e( 'Terms & Conditions', 'zuri-theme' ); ?></a>
			<?php esc_html_e( 'and', 'zuri-theme' ); ?>
			<a href="<?php echo esc_url( zuri_get_page_url( 'privacy' ) ); ?>" class="text-gold-dark font-bold underline"><?php esc_html_e( 'Privacy Policy', 'zuri-theme' ); ?></a><?php echo esc_html( $suffix ); ?>
		</span>
	</label>
	<?php
}

/**
 * Render a ZLG Holdings AJAX booking or inquiry form by type.
 *
 * @param string $type Form type: 'home', 'kids', 'luxe', 'rose', 'zss', or 'contact'.
 * @return string HTML markup.
 */
function zuri_render_form( $type ) {
	$type = strtolower( trim( $type ) );

	// Prefer the editable WPForms form whenever WPForms is active and mapped.
	if ( function_exists( 'zuri_is_wpforms_active' ) && zuri_is_wpforms_active() && function_exists( 'zuri_get_wpform_id' ) ) {
		$wpform_id = zuri_get_wpform_id( $type );
		if ( ! $wpform_id && function_exists( 'zuri_create_wpforms' ) ) {
			zuri_create_wpforms( false );
			$wpform_id = zuri_get_wpform_id( $type );
		}
		if ( $wpform_id ) {
			return do_shortcode( sprintf( '[wpforms id="%d" title="false" description="false"]', $wpform_id ) );
		}
	}

	ob_start();

	switch ( $type ) {
		case 'kids':
		case 'zk':
			?>
			<form id="form-zk" onsubmit="handleFormSubmit(event, 'zk', 'ZK')" class="space-y-4">
				<div class="zgl-hp-field" aria-hidden="true">
					<label>Website <input type="text" name="zgl_website_url" tabindex="-1" autocomplete="off" /></label>
				</div>
				<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
					<div>
						<label class="block text-sm font-bold text-obsidian mb-1"><?php esc_html_e( 'Parent / Guardian Name *', 'zuri-theme' ); ?></label>
						<input type="text" name="Parent/Guardian Name" required placeholder="<?php esc_attr_e( 'e.g., Lerato Mokoena', 'zuri-theme' ); ?>" class="zgl-input w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm" />
					</div>
					<div>
						<label class="block text-sm font-bold text-obsidian mb-1"><?php esc_html_e( 'Phone / WhatsApp *', 'zuri-theme' ); ?></label>
						<input type="tel" name="Phone / WhatsApp" required placeholder="+27 82 XXX XXXX" class="zgl-input w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm" />
					</div>
				</div>
				<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
					<div>
						<label class="block text-sm font-bold text-obsidian mb-1"><?php esc_html_e( 'Email Address *', 'zuri-theme' ); ?></label>
						<input type="email" name="Email" required placeholder="you@example.com" class="zgl-input w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm" />
					</div>
					<div>
						<label class="block text-sm font-bold text-obsidian mb-1"><?php esc_html_e( "Child's Name *", 'zuri-theme' ); ?></label>
						<input type="text" name="Child's Name" required placeholder="<?php esc_attr_e( 'e.g., Amahle Mokoena', 'zuri-theme' ); ?>" class="zgl-input w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm" />
					</div>
				</div>
				<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
					<div>
						<label class="block text-sm font-bold text-obsidian mb-1"><?php esc_html_e( 'Age / Grade *', 'zuri-theme' ); ?></label>
						<input type="text" name="Age / Grade" required placeholder="<?php esc_attr_e( 'e.g., 8 yrs / Grade 3', 'zuri-theme' ); ?>" class="zgl-input w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm" />
					</div>
					<div>
						<label class="block text-sm font-bold text-obsidian mb-1"><?php esc_html_e( 'School Name *', 'zuri-theme' ); ?></label>
						<input type="text" name="School Name" required placeholder="<?php esc_attr_e( 'e.g., Sandton Primary School', 'zuri-theme' ); ?>" class="zgl-input w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm" />
					</div>
				</div>
				<div>
					<label class="block text-sm font-bold text-obsidian mb-1"><?php esc_html_e( 'Pickup & Drop-off Area *', 'zuri-theme' ); ?></label>
					<input type="text" name="Pickup & Drop-off Area" required placeholder="<?php esc_attr_e( 'Neighborhood, street, or landmark', 'zuri-theme' ); ?>" class="zgl-input w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm" />
				</div>
				<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
					<div>
						<label class="block text-sm font-bold text-obsidian mb-1"><?php esc_html_e( 'Trip Type *', 'zuri-theme' ); ?></label>
						<select name="Trip Type" required class="zgl-input w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm bg-white">
							<option value=""><?php esc_html_e( 'Select trip type...', 'zuri-theme' ); ?></option>
							<option><?php esc_html_e( 'Round-Trip (Morning & Afternoon)', 'zuri-theme' ); ?></option>
							<option><?php esc_html_e( 'One-Way Morning Only', 'zuri-theme' ); ?></option>
							<option><?php esc_html_e( 'One-Way Afternoon Only', 'zuri-theme' ); ?></option>
						</select>
					</div>
					<div>
						<label class="block text-sm font-bold text-obsidian mb-1"><?php esc_html_e( 'Preferred Start Date *', 'zuri-theme' ); ?></label>
						<input type="date" name="Preferred Start Date" required class="zgl-input w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm" />
					</div>
				</div>
				<div>
					<label class="block text-sm font-bold text-obsidian mb-1"><?php esc_html_e( 'Additional Notes', 'zuri-theme' ); ?></label>
					<textarea name="Notes" rows="2" placeholder="<?php esc_attr_e( 'Allergies, authorized pickup contacts, or special instructions...', 'zuri-theme' ); ?>" class="zgl-input w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm"></textarea>
				</div>
				<?php zuri_render_terms_checkbox( " regarding minors' transport information." ); ?>
				<button type="submit" class="w-full py-3 rounded-lg bg-gold hover:bg-gold-light text-obsidian font-bold text-sm transition-all shadow-md">
					<?php esc_html_e( 'Submit Zuri Kids Booking Request', 'zuri-theme' ); ?> <i class="fa-solid fa-check ml-1.5"></i>
				</button>
			</form>
			<div id="confirm-zk" class="hidden"></div>
			<?php
			break;

		case 'luxe':
		case 'zl':
			?>
			<form id="form-zl" onsubmit="handleFormSubmit(event, 'zl', 'ZL')" class="space-y-4">
				<div class="zgl-hp-field" aria-hidden="true">
					<label>Website <input type="text" name="zgl_website_url" tabindex="-1" autocomplete="off" /></label>
				</div>
				<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
					<div>
						<label class="block text-sm font-bold text-obsidian mb-1"><?php esc_html_e( 'Full Name *', 'zuri-theme' ); ?></label>
						<input type="text" name="Full Name" required placeholder="<?php esc_attr_e( 'e.g., Naledi Dlamini', 'zuri-theme' ); ?>" class="zgl-input w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm" />
					</div>
					<div>
						<label class="block text-sm font-bold text-obsidian mb-1"><?php esc_html_e( 'Phone / WhatsApp *', 'zuri-theme' ); ?></label>
						<input type="tel" name="Phone / WhatsApp" required placeholder="+27 82 XXX XXXX" class="zgl-input w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm" />
					</div>
				</div>
				<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
					<div>
						<label class="block text-sm font-bold text-obsidian mb-1"><?php esc_html_e( 'Email Address *', 'zuri-theme' ); ?></label>
						<input type="email" name="Email" required placeholder="you@example.com" class="zgl-input w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm" />
					</div>
					<div>
						<label class="block text-sm font-bold text-obsidian mb-1"><?php esc_html_e( 'Event Type *', 'zuri-theme' ); ?></label>
						<select name="Event Type" required class="zgl-input w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm bg-white">
							<option value=""><?php esc_html_e( 'Select event type...', 'zuri-theme' ); ?></option>
							<option><?php esc_html_e( 'Wedding', 'zuri-theme' ); ?></option>
							<option><?php esc_html_e( 'Corporate Gala / Conference', 'zuri-theme' ); ?></option>
							<option><?php esc_html_e( 'Private Celebration / Birthday', 'zuri-theme' ); ?></option>
							<option><?php esc_html_e( 'Bridal / Baby Shower', 'zuri-theme' ); ?></option>
							<option><?php esc_html_e( 'Other', 'zuri-theme' ); ?></option>
						</select>
					</div>
				</div>
				<div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
					<div>
						<label class="block text-sm font-bold text-obsidian mb-1"><?php esc_html_e( 'Target Event Date *', 'zuri-theme' ); ?></label>
						<input type="date" name="Target Event Date" required class="zgl-input w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm" />
					</div>
					<div>
						<label class="block text-sm font-bold text-obsidian mb-1"><?php esc_html_e( 'Venue / Location *', 'zuri-theme' ); ?></label>
						<input type="text" name="Venue / Location" required placeholder="<?php esc_attr_e( 'City or venue', 'zuri-theme' ); ?>" class="zgl-input w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm" />
					</div>
					<div>
						<label class="block text-sm font-bold text-obsidian mb-1"><?php esc_html_e( 'Estimated Guests *', 'zuri-theme' ); ?></label>
						<input type="number" name="Estimated Guests" min="1" required placeholder="e.g., 150" class="zgl-input w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm" />
					</div>
				</div>
				<div>
					<label class="block text-sm font-bold text-obsidian mb-2"><?php esc_html_e( 'Services Needed', 'zuri-theme' ); ?></label>
					<div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-sm text-gray-700">
						<label class="flex items-center gap-2"><input type="checkbox" name="Services[]" value="Full Planning" class="accent-gold w-4 h-4" /> <?php esc_html_e( 'Full Planning', 'zuri-theme' ); ?></label>
						<label class="flex items-center gap-2"><input type="checkbox" name="Services[]" value="Decor & Styling" class="accent-gold w-4 h-4" /> <?php esc_html_e( 'Decor & Styling', 'zuri-theme' ); ?></label>
						<label class="flex items-center gap-2"><input type="checkbox" name="Services[]" value="Catering Coordination" class="accent-gold w-4 h-4" /> <?php esc_html_e( 'Catering Coordination', 'zuri-theme' ); ?></label>
						<label class="flex items-center gap-2"><input type="checkbox" name="Services[]" value="Sound / MC" class="accent-gold w-4 h-4" /> <?php esc_html_e( 'Sound / MC', 'zuri-theme' ); ?></label>
						<label class="flex items-center gap-2 sm:col-span-2"><input type="checkbox" name="Services[]" value="Floral via Zuri Rose" class="accent-gold w-4 h-4" /> <?php esc_html_e( 'Bespoke Floral via Zuri Rose', 'zuri-theme' ); ?></label>
					</div>
				</div>
				<div>
					<label class="block text-sm font-bold text-obsidian mb-1"><?php esc_html_e( 'Estimated Budget Range *', 'zuri-theme' ); ?></label>
					<select name="Budget Range" required class="zgl-input w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm bg-white">
						<option value=""><?php esc_html_e( 'Select budget range...', 'zuri-theme' ); ?></option>
						<option><?php esc_html_e( 'Standard Package', 'zuri-theme' ); ?></option>
						<option><?php esc_html_e( 'Mid-Range Custom', 'zuri-theme' ); ?></option>
						<option><?php esc_html_e( 'Luxury Full-Service', 'zuri-theme' ); ?></option>
						<option><?php esc_html_e( 'Corporate / Bespoke Quote', 'zuri-theme' ); ?></option>
					</select>
				</div>
				<div>
					<label class="block text-sm font-bold text-obsidian mb-1"><?php esc_html_e( 'Vision & Event Details *', 'zuri-theme' ); ?></label>
					<textarea name="Vision & Details" required rows="3" placeholder="<?php esc_attr_e( 'Describe your theme, colors, and priorities...', 'zuri-theme' ); ?>" class="zgl-input w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm"></textarea>
				</div>
				<?php zuri_render_terms_checkbox(); ?>
				<button type="submit" class="w-full py-3 rounded-lg bg-gold hover:bg-gold-light text-obsidian font-bold text-sm transition-all shadow-md">
					<?php esc_html_e( 'Request Event Consultation', 'zuri-theme' ); ?> <i class="fa-solid fa-sparkles ml-1.5"></i>
				</button>
			</form>
			<div id="confirm-zl" class="hidden"></div>
			<?php
			break;

		case 'rose':
		case 'zr':
			?>
			<form id="form-zr" onsubmit="handleFormSubmit(event, 'zr', 'ZR')" class="space-y-4">
				<div class="zgl-hp-field" aria-hidden="true">
					<label>Website <input type="text" name="zgl_website_url" tabindex="-1" autocomplete="off" /></label>
				</div>
				<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
					<div>
						<label class="block text-sm font-bold text-obsidian mb-1"><?php esc_html_e( 'Full Name *', 'zuri-theme' ); ?></label>
						<input type="text" name="Full Name" required placeholder="<?php esc_attr_e( 'e.g., Naledi Dlamini', 'zuri-theme' ); ?>" class="zgl-input w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm" />
					</div>
					<div>
						<label class="block text-sm font-bold text-obsidian mb-1"><?php esc_html_e( 'Phone / WhatsApp *', 'zuri-theme' ); ?></label>
						<input type="tel" name="Phone / WhatsApp" required placeholder="+27 82 XXX XXXX" class="zgl-input w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm" />
					</div>
				</div>
				<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
					<div>
						<label class="block text-sm font-bold text-obsidian mb-1"><?php esc_html_e( 'Email Address *', 'zuri-theme' ); ?></label>
						<input type="email" name="Email" required placeholder="you@example.com" class="zgl-input w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm" />
					</div>
					<div>
						<label class="block text-sm font-bold text-obsidian mb-1"><?php esc_html_e( 'Occasion *', 'zuri-theme' ); ?></label>
						<select name="Occasion" required class="zgl-input w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm bg-white">
							<option value=""><?php esc_html_e( 'Select occasion...', 'zuri-theme' ); ?></option>
							<option><?php esc_html_e( 'Wedding', 'zuri-theme' ); ?></option>
							<option><?php esc_html_e( 'Birthday', 'zuri-theme' ); ?></option>
							<option><?php esc_html_e( 'Corporate', 'zuri-theme' ); ?></option>
							<option><?php esc_html_e( 'Sympathy', 'zuri-theme' ); ?></option>
							<option><?php esc_html_e( 'Anniversary', 'zuri-theme' ); ?></option>
							<option><?php esc_html_e( 'Other', 'zuri-theme' ); ?></option>
						</select>
					</div>
				</div>
				<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
					<div>
						<label class="block text-sm font-bold text-obsidian mb-1"><?php esc_html_e( 'Preferred Colors / Flowers', 'zuri-theme' ); ?></label>
						<input type="text" name="Preferred Colors/Flowers" placeholder="<?php esc_attr_e( 'e.g., White roses, gold accents', 'zuri-theme' ); ?>" class="zgl-input w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm" />
					</div>
					<div>
						<label class="block text-sm font-bold text-obsidian mb-1"><?php esc_html_e( 'Budget Range *', 'zuri-theme' ); ?></label>
						<select name="Budget Range" required class="zgl-input w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm bg-white">
							<option value=""><?php esc_html_e( 'Select budget...', 'zuri-theme' ); ?></option>
							<option><?php esc_html_e( 'Classic Bouquet', 'zuri-theme' ); ?></option>
							<option><?php esc_html_e( 'Signature Luxury Box', 'zuri-theme' ); ?></option>
							<option><?php esc_html_e( 'Event / Bulk Arrangement', 'zuri-theme' ); ?></option>
							<option><?php esc_html_e( 'Custom Quote', 'zuri-theme' ); ?></option>
						</select>
					</div>
				</div>
				<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
					<div>
						<label class="block text-sm font-bold text-obsidian mb-1"><?php esc_html_e( 'Delivery Date *', 'zuri-theme' ); ?></label>
						<input type="date" name="Delivery Date" required class="zgl-input w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm" />
					</div>
					<div>
						<label class="block text-sm font-bold text-obsidian mb-1"><?php esc_html_e( 'Delivery Address *', 'zuri-theme' ); ?></label>
						<input type="text" name="Delivery Address" required placeholder="<?php esc_attr_e( 'Street / Area / Venue', 'zuri-theme' ); ?>" class="zgl-input w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm" />
					</div>
				</div>
				<div>
					<label class="block text-sm font-bold text-obsidian mb-1"><?php esc_html_e( 'Arrangement Description *', 'zuri-theme' ); ?></label>
					<textarea name="Arrangement Description" required rows="3" placeholder="<?php esc_attr_e( 'Share style, card message, or reference ideas...', 'zuri-theme' ); ?>" class="zgl-input w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm"></textarea>
				</div>
				<?php zuri_render_terms_checkbox(); ?>
				<button type="submit" class="w-full py-3 rounded-lg bg-gold hover:bg-gold-light text-obsidian font-bold text-sm transition-all shadow-md">
					<?php esc_html_e( 'Submit Floral Order Request', 'zuri-theme' ); ?> <i class="fa-solid fa-spa ml-1.5"></i>
				</button>
			</form>
			<div id="confirm-zr" class="hidden"></div>
			<?php
			break;

		case 'zss':
			?>
			<form id="form-zss" onsubmit="handleFormSubmit(event, 'zss', 'ZSS')" class="space-y-4">
				<div class="zgl-hp-field" aria-hidden="true">
					<label>Website <input type="text" name="zgl_website_url" tabindex="-1" autocomplete="off" /></label>
				</div>
				<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
					<div>
						<label class="block text-sm font-bold text-obsidian mb-1"><?php esc_html_e( 'Full Name / Company *', 'zuri-theme' ); ?></label>
						<input type="text" name="Full Name / Company" required placeholder="<?php esc_attr_e( 'e.g., Sipho Nkosi or Acme (Pty) Ltd', 'zuri-theme' ); ?>" class="zgl-input w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm" />
					</div>
					<div>
						<label class="block text-sm font-bold text-obsidian mb-1"><?php esc_html_e( 'Phone / WhatsApp *', 'zuri-theme' ); ?></label>
						<input type="tel" name="Phone / WhatsApp" required placeholder="+27 82 XXX XXXX" class="zgl-input w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm" />
					</div>
				</div>
				<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
					<div>
						<label class="block text-sm font-bold text-obsidian mb-1"><?php esc_html_e( 'Email Address *', 'zuri-theme' ); ?></label>
						<input type="email" name="Email" required placeholder="you@example.com" class="zgl-input w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm" />
					</div>
					<div>
						<label class="block text-sm font-bold text-obsidian mb-1"><?php esc_html_e( 'Service Type *', 'zuri-theme' ); ?></label>
						<select name="Service Type" required class="zgl-input w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm bg-white">
							<option value=""><?php esc_html_e( 'Select service...', 'zuri-theme' ); ?></option>
							<option><?php esc_html_e( 'Airport Transfer', 'zuri-theme' ); ?></option>
							<option><?php esc_html_e( 'Corporate Commute', 'zuri-theme' ); ?></option>
							<option><?php esc_html_e( 'Private Group Charter', 'zuri-theme' ); ?></option>
							<option><?php esc_html_e( 'Event Shuttle', 'zuri-theme' ); ?></option>
						</select>
					</div>
				</div>
				<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
					<div>
						<label class="block text-sm font-bold text-obsidian mb-1"><?php esc_html_e( 'Pickup Location *', 'zuri-theme' ); ?></label>
						<input type="text" name="Pickup Location" required placeholder="<?php esc_attr_e( 'e.g., OR Tambo Airport or Sandton', 'zuri-theme' ); ?>" class="zgl-input w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm" />
					</div>
					<div>
						<label class="block text-sm font-bold text-obsidian mb-1"><?php esc_html_e( 'Drop-off Location *', 'zuri-theme' ); ?></label>
						<input type="text" name="Drop-off Location" required placeholder="<?php esc_attr_e( 'e.g., Rosebank Hotel or office address', 'zuri-theme' ); ?>" class="zgl-input w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm" />
					</div>
				</div>
				<div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
					<div>
						<label class="block text-sm font-bold text-obsidian mb-1"><?php esc_html_e( 'Date & Time *', 'zuri-theme' ); ?></label>
						<input type="datetime-local" name="Date & Time" required class="zgl-input w-full px-3 py-2.5 rounded-lg border border-gray-300 text-sm" />
					</div>
					<div>
						<label class="block text-sm font-bold text-obsidian mb-1"><?php esc_html_e( 'Passengers *', 'zuri-theme' ); ?></label>
						<input type="number" name="Passengers" min="1" required placeholder="e.g., 6" class="zgl-input w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm" />
					</div>
					<div>
						<label class="block text-sm font-bold text-obsidian mb-1"><?php esc_html_e( 'Trip Type *', 'zuri-theme' ); ?></label>
						<select name="Trip Type" required class="zgl-input w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm bg-white">
							<option><?php esc_html_e( 'One-Way', 'zuri-theme' ); ?></option>
							<option><?php esc_html_e( 'Return', 'zuri-theme' ); ?></option>
						</select>
					</div>
				</div>
				<div>
					<label class="block text-sm font-bold text-obsidian mb-1"><?php esc_html_e( 'Special Requests', 'zuri-theme' ); ?></label>
					<textarea name="Special Requests" rows="2" placeholder="<?php esc_attr_e( 'Flight number, luggage notes, or child seats...', 'zuri-theme' ); ?>" class="zgl-input w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm"></textarea>
				</div>
				<?php zuri_render_terms_checkbox(); ?>
				<button type="submit" class="w-full py-3 rounded-lg bg-gold hover:bg-gold-light text-obsidian font-bold text-sm transition-all shadow-md">
					<?php esc_html_e( 'Book ZSS Shuttle', 'zuri-theme' ); ?> <i class="fa-solid fa-van-shuttle ml-1.5"></i>
				</button>
			</form>
			<div id="confirm-zss" class="hidden"></div>
			<?php
			break;

		case 'contact':
		case 'ct':
			?>
			<form id="form-contact" onsubmit="handleFormSubmit(event, 'contact', 'CT')" class="space-y-4">
				<div class="zgl-hp-field" aria-hidden="true">
					<label>Website <input type="text" name="zgl_website_url" tabindex="-1" autocomplete="off" /></label>
				</div>
				<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
					<div>
						<label class="block text-sm font-bold text-obsidian mb-1"><?php esc_html_e( 'Full Name *', 'zuri-theme' ); ?></label>
						<input type="text" name="Full Name" required placeholder="<?php esc_attr_e( 'e.g., Thabo Khumalo', 'zuri-theme' ); ?>" class="zgl-input w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm" />
					</div>
					<div>
						<label class="block text-sm font-bold text-obsidian mb-1"><?php esc_html_e( 'Phone / WhatsApp *', 'zuri-theme' ); ?></label>
						<input type="tel" name="Phone / WhatsApp" required placeholder="+27 82 XXX XXXX" class="zgl-input w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm" />
					</div>
				</div>
				<div>
					<label class="block text-sm font-bold text-obsidian mb-1"><?php esc_html_e( 'Email Address *', 'zuri-theme' ); ?></label>
					<input type="email" name="Email" required placeholder="you@example.com" class="zgl-input w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm" />
				</div>
				<div>
					<label class="block text-sm font-bold text-obsidian mb-1"><?php esc_html_e( 'Subject *', 'zuri-theme' ); ?></label>
					<input type="text" name="Subject" required placeholder="<?php esc_attr_e( 'How can we help you?', 'zuri-theme' ); ?>" class="zgl-input w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm" />
				</div>
				<div>
					<label class="block text-sm font-bold text-obsidian mb-1"><?php esc_html_e( 'Message *', 'zuri-theme' ); ?></label>
					<textarea name="Message" required rows="4" placeholder="<?php esc_attr_e( 'Write your message here...', 'zuri-theme' ); ?>" class="zgl-input w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm"></textarea>
				</div>
				<?php zuri_render_terms_checkbox(); ?>
				<button type="submit" class="w-full py-3 rounded-lg bg-gold hover:bg-gold-light text-obsidian font-bold text-sm transition-all shadow-md">
					<?php esc_html_e( 'Send Message', 'zuri-theme' ); ?> <i class="fa-solid fa-paper-plane ml-1.5"></i>
				</button>
			</form>
			<div id="confirm-contact" class="hidden"></div>
			<?php
			break;

		case 'home':
		case 'gh':
		default:
			?>
			<form id="form-home" onsubmit="handleFormSubmit(event, 'home', 'GH')" class="space-y-5">
				<div class="zgl-hp-field" aria-hidden="true">
					<label>Website <input type="text" name="zgl_website_url" tabindex="-1" autocomplete="off" /></label>
				</div>
				<div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
					<div>
						<label class="block text-sm font-bold text-obsidian mb-1.5"><?php esc_html_e( 'Full Name *', 'zuri-theme' ); ?></label>
						<input type="text" name="Full Name" required placeholder="<?php esc_attr_e( 'e.g., Thandiwe Banda', 'zuri-theme' ); ?>" class="zgl-input w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm" />
					</div>
					<div>
						<label class="block text-sm font-bold text-obsidian mb-1.5"><?php esc_html_e( 'Phone / WhatsApp *', 'zuri-theme' ); ?></label>
						<input type="tel" name="Phone / WhatsApp" required placeholder="+27 82 XXX XXXX" class="zgl-input w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm" />
					</div>
				</div>
				<div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
					<div>
						<label class="block text-sm font-bold text-obsidian mb-1.5"><?php esc_html_e( 'Email Address *', 'zuri-theme' ); ?></label>
						<input type="email" name="Email" required placeholder="you@example.com" class="zgl-input w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm" />
					</div>
					<div>
						<label class="block text-sm font-bold text-obsidian mb-1.5"><?php esc_html_e( 'Division of Interest *', 'zuri-theme' ); ?></label>
						<select name="Division" required class="zgl-input w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm bg-white">
							<option value=""><?php esc_html_e( 'Select a division...', 'zuri-theme' ); ?></option>
							<option><?php esc_html_e( 'Zuri Kids (School Transport)', 'zuri-theme' ); ?></option>
							<option><?php esc_html_e( 'Zuri Luxe (Events Coordination)', 'zuri-theme' ); ?></option>
							<option><?php esc_html_e( 'Zuri Rose (Bespoke Florals)', 'zuri-theme' ); ?></option>
							<option><?php esc_html_e( 'ZSS (Shuttle Services)', 'zuri-theme' ); ?></option>
							<option><?php esc_html_e( 'General / Corporate Partnership', 'zuri-theme' ); ?></option>
						</select>
					</div>
				</div>
				<div>
					<label class="block text-sm font-bold text-obsidian mb-1.5"><?php esc_html_e( 'How can we help? *', 'zuri-theme' ); ?></label>
					<textarea name="Message" required rows="3" placeholder="<?php esc_attr_e( 'Tell us a bit about your request...', 'zuri-theme' ); ?>" class="zgl-input w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm"></textarea>
				</div>
				<?php zuri_render_terms_checkbox(); ?>
				<button type="submit" class="w-full sm:w-auto px-8 py-3 rounded-lg bg-gold hover:bg-gold-light text-obsidian font-bold text-sm transition-all shadow-md">
					<?php esc_html_e( 'Send Inquiry', 'zuri-theme' ); ?> <i class="fa-solid fa-paper-plane ml-2"></i>
				</button>
			</form>
			<div id="confirm-home" class="hidden"></div>
			<?php
			break;
	}

	return ob_get_clean();
}

/**
 * Shortcode handler for [zgl_form type="home|kids|luxe|rose|zss|contact"].
 *
 * @param array $atts Shortcode attributes.
 * @return string
 */
function zuri_form_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'type' => 'home',
		),
		$atts,
		'zgl_form'
	);

	return zuri_render_form( $atts['type'] );
}
add_shortcode( 'zgl_form', 'zuri_form_shortcode' );
add_shortcode( 'zlg_form', 'zuri_form_shortcode' );
