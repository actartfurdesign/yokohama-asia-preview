(() => {
	'use strict';

	const root = document.querySelector('[data-tyre-regulation-page]');
	if (!root) return;

	const site = window.yokohamaSite || { contentLang: 'th' };
	const contentLang = site.contentLang || 'th';
	const data = window.yokohamaTyreRegulation || {};
	const localeCopy = (item) => (item && item.i18n && (item.i18n[contentLang] || item.i18n.en || item.i18n.th)) || {};
	const items = Array.isArray(data.items) ? data.items : [];
	const filters = data.filters || {};

	const copies = {
		th: {
			pageTitle: 'Tyre Regulation — โยโกฮาม่า เอเชีย',
			home: 'หน้าแรก',
			navTyreRegulation: 'Tyre Regulation',
			heroEyebrow: 'Tyre Regulation',
			heroTitle: 'ค้นหาฉลากยางและข้อมูลตามมาตรฐาน',
			heroLead: 'ค้นหาด้วย EAN / Article No., ขนาดยาง หรือชื่อรุ่น',
			searchEyebrow: 'Search',
			searchTitle: 'ค้นหาข้อมูลยาง',
			searchLead: 'เลือกวิธีค้นหา แล้วดู Label ของรายการที่เกี่ยวข้อง',
			tabEan: 'Search by EAN / Article No.',
			tabSize: 'Search by Tyre Size',
			tabName: 'Search by Tyre Name',
			eanLabel: 'EAN / Article Number',
			eanPlaceholder: 'เช่น 4968814930123 หรือ A052-2254517',
			nameLabel: 'ชื่อหรือรุ่นยาง',
			namePlaceholder: 'เช่น ADVAN Sport หรือ BluEarth',
			vehicle: 'Vehicle Type',
			season: 'Season',
			width: 'Tyre Width',
			aspect: 'Aspect Ratio',
			rim: 'Rim Diameter',
			loadSpeed: 'Load / Speed Index',
			any: 'ทั้งหมด',
			search: 'ค้นหา',
			reset: 'ล้างค่า',
			resultsTitle: 'ผลการค้นหา',
			resultsCount: 'พบ %n รายการ',
			empty: 'ไม่พบข้อมูลตามเงื่อนไขที่เลือก',
			viewLabel: 'ดู Label',
			ean: 'EAN',
			article: 'Article No.',
			size: 'Size',
			fuel: 'Fuel',
			wet: 'Wet grip',
			noise: 'Noise',
			snow: 'Snow',
			ice: 'Ice',
			labelTitle: 'Tyre Label',
			openPdf: 'เปิดไฟล์ PDF',
			close: 'ปิด',
		},
		en: {
			pageTitle: 'Tyre Regulation — Yokohama Asia',
			home: 'Home',
			navTyreRegulation: 'Tyre Regulation',
			heroEyebrow: 'Tyre Regulation',
			heroTitle: 'Find tyre labels and regulated information',
			heroLead: 'Search by EAN / Article No., tyre size or tyre name',
			searchEyebrow: 'Search',
			searchTitle: 'Search tyre information',
			searchLead: 'Choose a search mode and open the linked label',
			tabEan: 'Search by EAN / Article No.',
			tabSize: 'Search by Tyre Size',
			tabName: 'Search by Tyre Name',
			eanLabel: 'EAN / Article Number',
			eanPlaceholder: 'e.g. 4968814930123 or A052-2254517',
			nameLabel: 'Tyre name or model',
			namePlaceholder: 'e.g. ADVAN Sport or BluEarth',
			vehicle: 'Vehicle Type',
			season: 'Season',
			width: 'Tyre Width',
			aspect: 'Aspect Ratio',
			rim: 'Rim Diameter',
			loadSpeed: 'Load / Speed Index',
			any: 'All',
			search: 'Search',
			reset: 'Reset',
			resultsTitle: 'Results',
			resultsCount: '%n results found',
			empty: 'No tyres match your filters',
			viewLabel: 'View Label',
			ean: 'EAN',
			article: 'Article No.',
			size: 'Size',
			fuel: 'Fuel',
			wet: 'Wet grip',
			noise: 'Noise',
			snow: 'Snow',
			ice: 'Ice',
			labelTitle: 'Tyre Label',
			openPdf: 'Open PDF',
			close: 'Close',
		},
		vn: {
			pageTitle: 'Tyre Regulation — Yokohama Asia',
			home: 'Trang chủ',
			navTyreRegulation: 'Tyre Regulation',
			heroEyebrow: 'Tyre Regulation',
			heroTitle: 'Tìm nhãn lốp và thông tin theo quy định',
			heroLead: 'Tìm theo EAN / Article No., kích thước hoặc tên lốp',
			searchEyebrow: 'Search',
			searchTitle: 'Tìm thông tin lốp',
			searchLead: 'Chọn cách tìm rồi mở nhãn gắn với từng mã',
			tabEan: 'Search by EAN / Article No.',
			tabSize: 'Search by Tyre Size',
			tabName: 'Search by Tyre Name',
			eanLabel: 'EAN / Article Number',
			eanPlaceholder: 'vd. 4968814930123 hoặc A052-2254517',
			nameLabel: 'Tên hoặc dòng lốp',
			namePlaceholder: 'vd. ADVAN Sport hoặc BluEarth',
			vehicle: 'Vehicle Type',
			season: 'Season',
			width: 'Tyre Width',
			aspect: 'Aspect Ratio',
			rim: 'Rim Diameter',
			loadSpeed: 'Load / Speed Index',
			any: 'Tất cả',
			search: 'Tìm kiếm',
			reset: 'Xóa bộ lọc',
			resultsTitle: 'Kết quả',
			resultsCount: 'Tìm thấy %n mục',
			empty: 'Không có lốp khớp điều kiện',
			viewLabel: 'Xem Label',
			ean: 'EAN',
			article: 'Article No.',
			size: 'Size',
			fuel: 'Fuel',
			wet: 'Wet grip',
			noise: 'Noise',
			snow: 'Snow',
			ice: 'Ice',
			labelTitle: 'Tyre Label',
			openPdf: 'Mở PDF',
			close: 'Đóng',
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
	root.querySelectorAll('[data-i18n-placeholder]').forEach((el) => {
		const key = el.getAttribute('data-i18n-placeholder');
		if (key && typeof copy[key] === 'string') el.setAttribute('placeholder', copy[key]);
	});

	const hero = root.querySelector('[data-tr-hero]');
	const heroMedia = root.querySelector('[data-tr-hero-media]');
	if (hero && heroMedia && data.hero) {
		const mode = data.hero.mode === 'video' ? 'video' : 'image';
		hero.dataset.mode = mode;
		if (mode === 'video') {
			heroMedia.innerHTML = `<iframe src="${escapeHtml(data.hero.video)}" title="Tyre Regulation" loading="eager" allow="autoplay; encrypted-media; picture-in-picture" referrerpolicy="strict-origin-when-cross-origin" tabindex="-1"></iframe>`;
		} else {
			heroMedia.style.backgroundImage = `url('${data.hero.image}')`;
		}
	}

	const about = localeCopy(data.about || {});
	const aboutEyebrow = root.querySelector('[data-tr-about-eyebrow]');
	const aboutTitle = root.querySelector('[data-tr-about-title]');
	const aboutText = root.querySelector('[data-tr-about-text]');
	if (aboutEyebrow) aboutEyebrow.textContent = about.eyebrow || '';
	if (aboutTitle) aboutTitle.textContent = about.title || '';
	if (aboutText) aboutText.textContent = about.text || '';

	const fillSelect = (el, values, label) => {
		if (!el) return;
		el.innerHTML =
			`<option value="">${escapeHtml(label)}</option>` +
			values.map((value) => `<option value="${escapeHtml(value)}">${escapeHtml(value)}</option>`).join('');
	};

	fillSelect(root.querySelector('[name="vehicle"]'), filters.vehicles || [], copy.any);
	fillSelect(root.querySelector('[name="season"]'), filters.seasons || [], copy.any);
	fillSelect(root.querySelector('[name="width"]'), filters.widths || [], copy.any);
	fillSelect(root.querySelector('[name="aspect"]'), filters.aspects || [], copy.any);
	fillSelect(root.querySelector('[name="rim"]'), filters.rims || [], copy.any);
	fillSelect(root.querySelector('[name="loadSpeed"]'), filters.loadSpeeds || [], copy.any);

	const tabs = [...root.querySelectorAll('[data-tr-tab]')];
	const panels = [...root.querySelectorAll('[data-tr-panel]')];
	let activeMode = 'ean';

	const setMode = (mode) => {
		activeMode = mode;
		tabs.forEach((tab) => {
			const on = tab.getAttribute('data-tr-tab') === mode;
			tab.classList.toggle('is-active', on);
			tab.setAttribute('aria-selected', on ? 'true' : 'false');
		});
		panels.forEach((panel) => {
			panel.hidden = panel.getAttribute('data-tr-panel') !== mode;
		});
	};

	tabs.forEach((tab) => {
		tab.addEventListener('click', () => setMode(tab.getAttribute('data-tr-tab') || 'ean'));
	});
	setMode('ean');

	const resultsMount = root.querySelector('[data-tr-results]');
	const resultsMeta = root.querySelector('[data-tr-results-meta]');
	const modal = root.querySelector('[data-tr-label-modal]');
	const modalBody = root.querySelector('[data-tr-label-body]');

	const renderResults = (list) => {
		if (resultsMeta) {
			resultsMeta.textContent = copy.resultsCount.replace('%n', String(list.length));
		}
		if (!resultsMount) return;
		if (!list.length) {
			resultsMount.innerHTML = `<p class="tr-empty">${escapeHtml(copy.empty)}</p>`;
			return;
		}
		resultsMount.innerHTML = `<div class="tr-result-grid">${list
			.map(
				(item) => `<article class="tr-card" data-item-id="${escapeHtml(item.id)}">
					<div class="tr-card__media"><img src="${escapeHtml(item.image)}" alt="" width="320" height="220" loading="lazy" decoding="async"></div>
					<div class="tr-card__body">
						<p class="tr-card__family">${escapeHtml(item.family)} · ${escapeHtml(item.season)}</p>
						<h3 class="tr-card__title">${escapeHtml(item.name)}</h3>
						<p class="tr-card__meta">${escapeHtml(copy.size)}: ${escapeHtml(item.size)} · ${escapeHtml(item.loadSpeed)}</p>
						<p class="tr-card__meta">${escapeHtml(copy.ean)}: ${escapeHtml(item.ean)}</p>
						<p class="tr-card__meta">${escapeHtml(copy.article)}: ${escapeHtml(item.articleNo)}</p>
						<p class="tr-card__scores">${escapeHtml(copy.fuel)} ${escapeHtml(item.fuel)} · ${escapeHtml(copy.wet)} ${escapeHtml(item.wetGrip)} · ${escapeHtml(copy.noise)} ${escapeHtml(item.noise)}${item.snowGrip && item.snowGrip !== '—' ? ` · ${escapeHtml(copy.snow)} ${escapeHtml(item.snowGrip)}` : ''}${item.iceGrip && item.iceGrip !== '—' ? ` · ${escapeHtml(copy.ice)} ${escapeHtml(item.iceGrip)}` : ''}</p>
						<button type="button" class="btn btn--primary btn--small" data-tr-view-label data-item-id="${escapeHtml(item.id)}">${escapeHtml(copy.viewLabel)}</button>
					</div>
				</article>`
			)
			.join('')}</div>`;
	};

	const search = () => {
		let list = items.slice();
		if (activeMode === 'ean') {
			const q = String(root.querySelector('[name="eanQuery"]')?.value || '')
				.trim()
				.toLowerCase();
			list = q
				? list.filter(
						(item) =>
							String(item.ean).toLowerCase().includes(q) ||
							String(item.articleNo).toLowerCase().includes(q)
				  )
				: [];
		} else if (activeMode === 'name') {
			const q = String(root.querySelector('[name="nameQuery"]')?.value || '')
				.trim()
				.toLowerCase();
			list = q
				? list.filter(
						(item) =>
							String(item.name).toLowerCase().includes(q) ||
							String(item.family).toLowerCase().includes(q) ||
							String(item.productId).toLowerCase().includes(q)
				  )
				: [];
		} else {
			const vehicle = String(root.querySelector('[name="vehicle"]')?.value || '');
			const season = String(root.querySelector('[name="season"]')?.value || '');
			const width = String(root.querySelector('[name="width"]')?.value || '');
			const aspect = String(root.querySelector('[name="aspect"]')?.value || '');
			const rim = String(root.querySelector('[name="rim"]')?.value || '');
			const loadSpeed = String(root.querySelector('[name="loadSpeed"]')?.value || '');
			const hasAny = vehicle || season || width || aspect || rim || loadSpeed;
			list = hasAny
				? list.filter((item) => {
						if (vehicle && item.vehicle !== vehicle) return false;
						if (season && item.season !== season) return false;
						if (width && item.width !== width) return false;
						if (aspect && item.aspect !== aspect) return false;
						if (rim && item.rim !== rim) return false;
						if (loadSpeed && item.loadSpeed !== loadSpeed) return false;
						return true;
				  })
				: [];
		}
		renderResults(list);
	};

	root.querySelector('[data-tr-search]')?.addEventListener('click', search);
	root.querySelector('[data-tr-reset]')?.addEventListener('click', () => {
		root.querySelectorAll('[data-tr-panel] input, [data-tr-panel] select').forEach((el) => {
			el.value = '';
		});
		renderResults([]);
		if (resultsMeta) resultsMeta.textContent = copy.resultsCount.replace('%n', '0');
	});

	root.querySelectorAll('[data-tr-panel]').forEach((panel) => {
		panel.addEventListener('keydown', (event) => {
			if (event.key === 'Enter') {
				event.preventDefault();
				search();
			}
		});
	});

	const openLabel = (id) => {
		const item = items.find((row) => row.id === id);
		if (!item || !modal || !modalBody) return;
		const pdfBtn = item.labelPdf
			? `<a class="btn btn--primary" href="${escapeHtml(item.labelPdf)}" target="_blank" rel="noopener noreferrer">${escapeHtml(copy.openPdf)}</a>`
			: '';
		const labelMedia = item.labelImage
			? `<div class="tr-label-modal__media"><img src="${escapeHtml(item.labelImage)}" alt="Tyre label" width="640" height="800" loading="eager" decoding="async"></div>`
			: `<p class="tr-empty">${escapeHtml(copy.empty)}</p>`;
		modalBody.innerHTML = `
			<p class="tr-label-modal__name">${escapeHtml(item.name)} · ${escapeHtml(item.size)}</p>
			<p class="tr-label-modal__meta">${escapeHtml(copy.ean)}: ${escapeHtml(item.ean)} · ${escapeHtml(copy.article)}: ${escapeHtml(item.articleNo)}</p>
			<p class="tr-label-modal__meta">${escapeHtml(copy.fuel)} ${escapeHtml(item.fuel)} · ${escapeHtml(copy.wet)} ${escapeHtml(item.wetGrip)} · ${escapeHtml(copy.noise)} ${escapeHtml(item.noise)}${item.snowGrip ? ` · ${escapeHtml(copy.snow)} ${escapeHtml(item.snowGrip)}` : ''}${item.iceGrip ? ` · ${escapeHtml(copy.ice)} ${escapeHtml(item.iceGrip)}` : ''}</p>
			${labelMedia}
			<div class="tr-label-modal__actions">
				${pdfBtn}
				<button type="button" class="btn btn--light" data-tr-label-close>${escapeHtml(copy.close)}</button>
			</div>`;
		modal.hidden = false;
		document.body.classList.add('is-locked');
	};

	const closeLabel = () => {
		if (!modal) return;
		modal.hidden = true;
		document.body.classList.remove('is-locked');
	};

	resultsMount?.addEventListener('click', (event) => {
		const btn = event.target.closest('[data-tr-view-label]');
		if (!btn) return;
		openLabel(btn.getAttribute('data-item-id') || '');
	});

	root.querySelectorAll('[data-tr-label-close]').forEach((el) => el.addEventListener('click', closeLabel));
	modal?.addEventListener('click', (event) => {
		if (event.target.closest('[data-tr-label-close]')) closeLabel();
	});

	renderResults([]);
})();
