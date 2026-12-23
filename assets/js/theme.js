/**
 * Zuri-Theme frontend interactions: mobile navigation drawer & AJAX booking forms.
 */

/**
 * Toggle mobile hamburger menu visibility.
 */
function toggleMobileMenu() {
	const mobileMenu = document.getElementById('mobile-menu');
	const mobileIcon = document.getElementById('mobile-menu-icon');
	const mobileBtn = document.getElementById('mobile-menu-btn');
	if (!mobileMenu || !mobileIcon) {
		return;
	}

	const isHidden = mobileMenu.classList.toggle('hidden');
	if (isHidden) {
		mobileIcon.classList.remove('fa-xmark');
		mobileIcon.classList.add('fa-bars');
	} else {
		mobileIcon.classList.remove('fa-bars');
		mobileIcon.classList.add('fa-xmark');
	}

	if (mobileBtn) {
		mobileBtn.setAttribute('aria-expanded', isHidden ? 'false' : 'true');
	}
}

// Close mobile menu with Escape key & toggle Back-to-Top button on scroll.
document.addEventListener('keydown', (event) => {
	if (event.key === 'Escape') {
		const mobileMenu = document.getElementById('mobile-menu');
		if (mobileMenu && !mobileMenu.classList.contains('hidden')) {
			toggleMobileMenu();
		}
	}
});

window.addEventListener('scroll', () => {
	const backToTop = document.getElementById('zuri-back-to-top');
	if (!backToTop) {
		return;
	}
	if (window.scrollY > 400) {
		backToTop.classList.remove('hidden');
	} else {
		backToTop.classList.add('hidden');
	}
}, { passive: true });

/**
 * Escape HTML entities to prevent XSS when inserting user-submitted text.
 *
 * @param {string} str
 * @returns {string}
 */
function zglEscapeHtml(str) {
	return String(str)
		.replace(/&/g, '&amp;')
		.replace(/</g, '&lt;')
		.replace(/>/g, '&gt;')
		.replace(/"/g, '&quot;')
		.replace(/'/g, '&#39;');
}

/**
 * Render the Gold/Black confirmation card inside the form container.
 *
 * @param {string} key
 * @param {string} refCode
 * @param {Object.<string, string>} summaryMap
 */
function renderZglConfirmation(key, refCode, summaryMap) {
	const form = document.getElementById('form-' + key);
	const confirmBox = document.getElementById('confirm-' + key);
	if (!form || !confirmBox) {
		return;
	}

	let summaryHtml = '';
	Object.entries(summaryMap).forEach(([label, val]) => {
		summaryHtml += `
			<div class="flex flex-col sm:flex-row sm:justify-between py-2 border-b border-white/10 text-sm">
				<span class="text-gold-light font-semibold">${zglEscapeHtml(label)}</span>
				<span class="text-gray-200 sm:text-right max-w-xs break-words">${zglEscapeHtml(val)}</span>
			</div>
		`;
	});

	confirmBox.innerHTML = `
		<div class="bg-obsidian text-white rounded-xl p-6 sm:p-8 border border-gold/60 shadow-2xl space-y-5">
			<div class="flex items-center gap-4">
				<div class="w-12 h-12 rounded-full bg-gold flex items-center justify-center text-obsidian shrink-0">
					<i class="fa-solid fa-check text-xl"></i>
				</div>
				<div>
					<p class="text-gold-light text-xs font-bold uppercase tracking-widest">Request Received</p>
					<h4 class="font-display text-2xl sm:text-3xl font-bold leading-tight">Booking Confirmed</h4>
				</div>
			</div>

			<div class="inline-block px-4 py-2 rounded-lg bg-obsidian-light border border-gold/50">
				<span class="text-xs text-gray-400 block uppercase tracking-wider">Reference Number</span>
				<span class="text-xl font-bold text-gold-light tracking-wider">${zglEscapeHtml(refCode)}</span>
			</div>

			<p class="text-sm text-gray-300">Thank you for choosing ZGL Holdings. Our team has logged your request and will contact you shortly.</p>

			<div class="bg-obsidian-light/80 rounded-lg p-4 border border-white/10">
				<p class="text-xs uppercase tracking-widest text-gray-400 mb-2">Submission Summary</p>
				${summaryHtml}
			</div>

			<button type="button" onclick="resetForm('${zglEscapeHtml(key)}')" class="px-6 py-2.5 rounded-lg bg-gold hover:bg-gold-light text-obsidian font-bold text-sm transition-colors">
				<i class="fa-solid fa-rotate-left mr-1.5"></i> Submit Another Request
			</button>
		</div>
	`;

	form.classList.add('hidden');
	confirmBox.classList.remove('hidden');
	confirmBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

/**
 * Show an inline error banner above the submit button if the request fails.
 *
 * @param {HTMLFormElement} form
 * @param {string} message
 */
function showZglFormError(form, message) {
	let errorEl = form.querySelector('.zgl-form-error');
	if (!errorEl) {
		errorEl = document.createElement('div');
		errorEl.className = 'zgl-form-error p-3.5 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm font-medium';
		form.insertBefore(errorEl, form.querySelector('button[type="submit"]'));
	}
	errorEl.textContent = message;
}

/**
 * Handle booking/inquiry form submission via WordPress AJAX.
 *
 * @param {Event} event
 * @param {string} key - Form identifier suffix ('home', 'zk', 'zl', 'zr', 'zss', 'contact')
 * @param {string} prefix - Reference code prefix (e.g., 'GH', 'ZK', 'ZL', 'ZR', 'ZSS', 'CT')
 */
async function handleFormSubmit(event, key, prefix) {
	event.preventDefault();

	const form = document.getElementById('form-' + key);
	if (!form) {
		return;
	}

	const existingError = form.querySelector('.zgl-form-error');
	if (existingError) {
		existingError.remove();
	}

	const submitBtn = form.querySelector('button[type="submit"]');
	const originalBtnHtml = submitBtn ? submitBtn.innerHTML : '';

	if (submitBtn) {
		submitBtn.disabled = true;
		submitBtn.classList.add('opacity-75', 'cursor-not-allowed');
		submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-2"></i> Submitting...';
	}

	const formData = new FormData(form);
	formData.append('action', 'zgl_submit_form');
	formData.append('zgl_key', key);
	formData.append('zgl_prefix', prefix);

	if (typeof zuriTheme !== 'undefined' && zuriTheme.nonce) {
		formData.append('nonce', zuriTheme.nonce);
	}

	try {
		if (typeof zuriTheme === 'undefined' || !zuriTheme.ajaxUrl) {
			throw new Error('AJAX endpoint unavailable.');
		}

		const response = await fetch(zuriTheme.ajaxUrl, {
			method: 'POST',
			credentials: 'same-origin',
			body: formData
		});

		const result = await response.json();

		if (!response.ok || !result || !result.success) {
			const msg = (result && result.data && result.data.message)
				? result.data.message
				: 'Sorry, we could not submit your request. Please try again or contact us on WhatsApp.';
			showZglFormError(form, msg);
			return;
		}

		renderZglConfirmation(key, result.data.refCode, result.data.summary);
	} catch (err) {
		console.error('Form submission error:', err);
		showZglFormError(form, 'A connection error occurred while sending your request. Please check your internet connection and try again.');
	} finally {
		if (submitBtn) {
			submitBtn.disabled = false;
			submitBtn.classList.remove('opacity-75', 'cursor-not-allowed');
			submitBtn.innerHTML = originalBtnHtml;
		}
	}
}

/**
 * Reset a form back to its initial state after confirmation.
 *
 * @param {string} key
 */
function resetForm(key) {
	const form = document.getElementById('form-' + key);
	const confirmBox = document.getElementById('confirm-' + key);
	if (form && confirmBox) {
		form.reset();
		confirmBox.classList.add('hidden');
		form.classList.remove('hidden');
	}
}
