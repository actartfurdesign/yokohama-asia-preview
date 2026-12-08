(() => {
	'use strict';

	window.yokohamaAbout = {
		hero: {
			mode: 'image', // image | video
			image:
				'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=2000&q=80',
			video:
				'https://www.youtube.com/embed/CR_29vaUyPE?modestbranding=1&fs=0&autoplay=1&controls=0&mute=1&rel=0&iv_load_policy=3&playsinline=1',
		},
		timeline: [
			{
				id: '1917',
				year: 1917,
				image:
					'https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?auto=format&fit=crop&w=900&q=80',
				i18n: {
					th: {
						title: 'ก่อตั้ง Yokohama Rubber',
						text: 'เริ่มต้นเส้นทางจากโรงงานยางในญี่ปุ่น สู่แบรนด์สมรรถนะระดับโลก',
					},
					en: {
						title: 'Yokohama Rubber founded',
						text: 'From a rubber plant in Japan to a global performance brand.',
					},
					vn: {
						title: 'Thành lập Yokohama Rubber',
						text: 'Bắt đầu từ nhà máy cao su tại Nhật Bản trở thành thương hiệu toàn cầu.',
					},
				},
			},
			{
				id: '1969',
				year: 1969,
				image:
					'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=900&q=80',
				i18n: {
					th: {
						title: 'ADVAN เปิดตัว',
						text: 'ตระกูลยางสมรรถนะสูงที่กลายเป็นสัญลักษณ์ของการขับขี่ระดับพรีเมียม',
					},
					en: {
						title: 'ADVAN introduced',
						text: 'The high-performance family that became a symbol of premium driving.',
					},
					vn: {
						title: 'Ra mắt ADVAN',
						text: 'Dòng lốp hiệu suất cao trở thành biểu tượng trải nghiệm lái cao cấp.',
					},
				},
			},
			{
				id: '1998',
				year: 1998,
				image:
					'https://images.unsplash.com/photo-1511919884226-fd3cad34687c?auto=format&fit=crop&w=900&q=80',
				i18n: {
					th: {
						title: 'ขยายสู่ตลาดเอเชีย',
						text: 'เสริมเครือข่ายการผลิตและการจัดจำหน่ายในภูมิภาคเอเชียตะวันออกเฉียงใต้',
					},
					en: {
						title: 'Expansion across Asia',
						text: 'Strengthened manufacturing and distribution across Southeast Asia.',
					},
					vn: {
						title: 'Mở rộng tại châu Á',
						text: 'Tăng cường sản xuất và phân phối tại Đông Nam Á.',
					},
				},
			},
			{
				id: '2015',
				year: 2015,
				image:
					'https://images.unsplash.com/photo-1449965408869-eaa3f722e40d?auto=format&fit=crop&w=900&q=80',
				i18n: {
					th: {
						title: 'BLUEARTH เพื่อทุกวัน',
						text: 'มุ่งเน้นความนุ่มนวล ประหยัดพลังงาน และความยั่งยืนสำหรับการใช้งานประจำวัน',
					},
					en: {
						title: 'BLUEARTH for everyday',
						text: 'Focused on comfort, efficiency and sustainability for daily driving.',
					},
					vn: {
						title: 'BLUEARTH cho mọi ngày',
						text: 'Tập trung vào sự êm ái, tiết kiệm và bền vững cho hành trình hằng ngày.',
					},
				},
			},
			{
				id: '2024',
				year: 2024,
				image:
					'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?auto=format&fit=crop&w=900&q=80',
				i18n: {
					th: {
						title: 'Yokohama Asia digital experience',
						text: 'ยกระดับประสบการณ์ค้นหายางและตัวแทนจำหน่ายบน Country Site ของแต่ละตลาด',
					},
					en: {
						title: 'Yokohama Asia digital experience',
						text: 'Elevating tyre discovery and dealer finding across each Country Site.',
					},
					vn: {
						title: 'Trải nghiệm số Yokohama Asia',
						text: 'Nâng tầm tìm lốp và đại lý trên từng Country Site.',
					},
				},
			},
		],
		partners: [
			{ name: 'Toyota', logo: 'https://cdn.simpleicons.org/toyota/111111' },
			{ name: 'Honda', logo: 'https://cdn.simpleicons.org/honda/111111' },
			{ name: 'Nissan', logo: 'https://cdn.simpleicons.org/nissan/111111' },
			{ name: 'Mazda', logo: 'https://cdn.simpleicons.org/mazda/111111' },
			{ name: 'Ford', logo: 'https://cdn.simpleicons.org/ford/111111' },
			{ name: 'Mitsubishi', logo: 'https://cdn.simpleicons.org/mitsubishi/111111' },
			{ name: 'BMW', logo: 'https://cdn.simpleicons.org/bmw/111111' },
			{ name: 'Mercedes', logo: 'https://cdn.simpleicons.org/mercedes/111111' },
		],
		locations: [
			{
				id: 'jp',
				lat: 35.6762,
				lng: 139.6503,
				url: 'https://www.yokohama.com/',
				i18n: {
					th: { name: 'ญี่ปุ่น', city: 'โตเกียว — สำนักงานใหญ่' },
					en: { name: 'Japan', city: 'Tokyo — Global HQ' },
					vn: { name: 'Nhật Bản', city: 'Tokyo — Trụ sở toàn cầu' },
				},
			},
			{
				id: 'th',
				lat: 13.7563,
				lng: 100.5018,
				url: 'https://www.yokohama-asia.com/',
				i18n: {
					th: { name: 'ไทย', city: 'กรุงเทพฯ — Country Site' },
					en: { name: 'Thailand', city: 'Bangkok — Country Site' },
					vn: { name: 'Thái Lan', city: 'Bangkok — Country Site' },
				},
			},
			{
				id: 'vn',
				lat: 21.0285,
				lng: 105.8542,
				url: 'https://www.yokohama.vn/',
				i18n: {
					th: { name: 'เวียดนาม', city: 'ฮานอย / โฮจิมินห์' },
					en: { name: 'Vietnam', city: 'Hanoi / Ho Chi Minh' },
					vn: { name: 'Việt Nam', city: 'Hà Nội / TP.HCM' },
				},
			},
			{
				id: 'ph',
				lat: 14.5995,
				lng: 120.9842,
				url: 'https://www.yokohama.com.ph/',
				i18n: {
					th: { name: 'ฟิลิปปินส์', city: 'มะนิลา' },
					en: { name: 'Philippines', city: 'Manila' },
					vn: { name: 'Philippines', city: 'Manila' },
				},
			},
			{
				id: 'my',
				lat: 3.139,
				lng: 101.6869,
				url: 'https://www.yokohama.com.my/',
				i18n: {
					th: { name: 'มาเลเซีย', city: 'กัวลาลัมเปอร์' },
					en: { name: 'Malaysia', city: 'Kuala Lumpur' },
					vn: { name: 'Malaysia', city: 'Kuala Lumpur' },
				},
			},
		],
		moments: [
			{
				id: 'ig1',
				image:
					'https://images.unsplash.com/photo-1493238792000-8113da705763?auto=format&fit=crop&w=800&q=80',
				handle: '@drivewithan',
				url: 'https://www.instagram.com/',
				i18n: {
					th: { caption: 'ค่ำคืนบนทางด่วนกับ ADVAN' },
					en: { caption: 'Night drive with ADVAN' },
					vn: { caption: 'Đêm trên cao tốc cùng ADVAN' },
				},
			},
			{
				id: 'ig2',
				image:
					'https://images.unsplash.com/photo-1502877338535-766e1452684a?auto=format&fit=crop&w=800&q=80',
				handle: '@weekendwheels',
				url: 'https://www.instagram.com/',
				i18n: {
					th: { caption: 'ทริปเขาด้วย GEOLANDAR' },
					en: { caption: 'Mountain weekend on GEOLANDAR' },
					vn: { caption: 'Cuối tuần trên núi với GEOLANDAR' },
				},
			},
			{
				id: 'ig3',
				image:
					'https://images.unsplash.com/photo-1542362567-b07e54358753?auto=format&fit=crop&w=800&q=80',
				handle: '@citycruise.th',
				url: 'https://www.instagram.com/',
				i18n: {
					th: { caption: 'BLUEARTH ในเมืองทุกวัน' },
					en: { caption: 'Everyday city miles on BLUEARTH' },
					vn: { caption: 'Mỗi ngày trong phố với BLUEARTH' },
				},
			},
			{
				id: 'ig4',
				image:
					'https://images.unsplash.com/photo-1511919884226-fd3cad34687c?auto=format&fit=crop&w=800&q=80',
				handle: '@trackday.asia',
				url: 'https://www.instagram.com/',
				i18n: {
					th: { caption: 'วันทดสอบบนสนาม' },
					en: { caption: 'Track-day confidence' },
					vn: { caption: 'Tự tin trên đường đua' },
				},
			},
			{
				id: 'ig5',
				image:
					'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=800&q=80',
				handle: '@rainroad.ph',
				url: 'https://www.instagram.com/',
				i18n: {
					th: { caption: 'มั่นใจบนถนนฝน' },
					en: { caption: 'Grip you trust in the rain' },
					vn: { caption: 'Bám đường khi mưa' },
				},
			},
			{
				id: 'ig6',
				image:
					'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=800&q=80',
				handle: '@garage.my',
				url: 'https://www.instagram.com/',
				i18n: {
					th: { caption: 'รายละเอียดล้อที่ใช่' },
					en: { caption: 'The right tyre for the build' },
					vn: { caption: 'Lốp đúng cho bản độ' },
				},
			},
		],
	};
})();
