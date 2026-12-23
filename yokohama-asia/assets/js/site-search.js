(() => {
	'use strict';

	const root = document.querySelector('[data-site-search-page]');
	if (!root) return;

	const site = window.yokohamaSite || { market: 'th', contentLang: 'th' };
	const market = site.market || 'th';
	const contentLang = site.contentLang || 'th';
	const params = new URLSearchParams(window.location.search);
	const query = String(params.get('q') || '').trim();

	const formEl = root.querySelector('[data-site-search-form]');
	const inputEl = formEl?.querySelector('[name="q"]');
	const titleEl = root.querySelector('[data-site-search-title]');
	const summaryEl = root.querySelector('[data-site-search-summary]');
	const marketEl = root.querySelector('[data-site-search-market]');
	const tabsEl = root.querySelector('[data-site-search-tabs]');
	const resultsEl = root.querySelector('[data-site-search-results]');
	const emptyEl = root.querySelector('[data-site-search-empty]');

	const marketNames = {
		th: 'Thailand',
		vn: 'Vietnam',
		ph: 'Philippines',
		my: 'Malaysia',
	};

	const labels = {
		all: 'ทั้งหมด',
		tyre: 'รุ่นยาง',
		article: 'บทความ',
		dealer: 'ตัวแทนจำหน่าย',
		viewProduct: 'ดูรายละเอียด',
		viewArticle: 'อ่านต่อ',
		viewDealer: 'ดูบนแผนที่',
		noQuery: 'พิมพ์คำค้นหาเพื่อเริ่มต้น',
		noResults: 'ไม่พบผลลัพธ์ที่ตรงกับคำค้นหา',
		tryAgain: 'ลองใช้คำสั้นลง หรือค้นจากชื่อรุ่น / บทความ / ชื่อร้าน',
	};

	if (inputEl) inputEl.value = query;

	const normalize = (value) =>
		String(value || '')
			.toLowerCase()
			.normalize('NFD')
			.replace(/[\u0300-\u036f]/g, '')
			.replace(/\s+/g, ' ')
			.trim();

	const inMarket = (item) =>
		!item.markets || !item.markets.length || item.markets.includes(market);

	const localizeArticle = (item) => {
		const copy = (item.i18n && (item.i18n[contentLang] || item.i18n.en || item.i18n.th)) || {};
		return {
			...item,
			title: copy.title || item.title || '',
			excerpt: copy.excerpt || item.excerpt || '',
		};
	};

	const localizeTyre = (item) => {
		const copy = (item.i18n && (item.i18n[contentLang] || item.i18n.en || item.i18n.th)) || {};
		const name = `${item.family || ''} ${item.model || ''}`.trim();
		return {
			...item,
			type: 'tyre',
			name,
			title: name,
			headline: copy.headline || item.headline || '',
			description: copy.description || item.description || '',
			url:
				(window.yokohamaProductHref && window.yokohamaProductHref(item.id)) ||
				item.url ||
				`preview-product?id=${encodeURIComponent(item.id)}`,
		};
	};

	const tyres = (window.yokohamaLineup || []).filter(inMarket).map(localizeTyre);
	const articles = (window.yokohamaArticles || []).filter(inMarket).map(localizeArticle);
	const dealersUrl =
		(window.yokohamaAsia && window.yokohamaAsia.dealersUrl) || 'preview-dealers';
	const dealersSource =
		(window.yokohamaDealersFromWp && window.yokohamaDealersFromWp.length
			? window.yokohamaDealersFromWp
			: null) ||
		window.yokohamaDealers ||
		[];
	const dealers = dealersSource.filter(inMarket).map((item) => ({
		...item,
		url:
			item.url ||
			`${dealersUrl}${String(dealersUrl).includes('?') ? '&' : '?'}id=${encodeURIComponent(item.id)}`,
	}));

	const matchesQuery = (haystack, q) => {
		if (!q) return false;
		const text = normalize(haystack);
		return q.split(/\s+/).filter(Boolean).every((token) => text.includes(token));
	};

	const qNorm = normalize(query);

	const matchedTyres = tyres.filter((item) =>
		matchesQuery(
			[item.name, item.family, item.model, item.pattern, item.headline, item.description, item.usage, item.vehicle].join(
				' '
			),
			qNorm
		)
	);

	const matchedArticles = articles.filter((item) =>
		matchesQuery([item.title, item.excerpt, item.category].join(' '), qNorm)
	);

	const matchedDealers = dealers.filter((item) =>
		matchesQuery([item.name, item.address, item.city, item.phone].join(' '), qNorm)
	);

	const allMatched = [
		...matchedTyres.map((item) => ({ ...item, group: 'tyre' })),
		...matchedArticles.map((item) => ({ ...item, group: 'article' })),
		...matchedDealers.map((item) => ({ ...item, group: 'dealer' })),
	];

	let activeTab = 'all';

	const escapeHtml = (value) =>
		String(value || '')
			.replace(/&/g, '&amp;')
			.replace(/</g, '&lt;')
			.replace(/>/g, '&gt;')
			.replace(/"/g, '&quot;');

	const renderTyreCard = (item) => `
		<article class="site-search-card site-search-card--tyre">
			<a class="site-search-card__media" href="${escapeHtml(item.url)}">
				<img src="${escapeHtml(item.image)}" alt="${escapeHtml(item.name)}" width="320" height="200" loading="lazy" decoding="async">
			</a>
			<div class="site-search-card__body">
				<p class="site-search-card__eyebrow">${escapeHtml(item.family)} · ${escapeHtml(labels.tyre)}</p>
				<h3 class="site-search-card__title"><a href="${escapeHtml(item.url)}">${escapeHtml(item.name)}</a></h3>
				<p class="site-search-card__text">${escapeHtml(item.headline || item.description)}</p>
				<a class="text-link text-link--red" href="${escapeHtml(item.url)}">${labels.viewProduct}</a>
			</div>
		</article>`;

	const renderArticleCard = (item) => `
		<article class="site-search-card site-search-card--article">
			<a class="site-search-card__media" href="${escapeHtml(item.url)}">
				<img src="${escapeHtml(item.image)}" alt="" width="320" height="200" loading="lazy" decoding="async">
			</a>
			<div class="site-search-card__body">
				<p class="site-search-card__eyebrow">${escapeHtml(item.category)} · ${escapeHtml(labels.article)}</p>
				<h3 class="site-search-card__title"><a href="${escapeHtml(item.url)}">${escapeHtml(item.title)}</a></h3>
				<p class="site-search-card__text">${escapeHtml(item.excerpt)}</p>
				<a class="text-link text-link--red" href="${escapeHtml(item.url)}">${labels.viewArticle}</a>
			</div>
		</article>`;

	const renderDealerCard = (item) => `
		<article class="site-search-card site-search-card--dealer">
			<div class="site-search-card__body">
				<p class="site-search-card__eyebrow">${escapeHtml(item.city)} · ${escapeHtml(labels.dealer)}</p>
				<h3 class="site-search-card__title"><a href="${escapeHtml(item.url)}">${escapeHtml(item.name)}</a></h3>
				<p class="site-search-card__text">${escapeHtml(item.address)}</p>
				<p class="site-search-card__meta">โทร. ${escapeHtml(item.phone)}</p>
				<a class="text-link text-link--red" href="${escapeHtml(item.url)}">${labels.viewDealer}</a>
			</div>
		</article>`;

	const renderItem = (item) => {
		if (item.group === 'tyre') return renderTyreCard(item);
		if (item.group === 'article') return renderArticleCard(item);
		return renderDealerCard(item);
	};

	const filtered = () => {
		if (activeTab === 'all') return allMatched;
		return allMatched.filter((item) => item.group === activeTab);
	};

	const renderTabs = () => {
		if (!tabsEl) return;
		const counts = {
			all: allMatched.length,
			tyre: matchedTyres.length,
			article: matchedArticles.length,
			dealer: matchedDealers.length,
		};
		tabsEl.innerHTML = ['all', 'tyre', 'article', 'dealer']
			.map(
				(key) => `
				<button type="button" class="site-search-tabs__btn${activeTab === key ? ' is-active' : ''}" data-site-search-tab="${key}">
					${labels[key]} <span>${counts[key]}</span>
				</button>`
			)
			.join('');
	};

	const render = () => {
		if (marketEl) {
			marketEl.textContent = `Country site: ${marketNames[market] || market} · Lang: ${String(contentLang).toUpperCase()}`;
		}

		if (!query) {
			if (titleEl) titleEl.textContent = 'ค้นหา';
			if (summaryEl) summaryEl.textContent = labels.noQuery;
			if (emptyEl) {
				emptyEl.hidden = false;
				emptyEl.innerHTML = `<p>${labels.noQuery}</p>`;
			}
			if (resultsEl) resultsEl.innerHTML = '';
			renderTabs();
			return;
		}

		if (titleEl) titleEl.textContent = `ผลการค้นหา “${query}”`;
		if (summaryEl) {
			summaryEl.textContent = allMatched.length
				? `พบ ${allMatched.length} รายการที่เกี่ยวข้อง`
				: labels.noResults;
		}

		renderTabs();
		const items = filtered();

		if (!allMatched.length) {
			if (emptyEl) {
				emptyEl.hidden = false;
				emptyEl.innerHTML = `<p>${labels.noResults}</p><p>${labels.tryAgain}</p>`;
			}
			if (resultsEl) resultsEl.innerHTML = '';
			return;
		}

		if (emptyEl) emptyEl.hidden = true;

		if (activeTab === 'all') {
			const sections = [
				{ key: 'tyre', title: labels.tyre, items: matchedTyres },
				{ key: 'article', title: labels.article, items: matchedArticles },
				{ key: 'dealer', title: labels.dealer, items: matchedDealers },
			].filter((section) => section.items.length);

			resultsEl.innerHTML = sections
				.map((section) => {
					const cards =
						section.key === 'tyre'
							? section.items.map((item) => renderTyreCard({ ...item, group: 'tyre' })).join('')
							: section.key === 'article'
								? section.items.map((item) => renderArticleCard({ ...item, group: 'article' })).join('')
								: section.items.map((item) => renderDealerCard({ ...item, group: 'dealer' })).join('');
					return `
						<section class="site-search-section">
							<header class="site-search-section__head">
								<h2>${section.title}</h2>
								<p>${section.items.length} รายการ</p>
							</header>
							<div class="site-search-grid">${cards}</div>
						</section>`;
				})
				.join('');
			return;
		}

		resultsEl.innerHTML = `
			<section class="site-search-section">
				<div class="site-search-grid">${items.map(renderItem).join('')}</div>
			</section>`;
	};

	tabsEl?.addEventListener('click', (event) => {
		const btn = event.target.closest('[data-site-search-tab]');
		if (!btn) return;
		activeTab = btn.getAttribute('data-site-search-tab') || 'all';
		render();
	});

	document.querySelector('[data-header]')?.classList.add('is-solid');
	render();
})();
