(() => {
	'use strict';

	const root = document.querySelector('[data-partnerships-article-page]');
	if (!root) return;

	const site = window.yokohamaSite || { contentLang: 'th' };
	const contentLang = site.contentLang || 'th';
	const data = window.yokohamaPartnerships || {};
	const params = new URLSearchParams(window.location.search);
	const id = String(params.get('id') || '').trim();
	const article = (data.articles || []).find((item) => item.id === id) || (data.articles || [])[0];
	const localeCopy = (item) => (item && item.i18n && (item.i18n[contentLang] || item.i18n.en || item.i18n.th)) || {};
	const listUrl =
		(window.yokohamaAsia && window.yokohamaAsia.partnershipsUrl) ||
		root.getAttribute('data-partnerships-url') ||
		'preview-partnerships';

	const copies = {
		th: {
			home: 'หน้าแรก',
			about: 'เกี่ยวกับเรา',
			navPartnerships: 'Partnerships',
			back: 'กลับไป Partnerships',
			notFound: 'ไม่พบบทความ',
		},
		en: {
			home: 'Home',
			about: 'About us',
			navPartnerships: 'Partnerships',
			back: 'Back to Partnerships',
			notFound: 'Article not found',
		},
		vn: {
			home: 'Trang chủ',
			about: 'Về chúng tôi',
			navPartnerships: 'Partnerships',
			back: 'Quay lại Partnerships',
			notFound: 'Không tìm thấy bài viết',
		},
	};
	const copy = copies[contentLang] || copies.en;

	root.querySelectorAll('[data-i18n]').forEach((el) => {
		const key = el.getAttribute('data-i18n');
		if (key && typeof copy[key] === 'string') el.textContent = copy[key];
	});

	const back = root.querySelector('[data-article-back]');
	const sectionLink = root.querySelector('[data-section-link]');
	if (back) back.setAttribute('href', listUrl);
	if (sectionLink) sectionLink.setAttribute('href', listUrl);

	const mount = root.querySelector('[data-article-mount]');
	if (!mount) return;
	if (!article) {
		mount.innerHTML = `<p class="ps-article-detail__empty">${copy.notFound}</p>`;
		return;
	}

	const categories = Array.isArray(data.categories) ? data.categories : [];
	const category = categories.find((item) => item.id === article.category);
	const categoryName = category
		? category.i18n?.[contentLang] || category.i18n?.en || category.i18n?.th || article.category
		: article.category;
	const text = localeCopy(article);
	document.title = `${text.title || 'Article'} — Yokohama Asia`;
	mount.innerHTML = `
		<p class="ps-article-detail__category">${categoryName || ''}</p>
		<p class="ps-article-detail__date">${article.date || ''}</p>
		<h1 class="ps-article-detail__title">${text.title || ''}</h1>
		<p class="ps-article-detail__excerpt">${text.excerpt || ''}</p>
		<div class="ps-article-detail__media">
			<img src="${article.image || ''}" alt="" width="1200" height="700" loading="eager" decoding="async">
		</div>
		<div class="ps-article-detail__body">${String(text.body || '')
			.split(/\n\n+/)
			.map((p) => `<p>${p.replace(/</g, '&lt;').replace(/>/g, '&gt;')}</p>`)
			.join('')}</div>`;
})();
