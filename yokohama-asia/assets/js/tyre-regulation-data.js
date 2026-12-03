(() => {
	'use strict';

	const pdfSample = 'https://www.w3.org/WAI/ER/tests/xhtml/testfiles/resources/pdf/dummy.pdf';
	const labelImage =
		'https://images.unsplash.com/photo-1619642751034-765dfdf7c58e?auto=format&fit=crop&w=800&q=80';

	const seeds = [
		{
			id: 'advan-a052',
			name: 'ADVAN A052',
			family: 'ADVAN',
			vehicle: 'Car',
			season: 'Summer',
			image: 'https://www.yokohama.eu/wp-content/uploads/2025/07/514x323_ADVAN-A052Angle.png',
			sizes: [
				{ size: '225/45R17', loadSpeed: '94W', ean: '4968814930123', articleNo: 'A052-2254517' },
				{ size: '245/40R18', loadSpeed: '97Y', ean: '4968814930451', articleNo: 'A052-2454018' },
			],
		},
		{
			id: 'advan-sport-v107',
			name: 'ADVAN Sport V107',
			family: 'ADVAN',
			vehicle: 'Car',
			season: 'Summer',
			image: 'https://www.yokohama.eu/wp-content/uploads/2025/07/780x540_ADVAN.png',
			sizes: [
				{ size: '225/45R18', loadSpeed: '95Y', ean: '4968815011223', articleNo: 'V107-2254518' },
				{ size: '255/40R19', loadSpeed: '100Y', ean: '4968815011554', articleNo: 'V107-2554019' },
			],
		},
		{
			id: 'advan-v61',
			name: 'ADVAN V61',
			family: 'ADVAN',
			vehicle: 'SUV / Crossover',
			season: 'Summer',
			image: 'https://www.yokohama.eu/wp-content/uploads/2025/07/514x323_ADVAN-A052Angle.png',
			sizes: [
				{ size: '235/55R19', loadSpeed: '105V', ean: '4968815122334', articleNo: 'V61-2355519' },
				{ size: '255/45R20', loadSpeed: '105W', ean: '4968815122665', articleNo: 'V61-2554520' },
			],
		},
		{
			id: 'bluearth-gt-ae51',
			name: 'BluEarth-GT AE51',
			family: 'BLUEARTH',
			vehicle: 'Car',
			season: 'Summer',
			image: 'https://www.yokohama.eu/wp-content/uploads/2025/07/780x540_BLUEARTHx1.png',
			sizes: [
				{ size: '215/55R17', loadSpeed: '94V', ean: '4968815233445', articleNo: 'AE51-2155517' },
				{ size: '225/45R17', loadSpeed: '94W', ean: '4968815233776', articleNo: 'AE51-2254517' },
			],
		},
		{
			id: 'bluearth-4s-aw21',
			name: 'BluEarth-4S AW21',
			family: 'BLUEARTH',
			vehicle: 'Car',
			season: 'All Season',
			image: 'https://www.yokohama.eu/wp-content/uploads/2025/07/780x540_BLUEARTHx1.png',
			sizes: [
				{ size: '205/55R16', loadSpeed: '91V', ean: '4968815344556', articleNo: 'AW21-2055516' },
				{ size: '225/45R17', loadSpeed: '94V', ean: '4968815344887', articleNo: 'AW21-2254517' },
			],
		},
		{
			id: 'geolandar-at-g015',
			name: 'GEOLANDAR A/T G015',
			family: 'GEOLANDAR',
			vehicle: 'SUV / Crossover',
			season: 'All Season',
			image: 'https://www.yokohama.eu/wp-content/uploads/2025/07/780x540_GEOLANDAR.png',
			sizes: [
				{ size: '265/60R18', loadSpeed: '110H', ean: '4968815455667', articleNo: 'G015-2656018' },
				{ size: '265/65R17', loadSpeed: '112H', ean: '4968815455998', articleNo: 'G015-2656517' },
			],
		},
		{
			id: 'geolandar-cv-g058',
			name: 'GEOLANDAR CV G058',
			family: 'GEOLANDAR',
			vehicle: 'SUV / Crossover',
			season: 'Summer',
			image: 'https://www.yokohama.eu/wp-content/uploads/2025/07/780x540_GEOLANDAR.png',
			sizes: [
				{ size: '225/65R17', loadSpeed: '102H', ean: '4968815566778', articleNo: 'G058-2256517' },
				{ size: '235/60R18', loadSpeed: '103V', ean: '4968815566112', articleNo: 'G058-2356018' },
			],
		},
		{
			id: 'iceguard-ig60',
			name: 'iceGUARD iG60',
			family: 'iceGUARD',
			vehicle: 'Car',
			season: 'Winter',
			image: 'https://www.yokohama.eu/wp-content/uploads/2025/07/514x323_ADVAN-A052Angle.png',
			sizes: [
				{ size: '205/55R16', loadSpeed: '91Q', ean: '4968815677889', articleNo: 'IG60-2055516' },
				{ size: '225/45R17', loadSpeed: '94Q', ean: '4968815677223', articleNo: 'IG60-2254517' },
			],
		},
	];

	const parseSize = (size) => {
		const match = String(size || '').match(/^(\d+)\s*\/\s*(\d+)\s*R\s*(\d+)/i);
		if (!match) return { width: '', aspect: '', rim: '' };
		return { width: match[1], aspect: match[2], rim: match[3] };
	};

	const items = [];
	seeds.forEach((seed) => {
		(seed.sizes || []).forEach((row, index) => {
			const parsed = parseSize(row.size);
			items.push({
				id: `${seed.id}-${row.articleNo}`,
				productId: seed.id,
				name: seed.name,
				family: seed.family,
				vehicle: seed.vehicle,
				season: seed.season,
				size: row.size,
				width: parsed.width,
				aspect: parsed.aspect,
				rim: parsed.rim,
				loadSpeed: row.loadSpeed,
				ean: row.ean,
				articleNo: row.articleNo,
				image: seed.image,
				fuel: index % 2 === 0 ? 'B' : 'C',
				wetGrip: index % 2 === 0 ? 'A' : 'B',
				noise: index % 2 === 0 ? '70 dB' : '72 dB',
				labelImage,
				labelPdf: pdfSample,
			});
		});
	});

	const unique = (key) => [...new Set(items.map((item) => item[key]).filter(Boolean))].sort((a, b) => {
		const na = Number(a);
		const nb = Number(b);
		if (!Number.isNaN(na) && !Number.isNaN(nb)) return na - nb;
		return String(a).localeCompare(String(b));
	});

	window.yokohamaTyreRegulation = {
		hero: {
			mode: 'image',
			image:
				'https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?auto=format&fit=crop&w=1800&q=80',
			video: 'https://www.youtube.com/embed/aqz-KE-bpKQ?autoplay=1&mute=1&controls=0&loop=1&playlist=aqz-KE-bpKQ',
		},
		about: {
			i18n: {
				th: {
					eyebrow: 'Tyre Label',
					title: 'ข้อมูลฉลากยาง (Tyre Label)',
					text: 'Tyre Label แสดงข้อมูลสำคัญด้านประสิทธิภาพ เช่น ประสิทธิภาพเชื้อเพลิง การยึดเกาะบนพื้นเปียก และระดับเสียง เพื่อให้ผู้ใช้เปรียบเทียบและเลือกยางได้อย่างมั่นใจ หน้านี้ช่วยค้นหา Label ของแต่ละรหัสยางตามข้อมูลที่ผูกไว้ในระบบ',
				},
				en: {
					eyebrow: 'Tyre Label',
					title: 'About the Tyre Label',
					text: 'The Tyre Label shows key performance information such as fuel efficiency, wet grip and noise level so drivers can compare and choose with confidence. Use this page to find the label linked to each tyre SKU in the system.',
				},
				vn: {
					eyebrow: 'Tyre Label',
					title: 'Thông tin nhãn lốp (Tyre Label)',
					text: 'Tyre Label thể hiện thông tin hiệu suất quan trọng như tiết kiệm nhiên liệu, độ bám đường ướt và mức ồn để người dùng so sánh và chọn lốp tự tin hơn. Trang này giúp tìm nhãn gắn với từng mã lốp trong hệ thống.',
				},
			},
		},
		filters: {
			vehicles: unique('vehicle'),
			seasons: unique('season'),
			widths: unique('width'),
			aspects: unique('aspect'),
			rims: unique('rim'),
			loadSpeeds: unique('loadSpeed'),
		},
		items,
	};
})();
