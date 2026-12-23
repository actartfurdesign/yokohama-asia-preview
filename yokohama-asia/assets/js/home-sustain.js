(() => {
	'use strict';

	const root = document.querySelector('[data-home-sustain]');
	if (!root) return;

	const preview = root.querySelector('[data-home-sustain-preview]');
	const items = [...root.querySelectorAll('[data-home-sustain-item]')];
	if (!preview || !items.length) return;

	let swapTimer = 0;

	const activate = (item) => {
		const src = item.getAttribute('data-image') || '';
		items.forEach((el) => {
			const on = el === item;
			el.classList.toggle('is-active', on);
			if (on) el.setAttribute('aria-current', 'true');
			else el.removeAttribute('aria-current');
		});

		if (!src || preview.getAttribute('src') === src) return;

		window.clearTimeout(swapTimer);
		preview.classList.add('is-swap');
		swapTimer = window.setTimeout(() => {
			preview.setAttribute('src', src);
			preview.classList.remove('is-swap');
		}, 220);
	};

	items.forEach((item) => {
		item.addEventListener('mouseenter', () => {
			if (window.matchMedia('(max-width: 767px)').matches) return;
			activate(item);
		});
		item.addEventListener('focus', () => activate(item));
	});
})();
