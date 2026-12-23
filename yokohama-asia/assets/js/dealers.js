(() => {
	'use strict';

	const root = document.querySelector('[data-dealers-page]');
	if (!root) return;

	const site = window.yokohamaSite || { market: 'th', label: 'Thailand', contentLang: 'th' };
	const market = site.market || 'th';
	const contentLang = site.contentLang || 'th';
	const params = new URLSearchParams(window.location.search);
	const dealersUrl =
		(window.yokohamaAsia && window.yokohamaAsia.dealersUrl) ||
		root.getAttribute('data-dealers-url') ||
		'preview-dealers';

	const formEl = root.querySelector('[data-dealers-form]');
	const qInput = root.querySelector('[data-dealers-q]');
	const provinceEl = root.querySelector('[data-dealers-province]');
	const countryEl = root.querySelector('[data-dealers-country]');
	const countEl = root.querySelector('[data-dealers-count]');
	const listEl = root.querySelector('[data-dealers-list]');
	const emptyEl = root.querySelector('[data-dealers-empty]');
	const mapEl = root.querySelector('[data-dealers-map]');
	const detailEl = root.querySelector('[data-dealers-detail]');
	const nearbyBtn = root.querySelector('[data-dealers-nearby]');
	const clearBtn = root.querySelector('[data-dealers-clear]');

	const copies = {
		th: {
			pageTitle: 'ค้นหาตัวแทนจำหน่าย — โยโกฮาม่า เอเชีย',
			home: 'หน้าแรก',
			dealers: 'ตัวแทนจำหน่าย',
			title: 'ค้นหาตัวแทนจำหน่ายใกล้คุณ',
			lead: 'ค้นหาจากจังหวัด เมือง รหัสไปรษณีย์ หรือชื่อ Dealer ภายใน Country Site ปัจจุบัน',
			country: 'ประเทศ',
			queryLabel: 'คำค้นหา',
			queryPlaceholder: 'จังหวัด, เมือง, รหัสไปรษณีย์ หรือชื่อร้าน',
			provinceLabel: 'จังหวัด / เมือง',
			allProvinces: 'ทุกจังหวัด / เมือง',
			search: 'ค้นหา',
			nearby: 'ใช้ตำแหน่งปัจจุบัน',
			clear: 'ล้าง',
			loading: 'กำลังโหลด...',
			mapLabel: 'แผนที่ตัวแทนจำหน่าย',
			yourLocation: 'ตำแหน่งของคุณ',
			results: (n) => `พบ ${n} แห่ง`,
			noResults: 'ไม่พบตัวแทนจำหน่ายที่ตรงกับคำค้นหา',
			tryAgain: 'ลองเปลี่ยนจังหวัด เมือง รหัสไปรษณีย์ หรือชื่อร้าน',
			distance: 'ระยะทาง',
			km: 'กม.',
			hours: 'เวลาเปิดทำการ',
			weekdays: 'จันทร์–ศุกร์',
			saturday: 'เสาร์',
			sunday: 'อาทิตย์',
			services: 'บริการ',
			phone: 'โทร.',
			directions: 'นำทางด้วย Google Maps',
			maps: 'Google Maps',
			select: 'ดูรายละเอียด',
			nearbyFail: 'ไม่สามารถอ่านตำแหน่งปัจจุบันได้ กรุณาอนุญาตการเข้าถึงตำแหน่ง',
			nearbyOk: 'จัดเรียงตามระยะทางจากตำแหน่งปัจจุบันแล้ว',
			closed: 'ปิด',
		},
		en: {
			pageTitle: 'Find a Dealer — Yokohama Asia',
			home: 'Home',
			dealers: 'Dealers',
			title: 'Find a dealer near you',
			lead: 'Search by province, city, postal code or dealer name within the current Country Site',
			country: 'Country',
			queryLabel: 'Search',
			queryPlaceholder: 'Province, city, postal code or store name',
			provinceLabel: 'Province / City',
			allProvinces: 'All provinces / cities',
			search: 'Search',
			nearby: 'Use my location',
			clear: 'Clear',
			loading: 'Loading...',
			mapLabel: 'Dealer map',
			yourLocation: 'Your location',
			results: (n) => `${n} locations found`,
			noResults: 'No dealers match your search',
			tryAgain: 'Try another province, city, postal code or dealer name',
			distance: 'Distance',
			km: 'km',
			hours: 'Opening hours',
			weekdays: 'Mon–Fri',
			saturday: 'Saturday',
			sunday: 'Sunday',
			services: 'Services',
			phone: 'Tel.',
			directions: 'Get directions with Google Maps',
			maps: 'Google Maps',
			select: 'View details',
			nearbyFail: 'Unable to read your location. Please allow location access.',
			nearbyOk: 'Sorted by distance from your current location',
			closed: 'Closed',
		},
		vn: {
			pageTitle: 'Tìm đại lý — Yokohama Asia',
			home: 'Trang chủ',
			dealers: 'Đại lý',
			title: 'Tìm đại lý gần bạn',
			lead: 'Tìm theo tỉnh, thành phố, mã bưu điện hoặc tên đại lý trong Country Site hiện tại',
			country: 'Quốc gia',
			queryLabel: 'Từ khóa',
			queryPlaceholder: 'Tỉnh, thành phố, mã bưu điện hoặc tên cửa hàng',
			provinceLabel: 'Tỉnh / Thành phố',
			allProvinces: 'Tất cả tỉnh / thành phố',
			search: 'Tìm kiếm',
			nearby: 'Dùng vị trí hiện tại',
			clear: 'Xóa',
			loading: 'Đang tải...',
			mapLabel: 'Bản đồ đại lý',
			yourLocation: 'Vị trí của bạn',
			results: (n) => `Tìm thấy ${n} địa điểm`,
			noResults: 'Không tìm thấy đại lý phù hợp',
			tryAgain: 'Thử đổi tỉnh, thành phố, mã bưu điện hoặc tên cửa hàng',
			distance: 'Khoảng cách',
			km: 'km',
			hours: 'Giờ mở cửa',
			weekdays: 'Thứ 2–Thứ 6',
			saturday: 'Thứ 7',
			sunday: 'Chủ nhật',
			services: 'Dịch vụ',
			phone: 'ĐT.',
			directions: 'Chỉ đường bằng Google Maps',
			maps: 'Google Maps',
			select: 'Xem chi tiết',
			nearbyFail: 'Không thể đọc vị trí hiện tại. Vui lòng cho phép truy cập vị trí.',
			nearbyOk: 'Đã sắp xếp theo khoảng cách từ vị trí hiện tại',
			closed: 'Đóng cửa',
		},
	};
	const copy = copies[contentLang] || copies.en;
	const locale = contentLang === 'th' ? 'th' : contentLang === 'vn' ? 'vi' : 'en';

	const applyStaticCopy = () => {
		if (document.title) document.title = copy.pageTitle;
		root.querySelectorAll('[data-i18n]').forEach((el) => {
			const key = el.getAttribute('data-i18n');
			if (key && typeof copy[key] === 'string') el.textContent = copy[key];
		});
		root.querySelectorAll('[data-i18n-placeholder]').forEach((el) => {
			const key = el.getAttribute('data-i18n-placeholder');
			if (key && typeof copy[key] === 'string') el.setAttribute('placeholder', copy[key]);
		});
		root.querySelectorAll('[data-i18n-aria]').forEach((el) => {
			const key = el.getAttribute('data-i18n-aria');
			if (key && typeof copy[key] === 'string') el.setAttribute('aria-label', copy[key]);
		});
		if (nearbyBtn) nearbyBtn.textContent = copy.nearby;
		if (clearBtn) clearBtn.textContent = copy.clear;
	};
	applyStaticCopy();

	const marketCenters = {
		th: { lat: 13.7563, lng: 100.5018, zoom: 6 },
		vn: { lat: 16.0, lng: 107.0, zoom: 5.5 },
		ph: { lat: 12.5, lng: 122.0, zoom: 5.5 },
		my: { lat: 4.2, lng: 109.5, zoom: 5.5 },
	};

	const allDealers = ((window.yokohamaDealersFromWp && window.yokohamaDealersFromWp.length)
		? window.yokohamaDealersFromWp
		: window.yokohamaDealers || [])
		.filter((item) => !item.markets || !item.markets.length || item.markets.includes(market))
		.map((item) => ({
			...item,
			url: item.url || `${dealersUrl}${dealersUrl.includes('?') ? '&' : '?'}id=${encodeURIComponent(item.id)}`,
			fullAddress: [item.address, item.city, item.province, item.postal].filter(Boolean).join(', '),
		}));

	let query = String(params.get('q') || '').trim();
	let province = String(params.get('province') || '').trim();
	let selectedId = String(params.get('id') || '').trim();
	let userCoords = null;
	let map = null;
	let markersLayer = null;
	let markerById = {};
	let userMarker = null;

	if (qInput) qInput.value = query;
	if (countryEl) countryEl.textContent = site.label || market.toUpperCase();

	const normalize = (value) =>
		String(value || '')
			.toLowerCase()
			.normalize('NFD')
			.replace(/[\u0300-\u036f]/g, '')
			.replace(/\s+/g, ' ')
			.trim();

	const escapeHtml = (value) =>
		String(value || '')
			.replace(/&/g, '&amp;')
			.replace(/</g, '&lt;')
			.replace(/>/g, '&gt;')
			.replace(/"/g, '&quot;');

	const haversineKm = (a, b) => {
		if (!a || !b) return null;
		const toRad = (deg) => (deg * Math.PI) / 180;
		const R = 6371;
		const dLat = toRad(b.lat - a.lat);
		const dLng = toRad(b.lng - a.lng);
		const lat1 = toRad(a.lat);
		const lat2 = toRad(b.lat);
		const h =
			Math.sin(dLat / 2) ** 2 +
			Math.cos(lat1) * Math.cos(lat2) * Math.sin(dLng / 2) ** 2;
		return R * 2 * Math.atan2(Math.sqrt(h), Math.sqrt(1 - h));
	};

	const formatKm = (km) => {
		if (km == null || Number.isNaN(km)) return '';
		if (km < 1) return `${Math.round(km * 1000)} m`;
		return `${km.toFixed(km < 10 ? 1 : 0)} ${copy.km}`;
	};

	const matchesQuery = (dealer, q) => {
		if (!q) return true;
		const haystack = normalize(
			[dealer.name, dealer.address, dealer.city, dealer.province, dealer.postal, ...(dealer.services || [])].join(' ')
		);
		return q
			.split(/\s+/)
			.filter(Boolean)
			.every((token) => haystack.includes(token));
	};

	const provinces = [...new Set(allDealers.map((item) => item.province).filter(Boolean))].sort((a, b) =>
		a.localeCompare(b, locale)
	);

	if (provinceEl) {
		provinceEl.innerHTML =
			`<option value="">${copy.allProvinces}</option>` +
			provinces.map((item) => `<option value="${escapeHtml(item)}">${escapeHtml(item)}</option>`).join('');
		provinceEl.value = province;
	}

	const filteredDealers = () => {
		const qNorm = normalize(query);
		let list = allDealers.filter((dealer) => {
			if (province && dealer.province !== province) return false;
			return matchesQuery(dealer, qNorm);
		});

		list = list.map((dealer) => {
			const distanceKm = userCoords ? haversineKm(userCoords, { lat: dealer.lat, lng: dealer.lng }) : null;
			return { ...dealer, distanceKm };
		});

		if (userCoords) {
			list.sort((a, b) => (a.distanceKm ?? 99999) - (b.distanceKm ?? 99999));
		} else {
			list.sort((a, b) => a.name.localeCompare(b.name, locale));
		}
		return list;
	};

	const googleMapsUrl = (dealer) =>
		`https://www.google.com/maps/dir/?api=1&destination=${encodeURIComponent(`${dealer.lat},${dealer.lng}`)}`;

	const googleMapsPlaceUrl = (dealer) =>
		`https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(`${dealer.lat},${dealer.lng}`)}`;

	const renderHours = (hours = {}) => `
		<ul class="dealer-hours">
			<li><span>${copy.weekdays}</span><strong>${escapeHtml(hours.weekdays || '—')}</strong></li>
			<li><span>${copy.saturday}</span><strong>${escapeHtml(hours.saturday || '—')}</strong></li>
			<li><span>${copy.sunday}</span><strong>${escapeHtml(hours.sunday || copy.closed)}</strong></li>
		</ul>`;

	const renderServices = (services = []) =>
		services.length
			? `<ul class="dealer-services">${services.map((item) => `<li>${escapeHtml(item)}</li>`).join('')}</ul>`
			: '';

	const renderCard = (dealer) => {
		const active = dealer.id === selectedId ? ' is-active' : '';
		const distance =
			dealer.distanceKm != null
				? `<p class="dealer-card__distance">${copy.distance}: <strong>${formatKm(dealer.distanceKm)}</strong></p>`
				: '';
		return `
			<article class="dealer-card${active}" data-dealer-id="${escapeHtml(dealer.id)}" tabindex="0">
				<div class="dealer-card__top">
					<h2 class="dealer-card__title">${escapeHtml(dealer.name)}</h2>
					${distance}
				</div>
				<p class="dealer-card__address">${escapeHtml(dealer.fullAddress)}</p>
				<p class="dealer-card__phone">${copy.phone} <a href="tel:${escapeHtml(String(dealer.phone).replace(/\s+/g, ''))}">${escapeHtml(dealer.phone)}</a></p>
				<p class="dealer-card__hours-preview">${copy.hours}: ${escapeHtml(dealer.hours?.weekdays || '—')}</p>
				<div class="dealer-card__actions">
					<button type="button" class="btn btn--outline-red btn--small" data-dealer-select="${escapeHtml(dealer.id)}">${copy.select}</button>
					<a class="text-link text-link--red" href="${googleMapsUrl(dealer)}" target="_blank" rel="noopener noreferrer">${copy.directions}</a>
				</div>
			</article>`;
	};

	const renderDetail = (dealer) => {
		if (!detailEl) return;
		if (!dealer) {
			detailEl.hidden = true;
			detailEl.innerHTML = '';
			return;
		}
		detailEl.hidden = false;
		detailEl.innerHTML = `
			<div class="dealer-detail__inner">
				<button type="button" class="dealer-detail__close" data-dealer-detail-close aria-label="Close">×</button>
				<p class="dealer-detail__eyebrow">${escapeHtml(dealer.city)} · ${escapeHtml(dealer.province)}</p>
				<h2 class="dealer-detail__title">${escapeHtml(dealer.name)}</h2>
				${
					dealer.distanceKm != null
						? `<p class="dealer-detail__distance">${copy.distance}: <strong>${formatKm(dealer.distanceKm)}</strong></p>`
						: ''
				}
				<p class="dealer-detail__address">${escapeHtml(dealer.fullAddress)}</p>
				<p class="dealer-detail__phone">${copy.phone} <a href="tel:${escapeHtml(String(dealer.phone).replace(/\s+/g, ''))}">${escapeHtml(dealer.phone)}</a></p>
				${dealer.email ? `<p class="dealer-detail__email"><a href="mailto:${escapeHtml(dealer.email)}">${escapeHtml(dealer.email)}</a></p>` : ''}
				<div class="dealer-detail__block">
					<h3>${copy.hours}</h3>
					${renderHours(dealer.hours)}
				</div>
				<div class="dealer-detail__block">
					<h3>${copy.services}</h3>
					${renderServices(dealer.services)}
				</div>
				<div class="dealer-detail__cta">
					<a class="btn btn--primary" href="${googleMapsUrl(dealer)}" target="_blank" rel="noopener noreferrer">${copy.directions}</a>
					<a class="btn btn--outline" href="${googleMapsPlaceUrl(dealer)}" target="_blank" rel="noopener noreferrer">${copy.maps}</a>
				</div>
			</div>`;
	};

	const ensureMap = () => {
		if (!mapEl || map || typeof window.L === 'undefined') return;
		const center = marketCenters[market] || marketCenters.th;
		map = window.L.map(mapEl, { scrollWheelZoom: false }).setView([center.lat, center.lng], center.zoom);
		window.L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
			attribution: '&copy; OpenStreetMap',
			maxZoom: 19,
		}).addTo(map);
		markersLayer = window.L.layerGroup().addTo(map);
		window.setTimeout(() => map.invalidateSize(), 80);
	};

	const syncMap = (list) => {
		ensureMap();
		if (!map || !markersLayer) return;
		markersLayer.clearLayers();
		markerById = {};

		const bounds = [];
		list.forEach((dealer) => {
			if (dealer.lat == null || dealer.lng == null) return;
			const marker = window.L.marker([dealer.lat, dealer.lng], {
				title: dealer.name,
			});
			marker.bindPopup(
				`<strong>${escapeHtml(dealer.name)}</strong><br>${escapeHtml(dealer.city)}` +
					(dealer.distanceKm != null ? `<br>${copy.distance}: ${formatKm(dealer.distanceKm)}` : '')
			);
			marker.on('click', () => selectDealer(dealer.id, false));
			marker.addTo(markersLayer);
			markerById[dealer.id] = marker;
			bounds.push([dealer.lat, dealer.lng]);
		});

		if (userCoords) {
			if (userMarker) map.removeLayer(userMarker);
			userMarker = window.L.circleMarker([userCoords.lat, userCoords.lng], {
				radius: 8,
				color: '#c8102e',
				fillColor: '#c8102e',
				fillOpacity: 0.85,
			}).addTo(map);
			userMarker.bindPopup(copy.yourLocation);
			bounds.push([userCoords.lat, userCoords.lng]);
		}

		if (selectedId && markerById[selectedId]) {
			markerById[selectedId].openPopup();
			map.setView(markerById[selectedId].getLatLng(), Math.max(map.getZoom(), 13), { animate: true });
		} else if (bounds.length > 1) {
			map.fitBounds(bounds, { padding: [36, 36], maxZoom: 12 });
		} else if (bounds.length === 1) {
			map.setView(bounds[0], 13);
		} else {
			const center = marketCenters[market] || marketCenters.th;
			map.setView([center.lat, center.lng], center.zoom);
		}
	};

	const updateUrl = () => {
		const url = new URL(window.location.href);
		if (query) url.searchParams.set('q', query);
		else url.searchParams.delete('q');
		if (province) url.searchParams.set('province', province);
		else url.searchParams.delete('province');
		if (selectedId) url.searchParams.set('id', selectedId);
		else url.searchParams.delete('id');
		window.history.replaceState({}, '', url);
	};

	const selectDealer = (id, scrollList = true) => {
		selectedId = id || '';
		const list = filteredDealers();
		const dealer = list.find((item) => item.id === selectedId) || allDealers.find((item) => item.id === selectedId) || null;
		renderDetail(dealer);
		updateUrl();
		render(false);

		if (dealer && map && markerById[dealer.id]) {
			map.setView([dealer.lat, dealer.lng], 14, { animate: true });
			markerById[dealer.id].openPopup();
		}

		if (scrollList && listEl) {
			const card = listEl.querySelector(`[data-dealer-id="${CSS.escape(selectedId)}"]`);
			card?.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
		}
	};

	const render = (syncMarkers = true) => {
		const list = filteredDealers();
		if (countEl) countEl.textContent = copy.results(list.length);

		if (!list.length) {
			if (listEl) listEl.innerHTML = '';
			if (emptyEl) {
				emptyEl.hidden = false;
				emptyEl.innerHTML = `<p>${copy.noResults}</p><p>${copy.tryAgain}</p>`;
			}
			renderDetail(null);
			if (syncMarkers) syncMap([]);
			return;
		}

		if (emptyEl) emptyEl.hidden = true;
		if (listEl) listEl.innerHTML = list.map(renderCard).join('');

		if (selectedId && !list.some((item) => item.id === selectedId)) {
			selectedId = list[0].id;
		} else if (!selectedId) {
			selectedId = list[0].id;
		}

		const active = list.find((item) => item.id === selectedId) || list[0];
		renderDetail(active);
		if (syncMarkers) syncMap(list);
	};

	formEl?.addEventListener('submit', (event) => {
		event.preventDefault();
		query = String(qInput?.value || '').trim();
		province = String(provinceEl?.value || '').trim();
		selectedId = '';
		updateUrl();
		render();
	});

	provinceEl?.addEventListener('change', () => {
		province = String(provinceEl.value || '').trim();
		selectedId = '';
		updateUrl();
		render();
	});

	clearBtn?.addEventListener('click', () => {
		query = '';
		province = '';
		selectedId = '';
		userCoords = null;
		if (qInput) qInput.value = '';
		if (provinceEl) provinceEl.value = '';
		updateUrl();
		render();
	});

	nearbyBtn?.addEventListener('click', () => {
		if (!navigator.geolocation) {
			window.alert(copy.nearbyFail);
			return;
		}
		nearbyBtn.disabled = true;
		navigator.geolocation.getCurrentPosition(
			(position) => {
				userCoords = {
					lat: position.coords.latitude,
					lng: position.coords.longitude,
				};
				nearbyBtn.disabled = false;
				selectedId = '';
				render();
				if (countEl) countEl.textContent = `${copy.results(filteredDealers().length)} · ${copy.nearbyOk}`;
			},
			() => {
				nearbyBtn.disabled = false;
				window.alert(copy.nearbyFail);
			},
			{ enableHighAccuracy: true, timeout: 10000 }
		);
	});

	listEl?.addEventListener('click', (event) => {
		const selectBtn = event.target.closest('[data-dealer-select]');
		const card = event.target.closest('[data-dealer-id]');
		if (selectBtn) {
			selectDealer(selectBtn.getAttribute('data-dealer-select'));
			return;
		}
		if (card && !event.target.closest('a')) {
			selectDealer(card.getAttribute('data-dealer-id'));
		}
	});

	listEl?.addEventListener('keydown', (event) => {
		if (event.key !== 'Enter' && event.key !== ' ') return;
		const card = event.target.closest('[data-dealer-id]');
		if (!card) return;
		event.preventDefault();
		selectDealer(card.getAttribute('data-dealer-id'));
	});

	detailEl?.addEventListener('click', (event) => {
		if (event.target.closest('[data-dealer-detail-close]')) {
			selectedId = '';
			updateUrl();
			renderDetail(null);
			listEl?.querySelectorAll('.dealer-card.is-active').forEach((el) => el.classList.remove('is-active'));
		}
	});

	document.querySelector('[data-header]')?.classList.add('is-solid');

	const bootMap = () => {
		ensureMap();
		render();
	};

	if (typeof window.L !== 'undefined') {
		bootMap();
	} else {
		const wait = window.setInterval(() => {
			if (typeof window.L === 'undefined') return;
			window.clearInterval(wait);
			bootMap();
		}, 50);
		window.setTimeout(() => {
			window.clearInterval(wait);
			render(false);
		}, 4000);
	}
})();
