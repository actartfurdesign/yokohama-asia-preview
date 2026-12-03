(() => {
	'use strict';

	const root = document.querySelector('[data-search-results]');
	if (!root) return;

	const params = new URLSearchParams(window.location.search);
	const sizeParam =
		params.get('size') ||
		[params.get('width'), params.get('ratio') && `/${params.get('ratio')}`, params.get('diameter') && `R${params.get('diameter')}`]
			.filter(Boolean)
			.join('') ||
		'225/45R17';
	const STORAGE_KEY = 'yaCompareIds';
	const site = window.yokohamaSite || { market: 'th', contentLang: 'th' };
	const market = site.market || 'th';
	const contentLang = site.contentLang || 'th';

	const scoreLabels = [
		{ key: 'handling', label: 'Handling' },
		{ key: 'silence', label: 'Silence' },
		{ key: 'comfort', label: 'Comfort' },
		{ key: 'dry', label: 'Dry' },
		{ key: 'wet', label: 'Wet' },
		{ key: 'wear', label: 'Wear' },
		{ key: 'fuel', label: 'Fuel Saving' },
	];

	const localizeProduct = (item) => {
		const copy = (item.i18n && (item.i18n[contentLang] || item.i18n.en || item.i18n.th)) || {};
		return {
			...item,
			headline: copy.headline || item.headline || item.tagline || '',
			description: copy.description || item.description || '',
			model: item.model || (item.name || '').replace(item.family || '', '').trim() || item.pattern || '',
			pattern: item.pattern || item.model || '',
			scores: item.scores || {},
			sizes: item.sizes || (item.size ? [item.size] : []),
			name: item.name || `${item.family || ''} ${item.model || ''}`.trim(),
		};
	};

	const catalogSource =
		(window.yokohamaLineup && window.yokohamaLineup.length && window.yokohamaLineup) ||
		window.yokohamaProducts ||
		[];

	const products = catalogSource
		.filter((item) => !item.markets || !item.markets.length || item.markets.includes(market))
		.map(localizeProduct);

	const filtersState = {
		season: new Set(),
		vehicle: new Set(),
		family: new Set(),
		usage: new Set(),
	};

	const readCompareIds = () => {
		try {
			const raw = sessionStorage.getItem(STORAGE_KEY) || localStorage.getItem(STORAGE_KEY) || '[]';
			const ids = JSON.parse(raw);
			return Array.isArray(ids) ? ids.filter(Boolean).slice(0, 3) : [];
		} catch (error) {
			return [];
		}
	};

	const writeCompareIds = (ids) => {
		const next = [...new Set(ids)].slice(0, 3);
		sessionStorage.setItem(STORAGE_KEY, JSON.stringify(next));
		localStorage.setItem(STORAGE_KEY, JSON.stringify(next));
		return next;
	};

	const compareIds = new Set(readCompareIds());

	const titleEl = root.querySelector('[data-results-title]');
	const countEl = root.querySelector('[data-results-count]');
	const gridEl = root.querySelector('[data-results-grid]');
	const emptyEl = root.querySelector('[data-results-empty]');
	const compareBar = document.querySelector('[data-compare-bar]');
	const compareCount = document.querySelector('[data-compare-count]');
	const compareList = document.querySelector('[data-compare-list]');
	const compareLink = document.querySelector('[data-compare-go]');
	const conditionEls = root.querySelectorAll('[data-condition]');

	const editHref = root.getAttribute('data-edit-url') || 'preview-home';
	const compareHref = root.getAttribute('data-compare-url') || 'preview-compare';

	const normalizeSize = (value) => String(value || '').replace(/\s+/g, '').toUpperCase();

	const productSizes = (item) => {
		if (Array.isArray(item.sizes) && item.sizes.length) return item.sizes.map(normalizeSize);
		if (item.size) return [normalizeSize(item.size)];
		return [];
	};

	const matchedBySize = () => {
		const target = normalizeSize(sizeParam);
		const exact = products.filter((item) => productSizes(item).includes(target));
		return exact.length ? exact : products;
	};

	const applyFilters = (list) =>
		list.filter((item) => {
			if (filtersState.season.size && !filtersState.season.has(item.season || 'Summer')) return false;
			if (filtersState.vehicle.size && !filtersState.vehicle.has(item.vehicle)) return false;
			if (filtersState.family.size && !filtersState.family.has(item.family)) return false;
			if (filtersState.usage.size && !filtersState.usage.has(item.usage)) return false;
			return true;
		});

	const renderConditions = () => {
		const brand = params.get('brand');
		const model = params.get('model');
		const variant = params.get('variant');
		const year = params.get('year');
		const mode = params.get('mode') || (brand ? 'car' : 'size');

		conditionEls.forEach((el) => {
			const key = el.getAttribute('data-condition');
			let value = '';
			if (key === 'size') value = sizeParam;
			if (key === 'mode') value = mode === 'car' ? 'ตามรุ่นรถ' : 'ตามขนาดยาง';
			if (key === 'vehicle' && brand) value = [brand, model, variant, year].filter(Boolean).join(' · ');
			el.textContent = value;
			el.hidden = !value;
			const wrap = el.closest('[data-condition-wrap]');
			if (wrap) wrap.hidden = !value;
		});

		if (titleEl) {
			titleEl.innerHTML =
				mode === 'car' && brand
					? `ยางที่เหมาะกับรถของคุณ <span>${[brand, model].filter(Boolean).join(' ')}</span>`
					: `ยางที่เหมาะกับขนาด <span>${sizeParam}</span>`;
		}
	};

	const renderScores = (scores = {}) =>
		scoreLabels
			.map(({ key, label }) => {
				const value = Math.max(0, Math.min(5, Number(scores[key]) || 0));
				const segments = Array.from({ length: 5 }, (_, index) => {
					const filled = index < value ? ' is-filled' : '';
					return `<span class="lineup-card__seg${filled}"></span>`;
				}).join('');
				return `
					<li class="lineup-card__score">
						<span class="lineup-card__score-label">${label}</span>
						<span class="lineup-card__score-bar" aria-label="${label}: ${value} / 5">${segments}</span>
					</li>`;
			})
			.join('');

	const renderCards = () => {
		const filtered = applyFilters(matchedBySize());
		if (countEl) {
			countEl.textContent = `พบ ${filtered.length} รายการ`;
		}
		if (!gridEl) return;

		if (!filtered.length) {
			gridEl.innerHTML = '';
			if (emptyEl) emptyEl.hidden = false;
			return;
		}
		if (emptyEl) emptyEl.hidden = true;

		gridEl.innerHTML = filtered
			.map((item) => {
				const compared = compareIds.has(item.id) ? 'checked' : '';
				return `
				<article class="lineup-card">
					<label class="lineup-card__compare">
						<input type="checkbox" data-compare-toggle value="${item.id}" ${compared}>
						<span>Compare</span>
					</label>
					<a class="lineup-card__media" href="${(window.yokohamaProductHref && window.yokohamaProductHref(item.id)) || item.url || '#'}">
						<img src="${item.image}" alt="${item.family} ${item.model}" width="640" height="420" loading="lazy" decoding="async">
					</a>
					<div class="lineup-card__banner">
						<div class="lineup-card__brand">
							<span class="lineup-card__family">${item.family}</span>
							<span class="lineup-card__model">${item.model}</span>
						</div>
						<div class="lineup-card__pattern">Pattern No. ${item.pattern}</div>
					</div>
					<div class="lineup-card__body">
						<h3 class="lineup-card__headline">${item.headline}</h3>
						<p class="lineup-card__text">${item.description}</p>
						<p class="lineup-card__meta">${item.vehicle} · ${item.usage}${sizeParam ? ` · ${sizeParam}` : ''}</p>
					</div>
					<ul class="lineup-card__scores">
						${renderScores(item.scores)}
					</ul>
					<div class="lineup-card__actions">
						<a class="btn btn--outline-red" href="${(window.yokohamaProductHref && window.yokohamaProductHref(item.id)) || item.url || '#'}">ดูรายละเอียด</a>
					</div>
				</article>`;
			})
			.join('');
	};

	const persistCompare = () => {
		writeCompareIds([...compareIds]);
	};

	const renderCompareBar = () => {
		if (!compareBar) return;
		const items = products.filter((p) => compareIds.has(p.id));
		persistCompare();
		compareBar.classList.toggle('is-visible', items.length > 0);
		compareBar.hidden = items.length === 0;
		if (compareCount) compareCount.textContent = String(items.length);
		if (compareList) {
			compareList.innerHTML = items
				.map(
					(item) =>
						`<li><button type="button" data-compare-remove="${item.id}" aria-label="ลบ ${item.name}">${item.name} ×</button></li>`
				)
				.join('');
		}
		if (compareLink) {
			const ids = items.map((item) => item.id).join(',');
			compareLink.href = ids ? `${compareHref}?ids=${encodeURIComponent(ids)}` : compareHref;
			compareLink.classList.toggle('is-disabled', items.length < 2);
			compareLink.setAttribute('aria-disabled', items.length < 2 ? 'true' : 'false');
		}
	};

	const syncFilterChecks = () => {
		root.querySelectorAll('[data-filter]').forEach((input) => {
			const group = input.getAttribute('data-filter');
			const value = input.value;
			input.checked = filtersState[group]?.has(value) || false;
		});
	};

	root.addEventListener('change', (event) => {
		const input = event.target.closest('[data-filter]');
		if (input) {
			const group = input.getAttribute('data-filter');
			const value = input.value;
			if (!filtersState[group]) return;
			if (input.checked) filtersState[group].add(value);
			else filtersState[group].delete(value);
			renderCards();
			return;
		}

		const compare = event.target.closest('[data-compare-toggle]');
		if (compare) {
			if (compare.checked) {
				if (compareIds.size >= 3) {
					compare.checked = false;
					return;
				}
				compareIds.add(compare.value);
			} else {
				compareIds.delete(compare.value);
			}
			renderCards();
			renderCompareBar();
		}
	});

	compareLink?.addEventListener('click', (event) => {
		if (compareIds.size < 2) {
			event.preventDefault();
		}
	});

	root.querySelectorAll('[data-clear-filters]').forEach((btn) => {
		btn.addEventListener('click', () => {
			Object.keys(filtersState).forEach((key) => filtersState[key].clear());
			syncFilterChecks();
			renderCards();
		});
	});

	compareBar?.addEventListener('click', (event) => {
		const remove = event.target.closest('[data-compare-remove]');
		if (remove) {
			compareIds.delete(remove.getAttribute('data-compare-remove'));
			renderCards();
			renderCompareBar();
			return;
		}
		if (event.target.closest('[data-compare-clear]')) {
			compareIds.clear();
			renderCards();
			renderCompareBar();
		}
	});

	document.querySelector('[data-edit-selection]')?.addEventListener('click', (event) => {
		const mode = params.get('mode') === 'car' ? 'car' : 'size';
		const target = editHref.includes('preview-home') ? `${editHref.split('#')[0]}#tyre-search` : editHref;
		event.currentTarget.setAttribute('href', target);
		sessionStorage.setItem('yaOpenTyreSearch', mode);
	});

	document.querySelector('[data-header]')?.classList.add('is-solid');

	renderConditions();
	renderCards();
	renderCompareBar();
})();
