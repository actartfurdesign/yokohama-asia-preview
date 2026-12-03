(() => {
	'use strict';

	const root = document.querySelector('[data-content-article-page]');
	if (!root) return;

	const site = window.yokohamaSite || { contentLang: 'th' };
	const contentLang = site.contentLang || 'th';
	const params = new URLSearchParams(window.location.search);
	const type = String(params.get('type') || root.getAttribute('data-default-type') || 'news').trim();
	const id = String(params.get('id') || '').trim();
	const hubs = (window.yokohamaContent && window.yokohamaContent.hubs) || {};
	const ui = ((window.yokohamaContent && window.yokohamaContent.ui) || {})[contentLang] ||
		(window.yokohamaContent && window.yokohamaContent.ui && window.yokohamaContent.ui.en) ||
		{ home: 'Home', back: 'Back', notFound: 'Content not found' };
	const pack = hubs[type] || null;
	const pageCopy = (pack && pack.page && (pack.page[contentLang] || pack.page.en || pack.page.th)) || {};
	const items = (pack && pack.items) || [];
	const article = items.find((item) => item.id === id) || items[0] || null;
	const localeItem = (item) => (item && item.i18n && (item.i18n[contentLang] || item.i18n.en || item.i18n.th)) || {};
	const localeMap = (map) => (map && (map[contentLang] || map.en || map.th)) || '';

	const listUrlMap = {
		news: (window.yokohamaAsia && window.yokohamaAsia.newsUrl) || 'preview-news',
		reviews: (window.yokohamaAsia && window.yokohamaAsia.reviewsUrl) || 'preview-reviews',
		knowledge: (window.yokohamaAsia && window.yokohamaAsia.knowledgeUrl) || 'preview-knowledge',
		media: (window.yokohamaAsia && window.yokohamaAsia.mediaUrl) || 'preview-media',
		career: (window.yokohamaAsia && window.yokohamaAsia.careerUrl) || 'preview-career',
	};
	const listUrl = root.getAttribute('data-list-url') || listUrlMap[type] || 'preview-home';

	root.querySelectorAll('[data-i18n="home"]').forEach((el) => {
		el.textContent = ui.home;
	});
	root.querySelectorAll('[data-i18n="section"]').forEach((el) => {
		el.textContent = pageCopy.title || type;
	});
	root.querySelectorAll('[data-i18n="back"]').forEach((el) => {
		el.textContent = `${ui.back}: ${pageCopy.title || type}`;
	});

	const back = root.querySelector('[data-article-back]');
	const sectionLink = root.querySelector('[data-section-link]');
	if (back) back.setAttribute('href', listUrl);
	if (sectionLink) {
		sectionLink.setAttribute('href', listUrl);
		sectionLink.textContent = pageCopy.title || type;
	}

	const mount = root.querySelector('[data-article-mount]');
	if (!mount) return;

	if (!article) {
		mount.innerHTML = `<p class="cp-article-detail__empty">${ui.notFound}</p>`;
		return;
	}

	const text = localeItem(article);
	document.title = `${text.title || 'Article'} — Yokohama Asia`;
	mount.innerHTML = `
		<p class="cp-article-detail__category">${localeMap(article.category)}</p>
		<p class="cp-article-detail__date">${article.date || ''}</p>
		<h1 class="cp-article-detail__title">${text.title || ''}</h1>
		<p class="cp-article-detail__excerpt">${text.excerpt || ''}</p>
		<div class="cp-article-detail__media">
			<img src="${article.image || ''}" alt="" width="1200" height="700" loading="eager" decoding="async">
		</div>
		<div class="cp-article-detail__body">${String(text.body || '')
			.split(/\n\n+/)
			.map((p) => `<p>${p.replace(/</g, '&lt;').replace(/>/g, '&gt;')}</p>`)
			.join('')}</div>`;
})();
