(() => {
	'use strict';

	const root = document.querySelector('[data-sustainability-page]');
	if (!root) return;

	const site = window.yokohamaSite || { contentLang: 'th' };
	const contentLang = site.contentLang || 'th';
	const data = window.yokohamaSustainability || {};
	const localeCopy = (item) => (item && item.i18n && (item.i18n[contentLang] || item.i18n.en || item.i18n.th)) || {};

	const copies = {
		th: {
			pageTitle: 'Sustainability — โยโกฮาม่า เอเชีย',
			home: 'หน้าแรก',
			about: 'เกี่ยวกับเรา',
			navSustainability: 'Sustainability',
			heroEyebrow: 'Sustainability',
			heroTitle: 'ขับเคลื่อนอย่างรับผิดชอบต่อโลกและผู้คน',
			heroLead: 'รายละเอียดแนวทางความยั่งยืนของโยโกฮาม่า พร้อมไมล์สโตนสำคัญที่เราก้าวมา',
			detailEyebrow: 'Our Approach',
			detailTitle: 'ความยั่งยืนในทุกขั้นของวงจรยาง',
			detailText:
				'เรามุ่งลดผลกระทบต่อสิ่งแวดล้อมตั้งแต่การเลือกวัสดุ การผลิต ไปจนถึงการใช้งานบนท้องถนน โดยยังคงสมรรถนะและความปลอดภัยที่เป็นหัวใจของแบรนด์',
			pillarsTitle: 'เสาหลักของ Sustainability',
			milestonesEyebrow: 'Milestones',
			milestonesTitle: 'เหตุการณ์สำคัญ',
			milestonesLead: 'เลือกดูไมล์สโตนตามปี',
			filterAll: 'ทั้งหมด',
			reportsEyebrow: 'Reports',
			reportsTitle: 'Sustainability Report',
			reportsLead: 'ดาวน์โหลดรายงานความยั่งยืนในรูปแบบ PDF',
			openPdf: 'เปิด PDF',
		},
		en: {
			pageTitle: 'Sustainability — Yokohama Asia',
			home: 'Home',
			about: 'About us',
			navSustainability: 'Sustainability',
			heroEyebrow: 'Sustainability',
			heroTitle: 'Driving with responsibility for people and planet',
			heroLead: 'Yokohama’s sustainability approach and the milestones that mark our progress.',
			detailEyebrow: 'Our Approach',
			detailTitle: 'Sustainability across the tyre life cycle',
			detailText:
				'We work to reduce environmental impact from materials and manufacturing through to on-road use — without compromising the performance and safety at the heart of the brand.',
			pillarsTitle: 'Sustainability pillars',
			milestonesEyebrow: 'Milestones',
			milestonesTitle: 'Key milestones',
			milestonesLead: 'Filter milestones by year',
			filterAll: 'All',
			reportsEyebrow: 'Reports',
			reportsTitle: 'Sustainability Report',
			reportsLead: 'Download sustainability reports as PDF',
			openPdf: 'Open PDF',
		},
		vn: {
			pageTitle: 'Sustainability — Yokohama Asia',
			home: 'Trang chủ',
			about: 'Về chúng tôi',
			navSustainability: 'Sustainability',
			heroEyebrow: 'Sustainability',
			heroTitle: 'Lái xe có trách nhiệm với con người và hành tinh',
			heroLead: 'Cách tiếp cận bền vững của Yokohama cùng các cột mốc quan trọng.',
			detailEyebrow: 'Our Approach',
			detailTitle: 'Bền vững trong toàn vòng đời lốp',
			detailText:
				'Chúng tôi giảm tác động môi trường từ vật liệu, sản xuất đến sử dụng trên đường — mà không đánh đổi hiệu suất và an toàn vốn là cốt lõi thương hiệu.',
			pillarsTitle: 'Trụ cột Sustainability',
			milestonesEyebrow: 'Milestones',
			milestonesTitle: 'Cột mốc quan trọng',
			milestonesLead: 'Lọc cột mốc theo năm',
			filterAll: 'Tất cả',
			reportsEyebrow: 'Reports',
			reportsTitle: 'Sustainability Report',
			reportsLead: 'Tải báo cáo bền vững dạng PDF',
			openPdf: 'Mở PDF',
		},
	};
	const copy = copies[contentLang] || copies.en;
	const overviewCopy = (data.overview && data.overview.i18n && (data.overview.i18n[contentLang] || data.overview.i18n.en || data.overview.i18n.th)) || {};
	if (overviewCopy.eyebrow) copy.detailEyebrow = overviewCopy.eyebrow;
	if (overviewCopy.title) copy.detailTitle = overviewCopy.title;
	if (overviewCopy.text) copy.detailText = overviewCopy.text;
	if (overviewCopy.pillarsTitle) copy.pillarsTitle = overviewCopy.pillarsTitle;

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

	const hero = root.querySelector('[data-sustain-hero]');
	const heroMedia = root.querySelector('[data-sustain-hero-media]');
	if (hero && heroMedia && data.hero) {
		const mode = data.hero.mode === 'video' ? 'video' : 'image';
		hero.dataset.mode = mode;
		if (mode === 'video') {
			heroMedia.innerHTML = `<iframe src="${escapeHtml(data.hero.video)}" title="Yokohama Sustainability" loading="eager" allow="autoplay; encrypted-media; picture-in-picture" referrerpolicy="strict-origin-when-cross-origin" tabindex="-1"></iframe>`;
		} else {
			heroMedia.style.backgroundImage = `url('${data.hero.image}')`;
		}
	}

	const pillarsEl = root.querySelector('[data-sustain-pillars]');
	if (pillarsEl && Array.isArray(data.pillars)) {
		pillarsEl.innerHTML = data.pillars
			.map((item) => {
				const text = localeCopy(item);
				return `
					<article class="sustain-pillar">
						<div class="sustain-pillar__media">
							<img src="${escapeHtml(item.image)}" alt="" width="720" height="480" loading="lazy" decoding="async">
						</div>
						<div class="sustain-pillar__body">
							<h3 class="sustain-pillar__title">${escapeHtml(text.title)}</h3>
							<p class="sustain-pillar__text">${escapeHtml(text.text)}</p>
						</div>
					</article>`;
			})
			.join('');
	}

	const yearFilters = root.querySelector('[data-milestone-filters]');
	const listEl = root.querySelector('[data-milestone-list]');
	const milestones = Array.isArray(data.milestones) ? data.milestones.slice().sort((a, b) => a.year - b.year) : [];
	let activeYear = 'all';

	const renderMilestones = () => {
		if (!listEl) return;
		const items = milestones.filter((item) => activeYear === 'all' || String(item.year) === String(activeYear));
		listEl.innerHTML = items
			.map((item) => {
				const text = localeCopy(item);
				return `
					<article class="sustain-milestone">
						<div class="sustain-milestone__media">
							<img src="${escapeHtml(item.image)}" alt="" width="640" height="420" loading="lazy" decoding="async">
						</div>
						<div class="sustain-milestone__body">
							<p class="sustain-milestone__year">${escapeHtml(item.year)}</p>
							<h3 class="sustain-milestone__title">${escapeHtml(text.title)}</h3>
							<p class="sustain-milestone__text">${escapeHtml(text.text)}</p>
						</div>
					</article>`;
			})
			.join('');
	};

	if (yearFilters) {
		const years = [...new Set(milestones.map((item) => item.year))];
		yearFilters.innerHTML =
			`<button type="button" class="about-filter is-active" data-year-filter="all">${escapeHtml(copy.filterAll)}</button>` +
			years
				.map((year) => `<button type="button" class="about-filter" data-year-filter="${escapeHtml(year)}">${escapeHtml(year)}</button>`)
				.join('');
		yearFilters.addEventListener('click', (event) => {
			const btn = event.target.closest('[data-year-filter]');
			if (!btn) return;
			activeYear = btn.getAttribute('data-year-filter') || 'all';
			yearFilters.querySelectorAll('[data-year-filter]').forEach((el) => el.classList.toggle('is-active', el === btn));
			renderMilestones();
		});
	}
	renderMilestones();

	const reportsEl = root.querySelector('[data-sustain-reports]');
	const reports = Array.isArray(data.reports) ? data.reports.slice().sort((a, b) => (b.year || 0) - (a.year || 0)) : [];
	if (reportsEl) {
		if (!reports.length) {
			const section = reportsEl.closest('.sustain-reports');
			if (section) section.setAttribute('hidden', '');
		} else {
			reportsEl.innerHTML = reports
				.map((item) => {
					const text = localeCopy(item);
					const year = item.year ? `<p class="sustain-report__year">${escapeHtml(item.year)}</p>` : '';
					return `
						<article class="sustain-report">
							<div class="sustain-report__icon" aria-hidden="true">PDF</div>
							<div class="sustain-report__body">
								${year}
								<h3 class="sustain-report__title">${escapeHtml(text.title)}</h3>
								<p class="sustain-report__text">${escapeHtml(text.text)}</p>
								<a class="btn btn--primary btn--small" href="${escapeHtml(item.file)}" target="_blank" rel="noopener noreferrer">${escapeHtml(copy.openPdf)}</a>
							</div>
						</article>`;
				})
				.join('');
		}
	}
})();
