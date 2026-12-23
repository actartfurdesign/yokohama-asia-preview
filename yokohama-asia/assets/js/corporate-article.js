(() => {
	'use strict';

	const root = document.querySelector('[data-corporate-article-page]');
	if (!root) return;

	const site = window.yokohamaSite || { contentLang: 'th' };
	const contentLang = site.contentLang || 'th';
	const data = window.yokohamaCorporate || {};
	const params = new URLSearchParams(window.location.search);
	const id = String(params.get('id') || '').trim();
	const article = (data.articles || []).find((item) => item.id === id) || (data.articles || [])[0];
	const localeCopy = (item) => (item && item.i18n && (item.i18n[contentLang] || item.i18n.en || item.i18n.th)) || {};
	const corporateUrl =
		(window.yokohamaAsia && window.yokohamaAsia.corporateUrl) ||
		root.getAttribute('data-corporate-url') ||
		'preview-corporate';

	const copies = {
		th: {
			home: 'หน้าแรก',
			about: 'เกี่ยวกับเรา',
			navCorporate: 'Corporate',
			back: 'กลับไป Corporate',
			notFound: 'ไม่พบบทความ',
		},
		en: {
			home: 'Home',
			about: 'About us',
			navCorporate: 'Corporate',
			back: 'Back to Corporate',
			notFound: 'Article not found',
		},
		vn: {
			home: 'Trang chủ',
			about: 'Về chúng tôi',
			navCorporate: 'Corporate',
			back: 'Quay lại Corporate',
			notFound: 'Không tìm thấy bài viết',
		},
	};
	const copy = copies[contentLang] || copies.en;

	root.querySelectorAll('[data-i18n]').forEach((el) => {
		const key = el.getAttribute('data-i18n');
		if (key && typeof copy[key] === 'string') el.textContent = copy[key];
	});

	const mount = root.querySelector('[data-article-mount]');
	const back = root.querySelector('[data-article-back]');
	if (back) back.setAttribute('href', corporateUrl);

	if (!mount) return;
	if (!article) {
		mount.innerHTML = `<p class="corp-article-detail__empty">${copy.notFound}</p>`;
		return;
	}

	const text = localeCopy(article);
	const escapeHtml = (value) =>
		String(value || '')
			.replace(/&/g, '&amp;')
			.replace(/</g, '&lt;')
			.replace(/>/g, '&gt;')
			.replace(/"/g, '&quot;');
	const gallery = Array.isArray(article.gallery) ? article.gallery.filter(Boolean) : [];
	const galleryHtml = gallery.length
		? `<div class="corp-article-detail__gallery">${gallery
				.map(
					(url) =>
						`<figure class="corp-article-detail__gallery-item"><img src="${escapeHtml(url)}" alt="" width="800" height="520" loading="lazy" decoding="async"></figure>`
				)
				.join('')}</div>`
		: '';
	document.title = `${text.title || 'Article'} — Yokohama Asia`;
	mount.innerHTML = `
		<p class="corp-article-detail__date">${escapeHtml(article.date || '')}</p>
		<h1 class="corp-article-detail__title">${escapeHtml(text.title || '')}</h1>
		<p class="corp-article-detail__excerpt">${escapeHtml(text.excerpt || '')}</p>
		<div class="corp-article-detail__media">
			<img src="${escapeHtml(article.image || '')}" alt="" width="1200" height="700" loading="eager" decoding="async">
		</div>
		<div class="corp-article-detail__body">${String(text.body || '')
			.split(/\n\n+/)
			.map((p) => `<p>${escapeHtml(p)}</p>`)
			.join('')}</div>
		${galleryHtml}`;
})();
