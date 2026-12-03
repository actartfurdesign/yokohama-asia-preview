(() => {
	'use strict';

	const root = document.querySelector('[data-lineup]');
	if (!root) return;

	const PAGE_SIZE = 9;
	const scoreLabels = [
		{ key: 'handling', label: 'Handling' },
		{ key: 'silence', label: 'Silence' },
		{ key: 'comfort', label: 'Comfort' },
		{ key: 'dry', label: 'Dry' },
		{ key: 'wet', label: 'Wet' },
		{ key: 'wear', label: 'Wear' },
		{ key: 'fuel', label: 'Fuel Saving' },
	];
	const STORAGE_KEY = 'yaCompareIds';
	const site = window.yokohamaSite || { market: 'th', contentLang: 'th', label: 'Thailand' };
	const market = site.market || 'th';
	const contentLang = site.contentLang || 'th';
	const catalog = window.yokohamaLineup || [];
	const lockedFamily = (root.getAttribute('data-lineup-family') || '').trim();
	const localizeProduct = (item) => {
		const copy = (item.i18n && (item.i18n[contentLang] || item.i18n.en || item.i18n.th)) || {};
		return {
			...item,
			headline: copy.headline || item.headline,
			description: copy.description || item.description,
		};
	};
	const allProducts = catalog
		.filter((item) => !item.markets || !item.markets.length || item.markets.includes(market))
		.map(localizeProduct);
	const products = lockedFamily
		? allProducts.filter((item) => item.family === lockedFamily)
		: allProducts;
	const dealersUrl = root.getAttribute('data-dealers-url') || 'preview-dealers';
	const compareUrl = root.getAttribute('data-compare-url') || 'preview-compare';
	const marketEl = root.querySelector('[data-lineup-market]');

	const params = new URLSearchParams(window.location.search);
	const parseList = (key) =>
		(params.get(key) || '')
			.split(',')
			.map((item) => item.trim())
			.filter(Boolean);

	const category = params.get('category');
	const urlFamily = parseList('family').concat(
		category && category !== 'all' ? [category] : []
	);

	const state = {
		page: Math.max(1, Number(params.get('page') || 1) || 1),
		vehicle: new Set(parseList('vehicle')),
		family: new Set(lockedFamily ? [lockedFamily] : urlFamily),
		usage: new Set(parseList('usage')),
		size: new Set(parseList('size')),
		carModel: new Set(parseList('carModel')),
	};

	const readCompareIds = () => {
		try {
			const raw = sessionStorage.getItem(STORAGE_KEY) || localStorage.getItem(STORAGE_KEY) || '[]';
			const parsed = JSON.parse(raw);
			return Array.isArray(parsed) ? parsed.map(String) : [];
		} catch (error) {
			return [];
		}
	};

	const writeCompareIds = (ids) => {
		const next = ids.slice(0, 3);
		sessionStorage.setItem(STORAGE_KEY, JSON.stringify(next));
		localStorage.setItem(STORAGE_KEY, JSON.stringify(next));
	};

	const compareIds = new Set(readCompareIds());

	const gridEl = root.querySelector('[data-lineup-grid]');
	const pagerEl = root.querySelector('[data-lineup-pager]');
	const countEl = root.querySelector('[data-lineup-count]');
	const titleEl = root.querySelector('[data-lineup-title]');
	const filtersRoot = root.querySelector('[data-lineup-filters]');
	const activeEl = root.querySelector('[data-lineup-active]');
	const compareBar = document.querySelector('[data-compare-bar]');
	const compareCount = document.querySelector('[data-compare-count]');
	const compareList = document.querySelector('[data-compare-list]');
	const compareLink = document.querySelector('[data-compare-go]');

	const uniqueSorted = (values) =>
		[...new Set(values.filter(Boolean))].sort((a, b) =>
			String(a).localeCompare(String(b), 'en', { numeric: true })
		);

	const options = {
		vehicle: uniqueSorted(products.map((p) => p.vehicle)),
		family: uniqueSorted(allProducts.map((p) => p.family)),
		usage: uniqueSorted(products.map((p) => p.usage)),
		size: uniqueSorted(products.flatMap((p) => p.sizes || [])),
		carModel: uniqueSorted(products.flatMap((p) => p.carModels || [])),
	};

	const filterGroups = [
		{ key: 'vehicle', label: 'Vehicle Type', values: options.vehicle },
		...(!lockedFamily ? [{ key: 'family', label: 'Tyre Family', values: options.family }] : []),
		{ key: 'usage', label: 'Usage', values: options.usage },
		{ key: 'size', label: 'Size', values: options.size },
		{ key: 'carModel', label: 'Car Model', values: options.carModel },
	];

	const activeFilters = () =>
		filterGroups.flatMap((group) =>
			[...state[group.key]]
				.filter((value) => !(group.key === 'family' && lockedFamily))
				.map((value) => ({ key: group.key, label: group.label, value }))
		);

	const filtered = () =>
		products.filter((item) => {
			if (state.vehicle.size && !state.vehicle.has(item.vehicle)) return false;
			if (!lockedFamily && state.family.size && !state.family.has(item.family)) return false;
			if (state.usage.size && !state.usage.has(item.usage)) return false;
			if (state.size.size && !(item.sizes || []).some((size) => state.size.has(size))) return false;
			if (state.carModel.size && !(item.carModels || []).some((model) => state.carModel.has(model))) {
				return false;
			}
			return true;
		});

	const renderFilters = () => {
		if (!filtersRoot) return;
		filtersRoot.innerHTML = `
			<div class="lineup-filters__head">
				<h2>Filters</h2>
				<button type="button" class="linkish" data-clear-filters>Clear All</button>
			</div>
			${filterGroups
				.map(
					(group) => `
				<details class="lineup-filter-group" open>
					<summary>${group.label}</summary>
					<div class="lineup-filter-group__list">
						${group.values
							.map((value) => {
								const checked = state[group.key].has(value) ? 'checked' : '';
								return `<label><input type="checkbox" data-filter="${group.key}" value="${value}" ${checked}> <span>${value}</span></label>`;
							})
							.join('')}
					</div>
				</details>`
				)
				.join('')}
		`;
	};

	const renderActive = () => {
		if (!activeEl) return;
		const chips = activeFilters().map(
			(item) =>
				`<button type="button" class="lineup-chip" data-remove-filter="${item.key}" data-remove-value="${item.value}">${item.label}: ${item.value} <span aria-hidden="true">×</span></button>`
		);
		activeEl.hidden = chips.length === 0;
		activeEl.innerHTML = chips.join('');
	};

	const renderCompareBar = () => {
		if (!compareBar) return;
		const items = allProducts.filter((item) => compareIds.has(item.id));
		compareBar.classList.toggle('is-visible', items.length > 0);
		compareBar.hidden = items.length === 0;
		if (compareCount) compareCount.textContent = String(items.length);
		if (compareList) {
			compareList.innerHTML = items
				.map(
					(item) =>
						`<li><button type="button" data-compare-remove="${item.id}" aria-label="ลบ ${item.family} ${item.model}">${item.family} ${item.model} ×</button></li>`
				)
				.join('');
		}
		if (compareLink) {
			const ids = [...compareIds].join(',');
			compareLink.href = ids ? `${compareUrl}?ids=${encodeURIComponent(ids)}` : compareUrl;
			compareLink.classList.toggle('is-disabled', items.length < 2);
			compareLink.setAttribute('aria-disabled', items.length < 2 ? 'true' : 'false');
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

	const renderCards = (list) => {
		if (!gridEl) return;
		if (!list.length) {
			gridEl.innerHTML = `<p class="lineup-empty">ไม่พบสินค้าที่ตรงกับตัวกรอง ลองล้างหรือปรับตัวกรองแล้วค้นหาอีกครั้ง</p>`;
			return;
		}

		gridEl.innerHTML = list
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
						<p class="lineup-card__meta">${item.vehicle} · ${item.usage}</p>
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

	const renderPager = (totalPages) => {
		if (!pagerEl) return;
		if (totalPages <= 1) {
			pagerEl.innerHTML = '';
			pagerEl.hidden = true;
			return;
		}
		pagerEl.hidden = false;
		const pages = Array.from({ length: totalPages }, (_, index) => index + 1);
		pagerEl.innerHTML = `
			<button type="button" class="lineup-pager__btn" data-page-prev ${state.page <= 1 ? 'disabled' : ''} aria-label="หน้าก่อนหน้า">‹</button>
			${pages
				.map(
					(page) =>
						`<button type="button" class="lineup-pager__page${page === state.page ? ' is-active' : ''}" data-page="${page}">${page}</button>`
				)
				.join('')}
			<button type="button" class="lineup-pager__btn" data-page-next ${state.page >= totalPages ? 'disabled' : ''} aria-label="หน้าถัดไป">›</button>
		`;
	};

	const syncUrl = () => {
		const next = new URL(window.location.href);
		['vehicle', 'family', 'usage', 'size', 'carModel'].forEach((key) => {
			if (key === 'family' && lockedFamily) {
				next.searchParams.delete(key);
				return;
			}
			const values = [...state[key]];
			if (values.length) next.searchParams.set(key, values.join(','));
			else next.searchParams.delete(key);
		});
		next.searchParams.delete('category');
		if (state.page <= 1) next.searchParams.delete('page');
		else next.searchParams.set('page', String(state.page));
		window.history.replaceState({}, '', next.toString());
	};

	const render = () => {
		const list = filtered();
		const totalPages = Math.max(1, Math.ceil(list.length / PAGE_SIZE));
		if (state.page > totalPages) state.page = totalPages;
		const start = (state.page - 1) * PAGE_SIZE;
		const pageItems = list.slice(start, start + PAGE_SIZE);

		if (titleEl && !lockedFamily) {
			titleEl.textContent = activeFilters().length
				? `ไลน์อัปผลิตภัณฑ์ — กรองแล้ว ${list.length} รายการ`
				: 'ไลน์อัปผลิตภัณฑ์ — ทั้งหมด';
		}
		if (countEl) {
			countEl.textContent = `${list.length} products`;
		}
		if (marketEl) {
			marketEl.textContent = `Country site: ${site.label || market.toUpperCase()} · Lang: ${(site.lang || market).toUpperCase()}`;
		}

		renderActive();
		renderCards(pageItems);
		renderPager(totalPages);
		renderCompareBar();
		syncUrl();
	};

	filtersRoot?.addEventListener('change', (event) => {
		const input = event.target.closest('[data-filter]');
		if (!input) return;
		const key = input.getAttribute('data-filter');
		const value = input.value;
		if (!state[key]) return;
		if (input.checked) state[key].add(value);
		else state[key].delete(value);
		state.page = 1;
		render();
	});

	filtersRoot?.addEventListener('click', (event) => {
		if (!event.target.closest('[data-clear-filters]')) return;
		filterGroups.forEach((group) => {
			if (group.key === 'family' && lockedFamily) return;
			state[group.key].clear();
		});
		state.page = 1;
		renderFilters();
		render();
	});

	activeEl?.addEventListener('click', (event) => {
		const chip = event.target.closest('[data-remove-filter]');
		if (!chip) return;
		const key = chip.getAttribute('data-remove-filter');
		const value = chip.getAttribute('data-remove-value');
		state[key]?.delete(value);
		state.page = 1;
		renderFilters();
		render();
	});

	gridEl?.addEventListener('change', (event) => {
		const toggle = event.target.closest('[data-compare-toggle]');
		if (!toggle) return;
		if (toggle.checked) {
			if (compareIds.size >= 3) {
				toggle.checked = false;
				window.alert('เปรียบเทียบได้สูงสุด 3 รายการ');
				return;
			}
			compareIds.add(toggle.value);
		} else {
			compareIds.delete(toggle.value);
		}
		writeCompareIds([...compareIds]);
		renderCompareBar();
	});

	compareBar?.addEventListener('click', (event) => {
		const remove = event.target.closest('[data-compare-remove]');
		if (remove) {
			compareIds.delete(remove.getAttribute('data-compare-remove'));
			writeCompareIds([...compareIds]);
			renderFilters();
			render();
			return;
		}
		if (event.target.closest('[data-compare-clear]')) {
			compareIds.clear();
			writeCompareIds([]);
			render();
		}
	});

	compareLink?.addEventListener('click', (event) => {
		if (compareIds.size < 2) {
			event.preventDefault();
			window.alert('เลือกอย่างน้อย 2 รายการเพื่อเปรียบเทียบ');
		}
	});

	pagerEl?.addEventListener('click', (event) => {
		const prev = event.target.closest('[data-page-prev]');
		const next = event.target.closest('[data-page-next]');
		const pageBtn = event.target.closest('[data-page]');
		const list = filtered();
		const totalPages = Math.max(1, Math.ceil(list.length / PAGE_SIZE));

		if (prev && state.page > 1) {
			state.page -= 1;
			render();
			root.scrollIntoView({ behavior: 'smooth', block: 'start' });
			return;
		}
		if (next && state.page < totalPages) {
			state.page += 1;
			render();
			root.scrollIntoView({ behavior: 'smooth', block: 'start' });
			return;
		}
		if (pageBtn) {
			state.page = Number(pageBtn.getAttribute('data-page')) || 1;
			render();
			root.scrollIntoView({ behavior: 'smooth', block: 'start' });
		}
	});

	document.querySelector('[data-header]')?.classList.add('is-solid');
	renderFilters();
	render();
})();
