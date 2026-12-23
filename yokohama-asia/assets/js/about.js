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

	const overviewCopy = localeCopy(data.overview || {});
	const sustainCopy = localeCopy(data.sustainability || {});
	if (overviewCopy.title) {
		copy.overviewEyebrow = overviewCopy.eyebrow || copy.overviewEyebrow;
		copy.overviewTitle = overviewCopy.title;
		copy.overviewText = overviewCopy.text || copy.overviewText;
		copy.overviewStat1Value = overviewCopy.stat1Value || copy.overviewStat1Value;
		copy.overviewStat1Label = overviewCopy.stat1Label || copy.overviewStat1Label;
		copy.overviewStat2Value = overviewCopy.stat2Value || copy.overviewStat2Value;
		copy.overviewStat2Label = overviewCopy.stat2Label || copy.overviewStat2Label;
		copy.overviewStat3Value = overviewCopy.stat3Value || copy.overviewStat3Value;
		copy.overviewStat3Label = overviewCopy.stat3Label || copy.overviewStat3Label;
	}
	if (sustainCopy.title) {
		copy.sustainEyebrow = sustainCopy.eyebrow || copy.sustainEyebrow;
		copy.sustainTitle = sustainCopy.title;
		copy.sustainText = sustainCopy.text || copy.sustainText;
		copy.sustainCta = sustainCopy.cta || copy.sustainCta;
	}

	document.title = copy.pageTitle;
	root.querySelectorAll('[data-i18n]').forEach((el) => {
		const key = el.getAttribute('data-i18n');
		if (key && typeof copy[key] === 'string') el.textContent = copy[key];
	});

	const overviewVisual = root.querySelector('.about-overview__visual');
	if (overviewVisual && data.overview && data.overview.image) {
		overviewVisual.style.backgroundImage = `linear-gradient(145deg, rgba(10, 10, 10, 0.18), rgba(10, 10, 10, 0.45)), url("${escapeHtml(data.overview.image)}")`;
		overviewVisual.style.backgroundSize = 'cover';
		overviewVisual.style.backgroundPosition = 'center';
	}

	const sustainSection = root.querySelector('.about-sustain');
	if (sustainSection && data.sustainability && data.sustainability.image) {
		sustainSection.style.backgroundImage = `linear-gradient(100deg, rgba(8, 20, 14, 0.88) 10%, rgba(8, 20, 14, 0.45) 55%, rgba(8, 20, 14, 0.2) 100%), url("${escapeHtml(data.sustainability.image)}")`;
		sustainSection.style.backgroundSize = 'cover';
		sustainSection.style.backgroundPosition = 'center';
	}
	const sustainCta = root.querySelector('[data-i18n="sustainCta"]');
	if (sustainCta && data.sustainability && data.sustainability.ctaUrl) {
		sustainCta.setAttribute('href', data.sustainability.ctaUrl);
	}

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

	/* Partners marquee — pixel loop (avoids CSS % jump when images/gap change width) */
	const partnersTrack = root.querySelector('[data-partners-track]');
	if (partnersTrack && Array.isArray(data.partners) && data.partners.length) {
		const logos = data.partners
			.map(
				(item) => `
				<div class="about-partners__item" title="${escapeHtml(item.name)}">
					<img src="${escapeHtml(item.logo)}" alt="${escapeHtml(item.name)}" width="120" height="90" loading="eager" decoding="async">
				</div>`
			)
			.join('');
		const setHtml = `<div class="about-partners__set">${logos}</div>`;
		partnersTrack.innerHTML = setHtml + setHtml;

		const viewport = partnersTrack.parentElement;
		const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
		let loopWidth = 0;
		let offset = 0;
		let lastTs = 0;
		const speed = 48;

		const waitImages = () =>
			Promise.all(
				[...partnersTrack.querySelectorAll('img')].map(
					(img) =>
						img.complete
							? Promise.resolve()
							: new Promise((resolve) => {
									img.addEventListener('load', resolve, { once: true });
									img.addEventListener('error', resolve, { once: true });
								})
				)
			);

		const measure = () => {
			const first = partnersTrack.querySelector('.about-partners__set');
			loopWidth = first ? first.getBoundingClientRect().width : 0;
			if (viewport) {
				while (loopWidth > 0 && partnersTrack.scrollWidth < viewport.clientWidth * 2 + 80) {
					partnersTrack.insertAdjacentHTML('beforeend', setHtml);
				}
				const again = partnersTrack.querySelector('.about-partners__set');
				loopWidth = again ? again.getBoundingClientRect().width : loopWidth;
			}
		};

		const tick = (ts) => {
			if (!loopWidth) {
				requestAnimationFrame(tick);
				return;
			}
			if (!lastTs) lastTs = ts;
			const dt = Math.min(0.05, (ts - lastTs) / 1000);
			lastTs = ts;
			offset += speed * dt;
			if (offset >= loopWidth) {
				offset -= loopWidth;
			}
			partnersTrack.style.transform = `translate3d(${-offset}px, 0, 0)`;
			requestAnimationFrame(tick);
		};

		waitImages().then(() => {
			measure();
			if (reduceMotion || !loopWidth) return;
			requestAnimationFrame(tick);
		});

		window.addEventListener(
			'resize',
			() => {
				const prev = loopWidth;
				measure();
				if (prev > 0 && loopWidth > 0) {
					offset = offset % loopWidth;
				}
			},
			{ passive: true }
		);
	}

	/* Locations — Leaflet (free) or Google Maps (optional key) */
	const mapCanvas = root.querySelector('[data-about-gmap]');
	const locationChips = root.querySelector('[data-location-chips]');
	const locationPanel = root.querySelector('[data-location-panel]');
	const locations = Array.isArray(data.locations) ? data.locations : [];

	if (mapCanvas && locations.length) {
		const mapsConfig = (window.yokohamaAsia && window.yokohamaAsia.googleMaps) || {};
		const mapsKey =
			mapsConfig.apiKey ||
			root.getAttribute('data-google-maps-key') ||
			new URLSearchParams(window.location.search).get('mapsKey') ||
			'';

		let activeId = locations[0].id;
		let gmap = null;
		let leafletMap = null;
		let leafletMarkers = {};
		let embedFrame = null;

		const mapsPlaceUrl = (item) =>
			`https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(`${item.lat},${item.lng}`)}`;

		const embedUrl = (item, zoom = 6) =>
			`https://maps.google.com/maps?q=${encodeURIComponent(`${item.lat},${item.lng}`)}&z=${zoom}&hl=${encodeURIComponent(contentLang)}&output=embed`;

		const renderPanel = (item) => {
			if (!locationPanel || !item) return;
			const text = localeCopy(item);
			const media = item.image
				? `<p class="about-map__photo"><img src="${escapeHtml(item.image)}" alt="" width="640" height="360" loading="lazy" decoding="async"></p>`
				: '';
			locationPanel.innerHTML = `
				${media}
				<p class="about-map__country">${escapeHtml(text.name)}</p>
				<p class="about-map__city">${escapeHtml(text.city)}</p>
				<div class="about-map__panel-actions">
					<a class="btn btn--primary btn--small" href="${escapeHtml(item.url)}" target="_blank" rel="noopener noreferrer">${escapeHtml(copy.visitSite)}</a>
					<a class="btn btn--outline btn--small" href="${escapeHtml(mapsPlaceUrl(item))}" target="_blank" rel="noopener noreferrer">Google Maps</a>
				</div>`;
		};

		const setActiveChip = (id) => {
			activeId = id;
			if (!locationChips) return;
			locationChips.querySelectorAll('[data-location-id]').forEach((chip) => {
				chip.classList.toggle('is-active', chip.getAttribute('data-location-id') === id);
			});
		};

		const selectLocation = (item, { pan = true } = {}) => {
			if (!item) return;
			setActiveChip(item.id);
			renderPanel(item);

			if (gmap && pan) {
				gmap.panTo({ lat: item.lat, lng: item.lng });
				gmap.setZoom(6);
			}

			if (leafletMap && pan) {
				leafletMap.setView([item.lat, item.lng], 6, { animate: true });
				const marker = leafletMarkers[item.id];
				if (marker && marker.openPopup) marker.openPopup();
			}

			if (embedFrame) {
				embedFrame.src = embedUrl(item, 6);
			}
		};

		if (locationChips) {
			locationChips.innerHTML = locations
				.map((item) => {
					const text = localeCopy(item);
					return `<button type="button" class="about-map__chip" data-location-id="${escapeHtml(item.id)}">${escapeHtml(text.name)}</button>`;
				})
				.join('');

			locationChips.addEventListener('click', (event) => {
				const chip = event.target.closest('[data-location-id]');
				if (!chip) return;
				const item = locations.find((loc) => loc.id === chip.getAttribute('data-location-id'));
				selectLocation(item);
			});
		}

		const loadGoogleMapsApi = (key) =>
			new Promise((resolve, reject) => {
				if (window.google && window.google.maps) {
					resolve(window.google.maps);
					return;
				}
				const callbackName = `__yaAboutGmapInit_${Date.now()}`;
				window[callbackName] = () => {
					resolve(window.google.maps);
					try {
						delete window[callbackName];
					} catch (err) {
						window[callbackName] = undefined;
					}
				};
				const script = document.createElement('script');
				script.async = true;
				script.defer = true;
				script.src = `https://maps.googleapis.com/maps/api/js?key=${encodeURIComponent(key)}&callback=${callbackName}`;
				script.onerror = () => reject(new Error('Google Maps failed to load'));
				document.head.appendChild(script);
			});

		const initGoogleMap = (maps) => {
			const bounds = new maps.LatLngBounds();
			gmap = new maps.Map(mapCanvas, {
				center: { lat: locations[0].lat, lng: locations[0].lng },
				zoom: 4,
				mapTypeControl: false,
				streetViewControl: false,
				fullscreenControl: true,
				gestureHandling: 'cooperative',
			});

			locations.forEach((item) => {
				const text = localeCopy(item);
				const position = { lat: item.lat, lng: item.lng };
				bounds.extend(position);
				const marker = new maps.Marker({
					map: gmap,
					position,
					title: text.name,
					icon: {
						path: maps.SymbolPath.CIRCLE,
						scale: 9,
						fillColor: '#c8102e',
						fillOpacity: 1,
						strokeColor: '#ffffff',
						strokeWeight: 2,
					},
				});
				marker.addListener('click', () => selectLocation(item, { pan: true }));
			});

			gmap.fitBounds(bounds, 48);
			selectLocation(locations[0], { pan: false });
		};

		const initLeafletMap = () => {
			if (typeof window.L === 'undefined') return false;

			mapCanvas.innerHTML = '';
			leafletMap = window.L.map(mapCanvas, {
				scrollWheelZoom: false,
			}).setView([locations[0].lat, locations[0].lng], 4);

			window.L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
				attribution: '&copy; OpenStreetMap',
				maxZoom: 19,
			}).addTo(leafletMap);

			const bounds = [];
			leafletMarkers = {};
			locations.forEach((item) => {
				const text = localeCopy(item);
				const marker = window.L.circleMarker([item.lat, item.lng], {
					radius: 9,
					color: '#ffffff',
					weight: 2,
					fillColor: '#c8102e',
					fillOpacity: 1,
				});
				marker.bindPopup(`<strong>${escapeHtml(text.name)}</strong><br>${escapeHtml(text.city)}`);
				marker.on('click', () => selectLocation(item, { pan: true }));
				marker.addTo(leafletMap);
				leafletMarkers[item.id] = marker;
				bounds.push([item.lat, item.lng]);
			});

			if (bounds.length > 1) {
				leafletMap.fitBounds(bounds, { padding: [48, 48], maxZoom: 5 });
			}
			window.setTimeout(() => leafletMap.invalidateSize(), 80);
			selectLocation(locations[0], { pan: false });
			return true;
		};

		const initEmbedMap = () => {
			mapCanvas.innerHTML = '';
			embedFrame = document.createElement('iframe');
			embedFrame.className = 'about-map__frame';
			embedFrame.title = 'Google Maps';
			embedFrame.loading = 'lazy';
			embedFrame.referrerPolicy = 'no-referrer-when-downgrade';
			embedFrame.allowFullscreen = true;
			embedFrame.src = embedUrl(locations[0], 4);
			mapCanvas.appendChild(embedFrame);
			selectLocation(locations[0], { pan: false });
		};

		if (mapsKey) {
			loadGoogleMapsApi(mapsKey)
				.then(initGoogleMap)
				.catch(() => {
					if (!initLeafletMap()) initEmbedMap();
				});
		} else if (!initLeafletMap()) {
			initEmbedMap();
		}
	}

	/* IG moments — masonry layout via CSS nth-child */
	const momentsGrid = root.querySelector('[data-moments-grid]');
	if (momentsGrid && Array.isArray(data.moments)) {
		const igIcon = `
			<span class="about-moment__ig" aria-hidden="true">
				<svg viewBox="0 0 24 24" width="24" height="24" focusable="false">
					<path fill="currentColor" d="M12 7.2A4.8 4.8 0 1 0 12 16.8 4.8 4.8 0 0 0 12 7.2zm0 7.9a3.1 3.1 0 1 1 0-6.2 3.1 3.1 0 0 1 0 6.2zm6.1-8.2a1.1 1.1 0 1 1-2.2 0 1.1 1.1 0 0 1 2.2 0zM12 4.4c-1.6 0-1.8 0-2.5.1-.7 0-1.1.1-1.5.3-.4.2-.8.4-1.1.7-.3.3-.5.7-.7 1.1-.2.4-.3.8-.3 1.5 0 .7-.1.9-.1 2.5s0 1.8.1 2.5c0 .7.1 1.1.3 1.5.2.4.4.8.7 1.1.3.3.7.5 1.1.7.4.2.8.3 1.5.3.7 0 .9.1 2.5.1s1.8 0 2.5-.1c.7 0 1.1-.1 1.5-.3.4-.2.8-.4 1.1-.7.3-.3.5-.7.7-1.1.2-.4.3-.8.3-1.5 0-.7.1-.9.1-2.5s0-1.8-.1-2.5c0-.7-.1-1.1-.3-1.5a3 3 0 0 0-.7-1.1 3 3 0 0 0-1.1-.7c-.4-.2-.8-.3-1.5-.3-.7 0-.9-.1-2.5-.1zm0 1.5c1.6 0 1.8 0 2.4.1.6 0 .9.1 1.1.2.3.1.5.2.7.4.2.2.3.4.4.7.1.2.2.5.2 1.1 0 .6.1.8.1 2.4s0 1.8-.1 2.4c0 .6-.1.9-.2 1.1-.1.3-.2.5-.4.7-.2.2-.4.3-.7.4-.2.1-.5.2-1.1.2-.6 0-.8.1-2.4.1s-1.8 0-2.4-.1c-.6 0-.9-.1-1.1-.2a1.8 1.8 0 0 1-.7-.4 1.8 1.8 0 0 1-.4-.7c-.1-.2-.2-.5-.2-1.1 0-.6-.1-.8-.1-2.4s0-1.8.1-2.4c0-.6.1-.9.2-1.1.1-.3.2-.5.4-.7.2-.2.4-.3.7-.4.2-.1.5-.2 1.1-.2.6 0 .8-.1 2.4-.1z"/>
				</svg>
			</span>`;

		momentsGrid.innerHTML = data.moments
			.slice(0, 11)
			.map((item) => {
				const text = localeCopy(item);
				return `
					<a class="about-moment" href="${escapeHtml(item.url)}" target="_blank" rel="noopener noreferrer">
						<img src="${escapeHtml(item.image)}" alt="" width="800" height="800" loading="lazy" decoding="async">
						${igIcon}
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
