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
	const articleUrl =
		(window.yokohamaAsia && window.yokohamaAsia.partnershipsArticleUrl) ||
		listUrl.replace(/\/?$/, '') + '-article/';

	const copies = {
		th: {
			home: 'หน้าแรก',
			about: 'เกี่ยวกับเรา',
			navPartnerships: 'Partnerships',
			back: 'กลับไป Partnerships',
			notFound: 'ไม่พบบทความ',
			relatedTitle: 'บทความที่เกี่ยวข้อง',
			readMore: 'อ่านต่อ',
		},
		en: {
			home: 'Home',
			about: 'About us',
			navPartnerships: 'Partnerships',
			back: 'Back to Partnerships',
			notFound: 'Article not found',
			relatedTitle: 'Related articles',
			readMore: 'Read more',
		},
		vn: {
			home: 'Trang chủ',
			about: 'Về chúng tôi',
			navPartnerships: 'Partnerships',
			back: 'Quay lại Partnerships',
			notFound: 'Không tìm thấy bài viết',
			relatedTitle: 'Bài viết liên quan',
			readMore: 'Đọc tiếp',
		},
	};
	const copy = copies[contentLang] || copies.en;

	const escapeHtml = (value) =>
		String(value || '')
			.replace(/&/g, '&amp;')
			.replace(/</g, '&lt;')
			.replace(/>/g, '&gt;')
			.replace(/"/g, '&quot;');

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
		mount.innerHTML = `<p class="ps-article-detail__empty">${escapeHtml(copy.notFound)}</p>`;
		return;
	}

	const categories = Array.isArray(data.categories) ? data.categories : [];
	const category = categories.find((item) => item.id === article.category);
	const categoryName = category
		? category.i18n?.[contentLang] || category.i18n?.en || category.i18n?.th || article.category
		: article.category;
	const text = localeCopy(article);
	const gallery = Array.isArray(article.gallery) ? article.gallery.filter(Boolean) : [];
	const galleryHtml = gallery.length
		? `<div class="ps-article-detail__gallery">${gallery
				.map(
					(url) =>
						`<figure class="ps-article-detail__gallery-item"><img src="${escapeHtml(url)}" alt="" width="800" height="520" loading="lazy" decoding="async"></figure>`
				)
				.join('')}</div>`
		: '';

	const relatedIds = Array.isArray(article.related) ? article.related : [];
	const relatedItems = (data.articles || []).filter((item) => relatedIds.includes(item.id));
	const relatedHtml = relatedItems.length
		? `<section class="ps-article-related">
			<h2 class="ps-article-related__title">${escapeHtml(copy.relatedTitle)}</h2>
			<div class="ps-article-related__grid">${relatedItems
				.map((item) => {
					const rel = localeCopy(item);
					const join = String(articleUrl).includes('?') ? '&' : '?';
					const href = `${articleUrl}${join}id=${encodeURIComponent(item.id)}`;
					return `<article class="ps-article-card">
						<a class="ps-article-card__media" href="${escapeHtml(href)}" tabindex="-1" aria-hidden="true">
							<img src="${escapeHtml(item.image)}" alt="" width="640" height="400" loading="lazy" decoding="async">
						</a>
						<div class="ps-article-card__body">
							<h3 class="ps-article-card__title"><a href="${escapeHtml(href)}">${escapeHtml(rel.title)}</a></h3>
							<a class="text-link text-link--red" href="${escapeHtml(href)}">${escapeHtml(copy.readMore)}</a>
						</div>
					</article>`;
				})
				.join('')}</div>
		</section>`
		: '';

	document.title = `${text.title || 'Article'} — Yokohama Asia`;
	mount.innerHTML = `
		<p class="ps-article-detail__category">${escapeHtml(categoryName || '')}</p>
		<p class="ps-article-detail__date">${escapeHtml(article.date || '')}</p>
		<h1 class="ps-article-detail__title">${escapeHtml(text.title || '')}</h1>
		<p class="ps-article-detail__excerpt">${escapeHtml(text.excerpt || '')}</p>
		<div class="ps-article-detail__media">
			<img src="${escapeHtml(article.image || '')}" alt="" width="1200" height="700" loading="eager" decoding="async">
		</div>
		<div class="ps-article-detail__body">${String(text.body || '')
			.split(/\n\n+/)
			.map((p) => `<p>${escapeHtml(p)}</p>`)
			.join('')}</div>
		${galleryHtml}
		${relatedHtml}`;
})();
