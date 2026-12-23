(() => {
	'use strict';

	const root = document.querySelector('[data-partnerships-page]');
	if (!root) return;

	const site = window.yokohamaSite || { contentLang: 'th' };
	const contentLang = site.contentLang || 'th';
	const data = window.yokohamaPartnerships || {};
	const localeCopy = (item) => (item && item.i18n && (item.i18n[contentLang] || item.i18n.en || item.i18n.th)) || {};
	const articleUrl =
		(window.yokohamaAsia && window.yokohamaAsia.partnershipsArticleUrl) ||
		root.getAttribute('data-article-url') ||
		'preview-partnerships-article';

	const copies = {
		th: {
			pageTitle: 'Partnerships — โยโกฮาม่า เอเชีย',
			home: 'หน้าแรก',
			about: 'เกี่ยวกับเรา',
			navPartnerships: 'Partnerships',
			heroEyebrow: 'Partnerships',
			heroTitle: 'พันธมิตรระดับโลก สมรรถนะที่พิสูจน์ได้',
			heroLead: 'สำรวจความร่วมมือ Motorsports, ATP Tour และพันธมิตรทั่วโลก',
			overviewEyebrow: 'About partnerships',
			articlesEyebrow: 'Stories',
			articlesTitle: 'บทความเกี่ยวกับ Partnership',
			articlesLead: 'กรองตามหมวดหมู่แล้วเปิดอ่านรายละเอียด',
			filterAll: 'ทั้งหมด',
			readMore: 'อ่านต่อ',
			partnersEyebrow: 'Our global partners',
			partnersTitle: 'พันธมิตรระดับโลก',
			partnersLead: 'โลโก้และรายละเอียดโดยย่อของพันธมิตร',
			momentsEyebrow: 'YOKOHAMA Moment',
			momentsTitle: 'โมเมนต์จาก Instagram ของลูกค้า',
			momentsLead: 'โพสต์จากชุมชนผู้ใช้โยโกฮาม่าที่เราคัดมาแสดงบนเว็บไซต์',
			viewOnIg: 'ดูบน Instagram',
		},
		en: {
			pageTitle: 'Partnerships — Yokohama Asia',
			home: 'Home',
			about: 'About us',
			navPartnerships: 'Partnerships',
			heroEyebrow: 'Partnerships',
			heroTitle: 'Global partners. Proven performance.',
			heroLead: 'Explore Motorsports, ATP Tour and partnerships worldwide',
			overviewEyebrow: 'About partnerships',
			articlesEyebrow: 'Stories',
			articlesTitle: 'Partnership articles',
			articlesLead: 'Filter by category and open each story',
			filterAll: 'All',
			readMore: 'Read more',
			partnersEyebrow: 'Our global partners',
			partnersTitle: 'Global partners',
			partnersLead: 'Partner logos with a short overview',
			momentsEyebrow: 'YOKOHAMA Moment',
			momentsTitle: 'Customer Instagram moments',
			momentsLead: 'Selected posts from the Yokohama community, shown on this site',
			viewOnIg: 'View on Instagram',
		},
		vn: {
			pageTitle: 'Partnerships — Yokohama Asia',
			home: 'Trang chủ',
			about: 'Về chúng tôi',
			navPartnerships: 'Partnerships',
			heroEyebrow: 'Partnerships',
			heroTitle: 'Đối tác toàn cầu. Hiệu suất được chứng minh.',
			heroLead: 'Khám phá Motorsports, ATP Tour và đối tác toàn cầu',
			overviewEyebrow: 'About partnerships',
			articlesEyebrow: 'Stories',
			articlesTitle: 'Bài viết về Partnership',
			articlesLead: 'Lọc theo danh mục rồi đọc chi tiết',
			filterAll: 'Tất cả',
			readMore: 'Đọc tiếp',
			partnersEyebrow: 'Our global partners',
			partnersTitle: 'Đối tác toàn cầu',
			partnersLead: 'Logo và mô tả ngắn về từng đối tác',
			momentsEyebrow: 'YOKOHAMA Moment',
			momentsTitle: 'Khoảnh khắc Instagram từ khách hàng',
			momentsLead: 'Các bài đăng được chọn từ cộng đồng Yokohama, hiển thị trên website',
			viewOnIg: 'Xem trên Instagram',
		},
	};
	const copy = copies[contentLang] || copies.en;

	const escapeHtml = (value) =>
		String(value || '')
			.replace(/&/g, '&amp;')
			.replace(/</g, '&lt;')
			.replace(/>/g, '&gt;')
			.replace(/"/g, '&quot;');

	const articleHref = (id) => {
		const base = String(articleUrl);
		const join = base.includes('?') ? '&' : '?';
		return `${base}${join}id=${encodeURIComponent(id)}`;
	};

	const heroCopy =
		(data.heroSection &&
			data.heroSection.i18n &&
			(data.heroSection.i18n[contentLang] || data.heroSection.i18n.en || data.heroSection.i18n.th)) ||
		{};
	if (data.heroSection) {
		if (typeof heroCopy.eyebrow === 'string') copy.heroEyebrow = heroCopy.eyebrow;
		if (typeof heroCopy.title === 'string') copy.heroTitle = heroCopy.title;
		if (typeof heroCopy.lead === 'string') copy.heroLead = heroCopy.lead;
	}

	document.title = copy.pageTitle;
	root.querySelectorAll('[data-i18n]').forEach((el) => {
		const key = el.getAttribute('data-i18n');
		if (!key || typeof copy[key] !== 'string') return;
		const value = String(copy[key]).trim();
		if (value === '' && (key === 'heroEyebrow' || key === 'heroTitle' || key === 'heroLead')) {
			el.remove();
			return;
		}
		el.textContent = copy[key];
	});
	root.querySelectorAll('.ps-hero__eyebrow, .ps-hero__title, .ps-hero__lead').forEach((el) => {
		if (!String(el.textContent || '').trim()) {
			el.remove();
		}
	});

	const hero = root.querySelector('[data-partnerships-hero]');
	const heroMedia = root.querySelector('[data-partnerships-hero-media]');
	if (hero && heroMedia && data.hero) {
		const mode = data.hero.mode === 'video' ? 'video' : 'image';
		hero.dataset.mode = mode;
		if (mode === 'video') {
			heroMedia.innerHTML = `<iframe src="${escapeHtml(data.hero.video)}" title="Yokohama Partnerships" loading="eager" allow="autoplay; encrypted-media; picture-in-picture" referrerpolicy="strict-origin-when-cross-origin" tabindex="-1"></iframe>`;
		} else {
			heroMedia.style.backgroundImage = `url('${data.hero.image}')`;
		}
	}

	const overview = data.overview || {};
	const overviewText = localeCopy(overview);
	const overviewEyebrow = root.querySelector('[data-i18n="overviewEyebrow"]');
	const overviewTitle = root.querySelector('[data-overview-title]');
	const overviewBody = root.querySelector('[data-overview-text]');
	if (overviewEyebrow && overviewText.eyebrow) overviewEyebrow.textContent = overviewText.eyebrow;
	if (overviewTitle) overviewTitle.textContent = overviewText.title || '';
	if (overviewBody) overviewBody.textContent = overviewText.text || '';

	const highlightsMount = root.querySelector('[data-partnerships-highlights]');
	if (highlightsMount && Array.isArray(overview.highlights)) {
		highlightsMount.innerHTML = overview.highlights
			.map((item) => {
				const text = localeCopy(item);
				return `<article class="ps-highlight">
					<h3 class="ps-highlight__title">${escapeHtml(text.title)}</h3>
					<p class="ps-highlight__text">${escapeHtml(text.text)}</p>
				</article>`;
			})
			.join('');
	}

	const categories = Array.isArray(data.categories) ? data.categories : [];
	const articles = Array.isArray(data.articles) ? data.articles : [];
	const filtersMount = root.querySelector('[data-article-filters]');
	const articlesMount = root.querySelector('[data-articles-list]');
	let activeCategory = 'all';

	const getCategoryName = (id) => {
		const found = categories.find((item) => item.id === id);
		if (!found) return id;
		return found.i18n?.[contentLang] || found.i18n?.en || found.i18n?.th || id;
	};

	const renderArticles = () => {
		if (!articlesMount) return;
		const items = articles.filter((item) => activeCategory === 'all' || item.category === activeCategory);
		articlesMount.innerHTML = items.length
			? `<div class="ps-article-grid">${items
					.map((item) => {
						const text = localeCopy(item);
						const href = articleHref(item.id);
						return `<article class="ps-article-card">
							<a class="ps-article-card__media" href="${escapeHtml(href)}" tabindex="-1" aria-hidden="true">
								<img src="${escapeHtml(item.image)}" alt="" width="640" height="400" loading="lazy" decoding="async">
							</a>
							<div class="ps-article-card__body">
								<p class="ps-article-card__meta"><time datetime="${escapeHtml(item.date)}">${escapeHtml(item.date)}</time><span aria-hidden="true">·</span><span>${escapeHtml(getCategoryName(item.category))}</span></p>
								<h3 class="ps-article-card__title"><a href="${escapeHtml(href)}">${escapeHtml(text.title)}</a></h3>
								<p class="ps-article-card__excerpt">${escapeHtml(text.excerpt)}</p>
								<a class="text-link text-link--red" href="${escapeHtml(href)}">${escapeHtml(copy.readMore)}</a>
							</div>
						</article>`;
					})
					.join('')}</div>`
			: `<p class="ps-empty">${escapeHtml(copy.filterAll)}</p>`;
	};

	if (filtersMount) {
		filtersMount.innerHTML =
			`<button type="button" class="ps-filter is-active" data-category-filter="all">${escapeHtml(copy.filterAll)}</button>` +
			categories
				.map((item) => {
					const label = item.i18n?.[contentLang] || item.i18n?.en || item.i18n?.th || item.id;
					return `<button type="button" class="ps-filter" data-category-filter="${escapeHtml(item.id)}">${escapeHtml(label)}</button>`;
				})
				.join('');
		filtersMount.addEventListener('click', (event) => {
			const btn = event.target.closest('[data-category-filter]');
			if (!btn) return;
			activeCategory = btn.getAttribute('data-category-filter') || 'all';
			filtersMount.querySelectorAll('[data-category-filter]').forEach((el) => {
				el.classList.toggle('is-active', el === btn);
			});
			renderArticles();
		});
	}
	renderArticles();

	const partnersMount = root.querySelector('[data-global-partners]');
	if (partnersMount && Array.isArray(data.globalPartners)) {
		partnersMount.innerHTML = data.globalPartners
			.map((item) => {
				const text = localeCopy(item);
				return `<article class="ps-partner-card">
					<div class="ps-partner-card__logo">
						<img src="${escapeHtml(item.logo)}" alt="${escapeHtml(item.name)}" width="140" height="48" loading="lazy" decoding="async">
					</div>
					<h3 class="ps-partner-card__name">${escapeHtml(item.name)}</h3>
					<p class="ps-partner-card__text">${escapeHtml(text.text)}</p>
				</article>`;
			})
			.join('');
	}

	const momentsGrid = root.querySelector('[data-moments-grid]');
	if (momentsGrid && Array.isArray(data.moments)) {
		const igIcon = `
			<span class="ps-moment__ig" aria-hidden="true">
				<svg viewBox="0 0 24 24" width="24" height="24" focusable="false">
					<path fill="currentColor" d="M12 7.2A4.8 4.8 0 1 0 12 16.8 4.8 4.8 0 0 0 12 7.2zm0 7.9a3.1 3.1 0 1 1 0-6.2 3.1 3.1 0 0 1 0 6.2zm6.1-8.2a1.1 1.1 0 1 1-2.2 0 1.1 1.1 0 0 1 2.2 0zM12 4.4c-1.6 0-1.8 0-2.5.1-.7 0-1.1.1-1.5.3-.4.2-.8.4-1.1.7-.3.3-.5.7-.7 1.1-.2.4-.3.8-.3 1.5 0 .7-.1.9-.1 2.5s0 1.8.1 2.5c0 .7.1 1.1.3 1.5.2.4.4.8.7 1.1.3.3.7.5 1.1.7.4.2.8.3 1.5.3.7 0 .9.1 2.5.1s1.8 0 2.5-.1c.7 0 1.1-.1 1.5-.3.4-.2.8-.4 1.1-.7.3-.3.5-.7.7-1.1.2-.4.3-.8.3-1.5 0-.7.1-.9.1-2.5s0-1.8-.1-2.5c0-.7-.1-1.1-.3-1.5a3 3 0 0 0-.7-1.1 3 3 0 0 0-1.1-.7c-.4-.2-.8-.3-1.5-.3-.7 0-.9-.1-2.5-.1zm0 1.5c1.6 0 1.8 0 2.4.1.6 0 .9.1 1.1.2.3.1.5.2.7.4.2.2.3.4.4.7.1.2.2.5.2 1.1 0 .6.1.8.1 2.4s0 1.8-.1 2.4c0 .6-.1.9-.2 1.1-.1.3-.2.5-.4.7-.2.2-.4.3-.7.4-.2.1-.5.2-1.1.2-.6 0-.8.1-2.4.1s-1.8 0-2.4-.1c-.6 0-.9-.1-1.1-.2a1.8 1.8 0 0 1-.7-.4 1.8 1.8 0 0 1-.4-.7c-.1-.2-.2-.5-.2-1.1 0-.6-.1-.8-.1-2.4s0-1.8.1-2.4c0-.6.1-.9.2-1.1.1-.3.2-.5.4-.7.2-.2.4-.3.7-.4.2-.1.5-.2 1.1-.2.6 0 .8-.1 2.4-.1z"/>
				</svg>
			</span>`;

		momentsGrid.innerHTML = data.moments
			.slice(0, 11)
			.map((item) => {
				const text = localeCopy(item);
				return `<a class="ps-moment" href="${escapeHtml(item.url)}" target="_blank" rel="noopener noreferrer">
					<img src="${escapeHtml(item.image)}" alt="" width="800" height="800" loading="lazy" decoding="async">
					${igIcon}
					<span class="ps-moment__meta">
						<span class="ps-moment__handle">${escapeHtml(item.handle)}</span>
						<span class="ps-moment__caption">${escapeHtml(text.caption)}</span>
						<span class="ps-moment__cta">${escapeHtml(copy.viewOnIg)}</span>
					</span>
				</a>`;
			})
			.join('');
	}
})();
