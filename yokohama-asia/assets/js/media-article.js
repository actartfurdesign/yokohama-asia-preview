(() => {
	'use strict';

	const root = document.querySelector('[data-media-article-page]');
	if (!root) return;

	const site = window.yokohamaSite || { contentLang: 'th' };
	const contentLang = site.contentLang || 'th';
	const data = window.yokohamaMedia || {};
	const params = new URLSearchParams(window.location.search);
	const id = String(params.get('id') || '').trim();
	const articles = Array.isArray(data.articles) ? data.articles : [];
	const article = articles.find((item) => item.id === id) || articles[0] || null;
	const localeCopy = (item) => (item && item.i18n && (item.i18n[contentLang] || item.i18n.en || item.i18n.th)) || {};
	const listUrl =
		(window.yokohamaAsia && window.yokohamaAsia.mediaUrl) ||
		root.getAttribute('data-media-url') ||
		'preview-media';

	const copies = {
		th: {
			home: 'หน้าแรก',
			aboutMedia: 'สื่อ',
			back: 'กลับไป Media',
			eventDate: 'วันที่จัดกิจกรรม',
			notFound: 'ไม่พบบทความ',
		},
		en: {
			home: 'Home',
			aboutMedia: 'Media',
			back: 'Back to Media',
			eventDate: 'Event date',
			notFound: 'Article not found',
		},
		vn: {
			home: 'Trang chủ',
			aboutMedia: 'Truyền thông',
			back: 'Quay lại Media',
			eventDate: 'Ngày sự kiện',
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
		mount.innerHTML = `<p class="media-article-detail__empty">${copy.notFound}</p>`;
		return;
	}

	const categories = Array.isArray(data.categories) ? data.categories : [];
	const category = categories.find((item) => item.id === article.category);
	const categoryName = category
		? category.i18n?.[contentLang] || category.i18n?.en || category.i18n?.th || article.category
		: article.category;
	const text = localeCopy(article);
	const gallery = Array.isArray(article.gallery) && article.gallery.length ? article.gallery : [article.image];

	document.title = `${text.title || 'Media'} — Yokohama Asia`;
	mount.innerHTML = `
		<p class="media-article-detail__category">${categoryName || ''}</p>
		<p class="media-article-detail__date">${copy.eventDate}: ${article.eventDate || ''}</p>
		<h1 class="media-article-detail__title">${text.title || ''}</h1>
		<p class="media-article-detail__excerpt">${text.excerpt || ''}</p>
		<div class="media-article-detail__gallery">
			${gallery
				.map(
					(src, index) =>
						`<figure class="media-article-detail__figure${index === 0 ? ' is-feature' : ''}">
							<img src="${src || ''}" alt="" width="1200" height="700" loading="${index === 0 ? 'eager' : 'lazy'}" decoding="async">
						</figure>`
				)
				.join('')}
		</div>
		<div class="media-article-detail__body">${String(text.body || '')
			.split(/\n\n+/)
			.map((p) => `<p>${p.replace(/</g, '&lt;').replace(/>/g, '&gt;')}</p>`)
			.join('')}</div>`;
})();
