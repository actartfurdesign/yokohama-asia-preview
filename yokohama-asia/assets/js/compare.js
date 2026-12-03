(() => {
	'use strict';

	const root = document.querySelector('[data-compare-page]');
	if (!root) return;

	const STORAGE_KEY = 'yaCompareIds';
	const dealersUrl = root.getAttribute('data-dealers-url') || 'preview-dealers';
	const resultsUrl = root.getAttribute('data-results-url') || 'preview-products';
	const site = window.yokohamaSite || { contentLang: 'th' };
	const contentLang = site.contentLang || 'th';

	const tableEl = root.querySelector('[data-compare-table]');
	const emptyEl = root.querySelector('[data-compare-empty]');
	const countEl = root.querySelector('[data-compare-page-count]');

	const extrasById = Object.fromEntries(
		(window.yokohamaProducts || []).map((item) => [item.id, item])
	);

	const localize = (item) => {
		const copy = (item.i18n && (item.i18n[contentLang] || item.i18n.en || item.i18n.th)) || {};
		const extra = extrasById[item.id] || {};
		const family = item.family || extra.family || '';
		const model = item.model || extra.model || '';
		const name =
			item.name ||
			extra.name ||
			`${family} ${model}`.trim() ||
			item.pattern ||
			item.id;
		const sizes = Array.isArray(item.sizes) && item.sizes.length
			? item.sizes
			: item.size
				? [item.size]
				: extra.size
					? [extra.size]
					: [];

		return {
			...extra,
			...item,
			name,
			family,
			model,
			pattern: item.pattern || extra.pattern || model || '—',
			tagline: copy.headline || item.headline || item.tagline || extra.tagline || '',
			description: copy.description || item.description || extra.description || '',
			vehicle: item.vehicle || extra.vehicle || '—',
			usage: item.usage || extra.usage || '—',
			season: item.season || extra.season || '—',
			size: sizes.length ? sizes.join(', ') : extra.size || '—',
			load: item.load || extra.load || '',
			wetGrip: item.wetGrip || extra.wetGrip || '',
			fuelGrade: item.fuelGrade || extra.fuel || '',
			noise: item.noise || extra.noise || '',
			construction: item.construction || extra.construction || '',
			oe: item.oe ?? extra.oe ?? '',
			rimProtection: item.rimProtection ?? extra.rimProtection ?? '',
			scores: item.scores || extra.scores || {},
			image: item.image || extra.image || '',
			url:
				(window.yokohamaProductHref && window.yokohamaProductHref(item.id)) ||
				item.url ||
				extra.url ||
				'#',
		};
	};

	const catalogSource =
		(window.yokohamaLineup && window.yokohamaLineup.length && window.yokohamaLineup) ||
		window.yokohamaProducts ||
		[];

	const products = catalogSource.map(localize);
	const productById = Object.fromEntries(products.map((item) => [item.id, item]));

	const readIds = () => {
		try {
			const raw = sessionStorage.getItem(STORAGE_KEY) || localStorage.getItem(STORAGE_KEY) || '[]';
			const ids = JSON.parse(raw);
			return Array.isArray(ids) ? ids.filter(Boolean).slice(0, 3) : [];
		} catch (error) {
			return [];
		}
	};

	const writeIds = (ids) => {
		const next = [...new Set(ids)].slice(0, 3);
		sessionStorage.setItem(STORAGE_KEY, JSON.stringify(next));
		localStorage.setItem(STORAGE_KEY, JSON.stringify(next));
		return next;
	};

	const queryIds = () => {
		const params = new URLSearchParams(window.location.search);
		const fromQuery = (params.get('ids') || '')
			.split(',')
			.map((id) => id.trim())
			.filter(Boolean);
		if (fromQuery.length) {
			writeIds(fromQuery);
			return fromQuery.slice(0, 3);
		}
		return readIds();
	};

	const infoRows = [
		{ key: 'family', label: 'ตระกูลยาง' },
		{ key: 'season', label: 'ฤดูกาล' },
		{ key: 'vehicle', label: 'ประเภทรถ' },
		{ key: 'usage', label: 'การใช้งาน' },
		{ key: 'size', label: 'ขนาด' },
		{ key: 'load', label: 'ดัชนีน้ำหนัก/ความเร็ว' },
		{ key: 'pattern', label: 'ลายดอกยาง' },
		{ key: 'wetGrip', label: 'Wet Grip' },
		{ key: 'fuelGrade', label: 'Fuel Efficiency' },
		{ key: 'noise', label: 'Noise' },
		{ key: 'construction', label: 'โครงสร้าง' },
		{ key: 'oe', label: 'Original Equipment' },
		{ key: 'rimProtection', label: 'Rim Protection' },
	];

	const scoreRows = [
		{ key: 'handling', label: 'Handling' },
		{ key: 'silence', label: 'Silence' },
		{ key: 'comfort', label: 'Comfort' },
		{ key: 'dry', label: 'Dry' },
		{ key: 'wet', label: 'Wet' },
		{ key: 'wear', label: 'Wear' },
		{ key: 'fuel', label: 'Fuel Saving' },
	];

	const seasonLabel = {
		Summer: 'ฤดูร้อน',
		Winter: 'ฤดูหนาว',
		'All Season': 'ทุกฤดู',
	};

	const valueOf = (product, key) => {
		const value = product[key];
		if (key === 'season') return seasonLabel[value] || value || '—';
		if (key === 'oe' || key === 'rimProtection') {
			if (value === 'Yes' || value === true) return 'มี';
			if (value === 'No' || value === false) return 'ไม่มี';
			return value || '—';
		}
		return value || '—';
	};

	const renderScoreBar = (scores, key) => {
		const value = Math.max(0, Math.min(5, Number(scores?.[key]) || 0));
		const segments = Array.from({ length: 5 }, (_, index) => {
			const filled = index < value ? ' is-filled' : '';
			return `<span class="compare-score__seg${filled}"></span>`;
		}).join('');
		return `<span class="compare-score" aria-label="${value} / 5">${segments}</span>`;
	};

	const render = () => {
		const ids = queryIds();
		const selected = ids.map((id) => productById[id]).filter(Boolean);

		if (countEl) {
			countEl.textContent = selected.length
				? `กำลังเปรียบเทียบ ${selected.length} รายการ`
				: 'ยังไม่มีรายการเปรียบเทียบ';
		}

		if (!selected.length) {
			if (tableEl) {
				tableEl.hidden = true;
				tableEl.innerHTML = '';
			}
			if (emptyEl) emptyEl.hidden = false;
			return;
		}

		if (emptyEl) emptyEl.hidden = true;
		if (!tableEl) return;
		tableEl.hidden = false;

		const colCount = selected.length + 1;
		tableEl.style.setProperty('--compare-cols', String(colCount));
		tableEl.style.setProperty('--compare-products', String(selected.length));

		const headCells = selected
			.map((product) => {
				const href = product.url || '#';
				return `
				<th scope="col" class="compare-table__product">
					<button type="button" class="compare-table__remove" data-compare-remove="${product.id}" aria-label="ลบ ${product.name}">×</button>
					<a class="compare-table__media" href="${href}">
						<img src="${product.image}" alt="${product.name}" width="280" height="180" loading="lazy" decoding="async">
					</a>
					<a class="compare-table__name" href="${href}">${product.name}</a>
					<p class="compare-table__tagline">${product.tagline}</p>
					<div class="compare-table__cta">
						<a class="btn btn--outline-red" href="${dealersUrl}">ค้นหาตัวแทนจำหน่าย</a>
						<a class="text-link text-link--red" href="${href}">ดูรายละเอียด</a>
					</div>
				</th>`;
			})
			.join('');

		const infoBody = infoRows
			.map((row) => {
				const cells = selected
					.map((product) => {
						const val = valueOf(product, row.key);
						const highlight =
							selected.length > 1 &&
							new Set(selected.map((p) => valueOf(p, row.key))).size > 1;
						return `<td class="${highlight ? 'is-diff' : ''}">${val}</td>`;
					})
					.join('');
				return `<tr><th scope="row">${row.label}</th>${cells}</tr>`;
			})
			.join('');

		const hasScores = selected.some((product) =>
			scoreRows.some((row) => Number(product.scores?.[row.key]) > 0)
		);

		const scoreBody = hasScores
			? scoreRows
					.map((row) => {
						const cells = selected
							.map((product) => {
								const value = Math.max(0, Math.min(5, Number(product.scores?.[row.key]) || 0));
								const highlight =
									selected.length > 1 &&
									new Set(
										selected.map((p) => Math.max(0, Math.min(5, Number(p.scores?.[row.key]) || 0)))
									).size > 1;
								return `<td class="${highlight ? 'is-diff' : ''}">${renderScoreBar(product.scores, row.key)}</td>`;
							})
							.join('');
						return `<tr><th scope="row">${row.label}</th>${cells}</tr>`;
					})
					.join('')
			: '';

		tableEl.innerHTML = `
			<table class="compare-table">
				<thead>
					<tr>
						<th scope="col" class="compare-table__label">รายละเอียดสินค้า</th>
						${headCells}
					</tr>
				</thead>
				<tbody>
					${infoBody}
					${
						hasScores
							? `<tr class="compare-table__section"><th scope="row" colspan="${colCount}">สมรรถนะ</th></tr>${scoreBody}`
							: ''
					}
				</tbody>
			</table>
		`;
	};

	root.addEventListener('click', (event) => {
		const remove = event.target.closest('[data-compare-remove]');
		if (!remove) return;
		const id = remove.getAttribute('data-compare-remove');
		const next = readIds().filter((item) => item !== id);
		writeIds(next);
		const url = new URL(window.location.href);
		if (next.length) url.searchParams.set('ids', next.join(','));
		else url.searchParams.delete('ids');
		window.history.replaceState({}, '', url);
		render();
	});

	root.querySelector('[data-compare-clear-all]')?.addEventListener('click', () => {
		writeIds([]);
		const url = new URL(window.location.href);
		url.searchParams.delete('ids');
		window.history.replaceState({}, '', url);
		render();
	});

	document.querySelector('[data-header]')?.classList.add('is-solid');
	render();
})();
