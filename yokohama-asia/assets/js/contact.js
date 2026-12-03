(() => {
	'use strict';

	const root = document.querySelector('[data-contact-page]');
	if (!root) return;

	const site = window.yokohamaSite || { contentLang: 'th' };
	const contentLang = site.contentLang || 'th';
	const pack = (window.yokohamaContent && window.yokohamaContent.hubs && window.yokohamaContent.hubs.contact) || null;
	if (!pack) return;

	const copy = (pack.page && (pack.page[contentLang] || pack.page.en || pack.page.th)) || {};
	const dealersUrl =
		(window.yokohamaAsia && window.yokohamaAsia.dealersUrl) ||
		root.getAttribute('data-dealers-url') ||
		'preview-dealers';

	const heroMedia = root.querySelector('[data-content-hero-media]');
	if (heroMedia && pack.heroImage) {
		heroMedia.style.backgroundImage = `url("${pack.heroImage}")`;
	}

	root.querySelectorAll('[data-i18n]').forEach((el) => {
		const key = el.getAttribute('data-i18n');
		if (key && typeof copy[key] === 'string') el.textContent = copy[key];
	});

	const dealerLink = root.querySelector('[data-contact-dealer-link]');
	if (dealerLink) dealerLink.setAttribute('href', dealersUrl);

	const form = root.querySelector('[data-contact-form]');
	const success = root.querySelector('[data-contact-success]');
	const error = root.querySelector('[data-contact-error]');

	form?.addEventListener('submit', (event) => {
		event.preventDefault();
		const data = new FormData(form);
		const name = String(data.get('name') || '').trim();
		const email = String(data.get('email') || '').trim();
		const message = String(data.get('message') || '').trim();

		if (success) success.hidden = true;
		if (error) error.hidden = true;

		if (!name || !email || !message) {
			if (error) {
				error.textContent = copy.error || '';
				error.hidden = false;
			}
			return;
		}

		form.reset();
		if (success) {
			success.textContent = copy.success || '';
			success.hidden = false;
		}
	});

	document.title = `${copy.title || 'Contact'} — Yokohama Asia`;
})();
