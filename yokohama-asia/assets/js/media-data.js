(() => {
	'use strict';

	const img = {
		press: 'https://www.yokohama.eu/wp-content/uploads/2025/08/1368x698_YOKOHAMA-upwardly-revises-targets-in-its-medium-term-management-plan-YX2026-1536x784.png',
		city: 'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=1200&q=80',
		road: 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1200&q=80',
		garage: 'https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?auto=format&fit=crop&w=1200&q=80',
		team: 'https://images.unsplash.com/photo-1521737711867-e3b97375f902?auto=format&fit=crop&w=1200&q=80',
		tennis: 'https://images.unsplash.com/photo-1554068865-24cecd4e34b8?auto=format&fit=crop&w=1200&q=80',
		track: 'https://images.unsplash.com/photo-1568605117036-5fe5e7bab0b5?auto=format&fit=crop&w=1200&q=80',
		nature: 'https://images.unsplash.com/photo-1449965408869-eaa3f722e40d?auto=format&fit=crop&w=1200&q=80',
	};

	window.yokohamaMedia = {
		hero: {
			mode: 'image',
			image: img.press,
			video: 'https://www.youtube.com/embed/aqz-KE-bpKQ?autoplay=1&mute=1&controls=0&loop=1&playlist=aqz-KE-bpKQ',
		},
		categories: [
			{ id: 'press', i18n: { th: 'ข่าวประชาสัมพันธ์', en: 'Press', vn: 'Thông cáo' } },
			{ id: 'events', i18n: { th: 'กิจกรรม', en: 'Events', vn: 'Sự kiện' } },
			{ id: 'product', i18n: { th: 'ผลิตภัณฑ์', en: 'Product', vn: 'Sản phẩm' } },
			{ id: 'motorsport', i18n: { th: 'มอเตอร์สปอร์ต', en: 'Motorsport', vn: 'Motorsport' } },
		],
		articles: [
			{
				id: 'media-yx2026',
				category: 'press',
				eventDate: '2026-08-12',
				image: img.press,
				gallery: [img.press, img.team, img.city],
				i18n: {
					th: {
						title: 'อัปเดตเป้าหมายแผนระยะกลาง YX2026',
						excerpt: 'สรุปทิศทางธุรกิจและการเติบโตในภูมิภาค',
						body: 'โยโกฮาม่าแถลงอัปเดตเป้าหมายในแผนระยะกลาง เพื่อสะท้อนโอกาสการเติบโตในเอเชีย\n\nรายละเอียดครอบคลุมทั้งผลิตภัณฑ์ การผลิต และความยั่งยืน พร้อมเน้นการขยายเครือข่ายในตลาดหลัก',
					},
					en: {
						title: 'YX2026 mid-term plan targets updated',
						excerpt: 'Business direction and regional growth outlook',
						body: 'Yokohama shared an update to mid-term plan targets reflecting growth opportunities in Asia.\n\nDetails cover products, manufacturing and sustainability, with a focus on expanding key-market networks.',
					},
					vn: {
						title: 'Cập nhật mục tiêu kế hoạch trung hạn YX2026',
						excerpt: 'Định hướng kinh doanh và tăng trưởng khu vực',
						body: 'Yokohama công bố cập nhật mục tiêu kế hoạch trung hạn phản ánh cơ hội tăng trưởng tại châu Á.\n\nNội dung gồm sản phẩm, sản xuất và phát triển bền vững, đồng thời mở rộng mạng lưới thị trường chính.',
					},
				},
			},
			{
				id: 'media-exec',
				category: 'press',
				eventDate: '2026-09-17',
				image: img.team,
				gallery: [img.team, img.press],
				i18n: {
					th: {
						title: 'แต่งตั้งผู้บริหารสนับสนุนการเติบโตในภูมิภาค',
						excerpt: 'เสริมทีมผู้นำเพื่อผลักดันกลยุทธ์ตลาดเอเชีย',
						body: 'โยโกฮาม่าแต่งตั้งผู้บริหารชุดใหม่เพื่อสนับสนุนการเติบโตในเอเชีย\n\nทีมงานจะโฟกัสทั้งการขยายเครือข่ายและการยกระดับประสบการณ์ลูกค้าในทุก Country Site',
					},
					en: {
						title: 'Leadership appointment to support regional growth',
						excerpt: 'New leaders strengthen Asia market strategy',
						body: 'Yokohama has appointed new leaders to support growth across Asia.\n\nThe team will focus on network expansion and stronger customer experience across Country Sites.',
					},
					vn: {
						title: 'Bổ nhiệm lãnh đạo hỗ trợ tăng trưởng khu vực',
						excerpt: 'Đội ngũ mới củng cố chiến lược thị trường châu Á',
						body: 'Yokohama bổ nhiệm lãnh đạo mới để hỗ trợ tăng trưởng tại châu Á.\n\nĐội ngũ sẽ tập trung mở rộng mạng lưới và nâng trải nghiệm khách hàng tại mọi Country Site.',
					},
				},
			},
			{
				id: 'media-tennis-day',
				category: 'events',
				eventDate: '2026-10-09',
				image: img.tennis,
				gallery: [img.tennis, img.city, img.team],
				i18n: {
					th: {
						title: 'Yokohama Tennis Activation Day ในเอเชีย',
						excerpt: 'กิจกรรมเชื่อมแบรนด์กับผู้ชมและพันธมิตรในภูมิภาค',
						body: 'กิจกรรม Tennis Activation Day ถูกจัดขึ้นเพื่อเชื่อมโยงภาพลักษณ์ความแม่นยำเข้ากับประสบการณ์แบรนด์\n\nผู้เข้าร่วมได้สัมผัสทั้งโซนจัดแสดงผลิตภัณฑ์และกิจกรรมบนคอร์ท',
					},
					en: {
						title: 'Yokohama Tennis Activation Day in Asia',
						excerpt: 'An activation connecting brand, audiences and partners',
						body: 'Tennis Activation Day was staged to connect precision brand values with live experiences.\n\nGuests explored product displays and on-court activities throughout the day.',
					},
					vn: {
						title: 'Yokohama Tennis Activation Day tại châu Á',
						excerpt: 'Sự kiện kết nối thương hiệu với khán giả và đối tác',
						body: 'Tennis Activation Day được tổ chức để gắn giá trị độ chính xác với trải nghiệm thực tế.\n\nKhách mời khám phá khu trưng bày sản phẩm và hoạt động trên sân trong cả ngày.',
					},
				},
			},
			{
				id: 'media-dealer-meet',
				category: 'events',
				eventDate: '2026-05-20',
				image: img.garage,
				gallery: [img.garage, img.team],
				i18n: {
					th: {
						title: 'Asia Dealer Meeting 2026',
						excerpt: 'พบปะเครือข่ายตัวแทนจำหน่ายและอัปเดตแผนตลาด',
						body: 'งาน Asia Dealer Meeting รวมตัวแทนจำหน่ายจากหลายประเทศเพื่อแลกเปลี่ยนแนวทางขายและบริการ\n\nทีมงานนำเสนอแผนผลิตภัณฑ์ใหม่และเครื่องมือสนับสนุนการขาย',
					},
					en: {
						title: 'Asia Dealer Meeting 2026',
						excerpt: 'Meeting the dealer network and sharing market plans',
						body: 'Asia Dealer Meeting brought dealers from multiple countries to exchange sales and service approaches.\n\nTeams presented new product plans and selling tools.',
					},
					vn: {
						title: 'Asia Dealer Meeting 2026',
						excerpt: 'Gặp gỡ mạng lưới đại lý và cập nhật kế hoạch thị trường',
						body: 'Asia Dealer Meeting quy tụ đại lý nhiều quốc gia để trao đổi cách bán và dịch vụ.\n\nĐội ngũ trình bày kế hoạch sản phẩm mới và công cụ hỗ trợ bán hàng.',
					},
				},
			},
			{
				id: 'media-allseason',
				category: 'product',
				eventDate: '2026-02-05',
				image: img.road,
				gallery: [img.road, img.nature, img.garage],
				i18n: {
					th: {
						title: 'ขยายไลน์อัปยางทุกฤดูทั่วเอเชีย',
						excerpt: 'เพิ่มตัวเลือกที่ตอบโจทย์สภาพอากาศหลากหลาย',
						body: 'ไลน์อัปยางทุกฤดูถูกขยายเพื่อตอบโจทย์ผู้ขับที่ต้องการความมั่นใจตลอดปี\n\nผลิตภัณฑ์ใหม่ผ่านการทดสอบในเงื่อนไขใกล้เคียงการใช้งานจริงในภูมิภาค',
					},
					en: {
						title: 'All-season lineup expands across Asia',
						excerpt: 'More choices for mixed weather confidence',
						body: 'The all-season lineup expands to support drivers who want year-round confidence.\n\nNew products are tested in conditions close to real regional use.',
					},
					vn: {
						title: 'Mở rộng dòng lốp mọi mùa tại châu Á',
						excerpt: 'Thêm lựa chọn cho điều kiện thời tiết đa dạng',
						body: 'Dòng lốp mọi mùa được mở rộng để hỗ trợ người lái cần sự tự tin quanh năm.\n\nSản phẩm mới được thử nghiệm gần với điều kiện sử dụng thực tế trong khu vực.',
					},
				},
			},
			{
				id: 'media-advan-launch',
				category: 'product',
				eventDate: '2026-07-01',
				image: img.city,
				gallery: [img.city, img.road],
				i18n: {
					th: {
						title: 'เปิดตัว ADVAN รุ่นใหม่สำหรับตลาดเอเชีย',
						excerpt: 'เน้นการตอบสนองคมชัดและความมั่นใจบนถนนเปียก',
						body: 'ADVAN รุ่นใหม่ถูกออกแบบมาเพื่อผู้ขับที่ต้องการสมรรถนะสูงในเมืองและทางหลวง\n\nจุดเด่นอยู่ที่การยึดเกาะ การตอบสนองพวงมาลัย และความเสถียรที่ความเร็วสูง',
					},
					en: {
						title: 'New ADVAN launch for Asia markets',
						excerpt: 'Focused on sharp response and wet-road confidence',
						body: 'The new ADVAN model is built for drivers who want high performance in cities and on highways.\n\nKey strengths include grip, steering response and high-speed stability.',
					},
					vn: {
						title: 'Ra mắt ADVAN mới cho thị trường châu Á',
						excerpt: 'Tập trung phản hồi sắc và tự tin trên đường ướt',
						body: 'Dòng ADVAN mới dành cho người lái cần hiệu suất cao trong phố và trên cao tốc.\n\nĐiểm mạnh gồm độ bám, phản hồi lái và ổn định tốc độ cao.',
					},
				},
			},
			{
				id: 'media-motorsport',
				category: 'motorsport',
				eventDate: '2026-04-24',
				image: img.track,
				gallery: [img.track, img.city, img.garage],
				i18n: {
					th: {
						title: 'ขยายความร่วมมือมอเตอร์สปอร์ตสู่ท้องถนน',
						excerpt: 'ถ่ายทอดเทคโนโลยีจากสนามแข่งสู่ผลิตภัณฑ์จริง',
						body: 'ความร่วมมือด้านมอเตอร์สปอร์ตช่วยส่งต่อองค์ความรู้สู่ยางสำหรับผู้ขับทั่วไป\n\nทีมงานใช้ข้อมูลจากสนามเพื่อพัฒนาสมรรถนะและความปลอดภัย',
					},
					en: {
						title: 'Motorsport collaboration reaches the road',
						excerpt: 'Track technology informs real-world products',
						body: 'Motorsport collaboration helps transfer know-how into tyres for everyday drivers.\n\nTrack data supports performance and safety development.',
					},
					vn: {
						title: 'Hợp tác motorsport lan tỏa ra đường phố',
						excerpt: 'Công nghệ đường đua hỗ trợ sản phẩm thực tế',
						body: 'Hợp tác motorsport giúp chuyển giao kiến thức vào lốp cho người lái thường ngày.\n\nDữ liệu đường đua hỗ trợ phát triển hiệu suất và an toàn.',
					},
				},
			},
			{
				id: 'media-endurance',
				category: 'motorsport',
				eventDate: '2026-06-02',
				image: img.nature,
				gallery: [img.nature, img.track],
				i18n: {
					th: {
						title: 'บทเรียนจากเอ็นดูแรนซ์สู่ผลิตภัณฑ์ท้องถนน',
						excerpt: 'โฟกัสความทนทานและความสม่ำเสมอระยะยาว',
						body: 'การแข่งขันระยะยาวทดสอบทั้งความร้อน การสึกหรอ และการควบคุมที่ยั่งยืน\n\nข้อมูลเหล่านี้ถูกนำมาใช้พัฒนายางที่มั่นใจได้ในทุกสภาพถนน',
					},
					en: {
						title: 'Endurance lessons for road products',
						excerpt: 'Focused on durability and long-distance consistency',
						body: 'Endurance racing tests heat, wear and lasting control.\n\nThose insights help develop tyres that stay confident in every road condition.',
					},
					vn: {
						title: 'Bài học endurance cho sản phẩm đường phố',
						excerpt: 'Tập trung độ bền và sự ổn định dài hạn',
						body: 'Đua endurance kiểm tra nhiệt, độ mòn và khả năng kiểm soát bền bỉ.\n\nNhững dữ liệu này hỗ trợ phát triển lốp tự tin trên mọi mặt đường.',
					},
				},
			},
		],
	};
})();
