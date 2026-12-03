(() => {
	'use strict';

	const root = document.querySelector('[data-media-page]');
	if (!root) return;

	const site = window.yokohamaSite || { contentLang: 'th' };
	const contentLang = site.contentLang || 'th';
	const data = window.yokohamaMedia || {};
	const localeCopy = (item) => (item && item.i18n && (item.i18n[contentLang] || item.i18n.en || item.i18n.th)) || {};
	const categories = Array.isArray(data.categories) ? data.categories : [];
	const articles = Array.isArray(data.articles) ? data.articles.slice() : [];
	const articleUrl =
		(window.yokohamaAsia && window.yokohamaAsia.mediaArticleUrl) ||
		root.getAttribute('data-article-url') ||
		'preview-media-article';

	const copies = {
		th: {
			pageTitle: 'สื่อ — โยโกฮาม่า เอเชีย',
			home: 'หน้าแรก',
			about: 'เกี่ยวกับเรา',
			aboutMedia: 'สื่อ',
			heroEyebrow: 'Media',
			heroTitle: 'ข่าวสาร กิจกรรม และเรื่องราวจากโยโกฮาม่า',
			heroLead: 'เลือกหมวดหมู่และเรียงตามวันที่จัดกิจกรรม',
			listEyebrow: 'Articles',
			listTitle: 'บทความทั้งหมด',
			listLead: 'คลิกแท็บหมวดหมู่เพื่อดูรายการที่เกี่ยวข้อง',
			filterAll: 'ทั้งหมด',
			sortLabel: 'เรียงตามวันที่',
			sortNewest: 'ใหม่สุด → เก่าสุด',
			sortOldest: 'เก่าสุด → ใหม่สุด',
			eventDate: 'วันที่จัดกิจกรรม',
			readMore: 'อ่านต่อ',
			empty: 'ไม่พบบทความในหมวดนี้',
		},
		en: {
			pageTitle: 'Media — Yokohama Asia',
			home: 'Home',
			about: 'About us',
			aboutMedia: 'Media',
			heroEyebrow: 'Media',
			heroTitle: 'News, events and stories from Yokohama',
			heroLead: 'Choose a category and sort by event date',
			listEyebrow: 'Articles',
			listTitle: 'All articles',
			listLead: 'Use category tabs to browse related stories',
			filterAll: 'All',
			sortLabel: 'Sort by date',
			sortNewest: 'Newest → Oldest',
			sortOldest: 'Oldest → Newest',
			eventDate: 'Event date',
			readMore: 'Read more',
			empty: 'No articles in this category',
		},
		vn: {
			pageTitle: 'Truyền thông — Yokohama Asia',
			home: 'Trang chủ',
			about: 'Về chúng tôi',
			aboutMedia: 'Truyền thông',
			heroEyebrow: 'Media',
			heroTitle: 'Tin tức, sự kiện và câu chuyện từ Yokohama',
			heroLead: 'Chọn danh mục và sắp xếp theo ngày sự kiện',
			listEyebrow: 'Articles',
			listTitle: 'Tất cả bài viết',
			listLead: 'Dùng tab danh mục để xem bài liên quan',
			filterAll: 'Tất cả',
			sortLabel: 'Sắp xếp theo ngày',
			sortNewest: 'Mới nhất → Cũ nhất',
			sortOldest: 'Cũ nhất → Mới nhất',
			eventDate: 'Ngày sự kiện',
			readMore: 'Đọc tiếp',
			empty: 'Không có bài trong danh mục này',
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

	const categoryName = (id) => {
		const found = categories.find((item) => item.id === id);
		return found ? found.i18n?.[contentLang] || found.i18n?.en || found.i18n?.th || id : id;
	};

	document.title = copy.pageTitle;
	root.querySelectorAll('[data-i18n]').forEach((el) => {
		const key = el.getAttribute('data-i18n');
		if (key && typeof copy[key] === 'string') el.textContent = copy[key];
	});

	const hero = root.querySelector('[data-media-hero]');
	const heroMedia = root.querySelector('[data-media-hero-media]');
	if (hero && heroMedia && data.hero) {
		const mode = data.hero.mode === 'video' ? 'video' : 'image';
		hero.dataset.mode = mode;
		if (mode === 'video') {
			heroMedia.innerHTML = `<iframe src="${escapeHtml(data.hero.video)}" title="Media" loading="eager" allow="autoplay; encrypted-media; picture-in-picture" referrerpolicy="strict-origin-when-cross-origin" tabindex="-1"></iframe>`;
		} else {
			heroMedia.style.backgroundImage = `url('${data.hero.image}')`;
		}
	}

	let activeCategory = 'all';
	let sortMode = 'newest';

	const tabsMount = root.querySelector('[data-media-tabs]');
	const sortSelect = root.querySelector('[data-media-sort]');
	const listMount = root.querySelector('[data-media-list]');

	if (sortSelect) {
		sortSelect.innerHTML = `
			<option value="newest">${escapeHtml(copy.sortNewest)}</option>
			<option value="oldest">${escapeHtml(copy.sortOldest)}</option>`;
		sortSelect.addEventListener('change', () => {
			sortMode = sortSelect.value || 'newest';
			renderList();
		});
	}

	if (tabsMount) {
		tabsMount.innerHTML =
			`<button type="button" class="media-tab is-active" data-media-category="all">${escapeHtml(copy.filterAll)}</button>` +
			categories
				.map((item) => {
					const label = item.i18n?.[contentLang] || item.i18n?.en || item.i18n?.th || item.id;
					return `<button type="button" class="media-tab" data-media-category="${escapeHtml(item.id)}">${escapeHtml(label)}</button>`;
				})
				.join('');
		tabsMount.addEventListener('click', (event) => {
			const btn = event.target.closest('[data-media-category]');
			if (!btn) return;
			activeCategory = btn.getAttribute('data-media-category') || 'all';
			tabsMount.querySelectorAll('[data-media-category]').forEach((el) => {
				el.classList.toggle('is-active', el === btn);
			});
			renderList();
		});
	}

	const renderList = () => {
		if (!listMount) return;
		let list = articles.filter((item) => activeCategory === 'all' || item.category === activeCategory);
		list = list.sort((a, b) => {
			const cmp = String(a.eventDate || '').localeCompare(String(b.eventDate || ''));
			return sortMode === 'oldest' ? cmp : -cmp;
		});

		if (!list.length) {
			listMount.innerHTML = `<p class="media-empty">${escapeHtml(copy.empty)}</p>`;
			return;
		}

		listMount.innerHTML = `<div class="media-grid">${list
			.map((item) => {
				const text = localeCopy(item);
				const href = articleHref(item.id);
				return `<article class="media-card">
					<a class="media-card__media" href="${escapeHtml(href)}" tabindex="-1" aria-hidden="true">
						<img src="${escapeHtml(item.image)}" alt="" width="720" height="450" loading="lazy" decoding="async">
					</a>
					<div class="media-card__body">
						<p class="media-card__meta">
							<span>${escapeHtml(categoryName(item.category))}</span>
							<span aria-hidden="true">·</span>
							<span>${escapeHtml(copy.eventDate)}: <time datetime="${escapeHtml(item.eventDate)}">${escapeHtml(item.eventDate)}</time></span>
						</p>
						<h3 class="media-card__title"><a href="${escapeHtml(href)}">${escapeHtml(text.title)}</a></h3>
						<p class="media-card__excerpt">${escapeHtml(text.excerpt)}</p>
						<a class="text-link text-link--red" href="${escapeHtml(href)}">${escapeHtml(copy.readMore)}</a>
					</div>
				</article>`;
			})
			.join('')}</div>`;
	};

	renderList();
})();
