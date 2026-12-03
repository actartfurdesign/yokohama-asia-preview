(() => {
	'use strict';

	const root = document.querySelector('[data-corporate-page]');
	if (!root) return;

	const site = window.yokohamaSite || { contentLang: 'th' };
	const contentLang = site.contentLang || 'th';
	const data = window.yokohamaCorporate || {};
	const localeCopy = (item) => (item && item.i18n && (item.i18n[contentLang] || item.i18n.en || item.i18n.th)) || {};
	const articleUrl =
		(window.yokohamaAsia && window.yokohamaAsia.corporateArticleUrl) ||
		root.getAttribute('data-article-url') ||
		'preview-corporate-article';

	const copies = {
		th: {
			pageTitle: 'Corporate — โยโกฮาม่า เอเชีย',
			home: 'หน้าแรก',
			about: 'เกี่ยวกับเรา',
			navCorporate: 'Corporate',
			heroEyebrow: 'Corporate',
			heroTitle: 'ปรัชญาองค์กร เอกสาร และเรื่องราวของบริษัท',
			heroLead: 'สำรวจ Philosophy, Catalogue, พันธมิตร, Company Insights และบทความองค์กร',
			philosophyEyebrow: 'Philosophy',
			philosophyTitle: 'ปรัชญาองค์กร',
			philosophyLead: 'หลักคิดที่ขับเคลื่อนการทำงานของโยโกฮาม่า',
			catalogueEyebrow: 'Catalogue',
			catalogueTitle: 'แคตตาล็อก PDF',
			catalogueLead: 'กรองตามปีแล้วเปิดไฟล์ในแท็บใหม่',
			filterAll: 'ทั้งหมด',
			openPdf: 'เปิด PDF',
			partnersEyebrow: 'Global Partnership',
			partnersTitle: 'พันธมิตรระดับโลก',
			partnersLead: 'โลโก้พันธมิตรเลื่อนอัตโนมัติ',
			insightsEyebrow: 'Company Insights',
			insightsTitle: 'เอกสารเชิงลึกของบริษัท',
			insightsLead: 'กดเปิดไฟล์ PDF ในแท็บใหม่',
			articlesEyebrow: 'Articles',
			articlesTitle: 'บทความเกี่ยวกับบริษัท',
			articlesLead: 'เลือกอ่านรายละเอียดแต่ละบทความ',
			readMore: 'อ่านต่อ',
		},
		en: {
			pageTitle: 'Corporate — Yokohama Asia',
			home: 'Home',
			about: 'About us',
			navCorporate: 'Corporate',
			heroEyebrow: 'Corporate',
			heroTitle: 'Philosophy, documents and company stories',
			heroLead: 'Explore philosophy, catalogues, partners, company insights and corporate articles.',
			philosophyEyebrow: 'Philosophy',
			philosophyTitle: 'Corporate philosophy',
			philosophyLead: 'The principles that guide Yokohama’s work',
			catalogueEyebrow: 'Catalogue',
			catalogueTitle: 'PDF catalogues',
			catalogueLead: 'Filter by year and open files in a new tab',
			filterAll: 'All',
			openPdf: 'Open PDF',
			partnersEyebrow: 'Global Partnership',
			partnersTitle: 'Global partners',
			partnersLead: 'Partner logos in an auto-sliding reel',
			insightsEyebrow: 'Company Insights',
			insightsTitle: 'Company insight documents',
			insightsLead: 'Open each PDF in a new tab',
			articlesEyebrow: 'Articles',
			articlesTitle: 'Company articles',
			articlesLead: 'Open each article for full details',
			readMore: 'Read more',
		},
		vn: {
			pageTitle: 'Corporate — Yokohama Asia',
			home: 'Trang chủ',
			about: 'Về chúng tôi',
			navCorporate: 'Corporate',
			heroEyebrow: 'Corporate',
			heroTitle: 'Triết lý, tài liệu và câu chuyện công ty',
			heroLead: 'Khám phá philosophy, catalogue, đối tác, company insights và bài viết doanh nghiệp.',
			philosophyEyebrow: 'Philosophy',
			philosophyTitle: 'Triết lý doanh nghiệp',
			philosophyLead: 'Nguyên tắc dẫn dắt công việc của Yokohama',
			catalogueEyebrow: 'Catalogue',
			catalogueTitle: 'Catalogue PDF',
			catalogueLead: 'Lọc theo năm và mở file ở tab mới',
			filterAll: 'Tất cả',
			openPdf: 'Mở PDF',
			partnersEyebrow: 'Global Partnership',
			partnersTitle: 'Đối tác toàn cầu',
			partnersLead: 'Logo đối tác trượt tự động',
			insightsEyebrow: 'Company Insights',
			insightsTitle: 'Tài liệu insight của công ty',
			insightsLead: 'Mở từng file PDF ở tab mới',
			articlesEyebrow: 'Articles',
			articlesTitle: 'Bài viết về công ty',
			articlesLead: 'Mở từng bài để đọc chi tiết',
			readMore: 'Đọc thêm',
		},
	};
	const copy = copies[contentLang] || copies.en;

	const escapeHtml = (value) =>
		String(value || '')
			.replace(/&/g, '&amp;')
			.replace(/</g, '&lt;')
			.replace(/>/g, '&gt;')
			.replace(/"/g, '&quot;');

	document.title = copy.pageTitle;
	root.querySelectorAll('[data-i18n]').forEach((el) => {
		const key = el.getAttribute('data-i18n');
		if (key && typeof copy[key] === 'string') el.textContent = copy[key];
	});

	const hero = root.querySelector('[data-corporate-hero]');
	const heroMedia = root.querySelector('[data-corporate-hero-media]');
	if (hero && heroMedia && data.hero) {
		const mode = data.hero.mode === 'video' ? 'video' : 'image';
		hero.dataset.mode = mode;
		if (mode === 'video') {
			heroMedia.innerHTML = `<iframe src="${escapeHtml(data.hero.video)}" title="Yokohama Corporate" loading="eager" allow="autoplay; encrypted-media; picture-in-picture" referrerpolicy="strict-origin-when-cross-origin" tabindex="-1"></iframe>`;
		} else {
			heroMedia.style.backgroundImage = `url('${data.hero.image}')`;
		}
	}

	const philosophyEl = root.querySelector('[data-corporate-philosophy]');
	if (philosophyEl && Array.isArray(data.philosophy)) {
		philosophyEl.innerHTML = data.philosophy
			.map((item) => {
				const text = localeCopy(item);
				return `
					<article class="corp-philosophy">
						<div class="corp-philosophy__media"><img src="${escapeHtml(item.image)}" alt="" width="720" height="480" loading="lazy" decoding="async"></div>
						<div class="corp-philosophy__body">
							<h3 class="corp-philosophy__title">${escapeHtml(text.title)}</h3>
							<p class="corp-philosophy__text">${escapeHtml(text.text)}</p>
						</div>
					</article>`;
			})
			.join('');
	}

	const catalogueFilters = root.querySelector('[data-catalogue-filters]');
	const catalogueList = root.querySelector('[data-catalogue-list]');
	const catalogues = Array.isArray(data.catalogues) ? data.catalogues.slice().sort((a, b) => b.year - a.year) : [];
	let activeYear = 'all';

	const renderCatalogues = () => {
		if (!catalogueList) return;
		const items = catalogues.filter((item) => activeYear === 'all' || String(item.year) === String(activeYear));
		catalogueList.innerHTML = items
			.map((item) => {
				const text = localeCopy(item);
				return `
					<article class="corp-doc">
						<div class="corp-doc__cover"><img src="${escapeHtml(item.cover)}" alt="" width="480" height="640" loading="lazy" decoding="async"></div>
						<div class="corp-doc__body">
							<p class="corp-doc__year">${escapeHtml(item.year)}</p>
							<h3 class="corp-doc__title">${escapeHtml(text.title)}</h3>
							<p class="corp-doc__text">${escapeHtml(text.text)}</p>
							<a class="btn btn--outline btn--small" href="${escapeHtml(item.file)}" target="_blank" rel="noopener noreferrer">${escapeHtml(copy.openPdf)}</a>
						</div>
					</article>`;
			})
			.join('');
	};

	if (catalogueFilters) {
		const years = [...new Set(catalogues.map((item) => item.year))];
		catalogueFilters.innerHTML =
			`<button type="button" class="about-filter is-active" data-year-filter="all">${escapeHtml(copy.filterAll)}</button>` +
			years.map((year) => `<button type="button" class="about-filter" data-year-filter="${escapeHtml(year)}">${escapeHtml(year)}</button>`).join('');
		catalogueFilters.addEventListener('click', (event) => {
			const btn = event.target.closest('[data-year-filter]');
			if (!btn) return;
			activeYear = btn.getAttribute('data-year-filter') || 'all';
			catalogueFilters.querySelectorAll('[data-year-filter]').forEach((el) => el.classList.toggle('is-active', el === btn));
			renderCatalogues();
		});
	}
	renderCatalogues();

	const partnersTrack = root.querySelector('[data-partners-track]');
	if (partnersTrack && Array.isArray(data.partners)) {
		const logos = data.partners
			.map(
				(item) => `
				<div class="about-partners__item" title="${escapeHtml(item.name)}">
					<img src="${escapeHtml(item.logo)}" alt="${escapeHtml(item.name)}" width="120" height="40" loading="lazy" decoding="async">
				</div>`
			)
			.join('');
		partnersTrack.innerHTML = logos + logos;
	}

	const insightsEl = root.querySelector('[data-insights-list]');
	if (insightsEl && Array.isArray(data.insights)) {
		insightsEl.innerHTML = data.insights
			.map((item) => {
				const text = localeCopy(item);
				return `
					<article class="corp-insight">
						<div class="corp-insight__icon" aria-hidden="true">PDF</div>
						<div class="corp-insight__body">
							<h3 class="corp-insight__title">${escapeHtml(text.title)}</h3>
							<p class="corp-insight__text">${escapeHtml(text.text)}</p>
							<a class="btn btn--primary btn--small" href="${escapeHtml(item.file)}" target="_blank" rel="noopener noreferrer">${escapeHtml(copy.openPdf)}</a>
						</div>
					</article>`;
			})
			.join('');
	}

	const articlesEl = root.querySelector('[data-articles-list]');
	if (articlesEl && Array.isArray(data.articles)) {
		articlesEl.innerHTML = data.articles
			.map((item) => {
				const text = localeCopy(item);
				const href = `${articleUrl}${articleUrl.includes('?') ? '&' : '?'}id=${encodeURIComponent(item.id)}`;
				return `
					<article class="corp-article">
						<a class="corp-article__media" href="${escapeHtml(href)}"><img src="${escapeHtml(item.image)}" alt="" width="720" height="480" loading="lazy" decoding="async"></a>
						<div class="corp-article__body">
							<p class="corp-article__date">${escapeHtml(item.date)}</p>
							<h3 class="corp-article__title"><a href="${escapeHtml(href)}">${escapeHtml(text.title)}</a></h3>
							<p class="corp-article__excerpt">${escapeHtml(text.excerpt)}</p>
							<a class="text-link text-link--red" href="${escapeHtml(href)}">${escapeHtml(copy.readMore)}</a>
						</div>
					</article>`;
			})
			.join('');
	}
})();
