(() => {
	'use strict';

	const root = document.querySelector('[data-about-page]');
	if (!root) return;

	const site = window.yokohamaSite || { contentLang: 'th' };
	const contentLang = site.contentLang || 'th';
	const data = window.yokohamaAbout || {};
	const localeCopy = (item) => (item && item.i18n && (item.i18n[contentLang] || item.i18n.en || item.i18n.th)) || {};

	const copies = {
		th: {
			pageTitle: 'เกี่ยวกับโยโกฮาม่า — โยโกฮาม่า เอเชีย',
			home: 'หน้าแรก',
			about: 'เกี่ยวกับเรา',
			aboutYokohama: 'เกี่ยวกับโยโกฮาม่า',
			heroEyebrow: 'Yokohama Asia',
			heroTitle: 'ขับเคลื่อนด้วยสมรรถนะ ความเชื่อมั่น และนวัตกรรม',
			heroLead: 'เรื่องราวของโยโกฮาม่าในเอเชีย — จากโรงงานสู่ท้องถนนทุกประเทศในเครือข่ายของเรา',
			overviewEyebrow: 'Company Overview',
			overviewTitle: 'แบรนด์ที่พิสูจน์บนท้องถนน',
			overviewText:
				'โยโกฮาม่ามุ่งสร้างยางที่ตอบโจทย์ทั้งสมรรถนะ ความปลอดภัย และความยั่งยืน เพื่อให้ผู้ขับในเอเชียมั่นใจในทุกเส้นทาง ไม่ว่าจะเป็นการใช้งานในเมือง ทริปทางไกล หรือสภาพอากาศที่ท้าทาย',
			overviewStat1Label: 'ปีแห่งประสบการณ์',
			overviewStat1Value: '100+',
			overviewStat2Label: 'ตระกูลผลิตภัณฑ์',
			overviewStat2Value: 'ADVAN · GEOLANDAR · BLUEARTH',
			overviewStat3Label: 'ตลาดในเอเชีย',
			overviewStat3Value: 'TH · VN · PH · MY',
			timelineEyebrow: 'History',
			timelineTitle: 'ไทม์ไลน์บริษัท',
			timelineLead: 'เลือกดูเหตุการณ์สำคัญตามปี',
			filterAll: 'ทั้งหมด',
			partnersEyebrow: 'Global Partnership',
			partnersTitle: 'พันธมิตรระดับโลก',
			partnersLead: 'โลโก้พันธมิตรเลื่อนอัตโนมัติ',
			sustainEyebrow: 'Sustainability',
			sustainTitle: 'ขับเคลื่อนอย่างรับผิดชอบต่ออนาคต',
			sustainText: 'สำรวจแนวทางความยั่งยืนของโยโกฮาม่า ตั้งแต่วัสดุ การผลิต ไปจนถึงการใช้บนท้องถนน',
			sustainCta: 'ดู Sustainability',
			locationsEyebrow: 'Our Locations',
			locationsTitle: 'เครือข่ายในภูมิภาค',
			locationsLead: 'คลิกหมุดบนแผนที่เพื่อเปิดเว็บไซต์ของแต่ละประเทศ',
			visitSite: 'เปิดเว็บไซต์',
			momentsEyebrow: 'YOKOHAMA Moment',
			momentsTitle: 'โมเมนต์จาก Instagram ของลูกค้า',
			momentsLead: 'โพสต์จากชุมชนผู้ใช้โยโกฮาม่าที่เราคัดมาแสดงบนเว็บไซต์',
			viewOnIg: 'ดูบน Instagram',
		},
		en: {
			pageTitle: 'About Yokohama — Yokohama Asia',
			home: 'Home',
			about: 'About us',
			aboutYokohama: 'About Yokohama',
			heroEyebrow: 'Yokohama Asia',
			heroTitle: 'Driven by performance, trust and innovation',
			heroLead: 'The Yokohama story in Asia — from plant to every road across our network.',
			overviewEyebrow: 'Company Overview',
			overviewTitle: 'A brand proven on the road',
			overviewText:
				'Yokohama builds tyres for performance, safety and sustainability — so drivers across Asia can stay confident in the city, on long trips and in challenging weather.',
			overviewStat1Label: 'Years of experience',
			overviewStat1Value: '100+',
			overviewStat2Label: 'Product families',
			overviewStat2Value: 'ADVAN · GEOLANDAR · BLUEARTH',
			overviewStat3Label: 'Asia markets',
			overviewStat3Value: 'TH · VN · PH · MY',
			timelineEyebrow: 'History',
			timelineTitle: 'Company timeline',
			timelineLead: 'Filter key milestones by year',
			filterAll: 'All',
			partnersEyebrow: 'Global Partnership',
			partnersTitle: 'Global partners',
			partnersLead: 'Partner logos in an auto-sliding reel',
			sustainEyebrow: 'Sustainability',
			sustainTitle: 'Driving with responsibility for the future',
			sustainText: 'Explore Yokohama’s sustainability approach across materials, manufacturing and the road.',
			sustainCta: 'Explore Sustainability',
			locationsEyebrow: 'Our Locations',
			locationsTitle: 'Regional network',
			locationsLead: 'Click a map pin to open each country’s site',
			visitSite: 'Visit website',
			momentsEyebrow: 'YOKOHAMA Moment',
			momentsTitle: 'Customer Instagram moments',
			momentsLead: 'Selected posts from the Yokohama community, shown on this site',
			viewOnIg: 'View on Instagram',
		},
		vn: {
			pageTitle: 'Về Yokohama — Yokohama Asia',
			home: 'Trang chủ',
			about: 'Về chúng tôi',
			aboutYokohama: 'Về Yokohama',
			heroEyebrow: 'Yokohama Asia',
			heroTitle: 'Dẫn dắt bởi hiệu suất, niềm tin và đổi mới',
			heroLead: 'Câu chuyện Yokohama tại châu Á — từ nhà máy tới mọi cung đường trong mạng lưới của chúng tôi.',
			overviewEyebrow: 'Company Overview',
			overviewTitle: 'Thương hiệu được chứng minh trên đường',
			overviewText:
				'Yokohama tạo ra lốp cho hiệu suất, an toàn và bền vững — giúp người lái khắp châu Á tự tin trong phố, trên hành trình dài và khi thời tiết khắc nghiệt.',
			overviewStat1Label: 'Năm kinh nghiệm',
			overviewStat1Value: '100+',
			overviewStat2Label: 'Dòng sản phẩm',
			overviewStat2Value: 'ADVAN · GEOLANDAR · BLUEARTH',
			overviewStat3Label: 'Thị trường châu Á',
			overviewStat3Value: 'TH · VN · PH · MY',
			timelineEyebrow: 'History',
			timelineTitle: 'Dòng thời gian công ty',
			timelineLead: 'Lọc cột mốc theo năm',
			filterAll: 'Tất cả',
			partnersEyebrow: 'Global Partnership',
			partnersTitle: 'Đối tác toàn cầu',
			partnersLead: 'Logo đối tác trượt tự động',
			sustainEyebrow: 'Sustainability',
			sustainTitle: 'Lái xe có trách nhiệm với tương lai',
			sustainText: 'Khám phá hướng tiếp cận bền vững của Yokohama từ vật liệu, sản xuất đến đường chạy.',
			sustainCta: 'Xem Sustainability',
			locationsEyebrow: 'Our Locations',
			locationsTitle: 'Mạng lưới khu vực',
			locationsLead: 'Nhấn ghim trên bản đồ để mở trang của từng quốc gia',
			visitSite: 'Mở website',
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

	document.title = copy.pageTitle;
	root.querySelectorAll('[data-i18n]').forEach((el) => {
		const key = el.getAttribute('data-i18n');
		if (key && typeof copy[key] === 'string') el.textContent = copy[key];
	});

	/* Hero media mode */
	const hero = root.querySelector('[data-about-hero]');
	const heroMedia = root.querySelector('[data-about-hero-media]');
	if (hero && heroMedia && data.hero) {
		const mode = data.hero.mode === 'video' ? 'video' : 'image';
		hero.dataset.mode = mode;
		if (mode === 'video') {
			heroMedia.innerHTML = `<iframe src="${escapeHtml(data.hero.video)}" title="Yokohama" loading="eager" allow="autoplay; encrypted-media; picture-in-picture" referrerpolicy="strict-origin-when-cross-origin" tabindex="-1"></iframe>`;
		} else {
			heroMedia.style.backgroundImage = `url('${data.hero.image}')`;
		}
	}

	/* Timeline filter */
	const yearFilters = root.querySelector('[data-timeline-filters]');
	const timelineList = root.querySelector('[data-timeline-list]');
	const timeline = Array.isArray(data.timeline) ? data.timeline.slice().sort((a, b) => a.year - b.year) : [];
	let activeYear = 'all';

	let timelineObserver = null;
	const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	const observeTimelineReveal = () => {
		if (!timelineList) return;
		if (timelineObserver) {
			timelineObserver.disconnect();
			timelineObserver = null;
		}

		const items = timelineList.querySelectorAll('.about-timeline__item');
		if (!items.length) return;

		if (reduceMotion || !('IntersectionObserver' in window)) {
			items.forEach((item) => item.classList.add('is-inview'));
			return;
		}

		timelineObserver = new IntersectionObserver(
			(entries) => {
				entries.forEach((entry) => {
					if (entry.isIntersecting) {
						entry.target.classList.add('is-inview');
						return;
					}
					/* Left via bottom of viewport = user scrolled up → reverse out */
					if (entry.boundingClientRect.top > 0) {
						entry.target.classList.remove('is-inview');
					}
				});
			},
			{
				threshold: 0.32,
				rootMargin: '0px 0px -10% 0px',
			}
		);

		items.forEach((item) => timelineObserver.observe(item));
	};

	const renderTimeline = () => {
		if (!timelineList) return;
		const items = timeline.filter((item) => activeYear === 'all' || String(item.year) === String(activeYear));
		timelineList.innerHTML = items
			.map((item, index) => {
				const text = localeCopy(item);
				const sideClass = index % 2 === 0 ? 'is-media-left' : 'is-media-right';
				return `
					<article class="about-timeline__item ${sideClass}" data-year="${escapeHtml(item.year)}">
						<div class="about-timeline__media">
							<img src="${escapeHtml(item.image)}" alt="" width="640" height="420" loading="lazy" decoding="async">
						</div>
						<div class="about-timeline__body">
							<p class="about-timeline__year">${escapeHtml(item.year)}</p>
							<h3 class="about-timeline__title">${escapeHtml(text.title)}</h3>
							<p class="about-timeline__text">${escapeHtml(text.text)}</p>
						</div>
					</article>`;
			})
			.join('');
		observeTimelineReveal();
	};

	if (yearFilters) {
		const years = [...new Set(timeline.map((item) => item.year))];
		yearFilters.innerHTML =
			`<button type="button" class="about-filter is-active" data-year-filter="all">${escapeHtml(copy.filterAll)}</button>` +
			years
				.map(
					(year) =>
						`<button type="button" class="about-filter" data-year-filter="${escapeHtml(year)}">${escapeHtml(year)}</button>`
				)
				.join('');
		yearFilters.addEventListener('click', (event) => {
			const btn = event.target.closest('[data-year-filter]');
			if (!btn) return;
			activeYear = btn.getAttribute('data-year-filter') || 'all';
			yearFilters.querySelectorAll('[data-year-filter]').forEach((el) => {
				el.classList.toggle('is-active', el === btn);
			});
			renderTimeline();
		});
	}
	renderTimeline();

	/* Partners marquee */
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

	/* Locations map */
	const mapPins = root.querySelector('[data-location-pins]');
	const locationPanel = root.querySelector('[data-location-panel]');
	if (mapPins && Array.isArray(data.locations)) {
		mapPins.innerHTML = data.locations
			.map((item) => {
				const text = localeCopy(item);
				return `<a class="about-map__pin" href="${escapeHtml(item.url)}" target="_blank" rel="noopener noreferrer" style="left:${item.x}%;top:${item.y}%" data-location-id="${escapeHtml(item.id)}" aria-label="${escapeHtml(text.name)}"><span></span></a>`;
			})
			.join('');

		const renderPanel = (item) => {
			if (!locationPanel || !item) return;
			const text = localeCopy(item);
			locationPanel.innerHTML = `
				<p class="about-map__country">${escapeHtml(text.name)}</p>
				<p class="about-map__city">${escapeHtml(text.city)}</p>
				<a class="btn btn--primary btn--small" href="${escapeHtml(item.url)}" target="_blank" rel="noopener noreferrer">${escapeHtml(copy.visitSite)}</a>`;
		};
		renderPanel(data.locations[0]);

		mapPins.addEventListener('mouseover', (event) => {
			const pin = event.target.closest('[data-location-id]');
			if (!pin) return;
			const item = data.locations.find((loc) => loc.id === pin.getAttribute('data-location-id'));
			renderPanel(item);
		});
		mapPins.addEventListener('focusin', (event) => {
			const pin = event.target.closest('[data-location-id]');
			if (!pin) return;
			const item = data.locations.find((loc) => loc.id === pin.getAttribute('data-location-id'));
			renderPanel(item);
		});
	}

	/* IG moments */
	const momentsGrid = root.querySelector('[data-moments-grid]');
	if (momentsGrid && Array.isArray(data.moments)) {
		momentsGrid.innerHTML = data.moments
			.map((item) => {
				const text = localeCopy(item);
				return `
					<a class="about-moment" href="${escapeHtml(item.url)}" target="_blank" rel="noopener noreferrer">
						<img src="${escapeHtml(item.image)}" alt="" width="640" height="800" loading="lazy" decoding="async">
						<span class="about-moment__meta">
							<span class="about-moment__handle">${escapeHtml(item.handle)}</span>
							<span class="about-moment__caption">${escapeHtml(text.caption)}</span>
							<span class="about-moment__cta">${escapeHtml(copy.viewOnIg)}</span>
						</span>
					</a>`;
			})
			.join('');
	}
})();
